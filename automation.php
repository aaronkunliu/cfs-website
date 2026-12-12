<?php
// CFS Automation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete engineering of industrial robotics, programmable logic control, and semiconductor factory automation: IEC 61131-3 PLCs, SCADA fieldbuses, SECS/GEM fab protocols, Automated Material Handling Systems (AMHS), and fully autonomous lights-out giga-fab operations.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/automation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automation | CFS Masterclasses">
    <meta property="og:description" content="The complete engineering of industrial robotics, programmable logic control, and semiconductor factory automation: IEC 61131-3 PLCs, SCADA fieldbuses, SECS/GEM fab protocols, Automated Material Handling Systems (AMHS), and fully autonomous lights-out giga-fab operations.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/automation.php">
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
<style id="cfs-code-pill">.module-card code,.lab-subtitle code,.level-subtitle code,.hero code,.quiz-box code{background:#1b1f1a;color:#b8e66b;border:1px solid #2e382a;border-radius:4px;padding:1px 5px;font-size:.88em;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php" style="color: #76b900; font-weight: 700;">Automation <span class="univ-badge">Active</span></a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Electromechanical Ladder Logic & PLCs to SECS/GEM Standards & Autonomous Lights-Out Fabs
    </div>
    <h1>Automation</h1>
    <p>The complete engineering of industrial robotics, programmable logic control, and semiconductor factory automation: IEC 61131-3 PLCs, SCADA fieldbuses, SECS/GEM fab protocols, Automated Material Handling Systems (AMHS), and fully autonomous lights-out giga-fab operations.</p>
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

<!-- LEVEL 1: MACHINES THAT WORK BY THEMSELVES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Machines That Work by Themselves</div>
            <div class="level-subtitle">Discover how machines wash dishes, build cars, and move wafer boxes without anyone touching them.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is Automation?</h3>
                <p>Think of a traffic light. No human stands on the corner flipping a switch every 60 seconds—a small computer does it automatically! Automation means building machines that can do repetitive, difficult, or dangerous work all on their own.</p>
                <p>In modern semiconductor factories, robots carry delicate silicon wafers across the ceiling on overhead tracks, moving millions of microchips without a single human ever touching them!</p>
                <ul>
                    <li><strong>Automation:</strong> Using technology and control systems to operate equipment with minimal human intervention.</li><li><strong>Industrial Robot:</strong> A programmable mechanical arm or vehicle designed to manipulate parts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automation Productivity} \gg \text{Manual Labor Throughput}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Sensors, Brains, and Motors</h3>
                <p>Every automated machine has three essential parts: 1) Sensors (eyes and ears that measure temperature, distance, or light), 2) A Controller (the computer brain that decides what to do), and 3) Actuators (muscles like electric motors and pistons).</p>
                <p>When a sensor detects a box arriving on a conveyor belt, the controller reads the signal and commands the motor to push the box onto the next shelf!</p>
                <ul>
                    <li><strong>Sensor:</strong> Device that converts physical properties (heat, position) into electrical signals.</li><li><strong>Actuator:</strong> Device that converts electrical signals into physical mechanical motion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sense} \longrightarrow \text{Think (Controller)} \longrightarrow \text{Act (Motor)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Why Fabs Must Be Automated</h3>
                <p>A single human skin flake or hair is thousands of times larger than a modern transistor! If a person breathed near an open wafer, millions of transistors would be ruined instantly.</p>
                <p>By keeping wafers sealed inside automated plastic boxes and moving them with ceiling robots, semiconductor cleanrooms remain 100,000 times cleaner than a hospital operating room!</p>
                <ul>
                    <li><strong>Cleanroom:</strong> A controlled environment with near-zero airborne dust particles.</li><li><strong>Yield Protection:</strong> Eliminating human contamination to ensure billions of microchips work.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Defect Rate} \propto \text{Human Footprint in Cleanroom}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Sensor-Actuator Conveyor Velocity Lab</div>
            <div class="lab-subtitle">Adjust optical sensor detection distance and conveyor motor speed to optimize automated package sorting.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Conveyor Belt Speed (m/s)</span><span class="ctrl-val" id="conv_speed_l1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="conv_speed_l1" min="0.5" max="4.0" step="0.5" value="1.5" oninput="document.getElementById('conv_speed_l1_val').innerText = this.value + ''; updateLab_automation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Optical Sensor Lead Distance (m)</span><span class="ctrl-val" id="sensor_dist_l1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="sensor_dist_l1" min="0.5" max="3.0" step="0.5" value="1.5" oninput="document.getElementById('sensor_dist_l1_val').innerText = this.value + ''; updateLab_automation_1();">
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
                <div class="ro-label">Available Decision Time</div>
                <div class="ro-val" id="reaction_time_l1">1.00 Seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Automated Sorting Outcome</div>
                <div class="ro-val" id="sort_status_l1">Safe Sort (Actuator Triggered)</div>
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
        <div class="quiz-q-wrap" id="q-automation_l1_q1">
            <div class="quiz-q-text">What are the three core functional components of an automated cyber-physical machine?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l1_q1', 0)">A) Sensors (measure physical state), Controllers (make decisions), and Actuators (produce physical motion)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q1', 1)">B) Nails, Screws, and Hammers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q1', 2)">C) Paint, Plastic, and Glass</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q1', 3)">D) Screen, Keyboard, and Mouse</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l1_q2">
            <div class="quiz-q-text">Why is robotic automation strictly required in modern semiconductor fabrication plants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l1_q2', 0)">A) Humans shed skin particles and dust that destroy nanoscale transistors, whereas robotic systems maintain pristine cleanroom standards</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q2', 1)">B) Robots work for free</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q2', 2)">C) Human hands are too hot to touch silicon</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q2', 3)">D) Semiconductor factories do not have doors</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l1_q3">
            <div class="quiz-q-text">What is an 'actuator' in an industrial automation system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l1_q3', 0)">A) A mechanism (like an electric motor, pneumatic cylinder, or solenoid) that converts control energy into physical movement</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q3', 1)">B) A sensor that detects heat</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q3', 2)">C) A software license</button>                <button class="quiz-option" onclick="checkQuiz('automation_l1_q3', 3)">D) A power cord</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Industrial Automation Certificate</h4>
            <p>Conferred for foundational competence in automated control concepts, sensor-controller-actuator loops, and cleanroom robotics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: RELAYS, SWITCHES & LADDER LOGIC -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Relays, Switches & Ladder Logic</div>
            <div class="level-subtitle">Electromechanical relays, normally-open/normally-closed contacts, Ladder Logic diagrams, and latching circuits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Electromechanical Relays</h3>
                <p>Before microprocessors existed, industrial factories were automated using Electromechanical Relays. A relay is an electrically operated switch: running a small current through a magnetic coil creates an electromagnet that physically pulls contact points closed.</p>
                <p>This allows a safe 24V signal from a push-button to switch a dangerous 480V three-phase electric motor on and off without exposing human operators to high voltage.</p>
                <ul>
                    <li><strong>Relay Coil:</strong> Electromagnet that physically pulls mechanical contact springs.</li><li><strong>Galvanic Isolation:</strong> Electrical separation between low-power control circuits and high-power industrial loads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Magnetic Force}: F \propto \frac{(N \cdot I)^2}{2 \mu_0 A}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Normally-Open (NO) and Normally-Closed (NC)</h3>
                <p>Industrial switches come in two primary configurations: Normally-Open (NO, passes current only when pushed or energized) and Normally-Closed (NC, passes current continuously until pushed).</p>
                <p>Emergency Stop (E-Stop) buttons are ALWAYS wired Normally-Closed in series. If an emergency button is slapped, OR if a wire snaps or power fails, the circuit opens immediately and shuts down all dangerous machinery safely (Fail-Safe Design).</p>
                <ul>
                    <li><strong>Normally-Open (NO):</strong> Contact is open ($0$) in resting state, closes ($1$) when actuated.</li><li><strong>Normally-Closed (NC):</strong> Contact is closed ($1$) in resting state, opens ($0$) when actuated.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fail-Safe Emergency Stop}: \text{NC Contacts Wired in Series } (S_1 \land S_2 \land \dots \land S_k)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Ladder Logic Diagrams & Seal-in Latches</h3>
                <p>Electricians designed Ladder Logic to represent relay schematics visually: two vertical power rails (Power and Ground) with horizontal 'rungs' of logic in between.</p>
                <p>Because a momentary Start button stops sending current the moment your finger leaves it, a Seal-In Latch wires an auxiliary relay contact in parallel with the Start button, keeping the motor energized until a Stop button is pressed.</p>
                <ul>
                    <li><strong>Ladder Rung:</strong> A horizontal electrical branch connecting logic contacts to an output coil.</li><li><strong>Seal-In Latch:</strong> Self-holding circuit maintaining power after a momentary push-button release.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Output} = (\text{Start} \lor \text{Output}) \land \overline{\text{Stop}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Ladder Logic Seal-In Motor Latch Lab</div>
            <div class="lab-subtitle">Simulate start/stop push-buttons and observe the seal-in contact latching the motor coil.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Start Button (Momentary NO)</span><span class="ctrl-val" id="start_btn_l2_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="start_btn_l2" min="0" max="1" step="1" value="0" oninput="document.getElementById('start_btn_l2_val').innerText = this.value + ''; updateLab_automation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stop Button (Normally Closed)</span><span class="ctrl-val" id="stop_btn_l2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="stop_btn_l2" min="0" max="1" step="1" value="1" oninput="document.getElementById('stop_btn_l2_val').innerText = this.value + ''; updateLab_automation_2();">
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
                <div class="ro-label">Motor Contactor State</div>
                <div class="ro-val" id="motor_state_l2">OFF (Coil De-energized)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Seal-In Latch State</div>
                <div class="ro-val" id="latch_status_l2">Unlatched</div>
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
        <div class="quiz-q-wrap" id="q-automation_l2_q1">
            <div class="quiz-q-text">Why are industrial Emergency Stop (E-Stop) push-buttons always wired as Normally-Closed (NC) circuits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l2_q1', 0)">A) Fail-Safe principle: if a wire breaks, becomes loose, or is cut, the circuit opens and halts machinery immediately</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q1', 1)">B) Because NC buttons are cheaper to buy</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q1', 2)">C) To make the light turn blue</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q1', 3)">D) NC buttons do not use electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l2_q2">
            <div class="quiz-q-text">What is the function of a 'Seal-In' (latching) contact in a ladder logic motor circuit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l2_q2', 0)">A) Maintains power to the motor coil after a momentary Start push-button is released</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q2', 1)">B) Seals the motor with waterproof glue</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q2', 2)">C) Measures motor temperature</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q2', 3)">D) Counts the number of revolutions</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l2_q3">
            <div class="quiz-q-text">In a ladder logic diagram, what do the two vertical outer lines represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l2_q3', 0)">A) The power rails (e.g. 24V DC and Ground, or Line and Neutral)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q3', 1)">B) The physical factory walls</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q3', 2)">C) Telephone poles</button>                <button class="quiz-option" onclick="checkQuiz('automation_l2_q3', 3)">D) Conveyor belt tracks</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Relay Logic & Industrial Schematics Specialist</h4>
            <p>Conferred for competence in electromechanical relay control, fail-safe NC emergency wiring, and ladder logic seal-in latches.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PROGRAMMABLE LOGIC CONTROLLERS (PLCS) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Programmable Logic Controllers (PLCs)</div>
            <div class="level-subtitle">IEC 61131-3 languages, deterministic PLC scan cycles, 4–20 mA analog loops, and optical isolation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The PLC Architecture & Hard Real-Time</h3>
                <p>In 1968, Dick Morley invented the Programmable Logic Controller (the Modicon 084) to replace rooms filled with thousands of mechanical relays in General Motors automotive plants.</p>
                <p>Unlike desktop PCs running Windows that can pause or freeze unexpectedly, a PLC runs a hard real-time operating system with deterministic execution: guaranteeing that inputs are scanned, logic is evaluated, and outputs are updated in exact microsecond intervals (e.g. 1–10 ms scan cycle).</p>
                <ul>
                    <li><strong>Deterministic Scan Cycle:</strong> 1) Read Inputs $\to$ 2) Execute Program Logic $\to$ 3) Write Outputs $\to$ 4) Diagnostics.</li><li><strong>Industrial Hardening:</strong> Immune to electrical noise, vibration, dust, and operating temperatures from -20°C to +70°C.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{scan}} = T_{\text{read}} + T_{\text{logic}} + T_{\text{write}} \le T_{\text{max}} \quad (\text{Bounded Determinism})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>IEC 61131-3 Programming Languages</h3>
                <p>The International Electrotechnical Commission standardized PLC programming under IEC 61131-3 into five interoperable languages.</p>
                <p>Two graphical languages: Ladder Diagram (LD) and Function Block Diagram (FBD). Two textual languages: Structured Text (ST, an Algol/Pascal-like language for complex math) and Instruction List (IL). And Sequential Function Chart (SFC) for multi-step state machine workflows.</p>
                <ul>
                    <li><strong>Structured Text (ST):</strong> High-level structured programming language for complex math and arrays.</li><li><strong>Function Block Diagram (FBD):</strong> Dataflow graphical blocks representing PID controllers, timers, and filters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IEC 61131-3} = \{\text{Ladder (LD)}, \text{Function Block (FBD)}, \text{Structured Text (ST)}, \text{SFC}, \text{IL}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Industrial I/O & 4–20 mA Current Loops</h3>
                <p>Sending analog voltage signals (e.g. 0–10V) over hundreds of meters of factory floor wire fails because wire electrical resistance drops voltage, and electromagnetic motor noise corrupts readings.</p>
                <p>Industrial automation uses 4–20 mA Current Loops: 4 mA represents zero scale (e.g. 0°C), and 20 mA represents full scale (e.g. 200°C). Current does not drop along the wire! If the wire breaks, current drops to 0 mA, immediately alerting the PLC of a wire-fault (Live Zero).</p>
                <ul>
                    <li><strong>Live Zero (4 mA):</strong> Distinguishing a true zero reading (4 mA) from a broken wire (0 mA).</li><li><strong>Optical Isolation (Optocouplers):</strong> Protecting sensitive PLC silicon using LED-photodiode light links.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(x) = 4\text{ mA} + \left(\frac{x - x_{\min}}{x_{\max} - x_{\min}}\right) \times 16\text{ mA}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">4-20 mA Current Loop Sensor Scaling Lab</div>
            <div class="lab-subtitle">Calculate physical process variable and detect line faults across a 4-20 mA temperature transducer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transducer Current (mA)</span><span class="ctrl-val" id="loop_ma_l3_val">12.0</span></div>
                    <input type="range" class="ctrl-slider" id="loop_ma_l3" min="0.0" max="22.0" step="0.5" value="12.0" oninput="document.getElementById('loop_ma_l3_val').innerText = this.value + ''; updateLab_automation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Full Scale Range (0 to Max °C)</span><span class="ctrl-val" id="max_temp_l3_val">200</span></div>
                    <input type="range" class="ctrl-slider" id="max_temp_l3" min="100" max="500" step="50" value="200" oninput="document.getElementById('max_temp_l3_val').innerText = this.value + ''; updateLab_automation_3();">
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
                <div class="ro-label">Measured Temperature (°C)</div>
                <div class="ro-val" id="proc_var_l3">100.0 °C (50% Span)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Loop Integrity State</div>
                <div class="ro-val" id="loop_status_l3">Normal Linear Operation</div>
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
        <div class="quiz-q-wrap" id="q-automation_l3_q1">
            <div class="quiz-q-text">Why is 4–20 mA current signaling preferred over 0–10V voltage signaling for long industrial sensor runs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l3_q1', 0)">A) Current is immune to line resistance voltage drops, and the 4 mA 'live zero' allows the PLC to detect broken wires instantly</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q1', 1)">B) Current travels at the speed of light while voltage does not</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q1', 2)">C) Current is completely silent</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q1', 3)">D) 4-20 mA was mandated by the railway authority</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l3_q2">
            <div class="quiz-q-text">What are the four phases of a standard deterministic PLC scan cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l3_q2', 0)">A) 1) Read Physical Inputs, 2) Execute Program Logic, 3) Write Physical Outputs, 4) Housekeeping Diagnostics</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q2', 1)">B) 1) Download, 2) Compile, 3) Link, 4) Run</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q2', 2)">C) 1) Turn on, 2) Wait, 3) Beep, 4) Turn off</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q2', 3)">D) 1) Heat, 2) Cool, 3) Pressurize, 4) Vent</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l3_q3">
            <div class="quiz-q-text">Which IEC 61131-3 language is a textual high-level programming language similar to Pascal or Ada?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l3_q3', 0)">A) Structured Text (ST)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q3', 1)">B) Ladder Diagram (LD)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q3', 2)">C) Instruction List (IL)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l3_q3', 3)">D) Function Block Diagram (FBD)</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Programmable Logic Controller (PLC) Engineer</h4>
            <p>Conferred for mastery of deterministic PLC scan cycles, IEC 61131-3 programming languages, and 4–20 mA industrial telemetry loops.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SCADA & INDUSTRIAL FIELDBUS PROTOCOLS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">SCADA & Industrial Fieldbus Protocols</div>
            <div class="level-subtitle">Modbus TCP, Profinet, EtherCAT real-time Ethernet, SCADA telemetry alarms, and OPC-UA semantic interoperability.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Modbus TCP & Register Mapping</h3>
                <p>Developed in 1979 by Modicon, Modbus remains the most widely deployed industrial protocol in existence. Modbus TCP encapsulates Modbus frames inside standard TCP/IP port 502 packets.</p>
                <p>Data is organized into four memory tables: Discrete Inputs (1-bit read-only), Coils (1-bit read/write), Input Registers (16-bit read-only integers), and Holding Registers (16-bit read/write integers). Master clients poll slave devices using standard function codes.</p>
                <ul>
                    <li><strong>Holding Registers (40001+):</strong> 16-bit words used for setpoints, sensor readings, and PID gains.</li><li><strong>Function Codes:</strong> FC03 (Read Holding Registers), FC06 (Write Single Register), FC16 (Write Multiple).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Modbus Frame} = [\text{TransactionID} \mid \text{ProtocolID} \mid \text{Length} \mid \text{UnitID} \mid \text{FunctionCode} \mid \text{Data}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Real-Time Industrial Ethernet: EtherCAT & Profinet</h3>
                <p>Standard office Ethernet is non-deterministic: CSMA/CD packet collisions and switch buffering introduce milliseconds of unpredictable jitter, making it impossible to synchronize 100 motion axes on a robotics line.</p>
                <p>EtherCAT (Ethernet for Control Automation Technology) achieves sub-microsecond synchronization. A single Ethernet frame passes through all nodes on the ring: each slave reads its incoming data and inserts its output data 'on the fly' within nanoseconds as the frame flies through the hardware chip!</p>
                <ul>
                    <li><strong>Processing on the Fly:</strong> Slave controllers extract and insert data without buffering the frame.</li><li><strong>Distributed Clocks:</strong> Synchronizing motion servo drives to $&lt;100 \text{ nanoseconds}$ jitter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{jitter}}(\text{EtherCAT}) < 100\text{ ns}, \quad \text{Update Rate} = 10,000 \text{ Cycles/sec (100 }\mu\text{s)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>OPC Unified Architecture (OPC-UA)</h3>
                <p>Modbus and fieldbuses only transmit raw numbers without meaning: register 40001 is just the integer <code>1250</code>. Does that mean 12.50 Volts, 125.0 RPM, or an error code?</p>
                <p>OPC-UA (Open Platform Communications Unified Architecture) provides semantic object models. A sensor exposes a rich object node containing value (<code>12.50</code>), engineering units (<code>bar</code>), timestamp, calibration limits, and cryptographic certificate authentication.</p>
                <ul>
                    <li><strong>Semantic Information Model:</strong> Self-describing data nodes with units and metadata.</li><li><strong>Cross-Platform Security:</strong> Built-in TLS encryption and X.509 certificate authentication.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Node} = \langle \text{NodeId: 'Pressure\_01'}, \ \text{Value: 14.2}, \ \text{Units: 'bar'}, \ \text{Quality: 'GOOD'} \rangle$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Modbus TCP Register Polling & Packet Decode Lab</div>
            <div class="lab-subtitle">Simulate Modbus TCP Function Code 03 polling of 16-bit holding registers across industrial devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Holding Register Address (40001+)</span><span class="ctrl-val" id="reg_addr_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="reg_addr_l4" min="1" max="20" step="1" value="5" oninput="document.getElementById('reg_addr_l4_val').innerText = this.value + ''; updateLab_automation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Raw 16-bit Integer Value</span><span class="ctrl-val" id="reg_val_l4_val">18500</span></div>
                    <input type="range" class="ctrl-slider" id="reg_val_l4" min="0" max="65535" step="1000" value="18500" oninput="document.getElementById('reg_val_l4_val').innerText = this.value + ''; updateLab_automation_4();">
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
                <div class="ro-label">Constructed Modbus PDU</div>
                <div class="ro-val" id="pdu_hex_l4">03 00 04 00 01 (FC03 Read Reg 5)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Decoded Engineering Telemetry</div>
                <div class="ro-val" id="scaled_val_l4">185.0 °C (Scaled 0.01x)</div>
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
        <div class="quiz-q-wrap" id="q-automation_l4_q1">
            <div class="quiz-q-text">How does EtherCAT achieve sub-microsecond synchronization across industrial robotic motion axes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l4_q1', 0)">A) Slave nodes read input data and write output data 'on the fly' as the Ethernet frame passes through without buffering</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q1', 1)">B) It uses fiber optic cables made of pure diamond</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q1', 2)">C) It runs at 1,000 GHz clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q1', 3)">D) It eliminates the need for network packets</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l4_q2">
            <div class="quiz-q-text">What fundamental advantage does OPC-UA provide over legacy protocols like Modbus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l4_q2', 0)">A) Provides rich semantic object models with engineering units, metadata, and built-in TLS security rather than raw untyped register numbers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q2', 1)">B) OPC-UA requires zero network cables</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q2', 2)">C) OPC-UA only works on Windows 95</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q2', 3)">D) OPC-UA deletes databases automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l4_q3">
            <div class="quiz-q-text">In Modbus protocol architecture, which table stores 16-bit read/write integer registers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l4_q3', 0)">A) Holding Registers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q3', 1)">B) Coils</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q3', 2)">C) Discrete Inputs</button>                <button class="quiz-option" onclick="checkQuiz('automation_l4_q3', 3)">D) Read-Only Inputs</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Industrial Fieldbus & SCADA Systems Architect</h4>
            <p>Conferred for expertise in Modbus TCP protocols, EtherCAT real-time on-the-fly packet processing, and OPC-UA semantic security architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SEMICONDUCTOR FAB AUTOMATION: SECS/GEM -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Semiconductor Fab Automation: SECS/GEM</div>
            <div class="level-subtitle">SEMI E5 (SECS-II), SEMI E30 (GEM), SEMI E37 (HSMS), equipment recipe dispatching, and wafer lot tracking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The SECS/GEM Communication Standards</h3>
                <p>A modern 300mm wafer fab contains thousands of multimillion-dollar tools from different vendors (ASML lithography, Lam plasma etchers, Applied Materials CVD). To orchestrate them under a single factory system, the industry created SEMI standards.</p>
                <p>SEMI E37 (HSMS) provides high-speed TCP/IP transport. SEMI E5 (SECS-II) defines the standardized message catalog of streams and functions. SEMI E30 (GEM) establishes universal equipment behavior: state machines, alarms, recipe downloads, and event collection.</p>
                <ul>
                    <li><strong>HSMS (High-Speed SECS Message Services):</strong> TCP/IP socket transport replacing legacy serial lines.</li><li><strong>GEM (Generic Equipment Model):</strong> Universal state machine standard implemented by all semiconductor tools.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fab Protocol Stack} = \text{TCP/IP} \xrightarrow{\text{SEMI E37 (HSMS)}} \text{SEMI E5 (SECS-II)} \xrightarrow{\text{SEMI E30 (GEM)}} \text{MES}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>SECS-II Message Structure: Streams and Functions</h3>
                <p>SECS-II messages are organized into Streams ($S$) representing functional domains and Functions ($F$) representing specific transactions. Stream 1 is Equipment Status, Stream 2 is Equipment Control, Stream 7 is Process Recipe Management.</p>
                <p>An odd function number represents a request (e.g. $S7F1$: Process Program Load Inquire), and the next even number represents the reply ($S7F2$: Process Program Load Grant). Data items are encoded in structured hierarchical lists (L), ASCII strings (A), and binary integers (U4).</p>
                <ul>
                    <li><strong>$S1F13 / S1F14$:</strong> Establish Communications Request and Acknowledge.</li><li><strong>$S7F3 / S7F4$:</strong> Process Program (Recipe) Send and Acknowledge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SECS-II Message}: S_x F_y \quad (\text{Stream } x, \text{ Function } y, \text{ Direction: W-Bit Set for Reply Required})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Automated Recipe Management & Verification</h3>
                <p>If an etch tool runs a 5nm gate recipe with a 10-millisecond timing error, an entire $500,000 wafer lot is permanently ruined. Fab automation enforces Automated Recipe Management (RMS).</p>
                <p>Before a tool processes a wafer cassette, the Manufacturing Execution System (MES) queries the tool ($S7F19$), downloads the exact validated recipe body ($S7F3$), verifies its cryptographic checksum against the engineering database, and locks recipe editing at the equipment console.</p>
                <ul>
                    <li><strong>Recipe Parameter Verification (RPV):</strong> Golden parameter matching before processing begins.</li><li><strong>Carrier ID Verification:</strong> Barcode/RFID verification ensuring correct wafers match the recipe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Authorize Processing} \iff \text{Checksum}(\text{ToolRecipe}) == \text{Checksum}(\text{GoldenMESRecipe})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">SECS-II / GEM Message Handshake Simulator</div>
            <div class="lab-subtitle">Simulate SECS-II Stream 7 Recipe Download transactions between MES host and lithography tool.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Recipe File Size (KB)</span><span class="ctrl-val" id="recipe_size_l5_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="recipe_size_l5" min="10" max="200" step="10" value="50" oninput="document.getElementById('recipe_size_l5_val').innerText = this.value + ''; updateLab_automation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wait Bit (W-Bit) Set</span><span class="ctrl-val" id="wbit_mode_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="wbit_mode_l5" min="0" max="1" step="1" value="1" oninput="document.getElementById('wbit_mode_l5_val').innerText = this.value + ''; updateLab_automation_5();">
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
                <div class="ro-label">Dispatched SECS-II Message</div>
                <div class="ro-val" id="sec_msg_l5">S7F3 W (Process Program Send)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Tool Reply Transaction</div>
                <div class="ro-val" id="ack_res_l5">S7F4 ACKC7=0 (Recipe Accepted & Checksum Verified)</div>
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
        <div class="quiz-q-wrap" id="q-automation_l5_q1">
            <div class="quiz-q-text">What does SEMI standard E30 (GEM) establish in semiconductor fabrication plants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l5_q1', 0)">A) The universal Generic Equipment Model defining state machines, alarms, recipe downloads, and event reporting for all tools</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q1', 1)">B) The recipe for silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q1', 2)">C) The architectural blueprint for cleanroom buildings</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q1', 3)">D) The salary scale for technicians</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l5_q2">
            <div class="quiz-q-text">In SECS-II protocol nomenclature, what does message $S7F3$ represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l5_q2', 0)">A) Stream 7 (Process Program Management), Function 3 (Process Program Send)</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q2', 1)">B) Stream 3, Function 7</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q2', 2)">C) Sensor 7, Failure 3</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q2', 3)">D) Stage 7, Fan 3</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l5_q3">
            <div class="quiz-q-text">What is the role of the 'W-bit' (Wait bit) in a SECS-II message header?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l5_q3', 0)">A) Indicates that the sender expects a corresponding reply message from the receiver</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q3', 1)">B) Tells the tool to wait 10 seconds before running</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q3', 2)">C) Marks the message as a warning</button>                <button class="quiz-option" onclick="checkQuiz('automation_l5_q3', 3)">D) Indicates that the wafer is wet</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: SECS/GEM & Fab Automation Standards Specialist</h4>
            <p>Conferred for mastery of SEMI E5/E30/E37 standards, SECS-II message stream architectures, and automated recipe verification protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AUTOMATED MATERIAL HANDLING SYSTEMS (AMHS) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Automated Material Handling Systems (AMHS)</div>
            <div class="level-subtitle">Overhead Hoist Transport (OHT), 300mm FOUP routing, SEMI E84 optical handoff, and dynamic fab vehicle dispatching.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>300mm FOUPs & Overhead Hoist Transport (OHT)</h3>
                <p>In advanced 300mm wafer fabs, silicon wafers never touch cleanroom air: they travel sealed inside Front Opening Unified Pods (FOUPs)—airtight polycarbonate containers holding 25 wafers under nitrogen purges.</p>
                <p>A massive overhead monorail grid suspended from the ceiling spans miles of factory floor. Hundreds of autonomous Overhead Hoist Transport (OHT) vehicles cruise at speeds up to 5 m/s, transporting FOUPs directly to machine load ports without human hands.</p>
                <ul>
                    <li><strong>FOUP (Front Opening Unified Pod):</strong> Sealed micro-environment container carrying 25 300mm wafers.</li><li><strong>OHT Monorail Grid:</strong> Suspended ceiling track network routing automated transport vehicles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fab Fleet Throughput} = \frac{N_{\text{OHT}} \times v_{\text{avg}}}{\text{Mean Delivery Distance}} \quad (\text{Moves / Hour})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>SEMI E84 Optical Carrier Handoff</h3>
                <p>When an OHT vehicle arrives above an equipment load port, lowering a 10 kg FOUP by motorized hoist cable requires extreme precision: a mechanical collision could shatter 25 wafers worth $1,000,000.</p>
                <p>SEMI E84 defines an optical infrared handshake protocol between the active vehicle and passive load port. Signals (VALID, CS_0, TR_REQ, BUSY, COMPT) transition in a fail-safe optical sequence, ensuring the load port is open and stationary before lowering commences.</p>
                <ul>
                    <li><strong>Optical Infrared Transceivers:</strong> Wireless optical communication immune to radio interference.</li><li><strong>Interlock Handshake:</strong> Mechanically preventing hoist descent unless load port clamp is unlocked.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{E84 Sequence: } \text{VALID} \to \text{CS\_0} \to \text{TR\_REQ} \to \text{BUSY (Hoist Moving)} \to \text{COMPT}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Dynamic Fleet Dispatching & Deadlock Avoidance</h3>
                <p>With 500 OHT vehicles traveling on shared single-lane monorail tracks, track congestion and Deadlocks (gridlocks where vehicles block each other in circular dependency loops) can freeze entire fab operations.</p>
                <p>Dynamic AMHS dispatchers solve this using Banker's Algorithm and multi-agent $A^*$ pathfinding with time-space reservations. Vehicles dynamically reroute around congested bays, optimizing delivery times and prioritizing hot-lot wafers.</p>
                <ul>
                    <li><strong>Time-Space Reservation:</strong> Reserving track segments in 4D space-time to prevent collisions.</li><li><strong>Deadlock Prevention:</strong> Enforcing strict one-way track topologies and escape loop buffers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Path}^* = \arg\min_{\text{Path}} \left[ \text{Distance} + \sum_{\text{segments}} \text{CongestionPenalty}(t) \right]$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">SEMI E84 Optical Handoff Timing Lab</div>
            <div class="lab-subtitle">Simulate the optical handshake states during automated OHT FOUP lowering onto an equipment load port.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hoist Descent Speed (cm/s)</span><span class="ctrl-val" id="hoist_speed_l6_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="hoist_speed_l6" min="10" max="50" step="5" value="25" oninput="document.getElementById('hoist_speed_l6_val').innerText = this.value + ''; updateLab_automation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Load Port Clamping Verified</span><span class="ctrl-val" id="interlock_ok_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="interlock_ok_l6" min="0" max="1" step="1" value="1" oninput="document.getElementById('interlock_ok_l6_val').innerText = this.value + ''; updateLab_automation_6();">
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
                <div class="ro-label">E84 Optical Handshake State</div>
                <div class="ro-val" id="e84_state_l6">BUSY (Lowering Active)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Carrier Placement Result</div>
                <div class="ro-val" id="handoff_res_l6">SUCCESS: FOUP Docked (COMPT Asserted)</div>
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
        <div class="quiz-q-wrap" id="q-automation_l6_q1">
            <div class="quiz-q-text">What is a FOUP (Front Opening Unified Pod) in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l6_q1', 0)">A) A sealed micro-environment container carrying 25 300mm wafers under controlled nitrogen atmosphere</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q1', 1)">B) A type of computer screen</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q1', 2)">C) An employee uniform</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q1', 3)">D) A chemical cleaning spray</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l6_q2">
            <div class="quiz-q-text">What does SEMI standard E84 define in fab automation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l6_q2', 0)">A) The optical infrared handshake protocol between Overhead Hoist Transport vehicles and equipment load ports for safe carrier transfer</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q2', 1)">B) The thickness of silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q2', 2)">C) The speed limit on factory roads</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q2', 3)">D) The color of cleanroom lighting</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l6_q3">
            <div class="quiz-q-text">Why must AMHS dispatching algorithms actively enforce deadlock avoidance on overhead monorails?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l6_q3', 0)">A) To prevent circular dependency gridlocks where multiple vehicles block each other on single-lane tracks, paralyzing fab operations</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q3', 1)">B) To make the vehicles run quietly</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q3', 2)">C) To save battery power</button>                <button class="quiz-option" onclick="checkQuiz('automation_l6_q3', 3)">D) To prevent cars from honking</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automated Material Handling Systems (AMHS) Specialist</h4>
            <p>Conferred for advanced research mastery of 300mm FOUP logistics, Overhead Hoist Transport (OHT) routing, SEMI E84 optical protocols, and deadlock-free fleet dispatching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS LIGHTS-OUT GIGA-FABS & DIGITAL TWINS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Autonomous Lights-Out Giga-Fabs & Digital Twins</div>
            <div class="level-subtitle">Zero-human cleanroom operation, Cyber-Physical Digital Twins, Reinforcement Learning wafer dispatching, and predictive maintenance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Lights-Out Semiconductor Giga-Fab</h3>
                <p>The pinnacle of industrial automation is the Lights-Out Giga-Fab: a $20 billion semiconductor facility that operates 24 hours a day, 365 days a year with ZERO humans inside the cleanroom ballroom.</p>
                <p>Wafers, reticles, and replacement parts are delivered, inspected, and processed entirely by coordinated fleets of ceiling OHTs, autonomous mobile robots (AMRs), and robotic loadport manipulators under centralized artificial intelligence control.</p>
                <ul>
                    <li><strong>Zero-Human Ballroom:</strong> Cleanroom air quality achieves Class 0.1, driving transistor yield to physical limits.</li><li><strong>Perpetual Continuous Operation:</strong> Eliminating shift changes, ergonomic breaks, and human error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lights-Out Efficiency} \implies \text{Availability} > 99.8\%, \quad \text{Defect Density } D_0 \to 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Cyber-Physical Digital Twins</h3>
                <p>A semiconductor giga-fab is the most complex logistics system on Earth, with 100,000 active wafers undergoing 1,500 distinct process steps over a 3-month cycle. Trying an untested dispatch rule in a real fab can cause catastrophic bottlenecks costing tens of millions of dollars.</p>
                <p>A Cyber-Physical Digital Twin runs in real-time synchronization with the physical factory. Using discrete-event physics simulation and streaming telemetry, the twin predicts queue build-ups 48 hours in advance and stress-tests optimization policies in software before deployment.</p>
                <ul>
                    <li><strong>Discrete-Event Simulation:</strong> Clock-tick modeling of all tools, queues, and vehicle paths.</li><li><strong>Predictive Horizon:</strong> Forecasting WIP (Work In Progress) bottlenecks 48 hours ahead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DigitalTwin}(t + \Delta t) = \mathcal{F}(\text{PhysicalState}(t), \text{TelemetryStream}, \text{DispatchRules})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>AI Dispatching & Predictive Tool Maintenance (PdM)</h3>
                <p>Traditional fab dispatching used static heuristic rules (e.g. Earliest Due Date, FIFO). Advanced giga-fabs deploy deep Reinforcement Learning dispatchers that dynamically balance machine utilization, reticle availability, and wafer delivery deadlines across 10,000 concurrent choices.</p>
                <p>Predictive Maintenance (PdM) algorithms analyze vibration FFT spectrums, plasma optical emission spectrometer (OES) signatures, and vacuum pump motor currents, predicting component failure days before it occurs and scheduling automatic maintenance during idle tool gaps.</p>
                <ul>
                    <li><strong>Deep RL Dispatching:</strong> Maximizing overall fab move rate while minimizing wafer cycle time variance.</li><li><strong>OES Plasma Diagnostics:</strong> Detecting etch chamber wall polymer buildup before wafer defectivity rises.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PdM Trigger} \iff \mathbb{P}(\text{Tool Failure in } [t, t + 48\text{h}]) \ge \tau \implies \text{AutoSchedule}(\text{Maintenance})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Giga-Fab AI Dispatcher Throughput Simulator</div>
            <div class="lab-subtitle">Simulate monthly wafer output and cycle time reduction comparing static FIFO rules to Deep RL AI fab dispatching.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fab Wafer Starts / Month (k)</span><span class="ctrl-val" id="wafers_month_l7_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="wafers_month_l7" min="20" max="150" step="10" value="80" oninput="document.getElementById('wafers_month_l7_val').innerText = this.value + ''; updateLab_automation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Deep RL Autonomous Dispatcher</span><span class="ctrl-val" id="ai_dispatch_l7_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="ai_dispatch_l7" min="0" max="1" step="1" value="1" oninput="document.getElementById('ai_dispatch_l7_val').innerText = this.value + ''; updateLab_automation_7();">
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
                <div class="ro-label">Monthly Fab Output Value</div>
                <div class="ro-val" id="fab_revenue_l7">$640,000,000 / Month</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Wafer Turnaround Cycle Time</div>
                <div class="ro-val" id="cycle_time_l7">58 Days (18 Days Saved via AI)</div>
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
        <div class="quiz-q-wrap" id="q-automation_l7_q1">
            <div class="quiz-q-text">What defines a 'Lights-Out' semiconductor giga-fab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l7_q1', 0)">A) A facility operated 100% autonomously by robotic AMHS systems and centralized AI dispatching with zero humans inside the cleanroom ballroom</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q1', 1)">B) A factory that turns off all lights at night to save electricity</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q1', 2)">C) A factory that suffered a blackout</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q1', 3)">D) A facility where workers wear night-vision goggles</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l7_q2">
            <div class="quiz-q-text">What is the primary role of a Cyber-Physical Digital Twin in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l7_q2', 0)">A) Runs an exact real-time software simulation of the physical factory to forecast bottlenecks and test dispatch rules safely before execution</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q2', 1)">B) Copies files between two computers</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q2', 2)">C) Prints 3D models of microchips</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q2', 3)">D) Takes photographs of employees</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automation_l7_q3">
            <div class="quiz-q-text">How does Predictive Maintenance (PdM) prevent catastrophic scrap in semiconductor fabs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automation_l7_q3', 0)">A) Monitors sensor telemetry (plasma spectrums, vibration, current) to predict component failure before it occurs, scheduling maintenance during idle windows</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q3', 1)">B) Replaces all machines every 30 days</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q3', 2)">C) Waits until a tool breaks and ruins wafers before fixing it</button>                <button class="quiz-option" onclick="checkQuiz('automation_l7_q3', 3)">D) Asks operators how the machine feels</button>
            </div>
            <div class="quiz-explanation" id="exp-automation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Industrial Automation & Cyber-Physical Systems Fellow</h4>
            <p>Conferred for lifetime visionary leadership in industrial automation: from electromechanical relay logic and IEC 61131-3 PLCs to SECS/GEM standards, 300mm AMHS robotics, and autonomous lights-out giga-fab digital twins.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaut7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Industrial Automation & Cyber-Physical Systems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUT-L1-00000000-VERIFIED</div>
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
    "automation_l1_q1": {
        "correct": 0,
        "exp": "Automated systems operate on a closed loop of sensing physical parameters, computing control decisions, and driving actuators."
    },
    "automation_l1_q2": {
        "correct": 0,
        "exp": "Microscopic human skin flakes and particles contaminate nanoscale wafer surfaces; automated transport ensures cleanroom purity."
    },
    "automation_l1_q3": {
        "correct": 0,
        "exp": "Actuators are the muscles of automation, turning electrical, hydraulic, or pneumatic commands into physical mechanical motion."
    },
    "automation_l2_q1": {
        "correct": 0,
        "exp": "The fail-safe principle ensures that any broken wire, power loss, or button depression opens the circuit, immediately de-energizing actuators."
    },
    "automation_l2_q2": {
        "correct": 0,
        "exp": "A seal-in latch places an auxiliary contact in parallel with the start button, keeping the circuit closed until an unlatch (stop) event occurs."
    },
    "automation_l2_q3": {
        "correct": 0,
        "exp": "The vertical rails represent the power supply rails between which horizontal logic rungs draw current when contact conditions are satisfied."
    },
    "automation_l3_q1": {
        "correct": 0,
        "exp": "Current loops maintain identical current along long wires regardless of line resistance, and current dropping below 4 mA signals an open-circuit fault."
    },
    "automation_l3_q2": {
        "correct": 0,
        "exp": "A PLC executes a cyclic scan: latching inputs into memory, evaluating logic, updating outputs, and performing self-diagnostics."
    },
    "automation_l3_q3": {
        "correct": 0,
        "exp": "Structured Text (ST) is the IEC 61131-3 high-level structured textual language supporting loops, if-then conditionals, and complex math."
    },
    "automation_l4_q1": {
        "correct": 0,
        "exp": "EtherCAT hardware processes packets on the fly: each slave extracts its command and inserts telemetry within nanoseconds as the frame traverses the ring."
    },
    "automation_l4_q2": {
        "correct": 0,
        "exp": "OPC-UA is a modern semantic architecture that encapsulates data types, engineering units, quality flags, and end-to-end encryption."
    },
    "automation_l4_q3": {
        "correct": 0,
        "exp": "Holding Registers (conventionally 40001+) store 16-bit read/write words, used for setpoints, parameters, and analog measurements."
    },
    "automation_l5_q1": {
        "correct": 0,
        "exp": "GEM establishes a standard communication behavior and state model for all semiconductor manufacturing equipment regardless of vendor."
    },
    "automation_l5_q2": {
        "correct": 0,
        "exp": "Stream 7 governs recipe management; Function 3 transfers the binary or formatted recipe body from host to equipment."
    },
    "automation_l5_q3": {
        "correct": 0,
        "exp": "Setting the W-bit to 1 indicates that a reply transaction ($S_x F_{y+1}$) is mandatory; W=0 indicates no reply is expected."
    },
    "automation_l6_q1": {
        "correct": 0,
        "exp": "FOUPs protect 300mm wafers from cleanroom ambient contamination, maintaining isolated micro-environments during transit."
    },
    "automation_l6_q2": {
        "correct": 0,
        "exp": "SEMI E84 specifies the fail-safe optical handshake signals ensuring load ports and automated hoists synchronize during mechanical handoffs."
    },
    "automation_l6_q3": {
        "correct": 0,
        "exp": "Monorail networks are closed single-lane systems; without deadlock prevention, circular blockages freeze vehicle movement across the factory."
    },
    "automation_l7_q1": {
        "correct": 0,
        "exp": "A lights-out fab operates with total mechanical and software autonomy, eliminating human presence inside the cleanroom to achieve ultimate yield."
    },
    "automation_l7_q2": {
        "correct": 0,
        "exp": "Digital twins mirror physical factory state, running predictive simulations to optimize WIP movement and prevent catastrophic bottlenecks."
    },
    "automation_l7_q3": {
        "correct": 0,
        "exp": "PdM analyzes high-speed telemetry to detect pre-failure signatures, repairing tools during scheduled lulls before wafers are damaged."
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
        "title": "Junior Industrial Automation Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in automated control concepts, sensor-controller-actuator loops, and cleanroom robotics."
    },
    "2": {
        "title": "Relay Logic & Industrial Schematics Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in electromechanical relay control, fail-safe NC emergency wiring, and ladder logic seal-in latches."
    },
    "3": {
        "title": "Programmable Logic Controller (PLC) Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of deterministic PLC scan cycles, IEC 61131-3 programming languages, and 4\u201320 mA industrial telemetry loops."
    },
    "4": {
        "title": "Industrial Fieldbus & SCADA Systems Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in Modbus TCP protocols, EtherCAT real-time on-the-fly packet processing, and OPC-UA semantic security architectures."
    },
    "5": {
        "title": "SECS/GEM & Fab Automation Standards Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of SEMI E5/E30/E37 standards, SECS-II message stream architectures, and automated recipe verification protocols."
    },
    "6": {
        "title": "Automated Material Handling Systems (AMHS) Specialist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of 300mm FOUP logistics, Overhead Hoist Transport (OHT) routing, SEMI E84 optical protocols, and deadlock-free fleet dispatching."
    },
    "7": {
        "title": "Distinguished Industrial Automation & Cyber-Physical Systems Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in industrial automation: from electromechanical relay logic and IEC 61131-3 PLCs to SECS/GEM standards, 300mm AMHS robotics, and autonomous lights-out giga-fab digital twins."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsaut' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_automation_1() {

                        const speed = parseFloat(document.getElementById('conv_speed_l1').value);
                        const dist = parseFloat(document.getElementById('sensor_dist_l1').value);
                        const time = (dist / speed).toFixed(2);
                        let status = 'Safe Sort (Actuator Triggered)';
                        if (time < 0.5) status = 'JAM HAZARD: Conveyor moving too fast for actuator!';
                        document.getElementById('reaction_time_l1').textContent = time + ' Seconds';
                        document.getElementById('sort_status_l1').textContent = status;
                    
}
function updateLab_automation_2() {

                        const start = parseFloat(document.getElementById('start_btn_l2').value);
                        const stop = parseFloat(document.getElementById('stop_btn_l2').value);
                        // Stop is NC (1 when normal, 0 when pushed)
                        let motor = 'OFF (Coil De-energized)';
                        let latch = 'Unlatched';
                        if (stop === 0) {
                            motor = 'EMERGENCY STOP (Power Cut)';
                            latch = 'Broken by NC Stop Contact';
                        } else if (start === 1) {
                            motor = 'RUNNING (Motor Energized)';
                            latch = 'Actively Latched via Auxiliary Contact';
                        }
                        document.getElementById('motor_state_l2').textContent = motor;
                        document.getElementById('latch_status_l2').textContent = latch;
                    
}
function updateLab_automation_3() {

                        const ma = parseFloat(document.getElementById('loop_ma_l3').value);
                        const max_t = parseFloat(document.getElementById('max_temp_l3').value);
                        let val = '';
                        let status = '';
                        if (ma < 3.5) {
                            val = 'FAULT';
                            status = 'BROKEN WIRE DETECTED (Current < 3.5 mA)!';
                        } else if (ma > 20.5) {
                            val = 'OVER-RANGE';
                            status = 'SENSOR SATURATION (> 20.5 mA)';
                        } else {
                            const pct = (ma - 4.0) / 16.0;
                            const t = (pct * max_t).toFixed(1);
                            val = t + ' °C (' + (pct * 100).toFixed(0) + '% Span)';
                            status = 'Normal Linear Operation';
                        }
                        document.getElementById('proc_var_l3').textContent = val;
                        document.getElementById('loop_status_l3').textContent = status;
                    
}
function updateLab_automation_4() {

                        const addr = parseFloat(document.getElementById('reg_addr_l4').value);
                        const val = parseFloat(document.getElementById('reg_val_l4').value);
                        const hex_addr = (addr - 1).toString(16).padStart(4, '0');
                        const pdu = '03 ' + hex_addr.substring(0, 2) + ' ' + hex_addr.substring(2) + ' 00 01';
                        const scaled = (val * 0.01).toFixed(1) + ' °C (Scaled 0.01x)';
                        document.getElementById('pdu_hex_l4').textContent = pdu.toUpperCase() + ' (FC03 Read Reg ' + addr + ')';
                        document.getElementById('scaled_val_l4').textContent = scaled;
                    
}
function updateLab_automation_5() {

                        const size = parseFloat(document.getElementById('recipe_size_l5').value);
                        const w = parseFloat(document.getElementById('wbit_mode_l5').value);
                        const w_str = w === 1 ? ' W (Reply Expected)' : ' (No Reply)';
                        const ack = w === 1 ? 'S7F4 ACKC7=0 (Recipe ' + size + 'KB Accepted & Verified)' : 'None (One-Way Fire & Forget)';
                        document.getElementById('sec_msg_l5').textContent = 'S7F3' + w_str;
                        document.getElementById('ack_res_l5').textContent = ack;
                    
}
function updateLab_automation_6() {

                        const speed = parseFloat(document.getElementById('hoist_speed_l6').value);
                        const ok = parseFloat(document.getElementById('interlock_ok_l6').value);
                        let state = '';
                        let res = '';
                        if (ok === 0) {
                            state = 'E84 INTERLOCK FAULT (CS_0 Deasserted)';
                            res = 'ABORT: Port Not Ready! Hoist Locked in Park.';
                        } else {
                            const sec = (100 / speed).toFixed(1);
                            state = 'BUSY (Descent Duration: ' + sec + 's)';
                            res = 'SUCCESS: FOUP Docked in ' + sec + 's (COMPT Asserted)';
                        }
                        document.getElementById('e84_state_l6').textContent = state;
                        document.getElementById('handoff_res_l6').textContent = res;
                    
}
function updateLab_automation_7() {

                        const w = parseFloat(document.getElementById('wafers_month_l7').value);
                        const ai = parseFloat(document.getElementById('ai_dispatch_l7').value);
                        // $8000 per finished wafer
                        const rev = (w * 1000 * 8000);
                        const rev_str = '$' + (rev / 1e6).toFixed(0) + ',000,000 / Month';
                        let time = '';
                        if (ai === 1) {
                            time = '58 Days (18 Days Saved via Deep RL Dispatch)';
                        } else {
                            time = '76 Days (Baseline Static Heuristic)';
                        }
                        document.getElementById('fab_revenue_l7').textContent = rev_str;
                        document.getElementById('cycle_time_l7').textContent = time;
                    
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
    updateLab_automation_1();
    updateLab_automation_2();
    updateLab_automation_3();
    updateLab_automation_4();
    updateLab_automation_5();
    updateLab_automation_6();
    updateLab_automation_7();
    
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
