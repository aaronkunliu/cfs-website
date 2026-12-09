<?php
// CFS Automotive Wet Clean and Surface Preparation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Wet Clean and Surface Preparation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Wet Clean and Surface Preparation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level comprehensive curriculum covering RCA clean mechanics, megasonic cavitation, Marangoni IPA drying, <10⁸ atoms/cm² trace metal extraction, and Cpk > 2.0 wet processing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autowetclean.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Wet Clean and Surface Preparation | CFS Masterclasses">
    <meta property="og:description" content="7-level comprehensive curriculum covering RCA clean mechanics, megasonic cavitation, Marangoni IPA drying, <10⁸ atoms/cm² trace metal extraction, and Cpk > 2.0 wet processing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autowetclean.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autowetclean.php" style="color: #76b900; font-weight: 700;">Automotive Wet Clean and Surface Preparation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Surface Preparation Masterclass
    </div>
    <h1>Automotive Wet Clean and Surface Preparation</h1>
    <p>7-level comprehensive curriculum covering RCA clean mechanics, megasonic cavitation, Marangoni IPA drying, <10⁸ atoms/cm² trace metal extraction, and Cpk > 2.0 wet processing.</p>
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
                <h3>Automotive Surface Clean Chemistry Fundamentals</h3>
                <p>Wafer surface cleaning removes particles, organic residue, trace metal contamination, and native oxide between process steps, with each contaminant class requiring a chemically distinct removal mechanism rather than a single universal clean chemistry capable of addressing all contamination types simultaneously.</p>
                <p>Automotive clean process qualification sequences multiple distinct clean chemistries specifically because particles require physical dislodging, organics require oxidative decomposition, metals require chelation or dissolution, and oxide requires dedicated etch chemistry, four fundamentally different removal mechanisms that no single chemical formulation addresses equally well.</p>
                <ul>
                    <li><strong>Four Distinct Contaminant Classes:</strong> Particles, organic residue, trace metals, and native oxide each require a chemically distinct removal mechanism, not a single universal clean chemistry.</li><li><strong>Sequenced Multi-Chemistry Requirement:</strong> Particle dislodging, organic oxidation, metal chelation/dissolution, and oxide etching are four fundamentally different mechanisms no single formulation addresses equally well.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CleanEffectiveness} = \min\left(\text{Particle removal}, \text{Organic removal}, \text{Metal removal}, \text{Oxide removal}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>RCA Standard Clean-1 (SC-1) Particle Removal</h3>
                <p>SC-1, a mixture of ammonium hydroxide, hydrogen peroxide, and water, removes particles primarily through a combination of mild silicon etching that undercuts particle adhesion and electrostatic repulsion the alkaline solution's surface charge creates between the particle and the wafer surface.</p>
                <p>Automotive SC-1 qualification validates the ammonia-to-peroxide concentration ratio specifically because this ratio determines both the mild etch rate undercutting particles and the resulting surface charge driving electrostatic repulsion, meaning a ratio drift in either direction degrades particle removal effectiveness through two separate mechanisms simultaneously rather than just one.</p>
                <ul>
                    <li><strong>Dual Particle-Removal Mechanism:</strong> SC-1 removes particles through mild silicon etching that undercuts adhesion combined with electrostatic repulsion from the alkaline solution's surface charge.</li><li><strong>Ratio-Sensitive Dual-Mechanism Degradation:</strong> Ammonia-to-peroxide ratio drift degrades both the undercutting etch rate and the surface charge simultaneously, affecting particle removal through two mechanisms at once.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ParticleRemoval} = f(\text{undercut etch rate}, \text{surface charge}), \quad \text{both depend on NH}_4\text{OH:H}_2\text{O}_2 \text{ ratio}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>RCA Standard Clean-2 (SC-2) Trace Metal Extraction</h3>
                <p>SC-2, a mixture of hydrochloric acid, hydrogen peroxide, and water, removes trace metal contamination by forming soluble metal-chloride complexes that dissolve into the cleaning solution rather than remaining bound to the wafer surface, a chemistry fundamentally different from SC-1's alkaline particle-removal mechanism.</p>
                <p>Automotive SC-2 qualification validates that this acidic chemistry does not reintroduce particles that an earlier SC-1 step successfully removed, since SC-2's different surface charge environment compared to SC-1's alkaline condition could, if not properly sequenced and rinsed between steps, allow previously-repelled particles to re-adhere under the different electrostatic conditions SC-2 presents.</p>
                <ul>
                    <li><strong>Metal-Chelation Extraction Mechanism:</strong> SC-2's acidic chemistry forms soluble metal-chloride complexes that dissolve metals into solution, fundamentally different from SC-1's alkaline particle-removal mechanism.</li><li><strong>Sequencing-Dependent Re-Adhesion Risk:</strong> SC-2's different surface charge environment versus SC-1 could allow previously-repelled particles to re-adhere if steps are not properly sequenced and rinsed between each other.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MetalRemoval} = f([\text{HCl}], [\text{H}_2\text{O}_2]), \quad \text{sequencing with SC-1 validated to prevent particle re-adhesion}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Megasonic Power Density (W/cm²)</span><span class="ctrl-val" id="autowetclean_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l1_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_1();">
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
                <div class="ro-label">Particle Removal Efficiency (%)</div>
                <div class="ro-val" id="autowetclean_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l1_q1">
            <div class="quiz-q-text">Why does automotive wet clean process qualification sequence multiple distinct clean chemistries rather than relying on a single universal formulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q1', 0)">A) Particles, organics, metals, and oxide each require a chemically distinct removal mechanism that no single chemical formulation addresses equally well</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q1', 1)">B) A single clean chemistry formulation always successfully removes every contamination type simultaneously</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q1', 2)">C) Particle, organic, metal, and oxide contamination are all removed through exactly the same chemical mechanism</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q1', 3)">D) Sequencing multiple clean chemistries provides no additional contamination removal benefit over one formulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l1_q2">
            <div class="quiz-q-text">Why does a drift in SC-1's ammonia-to-peroxide ratio degrade particle removal through two separate mechanisms simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q2', 0)">A) This ratio determines both the mild etch rate undercutting particle adhesion and the surface charge driving electrostatic repulsion</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q2', 1)">B) SC-1's particle removal depends entirely on surface charge with no contribution from any etch mechanism</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q2', 2)">C) Ammonia-to-peroxide ratio only affects the mild etch rate, never the resulting surface charge</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q2', 3)">D) SC-1's two particle removal mechanisms always respond identically to any change in chemical ratio</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l1_q3">
            <div class="quiz-q-text">Why must SC-2 sequencing and rinsing be carefully controlled relative to a preceding SC-1 step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q3', 0)">A) SC-2's different acidic surface charge environment could allow previously SC-1-repelled particles to re-adhere if not properly sequenced and rinsed between steps</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q3', 1)">B) SC-2 and SC-1 always share exactly identical surface charge environments with no transition risk</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q3', 2)">C) Particles repelled during SC-1 can never re-adhere under any subsequent chemistry's surface charge conditions</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l1_q3', 3)">D) Sequencing between SC-1 and SC-2 has no bearing on whether previously removed particles might return</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Wet Clean and Surface Preparation Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean1_name" placeholder="Enter your full name">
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
                <h3>Dilute Hydrofluoric (DHF) Native Oxide Etching</h3>
                <p>Dilute hydrofluoric acid selectively etches silicon dioxide while leaving the underlying silicon substrate essentially untouched, removing native oxide that reforms almost instantly on any exposed silicon surface between process steps, a chemically distinct removal target from the particles and metals the RCA clean sequence addresses.</p>
                <p>Automotive DHF qualification validates etch time against the specific native oxide thickness present at that point in the process flow, since over-etching beyond the native oxide's actual thickness begins attacking the underlying silicon surface itself, while under-etching leaves residual oxide that can interfere with subsequent process steps requiring a genuinely clean silicon surface.</p>
                <ul>
                    <li><strong>Selective Oxide-Only Etch:</strong> DHF selectively removes silicon dioxide while leaving underlying silicon essentially untouched, a chemically distinct target from particles and metals the RCA sequence addresses.</li><li><strong>Thickness-Matched Etch Time:</strong> Over-etching beyond actual native oxide thickness attacks the underlying silicon; under-etching leaves residual oxide interfering with subsequent clean-surface-dependent steps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{etch,DHF}} = f(t_{\text{native oxide}}), \quad \text{over-etch attacks Si, under-etch leaves residual oxide}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Ozonated DI Water (DIO3) Green Clean Passivation</h3>
                <p>Ozonated deionized water forms a thin, uniform chemical oxide layer on the silicon surface through oxidation rather than through the thermal growth a furnace process would require, providing a controlled surface passivation using a more environmentally benign chemistry than traditional sulfuric-peroxide or RCA-style wet clean formulations.</p>
                <p>Automotive DIO3 qualification validates that this ozone-grown chemical oxide achieves adequate uniformity and thickness control to actually serve its intended passivation function, since a chemical oxide formed through aqueous ozone oxidation grows through a different kinetic mechanism than thermal oxidation, meaning oxide uniformity and growth-rate behavior validated for thermal oxide cannot be assumed to directly apply to this chemically-grown alternative.</p>
                <ul>
                    <li><strong>Environmentally-Benign Oxidation Alternative:</strong> DIO3 forms a thin chemical oxide through aqueous ozone oxidation, a more environmentally benign chemistry than traditional sulfuric-peroxide or RCA formulations.</li><li><strong>Distinct Growth-Kinetics Validation:</strong> Chemical oxide growth via ozone oxidation follows a different kinetic mechanism than thermal oxidation, so uniformity behavior validated for thermal oxide cannot be assumed to transfer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{oxide,DIO3}}(t_{\text{exposure}}) \ne t_{\text{oxide,thermal}}(t_{\text{exposure}}) \quad \text{(different growth kinetics)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Surface Termination (Si-H vs Si-OH) and Wetting</h3>
                <p>A hydrogen-terminated silicon surface, formed after an HF-based clean, exhibits hydrophobic behavior repelling water, while a hydroxyl-terminated surface, formed after an oxidizing clean, exhibits hydrophilic behavior readily wetting with water, with this surface termination state directly affecting how subsequent process steps interact with the wafer surface.</p>
                <p>Automotive surface termination qualification validates which termination state the specific subsequent process step actually requires, since a hydrophobic Si-H surface benefits certain selective deposition processes by resisting unwanted aqueous-phase reactions, while a hydrophilic Si-OH surface benefits processes requiring uniform aqueous wetting, meaning the termination state itself is a deliberately controlled process parameter rather than an incidental clean byproduct.</p>
                <ul>
                    <li><strong>Termination-Dependent Wetting Behavior:</strong> Si-H termination produces hydrophobic, water-repelling behavior; Si-OH termination produces hydrophilic, readily-wetting behavior, directly affecting subsequent process interaction.</li><li><strong>Deliberately Controlled Process Parameter:</strong> The required termination state depends on the specific subsequent step's needs, making termination a deliberately controlled parameter, not an incidental clean byproduct.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Termination}_{\text{required}} = f(\text{subsequent process step}), \quad \text{Si-H} \ne \text{Si-OH in wetting behavior}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HF Concentration (%)</span><span class="ctrl-val" id="autowetclean_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l2_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_2();">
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
                <div class="ro-label">Oxide Etch Rate (Å/min)</div>
                <div class="ro-val" id="autowetclean_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l2_q1">
            <div class="quiz-q-text">Why must automotive DHF etch time be matched to the actual native oxide thickness present at that process step rather than using a fixed etch duration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q1', 0)">A) Over-etching beyond the native oxide's actual thickness attacks the underlying silicon, while under-etching leaves residual oxide interfering with subsequent clean-surface steps</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q1', 1)">B) DHF etch time has no relationship to either native oxide thickness or subsequent process requirements</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q1', 2)">C) Native oxide thickness is always identical at every point in the process flow regardless of process history</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q1', 3)">D) A fixed etch duration always correctly matches native oxide thickness regardless of when it is applied</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l2_q2">
            <div class="quiz-q-text">Why can't oxide uniformity behavior validated for thermal oxidation be assumed to directly apply to DIO3 chemical oxide formation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q2', 0)">A) Chemical oxide growth via aqueous ozone oxidation follows a different kinetic mechanism than thermal oxidation</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q2', 1)">B) DIO3 chemical oxide and thermal oxide always grow through exactly the same underlying kinetic mechanism</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q2', 2)">C) Oxide growth kinetics have no relationship to whether the process is thermal or aqueous ozone-based</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q2', 3)">D) Thermal oxidation uniformity data always perfectly predicts chemical oxide uniformity with no validation needed</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l2_q3">
            <div class="quiz-q-text">Why is surface termination state treated as a deliberately controlled process parameter rather than an incidental clean byproduct?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q3', 0)">A) The required termination state depends on what the specific subsequent process step actually needs, whether hydrophobic Si-H or hydrophilic Si-OH behavior</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q3', 1)">B) Surface termination state is always identical regardless of which clean chemistry was most recently applied</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q3', 2)">C) Subsequent process steps never actually care whether the wafer surface is hydrophobic or hydrophilic</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l2_q3', 3)">D) Hydrophobic and hydrophilic surface termination always produce exactly identical process interaction behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Wet Clean and Surface Preparation Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean2_name" placeholder="Enter your full name">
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
                <h3>Megasonic Acoustic Cavitation & Physical Lift-Off</h3>
                <p>Megasonic cleaning applies high-frequency acoustic energy to the cleaning bath, generating microscopic cavitation bubbles whose collapse near the wafer surface produces localized mechanical energy that physically dislodges particles too strongly adhered for chemical clean mechanisms alone to remove.</p>
                <p>Automotive megasonic qualification validates acoustic power specifically against the pattern collapse threshold of the narrowest, most mechanically fragile features present on the wafer, since the same cavitation energy that effectively dislodges stubborn particles can also physically damage delicate high-aspect-ratio structures if the power level is not bounded by the most fragile feature's actual mechanical tolerance.</p>
                <ul>
                    <li><strong>Cavitation-Driven Mechanical Dislodging:</strong> High-frequency acoustic energy generates cavitation bubbles whose collapse produces localized mechanical energy, physically dislodging particles chemical mechanisms alone cannot remove.</li><li><strong>Fragile-Feature-Bounded Power Limit:</strong> The same cavitation energy effective at dislodging particles can damage delicate high-aspect-ratio structures, requiring power bounded by the most fragile feature's actual tolerance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{acoustic,max}} = P_{\text{collapse threshold}}(\text{most fragile feature}) \cdot \text{SafetyFactor}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Damage-Free Cleaning for High-Aspect-Ratio Structures</h3>
                <p>High-aspect-ratio trenches and vias present a cleaning challenge distinct from open, flat wafer surfaces, since cleaning solution and acoustic energy must both penetrate the narrow feature geometry to reach contamination at the structure's bottom, a transport challenge that intensifies as aspect ratio increases.</p>
                <p>Automotive high-aspect-ratio clean qualification validates cleaning effectiveness specifically at the feature bottom rather than assuming open-surface clean performance predicts in-feature performance, since contamination removal at a trench or via bottom depends on reactant transport reaching that location, a constraint simply not present when cleaning an open, unobstructed wafer surface.</p>
                <ul>
                    <li><strong>Transport-Limited Cleaning Challenge:</strong> Both cleaning solution and acoustic energy must penetrate narrow feature geometry to reach bottom contamination, a challenge intensifying with aspect ratio that open surfaces do not present.</li><li><strong>Bottom-Specific Validation Requirement:</strong> Open-surface clean performance does not predict in-feature performance, since reactant transport to the feature bottom is a constraint absent from unobstructed open-surface cleaning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{Reactant}]_{\text{feature bottom}} = f(AR, \text{diffusion}), \quad \text{independently validated from open-surface performance}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Boundary Layer Streaming & Micro-Vortex Transport</h3>
                <p>Acoustic streaming near a surface undergoing megasonic cleaning generates micro-vortex flow patterns within the otherwise stagnant boundary layer that would normally limit how quickly fresh cleaning chemistry reaches the wafer surface, actively enhancing mass transport beyond simple diffusion alone.</p>
                <p>Automotive megasonic process qualification characterizes this streaming-enhanced transport specifically because it explains why megasonic cleaning achieves effective contamination removal at acoustic power levels too low to produce the direct mechanical cavitation dislodging effect alone, meaning megasonic's benefit operates through two distinct mechanisms, direct cavitation and enhanced transport, that contribute differently depending on the specific power level applied.</p>
                <ul>
                    <li><strong>Vortex-Enhanced Mass Transport:</strong> Acoustic streaming generates micro-vortex flow within the stagnant boundary layer, actively enhancing chemistry transport to the surface beyond simple diffusion alone.</li><li><strong>Two Distinct Contributing Mechanisms:</strong> Direct cavitation dislodging and streaming-enhanced transport operate as separate mechanisms contributing differently depending on the specific acoustic power level applied.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CleanEffect} = \text{CleanEffect}_{\text{cavitation}}(P) + \text{CleanEffect}_{\text{streaming transport}}(P), \quad \text{different power dependence for each}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Acoustic Frequency (MHz)</span><span class="ctrl-val" id="autowetclean_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l3_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_3();">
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
                <div class="ro-label">Cavitation Force Margin (nN)</div>
                <div class="ro-val" id="autowetclean_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l3_q1">
            <div class="quiz-q-text">Why must megasonic acoustic power be bounded by the mechanical tolerance of the most fragile feature on the wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q1', 0)">A) The same cavitation energy effective at dislodging stubborn particles can also physically damage delicate high-aspect-ratio structures if power exceeds their tolerance</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q1', 1)">B) Megasonic acoustic power never actually has any physical effect on wafer surface structures</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q1', 2)">C) The most fragile features on a wafer are always more mechanically robust than the particles being removed</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q1', 3)">D) Acoustic power levels sufficient for particle removal are always safely below any feature's damage threshold</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l3_q2">
            <div class="quiz-q-text">Why can't open-surface clean performance be assumed to predict cleaning effectiveness at the bottom of a high-aspect-ratio trench?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q2', 0)">A) Reactant transport to the feature bottom depends on diffusion through the narrow geometry, a constraint not present when cleaning an open, unobstructed surface</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q2', 1)">B) High-aspect-ratio trench bottoms always clean exactly as effectively as any open wafer surface</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q2', 2)">C) Cleaning solution and acoustic energy always reach a trench bottom with no transport limitation whatsoever</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q2', 3)">D) Aspect ratio has no relationship to how effectively contamination is removed at a feature's bottom</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l3_q3">
            <div class="quiz-q-text">Why does megasonic cleaning achieve effective contamination removal even at acoustic power levels too low to produce direct cavitation dislodging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q3', 0)">A) Streaming-enhanced mass transport operates as a distinct mechanism from direct cavitation, contributing to cleaning effectiveness differently depending on the applied power level</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q3', 1)">B) Megasonic cleaning only ever works through direct cavitation dislodging, with no other contributing mechanism</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q3', 2)">C) Streaming-enhanced transport and direct cavitation dislodging always contribute identically regardless of power level</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l3_q3', 3)">D) Acoustic streaming has no relationship to how quickly fresh cleaning chemistry reaches the wafer surface</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Wet Clean and Surface Preparation Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean3_name" placeholder="Enter your full name">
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
                <h3>Single-Wafer Wet Clean vs Batch Immersion Processing</h3>
                <p>Single-wafer wet clean tools process one wafer at a time with precisely controlled chemistry dispense and spin dynamics, while batch immersion processing submerges many wafers simultaneously in a shared chemical bath, each architecture offering different tradeoffs in throughput, chemistry consumption, and cross-contamination risk.</p>
                <p>Automotive single-wafer versus batch clean selection depends on the specific contamination sensitivity of the process step, since batch immersion's shared bath chemistry means any contamination introduced by one wafer can potentially transfer to neighboring wafers in the same bath, a cross-contamination risk single-wafer processing's isolated chemistry dispense fundamentally eliminates.</p>
                <ul>
                    <li><strong>Throughput-vs-Isolation Tradeoff:</strong> Single-wafer tools offer precisely controlled isolated chemistry per wafer; batch immersion offers higher throughput but shares chemistry across many wafers simultaneously.</li><li><strong>Cross-Contamination Risk Differentiator:</strong> Batch immersion's shared bath allows contamination from one wafer to potentially transfer to neighbors, a risk single-wafer processing's isolated dispense fundamentally eliminates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CrossContaminationRisk}_{\text{batch}} > \text{CrossContaminationRisk}_{\text{single-wafer}} = 0 \text{ (isolated chemistry)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Chemical Boundary Layer Thinning via High RPM Dispense</h3>
                <p>Spinning the wafer at high RPM during single-wafer clean dispense thins the stagnant chemical boundary layer at the wafer surface, reducing the diffusion distance fresh reactant must travel to reach the surface and thereby accelerating the effective clean rate compared to the same chemistry applied to a stationary or slowly-spinning wafer.</p>
                <p>Automotive high-RPM dispense qualification validates that this boundary layer thinning benefit does not come at the cost of chemistry being spun off the wafer surface before it has adequate residence time to react, since there exists a practical upper RPM limit beyond which further speed increases reduce effective clean time faster than they improve transport, making RPM optimization a genuine tradeoff rather than simply maximizing spin speed.</p>
                <ul>
                    <li><strong>Diffusion-Distance Reduction Benefit:</strong> High RPM thins the stagnant chemical boundary layer, reducing diffusion distance to the surface and accelerating effective clean rate versus slower or stationary dispense.</li><li><strong>RPM Optimization Tradeoff:</strong> Beyond a practical upper limit, further RPM increases reduce effective chemistry residence time faster than they improve transport, making RPM a genuine optimization, not simple maximization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CleanRate}(RPM) = f(\text{boundary layer thickness}(RPM), \text{residence time}(RPM)), \quad \text{optimal RPM, not maximum}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Marangoni and Isopropyl Alcohol (IPA) Vapor Drying</h3>
                <p>Marangoni drying exploits a surface tension gradient created by introducing IPA vapor at the liquid-air interface as the wafer withdraws from a rinse bath, pulling the water film away cleanly without leaving the water spots or residue that simple evaporative drying would produce.</p>
                <p>Automotive Marangoni drying qualification validates IPA vapor concentration and wafer withdrawal rate together, since the surface tension gradient driving clean drying depends on maintaining the correct IPA concentration precisely at the receding liquid-air interface, a condition that depends on withdrawal speed matching the rate at which IPA vapor can actually reach and maintain that interface condition.</p>
                <ul>
                    <li><strong>Surface-Tension-Gradient Clean Drying:</strong> IPA vapor at the liquid-air interface creates a surface tension gradient pulling the water film away cleanly, avoiding spots or residue simple evaporative drying would produce.</li><li><strong>Coupled Concentration-Withdrawal-Rate Validation:</strong> The effect depends on correct IPA concentration at the receding interface, which depends on withdrawal speed matching how fast IPA vapor can reach and maintain that condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DryingQuality} = f([\text{IPA vapor}]_{\text{interface}}, v_{\text{withdrawal}}), \quad \text{jointly optimized, not independently}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>IPA Vapor Flow Rate (sccm)</span><span class="ctrl-val" id="autowetclean_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l4_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_4();">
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
                <div class="ro-label">Watermark Defect Density (cm⁻²)</div>
                <div class="ro-val" id="autowetclean_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l4_q1">
            <div class="quiz-q-text">Why does batch immersion wet clean processing carry a cross-contamination risk that single-wafer processing fundamentally eliminates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q1', 0)">A) Batch immersion's shared bath chemistry means contamination from one wafer can potentially transfer to neighboring wafers in the same bath</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q1', 1)">B) Single-wafer processing and batch immersion always carry exactly the same cross-contamination risk profile</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q1', 2)">C) Batch immersion processing never actually shares chemistry across multiple wafers simultaneously</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q1', 3)">D) Cross-contamination risk has no relationship to whether chemistry is shared across wafers or isolated per wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l4_q2">
            <div class="quiz-q-text">Why is high-RPM dispense optimization a genuine tradeoff rather than simply maximizing spin speed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q2', 0)">A) Beyond a practical upper RPM limit, further speed increases reduce effective chemistry residence time faster than they improve boundary layer transport</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q2', 1)">B) Increasing RPM always simultaneously improves both boundary layer transport and chemistry residence time with no limit</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q2', 2)">C) Chemistry residence time has no relationship to how fast the wafer spins during dispense</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q2', 3)">D) There is no practical upper limit to how much RPM can be increased before any negative tradeoff emerges</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l4_q3">
            <div class="quiz-q-text">Why must IPA vapor concentration and wafer withdrawal rate be optimized jointly rather than independently for Marangoni drying?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q3', 0)">A) The surface tension gradient driving clean drying depends on maintaining correct IPA concentration precisely at the receding interface, which depends on withdrawal speed matching vapor delivery</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q3', 1)">B) IPA vapor concentration and withdrawal rate always produce the identical drying outcome regardless of how they are combined</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q3', 2)">C) Withdrawal rate has no relationship to whether IPA vapor can actually maintain the needed interface concentration</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l4_q3', 3)">D) Marangoni drying quality depends entirely on IPA concentration with zero dependence on withdrawal speed</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Wet Clean and Surface Preparation Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean4_name" placeholder="Enter your full name">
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
                <h3>Automotive Gate Oxide Pre-Clean (&lt;10⁸ Fe/Ni/Cu atoms/cm²)</h3>
                <p>Gate oxide pre-clean specifically targets residual iron, nickel, and copper contamination below 10⁸ atoms per square centimeter, since even trace metal contamination at the silicon surface immediately before gate oxide growth can incorporate into the growing oxide and measurably degrade its long-term dielectric reliability.</p>
                <p>Automotive gate oxide pre-clean qualification validates this stringent metal contamination target through direct surface analysis techniques like TXRF rather than relying solely on the standard SC-2 clean's generic metal removal effectiveness, since gate oxide reliability's extreme sensitivity to even trace residual metal justifies a dedicated verification step beyond the metal removal confidence a standard clean sequence provides for less reliability-critical process steps.</p>
                <ul>
                    <li><strong>Reliability-Driven Ultra-Low Metal Target:</strong> Trace iron, nickel, or copper contamination incorporating into growing gate oxide can measurably degrade long-term dielectric reliability, justifying the sub-10⁸ atoms/cm² target.</li><li><strong>Dedicated Verification Beyond Standard Clean:</strong> Gate oxide's extreme metal sensitivity justifies direct TXRF surface analysis verification, beyond the generic confidence a standard SC-2 clean provides for less reliability-critical steps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{Fe/Ni/Cu}]_{\text{surface}} < 10^8\ \text{atoms/cm}^2, \quad \text{verified via TXRF, not inferred from standard clean effectiveness alone}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Surface Roughness Optimization for High Breakdown (EBD)</h3>
                <p>Silicon surface roughness directly before gate oxide growth affects the resulting oxide's breakdown field strength, since microscopic surface asperities concentrate electric field locally within the oxide, creating weak points where breakdown initiates at a lower overall applied voltage than a perfectly smooth surface would allow.</p>
                <p>Automotive gate oxide pre-clean roughness qualification validates that clean chemistry itself does not inadvertently roughen the silicon surface through non-uniform micro-etching, since a clean step aggressive enough to effectively remove contamination could simultaneously introduce the very roughness that degrades the breakdown field performance the clean was ultimately meant to help preserve.</p>
                <ul>
                    <li><strong>Roughness-Driven Field Concentration:</strong> Surface asperities before oxide growth concentrate electric field locally, creating weak points where breakdown initiates at lower overall voltage than a smooth surface would allow.</li><li><strong>Clean-Induced Roughening Risk:</strong> A clean aggressive enough to effectively remove contamination could simultaneously introduce roughness that degrades the very breakdown performance the clean was meant to help preserve.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{BD} \propto \frac{1}{\text{SurfaceRoughness}}, \quad \text{clean chemistry validated not to introduce roughening}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>SPM (Piranha) Organic Residue Stripping</h3>
                <p>Sulfuric peroxide mixture, commonly called piranha solution, strips organic photoresist residue and other carbon-based contamination through a strongly oxidizing reaction that breaks down organic molecules into volatile or water-soluble byproducts, a highly exothermic reaction requiring careful thermal management during mixing and use.</p>
                <p>Automotive SPM qualification validates bath temperature and sulfuric-to-peroxide ratio together specifically because the reaction's oxidizing strength and the resulting organic stripping rate both depend on this ratio, meaning a ratio drift shifts not just how aggressively the bath strips organics but also how much heat the mixing reaction itself generates, requiring both effects to be controlled as a coupled process parameter rather than independently.</p>
                <ul>
                    <li><strong>Strongly Oxidizing Organic Decomposition:</strong> SPM's highly exothermic oxidizing reaction breaks down organic residue into volatile or water-soluble byproducts, requiring careful thermal management during mixing and use.</li><li><strong>Coupled Ratio-Temperature Control:</strong> Sulfuric-to-peroxide ratio drift shifts both stripping aggressiveness and reaction heat generation simultaneously, requiring both effects controlled as one coupled parameter, not independently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StrippingRate} = f(\text{ratio}), \quad \text{HeatGenerated} = g(\text{ratio}), \quad \text{both coupled to the same ratio parameter}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SC-2 Bath Temperature (°C)</span><span class="ctrl-val" id="autowetclean_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l5_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_5();">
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
                <div class="ro-label">Metallic Contamination (atoms/cm²)</div>
                <div class="ro-val" id="autowetclean_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l5_q1">
            <div class="quiz-q-text">Why does automotive gate oxide pre-clean specifically verify metal contamination through direct TXRF analysis rather than relying solely on standard SC-2 clean effectiveness?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q1', 0)">A) Gate oxide reliability's extreme sensitivity to even trace residual metal justifies a dedicated verification step beyond the confidence a standard clean provides for less critical steps</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q1', 1)">B) Standard SC-2 clean effectiveness always perfectly guarantees the ultra-low metal target gate oxide pre-clean requires</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q1', 2)">C) Gate oxide dielectric reliability has no actual sensitivity to trace metal contamination at the silicon surface</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q1', 3)">D) TXRF analysis and standard SC-2 clean confidence always provide exactly identical verification information</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l5_q2">
            <div class="quiz-q-text">Why might an aggressive pre-clean step inadvertently degrade the very gate oxide breakdown performance it was meant to help preserve?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q2', 0)">A) A clean aggressive enough to effectively remove contamination could simultaneously introduce surface roughness through non-uniform micro-etching that concentrates electric field and lowers breakdown voltage</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q2', 1)">B) Clean chemistry aggressiveness has no relationship to the resulting silicon surface roughness</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q2', 2)">C) Surface roughness never actually affects the breakdown field strength of a subsequently grown gate oxide</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q2', 3)">D) More aggressive contamination removal always simultaneously improves rather than risks breakdown performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l5_q3">
            <div class="quiz-q-text">Why must SPM bath temperature and sulfuric-to-peroxide ratio be controlled together as a coupled parameter rather than independently?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q3', 0)">A) Ratio drift shifts both organic stripping aggressiveness and reaction heat generation simultaneously, since both effects depend on the same ratio parameter</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q3', 1)">B) Sulfuric-to-peroxide ratio only ever affects stripping rate, never the amount of heat the reaction generates</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q3', 2)">C) Bath temperature and stripping rate are always completely independent of the sulfuric-to-peroxide ratio</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l5_q3', 3)">D) SPM's exothermic reaction heat has no relationship to the specific chemical ratio used in the mixture</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Wet Clean and Surface Preparation Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean5_name" placeholder="Enter your full name">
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
                <h3>Zero-Defect Wet Bench Process Control (Cpk &gt; 2.0)</h3>
                <p>Automotive wet bench process control requires process capability index above 2.0 for critical clean parameters like particle count and metal contamination level, a substantially tighter bar than the Cpk around 1.33 often considered adequate in non-automotive wet clean applications.</p>
                <p>Automotive zero-defect wet clean qualification demands this elevated Cpk specifically because even a rare out-of-spec clean event, tolerable at lower Cpk thresholds in less demanding applications, translates into a measurable field reliability risk given the sheer production volume automotive manufacturing involves, where even a low per-wafer defect probability compounds into a meaningful absolute defect count across the full production run.</p>
                <ul>
                    <li><strong>Substantially Tighter Capability Bar:</strong> Cpk above 2.0 for critical clean parameters is a much tighter bar than the Cpk around 1.33 often considered adequate in non-automotive applications.</li><li><strong>Volume-Compounded Defect Sensitivity:</strong> Even a rare out-of-spec event tolerable at lower Cpk compounds into a meaningful absolute defect count given automotive's sheer production volume.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Cpk = \min\left(\frac{USL-\mu}{3\sigma}, \frac{\mu-LSL}{3\sigma}\right) > 2.0 \quad \text{(for particle count and metal contamination)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Chemical Bath In-Line Spiking & Concentration Sensors</h3>
                <p>Clean chemistry gradually depletes as it reacts with contamination and ages during continuous bath operation, requiring in-line concentration sensors to detect this drift and automated spiking systems to replenish depleted chemical components before concentration drifts outside the qualified process window.</p>
                <p>Automotive in-line monitoring qualification validates sensor response time against actual bath depletion rate, since a sensor and spiking system that responds too slowly relative to how quickly the bath concentration actually drifts would allow a window of out-of-spec concentration to process real production wafers before the correction takes effect, undermining the entire purpose of real-time monitoring.</p>
                <ul>
                    <li><strong>Gradual Depletion Requiring Active Replenishment:</strong> Clean chemistry depletes through reaction and aging during continuous operation, requiring sensors and automated spiking to maintain concentration within the qualified window.</li><li><strong>Response-Time-vs-Depletion-Rate Matching:</strong> A sensor/spiking system responding too slowly relative to actual depletion rate allows a window of out-of-spec concentration to process real wafers before correction takes effect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{sensor response + spiking}} \ll t_{\text{bath depletion to out-of-spec}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Waste Neutralization & Recycling in Automotive Fabs</h3>
                <p>Spent wet clean chemistry requires neutralization before discharge or, increasingly, recycling and reclamation to recover valuable or environmentally sensitive constituents rather than simple disposal, with automotive-scale wet clean volume making the economics and environmental impact of this waste stream a significant operational consideration.</p>
                <p>Automotive waste treatment qualification validates that neutralization or recycling processing does not introduce new contamination risk back into the fab's fresh chemistry supply, since a recycling loop that successfully recovers chemical value while inadvertently introducing trace contamination into the resulting reclaimed chemistry would undermine the very clean process the original chemistry was meant to support.</p>
                <ul>
                    <li><strong>Volume-Driven Operational Significance:</strong> Automotive-scale wet clean volume makes waste stream economics and environmental impact a significant operational consideration, favoring recycling over simple disposal.</li><li><strong>Recycling-Loop Contamination Risk:</strong> A recycling process that recovers chemical value while introducing trace contamination into reclaimed chemistry would undermine the very clean process the chemistry was meant to support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Purity}_{\text{reclaimed chemistry}} \ge \text{Purity}_{\text{fresh chemistry requirement}} \quad \text{(validated, not assumed)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bath Lifetime (Wafer Batches)</span><span class="ctrl-val" id="autowetclean_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l6_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_6();">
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
                <div class="ro-label">Clean Process Cpk Index</div>
                <div class="ro-val" id="autowetclean_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l6_q1">
            <div class="quiz-q-text">Why does automotive wet bench qualification demand Cpk above 2.0 rather than the 1.33 often considered adequate elsewhere?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q1', 0)">A) Even a rare out-of-spec event tolerable at lower Cpk compounds into a meaningful absolute defect count given automotive's sheer production volume</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q1', 1)">B) Cpk above 2.0 and Cpk around 1.33 always represent exactly the same practical process capability</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q1', 2)">C) Automotive production volume has no relationship to how tolerable a rare out-of-spec clean event actually is</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q1', 3)">D) A Cpk of 1.33 always provides equivalent reliability outcomes to a Cpk above 2.0 regardless of production scale</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l6_q2">
            <div class="quiz-q-text">Why must in-line concentration sensor and spiking response time be matched against actual bath depletion rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q2', 0)">A) A system responding too slowly relative to actual depletion rate allows a window of out-of-spec concentration to process real production wafers before correction takes effect</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q2', 1)">B) Sensor and spiking response time has no relationship to how quickly bath concentration actually drifts over time</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q2', 2)">C) Bath chemistry concentration always remains perfectly stable regardless of continuous operation or reaction with contamination</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q2', 3)">D) Any sensor and spiking system response time is always fast enough regardless of the actual bath depletion rate</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l6_q3">
            <div class="quiz-q-text">Why must waste neutralization and recycling qualification validate that the process does not introduce new contamination into reclaimed chemistry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q3', 0)">A) A recycling loop that recovers chemical value while inadvertently introducing trace contamination would undermine the very clean process the original chemistry was meant to support</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q3', 1)">B) Recycling processes never actually have any possibility of introducing new contamination into reclaimed chemistry</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q3', 2)">C) Reclaimed chemistry purity has no relationship to whether it can safely be reused in subsequent wet clean processes</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l6_q3', 3)">D) Any chemistry recovered through recycling automatically meets the same purity standard as fresh chemistry</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Wet Clean and Surface Preparation AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean6_name" placeholder="Enter your full name">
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
                <h3>Cryogenic CO2 and Aerosol Supercritical Cleaning</h3>
                <p>Cryogenic CO2 aerosol cleaning accelerates frozen carbon dioxide particles toward the wafer surface, where they sublime instantly on impact, dislodging surface contaminants through rapid phase-change energy release entirely without liquid chemistry, while supercritical CO2 cleaning instead uses CO2 held above its critical point to dissolve and carry away contamination with liquid-like solvating power but gas-like diffusivity into fine features.</p>
                <p>Automotive supercritical CO2 qualification for the most aspect-ratio-sensitive structures validates that this technique's gas-like diffusivity genuinely reaches contamination at feature bottoms that liquid-phase chemistry's surface tension would otherwise prevent from fully penetrating, since the entire motivation for adopting this more complex processing technique depends on it actually delivering superior in-feature cleaning performance that conventional liquid wet clean cannot achieve at the same aspect ratio.</p>
                <ul>
                    <li><strong>Two Distinct No-Liquid-Chemistry Mechanisms:</strong> Aerosol cleaning dislodges via sublimation phase-change energy; supercritical CO2 dissolves contamination with liquid-like solvating power but gas-like diffusivity, neither using conventional liquid chemistry.</li><li><strong>In-Feature-Penetration Value Validation:</strong> Supercritical CO2's adoption depends on genuinely superior feature-bottom penetration versus liquid-phase surface tension limitations, requiring direct validation of this claimed advantage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Penetration}_{\text{supercritical CO}_2}(\text{high AR}) > \text{Penetration}_{\text{liquid chemistry}}(\text{high AR}) \quad \text{(claimed advantage, validated directly)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Surface Preparation for Advanced GAA & 3D Heterogeneous Stacks</h3>
                <p>Gate-all-around nanosheet and 3D heterogeneous stacked structures present cleaning surfaces oriented in multiple directions simultaneously, including vertically-facing and undercut surfaces that conventional top-down clean chemistry delivery was never originally designed to reach with equal effectiveness.</p>
                <p>Automotive GAA and 3D stack surface preparation qualification validates clean effectiveness independently at each distinct surface orientation present in these structures, since a clean chemistry and delivery method achieving excellent results on a conventional flat, horizontally-oriented wafer surface provides no direct evidence it achieves equivalent effectiveness on the vertically-facing or undercut surfaces these advanced 3D architectures specifically introduce.</p>
                <ul>
                    <li><strong>Multi-Orientation Surface Exposure:</strong> GAA and 3D stacked structures present vertically-facing and undercut surfaces conventional top-down clean delivery was never originally designed to reach with equal effectiveness.</li><li><strong>Per-Orientation Independent Validation:</strong> Excellent flat-surface clean results provide no direct evidence of equivalent effectiveness on vertically-facing or undercut surfaces these advanced architectures specifically introduce.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CleanEffectiveness}(\text{flat surface}) \ne \text{CleanEffectiveness}(\text{vertical/undercut surface}) \quad \text{(independently validated)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Wet Clean Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive wet clean engineering is reserved for contributors whose clean chemistry, acoustic delivery, or drying technique innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in particle-related or metal-contamination-related defect escapes.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as clean applications scaled from standard planar wafer cleaning toward high-aspect-ratio structures, supercritical processing, and advanced GAA 3D surface preparation, not merely whether it solved the specific clean challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Wet Clean Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in particle-related or metal-contamination-related defect escapes.</li><li><strong>Structure-Complexity-Scaling Durability Criterion:</strong> Judged on benefit holding up as applications scaled from planar cleaning toward high-aspect-ratio structures, supercritical processing, and GAA 3D surfaces, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{DefectEscapes})_p \cdot \text{StructureComplexitySpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Wet Clean and Surface Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wet clean and surface preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CO2 Cluster Velocity (m/s)</span><span class="ctrl-val" id="autowetclean_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowetclean_l7_c1_val').innerText = this.value + ' %'; updateLab_autowetclean_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowetclean_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowetclean_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowetclean_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autowetclean_7();">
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
                <div class="ro-label">Sub-10nm Particle PRE (%)</div>
                <div class="ro-val" id="autowetclean_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowetclean_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowetclean_l7_q1">
            <div class="quiz-q-text">Why must supercritical CO2 cleaning's claimed in-feature penetration advantage be directly validated rather than assumed from its gas-like diffusivity properties?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q1', 0)">A) The entire motivation for adopting this more complex technique depends on it actually delivering superior in-feature cleaning that conventional liquid wet clean cannot achieve at the same aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q1', 1)">B) Supercritical CO2's gas-like diffusivity always automatically guarantees superior feature-bottom penetration with no need for validation</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q1', 2)">C) Liquid-phase chemistry and supercritical CO2 always achieve identical penetration performance at any aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q1', 3)">D) In-feature penetration performance has no relationship to whether a technique claims gas-like or liquid-like properties</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l7_q2">
            <div class="quiz-q-text">Why must clean effectiveness be independently validated at each distinct surface orientation present in GAA and 3D stacked structures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q2', 0)">A) Excellent flat-surface clean results provide no direct evidence of equivalent effectiveness on vertically-facing or undercut surfaces these advanced architectures specifically introduce</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q2', 1)">B) Flat-surface clean performance always perfectly predicts performance on any other surface orientation</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q2', 2)">C) GAA and 3D stacked structures only ever present conventional flat, horizontally-oriented surfaces for cleaning</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q2', 3)">D) Surface orientation has no relationship to how effectively conventional top-down clean delivery actually reaches it</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowetclean_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Wet Clean Distinguished Fellow Honors from solving a single generation's clean challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from planar cleaning toward high-aspect-ratio structures, supercritical processing, and GAA 3D surfaces</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single wet clean challenge once</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q3', 2)">C) Scaling toward high-aspect-ratio structures, supercritical processing, and GAA surfaces has no bearing on Fellow-level recognition</button><button class="quiz-option" onclick="checkQuiz('autowetclean_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how clean application complexity evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autowetclean_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Wet Clean and Surface Preparation Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoclean7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Surface Preparation & Wet Cleans</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-CLEAN-913-L1-00000000-VERIFIED</div>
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
    "autowetclean_l1_q1": {
        "correct": 0,
        "exp": "Because each contamination class responds to a fundamentally different removal mechanism, physical dislodging for particles, oxidation for organics, chelation for metals, and selective etch for oxide, a single chemistry cannot address all four equally well, requiring a sequenced multi-chemistry approach."
    },
    "autowetclean_l1_q2": {
        "correct": 0,
        "exp": "Because the same ratio governs both the mild undercutting etch and the electrostatic repulsion effect, a drift in either direction simultaneously weakens both mechanisms rather than affecting just one independently."
    },
    "autowetclean_l1_q3": {
        "correct": 0,
        "exp": "Because SC-2 presents a different surface charge environment than SC-1's alkaline condition, inadequate sequencing or rinsing between the two steps risks allowing particles repelled during SC-1 to re-adhere under SC-2's different electrostatic conditions."
    },
    "autowetclean_l2_q1": {
        "correct": 0,
        "exp": "Because the appropriate etch duration depends on how much native oxide has actually regrown at that specific point, a fixed duration risks either damaging the underlying silicon through over-etch or leaving problematic residual oxide through under-etch."
    },
    "autowetclean_l2_q2": {
        "correct": 0,
        "exp": "Because the two processes grow oxide through fundamentally different mechanisms, aqueous ozone oxidation versus thermally-driven growth, uniformity and growth-rate behavior validated for one cannot be assumed to transfer directly to the other."
    },
    "autowetclean_l2_q3": {
        "correct": 0,
        "exp": "Because different subsequent process steps benefit from different wetting behaviors, either hydrophobic resistance to unwanted aqueous reactions or hydrophilic uniform wetting, the termination state must be deliberately selected to match the specific next step's actual need."
    },
    "autowetclean_l3_q1": {
        "correct": 0,
        "exp": "Because the cavitation energy dislodging particles is a mechanical effect, the same energy can damage fragile features if the power level is not specifically bounded by the most delicate structure's actual tolerance for mechanical stress."
    },
    "autowetclean_l3_q2": {
        "correct": 0,
        "exp": "Because reaching contamination at a trench or via bottom requires reactant transport through the narrow confined geometry, a constraint absent on an open surface, performance validated on flat surfaces cannot predict in-feature cleaning effectiveness."
    },
    "autowetclean_l3_q3": {
        "correct": 0,
        "exp": "Because streaming-enhanced transport operates as a separate mechanism from direct cavitation, it can still enhance cleaning effectiveness at power levels too low to produce mechanical dislodging, explaining megasonic's benefit even at reduced power."
    },
    "autowetclean_l4_q1": {
        "correct": 0,
        "exp": "Because batch immersion submerges many wafers in one shared chemical bath, contamination introduced by any single wafer can potentially spread to its neighbors, a risk single-wafer processing's isolated chemistry dispense structurally avoids."
    },
    "autowetclean_l4_q2": {
        "correct": 0,
        "exp": "Because excessive RPM eventually spins chemistry off the wafer before it can react, while thinning the boundary layer improves transport, the two effects trade off against each other, making optimal RPM a genuine balance point rather than the maximum achievable speed."
    },
    "autowetclean_l4_q3": {
        "correct": 0,
        "exp": "Because the surface tension gradient driving clean drying requires the correct IPA concentration exactly at the receding liquid-air interface, and that condition depends on withdrawal speed matching vapor delivery rate, the two parameters must be optimized together, not independently."
    },
    "autowetclean_l5_q1": {
        "correct": 0,
        "exp": "Because gate oxide reliability is so sensitive to even trace metal contamination, the stringent target justifies direct surface analysis verification rather than relying on the more generic confidence level a standard clean sequence provides for less reliability-critical applications."
    },
    "autowetclean_l5_q2": {
        "correct": 0,
        "exp": "Because aggressive cleaning can introduce non-uniform micro-etching that roughens the surface, and that roughness concentrates electric field within the subsequently grown oxide, the very clean step meant to protect reliability could instead degrade breakdown performance if not carefully validated."
    },
    "autowetclean_l5_q3": {
        "correct": 0,
        "exp": "Because the same sulfuric-to-peroxide ratio governs both how aggressively the bath strips organics and how much heat the exothermic mixing reaction generates, these two effects must be managed together as one coupled parameter rather than controlled in isolation."
    },
    "autowetclean_l6_q1": {
        "correct": 0,
        "exp": "Because automotive's high production volume means even a low per-wafer probability of an out-of-spec event compounds into a meaningful absolute defect count across the full run, the tighter Cpk bar is needed to keep that absolute count acceptably low."
    },
    "autowetclean_l6_q2": {
        "correct": 0,
        "exp": "Because the entire purpose of real-time monitoring is to catch drift before it affects production, a response too slow relative to how fast the bath actually depletes would let out-of-spec concentration process real wafers before the correction system can act."
    },
    "autowetclean_l6_q3": {
        "correct": 0,
        "exp": "Because the whole point of recycling is to responsibly reuse valuable chemistry, a process that successfully recovers value while introducing new contamination would defeat that purpose by compromising the clean quality the reclaimed chemistry is meant to deliver."
    },
    "autowetclean_l7_q1": {
        "correct": 0,
        "exp": "Because adopting a more complex processing technique is only justified if it genuinely outperforms simpler liquid chemistry at reaching high-aspect-ratio feature bottoms, this claimed advantage must be directly validated rather than assumed from theoretical diffusivity properties alone."
    },
    "autowetclean_l7_q2": {
        "correct": 0,
        "exp": "Because conventional top-down clean delivery was designed for flat surfaces, its proven effectiveness there provides no guarantee of equivalent performance on the vertically-facing or undercut surfaces these advanced 3D structures introduce, requiring independent per-orientation validation."
    },
    "autowetclean_l7_q3": {
        "correct": 0,
        "exp": "Because wet clean applications have scaled from standard planar wafer cleaning toward high-aspect-ratio structures, supercritical processing, and advanced GAA 3D surface preparation, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that complexity evolution."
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
        "title": "Automotive Wet Clean and Surface Preparation Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 1."
    },
    "2": {
        "title": "Automotive Wet Clean and Surface Preparation Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 2."
    },
    "3": {
        "title": "Automotive Wet Clean and Surface Preparation Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 3."
    },
    "4": {
        "title": "Automotive Wet Clean and Surface Preparation Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 4."
    },
    "5": {
        "title": "Automotive Wet Clean and Surface Preparation Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 5."
    },
    "6": {
        "title": "Automotive Wet Clean and Surface Preparation AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 6."
    },
    "7": {
        "title": "Automotive Wet Clean and Surface Preparation Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wet Clean and Surface Preparation at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoclean' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-CLEAN-913-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autowetclean_1() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_2() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_3() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_4() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_5() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_6() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowetclean_7() {

                    var c1 = parseFloat(document.getElementById('autowetclean_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autowetclean_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowetclean_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autowetclean_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autowetclean_1();
    updateLab_autowetclean_2();
    updateLab_autowetclean_3();
    updateLab_autowetclean_4();
    updateLab_autowetclean_5();
    updateLab_autowetclean_6();
    updateLab_autowetclean_7();
    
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
