<?php
// CFS GAA
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>GAA | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS GAA: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The 2nm nanosheet paradigm: transitioning from 3-sided FinFETs to 4-sided Gate-All-Around (GAA) channels, epitaxial Si/SiGe superlattice growth, inner spacer formation, selective sacrificial release etching, ALD high-k metal gate wrapping, nanosheet width modulation, and quantum subband confinement.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/gaa.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="GAA | CFS Masterclasses">
    <meta property="og:description" content="The 2nm nanosheet paradigm: transitioning from 3-sided FinFETs to 4-sided Gate-All-Around (GAA) channels, epitaxial Si/SiGe superlattice growth, inner spacer formation, selective sacrificial release etching, ALD high-k metal gate wrapping, nanosheet width modulation, and quantum subband confinement.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/gaa.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gaa.php" style="color: #76b900; font-weight: 700;">GAA <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> 4-Sided Electrostatics, Epitaxial Superlattices & MBCFET Architecture
    </div>
    <h1>GAA</h1>
    <p>The 2nm nanosheet paradigm: transitioning from 3-sided FinFETs to 4-sided Gate-All-Around (GAA) channels, epitaxial Si/SiGe superlattice growth, inner spacer formation, selective sacrificial release etching, ALD high-k metal gate wrapping, nanosheet width modulation, and quantum subband confinement.</p>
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

