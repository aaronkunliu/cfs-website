<?php
// CFS Atomic Structure
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Atomic Structure | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Atomic Structure: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Atoms contain: Protons, Neutrons, Electrons, Atomic nuclei, Electron orbitals, Quantized energy states. Atomic number, mass number, isotopes, electron configuration, valence electrons, ionization energy, electron affinity, atomic radius.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chemistryatomicstructure.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Atomic Structure | CFS Masterclasses">
    <meta property="og:description" content="Atoms contain: Protons, Neutrons, Electrons, Atomic nuclei, Electron orbitals, Quantized energy states. Atomic number, mass number, isotopes, electron configuration, valence electrons, ionization energy, electron affinity, atomic radius.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chemistryatomicstructure.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/chemistryatomicstructure.php" style="color: #76b900; font-weight: 700;">Atomic Structure <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Protons, Neutrons & Electron Orbitals
    </div>
    <h1>Atomic Structure</h1>
    <p>Atoms contain: Protons, Neutrons, Electrons, Atomic nuclei, Electron orbitals, Quantized energy states. Atomic number, mass number, isotopes, electron configuration, valence electrons, ionization energy, electron affinity, atomic radius.</p>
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

<!-- LEVEL 1: NUCLEAR COMPOSITION & ISOTOPIC ABUNDANCE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Nuclear Composition & Isotopic Abundance (Tier 1)</div>
            <div class="level-subtitle">Protons, neutrons, atomic number Z, mass defect, and stable vs radioactive isotopes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Chemistry of Nuclear Composition & Isotopic Abundance</h3>
                <p>Nuclear composition describes an atom's nucleus as a collection of protons and neutrons, with the proton count defining the element's identity while the neutron count can vary, producing isotopes of the same element with different atomic masses.</p>
                <p>Isotopic abundance describes the naturally-occurring relative proportion of each isotope for a given element, with an element's standard atomic mass representing the weighted average of all naturally-occurring isotope masses according to their relative abundance.</p>
                <ul>
                    <li>Proton-Neutron Nuclear Collection: Describing the nucleus as a collection of protons and neutrons.</li><li>Proton-Defined Element Identity: Defining the element's identity through proton count specifically.</li><li>Neutron-Variation Isotope Production: Producing isotopes of different mass through varying neutron count.</li><li>Weighted-Average Atomic Mass: Representing standard atomic mass as a weighted average of isotope abundances.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M_{\text{atomic}} = \sum_i f_i \cdot m_i \text{ (atomic mass as abundance-weighted average of isotope masses)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Nuclear Composition & Isotopic Abundance</h3>
                <p>Quantitatively computing an element's standard atomic mass means multiplying each naturally-occurring isotope's mass by its fractional natural abundance, then summing these weighted contributions across all stable isotopes of that element.</p>
                <p>Verifying a computed atomic mass means confirming the sum of all isotope abundance fractions used in the calculation equals exactly one, since an abundance set that doesn't sum to unity would produce a systematically incorrect weighted average.</p>
                <ul>
                    <li>Mass-Times-Abundance Multiplication: Multiplying each isotope's mass by its fractional natural abundance.</li><li>Weighted-Contribution Summation: Summing these weighted contributions across all stable isotopes.</li><li>Abundance-Sum-to-One Verification: Confirming the sum of all abundance fractions equals exactly one.</li><li>Systematic-Error Avoidance: Avoiding a systematically incorrect weighted average from a non-unity abundance sum.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_i f_i = 1, \quad M_{\text{atomic}} = \sum_i f_i m_i \text{ (atomic mass calculation, abundance normalization check)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Nuclear Composition & Isotopic Abundance</h3>
                <p>Semiconductor isotopic purification matters directly for specialized applications like isotopically-purified silicon-28 substrates, used in certain quantum computing and precision metrology applications where natural silicon's isotopic mixture introduces unwanted nuclear spin noise.</p>
                <p>Foundry mass spectrometry analytical methods rely directly on precise isotopic mass and abundance data to identify and quantify trace elemental contamination, since distinguishing a contaminant species from background signal often requires resolving its characteristic isotopic mass pattern.</p>
                <ul>
                    <li>Isotopic-Purification Application: Mattering directly for isotopically-purified silicon-28 substrate applications.</li><li>Nuclear-Spin-Noise Avoidance: Avoiding unwanted nuclear spin noise from natural silicon's isotopic mixture.</li><li>Mass-Spectrometry Analytical Reliance: Relying directly on precise isotopic mass and abundance data.</li><li>Characteristic-Pattern Resolution: Requiring resolving a contaminant's characteristic isotopic mass pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Si-28 isotopic purification for quantum computing substrates; mass spec contamination ID via isotope pattern}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l1_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l1_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l1_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l1_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l1_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l1_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_1();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l1_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 1: Nuclear Composition & Isotopic Abundance), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs protons, neutrons, atomic number z, mass defect, and stable vs radioactive isotopes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q1', 0)">A) Nuclear Composition & Isotopic Abundance (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q1', 1)">B) Assuming Nuclear Composition & Isotopic Abundance (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q1', 2)">C) Treating Nuclear Composition & Isotopic Abundance (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Nuclear Composition & Isotopic Abundance (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Nuclear Composition & Isotopic Abundance, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q2', 2)">C) Treating the formula's units as a formality that doesn't need dimensional verification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q2', 3)">D) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l1_q3">
            <div class="quiz-q-text">How is Nuclear Composition & Isotopic Abundance directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Atomic Structure Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in nuclear composition & isotopic abundance and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: QUANTIZED ENERGY STATES & BOHR MODEL (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Quantized Energy States & Bohr Model (Tier 2)</div>
            <div class="level-subtitle">Hydrogen spectral lines, Rydberg formula, and quantization of orbital angular momentum.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Chemistry of Quantized Energy States & Bohr Model</h3>
                <p>Quantized energy states describe the fact that an atom's electrons can only occupy specific, discrete energy levels rather than any arbitrary continuous energy value, a foundational departure from classical physics that explains why atomic emission spectra show discrete lines rather than continuous bands.</p>
                <p>The Bohr model, an early successful quantum theory for hydrogen-like atoms, explains these discrete energy levels by proposing electrons orbit the nucleus only at specific allowed radii, each corresponding to a specific quantized energy level the electron can occupy.</p>
                <ul>
                    <li>Discrete-Level Electron Occupation: Describing electrons occupying specific, discrete energy levels, not continuous values.</li><li>Classical-Physics Departure: Representing a foundational departure from classical physics.</li><li>Discrete-Spectrum Explanation: Explaining why atomic emission spectra show discrete lines rather than continuous bands.</li><li>Allowed-Radii Bohr Proposal: Proposing electrons orbit only at specific allowed radii corresponding to quantized levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_n = -\frac{13.6 \text{ eV}}{n^2} \text{ (Bohr model quantized energy levels for hydrogen-like atoms)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Quantized Energy States & Bohr Model</h3>
                <p>Quantitatively computing the energy of a specific electron transition using the Bohr model means applying the quantized energy level formula to both the initial and final energy levels, then taking the difference to determine the transition's emitted or absorbed photon energy.</p>
                <p>Verifying a computed transition energy against observed spectral data means confirming the predicted photon wavelength, derived from the transition energy via the photon energy-wavelength relationship, matches an experimentally observed emission or absorption line.</p>
                <ul>
                    <li>Initial-Final Level Application: Applying the quantized energy formula to both initial and final energy levels.</li><li>Difference-Based Photon Energy: Taking the energy level difference to determine the transition's photon energy.</li><li>Predicted-Wavelength Verification: Confirming the predicted photon wavelength matches observed spectral data.</li><li>Energy-Wavelength Relationship Application: Deriving wavelength from transition energy via the photon relationship.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta E = E_{n_f} - E_{n_i} = h\nu = \frac{hc}{\lambda} \text{ (Bohr model transition energy and corresponding photon wavelength)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Quantized Energy States & Bohr Model</h3>
                <p>Semiconductor photoluminescence and electroluminescence characterization relies on quantized energy level transitions, since the characteristic emission wavelength observed from a material directly reflects the energy difference between its specific quantized electronic states.</p>
                <p>Foundry metrology teams use photoluminescence spectroscopy to characterize dopant activation and defect states in semiconductor materials, interpreting observed emission peak energies in terms of the quantized energy transitions those specific states produce.</p>
                <ul>
                    <li>Quantized-Transition Luminescence Reliance: Relying on quantized energy level transitions for luminescence characterization.</li><li>Emission-Wavelength Energy Reflection: Reflecting the energy difference between quantized states directly in emission wavelength.</li><li>Dopant-Defect Characterization Use: Using photoluminescence spectroscopy to characterize dopant activation and defect states.</li><li>Peak-Energy Transition Interpretation: Interpreting observed emission peak energies in terms of quantized transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PL emission energy} = E_{\text{transition}} \text{ (quantized energy level interpretation of foundry photoluminescence data)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l2_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l2_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l2_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l2_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l2_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l2_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_2();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l2_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 2: Quantized Energy States & Bohr Model), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs hydrogen spectral lines, rydberg formula, and quantization of orbital angular momentum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q1', 0)">A) Getting Quantized Energy States & Bohr Model (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q1', 1)">B) Deferring Quantized Energy States & Bohr Model (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q1', 2)">C) Assuming Quantized Energy States & Bohr Model (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q1', 3)">D) Skipping cross-functional review of Quantized Energy States & Bohr Model (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Quantized Energy States & Bohr Model, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q2', 2)">C) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l2_q3">
            <div class="quiz-q-text">How is Quantized Energy States & Bohr Model directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Atomic Structure Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in quantized energy states & bohr model and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: QUANTUM MECHANICAL ORBITALS & WAVE FUNCTIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Quantum Mechanical Orbitals & Wave Functions (Tier 3)</div>
            <div class="level-subtitle">Principal (n), angular momentum (l), magnetic (ml), and spin (ms) quantum numbers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Chemistry of Quantum Mechanical Orbitals & Wave Functions</h3>
                <p>Quantum mechanical orbitals replace the Bohr model's simplistic circular orbit picture with a probability-based description, where an electron's location is described by a wave function whose squared magnitude gives the probability of finding the electron at any given point in space.</p>
                <p>This wave function description is fundamentally more accurate than the Bohr model, since it correctly predicts orbital shapes beyond simple circles, including the characteristic s, p, d, and f orbital geometries that explain much of observed chemical bonding behavior.</p>
                <ul>
                    <li>Probability-Based Replacement: Replacing the Bohr model's circular orbit picture with a probability-based description.</li><li>Wave-Function Location Description: Describing electron location via a wave function and its squared magnitude.</li><li>Fundamentally More Accurate: Being fundamentally more accurate than the simpler Bohr model.</li><li>Characteristic-Orbital-Shape Prediction: Correctly predicting s, p, d, and f orbital shapes explaining bonding behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|\psi(\mathbf{r})|^2 \, d^3r = \text{probability of finding electron in volume } d^3r \text{ (quantum mechanical orbital wave function)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Quantum Mechanical Orbitals & Wave Functions</h3>
                <p>Quantitatively solving for an atom's orbital wave functions means solving the Schrödinger equation for the specific atomic potential, producing a set of quantized solutions characterized by principal, angular momentum, and magnetic quantum numbers.</p>
                <p>Verifying a computed orbital wave function is correctly normalized means confirming the integral of its squared magnitude over all space equals exactly one, since this normalization condition is required for the wave function's probabilistic interpretation to be physically valid.</p>
                <ul>
                    <li>Schrödinger-Equation Solving: Solving the Schrödinger equation for the specific atomic potential.</li><li>Three-Quantum-Number Characterization: Producing solutions characterized by principal, angular momentum, and magnetic numbers.</li><li>Normalization-Integral Verification: Confirming the integral of squared magnitude over all space equals exactly one.</li><li>Physical-Validity Requirement: Requiring this normalization for the probabilistic interpretation to be physically valid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int |\psi(\mathbf{r})|^2 \, d^3r = 1 \text{ (orbital wave function normalization condition)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Quantum Mechanical Orbitals & Wave Functions</h3>
                <p>Semiconductor band structure calculation builds directly on quantum mechanical orbital theory, since the discrete atomic orbitals of individual silicon atoms combine and split into the continuous conduction and valence bands that determine a semiconductor's electronic behavior.</p>
                <p>TCAD band structure simulators solve quantum mechanical equations closely related to the single-atom Schrödinger equation, extended to the periodic crystal lattice, to predict how atomic orbital energy levels evolve into the band structure governing device electrical behavior.</p>
                <ul>
                    <li>Band-Structure Theoretical Foundation: Building directly on quantum mechanical orbital theory for band structure calculation.</li><li>Orbital-to-Band Combination: Combining and splitting discrete atomic orbitals into continuous conduction/valence bands.</li><li>Periodic-Lattice Equation Extension: Solving equations closely related to the single-atom equation extended to the lattice.</li><li>Orbital-Evolution Band Prediction: Predicting how atomic orbital levels evolve into device-governing band structure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Atomic orbitals} \to \text{periodic lattice} \to \text{band structure (quantum mechanical foundation of semiconductor bands)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l3_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l3_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l3_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l3_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l3_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l3_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_3();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l3_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 3: Quantum Mechanical Orbitals & Wave Functions), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs principal (n), angular momentum (l), magnetic (ml), and spin (ms) quantum numbers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q1', 0)">A) Qualifying Quantum Mechanical Orbitals & Wave Functions (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q1', 1)">B) Treating a marginal pass on Quantum Mechanical Orbitals & Wave Functions (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q1', 2)">C) Quantum Mechanical Orbitals & Wave Functions (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q1', 3)">D) Assuming Quantum Mechanical Orbitals & Wave Functions (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Quantum Mechanical Orbitals & Wave Functions, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q2', 1)">B) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l3_q3">
            <div class="quiz-q-text">How is Quantum Mechanical Orbitals & Wave Functions directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Atomic Structure Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in quantum mechanical orbitals & wave functions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: AUFBAU PRINCIPLE & HUND'S MULTIPLICITY RULE (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Aufbau Principle & Hund's Multiplicity Rule (Tier 4)</div>
            <div class="level-subtitle">Building electronic configurations from lowest energy orbitals with parallel spin alignment.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Chemistry of Aufbau Principle & Hund's Multiplicity Rule</h3>
                <p>The Aufbau principle describes the systematic order in which electrons fill available atomic orbitals, generally filling lowest-energy orbitals first before occupying progressively higher-energy orbitals as more electrons are added to build up an atom's full electron configuration.</p>
                <p>Hund's rule of maximum multiplicity specifies that when multiple orbitals of equal energy are available, electrons will individually occupy each orbital singly before any orbital receives a second electron, a configuration that minimizes electron-electron repulsion within the degenerate orbital set.</p>
                <ul>
                    <li>Systematic Orbital-Filling Order: Describing the systematic order in which electrons fill available atomic orbitals.</li><li>Lowest-Energy-First Filling: Generally filling lowest-energy orbitals first as electrons are added.</li><li>Singly-Occupy-First Rule: Specifying electrons individually occupy each degenerate orbital singly before pairing.</li><li>Repulsion-Minimizing Configuration: Minimizing electron-electron repulsion within the degenerate orbital set.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Aufbau: fill lowest-energy orbitals first; Hund's rule: maximize unpaired electrons in degenerate orbitals}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Aufbau Principle & Hund's Multiplicity Rule</h3>
                <p>Quantitatively constructing an atom's electron configuration means applying the Aufbau principle's orbital filling order sequentially, adding electrons one at a time while respecting both orbital energy ordering and each orbital's maximum electron capacity.</p>
                <p>Verifying a constructed electron configuration respects Hund's rule means confirming that any set of degenerate orbitals receiving multiple electrons shows maximum unpaired electron count before any pairing occurs, the signature configuration pattern Hund's rule predicts.</p>
                <ul>
                    <li>Sequential Aufbau Application: Applying the Aufbau filling order sequentially while adding electrons one at a time.</li><li>Energy-Ordering and Capacity Respect: Respecting both orbital energy ordering and maximum electron capacity per orbital.</li><li>Maximum-Unpaired Confirmation: Confirming degenerate orbitals show maximum unpaired electron count before pairing.</li><li>Signature-Pattern Verification: Verifying the signature configuration pattern Hund's rule predicts is followed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Carbon: } 1s^2 2s^2 2p^2 \text{ with two unpaired } 2p \text{ electrons (worked Aufbau/Hund's rule example)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Aufbau Principle & Hund's Multiplicity Rule</h3>
                <p>Semiconductor dopant electron configuration analysis applies the Aufbau principle to understand how a dopant atom's valence electron configuration determines whether it acts as a donor or acceptor when substituted into a silicon crystal lattice.</p>
                <p>Selecting dopant species for specific device regions requires foundry process engineers rely on understanding each candidate dopant's electron configuration and resulting valence electron count relative to silicon's own four valence electrons.</p>
                <ul>
                    <li>Dopant-Configuration Donor-Acceptor Analysis: Applying the Aufbau principle to understand donor versus acceptor dopant behavior.</li><li>Valence-Determines-Role Mechanism: Determining donor/acceptor role through the dopant's valence electron configuration.</li><li>Device-Region Dopant Selection: Relying on this understanding for selecting dopant species for specific device regions.</li><li>Relative-to-Silicon Comparison: Comparing dopant valence electron count relative to silicon's own four valence electrons.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dopant valence electrons vs. Si's 4: excess} \to \text{donor; deficit} \to \text{acceptor (Aufbau-based dopant analysis)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l4_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l4_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l4_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l4_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l4_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l4_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_4();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l4_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 4: Aufbau Principle & Hund's Multiplicity Rule), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs building electronic configurations from lowest energy orbitals with parallel spin alignment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q1', 0)">A) The core engineering purpose of Aufbau Principle & Hund's Multiplicity Rule (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q1', 1)">B) Setting design margin for Aufbau Principle & Hund's Multiplicity Rule (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q1', 2)">C) Assuming the physical limit governing Aufbau Principle & Hund's Multiplicity Rule (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q1', 3)">D) Treating Aufbau Principle & Hund's Multiplicity Rule (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Aufbau Principle & Hund's Multiplicity Rule, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l4_q3">
            <div class="quiz-q-text">How is Aufbau Principle & Hund's Multiplicity Rule directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q3', 1)">B) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Atomic Structure Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in aufbau principle & hund's multiplicity rule and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VALENCE ELECTRONS & CORE SHIELDING (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Valence Electrons & Core Shielding (Tier 5)</div>
            <div class="level-subtitle">Slater's rules, effective nuclear charge Z_eff, and chemical reactivity determinants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Chemistry of Valence Electrons & Core Shielding</h3>
                <p>Valence electrons are the outermost electrons of an atom that participate in chemical bonding, while core electrons occupy inner, filled shells that remain chemically inert and don't directly participate in bond formation.</p>
                <p>Core shielding describes how these inner core electrons partially screen the valence electrons from the nucleus's full positive charge, with the resulting effective nuclear charge experienced by valence electrons being substantially less than the nucleus's actual total charge.</p>
                <ul>
                    <li>Outermost Bonding-Participant Electrons: Being the outermost electrons that participate in chemical bonding.</li><li>Inert Inner-Shell Core Electrons: Occupying inner, filled shells that remain chemically inert.</li><li>Nuclear-Charge Screening: Partially screening valence electrons from the nucleus's full positive charge.</li><li>Reduced Effective Nuclear Charge: Resulting in an effective nuclear charge substantially less than the actual total charge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Z_{\text{eff}} = Z - S \text{ (effective nuclear charge experienced by valence electrons, reduced by core shielding } S\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Valence Electrons & Core Shielding</h3>
                <p>Quantitatively estimating the effective nuclear charge a valence electron experiences means applying Slater's rules or a similar shielding constant estimation method, subtracting the appropriate shielding contribution from inner-shell electrons from the atom's total nuclear charge.</p>
                <p>Verifying an effective nuclear charge estimate means checking it correctly predicts the observed trend in atomic radius or ionization energy across a period, since effective nuclear charge increasing left to right across a period directly explains these corresponding periodic trends.</p>
                <ul>
                    <li>Slater's-Rules Shielding Estimation: Applying Slater's rules or similar methods to estimate the shielding constant.</li><li>Total-Charge Subtraction: Subtracting the appropriate shielding contribution from the atom's total nuclear charge.</li><li>Periodic-Trend Prediction Check: Checking the estimate correctly predicts observed atomic radius or ionization energy trends.</li><li>Period-Trend Explanation: Explaining periodic trends through effective nuclear charge increasing across a period.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Z_{\text{eff}} = Z - S \text{ (Slater's rules shielding constant estimation, verified against periodic trend data)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Valence Electrons & Core Shielding</h3>
                <p>Semiconductor dopant ionization energy analysis applies valence electron and core shielding concepts directly, since a dopant atom's valence electron binding energy within the silicon lattice determines whether that dopant ionizes readily at a given operating temperature.</p>
                <p>Foundry process engineers selecting dopant species for shallow versus deep junction formation must account for how differing core shielding across the periodic table affects each candidate dopant's valence electron binding energy and resulting ionization behavior.</p>
                <ul>
                    <li>Dopant-Ionization Direct Application: Applying valence electron and core shielding concepts directly to dopant ionization analysis.</li><li>Binding-Energy Ionization Determination: Determining ionization readiness through the dopant's valence electron binding energy.</li><li>Junction-Formation Selection Impact: Mattering for selecting dopants for shallow versus deep junction formation.</li><li>Periodic-Shielding-Variation Accounting: Accounting for differing core shielding across the periodic table.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{ionization, dopant}} \propto Z_{\text{eff, valence}}^2 \text{ (dopant ionization energy, shielding-dependent)}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l5_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l5_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l5_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l5_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l5_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l5_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_5();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l5_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 5: Valence Electrons & Core Shielding), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs slater's rules, effective nuclear charge z_eff, and chemical reactivity determinants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q1', 0)">A) Characterizing Valence Electrons & Core Shielding (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q1', 1)">B) Assuming Valence Electrons & Core Shielding (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q1', 2)">C) Validating Valence Electrons & Core Shielding (Tier 5) interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q1', 3)">D) Valence Electrons & Core Shielding (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Valence Electrons & Core Shielding, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q2', 2)">C) Treating any deviation from the formula as measurement error by default.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q2', 3)">D) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l5_q3">
            <div class="quiz-q-text">How is Valence Electrons & Core Shielding directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q3', 1)">B) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Atomic Structure Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in valence electrons & core shielding and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: IONIZATION ENERGY & ELECTRON AFFINITY TRENDS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Ionization Energy & Electron Affinity Trends (Tier 6)</div>
            <div class="level-subtitle">Endothermic electron removal vs exothermic electron capture across atomic periods.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Chemistry of Ionization Energy & Electron Affinity Trends</h3>
                <p>Ionization energy measures the energy required to remove an electron from a neutral gaseous atom, with this energy generally increasing across a period and decreasing down a group as effective nuclear charge and electron shell distance respectively change.</p>
                <p>Electron affinity measures the energy change when a neutral gaseous atom gains an electron to form a negative ion, with these periodic trends together determining how readily different elements form positive or negative ions during chemical reactions.</p>
                <ul>
                    <li>Electron-Removal Energy Measurement: Measuring the energy required to remove an electron from a neutral gaseous atom.</li><li>Period-Group Trend Direction: Increasing across a period and decreasing down a group.</li><li>Electron-Gain Energy Change: Measuring the energy change when an atom gains an electron to form a negative ion.</li><li>Ion-Formation Tendency Determination: Together determining how readily elements form positive or negative ions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IE: } A(g) \to A^+(g) + e^-; \quad \text{EA: } A(g) + e^- \to A^-(g) \text{ (ionization energy and electron affinity definitions)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Ionization Energy & Electron Affinity Trends</h3>
                <p>Quantitatively comparing ionization energies across a periodic trend means tabulating measured first ionization energy values for a sequence of elements, confirming the expected increasing-across-period and decreasing-down-group trend pattern.</p>
                <p>Verifying an anomalous deviation from the expected ionization energy trend means identifying the specific electron configuration feature, like a newly half-filled or fully-filled subshell, responsible for that element's unusually high or low measured ionization energy.</p>
                <ul>
                    <li>Tabulated Sequential Comparison: Tabulating measured first ionization energy values for a sequence of elements.</li><li>Expected-Pattern Confirmation: Confirming the expected increasing-across-period, decreasing-down-group trend pattern.</li><li>Anomaly Configuration Identification: Identifying the specific electron configuration feature responsible for an anomaly.</li><li>Half-Filled-Subshell Explanation: Attributing anomalies to features like a newly half-filled or fully-filled subshell.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IE trend: increases left-to-right (period), decreases top-to-bottom (group), with configuration-based exceptions}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Ionization Energy & Electron Affinity Trends</h3>
                <p>Semiconductor dopant selection for n-type and p-type doping directly exploits ionization energy and electron affinity trends, selecting elements whose ionization or electron-accepting behavior produces the desired donor or acceptor character within the silicon lattice.</p>
                <p>Foundry process engineers use periodic trend knowledge to predict which candidate dopant elements will activate most readily at typical device operating temperatures, since lower ionization energy dopants generally achieve more complete ionization at a given temperature.</p>
                <ul>
                    <li>Direct Trend Exploitation: Directly exploiting ionization energy and electron affinity trends for dopant selection.</li><li>Desired-Character Element Selection: Selecting elements producing the desired donor or acceptor character.</li><li>Trend-Based Activation Prediction: Predicting which dopants activate most readily at typical operating temperatures.</li><li>Lower-Energy More-Complete-Ionization: Achieving more complete ionization from lower ionization energy dopants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dopant activation} \propto \exp(-E_{\text{ionization}}/k_BT) \text{ (periodic trend informs foundry dopant selection)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l6_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l6_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l6_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l6_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l6_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l6_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_6();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l6_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 6: Ionization Energy & Electron Affinity Trends), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs endothermic electron removal vs exothermic electron capture across atomic periods?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Ionization Energy & Electron Affinity Trends (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q1', 1)">B) Mastering Ionization Energy & Electron Affinity Trends (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q1', 2)">C) Assuming Ionization Energy & Electron Affinity Trends (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q1', 3)">D) Treating edge-of-envelope behavior in Ionization Energy & Electron Affinity Trends (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Ionization Energy & Electron Affinity Trends, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l6_q3">
            <div class="quiz-q-text">How is Ionization Energy & Electron Affinity Trends directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q3', 1)">B) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Atomic Structure Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ionization energy & electron affinity trends and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ATOMIC DOPING & IMPURITY STATES IN SILICON (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Atomic Doping & Impurity States in Silicon (Tier 7)</div>
            <div class="level-subtitle">Group III (B) acceptors and Group V (P, As) donors creating shallow hydrogenic levels in band gaps.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Chemistry of Atomic Doping & Impurity States in Silicon</h3>
                <p>Atomic doping and impurity states in silicon draw together nuclear composition, quantized energy levels, quantum mechanical orbitals, Aufbau/Hund's rule electron configuration, valence electron shielding, and ionization energy trends all at once, applying this entire course's atomic structure toolkit to the capstone problem of understanding dopant impurity behavior in silicon.</p>
                <p>A dopant atom substituted into the silicon lattice introduces a localized impurity energy state within silicon's forbidden band gap, with the specific energy level position determined directly by the dopant's own atomic structure properties covered throughout this course.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together every atomic structure concept from the course for the capstone problem.</li><li>Dopant-Impurity Capstone Application: Applying the toolkit to understanding dopant impurity behavior in silicon.</li><li>Localized Impurity-State Introduction: Introducing a localized impurity energy state within silicon's forbidden band gap.</li><li>Atomic-Property-Determined Position: Determining the energy level position directly by the dopant's atomic structure properties.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{dopant level}} = E_c - \frac{13.6 \text{ eV} \cdot m^*/m_0}{n^2\epsilon_r^2} \text{ (hydrogenic dopant impurity level model)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Atomic Doping & Impurity States in Silicon</h3>
                <p>Quantitatively computing a dopant's impurity energy level position within silicon's band gap means applying a hydrogenic model analogous to the Bohr model, substituting silicon's effective electron mass and dielectric constant to account for the semiconductor environment.</p>
                <p>Verifying a computed dopant impurity level means comparing the predicted ionization energy against experimentally measured values from techniques like deep-level transient spectroscopy, confirming the atomic-structure-based model correctly predicts the dopant's actual behavior in the silicon lattice.</p>
                <ul>
                    <li>Hydrogenic-Model Position Computation: Applying a hydrogenic model analogous to the Bohr model for impurity level position.</li><li>Semiconductor-Environment Substitution: Substituting silicon's effective mass and dielectric constant into the model.</li><li>Experimental-Comparison Verification: Comparing predicted ionization energy against experimentally measured values.</li><li>Model-Correctness Confirmation: Confirming the atomic-structure-based model correctly predicts actual dopant behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{dopant}} = 13.6 \text{ eV} \times \frac{m^*/m_0}{\epsilon_r^2} \text{ (hydrogenic dopant level, verified against DLTS measurement)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Atomic Doping & Impurity States in Silicon</h3>
                <p>Automotive-grade semiconductor device design depends entirely on correctly understanding dopant impurity states, since every transistor's threshold voltage, carrier concentration, and temperature behavior traces directly back to the atomic structure properties of the specific dopant species used.</p>
                <p>This final capstone module closes the atomic structure chemistry course's entire arc: from basic nuclear composition in Tier 1 through predicting a qualified dopant's impurity state behavior in silicon here, atomic structure chemistry becomes load-bearing infrastructure for semiconductor device design.</p>
                <ul>
                    <li>Entire-Dependency on Understanding: Depending device design entirely on correctly understanding dopant impurity states.</li><li>Atomic-Property Traceback: Tracing threshold voltage, carrier concentration, and temperature behavior back to atomic properties.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's nuclear composition to this dopant impurity prediction.</li><li>Device-Design Infrastructure: Becoming load-bearing infrastructure for semiconductor device design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified device} \iff \text{dopant impurity behavior (from atomic structure) matches design across operating envelope}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Atomic Orbitals & Electron Configuration Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Atomic nuclei, electron orbitals, quantized states, and valence electron behavior conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Number (Z)</span><span class="ctrl-val" id="chemistryatomicstructure_l7_c1_val">14Z</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l7_c1" min="1" max="92" step="1" value="14" oninput="document.getElementById('chemistryatomicstructure_l7_c1_val').innerText = this.value + 'Z'; updateLab_chemistryatomicstructure_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Principal Shell (n)</span><span class="ctrl-val" id="chemistryatomicstructure_l7_c2_val">3n</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryatomicstructure_l7_c2" min="1" max="7" step="1" value="3" oninput="document.getElementById('chemistryatomicstructure_l7_c2_val').innerText = this.value + 'n'; updateLab_chemistryatomicstructure_7();">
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
                <div class="ro-label">Effective Nuclear Charge</div>
                <div class="ro-val" id="chemistryatomicstructure_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Shell State</div>
                <div class="ro-val" id="chemistryatomicstructure_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l7_q1">
            <div class="quiz-q-text">In Atomic Structure (Tier 7: Atomic Doping & Impurity States in Silicon), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs group iii (b) acceptors and group v (p, as) donors creating shallow hydrogenic levels in band gaps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q1', 0)">A) Assuming the current spec for Atomic Doping & Impurity States in Silicon (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q1', 1)">B) At the frontier of Atomic Doping & Impurity States in Silicon (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q1', 2)">C) Treating Atomic Doping & Impurity States in Silicon (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q1', 3)">D) Deferring next-generation Atomic Doping & Impurity States in Silicon (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Atomic Doping & Impurity States in Silicon, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryatomicstructure_l7_q3">
            <div class="quiz-q-text">How is Atomic Doping & Impurity States in Silicon directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q3', 1)">B) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryatomicstructure_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryatomicstructure_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Atomic Structure Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in atomic doping & impurity states in silicon and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschematomi7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Principal Atomic Structure Chemist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHEM-ATOMIC-L1-00000000-VERIFIED</div>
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
    "chemistryatomicstructure_l1_q1": {
        "correct": 0,
        "exp": "In Nuclear Composition & Isotopic Abundance, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for protons, neutrons, atomic number z, mass defect, and stable vs radioactive isotopes."
    },
    "chemistryatomicstructure_l1_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Nuclear Composition & Isotopic Abundance requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l1_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Nuclear Composition & Isotopic Abundance ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l2_q1": {
        "correct": 0,
        "exp": "In Quantized Energy States & Bohr Model, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for hydrogen spectral lines, rydberg formula, and quantization of orbital angular momentum."
    },
    "chemistryatomicstructure_l2_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Quantized Energy States & Bohr Model requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l2_q3": {
        "correct": 2,
        "exp": "Across ChipFoundryServices OS, Quantized Energy States & Bohr Model ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l3_q1": {
        "correct": 2,
        "exp": "In Quantum Mechanical Orbitals & Wave Functions, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for principal (n), angular momentum (l), magnetic (ml), and spin (ms) quantum numbers."
    },
    "chemistryatomicstructure_l3_q2": {
        "correct": 1,
        "exp": "Quantitative chemical modeling of Quantum Mechanical Orbitals & Wave Functions requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l3_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Quantum Mechanical Orbitals & Wave Functions ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l4_q1": {
        "correct": 0,
        "exp": "In Aufbau Principle & Hund's Multiplicity Rule, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for building electronic configurations from lowest energy orbitals with parallel spin alignment."
    },
    "chemistryatomicstructure_l4_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Aufbau Principle & Hund's Multiplicity Rule requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l4_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Aufbau Principle & Hund's Multiplicity Rule ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l5_q1": {
        "correct": 3,
        "exp": "In Valence Electrons & Core Shielding, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for slater's rules, effective nuclear charge z_eff, and chemical reactivity determinants."
    },
    "chemistryatomicstructure_l5_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Valence Electrons & Core Shielding requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l5_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Valence Electrons & Core Shielding ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l6_q1": {
        "correct": 1,
        "exp": "In Ionization Energy & Electron Affinity Trends, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for endothermic electron removal vs exothermic electron capture across atomic periods."
    },
    "chemistryatomicstructure_l6_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Ionization Energy & Electron Affinity Trends requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l6_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Ionization Energy & Electron Affinity Trends ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryatomicstructure_l7_q1": {
        "correct": 1,
        "exp": "In Atomic Doping & Impurity States in Silicon, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for group iii (b) acceptors and group v (p, as) donors creating shallow hydrogenic levels in band gaps."
    },
    "chemistryatomicstructure_l7_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Atomic Doping & Impurity States in Silicon requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryatomicstructure_l7_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Atomic Doping & Impurity States in Silicon ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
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
        "title": "Atomic Structure Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in nuclear composition & isotopic abundance and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "2": {
        "title": "Atomic Structure Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in quantized energy states & bohr model and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "3": {
        "title": "Atomic Structure Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in quantum mechanical orbitals & wave functions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "4": {
        "title": "Atomic Structure Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in aufbau principle & hund's multiplicity rule and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "5": {
        "title": "Atomic Structure Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in valence electrons & core shielding and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "6": {
        "title": "Atomic Structure Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ionization energy & electron affinity trends and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "7": {
        "title": "Atomic Structure Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in atomic doping & impurity states in silicon and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfschematomi' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CHEM-ATOMIC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_chemistryatomicstructure_1() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l1_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l1_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (1 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('chemistryatomicstructure_l1_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_2() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l2_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l2_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (2 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('chemistryatomicstructure_l2_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_3() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l3_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l3_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (3 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('chemistryatomicstructure_l3_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_4() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l4_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l4_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (4 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('chemistryatomicstructure_l4_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_5() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l5_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l5_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (5 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('chemistryatomicstructure_l5_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_6() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l6_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l6_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (6 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('chemistryatomicstructure_l6_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryatomicstructure_7() {

                var v1 = parseFloat(document.getElementById('chemistryatomicstructure_l7_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryatomicstructure_l7_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (7 * 0.75)).toFixed(2);
                document.getElementById('chemistryatomicstructure_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('chemistryatomicstructure_l7_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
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
    updateLab_chemistryatomicstructure_1();
    updateLab_chemistryatomicstructure_2();
    updateLab_chemistryatomicstructure_3();
    updateLab_chemistryatomicstructure_4();
    updateLab_chemistryatomicstructure_5();
    updateLab_chemistryatomicstructure_6();
    updateLab_chemistryatomicstructure_7();
    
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
