<?php
// CFS Integration Techniques
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Integration Techniques | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Integration Techniques: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Common integration methods include substitution (reverse chain rule), integration by parts (reverse product rule), partial fractions, trigonometric substitution, and numerical quadrature.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusintegrationtechniques.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Integration Techniques | CFS Masterclasses">
    <meta property="og:description" content="Common integration methods include substitution (reverse chain rule), integration by parts (reverse product rule), partial fractions, trigonometric substitution, and numerical quadrature.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusintegrationtechniques.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusintegrationtechniques.php" style="color: #76b900; font-weight: 700;">Integration Techniques <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Substitution, Parts, Partial Fractions & Trig
    </div>
    <h1>Integration Techniques</h1>
    <p>Common integration methods include substitution (reverse chain rule), integration by parts (reverse product rule), partial fractions, trigonometric substitution, and numerical quadrature.</p>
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

<!-- LEVEL 1: INTEGRATION BY SUBSTITUTION (THE REVERSE CHAIN RULE) (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Integration by Substitution (The Reverse Chain Rule) (Tier 1)</div>
            <div class="level-subtitle">Transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Integration by Substitution (The Reverse Chain Rule)</h3>
                <p>Integration by substitution reverses the chain rule by recognizing a composite function's derivative structure hiding inside an integrand, introducing a new variable u to replace the inner function and thereby reducing a complicated composite integral to a simple table-lookup integral in terms of u.</p>
                <p>This technique works specifically because the chain rule states a composite function's derivative includes the inner function's own derivative as a multiplicative factor, meaning substitution succeeds precisely when that same inner-derivative factor already appears somewhere in the original integrand.</p>
                <ul>
                    <li>Chain Rule Reversal: Reversing the chain rule by recognizing a composite function's derivative structure in an integrand.</li><li>New Variable Introduction: Introducing a new variable u to replace the inner function within the composite structure.</li><li>Reduction to Table Lookup: Reducing a complicated composite integral to a simple table-lookup integral in terms of u.</li><li>Inner-Derivative-Factor Requirement: Succeeding precisely when the inner function's own derivative factor already appears in the integrand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int f(g(x))g'(x)\,dx = \int f(u)\,du, \quad u=g(x)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Integration by Substitution (The Reverse Chain Rule)</h3>
                <p>Quantitatively applying substitution means identifying the inner function to designate as u, computing du explicitly by differentiating that choice, verifying the resulting du expression actually appears in the original integrand, and then rewriting the entire integral purely in terms of u.</p>
                <p>Choosing the right substitution is the core judgment skill this level develops, since an unproductive substitution choice leaves the resulting integral no simpler, or even more complicated, than the original, making substitution selection as much an acquired pattern-recognition skill as a mechanical procedure.</p>
                <ul>
                    <li>Explicit u-Selection Procedure: Identifying the inner function, computing du, verifying its appearance, and rewriting the integral.</li><li>Appearance Verification Step: Verifying the resulting du expression actually appears in the original integrand.</li><li>Core Judgment Skill: Developing the core judgment skill of choosing the right substitution for a given integral.</li><li>Pattern-Recognition Nature: Making substitution selection as much an acquired pattern-recognition skill as a mechanical procedure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int 2x\,e^{x^2}\,dx: \ u=x^2, \ du=2x\,dx \implies \int e^u\,du = e^{x^2}+C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Integration by Substitution (The Reverse Chain Rule)</h3>
                <p>Semiconductor diffusion equations frequently produce an integrand with exactly this composite chain-rule structure, since a dopant concentration's rate of change often appears nested inside another function describing the diffusion process, making substitution the natural technique for solving these equations analytically.</p>
                <p>Recognizing this substitution opportunity directly in a diffusion model equation, rather than resorting immediately to numerical integration, lets a process engineer obtain a closed-form analytical solution whenever the equation's specific structure happens to admit this simplification.</p>
                <ul>
                    <li>Composite Chain-Rule Structure: Producing an integrand with the composite chain-rule structure in diffusion equations.</li><li>Nested Rate-of-Change: Nesting a dopant concentration's rate of change inside another describing the diffusion process.</li><li>Natural Technique Match: Making substitution the natural technique for solving these equations analytically.</li><li>Closed-Form Over Numerical: Obtaining a closed-form analytical solution instead of resorting immediately to numerical integration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int D(T(t))\,T'(t)\,dt \text{ (diffusion equation structure admitting substitution with } u=T(t)\text{)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l1_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l1_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l1_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l1_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l1_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_1();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l1_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 1: Integration by Substitution (The Reverse Chain Rule)), which foundational theorem, limit property, or analytical invariant fundamentally governs transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q1', 0)">A) Assuming Integration by Substitution (The Reverse Chain Rule) (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q1', 1)">B) Treating Integration by Substitution (The Reverse Chain Rule) (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q1', 2)">C) Integration by Substitution (The Reverse Chain Rule) (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Integration by Substitution (The Reverse Chain Rule) (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of Integration by Substitution (The Reverse Chain Rule) at Level 1, which governing equation correctly expresses the analytical mechanics of transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Integration by Substitution (The Reverse Chain Rule) (Level 1) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Integration Techniques Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in integration by substitution (the reverse chain rule) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: INTEGRATION BY PARTS (THE REVERSE PRODUCT RULE) (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Integration by Parts (The Reverse Product Rule) (Tier 2)</div>
            <div class="level-subtitle">Transforming integrals of products via int u dv = uv - int v du and tabular integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Integration by Parts (The Reverse Product Rule)</h3>
                <p>Integration by parts reverses the product rule, converting an integral of a product into a different, hopefully simpler integral involving the derivative of one factor and the antiderivative of the other, with the formula requiring a deliberate choice of which factor plays which role.</p>
                <p>Choosing correctly which factor to differentiate and which to integrate, often guided by the mnemonic ordering inverse-logarithmic-algebraic-trigonometric-exponential, determines whether the resulting new integral is genuinely simpler or accidentally more complicated than the original.</p>
                <ul>
                    <li>Product Rule Reversal: Reversing the product rule, converting an integral of a product into a different integral.</li><li>Deliberate Role Assignment: Requiring a deliberate choice of which factor is differentiated and which is integrated.</li><li>Mnemonic-Guided Choice: Guiding this choice often by the inverse-logarithmic-algebraic-trigonometric-exponential ordering mnemonic.</li><li>Simplification-vs-Complication Risk: Determining whether the resulting integral is genuinely simpler or accidentally more complicated.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int u\,dv = uv - \int v\,du$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Integration by Parts (The Reverse Product Rule)</h3>
                <p>Quantitatively applying integration by parts means explicitly designating which factor is u and which is dv, computing du and v from that designation, substituting all four pieces into the formula, and then evaluating the resulting new integral, which is sometimes itself another integration-by-parts problem.</p>
                <p>Recognizing when a problem requires applying integration by parts repeatedly, each application reducing the complexity slightly until a directly-integrable form emerges, is a genuine pattern this level's practice develops, distinguishing one-pass problems from multi-pass ones.</p>
                <ul>
                    <li>Four-Piece Formula Substitution: Designating u and dv, computing du and v, and substituting all four pieces into the formula.</li><li>Potentially Recursive Structure: Recognizing the resulting new integral is sometimes itself another integration-by-parts problem.</li><li>Repeated Application Recognition: Recognizing when a problem requires applying integration by parts repeatedly.</li><li>One-Pass vs. Multi-Pass Distinction: Distinguishing one-pass problems from multi-pass ones through this developed pattern recognition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int x\,e^x\,dx: \ u=x, dv=e^x dx \implies x e^x - \int e^x\,dx = xe^x - e^x + C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Integration by Parts (The Reverse Product Rule)</h3>
                <p>Semiconductor quantum mechanics calculations, such as computing an expectation value integral involving both a position operator and a wavefunction's derivative, naturally produce a product-of-functions integrand that integration by parts is specifically designed to handle.</p>
                <p>Applying integration by parts in these quantum calculations often transfers a derivative from one factor to another, a maneuver that frequently simplifies boundary terms using the wavefunction's known vanishing behavior at infinity, a physically-motivated simplification this technique enables directly.</p>
                <ul>
                    <li>Quantum Expectation Value Integrand: Producing a product-of-functions integrand in expectation value calculations.</li><li>Specifically Designed Match: Matching exactly what integration by parts is specifically designed to handle.</li><li>Derivative Transfer Maneuver: Transferring a derivative from one factor to another through this technique.</li><li>Physically-Motivated Boundary Simplification: Simplifying boundary terms using the wavefunction's known vanishing behavior at infinity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\langle x \rangle = \int \psi^* x \psi\,dx \text{ (quantum expectation value, product-structure integrand)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l2_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l2_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l2_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l2_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l2_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_2();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l2_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 2: Integration by Parts (The Reverse Product Rule)), which foundational theorem, limit property, or analytical invariant fundamentally governs transforming integrals of products via int u dv = uv - int v du and tabular integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q1', 0)">A) Deferring Integration by Parts (The Reverse Product Rule) (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q1', 1)">B) Getting Integration by Parts (The Reverse Product Rule) (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q1', 2)">C) Assuming Integration by Parts (The Reverse Product Rule) (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q1', 3)">D) Skipping cross-functional review of Integration by Parts (The Reverse Product Rule) (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of Integration by Parts (The Reverse Product Rule) at Level 2, which governing equation correctly expresses the analytical mechanics of transforming integrals of products via int u dv = uv - int v du and tabular integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Integration by Parts (The Reverse Product Rule) (Level 2) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q3', 2)">C) Assuming integration issues would have already surfaced during earlier development.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l2_q3', 3)">D) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Integration Techniques Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in integration by parts (the reverse product rule) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: TRIGONOMETRIC INTEGRALS AND POWER REDUCTIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Trigonometric Integrals and Power Reductions (Tier 3)</div>
            <div class="level-subtitle">Evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Trigonometric Integrals and Power Reductions</h3>
                <p>Trigonometric integrals involving products or powers of sine and cosine require specific reduction strategies, using power-reduction identities to convert a high-power trigonometric expression into a sum of lower-power terms that can then be integrated using the basic antiderivative tables.</p>
                <p>The specific strategy chosen depends on whether the powers involved are odd or even, with odd-power cases typically splitting off one factor to combine with a Pythagorean identity substitution, while even-power cases rely on half-angle identities to reduce power systematically.</p>
                <ul>
                    <li>Power-Reduction Identity Use: Using power-reduction identities to convert high-power trigonometric expressions into lower-power sums.</li><li>Reduction to Basic Tables: Reducing the expression to a form integrable using the basic antiderivative tables.</li><li>Odd-vs-Even Strategy Split: Depending the specific strategy on whether the powers involved are odd or even.</li><li>Half-Angle Systematic Reduction: Relying on half-angle identities to reduce power systematically in even-power cases.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sin^2 x = \frac{1-\cos 2x}{2}, \quad \cos^2 x = \frac{1+\cos 2x}{2} \text{ (power-reduction identities)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Trigonometric Integrals and Power Reductions</h3>
                <p>Quantitatively integrating an odd-power sine or cosine expression means splitting off one factor, converting the remaining even power using the Pythagorean identity, and then applying substitution directly, a specific three-step pattern worth recognizing immediately upon seeing an odd power.</p>
                <p>Quantitatively integrating an even-power expression instead means applying the half-angle power-reduction identity repeatedly until every term reduces to a directly-integrable first-power sine or cosine expression, a pattern requiring potentially multiple identity applications for higher even powers.</p>
                <ul>
                    <li>Odd-Power Three-Step Pattern: Splitting off one factor, converting via Pythagorean identity, and applying substitution directly.</li><li>Immediate Pattern Recognition: Recognizing this specific three-step pattern immediately upon seeing an odd power.</li><li>Even-Power Repeated Reduction: Applying the half-angle power-reduction identity repeatedly until first-power terms remain.</li><li>Multiple-Application Requirement: Requiring potentially multiple identity applications for higher even powers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \sin^3 x\,dx = \int \sin x(1-\cos^2 x)\,dx = -\cos x + \frac{\cos^3 x}{3} + C \text{ (odd-power pattern)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Trigonometric Integrals and Power Reductions</h3>
                <p>Semiconductor oscillator and resonator power calculations require integrating squared trigonometric voltage or current expressions to compute average power dissipation, a direct application of the even-power reduction technique covered in this level to an everyday circuit analysis problem.</p>
                <p>This power-reduction technique matters practically because the resulting simplified expression directly reveals that average power over a full oscillation cycle depends only on the amplitude, not on the instantaneous oscillating details, a physically meaningful simplification the raw squared expression obscures.</p>
                <ul>
                    <li>Average Power Integration: Integrating squared trigonometric voltage or current expressions to compute average power dissipation.</li><li>Direct Even-Power Application: Directly applying the even-power reduction technique to an everyday circuit analysis problem.</li><li>Amplitude-Only Dependency Reveal: Revealing average power depends only on amplitude, not instantaneous oscillating details.</li><li>Obscured-by-Raw-Expression Insight: Providing a physically meaningful simplification the raw squared expression obscures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{avg}} = \frac{1}{T}\int_0^T V_0^2\sin^2(\omega t)\,dt = \frac{V_0^2}{2} \text{ (average AC power, independent of time)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l3_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l3_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l3_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l3_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l3_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_3();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l3_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 3: Trigonometric Integrals and Power Reductions), which foundational theorem, limit property, or analytical invariant fundamentally governs evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q1', 0)">A) Qualifying Trigonometric Integrals and Power Reductions (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q1', 1)">B) Trigonometric Integrals and Power Reductions (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q1', 2)">C) Treating a marginal pass on Trigonometric Integrals and Power Reductions (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q1', 3)">D) Assuming Trigonometric Integrals and Power Reductions (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of Trigonometric Integrals and Power Reductions at Level 3, which governing equation correctly expresses the analytical mechanics of evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q2', 1)">B) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Trigonometric Integrals and Power Reductions (Level 3) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Integration Techniques Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in trigonometric integrals and power reductions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: TRIGONOMETRIC SUBSTITUTION FOR RADICAL FORMS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Trigonometric Substitution for Radical Forms (Tier 4)</div>
            <div class="level-subtitle">Eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Trigonometric Substitution for Radical Forms</h3>
                <p>Trigonometric substitution handles integrands containing a radical expression of a specific quadratic form by substituting a trigonometric function for the variable, converting the troublesome radical into a simple trigonometric expression through the Pythagorean identity's own structure.</p>
                <p>Three distinct substitution patterns cover the three possible quadratic radical forms, square-root-of-a-squared-minus-x-squared, a-squared-plus-x-squared, and x-squared-minus-a-squared, each matched to sine, tangent, or secant substitution respectively based on which Pythagorean identity variant applies.</p>
                <ul>
                    <li>Radical-Specific Substitution: Substituting a trigonometric function for the variable specifically to handle radical quadratic forms.</li><li>Pythagorean-Identity Conversion: Converting the troublesome radical into a simple trigonometric expression via Pythagorean identity.</li><li>Three Distinct Pattern Match: Covering three possible quadratic radical forms with three distinct substitution patterns.</li><li>Form-Matched Substitution Choice: Matching sine, tangent, or secant substitution based on which specific radical form applies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sqrt{a^2-x^2}: \ x=a\sin\theta; \quad \sqrt{a^2+x^2}: \ x=a\tan\theta; \quad \sqrt{x^2-a^2}: \ x=a\sec\theta$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Trigonometric Substitution for Radical Forms</h3>
                <p>Quantitatively applying trigonometric substitution means identifying which of the three radical forms the integrand matches, substituting the corresponding trigonometric expression and its differential, simplifying the resulting radical using the Pythagorean identity, and integrating the now-trigonometric expression.</p>
                <p>Converting the final trigonometric-form answer back into the original variable x requires constructing a reference right triangle from the original substitution, reading off the needed trigonometric ratios geometrically rather than through further algebraic manipulation.</p>
                <ul>
                    <li>Form Matching and Substitution: Identifying the matching radical form and substituting the corresponding trigonometric expression.</li><li>Radical Simplification via Identity: Simplifying the resulting radical using the Pythagorean identity after substitution.</li><li>Back-Conversion Requirement: Requiring conversion of the final trigonometric answer back into the original variable x.</li><li>Reference Triangle Construction: Constructing a reference right triangle to read off needed trigonometric ratios geometrically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \frac{dx}{\sqrt{a^2-x^2}} = \int d\theta = \theta + C = \arcsin(x/a) + C \text{ (sine substitution example)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Trigonometric Substitution for Radical Forms</h3>
                <p>Semiconductor electric field calculations around curved electrode geometries frequently produce integrands with exactly these radical quadratic forms, since the distance formula in circular or elliptical electrode geometries naturally generates square-root-of-sum-or-difference-of-squares expressions.</p>
                <p>Applying trigonometric substitution in these field calculations converts an otherwise intractable radical integral into a closed-form analytical field expression, letting device engineers predict field behavior around curved geometries without resorting to purely numerical field solvers.</p>
                <ul>
                    <li>Curved-Electrode Radical Forms: Producing integrands with radical quadratic forms around curved electrode geometries.</li><li>Distance-Formula Origin: Generating these forms naturally from the distance formula in circular or elliptical geometries.</li><li>Intractable-to-Closed-Form Conversion: Converting an otherwise intractable radical integral into a closed-form analytical expression.</li><li>Numerical Solver Avoidance: Letting engineers predict field behavior without resorting to purely numerical field solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E(x) \propto \int \frac{dx}{\sqrt{a^2-x^2}} \text{ (curved electrode field, trigonometric substitution applicable)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l4_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l4_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l4_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l4_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l4_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_4();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l4_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 4: Trigonometric Substitution for Radical Forms), which foundational theorem, limit property, or analytical invariant fundamentally governs eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q1', 0)">A) The core engineering purpose of Trigonometric Substitution for Radical Forms (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q1', 1)">B) Setting design margin for Trigonometric Substitution for Radical Forms (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q1', 2)">C) Assuming the physical limit governing Trigonometric Substitution for Radical Forms (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q1', 3)">D) Treating Trigonometric Substitution for Radical Forms (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of Trigonometric Substitution for Radical Forms at Level 4, which governing equation correctly expresses the analytical mechanics of eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q2', 2)">C) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Trigonometric Substitution for Radical Forms (Level 4) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q3', 1)">B) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Integration Techniques Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in trigonometric substitution for radical forms and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PARTIAL FRACTION DECOMPOSITION FOR RATIONAL FUNCTIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Partial Fraction Decomposition for Rational Functions (Tier 5)</div>
            <div class="level-subtitle">Decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Partial Fraction Decomposition for Rational Functions</h3>
                <p>Partial fraction decomposition breaks a complicated rational function into a sum of simpler rational terms, each with a lower-degree denominator, specifically enabling each simpler piece to be integrated individually using basic antiderivative techniques already covered elsewhere in this course.</p>
                <p>This decomposition relies on factoring the original denominator completely first, since the specific decomposition pattern, whether a sum of simple linear-denominator terms or more complex repeated or irreducible-quadratic-denominator terms, depends entirely on that denominator's own factored structure.</p>
                <ul>
                    <li>Complicated-to-Simple Decomposition: Breaking a complicated rational function into a sum of simpler rational terms.</li><li>Lower-Degree Denominator Pieces: Producing pieces each with a lower-degree denominator than the original.</li><li>Individual Integrability Enablement: Enabling each simpler piece to be integrated individually using basic techniques.</li><li>Factored-Structure Dependency: Depending the specific decomposition pattern entirely on the denominator's own factored structure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{P(x)}{(x-a)(x-b)} = \frac{A}{x-a} + \frac{B}{x-b}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Partial Fraction Decomposition for Rational Functions</h3>
                <p>Quantitatively finding the decomposition coefficients means setting up the partial fraction equation with unknown constants, clearing denominators to obtain a polynomial identity, and then solving for each unknown constant either by matching coefficients of like powers or by substituting strategic specific x values.</p>
                <p>Once the coefficients are determined, integrating the decomposed expression becomes a straightforward application of the logarithm antiderivative for each simple linear-denominator term, converting what began as an intractable rational function integral into a sum of elementary logarithm terms.</p>
                <ul>
                    <li>Unknown-Constant Equation Setup: Setting up the partial fraction equation with unknown constants and clearing denominators.</li><li>Polynomial Identity Solving: Solving for each constant via coefficient matching or strategic specific x-value substitution.</li><li>Straightforward Logarithm Integration: Integrating the decomposed expression via the logarithm antiderivative for each term.</li><li>Intractable-to-Elementary Conversion: Converting an intractable rational integral into a sum of elementary logarithm terms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \frac{1}{(x-1)(x+1)}\,dx = \frac{1}{2}\ln|x-1| - \frac{1}{2}\ln|x+1| + C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Partial Fraction Decomposition for Rational Functions</h3>
                <p>Semiconductor device current-voltage models expressed as rational functions, common in small-signal equivalent circuit analysis, use partial fraction decomposition directly to integrate accumulated charge or energy expressions from these rational-function circuit response models.</p>
                <p>This decomposition technique is especially valuable in circuit analysis because each decomposed term typically corresponds to a distinct physical circuit element's own individual contribution, giving the mathematical decomposition a direct, physically interpretable circuit meaning.</p>
                <ul>
                    <li>Rational-Function Circuit Models: Expressing device current-voltage models as rational functions in small-signal circuit analysis.</li><li>Direct Charge/Energy Integration: Using partial fraction decomposition directly to integrate accumulated charge or energy expressions.</li><li>Physically Interpretable Terms: Corresponding each decomposed term typically to a distinct physical circuit element's own contribution.</li><li>Mathematical-to-Physical Mapping: Giving the mathematical decomposition a direct, physically interpretable circuit meaning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{1}{(s-p_1)(s-p_2)} = \frac{A}{s-p_1} + \frac{B}{s-p_2} \text{ (circuit transfer function decomposition)}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l5_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l5_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l5_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l5_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l5_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_5();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l5_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 5: Partial Fraction Decomposition for Rational Functions), which foundational theorem, limit property, or analytical invariant fundamentally governs decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q1', 0)">A) Partial Fraction Decomposition for Rational Functions (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q1', 1)">B) Characterizing Partial Fraction Decomposition for Rational Functions (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q1', 2)">C) Assuming Partial Fraction Decomposition for Rational Functions (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q1', 3)">D) Validating Partial Fraction Decomposition for Rational Functions (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of Partial Fraction Decomposition for Rational Functions at Level 5, which governing equation correctly expresses the analytical mechanics of decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q2', 2)">C) Treating any deviation from the formula as measurement error by default.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q2', 3)">D) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Partial Fraction Decomposition for Rational Functions (Level 5) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Integration Techniques Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in partial fraction decomposition for rational functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THE WEIERSTRASS HALF-ANGLE TANGENT SUBSTITUTION (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">The Weierstrass Half-Angle Tangent Substitution (Tier 6)</div>
            <div class="level-subtitle">Universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of The Weierstrass Half-Angle Tangent Substitution</h3>
                <p>The Weierstrass half-angle tangent substitution converts any rational function of sine and cosine into an ordinary rational function of a new variable t, using the half-angle tangent as the substitution variable, a universal technique that handles cases the other trigonometric methods in this course don't directly cover.</p>
                <p>This substitution's power comes from expressing sine, cosine, and the differential all as rational expressions in t simultaneously, reducing what was originally a trigonometric integral entirely into the partial fraction decomposition framework covered in the prior level.</p>
                <ul>
                    <li>Universal Rational-Form Conversion: Converting any rational function of sine and cosine into an ordinary rational function of t.</li><li>Half-Angle Tangent Substitution Variable: Using the half-angle tangent as the universal substitution variable.</li><li>Coverage Beyond Other Methods: Handling cases the other trigonometric methods in this course don't directly cover.</li><li>Reduction to Prior-Level Framework: Reducing a trigonometric integral entirely into the partial fraction decomposition framework.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t = \tan(x/2): \ \sin x = \frac{2t}{1+t^2}, \ \cos x = \frac{1-t^2}{1+t^2}, \ dx = \frac{2\,dt}{1+t^2}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Weierstrass Half-Angle Tangent Substitution</h3>
                <p>Quantitatively applying the Weierstrass substitution means substituting these three rational expressions for sine, cosine, and dx directly into the original trigonometric integrand, producing an ordinary rational function of t ready for partial fraction decomposition from the prior level.</p>
                <p>This substitution's genuine power lies in its universality, since it transforms literally any rational trigonometric integrand into this same rational-function form, though the resulting rational function in t can become algebraically messy even when the original trigonometric expression looked relatively simple.</p>
                <ul>
                    <li>Direct Triple Substitution: Substituting the three rational expressions for sine, cosine, and dx directly into the integrand.</li><li>Partial-Fraction-Ready Result: Producing an ordinary rational function of t ready for partial fraction decomposition.</li><li>Universal Applicability: Transforming literally any rational trigonometric integrand into this same rational-function form.</li><li>Potential Algebraic Messiness: Becoming algebraically messy even when the original trigonometric expression looked simple.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \frac{dx}{1+\cos x} = \int \frac{2\,dt/(1+t^2)}{1+(1-t^2)/(1+t^2)} = \int dt = t + C = \tan(x/2)+C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Weierstrass Half-Angle Tangent Substitution</h3>
                <p>Semiconductor RF and microwave circuit models occasionally produce a complicated rational trigonometric expression resisting the simpler trigonometric integration techniques covered earlier in this course, making the Weierstrass substitution's universal applicability a genuine fallback technique for these difficult cases.</p>
                <p>Recognizing when a trigonometric integral genuinely requires this universal substitution, rather than yielding more easily to a simpler technique covered earlier, is the practical engineering judgment this level develops, since the Weierstrass method, while universal, is rarely the most efficient choice when a simpler technique applies.</p>
                <ul>
                    <li>Resistant RF Model Expressions: Producing complicated rational trigonometric expressions resisting simpler techniques in RF models.</li><li>Universal Fallback Technique: Serving as a genuine fallback technique for these difficult, resistant cases.</li><li>Practical Judgment Development: Developing practical engineering judgment about when this universal substitution is genuinely required.</li><li>Efficiency Tradeoff Awareness: Recognizing this method is rarely the most efficient choice when a simpler technique applies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \frac{dx}{a+b\cos x} \text{ (RF circuit model integral requiring Weierstrass substitution for general } a,b\text{)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l6_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l6_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l6_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l6_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l6_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_6();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l6_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 6: The Weierstrass Half-Angle Tangent Substitution), which foundational theorem, limit property, or analytical invariant fundamentally governs universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q1', 0)">A) Relying exclusively on post-failure analysis of The Weierstrass Half-Angle Tangent Substitution (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q1', 1)">B) Assuming The Weierstrass Half-Angle Tangent Substitution (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q1', 2)">C) Treating edge-of-envelope behavior in The Weierstrass Half-Angle Tangent Substitution (Tier 6) as someone else's problem to solve later.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q1', 3)">D) Mastering The Weierstrass Half-Angle Tangent Substitution (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of The Weierstrass Half-Angle Tangent Substitution at Level 6, which governing equation correctly expresses the analytical mechanics of universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q2', 2)">C) Skipping cross-method verification since the first method already gave a plausible number.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q2', 3)">D) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The Weierstrass Half-Angle Tangent Substitution (Level 6) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q3', 2)">C) Treating envelope characterization as a one-time exercise that never needs updating.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l6_q3', 3)">D) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Integration Techniques Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the weierstrass half-angle tangent substitution and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ANALYTICAL INTEGRATION OF CARRIER DENSITY IN QUANTUM WELLS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Analytical Integration of Carrier Density in Quantum Wells (Tier 7)</div>
            <div class="level-subtitle">Integrating two-dimensional density of states to compute total carrier sheet concentration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Analytical Integration of Carrier Density in Quantum Wells</h3>
                <p>Analytical integration of carrier density in quantum wells applies this course's entire integration-techniques toolkit to the capstone problem of computing total carrier population from a quantum well's density-of-states function combined with the Fermi-Dirac occupation probability, a genuinely demanding composite integrand.</p>
                <p>This capstone application synthesizes the course's complete arc, substitution, integration by parts, trigonometric and radical techniques, and partial fractions, into the concrete, production-relevant task of predicting a quantum well device's actual carrier concentration analytically rather than purely numerically.</p>
                <ul>
                    <li>Full-Toolkit Capstone Application: Applying the entire integration-techniques toolkit to computing total carrier population.</li><li>Density-of-States-Fermi-Dirac Combination: Combining a quantum well's density-of-states function with Fermi-Dirac occupation probability.</li><li>Demanding Composite Integrand: Representing a genuinely demanding composite integrand requiring multiple techniques.</li><li>Complete Course-Arc Synthesis: Synthesizing substitution, parts, trigonometric/radical, and partial fractions together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n = \int_{E_1}^{\infty} \rho(E) \frac{1}{1+e^{(E-E_F)/kT}}\,dE \text{ (quantum well carrier density integral)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Analytical Integration of Carrier Density in Quantum Wells</h3>
                <p>Quantitatively evaluating this carrier density integral for a realistic quantum well structure means recognizing the density-of-states function's own specific form, often involving radical or rational expressions matching the trigonometric substitution or partial fraction patterns covered earlier in this course.</p>
                <p>This computation draws together nearly every technique covered throughout this course applied to one real quantum device calculation, substitution for the Fermi-Dirac exponential structure, partial fractions for rational density-of-states forms, and trigonometric substitution for any radical confinement-energy terms.</p>
                <ul>
                    <li>Density-of-States Form Recognition: Recognizing the density-of-states function's own specific radical or rational form.</li><li>Matched Technique Pattern: Matching this form against the trigonometric substitution or partial fraction patterns from earlier levels.</li><li>Full-Course Technique Convergence: Drawing together substitution, partial fractions, and trigonometric substitution together.</li><li>Real Quantum Device Application: Applying this convergence to one real quantum device carrier density calculation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho(E) \propto \sqrt{E-E_1} \text{ (2D density of states, radical form requiring trigonometric substitution techniques)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Analytical Integration of Carrier Density in Quantum Wells</h3>
                <p>Automotive-grade quantum well sensor and laser diode qualification ultimately requires this analytical carrier density prediction to match measured device characteristics accurately enough that resulting optical and electrical specifications hold across every confinement energy and temperature variation the production device encounters.</p>
                <p>This final capstone module closes the course's entire arc: from reversing the chain rule in Tier 1 through analytically predicting a genuinely qualifiable automotive quantum device's carrier density here, integration techniques become load-bearing infrastructure for automotive semiconductor manufacturing precision.</p>
                <ul>
                    <li>Device Characteristic Matching Requirement: Requiring accurate matching to measured device characteristics for qualification.</li><li>Full Confinement-Temperature Coverage: Holding specifications across every confinement energy and temperature variation.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's chain rule reversal to this qualifiable carrier density prediction.</li><li>Load-Bearing Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} \iff |n_{\text{predicted}} - n_{\text{measured}}| < \delta \text{ across confinement/temperature variation}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Multi-Technique Integration Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substitution Parameter u</span><span class="ctrl-val" id="calculusintegrationtechniques_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l7_c1" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusintegrationtechniques_l7_c1_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parts Depth Iteration</span><span class="ctrl-val" id="calculusintegrationtechniques_l7_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegrationtechniques_l7_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('calculusintegrationtechniques_l7_c2_val').innerText = this.value + ''; updateLab_calculusintegrationtechniques_7();">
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
                <div class="ro-label">Evaluated Integral</div>
                <div class="ro-val" id="calculusintegrationtechniques_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Technique</div>
                <div class="ro-val" id="calculusintegrationtechniques_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l7_q1">
            <div class="quiz-q-text">In Integration Techniques (Tier 7: Analytical Integration of Carrier Density in Quantum Wells), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating two-dimensional density of states to compute total carrier sheet concentration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q1', 0)">A) Assuming the current spec for Analytical Integration of Carrier Density in Quantum Wells (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q1', 1)">B) Treating Analytical Integration of Carrier Density in Quantum Wells (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q1', 2)">C) Deferring next-generation Analytical Integration of Carrier Density in Quantum Wells (Tier 7) roadmap decisions until a competitor forces the issue.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q1', 3)">D) At the frontier of Analytical Integration of Carrier Density in Quantum Wells (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Analytical Integration of Carrier Density in Quantum Wells at Level 7, which governing equation correctly expresses the analytical mechanics of integrating two-dimensional density of states to compute total carrier sheet concentration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q2', 1)">B) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegrationtechniques_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Analytical Integration of Carrier Density in Quantum Wells (Level 7) operationalized across u-substitution, integration by parts, partial fraction decomposition, and trigonometric transforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q3', 1)">B) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegrationtechniques_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegrationtechniques_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Integration Techniques Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in analytical integration of carrier density in quantum wells and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Analytical Integration Methods</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-INTEGRATION-TECHNIQUES-L1-00000000-VERIFIED</div>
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
    "calculusintegrationtechniques_l1_q1": {
        "correct": 2,
        "exp": "In Integration by Substitution (The Reverse Chain Rule), multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms."
    },
    "calculusintegrationtechniques_l1_q2": {
        "correct": 2,
        "exp": "The governing formulation for Integration by Substitution (The Reverse Chain Rule) is $$\\int f(g(x)) g'(x) \\, dx = \\int f(u) \\, du, \\quad \\int_a^b f(g(x)) g'(x) \\, dx = \\int_{g(a)}^{g(b)} f(u) \\, du$$, which provides the exact analytical definition and operational operator structure for transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms."
    },
    "calculusintegrationtechniques_l1_q3": {
        "correct": 0,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during transforming integrals via u=g(x) and du=g'(x)dx to reduce complexity to elementary forms."
    },
    "calculusintegrationtechniques_l2_q1": {
        "correct": 1,
        "exp": "In Integration by Parts (The Reverse Product Rule), multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for transforming integrals of products via int u dv = uv - int v du and tabular integration."
    },
    "calculusintegrationtechniques_l2_q2": {
        "correct": 0,
        "exp": "The governing formulation for Integration by Parts (The Reverse Product Rule) is $$\\int u \\, dv = u v - \\int v \\, du, \\quad \\int u(x) v'(x) \\, dx = u(x) v(x) - \\int u'(x) v(x) \\, dx$$, which provides the exact analytical definition and operational operator structure for transforming integrals of products via int u dv = uv - int v du and tabular integration."
    },
    "calculusintegrationtechniques_l2_q3": {
        "correct": 3,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during transforming integrals of products via int u dv = uv - int v du and tabular integration."
    },
    "calculusintegrationtechniques_l3_q1": {
        "correct": 1,
        "exp": "In Trigonometric Integrals and Power Reductions, multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas."
    },
    "calculusintegrationtechniques_l3_q2": {
        "correct": 1,
        "exp": "The governing formulation for Trigonometric Integrals and Power Reductions is $$\\int \\sin^m x \\cos^n x \\, dx, \\quad \\sin^2 x = \\frac{1 - \\cos(2x)}{2}, \\quad \\cos^2 x = \\frac{1 + \\cos(2x)}{2}$$, which provides the exact analytical definition and operational operator structure for evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas."
    },
    "calculusintegrationtechniques_l3_q3": {
        "correct": 0,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during evaluating products of sine, cosine, secant, and tangent using half-angle and reduction formulas."
    },
    "calculusintegrationtechniques_l4_q1": {
        "correct": 0,
        "exp": "In Trigonometric Substitution for Radical Forms, multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities."
    },
    "calculusintegrationtechniques_l4_q2": {
        "correct": 2,
        "exp": "The governing formulation for Trigonometric Substitution for Radical Forms is $$x = a\\sin\\theta \\implies \\sqrt{a^2-x^2} = a\\cos\\theta, \\quad x = a\\tan\\theta \\implies \\sqrt{a^2+x^2} = a\\sec\\theta$$, which provides the exact analytical definition and operational operator structure for eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities."
    },
    "calculusintegrationtechniques_l4_q3": {
        "correct": 1,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during eliminating quadratic radicals sqrt(a^2 - x^2), sqrt(a^2 + x^2), and sqrt(x^2 - a^2) via trig identities."
    },
    "calculusintegrationtechniques_l5_q1": {
        "correct": 0,
        "exp": "In Partial Fraction Decomposition for Rational Functions, multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions."
    },
    "calculusintegrationtechniques_l5_q2": {
        "correct": 3,
        "exp": "The governing formulation for Partial Fraction Decomposition for Rational Functions is $$\\frac{P(x)}{Q(x)} = \\frac{A}{x - r_1} + \\frac{B}{x - r_2} + \\frac{Cx + D}{x^2 + px + q}$$, which provides the exact analytical definition and operational operator structure for decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions."
    },
    "calculusintegrationtechniques_l5_q3": {
        "correct": 3,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during decomposing ratios of polynomials into sums of linear and irreducible quadratic fractions."
    },
    "calculusintegrationtechniques_l6_q1": {
        "correct": 3,
        "exp": "In The Weierstrass Half-Angle Tangent Substitution, multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra."
    },
    "calculusintegrationtechniques_l6_q2": {
        "correct": 3,
        "exp": "The governing formulation for The Weierstrass Half-Angle Tangent Substitution is $$t = \\tan\\left(\\frac{x}{2}\\right) \\implies \\sin x = \\frac{2t}{1+t^2}, \\quad \\cos x = \\frac{1-t^2}{1+t^2}, \\quad dx = \\frac{2\\,dt}{1+t^2}$$, which provides the exact analytical definition and operational operator structure for universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra."
    },
    "calculusintegrationtechniques_l6_q3": {
        "correct": 3,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during universal algebraic transformation t = tan(x/2) converting any rational trigonometric integral into algebra."
    },
    "calculusintegrationtechniques_l7_q1": {
        "correct": 3,
        "exp": "In Analytical Integration of Carrier Density in Quantum Wells, multivariable and vector calculus establish coordinate-independent differential operators connecting spatial gradients and vector flux balances for integrating two-dimensional density of states to compute total carrier sheet concentration."
    },
    "calculusintegrationtechniques_l7_q2": {
        "correct": 1,
        "exp": "The governing formulation for Analytical Integration of Carrier Density in Quantum Wells is $$n_{2D} = \\int_{E_1}^\\infty D_{2D} f_{\\text{FD}}(E) \\, dE = \\frac{m^* k_B T}{\\pi \\hbar^2} \\ln\\left( 1 + \\exp\\left(\\frac{E_F - E_1}{k_B T}\\right) \\right)$$, which provides the exact analytical definition and operational operator structure for integrating two-dimensional density of states to compute total carrier sheet concentration."
    },
    "calculusintegrationtechniques_l7_q3": {
        "correct": 1,
        "exp": "In advanced 3D chiplet and plasma chamber modeling, multivariable vector calculus provides the field operators governing heat, charge, and mass transport during integrating two-dimensional density of states to compute total carrier sheet concentration."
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
        "title": "Integration Techniques Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in integration by substitution (the reverse chain rule) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Integration Techniques Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in integration by parts (the reverse product rule) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Integration Techniques Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in trigonometric integrals and power reductions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Integration Techniques Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in trigonometric substitution for radical forms and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Integration Techniques Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in partial fraction decomposition for rational functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Integration Techniques Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the weierstrass half-angle tangent substitution and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Integration Techniques Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in analytical integration of carrier density in quantum wells and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcinteg' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-INTEGRATION-TECHNIQUES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusintegrationtechniques_1() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusintegrationtechniques_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_2() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusintegrationtechniques_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_3() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusintegrationtechniques_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_4() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusintegrationtechniques_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_5() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusintegrationtechniques_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_6() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusintegrationtechniques_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegrationtechniques_7() {

                var v1 = parseFloat(document.getElementById('calculusintegrationtechniques_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegrationtechniques_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusintegrationtechniques_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusintegrationtechniques_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusintegrationtechniques_1();
    updateLab_calculusintegrationtechniques_2();
    updateLab_calculusintegrationtechniques_3();
    updateLab_calculusintegrationtechniques_4();
    updateLab_calculusintegrationtechniques_5();
    updateLab_calculusintegrationtechniques_6();
    updateLab_calculusintegrationtechniques_7();
    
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
