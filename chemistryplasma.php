<?php
// CFS Plasma Chemistry
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Plasma Chemistry | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Plasma Chemistry: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Plasma chemistry studies chemical processes in ionized gases: electrons, ions, radicals, metastables, electron-impact ionization, dissociation, excitation, attachment, recombination, dry etching, PECVD.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chemistryplasma.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Plasma Chemistry | CFS Masterclasses">
    <meta property="og:description" content="Plasma chemistry studies chemical processes in ionized gases: electrons, ions, radicals, metastables, electron-impact ionization, dissociation, excitation, attachment, recombination, dry etching, PECVD.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chemistryplasma.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/chemistryplasma.php" style="color: #76b900; font-weight: 700;">Plasma Chemistry <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Ionized Gases, Radicals & Dissociation
    </div>
    <h1>Plasma Chemistry</h1>
    <p>Plasma chemistry studies chemical processes in ionized gases: electrons, ions, radicals, metastables, electron-impact ionization, dissociation, excitation, attachment, recombination, dry etching, PECVD.</p>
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

<!-- LEVEL 1: NON-THERMAL PLASMA CHEMISTRY FUNDAMENTALS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Non-Thermal Plasma Chemistry Fundamentals (Tier 1)</div>
            <div class="level-subtitle">Cold non-equilibrium plasmas where electron temperature Te (1-5 eV) far exceeds gas temperature Tg (300-400 K).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Chemistry of Non-Thermal Plasma Chemistry Fundamentals</h3>
                <p>At Academic Level 1, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing non-thermal plasma chemistry fundamentals. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 1, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining non-thermal plasma chemistry fundamentals.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_e \gg T_{\text{ion}} \approx T_{\text{gas}}, \quad \lambda_D = \sqrt{\frac{\epsilon_0 k_B T_e}{n_e e^2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Non-Thermal Plasma Chemistry Fundamentals</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how non-thermal plasma chemistry fundamentals is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during non-thermal plasma chemistry fundamentals.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_e \gg T_{\text{ion}} \approx T_{\text{gas}}, \quad \lambda_D = \sqrt{\frac{\epsilon_0 k_B T_e}{n_e e^2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Non-Thermal Plasma Chemistry Fundamentals</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing non-thermal plasma chemistry fundamentals provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 1 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_e \gg T_{\text{ion}} \approx T_{\text{gas}}, \quad \lambda_D = \sqrt{\frac{\epsilon_0 k_B T_e}{n_e e^2}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l1_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l1_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l1_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l1_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l1_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l1_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_1();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l1_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 1: Non-Thermal Plasma Chemistry Fundamentals), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs cold non-equilibrium plasmas where electron temperature te (1-5 ev) far exceeds gas temperature tg (300-400 k)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q1', 1)">B) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q1', 2)">C) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q1', 3)">D) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Non-Thermal Plasma Chemistry Fundamentals, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q2', 1)">B) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q2', 2)">C) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l1_q3">
            <div class="quiz-q-text">How is Non-Thermal Plasma Chemistry Fundamentals directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q3', 0)">A) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q3', 1)">B) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q3', 2)">C) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l1_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Plasma Chemistry Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in non-thermal plasma chemistry fundamentals and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ELECTRON-IMPACT DISSOCIATION & RADICAL CREATION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Electron-Impact Dissociation & Radical Creation (Tier 2)</div>
            <div class="level-subtitle">Maxwellian electron energy distribution (EEDF) driving chemical bond rupture in feedstock gases.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Chemistry of Electron-Impact Dissociation & Radical Creation</h3>
                <p>At Academic Level 2, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing electron-impact dissociation & radical creation. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 2, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining electron-impact dissociation & radical creation.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + CF_4 \rightarrow CF_3^\bullet + F^\bullet + e^-, \quad k_{\text{diss}} = \int_0^\infty \sigma(E) \sqrt{\frac{2E}{m_e}} f(E) \, dE$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Electron-Impact Dissociation & Radical Creation</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how electron-impact dissociation & radical creation is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during electron-impact dissociation & radical creation.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + CF_4 \rightarrow CF_3^\bullet + F^\bullet + e^-, \quad k_{\text{diss}} = \int_0^\infty \sigma(E) \sqrt{\frac{2E}{m_e}} f(E) \, dE$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Electron-Impact Dissociation & Radical Creation</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing electron-impact dissociation & radical creation provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 2 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + CF_4 \rightarrow CF_3^\bullet + F^\bullet + e^-, \quad k_{\text{diss}} = \int_0^\infty \sigma(E) \sqrt{\frac{2E}{m_e}} f(E) \, dE$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l2_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l2_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l2_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l2_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l2_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l2_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_2();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l2_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 2: Electron-Impact Dissociation & Radical Creation), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs maxwellian electron energy distribution (eedf) driving chemical bond rupture in feedstock gases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q1', 1)">B) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q1', 2)">C) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q1', 3)">D) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Electron-Impact Dissociation & Radical Creation, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l2_q3">
            <div class="quiz-q-text">How is Electron-Impact Dissociation & Radical Creation directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q3', 0)">A) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q3', 1)">B) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q3', 2)">C) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l2_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Plasma Chemistry Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in electron-impact dissociation & radical creation and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ELECTRON-IMPACT IONIZATION & ATTACHMENT KINETICS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Electron-Impact Ionization & Attachment Kinetics (Tier 3)</div>
            <div class="level-subtitle">Direct ionization, dissociative ionization, and electronegative gas electron attachment.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Chemistry of Electron-Impact Ionization & Attachment Kinetics</h3>
                <p>At Academic Level 3, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing electron-impact ionization & attachment kinetics. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 3, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining electron-impact ionization & attachment kinetics.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + Ar \rightarrow Ar^+ + 2e^-, \quad e^- + SF_6 \rightarrow SF_6^- \rightarrow SF_5^\bullet + F^-$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Electron-Impact Ionization & Attachment Kinetics</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how electron-impact ionization & attachment kinetics is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during electron-impact ionization & attachment kinetics.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + Ar \rightarrow Ar^+ + 2e^-, \quad e^- + SF_6 \rightarrow SF_6^- \rightarrow SF_5^\bullet + F^-$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Electron-Impact Ionization & Attachment Kinetics</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing electron-impact ionization & attachment kinetics provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 3 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e^- + Ar \rightarrow Ar^+ + 2e^-, \quad e^- + SF_6 \rightarrow SF_6^- \rightarrow SF_5^\bullet + F^-$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l3_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l3_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l3_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l3_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l3_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l3_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_3();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l3_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 3: Electron-Impact Ionization & Attachment Kinetics), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs direct ionization, dissociative ionization, and electronegative gas electron attachment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q1', 1)">B) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q1', 2)">C) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q1', 3)">D) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Electron-Impact Ionization & Attachment Kinetics, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q2', 0)">A) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q2', 1)">B) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q2', 2)">C) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l3_q3">
            <div class="quiz-q-text">How is Electron-Impact Ionization & Attachment Kinetics directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q3', 0)">A) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q3', 1)">B) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q3', 2)">C) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l3_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Plasma Chemistry Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in electron-impact ionization & attachment kinetics and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HOMOGENEOUS & HETEROGENEOUS RADICAL RECOMBINATION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Homogeneous & Heterogeneous Radical Recombination (Tier 4)</div>
            <div class="level-subtitle">Gas-phase three-body recombination and chamber wall loss coefficients gamma_rec.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Chemistry of Homogeneous & Heterogeneous Radical Recombination</h3>
                <p>At Academic Level 4, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing homogeneous & heterogeneous radical recombination. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 4, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining homogeneous & heterogeneous radical recombination.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_1^\bullet + R_2^\bullet + M \rightarrow R_1\text{-}R_2 + M, \quad \frac{\partial n_R}{\partial t}\Bigg|_{\text{wall}} = -\frac{1}{4} \gamma_{\text{rec}} \bar{v} n_R$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Homogeneous & Heterogeneous Radical Recombination</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how homogeneous & heterogeneous radical recombination is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during homogeneous & heterogeneous radical recombination.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_1^\bullet + R_2^\bullet + M \rightarrow R_1\text{-}R_2 + M, \quad \frac{\partial n_R}{\partial t}\Bigg|_{\text{wall}} = -\frac{1}{4} \gamma_{\text{rec}} \bar{v} n_R$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Homogeneous & Heterogeneous Radical Recombination</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing homogeneous & heterogeneous radical recombination provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 4 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_1^\bullet + R_2^\bullet + M \rightarrow R_1\text{-}R_2 + M, \quad \frac{\partial n_R}{\partial t}\Bigg|_{\text{wall}} = -\frac{1}{4} \gamma_{\text{rec}} \bar{v} n_R$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l4_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l4_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l4_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l4_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l4_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l4_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_4();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l4_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 4: Homogeneous & Heterogeneous Radical Recombination), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs gas-phase three-body recombination and chamber wall loss coefficients gamma_rec?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q1', 1)">B) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q1', 2)">C) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q1', 3)">D) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Homogeneous & Heterogeneous Radical Recombination, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l4_q3">
            <div class="quiz-q-text">How is Homogeneous & Heterogeneous Radical Recombination directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q3', 0)">A) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q3', 1)">B) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q3', 2)">C) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l4_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Plasma Chemistry Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in homogeneous & heterogeneous radical recombination and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PLASMA SHEATH ENERGETICS & ION ACCELERATION (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Plasma Sheath Energetics & Ion Acceleration (Tier 5)</div>
            <div class="level-subtitle">Bohm criterion, collisionless Child-Langmuir sheath potential, and directed ion energy distribution (IEDF).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Chemistry of Plasma Sheath Energetics & Ion Acceleration</h3>
                <p>At Academic Level 5, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing plasma sheath energetics & ion acceleration. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 5, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining plasma sheath energetics & ion acceleration.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u_i \ge u_{\text{Bohm}} = \sqrt{\frac{k_B T_e}{M_i}}, \quad J_{\text{ion}} = \frac{4}{9}\epsilon_0 \sqrt{\frac{2e}{M_i}} \frac{V_{\text{sheath}}^{3/2}}{s^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Plasma Sheath Energetics & Ion Acceleration</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how plasma sheath energetics & ion acceleration is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during plasma sheath energetics & ion acceleration.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u_i \ge u_{\text{Bohm}} = \sqrt{\frac{k_B T_e}{M_i}}, \quad J_{\text{ion}} = \frac{4}{9}\epsilon_0 \sqrt{\frac{2e}{M_i}} \frac{V_{\text{sheath}}^{3/2}}{s^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Plasma Sheath Energetics & Ion Acceleration</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing plasma sheath energetics & ion acceleration provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 5 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u_i \ge u_{\text{Bohm}} = \sqrt{\frac{k_B T_e}{M_i}}, \quad J_{\text{ion}} = \frac{4}{9}\epsilon_0 \sqrt{\frac{2e}{M_i}} \frac{V_{\text{sheath}}^{3/2}}{s^2}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l5_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l5_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l5_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l5_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l5_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l5_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_5();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l5_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 5: Plasma Sheath Energetics & Ion Acceleration), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs bohm criterion, collisionless child-langmuir sheath potential, and directed ion energy distribution (iedf)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q1', 1)">B) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q1', 2)">C) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q1', 3)">D) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Plasma Sheath Energetics & Ion Acceleration, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q2', 2)">C) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q2', 3)">D) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l5_q3">
            <div class="quiz-q-text">How is Plasma Sheath Energetics & Ion Acceleration directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q3', 0)">A) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q3', 1)">B) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q3', 2)">C) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l5_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Plasma Chemistry Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in plasma sheath energetics & ion acceleration and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FLUOROCARBON PLASMA CHEMISTRY (CF4, C4F8, CHF3) (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3) (Tier 6)</div>
            <div class="level-subtitle">Balancing etching radical F* with polymerizing radical CF2* to tailor selective passivation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Chemistry of Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3)</h3>
                <p>At Academic Level 6, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing fluorocarbon plasma chemistry (cf4, c4f8, chf3). Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 6, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining fluorocarbon plasma chemistry (cf4, c4f8, chf3).</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{[F^\bullet]}{[CF_2^\bullet]} \text{ ratio determines transition from etching to fluorocarbon polymer deposition}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3)</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how fluorocarbon plasma chemistry (cf4, c4f8, chf3) is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during fluorocarbon plasma chemistry (cf4, c4f8, chf3).</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{[F^\bullet]}{[CF_2^\bullet]} \text{ ratio determines transition from etching to fluorocarbon polymer deposition}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3)</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing fluorocarbon plasma chemistry (cf4, c4f8, chf3) provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 6 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{[F^\bullet]}{[CF_2^\bullet]} \text{ ratio determines transition from etching to fluorocarbon polymer deposition}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l6_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l6_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l6_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l6_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l6_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l6_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_6();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l6_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 6: Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3)), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs balancing etching radical f* with polymerizing radical cf2* to tailor selective passivation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q1', 0)">A) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q1', 1)">B) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q1', 2)">C) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q1', 3)">D) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3), how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l6_q3">
            <div class="quiz-q-text">How is Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3) directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q3', 0)">A) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q3', 1)">B) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q3', 2)">C) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l6_q3', 3)">D) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Plasma Chemistry Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fluorocarbon plasma chemistry (cf4, c4f8, chf3) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: LOW-TEMPERATURE PLASMA-ENHANCED CVD (PECVD) (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Low-Temperature Plasma-Enhanced CVD (PECVD) (Tier 7)</div>
            <div class="level-subtitle">Silane-ammonia and silane-nitrous oxide chemistry for depositing Si3N4 and SiO2 below 350°C.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Chemistry of Low-Temperature Plasma-Enhanced CVD (PECVD)</h3>
                <p>At Academic Level 7, Plasma Chemistry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing low-temperature plasma-enhanced cvd (pecvd). Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 7, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining low-temperature plasma-enhanced cvd (pecvd).</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SiH_4 + 2N_2O \xrightarrow{\text{plasma}} SiO_2 + 2N_2 + 2H_2, \quad \text{RF Power Tuning}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Low-Temperature Plasma-Enhanced CVD (PECVD)</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how low-temperature plasma-enhanced cvd (pecvd) is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during low-temperature plasma-enhanced cvd (pecvd).</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SiH_4 + 2N_2O \xrightarrow{\text{plasma}} SiO_2 + 2N_2 + 2H_2, \quad \text{RF Power Tuning}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Low-Temperature Plasma-Enhanced CVD (PECVD)</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing low-temperature plasma-enhanced cvd (pecvd) provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 7 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SiH_4 + 2N_2O \xrightarrow{\text{plasma}} SiO_2 + 2N_2 + 2H_2, \quad \text{RF Power Tuning}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Plasma Dissociation & Radical Flux Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Non-thermal ionized gases, electron-impact kinetics, radical chemistry, and plasma sheath reactions conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="chemistryplasma_l7_c1_val">3.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l7_c1" min="1.0" max="8.0" step="0.2" value="3.5" oninput="document.getElementById('chemistryplasma_l7_c1_val').innerText = this.value + 'eV'; updateLab_chemistryplasma_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Electron Density ne (x10^10 cm-3)</span><span class="ctrl-val" id="chemistryplasma_l7_c2_val">15.0x10^10 cm-3</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryplasma_l7_c2" min="1.0" max="50.0" step="1.0" value="15.0" oninput="document.getElementById('chemistryplasma_l7_c2_val').innerText = this.value + 'x10^10 cm-3'; updateLab_chemistryplasma_7();">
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
                <div class="ro-label">Radical Generation Rate (x10^15 cm-3 s-1)</div>
                <div class="ro-val" id="chemistryplasma_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Plasma Ionization Regime</div>
                <div class="ro-val" id="chemistryplasma_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryplasma_l7_q1">
            <div class="quiz-q-text">In Plasma Chemistry (Tier 7: Low-Temperature Plasma-Enhanced CVD (PECVD)), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs silane-ammonia and silane-nitrous oxide chemistry for depositing si3n4 and sio2 below 350°c?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q1', 0)">A) It treats plasma dry etching as completely isotropic fluid dissolution with zero ion directionality or energetic sheath bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q1', 1)">B) It coordinates Langmuir-Hinshelwood surface adsorption, radical-driven chemical dissociation, ion-enhanced volatile product desorption, and self-limiting ALD surface half-reactions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q1', 2)">C) It assumes ALD surface precursors undergo continuous uncontrolled chemical vapor condensation leading to non-conformal film pinch-off.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q1', 3)">D) It assumes that wafer cleaning solutions can dissolve particulate contamination without breaking surface van der Waals and electrostatic double-layer forces.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Low-Temperature Plasma-Enhanced CVD (PECVD), how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryplasma_l7_q3">
            <div class="quiz-q-text">How is Low-Temperature Plasma-Enhanced CVD (PECVD) directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q3', 0)">A) It replaces vacuum plasma chambers with open aqueous buckets that dissolve silicon wafers indiscriminately.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q3', 1)">B) It completely eliminates halogen chemistry from etch reactors, using only noble gas sputtering with zero chemical selectivity.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q3', 2)">C) It causes uncontrollable plasma arcing across wafer clamp rings by removing all process recipe pressure controls.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryplasma_l7_q3', 3)">D) It optimizes fluorocarbon ($CF_x$) radical polymer deposition versus fluorine ion etching, achieving high etch selectivity between $SiO_2$ and $Si_3N_4$ in sub-2nm GAA nanosheet vertical profiles.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryplasma_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Plasma Chemistry Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in low-temperature plasma-enhanced cvd (pecvd) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemplasm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Chief Plasma Chemist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHEM-PLASMA-L1-00000000-VERIFIED</div>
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
    "chemistryplasma_l1_q1": {
        "correct": 3,
        "exp": "In Non-Thermal Plasma Chemistry Fundamentals, thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for cold non-equilibrium plasmas where electron temperature te (1-5 ev) far exceeds gas temperature tg (300-400 k)."
    },
    "chemistryplasma_l1_q2": {
        "correct": 1,
        "exp": "Quantitative chemical modeling of Non-Thermal Plasma Chemistry Fundamentals requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l1_q3": {
        "correct": 0,
        "exp": "In dry etch chemistry, Non-Thermal Plasma Chemistry Fundamentals balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l2_q1": {
        "correct": 3,
        "exp": "In Electron-Impact Dissociation & Radical Creation, thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for maxwellian electron energy distribution (eedf) driving chemical bond rupture in feedstock gases."
    },
    "chemistryplasma_l2_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Electron-Impact Dissociation & Radical Creation requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l2_q3": {
        "correct": 0,
        "exp": "In dry etch chemistry, Electron-Impact Dissociation & Radical Creation balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l3_q1": {
        "correct": 2,
        "exp": "In Electron-Impact Ionization & Attachment Kinetics, thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for direct ionization, dissociative ionization, and electronegative gas electron attachment."
    },
    "chemistryplasma_l3_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Electron-Impact Ionization & Attachment Kinetics requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l3_q3": {
        "correct": 2,
        "exp": "In dry etch chemistry, Electron-Impact Ionization & Attachment Kinetics balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l4_q1": {
        "correct": 3,
        "exp": "In Homogeneous & Heterogeneous Radical Recombination, thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for gas-phase three-body recombination and chamber wall loss coefficients gamma_rec."
    },
    "chemistryplasma_l4_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Homogeneous & Heterogeneous Radical Recombination requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l4_q3": {
        "correct": 2,
        "exp": "In dry etch chemistry, Homogeneous & Heterogeneous Radical Recombination balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l5_q1": {
        "correct": 3,
        "exp": "In Plasma Sheath Energetics & Ion Acceleration, thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for bohm criterion, collisionless child-langmuir sheath potential, and directed ion energy distribution (iedf)."
    },
    "chemistryplasma_l5_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Plasma Sheath Energetics & Ion Acceleration requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l5_q3": {
        "correct": 1,
        "exp": "In dry etch chemistry, Plasma Sheath Energetics & Ion Acceleration balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l6_q1": {
        "correct": 0,
        "exp": "In Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3), thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for balancing etching radical f* with polymerizing radical cf2* to tailor selective passivation."
    },
    "chemistryplasma_l6_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3) requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l6_q3": {
        "correct": 2,
        "exp": "In dry etch chemistry, Fluorocarbon Plasma Chemistry (CF4, C4F8, CHF3) balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
    },
    "chemistryplasma_l7_q1": {
        "correct": 1,
        "exp": "In Low-Temperature Plasma-Enhanced CVD (PECVD), thin-film deposition, plasma dry etching, and surface cleaning rely on self-limiting adsorption, radical excitation, and ion-assisted desorption for silane-ammonia and silane-nitrous oxide chemistry for depositing si3n4 and sio2 below 350\u00b0c."
    },
    "chemistryplasma_l7_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Low-Temperature Plasma-Enhanced CVD (PECVD) requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryplasma_l7_q3": {
        "correct": 3,
        "exp": "In dry etch chemistry, Low-Temperature Plasma-Enhanced CVD (PECVD) balances radical passivating polymer formation with directional ion sputtering to achieve near-vertical nanoscale anisotropic profiles."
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
        "title": "Plasma Chemistry Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in non-thermal plasma chemistry fundamentals and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "2": {
        "title": "Plasma Chemistry Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in electron-impact dissociation & radical creation and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "3": {
        "title": "Plasma Chemistry Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in electron-impact ionization & attachment kinetics and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "4": {
        "title": "Plasma Chemistry Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in homogeneous & heterogeneous radical recombination and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "5": {
        "title": "Plasma Chemistry Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in plasma sheath energetics & ion acceleration and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "6": {
        "title": "Plasma Chemistry Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fluorocarbon plasma chemistry (cf4, c4f8, chf3) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "7": {
        "title": "Plasma Chemistry Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in low-temperature plasma-enhanced cvd (pecvd) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfschemplasm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CHEM-PLASMA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_chemistryplasma_1() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l1_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l1_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (1 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('chemistryplasma_l1_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_2() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l2_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l2_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (2 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('chemistryplasma_l2_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_3() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l3_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l3_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (3 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('chemistryplasma_l3_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_4() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l4_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l4_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (4 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('chemistryplasma_l4_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_5() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l5_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l5_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (5 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('chemistryplasma_l5_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_6() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l6_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l6_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (6 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('chemistryplasma_l6_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryplasma_7() {

                var v1 = parseFloat(document.getElementById('chemistryplasma_l7_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryplasma_l7_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (7 * 0.75)).toFixed(2);
                document.getElementById('chemistryplasma_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('chemistryplasma_l7_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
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
    updateLab_chemistryplasma_1();
    updateLab_chemistryplasma_2();
    updateLab_chemistryplasma_3();
    updateLab_chemistryplasma_4();
    updateLab_chemistryplasma_5();
    updateLab_chemistryplasma_6();
    updateLab_chemistryplasma_7();
    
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
