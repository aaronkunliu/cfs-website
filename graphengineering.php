<?php
// CFS Graph Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Graph Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Graph Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The rigorous mathematical science and software systems of relational network topologies: graph traversal algorithms, spectral PageRank mechanics, enterprise RDF/SPARQL knowledge graphs, Message-Passing Graph Neural Networks (GNNs), hierarchical GraphRAG community detection, and VLSI circuit hypergraph placement.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/graphengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Graph Engineering | CFS Masterclasses">
    <meta property="og:description" content="The rigorous mathematical science and software systems of relational network topologies: graph traversal algorithms, spectral PageRank mechanics, enterprise RDF/SPARQL knowledge graphs, Message-Passing Graph Neural Networks (GNNs), hierarchical GraphRAG community detection, and VLSI circuit hypergraph placement.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/graphengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php" style="color: #76b900; font-weight: 700;">Graphs <span class="univ-badge">Active</span></a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Adjacency Matrices & Spectral Laplacians to GraphRAG & Hypergraph Circuit Synthesis
    </div>
    <h1>Graph Engineering</h1>
    <p>The rigorous mathematical science and software systems of relational network topologies: graph traversal algorithms, spectral PageRank mechanics, enterprise RDF/SPARQL knowledge graphs, Message-Passing Graph Neural Networks (GNNs), hierarchical GraphRAG community detection, and VLSI circuit hypergraph placement.</p>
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

