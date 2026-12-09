<?php
// CFS Point Contact
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Point Contact | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Point Contact: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The birth of solid-state active amplification: from Bardeen and Brattain's December 1947 germanium crystal to surface state physics, whisker metallurgy, microwave mixer cat-whiskers, and cryogenic Quantum Point Contacts (QPCs).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/pointcontact.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Point Contact | CFS Masterclasses">
    <meta property="og:description" content="The birth of solid-state active amplification: from Bardeen and Brattain's December 1947 germanium crystal to surface state physics, whisker metallurgy, microwave mixer cat-whiskers, and cryogenic Quantum Point Contacts (QPCs).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/pointcontact.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/pointcontact.php" style="color: #76b900; font-weight: 700;">Point Contact <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> 1947 Bell Labs Breakthrough & Quantum Contact Mechanics
    </div>
    <h1>Point Contact</h1>
    <p>The birth of solid-state active amplification: from Bardeen and Brattain's December 1947 germanium crystal to surface state physics, whisker metallurgy, microwave mixer cat-whiskers, and cryogenic Quantum Point Contacts (QPCs).</p>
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

<!-- LEVEL 1: THE WHISKER & THE CRYSTAL -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Whisker & The Crystal</div>
            <div class="level-subtitle">Discover how two microscopic gold-foil needles touching a rough germanium rock created the world's very first solid-state amplifier.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Cat's Whisker Radio: The Precursor</h3>
                <p>Decades before modern smartphones, radio listeners tuned into broadcasts using a 'cat's whisker' radio. This was a tiny wire needle touching a lead sulfide (galena) crystal.</p>
                <p>The contact between the metal needle and the semiconductor crystal allowed electrical current to travel in only one direction, acting as a crystal radio detector.</p>
                <ul>
                    <li><strong>Passive Detection:</strong> Cat-whiskers could detect radio signals, but they could never make them louder (no power amplification).</li><li><strong>Unstable Contacts:</strong> If you bumped the table, the needle slipped off the sweet spot and the radio went silent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Half-Wave Rectification: } I(V) \approx I_0 (e^{qV/k_B T} - 1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Two Needles Microscopic Microns Apart</h3>
                <p>On December 16, 1947, at Bell Laboratories, physicists John Bardeen and Walter Brattain realized that a single contact was only a diode. To build an amplifier, they needed TWO contacts placed microscopic fractions of a millimeter apart.</p>
                <p>They wrapped a wedge of plastic with gold foil, sliced the gold at the razor tip with a scalpel, and pressed the two separated gold edges onto a crystal slab of germanium.</p>
                <ul>
                    <li><strong>Spacing:</strong> The gap between the two gold contacts was only 50 micrometers ($50\ \mu\text{m}$)—less than the width of a human hair!</li><li><strong>Germanium:</strong> High-purity germanium crystal was used because 1940s silicon was too difficult to refine.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Point Contact Spacing: } s \approx 50\ \mu\text{m} \ll L_p \text{ (minority carrier diffusion length)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Historic Voice Demonstration</h3>
                <p>On December 23, 1947, Bell Labs executives gathered to hear Walter Brattain speak into a microphone connected to their rough germanium device. The sound coming out of the headphones was magnified 18-fold!</p>
                <p>Because the amplification happened completely inside a cold crystal slab rather than a glowing hot vacuum tube, modern solid-state electronics was born.</p>
                <ul>
                    <li><strong>No Glowing Filament:</strong> Replaced power-hungry vacuum tubes that constantly burned out like incandescent lightbulbs.</li><li><strong>Instant-On:</strong> Solid-state amplification required zero warm-up time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Voltage Gain: } A_v = \frac{V_{\text{out}}}{V_{\text{in}}} \approx 18\times \text{ (December 23, 1947 laboratory demo)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 1</div>
            <div class="lab-title">Whisker Needle Spacing & Contact Force Simulator</div>
            <div class="lab-subtitle">Adjust needle spacing and contact spring force to observe carrier collection efficiency and audio amplification.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Needle Spacing (µm)</span><span class="ctrl-val" id="pc1_spacing_val">50 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pc1_spacing" min="10" max="200" step="5" value="50" oninput="document.getElementById('pc1_spacing_val').innerText = this.value + ' µm'; updateLab_pointcontact_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Spring Force (mN)</span><span class="ctrl-val" id="pc1_force_val">40 mN</span></div>
                    <input type="range" class="ctrl-slider" id="pc1_force" min="10" max="100" step="5" value="40" oninput="document.getElementById('pc1_force_val').innerText = this.value + ' mN'; updateLab_pointcontact_1();">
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
                <div class="ro-label">Voltage Gain</div>
                <div class="ro-val" id="pc1_gain">18.2×</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Collection Efficiency</div>
                <div class="ro-val" id="pc1_eff">86%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Amplifier Status</div>
                <div class="ro-val" id="pc1_status">Stable Audio Output</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Knowledge Check: Point Contact Foundations</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l1_q1">
            <div class="quiz-q-text">1. Who invented the first working point-contact transistor at Bell Labs in December 1947?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l1_q1', 0)">A) John Bardeen and Walter Brattain (under William Shockley).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q1', 1)">B) Thomas Edison and Nikola Tesla.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q1', 2)">C) Steve Jobs and Steve Wozniak.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q1', 3)">D) Michael Faraday and James Clerk Maxwell.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l1_q2">
            <div class="quiz-q-text">2. Why was high-purity Germanium used in 1947 instead of Silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l1_q2', 0)">A) Germanium was bright green and easy to see.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q2', 1)">B) High-purity semiconductor silicon was too difficult to refine in the 1940s.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q2', 2)">C) Silicon was not invented until the year 2000.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q2', 3)">D) Germanium could only conduct electricity when frozen in ice.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l1_q3">
            <div class="quiz-q-text">3. What was the approximate distance separating the two gold-foil contacts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l1_q3', 0)">A) 50 centimeters (half a meter).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q3', 1)">B) 50 micrometers (about the thickness of a single human hair).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q3', 2)">C) 10 meters.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l1_q3', 3)">D) 1 kilometer.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Point Contact Apprentice</h4>
            <p>Conferred for mastering the historic 1947 Bell Labs breakthrough, two-whisker geometry, and solid-state amplification fundamentals.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SURFACE STATES & MINORITY CARRIER INJECTION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Surface States & Minority Carrier Injection</div>
            <div class="level-subtitle">Understand John Bardeen's surface state theory, hole injection into n-type germanium, and the physics of current transfer.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Failure of Shockley's First Field Effect</h3>
                <p>In 1945, William Shockley calculated that placing an external metal plate above a semiconductor slab would induce an electric field and turn current on and off without any gate current.</p>
                <p>However, experimental prototypes produced less than 1% of the predicted current modulation. Shockley's theoretical field effect appeared dead in the water.</p>
                <ul>
                    <li><strong>Mystery Shielding:</strong> An invisible electrostatic barrier inside the crystal was shielding the interior from external electric fields.</li><li><strong>Urgent Problem:</strong> Without solving this mystery, solid-state amplification remained impossible.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Theoretical vs Measured Modulation: } \Delta G_{\text{measured}} < 0.01 \times \Delta G_{\text{predicted}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>John Bardeen's Surface States Hypothesis</h3>
                <p>Physicist John Bardeen solved the mystery in March 1946: at the physical surface of any crystal, the atomic lattice abruptly ends. Unpaired 'dangling bonds' create a dense sea of localized electronic energy levels called surface states.</p>
                <p>These surface states trap incoming electrical charges, pinning the Fermi level and creating a built-in space-charge barrier that screens out external electric fields.</p>
                <ul>
                    <li><strong>Fermi-Level Pinning:</strong> The surface states absorb electrostatic charge before it can penetrate into the bulk.</li><li><strong>Inversion Layer:</strong> On n-type germanium, surface states naturally bend the energy bands upwards, forming a thin p-type surface inversion skin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Surface Trapped Charge: } Q_{ss} = -q \int_{E_v}^{E_F} D_{ss}(E) dE$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Minority Carrier Injection: The Key to Amplification</h3>
                <p>By pressing an emitter needle directly through the surface layer and applying a forward bias, Bardeen and Brattain injected minority carriers (positive holes) straight into the n-type bulk.</p>
                <p>These injected holes diffused across the 50 µm gap to the reverse-biased collector needle, modulating the collector current with dramatic power gain.</p>
                <ul>
                    <li><strong>Transfer Resistor:</strong> The device transferred input signal from a low-impedance input to a high-impedance output—hence the coined name: <em>Transistor</em>.</li><li><strong>1956 Nobel Prize:</strong> Bardeen, Brattain, and Shockley shared the Nobel Prize in Physics for this discovery.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Current Amplification Factor: } \alpha = \frac{\Delta I_C}{\Delta I_E} \approx 0.8\text{ to } 0.95$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 2</div>
            <div class="lab-title">Minority Carrier Hole Injection & Current Gain Lab</div>
            <div class="lab-subtitle">Vary emitter forward bias current $I_E$ and surface state density to simulate hole injection and calculate current gain $\alpha$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Emitter Current $I_E$ (mA)</span><span class="ctrl-val" id="pc2_ie_val">2.0 mA</span></div>
                    <input type="range" class="ctrl-slider" id="pc2_ie" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('pc2_ie_val').innerText = this.value + ' mA'; updateLab_pointcontact_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Surface State Density ($10^{12}\text{ cm}^{-2}$)</span><span class="ctrl-val" id="pc2_dss_val">5 ×10¹²</span></div>
                    <input type="range" class="ctrl-slider" id="pc2_dss" min="1" max="20" step="1" value="5" oninput="document.getElementById('pc2_dss_val').innerText = this.value + ' ×10¹²'; updateLab_pointcontact_2();">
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
                <div class="ro-label">Collector Current $I_C$</div>
                <div class="ro-val" id="pc2_ic">1.74 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Alpha Gain ($\alpha$)</div>
                <div class="ro-val" id="pc2_alpha">0.87</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Gain</div>
                <div class="ro-val" id="pc2_pgain">42×</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Knowledge Check: Surface States & Injection</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l2_q1">
            <div class="quiz-q-text">1. What did John Bardeen hypothesize was preventing William Shockley's early field effect from working?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l2_q1', 0)">A) Surface states created by dangling bonds at the crystal surface trapped electric charges and screened out the field.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q1', 1)">B) Germanium turned into pure gold when exposed to sunlight.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q1', 2)">C) The wires were too long and electrons fell out of the wire tips.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q1', 3)">D) The battery voltage was 1000 times too strong.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l2_q2">
            <div class="quiz-q-text">2. In an n-type germanium point-contact transistor, what type of charge carriers are injected by the emitter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l2_q2', 0)">A) Neutrons.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q2', 1)">B) Minority positive holes.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q2', 2)">C) Photons of green light.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q2', 3)">D) Heavy lead ions.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l2_q3">
            <div class="quiz-q-text">3. Where does the name 'TRANSISTOR' originate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l2_q3', 0)">A) From the words 'TRANSfer' and 'resISTOR'.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q3', 1)">B) Named after the Latin word for 'lightning strike'.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q3', 2)">C) An acronym for 'Tiny Radio And New Signal Instrument Station'.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l2_q3', 3)">D) From William Shockley's hometown.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Certified Surface State & Injection Specialist</h4>
            <p>Conferred for demonstrated mastery of Bardeen surface states, Fermi-level pinning, and minority carrier hole injection physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: WHISKER METALLURGY & ELECTRICAL FORMING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Whisker Metallurgy & Electrical Forming</div>
            <div class="level-subtitle">Examine phosphor-bronze metallurgy, point contacts under high current pulses, and the creation of localized micro-junctions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Phosphor-Bronze and Beryllium-Copper Whiskers</h3>
                <p>The fine spring whiskers used in early commercial point-contact transistors (such as the Western Electric Type A) were fabricated from phosphor-bronze or beryllium-copper wire alloys.</p>
                <p>These alloys provided two critical attributes: extreme mechanical spring resilience to maintain tip pressure, and metallurgical dopants (such as phosphorus) that could be driven into the crystal.</p>
                <ul>
                    <li><strong>Contact Area:</strong> Tip contact radius was roughly 2 to 5 micrometers ($r_c \approx 2-5\ \mu\text{m}$).</li><li><strong>Pressure:</strong> At contact forces of 50 mN, local compressive pressure exceeded 10,000 atmospheres!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Hertzian Contact Pressure: } P_{\text{contact}} = \frac{3 F}{2 \pi a^2} > 10^8\ \text{Pa}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Electrical 'Forming' Process</h3>
                <p>Freshly pressed point contacts exhibited poor current gain ($\alpha < 0.5$). To turn them into functional amplifiers, engineers applied an electrical 'forming' pulse.</p>
                <p>A high-current electrical discharge (1 to 2 Amps for several milliseconds) was passed through the collector contact. The intense Joule heating melted a microscopic hemispherical puddle of germanium beneath the wire tip.</p>
                <ul>
                    <li><strong>Dopant Migration:</strong> Copper or phosphorus atoms from the wire dissolved into the molten germanium puddle.</li><li><strong>P-N Micro-Junction:</strong> Upon rapid cooling, the recrystallized germanium formed an integrated p-n micro-junction, driving $\alpha$ above 1.0!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Joule Heating Energy: } E_{\text{form}} = \int I(t)^2 R_{\text{contact}} dt \approx 5\text{ to } 50\ \text{mJ}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Point-Contact Microwave Diodes (1N21 / 1N23)</h3>
                <p>Before point-contact transistors, point-contact silicon and germanium diodes were critical secret components in World War II radar systems (1N21, 1N23).</p>
                <p>Because the junction area was a microscopic dot ($< 10\ \mu\text{m}^2$), parasitic junction capacitance was sub-picofarad ($C_j < 0.1\ \text{pF}$), enabling frequency response beyond 10 GHz where vacuum tubes failed.</p>
                <ul>
                    <li><strong>Sub-Picofarad Capacitance:</strong> $C_j \approx \epsilon_s \frac{\pi r_c^2}{W} < 0.05\ \text{pF}$.</li><li><strong>Microwave Radar:</strong> Used as the local oscillator mixer diode in 3 cm (X-band) airborne radar receivers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Cutoff Frequency: } f_c = \frac{1}{2 \pi R_s C_j} > 15\ \text{GHz}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 3</div>
            <div class="lab-title">Collector Electrical Forming Pulse Simulator</div>
            <div class="lab-subtitle">Simulate the high-current electrical discharge pulse, melted micro-junction radius, and resulting current gain $\alpha$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Forming Pulse Voltage (V)</span><span class="ctrl-val" id="pc3_vpulse_val">60 V</span></div>
                    <input type="range" class="ctrl-slider" id="pc3_vpulse" min="20" max="120" step="5" value="60" oninput="document.getElementById('pc3_vpulse_val').innerText = this.value + ' V'; updateLab_pointcontact_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pulse Duration (ms)</span><span class="ctrl-val" id="pc3_tpulse_val">5 ms</span></div>
                    <input type="range" class="ctrl-slider" id="pc3_tpulse" min="1" max="20" step="1" value="5" oninput="document.getElementById('pc3_tpulse_val').innerText = this.value + ' ms'; updateLab_pointcontact_3();">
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
                <div class="ro-label">Pulse Energy</div>
                <div class="ro-val" id="pc3_energy">18.0 mJ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Melted Puddle Radius</div>
                <div class="ro-val" id="pc3_radius">4.2 µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Formed Gain ($\alpha$)</div>
                <div class="ro-val" id="pc3_alpha">1.35</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Knowledge Check: Forming & Metallurgy</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l3_q1">
            <div class="quiz-q-text">1. What is the purpose of electrical 'forming' on the collector whisker?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l3_q1', 0)">A) To pass a high-current pulse that melts a microscopic micro-junction beneath the wire tip, boosting current gain.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q1', 1)">B) To paint the outside of the transistor red.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q1', 2)">C) To melt the entire crystal so it can be poured into a bottle.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q1', 3)">D) To electroplate gold all over the lab bench.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l3_q2">
            <div class="quiz-q-text">2. Why could point-contact crystal diodes (like 1N21) operate at microwave frequencies (&gt;10 GHz) in WWII radar?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l3_q2', 0)">A) Because their microscopic contact area had sub-picofarad parasitic capacitance ($C_j &lt; 0.1\text{ pF}$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q2', 1)">B) Because they contained miniature vacuum tube filaments.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q2', 2)">C) Because radar waves only travel through wooden boxes.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q2', 3)">D) Because they were cooled with liquid helium.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l3_q3">
            <div class="quiz-q-text">3. What mechanical issue made point-contact transistors notoriously unreliable in commercial products?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l3_q3', 0)">A) The spring whiskers shifted or oxidized under mechanical shock and vibration, altering performance.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q3', 1)">B) The crystal dissolved into drinking water.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q3', 2)">C) Germanium turned into glass after 10 hours.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l3_q3', 3)">D) The transistors were too heavy to carry.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Point Contact Metallurgy & Forming Specialist</h4>
            <p>Conferred for mastery of whisker contact pressure, collector electrical pulse forming, and microwave mixer diode dynamics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SPREADING RESISTANCE & CARRIER TRANSIT DYNAMICS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate BS</div>
            <div class="level-title">Spreading Resistance & Carrier Transit Dynamics</div>
            <div class="level-subtitle">Derive the classical electrostatics of hemispherical point contacts, spreading resistance, and carrier transit-time alpha cutoff.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Spreading Resistance of Hemispherical Contacts</h3>
                <p>Consider a hemispherical metal contact of radius $r_c$ contacting a semi-infinite semiconductor substrate of resistivity $
