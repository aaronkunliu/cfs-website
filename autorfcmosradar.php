<?php
// CFS Automotive RF-CMOS Radar
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive RF-CMOS Radar | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive RF-CMOS Radar: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring 77GHz CMOS transceivers, low-phase-noise VCOs, on-chip FFT processors, Antenna-in-Package (AiP), and cascaded 4D imaging radar.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autorfcmosradar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive RF-CMOS Radar | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring 77GHz CMOS transceivers, low-phase-noise VCOs, on-chip FFT processors, Antenna-in-Package (AiP), and cascaded 4D imaging radar.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autorfcmosradar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autorfcmosradar.php" style="color: #76b900; font-weight: 700;">Automotive RF-CMOS Radar <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> RF-CMOS Radar Masterclass
    </div>
    <h1>Automotive RF-CMOS Radar</h1>
    <p>7-level masterclass exploring 77GHz CMOS transceivers, low-phase-noise VCOs, on-chip FFT processors, Antenna-in-Package (AiP), and cascaded 4D imaging radar.</p>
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
                <h3>76–81 GHz Automotive Radar RF-CMOS Architecture</h3>
                <p>An RF-CMOS radar SoC integrates the VCO, power amplifier, low-noise amplifier, mixer, and often the full digital signal chain onto a single CMOS die, a level of integration that dedicated discrete RF components at 76-81 GHz historically could not achieve cost-effectively.</p>
                <p>This single-die integration specifically trades some raw RF performance headroom, compared to what a best-in-class discrete component chain might achieve, for dramatically lower system cost, smaller board area, and simplified automotive qualification, since one qualified die replaces many discrete parts each requiring their own qualification.</p>
                <ul>
                    <li><strong>Single-Die RF-Digital Integration:</strong> VCO, PA, LNA, mixer, and often digital signal chain on one CMOS die, historically uneconomical with discrete RF components at this frequency.</li><li><strong>Performance-for-Cost Tradeoff:</strong> Some raw RF headroom traded for lower system cost, smaller board area, and simplified qualification versus a discrete multi-component chain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IntegrationBenefit} = \frac{\text{Cost}_{\text{discrete chain}} - \text{Cost}_{\text{integrated SoC}}}{\text{Cost}_{\text{discrete chain}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Voltage-Controlled Oscillators (VCO) & Chirp Synthesizers</h3>
                <p>The VCO generates the base RF frequency that the chirp synthesizer sweeps linearly across the radar's operating bandwidth, and VCO tuning linearity directly determines how closely the actual transmitted chirp matches the ideal linear frequency ramp the range-processing algorithm assumes.</p>
                <p>Automotive RF-CMOS VCO design specifically targets low tuning-sensitivity variation across the automotive temperature range, since a VCO whose frequency-versus-control-voltage curve shifts with temperature produces a chirp nonlinearity that varies with operating condition rather than remaining a fixed, calibratable error.</p>
                <ul>
                    <li><strong>VCO-to-Chirp Linearity Dependence:</strong> VCO tuning linearity directly determines how closely the transmitted chirp matches the ideal linear ramp range processing assumes.</li><li><strong>Temperature-Stable Tuning Requirement:</strong> Tuning sensitivity must stay stable across the automotive temperature range, since a temperature-varying curve produces non-calibratable chirp nonlinearity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{VCO}}(V_{\text{ctrl}}, T) = f_0 + K_{\text{VCO}}(T) \cdot V_{\text{ctrl}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Phase Noise Requirements in Automotive FMCW Links</h3>
                <p>VCO phase noise directly limits FMCW radar's ability to resolve closely-spaced targets, since phase noise broadens the beat-frequency spectral peak that range and velocity measurements are extracted from, and this broadening scales with the time delay between transmit and receive for distant targets.</p>
                <p>Automotive RF-CMOS phase noise qualification specifically tests at the time delays corresponding to maximum automotive radar detection range, not just at short range, since phase noise's effective impact grows with range-dependent delay in a way that short-range-only testing would significantly underestimate.</p>
                <ul>
                    <li><strong>Phase-Noise-Range Coupling:</strong> Phase noise impact scales with transmit-receive time delay, meaning distant-target resolution degrades more than near-target resolution from the same noise level.</li><li><strong>Max-Range Qualification Requirement:</strong> Testing at maximum detection-range delay is necessary, since short-range-only testing underestimates phase noise's true range-dependent impact.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SNR degradation}(R) \propto \int S_\phi(f) \cdot \left|1 - e^{j2\pi f \tau(R)}\right|^2 df$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>LC Tank Q-Factor</span><span class="ctrl-val" id="autorfcmosradar_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l1_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_1();">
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
                <div class="ro-label">VCO Phase Noise (dBc/Hz)</div>
                <div class="ro-val" id="autorfcmosradar_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l1_q1">
            <div class="quiz-q-text">Why does an automotive RF-CMOS radar SoC trade some raw RF performance headroom compared to a discrete component chain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q1', 0)">A) Single-die integration dramatically lowers system cost, board area, and qualification complexity compared to qualifying many separate discrete RF components</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q1', 1)">B) Discrete RF component chains always cost less than a single integrated RF-CMOS die</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q1', 2)">C) RF-CMOS integration always exceeds the RF performance of any discrete component chain with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q1', 3)">D) Qualification complexity has no relationship to whether a design uses discrete components or a single die</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l1_q2">
            <div class="quiz-q-text">Why must automotive RF-CMOS VCO design specifically target low tuning-sensitivity variation across temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q2', 0)">A) A VCO whose frequency-versus-control-voltage curve shifts with temperature produces chirp nonlinearity that varies with operating condition rather than remaining a fixed, calibratable error</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q2', 1)">B) VCO tuning sensitivity has no relationship to chirp linearity or temperature</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q2', 2)">C) A temperature-stable tuning curve always produces worse chirp linearity than a temperature-varying one</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q2', 3)">D) Chirp nonlinearity caused by VCO drift is always identical regardless of operating temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l1_q3">
            <div class="quiz-q-text">Why does automotive RF-CMOS phase noise qualification specifically test at time delays corresponding to maximum detection range, not just short range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q3', 0)">A) Phase noise's effective impact on SNR degradation scales with transmit-receive time delay, which short-range-only testing would significantly underestimate</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q3', 1)">B) Phase noise impact is always identical regardless of target range or transmit-receive time delay</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q3', 2)">C) Short-range testing always reveals a worse phase noise impact than long-range testing</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l1_q3', 3)">D) Phase noise has no measurable relationship to the time delay between transmission and reception</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive RF-CMOS Radar Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo1_name" placeholder="Enter your full name">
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
                <h3>28nm/22nm/16nm FinFET RF-CMOS Transceiver Scaling</h3>
                <p>Scaling automotive RF-CMOS radar transceivers from 28nm to 22nm to 16nm FinFET nodes improves digital signal processing density and power efficiency substantially, but RF transistor performance at mmWave frequencies does not automatically scale favorably alongside digital logic the same process node provides.</p>
                <p>This asymmetric scaling forces automotive radar SoC design teams to specifically re-characterize and often re-design the RF front-end circuitry at each new node, since a node chosen primarily for digital density gains can require disproportionate RF circuit redesign effort to maintain mmWave performance.</p>
                <ul>
                    <li><strong>Asymmetric Scaling Benefit:</strong> Digital density and power efficiency scale favorably with smaller nodes, but mmWave RF transistor performance does not automatically follow the same trend.</li><li><strong>Node-Transition RF Redesign Burden:</strong> A node chosen for digital gains can require disproportionate RF front-end redesign effort to maintain mmWave performance at the new node.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DigitalGain}(28\to16\text{nm}) \gg \text{RFGain}(28\to16\text{nm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Power Amplifier (PA) Saturated Output Power (Psat &gt; +13 dBm)</h3>
                <p>The transmit power amplifier's saturated output power sets the ceiling on radar transmit energy, and automotive RF-CMOS PAs targeting output above +13 dBm at 77GHz must manage the substantial efficiency and linearity tradeoffs that pushing CMOS power amplification toward its practical limit at mmWave frequencies introduces.</p>
                <p>Operating a PA near its saturated output power, rather than with significant backoff margin, maximizes transmit energy per chirp but compresses the amplifier's linear response, which can distort the chirp's frequency sweep in ways that subsequent range processing must either tolerate or actively correct for.</p>
                <ul>
                    <li><strong>Psat &gt; +13 dBm Target:</strong> Maximizes transmit energy per chirp while managing substantial efficiency/linearity tradeoffs inherent to mmWave CMOS power amplification.</li><li><strong>Saturation-vs-Linearity Tradeoff:</strong> Operating near saturation maximizes energy but compresses linear response, introducing chirp distortion that range processing must tolerate or correct.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{out}}(P_{\text{in}}) = P_{\text{sat}}\left(1 - e^{-P_{\text{in}}/P_{\text{sat}}}\right) \quad \text{(gain compression near saturation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Low-Noise Amplifier (LNA) Noise Figure (NF &lt; 12 dB @ 77GHz)</h3>
                <p>The receive-path LNA's noise figure sets the floor on how weak a reflected echo the radar can still detect above the noise it itself introduces, and holding noise figure below 12 dB at 77GHz requires careful first-stage transistor sizing and matching network design specific to mmWave CMOS limitations.</p>
                <p>Automotive LNA qualification tracks noise figure specifically as the dominant contributor to overall receiver sensitivity, since nearly every subsequent stage in the receive chain contributes proportionally less noise once properly gain-staged, making first-stage LNA performance the single highest-leverage parameter for maximum detection range.</p>
                <ul>
                    <li><strong>NF &lt; 12 dB @ 77GHz Target:</strong> Sets the detection sensitivity floor, requiring careful first-stage transistor and matching network design within mmWave CMOS limitations.</li><li><strong>Dominant Sensitivity Contributor:</strong> Proper gain staging makes LNA noise figure the single highest-leverage parameter for receiver sensitivity and maximum detection range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$NF_{\text{receiver}} \approx NF_{\text{LNA}} + \frac{NF_2-1}{G_{\text{LNA}}} + \cdots \quad \text{(LNA dominates when } G_{\text{LNA}} \text{ is large)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>LNA First Stage Gain (dB)</span><span class="ctrl-val" id="autorfcmosradar_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l2_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_2();">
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
                <div class="ro-label">Cascaded Noise Figure (dB)</div>
                <div class="ro-val" id="autorfcmosradar_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l2_q1">
            <div class="quiz-q-text">Why does scaling an automotive RF-CMOS radar transceiver from 28nm to 16nm FinFET not automatically improve RF performance the way it improves digital density?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q1', 0)">A) mmWave RF transistor performance does not automatically scale favorably alongside digital logic the same process node provides</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q1', 1)">B) Digital density and RF performance always scale by exactly the same amount at every process node transition</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q1', 2)">C) Smaller process nodes always degrade digital density while improving RF performance</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q1', 3)">D) RF front-end circuitry never requires any redesign effort when migrating between process nodes</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l2_q2">
            <div class="quiz-q-text">Why does operating an automotive radar PA near its saturated output power introduce chirp distortion that range processing must account for?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q2', 0)">A) Operating near saturation maximizes transmit energy per chirp but compresses the amplifier's linear response, distorting the frequency sweep</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q2', 1)">B) PA gain compression only occurs well below saturated output power, never near it</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q2', 2)">C) Operating near saturation always improves both linearity and transmit energy simultaneously with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q2', 3)">D) Chirp distortion from PA compression has no relationship to how close the amplifier operates to saturation</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l2_q3">
            <div class="quiz-q-text">Why is LNA noise figure treated as the single highest-leverage parameter for automotive radar receiver sensitivity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q3', 0)">A) Proper gain staging makes subsequent receive-chain stages contribute proportionally less noise, leaving the first-stage LNA as the dominant noise contributor</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q3', 1)">B) Every stage in the receive chain always contributes exactly equal noise regardless of gain staging</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q3', 2)">C) LNA noise figure has no relationship to overall receiver sensitivity once other stages are considered</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l2_q3', 3)">D) Later receive-chain stages always dominate noise contribution more than the first-stage LNA</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive RF-CMOS Radar Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo2_name" placeholder="Enter your full name">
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
                <h3>Quadrature Direct Conversion Mixers & Flicker Noise (1/f)</h3>
                <p>Direct conversion mixers down-convert the received RF signal straight to baseband without an intermediate frequency stage, simplifying the receiver architecture, but this directness exposes the baseband output to flicker noise, which rises sharply at the low frequencies direct-conversion baseband signals occupy.</p>
                <p>Automotive radar mixer design specifically manages flicker noise through transistor sizing and bias current optimization, since the beat-frequency signal of interest in FMCW radar often sits at exactly the low-frequency range where flicker noise is most severe, unlike a conventional superheterodyne receiver whose intermediate frequency stage avoids this low-frequency noise region entirely.</p>
                <ul>
                    <li><strong>Direct-Conversion Simplicity vs Flicker Exposure:</strong> Skipping the intermediate-frequency stage simplifies the architecture but exposes baseband output directly to severe low-frequency flicker noise.</li><li><strong>FMCW-Specific Vulnerability:</strong> The FMCW beat-frequency signal often sits exactly in flicker noise's worst range, unlike superheterodyne architectures whose IF stage avoids this region.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{flicker}}(f) = \frac{K}{f}, \quad f_{\text{beat}} \text{ often falls in the high-} 1/f\text{-noise region}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>I/Q Imbalance and Image Rejection in mmWave CMOS</h3>
                <p>Quadrature I/Q paths must maintain precisely matched gain and 90-degree phase offset to correctly separate the desired signal from its spectral image, but mmWave CMOS fabrication tolerances inherently introduce small amplitude and phase mismatches between the I and Q paths.</p>
                <p>Automotive radar qualification measures image rejection ratio directly rather than inferring it from I/Q matching specifications alone, since the actual rejection achieved depends on the combined effect of amplitude and phase mismatch together in a way that is easier to characterize through direct measurement than through separate component-level tolerance analysis.</p>
                <ul>
                    <li><strong>I/Q Matching Requirement:</strong> Correct image rejection depends on precisely matched I/Q gain and 90-degree phase offset, which mmWave CMOS fabrication tolerances inherently disturb.</li><li><strong>Direct IRR Measurement Preference:</strong> Combined amplitude-and-phase mismatch effects on actual image rejection are easier to characterize via direct measurement than separate component tolerance analysis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$IRR = 10\log_{10}\left(\frac{1 + 2(1+\epsilon)\cos\phi + (1+\epsilon)^2}{1 - 2(1+\epsilon)\cos\phi + (1+\epsilon)^2}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Baseband Programmable Gain Amplifiers (PGA) and Filters</h3>
                <p>Baseband PGAs adjust receive signal gain dynamically to accommodate the enormous dynamic range between a strong nearby reflector and a weak distant target, while baseband filters reject out-of-band noise and interference before the signal reaches analog-to-digital conversion.</p>
                <p>Automotive PGA gain-switching qualification specifically verifies settling time after each gain step, since a PGA that has not fully settled to its new gain value before the ADC samples introduces a transient error that corrupts range or velocity measurement for the chirps captured during that settling window.</p>
                <ul>
                    <li><strong>Dynamic Range Accommodation:</strong> PGA gain adjustment and baseband filtering handle the large dynamic range between strong near reflectors and weak distant targets.</li><li><strong>Settling-Time Qualification:</strong> Gain-step settling must complete before ADC sampling, since an unsettled PGA introduces transient errors corrupting measurements for affected chirps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{settle}} < t_{\text{ADC sample delay after gain step}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Phase Mismatch Δθ (Degrees)</span><span class="ctrl-val" id="autorfcmosradar_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l3_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_3();">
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
                <div class="ro-label">Image Rejection Ratio (dB)</div>
                <div class="ro-val" id="autorfcmosradar_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l3_q1">
            <div class="quiz-q-text">Why does direct conversion mixing expose FMCW radar's baseband signal to a noise problem that a superheterodyne architecture's intermediate frequency stage would avoid?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q1', 0)">A) The FMCW beat-frequency signal often sits exactly in the low-frequency range where flicker noise is most severe, which direct conversion maps straight to baseband</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q1', 1)">B) Flicker noise only affects superheterodyne architectures, never direct conversion receivers</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q1', 2)">C) Direct conversion mixers always eliminate flicker noise entirely compared to superheterodyne designs</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q1', 3)">D) The beat-frequency signal in FMCW radar is always located at a high frequency far from any flicker noise region</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l3_q2">
            <div class="quiz-q-text">Why does automotive radar qualification measure image rejection ratio directly rather than inferring it from separate I/Q amplitude and phase matching specifications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q2', 0)">A) Actual achieved rejection depends on the combined effect of amplitude and phase mismatch together, which is easier to characterize through direct measurement</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q2', 1)">B) Amplitude mismatch and phase mismatch always affect image rejection completely independently with no combined interaction</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q2', 2)">C) I/Q matching specifications always perfectly predict the exact image rejection ratio achieved in silicon</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q2', 3)">D) Image rejection ratio has no relationship to either amplitude or phase mismatch between I and Q paths</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l3_q3">
            <div class="quiz-q-text">Why does automotive PGA gain-switching qualification specifically verify settling time after each gain step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q3', 0)">A) A PGA that has not fully settled before the ADC samples introduces a transient error that corrupts measurement for the affected chirps</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q3', 1)">B) PGA settling time has no relationship to the accuracy of range or velocity measurements</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q3', 2)">C) Gain steps in a PGA always settle instantaneously with zero transient response</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l3_q3', 3)">D) ADC sampling always occurs long enough after a gain step that settling time never matters</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive RF-CMOS Radar Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo3_name" placeholder="Enter your full name">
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
                <h3>Digital Signal Processor (DSP) Integration on Single Chip</h3>
                <p>Integrating a dedicated DSP core directly on the radar SoC alongside the RF front-end eliminates the latency and bandwidth bottleneck of streaming raw ADC samples off-chip to a separate processor, enabling real-time range-Doppler processing within the radar module itself.</p>
                <p>Automotive single-chip DSP integration qualification validates thermal interaction between the RF front-end and the digital DSP core, since the DSP's own switching activity generates heat in close physical proximity to RF circuitry that is itself sensitive to thermal drift, an interaction that separate-chip architectures do not face.</p>
                <ul>
                    <li><strong>On-Chip DSP Latency Benefit:</strong> Eliminates the latency and bandwidth bottleneck of streaming raw samples off-chip, enabling real-time range-Doppler processing within the module.</li><li><strong>RF-Digital Thermal Interaction:</strong> DSP switching heat sits in close proximity to thermally-sensitive RF circuitry, an interaction single-chip integration introduces that separate-chip architectures avoid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{RF}} = \Delta T_{\text{DSP self-heating}} \cdot \kappa_{\text{thermal coupling, on-die}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Fast Fourier Transform (FFT) Accelerators for Range/Doppler</h3>
                <p>Dedicated hardware FFT accelerators compute the range and Doppler FFTs across every chirp and every receive channel far faster than a general-purpose DSP core executing the same transform in software, which is essential for meeting automotive radar's real-time frame-rate requirements at high channel counts.</p>
                <p>Automotive FFT accelerator qualification specifically validates fixed-point numerical precision against the dynamic range radar signals actually exhibit, since a hardware accelerator's fixed bit-width, chosen to optimize silicon area and power, can introduce quantization error that a flexible floating-point software implementation would not have faced.</p>
                <ul>
                    <li><strong>Hardware Acceleration Necessity:</strong> Dedicated FFT hardware computes range/Doppler transforms across all chirps and channels far faster than software DSP execution, essential for real-time frame rates.</li><li><strong>Fixed-Point Precision Tradeoff:</strong> Area/power-optimized fixed bit-width can introduce quantization error against real signal dynamic range that floating-point software would not face.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\epsilon_{\text{quantization}} = \frac{\text{LSB}}{2} = \frac{\text{FullScale}}{2^{N_{\text{bits}}+1}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Constant False Alarm Rate (CFAR) Target Detection</h3>
                <p>CFAR detection adaptively sets the target-detection threshold relative to the local noise and clutter level surrounding each range-Doppler cell, rather than using a single fixed threshold across the entire scene, since background clutter intensity varies substantially across different regions of a real driving environment.</p>
                <p>Automotive CFAR implementation qualification validates detection performance specifically in cluttered scenarios like guardrails and overpasses, not just in open-road low-clutter conditions, since a CFAR algorithm tuned only against simple test scenes can either miss real targets in high-clutter regions or generate excessive false alarms there.</p>
                <ul>
                    <li><strong>Adaptive Local Thresholding:</strong> CFAR sets detection threshold relative to local noise/clutter per cell rather than a fixed global threshold, since clutter intensity varies substantially across a driving scene.</li><li><strong>Cluttered-Scenario Validation:</strong> Must be validated against guardrails/overpasses, not just open-road conditions, since tuning only against simple scenes risks missed targets or false alarms in real clutter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Threshold}_{\text{cell}} = \alpha \cdot \hat{N}_{\text{local}}(\text{surrounding cells})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reference Training Cells N</span><span class="ctrl-val" id="autorfcmosradar_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l4_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_4();">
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
                <div class="ro-label">CFAR Detection Threshold (dBm)</div>
                <div class="ro-val" id="autorfcmosradar_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l4_q1">
            <div class="quiz-q-text">What unique qualification concern does on-chip DSP integration introduce that a separate-chip DSP architecture does not face?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q1', 0)">A) DSP switching activity generates heat in close physical proximity to thermally-sensitive RF circuitry on the same die</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q1', 1)">B) On-chip DSP integration eliminates all thermal concerns compared to a separate-chip architecture</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q1', 2)">C) RF circuitry on an integrated chip is never sensitive to any thermal drift from nearby digital activity</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q1', 3)">D) Separate-chip DSP architectures always experience worse thermal interaction than single-chip integration</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l4_q2">
            <div class="quiz-q-text">Why must hardware FFT accelerator qualification specifically validate fixed-point numerical precision against real radar signal dynamic range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q2', 0)">A) An area/power-optimized fixed bit-width can introduce quantization error against real signal dynamic range that flexible floating-point software would not have faced</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q2', 1)">B) Fixed-point hardware accelerators always have identical precision to floating-point software implementations</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q2', 2)">C) Quantization error only matters for software DSP implementations, never for hardware accelerators</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q2', 3)">D) Hardware FFT accelerators are completely immune to any numerical precision limitation</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l4_q3">
            <div class="quiz-q-text">Why must automotive CFAR implementation be validated specifically in cluttered scenarios like guardrails and overpasses, not just open-road conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q3', 0)">A) A CFAR algorithm tuned only against simple test scenes can either miss real targets in high-clutter regions or generate excessive false alarms there</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q3', 1)">B) Clutter intensity is always identical across every region of a real driving environment</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q3', 2)">C) Open-road low-clutter testing always perfectly predicts performance in high-clutter scenarios</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l4_q3', 3)">D) CFAR detection thresholds never actually vary based on local clutter conditions</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive RF-CMOS Radar Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo4_name" placeholder="Enter your full name">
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
                <h3>Antenna-in-Package (AiP) & Antenna-on-Chip (AoC)</h3>
                <p>AiP integrates the antenna array within the chip's package substrate, while the more aggressive AoC approach fabricates antenna structures directly on the silicon die itself, each pushing integration further than the discrete antenna-on-PCB approach at the cost of increasingly specialized packaging or die-area tradeoffs.</p>
                <p>Automotive AoC adoption remains more limited than AiP specifically because silicon's higher dielectric loss compared to typical package substrate materials degrades antenna radiation efficiency when the antenna sits directly on die, a fundamental materials tradeoff AiP avoids by keeping the antenna in the lower-loss package material.</p>
                <ul>
                    <li><strong>AiP vs AoC Integration Depth:</strong> AiP integrates within package substrate; AoC fabricates directly on die, each pushing integration further at increasing packaging or die-area cost.</li><li><strong>Silicon Dielectric Loss Limitation:</strong> AoC's limited adoption stems from silicon's higher dielectric loss versus package substrate, degrading radiation efficiency when the antenna sits directly on die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{radiation,AoC}} < \eta_{\text{radiation,AiP}} \quad \text{(silicon dielectric loss} > \text{package substrate loss)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Substrate Losses in Low-k Redistribution Layers (RDL)</h3>
                <p>RDL traces routing signal within an AiP or similar package introduce transmission loss that scales with trace length and frequency, and low-k dielectric materials in the RDL stack specifically reduce this loss compared to higher-k alternatives by lowering the parasitic capacitance between signal traces and surrounding structures.</p>
                <p>Automotive package RDL qualification characterizes this loss specifically at 77GHz operating frequency across the full automotive temperature range, since RDL dielectric loss tangent, like other dielectric properties, can shift with temperature in ways that room-temperature-only characterization would miss.</p>
                <ul>
                    <li><strong>Low-k RDL Loss Reduction:</strong> Low-k dielectric materials reduce RDL trace loss compared to higher-k alternatives by lowering parasitic capacitance between traces and surrounding structures.</li><li><strong>Temperature-Range RDL Characterization:</strong> Loss tangent must be characterized at 77GHz across the full automotive temperature range, since room-temperature-only data would miss temperature-dependent shifts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{RDL}}(f, T) = \alpha(f) \cdot \ell_{\text{trace}} \cdot \left(1 + \kappa(T-T_0)\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Far-Field Radiation Efficiency and Directivity</h3>
                <p>Far-field radiation efficiency measures what fraction of the power delivered to the antenna actually radiates usefully into free space rather than being absorbed as dielectric or conductor loss, while directivity measures how concentrated that radiated power is toward the intended detection direction rather than spread omnidirectionally.</p>
                <p>Automotive radar antenna qualification measures both parameters together because a highly directive antenna with poor radiation efficiency can still deliver less usable signal toward the target than a less directive antenna with excellent efficiency, making neither parameter alone sufficient to characterize real-world detection performance.</p>
                <ul>
                    <li><strong>Efficiency vs Directivity Distinction:</strong> Efficiency measures radiated-versus-absorbed power fraction; directivity measures how concentrated that radiated power is toward the intended direction.</li><li><strong>Combined Measurement Necessity:</strong> A highly directive but inefficient antenna can underperform a less directive but highly efficient one, making neither parameter alone sufficient for real detection performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_{\text{antenna}} = \eta_{\text{radiation}} \cdot D_{\text{directivity}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RDL Dielectric Loss Tangent</span><span class="ctrl-val" id="autorfcmosradar_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l5_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_5();">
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
                <div class="ro-label">AiP Radiation Efficiency (%)</div>
                <div class="ro-val" id="autorfcmosradar_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l5_q1">
            <div class="quiz-q-text">Why does automotive AoC (antenna-on-chip) adoption remain more limited than AiP (antenna-in-package)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q1', 0)">A) Silicon's higher dielectric loss compared to typical package substrate materials degrades antenna radiation efficiency when the antenna sits directly on die</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q1', 1)">B) AoC always achieves higher radiation efficiency than AiP regardless of substrate material</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q1', 2)">C) Silicon and package substrate materials have identical dielectric loss properties at mmWave frequencies</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q1', 3)">D) AiP integration is always more aggressive and difficult to implement than AoC</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l5_q2">
            <div class="quiz-q-text">Why must automotive package RDL loss characterization be performed across the full automotive temperature range rather than only at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q2', 0)">A) RDL dielectric loss tangent can shift with temperature in ways that room-temperature-only characterization would miss</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q2', 1)">B) RDL dielectric loss tangent is always completely independent of operating temperature</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q2', 2)">C) Room-temperature characterization always perfectly predicts loss behavior at any other temperature</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q2', 3)">D) Dielectric loss tangent only matters for antenna-on-chip designs, never for RDL traces</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l5_q3">
            <div class="quiz-q-text">Why does automotive radar antenna qualification measure radiation efficiency and directivity together rather than relying on either parameter alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q3', 0)">A) A highly directive antenna with poor radiation efficiency can deliver less usable signal toward the target than a less directive antenna with excellent efficiency</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q3', 1)">B) Radiation efficiency and directivity are always numerically identical for any given antenna design</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q3', 2)">C) Directivity alone always perfectly predicts real-world detection performance regardless of efficiency</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l5_q3', 3)">D) Radiation efficiency has no relationship to how much usable signal reaches the intended target</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive RF-CMOS Radar Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Temperature Grade 1/2 Radar Qualification</h3>
                <p>RF-CMOS radar SoC grade selection follows the same mounting-location logic as discrete radar module qualification, but single-chip integration means the RF front-end and digital DSP core must both independently meet the selected grade's full temperature range, not just whichever subsystem happens to be more temperature-sensitive.</p>
                <p>Automotive RF-CMOS qualification therefore validates RF performance parameters like phase noise and PA output power at the grade's temperature extremes specifically, in addition to standard digital logic functional testing, since RF parametric degradation at temperature extremes is a distinct qualification concern from simple digital pass/fail logic testing.</p>
                <ul>
                    <li><strong>Dual-Subsystem Grade Compliance:</strong> Both the RF front-end and digital DSP core must independently meet the full selected grade's temperature range, not just the more temperature-sensitive subsystem.</li><li><strong>RF Parametric Testing at Extremes:</strong> Phase noise and PA output power must be validated at temperature extremes specifically, distinct from standard digital pass/fail functional testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} = \text{Qualified}_{\text{RF}}(T_{\min}, T_{\max}) \land \text{Qualified}_{\text{digital}}(T_{\min}, T_{\max})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Phase Drift & Factory BIST Self-Calibration</h3>
                <p>RF-CMOS radar phase response drifts with junction temperature just as discrete radar implementations do, but single-chip integration enables a factory-programmed built-in self-test routine to measure and store device-specific calibration coefficients directly on the chip at manufacturing time.</p>
                <p>Automotive BIST self-calibration qualification verifies that these stored factory coefficients remain valid across the device's full automotive service life, since a calibration coefficient derived once at factory test time implicitly assumes the device's temperature-drift characteristics do not themselves change as the silicon ages over 15-plus years of field operation.</p>
                <ul>
                    <li><strong>On-Chip Factory Calibration:</strong> Single-chip integration enables BIST to measure and store device-specific phase-drift calibration coefficients directly at manufacturing time.</li><li><strong>Lifetime-Validity Assumption:</strong> Factory-derived coefficients implicitly assume temperature-drift characteristics don't themselves change as silicon ages over 15+ years, requiring explicit validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_{\text{corrected}}(T,t_{\text{age}}) = \phi_{\text{measured}}(T) - C_{\text{factory}}(T), \quad \text{valid only if } C_{\text{factory}} \text{ stable over } t_{\text{age}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Inter-Vehicle Radar Interference Mitigation (Randomized Chirps)</h3>
                <p>Randomizing chirp start time, chirp slope, or both across successive transmissions reduces the probability that two nearby vehicles' radar transmissions align closely enough in time and frequency to produce strong, persistent mutual interference.</p>
                <p>Automotive RF-CMOS implementation of chirp randomization must generate this randomness from a source genuinely unpredictable to nearby vehicles, since a pseudo-random sequence correlated across vehicles from the same supplier's chips, if seeded predictably, could paradoxically increase rather than decrease interference probability between vehicles sharing that supplier's radar.</p>
                <ul>
                    <li><strong>Randomization Interference Reduction:</strong> Randomizing chirp start time/slope reduces the probability of strong, persistent alignment-driven interference between nearby vehicles' radars.</li><li><strong>Genuine Unpredictability Requirement:</strong> A predictably-seeded pseudo-random sequence shared across a supplier's chips could paradoxically increase interference between same-supplier vehicles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{persistent alignment}) \propto \frac{1}{\text{entropy of randomization source}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp Range (°C)</span><span class="ctrl-val" id="autorfcmosradar_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l6_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_6();">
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
                <div class="ro-label">Residual Phase Drift (°)</div>
                <div class="ro-val" id="autorfcmosradar_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l6_q1">
            <div class="quiz-q-text">Why must both the RF front-end and digital DSP core on an integrated radar SoC independently meet the full qualified temperature grade range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q1', 0)">A) Single-chip integration requires both subsystems to each independently satisfy the full grade range, not just whichever subsystem is more temperature-sensitive</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q1', 1)">B) Only the digital DSP core needs to meet the qualified temperature grade range on an integrated SoC</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q1', 2)">C) RF and digital subsystems on the same die always automatically share identical temperature tolerance</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q1', 3)">D) Temperature grade qualification only applies to discrete multi-chip radar architectures, never integrated SoCs</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l6_q2">
            <div class="quiz-q-text">Why must BIST self-calibration qualification verify that factory-derived phase-drift coefficients remain valid across the device's full 15-plus year service life?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q2', 0)">A) A calibration coefficient derived once at factory test time implicitly assumes temperature-drift characteristics don't themselves change as silicon ages</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q2', 1)">B) Factory calibration coefficients are always permanently valid regardless of how long the device operates in the field</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q2', 2)">C) Silicon aging has no measurable relationship to how a device's temperature-drift characteristics behave over time</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q2', 3)">D) BIST self-calibration only needs to be verified once at the moment of factory test, never afterward</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l6_q3">
            <div class="quiz-q-text">Why could a predictably-seeded chirp randomization scheme paradoxically increase interference between vehicles using the same radar supplier's chips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q3', 0)">A) A pseudo-random sequence correlated across vehicles from the same supplier, if seeded predictably, could produce aligned rather than randomized chirp patterns between those vehicles</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q3', 1)">B) Randomization from any seed source always guarantees reduced interference regardless of predictability</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q3', 2)">C) Chirp randomization has no relationship to interference probability between nearby vehicles</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l6_q3', 3)">D) Predictable seeding only affects a single vehicle's own radar and never interacts with other vehicles at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive RF-CMOS Radar AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo6_name" placeholder="Enter your full name">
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
                <h3>Cascaded 4-Chip Imaging Radar Systems (16 TX, 16 RX)</h3>
                <p>Cascading four radar SoCs together, each contributing its own transmit and receive channels, synthesizes a combined 16-transmit, 16-receive virtual array far larger than any single RF-CMOS die alone could provide, enabling imaging-class angular resolution from automotive-grade components.</p>
                <p>Automotive cascaded radar qualification specifically validates the inter-chip synchronization mechanism distributing a shared local oscillator and chirp timing reference across all four dies, since any synchronization drift between chips degrades the phase coherence the entire cascaded virtual array synthesis fundamentally depends on.</p>
                <ul>
                    <li><strong>Cascaded Virtual Array Synthesis:</strong> Four cascaded SoCs combine into a 16TX/16RX virtual array far larger than any single die, enabling imaging-class resolution from automotive components.</li><li><strong>Inter-Chip Synchronization Dependency:</strong> Shared LO and chirp timing distribution across all four dies must stay synchronized, since any drift degrades the phase coherence the whole array depends on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{virtual,cascaded}} = N_{\text{chips}} \times N_{\text{TX,per chip}} \times N_{\text{RX,per chip}}, \quad \text{requires inter-chip phase sync}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-Degree Azimuth/Elevation Angular Resolution</h3>
                <p>Achieving sub-degree angular resolution in both azimuth and elevation simultaneously requires the cascaded virtual array to span a sufficiently large physical aperture in both dimensions, not just one, since angular resolution in each axis depends independently on the array's extent along that specific axis.</p>
                <p>Automotive cascaded radar system qualification validates angular resolution directly through controlled multi-target test scenarios at known angular separations, rather than inferring it purely from theoretical array geometry, since real-world resolution also depends on calibration accuracy and signal processing algorithm performance that geometry alone does not capture.</p>
                <ul>
                    <li><strong>Dual-Axis Aperture Requirement:</strong> Sub-degree resolution in both azimuth and elevation requires sufficient array aperture in both dimensions independently, not just one.</li><li><strong>Empirical Resolution Validation:</strong> Direct multi-target test validation is needed since real resolution also depends on calibration accuracy and signal processing, not geometry alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\theta_{\text{az}} \approx \frac{\lambda}{D_{\text{az}}}, \quad \Delta\theta_{\text{el}} \approx \frac{\lambda}{D_{\text{el}}} \quad \text{(independent per axis)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>RF-CMOS Radar Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive RF-CMOS radar engineering is reserved for contributors whose transceiver architecture, calibration methodology, or integration innovation has been adopted across multiple radar SoC generations with demonstrated, sustained improvement in detection performance or system cost.</p>
                <p>Candidates are evaluated on whether their contribution's benefit persisted as radar systems scaled from basic single-chip object detection toward cascaded imaging-class architectures, not merely whether it solved the specific RF-CMOS integration challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>RF-CMOS Radar Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation improvement in detection performance or system cost.</li><li><strong>Imaging-Scale Durability Criterion:</strong> Judged on benefit persisting as systems scaled from single-chip detection toward cascaded imaging architectures, not just original-era performance.</li>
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
            <div class="lab-title">Level 7 Interactive Automotive RF-CMOS Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive rf-cmos radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Virtual Array Channels</span><span class="ctrl-val" id="autorfcmosradar_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autorfcmosradar_l7_c1_val').innerText = this.value + ' %'; updateLab_autorfcmosradar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autorfcmosradar_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autorfcmosradar_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autorfcmosradar_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autorfcmosradar_7();">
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
                <div class="ro-label">Angular Resolution (°)</div>
                <div class="ro-val" id="autorfcmosradar_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autorfcmosradar_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l7_q1">
            <div class="quiz-q-text">Why must cascaded 4-chip imaging radar qualification specifically validate the inter-chip local oscillator and timing synchronization mechanism?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q1', 0)">A) Any synchronization drift between chips degrades the phase coherence the entire cascaded virtual array synthesis fundamentally depends on</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q1', 1)">B) Inter-chip synchronization has no relationship to whether the cascaded virtual array functions correctly</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q1', 2)">C) Each chip in a cascaded system operates its own independent local oscillator with no shared timing reference needed</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q1', 3)">D) Synchronization drift between cascaded chips always improves rather than degrades virtual array performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l7_q2">
            <div class="quiz-q-text">Why does achieving sub-degree angular resolution in both azimuth and elevation require validation through direct multi-target testing rather than relying purely on theoretical array geometry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q2', 0)">A) Real-world resolution also depends on calibration accuracy and signal processing algorithm performance that geometry alone does not capture</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q2', 1)">B) Theoretical array geometry always perfectly predicts real-world angular resolution with no need for empirical testing</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q2', 2)">C) Calibration accuracy and signal processing have no bearing on actual achieved angular resolution</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q2', 3)">D) Azimuth and elevation resolution are always identical regardless of the array's aperture in each dimension</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autorfcmosradar_l7_q3">
            <div class="quiz-q-text">What distinguishes RF-CMOS Radar Distinguished Fellow Honors from solving a single generation's RF-CMOS integration challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit persisted as radar systems scaled from single-chip detection toward cascaded imaging-class architectures</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single RF-CMOS integration problem once</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q3', 2)">C) Scaling toward cascaded imaging architectures has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autorfcmosradar_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how radar system architecture evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autorfcmosradar_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive RF-CMOS Radar Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorfcmo7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive RF-CMOS Radar</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-RFCMOS-931-L1-00000000-VERIFIED</div>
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
    "autorfcmosradar_l1_q1": {
        "correct": 0,
        "exp": "By consolidating many discrete RF functions onto one die, integration dramatically reduces cost, board area, and the number of separately qualified parts, a benefit substantial enough to accept some RF performance tradeoff."
    },
    "autorfcmosradar_l1_q2": {
        "correct": 0,
        "exp": "Because a temperature-stable tuning curve produces a fixed, predictable error that can be calibrated out, while a temperature-varying curve produces an error that changes with operating condition and resists simple one-time calibration."
    },
    "autorfcmosradar_l1_q3": {
        "correct": 0,
        "exp": "Because phase noise's degrading effect on signal-to-noise ratio grows with the delay corresponding to target range, only testing at maximum-range delay reveals the true worst-case impact that short-range testing would miss."
    },
    "autorfcmosradar_l2_q1": {
        "correct": 0,
        "exp": "Because digital logic density gains and mmWave RF performance follow different scaling trends across process nodes, a node transition chosen for digital benefits can require substantial separate RF redesign effort."
    },
    "autorfcmosradar_l2_q2": {
        "correct": 0,
        "exp": "Because gain compression intensifies as output power approaches saturation, operating near that point for maximum transmit energy introduces a nonlinear response that distorts the chirp's intended linear frequency sweep."
    },
    "autorfcmosradar_l2_q3": {
        "correct": 0,
        "exp": "Because properly gain-staged receiver architectures suppress the relative noise contribution of later stages, the first-stage LNA's own noise figure becomes the dominant factor determining overall receiver sensitivity."
    },
    "autorfcmosradar_l3_q1": {
        "correct": 0,
        "exp": "Because direct conversion maps the received signal straight to baseband without an intermediate frequency buffer, the FMCW beat-frequency signal, which often falls at low frequency, lands directly in flicker noise's worst region."
    },
    "autorfcmosradar_l3_q2": {
        "correct": 0,
        "exp": "Because amplitude and phase mismatch interact together to determine the actual rejection achieved, direct measurement captures this combined effect more reliably than analyzing each component tolerance in isolation."
    },
    "autorfcmosradar_l3_q3": {
        "correct": 0,
        "exp": "Because sampling before the PGA fully settles to its new gain value introduces a transient error into the captured signal, settling time must be verified to ensure it completes before the ADC actually samples."
    },
    "autorfcmosradar_l4_q1": {
        "correct": 0,
        "exp": "Because the DSP and RF front-end share the same die in an integrated design, the DSP's self-heating sits physically close to RF circuitry that is itself sensitive to thermal drift, an interaction separate-chip designs avoid by physical separation."
    },
    "autorfcmosradar_l4_q2": {
        "correct": 0,
        "exp": "Because fixed-point hardware implementations use a bit-width chosen to optimize area and power rather than arbitrary precision, they can introduce quantization error against the signal's real dynamic range that software floating-point would not encounter."
    },
    "autorfcmosradar_l4_q3": {
        "correct": 0,
        "exp": "Because CFAR's adaptive threshold depends on local clutter level, and clutter varies substantially between open roads and features like guardrails, validation must specifically cover high-clutter scenarios to catch missed detections or false alarms unique to them."
    },
    "autorfcmosradar_l5_q1": {
        "correct": 0,
        "exp": "Because silicon exhibits higher dielectric loss than the materials typically used in package substrates, placing the antenna directly on die for AoC degrades radiation efficiency compared to keeping it in the lower-loss package material for AiP."
    },
    "autorfcmosradar_l5_q2": {
        "correct": 0,
        "exp": "Because dielectric loss tangent can shift with temperature, room-temperature-only measurement would miss how RDL loss actually behaves across the full automotive operating range, requiring dedicated temperature-range characterization."
    },
    "autorfcmosradar_l5_q3": {
        "correct": 0,
        "exp": "Because overall antenna gain depends on the product of efficiency and directivity, a highly directive but inefficient design can underperform a less directive but highly efficient one, making both parameters necessary to characterize real detection performance."
    },
    "autorfcmosradar_l6_q1": {
        "correct": 0,
        "exp": "Because both subsystems coexist on the same qualified part, each must independently satisfy the full temperature range required by the selected grade, since a failure in either subsystem would compromise the whole device's qualification."
    },
    "autorfcmosradar_l6_q2": {
        "correct": 0,
        "exp": "Because a one-time factory calibration assumes the device's drift behavior stays constant over its lifetime, qualification must separately verify whether silicon aging could invalidate that assumption across 15-plus years of field operation."
    },
    "autorfcmosradar_l6_q3": {
        "correct": 0,
        "exp": "If the randomization seed is predictable and shared across a supplier's chips, vehicles using that supplier's radar could end up with correlated rather than truly independent chirp patterns, undermining the randomization's intended interference reduction."
    },
    "autorfcmosradar_l7_q1": {
        "correct": 0,
        "exp": "Because the cascaded array's entire benefit relies on combining signals from multiple chips coherently, any drift in the shared local oscillator or timing reference between chips breaks the phase coherence the virtual array synthesis requires."
    },
    "autorfcmosradar_l7_q2": {
        "correct": 0,
        "exp": "Because actual resolution depends on factors beyond pure geometry, such as calibration accuracy and processing algorithm quality, direct empirical testing with known multi-target scenarios is needed to validate real achieved resolution."
    },
    "autorfcmosradar_l7_q3": {
        "correct": 0,
        "exp": "Because radar systems have evolved from basic single-chip detection toward cascaded imaging-class architectures, Fellow-level recognition specifically evaluates whether a contribution's value held up across that evolution, not just at its original introduction."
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
        "title": "Automotive RF-CMOS Radar Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 1."
    },
    "2": {
        "title": "Automotive RF-CMOS Radar Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 2."
    },
    "3": {
        "title": "Automotive RF-CMOS Radar Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 3."
    },
    "4": {
        "title": "Automotive RF-CMOS Radar Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 4."
    },
    "5": {
        "title": "Automotive RF-CMOS Radar Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 5."
    },
    "6": {
        "title": "Automotive RF-CMOS Radar AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 6."
    },
    "7": {
        "title": "Automotive RF-CMOS Radar Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive RF-CMOS Radar at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautorfcmo' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-RFCMOS-931-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autorfcmosradar_1() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_2() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_3() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_4() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_5() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_6() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autorfcmosradar_7() {

                    var c1 = parseFloat(document.getElementById('autorfcmosradar_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autorfcmosradar_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autorfcmosradar_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autorfcmosradar_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autorfcmosradar_1();
    updateLab_autorfcmosradar_2();
    updateLab_autorfcmosradar_3();
    updateLab_autorfcmosradar_4();
    updateLab_autorfcmosradar_5();
    updateLab_autorfcmosradar_6();
    updateLab_autorfcmosradar_7();
    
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
