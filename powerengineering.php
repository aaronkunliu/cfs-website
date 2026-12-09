<?php
// CFS Power Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Power Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Power Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Architecting energy-efficient silicon across milliwatt edge sensors to megawatt AI accelerators: dynamic switching capacitance, subthreshold and gate tunneling leakage physics, clock gating efficiency, multi-threshold CMOS (MTCMOS), power shut-off (PSO), dynamic voltage and frequency scaling (DVFS), and on-chip power distribution network (PDN) integrity.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/powerengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Power Engineering | CFS Masterclasses">
    <meta property="og:description" content="Architecting energy-efficient silicon across milliwatt edge sensors to megawatt AI accelerators: dynamic switching capacitance, subthreshold and gate tunneling leakage physics, clock gating efficiency, multi-threshold CMOS (MTCMOS), power shut-off (PSO), dynamic voltage and frequency scaling (DVFS), and on-chip power distribution network (PDN) integrity.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/powerengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php" style="color: #76b900; font-weight: 700;">Power <span class="univ-badge">Active</span></a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Dynamic CV²f, Subthreshold Leakage & Multi-Voltage Power Domains
    </div>
    <h1>Power Engineering</h1>
    <p>Architecting energy-efficient silicon across milliwatt edge sensors to megawatt AI accelerators: dynamic switching capacitance, subthreshold and gate tunneling leakage physics, clock gating efficiency, multi-threshold CMOS (MTCMOS), power shut-off (PSO), dynamic voltage and frequency scaling (DVFS), and on-chip power distribution network (PDN) integrity.</p>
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

