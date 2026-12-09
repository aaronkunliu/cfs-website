<?php
// CFS Automotive TSV and 3D Integration
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive TSV and 3D Integration | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive TSV and 3D Integration: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering via-middle DRIE, void-free copper superfilling, copper pumping mitigation, Keep-Out Zone (KOZ) physics, via reveal, and AEC-Q100 3D thermal cycling.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autotsv3d.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive TSV and 3D Integration | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering via-middle DRIE, void-free copper superfilling, copper pumping mitigation, Keep-Out Zone (KOZ) physics, via reveal, and AEC-Q100 3D thermal cycling.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autotsv3d.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autotsv3d.php" style="color: #76b900; font-weight: 700;">Automotive TSV and 3D Integration <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> TSV & 3D Masterclass
    </div>
    <h1>Automotive TSV and 3D Integration</h1>
    <p>7-level masterclass covering via-middle DRIE, void-free copper superfilling, copper pumping mitigation, Keep-Out Zone (KOZ) physics, via reveal, and AEC-Q100 3D thermal cycling.</p>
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
                <h3>Through-Silicon Via (TSV) Architectures: Via-First, Via-Middle, Via-Last</h3>
                <p>Via-first TSVs are etched before any transistor fabrication begins, via-middle TSVs are etched after transistor formation but before back-end metal interconnect, and via-last TSVs are formed after the entire front-end and back-end fabrication is complete, with each timing choice affecting process integration complexity differently.</p>
                <p>Automotive TSV architecture selection depends on which existing process steps the via formation must coexist with, since via-first integration must ensure the via survives all subsequent transistor thermal processing, while via-last integration must instead ensure via formation itself does not damage the already-completed metal interconnect structures above it.</p>
                <ul>
                    <li><strong>Three Timing-Based Architectures:</strong> Via-first precedes transistor fabrication, via-middle follows transistors but precedes back-end metal, via-last follows the entire fabrication flow, each affecting integration complexity differently.</li><li><strong>Coexistence-Driven Selection:</strong> Via-first must survive all subsequent transistor thermal processing; via-last must avoid damaging already-completed metal interconnect structures above it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IntegrationRisk}(\text{architecture}) = f(\text{existing process steps the via must coexist with})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>High-Aspect-Ratio DRIE Silicon Etch (&gt;10:1 to 20:1)</h3>
                <p>Deep reactive ion etching forms the TSV's cylindrical opening through the silicon, requiring aspect ratios between 10:1 and 20:1 for automotive 3D integration, a geometry where sidewall verticality and etch rate uniformity become increasingly difficult to maintain as the via depth-to-diameter ratio increases.</p>
                <p>Automotive TSV DRIE qualification validates sidewall angle and etch uniformity specifically at these high aspect ratios, since etch behavior that performs acceptably at a lower aspect ratio test structure cannot be assumed to scale linearly to the higher aspect ratios automotive TSV applications actually require, given how reactant transport and byproduct removal become increasingly diffusion-limited as depth increases.</p>
                <ul>
                    <li><strong>Increasing Difficulty With Aspect Ratio:</strong> Sidewall verticality and etch rate uniformity become increasingly difficult to maintain as via depth-to-diameter ratio increases toward 10:1-20:1.</li><li><strong>Non-Linear Aspect Ratio Scaling:</strong> Etch behavior acceptable at lower aspect ratio does not scale linearly to higher ratios, since reactant transport and byproduct removal become increasingly diffusion-limited with depth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{etch}}(AR) = R_0 \cdot e^{-k \cdot AR}, \quad AR \in [10:1, 20:1] \text{ for automotive TSV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive 3D Stacking and Zonal Module Applications</h3>
                <p>3D stacking with TSV interconnect allows multiple dies to be vertically integrated into a single package, reducing the signal path length and interconnect parasitic inductance between stacked functions compared to routing the same connections through a conventional planar PCB or substrate.</p>
                <p>Automotive zonal controller architectures specifically benefit from this 3D stacking approach, since consolidating sensor, processing, and power management dies vertically within a single zonal module reduces the module's overall footprint and wiring harness complexity compared to the equivalent planar multi-chip arrangement these zonal architectures would otherwise require.</p>
                <ul>
                    <li><strong>Vertical Integration Signal Path Benefit:</strong> 3D TSV stacking reduces signal path length and parasitic inductance between stacked functions compared to routing through a conventional planar PCB or substrate.</li><li><strong>Zonal Architecture Footprint Benefit:</strong> Vertically consolidating sensor, processing, and power dies within a zonal module reduces footprint and harness complexity compared to the equivalent planar multi-chip arrangement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{signal path,3D}} \ll L_{\text{signal path,planar PCB}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>TSV Diameter (µm)</span><span class="ctrl-val" id="autotsv3d_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l1_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_1();">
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
                <div class="ro-label">TSV Aspect Ratio</div>
                <div class="ro-val" id="autotsv3d_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l1_q1">
            <div class="quiz-q-text">Why does via-first TSV integration require the via to survive all subsequent transistor fabrication thermal processing, while via-last integration faces a different risk entirely?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q1', 0)">A) Via-first vias are formed before transistor fabrication and must withstand its full thermal budget, while via-last vias are formed after metal interconnect and risk damaging those already-completed structures instead</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q1', 1)">B) Via-first and via-last integration always face exactly the same process risks regardless of formation timing</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q1', 2)">C) Via-last vias are always formed before any transistor fabrication begins, identical to via-first</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q1', 3)">D) TSV formation timing has no relationship to which existing process steps the via must coexist with</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l1_q2">
            <div class="quiz-q-text">Why can't DRIE etch performance validated at a lower aspect ratio test structure be assumed to scale linearly to the higher aspect ratios automotive TSV applications require?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q2', 0)">A) Reactant transport and byproduct removal become increasingly diffusion-limited as via depth increases, a non-linear effect</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q2', 1)">B) Etch rate always scales perfectly linearly with aspect ratio regardless of depth</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q2', 2)">C) Aspect ratio has no relationship to how diffusion-limited the etch process becomes</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q2', 3)">D) Lower aspect ratio test structures always perfectly predict behavior at any higher aspect ratio</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l1_q3">
            <div class="quiz-q-text">Why do automotive zonal controller architectures specifically benefit from 3D TSV stacking rather than a conventional planar multi-chip arrangement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q3', 0)">A) Vertically consolidating sensor, processing, and power dies within a zonal module reduces footprint and wiring harness complexity compared to the equivalent planar arrangement</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q3', 1)">B) Planar multi-chip arrangements always achieve smaller footprint than any 3D stacked equivalent</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q3', 2)">C) 3D stacking has no relationship to module footprint or wiring harness complexity</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l1_q3', 3)">D) Zonal controller architectures never actually benefit from any form of vertical die integration</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive TSV and 3D Integration Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv941_name" placeholder="Enter your full name">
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
                <h3>Conformal TSV Dielectric Liners (PECVD SiO2, ALD Al2O3)</h3>
                <p>A dielectric liner coats the TSV sidewall before metal fill, electrically isolating the copper via from the surrounding silicon substrate, with PECVD silicon dioxide offering faster deposition and ALD aluminum oxide offering superior conformality at the via's deepest, most difficult-to-coat regions.</p>
                <p>Automotive TSV liner qualification validates conformality specifically at the via bottom corner, since this location experiences the most severe deposition non-uniformity for either liner technology, and an inadequately thin liner at precisely this location would compromise electrical isolation exactly where via geometry makes achieving adequate coverage most difficult.</p>
                <ul>
                    <li><strong>Deposition-Speed vs Conformality Tradeoff:</strong> PECVD SiO2 offers faster deposition; ALD Al2O3 offers superior conformality at the via's deepest, hardest-to-coat regions.</li><li><strong>Bottom-Corner Critical Validation:</strong> The via bottom corner experiences the most severe deposition non-uniformity for either technology, making this the critical location for conformality validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{liner,bottom corner}} < t_{\text{liner,sidewall}} < t_{\text{liner,top}} \quad \text{(bottom corner is the critical minimum)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Liner Leakage & Breakdown Voltage (&gt;100V Isolation)</h3>
                <p>The TSV dielectric liner must sustain breakdown voltage above 100V to adequately isolate the copper via from the surrounding silicon under realistic automotive operating voltage conditions, with any liner defect or thickness non-uniformity directly reducing the actual breakdown voltage achieved below this target.</p>
                <p>Automotive TSV liner qualification measures breakdown voltage directly through electrical testing on representative test structures rather than inferring it purely from nominal liner thickness, since the same nominal thickness specification can produce different actual breakdown voltage depending on liner density, pinhole defect rate, and the conformality non-uniformity discussed in liner deposition qualification.</p>
                <ul>
                    <li><strong>Isolation Target and Defect Sensitivity:</strong> Breakdown voltage above 100V is required for adequate isolation under automotive operating conditions; any liner defect or non-uniformity directly reduces actual achieved breakdown.</li><li><strong>Direct Electrical Measurement Preference:</strong> Breakdown voltage measured directly through electrical testing, since the same nominal thickness can produce different actual breakdown depending on density, pinholes, and conformality.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{BR,\text{liner}} > 100\text{V}, \quad \text{measured directly, not inferred from nominal thickness alone}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Physical Vapor Deposition (PVD) Barrier and Cu Seed Sputtering</h3>
                <p>Before copper electroplating can fill the TSV, a thin PVD-deposited barrier layer prevents copper diffusion into the dielectric liner, and a subsequent copper seed layer provides the continuous conductive surface electroplating requires to initiate uniform metal growth.</p>
                <p>Automotive TSV barrier and seed qualification validates seed layer continuity specifically at the via sidewall, since PVD's inherently line-of-sight deposition mechanism struggles to deposit a continuous seed layer at high-aspect-ratio via sidewalls, and any discontinuity in the seed layer at this location would prevent uniform electroplating from that specific point onward during subsequent copper fill.</p>
                <ul>
                    <li><strong>Barrier-Then-Seed Sequence:</strong> A PVD barrier prevents copper diffusion into the dielectric liner, followed by a copper seed layer providing the conductive surface electroplating requires to initiate growth.</li><li><strong>Sidewall Continuity Critical Validation:</strong> PVD's line-of-sight limitation struggles to deposit continuous seed at high-aspect-ratio sidewalls; any discontinuity there prevents uniform electroplating from that point onward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SeedContinuity}(\text{sidewall, high AR}) < \text{SeedContinuity}(\text{top surface}) \quad \text{(line-of-sight PVD limitation)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Liner Thickness (nm)</span><span class="ctrl-val" id="autotsv3d_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l2_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_2();">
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
                <div class="ro-label">TSV Breakdown Voltage (V)</div>
                <div class="ro-val" id="autotsv3d_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l2_q1">
            <div class="quiz-q-text">Why must automotive TSV dielectric liner qualification specifically validate conformality at the via bottom corner?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q1', 0)">A) The via bottom corner experiences the most severe deposition non-uniformity for either PECVD or ALD liner technology, making it the critical isolation risk location</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q1', 1)">B) Liner thickness is always perfectly uniform across the entire via regardless of deposition technology used</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q1', 2)">C) The via top opening always experiences worse deposition non-uniformity than the bottom corner</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q1', 3)">D) Bottom corner conformality has no relationship to the liner's overall electrical isolation performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l2_q2">
            <div class="quiz-q-text">Why does automotive TSV liner qualification measure breakdown voltage directly through electrical testing rather than inferring it from nominal liner thickness alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q2', 0)">A) The same nominal thickness can produce different actual breakdown voltage depending on liner density, pinhole defect rate, and conformality non-uniformity</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q2', 1)">B) Nominal liner thickness always exactly determines the actual achieved breakdown voltage with no exceptions</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q2', 2)">C) Liner density and pinhole defect rate have no relationship to actual breakdown voltage performance</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q2', 3)">D) Direct electrical testing and nominal thickness calculation always produce identical breakdown voltage results</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l2_q3">
            <div class="quiz-q-text">Why must automotive TSV seed layer qualification specifically validate continuity at the via sidewall for high-aspect-ratio vias?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q3', 0)">A) PVD's line-of-sight deposition mechanism struggles to deposit continuous seed at high-aspect-ratio sidewalls, and any discontinuity prevents uniform electroplating from that point onward</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q3', 1)">B) PVD seed layers always deposit with perfect continuity regardless of via aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q3', 2)">C) Seed layer continuity at the sidewall has no relationship to subsequent electroplating uniformity</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l2_q3', 3)">D) High-aspect-ratio vias always achieve better seed layer continuity than low-aspect-ratio vias</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive TSV and 3D Integration Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv942_name" placeholder="Enter your full name">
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
                <h3>Copper TSV Bottom-Up Electroplating & Superfilling Chemistry</h3>
                <p>Superfilling electroplating chemistry uses accelerator and suppressor additives that preferentially promote copper deposition at the via bottom while suppressing deposition near the via top opening, achieving genuine bottom-up fill rather than the simple conformal plating that would otherwise close off the via opening before the bottom is actually filled.</p>
                <p>Automotive TSV electroplating qualification validates this additive balance specifically because superfilling chemistry that is correctly tuned for one via aspect ratio can produce incomplete fill or void formation if applied to a different aspect ratio via without re-optimizing the accelerator-to-suppressor ratio for that specific new geometry.</p>
                <ul>
                    <li><strong>Accelerator-Suppressor Bottom-Up Mechanism:</strong> Additives preferentially promote bottom deposition while suppressing top-opening deposition, achieving genuine bottom-up fill rather than conformal plating that would close off the opening prematurely.</li><li><strong>Aspect-Ratio-Specific Additive Tuning:</strong> Chemistry correctly tuned for one via aspect ratio can produce incomplete fill or voids if applied to a different aspect ratio without re-optimizing the additive balance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{plating,bottom}} > R_{\text{plating,top}} \quad \text{(superfilling, via-specific additive ratio)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Void Prevention and Additive Mass Transfer Dynamics</h3>
                <p>Even well-tuned superfilling chemistry depends on adequate mass transfer of plating additives to the via bottom through the narrow, high-aspect-ratio via channel, since an additive that cannot physically reach the bottom in sufficient concentration cannot perform its intended bottom-up plating function regardless of how correctly the additive chemistry itself was formulated.</p>
                <p>Automotive TSV void prevention qualification validates additive mass transfer specifically through plating bath agitation and via geometry co-optimization, since the additive concentration delivered to the via bottom depends on both the bath's bulk transport conditions and the via's own geometric constraint on diffusion, requiring both factors to be addressed together rather than assuming correct additive chemistry alone guarantees successful mass transfer.</p>
                <ul>
                    <li><strong>Mass-Transfer-Dependent Additive Function:</strong> Additives cannot perform their bottom-up plating function if they cannot physically reach the via bottom in sufficient concentration, regardless of correct chemistry formulation.</li><li><strong>Bath Agitation and Geometry Co-Optimization:</strong> Additive delivery depends on both bath bulk transport conditions and via geometric diffusion constraints together, not chemistry formulation alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{Additive}]_{\text{via bottom}} = f(\text{bath agitation}, \text{via geometry diffusion limit})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Thermal Expansion Mismatch (CTE: Cu 17 ppm/K vs Si 2.6 ppm/K)</h3>
                <p>Copper's thermal expansion coefficient is roughly six times higher than silicon's, meaning the copper-filled TSV expands and contracts substantially more than the surrounding silicon substrate across any given temperature swing, generating mechanical stress at the copper-silicon interface proportional to this mismatch.</p>
                <p>Automotive TSV thermal stress qualification validates this interface stress specifically across the full automotive temperature range rather than a narrower test range, since the absolute magnitude of thermal mismatch stress scales directly with the temperature swing applied, making automotive's wide thermal range a more demanding stress condition than a narrower consumer-electronics-typical range would present.</p>
                <ul>
                    <li><strong>CTE Mismatch Stress Generation:</strong> Copper's roughly 6x higher thermal expansion coefficient versus silicon generates interface stress proportional to the mismatch across any temperature swing.</li><li><strong>Automotive-Range-Specific Validation:</strong> Stress magnitude scales directly with temperature swing, making automotive's wide thermal range a more demanding condition than a narrower consumer-electronics range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{Cu-Si interface}} \propto (\alpha_{\text{Cu}} - \alpha_{\text{Si}}) \cdot \Delta T, \quad \alpha_{\text{Cu}}/\alpha_{\text{Si}} \approx 6.5$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anneal Temperature (°C)</span><span class="ctrl-val" id="autotsv3d_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l3_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_3();">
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
                <div class="ro-label">TSV Thermal Stress (MPa)</div>
                <div class="ro-val" id="autotsv3d_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l3_q1">
            <div class="quiz-q-text">Why can't superfilling additive chemistry correctly tuned for one TSV aspect ratio simply be reused for a different aspect ratio via without modification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q1', 0)">A) Applying chemistry tuned for one geometry to a different aspect ratio without re-optimizing the accelerator-to-suppressor ratio can produce incomplete fill or void formation</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q1', 1)">B) Superfilling chemistry always works identically well regardless of the specific via aspect ratio it is applied to</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q1', 2)">C) Accelerator and suppressor additives have no relationship to via aspect ratio or fill quality</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q1', 3)">D) Re-optimizing additive ratios for different aspect ratios never actually changes fill outcome</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l3_q2">
            <div class="quiz-q-text">Why does void prevention in TSV electroplating require co-optimizing bath agitation and via geometry rather than relying on correct additive chemistry alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q2', 0)">A) Additive concentration delivered to the via bottom depends on both bulk bath transport conditions and the via's geometric diffusion constraint together</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q2', 1)">B) Additive chemistry alone always guarantees successful mass transfer regardless of bath agitation or via geometry</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q2', 2)">C) Bath agitation and via geometry have no relationship to how much additive actually reaches the via bottom</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q2', 3)">D) Correct additive formulation always physically transports itself to the via bottom with no external assistance needed</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l3_q3">
            <div class="quiz-q-text">Why does automotive TSV thermal stress qualification specifically validate the full automotive temperature range rather than a narrower test range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q3', 0)">A) The absolute magnitude of CTE mismatch stress scales directly with temperature swing, making the wider automotive range a more demanding stress condition</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q3', 1)">B) CTE mismatch stress is always identical regardless of how large a temperature swing is applied</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q3', 2)">C) A narrower consumer-electronics-typical temperature range always produces greater stress than the automotive range</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l3_q3', 3)">D) Temperature swing magnitude has no relationship to the resulting thermal mismatch stress at the Cu-Si interface</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive TSV and 3D Integration Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv943_name" placeholder="Enter your full name">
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
                <h3>Copper Pumping (Protrusion) During Thermal Cycling</h3>
                <p>Repeated thermal cycling can cause the copper TSV fill to gradually protrude, or 'pump', above the surrounding silicon surface due to the cumulative plastic deformation copper undergoes from the sustained CTE mismatch stress, a protrusion that can mechanically interfere with subsequently fabricated structures directly above the via.</p>
                <p>Automotive copper pumping qualification validates protrusion magnitude specifically as a function of accumulated thermal cycle count rather than at a single thermal cycling endpoint, since pumping is a progressive mechanical phenomenon that continues to accumulate with additional cycling, meaning a protrusion magnitude acceptable after a limited number of qualification cycles could still exceed tolerance after the full number of thermal cycles automotive service life actually imposes.</p>
                <ul>
                    <li><strong>Cumulative Plastic Deformation Mechanism:</strong> Repeated thermal cycling causes progressive copper protrusion above the surrounding silicon from cumulative plastic deformation under sustained CTE mismatch stress.</li><li><strong>Cycle-Count-Dependent Progression:</strong> Pumping accumulates progressively with cycle count, so protrusion acceptable after limited qualification cycling could still exceed tolerance after full automotive-lifetime cycle counts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_{\text{pumping}}(N_{\text{cycles}}) = h_0 \cdot N_{\text{cycles}}^{m}, \quad \text{progressive, must validate against full automotive cycle count}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Post-Plating Anneal Optimization for Grain Stabilization</h3>
                <p>Freshly electroplated copper exhibits a fine-grained microstructure that continues to evolve toward larger, more stable grains even at room temperature, and a dedicated post-plating anneal accelerates this grain growth to completion before the via proceeds through subsequent processing, stabilizing the microstructure rather than leaving it to continue evolving unpredictably during later steps.</p>
                <p>Automotive post-plating anneal qualification validates that this grain stabilization step actually reaches a stable end-state microstructure rather than merely accelerating grain growth partway, since a via whose grain structure continues evolving during later high-temperature process steps can experience additional, less predictable copper pumping behavior beyond what pure CTE-mismatch-driven pumping alone would produce.</p>
                <ul>
                    <li><strong>Accelerated Grain Growth Stabilization:</strong> Post-plating anneal accelerates the copper's natural grain growth to completion, stabilizing microstructure rather than leaving it to continue evolving unpredictably during later steps.</li><li><strong>Complete-Stabilization Validation:</strong> An anneal that only partially accelerates grain growth leaves the via vulnerable to additional, unpredictable pumping behavior during later high-temperature steps beyond pure CTE-driven pumping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GrainSize}(\text{post-anneal}) \to \text{GrainSize}_{\text{stable}}, \quad \text{validated as complete, not partial, stabilization}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Keep-Out Zone (KOZ) Rules to Prevent Transistor Mobility Shift</h3>
                <p>A TSV's thermal expansion and the resulting mechanical stress field extends some distance into the surrounding silicon beyond the via itself, and this stress field can measurably shift carrier mobility in any transistor positioned too close, requiring a dedicated keep-out zone where no active transistor structures are placed near each TSV.</p>
                <p>Automotive KOZ rule qualification validates the actual stress-induced mobility shift as a function of distance from the via, rather than assuming a single generic keep-out distance applies universally, since the stress field magnitude and its decay rate with distance depend on via diameter, liner properties, and copper fill volume, meaning KOZ distance must be re-validated for any TSV geometry change rather than reused from a prior, differently-dimensioned design.</p>
                <ul>
                    <li><strong>Stress-Field-Driven Mobility Shift:</strong> TSV stress extends into surrounding silicon, measurably shifting carrier mobility in nearby transistors, requiring a keep-out zone free of active structures.</li><li><strong>Geometry-Specific KOZ Re-Validation:</strong> Stress magnitude and decay rate depend on via diameter, liner properties, and fill volume, requiring KOZ distance to be re-validated for any TSV geometry change, not reused from a prior design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\mu(\text{distance}) = f(\text{via diameter, liner, Cu volume}), \quad \text{KOZ re-validated per geometry}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anneal Duration (Hours)</span><span class="ctrl-val" id="autotsv3d_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l4_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_4();">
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
                <div class="ro-label">Copper Pumping Height (nm)</div>
                <div class="ro-val" id="autotsv3d_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l4_q1">
            <div class="quiz-q-text">Why must automotive copper pumping qualification validate protrusion as a function of accumulated thermal cycle count rather than at a single test endpoint?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q1', 0)">A) Pumping accumulates progressively with cycle count, so protrusion acceptable after limited qualification cycling could still exceed tolerance after full automotive-lifetime cycle counts</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q1', 1)">B) Copper pumping always reaches its final magnitude instantly after the very first thermal cycle</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q1', 2)">C) Protrusion magnitude is always identical regardless of how many thermal cycles have accumulated</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q1', 3)">D) A single endpoint measurement always fully predicts protrusion behavior across the entire service life</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l4_q2">
            <div class="quiz-q-text">Why must post-plating anneal qualification confirm complete grain stabilization rather than merely accelerated grain growth partway?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q2', 0)">A) A via whose grain structure continues evolving during later high-temperature steps can experience additional, unpredictable copper pumping beyond pure CTE-driven pumping alone</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q2', 1)">B) Partial grain growth acceleration always produces identical results to complete stabilization</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q2', 2)">C) Grain structure evolution during later process steps has no relationship to copper pumping behavior</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q2', 3)">D) Post-plating anneal always achieves complete grain stabilization regardless of anneal conditions used</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l4_q3">
            <div class="quiz-q-text">Why must TSV keep-out zone distance be re-validated for any TSV geometry change rather than reused from a prior, differently-dimensioned design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q3', 0)">A) Stress field magnitude and decay rate with distance depend on via diameter, liner properties, and copper fill volume, all of which vary with geometry</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q3', 1)">B) Keep-out zone distance is always identical regardless of via diameter, liner, or fill volume</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q3', 2)">C) Stress-induced mobility shift has no relationship to any specific TSV geometric parameter</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l4_q3', 3)">D) A keep-out zone validated for one via design always applies correctly to any other via design automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive TSV and 3D Integration Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv944_name" placeholder="Enter your full name">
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
                <h3>TSV Chemical Mechanical Planarization (CMP) & Blind Via Reveal</h3>
                <p>CMP removes excess copper overburden deposited during electroplating back down to the wafer surface level, and for blind vias etched from one side without yet being exposed on the other, this CMP step must stop precisely at the correct depth without over-polishing into the surrounding dielectric or under-polishing and leaving residual copper overburden behind.</p>
                <p>Automotive TSV CMP qualification validates endpoint detection accuracy specifically because the acceptable process window between under-polishing and over-polishing narrows as via density increases across the wafer, meaning a CMP endpoint control scheme adequate for a lower via density design cannot be assumed to provide adequate precision margin at the higher via densities more aggressive automotive 3D integration designs require.</p>
                <ul>
                    <li><strong>Precise-Stop Planarization Requirement:</strong> CMP must remove copper overburden to exactly the correct depth for blind vias, avoiding both over-polishing into dielectric and under-polishing leaving residual copper.</li><li><strong>Density-Narrowing Process Window:</strong> The acceptable under-vs-over-polish window narrows as via density increases, so endpoint control adequate at lower density cannot be assumed adequate at higher automotive-relevant densities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ProcessWindow}_{\text{CMP}}(\rho_{\text{via density}}) \downarrow \text{ as } \rho_{\text{via density}} \uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Backside Grinding and Silicon Etch-Back for Via Exposure</h3>
                <p>Backside grinding mechanically thins the wafer from the back side to approach the via's embedded depth, followed by a silicon etch-back step that selectively removes remaining silicon to fully expose the via tip without damaging the dielectric liner or copper fill the via already contains.</p>
                <p>Automotive backside processing qualification validates that grinding and etch-back together achieve the target via exposure depth uniformly across the full wafer, since backside grinding uniformity and etch-back selectivity both independently contribute variation to final exposed via depth, requiring both process steps to be co-qualified rather than independently validated and simply assumed to combine predictably.</p>
                <ul>
                    <li><strong>Two-Step Via Exposure Sequence:</strong> Mechanical grinding approaches the via's embedded depth, then selective silicon etch-back fully exposes the via tip without damaging the liner or copper fill already present.</li><li><strong>Co-Qualification Requirement:</strong> Grinding uniformity and etch-back selectivity both independently contribute variation to final exposed depth, requiring joint qualification rather than assuming independent validation combines predictably.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{exposed depth}}^2 = \sigma_{\text{grinding}}^2 + \sigma_{\text{etch-back}}^2 \quad \text{(combined variance from both steps)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Backside Passivation and Redistribution Layer (RDL) Formation</h3>
                <p>After via exposure, backside passivation protects the newly exposed silicon surface while a redistribution layer routes the exposed via tip's electrical connection to a different, more convenient location for subsequent bump or bonding pad placement than the via's own fixed physical position would otherwise allow.</p>
                <p>Automotive backside RDL qualification validates the RDL's electrical connection to each exposed via tip specifically, since the exposed via surface quality after grinding and etch-back can vary across the wafer in ways that affect RDL contact resistance, meaning a via that measured fine electrically before backside processing could still exhibit elevated contact resistance afterward if its specific exposed surface quality was not adequately controlled.</p>
                <ul>
                    <li><strong>Flexible Routing Via RDL:</strong> RDL routes the exposed via's electrical connection to a more convenient location for bump or bonding pad placement than the via's fixed physical position would otherwise allow.</li><li><strong>Exposed-Surface-Quality Contact Risk:</strong> Via surface quality after grinding/etch-back varies across the wafer, potentially producing elevated RDL contact resistance even for vias that measured fine electrically before backside processing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{contact,RDL-to-via}} = f(\text{exposed surface quality after backside processing})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Silicon Etch-Back Depth (µm)</span><span class="ctrl-val" id="autotsv3d_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l5_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_5();">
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
                <div class="ro-label">Via Protrusion Reveal (µm)</div>
                <div class="ro-val" id="autotsv3d_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l5_q1">
            <div class="quiz-q-text">Why does the acceptable CMP process window between under-polishing and over-polishing narrow as TSV density increases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q1', 0)">A) Higher via density makes endpoint control adequate at lower density potentially insufficient at higher automotive-relevant densities, requiring finer precision margin</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q1', 1)">B) CMP process window always widens, rather than narrows, as via density on the wafer increases</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q1', 2)">C) Via density has no relationship to the precision required for CMP endpoint detection</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q1', 3)">D) Endpoint control adequate for any via density automatically remains adequate at every other density</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l5_q2">
            <div class="quiz-q-text">Why must backside grinding and silicon etch-back be co-qualified rather than independently validated and assumed to combine predictably?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q2', 0)">A) Grinding uniformity and etch-back selectivity both independently contribute variation to the final exposed via depth</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q2', 1)">B) Grinding and etch-back always combine their individual variations in a perfectly predictable, cancelling way</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q2', 2)">C) Only grinding uniformity, never etch-back selectivity, actually affects the final exposed via depth</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q2', 3)">D) Backside grinding and etch-back processes never actually interact with each other's final outcome</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l5_q3">
            <div class="quiz-q-text">Why can a via that measured electrically fine before backside processing still exhibit elevated RDL contact resistance afterward?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q3', 0)">A) Exposed via surface quality after grinding and etch-back can vary across the wafer in ways that affect RDL contact resistance</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q3', 1)">B) Backside processing never actually has any effect on a via's electrical contact resistance</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q3', 2)">C) RDL contact resistance is always identical regardless of the exposed via surface's actual quality</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l5_q3', 3)">D) A via's electrical performance before backside processing always perfectly predicts its performance afterward</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive TSV and 3D Integration Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv945_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 3D TSV Reliability Qualification</h3>
                <p>Automotive 3D TSV qualification validates reliability mechanisms unique to vertical stacked integration, including copper pumping, liner breakdown under thermal cycling, and inter-die interconnect fatigue, none of which apply to conventional planar single-die package qualification.</p>
                <p>Automotive 3D TSV qualification therefore cannot simply reuse existing AEC-Q100 planar package qualification data, since the specific failure mechanisms introduced by vertical through-silicon integration require their own dedicated test structures and acceptance criteria that a planar qualification framework was never designed to characterize.</p>
                <ul>
                    <li><strong>3D-Specific Failure Mechanisms:</strong> Copper pumping, liner breakdown under thermal cycling, and inter-die interconnect fatigue are reliability mechanisms unique to vertical stacked integration, absent from planar packaging.</li><li><strong>No Reuse From Planar Qualification:</strong> 3D TSV failure mechanisms require dedicated test structures and acceptance criteria a planar qualification framework was never designed to characterize.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{3D TSV}} \ne \text{Qualified}_{\text{planar package}} \quad \text{(requires dedicated 3D-specific criteria)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Thermal Shock (-55°C to 125°C) and TSV Open Resistance Drift</h3>
                <p>Thermal shock testing rapidly cycles the device between extreme cold and hot temperatures, accelerating the same CTE-mismatch-driven mechanical fatigue that gradual thermal cycling produces but compressed into a much shorter test duration through the rapid temperature transitions thermal shock specifically applies.</p>
                <p>Automotive TSV thermal shock qualification trends via resistance across the full test duration rather than only checking final pass/fail, since a gradually increasing resistance trend that still passes the final threshold can indicate a developing interconnect fatigue mechanism that would eventually produce an actual open-circuit failure given additional field thermal cycling beyond what the qualification test duration covers.</p>
                <ul>
                    <li><strong>Compressed Fatigue Acceleration:</strong> Thermal shock's rapid temperature transitions accelerate the same CTE-mismatch fatigue mechanism as gradual thermal cycling, compressed into a much shorter test duration.</li><li><strong>Trend-Based Degradation Detection:</strong> A resistance trend passing the final threshold can still indicate developing interconnect fatigue that would eventually cause open-circuit failure given more field thermal cycling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dR_{\text{via}}}{dt}\bigg|_{\text{thermal shock}} \text{ trended, not just endpoint-checked}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing for High-Resistance Outlier Vias</h3>
                <p>Within a 3D stacked module containing many TSVs, individual vias can exhibit anomalously elevated resistance relative to the module's overall via population even while each via individually still passes an absolute spec limit, typically indicating a localized plating, liner, or exposure defect at that specific via.</p>
                <p>Automotive PAT for TSV resistance flags these statistical outlier vias specifically because an elevated-but-passing via resistance is a latent indicator of a localized process excursion that could still progress toward an actual open-circuit failure under sustained field thermal cycling, making outlier via tracking a meaningful reliability-predictive signal beyond the immediate pass/fail test result alone.</p>
                <ul>
                    <li><strong>Lot-Relative Outlier Via Flagging:</strong> Vias with anomalously elevated resistance relative to the module's population are flagged even when individually passing absolute spec, indicating localized plating, liner, or exposure defects.</li><li><strong>Reliability-Predictive Outlier Tracking:</strong> Elevated-but-passing resistance is a latent indicator that could progress toward open-circuit failure under field thermal cycling, making outlier tracking predictive beyond the immediate pass/fail result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flag}(\text{via}_i) \Leftarrow R_i > \bar{R}_{\text{module}} + k\sigma_{R,\text{module}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Shock Cycles</span><span class="ctrl-val" id="autotsv3d_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l6_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_6();">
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
                <div class="ro-label">TSV Chain Resistance Drift (%)</div>
                <div class="ro-val" id="autotsv3d_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l6_q1">
            <div class="quiz-q-text">Why can't automotive 3D TSV qualification simply reuse existing AEC-Q100 planar package qualification data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q1', 0)">A) 3D TSV introduces failure mechanisms like copper pumping and inter-die interconnect fatigue that a planar qualification framework was never designed to characterize</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q1', 1)">B) Planar package qualification data always perfectly predicts 3D TSV reliability with no modification needed</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q1', 2)">C) Copper pumping and inter-die interconnect fatigue are failure mechanisms that occur equally in planar packages</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q1', 3)">D) 3D TSV and planar packaging always share exactly the same set of relevant reliability mechanisms</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l6_q2">
            <div class="quiz-q-text">Why does automotive TSV thermal shock qualification trend via resistance across the full test duration rather than only checking final pass/fail?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q2', 0)">A) A gradually increasing resistance trend passing the final threshold can indicate developing interconnect fatigue that would eventually cause an open-circuit failure with more field cycling</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q2', 1)">B) Via resistance never actually changes at all throughout the duration of a thermal shock test</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q2', 2)">C) A single final pass/fail check always provides strictly more information than a trended measurement</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q2', 3)">D) Developing interconnect fatigue has no relationship to via resistance measured during thermal shock testing</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l6_q3">
            <div class="quiz-q-text">Why is outlier via resistance tracking treated as a meaningful reliability-predictive signal rather than just a simple pass/fail screening tool?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q3', 0)">A) An elevated-but-passing via resistance is a latent indicator of a localized process excursion that could still progress toward open-circuit failure under sustained field thermal cycling</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q3', 1)">B) Via resistance outliers have no predictive relationship to any future reliability outcome</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q3', 2)">C) Any via passing its absolute spec limit is always guaranteed to remain stable indefinitely in the field</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l6_q3', 3)">D) Outlier tracking only ever identifies vias that have already completely failed their spec limit</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive TSV and 3D Integration AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv946_name" placeholder="Enter your full name">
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
                <h3>Wafer-to-Wafer (W2W) Hybrid Bonding with Sub-Micron TSV Pitch</h3>
                <p>Hybrid bonding simultaneously bonds both the dielectric surfaces and the embedded copper pads of two wafers directly together without any intervening solder or adhesive material, enabling interconnect pitch below one micrometer that conventional TSV-plus-microbump approaches cannot achieve at comparable density.</p>
                <p>Automotive hybrid bonding qualification validates bond alignment accuracy specifically at this sub-micron pitch, since even a small misalignment between the two wafers' copper pad patterns that would be inconsequential at larger conventional TSV pitch becomes a potential open or short-circuit risk at the dramatically tighter pitch hybrid bonding enables.</p>
                <ul>
                    <li><strong>Dielectric-Plus-Metal Simultaneous Bonding:</strong> Hybrid bonding joins both dielectric surfaces and embedded copper pads directly without solder or adhesive, enabling sub-micron pitch beyond conventional TSV-plus-microbump density.</li><li><strong>Sub-Micron Alignment Criticality:</strong> Misalignment inconsequential at larger conventional TSV pitch becomes an open or short-circuit risk at the dramatically tighter pitch hybrid bonding enables.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AlignmentTolerance}_{\text{hybrid bonding}} \ll \text{AlignmentTolerance}_{\text{conventional TSV+microbump}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolithic 3D Heterogeneous Automotive Sensors</h3>
                <p>Monolithic 3D sensor integration stacks different sensing and processing functions, such as an imaging array and its readout logic, directly on top of each other within the same package using TSV interconnect, rather than connecting physically separate sensor and logic chips through conventional planar wire bonding or flip-chip approaches.</p>
                <p>Automotive monolithic 3D sensor qualification validates thermal and electrical interaction between the stacked heterogeneous functions specifically, since a sensing layer's performance can be more sensitive to the processing layer's switching noise or self-heating when the two are stacked in close 3D proximity than when they were physically separated in a conventional planar arrangement.</p>
                <ul>
                    <li><strong>Stacked Heterogeneous Function Integration:</strong> Sensing and processing functions stack directly via TSV interconnect rather than connecting through conventional planar wire bonding or flip-chip approaches.</li><li><strong>Proximity-Amplified Interaction Risk:</strong> Sensing layer performance can be more sensitive to processing-layer noise or self-heating in close 3D stacked proximity than in a physically separated conventional planar arrangement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NoiseCoupling}(\text{3D stacked}) > \text{NoiseCoupling}(\text{planar separated}) \quad \text{(proximity-amplified)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive TSV Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive TSV and 3D integration engineering is reserved for contributors whose via architecture, plating chemistry, or bonding technology innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in via-related defect escapes or field failure rate.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as 3D integration applications scaled from basic through-silicon vias toward sub-micron hybrid bonding and monolithic heterogeneous sensor stacking, not merely whether it solved the specific TSV challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive TSV Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in via-related defect escapes or field failure rate.</li><li><strong>3D-Scaling Durability Criterion:</strong> Judged on benefit holding up as applications scaled from basic TSV toward sub-micron hybrid bonding and monolithic heterogeneous stacking, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{DefectEscapes})_p \cdot \text{IntegrationGenerationsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive TSV and 3D Integration Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive tsv and 3d integration.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bonding Alignment Accuracy (nm)</span><span class="ctrl-val" id="autotsv3d_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autotsv3d_l7_c1_val').innerText = this.value + ' %'; updateLab_autotsv3d_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autotsv3d_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autotsv3d_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autotsv3d_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autotsv3d_7();">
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
                <div class="ro-label">3D Interconnect Density</div>
                <div class="ro-val" id="autotsv3d_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autotsv3d_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autotsv3d_l7_q1">
            <div class="quiz-q-text">Why does bond alignment accuracy become especially critical for hybrid bonding at sub-micron TSV pitch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q1', 0)">A) A misalignment that would be inconsequential at larger conventional TSV pitch becomes a potential open or short-circuit risk at the dramatically tighter pitch hybrid bonding enables</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q1', 1)">B) Alignment accuracy requirements are always identical regardless of the interconnect pitch being used</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q1', 2)">C) Hybrid bonding at sub-micron pitch is always more tolerant of misalignment than conventional TSV approaches</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q1', 3)">D) Bond alignment accuracy has no relationship to interconnect pitch or the resulting open/short-circuit risk</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l7_q2">
            <div class="quiz-q-text">Why can a sensing layer's performance be more sensitive to processing-layer noise when the two are monolithically 3D stacked than when physically separated in a conventional planar arrangement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q2', 0)">A) Close 3D stacked proximity amplifies noise coupling between the sensing layer and the processing layer's switching activity or self-heating</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q2', 1)">B) 3D stacking always eliminates any possibility of noise coupling between sensing and processing layers</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q2', 2)">C) Noise coupling between stacked functions is always identical regardless of their physical proximity</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q2', 3)">D) Planar separated arrangements always experience more noise coupling than monolithically stacked arrangements</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autotsv3d_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive TSV Distinguished Fellow Honors from solving a single generation's TSV challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from basic TSV toward sub-micron hybrid bonding and monolithic heterogeneous sensor stacking</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single TSV challenge once</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q3', 2)">C) Scaling toward sub-micron hybrid bonding and monolithic sensor stacking has no bearing on Fellow-level recognition</button><button class="quiz-option" onclick="checkQuiz('autotsv3d_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how 3D integration technology evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autotsv3d_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive TSV and 3D Integration Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotsv947_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive TSV & 3D Integration</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-TSV-946-L1-00000000-VERIFIED</div>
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
    "autotsv3d_l1_q1": {
        "correct": 0,
        "exp": "Because via-first vias exist before transistor processing begins, they must survive that processing's full thermal exposure, while via-last vias, formed after metal interconnect, instead risk damaging the already-completed structures above them."
    },
    "autotsv3d_l1_q2": {
        "correct": 0,
        "exp": "Because reactant delivery and byproduct removal become progressively more diffusion-limited as etch depth increases, behavior observed at a lower aspect ratio cannot simply be extrapolated linearly to predict performance at the higher ratios automotive TSVs actually need."
    },
    "autotsv3d_l1_q3": {
        "correct": 0,
        "exp": "By stacking functions vertically within a single module rather than spreading them across a planar arrangement, 3D TSV integration reduces both footprint and the wiring complexity a zonal architecture would otherwise require."
    },
    "autotsv3d_l2_q1": {
        "correct": 0,
        "exp": "Because the bottom corner is where liner deposition non-uniformity is typically most severe for either technology, an inadequately thin liner at this specific location poses the greatest isolation risk, making it the critical validation point."
    },
    "autotsv3d_l2_q2": {
        "correct": 0,
        "exp": "Because factors like density, pinholes, and conformality all independently affect the actual breakdown voltage achieved, direct electrical measurement is needed to confirm real isolation performance that a nominal thickness specification alone cannot guarantee."
    },
    "autotsv3d_l2_q3": {
        "correct": 0,
        "exp": "Because PVD cannot deposit around corners the way line-of-sight transport allows, continuity at high-aspect-ratio sidewalls is especially vulnerable, and any gap there would prevent the subsequent electroplating from proceeding uniformly past that point."
    },
    "autotsv3d_l3_q1": {
        "correct": 0,
        "exp": "Because the correct balance of accelerator and suppressor additives depends on the specific via geometry, applying a ratio tuned for one aspect ratio to a different geometry risks incomplete fill or voids, requiring re-optimization for each new via dimension."
    },
    "autotsv3d_l3_q2": {
        "correct": 0,
        "exp": "Because even correctly formulated additives depend on physical mass transport to actually reach the via bottom, both bath agitation and the via's geometric diffusion constraint must be addressed together, not just the chemistry formulation alone."
    },
    "autotsv3d_l3_q3": {
        "correct": 0,
        "exp": "Because stress magnitude scales directly with how large a temperature swing is applied, automotive's wider operating range inherently produces greater mismatch stress than a narrower consumer range, requiring validation at the full automotive range specifically."
    },
    "autotsv3d_l4_q1": {
        "correct": 0,
        "exp": "Because pumping is a progressive mechanical phenomenon that continues accumulating with each additional thermal cycle, qualification must track its growth against the full automotive lifetime cycle count, not just a single limited test endpoint."
    },
    "autotsv3d_l4_q2": {
        "correct": 0,
        "exp": "Because an incompletely stabilized grain structure can keep evolving during subsequent thermal steps, this introduces an additional, less predictable pumping component beyond what pure thermal-mismatch-driven pumping alone would cause, requiring verification of complete stabilization."
    },
    "autotsv3d_l4_q3": {
        "correct": 0,
        "exp": "Because the stress field's magnitude and how it decays with distance depend on specific via dimensions and materials, a keep-out zone distance validated for one geometry cannot be assumed correct for a differently-dimensioned via without re-validation."
    },
    "autotsv3d_l5_q1": {
        "correct": 0,
        "exp": "Because higher via density tightens the margin for error in reaching the correct polish depth across many closely-spaced vias simultaneously, endpoint control validated at lower density cannot be assumed to provide sufficient precision at higher density."
    },
    "autotsv3d_l5_q2": {
        "correct": 0,
        "exp": "Because both steps independently introduce variation into the final exposed depth, their combined effect must be validated jointly rather than assuming that independently qualifying each step guarantees a predictable combined result."
    },
    "autotsv3d_l5_q3": {
        "correct": 0,
        "exp": "Because the quality of the exposed via surface after grinding and etch-back can vary in ways that affect how well the RDL contacts it, a via electrically fine before this processing can still develop elevated contact resistance depending on that exposed surface quality."
    },
    "autotsv3d_l6_q1": {
        "correct": 0,
        "exp": "Because vertical stacked integration introduces entirely new failure mechanisms absent from planar packaging, 3D TSV qualification requires its own dedicated test structures and criteria rather than reusing data from a framework that was never designed to address these mechanisms."
    },
    "autotsv3d_l6_q2": {
        "correct": 0,
        "exp": "By trending resistance over the full test, engineers can catch a developing fatigue mechanism early, even if the final value still technically passes the threshold, revealing degradation that would eventually produce a real open-circuit failure given more field cycling."
    },
    "autotsv3d_l6_q3": {
        "correct": 0,
        "exp": "Because an elevated but still-passing resistance can signal an underlying process issue that worsens over time under field conditions, tracking these outliers provides a predictive early warning beyond simply confirming each via's immediate pass/fail status."
    },
    "autotsv3d_l7_q1": {
        "correct": 0,
        "exp": "Because the spacing between adjacent copper pads shrinks dramatically at sub-micron pitch, a misalignment that was tolerable at wider conventional spacing becomes a genuine risk of connecting the wrong pads or missing contact entirely."
    },
    "autotsv3d_l7_q2": {
        "correct": 0,
        "exp": "Because physical proximity amplifies the coupling of noise and heat between adjacent layers, stacking a sensitive sensing function directly against a processing function in close 3D proximity increases its exposure to that processing layer's switching noise and self-heating compared to a physically separated planar arrangement."
    },
    "autotsv3d_l7_q3": {
        "correct": 0,
        "exp": "Because 3D integration has evolved from basic through-silicon vias toward sub-micron hybrid bonding and monolithic heterogeneous sensor stacking, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that technological evolution."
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
        "title": "Automotive TSV and 3D Integration Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 1."
    },
    "2": {
        "title": "Automotive TSV and 3D Integration Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 2."
    },
    "3": {
        "title": "Automotive TSV and 3D Integration Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 3."
    },
    "4": {
        "title": "Automotive TSV and 3D Integration Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 4."
    },
    "5": {
        "title": "Automotive TSV and 3D Integration Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 5."
    },
    "6": {
        "title": "Automotive TSV and 3D Integration AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 6."
    },
    "7": {
        "title": "Automotive TSV and 3D Integration Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive TSV and 3D Integration at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautotsv94' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-TSV-946-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autotsv3d_1() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_2() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_3() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_4() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_5() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_6() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autotsv3d_7() {

                    var c1 = parseFloat(document.getElementById('autotsv3d_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autotsv3d_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autotsv3d_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autotsv3d_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autotsv3d_1();
    updateLab_autotsv3d_2();
    updateLab_autotsv3d_3();
    updateLab_autotsv3d_4();
    updateLab_autotsv3d_5();
    updateLab_autotsv3d_6();
    updateLab_autotsv3d_7();
    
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
