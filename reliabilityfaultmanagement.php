<?php
// CFS Reliability and Fault Management
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Reliability and Fault Management | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Reliability and Fault Management: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass in operating system resilience and fault tolerance: machine check exceptions (MCE), hardware watchdogs, kernel panics and oops analysis, kdump and crash dumps, heartbeat protocols, failover clustering, RAID and ZFS scrubbing, fault isolation, microreboots, checkpoint-restart, chaos engineering, and autonomous self-healing kernels.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/reliabilityfaultmanagement.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Reliability and Fault Management | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass in operating system resilience and fault tolerance: machine check exceptions (MCE), hardware watchdogs, kernel panics and oops analysis, kdump and crash dumps, heartbeat protocols, failover clustering, RAID and ZFS scrubbing, fault isolation, microreboots, checkpoint-restart, chaos engineering, and autonomous self-healing kernels.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/reliabilityfaultmanagement.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=3">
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
</style><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/reliabilityfaultmanagement.php" style="color: #76b900; font-weight: 700;">Reliability and Fault Management <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Kernel Panics & Oops to Watchdogs, Heartbeats, MTTF/MTBF, Chaos Engineering & Microreboots
    </div>
    <h1>Reliability and Fault Management</h1>
    <p>The definitive masterclass in operating system resilience and fault tolerance: machine check exceptions (MCE), hardware watchdogs, kernel panics and oops analysis, kdump and crash dumps, heartbeat protocols, failover clustering, RAID and ZFS scrubbing, fault isolation, microreboots, checkpoint-restart, chaos engineering, and autonomous self-healing kernels.</p>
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

