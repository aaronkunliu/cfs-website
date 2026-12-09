<?php
// CFS Metrology
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Metrology | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Metrology: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The quantum measurement science, optical diffraction physics, and statistical analytics of semiconductor nanometrology: critical dimension scanning electron microscopy (CD-SEM), spectroscopic ellipsometry (Ψ, Δ), optical critical dimension (OCD) scatterometry with RCWA, high-throughput multi-beam e-beam defect inspection, HAADF-STEM atomic imaging, and hybrid run-to-run APC yield engineering for sub-2nm logic.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/metrology.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Metrology | CFS Masterclasses">
    <meta property="og:description" content="The quantum measurement science, optical diffraction physics, and statistical analytics of semiconductor nanometrology: critical dimension scanning electron microscopy (CD-SEM), spectroscopic ellipsometry (Ψ, Δ), optical critical dimension (OCD) scatterometry with RCWA, high-throughput multi-beam e-beam defect inspection, HAADF-STEM atomic imaging, and hybrid run-to-run APC yield engineering for sub-2nm logic.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/metrology.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/metrology.php" style="color: #76b900; font-weight: 700;">Metrology <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From CD-SEM & Spectroscopic Ellipsometry to Optical Scatterometry (OCD) & Defect Review
    </div>
    <h1>Metrology</h1>
    <p>The quantum measurement science, optical diffraction physics, and statistical analytics of semiconductor nanometrology: critical dimension scanning electron microscopy (CD-SEM), spectroscopic ellipsometry (Ψ, Δ), optical critical dimension (OCD) scatterometry with RCWA, high-throughput multi-beam e-beam defect inspection, HAADF-STEM atomic imaging, and hybrid run-to-run APC yield engineering for sub-2nm logic.</p>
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

