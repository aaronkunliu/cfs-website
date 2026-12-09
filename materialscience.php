<?php
// CFS Material Science and Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Material Science and Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Material Science and Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The foundational physics and atomic-scale engineering of electronic materials: crystal symmetries, electronic bandgap theory, carrier scattering, thin-film ALD synthesis, wide-bandgap semiconductors (GaN/SiC), and topological quantum materials.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/materialscience.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Material Science and Engineering | CFS Masterclasses">
    <meta property="og:description" content="The foundational physics and atomic-scale engineering of electronic materials: crystal symmetries, electronic bandgap theory, carrier scattering, thin-film ALD synthesis, wide-bandgap semiconductors (GaN/SiC), and topological quantum materials.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/materialscience.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php" style="color: #76b900; font-weight: 700;">Material Sci <span class="univ-badge">Active</span></a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Diamond-Cubic Silicon Lattices to Monolayer 2D TMDs & Quantum Topological Phases
    </div>
    <h1>Material Science and Engineering</h1>
    <p>The foundational physics and atomic-scale engineering of electronic materials: crystal symmetries, electronic bandgap theory, carrier scattering, thin-film ALD synthesis, wide-bandgap semiconductors (GaN/SiC), and topological quantum materials.</p>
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

<!-- LEVEL 1: THE ATOMS THAT BUILD THE WORLD -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Atoms That Build the World</div>
            <div class="level-subtitle">Discover how tiny atoms connect like Lego bricks, why metals conduct electricity, and how silicon became the magical rock of chips.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Atoms and the Periodic Table</h3>
                <p>Everything you touch—from your water bottle to your laptop—is made of tiny building blocks called atoms. At the center of an atom sits a nucleus of protons and neutrons, surrounded by buzzing electrons.</p>
                <p>The Periodic Table organizes all known elements. Silicon is element number 14. It has 4 electrons in its outer shell, allowing it to link hands with four neighboring silicon atoms in a perfect geometric grid.</p>
                <ul>
                    <li><strong>Atom:</strong> The smallest unit of a chemical element, consisting of a nucleus and orbiting electrons.</li><li><strong>Valence Electrons:</strong> The outermost electrons that form bonds with neighboring atoms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Atomic Number of Silicon} = 14 \quad (\text{Valence} = 4)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Conductors, Insulators, and Semiconductors</h3>
                <p>Materials fall into three big electrical families. Conductors (like copper and gold) let electricity flow easily because their electrons roam free.</p>
                <p>Insulators (like glass and rubber) hold onto their electrons tightly, blocking current. Semiconductors (like silicon and germanium) are special: under normal conditions they block electricity, but with a tiny nudge of voltage or heat, they conduct!</p>
                <ul>
                    <li><strong>Conductor:</strong> Material with high electrical conductivity (e.g. Copper, Aluminum).</li><li><strong>Semiconductor:</strong> Material whose conductivity can be precisely controlled by engineers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{insulator}} \ll \sigma_{\text{semiconductor}} \ll \sigma_{\text{conductor}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Crystals and Perfect Lattices</h3>
                <p>When liquid silicon cools down slowly, its atoms line up in neat, repeating 3D patterns called crystals. A single giant crystal of silicon (an ingot) can be grown into a cylinder 2 meters tall and 300 mm wide!</p>
                <p>Even a tiny defect or missing atom in that crystal can ruin millions of transistors, which is why semiconductor factories are the cleanest rooms on Earth.</p>
                <ul>
                    <li><strong>Crystal Lattice:</strong> Repeating geometric arrangement of atoms in three-dimensional space.</li><li><strong>Silicon Ingot:</strong> Single-crystal cylinder pulled from molten silicon at 1420°C.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{melt}}(\text{Si}) = 1414^\circ\text{C}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Electrical Conductivity Comparison Lab</div>
            <div class="lab-subtitle">Compare electrical conductivity across conductors, semiconductors, and insulators at varying temperatures.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Material Class</span><span class="ctrl-val" id="mat_type_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="mat_type_l1" min="0" max="2" step="1" value="1" oninput="document.getElementById('mat_type_l1_val').innerText = this.value + ''; updateLab_materialscience_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Temperature (Kelvin)</span><span class="ctrl-val" id="temp_k_l1_val">300</span></div>
                    <input type="range" class="ctrl-slider" id="temp_k_l1" min="100" max="500" step="50" value="300" oninput="document.getElementById('temp_k_l1_val').innerText = this.value + ''; updateLab_materialscience_1();">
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
                <div class="ro-label">Selected Material</div>
                <div class="ro-val" id="mat_name_l1">Silicon (Semiconductor)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conductivity ($\sigma$)</div>
                <div class="ro-val" id="cond_out_l1">1.56 × 10⁻³ S/m</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l1_q1">
            <div class="quiz-q-text">How many valence electrons does a silicon atom have in its outermost shell?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q1', 0)">A) 4 electrons</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q1', 1)">B) 2 electrons</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q1', 2)">C) 8 electrons</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q1', 3)">D) 14 electrons</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l1_q2">
            <div class="quiz-q-text">What makes semiconductors uniquely valuable for building electronics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q2', 0)">A) Their electrical conductivity can be precisely controlled and switched on or off</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q2', 1)">B) They are completely indestructible</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q2', 2)">C) They conduct electricity better than any metal</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q2', 3)">D) They glow in the dark</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l1_q3">
            <div class="quiz-q-text">What is a single-crystal ingot?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q3', 0)">A) A cylinder of material where all atoms line up in one continuous uninterrupted crystal lattice</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q3', 1)">B) A crushed pile of sand</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q3', 2)">C) A copper wire wrapped around a magnet</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l1_q3', 3)">D) A type of computer screen</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Materials Science Foundations Certificate</h4>
            <p>Conferred for foundational competence in atomic structures, valence bonding, conductor/semiconductor classifications, and single-crystal lattices.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CRYSTAL SYMMETRIES & MILLER INDICES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Crystal Symmetries & Miller Indices</div>
            <div class="level-subtitle">Unit cells, diamond cubic structure, lattice parameter $a$, crystallographic planes $(hkl)$, and etching anisotropy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Diamond Cubic Lattice</h3>
                <p>Silicon and Germanium crystallize in the diamond cubic structure: two interpenetrating Face-Centered Cubic (FCC) sublattices displaced from each other by one-quarter of the unit cell diagonal.</p>
                <p>Each silicon atom is tetrahedrally bonded to four nearest neighbors with a bond length of $2.35 \text{ \AA}$ ($0.235 \text{ nm}$). The lattice parameter $a$ for silicon is $5.431 \text{ \AA}$ at room temperature.</p>
                <ul>
                    <li><strong>Lattice Constant ($a$):</strong> Edge length of the cubic unit cell ($a_{\text{Si}} = 0.5431 \text{ nm}$).</li><li><strong>Packing Fraction:</strong> Diamond cubic has an atomic packing factor (APF) of ~34%, relatively open compared to FCC (74%).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{bond}} = \frac{\sqrt{3}}{4} a_{\text{Si}} = \frac{\sqrt{3}}{4} \times 5.431\text{ \AA} \approx 2.351\text{ \AA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Miller Indices $(hkl)$ for Planes and Directions</h3>
                <p>To specify planes and directions inside a 3D crystal, material scientists use Miller Indices: $(hkl)$ for planes and $[uvw]$ for directions.</p>
                <p>To find $(hkl)$, identify the unit cell axis intercepts ($x_0, y_0, z_0$), take their reciprocals, and clear fractions to obtain the smallest integers. Wafers cut along $(100)$ planes expose different atomic surface densities than $(110)$ or $(111)$ planes.</p>
                <ul>
                    <li><strong>(100) Plane:</strong> Most common wafer orientation for CMOS manufacturing due to low surface state density ($D_{\text{it}}$).</li><li><strong>(111) Plane:</strong> Highest atomic density plane, highly resistant to chemical wet etching (e.g. KOH anisotropic etch).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(hkl) \propto \left(\frac{1}{x_0}, \frac{1}{y_0}, \frac{1}{z_0}\right), \quad d_{hkl} = \frac{a}{\sqrt{h^2 + k^2 + l^2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Anisotropic Etching & Cleavage</h3>
                <p>Because atoms are packed differently along different crystallographic planes, chemical etchants attack planes at radically different speeds. In potassium hydroxide (KOH) etching of silicon, the $(100)$ plane etches hundreds of times faster than the dense $(111)$ plane.</p>
                <p>This creates precise V-shaped grooves with an exact $54.74^\circ$ sidewall angle, the exact geometry used to fabricate MEMS pressure sensors, accelerometers, and optical mirrors.</p>
                <ul>
                    <li><strong>Anisotropic Etching:</strong> Direction-dependent chemical dissolution rate.</li><li><strong>Cleavage Planes:</strong> Natural crystallographic planes along which a crystal fractures under mechanical stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta = \arccos\left(\frac{1}{\sqrt{3}}\right) \approx 54.74^\circ \quad (\text{Angle between } (100) \text{ and } (111))$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Crystallographic Interplanar Spacing ($d_{hkl}$) Lab</div>
            <div class="lab-subtitle">Calculate the atomic plane spacing $d_{hkl}$ in silicon for arbitrary Miller indices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Miller Index h</span><span class="ctrl-val" id="miller_h_l2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="miller_h_l2" min="0" max="3" step="1" value="1" oninput="document.getElementById('miller_h_l2_val').innerText = this.value + ''; updateLab_materialscience_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Miller Index k</span><span class="ctrl-val" id="miller_k_l2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="miller_k_l2" min="0" max="3" step="1" value="1" oninput="document.getElementById('miller_k_l2_val').innerText = this.value + ''; updateLab_materialscience_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Miller Index l</span><span class="ctrl-val" id="miller_l_l2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="miller_l_l2" min="0" max="3" step="1" value="1" oninput="document.getElementById('miller_l_l2_val').innerText = this.value + ''; updateLab_materialscience_2();">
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
                <div class="ro-label">Plane Notation</div>
                <div class="ro-val" id="plane_label_l2">(111)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interplanar Spacing ($d_{hkl}$)</div>
                <div class="ro-val" id="spacing_out_l2">3.136 Å</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l2_q1">
            <div class="quiz-q-text">What is the crystal structure of elemental Silicon at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q1', 0)">A) Diamond Cubic (two interpenetrating FCC sublattices)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q1', 1)">B) Simple Cubic</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q1', 2)">C) Hexagonal Close-Packed</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q1', 3)">D) Amorphous Glass</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l2_q2">
            <div class="quiz-q-text">What is the formula for interplanar spacing $d_{hkl}$ in a cubic crystal with lattice parameter $a$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q2', 0)">A) $d_{hkl} = \frac{a}{\sqrt{h^2 + k^2 + l^2}}$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q2', 1)">B) $d_{hkl} = a \times (h + k + l)$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q2', 2)">C) $d_{hkl} = \frac{a}{hkl}$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q2', 3)">D) $d_{hkl} = \sqrt{a \cdot h \cdot k \cdot l}$</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l2_q3">
            <div class="quiz-q-text">Why does anisotropic KOH wet etching create V-shaped trenches with $54.74^\circ$ angles in silicon wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q3', 0)">A) The dense (111) planes etch hundreds of times slower than (100) planes, forming the stable trench walls</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q3', 1)">B) The KOH solution boils and bubbles into V shapes</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q3', 2)">C) The silicon wafer is cut with a diamond saw at that angle</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l2_q3', 3)">D) Surface tension pulls the liquid into that angle</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Crystallography & Miller Indices Specialist</h4>
            <p>Conferred for competence in unit cell geometry, diamond cubic lattices, Miller indices $(hkl)$, and anisotropic crystal etching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ELECTRONIC BAND THEORY & CARRIER TRANSPORT -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Electronic Band Theory & Carrier Transport</div>
            <div class="level-subtitle">Bloch waves, energy bandgap $E_g$, direct vs indirect gaps, Fermi-Dirac statistics, and donor/acceptor extrinsic doping.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Energy Bands & The Bandgap $E_g$</h3>
                <p>When isolated atoms come together into a solid, Pauli's exclusion principle prevents electrons from sharing identical quantum states. Atomic energy levels split into continuous Energy Bands: the lower Valence Band (filled with electrons) and the upper Conduction Band (empty at 0 K).</p>
                <p>The energetic separation between these bands is the Bandgap ($E_g$). For Silicon, $E_g = 1.12 \text{ eV}$ at 300 K. Insulators have huge bandgaps ($E_g &gt; 5 \text{ eV}$, e.g. $\text{SiO}_2$ has $E_g \approx 9 \text{ eV}$), while metals have overlapping bands ($E_g = 0$).</p>
                <ul>
                    <li><strong>Valence Band:</strong> Highest range of electron energies in which electrons are normally present at absolute zero.</li><li><strong>Conduction Band:</strong> Lowest range of vacant states into which electrons can be thermally or optically excited.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_g(\text{Si}) \approx 1.12\text{ eV}, \quad E_g(\text{Ge}) \approx 0.66\text{ eV}, \quad E_g(\text{GaAs}) \approx 1.42\text{ eV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Direct vs Indirect Bandgaps</h3>
                <p>In Gallium Arsenide (GaAs), the conduction band minimum sits directly above the valence band maximum at crystal momentum $k = 0$ ($\Gamma$-point). An electron can drop directly and emit a photon: this is a Direct Bandgap, making GaAs ideal for lasers and LEDs.</p>
                <p>In Silicon, the conduction band minimum is shifted in momentum space ($k$-space). To recombine, an electron must change both energy and momentum, requiring the simultaneous emission or absorption of a lattice vibration (phonon). This Indirect Bandgap makes pure silicon an extremely inefficient light emitter.</p>
                <ul>
                    <li><strong>Direct Bandgap:</strong> $\Delta k = 0$, efficient photon emission/absorption.</li><li><strong>Indirect Bandgap:</strong> $\Delta k 
e 0$, requires three-body interaction with a phonon ($E_{\text{phonon}} + \hbar k$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hbar \omega = E_g \pm E_{\text{phonon}} \quad (\text{Indirect Recombination})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Extrinsic Doping & Fermi-Dirac Statistics</h3>
                <p>Pure (intrinsic) silicon has only $n_i \approx 1.0 \times 10^{10} \text{ carriers/cm}^3$ at room temperature. By intentionally introducing Group 15 donor atoms (Phosphorus, Arsenic), we create N-type silicon with vast numbers of free conduction electrons ($n \approx N_D$).</p>
                <p>Introducing Group 13 acceptor atoms (Boron) creates P-type silicon dominated by positive mobile holes ($p \approx N_A$). The Fermi Energy ($E_F$) shifts toward the conduction band in N-type and toward the valence band in P-type.</p>
                <ul>
                    <li><strong>Mass Action Law:</strong> $n \cdot p = n_i^2$ in thermal equilibrium.</li><li><strong>Fermi-Dirac Distribution:</strong> $f(E) = \frac{1}{1 + e^{(E - E_F)/k_B T}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n \cdot p = n_i^2, \quad f(E) = \frac{1}{1 + \exp\left(\frac{E - E_F}{k_B T}\right)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Fermi-Dirac Distribution & Carrier Density Lab</div>
            <div class="lab-subtitle">Calculate electron occupation probability $f(E)$ and extrinsic Fermi level shift under varying doping concentrations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Donor Doping ($N_D \text{ cm}^{-3}$)</span><span class="ctrl-val" id="doping_conc_l3_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="doping_conc_l3" min="14" max="19" step="1" value="16" oninput="document.getElementById('doping_conc_l3_val').innerText = this.value + ''; updateLab_materialscience_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Temperature (Kelvin)</span><span class="ctrl-val" id="temp_k_l3_val">300</span></div>
                    <input type="range" class="ctrl-slider" id="temp_k_l3" min="200" max="500" step="50" value="300" oninput="document.getElementById('temp_k_l3_val').innerText = this.value + ''; updateLab_materialscience_3();">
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
                <div class="ro-label">Fermi Shift ($E_F - E_i$)</div>
                <div class="ro-val" id="fermi_shift_l3">+0.356 eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Majority Electron Density ($n$)</div>
                <div class="ro-val" id="maj_carrier_l3">1.0 × 10¹⁶ cm⁻³</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l3_q1">
            <div class="quiz-q-text">Why is pure Silicon an inefficient light emitter compared to Gallium Arsenide (GaAs)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q1', 0)">A) Silicon has an indirect bandgap requiring simultaneous phonon interaction for momentum conservation</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q1', 1)">B) Silicon reflects all light like a mirror</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q1', 2)">C) Silicon has zero valence electrons</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q1', 3)">D) Silicon cannot be polished</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l3_q2">
            <div class="quiz-q-text">In thermal equilibrium, what fundamental equation connects electron density $n$, hole density $p$, and intrinsic carrier concentration $n_i$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q2', 0)">A) $n \cdot p = n_i^2$ (Mass Action Law)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q2', 1)">B) $n + p = n_i$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q2', 2)">C) $n / p = n_i$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q2', 3)">D) $n \cdot p = 0$</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l3_q3">
            <div class="quiz-q-text">What element is the most common P-type dopant (acceptor) used in silicon manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q3', 0)">A) Boron (Group 13)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q3', 1)">B) Phosphorus (Group 15)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q3', 2)">C) Gold (Group 11)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l3_q3', 3)">D) Argon (Group 18)</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Electronic Band Theory & Semiconductor Physics Certificate</h4>
            <p>Conferred for mastery of energy bandgaps, direct/indirect momentum conservation, Fermi-Dirac statistics, and extrinsic dopant physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DEFECTS, DIFFUSION & ION IMPLANTATION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Defects, Diffusion & Ion Implantation</div>
            <div class="level-subtitle">Point defects, dislocation lines, Fick's laws of diffusion, Gaussian & Pearson IV implantation profiles, and Rapid Thermal Annealing (RTA).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Crystalline Defects & Dislocations</h3>
                <p>Real materials are never perfectly crystalline. Point defects include Vacancies (missing lattice atoms) and Interstitials (extra atoms jammed between lattice sites). Together they form Frenkel or Schottky defect pairs.</p>
                <p>Line defects (edge and screw dislocations) degrade carrier mobility by scattering carriers and creating mid-gap trap states that accelerate Shockley-Read-Hall (SRH) recombination, causing junction leakage currents.</p>
                <ul>
                    <li><strong>Burgers Vector ($\mathbf{b}$):</strong> Quantifies the magnitude and direction of lattice distortion around a dislocation line.</li><li><strong>Deep Level Traps:</strong> Energy states near the middle of the bandgap that drastically shorten carrier lifetimes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{SRH}} = \frac{n p - n_i^2}{\tau_p(n + n_1) + \tau_n(p + p_1)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Solid-State Diffusion & Fick's Laws</h3>
                <p>At elevated temperatures (&gt;900°C), dopant atoms migrate through the silicon lattice via vacancy or interstitialcy mechanisms driven by chemical potential gradients.</p>
                <p>Fick's First Law relates dopant flux $J$ to the concentration gradient: $J = -D \frac{\partial C}{\partial x}$. Fick's Second Law describes the time-evolution of the profile: $\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}$. Diffusion coefficient $D$ follows an Arrhenius temperature dependence.</p>
                <ul>
                    <li><strong>Diffusion Coefficient:</strong> $D = D_0 \exp(-E_a / k_B T)$.</li><li><strong>Characteristic Diffusion Length:</strong> $L_{\text{diff}} = 2\sqrt{Dt}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}, \quad D(T) = D_0 \exp\left(-\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Ion Implantation & Rapid Thermal Annealing</h3>
                <p>Modern nanoscale transistors require shallow, abrupt dopant junctions that thermal diffusion cannot deliver. Ion implanters accelerate ionized dopants ($\text{B}^+, \text{P}^+, \text{As}^+$) through electrostatic potentials of 1 to 200 keV, blasting them directly into the silicon substrate.</p>
                <p>The implanted ions collide with lattice atoms, stopping at a mean Projected Range ($R_p$) with straggle ($\Delta R_p$). This collision cascade damages the crystal into amorphous silicon. Rapid Thermal Annealing (RTA) or millisecond flash/laser anneals repair the lattice and activate dopants with minimal diffusion.</p>
                <ul>
                    <li><strong>Projected Range ($R_p$):</strong> Average penetration depth of implanted dopant ions.</li><li><strong>Channelling:</strong> Undesirable deep penetration of ions travelling down open crystallographic axes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C(x) = \frac{\Phi}{\sqrt{2\pi}\Delta R_p} \exp\left(-\frac{(x - R_p)^2}{2\Delta R_p^2}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Ion Implantation Gaussian Profile Lab</div>
            <div class="lab-subtitle">Calculate peak dopant concentration and junction depth $x_j$ given implantation dose $\Phi$ and energy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Implant Dose ($\Phi \times 10^{15} \text{ cm}^{-2}$)</span><span class="ctrl-val" id="dose_phi_l4_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="dose_phi_l4" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('dose_phi_l4_val').innerText = this.value + ''; updateLab_materialscience_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Projected Range ($R_p$ nm)</span><span class="ctrl-val" id="proj_rp_l4_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="proj_rp_l4" min="10" max="100" step="5" value="35" oninput="document.getElementById('proj_rp_l4_val').innerText = this.value + ''; updateLab_materialscience_4();">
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
                <div class="ro-label">Peak Dopant Conc ($C_{\text{peak}}$)</div>
                <div class="ro-val" id="peak_conc_l4">5.32 × 10²⁰ cm⁻³</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Projected Straggle ($\Delta R_p$)</div>
                <div class="ro-val" id="straggle_out_l4">15.0 nm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l4_q1">
            <div class="quiz-q-text">What is the primary function of Rapid Thermal Annealing (RTA) following ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q1', 0)">A) To repair crystalline lattice damage caused by ion collisions and electrically activate dopants into lattice sites</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q1', 1)">B) To melt the wafer into liquid silicon</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q1', 2)">C) To carve interconnect trenches with laser beams</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q1', 3)">D) To clean organic dust from the wafer surface</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l4_q2">
            <div class="quiz-q-text">What is ion channelling in semiconductor crystal processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q2', 0)">A) Ions travelling unusually deep into the substrate by steering between open columns of atoms in the crystal lattice</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q2', 1)">B) Ions bouncing off the wafer into the vacuum pump</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q2', 2)">C) Etching channels for water cooling</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q2', 3)">D) A TV broadcast inside the cleanroom</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l4_q3">
            <div class="quiz-q-text">According to Fick's First Law, what drives the net diffusion flux $J$ of dopant atoms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q3', 0)">A) The negative concentration gradient ($-D \partial C / \partial x$)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q3', 1)">B) The total mass of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q3', 2)">C) The speed of light in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l4_q3', 3)">D) Atmospheric air pressure</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Semiconductor Defect & Ion Implantation Engineer</h4>
            <p>Conferred for expertise in crystal dislocation kinetics, Fickian diffusion models, ion implantation profiles, and rapid thermal activation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THIN FILMS, ALD & ADVANCED DIELECTRICS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Thin Films, ALD & Advanced Dielectrics</div>
            <div class="level-subtitle">Atomic Layer Deposition (ALD) self-limiting chemistry, high-$\kappa$ gate dielectrics ($\text{HfO}_2$), low-$\kappa$ interconnects, and epitaxy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Atomic Layer Deposition (ALD) Chemistry</h3>
                <p>When transistor dimensions shrank below 45 nm, gate oxides became less than 1.5 nm thick—barely 5 atomic monolayers! Physical vapor deposition (PVD) and conventional CVD could not achieve the required pinhole-free conformity over 3D FinFET and GAA nanosheet structures.</p>
                <p>Atomic Layer Deposition (ALD) relies on sequential, self-limiting chemical surface reactions. In each cycle, Precursor A saturates all available surface sites, excess gas is purged with nitrogen, Precursor B reacts with the monolayer, and the byproduct is purged. This deposits precisely one monolayer per cycle with 100% conformal step coverage.</p>
                <ul>
                    <li><strong>Self-Limiting Surface Reaction:</strong> Reaction stops automatically once all active surface chemisorption sites are consumed.</li><li><strong>Step Coverage:</strong> Conformal film thickness uniformity over high-aspect-ratio 3D fin trenches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thickness} = N_{\text{cycles}} \times \text{GPC} \quad (\text{GPC} \approx 0.08 - 0.12 \text{ nm/cycle})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-$\kappa$ Gate Dielectrics & EOT Scaling</h3>
                <p>For decades, thermally grown silicon dioxide ($\text{SiO}_2$, $\kappa = 3.9$) was the universal gate insulator. But below 1.2 nm physical thickness, quantum mechanical direct tunneling current caused massive standby leakage power.</p>
                <p>To maintain gate capacitance while suppressing tunneling, the industry adopted High-$\kappa$ dielectrics, primarily Hafnium Dioxide ($\text{HfO}_2$, $\kappa \approx 25$). A thicker physical film of $\text{HfO}_2$ achieves the same gate capacitance as an ultrathin $\text{SiO}_2$ layer, quantified by Equivalent Oxide Thickness ($EOT$).</p>
                <ul>
                    <li><strong>Equivalent Oxide Thickness:</strong> $EOT = t_{\text{high-}\kappa} \times \left(\frac{\kappa_{\text{SiO}_2}}{\kappa_{\text{high-}\kappa}}\right)$.</li><li><strong>Tunneling Current Suppression:</strong> Direct tunneling decays exponentially with physical barrier thickness: $J_{\text{tunnel}} \propto e^{-2 \alpha t}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$EOT = t_{\text{diel}} \times \frac{3.9}{\kappa_{\text{diel}}}, \quad C_{\text{ox}} = \frac{\kappa_{\text{diel}} \epsilon_0}{t_{\text{diel}}} = \frac{3.9 \epsilon_0}{EOT}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Low-$\kappa$ Dielectrics & Interconnect RC Delay</h3>
                <p>While gate oxides require high $\kappa$ to maximize drive current, the insulating dielectrics between copper interconnect metal wires (intermetal dielectrics, IMD) require ultra-low dielectric constant ($\text{Low-}\kappa$, $\kappa &lt; 2.5$) to minimize parasitic capacitance and signal propagation delay ($RC$).</p>
                <p>Engineers synthesize porous carbon-doped silicon oxides (SiCOH). Introducing nanoscale voids (air has $\kappa = 1.0$) lowers the effective dielectric constant, but severely degrades mechanical hardness and introduces vulnerability to plasma damage during chemical mechanical planarization (CMP).</p>
                <ul>
                    <li><strong>Interconnect Delay:</strong> $\tau_{\text{RC}} \approx R_{\text{wire}} C_{\text{wire}} \propto \rho_{\text{Cu}} \kappa_{\text{IMD}}$.</li><li><strong>Porous SiCOH:</strong> Carbon-doped organosilicate glass with engineered 1–2 nm pores.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa_{\text{eff}} \approx \kappa_{\text{matrix}} (1 - P) + \kappa_{\text{pore}} P \quad (P = \text{Porosity Fraction})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">High-$\kappa$ EOT & Tunneling Leakage Lab</div>
            <div class="lab-subtitle">Calculate Equivalent Oxide Thickness (EOT) and direct quantum tunneling suppression comparing $\text{SiO}_2$ to $\text{HfO}_2$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HfO2 Physical Thickness ($t$ nm)</span><span class="ctrl-val" id="phys_thick_l5_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="phys_thick_l5" min="1.5" max="6.0" step="0.5" value="3.0" oninput="document.getElementById('phys_thick_l5_val').innerText = this.value + ''; updateLab_materialscience_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dielectric Constant ($\kappa$)</span><span class="ctrl-val" id="kappa_val_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="kappa_val_l5" min="15" max="30" step="1" value="25" oninput="document.getElementById('kappa_val_l5_val').innerText = this.value + ''; updateLab_materialscience_5();">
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
                <div class="ro-label">Equivalent Oxide Thickness (EOT)</div>
                <div class="ro-val" id="eot_out_l5">0.47 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Tunneling Current Reduction</div>
                <div class="ro-val" id="tunnel_red_l5">10,000× lower leakage</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l5_q1">
            <div class="quiz-q-text">Why is Atomic Layer Deposition (ALD) capable of achieving perfect 100% conformal coverage over deep 3D FinFET and GAA trenches?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q1', 0)">A) It uses self-limiting chemical surface reactions that deposit precisely one monolayer at a time regardless of geometry</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q1', 1)">B) It uses high-pressure water jets</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q1', 2)">C) It sprays molten metal from an ink-jet nozzle</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q1', 3)">D) It requires zero chemical reactions</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l5_q2">
            <div class="quiz-q-text">What is the primary motivation for replacing $\text{SiO}_2$ with High-$\kappa$ $\text{HfO}_2$ in modern gate stacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q2', 0)">A) Allows a physically thicker dielectric to eliminate quantum tunneling leakage while maintaining high gate capacitance</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q2', 1)">B) Lowers the manufacturing cost of silicon</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q2', 2)">C) Makes the chip transparent to visible light</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q2', 3)">D) Allows the chip to run without a power supply</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l5_q3">
            <div class="quiz-q-text">Why are ultra-low-$\kappa$ dielectrics ($\kappa &lt; 2.5$) used between copper interconnect wires?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q3', 0)">A) To reduce parasitic wire capacitance and minimize interconnect RC propagation delay</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q3', 1)">B) To increase the heat capacity of the wires</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q3', 2)">C) To conduct electrical signals across transistors</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l5_q3', 3)">D) To make the chip heavier</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Atomic Layer Deposition & Advanced Dielectrics Architect</h4>
            <p>Conferred for mastery of ALD surface kinetics, High-$\kappa$ EOT scaling, direct tunneling mitigation, and porous Low-$\kappa$ interconnect integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: WIDE BANDGAP & 2D MONOLAYER NANOMATERIALS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Wide Bandgap & 2D Monolayer Nanomaterials</div>
            <div class="level-subtitle">Silicon Carbide (SiC), Gallium Nitride (GaN), Graphene, Transition Metal Dichalcogenides ($\text{MoS}_2$, $\text{WS}_2$), and 2D CFETs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Wide Bandgap Semiconductors: GaN and SiC</h3>
                <p>Silicon's narrow bandgap ($1.12 \text{ eV}$) limits its breakdown electric field ($E_{\text{crit}} \approx 0.3 \text{ MV/cm}$), making it inefficient for high-voltage automotive inverters and RF power amplifiers. Wide Bandgap (WBG) semiconductors like Silicon Carbide ($4\text{H-SiC}$, $E_g = 3.26 \text{ eV}$) and Gallium Nitride (GaN, $E_g = 3.4 \text{ eV}$) feature breakdown fields exceeding $3 \text{ MV/cm}$.</p>
                <p>In GaN High Electron Mobility Transistors (HEMTs), spontaneous and piezoelectric polarization at the $\text{AlGaN}/\text{GaN}$ heterojunction forms a Two-Dimensional Electron Gas (2DEG) with sheet carrier densities exceeding $10^{13} \text{ cm}^{-2}$ and mobilities $&gt;2,000 \text{ cm}^2/\text{V}\cdot\text{s}$ without intentional doping.</p>
                <ul>
                    <li><strong>Baliga Figure of Merit (BFOM):</strong> $\text{BFOM} = \epsilon \mu E_{\text{crit}}^3$ (quantifies low-loss conduction at high voltage).</li><li><strong>2DEG Channel:</strong> High-mobility conduction layer formed by polar heterojunction polarization charges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BFOM} = \epsilon_s \mu E_{\text{crit}}^3 \implies \text{BFOM}_{\text{GaN}} \approx 800 \times \text{BFOM}_{\text{Si}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Transition Metal Dichalcogenides ($\text{MoS}_2$, $\text{WS}_2$)</h3>
                <p>As silicon nanosheets scale below 3 nm thickness, severe quantum confinement and surface roughness scattering degrade carrier mobility to near zero. Two-Dimensional (2D) Transition Metal Dichalcogenides (TMDs) provide atomic perfection: a single molecular layer of Molybdenum Disulfide ($\text{MoS}_2$) is exactly 3 atoms thick ($0.65 \text{ nm}$) with zero dangling bonds.</p>
                <p>Monolayer $\text{MoS}_2$ transitions from an indirect bandgap in bulk ($1.2 \text{ eV}$) to a direct bandgap of $1.8 \text{ eV}$ in monolayer form, providing high on/off current ratios ($&gt;10^8$) and immunity to short-channel effects down to 1 nm gate lengths.</p>
                <ul>
                    <li><strong>van der Waals Bonding:</strong> Strong in-plane covalent bonds combined with weak interlayer van der Waals bonding.</li><li><strong>Sub-1nm Gate Control:</strong> Atomic monolayer thickness enables ideal electrostatic gate control without drain-induced barrier lowering (DIBL).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{channel}}(\text{MoS}_2) = 0.65\text{ nm}, \quad E_g^{\text{monolayer}} \approx 1.8\text{ eV} \quad (\text{Direct})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>2D Heterostructures & CFET Integration</h3>
                <p>By stacking different 2D layers like molecular playing cards (van der Waals heterostructures), engineers combine N-type $\text{MoS}_2$ nanosheets with P-type $\text{WSe}_2$ nanosheets to construct 3D Complementary FET (CFET) logic stacks.</p>
                <p>A critical challenge is contact resistance ($R_c$) at metal-2D interfaces caused by Fermi-level pinning. Semimetallic bismuth (Bi) or antimony (Sb) contacts with zero work-function mismatch achieve ultra-low contact resistance ($R_c &lt; 100 \ \Omega \cdot \mu\text{m}$), unlocking the ultimate scaling frontier of Moores Law.</p>
                <ul>
                    <li><strong>Fermi-Level Pinning:</strong> Interface states that clamp the barrier height regardless of contact metal work function.</li><li><strong>Semimetallic Contacts:</strong> Using Bi or Sb contacts to induce gap states that achieve ohmic carrier injection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{total}} = 2 R_c + \frac{L}{W} R_{\text{sheet}} \quad (R_c < 100\ \Omega\cdot\mu\text{m})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Baliga Figure of Merit & Power Loss Simulator</div>
            <div class="lab-subtitle">Compare specific on-resistance $R_{\text{on,sp}}$ across Silicon, 4H-SiC, and GaN for high-voltage power applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Required Breakdown Voltage ($V_{\text{BR}}$)</span><span class="ctrl-val" id="breakdown_v_l6_val">1200</span></div>
                    <input type="range" class="ctrl-slider" id="breakdown_v_l6" min="600" max="3300" step="300" value="1200" oninput="document.getElementById('breakdown_v_l6_val').innerText = this.value + ''; updateLab_materialscience_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Material Technology</span><span class="ctrl-val" id="mat_select_l6_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="mat_select_l6" min="0" max="2" step="1" value="2" oninput="document.getElementById('mat_select_l6_val').innerText = this.value + ''; updateLab_materialscience_6();">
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
                <div class="ro-label">Specific On-Resistance ($R_{\text{on}}$)</div>
                <div class="ro-val" id="on_res_out_l6">1.25 mΩ·cm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conduction Loss vs Silicon</div>
                <div class="ro-val" id="eff_gain_l6">120× lower conduction loss</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l6_q1">
            <div class="quiz-q-text">Why is the 2D Electron Gas (2DEG) formed in AlGaN/GaN HEMTs able to achieve ultra-high electron mobility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q1', 0)">A) It is formed via spontaneous and piezoelectric polarization without intentional dopant atoms, eliminating ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q1', 1)">B) It is frozen to absolute zero</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q1', 2)">C) It is coated in diamond</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q1', 3)">D) It has zero electrical resistance like a superconductor</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l6_q2">
            <div class="quiz-q-text">What unique advantage does monolayer $\text{MoS}_2$ offer over ultra-thin silicon for sub-2nm gate-length transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q2', 0)">A) Atomic thickness (0.65 nm) and pristine van der Waals surfaces with zero dangling bonds eliminate surface roughness scattering and DIBL</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q2', 1)">B) It is radioactive</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q2', 2)">C) It can only be seen through a microscope</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q2', 3)">D) It is an insulator at all temperatures</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l6_q3">
            <div class="quiz-q-text">What is the Baliga Figure of Merit (BFOM) primarily used to quantify?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q3', 0)">A) The power efficiency and low conduction resistance of semiconductors at high breakdown voltages</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q3', 1)">B) The speed of light in a crystal</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q3', 2)">C) The hardness of a sapphire window</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l6_q3', 3)">D) The cost of a silicon ingot</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Wide Bandgap & 2D Nanomaterials Scientist</h4>
            <p>Conferred for groundbreaking research in GaN/SiC power heterostructures, 2DEG transport, 2D monolayer TMD synthesis, and van der Waals CFET architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: QUANTUM MATERIALS & ATOMIC PRECISION ENGINEERING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Quantum Materials & Atomic Precision Engineering</div>
            <div class="level-subtitle">Topological insulators, Dirac cones, spin-orbit torque (SOT-MRAM), Majorana fermions, and single-atom dopant placement.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Topological Insulators & Dirac Surface States</h3>
                <p>Topological insulators represent an exotic state of matter: their bulk interior is an electrical insulator with a finite energy bandgap, but their 2D boundary surfaces host gapless, topologically protected conducting states governed by the relativistic Dirac equation.</p>
                <p>Due to strong Spin-Orbit Coupling (SOC), these surface states exhibit Spin-Momentum Locking: an electron moving forward must have spin UP, and moving backward requires spin DOWN. Backscattering off non-magnetic impurities is strictly forbidden by time-reversal symmetry ($T^2 = -1$), enabling dissipationless electronic transport.</p>
                <ul>
                    <li><strong>Spin-Momentum Locking:</strong> Electron spin is perpendicularly locked to its linear crystal momentum $\mathbf{k}$.</li><li><strong>$Z_2$ Topological Invariant:</strong> Bulk topological invariant that guarantees the existence of conducting edge states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{H}_{\text{surface}} = \hbar v_F (\boldsymbol{\sigma} \times \mathbf{k}) \cdot \hat{\mathbf{z}} = \hbar v_F (\sigma_x k_y - \sigma_y k_x)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Spintronics & Spin-Orbit Torque (SOT-MRAM)</h3>
                <p>Traditional computers move electric charge, dissipating massive dynamic and leakage power. Spintronics exploits the intrinsic angular momentum (spin) of the electron to store and process digital information without bulk charge flow.</p>
                <p>In Spin-Orbit Torque Magnetic RAM (SOT-MRAM), an in-plane charge current through a heavy metal (Platinum, Tungsten) generates a transverse pure spin current via the Spin Hall Effect. This spin current exerts torque on an adjacent magnetic tunnel junction (MTJ), switching its magnetic orientation in picoseconds with virtually unlimited write endurance.</p>
                <ul>
                    <li><strong>Spin Hall Angle ($\theta_{\text{SH}}$):</strong> Efficiency of converting charge current density into transverse spin current density.</li><li><strong>Tunnel Magnetoresistance (TMR):</strong> $\text{TMR} = \frac{R_{\text{AP}} - R_{\text{P}}}{R_{\text{P}}} = \frac{2 P_1 P_2}{1 - P_1 P_2}$ across an MgO barrier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{J}_s = \theta_{\text{SH}} \frac{\hbar}{2e} (\mathbf{J}_c \times \boldsymbol{\sigma})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Atomic Precision Fabrication & Majorana Quasiparticles</h3>
                <p>At the atomic frontier, scanning tunneling microscopy (STM) hydrogen-deposition lithography allows engineers to place single Phosphorus donor atoms into a silicon lattice with sub-nanometer, single-atomic-site precision to create single-atom transistors and silicon quantum dot qubits.</p>
                <p>By coupling topological superconductors to semiconductor nanowires, physicists engineer Majorana zero modes—exotic quasiparticles that are their own antiparticles ($\gamma = \gamma^\dagger$). Braiding these non-Abelian anyons in space-time forms the foundation of fault-tolerant topological quantum computation.</p>
                <ul>
                    <li><strong>Hydrogen Resist Lithography:</strong> Desorbing single H atoms using STM tip pulses to pattern atom-scale phosphorus dopants.</li><li><strong>Non-Abelian Anyon Braiding:</strong> Quantum gate operations protected by topological global geometry rather than local quantum states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma_i = \gamma_i^\dagger, \quad \{\gamma_i, \gamma_j\} = 2\delta_{ij} \quad (\text{Majorana Algebra})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Spin Hall Current & SOT-MRAM Switching Lab</div>
            <div class="lab-subtitle">Calculate transverse spin current density and switching speed across heavy-metal spin-orbit torque channels.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Charge Current Density ($J_c \times 10^7 \text{ A/cm}^2$)</span><span class="ctrl-val" id="charge_j_l7_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="charge_j_l7" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('charge_j_l7_val').innerText = this.value + ''; updateLab_materialscience_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spin Hall Angle ($\theta_{\text{SH}}$)</span><span class="ctrl-val" id="sha_theta_l7_val">0.35</span></div>
                    <input type="range" class="ctrl-slider" id="sha_theta_l7" min="0.1" max="0.6" step="0.05" value="0.35" oninput="document.getElementById('sha_theta_l7_val').innerText = this.value + ''; updateLab_materialscience_7();">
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
                <div class="ro-label">Transverse Spin Current ($J_s$)</div>
                <div class="ro-val" id="spin_js_l7">7.00 × 10⁶ ℏ/2e A/cm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Magnetic Switching Latency</div>
                <div class="ro-val" id="switch_time_l7">0.45 ns (Sub-nanosecond)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l7_q1">
            <div class="quiz-q-text">What unique physical property prevents backscattering of electrons on the surface states of a 3D Topological Insulator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q1', 0)">A) Spin-momentum locking protected by time-reversal symmetry ($T^2 = -1$)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q1', 1)">B) A protective layer of diamond film</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q1', 2)">C) The absence of electrons in the material</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q1', 3)">D) Electrostatic repulsion between identical atoms</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l7_q2">
            <div class="quiz-q-text">How does Spin-Orbit Torque (SOT-MRAM) switch magnetic memory states faster and more reliably than legacy STT-MRAM?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q2', 0)">A) Write current flows through an adjacent heavy metal layer rather than passing directly through the delicate MgO tunnel barrier</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q2', 1)">B) It uses magnetic tape that rewinds automatically</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q2', 2)">C) It heats the entire chip to 500°C during every write</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q2', 3)">D) It uses vacuum tubes instead of transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-materialscience_l7_q3">
            <div class="quiz-q-text">What mathematical property characterizes Majorana zero modes for topological quantum computing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q3', 0)">A) They are equal to their own creation and annihilation operators ($\gamma = \gamma^\dagger$)</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q3', 1)">B) They carry a positive charge of $+2e$</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q3', 2)">C) They can only exist at the speed of light</button>                <button class="quiz-option" onclick="checkQuiz('materialscience_l7_q3', 3)">D) They have an infinite mass</button>
            </div>
            <div class="quiz-explanation" id="exp-materialscience_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Materials Physics & Atomic Synthesis Fellow</h4>
            <p>Conferred for lifetime visionary leadership in electronic materials: from diamond-cubic silicon crystallography to wide-bandgap GaN/SiC heterostructures, monolayer 2D CFET channels, and topologically protected spintronic computing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmse7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Materials Physics & Atomic Synthesis Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MSE-L1-00000000-VERIFIED</div>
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
    "materialscience_l1_q1": {
        "correct": 0,
        "exp": "Silicon is a Group 14 element with 4 valence electrons, allowing it to form 4 covalent bonds in a diamond-cubic lattice."
    },
    "materialscience_l1_q2": {
        "correct": 0,
        "exp": "Semiconductors can be modulated between insulating and conducting states using electric fields, dopants, or optical photons."
    },
    "materialscience_l1_q3": {
        "correct": 0,
        "exp": "In single-crystal ingots (pulled via Czochralski growth), the atomic lattice is uniform and continuous throughout the entire bulk."
    },
    "materialscience_l2_q1": {
        "correct": 0,
        "exp": "Silicon crystallizes in the diamond cubic lattice, which consists of two FCC sublattices offset by $(a/4, a/4, a/4)$."
    },
    "materialscience_l2_q2": {
        "correct": 0,
        "exp": "For cubic crystals, orthogonal geometry yields $d_{hkl} = a / \\sqrt{h^2 + k^2 + l^2}$."
    },
    "materialscience_l2_q3": {
        "correct": 0,
        "exp": "The (111) plane has highest atomic packing density and bond strength, acting as an etch-stop relative to (100) planes."
    },
    "materialscience_l3_q1": {
        "correct": 0,
        "exp": "Silicon's conduction band minimum does not align in $k$-space with its valence band maximum, requiring a phonon for momentum conservation during radiative recombination."
    },
    "materialscience_l3_q2": {
        "correct": 0,
        "exp": "The mass action law dictates that the product of free electrons and holes is invariant at a given temperature: $n p = n_i^2$."
    },
    "materialscience_l3_q3": {
        "correct": 0,
        "exp": "Boron has 3 valence electrons; replacing a 4-valent silicon atom creates a vacant bonding state (a hole)."
    },
    "materialscience_l4_q1": {
        "correct": 0,
        "exp": "RTA uses brief high-temperature pulses (seconds to milliseconds) to restore crystal lattice order and substitute dopants into lattice sites while preventing unwanted diffusion."
    },
    "materialscience_l4_q2": {
        "correct": 0,
        "exp": "Channelling occurs when incident ions align with major crystallographic axes, avoiding atomic collisions and penetrating far deeper than expected."
    },
    "materialscience_l4_q3": {
        "correct": 0,
        "exp": "Fick's First Law states that flux is directly proportional to the negative spatial gradient of concentration: $J = -D \\frac{\\partial C}{\\partial x}$."
    },
    "materialscience_l5_q1": {
        "correct": 0,
        "exp": "ALD's self-terminating half-reactions guarantee that once every surface site is chemisorbed, the reaction halts until the next precursor pulse."
    },
    "materialscience_l5_q2": {
        "correct": 0,
        "exp": "A high-$\\kappa$ material provides identical capacitive coupling (low EOT) with a much thicker physical film, reducing direct tunneling current by orders of magnitude."
    },
    "materialscience_l5_q3": {
        "correct": 0,
        "exp": "Lowering the dielectric constant of intermetal dielectrics reduces line-to-line capacitance, drastically lowering wire RC propagation delay and cross-talk."
    },
    "materialscience_l6_q1": {
        "correct": 0,
        "exp": "The 2DEG forms through polarization mismatch rather than donor doping, removing the Coulomb scattering caused by ionized dopant atoms."
    },
    "materialscience_l6_q2": {
        "correct": 0,
        "exp": "Monolayer TMDs provide an atom-thick channel with no out-of-plane dangling bonds, ensuring electrostatic gate control down to physical sub-nanometer lengths."
    },
    "materialscience_l6_q3": {
        "correct": 0,
        "exp": "BFOM ($\\epsilon \\mu E_{\\text{crit}}^3$) measures the theoretical minimum specific on-resistance of a power drift region for a given breakdown voltage."
    },
    "materialscience_l7_q1": {
        "correct": 0,
        "exp": "Because spin is locked perpendicular to momentum, an electron cannot backscatter ($k \\to -k$) without flipping spin, which is forbidden by time-reversal symmetry in the absence of magnetic fields."
    },
    "materialscience_l7_q2": {
        "correct": 0,
        "exp": "In SOT-MRAM, the write current passes along a heavy metal line, exerting torque without running damaging write currents directly through the thin MgO tunnel junction dielectric."
    },
    "materialscience_l7_q3": {
        "correct": 0,
        "exp": "Majorana quasiparticles are self-conjugate fermions ($\\gamma_i = \\gamma_i^\\dagger$) obeying non-Abelian exchange statistics under geometric braiding."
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
        "title": "Junior Materials Science Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in atomic structures, valence bonding, conductor/semiconductor classifications, and single-crystal lattices."
    },
    "2": {
        "title": "Crystallography & Miller Indices Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in unit cell geometry, diamond cubic lattices, Miller indices $(hkl)$, and anisotropic crystal etching."
    },
    "3": {
        "title": "Electronic Band Theory & Semiconductor Physics Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of energy bandgaps, direct/indirect momentum conservation, Fermi-Dirac statistics, and extrinsic dopant physics."
    },
    "4": {
        "title": "Semiconductor Defect & Ion Implantation Engineer",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in crystal dislocation kinetics, Fickian diffusion models, ion implantation profiles, and rapid thermal activation."
    },
    "5": {
        "title": "Atomic Layer Deposition & Advanced Dielectrics Architect",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of ALD surface kinetics, High-$\\kappa$ EOT scaling, direct tunneling mitigation, and porous Low-$\\kappa$ interconnect integration."
    },
    "6": {
        "title": "Wide Bandgap & 2D Nanomaterials Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for groundbreaking research in GaN/SiC power heterostructures, 2DEG transport, 2D monolayer TMD synthesis, and van der Waals CFET architectures."
    },
    "7": {
        "title": "Distinguished Materials Physics & Atomic Synthesis Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in electronic materials: from diamond-cubic silicon crystallography to wide-bandgap GaN/SiC heterostructures, monolayer 2D CFET channels, and topologically protected spintronic computing."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmse' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MSE-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_materialscience_1() {

                        const m = parseFloat(document.getElementById('mat_type_l1').value);
                        const t = parseFloat(document.getElementById('temp_k_l1').value);
                        let name = '';
                        let cond = '';
                        if (m === 0) {
                            name = 'Copper (Conductor)';
                            cond = (6.0e7 * (300 / t)).toExponential(2) + ' S/m';
                        } else if (m === 1) {
                            name = 'Silicon (Semiconductor)';
                            // Exponential thermal carrier generation
                            const s = 1.5e-3 * Math.exp((t - 300) / 40);
                            cond = s.toExponential(2) + ' S/m';
                        } else {
                            name = 'Silicon Dioxide (Insulator)';
                            cond = '1.00e-14 S/m';
                        }
                        document.getElementById('mat_name_l1').textContent = name;
                        document.getElementById('cond_out_l1').textContent = cond;
                    
}
function updateLab_materialscience_2() {

                        const h = parseFloat(document.getElementById('miller_h_l2').value);
                        const k = parseFloat(document.getElementById('miller_k_l2').value);
                        const l = parseFloat(document.getElementById('miller_l_l2').value);
                        const a = 5.431; // Angstroms for Si
                        const sum_sq = h*h + k*k + l*l;
                        let spacing = 'Undefined (000)';
                        if (sum_sq > 0) {
                            spacing = (a / Math.sqrt(sum_sq)).toFixed(3) + ' Å';
                        }
                        document.getElementById('plane_label_l2').textContent = '(' + h + k + l + ')';
                        document.getElementById('spacing_out_l2').textContent = spacing;
                    
}
function updateLab_materialscience_3() {

                        const log_nd = parseFloat(document.getElementById('doping_conc_l3').value);
                        const t = parseFloat(document.getElementById('temp_k_l3').value);
                        const kb = 8.617e-5; // eV/K
                        const ni = 1.0e10 * Math.pow(t / 300, 1.5);
                        const nd = Math.pow(10, log_nd);
                        const shift = (kb * t * Math.log(nd / ni)).toFixed(3);
                        document.getElementById('fermi_shift_l3').textContent = '+' + shift + ' eV';
                        document.getElementById('maj_carrier_l3').textContent = '1.0 × 10^' + log_nd + ' cm⁻³';
                    
}
function updateLab_materialscience_4() {

                        const dose = parseFloat(document.getElementById('dose_phi_l4').value) * 1e15;
                        const rp = parseFloat(document.getElementById('proj_rp_l4').value);
                        const straggle = (rp * 0.428).toFixed(1); // empirical straggle ratio
                        const straggle_cm = parseFloat(straggle) * 1e-7;
                        const c_peak = (dose / (Math.sqrt(2 * Math.PI) * straggle_cm)).toExponential(2);
                        document.getElementById('peak_conc_l4').textContent = c_peak + ' cm⁻³';
                        document.getElementById('straggle_out_l4').textContent = straggle + ' nm';
                    
}
function updateLab_materialscience_5() {

                        const t = parseFloat(document.getElementById('phys_thick_l5').value);
                        const k = parseFloat(document.getElementById('kappa_val_l5').value);
                        const eot = (t * (3.9 / k)).toFixed(2);
                        // Exponential tunneling factor vs 0.8nm SiO2
                        let red = '100× lower leakage';
                        if (t >= 3.5) red = '1,000,000× lower leakage';
                        else if (t >= 2.5) red = '10,000× lower leakage';
                        else if (t >= 2.0) red = '1,000× lower leakage';
                        document.getElementById('eot_out_l5').textContent = eot + ' nm';
                        document.getElementById('tunnel_red_l5').textContent = red;
                    
}
function updateLab_materialscience_6() {

                        const vbr = parseFloat(document.getElementById('breakdown_v_l6').value);
                        const m = parseFloat(document.getElementById('mat_select_l6').value);
                        // Ron,sp = 4 * Vbr^2 / BFOM
                        let ron = 0;
                        let comp = '';
                        if (m === 0) { // Si
                            ron = (4 * Math.pow(vbr, 2) / 1e7).toFixed(1);
                            comp = 'Baseline Silicon (1x)';
                            document.getElementById('on_res_out_l6').textContent = ron + ' mΩ·cm²';
                        } else if (m === 1) { // 4H-SiC
                            ron = (4 * Math.pow(vbr, 2) / (300 * 1e7)).toFixed(2);
                            comp = '40× lower conduction loss';
                            document.getElementById('on_res_out_l6').textContent = ron + ' mΩ·cm²';
                        } else { // GaN
                            ron = (4 * Math.pow(vbr, 2) / (850 * 1e7)).toFixed(3);
                            comp = '120× lower conduction loss';
                            document.getElementById('on_res_out_l6').textContent = ron + ' mΩ·cm²';
                        }
                        document.getElementById('eff_gain_l6').textContent = comp;
                    
}
function updateLab_materialscience_7() {

                        const jc = parseFloat(document.getElementById('charge_j_l7').value);
                        const theta = parseFloat(document.getElementById('sha_theta_l7').value);
                        const js = (jc * theta).toFixed(2);
                        const switch_ns = (0.35 / (parseFloat(js) * 0.15)).toFixed(2);
                        document.getElementById('spin_js_l7').textContent = js + ' × 10⁷ ℏ/2e A/cm²';
                        document.getElementById('switch_time_l7').textContent = switch_ns + ' ns (Ultrafast)';
                    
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
    updateLab_materialscience_1();
    updateLab_materialscience_2();
    updateLab_materialscience_3();
    updateLab_materialscience_4();
    updateLab_materialscience_5();
    updateLab_materialscience_6();
    updateLab_materialscience_7();
    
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