<!-- LEVEL 1: WHY CHIPS GET HOT: ENERGY & POWER BASICS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Why Chips Get Hot: Energy & Power Basics</div>
            <div class="level-subtitle">Discover why your phone gets warm when playing games, how electric switches waste power, and how sleep mode saves your battery.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Heat of Billions of Switches</h3>
                <p>Every time you tap a screen or play a 3D game, billions of transistors inside your phone turn ON and OFF billions of times per second. Every single time a transistor switches, it takes a tiny sip of electricity from the battery and converts a fraction of it into heat.</p>
                <p>If all 50 billion transistors in an AI chip switched at the exact same moment, the chip would become hotter than a rocket engine! Power engineers design clever circuits to keep chips cool, fast, and safe to hold.</p>
                <ul>
                    <li><strong>Switching Energy:</strong> Charging and discharging tiny capacitive buckets dissipates heat energy.</li><li><strong>Thermal Throttling:</strong> When a chip gets too hot, it automatically slows down to prevent melting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Energy per Switch}: E_{\text{switch}} = \frac{1}{2} C \cdot V_{\text{DD}}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Leaky Faucet: Idle Standby Power</h3>
                <p>Even when you put your phone to sleep and place it on your nightstand, the battery slowly drains. Why? Because nanometer transistors are not perfect water valves—they are like faucets that drip a few drops of water every second!</p>
                <p>We call this <strong>Leakage Power</strong>. At nanometer scales, electrons sneak through the transistor even when the gate switch is turned completely OFF.</p>
                <ul>
                    <li><strong>Active Power:</strong> Power consumed when doing active calculations (playing games, watching videos).</li><li><strong>Standby Leakage:</strong> Unwanted power wasted 24/7 when the device is sitting completely idle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{total}} = P_{\text{dynamic}} + P_{\text{static, leakage}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Clock Gating: Turning Off Empty Rooms</h3>
                <p>Just like your parents turn off the lights when leaving a room, smart chips turn off the clock signals to parts of the processor that aren't being used right now.</p>
                <p>This technique is called <strong>Clock Gating</strong>. If the camera processor isn't needed while you are listening to music, the clock signal stops ticking there, instantly cutting dynamic power to zero!</p>
                <ul>
                    <li><strong>Activity Factor ($\alpha$):</strong> The percentage of clock cycles that a circuit actually changes state.</li><li><strong>Instant Savings:</strong> Clock gating can reduce total chip dynamic power by over 50%.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{dynamic}} = \alpha \cdot C_{\text{tot}} \cdot V_{\text{DD}}^2 \cdot f$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 1</div>
            <div class="lab-title">Dynamic vs Static Power Dissipation Sandbox</div>
            <div class="lab-subtitle">Adjust supply voltage, clock frequency, and clock gating efficiency to observe total active power and standby battery drain.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Supply Voltage $V_{DD}$ (V)</span><span class="ctrl-val" id="pwr1_vdd_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="pwr1_vdd" min="0.5" max="1.2" step="0.05" value="0.8" oninput="document.getElementById('pwr1_vdd_val').innerText = this.value + ' V'; updateLab_powerengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Frequency (GHz)</span><span class="ctrl-val" id="pwr1_freq_val">2.0 GHz</span></div>
                    <input type="range" class="ctrl-slider" id="pwr1_freq" min="0.5" max="4.0" step="0.5" value="2.0" oninput="document.getElementById('pwr1_freq_val').innerText = this.value + ' GHz'; updateLab_powerengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Gating Efficiency (%)</span><span class="ctrl-val" id="pwr1_gate_val">40%</span></div>
                    <input type="range" class="ctrl-slider" id="pwr1_gate" min="0" max="80" step="10" value="40" oninput="document.getElementById('pwr1_gate_val').innerText = this.value + '%'; updateLab_powerengineering_1();">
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
                <div class="ro-label">Dynamic Power ($P_{dyn}$)</div>
                <div class="ro-val" id="pwr1_pdyn">15.4 W</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Static Leakage ($P_{leak}$)</div>
                <div class="ro-val" id="pwr1_pstat">3.8 W</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Chip Power</div>
                <div class="ro-val" id="pwr1_ptot">19.2 W</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Power Fundamentals Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l1_q1">
            <div class="quiz-q-text">How does dynamic switching power scale when supply voltage V_DD is reduced by half?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q1', 0)">A) It drops to one quarter (25%) of its original value because power depends on V_DD squared</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q1', 1)">B) It stays exactly the same</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q1', 2)">C) It increases by 200%</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q1', 3)">D) It drops by exactly 50%</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l1_q2">
            <div class="quiz-q-text">What is the primary benefit of clock gating in modern processors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q2', 0)">A) It stops the clock tree from toggling idle circuits, eliminating their dynamic switching power</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q2', 1)">B) It freezes the transistors with cryogenic nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q2', 2)">C) It changes the color of the chip package</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q2', 3)">D) It converts digital signals into radio waves</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l1_q3">
            <div class="quiz-q-text">Which component of power consumption continues draining the battery even when the device is asleep?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q3', 0)">A) Static leakage power</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q3', 1)">B) Dynamic clock power</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q3', 2)">C) Short-circuit switching power</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l1_q3', 3)">D) Capacitive wire power</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Power Engineering Apprentice</h4>
            <p>Conferred for mastering the foundational physics of dynamic CV²f power dissipation, subthreshold leakage, and clock gating conservation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CMOS INVERTER ENERGY & SHORT-CIRCUIT CURRENTS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">CMOS Inverter Energy & Short-Circuit Currents</div>
            <div class="level-subtitle">Explore the mechanics of charging and discharging load capacitors, the 50% heat dissipation theorem, and transient crowbar currents.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The 50% Capacitor Energy Paradox</h3>
                <p>When a P-channel transistor charges a load capacitor $C$ from $0\text{ V}$ to $V_{\text{DD}}$, the power supply delivers an amount of energy equal to $Q \cdot V_{\text{DD}} = C \cdot V_{\text{DD}}^2$.</p>
                <p>However, basic electrostatic theory dictates that the energy stored in the capacitor is only $\frac{1}{2} C V_{\text{DD}}^2$. Where did the other half go? It was dissipated entirely as heat in the P-channel transistor's channel resistance, regardless of how fast or slow the charging occurred!</p>
                <ul>
                    <li><strong>Charging Stroke:</strong> $\frac{1}{2} C V_{\text{DD}}^2$ stored on capacitor, $\frac{1}{2} C V_{\text{DD}}^2$ dissipated in PMOS.</li><li><strong>Discharging Stroke:</strong> When the NMOS turns ON, the stored $\frac{1}{2} C V_{\text{DD}}^2$ is dumped as heat into ground.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{cycle}} = C \cdot V_{\text{DD}}^2 = E_{\text{diss, charge}} + E_{\text{diss, discharge}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Short-Circuit (Crowbar) Currents</h3>
                <p>During an input signal transition from 0 to 1, there is a brief moment when the input voltage is around $V_{\text{DD}}/2$. At this moment, BOTH the PMOS and NMOS transistors are turned ON simultaneously!</p>
                <p>This creates a temporary direct path from power supply directly to ground, causing a spike of <strong>Short-Circuit Current</strong> ($I_{\text{sc}}$). Fast input rise and fall times minimize this crowbar current to less than 10% of total dynamic power.</p>
                <ul>
                    <li><strong>Crowbar Duration:</strong> Governed by the input slew rate ($t_r, t_f$).</li><li><strong>Slew Matching Rule:</strong> Output rise time should be engineered to roughly match input rise time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{short-circuit}} = \beta \cdot (V_{\text{DD}} - 2V_{\text{TH}})^3 \cdot t_{\text{rf}} \cdot f$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Multi-Threshold CMOS (MTCMOS)</h3>
                <p>Transistor speed depends on threshold voltage: lower $V_{\text{TH}}$ makes the transistor switch much faster, but causes exponential subthreshold leakage! High $V_{\text{TH}}$ has almost zero leakage, but switches slowly.</p>
                <p>Foundries solve this by providing standard cell libraries with multiple threshold flavors: Low-$V_{\text{TH}}$ (LVT) for critical timing paths, and High-$V_{\text{TH}}$ (HVT) for 80% of non-critical logic.</p>
                <ul>
                    <li><strong>LVT (Low Threshold):</strong> High speed, high leakage (used on critical timing paths).</li><li><strong>HVT (High Threshold):</strong> Lower speed, ultra-low leakage (used on paths with positive slack).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leak}} \propto 10^{-(V_{\text{TH}} / S)} \quad\text{where}\quad S \approx 70\text{--}90\text{ mV/decade}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 2</div>
            <div class="lab-title">Multi-Threshold CMOS (MTCMOS) Leakage-Delay Sandbox</div>
            <div class="lab-subtitle">Mix HVT, SVT, and LVT cells to observe critical path delay acceleration versus standby leakage power explosion.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>LVT Cell Ratio (%)</span><span class="ctrl-val" id="pwr2_lvt_ratio_val">20%</span></div>
                    <input type="range" class="ctrl-slider" id="pwr2_lvt_ratio" min="0" max="100" step="10" value="20" oninput="document.getElementById('pwr2_lvt_ratio_val').innerText = this.value + '%'; updateLab_powerengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Temperature (°C)</span><span class="ctrl-val" id="pwr2_temp_val">85 °C</span></div>
                    <input type="range" class="ctrl-slider" id="pwr2_temp" min="25" max="125" step="25" value="85" oninput="document.getElementById('pwr2_temp_val').innerText = this.value + ' °C'; updateLab_powerengineering_2();">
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
                <div class="ro-label">Critical Path Delay</div>
                <div class="ro-val" id="pwr2_delay">285 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Standby Leakage Current</div>
                <div class="ro-val" id="pwr2_leak">14.2 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Design Recommendation</div>
                <div class="ro-val" id="pwr2_rec">Optimal Power-Performance Mix</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">CMOS Power & MTCMOS Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l2_q1">
            <div class="quiz-q-text">When charging a capacitor C from a constant voltage source V_DD, what percentage of the energy supplied is dissipated as heat in the charging transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q1', 0)">A) Exactly 50%</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q1', 1)">B) Zero percent</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q1', 2)">C) 100%</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q1', 3)">D) It depends on the resistance of the PMOS transistor</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l2_q2">
            <div class="quiz-q-text">Where should a physical synthesis tool place Low-Vth (LVT) cells in a digital design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q2', 0)">A) Only on critical timing paths with negative or near-zero slack</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q2', 1)">B) Uniformly across all gates in the design</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q2', 2)">C) Only in the clock tree root buffer</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q2', 3)">D) In the test scan chains</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l2_q3">
            <div class="quiz-q-text">Why does transistor subthreshold leakage increase dramatically at elevated temperatures (e.g. 105°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q3', 0)">A) Thermal voltage v_T = kT/q increases, degrading subthreshold swing, while carrier thermal excitation across the barrier surges exponentially</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q3', 1)">B) The copper metal wires expand and short-circuit</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q3', 2)">C) The silicon wafer turns into a gas</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l2_q3', 3)">D) The dielectric insulator dissolves in sweat</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Low-Power CMOS Specialist</h4>
            <p>Conferred for competence in CMOS energy dissipation thermodynamics, crowbar currents, and MTCMOS multi-threshold leakage optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DYNAMIC VOLTAGE & FREQUENCY SCALING (DVFS) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Dynamic Voltage & Frequency Scaling (DVFS)</div>
            <div class="level-subtitle">Discover the cubic power savings of DVFS, voltage governor algorithms, and power-performance operating points (P-States).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Cubic Relationship of DVFS</h3>
                <p>When a processor lowers its clock frequency $f$, it doesn't need as much voltage to drive signals through the critical path in time. Because $f_{\text{MAX}} \propto (V_{\text{DD}} - V_{\text{TH}})$, voltage can be dialed down in tandem with frequency!</p>
                <p>Because dynamic power is proportional to $V_{\text{DD}}^2 \cdot f$, and $f \propto V_{\text{DD}}$, dynamic power scales approximately as the <strong>cube of voltage ($P \propto V_{\text{DD}}^3$)</strong>! Reducing voltage by 30% cuts power consumption by nearly 65%.</p>
                <ul>
                    <li><strong>Voltage-Frequency Coupling:</strong> Frequency can only drop safely if voltage is sustained, but lower frequency enables lower voltage.</li><li><strong>Cubic Power Reduction:</strong> $P(V) \propto V_{\text{DD}}^3$ enables monumental energy savings.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{dyn}} = C_{\text{eff}} \cdot V_{\text{DD}}^2 \cdot f \quad\text{with } f \propto V_{\text{DD}} \implies P \propto V_{\text{DD}}^3$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Energy-Delay Product (EDP)</h3>
                <p>Should you run a processor slowly at low power, or race-to-sleep at maximum speed? To answer this, architects use the <strong>Energy-Delay Product (EDP)</strong>: $\text{EDP} = \text{Energy} \times \text{Execution Time}$.</p>
                <p>If you slow down a chip too much, background leakage power continues running for a much longer execution time, actually burning MORE total energy from the battery! The optimal operating point balances active and leakage energy.</p>
                <ul>
                    <li><strong>Race-to-Sleep:</strong> Finishing tasks rapidly and instantly entering a deep zero-power sleep state.</li><li><strong>EDP Metric:</strong> Balances battery life against user-perceived responsiveness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EDP} = E_{\text{task}} \cdot T_{\text{task}} = (P_{\text{avg}} \cdot T) \cdot T = P_{\text{avg}} \cdot T^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>ACPI P-States & Voltage Regulators</h3>
                <p>The Advanced Configuration and Power Interface (ACPI) standard defines operational <strong>P-States</strong> ($P_0, P_1, \dots, P_n$). $P_0$ represents maximum turbo frequency and voltage, while higher P-states represent power-saving modes.</p>
                <p>On-chip Integrated Voltage Regulators (IVR) or Fully Integrated Voltage Regulators (FIVR) use buck converters to transition voltages in tens of nanoseconds without off-chip inductor delay.</p>
                <ul>
                    <li><strong>Transition Latency:</strong> The time required for phase-locked loops (PLL) to relock and voltage rails to stabilize.</li><li><strong>Autonomous Hardware DVFS:</strong> Modern CPUs monitor instruction retired counters and switch P-states autonomously in hardware.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(t) = V_{\text{final}} + (V_{\text{init}} - V_{\text{final}}) \cdot e^{-t / \tau_{\text{reg}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 3</div>
            <div class="lab-title">DVFS Energy-Delay Product (EDP) Optimizer</div>
            <div class="lab-subtitle">Sweep processor P-states from turbo boost to deep power-save to find the global minimum Energy-Delay Product operating point.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPU Clock Freq (GHz)</span><span class="ctrl-val" id="pwr3_freq_val">3.0 GHz</span></div>
                    <input type="range" class="ctrl-slider" id="pwr3_freq" min="1.0" max="4.5" step="0.5" value="3.0" oninput="document.getElementById('pwr3_freq_val').innerText = this.value + ' GHz'; updateLab_powerengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Size (GigaOps)</span><span class="ctrl-val" id="pwr3_workload_val">30 GOps</span></div>
                    <input type="range" class="ctrl-slider" id="pwr3_workload" min="10" max="100" step="10" value="30" oninput="document.getElementById('pwr3_workload_val').innerText = this.value + ' GOps'; updateLab_powerengineering_3();">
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
                <div class="ro-label">Matched $V_{DD}$ Voltage</div>
                <div class="ro-val" id="pwr3_vdd">0.85 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Task Energy</div>
                <div class="ro-val" id="pwr3_energy">245.2 Joules</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Energy-Delay Product</div>
                <div class="ro-val" id="pwr3_edp">2452 J·s (Near Minimum)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">DVFS & Energy Optimization Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l3_q1">
            <div class="quiz-q-text">Why does Dynamic Voltage and Frequency Scaling (DVFS) yield roughly cubic power savings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q1', 0)">A) Because dynamic power is proportional to V_DD² × f, and maximum achievable frequency f is roughly proportional to V_DD</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q1', 1)">B) Because three transistors are turned off simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q1', 2)">C) Because power flows in three spatial dimensions</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q1', 3)">D) Because the battery has three terminals</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l3_q2">
            <div class="quiz-q-text">What is the primary danger of running a processor at an excessively low clock frequency to save energy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q2', 0)">A) The task takes so long to complete that static leakage power integrated over time exceeds the dynamic energy savings</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q2', 1)">B) The clock generator reverses direction</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q2', 2)">C) The silicon substrate oxidizes into glass</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q2', 3)">D) The transistors forget their logic tables</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l3_q3">
            <div class="quiz-q-text">What role does the Energy-Delay Product (EDP = Energy × Delay) serve in computer architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q3', 0)">A) It penalizes both excessive energy consumption and excessive execution latency, identifying the optimal balance</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q3', 1)">B) It measures the physical weight of the heatsink</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q3', 2)">C) It measures the dollar cost of electricity in California</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l3_q3', 3)">D) It measures the resistance of the DRAM memory bus</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: DVFS & Dynamic Energy Architect</h4>
            <p>Conferred for mastering Dynamic Voltage and Frequency Scaling physics, Energy-Delay Product optimization, and ACPI power management protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: POWER SHUT-OFF (PSO), ISOLATION & LEVEL SHIFTERS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Power Shut-Off (PSO), Isolation & Level Shifters</div>
            <div class="level-subtitle">Design multi-voltage power domains, retention flip-flops, clamp isolation cells, and bi-directional voltage level translators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Power Gating & Sleep Transistors</h3>
                <p>When a functional block (such as an NPU or GPU core) is idle, the only way to eliminate subthreshold leakage completely is to disconnect it from the power grid. This is <strong>Power Shut-Off (PSO)</strong>.</p>
                <p>Engineers insert giant high-$V_{\text{TH}}$ header PMOS transistors between the power rail ($V_{\text{DD}}$) and the block's virtual power rail ($V_{\text{VDD}}$), or footer NMOS transistors to ground. Sizing these sleep transistors is critical: too small causes an IR-drop performance penalty; too large wastes valuable die area.</p>
                <ul>
                    <li><strong>Virtual Rail ($V_{\text{VDD}}$):</strong> Collapses to ground during power gating, eliminating 99.9% of leakage.</li><li><strong>Inrush Current:</strong> Waking up a gated block too fast creates a huge current surge that can crash neighboring cores.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sleep}} = \frac{V_{\text{drop, max}}}{I_{\text{peak, block}}} \quad\implies\quad W_{\text{sleep}} = \frac{I_{\text{peak}}}{\mu C_{\text{ox}} (V_{\text{GS}} - V_{\text{TH}}) V_{\text{drop}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Isolation Cells & State Retention</h3>
                <p>When a power domain is switched off, its internal nodes float to floating voltages (between 0V and $V_{\text{DD}}$). If these floating wires enter an active domain, they cause massive short-circuit currents and logic corruption!</p>
                <p><strong>Isolation Cells</strong> are inserted at the boundary of every power domain. When the domain is asleep, isolation cells clamp outgoing signals to a defined logic 0 or logic 1. Furthermore, <strong>Retention Flip-Flops</strong> save register state to an always-on balloon latch before power is severed.</p>
                <ul>
                    <li><strong>Clamp Logic:</strong> AND/OR isolation cells force outputs to safe static levels during sleep.</li><li><strong>State Retention Latch:</strong> Retains CPU register state to enable instant sub-microsecond wake-up.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{isolated}} = V_{\text{safe}} \quad\text{when}\quad \text{ISO\_EN} = \text{ACTIVE}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Voltage Level Shifters</h3>
                <p>Modern SoCs operate multiple domains at different voltages simultaneously: the CPU core may run at $0.75\text{ V}$ while the memory controller runs at $1.1\text{ V}$.</p>
                <p>When a $0.75\text{ V}$ signal connects directly to an inverter powered by $1.1\text{ V}$, the PMOS transistor never turns completely OFF! <strong>Voltage Level Shifters</strong> use cross-coupled differential pairs to translate low-voltage digital signals to high-voltage rails cleanly without DC leakage.</p>
                <ul>
                    <li><strong>Up-Shifters:</strong> Low voltage domain to high voltage domain (requires cross-coupled level translators).</li><li><strong>Down-Shifters:</strong> High voltage to low voltage (simpler standard CMOS buffering).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{in}} \in [0, V_{\text{DD, low}}] \quad\xrightarrow{\text{Level Shifter}}\quad V_{\text{out}} \in [0, V_{\text{DD, high}}]$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 4</div>
            <div class="lab-title">Power Gating Sleep Sizing & Inrush Current Sandbox</div>
            <div class="lab-subtitle">Size header sleep transistors, adjust wake-up daisy-chain delays, and monitor supply voltage droop and inrush current peaks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sleep Transistor Width ($W_{sleep}$)</span><span class="ctrl-val" id="pwr4_width_val">200 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pwr4_width" min="50" max="500" step="50" value="200" oninput="document.getElementById('pwr4_width_val').innerText = this.value + ' µm'; updateLab_powerengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wake-Up Time Window</span><span class="ctrl-val" id="pwr4_wakeup_val">20 ns</span></div>
                    <input type="range" class="ctrl-slider" id="pwr4_wakeup" min="5" max="50" step="5" value="20" oninput="document.getElementById('pwr4_wakeup_val').innerText = this.value + ' ns'; updateLab_powerengineering_4();">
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
                <div class="ro-label">Active Rail IR Drop</div>
                <div class="ro-val" id="pwr4_irdrop">18.4 mV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Inrush Current</div>
                <div class="ro-val" id="pwr4_inrush">420 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Neighbor Supply Droop</div>
                <div class="ro-val" id="pwr4_droop">28.5 mV (SAFE <5%)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Power Gating & Multi-Voltage Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l4_q1">
            <div class="quiz-q-text">What disaster occurs if an un-isolated signal from a power-gated sleeping domain connects directly to an active awake domain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q1', 0)">A) The floating input voltage causes both PMOS and NMOS in the receiving gate to conduct simultaneously, causing massive crowbar leakage and logic errors</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q1', 1)">B) The sleeping domain immediately wakes up and consumes double power</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q1', 2)">C) The clock frequency permanently shifts by 90 degrees</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q1', 3)">D) The package solder balls vaporize instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l4_q2">
            <div class="quiz-q-text">Why must sleep transistor turn-on be daisy-chained in stages rather than switched on simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q2', 0)">A) To limit the peak inrush current and prevent sudden supply voltage droop on neighboring active cores</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q2', 1)">B) To allow the silicon atoms time to align their crystal planes</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q2', 2)">C) To comply with international radio emission treaties</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q2', 3)">D) To give the operating system time to compile Verilog</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l4_q3">
            <div class="quiz-q-text">When sending a digital signal from a 0.7V domain to a 1.2V domain, what cell must be inserted on the boundary?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q3', 0)">A) An up-level shifter with a cross-coupled PMOS level translator</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q3', 1)">B) A simple passive resistor divider</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q3', 2)">C) A high-frequency radio antenna</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l4_q3', 3)">D) A dynamic capacitor multiplier</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Power Architecture & Multi-Voltage Systems</h4>
            <p>Conferred for rigorous derivation of sleep transistor sizing, inrush current mitigation, isolation clamp mechanics, and level-shifter circuit design.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: POWER DISTRIBUTION NETWORKS (PDN) & ON-CHIP DECOUPLING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">Power Distribution Networks (PDN) & On-Chip Decoupling</div>
            <div class="level-subtitle">Model power grid impedance targets, package parasitics, L di/dt inductive voltage bounce, and deep trench decoupling capacitors (DTC).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Power Distribution Network (PDN) Target Impedance</h3>
                <p>Modern processors draw massive transient currents: an AI accelerator can switch from 10 amperes to 600 amperes in less than 2 nanoseconds ($di/dt = 300\text{ A/ns}$)! To prevent the supply voltage from collapsing by more than 5%, the entire power distribution network must maintain an ultra-low <strong>Target Impedance ($Z_{\text{target}}$)</strong>.</p>
                <p>Larry Smith's target impedance formula dictates that the PDN impedance must remain flat below a fraction of a milliohm across all frequencies from DC to several gigahertz!</p>
                <ul>
                    <li><strong>Target Impedance Formula:</strong> $Z_{\text{target}} = \frac{V_{\text{DD}} \cdot \text{Ripple Allowance}}{\Delta I_{\text{transient}}}$.</li><li><strong>Milliohm Frontier:</strong> For a 0.8V rail with 5% ripple and 200A transient, $Z_{\text{target}} = 40\text{ mV} / 200\text{ A} = 0.2\text{ m}\Omega$!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Z_{\text{target}} = \frac{V_{\text{DD}} \times (\% \text{ Ripple})}{\Delta I_{\text{step}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Inductive Noise: The $L \cdot di/dt$ Voltage Droop</h3>
                <p>Wire bonds, C4 solder bumps, and printed circuit board (PCB) traces possess parasitic loop inductance ($L$). When millions of transistors toggle simultaneously, the current surge induces an inductive voltage spike: $V_{\text{droop}} = L \cdot \frac{di}{dt}$.</p>
                <p>First-droop occurs in the package (tens of nanoseconds); second-droop occurs on the motherboard (microseconds). If $V_{\text{droop}}$ exceeds 50 mV, circuit timing slows down instantly, causing critical path timing violations.</p>
                <ul>
                    <li><strong>$L \cdot di/dt$ Drop:</strong> Inductive impedance $Z = \omega L$ surges at high frequencies.</li><li><strong>Ground Bounce:</strong> Sudden current discharge to ground elevates the local substrate potential.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{inductive}} = L_{\text{pkg}} \cdot \frac{dI}{dt} + I \cdot R_{\text{grid}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>On-Die Decoupling Capacitors (Decap) & Deep Trench Capacitors (DTC)</h3>
                <p>Because external PCB capacitors are separated from the die by inductive package traces, they cannot respond to nanosecond transients. Engineers must pack hundreds of nanofarads of <strong>Decoupling Capacitance (Decap)</strong> directly onto the silicon die.</p>
                <p>Modern 3nm nodes utilize <strong>Deep Trench Capacitors (DTC)</strong> etched deep into the silicon substrate, offering capacitance densities exceeding $300\text{ nF/mm}^2$ with ultra-low equivalent series inductance (ESL).</p>
                <ul>
                    <li><strong>Decap Resonance:</strong> Anti-resonance peaks between package inductance and on-die decap must be damped with intentional resistance.</li><li><strong>Backside Power Delivery (BSPDN):</strong> Moving the power grid to the wafer backside eliminates frontside routing congestion and cuts IR drop by 30%.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{anti-resonance}} = \frac{1}{2\pi \sqrt{L_{\text{pkg}} \cdot C_{\text{die}}}} \quad\implies\quad \text{Impedance Peak}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 5</div>
            <div class="lab-title">PDN Impedance & Decap Frequency Domain Simulator</div>
            <div class="lab-subtitle">Tune on-die deep trench decap (DTC) and package inductance to suppress anti-resonance peaks below target impedance.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>On-Die Decap ($C_{die}$)</span><span class="ctrl-val" id="pwr5_decap_val">250 nF</span></div>
                    <input type="range" class="ctrl-slider" id="pwr5_decap" min="50" max="500" step="50" value="250" oninput="document.getElementById('pwr5_decap_val').innerText = this.value + ' nF'; updateLab_powerengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Package Inductance ($L_{pkg}$)</span><span class="ctrl-val" id="pwr5_lpkg_val">8 pH</span></div>
                    <input type="range" class="ctrl-slider" id="pwr5_lpkg" min="2" max="20" step="2" value="8" oninput="document.getElementById('pwr5_lpkg_val').innerText = this.value + ' pH'; updateLab_powerengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Current Transient Step ($dI$)</span><span class="ctrl-val" id="pwr5_istep_val">200 A</span></div>
                    <input type="range" class="ctrl-slider" id="pwr5_istep" min="50" max="400" step="50" value="200" oninput="document.getElementById('pwr5_istep_val').innerText = this.value + ' A'; updateLab_powerengineering_5();">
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
                <div class="ro-label">PDN Target Impedance</div>
                <div class="ro-val" id="pwr5_ztarg">0.20 mΩ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Anti-Resonance $Z_{max}$</div>
                <div class="ro-val" id="pwr5_zpeak">0.18 mΩ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">PDN Integrity Status</div>
                <div class="ro-val" id="pwr5_verdict">PASSED ($Z < Z_{target}$)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Power Distribution Networks (PDN) Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l5_q1">
            <div class="quiz-q-text">What causes the destructive 'anti-resonance' impedance peak in a processor power distribution network?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q1', 0)">A) The parallel resonance between package loop inductance and on-die decoupling capacitance</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q1', 1)">B) Harmonics from the cooling fan motor</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q1', 2)">C) Electrons reflecting from the wafer edge</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q1', 3)">D) Solar radiation striking the silicon substrate</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l5_q2">
            <div class="quiz-q-text">How does Backside Power Delivery (BSPDN / PowerVia) improve power integrity compared to traditional frontside power grids?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q2', 0)">A) It routes thick, low-resistance power tracks directly on the wafer backside, reducing IR drop by 30% and eliminating signal-power wire congestion</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q2', 1)">B) It converts electricity into wireless infrared beams</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q2', 2)">C) It requires zero supply voltage to operate</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q2', 3)">D) It cools the transistors with liquid helium</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l5_q3">
            <div class="quiz-q-text">Why can't off-chip motherboard capacitors protect against sub-nanosecond di/dt voltage droops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q3', 0)">A) Because the parasitic inductance of package solder bumps and traces blocks high-frequency current transfer (Z = 2*pi*f*L)</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q3', 1)">B) Because motherboard capacitors only work with alternating current</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q3', 2)">C) Because off-chip capacitors are too cold</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l5_q3', 3)">D) Because printed circuit boards are made of glass</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Power Integrity & PDN Architecture</h4>
            <p>Conferred for mastery of power distribution network target impedance modeling, L di/dt inductive droop suppression, and deep trench decap design.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ELECTRO-THERMAL RUNAWAY & QUANTUM BAND-TO-BAND TUNNELING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">Electro-Thermal Runaway & Quantum Band-to-Band Tunneling</div>
            <div class="level-subtitle">Formulate coupled 3D Fourier heat diffusion, phonon scattering mobility degradation, Band-to-Band Tunneling (BTBT), and thermal runaway stability bifurcation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Electro-Thermal Runaway Feedback Physics</h3>
                <p>Subthreshold leakage current increases exponentially with temperature: $I_{\text{sub}}(T) \propto T^2 \exp\left(-\frac{q V_{\text{TH}}}{m k T}\right)$. At the same time, electrical power dissipation generates thermal heat governed by the packaging thermal resistance ($R_{\text{th}}$): $T_{\text{die}} = T_{\text{ambient}} + P_{\text{total}} \cdot R_{\text{th}}$.</p>
                <p>This creates a dangerous positive feedback loop: higher temperature causes more leakage, which produces more heat, which raises temperature further! If the loop gain exceeds unity, the differential heat generation rate outpaces cooling, triggering catastrophic <strong>Thermal Runaway</strong>.</p>
                <ul>
                    <li><strong>Thermal Stability Condition:</strong> $\frac{\partial P_{\text{leak}}}{\partial T} < \frac{1}{R_{\text{th}}}$ is required for stable thermal equilibrium.</li><li><strong>Bifurcation Point:</strong> Beyond the critical temperature $T_{\text{crit}}$, heat generation accelerates uncontrollably.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial P_{\text{diss}}}{\partial T_{\text{die}}} < \frac{1}{R_{\text{th, package}}} \quad\iff\quad \text{Electro-Thermal Stability Criterion}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Band-to-Band Tunneling (BTBT) & Gate-Induced Drain Leakage (GIDL)</h3>
                <p>In sub-5nm transistors with ultra-heavy channel and drain doping, the electric field at the drain junction exceeds $10^6\text{ V/cm}$. At these extreme fields, valence band electrons tunnel directly into the conduction band through the silicon bandgap!</p>
                <p>This phenomenon, <strong>Band-to-Band Tunneling (BTBT)</strong>, and its gate-coupled variant, <strong>Gate-Induced Drain Leakage (GIDL)</strong>, is fundamentally non-thermal: it does NOT shut off at cold temperatures! In fact, because the silicon bandgap widens at cryogenic temperatures, BTBT can become the dominant leakage source.</p>
                <ul>
                    <li><strong>Field Emission:</strong> Governed by the Wentzel-Kramers-Brillouin (WKB) barrier tunneling integral.</li><li><strong>Scaling Dilemma:</strong> Scaling down physical dimensions increases junction electric fields, exacerbating quantum tunneling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{\text{BTBT}} = A \cdot \frac{E^2}{E_g^{1/2}} \cdot \exp\left(-B \cdot \frac{E_g^{3/2}}{E}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Coupled 3D Electro-Thermal TCAD Modeling</h3>
                <p>Silicon thermal conductivity $\kappa(T)$ drops by over 40% as temperature rises from 25°C to 125°C due to increased acoustic phonon-phonon Umklapp scattering: $\kappa_{\text{Si}}(T) \approx 150 \cdot (300/T)^{4/3}\text{ W/m}\cdot\text{K}$.</p>
                <p>In 3D multi-die packages and stacked CFET architectures, heat cannot escape laterally through dense dielectric oxide layers (whose thermal conductivity is 100x worse than silicon!). Doctoral researchers deploy finite-element numerical solvers to resolve localized sub-micron hotspot micro-peaks.</p>
                <ul>
                    <li><strong>Hotspot Self-Heating:</strong> Individual transistor fins heat up by 15–20°C above substrate background.</li><li><strong>Thermal-Aware Placement:</strong> Clustering high-activity arithmetic macros together creates destructive thermal hotspots.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla \cdot (\kappa(T) \nabla T) + q_{\text{gen}}(x,y,z,T) = \rho c_p \frac{\partial T}{\partial t}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 6</div>
            <div class="lab-title">Electro-Thermal Runaway & Thermal Resistance Explorer</div>
            <div class="lab-subtitle">Adjust heatsink thermal resistance and ambient temperature to identify the exact bifurcation threshold into thermal runaway.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Resistance $R_{th}$ (°C/W)</span><span class="ctrl-val" id="pwr6_rth_val">0.35 °C/W</span></div>
                    <input type="range" class="ctrl-slider" id="pwr6_rth" min="0.1" max="1.0" step="0.05" value="0.35" oninput="document.getElementById('pwr6_rth_val').innerText = this.value + ' °C/W'; updateLab_powerengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp (°C)</span><span class="ctrl-val" id="pwr6_ambient_val">35 °C</span></div>
                    <input type="range" class="ctrl-slider" id="pwr6_ambient" min="25" max="65" step="5" value="35" oninput="document.getElementById('pwr6_ambient_val').innerText = this.value + ' °C'; updateLab_powerengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Dynamic Power (W)</span><span class="ctrl-val" id="pwr6_pdyn_val">150 W</span></div>
                    <input type="range" class="ctrl-slider" id="pwr6_pdyn" min="50" max="300" step="25" value="150" oninput="document.getElementById('pwr6_pdyn_val').innerText = this.value + ' W'; updateLab_powerengineering_6();">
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
                <div class="ro-label">Equilibrium Die Temperature</div>
                <div class="ro-val" id="pwr6_tdie">92.4 °C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Leakage Fraction of Total</div>
                <div class="ro-val" id="pwr6_leak_pct">28.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Stability State</div>
                <div class="ro-val" id="pwr6_stability">STABLE (Margin: +32°C)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Thermal Runaway & Quantum Tunneling Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l6_q1">
            <div class="quiz-q-text">What is the mathematical condition that triggers catastrophic electro-thermal runaway in an integrated circuit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q1', 0)">A) When the rate of temperature-dependent leakage increase (dPleak / dT) exceeds the cooling capability (1 / Rth) of the package heatsink</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q1', 1)">B) When the supply voltage drops below 0.1V</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q1', 2)">C) When clock frequency exceeds the speed of light in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q1', 3)">D) When the number of gates exceeds Avogadro's number</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l6_q2">
            <div class="quiz-q-text">Why does Band-to-Band Tunneling (BTBT) leakage fail to decrease when a chip is cooled to cryogenic temperatures (e.g. 77 Kelvin)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q2', 0)">A) Because BTBT is a field-emission quantum tunneling process governed by barrier thickness and electric field, not thermal Fermi-Dirac excitation</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q2', 1)">B) Because cryogenic liquid nitrogen conducts electrical current directly into the gate</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q2', 2)">C) Because transistors switch faster at low temperature</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q2', 3)">D) Because copper resistance increases at cold temperatures</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l6_q3">
            <div class="quiz-q-text">Why is heat extraction significantly more difficult in 3D-stacked chips compared to 2D monolithic planar chips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q3', 0)">A) Upper active dies must transfer heat through multiple dielectric bonding layers (SiO2/polyimide) whose thermal conductivity is ~100x lower than bulk silicon</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q3', 1)">B) Because gravity pulls heat downward away from the top heatsink</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q3', 2)">C) Because 3D chips have no ground pins</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l6_q3', 3)">D) Because copper TSVs create electrical insulators</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Electro-Thermal Physics & Quantum Leakage</h4>
            <p>Conferred for groundbreaking doctoral research in electro-thermal runaway bifurcation modeling, Band-to-Band Tunneling (BTBT) physics, and 3D TCAD hotspot dissipation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: MEGAWATT AI DATACENTER SILICON & THE THERMODYNAMIC LIMITS OF COMPUTATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Megawatt AI Datacenter Silicon & The Thermodynamic Limits of Computation</div>
            <div class="level-subtitle">Architect multi-hundred-watt wafer-scale engines, cryogenic compute clusters, Landauer's thermodynamic bound, and adiabatic reversible computing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Megawatt AI Accelerator Power Frontier</h3>
                <p>Modern frontier AI training supercomputers consume tens of megawatts of electrical power. Individual accelerator packages (such as NVIDIA GB200 or Google TPU v5e) dissipate over 1,200 watts per socket and draw over 1,500 amperes at sub-1.0V supplies.</p>
                <p>Distinguished Fellows design direct-to-chip liquid cooling systems using dielectric fluorochemicals, microchannel silicon cold plates, and 48V-to-0.8V point-of-load (PoL) GaN switching converters to deliver thousands of amperes without melting power pins.</p>
                <ul>
                    <li><strong>48V Direct-to-Chip:</strong> Stepping down from 48V directly at the socket cuts $I^2R$ distribution delivery losses by 16x.</li><li><strong>Microchannel Cold Plates:</strong> Microscopic fluid channels etched directly into the back of the silicon die achieve thermal resistances $<0.05\text{ °C/W}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{loss, delivery}} = I^2 \cdot R_{\text{bus}} \quad\implies\quad \text{At 48V vs 12V: } P_{\text{loss}} \text{ drops by } \left(\frac{1}{4}\right)^2 = \frac{1}{16}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Landauer's Principle & The Thermodynamic Limits of Computation</h3>
                <p>In 1961, Rolf Landauer proved that irreversible computation has a fundamental thermodynamic lower bound: erasing a single bit of information dissipates a minimum amount of heat equal to $k T \ln(2)$ into the environment.</p>
                <p>At room temperature ($300\text{ K}$), Landauer's bound is $E_{\text{min}} \approx 2.87 \times 10^{-21}\text{ Joules}$ (roughly 18 meV). Today's finest CMOS transistors dissipate roughly $10^{-17}\text{ Joules}$ per switch—still roughly 1,000x above Landauer's ultimate limit. Reversible computing offers the only theoretical pathway to break this wall.</p>
                <ul>
                    <li><strong>Landauer's Bound:</strong> $E_{\text{min}} = k_B T \ln(2) \approx 2.87 \times 10^{-21}\text{ J}$ at $300\text{ K}$.</li><li><strong>Reversible Logic:</strong> Computing without information loss (Fredkin/Toffoli gates) allows energy dissipation to approach zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{Landauer}} = k_B T \ln(2) \quad\implies\quad \Delta S_{\text{entropy}} \ge k_B \ln(2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Adiabatic Switching & Energy Recovery Logic</h3>
                <p>Traditional CMOS charges a capacitor through a fixed voltage source, guaranteeing 50% energy loss in the switch. In <strong>Adiabatic Computing</strong>, the capacitor is charged using a ramped AC power supply (pulsed power-clock) that charges the node slowly through an inductor.</p>
                <p>By keeping the voltage drop across the charging transistor infinitesimal ($\Delta V \approx 0$), heat dissipation approaches zero: $E_{\text{diss}} = \frac{R C}{T_{\text{ramp}}} \cdot C V_{\text{DD}}^2$. At the end of the cycle, the energy stored on the capacitor is recycled back into the power-clock inductor!</p>
                <ul>
                    <li><strong>Energy Recovery Logic:</strong> Reclaims up to 90% of dynamic switching charge back into the power supply.</li><li><strong>Speed-Power Tradeoff:</strong> Energy dissipation decreases linearly with slower switching times.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{adiabatic}} = \left(\frac{R C}{T_{\\text{charge}}}\right) \cdot C V_{\text{DD}}^2 \quad\xrightarrow{T_{\text{charge}} \gg RC}\quad E_{\text{diss}} \to 0$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Power Lab 7</div>
            <div class="lab-title">Landauer Limit vs Conventional vs Adiabatic Computing Sandbox</div>
            <div class="lab-subtitle">Compare classical CMOS dissipation against Landauer's thermodynamic bound and adiabatic energy recovery efficiency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temp (Kelvin)</span><span class="ctrl-val" id="pwr7_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="pwr7_temp" min="4" max="400" step="20" value="300" oninput="document.getElementById('pwr7_temp_val').innerText = this.value + ' K'; updateLab_powerengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Adiabatic Ramp Time / RC Ratio</span><span class="ctrl-val" id="pwr7_ramp_val">20x</span></div>
                    <input type="range" class="ctrl-slider" id="pwr7_ramp" min="1" max="50" step="5" value="20" oninput="document.getElementById('pwr7_ramp_val').innerText = this.value + 'x'; updateLab_powerengineering_7();">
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
                <div class="ro-label">Landauer's Limit ($kT \ln 2$)</div>
                <div class="ro-val" id="pwr7_landauer">2.87 × 10⁻²¹ J</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Modern 3nm CMOS Energy</div>
                <div class="ro-val" id="pwr7_cmos">4.5 × 10⁻¹⁷ J</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Adiabatic Energy Reclaimed</div>
                <div class="ro-val" id="pwr7_recovered">95.0% Recycled</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Distinguished Fellow Laureate Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l7_q1">
            <div class="quiz-q-text">What does Landauer's Principle prove regarding the fundamental physical limits of computation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q1', 0)">A) Erasing a single bit of information dissipates a minimum thermodynamic heat energy of kT ln(2) into the environment</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q1', 1)">B) Computers cannot operate at temperatures below 0 Kelvin</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q1', 2)">C) Silicon chips can never exceed 10 GHz clock speeds</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q1', 3)">D) Wires must always be made of gold</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l7_q2">
            <div class="quiz-q-text">In adiabatic reversible switching circuits, how can energy dissipation per cycle approach zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q2', 0)">A) By charging node capacitances slowly through an LC power-clock, keeping the voltage drop across the switch transistor near zero, and recovering stored charge</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q2', 1)">B) By turning off the power supply completely</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q2', 2)">C) By using superconductive batteries only</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q2', 3)">D) By replacing electrons with photons in all logic gates</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerengineering_l7_q3">
            <div class="quiz-q-text">Why do hyperscale AI datacenter silicon architectures utilize 48V power distribution directly to the processor board rather than 12V?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q3', 0)">A) Because quadrupling the delivery voltage reduces current by 4x, cutting I²R power transmission losses across busbars by 16x</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q3', 1)">B) Because 48V is required by the Linux kernel</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q3', 2)">C) Because 48V prevents cosmic ray bitflips</button>                <button class="quiz-option" onclick="checkQuiz('powerengineering_l7_q3', 3)">D) Because 48V eliminates the need for any heatsinks</button>
            </div>
            <div class="quiz-explanation" id="exp-powerengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Low-Power VLSI & Energy Efficiency Fellow</h4>
            <p>Conferred for lifetime technical contributions spanning 70 years of energy efficiency: from dynamic CV²f formalisms and MTCMOS power gating to megawatt AI power delivery and adiabatic computing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwr7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Low-Power VLSI & Energy Efficiency Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PWR-L1-00000000-VERIFIED</div>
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
    "powerengineering_l1_q1": {
        "correct": 0,
        "exp": "Correct! Dynamic power is proportional to V_DD\u00b2. Cutting voltage in half reduces dynamic power by (1/2)\u00b2 = 1/4 (75% reduction)."
    },
    "powerengineering_l1_q2": {
        "correct": 0,
        "exp": "Correct! Clock gating inserts an integrated clock gating cell (ICG) that disables clock pulses to inactive functional blocks, avoiding wasted charging and discharging of capacitance."
    },
    "powerengineering_l1_q3": {
        "correct": 0,
        "exp": "Correct! Static leakage power flows through the subthreshold and gate dielectric channels even when transistors are turned off."
    },
    "powerengineering_l2_q1": {
        "correct": 0,
        "exp": "Correct! Independent of resistance, the energy delivered by the supply is C*V_DD\u00b2, and the electrostatic energy stored on the capacitor is (1/2)*C*V_DD\u00b2. The remaining exactly 50% is always lost as heat."
    },
    "powerengineering_l2_q2": {
        "correct": 0,
        "exp": "Correct! LVT cells switch rapidly but leak heavily. They should be restricted to critical paths to meet setup timing, while high-Vth (HVT) cells are used everywhere else to suppress leakage."
    },
    "powerengineering_l2_q3": {
        "correct": 0,
        "exp": "Correct! Subthreshold slope factor S = (kT/q)*ln(10)*(1+Cd/Cox) increases linearly with absolute temperature T, while carrier thermal excitation over the channel barrier increases exponentially."
    },
    "powerengineering_l3_q1": {
        "correct": 0,
        "exp": "Correct! Since P = C \u00d7 V\u00b2 \u00d7 f and f is proportional to (V - Vth) \u2248 V, scaling both down yields P \u221d V\u00b3."
    },
    "powerengineering_l3_q2": {
        "correct": 0,
        "exp": "Correct! Because leakage power runs continuously, extending the execution time dramatically increases total static energy (E_leak = P_leak \u00d7 time), defeating the purpose of undervolting."
    },
    "powerengineering_l3_q3": {
        "correct": 0,
        "exp": "Correct! EDP (or EDP\u00b2 = Energy \u00d7 Delay\u00b2) provides a balanced objective function that prevents architects from sacrificing unacceptable performance just to claim low power."
    },
    "powerengineering_l4_q1": {
        "correct": 0,
        "exp": "Correct! Floating wires in sleep domains sit around mid-rail. Feeding this into an awake CMOS gate biases both transistors into conduction, creating huge static crowbar current."
    },
    "powerengineering_l4_q2": {
        "correct": 0,
        "exp": "Correct! Charging the discharged capacitance of an entire power domain too quickly creates massive inrush current (I = C dV/dt), pulling down neighboring voltage rails and crashing adjacent active CPU cores."
    },
    "powerengineering_l4_q3": {
        "correct": 0,
        "exp": "Correct! An up-level shifter is mandatory. A 0.7V high signal is insufficient to shut off a 1.2V PMOS transistor (V_GS = 0.7 - 1.2 = -0.5V, well above threshold)."
    },
    "powerengineering_l5_q1": {
        "correct": 0,
        "exp": "Correct! Package inductance L_pkg and on-die capacitance C_die form a parallel LC tank circuit. At its resonant frequency f = 1/(2*pi*sqrt(LC)), impedance surges to a sharp peak that can cause huge voltage droop if excited by clock transients."
    },
    "powerengineering_l5_q2": {
        "correct": 0,
        "exp": "Correct! By relocating power rails from the top of the BEOL metal stack to the back of the wafer, power travels through direct Through-Silicon Vias (TSVs) to transistor sources/drains, dramatically cutting resistance and IR drop."
    },
    "powerengineering_l5_q3": {
        "correct": 0,
        "exp": "Correct! At gigahertz frequencies, the package inductance L presents massive impedance, preventing charge stored on external capacitors from reaching the die in time. Only local on-die decap can respond fast enough."
    },
    "powerengineering_l6_q1": {
        "correct": 0,
        "exp": "Correct! Thermal stability requires the cooling heat removal rate (1/Rth) to be strictly greater than the heat generation slope dP/dT. When dP/dT >= 1/Rth, positive feedback drives temperature to infinity."
    },
    "powerengineering_l6_q2": {
        "correct": 0,
        "exp": "Correct! Unlike subthreshold leakage which drops exponentially as thermal energy kT falls, quantum tunneling occurs through the physical potential barrier driven strictly by extreme electric fields."
    },
    "powerengineering_l6_q3": {
        "correct": 0,
        "exp": "Correct! Inter-die dielectric adhesives and oxide layers have terrible thermal conductivity (~1.4 W/m\u00b7K vs 150 W/m\u00b7K for silicon), trapping heat inside the 3D stack like a thermal blanket."
    },
    "powerengineering_l7_q1": {
        "correct": 0,
        "exp": "Correct! Landauer's Principle proves that logical irreversibility (erasing information) is fundamentally coupled to thermodynamic entropy generation, requiring a minimum heat dissipation of kT*ln(2) per erased bit."
    },
    "powerengineering_l7_q2": {
        "correct": 0,
        "exp": "Correct! When charging time T_charge is much longer than the RC time constant, the voltage drop across the channel resistance is infinitesimally small. Since P = I*V and V \u2248 0, energy dissipation scales as (RC/T_charge)*C*V\u00b2 \u2192 0."
    },
    "powerengineering_l7_q3": {
        "correct": 0,
        "exp": "Correct! Power loss in conductors is P = I\u00b2R. For a fixed 1000W load, delivering power at 48V requires ~21A compared to ~83A at 12V. Cutting current by 4x reduces resistive copper losses by 4\u00b2 = 16x."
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
    }
}

