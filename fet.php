<?php
// CFS FET
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>FET | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS FET: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The ubiquitous engine of modern computing: voltage-controlled channel conduction from JFET and MESFET to silicon MOSFETs, surface potential, body effect, gradual channel approximation, subthreshold swing, DIBL, and complementary logic switching.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/fet.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="FET | CFS Masterclasses">
    <meta property="og:description" content="The ubiquitous engine of modern computing: voltage-controlled channel conduction from JFET and MESFET to silicon MOSFETs, surface potential, body effect, gradual channel approximation, subthreshold swing, DIBL, and complementary logic switching.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/fet.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/fet.php" style="color: #76b900; font-weight: 700;">FET <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Field-Effect Electrostatics, Surface Inversion & CMOS
    </div>
    <h1>FET</h1>
    <p>The ubiquitous engine of modern computing: voltage-controlled channel conduction from JFET and MESFET to silicon MOSFETs, surface potential, body effect, gradual channel approximation, subthreshold swing, DIBL, and complementary logic switching.</p>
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

<!-- LEVEL 1: THE VOLTAGE-CONTROLLED VALVE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Voltage-Controlled Valve</div>
            <div class="level-subtitle">Discover how a field-effect transistor pinches current with an electric field—like stepping on a garden hose—drawing zero control current.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Garden Hose Analogy</h3>
                <p>Imagine water flowing through a flexible rubber garden hose. If you step on the hose with your foot, you can throttle the water from a roaring surge down to a complete shutoff.</p>
                <p>Crucially, your foot does not need to get wet or drink any water to control the flow. That is exactly how a Field-Effect Transistor (FET) works: an electric voltage exerts downward force without letting any electrical current flow into the control terminal.</p>
                <ul>
                    <li><strong>Zero Input Current:</strong> The gate is an insulated steering wheel that consumes virtually zero steady DC power.</li><li><strong>Voltage-Controlled:</strong> Current is commanded by an electrostatic field rather than a current stream.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{DC Gate Current: } I_G \approx 0\ \text{Amps} \quad\text{(Infinite DC Input Impedance)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Source, Gate, and Drain Terminals</h3>
                <p>A field-effect transistor has three main terminals: the <strong>Source</strong> (where mobile electrons enter), the <strong>Drain</strong> (where they exit), and the <strong>Gate</strong> (which commands the traffic).</p>
                <p>Separating the gate metal from the silicon channel is a microscopic layer of glass insulator called the gate dielectric. This insulation prevents electrons from leaking into the gate.</p>
                <ul>
                    <li><strong>Source (S):</strong> Carrier reservoir supplying electrons or holes to the channel.</li><li><strong>Drain (D):</strong> Destination terminal collecting carriers under applied voltage $V_{DS}$.</li><li><strong>Gate (G):</strong> Insulated electrode that establishes the transverse controlling electric field.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Terminal Current Identity: } I_D = I_S \quad\text{(since } I_G = 0\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>N-Channel vs P-Channel Transistors</h3>
                <p>FETs come in two complementary flavors: N-channel (NMOS) and P-channel (PMOS). NMOS conducts using agile, fast-swimming electrons, while PMOS conducts using positive holes.</p>
                <p>When positive voltage is put on an NMOS gate, it turns ON. When zero voltage is applied, it turns OFF. Inverting logic pairs one NMOS and one PMOS together to form CMOS—the foundation of all modern microprocessors.</p>
                <ul>
                    <li><strong>NMOS:</strong> Turns ON when Gate is HIGH ($+V_{DD}$).</li><li><strong>PMOS:</strong> Turns ON when Gate is LOW ($0\text{V}$ or Ground).</li><li><strong>CMOS Magic:</strong> One is always OFF in steady state, eliminating wasteful battery drain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{CMOS Pairing: } \text{Output} = \overline{\text{Input}} \quad\text{(Static power } P_{\text{static}} \approx 0\text{)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 1</div>
            <div class="lab-title">Interactive FET Hose Valve & Inverter Simulator</div>
            <div class="lab-subtitle">Turn the gate voltage knob to observe electrostatic channel opening, drain current flow, and complementary CMOS switching.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_{GS}$ (V)</span><span class="ctrl-val" id="fet1_vgs_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet1_vgs" min="0.0" max="1.2" step="0.05" value="0.8" oninput="document.getElementById('fet1_vgs_val').innerText = this.value + ' V'; updateLab_fet_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drain Voltage $V_{DS}$ (V)</span><span class="ctrl-val" id="fet1_vds_val">0.6 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet1_vds" min="0.1" max="1.2" step="0.1" value="0.6" oninput="document.getElementById('fet1_vds_val').innerText = this.value + ' V'; updateLab_fet_1();">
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
                <div class="ro-label">Drain Current $I_D$</div>
                <div class="ro-val" id="fet1_id">420 µA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gate Current $I_G$</div>
                <div class="ro-val" id="fet1_ig">0.00 pA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Channel State</div>
                <div class="ro-val" id="fet1_state">Inversion Channel (ON)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Knowledge Check: FET Foundations</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l1_q1">
            <div class="quiz-q-text">1. What is the fundamental operational difference between a Field-Effect Transistor (FET) and a Bipolar Junction Transistor (BJT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l1_q1', 0)">A) A FET is controlled by an insulated gate voltage drawing virtually zero DC input current, while a BJT is controlled by a continuous base input current.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q1', 1)">B) A FET can only operate under freezing water.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q1', 2)">C) A BJT has five terminals instead of three.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q1', 3)">D) A FET cannot amplify electrical signals.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l1_q2">
            <div class="quiz-q-text">2. What are the three primary terminals of a Field-Effect Transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l1_q2', 0)">A) Source, Gate, and Drain.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q2', 1)">B) Emitter, Base, and Collector.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q2', 2)">C) Cathode, Anode, and Grid.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q2', 3)">D) Input, Output, and Ground.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l1_q3">
            <div class="quiz-q-text">3. What is the key advantage of Complementary MOS (CMOS) pairing an NMOS with a PMOS transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l1_q3', 0)">A) In steady state, one transistor is always OFF, eliminating static short-circuit current from power to ground.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q3', 1)">B) It doubles the battery voltage automatically.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q3', 2)">C) It generates free electricity.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l1_q3', 3)">D) It eliminates the need for software programming.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Field-Effect Apprentice</h4>
            <p>Conferred for mastering voltage-controlled channel conduction, source-gate-drain terminals, and complementary CMOS principles.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE MOS CAPACITOR & SURFACE INVERSION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The MOS Capacitor & Surface Inversion</div>
            <div class="level-subtitle">Explore the electrostatics of the MOS capacitor: accumulation, depletion, flatband voltage, and the birth of the strong inversion channel.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Three Regimes of the MOS Capacitor</h3>
                <p>At the heart of every MOSFET lies a two-terminal structure: the Metal-Oxide-Semiconductor (MOS) capacitor. Applying a voltage $V_G$ to the gate bends the energy bands at the semiconductor surface into three distinct physical regimes.</p>
                <p>On a p-type substrate: applying negative voltage attracts holes (<strong>Accumulation</strong>); applying small positive voltage repels holes, leaving fixed negative acceptor ions (<strong>Depletion</strong>); applying voltage beyond threshold pulls a sheet of mobile electrons to the surface (<strong>Inversion</strong>).</p>
                <ul>
                    <li><strong>Accumulation ($V_G &lt; V_{fb}$):</strong> Majority holes accumulate at the oxide interface.</li><li><strong>Depletion ($V_{fb} &lt; V_G &lt; V_{th}$):</strong> Holes repelled; space-charge depletion layer forms.</li><li><strong>Inversion ($V_G &gt; V_{th}$):</strong> Minority electrons form a conducting n-type channel.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Surface Potential Regime: } \psi_s < 0 \text{ (Accumulation)}, \quad 0 < \psi_s < 2\phi_F \text{ (Depletion)}, \quad \psi_s \ge 2\phi_F \text{ (Inversion)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Threshold Voltage ($V_{th}$)</h3>
                <p>The <strong>Threshold Voltage</strong> $V_{th}$ is the gate voltage required to achieve <em>Strong Inversion</em>—defined as the point where the surface electron density equals the bulk majority hole density.</p>
                <p>This occurs when the surface potential bends by exactly twice the bulk Fermi potential: $\psi_s = 2 \phi_F$, where $\phi_F = \frac{k_B T}{q} \ln\left(\frac{N_A}{n_i}\right)$.</p>
                <ul>
                    <li><strong>Flatband Voltage $V_{fb}$:</strong> Corrects for work-function differences ($\Phi_{ms}$) and fixed oxide charges ($Q_{ox}$).</li><li><strong>Depletion Charge:</strong> Gate must support the maximum depletion charge $Q_{dep} = \sqrt{2 q \epsilon_s N_A (2\phi_F)}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Threshold Voltage: } V_{th} = V_{fb} + 2 \phi_F + \frac{\sqrt{2 q \epsilon_s N_A (2 \phi_F)}}{C_{ox}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The High-Frequency $C-V$ Curve</h3>
                <p>Measuring capacitance as a function of gate voltage ($C-V$ curve) is the primary diagnostic tool in semiconductor fabrication.</p>
                <p>In accumulation, capacitance equals the gate oxide capacitance $C_{ox}$. In depletion, the depletion capacitance adds in series, dropping total capacitance. At high frequencies, minority electrons cannot respond fast enough, pinning the capacitance at its minimum value $C_{min}$.</p>
                <ul>
                    <li><strong>Oxide Capacitance:</strong> $C_{ox} = \frac{\epsilon_{ox} A}{t_{ox}}$.</li><li><strong>Minimum Capacitance:</strong> $C_{min} = \frac{C_{ox} C_{dep,max}}{C_{ox} + C_{dep,max}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Series Capacitance: } \frac{1}{C_{total}} = \frac{1}{C_{ox}} + \frac{1}{C_{dep}(\psi_s)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 2</div>
            <div class="lab-title">MOS Surface Potential & High-Frequency $C-V$ Simulator</div>
            <div class="lab-subtitle">Adjust gate voltage $V_G$ and substrate doping $N_A$ to observe band bending $\psi_s$ and plot the high-frequency MOS $C-V$ curve.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_G$ (V)</span><span class="ctrl-val" id="fet2_vg_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet2_vg" min="-2.0" max="2.0" step="0.1" value="0.8" oninput="document.getElementById('fet2_vg_val').innerText = this.value + ' V'; updateLab_fet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substrate Doping $N_A$ ($10^{17}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="fet2_na_val">2.0 ×10¹⁷</span></div>
                    <input type="range" class="ctrl-slider" id="fet2_na" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('fet2_na_val').innerText = this.value + ' ×10¹⁷'; updateLab_fet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxide Thickness $t_{ox}$ (nm)</span><span class="ctrl-val" id="fet2_tox_val">3.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fet2_tox" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('fet2_tox_val').innerText = this.value + ' nm'; updateLab_fet_2();">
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
                <div class="ro-label">Surface Potential $\psi_s$</div>
                <div class="ro-val" id="fet2_psis">0.852 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Threshold $V_{th}$</div>
                <div class="ro-val" id="fet2_vth">0.584 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Normalized Capacitance</div>
                <div class="ro-val" id="fet2_cap">0.62 Cox</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Knowledge Check: MOS Capacitor & Inversion</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l2_q1">
            <div class="quiz-q-text">1. What is the physical definition of the onset of Strong Inversion in a p-type MOS capacitor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l2_q1', 0)">A) Surface potential bends by exactly twice the bulk Fermi potential ($\psi_s = 2\phi_F$), making surface electron density equal to bulk hole density.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q1', 1)">B) The gate oxide melts.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q1', 2)">C) Gate capacitance drops to zero.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q1', 3)">D) All holes leave the wafer.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l2_q2">
            <div class="quiz-q-text">2. In an MOS high-frequency $C-V$ measurement on p-type silicon, what happens to capacitance in Strong Inversion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l2_q2', 0)">A) It stays pinned at its minimum value $C_{min}$ because minority electrons cannot generate and recombine fast enough to follow the high-frequency probe signal.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q2', 1)">B) It shoots up to infinity.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q2', 2)">C) It drops to negative capacitance.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q2', 3)">D) It becomes purely inductive.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l2_q3">
            <div class="quiz-q-text">3. How does thinning the gate oxide thickness ($t_{ox}$) affect the threshold voltage $V_{th}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l2_q3', 0)">A) Higher oxide capacitance $C_{ox}$ reduces the voltage dropped across the oxide ($Q_{dep}/C_{ox}$), lowering threshold voltage and strengthening gate control.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q3', 1)">B) It makes threshold voltage increase to 100 Volts.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q3', 2)">C) It stops the transistor from conducting.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l2_q3', 3)">D) It has zero effect on threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Certified MOS Electrostatics Specialist</h4>
            <p>Conferred for demonstrated mastery of MOS capacitor regimes, surface potential band bending, and threshold voltage derivations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: GRADUAL CHANNEL APPROXIMATION & I-V MODELS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Gradual Channel Approximation & I-V Models</div>
            <div class="level-subtitle">Derive the classic long-channel MOSFET current equations: linear triode, pinch-off, square-law saturation, and channel length modulation ($\lambda$).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Gradual Channel Approximation (GCA)</h3>
                <p>In 1963, C.T. Sah and H.K.J. Ihantola derived the standard long-channel MOSFET current equation by applying the <strong>Gradual Channel Approximation</strong>.</p>
                <p>GCA assumes that the transverse vertical electric field from the gate ($\mathcal{E}_y \approx V_G / t_{ox}$) is vastly larger than the lateral electric field along the channel ($\mathcal{E}_x \approx V_{DS} / L$), decoupling the 2D Poisson equation into two independent 1D problems.</p>
                <ul>
                    <li><strong>Channel Inversion Charge:</strong> $Q_{inv}(x) = -C_{ox} [V_{GS} - V_{th} - V(x)]$.</li><li><strong>Drift Current:</strong> $I_D = -W \mu_n Q_{inv}(x) \frac{dV}{dx}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Drift Integral: } I_D \int_0^L dx = W \mu_n C_{ox} \int_0^{V_{DS}} [V_{GS} - V_{th} - V] dV$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Linear Triode & Square-Law Saturation</h3>
                <p>Evaluating the drift integral yields the celebrated MOSFET drain current equations.</p>
                <p>In the <strong>Linear (Triode)</strong> regime ($V_{DS} &lt; V_{GS} - V_{th}$), the channel behaves as a voltage-variable resistor. When $V_{DS} \ge V_{GS} - V_{th}$, the inversion layer pinches off at the drain edge, and current saturates into the <strong>Square-Law</strong> regime.</p>
                <ul>
                    <li><strong>Linear Regime:</strong> $I_D = \mu_n C_{ox} \frac{W}{L} \left[ (V_{GS}-V_{th})V_{DS} - \frac{V_{DS}^2}{2} \right]$.</li><li><strong>Saturation (Pinch-off):</strong> $I_{D,sat} = \frac{1}{2} \mu_n C_{ox} \frac{W}{L} (V_{GS}-V_{th})^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Pinch-Off Saturation Condition: } V_{DS,sat} = V_{GS} - V_{th} \equiv V_{ov} \text{ (Overdrive Voltage)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Channel-Length Modulation ($\lambda$)</h3>
                <p>In real saturation, as $V_{DS}$ exceeds $V_{DS,sat}$, the pinch-off point moves slightly backward toward the source by a distance $\Delta L$.</p>
                <p>The effective channel length shortens to $L_{eff} = L - \Delta L$. Because current scales inversely with channel length ($I_D \propto 1/L_{eff}$), saturation current rises with $V_{DS}$, modeled by the channel-length modulation parameter $\lambda$.</p>
                <ul>
                    <li><strong>Finite Output Resistance:</strong> $r_o = \left(\frac{\partial I_D}{\partial V_{DS}}\right)^{-1} \approx \frac{1}{\lambda I_D}$.</li><li><strong>Analog Early Equivalent:</strong> $V_A = 1/\lambda$ represents the MOSFET equivalent of Early voltage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Modulated Saturation Current: } I_D = \frac{1}{2} \mu_n C_{ox} \frac{W}{L} (V_{GS}-V_{th})^2 (1 + \lambda V_{DS})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 3</div>
            <div class="lab-title">MOSFET $I_D-V_{DS}$ Family of Curves & Pinch-Off Engine</div>
            <div class="lab-subtitle">Sweep drain voltage $V_{DS}$ across gate overdrive steps to plot the linear, pinch-off, and saturation regimes with channel length modulation $\lambda$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_{GS}$ (V)</span><span class="ctrl-val" id="fet3_vgs_val">1.0 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet3_vgs" min="0.5" max="1.5" step="0.1" value="1.0" oninput="document.getElementById('fet3_vgs_val').innerText = this.value + ' V'; updateLab_fet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Modulation Param $\lambda$ (V⁻¹)</span><span class="ctrl-val" id="fet3_lambda_val">0.06 V⁻¹</span></div>
                    <input type="range" class="ctrl-slider" id="fet3_lambda" min="0.0" max="0.2" step="0.02" value="0.06" oninput="document.getElementById('fet3_lambda_val').innerText = this.value + ' V⁻¹'; updateLab_fet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Aspect Ratio $W/L$</span><span class="ctrl-val" id="fet3_wl_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="fet3_wl" min="1" max="20" step="1" value="10" oninput="document.getElementById('fet3_wl_val').innerText = this.value + ''; updateLab_fet_3();">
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
                <div class="ro-label">Overdrive $V_{ov}$</div>
                <div class="ro-val" id="fet3_vov">0.60 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Saturation $I_{D,sat}$</div>
                <div class="ro-val" id="fet3_idsat">1.08 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Output Resistance $r_o$</div>
                <div class="ro-val" id="fet3_ro">15.4 kΩ</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Knowledge Check: Long-Channel I-V Equations</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l3_q1">
            <div class="quiz-q-text">1. What is the fundamental assumption of the Gradual Channel Approximation (GCA) in MOSFET derivation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l3_q1', 0)">A) The vertical electric field from the gate is much stronger than the lateral electric field along the channel, allowing the 2D problem to be decoupled into two 1D equations.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q1', 1)">B) Electrons move at a constant velocity equal to zero.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q1', 2)">C) Gate capacitance is zero.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q1', 3)">D) The channel is 10 meters wide.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l3_q2">
            <div class="quiz-q-text">2. At what drain voltage does a MOSFET operating in saturation reach 'pinch-off' at the drain edge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l3_q2', 0)">A) $V_{DS} = V_{GS} - V_{th}$ (the overdrive voltage $V_{ov}$).</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q2', 1)">B) $V_{DS} = 0\text{ Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q2', 2)">C) $V_{DS} = 100\text{ Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q2', 3)">D) $V_{DS} = -V_{th}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l3_q3">
            <div class="quiz-q-text">3. What is the physical cause of Channel-Length Modulation ($\lambda$) in saturation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l3_q3', 0)">A) Increasing $V_{DS}$ expands the drain depletion region into the channel, shortening the effective channel length $L_{eff} = L - \Delta L$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q3', 1)">B) The physical silicon wafer shrinks under heat.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q3', 2)">C) The gate oxide melts.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l3_q3', 3)">D) Electrons collide with the packaging pins.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: MOSFET I-V & Gradual Channel Specialist</h4>
            <p>Conferred for mastery of the Gradual Channel Approximation, linear/saturation derivations, and channel-length modulation physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: BODY EFFECT & SUBTHRESHOLD CONDUCTION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate BS</div>
            <div class="level-title">Body Effect & Subthreshold Conduction</div>
            <div class="level-subtitle">Derive the substrate body effect equation, subthreshold swing $S = \ln(10) \frac{k_B T}{q}(1 + C_{dep}/C_{ox})$, and subthreshold leakage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Body Effect (Substrate Bias)</h3>
                <p>The silicon substrate (body) acts as an unwanted fourth terminal in a MOSFET. If a reverse bias voltage $V_{SB}$ is applied between the source and substrate, it widens the depletion layer beneath the channel.</p>
                <p>Because the gate must support this extra depletion charge before strong inversion can be achieved, the threshold voltage shifts positive by $\Delta V_{th}$.</p>
                <ul>
                    <li><strong>Body Effect Coefficient:</strong> $\gamma = \frac{\sqrt{2 q \epsilon_s N_A}}{C_{ox}}$ (typically $0.3\text{ to } 0.6\ \text{V}^{1/2}$).</li><li><strong>Circuit Impact:</strong> Severely degrades pass-transistor logic and stacked cascode amplifier headroom.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Body Effect Equation: } V_{th}(V_{SB}) = V_{th0} + \gamma \left( \sqrt{2 \phi_F + V_{SB}} - \sqrt{2 \phi_F} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Subthreshold Conduction & Diffusion Dominance</h3>
                <p>When gate voltage is below threshold ($V_{GS} &lt; V_{th}$), the channel is NOT purely zero! Mobile carrier concentration is small but non-zero, and drift current is negligible.</p>
                <p>Instead, carriers move by <strong>diffusion</strong> over the source barrier, exactly like a forward-biased diode. Drain current scales exponentially with gate voltage: $I_D \propto \exp\left(\frac{q(V_{GS}-V_{th})}{n k_B T}\right)$.</p>
                <ul>
                    <li><strong>Capacitive Divider:</strong> Gate voltage couples through the oxide capacitance in series with the depletion capacitance: $n = 1 + \frac{C_{dep}}{C_{ox}}$.</li><li><strong>Exponential Leakage:</strong> Subthreshold leakage is the number one contributor to standby battery drain in modern smartphones.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Subthreshold Drain Current: } I_{D,sub} = I_0 \cdot \exp\left( \frac{q(V_{GS} - V_{th})}{n k_B T} \right) \left( 1 - e^{-q V_{DS} / k_B T} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Subthreshold Swing ($S$) & The 60 mV/dec Limit</h3>
                <p>The <strong>Subthreshold Swing</strong> $S$ measures the gate voltage required to change drain current by one order of magnitude ($10\times$): $S = \ln(10) \left( \frac{\partial \ln I_D}{\partial V_{GS}} \right)^{-1}$.</p>
                <p>At room temperature ($300\ \text{K}$), $S = \ln(10) \frac{k_B T}{q} \left(1 + \frac{C_{dep}}{C_{ox}}\right)$. Even if gate oxide capacitance were infinite ($C_{ox} \to \infty$), $S$ can NEVER be steeper than $60\ \text{mV/decade}$ in conventional thermionic MOSFETs!</p>
                <ul>
                    <li><strong>Boltzmann Tyranny:</strong> $\ln(10) \frac{k_B T}{q} \approx 2.303 \times 25.85\ \text{mV} \approx 59.5\ \text{mV/decade}$.</li><li><strong>Voltage Scaling Halt:</strong> Because $S \ge 60\ \text{mV/dec}$, supply voltage $V_{DD}$ cannot scale below $\sim 0.7\text{V}$ without explosive standby leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Subthreshold Swing: } S = \ln(10) \frac{k_B T}{q} \left( 1 + \frac{C_{dep}}{C_{ox}} \right) \ge 60\ \text{mV/decade at 300K}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 4</div>
            <div class="lab-title">Body Effect & Subthreshold Swing Calculator</div>
            <div class="lab-subtitle">Calculate threshold voltage shift $\Delta V_{th}$ under body bias $V_{SB}$ and evaluate subthreshold swing $S$ (mV/dec) as oxide thickness $t_{ox}$ scales.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source-Body Bias $V_{SB}$ (V)</span><span class="ctrl-val" id="fet4_vsb_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet4_vsb" min="0.0" max="2.5" step="0.1" value="0.8" oninput="document.getElementById('fet4_vsb_val').innerText = this.value + ' V'; updateLab_fet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxide Thickness $t_{ox}$ (nm)</span><span class="ctrl-val" id="fet4_tox_val">2.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fet4_tox" min="1.0" max="8.0" step="0.5" value="2.0" oninput="document.getElementById('fet4_tox_val').innerText = this.value + ' nm'; updateLab_fet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Body Doping $N_A$ ($10^{17}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="fet4_na_val">2.0 ×10¹⁷</span></div>
                    <input type="range" class="ctrl-slider" id="fet4_na" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('fet4_na_val').innerText = this.value + ' ×10¹⁷'; updateLab_fet_4();">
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
                <div class="ro-label">Body Coeff $\gamma$</div>
                <div class="ro-val" id="fet4_gamma">0.32 V½</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Threshold $V_{th}(V_{SB})$</div>
                <div class="ro-val" id="fet4_shift">0.642 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Subthreshold Swing $S$</div>
                <div class="ro-val" id="fet4_s">68.4 mV/dec</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Knowledge Check: Body Effect & Subthreshold Swing</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l4_q1">
            <div class="quiz-q-text">1. What is the fundamental physical lower limit for subthreshold swing $S$ in any conventional MOSFET at room temperature ($300\text{ K}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l4_q1', 0)">A) $60\ \text{mV/decade}$ (the thermodynamic Boltzmann limit $\ln(10) k_B T / q$).</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q1', 1)">B) $1.0\ \text{mV/decade}$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q1', 2)">C) Zero.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q1', 3)">D) $500\ \text{mV/decade}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l4_q2">
            <div class="quiz-q-text">2. What happens to the threshold voltage of an NMOS transistor when you apply a positive voltage to the Source relative to the Substrate ($V_{SB} &gt; 0$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l4_q2', 0)">A) Threshold voltage shifts positive ($V_{th}$ increases), requiring higher gate voltage to turn ON.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q2', 1)">B) Threshold voltage drops to zero.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q2', 2)">C) The transistor immediately melts.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q2', 3)">D) Threshold voltage becomes negative.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l4_q3">
            <div class="quiz-q-text">3. In subthreshold conduction ($V_{GS} &lt; V_{th}$), what is the dominant physical transport mechanism moving carriers from source to drain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l4_q3', 0)">A) Carrier diffusion over the source potential barrier.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q3', 1)">B) High-field drift velocity saturation.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q3', 2)">C) Superconducting Cooper pairing.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l4_q3', 3)">D) Nuclear magnetic resonance.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Field-Effect Physics Graduate</h4>
            <p>Conferred for undergraduate mastery of body effect substrate dynamics, subthreshold diffusion conduction, and the thermodynamic 60 mV/decade swing limit.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SHORT-CHANNEL EFFECTS (SCE) & VELOCITY SATURATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate MS</div>
            <div class="level-title">Short-Channel Effects (SCE) & Velocity Saturation</div>
            <div class="level-subtitle">Analyze drain-induced barrier lowering (DIBL), velocity saturation capping, threshold voltage roll-off, and hot-carrier injection (HCI).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Drain-Induced Barrier Lowering (DIBL)</h3>
                <p>In long-channel MOSFETs, the potential barrier at the source is controlled exclusively by the gate. But as channel length $L$ shrinks below $50\ \text{nm}$, the electrostatic depletion region of the drain extends into the source.</p>
                <p>High drain voltage $V_{DS}$ physically pulls down the source barrier without any change in gate voltage! This is <strong>DIBL</strong>, causing threshold voltage to drop as drain voltage rises.</p>
                <ul>
                    <li><strong>DIBL Metric:</strong> $\text{DIBL} = \frac{\Delta V_{th}}{\Delta V_{DS}} = \frac{V_{th}(V_{DD,low}) - V_{th}(V_{DD,high})}{V_{DD,high} - V_{DD,low}}$ (measured in $\text{mV/V}$).</li><li><strong>Severe Consequences:</strong> Exploding off-state leakage current and failure of gate shutoff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{DIBL Threshold Shift: } V_{th}(V_{DS}) = V_{th0} - \eta_{\text{DIBL}} \cdot V_{DS}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Velocity Saturation in Nanometer Channels</h3>
                <p>In long-channel transistors, drift velocity is proportional to electric field: $v = \mu \mathcal{E}$. But at lateral fields exceeding $\mathcal{E}_{sat} \approx 10^4\ \text{V/cm}$, optical phonon emission limits carrier drift velocity to a maximum saturation speed: $v_{sat} \approx 10^7\ \text{cm/s}$.</p>
                <p>Consequently, drain current ceases to follow the square-law $(V_{GS}-V_{th})^2$. Instead, saturation current scales <strong>linearly</strong> with overdrive voltage!</p>
                <ul>
                    <li><strong>Linear Saturation Current:</strong> $I_{D,sat} \approx W C_{ox} v_{sat} (V_{GS} - V_{th})$.</li><li><strong>Transconductance Saturation:</strong> $g_m = \frac{\partial I_{D,sat}}{\partial V_{GS}} \approx W C_{ox} v_{sat}$ (becomes invariant to overdrive!).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Velocity Saturated Current: } I_{D,sat} = W C_{ox} v_{sat} \frac{(V_{GS} - V_{th})^2}{(V_{GS} - V_{th}) + \mathcal{E}_{sat} L} \xrightarrow{L \to 0} W C_{ox} v_{sat} (V_{GS} - V_{th})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Threshold Roll-Off & Hot Carrier Injection (HCI)</h3>
                <p>As channel length shrinks, the source and drain depletion regions support a large fraction of the substrate bulk charge, leaving less charge for the gate to invert. This causes threshold voltage $V_{th}$ to roll off steeply with decreasing $L$.</p>
                <p>Concurrently, intense electric fields near the drain accelerate electrons to high kinetic energies ('hot carriers'). These hot electrons crash into the gate oxide, creating permanent interface traps and causing parametric threshold drift over years of chip life.</p>
                <ul>
                    <li><strong>$V_{th}$ Roll-Off:</strong> Short gates turn ON too easily and leak severely.</li><li><strong>Lightly Doped Drains (LDD):</strong> Low-doped extension pockets designed to spread out peak electric field and mitigate HCI.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Hot Carrier Trap Generation: } \Delta V_{th}(t) = A \cdot t^n \cdot \exp\left( -\frac{\phi_{it}}{q \lambda \mathcal{E}_{peak}} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 5</div>
            <div class="lab-title">DIBL & Velocity Saturation Compact Solver</div>
            <div class="lab-subtitle">Calculate DIBL coefficient $\eta$ (mV/V), threshold roll-off, and velocity-saturated saturation current $I_{D,sat}$ as gate length $L$ shrinks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Channel Length $L$ (nm)</span><span class="ctrl-val" id="fet5_l_val">45 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fet5_l" min="20" max="180" step="5" value="45" oninput="document.getElementById('fet5_l_val').innerText = this.value + ' nm'; updateLab_fet_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drain Voltage $V_{DS}$ (V)</span><span class="ctrl-val" id="fet5_vds_val">1.0 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet5_vds" min="0.1" max="1.2" step="0.1" value="1.0" oninput="document.getElementById('fet5_vds_val').innerText = this.value + ' V'; updateLab_fet_5();">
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
                <div class="ro-label">DIBL Parameter</div>
                <div class="ro-val" id="fet5_dibl">85 mV/V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective $V_{th}$</div>
                <div class="ro-val" id="fet5_vtheff">0.315 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Drive Current $I_{D,sat}$</div>
                <div class="ro-val" id="fet5_idsat">685 µA/µm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Knowledge Check: Short-Channel Effects & DIBL</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l5_q1">
            <div class="quiz-q-text">1. What is Drain-Induced Barrier Lowering (DIBL)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l5_q1', 0)">A) Penetration of the drain electric field into the channel that lowers the source potential barrier, reducing threshold voltage at high $V_{DS}$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q1', 1)">B) Lowering the physical height of the circuit board.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q1', 2)">C) Replacing the drain metal with copper.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q1', 3)">D) Melting of the source contact under reverse bias.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l5_q2">
            <div class="quiz-q-text">2. In a nanometer MOSFET under strong velocity saturation, how does saturation drain current scale with gate overdrive ($V_{GS} - V_{th}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l5_q2', 0)">A) Linearly: $I_{D,sat} \approx W C_{ox} v_{sat} (V_{GS} - V_{th})$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q2', 1)">B) Quadratically: $I_{D,sat} \propto (V_{GS} - V_{th})^2$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q2', 2)">C) Cubically: $I_{D,sat} \propto (V_{GS} - V_{th})^3$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q2', 3)">D) Current drops to zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l5_q3">
            <div class="quiz-q-text">3. What device engineering solution was introduced to mitigate Hot Carrier Injection (HCI) near the drain junction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l5_q3', 0)">A) Lightly Doped Drain (LDD) extension regions to spread out the peak electric field.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q3', 1)">B) Cooling the chip with liquid nitrogen.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q3', 2)">C) Removing the gate insulator completely.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l5_q3', 3)">D) Using thicker copper bonding wires.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Short-Channel & Nanoscale FET Specialist</h4>
            <p>Conferred for graduate mastery of short-channel effects, drain-induced barrier lowering, velocity saturation kinematics, and hot carrier reliability.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: QUANTUM CONFINEMENT & BALLISTIC VIRTUAL SOURCE THEORY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral PhD</div>
            <div class="level-title">Quantum Confinement & Ballistic Virtual Source Theory</div>
            <div class="level-subtitle">Model 2D quantum subband splitting in the inversion layer, Natori ballistic transport, and the Lundstrom Virtual Source compact framework.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Quantum Confinement in the Inversion Layer</h3>
                <p>Under strong transverse electric fields ($\mathcal{E}_{eff} &gt; 1\ \text{MV/cm}$), the potential well at the silicon-oxide interface becomes narrower than the electron de Broglie wavelength ($\lambda_{dB} \approx 5-10\ \text{nm}$).</p>
                <p>Solving Schrödinger and Poisson equations self-consistently proves that the conduction band splits into discrete 2D electric subbands. Carrier motion perpendicular to the interface is quantized, forming a 2D electron gas.</p>
                <ul>
                    <li><strong>Valleys Splitting:</strong> In silicon (100), the six degenerate conduction band ellipsoids split into two unprimed lower valleys ($m_z = 0.98 m_0$, higher confinement) and four primed upper valleys ($m_z = 0.19 m_0$).</li><li><strong>Quantum Inversion Capacitance:</strong> Wavefunction centroid peaks $\approx 1.0\ \text{nm}$ away from the interface, adding a parasitic quantum capacitance $C_q$ in series with $C_{ox}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{1D Schrödinger Confinement: } \left[ -\frac{\hbar^2}{2 m_z^*} \frac{d^2}{dz^2} + q \phi(z) \right] \psi_i(z) = E_i \psi_i(z)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>The Lundstrom Virtual Source Ballistic Model</h3>
                <p>Pioneered by Mark Lundstrom and Ken Natori: at sub-20nm channel lengths, electrons experience only a handful of scattering events before reaching the drain. Transport is quasi-ballistic.</p>
                <p>The drain current is governed entirely by the state of carriers at the <strong>Virtual Source ($x_{inj}$)</strong>—the peak of the source-to-channel potential barrier.</p>
                <ul>
                    <li><strong>Injection Velocity:</strong> $v_{inj} = \sqrt{\frac{2 k_B T}{\pi m^*}}$ (degenerate limit: $v_{inj} = \frac{4}{3\pi} v_F$).</li><li><strong>Ballistic Transmission $\mathcal{T}$:</strong> Fraction of injected carriers that cross to the drain without backscattering: $\mathcal{T} = \frac{\lambda_0}{\lambda_0 + 2 \ell_{kT}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Virtual Source Current: } I_D = W \cdot Q_{inv}(x_{inj}) \cdot v_{inj} \cdot \left( \frac{1 - r}{1 + r} \right) = W \cdot Q_{inv} \cdot v_{inj} \cdot \mathcal{T}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Universal Mobility Degradation</h3>
                <p>Carrier mobility $\mu_{eff}$ is not a constant; it degrades severely as the effective transverse field $\mathcal{E}_{eff}$ increases.</p>
                <p>At low fields, Coulomb impurity scattering dominates. At intermediate fields, bulk acoustic and optical phonon scattering dominates. At high fields ($\mathcal{E}_{eff} &gt; 0.8\ \text{MV/cm}$), atomic-scale surface roughness scattering at the $\text{Si/SiO}_2$ interface crashes mobility as $\mu \propto \mathcal{E}_{eff}^{-2}$.</p>
                <ul>
                    <li><strong>Matthiessen's Rule:</strong> $\frac{1}{\mu_{eff}} = \frac{1}{\mu_{\text{Coulomb}}} + \frac{1}{\mu_{\text{Phonon}}} + \frac{1}{\mu_{\text{Roughness}}}$.</li><li><strong>Universal Curve:</strong> Sabnis and Clemens demonstrated that $\mu_{eff}$ collapses onto a single universal curve when plotted against $\mathcal{E}_{eff} = \frac{Q_{dep} + \eta Q_{inv}}{\epsilon_s}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Effective Electric Field: } \mathcal{E}_{eff} = \frac{1}{\epsilon_s} \left( Q_{dep} + \frac{1}{2} Q_{inv} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 6</div>
            <div class="lab-title">Virtual Source Ballistic Transmission Simulator</div>
            <div class="lab-subtitle">Simulate virtual source inversion charge $Q_{inv}$, mean free path $\lambda_0$, and ballistic transmission ratio $\mathcal{T}$ across temperature.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Length $L$ (nm)</span><span class="ctrl-val" id="fet6_l_val">12 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fet6_l" min="5" max="40" step="1" value="12" oninput="document.getElementById('fet6_l_val').innerText = this.value + ' nm'; updateLab_fet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mean Free Path $\lambda_0$ (nm)</span><span class="ctrl-val" id="fet6_mfp_val">15 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fet6_mfp" min="5" max="30" step="1" value="15" oninput="document.getElementById('fet6_mfp_val').innerText = this.value + ' nm'; updateLab_fet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temp $T$ (K)</span><span class="ctrl-val" id="fet6_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="fet6_temp" min="77" max="400" step="10" value="300" oninput="document.getElementById('fet6_temp_val').innerText = this.value + ' K'; updateLab_fet_6();">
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
                <div class="ro-label">Ballistic Transmission $\mathcal{T}$</div>
                <div class="ro-val" id="fet6_trans">71.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Injection Velocity $v_{inj}$</div>
                <div class="ro-val" id="fet6_vinj">1.32 × 10⁷ cm/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transport Regime</div>
                <div class="ro-val" id="fet6_regime">Strongly Ballistic</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Knowledge Check: Quantum Subbands & Ballistic Virtual Source</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l6_q1">
            <div class="quiz-q-text">1. What is the 'Virtual Source' in modern nanoscale quasi-ballistic MOSFET compact models?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l6_q1', 0)">A) The spatial location of the peak of the conduction band energy barrier near the source, which dictates the number of injected carriers entering the channel.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q1', 1)">B) A software simulation variable that does not exist in physics.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q1', 2)">C) The contact pad soldered to the printed circuit board.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q1', 3)">D) The power supply ground pin.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l6_q2">
            <div class="quiz-q-text">2. Why does carrier mobility $\mu_{eff}$ degrade drastically under high transverse gate electric fields ($\mathcal{E}_{eff} &gt; 1\ \text{MV/cm}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l6_q2', 0)">A) Intense gate fields press the electron wavefunction centroid tightly against the atomic roughness of the silicon-dielectric interface, causing strong surface roughness scattering.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q2', 1)">B) The channel runs out of electrical energy.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q2', 2)">C) Electrons turn into neutrons.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q2', 3)">D) Silicon crystals stop conducting at room temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l6_q3">
            <div class="quiz-q-text">3. What is the ballistic transmission coefficient $\mathcal{T}$ when the electron mean free path $\lambda_0$ is significantly larger than the critical barrier length $\ell_{kT}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l6_q3', 0)">A) $\mathcal{T} \to 1.0$ (nearly 100% of injected electrons transit ballistically without backscattering).</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q3', 1)">B) $\mathcal{T} = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q3', 2)">C) $\mathcal{T} = -1.0$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l6_q3', 3)">D) $\mathcal{T} = 1000$.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Field-Effect Physics & Ballistics Scholar</h4>
            <p>Conferred for doctoral mastery of 2D quantum subband electrostatics, universal surface roughness scattering, and virtual source ballistic transport theory.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: THE GRAND EVOLUTION OF THE FET: 1960 TO ANGSTROM NODES -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">The Grand Evolution of the FET: 1960 to Angstrom Nodes</div>
            <div class="level-subtitle">Trace the 65-year architectural lineage: from planar MOSFETs to FinFETs, GAA nanosheets, CFETs, and 2D TMD monolayers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Complete Architectural Lineage</h3>
                <p>Since Mohamed Atalla and Dawon Kahng invented the first silicon MOSFET at Bell Labs in 1960, the fundamental field-effect architecture has undergone three seismic architectural reinventions to sustain Moore's Law.</p>
                <p>Planar MOSFETs ruled from 1960 to 2011 (down to 22nm); 3D FinFETs ruled from 2011 to 2022 (down to 3nm); Gate-All-Around (GAA) nanosheets rule today (down to 2nm); and 3D Monolithic CFETs will dominate the sub-1nm Angstrom era.</p>
                <ul>
                    <li><strong>1960–2011:</strong> 2D Planar Silicon MOSFET (1-sided gate control).</li><li><strong>2011–2022:</strong> 3D Tri-Gate FinFET (3-sided gate wrap).</li><li><strong>2022–2028:</strong> Gate-All-Around Nanosheet / MBCFET (4-sided 360° gate wrap).</li><li><strong>2028+:</strong> 3D Monolithic CFET (Vertical nMOS over pMOS stacking).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Transistor Integration Expansion: 1 \to 10^{11} \text{ transistors per single die (over } 100,000,000,000\times\text{ growth)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>2D Monolayer Transition Metal Dichalcogenides (TMDs)</h3>
                <p>When silicon nanosheets scale below $2\text{ nm}$ in thickness, severe surface roughness scattering and quantum confinement variations halt drive current scaling.</p>
                <p>Atomically thin 2D semiconductors—such as monolayer Molybdenum Disulfide ($\text{MoS}_2$) and Tungsten Diselenide ($\text{WSe}_2$)—possess an atomically pristine crystal body ($T_{\text{body}} \approx 0.65\ \text{nm}$) with zero surface dangling bonds, enabling electrostatic gate lengths down to $1\ \text{nm}$!</p>
                <ul>
                    <li><strong>Pristine 0.65nm Body:</strong> Perfect electrostatic channel containment without dangling bond traps.</li><li><strong>High Effective Mass:</strong> Heavier electron effective mass ($m^* \approx 0.5 m_0$) suppresses source-to-drain direct quantum tunneling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Electrostatic Scale Length: } \lambda = \sqrt{\frac{\epsilon_{\text{body}}}{\epsilon_{ox}} t_{\text{body}} t_{ox}} < 1.0\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Negative Capacitance FETs (NCFET)</h3>
                <p>To shatter the thermodynamic $60\ \text{mV/decade}$ Boltzmann Tyranny without sacrificing on-current, researchers integrate ferroelectric thin films (such as Hafnium Zirconium Oxide, $\text{Hf}_{1-x}\text{Zr}_x\text{O}_2$) into the gate stack.</p>
                <p>During transient ferroelectric polarization switching, the ferroelectric layer exhibits an effective <em>negative capacitance</em>, amplifying the internal surface potential $\psi_s &gt; V_G$ and achieving steep subthreshold swings below $40\ \text{mV/dec}$ at room temperature.</p>
                <ul>
                    <li><strong>Internal Voltage Amplification:</strong> $A_v = \frac{\partial \psi_s}{\partial V_G} = \frac{|C_{FE}|}{|C_{FE}| - C_{MOS}} &gt; 1$.</li><li><strong>Sub-0.4V Supply:</strong> Paves the way for ultra-low-power computing in AI edge hardware.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{NCFET Subthreshold Swing: } S = \frac{\ln(10) k_B T}{q} \left( 1 - \frac{C_{MOS}}{|C_{FE}|} \right) < 60\ \text{mV/decade}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ FET Lab 7</div>
            <div class="lab-title">75-Year FET Architectural Density & Scale Length Benchmark</div>
            <div class="lab-subtitle">Compare 2D Planar, FinFET, GAA Nanosheet, CFET, and 2D MoS₂ across natural scale length $\lambda$, subthreshold swing, and transistor density.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Technology Era</span><span class="ctrl-val" id="fet7_node_val">3 (Era 1–5)</span></div>
                    <input type="range" class="ctrl-slider" id="fet7_node" min="1" max="5" step="1" value="3" oninput="document.getElementById('fet7_node_val').innerText = this.value + ' (Era 1–5)'; updateLab_fet_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nominal $V_{th}$ (V)</span><span class="ctrl-val" id="fet7_vth_val">0.35 V</span></div>
                    <input type="range" class="ctrl-slider" id="fet7_vth" min="0.2" max="0.6" step="0.05" value="0.35" oninput="document.getElementById('fet7_vth_val').innerText = this.value + ' V'; updateLab_fet_7();">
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
                <div class="ro-label">Dominant Architecture</div>
                <div class="ro-val" id="fet7_arch">GAA Nanosheet (MBCFET)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transistor Density</div>
                <div class="ro-val" id="fet7_density">220 MTr/mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scale Length $\lambda$</div>
                <div class="ro-val" id="fet7_lambda">1.4 nm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Knowledge Check: 65-Year FET Roadmap & Fellow Mastery</div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l7_q1">
            <div class="quiz-q-text">1. Why does a monolayer 2D Transition Metal Dichalcogenide ($\text{MoS}_2$) provide superior electrostatic gate control at sub-2nm channel lengths compared to sub-2nm silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l7_q1', 0)">A) It has an atomically pristine 0.65 nm body thickness with zero surface dangling bonds and heavier effective mass, suppressing direct source-to-drain quantum tunneling and DIBL.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q1', 1)">B) It generates light that destroys leakage current.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q1', 2)">C) Silicon cannot conduct electricity when thin.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q1', 3)">D) It requires no gate insulator.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l7_q2">
            <div class="quiz-q-text">2. How does a Negative Capacitance FET (NCFET) achieve subthreshold swings steeper than 60 mV/decade at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l7_q2', 0)">A) A ferroelectric gate dielectric layer provides transient internal voltage amplification ($A_v = \partial \psi_s / \partial V_G &gt; 1$), shifting surface potential faster than applied gate voltage.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q2', 1)">B) The chip is submerged in liquid helium.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q2', 2)">C) Electrons acquire negative charge.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q2', 3)">D) The transistor switches backwards.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fet_l7_q3">
            <div class="quiz-q-text">3. Over the 65-year evolutionary span from the 1960 Atalla/Kahng planar MOSFET to modern 2nm nanosheets, approximately how much has transistor count on a single chip expanded?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fet_l7_q3', 0)">A) From 1 discrete transistor to over 100 billion transistors on a single die—over eleven orders of magnitude ($&gt;10^{11}\times$).</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q3', 1)">B) Exactly $100\times$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q3', 2)">C) $2\times$.</button>                <button class="quiz-option" onclick="checkQuiz('fet_l7_q3', 3)">D) It decreased.</button>
            </div>
            <div class="quiz-explanation" id="exp-fet_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Field-Effect Transistor Fellow</h4>
            <p>Conferred for lifetime mastery across 65 years of field-effect evolution: from the 1960 Atalla/Kahng MOSFET invention to 3D FinFETs, Gate-All-Around nanosheets, monolithic CFETs, and 2D monolayer TMD physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="fet7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential &#127891;</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Field-Effect Transistor Fellow</div>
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
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Field-Effect Transistor Physics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FET-L1-00000000-VERIFIED</div>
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
    "fet_l1_q1": {
        "correct": 0,
        "exp": "Correct! The insulated gate oxide in a FET isolates the gate electrode, allowing voltage to steer channel conductance with virtually zero static DC gate current."
    },
    "fet_l1_q2": {
        "correct": 0,
        "exp": "Correct! Carriers enter through the Source, are controlled by the Gate, and exit through the Drain."
    },
    "fet_l1_q3": {
        "correct": 0,
        "exp": "Correct! Because NMOS and PMOS operate complementarily, one device is always non-conducting in steady state, slashing static DC power consumption."
    },
    "fet_l2_q1": {
        "correct": 0,
        "exp": "Correct! Strong inversion begins when $\\psi_s = 2\\phi_F$, so the electron concentration at the surface $n_s = n_i e^{(\\psi_s - \\phi_F)/V_T}$ equals the background acceptor doping $N_A$."
    },
    "fet_l2_q2": {
        "correct": 0,
        "exp": "Correct! At high frequencies ($>10\\text{ kHz}$), thermal generation-recombination of minority electrons is too slow to follow the AC signal, keeping the depletion width at $W_{max}$."
    },
    "fet_l2_q3": {
        "correct": 0,
        "exp": "Correct! Because $C_{ox} = \\epsilon_{ox} / t_{ox}$, thinning $t_{ox}$ increases capacitance, reducing the gate voltage needed to support the depletion charge."
    },
    "fet_l3_q1": {
        "correct": 0,
        "exp": "Correct! GCA assumes $\\partial \\mathcal{E}_x / \\partial x \\ll \\partial \\mathcal{E}_y / \\partial y$, allowing 1D electrostatics across the gate oxide and 1D drift along the channel."
    },
    "fet_l3_q2": {
        "correct": 0,
        "exp": "Correct! At $V_{DS} = V_{GS} - V_{th}$, the local gate-to-channel voltage at the drain drops to $V_{th}$, collapsing the local inversion layer to zero thickness."
    },
    "fet_l3_q3": {
        "correct": 0,
        "exp": "Correct! As $V_{DS}$ rises beyond pinch-off, the depletion boundary moves toward the source, shortening $L_{eff}$ and increasing current proportionally to $(1 + \\lambda V_{DS})$."
    },
    "fet_l4_q1": {
        "correct": 0,
        "exp": "Correct! Because carriers follow the thermal Maxwell-Boltzmann distribution, subthreshold swing can never be steeper than $\\ln(10) k_B T / q \\approx 59.5\\ \\text{mV/decade}$ at $300\\text{ K}$."
    },
    "fet_l4_q2": {
        "correct": 0,
        "exp": "Correct! Positive $V_{SB}$ widens the depletion layer beneath the channel, adding extra depletion charge that the gate must support, shifting $V_{th}$ upward."
    },
    "fet_l4_q3": {
        "correct": 0,
        "exp": "Correct! In the subthreshold regime, lateral electric fields are weak and drift is negligible; current is driven purely by diffusion over the source barrier."
    },
    "fet_l5_q1": {
        "correct": 0,
        "exp": "Correct! In short channels, the drain electrostatic field reaches the source barrier, pulling it down and making the device leak heavily at high $V_{DS}$."
    },
    "fet_l5_q2": {
        "correct": 0,
        "exp": "Correct! Carrier velocity caps at $v_{sat} \\approx 10^7\\text{ cm/s}$, linearizing the saturation drain current equation ($I_D = Q v = W C_{ox} v_{sat} V_{ov}$)."
    },
    "fet_l5_q3": {
        "correct": 0,
        "exp": "Correct! LDD extension pockets grade the dopant profile, spreading out the lateral electric field drop and preventing carriers from acquiring destructive kinetic energies."
    },
    "fet_l6_q1": {
        "correct": 0,
        "exp": "Correct! The virtual source is the potential energy summit at the source edge of the channel; carrier density and injection velocity at this point control drain current."
    },
    "fet_l6_q2": {
        "correct": 0,
        "exp": "Correct! High vertical fields pull carriers into intimate contact with sub-nanometer interface step asperities, causing mobility to plummet as $\\mu \\propto \\mathcal{E}_{eff}^{-2}$."
    },
    "fet_l6_q3": {
        "correct": 0,
        "exp": "Correct! When $\\lambda_0 \\gg \\ell_{kT}$, $\\mathcal{T} = \\lambda_0 / (\\lambda_0 + 2\\ell_{kT}) \\to 1.0$, approaching the Natori pure ballistic limit."
    },
    "fet_l7_q1": {
        "correct": 0,
        "exp": "Correct! Pristine 0.65 nm body thickness eliminates surface roughness scattering, while its heavier effective mass ($m^* \\approx 0.5 m_0$) suppresses direct source-to-drain tunneling."
    },
    "fet_l7_q2": {
        "correct": 0,
        "exp": "Correct! Ferroelectric negative capacitance amplifies internal surface potential relative to applied gate voltage ($d\\psi_s / dV_G > 1$), beating the 60 mV/decade thermionic limit."
    },
    "fet_l7_q3": {
        "correct": 0,
        "exp": "Correct! Transistor density expanded from single discrete units in 1960 to modern multi-reticle AI processors hosting over 100 billion transistors on a single package."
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
        "title": "Junior Field-Effect Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering voltage-controlled channel conduction, source-gate-drain terminals, and complementary CMOS principles."
    },
    "2": {
        "title": "Certified MOS Electrostatics Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrated mastery of MOS capacitor regimes, surface potential band bending, and threshold voltage derivations."
    },
    "3": {
        "title": "MOSFET I-V & Gradual Channel Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastery of the Gradual Channel Approximation, linear/saturation derivations, and channel-length modulation physics."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Field-Effect Physics",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for undergraduate mastery of body effect substrate dynamics, subthreshold diffusion conduction, and the thermodynamic 60 mV/decade swing limit."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Short-Channel & Nanoscale FETs",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for graduate mastery of short-channel effects, drain-induced barrier lowering, velocity saturation kinematics, and hot carrier reliability."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Field-Effect Physics & Ballistics",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for doctoral mastery of 2D quantum subband electrostatics, universal surface roughness scattering, and virtual source ballistic transport theory."
    },
    "7": {
        "title": "Distinguished Field-Effect Transistor Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across 65 years of field-effect evolution: from the 1960 Atalla/Kahng MOSFET invention to 3D FinFETs, Gate-All-Around nanosheets, monolithic CFETs, and 2D monolayer TMD physics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('fet' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    document.getElementById('certHash').innerText = 'CFS-FET-L' + lvl + '-' + Math.floor(10000000 + Math.random() * 90000000) + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_fet_1() {

                    var vgs = parseFloat(document.getElementById('fet1_vgs').value);
                    var vds = parseFloat(document.getElementById('fet1_vds').value);
                    var vth = 0.4;
                    var id = 0;
                    var state = "Accumulation / Cutoff (OFF)";
                    if (vgs > vth) {
                        var vov = vgs - vth;
                        if (vds < vov) {
                            id = 1200 * (vov * vds - 0.5 * vds * vds);
                            state = "Linear (Triode) Regime";
                        } else {
                            id = 600 * vov * vov;
                            state = "Saturation (Pinch-Off) Regime";
                        }
                    } else {
                        id = 0.001 * Math.exp(vgs / 0.06);
                    }
                    var idStr = id >= 1000 ? (id / 1000).toFixed(2) + " mA" : Math.round(id) + " µA";
                    document.getElementById('fet1_id').innerText = idStr;
                    document.getElementById('fet1_ig').innerText = "0.00 pA (Insulated)";
                    document.getElementById('fet1_state').innerText = state;
                    
}
function updateLab_fet_2() {

                    var vg = parseFloat(document.getElementById('fet2_vg').value);
                    var na = parseFloat(document.getElementById('fet2_na').value) * 1e17;
                    var tox = parseFloat(document.getElementById('fet2_tox').value) * 1e-7; // cm
                    var ni = 1.0e10;
                    var vt = 0.02585;
                    var phi_f = vt * Math.log(na / ni); // ~0.43 V
                    var eps_ox = 3.9 * 8.854e-14;
                    var eps_s = 11.7 * 8.854e-14;
                    var cox = eps_ox / tox; // F/cm2
                    var q = 1.602e-19;
                    var gamma = Math.sqrt(2 * q * eps_s * na) / cox;
                    var vth = (phi_f * 2 + gamma * Math.sqrt(2 * phi_f)).toFixed(3);
                    var psis = 0;
                    var c_norm = 1.0;
                    if (vg < 0) {
                        psis = (vg * 0.15).toFixed(3);
                        c_norm = 1.0;
                    } else if (vg < parseFloat(vth)) {
                        psis = (vg * 0.75).toFixed(3);
                        c_norm = (1 / (1 + (parseFloat(psis) * 0.8))).toFixed(2);
                    } else {
                        psis = (2 * phi_f).toFixed(3);
                        c_norm = (1 / (1 + (2 * phi_f * 0.8))).toFixed(2);
                    }
                    document.getElementById('fet2_psis').innerText = psis + " V";
                    document.getElementById('fet2_vth').innerText = vth + " V";
                    document.getElementById('fet2_cap').innerText = c_norm + " Cox";
                    
}
function updateLab_fet_3() {

                    var vgs = parseFloat(document.getElementById('fet3_vgs').value);
                    var lam = parseFloat(document.getElementById('fet3_lambda').value);
                    var wl = parseFloat(document.getElementById('fet3_wl').value);
                    var vth = 0.4;
                    var vov = Math.max(0, vgs - vth);
                    var kprime = 0.5 * 300e-6; // A/V2
                    var id_sat = (kprime * wl * vov * vov * 1000).toFixed(2); // mA
                    var ro = lam > 0 ? (1 / (lam * (parseFloat(id_sat) * 1e-3)) / 1000).toFixed(1) : "Infinite";
                    document.getElementById('fet3_vov').innerText = vov.toFixed(2) + " V";
                    document.getElementById('fet3_idsat').innerText = id_sat + " mA";
                    document.getElementById('fet3_ro').innerText = ro + (lam > 0 ? " kΩ" : "");
                    
}
function updateLab_fet_4() {

                    var vsb = parseFloat(document.getElementById('fet4_vsb').value);
                    var tox = parseFloat(document.getElementById('fet4_tox').value) * 1e-7;
                    var na = parseFloat(document.getElementById('fet4_na').value) * 1e17;
                    var eps_ox = 3.9 * 8.854e-14;
                    var eps_s = 11.7 * 8.854e-14;
                    var q = 1.602e-19;
                    var cox = eps_ox / tox;
                    var gamma = Math.sqrt(2 * q * eps_s * na) / cox;
                    var phi_f = 0.02585 * Math.log(na / 1e10);
                    var vth0 = 0.40;
                    var delta_vth = gamma * (Math.sqrt(2 * phi_f + vsb) - Math.sqrt(2 * phi_f));
                    var vth_tot = (vth0 + delta_vth).toFixed(3);
                    var wdep = Math.sqrt(2 * eps_s * 2 * phi_f / (q * na));
                    var cdep = eps_s / wdep;
                    var n = 1 + cdep / cox;
                    var S = (n * 59.5).toFixed(1);
                    document.getElementById('fet4_gamma').innerText = gamma.toFixed(2) + " V½";
                    document.getElementById('fet4_shift').innerText = vth_tot + " V";
                    document.getElementById('fet4_s').innerText = S + " mV/dec";
                    
}
function updateLab_fet_5() {

                    var L = parseFloat(document.getElementById('fet5_l').value);
                    var vds = parseFloat(document.getElementById('fet5_vds').value);
                    var dibl = Math.round(180 * Math.exp(-L / 55));
                    var vth0 = 0.40 - (120 / L * 0.05);
                    var vth_eff = (vth0 - (dibl * 1e-3 * vds)).toFixed(3);
                    var vsat = 1.0e7; // cm/s
                    var cox = 3.9 * 8.854e-14 / (1.5e-7); // F/cm2
                    var vov = Math.max(0.05, 1.0 - parseFloat(vth_eff));
                    var idsat = Math.round((cox * vsat * vov * 1e-4) * (L / (L + 30)) * 1e6 / 100);
                    document.getElementById('fet5_dibl').innerText = dibl + " mV/V";
                    document.getElementById('fet5_vtheff').innerText = vth_eff + " V";
                    document.getElementById('fet5_idsat').innerText = idsat + " µA/µm";
                    
}
function updateLab_fet_6() {

                    var L = parseFloat(document.getElementById('fet6_l').value);
                    var mfp = parseFloat(document.getElementById('fet6_mfp').value);
                    var T = parseFloat(document.getElementById('fet6_temp').value);
                    var l_kt = Math.min(L * 0.4, 4.0); // critical barrier length
                    var T_ball = (mfp / (mfp + l_kt) * 100).toFixed(1);
                    var vinj = (Math.sqrt(2 * 1.38e-23 * T / (Math.PI * 0.19 * 9.1e-31)) / 100).toFixed(2);
                    var regime = parseFloat(T_ball) > 65 ? "Quasi-Ballistic" : "Diffusive Transport";
                    document.getElementById('fet6_trans').innerText = T_ball + "%";
                    document.getElementById('fet6_vinj').innerText = (vinj / 1e5).toFixed(2) + " × 10⁷ cm/s";
                    document.getElementById('fet6_regime').innerText = regime;
                    
}
function updateLab_fet_7() {

                    var era = parseInt(document.getElementById('fet7_node').value);
                    var arch = "2D Planar Silicon (90nm-22nm)";
                    var density = "8 MTr/mm²";
                    var lambda = "6.8 nm";
                    if (era === 1) {
                        arch = "2D Planar Silicon (1960-2011)";
                        density = "12 MTr/mm²";
                        lambda = "7.5 nm";
                    } else if (era === 2) {
                        arch = "3D Tri-Gate FinFET (2011-2022)";
                        density = "100 MTr/mm²";
                        lambda = "3.2 nm";
                    } else if (era === 3) {
                        arch = "GAA Nanosheet (2022-2027)";
                        density = "250 MTr/mm²";
                        lambda = "1.8 nm";
                    } else if (era === 4) {
                        arch = "3D Monolithic CFET (2028+)";
                        density = "480 MTr/mm²";
                        lambda = "1.1 nm";
                    } else {
                        arch = "2D TMD Monolayer MoS₂ (Atomic Limit)";
                        density = "850 MTr/mm²";
                        lambda = "0.65 nm";
                    }
                    document.getElementById('fet7_arch').innerText = arch;
                    document.getElementById('fet7_density').innerText = density;
                    document.getElementById('fet7_lambda').innerText = lambda;
                    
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
    updateLab_fet_1();
    updateLab_fet_2();
    updateLab_fet_3();
    updateLab_fet_4();
    updateLab_fet_5();
    updateLab_fet_6();
    updateLab_fet_7();
    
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