<!-- LEVEL 1: THE NANO-DETECTIVES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Nano-Detectives</div>
            <div class="level-subtitle">Discover how scientists measure invisible structures smaller than light waves!</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>If You Can't Measure It, You Can't Make It</h3>
                <p>Imagine building a Lego tower where every brick is smaller than a virus. If one brick is off by just the width of a single atom, the entire tower will collapse! In chip manufacturing, this is why 'Metrology'—the science of measurement—is king.</p>
                <p>Before a wafer moves from etching to implantation or metallization, engineers must measure feature widths and layer thicknesses to verify everything matches the blueprint perfectly.</p>
                <ul>
                    <li><strong>Metrology:</strong> The rigorous science and engineering of nanometer measurement.</li><li><strong>Zero Guesswork:</strong> Every single nanometer must be verified before proceeding.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Blueprint Specification } (10.0\,\text{nm}) \pm 0.2\,\text{nm} \iff \text{Fabrication Verification}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Why Regular Microscopes Are Blind</h3>
                <p>Why can't engineers simply look through a standard optical microscope like in biology class? Because light waves are too fat! Visible light has a wavelength of about 500 nanometers.</p>
                <p>Trying to see a 5-nanometer transistor with visible light is like trying to feel the teeth of a tiny wristwatch gear while wearing giant boxing gloves! The light waves simply wash around the transistor without reflecting an image.</p>
                <ul>
                    <li><strong>Diffraction Limit:</strong> Visible light cannot resolve features smaller than $\approx 250\,\text{nm}$.</li><li><strong>Electron Beams:</strong> Using high-speed electrons with picometer wavelengths to see individual atoms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{light}} \approx 500\,\text{nm} \gg \text{Transistor Feature } (5\,\text{nm}) \implies \text{Optical Blindness}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Scanning with Electrons</h3>
                <p>To see nanometer details, fabs use Scanning Electron Microscopes (SEMs). Instead of light, a gun shoots a focused beam of electrons down at the wafer.</p>
                <p>When electrons hit the silicon, they knock out secondary electrons that fly into a detector. A computer counts these electrons to paint a crystal-clear, 3D picture of transistor lines on the monitor!</p>
                <ul>
                    <li><strong>Electron Gun:</strong> Emitting a fine beam of electrons accelerated by high voltage.</li><li><strong>Secondary Electrons:</strong> Low-energy electrons emitted from surface edges, highlighting sharp contours.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{de Broglie}} = \frac{h}{p} = \frac{h}{\sqrt{2 m_e q V_{\text{acc}}}} \approx 0.01-0.05\,\text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Electron de Broglie Wavelength & Resolution Calculator</div>
            <div class="lab-subtitle">Calculate the quantum de Broglie wavelength of electron beams under different accelerating voltages and compare against visible light.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Accelerating Voltage (V)</span><span class="ctrl-val" id="vacc_l1_val">1000V</span></div>
                    <input type="range" class="ctrl-slider" id="vacc_l1" min="200" max="5000" step="100" value="1000" oninput="document.getElementById('vacc_l1_val').innerText = this.value + 'V'; updateLab_metrology_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Objective Aperture Angle (mrad)</span><span class="ctrl-val" id="aperture_l1_val">15mrad</span></div>
                    <input type="range" class="ctrl-slider" id="aperture_l1" min="5" max="30" step="1" value="15" oninput="document.getElementById('aperture_l1_val').innerText = this.value + 'mrad'; updateLab_metrology_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Beam Spot Size (nm)</span><span class="ctrl-val" id="spot_size_l1_val">1.2nm</span></div>
                    <input type="range" class="ctrl-slider" id="spot_size_l1" min="0.5" max="5.0" step="0.1" value="1.2" oninput="document.getElementById('spot_size_l1_val').innerText = this.value + 'nm'; updateLab_metrology_1();">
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
                <div class="ro-label">Electron de Broglie Wavelength</div>
                <div class="ro-val" id="lambda_e_l1">-- pm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffraction Resolution Limit</div>
                <div class="ro-val" id="diff_limit_l1">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Equivalent Magnification</div>
                <div class="ro-val" id="mag_power_l1">-- x</div>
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
        <div class="quiz-q-wrap" id="q-met_q1_1">
            <div class="quiz-q-text">Why is semiconductor metrology essential throughout the fabrication process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q1_1', 0)">A) To weigh the wafer boxes before shipping to customers</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_1', 1)">B) To precisely measure nanometer feature sizes, film thicknesses, and overlay errors to verify conformance to circuit specifications</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_1', 2)">C) To change the color of the transistors</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_1', 3)">D) Metrology is only done once a year for inventory auditing</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q1_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q1_2">
            <div class="quiz-q-text">Why can standard optical microscopes using visible light NOT resolve modern 5nm transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q1_2', 0)">A) Visible light is too dark</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_2', 1)">B) Visible light has wavelengths (~500 nm) that are 100 times larger than the transistors, resulting in diffraction blur</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_2', 2)">C) Transistors reflect 100% of visible light back into space</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_2', 3)">D) Lenses melt when exposed to microchips</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q1_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q1_3">
            <div class="quiz-q-text">How does a Scanning Electron Microscope (SEM) form high-magnification images of silicon features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q1_3', 0)">A) By shining flashlight beams through tinted glass</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_3', 1)">B) By scanning a focused beam of high-speed electrons across the surface and detecting secondary electrons emitted from contours</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_3', 2)">C) By pressing ink stamps onto the wafer</button>                <button class="quiz-option" onclick="checkQuiz('met_q1_3', 3)">D) By listening to sound echoes</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q1_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: The Nano-Detectives Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CRITICAL DIMENSION (CD) & THE CD-SEM -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Critical Dimension (CD) & The CD-SEM</div>
            <div class="level-subtitle">Master the measurement of gate widths, electron beam edge detection, and beam damage mitigation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>What is Critical Dimension (CD)?</h3>
                <p>In every integrated circuit, there is one dimension that matters above all others: the smallest feature width that governs electrical performance. This is called the 'Critical Dimension' (CD), typically the physical gate length of the transistor.</p>
                <p>If the gate CD is 1 nanometer too wide, the transistor switches too slowly and the processor fails its speed clock target. If the CD is 1 nanometer too narrow, excessive leakage current drains the battery! CD must be controlled within $\pm 0.3\,\text{nm}$ across millions of transistors.</p>
                <ul>
                    <li><strong>Critical Dimension (CD):</strong> The minimum patterned feature width determining circuit performance.</li><li><strong>CD Uniformity (CDU):</strong> Statistical 3-sigma variation across the 300mm wafer ($3\sigma &lt; 0.5\,\text{nm}$).</li><li><strong>Electrical Correlation:</strong> Drive current $I_{\text{on}} \propto \frac{1}{\text{CD}}$ and leakage $I_{\text{off}} \propto \exp(-\text{CD})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CDU} = 3\sigma_{\text{CD}} \le 0.50\,\text{nm} \quad (\text{Cross-Wafer Specification})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The CD-SEM Edge Detection Algorithm</h3>
                <p>A specialized tool called the CD-SEM (Critical Dimension SEM) is the fab's workhorse. As its electron beam sweeps horizontally across a line, the detector records secondary electron intensity, creating a characteristic waveform with sharp 'edge peaks'.</p>
                <p>Why peaks at the edges? When electrons strike vertical sidewalls, more secondary electrons can escape into vacuum from the sharp corners than from flat floors. Edge detection algorithms (such as maximum slope or 50% threshold) determine the exact left and right line edges to calculate CD with picometer precision!</p>
                <ul>
                    <li><strong>Edge Blooming Effect:</strong> Enhanced secondary electron emission at steep sidewall edges.</li><li><strong>Threshold Algorithm:</strong> Locating the edge position at a fixed percentage (e.g. 50%) of the peak intensity.</li><li><strong>Automated Recipe Execution:</strong> Tool locates test targets and measures 500 sites across a wafer in minutes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CD} = x_{\text{right\_edge}} - x_{\text{left\_edge}} \quad (\text{Extracted from Peak Waveform})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Combating Electron Beam Shrinkage</h3>
                <p>Measuring photoresist patterns with an electron beam creates a tough dilemma: high-energy electrons break polymer bonds, causing the photoresist line to shrink during the very act of measurement! This is called 'e-beam shrinkage'.</p>
                <p>To prevent corrupting the features it measures, CD-SEMs use ultra-low landing energies (300 to 500 eV) and rapid scanning techniques that deposit minimum electron dose while still acquiring clear signal waveforms.</p>
                <ul>
                    <li><strong>Low Landing Energy:</strong> $V_{\text{landing}} \approx 300-500\,\text{eV}$ minimizing penetration depth.</li><li><strong>Dose Budget:</strong> Restricting total electron exposure to $&lt; 10\,\text{electrons/\AA}^2$.</li><li><strong>Shrinkage Compensation:</strong> Mathematical regression correcting for measured dimension changes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\text{CD}_{\text{shrink}} = \Delta\text{CD}_{\infty}\left(1 - \exp\left(-\frac{\text{Dose}}{D_0}\right)\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">CD-SEM Secondary Electron Waveform & Edge Extraction Lab</div>
            <div class="lab-subtitle">Simulate the line-scan secondary electron waveform across a gate line and calculate CD using the 50% threshold algorithm.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>True Feature Physical CD (nm)</span><span class="ctrl-val" id="true_cd_l2_val">22nm</span></div>
                    <input type="range" class="ctrl-slider" id="true_cd_l2" min="10" max="50" step="1" value="22" oninput="document.getElementById('true_cd_l2_val').innerText = this.value + 'nm'; updateLab_metrology_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>SEM Beam Probe Size (nm)</span><span class="ctrl-val" id="beam_spot_l2_val">2.0nm</span></div>
                    <input type="range" class="ctrl-slider" id="beam_spot_l2" min="1.0" max="4.0" step="0.5" value="2.0" oninput="document.getElementById('beam_spot_l2_val').innerText = this.value + 'nm'; updateLab_metrology_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Edge Threshold Criterion (%)</span><span class="ctrl-val" id="threshold_l2_val">50%</span></div>
                    <input type="range" class="ctrl-slider" id="threshold_l2" min="30" max="70" step="5" value="50" oninput="document.getElementById('threshold_l2_val').innerText = this.value + '%'; updateLab_metrology_2();">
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
                <div class="ro-label">Extracted Measured CD</div>
                <div class="ro-val" id="meas_cd_l2">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Measurement Offset / Bias</div>
                <div class="ro-val" id="cd_bias_l2">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Waveform Signal-to-Noise</div>
                <div class="ro-val" id="snr_val_l2">-- dB</div>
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
        <div class="quiz-q-wrap" id="q-met_q2_1">
            <div class="quiz-q-text">What is meant by 'Critical Dimension' (CD) in semiconductor logic processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q2_1', 0)">A) The total weight of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_1', 1)">B) The key minimum patterned feature width (such as transistor gate length) that dictates electrical switching speed and power</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_1', 2)">C) The diameter of the wafer notch</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_1', 3)">D) The thickness of the cardboard shipping container</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q2_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q2_2">
            <div class="quiz-q-text">Why does secondary electron emission peak sharply at pattern edges in a CD-SEM line scan?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q2_2', 0)">A) The pattern edges are made of solid gold</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_2', 1)">B) At steep edges and corners, secondary electrons have a much shorter distance to travel to reach the vacuum surface and escape into the detector</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_2', 2)">C) Edges are heated by lasers to glow brightly</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_2', 3)">D) Edges attract electrons magnetically</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q2_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q2_3">
            <div class="quiz-q-text">What phenomenon occurs when delicate organic photoresist patterns are repeatedly measured with high-energy electron beams?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q2_3', 0)">A) Secondary electron scattering causes localized thermal expansion of the underlying oxide</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_3', 1)">B) E-beam shrinkage: electron irradiation cleaves polymer bonds and volatilizes mass, causing the line width to shrink during measurement</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_3', 2)">C) High electrostatic surface charge repels primary electrons, causing beam defocus blur</button>                <button class="quiz-option" onclick="checkQuiz('met_q2_3', 3)">D) Contaminant hydrocarbon cracking in the chamber forms a thick graphitic deposit over the pattern</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q2_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Critical Dimension (CD) & The CD-SEM Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SPECTROSCOPIC ELLIPSOMETRY & THIN-FILM OPTICS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Spectroscopic Ellipsometry & Thin-Film Optics</div>
            <div class="level-subtitle">Deconstruct polarized light reflection, determine complex refractive indices ($n, k$), and measure angstrom films.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Polarized Light & The Ellipsometric Parameters (Ψ, Δ)</h3>
                <p>Thin dielectric films (such as gate oxides, nitride spacers, and ARC coatings) cannot be measured by SEM without slicing the wafer in half. Instead, fabs use Spectroscopic Ellipsometry (SE), a non-destructive optical technique with sub-Angstrom precision.</p>
                <p>Linearly polarized light is bounced off the wafer at an oblique angle (e.g. 70°). Reflection from the film surfaces changes the light from linear to elliptical polarization. The ellipsometer measures two fundamental angles: Psi ($\Psi$), the change in amplitude ratio, and Delta ($\Delta$), the phase difference between p- and s-polarizations.</p>
                <ul>
                    <li><strong>Amplitude Ratio ($\tan\Psi$):</strong> Ratio of p-polarized to s-polarized reflection coefficients $|r_p| / |r_s|$.</li><li><strong>Phase Shift ($\Delta$):</strong> Phase difference $\delta_p - \delta_s$ between orthogonal electric field vectors.</li><li><strong>Sub-Angstrom Sensitivity:</strong> $\Delta$ changes by several degrees for every 0.1 nm change in oxide thickness!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho = \frac{r_p}{r_s} = \tan(\Psi) \cdot e^{i \Delta} \quad (\text{Fundamental Ellipsometry Equation})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Complex Refractive Index: n and k</h3>
                <p>Every material interacts with electromagnetic radiation through its complex refractive index: $\tilde{n} = n + i k$, where $n$ is the refractive index (phase velocity) and $k$ is the extinction coefficient (optical absorption).</p>
                <p>In transparent dielectrics ($SiO_2, Al_2O_3$), $k = 0$ across the visible spectrum, governed by the Cauchy dispersion model. In absorbing materials (amorphous carbon, polysilicon, metals), $k &gt; 0$, requiring oscillator models (Tauc-Lorentz or Forouhi-Bloomer) to fit both thickness and material composition simultaneously.</p>
                <ul>
                    <li><strong>Cauchy Dispersion:</strong> $n(\lambda) = A + \frac{B}{\lambda^2} + \frac{C}{\lambda^4}$, used for transparent dielectric films.</li><li><strong>Extinction Coefficient ($k$):</strong> Governs optical absorption $\alpha = \frac{4\pi k}{\lambda}$.</li><li><strong>Multi-Layer Stacks:</strong> Resolving up to 10 stacked layers simultaneously using broadband spectra (190 nm to 1,700 nm).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tilde{n}(\lambda) = n(\lambda) + i k(\lambda), \quad I(z) = I_0 \cdot \exp\left(-\frac{4\pi k}{\lambda} z\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Statistical Process Control (SPC) & Cpk Analytics</h3>
                <p>In high-volume manufacturing, metrology feeds directly into Statistical Process Control (SPC). Fab engineers track thousands of measurements in real time on control charts to detect process drifts before defects occur.</p>
                <p>The ultimate benchmark of process capability is the $C_{pk}$ index, which quantifies how well the process distribution fits within upper and lower specification limits (USL/LSL). A world-class foundry requires $C_{pk} \ge 1.67$ ($5\sigma$ quality), meaning fewer than 1 defect per million operations!</p>
                <ul>
                    <li><strong>Process Capability ($C_{pk}$):</strong> $C_{pk} = \min\left(\frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma}\right)$.</li><li><strong>World-Class Target:</strong> $C_{pk} \ge 1.67 \implies \text{Defect Rate } &lt; 0.6\,\text{PPM}$.</li><li><strong>Western Electric Rules:</strong> Statistical trend detectors flagging tool drifts in real time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{pk} = \frac{\min(\text{USL} - \mu, \mu - \text{LSL})}{3\sigma} \ge 1.67 \quad (\text{Six-Sigma Foundry Standard})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Spectroscopic Ellipsometry Film Thickness & Cpk Solver</div>
            <div class="lab-subtitle">Calculate thin film thickness from phase shift Delta and evaluate fab line statistical capability (Cpk) against specification limits.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ellipsometric Phase Delta Δ (deg)</span><span class="ctrl-val" id="delta_deg_l3_val">145deg</span></div>
                    <input type="range" class="ctrl-slider" id="delta_deg_l3" min="100" max="179" step="1" value="145" oninput="document.getElementById('delta_deg_l3_val').innerText = this.value + 'deg'; updateLab_metrology_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Film Refractive Index n</span><span class="ctrl-val" id="refr_n_l3_val">1.46</span></div>
                    <input type="range" class="ctrl-slider" id="refr_n_l3" min="1.4" max="2.2" step="0.02" value="1.46" oninput="document.getElementById('refr_n_l3_val').innerText = this.value + ''; updateLab_metrology_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Standard Deviation σ (nm)</span><span class="ctrl-val" id="sigma_nm_l3_val">0.12nm</span></div>
                    <input type="range" class="ctrl-slider" id="sigma_nm_l3" min="0.05" max="0.5" step="0.02" value="0.12" oninput="document.getElementById('sigma_nm_l3_val').innerText = this.value + 'nm'; updateLab_metrology_3();">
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
                <div class="ro-label">Extracted Film Thickness</div>
                <div class="ro-val" id="thick_calc_l3">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability Index Cpk</div>
                <div class="ro-val" id="cpk_score_l3">--</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Manufacturing Status</div>
                <div class="ro-val" id="spc_status_l3">--</div>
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
        <div class="quiz-q-wrap" id="q-met_q3_1">
            <div class="quiz-q-text">What physical parameter does Spectroscopic Ellipsometry measure upon polarized light reflection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q3_1', 0)">A) The sound pitch of the reflected photons</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_1', 1)">B) The change in amplitude ratio (tan Psi) and phase difference (Delta) between p- and s-polarized light components</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_1', 2)">C) The weight of the reflected light beam</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_1', 3)">D) The nuclear magnetic resonance of the silicon atoms</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q3_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q3_2">
            <div class="quiz-q-text">In the complex refractive index ñ = n + ik, what does the extinction coefficient k represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q3_2', 0)">A) The electrical conductivity of the vacuum chamber</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_2', 1)">B) The optical absorption of the material at that wavelength</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_2', 2)">C) The mechanical hardness of the silicon crystal</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_2', 3)">D) The temperature of the light source</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q3_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q3_3">
            <div class="quiz-q-text">What Cpk score is required by premier semiconductor foundries to certify a process as 'World-Class Six-Sigma' capable?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q3_3', 0)">A) Cpk &gt;= 0.50</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_3', 1)">B) Cpk &gt;= 1.00</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_3', 2)">C) Cpk &gt;= 1.67</button>                <button class="quiz-option" onclick="checkQuiz('met_q3_3', 3)">D) Cpk must equal 0</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q3_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Spectroscopic Ellipsometry & Thin-Film Optics Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: OPTICAL SCATTEROMETRY (OCD) & OVERLAY METROLOGY -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Optical Scatterometry (OCD) & Overlay Metrology</div>
            <div class="level-subtitle">Decode diffraction signatures using Rigorous Coupled-Wave Analysis and solve the Edge Placement Error budget.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Optical Critical Dimension (OCD) Scatterometry</h3>
                <p>While CD-SEMs measure top-down widths, transistors are complex 3D structures with fin heights, sidewall angles, undercut profiles, and footing. Scanning every 3D profile with SEM would require cross-sectioning and destroying the wafer!</p>
                <p>Fabs invented Optical Critical Dimension (OCD) Scatterometry. Broadband polarized light illuminates periodic grating targets. The diffracted light signature contains rich optical information about the full 3D geometry. By solving Maxwell's equations using Rigorous Coupled-Wave Analysis (RCWA), OCD reconstructs top CD, middle CD, bottom CD, sidewall angle, and feature height simultaneously in milliseconds!</p>
                <ul>
                    <li><strong>Non-Destructive 3D Profiling:</strong> Full profile reconstruction without cross-section cutting.</li><li><strong>Rigorous Coupled-Wave Analysis (RCWA):</strong> Maxwell's equations solved in the spatial frequency domain.</li><li><strong>Mueller Matrix Polarimetry:</strong> 16-element matrix capturing cross-polarization and 3D asymmetries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla \times (\nabla \times \mathbf{E}) - k_0^2 \varepsilon_r(x, z) \mathbf{E} = 0 \quad (\text{RCWA Maxwell Solver})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Overlay Metrology: AIM vs Diffraction-Based Overlay (DBO)</h3>
                <p>Every chip consists of 60 to 80 patterned layers stacked on top of one another. If Layer 20 (contact vias) is misaligned with Layer 19 (gate electrodes) by more than 1.5 nanometers, circuits open or short circuit! Measuring this alignment is 'Overlay Metrology'.</p>
                <p>Fabs evolved from image-based overlay (AIM, box-in-box targets viewed optically) to Diffraction-Based Overlay (DBO). DBO shines laser beams onto overlapping periodic gratings; any overlay misalignment breaks optical symmetry, producing an asymmetry in the +1st and -1st diffraction orders directly proportional to nanometer displacement!</p>
                <ul>
                    <li><strong>Diffraction-Based Overlay (DBO):</strong> Measures optical intensity difference between $\pm 1\text{st}$ diffraction orders.</li><li><strong>Sub-Nanometer Precision:</strong> Overlay measurement uncertainty $\le 0.10\,\text{nm}$.</li><li><strong>High-Speed On-The-Fly:</strong> Measures hundreds of targets per wafer in under 20 seconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta I = I_{+1} - I_{-1} \propto \Delta x_{\text{overlay}} \implies \text{Overlay} = K \cdot \left(\frac{I_{+1} - I_{-1}}{I_{+1} + I_{-1}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Edge Placement Error (EPE) Vector Budget</h3>
                <p>In advanced nodes, device yield is no longer determined by lithography overlay alone. It is dictated by the total Edge Placement Error (EPE)—the absolute physical vector difference between intended and actual feature boundaries.</p>
                <p>EPE combines four independent error distributions: lithography CD variation ($\text{CDU}_{\text{litho}}$), etch bias variation ($\text{CDU}_{\text{etch}}$), overlay error ($\text{OVL}$), and Line Edge Roughness ($\text{LER}$). Balancing the EPE budget within $\le 2.0\,\text{nm}$ is the primary challenge of modern scaling.</p>
                <ul>
                    <li><strong>EPE Formula:</strong> $\text{EPE} = \frac{\Delta\text{CD}_{\text{litho}}}{2} + \frac{\Delta\text{CD}_{\text{etch}}}{2} + \text{Overlay} + \frac{\text{LWR}}{2}$.</li><li><strong>Self-Aligned Integration:</strong> SADP/SAQP and self-aligned contacts (SAC) eliminating overlay terms.</li><li><strong>Sub-3nm EPE Limit:</strong> Margin must remain strictly below half the dielectric spacer thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EPE}_{\text{total}} = \sqrt{\left(\frac{3\sigma_{\text{CD}}}{2}\right)^2 + (3\sigma_{\text{OVL}})^2 + \left(\frac{3\sigma_{\text{LWR}}}{2}\right)^2} \le \text{EPE}_{\text{budget}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">DBO Overlay Asymmetry & EPE Vector Budget Solver</div>
            <div class="lab-subtitle">Calculate physical overlay displacement from DBO diffraction asymmetry and evaluate the total Edge Placement Error (EPE) vector budget.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>+1st Diffraction Order Intensity</span><span class="ctrl-val" id="i_plus_l4_val">105a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="i_plus_l4" min="80" max="120" step="1" value="105" oninput="document.getElementById('i_plus_l4_val').innerText = this.value + 'a.u.'; updateLab_metrology_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>-1st Diffraction Order Intensity</span><span class="ctrl-val" id="i_minus_l4_val">95a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="i_minus_l4" min="80" max="120" step="1" value="95" oninput="document.getElementById('i_minus_l4_val').innerText = this.value + 'a.u.'; updateLab_metrology_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>3-Sigma CD Variation (nm)</span><span class="ctrl-val" id="cd_var_l4_val">1.2nm</span></div>
                    <input type="range" class="ctrl-slider" id="cd_var_l4" min="0.5" max="2.5" step="0.1" value="1.2" oninput="document.getElementById('cd_var_l4_val').innerText = this.value + 'nm'; updateLab_metrology_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Line Width Roughness LWR (nm)</span><span class="ctrl-val" id="lwr_l4_val">1.5nm</span></div>
                    <input type="range" class="ctrl-slider" id="lwr_l4" min="0.8" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('lwr_l4_val').innerText = this.value + 'nm'; updateLab_metrology_4();">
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
                <div class="ro-label">Calculated Overlay Shift</div>
                <div class="ro-val" id="ovl_disp_l4">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total 3-Sigma EPE Budget</div>
                <div class="ro-val" id="epe_total_l4">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Yield Margin (< 2.0 nm)</div>
                <div class="ro-val" id="epe_status_l4">--</div>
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
        <div class="quiz-q-wrap" id="q-met_q4_1">
            <div class="quiz-q-text">What primary advantage does Optical Critical Dimension (OCD) scatterometry offer over top-down CD-SEM?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q4_1', 0)">A) OCD is 100% free of charge</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_1', 1)">B) OCD uses polarized light diffraction and RCWA modeling to non-destructively extract full 3D profiles (height, sidewall angle, footing) without wafer damage</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_1', 2)">C) OCD physically cuts the wafer into microscopic slices</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_1', 3)">D) OCD measures the temperature of the wafer chuck</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q4_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q4_2">
            <div class="quiz-q-text">How does Diffraction-Based Overlay (DBO) determine nanometer layer misalignment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q4_2', 0)">A) By taking a color digital photograph of the chip</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_2', 1)">B) By measuring the intensity asymmetry between +1st and -1st diffraction orders reflected from overlapping grating targets</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_2', 2)">C) By measuring the electrical capacitance of the wafer box</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_2', 3)">D) By weighing the silicon before and after alignment</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q4_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q4_3">
            <div class="quiz-q-text">What is Edge Placement Error (EPE)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q4_3', 0)">A) The error made when placing the wafer onto the table</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_3', 1)">B) The total statistical vector error between nominal and printed feature edges, combining CD variation, overlay misalignment, and line roughness</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_3', 2)">C) A software error in the CAD drawing tool</button>                <button class="quiz-option" onclick="checkQuiz('met_q4_3', 3)">D) The distance from the edge of the wafer to the notch</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q4_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Optical Scatterometry (OCD) & Overlay Metrology Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TRANSMISSION ELECTRON MICROSCOPY (TEM/STEM) & HAADF Z-CONTRAST -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Transmission Electron Microscopy (TEM/STEM) & HAADF Z-Contrast</div>
            <div class="level-subtitle">Slice sub-30nm lamellae via Dual-Beam FIB and resolve atomic columns with aberration-corrected HAADF-STEM.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Dual-Beam FIB Lamella Preparation</h3>
                <p>When fab engineers need definitive physical proof of a sub-2nm gate stack, they must view the structure in a Transmission Electron Microscope (TEM). But electrons cannot penetrate a 775-micron thick silicon wafer—the sample must be thinned to less than 30 nanometers!</p>
                <p>This is achieved using a Dual-Beam FIB-SEM (Focused Ion Beam). A gallium ($Ga^+$) or argon/xenon plasma beam mills away silicon surrounding the target site, extracts a microscopic chunk with a nanomanipulator needle, and polishes it down to an ultra-thin 'lamella' just tens of atoms thick!</p>
                <ul>
                    <li><strong>FIB Milling:</strong> Focused $Ga^+$ or $Xe^+$ ion beam performing micro-machining with nanometer precision.</li><li><strong>Omniprobe Nanomanipulator:</strong> Microscopic tungsten needle picking and welding the sample to a TEM grid.</li><li><strong>Low-kV Polishing:</strong> Final $500\,\text{eV}$ ion polish removing amorphous surface damage layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lamella Thickness } t_{\text{sample}} \le 20-30\,\text{nm} \quad (\text{Electron Transparency Regime})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Aberration-Corrected STEM & HAADF Z-Contrast Imaging</h3>
                <p>In a Scanning Transmission Electron Microscope (STEM), a sub-Angstrom electron beam probe ($d_{\text{probe}} &lt; 0.08\,\text{nm}$) scans across the ultra-thin lamella. High-angle scattered electrons are collected by a High-Angle Annular Dark-Field (HAADF) detector.</p>
                <p>HAADF scattering is governed by Rutherford scattering at high angles ($&gt; 50\,\text{mrad}$). The image intensity is proportional to the square of the atomic number ($I \propto Z^{1.7-2.0}$). Heavy elements (like Hafnium $Z=72$ in gate dielectrics or Tungsten $Z=74$) glow brilliantly white, while silicon ($Z=14$) appears dark gray, resolving individual atomic columns!</p>
                <ul>
                    <li><strong>HAADF Z-Contrast:</strong> Intensity scales as $I \propto Z^2$, providing immediate elemental contrast.</li><li><strong>Spherical Aberration Corrector ($C_s$):</strong> Hexapole lens assemblies focusing electron probes below 0.5 Angstroms.</li><li><strong>Atomic Column Resolution:</strong> Directly visualizing oxygen vacancies and interfacial dipole layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{HAADF}} \propto \sigma_{\text{Rutherford}} \propto Z^{1.7-2.0} \quad (\text{Atomic Number Z-Contrast})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Atomic Elemental Mapping: EDS & EELS Spectroscopy</h3>
                <p>Seeing atoms is only half the battle; knowing which element is which requires analytical spectroscopy inside the TEM.</p>
                <p>Energy-Dispersive X-ray Spectroscopy (EDS) collects characteristic X-rays emitted when electrons fill core-level vacancies. Electron Energy-Loss Spectroscopy (EELS) measures the exact kinetic energy lost by transmitted electrons as they excite atomic inner-shell electrons, generating 2D chemical bonding maps with atomic spatial resolution!</p>
                <ul>
                    <li><strong>EDS Mapping:</strong> Simultaneous detection of all elements from Boron to Uranium.</li><li><strong>EELS Fine Structure:</strong> Resolving chemical oxidation states (e.g. $Ti^{3+}$ vs $Ti^{4+}$) and bandgap profiles.</li><li><strong>Fast Silicon Drift Detectors (SDD):</strong> Large solid-angle detectors capturing atomic maps in seconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta E_{\text{loss}} = E_0 - E_{\text{transmitted}} = E_{\text{binding}}(\text{Core Shell}) \quad (\text{EELS Core Loss})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">HAADF-STEM Z-Contrast Intensity & Lamella Thickness Simulator</div>
            <div class="lab-subtitle">Calculate Rutherford Z-contrast scattering intensity ratios for gate stack materials (Si, HfO2, W, TiN) as a function of lamella thickness.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lamella Sample Thickness (nm)</span><span class="ctrl-val" id="lamella_t_l5_val">25nm</span></div>
                    <input type="range" class="ctrl-slider" id="lamella_t_l5" min="10" max="60" step="5" value="25" oninput="document.getElementById('lamella_t_l5_val').innerText = this.value + 'nm'; updateLab_metrology_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>STEM Accelerating Voltage (kV)</span><span class="ctrl-val" id="beam_kv_l5_val">200kV</span></div>
                    <input type="range" class="ctrl-slider" id="beam_kv_l5" min="60" max="300" step="20" value="200" oninput="document.getElementById('beam_kv_l5_val').innerText = this.value + 'kV'; updateLab_metrology_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>HAADF Inner Collection Angle (mrad)</span><span class="ctrl-val" id="semiangle_l5_val">60mrad</span></div>
                    <input type="range" class="ctrl-slider" id="semiangle_l5" min="30" max="90" step="5" value="60" oninput="document.getElementById('semiangle_l5_val').innerText = this.value + 'mrad'; updateLab_metrology_5();">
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
                <div class="ro-label">HfO2 / Si Intensity Ratio</div>
                <div class="ro-val" id="int_ratio_hf_l5">-- x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">W / Si Intensity Ratio</div>
                <div class="ro-val" id="int_ratio_w_l5">-- x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Beam Broadening in Sample</div>
                <div class="ro-val" id="blur_param_l5">-- nm</div>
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
        <div class="quiz-q-wrap" id="q-met_q5_1">
            <div class="quiz-q-text">Why must a wafer sample be thinned into a 20-30 nm lamella using a Dual-Beam FIB before TEM imaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q5_1', 0)">A) To fit through the laboratory doorway</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_1', 1)">B) Because high-energy electrons cannot penetrate thick silicon; the sample must be thin enough for electrons to transmit without multiple incoherent scattering events</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_1', 2)">C) Thick wafers melt the electron gun filament</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_1', 3)">D) FIB milling is only used to clean surface oil</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q5_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q5_2">
            <div class="quiz-q-text">In HAADF-STEM imaging, why do heavy atoms like Hafnium (Z=72) and Tungsten (Z=74) appear much brighter than Silicon (Z=14)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q5_2', 0)">A) Heavy atoms emit visible sunlight</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_2', 1)">B) High-angle Rutherford scattering cross-sections scale approximately with the square of atomic number (I ~ Z^1.8-2.0)</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_2', 2)">C) Heavy atoms have larger magnetic fields</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_2', 3)">D) Silicon absorbs 100% of electrons permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q5_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q5_3">
            <div class="quiz-q-text">What analytical technique inside a STEM measures characteristic X-rays to identify elemental composition across a device cross-section?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q5_3', 0)">A) Energy-Dispersive X-ray Spectroscopy (EDS/EDX)</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_3', 1)">B) Optical pyrometry</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_3', 2)">C) Acoustic sonar</button>                <button class="quiz-option" onclick="checkQuiz('met_q5_3', 3)">D) Geiger counter survey</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q5_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Transmission Electron Microscopy (TEM/STEM) & HAADF Z-Contrast Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Master's) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-BEAM E-BEAM INSPECTION & MACHINE LEARNING DEFECT REVIEW -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Multi-Beam E-Beam Inspection & Machine Learning Defect Review</div>
            <div class="level-subtitle">Harness 300+ parallel e-beams, detect buried electrical opens with voltage contrast, and classify defects with deep CNNs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Throughput Bottleneck: Multi-Beam E-Beam Inspection</h3>
                <p>Optical darkfield wafer inspection tools scan an entire 300mm wafer in minutes, but cannot detect sub-10nm non-scattering defects. Single-beam e-beam inspection has nanometer resolution, but scanning a whole wafer with one beam would take over six months!</p>
                <p>The breakthrough is Multi-Beam E-Beam Inspection (MBI). Using micro-electro-mechanical (MEMS) aperture arrays and magnetic lens splitting, modern systems split a primary electron source into an array of $334$ to over $1,000$ parallel beamlets, boosting inspection throughput by 1,000x to inspect whole wafers in hours!</p>
                <ul>
                    <li><strong>MEMS Aperture Arrays:</strong> Splitting one gun into hundreds of coherent micro-beamlets.</li><li><strong>Parallel Multi-Detector:</strong> Dedicated electron detectors for each individual beamlet.</li><li><strong>High-Speed Defect Capture:</strong> Sensitivity to sub-5nm bridges, breaks, and missing contacts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput} \propto N_{\text{beamlets}} \times \frac{I_{\text{beamlet}}}{\text{Pixel Size}^2} \quad (N \ge 334 \text{ beams})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Voltage Contrast Inspection: Finding Invisible Opens & Shorts</h3>
                <p>Some of the most dangerous semiconductor defects are physically invisible: a contact plug that looks perfectly etched and filled, but fails to make electrical contact with the transistor drain underneath (a 'floating open').</p>
                <p>Fabs detect this using Voltage Contrast (VC) inspection. The e-beam deposits a controlled surface electrical charge. Connected contact plugs bleed the charge harmlessly away to the grounded silicon substrate and appear bright. Floating contacts accumulate positive charge, which traps secondary electrons from escaping—causing the defect to glow dark!</p>
                <ul>
                    <li><strong>Floating Open:</strong> Accumulates positive surface charge ($V_{\text{surf}} &gt; 0$), trapping electrons $\to$ Appears DARK.</li><li><strong>Grounded Plug:</strong> Dissipates charge to substrate, secondary electrons escape $	o$ Appears BRIGHT.</li><li><strong>Electrical Defect Detection:</strong> Finding 1 defective contact out of 100 billion without cutting the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{surface}} = \frac{Q_{\text{accumulated}}}{C_{\text{contact}}} = \frac{(I_{\text{beam}} - I_{\text{SE}}) \cdot \tau_{\text{dwell}}}{C_{\text{plug}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Deep Learning Automated Defect Classification (ADC)</h3>
                <p>Modern inspection tools capture millions of potential defect images per day. Human review is impossible. Foundries deploy Deep Convolutional Neural Networks (CNNs) for Automated Defect Classification (ADC).</p>
                <p>The AI classifier ingests multi-channel SEM images, separates false-positive nuisance defects (grain noise, line roughness) from true yield-killer defects, and classifies killer defects into fine categories (bridge, pinch, CMP scratch, gate void) with $&gt; 99\%$ accuracy at 100,000 images per hour!</p>
                <ul>
                    <li><strong>Nuisance Filtering:</strong> Discarding 98% of non-killing surface noise detections.</li><li><strong>Fine Classification:</strong> Identifying root-cause mechanism from morphology.</li><li><strong>Real-Time Yield Feedback:</strong> Halting upstream etch or litho tools within minutes of defect excursions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{Class}_k \mid \mathbf{I}_{\text{SEM}}) = \text{Softmax}\left(\mathbf{W} \cdot f_{\text{CNN}}(\mathbf{I}) + \mathbf{b}\right) > 0.99$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Multi-Beam Inspection Throughput & Voltage Contrast Simulator</div>
            <div class="lab-subtitle">Model multi-beam e-beam wafer inspection throughput, calculate scan time vs single beam, and simulate voltage contrast charging potential.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Parallel Beamlets</span><span class="ctrl-val" id="num_beams_l6_val">334beams</span></div>
                    <input type="range" class="ctrl-slider" id="num_beams_l6" min="1" max="1000" step="50" value="334" oninput="document.getElementById('num_beams_l6_val').innerText = this.value + 'beams'; updateLab_metrology_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pixel Inspection Resolution (nm)</span><span class="ctrl-val" id="pixel_size_l6_val">8nm</span></div>
                    <input type="range" class="ctrl-slider" id="pixel_size_l6" min="3" max="20" step="1" value="8" oninput="document.getElementById('pixel_size_l6_val').innerText = this.value + 'nm'; updateLab_metrology_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Inspection Area (%)</span><span class="ctrl-val" id="scan_area_l6_val">20%</span></div>
                    <input type="range" class="ctrl-slider" id="scan_area_l6" min="5" max="100" step="5" value="20" oninput="document.getElementById('scan_area_l6_val').innerText = this.value + '%'; updateLab_metrology_6();">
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
                <div class="ro-label">Multi-Beam Inspection Time</div>
                <div class="ro-val" id="scan_time_l6">-- hours</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Throughput Speedup Factor</div>
                <div class="ro-val" id="speedup_l6">-- x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Voltage Contrast Delta V</div>
                <div class="ro-val" id="vc_contrast_l6">-- V</div>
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
        <div class="quiz-q-wrap" id="q-met_q6_1">
            <div class="quiz-q-text">Why is Multi-Beam E-Beam Inspection (MBI) revolutionary for leading-edge semiconductor foundries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q6_1', 0)">A) It uses lasers to drill holes in the silicon</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_1', 1)">B) It splits a primary electron source into hundreds or thousands of parallel beamlets, enabling high-resolution SEM inspection at speeds 1,000x faster than single-beam tools</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_1', 2)">C) It replaces electromagnetic condenser lenses with mechanical aperture pinholes</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_1', 3)">D) It measures surface acoustic wave velocities across wafer scribe lines</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q6_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q6_2">
            <div class="quiz-q-text">How does Voltage Contrast (VC) inspection detect a contact via that has failed to touch the underlying source/drain diffusion (a floating open)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q6_2', 0)">A) By analyzing secondary X-ray fluorescence emission spectra</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_2', 1)">B) Grounded contacts dissipate charge to the substrate and look bright; ungrounded floating contacts accumulate positive charge, trapping secondary electrons and appearing dark</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_2', 2)">C) By detecting acoustic wave dampening in floating metallic plugs</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_2', 3)">D) By measuring local magnetic permeability variations with SQUID sensors</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q6_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q6_3">
            <div class="quiz-q-text">What is the primary role of Deep Convolutional Neural Networks (CNNs) in automated defect review?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q6_3', 0)">A) To calculate first-principles Schrödinger equations for carrier transport</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_3', 1)">B) To automatically classify millions of defect images, filtering out harmless nuisance noise and classifying true killer defects with &gt;99% accuracy in real time</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_3', 2)">C) To simulate mechanical chuck thermal expansion coefficients</button>                <button class="quiz-option" onclick="checkQuiz('met_q6_3', 3)">D) To synthesize photolithography reticle test patterns</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q6_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multi-Beam E-Beam Inspection & Machine Learning Defect Review Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Ph.D.) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: 3D CFET METROLOGY ARCHITECTURE & HYBRID RUN-TO-RUN APC -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D. & Technical Fellow</div>
            <div class="level-title">3D CFET Metrology Architecture & Hybrid Run-to-Run APC</div>
            <div class="level-subtitle">Pioneer non-destructive buried channel profiling, CD-SAXS, and multi-sensor Bayesian APC control.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Buried 3D Metrology Crisis in CFET</h3>
                <p>In 3D Complementary FET (CFET) architectures, an nFET nanosheet stack is fabricated directly on top of a pFET nanosheet stack. While CD-SEM and OCD easily probe the top nFET, the bottom pFET channels are completely buried beneath 100 nm of active silicon, metal gates, and dielectric isolation!</p>
                <p>Top-down CD-SEM is completely blind to buried nanosheet dimensions, footing, and inner spacer recesses. Measuring these hidden 3D structures non-destructively requires an entirely new metrology paradigm combining X-ray physics and multi-sensor Bayesian inversion.</p>
                <ul>
                    <li><strong>Vertical 3D Stacking:</strong> nFET over pFET nanosheets separated by sub-15nm dielectric isolation.</li><li><strong>Optical Extinction Limits:</strong> Visible and DUV light absorbed completely by upper silicon nanosheets.</li><li><strong>Buried Interface Parameters:</strong> Requiring measurement of bottom sheet width, gate wrap-around, and inner spacer thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFET Architecture: } \left[\text{Top nFET Nanosheets}\right] \Big/ \left[\text{Middle Dielectric Isolation}\right] \Big/ \left[\text{Buried pFET Nanosheets}\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Critical Dimension Small-Angle X-ray Scattering (CD-SAXS)</h3>
                <p>To see right through top nanosheets into buried layers without cutting the wafer, fabs deployed in-fab Critical Dimension Small-Angle X-ray Scattering (CD-SAXS).</p>
                <p>High-brightness X-rays ($\lambda = 0.05-0.15\,\text{nm}$) penetrate through 300mm silicon with near-zero absorption. By recording the small-angle transmission diffraction pattern across multiple incident tilt angles ($\pm 60^\circ$), CD-SAXS reconstructs the complete 3D electron density map, measuring buried pFET nanosheet dimensions with 0.1 nm accuracy!</p>
                <ul>
                    <li><strong>Hard X-Ray Transmission:</strong> Complete penetration through dense metal gates and silicon stacks.</li><li><strong>Reciprocal Space Inversion:</strong> Fourier transform mapping electron density distributions in 3D.</li><li><strong>Atomic-Scale Precision:</strong> Unambiguous extraction of top vs buried nanosheet width differences.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$q = \frac{4\pi}{\lambda}\sin(\theta/2), \quad I(\mathbf{q}) = \left|\int \rho_e(\mathbf{r}) e^{-i \mathbf{q}\cdot\mathbf{r}}\,d\mathbf{r}\right|^2 \quad (\text{CD-SAXS Diffraction})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Hybrid Metrology Sensor Fusion & Run-to-Run (R2R) APC</h3>
                <p>No single metrology technique can measure everything. CD-SEM provides high lateral precision; OCD provides high throughput and vertical profiles; CD-SAXS measures buried layers; and AFM provides absolute reference heights.</p>
                <p>The pinnacle of foundry engineering is Hybrid Metrology Sensor Fusion. Bayesian inference algorithms synthesize simultaneous data streams from OCD, CD-SEM, and CD-SAXS, breaking individual parameter correlations and feeding real-time offsets directly into lithography scanners and etch bias controllers in a closed-loop Run-to-Run (R2R) Advanced Process Control network.</p>
                <ul>
                    <li><strong>Bayesian Sensor Fusion:</strong> Combining diverse physics models to break optical cross-correlations.</li><li><strong>Closed-Loop R2R Control:</strong> Dynamic scanner dose, focus, and etch bias adjustments per wafer.</li><li><strong>Angstrom-Era Zero Excursion:</strong> Preventing multi-million dollar scrap events across 100k wafer starts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\mathbf{p} \mid \mathbf{y}_{\text{OCD}}, \mathbf{y}_{\text{SEM}}, \mathbf{y}_{\text{SAXS}}) \propto P(\mathbf{p}) \prod_{i} \exp\left(-\frac{1}{2}(\mathbf{y}_i - \mathbf{f}_i(\mathbf{p}))^T \mathbf{\Sigma}_i^{-1}(\mathbf{y}_i - \mathbf{f}_i(\mathbf{p}))\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">CFET Buried Nanosheet CD-SAXS & Hybrid Fusion Solver</div>
            <div class="lab-subtitle">Simulate CD-SAXS diffraction intensity peaks and calculate hybrid metrology uncertainty reduction for buried CFET nanosheet channels.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scattering Vector q (nm^-1)</span><span class="ctrl-val" id="q_vector_l7_val">0.15nm^-1</span></div>
                    <input type="range" class="ctrl-slider" id="q_vector_l7" min="0.05" max="0.4" step="0.01" value="0.15" oninput="document.getElementById('q_vector_l7_val').innerText = this.value + 'nm^-1'; updateLab_metrology_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Top nFET Nanosheet CD (nm)</span><span class="ctrl-val" id="top_cd_l7_val">18nm</span></div>
                    <input type="range" class="ctrl-slider" id="top_cd_l7" min="10" max="30" step="1" value="18" oninput="document.getElementById('top_cd_l7_val').innerText = this.value + 'nm'; updateLab_metrology_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buried pFET Nanosheet CD (nm)</span><span class="ctrl-val" id="bot_cd_l7_val">21nm</span></div>
                    <input type="range" class="ctrl-slider" id="bot_cd_l7" min="10" max="30" step="1" value="21" oninput="document.getElementById('bot_cd_l7_val').innerText = this.value + 'nm'; updateLab_metrology_7();">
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
                <div class="ro-label">SAXS Diffraction Peak Intensity</div>
                <div class="ro-val" id="diff_peak_l7">-- a.u.</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Buried CD Offset (Bot - Top)</div>
                <div class="ro-val" id="delta_cd_l7">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hybrid Fused Measurement Uncertainty</div>
                <div class="ro-val" id="uncert_l7">-- pm</div>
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
        <div class="quiz-q-wrap" id="q-met_q7_1">
            <div class="quiz-q-text">Why is conventional CD-SEM incapable of measuring the bottom pFET nanosheet channel in a 3D CFET device?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q7_1', 0)">A) CD-SEMs can only measure plastic objects</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_1', 1)">B) The bottom pFET nanosheets are buried underneath the top nFET stack and dielectric layers, beyond the penetration and escape depth of secondary electrons</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_1', 2)">C) The bottom pFET is too hot to measure</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_1', 3)">D) CFET devices do not have bottom channels</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q7_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q7_2">
            <div class="quiz-q-text">How does Critical Dimension Small-Angle X-ray Scattering (CD-SAXS) measure buried nanostructures non-destructively?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q7_2', 0)">A) Hard X-rays penetrate cleanly through the silicon wafer, and small-angle transmission diffraction maps the 3D electron density of both top and buried features</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_2', 1)">B) X-rays melt the top layers away so optical cameras can see inside</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_2', 2)">C) CD-SAXS uses sound waves to echo off the bottom</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_2', 3)">D) CD-SAXS measures the radioactivity of the silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q7_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-met_q7_3">
            <div class="quiz-q-text">What is the core principle of Hybrid Metrology Sensor Fusion in advanced run-to-run (R2R) process control?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('met_q7_3', 0)">A) Discarding all instruments and using manual calipers</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_3', 1)">B) Using Bayesian statistical algorithms to combine complementary data from OCD, CD-SEM, AFM, and CD-SAXS, breaking parameter cross-correlations and drastically reducing measurement uncertainty</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_3', 2)">C) Running tests only on rejected scrap wafers</button>                <button class="quiz-option" onclick="checkQuiz('met_q7_3', 3)">D) Measuring wafers once per month</button>
            </div>
            <div class="quiz-explanation" id="exp-met_q7_3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: 3D CFET Metrology Architecture & Hybrid Run-to-Run APC Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmet7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Nano-Metrology, OCD Scatterometry & Yield Analytics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MET-L1-00000000-VERIFIED</div>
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
    "met_q1_1": {
        "correct": 1,
        "exp": "Metrology provides quantitative feedback on dimensions, thicknesses, and alignment errors, enabling real-time process correction before yield is lost."
    },
    "met_q1_2": {
        "correct": 1,
        "exp": "Due to the wave diffraction limit, optical microscopes cannot resolve features smaller than approximately half the wavelength of light (~250 nm)."
    },
    "met_q1_3": {
        "correct": 1,
        "exp": "The SEM scans a finely focused electron probe across the wafer. Secondary electrons ejected from surface edges provide topographical contrast with nanometer resolution."
    },
    "met_q2_1": {
        "correct": 1,
        "exp": "Critical Dimension (CD) represents the most dimension-sensitive feature on the chip. Variations directly impact drive current, leakage, and processor operating frequency."
    },
    "met_q2_2": {
        "correct": 1,
        "exp": "Due to the edge blooming effect, electrons excited near steep sidewalls escape more readily into vacuum, producing intense signal spikes that demarcate physical boundaries."
    },
    "met_q2_3": {
        "correct": 1,
        "exp": "Electron impact induces chain scission and crosslinking that outgasses volatile species, causing polymer line shrinkage. Low landing energies and fast scans are required to mitigate this."
    },
    "met_q3_1": {
        "correct": 1,
        "exp": "Ellipsometry measures the complex reflection ratio rho = rp / rs = tan(Psi) * exp(i*Delta), yielding sub-angstrom sensitivity to film thickness and optical constants."
    },
    "met_q3_2": {
        "correct": 1,
        "exp": "The extinction coefficient k quantifies optical absorption. Transparent dielectrics have k = 0, while absorbing metals and semiconductors have k > 0."
    },
    "met_q3_3": {
        "correct": 2,
        "exp": "A Cpk of 1.67 corresponds to a 5-sigma process margin with fewer than 0.6 defects per million opportunities, ensuring robust high-volume chip yields."
    },
    "met_q4_1": {
        "correct": 1,
        "exp": "OCD scatterometry analyzes the diffraction spectrum of grating targets, reconstructing complete 3D feature profiles (top CD, middle CD, bottom CD, height, and sidewall angle) in milliseconds."
    },
    "met_q4_2": {
        "correct": 1,
        "exp": "Symmetric overlapping targets scatter equal intensity into +1 and -1 orders. Any overlay misalignment creates an optical phase offset and intensity difference (I+1 - I-1) directly proportional to shift."
    },
    "met_q4_3": {
        "correct": 1,
        "exp": "Edge Placement Error (EPE) is the comprehensive metric governing physical feature boundary alignment, combining CD variation, overlay error, and line-edge roughness."
    },
    "met_q5_1": {
        "correct": 1,
        "exp": "Transmission Electron Microscopy requires electron transparency. Samples must be thinned to under 30 nm so transmitted electrons pass through with single-scattering events."
    },
    "met_q5_2": {
        "correct": 1,
        "exp": "High-Angle Annular Dark-Field (HAADF) scattering is dominated by nuclear Rutherford scattering, whose cross section scales roughly as Z^2, creating sharp atomic number contrast."
    },
    "met_q5_3": {
        "correct": 0,
        "exp": "EDS detects characteristic X-rays emitted when core-hole vacancies are filled by outer-shell electrons, providing simultaneous multi-element chemical mapping."
    },
    "met_q6_1": {
        "correct": 1,
        "exp": "Single-beam inspection is too slow for full-wafer coverage. Multi-beam systems operate hundreds of parallel beamlets simultaneously, making full-wafer e-beam inspection practical."
    },
    "met_q6_2": {
        "correct": 1,
        "exp": "A floating open accumulates positive electrostatic charge. The positive surface potential creates an electric field that pulls secondary electrons back down, making the defect appear dark."
    },
    "met_q6_3": {
        "correct": 1,
        "exp": "AI classifiers analyze high-volume SEM images, filtering out 98%+ nuisance background variations and identifying the specific root causes of yield-killing defects."
    },
    "met_q7_1": {
        "correct": 1,
        "exp": "Secondary electrons have escape depths of only a few nanometers. They cannot probe structures buried tens of nanometers beneath top nanosheet channels and isolation oxide."
    },
    "met_q7_2": {
        "correct": 0,
        "exp": "Hard X-rays transmit through thick silicon with minimal absorption. Recording diffraction patterns as a function of tilt angle yields complete 3D electron density reconstruction."
    },
    "met_q7_3": {
        "correct": 1,
        "exp": "Hybrid metrology fuses data from complementary physical modalities (SEM, OCD, SAXS, AFM) within a unified Bayesian framework, breaking optical parameter cross-correlations and achieving picometer-level accuracy."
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
        "title": "The Nano-Detectives Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Critical Dimension (CD) & The CD-SEM Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Spectroscopic Ellipsometry & Thin-Film Optics Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Optical Scatterometry (OCD) & Overlay Metrology Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Transmission Electron Microscopy (TEM/STEM) & HAADF Z-Contrast Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Master's) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Multi-Beam E-Beam Inspection & Machine Learning Defect Review Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Ph.D.) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "3D CFET Metrology Architecture & Hybrid Run-to-Run APC Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmet' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MET-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_metrology_1() {

}
function updateLab_metrology_2() {

}
function updateLab_metrology_3() {

}
function updateLab_metrology_4() {

}
function updateLab_metrology_5() {

}
function updateLab_metrology_6() {

}
function updateLab_metrology_7() {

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
    updateLab_metrology_1();
    updateLab_metrology_2();
    updateLab_metrology_3();
    updateLab_metrology_4();
    updateLab_metrology_5();
    updateLab_metrology_6();
    updateLab_metrology_7();
    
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
