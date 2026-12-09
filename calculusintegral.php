<?php
// CFS Integral Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Integral Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Integral Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Integral calculus studies accumulation. The definite integral int_a^b f(x)dx represents area, volume, total mass, total charge, total energy, probability, particle flux, and deposited film amount.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusintegral.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Integral Calculus | CFS Masterclasses">
    <meta property="og:description" content="Integral calculus studies accumulation. The definite integral int_a^b f(x)dx represents area, volume, total mass, total charge, total energy, probability, particle flux, and deposited film amount.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusintegral.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusintegral.php" style="color: #76b900; font-weight: 700;">Integral Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Definite Integrals & Continuous Accumulation
    </div>
    <h1>Integral Calculus</h1>
    <p>Integral calculus studies accumulation. The definite integral int_a^b f(x)dx represents area, volume, total mass, total charge, total energy, probability, particle flux, and deposited film amount.</p>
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

<!-- LEVEL 1: THE CONCEPT OF CONTINUOUS ACCUMULATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Concept of Continuous Accumulation (Tier 1)</div>
            <div class="level-subtitle">Transitioning from discrete summation of finite quantities to continuous accumulation over intervals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Concept of Continuous Accumulation</h3>
                <p>Continuous accumulation describes a quantity building up smoothly and continuously over an interval rather than in discrete, separate chunks, with the Riemann sum providing the foundational approximation technique that slices this continuous process into many small, nearly-constant pieces and adds them together.</p>
                <p>As the number of slices increases without bound and each individual slice's width shrinks toward zero, the Riemann sum approximation becomes arbitrarily accurate, motivating the definite integral as the exact limiting value this increasingly fine slicing process approaches.</p>
                <ul>
                    <li>Smooth Continuous Buildup: Describing a quantity building up smoothly and continuously over an interval, not in discrete chunks.</li><li>Riemann Sum Approximation: Providing the foundational approximation technique slicing the process into many small pieces.</li><li>Increasingly Fine Slicing: Increasing the number of slices without bound while each slice's width shrinks toward zero.</li><li>Exact Limiting Value Motivation: Motivating the definite integral as the exact value this increasingly fine process approaches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^b f(x)\,dx = \lim_{n\to\infty} \sum_{i=1}^{n} f(x_i^*)\,\Delta x$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Concept of Continuous Accumulation</h3>
                <p>Quantitatively approximating continuous accumulation means constructing a Riemann sum explicitly for a specific function using a chosen number of slices, computing each slice's contribution, and summing them to obtain a numerical approximation to the true accumulated total.</p>
                <p>Comparing this approximation against the true value obtained through an exact antiderivative evaluation, when one is available, demonstrates concretely how the approximation improves as slice count increases, building intuition for the limiting process before more abstract limit arguments are required.</p>
                <ul>
                    <li>Explicit Riemann Sum Construction: Constructing a Riemann sum explicitly for a specific function using a chosen number of slices.</li><li>Numerical Approximation Production: Computing each slice's contribution and summing for a numerical approximation.</li><li>Exact-Value Comparison: Comparing the approximation against the true value from an exact antiderivative evaluation when available.</li><li>Concrete Improvement Demonstration: Demonstrating concretely how approximation improves as slice count increases.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} S_4 = \sum_{i=1}^{4} f(x_i^*)\,\Delta x \\ f = x^2 \text{ on } [0, 2],\ \text{right endpoints: } S_4 = 3.75 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Concept of Continuous Accumulation</h3>
                <p>Semiconductor process modeling tracks a continuously accumulating physical quantity, such as total deposited film mass during a continuous deposition process, using exactly this Riemann-sum-to-integral framework applied to a known, continuously-varying deposition rate function.</p>
                <p>Recognizing a process-engineering accumulation question as fundamentally a definite integral problem lets an engineer apply this course's systematic accumulation techniques directly, rather than approaching each new accumulating physical quantity as an unfamiliar puzzle each time.</p>
                <ul>
                    <li>Continuously Accumulating Physical Quantity: Tracking a quantity like total deposited film mass during a continuous process.</li><li>Framework Application: Applying exactly this Riemann-sum-to-integral framework to a known deposition rate function.</li><li>Definite Integral Recognition: Recognizing a process-engineering accumulation question as fundamentally a definite integral problem.</li><li>Systematic Technique Application: Applying systematic accumulation techniques directly rather than an ad-hoc approach each time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} m = \int_0^T \dot{m}(t)\,dt \\ \text{(mass from a varying deposition rate)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l1_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l1_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l1_c1_val').innerText = this.value + ''; updateLab_calculusintegral_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l1_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l1_c2_val').innerText = this.value + ''; updateLab_calculusintegral_1();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l1_q1">
            <div class="quiz-q-text">How is the definite integral $\int_a^b f(x)\,dx$ defined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q1', 0)">A) As the limit of Riemann sums $\sum f(x_i^*)\Delta x$ as the slices shrink</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q1', 1)">B) As the maximum of $f$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q1', 2)">C) As $f(a) \cdot (b - a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q1', 3)">D) As $f(b) - f(a)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l1_q2">
            <div class="quiz-q-text">Using a right-endpoint Riemann sum with $4$ slices, what is the estimate of $\int_0^2 x^2\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q2', 0)">A) $2.67$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q2', 1)">B) $3.75$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q2', 2)">C) $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q2', 3)">D) $1.75$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l1_q3">
            <div class="quiz-q-text">Why is deposited mass computed as $\int_0^T \dot{m}(t)\,dt$ rather than $\dot{m} \cdot T$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q3', 0)">A) Because $T$ is unknown.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q3', 1)">B) They are always equal.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q3', 2)">C) Because the deposition rate varies during the step, and only the integral accounts for that variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l1_q3', 3)">D) Because mass is negative.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Integral Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the concept of continuous accumulation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE DEFINITE INTEGRAL AS SIGNED NET AREA (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Definite Integral as Signed Net Area (Tier 2)</div>
            <div class="level-subtitle">Interpreting definite integrals as net signed area between the integrand curve and the x-axis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Definite Integral as Signed Net Area</h3>
                <p>The definite integral represents signed net area between a function's graph and the horizontal axis, with area above the axis contributing positively and area below the axis contributing negatively, meaning the integral's value represents net area rather than total unsigned area.</p>
                <p>This signed-area interpretation directly parallels the net-displacement-versus-total-distance distinction covered elsewhere in this course, since a function that dips below the axis and then rises back above it has positive and negative area contributions that partially cancel in the net integral result.</p>
                <ul>
                    <li>Signed Net Area Representation: Representing signed net area between a function's graph and the horizontal axis.</li><li>Above-Below Sign Convention: Contributing positively above the axis and negatively below it.</li><li>Net-vs-Total Distinction: Representing net area rather than total unsigned area through this signed convention.</li><li>Parallel to Net Displacement: Paralleling the net-displacement-versus-total-distance distinction covered elsewhere in this course.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^b f(x)\,dx = A_{\text{above}} - A_{\text{below}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Definite Integral as Signed Net Area</h3>
                <p>Quantitatively computing signed net area means evaluating the definite integral directly through an antiderivative, with a negative result indicating the function spent more weighted time below the axis than above it across the interval of integration.</p>
                <p>Computing total unsigned area instead, when that's the actual quantity of interest rather than net area, requires first identifying where the function crosses the axis, splitting the integral at each crossing point, and summing the absolute value of each piece separately.</p>
                <ul>
                    <li>Direct Antiderivative Evaluation: Evaluating the definite integral directly through an antiderivative for signed net area.</li><li>Negative Result Interpretation: Indicating the function spent more weighted time below the axis than above when negative.</li><li>Axis-Crossing Identification: Identifying where the function crosses the axis as the first step for total unsigned area.</li><li>Split-and-Sum-Absolute Procedure: Splitting at each crossing and summing the absolute value of each piece separately.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_0^2 (x - 1)\,dx = 0 \\ \int_0^2 |x - 1|\,dx = 1 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Definite Integral as Signed Net Area</h3>
                <p>Semiconductor current measurement over a time interval where current direction reverses, such as during an AC half-cycle, produces a signed integral whose net value represents net charge transfer, a physically distinct quantity from the total unsigned charge that flowed in either direction.</p>
                <p>Correctly interpreting whether a circuit measurement calls for net charge or total charge magnitude directly determines whether the signed or unsigned integral interpretation covered in this level is the physically appropriate quantity for a specific circuit analysis question.</p>
                <ul>
                    <li>Reversing-Current Signed Integral: Producing a signed integral from current measurement over an interval where direction reverses.</li><li>Net Charge Transfer Representation: Representing net charge transfer as a physically distinct quantity from total charge.</li><li>Physically Distinct Quantities: Distinguishing net charge transfer from the total unsigned charge flowing in either direction.</li><li>Interpretation-Dependent Correctness: Determining the physically appropriate signed or unsigned interpretation for a specific question.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} Q_{\text{net}} = \int_0^T I\,dt \\ Q_{\text{moved}} = \int_0^T |I|\,dt \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l2_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l2_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l2_c1_val').innerText = this.value + ''; updateLab_calculusintegral_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l2_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l2_c2_val').innerText = this.value + ''; updateLab_calculusintegral_2();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l2_q1">
            <div class="quiz-q-text">What does the definite integral measure when $f$ is negative on part of the interval?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q1', 0)">A) Only the area above</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q1', 1)">B) Only the area below</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q1', 2)">C) Total area, always positive</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q1', 3)">D) Signed net area: area above the axis minus area below</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l2_q2">
            <div class="quiz-q-text">What are $\int_0^2 (x - 1)\,dx$ and $\int_0^2 |x - 1|\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q2', 0)">A) $0$ and $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q2', 1)">B) $1$ and $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q2', 2)">C) $2$ and $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q2', 3)">D) $0$ and $2$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l2_q3">
            <div class="quiz-q-text">An AC current flows back and forth through a contact. Which integral relates to heating and wear?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q3', 0)">A) $\int I\,dt$, the net charge</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q3', 1)">B) $\int |I|\,dt$ or $\int I^2 R\,dt$, which count flow in both directions</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q3', 2)">C) Neither</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l2_q3', 3)">D) $I(T) - I(0)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Integral Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the definite integral as signed net area and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LINEARITY, ADDITIVITY AND DOMINANCE PROPERTIES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Linearity, Additivity and Dominance Properties (Tier 3)</div>
            <div class="level-subtitle">Fundamental algebraic laws governing scaling, partitioning intervals, and bounding integrals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Linearity, Additivity and Dominance Properties</h3>
                <p>Linearity, additivity, and dominance are three foundational properties every definite integral satisfies: linearity lets sums and constant multiples be integrated piece by piece, additivity lets an interval be split at any interior point and integrated separately, and dominance preserves ordering between functions through integration.</p>
                <p>These three properties together form the algebraic toolkit that makes definite integrals computationally manageable, letting a complicated integration problem be decomposed into simpler pieces, split across convenient sub-intervals, or bounded using a known comparison function, exactly as needed.</p>
                <ul>
                    <li>Three Foundational Properties: Satisfying linearity, additivity, and dominance as three foundational integral properties.</li><li>Piece-by-Piece Linear Decomposition: Letting sums and constant multiples be integrated piece by piece via linearity.</li><li>Interior-Point Splitting: Letting an interval be split at any interior point and integrated separately via additivity.</li><li>Order-Preserving Dominance: Preserving ordering between functions through integration via the dominance property.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_a^b (f + g) = \int_a^b f + \int_a^b g \\ \int_a^c f = \int_a^b f + \int_b^c f \\ f \le g \implies \int_a^b f \le \int_a^b g \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Linearity, Additivity and Dominance Properties</h3>
                <p>Quantitatively applying additivity means splitting a single definite integral into two or more pieces at a convenient interior point, computing each piece independently, and summing the results, a decomposition particularly valuable when a function's formula changes at that specific interior point.</p>
                <p>Quantitatively applying the dominance property means establishing a bound on an integral's value without necessarily computing it exactly, by comparing the integrand against a known function and concluding the integral must lie between the corresponding bounding integrals' values.</p>
                <ul>
                    <li>Convenient-Point Splitting: Splitting a single integral into pieces at a convenient interior point for independent computation.</li><li>Piecewise-Formula Value: Becoming particularly valuable when a function's formula changes at that specific interior point.</li><li>Bound Establishment Without Exact Computation: Establishing a bound on an integral's value without computing it exactly.</li><li>Comparison-Based Bounding: Comparing the integrand against a known function to conclude a bounding range for the integral.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_0^3 |x - 1|\,dx = \int_0^1 (1 - x)\,dx + \int_1^3 (x - 1)\,dx \\ = \tfrac{1}{2} + 2 = \tfrac{5}{2} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Linearity, Additivity and Dominance Properties</h3>
                <p>TCAD device simulations split a device's total current integral at a boundary between two distinct physical regions, such as the junction between n-type and p-type material, applying additivity to compute each region's own contribution separately before summing them into the device's total current.</p>
                <p>The dominance property gives process engineers a quick, computationally cheap way to bound a simulation's predicted current within known physical limits before running the full, computationally expensive simulation, catching an obviously unphysical result early in the design process.</p>
                <ul>
                    <li>Device-Boundary Current Splitting: Splitting a total current integral at a boundary between two distinct physical device regions.</li><li>Region-Separate Contribution Computation: Computing each region's own contribution separately before summing into total current.</li><li>Quick Cheap Bounding: Giving a quick, computationally cheap way to bound predicted current within known physical limits.</li><li>Early Error Catching: Catching an obviously unphysical result early before running the full expensive simulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I = \int_{n\text{-region}} \mathbf{J}\cdot d\mathbf{A} + \int_{p\text{-region}} \mathbf{J}\cdot d\mathbf{A} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l3_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l3_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l3_c1_val').innerText = this.value + ''; updateLab_calculusintegral_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l3_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l3_c2_val').innerText = this.value + ''; updateLab_calculusintegral_3();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l3_q1">
            <div class="quiz-q-text">What does the additivity property $\int_a^c f = \int_a^b f + \int_b^c f$ allow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q1', 0)">A) Removing limits</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q1', 1)">B) Multiplying integrals</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q1', 2)">C) Splitting an integral at an interior point, for example where a formula changes</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q1', 3)">D) Changing the integrand</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l3_q2">
            <div class="quiz-q-text">What is $\int_0^3 |x - 1|\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q2', 0)">A) $3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q2', 1)">B) $\frac{3}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q2', 2)">C) $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q2', 3)">D) $\frac{5}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l3_q3">
            <div class="quiz-q-text">If $0 \le f(x) \le 3$ on $[0, 4]$, what bounds hold for $\int_0^4 f\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q3', 0)">A) Between $0$ and $12$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q3', 1)">B) Between $3$ and $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q3', 2)">C) No bounds</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l3_q3', 3)">D) Between $0$ and $3$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Integral Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in linearity, additivity and dominance properties and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PHYSICAL ACCUMULATION ACROSS SCIENTIFIC DISCIPLINES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Physical Accumulation Across Scientific Disciplines (Tier 4)</div>
            <div class="level-subtitle">Calculating total charge from current, total work from force, and total mass from density.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Physical Accumulation Across Scientific Disciplines</h3>
                <p>Physical accumulation using definite integrals appears across nearly every scientific discipline, converting a known instantaneous rate function in that discipline, be it velocity, current, power, or reaction rate, into the corresponding total accumulated quantity over a specified interval.</p>
                <p>Recognizing this common underlying mathematical structure across superficially different disciplines, physics, chemistry, electrical engineering, lets the same definite integral techniques covered throughout this course transfer directly between fields rather than requiring separate accumulation theory for each discipline.</p>
                <ul>
                    <li>Cross-Disciplinary Accumulation Appearance: Appearing across nearly every scientific discipline using definite integrals.</li><li>Rate-to-Total Conversion: Converting a known instantaneous rate function into the corresponding total accumulated quantity.</li><li>Common Underlying Structure: Recognizing the same common underlying mathematical structure across superficially different disciplines.</li><li>Direct Cross-Field Transfer: Transferring the same techniques directly between fields rather than requiring separate theory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{total} = \int_a^b \text{rate}(t)\,dt$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Physical Accumulation Across Scientific Disciplines</h3>
                <p>Quantitatively applying this universal accumulation pattern to a specific discipline's rate function means substituting that discipline's own specific rate expression into the general definite integral framework and evaluating using the techniques covered throughout this course.</p>
                <p>Translating between disciplines' different notations and variable names, while recognizing the identical underlying mathematical structure, is the genuine operator-mechanics skill this level develops, since the integration techniques themselves don't change regardless of what the variables happen to be named.</p>
                <ul>
                    <li>Specific Rate Expression Substitution: Substituting a discipline's own specific rate expression into the general integral framework.</li><li>Framework-Wide Technique Application: Evaluating using the techniques covered throughout this course regardless of discipline.</li><li>Cross-Notation Translation Skill: Translating between disciplines' different notations while recognizing identical structure.</li><li>Variable-Name-Independent Techniques: Keeping integration techniques unchanged regardless of what the variables happen to be named.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} N(t) = \int_0^t r(\tau)\,d\tau \ \text{(moles)} \\ Q(t) = \int_0^t I(\tau)\,d\tau \ \text{(charge)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Physical Accumulation Across Scientific Disciplines</h3>
                <p>Automotive semiconductor process engineering draws on this universal accumulation pattern constantly, whether computing total implanted dose from implant flux, total deposited thickness from deposition rate, or total thermal budget from a temperature-time profile, all the same underlying integral structure.</p>
                <p>Recognizing this shared structure across seemingly different automotive process steps lets a single process engineer competent in definite integral techniques confidently handle accumulation questions across implant, deposition, etch, and anneal modules without needing separate specialized training for each.</p>
                <ul>
                    <li>Universal Process-Engineering Pattern: Drawing on the same accumulation pattern across dose, thickness, and thermal budget calculations.</li><li>Shared Structure Across Steps: Sharing the same underlying integral structure across seemingly different automotive process steps.</li><li>Cross-Module Competence: Letting one engineer confidently handle accumulation questions across implant, deposition, etch, and anneal.</li><li>Avoided Specialized Training: Avoiding the need for separate specialized training for each individual process module.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{dose} = \int \phi\,dt,\quad \text{thickness} = \int r\,dt \\ \text{thermal budget} = \int D(T(t))\,dt \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l4_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l4_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l4_c1_val').innerText = this.value + ''; updateLab_calculusintegral_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l4_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l4_c2_val').innerText = this.value + ''; updateLab_calculusintegral_4();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l4_q1">
            <div class="quiz-q-text">What common structure links dose, film thickness and charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q1', 0)">A) They are all constants.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q1', 1)">B) Each is the time integral of a rate: flux, deposition rate or current.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q1', 2)">C) They all equal zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q1', 3)">D) They are unrelated.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l4_q2">
            <div class="quiz-q-text">A current $I(t) = 2t\,\text{mA}$ flows for $3\,\text{s}$. How much charge passes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q2', 0)">A) $3\,\text{mC}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q2', 1)">B) $6\,\text{mC}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q2', 2)">C) $9\,\text{mC}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q2', 3)">D) $18\,\text{mC}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l4_q3">
            <div class="quiz-q-text">Why is a thermal budget written as $\int D(T(t))\,dt$ rather than peak temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q3', 0)">A) Because $D$ is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q3', 1)">B) Because time does not matter.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q3', 2)">C) Because peak temperature is unmeasurable.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l4_q3', 3)">D) Because dopant motion accumulates over the whole time-temperature history, weighted by the strongly temperature-dependent diffusivity.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Integral Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in physical accumulation across scientific disciplines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: AVERAGE VALUE OF A CONTINUOUS FUNCTION (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Average Value of a Continuous Function (Tier 5)</div>
            <div class="level-subtitle">The mean height theorem computing average temperature, voltage, or process rate over a domain.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Average Value of a Continuous Function</h3>
                <p>The average value of a continuous function over an interval is defined as the definite integral of that function divided by the interval's length, a natural generalization of the ordinary discrete average that extends the familiar arithmetic-mean concept to a continuum of infinitely many values.</p>
                <p>The mean value theorem for integrals guarantees that this average value is actually achieved by the function at some specific point within the interval, a geometric fact ensuring the average value concept remains physically meaningful rather than merely a computed abstraction.</p>
                <ul>
                    <li>Integral-Divided-by-Length Definition: Defining average value as the definite integral divided by the interval's length.</li><li>Discrete-Average Generalization: Generalizing the ordinary discrete average to a continuum of infinitely many values.</li><li>Mean Value Theorem Guarantee: Guaranteeing this average value is actually achieved by the function at some specific point.</li><li>Physical Meaningfulness Assurance: Ensuring the average value concept remains physically meaningful, not merely an abstraction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f_{\text{avg}} = \frac{1}{b - a}\int_a^b f(x)\,dx \\ \exists\, c \in [a, b]:\ f(c) = f_{\text{avg}} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Average Value of a Continuous Function</h3>
                <p>Quantitatively computing a function's average value over a specific interval means evaluating the definite integral explicitly and dividing by the interval length, a direct two-step calculation once the antiderivative is known.</p>
                <p>Locating the specific point where the mean value theorem's guaranteed value is actually achieved, rather than merely confirming such a point exists, requires solving the equation f of c equals the computed average value explicitly for c, an additional step beyond merely computing the average itself.</p>
                <ul>
                    <li>Direct Two-Step Calculation: Evaluating the definite integral and dividing by interval length as a direct two-step calculation.</li><li>Antiderivative-Dependent Simplicity: Requiring only a direct calculation once the antiderivative is known.</li><li>Specific-Point Location: Locating the specific point where the guaranteed value is actually achieved, beyond mere existence.</li><li>Additional Equation-Solving Step: Requiring solving f(c) equals the average explicitly, an additional step beyond computing the average.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f_{\text{avg}} = \frac{1}{2}\int_0^2 x^2\,dx = \frac{4}{3} \\ c^2 = \frac{4}{3} \implies c = \frac{2}{\sqrt{3}} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Average Value of a Continuous Function</h3>
                <p>Semiconductor thermal budget calculations compute a process step's average temperature over its duration directly from this average value formula, a summary quantity that characterizes a complex, time-varying temperature profile with a single representative number engineers can compare across different process recipes.</p>
                <p>This average-value summary is particularly valuable for comparing process recipes with superficially different temperature-time profile shapes, since two recipes with the same average temperature but different profile shapes can be meaningfully compared on this single dimension despite their detailed differences.</p>
                <ul>
                    <li>Direct Average Temperature Computation: Computing a process step's average temperature over its duration directly from the formula.</li><li>Single Representative Number: Characterizing a complex, time-varying temperature profile with a single representative number.</li><li>Cross-Recipe Comparison Value: Letting engineers compare different process recipes using this summary quantity.</li><li>Shape-Independent Meaningful Comparison: Comparing recipes with different profile shapes meaningfully on this single dimension.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{avg}} = \frac{1}{t_p}\int_0^{t_p} T(t)\,dt$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l5_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l5_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l5_c1_val').innerText = this.value + ''; updateLab_calculusintegral_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l5_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l5_c2_val').innerText = this.value + ''; updateLab_calculusintegral_5();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l5_q1">
            <div class="quiz-q-text">What is the average value of $f$ on $[a, b]$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q1', 0)">A) $\frac{1}{b - a}\int_a^b f(x)\,dx$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q1', 1)">B) $\max f$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q1', 2)">C) $f\left(\frac{a + b}{2}\right)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q1', 3)">D) $\frac{f(a) + f(b)}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l5_q2">
            <div class="quiz-q-text">What is the average of $f(x) = x^2$ on $[0, 2]$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q2', 0)">A) $1$, the midpoint value</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q2', 1)">B) $\frac{4}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q2', 2)">C) $2$, the average of the endpoint values</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q2', 3)">D) $\frac{8}{3}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l5_q3">
            <div class="quiz-q-text">A recipe's average temperature equals a target, but its diffusion result is off. Why can this happen?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q3', 0)">A) Because the integral was zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q3', 1)">B) Because averages are always wrong.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q3', 2)">C) Because diffusion depends exponentially on temperature, so the average of $D(T)$ is not $D$ of the average $T$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l5_q3', 3)">D) Because time was too short.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Integral Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in average value of a continuous function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: RIEMANN-STIELTJES AND LEBESGUE MEASURE GENERALIZATIONS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Riemann-Stieltjes and Lebesgue Measure Generalizations (Tier 6)</div>
            <div class="level-subtitle">Integrating with respect to non-uniform measures and accumulating discontinuous physical properties.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Riemann-Stieltjes and Lebesgue Measure Generalizations</h3>
                <p>The Riemann-Stieltjes integral generalizes the ordinary Riemann integral by integrating with respect to a general function rather than simply x, allowing accumulation to be weighted non-uniformly according to how rapidly that general function itself changes across the interval.</p>
                <p>Lebesgue measure generalizes integration even further by redefining what it means to measure a set's size in the first place, enabling integration of a far broader class of functions than Riemann integration, including functions too pathological for the Riemann framework to handle at all.</p>
                <ul>
                    <li>Weighting-Function Generalization: Generalizing Riemann integration by integrating with respect to a general function rather than x.</li><li>Non-Uniform Weighted Accumulation: Allowing accumulation weighted non-uniformly according to the weighting function's own rate of change.</li><li>Measure Redefinition: Redefining what it means to measure a set's size as the foundation of Lebesgue generalization.</li><li>Broader Function Class: Enabling integration of a far broader class of functions, including Riemann-pathological ones.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_a^b f(x)\,dg(x) = \lim \sum f(x_i^*)\,[g(x_i) - g(x_{i-1})] \\ \text{(Riemann-Stieltjes)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Riemann-Stieltjes and Lebesgue Measure Generalizations</h3>
                <p>Quantitatively evaluating a Riemann-Stieltjes integral for a specific weighting function means recognizing that when the weighting function is simply x itself, the integral reduces exactly to the ordinary Riemann integral covered throughout the rest of this course.</p>
                <p>Recognizing which physical accumulation scenarios genuinely require the Riemann-Stieltjes or Lebesgue generalization, rather than the ordinary Riemann framework being sufficient, is the conceptual judgment this level develops, since most practical engineering accumulation problems don't actually require this additional generality.</p>
                <ul>
                    <li>Reduction-to-Ordinary-Riemann Check: Recognizing the integral reduces to the ordinary Riemann integral when the weighting function is x.</li><li>Consistency Verification: Verifying this reduction confirms consistency with the rest of this course's Riemann framework.</li><li>Generalization-Necessity Judgment: Developing conceptual judgment about which scenarios genuinely require the generalization.</li><li>Practical Sufficiency Recognition: Recognizing most practical engineering problems don't actually require this additional generality.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} g(x) = x \implies \int f\,dg = \int f\,dx \\ g \text{ differentiable} \implies \int f\,dg = \int f\,g'\,dx \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Riemann-Stieltjes and Lebesgue Measure Generalizations</h3>
                <p>Advanced semiconductor statistical models occasionally require integrating with respect to a non-uniform probability measure, such as a non-uniform dopant distribution's own measure, exactly the kind of generalized weighted accumulation the Riemann-Stieltjes framework covered in this level formalizes.</p>
                <p>Recognizing when a semiconductor statistics problem genuinely requires this measure-theoretic generalization, rather than an ordinary weighted average computed through standard Riemann techniques being perfectly sufficient, prevents unnecessary mathematical overhead in routine engineering calculations.</p>
                <ul>
                    <li>Non-Uniform Measure Integration: Requiring integration with respect to a non-uniform probability measure in advanced statistical models.</li><li>Dopant Distribution Measure Example: Illustrating this through a non-uniform dopant distribution's own measure.</li><li>Formalization Match: Matching exactly the generalized weighted accumulation the Riemann-Stieltjes framework formalizes.</li><li>Unnecessary Overhead Prevention: Preventing unnecessary mathematical overhead when ordinary Riemann techniques would suffice.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbb{1}_{\mathbb{Q}}(x):\ \text{not Riemann integrable} \\ \int_0^1 \mathbb{1}_{\mathbb{Q}}\,d\mu = 0 \ \text{(Lebesgue)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l6_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l6_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l6_c1_val').innerText = this.value + ''; updateLab_calculusintegral_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l6_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l6_c2_val').innerText = this.value + ''; updateLab_calculusintegral_6();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l6_q1">
            <div class="quiz-q-text">What does the Riemann-Stieltjes integral $\int f\,dg$ add to the ordinary integral?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q1', 0)">A) Two dimensions</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q1', 1)">B) Complex numbers</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q1', 2)">C) Nothing</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q1', 3)">D) Weighting by increments of a function $g$ instead of by $dx$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l6_q2">
            <div class="quiz-q-text">For $g(x) = x^2$, what is $\int_0^1 x\,dg(x)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q2', 0)">A) $\frac{2}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q2', 2)">C) $\frac{1}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q2', 3)">D) $\frac{1}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l6_q3">
            <div class="quiz-q-text">Why is the indicator of the rationals $\mathbb{1}_{\mathbb{Q}}$ integrable in the Lebesgue sense but not the Riemann sense?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q3', 0)">A) Because it is continuous.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q3', 1)">B) Because every interval contains both rationals and irrationals, so Riemann sums never settle, while the rationals have Lebesgue measure zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q3', 2)">C) Because it is always $1$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l6_q3', 3)">D) Because it is negative.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Integral Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in riemann-stieltjes and lebesgue measure generalizations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: TOTAL FILM THICKNESS ACCUMULATION IN ATOMIC LAYER DEPOSITION (ALD) (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Total Film Thickness Accumulation in Atomic Layer Deposition (ALD) (Tier 7)</div>
            <div class="level-subtitle">Integrating instantaneous deposition rates over multiple purge and pulse cycles.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Total Film Thickness Accumulation in Atomic Layer Deposition (ALD)</h3>
                <p>Total film thickness accumulation in atomic layer deposition sums the thickness contribution from each individual deposition cycle, a naturally discrete accumulation process that this course's continuous accumulation framework models as a limiting case when cycle count becomes large and per-cycle thickness becomes small.</p>
                <p>This capstone application synthesizes the course's entire arc, continuous accumulation, signed and unsigned interpretation, linearity and additivity, average value, into the concrete, production-critical task of predicting total deposited film thickness across an entire ALD process recipe.</p>
                <ul>
                    <li>Per-Cycle Thickness Summation: Summing the thickness contribution from each individual deposition cycle.</li><li>Discrete-to-Continuous Limiting Case: Modeling this naturally discrete process as a limiting case of the continuous framework.</li><li>Capstone Synthesis: Synthesizing the course's entire arc into this concrete, production-critical ALD prediction task.</li><li>Full-Recipe Thickness Prediction: Predicting total deposited film thickness across an entire ALD process recipe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{\text{total}} = \sum_{k=1}^{N} \delta_k \approx N \cdot \text{GPC} \\ \text{(growth per cycle)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Total Film Thickness Accumulation in Atomic Layer Deposition (ALD)</h3>
                <p>Quantitatively predicting total ALD film thickness for a realistic process recipe means applying linearity to decompose the total thickness into contributions from different precursor chemistries, additivity to split the accumulation across distinct process phases, and average value to characterize per-cycle thickness consistency.</p>
                <p>This computation draws together nearly every technique covered throughout this course applied to one real deposition process dataset, Riemann-sum-based discrete-to-continuous modeling, signed accumulation interpretation, and the universal rate-to-total accumulation pattern shared across scientific disciplines.</p>
                <ul>
                    <li>Linearity-Based Precursor Decomposition: Decomposing total thickness into contributions from different precursor chemistries via linearity.</li><li>Additivity-Based Phase Splitting: Splitting accumulation across distinct process phases via additivity.</li><li>Average-Value Consistency Characterization: Characterizing per-cycle thickness consistency using average value.</li><li>Full-Course Technique Convergence: Drawing together discrete-to-continuous modeling, signed accumulation, and the universal pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{\text{stack}} = N_A\,\text{GPC}_A + N_B\,\text{GPC}_B \\ \text{(nanolaminate of materials } A, B) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Total Film Thickness Accumulation in Atomic Layer Deposition (ALD)</h3>
                <p>Automotive-grade ALD process qualification ultimately requires this total thickness accumulation prediction to match measured film thickness data accurately enough that resulting dielectric reliability specifications hold across every cycle count and precursor chemistry variation the production process encounters.</p>
                <p>This final capstone module closes the course's entire arc: from defining continuous accumulation in Tier 1 through predicting a genuinely qualifiable automotive ALD film thickness here, the definite integral concept becomes load-bearing infrastructure for automotive semiconductor manufacturing precision.</p>
                <ul>
                    <li>Automotive Thickness Matching Requirement: Requiring accurate matching to measured film thickness data for ALD qualification.</li><li>Full Process-Variation Coverage: Holding dielectric reliability specifications across every cycle count and precursor variation.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's continuous accumulation to this qualifiable ALD prediction.</li><li>Load-Bearing Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |t_{\text{pred}} - t_{\text{meas}}| < \delta \\ \text{across cycle count and precursor lots} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Definite Integral Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous accumulation, definite integrals, signed area, physical totals, and measure conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Integration Limit b</span><span class="ctrl-val" id="calculusintegral_l7_c1_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l7_c1" min="0.5" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusintegral_l7_c1_val').innerText = this.value + ''; updateLab_calculusintegral_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusintegral_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusintegral_l7_c2" min="0.1" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculusintegral_l7_c2_val').innerText = this.value + ''; updateLab_calculusintegral_7();">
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
                <div class="ro-label">Accumulated Integral Value I</div>
                <div class="ro-val" id="calculusintegral_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusintegral_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusintegral_l7_q1">
            <div class="quiz-q-text">How is total ALD film thickness related to cycle count?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q1', 0)">A) Inversely</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q1', 1)">B) Exponentially</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q1', 2)">C) Approximately $N \cdot \text{GPC}$, since each self-limiting cycle adds a nearly fixed amount</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q1', 3)">D) It is independent of $N$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l7_q2">
            <div class="quiz-q-text">An ALD process grows $1.1\,\text{\AA}$ per cycle. About how many cycles give $11\,\text{nm}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q2', 0)">A) $1000$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q2', 1)">B) $11$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q2', 2)">C) $10$</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q2', 3)">D) $100$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusintegral_l7_q3">
            <div class="quiz-q-text">Why might the first few ALD cycles deposit less than the steady growth per cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q3', 0)">A) Because of nucleation delay: the starting surface has fewer reactive sites until the film begins to cover it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q3', 1)">B) Because the precursor is absent.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q3', 2)">C) Because ALD is not self-limiting.</button>                <button class="quiz-option" onclick="checkQuiz('calculusintegral_l7_q3', 3)">D) Because the tool is cold.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusintegral_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Integral Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in total film thickness accumulation in atomic layer deposition (ald) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcinteg7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Master of Accumulation & Measures</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-INTEGRAL-L1-00000000-VERIFIED</div>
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
    "calculusintegral_l1_q1": {
        "correct": 0,
        "exp": "The integral adds up thin slices of height $f(x_i^*)$ and width $\\Delta x$, then takes the limit as the slices become infinitely thin."
    },
    "calculusintegral_l1_q2": {
        "correct": 1,
        "exp": "$\\Delta x = 0.5$ and the right endpoints are $0.5, 1, 1.5, 2$. The sum is $0.5(0.25 + 1 + 2.25 + 4) = 3.75$. The exact value is $\\frac{8}{3} \\approx 2.67$, so right endpoints overestimate an increasing function."
    },
    "calculusintegral_l1_q3": {
        "correct": 2,
        "exp": "$\\dot{m} \\cdot T$ assumes a constant rate. Integration handles ramps, transients and drifts correctly."
    },
    "calculusintegral_l2_q1": {
        "correct": 3,
        "exp": "Regions below the axis contribute negatively. To get total area, integrate $|f|$ instead."
    },
    "calculusintegral_l2_q2": {
        "correct": 0,
        "exp": "The two triangles of area $\\frac{1}{2}$ cancel in the signed integral but add in the absolute one."
    },
    "calculusintegral_l2_q3": {
        "correct": 1,
        "exp": "Net charge can be near zero while a lot of charge moves. Heating depends on $I^2$, and electromigration on current magnitude and direction."
    },
    "calculusintegral_l3_q1": {
        "correct": 2,
        "exp": "Piecewise functions and absolute values are integrated by splitting at the points where their formulas change."
    },
    "calculusintegral_l3_q2": {
        "correct": 3,
        "exp": "Split at $x = 1$: $\\int_0^1 (1 - x)\\,dx = \\frac{1}{2}$ and $\\int_1^3 (x - 1)\\,dx = 2$, for a total of $\\frac{5}{2}$."
    },
    "calculusintegral_l3_q3": {
        "correct": 0,
        "exp": "Dominance gives $\\int_0^4 0\\,dx \\le \\int f \\le \\int_0^4 3\\,dx$, so $0 \\le \\int f \\le 12$."
    },
    "calculusintegral_l4_q1": {
        "correct": 1,
        "exp": "Accumulated quantity equals the integral of its rate. Recognizing this pattern lets one method serve many process modules."
    },
    "calculusintegral_l4_q2": {
        "correct": 2,
        "exp": "$Q = \\int_0^3 2t\\,dt = t^2\\big|_0^3 = 9\\,\\text{mC}$."
    },
    "calculusintegral_l4_q3": {
        "correct": 3,
        "exp": "Two recipes with the same peak can produce very different diffusion. The integral captures total exposure."
    },
    "calculusintegral_l5_q1": {
        "correct": 0,
        "exp": "The average is total accumulation divided by interval length. It generally differs from the average of the endpoint values."
    },
    "calculusintegral_l5_q2": {
        "correct": 1,
        "exp": "$\\frac{1}{2}\\int_0^2 x^2\\,dx = \\frac{1}{2}\\cdot\\frac{8}{3} = \\frac{4}{3}$. By the mean value theorem for integrals, $f(c) = \\frac{4}{3}$ at $c = \\frac{2}{\\sqrt{3}}$."
    },
    "calculusintegral_l5_q3": {
        "correct": 2,
        "exp": "For a convex function like $e^{-E_a/kT}$, short hot excursions add much more diffusion than cool periods remove. The average temperature hides this."
    },
    "calculusintegral_l6_q1": {
        "correct": 3,
        "exp": "Sums use $g(x_i) - g(x_{i-1})$ in place of $\\Delta x$. If $g$ is differentiable, $\\int f\\,dg = \\int f\\,g'\\,dx$."
    },
    "calculusintegral_l6_q2": {
        "correct": 0,
        "exp": "$\\int_0^1 x \\cdot 2x\\,dx = \\int_0^1 2x^2\\,dx = \\frac{2}{3}$."
    },
    "calculusintegral_l6_q3": {
        "correct": 1,
        "exp": "Upper sums are always $1$ and lower sums always $0$. Lebesgue integration measures the set where the function is nonzero, which is countable and has measure $0$."
    },
    "calculusintegral_l7_q1": {
        "correct": 2,
        "exp": "Self-limiting surface reactions give a nearly constant growth per cycle. Thickness is the sum of per-cycle contributions."
    },
    "calculusintegral_l7_q2": {
        "correct": 3,
        "exp": "$11\\,\\text{nm} = 110\\,\\text{\\AA}$, and $\\frac{110}{1.1} = 100$ cycles."
    },
    "calculusintegral_l7_q3": {
        "correct": 0,
        "exp": "Growth per cycle depends on surface chemistry. On some substrates, the first cycles nucleate islands, so $\\sum \\delta_k$ is less than $N \\cdot \\text{GPC}$ for small $N$."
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
        "title": "Integral Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the concept of continuous accumulation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Integral Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the definite integral as signed net area and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Integral Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in linearity, additivity and dominance properties and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Integral Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in physical accumulation across scientific disciplines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Integral Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in average value of a continuous function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Integral Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in riemann-stieltjes and lebesgue measure generalizations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Integral Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in total film thickness accumulation in atomic layer deposition (ald) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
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
    var hash = 'CFS-CALC-INTEGRAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusintegral_1() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusintegral_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_2() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusintegral_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_3() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusintegral_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_4() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusintegral_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_5() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusintegral_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_6() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusintegral_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusintegral_7() {

                var v1 = parseFloat(document.getElementById('calculusintegral_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusintegral_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusintegral_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusintegral_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusintegral_1();
    updateLab_calculusintegral_2();
    updateLab_calculusintegral_3();
    updateLab_calculusintegral_4();
    updateLab_calculusintegral_5();
    updateLab_calculusintegral_6();
    updateLab_calculusintegral_7();
    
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
