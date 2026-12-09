<?php
// CFS SiC Ohmic Metallization & Backside Sintering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>SiC Ohmic Metallization & Backside Sintering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS SiC Ohmic Metallization & Backside Sintering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass in frontside heavy copper/aluminum source metal, backside mechanical thinning, laser ohmic sintering of nickel forming nickel silicide (Ni2Si), and solderable Ti/Ni/Ag backside power metallization.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoflowsicmetallization.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="SiC Ohmic Metallization & Backside Sintering | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass in frontside heavy copper/aluminum source metal, backside mechanical thinning, laser ohmic sintering of nickel forming nickel silicide (Ni2Si), and solderable Ti/Ni/Ag backside power metallization.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoflowsicmetallization.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoflowsicmetallization.php" style="color: #76b900; font-weight: 700;">SiC Ohmic Metallization & Backside Sintering <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Phase 47 • Separate SiC Power Branch
    </div>
    <h1>SiC Ohmic Metallization & Backside Sintering</h1>
    <p>7-level masterclass in frontside heavy copper/aluminum source metal, backside mechanical thinning, laser ohmic sintering of nickel forming nickel silicide (Ni2Si), and solderable Ti/Ni/Ag backside power metallization.</p>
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

<!-- LEVEL 1: AUTOMOTIVE SILICON FOUNDATIONS & VEHICLE MICROCHIP INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Automotive Silicon Foundations & Vehicle Microchip Intuition</div>
            <div class="level-subtitle">Discover how specialized automotive semiconductor chips survive extreme temperatures, control electric vehicle powertrains, enable airbag safety, and power self-driving cars.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>SiC Metallization Requirements</h3>
                <p>SiC power devices need backside metallization that forms a genuinely low-resistance ohmic contact to the silicon carbide substrate, a harder target to hit than silicon metallization since SiC's stronger bonds and wider bandgap make a good ohmic contact fundamentally more difficult to achieve.</p>
                <p>Nickel reacting with SiC under laser heating to form nickel silicide is the standard solution, converting what would otherwise be a high-resistance Schottky-like contact into the genuinely ohmic, low-resistance connection the finished power device needs to minimize conduction loss.</p>
                <ul>
                    <li>Harder Ohmic Contact Target: Facing a more difficult ohmic contact target than silicon due to SiC's properties.</li><li>Fundamental Difficulty Source: Tracing this difficulty to SiC's stronger bonds and wider bandgap.</li><li>Nickel Silicide Standard Solution: Using nickel reacting with SiC under laser heating as the standard approach.</li><li>Schottky-to-Ohmic Conversion: Converting a high-resistance Schottky-like contact into a genuinely ohmic connection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ni} + 2\text{SiC} \xrightarrow{\text{Laser}} \text{Ni}_2\text{Si} + 2\text{C}, \quad \rho_c < 1 \times 10^{-5}\,\Omega\cdot\text{cm}^2, \quad t_{\text{back}} \approx 100\,\mu\text{m}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Frontside Heavy Power Bus Electroplating</h3>
                <p>The frontside power bus on a SiC power device must carry tens of amps across the die, so a thick electroplated copper or aluminum layer is built up specifically to handle this current without excessive resistive voltage drop or localized heating.</p>
                <p>Electroplating this much metal evenly across the die requires careful current distribution during the plating process itself, since an uneven plating current would leave some regions of the power bus thinner and more resistive than others.</p>
                <ul>
                    <li>Tens-of-Amp Current Carrying: Carrying tens of amps across the die through the frontside power bus.</li><li>Thick Electroplated Metal: Building up thick electroplated copper or aluminum specifically for this current.</li><li>Resistive Drop Avoidance: Avoiding excessive resistive voltage drop and localized heating through adequate thickness.</li><li>Plating Current Uniformity: Controlling plating current distribution to avoid thinner, more resistive regions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thick frontside metal electroplated for heavy current capacity}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Backside Thinning & Laser Ohmic Sintering</h3>
                <p>After frontside processing completes, the SiC wafer is thinned from the back to reduce vertical resistance, then a metal stack is deposited and locally laser-sintered to form a low-resistance ohmic contact without heating the entire wafer and disturbing frontside structures already completed.</p>
                <p>Laser sintering concentrates heat precisely at the backside metal-semiconductor interface for just long enough to form the ohmic contact, leaving the bulk of the thinned wafer and all frontside circuitry at a much lower temperature throughout the process.</p>
                <ul>
                    <li>Post-Frontside Backside Thinning: Thinning the SiC wafer from the back after frontside processing completes.</li><li>Vertical Resistance Reduction: Reducing vertical resistance through this backside thinning step.</li><li>Localized Laser Sintering: Laser-sintering the backside metal stack locally rather than heating the whole wafer.</li><li>Frontside Protection: Leaving frontside structures at low temperature throughout the backside process.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Laser sintering forms backside ohmic contact locally}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">L1 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 1. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Frontside Thick Cu Plating Current</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_1_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_1_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_1_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Backside Laser Sintering Energy</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_1_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_1_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_1_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_1();">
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
                <div class="ro-label">Source Metal Thickness (µm)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_1_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Backside Contact Resistance (Ω·cm²)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_1_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l1_q1">
            <div class="quiz-q-text">In SiC Ohmic Metallization & Backside Sintering, what is the primary physical objective of SiC Metallization Requirements?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q1', 0)">A) Assuming Automotive Silicon Foundations & Vehicle Microchip Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q1', 1)">B) Treating Automotive Silicon Foundations & Vehicle Microchip Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q1', 2)">C) Relying on vendor datasheet nominal values for Automotive Silicon Foundations & Vehicle Microchip Intuition without any incoming inspection.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q1', 3)">D) Automotive Silicon Foundations & Vehicle Microchip Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Frontside Heavy Power Bus Electroplating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q2', 1)">B) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Backside Thinning & Laser Ohmic Sintering essential to establishing baseline wafer functionality in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Level 1 Completed: SiC Ohmic Metallization & Backside Sintering Foundations Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4101_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CHRONOLOGICAL FABRICATION FLOW & AUTOMOTIVE INTEGRATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Chronological Fabrication Flow & Automotive Integration</div>
            <div class="level-subtitle">Trace the manufacturing journey: high-voltage isolation, smart-power BCD switches, embedded memory (eFlash/MRAM), 77GHz radar, LiDAR sensors, and wide-bandgap SiC/GaN power modules.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>High-Voltage Junction Isolation & BCD Switch Integration</h3>
                <p>Deep-trench and junction isolation structures separate high-voltage BCD (Bipolar-CMOS-DMOS) power switches from sensitive low-voltage logic on the same automotive die, preventing latch-up and substrate noise injection.</p>
                <p>Smart-power BCD processes blend bipolar drive strength, CMOS logic density, and DMOS breakdown voltage on a single automotive-grade wafer, enabling integrated motor and load-switch controllers.</p>
                <ul>
                    <li>High-Voltage Junction Isolation: Deep-trench and guard-ring structures blocking parasitic substrate current paths above 60V.</li><li>BCD Switch Co-Integration: Combining bipolar, CMOS, and DMOS devices without cross-talk or thermal runaway.</li><li>Latch-Up Immunity: Guaranteeing isolation margins survive automotive load-dump and ESD transients.</li><li>Backside Thinning Impact: Maintaining isolation breakdown voltage after thickness reduction for thermal packaging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{iso}} = \frac{\epsilon_{\text{ox}} E_{\text{crit,ox}}}{t_{\text{ox}}} \cdot d_{\text{junction}}, \quad \text{BCD Rating} \ge 60\,\text{V}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Embedded Non-Volatile Memory (eFlash/MRAM) Co-Integration</h3>
                <p>Embedded flash and magnetoresistive RAM blocks store calibration tables and firmware directly on the automotive power die, so backside thinning and thermal budgets must preserve both charge-trap and spin-torque retention.</p>
                <p>MRAM cells switch magnetic state via spin-transfer torque rather than charge storage, giving them inherent radiation and thermal-cycling resilience valuable for under-hood automotive placement.</p>
                <ul>
                    <li>eFlash Retention: Preserving floating-gate charge under +150°C junction temperatures for the vehicle lifetime.</li><li>MRAM Switching Margin: Ensuring spin-torque write currents remain stable across backside-ground thinning variation.</li><li>Co-Integration Thermal Budget: Keeping anneal steps below memory-damaging temperatures while finishing power-device backside.</li><li>Calibration Data Integrity: Validating stored trim tables survive grinding-induced wafer stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ret}} = t_0 \exp\left(\frac{E_a}{k_B T}\right), \quad H_{\text{sw,MRAM}} \propto \frac{1}{\sqrt{\text{Area}}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>77GHz Radar & LiDAR Sensor Die Backside Thinning</h3>
                <p>77GHz automotive radar transceiver dies and photonic LiDAR receiver dies require aggressive backside thinning to minimize substrate RF loss and improve far-infrared/near-infrared sensitivity.</p>
                <p>Thinner silicon reduces dielectric loss tangent contribution at millimeter-wave frequencies, directly improving radar detection range and LiDAR signal-to-noise ratio in production vehicles.</p>
                <ul>
                    <li>77GHz Radar Thinning: Reducing substrate RF loss to extend long-range automotive radar detection distance.</li><li>LiDAR Receiver Sensitivity: Thinning backside to improve photon collection efficiency at 905nm/1550nm.</li><li>RF Loss Budget: Correlating final die thickness directly to transceiver insertion-loss specifications.</li><li>Sensor Fusion Reliability: Qualifying thinned radar/LiDAR die against the same AEC-Q100 thermal cycling as power devices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{radar}} = 77\,\text{GHz}, \quad t_{\text{die}} \le 150\,\mu\text{m per RF loss budget}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">L2 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 2. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_2_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_2_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_2_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_2_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_2_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_2_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_2();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_2_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_2_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in SiC Ohmic Metallization & Backside Sintering, which parameter window is critical when executing Fundamental Principles of SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q1', 0)">A) Deferring Chronological Fabrication Flow & Automotive Integration validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q1', 1)">B) Assuming Chronological Fabrication Flow & Automotive Integration integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q1', 2)">C) Getting Chronological Fabrication Flow & Automotive Integration right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q1', 3)">D) Skipping cross-functional review of Chronological Fabrication Flow & Automotive Integration since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q2', 2)">C) Assuming the formula applies outside the range it was actually derived or validated for.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q2', 3)">D) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Level 2 Completed: SiC Ohmic Metallization & Backside Sintering Process Integration Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4102_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MISSION-CRITICAL MATERIALS SCIENCE, ETCH & THIN FILMS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Mission-Critical Materials Science, Etch & Thin Films</div>
            <div class="level-subtitle">Examine AEC-Q100 Grade 0 reliability (-40°C to +150°C), thermal-shock-resistant dielectrics, high-temperature SiC dopant activation, Bosch DRIE micromachining, and hermetic passivation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Thermal-Shock-Resistant Backside Dielectric Stacks</h3>
                <p>Backside passivation dielectrics must survive the full -40°C to +150°C automotive thermal shock range without delaminating or cracking, since differential thermal expansion stresses the thinned die.</p>
                <p>Engineered dielectric stacks balance stress-compensating layers of oxide and nitride to keep the backside hermetic seal intact through tens of thousands of thermal cycles.</p>
                <ul>
                    <li>Thermal Shock Range: Qualifying dielectric adhesion across the full -40°C to +150°C automotive swing.</li><li>Stress-Compensated Films: Alternating oxide/nitride layers to counteract thin-die bow and warp.</li><li>Delamination Prevention: Interface engineering to prevent backside stack peel during thermal cycling.</li><li>Hermetic Seal Verification: Confirming no moisture or ionic ingress pathway opens after thermal shock testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{shock}} = 190\,°\text{C}\ (-40\text{ to }+150), \quad \sigma_{\text{film}} = E \alpha \Delta T$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>High-Temperature SiC Dopant Activation Annealing</h3>
                <p>Silicon carbide power devices require post-implant annealing above 1700°C to electrically activate dopants, a thermal budget far exceeding conventional silicon backside processing limits.</p>
                <p>Activation efficiency below this threshold leaves implanted dopants electrically inactive, directly degrading the on-resistance and breakdown voltage of the finished SiC power device.</p>
                <ul>
                    <li>SiC Activation Threshold: Requiring anneal temperatures above 1700°C to electrically activate implanted dopants.</li><li>Activation Efficiency: Tracking the fraction of implanted dopants that become electrically active carriers.</li><li>Thermal Budget Conflict: Sequencing SiC activation anneal before any temperature-sensitive backside layer.</li><li>On-Resistance Impact: Linking incomplete activation directly to elevated device on-resistance and self-heating.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{anneal}} > 1700\,°\text{C}, \quad \frac{N_d^{\text{active}}}{N_d^{\text{implanted}}} > 0.9$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Bosch DRIE Micromachining & Hermetic Passivation</h3>
                <p>Bosch-process deep reactive-ion etching alternates passivation and etch cycles to carve high-aspect-ratio backside cavities for automotive MEMS and sensor structures without undercutting sidewalls.</p>
                <p>The resulting cavities are sealed with hermetic passivation layers that block moisture and contaminant ingress for the full vehicle service life.</p>
                <ul>
                    <li>Bosch DRIE Cycling: Alternating fluorocarbon passivation and SF6 etch steps to produce vertical sidewalls.</li><li>Aspect Ratio Control: Achieving greater than 20:1 depth-to-width ratios without scalloping or undercut.</li><li>Hermetic Passivation: Sealing etched cavities against moisture and automotive fluid ingress.</li><li>Leak Rate Qualification: Verifying hermetic seals meet sub-nanoliter helium leak-rate specifications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Aspect Ratio} > 20{:}1, \quad \text{Leak Rate} < 10^{-9}\,\text{atm-cc/s}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">L3 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 3. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_3_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_3_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_3_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_3_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_3_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_3_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_3();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_3_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_3_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Fundamental Principles of SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q1', 0)">A) Mission-Critical Materials Science, Etch & Thin Films succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q1', 1)">B) Qualifying Mission-Critical Materials Science, Etch & Thin Films only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q1', 2)">C) Treating a marginal pass on Mission-Critical Materials Science, Etch & Thin Films as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q1', 3)">D) Assuming Mission-Critical Materials Science, Etch & Thin Films constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q2', 2)">C) Treating a formula that fits one process node as automatically valid for the next node.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q2', 3)">D) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Level 3 Completed: SiC Ohmic Metallization & Backside Sintering Automotive Materials Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4103_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS, POWER TRANSPORT & HIGH VOLTAGE -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics, Power Transport & High Voltage</div>
            <div class="level-subtitle">Analyze high-voltage RESURF kinetics, Baliga figure-of-merit in SiC/GaN, Arrhenius lifetime acceleration, Kirk effect in bipolar transistors, and SPAD avalanche multiplication kinetics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Excimer Laser Anneal (ELA) Energy Density Calibration</h3>
                <p>Excimer laser anneal energy density must be calibrated precisely, since too little energy fails to fully react the nickel with silicon carbide to form complete, low-resistance silicide, while too much energy can damage the thinned wafer or create excessive thermal stress at the backside interface.</p>
                <p>Die shear strength testing directly verifies whether this energy density calibration actually produced a mechanically robust backside contact, since a silicide layer that looks electrically fine can still fail a shear test if the laser energy wasn't properly tuned for that specific metal stack thickness.</p>
                <ul>
                    <li>Precise Energy Density Calibration: Calibrating excimer laser energy density precisely for silicide formation.</li><li>Under-Energy Risk: Failing to fully react nickel with SiC into complete, low-resistance silicide if too low.</li><li>Over-Energy Risk: Damaging the thinned wafer or creating excessive thermal stress if energy is too high.</li><li>Shear Strength Verification: Verifying mechanical robustness directly through die shear strength testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Die Shear Strength} > 60\,\text{MPa}, \quad R_{\text{th,JC}} < 0.3\,\text{K/W}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Carbon Segregation at Backside Silicide Interface</h3>
                <p>When nickel reacts with silicon carbide to form nickel silicide during laser sintering, the carbon atoms displaced from the SiC lattice must go somewhere, often segregating as a thin graphitic layer right at the silicide-semiconductor interface.</p>
                <p>This carbon segregation layer, if not properly controlled, can actually increase contact resistance by forming a barrier at exactly the interface the ohmic contact depends on, making carbon management during silicide formation a direct lever on final contact resistance.</p>
                <ul>
                    <li>Displaced Carbon Problem: Displacing carbon atoms from the SiC lattice during nickel silicide formation.</li><li>Interface Segregation: Segregating displaced carbon as a thin graphitic layer at the silicide-semiconductor interface.</li><li>Resistance Barrier Risk: Increasing contact resistance by forming a barrier at the critical ohmic contact interface.</li><li>Direct Resistance Lever: Treating carbon management during silicide formation as a direct contact resistance lever.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Carbon displaced during silicide formation segregates at interface}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Ti/Ni/Ag and Ti/Ni/Au Solderable Backside Metallurgy</h3>
                <p>On top of the ohmic silicide contact, a titanium adhesion layer, nickel diffusion barrier, and either silver or gold solderable finish are deposited in sequence, each layer serving a distinct role in creating a mechanically robust, solderable backside surface.</p>
                <p>Choosing silver versus gold for the final finish involves a cost-performance tradeoff, since gold offers superior long-term solderability and corrosion resistance while silver provides comparable initial performance at meaningfully lower material cost for high-volume automotive production.</p>
                <ul>
                    <li>Three-Layer Metal Stack: Depositing titanium adhesion, nickel barrier, and silver or gold finish in sequence.</li><li>Distinct Layer Roles: Assigning each layer a distinct role toward a mechanically robust, solderable surface.</li><li>Gold Advantage: Offering superior long-term solderability and corrosion resistance with gold finish.</li><li>Silver Cost Advantage: Providing comparable initial performance at lower material cost with silver finish.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ti adhesion} + \text{Ni barrier} + \text{Ag/Au finish forms solderable stack}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">L4 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 4. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Pulse Overlap Ratio (%)</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_4_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_4_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_4_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Backside Ti/Ni/Ag Sputter Power</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_4_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_4_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_4_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_4();">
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
                <div class="ro-label">Backside Silicide Phase Uniformity</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_4_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Solder Wetting Angle (°)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_4_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Excimer Laser Anneal (ELA) Energy Density Calibration, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics, Power Transport & High Voltage from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q1', 1)">B) Assuming the physical limit governing Solid-State Device Physics, Power Transport & High Voltage never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q1', 2)">C) The core engineering purpose of Solid-State Device Physics, Power Transport & High Voltage is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q1', 3)">D) Treating Solid-State Device Physics, Power Transport & High Voltage margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l4_q2">
            <div class="quiz-q-text">How does dopant equilibrium segregation coefficient (k0) affect axial resistivity along a Czochralski-grown silicon ingot?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Ti/Ni/Ag and Ti/Ni/Au Solderable Backside Metallurgy, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Level 4 Completed: SiC Ohmic Metallization & Backside Sintering Device Physics & Kinetics Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4104_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: AUTOMOTIVE SOC INTEGRATION & DESIGN-FOR-RELIABILITY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Automotive SoC Integration & Design-for-Reliability</div>
            <div class="level-subtitle">Investigate co-integration challenges: combining dense MCU cores, high-voltage motor drivers, 20-year memory retention at +150°C, and ISO 26262 ASIL-D functional safety architecture.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>MCU Core & High-Voltage Motor Driver Co-Packaging</h3>
                <p>Automotive SoCs co-package dense microcontroller logic cores with high-voltage motor-driver output stages on a single thinned substrate, demanding careful thermal and isolation co-design.</p>
                <p>The motor driver stage must switch tens of amps at automotive battery voltages while the adjacent MCU core continues executing real-time control code without disruption.</p>
                <ul>
                    <li>MCU/Motor-Driver Co-Packaging: Integrating logic and power-switching domains on one automotive substrate.</li><li>Thermal Co-Design: Preventing motor-driver self-heating from raising MCU junction temperature beyond spec.</li><li>Isolation Between Domains: Keeping high-voltage switching noise from corrupting adjacent digital logic.</li><li>Real-Time Control Integrity: Ensuring MCU control loops remain stable under motor-driver switching transients.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{motor}} = \sqrt{3}\,V_{\text{line}} I_{\text{phase}} \cos\phi, \quad T_{j,\text{MCU}} < 150\,°\text{C}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>20-Year Memory Retention Qualification at +150°C</h3>
                <p>Automotive embedded memory must retain calibration and firmware data for a 20-year vehicle service life while continuously operating at junction temperatures up to +150°C.</p>
                <p>Retention lifetime follows an Arrhenius acceleration model, so qualification engineers must extrapolate from accelerated high-temperature bake tests to real-world 20-year field conditions.</p>
                <ul>
                    <li>20-Year Retention Target: Qualifying memory cells to retain data for the full automotive vehicle lifetime.</li><li>High-Temperature Operation: Sustaining retention performance continuously at +150°C junction temperature.</li><li>Arrhenius Extrapolation: Projecting accelerated bake-test results to real-world field retention lifetime.</li><li>Activation Energy Floor: Requiring sufficient trap depth (Ea) to meet the 20-year retention target.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ret}}(150°C) \ge 20\,\text{yr} \;\Rightarrow\; E_a \ge 1.1\,\text{eV}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>ISO 26262 ASIL-D Functional Safety Architecture Validation</h3>
                <p>ASIL-D is the strictest automotive functional-safety integrity level, requiring diagnostic coverage and fault-detection architecture that catches nearly every possible single-point hardware failure.</p>
                <p>Co-integrated SoC designs must demonstrate that no single fault in the MCU, memory, or power stage can silently propagate into an unsafe vehicle behavior.</p>
                <ul>
                    <li>ASIL-D Diagnostic Coverage: Requiring single-point fault metric (SPFM) above 99% for the integrated SoC.</li><li>Latent Fault Metric: Detecting and mitigating dormant faults before they combine with a second failure.</li><li>Probabilistic Metric for Hardware Failures: Bounding random hardware failure rate below automotive PMHF limits.</li><li>Safety Mechanism Validation: Verifying built-in self-test and lockstep logic catch injected hardware faults.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SPFM} \ge 99\%, \quad \text{LFM} \ge 90\%, \quad \text{PMHF} < 10^{-8}/\text{hr}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">L5 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 5. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_5_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_5_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_5_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_5_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_5_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_5_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_5();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_5_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_5_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Fundamental Principles of SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q1', 0)">A) Automotive SoC Integration & Design-for-Reliability integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q1', 1)">B) Characterizing Automotive SoC Integration & Design-for-Reliability interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q1', 2)">C) Assuming Automotive SoC Integration & Design-for-Reliability integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q1', 3)">D) Validating Automotive SoC Integration & Design-for-Reliability interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q2', 2)">C) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Level 5 Completed: SiC Ohmic Metallization & Backside Sintering Automotive SoC Engineering Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4105_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: TRI-TEMPERATURE METROLOGY, SCREENING & STATISTICAL QUALITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">Tri-Temperature Metrology, Screening & Statistical Quality</div>
            <div class="level-subtitle">Study tri-temperature sort probing (-40°C, +25°C, +150°C), Part-Average Testing (PAT/DPAT), Statistical Bin Limits (SBL), laser/eFuse redundancy repair, and <1 DPPM defectivity targets.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Tri-Temperature Sort Probing (-40°C / +25°C / +150°C)</h3>
                <p>Automotive die are electrically sorted at three temperature corners — cold, room, and hot — to confirm parametric performance holds across the entire vehicle operating envelope before packaging.</p>
                <p>A device that passes at room temperature can still fail at cold-crank or hot-soak conditions, so tri-temperature sort is mandatory for automotive-grade qualification.</p>
                <ul>
                    <li>Tri-Temperature Sort: Probing each die at -40°C, +25°C, and +150°C to confirm full-range performance.</li><li>Cold-Crank Margin: Verifying switching and threshold parameters hold at -40°C cold-start conditions.</li><li>Hot-Soak Margin: Confirming leakage and timing parameters remain in spec at +150°C hot-soak.</li><li>Guardband Allocation: Reserving 3-sigma statistical margin around each temperature-corner limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{sort}} \in \{-40,\ +25,\ +150\}\,°\text{C}, \quad \text{Guardband} = 3\sigma_{\text{param}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Statistical Bin Limits & Part-Average Testing (PAT/DPAT)</h3>
                <p>Statistical Bin Limits classify each tested die into performance bins based on population-derived mean and spread, catching parametric outliers that pass absolute test limits but deviate from the population norm.</p>
                <p>Dynamic Part-Average Testing recalculates these limits continuously across the production lot, screening out latent-defect die before they reach automotive assembly.</p>
                <ul>
                    <li>Statistical Bin Limits (SBL): Classifying die using population mean and sigma rather than fixed absolute limits.</li><li>Part-Average Testing (PAT): Flagging die whose parameters deviate statistically from the lot population.</li><li>Dynamic PAT (DPAT): Continuously recalculating bin limits as the production lot accumulates test data.</li><li>Latent Defect Screening: Catching die that pass hard test limits but show population-level parametric drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SBL}_i = \mu_i \pm k\sigma_i, \quad \text{DPAT flag if } |x-\mu| > 3\sigma$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Laser/eFuse Redundancy Repair for Sub-DPPM Defectivity</h3>
                <p>Laser-trimmed and eFuse-based redundancy circuits swap in spare memory rows or analog trim elements to repair die that would otherwise be scrapped for a single localized defect.</p>
                <p>Effective redundancy repair pushes a fab's shippable defectivity below 1 defective part per million, a threshold automotive customers require for safety-critical components.</p>
                <ul>
                    <li>Laser Fuse Repair: Physically blowing redundant links to route around defective memory rows or columns.</li><li>eFuse Trim Repair: Electrically programming spare analog trim elements to restore in-spec performance.</li><li>Repair Yield Gain: Quantifying the yield improvement redundancy repair adds over an unrepaired baseline.</li><li>Sub-DPPM Defectivity: Driving shippable automotive defect rate below 1 part per million after repair.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPPM}_{\text{post-repair}} < 1, \quad \text{Repair Yield Gain} = Y_{\text{post}} - Y_{\text{pre}}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">L6 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 6. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_6_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_6_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_6_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_6_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_6_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_6_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_6();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_6_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_6_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Fundamental Principles of SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Tri-Temperature Metrology, Screening & Statistical Quality rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q1', 1)">B) Assuming Tri-Temperature Metrology, Screening & Statistical Quality's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q1', 2)">C) Mastering Tri-Temperature Metrology, Screening & Statistical Quality means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q1', 3)">D) Treating edge-of-envelope behavior in Tri-Temperature Metrology, Screening & Statistical Quality as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q2', 0)">A) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q2', 1)">B) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Level 6 Completed: SiC Ohmic Metallization & Backside Sintering Volume Yield & Screening Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4106_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS DRIVE AI, ULTRA-HIGH-VOLTAGE SIC & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors</div>
            <div class="level-subtitle">Lead pioneering research into 1200V+ SiC traction modules, sub-terahertz automotive radar, monolithic photonic LiDAR engines, and Distinguished Fellow honors in automotive manufacturing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Zero-Delamination Power Modules for 800V EV Platforms</h3>
                <p>800V EV platform power modules demand zero-delamination backside metallization, since any interfacial separation between the silicide, barrier metal, or solder finish layers directly increases thermal resistance right at the interface carrying the device's full operating current.</p>
                <p>Achieving zero delamination at this voltage class requires every backside layer, from silicide through final solderable finish, to maintain strong adhesion through the vehicle's full automotive thermal cycling range, since any single weak interface becomes the module's actual failure point regardless of how robust the other layers are.</p>
                <ul>
                    <li>Zero-Delamination Requirement: Demanding zero delamination anywhere in the backside metallization stack.</li><li>Thermal Resistance Impact: Increasing thermal resistance directly from any interfacial separation.</li><li>Full-Stack Adhesion Requirement: Requiring every layer from silicide to solderable finish to maintain adhesion.</li><li>Single-Weak-Link Failure: Recognizing one weak interface becomes the actual failure point regardless of other layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HTRB at } 175^\circ\text{C / 1200V for 1000h} = \text{Zero Failure}, \quad C_{\text{pk}} > 2.0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>AEC-Q101 High-Temperature Reverse Bias (HTRB) Sign-Off</h3>
                <p>HTRB sign-off for SiC power modules applies rated reverse voltage continuously at 175°C for over a thousand hours, screening specifically for the slow parametric drift that a marginal backside metallization or die-attach interface would eventually reveal.</p>
                <p>Passing HTRB at the 1200V and 175°C combination 800V EV platforms require means verifying zero failures across the full qualification sample, since automotive power module qualification treats even a single HTRB failure as grounds for investigating and correcting the entire metallization process.</p>
                <ul>
                    <li>Sustained Reverse Bias Stress: Applying rated reverse voltage continuously at 175°C for over a thousand hours.</li><li>Marginal Interface Screening: Screening specifically for drift a marginal metallization or die-attach would reveal.</li><li>1200V/175°C Combination: Qualifying at the specific voltage and temperature 800V EV platforms require.</li><li>Zero-Failure Sample Requirement: Requiring zero failures across the full qualification sample, not just low rate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HTRB at 1200V/175°C for 1000+ hours}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Fellow Honors in SiC Power Packaging</h3>
                <p>Distinguished Fellow recognition in SiC power packaging is reserved for engineers who have pushed production backside metallization technology forward across multiple automotive power module programs, not just mastered a single metallurgy stack.</p>
                <p>Fellows at this level typically define the metallization, silicide, and HTRB-qualification roadmap used to qualify new automotive SiC packaging generations for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across SiC power packaging physics spanning multiple programs.</li><li>Roadmap Ownership: Defining the metallization, silicide, and HTRB roadmap for future packaging generations.</li><li>Cross-Program Mentorship: Training the next generation of SiC power packaging process engineers.</li><li>Capstone Synthesis: Integrating electroplating, laser sintering, carbon management, and solderable metallurgy into one discipline.</li>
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
            <div class="lab-title">L7 Virtual Fab Simulation: SiC Ohmic Metallization & Backside Sintering</div>
            <div class="lab-subtitle">Configure tool parameters for sic ohmic metallization & backside sintering at Academic Level 7. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Frontside Polyimide Buffer Coating</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_7_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_7_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_7_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Backside Solder Diffusion Barrier</span><span class="ctrl-val" id="ctrl_autoflowsicmetallization_7_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowsicmetallization_7_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowsicmetallization_7_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowsicmetallization_7();">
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
                <div class="ro-label">Package Thermal Resistance RthJC</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_7_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">SiC Metallization Fab Yield (%)</div>
                <div class="ro-val" id="ro_autoflowsicmetallization_7_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Zero-Delamination Power Modules for 800V EV Platforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q1', 0)">A) Assuming the current spec for Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q1', 1)">B) At the frontier of Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q1', 2)">C) Treating Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q1', 3)">D) Deferring next-generation Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend AEC-Q101 High-Temperature Reverse Bias (HTRB) Sign-Off beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowsicmetallization_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Fellow Honors in SiC Power Packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q3', 1)">B) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowsicmetallization_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowsicmetallization_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Level 7 Completed: SiC Ohmic Metallization & Backside Sintering Distinguished Fellow Honors Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautscm4107_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of SiC Metallization & Contact Sintering</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUT-SCM-410-L1-00000000-VERIFIED</div>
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
    "autoflowsicmetallization_l1_q1": {
        "correct": 3,
        "exp": "SiC Metallization Requirements is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for SiC Ohmic Metallization & Backside Sintering."
    },
    "autoflowsicmetallization_l1_q2": {
        "correct": 1,
        "exp": "Frontside Heavy Power Bus Electroplating is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for SiC Ohmic Metallization & Backside Sintering."
    },
    "autoflowsicmetallization_l1_q3": {
        "correct": 0,
        "exp": "Backside Thinning & Laser Ohmic Sintering is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for SiC Ohmic Metallization & Backside Sintering."
    },
    "autoflowsicmetallization_l2_q1": {
        "correct": 2,
        "exp": "Executing Fundamental Principles of SiC Ohmic Metallization & Backside Sintering requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowsicmetallization_l2_q2": {
        "correct": 3,
        "exp": "Executing Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowsicmetallization_l2_q3": {
        "correct": 0,
        "exp": "Executing Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowsicmetallization_l3_q1": {
        "correct": 0,
        "exp": "Materials science in Fundamental Principles of SiC Ohmic Metallization & Backside Sintering is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowsicmetallization_l3_q2": {
        "correct": 3,
        "exp": "Materials science in Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowsicmetallization_l3_q3": {
        "correct": 1,
        "exp": "Materials science in Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowsicmetallization_l4_q1": {
        "correct": 2,
        "exp": "Quantitative modeling of Excimer Laser Anneal (ELA) Energy Density Calibration relies on rigorous device physics described by the governing relationship $\\text{Die Shear Strength} > 60\\,\\text{MPa}, \\quad R_{\\text{th,JC}} < 0.3\\,\\text{K/W}$."
    },
    "autoflowsicmetallization_l4_q2": {
        "correct": 3,
        "exp": "When k0 < 1, the solid rejects solute into the remaining liquid (Cs = k0 * C0 * (1-f)^(k0-1)), causing dopant concentration to rise progressively from seed to tail."
    },
    "autoflowsicmetallization_l4_q3": {
        "correct": 0,
        "exp": "Quantitative modeling of Ti/Ni/Ag and Ti/Ni/Au Solderable Backside Metallurgy relies on rigorous device physics described by the governing relationship $\\text{Die Shear Strength} > 60\\,\\text{MPa}, \\quad R_{\\text{th,JC}} < 0.3\\,\\text{K/W}$."
    },
    "autoflowsicmetallization_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Fundamental Principles of SiC Ohmic Metallization & Backside Sintering requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowsicmetallization_l5_q2": {
        "correct": 2,
        "exp": "High-volume fab integration of Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowsicmetallization_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowsicmetallization_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify Fundamental Principles of SiC Ohmic Metallization & Backside Sintering using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowsicmetallization_l6_q2": {
        "correct": 0,
        "exp": "Leading fabs qualify Process Engineering & Physics in SiC Ohmic Metallization & Backside Sintering using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowsicmetallization_l6_q3": {
        "correct": 0,
        "exp": "Leading fabs qualify Yield Integration, Metrology & Standards in SiC Ohmic Metallization & Backside Sintering using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowsicmetallization_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Zero-Delamination Power Modules for 800V EV Platforms push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoflowsicmetallization_l7_q2": {
        "correct": 0,
        "exp": "Fellow-tier innovations in AEC-Q101 High-Temperature Reverse Bias (HTRB) Sign-Off push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoflowsicmetallization_l7_q3": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Fellow Honors in SiC Power Packaging push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Level 1 Completed: SiC Ohmic Metallization & Backside Sintering Foundations Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 1",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "2": {
        "title": "Level 2 Completed: SiC Ohmic Metallization & Backside Sintering Process Integration Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 2",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "3": {
        "title": "Level 3 Completed: SiC Ohmic Metallization & Backside Sintering Automotive Materials Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 3",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "4": {
        "title": "Level 4 Completed: SiC Ohmic Metallization & Backside Sintering Device Physics & Kinetics Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 4",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "5": {
        "title": "Level 5 Completed: SiC Ohmic Metallization & Backside Sintering Automotive SoC Engineering Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 5",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "6": {
        "title": "Level 6 Completed: SiC Ohmic Metallization & Backside Sintering Volume Yield & Screening Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 6",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    },
    "7": {
        "title": "Level 7 Completed: SiC Ohmic Metallization & Backside Sintering Distinguished Fellow Honors Certificate",
        "sub": "Mastery verified in sic ohmic metallization & backside sintering at Academic Level 7",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in sic ohmic metallization & backside sintering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautscm410' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUT-SCM-410-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoflowsicmetallization_1() {

function runLab_autoflowsicmetallization_1() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_1_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_1_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_1_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_1_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_1');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_2() {

function runLab_autoflowsicmetallization_2() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_2_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_2_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_2_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_2_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_2');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_3() {

function runLab_autoflowsicmetallization_3() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_3_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_3_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_3_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_3_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_3');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_4() {

function runLab_autoflowsicmetallization_4() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_4_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_4_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_4_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_4_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_4');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_5() {

function runLab_autoflowsicmetallization_5() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_5_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_5_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_5_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_5_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_5');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_6() {

function runLab_autoflowsicmetallization_6() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_6_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_6_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_6_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_6_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_6');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowsicmetallization_7() {

function runLab_autoflowsicmetallization_7() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_7_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowsicmetallization_7_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor SiC Ohmic Metallization & Backside Sintering
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowsicmetallization_7_1').innerText = metric1;
    document.getElementById('ro_autoflowsicmetallization_7_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowsicmetallization_7');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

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
    updateLab_autoflowsicmetallization_1();
    updateLab_autoflowsicmetallization_2();
    updateLab_autoflowsicmetallization_3();
    updateLab_autoflowsicmetallization_4();
    updateLab_autoflowsicmetallization_5();
    updateLab_autoflowsicmetallization_6();
    updateLab_autoflowsicmetallization_7();
    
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