<!-- LEVEL 1: WEBS OF CONNECTION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Webs of Connection</div>
            <div class="level-subtitle">Discover how dots and lines connect everything from friend groups to subway maps, how computers find the fastest route, and why networks are everywhere.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Nodes and Edges</h3>
                <p>Think of your favorite map of the world. Cities are dots, and the roads connecting them are lines! In computer science, we call the dots Nodes (or vertices), and the connecting lines Edges.</p>
                <p>A collection of nodes and edges is called a Graph. Graphs can describe social networks (where nodes are people and edges are friendships) or the internet itself (where nodes are web pages and edges are links)!</p>
                <ul>
                    <li><strong>Node (Vertex):</strong> An individual entity, person, city, or object in a network.</li><li><strong>Edge (Link):</strong> A relationship or connection between two nodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G = (V, E) \quad (V = \text{Set of Vertices}, \ E = \text{Set of Edges})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Directed vs Undirected Connections</h3>
                <p>Some roads are two-way streets where cars can travel in both directions: this is an Undirected edge. If you are friends with someone on Facebook, you are friends with each other.</p>
                <p>Other roads are one-way streets where you can only go forward: this is a Directed edge! On Twitter or Instagram, you can follow an astronaut without the astronaut following you back.</p>
                <ul>
                    <li><strong>Undirected Edge:</strong> Symmetric connection where $(u, v) = (v, u)$.</li><li><strong>Directed Edge:</strong> Asymmetric arrow pointing strictly from source to target ($u \to v$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e = (u, v) \quad (\text{Directed: } u \to v \ne v \to u)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Finding the Shortest Path</h3>
                <p>When you use Google Maps to find the fastest way to school, the computer doesn't check every random road in the world. It uses graph pathfinding algorithms to find the path with the smallest total road length!</p>
                <p>If every road has a distance or travel time attached to it, we call it a Weighted Graph.</p>
                <ul>
                    <li><strong>Weighted Graph:</strong> A network where edges have numeric costs, distances, or capacities.</li><li><strong>Shortest Path:</strong> The route between two nodes that minimizes the sum of edge weights.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}(\text{Path}) = \sum_{e \in \text{Path}} w(e)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Interactive Graph Pathfinding Explorer</div>
            <div class="lab-subtitle">Adjust intermediate hop distances across a 4-node network to calculate shortest path cost.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Route A via Node 2 (Miles)</span><span class="ctrl-val" id="road_a_l1_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="road_a_l1" min="2" max="20" step="1" value="8" oninput="document.getElementById('road_a_l1_val').innerText = this.value + ''; updateLab_graphengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Route B Direct Highway (Miles)</span><span class="ctrl-val" id="road_b_l1_val">12</span></div>
                    <input type="range" class="ctrl-slider" id="road_b_l1" min="5" max="30" step="1" value="12" oninput="document.getElementById('road_b_l1_val').innerText = this.value + ''; updateLab_graphengineering_1();">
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
                <div class="ro-label">Optimal Selected Route</div>
                <div class="ro-val" id="best_path_l1">Route A (8 miles)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Distance Saved vs Highway</div>
                <div class="ro-val" id="miles_saved_l1">4 miles saved</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l1_q1">
            <div class="quiz-q-text">In graph theory, what is the mathematical definition of a Graph $G = (V, E)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q1', 0)">A) A pair of sets consisting of vertices (nodes) $V$ and edges (connections) $E$</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q1', 1)">B) A pie chart drawn on paper</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q1', 2)">C) A list of numbers sorted from smallest to largest</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q1', 3)">D) A 2D coordinate grid with an X and Y axis</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l1_q2">
            <div class="quiz-q-text">What is the key difference between a directed graph and an undirected graph?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q2', 0)">A) Directed graphs have edges with specific arrow directions; undirected graph edges are bidirectional</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q2', 1)">B) Directed graphs can only have 3 nodes</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q2', 2)">C) Undirected graphs do not use computers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q2', 3)">D) Directed graphs cannot be drawn</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l1_q3">
            <div class="quiz-q-text">What is a 'weighted graph'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q3', 0)">A) A graph where each edge has an associated numerical value (weight) representing cost, distance, or latency</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q3', 1)">B) A graph printed on heavy paper</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q3', 2)">C) A graph with more than 1,000 nodes</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l1_q3', 3)">D) A graph that takes up more than 1 MB of storage</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Graph Topologies Certificate</h4>
            <p>Conferred for foundational competence in node-edge representations, directed/undirected symmetries, and weighted path concepts.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: GRAPH REPRESENTATIONS & SEARCH TRAVERSALS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Graph Representations & Search Traversals</div>
            <div class="level-subtitle">Adjacency Matrices vs Adjacency Lists, Breadth-First Search (BFS), Depth-First Search (DFS), and Dijkstra's algorithm.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Adjacency Matrix vs Adjacency List</h3>
                <p>To store a graph in computer memory, we choose between two primary representations. An Adjacency Matrix is a $|V| \times |V|$ 2D grid where $A_{ij} = 1$ if an edge connects node $i$ to $j$. Checking if two nodes are connected is instant $O(1)$, but memory scales quadratically as $O(|V|^2)$.</p>
                <p>For sparse graphs (like road networks or social networks where people only have a few hundred friends out of billions), an Adjacency List stores an array of linked lists. Memory scales linearly as $O(|V| + |E|)$, saving gigabytes of RAM.</p>
                <ul>
                    <li><strong>Adjacency Matrix:</strong> $|V| \times |V|$ grid with $O(1)$ edge query but $O(|V|^2)$ memory.</li><li><strong>Adjacency List:</strong> Array of neighbor lists with optimal $O(|V| + |E|)$ memory for sparse graphs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{A}_{ij} = \begin{cases} 1 & \text{if } (v_i, v_j) \in E \\ 0 & \text{otherwise} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Breadth-First Search (BFS) vs Depth-First (DFS)</h3>
                <p>Breadth-First Search (BFS) explores a graph in concentric ripples: visiting all immediate neighbors (distance 1) before exploring neighbors' neighbors (distance 2). Using a FIFO Queue, BFS is guaranteed to find the unweighted shortest path.</p>
                <p>Depth-First Search (DFS) explores as deep as possible down a single path until hitting a dead end, then backtracks using a LIFO Stack or recursion. DFS is ideal for maze solving, topological sorting, and cycle detection.</p>
                <ul>
                    <li><strong>BFS Queue:</strong> Explores level-by-level, guarantees minimum-hop shortest path.</li><li><strong>DFS Stack:</strong> Explores down deep branches, computes connected components and topological orderings.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Time Complexity}_{\text{BFS/DFS}} = \mathcal{O}(|V| + |E|)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Dijkstra's Shortest Path Algorithm</h3>
                <p>When edges have varying positive weights (like drive times or packet latencies), BFS no longer guarantees the shortest path. Edsger Dijkstra developed the greedy shortest path algorithm in 1956.</p>
                <p>Dijkstra's algorithm maintains a Min-Priority Queue of visited nodes ordered by cumulative distance from the source. By repeatedly relaxing edges from the closest unvisited node, it computes shortest paths in $O((|V| + |E|) \log |V|)$ time.</p>
                <ul>
                    <li><strong>Edge Relaxation:</strong> If $d[u] + w(u, v) &lt; d[v]$, update $d[v] = d[u] + w(u, v)$.</li><li><strong>Priority Queue (Binary Heap):</strong> Extracts the minimum-distance unvisited node in $O(\log |V|)$ time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d[v] = \min(d[v], d[u] + w(u, v)) \quad (\text{Triangle Inequality Relaxation})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Graph Representation Memory & Traversal Lab</div>
            <div class="lab-subtitle">Compare memory footprints of Adjacency Matrix vs Adjacency List as node count $|V|$ grows.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Node Count (|V|)</span><span class="ctrl-val" id="node_count_l2_val">2000</span></div>
                    <input type="range" class="ctrl-slider" id="node_count_l2" min="100" max="10000" step="500" value="2000" oninput="document.getElementById('node_count_l2_val').innerText = this.value + ''; updateLab_graphengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Average Edges per Node ($d$)</span><span class="ctrl-val" id="avg_degree_l2_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="avg_degree_l2" min="2" max="50" step="2" value="10" oninput="document.getElementById('avg_degree_l2_val').innerText = this.value + ''; updateLab_graphengineering_2();">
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
                <div class="ro-label">Adjacency Matrix Memory</div>
                <div class="ro-val" id="mat_mem_l2">4.0 MB (O(V²))</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Adjacency List Memory</div>
                <div class="ro-val" id="list_mem_l2">0.18 MB (22x smaller)</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l2_q1">
            <div class="quiz-q-text">Why is an Adjacency List preferred over an Adjacency Matrix for massive sparse graphs like social networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q1', 0)">A) Memory scales linearly as $O(|V| + |E|)$ instead of wasting quadratic $O(|V|^2)$ memory on empty zeros</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q1', 1)">B) Adjacency lists run only on supercomputers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q1', 2)">C) Adjacency matrices cannot store directed edges</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q1', 3)">D) Adjacency lists are written in English instead of numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l2_q2">
            <div class="quiz-q-text">Which data structure does Breadth-First Search (BFS) use to explore nodes in order of shortest unweighted distance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q2', 0)">A) A FIFO (First-In, First-Out) Queue</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q2', 1)">B) A LIFO Stack</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q2', 2)">C) A Binary Search Tree</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q2', 3)">D) A Hash Table</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l2_q3">
            <div class="quiz-q-text">What fundamental condition must hold for Dijkstra's algorithm to guarantee the correct shortest path?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q3', 0)">A) All edge weights must be non-negative ($w(e) \ge 0$)</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q3', 1)">B) The graph must have no cycles</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q3', 2)">C) The graph must have an even number of nodes</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l2_q3', 3)">D) Every node must have the exact same degree</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Graph Traversal & Pathfinding Specialist</h4>
            <p>Conferred for competence in adjacency list/matrix memory complexity, BFS/DFS traversal mechanics, and Dijkstra's shortest-path relaxation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CENTRALITY METRICS & SPECTRAL GRAPH THEORY -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Centrality Metrics & Spectral Graph Theory</div>
            <div class="level-subtitle">Degree, Betweenness, Closeness centrality, PageRank random walks, and the Graph Laplacian $\mathbf{L} = \mathbf{D} - \mathbf{A}$.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Network Centrality Metrics</h3>
                <p>Not all nodes in a network are equally influential. Centrality metrics quantify structural importance: Degree Centrality measures direct connections ($C_D(v) = \text{deg}(v)$).</p>
                <p>Betweenness Centrality measures how often a node acts as a bridge along the shortest paths between all other node pairs. A node with high betweenness controls information flow and communication bottlenecks.</p>
                <ul>
                    <li><strong>Betweenness Centrality:</strong> $C_B(v) = \sum_{s \ne v \ne t} \frac{\sigma_{st}(v)}{\sigma_{st}}$.</li><li><strong>Closeness Centrality:</strong> Reciprocal of the sum of shortest distances to all other nodes ($C_C(v) = \frac{N-1}{\sum_u d(v, u)}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_B(v) = \sum_{s \ne v \ne t} \frac{\sigma_{st}(v)}{\sigma_{st}} \quad (\sigma_{st} = \text{Shortest paths between } s \text{ and } t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The PageRank Algorithm</h3>
                <p>Larry Page and Sergey Brin founded Google by modeling web surfing as a Markov random walk over the world wide web graph. A page is important if other important pages link to it.</p>
                <p>PageRank simulates a surfer who follows random hyperlinks with probability $d$ (damping factor, typically 0.85) and teleports to a completely random webpage with probability $1 - d$. The stationary distribution of this Markov chain yields the PageRank score vector $\mathbf{r}$.</p>
                <ul>
                    <li><strong>Damping Factor ($d$):</strong> Balances following links ($d=0.85$) vs random uniform teleportation ($0.15$).</li><li><strong>Power Iteration:</strong> Iteratively computing $\mathbf{r}^{(t+1)} = \mathbf{M} \mathbf{r}^{(t)}$ until convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{r} = \left( \frac{1 - d}{N} \mathbf{1} + d \mathbf{M} \right) \mathbf{r}, \quad r_i = \frac{1-d}{N} + d \sum_{j \in \text{In}(i)} \frac{r_j}{\text{OutDeg}(j)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Graph Laplacian Matrix ($\mathbf{L} = \mathbf{D} - \mathbf{A}$)</h3>
                <p>Spectral graph theory analyzes the eigenvalues and eigenvectors of matrices associated with the graph. The Degree Matrix $\mathbf{D}$ is a diagonal matrix of node degrees ($D_{ii} = \sum_j A_{ij}$).</p>
                <p>The Graph Laplacian is defined as $\mathbf{L} = \mathbf{D} - \mathbf{A}$. The Laplacian is symmetric and positive semi-definite. The number of zero eigenvalues ($\lambda = 0$) equals the number of connected components in the graph!</p>
                <ul>
                    <li><strong>Fiedler Vector ($\lambda_2$):</strong> The second smallest eigenvalue (algebraic connectivity) and its eigenvector partition the graph into two balanced communities.</li><li><strong>Quadratic Energy:</strong> $\mathbf{x}^T \mathbf{L} \mathbf{x} = \frac{1}{2} \sum_{(i, j) \in E} (x_i - x_j)^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{L} = \mathbf{D} - \mathbf{A}, \quad \mathbf{x}^T \mathbf{L} \mathbf{x} = \sum_{(i, j) \in E} (x_i - x_j)^2 \ge 0$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">PageRank Random Walk & Damping Factor Lab</div>
            <div class="lab-subtitle">Observe how tuning the damping factor $d$ alters the rank distribution and prevents spider-trap rank sinks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Factor ($d$)</span><span class="ctrl-val" id="damp_d_l3_val">0.85</span></div>
                    <input type="range" class="ctrl-slider" id="damp_d_l3" min="0.5" max="0.95" step="0.05" value="0.85" oninput="document.getElementById('damp_d_l3_val').innerText = this.value + ''; updateLab_graphengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hub In-Degree Connections</span><span class="ctrl-val" id="in_links_l3_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="in_links_l3" min="1" max="20" step="1" value="8" oninput="document.getElementById('in_links_l3_val').innerText = this.value + ''; updateLab_graphengineering_3();">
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
                <div class="ro-label">Central Hub PageRank</div>
                <div class="ro-val" id="hub_rank_l3">0.385 (Top Rank)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Teleport Probability ($1 - d$)</div>
                <div class="ro-val" id="rand_tele_l3">15.0%</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l3_q1">
            <div class="quiz-q-text">What does the second smallest eigenvalue ($\lambda_2$) of the Graph Laplacian $\mathbf{L} = \mathbf{D} - \mathbf{A}$ represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q1', 0)">A) The algebraic connectivity of the graph; its eigenvector (Fiedler vector) defines the optimal graph partition</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q1', 1)">B) The total number of edges in the graph</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q1', 2)">C) The speed of light in silicon</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q1', 3)">D) The number of isolated nodes</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l3_q2">
            <div class="quiz-q-text">Why does the PageRank algorithm include a damping factor $d$ (typically 0.85)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q2', 0)">A) To allow random teleportation, preventing random walks from getting permanently trapped in dead-ends and spider traps</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q2', 1)">B) To make the algorithm run 15% slower</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q2', 2)">C) To round all scores to whole numbers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q2', 3)">D) To hide private websites</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l3_q3">
            <div class="quiz-q-text">What does Betweenness Centrality measure for a given node $v$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q3', 0)">A) The fraction of all all-pairs shortest paths in the network that pass through node $v$</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q3', 1)">B) The total number of direct connections node $v$ has</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q3', 2)">C) The physical distance of node $v$ from the power supply</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l3_q3', 3)">D) The alphabetical order of node $v$'s label</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Spectral Graph Theory & Centrality Analyst</h4>
            <p>Conferred for mastery of betweenness/closeness centrality metrics, PageRank power iteration, and Graph Laplacian eigendecompositions.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: KNOWLEDGE GRAPHS & SEMANTIC TRIPLES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Knowledge Graphs & Semantic Triples</div>
            <div class="level-subtitle">Resource Description Framework (RDF), Subject-Predicate-Object triples, SPARQL query language, and Neo4j labeled property graphs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Semantic Triples & RDF Data Models</h3>
                <p>Traditional databases store data in rigid tabular schemas that fracture when relationships become complex. The Resource Description Framework (RDF) represents all human and machine knowledge as atomic Subject-Predicate-Object statements called Triples.</p>
                <p>For example: <code>(TimCook, CEO_Of, Apple)</code> or <code>(Apple, Headquartered_In, Cupertino)</code>. Every entity and relation is identified by a globally unique Uniform Resource Identifier (URI), creating an interconnected Web of Linked Open Data.</p>
                <ul>
                    <li><strong>Semantic Triple:</strong> Fundamental knowledge atom composed of $\langle \text{Subject}, \text{Predicate}, \text{Object} \rangle$.</li><li><strong>URI (Uniform Resource Identifier):</strong> Unique global address disambiguating entities (e.g. <code>http://dbpedia.org/resource/Apple_Inc.</code>).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{KG} = \{\langle s, p, o \rangle \mid s \in \mathcal{E}, \ p \in \mathcal{R}, \ o \in (\mathcal{E} \cup \mathcal{L})\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>SPARQL Query Language & Graph Patterns</h3>
                <p>SPARQL (SPARQL Protocol and RDF Query Language) is the SQL of Knowledge Graphs. Instead of joining relational tables, SPARQL matches graph patterns containing variable placeholders.</p>
                <p>A query like: <code>SELECT ?person WHERE { ?person :worksFor :Apple . ?person :livesIn :California }</code> executes subgraph isomorphism matching across millions of semantic triples in milliseconds.</p>
                <ul>
                    <li><strong>Basic Graph Pattern (BGP):</strong> Set of triple patterns with shared variables to bind during graph matching.</li><li><strong>Graph Federation:</strong> Querying multiple external knowledge endpoints (Wikidata, DBpedia) simultaneously in one query.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Match: } \mathcal{Q} = \{ (?x, \text{:locatedIn}, \text{:California}), (?x, \text{:foundedBy}, ?y) \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Labeled Property Graphs (LPG) & Neo4j</h3>
                <p>While RDF is strictly standardized for academic ontology reasoning, industrial engineering favors Labeled Property Graphs (LPG, e.g. Neo4j). In an LPG, nodes have labels (e.g. <code>:Person</code>, <code>:Company</code>) and internal key-value property maps (<code>name: 'Alice', age: 30</code>).</p>
                <p>Relationships also carry labels and rich properties (<code>[:TRANSACTED {amount: $500, date: '2026-09-14'}]</code>). Neo4j's Cypher query language provides intuitive ASCII-art pattern matching: <code>MATCH (u:User)-[r:TRANSFERRED]-&gt;(m:Merchant) RETURN u, r</code>.</p>
                <ul>
                    <li><strong>Labeled Property Graph:</strong> Nodes and edges both carry arbitrary key-value attribute maps.</li><li><strong>Cypher Language:</strong> Declarative graph pattern matching syntax (<code>(node)-[:REL]-&gt;(node)</code>).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cypher: } \texttt{MATCH (a:Person)-[:KNOWS]->(b:Person) WHERE a.age > 25 RETURN b.name}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">SPARQL Subgraph Pattern Matching Lab</div>
            <div class="lab-subtitle">Simulate triple matching complexity across a 1,000,000-triple Knowledge Graph as constraint filters increase.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Triples in Store ($N$ Millions)</span><span class="ctrl-val" id="triples_n_l4_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="triples_n_l4" min="1" max="50" step="5" value="10" oninput="document.getElementById('triples_n_l4_val').innerText = this.value + ''; updateLab_graphengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Joined Triple Patterns</span><span class="ctrl-val" id="bgp_patterns_l4_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="bgp_patterns_l4" min="1" max="5" step="1" value="3" oninput="document.getElementById('bgp_patterns_l4_val').innerText = this.value + ''; updateLab_graphengineering_4();">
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
                <div class="ro-label">Query Execution Latency</div>
                <div class="ro-val" id="match_time_l4">4.2 ms (Index Scan)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Filtered Result Candidates</div>
                <div class="ro-val" id="res_card_l4">142 Entities Found</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l4_q1">
            <div class="quiz-q-text">What are the three components of a semantic triple in the RDF Knowledge Graph standard?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q1', 0)">A) Subject, Predicate, and Object</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q1', 1)">B) HTML, CSS, and JavaScript</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q1', 2)">C) IP Address, Port, and Protocol</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q1', 3)">D) Row, Column, and Table</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l4_q2">
            <div class="quiz-q-text">What query language is the W3C standard for querying RDF Knowledge Graphs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q2', 0)">A) SPARQL</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q2', 1)">B) SQL</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q2', 2)">C) GraphQL</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q2', 3)">D) Regex</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l4_q3">
            <div class="quiz-q-text">What distinctive feature characterizes a Labeled Property Graph (LPG) like Neo4j compared to basic RDF?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q3', 0)">A) Both nodes and directed relationships can store arbitrary key-value properties and attributes directly on the elements</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q3', 1)">B) It only works on numbers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q3', 2)">C) It has no edges</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l4_q3', 3)">D) It deletes data when closed</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Knowledge Graph & Semantic Systems Architect</h4>
            <p>Conferred for mastery of RDF semantic triples, SPARQL pattern matching engines, and Neo4j Labeled Property Graph implementations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: GRAPH NEURAL NETWORKS (GNNS) & MESSAGE PASSING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Graph Neural Networks (GNNs) & Message Passing</div>
            <div class="level-subtitle">Message Passing Neural Networks (MPNN), Graph Convolutional Networks (GCN), Graph Attention Networks (GAT), and over-smoothing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Message Passing Neural Networks (MPNN)</h3>
                <p>Standard deep learning models assume inputs are Euclidean grids (images) or sequences (text). Graph Neural Networks (GNNs) operate directly on irregular non-Euclidean graph topologies using the Message Passing paradigm.</p>
                <p>In each GNN layer, every node $v$ executes three operations: 1) Message: computes messages $m_{u \to v}$ from all adjacent neighbors $u \in \mathcal{N}(v)$, 2) Aggregate: aggregates incoming messages via a permutation-invariant operator (Sum, Mean, Max), and 3) Update: updates its own node embedding $\mathbf{h}_v^{(l+1)}$ using a neural network.</p>
                <ul>
                    <li><strong>Permutation Invariance:</strong> The aggregation operator must produce the same result regardless of the order in which neighbors are listed.</li><li><strong>Receptive Field:</strong> Stacking $K$ message-passing layers allows each node to aggregate information from its $K$-hop neighborhood.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{h}_v^{(l+1)} = \text{UPDATE}^{(l)}\left(\mathbf{h}_v^{(l)}, \bigoplus_{u \in \mathcal{N}(v)} \text{MESSAGE}^{(l)}(\mathbf{h}_v^{(l)}, \mathbf{h}_u^{(l)}, \mathbf{e}_{uv})\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Graph Convolutional Networks (GCN)</h3>
                <p>Kipf and Welling (2016) introduced Graph Convolutional Networks (GCN), defining a first-order localized spectral approximation. GCN normalizes the adjacency matrix by node degrees to prevent nodes with high degrees from blowing up feature magnitudes.</p>
                <p>The GCN layer equation multiplies the symmetrically normalized adjacency matrix $\mathbf{\tilde{D}}^{-1/2} \mathbf{\tilde{A}} \mathbf{\tilde{D}}^{-1/2}$ by the feature matrix $\mathbf{H}^{(l)}$ and learnable weight matrix $\mathbf{W}^{(l)}$, followed by non-linear activation $\sigma$.</p>
                <ul>
                    <li><strong>Self-Loops ($\mathbf{\tilde{A}} = \mathbf{A} + \mathbf{I}$):</strong> Ensures each node retains its own features during message aggregation.</li><li><strong>Symmetric Normalization:</strong> $\tilde{A}_{ij} / \sqrt{\tilde{D}_{ii} \tilde{D}_{jj}}$ balances signals across dense hubs and sparse leaves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{H}^{(l+1)} = \sigma\left( \mathbf{\tilde{D}}^{-\frac{1}{2}} \mathbf{\tilde{A}} \mathbf{\tilde{D}}^{-\frac{1}{2}} \mathbf{H}^{(l)} \mathbf{W}^{(l)} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Graph Attention Networks (GAT) & Over-Smoothing</h3>
                <p>GCN treats all neighbors equally according to graph degree. Veličković et al. (2017) introduced Graph Attention Networks (GAT), applying self-attention coefficients $\alpha_{ij}$ to learn which neighbors are most important dynamically.</p>
                <p>A fundamental disease in deep GNNs is Over-Smoothing: as layer depth increases ($K &gt; 4$), repeatedly averaging neighbor features causes all node embeddings across the entire graph to converge toward the exact same uniform average vector, destroying discriminative power.</p>
                <ul>
                    <li><strong>Graph Attention ($\alpha_{ij}$):</strong> Softmax-normalized attention scores weighting incoming neighbor messages.</li><li><strong>Over-Smoothing Mitigation:</strong> Jumping Knowledge networks, DropEdge regularization, and residual skip connections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha_{ij} = \frac{\exp\left(\text{LeakyReLU}\left(\mathbf{a}^T [\mathbf{W}\mathbf{h}_i \parallel \mathbf{W}\mathbf{h}_j]\right)\right)}{\sum_{k \in \mathcal{N}(i)} \exp\left(\text{LeakyReLU}\left(\mathbf{a}^T [\mathbf{W}\mathbf{h}_i \parallel \mathbf{W}\mathbf{h}_k]\right)\right)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">GNN Depth & Over-Smoothing Simulator</div>
            <div class="lab-subtitle">Observe how stacking message-passing layers expands receptive field but triggers over-smoothing embedding collapse.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>GNN Layer Depth ($K$)</span><span class="ctrl-val" id="gnn_layers_l5_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="gnn_layers_l5" min="1" max="12" step="1" value="3" oninput="document.getElementById('gnn_layers_l5_val').innerText = this.value + ''; updateLab_graphengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Residual Skip Connections Active</span><span class="ctrl-val" id="skip_conn_l5_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="skip_conn_l5" min="0" max="1" step="1" value="0" oninput="document.getElementById('skip_conn_l5_val').innerText = this.value + ''; updateLab_graphengineering_5();">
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
                <div class="ro-label">Node Receptive Field</div>
                <div class="ro-val" id="receptive_l5">3-hop Neighborhood</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Diversity Status</div>
                <div class="ro-val" id="smooth_status_l5">Optimal Discrimination</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l5_q1">
            <div class="quiz-q-text">Why must the aggregation function in a Message Passing Neural Network (MPNN) be permutation-invariant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q1', 0)">A) Graphs have no canonical ordering of neighboring nodes; swapping the order of neighbors must not alter the output</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q1', 1)">B) To make calculations run in parallel</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q1', 2)">C) Because neural networks cannot add numbers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q1', 3)">D) It is required by GPU hardware manufacturers</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l5_q2">
            <div class="quiz-q-text">What is 'over-smoothing' in deep Graph Neural Networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q2', 0)">A) Repeated neighbor averaging across many layers causes all node embeddings to converge to the same uniform representation</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q2', 1)">B) Polishing the silicon die too smoothly</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q2', 2)">C) Removing too many edges from the graph</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q2', 3)">D) When the loss function reaches zero too fast</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l5_q3">
            <div class="quiz-q-text">How does a Graph Attention Network (GAT) improve on a standard Graph Convolutional Network (GCN)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q3', 0)">A) Learns dynamic attention weights $\alpha_{ij}$ to focus on important neighbors rather than treating all neighbors according to static degree</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q3', 1)">B) It uses recurrent LSTM loops instead of layers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q3', 2)">C) It only processes 2 nodes at a time</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l5_q3', 3)">D) It converts the graph into a JPEG image</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Graph Neural Networks & Message-Passing Scientist</h4>
            <p>Conferred for advanced research mastery of MPNN message-passing frameworks, GCN spectral convolutions, GAT attention heads, and over-smoothing regularization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: GRAPHRAG & HIERARCHICAL COMMUNITY RETRIEVAL -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">GraphRAG & Hierarchical Community Retrieval</div>
            <div class="level-subtitle">Knowledge graph extraction from unstructured text, Leiden community detection, GraphRAG global summaries, and multi-hop reasoning.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Limits of Baseline Vector RAG</h3>
                <p>Baseline vector RAG retrieves individual isolated text chunks based on semantic similarity. While effective for simple fact lookups ('What is the capital of France?'), it completely fails on global sensemaking queries ('What are the main themes across this entire 10,000-page dataset?').</p>
                <p>Vector RAG suffers from fragmented context: it cannot connect the dots across multi-hop reasoning chains where entity A connects to B in chapter 1, and B connects to C in chapter 10. GraphRAG solves this by building an explicit knowledge graph over the entire corpus.</p>
                <ul>
                    <li><strong>Global Query Failure:</strong> Vector search cannot summarize themes that span millions of scattered chunks.</li><li><strong>Multi-Hop Disconnection:</strong> Inability to traverse associative chains across disparate documents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Vector RAG Failure: } \text{Query}(\text{'Summarize Themes'}) \implies \text{Random top-}k \text{ chunks (Incomplete)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Hierarchical Leiden Community Detection</h3>
                <p>Microsoft's GraphRAG pipeline extracts entities and relationships from raw text, building a dense knowledge graph. It then partitions this graph into hierarchical clusters using the Leiden community detection algorithm.</p>
                <p>Leiden optimizes modularity while guaranteeing that all communities are well-connected without disconnected sub-fragments. Communities are structured in a multi-level hierarchy: Level 0 (fine-grained local clusters) $\to$ Level 1 (intermediate topics) $\to$ Level 2 (macro thematic domains).</p>
                <ul>
                    <li><strong>Leiden Algorithm:</strong> Fast community detection guaranteeing connected partitions with optimal modularity.</li><li><strong>Hierarchical Clustering:</strong> Organizing knowledge into nested multi-scale thematic communities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{H}_{\text{communities}} = \{\mathcal{C}_1^{(L)}, \mathcal{C}_2^{(L)}, \dots\} \quad (\text{Leiden Modularity Optimization})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>GraphRAG Dual Search: Local vs Global</h3>
                <p>GraphRAG provides two complementary retrieval modes: 1) Local Search: for entity-specific queries, it retrieves the entity node, its immediate 1-hop neighbor subgraph, and associated raw text chunks.</p>
                <p>2) Global Search: for thematic holistic queries, the LLM pre-generates community summaries for every cluster in the hierarchy. At query time, it evaluates all community summaries in parallel and synthesizes an exhaustive, evidence-backed global report.</p>
                <ul>
                    <li><strong>Local Search:</strong> Subgraph neighborhood traversal for pinpoint entity reasoning.</li><li><strong>Global Search:</strong> Map-Reduce over hierarchical community summaries for macro-thematic synthesis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Global Answer} = \text{Reduce}\left( \bigoplus_{c \in \text{Communities}} \text{Map}(\text{Query}, \text{Summary}_c) \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">GraphRAG Hierarchical Community Summary Lab</div>
            <div class="lab-subtitle">Compare query comprehensiveness between standard Vector RAG vs GraphRAG hierarchical community search.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Corpus Document Volume (Pages)</span><span class="ctrl-val" id="doc_vol_l6_val">800</span></div>
                    <input type="range" class="ctrl-slider" id="doc_vol_l6" min="100" max="2000" step="100" value="800" oninput="document.getElementById('doc_vol_l6_val').innerText = this.value + ''; updateLab_graphengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Leiden Community Hierarchy Level</span><span class="ctrl-val" id="comm_level_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="comm_level_l6" min="0" max="2" step="1" value="1" oninput="document.getElementById('comm_level_l6_val').innerText = this.value + ''; updateLab_graphengineering_6();">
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
                <div class="ro-label">Global Theme Coverage</div>
                <div class="ro-val" id="theme_cov_l6">94.5% Comprehensive</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Multi-Hop Reasoning Depth</div>
                <div class="ro-val" id="multihop_l6">4-Hop Graph Traverse</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l6_q1">
            <div class="quiz-q-text">Why does Microsoft's GraphRAG outperform baseline Vector RAG on global holistic queries (e.g. 'What are the main themes of this corpus?')?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q1', 0)">A) It pre-builds hierarchical community summaries using Leiden clustering, allowing map-reduce synthesis across all thematic clusters</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q1', 1)">B) It uses faster GPU cooling fans</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q1', 2)">C) It translates text into vector images</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q1', 3)">D) It randomly picks 100 pages</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l6_q2">
            <div class="quiz-q-text">What advantage does the Leiden community detection algorithm have over the older Louvain algorithm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q2', 0)">A) Leiden guarantees that all discovered communities are well-connected, eliminating disconnected or fragmented sub-clusters</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q2', 1)">B) Leiden deletes all edges in the graph</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q2', 2)">C) Leiden runs only on quantum computers</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q2', 3)">D) Leiden requires zero CPU memory</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l6_q3">
            <div class="quiz-q-text">In GraphRAG, what does 'Local Search' retrieve to answer an entity-specific question?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q3', 0)">A) The entity node, its immediate 1-hop neighbor subgraph, connecting relationship descriptions, and linked text chunks</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q3', 1)">B) A random paragraph from the first page</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q3', 2)">C) The user's location via GPS</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l6_q3', 3)">D) The server's IP address</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: GraphRAG & Hierarchical Community Systems Specialist</h4>
            <p>Conferred for advanced research mastery of corpus knowledge graph construction, Leiden community hierarchies, and GraphRAG dual search architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: HYPERGRAPH INTELLIGENCE & VLSI CIRCUIT SYNTHESIS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Hypergraph Intelligence & VLSI Circuit Synthesis</div>
            <div class="level-subtitle">Hypergraph netlists, multi-pin nets, hMetis recursive partitioning, spectral placement, and analog circuit graph synthesis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Hypergraphs in Electronic Design Automation (EDA)</h3>
                <p>In standard graphs, an edge connects exactly two nodes. But in semiconductor circuit design, an electrical signal wire (a net) connects one output pin to dozens or hundreds of input gate pins simultaneously! This is a Hypergraph.</p>
                <p>A Hypergraph $H = (V, E)$ consists of vertices $V$ (standard cell logic gates) and Hyperedges $E$, where each hyperedge is an arbitrary subset of vertices $e_i \subseteq V$. Standard graph algorithms fail on circuits without hypergraph modeling.</p>
                <ul>
                    <li><strong>Hyperedge:</strong> A connection spanning an arbitrary number of nodes ($|e| \ge 2$).</li><li><strong>Circuit Netlist:</strong> Verilog gate-level structural description represented as a directed hypergraph.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H = (V, E), \quad e_k = \{v_{k, 1}, v_{k, 2}, \dots, v_{k, m}\} \subseteq V \quad (\text{Multi-pin Net})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Hypergraph Partitioning & hMetis</h3>
                <p>Modern chips contain tens of billions of gates. To place and route them across multi-die chiplets or physical hierarchies, EDA engines must partition the hypergraph into $k$ balanced parts while minimizing the number of cut hyperedges (the Hypergraph Cut).</p>
                <p>The hMetis algorithm achieves multilevel hypergraph partitioning: 1) Coarsening: collapsing hyperedges to reduce problem size by 100x, 2) Initial Partitioning: optimizing small core via Kernighan-Lin or Fiduccia-Mattheyses heuristics, and 3) Uncoarsening & Refinement.</p>
                <ul>
                    <li><strong>Hyperedge Cut Metric:</strong> $\text{Cut}(P) = \sum_{e \in E, |\text{parts}(e)| &gt; 1} w(e)$.</li><li><strong>Multilevel Coarsening:</strong> Successively merging vertices to optimize global placement hierarchy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathcal{P}} \sum_{e \in E} w(e) \cdot (|\{p \in \mathcal{P} \mid e \cap p \ne \emptyset\}| - 1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Spectral Placement & Half-Perimeter Wirelength (HPWL)</h3>
                <p>Global placement calculates optimal $(x, y)$ coordinates for 50 billion gates to minimize Half-Perimeter Wirelength (HPWL): $\text{HPWL}(e) = (x_{\max} - x_{\min}) + (y_{\max} - y_{\min})$.</p>
                <p>Because HPWL is non-differentiable, spectral and analytical placers (e.g. ePlace, DREAMPlace) use Poisson electrostatic analogies and the Hypergraph Laplacian to solve continuous optimization on GPU clusters in minutes.</p>
                <ul>
                    <li><strong>Half-Perimeter Wirelength (HPWL):</strong> Bounding-box perimeter estimating routing wire length.</li><li><strong>Electrostatic Analogy:</strong> Modeling gates as charged particles repelling each other to achieve uniform density.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HPWL}(e) = \max_{u, v \in e} |x_u - x_v| + \max_{u, v \in e} |y_u - y_v|$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Hypergraph Netlist Partitioning & HPWL Lab</div>
            <div class="lab-subtitle">Simulate hMetis multilevel hypergraph partitioning and calculate wirelength reduction across chiplet boundaries.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Count ($V$ Millions)</span><span class="ctrl-val" id="gates_m_l7_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="gates_m_l7" min="1" max="50" step="5" value="10" oninput="document.getElementById('gates_m_l7_val').innerText = this.value + ''; updateLab_graphengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chiplet Partitions ($k$)</span><span class="ctrl-val" id="chiplets_k_l7_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="chiplets_k_l7" min="2" max="8" step="2" value="4" oninput="document.getElementById('chiplets_k_l7_val').innerText = this.value + ''; updateLab_graphengineering_7();">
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
                <div class="ro-label">Inter-Chiplet Cut Hyperedges</div>
                <div class="ro-val" id="cut_hyper_l7">14,200 D2D Wires</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total HPWL Wirelength Saved</div>
                <div class="ro-val" id="hpwl_save_l7">34.2% wirelength reduction</div>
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
        <div class="quiz-q-wrap" id="q-graphengineering_l7_q1">
            <div class="quiz-q-text">Why must VLSI circuit netlists be modeled as Hypergraphs rather than standard graphs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q1', 0)">A) An electrical wire net connects a driving gate output to multiple receiving input pins simultaneously (multi-pin nets)</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q1', 1)">B) Circuits only operate in 4 dimensions</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q1', 2)">C) Standard graphs cannot represent electricity</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q1', 3)">D) Hypergraphs are cheaper to manufacture</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l7_q2">
            <div class="quiz-q-text">What metric does modern semiconductor EDA software use to estimate total routing interconnect length during placement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q2', 0)">A) Half-Perimeter Wirelength (HPWL)</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q2', 1)">B) Euclidean distance between chip corners</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q2', 2)">C) The circumference of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q2', 3)">D) The thickness of the metal layers</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-graphengineering_l7_q3">
            <div class="quiz-q-text">What are the three phases of the multilevel hMetis hypergraph partitioning algorithm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q3', 0)">A) Coarsening, Initial Partitioning, and Uncoarsening & Refinement</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q3', 1)">B) Encoding, Decoding, and Quantization</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q3', 2)">C) Compiling, Linking, and Executing</button>                <button class="quiz-option" onclick="checkQuiz('graphengineering_l7_q3', 3)">D) Etching, Polishing, and Packaging</button>
            </div>
            <div class="quiz-explanation" id="exp-graphengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Graph Systems & Topological Intelligence Fellow</h4>
            <p>Conferred for lifetime visionary leadership in graph mathematics: from spectral Laplacians and enterprise SPARQL knowledge graphs to Graph Neural Networks, hierarchical GraphRAG, and VLSI circuit hypergraph synthesis.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgrp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Graph Systems & Topological Intelligence Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-GRP-L1-00000000-VERIFIED</div>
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
    "graphengineering_l1_q1": {
        "correct": 0,
        "exp": "A graph $G = (V, E)$ is formally defined by a set of vertices $V$ and a set of connecting edges $E$."
    },
    "graphengineering_l1_q2": {
        "correct": 0,
        "exp": "Directed edges indicate a one-way relationship from source to target, while undirected edges are symmetric."
    },
    "graphengineering_l1_q3": {
        "correct": 0,
        "exp": "Weighted graphs assign numeric values to edges, enabling shortest-path, minimum-spanning-tree, and flow calculations."
    },
    "graphengineering_l2_q1": {
        "correct": 0,
        "exp": "For sparse networks where $|E| \\ll |V|^2$, an adjacency list consumes vastly less memory by storing only existent connections."
    },
    "graphengineering_l2_q2": {
        "correct": 0,
        "exp": "BFS relies on a FIFO queue to process vertices in the exact chronological order of their distance from the source."
    },
    "graphengineering_l2_q3": {
        "correct": 0,
        "exp": "Dijkstra's greedy choice assumes that path distances monotonically increase; negative edge weights require the Bellman-Ford algorithm."
    },
    "graphengineering_l3_q1": {
        "correct": 0,
        "exp": "The Fiedler value $\\lambda_2$ quantifies how easily a graph can be partitioned into disconnected components, with its eigenvector providing optimal bi-partition coordinates."
    },
    "graphengineering_l3_q2": {
        "correct": 0,
        "exp": "The damping factor ensures the transition matrix is irreducible and aperiodic (Perron-Frobenius theorem), guaranteeing convergence to a unique stationary distribution."
    },
    "graphengineering_l3_q3": {
        "correct": 0,
        "exp": "Betweenness centrality measures how frequently a node falls on the shortest path between all other pairs of nodes, identifying bridge routers and informational bottlenecks."
    },
    "graphengineering_l4_q1": {
        "correct": 0,
        "exp": "The Resource Description Framework (RDF) structures all statements into atomic $\\langle \\text{Subject}, \\text{Predicate}, \\text{Object} \\rangle$ triples."
    },
    "graphengineering_l4_q2": {
        "correct": 0,
        "exp": "SPARQL is the standard graph query language designed to execute pattern matching across distributed RDF knowledge graphs."
    },
    "graphengineering_l4_q3": {
        "correct": 0,
        "exp": "Labeled Property Graphs allow rich metadata properties (e.g. weights, timestamps, attributes) to be stored directly on both nodes and edges."
    },
    "graphengineering_l5_q1": {
        "correct": 0,
        "exp": "Neighbors in an irregular graph have no inherent order; operations like Sum, Mean, or Max guarantee that neighbor ordering does not change the updated embedding."
    },
    "graphengineering_l5_q2": {
        "correct": 0,
        "exp": "Over-smoothing occurs when stacking many GNN layers washes out local distinctiveness, collapsing all node vectors to the global stationary average."
    },
    "graphengineering_l5_q3": {
        "correct": 0,
        "exp": "GAT incorporates self-attention mechanisms, assigning learnable anisotropic weights to neighbor edges based on their relative feature content."
    },
    "graphengineering_l6_q1": {
        "correct": 0,
        "exp": "GraphRAG pre-generates structured summaries for hierarchical graph communities, allowing holistic queries to aggregate knowledge across the entire dataset."
    },
    "graphengineering_l6_q2": {
        "correct": 0,
        "exp": "The Leiden algorithm fixes a known defect in Louvain where communities could become disconnected or weakly linked internally."
    },
    "graphengineering_l6_q3": {
        "correct": 0,
        "exp": "Local search extracts the targeted entity node and its surrounding subgraph neighborhood, providing rich structured context."
    },
    "graphengineering_l7_q1": {
        "correct": 0,
        "exp": "Circuit nets frequently branch to drive multiple gate inputs at once; a hyperedge connects an arbitrary subset of nodes, accurately capturing multi-pin nets."
    },
    "graphengineering_l7_q2": {
        "correct": 0,
        "exp": "HPWL computes the bounding box half-perimeter of all pins on each net, serving as the universal surrogate for routing wirelength."
    },
    "graphengineering_l7_q3": {
        "correct": 0,
        "exp": "Multilevel partitioning algorithms coarsen the hypergraph by collapsing vertices, partition the small core, and refine the cut as the graph is uncoarsened."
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
        "title": "Junior Graph Topologies Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in node-edge representations, directed/undirected symmetries, and weighted path concepts."
    },
    "2": {
        "title": "Graph Traversal & Pathfinding Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in adjacency list/matrix memory complexity, BFS/DFS traversal mechanics, and Dijkstra's shortest-path relaxation."
    },
    "3": {
        "title": "Spectral Graph Theory & Centrality Analyst",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of betweenness/closeness centrality metrics, PageRank power iteration, and Graph Laplacian eigendecompositions."
    },
    "4": {
        "title": "Knowledge Graph & Semantic Systems Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of RDF semantic triples, SPARQL pattern matching engines, and Neo4j Labeled Property Graph implementations."
    },
    "5": {
        "title": "Graph Neural Networks & Message-Passing Scientist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for advanced research mastery of MPNN message-passing frameworks, GCN spectral convolutions, GAT attention heads, and over-smoothing regularization."
    },
    "6": {
        "title": "GraphRAG & Hierarchical Community Systems Specialist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of corpus knowledge graph construction, Leiden community hierarchies, and GraphRAG dual search architectures."
    },
    "7": {
        "title": "Distinguished Graph Systems & Topological Intelligence Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in graph mathematics: from spectral Laplacians and enterprise SPARQL knowledge graphs to Graph Neural Networks, hierarchical GraphRAG, and VLSI circuit hypergraph synthesis."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsgrp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-GRP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_graphengineering_1() {

                        const a = parseFloat(document.getElementById('road_a_l1').value);
                        const b = parseFloat(document.getElementById('road_b_l1').value);
                        let best = '';
                        let saved = '';
                        if (a < b) {
                            best = 'Route A (' + a + ' miles)';
                            saved = (b - a) + ' miles saved vs Highway';
                        } else if (b < a) {
                            best = 'Route B (' + b + ' miles)';
                            saved = (a - b) + ' miles saved vs Node 2';
                        } else {
                            best = 'Both Routes Equal (' + a + ' miles)';
                            saved = '0 miles difference';
                        }
                        document.getElementById('best_path_l1').textContent = best;
                        document.getElementById('miles_saved_l1').textContent = saved;
                    
}
function updateLab_graphengineering_2() {

                        const v = parseFloat(document.getElementById('node_count_l2').value);
                        const d = parseFloat(document.getElementById('avg_degree_l2').value);
                        const e = (v * d) / 2;
                        // Matrix: V * V * 1 byte
                        const mat_bytes = v * v;
                        const mat_mb = (mat_bytes / (1024 * 1024)).toFixed(1);
                        // List: V * 8 bytes (pointers) + 2 * E * 8 bytes (edge nodes)
                        const list_bytes = (v * 8) + (2 * e * 8);
                        const list_mb = (list_bytes / (1024 * 1024)).toFixed(2);
                        const ratio = (mat_bytes / list_bytes).toFixed(0);
                        document.getElementById('mat_mem_l2').textContent = mat_mb + ' MB (O(V²))';
                        document.getElementById('list_mem_l2').textContent = list_mb + ' MB (' + ratio + 'x smaller)';
                    
}
function updateLab_graphengineering_3() {

                        const d = parseFloat(document.getElementById('damp_d_l3').value);
                        const links = parseFloat(document.getElementById('in_links_l3').value);
                        const tele = ((1 - d) * 100).toFixed(1);
                        // Simplified 3-tier PageRank estimation
                        const rank = (((1 - d) / 10) + d * (links / (links + 5)) * 0.45).toFixed(3);
                        document.getElementById('hub_rank_l3').textContent = rank + ' (Top Rank)';
                        document.getElementById('rand_tele_l3').textContent = tele + '%';
                    
}
function updateLab_graphengineering_4() {

                        const n = parseFloat(document.getElementById('triples_n_l4').value);
                        const p = parseFloat(document.getElementById('bgp_patterns_l4').value);
                        // Latency scales with joined patterns
                        const ms = (1.2 * p + Math.log10(n * 1e6) * 0.4).toFixed(1);
                        const card = Math.round(10000 / Math.pow(4, p));
                        document.getElementById('match_time_l4').textContent = ms + ' ms (Index Scan)';
                        document.getElementById('res_card_l4').textContent = card.toLocaleString() + ' Entities Found';
                    
}
function updateLab_graphengineering_5() {

                        const k = parseFloat(document.getElementById('gnn_layers_l5').value);
                        const skip = parseFloat(document.getElementById('skip_conn_l5').value);
                        let status = '';
                        if (skip === 1) {
                            status = 'Protected via ResNet Skips (Diverse)';
                        } else {
                            if (k <= 3) status = 'Optimal Discrimination (Rich Features)';
                            else if (k <= 6) status = 'Moderate Feature Blurring';
                            else status = 'Severe Over-Smoothing (Identical Vectors)';
                        }
                        document.getElementById('receptive_l5').textContent = k + '-hop Neighborhood';
                        document.getElementById('smooth_status_l5').textContent = status;
                    
}
function updateLab_graphengineering_6() {

                        const docs = parseFloat(document.getElementById('doc_vol_l6').value);
                        const lvl = parseFloat(document.getElementById('comm_level_l6').value);
                        let cov = '94.5% Comprehensive';
                        let hop = '4-Hop Graph Traverse (Level 1 Intermediate)';
                        if (lvl === 0) {
                            cov = '72.0% (Localized fine-grained)';
                            hop = '2-Hop Local Clusters';
                        } else if (lvl === 2) {
                            cov = '98.5% (Full Macro Synthesis)';
                            hop = 'Global Root Communities';
                        }
                        document.getElementById('theme_cov_l6').textContent = cov;
                        document.getElementById('multihop_l6').textContent = hop;
                    
}
function updateLab_graphengineering_7() {

                        const v = parseFloat(document.getElementById('gates_m_l7').value);
                        const k = parseFloat(document.getElementById('chiplets_k_l7').value);
                        // Cut hyperedges scale with sqrt(v) * log(k)
                        const cut = Math.round(Math.sqrt(v * 1e6) * Math.log2(k) * 2.2);
                        const hpwl_pct = (20 + (k * 3.5)).toFixed(1);
                        document.getElementById('cut_hyper_l7').textContent = cut.toLocaleString() + ' D2D Wires';
                        document.getElementById('hpwl_save_l7').textContent = hpwl_pct + '% wirelength reduction';
                    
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
    updateLab_graphengineering_1();
    updateLab_graphengineering_2();
    updateLab_graphengineering_3();
    updateLab_graphengineering_4();
    updateLab_graphengineering_5();
    updateLab_graphengineering_6();
    updateLab_graphengineering_7();
    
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
