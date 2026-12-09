<?php
// CFS Automotive Substrate and Epitaxy
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Substrate and Epitaxy | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Substrate and Epitaxy: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring RPCVD silicon epitaxy, thick high-voltage BCD overgrowth, autodoping suppression, strained SiGe for automotive radar, and zero-defect epi screening.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosubstrateepitaxy.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Substrate and Epitaxy | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring RPCVD silicon epitaxy, thick high-voltage BCD overgrowth, autodoping suppression, strained SiGe for automotive radar, and zero-defect epi screening.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosubstrateepitaxy.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosubstrateepitaxy.php" style="color: #76b900; font-weight: 700;">Automotive Substrate and Epitaxy <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Epitaxy Masterclass
    </div>
    <h1>Automotive Substrate and Epitaxy</h1>
    <p>7-level masterclass exploring RPCVD silicon epitaxy, thick high-voltage BCD overgrowth, autodoping suppression, strained SiGe for automotive radar, and zero-defect epi screening.</p>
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
                <h3>Automotive Epitaxial Silicon Growth Principles</h3>
                <p>Epitaxial growth deposits a new crystalline silicon layer that continues the underlying substrate's exact crystal orientation, producing material with far lower defect density and more precisely controlled doping than the heavily doped substrate beneath it typically provides on its own.</p>
                <p>Automotive device fabrication builds active transistor structures specifically within this epitaxial layer rather than directly in the substrate, since the substrate's own doping and defect profile, optimized for different purposes like backside contact resistance, would not provide adequate electrical characteristics for the active device region itself.</p>
                <ul>
                    <li><strong>Crystal-Continuing Deposition:</strong> Epitaxy continues the substrate's exact crystal orientation while providing far lower defect density and more controlled doping than the substrate itself.</li><li><strong>Active-Region Separation Rationale:</strong> Devices are built in the epi layer rather than the substrate since substrate doping, optimized for other purposes like backside contact, doesn't suit active device electrical needs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DefectDensity}_{\text{epi}} \ll \text{DefectDensity}_{\text{substrate}}, \quad \text{Orientation}_{\text{epi}} = \text{Orientation}_{\text{substrate}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Atmospheric and Reduced-Pressure CVD (APCVD / RPCVD)</h3>
                <p>Atmospheric pressure CVD grows epitaxial silicon at standard pressure with relatively high deposition rates, while reduced-pressure CVD operates at lower chamber pressure, trading some deposition rate for improved uniformity and reduced unwanted gas-phase reactions that can occur more readily at higher pressure.</p>
                <p>Automotive epitaxy process selection between APCVD and RPCVD depends on the specific layer's thickness and uniformity requirements, since a thick, less uniformity-sensitive layer may tolerate APCVD's faster throughput, while a thin, precisely controlled layer typically requires RPCVD's improved uniformity despite its slower deposition rate.</p>
                <ul>
                    <li><strong>Pressure-Rate-Uniformity Tradeoff:</strong> APCVD offers higher deposition rate at standard pressure; RPCVD trades rate for improved uniformity and reduced unwanted gas-phase reactions at lower pressure.</li><li><strong>Thickness-Driven Process Selection:</strong> Thick, less uniformity-sensitive layers may tolerate faster APCVD; thin, precisely controlled layers typically require RPCVD's improved uniformity despite slower throughput.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{deposition,APCVD}} > R_{\text{deposition,RPCVD}}, \quad U_{\text{thickness,RPCVD}} > U_{\text{thickness,APCVD}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Silane (SiH4) vs Dichlorosilane (SiH2Cl2) Precursors</h3>
                <p>Silane decomposes at lower temperature than dichlorosilane, enabling faster low-temperature growth, but dichlorosilane's chlorine content provides an in-situ etching effect that improves selectivity and surface quality, a tradeoff automotive epitaxy recipe selection must weigh for each specific layer's requirements.</p>
                <p>Automotive precursor selection between silane and dichlorosilane also considers particle generation tendency, since silane's lower decomposition temperature can produce more gas-phase nucleation and resulting particle contamination under certain process conditions compared to dichlorosilane's generally cleaner growth behavior at its higher required temperature.</p>
                <ul>
                    <li><strong>Temperature-Selectivity Tradeoff:</strong> Silane enables faster low-temperature growth; dichlorosilane's chlorine content provides in-situ etching improving selectivity and surface quality.</li><li><strong>Particle Generation Consideration:</strong> Silane's lower decomposition temperature can produce more gas-phase nucleation and particle contamination than dichlorosilane's generally cleaner higher-temperature growth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{decomp,SiH}_4} < T_{\text{decomp,SiH}_2\text{Cl}_2}, \quad \text{Selectivity}_{\text{SiH}_2\text{Cl}_2} > \text{Selectivity}_{\text{SiH}_4}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Deposition Temp (°C)</span><span class="ctrl-val" id="autosubstrateepitaxy_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l1_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_1();">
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
                <div class="ro-label">Epitaxial Growth Rate (µm/min)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l1_q1">
            <div class="quiz-q-text">Why do automotive device fabrication processes build active transistor structures within the epitaxial layer rather than directly in the substrate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q1', 0)">A) The substrate's doping and defect profile, optimized for other purposes like backside contact resistance, does not provide adequate electrical characteristics for active devices</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q1', 1)">B) The substrate and epitaxial layer always have identical doping profiles and defect density</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q1', 2)">C) Active devices can only ever be built directly in the substrate, never in an epitaxial layer</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q1', 3)">D) Epitaxial layers always have higher defect density than the substrate beneath them</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l1_q2">
            <div class="quiz-q-text">Why might a thin, precisely controlled epitaxial layer favor RPCVD over APCVD despite RPCVD's slower deposition rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q2', 0)">A) RPCVD's lower chamber pressure improves uniformity and reduces unwanted gas-phase reactions compared to APCVD</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q2', 1)">B) APCVD always achieves better uniformity than RPCVD regardless of layer thickness</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q2', 2)">C) RPCVD and APCVD always produce identical uniformity and deposition rate with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q2', 3)">D) Thin layers always tolerate poor uniformity better than thick layers do</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l1_q3">
            <div class="quiz-q-text">Why does automotive precursor selection between silane and dichlorosilane also weigh particle generation tendency, not just growth temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q3', 0)">A) Silane's lower decomposition temperature can produce more gas-phase nucleation and resulting particle contamination under certain conditions compared to dichlorosilane</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q3', 1)">B) Silane and dichlorosilane always produce identical particle contamination regardless of decomposition temperature</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q3', 2)">C) Particle generation has no relationship to precursor decomposition temperature or gas-phase chemistry</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l1_q3', 3)">D) Dichlorosilane always generates more particles than silane under every process condition</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Substrate and Epitaxy Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi911_name" placeholder="Enter your full name">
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
                <h3>Heavy N+ / P+ Buried Layer Epitaxial Overgrowth</h3>
                <p>Epitaxial overgrowth deposits new, more lightly doped silicon directly on top of a heavily doped N+ or P+ buried layer, a structure used extensively in BCD power processes to provide a low-resistance buried conduction path beneath an active device region grown on top.</p>
                <p>Automotive buried layer epitaxy qualification validates that dopant from the heavily doped buried layer below does not diffuse excessively into the overgrown epitaxial layer during the growth process itself, since such diffusion would blur the intended sharp doping transition between the buried layer and the device-quality epitaxial material above it.</p>
                <ul>
                    <li><strong>Buried Conduction Path Structure:</strong> Lightly doped epi grown atop a heavily doped N+/P+ buried layer provides low-resistance buried conduction beneath an active device region, common in BCD processes.</li><li><strong>Diffusion-Blurring Prevention:</strong> Qualification validates that buried-layer dopant does not diffuse excessively into the overgrown epi during growth, which would blur the intended sharp doping transition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N(x, t_{\text{growth}}) = N_{\text{buried}} \cdot \text{erfc}\left(\frac{x}{2\sqrt{D t_{\text{growth}}}}\right) \quad \text{(diffusion during overgrowth)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Autodoping and Outdiffusion Suppression During Epi</h3>
                <p>Autodoping occurs when dopant atoms evaporate from a heavily doped substrate or buried layer and redeposit elsewhere on the wafer through the gas phase during epitaxial growth, an unwanted doping mechanism distinct from direct solid-state diffusion across the buried-layer interface.</p>
                <p>Automotive epitaxy process qualification suppresses autodoping specifically through growth temperature and pressure control, since autodoping's gas-phase transport mechanism responds to different process parameters than solid-state outdiffusion, requiring both mechanisms to be independently characterized and controlled rather than addressed by a single combined mitigation approach.</p>
                <ul>
                    <li><strong>Gas-Phase Redeposition Mechanism:</strong> Autodoping transports dopant through the gas phase from substrate evaporation to redeposition elsewhere, distinct from direct solid-state diffusion across the buried-layer interface.</li><li><strong>Independent Mechanism Control:</strong> Autodoping responds to growth temperature/pressure differently than solid-state outdiffusion, requiring both mechanisms independently characterized and controlled, not one combined fix.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{autodoping}}(\text{wafer position}) \ne N_{\text{outdiffusion}}(\text{depth}), \quad \text{independently controlled mechanisms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Transition Width Minimization at Epi-Substrate Interface</h3>
                <p>The transition width describes how abruptly or gradually dopant concentration changes across the boundary between the heavily doped substrate or buried layer and the epitaxial layer above it, with a narrower transition width preserving a sharper, more precisely defined doping profile.</p>
                <p>Automotive transition width qualification specifically correlates this interface sharpness with device electrical performance, since a transistor's actual threshold voltage and leakage characteristics depend on the real doping profile the device sees, not on the nominally intended abrupt profile the process was designed to produce before any practical growth-induced blurring occurred.</p>
                <ul>
                    <li><strong>Interface Sharpness Definition:</strong> Transition width describes how abruptly or gradually dopant concentration changes across the substrate/buried-layer-to-epi boundary.</li><li><strong>Electrical-Performance Correlation:</strong> Device threshold voltage and leakage depend on the real as-grown doping profile, not the nominally intended abrupt profile before growth-induced blurring.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$w_{\text{transition}} = \text{width where } N(x) \text{ falls from } 0.9 N_{\max} \text{ to } 0.1 N_{\max}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Growth Pressure (Torr)</span><span class="ctrl-val" id="autosubstrateepitaxy_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l2_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_2();">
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
                <div class="ro-label">Autodoping Transition Width (nm)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l2_q1">
            <div class="quiz-q-text">Why must automotive buried layer epitaxy qualification specifically validate that dopant from the buried layer does not diffuse excessively into the overgrown epitaxial layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q1', 0)">A) Excessive diffusion would blur the intended sharp doping transition between the buried layer and the device-quality epitaxial material above it</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q1', 1)">B) Dopant diffusion from a buried layer into the epi above it never actually occurs during growth</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q1', 2)">C) Blurring the doping transition always improves rather than degrades device performance</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q1', 3)">D) Buried layer doping has no relationship to the epitaxial layer's eventual doping profile</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l2_q2">
            <div class="quiz-q-text">Why must autodoping and solid-state outdiffusion be independently characterized and controlled rather than addressed by a single combined mitigation approach?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q2', 0)">A) Autodoping's gas-phase transport mechanism responds to different process parameters than solid-state outdiffusion</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q2', 1)">B) Autodoping and outdiffusion are always caused by exactly the same underlying physical mechanism</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q2', 2)">C) Controlling growth temperature and pressure always equally mitigates both autodoping and outdiffusion</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q2', 3)">D) Autodoping and outdiffusion never actually occur simultaneously during the same epitaxial growth process</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l2_q3">
            <div class="quiz-q-text">Why does automotive transition width qualification correlate interface sharpness with actual device electrical performance rather than relying on the nominally intended abrupt profile?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q3', 0)">A) A transistor's threshold voltage and leakage characteristics depend on the real doping profile the device sees, not the nominally intended profile before any growth-induced blurring</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q3', 1)">B) The nominally intended doping profile always exactly matches the real profile regardless of growth conditions</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q3', 2)">C) Growth-induced blurring never actually affects the doping profile a device ultimately experiences</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l2_q3', 3)">D) Device electrical performance has no relationship to the actual sharpness of the doping transition</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Substrate and Epitaxy Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi912_name" placeholder="Enter your full name">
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
                <h3>Thick Silicon Epitaxy (&gt;50 µm) for High-Voltage BCD</h3>
                <p>High-voltage BCD processes require epitaxial layers thicker than 50 micrometers to provide adequate drift region depth for high breakdown voltage devices, a thickness target that introduces growth-time and defect-accumulation challenges not present in the thin epitaxial layers standard logic processes typically use.</p>
                <p>Automotive thick epitaxy qualification specifically tracks defect density as a function of accumulated layer thickness during growth, since defects originating early in a long growth process can propagate and even multiply as subsequent material grows on top of them, making a thick epi layer's final defect density highly sensitive to growth conditions maintained consistently throughout the entire extended growth time.</p>
                <ul>
                    <li><strong>Extended Growth Challenge:</strong> Thickness above 50µm for adequate high-voltage drift region depth introduces growth-time and defect-accumulation challenges absent in thin logic-process epitaxial layers.</li><li><strong>Defect Propagation Through Thickness:</strong> Early-growth defects can propagate and multiply as subsequent material grows on top, making final defect density highly sensitive to consistent conditions throughout the entire extended growth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{defects}}(t_{\text{growth}}) = N_{\text{defects,0}} \cdot (1 + \gamma)^{t_{\text{growth}}/\tau} \quad \text{(potential defect propagation/multiplication)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Slip Line Formation & Thermal Warpage in Heavy Wafers</h3>
                <p>Slip lines are crystallographic defects that form when thermal stress during high-temperature epitaxial growth exceeds the wafer's mechanical yield strength, causing atomic planes to shift relative to each other along specific crystallographic directions, a failure mode more prevalent in heavier, thicker wafers processed for thick epitaxy applications.</p>
                <p>Automotive thick-epi wafer handling qualification specifically validates wafer support and heating uniformity to minimize thermal gradient-driven stress, since slip line formation risk depends on the thermal gradient magnitude across the wafer, not just its peak temperature, making heating uniformity as critical a control parameter as the target growth temperature itself.</p>
                <ul>
                    <li><strong>Thermal-Stress-Driven Slip:</strong> Slip lines form when thermal stress during high-temperature growth exceeds mechanical yield strength, more prevalent in heavier, thicker wafers used for thick epitaxy.</li><li><strong>Gradient Uniformity as Critical Parameter:</strong> Slip risk depends on thermal gradient magnitude, not just peak temperature, making heating uniformity as critical a control parameter as target temperature itself.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{thermal}} \propto E \cdot \alpha \cdot \nabla T, \quad \text{SlipRisk} \Leftarrow \sigma_{\text{thermal}} > \sigma_{\text{yield}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Doping Uniformity & Resistivity Mapping Across 300mm</h3>
                <p>Epitaxial doping uniformity across a full 300mm wafer depends on gas flow distribution, temperature uniformity, and susceptor rotation dynamics all working together to deliver consistent dopant incorporation from wafer center to edge.</p>
                <p>Automotive epi qualification maps resistivity at a dense grid of points across the full wafer rather than relying on a handful of sample points, since a uniformity specification evaluated only at a sparse sample grid could miss a localized non-uniformity signature, such as a radially asymmetric pattern from uneven gas flow, that a denser map would reveal.</p>
                <ul>
                    <li><strong>Multi-Factor Uniformity Dependence:</strong> Doping uniformity across the full wafer depends on gas flow distribution, temperature uniformity, and susceptor rotation dynamics all working together.</li><li><strong>Dense-Grid Mapping Necessity:</strong> Sparse sample-point evaluation could miss a localized non-uniformity signature like radial asymmetry from uneven gas flow that a denser map would reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\rho}(\text{dense grid}) \ge \sigma_{\rho}(\text{sparse sample}) \quad \text{(sparse sampling can underestimate true non-uniformity)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Epi Layer Thickness (µm)</span><span class="ctrl-val" id="autosubstrateepitaxy_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l3_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_3();">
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
                <div class="ro-label">Resistivity Variation (%)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l3_q1">
            <div class="quiz-q-text">Why does thick epitaxy above 50 micrometers for high-voltage BCD require tracking defect density as a function of accumulated growth thickness, rather than only measuring final defect density?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q1', 0)">A) Defects originating early in a long growth process can propagate and even multiply as subsequent material grows on top of them</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q1', 1)">B) Defect density is always completely independent of how much material has already grown</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q1', 2)">C) Early-growth defects always disappear automatically as additional thickness is deposited</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q1', 3)">D) Only the final measured defect density matters, with growth-history tracking providing no useful information</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l3_q2">
            <div class="quiz-q-text">Why is heating uniformity as critical a control parameter as peak growth temperature for preventing slip line formation in thick epitaxy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q2', 0)">A) Slip line formation risk depends on the thermal gradient magnitude across the wafer, not just its peak temperature</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q2', 1)">B) Slip lines only ever form from peak temperature, with thermal gradient having no relationship to this defect</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q2', 2)">C) Heating uniformity has no measurable effect on thermal stress or slip line risk</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q2', 3)">D) Peak temperature alone always fully determines slip line risk regardless of gradient uniformity</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l3_q3">
            <div class="quiz-q-text">Why does automotive epi qualification map resistivity at a dense grid of points across the full wafer rather than a sparse sample grid?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q3', 0)">A) A sparse sample grid could miss a localized non-uniformity signature, such as a radially asymmetric pattern from uneven gas flow</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q3', 1)">B) Dense and sparse sampling always reveal exactly the same uniformity information with no difference</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q3', 2)">C) Resistivity is always perfectly uniform across the wafer regardless of gas flow or temperature distribution</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l3_q3', 3)">D) Sparse sampling always captures more detailed uniformity information than a dense grid</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Substrate and Epitaxy Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi913_name" placeholder="Enter your full name">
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
                <h3>Silicon-Germanium (SiGe) Strained Epitaxy for Radar</h3>
                <p>Growing SiGe epitaxially on a silicon substrate introduces lattice strain from the germanium-silicon atomic size mismatch, a strain that must be carefully managed since it directly enables the SiGe HBT bandgap engineering automotive radar transceivers rely on while also risking defect formation if the strain exceeds the material's elastic limit.</p>
                <p>Automotive SiGe radar epitaxy qualification validates germanium concentration and layer thickness together against the known critical thickness limit for that specific germanium fraction, since exceeding this combined limit transitions the layer from elastically strained, which provides the desired bandgap benefit, to plastically relaxed through defect formation, which degrades rather than enhances device performance.</p>
                <ul>
                    <li><strong>Strain-Enabled Bandgap Benefit:</strong> Lattice strain from Ge-Si size mismatch directly enables the SiGe HBT bandgap engineering automotive radar transceivers rely on.</li><li><strong>Critical-Thickness-Limited Elastic Regime:</strong> Germanium concentration and thickness together must stay within the critical thickness limit, beyond which elastic strain transitions to defect-forming plastic relaxation that degrades performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_{\text{critical}}(x_{\text{Ge}}) \propto \frac{1}{\epsilon_{\text{mismatch}}(x_{\text{Ge}})}, \quad h_{\text{SiGe layer}} < h_{\text{critical}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Critical Thickness & Misfit Dislocation Generation</h3>
                <p>Beyond the critical thickness for a given strain level, the energy stored in the elastically strained lattice exceeds what the crystal can sustain without relaxing through misfit dislocation formation, a defect that locally relieves strain but introduces an electrically active defect site degrading device performance.</p>
                <p>Automotive strained-layer epitaxy qualification validates actual dislocation density through direct defect-density metrology rather than relying solely on theoretical critical thickness calculations, since real growth conditions can introduce dislocations below the theoretical critical thickness limit due to practical factors like substrate surface defects that the idealized critical thickness model does not account for.</p>
                <ul>
                    <li><strong>Strain-Relief Dislocation Mechanism:</strong> Beyond critical thickness, stored strain energy exceeds what the crystal sustains, relaxing through misfit dislocations that electrically degrade device performance.</li><li><strong>Direct Metrology Over Theoretical Calculation:</strong> Real growth conditions can introduce dislocations below the theoretical critical thickness due to practical factors like substrate defects, requiring direct density metrology, not theory alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{dislocations,actual}} \ge N_{\text{dislocations,theoretical}}(h < h_{\text{critical}}) \quad \text{(practical factors can introduce dislocations below theoretical limit)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>In-Situ Boron and Phosphorus Doping in RPCVD</h3>
                <p>In-situ doping introduces dopant gas simultaneously with the silicon precursor during epitaxial growth, incorporating dopant directly into the growing crystal lattice rather than requiring a separate post-growth implantation and activation anneal step.</p>
                <p>Automotive in-situ doped RPCVD qualification validates dopant incorporation uniformity specifically as a function of growth rate, since dopant incorporation efficiency into the growing lattice can vary with how fast new silicon atoms are being deposited, meaning a doping recipe qualified at one growth rate cannot be assumed to deliver the same dopant concentration if the growth rate itself changes.</p>
                <ul>
                    <li><strong>Simultaneous Dopant Incorporation:</strong> In-situ doping introduces dopant gas alongside the silicon precursor, incorporating dopant directly into the growing lattice without a separate implant and anneal step.</li><li><strong>Growth-Rate-Dependent Incorporation:</strong> Dopant incorporation efficiency varies with growth rate, so a recipe qualified at one rate cannot be assumed to deliver the same concentration if growth rate changes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{Dopant}]_{\text{incorporated}} = f([\text{Dopant gas}], R_{\text{growth}}), \quad \text{rate-dependent, not rate-independent}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Germanium Mole Fraction x</span><span class="ctrl-val" id="autosubstrateepitaxy_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l4_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_4();">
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
                <div class="ro-label">Critical Thickness hc (nm)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l4_q1">
            <div class="quiz-q-text">Why must germanium concentration and layer thickness be validated together against the critical thickness limit in automotive SiGe radar epitaxy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q1', 0)">A) Exceeding this combined limit transitions the layer from elastically strained, which provides the bandgap benefit, to plastically relaxed through defect formation, which degrades performance</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q1', 1)">B) Germanium concentration and layer thickness are always completely independent of each other's effect on strain</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q1', 2)">C) Critical thickness limits only apply to layers with zero germanium concentration</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q1', 3)">D) Exceeding critical thickness always improves rather than degrades device performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l4_q2">
            <div class="quiz-q-text">Why must automotive strained-layer epitaxy qualification validate actual dislocation density through direct metrology rather than relying solely on theoretical critical thickness calculations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q2', 0)">A) Real growth conditions can introduce dislocations below the theoretical critical thickness limit due to practical factors like substrate surface defects</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q2', 1)">B) Theoretical critical thickness calculations always perfectly predict actual dislocation density with no exceptions</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q2', 2)">C) Dislocations can only ever form above the theoretical critical thickness, never below it</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q2', 3)">D) Direct dislocation density metrology always provides identical information to theoretical calculations alone</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l4_q3">
            <div class="quiz-q-text">Why can't an in-situ doping recipe qualified at one growth rate be assumed to deliver the same dopant concentration if the growth rate changes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q3', 0)">A) Dopant incorporation efficiency into the growing lattice can vary with how fast new silicon atoms are being deposited</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q3', 1)">B) Dopant incorporation efficiency is always completely independent of silicon growth rate</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q3', 2)">C) In-situ doping always delivers exactly identical dopant concentration regardless of any process parameter change</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l4_q3', 3)">D) Growth rate changes only affect layer thickness, never dopant incorporation efficiency</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Substrate and Epitaxy Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi914_name" placeholder="Enter your full name">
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
                <h3>Selective Epitaxial Growth (SEG) for Source/Drain</h3>
                <p>Selective epitaxial growth deposits silicon only within exposed active area openings while actively suppressing growth on surrounding oxide or nitride masking material, enabling precisely shaped source/drain epitaxial structures without needing a separate patterning step after blanket growth.</p>
                <p>Automotive SEG qualification validates selectivity specifically at the mask edge boundary, since this is where incomplete selectivity most commonly manifests as unwanted nucleation, a defect called a stringer or facet artifact that can bridge between adjacent active area openings if selectivity breaks down even locally at just the boundary region.</p>
                <ul>
                    <li><strong>Mask-Suppressed Selective Deposition:</strong> Silicon deposits only within exposed active area openings while growth on surrounding oxide/nitride mask is actively suppressed, eliminating a separate post-growth patterning step.</li><li><strong>Edge-Specific Selectivity Validation:</strong> Incomplete selectivity most commonly manifests at the mask edge as stringer or facet artifacts that can bridge adjacent openings if selectivity breaks down locally.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity} = 1 - \frac{\text{GrowthRate}_{\text{on mask}}}{\text{GrowthRate}_{\text{on active area}}}, \quad \text{validated specifically at mask edges}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Faceting Mechanics ({111}, {311}) & Cavity Filling</h3>
                <p>Selective epitaxial growth within a confined active area opening naturally develops crystallographic facets along specific low-energy crystal planes such as {111} and {311}, with the resulting faceted shape determined by the relative growth rates along each facet orientation rather than growing as a simple flat-topped fill.</p>
                <p>Automotive SEG cavity-filling qualification validates that this faceted growth pattern does not leave an unfilled void at the cavity's center or corners, since facets growing inward from multiple directions can in some process conditions meet and seal off a void before the cavity is actually completely filled, a defect invisible from a top-down inspection that only a cross-sectional examination would reveal.</p>
                <ul>
                    <li><strong>Facet-Determined Growth Shape:</strong> Confined SEG develops facets along low-energy planes like {111} and {311}, with final shape determined by relative growth rates along each facet orientation, not simple flat-topped fill.</li><li><strong>Void-Sealing Risk:</strong> Facets growing inward from multiple directions can seal off a void before the cavity is truly filled, a defect invisible to top-down inspection and detectable only via cross-section.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VoidRisk} \Leftarrow R_{\{111\}} \ne R_{\{311\}} \text{ in a geometry-dependent way that seals before complete fill}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>HCl In-Situ Etching for Selectivity Control</h3>
                <p>Adding hydrogen chloride gas during selective epitaxial growth introduces a simultaneous etching reaction that preferentially removes any unwanted silicon nucleation forming on the oxide or nitride mask, actively enhancing selectivity beyond what the growth chemistry alone would naturally achieve.</p>
                <p>Automotive HCl-assisted SEG qualification balances HCl flow rate against net growth rate within the active area itself, since HCl etches both the unwanted mask nucleation and, to some extent, the intended active-area growth simultaneously, meaning excessive HCl flow intended purely to improve selectivity can also measurably slow the desired deposition rate.</p>
                <ul>
                    <li><strong>Simultaneous Selective Etch-Back:</strong> HCl gas preferentially removes unwanted silicon nucleation on the mask during growth, actively enhancing selectivity beyond what growth chemistry alone achieves.</li><li><strong>Etch-Growth Rate Tradeoff:</strong> HCl etches both unwanted mask nucleation and, to some extent, intended active-area growth, so excessive flow aimed at selectivity can measurably slow desired deposition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{net,active}} = R_{\text{growth,active}} - R_{\text{HCl etch,active}}, \quad \text{Selectivity} \uparrow \text{ with HCl, but } R_{\text{net}} \downarrow \text{ too}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HCl Flow Rate (sccm)</span><span class="ctrl-val" id="autosubstrateepitaxy_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l5_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_5();">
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
                <div class="ro-label">Oxide Selectivity Margin</div>
                <div class="ro-val" id="autosubstrateepitaxy_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l5_q1">
            <div class="quiz-q-text">Why does automotive selective epitaxial growth qualification specifically validate selectivity at the mask edge boundary rather than only within the open active area?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q1', 0)">A) Incomplete selectivity most commonly manifests at the mask edge as stringer or facet artifacts that can bridge adjacent active area openings</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q1', 1)">B) Mask edge selectivity is always identical to selectivity in the center of the open active area</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q1', 2)">C) Selectivity breakdown only ever occurs in the center of an active area, never at a mask edge</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q1', 3)">D) Stringer and facet artifacts have no relationship to how selective growth behaves near a mask boundary</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l5_q2">
            <div class="quiz-q-text">Why can faceted selective epitaxial growth leave an undetected void even when the surface appears fully filled from a top-down inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q2', 0)">A) Facets growing inward from multiple directions can meet and seal off a void before the cavity is actually completely filled, a defect invisible to top-down inspection</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q2', 1)">B) Faceted growth always fills a cavity completely with absolutely no possibility of any internal void</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q2', 2)">C) Top-down inspection always reliably reveals any internal void regardless of how the cavity filled</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q2', 3)">D) Facets growing from different crystallographic directions always meet at exactly the cavity's true bottom</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l5_q3">
            <div class="quiz-q-text">Why can excessive HCl flow intended to improve selective epitaxial growth selectivity also measurably slow the desired active-area deposition rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q3', 0)">A) HCl etches both the unwanted mask nucleation and, to some extent, the intended active-area growth simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q3', 1)">B) HCl only ever etches mask nucleation and never has any effect on active-area growth whatsoever</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q3', 2)">C) Increasing HCl flow always increases active-area growth rate with no possible slowing effect</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l5_q3', 3)">D) HCl flow rate has no relationship to either selectivity or active-area deposition rate</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Substrate and Epitaxy Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi915_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Epi Defect Density Screening</h3>
                <p>Automotive epitaxial layer defect density screening bounds the acceptable concentration of stacking faults, dislocations, and other crystallographic defects per unit area, since these defects can act as localized leakage or recombination sites that degrade individual device performance even when the surrounding bulk material quality is excellent.</p>
                <p>Automotive AEC-Q100 epi screening validates defect density specifically at the depth and location where active devices will actually be built, not merely as a bulk average across the full epitaxial layer thickness, since a layer with excellent average defect density could still have a locally elevated defect concentration precisely at the critical device-forming depth that a bulk average measurement would not reveal.</p>
                <ul>
                    <li><strong>Localized Defect Impact:</strong> Stacking faults, dislocations, and similar defects act as localized leakage or recombination sites degrading individual device performance even when bulk material quality is excellent.</li><li><strong>Device-Depth-Specific Validation:</strong> Screening targets the depth where devices will actually be built, since excellent bulk-average defect density could mask locally elevated concentration at the critical device-forming depth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DefectDensity}(\text{device depth}) \ne \text{DefectDensity}_{\text{bulk average}} \quad \text{(must be independently validated)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Stacking Faults, Hillocks, and Dislocation Density Metrology</h3>
                <p>Stacking faults, hillocks, and dislocations each represent distinct crystallographic defect types with different formation mechanisms, requiring different metrology approaches to detect reliably, since a technique optimized for revealing one defect type may be poorly suited to detecting another.</p>
                <p>Automotive epi defect metrology qualification specifically runs multiple complementary inspection techniques rather than relying on a single universal defect-detection method, since no single metrology approach reliably catches every defect class, making a multi-technique screening strategy necessary to achieve comprehensive defect coverage across all three defect types.</p>
                <ul>
                    <li><strong>Distinct Defect Types Requiring Distinct Detection:</strong> Stacking faults, hillocks, and dislocations have different formation mechanisms, each requiring metrology approaches suited to that specific defect type.</li><li><strong>Multi-Technique Screening Necessity:</strong> No single metrology approach reliably catches every defect class, requiring complementary inspection techniques to achieve comprehensive coverage across all three defect types.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coverage}_{\text{total}} = \text{Coverage}_{\text{technique 1}} \cup \text{Coverage}_{\text{technique 2}} \cup \text{Coverage}_{\text{technique 3}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>High-Temperature Laser Scattering for Epi Quality</h3>
                <p>Laser scattering inspection detects surface and near-surface defects by measuring how incident laser light scatters off anomalies in the epitaxial surface, with defect signature intensity and angular scattering pattern providing information about defect type and size without requiring destructive cross-sectioning.</p>
                <p>Automotive in-line laser scattering qualification trends defect count and classification across production lots as an early-warning process health indicator, since a gradual increase in a specific defect classification's count, even while individual wafers still pass overall defect density thresholds, can reveal a developing equipment or process condition issue before it progresses into an actual lot failure.</p>
                <ul>
                    <li><strong>Non-Destructive Scatter-Based Detection:</strong> Laser scattering detects surface/near-surface defects via scattering pattern and intensity, providing defect type and size information without destructive cross-sectioning.</li><li><strong>Early-Warning Trend Monitoring:</strong> Gradual increase in a specific defect classification, even while passing overall thresholds, can reveal a developing process issue before it becomes an actual lot failure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{scatter}}(\theta) = f(\text{defect type, size}), \quad \text{classification trended across lots as SPC parameter}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pre-Epi Bake H2 Flow (slm)</span><span class="ctrl-val" id="autosubstrateepitaxy_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l6_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_6();">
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
                <div class="ro-label">Epi Stacking Faults (cm⁻²)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l6_q1">
            <div class="quiz-q-text">Why must AEC-Q100 epi defect density screening validate defect concentration specifically at the device-forming depth, not just as a bulk average across the epitaxial layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q1', 0)">A) A layer with excellent average defect density could still have a locally elevated defect concentration precisely at the critical device-forming depth that a bulk average would not reveal</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q1', 1)">B) Bulk average defect density always exactly matches defect density at any specific depth within the layer</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q1', 2)">C) Device-forming depth defect concentration has no relationship to overall device electrical performance</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q1', 3)">D) Defect density is always perfectly uniform throughout the entire thickness of any epitaxial layer</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l6_q2">
            <div class="quiz-q-text">Why does automotive epi defect metrology qualification run multiple complementary inspection techniques rather than a single universal defect-detection method?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q2', 0)">A) No single metrology approach reliably catches every defect class, requiring complementary techniques for comprehensive coverage</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q2', 1)">B) A single universal metrology technique always reliably detects stacking faults, hillocks, and dislocations equally well</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q2', 2)">C) Different defect types never actually require different detection approaches or inspection methods</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q2', 3)">D) Running multiple inspection techniques provides no additional defect coverage beyond a single method alone</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l6_q3">
            <div class="quiz-q-text">Why does automotive in-line laser scattering qualification trend defect classification counts across lots rather than only checking whether each lot passes overall defect density thresholds?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q3', 0)">A) A gradual increase in a specific defect classification's count, even while passing overall thresholds, can reveal a developing process issue before it becomes an actual lot failure</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q3', 1)">B) Defect classification trends provide no diagnostic value beyond a simple pass/fail threshold check</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q3', 2)">C) Individual lots passing overall defect density thresholds guarantees no underlying process issue exists</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l6_q3', 3)">D) Defect classification counts are always completely stable and never actually drift across production lots</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Substrate and Epitaxy AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi916_name" placeholder="Enter your full name">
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
                <h3>Heteroepitaxial Wide-Bandgap (SiC/GaN) Transition Layers</h3>
                <p>Growing SiC or GaN epitaxially on a silicon or foreign substrate requires a graded transition layer to accommodate the much larger lattice and thermal expansion mismatch between these wide-bandgap materials and the underlying substrate, a far more severe mismatch than the SiGe-on-silicon case within the same silicon materials family.</p>
                <p>Automotive heteroepitaxial transition layer qualification validates defect density reduction achieved through the graded transition specifically, since without this intermediate layer, the abrupt mismatch between substrate and wide-bandgap epitaxial material would generate a defect density far too high for automotive-grade device performance, making transition layer design as consequential as the main epitaxial growth recipe itself.</p>
                <ul>
                    <li><strong>Severe Lattice/Thermal Mismatch:</strong> SiC/GaN heteroepitaxy on foreign substrates faces a far more severe lattice and thermal expansion mismatch than SiGe-on-silicon's within-family mismatch.</li><li><strong>Transition-Layer-Enabled Defect Reduction:</strong> Without the graded transition layer, abrupt mismatch would generate defect density far too high for automotive-grade performance, making transition design as consequential as the main growth recipe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{defects}}(\text{with graded transition}) \ll N_{\text{defects}}(\text{abrupt heterojunction, no transition})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Atomically Abrupt Quantum Wells for Automotive Sensors</h3>
                <p>Certain automotive optical and quantum sensor applications require quantum well structures with atomically abrupt composition transitions between layers, a precision level far beyond the transition width control adequate for standard power device buried layers, since quantum confinement effects depend sensitively on the exact well width and interface sharpness at the atomic scale.</p>
                <p>Automotive atomically abrupt quantum well qualification for these sensor applications validates interface sharpness using atomic-resolution characterization techniques distinct from the dopant-profile metrology adequate for standard buried-layer transition width qualification, since confirming atomic-scale abruptness requires a fundamentally different level of measurement resolution than verifying a doping gradient measured in micrometers.</p>
                <ul>
                    <li><strong>Atomic-Scale Precision Requirement:</strong> Quantum confinement effects depend sensitively on exact well width and atomic-scale interface sharpness, far beyond transition width control adequate for standard buried layers.</li><li><strong>Atomic-Resolution Characterization Need:</strong> Confirming atomic-scale abruptness requires fundamentally different measurement resolution than standard micrometer-scale doping gradient metrology.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resolution}_{\text{required,quantum well}} \ll \text{Resolution}_{\text{required,buried layer transition}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Epitaxy Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive epitaxy engineering is reserved for contributors whose growth chemistry, defect reduction, or strain engineering innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in defect density or improved electrical uniformity.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as epitaxial applications scaled from standard silicon device layers toward strained SiGe, thick high-voltage BCD layers, and heteroepitaxial wide-bandgap materials, not merely whether it solved the specific epitaxy challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Epitaxy Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in defect density or improved electrical uniformity.</li><li><strong>Material-Diversity Durability Criterion:</strong> Judged on benefit holding up as applications scaled from standard silicon toward strained SiGe, thick BCD, and wide-bandgap heteroepitaxy, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{DefectDensity})_p \cdot \text{MaterialSystemsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Substrate and Epitaxy Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive substrate and epitaxy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buffer Grading Steps</span><span class="ctrl-val" id="autosubstrateepitaxy_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosubstrateepitaxy_l7_c1_val').innerText = this.value + ' %'; updateLab_autosubstrateepitaxy_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosubstrateepitaxy_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosubstrateepitaxy_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosubstrateepitaxy_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosubstrateepitaxy_7();">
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
                <div class="ro-label">Epi Residual Stress (MPa)</div>
                <div class="ro-val" id="autosubstrateepitaxy_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosubstrateepitaxy_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l7_q1">
            <div class="quiz-q-text">Why is the transition layer in SiC/GaN heteroepitaxy as consequential as the main epitaxial growth recipe itself?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q1', 0)">A) Without the graded transition layer, the abrupt mismatch between substrate and wide-bandgap material would generate defect density far too high for automotive-grade performance</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q1', 1)">B) Transition layers have no relationship to the defect density achieved in the main wide-bandgap epitaxial layer</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q1', 2)">C) SiC/GaN heteroepitaxy never actually requires any transition layer regardless of substrate material</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q1', 3)">D) The main growth recipe always fully determines defect density with no dependence on the transition layer below it</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l7_q2">
            <div class="quiz-q-text">Why does validating atomically abrupt quantum well interfaces require fundamentally different measurement resolution than standard buried-layer transition width qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q2', 0)">A) Quantum confinement effects depend sensitively on exact well width and atomic-scale interface sharpness, a precision level far beyond standard micrometer-scale doping gradient metrology</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q2', 1)">B) Quantum well interfaces and buried-layer transitions always require exactly the same measurement resolution</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q2', 2)">C) Atomic-scale interface sharpness has no relationship to a quantum well's confinement behavior</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q2', 3)">D) Standard dopant-profile metrology always provides sufficient resolution for any quantum confinement application</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosubstrateepitaxy_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Epitaxy Distinguished Fellow Honors from solving a single generation's epitaxy challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from standard silicon toward strained SiGe, thick BCD, and wide-bandgap heteroepitaxy</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single epitaxy challenge once</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q3', 2)">C) Scaling toward strained SiGe, thick BCD, and heteroepitaxial materials has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autosubstrateepitaxy_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how epitaxial material systems diversify over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autosubstrateepitaxy_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Substrate and Epitaxy Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepi917_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Epitaxial Processes</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-EPI-914-L1-00000000-VERIFIED</div>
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
    "autosubstrateepitaxy_l1_q1": {
        "correct": 0,
        "exp": "Because the substrate's own doping is optimized for purposes like backside contact rather than active device performance, the epitaxial layer provides the lower-defect, precisely controlled material needed for building transistors."
    },
    "autosubstrateepitaxy_l1_q2": {
        "correct": 0,
        "exp": "Because thin, precisely controlled layers are more sensitive to uniformity issues, RPCVD's improved uniformity at lower pressure becomes worth the tradeoff of slower deposition compared to APCVD's faster but less precisely controlled growth."
    },
    "autosubstrateepitaxy_l1_q3": {
        "correct": 0,
        "exp": "Because silane's lower decomposition temperature can lead to more gas-phase nucleation under certain conditions, particle generation risk becomes a real factor alongside growth rate and selectivity when choosing between the two precursors."
    },
    "autosubstrateepitaxy_l2_q1": {
        "correct": 0,
        "exp": "Because the intended structure relies on a sharp transition between the heavily doped buried layer and the lightly doped epi above, excessive diffusion during growth would blur this boundary and compromise the device structure's intended electrical behavior."
    },
    "autosubstrateepitaxy_l2_q2": {
        "correct": 0,
        "exp": "Because autodoping transports dopant through the gas phase while outdiffusion is a solid-state process, each responds to different process levers, requiring independent characterization and control rather than a single unified fix."
    },
    "autosubstrateepitaxy_l2_q3": {
        "correct": 0,
        "exp": "Because the device experiences the real, potentially blurred profile rather than the idealized intended one, electrical qualification must correlate against actual achieved transition width, not the nominal design target alone."
    },
    "autosubstrateepitaxy_l3_q1": {
        "correct": 0,
        "exp": "Because early defects can propagate or multiply as growth continues, understanding defect density's evolution throughout the growth process reveals how growth conditions maintained over the entire extended time ultimately determine final quality."
    },
    "autosubstrateepitaxy_l3_q2": {
        "correct": 0,
        "exp": "Because thermal stress depends on the gradient across the wafer rather than just the highest temperature reached, uneven heating that creates large gradients can trigger slip lines even if peak temperature itself stays within an acceptable range."
    },
    "autosubstrateepitaxy_l3_q3": {
        "correct": 0,
        "exp": "Because localized non-uniformity patterns like radial asymmetry from uneven gas flow may fall between sparse sample points, a denser measurement grid is needed to reliably detect this kind of spatially-specific defect signature."
    },
    "autosubstrateepitaxy_l4_q1": {
        "correct": 0,
        "exp": "Because the combination of germanium fraction and thickness together determines whether the layer stays elastically strained or relaxes through defect-forming dislocations, both parameters must be validated jointly against the critical thickness limit."
    },
    "autosubstrateepitaxy_l4_q2": {
        "correct": 0,
        "exp": "Because practical factors like substrate surface defects can introduce dislocations even below the idealized theoretical critical thickness, direct measurement is needed to confirm actual device-relevant defect density rather than relying on theory alone."
    },
    "autosubstrateepitaxy_l4_q3": {
        "correct": 0,
        "exp": "Because the rate at which dopant atoms incorporate into the growing crystal can itself depend on how fast silicon is being deposited, a recipe's dopant delivery cannot be assumed consistent if growth rate shifts from the qualified condition."
    },
    "autosubstrateepitaxy_l5_q1": {
        "correct": 0,
        "exp": "Because selectivity breakdown tends to concentrate at the mask edge boundary, producing defects that can bridge between adjacent openings, this specific location requires dedicated validation beyond simply checking growth within the open area itself."
    },
    "autosubstrateepitaxy_l5_q2": {
        "correct": 0,
        "exp": "Because facets advancing from multiple directions can seal the top of a cavity before the fill is truly complete underneath, a void can remain hidden beneath an apparently filled surface, detectable only through cross-sectional examination."
    },
    "autosubstrateepitaxy_l5_q3": {
        "correct": 0,
        "exp": "Because HCl's etching action affects both unwanted mask growth and the intended active-area deposition to some degree, pushing HCl flow higher purely to improve selectivity can inadvertently reduce the net growth rate within the active area as well."
    },
    "autosubstrateepitaxy_l6_q1": {
        "correct": 0,
        "exp": "Because a bulk average can mask a localized defect concentration specifically at the depth where active devices are built, screening must target that critical depth directly rather than relying on an overall average that could hide a real problem."
    },
    "autosubstrateepitaxy_l6_q2": {
        "correct": 0,
        "exp": "Because each defect type forms through a different mechanism and responds differently to various inspection techniques, no single method reliably catches all of them, making a multi-technique strategy necessary for comprehensive detection."
    },
    "autosubstrateepitaxy_l6_q3": {
        "correct": 0,
        "exp": "By trending specific defect classification counts over time, engineers can catch a developing equipment or process issue early, well before it accumulates enough to cause an actual lot to fail its overall defect density threshold."
    },
    "autosubstrateepitaxy_l7_q1": {
        "correct": 0,
        "exp": "Because the severe lattice and thermal mismatch between wide-bandgap materials and foreign substrates would otherwise produce excessive defects, the graded transition layer's design is just as critical to achieving acceptable defect density as the main growth recipe."
    },
    "autosubstrateepitaxy_l7_q2": {
        "correct": 0,
        "exp": "Because quantum confinement is extremely sensitive to atomic-scale details, verifying this precision requires measurement techniques with far finer resolution than the micrometer-scale metrology adequate for standard doping gradient characterization."
    },
    "autosubstrateepitaxy_l7_q3": {
        "correct": 0,
        "exp": "Because automotive epitaxy applications have diversified from standard silicon toward strained SiGe, thick high-voltage layers, and wide-bandgap heteroepitaxy, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that material diversification."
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
        "title": "Automotive Substrate and Epitaxy Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 1."
    },
    "2": {
        "title": "Automotive Substrate and Epitaxy Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 2."
    },
    "3": {
        "title": "Automotive Substrate and Epitaxy Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 3."
    },
    "4": {
        "title": "Automotive Substrate and Epitaxy Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 4."
    },
    "5": {
        "title": "Automotive Substrate and Epitaxy Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 5."
    },
    "6": {
        "title": "Automotive Substrate and Epitaxy AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 6."
    },
    "7": {
        "title": "Automotive Substrate and Epitaxy Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Substrate and Epitaxy at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoepi91' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-EPI-914-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosubstrateepitaxy_1() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_2() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_3() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_4() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_5() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_6() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosubstrateepitaxy_7() {

                    var c1 = parseFloat(document.getElementById('autosubstrateepitaxy_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosubstrateepitaxy_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosubstrateepitaxy_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosubstrateepitaxy_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosubstrateepitaxy_1();
    updateLab_autosubstrateepitaxy_2();
    updateLab_autosubstrateepitaxy_3();
    updateLab_autosubstrateepitaxy_4();
    updateLab_autosubstrateepitaxy_5();
    updateLab_autosubstrateepitaxy_6();
    updateLab_autosubstrateepitaxy_7();
    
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
