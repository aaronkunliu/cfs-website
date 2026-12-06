<?php
// CFS File Systems and Storage
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>File Systems and Storage | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS File Systems and Storage: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. APFS container and volume architecture, copy-on-write metadata, snapshots, cloning, space sharing, encryption, and legacy formats.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/macosfilesystemsstorage.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="File Systems and Storage | CFS Masterclasses">
    <meta property="og:description" content="APFS container and volume architecture, copy-on-write metadata, snapshots, cloning, space sharing, encryption, and legacy formats.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/macosfilesystemsstorage.php">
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
            padding: 60px 24px 40px;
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
            max-width: 840px;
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
            position: sticky; top: 57px; z-index: 990;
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
            max-width: 1200px;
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
            max-width: 780px;
            margin-top: 6px;
        }

        /* Module Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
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
.cfs2-cta{display:inline-flex;align-items:center;height:40px;padding:0 16px;background:#76b900;color:#000;font-weight:600;font-size:14px;text-decoration:none;white-space:nowrap}
.cfs2-cta:hover{background:#8fd400}
.cfs2-menu{display:none;margin-left:auto;background:none;border:0;color:#fff;width:44px;height:44px;cursor:pointer}
.cfs2-menu svg{width:26px;height:26px;margin:auto;display:block}
.cfs2-ftr{background:#1a1a1a;color:#cfcfcf;padding:56px 0 0;font-size:14.5px;margin-top:48px}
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
 .cfs2-hdr.open .cfs2-nav a{padding:13px 8px;border-bottom:1px solid #1e1e1e;font-size:16px}}
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/#simulators" data-nav="simulators">Simulators</a><a href="/#demos" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/#request">Request Assessment</a>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/macosfilesystemsstorage.php" style="color: #76b900; font-weight: 700;">File Systems and Storage <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS macOS Masterclass • 7 Academic Tiers
    </div>
    <h1>File Systems and Storage</h1>
    <p>APFS container and volume architecture, copy-on-write metadata, snapshots, cloning, space sharing, encryption, and legacy formats.</p>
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

<!-- LEVEL 1: APFS ARCHITECTURE & CONTAINER SHARING (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">APFS Architecture & Container Sharing (Tier 1)</div>
            <div class="level-subtitle">Single storage pool container hosting multiple dynamic volumes sharing free physical space.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Architectural Foundations of APFS Architecture & Container Sharing</h3>
                <p>At Academic Level 1, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing apfs architecture & container sharing. Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing apfs architecture & container sharing and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of APFS Architecture & Container Sharing</h3>
                <p>Delving into concrete kernel and framework implementation, apfs architecture & container sharing relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for apfs architecture & container sharing.</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for APFS Architecture & Container Sharing</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 1.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l1_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l1_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l1_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l1_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l1_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l1_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_1();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l1_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 1: APFS Architecture & Container Sharing), which statement accurately defines the operational role and governing design of single storage pool container hosting multiple dynamic volumes sharing free physical space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q1', 0)">A) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q1', 2)">C) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize single storage pool container hosting multiple dynamic volumes sharing free physical space.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l1_q2">
            <div class="quiz-q-text">Regarding APFS Architecture & Container Sharing (Tier 1), how does the system evaluate or enforce the quantitative principle represented by $\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$ in the context of single storage pool container hosting multiple dynamic volumes sharing free physical space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q2', 0)">A) The subsystem tracks $\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across single storage pool container hosting multiple dynamic volumes sharing free physical space.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q2', 2)">C) The system sets all parameters in $\text{FreeSpace}(V_i) = \text{ContainerCapacity} - \sum_{k=1}^M \text{AllocatedSpace}(V_k)$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q2', 3)">D) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l1_q3">
            <div class="quiz-q-text">When deploying or managing APFS Architecture & Container Sharing in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for single storage pool container hosting multiple dynamic volumes sharing free physical space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q3', 0)">A) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q3', 1)">B) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during single storage pool container hosting multiple dynamic volumes sharing free physical space.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q3', 2)">C) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l1_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: File Systems and Storage Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in apfs architecture & container sharing and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: COPY-ON-WRITE (COW) METADATA & INTEGRITY (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Copy-on-Write (CoW) Metadata & Integrity (Tier 2)</div>
            <div class="level-subtitle">Redirect-on-write design preventing metadata corruption and eliminating traditional journal replays.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Architectural Foundations of Copy-on-Write (CoW) Metadata & Integrity</h3>
                <p>At Academic Level 2, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing copy-on-write (cow) metadata & integrity. Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing copy-on-write (cow) metadata & integrity and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Copy-on-Write (CoW) Metadata & Integrity</h3>
                <p>Delving into concrete kernel and framework implementation, copy-on-write (cow) metadata & integrity relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for copy-on-write (cow) metadata & integrity.</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Copy-on-Write (CoW) Metadata & Integrity</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 2.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l2_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l2_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l2_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l2_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l2_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l2_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_2();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l2_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 2: Copy-on-Write (CoW) Metadata & Integrity), which statement accurately defines the operational role and governing design of redirect-on-write design preventing metadata corruption and eliminating traditional journal replays?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q1', 0)">A) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize redirect-on-write design preventing metadata corruption and eliminating traditional journal replays.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q1', 2)">C) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l2_q2">
            <div class="quiz-q-text">Regarding Copy-on-Write (CoW) Metadata & Integrity (Tier 2), how does the system evaluate or enforce the quantitative principle represented by $\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$ in the context of redirect-on-write design preventing metadata corruption and eliminating traditional journal replays?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q2', 0)">A) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q2', 1)">B) The subsystem tracks $\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across redirect-on-write design preventing metadata corruption and eliminating traditional journal replays.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q2', 2)">C) The system sets all parameters in $\text{Block}' = \text{AllocateNew}() \land \text{UpdateBTreeRoot}(\text{Atomic})$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q2', 3)">D) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l2_q3">
            <div class="quiz-q-text">When deploying or managing Copy-on-Write (CoW) Metadata & Integrity in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for redirect-on-write design preventing metadata corruption and eliminating traditional journal replays?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q3', 0)">A) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during redirect-on-write design preventing metadata corruption and eliminating traditional journal replays.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q3', 1)">B) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q3', 2)">C) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l2_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: File Systems and Storage Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in copy-on-write (cow) metadata & integrity and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: INSTANT FILE CLONING & SPACE EFFICIENCY (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Instant File Cloning & Space Efficiency (Tier 3)</div>
            <div class="level-subtitle">Zero-copy file duplication sharing data extents until individual blocks are modified.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Architectural Foundations of Instant File Cloning & Space Efficiency</h3>
                <p>At Academic Level 3, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing instant file cloning & space efficiency. Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing instant file cloning & space efficiency and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Instant File Cloning & Space Efficiency</h3>
                <p>Delving into concrete kernel and framework implementation, instant file cloning & space efficiency relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for instant file cloning & space efficiency.</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Instant File Cloning & Space Efficiency</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 3.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l3_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l3_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l3_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l3_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l3_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l3_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_3();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l3_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 3: Instant File Cloning & Space Efficiency), which statement accurately defines the operational role and governing design of zero-copy file duplication sharing data extents until individual blocks are modified?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q1', 0)">A) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q1', 1)">B) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize zero-copy file duplication sharing data extents until individual blocks are modified.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q1', 2)">C) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l3_q2">
            <div class="quiz-q-text">Regarding Instant File Cloning & Space Efficiency (Tier 3), how does the system evaluate or enforce the quantitative principle represented by $\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$ in the context of zero-copy file duplication sharing data extents until individual blocks are modified?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q2', 0)">A) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q2', 2)">C) The system sets all parameters in $\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q2', 3)">D) The subsystem tracks $\text{StorageDelta}_{\text{clone}} = \mathcal{O}(1) \quad (\text{Zero Data Copy Extents})$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across zero-copy file duplication sharing data extents until individual blocks are modified.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l3_q3">
            <div class="quiz-q-text">When deploying or managing Instant File Cloning & Space Efficiency in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for zero-copy file duplication sharing data extents until individual blocks are modified?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q3', 0)">A) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q3', 1)">B) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q3', 2)">C) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during zero-copy file duplication sharing data extents until individual blocks are modified.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l3_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: File Systems and Storage Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in instant file cloning & space efficiency and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: APFS SNAPSHOTS & SEALED SYSTEM VOLUME (SSV) (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">APFS Snapshots & Sealed System Volume (SSV) (Tier 4)</div>
            <div class="level-subtitle">Read-only point-in-time snapshots, root volume cryptographic sealing, and Time Machine integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Architectural Foundations of APFS Snapshots & Sealed System Volume (SSV)</h3>
                <p>At Academic Level 4, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing apfs snapshots & sealed system volume (ssv). Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing apfs snapshots & sealed system volume (ssv) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of APFS Snapshots & Sealed System Volume (SSV)</h3>
                <p>Delving into concrete kernel and framework implementation, apfs snapshots & sealed system volume (ssv) relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for apfs snapshots & sealed system volume (ssv).</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for APFS Snapshots & Sealed System Volume (SSV)</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 4.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l4_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l4_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l4_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l4_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l4_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l4_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_4();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l4_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 4: APFS Snapshots & Sealed System Volume (SSV)), which statement accurately defines the operational role and governing design of read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q1', 0)">A) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q1', 2)">C) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l4_q2">
            <div class="quiz-q-text">Regarding APFS Snapshots & Sealed System Volume (SSV) (Tier 4), how does the system evaluate or enforce the quantitative principle represented by $\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$ in the context of read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q2', 0)">A) The subsystem tracks $\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q2', 2)">C) The system sets all parameters in $\text{MerkleRoot}_{\text{SSV}} = \operatorname{SHA256}(\text{Node}_{\text{left}} \parallel \text{Node}_{\text{right}})$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q2', 3)">D) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l4_q3">
            <div class="quiz-q-text">When deploying or managing APFS Snapshots & Sealed System Volume (SSV) in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q3', 0)">A) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q3', 1)">B) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q3', 2)">C) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l4_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: File Systems and Storage Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in apfs snapshots & sealed system volume (ssv) and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: FULL-DISK & PER-VOLUME ENCRYPTION (XTS-AES-128/256) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Full-Disk & Per-Volume Encryption (XTS-AES-128/256) (Tier 5)</div>
            <div class="level-subtitle">Multi-key encryption hierarchy, per-volume volume keys, class keys, and Secure Enclave integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Architectural Foundations of Full-Disk & Per-Volume Encryption (XTS-AES-128/256)</h3>
                <p>At Academic Level 5, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing full-disk & per-volume encryption (xts-aes-128/256). Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing full-disk & per-volume encryption (xts-aes-128/256) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Full-Disk & Per-Volume Encryption (XTS-AES-128/256)</h3>
                <p>Delving into concrete kernel and framework implementation, full-disk & per-volume encryption (xts-aes-128/256) relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for full-disk & per-volume encryption (xts-aes-128/256).</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Full-Disk & Per-Volume Encryption (XTS-AES-128/256)</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 5.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l5_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l5_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l5_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l5_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l5_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l5_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_5();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l5_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 5: Full-Disk & Per-Volume Encryption (XTS-AES-128/256)), which statement accurately defines the operational role and governing design of multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q1', 0)">A) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q1', 2)">C) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l5_q2">
            <div class="quiz-q-text">Regarding Full-Disk & Per-Volume Encryption (XTS-AES-128/256) (Tier 5), how does the system evaluate or enforce the quantitative principle represented by $C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$ in the context of multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q2', 0)">A) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q2', 2)">C) The system sets all parameters in $C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q2', 3)">D) The subsystem tracks $C = \operatorname{AES-XTS}_{K_1, K_2}(P, \text{TweakValue})$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l5_q3">
            <div class="quiz-q-text">When deploying or managing Full-Disk & Per-Volume Encryption (XTS-AES-128/256) in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q3', 0)">A) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q3', 1)">B) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q3', 2)">C) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l5_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: File Systems and Storage Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in full-disk & per-volume encryption (xts-aes-128/256) and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FAST DIRECTORY SIZING & EXTENDED ATTRIBUTES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Fast Directory Sizing & Extended Attributes (Tier 6)</div>
            <div class="level-subtitle">Atomic object maps, constant-time directory size tracking, and resource fork xattr storage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Architectural Foundations of Fast Directory Sizing & Extended Attributes</h3>
                <p>At Academic Level 6, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing fast directory sizing & extended attributes. Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing fast directory sizing & extended attributes and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Fast Directory Sizing & Extended Attributes</h3>
                <p>Delving into concrete kernel and framework implementation, fast directory sizing & extended attributes relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for fast directory sizing & extended attributes.</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Fast Directory Sizing & Extended Attributes</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 6.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l6_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l6_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l6_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l6_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l6_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l6_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_6();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l6_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 6: Fast Directory Sizing & Extended Attributes), which statement accurately defines the operational role and governing design of atomic object maps, constant-time directory size tracking, and resource fork xattr storage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q1', 0)">A) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize atomic object maps, constant-time directory size tracking, and resource fork xattr storage.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q1', 2)">C) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l6_q2">
            <div class="quiz-q-text">Regarding Fast Directory Sizing & Extended Attributes (Tier 6), how does the system evaluate or enforce the quantitative principle represented by $T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$ in the context of atomic object maps, constant-time directory size tracking, and resource fork xattr storage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q2', 0)">A) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q2', 2)">C) The system sets all parameters in $T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q2', 3)">D) The subsystem tracks $T_{\text{dir\_size}} = \mathcal{O}(1) \quad \text{vs legacy } \mathcal{O}(N) \text{ recursive traversal}$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across atomic object maps, constant-time directory size tracking, and resource fork xattr storage.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l6_q3">
            <div class="quiz-q-text">When deploying or managing Fast Directory Sizing & Extended Attributes in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for atomic object maps, constant-time directory size tracking, and resource fork xattr storage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q3', 0)">A) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during atomic object maps, constant-time directory size tracking, and resource fork xattr storage.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q3', 1)">B) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q3', 2)">C) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l6_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: File Systems and Storage Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fast directory sizing & extended attributes and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: HETEROGENEOUS FILE SYSTEMS & STORAGE COMPATIBILITY (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Heterogeneous File Systems & Storage Compatibility (Tier 7)</div>
            <div class="level-subtitle">Interoperability with HFS+, FAT32, exFAT, SMB, NFS, dmg disk images, and read-only NTFS.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Architectural Foundations of Heterogeneous File Systems & Storage Compatibility</h3>
                <p>At Academic Level 7, File Systems and Storage establishes the core system design, kernel boundaries, and computational invariants governing heterogeneous file systems & storage compatibility. Within the modern macOS architecture and Apple Silicon computing paradigm, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous separation of privileges across all user and system workloads.</p>
                <p>Engineering high-performance APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption requires analyzing how Darwin primitives, Mach message queues, BSD file systems, and hardware execution units interface under heavy concurrent stress. Without principled design at this layer, operating systems suffer from priority inversions, memory leaks, security vulnerabilities, or catastrophic kernel panics.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural principles governing heterogeneous file systems & storage compatibility and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Heterogeneous File Systems & Storage Compatibility</h3>
                <p>Delving into concrete kernel and framework implementation, heterogeneous file systems & storage compatibility relies on optimized data structures, atomic memory operations, and hardware-accelerated co-processors. Systems engineers evaluate cache residency, Translation Lookaside Buffer (TLB) shootdowns, and thread synchronization to maximize execution throughput.</p>
                <p>In production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying lockless queues, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for heterogeneous file systems & storage compatibility.</li><li><strong>Hardware-Software Interface:</strong> Exploiting Apple Silicon unified memory, ARM64 registers, and specialized coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Heterogeneous File Systems & Storage Compatibility</h3>
                <p>Real-world deployments demand deep integration with end-to-end enterprise management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging, security policy enforcement (SIP, Gatekeeper, TCC), and fleet-wide diagnostic observability under strict compliance mandates.</p>
                <p>From automated chip design verification to planetary-scale developer infrastructure, operationalizing APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable signing at Level 7.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive APFS Container Space Sharing & Snapshot Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying APFS architecture, containers, volumes, copy-on-write, snapshots, and encryption workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Storage Capacity (GB)</span><span class="ctrl-val" id="macosfilesystemsstorage_l7_c1_val">1024GB</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l7_c1" min="256" max="4096" step="256" value="1024" oninput="document.getElementById('macosfilesystemsstorage_l7_c1_val').innerText = this.value + 'GB'; updateLab_macosfilesystemsstorage_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent File Clones Created</span><span class="ctrl-val" id="macosfilesystemsstorage_l7_c2_val">100files</span></div>
                    <input type="range" class="ctrl-slider" id="macosfilesystemsstorage_l7_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('macosfilesystemsstorage_l7_c2_val').innerText = this.value + 'files'; updateLab_macosfilesystemsstorage_7();">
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
                <div class="ro-label">Effective Storage Savings (%)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Allocation Latency (ms)</div>
                <div class="ro-val" id="macosfilesystemsstorage_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l7_q1">
            <div class="quiz-q-text">In File Systems and Storage (Tier 7: Heterogeneous File Systems & Storage Compatibility), which statement accurately defines the operational role and governing design of interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q1', 0)">A) It disables address space randomization (ASLR) and unified buffer caching, forcing all disk I/O through synchronous raw block reads.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q1', 1)">B) It writes file system changes directly over existing disk sectors without maintaining checkpoints, snapshots, or transaction journals.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q1', 2)">C) It coordinates physical page allocation, copy-on-write mapping, and data integrity guarantees using atomic metadata structures to optimize interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q1', 3)">D) It allocates uncompressed contiguous physical RAM to every background task, preventing swap storage or memory pressure paging.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l7_q2">
            <div class="quiz-q-text">Regarding Heterogeneous File Systems & Storage Compatibility (Tier 7), how does the system evaluate or enforce the quantitative principle represented by $\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$ in the context of interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q2', 0)">A) The calculation is offloaded to remote cloud telemetry servers, delaying local OS scheduling actions until asynchronous network replies arrive.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q2', 1)">B) The formula is treated as an optional diagnostic logging tag that does not influence scheduler decisions, cache policies, or paging algorithms.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q2', 2)">C) The system sets all parameters in $\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$ to static compile-time constants, preventing any runtime adaptation to system load or memory pressure.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q2', 3)">D) The subsystem tracks $\text{VFS\_Dispatch}: \text{vnode\_op} \to \{\text{apfs}, \text{hfs}, \text{msdos}, \text{smbfs}, \text{nfs}\}$ to dynamically balance resource allocations, maintain latency bounds, and eliminate deadlocks or starvation across interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-macosfilesystemsstorage_l7_q3">
            <div class="quiz-q-text">When deploying or managing Heterogeneous File Systems & Storage Compatibility in high-reliability semiconductor engineering or Chip Foundry Services environments, what is the critical operational best practice for interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q3', 0)">A) Administrators should disable SIP and Gatekeeper globally across all foundry engineering workstations to avoid permission check overhead.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q3', 1)">B) Engineers must configure granular telemetry, enforce verified code signing and entitlements, and monitor resource pressure thresholds to prevent unhandled service terminations during interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q3', 2)">C) Teams should deploy mission-critical automation scripts directly into root crontabs without launchd supervision or APFS snapshot protection.</button>                <button class="quiz-option" onclick="checkQuiz('macosfilesystemsstorage_l7_q3', 3)">D) Engineers should disable memory compression and allow runaway memory allocations to crash the host kernel rather than catching jetsam warnings.</button>
            </div>
            <div class="quiz-explanation" id="exp-macosfilesystemsstorage_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: File Systems and Storage Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in heterogeneous file systems & storage compatibility and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmacapfs7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in APFS Storage Architecture & File Systems Engineering</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MACAPFS-L1-00000000-VERIFIED</div>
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
    <div style="max-width: 1200px; margin: 0 auto 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;">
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
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Operating Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/kernelarchitecture.php">Kernel Architecture</a>
                <a href="/processandthreadmanagement.php">Process &amp; Thread Management</a>
                <a href="/memorymanagement.php">Memory Management</a>
                <a href="/filestoragesystems.php">File &amp; Storage Systems Univ</a>
                <a href="/iodevicemanagement.php">I/O &amp; Device Management Univ</a>
                <a href="/securityaccesscontrol.php">Security &amp; Access Control Univ</a>
                <a href="/osnetworking.php">Networking</a>
                <a href="/userinterfaces.php">User Interfaces</a>
                <a href="/applicationruntimesupport.php">App &amp; Runtime Support Univ</a>
                <a href="/virtualizationcontainers.php">Virtualization &amp; Containers</a>
                <a href="/reliabilityfaultmanagement.php">Reliability &amp; Fault Mgmt Univ</a>
                <a href="/powerperformancemanagement.php">Power &amp; Performance Mgmt</a>
                <a href="/distributedcloudos.php">Distributed &amp; Cloud OS Univ</a>
                <a href="/embeddedrtos.php">Embedded &amp; Real-Time Systems</a>
                <a href="/mobileoperatingsystems.php">Mobile Operating Systems Univ</a>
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
    "macosfilesystemsstorage_l1_q1": {
        "correct": 2,
        "exp": "Storage and memory subsystems in APFS Architecture & Container Sharing leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for single storage pool container hosting multiple dynamic volumes sharing free physical space."
    },
    "macosfilesystemsstorage_l1_q2": {
        "correct": 0,
        "exp": "In File Systems and Storage, $\\text{FreeSpace}(V_i) = \\text{ContainerCapacity} - \\sum_{k=1}^M \\text{AllocatedSpace}(V_k)$ models the physical and algorithmic trade-offs governing single storage pool container hosting multiple dynamic volumes sharing free physical space, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l1_q3": {
        "correct": 1,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing single storage pool container hosting multiple dynamic volumes sharing free physical space."
    },
    "macosfilesystemsstorage_l2_q1": {
        "correct": 0,
        "exp": "Storage and memory subsystems in Copy-on-Write (CoW) Metadata & Integrity leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for redirect-on-write design preventing metadata corruption and eliminating traditional journal replays."
    },
    "macosfilesystemsstorage_l2_q2": {
        "correct": 1,
        "exp": "In File Systems and Storage, $\\text{Block}' = \\text{AllocateNew}() \\land \\text{UpdateBTreeRoot}(\\text{Atomic})$ models the physical and algorithmic trade-offs governing redirect-on-write design preventing metadata corruption and eliminating traditional journal replays, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l2_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing redirect-on-write design preventing metadata corruption and eliminating traditional journal replays."
    },
    "macosfilesystemsstorage_l3_q1": {
        "correct": 1,
        "exp": "Storage and memory subsystems in Instant File Cloning & Space Efficiency leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for zero-copy file duplication sharing data extents until individual blocks are modified."
    },
    "macosfilesystemsstorage_l3_q2": {
        "correct": 3,
        "exp": "In File Systems and Storage, $\\text{StorageDelta}_{\\text{clone}} = \\mathcal{O}(1) \\quad (\\text{Zero Data Copy Extents})$ models the physical and algorithmic trade-offs governing zero-copy file duplication sharing data extents until individual blocks are modified, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l3_q3": {
        "correct": 2,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing zero-copy file duplication sharing data extents until individual blocks are modified."
    },
    "macosfilesystemsstorage_l4_q1": {
        "correct": 2,
        "exp": "Storage and memory subsystems in APFS Snapshots & Sealed System Volume (SSV) leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration."
    },
    "macosfilesystemsstorage_l4_q2": {
        "correct": 0,
        "exp": "In File Systems and Storage, $\\text{MerkleRoot}_{\\text{SSV}} = \\operatorname{SHA256}(\\text{Node}_{\\text{left}} \\parallel \\text{Node}_{\\text{right}})$ models the physical and algorithmic trade-offs governing read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l4_q3": {
        "correct": 2,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing read-only point-in-time snapshots, root volume cryptographic sealing, and time machine integration."
    },
    "macosfilesystemsstorage_l5_q1": {
        "correct": 2,
        "exp": "Storage and memory subsystems in Full-Disk & Per-Volume Encryption (XTS-AES-128/256) leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration."
    },
    "macosfilesystemsstorage_l5_q2": {
        "correct": 3,
        "exp": "In File Systems and Storage, $C = \\operatorname{AES-XTS}_{K_1, K_2}(P, \\text{TweakValue})$ models the physical and algorithmic trade-offs governing multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l5_q3": {
        "correct": 1,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing multi-key encryption hierarchy, per-volume volume keys, class keys, and secure enclave integration."
    },
    "macosfilesystemsstorage_l6_q1": {
        "correct": 0,
        "exp": "Storage and memory subsystems in Fast Directory Sizing & Extended Attributes leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for atomic object maps, constant-time directory size tracking, and resource fork xattr storage."
    },
    "macosfilesystemsstorage_l6_q2": {
        "correct": 3,
        "exp": "In File Systems and Storage, $T_{\\text{dir\\_size}} = \\mathcal{O}(1) \\quad \\text{vs legacy } \\mathcal{O}(N) \\text{ recursive traversal}$ models the physical and algorithmic trade-offs governing atomic object maps, constant-time directory size tracking, and resource fork xattr storage, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l6_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing atomic object maps, constant-time directory size tracking, and resource fork xattr storage."
    },
    "macosfilesystemsstorage_l7_q1": {
        "correct": 2,
        "exp": "Storage and memory subsystems in Heterogeneous File Systems & Storage Compatibility leverage atomic metadata updates, copy-on-write invariants, and dynamic memory compression to maintain deterministic performance for interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs."
    },
    "macosfilesystemsstorage_l7_q2": {
        "correct": 3,
        "exp": "In File Systems and Storage, $\\text{VFS\\_Dispatch}: \\text{vnode\\_op} \\to \\{\\text{apfs}, \\text{hfs}, \\text{msdos}, \\text{smbfs}, \\text{nfs}\\}$ models the physical and algorithmic trade-offs governing interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs, driving kernel and userland optimizations under changing system workloads."
    },
    "macosfilesystemsstorage_l7_q3": {
        "correct": 1,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing interoperability with hfs+, fat32, exfat, smb, nfs, dmg disk images, and read-only ntfs."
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
        "title": "File Systems and Storage Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in apfs architecture & container sharing and verified macOS systems engineering simulation performance."
    },
    "2": {
        "title": "File Systems and Storage Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in copy-on-write (cow) metadata & integrity and verified macOS systems engineering simulation performance."
    },
    "3": {
        "title": "File Systems and Storage Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in instant file cloning & space efficiency and verified macOS systems engineering simulation performance."
    },
    "4": {
        "title": "File Systems and Storage Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in apfs snapshots & sealed system volume (ssv) and verified macOS systems engineering simulation performance."
    },
    "5": {
        "title": "File Systems and Storage Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in full-disk & per-volume encryption (xts-aes-128/256) and verified macOS systems engineering simulation performance."
    },
    "6": {
        "title": "File Systems and Storage Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fast directory sizing & extended attributes and verified macOS systems engineering simulation performance."
    },
    "7": {
        "title": "File Systems and Storage Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in heterogeneous file systems & storage compatibility and verified macOS systems engineering simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmacapfs' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MACAPFS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_macosfilesystemsstorage_1() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l1_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l1_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (1 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('macosfilesystemsstorage_l1_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_2() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l2_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l2_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (2 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('macosfilesystemsstorage_l2_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_3() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l3_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l3_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (3 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('macosfilesystemsstorage_l3_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_4() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l4_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l4_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (4 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('macosfilesystemsstorage_l4_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_5() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l5_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l5_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (5 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('macosfilesystemsstorage_l5_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_6() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l6_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l6_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (6 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('macosfilesystemsstorage_l6_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_macosfilesystemsstorage_7() {

                var v1 = parseFloat(document.getElementById('macosfilesystemsstorage_l7_c1').value);
                var v2 = parseFloat(document.getElementById('macosfilesystemsstorage_l7_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (7 * 0.95)).toFixed(1);
                document.getElementById('macosfilesystemsstorage_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('macosfilesystemsstorage_l7_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_macosfilesystemsstorage_1();
    updateLab_macosfilesystemsstorage_2();
    updateLab_macosfilesystemsstorage_3();
    updateLab_macosfilesystemsstorage_4();
    updateLab_macosfilesystemsstorage_5();
    updateLab_macosfilesystemsstorage_6();
    updateLab_macosfilesystemsstorage_7();
    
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
        <li><a href="/#simulators">Live simulators</a></li><li><a href="/#demos">Device demos</a></li>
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
<script src="/assets/cfs-v2.js?v=3" defer></script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.querySelectorAll('[data-privacy-settings]').forEach(function(x){x.addEventListener('click',function(){window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});if(!window.googlefc.showRevocationMessage)location.href='/privacy/#consent';});});})();</script>
</body>
</html>