// Certificate Data
var certData = {
    "1": {
        "title": "Power Engineering Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the foundational physics of dynamic CV\u00b2f power dissipation, subthreshold leakage, and clock gating conservation."
    },
    "2": {
        "title": "Low-Power CMOS Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for competence in CMOS energy dissipation thermodynamics, crowbar currents, and MTCMOS multi-threshold leakage optimization."
    },
    "3": {
        "title": "DVFS & Dynamic Energy Architect",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering Dynamic Voltage and Frequency Scaling physics, Energy-Delay Product optimization, and ACPI power management protocols."
    },
    "4": {
        "title": "Bachelor of Power Architecture & Multi-Voltage Systems",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous derivation of sleep transistor sizing, inrush current mitigation, isolation clamp mechanics, and level-shifter circuit design."
    },
    "5": {
        "title": "Master of Power Integrity & PDN Architecture",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastery of power distribution network target impedance modeling, L di/dt inductive droop suppression, and deep trench decap design."
    },
    "6": {
        "title": "Doctor of Electro-Thermal Physics & Quantum Leakage",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for groundbreaking doctoral research in electro-thermal runaway bifurcation modeling, Band-to-Band Tunneling (BTBT) physics, and 3D TCAD hotspot dissipation."
    },
    "7": {
        "title": "Distinguished Low-Power VLSI & Energy Efficiency Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime technical contributions spanning 70 years of energy efficiency: from dynamic CV\u00b2f formalisms and MTCMOS power gating to megawatt AI power delivery and adiabatic computing."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspwr' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PWR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_powerengineering_1() {

                    var vdd = parseFloat(document.getElementById('pwr1_vdd').value);
                    var f = parseFloat(document.getElementById('pwr1_freq').value);
                    var gate = parseFloat(document.getElementById('pwr1_gate').value) / 100.0;
                    var alpha = 0.15 * (1.0 - gate);
                    var C = 100.0; // nF
                    var P_dyn = alpha * C * (vdd * vdd) * f;
                    var P_leak = 2.5 * Math.exp(3.5 * (vdd - 0.7));
                    var P_tot = P_dyn + P_leak;
                    document.getElementById('pwr1_pdyn').innerText = P_dyn.toFixed(1) + " W";
                    document.getElementById('pwr1_pstat').innerText = P_leak.toFixed(1) + " W";
                    document.getElementById('pwr1_ptot').innerText = P_tot.toFixed(1) + " W";
                    
}
function updateLab_powerengineering_2() {

                    var lvt = parseFloat(document.getElementById('pwr2_lvt_ratio').value) / 100.0;
                    var T = parseFloat(document.getElementById('pwr2_temp').value);
                    var delay = (340.0 - lvt * 110.0).toFixed(0);
                    var temp_factor = Math.exp((T - 25.0) * 0.035);
                    var leak_base = (2.0 * (1.0 - lvt) + 35.0 * lvt) * temp_factor;
                    var leak_str = leak_base >= 1000.0 ? (leak_base / 1000.0).toFixed(2) + " A (DANGER)" : leak_base.toFixed(1) + " mA";
                    var rec = (lvt <= 0.25) ? "Optimal (Timing Met with Low Leakage)" : (lvt <= 0.60 ? "Aggressive (High Thermal Budget)" : "Extreme Leakage (Thermal Runaway Risk!)");
                    document.getElementById('pwr2_delay').innerText = delay + " ps";
                    document.getElementById('pwr2_leak').innerText = leak_str;
                    document.getElementById('pwr2_rec').innerText = rec;
                    
}
function updateLab_powerengineering_3() {

                    var f = parseFloat(document.getElementById('pwr3_freq').value);
                    var w = parseFloat(document.getElementById('pwr3_workload').value);
                    var vdd = 0.55 + (f / 4.5) * 0.55; // 0.67V to 1.10V
                    var time = w / f; // seconds
                    var P_dyn = 12.0 * Math.pow(vdd, 2.0) * (f / 3.0);
                    var P_leak = 3.0 * Math.exp(2.5 * (vdd - 0.75));
                    var P_tot = P_dyn + P_leak;
                    var Energy = P_tot * time;
                    var edp = Energy * time;
                    document.getElementById('pwr3_vdd').innerText = vdd.toFixed(2) + " V";
                    document.getElementById('pwr3_energy').innerText = Energy.toFixed(1) + " Joules";
                    document.getElementById('pwr3_edp').innerText = edp.toFixed(0) + " J·s";
                    
}
function updateLab_powerengineering_4() {

                    var W = parseFloat(document.getElementById('pwr4_width').value);
                    var t_wake = parseFloat(document.getElementById('pwr4_wakeup').value);
                    var R_on = (1200.0 / W); // Ohms
                    var I_active = 0.65; // A
                    var ir_drop = (I_active * R_on * 1000.0).toFixed(1);
                    var C_block = 8.0; // nF
                    var inrush = (C_block * 0.85 / (t_wake * 1e-9) * 0.7).toFixed(0);
                    var droop = (parseFloat(inrush) * 0.05).toFixed(1);
                    var safe = parseFloat(droop) < 45.0 ? "SAFE (<5% VDD)" : "DANGER (Supply Collapse!)";
                    document.getElementById('pwr4_irdrop').innerText = ir_drop + " mV";
                    document.getElementById('pwr4_inrush').innerText = inrush + " mA";
                    document.getElementById('pwr4_droop').innerText = droop + " mV (" + safe + ")";
                    
}
function updateLab_powerengineering_5() {

                    var C_die = parseFloat(document.getElementById('pwr5_decap').value) * 1e-9;
                    var L_pkg = parseFloat(document.getElementById('pwr5_lpkg').value) * 1e-12;
                    var dI = parseFloat(document.getElementById('pwr5_istep').value);
                    var vdd = 0.8;
                    var v_ripple = vdd * 0.05;
                    var z_targ = (v_ripple / dI) * 1000.0; // mOhm
                    var f_res = 1.0 / (2.0 * Math.PI * Math.sqrt(L_pkg * C_die));
                    var R_esr = 0.08; // mOhm
                    var Q = Math.sqrt(L_pkg / C_die) * 1000.0 / R_esr;
                    var z_peak = (R_esr * (1.0 + Q * 0.015)).toFixed(2);
                    var pass = parseFloat(z_peak) <= z_targ;
                    document.getElementById('pwr5_ztarg').innerText = z_targ.toFixed(2) + " mΩ";
                    document.getElementById('pwr5_zpeak').innerText = z_peak + " mΩ";
                    document.getElementById('pwr5_verdict').innerText = pass ? "PASSED (Clean Flat PDN)" : "FAILED (Resonance Violation!)";
                    
}
function updateLab_powerengineering_6() {

                    var Rth = parseFloat(document.getElementById('pwr6_rth').value);
                    var Tamb = parseFloat(document.getElementById('pwr6_ambient').value);
                    var Pdyn = parseFloat(document.getElementById('pwr6_pdyn').value);
                    // Iterative solve for T_die = Tamb + (Pdyn + Pleak(T_die)) * Rth
                    var T = Tamb + Pdyn * Rth;
                    var runaway = false;
                    for (var iter = 0; iter < 50; iter++) {
                        var Pleak = 15.0 * Math.exp(0.038 * (T - 25.0));
                        var T_next = Tamb + (Pdyn + Pleak) * Rth;
                        if (T_next > 200.0) { runaway = true; break; }
                        if (Math.abs(T_next - T) < 0.1) { T = T_next; break; }
                        T = T_next;
                    }
                    if (runaway || T > 140.0) {
                        document.getElementById('pwr6_tdie').innerText = "> 150°C (MELTDOWN!)";
                        document.getElementById('pwr6_leak_pct').innerText = "> 70% (RUNAWAY)";
                        document.getElementById('pwr6_stability').innerText = "CATASTROPHIC RUNAWAY!";
                    } else {
                        var Pleak = 15.0 * Math.exp(0.038 * (T - 25.0));
                        var leak_pct = ((Pleak / (Pdyn + Pleak)) * 100).toFixed(1);
                        document.getElementById('pwr6_tdie').innerText = T.toFixed(1) + " °C";
                        document.getElementById('pwr6_leak_pct').innerText = leak_pct + "%";
                        document.getElementById('pwr6_stability').innerText = "STABLE (Equilibrium Met)";
                    }
                    
}
function updateLab_powerengineering_7() {

                    var T = parseFloat(document.getElementById('pwr7_temp').value);
                    var ramp = parseFloat(document.getElementById('pwr7_ramp').value);
                    var kB = 1.380649e-23;
                    var E_landauer = kB * T * Math.log(2);
                    var E_cmos = 0.5 * 0.15e-15 * Math.pow(0.75, 2.0); // 4.2e-17 J
                    var dissipated_ratio = 1.0 / ramp;
                    var reclaimed = ((1.0 - dissipated_ratio) * 100).toFixed(1);
                    document.getElementById('pwr7_landauer').innerText = E_landauer.toExponential(2) + " J";
                    document.getElementById('pwr7_cmos').innerText = E_cmos.toExponential(1) + " J";
                    document.getElementById('pwr7_recovered').innerText = reclaimed + "% Energy Recycled";
                    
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
    updateLab_powerengineering_1();
    updateLab_powerengineering_2();
    updateLab_powerengineering_3();
    updateLab_powerengineering_4();
    updateLab_powerengineering_5();
    updateLab_powerengineering_6();
    updateLab_powerengineering_7();
    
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