<!-- LEVEL 1: THE FLOATING NANOSHEET BRIDGES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Floating Nanosheet Bridges</div>
            <div class="level-subtitle">Discover how scientists learned to lift silicon channels into floating bridges so the gate could wrap all four sides—top, bottom, left, and right.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Why the Fin Needed a Fourth Wall</h3>
                <p>In a FinFET, the metal gate grabbed the shark fin from three sides: top, left, and right. But the bottom of the fin was still stuck to the silicon wafer floor!</p>
                <p>At the 2-nanometer scale, electrons started sneaking through that unprotected bottom floor. To achieve 100% airtight control, scientists had to lift the silicon up off the floor so the gate could wrap underneath too!</p>
                <ul>
                    <li><strong>Leaky Sub-Fin Floor:</strong> FinFETs had an open bottom where parasitic leakage escaped.</li><li><strong>Full 360° Wrap:</strong> Gate-All-Around surrounds every nanometer of the channel perimeter with zero gaps.</li><li><strong>Total Electrostatic Lock:</strong> The gate completely encloses the channel like a tunnel enclosing a subway train.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GAA Perimeter} = 2 \times (W_{\text{sheet}} + T_{\text{sheet}}) \quad\text{(4-Sided Coverage)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Layered Sandwich Trick</h3>
                <p>How can you build a floating silicon bridge that hovers in mid-air? You build a layered sandwich! Engineers grow alternating layers of silicon (Si) and silicon-germanium (SiGe).</p>
                <p>Silicon-germanium is a sacrificial material. When the transistor structure is carved, special chemical gas washes across the wafer. The gas dissolves away all the SiGe 'bread', leaving behind pure silicon 'cheese' slices floating with empty space between them!</p>
                <ul>
                    <li><strong>Epitaxial Superlattice:</strong> Alternating atomically flat layers of Si and SiGe.</li><li><strong>Sacrificial Release:</strong> A selective gas etches away SiGe while leaving silicon completely untouched.</li><li><strong>Suspended Nanosheets:</strong> Typically 3 or 4 horizontal ribbon sheets stacked vertically like bunk beds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selective Etch}: \text{SiGe (dissolved away)} + \text{Si (remains as suspended bridges)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Wrapping the Bunk Beds: MBCFET</h3>
                <p>Once the nanosheets are floating, an atomic-scale cloud of metal and glass coats every sheet from top, bottom, left, and right. This structure is called a Multi-Bridge Channel FET (MBCFET).</p>
                <p>Because the sheets are horizontal ribbons, they can be made narrow for ultra-low-power smartwatches or wide for blazing-fast supercomputer AI chips—all on the exact same silicon wafer!</p>
                <ul>
                    <li><strong>Bunk Bed Stacking:</strong> 3 nanosheets deliver 3x the current inside the exact same wafer footprint.</li><li><strong>Customizable Width:</strong> Designers can choose any sheet width from 15 to 55 nanometers.</li><li><strong>Maximum Drive Strength:</strong> Highest current per unit footprint in semiconductor history.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\text{eff, total}} = N_{\text{sheets}} \times 2 \cdot (W_{\text{ns}} + T_{\text{ns}})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 1</div>
            <div class="lab-title">Interactive GAA Nanosheet Stack Builder</div>
            <div class="lab-subtitle">Select the number of stacked nanosheets, sheet width, and sheet thickness to calculate total effective channel width and compare drive current against a FinFET.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheet Count $N_{sheets}$</span><span class="ctrl-val" id="gaa1_ns_val">3 sheets</span></div>
                    <input type="range" class="ctrl-slider" id="gaa1_ns" min="1" max="4" step="1" value="3" oninput="document.getElementById('gaa1_ns_val').innerText = this.value + ' sheets'; updateLab_gaa_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheet Width $W_{ns}$ (nm)</span><span class="ctrl-val" id="gaa1_w_val">35 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa1_w" min="15" max="60" step="5" value="35" oninput="document.getElementById('gaa1_w_val').innerText = this.value + ' nm'; updateLab_gaa_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheet Thickness $T_{ns}$ (nm)</span><span class="ctrl-val" id="gaa1_t_val">5 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa1_t" min="4" max="8" step="1" value="5" oninput="document.getElementById('gaa1_t_val').innerText = this.value + ' nm'; updateLab_gaa_1();">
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
                <div class="ro-label">Total Effective Width $W_{eff}$</div>
                <div class="ro-val" id="gaa1_weff">240 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Drive Current $I_{ON}$</div>
                <div class="ro-val" id="gaa1_curr">336 µA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Drive Boost vs 1-Fin</div>
                <div class="ro-val" id="gaa1_gain">+118% Current</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Level 1 Assessment: Gate-All-Around Basics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l1_q1">
            <div class="quiz-q-text">What is the primary physical distinction between a FinFET and a Gate-All-Around (GAA) nanosheet transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q1', 0)">A) FinFET covers 3 sides of the fin while the bottom remains connected to the substrate; GAA encloses all 4 sides of suspended nanosheet channels</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q1', 1)">B) GAA transistors are made out of wood instead of silicon</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q1', 2)">C) FinFETs run on AC power while GAA runs on solar power</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q1', 3)">D) GAA transistors do not require electrical current to operate</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l1_q2">
            <div class="quiz-q-text">How do semiconductor engineers suspend silicon nanosheets in mid-air before depositing the gate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q2', 0)">A) By growing an alternating Si / SiGe epitaxial superlattice and selectively etching away the sacrificial SiGe layers</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q2', 1)">B) By using microscopic magnets to float individual silicon atoms</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q2', 2)">C) By tying them with invisible nylon strings</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q2', 3)">D) By heating the wafer until the bottom evaporates</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l1_q3">
            <div class="quiz-q-text">What is the formula for the effective channel width W_eff of a stack of N nanosheets, each with width W and thickness T?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q3', 0)">A) W_eff = N * 2 * (W + T)</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q3', 1)">B) W_eff = N * W * T</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q3', 2)">C) W_eff = W / (N * T)</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l1_q3', 3)">D) W_eff = 4 * N * (W^2 + T^2)</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: GAA Nanosheet Apprentice</h4>
            <p>Conferred for mastering the architectural shift to 4-sided Gate-All-Around electrostatics, Si/SiGe superlattice release mechanics, and effective channel width scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: EPITAXIAL SUPERLATTICES & VARIABLE SHEET WIDTH -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Epitaxial Superlattices & Variable Sheet Width</div>
            <div class="level-subtitle">Learn how epitaxial superlattices are grown atom-by-atom, how variable sheet width overcomes fin quantization, and why inner spacers prevent parasitic capacitance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Si/SiGe Epitaxial Superlattice</h3>
                <p>GAA manufacturing begins in an ultra-high vacuum Chemical Vapor Deposition (CVD) chamber. Silane ($\text{SiH}_4$) and germane ($\text{GeH}_4$) gases flow alternately over a pristine silicon wafer at $650^\circ\text{C}$.</p>
                <p>Silicon and silicon-germanium share the same diamond cubic crystal structure. By keeping the germanium concentration at $25\text{–}30\%$ and layer thickness under $10\ \text{nm}$, the lattice grows pseudomorphically without generating misfit dislocations.</p>
                <ul>
                    <li><strong>Pseudomorphic Growth:</strong> Crystal atoms align seamlessly across the hetero-interface without breaking atomic bonds.</li><li><strong>Critical Thickness ($h_c$):</strong> Maximum allowable thickness before lattice mismatch causes misfit dislocations.</li><li><strong>Stack Repeat:</strong> Typically 3 cycles: $[\text{SiGe}_{30\%}\ (10\text{nm}) / \text{Si}\ (5\text{nm})]_3$ topped with a protective cap.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lattice Mismatch}: f = \frac{a_{\text{SiGe}} - a_{\text{Si}}}{a_{\text{Si}}} \approx 0.042 \times x_{\text{Ge}} \quad\text{(}\approx 1.2\%\text{ for } x=0.30\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Continuous Width Tuning ($W_{ns}$)</h3>
                <p>Remember how FinFETs trapped designers in a 'quantization cage' where they could only have 1 fin, 2 fins, or 3 fins? GAA nanosheets liberate chip designers completely!</p>
                <p>Because nanosheets are patterned horizontally using lithography, the sheet width ($W_{\text{ns}}$) can be continuously tuned: $W_{\text{ns}} = 15\ \text{nm}$ for ultra-dense SRAM memory cells, $W_{\text{ns}} = 30\ \text{nm}$ for standard logic, and $W_{\text{ns}} = 55\ \text{nm}$ for heavy-duty clock drivers!</p>
                <ul>
                    <li><strong>Design Freedom:</strong> Width can be adjusted continuously without changing the number of stacked sheets.</li><li><strong>Mixed-Width Standard Cells:</strong> High-performance wide sheets and low-leakage narrow sheets reside in the same cell library.</li><li><strong>Footprint Optimization:</strong> Up to $30\%$ smaller cell area for identical drive current compared to FinFET.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta W_{\text{eff}} = 2 \cdot N_{\text{sheets}} \cdot \Delta W_{\text{ns}} \quad\text{(Continuous current tuning)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Inner Spacer Engineering</h3>
                <p>After the source and drain cavities are etched, the ends of the sacrificial SiGe layers are exposed. If source/drain epitaxy were grown immediately, the gate would touch the source and drain, shorting the transistor!</p>
                <p>Engineers perform a shallow lateral indent etch of the SiGe layers ($\sim 5\ \text{nm}$ depth) and deposit a conformal low-k dielectric film ($SiN, SiBCN, SiOCN$). This creates <strong>Inner Spacers</strong> that isolate the future gate from the source and drain.</p>
                <ul>
                    <li><strong>Lateral Cavity Indent:</strong> Controlled chemical recess of SiGe under the silicon nanosheet ends.</li><li><strong>Low-k Inner Spacer:</strong> Isolates the wrap-around gate metal from the epitaxial source/drain pads.</li><li><strong>Parasitic Capacitance Shield:</strong> Reduces gate-to-source/drain overlap capacitance ($C_{gdo}$) by $&gt; 40\%$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{inner spacer}} = \kappa_{\text{spacer}} \varepsilon_0 \frac{W_{\text{ns}} \cdot T_{\text{gap}}}{L_{\text{spacer}}} \quad [\text{fF}]$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 2</div>
            <div class="lab-title">Nanosheet Width Modulation & Inner Spacer Modeler</div>
            <div class="lab-subtitle">Tune nanosheet width W_ns and inner spacer dielectric constant to analyze standard cell drive current, parasitic capacitance, and RC delay.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Width $W_{ns}$ (nm)</span><span class="ctrl-val" id="gaa2_wns_val">30 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa2_wns" min="15" max="55" step="5" value="30" oninput="document.getElementById('gaa2_wns_val').innerText = this.value + ' nm'; updateLab_gaa_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inner Spacer Dielectric $\kappa$</span><span class="ctrl-val" id="gaa2_k_val">4.5 k</span></div>
                    <input type="range" class="ctrl-slider" id="gaa2_k" min="3.0" max="7.5" step="0.5" value="4.5" oninput="document.getElementById('gaa2_k_val').innerText = this.value + ' k'; updateLab_gaa_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inner Spacer Length (nm)</span><span class="ctrl-val" id="gaa2_lspac_val">5 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa2_lspac" min="3" max="8" step="1" value="5" oninput="document.getElementById('gaa2_lspac_val').innerText = this.value + ' nm'; updateLab_gaa_2();">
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
                <div class="ro-label">Effective Width $W_{eff}$ (3 Sheets)</div>
                <div class="ro-val" id="gaa2_weff">210 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Inner Spacer Cap $C_{par}$</div>
                <div class="ro-val" id="gaa2_cpar">0.12 fF</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Relative Switching Speed</div>
                <div class="ro-val" id="gaa2_rc">1.35 × Base</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Level 2 Assessment: Superlattices & Inner Spacers</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l2_q1">
            <div class="quiz-q-text">What is the primary advantage of GAA nanosheets over FinFETs regarding channel width flexibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q1', 0)">A) Nanosheet width (W_ns) can be continuously adjusted by lithography, unlike the discrete fin counting in FinFETs</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q1', 1)">B) Nanosheets can only be made in circular shapes</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q1', 2)">C) FinFETs can only be made 1 meter wide</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q1', 3)">D) GAA nanosheets do not have an effective width</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l2_q2">
            <div class="quiz-q-text">What catastrophic failure occurs if the inner spacer process is omitted in GAA nanosheet fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q2', 0)">A) The replacement metal gate connects directly to the source/drain epitaxy, causing a fatal gate-to-source/drain electrical short circuit</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q2', 1)">B) The silicon wafer turns into glass</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q2', 2)">C) The nanosheets float out of the cleanroom</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q2', 3)">D) The chip catches fire during cooling</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l2_q3">
            <div class="quiz-q-text">Why must the germanium concentration in the sacrificial SiGe superlattice layers be carefully kept around 25-30%?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q3', 0)">A) To provide sufficient etch selectivity against pure silicon while staying below the critical thickness to prevent misfit dislocation defects</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q3', 1)">B) Because higher germanium concentrations attract radio signals</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q3', 2)">C) Because germanium is completely invisible to microscopes</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l2_q3', 3)">D) To turn the transistor green for optical inspection</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: GAA Superlattice Specialist</h4>
            <p>Conferred for demonstrating competence in pseudomorphic Si/SiGe superlattice epitaxy, continuous nanosheet width modulation, and inner spacer cavity integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SELECTIVE RELEASE ETCH & ALD GATE ENCLOSURE -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Selective Release Etch & ALD Gate Enclosure</div>
            <div class="level-subtitle">Discover how gas-phase dry chemistry dissolves SiGe with 150:1 selectivity and how Atomic Layer Deposition squeezes gates into 10nm vertical gaps.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Selective Sacrificial SiGe Release Chemistry</h3>
                <p>The defining moment in GAA fabrication is <strong>Sheet Release</strong>: removing the sacrificial SiGe layers without etching, thinning, or damaging the ultra-thin ($5\ \text{nm}$) crystalline silicon nanosheets.</p>
                <p>Wet chemical etching ($HF/H_2O_2$) causes surface tension capillary pull that collapses adjacent sheets. Modern fabs use <strong>Gas-Phase Chemical Dry Etching</strong> (such as vapor $\text{ClF}_3$ or remote plasma $\text{CF}_4/O_2$) that achieves $&gt; 150:1$ etch selectivity of SiGe over pure silicon with zero liquid capillary pull!</p>
                <ul>
                    <li><strong>Gas-Phase Dry Release:</strong> Radical vapor reacts preferentially with Ge atoms, forming volatile halogen byproducts.</li><li><strong>Zero Stiction / Zero Meniscus:</strong> Gas-phase processing eliminates capillary collapse between sheets.</li><li><strong>Monolayer Silicon Preservation:</strong> Less than $0.2\ \text{nm}$ of silicon loss occurs during complete SiGe release.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity}: S = \frac{\text{Rate}_{\text{SiGe}}}{\text{Rate}_{\text{Si}}} > 150:1 \quad\implies\quad \Delta T_{\text{Si}} \le 0.2\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Atomic Layer Deposition (ALD) in 10nm Nanocavities</h3>
                <p>Once the SiGe is released, the space between adjacent nanosheets is an ultra-confined tunnel only $8\text{–}12\ \text{nm}$ tall. Traditional physical vapor deposition (sputtering) would immediately clog the entrance, leaving voids inside.</p>
                <p>Atomic Layer Deposition (ALD) solves this by pulsing self-limiting chemical precursor vapors into the tunnel. Molecules coat every exposed surface one atomic layer at a time: interfacial chemical oxide ($\text{SiO}_x$), high-k hafnium dioxide ($\text{HfO}_2$), and work-function metal layers ($\text{TiN}, \text{TiC}, \text{TaN}$).</p>
                <ul>
                    <li><strong>100% Conformal Step Coverage:</strong> ALD coats all 4 sides of every sheet with identical thickness.</li><li><strong>Self-Limiting Surface Saturation:</strong> Precursor gas cannot stick to itself, ensuring perfect layer-by-layer growth.</li><li><strong>Inter-Sheet Nanocavity Fill:</strong> Void-free dielectric and metal encapsulation in sub-10nm vertical gaps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ALD Cycle}: \text{Precursor A Pulse} \to \text{Purge} \to \text{Precursor B Pulse} \to \text{Purge} = 0.1\ \text{nm/cycle}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The 4-Sided Natural Scale Length Advantage</h3>
                <p>Electrostatic modeling proves why GAA is the ultimate 1D channel geometry. In a four-sided gate enclosure, the natural electrostatic scale length scales as:</p>
                <p>$\lambda_{\text{GAA}} \approx \sqrt{\frac{\varepsilon_{\text{si}}}{4 \varepsilon_{\text{ox}}} t_{\text{ox}} T_{\text{ns}}}$. With four gate surfaces terminating electric field lines, the scale length $\lambda_{\text{GAA}}$ is nearly $30\%$ shorter than a FinFET of identical dimensions, allowing physical gate length to scale to $12\ \text{nm}$ without punch-through!</p>
                <ul>
                    <li><strong>Scale Factor:</strong> 4 in the denominator (quadruple gate control) compresses the scale length $\lambda$.</li><li><strong>Subthreshold Steepening:</strong> Ideal subthreshold slope ($63\text{–}65\ \text{mV/dec}$) maintained down to $L_g = 12\ \text{nm}$.</li><li><strong>DIBL Immunity:</strong> Drain voltage field lines are completely shielded from reaching the source barrier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{GAA}} = \sqrt{\frac{\varepsilon_{\text{si}}}{4 \varepsilon_{\text{ox}}} t_{\text{ox}} T_{\text{ns}}} \quad\implies\quad \lambda_{\text{GAA}} < \lambda_{\text{FinFET}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 3</div>
            <div class="lab-title">GAA Release Etch & ALD Conformal Fill Lab</div>
            <div class="lab-subtitle">Simulate SiGe germanium fraction, vapor release etch time, and ALD precursor cycles to verify sheet suspension, void-free gate fill, and electrostatic scale length.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SiGe Germanium Fraction (%)</span><span class="ctrl-val" id="gaa3_ge_val">30 % Ge</span></div>
                    <input type="range" class="ctrl-slider" id="gaa3_ge" min="20" max="40" step="5" value="30" oninput="document.getElementById('gaa3_ge_val').innerText = this.value + ' % Ge'; updateLab_gaa_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vapor Etch Time (s)</span><span class="ctrl-val" id="gaa3_time_val">30 s</span></div>
                    <input type="range" class="ctrl-slider" id="gaa3_time" min="10" max="60" step="5" value="30" oninput="document.getElementById('gaa3_time_val').innerText = this.value + ' s'; updateLab_gaa_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inter-Sheet Gap $T_{sus}$ (nm)</span><span class="ctrl-val" id="gaa3_gap_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa3_gap" min="8" max="14" step="1" value="10" oninput="document.getElementById('gaa3_gap_val').innerText = this.value + ' nm'; updateLab_gaa_3();">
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
                <div class="ro-label">Etch Selectivity (SiGe:Si)</div>
                <div class="ro-val" id="gaa3_select">180 : 1</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Release Completion</div>
                <div class="ro-val" id="gaa3_release">100% Clean Release</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ALD Gate Fill Quality</div>
                <div class="ro-val" id="gaa3_fill">Void-Free Conformal Fill</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scale Length $\lambda_{GAA}$</div>
                <div class="ro-val" id="gaa3_lambda">2.4 nm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Level 3 Assessment: Release Chemistry & ALD Encapsulation</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l3_q1">
            <div class="quiz-q-text">Why do advanced GAA fabs utilize vapor-phase chemical dry etching instead of liquid wet etching for SiGe sacrificial release?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q1', 0)">A) Liquid chemical drying creates strong capillary pull forces that cause adjacent suspended nanosheets to bend and permanently collapse (stiction)</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q1', 1)">B) Liquid chemicals dissolve the silicon wafer in 1 millisecond</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q1', 2)">C) Vapor etching is done with pure perfume to scent the chips</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q1', 3)">D) Liquid chemicals cannot operate in cleanrooms</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l3_q2">
            <div class="quiz-q-text">How does the natural electrostatic scale length (lambda) of a GAA nanosheet compare mathematically to a FinFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q2', 0)">A) lambda_GAA has a factor of 4 in the denominator due to 4-sided gating, making it significantly shorter than a FinFET</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q2', 1)">B) lambda_GAA is infinite because the gate is insulated</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q2', 2)">C) lambda_GAA is 10 times longer than a planar MOSFET</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q2', 3)">D) lambda_GAA cannot be calculated mathematically</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l3_q3">
            <div class="quiz-q-text">What enables Atomic Layer Deposition (ALD) to achieve 100% conformal step coverage inside narrow 10nm inter-sheet tunnels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q3', 0)">A) Self-limiting surface chemical reactions where precursor molecules saturate the surface and cannot bond to themselves</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q3', 1)">B) Ultra-high gas pressure that forces liquid metal into the gaps</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q3', 2)">C) Spinning the wafer at 1,000,000 RPM</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l3_q3', 3)">D) Injecting electric sparks into the gas chamber</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: GAA Nanosheet Process Physicist</h4>
            <p>Conferred for mastering gas-phase sacrificial SiGe release thermodynamics, sub-10nm ALD nanocavity conformal encapsulation, and 4-sided electrostatic scale length derivation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: QUANTUM 2D NANOSHEET ELECTROSTATICS & SUBBAND TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Quantum 2D Nanosheet Electrostatics & Subband Transport</div>
            <div class="level-subtitle">Derive 2D quantum well energy levels in 5nm nanosheets, effective inversion layer thickness, and quasi-ballistic carrier injection velocity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Quantum Confinement in 5nm Silicon Nanosheets</h3>
                <p>Because silicon nanosheets are only $T_{\text{ns}} \approx 4\text{–}6\ \text{nm}$ thick, carrier motion along the vertical $z$-direction is quantized into discrete 2D subbands, transforming the channel into a 2D electron gas (2DEG).</p>
                <p>In (100) silicon nanosheets with [110] channel orientation, the 6-fold conduction band valleys split into two 2-fold valleys ($m_z^* = 0.98 m_0$) and four 4-fold valleys ($m_z^* = 0.19 m_0$). The heavy out-of-plane mass valleys shift lowest in energy, conferring high in-plane transport mobility!</p>
                <ul>
                    <li><strong>Subband Quantization:</strong> $E_n = \frac{\hbar^2 \pi^2 n^2}{2 m_z^* T_{\text{ns}}^2}$, where $n = 1, 2, \dots$</li><li><strong>Valley Splitting ($\Delta E_{2-4}$):</strong> Energy separation between 2-fold unprimed and 4-fold primed valleys exceeds $75\ \text{meV}$.</li><li><strong>Lighter In-Plane Mass:</strong> Populating the 2-fold valleys lowers in-plane effective mass ($m_\parallel^* = 0.19 m_0$), boosting carrier velocity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta E_{\text{valley}} = E_1' - E_1 = \frac{\hbar^2 \pi^2}{2 T_{\text{ns}}^2} \left(\frac{1}{m_{z,\text{light}}^*} - \frac{1}{m_{z,\text{heavy}}^*}\right) \ge 75\ \text{meV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Effective Inversion Layer Thickness & Quantum Capacitance</h3>
                <p>Classically, mobile inversion charge forms an infinitesimally thin sheet at the oxide interface. Quantum-mechanically, the electron wave function must vanish at the high-k dielectric potential barrier ($\psi(0) = 0$).</p>
                <p>The peak of inversion charge probability $|\psi(z)|^2$ is shifted several angstroms into the silicon ($z_{\text{avg}} \approx 1.0\text{–}1.2\ \text{nm}$). This quantum displacement creates an unavoidable series capacitance: the inversion layer capacitance $C_{\text{inv}}$.</p>
                <ul>
                    <li><strong>Quantum Displacement ($z_{\text{avg}}$):</strong> Finite centroid of inversion charge away from the dielectric interface.</li><li><strong>Quantum Capacitance ($C_Q$):</strong> Limited density of states (DOS) in 2D subbands restricts maximum gate capacitance.</li><li><strong>Total Effective Oxide Thickness:</strong> $\text{EOT}_{\text{eff}} = \text{EOT}_{\text{physical}} + \frac{\varepsilon_{\text{ox}}}{\varepsilon_{\text{si}}} z_{\text{avg}} + \text{EOT}_Q$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EOT}_{\text{eff}} = \text{EOT}_{\text{diel}} + \frac{3.9}{11.7} z_{\text{avg}} \approx \text{EOT} + 0.35\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Quasi-Ballistic Transport & Injection Velocity</h3>
                <p>At gate lengths $L_g \le 12\ \text{nm}$, the channel length is comparable to the mean free path for carrier scattering ($\ell_{\text{mfp}} \approx 8\text{–}10\ \text{nm}$). Electrons cross the channel with only zero or one collision—a regime called <strong>Quasi-Ballistic Transport</strong>.</p>
                <p>Drain current is no longer limited by classical drift-diffusion mobility $\mu$, but by the <strong>Carrier Injection Velocity ($v_{\text{inj}}$)</strong> at the virtual cathode atop the source barrier: $I_{\text{ON}} = W_{\text{eff}} \cdot Q_{\text{inv}} \cdot v_{\text{inj}} \cdot B_{\text{ballistic}}$.</p>
                <ul>
                    <li><strong>Virtual Cathode:</strong> Potential barrier peak near the source where thermal velocity directs carriers forward.</li><li><strong>Ballistic Ratio ($B$):</strong> Transmission probability $B = \frac{\ell_{\text{mfp}}}{\ell_{\text{mfp}} + L_{\text{kT}}} \approx 0.70\text{–}0.85$.</li><li><strong>Injection Velocity:</strong> Approaches $v_{\text{inj}} \approx 1.2 \times 10^7\ \text{cm/s}$ in ultra-thin nanosheets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{ON, ballistic}} = W_{\text{eff}} \cdot Q_{\text{inv}} \cdot v_{\text{inj}} \left(\frac{1 - r}{1 + r}\right) \quad [\text{mA/}\mu\text{m}]$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 4</div>
            <div class="lab-title">Nanosheet Quantum Subband & Injection Velocity Lab</div>
            <div class="lab-subtitle">Vary nanosheet thickness T_ns and gate length L_g to compute quantum subband splitting, effective inversion thickness EOT_eff, and quasi-ballistic drive current.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Thickness $T_{ns}$ (nm)</span><span class="ctrl-val" id="gaa4_tns_val">5.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa4_tns" min="3.5" max="8.0" step="0.5" value="5.0" oninput="document.getElementById('gaa4_tns_val').innerText = this.value + ' nm'; updateLab_gaa_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Length $L_g$ (nm)</span><span class="ctrl-val" id="gaa4_lg_val">12 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa4_lg" min="10" max="20" step="1" value="12" oninput="document.getElementById('gaa4_lg_val').innerText = this.value + ' nm'; updateLab_gaa_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical EOT (nm)</span><span class="ctrl-val" id="gaa4_eot_val">0.8 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa4_eot" min="0.6" max="1.2" step="0.1" value="0.8" oninput="document.getElementById('gaa4_eot_val').innerText = this.value + ' nm'; updateLab_gaa_4();">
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
                <div class="ro-label">Valley Splitting $\Delta E$</div>
                <div class="ro-val" id="gaa4_split">82 meV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective EOT ($+\text{Quantum}$)</div>
                <div class="ro-val" id="gaa4_eoteff">1.14 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Ballistic Efficiency</div>
                <div class="ro-val" id="gaa4_ballistic">76%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Injection Velocity $v_{inj}$</div>
                <div class="ro-val" id="gaa4_vinj">1.18 × 10⁷ cm/s</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Level 4 Assessment: Quantum 2D Electrostatics & Ballistics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l4_q1">
            <div class="quiz-q-text">Why does quantum confinement in 5nm (100) silicon nanosheets boost in-plane electron transport velocity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q1', 0)">A) It raises the energy of high-mass in-plane valleys, forcing electrons into the 2-fold unprimed valleys with lighter transport effective mass</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q1', 1)">B) It forces electrons to travel at the speed of sound</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q1', 2)">C) It converts silicon into liquid mercury</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q1', 3)">D) Electrons lose their electrical charge</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l4_q2">
            <div class="quiz-q-text">What physical consequence creates an unavoidable penalty between physical dielectric thickness and total effective EOT_eff?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q2', 0)">A) The electron wave function vanishes at the oxide barrier, displacing peak inversion charge ~1nm into the silicon (quantum inversion layer capacitance)</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q2', 1)">B) Oxide molecules spontaneously evaporate when current flows</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q2', 2)">C) Electrons cannot fit through wires smaller than 10nm</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q2', 3)">D) Room temperature creates zero capacitance</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l4_q3">
            <div class="quiz-q-text">At sub-15nm gate lengths where transport is quasi-ballistic, what parameter replaces classical drift-diffusion mobility as the primary determinant of ON-current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q3', 0)">A) Carrier injection velocity (v_inj) at the virtual cathode atop the source barrier</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q3', 1)">B) The speed of light in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q3', 2)">C) The barometric humidity of the cleanroom</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l4_q3', 3)">D) The rotational speed of the wafer turntable</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: GAA Quantum Device Physicist</h4>
            <p>Conferred for rigorous mathematical derivation of 2D nanosheet quantum subband splitting, inversion centroid electrostatics, and quasi-ballistic transport kinetics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: WORK FUNCTION METAL PATTERNING IN MULTI-SHEET NANOCAVITIES -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Work Function Metal Patterning in Multi-Sheet Nanocavities</div>
            <div class="level-subtitle">Analyze ALD multi-work-function metal stacks in sub-10nm inter-sheet gaps, dipole threshold voltage tuning, and nanosheet mechanical stiction.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Nanocavity Metallization Dilemma</h3>
                <p>In FinFETs, the space between gates was open to the sky, allowing thick metal layers to be sputtered and polished by CMP. In GAA, the space between sheets ($T_{\text{sus}} \approx 8\text{–}10\ \text{nm}$) is a confined horizontal slot bounded by silicon sheets on both top and bottom!</p>
                <p>To set independent threshold voltages for nFETs and pFETs in the same circuit, foundries must deposit, lithographically pattern, and selectively etch ultra-thin metal stacks inside these microscopic tunnels without etching the nanosheets themselves!</p>
                <ul>
                    <li><strong>Pinch-Off Seam:</strong> Depositing more than $4\ \text{nm}$ of metal per sheet face causes premature seam pinch-off.</li><li><strong>High-Aspect Nanocavity Etch:</strong> Wet or dry chemical etchants must penetrate $50\ \text{nm}$ deep into a $10\ \text{nm}$ tunnel.</li><li><strong>ALD Work-Function Films:</strong> Sub-nanometer $\text{TiN}$ (p-type work function $\sim 4.9\ \text{eV}$) and $\text{TiAlC}$ (n-type work function $\sim 4.1\ \text{eV}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Nanocavity Space}: T_{\text{sus}} \ge 2 \left(t_{\text{EOT}} + t_{\text{TiN}} + t_{\text{TiAlC}}\right) + t_{\text{seam}} \approx 8\text{–}10\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Work Function Dipole Engineering: La2O3 and Al2O3</h3>
                <p>Because stripping and re-depositing multiple metal layers inside $10\ \text{nm}$ slots causes defect pinch-offs, modern GAA nodes use <strong>Interfacial Dipole Tuning</strong> to set multi-$V_{\text{TH}}$ levels (Standard $V_T$, Low $V_T$, Super-Low $V_T$).</p>
                <p>An ultra-thin ($0.3\text{–}0.6\ \text{nm}$) layer of lanthanum oxide ($\text{La}_2\text{O}_3$) or aluminum oxide ($\text{Al}_2\text{O}_3$) is deposited between the interfacial $\text{SiO}_x$ and $\text{HfO}_2$. During thermal soak anneal, dipole moments form at the oxide interface, shifting band alignment and tuning $V_{\text{TH}}$ by up to $\pm 350\ \text{mV}$ with zero metal thickness penalty!</p>
                <ul>
                    <li><strong>Lanthanum Dipole ($\text{La}_2\text{O}_3$):</strong> Shifts flatband voltage negative, perfect for nFET low-$V_{\text{TH}}$.</li><li><strong>Aluminum Dipole ($\text{Al}_2\text{O}_3$):</strong> Shifts flatband voltage positive, ideal for pFET low-$V_{\text{TH}}$.</li><li><strong>Zero Volume Cost:</strong> Enables 4 distinct $V_T$ targets across CPU cores using a single uniform gate metal stack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{FB}} = \frac{q N_{\text{dipole}} d_{\text{dipole}}}{\varepsilon_{\text{diel}}} \approx \pm 200\text{–}350\ \text{mV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Mechanical Deflection, Sheet Sagging & Stiction</h3>
                <p>When wide nanosheets ($W_{\text{ns}} &gt; 50\ \text{nm}$) are released, the horizontal sheets are clamped only at their source and drain ends over a gate length of $L_g \approx 15\text{–}25\ \text{nm}$.</p>
                <p>Intrinsic residual compressive stress and gravity cause the sheets to sag downward. If the midpoint deflection exceeds the inter-sheet suspension gap, adjacent sheets touch and permanently stick together (<strong>Sheet-to-Sheet Stiction</strong>), destroying the device.</p>
                <ul>
                    <li><strong>Beam Deflection Mechanics:</strong> Maximum midpoint sag scales as $\delta_{\text{max}} \propto \frac{
ho g L_g^4}{E T_{\text{ns}}^2}$.</li><li><strong>Critical Length Limit:</strong> Maximum unsupported span length before stiction: $L_{\text{crit}} \approx \left(\frac{72 E T_{\text{ns}}^3 T_{\text{sus}}^2}{\gamma_{\text{surface}}}\right)^{1/4}$.</li><li><strong>Stress Balancing:</strong> Controlled low tensile strain engineered into the nanosheet prevents compressive buckling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_{\text{midpoint}} = \frac{q_0 L_g^4}{384 E I} \le \frac{T_{\text{sus}}}{3} \quad\text{(Anti-stiction design constraint)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 5</div>
            <div class="lab-title">GAA Nanocavity Multi-Vt Work Function Simulator</div>
            <div class="lab-subtitle">Simulate inter-sheet suspension gap, ALD metal layer thicknesses, and lanthanum/aluminum dipole doses to calculate effective work function and verify void-free fill.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inter-Sheet Gap $T_{sus}$ (nm)</span><span class="ctrl-val" id="gaa5_gap_val">10 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa5_gap" min="8" max="14" step="1" value="10" oninput="document.getElementById('gaa5_gap_val').innerText = this.value + ' nm'; updateLab_gaa_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interfacial Dipole Dose</span><span class="ctrl-val" id="gaa5_dipole_val">2 (1=None, 2=La Low-Vt, 3=Al pVt, 4=Super-Low)</span></div>
                    <input type="range" class="ctrl-slider" id="gaa5_dipole" min="1" max="4" step="1" value="2" oninput="document.getElementById('gaa5_dipole_val').innerText = this.value + ' (1=None, 2=La Low-Vt, 3=Al pVt, 4=Super-Low)'; updateLab_gaa_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>TiN Barrier Thickness (nm)</span><span class="ctrl-val" id="gaa5_wmetal_val">1.5 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa5_wmetal" min="1.0" max="3.5" step="0.5" value="1.5" oninput="document.getElementById('gaa5_wmetal_val').innerText = this.value + ' nm'; updateLab_gaa_5();">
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
                <div class="ro-label">Effective Work Function</div>
                <div class="ro-val" id="gaa5_wf">4.35 eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Threshold Voltage $V_{TH}$</div>
                <div class="ro-val" id="gaa5_vt">+0.24 V (Low-Vt)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remaining Fill Margin</div>
                <div class="ro-val" id="gaa5_seam">3.8 nm (Safe)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cavity Fill Integrity</div>
                <div class="ro-val" id="gaa5_status">Void-Free ALD Fill</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Level 5 Assessment: Work Function Patterning & Nanocavities</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l5_q1">
            <div class="quiz-q-text">Why is multi-threshold voltage (multi-Vt) tuning achieved via interfacial oxide dipoles (La2O3/Al2O3) in advanced GAA nanosheet nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q1', 0)">A) Because attempting to deposit and wet-etch multiple different thick metal layers inside 10nm inter-sheet gaps causes seam pinch-off and void defects</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q1', 1)">B) Because lanthanum glows in the dark to assist laser alignment</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q1', 2)">C) Because dipole tuning eliminates the need for electricity</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q1', 3)">D) Dipoles convert silicon into high-temperature superconductors</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l5_q2">
            <div class="quiz-q-text">What physical failure mode occurs if wide nanosheets (W_ns &gt; 50nm) have residual compressive stress after sacrificial release?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q2', 0)">A) The sheets buckle and sag downward, touching adjacent sheets and causing permanent stiction failures</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q2', 1)">B) The sheets instantly evaporate into ozone gas</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q2', 2)">C) The sheets turn into copper wires</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q2', 3)">D) The threshold voltage becomes negative 1000 Volts</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l5_q3">
            <div class="quiz-q-text">What is the maximum total thickness of dielectric and metal layers that can be deposited per sheet surface in a 10nm inter-sheet suspension gap?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q3', 0)">A) Strictly less than 5 nm, because films grow simultaneously from both opposing sheet surfaces</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q3', 1)">B) Exactly 100 nm</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q3', 2)">C) Any arbitrary thickness because ALD compresses matter</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l5_q3', 3)">D) Zero nanometers</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of GAA Nanocavity Engineering</h4>
            <p>Conferred for mastering atomic layer nanocavity work-function metallization, interfacial dipole threshold voltage modulation, and nanosheet mechanical stiction prevention.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SELF-HEATING, BACKSIDE POWER DELIVERY & THERMAL LIMITS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral</div>
            <div class="level-title">Self-Heating, Backside Power Delivery & Thermal Limits</div>
            <div class="level-subtitle">Formulate acoustic phonon confinement, extreme localized channel self-heating, and the revolutionary integration of Backside Power Delivery Networks (BSPDN).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Extreme Channel Self-Heating in Oxide-Enclosed Sheets</h3>
                <p>While GAA nanosheets provide unmatched electrostatic control, they suffer from severe <strong>Channel Self-Heating (SHE)</strong>. In a FinFET, heat could conduct straight down through the tall silicon fin into the wafer substrate.</p>
                <p>In a GAA nanosheet, all four facets are completely surrounded by low-thermal-conductivity materials: high-k dielectrics ($k_{\text{HfO}_2} \approx 1\text{–}2\ \text{W/m}\cdot\text{K}$) and low-k inner spacers ($k \approx 0.5\ \text{W/m}\cdot\text{K}$). Heat is trapped inside the thin silicon sheets, driving channel temperatures up by over $60^\circ\text{C}$!</p>
                <ul>
                    <li><strong>Thermal Bottleneck:</strong> Silicon thermal conductivity ($k_{\text{Si}} \approx 148\ \text{W/m}\cdot\text{K}$) is strangled by low-k dielectric encapsulation.</li><li><strong>Phonon Boundary Scattering:</strong> High-frequency heat-carrying acoustic phonons scatter violently off 5nm sheet boundaries, slashing silicon thermal conductivity to $&lt; 25\ \text{W/m}\cdot\text{K}$.</li><li><strong>Electromigration & Reliability Risk:</strong> High local hotspots accelerate Hot Carrier Injection (HCI) and Bias Temperature Instability (BTI).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{channel}} = P_{\text{diss}} \cdot R_{\text{thermal}} = (I_D V_{DS}) \cdot \left(R_{\text{sheet}} + R_{\text{dielectric}} + R_{\text{substrate}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Backside Power Delivery Networks (BSPDN / PowerVia)</h3>
                <p>For 50 years, both signal wires and power delivery lines were routed together in the top interconnect stack (BEOL). At 2nm, power delivery wires consume over $35\%$ of all metal routing tracks, causing severe routing congestion and massive $IR$ voltage drop.</p>
                <p>The ultimate solution is <strong>Backside Power Delivery (BSPDN)</strong>: the wafer is flipped upside down, ground down to sub-micrometer thickness, and thick low-resistance copper power rails are fabricated on the <em>backside</em> of the silicon wafer! Nano Through-Silicon Vias (TSVs) connect directly to nanosheet source/drain terminals.</p>
                <ul>
                    <li><strong>Decoupled Routing:</strong> Topside metal routes exclusively high-speed data signals; backside metal routes power ($V_{DD}$) and ground ($V_{SS}$).</li><li><strong>IR Drop Collapse:</strong> Power supply resistance drops by $&gt; 4\times$, eliminating $&gt; 30\ \text{mV}$ of parasitic voltage droop.</li><li><strong>Area Scaling Boost:</strong> Standard logic cell area shrinks by $15\text{–}20\%$ purely from eliminating topside power tracks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{IR} = I_{\text{chip}} \cdot R_{\text{grid}} \xrightarrow{\text{BSPDN}} \Delta V_{IR} \le 15\ \text{mV} \quad\text{(vs } > 65\ \text{mV in traditional BEOL)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Buried Power Rails (BPR) & Nano-Through-Silicon Vias</h3>
                <p>To connect backside power to individual nanosheets, foundries embed <strong>Buried Power Rails (BPR)</strong> deep in the shallow trench isolation oxide before nanosheet fabrication, using refractory metals like ruthenium ($\text{Ru}$) or tungsten ($\text{W}$).</p>
                <p>Following wafer thinning, Nano-TSVs with diameters $&lt; 50\ \text{nm}$ and alignment overlay $&lt; 10\ \text{nm}$ are etched from the backside to contact the BPRs, achieving direct zero-impedance power delivery.</p>
                <ul>
                    <li><strong>Refractory Metal Rail:</strong> Ruthenium rails withstand $1000^\circ\text{C}$ frontend thermal cycles without degrading.</li><li><strong>Direct Contact Vias:</strong> Vertical power vias bypass the entire 15-layer topside interconnect stack.</li><li><strong>Thermal Relief:</strong> Backside metal acts as a massive heat sink directly adjacent to the nanosheets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{via}} = \rho_{\text{Ru}} \frac{H_{\text{via}}}{\pi (r_{\text{via}})^2} \le 5\ \Omega/\text{via} \quad\text{(Sub-50 nm diameter)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 6</div>
            <div class="lab-title">GAA Thermal Hotspot & Backside Power Modeler</div>
            <div class="lab-subtitle">Simulate switching power density, dielectric encapsulation thermal resistance, and BSPDN configuration to evaluate channel hotspot rise and supply IR droop.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Logic Power Density ($W/mm^2$)</span><span class="ctrl-val" id="gaa6_pdens_val">1.5 W/mm²</span></div>
                    <input type="range" class="ctrl-slider" id="gaa6_pdens" min="0.5" max="3.0" step="0.25" value="1.5" oninput="document.getElementById('gaa6_pdens_val').innerText = this.value + ' W/mm²'; updateLab_gaa_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Delivery Architecture</span><span class="ctrl-val" id="gaa6_bspdn_val">2 (1=Topside BEOL, 2=Backside BSPDN)</span></div>
                    <input type="range" class="ctrl-slider" id="gaa6_bspdn" min="1" max="2" step="1" value="2" oninput="document.getElementById('gaa6_bspdn_val').innerText = this.value + ' (1=Topside BEOL, 2=Backside BSPDN)'; updateLab_gaa_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Thickness (nm)</span><span class="ctrl-val" id="gaa6_ns_thick_val">5 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gaa6_ns_thick" min="4" max="8" step="1" value="5" oninput="document.getElementById('gaa6_ns_thick_val').innerText = this.value + ' nm'; updateLab_gaa_6();">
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
                <div class="ro-label">Channel Temp Rise $\Delta T$</div>
                <div class="ro-val" id="gaa6_dt">+42°C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Grid IR Droop</div>
                <div class="ro-val" id="gaa6_ir">14 mV (BSPDN)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clock Frequency Boost</div>
                <div class="ro-val" id="gaa6_fmax">+8.5% Fmax</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hotspot Reliability Margin</div>
                <div class="ro-val" id="gaa6_rel">Safe (10-Yr BTI Pass)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Level 6 Assessment: Thermal Physics & Backside Power</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l6_q1">
            <div class="quiz-q-text">Why do GAA nanosheets experience significantly higher localized channel self-heating than FinFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q1', 0)">A) All 4 sides of the nanosheet are completely encapsulated by low-thermal-conductivity dielectrics, blocking direct heat dissipation into the bulk silicon substrate</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q1', 1)">B) Nanosheets are manufactured with radioactive thorium isotopes</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q1', 2)">C) Current in nanosheets flows faster than the speed of light</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q1', 3)">D) Nanosheets are insulated with fiberglass blankets</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l6_q2">
            <div class="quiz-q-text">What is the primary motivation for introducing Backside Power Delivery Networks (BSPDN / PowerVia) at the 2nm node?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q2', 0)">A) Decoupling power distribution to the wafer backside eliminates topside routing congestion and slashes parasitic IR voltage drop by over 4x</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q2', 1)">B) It allows chips to be powered by ambient room lighting</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q2', 2)">C) To save costs by throwing away the top metal layers</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q2', 3)">D) It eliminates the need for software operating systems</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l6_q3">
            <div class="quiz-q-text">What material is typically used for Buried Power Rails (BPR) embedded in the substrate before nanosheet fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q3', 0)">A) Refractory metals like ruthenium (Ru) or tungsten (W) that can withstand high-temperature (~1000°C) frontend processing without melting or diffusing</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q3', 1)">B) Pure aluminum solder</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q3', 2)">C) Liquid mercury veins</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l6_q3', 3)">D) Superconducting carbon nanotube yarn</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Thermal Nanomechanics & Backside Power</h4>
            <p>Conferred for pioneering doctoral research in acoustic phonon confinement, channel self-heating mitigation, and Backside Power Delivery Network (BSPDN) integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-2NM MONOLITHIC GAA, FORKSHEET & TRANSITION TO CFET -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Post-Doctoral / Fellow</div>
            <div class="level-title">Sub-2nm Monolithic GAA, Forksheet & Transition to CFET</div>
            <div class="level-subtitle">Synthesize the complete sub-2nm architectural landscape: commercial MBCFETs, forksheet dielectric walls, and the revolutionary leap to Complementary FETs (CFET).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Commercial GAA Landscape: MBCFET, RibbonFET & N2</h3>
                <p>The global semiconductor industry crossed the GAA Rubicon between 2022 and 2025: Samsung launched its 3nm Multi-Bridge Channel FET (MBCFET), TSMC introduced its 2nm N2 nanosheet architecture, and Intel debuted its 20A/18A RibbonFET with PowerVia backside power.</p>
                <p>Across all foundries, GAA nanosheets delivered a $15\text{–}20\%$ speed boost at iso-power or a $30\text{–}40\%$ power reduction at iso-performance compared to the final 3nm FinFET nodes, cementing GAA as the premier transistor of the generative AI revolution.</p>
                <ul>
                    <li><strong>Samsung MBCFET:</strong> First commercial nanosheet implementation at 3nm GAA (SF3).</li><li><strong>TSMC N2:</strong> High-volume 2nm nanosheet node with first-generation backside power option.</li><li><strong>Intel RibbonFET:</strong> Ribbon nanosheets paired natively with PowerVia backside delivery at Intel 18A.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Generational GAA Scaling}: \frac{P_{\text{GAA}}}{P_{\text{FinFET}}} \le 0.70 \quad\text{at matched clock frequency}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>The Forksheet Architecture: Compressing N-to-P Space</h3>
                <p>In conventional GAA nanosheets, the nFET and pFET must be separated by a minimum lateral space ($\sim 20\text{–}30\ \text{nm}$) to allow work function metal patterning without cross-contamination. This lateral spacing wastes valuable standard cell area.</p>
                <p>The <strong>Forksheet Transistor</strong> introduces a narrow dielectric wall ($SiN$ or $SiO_2$, $\sim 5\ \text{nm}$ wide) between the n-channel and p-channel nanosheets. The gate metal is deposited in a fork-like shape hugging the channel from three sides against the wall, shrinking n-to-p spacing to $&lt; 10\ \text{nm}$!</p>
                <ul>
                    <li><strong>Dielectric Fork Wall:</strong> Physically isolates nFET and pFET gate cavities without lithographic keep-out margins.</li><li><strong>20% Area Reduction:</strong> Standard cell track height scales down from 6T to 4.5T.</li><li><strong>Lower Parasitic Capacitance:</strong> Dielectric wall replaces gate metal between n and p, reducing Miller coupling capacitance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{N-to-P Lateral Spacing}: S_{\text{np, standard}} \approx 25\ \text{nm} \xrightarrow{\text{Forksheet}} S_{\text{np, fork}} \le 8\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>The Ultimate Handover: Transition to Complementary FET (CFET)</h3>
                <p>When lateral scaling of side-by-side nFET and pFET hits the physical limits of lithography and contact placement, the semiconductor roadmap takes the ultimate architectural leap: <strong>Complementary FET (CFET)</strong>.</p>
                <p>In a CFET, the nFET nanosheets are fabricated directly on top of the pFET nanosheets in a single monolithic vertical tower! This 3D stacking cuts standard logic cell footprint by $50\%$, extending Moore's Law well past the 1nm / 10 Angstrom threshold.</p>
                <ul>
                    <li><strong>Full Vertical Stacking:</strong> nFET stacked over pFET (or vice-versa), collapsing horizontal footprint.</li><li><strong>Monolithic vs Sequential:</strong> Monolithic CFET builds both tiers from a single superlattice; sequential bonds two wafers.</li><li><strong>Standard Cell Revolution:</strong> Enables true 3-track (3T) and 4-track (4T) ultra-dense logic libraries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFET Footprint Advantage}: \text{Area}_{\text{CFET}} \approx 0.50 \times \text{Area}_{\text{GAA}} \quad\text{(50\% Silicon Real Estate Savings)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ GAA Lab 7</div>
            <div class="lab-title">Sub-2nm Architecture Decision Matrix: FinFET vs GAA vs Forksheet vs CFET</div>
            <div class="lab-subtitle">Benchmark standard cell area, routing congestion, parasitic capacitance, and performance-per-watt across all four evolutionary nanostructure generations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Device Architecture</span><span class="ctrl-val" id="gaa7_arch_val">2 (1=FinFET, 2=GAA Nanosheet, 3=Forksheet, 4=CFET)</span></div>
                    <input type="range" class="ctrl-slider" id="gaa7_arch" min="1" max="4" step="1" value="2" oninput="document.getElementById('gaa7_arch_val').innerText = this.value + ' (1=FinFET, 2=GAA Nanosheet, 3=Forksheet, 4=CFET)'; updateLab_gaa_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cell Height (Tracks)</span><span class="ctrl-val" id="gaa7_tracks_val">5.5 T</span></div>
                    <input type="range" class="ctrl-slider" id="gaa7_tracks" min="3.0" max="7.5" step="0.5" value="5.5" oninput="document.getElementById('gaa7_tracks_val').innerText = this.value + ' T'; updateLab_gaa_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Supply Voltage $V_{DD}$ (V)</span><span class="ctrl-val" id="gaa7_vdd_val">0.65 V</span></div>
                    <input type="range" class="ctrl-slider" id="gaa7_vdd" min="0.55" max="0.85" step="0.05" value="0.65" oninput="document.getElementById('gaa7_vdd_val').innerText = this.value + ' V'; updateLab_gaa_7();">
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
                <div class="ro-label">Inverter Cell Area</div>
                <div class="ro-val" id="gaa7_cell_area">0.016 µm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transistor Density</div>
                <div class="ro-val" id="gaa7_density">285 MTr/mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Perf / Watt Index</div>
                <div class="ro-val" id="gaa7_ppw">1.45 × FinFET</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Architectural Era</div>
                <div class="ro-val" id="gaa7_verdict">2nm / 1.8nm Production Workhorse</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Level 7 Assessment: Sub-2nm Synthesis & CFET Horizon</div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l7_q1">
            <div class="quiz-q-text">How does the Forksheet transistor architecture shrink standard cell area beyond conventional GAA nanosheets?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q1', 0)">A) By inserting a thin dielectric wall between nFET and pFET channels, compressing the n-to-p lateral spacing from ~25nm down to &lt; 8nm</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q1', 1)">B) By folding the silicon wafer in half like an origami swan</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q1', 2)">C) By using plastic forks to align the photomasks</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q1', 3)">D) By eliminating all pFET transistors from digital circuits</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l7_q2">
            <div class="quiz-q-text">What fundamental geometric innovation defines the Complementary FET (CFET) architecture for sub-1nm nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q2', 0)">A) Vertically stacking the nFET transistor directly on top of the pFET transistor in a single 3D monolithic column, halving standard cell footprint</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q2', 1)">B) Making all transistors 500 microns tall</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q2', 2)">C) Using wooden insulating frames</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q2', 3)">D) Replacing silicon with liquid water</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gaa_l7_q3">
            <div class="quiz-q-text">Which three semiconductor manufacturers successfully developed commercial GAA nanosheet technology at the 3nm/2nm/18A nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q3', 0)">A) Samsung (MBCFET), TSMC (N2), and Intel (RibbonFET)</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q3', 1)">B) Apple, Google, and Microsoft</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q3', 2)">C) Ford, General Motors, and Toyota</button>                <button class="quiz-option" onclick="checkQuiz('gaa_l7_q3', 3)">D) Boeing, Airbus, and Lockheed Martin</button>
            </div>
            <div class="quiz-explanation" id="exp-gaa_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Gate-All-Around Nanosheet Fellow</h4>
            <p>Conferred for lifetime mastery across the complete Gate-All-Around nanosheet frontier: from epitaxial Si/SiGe superlattice growth and ALD nanocavity enclosure to Backside Power Delivery, Forksheets, and monolithic 3D CFET vertical integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgaa7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Gate-All-Around Nanosheet Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-GAA-L1-00000000-VERIFIED</div>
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
    "gaa_l1_q1": {
        "correct": 0,
        "exp": "Correct! While FinFET is a 3-sided tri-gate with an un-gated bottom, GAA encloses all four facets (top, bottom, left, right) of suspended silicon nanosheets, eliminating sub-fin leakage."
    },
    "gaa_l1_q2": {
        "correct": 0,
        "exp": "Correct! Alternating layers of crystalline Si and SiGe are grown. A highly selective chemical gas then dissolves away only the SiGe layers, leaving the crystalline silicon nanosheets suspended with gaps between them."
    },
    "gaa_l1_q3": {
        "correct": 0,
        "exp": "Correct! Each nanosheet conducts along all four facets: top (W), bottom (W), left (T), and right (T), giving 2*(W + T) per sheet. Multiplying by N sheets gives W_eff = N * 2 * (W + T)."
    },
    "gaa_l2_q1": {
        "correct": 0,
        "exp": "Correct! FinFET effective width is quantized into discrete fin counts (1 fin, 2 fins). GAA nanosheet width can be designed continuously (e.g. 15nm to 50nm) to match circuit drive and power targets."
    },
    "gaa_l2_q2": {
        "correct": 0,
        "exp": "Correct! Without inner spacers filling the lateral cavities between nanosheet ends, the subsequently deposited gate metal would physically touch and short-circuit directly to the source and drain epitaxy."
    },
    "gaa_l2_q3": {
        "correct": 0,
        "exp": "Correct! Higher Ge content increases etch selectivity, but excess lattice mismatch (>1.5%) exceeds the Matthews-Blakeslee critical thickness, generating crystalline misfit dislocations that degrade device yield."
    },
    "gaa_l3_q1": {
        "correct": 0,
        "exp": "Correct! Liquid menisci between closely spaced nanosheets (8-10nm gap) exert massive capillary Laplace forces that pull sheets together. Vapor-phase dry etching has no liquid-vapor interface, completely eliminating capillary stiction."
    },
    "gaa_l3_q2": {
        "correct": 0,
        "exp": "Correct! With four gate facets terminating electric fields instead of two or three, the denominator under the square root is 4*eps_ox. This compresses the electrostatic scale length lambda, allowing shorter gate lengths without punch-through."
    },
    "gaa_l3_q3": {
        "correct": 0,
        "exp": "Correct! ALD relies on sequential, self-terminating gas-solid reactions. Because precursor molecules only react with exposed surface functional groups and not with each other, films grow with atomic precision and 100% conformity regardless of aspect ratio."
    },
    "gaa_l4_q1": {
        "correct": 0,
        "exp": "Correct! Valleys with heavy confinement mass (m_z = 0.98 m0) shift lowest in energy. These valleys possess light in-plane transport mass (m_x = 0.19 m0), increasing electron injection velocity and drive current."
    },
    "gaa_l4_q2": {
        "correct": 0,
        "exp": "Correct! Because of quantum mechanical barrier repulsion, the electron wave function peaks ~1.0-1.2nm away from the interface (z_avg). This quantum displacement adds an effective ~0.35nm to the equivalent oxide thickness."
    },
    "gaa_l4_q3": {
        "correct": 0,
        "exp": "Correct! In quasi-ballistic nanotransistors (L_g ~ mean free path), carriers scatter very few times. Drain current is governed by the carrier injection velocity (v_inj) across the source virtual cathode."
    },
    "gaa_l5_q1": {
        "correct": 0,
        "exp": "Correct! Physical space inside 10nm nanosheet tunnels is too restricted to allow multi-layer metal deposition and etching. Monolayer dipoles shift flatband voltage by up to \u00b1350mV with virtually zero physical volume penalty."
    },
    "gaa_l5_q2": {
        "correct": 0,
        "exp": "Correct! Compressive residual stress triggers Euler beam buckling. If the midpoint sag exceeds the 8-10nm suspension gap, adjacent nanosheets touch and are permanently welded together by surface van der Waals forces (stiction)."
    },
    "gaa_l5_q3": {
        "correct": 0,
        "exp": "Correct! Since layers deposit concurrently from the top of the lower sheet and the bottom of the upper sheet, the total thickness per side must be strictly less than half the gap (< 5 nm) to prevent premature cavity pinch-off."
    },
    "gaa_l6_q1": {
        "correct": 0,
        "exp": "Correct! FinFET fins maintain direct crystalline thermal contact with the substrate at their base. GAA nanosheets are completely encased on all 4 facets by high-k and low-k dielectrics with terrible thermal conductivity, trapping heat in the channel."
    },
    "gaa_l6_q2": {
        "correct": 0,
        "exp": "Correct! Relocating thick power/ground wires to the wafer backside eliminates track competition with signal wires, reduces standard cell area by 15-20%, and drastically reduces IR drop, increasing circuit performance."
    },
    "gaa_l6_q3": {
        "correct": 0,
        "exp": "Correct! Because BPRs are formed early in the fabrication flow before nanosheet superlattice epitaxy and dopant activation, they must use refractory metals like Ru or W that maintain high electrical conductivity and do not degrade under 1000\u00b0C frontend thermal budgets."
    },
    "gaa_l7_q1": {
        "correct": 0,
        "exp": "Correct! Standard GAA nanosheets require wide lateral keep-out margins for work function patterning. Forksheet places a narrow dielectric wall between n and p nanosheets, slashing n-to-p spacing to sub-10nm."
    },
    "gaa_l7_q2": {
        "correct": 0,
        "exp": "Correct! CFET moves from side-by-side nFET and pFET placement to full vertical 3D stacking (nFET directly over pFET). This cuts cell footprint in half (~50% area reduction) and enables 3-track standard cells."
    },
    "gaa_l7_q3": {
        "correct": 0,
        "exp": "Correct! Samsung was first with 3nm MBCFET, TSMC transitioned to nanosheets with its 2nm N2 node, and Intel introduced RibbonFET paired with PowerVia at Intel 20A/18A."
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
        "title": "GAA Nanosheet Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the architectural shift to 4-sided Gate-All-Around electrostatics, Si/SiGe superlattice release mechanics, and effective channel width scaling."
    },
    "2": {
        "title": "GAA Superlattice Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrating competence in pseudomorphic Si/SiGe superlattice epitaxy, continuous nanosheet width modulation, and inner spacer cavity integration."
    },
    "3": {
        "title": "GAA Nanosheet Process Physicist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering gas-phase sacrificial SiGe release thermodynamics, sub-10nm ALD nanocavity conformal encapsulation, and 4-sided electrostatic scale length derivation."
    },
    "4": {
        "title": "GAA Quantum Device Physicist",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous mathematical derivation of 2D nanosheet quantum subband splitting, inversion centroid electrostatics, and quasi-ballistic transport kinetics."
    },
    "5": {
        "title": "Master of GAA Nanocavity Engineering",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastering atomic layer nanocavity work-function metallization, interfacial dipole threshold voltage modulation, and nanosheet mechanical stiction prevention."
    },
    "6": {
        "title": "Doctor of Thermal Nanomechanics & Backside Power",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in acoustic phonon confinement, channel self-heating mitigation, and Backside Power Delivery Network (BSPDN) integration."
    },
    "7": {
        "title": "Distinguished Gate-All-Around Nanosheet Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across the complete Gate-All-Around nanosheet frontier: from epitaxial Si/SiGe superlattice growth and ALD nanocavity enclosure to Backside Power Delivery, Forksheets, and monolithic 3D CFET vertical integration."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsgaa' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-GAA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_gaa_1() {

                    var ns = parseInt(document.getElementById('gaa1_ns').value);
                    var w = parseFloat(document.getElementById('gaa1_w').value);
                    var t = parseFloat(document.getElementById('gaa1_t').value);
                    var weff_single = 2 * (w + t);
                    var weff_total = ns * weff_single;
                    var j_drive = 1.4; // uA / nm
                    var ion = Math.round(weff_total * j_drive);
                    // FinFET reference: 1 fin H=50, W=6 -> weff=106
                    var fin_weff = 106;
                    var boost = Math.round(((weff_total - fin_weff) / fin_weff) * 100);
                    var boost_str = boost >= 0 ? "+" + boost + "% vs 1-Fin" : boost + "% vs 1-Fin";
                    document.getElementById('gaa1_weff').innerText = weff_total + " nm";
                    document.getElementById('gaa1_curr').innerText = ion + " µA";
                    document.getElementById('gaa1_gain').innerText = boost_str;
                    
}
function updateLab_gaa_2() {

                    var w = parseFloat(document.getElementById('gaa2_wns').value);
                    var k = parseFloat(document.getElementById('gaa2_k').value);
                    var l = parseFloat(document.getElementById('gaa2_lspac').value);
                    var ns = 3;
                    var t = 5; // nm
                    var weff = ns * 2 * (w + t);
                    // Cpar approx
                    var eps0 = 8.854e-3; // aF/nm
                    var cpar_single = (k * eps0 * w * 10.0) / l; // aF
                    var cpar_tot = (ns * cpar_single * 2) / 1000.0; // fF
                    // Relative speed ~ Weff / (Cpar + Cg)
                    var cg = weff * 0.001; // fF
                    var speed = (weff / (cpar_tot * 1000 + cg * 1000) * 1.5).toFixed(2);
                    document.getElementById('gaa2_weff').innerText = weff + " nm";
                    document.getElementById('gaa2_cpar').innerText = cpar_tot.toFixed(2) + " fF";
                    document.getElementById('gaa2_rc').innerText = speed + " × Base Logic";
                    
}
function updateLab_gaa_3() {

                    var ge = parseFloat(document.getElementById('gaa3_ge').value);
                    var t_etch = parseFloat(document.getElementById('gaa3_time').value);
                    var gap = parseFloat(document.getElementById('gaa3_gap').value);
                    // Selectivity scales with Ge %
                    var sel = Math.round(5.0 * Math.exp(ge * 0.12));
                    // Release completion
                    var etch_needed = 25.0; // s
                    var rel_pct = Math.min(100, Math.round((t_etch / etch_needed) * 100));
                    var rel_str = rel_pct >= 100 ? "100% Clean Suspended Release" : rel_pct + "% (Incomplete SiGe Residue!)";
                    // ALD fill: gap must be >= 9 nm for full HKMG stack (2x eot + 2x workfunction + W)
                    var fill_str = gap >= 10 ? "Void-Free Conformal HKMG Fill" : (gap >= 8 ? "Marginal (Pinch-off seam risk)" : "FATAL VOID (Gate Metal Blocked)");
                    // Lambda: sqrt( (11.7 / (4 * 3.9)) * 0.9 * 5 ) = sqrt( 0.75 * 4.5 ) = 1.83 nm
                    var lambda = (Math.sqrt(0.75 * 0.9 * 5.0)).toFixed(1);
                    document.getElementById('gaa3_select').innerText = sel + " : 1";
                    document.getElementById('gaa3_release').innerText = rel_str;
                    document.getElementById('gaa3_fill').innerText = fill_str;
                    document.getElementById('gaa3_lambda').innerText = lambda + " nm";
                    
}
function updateLab_gaa_4() {

                    var tns = parseFloat(document.getElementById('gaa4_tns').value);
                    var lg = parseFloat(document.getElementById('gaa4_lg').value);
                    var eot = parseFloat(document.getElementById('gaa4_eot').value);
                    // Delta E ~ 2050 / (tns^2) meV
                    var dE = Math.round(2050.0 / (tns * tns));
                    // Quantum displacement zavg ~ 1.1 nm -> +0.36 nm EOT
                    var eot_eff = (eot + 0.34 * (5.0 / tns)).toFixed(2);
                    // Ballistic ratio: lmfp ~ 9nm, l_kt ~ 3nm -> B = 9 / (9 + 3 * (lg/12))
                    var l_mfp = 9.0;
                    var l_kt = 2.8 * (lg / 12.0);
                    var b_rat = Math.round((l_mfp / (l_mfp + l_kt)) * 100);
                    var vinj = (1.25 * (5.0 / tns) * 0.95).toFixed(2);
                    document.getElementById('gaa4_split').innerText = dE + " meV";
                    document.getElementById('gaa4_eoteff').innerText = eot_eff + " nm";
                    document.getElementById('gaa4_ballistic').innerText = b_rat + "%";
                    document.getElementById('gaa4_vinj').innerText = vinj + " × 10⁷ cm/s";
                    
}
function updateLab_gaa_5() {

                    var gap = parseFloat(document.getElementById('gaa5_gap').value);
                    var dip = parseInt(document.getElementById('gaa5_dipole').value);
                    var tin = parseFloat(document.getElementById('gaa5_wmetal').value);
                    var eot_stack = 1.2; // nm high-k
                    var metal_used = 2 * (eot_stack + tin); // both sides
                    var remain = gap - metal_used;
                    var wf = 4.65;
                    var vt = 0.38;
                    if (dip === 1) { // none
                        wf = 4.65; vt = 0.38;
                    } else if (dip === 2) { // La
                        wf = 4.35; vt = 0.22;
                    } else if (dip === 3) { // Al
                        wf = 4.95; vt = 0.20;
                    } else { // super low
                        wf = 4.18; vt = 0.12;
                    }
                    var status = remain >= 2.0 ? "Void-Free ALD Fill" : (remain >= 0.5 ? "Marginal Pinch-Off Risk" : "BLOCKED SEAM (Void Defect!)");
                    document.getElementById('gaa5_wf').innerText = wf.toFixed(2) + " eV";
                    document.getElementById('gaa5_vt').innerText = (vt >= 0 ? "+" : "") + vt.toFixed(2) + " V";
                    document.getElementById('gaa5_seam').innerText = remain.toFixed(1) + " nm";
                    document.getElementById('gaa5_status').innerText = status;
                    
}
function updateLab_gaa_6() {

                    var p = parseFloat(document.getElementById('gaa6_pdens').value);
                    var bspdn = parseInt(document.getElementById('gaa6_bspdn').value);
                    var t = parseFloat(document.getElementById('gaa6_ns_thick').value);
                    // Self heating: thinner sheet = worse SHE
                    var r_th = 22.0 * (5.0 / t) * p;
                    var dt = Math.round(r_th * (bspdn === 2 ? 0.75 : 1.0));
                    // IR drop: topside ~ 65mV, BSPDN ~ 14mV
                    var ir = bspdn === 2 ? Math.round(10 * p) : Math.round(42 * p);
                    var fmax = bspdn === 2 ? "+8.5% Fmax" : "Baseline Fmax";
                    var rel = dt < 50 ? "Safe (10-Yr BTI / HCI Pass)" : "CRITICAL HOTSPOT (Accelerated BTI Failure!)";
                    document.getElementById('gaa6_dt').innerText = "+" + dt + "°C";
                    document.getElementById('gaa6_ir').innerText = ir + " mV (" + (bspdn === 2 ? "BSPDN" : "Topside") + ")";
                    document.getElementById('gaa6_fmax').innerText = fmax;
                    document.getElementById('gaa6_rel').innerText = rel;
                    
}
function updateLab_gaa_7() {

                    var a = parseInt(document.getElementById('gaa7_arch').value);
                    var t = parseFloat(document.getElementById('gaa7_tracks').value);
                    var vdd = parseFloat(document.getElementById('gaa7_vdd').value);
                    var base_area = 0.024;
                    var area = 0;
                    var dens = 0;
                    var ppw = 0;
                    var desc = "";
                    if (a === 1) { // FinFET
                        area = base_area * (t / 6.0);
                        dens = Math.round(150 * (6.0 / t));
                        ppw = 1.0;
                        desc = "Terminal FinFET Era (3nm Limit)";
                    } else if (a === 2) { // GAA Nanosheet
                        area = base_area * 0.75 * (t / 5.5);
                        dens = Math.round(280 * (5.5 / t));
                        ppw = (1.45 * (0.7 / vdd)).toFixed(2);
                        desc = "2nm / 1.8nm GAA Nanosheet (Current State of the Art)";
                    } else if (a === 3) { // Forksheet
                        area = base_area * 0.60 * (t / 4.5);
                        dens = Math.round(390 * (4.5 / t));
                        ppw = (1.75 * (0.65 / vdd)).toFixed(2);
                        desc = "1.4nm Forksheet (Tight N-to-P Dielectric Wall)";
                    } else { // CFET
                        area = base_area * 0.40 * (t / 3.5);
                        dens = Math.round(620 * (3.5 / t));
                        ppw = (2.30 * (0.60 / vdd)).toFixed(2);
                        desc = "Sub-1nm CFET (3D Vertically Stacked Complementary Pair)";
                    }
                    document.getElementById('gaa7_cell_area').innerText = area.toFixed(4) + " µm²";
                    document.getElementById('gaa7_density').innerText = dens + " MTr/mm²";
                    document.getElementById('gaa7_ppw').innerText = ppw + " × FinFET";
                    document.getElementById('gaa7_verdict').innerText = desc;
                    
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
    updateLab_gaa_1();
    updateLab_gaa_2();
    updateLab_gaa_3();
    updateLab_gaa_4();
    updateLab_gaa_5();
    updateLab_gaa_6();
    updateLab_gaa_7();
    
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
