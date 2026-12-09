<?php
// CFS Automotive SiGe BiCMOS Radar
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive SiGe BiCMOS Radar | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive SiGe BiCMOS Radar: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering SiGe HBT physics, fT/fmax > 400 GHz, Johnson's limit, high-power 77GHz radar PAs (Pout > +17 dBm), low noise figures, and 300m long-range sensing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosigebicmosradar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive SiGe BiCMOS Radar | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering SiGe HBT physics, fT/fmax > 400 GHz, Johnson's limit, high-power 77GHz radar PAs (Pout > +17 dBm), low noise figures, and 300m long-range sensing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosigebicmosradar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosigebicmosradar.php" style="color: #76b900; font-weight: 700;">Automotive SiGe BiCMOS Radar <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> SiGe BiCMOS Radar Masterclass
    </div>
    <h1>Automotive SiGe BiCMOS Radar</h1>
    <p>7-level masterclass covering SiGe HBT physics, fT/fmax > 400 GHz, Johnson's limit, high-power 77GHz radar PAs (Pout > +17 dBm), low noise figures, and 300m long-range sensing.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & AUTOMOTIVE SILICON INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Automotive Silicon Intuition</div>
            <div class="level-subtitle">Understand how semiconductor chips control vehicles, ensure passenger safety, and operate reliably across extreme temperatures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Silicon-Germanium (SiGe) Heterojunction Bipolar Transistors (HBT)</h3>
                <p>A SiGe HBT grades germanium concentration into the base region of an otherwise silicon bipolar transistor, creating a heterojunction that reduces the base-emitter barrier for electron injection while maintaining a higher barrier for hole back-injection, improving current gain beyond what a homojunction silicon bipolar transistor achieves.</p>
                <p>Automotive radar designers favor SiGe HBTs over pure silicon bipolar transistors specifically because this bandgap engineering enables both higher cutoff frequency and lower noise simultaneously, a combination silicon bipolar technology alone struggles to deliver at the 77GHz frequencies automotive radar requires.</p>
                <ul>
                    <li><strong>Heterojunction Base Grading:</strong> Germanium concentration graded into the base reduces the base-emitter barrier for electrons while keeping hole back-injection barrier high, improving current gain beyond homojunction silicon.</li><li><strong>Combined Frequency-Noise Advantage:</strong> Bandgap engineering enables higher cutoff frequency and lower noise together, a combination pure silicon bipolar technology struggles to deliver at 77GHz.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\beta_{\text{SiGe HBT}} \propto e^{\Delta E_g/kT} \quad \text{(current gain boosted by germanium-induced bandgap grading)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Bandgap Engineering in SiGe Base & Conduction Band Offset</h3>
                <p>Grading germanium concentration across the base thickness creates a built-in electric field that accelerates electrons through the base toward the collector, reducing base transit time independent of the base's physical doping profile alone.</p>
                <p>Automotive SiGe process qualification tunes this germanium grading profile specifically to balance base transit time reduction against the mechanical strain the germanium introduces into the silicon lattice, since excessive germanium concentration or an overly steep grading profile can introduce crystal defects that degrade device reliability.</p>
                <ul>
                    <li><strong>Built-In Field from Grading:</strong> Germanium concentration gradient across the base creates a built-in field accelerating electrons toward the collector, reducing transit time independent of doping profile alone.</li><li><strong>Grading-vs-Strain Tradeoff:</strong> Germanium profile tuned to balance transit time reduction against lattice strain, since excessive concentration or overly steep grading introduces reliability-degrading defects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{base transit}} \propto \frac{W_B^2}{D_n} \cdot \frac{1}{1 + \eta_{\text{Ge grading field}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive 77GHz Long-Range Radar (LRR) Transceivers</h3>
                <p>Long-range radar transceivers built on SiGe BiCMOS technology combine the HBT's high-frequency, low-noise RF performance with CMOS logic integrated on the same process, enabling a complete 77GHz transceiver and its associated digital control circuitry on a single die.</p>
                <p>Automotive LRR qualification values SiGe BiCMOS specifically for long-range detection applications where the HBT's superior noise figure compared to equivalent RF-CMOS circuits directly extends maximum detectable range, since detection range for a weak distant target reflection is fundamentally limited by receiver noise floor.</p>
                <ul>
                    <li><strong>Combined HBT-CMOS Integration:</strong> SiGe BiCMOS combines HBT's high-frequency low-noise RF performance with integrated CMOS logic on the same process, enabling a complete transceiver plus digital control on one die.</li><li><strong>Noise-Figure-Driven Range Extension:</strong> HBT's superior noise figure versus RF-CMOS directly extends maximum detectable range, since weak distant reflections are fundamentally limited by receiver noise floor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\max} \propto \left(\frac{P_{tx}}{NF_{\text{receiver}}}\right)^{1/4} \quad \text{(radar range equation noise dependence)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Germanium Content xGe (%)</span><span class="ctrl-val" id="autosigebicmosradar_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l1_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_1();">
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
                <div class="ro-label">Current Gain Boost Factor</div>
                <div class="ro-val" id="autosigebicmosradar_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l1_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l1_q1">
            <div class="quiz-q-text">Why does grading germanium concentration into a bipolar transistor's base improve current gain beyond what a homojunction silicon bipolar transistor achieves?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q1', 0)">A) It reduces the base-emitter barrier for electron injection while keeping the barrier for hole back-injection high, boosting gain through this heterojunction effect</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q1', 1)">B) Germanium grading increases the barrier for both electron injection and hole back-injection equally</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q1', 2)">C) Current gain in a bipolar transistor has no relationship to base-emitter barrier height for either carrier type</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q1', 3)">D) SiGe HBTs and homojunction silicon bipolar transistors always achieve identical current gain</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l1_q2">
            <div class="quiz-q-text">Why must automotive SiGe germanium grading profile be tuned carefully rather than maximized for the shortest base transit time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q2', 0)">A) Excessive germanium concentration or an overly steep grading profile can introduce lattice strain and crystal defects that degrade device reliability</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q2', 1)">B) Germanium grading always improves both transit time and reliability simultaneously with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q2', 2)">C) Base transit time has no relationship to the germanium concentration profile across the base</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q2', 3)">D) Lattice strain only occurs when germanium concentration is too low, never when it is too high</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l1_q3">
            <div class="quiz-q-text">Why does SiGe HBT's superior noise figure compared to equivalent RF-CMOS circuits directly extend automotive long-range radar's maximum detection range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q3', 0)">A) Detection range for a weak distant target reflection is fundamentally limited by receiver noise floor, so a lower noise figure directly extends detectable range</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q3', 1)">B) Noise figure has no relationship to how far a radar can detect a reflected target signal</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q3', 2)">C) RF-CMOS circuits always achieve lower noise figure than SiGe HBT circuits at 77GHz</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l1_q3', 3)">D) Maximum detection range is determined entirely by transmit power with no dependence on receiver noise</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive SiGe BiCMOS Radar Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige91_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AUTOMOTIVE FUNCTIONAL SYSTEMS & TRANSDUCER BLOCKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Automotive Functional Systems & Transducer Blocks</div>
            <div class="level-subtitle">Explore automotive MCUs, battery management, BCD power stages, radar transceivers, LiDAR sensors, and in-vehicle networking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Cutoff Frequencies (fT &gt; 300 GHz, fmax &gt; 450 GHz) in SiGe HBTs</h3>
                <p>Automotive SiGe HBT process targets fT above 300 GHz and fmax above 450 GHz, with fmax exceeding fT reflecting the HBT's typically lower base resistance and collector-base capacitance relative to its transit-time-limited current gain cutoff.</p>
                <p>This substantial margin between operating frequency and both cutoff frequencies provides the gain headroom automotive 77GHz circuits need to overcome circuit losses and parasitic effects, since a transistor technology whose fT or fmax sat only marginally above 77GHz would deliver insufficient usable gain at the actual operating frequency.</p>
                <ul>
                    <li><strong>fmax Exceeding fT Pattern:</strong> fmax above fT reflects the HBT's typically lower base resistance and collector-base capacitance relative to its transit-time-limited current gain cutoff.</li><li><strong>Margin-Driven Gain Headroom:</strong> Substantial margin above 77GHz operating frequency provides the gain headroom needed to overcome circuit losses; marginal cutoff frequencies would deliver insufficient usable gain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\max} = \sqrt{\frac{f_T}{8\pi R_b C_{cb}}}, \quad f_{\max} > f_T \text{ when } R_b C_{cb} \text{ sufficiently small}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Collector-Base Breakdown Voltage (BVCEO vs BVCBO)</h3>
                <p>BVCBO measures breakdown voltage with the base open, reflecting the collector-base junction's intrinsic avalanche characteristic, while BVCEO measures breakdown with the emitter open, which is lower than BVCBO because of the current gain amplification effect that lowers the effective breakdown voltage seen at the collector-emitter terminals.</p>
                <p>Automotive SiGe HBT power amplifier design specifically operates within BVCEO margin rather than the higher BVCBO limit, since BVCEO reflects the breakdown condition the transistor actually experiences under normal amplifier operation where the base is not held open, making BVCBO an overly optimistic design limit for this application.</p>
                <ul>
                    <li><strong>BVCBO vs BVCEO Distinction:</strong> BVCBO reflects intrinsic collector-base avalanche with base open; BVCEO is lower due to current gain amplification under normal base-connected operation.</li><li><strong>BVCEO as the Real Design Limit:</strong> PA design operates within BVCEO margin since it reflects actual operating conditions, making the higher BVCBO limit an overly optimistic design reference.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$BV_{CEO} = \frac{BV_{CBO}}{\sqrt[n]{\beta}}, \quad n \approx 3-4 \quad \text{(current-gain-dependent breakdown reduction)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Johnson's Limit (fT × BVCEO) in High-Power Radar PAs</h3>
                <p>Johnson's figure of merit, the product of cutoff frequency and breakdown voltage, expresses a fundamental tradeoff in bipolar transistor design: pushing fT higher through thinner base and collector regions reduces the breakdown voltage the same thinner regions can sustain.</p>
                <p>Automotive SiGe HBT power amplifier process development treats this product as approximately constant for a given material system, meaning gains in high-frequency performance from process scaling must be weighed against the corresponding breakdown voltage reduction that constrains achievable output power at that same scaled node.</p>
                <ul>
                    <li><strong>Fundamental fT-Breakdown Tradeoff:</strong> Thinner base/collector regions that push fT higher simultaneously reduce the breakdown voltage those same thinner regions can sustain.</li><li><strong>Near-Constant Product for a Material System:</strong> fT × BVCEO treated as approximately constant, meaning frequency gains from scaling must be weighed against corresponding breakdown and output power reduction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_T \times BV_{CEO} \approx \text{constant}_{\text{material system}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Doping (cm⁻³)</span><span class="ctrl-val" id="autosigebicmosradar_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l2_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_2();">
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
                <div class="ro-label">Transistor fT (GHz)</div>
                <div class="ro-val" id="autosigebicmosradar_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l2_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l2_q1">
            <div class="quiz-q-text">Why does SiGe HBT fmax commonly exceed fT, unlike some other transistor technologies?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q1', 0)">A) fmax reflects the HBT's typically lower base resistance and collector-base capacitance relative to its transit-time-limited current gain cutoff</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q1', 1)">B) fmax and fT are always numerically identical for any bipolar transistor technology</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q1', 2)">C) fT always exceeds fmax in every SiGe HBT design regardless of base resistance</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q1', 3)">D) Base resistance and collector-base capacitance have no relationship to fmax</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l2_q2">
            <div class="quiz-q-text">Why does automotive SiGe HBT power amplifier design use BVCEO rather than the higher BVCBO limit as the actual design reference?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q2', 0)">A) BVCEO reflects the breakdown condition the transistor actually experiences under normal operation where the base is connected, not held open</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q2', 1)">B) BVCEO and BVCBO are always numerically identical for any bipolar transistor</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q2', 2)">C) BVCBO always provides a more accurate design limit than BVCEO for real circuit operation</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q2', 3)">D) Current gain amplification effects have no relationship to the difference between BVCEO and BVCBO</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l2_q3">
            <div class="quiz-q-text">Why does Johnson's figure of merit (fT × BVCEO) being approximately constant for a material system matter for SiGe HBT power amplifier scaling decisions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q3', 0)">A) Gains in cutoff frequency from process scaling must be weighed against the corresponding breakdown voltage reduction that constrains achievable output power</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q3', 1)">B) Johnson's limit guarantees that both fT and breakdown voltage always increase together with process scaling</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q3', 2)">C) Cutoff frequency and breakdown voltage are always completely independent of one another in bipolar design</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l2_q3', 3)">D) Process scaling always improves both frequency performance and output power simultaneously with no tradeoff</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive SiGe BiCMOS Radar Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige92_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-RELIABILITY INTEGRATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Reliability Integration</div>
            <div class="level-subtitle">Master automotive-grade Silicon, SiC, GaN, high-k dielectrics, thick gate oxides, and ruggedized packaging substrates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>High-Output-Power Radar Transmitters (Pout &gt; +17 dBm)</h3>
                <p>Automotive SiGe HBT power amplifiers targeting output power above +17 dBm at 77GHz must manage self-heating effects that become significant at this power density, since bipolar transistors exhibit thermal runaway risk through positive feedback between rising junction temperature and increasing collector current at fixed base drive.</p>
                <p>Automotive high-power SiGe PA qualification specifically validates thermal stability across multiple paralleled HBT cells within the power amplifier, since uneven current sharing between cells under thermal stress can concentrate current into a subset of cells, accelerating their individual thermal runaway risk even while the amplifier's average operating point appears nominal.</p>
                <ul>
                    <li><strong>Bipolar Thermal Runaway Risk:</strong> Positive feedback between rising junction temperature and increasing collector current at fixed base drive becomes significant at high power density.</li><li><strong>Multi-Cell Current-Sharing Validation:</strong> Uneven current sharing between paralleled HBT cells under thermal stress can concentrate current into a subset, accelerating localized thermal runaway despite nominal average operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_C(T_j) = I_{C,0} \cdot e^{\gamma(T_j - T_0)}, \quad \gamma > 0 \quad \text{(positive thermal feedback)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Power-Added Efficiency (PAE) Optimization in mmWave PAs</h3>
                <p>Power-added efficiency measures how much of the amplifier's DC power consumption actually converts to additional RF output power beyond what was already present at the input, a more demanding efficiency metric than simple drain or collector efficiency since it specifically accounts for the input RF power the amplifier itself did not generate.</p>
                <p>Automotive radar PA qualification optimizes PAE specifically at the amplifier's actual automotive duty cycle and output power operating point, not at peak efficiency conditions alone, since a PA optimized purely for maximum PAE at one operating point can exhibit substantially degraded efficiency at the different power level automotive radar duty cycling actually demands.</p>
                <ul>
                    <li><strong>PAE as Demanding Efficiency Metric:</strong> PAE specifically accounts for input RF power the amplifier did not generate, a more demanding metric than simple drain or collector efficiency.</li><li><strong>Operating-Point-Specific Optimization:</strong> PAE optimized at the actual automotive duty cycle and power level, not peak efficiency conditions, since efficiency can degrade substantially away from the single optimized point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$PAE = \frac{P_{out} - P_{in}}{P_{DC}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Linearity (OIP3) and Dynamic Range Under Dense Traffic</h3>
                <p>Output third-order intercept point characterizes an amplifier's linearity by extrapolating where third-order intermodulation distortion products would theoretically equal the fundamental signal, providing a standardized way to compare nonlinear distortion performance across different amplifier designs.</p>
                <p>Automotive radar qualification specifically values high OIP3 because dense traffic scenarios present multiple simultaneous reflected signals at different strengths, and a radar receiver with insufficient linearity generates intermodulation distortion products from strong nearby reflections that can mask or mimic the weaker distant target signals the radar actually needs to detect.</p>
                <ul>
                    <li><strong>OIP3 as Standardized Linearity Metric:</strong> Extrapolated point where third-order distortion products theoretically equal the fundamental, providing standardized comparison across amplifier designs.</li><li><strong>Dense-Traffic Masking Risk:</strong> Insufficient linearity generates intermodulation products from strong nearby reflections that can mask or mimic weaker distant target signals in multi-reflector traffic scenes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$OIP3 = P_{out,\text{fundamental}} + \frac{\Delta}{2}, \quad \Delta = P_{out,\text{fundamental}} - P_{out,\text{IM3}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Bias Voltage (V)</span><span class="ctrl-val" id="autosigebicmosradar_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l3_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_3();">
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
                <div class="ro-label">Power-Added Efficiency (%)</div>
                <div class="ro-val" id="autosigebicmosradar_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l3_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l3_q1">
            <div class="quiz-q-text">Why does automotive high-power SiGe PA qualification specifically validate thermal stability across multiple paralleled HBT cells, not just the amplifier's average operating point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q1', 0)">A) Uneven current sharing between cells under thermal stress can concentrate current into a subset of cells, accelerating localized thermal runaway even while the average appears nominal</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q1', 1)">B) All paralleled HBT cells always share current perfectly evenly under any thermal condition</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q1', 2)">C) Thermal runaway risk only exists at the amplifier's average operating point, never in individual cells</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q1', 3)">D) Current sharing between paralleled cells has no relationship to thermal runaway risk</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l3_q2">
            <div class="quiz-q-text">Why must automotive radar PA qualification optimize PAE at the actual automotive duty cycle rather than at the amplifier's peak efficiency point alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q2', 0)">A) A PA optimized purely for maximum PAE at one operating point can exhibit substantially degraded efficiency at the different power level automotive radar duty cycling actually demands</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q2', 1)">B) PAE is always identical across every possible power level and duty cycle for any given amplifier</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q2', 2)">C) Automotive radar amplifiers always operate exactly at their peak efficiency point during normal use</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q2', 3)">D) Optimizing for peak efficiency always guarantees optimal efficiency at every other operating point too</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l3_q3">
            <div class="quiz-q-text">Why does high OIP3 matter specifically for automotive radar performance in dense traffic scenarios?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q3', 0)">A) Insufficient linearity generates intermodulation distortion products from strong nearby reflections that can mask or mimic weaker distant target signals</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q3', 1)">B) OIP3 only matters in low-traffic scenarios with a single reflected target present</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q3', 2)">C) Intermodulation distortion products have no relationship to a radar's ability to detect distant weak targets</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l3_q3', 3)">D) Dense traffic scenarios never produce multiple simultaneous reflected signals of different strengths</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive SiGe BiCMOS Radar Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige93_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & HARSH-ENVIRONMENT TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Harsh-Environment Transport</div>
            <div class="level-subtitle">Analyze high-temperature carrier transport, impact ionization, safe operating areas (SOA), electromechanical MEMS, and optical sensitivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>SiGe HBT Noise Physics: Collector Shot Noise & Base Resistance (rb)</h3>
                <p>Collector shot noise arises from the discrete, random nature of charge carriers crossing the collector junction, an unavoidable quantum-statistical noise source present in any bipolar transistor, while base resistance contributes thermal noise that couples directly into the amplified signal path.</p>
                <p>Automotive SiGe HBT noise optimization specifically targets base resistance reduction through base contact geometry and doping profile design, since unlike collector shot noise which is a fundamental physical limit difficult to reduce further, base resistance is a design parameter engineers can directly influence to lower overall transistor noise figure.</p>
                <ul>
                    <li><strong>Shot Noise vs Base Resistance Noise:</strong> Collector shot noise is a fundamental quantum-statistical limit, while base resistance thermal noise is a design parameter that can be directly engineered.</li><li><strong>Base Resistance as the Actionable Lever:</strong> Noise optimization targets base resistance reduction specifically because, unlike shot noise, it responds directly to contact geometry and doping profile design choices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$NF \approx 1 + \frac{r_b + r_e/2}{R_s} + \frac{(r_b+r_e)^2 + r_e R_s/2}{2\beta R_s^2} \cdot \text{(simplified HBT noise model)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Minimum Noise Figure (NFmin &lt; 4 dB @ 77GHz)</h3>
                <p>NFmin represents the lowest achievable noise figure for a given transistor at a specific bias and frequency, measured under the optimal source impedance match condition, distinct from the noise figure actually achieved in a real circuit where practical impedance matching constraints prevent reaching this theoretical minimum exactly.</p>
                <p>Automotive SiGe HBT LNA design targets NFmin below 4 dB at 77GHz as the device-level benchmark, then separately qualifies how closely the actual circuit implementation approaches this benchmark given the practical matching network losses and bias current tradeoffs real automotive LNA designs must accommodate.</p>
                <ul>
                    <li><strong>NFmin as Theoretical Device Benchmark:</strong> The lowest achievable noise figure under optimal source impedance match, distinct from what a real circuit implementation actually achieves.</li><li><strong>Device Benchmark vs Circuit Reality:</strong> NFmin sets the device-level target; actual circuit NF is separately qualified against practical matching network losses and bias tradeoffs that prevent reaching NFmin exactly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$NF_{\text{actual}} = NF_{\min} + \frac{4 r_n |\Gamma_{\text{opt}} - \Gamma_s|^2}{(1-|\Gamma_s|^2)|1+\Gamma_{\text{opt}}|^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>High-Linearity Double-Balanced Gilbert Cell Mixers</h3>
                <p>A double-balanced Gilbert cell mixer uses a balanced switching topology that cancels even-order distortion products and local oscillator leakage at the output, improving linearity and spectral purity compared to a simpler single-balanced or unbalanced mixer topology.</p>
                <p>Automotive SiGe BiCMOS radar mixer design specifically leverages the HBT's superior transconductance linearity compared to equivalent CMOS switching transistors to extend the Gilbert cell's own linearity advantage further, since the mixer's overall linearity depends on both the balanced topology and the linearity of the individual switching devices composing it.</p>
                <ul>
                    <li><strong>Balanced Cancellation Topology:</strong> Double-balanced switching cancels even-order distortion and LO leakage at the output, improving linearity versus simpler single-balanced mixer topologies.</li><li><strong>HBT Transconductance Advantage:</strong> SiGe HBT's superior transconductance linearity versus CMOS switches extends the Gilbert cell's topological linearity advantage further at the device level.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IM2}_{\text{suppressed}} \propto \text{BalanceAccuracy}, \quad \text{Linearity}_{\text{overall}} = f(\text{topology}, g_{m,\text{HBT linearity}})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Resistance rb (Ω)</span><span class="ctrl-val" id="autosigebicmosradar_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l4_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_4();">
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
                <div class="ro-label">Minimum Noise Figure NFmin (dB)</div>
                <div class="ro-val" id="autosigebicmosradar_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l4_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l4_q1">
            <div class="quiz-q-text">Why does automotive SiGe HBT noise optimization specifically target base resistance reduction rather than trying to reduce collector shot noise?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q1', 0)">A) Collector shot noise is a fundamental quantum-statistical limit, while base resistance is a design parameter engineers can directly influence through contact geometry and doping</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q1', 1)">B) Collector shot noise is always easier to reduce through design changes than base resistance</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q1', 2)">C) Base resistance has no measurable contribution to a SiGe HBT's overall noise figure</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q1', 3)">D) Shot noise and base resistance noise are the exact same physical phenomenon with different names</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l4_q2">
            <div class="quiz-q-text">Why is NFmin described as a theoretical device-level benchmark rather than the noise figure a real automotive LNA circuit actually achieves?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q2', 0)">A) NFmin is measured under optimal source impedance match, while practical matching network losses and bias tradeoffs in a real circuit prevent reaching this exact minimum</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q2', 1)">B) NFmin and the actual achieved circuit noise figure are always numerically identical in practice</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q2', 2)">C) Real circuit implementations always achieve noise figure better than the theoretical NFmin value</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q2', 3)">D) Source impedance matching has no relationship to how close a real circuit comes to NFmin</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l4_q3">
            <div class="quiz-q-text">Why does SiGe BiCMOS radar mixer design leverage HBT transconductance linearity in addition to the Gilbert cell's balanced topology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q3', 0)">A) The mixer's overall linearity depends on both the balanced topology and the linearity of the individual switching devices composing it</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q3', 1)">B) Balanced topology alone always fully determines mixer linearity regardless of the switching device technology used</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q3', 2)">C) HBT transconductance linearity has no relationship to the mixer's overall distortion performance</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l4_q3', 3)">D) Gilbert cell topology eliminates the need for any consideration of individual device linearity</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive SiGe BiCMOS Radar Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige94_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & ZERO-DEFECT MANUFACTURING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Zero-Defect Manufacturing</div>
            <div class="level-subtitle">Examine automotive FEOL/BEOL fabrication, deep trench isolation, high-energy well implants, thick copper metallization, and backside processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Monolithic BiCMOS Integration (SiGe HBT + CMOS Control Logic)</h3>
                <p>BiCMOS process technology fabricates SiGe HBT devices and CMOS transistors on the same die, requiring the process flow to accommodate both device types' distinct doping profiles, thermal budgets, and layer stacks without one device type's optimal processing conditions compromising the other's performance.</p>
                <p>Automotive BiCMOS radar SoC qualification validates that CMOS digital switching activity does not introduce substrate noise coupling into the sensitive analog HBT RF circuitry sharing the same die, since this coupling risk is a direct consequence of monolithic integration that a separate-die HBT-plus-CMOS architecture would not face.</p>
                <ul>
                    <li><strong>Dual-Device-Type Process Accommodation:</strong> BiCMOS process flow accommodates both HBT and CMOS doping profiles, thermal budgets, and layer stacks without either compromising the other's performance.</li><li><strong>Substrate Noise Coupling Risk:</strong> CMOS digital switching can couple substrate noise into sensitive analog HBT RF circuitry sharing the die, a risk unique to monolithic integration versus separate-die architectures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{substrate coupled}} \propto \text{CMOS switching activity} \cdot \kappa_{\text{substrate isolation}}^{-1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Thick Top-Metal Layers for High-Q Inductors and Transmission Lines</h3>
                <p>On-chip inductors and transmission lines used in mmWave matching networks require low metal resistance to achieve high quality factor, and thick top-metal layers specifically added to the BiCMOS process stack reduce this resistance compared to the thinner metal layers standard digital CMOS processes typically provide.</p>
                <p>Automotive SiGe BiCMOS process qualification validates that adding this thick top-metal option does not introduce planarity or via-connection challenges for the underlying digital interconnect layers, since the thick metal layer's own processing requirements must integrate smoothly with the rest of the BiCMOS stack rather than being treated as an isolated addition.</p>
                <ul>
                    <li><strong>Low-Resistance High-Q Enablement:</strong> Thick top-metal layers reduce inductor/transmission-line resistance compared to standard thinner digital CMOS metal layers, directly raising achievable quality factor.</li><li><strong>Stack-Integration Validation:</strong> Thick metal's own processing must integrate smoothly with underlying digital interconnect layers, avoiding planarity or via-connection challenges from treating it as an isolated addition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{inductor}} = \frac{\omega L}{R_{\text{series}}}, \quad R_{\text{series}} \downarrow \text{ with thick top-metal}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Deep Trench Isolation (DTI) Around Bipolar Devices</h3>
                <p>Deep trench isolation surrounds each HBT device with a trench extending deep into the substrate, electrically isolating adjacent devices and suppressing the parasitic substrate current paths that would otherwise couple noise or crosstalk between closely packed bipolar transistors.</p>
                <p>Automotive SiGe BiCMOS layout qualification validates DTI effectiveness specifically at the device densities modern radar SoCs require, since isolation effectiveness proven at the lower device density of earlier BiCMOS generations does not automatically guarantee adequate isolation once device spacing shrinks to accommodate the higher integration density current radar SoC designs demand.</p>
                <ul>
                    <li><strong>Substrate Isolation Mechanism:</strong> Deep trenches surrounding each HBT suppress parasitic substrate current paths that would otherwise couple noise or crosstalk between closely packed devices.</li><li><strong>Density-Dependent Re-Validation:</strong> Isolation effectiveness at lower legacy device density does not automatically guarantee adequacy at the higher integration density modern radar SoCs require.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isolation}(d_{\text{spacing}}) \text{ must be re-validated as } d_{\text{spacing}} \text{ shrinks with increasing integration density}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Top Metal Thickness (µm)</span><span class="ctrl-val" id="autosigebicmosradar_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l5_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_5();">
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
                <div class="ro-label">mmWave Inductor Q-Factor</div>
                <div class="ro-val" id="autosigebicmosradar_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l5_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l5_q1">
            <div class="quiz-q-text">Why must automotive BiCMOS radar SoC qualification validate against substrate noise coupling between CMOS digital logic and analog HBT RF circuitry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q1', 0)">A) CMOS digital switching can couple substrate noise into sensitive analog HBT RF circuitry sharing the same die, a risk unique to monolithic integration</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q1', 1)">B) Substrate noise coupling can only occur between two HBT devices, never between CMOS and HBT circuitry</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q1', 2)">C) Monolithic integration always eliminates any possibility of noise coupling between device types</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q1', 3)">D) Separate-die HBT-plus-CMOS architectures face exactly the same substrate coupling risk as monolithic integration</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l5_q2">
            <div class="quiz-q-text">Why must adding thick top-metal layers to a BiCMOS process be validated for integration with the rest of the stack, not treated as an isolated addition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q2', 0)">A) The thick metal layer's own processing requirements must integrate smoothly with underlying digital interconnect layers to avoid planarity or via-connection challenges</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q2', 1)">B) Thick top-metal layers never interact with any other layer in the BiCMOS process stack</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q2', 2)">C) Adding thick metal always automatically improves every other layer's processing with no integration risk</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q2', 3)">D) Planarity and via-connection issues only occur in processes without any thick metal layers</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l5_q3">
            <div class="quiz-q-text">Why can't deep trench isolation effectiveness proven at an earlier BiCMOS generation's device density be assumed adequate for modern high-density radar SoCs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q3', 0)">A) Isolation effectiveness at lower legacy device density does not automatically guarantee adequacy once device spacing shrinks for higher integration density</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q3', 1)">B) Deep trench isolation effectiveness is always completely independent of device spacing or density</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q3', 2)">C) Modern radar SoCs always use exactly the same device density as earlier BiCMOS generations</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l5_q3', 3)">D) Device spacing has no relationship to how effectively deep trench isolation suppresses crosstalk</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive SiGe BiCMOS Radar Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige95_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q100, IATF 16949, ASIL D & STOCHASTIC RELIABILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability</div>
            <div class="level-subtitle">Investigate Arrhenius thermal acceleration, electromigration, BTI, gate oxide breakdown, part-average testing (PAT), and zero-DPPM methodology.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q100 Grade 1 Long-Range Radar Qualification</h3>
                <p>Grade 1 qualification covering -40°C to +125°C applies to SiGe BiCMOS long-range radar modules mounted at typical front-bumper or grille locations, requiring both the HBT RF circuitry and CMOS digital logic on the integrated die to independently meet this full temperature range.</p>
                <p>Automotive SiGe BiCMOS Grade 1 qualification specifically validates HBT RF parameters like gain and noise figure at temperature extremes separately from standard CMOS digital functional test, since bipolar transistor gain and noise characteristics shift with temperature through different physical mechanisms than CMOS digital logic's temperature-dependent timing margins.</p>
                <ul>
                    <li><strong>Dual-Subsystem Grade 1 Compliance:</strong> Both HBT RF circuitry and CMOS digital logic on the integrated die must independently meet the full Grade 1 temperature range.</li><li><strong>Distinct Temperature-Dependence Mechanisms:</strong> Bipolar gain/noise characteristics shift with temperature through different physical mechanisms than CMOS digital timing margins, requiring separate validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} = \text{Qualified}_{\text{HBT RF}}(-40°C, 125°C) \land \text{Qualified}_{\text{CMOS digital}}(-40°C, 125°C)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Electromigration in Emitter Metal Fingers Under High Current Density</h3>
                <p>High-power SiGe HBT power amplifier cells drive substantial current density through narrow emitter metal fingers, and sustained high current density accelerates electromigration, the gradual physical displacement of metal atoms under current flow that can eventually open a void in the metal interconnect.</p>
                <p>Automotive SiGe PA emitter metal qualification specifically validates electromigration lifetime at the actual current density the power amplifier's worst-case automotive duty cycle imposes, since electromigration lifetime depends steeply on current density, making even a moderate underestimate of actual operating current density produce a substantial overestimate of true electromigration lifetime margin.</p>
                <ul>
                    <li><strong>Current-Density-Driven Electromigration:</strong> High current density through narrow emitter metal fingers accelerates electromigration, the gradual atom displacement that can eventually void the interconnect.</li><li><strong>Steep Current-Density Sensitivity:</strong> Electromigration lifetime depends steeply on current density, so even a moderate underestimate of actual operating density substantially overestimates true lifetime margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{50,\text{EM}} = A \cdot J^{-n} \cdot e^{E_a/kT}, \quad n \approx 2 \quad \text{(steep current density dependence)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>High-Temperature Collector Leakage (ICBO @ 150°C)</h3>
                <p>Collector-base leakage current with the emitter open increases substantially at elevated temperature, and automotive SiGe HBT qualification tracks ICBO specifically at 150°C to verify this leakage remains within acceptable bounds across the device's automotive thermal operating range.</p>
                <p>Automotive ICBO qualification monitors leakage trend across extended high-temperature stress duration rather than only a single endpoint measurement, since a gradually increasing ICBO trend that still passes the final threshold check can indicate a slow junction degradation mechanism that would eventually exceed spec given additional field operating time.</p>
                <ul>
                    <li><strong>Elevated-Temperature Leakage Tracking:</strong> ICBO increases substantially at elevated temperature, tracked specifically at 150°C to verify it stays within bounds across the automotive thermal range.</li><li><strong>Trend Monitoring Over Endpoint Check:</strong> A gradually increasing ICBO trend passing the final threshold can indicate slow junction degradation that would eventually exceed spec with more field time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{CBO}(T) = I_{CBO,0} \cdot e^{-E_a/kT}, \quad \text{trended across extended stress duration, not just endpoint}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Emitter Current (mA)</span><span class="ctrl-val" id="autosigebicmosradar_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l6_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_6();">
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
                <div class="ro-label">Emitter Current Density (MA/cm²)</div>
                <div class="ro-val" id="autosigebicmosradar_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l6_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l6_q1">
            <div class="quiz-q-text">Why must AEC-Q100 Grade 1 qualification validate HBT RF parameters at temperature extremes separately from standard CMOS digital functional testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q1', 0)">A) Bipolar transistor gain and noise characteristics shift with temperature through different physical mechanisms than CMOS digital logic's temperature-dependent timing margins</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q1', 1)">B) HBT RF parameters and CMOS digital timing margins always respond identically to temperature changes</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q1', 2)">C) Temperature extremes only affect CMOS digital logic, never bipolar RF transistor characteristics</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q1', 3)">D) A single combined test can always fully characterize both HBT RF and CMOS digital behavior at temperature extremes</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l6_q2">
            <div class="quiz-q-text">Why does an underestimate of actual operating current density in emitter metal fingers produce a substantial overestimate of true electromigration lifetime margin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q2', 0)">A) Electromigration lifetime depends steeply on current density, so even a moderate underestimate in density translates into a disproportionately large lifetime overestimate</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q2', 1)">B) Electromigration lifetime has no mathematical relationship to the current density flowing through the metal</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q2', 2)">C) Electromigration lifetime depends only on temperature and is completely independent of current density</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q2', 3)">D) A moderate current density underestimate always produces an equally moderate lifetime overestimate</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l6_q3">
            <div class="quiz-q-text">Why does automotive ICBO qualification trend leakage current over extended high-temperature stress duration rather than relying only on a final endpoint check?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q3', 0)">A) A gradually increasing ICBO trend that still passes the final threshold can indicate a slow junction degradation mechanism that would eventually exceed spec given more field time</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q3', 1)">B) ICBO leakage current never actually changes over the course of extended thermal stress testing</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q3', 2)">C) A single endpoint measurement always provides strictly more diagnostic information than a trended measurement</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l6_q3', 3)">D) Collector-base leakage at elevated temperature has no relationship to underlying junction degradation</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive SiGe BiCMOS Radar AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige96_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS VEHICLES, MEGAWATT POWERTRAINS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Vehicles, Megawatt Powertrains & Fellow Honors</div>
            <div class="level-subtitle">Evaluate next-generation centralized zonal architectures, sub-ppb failure rates, 800V/1200V wide-bandgap powertrains, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Sub-THz (120–140 GHz) SiGe Front-Ends for Autonomous Shuttles</h3>
                <p>Sub-THz SiGe front-ends operating near 120-140 GHz push the HBT's already-high cutoff frequency margin further, offering wider available bandwidth for finer range resolution at the cost of substantially higher atmospheric attenuation that limits effective detection range compared to conventional 77GHz radar.</p>
                <p>Automotive sub-THz SiGe adoption has focused first on low-speed autonomous shuttle applications specifically because their shorter required detection range tolerates the attenuation penalty, mirroring the same adoption pattern seen with sub-THz RF-CMOS radar, but SiGe's superior noise figure at these frequencies gives it an edge over RF-CMOS for the weak-signal detection sub-THz operation inherently demands.</p>
                <ul>
                    <li><strong>Wider Bandwidth at Higher Attenuation Cost:</strong> Sub-THz operation offers finer range resolution via wider bandwidth, traded against substantially higher atmospheric attenuation limiting effective range.</li><li><strong>SiGe Noise-Figure Edge at Sub-THz:</strong> SiGe's superior noise figure at these frequencies gives it an advantage over RF-CMOS for the weak-signal detection sub-THz operation inherently demands.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{effective}}(140\text{GHz}) = R_{\text{nominal}} \cdot e^{-\gamma_{\text{atm}}(140\text{GHz}) \cdot R_{\text{nominal}}}, \quad NF_{\text{SiGe}} < NF_{\text{RF-CMOS}} \text{ at this frequency}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Differential Lens-Coupled mmWave Radars</h3>
                <p>Lens-coupled radar architectures place a dielectric lens over the chip's on-die antenna to focus and shape the radiated beam, improving effective antenna gain and directivity beyond what the compact on-chip antenna alone could achieve without the lens.</p>
                <p>Automotive differential lens-coupled SiGe radar qualification validates lens-to-die alignment tolerance specifically, since even a small lens placement offset relative to the on-die antenna's phase center can measurably degrade the beam-shaping benefit the lens was added to provide, making mechanical assembly tolerance an unusually consequential parameter for this architecture's RF performance.</p>
                <ul>
                    <li><strong>Lens-Enhanced Antenna Gain:</strong> A dielectric lens over the on-die antenna focuses and shapes the radiated beam, improving effective gain and directivity beyond the compact on-chip antenna alone.</li><li><strong>Alignment-Tolerance Sensitivity:</strong> Small lens placement offset relative to the antenna's phase center can measurably degrade beam-shaping benefit, making mechanical assembly tolerance unusually consequential.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_{\text{lens-coupled}} = G_{\text{on-die antenna}} \cdot \eta_{\text{lens}}(\Delta_{\text{alignment}}), \quad \eta_{\text{lens}} \downarrow \text{ as } \Delta_{\text{alignment}} \uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>SiGe BiCMOS Radar Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive SiGe BiCMOS radar engineering is reserved for contributors whose HBT device, BiCMOS integration, or packaging innovation has been adopted across multiple automotive radar product generations with demonstrated, sustained improvement in detection range or noise performance.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as SiGe radar systems scaled from basic 77GHz long-range detection toward sub-THz and lens-coupled architectures, not merely whether it solved the specific SiGe BiCMOS integration challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>SiGe BiCMOS Radar Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation improvement in detection range or noise performance.</li><li><strong>Sub-THz-Scaling Durability Criterion:</strong> Judged on benefit persisting as systems scaled from basic 77GHz toward sub-THz and lens-coupled architectures, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta\text{Performance}_p \cdot \text{GenerationsSustained}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive SiGe BiCMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sige bicmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EIRP Radiated Power (dBm)</span><span class="ctrl-val" id="autosigebicmosradar_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosigebicmosradar_l7_c1_val').innerText = this.value + ' %'; updateLab_autosigebicmosradar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosigebicmosradar_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosigebicmosradar_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosigebicmosradar_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosigebicmosradar_7();">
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
                <div class="ro-label">Max Detection Distance (m)</div>
                <div class="ro-val" id="autosigebicmosradar_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosigebicmosradar_l7_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l7_q1">
            <div class="quiz-q-text">Why has automotive sub-THz SiGe adoption focused first on low-speed autonomous shuttle applications rather than highway-speed radar?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q1', 0)">A) Shuttles' shorter required detection range tolerates the atmospheric attenuation penalty that sub-THz operation introduces, a tradeoff less acceptable for highway-speed long-range detection</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q1', 1)">B) Sub-THz SiGe radar has no atmospheric attenuation penalty compared to conventional 77GHz radar</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q1', 2)">C) Highway-speed vehicles always require shorter detection range than low-speed autonomous shuttles</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q1', 3)">D) Atmospheric attenuation at sub-THz frequencies is identical to attenuation at 77GHz</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l7_q2">
            <div class="quiz-q-text">Why is mechanical lens-to-die alignment tolerance an unusually consequential parameter for differential lens-coupled mmWave radar RF performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q2', 0)">A) A small lens placement offset relative to the on-die antenna's phase center can measurably degrade the beam-shaping benefit the lens was added to provide</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q2', 1)">B) Lens placement offset has no measurable effect on the radar's actual beam-shaping performance</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q2', 2)">C) Lens-coupled radar architectures are completely insensitive to any mechanical assembly tolerance</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q2', 3)">D) The on-die antenna's phase center location is irrelevant to how the lens shapes the radiated beam</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosigebicmosradar_l7_q3">
            <div class="quiz-q-text">What distinguishes SiGe BiCMOS Radar Distinguished Fellow Honors from solving a single generation's SiGe integration challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as systems scaled from basic 77GHz detection toward sub-THz and lens-coupled architectures</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single SiGe BiCMOS challenge once</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q3', 2)">C) Scaling toward sub-THz and lens-coupled architectures has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autosigebicmosradar_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how SiGe radar system architecture evolves</button>
            </div>
            <div class="quiz-explanation" id="exp-autosigebicmosradar_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive SiGe BiCMOS Radar Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosige97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of SiGe BiCMOS Radar</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SIGE-932-L1-00000000-VERIFIED</div>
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
    "autosigebicmosradar_l1_q1": {
        "correct": 0,
        "exp": "The heterojunction created by germanium grading asymmetrically lowers the electron injection barrier while preserving the hole back-injection barrier, which is the specific mechanism that boosts current gain beyond homojunction silicon."
    },
    "autosigebicmosradar_l1_q2": {
        "correct": 0,
        "exp": "While steeper grading reduces base transit time via a stronger built-in field, it also introduces more lattice strain, which risks crystal defects that compromise long-term device reliability, requiring a balanced design."
    },
    "autosigebicmosradar_l1_q3": {
        "correct": 0,
        "exp": "Because the radar range equation shows detection range scaling with receiver sensitivity, and sensitivity is set by noise floor, a lower noise figure directly translates into the ability to detect weaker, more distant reflections."
    },
    "autosigebicmosradar_l2_q1": {
        "correct": 0,
        "exp": "Because fmax depends on base resistance and collector-base capacitance in addition to fT, a well-designed HBT with low parasitic resistance and capacitance can achieve fmax above fT."
    },
    "autosigebicmosradar_l2_q2": {
        "correct": 0,
        "exp": "Because real amplifier operation keeps the base connected rather than open, BVCEO reflects the actual effective breakdown condition the device experiences, making it the appropriate design reference rather than the more optimistic BVCBO."
    },
    "autosigebicmosradar_l2_q3": {
        "correct": 0,
        "exp": "Because the product of fT and breakdown voltage stays roughly constant, pushing frequency performance higher through scaling inherently reduces the breakdown voltage margin available for high-power operation, a tradeoff that must be explicitly managed."
    },
    "autosigebicmosradar_l3_q1": {
        "correct": 0,
        "exp": "Because current can concentrate unevenly into specific cells under thermal stress, a subset of cells can experience accelerated thermal runaway risk that the amplifier's average operating point would not reveal."
    },
    "autosigebicmosradar_l3_q2": {
        "correct": 0,
        "exp": "Because efficiency can vary substantially away from the peak-optimized point, qualification must verify PAE specifically at the actual power level and duty cycle the radar will use in real automotive operation."
    },
    "autosigebicmosradar_l3_q3": {
        "correct": 0,
        "exp": "In dense traffic, multiple reflectors of different strengths are present simultaneously, and insufficient linearity lets strong nearby reflections generate intermodulation products that can obscure or mimic the weaker distant signals the radar needs to detect."
    },
    "autosigebicmosradar_l4_q1": {
        "correct": 0,
        "exp": "Because shot noise arises from a fundamental quantum-statistical process that resists further reduction, while base resistance is a concrete design parameter, optimization efforts focus on the parameter that can actually be improved through design."
    },
    "autosigebicmosradar_l4_q2": {
        "correct": 0,
        "exp": "Because NFmin assumes an idealized optimal impedance match that real circuits cannot perfectly achieve due to practical matching network losses and bias current constraints, actual circuit noise figure always sits somewhat above this theoretical minimum."
    },
    "autosigebicmosradar_l4_q3": {
        "correct": 0,
        "exp": "Because overall mixer linearity results from combining the balanced topology's distortion cancellation with the inherent linearity of the devices themselves, SiGe HBT's superior transconductance linearity extends the topological advantage further."
    },
    "autosigebicmosradar_l5_q1": {
        "correct": 0,
        "exp": "Because sharing a die means both device types share the same substrate, CMOS switching noise can couple into sensitive analog circuitry in a way that physically separate dies would not experience, requiring dedicated validation."
    },
    "autosigebicmosradar_l5_q2": {
        "correct": 0,
        "exp": "Because the thick metal layer must coexist with the underlying digital interconnect stack, its processing requirements need to integrate smoothly rather than being added as a standalone feature that could disrupt planarity or via connections."
    },
    "autosigebicmosradar_l5_q3": {
        "correct": 0,
        "exp": "Because isolation effectiveness depends on device spacing, shrinking that spacing to accommodate higher integration density requires independent re-validation rather than assuming performance proven at an earlier, lower-density generation still applies."
    },
    "autosigebicmosradar_l6_q1": {
        "correct": 0,
        "exp": "Because the underlying physical mechanisms governing bipolar gain/noise temperature dependence differ from those governing CMOS digital timing margins, each subsystem requires its own dedicated temperature-extreme validation."
    },
    "autosigebicmosradar_l6_q2": {
        "correct": 0,
        "exp": "Because electromigration lifetime scales with current density raised to a power well above one, even a modest underestimate in actual current density compounds into a much larger overestimate of the device's true lifetime margin."
    },
    "autosigebicmosradar_l6_q3": {
        "correct": 0,
        "exp": "Because a slowly worsening junction degradation can still pass the final endpoint threshold, only trending the leakage over extended stress duration reveals whether a genuine degradation mechanism is developing that would eventually exceed spec."
    },
    "autosigebicmosradar_l7_q1": {
        "correct": 0,
        "exp": "Because sub-THz's wider bandwidth comes with significantly higher atmospheric attenuation that shortens effective range, shuttles' inherently shorter detection range requirement makes this tradeoff far more acceptable than it would be for highway-speed applications."
    },
    "autosigebicmosradar_l7_q2": {
        "correct": 0,
        "exp": "Because the lens's beam-shaping benefit depends on precise alignment with the antenna's phase center, even a small placement offset can measurably erode the gain and directivity improvement the lens was specifically added to achieve."
    },
    "autosigebicmosradar_l7_q3": {
        "correct": 0,
        "exp": "Because SiGe radar systems have evolved from basic 77GHz long-range detection toward sub-THz and lens-coupled architectures, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that evolution."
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
        "title": "Automotive SiGe BiCMOS Radar Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 1."
    },
    "2": {
        "title": "Automotive SiGe BiCMOS Radar Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 2."
    },
    "3": {
        "title": "Automotive SiGe BiCMOS Radar Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 3."
    },
    "4": {
        "title": "Automotive SiGe BiCMOS Radar Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 4."
    },
    "5": {
        "title": "Automotive SiGe BiCMOS Radar Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 5."
    },
    "6": {
        "title": "Automotive SiGe BiCMOS Radar AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 6."
    },
    "7": {
        "title": "Automotive SiGe BiCMOS Radar Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiGe BiCMOS Radar at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosige9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SIGE-932-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosigebicmosradar_1() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_2() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_3() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_4() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_5() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_6() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosigebicmosradar_7() {

                    var c1 = parseFloat(document.getElementById('autosigebicmosradar_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosigebicmosradar_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosigebicmosradar_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosigebicmosradar_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosigebicmosradar_1();
    updateLab_autosigebicmosradar_2();
    updateLab_autosigebicmosradar_3();
    updateLab_autosigebicmosradar_4();
    updateLab_autosigebicmosradar_5();
    updateLab_autosigebicmosradar_6();
    updateLab_autosigebicmosradar_7();
    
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