ho$. The electrical current radiates radially outward into the crystal.</p>
                <p>Integrating the resistance of concentric hemispherical shells from $r_c$ to infinity yields the classic spreading resistance formula.</p>
                <ul>
                    <li><strong>Differential Shell:</strong> $dR = 
ho \frac{dr}{2 \pi r^2}$.</li><li><strong>Total Spreading Resistance:</strong> $R_s = \int_{r_c}^{\infty} 
ho \frac{dr}{2 \pi r^2} = \frac{
ho}{2 \pi r_c}$ (for a hemisphere) or $R_s = \frac{
ho}{4 r_c}$ for a circular planar disc.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Spreading Resistance: } R_s = \frac{\rho}{4 r_c} = \frac{1}{4 q \mu_n N_D r_c}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Minority Carrier Diffusion & Surface Recombination Velocity</h3>
                <p>Injected holes from the emitter undergo 3D diffusion and drift toward the collector. In the presence of surface recombination velocity $s$, many carriers recombine at the surface before reaching the collector.</p>
                <p>The continuity equation in spherical coordinates balances diffusion, bulk lifetime $\tau_p$, and surface loss at boundary $z=0$.</p>
                <ul>
                    <li><strong>Surface Boundary Condition:</strong> $D_p \left.\frac{\partial p}{\partial z}\right|_{z=0} = s \cdot [p(0) - p_0]$.</li><li><strong>Transmission Probability:</strong> $\eta_{tr} \approx \frac{s_0}{s} \exp\left(-\frac{d}{\sqrt{D_p \tau_p}}\right)$ where $d$ is the contact spacing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Steady-State Hole Continuity: } D_p \nabla^2 p - \frac{p - p_0}{\tau_p} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Alpha Cutoff Frequency ($f_\alpha$)</h3>
                <p>The high-frequency cutoff of a point-contact transistor is limited by the carrier transit time $\tau_{tr}$ required for holes to diffuse across the inter-electrode spacing $s$.</p>
                <p>Because transport is diffusion-dominated, transit time scales with the square of the spacing: $\tau_{tr} \approx \frac{s^2}{2 D_p}$.</p>
                <ul>
                    <li><strong>Alpha Cutoff:</strong> Frequency at which current gain drops by $3\text{ dB}$: $f_\alpha = \frac{D_p}{\pi s^2}$.</li><li><strong>Numerical Example:</strong> For $s = 50\ \mu\text{m}$ and $D_p = 49\ \text{cm}^2/\text{s}$ in Ge: $f_\alpha \approx \frac{49}{\pi (50 \times 10^{-4})^2} \approx 6.2\ \text{MHz}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Alpha Cutoff Frequency: } f_\alpha = \frac{D_p}{\pi s^2} \quad\text{and}\quad \alpha(f) = \frac{\alpha_0}{1 + j \frac{f}{f_\alpha}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 4</div>
            <div class="lab-title">Spreading Resistance & Transit Time Cutoff Solver</div>
            <div class="lab-subtitle">Calculate spreading resistance $R_s$, diffusion transit time $\tau_{tr}$, and alpha cutoff frequency $f_\alpha$ as a function of contact radius $r_c$ and spacing $s$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bulk Resistivity $\rho$ ($\Omega\cdot\text{cm}$)</span><span class="ctrl-val" id="pc4_rho_val">2.0 Ω·cm</span></div>
                    <input type="range" class="ctrl-slider" id="pc4_rho" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('pc4_rho_val').innerText = this.value + ' Ω·cm'; updateLab_pointcontact_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Tip Radius $r_c$ (µm)</span><span class="ctrl-val" id="pc4_rc_val">3.0 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pc4_rc" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('pc4_rc_val').innerText = this.value + ' µm'; updateLab_pointcontact_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inter-Contact Spacing $s$ (µm)</span><span class="ctrl-val" id="pc4_s_val">40 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pc4_s" min="20" max="120" step="5" value="40" oninput="document.getElementById('pc4_s_val').innerText = this.value + ' µm'; updateLab_pointcontact_4();">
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
                <div class="ro-label">Spreading Resistance $R_s$</div>
                <div class="ro-val" id="pc4_rs">1667 Ω</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transit Time $\tau_{tr}$</div>
                <div class="ro-val" id="pc4_tau">163 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Alpha Cutoff $f_\alpha$</div>
                <div class="ro-val" id="pc4_fa">9.75 MHz</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Knowledge Check: Spreading Resistance & Cutoff</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l4_q1">
            <div class="quiz-q-text">1. What is the theoretical spreading resistance $R_s$ for a circular contact disc of radius $r_c$ on a substrate of resistivity $\rho$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l4_q1', 0)">A) $R_s = \frac{\rho}{4 r_c}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q1', 1)">B) $R_s = 4 \rho r_c^2$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q1', 2)">C) $R_s = \frac{r_c}{4 \rho}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q1', 3)">D) $R_s = \rho \pi r_c$.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l4_q2">
            <div class="quiz-q-text">2. How does transit time $\tau_{tr}$ scale with contact spacing $s$ in a diffusion-dominated point-contact device?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l4_q2', 0)">A) Linearly with $s$ ($\tau \propto s$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q2', 1)">B) Quadratically with $s^2$ ($\tau \approx s^2 / (2 D_p)$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q2', 2)">C) Inversely with $1/s$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q2', 3)">D) It is independent of spacing.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l4_q3">
            <div class="quiz-q-text">3. If contact spacing $s$ is halved from $60\ \mu\text{m}$ to $30\ \mu\text{m}$, by what factor does alpha cutoff frequency $f_\alpha$ increase?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l4_q3', 0)">A) $2\times$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q3', 1)">B) $4\times$ ($f_\alpha \propto 1/s^2$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q3', 2)">C) $8\times$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l4_q3', 3)">D) Remains identical.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Point Contact Physics</h4>
            <p>Conferred for undergraduate mastery of spreading resistance electrostatics, diffusion continuity equations, and alpha transit cutoff dynamics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MICROWAVE POINT CONTACTS & NOISE DYNAMICS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate MS</div>
            <div class="level-title">Microwave Point Contacts & Noise Dynamics</div>
            <div class="level-subtitle">Analyze sub-picofarad junction capacitance, 1/f flicker noise mechanisms, and the historical drivers forcing the transition to junction devices.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Equivalent Circuit & Microwave Admittance</h3>
                <p>At microwave frequencies (X-band and K-band), a point contact diode is modeled as a nonlinear junction resistance $R_j(V)$ in parallel with a depletion capacitance $C_j$, connected in series with the spreading resistance $R_s$ and package inductance $L_s$.</p>
                <p>Because the physical junction area is microscopic ($\sim 10^{-7}\ \text{cm}^2$), $C_j$ is typically 0.02 to 0.08 pF.</p>
                <ul>
                    <li><strong>Input Impedance:</strong> $Z_{\text{in}} = j \omega L_s + R_s + \frac{R_j}{1 + j \omega R_j C_j}$.</li><li><strong>Rectification Efficiency:</strong> At frequencies $f > f_c = \frac{1}{2\pi R_s C_j}$, rectification drops precipitously as RF displacement current bypasses $R_j$ through $C_j$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Microwave Figure of Merit: } f_c = \frac{1}{2 \pi R_s C_j} = \frac{4 r_c}{2 \pi \rho C_j} = \frac{2 r_c}{\pi \rho C_j}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Excess 1/f Flicker Noise in Point Contacts</h3>
                <p>Point contact transistors were plagued by enormous $1/f$ noise figures (often 40 to 60 dB higher than equivalent vacuum tubes).</p>
                <p>McWhorter's surface trapping model and Hooge's mobility fluctuation empirical relation explain why point contacts generate severe flicker noise.</p>
                <ul>
                    <li><strong>High Current Density:</strong> Near the needle tip, current density reaches $J > 10^5\ \text{A/cm}^2$, amplifying localized trapping fluctuations.</li><li><strong>Surface Traps:</strong> Unpassivated crystal surfaces exhibit high densities of slow trap states ($10^{13}\ \text{cm}^{-2}\text{eV}^{-1}$), causing resistance modulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Hooge Flicker Noise Relation: } \frac{S_I(f)}{I^2} = \frac{\alpha_H}{N f}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Why the Industry Abandoned Point Contacts</h3>
                <p>By 1952, point-contact transistors were in commercial production at Western Electric and Raytheon (used in early hearing aids), but yield rarely exceeded 20%.</p>
                <p>Shockley's theoretical vision of the Bipolar Junction Transistor (BJT) eliminated mechanical point contacts entirely, replacing them with grown crystal layers.</p>
                <ul>
                    <li><strong>Mechanical Fragility:</strong> Dropping a point-contact device on the floor would alter $\alpha$ by 50\% or destroy it.</li><li><strong>Surface Contamination:</strong> Moisture and oxygen easily penetrated the sealed wax/plastic packages, causing gradual parametric drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{BJT Superiority: } \text{Yield}_{\text{BJT}} > 85\% \quad\text{vs}\quad \text{Yield}_{\text{Point-Contact}} \approx 15-25\%$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 5</div>
            <div class="lab-title">Microwave Cutoff & 1/f Noise Figure Analyzer</div>
            <div class="lab-subtitle">Evaluate the RF cutoff frequency $f_c$, noise figure $NF$, and rectification loss under varying spreading resistance $R_s$ and junction capacitance $C_j$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spreading Resistance $R_s$ (Ω)</span><span class="ctrl-val" id="pc5_rs_val">35 Ω</span></div>
                    <input type="range" class="ctrl-slider" id="pc5_rs" min="10" max="150" step="5" value="35" oninput="document.getElementById('pc5_rs_val').innerText = this.value + ' Ω'; updateLab_pointcontact_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Capacitance $C_j$ (fF)</span><span class="ctrl-val" id="pc5_cj_val">40 fF</span></div>
                    <input type="range" class="ctrl-slider" id="pc5_cj" min="10" max="200" step="10" value="40" oninput="document.getElementById('pc5_cj_val').innerText = this.value + ' fF'; updateLab_pointcontact_5();">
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
                <div class="ro-label">RF Cutoff Frequency $f_c$</div>
                <div class="ro-val" id="pc5_fc">113.7 GHz</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Noise Figure (1 kHz)</div>
                <div class="ro-val" id="pc5_nf">46.2 dB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Rectification @ 10 GHz</div>
                <div class="ro-val" id="pc5_rec">98.8%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Knowledge Check: Microwave Dynamics & Noise</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l5_q1">
            <div class="quiz-q-text">1. Why was the 1/f flicker noise figure so high in point-contact transistors compared to modern planar devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l5_q1', 0)">A) Extremely high current density near the microscopic needle tip modulated by dense unpassivated surface trap states.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q1', 1)">B) Germanium atoms naturally vibrate at audio frequencies.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q1', 2)">C) Because the gold wire was too soft.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q1', 3)">D) Because vacuum tubes absorbed all the room's noise.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l5_q2">
            <div class="quiz-q-text">2. What is the microwave cutoff frequency $f_c$ formula for a diode with spreading resistance $R_s$ and junction capacitance $C_j$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l5_q2', 0)">A) $f_c = \frac{1}{2\pi R_s C_j}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q2', 1)">B) $f_c = 2\pi R_s C_j$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q2', 2)">C) $f_c = \frac{R_s}{C_j}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q2', 3)">D) $f_c = \sqrt{R_s C_j}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l5_q3">
            <div class="quiz-q-text">3. What was the primary commercial reason Western Electric and Bell Labs phased out point contacts in favor of junction transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l5_q3', 0)">A) Mechanical instability under shock and environmental moisture degradation causing poor manufacturing yield.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q3', 1)">B) Gold foil was banned by international law.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q3', 2)">C) Point contacts used too much battery power.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l5_q3', 3)">D) Vacuum tubes became 100 times smaller.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Point Contact & Microwave Dynamics</h4>
            <p>Conferred for graduate mastery of high-frequency microwave admittance, Hooge 1/f noise modeling, and solid-state device reliability physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: QUANTUM POINT CONTACTS (QPCS) & LANDAUER FORMALISM -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral PhD</div>
            <div class="level-title">Quantum Point Contacts (QPCs) & Landauer Formalism</div>
            <div class="level-subtitle">Explore 1D electron waveguides, split-gate electrostatic constrictions, and Landauer-Büttiker conductance quantization ($2e^2/h$).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Split-Gate 2D Electron Gas Constriction</h3>
                <p>In modern mesoscopic physics, the 'point contact' evolved from a crude wire needle into a lithographic <strong>Quantum Point Contact (QPC)</strong>.</p>
                <p>In a GaAs/AlGaAs heterostructure hosting a high-mobility 2D Electron Gas (2DEG), negative voltages applied to a pair of split metal surface gates deplete the 2DEG beneath, leaving an ultra-narrow 1D constriction.</p>
                <ul>
                    <li><strong>Fermi Wavelength:</strong> $\lambda_F \approx 40\ \text{nm}$ in a 2DEG (comparable to the electrostatic constriction width!).</li><li><strong>Transverse Modes:</strong> The constriction acts as an electron waveguide with quantized transverse subbands.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Quantized 1D Subband Energies: } E_n = \left(n - \frac{1}{2}\right) \hbar \omega_y + \frac{\hbar^2 k_x^2}{2 m^*}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>The Landauer Conductance Formula ($G = N \frac{2e^2}{h}$)</h3>
                <p>In 1988, Bart van Wees at Delft and David Wharam at Cambridge discovered that as split-gate voltage is made less negative, electrical conductance rises in discrete, perfectly flat steps of $2e^2/h \approx 77.48\ \mu\text{S}$.</p>
                <p>Each step corresponds to exactly one additional 1D transverse waveguide mode crossing below the Fermi energy $E_F$.</p>
                <ul>
                    <li><strong>Quantum of Conductance:</strong> $G_0 = \frac{2e^2}{h} = \frac{1}{12,906.4\ \Omega}$.</li><li><strong>Ballistic Transport:</strong> When channel length is shorter than the mean free path ($L < l_e \sim 10\ \mu\text{m}$), electrons transmit with transmission probability $\mathcal{T}_n = 1$ without scattering!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Landauer Conductance: } G = \frac{2e^2}{h} \sum_{n=1}^N \mathcal{T}_n \xrightarrow{\mathcal{T}_n = 1} N \frac{2e^2}{h}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>The '0.7 Structure' & Many-Body Electron Spin</h3>
                <p>Below the first quantized plateau ($G < 2e^2/h$), experimental conductance curves exhibit an anomalous shoulder near $0.7 \times (2e^2/h)$ at non-zero temperatures.</p>
                <p>This '0.7 structure' is one of the most studied phenomena in mesoscopic physics, originating from spontaneous electron spin polarization and Kondo-like many-body screening in the 1D constriction.</p>
                <ul>
                    <li><strong>Spin Degeneracy Lifted:</strong> Exchange interactions favor parallel spin alignment at low carrier density.</li><li><strong>Qubit Readout:</strong> Modern QPCs and single-electron transistors (SETs) serve as ultra-sensitive charge sensors for spin qubits in quantum computers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Spin-Polarized Conductance: } G_{\text{polarized}} = \frac{e^2}{h} \approx 0.5 G_0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 6</div>
            <div class="lab-title">QPC Split-Gate Conductance Staircase Simulator</div>
            <div class="lab-subtitle">Sweep split-gate voltage $V_{sg}$ and temperature $T$ to observe the Landauer conductance quantization steps in units of $2e^2/h$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Split-Gate Voltage $V_{sg}$ (V)</span><span class="ctrl-val" id="pc6_vsg_val">-1.1 V</span></div>
                    <input type="range" class="ctrl-slider" id="pc6_vsg" min="-2.0" max="-0.2" step="0.05" value="-1.1" oninput="document.getElementById('pc6_vsg_val').innerText = this.value + ' V'; updateLab_pointcontact_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cryogenic Temp $T$ (K)</span><span class="ctrl-val" id="pc6_temp_val">0.3 K</span></div>
                    <input type="range" class="ctrl-slider" id="pc6_temp" min="0.1" max="10.0" step="0.1" value="0.3" oninput="document.getElementById('pc6_temp_val').innerText = this.value + ' K'; updateLab_pointcontact_6();">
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
                <div class="ro-label">Transmitted Modes $N$</div>
                <div class="ro-val" id="pc6_modes">3</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conductance $G$</div>
                <div class="ro-val" id="pc6_cond">232.4 µS</div>
            </div>            <div class="readout-item">
                <div class="ro-label">In Units of $2e²/h$</div>
                <div class="ro-val" id="pc6_units">3.00 G₀</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Knowledge Check: Quantum Point Contacts</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l6_q1">
            <div class="quiz-q-text">1. What is the fundamental quantum of electrical conductance ($G_0 = 2e^2/h$) observed in ballistic Quantum Point Contacts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l6_q1', 0)">A) Approximately $77.48\ \mu\text{S}$ ($1 / 12,906\ \Omega$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q1', 1)">B) Exactly $1.0\ \Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q1', 2)">C) $100\ \text{Siemens}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q1', 3)">D) Zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l6_q2">
            <div class="quiz-q-text">2. In a GaAs/AlGaAs heterostructure 2DEG, what enables clean ballistic transport through a QPC without scattering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l6_q2', 0)">A) The channel length is significantly shorter than the electron mean free path ($L \ll l_e$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q2', 1)">B) Electrons move faster than the speed of light.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q2', 2)">C) The semiconductor has no atoms.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q2', 3)">D) The crystal is heated to $1000^\circ\text{C}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l6_q3">
            <div class="quiz-q-text">3. What modern application utilizes Quantum Point Contacts in cutting-edge semiconductor hardware?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l6_q3', 0)">A) Ultra-sensitive non-invasive charge sensors for reading out spin qubits in quantum computers.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q3', 1)">B) Power supply transformers for kitchen ovens.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q3', 2)">C) Lightbulbs in automotive headlights.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l6_q3', 3)">D) Mechanical car brakes.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Point Contact & Quantum Transport</h4>
            <p>Conferred for doctoral mastery of 1D ballistic electron waveguides, Landauer-Büttiker conductance quantization, and qubit charge readout.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SINGLE-ATOM TRANSISTORS & SCANNING PROBE LITHOGRAPHY -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Single-Atom Transistors & Scanning Probe Lithography</div>
            <div class="level-subtitle">From 1947 millimeter point contacts to atomic-scale Scanning Tunneling Microscope (STM) hydrogen depassivation lithography.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>75 Years of Point Contact Scaling</h3>
                <p>The point contact began in 1947 as a 50 µm macroscopic razor blade wedge. Over 75 years, it has scaled down by 500,000× to the ultimate limit of solid-state physics: a single atomic contact.</p>
                <p>Scanning Probe Microscopes (STM / AFM) use atomically sharp tungsten or platinum-iridium tips to manipulate individual atoms on a silicon crystal surface.</p>
                <ul>
                    <li><strong>1947 Wedge Contact:</strong> Area $\sim 10^{-6}\ \text{cm}^2$ ($10^{10}$ atoms).</li><li><strong>Modern STM Atomic Tip:</strong> Area $\sim 10^{-15}\ \text{cm}^2$ (1 single atom at the apex!).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Spatial Scaling Factor: } \frac{A_{1947}}{A_{\text{atomic}}} > 10^9 \text{ (9 orders of magnitude)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Single-Atom Transistor Fabricated by STM</h3>
                <p>Pioneered by Michelle Simmons' group at the University of New South Wales, the single-atom transistor is patterned on a silicon (100) surface passivated with an atomic monolayer of hydrogen.</p>
                <p>An STM tip applies voltage pulses to desorb exactly one or two hydrogen atoms. Phosphine gas ($\text{PH}_3$) is dosed, incorporating a single donor phosphorus atom into the vacant silicon lattice site with sub-nanometer atomic precision.</p>
                <ul>
                    <li><strong>Deterministic Doping:</strong> Zero random dopant fluctuation (RDF) because exactly one dopant atom is placed.</li><li><strong>Coulomb Blockade:</strong> Operates at millikelvin temperatures governed by single-electron charging energy $E_c = e^2 / (2 C_{\Sigma})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Single-Electron Charging Energy: } E_c = \frac{e^2}{2 C_{\Sigma}} \gg k_B T$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Scanning Spreading Resistance Microscopy (SSRM)</h3>
                <p>In modern commercial 2nm and 3nm wafer foundries, the original 1947 point contact principle survives as the ultimate inline dopant profiling metrology: SSRM.</p>
                <p>A conductive diamond-coated AFM tip is pressed onto cross-sectioned GAA nanosheets under gigapascal pressures, measuring spreading resistance with sub-nanometer spatial resolution.</p>
                <ul>
                    <li><strong>Sub-nm Resolution:</strong> Resolves source/drain epitaxial dopant abruptness down to $1\ \text{nm/decade}$.</li><li><strong>Direct Lineage:</strong> The same spreading resistance formula derived in 1948 directly calculates carrier concentrations in 2026.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{SSRM Carrier Profiling: } n(x,y) = \frac{1}{4 q \mu(n) r_c R_{\text{measured}}(x,y)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Point Contact Lab 7</div>
            <div class="lab-title">Single-Atom Transistor & Coulomb Blockade Diamond Simulator</div>
            <div class="lab-subtitle">Simulate single-electron charging energy $E_c$, gate capacitance $C_g$, and the Coulomb blockade conductance oscillations of an atomic transistor.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Island Capacitance $C_\Sigma$ (aF)</span><span class="ctrl-val" id="pc7_csum_val">2.0 aF</span></div>
                    <input type="range" class="ctrl-slider" id="pc7_csum" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('pc7_csum_val').innerText = this.value + ' aF'; updateLab_pointcontact_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_g$ (mV)</span><span class="ctrl-val" id="pc7_vgate_val">10 mV</span></div>
                    <input type="range" class="ctrl-slider" id="pc7_vgate" min="-50" max="50" step="2" value="10" oninput="document.getElementById('pc7_vgate_val').innerText = this.value + ' mV'; updateLab_pointcontact_7();">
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
                <div class="ro-label">Charging Energy $E_c$</div>
                <div class="ro-val" id="pc7_ec">40.1 meV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Max Operating Temp</div>
                <div class="ro-val" id="pc7_tmax">46.5 K</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Charge State</div>
                <div class="ro-val" id="pc7_state">Coulomb Blockade (N=0)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Knowledge Check: Atomic Point Contacts & Fellow Mastery</div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l7_q1">
            <div class="quiz-q-text">1. How does hydrogen depassivation lithography using an STM tip create a single-atom transistor in silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l7_q1', 0)">A) The STM tip desorbs a single hydrogen atom from a silicon surface, allowing a single phosphine ($\text{PH}_3$) molecule to bond deterministically into the lattice.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q1', 1)">B) The tip hammers silicon with high-voltage lightning until a crater forms.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q1', 2)">C) The tip heats the entire silicon wafer until all atoms evaporate.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q1', 3)">D) The tip injects liquid mercury into the computer.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l7_q2">
            <div class="quiz-q-text">2. What physical condition is required to observe Coulomb blockade in an atomic single-electron transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l7_q2', 0)">A) Single-electron charging energy must far exceed thermal energy ($E_c = e^2 / (2C_\Sigma) \gg k_B T$).</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q2', 1)">B) The temperature must be above $500^\circ\text{C}$.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q2', 2)">C) The transistor must have zero electrical capacitance.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q2', 3)">D) The battery voltage must exceed 10,000 Volts.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pc_l7_q3">
            <div class="quiz-q-text">3. How does the 1947 point-contact principle directly survive in modern 2nm/3nm semiconductor wafer metrology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pc_l7_q3', 0)">A) Through Scanning Spreading Resistance Microscopy (SSRM), using an AFM diamond point contact to map dopant carrier profiles.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q3', 1)">B) Modern foundries still use cat-whisker radios to communicate between fab cleanrooms.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q3', 2)">C) High-end CPUs are soldered together using gold foil wedges.</button>                <button class="quiz-option" onclick="checkQuiz('pc_l7_q3', 3)">D) It does not survive; point contacts were completely forgotten.</button>
            </div>
            <div class="quiz-explanation" id="exp-pc_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Point Contact & Quantum Contact Fellow</h4>
            <p>Conferred for lifetime mastery across 75 years of point-contact evolution: from 1947 Bell Labs germanium crystals to quantum point contacts and atomic-scale single-electron transistors.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Point Contact & Quantum Contact Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PC-L1-00000000-VERIFIED</div>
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
    "pc_l1_q1": {
        "correct": 0,
        "exp": "Correct! John Bardeen and Walter Brattain built the point-contact amplifier at Bell Labs in December 1947 under William Shockley's research group."
    },
    "pc_l1_q2": {
        "correct": 1,
        "exp": "Correct! Refining metallurgical silicon to semiconductor-grade purity was unsolved in the 1940s, while germanium crystals could be grown cleanly."
    },
    "pc_l1_q3": {
        "correct": 1,
        "exp": "Correct! Brattain sliced the gold foil wedge with a razor blade to achieve a microscopic gap of ~50 \u00b5m so injected carriers could diffuse across."
    },
    "pc_l2_q1": {
        "correct": 0,
        "exp": "Correct! Bardeen's breakthrough was recognizing that surface states trapped charges, shielding the bulk semiconductor from external electric fields."
    },
    "pc_l2_q2": {
        "correct": 1,
        "exp": "Correct! Forward-biasing the emitter injects minority holes into the n-type bulk, which diffuse toward the reverse-biased collector."
    },
    "pc_l2_q3": {
        "correct": 0,
        "exp": "Correct! John R. Pierce at Bell Labs coined 'transistor' as a contraction of 'transfer resistor', describing how input signal modulates output resistance."
    },
    "pc_l3_q1": {
        "correct": 0,
        "exp": "Correct! High-current electrical discharge momentarily melts a micro-puddle beneath the collector tip, forming a localized p-n junction with high gain."
    },
    "pc_l3_q2": {
        "correct": 0,
        "exp": "Correct! The tiny point contact area yielded extremely small capacitance ($C_j < 0.1\\text{ pF}$), enabling gigahertz microwave mixer operation."
    },
    "pc_l3_q3": {
        "correct": 0,
        "exp": "Correct! The delicate mechanical pressure contact was vulnerable to physical vibration, thermal expansion, and surface humidity."
    },
    "pc_l4_q1": {
        "correct": 0,
        "exp": "Correct! Integrating concentric resistance shells radiating from a disc contact into semi-infinite space yields $R_s = \\rho / (4 r_c)$."
    },
    "pc_l4_q2": {
        "correct": 1,
        "exp": "Correct! Because carriers traverse the gap purely by random Brownian diffusion, transit time scales with the square of the distance: $\\tau \\approx s^2 / (2D)$."
    },
    "pc_l4_q3": {
        "correct": 1,
        "exp": "Correct! Because $f_\\alpha = D_p / (\\pi s^2)$, halving $s$ boosts cutoff frequency by a factor of four ($2^2 = 4$)."
    },
    "pc_l5_q1": {
        "correct": 0,
        "exp": "Correct! Giant current densities ($>10^5\\text{ A/cm}^2$) concentrated at unpassivated surface traps generated severe McWhorter 1/f resistance fluctuations."
    },
    "pc_l5_q2": {
        "correct": 0,
        "exp": "Correct! $f_c = 1 / (2\\pi R_s C_j)$ represents the frequency where RF displacement current through $C_j$ equals conduction current through $R_s$."
    },
    "pc_l5_q3": {
        "correct": 0,
        "exp": "Correct! Mechanical spring whiskers shifted under shock and humidity, leading to yields below 25%, whereas junction transistors were rugged solid crystal sandwiches."
    },
    "pc_l6_q1": {
        "correct": 0,
        "exp": "Correct! $2e^2/h \\approx 77.48\\ \\mu\\text{S}$ is the fundamental conductance quantum for a single 1D spin-degenerate transverse subband."
    },
    "pc_l6_q2": {
        "correct": 0,
        "exp": "Correct! High-mobility modulation-doped heterostructures achieve mean free paths $l_e > 10\\ \\mu\\text{m}$, far exceeding the sub-micron QPC constriction."
    },
    "pc_l6_q3": {
        "correct": 0,
        "exp": "Correct! QPCs positioned adjacent to quantum dots detect single electron tunneling events with sub-microsecond resolution for qubit readout."
    },
    "pc_l7_q1": {
        "correct": 0,
        "exp": "Correct! Hydrogen resist STM lithography selectively depassivates hydrogen at atomic resolution, enabling single-dopant phosphorus incorporation."
    },
    "pc_l7_q2": {
        "correct": 0,
        "exp": "Correct! To prevent thermal fluctuations from washing out single-electron charging steps, $E_c = e^2 / (2C_\\Sigma)$ must be significantly greater than $k_B T$."
    },
    "pc_l7_q3": {
        "correct": 0,
        "exp": "Correct! SSRM presses a nanoscale conductive diamond point contact onto wafer cross-sections, using classical spreading resistance to profile 2nm nanosheet dopants."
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
    }
}

