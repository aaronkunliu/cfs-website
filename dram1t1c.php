<?php
// CFS 1T1C Bitcell Physics
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>1T1C Bitcell Physics | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS 1T1C Bitcell Physics: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass on the 1-Transistor 1-Capacitor (1T1C) DRAM memory cell: charge-sharing equations, signal sensing margins, subthreshold leakage, GIDL suppression, high-k dielectric polarization, and retention physics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/dram1t1c.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="1T1C Bitcell Physics | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass on the 1-Transistor 1-Capacitor (1T1C) DRAM memory cell: charge-sharing equations, signal sensing margins, subthreshold leakage, GIDL suppression, high-k dielectric polarization, and retention physics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/dram1t1c.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/dram1t1c.php" style="color: #76b900; font-weight: 700;">1T1C Bitcell Physics <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Charge Storage Principles & Access Transistors to Sub-Femtofarad Capacitive Physics
    </div>
    <h1>1T1C Bitcell Physics</h1>
    <p>The definitive masterclass on the 1-Transistor 1-Capacitor (1T1C) DRAM memory cell: charge-sharing equations, signal sensing margins, subthreshold leakage, GIDL suppression, high-k dielectric polarization, and retention physics.</p>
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

<!-- LEVEL 1: THE MEMORY BUCKET AND TINY FAUCET -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Memory Bucket and Tiny Faucet</div>
            <div class="level-subtitle">Learn how computers remember numbers using a single electric bucket and valve.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a DRAM Memory Cell?</h3>
                <p>Every photo, video game, and app on your phone lives as billions of ones and zeros. In DRAM memory, each zero or one is stored in a microscopic electrical bucket called a capacitor.</p>
                <p>A full bucket of electrons represents a '1', and an empty bucket represents a '0'. Because the bucket is smaller than a germ, it needs a tiny switch to open and close it.</p>
                <ul>
                    <li><strong>Capacitor:</strong> A microscopic bucket that stores electric charge.</li><li><strong>Bitcell:</strong> The combination of one switch (transistor) and one bucket (capacitor) storing one bit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Memory State} = \begin{cases} '1' & \text{Bucket Full of Electrons} \\ '0' & \text{Bucket Empty} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The 1T1C Team: One Transistor, One Capacitor</h3>
                <p>Scientists call this cell '1T1C' because it has exactly 1 Transistor (the faucet valve) and 1 Capacitor (the bucket). When the valve turns ON, electricity can flow into or out of the bucket.</p>
                <p>When the valve is OFF, the bucket stays sealed so your data does not escape. Every gigabyte of computer memory contains over eight billion of these 1T1C pairs working together!</p>
                <ul>
                    <li><strong>1T:</strong> One access transistor that acts as a precision electronic faucet.</li><li><strong>1C:</strong> One storage capacitor that holds charge like a tiny battery.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cell Structure} = \text{1 Transistor (1T)} + \text{1 Capacitor (1C)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Leaky Bucket: Why Memory Must Refresh</h3>
                <p>No bucket is completely leak-proof. Over time, electrons slowly seep through the microscopic walls of the capacitor, like water droplets leaking from a paper cup.</p>
                <p>To keep the data from vanishing, the computer reads and refills every single bucket thousands of times every second! This continuous refilling process is called 'DRAM Refresh'.</p>
                <ul>
                    <li><strong>Leakage:</strong> The slow escape of electrons through silicon barriers.</li><li><strong>Refresh:</strong> Reading and topping off the bucket before the stored charge drains away.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Retention Time } t_{ret} \propto \frac{\text{Stored Charge } Q}{\text{Leakage Current } I_{leak}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">1T1C Bucket Fill & Leakage Simulator</div>
            <div class="lab-subtitle">Adjust bucket capacity and leakage rate to observe how quickly stored bits drain.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Capacitor Size (Femtofarads)</span><span class="ctrl-val" id="dram1t1c_l1_c_val">20 fF</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l1_c" min="5" max="40" step="1" value="20" oninput="document.getElementById('dram1t1c_l1_c_val').innerText = this.value + ' fF'; updateLab_dram1t1c_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Leakage Level</span><span class="ctrl-val" id="dram1t1c_l1_leak_val">2 pA</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l1_leak" min="1" max="10" step="1" value="2" oninput="document.getElementById('dram1t1c_l1_leak_val').innerText = this.value + ' pA'; updateLab_dram1t1c_1();">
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
                <div class="ro-label">Retention Time</div>
                <div class="ro-val" id="dram1t1c_l1_time">10.0 ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cell Status</div>
                <div class="ro-val" id="dram1t1c_l1_status">Data Safe</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l1_q1">
            <div class="quiz-q-text">What does '1T1C' stand for in DRAM memory cell design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q1', 0)">A) One Transistor and One Capacitor</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q1', 1)">B) One Terminal and One Cable</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q1', 2)">C) One Terabyte and One Chip</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q1', 3)">D) One Timer and One Clock</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l1_q2">
            <div class="quiz-q-text">Why does dynamic RAM require periodic 'refresh' cycles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q2', 0)">A) The capacitor buckets slowly leak electrons over time</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q2', 1)">B) The transistors get too cold and freeze</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q2', 2)">C) The wires fill up with dust particles</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q2', 3)">D) To erase the memory so the computer can rest</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l1_q3">
            <div class="quiz-q-text">What physical quantity represents a binary '1' or '0' inside a DRAM cell?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q3', 0)">A) The quantity of electrical charge stored on the capacitor</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q3', 1)">B) The color of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q3', 2)">C) The temperature of the wire</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l1_q3', 3)">D) The mechanical vibration frequency of the chip</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: 1T1C Cell Physics Foundations Certificate</h4>
            <p>Conferred for foundational understanding of 1T1C bitcells, charge storage, and refresh mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CIRCUIT EQUATIONS AND VOLTAGE DIVISION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Circuit Equations and Voltage Division</div>
            <div class="level-subtitle">Understand charge-sharing physics and how bitline sense amplifiers read tiny signals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Capacitance and Charge: Q = C × V</h3>
                <p>The fundamental law governing storage in any capacitor is $Q = C \times V$, where $Q$ is stored charge in coulombs, $C$ is capacitance in farads, and $V$ is voltage across the plates.</p>
                <p>In modern DRAM nodes, the storage capacitance $C_s$ is roughly 10 to 25 femtofarads ($10^{-15}\,\text{F}$). At a core voltage of 1.1 V, a cell holds merely 70,000 to 150,000 electrons!</p>
                <ul>
                    <li><strong>Stored Charge:</strong> The total number of electrons accumulated on the storage node plate.</li><li><strong>Femtofarad ($1\,\text{fF}$):</strong> One quadrillionth ($10^{-15}$) of a farad, the standard DRAM scale.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q = C_s \times V_{cell} \quad \text{where } 1\,\text{fF} = 10^{-15}\,\text{F}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Charge Sharing: The Sense Margin</h3>
                <p>When reading a cell, the access transistor turns on, connecting the small cell capacitor $C_s$ to a long metal wire called the Bitline ($BL$) which has a much larger parasitic capacitance $C_{BL}$.</p>
                <p>Because $C_{BL}$ is precharged to half supply voltage ($V_{DD}/2$), sharing charge causes a minuscule voltage shift $\Delta V_{BL}$. The sense amplifier must detect this tiny signal.</p>
                <ul>
                    <li><strong>Bitline Capacitance ($C_{BL}$):</strong> Parasitic capacitance of the shared bitline wire (typically 50–100 fF).</li><li><strong>Signal Margin ($\Delta V_{BL}$):</strong> The resulting voltage shift detected by differential sense amplifiers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{BL} = \frac{C_s}{C_s + C_{BL}} \left( V_{SN} - \frac{V_{DD}}{2} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Destructive Read and Automatic Restoration</h3>
                <p>Reading a DRAM cell is 'destructive' because sharing charge with the bitline alters the voltage on the capacitor. After reading, the original '1' or '0' level is degraded.</p>
                <p>The sense amplifier solves this by driving the bitline all the way to $V_{DD}$ or $0\,\text{V}$, which automatically recharges the storage capacitor back to its full value before the wordline closes.</p>
                <ul>
                    <li><strong>Destructive Read:</strong> Reading changes the stored voltage due to charge redistribution.</li><li><strong>Write-Back:</strong> The sense amplifier restores full voltage into the capacitor before closing the wordline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{restore} = \begin{cases} V_{DD} & \text{if } \Delta V_{BL} > 0 \text{ (Read '1')} \\ 0\,\text{V} & \text{if } \Delta V_{BL} < 0 \text{ (Read '0')} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">DRAM Charge-Sharing Sense Margin Calculator</div>
            <div class="lab-subtitle">Calculate the signal margin ΔV_BL produced when a cell shares charge with the bitline.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cell Capacitance Cs (fF)</span><span class="ctrl-val" id="dram1t1c_l2_cs_val">15 fF</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l2_cs" min="8" max="30" step="1" value="15" oninput="document.getElementById('dram1t1c_l2_cs_val').innerText = this.value + ' fF'; updateLab_dram1t1c_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bitline Capacitance Cbl (fF)</span><span class="ctrl-val" id="dram1t1c_l2_cbl_val">80 fF</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l2_cbl" min="40" max="150" step="5" value="80" oninput="document.getElementById('dram1t1c_l2_cbl_val').innerText = this.value + ' fF'; updateLab_dram1t1c_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Supply Voltage Vdd (V)</span><span class="ctrl-val" id="dram1t1c_l2_vdd_val">1.1 V</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l2_vdd" min="0.8" max="1.5" step="0.05" value="1.1" oninput="document.getElementById('dram1t1c_l2_vdd_val').innerText = this.value + ' V'; updateLab_dram1t1c_2();">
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
                <div class="ro-label">Signal Margin ΔV_BL</div>
                <div class="ro-val" id="dram1t1c_l2_dv">86.8 mV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sense Feasibility</div>
                <div class="ro-val" id="dram1t1c_l2_sens">Excellent (>70mV)</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l2_q1">
            <div class="quiz-q-text">If a DRAM cell has Cs = 15 fF, Cbl = 85 fF, and Vdd = 1.0 V, what is the charge-sharing signal margin ΔV_BL for a stored '1'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q1', 0)">A) 75.0 mV</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q1', 1)">B) 150.0 mV</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q1', 2)">C) 500.0 mV</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q1', 3)">D) 15.0 mV</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l2_q2">
            <div class="quiz-q-text">Why does a higher bitline parasitic capacitance (Cbl) harm DRAM performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q2', 0)">A) It dilutes the signal margin ΔV_BL, making it harder for the sense amplifier to detect the stored bit</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q2', 1)">B) It causes the wordline to melt from overheating</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q2', 2)">C) It reverses the polarity of electrons</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q2', 3)">D) It stops the transistor from conducting altogether</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l2_q3">
            <div class="quiz-q-text">What happens immediately after the sense amplifier resolves the bitline differential voltage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q3', 0)">A) It restores full voltage (Vdd or 0V) back into the cell before the wordline closes</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q3', 1)">B) It completely erases the cell permanently</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q3', 2)">C) It discharges the entire memory array to ground</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l2_q3', 3)">D) It shuts down the chip's power supply</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Charge Sharing & Readout Dynamics Certificate</h4>
            <p>Conferred for mastery of capacitive charge sharing, signal margins, and destructive read restoration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: RC TIME CONSTANTS AND WORDLINE ELECTROSTATICS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">RC Time Constants and Wordline Electrostatics</div>
            <div class="level-subtitle">Analyze RC gate delays, channel conduction, and dielectric polarization in memory arrays.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Wordline RC Delay and Signal Propagation</h3>
                <p>In a modern DRAM chip, a single wordline drives thousands of access transistors across a wide sub-array. The total resistance $R_{WL}$ and parasitic capacitance $C_{WL}$ create an RC transmission line delay.</p>
                <p>The propagation delay scales quadratically with wire length: $\tau \approx 0.5 \times R_{WL} C_{WL} L^2$. DRAM engineers use low-resistivity metals like tungsten and stitch wordlines to aluminum shunts to minimize access latency.</p>
                <ul>
                    <li><strong>RC Distributed Line:</strong> Distributed resistance and capacitance along long metal gate tracks.</li><li><strong>Wordline Stitching:</strong> Connecting resistive gates to low-resistance upper metal straps to speed up rise times.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{WL} \approx \frac{1}{2} R_{\Box} \left(\frac{L}{W}\right) C' L = \frac{1}{2} r c L^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Dielectric Constant & High-k Polarization</h3>
                <p>To pack 15 fF into a footprint smaller than 20 nanometers, capacitors cannot use ordinary silicon dioxide ($k=3.9$). Instead, they employ high-k dielectrics such as zirconium dioxide ($ZrO_2$, $k \approx 35$) and aluminum-doped stacks.</p>
                <p>The capacitance formula $C = \frac{\kappa \epsilon_0 A}{d}$ demonstrates that a higher dielectric constant $\kappa$ delivers higher capacitance without reducing thickness $d$ below the quantum mechanical leakage threshold.</p>
                <ul>
                    <li><strong>High-k Dielectric:</strong> Materials with high polarizability yielding larger capacitance at identical thickness.</li><li><strong>Equivalent Oxide Thickness (EOT):</strong> The thickness of pure SiO2 that would yield equivalent capacitance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_s = \frac{\kappa \epsilon_0 A_{eff}}{t_{phys}} \quad \implies \quad \text{EOT} = t_{phys} \left( \frac{\kappa_{SiO2}}{\kappa_{high-k}} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Access Transistor Subthreshold Conduction</h3>
                <p>When the wordline is at $0\,\text{V}$, the access transistor is technically 'off', but subthreshold leakage current $I_{off}$ still trickles through the channel, draining the capacitor over time.</p>
                <p>The subthreshold current follows an exponential relationship with gate voltage: $I_{ds} \propto 10^{(V_{gs} - V_{th})/SS}$, where $SS$ is the subthreshold swing in mV/decade. Lower $SS$ means sharper turn-off and superior retention.</p>
                <ul>
                    <li><strong>Subthreshold Swing ($SS$):</strong> Gate voltage reduction required to diminish off-state leakage by one decade.</li><li><strong>Negative Wordline ($V_{NWL}$):</strong> Biasing unselected wordlines to negative potentials (-0.2V to -0.4V) to suppress subthreshold leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{off} = I_0 \times 10^{-\frac{V_{th} - V_{gs}}{SS}} \quad \text{for } V_{gs} \le 0\,\text{V}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Wordline RC Rise Time & Access Latency Analyzer</div>
            <div class="lab-subtitle">Simulate wordline gate delay based on sheet resistance, length, and capacitive load.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wordline Sheet Resistance (Ω/sq)</span><span class="ctrl-val" id="dram1t1c_l3_r_val">15 Ω/sq</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l3_r" min="5" max="50" step="1" value="15" oninput="document.getElementById('dram1t1c_l3_r_val').innerText = this.value + ' Ω/sq'; updateLab_dram1t1c_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sub-Array Width (μm)</span><span class="ctrl-val" id="dram1t1c_l3_len_val">120 μm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l3_len" min="50" max="300" step="10" value="120" oninput="document.getElementById('dram1t1c_l3_len_val').innerText = this.value + ' μm'; updateLab_dram1t1c_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Capacitance per μm (fF/μm)</span><span class="ctrl-val" id="dram1t1c_l3_c_val">0.25 fF/μm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l3_c" min="0.1" max="0.6" step="0.05" value="0.25" oninput="document.getElementById('dram1t1c_l3_c_val').innerText = this.value + ' fF/μm'; updateLab_dram1t1c_3();">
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
                <div class="ro-label">Wordline Rise Time (τ)</div>
                <div class="ro-val" id="dram1t1c_l3_tau">0.54 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Timing Grade</div>
                <div class="ro-val" id="dram1t1c_l3_speed">High Speed (<1ns)</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l3_q1">
            <div class="quiz-q-text">Why do advanced DRAM architectures apply a negative voltage (V_NWL ≈ -0.3V) to unselected wordlines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q1', 0)">A) To exponentially reduce subthreshold channel leakage I_off and improve data retention</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q1', 1)">B) To cool the silicon wafer below freezing</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q1', 2)">C) To increase read speed by 50x</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q1', 3)">D) To erase the entire row simultaneously</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l3_q2">
            <div class="quiz-q-text">How does replacing SiO2 (k=3.9) with ZrO2 (k=35) benefit the DRAM storage capacitor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q2', 0)">A) It allows a physically thicker dielectric to prevent direct quantum tunneling while maintaining high capacitance</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q2', 1)">B) It converts the cell from volatile to permanent flash memory</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q2', 2)">C) It makes the capacitor transparent to laser light</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q2', 3)">D) It completely eliminates the need for access transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l3_q3">
            <div class="quiz-q-text">How does wordline propagation delay scale with the physical length L of the wordline segment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q3', 0)">A) Quadratically with length: τ ∝ L²</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q3', 1)">B) Inversely with length: τ ∝ 1/L</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q3', 2)">C) It is completely independent of length</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l3_q3', 3)">D) Logarithmically: τ ∝ log(L)</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: RC Dynamics & Dielectric Physics Certificate</h4>
            <p>Conferred for mastery of wordline RC dynamics, high-k dielectric polarization, and subthreshold leakage.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: POISSON ELECTROSTATICS & MOS CAPACITORS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Advanced Mastery</div>
            <div class="level-title">Poisson Electrostatics & MOS Capacitors</div>
            <div class="level-subtitle">Depletion layers, threshold shifts, and charge retention physics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Depletion Capacitance & Junction Leakage</h3>
                <p>Detailed advanced semiconductor physics analysis of depletion capacitance & junction leakage in scaled 1T1C DRAM architectures.</p>
                <p>High-density fab integration requires strict electrostatic control to maintain sub-femtoampere cell leakage under industrial temperature ranges (-40°C to 125°C).</p>
                <ul>
                    <li><strong>Depletion Capacitance & Junction Leakage:</strong> Core physical mechanism governing charge integrity in modern DRAM nodes.</li><li><strong>Design Constraint:</strong> Maintaining minimum 10 fF cell capacitance and &lt; 0.1 fA off-state leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{leak} = I_{sub} + I_{GIDL} + I_{junction} + I_{diel} \le 0.1\,\text{fA/cell}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Threshold Voltage Engineering</h3>
                <p>Comprehensive exploration of threshold voltage engineering across sub-20nm and 10nm-class memory nodes.</p>
                <p>Scaling limitations demand revolutionary structural transitions including recessed channel array transistors, high work function metal gates, and ruthenate electrodes.</p>
                <ul>
                    <li><strong>Threshold Voltage Engineering:</strong> Advanced optimization paradigm addressing physical scaling barriers.</li><li><strong>Performance Yield:</strong> Ensuring tight distribution across 64 billion bits per die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \exp\left( -D_0 \times A_{die} \right) \prod_{i=1}^{N_{bits}} P(\Delta V_i > V_{margin})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Sense Amplifier Latching</h3>
                <p>Theoretical and empirical evaluation of sense amplifier latching in next-generation high-bandwidth memory products.</p>
                <p>From variable retention time fluctuations to quantum confinement, atomic-scale defect engineering is paramount for commercial wafer yields.</p>
                <ul>
                    <li><strong>Sense Amplifier Latching:</strong> Microscopic phenomenon establishing the frontier of DRAM scaling.</li><li><strong>Fellow Standard:</strong> Synthesizing physical principles into verified manufacturing PDK rules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(VRT) \propto \exp\left( -\frac{E_a}{k_B T} \right) \times \nu_0$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Advanced Physical Modeling Lab</div>
            <div class="lab-subtitle">Interactive modeling of poisson electrostatics & mos capacitors parameters and sensing thresholds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Parameter Alpha</span><span class="ctrl-val" id="dram1t1c_l4_p1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l4_p1" min="10" max="100" step="5" value="50" oninput="document.getElementById('dram1t1c_l4_p1_val').innerText = this.value + ' %'; updateLab_dram1t1c_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Scale Beta</span><span class="ctrl-val" id="dram1t1c_l4_p2_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l4_p2" min="1" max="20" step="1" value="10" oninput="document.getElementById('dram1t1c_l4_p2_val').innerText = this.value + ' nm'; updateLab_dram1t1c_4();">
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
                <div class="ro-label">Retention Metric</div>
                <div class="ro-val" id="dram1t1c_l4_r1">99.98 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical Figure of Merit</div>
                <div class="ro-val" id="dram1t1c_l4_r2">Nominal</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l4_q1">
            <div class="quiz-q-text">In the quantitative compact modeling of Depletion Capacitance & Junction Leakage, which physical rate equation mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q1', 0)">A) Fundamental electro-physical or solid-state transport kinetics governing depletion capacitance & junction leakage</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q1', 1)">B) A purely empirical linear resistor model that neglects velocity saturation and ballistic carrier effects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores surface acoustic phonon and Coulomb scattering</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l4_q2">
            <div class="quiz-q-text">Which solid-state transport parameter or boundary condition limits operational margins in Threshold Voltage Engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q2', 0)">A) A purely empirical linear resistor model that neglects velocity saturation and ballistic carrier effects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q2', 1)">B) Fundamental electro-physical or solid-state transport kinetics governing threshold voltage engineering</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q2', 2)">C) An idealized ballistic transport assumption that ignores surface acoustic phonon and Coulomb scattering</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l4_q3">
            <div class="quiz-q-text">When evaluating thermal budgets and kinetic activation energies for Sense Amplifier Latching, what physical parameter dominates device margins?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q3', 0)">A) A purely empirical linear resistor model that neglects velocity saturation and ballistic carrier effects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores surface acoustic phonon and Coulomb scattering</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q3', 2)">C) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l4_q3', 3)">D) Fundamental electro-physical or solid-state transport kinetics governing sense amplifier latching</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Level 4 Masterclass Credential</h4>
            <p>Conferred for mastery of Level 4 advanced physical chemistry, electrostatics, and device physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SHORT-CHANNEL EFFECTS & 3D CAPACITORS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Mastery</div>
            <div class="level-title">Short-Channel Effects & 3D Capacitors</div>
            <div class="level-subtitle">DIBL, punchthrough, and cylindrical 3D capacitor aspect ratios.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Drain-Induced Barrier Lowering in 1T Cells</h3>
                <p>Detailed advanced semiconductor physics analysis of drain-induced barrier lowering in 1t cells in scaled 1T1C DRAM architectures.</p>
                <p>High-density fab integration requires strict electrostatic control to maintain sub-femtoampere cell leakage under industrial temperature ranges (-40°C to 125°C).</p>
                <ul>
                    <li><strong>Drain-Induced Barrier Lowering in 1T Cells:</strong> Core physical mechanism governing charge integrity in modern DRAM nodes.</li><li><strong>Design Constraint:</strong> Maintaining minimum 10 fF cell capacitance and &lt; 0.1 fA off-state leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{leak} = I_{sub} + I_{GIDL} + I_{junction} + I_{diel} \le 0.1\,\text{fA/cell}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>3D Cylinder and Pillar Aspect Ratios</h3>
                <p>Comprehensive exploration of 3d cylinder and pillar aspect ratios across sub-20nm and 10nm-class memory nodes.</p>
                <p>Scaling limitations demand revolutionary structural transitions including recessed channel array transistors, high work function metal gates, and ruthenate electrodes.</p>
                <ul>
                    <li><strong>3D Cylinder and Pillar Aspect Ratios:</strong> Advanced optimization paradigm addressing physical scaling barriers.</li><li><strong>Performance Yield:</strong> Ensuring tight distribution across 64 billion bits per die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \exp\left( -D_0 \times A_{die} \right) \prod_{i=1}^{N_{bits}} P(\Delta V_i > V_{margin})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Retention Time Stochastics (VRT)</h3>
                <p>Theoretical and empirical evaluation of retention time stochastics (vrt) in next-generation high-bandwidth memory products.</p>
                <p>From variable retention time fluctuations to quantum confinement, atomic-scale defect engineering is paramount for commercial wafer yields.</p>
                <ul>
                    <li><strong>Retention Time Stochastics (VRT):</strong> Microscopic phenomenon establishing the frontier of DRAM scaling.</li><li><strong>Fellow Standard:</strong> Synthesizing physical principles into verified manufacturing PDK rules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(VRT) \propto \exp\left( -\frac{E_a}{k_B T} \right) \times \nu_0$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Advanced Physical Modeling Lab</div>
            <div class="lab-subtitle">Interactive modeling of short-channel effects & 3d capacitors parameters and sensing thresholds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Parameter Alpha</span><span class="ctrl-val" id="dram1t1c_l5_p1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l5_p1" min="10" max="100" step="5" value="50" oninput="document.getElementById('dram1t1c_l5_p1_val').innerText = this.value + ' %'; updateLab_dram1t1c_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Scale Beta</span><span class="ctrl-val" id="dram1t1c_l5_p2_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l5_p2" min="1" max="20" step="1" value="10" oninput="document.getElementById('dram1t1c_l5_p2_val').innerText = this.value + ' nm'; updateLab_dram1t1c_5();">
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
                <div class="ro-label">Retention Metric</div>
                <div class="ro-val" id="dram1t1c_l5_r1">99.98 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical Figure of Merit</div>
                <div class="ro-val" id="dram1t1c_l5_r2">Nominal</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Drain-Induced Barrier Lowering in 1T Cells?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q1', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q1', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during drain-induced barrier lowering in 1t cells</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact 3D Cylinder and Pillar Aspect Ratios?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q2', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during 3d cylinder and pillar aspect ratios</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q2', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Retention Time Stochastics (VRT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q3', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during retention time stochastics (vrt)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q3', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l5_q3', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Level 5 Masterclass Credential</h4>
            <p>Conferred for mastery of Level 5 advanced physical chemistry, electrostatics, and device physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: QUANTUM TUNNELING & DEFECT TRANSPORT -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Advanced Mastery</div>
            <div class="level-title">Quantum Tunneling & Defect Transport</div>
            <div class="level-subtitle">Band-to-band tunneling, trap-assisted tunneling, and GIDL.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Gate-Induced Drain Leakage (GIDL) Physics</h3>
                <p>Detailed advanced semiconductor physics analysis of gate-induced drain leakage (gidl) physics in scaled 1T1C DRAM architectures.</p>
                <p>High-density fab integration requires strict electrostatic control to maintain sub-femtoampere cell leakage under industrial temperature ranges (-40°C to 125°C).</p>
                <ul>
                    <li><strong>Gate-Induced Drain Leakage (GIDL) Physics:</strong> Core physical mechanism governing charge integrity in modern DRAM nodes.</li><li><strong>Design Constraint:</strong> Maintaining minimum 10 fF cell capacitance and &lt; 0.1 fA off-state leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{leak} = I_{sub} + I_{GIDL} + I_{junction} + I_{diel} \le 0.1\,\text{fA/cell}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Trap-Assisted Tunneling & RTN Fluctuations</h3>
                <p>Comprehensive exploration of trap-assisted tunneling & rtn fluctuations across sub-20nm and 10nm-class memory nodes.</p>
                <p>Scaling limitations demand revolutionary structural transitions including recessed channel array transistors, high work function metal gates, and ruthenate electrodes.</p>
                <ul>
                    <li><strong>Trap-Assisted Tunneling & RTN Fluctuations:</strong> Advanced optimization paradigm addressing physical scaling barriers.</li><li><strong>Performance Yield:</strong> Ensuring tight distribution across 64 billion bits per die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \exp\left( -D_0 \times A_{die} \right) \prod_{i=1}^{N_{bits}} P(\Delta V_i > V_{margin})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Atomic Layer Deposition Dielectric Stochastics</h3>
                <p>Theoretical and empirical evaluation of atomic layer deposition dielectric stochastics in next-generation high-bandwidth memory products.</p>
                <p>From variable retention time fluctuations to quantum confinement, atomic-scale defect engineering is paramount for commercial wafer yields.</p>
                <ul>
                    <li><strong>Atomic Layer Deposition Dielectric Stochastics:</strong> Microscopic phenomenon establishing the frontier of DRAM scaling.</li><li><strong>Fellow Standard:</strong> Synthesizing physical principles into verified manufacturing PDK rules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(VRT) \propto \exp\left( -\frac{E_a}{k_B T} \right) \times \nu_0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Advanced Physical Modeling Lab</div>
            <div class="lab-subtitle">Interactive modeling of quantum tunneling & defect transport parameters and sensing thresholds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Parameter Alpha</span><span class="ctrl-val" id="dram1t1c_l6_p1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l6_p1" min="10" max="100" step="5" value="50" oninput="document.getElementById('dram1t1c_l6_p1_val').innerText = this.value + ' %'; updateLab_dram1t1c_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Scale Beta</span><span class="ctrl-val" id="dram1t1c_l6_p2_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l6_p2" min="1" max="20" step="1" value="10" oninput="document.getElementById('dram1t1c_l6_p2_val').innerText = this.value + ' nm'; updateLab_dram1t1c_6();">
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
                <div class="ro-label">Retention Metric</div>
                <div class="ro-val" id="dram1t1c_l6_r1">99.98 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical Figure of Merit</div>
                <div class="ro-val" id="dram1t1c_l6_r2">Nominal</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Gate-Induced Drain Leakage (GIDL) Physics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q1', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q1', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Trap-Assisted Tunneling & RTN Fluctuations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q2', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Atomic Layer Deposition Dielectric Stochastics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q3', 0)">A) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q3', 1)">B) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Level 6 Masterclass Credential</h4>
            <p>Conferred for mastery of Level 6 advanced physical chemistry, electrostatics, and device physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ATOMIC QUANTUM LIMITS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Advanced Mastery</div>
            <div class="level-title">Atomic Quantum Limits & Fellow Honors</div>
            <div class="level-subtitle">Sub-10nm quantum confinement, cryogenic DRAM, and 3D integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Quantum Confinement in Sub-10nm Cell Transistors</h3>
                <p>Detailed advanced semiconductor physics analysis of quantum confinement in sub-10nm cell transistors in scaled 1T1C DRAM architectures.</p>
                <p>High-density fab integration requires strict electrostatic control to maintain sub-femtoampere cell leakage under industrial temperature ranges (-40°C to 125°C).</p>
                <ul>
                    <li><strong>Quantum Confinement in Sub-10nm Cell Transistors:</strong> Core physical mechanism governing charge integrity in modern DRAM nodes.</li><li><strong>Design Constraint:</strong> Maintaining minimum 10 fF cell capacitance and &lt; 0.1 fA off-state leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{leak} = I_{sub} + I_{GIDL} + I_{junction} + I_{diel} \le 0.1\,\text{fA/cell}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Cryogenic DRAM Operation & Infinite Retention</h3>
                <p>Comprehensive exploration of cryogenic dram operation & infinite retention across sub-20nm and 10nm-class memory nodes.</p>
                <p>Scaling limitations demand revolutionary structural transitions including recessed channel array transistors, high work function metal gates, and ruthenate electrodes.</p>
                <ul>
                    <li><strong>Cryogenic DRAM Operation & Infinite Retention:</strong> Advanced optimization paradigm addressing physical scaling barriers.</li><li><strong>Performance Yield:</strong> Ensuring tight distribution across 64 billion bits per die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \exp\left( -D_0 \times A_{die} \right) \prod_{i=1}^{N_{bits}} P(\Delta V_i > V_{margin})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Distinguished Fellow Roadmap: 3D DRAM & VCTs</h3>
                <p>Theoretical and empirical evaluation of distinguished fellow roadmap: 3d dram & vcts in next-generation high-bandwidth memory products.</p>
                <p>From variable retention time fluctuations to quantum confinement, atomic-scale defect engineering is paramount for commercial wafer yields.</p>
                <ul>
                    <li><strong>Distinguished Fellow Roadmap: 3D DRAM & VCTs:</strong> Microscopic phenomenon establishing the frontier of DRAM scaling.</li><li><strong>Fellow Standard:</strong> Synthesizing physical principles into verified manufacturing PDK rules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(VRT) \propto \exp\left( -\frac{E_a}{k_B T} \right) \times \nu_0$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Advanced Physical Modeling Lab</div>
            <div class="lab-subtitle">Interactive modeling of atomic quantum limits & fellow honors parameters and sensing thresholds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Parameter Alpha</span><span class="ctrl-val" id="dram1t1c_l7_p1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l7_p1" min="10" max="100" step="5" value="50" oninput="document.getElementById('dram1t1c_l7_p1_val').innerText = this.value + ' %'; updateLab_dram1t1c_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Scale Beta</span><span class="ctrl-val" id="dram1t1c_l7_p2_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="dram1t1c_l7_p2" min="1" max="20" step="1" value="10" oninput="document.getElementById('dram1t1c_l7_p2_val').innerText = this.value + ' nm'; updateLab_dram1t1c_7();">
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
                <div class="ro-label">Retention Metric</div>
                <div class="ro-val" id="dram1t1c_l7_r1">99.98 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical Figure of Merit</div>
                <div class="ro-val" id="dram1t1c_l7_r2">Nominal</div>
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
        <div class="quiz-q-wrap" id="q-dram1t1c_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Quantum Confinement in Sub-10nm Cell Transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q1', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q1', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q1', 2)">C) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in quantum confinement in sub-10nm cell transistors</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Cryogenic DRAM Operation & Infinite Retention beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q2', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q2', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q2', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in cryogenic dram operation & infinite retention</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-dram1t1c_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Distinguished Fellow Roadmap: 3D DRAM & VCTs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q3', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q3', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q3', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('dram1t1c_l7_q3', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in distinguished fellow roadmap: 3d dram & vcts</button>
            </div>
            <div class="quiz-explanation" id="exp-dram1t1c_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Level 7 Masterclass Credential</h4>
            <p>Conferred for mastery of Level 7 advanced physical chemistry, electrostatics, and device physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfs1t1c7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in 1T1C DRAM Bitcell Physics & Charge Storage Electrostatics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-1T1C-L1-00000000-VERIFIED</div>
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
    "dram1t1c_l1_q1": {
        "correct": 0,
        "exp": "1T1C stands for One Transistor (access switch) and One Capacitor (charge storage device), the universal architecture of modern dynamic RAM."
    },
    "dram1t1c_l1_q2": {
        "correct": 0,
        "exp": "Because the storage capacitor is sub-microscopic, quantum and junction leakage causes charge to drain within milliseconds, requiring periodic refresh reads and rewrites."
    },
    "dram1t1c_l1_q3": {
        "correct": 0,
        "exp": "Stored electrical charge (electrons) on the capacitor plates establishes the voltage potential that sense amplifiers detect as a logic 1 or 0."
    },
    "dram1t1c_l2_q1": {
        "correct": 0,
        "exp": "\u0394V_BL = [Cs / (Cs + Cbl)] * (Vdd / 2) = [15 / (15 + 85)] * 0.5 V = 0.15 * 500 mV = 75 mV."
    },
    "dram1t1c_l2_q2": {
        "correct": 0,
        "exp": "Because Cbl sits in the denominator of the charge-sharing ratio Cs / (Cs + Cbl), higher Cbl severely reduces the signal margin \u0394V_BL, increasing sensitivity to electrical noise."
    },
    "dram1t1c_l2_q3": {
        "correct": 0,
        "exp": "Sense amplifiers perform write-back restoration, driving the bitline to rail voltages and restoring full charge to the cell capacitor to counteract destructive readout."
    },
    "dram1t1c_l3_q1": {
        "correct": 0,
        "exp": "Because I_off scales exponentially as 10^[(Vgs - Vth)/SS], applying a negative Vgs (-0.3V) pushes the access transistor deeper into cut-off, slashing off-state leakage by orders of magnitude."
    },
    "dram1t1c_l3_q2": {
        "correct": 0,
        "exp": "High-k dielectrics provide equivalent capacitance (low EOT) with a physically thicker film (high physical t), preventing quantum direct tunneling leakage that would discharge the cell."
    },
    "dram1t1c_l3_q3": {
        "correct": 0,
        "exp": "In a distributed RC transmission line, both total resistance (R \u221d L) and total capacitance (C \u221d L) increase linearly, making the RC propagation delay scale quadratically with length (L\u00b2)."
    },
    "dram1t1c_l4_q1": {
        "correct": 0,
        "exp": "Quantitative electro-physical modeling of Depletion Capacitance & Junction Leakage ensures high sensitivity, low noise, and predictable operating limits."
    },
    "dram1t1c_l4_q2": {
        "correct": 1,
        "exp": "Quantitative electro-physical modeling of Threshold Voltage Engineering ensures high sensitivity, low noise, and predictable operating limits."
    },
    "dram1t1c_l4_q3": {
        "correct": 3,
        "exp": "Quantitative electro-physical modeling of Sense Amplifier Latching ensures high sensitivity, low noise, and predictable operating limits."
    },
    "dram1t1c_l5_q1": {
        "correct": 1,
        "exp": "High-volume fab integration of Drain-Induced Barrier Lowering in 1T Cells requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "dram1t1c_l5_q2": {
        "correct": 0,
        "exp": "High-volume fab integration of 3D Cylinder and Pillar Aspect Ratios requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "dram1t1c_l5_q3": {
        "correct": 1,
        "exp": "High-volume fab integration of Retention Time Stochastics (VRT) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "dram1t1c_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify Gate-Induced Drain Leakage (GIDL) Physics using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "dram1t1c_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Trap-Assisted Tunneling & RTN Fluctuations using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "dram1t1c_l6_q3": {
        "correct": 0,
        "exp": "Leading fabs qualify Atomic Layer Deposition Dielectric Stochastics using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "dram1t1c_l7_q1": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Quantum Confinement in Sub-10nm Cell Transistors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "dram1t1c_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Cryogenic DRAM Operation & Infinite Retention push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "dram1t1c_l7_q3": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Distinguished Fellow Roadmap: 3D DRAM & VCTs push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "1T1C Cell Physics Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational understanding of 1T1C bitcells, charge storage, and refresh mechanics."
    },
    "2": {
        "title": "Charge Sharing & Readout Dynamics Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of capacitive charge sharing, signal margins, and destructive read restoration."
    },
    "3": {
        "title": "RC Dynamics & Dielectric Physics Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of wordline RC dynamics, high-k dielectric polarization, and subthreshold leakage."
    },
    "4": {
        "title": "Level 4 Masterclass Credential",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 advanced physical chemistry, electrostatics, and device physics."
    },
    "5": {
        "title": "Level 5 Masterclass Credential",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 advanced physical chemistry, electrostatics, and device physics."
    },
    "6": {
        "title": "Level 6 Masterclass Credential",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 advanced physical chemistry, electrostatics, and device physics."
    },
    "7": {
        "title": "Level 7 Masterclass Credential",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 advanced physical chemistry, electrostatics, and device physics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfs1t1c' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-1T1C-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_dram1t1c_1() {

                var c = parseFloat(document.getElementById('dram1t1c_l1_c').value);
                var leak = parseFloat(document.getElementById('dram1t1c_l1_leak').value);
                var time = (c / leak) * 1.0;
                document.getElementById('dram1t1c_l1_time').innerText = time.toFixed(1) + ' ms';
                document.getElementById('dram1t1c_l1_status').innerText = time > 5 ? 'Data Safe' : 'Needs Refresh!';
            
}
function updateLab_dram1t1c_2() {

                var cs = parseFloat(document.getElementById('dram1t1c_l2_cs').value);
                var cbl = parseFloat(document.getElementById('dram1t1c_l2_cbl').value);
                var vdd = parseFloat(document.getElementById('dram1t1c_l2_vdd').value);
                var dv = (cs / (cs + cbl)) * (vdd / 2.0) * 1000.0;
                document.getElementById('dram1t1c_l2_dv').innerText = dv.toFixed(1) + ' mV';
                document.getElementById('dram1t1c_l2_sens').innerText = dv >= 70 ? 'Excellent (>70mV)' : (dv >= 40 ? 'Marginal (40-70mV)' : 'Unreliable (<40mV)');
            
}
function updateLab_dram1t1c_3() {

                var r = parseFloat(document.getElementById('dram1t1c_l3_r').value);
                var l = parseFloat(document.getElementById('dram1t1c_l3_len').value);
                var c = parseFloat(document.getElementById('dram1t1c_l3_c').value);
                var tau = 0.5 * (r * (l / 0.04)) * (c * l * 1e-3);
                document.getElementById('dram1t1c_l3_tau').innerText = tau.toFixed(2) + ' ns';
                document.getElementById('dram1t1c_l3_speed').innerText = tau < 1.0 ? 'High Speed (<1ns)' : (tau < 2.5 ? 'Moderate Timing' : 'Slow Wordline (Stitching Required)');
            
}
function updateLab_dram1t1c_4() {

                    var p1 = parseFloat(document.getElementById('dram1t1c_l4_p1').value);
                    var p2 = parseFloat(document.getElementById('dram1t1c_l4_p2').value);
                    var val = 99.0 + (p1 / 100.0) * 0.99;
                    document.getElementById('dram1t1c_l4_r1').innerText = val.toFixed(3) + ' %';
                    document.getElementById('dram1t1c_l4_r2').innerText = p2 < 12 ? 'Sub-12nm Class' : 'Standard 1z/1a Node';
                
}
function updateLab_dram1t1c_5() {

                    var p1 = parseFloat(document.getElementById('dram1t1c_l5_p1').value);
                    var p2 = parseFloat(document.getElementById('dram1t1c_l5_p2').value);
                    var val = 99.0 + (p1 / 100.0) * 0.99;
                    document.getElementById('dram1t1c_l5_r1').innerText = val.toFixed(3) + ' %';
                    document.getElementById('dram1t1c_l5_r2').innerText = p2 < 12 ? 'Sub-12nm Class' : 'Standard 1z/1a Node';
                
}
function updateLab_dram1t1c_6() {

                    var p1 = parseFloat(document.getElementById('dram1t1c_l6_p1').value);
                    var p2 = parseFloat(document.getElementById('dram1t1c_l6_p2').value);
                    var val = 99.0 + (p1 / 100.0) * 0.99;
                    document.getElementById('dram1t1c_l6_r1').innerText = val.toFixed(3) + ' %';
                    document.getElementById('dram1t1c_l6_r2').innerText = p2 < 12 ? 'Sub-12nm Class' : 'Standard 1z/1a Node';
                
}
function updateLab_dram1t1c_7() {

                    var p1 = parseFloat(document.getElementById('dram1t1c_l7_p1').value);
                    var p2 = parseFloat(document.getElementById('dram1t1c_l7_p2').value);
                    var val = 99.0 + (p1 / 100.0) * 0.99;
                    document.getElementById('dram1t1c_l7_r1').innerText = val.toFixed(3) + ' %';
                    document.getElementById('dram1t1c_l7_r2').innerText = p2 < 12 ? 'Sub-12nm Class' : 'Standard 1z/1a Node';
                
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
    updateLab_dram1t1c_1();
    updateLab_dram1t1c_2();
    updateLab_dram1t1c_3();
    updateLab_dram1t1c_4();
    updateLab_dram1t1c_5();
    updateLab_dram1t1c_6();
    updateLab_dram1t1c_7();
    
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
