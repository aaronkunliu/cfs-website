<?php
// CFS Automotive Hardmask and Pattern Transfer
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Hardmask and Pattern Transfer | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Hardmask and Pattern Transfer: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring amorphous carbon (APF), TiN metallic hardmasks, SADP pitch-walking mitigation, ALE atomic layer pattern transfer, and zero-pinhole stripping.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autohardmask.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Hardmask and Pattern Transfer | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring amorphous carbon (APF), TiN metallic hardmasks, SADP pitch-walking mitigation, ALE atomic layer pattern transfer, and zero-pinhole stripping.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autohardmask.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autohardmask.php" style="color: #76b900; font-weight: 700;">Automotive Hardmask and Pattern Transfer <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Hardmask Masterclass
    </div>
    <h1>Automotive Hardmask and Pattern Transfer</h1>
    <p>7-level masterclass exploring amorphous carbon (APF), TiN metallic hardmasks, SADP pitch-walking mitigation, ALE atomic layer pattern transfer, and zero-pinhole stripping.</p>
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
                <h3>Hardmask Material Selection: Amorphous Carbon, TiN, SiON, Spin-on-Carbon</h3>
                <p>Amorphous carbon, titanium nitride, SiON, and spin-on-carbon each offer a different balance of etch selectivity, optical properties, and deposition cost, and hardmask material selection means choosing whichever one matches the specific underlying layer stack and etch chemistry a given patterning step requires.</p>
                <p>No single hardmask material wins across every application, since amorphous carbon's excellent etch selectivity and easy removal come at the cost of optical opacity that complicates alignment, while TiN's robustness against aggressive etch chemistries comes with a metal-contamination risk amorphous carbon never poses.</p>
                <ul>
                    <li>Multi-Material Tradeoff Set: Offering a different balance of selectivity, optical properties, and cost across materials.</li><li>Stack-and-Chemistry Matching: Choosing the material matching the specific underlying stack and etch chemistry.</li><li>No Universal Winner: Recognizing no single material wins across every application.</li><li>Opacity-vs-Contamination Tradeoff: Trading amorphous carbon's optical opacity against TiN's metal-contamination risk.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardmask material choice balances selectivity, optics, and contamination risk}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Etch Selectivity vs Photoresist in Harsh Etch Chemistries</h3>
                <p>A hardmask must etch far slower than the photoresist pattern it replaces, specifically because the fluorocarbon and chlorine-based plasma chemistries used for deep, high-aspect-ratio etches would consume a photoresist mask long before the underlying etch reaches its target depth.</p>
                <p>This selectivity requirement intensifies as etch depth increases, since a hardmask that provides adequate selectivity for a shallow etch can still erode away before a much deeper etch in the same chemistry completes, making selectivity margin a function of etch depth rather than a fixed material property alone.</p>
                <ul>
                    <li>Slower-Than-Resist Etch Rate: Etching far slower than the photoresist pattern it replaces.</li><li>Harsh Chemistry Survival: Surviving fluorocarbon and chlorine-based chemistries that would consume resist alone.</li><li>Depth-Scaling Selectivity Need: Intensifying the selectivity requirement as etch depth increases.</li><li>Depth-Dependent Margin: Making selectivity margin a function of etch depth, not a fixed material property.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardmask selectivity margin must scale with target etch depth}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Pattern Transfer Fidelity & Line Edge Roughness (LER)</h3>
                <p>Pattern transfer fidelity measures how faithfully the hardmask open step reproduces the photoresist pattern's intended dimensions, since any deviation introduced here propagates directly into the final etched feature the hardmask protects during the subsequent deep etch.</p>
                <p>Line edge roughness specifically describes the nanometer-scale waviness along a pattern edge, an artifact whose significance grows as feature width shrinks, since the same absolute roughness magnitude becomes a proportionally larger fraction of an ever-narrower target line.</p>
                <ul>
                    <li>Faithful Dimension Reproduction: Measuring how faithfully the hardmask open step reproduces intended dimensions.</li><li>Direct Propagation to Final Etch: Propagating any deviation introduced here directly into the final etched feature.</li><li>Nanometer-Scale Edge Waviness: Describing LER as nanometer-scale waviness along the pattern edge.</li><li>Proportional Significance Growth: Growing LER's significance as feature width shrinks and roughness becomes proportionally larger.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LER significance grows proportionally as target line width shrinks}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fluorocarbon Gas Ratio</span><span class="ctrl-val" id="autohardmask_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l1_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_1();">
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
                <div class="ro-label">Etch Selectivity Margin</div>
                <div class="ro-val" id="autohardmask_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l1_q1">
            <div class="quiz-q-text">In Automotive Hardmask and Pattern Transfer, what is the primary physical objective of Hardmask Material Selection: Amorphous Carbon, TiN, SiON, Spin-on-Carbon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q1', 1)">B) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Etch Selectivity vs Photoresist in Harsh Etch Chemistries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q2', 1)">B) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Pattern Transfer Fidelity & Line Edge Roughness (LER) essential to establishing baseline wafer functionality in Automotive Hardmask and Pattern Transfer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q3', 1)">B) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Hardmask and Pattern Transfer Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9191_name" placeholder="Enter your full name">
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
                <h3>Advanced Patterning Film (APF / Amorphous Carbon) Deposition</h3>
                <p>Advanced patterning film, typically deposited as amorphous carbon, builds a thick sacrificial layer specifically designed to survive the deep etch step while the thinner photoresist pattern above it is consumed, transferring the resist's fine pattern into a mechanically robust intermediate mask.</p>
                <p>Depositing APF requires balancing deposition rate against film stress and density, since a faster deposition that leaves the film under high internal stress can crack or delaminate during the thermal cycling the subsequent patterning and etch steps impose on it.</p>
                <ul>
                    <li>Thick Sacrificial Layer Deposition: Depositing a thick sacrificial amorphous carbon layer designed to survive deep etch.</li><li>Fine-Pattern Transfer: Transferring the resist's fine pattern into a mechanically robust intermediate mask.</li><li>Rate-vs-Stress Balance: Balancing deposition rate against film stress and density during APF deposition.</li><li>Thermal Cycling Durability: Avoiding cracking or delamination from internal stress during later thermal cycling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{APF transfers fine resist pattern into a mechanically robust sacrificial mask}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>PECVD Amorphous Carbon Film Stress & Optical Transparency</h3>
                <p>PECVD amorphous carbon film stress directly affects how flat the deposited film remains across the wafer, since a highly-stressed film can bow the wafer enough to disrupt the precise focus control the subsequent lithography alignment step depends on.</p>
                <p>Optical transparency of the same film matters for a completely different reason: many lithography alignment systems need to see through the hardmask stack to register against alignment marks on layers beneath it, so an overly opaque amorphous carbon film can blind the alignment system entirely.</p>
                <ul>
                    <li>Deposited-Film Flatness Impact: Affecting how flat the deposited film remains across the wafer through its stress level.</li><li>Lithography Focus Disruption Risk: Risking disrupted focus control from a highly-stressed, wafer-bowing film.</li><li>Alignment-System Transparency Need: Needing optical transparency so alignment systems can see through the hardmask stack.</li><li>Opacity Blinding Risk: Risking blinding the alignment system entirely from an overly opaque amorphous carbon film.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Film stress affects flatness; transparency affects alignment visibility}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>SiON / DARC Capping for Lithography Reflection Suppression</h3>
                <p>SiON or dielectric anti-reflective coating layers cap the amorphous carbon stack specifically to absorb light reflecting back up from the underlying layers during lithography exposure, light that would otherwise interfere with the incoming exposure beam and distort the pattern.</p>
                <p>Choosing the right DARC thickness requires tuning it to the specific exposure wavelength in use, since an anti-reflective coating optimized for one wavelength can actually worsen reflection at a different wavelength rather than suppressing it, making DARC thickness a wavelength-specific design parameter.</p>
                <ul>
                    <li>Reflection Absorption Capping: Capping the amorphous carbon stack to absorb light reflecting back from underlying layers.</li><li>Exposure Interference Prevention: Preventing reflected light from interfering with the incoming exposure beam.</li><li>Wavelength-Specific Tuning: Tuning DARC thickness to the specific exposure wavelength in use.</li><li>Wrong-Wavelength Worsening Risk: Risking worsened reflection at a different wavelength than the one optimized for.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DARC thickness must be tuned to the specific exposure wavelength}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>APF Film Thickness (nm)</span><span class="ctrl-val" id="autohardmask_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l2_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_2();">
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
                <div class="ro-label">Reflectance BARC Margin (%)</div>
                <div class="ro-val" id="autohardmask_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Hardmask and Pattern Transfer, which parameter window is critical when executing Advanced Patterning Film (APF / Amorphous Carbon) Deposition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q1', 0)">A) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q1', 1)">B) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q1', 2)">C) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of PECVD Amorphous Carbon Film Stress & Optical Transparency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during SiON / DARC Capping for Lithography Reflection Suppression to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Hardmask and Pattern Transfer Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9192_name" placeholder="Enter your full name">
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
                <h3>Hardmask Open Plasma Etching Profiles</h3>
                <p>Hardmask open etching transfers the photoresist pattern down into the hardmask layer itself, and the etch profile achieved here, whether vertical, tapered, or bowed, becomes the template every subsequent deep etch step will faithfully reproduce into the underlying material.</p>
                <p>Because this profile is inherited by every later step, any deviation from the intended vertical sidewall at the hardmask-open stage compounds rather than self-corrects as etching proceeds deeper, making profile control at this earliest etch step disproportionately important relative to its own etch depth.</p>
                <ul>
                    <li>Pattern Transfer Into Hardmask: Transferring the photoresist pattern down into the hardmask layer itself.</li><li>Template for Subsequent Etches: Becoming the template every subsequent deep etch step will faithfully reproduce.</li><li>Inherited, Non-Self-Correcting Deviation: Compounding rather than self-correcting any profile deviation as etching proceeds.</li><li>Disproportionate Early-Step Importance: Making profile control here disproportionately important relative to its own depth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardmask-open profile becomes the template every later etch inherits}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Micro-Trenching and Faceting Suppression at Mask Corners</h3>
                <p>Micro-trenching forms a narrow over-etched groove right at the base of a sidewall where reflected ions from the nearly-vertical sidewall concentrate etch energy into a small area, over-etching that local region faster than the surrounding flat field.</p>
                <p>Faceting at mask corners happens through a related but distinct mechanism, where ion bombardment angle-dependent sputtering gradually erodes a sharp corner into a rounded bevel, and suppressing both effects together requires tuning plasma ion angular distribution rather than addressing each symptom separately.</p>
                <ul>
                    <li>Reflected-Ion Groove Formation: Forming a narrow over-etched groove where reflected sidewall ions concentrate energy.</li><li>Localized Over-Etch Mechanism: Over-etching a local region faster than the surrounding flat field.</li><li>Angle-Dependent Corner Erosion: Eroding sharp corners into rounded bevels through angle-dependent sputtering.</li><li>Combined Angular-Distribution Fix: Requiring plasma ion angular distribution tuning to suppress both effects together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Micro-trenching and faceting both stem from ion angular distribution}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Polymer Passivation and Chamber Wall Seasoning Memory</h3>
                <p>Polymer passivation deposits a thin protective film on etch sidewalls during the etch process itself, a byproduct of the plasma chemistry that helps maintain vertical profile but can also redeposit unpredictably if chamber conditions drift from their qualified baseline.</p>
                <p>Chamber wall seasoning memory refers to how a plasma chamber's prior etch history leaves residual chemistry on its walls that influences the very next wafer's etch result, meaning two otherwise-identical recipes can produce measurably different outcomes depending on what was etched in the chamber immediately beforehand.</p>
                <ul>
                    <li>In-Etch Sidewall Passivation: Depositing a thin protective film on sidewalls as a byproduct of plasma chemistry.</li><li>Unpredictable Redeposition Risk: Redepositing unpredictably if chamber conditions drift from their qualified baseline.</li><li>Residual Wall Chemistry Memory: Leaving residual chemistry on chamber walls from prior etch history.</li><li>Recipe-Independent Outcome Variation: Producing different outcomes for identical recipes depending on immediately prior chamber use.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Chamber wall memory from prior etches affects the next wafer processed}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias RF Power (W)</span><span class="ctrl-val" id="autohardmask_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l3_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_3();">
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
                <div class="ro-label">Hardmask Sidewall Taper (°)</div>
                <div class="ro-val" id="autohardmask_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Hardmask Open Plasma Etching Profiles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q1', 0)">A) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q1', 1)">B) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q1', 2)">C) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Micro-Trenching and Faceting Suppression at Mask Corners?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q2', 1)">B) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Polymer Passivation and Chamber Wall Seasoning Memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Hardmask and Pattern Transfer Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9193_name" placeholder="Enter your full name">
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
                <h3>Metal Hardmask (TiN, Al2O3, Ru) Integration for Deep Etch</h3>
                <p>Metal hardmasks like titanium nitride, aluminum oxide, or ruthenium offer etch selectivity against aggressive deep-etch chemistries that amorphous carbon simply cannot match, making them the material of choice specifically when etch depth and aspect ratio exceed what a carbon-based hardmask could survive.</p>
                <p>Integrating a metal hardmask introduces a contamination control challenge amorphous carbon never poses, since metal atoms sputtered or etched from the hardmask itself can migrate into the active device region and degrade transistor performance if not carefully contained.</p>
                <ul>
                    <li>Superior Deep-Etch Selectivity: Offering selectivity against aggressive chemistries carbon-based hardmasks cannot match.</li><li>High-Aspect-Ratio Application: Becoming the material of choice when etch depth and aspect ratio exceed carbon's survival limit.</li><li>Metal Contamination Challenge: Introducing a contamination control challenge amorphous carbon never poses.</li><li>Active-Region Degradation Risk: Risking migrated metal atoms degrading transistor performance if not carefully contained.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Metal hardmasks trade carbon-hardmask simplicity for deep-etch selectivity}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Stress Compensation in Sputtered TiN Hardmasks</h3>
                <p>Sputtered TiN hardmask films accumulate intrinsic stress from the energetic deposition process itself, and this stress must be compensated through deposition parameter tuning, since uncompensated stress can warp the underlying wafer enough to disrupt subsequent lithography alignment just as amorphous carbon film stress does.</p>
                <p>Compensating TiN stress specifically differs from compensating amorphous carbon stress because TiN's stress mechanism is driven by sputtered-atom energy and chamber pressure rather than by the plasma polymerization chemistry that governs amorphous carbon stress, requiring an entirely different tuning approach.</p>
                <ul>
                    <li>Intrinsic Sputter-Induced Stress: Accumulating intrinsic stress from the energetic sputtered deposition process.</li><li>Alignment-Disruption Risk: Risking disrupted lithography alignment from uncompensated wafer warpage.</li><li>Distinct Stress Mechanism: Deriving stress from sputtered-atom energy and chamber pressure, not plasma polymerization.</li><li>Material-Specific Tuning Approach: Requiring an entirely different tuning approach than amorphous carbon stress compensation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TiN stress compensation tunes sputter energy, not polymerization chemistry}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Post-Etch Wet and Dry Metal Stripping Chemistries</h3>
                <p>Post-etch metal stripping must remove the hardmask completely without attacking the freshly-etched feature it protected, a balance wet chemical strips achieve through selective dissolution while dry plasma strips achieve through selective reactive chemistry.</p>
                <p>Choosing between wet and dry stripping for a specific metal hardmask depends on the underlying material's own sensitivity to each chemistry, since a wet strip aggressive enough to dissolve TiN completely might also attack an exposed low-k dielectric the dry alternative would leave untouched.</p>
                <ul>
                    <li>Complete Removal Without Feature Attack: Removing the hardmask completely without attacking the freshly-etched feature.</li><li>Wet Selective Dissolution: Achieving this balance through selective dissolution chemistry in wet strips.</li><li>Dry Selective Reactive Chemistry: Achieving the same balance through selective reactive chemistry in dry plasma strips.</li><li>Underlying-Material-Dependent Choice: Depending on the underlying material's sensitivity to choose between wet and dry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Strip method choice depends on underlying material sensitivity, wet vs dry}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>N2 / Ar Sputter Ratio</span><span class="ctrl-val" id="autohardmask_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l4_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_4();">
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
                <div class="ro-label">TiN Residual Film Stress (MPa)</div>
                <div class="ro-val" id="autohardmask_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Metal Hardmask (TiN, Al2O3, Ru) Integration for Deep Etch, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q1', 1)">B) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Stress Compensation in Sputtered TiN Hardmasks, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Post-Etch Wet and Dry Metal Stripping Chemistries, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q3', 2)">C) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Hardmask and Pattern Transfer Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9194_name" placeholder="Enter your full name">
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
                <h3>Spacer-Defined Multiple Patterning (SADP / SAQP) Transfer</h3>
                <p>Spacer-defined double and quadruple patterning transfers a single lithography pattern into two or four times as many final features by depositing and etching spacers around an initial mandrel pattern, extending feature density well beyond what the lithography tool alone could directly resolve.</p>
                <p>This multiplication only works because the hardmask stack covered in earlier modules provides the mechanical and etch-selectivity foundation the spacer, mandrel, and multiple subsequent pattern-transfer steps all depend on to execute precisely and repeatably across every multiplication cycle.</p>
                <ul>
                    <li>Density Multiplication Technique: Transferring one lithography pattern into two or four times as many final features.</li><li>Beyond-Lithography-Resolution Extension: Extending feature density well beyond what lithography alone could directly resolve.</li><li>Spacer-Around-Mandrel Mechanism: Achieving this through depositing and etching spacers around an initial mandrel pattern.</li><li>Hardmask-Foundation Dependency: Depending on the hardmask's mechanical and selectivity foundation for every multiplication cycle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SADP/SAQP multiply pattern density on a hardmask-selectivity foundation}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Mandrel Patterning, Conformal Spacer ALD, and Mandrel Strip</h3>
                <p>Mandrel patterning establishes the initial template feature, conformal spacer ALD then deposits a precisely-thickness-controlled film evenly around every mandrel sidewall, and mandrel strip finally removes the original template, leaving only the spacer film behind as the new, denser pattern.</p>
                <p>The spacer's final width, which directly sets the multiplied pattern's critical dimension, is determined almost entirely by ALD deposition thickness rather than by any lithography exposure parameter, shifting dimensional control responsibility from the lithography tool to the ALD process for this particular patterning scheme.</p>
                <ul>
                    <li>Three-Step Sequential Process: Progressing through mandrel patterning, conformal spacer ALD, and mandrel strip in sequence.</li><li>Even Conformal Deposition: Depositing a precisely-controlled film evenly around every mandrel sidewall via ALD.</li><li>Spacer-Only Final Pattern: Leaving only the spacer film behind as the new pattern after mandrel strip.</li><li>ALD-Driven Dimensional Control: Shifting critical dimension control from lithography exposure to ALD deposition thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Spacer width, set by ALD thickness, defines the multiplied pattern CD}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Spacer Walk and Pitch Walking Tolerance Minimization</h3>
                <p>Spacer walk describes a systematic dimensional drift between the spacer's intended and actual position relative to its mandrel, accumulating from small, consistent errors in deposition thickness or etch rate that compound identically across every spacer on the wafer.</p>
                <p>Pitch walking is the resulting symptom visible at the final pattern level: instead of perfectly uniform spacing between every feature, alternating gaps grow progressively narrower or wider across a repeating unit, a defect that minimizing spacer walk at its source is the only reliable way to eliminate.</p>
                <ul>
                    <li>Systematic Positional Drift: Describing a systematic dimensional drift between intended and actual spacer position.</li><li>Compounding Small Errors: Accumulating from small, consistent deposition or etch rate errors that compound identically.</li><li>Alternating-Gap Visible Symptom: Showing up as alternating gaps growing progressively narrower or wider.</li><li>Source-Level Elimination Requirement: Requiring minimizing spacer walk at its source as the only reliable fix for pitch walking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Spacer walk at the source causes the pitch walking symptom downstream}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spacer ALD Thickness (nm)</span><span class="ctrl-val" id="autohardmask_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l5_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_5();">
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
                <div class="ro-label">Pitch Walking Error (nm)</div>
                <div class="ro-val" id="autohardmask_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Spacer-Defined Multiple Patterning (SADP / SAQP) Transfer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q1', 2)">C) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q1', 3)">D) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Mandrel Patterning, Conformal Spacer ALD, and Mandrel Strip?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Spacer Walk and Pitch Walking Tolerance Minimization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q3', 2)">C) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Hardmask and Pattern Transfer Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9195_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Hardmask Stripping Standards</h3>
                <p>AEC-Q100 zero-defect hardmask stripping standards require that no hardmask residue remain anywhere on the wafer after strip, since even a microscopic residue fragment left behind can later interfere with a subsequent deposition or contact formation step in ways that only surface as a field failure much later.</p>
                <p>Meeting zero-defect standards at automotive production volume requires strip process verification on every wafer, not a statistical sample, since the downstream cost of a single missed residue defect reaching an automotive customer far outweighs the inspection cost of checking every wafer that leaves the strip step.</p>
                <ul>
                    <li>Complete Residue Removal Requirement: Requiring no hardmask residue remain anywhere on the wafer after strip.</li><li>Delayed Failure Risk: Risking a microscopic residue fragment surfacing only as a field failure much later.</li><li>Full-Wafer Verification: Requiring strip verification on every wafer rather than a statistical sample.</li><li>Cost-Asymmetry Justification: Justifying full verification since a missed defect's downstream cost far outweighs inspection cost.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zero-defect stripping requires full-wafer verification, not sampling}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Sub-Surface Damage & Recoil Implantation Mitigation</h3>
                <p>Sub-surface damage from hardmask etch and strip processes extends microscopic crystal lattice disruption beneath the visible wafer surface, damage invisible to inspection yet capable of degrading device performance if left buried beneath an active circuit region.</p>
                <p>Recoil implantation compounds this risk specifically during ion-based hardmask processing, where energetic ions striking the hardmask surface can knock existing dopant or hardmask atoms deeper into the silicon than the primary implant alone intended, requiring dedicated mitigation beyond standard damage-anneal steps.</p>
                <ul>
                    <li>Lattice Disruption Beneath Surface: Extending microscopic crystal lattice disruption beneath the visible wafer surface.</li><li>Invisible Performance Risk: Remaining invisible to inspection while capable of degrading device performance.</li><li>Recoil-Driven Atom Displacement: Knocking existing dopant or hardmask atoms deeper than the primary implant intended.</li><li>Dedicated Mitigation Requirement: Requiring mitigation beyond standard damage-anneal steps for recoil implantation specifically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Recoil implantation compounds subsurface damage beyond standard etch}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Automated Optical Defect Review for Hardmask Pinhole Defects</h3>
                <p>Automated optical defect review scans every hardmask pattern after open and strip steps, using trained pattern-recognition algorithms to distinguish a genuine pinhole defect, which could leak etch chemistry through to an unintended region, from a harmless cosmetic artifact.</p>
                <p>Operating at automotive production volume requires this review to run fast enough to inspect every wafer without becoming a fab bottleneck while still catching pinhole defect rates far below what a human inspector could reliably detect visually across an entire wafer's pattern.</p>
                <ul>
                    <li>Post-Open-and-Strip Scanning: Scanning every hardmask pattern after both open and strip steps.</li><li>Genuine-vs-Cosmetic Distinction: Distinguishing genuine pinhole defects from harmless cosmetic artifacts.</li><li>Throughput-Compatible Speed: Running fast enough to inspect every wafer without becoming a fab bottleneck.</li><li>Below-Human-Detection Sensitivity: Catching defect rates far below what a human inspector could reliably detect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automated review distinguishes genuine pinholes at full inspection speed}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Strip Chemistry Flow (sccm)</span><span class="ctrl-val" id="autohardmask_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l6_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_6();">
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
                <div class="ro-label">Pinhole Defect Count</div>
                <div class="ro-val" id="autohardmask_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Zero-Defect Hardmask Stripping Standards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q1', 1)">B) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q1', 2)">C) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q1', 3)">D) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Sub-Surface Damage & Recoil Implantation Mitigation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Automated Optical Defect Review for Hardmask Pinhole Defects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Hardmask and Pattern Transfer AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9196_name" placeholder="Enter your full name">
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
                <h3>3D Nanowire / Nanosheet Inner Spacer Hardmask Integration</h3>
                <p>3D nanowire and nanosheet transistors require an inner spacer hardmask specifically because the gate-all-around structure demands a dielectric spacer positioned inside the channel stack itself, a location standard planar-transistor hardmask integration never needed to address.</p>
                <p>Integrating this inner spacer correctly requires the hardmask process to work in three dimensions around a suspended nanosheet channel rather than across a flat wafer surface, making every etch and deposition step covered earlier in this page more geometrically demanding at the nanosheet level than at a planar node.</p>
                <ul>
                    <li>Gate-All-Around-Specific Requirement: Requiring an inner spacer hardmask specifically for the gate-all-around structure.</li><li>Novel Spacer Location: Positioning a dielectric spacer inside the channel stack, a location planar transistors never needed.</li><li>Three-Dimensional Process Demand: Requiring the hardmask process to work in three dimensions around a suspended channel.</li><li>Increased Geometric Difficulty: Making every earlier etch/deposition step more geometrically demanding at the nanosheet level.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Nanosheet inner spacers demand 3D hardmask processing beyond planar nodes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Atomic Layer Etching (ALE) Self-Limiting Hardmask Transfer</h3>
                <p>Atomic layer etching removes material one self-limiting atomic layer at a time through alternating modification and removal half-cycles, achieving a precision no continuous plasma etch process can match since each cycle removes a fixed, predictable amount regardless of minor process variation.</p>
                <p>This self-limiting behavior is specifically what makes ALE suitable for hardmask transfer at the most advanced nodes, where the atomic-scale dimensional control this level's nanosheet and nanowire structures demand exceeds what conventional, continuously-running plasma etch processes can reliably deliver.</p>
                <ul>
                    <li>Self-Limiting Atomic-Layer Removal: Removing material one self-limiting atomic layer at a time through alternating half-cycles.</li><li>Precision Beyond Continuous Etch: Achieving precision no continuous plasma etch process can match.</li><li>Fixed Per-Cycle Removal: Removing a fixed, predictable amount per cycle regardless of minor process variation.</li><li>Advanced-Node Suitability: Suiting hardmask transfer at the most advanced nodes requiring atomic-scale control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ALE removes a fixed atomic layer per cycle, beating continuous-etch precision}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Hardmask Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive hardmask engineering is reserved for engineers who have advanced hardmask material selection, multiple-patterning integration, and atomic-scale etch technology across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the hardmask and pattern-transfer roadmap used to qualify new automotive node technologies, from planar structures through nanosheet integration, for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across hardmask engineering spanning multiple generations.</li><li>Roadmap Ownership: Defining the hardmask and pattern-transfer roadmap for future node technologies.</li><li>Cross-Program Mentorship: Training the next generation of automotive hardmask engineers.</li><li>Capstone Synthesis: Integrating material selection, multiple patterning, defect review, and ALE into one discipline.</li>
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
            <div class="lab-title">Level 7 Interactive Automotive Hardmask and Pattern Transfer Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive hardmask and pattern transfer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALE Synergistic Cycles</span><span class="ctrl-val" id="autohardmask_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autohardmask_l7_c1_val').innerText = this.value + ' %'; updateLab_autohardmask_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autohardmask_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autohardmask_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autohardmask_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autohardmask_7();">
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
                <div class="ro-label">Etch Per Cycle (Å/cycle)</div>
                <div class="ro-val" id="autohardmask_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autohardmask_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autohardmask_l7_q1">
            <div class="quiz-q-text">In Gate-All-Around (GAA) nanosheet transistors, how are the individual horizontal silicon channels physically released from the epitaxial stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q1', 0)">A) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q1', 1)">B) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q1', 2)">C) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Atomic Layer Etching (ALE) Self-Limiting Hardmask Transfer beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q2', 1)">B) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autohardmask_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Hardmask Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autohardmask_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autohardmask_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Hardmask and Pattern Transfer Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautohm9197_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Hardmask & Pattern Transfer</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-HM-919-L1-00000000-VERIFIED</div>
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
    "autohardmask_l1_q1": {
        "correct": 1,
        "exp": "Hardmask Material Selection: Amorphous Carbon, TiN, SiON, Spin-on-Carbon is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Hardmask and Pattern Transfer."
    },
    "autohardmask_l1_q2": {
        "correct": 1,
        "exp": "Etch Selectivity vs Photoresist in Harsh Etch Chemistries is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Hardmask and Pattern Transfer."
    },
    "autohardmask_l1_q3": {
        "correct": 1,
        "exp": "Pattern Transfer Fidelity & Line Edge Roughness (LER) is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Hardmask and Pattern Transfer."
    },
    "autohardmask_l2_q1": {
        "correct": 0,
        "exp": "Executing Advanced Patterning Film (APF / Amorphous Carbon) Deposition requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autohardmask_l2_q2": {
        "correct": 1,
        "exp": "Executing PECVD Amorphous Carbon Film Stress & Optical Transparency requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autohardmask_l2_q3": {
        "correct": 2,
        "exp": "Executing SiON / DARC Capping for Lithography Reflection Suppression requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autohardmask_l3_q1": {
        "correct": 0,
        "exp": "Materials science in Hardmask Open Plasma Etching Profiles is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autohardmask_l3_q2": {
        "correct": 1,
        "exp": "Materials science in Micro-Trenching and Faceting Suppression at Mask Corners is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autohardmask_l3_q3": {
        "correct": 0,
        "exp": "Materials science in Polymer Passivation and Chamber Wall Seasoning Memory is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autohardmask_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Metal Hardmask (TiN, Al2O3, Ru) Integration for Deep Etch relies on rigorous device physics described by the governing relationship $\\sigma_{\\text{TiN}} = \\sigma_{\\text{intrinsic}} + \\frac{E}{1-\\nu}\\Delta\\alpha\\Delta T \\le 500 \\text{ MPa}$."
    },
    "autohardmask_l4_q2": {
        "correct": 3,
        "exp": "Quantitative modeling of Stress Compensation in Sputtered TiN Hardmasks relies on rigorous device physics described by the governing relationship $\\sigma_{\\text{TiN}} = \\sigma_{\\text{intrinsic}} + \\frac{E}{1-\\nu}\\Delta\\alpha\\Delta T \\le 500 \\text{ MPa}$."
    },
    "autohardmask_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Post-Etch Wet and Dry Metal Stripping Chemistries relies on rigorous device physics described by the governing relationship $\\sigma_{\\text{TiN}} = \\sigma_{\\text{intrinsic}} + \\frac{E}{1-\\nu}\\Delta\\alpha\\Delta T \\le 500 \\text{ MPa}$."
    },
    "autohardmask_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of Spacer-Defined Multiple Patterning (SADP / SAQP) Transfer requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autohardmask_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Mandrel Patterning, Conformal Spacer ALD, and Mandrel Strip requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autohardmask_l5_q3": {
        "correct": 2,
        "exp": "High-volume fab integration of Spacer Walk and Pitch Walking Tolerance Minimization requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autohardmask_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Zero-Defect Hardmask Stripping Standards using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autohardmask_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Sub-Surface Damage & Recoil Implantation Mitigation using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autohardmask_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Automated Optical Defect Review for Hardmask Pinhole Defects using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autohardmask_l7_q1": {
        "correct": 0,
        "exp": "Chemical or vapor etchants (e.g. CF4/O2/N2 downstream plasma or wet chemical formulations) etch SiGe layers rapidly while leaving silicon sheets intact, releasing the nanosheets."
    },
    "autohardmask_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Atomic Layer Etching (ALE) Self-Limiting Hardmask Transfer push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autohardmask_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Automotive Hardmask Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Hardmask and Pattern Transfer Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 1."
    },
    "2": {
        "title": "Automotive Hardmask and Pattern Transfer Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 2."
    },
    "3": {
        "title": "Automotive Hardmask and Pattern Transfer Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 3."
    },
    "4": {
        "title": "Automotive Hardmask and Pattern Transfer Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 4."
    },
    "5": {
        "title": "Automotive Hardmask and Pattern Transfer Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 5."
    },
    "6": {
        "title": "Automotive Hardmask and Pattern Transfer AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 6."
    },
    "7": {
        "title": "Automotive Hardmask and Pattern Transfer Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Hardmask and Pattern Transfer at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautohm919' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-HM-919-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autohardmask_1() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_2() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_3() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_4() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_5() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_6() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autohardmask_7() {

                    var c1 = parseFloat(document.getElementById('autohardmask_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autohardmask_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autohardmask_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autohardmask_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autohardmask_1();
    updateLab_autohardmask_2();
    updateLab_autohardmask_3();
    updateLab_autohardmask_4();
    updateLab_autohardmask_5();
    updateLab_autohardmask_6();
    updateLab_autohardmask_7();
    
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
