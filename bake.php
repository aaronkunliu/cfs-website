<?php
// CFS Bake
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Bake | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Bake: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and thermal engineering of semiconductor bake processes: solvent outgassing in Soft Bake (PAB), sub-0.05°C multi-zone hotplate uniformity, Post-Exposure Bake (PEB) reaction-diffusion kinetics, photoacid diffusion length (L_diff), photodecomposable quenchers (PDQ), Hard Bake cross-linking, and sub-millisecond flash PEB.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/bake.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Bake | CFS Masterclasses">
    <meta property="og:description" content="The master science and thermal engineering of semiconductor bake processes: solvent outgassing in Soft Bake (PAB), sub-0.05°C multi-zone hotplate uniformity, Post-Exposure Bake (PEB) reaction-diffusion kinetics, photoacid diffusion length (L_diff), photodecomposable quenchers (PDQ), Hard Bake cross-linking, and sub-millisecond flash PEB.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/bake.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/bake.php" style="color: #76b900; font-weight: 700;">Bake <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Post-Apply Evaporation & Multi-Zone Thermal Plates to Photoacid Catalysis & Flash PEB Kinetics
    </div>
    <h1>Bake</h1>
    <p>The master science and thermal engineering of semiconductor bake processes: solvent outgassing in Soft Bake (PAB), sub-0.05°C multi-zone hotplate uniformity, Post-Exposure Bake (PEB) reaction-diffusion kinetics, photoacid diffusion length (L_diff), photodecomposable quenchers (PDQ), Hard Bake cross-linking, and sub-millisecond flash PEB.</p>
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

