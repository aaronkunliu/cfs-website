<?php
// CFS Automotive Spacers, Junctions and Silicide
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Spacers, Junctions and Silicide | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Spacers, Junctions and Silicide: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring low-k SiBCN spacers, embedded SiGe uniaxial strain, thermally stabilized NiPtSi salicide, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound contacts.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autospacersilicide.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Spacers, Junctions and Silicide | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring low-k SiBCN spacers, embedded SiGe uniaxial strain, thermally stabilized NiPtSi salicide, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound contacts.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autospacersilicide.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autospacersilicide.php" style="color: #76b900; font-weight: 700;">Automotive Spacers, Junctions and Silicide <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Junctions & Silicide Masterclass
    </div>
    <h1>Automotive Spacers, Junctions and Silicide</h1>
    <p>7-level masterclass exploring low-k SiBCN spacers, embedded SiGe uniaxial strain, thermally stabilized NiPtSi salicide, specific contact resistivity <10⁻⁸ Ω·cm², and wraparound contacts.</p>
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
                <h3>Source/Drain Extension (SDE) & Spacer Architecture</h3>
                <p>The source/drain extension is a shallow, lightly implanted region bridging the channel edge to the deeper, heavily doped main source/drain junction, with the gate sidewall spacer physically blocking this extension implant from reaching too close to the channel and causing excessive overlap capacitance or short-channel leakage.</p>
                <p>Automotive spacer architecture qualification treats spacer width as a dedicated process parameter distinct from the extension implant dose itself, since the same implant energy and dose produce a different effective channel-to-extension distance depending on how wide the spacer mask was when the implant occurred.</p>
                <ul>
                    <li><strong>Extension-Spacer Relationship:</strong> The spacer physically blocks the shallow extension implant from reaching too close to the channel, preventing excessive overlap capacitance or short-channel leakage.</li><li><strong>Spacer Width as Independent Parameter:</strong> The same implant dose produces different effective channel-to-extension distance depending on spacer width, making width a distinct process parameter from dose.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{eff}} = L_{\text{gate}} - 2 \cdot (\text{extension lateral diffusion} - w_{\text{spacer}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Low-k Spacer Dielectrics (SiBCN, SiOCN) for Parasitic Capacitance</h3>
                <p>Traditional silicon nitride spacers carry a relatively high dielectric constant, and the gate-to-contact parasitic capacitance this introduces becomes an increasingly significant fraction of total circuit delay as transistor dimensions shrink and contacts move closer to the gate.</p>
                <p>Automotive low-k spacer qualification for SiBCN and SiOCN materials validates that the dielectric constant reduction these materials provide does not come at the cost of adequate mechanical and thermal stability, since a spacer material optimized purely for low dielectric constant that fails to withstand subsequent high-temperature processing steps would undermine the device's structural integrity.</p>
                <ul>
                    <li><strong>Capacitance Significance at Scale:</strong> Gate-to-contact parasitic capacitance from nitride spacers becomes an increasingly significant fraction of total circuit delay as dimensions shrink and contacts move closer to the gate.</li><li><strong>Dielectric-vs-Stability Tradeoff:</strong> Low-k spacer qualification ensures reduced dielectric constant does not compromise mechanical/thermal stability through subsequent high-temperature processing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{parasitic}} = \epsilon_0 k_{\text{spacer}} \frac{A_{\text{overlap}}}{t_{\text{spacer}}}, \quad k_{\text{SiBCN/SiOCN}} < k_{\text{SiN}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive Junction Profile Optimization</h3>
                <p>A transistor's source/drain junction profile — its depth, dopant concentration gradient, and lateral extent beneath the gate — directly determines electrical parameters including drive current, short-channel effect susceptibility, and junction leakage, making junction profile one of the most consequential and tightly controlled parameters in automotive transistor fabrication.</p>
                <p>Automotive junction qualification validates this profile not just at nominal process conditions but across the realistic process variation window the production fab actually experiences, since a junction profile that performs well at nominal conditions but degrades sharply under modest process drift would introduce exactly the kind of variability automotive zero-defect manufacturing is designed to eliminate.</p>
                <ul>
                    <li><strong>Junction Profile's Multi-Parameter Impact:</strong> Depth, dopant gradient, and lateral extent together determine drive current, short-channel susceptibility, and junction leakage simultaneously.</li><li><strong>Process-Window Robustness Validation:</strong> Qualification covers the realistic process variation window, not just nominal conditions, since sharp degradation under modest drift defeats zero-defect manufacturing goals.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Robustness} = \min_{\text{process window}} \left(\text{Performance}(\text{junction profile})\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spacer Dielectric k-Value</span><span class="ctrl-val" id="autospacersilicide_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l1_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_1();">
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
                <div class="ro-label">Parasitic Gate Capacitance (fF/µm)</div>
                <div class="ro-val" id="autospacersilicide_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l1_q1">
            <div class="quiz-q-text">Why does gate sidewall spacer width function as a distinct process parameter from the extension implant dose itself?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q1', 0)">A) The same implant dose produces a different effective channel-to-extension distance depending on how wide the spacer mask was during implantation</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q1', 1)">B) Spacer width and implant dose always produce identical effective channel-to-extension distance regardless of each other</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q1', 2)">C) Extension implant dose alone fully determines the channel-to-extension distance with no influence from spacer width</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q1', 3)">D) Spacer width has no relationship to where the extension implant actually lands relative to the channel</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l1_q2">
            <div class="quiz-q-text">Why must low-k spacer material qualification validate mechanical and thermal stability in addition to dielectric constant reduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q2', 0)">A) A spacer optimized purely for low dielectric constant that fails to withstand subsequent high-temperature processing would undermine the device's structural integrity</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q2', 1)">B) Dielectric constant reduction always automatically guarantees adequate mechanical and thermal stability</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q2', 2)">C) Mechanical and thermal stability have no relationship to a spacer material's suitability for automotive processing</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q2', 3)">D) Low-k spacer materials are never exposed to any high-temperature processing after their formation</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l1_q3">
            <div class="quiz-q-text">Why does automotive junction profile qualification validate performance across the realistic process variation window rather than only at nominal conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q3', 0)">A) A junction profile performing well at nominal conditions but degrading sharply under modest process drift would introduce exactly the variability zero-defect manufacturing is designed to eliminate</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q3', 1)">B) Process variation never actually affects junction profile performance in production fabs</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q3', 2)">C) Nominal-condition testing always perfectly predicts performance across the entire realistic process window</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l1_q3', 3)">D) Zero-defect manufacturing goals have no relationship to how junction profiles respond to process drift</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Spacers, Junctions and Silicide Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace1_name" placeholder="Enter your full name">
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
                <h3>Raised Source/Drain (RSD) Epitaxial Growth (SiGe / Si:C)</h3>
                <p>Raised source/drain structures grow additional epitaxial material above the original silicon surface before or in place of standard implantation, allowing the source/drain volume and resulting strain or dopant profile to be engineered more precisely than implantation into the existing substrate alone could achieve.</p>
                <p>Automotive RSD epitaxy qualification for SiGe or silicon-carbon validates selective growth confinement specifically within the active area, since epitaxial growth that extends beyond its intended boundary onto adjacent isolation or gate structures introduces unwanted strain or electrical coupling the RSD process was never intended to create.</p>
                <ul>
                    <li><strong>Engineered Volume and Profile:</strong> Epitaxial growth above the original surface allows source/drain volume, strain, and dopant profile to be engineered more precisely than implantation alone.</li><li><strong>Selective-Growth Confinement Requirement:</strong> Growth extending beyond intended active-area boundaries onto isolation or gate structures introduces unwanted strain or coupling never intended by the RSD design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{RSD}} = V_{\text{implant-only}} + \Delta V_{\text{epitaxial}}, \quad \text{confined strictly within active area}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Embedded SiGe Uniaxial Compressive Strain for PMOS</h3>
                <p>Embedded SiGe source/drain regions, grown with a larger lattice constant than the surrounding silicon, compress the PMOS channel uniaxially along the current flow direction, enhancing hole mobility and therefore PMOS drive current without requiring any change to the gate stack itself.</p>
                <p>Automotive strain engineering qualification validates that the compressive strain magnitude actually delivered in the finished device matches the strain predicted from germanium concentration alone, since practical factors like strain relaxation during subsequent thermal processing steps can reduce the as-grown strain level before it reaches the channel region where the mobility benefit actually matters.</p>
                <ul>
                    <li><strong>Lattice-Mismatch Compressive Strain:</strong> SiGe's larger lattice constant compresses the PMOS channel uniaxially, enhancing hole mobility and drive current without any gate stack change.</li><li><strong>As-Grown vs Delivered Strain Validation:</strong> Strain relaxation during subsequent thermal processing can reduce as-grown strain before it reaches the channel, requiring validation of actual delivered strain, not just predicted strain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{hole,strained}} = \mu_{\text{hole,unstrained}} \cdot (1 + \alpha \cdot \epsilon_{\text{compressive,delivered}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Tensile Strain Silicon for NMOS Drive Current Boosting</h3>
                <p>NMOS drive current benefits from tensile rather than compressive channel strain, achieved through techniques like a tensile-stressed contact etch stop liner that pulls the channel region rather than compressing it, the opposite strain direction from the compressive technique PMOS benefits from.</p>
                <p>Automotive dual-strain process integration qualification validates that applying tensile strain techniques for NMOS regions does not inadvertently relax or counteract the compressive strain carefully engineered into adjacent PMOS regions, since both strain types coexist on the same die and any process step affecting one must be verified not to degrade the other.</p>
                <ul>
                    <li><strong>Opposite Strain Requirement:</strong> NMOS benefits from tensile channel strain, the opposite direction from the compressive strain that benefits PMOS, requiring distinct strain engineering techniques.</li><li><strong>Dual-Strain Co-Existence Validation:</strong> Tensile strain applied for NMOS must not inadvertently relax or counteract carefully engineered PMOS compressive strain on the same die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{electron,strained}} = \mu_{\text{electron,unstrained}} \cdot (1 + \beta \cdot \epsilon_{\text{tensile}}), \quad \text{independently verified from PMOS strain}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SiGe Germanium Fraction (%)</span><span class="ctrl-val" id="autospacersilicide_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l2_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_2();">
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
                <div class="ro-label">PMOS Uniaxial Stress (GPa)</div>
                <div class="ro-val" id="autospacersilicide_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l2_q1">
            <div class="quiz-q-text">Why must RSD epitaxial growth be validated for selective confinement specifically within the active area?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q1', 0)">A) Growth extending beyond intended active-area boundaries onto isolation or gate structures introduces unwanted strain or electrical coupling never intended by the RSD design</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q1', 1)">B) Epitaxial growth outside the active area always has no electrical or mechanical effect on the device</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q1', 2)">C) RSD epitaxy is always perfectly confined to the active area with no possibility of overgrowth</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q1', 3)">D) Selective growth confinement has no relationship to the strain or coupling behavior of the finished device</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l2_q2">
            <div class="quiz-q-text">Why must automotive embedded SiGe strain qualification validate actual delivered strain rather than relying on predicted strain from germanium concentration alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q2', 0)">A) Strain relaxation during subsequent thermal processing can reduce the as-grown strain level before it reaches the channel region where the mobility benefit matters</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q2', 1)">B) Germanium concentration always perfectly predicts the final delivered strain with no possible loss during subsequent processing</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q2', 2)">C) Subsequent thermal processing steps always increase rather than decrease the as-grown strain level</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q2', 3)">D) Delivered strain at the channel has no relationship to germanium concentration or subsequent thermal exposure</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l2_q3">
            <div class="quiz-q-text">Why must dual-strain process integration verify that tensile strain techniques applied for NMOS do not degrade the compressive strain engineered into adjacent PMOS regions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q3', 0)">A) Both strain types coexist on the same die, and any process step affecting one strain region must be verified not to degrade the other</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q3', 1)">B) NMOS tensile strain and PMOS compressive strain are always completely isolated with no possible interaction on the same die</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q3', 2)">C) Applying tensile strain for NMOS always automatically enhances rather than threatens adjacent PMOS compressive strain</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l2_q3', 3)">D) Strain engineering techniques for NMOS and PMOS never actually coexist on the same automotive die design</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Spacers, Junctions and Silicide Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace2_name" placeholder="Enter your full name">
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
                <h3>Self-Aligned Silicide (Salicide: NiPtSi, CoSi2, TiSi2)</h3>
                <p>The self-aligned silicide process deposits metal across the entire wafer surface, then anneals to form silicide only where the metal directly contacts exposed silicon, with unreacted metal over oxide or nitride regions subsequently stripped away, naturally confining the silicide to source/drain and gate contact areas without requiring a separate masking step.</p>
                <p>Automotive salicide material selection among nickel-platinum silicide, cobalt disilicide, and titanium disilicide depends on the specific combination of contact resistance, thermal stability, and silicon consumption each metal-silicide system exhibits, with no single material optimal across every automotive process node and application simultaneously.</p>
                <ul>
                    <li><strong>Self-Alignment Mechanism:</strong> Metal reacts with silicon only where directly contacting it; unreacted metal over oxide/nitride is stripped, naturally confining silicide without a separate mask.</li><li><strong>Multi-Factor Material Selection:</strong> NiPtSi, CoSi2, and TiSi2 each trade contact resistance, thermal stability, and silicon consumption differently, with no single material optimal for every node and application.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Silicide}_{\text{selective}} = \text{Metal} \cap \text{ExposedSilicon}, \quad \text{no mask required}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Nickel-Platinum Silicide Thermal Stability (&gt;550°C)</h3>
                <p>Pure nickel silicide can transform into a higher-resistance phase at elevated temperature, but adding a small platinum fraction specifically suppresses this unwanted phase transformation, extending thermal stability above 550°C that pure nickel silicide alone cannot reliably maintain.</p>
                <p>Automotive NiPtSi qualification validates thermal stability specifically against the cumulative thermal budget of all subsequent back-end processing steps the silicide must survive, since any single process step's temperature staying below 550°C does not guarantee the silicide survives the full accumulated thermal exposure across the entire remaining fabrication sequence.</p>
                <ul>
                    <li><strong>Pt-Suppressed Phase Transformation:</strong> Platinum fraction suppresses the unwanted higher-resistance phase transformation pure nickel silicide undergoes, extending stability above 550°C.</li><li><strong>Cumulative Thermal Budget Validation:</strong> Any single subsequent process step staying below 550°C does not guarantee survival of the full accumulated thermal exposure across the remaining fabrication sequence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PhaseStable}(\text{NiPtSi}) \Leftarrow T_{\max,\text{any single step}} < 550°C \land \sum_{\text{steps}} \text{ThermalBudget} < \text{ThermalBudget}_{\text{limit}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Agglomeration Prevention via Platinum (Pt) Doping</h3>
                <p>Silicide agglomeration occurs when the thin silicide film breaks up into discrete islands at elevated temperature to minimize surface energy, a failure mode that dramatically increases contact resistance by reducing the continuous conductive silicide area, and platinum doping specifically raises the temperature at which this agglomeration onset occurs.</p>
                <p>Automotive silicide process qualification validates agglomeration resistance directly through post-anneal sheet resistance uniformity mapping, since agglomeration produces a spatially non-uniform resistance signature distinct from the uniform resistance shift a simple thickness variation would produce, making mapped uniformity a more diagnostic test than an average resistance measurement alone.</p>
                <ul>
                    <li><strong>Agglomeration Failure Mode:</strong> Thin silicide breaking into discrete islands at elevated temperature dramatically increases contact resistance by reducing continuous conductive area.</li><li><strong>Mapped-Uniformity Diagnostic Preference:</strong> Agglomeration produces a spatially non-uniform resistance signature distinct from uniform thickness-driven shift, making resistance mapping more diagnostic than a single average measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}}(\text{agglomerated}) \text{ spatially non-uniform}, \quad R_{\text{sheet}}(\text{thickness variation alone}) \text{ uniform shift}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Platinum Atomic Content (%)</span><span class="ctrl-val" id="autospacersilicide_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l3_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_3();">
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
                <div class="ro-label">Silicide Sheet Resistance (Ω/□)</div>
                <div class="ro-val" id="autospacersilicide_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l3_q1">
            <div class="quiz-q-text">Why does the self-aligned silicide process avoid requiring a separate masking step to confine silicide to contact areas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q1', 0)">A) Metal reacts with silicon only where directly contacting it, while unreacted metal over oxide or nitride is subsequently stripped away, naturally confining the silicide</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q1', 1)">B) Silicide forms uniformly across the entire wafer surface regardless of what material lies beneath the metal</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q1', 2)">C) A separate masking step is always still required even in a process called 'self-aligned' silicide</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q1', 3)">D) Metal only reacts with oxide and nitride surfaces, never with exposed silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l3_q2">
            <div class="quiz-q-text">Why is there no single automotive salicide material optimal across every process node and application simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q2', 0)">A) NiPtSi, CoSi2, and TiSi2 each trade off contact resistance, thermal stability, and silicon consumption differently</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q2', 1)">B) All salicide materials always provide exactly identical contact resistance, thermal stability, and silicon consumption</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q2', 2)">C) Salicide material selection has no relationship to contact resistance or thermal stability requirements</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q2', 3)">D) Only one silicide material has ever been qualified for use in any automotive process</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l3_q3">
            <div class="quiz-q-text">Why does platinum doping of nickel silicide specifically extend thermal stability above 550°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q3', 0)">A) Platinum suppresses the unwanted higher-resistance phase transformation that pure nickel silicide undergoes at elevated temperature</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q3', 1)">B) Platinum doping always lowers nickel silicide's thermal stability compared to pure nickel silicide</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q3', 2)">C) Pure nickel silicide never undergoes any phase transformation regardless of temperature</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l3_q3', 3)">D) Thermal stability of nickel silicide has no relationship to any dopant added to the film</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Spacers, Junctions and Silicide Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace3_name" placeholder="Enter your full name">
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
                <h3>Specific Contact Resistivity (ρc &lt; 10⁻⁸ Ω·cm²)</h3>
                <p>Specific contact resistivity normalizes contact resistance by contact area, producing a metal-silicon interface property independent of the specific contact geometry on a given design, which automotive contact qualification targets below 10⁻⁸ Ω·cm² as a benchmark reflecting adequately optimized silicide-to-silicon interface quality.</p>
                <p>Achieving this benchmark at automotive-scaled contact dimensions requires simultaneously optimizing dopant activation at the silicide-silicon interface, minimizing interfacial contamination, and selecting a silicide-dopant combination whose effective barrier height is low enough for the targeted resistivity, since no single optimization alone reliably achieves the full benchmark.</p>
                <ul>
                    <li><strong>Area-Normalized Interface Property:</strong> ρc normalizes contact resistance by area, producing a metal-silicon interface property independent of specific contact geometry on a given design.</li><li><strong>Multi-Factor Achievement Requirement:</strong> Reaching ρc below 10⁻⁸ Ω·cm² requires simultaneous dopant activation optimization, interfacial cleanliness, and barrier height selection — no single factor alone achieves it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_c = R_c \cdot A_{\text{contact}}, \quad \rho_c < 10^{-8}\ \Omega\cdot\text{cm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Schottky Barrier Height Tuning via Dipole Interface Layers</h3>
                <p>A thin dipole interface layer inserted between the silicide and silicon can shift the effective Schottky barrier height independent of the silicide material's own intrinsic barrier height, providing an additional tuning lever beyond silicide material selection alone.</p>
                <p>Automotive dipole layer qualification validates that this barrier height tuning remains stable across the device's full thermal operating range, since a dipole layer whose effect degrades or shifts at elevated temperature would introduce exactly the kind of parametric drift automotive contact resistance specifications are designed to bound.</p>
                <ul>
                    <li><strong>Independent Barrier Tuning Lever:</strong> A thin dipole interface layer shifts effective Schottky barrier height independent of the silicide material's own intrinsic barrier height.</li><li><strong>Thermal Stability of Tuning Effect:</strong> Dipole layer effect must remain stable across the full thermal operating range, since degradation at elevated temperature would introduce unbounded parametric drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_{B,\text{effective}} = \phi_{B,\text{silicide intrinsic}} + \Delta\phi_{B,\text{dipole layer}}(T)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Ultra-Shallow Junction (USJ) Doping Gradient Engineering</h3>
                <p>Ultra-shallow junctions pack a steep dopant concentration gradient into an extremely thin depth, required to limit short-channel effects at scaled gate lengths, but this steepness is fundamentally limited by dopant diffusion during any subsequent thermal processing step, however brief.</p>
                <p>Automotive USJ qualification specifically validates the junction depth and gradient steepness after the full thermal budget of all remaining process steps has been applied, not just immediately after the implant and initial anneal, since even minimal diffusion during later steps can measurably broaden a junction gradient that was adequately steep at the point of initial formation.</p>
                <ul>
                    <li><strong>Steep-Gradient Thin-Depth Requirement:</strong> USJs pack a steep dopant gradient into extremely thin depth to limit short-channel effects, fundamentally limited by diffusion during any subsequent thermal step.</li><li><strong>Full-Thermal-Budget Validation:</strong> Junction depth/gradient validated after the full remaining process thermal budget, not just immediately post-implant, since later minimal diffusion can measurably broaden the gradient.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dN}{dx}\bigg|_{\text{final}} < \frac{dN}{dx}\bigg|_{\text{post-implant}} \quad \text{(gradient broadens with any subsequent thermal exposure)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Dopant Density (cm⁻³)</span><span class="ctrl-val" id="autospacersilicide_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l4_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_4();">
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
                <div class="ro-label">Contact Resistivity ρc (Ω·cm²)</div>
                <div class="ro-val" id="autospacersilicide_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l4_q1">
            <div class="quiz-q-text">Why does automotive silicide qualification validate agglomeration resistance through spatial sheet resistance mapping rather than relying on a single average resistance measurement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q1', 0)">A) Agglomeration produces a spatially non-uniform resistance signature distinct from the uniform resistance shift a simple thickness variation would produce</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q1', 1)">B) Agglomeration and thickness variation always produce identical resistance signatures across the wafer</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q1', 2)">C) A single average resistance measurement always reveals agglomeration just as reliably as spatial mapping</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q1', 3)">D) Agglomeration failure never actually produces any measurable change in sheet resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l4_q2">
            <div class="quiz-q-text">Why does achieving specific contact resistivity below 10⁻⁸ Ω·cm² require simultaneous optimization of multiple factors rather than any single improvement alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q2', 0)">A) Dopant activation, interfacial cleanliness, and barrier height selection must all be optimized together, since no single factor alone reliably achieves the full benchmark</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q2', 1)">B) Dopant activation alone is always sufficient to achieve the target contact resistivity regardless of other factors</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q2', 2)">C) Specific contact resistivity depends entirely on contact geometry with no dependence on interface quality</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q2', 3)">D) Barrier height selection has no relationship to achieving a given specific contact resistivity target</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l4_q3">
            <div class="quiz-q-text">Why must dipole interface layer barrier-height tuning be validated for stability across the device's full thermal operating range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q3', 0)">A) A dipole layer whose effect degrades or shifts at elevated temperature would introduce parametric drift that automotive contact resistance specifications are designed to bound</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q3', 1)">B) Dipole interface layers always maintain perfectly constant barrier-height tuning regardless of temperature</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q3', 2)">C) Barrier height tuning effects have no relationship to device operating temperature in any circumstance</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l4_q3', 3)">D) Automotive contact resistance specifications have no concern with parametric drift over temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Spacers, Junctions and Silicide Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace4_name" placeholder="Enter your full name">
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
                <h3>Junction Leakage (Band-to-Band Tunneling & Trap-Assisted)</h3>
                <p>Band-to-band tunneling leakage occurs when the junction's electric field is strong enough for carriers to tunnel directly across the bandgap, while trap-assisted tunneling instead uses defect states within the junction as stepping stones, two distinct leakage mechanisms responding to different junction design parameters.</p>
                <p>Automotive junction leakage qualification distinguishes these two mechanisms through their different dependence on junction doping abruptness and defect density, since a junction redesign that reduces band-to-band tunneling by softening the doping gradient could simultaneously increase trap-assisted leakage if the gradient change introduces more defects, requiring both mechanisms to be tracked independently rather than optimized as a single combined leakage number.</p>
                <ul>
                    <li><strong>Two Distinct Leakage Mechanisms:</strong> Band-to-band tunneling crosses the bandgap directly under strong field; trap-assisted tunneling uses defect states as stepping stones, responding to different design parameters.</li><li><strong>Independent Mechanism Tracking:</strong> A gradient softening that reduces band-to-band tunneling could increase trap-assisted leakage via introduced defects, requiring both mechanisms tracked separately, not as one combined number.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leakage,total}} = I_{\text{BTBT}}(E_{\text{field}}) + I_{\text{trap-assisted}}(N_{\text{traps}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Temperature Leakage Current at 150°C Junctions</h3>
                <p>Junction leakage current rises substantially at elevated temperature through increased thermal carrier generation, and automotive junction qualification tracks this leakage specifically at 150°C to represent the elevated ambient and self-heating conditions junctions experience in automotive operating environments.</p>
                <p>Automotive 150°C leakage qualification distinguishes leakage attributable to the junction's own intrinsic design from leakage attributable to process-induced defects introduced during fabrication, since these two leakage sources respond differently to further process improvement, with intrinsic leakage requiring a junction redesign while defect-driven leakage requires process cleanliness improvement instead.</p>
                <ul>
                    <li><strong>Elevated-Temperature Leakage Rise:</strong> Thermal carrier generation increases leakage substantially at elevated temperature, tracked at 150°C to represent automotive ambient and self-heating conditions.</li><li><strong>Source-Attributed Improvement Path:</strong> Intrinsic design-driven leakage requires junction redesign to improve; process-defect-driven leakage instead requires process cleanliness improvement, a distinct corrective path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leakage}}(150°C) = I_{\text{leakage,intrinsic}}(150°C) + I_{\text{leakage,defect-driven}}(150°C)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Silicide Encroachment & Gate Oxide Rupture Prevention</h3>
                <p>Silicide encroachment occurs when the silicide reaction front advances laterally beneath the gate spacer edge farther than intended, risking contact with or damage to the gate oxide if the encroachment reaches close enough to the channel region.</p>
                <p>Automotive silicide process qualification validates encroachment distance specifically against the spacer width margin designed to prevent exactly this failure mode, since a silicide process qualified only for average encroachment behavior without accounting for process variation in the encroachment distance itself could still occasionally produce an encroachment event reaching the gate oxide in a worst-case process corner.</p>
                <ul>
                    <li><strong>Lateral Encroachment Risk:</strong> Silicide reaction front advancing beneath the spacer edge farther than intended risks gate oxide contact or damage if it reaches close enough to the channel.</li><li><strong>Worst-Case Process Corner Validation:</strong> Average encroachment behavior qualification is insufficient; process variation in encroachment distance itself must be bounded to prevent a worst-case corner from reaching the gate oxide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{encroachment,worst-case}} = d_{\text{encroachment,mean}} + k\sigma_{\text{encroachment}} < w_{\text{spacer,margin}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Peak Junction Electric Field (MV/cm)</span><span class="ctrl-val" id="autospacersilicide_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l5_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_5();">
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
                <div class="ro-label">BTBT Leakage Current (nA/µm)</div>
                <div class="ro-val" id="autospacersilicide_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l5_q1">
            <div class="quiz-q-text">Why must band-to-band tunneling and trap-assisted tunneling leakage be tracked as independent mechanisms rather than optimized as one combined leakage number?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q1', 0)">A) A gradient softening that reduces band-to-band tunneling could simultaneously increase trap-assisted leakage if the change introduces more defects</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q1', 1)">B) Band-to-band tunneling and trap-assisted tunneling always respond identically to any junction design change</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q1', 2)">C) Reducing one leakage mechanism always automatically reduces the other mechanism by an equal amount</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q1', 3)">D) Junction doping abruptness and defect density have no relationship to either leakage mechanism</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l5_q2">
            <div class="quiz-q-text">Why does 150°C junction leakage qualification distinguish leakage attributable to intrinsic junction design from leakage attributable to process-induced defects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q2', 0)">A) These two leakage sources respond differently to improvement, with intrinsic leakage requiring junction redesign while defect-driven leakage requires process cleanliness improvement</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q2', 1)">B) Intrinsic design leakage and defect-driven leakage always require exactly the same corrective action</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q2', 2)">C) Process-induced defects never actually contribute any measurable leakage at elevated junction temperature</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q2', 3)">D) Distinguishing leakage source has no bearing on what corrective action engineers should take</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l5_q3">
            <div class="quiz-q-text">Why must silicide encroachment qualification account for the worst-case process corner rather than only average encroachment behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q3', 0)">A) A process qualified only for average encroachment without accounting for its variation could still occasionally produce an encroachment event reaching the gate oxide in a worst-case corner</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q3', 1)">B) Encroachment distance is always perfectly identical across every device on a wafer with zero variation</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q3', 2)">C) Average encroachment behavior always guarantees that no individual device will ever reach the gate oxide</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l5_q3', 3)">D) Process variation in encroachment distance has no relationship to the risk of gate oxide damage</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Spacers, Junctions and Silicide Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Silicide Electromigration & Stress Voiding</h3>
                <p>Silicide and contact structures carrying automotive current densities are subject to both electromigration, driven by sustained current flow, and stress voiding, driven by mechanical stress gradients even without current flow, two independent degradation mechanisms both qualified under AEC-Q100 for silicide-level reliability.</p>
                <p>Automotive silicide reliability qualification validates both mechanisms independently at the silicide-contact interface specifically, since this interface's reliability behavior under electromigration and stress voiding can differ from the behavior of a pure metal interconnect line the same qualification framework also covers, requiring silicide-specific test structures rather than reusing generic interconnect test data.</p>
                <ul>
                    <li><strong>Dual Independent Degradation Mechanisms:</strong> Electromigration (current-driven) and stress voiding (stress-driven, current-independent) are both qualified independently for silicide-level reliability.</li><li><strong>Silicide-Specific Test Structure Requirement:</strong> Silicide-contact interface reliability can differ from pure metal interconnect behavior, requiring dedicated silicide test structures rather than reused generic interconnect data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{silicide}} = \text{Qualified}_{\text{EM, silicide-specific}} \land \text{Qualified}_{\text{stress-voiding, silicide-specific}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Contact Plug Voiding Under Severe Pulsed Overcurrents</h3>
                <p>A brief but severe overcurrent pulse, such as an automotive ESD event or transient fault condition, can generate enough localized Joule heating at a contact plug to produce a void even though the pulse duration is far too short for conventional sustained-current electromigration to be the primary mechanism.</p>
                <p>Automotive contact plug qualification specifically tests pulsed overcurrent robustness as a distinct stress condition from both sustained electromigration testing and standard ESD qualification, since the combination of current magnitude and extremely short duration this test targets falls between the stress profiles those other established qualification tests were designed to characterize.</p>
                <ul>
                    <li><strong>Pulse-Specific Voiding Mechanism:</strong> Brief severe overcurrent generates enough localized Joule heating to void a contact plug through a mechanism distinct from conventional sustained-current electromigration.</li><li><strong>Gap-Filling Qualification Requirement:</strong> Pulsed overcurrent robustness falls between the stress profiles of sustained EM testing and standard ESD qualification, requiring its own dedicated test condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{local}}(t_{\text{pulse}}) = \frac{I_{\text{pulse}}^2 \cdot R_{\text{contact}} \cdot t_{\text{pulse}}}{C_{th}}, \quad t_{\text{pulse}} \ll t_{\text{sustained EM}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Transmission Line Measurement (TLM) Process Control</h3>
                <p>TLM test structures measure specific contact resistivity by fabricating a series of contacts at varying spacing and extracting contact resistance from the resulting resistance-versus-spacing relationship, providing a direct electrical measurement rather than relying on a geometric estimate of contact area alone.</p>
                <p>Automotive TLM process control runs these structures as a standard in-line monitor across production lots, since TLM-extracted contact resistivity responds to actual process variation in silicide formation and dopant activation in a way that a purely geometric contact area calculation, without direct electrical measurement, cannot capture.</p>
                <ul>
                    <li><strong>Direct Electrical Contact Resistivity Extraction:</strong> TLM extracts contact resistivity from resistance-versus-spacing measurement across a contact series, providing direct electrical data rather than a geometric area estimate.</li><li><strong>In-Line Process Variation Sensitivity:</strong> TLM-extracted resistivity responds to actual silicide/dopant activation process variation that a purely geometric calculation without electrical measurement cannot capture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{total}}(d) = R_{\text{sheet}} \cdot \frac{d}{W} + 2R_c, \quad R_c \text{ extracted from the } y\text{-intercept}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pulsed Current Density (MA/cm²)</span><span class="ctrl-val" id="autospacersilicide_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l6_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_6();">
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
                <div class="ro-label">Contact EM Resistance Drift (%)</div>
                <div class="ro-val" id="autospacersilicide_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l6_q1">
            <div class="quiz-q-text">Why does automotive silicide reliability qualification require silicide-specific test structures rather than reusing generic metal interconnect electromigration and stress-voiding data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q1', 0)">A) The silicide-contact interface's reliability behavior under electromigration and stress voiding can differ from a pure metal interconnect line's behavior</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q1', 1)">B) Silicide and pure metal interconnect lines always exhibit identical electromigration and stress-voiding behavior</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q1', 2)">C) Generic interconnect test data always perfectly predicts silicide-contact interface reliability with no need for separate testing</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q1', 3)">D) Electromigration and stress voiding never actually occur at the silicide-contact interface specifically</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l6_q2">
            <div class="quiz-q-text">Why does pulsed overcurrent contact plug voiding require its own dedicated qualification test rather than being covered by existing electromigration or ESD testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q2', 0)">A) The combination of current magnitude and extremely short duration this test targets falls between the stress profiles those other established qualification tests were designed to characterize</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q2', 1)">B) Pulsed overcurrent voiding is identical in mechanism and timescale to conventional sustained-current electromigration</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q2', 2)">C) Standard ESD qualification already fully characterizes the specific stress condition pulsed overcurrent testing targets</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q2', 3)">D) Contact plugs never actually experience any brief, severe overcurrent events in real automotive operation</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l6_q3">
            <div class="quiz-q-text">Why is TLM-extracted contact resistivity more sensitive to actual process variation than a purely geometric contact area calculation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q3', 0)">A) TLM-extracted resistivity responds to actual silicide formation and dopant activation process variation, which a geometric calculation without direct electrical measurement cannot capture</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q3', 1)">B) Geometric contact area calculations always capture every relevant process variation just as accurately as direct electrical measurement</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q3', 2)">C) TLM structures measure only the physical contact area with no actual electrical current flow involved</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l6_q3', 3)">D) Silicide formation and dopant activation never actually vary across a production lot in any measurable way</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Spacers, Junctions and Silicide AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace6_name" placeholder="Enter your full name">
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
                <h3>Wraparound Contacts for 3D Nanosheets & CFETs</h3>
                <p>Wraparound contacts extend silicide and contact metal around multiple exposed facets of a 3D nanosheet or CFET's source/drain epitaxy rather than landing on a single flat top surface, increasing effective contact area within the same device footprint these advanced 3D architectures require.</p>
                <p>Automotive wraparound contact qualification for these 3D architectures validates silicide formation uniformity across every exposed facet independently, since a silicide reaction that forms uniformly on a flat top surface does not automatically form with equivalent quality on vertically-oriented or undercut facet surfaces the 3D geometry introduces.</p>
                <ul>
                    <li><strong>Multi-Facet Area Increase:</strong> Silicide and contact metal extend around multiple exposed facets rather than a single flat top surface, increasing effective contact area within the same 3D device footprint.</li><li><strong>Per-Facet Uniformity Validation:</strong> Silicide formation quality on vertically-oriented or undercut facets is not guaranteed by uniform flat-top-surface formation, requiring independent per-facet verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A_{\text{wraparound}} = A_{\text{top}} + \sum_{\text{facets}} A_{\text{facet}}, \quad \text{each facet independently verified for silicide quality}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolayer Graphene and 2D Material Diffusion Barriers</h3>
                <p>A monolayer graphene or other 2D material barrier inserted between silicide and the underlying contact metal can block unwanted metal interdiffusion while adding negligible thickness compared to a conventional diffusion barrier layer, relevant as contact dimensions shrink to scales where even thin conventional barriers consume a significant fraction of the available contact volume.</p>
                <p>Automotive 2D material barrier qualification validates both diffusion-blocking effectiveness and long-term mechanical integrity of the atomically thin layer under automotive thermal cycling, since a barrier effective at blocking diffusion under nominal conditions but prone to developing pinhole defects under repeated thermal stress would provide only temporary rather than durable protection.</p>
                <ul>
                    <li><strong>Negligible-Thickness Diffusion Blocking:</strong> A 2D material barrier blocks metal interdiffusion while adding negligible thickness versus conventional barriers, valuable as contact dimensions shrink.</li><li><strong>Durability-Under-Cycling Validation:</strong> Must confirm the atomically thin layer resists pinhole defects under repeated automotive thermal cycling, not just nominal-condition diffusion blocking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BarrierEffectiveness}(t_{\text{cycling}}) = \text{Effectiveness}(0) \cdot (1 - P_{\text{pinhole}}(t_{\text{cycling}}))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Silicide & Junctions Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive silicide and junction engineering is reserved for contributors whose spacer, silicide material, or contact architecture innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in contact resistance or field failure rate.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as device architectures scaled from planar transistors toward 3D nanosheet and CFET structures, not merely whether it solved the specific silicide or junction challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Silicide & Junctions Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in contact resistance or field failure rate.</li><li><strong>3D-Architecture-Scaling Durability Criterion:</strong> Judged on benefit holding up as architectures scaled from planar toward 3D nanosheet/CFET structures, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\rho_c)_p \cdot \text{ArchitectureGenerationsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Spacers, Junctions and Silicide Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spacers, junctions and silicide.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Contact Area</span><span class="ctrl-val" id="autospacersilicide_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospacersilicide_l7_c1_val').innerText = this.value + ' %'; updateLab_autospacersilicide_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospacersilicide_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospacersilicide_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospacersilicide_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autospacersilicide_7();">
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
                <div class="ro-label">Total Contact Resistance (Ω·µm)</div>
                <div class="ro-val" id="autospacersilicide_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospacersilicide_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospacersilicide_l7_q1">
            <div class="quiz-q-text">Why must wraparound contact qualification for 3D nanosheets verify silicide formation uniformity on each exposed facet independently?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q1', 0)">A) A silicide reaction forming uniformly on a flat top surface does not automatically form with equivalent quality on vertically-oriented or undercut facet surfaces</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q1', 1)">B) Silicide formation quality is always identical regardless of whether the surface is flat, vertical, or undercut</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q1', 2)">C) 3D nanosheet and CFET structures only ever present flat top surfaces for silicide formation</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q1', 3)">D) Verifying silicide uniformity on non-flat facets provides no additional information beyond flat-surface verification</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l7_q2">
            <div class="quiz-q-text">Why must 2D material diffusion barrier qualification validate durability under thermal cycling, not just nominal-condition diffusion-blocking effectiveness?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q2', 0)">A) A barrier effective at blocking diffusion under nominal conditions but prone to developing pinhole defects under repeated thermal stress would provide only temporary rather than durable protection</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q2', 1)">B) 2D material barriers are always immune to developing pinhole defects regardless of thermal cycling exposure</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q2', 2)">C) Nominal-condition diffusion-blocking testing always perfectly predicts long-term barrier durability under cycling</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q2', 3)">D) Thermal cycling has no relationship to whether an atomically thin barrier layer develops defects over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospacersilicide_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Silicide & Junctions Distinguished Fellow Honors from solving a single generation's silicide or junction challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as architectures scaled from planar transistors toward 3D nanosheet and CFET structures</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single silicide or junction challenge once</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q3', 2)">C) Scaling toward 3D nanosheet and CFET structures has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autospacersilicide_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how device architectures evolve over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autospacersilicide_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Spacers, Junctions and Silicide Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospace7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Spacers, Junctions and Silicides</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SPACER-921-L1-00000000-VERIFIED</div>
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
    "autospacersilicide_l1_q1": {
        "correct": 0,
        "exp": "Because the spacer physically masks the implant, its width directly shapes where the extension lands relative to the channel, meaning the same dose produces a different effective distance depending on spacer width."
    },
    "autospacersilicide_l1_q2": {
        "correct": 0,
        "exp": "Because the spacer must survive the remaining fabrication sequence's thermal exposure, a material chosen purely for its low dielectric constant without adequate stability would compromise structural integrity even while achieving its capacitance goal."
    },
    "autospacersilicide_l1_q3": {
        "correct": 0,
        "exp": "Because real production experiences process variation, not just nominal conditions, a junction profile that is fragile to modest drift would reintroduce the field variability automotive zero-defect manufacturing specifically aims to prevent."
    },
    "autospacersilicide_l2_q1": {
        "correct": 0,
        "exp": "Because growth escaping the intended active-area boundary can introduce unintended strain or electrical coupling to adjacent structures, confinement must be specifically validated rather than assumed from the selective-growth process alone."
    },
    "autospacersilicide_l2_q2": {
        "correct": 0,
        "exp": "Because strain relaxation can occur during later thermal steps, the strain predicted purely from germanium concentration at growth time may not match what actually reaches and benefits the channel, requiring direct validation of delivered strain."
    },
    "autospacersilicide_l2_q3": {
        "correct": 0,
        "exp": "Because both NMOS and PMOS strain regions exist on the same die, a process step intended to benefit one region could inadvertently relax or counteract the other, requiring explicit cross-verification between the two."
    },
    "autospacersilicide_l3_q1": {
        "correct": 0,
        "exp": "Because the silicide reaction only occurs where metal directly contacts exposed silicon, and unreacted metal elsewhere is stripped afterward, the process naturally self-confines silicide formation without needing a dedicated masking step."
    },
    "autospacersilicide_l3_q2": {
        "correct": 0,
        "exp": "Because each candidate silicide material presents a different balance of contact resistance, thermal stability, and silicon consumption, the optimal choice depends on the specific node and application's priorities rather than being universal."
    },
    "autospacersilicide_l3_q3": {
        "correct": 0,
        "exp": "Because pure nickel silicide is prone to transforming into a higher-resistance phase at elevated temperature, adding platinum specifically suppresses this transformation, extending the usable thermal stability range beyond what pure nickel silicide achieves."
    },
    "autospacersilicide_l4_q1": {
        "correct": 0,
        "exp": "Because agglomeration creates a spatially patchy resistance pattern distinct from a uniform thickness-driven shift, only spatial mapping can reliably distinguish this specific failure mode from ordinary process variation."
    },
    "autospacersilicide_l4_q2": {
        "correct": 0,
        "exp": "Because the achieved resistivity depends jointly on activation, cleanliness, and barrier height, improving only one factor while neglecting the others would fail to reach the target, requiring coordinated optimization across all three."
    },
    "autospacersilicide_l4_q3": {
        "correct": 0,
        "exp": "Because automotive qualification specifically bounds parametric drift, a dipole layer whose barrier-height effect shifts with temperature would reintroduce exactly the kind of variability the qualification process is meant to control."
    },
    "autospacersilicide_l5_q1": {
        "correct": 0,
        "exp": "Because the two mechanisms respond to different design parameters, a change aimed at reducing one, like softening the doping gradient, could inadvertently worsen the other by introducing defects, requiring independent tracking rather than a single combined metric."
    },
    "autospacersilicide_l5_q2": {
        "correct": 0,
        "exp": "Because the two leakage sources require fundamentally different fixes, intrinsic design limits needing a redesign versus defects needing cleaner processing, correctly attributing the observed leakage is essential for choosing the right corrective path."
    },
    "autospacersilicide_l5_q3": {
        "correct": 0,
        "exp": "Because encroachment distance varies across the process distribution, qualifying only the average could still allow a worst-case tail event to reach the gate oxide, requiring the margin to account for process variation, not just the mean behavior."
    },
    "autospacersilicide_l6_q1": {
        "correct": 0,
        "exp": "Because the silicide-contact interface can degrade through these mechanisms differently than a pure metal line would, dedicated silicide-specific test structures are needed rather than assuming generic interconnect reliability data transfers directly."
    },
    "autospacersilicide_l6_q2": {
        "correct": 0,
        "exp": "Because this stress condition's combination of magnitude and duration sits between what sustained electromigration testing and standard ESD testing were each designed to characterize, a dedicated test is needed to cover this specific gap."
    },
    "autospacersilicide_l6_q3": {
        "correct": 0,
        "exp": "Because TLM directly measures electrical resistance behavior across varying contact spacing, it captures the actual effects of silicide and dopant activation process variation that a purely geometric area estimate, lacking any electrical measurement, would miss entirely."
    },
    "autospacersilicide_l7_q1": {
        "correct": 0,
        "exp": "Because silicide formation behavior can differ on non-flat, vertically-oriented, or undercut surfaces compared to a flat top surface, uniform formation on the flat surface alone does not guarantee equivalent quality on every exposed 3D facet."
    },
    "autospacersilicide_l7_q2": {
        "correct": 0,
        "exp": "Because the atomically thin barrier could develop pinhole defects under repeated thermal stress even if it performs well under nominal single-exposure conditions, qualification must specifically validate durability across realistic thermal cycling."
    },
    "autospacersilicide_l7_q3": {
        "correct": 0,
        "exp": "Because device architectures have evolved from planar transistors toward 3D nanosheet and CFET structures, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that architectural evolution, not just its original-era performance."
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
        "title": "Automotive Spacers, Junctions and Silicide Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 1."
    },
    "2": {
        "title": "Automotive Spacers, Junctions and Silicide Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 2."
    },
    "3": {
        "title": "Automotive Spacers, Junctions and Silicide Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 3."
    },
    "4": {
        "title": "Automotive Spacers, Junctions and Silicide Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 4."
    },
    "5": {
        "title": "Automotive Spacers, Junctions and Silicide Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 5."
    },
    "6": {
        "title": "Automotive Spacers, Junctions and Silicide AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 6."
    },
    "7": {
        "title": "Automotive Spacers, Junctions and Silicide Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Spacers, Junctions and Silicide at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautospace' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SPACER-921-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autospacersilicide_1() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_2() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_3() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_4() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_5() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_6() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospacersilicide_7() {

                    var c1 = parseFloat(document.getElementById('autospacersilicide_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autospacersilicide_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospacersilicide_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autospacersilicide_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autospacersilicide_1();
    updateLab_autospacersilicide_2();
    updateLab_autospacersilicide_3();
    updateLab_autospacersilicide_4();
    updateLab_autospacersilicide_5();
    updateLab_autospacersilicide_6();
    updateLab_autospacersilicide_7();
    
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
