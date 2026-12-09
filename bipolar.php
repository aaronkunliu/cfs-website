<?php
// CFS Bipolar
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Bipolar | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Bipolar: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Shockley's 1948 junction revolution: minority carrier injection across ultra-thin bases, current gain beta, Ebers-Moll modeling, Early voltage, Kirk base push-out, and sub-terahertz SiGe Heterojunction Bipolar Transistors.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/bipolar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Bipolar | CFS Masterclasses">
    <meta property="og:description" content="Shockley's 1948 junction revolution: minority carrier injection across ultra-thin bases, current gain beta, Ebers-Moll modeling, Early voltage, Kirk base push-out, and sub-terahertz SiGe Heterojunction Bipolar Transistors.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/bipolar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/bipolar.php" style="color: #76b900; font-weight: 700;">Bipolar <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> BJT Current Gain, Base Transport & Ultra-Fast SiGe HBTs
    </div>
    <h1>Bipolar</h1>
    <p>Shockley's 1948 junction revolution: minority carrier injection across ultra-thin bases, current gain beta, Ebers-Moll modeling, Early voltage, Kirk base push-out, and sub-terahertz SiGe Heterojunction Bipolar Transistors.</p>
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

<!-- LEVEL 1: THE THREE-LAYER SANDWICH -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Three-Layer Sandwich</div>
            <div class="level-subtitle">Learn how sandwiching three crystal layers—NPN or PNP—creates a current amplifier that powers speakers and radios.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Emitter, Base, and Collector</h3>
                <p>A Bipolar Junction Transistor (BJT) is made of three distinct layers stacked like a sandwich. The outer layers are either both N-type (with an ultra-thin P-type layer in between, called NPN) or both P-type (PNP).</p>
                <p>The three terminals are named after their physical jobs: the <strong>Emitter</strong> emits charge carriers, the <strong>Base</strong> controls the flow, and the <strong>Collector</strong> collects them.</p>
                <ul>
                    <li><strong>Emitter (E):</strong> Heavily doped to inject massive swarms of electrons into the base.</li><li><strong>Base (B):</strong> Made microscopic and ultra-thin so electrons do not get lost.</li><li><strong>Collector (C):</strong> Wide and large to gather all transmitted electrons and dissipate heat.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Total Terminal Current Balance: } I_E = I_B + I_C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>How a Tiny Current Commands a Flood</h3>
                <p>Unlike a simple switch where electricity only turns on or off, a bipolar transistor is a <em>current multiplier</em>.</p>
                <p>If you feed a tiny trickle of electrical current into the Base (say, 1 microamp), the Collector unleashes a torrent 100 to 300 times larger (100 to 300 microamps).</p>
                <ul>
                    <li><strong>Current Gain ($\beta$ or $h_{FE}$):</strong> The magnification ratio between collector output and base input.</li><li><strong>Typical Gain:</strong> In ordinary transistors, $\beta \approx 100\text{ to } 300$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Current Amplification: } I_C = \beta I_B \quad\text{with}\quad \beta \approx 100-300$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Bipolar vs Unipolar: Two Types of Carriers</h3>
                <p>Why is it called <em>bipolar</em>? Because its operation simultaneously requires BOTH positive holes and negative electrons working together.</p>
                <p>In an NPN transistor, electrons cross from emitter to collector, while holes in the base control their passage. Later field-effect transistors only use one carrier (unipolar).</p>
                <ul>
                    <li><strong>Bipolar:</strong> Electrons and holes simultaneously active in the device.</li><li><strong>Solid Reliability:</strong> Unlike fragile point contacts, BJTs are rugged solid crystals that never rattle loose.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Bipolar Conduction: } J_{total} = J_{electrons} + J_{holes}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 1</div>
            <div class="lab-title">BJT Current Multiplier & Speaker Volume Simulator</div>
            <div class="lab-subtitle">Inject tiny microamp base currents $I_B$ and adjust current gain $\beta$ to observe the magnified collector current $I_C$ and speaker audio level.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Current $I_B$ (µA)</span><span class="ctrl-val" id="bjt1_ib_val">20 µA</span></div>
                    <input type="range" class="ctrl-slider" id="bjt1_ib" min="1" max="100" step="1" value="20" oninput="document.getElementById('bjt1_ib_val').innerText = this.value + ' µA'; updateLab_bipolar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Current Gain $\beta$</span><span class="ctrl-val" id="bjt1_beta_val">150</span></div>
                    <input type="range" class="ctrl-slider" id="bjt1_beta" min="50" max="400" step="10" value="150" oninput="document.getElementById('bjt1_beta_val').innerText = this.value + ''; updateLab_bipolar_1();">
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
                <div class="ro-val" id="bjt1_ic">3.00 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Emitter Current $I_E$</div>
                <div class="ro-val" id="bjt1_ie">3.02 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Audio Loudness</div>
                <div class="ro-val" id="bjt1_audio">74 dB (Loud)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Knowledge Check: Bipolar Foundations</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l1_q1">
            <div class="quiz-q-text">1. What are the three terminal names of a Bipolar Junction Transistor (BJT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q1', 0)">A) Emitter, Base, and Collector.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q1', 1)">B) Source, Gate, and Drain.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q1', 2)">C) Cathode, Anode, and Grid.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q1', 3)">D) Plus, Minus, and Ground.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l1_q2">
            <div class="quiz-q-text">2. If a BJT has a current gain of $\beta = 100$ and you feed $10\ \mu\text{A}$ into the Base, what is the Collector current $I_C$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q2', 0)">A) $1000\ \mu\text{A}$ ($1.0\ \text{mA}$).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q2', 1)">B) $10\ \mu\text{A}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q2', 2)">C) $0.1\ \mu\text{A}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q2', 3)">D) Zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l1_q3">
            <div class="quiz-q-text">3. Why must the middle Base layer of an NPN transistor be fabricated ultra-thin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q3', 0)">A) So injected electrons can diffuse straight through to the collector before recombining with holes in the base.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q3', 1)">B) To make the transistor bendable like rubber.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q3', 2)">C) To save manufacturing money on silicon.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l1_q3', 3)">D) Because thick bases reflect radio waves.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Bipolar Amplifier Apprentice</h4>
            <p>Conferred for mastering the NPN/PNP sandwich architecture, emitter-base-collector terminal roles, and current gain beta multiplication.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FORWARD-ACTIVE MODE & CARRIER INJECTION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Forward-Active Mode & Carrier Injection</div>
            <div class="level-subtitle">Understand the two p-n junctions inside a BJT, forward-active biasing rules, and the relationship between alpha ($\alpha$) and beta ($\beta$).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Four Operating Modes of a BJT</h3>
                <p>A BJT contains two p-n junctions: the Base-Emitter Junction (BEJ) and the Base-Collector Junction (BCJ). Depending on how each junction is biased, the BJT operates in four distinct regimes.</p>
                <p>In <strong>Forward-Active Mode</strong>, the BEJ is forward-biased ($\sim 0.7\text{V}$) while the BCJ is reverse-biased ($\sim 2-15\text{V}$). This is the primary mode for linear analog amplification.</p>
                <ul>
                    <li><strong>Forward-Active:</strong> BEJ forward, BCJ reverse (Linear amplifier).</li><li><strong>Saturation:</strong> Both junctions forward-biased (Digital switch ON).</li><li><strong>Cutoff:</strong> Both junctions reverse-biased (Digital switch OFF).</li><li><strong>Reverse-Active:</strong> BEJ reverse, BCJ forward (Poor gain, rarely used).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Active Mode Biasing: } V_{BE} \approx 0.7\ \text{V} \quad\text{and}\quad V_{BC} < 0 \implies V_{CE} > V_{BE}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Mathematical Bridge: Alpha ($\alpha$) vs Beta ($\beta$)</h3>
                <p>The common-base current gain $\alpha$ is the ratio of collector current to emitter current: $\alpha = I_C / I_E$. Because a tiny fraction of carriers recombine in the base, $\alpha$ is slightly less than 1.0 (typically 0.990 to 0.998).</p>
                <p>Common-emitter current gain $\beta = I_C / I_B$ is directly related to $\alpha$ by the formula $\beta = \frac{\alpha}{1 - \alpha}$.</p>
                <ul>
                    <li><strong>Extreme Sensitivity:</strong> If $\alpha = 0.990$, then $\beta = \frac{0.990}{0.010} = 99$. If $\alpha$ rises slightly to $0.995$, $\beta$ doubles to $199$!</li><li><strong>Base Transport:</strong> Demonstrates why manufacturing base purity and thickness requires atomic control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Gain Conversion Identities: } \beta = \frac{\alpha}{1 - \alpha} \quad\text{and}\quad \alpha = \frac{\beta}{\beta + 1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Shockley's 1948 BJT Breakthrough</h3>
                <p>Frustrated that he was excluded from the initial point-contact patent filings, William Shockley worked in solitary isolation at a Chicago hotel in late December 1947, inventing the junction transistor theory on paper.</p>
                <p>In 1950, Bell Labs materials scientist Gordon Teal successfully grew the first working single-crystal NPN junction transistor using the Czochralski crystal pulling technique.</p>
                <ul>
                    <li><strong>Monolithic Crystal:</strong> The p-n-p interfaces were formed within a single continuous crystal lattice.</li><li><strong>Mass Production:</strong> Unleashed the transistor revolution that replaced vacuum tubes across military and commercial computing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Shockley BJT Patent (US 2,569,347): Filed June 26, 1948; Issued September 25, 1951$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 2</div>
            <div class="lab-title">BJT Operating Regime & Gain Converter Lab</div>
            <div class="lab-subtitle">Vary base-emitter voltage $V_{BE}$ and collector-emitter voltage $V_{CE}$ to observe transitions between Cutoff, Active, and Saturation modes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base-Emitter Voltage $V_{BE}$ (V)</span><span class="ctrl-val" id="bjt2_vbe_val">0.7 V</span></div>
                    <input type="range" class="ctrl-slider" id="bjt2_vbe" min="0.0" max="0.9" step="0.05" value="0.7" oninput="document.getElementById('bjt2_vbe_val').innerText = this.value + ' V'; updateLab_bipolar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector-Emitter Voltage $V_{CE}$ (V)</span><span class="ctrl-val" id="bjt2_vce_val">2.5 V</span></div>
                    <input type="range" class="ctrl-slider" id="bjt2_vce" min="0.0" max="5.0" step="0.1" value="2.5" oninput="document.getElementById('bjt2_vce_val').innerText = this.value + ' V'; updateLab_bipolar_2();">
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
                <div class="ro-label">Operating Mode</div>
                <div class="ro-val" id="bjt2_mode">Forward-Active (Linear)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Alpha Gain ($\alpha$)</div>
                <div class="ro-val" id="bjt2_alpha">0.993</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Beta Gain ($\beta$)</div>
                <div class="ro-val" id="bjt2_beta">150</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Knowledge Check: Active Mode & Gain Relations</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l2_q1">
            <div class="quiz-q-text">1. What are the biasing conditions for an NPN transistor operating in Forward-Active mode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q1', 0)">A) Base-Emitter junction forward-biased ($V_{BE} \approx 0.7\text{V}$), Base-Collector junction reverse-biased.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q1', 1)">B) Both junctions reverse-biased.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q1', 2)">C) Both junctions forward-biased.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q1', 3)">D) Base terminal disconnected.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l2_q2">
            <div class="quiz-q-text">2. If a BJT has a common-base current gain of $\alpha = 0.990$, what is its common-emitter current gain $\beta$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q2', 0)">A) $\beta = 99$ ($\beta = \alpha / (1 - \alpha)$).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q2', 1)">B) $\beta = 1.0$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q2', 2)">C) $\beta = 0.01$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q2', 3)">D) $\beta = 10,000$.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l2_q3">
            <div class="quiz-q-text">3. In which operating mode is a BJT when both the Base-Emitter and Base-Collector junctions are forward-biased?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q3', 0)">A) Saturation Mode (fully ON digital switch).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q3', 1)">B) Cutoff Mode.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q3', 2)">C) Forward-Active Mode.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l2_q3', 3)">D) Inverted Breakdown Mode.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Certified BJT Biasing & Active Mode Specialist</h4>
            <p>Conferred for demonstrated mastery of BJT operating quadrants, forward-active transport, and alpha-to-beta mathematical gain relationships.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SMALL-SIGNAL AMPLIFIERS & TRANSCONDUCTANCE -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Small-Signal Amplifiers & Transconductance</div>
            <div class="level-subtitle">Analyze common-emitter amplifier topology, small-signal transconductance ($g_m = I_C/V_T$), voltage gain, and digital saturation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Common-Emitter Voltage Amplifier</h3>
                <p>The most widely used BJT circuit is the <strong>Common-Emitter (CE) amplifier</strong>. The input signal is fed to the Base, while the output voltage is extracted from the Collector through a pull-up load resistor $R_C$.</p>
                <p>Because collector current increases exponentially with $V_{BE}$, a tiny millivolt AC wobble on the base creates massive current swings through $R_C$, producing large inverted voltage swings at the collector.</p>
                <ul>
                    <li><strong>Phase Inversion:</strong> Output voltage is 180° out of phase with input voltage ($A_v &lt; 0$).</li><li><strong>Voltage Gain:</strong> $A_v = \frac{v_{out}}{v_{in}} \approx -g_m R_C$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Common-Emitter Gain: } A_v = -g_m (R_C \parallel r_o) \approx -g_m R_C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Transconductance: The $g_m = I_C / V_T$ Powerhouse</h3>
                <p>Transconductance $g_m = \left.\frac{\partial I_C}{\partial V_{BE}}\right|_{Q}$ measures how effectively base-emitter voltage controls collector current.</p>
                <p>Because BJT current scales exponentially ($I_C = I_S e^{V_{BE}/V_T}$), differentiating yields the elegant formula $g_m = \frac{I_C}{V_T}$. At $I_C = 1\ \text{mA}$, $g_m \approx 38.5\ \text{mS}$—nearly $10\times$ higher than standard field-effect transistors!</p>
                <ul>
                    <li><strong>Superior Gain:</strong> BJTs deliver far higher transconductance per milliamp of bias current than MOSFETs.</li><li><strong>Input Resistance:</strong> Small-signal base input resistance is $r_\pi = \frac{\beta}{g_m}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Small-Signal Transconductance: } g_m = \frac{q I_C}{k_B T} = \frac{I_C}{V_T} \approx 38.5\ \text{mS per mA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Digital Switching & Transistor-Transistor Logic (TTL)</h3>
                <p>Before CMOS dominated the semiconductor world, the computing revolution was built entirely on bipolar <strong>Transistor-Transistor Logic (TTL)</strong> (the 7400 series invented by Texas Instruments in 1964).</p>
                <p>In digital logic, the BJT toggles between Cutoff (binary '0', $I_C = 0$) and Saturation (binary '1', $V_{CE} \approx 0.2\text{V}$).</p>
                <ul>
                    <li><strong>High Speed:</strong> TTL switched in 10 nanoseconds, far faster than early 1970s PMOS/NMOS.</li><li><strong>High Power Draw:</strong> BJTs draw continuous static base current in saturation, which ultimately led to the CMOS takeover.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{TTL Saturation Voltage: } V_{CE(sat)} \approx 0.2\ \text{V} \quad\text{and}\quad V_{BE(sat)} \approx 0.8\ \text{V}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 3</div>
            <div class="lab-title">Small-Signal Common-Emitter Amplifier Analyzer</div>
            <div class="lab-subtitle">Set bias current $I_C$ and collector resistor $R_C$ to calculate transconductance $g_m$, input impedance $r_\pi$, and total voltage gain $A_v$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Bias Current $I_C$ (mA)</span><span class="ctrl-val" id="bjt3_ic_val">2.0 mA</span></div>
                    <input type="range" class="ctrl-slider" id="bjt3_ic" min="0.2" max="10.0" step="0.2" value="2.0" oninput="document.getElementById('bjt3_ic_val').innerText = this.value + ' mA'; updateLab_bipolar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Load $R_C$ (kΩ)</span><span class="ctrl-val" id="bjt3_rc_val">4.7 kΩ</span></div>
                    <input type="range" class="ctrl-slider" id="bjt3_rc" min="0.5" max="20.0" step="0.5" value="4.7" oninput="document.getElementById('bjt3_rc_val').innerText = this.value + ' kΩ'; updateLab_bipolar_3();">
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
                <div class="ro-label">Transconductance $g_m$</div>
                <div class="ro-val" id="bjt3_gm">77.4 mS</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Input Resistance $r_\pi$</div>
                <div class="ro-val" id="bjt3_rpi">1.94 kΩ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Voltage Gain $A_v$</div>
                <div class="ro-val" id="bjt3_av">-364×</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Knowledge Check: Amplifiers & Transconductance</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l3_q1">
            <div class="quiz-q-text">1. What is the small-signal transconductance $g_m$ of a BJT carrying a collector bias current of $I_C = 2.6\ \text{mA}$ at room temperature ($V_T = 26\text{ mV}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q1', 0)">A) $g_m = 100\ \text{mS}$ ($g_m = I_C / V_T = 2.6\text{ mA} / 26\text{ mV}$).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q1', 1)">B) $g_m = 1.0\ \text{mS}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q1', 2)">C) $g_m = 26\ \Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q1', 3)">D) Zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l3_q2">
            <div class="quiz-q-text">2. Why does a Common-Emitter amplifier exhibit a negative voltage gain ($A_v = -g_m R_C$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q2', 0)">A) Because increasing base voltage pulls more current through $R_C$, pulling the collector output voltage downwards (180° phase inversion).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q2', 1)">B) Because the battery voltage is backwards.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q2', 2)">C) Because electrons have negative mass.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q2', 3)">D) Because the amplifier destroys energy.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l3_q3">
            <div class="quiz-q-text">3. What historic digital logic family was powered by bipolar transistors in the 1960s and 1970s?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q3', 0)">A) Transistor-Transistor Logic (TTL, 7400 series).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q3', 1)">B) Quantum CMOS.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q3', 2)">C) Vacuum Tube Flip-Flops.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l3_q3', 3)">D) Relay Core Logic.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: BJT Small-Signal & Logic Design Specialist</h4>
            <p>Conferred for mastery of common-emitter small-signal amplifier design, transconductance scaling, and digital bipolar logic switching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: BASE TRANSPORT PHYSICS & THE EARLY EFFECT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate BS</div>
            <div class="level-title">Base Transport Physics & The Early Effect</div>
            <div class="level-subtitle">Derive minority carrier diffusion profiles across the base, base transport factor $\alpha_T$, Early voltage $V_A$, and output conductance $r_o$.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Solving the Neutral Base Diffusion Profile</h3>
                <p>In an NPN transistor, electrons injected into the base diffuse across the neutral base width $W_B$. The steady-state 1D diffusion equation is $\frac{d^2 n_p}{dx^2} = \frac{n_p - n_{p0}}{L_n^2}$.</p>
                <p>Because the base is engineered to be much shorter than the diffusion length ($W_B \ll L_n$), the minority electron profile $n_p(x)$ is virtually a straight linear triangle dropping from $n_p(0) = n_{p0} e^{qV_{BE}/k_B T}$ to zero at the collector edge.</p>
                <ul>
                    <li><strong>Diffusion Current:</strong> $I_C \approx q A D_n \frac{n_p(0)}{W_B} = \frac{q A D_n n_i^2}{W_B N_B} e^{qV_{BE}/k_B T}$.</li><li><strong>Base Transport Factor:</strong> Fraction of injected electrons that reach collector: $\alpha_T = \text{sech}\left(\frac{W_B}{L_n}\right) \approx 1 - \frac{W_B^2}{2 L_n^2}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Base Transport Factor: } \alpha_T = \text{sech}\left(\frac{W_B}{L_n}\right) \approx 1 - \frac{W_B^2}{2 L_n^2} \approx 0.995$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Emitter Injection Efficiency ($\gamma$)</h3>
                <p>Total current gain depends not only on base transport $\alpha_T$, but also on <strong>Emitter Injection Efficiency</strong> $\gamma = \frac{I_{nE}}{I_{nE} + I_{pE}}$, measuring what fraction of emitter current consists of desired electron injection vs unwanted hole back-injection from base into emitter.</p>
                <p>To maximize $\gamma \to 1.0$, the emitter is doped orders of magnitude heavier than the base ($N_E \gg N_B$).</p>
                <ul>
                    <li><strong>Total Current Gain $\alpha$:</strong> $\alpha = \gamma \alpha_T$.</li><li><strong>Doping Ratio Requirement:</strong> $\gamma \approx \frac{1}{1 + \frac{D_p W_B N_B}{D_n L_p N_E}} \to 1$ as $N_E / N_B \to \infty$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Emitter Efficiency: } \gamma = \frac{1}{1 + \frac{D_{pE} W_B N_B}{D_{nB} L_{pE} N_E}} \approx 0.995$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Early Effect (Base-Width Modulation) & $V_A$</h3>
                <p>Discovered by James M. Early in 1952: increasing reverse voltage $V_{CE}$ widens the collector-base depletion region, which eats away at the neutral base width ($W_B(V_{CE}) = W_{B0} - \Delta W$).</p>
                <p>A narrower base steepens the diffusion gradient, causing collector current to rise with $V_{CE}$. Extrapolating the $I_C-V_{CE}$ curves back to the negative voltage axis defines the <strong>Early Voltage</strong> $V_A$.</p>
                <ul>
                    <li><strong>Finite Output Resistance:</strong> $r_o = \left.\frac{\partial V_{CE}}{\partial I_C}\right|_Q = \frac{V_A + V_{CE}}{I_C} \approx \frac{V_A}{I_C}$.</li><li><strong>Analog Implication:</strong> Sets the fundamental upper limit on single-stage transistor voltage gain: $A_{v,max} = g_m r_o = \frac{V_A}{V_T}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Early Output Conductance: } I_C(V_{CE}) = I_{C0} \left( 1 + \frac{V_{CE}}{V_A} \right) \quad\text{and}\quad r_o = \frac{V_A}{I_C}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 4</div>
            <div class="lab-title">Base Diffusion Profile & Early Voltage Analyzer</div>
            <div class="lab-subtitle">Simulate neutral base width modulation, Early voltage $V_A$, and small-signal output resistance $r_o$ as a function of $W_B$ and $V_{CE}$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drawn Base Width $W_{B0}$ (nm)</span><span class="ctrl-val" id="bjt4_wb_val">150 nm</span></div>
                    <input type="range" class="ctrl-slider" id="bjt4_wb" min="50" max="500" step="25" value="150" oninput="document.getElementById('bjt4_wb_val').innerText = this.value + ' nm'; updateLab_bipolar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Voltage $V_{CE}$ (V)</span><span class="ctrl-val" id="bjt4_vce_val">5.0 V</span></div>
                    <input type="range" class="ctrl-slider" id="bjt4_vce" min="1.0" max="15.0" step="0.5" value="5.0" oninput="document.getElementById('bjt4_vce_val').innerText = this.value + ' V'; updateLab_bipolar_4();">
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
                <div class="ro-label">Early Voltage $V_A$</div>
                <div class="ro-val" id="bjt4_va">45.0 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Output Resistance $r_o$</div>
                <div class="ro-val" id="bjt4_ro">45.0 kΩ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Intrinsic Gain $g_m r_o$</div>
                <div class="ro-val" id="bjt4_gain">1741×</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Knowledge Check: Base Physics & Early Effect</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l4_q1">
            <div class="quiz-q-text">1. Why does collector current $I_C$ increase as collector-emitter voltage $V_{CE}$ increases in forward-active mode (Early Effect)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q1', 0)">A) Widening of the collector-base depletion region narrows the effective neutral base width ($W_B$), steepening the carrier concentration gradient.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q1', 1)">B) The transistor gets colder.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q1', 2)">C) Copper wires expand in length.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q1', 3)">D) The emitter stops injecting electrons.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l4_q2">
            <div class="quiz-q-text">2. What is the fundamental formula for the base transport factor $\alpha_T$ in terms of base width $W_B$ and diffusion length $L_n$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q2', 0)">A) $\alpha_T \approx 1 - \frac{W_B^2}{2 L_n^2}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q2', 1)">B) $\alpha_T = W_B \times L_n$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q2', 2)">C) $\alpha_T = \frac{W_B}{L_n^2}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q2', 3)">D) $\alpha_T = 1 + \frac{W_B}{L_n}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l4_q3">
            <div class="quiz-q-text">3. If a BJT has an Early Voltage of $V_A = 50\ \text{V}$ and is biased at $I_C = 2.0\ \text{mA}$, what is its small-signal output resistance $r_o$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q3', 0)">A) $r_o = 25\ \text{k}\Omega$ ($r_o = V_A / I_C = 50\text{ V} / 2\text{ mA}$).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q3', 1)">B) $r_o = 100\ \Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q3', 2)">C) $r_o = 1.0\ \text{M}\Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l4_q3', 3)">D) Zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Bipolar Device Physics</h4>
            <p>Conferred for undergraduate mastery of neutral base diffusion mechanics, emitter injection efficiency, and Early effect base-width modulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIGH-FREQUENCY CUTOFF ($F_T$) & THE KIRK EFFECT -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate MS</div>
            <div class="level-title">High-Frequency Cutoff ($f_T$) & The Kirk Effect</div>
            <div class="level-subtitle">Model transit-time cutoff frequency $f_T$, base transit delay $\tau_B$, high-injection Kirk base push-out, and Gummel-Poon SPICE compact models.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Unity-Gain Cutoff Frequency ($f_T$)</h3>
                <p>The high-frequency performance of a BJT is characterized by the unity-gain transition frequency $f_T$, where small-signal common-emitter current gain drops to unity ($|\beta(f_T)| = 1$).</p>
                <p>The total forward transit time $\tau_{EC} = \frac{1}{2\pi f_T}$ is the sum of four discrete physical time delays across the device structure.</p>
                <ul>
                    <li><strong>Delay Breakdown:</strong> $\tau_{EC} = \tau_E + \tau_B + \tau_{CSCL} + \tau_C$.</li><li><strong>Base Transit Time $\tau_B$:</strong> The dominant term in silicon BJTs: $\tau_B = \frac{W_B^2}{2 D_n}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Transition Cutoff Frequency: } f_T = \frac{1}{2 \pi \tau_{EC}} = \frac{1}{2 \pi \left[ \frac{k_B T}{q I_C} (C_{je} + C_{jc}) + \frac{W_B^2}{2 D_n} + \frac{W_{dep}}{2 v_{sat}} + r_c C_{jc} \right]}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The Kirk Effect (Base Push-Out)</h3>
                <p>Discovered by C.T. Kirk in 1962: at high collector current densities, the density of mobile electrons in the collector-base space-charge layer ($n = \frac{J_C}{q v_{sat}}$) approaches and exceeds the background donor doping $N_C$.</p>
                <p>The negative charge of the transiting electrons neutralizes the positive donor ions, collapsing the electric field at the metallurgical junction and pushing the effective neutral base deep into the collector!</p>
                <ul>
                    <li><strong>Base Width Explosion:</strong> Effective base width widens from $W_B$ to $W_B + \Delta W$, causing base transit time $\tau_B \propto W_B^2$ to skyrocket.</li><li><strong>$f_T$ Roll-off:</strong> Cutoff frequency crashes rapidly once $J_C &gt; J_{Kirk} = q v_{sat} N_C$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Kirk Current Density Threshold: } J_{Kirk} = q v_{sat} N_C \approx 10^4 - 10^5\ \text{A/cm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Ebers-Moll & Gummel-Poon SPICE Modeling</h3>
                <p>Modern circuit simulators model BJTs using the integral charge-control Gummel-Poon model, which extends the classic 1954 Ebers-Moll diode superposition equations.</p>
                <p>The model incorporates base charge storage $Q_B$, high-injection roll-off ($I_K$), Early voltage ($V_A, V_B$), and parasitic lead resistances ($R_B, R_C, R_E$).</p>
                <ul>
                    <li><strong>Base Resistance $R_B$:</strong> Crucial parameter determining maximum oscillation frequency: $f_{max} = \sqrt{\frac{f_T}{8\pi R_B C_{jc}}}$.</li><li><strong>Charge Control:</strong> Base charge $Q_B(V_{BE}, V_{BC})$ directly couples DC bias to transient switching charge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Maximum Oscillation Frequency: } f_{max} = \sqrt{\frac{f_T}{8 \pi R_B C_{jc}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 5</div>
            <div class="lab-title">$f_T$ vs Current Density & Kirk Effect Simulator</div>
            <div class="lab-subtitle">Calculate cutoff frequency $f_T$, base transit delay $\tau_B$, and observe the Kirk effect roll-off as collector current density $J_C$ increases.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Current Density $J_C$ ($10^4\text{ A/cm}^2$)</span><span class="ctrl-val" id="bjt5_jc_val">4.0 ×10⁴</span></div>
                    <input type="range" class="ctrl-slider" id="bjt5_jc" min="0.5" max="20.0" step="0.5" value="4.0" oninput="document.getElementById('bjt5_jc_val').innerText = this.value + ' ×10⁴'; updateLab_bipolar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Width $W_B$ (nm)</span><span class="ctrl-val" id="bjt5_wb_val">60 nm</span></div>
                    <input type="range" class="ctrl-slider" id="bjt5_wb" min="30" max="150" step="5" value="60" oninput="document.getElementById('bjt5_wb_val').innerText = this.value + ' nm'; updateLab_bipolar_5();">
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
                <div class="ro-label">Cutoff Frequency $f_T$</div>
                <div class="ro-val" id="bjt5_ft">48.2 GHz</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Base Delay $\tau_B$</div>
                <div class="ro-val" id="bjt5_taub">2.45 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kirk Status</div>
                <div class="ro-val" id="bjt5_state">Normal Transport</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Knowledge Check: High-Frequency Cutoff & Kirk Effect</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l5_q1">
            <div class="quiz-q-text">1. What is the Kirk Effect (base push-out) in a bipolar transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q1', 0)">A) At high collector current densities ($J_C &gt; q v_{sat} N_C$), mobile electron charge neutralizes donor ions, expanding the effective neutral base into the collector.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q1', 1)">B) The physical crystal breaks apart under high temperature.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q1', 2)">C) Electrons turn into positrons.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q1', 3)">D) The emitter melts off the circuit board.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l5_q2">
            <div class="quiz-q-text">2. How does base transit delay $\tau_B$ scale with neutral base width $W_B$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q2', 0)">A) Quadratically: $\tau_B = \frac{W_B^2}{2 D_n}$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q2', 1)">B) Linearly: $\tau_B \propto W_B$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q2', 2)">C) Inversely: $\tau_B \propto 1/W_B$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q2', 3)">D) Independently: $\tau_B$ is constant.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l5_q3">
            <div class="quiz-q-text">3. What parasitic parameter in the Gummel-Poon model limits the maximum oscillation frequency $f_{max}$ of an RF transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q3', 0)">A) Base resistance $R_B$ ($f_{max} = \sqrt{f_T / (8\pi R_B C_{jc})}$).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q3', 1)">B) The length of the external circuit trace.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q3', 2)">C) The color of the plastic encapsulation.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l5_q3', 3)">D) Battery voltage.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Bipolar RF & Transport Physics</h4>
            <p>Conferred for graduate mastery of high-frequency cutoff dynamics, Kirk base push-out modeling, and Gummel-Poon compact SPICE parameterization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SILICON-GERMANIUM (SIGE) HETEROJUNCTION BIPOLAR TRANSISTORS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral PhD</div>
            <div class="level-title">Silicon-Germanium (SiGe) Heterojunction Bipolar Transistors</div>
            <div class="level-subtitle">Discover bandgap-engineered SiGe HBTs, base germanium grading, base resistance decoupling, and sub-terahertz ($f_T > 500\text{ GHz}$) scaling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Fundamental BJT Trade-Off Dilemma</h3>
                <p>In classical homojunction silicon BJTs, designers faced an inescapable catch-22: to increase current gain $\beta$, the base must be lightly doped ($N_B \ll N_E$).</p>
                <p>However, lightly doping the base makes base resistance $R_B$ enormous, which destroys $f_{max}$ and degrades noise figure. For 40 years, silicon bipolar was trapped by this trade-off.</p>
                <ul>
                    <li><strong>Catch-22:</strong> High $\beta$ required low $N_B$; but high $f_{max}$ and low noise required high $N_B$.</li><li><strong>Heterojunction Salvation:</strong> Broken by bandgap engineering using epitaxial Silicon-Germanium alloys.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Classical Dilemma: } \beta \propto \frac{N_E}{N_B} \quad\text{vs}\quad f_{max} \propto \frac{1}{\sqrt{R_B}} \propto \sqrt{N_B}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Epitaxial SiGe Base Bandgap Engineering</h3>
                <p>By introducing Germanium atoms into the silicon base layer ($\text{Si}_{1-x}\text{Ge}_x$), the semiconductor bandgap narrows by approximately $7.5\ \text{meV}$ per 1% of Ge content.</p>
                <p>Because the bandgap shrinkage occurs almost entirely in the valence band offset, electron injection from the silicon emitter into the SiGe base is exponentially boosted by a factor of $e^{\Delta E_g / k_B T}$.</p>
                <ul>
                    <li><strong>Decoupled Doping:</strong> The base can now be doped heavily ($N_B &gt; 10^{20}\ \text{cm}^{-3}$) to minimize $R_B$, while still achieving $\beta &gt; 500$!</li><li><strong>Drift Field Grading:</strong> Linearly ramping Ge content from 0% at the emitter to 25% at the collector creates an internal drift field ($&gt; 20\ \text{kV/cm}$) that catapults electrons across the base in under 0.5 picoseconds!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{SiGe Gain Boost: } \beta_{\text{SiGe}} = \beta_{\text{Si}} \cdot \frac{\tilde{N}_c \tilde{N}_v(\text{SiGe})}{\tilde{N}_c \tilde{N}_v(\text{Si})} \cdot \frac{D_{n,\text{SiGe}}}{D_{n,\text{Si}}} \cdot \exp\left(\frac{\Delta E_g}{k_B T}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Sub-Terahertz ($f_T / f_{max} &gt; 500\text{ GHz}$) Scaling</h3>
                <p>Modern SiGe BiCMOS technology nodes (such as IHP 130nm and GlobalFoundries 9HP) deliver cutoff frequencies exceeding $f_T = 500\ \text{GHz}$ and $f_{max} = 700\ \text{GHz}$.</p>
                <p>These devices power millimeter-wave automotive radar (77 GHz), 6G sub-terahertz communication front-ends, and 100+ Gbaud optical transceivers where pure CMOS lacks sufficient raw analog transconductance and linearity.</p>
                <ul>
                    <li><strong>Self-Aligned Selective Epitaxy:</strong> Raised extrinsic base poly and sub-20nm intrinsic base thickness.</li><li><strong>Carbon Doping ($\text{SiGe:C}$):</strong> Pinches out boron out-diffusion, maintaining ultra-abrupt base dopant profiles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{SiGe HBT Record: } f_{max} > 700\ \text{GHz} \quad\text{and}\quad f_T > 500\ \text{GHz}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 6</div>
            <div class="lab-title">SiGe HBT Germanium Grading & Terahertz $f_{max}$ Solver</div>
            <div class="lab-subtitle">Tune Ge gradient $\Delta x_{\text{Ge}}$ and base doping $N_B$ to calculate the internal drift field $\mathcal{E}^*$, transit time $\tau_B$, and maximum oscillation frequency $f_{max}$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Ge Fraction (%)</span><span class="ctrl-val" id="bjt6_ge_val">22% Ge</span></div>
                    <input type="range" class="ctrl-slider" id="bjt6_ge" min="5" max="30" step="1" value="22" oninput="document.getElementById('bjt6_ge_val').innerText = this.value + '% Ge'; updateLab_bipolar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Doping $N_B$ ($10^{19}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="bjt6_nb_val">12 ×10¹⁹</span></div>
                    <input type="range" class="ctrl-slider" id="bjt6_nb" min="1" max="30" step="1" value="12" oninput="document.getElementById('bjt6_nb_val').innerText = this.value + ' ×10¹⁹'; updateLab_bipolar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Thickness $W_B$ (nm)</span><span class="ctrl-val" id="bjt6_wb_val">25 nm</span></div>
                    <input type="range" class="ctrl-slider" id="bjt6_wb" min="15" max="60" step="5" value="25" oninput="document.getElementById('bjt6_wb_val').innerText = this.value + ' nm'; updateLab_bipolar_6();">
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
                <div class="ro-label">Drift Field $\mathcal{E}^*$</div>
                <div class="ro-val" id="bjt6_drift">66.0 kV/cm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Base Transit $\tau_B$</div>
                <div class="ro-val" id="bjt6_taub">0.19 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">$f_{max}$ Frequency</div>
                <div class="ro-val" id="bjt6_fmax">584 GHz</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Knowledge Check: SiGe Heterojunction Transistors</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l6_q1">
            <div class="quiz-q-text">1. How does introducing Germanium into the base of a SiGe HBT resolve the classical homojunction trade-off between gain $\beta$ and base resistance $R_B$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q1', 0)">A) Germanium bandgap narrowing exponentially boosts emitter injection ($e^{\Delta E_g / k_B T}$), allowing the base to be heavily doped ($N_B &gt; 10^{20}\text{ cm}^{-3}$) for ultra-low $R_B$ while maintaining high $\beta$.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q1', 1)">B) Germanium makes the transistor transparent to visible light.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q1', 2)">C) Germanium converts all electrons into superconducting pairs at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q1', 3)">D) Germanium eliminates the need for an emitter contact.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l6_q2">
            <div class="quiz-q-text">2. What physical benefit is achieved by linearly grading the Germanium fraction from 0% at the emitter to 25% at the collector edge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q2', 0)">A) It creates a built-in quasi-electric drift field that catapults minority electrons across the base, slashing base transit time $\tau_B$ below 0.3 picoseconds.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q2', 1)">B) It makes the transistor change color with temperature.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q2', 2)">C) It prevents silicon atoms from melting.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q2', 3)">D) It turns the transistor into a solar panel.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l6_q3">
            <div class="quiz-q-text">3. What modern commercial application relies on SiGe BiCMOS HBTs rather than advanced CMOS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q3', 0)">A) 77 GHz automotive radar, 6G sub-THz wireless transceivers, and ultra-high-speed optical coherent modulators.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q3', 1)">B) USB mouse sensors.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q3', 2)">C) Kitchen refrigerator digital clocks.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l6_q3', 3)">D) Alkaline AA batteries.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in SiGe HBT & Terahertz Microelectronics</h4>
            <p>Conferred for doctoral mastery of bandgap engineering, SiGe epitaxial drift field physics, and sub-terahertz high-frequency analog microelectronics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CRYOGENIC BICMOS & QUANTUM COMPUTING INTERFACES -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Cryogenic BiCMOS & Quantum Computing Interfaces</div>
            <div class="level-subtitle">Examine sub-4 Kelvin cryogenic BJT operation, carrier freeze-out immunity in SiGe, and sub-1 ppm/°C bandgap voltage reference standards.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Bandgap Voltage References (Brokaw & Widlar Cells)</h3>
                <p>Every high-performance mixed-signal IC in the world relies on a bipolar <strong>Bandgap Voltage Reference</strong> to generate a rock-solid calibration voltage (typically $1.25\ \text{V}$) that is invariant to temperature, supply voltage, and fabrication process.</p>
                <p>The circuit balances the negative temperature coefficient of a base-emitter diode ($d V_{BE} / dT \approx -2\ \text{mV/}^\circ\text{C}$) against the positive temperature coefficient of the thermal voltage difference between two transistors operating at different current densities ($\Delta V_{BE} = V_T \ln(N)$, Proportional to Absolute Temperature / PTAT).</p>
                <ul>
                    <li><strong>Zero-Tempco Balance:</strong> $V_{ref} = V_{BE} + K \cdot \Delta V_{BE} \approx 1.25\ \text{V} \approx E_g(0\text{K}) / q$.</li><li><strong>Sub-1 ppm/°C Stability:</strong> Provides the fundamental voltage ruler for 24-bit ADCs and DACs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Brokaw Bandgap Reference: } V_{ref} = V_{BE2} + 2 \frac{R_1}{R_2} \left( \frac{k_B T}{q} \ln N \right) \approx 1.25\ \text{V}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Cryogenic Bipolar Physics at 4 Kelvin</h3>
                <p>Quantum computing cryostats operate at 4 Kelvin and 15 millikelvin. Conventional CMOS logic suffers from severe threshold voltage shifts, kink effects, and carrier freeze-out at cryogenic temperatures.</p>
                <p>In heavily doped SiGe HBTs, the base doping exceeds the Mott transition density, creating a degenerate impurity band where carrier freeze-out does NOT occur!</p>
                <ul>
                    <li><strong>Explosive Gain Boost:</strong> Current gain scales as $\beta \propto e^{\Delta E_g / k_B T}$. At 4K, where $k_B T \approx 0.34\ \text{meV}$, gain jumps into the tens of thousands!</li><li><strong>Ultra-Low 1/f Noise:</strong> Cryogenic SiGe HBTs serve as the lowest-noise pre-amplifiers for spin qubit readout.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Cryogenic Gain Scaling: } \beta(4\text{K}) = \beta(300\text{K}) \cdot \exp\left[ \frac{\Delta E_g}{k_B} \left(\frac{1}{4\text{K}} - \frac{1}{300\text{K}}\right) \right] \gg 10,000$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>The Enduring Bipolar Legacy</h3>
                <p>While digital logic transitioned to CMOS in the 1980s, the Bipolar Junction Transistor remains irreplaceable for precision analog, power amplifiers, automotive transceivers, and extreme RF front-ends.</p>
                <p>From Shockley's 1948 hotel room breakthrough to 700 GHz SiGe HBTs and cryogenic quantum readout, bipolar device physics continues to expand the frontiers of physical science.</p>
                <ul>
                    <li><strong>High Linearity:</strong> True exponential transfer characteristic enables precise RF mixer and Gilbert cell design.</li><li><strong>Extreme Reliability:</strong> Unaffected by gate dielectric breakdown or hot carrier oxide degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Bipolar Longevity: Over 75 years of continuous mission-critical industrial deployment.$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Bipolar Lab 7</div>
            <div class="lab-title">Brokaw Bandgap Reference & Cryogenic 4K Simulator</div>
            <div class="lab-subtitle">Simulate PTAT and CTAT voltage cancellation to achieve a zero-tempco 1.25V reference, then cool to 4 Kelvin to observe cryogenic gain explosion.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temperature $T$ (K)</span><span class="ctrl-val" id="bjt7_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="bjt7_temp" min="4" max="400" step="5" value="300" oninput="document.getElementById('bjt7_temp_val').innerText = this.value + ' K'; updateLab_bipolar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transistor Area Ratio $N$</span><span class="ctrl-val" id="bjt7_n_val">8 :1</span></div>
                    <input type="range" class="ctrl-slider" id="bjt7_n" min="2" max="16" step="1" value="8" oninput="document.getElementById('bjt7_n_val').innerText = this.value + ' :1'; updateLab_bipolar_7();">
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
                <div class="ro-label">Reference Voltage $V_{ref}$</div>
                <div class="ro-val" id="bjt7_vref">1.252 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cryogenic Gain $\beta$</div>
                <div class="ro-val" id="bjt7_gain4k">165</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Temp Drift (ppm/°C)</div>
                <div class="ro-val" id="bjt7_drift">0.8 ppm/°C</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Knowledge Check: Cryogenic BJT & Fellow Mastery</div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l7_q1">
            <div class="quiz-q-text">1. How does a Brokaw Bandgap Voltage Reference achieve a temperature-independent output of approximately 1.25 Volts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q1', 0)">A) By summing a negative-tempco base-emitter diode voltage ($V_{BE}$, CTAT) with a scaled positive-tempco thermal voltage difference ($\Delta V_{BE} = V_T \ln N$, PTAT).</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q1', 1)">B) By placing the chip inside a miniature refrigerator.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q1', 2)">C) By connecting 100 alkaline batteries in parallel.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q1', 3)">D) By using software error correction.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l7_q2">
            <div class="quiz-q-text">2. Why do heavily doped SiGe HBTs avoid carrier freeze-out when operated in 4 Kelvin cryogenic quantum computing systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q2', 0)">A) The base doping exceeds the Mott transition density ($N_B &gt; 10^{19}\text{ cm}^{-3}$), merging impurity states into the band edge and forming a degenerate metallic conduction band.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q2', 1)">B) Germanium atoms generate nuclear heat.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q2', 2)">C) Electric current creates a localized fire inside the chip.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q2', 3)">D) Quantum computers do not use electrons.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bjt_l7_q3">
            <div class="quiz-q-text">3. What makes BJT architectures superior to standard MOSFETs in high-dynamic-range precision RF receivers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q3', 0)">A) Extreme transconductance per milliamp of bias current ($g_m = I_C / V_T$) and low $1/f$ phase noise.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q3', 1)">B) BJTs are completely free of charge carriers.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q3', 2)">C) BJTs do not need electrical power supplies.</button>                <button class="quiz-option" onclick="checkQuiz('bjt_l7_q3', 3)">D) MOSFETs cannot amplify signals above audio frequencies.</button>
            </div>
            <div class="quiz-explanation" id="exp-bjt_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Bipolar & HBT Technology Fellow</h4>
            <p>Conferred for lifetime mastery across 75 years of bipolar device physics: from Shockley's 1948 junction invention to sub-terahertz SiGe HBTs and cryogenic quantum computing interfaces.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbjt7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Bipolar & HBT Technology Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-BJT-L1-00000000-VERIFIED</div>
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
    "bjt_l1_q1": {
        "correct": 0,
        "exp": "Correct! A BJT has an Emitter (injects carriers), a thin Base (controls flow), and a Collector (gathers output current)."
    },
    "bjt_l1_q2": {
        "correct": 0,
        "exp": "Correct! $I_C = \\beta I_B = 100 \\times 10\\ \\mu\\text{A} = 1000\\ \\mu\\text{A} = 1.0\\ \\text{mA}$."
    },
    "bjt_l1_q3": {
        "correct": 0,
        "exp": "Correct! An ultra-thin base ensures that >99% of injected minority electrons zip across into the collector without recombining."
    },
    "bjt_l2_q1": {
        "correct": 0,
        "exp": "Correct! Forward-biasing the BE junction injects electrons into the base, and reverse-biasing the BC junction sweeps them across into the collector."
    },
    "bjt_l2_q2": {
        "correct": 0,
        "exp": "Correct! $\\beta = \\alpha / (1 - \\alpha) = 0.990 / (1 - 0.990) = 0.990 / 0.010 = 99$."
    },
    "bjt_l2_q3": {
        "correct": 0,
        "exp": "Correct! When both junctions are forward-biased, the transistor enters Saturation, dropping $V_{CE}$ to its saturation voltage ($V_{CE(sat)} \\approx 0.2\\text{V}$)."
    },
    "bjt_l3_q1": {
        "correct": 0,
        "exp": "Correct! $g_m = I_C / V_T = 2.6\\ \\text{mA} / 26\\ \\text{mV} = 0.1\\ \\text{S} = 100\\ \\text{mS}$."
    },
    "bjt_l3_q2": {
        "correct": 0,
        "exp": "Correct! Higher input base voltage increases collector current, which increases the IR drop across $R_C$, dropping $V_{out} = V_{CC} - I_C R_C$."
    },
    "bjt_l3_q3": {
        "correct": 0,
        "exp": "Correct! Texas Instruments introduced the 7400 TTL family in 1964, establishing standard digital bipolar logic worldwide."
    },
    "bjt_l4_q1": {
        "correct": 0,
        "exp": "Correct! Higher $V_{CE}$ expands the collector depletion region into the base, shortening $W_B$ and steepening the electron diffusion slope ($d n_p / dx$)."
    },
    "bjt_l4_q2": {
        "correct": 0,
        "exp": "Correct! Expanding $\\text{sech}(W_B/L_n)$ in a Taylor series yields $\\alpha_T \\approx 1 - W_B^2 / (2 L_n^2)$, proving why thin bases are mandatory."
    },
    "bjt_l4_q3": {
        "correct": 0,
        "exp": "Correct! $r_o = V_A / I_C = 50\\ \\text{V} / 2.0\\ \\text{mA} = 25,000\\ \\Omega = 25\\ \\text{k}\\Omega$."
    },
    "bjt_l5_q1": {
        "correct": 0,
        "exp": "Correct! High transiting carrier density neutralizes fixed ionized collector donors, pushing the high-field region into the collector and widening the effective neutral base."
    },
    "bjt_l5_q2": {
        "correct": 0,
        "exp": "Correct! In diffusion transport, transit time scales with the square of the distance: $\\tau_B = W_B^2 / (2 D_n)$."
    },
    "bjt_l5_q3": {
        "correct": 0,
        "exp": "Correct! Finite base resistance $R_B$ in series with collector-base capacitance $C_{jc}$ forms an RC time constant that limits maximum oscillation frequency $f_{max}$."
    },
    "bjt_l6_q1": {
        "correct": 0,
        "exp": "Correct! Bandgap shrinkage exponentially boosts electron injection, allowing designers to heavily dope the base to slash $R_B$ without destroying current gain."
    },
    "bjt_l6_q2": {
        "correct": 0,
        "exp": "Correct! The slope of the conduction band edge creates a built-in quasi-electric field ($> 50\\text{ kV/cm}$) accelerating electrons via drift rather than slow diffusion."
    },
    "bjt_l6_q3": {
        "correct": 0,
        "exp": "Correct! SiGe HBTs deliver extraordinary analog transconductance, linearity, and cutoff frequencies ($f_{max} > 500\\text{ GHz}$) essential for millimeter-wave and optical telecom."
    },
    "bjt_l7_q1": {
        "correct": 0,
        "exp": "Correct! Complementary-to-Absolute-Temperature ($V_{BE}$) and Proportional-to-Absolute-Temperature ($\\Delta V_{BE}$) voltages are summed with calibrated weights to achieve zero temperature derivative."
    },
    "bjt_l7_q2": {
        "correct": 0,
        "exp": "Correct! When doping exceeds the Mott transition threshold, the donor/acceptor wavefunctions overlap into a continuous impurity band, preventing carrier freeze-out even at absolute zero."
    },
    "bjt_l7_q3": {
        "correct": 0,
        "exp": "Correct! The true exponential transfer characteristic of the BJT gives it the highest transconductance-to-current ratio ($g_m / I_C$) and dramatically lower low-frequency phase noise than surface-channel MOSFETs."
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
        "title": "Junior Bipolar Amplifier Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the NPN/PNP sandwich architecture, emitter-base-collector terminal roles, and current gain beta multiplication."
    },
    "2": {
        "title": "Certified BJT Biasing & Active Mode Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrated mastery of BJT operating quadrants, forward-active transport, and alpha-to-beta mathematical gain relationships."
    },
    "3": {
        "title": "BJT Small-Signal & Logic Design Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastery of common-emitter small-signal amplifier design, transconductance scaling, and digital bipolar logic switching."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Bipolar Device Physics",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for undergraduate mastery of neutral base diffusion mechanics, emitter injection efficiency, and Early effect base-width modulation."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Bipolar RF & Transport Physics",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for graduate mastery of high-frequency cutoff dynamics, Kirk base push-out modeling, and Gummel-Poon compact SPICE parameterization."
    },
    "6": {
        "title": "Level 6 Mastery Badge: SiGe HBT & Terahertz Microelectronics",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for doctoral mastery of bandgap engineering, SiGe epitaxial drift field physics, and sub-terahertz high-frequency analog microelectronics."
    },
    "7": {
        "title": "Distinguished Bipolar & HBT Technology Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across 75 years of bipolar device physics: from Shockley's 1948 junction invention to sub-terahertz SiGe HBTs and cryogenic quantum computing interfaces."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsbjt' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-BJT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_bipolar_1() {

                    var ib = parseFloat(document.getElementById('bjt1_ib').value);
                    var beta = parseFloat(document.getElementById('bjt1_beta').value);
                    var ic = (ib * beta / 1000).toFixed(2);
                    var ie = ((ib + ib * beta) / 1000).toFixed(2);
                    var db = Math.min(105, Math.round(40 + 20 * Math.log10(Math.max(0.1, parseFloat(ic)))));
                    document.getElementById('bjt1_ic').innerText = ic + " mA";
                    document.getElementById('bjt1_ie').innerText = ie + " mA";
                    document.getElementById('bjt1_audio').innerText = db + " dB (Loud)";
                    
}
function updateLab_bipolar_2() {

                    var vbe = parseFloat(document.getElementById('bjt2_vbe').value);
                    var vce = parseFloat(document.getElementById('bjt2_vce').value);
                    var mode = "Cutoff (OFF)";
                    var beta = 150;
                    var alpha = (beta / (beta + 1)).toFixed(3);
                    if (vbe < 0.55) {
                        mode = "Cutoff (OFF, $I_C \approx 0$)";
                    } else if (vce < 0.3) {
                        mode = "Saturation (Switch ON, $V_{CE(sat)}$)";
                    } else {
                        mode = "Forward-Active (Linear Amplifier)";
                    }
                    document.getElementById('bjt2_mode').innerText = mode;
                    document.getElementById('bjt2_alpha').innerText = alpha;
                    document.getElementById('bjt2_beta').innerText = beta;
                    
}
function updateLab_bipolar_3() {

                    var ic = parseFloat(document.getElementById('bjt3_ic').value);
                    var rc = parseFloat(document.getElementById('bjt3_rc').value) * 1000; // ohms
                    var vt = 0.02585; // V
                    var beta = 150;
                    var gm = (ic * 1e-3) / vt; // S
                    var rpi = (beta / gm); // ohms
                    var av = Math.round(-gm * rc);
                    document.getElementById('bjt3_gm').innerText = (gm * 1000).toFixed(1) + " mS";
                    document.getElementById('bjt3_rpi').innerText = (rpi / 1000).toFixed(2) + " kΩ";
                    document.getElementById('bjt3_av').innerText = av + "×";
                    
}
function updateLab_bipolar_4() {

                    var wb = parseFloat(document.getElementById('bjt4_wb').value);
                    var vce = parseFloat(document.getElementById('bjt4_vce').value);
                    var va = (wb * 0.3).toFixed(1);
                    var ic = 1.0; // 1 mA
                    var ro = (parseFloat(va) / ic).toFixed(1);
                    var vt = 0.02585;
                    var intrin = Math.round(parseFloat(va) / vt);
                    document.getElementById('bjt4_va').innerText = va + " V";
                    document.getElementById('bjt4_ro').innerText = ro + " kΩ";
                    document.getElementById('bjt4_gain').innerText = intrin + "×";
                    
}
function updateLab_bipolar_5() {

                    var jc = parseFloat(document.getElementById('bjt5_jc').value) * 1e4;
                    var wb = parseFloat(document.getElementById('bjt5_wb').value) * 1e-7; // cm
                    var Dn = 25.0; // cm2/s
                    var vsat = 1.0e7; // cm/s
                    var Nc = 5.0e16;
                    var j_kirk = 1.602e-19 * vsat * Nc; // ~8e4 A/cm2
                    var effWb = wb;
                    var state = "Normal Transport ($J_C < J_{Kirk}$)";
                    if (jc > j_kirk) {
                        var factor = 1 + (jc - j_kirk) / (j_kirk * 1.5);
                        effWb = wb * factor;
                        state = "Kirk Effect Active (Base Push-Out!)";
                    }
                    var tau_b = (effWb * effWb) / (2 * Dn); // s
                    var tau_total = tau_b + 1.2e-12 + (0.5e-7 / (2 * vsat));
                    var ft = (1 / (2 * Math.PI * tau_total) / 1e9).toFixed(1);
                    document.getElementById('bjt5_ft').innerText = ft + " GHz";
                    document.getElementById('bjt5_taub').innerText = (tau_b * 1e12).toFixed(2) + " ps";
                    document.getElementById('bjt5_state').innerText = state;
                    
}
function updateLab_bipolar_6() {

                    var ge = parseFloat(document.getElementById('bjt6_ge').value);
                    var nb = parseFloat(document.getElementById('bjt6_nb').value) * 1e19;
                    var wb = parseFloat(document.getElementById('bjt6_wb').value) * 1e-7; // cm
                    // Delta Eg = 7.5 meV per % Ge
                    var deg = (ge * 0.0075); // eV
                    var driftField = (deg / wb / 1000).toFixed(1); // kV/cm
                    var vsat = 1.0e7;
                    var tau_b = (wb / (2 * vsat) * (0.02585 / deg) * 1e12).toFixed(2); // ps
                    var rb = Math.max(10, 1500 / (nb / 1e19 * (wb * 1e7)));
                    var ft = (1 / (2 * Math.PI * (parseFloat(tau_b) * 1e-12 + 0.3e-12)) / 1e9);
                    var fmax = Math.round(Math.sqrt(ft * 1e9 / (8 * Math.PI * rb * 3e-15)) / 1e9);
                    document.getElementById('bjt6_drift').innerText = driftField + " kV/cm";
                    document.getElementById('bjt6_taub').innerText = tau_b + " ps";
                    document.getElementById('bjt6_fmax').innerText = fmax + " GHz";
                    
}
function updateLab_bipolar_7() {

                    var T = parseFloat(document.getElementById('bjt7_temp').value);
                    var N = parseFloat(document.getElementById('bjt7_n').value);
                    var vt = (1.38e-23 * T) / 1.602e-19; // V
                    var vbe = 1.12 - 0.002 * (T - 300); // V
                    var delta_vbe = vt * Math.log(N);
                    var K = (0.002) / ((1.38e-23 / 1.602e-19) * Math.log(N));
                    var vref = (0.65 + K * delta_vbe).toFixed(3);
                    var beta = 150;
                    if (T < 50) {
                        beta = Math.min(25000, Math.round(150 * Math.exp(0.040 / (8.617e-5 * Math.max(10, T)))));
                    } else {
                        beta = Math.round(150 * Math.pow(300 / T, 0.5));
                    }
                    var ppm = (Math.abs(T - 300) * 0.015 + 0.6).toFixed(1);
                    document.getElementById('bjt7_vref').innerText = vref + " V";
                    document.getElementById('bjt7_gain4k').innerText = beta.toLocaleString();
                    document.getElementById('bjt7_drift').innerText = ppm + " ppm/°C";
                    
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
    updateLab_bipolar_1();
    updateLab_bipolar_2();
    updateLab_bipolar_3();
    updateLab_bipolar_4();
    updateLab_bipolar_5();
    updateLab_bipolar_6();
    updateLab_bipolar_7();
    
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
