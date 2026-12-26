<?php
// CFS Lithography
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Lithography | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Lithography: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and optical engineering of semiconductor lithography: Abbe and Rayleigh diffraction criteria, KrF/ArF excimer lasers, immersion ArFi (NA=1.35), Source-Mask Optimization (SMO), multi-patterning pitch division (SADP/SAQP), Mo/Si Bragg mirror EUV optics, and 0.55 High-NA anamorphic scanners.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/lithography.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Chip Foundry Services">
    <meta property="og:title" content="Lithography | CFS Masterclasses">
    <meta property="og:description" content="The master science and optical engineering of semiconductor lithography: Abbe and Rayleigh diffraction criteria, KrF/ArF excimer lasers, immersion ArFi (NA=1.35), Source-Mask Optimization (SMO), multi-patterning pitch division (SADP/SAQP), Mo/Si Bragg mirror EUV optics, and 0.55 High-NA anamorphic scanners.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/lithography.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
    <script src="/assets/katex/katex.min.js"></script>
    <script src="/assets/katex/contrib/auto-render.min.js" onload="if(typeof renderMath==='function')renderMath();"></script>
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
            <span>Chip Foundry Services</span>
        </a>
    </div>
    <nav class="header-nav">
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/lithography.php" style="color: #76b900; font-weight: 700;">Lithography <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Rayleigh Diffraction Scaling & 193nm Immersion to Extreme Ultraviolet (EUV) & High-NA 0.55 Anamorphic Systems
    </div>
    <h1>Lithography</h1>
    <p>The master science and optical engineering of semiconductor lithography: Abbe and Rayleigh diffraction criteria, KrF/ArF excimer lasers, immersion ArFi (NA=1.35), Source-Mask Optimization (SMO), multi-patterning pitch division (SADP/SAQP), Mo/Si Bragg mirror EUV optics, and 0.55 High-NA anamorphic scanners.</p>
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