<!-- LEVEL 1: BAKING THE WAFER PANCAKES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Baking the Wafer Pancakes</div>
            <div class="level-subtitle">Discover why silicon wafers must be carefully toasted on ultra-precise hotplates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Drying Wet Paint: The Soft Bake</h3>
                <p>When photoresist is spun onto a wafer, it is still wet and sticky, filled with liquid solvent like fresh pancake batter. If you tried to project light onto it right now, the image would smear!</p>
                <p>The wafer is placed onto a precision ceramic hotplate heated to 100°C. The gentle heat bakes away almost all the liquid solvent, transforming the sticky goop into a glassy, hard plastic sheet ready for the laser camera.</p>
                <ul>
                    <li><strong>Soft Bake (PAB):</strong> Baking freshly spun resist to evaporate solvent and solidify the polymer.</li><li><strong>Pancake Analogy:</strong> Turning wet batter into a firm pancake that holds its shape.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Residual Solvent Content: } C_{\text{solvent}} \approx 20\% \xrightarrow{\Delta, 100^\circ\text{C}} < 3\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Activating the Chemical Magic: The PEB Bake</h3>
                <p>After the scanner flashes ultraviolet light onto the wafer, microscopic acid molecules are created in the exposed areas. But at room temperature, these acid molecules are frozen and cannot move!</p>
                <p>We move the wafer to a second hotplate for the Post-Exposure Bake (PEB). The heat energizes the acid molecules, letting them zoom around like busy worker bees, cutting thousands of chemical bonds so the exposed areas can dissolve away!</p>
                <ul>
                    <li><strong>Post-Exposure Bake (PEB):</strong> Heating the exposed wafer to trigger chemical amplification.</li><li><strong>Worker Bee Analogy:</strong> Heat wakes up the acid catalysts to multiply the optical pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bake Temperature } T_{\text{PEB}} \approx 105^\circ\text{C} \text{ for } 60\,\text{seconds}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Cooling Down on Chill Plates</h3>
                <p>Hot wafers cannot be exposed or measured immediately because hot silicon expands and shifts out of alignment. Every hotplate is paired with a water-cooled 'chill plate'.</p>
                <p>In just a few seconds, cold water flowing beneath the metal plate brings the wafer back to room temperature (exactly 23.0°C), locking in the chemical patterns with zero thermal distortion.</p>
                <ul>
                    <li><strong>Chill Plate:</strong> Water-cooled thermal plate resetting wafer temperature in $&lt; 15\,\text{seconds}$.</li><li><strong>Thermal Contraction:</strong> Resetting atomic lattice dimensions back to baseline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Target Temperature } T_{\text{chill}} = 23.00 \pm 0.05^\circ\text{C}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Bake Temperature & Solvent Evaporation Solver</div>
            <div class="lab-subtitle">Adjust Soft Bake hotplate temperature and duration to calculate remaining solvent fraction and film hardness.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hotplate Temperature (°C)</span><span class="ctrl-val" id="bak_temp_l1_val">105</span></div>
                    <input type="range" class="ctrl-slider" id="bak_temp_l1" min="80" max="130" step="5" value="105" oninput="document.getElementById('bak_temp_l1_val').innerText = this.value + ''; updateLab_bake_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bake Time (seconds)</span><span class="ctrl-val" id="bak_time_l1_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="bak_time_l1" min="30" max="120" step="5" value="60" oninput="document.getElementById('bak_time_l1_val').innerText = this.value + ''; updateLab_bake_1();">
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
                <div class="ro-label">Residual Solvent Fraction</div>
                <div class="ro-val" id="bak_solv_out_l1">2.4% (Optimum)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Film State</div>
                <div class="ro-val" id="bak_state_l1">Tack-Free Glassy Polymer</div>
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
        <div class="quiz-q-wrap" id="q-bake_l1_q1">
            <div class="quiz-q-text">What is the primary purpose of the Soft Bake (Post-Apply Bake) immediately after spin coating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l1_q1', 0)">A) Evaporating casting solvents to solidify the liquid resist into a uniform, tack-free polymer film</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q1', 1)">B) Melting the silicon wafer into liquid glass</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q1', 2)">C) Burning away all photoresist completely</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q1', 3)">D) Cooling the cleanroom floor</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l1_q2">
            <div class="quiz-q-text">What chemical role does the Post-Exposure Bake (PEB) perform in Chemically Amplified Resists?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l1_q2', 0)">A) It provides thermal energy for photogenerated acid catalysts to diffuse and cleave hundreds of polymer protecting groups</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q2', 1)">B) It freezes the acid molecules so they never move again</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q2', 2)">C) It washes the wafer with hot soapy water</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q2', 3)">D) It magnetizes the silicon atoms</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l1_q3">
            <div class="quiz-q-text">Why must a wafer be transferred to a chill plate immediately following a hot bake?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l1_q3', 0)">A) To rapidly halt thermal diffusion and return the wafer to 23.0°C so thermal expansion does not cause dimensional errors</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q3', 1)">B) To make the wafer glow in the dark</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q3', 2)">C) To crack the wafer into smaller squares</button>                <button class="quiz-option" onclick="checkQuiz('bake_l1_q3', 3)">D) To turn water vapor into solid ice</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Baking the Wafer Pancakes Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE THREE THERMAL STAGES: PAB, PEB & HARD BAKE -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Three Thermal Stages: PAB, PEB & Hard Bake</div>
            <div class="level-subtitle">Compare the distinct roles, temperature regimes, and chemical transformations of all three bakes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Soft Bake (Post-Apply Bake, PAB)</h3>
                <p>Soft Bake typically operates between 90°C and 110°C for 60 seconds. Beyond evaporating solvent, soft bake relieves internal mechanical shear stress built up during the violent centrifugal spinning process.</p>
                <p>If the soft bake is too cool, trapped solvent causes excessive dark-field dissolution (unexposed resist washes away). If it is too hot, the photoactive compound decomposes thermally, ruining the photoresist's sensitivity to light.</p>
                <ul>
                    <li><strong>Free Volume Reduction:</strong> Polymer chains relax and pack tightly together.</li><li><strong>Thermal Window:</strong> Must stay safely below the thermal decomposition temperature of the PAG ($T_{\text{decomp}} &gt; 140^\circ\text{C}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Solvent Volatilization Rate: } \frac{dm}{dt} = -k_0 \cdot \exp\left(-\frac{E_{\text{evap}}}{k_B T}\right) \cdot (P_{\text{sat}} - P_{\text{amb}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Post-Exposure Bake (PEB) & CD Sensitivity</h3>
                <p>The PEB step is the most temperature-critical process in the entire semiconductor manufacturing flow. Because acid catalytic reactions follow the exponential Arrhenius equation, reaction speed doubles with small temperature rises.</p>
                <p>In modern 3nm logic, Critical Dimension (CD) sensitivity to PEB temperature is extreme: a change of just 1.0°C shifts printed line width by 1 to 3 nanometers! For this reason, PEB hotplates must maintain temperature across the 300mm wafer uniform to within $\pm 0.05^\circ\text{C}$.</p>
                <ul>
                    <li><strong>CD Sensitivity ($\Delta CD / \Delta T$):</strong> $1.0\text{ to } 3.0\,\text{nm/}^\circ\text{C}$ line width shift per degree.</li><li><strong>Arrhenius Acceleration:</strong> Reaction rate constant $k = A \cdot \exp(-E_a / k_B T)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta CD_{\text{PEB}} = \left(\frac{\partial CD}{\partial T}\right)_{\text{PEB}} \cdot \Delta T_{\text{plate}} \quad (\Delta T_{\text{plate}} \le \pm 0.05^\circ\text{C})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Hard Bake: Preparing for Plasma Etch</h3>
                <p>After development dissolves away the unwanted patterns, the remaining resist lines must survive violent plasma etching where temperatures can soar under energetic ion bombardment.</p>
                <p>The Hard Bake (110°C–140°C) cross-links the remaining polymer resin, driving out any lingering water and developer moisture. This hardens the resist into an armored organic shield that resists chemical erosion during subsequent etching.</p>
                <ul>
                    <li><strong>Thermal Cross-Linking:</strong> Cross-linking resin chains to maximize plasma etch resistance.</li><li><strong>Thermal Profile Rounding:</strong> Ensuring bake temperature does not exceed glass transition ($T_g$) where lines melt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardness Increase: } H_{\text{hardbake}} \approx 2.5 \times H_{\text{softbake}} \quad (T_{\text{bake}} < T_g)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">PEB Temperature Sensitivity & CD Shift Solver</div>
            <div class="lab-subtitle">Simulate hotplate thermal non-uniformity across a 300mm wafer and observe resulting CD line width variation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nominal PEB Temp (°C)</span><span class="ctrl-val" id="bak_peb_t_l2_val">105</span></div>
                    <input type="range" class="ctrl-slider" id="bak_peb_t_l2" min="95" max="120" step="1" value="105" oninput="document.getElementById('bak_peb_t_l2_val').innerText = this.value + ''; updateLab_bake_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plate Thermal Uniformity (±°C)</span><span class="ctrl-val" id="bak_unif_l2_val">0.06</span></div>
                    <input type="range" class="ctrl-slider" id="bak_unif_l2" min="0.02" max="0.5" step="0.02" value="0.06" oninput="document.getElementById('bak_unif_l2_val').innerText = this.value + ''; updateLab_bake_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Sensitivity (nm/°C)</span><span class="ctrl-val" id="bak_sens_l2_val">1.6</span></div>
                    <input type="range" class="ctrl-slider" id="bak_sens_l2" min="0.8" max="2.5" step="0.1" value="1.6" oninput="document.getElementById('bak_sens_l2_val').innerText = this.value + ''; updateLab_bake_2();">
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
                <div class="ro-label">Wafer-Level CD Variation (3-Sigma)</div>
                <div class="ro-val" id="bak_cd_shift_l2">±0.29 nm (Spec Pass)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Process Capability</div>
                <div class="ro-val" id="bak_yield_l2">Cpk = 1.82 (High High-Volume Yield)</div>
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
        <div class="quiz-q-wrap" id="q-bake_l2_q1">
            <div class="quiz-q-text">Why is the Post-Exposure Bake (PEB) temperature uniformity considered one of the tightest specifications in a modern fab (±0.05°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l2_q1', 0)">A) Because photoacid catalytic deprotection is exponential; a 1°C temperature drift causes 1 to 3 nm of line width error</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q1', 1)">B) Because higher heat makes the silicon wafer catch fire</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q1', 2)">C) Because the robotic arm melts if the plate is off by 0.1°C</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q1', 3)">D) Because water boils at 100°C</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l2_q2">
            <div class="quiz-q-text">What risk occurs if the Hard Bake temperature is accidentally set above the photoresist's glass transition temperature (Tg)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l2_q2', 0)">A) Resist lines soften and thermally flow, rounding sharp corners and sagging into contact holes</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q2', 1)">B) The resist turns into diamond</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q2', 2)">C) The wafer becomes magnetized</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q2', 3)">D) The light from the laser is permanently trapped</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l2_q3">
            <div class="quiz-q-text">What is the primary benefit of the Hard Bake prior to placing the wafer into a reactive ion etch chamber?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l2_q3', 0)">A) Cross-linking polymer chains and driving out residual moisture to maximize resistance against plasma ion bombardment</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q3', 1)">B) Coloring the wafer shiny green</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q3', 2)">C) Erasing previous circuit layers</button>                <button class="quiz-option" onclick="checkQuiz('bake_l2_q3', 3)">D) Charging the wafer battery</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: The Three Thermal Stages: PAB, PEB & Hard Bake Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THERMAL TRANSFER MECHANICS & MULTI-ZONE HOTPLATES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Thermal Transfer Mechanics & Multi-Zone Hotplates</div>
            <div class="level-subtitle">Analyze conduction through microscopic air gaps, proximity pins, and multi-zone heating.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Proximity Pin Baking & Air Gap Conduction</h3>
                <p>You might expect a 300mm wafer to rest directly flat on the hotplate surface. In reality, doing so would cause catastrophic back-side contamination and thermal shock!</p>
                <p>Instead, wafers rest on an array of ceramic 'proximity pins' maintaining an exact microscopic air gap ($50\,\mu\text{m}$ to $100\,\mu\text{m}$) above the hotplate. Heat transfers across this thin gas gap primarily via thermal conduction through air.</p>
                <ul>
                    <li><strong>Proximity Pins:</strong> Sapphire or ceramic ball pins holding the wafer $75\,\mu\text{m}$ above the plate.</li><li><strong>Gas Gap Conduction:</strong> $q = \frac{k_{\text{air}}}{d_{\text{gap}}} (T_{\text{plate}} - T_{\text{wafer}})$ (eliminating back-side particle stamping).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$q = -k_{\text{air}} \frac{\partial T}{\partial z} \approx \frac{k_{\text{air}}}{d_{\text{gap}}} (T_{\text{plate}} - T_{\text{wafer}}) \quad (k_{\text{air}} \approx 0.031\,\text{W/m}\cdot\text{K})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Multi-Zone Concentric Heating Plates</h3>
                <p>Because wafer edges lose heat rapidly to ambient cleanroom air via radiative and convective cooling, a single heating element would leave the wafer rim cold ('edge roll-off').</p>
                <p>Modern track hotplates divide the ceramic plate into 16 to 64 independent heating zones arranged in concentric rings and azimuthal sectors. Each zone has its own embedded resistance wire and Pt100 RTD temperature sensor, dynamically pumping extra heat into perimeter zones to keep temperature flat to $\pm 0.03^\circ\text{C}$.</p>
                <ul>
                    <li><strong>Concentric Zone Array:</strong> Independent inner, middle, and edge radial heating zones.</li><li><strong>Edge Roll-Off Compensation:</strong> Driving higher thermal wattage to outermost edge zones to cancel edge heat loss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{zone}, i} = C_p \frac{dT_i}{dt} + h_{\text{conv}}(T_i - T_{\text{amb}}) + \epsilon \sigma (T_i^4 - T_{\text{amb}}^4)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Thermal Ramp Rates & Transient Non-Uniformity</h3>
                <p>Steady-state temperature is only part of the challenge. When a cold 23°C wafer drops onto a 105°C hotplate, the initial heat-up transient takes 10 to 15 seconds.</p>
                <p>If the wafer center heats up 2 seconds faster than the edge during this transient, features in the center undergo chemical deprotection earlier, accumulating more reaction time and causing non-uniformity. Advanced hotplates shape the transient thermal ramp so all wafer zones cross the activation threshold simultaneously.</p>
                <ul>
                    <li><strong>Transient Thermal Budget:</strong> $\int_{0}^{t_{\text{bake}}} k(T(t))\,dt$ integrated across heating and cooling curves.</li><li><strong>Ramp Rate Matching:</strong> Synchronizing thermal rise rates ($&gt; 10^\circ\text{C/sec}$) across all radial sectors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Equivalent Thermal Dose: } D_{\text{thermal}} = \int_0^{t_{\text{bake}}} \exp\left(-\frac{E_a}{k_B T(t)}\right)\,dt$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Proximity Air Gap Heat Transfer Solver</div>
            <div class="lab-subtitle">Calculate wafer transient heat-up time and steady-state temperature as a function of proximity pin gap height and chamber gas.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Proximity Pin Gap (µm)</span><span class="ctrl-val" id="bak_gap_l3_val">75</span></div>
                    <input type="range" class="ctrl-slider" id="bak_gap_l3" min="25" max="150" step="5" value="75" oninput="document.getElementById('bak_gap_l3_val').innerText = this.value + ''; updateLab_bake_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gap Gas Atmosphere</span><span class="ctrl-val" id="bak_gas_l3_val">Ambient Air (k = 0.031 W/mK)</span></div>
                    <input type="range" class="ctrl-slider" id="bak_gas_l3" min="0" max="100" step="1" value="Ambient Air (k = 0.031 W/mK)" oninput="document.getElementById('bak_gas_l3_val').innerText = this.value + ''; updateLab_bake_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hotplate Setpoint (°C)</span><span class="ctrl-val" id="bak_t_plate_l3_val">110</span></div>
                    <input type="range" class="ctrl-slider" id="bak_t_plate_l3" min="90" max="130" step="5" value="110" oninput="document.getElementById('bak_t_plate_l3_val').innerText = this.value + ''; updateLab_bake_3();">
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
                <div class="ro-label">Wafer Steady-State Temp</div>
                <div class="ro-val" id="bak_t_wafer_l3">108.8°C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Heat-Up Time Constant (tau)</div>
                <div class="ro-val" id="bak_tau_l3">6.8 seconds</div>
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
        <div class="quiz-q-wrap" id="q-bake_l3_q1">
            <div class="quiz-q-text">Why do semiconductor bake plates support wafers on micro-proximity pins (e.g. 75µm air gap) instead of direct vacuum contact?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l3_q1', 0)">A) To prevent physical back-side particle stamping and eliminate thermal shock that warps wafers</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q1', 1)">B) Because air acts as a perfect electrical conductor</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q1', 2)">C) To let the wafer spin like a hovercraft</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q1', 3)">D) Because wafers cannot tolerate temperatures above 30°C</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l3_q2">
            <div class="quiz-q-text">Why is Helium gas purge occasionally introduced into the proximity gap during rapid thermal wafer baking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l3_q2', 0)">A) Helium has a thermal conductivity roughly 5 times higher than air, speeding up heat transfer and shortening ramp time</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q2', 1)">B) Helium makes the wafer lighter than air</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q2', 2)">C) Helium etches photoresist into diamonds</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q2', 3)">D) Helium absorbs all ultraviolet light</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l3_q3">
            <div class="quiz-q-text">Why must modern track hotplates be segmented into dozens of independent concentric heating zones?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l3_q3', 0)">A) To compensate for convective and radiative heat loss at wafer edges, eliminating edge roll-off and enforcing flat temperature uniformity</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q3', 1)">B) To bake different color patterns on the chip</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q3', 2)">C) To rotate the heat in a circle</button>                <button class="quiz-option" onclick="checkQuiz('bake_l3_q3', 3)">D) To reduce electric power to zero</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Thermal Transfer Mechanics & Multi-Zone Hotplates Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PEB REACTION-DIFFUSION KINETICS & ACID BLUR -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">PEB Reaction-Diffusion Kinetics & Acid Blur</div>
            <div class="level-subtitle">Formulate coupled partial differential equations: catalytic deprotection, acid diffusion, and acid loss.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Reaction-Diffusion System</h3>
                <p>Post-Exposure Bake physics is governed by two simultaneous coupled phenomena: (1) catalytic deprotection of the insoluble polymer into soluble resin, and (2) spatial diffusion of the photogenerated acid catalyst ($H^+$).</p>
                <p>If the acid does not diffuse at all, standing-wave interference nodes remain, creating rough scalloped edges. However, if the acid diffuses too far, it blurs across the intended line boundary into dark regions, washing out high-resolution features ('acid blur').</p>
                <ul>
                    <li><strong>Deprotection Rate:</strong> $\frac{\partial [P]}{\partial t} = -k_{\text{amp}} [H^+]^m [P]$ (cleaving insoluble protective groups).</li><li><strong>Acid Diffusion:</strong> $\frac{\partial [H^+]}{\partial t} = \nabla \cdot (D \nabla [H^+]) - k_{\text{loss}} [H^+]$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial [P]}{\partial t} = -k_{\text{amp}} [H^+] [P] \quad \text{and} \quad \frac{\partial [H^+]}{\partial t} = D \nabla^2 [H^+] - k_{\text{loss}} [H^+]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Acid Diffusion Length ($L_{\text{diff}}$)</h3>
                <p>The spatial extent of acid travel during PEB is quantified by the characteristic diffusion length ($L_{\text{diff}}$), which scales with the square root of diffusivity ($D$) and bake duration ($t_{\text{PEB}}$).</p>
                <p>In early DUV resists, $L_{\text{diff}}$ was 20 to 50 nanometers. In modern sub-7nm nodes, features themselves are narrower than 15 nanometers! To pattern these dimensions, formulators had to tether bulky aromatic groups to photoacids, compressing $L_{\text{diff}}$ down to $&lt; 3\,\text{nm}$.</p>
                <ul>
                    <li><strong>Diffusion Length Equation:</strong> $L_{\text{diff}} = \sqrt{2 D \cdot t_{\text{PEB}}}$.</li><li><strong>Molecular Tethering:</strong> Attaching bulky adamantyl or perfluoroalkyl groups to reduce acid diffusivity $D$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{diff}} = \sqrt{2 D_0 \exp\left(-\frac{E_d}{k_B T}\right) \cdot t_{\text{PEB}}} \le 3.0\,\text{nm} \quad (\text{Sub-5nm Logic})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Resist Dissolution Threshold ($P_{\text{th}}$)</h3>
                <p>During development, resist does not dissolve linearly with acid concentration. Instead, dissolution exhibits a sharp threshold: only polymer regions where the extent of deprotection exceeds a critical threshold ($P(x) \ge P_{\text{th}}$) dissolve rapidly.</p>
                <p>The spatial position where $P(x) = P_{\text{th}}$ defines the physical printed line edge. The steepness of the deprotection gradient ($\partial P / \partial x$) at this boundary governs Line Edge Roughness (LER). Steeper chemical gradients yield smoother, more deterministic edges.</p>
                <ul>
                    <li><strong>Percolation Threshold ($P_{\text{th}}$):</strong> Critical fraction of deprotected carboxylic acid groups enabling aqueous solubility.</li><li><strong>Chemical Latent Image:</strong> The spatial concentration profile of deprotected polymer after PEB.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dissolution Rate } R(x) = R_{\max} \frac{\left(P(x) / P_{\text{th}}\right)^n}{1 + \left(P(x) / P_{\text{th}}\right)^n} + R_{\min}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Reaction-Diffusion Acid Blur & Line Width Solver</div>
            <div class="lab-subtitle">Calculate acid diffusion length (L_diff) and resulting printed line edge blur as a function of PEB temperature and bake time.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PEB Temperature (°C)</span><span class="ctrl-val" id="bak_t_peb_l4_val">105</span></div>
                    <input type="range" class="ctrl-slider" id="bak_t_peb_l4" min="90" max="125" step="1" value="105" oninput="document.getElementById('bak_t_peb_l4_val').innerText = this.value + ''; updateLab_bake_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>PEB Duration (seconds)</span><span class="ctrl-val" id="bak_dur_l4_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="bak_dur_l4" min="30" max="90" step="5" value="60" oninput="document.getElementById('bak_dur_l4_val').innerText = this.value + ''; updateLab_bake_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Photoacid Molecular Size</span><span class="ctrl-val" id="bak_acid_type_l4_val">Bulky Polymer-Bound PAG (Low Blur)</span></div>
                    <input type="range" class="ctrl-slider" id="bak_acid_type_l4" min="0" max="100" step="1" value="Bulky Polymer-Bound PAG (Low Blur)" oninput="document.getElementById('bak_acid_type_l4_val').innerText = this.value + ''; updateLab_bake_4();">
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
                <div class="ro-label">Acid Diffusion Length (L_diff)</div>
                <div class="ro-val" id="bak_ldiff_out_l4">2.85 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Resolution Regime</div>
                <div class="ro-val" id="bak_blur_state_l4">Sub-5nm Node Capable (< 3.0 nm blur)</div>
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
        <div class="quiz-q-wrap" id="q-bake_l4_q1">
            <div class="quiz-q-text">Why is excessive photoacid diffusion length (L_diff) catastrophic for sub-10nm transistor patterning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l4_q1', 0)">A) Acid blurs across feature boundaries into dark, unexposed regions, washing out aerial contrast and destroying fine critical dimensions</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q1', 1)">B) Acid turns the wafer into salt</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q1', 2)">C) Acid evaporates through the roof of the fab</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q1', 3)">D) Acid causes the silicon crystal to dissolve instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l4_q2">
            <div class="quiz-q-text">How do modern advanced photoresists restrict acid diffusion length down to under 3 nanometers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l4_q2', 0)">A) By chemically tethering bulky molecular cages directly to the PAG or polymer backbone, restricting mobility</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q2', 1)">B) By decreasing post-exposure bake temperature below the polymer glass transition point while extending bake time to 60 minutes</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q2', 2)">C) By increasing base quencher concentration to 100% stoichiometric excess throughout the entire resist matrix</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q2', 3)">D) By depositing an inorganic SiON capping layer prior to post-exposure bake</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l4_q3">
            <div class="quiz-q-text">What physical parameter defines the exact spatial boundary where photoresist will dissolve in developer solution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l4_q3', 0)">A) The critical deprotection threshold (P_th) where polymer carboxylic acid density enables developer solvation</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q3', 1)">B) The boiling point of liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q3', 2)">C) The speed of light in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('bake_l4_q3', 3)">D) The thickness of the silicon wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: PEB Reaction-Diffusion Kinetics & Acid Blur Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: QUENCHER BASE KINETICS & AIRBORNE AMINE CONTROL -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Quencher Base Kinetics & Airborne Amine Control</div>
            <div class="level-subtitle">Master Photodecomposable Quenchers (PDQ), chemical contrast enhancement, and T-topping prevention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Base Quenchers & Chemical Contrast</h3>
                <p>If photoacid diffusion were unconstrained, stray scattered photons in low-exposure tail regions would trigger unwanted deprotection. To sharpen the chemical boundary, formulators add basic compounds known as 'quenchers' (e.g. amines).</p>
                <p>In unexposed and dark fringe regions, the quencher instantly neutralizes stray acid molecules via an acid-base neutralization reaction ($H^+ + B \rightarrow BH^+$), setting a hard zero floor. Only where exposure generates acid in excess of the quencher concentration does deprotection occur!</p>
                <ul>
                    <li><strong>Quencher Neutralization:</strong> Acid-base titration sharpening the spatial chemical gradient.</li><li><strong>Chemical Contrast Sharpening:</strong> Transforming soft optical aerial images into sharp, binary chemical latent images.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[H^+]_{\text{effective}} = \max\left(0, \, [H^+]_{\text{photogenerated}} - [B]_{\text{quencher}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Photodecomposable Quenchers (PDQ)</h3>
                <p>Standard base quenchers suffer from a drawback: they deplete acid equally in both brightly exposed and dark regions, requiring higher exposure doses.</p>
                <p>Photodecomposable Quenchers (PDQ) are sophisticated photoactive salts (e.g. triphenylsulfonium carboxylate). In dark regions, they act as active base quenchers. In bright regions, light destroys them, converting them into neutral photoproducts. This maintains high sensitivity in exposed features while preserving pristine contrast in dark spaces!</p>
                <ul>
                    <li><strong>Dark Region Behavior:</strong> Acts as strong base quencher, locking down acid diffusion.</li><li><strong>Bright Region Photolysis:</strong> Photodecomposes into neutral species, preserving 100% of photogenerated acid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PDQ} + h\nu \rightarrow \text{Neutral Byproducts} \quad (\text{Self-Quenching Depletion in Bright Fields})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Airborne Molecular Contamination (AMC) & T-Topping</h3>
                <p>The greatest vulnerability of Chemically Amplified Resists is environmental airborne base contamination. Trace amines (ammonia $NH_3$, N-methylpyrrolidone NMP) present in cleanroom air at parts-per-billion (ppb) levels adsorb onto the top resist surface.</p>
                <p>These airborne bases neutralize acid catalysts at the very top surface of the resist. During PEB, the top skin fails to deprotect and remains insoluble, forming an overhang cap called a 'T-top' that blocks development. Track clusters employ chemical filters with activated carbon to scrub cleanroom air down to $&lt; 0.1\,\text{ppb}$ amines.</p>
                <ul>
                    <li><strong>T-Topping Defect:</strong> Insoluble surface mushroom cap created by amine neutralization.</li><li><strong>Post-Exposure Delay (PED):</strong> Strict fab timer rules ($&lt; 5\,\text{minutes}$ between exposure and PEB) to prevent amine poisoning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PED Amine Neutralization: } [H^+]_{\text{surface}}(t) = [H^+]_0 - k_{\text{ads}} \cdot P_{\text{amine}} \cdot t_{\text{delay}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Quencher Base Loading & Contrast Slope Solver</div>
            <div class="lab-subtitle">Tune quencher base molar ratio to observe how acid-base neutralization sharpens chemical latent image contrast.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Quencher Loading (% of PAG)</span><span class="ctrl-val" id="bak_q_load_l5_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="bak_q_load_l5" min="5" max="40" step="5" value="20" oninput="document.getElementById('bak_q_load_l5_val').innerText = this.value + ''; updateLab_bake_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Quencher Chemistry</span><span class="ctrl-val" id="bak_q_type_l5_val">Photodecomposable Quencher (PDQ)</span></div>
                    <input type="range" class="ctrl-slider" id="bak_q_type_l5" min="0" max="100" step="1" value="Photodecomposable Quencher (PDQ)" oninput="document.getElementById('bak_q_type_l5_val').innerText = this.value + ''; updateLab_bake_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Post-Exposure Delay PED (min)</span><span class="ctrl-val" id="bak_ped_min_l5_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="bak_ped_min_l5" min="0" max="30" step="5" value="2" oninput="document.getElementById('bak_ped_min_l5_val').innerText = this.value + ''; updateLab_bake_5();">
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
                <div class="ro-label">Chemical Latent Image Gradient</div>
                <div class="ro-val" id="bak_chem_grad_l5">3.84 / nm (Ultra-Sharp Edge)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">T-Topping Surface Defect Risk</div>
                <div class="ro-val" id="bak_ttop_risk_l5">CLEAN (Zero AMC Poisoning)</div>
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
        <div class="quiz-q-wrap" id="q-bake_l5_q1">
            <div class="quiz-q-text">What is the primary function of adding a base quencher to a chemically amplified photoresist formulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l5_q1', 0)">A) Neutralizing stray acid in low-exposure dark fringes, sharpening the chemical latent image gradient and suppressing line edge roughness</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q1', 1)">B) Increasing the boiling point of water</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q1', 2)">C) Preventing the wafer from rusting</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q1', 3)">D) Making the photoresist emit visible green light</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l5_q2">
            <div class="quiz-q-text">Why is a Photodecomposable Quencher (PDQ) superior to a conventional static base quencher?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l5_q2', 0)">A) PDQ photolyzes into neutral species in exposed areas (preserving dose sensitivity) while remaining an active base in dark areas</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q2', 1)">B) PDQ makes computer chips run without electricity</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q2', 2)">C) PDQ eliminates the need for hotplates entirely</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q2', 3)">D) PDQ is made of edible sugar</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l5_q3">
            <div class="quiz-q-text">What physical defect occurs if exposed wafers experience an excessive Post-Exposure Delay (PED) in ambient cleanroom air before PEB?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l5_q3', 0)">A) Airborne amine bases neutralize surface acid, creating an insoluble top crust known as a 'T-top' mushroom cap</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q3', 1)">B) The wafer dissolves into thin air</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q3', 2)">C) The photoresist cracks into puzzle pieces</button>                <button class="quiz-option" onclick="checkQuiz('bake_l5_q3', 3)">D) The wafer becomes transparent to infrared light</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Quencher Base Kinetics & Airborne Amine Control Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THERMAL FLOW, OUTGASSING & WAFER WARPAGE -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Thermal Flow, Outgassing & Wafer Warpage</div>
            <div class="level-subtitle">Model plastic polymer thermal reflow, solvent volatilization kinetics, and thermo-mechanical stress.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Photoresist Thermal Flow Process</h3>
                <p>Before extreme multi-patterning and EUV were available, lithographers used Thermal Flow to shrink contact holes beyond the optical diffraction limit. Developed photoresist patterns are baked above their glass transition temperature ($T_g \approx 120^\circ\text{C}-140^\circ\text{C}$).</p>
                <p>Above $T_g$, the polymer softens into a viscous liquid. Surface tension drives the plastic resist to flow inward toward the center of contact holes, reducing opening diameter from 90 nm down to $&lt; 40\,\text{nm}$ in a controlled thermal shrink.</p>
                <ul>
                    <li><strong>Thermal Reflow:</strong> Controlled viscous sagging above $T_g$ driven by surface tension ($\gamma$).</li><li><strong>Critical Dimension Shrink:</strong> $\Delta CD = f(T_{\text{flow}}, t_{\text{bake}}, \text{duty cycle})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta CD_{\text{shrink}} = \frac{\gamma \cdot h_0^3}{3\mu(T) \cdot R_0^3} \cdot t_{\text{flow}} \quad (\mu(T) = \mu_0 \exp\left(\frac{E_\mu}{k_B T}\right))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Volatile Outgassing & Lens Contamination</h3>
                <p>During high-temperature bakes, volatile chemical components—residual casting solvent (PGMEA), photoacid fragments, and deprotected protective groups (isobutene gas)—outgas vigorously from the film.</p>
                <p>If outgassing occurs inside the scanner exposure chamber, volatile molecules deposit onto the final projection lens element, causing optical haze, transmission loss, and severe aberration drift. Standardized bake protocols enforce strict outgassing thresholds ($&lt; 5\times 10^{14}\text{ molecules/cm}^2$).</p>
                <ul>
                    <li><strong>Outgassing Volatiles:</strong> Volatile organic fragments released during thermal deprotection.</li><li><strong>Lens Haze Contamination:</strong> Condensed carbonaceous films clouding projection optics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Phi_{\text{outgas}} = \int_0^{t_{\text{bake}}} \sum_i J_i(t)\,dt \le 5.0 \times 10^{14}\,\text{molecules/cm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Thermal Stress, CTE Mismatch & Wafer Bow</h3>
                <p>Silicon wafers possess a low Coefficient of Thermal Expansion ($CTE_{Si} \approx 2.6 \times 10^{-6}/\text{K}$), whereas organic polymer resists possess high thermal expansion ($CTE_{\text{resist}} \approx 40-70 \times 10^{-6}/\text{K}$).</p>
                <p>When a wafer cools down from a 130°C bake to 23°C on a chill plate, the resist tries to shrink much faster than the rigid silicon substrate. This CTE mismatch locks in intense tensile stress, causing wafer bow, distortion of underlying circuit layers, and overlay registration errors.</p>
                <ul>
                    <li><strong>Thermal Mismatch Stress:</strong> $\sigma_{\text{th}} = \frac{E_{\text{film}}}{1 - 
u_{\text{film}}} (\alpha_{\text{sub}} - \alpha_{\text{film}}) \Delta T$.</li><li><strong>Wafer Warpage:</strong> Micron-scale spherical bow interfering with electrostatic chuck clamping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{thermal}} = M_f \cdot (\alpha_{\text{Si}} - \alpha_{\text{resist}}) \cdot (T_{\text{bake}} - T_{\text{room}})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Thermal Flow Contact Hole Shrink Simulator</div>
            <div class="lab-subtitle">Calculate contact hole diameter reduction and profile deformation as a function of thermal flow temperature and polymer viscosity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Flow Temp (°C)</span><span class="ctrl-val" id="bak_flow_temp_l6_val">136</span></div>
                    <input type="range" class="ctrl-slider" id="bak_flow_temp_l6" min="125" max="150" step="1" value="136" oninput="document.getElementById('bak_flow_temp_l6_val').innerText = this.value + ''; updateLab_bake_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Flow Time (seconds)</span><span class="ctrl-val" id="bak_flow_time_l6_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="bak_flow_time_l6" min="30" max="120" step="5" value="60" oninput="document.getElementById('bak_flow_time_l6_val').innerText = this.value + ''; updateLab_bake_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Post-Develop CD (nm)</span><span class="ctrl-val" id="bak_init_cd_l6_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="bak_init_cd_l6" min="60" max="100" step="5" value="80" oninput="document.getElementById('bak_init_cd_l6_val').innerText = this.value + ''; updateLab_bake_6();">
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
                <div class="ro-label">Shrunk Contact CD</div>
                <div class="ro-val" id="bak_final_cd_l6">48.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hole Profile State</div>
                <div class="ro-val" id="bak_prof_l6">Optimal Cylindrical Shrink</div>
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
        <div class="quiz-q-wrap" id="q-bake_l6_q1">
            <div class="quiz-q-text">What physical principle allows the Thermal Flow process to shrink contact hole diameters below optical diffraction limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l6_q1', 0)">A) Baking the resist above its glass transition temperature (Tg) mobilizes polymer chains, allowing surface tension to pull resist into the hole</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q1', 1)">B) Laser light evaporates the edges of the hole</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q1', 2)">C) Chemical acid burns the center open</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q1', 3)">D) The silicon wafer shrinks when heated</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l6_q2">
            <div class="quiz-q-text">Why is volatile outgassing during thermal bakes strictly monitored and limited by scanner equipment specifications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l6_q2', 0)">A) Volatile organic fragments can condense onto high-precision projection optics inside the scanner, creating permanent transmission loss and lens haze</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q2', 1)">B) Outgassing gas is radioactive</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q2', 2)">C) Outgassing blows the wafer off the stage</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q2', 3)">D) Outgassing causes the cleanroom robots to stop moving</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l6_q3">
            <div class="quiz-q-text">What causes wafer warpage and film stress when a wafer is transferred from a 130°C hotplate to a 23°C chill plate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l6_q3', 0)">A) The massive mismatch in Coefficient of Thermal Expansion (CTE) between the organic photoresist and the silicon substrate</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q3', 1)">B) The wafer absorbing moisture from the air</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q3', 2)">C) The magnetic force of the proximity pins</button>                <button class="quiz-option" onclick="checkQuiz('bake_l6_q3', 3)">D) The difference in atmospheric pressure</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Thermal Flow, Outgassing & Wafer Warpage Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-MILLISECOND FLASH PEB & ANOMALOUS DIFFUSION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Sub-Millisecond Flash PEB & Anomalous Diffusion</div>
            <div class="level-subtitle">Conquer sub-nanometer stochastic scaling: laser spike PEB, flash lamps, and non-Fickian acid cages.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Flash Lamp & Laser Spike PEB (Sub-ms Thermal Cycles)</h3>
                <p>Traditional hotplate PEB operates for 60 seconds. Over 60 seconds, even slow-diffusing acids travel several nanometers, creating an irreducible acid blur that destroys sub-2nm transistor resolution.</p>
                <p>Frontier lithography replaces hotplates with sub-millisecond Flash Lamp Annealing (FLA) or Laser Spike Annealing (LSA). Intense xenon flash pulses heat the top resist film to 180°C–250°C for just 500 microseconds! Because catalytic reaction rate $k_{\text{amp}}$ scales faster with temperature than acid diffusivity $D$, flash PEB decouples deprotection from diffusion, reducing blur below 1.0 nm!</p>
                <ul>
                    <li><strong>Millisecond Flash PEB:</strong> $180^\circ\text{C}-250^\circ\text{C}$ thermal spike lasting $&lt; 1\,\text{millisecond}$.</li><li><strong>Diffusion Decoupling:</strong> Activating deprotection while freezing spatial acid migration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{k_{\text{amp}}(T)}{D(T)} \propto \exp\left(\frac{E_d - E_a}{k_B T}\right) \quad (\text{Since } E_a > E_d, \text{ High } T \implies \text{Faster Reaction than Diffusion})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Anomalous Non-Fickian Diffusion & Molecular Trapping</h3>
                <p>At the atomic scale ($&lt; 2\,\text{nm}$), acid diffusion departs radically from classical Fickian Brownian motion ($\langle x^2 
angle \propto t$). Acids experience sub-diffusive anomalous transport ($\langle x^2 
angle \propto t^\alpha, \, \alpha &lt; 1$) dictated by polymer matrix free-volume hopping.</p>
                <p>Resist designers engineer molecular 'trapping sites'—polar functional groups that reversibly bind photoacid molecules in potential energy wells. Acid molecules jump locally, catalyze several deprotection reactions within a nanoscale 'cage', and become trapped before migrating outward, completely crushing line edge roughness (LER).</p>
                <ul>
                    <li><strong>Sub-Diffusive Hopping:</strong> Mean square displacement scales sub-linearly ($\alpha \approx 0.6$).</li><li><strong>Chemical Cage Effect:</strong> Reversible trap binding restricting acid catalysts to nanometer clusters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\langle r^2(t) \rangle = \frac{2d \cdot D_\alpha}{\Gamma(1 + \alpha)} t^\alpha \quad (\alpha < 1.0, \text{ Non-Fickian Transport})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Stochastic LWR Reduction in EUV Metal Oxide Films</h3>
                <p>In EUV Metal Oxide photoresists ($SnO_x$), bake kinetics do not rely on acid-catalyzed deprotection. Instead, PEB drives thermal condensation of organotin hydroxide complexes ($-Sn-OH + HO-Sn- \rightarrow -Sn-O-Sn- + H_2O\uparrow$).</p>
                <p>Because there are zero diffusing acid molecules, line edge roughness is governed purely by the spatial density of photon absorption and local thermal condensation kinetics. Advanced multi-step bake sequences (low-temp cross-link bake followed by high-temp ligand stripping) slash Line Width Roughness (LWR) below 1.2 nm at sub-20nm pitch.</p>
                <ul>
                    <li><strong>Inorganic Condensation:</strong> Forming dense 3D tin oxide networks via thermal water elimination.</li><li><strong>Zero-Diffusion LER Floor:</strong> Eradicating acid blur to break the stochastic resolution barrier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$2\,\text{Sn-OH} \xrightarrow{\Delta, \text{PEB}} \text{Sn-O-Sn} + H_2O\uparrow \quad (\text{LWR} \le 1.2\,\text{nm})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Flash PEB vs Hotplate Acid Blur & LER Modeler</div>
            <div class="lab-subtitle">Compare standard 60-second hotplate bake vs sub-millisecond Laser Spike Flash PEB on acid blur and line edge roughness.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PEB Thermal Architecture</span><span class="ctrl-val" id="bak_mode_l7_val">Laser Spike Flash PEB (220°C / 1ms)</span></div>
                    <input type="range" class="ctrl-slider" id="bak_mode_l7" min="0" max="100" step="1" value="Laser Spike Flash PEB (220°C / 1ms)" oninput="document.getElementById('bak_mode_l7_val').innerText = this.value + ''; updateLab_bake_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Grating Pitch (nm)</span><span class="ctrl-val" id="bak_euv_pitch_l7_val">22</span></div>
                    <input type="range" class="ctrl-slider" id="bak_euv_pitch_l7" min="16" max="32" step="2" value="22" oninput="document.getElementById('bak_euv_pitch_l7_val').innerText = this.value + ''; updateLab_bake_7();">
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
                <div class="ro-label">Net Acid Diffusion Blur</div>
                <div class="ro-val" id="bak_blur_eff_l7">0.82 nm (Sub-Nanometer Limit)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Predicted Line Width Roughness (LWR)</div>
                <div class="ro-val" id="bak_lwr_pred_l7">1.18 nm (Sub-2nm Logic Spec)</div>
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
        <div class="quiz-q-wrap" id="q-bake_l7_q1">
            <div class="quiz-q-text">How does sub-millisecond Laser Spike Annealing (Flash PEB at &gt;200°C) decouple catalytic deprotection from parasitic acid diffusion blur?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l7_q1', 0)">A) The activation energy for deprotection (Ea) is higher than that for acid diffusion (Ed); ultra-high temperatures accelerate reaction exponentially faster than diffusion over microsecond times</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q1', 1)">B) Thermal shock waves suppress polymer relaxation and mechanically entrap photogenerated acid species</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q1', 2)">C) Rapid radiant quenching drives localized sublimation of volatile deprotected leaving groups without cross-diffusion</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q1', 3)">D) Localized optical interference standing waves neutralize photoacid catalysts before thermal transport initiates</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l7_q2">
            <div class="quiz-q-text">What mathematical transport model describes sub-nanometer acid migration in dense, highly cross-linked polymer matrices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l7_q2', 0)">A) Sub-diffusive anomalous transport (&lt;x²&gt; ∝ t^α, with α &lt; 1) governed by free-volume cage hopping and molecular trap binding</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q2', 1)">B) Supersonic acoustic shockwaves</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q2', 2)">C) Linear ballistic Newtonian flight</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q2', 3)">D) Infinite Brownian velocity</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bake_l7_q3">
            <div class="quiz-q-text">In EUV Metal Oxide Photoresists (MOx), what primary chemical mechanism replaces photoacid catalytic deprotection during Post-Exposure Bake?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bake_l7_q3', 0)">A) Thermal condensation of tin hydroxide ligands into a cross-linked inorganic Sn-O-Sn metal oxide network</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q3', 1)">B) Evaporation of pure liquid mercury</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q3', 2)">C) Dissolution of the underlying silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('bake_l7_q3', 3)">D) Combustion of polymer chains into carbon black</button>
            </div>
            <div class="quiz-explanation" id="exp-bake_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Sub-Millisecond Flash PEB & Anomalous Diffusion Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbak7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Thermal Process Kinetics & Reaction-Diffusion Engineering</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-BAK-L1-00000000-VERIFIED</div>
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
    "bake_l1_q1": {
        "correct": 0,
        "exp": "Freshly spun resist contains $15-25\\%$ residual solvent; the soft bake ($90-110^\\circ\\text{C}$) drives out solvent down to $< 3\\%$, stabilizing film density and refractive index."
    },
    "bake_l1_q2": {
        "correct": 0,
        "exp": "At room temperature, acid mobility is negligible; PEB heating mobilizes the photoacid ($H^+$), enabling catalytic deprotection of hundreds of insoluble ester groups into soluble carboxylic acid."
    },
    "bake_l1_q3": {
        "correct": 0,
        "exp": "Precision chill plates stop catalytic reactions abruptly and normalize wafer temperature to cleanroom baseline ($23.00\\,\\text{C}$), preventing overlay distortion and runout."
    },
    "bake_l2_q1": {
        "correct": 0,
        "exp": "Catalytic chemical amplification obeys Arrhenius kinetics ($k \\propto e^{-E_a/k_BT}$); small thermal variations dramatically alter acid reaction speed, generating intolerable critical dimension variations across the wafer."
    },
    "bake_l2_q2": {
        "correct": 0,
        "exp": "Exceeding the glass transition temperature ($T_g$) causes polymer chains to mobilize, inducing plastic thermal flow that collapses vertical sidewalls and closes contact vias."
    },
    "bake_l2_q3": {
        "correct": 0,
        "exp": "Hard bake densifies and cross-links the organic resin matrix, eliminating trapped solvent/water and drastically improving selectivity during high-energy reactive ion plasma etching."
    },
    "bake_l3_q1": {
        "correct": 0,
        "exp": "Direct solid contact stamps particles into the back-side silicon (destroying subsequent scanner chuck flatness) and induces thermal shock; proximity gas conduction provides smooth, non-contact heating."
    },
    "bake_l3_q2": {
        "correct": 0,
        "exp": "Helium's thermal conductivity ($k = 0.151\\,\\text{W/m}\\cdot\\text{K}$) is $\\sim 5\\times$ higher than air, dramatically increasing heat flux across the proximity gap and accelerating thermal response."
    },
    "bake_l3_q3": {
        "correct": 0,
        "exp": "Wafer perimeters experience severe convective heat loss to surrounding cleanroom air; independent multi-zone control feeds extra power to outer zones to maintain sub-0.05\u00b0C temperature flatness."
    },
    "bake_l4_q1": {
        "correct": 0,
        "exp": "If $L_{\\text{diff}}$ exceeds feature spacing, acid diffuses into nominally unexposed regions, deprotecting background polymer and causing critical dimension line pinch-off or bridge defects."
    },
    "bake_l4_q2": {
        "correct": 0,
        "exp": "Polymer-bound PAGs (PBP) and bulky counter-ions drastically increase steric hindrance, slashing the diffusion coefficient $D$ and pinning acid catalysts within a 2-3nm radius."
    },
    "bake_l4_q3": {
        "correct": 0,
        "exp": "Resist dissolution operates on a percolation threshold ($P_{\\text{th}}$): below $P_{\\text{th}}$, polymer remains insoluble; above $P_{\\text{th}}$, hydrophilic carboxyl groups trigger instantaneous dissolution."
    },
    "bake_l5_q1": {
        "correct": 0,
        "exp": "Quenchers act as chemical threshold filters; by neutralizing low concentrations of stray acid in dark areas, they create a sharp step-function transition between dissolving and non-dissolving resist regions."
    },
    "bake_l5_q2": {
        "correct": 0,
        "exp": "Standard quenchers reduce sensitivity by consuming acid everywhere; PDQs photochemically decompose in illuminated regions, maximizing deprotection while actively suppressing acid in dark spaces."
    },
    "bake_l5_q3": {
        "correct": 0,
        "exp": "Basic airborne amines ($NH_3$) adsorb onto the top surface during delay, quenching acid catalysts at the skin and causing insoluble overhang caps ('T-topping') that block developer entry."
    },
    "bake_l6_q1": {
        "correct": 0,
        "exp": "Above $T_g$, the resist becomes a viscous liquid; capillary surface-tension pressure drives viscous flow toward the hole center, shrinking diameter before cooling re-freezes the polymer."
    },
    "bake_l6_q2": {
        "correct": 0,
        "exp": "Outgassed solvents and deprotection byproducts (e.g. isobutene, airborne siloxanes) condense on projection optics under intense UV/EUV light, causing photo-induced chemical clouding (lens haze)."
    },
    "bake_l6_q3": {
        "correct": 0,
        "exp": "Resist shrinks $\\sim 20\times$ more than silicon upon cooling ($\u0007lpha_{\\text{resist}} \\gg \u0007lpha_{\\text{Si}}$); the rigid substrate constrains contraction, generating high tensile stress and wafer bowing."
    },
    "bake_l7_q1": {
        "correct": 0,
        "exp": "Because deprotection has a higher activation energy ($E_a > E_d$), elevating temperature to $\\sim 220^\\circ\\text{C}$ for $< 1\\,\\text{ms}$ drives complete catalytic deprotection before acid molecules can migrate more than a single nanometer."
    },
    "bake_l7_q2": {
        "correct": 0,
        "exp": "In nanostructured resists with molecular traps, photoacids experience sub-diffusive fractional transport ($\u0007lpha < 1$), remaining localized within nanoscale clusters rather than executing broad classical Fickian diffusion."
    },
    "bake_l7_q3": {
        "correct": 0,
        "exp": "Metal oxide resists do not use acid catalysis; PEB drives inorganic polycondensation: $2\\,\\text{Sn-OH} \\rightarrow \\text{Sn-O-Sn} + H_2O\\uparrow$, building a dense, insoluble metal-oxide glass network."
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
        "title": "Baking the Wafer Pancakes Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "The Three Thermal Stages: PAB, PEB & Hard Bake Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Thermal Transfer Mechanics & Multi-Zone Hotplates Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "PEB Reaction-Diffusion Kinetics & Acid Blur Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Quencher Base Kinetics & Airborne Amine Control Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Thermal Flow, Outgassing & Wafer Warpage Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Sub-Millisecond Flash PEB & Anomalous Diffusion Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsbak' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-BAK-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_bake_1() {

                        const T = parseFloat(document.getElementById('bak_temp_l1').value);
                        const t = parseFloat(document.getElementById('bak_time_l1').value);
                        
                        // Residual solvent decays exponentially with T and t
                        const solv = (25.0 * Math.exp(-0.03 * (T - 80) - 0.02 * (t - 30))).toFixed(1);
                        let st = 'Tack-Free Glassy Polymer';
                        if (solv > 6.0) st = 'UNDER-BAKED: Sticky / Mask Contamination Risk';
                        else if (solv < 1.0) st = 'OVER-BAKED: Thermal Degradation / Low Sensitivity';
                        document.getElementById('bak_solv_out_l1').textContent = solv + '% Residual Solvent';
                        document.getElementById('bak_state_l1').textContent = st;
                    
}
function updateLab_bake_2() {

                        const T = parseFloat(document.getElementById('bak_peb_t_l2').value);
                        const dT = parseFloat(document.getElementById('bak_unif_l2').value);
                        const sens = parseFloat(document.getElementById('bak_sens_l2').value);
                        
                        // 3-sigma CD variation = 3 * dT * sens
                        const cd_3sig = (3 * dT * sens).toFixed(2);
                        let cpk = (1.5 / parseFloat(cd_3sig)).toFixed(2);
                        let st = 'Cpk = ' + cpk + ' (Yield Compliant)';
                        if (parseFloat(cd_3sig) > 0.8) {
                            st = 'Cpk = ' + cpk + ' (CRITICAL: CD Out of Spec)';
                        }
                        document.getElementById('bak_cd_shift_l2').textContent = '±' + cd_3sig + ' nm (3-Sigma)';
                        document.getElementById('bak_yield_l2').textContent = st;
                    
}
function updateLab_bake_3() {

                        const gap = parseFloat(document.getElementById('bak_gap_l3').value);
                        const gas = document.getElementById('bak_gas_l3').value;
                        const Tp = parseFloat(document.getElementById('bak_t_plate_l3').value);
                        
                        let k_gas = 0.031;
                        if (gas.includes('Helium')) k_gas = 0.151;
                        if (gas.includes('Argon')) k_gas = 0.018;
                        
                        // Heat transfer coefficient h = k_gas / (gap * 1e-6)
                        const h = k_gas / (gap * 1e-6);
                        // Silicon wafer heat capacity: rho * c * thickness ~ 2330 * 700 * 775e-6 ~ 1264 J/m2K
                        const tau = (1264.0 / h).toFixed(1);
                        // Steady-state temp drop due to top natural convection (h_top ~ 10 W/m2K)
                        const Tw = (Tp - (10.0 / (h + 10.0)) * (Tp - 23.0)).toFixed(1);
                        
                        document.getElementById('bak_t_wafer_l3').textContent = Tw + '°C';
                        document.getElementById('bak_tau_l3').textContent = tau + ' s (Time Constant)';
                    
}
function updateLab_bake_4() {

                        const T = parseFloat(document.getElementById('bak_t_peb_l4').value);
                        const t = parseFloat(document.getElementById('bak_dur_l4').value);
                        const acid = document.getElementById('bak_acid_type_l4').value;
                        
                        let D0 = 0.08; // nm2/s
                        if (acid.includes('Standard')) D0 = 0.25;
                        if (acid.includes('Legacy')) D0 = 1.20;
                        
                        // Diffusivity scales with T
                        const D = D0 * Math.exp((T - 105) / 18.0);
                        const ldiff = Math.sqrt(2 * D * t).toFixed(2);
                        
                        let st = 'Sub-5nm Node Capable (< 3.0 nm blur)';
                        if (parseFloat(ldiff) > 6.0) st = 'EXCESSIVE BLUR: Critical Dimension Collapse';
                        else if (parseFloat(ldiff) > 3.5) st = 'MODERATE BLUR: Acceptable for >14nm Nodes';
                        document.getElementById('bak_ldiff_out_l4').textContent = ldiff + ' nm';
                        document.getElementById('bak_blur_state_l4').textContent = st;
                    
}
function updateLab_bake_5() {

                        const q_pct = parseFloat(document.getElementById('bak_q_load_l5').value);
                        const q_type = document.getElementById('bak_q_type_l5').value;
                        const ped = parseFloat(document.getElementById('bak_ped_min_l5').value);
                        
                        let base_grad = 1.2 + (q_pct / 10.0) * 0.9;
                        if (q_type.includes('PDQ')) base_grad *= 1.35;
                        if (q_type.includes('Zero')) base_grad = 0.85;
                        
                        let ttop = 'CLEAN (Zero AMC Poisoning)';
                        if (ped > 15) ttop = 'CRITICAL DEFECT: Severe T-Topping Surface Capping!';
                        else if (ped > 8) ttop = 'WARNING: Surface Amine Poisoning Underway';
                        
                        document.getElementById('bak_chem_grad_l5').textContent = base_grad.toFixed(2) + ' / nm';
                        document.getElementById('bak_ttop_risk_l5').textContent = ttop;
                    
}
function updateLab_bake_6() {

                        const T = parseFloat(document.getElementById('bak_flow_temp_l6').value);
                        const t = parseFloat(document.getElementById('bak_flow_time_l6').value);
                        const cd0 = parseFloat(document.getElementById('bak_init_cd_l6').value);
                        
                        // Shrink rate scales exponentially with (T - 130)
                        const rate = 0.25 * Math.exp((T - 130) / 6.0); // nm/sec
                        const shrink = (rate * (t / 60.0) * 4.5).toFixed(1);
                        const cd_final = (cd0 - shrink).toFixed(1);
                        
                        let prof = 'Optimal Cylindrical Shrink';
                        if (cd_final < 30.0) prof = 'CRITICAL: Contact Hole Completely Pinched Closed!';
                        else if (T > 144) prof = 'WARNING: Severe Sidewall Slump / Asymmetry';
                        
                        document.getElementById('bak_final_cd_l6').textContent = cd_final + ' nm (-' + shrink + ' nm)';
                        document.getElementById('bak_prof_l6').textContent = prof;
                    
}
function updateLab_bake_7() {

                        const mode = document.getElementById('bak_mode_l7').value;
                        const pitch = parseFloat(document.getElementById('bak_euv_pitch_l7').value);
                        
                        let blur = 0.82;
                        let lwr = 1.18;
                        if (mode.includes('Standard Hotplate')) {
                            blur = 3.45;
                            lwr = 2.65;
                        } else if (mode.includes('Advanced Hotplate')) {
                            blur = 2.10;
                            lwr = 1.85;
                        } else if (mode.includes('Laser Spike Flash')) {
                            blur = 0.82;
                            lwr = 1.18;
                        } else if (mode.includes('Extreme Sub-ms')) {
                            blur = 0.45;
                            lwr = 0.95;
                        }
                        
                        let state = (lwr <= 1.4) ? 'Sub-2nm Logic Spec' : 'LWR High (Bridging Risk)';
                        document.getElementById('bak_blur_eff_l7').textContent = blur + ' nm';
                        document.getElementById('bak_lwr_pred_l7').textContent = lwr + ' nm (' + state + ')';
                    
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
    updateLab_bake_1();
    updateLab_bake_2();
    updateLab_bake_3();
    updateLab_bake_4();
    updateLab_bake_5();
    updateLab_bake_6();
    updateLab_bake_7();
    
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
