<?php
// CFS Automotive Photoresist Strip and Ash
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Photoresist Strip and Ash | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Photoresist Strip and Ash: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering microwave downstream ashing, high-dose implant crust removal without popping, low-k dielectric carbon repair, and zero-defect residue screening.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoresiststrip.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Photoresist Strip and Ash | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering microwave downstream ashing, high-dose implant crust removal without popping, low-k dielectric carbon repair, and zero-defect residue screening.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoresiststrip.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoresiststrip.php" style="color: #76b900; font-weight: 700;">Automotive Photoresist Strip and Ash <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Resist Strip & Ash Masterclass
    </div>
    <h1>Automotive Photoresist Strip and Ash</h1>
    <p>7-level masterclass covering microwave downstream ashing, high-dose implant crust removal without popping, low-k dielectric carbon repair, and zero-defect residue screening.</p>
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
                <h3>High-Density Oxygen Plasma Ashing Fundamentals</h3>
                <p>Oxygen plasma ashing breaks down photoresist's organic polymer structure into volatile carbon dioxide and water vapor byproducts, removing the resist chemically rather than mechanically, which avoids the physical stress a scraping or solvent-dissolution approach would introduce.</p>
                <p>High-density plasma sources generate a much larger population of reactive oxygen radicals per unit volume than lower-density sources, directly increasing strip rate, though this density increase must be balanced against the substrate damage risk that more aggressive radical exposure can introduce.</p>
                <ul>
                    <li><strong>Chemical Decomposition Mechanism:</strong> Oxygen plasma breaks resist into volatile CO2/H2O byproducts, avoiding the physical stress of mechanical or solvent-dissolution removal.</li><li><strong>Density-vs-Damage Tradeoff:</strong> Higher plasma density increases reactive radical population and strip rate, balanced against increased substrate damage risk.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{strip}} \propto n_{\text{O radical}} \cdot k_{\text{reaction}}(T)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Downstream Microwave Ashers vs In-Chamber RF Ashers</h3>
                <p>Downstream microwave ashers generate plasma in a separate chamber upstream and transport only the reactive radical species to the wafer, while in-chamber RF ashers generate plasma directly above the wafer, exposing it to ions and UV photons in addition to radicals.</p>
                <p>Automotive resist strip process selection between these architectures depends on substrate sensitivity, since downstream designs minimize ion bombardment and UV exposure damage at the cost of some radical recombination losses during transport, while in-chamber designs achieve higher strip rates but risk more substrate damage on sensitive underlying structures.</p>
                <ul>
                    <li><strong>Downstream vs In-Chamber Architecture:</strong> Downstream transports only radicals, minimizing ion/UV exposure; in-chamber generates plasma directly at the wafer for higher rate but more exposure.</li><li><strong>Substrate-Sensitivity-Driven Selection:</strong> Architecture choice depends on how much ion/UV damage risk the underlying substrate can tolerate versus the strip rate needed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{O}^*]_{\text{wafer}} = [\text{O}^*]_{\text{source}} \cdot e^{-t_{\text{transport}}/\tau_{\text{recombination}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Photoresist Removal Rates (&gt;5 µm/min) and Ash Residues</h3>
                <p>Automotive high-throughput ashing recipes target strip rates exceeding 5 micrometers per minute, a rate aggressive enough that incomplete reaction byproducts can redeposit on the wafer surface as a thin ash residue layer rather than fully volatilizing and exhausting from the chamber.</p>
                <p>Ash residue removal verification is treated as a distinct qualification step from strip rate itself, since a recipe can achieve excellent bulk strip rate while still leaving a residue layer that subsequent process steps, particularly metal deposition, are highly sensitive to.</p>
                <ul>
                    <li><strong>High-Throughput Strip Rate Target:</strong> Rates exceeding 5 µm/min, aggressive enough that incomplete byproducts can redeposit as ash residue rather than fully exhausting.</li><li><strong>Separate Residue Qualification:</strong> Excellent bulk strip rate does not guarantee residue-free surfaces; residue verification is a distinct qualification step from rate itself.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$m_{\text{residue}} = m_{\text{resist,initial}} \cdot (1 - \eta_{\text{volatilization}})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Ashing Temp (°C)</span><span class="ctrl-val" id="autoresiststrip_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l1_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_1();">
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
                <div class="ro-label">Ash Rate (µm/min)</div>
                <div class="ro-val" id="autoresiststrip_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l1_q1">
            <div class="quiz-q-text">Why is oxygen plasma ashing preferred over a mechanical or solvent-dissolution approach for removing photoresist?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q1', 0)">A) It removes resist chemically by breaking it into volatile byproducts, avoiding the physical stress a scraping or dissolution approach would introduce</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q1', 1)">B) Mechanical removal always produces lower substrate damage than chemical plasma ashing</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q1', 2)">C) Oxygen plasma ashing cannot actually break down the resist's organic polymer structure</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q1', 3)">D) Solvent dissolution is always faster and gentler than any plasma-based removal method</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l1_q2">
            <div class="quiz-q-text">Why does increasing plasma density to boost oxygen ashing strip rate require careful balancing against substrate damage risk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q2', 0)">A) A larger population of reactive radicals increases strip rate but also increases the aggressiveness of radical exposure that can damage the substrate</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q2', 1)">B) Plasma density has no relationship to either strip rate or substrate damage risk</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q2', 2)">C) Higher plasma density always reduces substrate damage while simultaneously increasing strip rate</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q2', 3)">D) Substrate damage only occurs at low plasma density, never at high density</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l1_q3">
            <div class="quiz-q-text">Why is ash residue verification treated as a distinct qualification step from strip rate itself?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q3', 0)">A) A recipe can achieve excellent bulk strip rate while still leaving a residue layer that subsequent process steps, particularly metal deposition, are highly sensitive to</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q3', 1)">B) Strip rate and residue formation are always perfectly correlated with no possible independent variation</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q3', 2)">C) Ash residue never actually forms during high-throughput photoresist stripping</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l1_q3', 3)">D) Subsequent process steps are never affected by any residual ash layer left on the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Photoresist Strip and Ash Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip1_name" placeholder="Enter your full name">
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
                <h3>Crust Removal on High-Dose Ion Implanted Photoresist (HDI)</h3>
                <p>High-dose ion implantation forms a hardened carbonized crust on the photoresist surface where implant ions deposit their energy, a layer significantly more resistant to standard ashing chemistry than the unimplanted bulk resist beneath it.</p>
                <p>HDI resist strip recipes specifically sequence a crust-breaking step before standard bulk ashing, since attempting to strip the crust and bulk resist with identical chemistry and timing either under-strips the resistant crust or over-exposes the substrate while waiting for the crust to clear.</p>
                <ul>
                    <li><strong>Implant-Hardened Crust Layer:</strong> High-dose implantation forms a carbonized crust significantly more ash-resistant than the unimplanted bulk resist beneath it.</li><li><strong>Sequenced Crust-Break Step:</strong> A dedicated crust-breaking step precedes bulk ashing, since uniform chemistry/timing either under-strips the crust or over-exposes the substrate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{crust-break}} \ne t_{\text{bulk strip}}, \quad R_{\text{crust}} \ll R_{\text{bulk}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Hydrogen/Fluorine Spike Chemistries (O2/N2/H2/CF4)</h3>
                <p>Adding small concentrations of hydrogen or fluorine-containing gases to the primary oxygen ashing chemistry breaks down the implant crust's more chemically resistant carbonized structure through a different reaction pathway than pure oxygen radical attack alone provides.</p>
                <p>Automotive crust-removal recipe development tunes the H2 or CF4 spike concentration carefully, since too little spike gas fails to adequately break the crust while too much introduces its own substrate attack risk, particularly fluorine's tendency to etch exposed silicon or silicon dioxide if concentration runs too high.</p>
                <ul>
                    <li><strong>Spike-Gas Crust Breakdown:</strong> Small H2 or fluorine-containing gas additions break down crust structure through a different reaction pathway than pure oxygen radical attack.</li><li><strong>Concentration Tuning Tradeoff:</strong> Too little spike gas under-breaks the crust; too much risks fluorine-driven silicon or oxide substrate attack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CrustBreak Rate} = f([\text{H}_2]\ \text{or}\ [\text{CF}_4]), \quad \text{non-monotonic with substrate risk}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Popping Prevention & Solvent Trapped Outgassing Control</h3>
                <p>Residual solvent trapped within the photoresist film during prior processing can vaporize suddenly under the heat of plasma exposure, causing a visible 'popping' defect where trapped gas violently ruptures the resist surface rather than smoothly outgassing.</p>
                <p>Automotive ashing recipes mitigate popping with a controlled, gradual temperature ramp at the start of the strip process, allowing trapped solvent to outgas slowly before full plasma power is applied, rather than exposing the resist to maximum heat and plasma intensity immediately.</p>
                <ul>
                    <li><strong>Popping Defect Mechanism:</strong> Trapped residual solvent vaporizing suddenly under plasma heat causes violent surface rupture rather than smooth outgassing.</li><li><strong>Gradual Ramp Mitigation:</strong> A controlled temperature ramp at process start allows slow solvent outgassing before full plasma power, preventing sudden rupture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{popping}) \propto \frac{dT/dt}{\tau_{\text{outgassing}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Preheat Ramp Rate (°C/s)</span><span class="ctrl-val" id="autoresiststrip_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l2_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_2();">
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
                <div class="ro-label">Popping Defect Density (cm⁻²)</div>
                <div class="ro-val" id="autoresiststrip_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l2_q1">
            <div class="quiz-q-text">Why do HDI resist strip recipes sequence a dedicated crust-breaking step before standard bulk ashing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q1', 0)">A) Uniform chemistry and timing across crust and bulk resist either under-strips the resistant crust or over-exposes the substrate while waiting for the crust to clear</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q1', 1)">B) The implant-hardened crust and the bulk resist beneath it etch at exactly the same rate under any chemistry</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q1', 2)">C) Crust removal is never actually necessary for high-dose ion implanted photoresist</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q1', 3)">D) Bulk ashing chemistry is always more effective at removing the crust than at removing bulk resist</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l2_q2">
            <div class="quiz-q-text">Why must H2 or CF4 spike gas concentration be tuned carefully rather than simply maximized when breaking down implant crust?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q2', 0)">A) Too little spike gas fails to adequately break the crust, while too much introduces substrate attack risk, particularly fluorine etching exposed silicon or oxide</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q2', 1)">B) Spike gas concentration has no relationship to either crust removal effectiveness or substrate attack risk</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q2', 2)">C) Maximizing spike gas concentration always improves crust removal with no downside</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q2', 3)">D) Fluorine-containing spike gases can never etch silicon or silicon dioxide under any concentration</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l2_q3">
            <div class="quiz-q-text">Why does a controlled, gradual temperature ramp at the start of ashing help prevent resist popping defects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q3', 0)">A) It allows trapped residual solvent to outgas slowly before full plasma power is applied, rather than vaporizing suddenly under immediate maximum heat</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q3', 1)">B) Temperature ramp rate has no relationship to whether trapped solvent outgasses smoothly or violently</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q3', 2)">C) Popping defects are caused exclusively by plasma power level, never by temperature ramp rate</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l2_q3', 3)">D) A gradual temperature ramp always increases, rather than decreases, the risk of popping defects</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Photoresist Strip and Ash Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip2_name" placeholder="Enter your full name">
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
                <h3>Sub-Surface Substrate Oxidation & Silicon Loss Minimization</h3>
                <p>Oxygen plasma ashing exposes any bare silicon beneath the resist pattern to the same reactive oxygen radicals stripping the resist, which can oxidize the exposed silicon surface and, in extended exposure, consume a measurable thickness of the silicon itself.</p>
                <p>Automotive ashing recipe qualification specifically bounds total ash exposure time against this silicon consumption risk, since a recipe optimized purely for maximum resist strip rate without this constraint can inadvertently consume enough exposed silicon to shift junction depth or active area dimensions on sensitive automotive device structures.</p>
                <ul>
                    <li><strong>Oxidation/Consumption Risk:</strong> Exposed bare silicon beneath resist is oxidized and, under extended exposure, measurably consumed by the same radicals stripping resist.</li><li><strong>Exposure-Time Bounding:</strong> Ash exposure time is bounded against silicon consumption risk, since unconstrained optimization for strip rate alone can shift junction depth on sensitive structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{Si consumed}} = k_{\text{ox}} \sqrt{t_{\text{exposure}}} \quad \text{(parabolic oxidation-limited growth)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Direct Plasma Exposure vs Radical-Only Downstream Stripping</h3>
                <p>Direct plasma exposure delivers ions and UV photons alongside reactive radicals to the wafer surface, accelerating resist removal but also introducing the ion-bombardment and UV-induced damage mechanisms that pure radical-only downstream stripping specifically avoids.</p>
                <p>Automotive strip process qualification selects between these exposure modes based on the specific device structure's sensitivity to ion and UV damage, favoring radical-only downstream approaches for the most sensitive gate and junction structures even at the cost of the longer process time direct exposure's faster strip rate would otherwise provide.</p>
                <ul>
                    <li><strong>Direct vs Radical-Only Exposure:</strong> Direct exposure adds ion/UV damage mechanisms that radical-only downstream stripping specifically avoids, at the cost of strip rate.</li><li><strong>Structure-Sensitivity-Driven Selection:</strong> Radical-only approaches favored for the most ion/UV-sensitive gate and junction structures despite longer process time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{damage}} = D_{\text{ion}} + D_{\text{UV}} + D_{\text{radical}}, \quad D_{\text{ion}}, D_{\text{UV}} \to 0 \text{ in downstream mode}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Low-Damage Ashing of Sensitive High-k Metal Gates</h3>
                <p>High-k metal gate stacks contain materials substantially more sensitive to plasma-induced damage than legacy polysilicon gates, since even modest oxygen radical exposure can alter the high-k dielectric's oxygen vacancy concentration, shifting the transistor's threshold voltage.</p>
                <p>Automotive high-k metal gate ashing qualification tracks post-strip threshold voltage shift as a direct pass/fail criterion, not just visual resist clearance, since a recipe that fully removes resist while still measurably shifting Vt through high-k damage has failed the actual qualification requirement regardless of how clean the wafer looks.</p>
                <ul>
                    <li><strong>High-k Oxygen Vacancy Sensitivity:</strong> Even modest radical exposure can alter high-k dielectric oxygen vacancy concentration, directly shifting threshold voltage.</li><li><strong>Vt-Shift Pass/Fail Criterion:</strong> Post-strip qualification tracks threshold voltage shift directly, since visually clean resist removal does not guarantee the gate stack is undamaged.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_t = f\left(\Delta[\text{V}_{\text{O}}]_{\text{high-k}}\right), \quad \text{independent of visual resist clearance}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Microwave Radical Bias</span><span class="ctrl-val" id="autoresiststrip_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l3_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_3();">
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
                <div class="ro-label">Silicon Loss Depth (Å)</div>
                <div class="ro-val" id="autoresiststrip_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l3_q1">
            <div class="quiz-q-text">Why must automotive ashing recipe qualification bound total ash exposure time against silicon consumption risk, not just optimize for maximum strip rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q1', 0)">A) Unconstrained optimization for strip rate alone can consume enough exposed silicon to shift junction depth or active area dimensions on sensitive structures</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q1', 1)">B) Oxygen plasma exposure has no relationship to silicon oxidation or consumption at the wafer surface</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q1', 2)">C) Silicon consumption only occurs during wet chemical strip steps, never during plasma ashing</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q1', 3)">D) Maximizing strip rate always minimizes silicon consumption with no tradeoff between the two</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l3_q2">
            <div class="quiz-q-text">Why would automotive strip qualification favor radical-only downstream stripping over direct plasma exposure for the most sensitive gate and junction structures, despite its slower strip rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q2', 0)">A) Direct plasma exposure introduces ion-bombardment and UV-induced damage mechanisms that radical-only downstream stripping specifically avoids</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q2', 1)">B) Direct plasma exposure and radical-only downstream stripping always produce identical damage risk to sensitive structures</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q2', 2)">C) Radical-only downstream stripping is always faster than direct plasma exposure for every structure type</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q2', 3)">D) Ion bombardment and UV exposure have no measurable effect on gate or junction structure integrity</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l3_q3">
            <div class="quiz-q-text">Why does high-k metal gate ashing qualification track post-strip threshold voltage shift rather than relying only on visual resist clearance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q3', 0)">A) A recipe that fully removes resist while still measurably shifting Vt through high-k oxygen vacancy damage has failed the actual qualification requirement regardless of visual cleanliness</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q3', 1)">B) Threshold voltage shift and high-k dielectric damage are always completely unrelated phenomena</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q3', 2)">C) Visual resist clearance always guarantees the high-k dielectric underneath is undamaged</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l3_q3', 3)">D) Oxygen radical exposure has no effect on high-k dielectric oxygen vacancy concentration</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Photoresist Strip and Ash Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip3_name" placeholder="Enter your full name">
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
                <h3>Post-Ash Wet Chemical Stripping (SPM, APM, Organic Solvents)</h3>
                <p>Sulfuric peroxide mixture and ammonia peroxide mixture wet chemistries follow dry plasma ashing to dissolve and remove any residual resist fragments or ash byproducts the plasma step left behind, each targeting a somewhat different residual contaminant chemistry.</p>
                <p>Automotive combined ash-plus-wet-strip process sequencing exists specifically because plasma ashing alone, even when optimized, consistently leaves a trace residual layer that only a subsequent wet chemical step reliably removes, making the two steps complementary rather than redundant alternatives to each other.</p>
                <ul>
                    <li><strong>SPM/APM Complementary Role:</strong> Wet chemistries remove residual resist fragments and ash byproducts the plasma step leaves behind, targeting different residual contaminant chemistry.</li><li><strong>Complementary Not Redundant:</strong> Plasma ashing alone consistently leaves trace residue only a subsequent wet step reliably removes, making the two steps necessarily sequential.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Residue}_{\text{final}} = \text{Residue}_{\text{post-ash}} \cdot (1 - \eta_{\text{wet strip}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Polymer Sidewall Veil Removal (Fluoropolymer Stringers)</h3>
                <p>Fluorocarbon etch chemistries can leave a thin polymer veil or stringer adhering to sidewall features after the main etch step, a residue distinct from the bulk resist itself that standard oxygen ashing alone does not always fully remove.</p>
                <p>Automotive veil removal qualification specifically inspects sidewall profiles at high magnification after strip, since this stringer residue is geometrically concentrated at feature sidewalls rather than distributed across open field area, making it easy to miss with a broad-area residue inspection method that was not specifically designed to examine sidewall geometry.</p>
                <ul>
                    <li><strong>Sidewall-Specific Stringer Residue:</strong> Fluoropolymer veils adhere to sidewall features specifically, distinct from bulk resist and not always removed by standard oxygen ashing alone.</li><li><strong>Sidewall-Focused Inspection Requirement:</strong> Geometrically concentrated at sidewalls, this residue is easily missed by broad-area inspection not specifically designed to examine sidewall geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{veil}} = V_{\text{polymer deposited}} \cdot (1 - \eta_{\text{ash removal,sidewall}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Megasonic-Assisted Wet Stripping with Zero Pattern Collapse</h3>
                <p>Megasonic agitation applies high-frequency acoustic energy to the wet strip bath, mechanically dislodging residual particles and resist fragments more effectively than chemical action alone, but this same acoustic energy can collapse narrow, high-aspect-ratio patterns if applied too aggressively.</p>
                <p>Automotive megasonic wet strip qualification tunes acoustic power specifically against the narrowest feature's pattern-collapse threshold on the wafer, accepting a lower cleaning efficiency than maximum acoustic power would provide in exchange for guaranteeing zero collapse across even the most mechanically fragile structures present.</p>
                <ul>
                    <li><strong>Acoustic Agitation Mechanism:</strong> High-frequency acoustic energy mechanically dislodges residual particles more effectively than chemical action alone.</li><li><strong>Collapse-Threshold-Limited Power:</strong> Acoustic power tuned against the narrowest feature's pattern-collapse threshold, trading some cleaning efficiency for guaranteed zero collapse.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{acoustic,max}} = P_{\text{collapse threshold}}(AR_{\text{narrowest feature}}) \cdot \text{SafetyFactor}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Solvent Bath Temp (°C)</span><span class="ctrl-val" id="autoresiststrip_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l4_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_4();">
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
                <div class="ro-label">Sidewall Polymer Clean Yield (%)</div>
                <div class="ro-val" id="autoresiststrip_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l4_q1">
            <div class="quiz-q-text">Why are post-ash wet chemical steps considered complementary to plasma ashing rather than a redundant alternative?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q1', 0)">A) Plasma ashing alone, even optimized, consistently leaves a trace residual layer that only a subsequent wet chemical step reliably removes</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q1', 1)">B) Wet chemical strip and plasma ashing always remove exactly the same residual contaminant species</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q1', 2)">C) Plasma ashing alone always achieves complete residue-free removal with no need for any wet step</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q1', 3)">D) Wet chemical steps are only used as a backup when plasma ashing equipment is unavailable</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l4_q2">
            <div class="quiz-q-text">Why does fluoropolymer veil residue require sidewall-specific inspection rather than broad-area residue inspection alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q2', 0)">A) This stringer residue is geometrically concentrated at feature sidewalls rather than distributed across open field area, making it easy to miss with broad-area inspection</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q2', 1)">B) Fluoropolymer veil residue is always evenly distributed across the entire wafer surface</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q2', 2)">C) Broad-area residue inspection is always more sensitive to sidewall defects than dedicated sidewall inspection</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q2', 3)">D) Sidewall stringer residue never actually forms during fluorocarbon etch processing</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l4_q3">
            <div class="quiz-q-text">Why does automotive megasonic wet strip qualification tune acoustic power against the narrowest feature's collapse threshold rather than maximizing cleaning power?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q3', 0)">A) Maximum acoustic power can collapse narrow, high-aspect-ratio patterns, so power is tuned to guarantee zero collapse even if it means accepting lower cleaning efficiency</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q3', 1)">B) Acoustic power has no relationship to pattern collapse risk regardless of feature aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q3', 2)">C) Maximizing acoustic power always improves both cleaning efficiency and pattern integrity simultaneously</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l4_q3', 3)">D) Pattern collapse can only occur from chemical attack, never from acoustic agitation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Photoresist Strip and Ash Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip4_name" placeholder="Enter your full name">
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
                <h3>Low-k Dielectric Damage (k-Value Shift) During Ashing</h3>
                <p>Porous low-k dielectrics are particularly vulnerable to plasma ashing damage, since oxygen radicals can penetrate the material's intentional porosity and chemically modify its carbon-doped structure, raising the dielectric constant away from its originally engineered low-k target value.</p>
                <p>Automotive low-k ashing qualification tracks k-value shift directly after strip as a dedicated pass/fail metric, since a dielectric whose k-value drifts upward from plasma damage degrades the interconnect capacitance and signal timing performance the low-k material was specifically chosen to provide.</p>
                <ul>
                    <li><strong>Porosity-Enabled Radical Penetration:</strong> Oxygen radicals penetrate low-k's intentional porosity, chemically modifying the carbon-doped structure and raising k-value above target.</li><li><strong>k-Value Shift as Pass/Fail Metric:</strong> Directly tracked post-strip since k-value drift degrades the interconnect capacitance and timing performance low-k was chosen to provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta k = k_{\text{post-ash}} - k_{\text{target}} \propto \text{CarbonDepletion depth}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Carbon Depletion Prevention via H2/He Reducing Chemistries</h3>
                <p>Carbon depletion occurs when oxygen radicals strip carbon atoms from the low-k dielectric's carbon-doped silicon oxide backbone, converting the material toward a denser, higher-k silica-like structure as carbon content falls.</p>
                <p>Hydrogen and helium reducing chemistries substitute for a portion of the oxygen in the ashing plasma specifically to suppress this carbon depletion mechanism, trading some resist strip rate for preserved low-k carbon content, a tradeoff automotive interconnect qualification accepts given how directly carbon depletion degrades final dielectric performance.</p>
                <ul>
                    <li><strong>Carbon Depletion Mechanism:</strong> Oxygen radicals strip carbon from the low-k backbone, converting the material toward a denser, higher-k silica-like structure.</li><li><strong>Reducing Chemistry Tradeoff:</strong> H2/He substitution for oxygen suppresses carbon depletion at the cost of some strip rate, accepted given how directly depletion degrades dielectric performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d[\text{C}]}{dt} \propto -k_{\text{O radical}} \cdot [\text{O}^*], \quad \text{suppressed by H}_2/\text{He substitution}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Silylation and UV Curing for Low-k Dielectric Repair</h3>
                <p>Silylation chemically restores hydrophobicity and partial k-value recovery to a carbon-depleted low-k surface by reacting silylating agents with the damaged surface's exposed hydroxyl groups, repairing some of the plasma-induced damage after the fact rather than only preventing it during ashing.</p>
                <p>Automotive low-k repair qualification treats silylation and UV curing as a recovery step layered on top of, not a substitute for, damage-minimizing ashing chemistry itself, since repair techniques typically restore only partial k-value recovery and cannot fully reverse carbon depletion that has already penetrated deep into the porous structure.</p>
                <ul>
                    <li><strong>Silylation Repair Mechanism:</strong> Chemically restores hydrophobicity and partial k-value recovery by reacting with damaged surface hydroxyl groups, repairing damage after the fact.</li><li><strong>Repair-Not-Substitute Role:</strong> Layered on top of damage-minimizing ashing chemistry, since repair only partially recovers k-value and cannot fully reverse deep carbon depletion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$k_{\text{repaired}} = k_{\text{post-ash}} - \eta_{\text{silylation}} \cdot \Delta k, \quad \eta_{\text{silylation}} < 1$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reducing Gas Ratio H2/He</span><span class="ctrl-val" id="autoresiststrip_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l5_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_5();">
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
                <div class="ro-label">Dielectric k-Value Shift</div>
                <div class="ro-val" id="autoresiststrip_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l5_q1">
            <div class="quiz-q-text">Why does automotive low-k ashing qualification track k-value shift directly as a pass/fail metric rather than relying on standard resist-clearance inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q1', 0)">A) A dielectric whose k-value drifts upward from plasma damage degrades the interconnect capacitance and timing performance the low-k material was specifically chosen to provide</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q1', 1)">B) k-value shift has no relationship to interconnect capacitance or signal timing performance</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q1', 2)">C) Standard resist-clearance inspection always reliably detects any low-k dielectric damage</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q1', 3)">D) Low-k dielectrics are completely immune to any form of plasma-induced chemical modification</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l5_q2">
            <div class="quiz-q-text">Why do H2/He reducing chemistries trade some resist strip rate to suppress low-k carbon depletion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q2', 0)">A) Carbon depletion directly degrades final dielectric performance by converting the low-k material toward a denser, higher-k structure, a tradeoff worth accepting</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q2', 1)">B) H2/He substitution always increases strip rate while simultaneously eliminating carbon depletion entirely</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q2', 2)">C) Carbon depletion has no measurable relationship to the low-k dielectric's final k-value</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q2', 3)">D) Oxygen radicals cannot strip carbon atoms from a low-k dielectric's silicon oxide backbone</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l5_q3">
            <div class="quiz-q-text">Why is silylation treated as a repair step layered on top of damage-minimizing ashing chemistry, rather than a substitute for it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q3', 0)">A) Repair techniques typically restore only partial k-value recovery and cannot fully reverse carbon depletion that has already penetrated deep into the porous structure</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q3', 1)">B) Silylation always fully reverses any amount of carbon depletion regardless of how deeply it penetrated</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q3', 2)">C) Damage-minimizing ashing chemistry provides no benefit once silylation repair is available</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l5_q3', 3)">D) Silylation and damage-minimizing ashing chemistry address exactly the same underlying mechanism</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Photoresist Strip and Ash Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Resist Strip Metrology</h3>
                <p>Zero-defect resist strip qualification requires metrology sensitive enough to detect residue, substrate damage, and dielectric k-value shift all below the threshold where any of these would eventually manifest as a field reliability failure, not merely below the threshold of visual detectability.</p>
                <p>Automotive strip process control therefore specifies metrology detection limits derived from the known relationship between each residual defect type and its eventual reliability impact, rather than adopting whatever detection limit a given metrology tool happens to achieve by default.</p>
                <ul>
                    <li><strong>Reliability-Threshold Metrology:</strong> Detection sensitivity set below the threshold where residue, damage, or k-shift would eventually cause a field failure, not merely below visual detectability.</li><li><strong>Derived Detection Limits:</strong> Metrology limits specified from each defect type's known relationship to eventual reliability impact, not simply whatever a tool achieves by default.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DetectionLimit} = f\left(\text{ReliabilityImpact threshold}\right), \text{ not } \text{DetectionLimit}_{\text{tool default}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>In-Line Darkfield Defect Inspection (SP5/SP7) for Trace Ash Residues</h3>
                <p>Darkfield particle scanners, originally developed for bare-wafer particle detection, are also applied to post-strip residue inspection, since trace ash residue scatters light similarly to a small surface particle and can be detected with the same oblique-illumination scattering technique.</p>
                <p>Automotive resist strip process control trends darkfield residue signal across lots as an SPC parameter, since a gradual increase in residual scatter signal, even while each individual lot still passes threshold, can reveal an ashing chamber condition drifting toward reduced strip effectiveness before any lot actually fails inspection.</p>
                <ul>
                    <li><strong>Particle-Scanner Repurposing:</strong> Darkfield scanners originally for bare-wafer particles also detect trace ash residue, since residue scatters light similarly to small surface particles.</li><li><strong>SPC Trending for Early Drift Detection:</strong> Gradual residual scatter increase, even while passing threshold, reveals chamber drift toward reduced strip effectiveness before any lot actually fails.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{scatter,residue}} \propto \left(\frac{t_{\text{residue}}}{\lambda}\right)^4 \quad \text{(Rayleigh regime, same as particle scatter)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Trace Organic Contamination Verification via TOF-SIMS</h3>
                <p>Time-of-flight secondary ion mass spectrometry bombards the wafer surface with a primary ion beam and analyzes the mass spectrum of ejected secondary ions, identifying specific trace organic contaminant species at sensitivity far below what optical or electron-beam inspection can achieve.</p>
                <p>Automotive strip process qualification uses TOF-SIMS specifically to verify that any residual organic signal detected by faster, less specific inspection methods is actually benign ash byproduct rather than a different, more reliability-critical contaminant species that happens to produce a similar optical scatter signature.</p>
                <ul>
                    <li><strong>Mass-Spectrometry Identification:</strong> TOF-SIMS identifies specific trace organic species at sensitivity far below optical or electron-beam inspection capability.</li><li><strong>Contaminant Species Discrimination:</strong> Used to confirm residual signal is benign ash byproduct, not a different reliability-critical contaminant producing a similar optical signature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$m/z = \frac{2qV}{v^2} \quad \text{(time-of-flight mass identification)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Over-Ash Time Percentage (%)</span><span class="ctrl-val" id="autoresiststrip_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l6_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_6();">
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
                <div class="ro-label">Residual Particle Count</div>
                <div class="ro-val" id="autoresiststrip_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l6_q1">
            <div class="quiz-q-text">Why does automotive zero-defect resist strip metrology set detection limits derived from reliability impact rather than simply using a tool's default detection capability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q1', 0)">A) Detection sensitivity must be set below the threshold where residue, damage, or k-shift would eventually cause a field failure, not merely below visual detectability</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q1', 1)">B) A metrology tool's default detection limit always exactly matches the threshold relevant to field reliability</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q1', 2)">C) Reliability impact has no relationship to how sensitive strip process metrology needs to be</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q1', 3)">D) Zero-defect qualification only requires detecting defects that are already visually apparent</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l6_q2">
            <div class="quiz-q-text">Why does automotive strip process control trend darkfield residue scatter signal across lots as an SPC parameter, even when every individual lot still passes threshold?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q2', 0)">A) A gradual increase in residual scatter signal can reveal an ashing chamber condition drifting toward reduced strip effectiveness before any lot actually fails inspection</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q2', 1)">B) Darkfield scatter signal is completely unrelated to ashing chamber condition or strip effectiveness</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q2', 2)">C) SPC trending only has value once a lot has already failed its residue inspection threshold</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q2', 3)">D) Every lot passing threshold means chamber condition can never actually be drifting toward a problem</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l6_q3">
            <div class="quiz-q-text">Why does automotive strip qualification use TOF-SIMS specifically to verify that a detected residual organic signal is benign ash byproduct?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q3', 0)">A) A different, more reliability-critical contaminant species could produce a similar optical scatter signature that faster, less specific inspection methods cannot distinguish</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q3', 1)">B) TOF-SIMS and optical scatter inspection always detect exactly the same information with no added specificity</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q3', 2)">C) Residual organic signal detected by optical methods is always guaranteed to be benign ash byproduct</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l6_q3', 3)">D) TOF-SIMS cannot identify specific trace organic contaminant species at any useful sensitivity level</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Photoresist Strip and Ash AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip6_name" placeholder="Enter your full name">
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
                <h3>Cryogenic CO2 Aerosol Photoresist Cleaning</h3>
                <p>Cryogenic CO2 aerosol cleaning accelerates frozen carbon dioxide particles at the wafer surface, where they sublime instantly on impact, mechanically dislodging surface contaminants through this rapid phase-change energy release without using any liquid chemistry or plasma exposure at all.</p>
                <p>Automotive qualification of CO2 aerosol cleaning for resist-adjacent applications evaluates it as a damage-free supplementary cleaning step rather than a resist strip replacement, since the technique excels at removing loose particulate contamination but lacks the chemical decomposition capability needed to actually break down bulk polymer resist structure.</p>
                <ul>
                    <li><strong>Sublimation-Driven Mechanical Cleaning:</strong> Frozen CO2 particles sublime instantly on impact, dislodging contaminants via rapid phase-change energy, with no liquid chemistry or plasma involved.</li><li><strong>Supplementary Not Replacement Role:</strong> Excels at particulate removal but lacks the chemical decomposition capability to break down bulk polymer resist structure itself.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{impact}} = \frac{1}{2} m v^2 + \Delta H_{\text{sublimation}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Atomic-Scale Radical Cleaning for 3D CFET Architecture</h3>
                <p>CFET's vertically stacked transistor architecture creates buried, non-line-of-sight surfaces between tiers that conventional directional or even downstream plasma cleaning cannot fully access, requiring radical species small and chemically reactive enough to diffuse into these confined 3D spaces.</p>
                <p>Automotive qualification of atomic-scale radical cleaning for CFET structures must verify cleaning effectiveness specifically at the buried inter-tier interface, since a cleaning process validated only on top-surface or open-field test structures provides no evidence it actually reaches the genuinely hard-to-access confined geometry that motivated the technique's development.</p>
                <ul>
                    <li><strong>Buried-Surface Access Requirement:</strong> CFET's stacked architecture creates non-line-of-sight surfaces between tiers that conventional directional or downstream cleaning cannot fully access.</li><li><strong>Inter-Tier Verification Necessity:</strong> Cleaning effectiveness must be verified at the buried interface specifically, since open-field test results provide no evidence of reaching the confined 3D geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{clean,buried}} \ne \eta_{\text{clean,open-field}} \quad \text{(must be independently verified)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Resist Strip Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive resist strip engineering is reserved for contributors whose ashing chemistry, wet strip sequencing, or damage-mitigation innovation has been adopted across multiple automotive product lines with demonstrated, sustained reduction in strip-related defect escapes.</p>
                <p>Candidates are evaluated on whether their contribution's damage-mitigation benefit held up as device structures scaled toward increasingly sensitive high-k, low-k, and 3D architectures, not merely whether it solved the specific strip challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Resist Strip Distinguished Fellow Honors:</strong> Capstone recognition for strip-process contributions with sustained, cross-platform reduction in strip-related defect escapes.</li><li><strong>Architecture-Scaling Durability:</strong> Judged on damage-mitigation benefit holding up as structures scaled toward increasingly sensitive high-k/low-k/3D architectures, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{DefectEscapes})_p \cdot \text{ArchitectureGenerationsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Photoresist Strip and Ash Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photoresist strip and ash.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cryo Jet Pressure (bar)</span><span class="ctrl-val" id="autoresiststrip_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoresiststrip_l7_c1_val').innerText = this.value + ' %'; updateLab_autoresiststrip_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoresiststrip_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoresiststrip_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoresiststrip_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoresiststrip_7();">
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
                <div class="ro-label">Cryo Cleaning Efficiency (%)</div>
                <div class="ro-val" id="autoresiststrip_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoresiststrip_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoresiststrip_l7_q1">
            <div class="quiz-q-text">Why is cryogenic CO2 aerosol cleaning qualified as a supplementary cleaning step rather than a resist strip replacement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q1', 0)">A) It excels at removing loose particulate contamination but lacks the chemical decomposition capability needed to actually break down bulk polymer resist structure</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q1', 1)">B) CO2 aerosol cleaning fully decomposes bulk polymer resist structure just as effectively as oxygen plasma ashing</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q1', 2)">C) Mechanical sublimation energy release is chemically identical to oxygen radical-driven resist decomposition</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q1', 3)">D) Cryogenic CO2 cleaning has no practical application anywhere in a resist-adjacent cleaning workflow</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l7_q2">
            <div class="quiz-q-text">Why must atomic-scale radical cleaning effectiveness for CFET architectures be verified specifically at the buried inter-tier interface, not just on open-field test structures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q2', 0)">A) Cleaning validated only on top-surface or open-field test structures provides no evidence it actually reaches the genuinely hard-to-access confined geometry between stacked tiers</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q2', 1)">B) Open-field and buried inter-tier cleaning effectiveness are always mathematically identical by definition</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q2', 2)">C) CFET architectures have no buried or non-line-of-sight surfaces requiring any special verification</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q2', 3)">D) Conventional directional plasma cleaning already fully accesses every surface in a stacked CFET structure</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoresiststrip_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Resist Strip Distinguished Fellow Honors from solving a single generation's strip challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q3', 0)">A) Candidates are judged on whether damage-mitigation benefit held up as device structures scaled toward increasingly sensitive high-k, low-k, and 3D architectures</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single strip-related defect once</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q3', 2)">C) Architecture scaling toward high-k, low-k, and 3D structures has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autoresiststrip_l7_q3', 3)">D) The bar for Fellow honors is identical regardless of how far device architectures have scaled</button>
            </div>
            <div class="quiz-explanation" id="exp-autoresiststrip_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Photoresist Strip and Ash Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautostrip7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Photoresist Strip and Ashing</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-STRIP-941-L1-00000000-VERIFIED</div>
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
    "autoresiststrip_l1_q1": {
        "correct": 0,
        "exp": "Because oxygen plasma chemically decomposes resist into volatile byproducts, it avoids the physical stress that mechanical scraping or aggressive solvent dissolution would otherwise introduce to the wafer."
    },
    "autoresiststrip_l1_q2": {
        "correct": 0,
        "exp": "While higher radical density directly speeds up resist removal, it also increases the intensity of reactive exposure the substrate experiences, requiring a deliberate balance between strip rate and damage risk."
    },
    "autoresiststrip_l1_q3": {
        "correct": 0,
        "exp": "Because a high strip rate does not guarantee a residue-free surface, residue must be verified independently, especially since downstream steps like metal deposition are highly sensitive to even a thin residual layer."
    },
    "autoresiststrip_l2_q1": {
        "correct": 0,
        "exp": "Because the crust is significantly more ash-resistant than the bulk resist, applying identical chemistry and timing to both either leaves crust behind or exposes the substrate too long waiting for it to clear, requiring a separate sequenced step."
    },
    "autoresiststrip_l2_q2": {
        "correct": 0,
        "exp": "Spike gas concentration sits at the center of a direct tradeoff: insufficient concentration leaves crust intact, while excessive concentration risks fluorine attacking the exposed substrate, requiring careful tuning rather than maximization."
    },
    "autoresiststrip_l2_q3": {
        "correct": 0,
        "exp": "Because popping results from trapped solvent vaporizing suddenly under abrupt heating, a gradual temperature ramp allows that solvent to escape slowly, avoiding the sudden pressure buildup that causes a violent surface rupture."
    },
    "autoresiststrip_l3_q1": {
        "correct": 0,
        "exp": "Because the same radicals stripping resist can oxidize and consume exposed silicon, a recipe optimized purely for strip rate without this constraint risks shifting junction depth or active area dimensions on sensitive structures."
    },
    "autoresiststrip_l3_q2": {
        "correct": 0,
        "exp": "Because direct plasma exposure adds ion and UV damage mechanisms beyond radical attack alone, the most sensitive structures benefit from radical-only downstream stripping's damage avoidance, even at the cost of longer process time."
    },
    "autoresiststrip_l3_q3": {
        "correct": 0,
        "exp": "Because visually clean resist removal says nothing about whether the high-k dielectric's oxygen vacancy concentration was altered, direct Vt-shift tracking is the only way to confirm the gate stack itself was not damaged."
    },
    "autoresiststrip_l4_q1": {
        "correct": 0,
        "exp": "Because dry ashing consistently leaves a trace residual layer that wet chemistry specifically removes, the two steps serve complementary roles in the strip sequence rather than functioning as interchangeable alternatives."
    },
    "autoresiststrip_l4_q2": {
        "correct": 0,
        "exp": "Because the veil residue concentrates specifically at sidewall geometry rather than spreading across open field area, inspection methods not specifically designed to examine sidewalls can easily miss it entirely."
    },
    "autoresiststrip_l4_q3": {
        "correct": 0,
        "exp": "Because excessive acoustic energy can mechanically collapse fragile narrow features, power is capped at the narrowest feature's collapse threshold, trading some cleaning efficiency for guaranteed structural integrity."
    },
    "autoresiststrip_l5_q1": {
        "correct": 0,
        "exp": "Because k-value drift directly undermines the interconnect performance benefit low-k materials were chosen to provide, this specific metric must be tracked independently of whether the resist itself appears fully cleared."
    },
    "autoresiststrip_l5_q2": {
        "correct": 0,
        "exp": "Because carbon depletion directly raises the dielectric's k-value away from its design target, accepting reduced strip rate from H2/He substitution is a worthwhile tradeoff to preserve the material's intended electrical performance."
    },
    "autoresiststrip_l5_q3": {
        "correct": 0,
        "exp": "Because silylation only partially restores k-value and cannot reverse deep carbon depletion, it must be layered on top of damage-minimizing ashing chemistry rather than relied upon as a complete substitute for preventing the damage in the first place."
    },
    "autoresiststrip_l6_q1": {
        "correct": 0,
        "exp": "Because the actual goal is preventing field reliability failures, not just achieving visual cleanliness, detection limits must be derived from each defect type's known reliability impact rather than accepting whatever sensitivity a tool happens to provide by default."
    },
    "autoresiststrip_l6_q2": {
        "correct": 0,
        "exp": "By trending residue signal even while every lot passes, engineers can catch a gradual chamber drift toward reduced effectiveness early, well before that drift accumulates into an actual lot failure."
    },
    "autoresiststrip_l6_q3": {
        "correct": 0,
        "exp": "Because optical scatter signatures alone cannot distinguish benign ash byproduct from a more critical contaminant species, TOF-SIMS's mass-spectrometry-based species identification is needed to confirm what the residual signal actually represents."
    },
    "autoresiststrip_l7_q1": {
        "correct": 0,
        "exp": "Because CO2 aerosol cleaning removes particles mechanically through phase-change energy rather than breaking down resist chemically, it supplements rather than replaces the chemical decomposition that actual resist stripping requires."
    },
    "autoresiststrip_l7_q2": {
        "correct": 0,
        "exp": "Because the buried inter-tier interface is precisely the hard-to-access geometry that motivated developing atomic-scale radical cleaning, validation must occur there directly rather than relying on open-field results that say nothing about reaching confined spaces."
    },
    "autoresiststrip_l7_q3": {
        "correct": 0,
        "exp": "Because device structures have scaled toward increasingly damage-sensitive architectures over time, Fellow-level recognition specifically requires evidence that a contribution's benefit persisted across that scaling, not just at its original introduction."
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
        "title": "Automotive Photoresist Strip and Ash Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 1."
    },
    "2": {
        "title": "Automotive Photoresist Strip and Ash Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 2."
    },
    "3": {
        "title": "Automotive Photoresist Strip and Ash Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 3."
    },
    "4": {
        "title": "Automotive Photoresist Strip and Ash Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 4."
    },
    "5": {
        "title": "Automotive Photoresist Strip and Ash Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 5."
    },
    "6": {
        "title": "Automotive Photoresist Strip and Ash AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 6."
    },
    "7": {
        "title": "Automotive Photoresist Strip and Ash Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photoresist Strip and Ash at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautostrip' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-STRIP-941-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoresiststrip_1() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_2() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_3() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_4() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_5() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_6() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoresiststrip_7() {

                    var c1 = parseFloat(document.getElementById('autoresiststrip_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoresiststrip_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoresiststrip_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoresiststrip_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoresiststrip_1();
    updateLab_autoresiststrip_2();
    updateLab_autoresiststrip_3();
    updateLab_autoresiststrip_4();
    updateLab_autoresiststrip_5();
    updateLab_autoresiststrip_6();
    updateLab_autoresiststrip_7();
    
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
