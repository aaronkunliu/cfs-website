<?php
// CFS Automotive In-Vehicle Networking
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive In-Vehicle Networking | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive In-Vehicle Networking: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring CAN-FD transceivers, ±70V fault protection, 1000BASE-T1 PAM3 Ethernet, DPI RF immunity, and 25Gbps time-sensitive networking backbones.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoinvehiclenetworking.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive In-Vehicle Networking | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring CAN-FD transceivers, ±70V fault protection, 1000BASE-T1 PAM3 Ethernet, DPI RF immunity, and 25Gbps time-sensitive networking backbones.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoinvehiclenetworking.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoinvehiclenetworking.php" style="color: #76b900; font-weight: 700;">Automotive In-Vehicle Networking <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Networking Transceiver Masterclass
    </div>
    <h1>Automotive In-Vehicle Networking</h1>
    <p>7-level masterclass exploring CAN-FD transceivers, ±70V fault protection, 1000BASE-T1 PAM3 Ethernet, DPI RF immunity, and 25Gbps time-sensitive networking backbones.</p>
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
                <h3>Automotive Network Protocols: LIN, CAN-FD, FlexRay, Automotive Ethernet</h3>
                <p>LIN, CAN-FD, FlexRay, and automotive Ethernet each occupy a distinct tier in a vehicle's network hierarchy, with LIN serving simple low-cost sensors, CAN-FD handling most body and powertrain communication, FlexRay supporting deterministic safety-critical control, and Ethernet carrying the high-bandwidth data ADAS and infotainment need.</p>
                <p>A modern vehicle deploys all four protocols simultaneously rather than choosing one, since no single protocol's cost, bandwidth, and determinism tradeoff covers every subsystem's requirements, making protocol selection itself a key architectural decision for each specific vehicle network segment.</p>
                <ul>
                    <li>Four-Tier Protocol Hierarchy: Occupying distinct tiers from simple LIN sensors to high-bandwidth Ethernet.</li><li>LIN for Low-Cost Sensors: Serving simple, low-cost sensor communication through LIN.</li><li>FlexRay for Deterministic Safety Control: Supporting deterministic safety-critical control through FlexRay.</li><li>Simultaneous Multi-Protocol Deployment: Deploying all four protocols simultaneously rather than choosing just one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Vehicle networks deploy LIN, CAN-FD, FlexRay, and Ethernet simultaneously}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Physical Layer (PHY) Transceiver Transistor Architectures</h3>
                <p>A physical layer transceiver converts the digital logic levels a microcontroller produces into the specific voltage levels and signaling format each network protocol's bus requires, a conversion that must happen reliably across automotive temperature extremes and supply voltage variation.</p>
                <p>The transistor architecture inside this PHY must switch fast enough to meet the target protocol's data rate while also surviving the harsh electrical environment of an automotive bus, including transient overvoltage events the transceiver's own protection circuitry, covered later in this level, is specifically designed to absorb.</p>
                <ul>
                    <li>Logic-to-Bus Voltage Conversion: Converting microcontroller logic levels into the voltage levels each protocol's bus requires.</li><li>Automotive Environment Reliability: Converting reliably across automotive temperature extremes and supply voltage variation.</li><li>Data-Rate-Matched Switching Speed: Switching fast enough internally to meet the target protocol's data rate.</li><li>Bus-Environment Survival: Surviving the harsh electrical environment including transient overvoltage events.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PHY transceiver converts logic levels to bus signaling across automotive extremes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Differential Signaling & Common-Mode Rejection</h3>
                <p>Differential signaling transmits each bit as a voltage difference between two complementary wires rather than as a single wire's voltage relative to ground, making the signal inherently immune to noise that couples equally onto both wires simultaneously.</p>
                <p>Common-mode rejection is the receiver's ability to reject exactly this equally-coupled noise while still correctly recovering the intended differential signal, a capability that becomes essential in an automotive bus environment saturated with electromagnetic interference from nearby ignition systems and motor drives.</p>
                <ul>
                    <li>Dual-Wire Voltage Difference: Transmitting each bit as a voltage difference between two complementary wires.</li><li>Equal-Coupling Noise Immunity: Gaining immunity to noise that couples equally onto both wires simultaneously.</li><li>Receiver Rejection Capability: Rejecting equally-coupled noise while correctly recovering the intended signal.</li><li>Automotive EMI Necessity: Becoming essential in a bus environment saturated with ignition and motor-drive interference.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Differential signaling and CMRR together reject equally-coupled EMI}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common-Mode Choke Inductance</span><span class="ctrl-val" id="autoinvehiclenetworking_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l1_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_1();">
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
                <div class="ro-label">Common-Mode Rejection (dB)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l1_q1">
            <div class="quiz-q-text">In Automotive In-Vehicle Networking, what is the primary physical objective of Automotive Network Protocols: LIN, CAN-FD, FlexRay, Automotive Ethernet?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q1', 1)">B) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q1', 2)">C) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Physical Layer (PHY) Transceiver Transistor Architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Differential Signaling & Common-Mode Rejection essential to establishing baseline wafer functionality in Automotive In-Vehicle Networking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q3', 1)">B) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive In-Vehicle Networking Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn931_name" placeholder="Enter your full name">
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
                <h3>CAN-FD High-Speed Phase Switching (5 Mbps Transceivers)</h3>
                <p>CAN-FD high-speed phase switching sends the frame's arbitration phase at the standard CAN bit rate but switches to a much faster bit rate, up to 5 Mbps, for the data phase itself, since the data phase doesn't need the same bus-wide arbitration consistency the slower arbitration phase requires.</p>
                <p>Transceivers supporting this dual-rate operation must switch cleanly between the two bit rates within a single frame without introducing timing errors at the transition point, a requirement standard classic-CAN transceivers, designed for only one fixed bit rate, were never built to meet.</p>
                <ul>
                    <li>Dual-Phase Rate Switching: Sending arbitration phase at standard rate, data phase at up to 5 Mbps.</li><li>Arbitration-Consistency Rationale: Needing standard rate for arbitration while data phase doesn't require the same consistency.</li><li>Clean Mid-Frame Transition: Switching cleanly between bit rates within a single frame without timing errors.</li><li>Beyond Classic-CAN Capability: Exceeding what classic-CAN transceivers, built for one fixed rate, were designed to handle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CAN-FD switches bit rate mid-frame between arbitration and data phases}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Loop Delay (tloop &lt; 150 ns) and Asymmetric Propagation Delay</h3>
                <p>Loop delay, the round-trip time for a transceiver's own transmitted signal to propagate through the bus and back to its receiver, must stay below roughly 150 nanoseconds specifically because CAN-FD's fast data-phase bit time leaves very little margin for delay before bits start overlapping and becoming unreadable.</p>
                <p>Asymmetric propagation delay, where the rising-edge and falling-edge transition times through the transceiver differ from each other, compounds this challenge since even a loop delay within spec can still cause bit errors if the asymmetry itself distorts the data-phase bit's effective width.</p>
                <ul>
                    <li>Round-Trip Timing Constraint: Requiring round-trip signal propagation time stay below roughly 150 nanoseconds.</li><li>Fast-Data-Phase Margin Pressure: Needing this tight bound because CAN-FD's fast bit time leaves little delay margin.</li><li>Edge-Asymmetric Distortion: Differing rising-edge and falling-edge transition times through the transceiver.</li><li>Compounding Bit-Width Risk: Distorting the effective data-phase bit width even when loop delay alone is within spec.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Loop delay under 150ns and edge symmetry both constrain CAN-FD timing}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>CAN Partial Networking (CAN-PN) for Standby Current (&lt;20 µA)</h3>
                <p>CAN partial networking lets specific nodes on the bus enter an ultra-low standby current state below 20 microamps while remaining able to wake selectively when a designated wake-up frame specifically addressed to them appears on the bus, rather than requiring the entire network to stay fully powered.</p>
                <p>Achieving this selective wake capability requires the transceiver itself to monitor bus traffic and recognize its designated wake pattern while consuming almost no power, a far more sophisticated low-power listening function than a transceiver that's either fully active or fully off.</p>
                <ul>
                    <li>Selective Ultra-Low Standby: Entering standby below 20 microamps while remaining selectively wakeable.</li><li>Partial-Network Power Savings: Avoiding the need for the entire network to stay fully powered at all times.</li><li>Pattern-Recognition Wake Function: Monitoring bus traffic and recognizing a designated wake pattern while nearly powered off.</li><li>Beyond Binary Power States: Exceeding the sophistication of a transceiver that's simply either fully active or fully off.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CAN-PN wakes selectively below 20µA rather than binary on/off power states}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transceiver Slew Rate</span><span class="ctrl-val" id="autoinvehiclenetworking_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l2_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_2();">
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
                <div class="ro-label">Loop Delay (ns)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive In-Vehicle Networking, which parameter window is critical when executing CAN-FD High-Speed Phase Switching (5 Mbps Transceivers)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q1', 1)">B) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q1', 2)">C) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Loop Delay (tloop &lt; 150 ns) and Asymmetric Propagation Delay?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during CAN Partial Networking (CAN-PN) for Standby Current (&lt;20 µA) to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive In-Vehicle Networking Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn932_name" placeholder="Enter your full name">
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
                <h3>High-Voltage Bus Fault Tolerance (±58V to ±70V Overvoltage)</h3>
                <p>High-voltage bus fault tolerance requires a transceiver's bus pins to survive sustained overvoltage events up to ±58V or even ±70V without damage, since a single shorted wire in the vehicle's wiring harness can expose a bus pin to voltages far beyond the bus's normal operating range.</p>
                <p>Surviving this overvoltage condition without permanent damage, and ideally without disrupting communication on the unaffected portion of the bus, requires dedicated protection circuitry integrated directly into the transceiver rather than relying solely on external protection components elsewhere in the harness.</p>
                <ul>
                    <li>Sustained Overvoltage Survival: Surviving sustained overvoltage events up to ±58V or ±70V without damage.</li><li>Harness-Fault Origin: Exposing bus pins to extreme voltage from a single shorted wire in the wiring harness.</li><li>Non-Disruptive Survival Goal: Surviving without disrupting communication on the unaffected portion of the bus.</li><li>Integrated Protection Requirement: Requiring dedicated protection circuitry integrated directly into the transceiver.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Transceiver bus pins must survive ±58V to ±70V harness fault conditions}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Short-to-Battery and Short-to-Ground Protection Circuits</h3>
                <p>A short-to-battery fault connects a bus wire directly to the vehicle's full battery voltage, while a short-to-ground fault connects it to chassis ground, and each fault type pulls the bus line to a different, equally abnormal voltage that the transceiver's protection circuitry must detect and contain independently.</p>
                <p>Containing either fault type means limiting the fault current the transceiver itself must absorb to a safe level while ideally still permitting unaffected bus lines to continue normal communication, since a fault on one wire shouldn't necessarily take down communication on the entire bus.</p>
                <ul>
                    <li>Battery-Voltage vs. Ground Fault: Connecting a bus wire to either full battery voltage or chassis ground.</li><li>Independent Detection Requirement: Requiring detection and containment of each distinct fault type independently.</li><li>Safe Fault Current Limiting: Limiting the fault current the transceiver itself must absorb to a safe level.</li><li>Bus Continuity Preservation: Ideally permitting unaffected bus lines to continue normal communication despite one fault.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Short-to-battery and short-to-ground faults require independent containment}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>ESD Protection (&gt;8 kV Contact Discharge) on Bus Pins</h3>
                <p>ESD protection on bus pins must survive contact discharge events above 8 kilovolts, a stress level that occurs routinely during vehicle assembly, service, and even normal use whenever a charged person or tool contacts an exposed connector pin.</p>
                <p>Meeting this ESD specification requires on-chip protection structures fast enough to clamp the discharge voltage within nanoseconds of contact, since the discharge event itself happens faster than any external protection component could react if the transceiver's internal clamping weren't already in place.</p>
                <ul>
                    <li>Above-8kV Contact Discharge Survival: Surviving contact discharge events above 8 kilovolts on bus pins.</li><li>Routine Assembly/Service Exposure: Occurring routinely during vehicle assembly, service, and normal use.</li><li>Nanosecond Clamping Speed: Requiring on-chip structures fast enough to clamp voltage within nanoseconds of contact.</li><li>Faster-Than-External-Response Need: Reacting faster than any external protection component could respond alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ESD clamping must respond within nanoseconds to 8kV+ discharge events}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ESD Strike Voltage (kV)</span><span class="ctrl-val" id="autoinvehiclenetworking_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l3_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_3();">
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
                <div class="ro-label">Bus Pin Clamping Margin (V)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence High-Voltage Bus Fault Tolerance (±58V to ±70V Overvoltage)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q1', 1)">B) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q1', 2)">C) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q1', 3)">D) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Short-to-Battery and Short-to-Ground Protection Circuits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q2', 2)">C) Treating a formula that fits one process node as automatically valid for the next node.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q2', 3)">D) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during ESD Protection (&gt;8 kV Contact Discharge) on Bus Pins?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q3', 2)">C) Assuming the process window is symmetric without measuring both extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l3_q3', 3)">D) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive In-Vehicle Networking Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn933_name" placeholder="Enter your full name">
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
                <h3>Single-Pair Automotive Ethernet (100BASE-T1 / 1000BASE-T1)</h3>
                <p>Single-pair automotive Ethernet carries full-duplex data over just two wires, dramatically reducing wiring harness weight and cost compared to the multiple wire pairs standard office Ethernet requires, while 100BASE-T1 and 1000BASE-T1 scale this same single-pair approach to different bandwidth tiers.</p>
                <p>Achieving full-duplex operation, simultaneous bidirectional data flow, over a single wire pair requires sophisticated echo cancellation to separate the locally-transmitted signal from the remotely-received signal sharing the same physical wire, a challenge standard multi-pair Ethernet avoids by dedicating separate wire pairs to each direction.</p>
                <ul>
                    <li>Two-Wire Full-Duplex Operation: Carrying full-duplex data over just two wires rather than multiple pairs.</li><li>Harness Weight/Cost Reduction: Dramatically reducing wiring harness weight and cost versus standard office Ethernet.</li><li>Bandwidth-Tiered Scaling: Scaling the single-pair approach across 100BASE-T1 and 1000BASE-T1 bandwidth tiers.</li><li>Echo Cancellation Requirement: Requiring echo cancellation to separate transmitted and received signals on one wire pair.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Single-pair Ethernet needs echo cancellation that multi-pair Ethernet avoids}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>PAM3 Modulation and Echo Cancellation Hybrid Circuits</h3>
                <p>PAM3 modulation encodes data using three distinct voltage levels per symbol rather than the simple two-level signaling classic Ethernet uses, packing more bits per symbol transmitted and letting single-pair automotive Ethernet achieve its target bandwidth over a bandwidth-limited twisted pair.</p>
                <p>The hybrid circuit pairing PAM3 modulation with echo cancellation must simultaneously decode three voltage levels correctly while also subtracting out the locally-transmitted signal's own reflection, a dual signal-processing task that makes the automotive Ethernet PHY considerably more complex than a simple two-level transceiver.</p>
                <ul>
                    <li>Three-Level Symbol Encoding: Encoding data using three distinct voltage levels per symbol rather than two.</li><li>Bits-Per-Symbol Density Gain: Packing more bits per symbol transmitted than classic two-level signaling.</li><li>Bandwidth-Limited-Pair Achievement: Achieving target bandwidth over a bandwidth-limited twisted pair through this density.</li><li>Dual Signal-Processing Complexity: Simultaneously decoding three voltage levels and canceling echo in one hybrid circuit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PAM3 plus echo cancellation jointly enable single-pair Ethernet bandwidth}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Multi-Gigabit (2.5G / 5G / 10GBASE-T1) Automotive SerDes</h3>
                <p>Multi-gigabit automotive SerDes at 2.5G, 5G, and 10GBASE-T1 push single-pair automotive Ethernet bandwidth well beyond the original 100BASE-T1 and 1000BASE-T1 tiers, bandwidth specifically needed to carry the raw sensor data volume modern ADAS camera and LiDAR arrays generate.</p>
                <p>Reaching these multi-gigabit rates over the same automotive-grade twisted pair cabling requires increasingly sophisticated equalization and error correction, since signal degradation over cable length grows disproportionately worse as symbol rate increases, a physical limit no amount of clever modulation alone can fully overcome.</p>
                <ul>
                    <li>Beyond-Original-Tier Bandwidth: Pushing bandwidth well beyond the original 100BASE-T1/1000BASE-T1 tiers.</li><li>ADAS Sensor Data Driver: Needing this bandwidth specifically to carry raw sensor data from cameras and LiDAR arrays.</li><li>Increasing Equalization Sophistication: Requiring increasingly sophisticated equalization and error correction at higher rates.</li><li>Physical Cable-Length Limit: Facing disproportionately worse signal degradation over cable length as symbol rate increases.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Multi-gigabit SerDes rates face worsening cable-length degradation limits}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cable Attenuation (dB/m)</span><span class="ctrl-val" id="autoinvehiclenetworking_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l4_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_4();">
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
                <div class="ro-label">Receiver SNR (dB)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Single-Pair Automotive Ethernet (100BASE-T1 / 1000BASE-T1), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q1', 1)">B) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q1', 2)">C) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of PAM3 Modulation and Echo Cancellation Hybrid Circuits, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q2', 1)">B) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Multi-Gigabit (2.5G / 5G / 10GBASE-T1) Automotive SerDes, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive In-Vehicle Networking Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn934_name" placeholder="Enter your full name">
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
                <h3>Electromagnetic Emission (EME) and Electromagnetic Immunity (EMI)</h3>
                <p>Electromagnetic emission measures how much unwanted radio-frequency energy a transceiver itself radiates into the vehicle's environment, while electromagnetic immunity measures the opposite direction: how well the transceiver continues operating correctly despite external RF energy from other vehicle systems reaching it.</p>
                <p>Both requirements must be met simultaneously on the same transceiver design, since a design optimized purely for low emission might lack the robust input filtering immunity requires, while a design optimized purely for immunity might itself radiate more than emission limits allow.</p>
                <ul>
                    <li>Outbound Emission Measurement: Measuring unwanted RF energy the transceiver itself radiates outward.</li><li>Inbound Immunity Measurement: Measuring how well the transceiver resists external RF energy reaching it.</li><li>Simultaneous Dual Requirement: Requiring both emission and immunity be met simultaneously on the same design.</li><li>Emission-Immunity Tension: Risking a design optimized for one requirement failing the other without careful balance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EME and EMI requirements must be satisfied simultaneously, not traded off}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Direct Power Injection (DPI @ 36 dBm) Testing Compliance</h3>
                <p>Direct power injection testing at 36 dBm injects a precisely calibrated RF signal directly onto the device's pins through a coupling network, simulating the electromagnetic immunity stress a real vehicle's RF environment would impose without needing an actual anechoic chamber test setup.</p>
                <p>Passing DPI compliance at this power level means the transceiver must maintain correct communication even while that substantial injected RF power is actively present on its own pins, a far more direct and severe immunity stress than the radiated immunity testing covered in the prior module.</p>
                <ul>
                    <li>Calibrated Direct RF Injection: Injecting a precisely calibrated RF signal directly onto the device's pins.</li><li>Chamber-Free Stress Simulation: Simulating real vehicle RF stress without needing an actual anechoic chamber.</li><li>Active-Interference Communication Requirement: Maintaining correct communication while substantial RF power is actively present.</li><li>More Severe Than Radiated Testing: Representing a more direct and severe stress than radiated immunity testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPI at 36 dBm tests communication under directly injected RF interference}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Active Slew-Rate Shaping in High-Side / Low-Side Transceivers</h3>
                <p>Active slew-rate shaping deliberately controls how quickly a transceiver's output voltage transitions between logic levels, since an uncontrolled, overly fast transition generates broadband emission exactly the kind electromagnetic emission testing penalizes.</p>
                <p>Shaping this slew rate differently for high-side and low-side transceiver outputs lets designers tune emission performance independently for each signal path, trading a small amount of switching speed for a direct, controllable reduction in the emission the earlier EME testing module measures.</p>
                <ul>
                    <li>Deliberate Transition Control: Deliberately controlling how quickly output voltage transitions between logic levels.</li><li>Broadband Emission Prevention: Preventing the broadband emission an uncontrolled, overly fast transition would generate.</li><li>Independent High-Side/Low-Side Tuning: Tuning slew rate independently for high-side and low-side output paths.</li><li>Speed-for-Emission Tradeoff: Trading switching speed for a controllable reduction in measured emission.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Slew-rate shaping trades switching speed for controlled emission reduction}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Slew Rate Rise Time (ns)</span><span class="ctrl-val" id="autoinvehiclenetworking_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l5_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_5();">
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
                <div class="ro-label">DPI Pass Margin (dBm)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Electromagnetic Emission (EME) and Electromagnetic Immunity (EMI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q1', 0)">A) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q1', 1)">B) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q1', 2)">C) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q1', 3)">D) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Direct Power Injection (DPI @ 36 dBm) Testing Compliance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Active Slew-Rate Shaping in High-Side / Low-Side Transceivers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive In-Vehicle Networking Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn935_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Temperature Grade 0 Networking Qualification</h3>
                <p>AEC-Q100 Temperature Grade 0 networking qualification requires in-vehicle networking transceivers to operate correctly across the full -40°C to +150°C range, since networking ICs placed in engine-compartment or transmission locations experience the harshest thermal environment any automotive electronics sees.</p>
                <p>Qualifying a transceiver at Grade 0 means verifying every electrical specification covered throughout this page, loop delay, ESD protection, and emission performance alike, holds across this full temperature range rather than just at a single room-temperature test condition.</p>
                <ul>
                    <li>Full -40°C to +150°C Requirement: Requiring correct operation across the full Grade 0 temperature range.</li><li>Harshest-Location Rationale: Needing this because engine-compartment and transmission locations see the harshest thermal environment.</li><li>Whole-Specification Temperature Verification: Verifying every electrical specification holds across the full range.</li><li>Beyond Single-Point Testing: Exceeding verification at just a single room-temperature test condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Grade 0 requires every electrical spec verified across -40°C to +150°C}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Part Average Testing (PAT) for Standby Leakage Currents</h3>
                <p>Part average testing for standby leakage current rejects any individual transceiver whose measured leakage deviates statistically from its production lot's own average, catching a device that technically passes an absolute leakage specification but still stands out as electrically anomalous relative to its peers.</p>
                <p>This statistical rejection matters specifically for standby leakage because a device drawing unusually high leakage current, even within absolute spec, can indicate a latent reliability concern that will only manifest as outright failure later in the vehicle's service life, well after the device shipped.</p>
                <ul>
                    <li>Statistical Lot-Relative Rejection: Rejecting devices whose leakage deviates statistically from their production lot average.</li><li>Absolute-Pass-Yet-Anomalous Catch: Catching devices passing absolute spec but still anomalous relative to peers.</li><li>Standby-Leakage-Specific Concern: Mattering specifically for standby leakage current measurements.</li><li>Latent Reliability Indicator: Indicating a latent reliability concern that manifests as failure later in service life.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PAT catches statistically anomalous leakage that absolute spec alone misses}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Thermal Runaway Protection Under Sustained Bus Contention</h3>
                <p>Thermal runaway protection under sustained bus contention guards against a scenario where a faulty node continuously transmits or holds the bus in a contested state, generating sustained power dissipation in healthy transceivers that must respond to or arbitrate against that faulty traffic.</p>
                <p>Without this protection, sustained contention-driven heating in an otherwise healthy transceiver could progress into a self-reinforcing thermal cycle where rising temperature itself increases power dissipation further, a positive feedback loop the protection circuit must interrupt before it reaches a damaging temperature.</p>
                <ul>
                    <li>Faulty-Node Contention Scenario: Guarding against a faulty node continuously holding the bus in a contested state.</li><li>Sustained Power Dissipation Risk: Generating sustained power dissipation in healthy transceivers responding to faulty traffic.</li><li>Self-Reinforcing Thermal Risk: Risking a self-reinforcing thermal cycle where temperature rise increases dissipation further.</li><li>Positive Feedback Interruption: Interrupting this positive feedback loop before it reaches a damaging temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermal protection interrupts contention-driven positive feedback heating}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp (°C)</span><span class="ctrl-val" id="autoinvehiclenetworking_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l6_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_6();">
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
                <div class="ro-label">Standby Quiescent Current (µA)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Temperature Grade 0 Networking Qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q1', 1)">B) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q1', 2)">C) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Part Average Testing (PAT) for Standby Leakage Currents?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Thermal Runaway Protection Under Sustained Bus Contention?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q3', 1)">B) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive In-Vehicle Networking AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn936_name" placeholder="Enter your full name">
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
                <h3>Time-Sensitive Networking (TSN) Multi-Gigabit Autonomous Backbones</h3>
                <p>Time-sensitive networking extends standard Ethernet with deterministic timing guarantees, letting multi-gigabit automotive backbones carry both best-effort infotainment traffic and hard-real-time autonomous-driving control traffic over the same physical network without the control traffic's timing being disrupted by the bulk data.</p>
                <p>Achieving this coexistence requires precise time synchronization across every node on the backbone and traffic-scheduling mechanisms that reserve guaranteed bandwidth slots for time-critical traffic, a level of network sophistication beyond what standard best-effort Ethernet was ever designed to provide.</p>
                <ul>
                    <li>Deterministic Timing Extension: Extending standard Ethernet with deterministic timing guarantees.</li><li>Mixed-Traffic Coexistence: Carrying best-effort and hard-real-time traffic over the same network without disruption.</li><li>Precise Node Synchronization Requirement: Requiring precise time synchronization across every node on the backbone.</li><li>Beyond Best-Effort Ethernet: Exceeding the sophistication standard best-effort Ethernet was ever designed to provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TSN reserves guaranteed bandwidth for real-time traffic over shared Ethernet}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Asymmetric Multi-Gigabit Camera SerDes (PCIe over Cable)</h3>
                <p>Asymmetric multi-gigabit camera SerDes carries far more data from camera to processor than the processor sends back toward the camera, a traffic pattern fundamentally different from the roughly symmetric upload/download traffic standard networking links are typically designed around.</p>
                <p>Running this asymmetric traffic pattern using a PCIe-over-cable approach extends the same high-bandwidth, low-latency protocol used inside a computer's own expansion slots out across an automotive cable run, letting camera data reach the processing SoC with latency characteristics closer to an internal bus than a traditional network link.</p>
                <ul>
                    <li>Highly Asymmetric Data Flow: Carrying far more data camera-to-processor than processor-to-camera.</li><li>Fundamentally Different Traffic Pattern: Differing fundamentally from roughly symmetric standard networking traffic.</li><li>PCIe-Over-Cable Extension: Extending the internal-expansion-slot PCIe protocol out across an automotive cable run.</li><li>Internal-Bus-Like Latency: Achieving latency characteristics closer to an internal bus than a traditional network link.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PCIe-over-cable extends internal-bus latency to asymmetric camera traffic}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>In-Vehicle Networking Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in in-vehicle networking is reserved for engineers who have advanced transceiver physical layer design, EMC compliance methodology, and multi-gigabit SerDes architecture across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the networking architecture and qualification roadmap used to bring new automotive network backbones, from CAN-FD through multi-gigabit TSN, to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across transceiver physical layer design spanning multiple generations.</li><li>Roadmap Ownership: Defining the networking architecture and qualification roadmap for future network backbones.</li><li>Cross-Program Mentorship: Training the next generation of in-vehicle networking engineers.</li><li>Capstone Synthesis: Integrating PHY design, EMC compliance, multi-gigabit SerDes, and TSN into one discipline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Criteria: } \textstyle\sum(\text{Innovations}) \ge \text{Threshold}, \quad \text{Mentees} \ge N_{\min}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive In-Vehicle Networking Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive in-vehicle networking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SerDes Aggregate Lanes</span><span class="ctrl-val" id="autoinvehiclenetworking_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoinvehiclenetworking_l7_c1_val').innerText = this.value + ' %'; updateLab_autoinvehiclenetworking_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoinvehiclenetworking_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoinvehiclenetworking_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoinvehiclenetworking_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoinvehiclenetworking_7();">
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
                <div class="ro-label">Backbone Bandwidth (Gbps)</div>
                <div class="ro-val" id="autoinvehiclenetworking_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoinvehiclenetworking_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Time-Sensitive Networking (TSN) Multi-Gigabit Autonomous Backbones?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q1', 1)">B) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q1', 2)">C) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Asymmetric Multi-Gigabit Camera SerDes (PCIe over Cable) beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoinvehiclenetworking_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize In-Vehicle Networking Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoinvehiclenetworking_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoinvehiclenetworking_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive In-Vehicle Networking Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoivn937_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of In-Vehicle Networking Transceivers</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-IVN-933-L1-00000000-VERIFIED</div>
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
    "autoinvehiclenetworking_l1_q1": {
        "correct": 2,
        "exp": "Automotive Network Protocols: LIN, CAN-FD, FlexRay, Automotive Ethernet is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive In-Vehicle Networking."
    },
    "autoinvehiclenetworking_l1_q2": {
        "correct": 2,
        "exp": "Physical Layer (PHY) Transceiver Transistor Architectures is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive In-Vehicle Networking."
    },
    "autoinvehiclenetworking_l1_q3": {
        "correct": 1,
        "exp": "Differential Signaling & Common-Mode Rejection is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive In-Vehicle Networking."
    },
    "autoinvehiclenetworking_l2_q1": {
        "correct": 2,
        "exp": "Executing CAN-FD High-Speed Phase Switching (5 Mbps Transceivers) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoinvehiclenetworking_l2_q2": {
        "correct": 1,
        "exp": "Executing Loop Delay (tloop < 150 ns) and Asymmetric Propagation Delay requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoinvehiclenetworking_l2_q3": {
        "correct": 2,
        "exp": "Executing CAN Partial Networking (CAN-PN) for Standby Current (<20 \u00b5A) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoinvehiclenetworking_l3_q1": {
        "correct": 3,
        "exp": "Materials science in High-Voltage Bus Fault Tolerance (\u00b158V to \u00b170V Overvoltage) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoinvehiclenetworking_l3_q2": {
        "correct": 3,
        "exp": "Materials science in Short-to-Battery and Short-to-Ground Protection Circuits is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoinvehiclenetworking_l3_q3": {
        "correct": 3,
        "exp": "Materials science in ESD Protection (>8 kV Contact Discharge) on Bus Pins is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoinvehiclenetworking_l4_q1": {
        "correct": 2,
        "exp": "Quantitative modeling of Single-Pair Automotive Ethernet (100BASE-T1 / 1000BASE-T1) relies on rigorous device physics described by the governing relationship $\\text{SNR}_{\\text{PAM3}} = 10 \\log_{10}\\left(\\frac{E_s}{N_0}\\right) \\ge 24 \\text{ dB}$."
    },
    "autoinvehiclenetworking_l4_q2": {
        "correct": 1,
        "exp": "Quantitative modeling of PAM3 Modulation and Echo Cancellation Hybrid Circuits relies on rigorous device physics described by the governing relationship $\\text{SNR}_{\\text{PAM3}} = 10 \\log_{10}\\left(\\frac{E_s}{N_0}\\right) \\ge 24 \\text{ dB}$."
    },
    "autoinvehiclenetworking_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Multi-Gigabit (2.5G / 5G / 10GBASE-T1) Automotive SerDes relies on rigorous device physics described by the governing relationship $\\text{SNR}_{\\text{PAM3}} = 10 \\log_{10}\\left(\\frac{E_s}{N_0}\\right) \\ge 24 \\text{ dB}$."
    },
    "autoinvehiclenetworking_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Electromagnetic Emission (EME) and Electromagnetic Immunity (EMI) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoinvehiclenetworking_l5_q2": {
        "correct": 0,
        "exp": "High-volume fab integration of Direct Power Injection (DPI @ 36 dBm) Testing Compliance requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoinvehiclenetworking_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Active Slew-Rate Shaping in High-Side / Low-Side Transceivers requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoinvehiclenetworking_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify AEC-Q100 Temperature Grade 0 Networking Qualification using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoinvehiclenetworking_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Part Average Testing (PAT) for Standby Leakage Currents using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoinvehiclenetworking_l6_q3": {
        "correct": 1,
        "exp": "Leading fabs qualify Thermal Runaway Protection Under Sustained Bus Contention using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoinvehiclenetworking_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Time-Sensitive Networking (TSN) Multi-Gigabit Autonomous Backbones push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoinvehiclenetworking_l7_q2": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Asymmetric Multi-Gigabit Camera SerDes (PCIe over Cable) push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoinvehiclenetworking_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in In-Vehicle Networking Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive In-Vehicle Networking Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 1."
    },
    "2": {
        "title": "Automotive In-Vehicle Networking Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 2."
    },
    "3": {
        "title": "Automotive In-Vehicle Networking Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 3."
    },
    "4": {
        "title": "Automotive In-Vehicle Networking Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 4."
    },
    "5": {
        "title": "Automotive In-Vehicle Networking Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 5."
    },
    "6": {
        "title": "Automotive In-Vehicle Networking AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 6."
    },
    "7": {
        "title": "Automotive In-Vehicle Networking Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive In-Vehicle Networking at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoivn93' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-IVN-933-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoinvehiclenetworking_1() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_2() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_3() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_4() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_5() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_6() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoinvehiclenetworking_7() {

                    var c1 = parseFloat(document.getElementById('autoinvehiclenetworking_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoinvehiclenetworking_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoinvehiclenetworking_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoinvehiclenetworking_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoinvehiclenetworking_1();
    updateLab_autoinvehiclenetworking_2();
    updateLab_autoinvehiclenetworking_3();
    updateLab_autoinvehiclenetworking_4();
    updateLab_autoinvehiclenetworking_5();
    updateLab_autoinvehiclenetworking_6();
    updateLab_autoinvehiclenetworking_7();
    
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