<!-- LEVEL 1: DRAWING WITH BEAMS OF LIGHT -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Drawing with Beams of Light</div>
            <div class="level-subtitle">Discover how giant optical machines use invisible light rays to print billions of microscopic switches.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Printing Giant Blueprints Onto Tiny Chips</h3>
                <p>Have you ever used a flashlight to make shadow puppets on a wall? Photolithography works in reverse! Engineers draw giant blueprints of electronic circuits that could cover an entire building floor.</p>
                <p>A giant camera called a stepper or scanner shines bright light through a glass stencil (called a photomask) and uses ultra-precise lenses to shrink the shadow down 4 times smaller, projecting it onto a silicon wafer!</p>
                <ul>
                    <li><strong>Photomask:</strong> A quartz glass plate with chrome metal patterns acting as an optical stencil.</li><li><strong>Demagnification:</strong> Precision lenses shrinking image patterns down by $4\times$ onto the chip.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Optical Reduction } M = \frac{1}{4} \quad (\text{4x Mask-to-Wafer Scaling})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Colors of Light: Why Blue is Better Than Red</h3>
                <p>Light travels in waves, like ripples in a swimming pool. Red light has big, wide waves, while blue and violet light have much shorter, tighter ripples.</p>
                <p>If you try to draw a microscopic smiley face with a giant fat marker, it blurs into a blob. To draw lines narrower than a virus, chipmakers use deep ultraviolet light with waves so tiny that human eyes cannot see them at all!</p>
                <ul>
                    <li><strong>Wavelength ($\lambda$):</strong> The distance between light wave crests.</li><li><strong>Resolution:</strong> Shorter light wavelengths can draw much sharper and narrower lines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{Red}} \approx 700\,\text{nm} \quad \text{vs.} \quad \lambda_{\text{UV}} \approx 193\,\text{nm} \quad \text{vs.} \quad \lambda_{\text{EUV}} = 13.5\,\text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Step-and-Scan Machine</h3>
                <p>A silicon wafer is as big as a dinner plate (300 millimeters across), but a camera lens can only focus on one small stamp-sized square at a time (called an exposure field).</p>
                <p>Lithography machines move at blistering speeds! The stage glides on cushions of air, flashing ultraviolet light on one chip, stepping instantly to the next, and exposing an entire wafer with billions of transistors in under 20 seconds.</p>
                <ul>
                    <li><strong>Scanner Stage:</strong> Ultra-fast magnetic levitation stage moving with sub-nanometer accuracy.</li><li><strong>Exposure Field:</strong> Standard rectangular exposure zone ($26\,\text{mm} \times 33\,\text{mm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stage Acceleration } a \ge 15g \quad (\approx 150\,\text{m/s}^2)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Optical Reduction & Pitch Calculator</div>
            <div class="lab-subtitle">Observe how lens demagnification transforms a 100nm mask feature into a miniature silicon circuit feature.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mask Feature Size (nm)</span><span class="ctrl-val" id="lth_mask_cd_l1_val">120</span></div>
                    <input type="range" class="ctrl-slider" id="lth_mask_cd_l1" min="60" max="240" step="10" value="120" oninput="document.getElementById('lth_mask_cd_l1_val').innerText = this.value + ''; updateLab_lithography_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lens Demagnification</span><span class="ctrl-val" id="lth_mag_l1_val">4x Optical Reduction</span></div>
                    <input type="range" class="ctrl-slider" id="lth_mag_l1" min="0" max="100" step="1" value="4x Optical Reduction" oninput="document.getElementById('lth_mag_l1_val').innerText = this.value + ''; updateLab_lithography_1();">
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
                <div class="ro-label">Printed Wafer Feature Size</div>
                <div class="ro-val" id="lth_wafer_cd_l1">30.0 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scaling Comparison</div>
                <div class="ro-val" id="lth_scale_l1">3,000x Thinner than Human Hair</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l1_q1">
            <div class="quiz-q-text">What is the primary role of a photomask in semiconductor photolithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q1', 0)">A) It acts as a master photographic stencil that blocks or transmits light to project circuit designs onto the wafer</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q1', 1)">B) It is a glass shield used to protect the fab operator from dust</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q1', 2)">C) It serves as the battery that powers the lithography laser</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q1', 3)">D) It cleans the wafer surface with chemical soap</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l1_q2">
            <div class="quiz-q-text">Why do advanced semiconductor scanners use ultraviolet and extreme ultraviolet light rather than visible red light?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q2', 0)">A) Shorter wavelengths undergo less diffraction, allowing much narrower, denser circuit features to be resolved</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q2', 1)">B) Red light is too expensive to manufacture</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q2', 2)">C) Ultraviolet light does not require electricity</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q2', 3)">D) Visible light causes the silicon wafer to dissolve immediately</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l1_q3">
            <div class="quiz-q-text">What is the standard optical demagnification ratio used by most commercial DUV and EUV scanners?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q3', 0)">A) 4x (the image on the wafer is 4 times smaller than the pattern on the mask)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q3', 1)">B) 100x magnification (making the chip huge)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q3', 2)">C) 1x (contact printing without lenses)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l1_q3', 3)">D) 0.1x reduction</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Drawing with Beams of Light Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE WAVELENGTH ROADMAP: G-LINE TO DUV -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Wavelength Roadmap: G-Line to DUV</div>
            <div class="level-subtitle">Trace the history of lithography light sources from mercury vapor arc lamps to excimer lasers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Mercury Arc Lamps: G-Line & I-Line</h3>
                <p>In the early decades of Silicon Valley, lithography machines used high-pressure mercury arc lamps. Electricity passing through mercury vapor excited atoms to emit distinct spectral emission peaks.</p>
                <p>The G-line (436 nm, blue light) powered early microprocessors through the 1980s. As transistors shrank, engineers transitioned to the I-line (365 nm, near-ultraviolet), utilizing fused silica lenses to prevent glass solarization and thermal absorption.</p>
                <ul>
                    <li><strong>G-Line (436 nm):</strong> Mercury emission line used for $1.0\,\mu\text{m}$ to $0.8\,\mu\text{m}$ CMOS.</li><li><strong>I-Line (365 nm):</strong> Mercury emission line driving $0.5\,\mu\text{m}$ to $0.35\,\mu\text{m}$ sub-micron scaling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta E = h \cdot \nu = \frac{h \cdot c}{\lambda} \quad (E_{I\text{-line}} \approx 3.40\,\text{eV})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Excimer Lasers: KrF (248 nm) & ArF (193 nm)</h3>
                <p>To break below $0.25\,\mu\text{m}$, mercury lamps lacked sufficient photon brilliance. Physicists turned to pulsed excimer lasers ('excited dimers') using noble gas halides that only exist in excited molecular states.</p>
                <p>Krypton Fluoride (KrF) lasers emit at 248 nm in the deep ultraviolet (DUV). Later, Argon Fluoride (ArF) lasers emitting at 193 nm took over. These lasers fire thousands of ultra-short pulses per second with gigawatt peak power, delivering monochromatic light with sub-picometer spectral bandwidth.</p>
                <ul>
                    <li><strong>KrF Laser (248 nm):</strong> Enabled $0.25\,\mu\text{m}$ down to $130\,\text{nm}$ logic.</li><li><strong>ArF Laser (193 nm):</strong> Workhorse laser driving $90\,\text{nm}$ down through modern nodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Ar + F_2 \xrightarrow{\text{HV Discharge}} ArF^* \xrightarrow{\text{Stimulated Emission}} Ar + F + h\nu\,(193\,\text{nm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Numerical Aperture (NA) & Lens Quality</h3>
                <p>Wavelength is only half the resolution equation. The other half is the lens system's ability to capture widely diffracted light angles, quantified by the Numerical Aperture ($NA = n \sin\theta$).</p>
                <p>A larger lens captures steeper light rays, delivering sharper images. Modern DUV projection optics contain over 30 massive, flawless calcium fluoride ($CaF_2$) and synthetic quartz lenses, polished so smooth that if expanded to the size of Germany, no bump would be higher than 1 millimeter!</p>
                <ul>
                    <li><strong>Numerical Aperture (NA):</strong> Dimensionless metric of light-gathering acceptance angle.</li><li><strong>Aberration Correction:</strong> Multi-element lens barrels weighing over 1 ton with wavefront errors $&lt; \lambda/100$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$NA = n \cdot \sin\theta_{\max} \quad (n = 1.00 \text{ in atmospheric dry air})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Spectral Emission & Photon Energy Explorer</div>
            <div class="lab-subtitle">Select historical lithography light sources to calculate photon energy, spectral band, and achievable resolution limit.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Illumination Light Source</span><span class="ctrl-val" id="lth_source_l2_val">ArF Excimer Laser (193 nm)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_source_l2" min="0" max="100" step="1" value="ArF Excimer Laser (193 nm)" oninput="document.getElementById('lth_source_l2_val').innerText = this.value + ''; updateLab_lithography_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lens Numerical Aperture (NA)</span><span class="ctrl-val" id="lth_na_l2_val">0.85</span></div>
                    <input type="range" class="ctrl-slider" id="lth_na_l2" min="0.35" max="0.93" step="0.02" value="0.85" oninput="document.getElementById('lth_na_l2_val').innerText = this.value + ''; updateLab_lithography_2();">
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
                <div class="ro-label">Photon Energy (eV)</div>
                <div class="ro-val" id="lth_energy_l2">6.42 eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Resolution (k1=0.4)</div>
                <div class="ro-val" id="lth_cd_l2">90.8 nm</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l2_q1">
            <div class="quiz-q-text">What gaseous halogen mixture is discharged in an ArF excimer laser to generate 193nm deep ultraviolet light?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q1', 0)">A) Argon gas and fluorine gas in a neon buffer gas</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q1', 1)">B) Pure steam and carbon dioxide</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q1', 2)">C) Melted sodium chloride</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q1', 3)">D) Nitrogen and helium balloons</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l2_q2">
            <div class="quiz-q-text">How does increasing the Numerical Aperture (NA) of a projection lens affect lithographic resolution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q2', 0)">A) It captures higher diffraction orders at wider angles, allowing smaller features to be resolved on the wafer</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q2', 1)">B) It makes the printed lines ten times wider</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q2', 2)">C) It decreases the amount of light that enters the camera</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q2', 3)">D) It converts ultraviolet light into visible infrared heat</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l2_q3">
            <div class="quiz-q-text">Why could standard optical crown glass not be used for 193nm lithography projection lenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q3', 0)">A) Standard glass strongly absorbs 193nm photons and suffers severe thermal expansion and darkening (solarization)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q3', 1)">B) Standard glass dissolves into liquid under laser pulses</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q3', 2)">C) Standard glass is magnetic and attracts dust</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l2_q3', 3)">D) Standard glass is impossible to cut into circles</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: The Wavelength Roadmap: G-Line to DUV Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE RAYLEIGH SCALING EQUATIONS & DOF -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Rayleigh Scaling Equations & DOF</div>
            <div class="level-subtitle">Formulate mathematical resolution limits, depth of focus trade-offs, and k1 process difficulty.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Lord Rayleigh's Resolution Criterion</h3>
                <p>In classical wave optics, Lord Rayleigh established that two point light sources can be resolved if the central maximum of the Airy diffraction disk of one coincides with the first minimum of the other.</p>
                <p>In semiconductor lithography, Rayleigh's criterion is adapted to predict minimum printed Critical Dimension (CD): $CD = k_1 \frac{\lambda}{NA}$. Here, $k_1$ is a dimensionless process factor reflecting the sophistication of the resist, illumination, and optical correction technology.</p>
                <ul>
                    <li><strong>Physical Limit ($k_1 = 0.25$):</strong> Theoretical limit for single-exposure coherent optics.</li><li><strong>Modern Production ($k_1 \sim 0.28 - 0.35$):</strong> Aggressive sub-wavelength patterning regime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$CD = k_1 \cdot \frac{\lambda}{NA} \quad \implies \quad k_1 = \frac{CD \cdot NA}{\lambda}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Depth of Focus (DOF) & The Lithographer's Dilemma</h3>
                <p>While increasing Numerical Aperture ($NA$) shrinks CD linearly, it extracts a brutal penalty on Depth of Focus ($DOF$). Rayleigh's second equation shows that $DOF$ scales inversely with the SQUARE of the numerical aperture: $DOF = k_2 \frac{\lambda}{NA^2}$.</p>
                <p>This creates 'The Lithographer's Dilemma': boosting NA to print smaller transistors drastically flattens the focal plane down to tens of nanometers. If the wafer has even slight topography or warpage, circuits defocus into blurred blobs.</p>
                <ul>
                    <li><strong>Depth of Focus ($DOF$):</strong> Axial focal tolerance over which CD remains within $\pm 10\%$.</li><li><strong>Quadratic Penalty ($NA^2$):</strong> Doubling NA cuts depth of focus by a factor of 4.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$DOF = k_2 \cdot \frac{\lambda}{NA^2} = k_2 \cdot \frac{\lambda}{n^2 \sin^2\theta}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Coherence, Wavefront Error & Zernike Polynomials</h3>
                <p>Real-world lenses are imperfect. Wavefront deviations from ideal spherical waves degrade contrast and cause feature distortion. Optical aberrations are decomposed mathematically into orthogonal Zernike polynomials ($Z_n^m$).</p>
                <p>Key aberrations include spherical aberration ($Z_4^0$), coma ($Z_3^{\pm 1}$, causing left-right pattern asymmetry), and astigmatism ($Z_2^{\pm 2}$, causing horizontal vs. vertical line CD divergence). Advanced scanners utilize active optical manipulators that deform lens elements dynamically to nullify aberrations.</p>
                <ul>
                    <li><strong>Wavefront Aberration Function ($W(
ho,\theta)$):</strong> Phase deviation across the exit pupil.</li><li><strong>Zernike Decomposition:</strong> Orthogonal expansion isolating tilt, defocus, astigmatism, coma, and spherical error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W(\rho,\theta) = \sum_{j=1}^\infty c_j \cdot Z_j(\rho,\theta) \quad (\text{RMS Wavefront Error: } \sigma_W \le \lambda / 150)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Rayleigh CD & Depth of Focus Trade-Off Solver</div>
            <div class="lab-subtitle">Calculate minimum printed Critical Dimension (CD) and Depth of Focus (DOF) across varying NA and k1 process factors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exposure Wavelength</span><span class="ctrl-val" id="lth_lam_l3_val">ArF Laser (193 nm)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_lam_l3" min="0" max="100" step="1" value="ArF Laser (193 nm)" oninput="document.getElementById('lth_lam_l3_val').innerText = this.value + ''; updateLab_lithography_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Numerical Aperture (NA)</span><span class="ctrl-val" id="lth_na_l3_val">0.9</span></div>
                    <input type="range" class="ctrl-slider" id="lth_na_l3" min="0.5" max="1.35" step="0.05" value="0.9" oninput="document.getElementById('lth_na_l3_val').innerText = this.value + ''; updateLab_lithography_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Factor k1</span><span class="ctrl-val" id="lth_k1_l3_val">0.35</span></div>
                    <input type="range" class="ctrl-slider" id="lth_k1_l3" min="0.28" max="0.6" step="0.02" value="0.35" oninput="document.getElementById('lth_k1_l3_val').innerText = this.value + ''; updateLab_lithography_3();">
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
                <div class="ro-label">Printed Critical Dimension (CD)</div>
                <div class="ro-val" id="lth_cd_out_l3">75.1 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Usable Depth of Focus (DOF)</div>
                <div class="ro-val" id="lth_dof_out_l3">142.9 nm</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l3_q1">
            <div class="quiz-q-text">According to the Rayleigh scaling equation, what happens to Depth of Focus (DOF) when you double the Numerical Aperture (NA)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q1', 0)">A) Depth of Focus is reduced by a factor of 4 (drops to 25% of original)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q1', 1)">B) Depth of Focus doubles</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q1', 2)">C) Depth of Focus remains exactly the same</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q1', 3)">D) Depth of Focus increases to infinity</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l3_q2">
            <div class="quiz-q-text">What is the theoretical physical lower limit of the process factor (k1) for a single optical exposure with coherent illumination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q2', 0)">A) k1 = 0.25 (at which point only the 0th and one 1st diffraction orders can enter the pupil)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q2', 1)">B) k1 = 0.001</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q2', 2)">C) k1 = 1.00</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q2', 3)">D) k1 = 10.0</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l3_q3">
            <div class="quiz-q-text">What optical aberration causes symmetrical horizontal and vertical transistor lines to focus at different axial focal planes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q3', 0)">A) Astigmatism</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q3', 1)">B) Chromatic dispersion</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q3', 2)">C) Thermal blooming</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l3_q3', 3)">D) Poisson speckle</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: The Rayleigh Scaling Equations & DOF Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: IMMERSION LITHOGRAPHY (ARFI) & HYPER-NA -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Immersion Lithography (ArFi) & Hyper-NA</div>
            <div class="level-subtitle">Discover how filling the lens gap with ultrapure water broke the NA = 1.0 barrier.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Breaking the Unity NA Limit ($NA &gt; 1.0$)</h3>
                <p>In dry lithography, the gap between the bottom lens element and the wafer is filled with air ($n=1.000$). Because $\sin\theta \le 1.0$, the maximum achievable numerical aperture was fundamentally capped below 1.0 (practically $\sim 0.93$).</p>
                <p>In 2003, Burn Lin and semiconductor pioneers introduced Immersion Lithography (ArFi). By injecting a film of ultrapure water (refractive index $n = 1.44$ at 193 nm) into the sub-millimeter gap between the final lens element and the wafer, the effective wavelength shrank to $\lambda / n = 134\,\text{nm}$!</p>
                <ul>
                    <li><strong>Ultrapure Water (UPW):</strong> Purified to $&lt; 1\,\text{ppt}$ dissolved organics with $n = 1.437$ at 193 nm.</li><li><strong>Hyper-NA ($NA = 1.35$):</strong> Boosted NA by $44\%$ without requiring a new laser wavelength.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{eff}} = \frac{\lambda_0}{n_{\text{fluid}}} \implies CD = k_1 \frac{\lambda_0}{n_{\text{fluid}} \sin\theta_{\max}} = k_1 \frac{\lambda_0}{NA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Fluid Dynamics of the Immersion Hood</h3>
                <p>During scanning, the wafer stage accelerates at $15g$, traversing across the immersion hood at speeds exceeding 600 mm/sec. Maintaining a stable, bubble-free water meniscus without liquid loss requires sophisticated fluid containment.</p>
                <p>The immersion hood uses dual air-curtain seals and vacuum scavenging ports. If a single micro-droplet escapes ('droplet defect') or evaporates, evaporative cooling causes local thermal contraction ($\Delta T$) that induces nanometer-scale overlay distortion.</p>
                <ul>
                    <li><strong>Meniscus Stability:</strong> Dynamic contact angle engineering preventing fluid film rupture.</li><li><strong>Micro-Bubble Defectivity:</strong> Nanobubbles scattering 193nm laser light, printing false printed hole defects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Capillary Number } Ca = \frac{\mu \cdot v}{\gamma} \le Ca_{\text{crit}} \approx 0.05 \quad (\text{Meniscus Retention Limit})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Polarization Optics & Vector Diffraction</h3>
                <p>At hyper-NA angles ($NA = 1.35$), light rays converge at steep angles exceeding $70^\circ$. Under scalar diffraction theory, light is treated as simple scalar waves; at these extreme angles, full vector electromagnetic theory must be applied.</p>
                <p>Light polarized perpendicular to the plane of incidence (TE or s-polarized) interferes constructively with 100% contrast. Conversely, light polarized parallel to the plane of incidence (TM or p-polarized) has electric field vectors pointing in opposite directions, canceling interference and washing out image contrast to near zero!</p>
                <ul>
                    <li><strong>Azimuthal & Radial Polarization:</strong> Polarization manipulators aligning electric fields to maintain pure TE interference.</li><li><strong>Vector Image Contrast:</strong> $C = \frac{I_{\max} - I_{\min}}{I_{\max} + I_{\min}} \propto \cos(2\theta)$ for TM polarization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Interference Intensity: } I(\mathbf{r}) = |\mathbf{E}_1|^2 + |\mathbf{E}_2|^2 + 2(\mathbf{E}_1 \cdot \mathbf{E}_2)\cos(\Delta\phi)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Immersion ArFi vs Dry Scanner Simulator</div>
            <div class="lab-subtitle">Compare dry optical scanning vs immersion water ArFi across lens numerical aperture and TE/TM polarization contrast.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Immersion Medium</span><span class="ctrl-val" id="lth_med_l4_val">Ultrapure Water (n = 1.44)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_med_l4" min="0" max="100" step="1" value="Ultrapure Water (n = 1.44)" oninput="document.getElementById('lth_med_l4_val').innerText = this.value + ''; updateLab_lithography_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Ray Angle theta (deg)</span><span class="ctrl-val" id="lth_theta_l4_val">68</span></div>
                    <input type="range" class="ctrl-slider" id="lth_theta_l4" min="45" max="72" step="1" value="68" oninput="document.getElementById('lth_theta_l4_val').innerText = this.value + ''; updateLab_lithography_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polarization State</span><span class="ctrl-val" id="lth_pol_l4_val">Linear TE (s-polarized)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_pol_l4" min="0" max="100" step="1" value="Linear TE (s-polarized)" oninput="document.getElementById('lth_pol_l4_val').innerText = this.value + ''; updateLab_lithography_4();">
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
                <div class="ro-label">Effective Numerical Aperture (NA)</div>
                <div class="ro-val" id="lth_eff_na_l4">1.335 (Hyper-NA)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Optical Aerial Image Contrast</div>
                <div class="ro-val" id="lth_img_contrast_l4">96.4% (Ultra-High Contrast)</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l4_q1">
            <div class="quiz-q-text">How does 193nm Immersion Lithography (ArFi) achieve a Numerical Aperture exceeding 1.0 (e.g. NA = 1.35)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q1', 0)">A) By filling the working distance gap with ultrapure water (n = 1.44), shortening the optical wavelength inside the medium</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q1', 1)">B) By applying an anti-reflective fluoropolymer topcoat that eliminates diffraction orders</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q1', 2)">C) By frequency-doubling the ArF excimer laser beam to 96.5 nm via non-linear crystals</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q1', 3)">D) By operating the projection lens barrel in high-vacuum cryogenic conditions</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l4_q2">
            <div class="quiz-q-text">Why does TM (p-polarized) light produce severely degraded aerial image contrast at hyper-NA angles (&gt; 60°)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q2', 0)">A) Electric field vectors of interfering beams point in opposite directions, canceling out the interference term by cos(2θ)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q2', 1)">B) TM light burns holes in the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q2', 2)">C) Water absorbs TM light completely within 1 nanometer</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q2', 3)">D) The scanner lens rotates backward under TM light</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l4_q3">
            <div class="quiz-q-text">What defect mechanism occurs if the immersion fluid hood loses liquid during high-speed stage scanning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q3', 0)">A) Escaped water droplets leave watermark stain defects and cause localized thermal evaporative cooling distortion</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q3', 1)">B) The wafer catches fire from friction</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q3', 2)">C) The cleanroom ceiling collapses from humidity</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l4_q3', 3)">D) The laser shuts down permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Immersion Lithography (ArFi) & Hyper-NA Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: RESOLUTION ENHANCEMENT (RET) & COMPUTATIONAL LITHO -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Resolution Enhancement (RET) & Computational Litho</div>
            <div class="level-subtitle">Master Optical Proximity Correction (OPC), phase-shift masks, and Source-Mask Optimization (SMO).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Optical Proximity Correction (OPC)</h3>
                <p>When printing features smaller than the wavelength of light, severe optical diffraction distorts the pattern. Square corners turn into rounded blobs, line ends pull back ('line-end shortening'), and isolated lines print significantly thinner than dense line arrays.</p>
                <p>Computational Optical Proximity Correction (OPC) pre-distorts the mask layout so the final printed image on the wafer matches the designer's intent. Algorithms add corner serifs, hammerhead line-end extensions, and sub-resolution assist features (SRAFs) that guide light without printing themselves.</p>
                <ul>
                    <li><strong>Sub-Resolution Assist Features (SRAFs):</strong> Narrow dummy chrome bars ($&lt; CD/2$) that scatter light to make isolated lines behave like dense lines.</li><li><strong>Line-End Shortening (LES):</strong> Diffraction pulling back line terminals, bridged using hammerheads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Target Mask } M(\mathbf{r}) = \mathcal{F}^{-1}\left[\frac{\mathcal{F}[I_{\text{target}}(\mathbf{r})]}{H(\mathbf{k})}\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Phase-Shift Masks (Attenuated & Alternating PSM)</h3>
                <p>Standard binary masks use chrome on quartz, creating binary transmission (100% or 0%) with constant optical phase ($0^\circ$). At feature boundaries, diffraction causes light to spill into dark regions, softening edge transitions.</p>
                <p>Phase-Shift Masks (PSM) etch the quartz plate or deposit molybdenum silicide (MoSi) to introduce a $180^\circ$ phase shift in adjacent apertures. When light waves from adjacent apertures spill over, their opposite phases ($0^\circ$ and $180^\circ$) interfere destructively, forcing light intensity to absolute zero at the edge and doubling image contrast.</p>
                <ul>
                    <li><strong>Attenuated PSM (attPSM):</strong> 6% transmission MoSi layer providing $180^\circ$ phase shift for contact holes.</li><li><strong>Alternating PSM (altPSM):</strong> Etched quartz recesses forcing destructive interference between dense line pairs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\phi = \frac{2\pi}{\lambda} (n_{\text{quartz}} - 1) \cdot d_{\text{etch}} = \pi \implies d_{\text{etch}} = \frac{\lambda}{2(n - 1)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Source-Mask Optimization (SMO) & Inverse Litho (ILT)</h3>
                <p>Instead of using simple circular illumination, advanced scanners sculpt the illumination pupil into custom angular profiles: Annular, Dipole, Quadrupole, or Quasar Off-Axis Illumination (OAI). OAI directs light so zero and first diffraction orders symmetrically straddle the lens pupil.</p>
                <p>Source-Mask Optimization (SMO) co-optimizes the source pupil pixels and the photomask pattern simultaneously using massive GPU clusters. Inverse Lithography Technology (ILT) treats pattern transfer as an inverse mathematical problem, generating organic, curvilinear mask shapes that maximize process windows.</p>
                <ul>
                    <li><strong>Inverse Lithography (ILT):</strong> Gradient-based optimization solving full Maxwell equations for curvilinear masks.</li><li><strong>Off-Axis Illumination (OAI):</strong> Suppressing unscattered zero-order light to enhance high-pitch contrast.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{S, M} \iint \left| \mathcal{I}[S, M](x,y) - I_{\text{target}}(x,y) \right|^2 dx\,dy + \alpha \cdot \text{EPE}_{\max}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">OPC Assist Feature & Phase-Shift Destructive Solver</div>
            <div class="lab-subtitle">Simulate how adding Sub-Resolution Assist Features (SRAFs) and 180° phase shifts recovers aerial image contrast for isolated features.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Feature Layout</span><span class="ctrl-val" id="lth_feat_type_l5_val">Isolated Line + SRAFs</span></div>
                    <input type="range" class="ctrl-slider" id="lth_feat_type_l5" min="0" max="100" step="1" value="Isolated Line + SRAFs" oninput="document.getElementById('lth_feat_type_l5_val').innerText = this.value + ''; updateLab_lithography_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>SRAF Bar Width (nm)</span><span class="ctrl-val" id="lth_sraf_cd_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="lth_sraf_cd_l5" min="15" max="45" step="5" value="25" oninput="document.getElementById('lth_sraf_cd_l5_val').innerText = this.value + ''; updateLab_lithography_5();">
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
                <div class="ro-label">Normalized Image Log-Slope (NILS)</div>
                <div class="ro-val" id="lth_nils_l5">2.42 (Robust Printability)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">SRAF Sidelobe Ghost Print Risk</div>
                <div class="ro-val" id="lth_sraf_print_l5">ZERO (Sub-Resolution Suppressed)</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l5_q1">
            <div class="quiz-q-text">What is the primary function of Sub-Resolution Assist Features (SRAFs) in Optical Proximity Correction (OPC)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q1', 0)">A) They are non-printing dummy structures that scatter diffracted light to make isolated lines optically behave like dense line arrays</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q1', 1)">B) They are electrical wires connecting transistors together</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q1', 2)">C) They reinforce the glass mask against cracking under high laser power</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q1', 3)">D) They print alignment crosshairs for the human operator</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l5_q2">
            <div class="quiz-q-text">How does an Alternating Phase-Shift Mask (altPSM) achieve infinite theoretical aerial image contrast at the boundary between two features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q2', 0)">A) Light passing through adjacent apertures is 180° out of phase, causing complete destructive optical interference (intensity = 0) at the boundary</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q2', 1)">B) It uses dark black paint that absorbs 100% of light</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q2', 2)">C) It places a diamond knife between apertures</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q2', 3)">D) It polarizes light into circularly polarized radio waves</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l5_q3">
            <div class="quiz-q-text">What metric quantifies the optical quality and sharpness of an aerial image in lithographic process modeling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q3', 0)">A) Normalized Image Log-Slope (NILS)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q3', 1)">B) Brinell hardness number</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q3', 2)">C) Megasonic acoustic decibel level</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l5_q3', 3)">D) Wafer weight in grams</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Resolution Enhancement (RET) & Computational Litho Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-PATTERNING PITCH DIVISION: SADP & SAQP -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Multi-Patterning Pitch Division: SADP & SAQP</div>
            <div class="level-subtitle">Formulate pitch division: LELE, Self-Aligned Double Patterning (SADP), and Quadruple Patterning (SAQP).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Litho-Etch-Litho-Etch (LELE) & Overlay Limits</h3>
                <p>When immersion lithography reached its single-exposure pitch limit ($P = \lambda / NA \approx 80\,\text{nm}$), engineers split dense circuit patterns onto two separate masks: Mask A and Mask B. Wafers undergo Litho-Etch-Litho-Etch (LELE).</p>
                <p>However, LELE is plagued by overlay error ($\Delta x$). If Mask B shifts by even 1.5 nm relative to Mask A, alternate spaces become wide and narrow ('pitch walking'). At sub-20nm pitches, overlay requirements exceeded scanner mechanical stage precision.</p>
                <ul>
                    <li><strong>Pitch Walking:</strong> Asymmetry in alternating spaces caused by mask-to-mask overlay error.</li><li><strong>Overlay Budget:</strong> Maximum allowable alignment registration error between layers ($&lt; 2.0\,\text{nm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LELE Half-Pitch: } HP = \frac{P_{\text{single}}}{2} \quad (\text{Overlay Tolerance: } 3\sigma_{\text{overlay}} \le \frac{HP}{5})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Self-Aligned Double Patterning (SADP)</h3>
                <p>Self-Aligned Double Patterning (SADP) eliminated lithographic overlay error by replacing the second exposure with chemical deposition and etching. First, a sacrificial mandrel line is patterned using standard lithography.</p>
                <p>Next, a conformal spacer film (e.g. ALD $SiO_2$ or $Si_3N_4$) is deposited with atomic precision over the mandrel. An anisotropic dry etch strips the top and bottom horizontal spacer films, leaving vertical spacer 'sidewalls' hugging the mandrel. Finally, the mandrel is selectively dissolved, doubling line density without any overlay error!</p>
                <ul>
                    <li><strong>Mandrel & Spacer:</strong> Sacrificial core line whose sidewalls template conformal spacer deposition.</li><li><strong>Self-Aligned Perfection:</strong> Pitch is determined strictly by ALD deposition thickness, not optical alignment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Final Line Width } CD = t_{\text{ALD}} \quad \text{and} \quad P_{\text{final}} = \frac{1}{2} P_{\text{mandrel}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Self-Aligned Quadruple Patterning (SAQP) & Edge Placement Error (EPE)</h3>
                <p>For 10nm and 7nm FinFETs, the industry repeated the spacer process twice: Self-Aligned Quadruple Patterning (SAQP). Repeating the mandrel-spacer sequence splits the original lithography pitch by a factor of 4, printing 16nm pitch fins using 193nm immersion light!</p>
                <p>However, continuous lines must be sliced into functional transistors using 'cut' or 'block' masks. The ultimate yield-limiting metric is Edge Placement Error (EPE)—the statistical sum of lithographic CD variation, line edge roughness, and cut-mask overlay errors.</p>
                <ul>
                    <li><strong>Pitch Quadrupling:</strong> Converting an $80\,\text{nm}$ litho pitch down to a $20\,\text{nm}$ fin pitch.</li><li><strong>Edge Placement Error (EPE):</strong> $EPE = \frac{\Delta CD}{2} + \text{Overlay} + \frac{\text{LER}}{2} \le \text{Margin}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$EPE = \sqrt{\left(\frac{3\sigma_{CD}}{2}\right)^2 + (3\sigma_{\text{overlay}})^2 + \left(\frac{3\sigma_{\text{LER}}}{2}\right)^2} \le \frac{Space}{2}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">SADP / SAQP Pitch Division & EPE Budget Solver</div>
            <div class="lab-subtitle">Calculate final pitch and evaluate Edge Placement Error (EPE) margins comparing single exposure, SADP, and SAQP flows.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Patterning Scheme</span><span class="ctrl-val" id="lth_flow_l6_val">SAQP Quad Patterning (Pitch 20nm)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_flow_l6" min="0" max="100" step="1" value="SAQP Quad Patterning (Pitch 20nm)" oninput="document.getElementById('lth_flow_l6_val').innerText = this.value + ''; updateLab_lithography_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scanner Overlay Error (nm)</span><span class="ctrl-val" id="lth_overlay_l6_val">1.6</span></div>
                    <input type="range" class="ctrl-slider" id="lth_overlay_l6" min="0.8" max="3.5" step="0.1" value="1.6" oninput="document.getElementById('lth_overlay_l6_val').innerText = this.value + ''; updateLab_lithography_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALD Spacer Thickness Uniformity (nm)</span><span class="ctrl-val" id="lth_ald_ctrl_l6_val">0.3</span></div>
                    <input type="range" class="ctrl-slider" id="lth_ald_ctrl_l6" min="0.1" max="1.0" step="0.1" value="0.3" oninput="document.getElementById('lth_ald_ctrl_l6_val').innerText = this.value + ''; updateLab_lithography_6();">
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
                <div class="ro-label">Final Interconnect Pitch</div>
                <div class="ro-val" id="lth_fin_pitch_l6">20.0 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Edge Placement Error (EPE)</div>
                <div class="ro-val" id="lth_epe_budget_l6">2.48 nm (YIELD SECURE)</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l6_q1">
            <div class="quiz-q-text">Why does Self-Aligned Double Patterning (SADP) eliminate pitch walking caused by optical scanner overlay error?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q1', 0)">A) Final feature positions and line widths are dictated by conformal ALD spacer thickness and mandrel sidewalls, requiring zero second optical exposure alignment</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q1', 1)">B) SADP uses invisible laser beams that cannot miss</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q1', 2)">C) SADP replaces photolithography with mechanical diamond stamping</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q1', 3)">D) SADP freezes the wafer so it cannot shift</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l6_q2">
            <div class="quiz-q-text">What is the role of a 'cut' (or 'block') mask in multi-patterning (SADP/SAQP) integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q2', 0)">A) Chopping long, continuous parallel dummy spacer lines into distinct, functional transistor gates and source/drain segments</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q2', 1)">B) Slicing the silicon wafer into round pieces</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q2', 2)">C) Cutting the electrical power cables in the fab</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q2', 3)">D) Trimming the edge bead off the wafer rim</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l6_q3">
            <div class="quiz-q-text">What composite metric defines the complete probability that a via contact will fail to land on its underlying metal wire due to accumulated lithography, overlay, and etch errors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q3', 0)">A) Edge Placement Error (EPE)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q3', 1)">B) Modulation Transfer Function (MTF)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q3', 2)">C) Total Indicating Reading (TIR)</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l6_q3', 3)">D) Dielectric breakdown voltage</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multi-Patterning Pitch Division: SADP & SAQP Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EXTREME ULTRAVIOLET (EUV 13.5NM) & HIGH-NA 0.55 -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Extreme Ultraviolet (EUV 13.5nm) & High-NA 0.55</div>
            <div class="level-subtitle">Architect High-NA anamorphic 0.55 optics, Mo/Si Bragg reflection mirrors, and 3D EUV mask physics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>EUV Physics: Laser-Produced Plasma & Bragg Optics</h3>
                <p>Extreme Ultraviolet (EUV) light at 13.5 nm is absorbed by literally all matter—including air and optical glass. EUV scanners operate under high vacuum using reflective optics rather than transmission lenses.</p>
                <p>Light is generated by dropping molten tin droplets ($25\,\mu\text{m}$ diameter) at 50,000 droplets/sec and blasting them twice with high-power pulsed $CO_2$ lasers (pre-pulse to pancake, main pulse to ignite a 400,000°C tin plasma emitting 13.5nm photons). The light is collected by molybdenum-silicon (Mo/Si) multilayer Bragg mirrors (40 to 50 bilayers, each $6.8\,\text{nm}$ thick, reflecting $\sim 70\%$ at normal incidence).</p>
                <ul>
                    <li><strong>Laser-Produced Plasma (LPP):</strong> Blasting 50,000 tin droplets/sec with pulsed $CO_2$ lasers to emit 13.5nm light.</li><li><strong>Mo/Si Bragg Multilayers:</strong> Alternating nanometer layers exploiting constructive interference to achieve $70\%$ reflectivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bragg Condition: } m\lambda = 2d \sqrt{n^2 - \cos^2\theta} \quad (d_{\text{Mo/Si}} \approx 6.8\,\text{nm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>High-NA EUV (0.55 NA) & Anamorphic Magnification</h3>
                <p>To scale beyond 2nm logic without quadruple EUV multi-patterning, ASML developed High-NA EUV, increasing the numerical aperture from 0.33 to 0.55. However, at $0.55\,NA$, ray angles on the reflective photomask exceed $11^\circ$, causing severe 3D mask shadowing from the thick absorber.</p>
                <p>To overcome mask shadowing without requiring wafer field size shrinkage, optical designers invented Anamorphic Magnification: the optical reduction is $4\times$ in the horizontal ($X$) axis, but $8\times$ in the vertical ($Y$) axis! This cuts ray angles on the mask in half along the critical pitch axis while splitting standard exposure fields in half ('half-field' $26\,\text{mm} \times 16.5\,\text{mm}$).</p>
                <ul>
                    <li><strong>Anamorphic Magnification ($4	imes_X / 8	imes_Y$):</strong> Asymmetric reduction preserving mask ray angles below $6^\circ$.</li><li><strong>Half-Field Stitching:</strong> Exposing large AI accelerator chips ($&gt; 400\,\text{mm}^2$) by stitching two adjacent half-fields seamlessly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M_X = \frac{1}{4} \quad \text{and} \quad M_Y = \frac{1}{8} \implies CD_{\min} = 0.30 \cdot \frac{13.5\,\text{nm}}{0.55} \approx 7.3\,\text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>3D Mask Effects, Low-n Absorbers & Pellicles</h3>
                <p>Traditional EUV masks use 60nm thick tantalum-based absorbers ($TaN/TaBO$). Because absorber thickness exceeds wavelength by nearly five times ($60\,\text{nm} / 13.5\,\text{nm} &gt; 4.4$), light passing through trenches undergoes complex waveguide transmission, creating phase shifts, telecentricity errors, and best-focus shifts through pitch.</p>
                <p>High-NA EUV transitions to 'Low-n' or attenuated Phase-Shift EUV masks using ruthenium ($Ru$), cobalt ($Co$), or platinum ($Pt$) alloys with refractive index $n &lt; 0.90$. These materials attenuate light via destructive phase interference at half the physical thickness ($&lt; 30\,\text{nm}$), completely eradicating 3D shadowing and non-telecentric overlay drift.</p>
                <ul>
                    <li><strong>Low-n Absorber Materials:</strong> Sub-30nm Ru/Co alloys providing phase-shift contrast without mask shadow.</li><li><strong>Carbon Nanotube (CNT) Pellicle:</strong> Ultra-thin freestanding membrane transmitting $&gt; 90\%$ EUV while blocking particles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shadowing Width } w_{\text{shadow}} = h_{\text{absorber}} \cdot \tan\theta_{\text{mask}} \quad (\theta_{\text{mask}} = \arcsin(NA_{\text{wafer}} / M))$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">High-NA EUV 0.55 Anamorphic Field & Shadowing Solver</div>
            <div class="lab-subtitle">Calculate mask incident angles, shadowing width, and half-field exposure stitching overhead comparing 0.33 NA vs 0.55 NA High-NA systems.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Scanner Generation</span><span class="ctrl-val" id="lth_na_gen_l7_val">0.55 NA High-NA EUV (EXE:5000)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_na_gen_l7" min="0" max="100" step="1" value="0.55 NA High-NA EUV (EXE:5000)" oninput="document.getElementById('lth_na_gen_l7_val').innerText = this.value + ''; updateLab_lithography_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mask Absorber Class</span><span class="ctrl-val" id="lth_abs_mat_l7_val">Low-n Ruthenium Alloy (28 nm, Zero Shadow)</span></div>
                    <input type="range" class="ctrl-slider" id="lth_abs_mat_l7" min="0" max="100" step="1" value="Low-n Ruthenium Alloy (28 nm, Zero Shadow)" oninput="document.getElementById('lth_abs_mat_l7_val').innerText = this.value + ''; updateLab_lithography_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Height in Y-axis (mm)</span><span class="ctrl-val" id="lth_chip_y_l7_val">22</span></div>
                    <input type="range" class="ctrl-slider" id="lth_chip_y_l7" min="10" max="32" step="1" value="22" oninput="document.getElementById('lth_chip_y_l7_val').innerText = this.value + ''; updateLab_lithography_7();">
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
                <div class="ro-label">Single-Exposure Resolution Limit</div>
                <div class="ro-val" id="lth_res_l7">7.36 nm (Sub-2nm Logic Ready)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Field Stitching Status</div>
                <div class="ro-val" id="lth_stitch_l7">STITCH REQUIRED: Die (22mm) > Half-Field (16.5mm)</div>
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
        <div class="quiz-q-wrap" id="q-lithography_l7_q1">
            <div class="quiz-q-text">Why does High-NA EUV (0.55 NA) utilize an anamorphic $4\times_X \,/\, 8\times_Y$ magnification lens rather than standard 4x symmetric reduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q1', 0)">A) An 8x vertical reduction halves the incident ray angles on the reflective mask, avoiding severe 3D absorber shadowing while keeping mask sizes standard</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q1', 1)">B) It makes computer screens wider</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q1', 2)">C) It halves the cost of the scanner</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q1', 3)">D) It uses half as much electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l7_q2">
            <div class="quiz-q-text">Why must all EUV optical trains operate inside high vacuum and utilize Mo/Si multilayer Bragg reflection mirrors instead of refractive glass lenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q2', 0)">A) 13.5nm EUV photons are intensely absorbed by all atmospheric gases and glass materials, requiring reflective interference mirrors</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q2', 1)">B) High vacuum keeps the machine quiet</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q2', 2)">C) Reflective mirrors are made of cheap aluminum foil</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q2', 3)">D) Air causes the tin droplet to explode too early</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-lithography_l7_q3">
            <div class="quiz-q-text">What major operational advantage is provided by Low-n absorber materials (e.g. Ru or Co alloys) over legacy TaN in advanced EUV masks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q3', 0)">A) They achieve destructive phase cancellation with half the physical absorber thickness (&lt; 30nm), slashing 3D mask shadowing and telecentricity drift</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q3', 1)">B) They make the mask transparent to visible light</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q3', 2)">C) They can be wiped clean with alcohol and paper towels</button>                <button class="quiz-option" onclick="checkQuiz('lithography_l7_q3', 3)">D) They eliminate the need for pulsed CO2 lasers</button>
            </div>
            <div class="quiz-explanation" id="exp-lithography_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Extreme Ultraviolet (EUV 13.5nm) & High-NA 0.55 Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslth7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Optical Nanopatterning & Extreme Ultraviolet Physics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LTH-L1-00000000-VERIFIED</div>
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
    "lithography_l1_q1": {
        "correct": 0,
        "exp": "A photomask consists of high-purity quartz with patterned opaque absorber layers (e.g. chromium or MoSi) that define the spatial layout of circuit elements."
    },
    "lithography_l1_q2": {
        "correct": 0,
        "exp": "Diffraction limits resolution: smaller wavelengths ($\\lambda$) reduce diffraction spreading, directly enabling the printing of smaller critical dimensions ($CD \\propto \\lambda$)."
    },
    "lithography_l1_q3": {
        "correct": 0,
        "exp": "Standard industrial steppers and scanners use a $4\times$ reduction lens ($M = 1/4$), simplifying mask fabrication by allowing mask features to be 4 times larger than target wafer dimensions."
    },
    "lithography_l2_q1": {
        "correct": 0,
        "exp": "ArF excimer lasers excite argon ($Ar$) and fluorine ($F_2$) with high-voltage pulsed electrical discharge to form transient excited dimers ($ArF^*$) that emit at 193.3 nm upon dissociative decay."
    },
    "lithography_l2_q2": {
        "correct": 0,
        "exp": "A higher NA collects steeper diffracted wave vectors ($\theta_{\\max}$), reconstructing higher spatial frequencies and shrinking minimum critical dimensions."
    },
    "lithography_l2_q3": {
        "correct": 0,
        "exp": "Standard silicate glasses are opaque to deep UV ($< 200\\,\\text{nm}$); high-purity synthetic fused silica ($SiO_2$) and single-crystal calcium fluoride ($CaF_2$) are required for 193nm transmission."
    },
    "lithography_l3_q1": {
        "correct": 0,
        "exp": "Because $DOF = k_2 \\lambda / NA^2$, doubling the numerical aperture ($2\times$) quadruples the denominator ($4\times$), compressing the depth of focus down to one quarter."
    },
    "lithography_l3_q2": {
        "correct": 0,
        "exp": "At $k_1 = 0.25$, half-pitch equals $\\lambda / (4 \\cdot NA)$. For two-beam interference, this represents the absolute physical threshold where zero-order and one first-order diffraction beam can enter the lens pupil."
    },
    "lithography_l3_q3": {
        "correct": 0,
        "exp": "Astigmatism occurs when sagittal and tangential rays focus at different longitudinal positions, causing horizontal features to be in sharp focus while vertical features are blurred."
    },
    "lithography_l4_q1": {
        "correct": 0,
        "exp": "Ultrapure water has a refractive index $n = 1.437$ at 193 nm. Because $NA = n \\sin\theta$, the water medium allows ray angles that would otherwise undergo total internal reflection in air, pushing NA up to 1.35."
    },
    "lithography_l4_q2": {
        "correct": 0,
        "exp": "In vector interference, the cross term is proportional to $\\mathbf{E}_1 \\cdot \\mathbf{E}_2 = |\\mathbf{E}|^2 \\cos(2\theta)$. When $2\theta \u0007pprox 90^\\circ$ ($\theta \u0007pprox 45^\\circ$), the dot product drops to zero, destroying fringe contrast."
    },
    "lithography_l4_q3": {
        "correct": 0,
        "exp": "Un-scavenged immersion water droplets evaporate rapidly on the wafer, causing evaporative watermark stains, particle deposition, and local temperature drops that induce nanometer-scale overlay registration errors."
    },
    "lithography_l5_q1": {
        "correct": 0,
        "exp": "SRAFs are narrow features placed adjacent to isolated tracks; being below the resolution limit, they do not print themselves, but their diffracted light boosts image slope and depth of focus."
    },
    "lithography_l5_q2": {
        "correct": 0,
        "exp": "When electric fields with phases of $0^\\circ$ ($+E$) and $180^\\circ$ ($-E$) overlap in transition, the net electric field passes through zero, producing an intensity ($I = |E|^2$) of absolute zero."
    },
    "lithography_l5_q3": {
        "correct": 0,
        "exp": "NILS ($w \\cdot \frac{d\\ln I}{dx}$) normalizes the slope of the log-aerial image intensity at the nominal feature edge; higher NILS ($> 2.0$) guarantees wide exposure latitude."
    },
    "lithography_l6_q1": {
        "correct": 0,
        "exp": "In SADP, spacer loops are formed by depositing a conformal ALD film onto mandrel sidewalls; the spacer thickness $t_{ALD}$ alone defines the feature size, decoupling the critical dimension from optical overlay errors."
    },
    "lithography_l6_q2": {
        "correct": 0,
        "exp": "Spacer-based pitch division can only generate endless nested continuous loops; cut/block masks use secondary lithography exposures to excise unwanted line segments and define individual circuit gates."
    },
    "lithography_l6_q3": {
        "correct": 0,
        "exp": "Edge Placement Error (EPE) is the statistical vector sum of all process variations\u2014including mask errors, optical proximity errors, line edge roughness, and layer-to-layer overlay misregistration."
    },
    "lithography_l7_q1": {
        "correct": 0,
        "exp": "At $0.55\\,NA$, symmetric $4\times$ reduction would require ray angles $> 11^\\circ$ on the reflective mask, causing devastating shadowing. Doubling magnification to $8\times$ in $Y$ keeps mask ray angles below $6^\\circ$ without expanding mask size."
    },
    "lithography_l7_q2": {
        "correct": 0,
        "exp": "EUV light has photon energy of $91.8\\,\\text{eV}$, which is absorbed strongly by photoionization in all matter; hence, EUV requires high vacuum ($< 10^{-6}\\,\\text{Torr}$) and near-normal reflective Mo/Si Bragg interference mirrors."
    },
    "lithography_l7_q3": {
        "correct": 0,
        "exp": "Low-n materials ($n < 0.90$) utilize attenuated phase shifting; destructive interference between the absorber and clear areas allows a thin $< 30\\,\\text{nm}$ absorber to deliver high contrast without 3D geometric shadowing."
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
        "title": "Drawing with Beams of Light Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "The Wavelength Roadmap: G-Line to DUV Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "The Rayleigh Scaling Equations & DOF Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Immersion Lithography (ArFi) & Hyper-NA Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Resolution Enhancement (RET) & Computational Litho Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Multi-Patterning Pitch Division: SADP & SAQP Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Extreme Ultraviolet (EUV 13.5nm) & High-NA 0.55 Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfslth' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-LTH-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_lithography_1() {

                        const mask = parseFloat(document.getElementById('lth_mask_cd_l1').value);
                        const mag_str = document.getElementById('lth_mag_l1').value;
                        let factor = 4.0;
                        if (mag_str.includes('5x')) factor = 5.0;
                        if (mag_str.includes('8x')) factor = 8.0;
                        const wafer_cd = (mask / factor).toFixed(1);
                        document.getElementById('lth_wafer_cd_l1').textContent = wafer_cd + ' nm';
                        document.getElementById('lth_scale_l1').textContent = Math.round(80000 / wafer_cd) + 'x Thinner than Human Hair';
                    
}
function updateLab_lithography_2() {

                        const src = document.getElementById('lth_source_l2').value;
                        const na = parseFloat(document.getElementById('lth_na_l2').value);
                        let wl = 193.0;
                        if (src.includes('436')) wl = 436.0;
                        if (src.includes('365')) wl = 365.0;
                        if (src.includes('248')) wl = 248.0;
                        if (src.includes('13.5')) wl = 13.5;
                        
                        const ev = (1239.8 / wl).toFixed(2);
                        const cd = (0.4 * wl / na).toFixed(1);
                        document.getElementById('lth_energy_l2').textContent = ev + ' eV';
                        document.getElementById('lth_cd_l2').textContent = cd + ' nm';
                    
}
function updateLab_lithography_3() {

                        const lam_str = document.getElementById('lth_lam_l3').value;
                        const na = parseFloat(document.getElementById('lth_na_l3').value);
                        const k1 = parseFloat(document.getElementById('lth_k1_l3').value);
                        
                        let lam = 193.0;
                        if (lam_str.includes('248')) lam = 248.0;
                        if (lam_str.includes('13.5')) lam = 13.5;
                        
                        const cd = (k1 * lam / na).toFixed(1);
                        // Approximate k2 ~ 0.6
                        const dof = (0.6 * lam / (na * na)).toFixed(1);
                        document.getElementById('lth_cd_out_l3').textContent = cd + ' nm';
                        document.getElementById('lth_dof_out_l3').textContent = dof + ' nm';
                    
}
function updateLab_lithography_4() {

                        const med = document.getElementById('lth_med_l4').value;
                        const theta_deg = parseFloat(document.getElementById('lth_theta_l4').value);
                        const pol = document.getElementById('lth_pol_l4').value;
                        
                        let n = 1.00;
                        if (med.includes('1.44')) n = 1.437;
                        if (med.includes('1.65')) n = 1.650;
                        
                        const theta_rad = theta_deg * Math.PI / 180.0;
                        const na = (n * Math.sin(theta_rad)).toFixed(3);
                        
                        let contrast = 96.0;
                        if (pol.includes('TM')) {
                            // Cosine of 2*theta
                            contrast = (Math.abs(Math.cos(2 * theta_rad)) * 100).toFixed(1);
                        } else if (pol.includes('Unpolarized')) {
                            contrast = ((1 + Math.abs(Math.cos(2 * theta_rad))) * 50).toFixed(1);
                        }
                        document.getElementById('lth_eff_na_l4').textContent = na + ' (' + (na > 1.0 ? 'Hyper-NA' : 'Dry NA') + ')';
                        document.getElementById('lth_img_contrast_l4').textContent = contrast + '% Contrast';
                    
}
function updateLab_lithography_5() {

                        const feat = document.getElementById('lth_feat_type_l5').value;
                        const sraf = parseFloat(document.getElementById('lth_sraf_cd_l5').value);
                        
                        let nils = 1.15;
                        let risk = 'ZERO (Sub-Resolution Suppressed)';
                        if (feat.includes('Isolated Line (No OPC)')) {
                            nils = 1.10;
                            risk = 'POOR CONTRAST: Severe Line-End Pullback';
                        } else if (feat.includes('SRAFs')) {
                            nils = (2.1 + (sraf - 25) * 0.03).toFixed(2);
                            if (sraf > 35) risk = 'WARNING: SRAF Sidelobe Printing as Ghost Line!';
                        } else if (feat.includes('Alternating')) {
                            nils = 3.20;
                            risk = 'OPTIMUM: 180° Destructive Node';
                        } else if (feat.includes('ILT')) {
                            nils = 3.45;
                            risk = 'MAXIMUM NILS: Curvilinear Inverse Solution';
                        }
                        document.getElementById('lth_nils_l5').textContent = nils + ' NILS';
                        document.getElementById('lth_sraf_print_l5').textContent = risk;
                    
}
function updateLab_lithography_6() {

                        const flow = document.getElementById('lth_flow_l6').value;
                        const ovl = parseFloat(document.getElementById('lth_overlay_l6').value);
                        const ald = parseFloat(document.getElementById('lth_ald_ctrl_l6').value);
                        
                        let pitch = 20.0;
                        let epe = 2.48;
                        let state = 'YIELD SECURE';
                        if (flow.includes('Single Immersion')) {
                            pitch = 80.0;
                            epe = (ovl + 2.5).toFixed(2);
                        } else if (flow.includes('SADP')) {
                            pitch = 40.0;
                            epe = Math.sqrt(ovl*ovl + ald*ald*2 + 1.2).toFixed(2);
                        } else if (flow.includes('SAQP')) {
                            pitch = 20.0;
                            epe = Math.sqrt(ovl*ovl*1.4 + ald*ald*4 + 1.0).toFixed(2);
                            if (epe > 3.2) state = 'EDGE PLACEMENT ERROR: Cut Mask Shorts Via!';
                        } else if (flow.includes('EUV')) {
                            pitch = 30.0;
                            epe = Math.sqrt(ovl*ovl + 1.8).toFixed(2);
                        }
                        document.getElementById('lth_fin_pitch_l6').textContent = pitch + ' nm';
                        document.getElementById('lth_epe_budget_l6').textContent = epe + ' nm (' + state + ')';
                    
}
function updateLab_lithography_7() {

                        const gen = document.getElementById('lth_na_gen_l7').value;
                        const mat = document.getElementById('lth_abs_mat_l7').value;
                        const die_y = parseFloat(document.getElementById('lth_chip_y_l7').value);
                        
                        let na = 0.55;
                        let max_field_y = 16.5; // mm (half field)
                        if (gen.includes('0.33')) {
                            na = 0.33;
                            max_field_y = 33.0; // full field
                        } else if (gen.includes('0.75')) {
                            na = 0.75;
                            max_field_y = 11.0;
                        }
                        
                        const cd = (0.30 * 13.5 / na).toFixed(2);
                        let stitch = 'SINGLE FIELD: No Stitch Needed';
                        if (die_y > max_field_y) {
                            stitch = 'STITCH REQUIRED: Die (' + die_y + 'mm) > Field (' + max_field_y + 'mm)';
                        }
                        document.getElementById('lth_res_l7').textContent = cd + ' nm (Single-Exposure Limit)';
                        document.getElementById('lth_stitch_l7').textContent = stitch;
                    
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
    renderMath();
    window.addEventListener('load', renderMath);
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 40) {
            renderMath();
            if (typeof katex !== 'undefined' || mathRetries > 40) {
                clearInterval(mathInterval);
            }
        }
    }, 150);
    updateLab_lithography_1();
    updateLab_lithography_2();
    updateLab_lithography_3();
    updateLab_lithography_4();
    updateLab_lithography_5();
    updateLab_lithography_6();
    updateLab_lithography_7();
    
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
<script id="cfs-math">
/* cfs-math: show formulas and variables as KaTeX, including SVG labels and text added after load */
(function(){
const R = String.raw;
const MORE = {
 "MRR = kp × P × V": R`\mathrm{MRR}=k_p\times P\times V`,
 "kp = Preston coefficient (Pa⁻¹)": R`k_p=\text{Preston coefficient }(\mathrm{Pa^{-1}})`,
 "P = contact pressure (Pa)": R`P=\text{contact pressure (Pa)}`,
 "V = relative velocity (m/s)": R`V=\text{relative velocity (m/s)}`,
 "Dishing ∝ trench width × pad compliance": R`\text{Dishing}\propto\text{trench width}\times\text{pad compliance}`,
 "Erosion ∝ effective pattern density": R`\text{Erosion}\propto\text{effective pattern density}`,
 "AI = 295 ops/byte": R`AI=295\ \text{ops/byte}`,
 "ridge point: 990T / 3.35T = 295 ops/byte": R`\text{ridge point: }990\,\mathrm{T}/3.35\,\mathrm{T}=295\ \text{ops/byte}`,
 "5. Compute O = softmax(S) × V": R`\text{5. Compute }O=\mathrm{softmax}(S)\times V`,
 "dynamic power ∝ capacitance × voltage² × frequency × activity": R`\text{dynamic power}\propto\text{capacitance}\times\text{voltage}^2\times\text{frequency}\times\text{activity}`,
 "AI = useful FLOPs / bytes from DRAM": R`AI=\text{useful FLOPs}/\text{bytes from DRAM}`,
 "ridge = 20 FLOP/B": R`\text{ridge}=20\ \text{FLOP/B}`,
 "1. Drive BL=1, BL̄=0 (or inverse)": R`\text{1. Drive }BL=1,\ \overline{BL}=0\text{ (or inverse)}`
};
/* whole strings (formula boxes and labels) */
const FULL = {
 "H(cov) = cov1-locality": R`H(\mathrm{cov})=\mathrm{cov}^{\,1-\mathrm{locality}}`,
 "cov = capacity / working set": R`\mathrm{cov}=\text{capacity}/\text{working set}`,
 "= tL1 + (1-H1)·tL2 + (1-H2)·tL3 + (1-H3)·tmem": R`=t_{L1}+(1-H_1)\,t_{L2}+(1-H_2)\,t_{L3}+(1-H_3)\,t_{\mathrm{mem}}`,
 "(1-H3)·API": R`(1-H_3)\cdot\mathrm{API}`,
 "= API·(Average Memory Access Timecyc-tL1)/MLP": R`=\mathrm{API}\cdot(\mathrm{AMAT}_{\mathrm{cyc}}-t_{L1})/\mathrm{MLP}`,
 "clock·API·(1-H3)·line": R`\text{clock}\cdot\mathrm{API}\cdot(1-H_3)\cdot\text{line}`,
 "tL1": R`t_{L1}`, "(1-H1)·tL2": R`(1-H_1)\,t_{L2}`, "(1-H2)·tL3": R`(1-H_2)\,t_{L3}`, "(1-H3)·tmem": R`(1-H_3)\,t_{\mathrm{mem}}`,
 "W": "W", "N": "N", "S": "S", "B": "B", "J": "J", "Q": "Q", "R": "R", "D": "D",
 "W/line": R`W/\text{line}`,
 "D0": "D_0",
 "Y = (1 + A·D0/alpha)-alpha": R`Y=(1+AD_0/\alpha)^{-\alpha}`,
 "Y = (1 + A · D0 / α)-α": R`Y=(1+AD_0/\alpha)^{-\alpha}`,
 "Y = exp(-A · D0)": R`Y=\exp(-AD_0)`,
 "σ": R`\sigma`, "√(2D)·σ": R`\sqrt{2D}\,\sigma`, "√(2·ln N)·σ": R`\sqrt{2\ln N}\,\sigma`, "√D": R`\sqrt{D}`, "√(2D)": R`\sqrt{2D}`,
 "≈ 14.07·rms + DJ": R`\approx 14.07\cdot\mathrm{rms}+\mathrm{DJ}`,
 "skew + jitter": R`\text{skew}+\text{jitter}`,
 "TIM1": R`\text{TIM1}`, "TIM2": R`\text{TIM2}`,
 "theta_JA": R`\theta_{JA}`, "θ_JA": R`\theta_{JA}`,
 "Tj = coolant_inlet + Q·theta_JA": R`T_j=T_{\mathrm{inlet}}+Q\,\theta_{JA}`,
 "Tj = T_ambient + P·θ_JA": R`T_j=T_{\mathrm{amb}}+P\,\theta_{JA}`,
 "Tj = ambient + θJA × Ptotal": R`T_j=T_{\mathrm{amb}}+\theta_{JA}P_{\mathrm{total}}`,
 "Tj = Tamb + P · (Rjc + RTIM1 + Rlid + RTIM2 + Rsink)": R`T_j=T_{\mathrm{amb}}+P\,(R_{jc}+R_{\mathrm{TIM1}}+R_{\mathrm{lid}}+R_{\mathrm{TIM2}}+R_{\mathrm{sink}})`,
 "Tj": "T_j", "Tj_max": R`T_{j,\max}`,
 "J = I / (w·t)": R`J=I/(wt)`,
 "MTTF = A·J−n·exp(Ea/kT)": R`\mathrm{MTTF}=A\,J^{-n}\exp(E_a/kT)`,
 "J·L": R`J\cdot L`, "Jmax(T)": R`J_{\max}(T)`, "J−n": R`J^{-n}`,
 "S×S": R`S\times S`, "naive / FA": R`\text{naive}/\text{FA}`,
 "S / (2·head_dim)": R`S/(2\,d_{\mathrm{head}})`,
 "4·B·head_dim·bytes": R`4\,B\,d_{\mathrm{head}}\cdot\text{bytes}`,
 "Bytes = 2 × L × Nkv × dhead × S × B × belem": R`\text{Bytes}=2\times L\times N_{kv}\times d_{\mathrm{head}}\times S\times B\times b_{\mathrm{elem}}`,
 "Nkv": R`N_{kv}`,
 "R = k1 · λ / NA": R`R=k_1\lambda/\mathrm{NA}`, "DOF = k2 · λ / NA2": R`\mathrm{DOF}=k_2\lambda/\mathrm{NA}^2`,
 "k / N": R`k/N`, "N / (capacity·k)": R`N/(\text{capacity}\cdot k)`,
 "capacity = capacity_factor · tokens·k / N": R`\text{capacity}=\text{capacity factor}\cdot\text{tokens}\cdot k/N`,
 "num_gpus = TP × PP × DP": R`\text{GPUs}=TP\times PP\times DP`,
 "(PP−1)/(micro-batches+PP−1)": R`(PP-1)/(\text{micro-batches}+PP-1)`,
 "6 × params × tokens": R`6\times\text{params}\times\text{tokens}`,
 "pJ/bit": R`\text{pJ/bit}`,
 "⟨L⟩ ∝ N(p−0.5)": R`\langle L\rangle\propto N^{\,p-0.5}`,
 "supply ∝ (core area / pitch) × signal layers": R`\text{supply}\propto(\text{core area}/\text{pitch})\times\text{signal layers}`,
 "activity × C × V² × f": R`\text{activity}\times C\times V^2\times f`,
 "Pdyn = α · Ceff · Vdd2 · f": R`P_{\mathrm{dyn}}=\alpha\,C_{\mathrm{eff}}V_{dd}^2 f`,
 "Vth": R`V_{th}`, "Isub ∝ exp(-q Vth / n kB T)": R`I_{\mathrm{sub}}\propto\exp(-qV_{th}/nk_BT)`,
 "16 / group_size": R`16/\text{group size}`,
 "SQNR ≈ 6.02·bits + 1.76 − 20·log₁₀(crest)": R`\mathrm{SQNR}\approx 6.02\cdot\text{bits}+1.76-20\log_{10}(\text{crest})`,
 "ΔVth ∝ t0.16": R`\Delta V_{th}\propto t^{0.16}`, "(Vov/tox)": R`(V_{ov}/t_{ox})`,
 "√(activity × frequency × time)": R`\sqrt{\text{activity}\times\text{frequency}\times\text{time}}`,
 "Vds4": R`V_{ds}^4`, "MTTF ∝ Eox−40": R`\mathrm{MTTF}\propto E_{ox}^{-40}`,
 "R/b": R`R/b`, "baud/2": R`\text{baud}/2`,
 "IL = reach·(kskin√f + kdielf)": R`IL=\text{reach}\cdot(k_{\mathrm{skin}}\sqrt{f}+k_{\mathrm{diel}}f)`,
 "Vtx·10-IL/20": R`V_{tx}\cdot10^{-IL/20}`, "swing/(levels-1)": R`\text{swing}/(\text{levels}-1)`,
 "Q = half-eye / noise": R`Q=\text{half-eye}/\text{noise}`,
 "BER = ½ erfc(Q/√2)": R`\mathrm{BER}=\tfrac12\,\mathrm{erfc}(Q/\sqrt2)`,
 "20·log10(Q / Qreq)": R`20\log_{10}(Q/Q_{\mathrm{req}})`,
 "gamma+1": R`\gamma+1`, "E = (1 - alphagamma+1) / (1 - alpha)": R`E=(1-\alpha^{\gamma+1})/(1-\alpha)`, "1/(1-alpha)": R`1/(1-\alpha)`,
 "Vmin": R`V_{\min}`, "β = IPD / IPG": R`\beta=I_{PD}/I_{PG}`,
 "params×bytes / GPUs": R`\text{params}\times\text{bytes}/\text{GPUs}`,
 "C = A × B": R`C=A\times B`,
 /* diagram and knowledge-base labels */
 "MRR = Kp · P · V removal rate": R`\mathrm{MRR}=K_p\,P\,V\ \text{removal rate}`,
 "Oxide kp ≈ 1–5 × 10⁻¹³ Pa⁻¹": R`\text{Oxide }k_p\approx 1\text{–}5\times10^{-13}\ \mathrm{Pa^{-1}}`,
 "Cu kp ≈ 1–5 × 10⁻¹² Pa⁻¹ (10× higher)": R`\text{Cu }k_p\approx 1\text{–}5\times10^{-12}\ \mathrm{Pa^{-1}}\ (10\times\text{ higher})`,
 "Sommerfeld number (ηV/P)": R`\text{Sommerfeld number }(\eta V/P)`,
 "Real contact area ∝ P / (E* × σ_asperity)": R`\text{Real contact area}\propto P/(E^*\sigma_{\mathrm{asperity}})`,
 "Δt ≈ ΔV / (dV/dt at threshold)": R`\Delta t\approx\Delta V/(dV/dt\text{ at threshold})`,
 "stack yield Y_stack →": R`\text{stack yield }Y_{\mathrm{stack}}\rightarrow`,
 "Y_stack = Y_die^N — untested dies make this curve the plan; KGD screening is how you avoid living on it": R`Y_{\mathrm{stack}}=Y_{\mathrm{die}}^{N}\text{: untested dies make this curve the plan; KGD screening avoids it}`,
 "T_avg = T_hit + (1−h) × T_miss — temporal locality (data reused) + spatial locality (sequential access)": R`T_{\mathrm{avg}}=T_{\mathrm{hit}}+(1-h)\,T_{\mathrm{miss}}\text{: temporal locality (data reused) and spatial locality (sequential access)}`,
 "4n²d / (4n²d + 8nd²)": R`4n^2d/(4n^2d+8nd^2)`,
 "Ystack ≈ Ybase × Ybond × Ytest × (Ycore)ᴺ": R`Y_{\mathrm{stack}}\approx Y_{\mathrm{base}}Y_{\mathrm{bond}}Y_{\mathrm{test}}\,(Y_{\mathrm{core}})^N`,
 "gate W_g·x": R`\text{gate }W_g\cdot x`,
 "y = g2·E2(x) + g5·E5(x)": R`y=g_2E_2(x)+g_5E_5(x)`,
 "L_aux = N · Σ_e f_e·P_e": R`L_{\mathrm{aux}}=N\sum_e f_eP_e`,
 "f_e = token fraction routed to e, P_e = mean gate prob": R`f_e=\text{token fraction routed to }e,\ P_e=\text{mean gate probability}`,
 "capacity C = capacity_factor · (tokens/batch)/N": R`\text{capacity }C=\text{capacity factor}\cdot(\text{tokens/batch})/N`,
 "Resolution: CD = k₁ · ( λ / NA )": R`\text{Resolution: }CD=k_1(\lambda/\mathrm{NA})`,
 "where NA = n · sin(θ) [n = fluid refractive index]": R`\text{where }\mathrm{NA}=n\sin\theta\ (n=\text{fluid refractive index})`,
 "Optical gain: NA = n·sin θ. Manufacturing cost: a tightly controlled dynamic liquid boundary at every exposure field.": R`\text{Optical gain: }\mathrm{NA}=n\sin\theta\text{. Cost: a controlled liquid boundary at every exposure field.}`,
 "Y ≈ e^(−D₀A)": R`Y\approx e^{-D_0A}`,
 "D₀ = defects / cm²": R`D_0=\text{defects}/\mathrm{cm^2}`,
 "arithmetic intensity · FLOP/byte": R`\text{arithmetic intensity, FLOP/byte}`
};
MORE["Pdyn = α Cclk V² f"] = String.raw`P_{\mathrm{dyn}}=\alpha\,C_{\mathrm{clk}}V^2 f`;
MORE['Y_stack = Y_die^N'] = String.raw`Y_{\mathrm{stack}}=Y_{\mathrm{die}}^{\,N}`;
MORE['ΔV_stack ≈ I·ΣR_nTSV,k'] = String.raw`\Delta V_{\mathrm{stack}}\approx I\cdot\sum_k R_{\mathrm{nTSV},k}`;
MORE['T_avg = T_hit + (1−h) × T_miss'] = String.raw`T_{\mathrm{avg}}=T_{\mathrm{hit}}+(1-h)\times T_{\mathrm{miss}}`;
MORE['Y_stack ≈ Y_base × Y_bond × Y_test × (Y_core)^N'] = String.raw`Y_{\mathrm{stack}}\approx Y_{\mathrm{base}}\,Y_{\mathrm{bond}}\,Y_{\mathrm{test}}\,(Y_{\mathrm{core}})^N`;
MORE['ΔV = I·R_grid falls 5 to 10×'] = String.raw`\Delta V=I\cdot R_{\mathrm{grid}}\ \text{falls 5 to 10}\times`;
MORE['Vg > Vth (ON)'] = String.raw`V_g>V_{th}\ \text{(ON)}`;
MORE['CD = k₁ λ / NA'] = String.raw`CD=k_1\,\lambda/\mathrm{NA}`;
MORE['NA = n sin θ, where n is the refractive index of the fluid'] = String.raw`\mathrm{NA}=n\sin\theta,\ \text{where } n \text{ is the refractive index of the fluid}`;
MORE['NA = n sin θ. The price is a tightly controlled liquid boundary at every exposure field.'] = String.raw`\mathrm{NA}=n\sin\theta\text{. The price is a tightly controlled liquid boundary at every exposure field.}`;
MORE['C = εA / d'] = String.raw`C=\varepsilon A/d`;
MORE['E = ½CV²'] = String.raw`E=\tfrac{1}{2}CV^2`;
MORE['y = g2·E2(x) + g5·E5(x)'] = String.raw`y=g_2E_2(x)+g_5E_5(x)`;
MORE['L_aux = N · Σ_e f_e·P_e'] = String.raw`L_{\mathrm{aux}}=N\sum_e f_e\,P_e`;
MORE['each clock: sum += W × a'] = String.raw`\text{each clock: sum} \mathrel{+}= W\times a`;
Object.assign(FULL, MORE);
/* plain words for internal identifiers */
const WORDS = {clock_tree_skew_jitter:"Clock-tree skew and jitter model", datacenter_cooling_loop:"Data-center cooling model", silicon_photonics_link_budget:"Silicon photonics link budget model", package_thermal_warpage:"Package thermal and warpage model", capacity_factor:"capacity factor", seq_len:"sequence length"};
const G = {"α":"\\alpha","β":"\\beta","γ":"\\gamma","ζ":"\\zeta","η":"\\eta","θ":"\\theta","κ":"\\kappa","λ":"\\lambda","μ":"\\mu","ρ":"\\rho","σ":"\\sigma","τ":"\\tau","φ":"\\phi"};
/* tokens inside running text: [pattern, tex] ; first match at the earliest position wins */
const T = [
 [/\bR = ([\d.]+) °C\/W/, m=>`R=${m[1]}\\ {}^{\\circ}\\mathrm{C/W}`], [/\bs = (\d[\d.]*\d|\d)(?![\d])/, m=>`s=${m[1]}`], [/dose-to-clear = ([\d.]*\d)/, m=>`\\text{dose-to-clear}=${m[1]}`],
 [/MTTF = t_ref\*\(J_ref\/J\)\^n\*exp\(\(Ea\/k\)\(1\/T-1\/T_ref\)\)/, R`\mathrm{MTTF}=t_{\mathrm{ref}}(J_{\mathrm{ref}}/J)^n\exp\!\left[(E_a/k)(1/T-1/T_{\mathrm{ref}})\right]`],
 [/E\[tokens\]=\(1-a\^\(g\+1\)\)\/\(1-a\)/, R`E[\text{tokens}]=(1-a^{g+1})/(1-a)`],
 [/1\/\(jωC\)/, R`1/(j\omega C)`], [/CV²\/2/, R`CV^2/2`], [/Q = C × V/, R`Q=C\times V`], [/CD = k_1 · lambda \/ NA/, R`CD=k_1\lambda/\mathrm{NA}`],
 [/k1·λ\/NA/, R`k_1\lambda/\mathrm{NA}`], [/ρ_IO ∝ 1\/p²/, R`\rho_{IO}\propto 1/p^2`], [/ρ ?\/ ?ρ₀/, R`\rho/\rho_0`],
 [/\(1-H([123])\)·t_(L2|L3|mem)/, m=>`(1-H_${m[1]})\\,t_{\\mathrm{${m[2]}}}`],
 [/\bt_(L[123]|mem|ref|hit|miss)\b/, m=>`t_{\\mathrm{${m[1]}}}`],
 [/\bd_(model|ff|k|head)\b/, m=>`d_{\\mathrm{${m[1]}}}`],
 [/(?:θ_JA|theta_JA|θJA)/, R`\theta_{JA}`],
 [/Tj[_,]?max\b/, R`T_{j,\max}`], [/\bTj\b/, "T_j"], [/\bf_max\b/, R`f_{\max}`],
 [/ΔVth\b/, R`\Delta V_{th}`], [/ΔCTE/, R`\Delta\mathrm{CTE}`], [/Δ([VTIt])\b/, m=>`\\Delta ${m[1]}`], [/Δ(?=\s?[\d.]|\s?threshold)/, R`\Delta`],
 [/\bId-(Vgs|Vds)\b/, m=>`I_d\\text{-}V_{${m[1].slice(1)}}`], [/\bIon\/Ioff\b/, R`I_{\mathrm{on}}/I_{\mathrm{off}}`],
 [/\b([VE])(th0|th|dd|gs|ds|tn|tp|t0|ox|min)\b/, m=>({th0:`V_{th0}`,min:`${m[1]}_{\\min}`}[m[2]]||`${m[1]}_{${m[2]}}`)],
 [/\bEa\b/, "E_a"], [/\bLg\b/, "L_g"], [/\bVg = 0(?![\d.])/, "V_g=0"], [/\bD[₀0](?![\w])/, "D_0"], [/R₂₀/, R`R_{\theta JA}`],
 [/\blog([₁][₀]|[₂])/, m=>m[1]==="₂"?R`\log_2`:R`\log_{10}`],
 [/10\^(-?\d+)/, m=>`10^{${m[1]}}`],
 [/\bO\((√?)([A-Za-z]+)(²|\^2)?\)/, m=>`O(${m[1]?"\\sqrt{":""}${m[2].length>1?"\\text{"+m[2]+"}":m[2]}${m[1]?"}":""}${m[3]?"^2":""})`],
 [/√cycles/, R`\sqrt{\text{cycles}}`],
 [/\bN\s?[x×]\s?N\b/, R`N\times N`], [/\bN(?:²|\^2)/, "N^2"], [/12·d²·L/, R`12\,d^2L`], [/6·N·20N/, R`6\cdot N\cdot 20N`], [/Q·Kᵀ/, R`QK^{T}`], [/Q × K\^T/, R`Q\times K^{T}`],
 [/(?<![A-Za-z])V²/, "V^2"],
 [/P_dyn ~ V\^2/, R`P_{\mathrm{dyn}}\sim V^2`], [/e\^0\b/, "e^0"], [/gamma=(\d+) alpha=([\d.]+)/, m=>`\\gamma=${m[1]},\\ \\alpha=${m[2]}`],
 [/\b([BbkQnSγsg])\s?(=|≈|≥)\s?(-?\d[\d.,]*(?:e-?\d+)?)/, m=>`${G[m[1]]||m[1]}${m[2]==="="?"=":m[2]==="≈"?"\\approx ":"\\ge "}${m[3].replace(/[.,]$/,"").replace(/e(-?\d+)/,(q,e)=>"\\times10^{"+Number(e)+"}")}${/[.,]$/.test(m[3])?m[3].slice(-1):""}`],
 [/(\d+(?:\.\d+)?)\s?σ/, m=>`${m[1]}\\sigma`], [/J·L\b/, R`J\cdot L`],
 [/[αβγζηθκλμρστφ](?![A-Za-zΩ])/, m=>G[m[0]]]
];
const SKIP = "script,style,pre,textarea,input,select,option,.katex,[data-cm],.api,#guide,header,nav,footer,title";
const norm = s => s.replace(/\s+/g," ").trim();
function parts(s){
  const out=[]; let rest=s, hit=false;
  for(let i=0;i<60 && rest;i++){
    let best=null;
    for(const [re,tex] of T){ const m=re.exec(rest); if(m && (!best || m.index<best.m.index)) best={m,tex}; }
    if(!best) break;
    hit=true;
    if(best.m.index) out.push({t:rest.slice(0,best.m.index)});
    out.push({x: typeof best.tex==="function" ? best.tex(best.m) : best.tex, raw:best.m[0]});
    rest=rest.slice(best.m.index+best.m[0].length);
  }
  if(rest) out.push({t:rest});
  return hit?out:null;
}
function span(tex){ const s=document.createElement("span"); s.setAttribute("data-cm",""); katex.render(tex,s,{throwOnError:false,output:"html",strict:"ignore"}); return s; }
const esc = s => s.replace(/\\/g,"").replace(/([#$%&_{}])/g,"\\$1").replace(/\^/g,"\\^{}").replace(/~/g,"\\~{}");
function svgText(t){
  if(t.closest("[data-cm]") || t.id) return;
  const s=norm(t.textContent); if(!s) return;
  let tex=FULL[s];
  if(!tex){ const p=parts(s); if(!p) return; tex=p.map(q=>q.x!==undefined?q.x:"\\text{"+esc(q.t)+"}").join(""); }
  const cs=getComputedStyle(t), a=cs.textAnchor, size=parseFloat(cs.fontSize)||11;
  const x=t.x.baseVal.length?t.x.baseVal[0].value:0, y=t.y.baseVal.length?t.y.baseVal[0].value:0, w=900;
  const fit=()=>{ const n=d.firstChild && d.firstChild.offsetWidth; if(!n) return; const v=Math.ceil(n)+2; f.setAttribute("width",v); f.setAttribute("x", a==="end"?x-v:a==="middle"?x-v/2:x); };
  const NS="http://www.w3.org/2000/svg";
  const g=document.createElementNS(NS,"g"); g.setAttribute("data-cm","");
  if(t.getAttribute("transform")) g.setAttribute("transform",t.getAttribute("transform"));
  const f=document.createElementNS(NS,"foreignObject");
  f.setAttribute("x", a==="end"?x-w:a==="middle"?x-w/2:x); f.setAttribute("y", y-size*1.2);
  f.setAttribute("width",w); f.setAttribute("height",size*2); f.style.overflow="visible"; f.style.pointerEvents="none";
  const d=document.createElement("div");
  d.style.cssText=`white-space:nowrap;line-height:1.35;font-size:${size}px;font-weight:${cs.fontWeight};color:${cs.fill};text-align:${a==="end"?"right":a==="middle"?"center":"left"}`;
  const k=span(tex); k.firstChild && (k.firstChild.style.fontSize="1em");
  d.appendChild(k); f.appendChild(d); g.appendChild(f);
  t.replaceWith(g);
  d.firstChild.style.display="inline-block"; fit(); document.fonts && document.fonts.ready.then(fit);
}
function textNode(n){
  const e=n.parentElement; if(!e || e.closest(SKIP) || e.closest("svg") || e.closest("code")) return;
  let s=n.nodeValue; if(!s.trim()) return;
  for(const k in WORDS) if(s.includes(k)) s=s.split(k).join(WORDS[k]);
  const full=FULL[norm(s)];
  if(full && norm(s).length>2){ n.replaceWith(span(full)); return; }
  const p=parts(s);
  if(!p){ if(s!==n.nodeValue) n.nodeValue=s; return; }
  const frag=document.createDocumentFragment();
  p.forEach(q=>frag.appendChild(q.x!==undefined?span(q.x):document.createTextNode(q.t)));
  /* keep flex and grid rows from splitting one sentence into columns */
  const wrap=document.createElement("span"); wrap.setAttribute("data-cm",""); wrap.appendChild(frag);
  n.replaceWith(wrap);
}
function run(root){
  if(!root.isConnected) return;
  if(root.nodeType===3){ textNode(root); return; }
  if(root.nodeType!==1 || root.closest(SKIP)) return;
  const pick=sel=>[...(root.matches(sel)?[root]:[]),...root.querySelectorAll(sel)];
  pick("code").forEach(c=>{ if(c.closest(SKIP)) return; const s=norm(c.textContent), tex=FULL[s]; if(tex) c.replaceWith(span(tex)); else if(WORDS[s]) c.textContent=WORDS[s]; });
  root.querySelectorAll("sub,sup").forEach(x=>{ const h=x.parentElement; if(!h||!h.isConnected||h.closest(SKIP)||h.closest("code")) return; const tex=FULL[norm(h.textContent)]; if(tex) h.replaceChildren(span(tex)); });
  pick("sub,sup").forEach(x=>{ if(!x.isConnected||x.closest(SKIP)||x.closest("code,svg")) return; const p=x.previousSibling; if(!p||p.nodeType!==3) return; const m=p.nodeValue.match(/([A-Za-zα-ωΔ]{1,4})$/); if(!m) return; const v=x.textContent.trim(); if(!v||v.length>10||!/^[\w.,+\-−]+$/.test(v)) return; const base=[...m[1]].map(c=>G[c]?G[c]+" ":c==="Δ"?"\\Delta ":c).join(""); const sup=x.tagName==="SUP"; const sub=v.length>1&&!/^[-−+]?[\d.]+$/.test(v)?"\\mathrm{"+v+"}":v.replace("−","-"); p.nodeValue=p.nodeValue.slice(0,-m[1].length); x.replaceWith(span(base+(sup?"^{":"_{")+sub+"}")); });
  pick("svg text").forEach(t=>{ if(!t.closest("script,style,.katex,#guide,header,nav,footer")) svgText(t); });
  const w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT), list=[]; let n; while(n=w.nextNode()) list.push(n);
  list.forEach(n=>{ if(n.isConnected) textNode(n); });
}
function start(){
  if(!window.katex) return;
  const css=document.createElement("style");
  css.textContent="#kbBody svg{overflow:hidden}.kb-tablewrap{overflow-x:auto;max-width:100%;position:relative}#kbBody .katex-display{overflow-x:auto;overflow-y:hidden;position:relative}#kbBody{min-width:0;max-width:100%}#kbBody .katex{position:relative}";
  document.head.appendChild(css);
  const opts={childList:true,subtree:true,characterData:true};
  let queue=new Set(), waiting=false;
  const ob=new MutationObserver(ms=>{
    ms.forEach(m=>{ if(m.type==="characterData") queue.add(m.target); else m.addedNodes.forEach(n=>queue.add(n)); });
    if(!waiting){ waiting=true; setTimeout(flush,30); }
  });
  function flush(){ ob.disconnect(); const q=[...queue]; queue.clear(); waiting=false; q.forEach(n=>{ try{run(n)}catch(e){console.warn("cfs-math",e)} }); ob.observe(document.body,opts); }
  run(document.body); ob.observe(document.body,opts);
}
if(document.readyState==="complete") start(); else window.addEventListener("load",start);
})();
</script>
</body>
</html>
