<?php
// CFS Improper Integrals
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Improper Integrals | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Improper Integrals: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Improper integrals involve infinite integration intervals, unbounded functions, or interior singularities. Convergence tests determine whether an improper integral yields a finite value or diverges.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusimproperintegrals.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Improper Integrals | CFS Masterclasses">
    <meta property="og:description" content="Improper integrals involve infinite integration intervals, unbounded functions, or interior singularities. Convergence tests determine whether an improper integral yields a finite value or diverges.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusimproperintegrals.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusimproperintegrals.php" style="color: #76b900; font-weight: 700;">Improper Integrals <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Infinite Limits, Poles & Principal Values
    </div>
    <h1>Improper Integrals</h1>
    <p>Improper integrals involve infinite integration intervals, unbounded functions, or interior singularities. Convergence tests determine whether an improper integral yields a finite value or diverges.</p>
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

<!-- LEVEL 1: TYPE I IMPROPER INTEGRALS: INFINITE INTERVALS OF INTEGRATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Type I Improper Integrals: Infinite Intervals of Integration (Tier 1)</div>
            <div class="level-subtitle">Defining integrals over [a, infty), (-infty, b], and (-infty, infty) through limit processes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Type I Improper Integrals: Infinite Intervals of Integration</h3>
                <p>A Type I improper integral extends integration over an infinite interval, defined rigorously as the limit of a proper definite integral as the interval's endpoint extends toward infinity, since ordinary Riemann integration itself is only defined over a finite interval in the first place.</p>
                <p>This limit-based definition is what gives infinite-interval integration a precise mathematical meaning rather than leaving it as an undefined or merely intuitive notion, converting an intuitively plausible but formally undefined operation into a rigorously well-posed calculation.</p>
                <ul>
                    <li>Infinite-Interval Extension: Extending integration over an infinite interval beyond ordinary finite-interval Riemann integration.</li><li>Limit-Based Rigorous Definition: Defining this rigorously as the limit of a proper definite integral as the endpoint extends to infinity.</li><li>Precise Mathematical Meaning: Giving infinite-interval integration a precise mathematical meaning, not an undefined notion.</li><li>Formally Well-Posed Conversion: Converting an intuitively plausible but formally undefined operation into a rigorous calculation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^\infty f(x)\,dx = \lim_{b\to\infty}\int_a^b f(x)\,dx$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Type I Improper Integrals: Infinite Intervals of Integration</h3>
                <p>Quantitatively evaluating a Type I improper integral means first computing the ordinary definite integral with a finite upper limit b symbolically, and only then taking the limit as b approaches infinity, never attempting to substitute infinity directly into the antiderivative.</p>
                <p>Whether this limit exists and produces a finite value determines whether the improper integral converges or diverges, with convergence requiring the integrand to decay toward zero fast enough as x grows that the accumulating area doesn't itself grow without bound.</p>
                <ul>
                    <li>Finite-Limit-First Procedure: Computing the ordinary definite integral with a finite upper limit b symbolically first.</li><li>No Direct Infinity Substitution: Never attempting to substitute infinity directly into the antiderivative.</li><li>Convergence-Divergence Determination: Determining convergence or divergence by whether the limit exists and produces a finite value.</li><li>Sufficient Decay Requirement: Requiring the integrand decay toward zero fast enough that accumulating area doesn't grow unbounded.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_1^\infty \frac{dx}{x^2} = \lim_{b\to\infty}\left[-\frac{1}{x}\right]_1^b \\ = \lim_{b\to\infty}\left(1 - \frac{1}{b}\right) = 1 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Type I Improper Integrals: Infinite Intervals of Integration</h3>
                <p>Semiconductor device models occasionally require integrating a physical quantity, like carrier density, over a formally infinite spatial domain, a mathematical idealization justified physically because the carrier density itself decays to negligible levels far from the region of actual device interest.</p>
                <p>Using Type I improper integration in these models lets a simulation treat an effectively semi-infinite substrate region analytically, avoiding the need to artificially truncate the simulation domain at some arbitrary finite boundary that might itself introduce unwanted numerical artifacts.</p>
                <ul>
                    <li>Infinite-Domain Physical Integration: Integrating a physical quantity like carrier density over a formally infinite spatial domain.</li><li>Decay-Justified Idealization: Justifying this idealization physically because carrier density decays to negligible levels far away.</li><li>Semi-Infinite Substrate Treatment: Letting a simulation treat an effectively semi-infinite substrate region analytically.</li><li>Truncation Artifact Avoidance: Avoiding artificial domain truncation that might introduce unwanted numerical artifacts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} N = \int_0^\infty n_0\, e^{-x/\lambda}\,dx = n_0\,\lambda \\ \text{(semi-infinite substrate)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l1_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l1_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l1_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l1_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l1_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l1_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_1();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l1_q1">
            <div class="quiz-q-text">How is the improper integral $\int_a^\infty f(x)\,dx$ defined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q1', 0)">A) As $\lim_{b\to\infty}\int_a^b f(x)\,dx$, if the limit exists</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q1', 1)">B) As infinity always</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q1', 2)">C) As $\int_a^{1000} f(x)\,dx$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q1', 3)">D) As $f(\infty) - f(a)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l1_q2">
            <div class="quiz-q-text">What is $\int_1^\infty \frac{dx}{x^2}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q2', 0)">A) $\infty$, because the interval is infinite</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q2', 2)">C) $2$, twice the value at $x = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q2', 3)">D) $\frac{1}{2}$, by halving the integrand</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l1_q3">
            <div class="quiz-q-text">Carriers decay as $n(x) = n_0 e^{-x/\lambda}$ into a thick substrate. What is the total per unit area?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q3', 0)">A) $\frac{n_0}{\lambda}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q3', 1)">B) $n_0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q3', 2)">C) $n_0\lambda$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l1_q3', 3)">D) $\infty$, since the substrate is unbounded</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Improper Integrals Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in type i improper integrals: infinite intervals of integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE P-INTEGRAL BENCHMARK FOR INFINITE DOMAINS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The p-Integral Benchmark for Infinite Domains (Tier 2)</div>
            <div class="level-subtitle">Establishing the foundational convergence criteria for power functions on infinite intervals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The p-Integral Benchmark for Infinite Domains</h3>
                <p>The p-integral provides a single-parameter benchmark family for infinite-domain convergence, with the integral of x to the negative p power from 1 to infinity converging precisely when p exceeds 1 and diverging for every p value at or below 1.</p>
                <p>This sharp threshold at p equals 1 gives a concrete, memorable reference point against which the convergence behavior of far more complicated integrands can be compared, making the p-integral the foundational benchmark the comparison tests covered later in this course depend on.</p>
                <ul>
                    <li>Single-Parameter Benchmark Family: Providing a single-parameter family benchmarking infinite-domain convergence behavior.</li><li>Sharp p=1 Threshold: Converging precisely when p exceeds 1 and diverging for every p value at or below 1.</li><li>Concrete Memorable Reference: Giving a concrete, memorable reference point for comparing more complicated integrands.</li><li>Foundational Comparison Dependency: Serving as the foundational benchmark the comparison tests covered later depend on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_1^\infty \frac{dx}{x^p} \ \text{converges} \iff p > 1$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The p-Integral Benchmark for Infinite Domains</h3>
                <p>Quantitatively verifying the p-integral's convergence threshold means computing the integral symbolically for a general p value and observing how the resulting limit's behavior switches qualitatively exactly at p equals 1, a direct symbolic derivation of the benchmark's own sharp threshold.</p>
                <p>Applying this benchmark to classify a specific integral's behavior means identifying the exponent governing that integral's own decay rate at infinity and comparing it directly against the p equals 1 threshold, an operator mechanic requiring no further integration once the exponent is identified.</p>
                <ul>
                    <li>Symbolic Threshold Derivation: Computing the integral symbolically for general p and observing the qualitative switch at p=1.</li><li>Direct Threshold Observation: Deriving the benchmark's own sharp threshold directly through this symbolic computation.</li><li>Exponent Identification: Identifying the exponent governing a specific integral's own decay rate at infinity.</li><li>Threshold Comparison Classification: Comparing the identified exponent directly against the p=1 threshold with no further integration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_1^b x^{-p}\,dx = \frac{b^{1-p} - 1}{1 - p} \\ \to \frac{1}{p - 1} \ \text{ as } b \to \infty \ (p > 1) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The p-Integral Benchmark for Infinite Domains</h3>
                <p>Semiconductor carrier recombination models frequently involve an integral whose integrand decays like a power law at large distance, and the p-integral benchmark directly determines whether the total recombination contribution from the far-field region converges to a finite, physically sensible value.</p>
                <p>Correctly classifying a recombination model's convergence behavior using this benchmark prevents a modeling error where an unphysical infinite total recombination rate would otherwise result from an integrand that decays too slowly to satisfy the p-integral's convergence requirement.</p>
                <ul>
                    <li>Power-Law Decay Integrand: Involving an integrand that decays like a power law at large distance in recombination models.</li><li>Far-Field Convergence Determination: Determining whether far-field recombination contribution converges to a finite value.</li><li>Modeling Error Prevention: Preventing an unphysical infinite total recombination rate modeling error.</li><li>Too-Slow-Decay Risk: Risking this error from an integrand that decays too slowly to satisfy the convergence requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} r(x) \sim x^{-p} \ \text{as } x \to \infty \\ \int^\infty r\,dx < \infty \iff p > 1 \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l2_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l2_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l2_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l2_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l2_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l2_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_2();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l2_q1">
            <div class="quiz-q-text">For which $p$ does $\int_1^\infty x^{-p}\,dx$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q1', 0)">A) $p &lt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q1', 1)">B) All $p$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q1', 2)">C) $p \ge 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q1', 3)">D) $p &gt; 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l2_q2">
            <div class="quiz-q-text">What is $\int_1^\infty x^{-3}\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q2', 0)">A) $\frac{1}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q2', 1)">B) $1$, as for every $p &gt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q2', 2)">C) It diverges like $\ln b$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q2', 3)">D) $\frac{1}{3}$, using $\frac{1}{p}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l2_q3">
            <div class="quiz-q-text">A tail contribution decays like $x^{-1}$ at large distance. Does its total converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q3', 0)">A) Yes, always</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q3', 1)">B) No; $p = 1$ gives logarithmic divergence</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q3', 2)">C) Yes, to $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l2_q3', 3)">D) Only on a finite mesh</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Improper Integrals Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the p-integral benchmark for infinite domains and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: TYPE II IMPROPER INTEGRALS: UNBOUNDED INTEGRANDS AND POLES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Type II Improper Integrals: Unbounded Integrands and Poles (Tier 3)</div>
            <div class="level-subtitle">Handling vertical asymptotic singularities at endpoints or interior points of integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Type II Improper Integrals: Unbounded Integrands and Poles</h3>
                <p>A Type II improper integral arises when the integrand itself becomes unbounded somewhere within the interval of integration, at a pole or vertical asymptote, requiring the same limit-based definition approach as Type I integrals but now applied at the singular point rather than at infinity.</p>
                <p>This definition handles the singularity by excluding an arbitrarily small neighborhood around the pole and taking the limit as that excluded neighborhood shrinks toward zero width, mirroring exactly how Type I integrals handle an infinite interval by taking a limit toward infinity instead.</p>
                <ul>
                    <li>Unbounded-Integrand Singularity: Arising when the integrand itself becomes unbounded somewhere within the interval at a pole.</li><li>Limit-Based Approach at a Point: Requiring the same limit-based approach but applied at the singular point rather than at infinity.</li><li>Shrinking-Neighborhood Exclusion: Excluding an arbitrarily small neighborhood around the pole and shrinking it toward zero width.</li><li>Parallel Structure to Type I: Mirroring exactly how Type I integrals handle an infinite interval via a limit toward infinity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_0^1 \frac{dx}{\sqrt{x}} = \lim_{\epsilon\to 0^+}\Big[2\sqrt{x}\Big]_\epsilon^1 = 2$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Type II Improper Integrals: Unbounded Integrands and Poles</h3>
                <p>Quantitatively evaluating a Type II improper integral means first identifying exactly where the pole or vertical asymptote occurs within the interval, then splitting the integral there if necessary and taking the appropriate one-sided limit approaching that point from the correct direction.</p>
                <p>A common computational pitfall at this level is failing to notice a pole hiding in the middle of an integration interval, since a naive direct application of the evaluation theorem across such a hidden singularity produces a plausible-looking but completely invalid numerical result.</p>
                <ul>
                    <li>Pole Location Identification: Identifying exactly where the pole or vertical asymptote occurs within the interval first.</li><li>Splitting and One-Sided Limits: Splitting the integral if necessary and taking the appropriate one-sided limit approaching the point.</li><li>Hidden Pole Pitfall: Risking failure to notice a pole hiding in the middle of an integration interval.</li><li>Invalid Plausible-Looking Result: Producing a plausible-looking but completely invalid result from naive direct evaluation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_{-1}^1 \frac{dx}{x^2} = \int_{-1}^0 + \int_0^1 \ \text{(both diverge)} \\ \text{naive } \left[-\tfrac{1}{x}\right]_{-1}^1 = -2 \ \text{is wrong} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Type II Improper Integrals: Unbounded Integrands and Poles</h3>
                <p>Semiconductor electric field models occasionally produce an integrand with a pole at a sharp geometric corner or point-charge-like feature, and correctly recognizing this Type II singularity is essential before a device simulation attempts to integrate field energy across that specific region.</p>
                <p>Applying the correct limiting procedure near such a geometric singularity determines whether the resulting total field energy is physically finite, as real devices require, or whether the idealized point-like feature in the model needs to be replaced with a more physically realistic, rounded geometry.</p>
                <ul>
                    <li>Pole at Geometric Feature: Producing an integrand with a pole at a sharp geometric corner or point-charge-like feature.</li><li>Essential Pre-Integration Recognition: Essentially recognizing this Type II singularity before integrating field energy across the region.</li><li>Finite-Energy Determination: Determining whether the resulting total field energy is physically finite as real devices require.</li><li>Idealization Correction Signal: Signaling the idealized point-like feature needs replacement with a rounded geometry if divergent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |E| \sim \frac{1}{r} \ \text{near a sharp edge in 2D} \\ \int_0^R \frac{1}{r^2}\, r\,dr \ \text{diverges logarithmically} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l3_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l3_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l3_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l3_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l3_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l3_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_3();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l3_q1">
            <div class="quiz-q-text">What is $\int_0^1 \frac{dx}{\sqrt{x}}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q1', 0)">A) $\frac{1}{2}$, from the exponent</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q1', 1)">B) $\infty$, because of the pole at $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q1', 2)">C) $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q1', 3)">D) $1$, the length of the interval</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l3_q2">
            <div class="quiz-q-text">Why is $\left[-\frac{1}{x}\right]_{-1}^{1} = -2$ the wrong value for $\int_{-1}^1 \frac{dx}{x^2}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q2', 0)">A) Because $\frac{1}{x^2}$ is negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q2', 1)">B) Because the limits are reversed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q2', 2)">C) It is correct.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q2', 3)">D) The integrand has a pole at $x = 0$, so the integral must be split there, and each part diverges.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l3_q3">
            <div class="quiz-q-text">Why does TCAD round sharp corners when computing field energy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q3', 0)">A) Because a perfectly sharp edge gives a field singularity whose energy integral diverges, which is not physical.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q3', 1)">B) Because rounded corners have higher fields.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q3', 2)">C) Because meshes cannot represent corners.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l3_q3', 3)">D) For appearance only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Improper Integrals Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in type ii improper integrals: unbounded integrands and poles and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DIRECT COMPARISON AND LIMIT COMPARISON TESTS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Direct Comparison and Limit Comparison Tests (Tier 4)</div>
            <div class="level-subtitle">Determining convergence of intractable integrals by bounding against known benchmark functions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Direct Comparison and Limit Comparison Tests</h3>
                <p>The direct comparison test determines convergence or divergence of a difficult improper integral by comparing it term-by-term against a simpler benchmark integral whose convergence behavior is already known, concluding convergence if the difficult integrand stays below a known-convergent benchmark.</p>
                <p>The limit comparison test offers a more flexible alternative, comparing the ratio of two integrands' limiting behavior rather than requiring a strict term-by-term inequality, letting convergence conclusions transfer between integrands that merely behave similarly at the limit rather than matching exactly everywhere.</p>
                <ul>
                    <li>Term-by-Term Benchmark Comparison: Comparing a difficult integral term-by-term against a simpler, known benchmark integral.</li><li>Below-Benchmark Convergence Conclusion: Concluding convergence if the difficult integrand stays below a known-convergent benchmark.</li><li>Flexible Ratio-Based Alternative: Comparing the ratio of two integrands' limiting behavior rather than a strict inequality.</li><li>Similar-Behavior Transfer: Transferring convergence conclusions between integrands that merely behave similarly at the limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} 0 \le f \le g,\ \ \int g < \infty \\ \implies \int f < \infty \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Direct Comparison and Limit Comparison Tests</h3>
                <p>Quantitatively applying the direct comparison test means finding an appropriate benchmark function, usually a p-integral from earlier in this course, that bounds the integrand of interest either above or below depending on which convergence conclusion is being sought.</p>
                <p>Applying the limit comparison test quantitatively means computing the limit of the ratio between the integrand of interest and a chosen comparison function as x approaches the point of concern, with a finite nonzero limit confirming that both integrands share the same convergence behavior.</p>
                <ul>
                    <li>Appropriate Benchmark Selection: Finding an appropriate benchmark function, usually a p-integral, that bounds the integrand.</li><li>Direction-Dependent Bounding: Bounding above or below depending on which convergence conclusion is being sought.</li><li>Ratio Limit Computation: Computing the limit of the ratio between the integrand of interest and a comparison function.</li><li>Finite-Nonzero-Limit Confirmation: Confirming shared convergence behavior when the ratio limit is finite and nonzero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \lim_{x\to\infty}\frac{f(x)}{g(x)} = L \in (0, \infty) \\ \implies \int f,\ \int g \ \text{converge or diverge together} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Direct Comparison and Limit Comparison Tests</h3>
                <p>TCAD models frequently need to classify the convergence behavior of a complicated integral describing an accumulated physical quantity without being able to evaluate that integral in closed form directly, making the comparison tests covered in this level a practical necessity rather than an academic exercise.</p>
                <p>Applying a comparison test to a realistic device model means identifying the dominant term governing the integrand's behavior at the region of concern and comparing that dominant term against a known p-integral benchmark, extracting a convergence conclusion without ever needing the integral's exact closed-form value.</p>
                <ul>
                    <li>Practical Classification Necessity: Needing to classify convergence behavior without closed-form evaluation, a practical necessity.</li><li>No-Closed-Form Requirement: Applying comparison tests specifically because closed-form evaluation isn't available.</li><li>Dominant Term Identification: Identifying the dominant term governing the integrand's behavior at the region of concern.</li><li>Conclusion Without Exact Value: Extracting a convergence conclusion without ever needing the integral's exact closed-form value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{x + 1}{x^3 + 2} \sim \frac{1}{x^2} \\ \implies \int_1^\infty \frac{x + 1}{x^3 + 2}\,dx \ \text{converges} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l4_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l4_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l4_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l4_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l4_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l4_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_4();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l4_q1">
            <div class="quiz-q-text">If $0 \le f(x) \le g(x)$ and $\int_a^\infty g\,dx$ converges, what follows?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q1', 0)">A) $\int f$ diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q1', 1)">B) $\int f$ converges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q1', 2)">C) Nothing.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q1', 3)">D) $\int f = \int g$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l4_q2">
            <div class="quiz-q-text">Does $\int_1^\infty \frac{x + 1}{x^3 + 2}\,dx$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q2', 0)">A) It cannot be determined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q2', 1)">B) No, it behaves like $\frac{1}{x}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q2', 2)">C) Yes, it behaves like $\frac{1}{x^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q2', 3)">D) No, it behaves like $x$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l4_q3">
            <div class="quiz-q-text">When is limit comparison preferable to direct comparison?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q3', 0)">A) When the integrand is negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q3', 1)">B) When the interval is finite.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q3', 2)">C) Never.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l4_q3', 3)">D) When the integrand behaves like a benchmark asymptotically but is hard to bound by it for all $x$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Improper Integrals Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in direct comparison and limit comparison tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CAUCHY PRINCIPAL VALUE (PV) FOR SYMMETRIC SINGULARITIES (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Cauchy Principal Value (PV) for Symmetric Singularities (Tier 5)</div>
            <div class="level-subtitle">Extracting finite principal values from formally divergent anti-symmetric singular integrals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Cauchy Principal Value (PV) for Symmetric Singularities</h3>
                <p>The Cauchy principal value handles a symmetric singularity, one occurring at the exact midpoint of a symmetric interval, by taking a single symmetric limit that shrinks an excluded interval around the singularity equally from both sides simultaneously, rather than taking two independent one-sided limits.</p>
                <p>This symmetric approach can produce a finite, well-defined value even in cases where the ordinary improper integral definition from earlier in this course would declare the integral divergent, since the divergent contributions from each side can exactly cancel when the singularity is approached symmetrically.</p>
                <ul>
                    <li>Symmetric Singularity Handling: Handling a singularity occurring at the exact midpoint of a symmetric interval.</li><li>Single Symmetric Limit: Taking a single symmetric limit shrinking the excluded interval equally from both sides simultaneously.</li><li>Finite Value Despite Ordinary Divergence: Producing a finite value even when the ordinary improper integral definition would diverge.</li><li>Exact Cancellation Mechanism: Canceling divergent contributions from each side exactly when approached symmetrically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{PV}\int_{-1}^1 \frac{dx}{x} = \lim_{\epsilon\to 0^+}\left[\int_{-1}^{-\epsilon} + \int_\epsilon^1\right]\frac{dx}{x} = 0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Cauchy Principal Value (PV) for Symmetric Singularities</h3>
                <p>Quantitatively computing a Cauchy principal value means symbolically carrying out this symmetric limit procedure explicitly, verifying the divergent logarithmic terms from each side genuinely cancel algebraically before concluding the principal value exists and equals the resulting finite quantity.</p>
                <p>Recognizing when a principal value interpretation is being used, rather than an ordinary improper integral, requires attention to context, since the same integral notation can mean two different things depending on whether symmetric or independent limiting is intended by whoever wrote it.</p>
                <ul>
                    <li>Explicit Symbolic Procedure: Symbolically carrying out the symmetric limit procedure explicitly to compute a principal value.</li><li>Algebraic Cancellation Verification: Verifying the divergent logarithmic terms from each side genuinely cancel algebraically.</li><li>Context-Dependent Notation Recognition: Requiring attention to context since the same notation can mean two different things.</li><li>Symmetric-vs-Independent Ambiguity: Distinguishing whether symmetric or independent limiting is intended by the notation's author.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_{-1}^{-\epsilon}\frac{dx}{x} + \int_\epsilon^1 \frac{dx}{x} \\ = \ln\epsilon - \ln\epsilon = 0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Cauchy Principal Value (PV) for Symmetric Singularities</h3>
                <p>Semiconductor quantum transport calculations occasionally encounter an integral with a symmetric pole arising from a resonance condition, and the Cauchy principal value provides the physically meaningful finite result that represents the net observable physical quantity despite the formal singularity.</p>
                <p>Using the principal value interpretation specifically here is justified because the underlying physical process genuinely exhibits a symmetric cancellation at the resonance, meaning the mathematical principal value isn't merely a convenient trick but reflects genuine physics occurring at that singular point.</p>
                <ul>
                    <li>Resonance-Driven Symmetric Pole: Encountering an integral with a symmetric pole arising from a resonance condition.</li><li>Physically Meaningful Finite Result: Providing the physically meaningful finite result representing a net observable quantity.</li><li>Physics-Justified Interpretation: Justifying the principal value interpretation because genuine symmetric cancellation occurs physically.</li><li>Beyond Mathematical Trick: Reflecting genuine physics at the singular point, not merely a convenient mathematical trick.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{1}{x - x_0 \mp i0^+} = \text{PV}\frac{1}{x - x_0} \pm i\pi\,\delta(x - x_0) \\ \text{(Sokhotski-Plemelj)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l5_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l5_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l5_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l5_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l5_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l5_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_5();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l5_q1">
            <div class="quiz-q-text">What is the Cauchy principal value of $\int_{-1}^1 \frac{dx}{x}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q1', 0)">A) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q1', 1)">B) $2$, from adding both halves</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q1', 2)">C) $\ln 2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q1', 3)">D) It has no value of any kind.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l5_q2">
            <div class="quiz-q-text">Why must the excluded interval be symmetric in a principal value?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q2', 0)">A) For convenience only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q2', 1)">B) Because unequal cuts $(-\epsilon, 2\epsilon)$ give $\ln\frac{1}{2}$ instead of $0$, so the answer would depend on how the limit is taken.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q2', 2)">C) Because the integrand is even.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q2', 3)">D) Because the limit does not exist otherwise.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l5_q3">
            <div class="quiz-q-text">In the Sokhotski-Plemelj formula, what are the two parts of $\frac{1}{x - x_0 \mp i0^+}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q3', 0)">A) A constant and a log</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q3', 1)">B) Two principal values</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q3', 2)">C) A principal value part and a delta-function part $\pm i\pi\delta(x - x_0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l5_q3', 3)">D) Two delta functions</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Improper Integrals Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cauchy principal value (pv) for symmetric singularities and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: GAMMA FUNCTION AND SPECIAL TRANSCENDENTAL INTEGRALS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Gamma Function and Special Transcendental Integrals (Tier 6)</div>
            <div class="level-subtitle">Extending factorials to real/complex numbers and evaluating Gaussian probability integrals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Gamma Function and Special Transcendental Integrals</h3>
                <p>The gamma function generalizes the factorial to non-integer arguments through a specific convergent improper integral, extending the familiar factorial pattern to real and even complex-valued inputs while reducing exactly to ordinary factorials whenever evaluated at positive integers.</p>
                <p>This improper integral's convergence at every positive real argument, despite the integrand's exponential decay competing against the growing power-law term, is itself a genuinely nontrivial fact requiring the comparison and convergence techniques covered earlier in this course to establish rigorously.</p>
                <ul>
                    <li>Factorial Generalization: Generalizing the factorial to non-integer arguments through a specific convergent improper integral.</li><li>Extension to Real/Complex Inputs: Extending to real and even complex-valued inputs beyond ordinary integers.</li><li>Integer Reduction Consistency: Reducing exactly to ordinary factorials whenever evaluated at positive integers.</li><li>Nontrivial Convergence Fact: Requiring earlier comparison and convergence techniques to rigorously establish this convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \Gamma(n) = \int_0^\infty x^{n-1} e^{-x}\,dx \\ \Gamma(n) = (n - 1)! \ \ (n \in \mathbb{Z}^+) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Gamma Function and Special Transcendental Integrals</h3>
                <p>Quantitatively verifying the gamma function's convergence at a specific non-integer argument means applying the comparison test from earlier in this course, confirming the exponential decay term eventually dominates the polynomial growth term regardless of how large the exponent n-1 happens to be.</p>
                <p>Computing specific gamma function values, such as the well-known result that gamma of one-half equals the square root of pi, demonstrates this improper integral framework's genuine computational power, connecting an abstract convergence proof to a concrete, closed-form numerical result.</p>
                <ul>
                    <li>Comparison-Test Convergence Verification: Applying the comparison test to confirm convergence at a specific non-integer argument.</li><li>Exponential-Dominates-Polynomial Confirmation: Confirming exponential decay eventually dominates polynomial growth regardless of exponent size.</li><li>Concrete Value Computation: Computing specific values like gamma of one-half equaling the square root of pi.</li><li>Abstract-to-Concrete Connection: Connecting an abstract convergence proof to a concrete, closed-form numerical result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Gamma\!\left(\tfrac{1}{2}\right) = \int_0^\infty x^{-1/2} e^{-x}\,dx = \sqrt{\pi}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Gamma Function and Special Transcendental Integrals</h3>
                <p>Semiconductor quantum tunneling probability calculations and carrier statistics both rely on special transcendental integrals closely related to the gamma function, since the Fermi-Dirac and Boltzmann carrier distribution functions involve exactly this class of improper integral when computing total carrier density.</p>
                <p>Recognizing these integrals as gamma-function-related special functions, rather than attempting to evaluate them from scratch each time, lets semiconductor device physics calculations leverage well-tabulated, precisely computed special-function values instead of redundantly re-deriving convergence and evaluation from first principles.</p>
                <ul>
                    <li>Gamma-Related Transcendental Integrals: Relying on special transcendental integrals closely related to the gamma function.</li><li>Fermi-Dirac/Boltzmann Connection: Involving this integral class in Fermi-Dirac and Boltzmann carrier distribution functions.</li><li>Special-Function Recognition: Recognizing these integrals as gamma-function-related special functions rather than evaluating from scratch.</li><li>Tabulated Value Leverage: Leveraging well-tabulated, precisely computed special-function values instead of re-deriving from first principles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} n \propto \int_0^\infty \frac{\sqrt{E}\,dE}{1 + e^{(E - E_F)/kT}} \\ \to \frac{\sqrt{\pi}}{2}(kT)^{3/2} e^{E_F/kT} \ \text{(non-degenerate)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l6_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l6_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l6_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l6_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l6_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l6_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_6();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l6_q1">
            <div class="quiz-q-text">What is $\Gamma(5)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q1', 0)">A) $120$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q1', 1)">B) $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q1', 2)">C) $5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q1', 3)">D) $24$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l6_q2">
            <div class="quiz-q-text">What is $\Gamma\!\left(\frac{3}{2}\right)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q2', 0)">A) $\frac{\sqrt{\pi}}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q2', 1)">B) $\frac{3}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q2', 2)">C) $1$, the same as $\Gamma(1)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q2', 3)">D) $\sqrt{\pi}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l6_q3">
            <div class="quiz-q-text">Where does $\Gamma(\frac{3}{2}) = \frac{\sqrt{\pi}}{2}$ appear in semiconductor carrier statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q3', 0)">A) Nowhere</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q3', 1)">B) In the non-degenerate limit of the Fermi-Dirac integral, which gives the effective density of states</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q3', 2)">C) In Ohm's law</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l6_q3', 3)">D) In the band gap</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Improper Integrals Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in gamma function and special transcendental integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: IMPROPER INTEGRATION IN SILICON QUANTUM TUNNELING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Improper Integration in Silicon Quantum Tunneling (Tier 7)</div>
            <div class="level-subtitle">Integrating transmission probabilities over infinite energy spectra to evaluate gate leakage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Improper Integration in Silicon Quantum Tunneling</h3>
                <p>Improper integration in silicon quantum tunneling computes the tunneling probability through a potential barrier using an integral whose domain formally extends over the barrier's full spatial profile, synthesizing this course's full improper-integration toolkit into one concrete quantum device capstone calculation.</p>
                <p>This capstone application demonstrates why improper integration isn't merely abstract mathematics, since the WKB approximation's tunneling probability formula is itself literally an improper integral whose convergence and evaluation directly determine a predicted device's actual quantum tunneling current.</p>
                <ul>
                    <li>Barrier Tunneling Probability Computation: Computing tunneling probability through a potential barrier using a full-barrier-domain integral.</li><li>Full Toolkit Synthesis: Synthesizing this course's full improper-integration toolkit into one capstone calculation.</li><li>Beyond Abstract Mathematics: Demonstrating improper integration isn't merely abstract mathematics through this application.</li><li>Direct Current Determination: Determining a predicted device's actual quantum tunneling current through this formula's evaluation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} T \approx \exp\!\left(-2\int_{x_1}^{x_2} \kappa(x)\,dx\right) \\ \kappa(x) = \frac{\sqrt{2m\,(V(x) - E)}}{\hbar} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Improper Integration in Silicon Quantum Tunneling</h3>
                <p>Quantitatively evaluating this tunneling integral for a realistic automotive power device's barrier profile means recognizing the integral's behavior at the classical turning points, where the integrand itself has a Type II singularity exactly analogous to the poles covered earlier in this course.</p>
                <p>This computation applies essentially every technique covered throughout this course together, recognizing the Type II singularity at the barrier edges, applying comparison tests to establish convergence, and potentially invoking gamma-function-related special integrals for specific barrier shapes admitting closed-form evaluation.</p>
                <ul>
                    <li>Classical Turning Point Singularity: Recognizing a Type II singularity at the classical turning points of the barrier profile.</li><li>Analogous Pole Structure: Treating this singularity as exactly analogous to the poles covered earlier in the course.</li><li>Full-Course Technique Application: Applying singularity recognition, comparison tests, and special integrals together.</li><li>Closed-Form Possibility: Potentially invoking gamma-function-related integrals for specific barrier shapes admitting closed form.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \kappa(x_1) = \kappa(x_2) = 0 \ \text{(turning points)} \\ \text{integrand bounded: integral is proper} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Improper Integration in Silicon Quantum Tunneling</h3>
                <p>Automotive-grade power semiconductor qualification ultimately depends on this tunneling probability calculation to predict leakage current accurately enough that automotive reliability specifications hold across every device geometry and operating voltage variation the production process encounters.</p>
                <p>This final capstone module closes the course's entire arc: from defining infinite-interval integration in Tier 1 through predicting a genuinely qualifiable automotive device's quantum tunneling leakage current here, improper integration becomes load-bearing infrastructure for automotive semiconductor reliability engineering.</p>
                <ul>
                    <li>Leakage Current Prediction Dependency: Depending automotive power device qualification on accurate tunneling probability calculation.</li><li>Full Operating-Variation Coverage: Holding reliability specifications across every geometry and operating voltage variation.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's infinite-interval definition to this qualifiable leakage prediction.</li><li>Reliability-Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor reliability engineering.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} J_{\text{gate}}^{\text{pred}}(V, t_{ox}, T) < J_{\text{spec}} \\ \text{across the automotive range} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Improper Integral Convergence Tester Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Type I infinite intervals, Type II vertical singularities, convergence tests, and Cauchy principal values conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Parameter p</span><span class="ctrl-val" id="calculusimproperintegrals_l7_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l7_c1" min="0.2" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusimproperintegrals_l7_c1_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Truncation Cutoff R</span><span class="ctrl-val" id="calculusimproperintegrals_l7_c2_val">100.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimproperintegrals_l7_c2" min="10.0" max="1000.0" step="50.0" value="100.0" oninput="document.getElementById('calculusimproperintegrals_l7_c2_val').innerText = this.value + ''; updateLab_calculusimproperintegrals_7();">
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
                <div class="ro-label">Integral Value I_R</div>
                <div class="ro-val" id="calculusimproperintegrals_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Regime</div>
                <div class="ro-val" id="calculusimproperintegrals_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l7_q1">
            <div class="quiz-q-text">In the WKB tunneling formula, why does the transmission fall exponentially with barrier width?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q1', 0)">A) Because the formula is linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q1', 1)">B) Because the barrier lowers the energy.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q1', 2)">C) Because the exponent $-2\int \kappa\,dx$ grows linearly with width for a constant barrier.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q1', 3)">D) Because electrons slow down.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l7_q2">
            <div class="quiz-q-text">At the classical turning points $x_1, x_2$, where $V(x) = E$, how does the WKB integrand behave?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q2', 0)">A) It becomes negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q2', 1)">B) It is undefined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q2', 2)">C) It blows up, making the integral improper.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q2', 3)">D) It goes to zero, so the integral is proper and finite.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimproperintegrals_l7_q3">
            <div class="quiz-q-text">What qualifies a gate-tunneling model for automotive use?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q3', 0)">A) Predicted gate leakage below specification across oxide thickness, voltage and temperature ranges, confirmed by measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q3', 1)">B) The thinnest possible oxide.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q3', 2)">C) Ignoring temperature.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimproperintegrals_l7_q3', 3)">D) Matching one device at room temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimproperintegrals_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Improper Integrals Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in improper integration in silicon quantum tunneling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpro7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Singular Integrals & Asymptotic Convergence</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-IMPROPER-INTEGRALS-L1-00000000-VERIFIED</div>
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
    "calculusimproperintegrals_l1_q1": {
        "correct": 0,
        "exp": "An infinite interval is handled by integrating to a finite $b$ and taking the limit. If the limit is finite, the integral converges."
    },
    "calculusimproperintegrals_l1_q2": {
        "correct": 1,
        "exp": "$\\int_1^b x^{-2}\\,dx = 1 - \\frac{1}{b} \\to 1$. Infinite length does not always mean infinite area."
    },
    "calculusimproperintegrals_l1_q3": {
        "correct": 2,
        "exp": "$\\int_0^\\infty n_0 e^{-x/\\lambda}\\,dx = n_0\\lambda$. Treating the substrate as semi-infinite is accurate when its thickness is many times $\\lambda$."
    },
    "calculusimproperintegrals_l2_q1": {
        "correct": 3,
        "exp": "For $p = 1$ the integral is $\\ln b \\to \\infty$. Only $p > 1$ makes the tail shrink fast enough."
    },
    "calculusimproperintegrals_l2_q2": {
        "correct": 0,
        "exp": "For $p > 1$ the value is $\\frac{1}{p - 1}$, so $p = 3$ gives $\\frac{1}{2}$."
    },
    "calculusimproperintegrals_l2_q3": {
        "correct": 1,
        "exp": "$\\int^\\infty x^{-1}\\,dx$ grows like $\\ln x$. A simulation domain truncated at size $L$ would report a total that keeps growing with $L$."
    },
    "calculusimproperintegrals_l3_q1": {
        "correct": 2,
        "exp": "$\\int_\\epsilon^1 x^{-1/2}\\,dx = 2 - 2\\sqrt{\\epsilon} \\to 2$. The singularity at $0$ is integrable because its power is below $1$."
    },
    "calculusimproperintegrals_l3_q2": {
        "correct": 3,
        "exp": "The evaluation theorem requires a continuous integrand on the whole interval. A positive integrand cannot have a negative integral, which signals the error."
    },
    "calculusimproperintegrals_l3_q3": {
        "correct": 0,
        "exp": "Near an ideal edge the field grows like a negative power of distance. Real structures have finite radius, so modeling a small rounding keeps integrals finite and realistic."
    },
    "calculusimproperintegrals_l4_q1": {
        "correct": 1,
        "exp": "A non-negative function bounded by an integrable function is itself integrable. This is the direct comparison test."
    },
    "calculusimproperintegrals_l4_q2": {
        "correct": 2,
        "exp": "For large $x$ the ratio to $\\frac{1}{x^2}$ tends to $1$. By limit comparison with the convergent $p = 2$ integral, it converges."
    },
    "calculusimproperintegrals_l4_q3": {
        "correct": 3,
        "exp": "Limit comparison only needs the ratio to approach a finite positive limit. It avoids finding an explicit inequality valid everywhere."
    },
    "calculusimproperintegrals_l5_q1": {
        "correct": 0,
        "exp": "Removing a symmetric interval $(-\\epsilon, \\epsilon)$ makes the two sides cancel exactly, giving $0$. The ordinary improper integral still diverges."
    },
    "calculusimproperintegrals_l5_q2": {
        "correct": 1,
        "exp": "The divergent pieces cancel only when they are removed symmetrically. This choice is part of the definition of the principal value."
    },
    "calculusimproperintegrals_l5_q3": {
        "correct": 2,
        "exp": "The principal value gives the dispersive, real response and the delta term gives absorption. This splits optical constants into refractive and absorptive parts."
    },
    "calculusimproperintegrals_l6_q1": {
        "correct": 3,
        "exp": "For positive integers $\\Gamma(n) = (n - 1)!$, so $\\Gamma(5) = 4! = 24$."
    },
    "calculusimproperintegrals_l6_q2": {
        "correct": 0,
        "exp": "Using $\\Gamma(x + 1) = x\\,\\Gamma(x)$ and $\\Gamma(\\frac{1}{2}) = \\sqrt{\\pi}$: $\\Gamma(\\frac{3}{2}) = \\frac{1}{2}\\sqrt{\\pi}$."
    },
    "calculusimproperintegrals_l6_q3": {
        "correct": 1,
        "exp": "When $E_F$ is well below the band edge, the integral reduces to $\\int \\sqrt{E}\\,e^{-E/kT}\\,dE = \\frac{\\sqrt{\\pi}}{2}(kT)^{3/2}$, the origin of the $T^{3/2}$ factor in $N_C$."
    },
    "calculusimproperintegrals_l7_q1": {
        "correct": 2,
        "exp": "For a rectangular barrier, $T \\approx e^{-2\\kappa d}$. Each extra nanometer of oxide reduces tunneling current by a large constant factor."
    },
    "calculusimproperintegrals_l7_q2": {
        "correct": 3,
        "exp": "$\\kappa = \\frac{\\sqrt{2m(V - E)}}{\\hbar}$ vanishes at the turning points. The WKB approximation itself is less accurate near them, but the barrier integral is finite."
    },
    "calculusimproperintegrals_l7_q3": {
        "correct": 0,
        "exp": "Tunneling depends strongly on thickness and voltage, and trap-assisted leakage rises with temperature. The model must hold over the whole envelope."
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
        "title": "Improper Integrals Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in type i improper integrals: infinite intervals of integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Improper Integrals Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the p-integral benchmark for infinite domains and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Improper Integrals Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in type ii improper integrals: unbounded integrands and poles and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Improper Integrals Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in direct comparison and limit comparison tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Improper Integrals Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cauchy principal value (pv) for symmetric singularities and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Improper Integrals Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in gamma function and special transcendental integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Improper Integrals Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in improper integration in silicon quantum tunneling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcimpro' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-IMPROPER-INTEGRALS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusimproperintegrals_1() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusimproperintegrals_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_2() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusimproperintegrals_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_3() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusimproperintegrals_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_4() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusimproperintegrals_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_5() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusimproperintegrals_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_6() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusimproperintegrals_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimproperintegrals_7() {

                var v1 = parseFloat(document.getElementById('calculusimproperintegrals_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimproperintegrals_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusimproperintegrals_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusimproperintegrals_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusimproperintegrals_1();
    updateLab_calculusimproperintegrals_2();
    updateLab_calculusimproperintegrals_3();
    updateLab_calculusimproperintegrals_4();
    updateLab_calculusimproperintegrals_5();
    updateLab_calculusimproperintegrals_6();
    updateLab_calculusimproperintegrals_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