<!-- LEVEL 1: WHAT HAPPENS WHEN AN OS FAILS? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What Happens When an OS Fails?</div>
            <div class="level-subtitle">Understand system crashes, the difference between software bugs and hardware faults, and how computers restart safely.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Anatomy of a System Crash</h3>
                <p>When an operating system encounters an unrecoverable error—such as corrupt memory structures, an invalid pointer dereference in kernel space, or a failed hardware sanity check—it cannot continue normal operation. Rather than risking data corruption by blindly executing corrupted instructions, the kernel deliberately halts execution.</p>
                <p>On Linux, this event is a Kernel Panic; on Windows, a BugCheck (colloquially the Blue Screen of Death, BSOD); on macOS, a Kernel Panic screen. The kernel halts all CPU cores, flushes critical debugging text to the screen or serial console, and freezes to preserve hardware and storage state.</p>
                <ul>
                    <li><strong>Fail-Fast Philosophy:</strong> Halting immediately prevents corrupted memory structures from overwriting valid user data on disk.</li><li><strong>Panic Sequence:</strong> Disabling interrupts, broadcasting IPI (Inter-Processor Interrupt) halts to other cores, and freezing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kernel Panic: } \text{Halt}(\text{AllCPUs}) \implies \text{Protect}(\text{NonVolatileStorage})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Software Bugs vs Hardware Faults</h3>
                <p>System failures originate from two fundamentally distinct sources: software defects and physical hardware faults. Software bugs include null pointer dereferences, buffer overflows, use-after-free conditions, and deadlock conditions where two threads mutually wait on locks.</p>
                <p>Hardware faults can be transient (soft errors) or permanent (hard errors). Soft errors occur when atmospheric cosmic radiation (alpha particles or neutrons) flips a transistor gate or memory capacitor bit. Hard errors involve physical degradation: electromigration, capacitor wear-out, solder joint cracking, or thermal throttling failure.</p>
                <ul>
                    <li><strong>Soft Errors (Bit Flips):</strong> Transient radiation events that alter data without physically destroying silicon gates.</li><li><strong>Hard Errors:</strong> Irreversible silicon damage requiring component replacement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{total}} = \lambda_{\text{software}} + \lambda_{\text{soft\_hardware}} + \lambda_{\text{hard\_hardware}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Safe Reboot & Filesystem Journal Replay</h3>
                <p>When a computer suddenly loses power or crashes during active write operations, filesystem metadata may be left in an inconsistent state. In legacy filesystems (like ext2), the operating system had to execute an exhaustive <code>fsck</code> scan across every inode and block on disk during reboot, taking hours on large drives.</p>
                <p>Modern filesystems (ext4, XFS, NTFS) utilize Write-Ahead Journaling. Before metadata changes are applied to the primary filesystem tree, they are written sequentially to a dedicated circular journal log on disk. Upon reboot after a crash, the kernel simply inspects the journal and replays the small set of pending transactions in seconds.</p>
                <ul>
                    <li><strong>Write-Ahead Logging:</strong> All metadata changes committed atomically to disk journal before touching filesystem structures.</li><li><strong>Fast Crash Recovery:</strong> Recovery time depends only on journal size ($O(J)$), not filesystem capacity ($O(N)$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{recovery}} = T_{\text{replay\_journal}} \ll T_{\text{full\_fsck\_scan}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">System Crash vs Journal Replay Recovery Simulator</div>
            <div class="lab-subtitle">Simulate reboot recovery times and file integrity across legacy non-journaled storage vs modern write-ahead journaling filesystems.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crash Severity (1=Clean Graceful Shutdown, 2=Dirty Power-Cut with Active Writes)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l1_c1_val">2 crash</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l1_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l1_c1_val').innerText = this.value + ' crash'; updateLab_reliabilityfaultmanagement_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Filesystem Architecture (1=Legacy Ext2 Full Scan, 2=Modern Ext4/XFS Journal Replay)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l1_c2_val">2 fs</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l1_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l1_c2_val').innerText = this.value + ' fs'; updateLab_reliabilityfaultmanagement_1();">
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
                <div class="ro-label">Boot Recovery Downtime</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l1_r1">1.4 Seconds (Instant Journal Roll-Forward)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Data Integrity Outcome</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l1_r2">CONSISTENT: Transactions Committed Cleanly</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l1_q1">
            <div class="quiz-q-text">Why does an operating system deliberately panic (or Blue Screen) when it detects severe kernel memory corruption?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q1', 0)">A) To halt execution immediately and prevent corrupted memory from overwriting and destroying valid data on persistent storage</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q1', 1)">B) To notify the user that they need to buy a new monitor</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q1', 2)">C) To test the computer's internal speaker</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q1', 3)">D) To automatically reinstall the operating system from scratch</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l1_q2">
            <div class="quiz-q-text">What is the primary difference between a soft hardware error and a hard hardware error?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q2', 0)">A) A soft error is a transient fault such as a radiation-induced bit-flip that does not physically damage silicon; a hard error is permanent physical damage</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q2', 1)">B) Soft errors only affect software, hard errors only affect keyboard keys</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q2', 2)">C) Soft errors occur on Mondays, hard errors on Fridays</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q2', 3)">D) Hard errors can be cured by restarting the operating system</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l1_q3">
            <div class="quiz-q-text">How does a journaling filesystem expedite reboot recovery after a sudden power loss?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q3', 0)">A) By quickly replaying uncommitted write-ahead log transactions from the journal rather than scanning the entire disk</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q3', 1)">B) By deleting all files on the storage drive</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q3', 2)">C) By uploading all data to the public internet</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l1_q3', 3)">D) By ignoring all storage read errors</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: System Reliability Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of kernel panic mechanisms, soft vs hard hardware errors, and journaling filesystem crash recovery.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: WATCHDOG TIMERS, HEARTBEATS & LOGGING -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Watchdog Timers, Heartbeats & Logging</div>
            <div class="level-subtitle">Explore hardware watchdogs, daemon heartbeats, syslog, and serial console logging during crashes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Hardware Watchdog Timers (WDT)</h3>
                <p>In mission-critical, embedded, or remote cloud servers, an operating system might experience a complete hard freeze (deadlock, infinite loop with interrupts disabled) where it can neither panic nor recover. A human is not present to press the physical reset button.</p>
                <p>A Hardware Watchdog Timer (WDT) is a standalone silicon countdown timer connected directly to the CPU's reset pin. The OS kernel runs a watchdog daemon that must periodically 'kick' or 'pet' the watchdog device (<code>/dev/watchdog</code> via <code>ioctl(WDIOC_KEEPALIVE)</code>). If the OS freezes and fails to pet the timer before it reaches zero, the WDT pulses the hardware reset line, rebooting the physical machine automatically.</p>
                <ul>
                    <li><strong>Watchdog Petting:</strong> Software regularly writes to <code>/dev/watchdog</code> to reload the countdown register.</li><li><strong>Autonomous Recovery:</strong> Guarantees automated hardware reboot even if the kernel is deadlocked in an interrupt spinlock.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reset Condition: } t_{\text{since\_pet}} > T_{\text{watchdog\_timeout}} \implies \text{Assert}(\text{CPU\_RESET})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Heartbeat Protocols & Health Probes</h3>
                <p>In clustered environments and high-availability servers, nodes must monitor each other's vitality. A Heartbeat Protocol sends periodic small UDP or raw ethernet packets between nodes at fixed intervals (e.g., every 500ms).</p>
                <p>If node B stops receiving heartbeats from node A for a threshold time $T_{\text{dead}} = k \times T_{\text{heartbeat}}$ (typically 3 missed pulses), node A is declared dead, triggering an automated failover. The challenge is tuning: setting the threshold too low causes false failovers during transient CPU spikes or network jitter; setting it too high extends outage downtime.</p>
                <ul>
                    <li><strong>Heartbeat Frequency:</strong> Balance between prompt failure detection and resilience against transient network congestion.</li><li><strong>Quorum Consensus:</strong> Requiring a majority of surviving nodes to agree before initiating workload migration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{failover\_trigger}} = k \times T_{\text{heartbeat}} \quad (\text{Typically } k = 3\text{--}5)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Kernel Logging: dmesg, syslog & Serial Consoles</h3>
                <p>When investigating software faults, logs are the primary diagnostic artifact. The Linux kernel maintains an in-memory circular ring buffer for log messages accessed via <code>dmesg</code> or <code>/dev/kmsg</code>. User-space daemons (<code>systemd-journald</code>, <code>rsyslog</code>) read this buffer and persist messages to disk.</p>
                <p>However, during a catastrophic kernel crash, the disk subsystem or graphics driver may be dead, preventing crash logs from being written to disk or shown on screen. Systems administrators configure Serial Consoles (UART / RS-232) or <code>netconsole</code> (broadcasting UDP packets directly from the NIC driver interrupt), ensuring the kernel's dying messages are captured by an external terminal server.</p>
                <ul>
                    <li><strong>Kernel Ring Buffer:</strong> Lockless circular buffer preserving early boot messages and runtime diagnostics.</li><li><strong>Serial UART Console:</strong> Dead-simple hardware communication streaming ASCII characters even during total GPU/disk death.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Crash Logging: } \text{printk}() \longrightarrow \text{UART Register} \xrightarrow{\text{Direct TX}} \text{Serial Terminal Server}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Hardware Watchdog Countdown & Kernel Hang Interceptor</div>
            <div class="lab-subtitle">Simulate watchdog countdown timers and observe autonomous hardware reset behavior when kernel deadlocks halt software petting.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kernel Responsiveness State (1=Normal Execution, 2=Deadlocked Spinlock Hang)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l2_c1_val">2 state</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l2_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l2_c1_val').innerText = this.value + ' state'; updateLab_reliabilityfaultmanagement_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Watchdog Timeout Window</span><span class="ctrl-val" id="reliabilityfaultmanagement_l2_c2_val">15 seconds</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l2_c2" min="5" max="30" step="5" value="15" oninput="document.getElementById('reliabilityfaultmanagement_l2_c2_val').innerText = this.value + ' seconds'; updateLab_reliabilityfaultmanagement_2();">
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
                <div class="ro-label">Watchdog Timer Status</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l2_r1">EXPIRED: 0s Remaining (No Pet Received)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hardware Silicon Action</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l2_r2">PULSE RESET: Physical Power-Cycle Triggered</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l2_q1">
            <div class="quiz-q-text">How does a hardware Watchdog Timer (WDT) detect an operating system freeze?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q1', 0)">A) If the operating system deadlocks and fails to periodically 'pet' or reset the timer before it counts down to zero, the hardware asserts a CPU reset</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q1', 1)">B) By using a camera to see if the monitor screen has stopped changing</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q1', 2)">C) By measuring the physical temperature of the computer case</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q1', 3)">D) By counting the number of keystrokes typed by the user</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l2_q2">
            <div class="quiz-q-text">Why are serial consoles (UART / RS-232) preferred for capturing catastrophic kernel crash messages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q2', 0)">A) They operate with minimal hardware dependencies, streaming raw characters even when graphics cards and disk drivers are completely dead</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q2', 1)">B) They have the highest bandwidth of any communication channel</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q2', 2)">C) They can only be used on quantum computers</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q2', 3)">D) They prevent the CPU from overheating</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l2_q3">
            <div class="quiz-q-text">In distributed heartbeat monitoring, what is the risk of setting an excessively short heartbeat timeout (e.g. 50ms)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q3', 0)">A) Transient network congestion or garbage collection pauses may cause false-positive failovers of healthy nodes</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q3', 1)">B) The network cables may melt from high packet traffic</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q3', 2)">C) The server's clock will run backwards</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l2_q3', 3)">D) The CPU will be locked at 0 MHz</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior System Health & Watchdog Operations Certificate</h4>
            <p>Conferred for technical competence in hardware watchdog timer architectures, heartbeat cluster failure detection, and crash serial console logging.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: KERNEL PANICS, OOPS & CORE DUMP ANALYSIS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Kernel Panics, Oops & Core Dump Analysis</div>
            <div class="level-subtitle">Master Linux kernel oops vs panics, kexec, kdump, and GDB crash dump inspection.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Linux Kernel Oops vs Panic</h3>
                <p>Not all kernel errors are fatal. The Linux kernel distinguishes between an Oops and a Panic based on fault isolation context. An Oops occurs when a kernel thread triggers an unexpected exception (e.g., dereferencing a NULL pointer inside a peripheral device driver).</p>
                <p>If the Oops occurs in an ordinary process context, the kernel prints diagnostic register dumps, terminates the offending process, releases held locks, and attempts to continue executing other tasks. However, if the fault occurs in an Interrupt Service Routine (ISR) or critical scheduler path where state is irrevocably corrupted, the Oops escalates into a Kernel Panic.</p>
                <ul>
                    <li><strong>Kernel Oops:</strong> Non-fatal kernel error; process killed, tainted kernel flag set (<code>/proc/sys/kernel/tainted</code>).</li><li><strong>Kernel Panic:</strong> Fatal error; execution halted immediately across all CPU cores.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Severity: } \text{Oops}(\text{UserThreadContext}) \xrightarrow{\text{ISR / Scheduler Fault}} \text{Kernel Panic}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>kexec & kdump Architecture</h3>
                <p>When a catastrophic panic occurs on a production cloud server, engineering teams need a full memory dump (<code>vmcore</code>) to determine root cause. However, the crashed primary kernel cannot be trusted to write memory to disk safely.</p>
                <p><code>kdump</code> solves this using <code>kexec</code> (kernel execution). At initial boot, the OS reserves a small chunk of physical RAM (e.g., 256MB) for a secondary 'Crash Kernel'. When the primary kernel panics, it immediately executes <code>kexec</code> to jump execution straight into the crash kernel without going through BIOS/UEFI POST. The clean crash kernel boots in seconds, copies the primary kernel's entire RAM to disk (<code>/var/crash/vmcore</code>), and reboots.</p>
                <ul>
                    <li><strong>kexec Fast Boot:</strong> Bypasses hardware initialization; jumps directly into new kernel in memory.</li><li><strong>Crash Kernel Isolation:</strong> Operates entirely in pre-reserved memory, isolated from corrupted primary RAM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PrimaryPanic} \xrightarrow{\text{kexec JMP}} \text{CrashKernel}_{\text{ReservedRAM}} \xrightarrow{\text{Dump}} \text{vmcore on Disk}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Dissecting Crash Dumps with GDB and crash</h3>
                <p>Once <code>/var/crash/vmcore</code> is captured, engineers analyze it using the Red Hat <code>crash</code> utility or GDB paired with the unstripped debugging kernel binary (<code>vmlinux</code>). The dump contains the entire virtual and physical state of the operating system at the exact microsecond of death.</p>
                <p>The investigator inspects the Instruction Pointer (RIP) to find the exact line of C code that failed, examines CPU registers (CR2 holds the faulting memory address), inspects the stack backtrace (<code>bt</code>), walks active task lists (<code>ps</code>), checks for lock contentions and deadlocks, and inspects corrupted struct pointers.</p>
                <ul>
                    <li><strong>CR2 Register:</strong> On x86-64, contains the exact virtual address whose translation caused a page fault.</li><li><strong>Stack Backtrace (bt):</strong> Reveals the chain of function calls leading directly to the faulting instruction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RootCause} = \text{LookupSourceCode}(\text{vmlinux}, \text{RIP}, \text{CR2}_{\text{fault\_addr}})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">kdump Crash Kernel Capture & Panic Dump Analyzer</div>
            <div class="lab-subtitle">Simulate primary kernel panic capture via kexec secondary crash kernel and inspect captured vmcore registers and backtraces.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kernel Fault Trigger (1=Driver NULL Dereference, 2=Scheduler Spinlock Deadlock)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l3_c1_val">1 trigger</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l3_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('reliabilityfaultmanagement_l3_c1_val').innerText = this.value + ' trigger'; updateLab_reliabilityfaultmanagement_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>kdump Crash Architecture (1=Disabled / Immediate Reset, 2=Enabled kexec Crash Kernel)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l3_c2_val">2 config</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l3_c2_val').innerText = this.value + ' config'; updateLab_reliabilityfaultmanagement_3();">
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
                <div class="ro-label">Dump Capture Outcome</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l3_r1">CAPTURED: /var/crash/vmcore (16.2 GB)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Crash Diagnostic RIP / Fault</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l3_r2">RIP: e1000_tx_clean+0x42 (CR2: 0x00000000)</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l3_q1">
            <div class="quiz-q-text">What is the fundamental difference between a Linux kernel 'oops' and a 'panic'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q1', 0)">A) An oops terminates the offending thread and attempts to keep the system running, whereas a panic immediately halts the entire system</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q1', 1)">B) An oops is written in Python, a panic is written in C</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q1', 2)">C) A panic only happens on virtual machines</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q1', 3)">D) An oops automatically fixes the bug and continues</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l3_q2">
            <div class="quiz-q-text">How does <code>kdump</code> successfully capture a memory dump during a catastrophic primary kernel panic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q2', 0)">A) It uses <code>kexec</code> to boot a clean secondary crash kernel from pre-reserved RAM without executing BIOS POST, copying memory to disk</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q2', 1)">B) It prints the entire memory contents onto paper using a laser printer</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q2', 2)">C) It reads memory using a smartphone camera</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q2', 3)">D) It relies on the primary panicked kernel to continue running normally</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l3_q3">
            <div class="quiz-q-text">What information does the x86-64 <code>CR2</code> control register provide during a page fault crash investigation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q3', 0)">A) The exact linear memory virtual address whose access attempted and caused the page fault</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q3', 1)">B) The clock frequency of the CPU</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q3', 2)">C) The temperature of the graphics card</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l3_q3', 3)">D) The serial number of the hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified Kernel Crash & Dump Analysis Specialist</h4>
            <p>Conferred for mastery of Linux kernel oops vs panic escalation paths, kexec/kdump crash kernel infrastructure, and GDB vmcore post-mortem analysis.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: RELIABILITY METRICS, FAULT ISOLATION & REDUNDANCY -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Reliability Metrics, Fault Isolation & Redundancy</div>
            <div class="level-subtitle">Calculate MTTF, MTBF, MTTR, availability (99.999%), and design N+1 / active-passive failover clustering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Mathematical Reliability: MTTF, MTBF & MTTR</h3>
                <p>Reliability engineering relies on rigorous mathematical metrics. Mean Time To Failure (MTTF) is the average operational time of a non-repairable system before failing. Mean Time Between Failures (MTBF) measures the average elapsed time between operational failures in repairable systems.</p>
                <p>Mean Time To Repair (MTTR) is the average time required to detect, isolate, and restore a failed system to service. System Availability ($A$) is defined as $A = \frac{\text{MTBF}}{\text{MTBF} + \text{MTTR}}$. The gold standard of enterprise systems is 'Five Nines' ($99.999\%$ availability), which equates to no more than 5.26 minutes of unplanned downtime per year.</p>
                <ul>
                    <li><strong>Availability Formula:</strong> $A = \frac{\text{MTBF}}{\text{MTBF} + \text{MTTR}}$. Minimizing MTTR is faster than increasing MTBF.</li><li><strong>Five Nines ($99.999\%$):</strong> Translates to less than 26 seconds of downtime per month.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A = \frac{\text{MTBF}}{\text{MTBF} + \text{MTTR}} \implies \text{Downtime}_{\text{annual}} = (1 - A) \times 525{,}600 \text{ min}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>High-Availability Clustering & Split-Brain Mitigation</h3>
                <p>To achieve high availability, organizations deploy multi-node failover clusters (Active-Passive or Active-Active). If the primary node crashes, the secondary node takes over the virtual IP and shared storage volumes within seconds.</p>
                <p>However, if the network heartbeat link between the two nodes fails while both servers remain powered on, Split-Brain Syndrome occurs: both nodes assume the other is dead, simultaneously mount the shared storage volume, and corrupt data irrecoverably. Clusters eliminate this using Fencing or STONITH (Shoot The Other Node In The Head)—using IPMI/iLO hardware power switches to forcefully cut power to the competing node.</p>
                <ul>
                    <li><strong>Split-Brain Hazard:</strong> Two active nodes writing concurrently to shared block storage causes fatal filesystem corruption.</li><li><strong>STONITH / Fencing:</strong> Hardware-level power cutoff guaranteeing node death before taking over shared resources.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Quorum Rule: } \text{ClusterSize} \ge \left\lfloor \frac{N}{2} \right\rfloor + 1 \quad (\text{Strict Majority Required})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Storage Redundancy: RAID, Erasure Coding & ZFS Scrubbing</h3>
                <p>Storage devices are prone to silent data corruption (bit rot), bad sectors, and catastrophic mechanical head crashes. Redundant Arrays of Independent Disks (RAID) mitigate this through striping and parity. RAID 5 tolerates a single drive failure; RAID 6 tolerates two concurrent drive failures using dual Galois field parity.</p>
                <p>Modern advanced filesystems (ZFS, Btrfs) replace traditional hardware RAID with end-to-end cryptographic checksumming. Every block on disk is paired with a SHA-256 or BLAKE3 hash in its parent pointer. Background 'Scrubbing' jobs continuously verify every block on disk against its hash, automatically reconstructing corrupted blocks from mirror or RAID-Z parity.</p>
                <ul>
                    <li><strong>End-to-End Checksums:</strong> Detects silent bit rot that standard hardware RAID controllers miss completely.</li><li><strong>Self-Healing Scrub:</strong> Transparently reads parity, repairs the corrupt block on disk, and logs the event.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ZFS Block Verification: } \text{Hash}(\text{DataBlock}) \stackrel{?}{=} \text{ParentInode}.\text{Checksum}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">High-Availability 'Nines' & Failover Availability Calculator</div>
            <div class="lab-subtitle">Calculate annual system availability percentage and total allowable downtime under varying component MTBF and automated failover MTTR times.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Node Hardware MTBF</span><span class="ctrl-val" id="reliabilityfaultmanagement_l4_c1_val">20000 hours</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l4_c1" min="2000" max="100000" step="2000" value="20000" oninput="document.getElementById('reliabilityfaultmanagement_l4_c1_val').innerText = this.value + ' hours'; updateLab_reliabilityfaultmanagement_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Automated Failover MTTR (1=5s Fast Failover, 2=15min Manual Intervention)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l4_c2_val">1 mode</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l4_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('reliabilityfaultmanagement_l4_c2_val').innerText = this.value + ' mode'; updateLab_reliabilityfaultmanagement_4();">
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
                <div class="ro-label">System Availability (Nines)</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l4_r1">99.99993% (Six Nines High Availability)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Annual Expected Downtime</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l4_r2">2.2 Seconds Downtime per Year</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l4_q1">
            <div class="quiz-q-text">If an enterprise cloud platform achieves 'Five Nines' (99.999%) availability, what is its maximum permissible unplanned downtime per year?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q1', 0)">A) Approximately 5.26 minutes per year</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q1', 1)">B) 24 hours per year</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q1', 2)">C) 1 second per decade</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q1', 3)">D) 30 days per year</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l4_q2">
            <div class="quiz-q-text">In high-availability failover clusters, what is 'Split-Brain' syndrome?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q2', 0)">A) A failure state where heartbeat loss leads two healthy nodes to both assume primary status, corrupting shared storage</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q2', 1)">B) When a CPU runs two operating systems at once</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q2', 2)">C) When a hard drive splits in half physically</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q2', 3)">D) A memory leak that splits RAM tables</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l4_q3">
            <div class="quiz-q-text">What is the primary function of STONITH ('Shoot The Other Node In The Head') in cluster fencing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q3', 0)">A) To forcefully power off or isolate a suspected failed node, ensuring it cannot corrupt shared storage during failover</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q3', 1)">B) To destroy the datacenter building during an earthquake</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q3', 2)">C) To send an email to the system administrator</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l4_q3', 3)">D) To delete the database backup files</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in High-Availability Systems & Redundancy</h4>
            <p>Conferred for technical mastery of MTBF/MTTR mathematical availability models, cluster fencing/STONITH split-brain mitigation, and self-healing ZFS storage.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HARDWARE MACHINE CHECK ARCHITECTURE & MEMORY SCRUBBERS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Hardware Machine Check Architecture & Memory Scrubbers</div>
            <div class="level-subtitle">Investigate hardware MCEs, ECC memory single-bit error correction, thermal throttling, and PCIe AER (Advanced Error Reporting).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>CPU Machine Check Architecture (MCA/MCE)</h3>
                <p>Modern microprocessors contain internal hardware telemetry units that constantly verify the integrity of internal execution units, L1/L2/L3 caches, translation lookaside buffers, and system interconnect buses. This hardware facility is known as the Machine Check Architecture (MCA).</p>
                <p>When hardware detects an internal flaw, it logs error telemetry into dedicated Model-Specific Registers (MSRs) and generates a Machine Check Exception (MCE). Errors are categorized as Corrected Errors (CE) or Uncorrected Errors (UCE). Corrected errors are handled in hardware and reported via low-priority interrupts (CMCI); uncorrected errors trigger a fatal <code>#MC</code> hardware interrupt.</p>
                <ul>
                    <li><strong>MCA Bank Registers:</strong> <code>MCi_STATUS</code>, <code>MCi_ADDR</code>, <code>MCi_MISC</code> recording error signatures and physical addresses.</li><li><strong>Corrected Machine Check Interrupt (CMCI):</strong> Low-overhead hardware interrupt notifying the OS of corrected events for predictive tracking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MSR Error Status: } \text{MCi\_STATUS}[\text{VAL}=1, \text{UC}=1] \implies \text{Assert}(\#\text{MC Exception})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>ECC Memory, Single-Bit Correction & Patrol Scrubbers</h3>
                <p>In high-density datacenters, cosmic rays and thermal noise routinely flip charge states inside DRAM memory cells. Unprotected consumer memory results in silent data corruption or random crashes. Enterprise servers utilize Error-Correcting Code (ECC) memory.</p>
                <p>ECC memory uses SECDED (Single Error Correction, Double Error Detection) Hamming codes. If a single bit flips, hardware corrects the value on the fly. However, if a cell sits unread for weeks and a second bit flips, it becomes an uncorrectable fatal multi-bit error. To prevent this, CPU memory controllers run Memory Patrol Scrubbers: background hardware state machines that periodically read and rewrite every memory row, purging single-bit flips before they compound.</p>
                <ul>
                    <li><strong>SECDED Hamming Code:</strong> 8 extra check bits per 64-bit word correcting 1-bit flips and detecting 2-bit flips.</li><li><strong>Patrol Scrubbing:</strong> Hardware memory sweep running continuously to keep bit error rates below compounding thresholds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{Compounding Double Flip}) \propto T_{\text{scrub\_interval}} \implies \text{Scrub Every 24 Hours}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>PCIe Advanced Error Reporting (AER) & Live Recovery</h3>
                <p>PCIe peripheral cards (GPUs, NICs, NVMe SSDs) transfer gigabytes of data every second across high-speed serial links. Noise, clock jitter, or signal degradation can corrupt Transaction Layer Packets (TLPs).</p>
                <p>PCIe Advanced Error Reporting (AER) provides deep hardware diagnostic logging for PCIe root ports and endpoints. Errors are classified as Correctable (handled by physical layer retries), Uncorrectable Non-Fatal (the link is functional but an endpoint device requires a driver reset), or Uncorrectable Fatal. The Linux kernel's AER driver can reset an individual PCIe function without crashing the operating system.</p>
                <ul>
                    <li><strong>TLP Retry:</strong> Hardware Link layer retransmits corrupted packets automatically using CRC verification.</li><li><strong>PCIe Hot Reset:</strong> Operating system can reset and rebind a crashed GPU driver on-the-fly without host reboot.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AER Classification: } \text{Error} \in \{\text{Correctable}, \text{Uncorrectable Non-Fatal}, \text{Uncorrectable Fatal}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">ECC Patrol Scrubbing & Machine Check Exception Lab</div>
            <div class="lab-subtitle">Simulate DRAM cosmic ray bit-flip rates and compare system survivability between consumer non-ECC RAM and enterprise ECC with patrol scrubbing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Daily DRAM Cosmic Ray Bit-Flips</span><span class="ctrl-val" id="reliabilityfaultmanagement_l5_c1_val">12 flips/day</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l5_c1" min="1" max="50" step="1" value="12" oninput="document.getElementById('reliabilityfaultmanagement_l5_c1_val').innerText = this.value + ' flips/day'; updateLab_reliabilityfaultmanagement_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Controller Architecture (1=Non-ECC Consumer, 2=Server ECC + Patrol Scrub)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l5_c2_val">2 ram</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l5_c2_val').innerText = this.value + ' ram'; updateLab_reliabilityfaultmanagement_5();">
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
                <div class="ro-label">Fatal Uncorrected Multi-Bit Crashes</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l5_r1">0 Crashes (100% Single-Bit Flips Healed)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Subsystem Health</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l5_r2">HEALTHY: Patrol Scrubber Swept All Banks</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l5_q1">
            <div class="quiz-q-text">What does SECDED stand for in enterprise server ECC memory architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q1', 0)">A) Single Error Correction, Double Error Detection</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q1', 1)">B) System Encryption and Data Encoding Device</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q1', 2)">C) Silicon Error Control and Disk Encryption Driver</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q1', 3)">D) Serial Ethernet Controller Device</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l5_q2">
            <div class="quiz-q-text">What is the specific function of a hardware Memory Patrol Scrubber in server platforms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q2', 0)">A) It systematically reads all DRAM rows in the background to detect and correct single-bit errors before a second bit flips and causes fatal multi-bit corruption</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q2', 1)">B) It cleans physical dust off the memory module pins using electrostatic charges</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q2', 2)">C) It deletes cached files when memory usage reaches 90%</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q2', 3)">D) It encrypts the operating system kernel when the server is idle</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l5_q3">
            <div class="quiz-q-text">In PCIe Advanced Error Reporting (AER), what recovery action can the OS take when an 'Uncorrectable Non-Fatal' error occurs on a peripheral card?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q3', 0)">A) The OS can issue a PCIe link reset and reinitialize the specific device driver without crashing the host operating system</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q3', 1)">B) The host CPU must be immediately replaced</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q3', 2)">C) The operating system must format all connected storage drives</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l5_q3', 3)">D) The server must be immediately decommissioned</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Hardware Fault Tolerance & Machine Check Architecture</h4>
            <p>Conferred for advanced mastery of CPU Machine Check Architecture (MCA/MCE), SECDED ECC memory patrol scrubbing, and PCIe AER live recovery.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MICROREBOOTS, CHECKPOINT-RESTART & CHAOS ENGINEERING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Microreboots, Checkpoint-Restart & Chaos Engineering</div>
            <div class="level-subtitle">Evaluate fine-grained component reboots, distributed Checkpoint-Restart (CRIU), and proactive Chaos Engineering fault injection.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Microreboot Architecture & Crash-Only Software</h3>
                <p>Rebooting an entire operating system takes tens of seconds or minutes, disrupting all hosted services. The concept of Microrebooting decomposes monolithic applications and operating system components into fine-grained, independently rebootable modules.</p>
                <p>In a Crash-Only architecture, components store all persistent state in dedicated state stores (shared memory or fast in-memory databases) rather than process memory. When a component leaks memory, deadlocks, or misbehaves, the supervisor kills and reboots only that specific micro-component in under 5 milliseconds without dropping active network connections.</p>
                <ul>
                    <li><strong>Decoupled State:</strong> Processes are strictly stateless workers; state lives in external resilient stores.</li><li><strong>Sub-5ms Restart:</strong> Reinitializing a single worker thread or container pod in milliseconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{microreboot}} \le 5\text{ ms} \ll T_{\text{full\_system\_reboot}} \approx 60\text{--}300\text{ s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Checkpoint-Restore in Userspace (CRIU)</h3>
                <p>When a long-running high-performance computing (HPC) or AI training job executes for days, a server hardware failure could wipe out weeks of computation. Checkpoint-Restart allows freezing a running application and saving its exact state to disk.</p>
                <p>CRIU (Checkpoint/Restore In Userspace) is the industry standard for Linux. CRIU pauses the target process tree, uses <code>ptrace</code> to inject parasite shellcode into the processes, and dumps virtual memory mappings, CPU registers, file descriptors, pipes, and TCP socket states to disk. The application can then be restored on another host machine exactly where it left off.</p>
                <ul>
                    <li><strong>Process Tree Freezing:</strong> Uses Linux freezer cgroup to pause all threads instantaneously.</li><li><strong>TCP Socket Migration:</strong> Dumps TCP sequence numbers and unacknowledged queues, restoring active socket connections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ProcessTree} \xrightarrow{\text{CRIU Dump}} \text{ImageFiles on Disk} \xrightarrow{\text{CRIU Restore}} \text{Resumed Execution}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Chaos Engineering & Fault Injection</h3>
                <p>The only way to guarantee an operating system or cloud cluster can survive real-world faults is to deliberately inject failures under production conditions. This discipline is known as Chaos Engineering (pioneered by Netflix's Chaos Monkey).</p>
                <p>Chaos engineering tools inject synthetic faults directly into the kernel: randomly terminating processes, injecting CPU spikes, adding artificial packet loss and network latency (<code>tc netem</code>), simulating disk read corruptions, and simulating clock drift. By observing whether self-healing mechanisms handle these disruptions autonomously, engineers verify system resilience empirically.</p>
                <ul>
                    <li><strong>Hypothesis Testing:</strong> Verifying steady-state system behavior remains within SLA boundaries despite active chaos injection.</li><li><strong>Blast Radius Minimization:</strong> Running controlled experiments on a small percentage of traffic before widespread deployment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resilience} = \lim_{f \in \mathcal{F}_{\text{injected}}} P(\text{SystemHealthy} \mid f) \xrightarrow{\text{Target}} 1.0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">CRIU Process Checkpoint-Restart & Microreboot Latency Lab</div>
            <div class="lab-subtitle">Simulate service restoration times and session survival comparing traditional full OS reboots against CRIU checkpoint-restore and microreboots.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subsystem Architecture (1=Monolithic Coupled System, 2=Crash-Only Microrebootable Architecture)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l6_c1_val">2 arch</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l6_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l6_c1_val').innerText = this.value + ' arch'; updateLab_reliabilityfaultmanagement_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fault Trigger Injected</span><span class="ctrl-val" id="reliabilityfaultmanagement_l6_c2_val">2 fault</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l6_c2_val').innerText = this.value + ' fault'; updateLab_reliabilityfaultmanagement_6();">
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
                <div class="ro-label">Service Interruption Time</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l6_r1">4.2 Milliseconds (Microreboot Subsystem)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">User TCP Session State</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l6_r2">PRESERVED: Zero Dropped Network Sockets</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l6_q1">
            <div class="quiz-q-text">What is the foundational principle of a 'Microreboot' software architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q1', 0)">A) Rebooting only the specific failing fine-grained component in milliseconds while externalizing persistent state, avoiding full system restarts</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q1', 1)">B) Rebooting the computer once every microsecond</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q1', 2)">C) Using smaller power supplies to save electricity</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q1', 3)">D) Recompiling the operating system on every boot</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l6_q2">
            <div class="quiz-q-text">How does CRIU (Checkpoint/Restore in Userspace) freeze and serialize an active process tree?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q2', 0)">A) By using cgroup freezers and ptrace to inject parasite code that serializes virtual memory mappings, registers, and open sockets to disk</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q2', 1)">B) By saving a screenshot of the application window</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q2', 2)">C) By printing the process memory to a PDF file</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q2', 3)">D) By asking the user to re-enter all data manually</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l6_q3">
            <div class="quiz-q-text">What is the primary objective of Chaos Engineering in cloud production environments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q3', 0)">A) To proactively inject controlled failures in production to discover architectural weaknesses before they cause unhandled outages</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q3', 1)">B) To delete databases to see how users react</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q3', 2)">C) To test how fast the fire alarm system works</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l6_q3', 3)">D) To increase CPU power consumption for benchmarking</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Resilient Systems & Chaos Engineering</h4>
            <p>Conferred for doctoral research contributions to microreboot crash-only architectures, CRIU checkpoint-restore process serialization, and automated chaos injection.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS SELF-HEALING OPERATING SYSTEMS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Self-Healing Operating Systems</div>
            <div class="level-subtitle">Architect autonomous AI-driven anomaly detectors, eBPF automated hot-patching, Byzantine fault tolerance, and global resilient fabrics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Autonomous Anomaly Detection & Crash Prediction</h3>
                <p>Traditional monitoring is reactive: systems respond only after a crash, timeout, or panic has already occurred. Next-generation autonomous operating systems employ proactive predictive intelligence.</p>
                <p>In-kernel eBPF telemetry pipelines stream millions of micro-metrics (cache miss bursts, inter-arrival interrupt jitter, spinlock queue lengths, bus error counters) to lightweight online transformer or recurrent models. The autonomous kernel detects emergent failure signatures up to 60 seconds before a hardware crash or kernel panic occurs, transparently draining active requests and migrating workloads.</p>
                <ul>
                    <li><strong>Predictive Failure Lead Time:</strong> Identifying hardware degradation signatures 30 to 60 seconds prior to silicon failure.</li><li><strong>Preemptive Workload Evacuation:</strong> Proactively live-migrating virtual machines or pods away from failing hosts with zero downtime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{Panic} \mid \vec{x}_{t}) > \theta_{\text{evacuate}} \implies \text{InitiatePreemptiveMigration}()$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>In-Kernel eBPF Hot-Patching & Live Kernel Patching</h3>
                <p>Applying security updates and kernel bug fixes traditionally required scheduled downtime and server reboots. Live Kernel Patching (such as Linux <code>kpatch</code> and <code>kGraft</code>) allows patching live kernel functions in memory without restarting the OS.</p>
                <p>Using the kernel's <code>ftrace</code> subsystem, incoming function calls to a buggy function are redirected to a patched replacement function via a single atomic jump instruction. Autonomous self-healing systems take this further: upon detecting an active exploit or buffer overflow pattern, autonomous eBPF probes dynamically generate and attach safety guardrails to kernel functions in microseconds.</p>
                <ul>
                    <li><strong>ftrace Function Redirection:</strong> Atomic replacement of function prologue instructions to reroute calls to patched code.</li><li><strong>Zero Downtime Patching:</strong> Deploying critical zero-day vulnerability fixes across millions of live cloud servers instantly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prologue}(\text{OldFunc}) \xrightarrow{\text{Atomic JMP}} \text{NewFunc}_{\text{Patched}} \quad (\text{No Reboot Required})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Byzantine Fault Tolerance & Resilient Fabrics</h3>
                <p>In planetary-scale multi-tenant clouds, nodes do not merely crash; faulty hardware, cosmic radiation, or compromised software can cause nodes to display Byzantine faults: sending contradictory, corrupted, or maliciously altered data to peers.</p>
                <p>Byzantine Fault Tolerant (BFT) operating system fabrics employ quorum consensus algorithms (such as PBFT, Raft-BFT) that guarantee systemic consistency and correctness as long as fewer than one-third of the nodes are behaving arbitrarily ($N \ge 3f + 1$). Distinguished Fellow Honors recognize lifetime leadership in engineering self-healing, autonomous, and fault-tolerant operating systems.</p>
                <ul>
                    <li><strong>Byzantine Resilience:</strong> Correct consensus maintained even if $f$ nodes broadcast conflicting statements simultaneously.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectural contributions to autonomous self-healing kernels, live patching, and global resilient fabrics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N \ge 3f + 1 \quad (\text{Strict Byzantine Fault Tolerance Consensus Bound})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Autonomous Predictive Live Migration & Self-Healing Kernel Lab</div>
            <div class="lab-subtitle">Simulate proactive AI-driven predictive failure detection and compare workload survival between manual recovery vs autonomous pre-crash evacuation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hardware Degradation Signature Rate</span><span class="ctrl-val" id="reliabilityfaultmanagement_l7_c1_val">45 alerts/min</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l7_c1" min="1" max="100" step="5" value="45" oninput="document.getElementById('reliabilityfaultmanagement_l7_c1_val').innerText = this.value + ' alerts/min'; updateLab_reliabilityfaultmanagement_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Self-Healing Engine (1=Reactive Post-Crash Recovery, 2=Autonomous Preemptive Migration)</span><span class="ctrl-val" id="reliabilityfaultmanagement_l7_c2_val">2 engine</span></div>
                    <input type="range" class="ctrl-slider" id="reliabilityfaultmanagement_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('reliabilityfaultmanagement_l7_c2_val').innerText = this.value + ' engine'; updateLab_reliabilityfaultmanagement_7();">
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
                <div class="ro-label">Cluster Outage Prevention</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l7_r1">PREVENTED: Workloads Preemptively Evacuated</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Workload Availability Rate</div>
                <div class="ro-val" id="reliabilityfaultmanagement_l7_r2">100.0% (Zero Dropped Packets / Queries)</div>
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
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l7_q1">
            <div class="quiz-q-text">How does live kernel patching (e.g. kpatch, kGraft) apply security fixes to a running kernel without rebooting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q1', 0)">A) By using the ftrace subsystem to redirect execution at the entry point of the vulnerable function to the new patched function in memory</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q1', 1)">B) By deleting the operating system while it is running</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q1', 2)">C) By rebooting the CPU in 1 nanosecond</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q1', 3)">D) By forcing all applications to run in user mode</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l7_q2">
            <div class="quiz-q-text">What is the primary benefit of autonomous predictive failure migration over reactive crash recovery?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q2', 0)">A) Workloads are migrated off failing hardware seconds before the hardware panics, preventing dropped queries and data corruption</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q2', 1)">B) It eliminates the need to pay for electricity</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q2', 2)">C) It allows computers to run without any cooling fans</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q2', 3)">D) It doubles the physical hard drive capacity</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-reliabilityfaultmanagement_l7_q3">
            <div class="quiz-q-text">What minimum total number of nodes $N$ is required to tolerate $f$ Byzantine (arbitrary/malicious) failing nodes in a BFT consensus cluster?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q3', 0)">A) $N \ge 3f + 1$</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q3', 1)">B) $N = f + 1$</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q3', 2)">C) $N = 2f$</button>                <button class="quiz-option" onclick="checkQuiz('reliabilityfaultmanagement_l7_q3', 3)">D) $N = f^2$</button>
            </div>
            <div class="quiz-explanation" id="exp-reliabilityfaultmanagement_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: High-Availability & Fault-Tolerant Systems Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to autonomous self-healing operating systems, live kernel patching architectures, and Byzantine fault-tolerant global fabrics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrelfm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished High-Availability & Fault-Tolerant Systems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-RELFM-L1-00000000-VERIFIED</div>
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
    "reliabilityfaultmanagement_l1_q1": {
        "correct": 0,
        "exp": "Halting prevents corrupt pointers from executing destructive write operations against filesystems and non-volatile storage."
    },
    "reliabilityfaultmanagement_l1_q2": {
        "correct": 0,
        "exp": "Soft errors are transient bit-flips caused by alpha particles or thermal noise; hard errors represent permanent silicon gate breakdowns."
    },
    "reliabilityfaultmanagement_l1_q3": {
        "correct": 0,
        "exp": "Write-ahead journals record metadata changes atomically; reboot recovery only requires replaying the journal in seconds."
    },
    "reliabilityfaultmanagement_l2_q1": {
        "correct": 0,
        "exp": "Watchdog timers count down continuously; if the OS freezes, it fails to pet the timer, triggering an autonomous hardware power-cycle or reset."
    },
    "reliabilityfaultmanagement_l2_q2": {
        "correct": 0,
        "exp": "Serial UARTs require only a few CPU register writes, making them extremely reliable when complex GPU, USB, and filesystem drivers have crashed."
    },
    "reliabilityfaultmanagement_l2_q3": {
        "correct": 0,
        "exp": "Extremely short timeouts mistake brief network jitter or CPU scheduling delays for node failure, causing disruptive false failovers."
    },
    "reliabilityfaultmanagement_l3_q1": {
        "correct": 0,
        "exp": "An oops kills the faulting thread while attempting to keep other system processes alive; a panic halts all CPU cores immediately."
    },
    "reliabilityfaultmanagement_l3_q2": {
        "correct": 0,
        "exp": "kdump uses kexec to jump straight into an isolated secondary crash kernel residing in reserved RAM, bypassing corrupted state."
    },
    "reliabilityfaultmanagement_l3_q3": {
        "correct": 0,
        "exp": "When a page fault occurs on x86, the hardware loads the faulting linear address into register CR2."
    },
    "reliabilityfaultmanagement_l4_q1": {
        "correct": 0,
        "exp": "$525{,}600 \\text{ minutes/year} \\times (1 - 0.99999) = 5.256 \\text{ minutes}$ of maximum unplanned downtime annually."
    },
    "reliabilityfaultmanagement_l4_q2": {
        "correct": 0,
        "exp": "Split-brain occurs when cluster nodes lose communication and concurrently write to shared storage, causing catastrophic corruption."
    },
    "reliabilityfaultmanagement_l4_q3": {
        "correct": 0,
        "exp": "STONITH uses out-of-band power switches to forcefully shut down an unresponsive node, eliminating split-brain risks."
    },
    "reliabilityfaultmanagement_l5_q1": {
        "correct": 0,
        "exp": "SECDED detects and fixes any single-bit flip per word, while detecting double-bit flips to prevent silent corruption."
    },
    "reliabilityfaultmanagement_l5_q2": {
        "correct": 0,
        "exp": "Patrol scrubbers sweep all physical memory regularly to repair single-bit flips before they compound into unrecoverable double-bit errors."
    },
    "reliabilityfaultmanagement_l5_q3": {
        "correct": 0,
        "exp": "Uncorrectable Non-Fatal errors indicate device-level failure; the OS can isolate and reset the peripheral driver without bringing down the host."
    },
    "reliabilityfaultmanagement_l6_q1": {
        "correct": 0,
        "exp": "Microreboots isolate components into stateless units so only misbehaving submodules are restarted in milliseconds without touching surviving services."
    },
    "reliabilityfaultmanagement_l6_q2": {
        "correct": 0,
        "exp": "CRIU freezes processes, injects parasite code via ptrace, and dumps process memory, registers, file descriptors, and TCP sockets to disk."
    },
    "reliabilityfaultmanagement_l6_q3": {
        "correct": 0,
        "exp": "Chaos engineering systematically injects failures (network drops, killed nodes) to build confidence in automated self-healing capabilities."
    },
    "reliabilityfaultmanagement_l7_q1": {
        "correct": 0,
        "exp": "Live patching replaces the entry prologue of the vulnerable function with a jump to the new function in memory using ftrace hooks."
    },
    "reliabilityfaultmanagement_l7_q2": {
        "correct": 0,
        "exp": "Predictive migration evacuates workloads proactively before the crash occurs, maintaining continuous service availability."
    },
    "reliabilityfaultmanagement_l7_q3": {
        "correct": 0,
        "exp": "Byzantine agreement mathematically requires at least $3f + 1$ total nodes to reach consensus despite $f$ arbitrary or traitorous nodes."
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
        "title": "System Reliability Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of kernel panic mechanisms, soft vs hard hardware errors, and journaling filesystem crash recovery."
    },
    "2": {
        "title": "Junior System Health & Watchdog Operations Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in hardware watchdog timer architectures, heartbeat cluster failure detection, and crash serial console logging."
    },
    "3": {
        "title": "Certified Kernel Crash & Dump Analysis Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of Linux kernel oops vs panic escalation paths, kexec/kdump crash kernel infrastructure, and GDB vmcore post-mortem analysis."
    },
    "4": {
        "title": "Level 4 Mastery Badge: High-Availability Systems & Redundancy",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of MTBF/MTTR mathematical availability models, cluster fencing/STONITH split-brain mitigation, and self-healing ZFS storage."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Hardware Fault Tolerance & Machine Check Architecture",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of CPU Machine Check Architecture (MCA/MCE), SECDED ECC memory patrol scrubbing, and PCIe AER live recovery."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Resilient Systems & Chaos Engineering",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research contributions to microreboot crash-only architectures, CRIU checkpoint-restore process serialization, and automated chaos injection."
    },
    "7": {
        "title": "High-Availability & Fault-Tolerant Systems Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to autonomous self-healing operating systems, live kernel patching architectures, and Byzantine fault-tolerant global fabrics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsrelfm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-RELFM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_reliabilityfaultmanagement_1() {

                    var crash = parseInt(document.getElementById('reliabilityfaultmanagement_l1_c1').value, 10);
                    var fs = parseInt(document.getElementById('reliabilityfaultmanagement_l1_c2').value, 10);
                    if (crash === 1) {
                        document.getElementById('reliabilityfaultmanagement_l1_r1').innerText = '0.4 Seconds (Clean Bit Set)';
                        document.getElementById('reliabilityfaultmanagement_l1_r2').innerText = 'PERFECT: No Inconsistencies Detected';
                    } else {
                        if (fs === 1) {
                            document.getElementById('reliabilityfaultmanagement_l1_r1').innerText = '42 Minutes (Full Inode Tree Check)';
                            document.getElementById('reliabilityfaultmanagement_l1_r2').innerText = 'REPAIRED: Orphaned Inodes Moved to /lost+found';
                        } else {
                            document.getElementById('reliabilityfaultmanagement_l1_r1').innerText = '1.4 Seconds (Replaying 34 Journal Blocks)';
                            document.getElementById('reliabilityfaultmanagement_l1_r2').innerText = 'CONSISTENT: Atomically Restored State';
                        }
                    }
                
}
function updateLab_reliabilityfaultmanagement_2() {

                    var state = parseInt(document.getElementById('reliabilityfaultmanagement_l2_c1').value, 10);
                    var win = parseInt(document.getElementById('reliabilityfaultmanagement_l2_c2').value, 10);
                    if (state === 1) {
                        document.getElementById('reliabilityfaultmanagement_l2_r1').innerText = 'Petted OK (' + win + 's Reloaded Regularly)';
                        document.getElementById('reliabilityfaultmanagement_l2_r2').innerText = 'STABLE: System Running Within Watchdog Window';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l2_r1').innerText = 'EXPIRED: 0s (Frozen in Spinlock for ' + (win + 2) + 's)';
                        document.getElementById('reliabilityfaultmanagement_l2_r2').innerText = 'RESET ASSERTED: Hardware Booted Cleanly';
                    }
                
}
function updateLab_reliabilityfaultmanagement_3() {

                    var trig = parseInt(document.getElementById('reliabilityfaultmanagement_l3_c1').value, 10);
                    var dump = parseInt(document.getElementById('reliabilityfaultmanagement_l3_c2').value, 10);
                    if (dump === 1) {
                        document.getElementById('reliabilityfaultmanagement_l3_r1').innerText = 'LOST: Machine Reset Without Preserving RAM';
                        document.getElementById('reliabilityfaultmanagement_l3_r2').innerText = 'No Diagnostic Data Available (Blind Reboot)';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l3_r1').innerText = 'SUCCESS: kexec Booted Crash Kernel in 1.1s';
                        if (trig === 1) {
                            document.getElementById('reliabilityfaultmanagement_l3_r2').innerText = 'RIP: e1000e_xmit+0x8a | CR2: 0x00000000 (NULL Ptr)';
                        } else {
                            document.getElementById('reliabilityfaultmanagement_l3_r2').innerText = 'RIP: native_queued_spin_lock_slowpath+0x31 (Deadlock)';
                        }
                    }
                
}
function updateLab_reliabilityfaultmanagement_4() {

                    var mtbf = parseFloat(document.getElementById('reliabilityfaultmanagement_l4_c1').value);
                    var mode = parseInt(document.getElementById('reliabilityfaultmanagement_l4_c2').value, 10);
                    var mttrHours = (mode === 1) ? (5.0 / 3600.0) : 0.25;
                    var avail = (mtbf / (mtbf + mttrHours)) * 100;
                    var downMin = (1 - (avail / 100)) * 525600;
                    if (downMin < 1) {
                        var downSec = (downMin * 60).toFixed(1);
                        document.getElementById('reliabilityfaultmanagement_l4_r1').innerText = avail.toFixed(5) + '% (Ultra-Resilient)';
                        document.getElementById('reliabilityfaultmanagement_l4_r2').innerText = downSec + ' Seconds Downtime per Year';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l4_r1').innerText = avail.toFixed(3) + '% (Degraded Resilience)';
                        document.getElementById('reliabilityfaultmanagement_l4_r2').innerText = downMin.toFixed(1) + ' Minutes Downtime per Year';
                    }
                
}
function updateLab_reliabilityfaultmanagement_5() {

                    var flips = parseFloat(document.getElementById('reliabilityfaultmanagement_l5_c1').value);
                    var ram = parseInt(document.getElementById('reliabilityfaultmanagement_l5_c2').value, 10);
                    if (ram === 1) {
                        var crashes = Math.round(flips * 0.4);
                        if (crashes < 1) crashes = 1;
                        document.getElementById('reliabilityfaultmanagement_l5_r1').innerText = crashes + ' Fatal Crashes / Silent Corruptions per Day';
                        document.getElementById('reliabilityfaultmanagement_l5_r2').innerText = 'CRITICAL: Data Corrupted Silently in Consumer RAM';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l5_r1').innerText = '0 Crashes (' + flips + ' Flips Corrected by SECDED)';
                        document.getElementById('reliabilityfaultmanagement_l5_r2').innerText = 'STABLE: Patrol Scrub Cleared Single-Bit Flips in 24h';
                    }
                
}
function updateLab_reliabilityfaultmanagement_6() {

                    var arch = parseInt(document.getElementById('reliabilityfaultmanagement_l6_c1').value, 10);
                    var flt = parseInt(document.getElementById('reliabilityfaultmanagement_l6_c2').value, 10);
                    if (arch === 1) {
                        document.getElementById('reliabilityfaultmanagement_l6_r1').innerText = '94.0 Seconds (Full Host Reboot Required)';
                        document.getElementById('reliabilityfaultmanagement_l6_r2').innerText = 'DROPPED: All Client Connections Terminated (RST)';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l6_r1').innerText = '4.2 Milliseconds (Worker Process Cycled)';
                        document.getElementById('reliabilityfaultmanagement_l6_r2').innerText = 'PRESERVED: In-Flight Requests Retried Seamlessly';
                    }
                
}
function updateLab_reliabilityfaultmanagement_7() {

                    var rate = parseFloat(document.getElementById('reliabilityfaultmanagement_l7_c1').value);
                    var eng = parseInt(document.getElementById('reliabilityfaultmanagement_l7_c2').value, 10);
                    if (eng === 1) {
                        document.getElementById('reliabilityfaultmanagement_l7_r1').innerText = 'OUTAGE: Node Panicked During Peak Load';
                        document.getElementById('reliabilityfaultmanagement_l7_r2').innerText = '82.4% (17.6% In-Flight Queries Dropped During Crash)';
                    } else {
                        document.getElementById('reliabilityfaultmanagement_l7_r1').innerText = 'PREEMPTIVE: Failure Predicted 42s Before Panic';
                        document.getElementById('reliabilityfaultmanagement_l7_r2').innerText = '100.0% (Smooth Live Migration to Cold Host)';
                    }
                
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
    updateLab_reliabilityfaultmanagement_1();
    updateLab_reliabilityfaultmanagement_2();
    updateLab_reliabilityfaultmanagement_3();
    updateLab_reliabilityfaultmanagement_4();
    updateLab_reliabilityfaultmanagement_5();
    updateLab_reliabilityfaultmanagement_6();
    updateLab_reliabilityfaultmanagement_7();
    
    var hash = window.location.hash;
    if (hash && hash.startsWith('#level-')) {
        var lvl = parseInt(hash.replace('#level-', ''), 10);
        if (lvl >= 1 && lvl <= 7) {
            switchLevel(lvl);
        }
    }
});
</script>
<footer class="cfs2-ftr">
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
