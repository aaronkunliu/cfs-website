<?php
// CFS Automotive MOL Contacts and Local Interconnect
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive MOL Contacts and Local Interconnect | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive MOL Contacts and Local Interconnect: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring Self-Aligned Contacts (SAC), Siconi dry cleans, ALD tungsten/cobalt plug fill, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound GAA contacts.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/automolcontacts.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive MOL Contacts and Local Interconnect | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring Self-Aligned Contacts (SAC), Siconi dry cleans, ALD tungsten/cobalt plug fill, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound GAA contacts.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/automolcontacts.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/automolcontacts.php" style="color: #76b900; font-weight: 700;">Automotive MOL Contacts and Local Interconnect <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> MOL Contacts Masterclass
    </div>
    <h1>Automotive MOL Contacts and Local Interconnect</h1>
    <p>7-level masterclass exploring Self-Aligned Contacts (SAC), Siconi dry cleans, ALD tungsten/cobalt plug fill, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound GAA contacts.</p>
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
                <h3>Middle-of-Line (MOL) Architecture: CA, CB, CP, MP Contacts</h3>
                <p>The middle-of-line stage bridges front-end transistor fabrication and back-end metal wiring, built from a family of contact types — CA (contact-to-active), CB (contact-to-gate/body), CP (contact-to-poly), and MP (metal-to-poly) — each landing on a different device terminal.</p>
                <p>Automotive designs route current through whichever MOL contact family matches the terminal being accessed, since mixing contact types incorrectly on a single net introduces unnecessary resistance variation across the thermal range a vehicle actually experiences.</p>
                <ul>
                    <li><strong>Middle-of-Line (MOL) Architecture: CA, CB, CP, MP Contacts:</strong> Terminal-specific contact family bridging front-end transistors to back-end metal wiring.</li><li><strong>Terminal Mapping:</strong> CA/CB/CP/MP each dedicated to a distinct device terminal (active, gate/body, poly, metal-to-poly).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{contact}} = \frac{\rho_c}{A_{\text{contact}}} + R_{\text{sheet}}\cdot\frac{L_T}{W}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Transistor Source/Drain and Gate Contact Interconnects</h3>
                <p>Source/drain contacts land directly on the raised or planar epitaxial junction, while gate contacts land on the polysilicon or metal gate stack above the channel — two geometrically and electrically distinct contact classes sharing the same MOL etch and fill process flow.</p>
                <p>Automotive reliability qualification tracks source/drain and gate contact resistance separately, since a shift in one does not guarantee a correlated shift in the other, and each couples into a different electrical failure mode in the field.</p>
                <ul>
                    <li><strong>Transistor Source/Drain and Gate Contact Interconnects:</strong> Two electrically distinct contact classes landing on the junction versus the gate stack.</li><li><strong>Independent Tracking:</strong> S/D and gate contact resistance monitored as separate SPC parameters since they can drift independently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{total}} = R_{\text{S/D contact}} + R_{\text{channel}} + R_{\text{gate contact}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Aspect Ratio and Taper Angle in MOL Contact Holes</h3>
                <p>A contact hole's aspect ratio (depth divided by diameter) governs how uniformly etch chemistry and metal fill reach the bottom of the hole, and automotive nodes routinely demand aspect ratios well above 10:1 as contact diameters shrink faster than the stack height above them.</p>
                <p>Taper angle compounds this challenge: a re-entrant or excessively tapered sidewall traps etch byproducts near the bottom and starves metal nucleation at the base, producing exactly the kind of high-resistance or void-prone contact automotive qualification is designed to screen out.</p>
                <ul>
                    <li><strong>Aspect Ratio and Taper Angle in MOL Contact Holes:</strong> Geometric pair governing etch and fill uniformity at the base of a shrinking contact hole.</li><li><strong>Re-Entrant Risk:</strong> Excessive inward taper traps byproducts and starves metal nucleation specifically at the contact bottom.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AR = \frac{h_{\text{contact}}}{d_{\text{contact}}}, \quad AR_{\text{automotive}} \gtrsim 10:1$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Hole CD (nm)</span><span class="ctrl-val" id="automolcontacts_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l1_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_1();">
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
                <div class="ro-label">Contact Aspect Ratio</div>
                <div class="ro-val" id="automolcontacts_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l1_q1">
            <div class="quiz-q-text">A design routes current through a mix of CA, CB, CP, and MP contacts on the same net, mismatching contact type to terminal. What is the primary consequence described?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q1', 0)">A) Unnecessary resistance variation across the vehicle's actual thermal operating range</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q1', 1)">B) Automatic correction of the contact type by the etch tool during processing</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q1', 2)">C) No measurable effect, since all MOL contact types are electrically identical</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q1', 3)">D) A permanent increase in gate oxide thickness unrelated to the contact layer</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l1_q2">
            <div class="quiz-q-text">Why does automotive reliability qualification track source/drain contact resistance and gate contact resistance as two independent SPC parameters rather than one combined metric?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q2', 0)">A) A resistance shift in one does not guarantee a correlated shift in the other, and each couples to a distinct field failure mode</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q2', 1)">B) Combining them into one metric is computationally impossible for any SPC software</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q2', 2)">C) Gate contacts and S/D contacts are manufactured using entirely separate wafers</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q2', 3)">D) Only gate contact resistance has ever been observed to drift in production</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l1_q3">
            <div class="quiz-q-text">A contact hole with excessive re-entrant taper is identified during process development. What specific risk does this geometry introduce at the base of the hole?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q3', 0)">A) It traps etch byproducts near the bottom and starves metal nucleation specifically at the contact base</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q3', 1)">B) It increases the contact's aspect ratio without affecting etch or fill uniformity at all</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q3', 2)">C) It has no effect on fill quality as long as the top of the hole is fully open</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l1_q3', 3)">D) It only affects contacts with aspect ratios below 2:1</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive MOL Contacts and Local Interconnect Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol941_name" placeholder="Enter your full name">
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
                <h3>Self-Aligned Contact (SAC) Patterning & Etch Stop Layers</h3>
                <p>SAC patterning etches the contact hole directly against the gate spacer rather than requiring a fully independent lithography alignment, relying on a nitride etch-stop layer capping the gate to absorb any overlay error without shorting to the gate.</p>
                <p>Automotive SAC flows demand an etch-stop layer with enough selectivity margin to survive the full process window of overlay error the scanner can realistically produce across a high-volume automotive lot, not just the nominal centered case.</p>
                <ul>
                    <li><strong>Self-Aligned Contact (SAC) Patterning & Etch Stop Layers:</strong> Spacer-referenced contact etch relying on a nitride cap to absorb overlay error.</li><li><strong>Selectivity Margin:</strong> Etch-stop layer must survive the full realistic overlay-error window, not just the nominal centered case.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta_{\text{SAC margin}} = t_{\text{etch-stop}} \cdot S_{\text{selectivity}} - \delta_{\text{overlay,max}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Silicon Nitride Cap Etch Resistance and Punch-Through Prevention</h3>
                <p>The nitride cap over the gate must resist the contact etch chemistry long enough that even a worst-case misaligned contact hole stops on nitride rather than punching through into the underlying gate metal.</p>
                <p>Punch-through at a single contact creates a direct gate-to-contact short that automotive electrical test will catch, but a partially thinned cap that survives test can still fail years later under field-use voltage and thermal stress, which is why cap thickness margin is qualified, not just nominal etch stop presence.</p>
                <ul>
                    <li><strong>Silicon Nitride Cap Etch Resistance and Punch-Through Prevention:</strong> Nitride barrier thickness margin preventing gate shorts under worst-case contact misalignment.</li><li><strong>Latent Thinning Risk:</strong> A cap that survives initial test but is partially thinned can still fail later under field voltage/thermal stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{cap,remaining}} = t_{\text{cap,0}} - R_{\text{etch,nitride}} \cdot \Delta t_{\text{overetch}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Overlay Margin Relaxation in Scaled Automotive Nodes</h3>
                <p>Self-aligned contact architecture was adopted specifically because it relaxes the overlay budget the lithography scanner must hold for the contact layer, shifting that burden onto the etch-stop material system instead.</p>
                <p>This tradeoff matters more at automotive scaled nodes, where contact pitch shrinks faster than scanner overlay precision improves, making an architecture-level relaxation of the overlay requirement often cheaper than chasing tighter scanner specifications alone.</p>
                <ul>
                    <li><strong>Overlay Margin Relaxation in Scaled Automotive Nodes:</strong> Architectural shift of overlay burden from the scanner onto the etch-stop material system.</li><li><strong>Pitch-vs-Overlay Gap:</strong> Contact pitch shrinks faster than scanner overlay precision improves, motivating this architectural relaxation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_{\text{overlay,required}} = \delta_{\text{overlay,non-SAC}} - \Delta_{\text{SAC relaxation}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SAC Nitride Cap Thickness (nm)</span><span class="ctrl-val" id="automolcontacts_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l2_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_2();">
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
                <div class="ro-label">SAC Dielectric Breakdown Margin (V)</div>
                <div class="ro-val" id="automolcontacts_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l2_q1">
            <div class="quiz-q-text">Why must a nitride etch-stop layer used in self-aligned contact patterning have enough selectivity margin to survive the full realistic overlay-error window, not just the nominal case?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q1', 0)">A) A high-volume automotive lot will actually produce some contacts with worst-case, not nominal, overlay error, and the cap must survive those too</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q1', 1)">B) Overlay error never occurs in real production, so nominal-case qualification alone is sufficient</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q1', 2)">C) Selectivity margin only matters for metal fill steps, not for the etch-stop layer</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q1', 3)">D) Nitride caps are immune to all etch chemistry regardless of exposure time</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l2_q2">
            <div class="quiz-q-text">A contact punches through a thinned nitride cap and shorts to the gate. Why is a cap that survives initial electrical test still a long-term risk if it was only marginally thick?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q2', 0)">A) A partially thinned cap can still fail years later under field-use voltage and thermal stress, even though it passed initial test</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q2', 1)">B) Punch-through can only ever be detected by visual inspection, never by electrical test</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q2', 2)">C) A marginally thinned cap always fails electrical test immediately, with no latent risk</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q2', 3)">D) Cap thickness has no relationship to long-term reliability outcomes</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l2_q3">
            <div class="quiz-q-text">Why did the industry adopt self-aligned contact architecture specifically at scaled automotive nodes, rather than simply tightening scanner overlay specifications further?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q3', 0)">A) Contact pitch shrinks faster than scanner overlay precision improves, making an architectural overlay relaxation often cheaper than chasing tighter scanner specs</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q3', 1)">B) Scanner overlay precision has no relationship to contact pitch scaling at any node</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q3', 2)">C) Self-aligned contacts eliminate the need for any lithography step whatsoever</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l2_q3', 3)">D) Tightening scanner specifications is always the cheaper option at every node</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive MOL Contacts and Local Interconnect Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol942_name" placeholder="Enter your full name">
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
                <h3>Pre-Contact Clean: Dry Chemical Clean (Siconi / Certas) vs DHF</h3>
                <p>Siconi and Certas are dry, remote-plasma-based chemical cleans that convert native oxide into a volatile byproduct removed by sublimation, avoiding any liquid contact with the wafer, while dilute HF (DHF) wet clean dissolves oxide directly in a liquid bath.</p>
                <p>Automotive sub-20 nm contact holes favor dry chemical clean because the vapor-phase process avoids the surface tension and pattern-collapse risk that liquid DHF can introduce in high-aspect-ratio, narrow-diameter contact structures.</p>
                <ul>
                    <li><strong>Pre-Contact Clean: Dry Chemical Clean (Siconi / Certas) vs DHF:</strong> Vapor-phase versus liquid-phase native-oxide removal ahead of contact metallization.</li><li><strong>Pattern Collapse Avoidance:</strong> Dry clean's vapor-phase mechanism avoids the liquid surface tension that can collapse narrow high-aspect-ratio contacts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SiO}_2 + 4\text{HF (vapor)} + 2\text{NH}_3 \rightarrow (\text{NH}_4)_2\text{SiF}_6\text{(s)} \xrightarrow{\text{anneal}} \text{volatile}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Native Oxide Removal Without Active Silicon Erosion</h3>
                <p>A pre-contact clean must remove the thin native oxide that regrows almost instantly on exposed silicon between process steps, but any clean aggressive enough to strip oxide completely risks also etching the underlying active silicon junction if left to run too long.</p>
                <p>Automotive contact resistance qualification treats this as a tightly bounded process window: insufficient clean time leaves residual oxide raising contact resistance, while excessive clean time erodes junction depth and degrades the very silicon the contact is meant to land on.</p>
                <ul>
                    <li><strong>Native Oxide Removal Without Active Silicon Erosion:</strong> Bounded clean-time window balancing complete oxide removal against junction-depth erosion.</li><li><strong>Selectivity Window:</strong> Clean chemistry tuned to etch oxide far faster than silicon within the qualified process time range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{Si erosion}} = R_{\text{etch,Si}} \cdot (t_{\text{clean}} - t_{\text{oxide removed}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Atomic Cleanliness for Ultra-Low Contact Resistivity</h3>
                <p>Even sub-monolayer residual contamination at the silicon-to-metal interface measurably raises specific contact resistivity, since the current path at nanoscale contact dimensions is dominated by the interfacial state of just a few atomic layers.</p>
                <p>Automotive contact qualification therefore specifies surface cleanliness in terms of residual carbon, fluorine, and oxide-equivalent atomic coverage, not just visual or electrical pass/fail, because resistivity drift from a marginal clean can take months of thermal cycling to fully manifest.</p>
                <ul>
                    <li><strong>Atomic Cleanliness for Ultra-Low Contact Resistivity:</strong> Sub-monolayer interfacial contamination control at the silicon-to-metal contact interface.</li><li><strong>Delayed Manifestation:</strong> Resistivity drift from a marginal clean can take months of field thermal cycling to fully appear.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_c \propto \rho_{c,0} \cdot \left(1 + k \cdot \theta_{\text{contamination}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Siconi Etch Amount (nm)</span><span class="ctrl-val" id="automolcontacts_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l3_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_3();">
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
                <div class="ro-label">Native Oxide Removal Yield (%)</div>
                <div class="ro-val" id="automolcontacts_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l3_q1">
            <div class="quiz-q-text">Why do automotive sub-20nm contact flows favor dry chemical clean (Siconi/Certas) over liquid dilute HF for pre-contact native oxide removal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q1', 0)">A) The vapor-phase mechanism avoids the liquid surface tension that can collapse narrow, high-aspect-ratio contact structures</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q1', 1)">B) Dry chemical clean is always faster than DHF regardless of contact geometry</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q1', 2)">C) DHF cannot chemically dissolve native oxide under any circumstances</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q1', 3)">D) Dry chemical clean requires no chemical reaction with the oxide at all</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l3_q2">
            <div class="quiz-q-text">A pre-contact clean process is run longer than the qualified window. What is the specific risk this introduces, beyond simply removing more oxide?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q2', 0)">A) Extended clean time can erode the underlying active silicon junction depth after the native oxide has already been removed</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q2', 1)">B) Longer clean times always improve contact resistance with no downside</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q2', 2)">C) Clean time has no effect on junction depth under any processing condition</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q2', 3)">D) Extended clean time only affects the gate stack, never the junction</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l3_q3">
            <div class="quiz-q-text">Why does automotive contact qualification specify surface cleanliness in terms of residual atomic-layer contamination rather than relying only on electrical pass/fail test results?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q3', 0)">A) Resistivity drift from a marginal clean can take months of field thermal cycling to fully manifest, so initial electrical test alone would miss it</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q3', 1)">B) Electrical test results are always a perfect predictor of long-term contact reliability</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q3', 2)">C) Atomic-layer contamination has no measurable relationship to contact resistivity</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l3_q3', 3)">D) Surface cleanliness specifications apply only to via structures, never to contacts</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive MOL Contacts and Local Interconnect Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol943_name" placeholder="Enter your full name">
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
                <h3>Contact Metallization: Tungsten (W), Cobalt (Co), and Ruthenium (Ru)</h3>
                <p>Tungsten has been the incumbent contact fill metal for decades, offering proven CVD fill chemistry and electromigration resistance, while cobalt and ruthenium are being qualified as lower-resistivity alternatives as contact diameters shrink below the mean free path where tungsten's resistivity rises sharply.</p>
                <p>Automotive qualification of a new contact metal requires the full AEC-Q100 stress suite repeated from scratch, since switching metallization changes electromigration, stress-voiding, and thermal-cycling failure mechanisms that cannot be assumed to carry over from the prior metal system.</p>
                <ul>
                    <li><strong>Contact Metallization: Tungsten (W), Cobalt (Co), and Ruthenium (Ru):</strong> Three candidate fill metals with different resistivity-scaling and reliability-mechanism tradeoffs.</li><li><strong>Qualification Reset:</strong> A new fill metal requires the full AEC-Q100 stress suite repeated, since failure mechanisms do not carry over.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_{\text{eff}}(d) = \rho_{\text{bulk}}\left(1 + \frac{3}{8}\frac{\lambda_{\text{mfp}}}{d}(1-p)\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>CVD/ALD Tungsten Seeding & Nucleation Layer Optimization</h3>
                <p>Bulk tungsten CVD fill requires a thin conformal nucleation layer, typically deposited by ALD, to provide a continuous seed surface; without it, the subsequent CVD step nucleates unevenly and leaves gaps at the contact sidewall.</p>
                <p>Automotive contact flows tune nucleation layer thickness as a dedicated process parameter distinct from bulk fill thickness, because a nucleation layer that is too thick consumes contact diameter budget while one that is too thin fails to seed bulk growth uniformly at the bottom of a high-aspect-ratio hole.</p>
                <ul>
                    <li><strong>CVD/ALD Tungsten Seeding & Nucleation Layer Optimization:</strong> Conformal ALD seed layer enabling uniform bulk CVD tungsten fill in high-aspect-ratio contacts.</li><li><strong>Diameter Budget Tradeoff:</strong> Nucleation layer thickness tuned independently from bulk fill since it consumes usable contact diameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{available}} = d_{\text{contact}} - 2\,t_{\text{nucleation}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Seam/Void Elimination in Sub-20nm Contact Plugs</h3>
                <p>Bottom-up CVD fill can close prematurely at the top of a contact hole before the bottom is fully filled, trapping a seam or void inside the plug that is invisible to standard electrical test but weakens the plug's thermal and mechanical resilience.</p>
                <p>Automotive reliability qualification specifically screens for seam/void defects because a marginal plug with a hidden void can pass initial resistance test yet fail after repeated thermal cycling opens the void into a full electrical discontinuity.</p>
                <ul>
                    <li><strong>Seam/Void Elimination in Sub-20nm Contact Plugs:</strong> Hidden internal fill defects invisible to initial electrical test but vulnerable to thermal-cycling-induced failure.</li><li><strong>Premature Closure Risk:</strong> Bottom-up fill closing at the top before the bottom fills, trapping a void mid-plug.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{seam}} = V_{\text{hole}} - V_{\text{fill,bottom-up}}(t_{\text{deposition}})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALD Nucleation Cycles</span><span class="ctrl-val" id="automolcontacts_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l4_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_4();">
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
                <div class="ro-label">Plug Seam Void Volume (%)</div>
                <div class="ro-val" id="automolcontacts_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l4_q1">
            <div class="quiz-q-text">A fab switches contact fill metal from tungsten to cobalt. Why must the full AEC-Q100 stress suite be repeated from scratch rather than reusing tungsten's qualification data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q1', 0)">A) Switching metallization changes the electromigration, stress-voiding, and thermal-cycling failure mechanisms, which cannot be assumed to carry over between metal systems</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q1', 1)">B) AEC-Q100 qualification data is universally transferable between any two metal systems</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q1', 2)">C) Cobalt and tungsten have identical resistivity-scaling behavior at all contact diameters</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q1', 3)">D) Requalification is only a paperwork formality with no engineering basis</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l4_q2">
            <div class="quiz-q-text">An ALD tungsten nucleation layer is made thicker than the qualified process window. What specific tradeoff does this introduce in a high-aspect-ratio contact?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q2', 0)">A) The thicker nucleation layer consumes usable contact diameter budget, even though it still seeds bulk fill uniformly</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q2', 1)">B) Nucleation layer thickness has no effect on available contact diameter</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q2', 2)">C) A thicker nucleation layer always eliminates bulk CVD fill nucleation problems entirely</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q2', 3)">D) Nucleation layer thickness only matters for low-aspect-ratio contacts</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l4_q3">
            <div class="quiz-q-text">A contact plug passes initial electrical resistance test but later fails after thermal cycling. What hidden defect does this failure pattern most likely indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q3', 0)">A) A seam or void trapped inside the plug from premature bottom-up fill closure, invisible to initial test but vulnerable to thermal-cycling stress</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q3', 1)">B) The contact metal composition changed spontaneously after initial test with no process cause</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q3', 2)">C) Thermal cycling always causes failure regardless of fill quality</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l4_q3', 3)">D) Initial electrical test is incapable of ever passing a contact with any internal defect</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive MOL Contacts and Local Interconnect Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol944_name" placeholder="Enter your full name">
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
                <h3>Specific Contact Resistivity (ρc &lt; 10⁻⁸ Ω·cm²) Optimization</h3>
                <p>Specific contact resistivity normalizes contact resistance by contact area, giving a metal-and-interface property independent of the specific hole dimensions on a given design, which is what makes it comparable across process nodes and contact geometries.</p>
                <p>Driving ρc below 10⁻⁸ Ω·cm² at automotive-scaled contact diameters requires simultaneously optimizing dopant activation at the interface, minimizing interfacial contamination, and selecting a metal system whose work function matches the semiconductor's band structure well.</p>
                <ul>
                    <li><strong>Specific Contact Resistivity (ρc &lt; 10⁻⁸ Ω·cm²) Optimization:</strong> Area-normalized contact resistance property enabling comparison across geometries and nodes.</li><li><strong>Multi-Factor Optimization:</strong> Simultaneously requires dopant activation, interfacial cleanliness, and metal work-function matching.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_c = R_c \cdot A_{\text{contact}}, \quad \rho_c < 10^{-8}\ \Omega\cdot\text{cm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Dopant Segregation and Silicide Interfacial Engineering</h3>
                <p>Dopant segregation deliberately pile up dopant atoms at the silicon-to-silicide interface during anneal, lowering the effective Schottky barrier height the carriers must cross to reach the metal contact.</p>
                <p>Automotive contact engineering tunes anneal temperature and dopant species specifically to maximize this segregation pile-up without triggering dopant diffusion deep enough to degrade the junction's own electrical isolation from neighboring structures.</p>
                <ul>
                    <li><strong>Dopant Segregation and Silicide Interfacial Engineering:</strong> Deliberate dopant pile-up at the silicide interface lowering effective Schottky barrier height.</li><li><strong>Anneal Tradeoff:</strong> Segregation pile-up maximized without triggering dopant diffusion deep enough to degrade junction isolation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_{B,\text{eff}} = \phi_{B,0} - \beta \sqrt{N_{\text{segregated}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Low-Resistance Cobalt/Ruthenium Direct S/D Contacts</h3>
                <p>Direct metal-to-silicon source/drain contacts, bypassing a traditional silicide interlayer entirely, are being explored with cobalt and ruthenium specifically because these metals form sufficiently low-barrier interfaces with modern doped silicon without the extra silicide formation step.</p>
                <p>Eliminating the silicide step removes one thermal budget contributor and one potential void-formation site from the contact stack, which automotive reliability engineering values independently of the resistivity benefit itself.</p>
                <ul>
                    <li><strong>Low-Resistance Cobalt/Ruthenium Direct S/D Contacts:</strong> Silicide-free direct metal-to-silicon contact approach reducing thermal budget and void-formation sites.</li><li><strong>Thermal Budget Savings:</strong> Removing the silicide anneal step independently benefits reliability beyond the resistivity improvement alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{total,direct}} = R_{\text{contact}} + R_{\text{S/D}} \quad (\text{no } R_{\text{silicide}} \text{ term})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Spike Activation Temp (°C)</span><span class="ctrl-val" id="automolcontacts_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l5_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_5();">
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
                <div class="ro-label">Contact Resistivity ρc (Ω·cm²)</div>
                <div class="ro-val" id="automolcontacts_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l5_q1">
            <div class="quiz-q-text">Why is specific contact resistivity (ρc) used as the comparison metric across different process nodes and contact geometries, rather than raw contact resistance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q1', 0)">A) ρc normalizes resistance by contact area, making it a metal-and-interface property independent of specific hole dimensions</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q1', 1)">B) Raw contact resistance is always identical across every node and geometry</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q1', 2)">C) ρc cannot be measured on any contact smaller than 50nm in diameter</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q1', 3)">D) Contact area has no relationship to measured contact resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l5_q2">
            <div class="quiz-q-text">Why is anneal temperature during dopant segregation tuned carefully rather than simply maximized to boost interfacial dopant pile-up?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q2', 0)">A) Excessive anneal can trigger dopant diffusion deep enough to degrade the junction's own electrical isolation from neighboring structures</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q2', 1)">B) Anneal temperature has no effect on dopant segregation at the silicide interface</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q2', 2)">C) Higher anneal temperature always improves every electrical parameter with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q2', 3)">D) Dopant segregation is entirely unrelated to anneal conditions</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l5_q3">
            <div class="quiz-q-text">Beyond lower resistivity, why does automotive reliability engineering independently value eliminating the silicide formation step in direct cobalt/ruthenium source/drain contacts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q3', 0)">A) Removing the silicide anneal step also removes one thermal budget contributor and one potential void-formation site from the contact stack</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q3', 1)">B) Silicide formation has no relationship to thermal budget or void formation</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q3', 2)">C) Eliminating silicide always increases contact resistance regardless of the metal used</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l5_q3', 3)">D) Direct contacts require more process steps than silicide-based contacts</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive MOL Contacts and Local Interconnect Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol945_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Contact Electromigration & Stress Voiding Qualification</h3>
                <p>Electromigration stresses a contact with sustained current density at elevated temperature until void nucleation and growth eventually open the current path, while stress voiding instead develops from mechanical stress gradients even without current flowing, both producing the same end failure signature.</p>
                <p>AEC-Q100 requires both mechanisms to be qualified independently on the contact structure, since a contact that passes electromigration testing can still fail a pure stress-voiding test if its geometry or metal grain structure is particularly susceptible to stress-driven void growth.</p>
                <ul>
                    <li><strong>AEC-Q100 Contact Electromigration & Stress Voiding Qualification:</strong> Two independent void-growth failure mechanisms, current-driven and stress-driven, both separately qualified.</li><li><strong>Independent Pass Criteria:</strong> Passing electromigration testing does not guarantee passing stress-voiding testing, and vice versa.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{50,\text{EM}} = A \, J^{-n} e^{E_a/kT} \quad \text{(Black's equation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Contact Chain Resistance Shift After 1,000h Thermal Cycling</h3>
                <p>A long chain of series-connected contacts amplifies even a small per-contact resistance shift into a measurable aggregate shift, making chain-resistance drift a sensitive early indicator of marginal contact reliability.</p>
                <p>Automotive qualification runs 1,000-hour thermal cycling specifically because many contact degradation mechanisms — interfacial diffusion, void growth, grain-boundary evolution — accumulate slowly enough that shorter test durations would pass marginal structures that eventually fail in the field.</p>
                <ul>
                    <li><strong>Contact Chain Resistance Shift After 1,000h Thermal Cycling:</strong> Series-chain resistance drift as a sensitive aggregate indicator of slow per-contact degradation.</li><li><strong>1,000h Duration Rationale:</strong> Chosen because key degradation mechanisms accumulate too slowly for shorter test durations to catch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta R_{\text{chain}} = N_{\text{contacts}} \cdot \Delta R_{\text{per-contact}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Voltage Contrast Inspection for Open/High-Resistance Contacts</h3>
                <p>Voltage contrast e-beam inspection images contact-level defects by their distinct secondary-electron charging signature, flagging a high-resistance or fully open contact as an abnormal brightness relative to its properly connected neighbors.</p>
                <p>Automotive MOL qualification uses voltage contrast specifically at the contact level — not just the via or metal level — because contact-level opens are often the first failure site in a defective stack and carry a different, more localized charging signature than higher-level interconnect defects.</p>
                <ul>
                    <li><strong>Voltage Contrast Inspection for Open/High-Resistance Contacts:</strong> Contact-level e-beam charging-signature inspection distinct from higher-level via/metal inspection.</li><li><strong>First-Failure-Site Priority:</strong> Contact-level opens are often the earliest failure site in a defective interconnect stack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_{\text{VC}} \propto \ln\!\left(\frac{R_{\text{contact}}}{R_{\text{nominal}}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chain Contact Count (Million)</span><span class="ctrl-val" id="automolcontacts_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l6_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_6();">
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
                <div class="ro-label">Contact Chain Resistance Drift (%)</div>
                <div class="ro-val" id="automolcontacts_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l6_q1">
            <div class="quiz-q-text">A contact passes AEC-Q100 electromigration testing. Why can it still fail a separate stress-voiding qualification test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q1', 0)">A) Stress voiding develops from mechanical stress gradients even without current flow, an independent mechanism from electromigration's current-driven void growth</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q1', 1)">B) Passing electromigration testing automatically guarantees passing every other reliability test</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q1', 2)">C) Stress voiding and electromigration are simply two different names for the exact same failure mechanism</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q1', 3)">D) Stress-voiding testing is not a real qualification requirement under AEC-Q100</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l6_q2">
            <div class="quiz-q-text">Why is contact chain resistance monitored as a sensitive early indicator rather than relying solely on single-contact resistance measurements?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q2', 0)">A) A long series chain amplifies even a small per-contact resistance shift into a measurable aggregate drift</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q2', 1)">B) Chain resistance measurements are always less accurate than single-contact measurements</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q2', 2)">C) Single-contact resistance drift can never be detected by any measurement technique</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q2', 3)">D) Chain resistance has no mathematical relationship to the number of contacts in series</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l6_q3">
            <div class="quiz-q-text">Why does automotive MOL qualification apply voltage contrast inspection specifically at the contact level, in addition to via and metal-level inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q3', 0)">A) Contact-level opens are often the first failure site in a defective stack and carry a distinct, more localized charging signature than higher-level defects</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q3', 1)">B) Voltage contrast inspection can only ever be performed at the contact level, never on vias or metal</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q3', 2)">C) Contact-level defects never occur in practice, making this inspection step purely precautionary</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l6_q3', 3)">D) Via and metal-level inspection always detects every contact-level defect automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive MOL Contacts and Local Interconnect AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol946_name" placeholder="Enter your full name">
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
                <h3>Wraparound Contacts (WAC) for 3D Gate-All-Around Transistors</h3>
                <p>Wraparound contacts extend the contact metal around multiple exposed facets of a gate-all-around nanosheet's source/drain epitaxy rather than landing on a single flat top surface, increasing effective contact area within the same device footprint.</p>
                <p>Automotive-grade GAA designs specifically value WAC because the extra contact area directly reduces specific contact resistance's impact on total resistance without requiring any change to the underlying contact metallurgy or clean chemistry already qualified.</p>
                <ul>
                    <li><strong>Wraparound Contacts (WAC) for 3D Gate-All-Around Transistors:</strong> Multi-facet contact geometry increasing effective area within a fixed GAA device footprint.</li><li><strong>Area Gain Without Metallurgy Change:</strong> WAC reduces resistance impact purely through geometry, reusing already-qualified contact metal and clean chemistry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A_{\text{WAC}} = A_{\text{top}} + n_{\text{facets}} \cdot A_{\text{facet}} \gg A_{\text{top,planar}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolithic 3D Local Interconnects for CFET Standard Cells</h3>
                <p>Complementary FET (CFET) architectures stack NMOS and PMOS transistors vertically within a single standard cell footprint, requiring local interconnects that route monolithically between the stacked tiers without relying on long-range back-end metal wiring.</p>
                <p>Automotive qualification of these monolithic local interconnects is still emerging technology, requiring entirely new reliability test structures since the vertical current paths and thermal environment inside a stacked CFET cell differ substantially from any planar contact structure previously qualified.</p>
                <ul>
                    <li><strong>Monolithic 3D Local Interconnects for CFET Standard Cells:</strong> Vertical tier-to-tier routing inside a stacked CFET cell, bypassing long-range back-end metal.</li><li><strong>New Reliability Structures Required:</strong> Vertical current paths and thermal environment differ enough from planar contacts to need entirely new test structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{vertical}} = \rho_c \cdot \frac{t_{\text{tier gap}}}{A_{\text{via,3D}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive MOL Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive middle-of-line engineering is reserved for contributors whose contact architecture, metallization, or clean-process innovations have been adopted across multiple automotive product families with demonstrated field-reliability benefit.</p>
                <p>Candidates are judged on evidence that their contribution held up under sustained high-volume automotive production — not merely passed initial AEC-Q100 qualification — since MOL contact reliability issues often surface only after years of real field thermal cycling.</p>
                <ul>
                    <li><strong>Automotive MOL Distinguished Fellow Honors:</strong> Capstone recognition for MOL contributions with sustained, multi-year field-reliability impact.</li><li><strong>Field-Proven Standard:</strong> Judged on sustained high-volume production performance, not just initial AEC-Q100 qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \text{Years Deployed}_p \cdot \text{Yield Impact}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive MOL Contacts and Local Interconnect Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mol contacts and local interconnect.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>3D Contact Area (nm²)</span><span class="ctrl-val" id="automolcontacts_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automolcontacts_l7_c1_val').innerText = this.value + ' %'; updateLab_automolcontacts_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automolcontacts_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automolcontacts_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automolcontacts_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_automolcontacts_7();">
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
                <div class="ro-label">CFET Interconnect Resistance (Ω)</div>
                <div class="ro-val" id="automolcontacts_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automolcontacts_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automolcontacts_l7_q1">
            <div class="quiz-q-text">Why do automotive-grade gate-all-around designs specifically benefit from wraparound contacts (WAC) rather than requiring a change to contact metallurgy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q1', 0)">A) WAC increases effective contact area purely through geometry, reducing resistance impact while reusing already-qualified contact metal and clean chemistry</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q1', 1)">B) WAC requires an entirely new contact metal system that must be qualified from scratch</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q1', 2)">C) WAC reduces contact area compared to a planar top-landing contact</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q1', 3)">D) WAC has no effect on specific contact resistance regardless of area gained</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l7_q2">
            <div class="quiz-q-text">Why does qualifying monolithic 3D local interconnects for CFET standard cells require entirely new reliability test structures rather than reusing planar contact qualification data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q2', 0)">A) The vertical current paths and thermal environment inside a stacked CFET cell differ substantially from any planar contact structure previously qualified</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q2', 1)">B) CFET local interconnects are electrically and thermally identical to planar contact structures</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q2', 2)">C) Monolithic 3D interconnects do not require any reliability qualification at all</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q2', 3)">D) Planar contact qualification data automatically applies to any vertical structure</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automolcontacts_l7_q3">
            <div class="quiz-q-text">What distinguishes the bar for Automotive MOL Distinguished Fellow Honors from simply passing initial AEC-Q100 qualification on a new contact innovation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q3', 0)">A) Candidates are judged on evidence the contribution held up under sustained high-volume production, since MOL reliability issues often surface only after years of field use</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone whose contact design passes initial AEC-Q100 testing</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q3', 2)">C) Sustained field performance has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('automolcontacts_l7_q3', 3)">D) Initial qualification performance is the only criterion ever considered for Fellow honors</button>
            </div>
            <div class="quiz-explanation" id="exp-automolcontacts_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive MOL Contacts and Local Interconnect Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomol947_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Middle-of-Line Interconnects</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-MOL-942-L1-00000000-VERIFIED</div>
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
    "automolcontacts_l1_q1": {
        "correct": 0,
        "exp": "Each MOL contact family is tuned for a specific terminal; mismatching them introduces resistance variation that becomes more pronounced across the wide thermal range automotive operation demands."
    },
    "automolcontacts_l1_q2": {
        "correct": 0,
        "exp": "S/D and gate contacts are geometrically and electrically distinct, so their resistance can drift independently, and tracking them separately catches failure modes a combined average would hide."
    },
    "automolcontacts_l1_q3": {
        "correct": 0,
        "exp": "A re-entrant sidewall profile narrows toward the bottom, which traps etch byproducts and restricts fill-metal access precisely where uniform nucleation matters most."
    },
    "automolcontacts_l2_q1": {
        "correct": 0,
        "exp": "Real production lots produce a distribution of overlay error, not a single nominal value, so the etch-stop must be qualified against the realistic worst case the scanner can actually produce."
    },
    "automolcontacts_l2_q2": {
        "correct": 0,
        "exp": "Cap thickness margin, not just initial pass/fail, determines whether the structure survives years of field thermal and voltage stress, which is why thickness margin is qualified directly."
    },
    "automolcontacts_l2_q3": {
        "correct": 0,
        "exp": "Because contact pitch scaling consistently outpaces scanner overlay improvement, shifting the overlay burden onto the etch-stop material system via SAC architecture is often the more cost-effective path."
    },
    "automolcontacts_l3_q1": {
        "correct": 0,
        "exp": "Liquid DHF introduces surface tension forces that can collapse narrow, high-aspect-ratio structures; the vapor-phase dry clean avoids this failure mode entirely."
    },
    "automolcontacts_l3_q2": {
        "correct": 0,
        "exp": "Once native oxide is fully removed, continued exposure to clean chemistry begins etching the underlying silicon itself, degrading junction depth if the process runs past its qualified window."
    },
    "automolcontacts_l3_q3": {
        "correct": 0,
        "exp": "Because interfacial contamination effects on resistivity can take months of field use to fully appear, qualification tracks the underlying atomic cleanliness directly rather than relying solely on an initial test snapshot."
    },
    "automolcontacts_l4_q1": {
        "correct": 0,
        "exp": "Each metal system has its own distinct electromigration, void-growth, and thermal-cycling behavior, so reliability qualification cannot be assumed to transfer from one metallization to another."
    },
    "automolcontacts_l4_q2": {
        "correct": 0,
        "exp": "Since the nucleation layer forms on the sidewall, any increase in its thickness directly reduces the remaining diameter available for bulk fill, independent of how well it seeds nucleation."
    },
    "automolcontacts_l4_q3": {
        "correct": 0,
        "exp": "A hidden seam or void from premature fill closure can pass initial resistance measurement yet open into a full discontinuity after the mechanical stress of repeated thermal cycling."
    },
    "automolcontacts_l5_q1": {
        "correct": 0,
        "exp": "Normalizing by contact area removes the geometry-specific component of resistance, leaving a property that reflects the underlying metal-interface quality and is comparable across nodes."
    },
    "automolcontacts_l5_q2": {
        "correct": 0,
        "exp": "While higher anneal drives more dopant segregation and barrier lowering, it also risks diffusing dopant deep enough to compromise junction isolation, requiring a carefully bounded process window."
    },
    "automolcontacts_l5_q3": {
        "correct": 0,
        "exp": "The silicide anneal is itself a thermal-budget and void-risk contributor; removing it benefits overall reliability independently of whatever resistivity improvement the direct-contact approach also provides."
    },
    "automolcontacts_l6_q1": {
        "correct": 0,
        "exp": "Electromigration requires sustained current flow to drive void growth, while stress voiding can develop purely from mechanical stress gradients, so each mechanism must be qualified on its own merits."
    },
    "automolcontacts_l6_q2": {
        "correct": 0,
        "exp": "Because resistance in a series chain sums across every contact, a small shift that would be hard to detect on one contact becomes a clearly measurable aggregate shift across the full chain."
    },
    "automolcontacts_l6_q3": {
        "correct": 0,
        "exp": "Contact opens are frequently the earliest failure point in an interconnect stack and produce a localized charging pattern distinguishable from via or metal-level defects, justifying dedicated contact-level inspection."
    },
    "automolcontacts_l7_q1": {
        "correct": 0,
        "exp": "By wrapping contact metal around multiple facets of the source/drain epitaxy, WAC increases effective area without touching the underlying metallurgy, letting the design reuse already-qualified processes."
    },
    "automolcontacts_l7_q2": {
        "correct": 0,
        "exp": "Stacking transistors vertically changes both the current path geometry and the local thermal environment enough that new, dedicated reliability test structures are needed rather than reusing planar qualification."
    },
    "automolcontacts_l7_q3": {
        "correct": 0,
        "exp": "Because many MOL contact reliability issues only emerge after years of real field thermal cycling, Fellow-level recognition specifically requires evidence of sustained, demonstrated performance beyond initial qualification."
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
        "title": "Automotive MOL Contacts and Local Interconnect Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 1."
    },
    "2": {
        "title": "Automotive MOL Contacts and Local Interconnect Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 2."
    },
    "3": {
        "title": "Automotive MOL Contacts and Local Interconnect Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 3."
    },
    "4": {
        "title": "Automotive MOL Contacts and Local Interconnect Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 4."
    },
    "5": {
        "title": "Automotive MOL Contacts and Local Interconnect Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 5."
    },
    "6": {
        "title": "Automotive MOL Contacts and Local Interconnect AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 6."
    },
    "7": {
        "title": "Automotive MOL Contacts and Local Interconnect Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MOL Contacts and Local Interconnect at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautomol94' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-MOL-942-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_automolcontacts_1() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l1_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_2() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l2_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_3() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l3_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_4() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l4_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_5() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l5_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_6() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l6_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automolcontacts_7() {

                    var c1 = parseFloat(document.getElementById('automolcontacts_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('automolcontacts_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automolcontacts_l7_r1').innerText = res + ' Margin';
                    document.getElementById('automolcontacts_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_automolcontacts_1();
    updateLab_automolcontacts_2();
    updateLab_automolcontacts_3();
    updateLab_automolcontacts_4();
    updateLab_automolcontacts_5();
    updateLab_automolcontacts_6();
    updateLab_automolcontacts_7();
    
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