// Certificate Data
var certData = {
    "1": {
        "title": "Junior Point Contact Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the historic 1947 Bell Labs breakthrough, two-whisker geometry, and solid-state amplification fundamentals."
    },
    "2": {
        "title": "Certified Surface State & Injection Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrated mastery of Bardeen surface states, Fermi-level pinning, and minority carrier hole injection physics."
    },
    "3": {
        "title": "Point Contact Metallurgy & Forming Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastery of whisker contact pressure, collector electrical pulse forming, and microwave mixer diode dynamics."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Point Contact Physics",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for undergraduate mastery of spreading resistance electrostatics, diffusion continuity equations, and alpha transit cutoff dynamics."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Point Contact & Microwave Dynamics",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for graduate mastery of high-frequency microwave admittance, Hooge 1/f noise modeling, and solid-state device reliability physics."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Point Contact & Quantum Transport",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for doctoral mastery of 1D ballistic electron waveguides, Landauer-B\u00fcttiker conductance quantization, and qubit charge readout."
    },
    "7": {
        "title": "Distinguished Point Contact & Quantum Contact Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across 75 years of point-contact evolution: from 1947 Bell Labs germanium crystals to quantum point contacts and atomic-scale single-electron transistors."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_pointcontact_1() {

                    var s = parseFloat(document.getElementById('pc1_spacing').value);
                    var f = parseFloat(document.getElementById('pc1_force').value);
                    var eff = Math.max(5, Math.min(98, 100 * Math.exp(-s / 120) * (f > 20 && f < 80 ? 1 : 0.6)));
                    var gain = (eff / 100 * 22).toFixed(1);
                    var status = "Optimal Amplification";
                    if (s > 140) status = "Weak Coupling (Too Far)";
                    else if (f < 20) status = "Intermittent Contact";
                    else if (f > 75) status = "Crystal Lattice Crushed";
                    document.getElementById('pc1_gain').innerText = gain + "×";
                    document.getElementById('pc1_eff').innerText = Math.round(eff) + "%";
                    document.getElementById('pc1_status').innerText = status;
                    
}
function updateLab_pointcontact_2() {

                    var ie = parseFloat(document.getElementById('pc2_ie').value);
                    var dss = parseFloat(document.getElementById('pc2_dss').value);
                    var alpha = Math.max(0.4, 0.96 - (dss * 0.015));
                    var ic = (ie * alpha).toFixed(2);
                    var pgain = Math.round(alpha * alpha * 55);
                    document.getElementById('pc2_ic').innerText = ic + " mA";
                    document.getElementById('pc2_alpha').innerText = alpha.toFixed(2);
                    document.getElementById('pc2_pgain').innerText = pgain + "×";
                    
}
function updateLab_pointcontact_3() {

                    var v = parseFloat(document.getElementById('pc3_vpulse').value);
                    var t = parseFloat(document.getElementById('pc3_tpulse').value);
                    var energy = (v * v / 100 * t * 0.1).toFixed(1);
                    var r = (Math.sqrt(energy) * 1.0).toFixed(1);
                    var alpha = (0.5 + (energy > 5 && energy < 40 ? (energy * 0.045) : 0.2)).toFixed(2);
                    if (energy > 50) alpha = "0.15 (Burned Out!)";
                    document.getElementById('pc3_energy').innerText = energy + " mJ";
                    document.getElementById('pc3_radius').innerText = r + " µm";
                    document.getElementById('pc3_alpha').innerText = alpha;
                    
}
function updateLab_pointcontact_4() {

                    var rho = parseFloat(document.getElementById('pc4_rho').value);
                    var rc = parseFloat(document.getElementById('pc4_rc').value) * 1e-4; // cm
                    var s = parseFloat(document.getElementById('pc4_s').value) * 1e-4; // cm
                    var Dp = 49.0; // cm2/s in Ge
                    var Rs = Math.round(rho / (4 * rc));
                    var tau = (s * s / (2 * Dp) * 1e9).toFixed(1); // ns
                    var fa = (Dp / (Math.PI * s * s) / 1e6).toFixed(2); // MHz
                    document.getElementById('pc4_rs').innerText = Rs.toLocaleString() + " Ω";
                    document.getElementById('pc4_tau').innerText = tau + " ns";
                    document.getElementById('pc4_fa').innerText = fa + " MHz";
                    
}
function updateLab_pointcontact_5() {

                    var rs = parseFloat(document.getElementById('pc5_rs').value);
                    var cj = parseFloat(document.getElementById('pc5_cj').value) * 1e-15; // F
                    var fc = (1 / (2 * Math.PI * rs * cj) / 1e9).toFixed(1); // GHz
                    var nf = (30 + 10 * Math.log10(rs) + (cj * 1e15 * 0.05)).toFixed(1);
                    var f_op = 10.0; // 10 GHz
                    var rec = Math.max(5, Math.min(99.5, 100 / (1 + Math.pow(f_op / parseFloat(fc), 2)))).toFixed(1);
                    document.getElementById('pc5_fc').innerText = fc + " GHz";
                    document.getElementById('pc5_nf').innerText = nf + " dB";
                    document.getElementById('pc5_rec').innerText = rec + "%";
                    
}
function updateLab_pointcontact_6() {

                    var vsg = parseFloat(document.getElementById('pc6_vsg').value);
                    var T = parseFloat(document.getElementById('pc6_temp').value);
                    var G0 = 77.48; // uS
                    // Ef - Vsg mapping
                    var effV = (vsg + 2.0) * 2.5; // 0 to 4.5
                    var rawN = effV;
                    var N = Math.floor(rawN);
                    var frac = rawN - N;
                    // thermal broadening Fermi-Dirac
                    var smearing = Math.min(1.0, T * 0.15);
                    var smoothedN = N + (frac > 0.8 ? (frac - 0.8) / 0.2 : 0);
                    if (smearing > 0.3) smoothedN = rawN;
                    var totalG = (smoothedN * G0).toFixed(1);
                    document.getElementById('pc6_modes').innerText = Math.round(smoothedN);
                    document.getElementById('pc6_cond').innerText = totalG + " µS";
                    document.getElementById('pc6_units').innerText = smoothedN.toFixed(2) + " G₀";
                    
}
function updateLab_pointcontact_7() {

                    var csum = parseFloat(document.getElementById('pc7_csum').value) * 1e-18; // F
                    var vg = parseFloat(document.getElementById('pc7_vgate').value);
                    var q = 1.602e-19;
                    var kb = 1.38e-23;
                    var ec_joules = (q * q) / (2 * csum);
                    var ec_mev = (ec_joules / q * 1000).toFixed(1);
                    var tmax = (ec_joules / (10 * kb)).toFixed(1);
                    var n_ind = (vg / 20).toFixed(1);
                    var state = "Coulomb Blockade (OFF)";
                    if (Math.abs(Math.sin(vg * 0.15)) > 0.85) state = "Single-Electron Tunneling Peak (ON)";
                    document.getElementById('pc7_ec').innerText = ec_mev + " meV";
                    document.getElementById('pc7_tmax').innerText = tmax + " K";
                    document.getElementById('pc7_state').innerText = state;
                    
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
        renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            renderMath();
            clearInterval(mathInterval);
        }
    }, 150);
    updateLab_pointcontact_1();
    updateLab_pointcontact_2();
    updateLab_pointcontact_3();
    updateLab_pointcontact_4();
    updateLab_pointcontact_5();
    updateLab_pointcontact_6();
    updateLab_pointcontact_7();
    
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
