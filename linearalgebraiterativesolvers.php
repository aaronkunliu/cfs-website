<?php
// CFS Iterative Solvers
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
    <title>Iterative Solvers | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Iterative Solvers: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Massive systems are solved using iterative methods: Jacobi, Gauss-Seidel, Conjugate Gradient, GMRES, BiCGSTAB, and Multigrid. Convergence depends on matrix properties, spectrum clustering, scaling, preconditioning, and stopping criteria.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/linearalgebraiterativesolvers.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Iterative Solvers | CFS Masterclasses">
    <meta property="og:description" content="Massive systems are solved using iterative methods: Jacobi, Gauss-Seidel, Conjugate Gradient, GMRES, BiCGSTAB, and Multigrid. Convergence depends on matrix properties, spectrum clustering, scaling, preconditioning, and stopping criteria.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/linearalgebraiterativesolvers.php">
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
</style><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/linearalgebraiterativesolvers.php" style="color: #76b900; font-weight: 700;">Iterative Solvers <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> ITERATIVE SOLVERS & KRYLOV
    </div>
    <h1>Iterative Solvers</h1>
    <p>Massive systems are solved using iterative methods: Jacobi, Gauss-Seidel, Conjugate Gradient, GMRES, BiCGSTAB, and Multigrid. Convergence depends on matrix properties, spectrum clustering, scaling, preconditioning, and stopping criteria.</p>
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

<!-- LEVEL 1: STATIONARY ITERATIVE METHODS: JACOBI & GAUSS-SEIDEL (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Stationary Iterative Methods: Jacobi & Gauss-Seidel (Tier 1)</div>
            <div class="level-subtitle">Matrix splittings A = M - N and fixed-point iterations</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Matrix Splittings and the Fixed-Point Iteration</h3>
                <p>Write $A = M - N$ with $M$ cheap to invert, and $A\mathbf{x}=\mathbf{b}$ becomes the fixed-point map $\mathbf{x}=M^{-1}N\mathbf{x}+M^{-1}\mathbf{b}$. Jacobi chooses $M=D$, Gauss–Seidel chooses $M=D+L$, and the error obeys $\mathbf{e}_{k+1}=M^{-1}N\mathbf{e}_k$, so every later result is a statement about the powers of one matrix.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 1, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining stationary iterative methods: jacobi & gauss-seidel.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{x}_{k+1} = M^{-1}N\mathbf{x}_k + M^{-1}\mathbf{b},\qquad A = M - N$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Jacobi and Gauss–Seidel Sweeps: Component Form and Cost</h3>
                <p>Jacobi updates every unknown from the previous sweep, so all components are independent and parallelize perfectly. Gauss–Seidel, shown here, reuses components already updated in the current sweep at the same cost of about $2\,\mathrm{nnz}(A)$ flops per sweep; for the model Poisson problem $\rho_{GS}=\rho_J^{2}$, which halves the iteration count but imposes an ordering.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during stationary iterative methods: jacobi & gauss-seidel.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_i^{(k+1)}=\frac{1}{a_{ii}}\Big(b_i-\sum_{j<i}a_{ij}x_j^{(k+1)}-\sum_{j>i}a_{ij}x_j^{(k)}\Big)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Jacobi Smoothing on Poisson Meshes in Device TCAD</h3>
                <p>On a uniform mesh of spacing $h$, the five-point stencil for $\nabla^{2}\phi=-\rho/\varepsilon$ gives a matrix on which Jacobi has $\rho(M_J)=\cos(\pi h)$. That is within $0.2\%$ of one at $h=1/64$, so plain Jacobi is far too slow as a solver, yet it damps high-frequency error quickly, which is why it survives as a smoother inside multigrid.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 1 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\phi_{i+1,j}+\phi_{i-1,j}+\phi_{i,j+1}+\phi_{i,j-1}-4\phi_{i,j}}{h^{2}}=-\frac{\rho_{i,j}}{\varepsilon}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Lab: Stationary Iteration</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l1_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l1_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l1_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l1_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l1_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l1_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_1();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Assessment: Stationary Iteration</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l1_q1">
            <div class="quiz-q-text">For the model Poisson problem, how is the Gauss–Seidel spectral radius related to the Jacobi spectral radius?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q1', 0)">A) $\rho_{GS}=\rho_J$, so both need the same number of iterations.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q1', 1)">B) $\rho_{GS}=\rho_J^{2}$, so Gauss–Seidel needs about half as many iterations.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q1', 2)">C) $\rho_{GS}=\sqrt{\rho_J}$, so Gauss–Seidel needs twice as many.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q1', 3)">D) $\rho_{GS}=1-\rho_J$, so the two rates are complementary.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l1_q2">
            <div class="quiz-q-text">For the Poisson stencil with $\rho(M_J)=\cos(\pi h)$ and $h=1/64$, the Jacobi spectral radius is closest to:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q2', 0)">A) $0.5000$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q2', 1)">B) $0.9500$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q2', 2)">C) $1.0012$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q2', 3)">D) $0.9988$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l1_q3">
            <div class="quiz-q-text">Why is Jacobi, despite its slow asymptotic rate, still used as a smoother inside multigrid?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q3', 0)">A) It damps high-frequency error quickly, and each update is independent, so it parallelizes.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q3', 1)">B) Its spectral radius falls below $0.5$ on fine meshes.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q3', 2)">C) It converges in a single step on diagonally dominant matrices.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l1_q3', 3)">D) It needs no diagonal entries of the matrix.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Iterative Solvers Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in stationary iterative methods: jacobi & gauss-seidel and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla501_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CONVERGENCE CRITERION FOR STATIONARY METHODS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Convergence Criterion for Stationary Methods (Tier 2)</div>
            <div class="level-subtitle">Spectral radius of iteration matrix must be strictly less than 1</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Spectral Radius Convergence Theorem</h3>
                <p>A stationary iteration converges from every starting vector exactly when the spectral radius of $G=M^{-1}N$ is below one. The norm $\|G\|$ may exceed one for a few steps, but $\|G^{k}\|^{1/k}\to\rho(G)$, so the spectral radius governs the long-run behavior.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 2, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining convergence criterion for stationary methods.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho(G)<1\iff\lim_{k\to\infty}G^{k}=0,\qquad G=M^{-1}N$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Asymptotic Rate and Iteration Counts</h3>
                <p>Since $\mathbf{e}_k=G^{k}\mathbf{e}_0$, reducing the error by a factor $\varepsilon$ takes roughly $\ln\varepsilon/\ln\rho(G)$ iterations. With $\varepsilon=10^{-6}$ this is about 85 iterations at $\rho=0.85$ but about 1,375 at $\rho=0.99$, which is why the spectral radius, not the cost per sweep, decides practicality.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during convergence criterion for stationary methods.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$k\ \ge\ \frac{\ln\varepsilon}{\ln\rho(G)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Residual Stopping Tests and the Condition Number in TCAD</h3>
                <p>Device simulators stop on the residual because the error is unknown. The two are linked by $\|\mathbf{e}_k\|/\|\mathbf{x}\|\le\kappa(A)\,\|\mathbf{r}_k\|/\|\mathbf{b}\|$, so a tolerance of $10^{-6}$ on a matrix with $\kappa=10^{4}$ guarantees only a relative error near $10^{-2}$.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 2 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\|\mathbf{r}_k\|_2}{\|\mathbf{b}\|_2}\le\mathrm{tol}\ \Longrightarrow\ \frac{\|\mathbf{e}_k\|_2}{\|\mathbf{x}\|_2}\le\kappa(A)\,\mathrm{tol}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Lab: Spectral Radius and Tolerance</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l2_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l2_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l2_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l2_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l2_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l2_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_2();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Assessment: Spectral Radius and Tolerance</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l2_q1">
            <div class="quiz-q-text">A stationary iteration with matrix $G=M^{-1}N$ converges from every starting vector exactly when:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q1', 0)">A) $\det(G)<1$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q1', 1)">B) every entry of $G$ has magnitude below one.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q1', 2)">C) $\rho(G)<1$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q1', 3)">D) $\|G\|_2\ge1$ at the first step.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l2_q2">
            <div class="quiz-q-text">The error must fall by a factor $10^{-6}$ and $\rho(G)=0.99$. About how many iterations are needed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q2', 0)">A) About $14$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q2', 1)">B) About $138$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q2', 2)">C) About $85$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q2', 3)">D) About $1{,}375$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l2_q3">
            <div class="quiz-q-text">A solver stops when $\|\mathbf r_k\|/\|\mathbf b\|\le10^{-8}$ and $\kappa(A)=10^{5}$. The guaranteed bound on the relative error is:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q3', 0)">A) $10^{-3}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q3', 1)">B) $10^{-8}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q3', 2)">C) $10^{-13}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l2_q3', 3)">D) $10^{-5}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Iterative Solvers Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in convergence criterion for stationary methods and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla502_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SUCCESSIVE OVER-RELAXATION (SOR) (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Successive Over-Relaxation (SOR) (Tier 3)</div>
            <div class="level-subtitle">Accelerating Gauss-Seidel convergence via relaxation parameter omega in (1, 2)</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>SOR as a Weighted Gauss–Seidel Step</h3>
                <p>SOR blends the old value with the Gauss–Seidel value through a relaxation factor $\omega$. Setting $\omega=1$ recovers Gauss–Seidel, $\omega<1$ under-relaxes (useful for stiff nonlinear couplings), and $\omega>1$ over-relaxes to extrapolate along the update direction.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 3, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining successive over-relaxation (sor).</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_i^{(k+1)}=(1-\omega)x_i^{(k)}+\frac{\omega}{a_{ii}}\Big(b_i-\sum_{j<i}a_{ij}x_j^{(k+1)}-\sum_{j>i}a_{ij}x_j^{(k)}\Big)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The SOR Iteration Matrix and the Range 0 &lt; ω &lt; 2</h3>
                <p>Collecting terms gives the iteration matrix $G_\omega$. Kahan's bound $\rho(G_\omega)\ge|\omega-1|$ forces divergence outside $0<\omega<2$, and the Ostrowski–Reich theorem shows convergence on the whole interval when $A$ is symmetric positive definite.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during successive over-relaxation (sor).</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_\omega=(D+\omega L)^{-1}\big((1-\omega)D-\omega U\big),\qquad \rho(G_\omega)\ge|\omega-1|$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Optimal Relaxation Factor for Poisson Problems</h3>
                <p>For consistently ordered matrices such as the Poisson stencil, the best factor follows from the Jacobi spectral radius. With $\rho(M_J)=\cos(\pi h)$ and $h=1/64$, $\omega_{\mathrm{opt}}\approx1.91$ and $\rho(G_\omega)=\omega_{\mathrm{opt}}-1\approx0.91$, against $0.9988$ for Jacobi and $0.9976$ for Gauss–Seidel.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 3 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\omega_{\mathrm{opt}}=\frac{2}{1+\sqrt{1-\rho(M_J)^{2}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Lab: Relaxation Factor Tuning</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l3_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l3_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l3_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l3_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l3_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l3_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_3();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Assessment: Relaxation Factor Tuning</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l3_q1">
            <div class="quiz-q-text">In SOR with $\omega=1.5$, the old component is $x_i^{(k)}=1.0$ and the Gauss–Seidel value is $2.0$. The new component is:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q1', 0)">A) $2.0$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q1', 1)">B) $1.5$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q1', 2)">C) $2.5$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q1', 3)">D) $3.0$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l3_q2">
            <div class="quiz-q-text">For which relaxation factors does SOR diverge for every matrix?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q2', 0)">A) $\omega\le0$ or $\omega\ge2$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q2', 1)">B) $\omega<1$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q2', 2)">C) $\omega>1$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q2', 3)">D) only $\omega=1$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l3_q3">
            <div class="quiz-q-text">For the Poisson stencil with $h=1/64$ and $\rho(M_J)=\cos(\pi h)$, the optimal relaxation factor is about:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q3', 0)">A) $1.00$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q3', 1)">B) $1.50$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q3', 2)">C) $1.99$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l3_q3', 3)">D) $1.91$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Iterative Solvers Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in successive over-relaxation (sor) and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla503_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: KRYLOV SUBSPACES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Krylov Subspaces (Tier 4)</div>
            <div class="level-subtitle">Subspaces spanned by repeated matrix powers applied to initial residual</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Krylov Subspaces and the Polynomial View</h3>
                <p>The Krylov subspace collects everything reachable from the initial residual by repeated multiplication with $A$, so every iterate has the form $\mathbf{x}_0+p_{m-1}(A)\mathbf{r}_0$ for a polynomial $p_{m-1}$ of degree below $m$. Krylov methods differ only in how they choose that polynomial.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 4, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining krylov subspaces.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{K}_m(A,\mathbf{r}_0)=\operatorname{span}\{\mathbf{r}_0,A\mathbf{r}_0,A^{2}\mathbf{r}_0,\ldots,A^{m-1}\mathbf{r}_0\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Arnoldi and Lanczos: The Hessenberg Relation</h3>
                <p>Arnoldi builds an orthonormal basis $V_m$ of the Krylov space by Gram–Schmidt, and its coefficients form an upper Hessenberg matrix $\bar H_m$ of size $(m+1)\times m$. For symmetric $A$ that matrix is tridiagonal, which is the Lanczos process and the reason CG needs only short recurrences.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during krylov subspaces.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AV_m=V_{m+1}\bar{H}_m,\qquad V_m^{\mathsf{T}}V_m=I_m$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>ILU Preconditioning of Sparse Device Matrices</h3>
                <p>Device matrices are poorly conditioned, so the Krylov method is applied to a preconditioned system. An incomplete factorization such as ILU(0) keeps the sparsity pattern of $A$ and gives $M\approx A$, so $M^{-1}A$ has eigenvalues clustered near one and a good polynomial is found in far fewer steps.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 4 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M^{-1}A\,\mathbf{x}=M^{-1}\mathbf{b},\qquad M=\tilde{L}\tilde{U}\approx A$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Lab: Krylov Convergence</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l4_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l4_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l4_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l4_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l4_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l4_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_4();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Assessment: Krylov Convergence</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l4_q1">
            <div class="quiz-q-text">Which vectors span $\mathcal K_3(A,\mathbf r_0)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q1', 0)">A) $\mathbf r_0,\ A\mathbf r_0,\ A^{2}\mathbf r_0$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q1', 1)">B) $\mathbf r_0,\ A\mathbf r_0,\ A^{2}\mathbf r_0,\ A^{3}\mathbf r_0$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q1', 2)">C) $\mathbf r_0,\ A^{-1}\mathbf r_0,\ A^{-2}\mathbf r_0$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q1', 3)">D) $A\mathbf r_0,\ A^{2}\mathbf r_0,\ A^{3}\mathbf r_0$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l4_q2">
            <div class="quiz-q-text">After $m=10$ Arnoldi steps, what is the matrix $\bar H_m$ in $AV_m=V_{m+1}\bar H_m$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q2', 0)">A) A $10\times10$ diagonal matrix.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q2', 1)">B) A $10\times11$ lower triangular matrix.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q2', 2)">C) An $11\times11$ tridiagonal matrix.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q2', 3)">D) An $11\times10$ upper Hessenberg matrix.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l4_q3">
            <div class="quiz-q-text">Why is ILU(0) used as a preconditioner for sparse device matrices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q3', 0)">A) It makes $A$ exactly diagonal, so one iteration suffices.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q3', 1)">B) $M\approx A$ keeps the sparsity, so $M^{-1}A$ has eigenvalues clustered near one and Krylov methods need fewer steps.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q3', 2)">C) It raises $\kappa(A)$, which speeds up the polynomial fit.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l4_q3', 3)">D) It removes the need for matrix–vector products.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Iterative Solvers Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in krylov subspaces and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla504_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CONJUGATE GRADIENT (CG) FOR SYMMETRIC POSITIVE DEFINITE (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Conjugate Gradient (CG) for Symmetric Positive Definite (Tier 5)</div>
            <div class="level-subtitle">Optimal error minimization in A-norm over Krylov subspace</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>CG as Energy Minimization</h3>
                <p>For symmetric positive definite $A$, solving $A\mathbf{x}=\mathbf{b}$ is the same as minimizing the quadratic energy $\phi$, whose level sets are ellipsoids. CG minimizes $\phi$ over the growing Krylov space, so at every step it holds the best iterate available in the $A$-norm.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 5, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining conjugate gradient (cg) for symmetric positive definite.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi(\mathbf{x})=\tfrac12\mathbf{x}^{\mathsf{T}}A\mathbf{x}-\mathbf{b}^{\mathsf{T}}\mathbf{x},\qquad\nabla\phi=A\mathbf{x}-\mathbf{b}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Conjugate Directions and Short Recurrences</h3>
                <p>Search directions are $A$-conjugate, $\mathbf{p}_i^{\mathsf{T}}A\mathbf{p}_j=0$ for $i\ne j$, so minimizing along a new direction never undoes earlier progress. Only the latest direction and residual are stored, so an iteration costs one matrix-vector product, two inner products and three vector updates.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during conjugate gradient (cg) for symmetric positive definite.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha_k=\frac{\mathbf{r}_k^{\mathsf{T}}\mathbf{r}_k}{\mathbf{p}_k^{\mathsf{T}}A\mathbf{p}_k},\qquad\beta_k=\frac{\mathbf{r}_{k+1}^{\mathsf{T}}\mathbf{r}_{k+1}}{\mathbf{r}_k^{\mathsf{T}}\mathbf{r}_k}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>The CG Convergence Bound and Mesh Refinement</h3>
                <p>The $A$-norm error shrinks at least by $(\sqrt\kappa-1)/(\sqrt\kappa+1)$ per step. Halving the mesh spacing of a 2-D problem multiplies $\kappa$ by 4 and so doubles the iteration count; at $\kappa=10^{6}$ the factor is $0.998$, which is why TCAD codes always pair CG with a preconditioner.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 5 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\|\mathbf{x}_k-\mathbf{x}^{*}\|_A\le2\left(\frac{\sqrt{\kappa}-1}{\sqrt{\kappa}+1}\right)^{k}\|\mathbf{x}_0-\mathbf{x}^{*}\|_A$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Lab: Conjugate Gradient</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l5_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l5_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l5_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l5_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l5_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l5_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_5();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Assessment: Conjugate Gradient</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l5_q1">
            <div class="quiz-q-text">For which matrices does CG apply, and what does it minimize at every step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q1', 0)">A) Any square matrix; it minimizes the 2-norm of the residual.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q1', 1)">B) Symmetric indefinite matrices; it minimizes $\|\mathbf x\|_2$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q1', 2)">C) Symmetric positive definite matrices; it minimizes the energy $\tfrac12\mathbf x^{\mathsf T}A\mathbf x-\mathbf b^{\mathsf T}\mathbf x$, the $A$-norm of the error, over the Krylov space.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q1', 3)">D) Any matrix; it minimizes the number of nonzeros.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l5_q2">
            <div class="quiz-q-text">What does one CG iteration cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q2', 0)">A) One matrix–vector product, two inner products and three vector updates.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q2', 1)">B) One matrix–vector product plus re-orthogonalization against all earlier vectors.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q2', 2)">C) Two matrix–vector products and a Cholesky solve.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q2', 3)">D) One explicit matrix inverse.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l5_q3">
            <div class="quiz-q-text">With $\kappa=10^{6}$, the CG convergence factor $(\sqrt\kappa-1)/(\sqrt\kappa+1)$ per step is about:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q3', 0)">A) $0.5$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q3', 1)">B) $0.9$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q3', 2)">C) $0.999999$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l5_q3', 3)">D) $0.998$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Iterative Solvers Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in conjugate gradient (cg) for symmetric positive definite and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla505_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: GMRES FOR GENERAL NON-SYMMETRIC SYSTEMS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">GMRES for General Non-Symmetric Systems (Tier 6)</div>
            <div class="level-subtitle">Arnoldi orthogonalization minimizing residual L2 norm</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>GMRES as Residual Minimization</h3>
                <p>For non-symmetric systems, such as upwinded drift-diffusion transport, CG does not apply. GMRES chooses at every step the iterate in $\mathbf{x}_0+\mathcal{K}_m$ with the smallest residual 2-norm, so the residual norm never increases.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 6, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining gmres for general non-symmetric systems.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{x}_m=\arg\min_{\mathbf{x}\in\mathbf{x}_0+\mathcal{K}_m}\|\mathbf{b}-A\mathbf{x}\|_2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>The Hessenberg Least-Squares Problem and Givens Rotations</h3>
                <p>Writing $\mathbf{x}=\mathbf{x}_0+V_m\mathbf{y}$ and using the Arnoldi relation turns the minimization into a small $(m+1)\times m$ least-squares problem. Givens rotations solve it incrementally and also deliver the current residual norm without forming $\mathbf{x}$.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during gmres for general non-symmetric systems.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathbf{y}\in\mathbb{R}^{m}}\big\|\beta\,\mathbf{e}_1-\bar{H}_m\mathbf{y}\big\|_2,\qquad\beta=\|\mathbf{r}_0\|_2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Restarted GMRES(m): Cost and Memory on Transport Matrices</h3>
                <p>Full GMRES stores every basis vector and its orthogonalization work grows as $m^{2}n$. Restarting every $m$ steps caps both, at the price of possible stagnation. For $n=10^{7}$ unknowns and $m=30$ the basis alone holds 31 vectors, about 2.5 GB in double precision.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 6 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{work per cycle}\approx2m\,\mathrm{nnz}(A)+2m^{2}n,\qquad\text{memory}\approx(m+1)\,n$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Lab: GMRES Restart Length</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l6_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l6_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l6_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l6_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l6_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l6_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_6();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Assessment: GMRES Restart Length</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l6_q1">
            <div class="quiz-q-text">Why is GMRES used instead of CG for an upwinded drift-diffusion matrix?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q1', 0)">A) The matrix is symmetric positive definite and GMRES is cheaper per step.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q1', 1)">B) The matrix is non-symmetric, so CG's short recurrences do not apply, while GMRES minimizes the residual 2-norm over the Krylov space.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q1', 2)">C) GMRES needs no matrix–vector products.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q1', 3)">D) GMRES stores only three vectors.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l6_q2">
            <div class="quiz-q-text">At step $m=20$, which small problem does GMRES solve?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q2', 0)">A) A $20\times20$ dense LU factorization of $A$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q2', 1)">B) The full $n\times n$ system.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q2', 2)">C) A $21\times21$ eigenvalue problem.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q2', 3)">D) A $21\times20$ least-squares problem with the Hessenberg matrix, handled by Givens rotations.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l6_q3">
            <div class="quiz-q-text">How much memory does the GMRES(30) basis need for $n=10^{7}$ unknowns in double precision?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q3', 0)">A) About $80\,\mathrm{MB}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q3', 1)">B) About $250\,\mathrm{MB}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q3', 2)">C) About $2.5\,\mathrm{GB}$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l6_q3', 3)">D) About $25\,\mathrm{GB}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Iterative Solvers Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in gmres for general non-symmetric systems and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla506_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ALGEBRAIC MULTIGRID (AMG) IN SEMICONDUCTOR TCAD (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Algebraic Multigrid (AMG) in Semiconductor TCAD (Tier 7)</div>
            <div class="level-subtitle">Hierarchy of coarse grids resolving high and low frequency error modes</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Smoothing, Interpolation and the Two-Grid Operator</h3>
                <p>Multigrid pairs a smoother $S$, which damps high-frequency error, with a coarse-grid correction, which removes the smooth error the smoother cannot see. The two-grid operator multiplies the two effects, and its norm stays independent of the mesh size when the interpolation $P$ is well chosen.</p>
                <p>Rigorous study of stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid demands examining the underlying linear mappings, basis representations, and subspace decompositions defining this regime. Without formal structural clarity at Level 7, subsequent continuum simulations, circuit solvers, and machine learning models risk severe instability due to unexamined rank deficiency, hidden ill-conditioning, or invalid linearity assumptions across physical systems.</p>
                <ul>
                    <li><strong>Governing Algebraic Invariants:</strong> The vector space axioms, subspace closure relations, and transformation invariants defining algebraic multigrid (amg) in semiconductor tcad.</li><li><strong>Mathematical Rigor & Bounds:</strong> Exact coordinate formulations, Cauchy-Schwarz inner product limits, and dimensional conservation bounds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{e}_{k+1}=\big(I-P A_c^{-1}RA\big)S^{\nu}\mathbf{e}_k,\qquad A_c=RAP$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Strength of Connection and Galerkin Coarse Operators</h3>
                <p>Algebraic multigrid builds coarse grids from the matrix entries alone: point $j$ strongly influences $i$ when $|a_{ij}|$ is at least a fraction $\theta$ (typically $0.25$) of the largest off-diagonal in row $i$. Interpolation follows the strong connections, and the Galerkin product $P^{\mathsf{T}}AP$ defines the coarse operator.</p>
                <p>Modern electronic design automation (EDA) and TCAD platforms translate continuous physical equations into discrete linear systems ($A\mathbf{x} = \mathbf{b}$), coupling sparse finite-volume matrices, Krylov iterative solvers, and GPU-accelerated tensor routines. Enforcing strict numerical stability criteria—such as monitoring condition numbers $\kappa(A)$ and controlling roundoff error propagation—guarantees mathematical fidelity during high-precision device simulations.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Matrix-vector products, subspace projections, and spectral transformations during algebraic multigrid (amg) in semiconductor tcad.</li><li><strong>Computational & Numerical Stability:</strong> Perturbation sensitivity, condition number bounds, and algorithmic convergence in linear solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|a_{ij}|\ge\theta\max_{k\ne i}|a_{ik}|,\qquad A_c=P^{\mathsf{T}}AP$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Operator Complexity and V-Cycle Cost in TCAD</h3>
                <p>Memory and setup cost are set by the operator complexity, the total nonzeros over all levels relative to the finest. Work per V-cycle is roughly proportional to $C_{\mathrm{op}}$ times one fine-grid matrix-vector product, while the number of cycles needed for a fixed residual reduction stays nearly independent of mesh size.</p>
                <p>From full-chip SPICE circuit simulation to run-to-run (R2R) process control in chemical-mechanical planarization (CMP), integrating stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid into ChipFoundryServices OS guarantees sub-nanometer profile fidelity, optimal power-performance-area (PPA) scaling, and robust manufacturing yield. Through this unified linear algebra architecture, foundry engineering teams transform multidimensional mathematics into deterministic silicon excellence.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct deployment of Level 7 linear algebra operators to SPICE circuit engines, TCAD mesh solvers, and lithography OPC tools.</li><li><strong>Yield & Parametric Control:</strong> Elimination of line edge roughness (LER), threshold voltage mismatch, chamber fingerprint drift, and parasitic RC delay degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\mathrm{op}}=\frac{\sum_{\ell}\mathrm{nnz}(A_\ell)}{\mathrm{nnz}(A_0)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Lab: Multigrid Cycles</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time vector transformations, matrix conditioning, and dynamic state response under varying stationary iterative methods, Krylov subspaces, Conjugate Gradient, GMRES, and Multigrid conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spectral Radius rho(M)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l7_c1_val">0.85rho</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l7_c1" min="0.1" max="0.99" step="0.05" value="0.85" oninput="document.getElementById('linearalgebraiterativesolvers_l7_c1_val').innerText = this.value + 'rho'; updateLab_linearalgebraiterativesolvers_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Tolerance log10(tol)</span><span class="ctrl-val" id="linearalgebraiterativesolvers_l7_c2_val">-6.0Tolerance</span></div>
                    <input type="range" class="ctrl-slider" id="linearalgebraiterativesolvers_l7_c2" min="-12.0" max="-2.0" step="1.0" value="-6.0" oninput="document.getElementById('linearalgebraiterativesolvers_l7_c2_val').innerText = this.value + 'Tolerance'; updateLab_linearalgebraiterativesolvers_7();">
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
                <div class="ro-label">Iterations to Converge</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Rate</div>
                <div class="ro-val" id="linearalgebraiterativesolvers_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Assessment: Multigrid Cycles</div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l7_q1">
            <div class="quiz-q-text">In the two-grid error operator $(I-PA_c^{-1}RA)S^{\nu}$, what do the two parts do?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q1', 0)">A) The smoother damps high-frequency error, and the coarse-grid correction removes the smooth error.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q1', 1)">B) The smoother removes smooth error, and the coarse-grid correction damps high-frequency error.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q1', 2)">C) Both remove the same error components.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q1', 3)">D) The smoother adds error, and the correction cancels it.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l7_q2">
            <div class="quiz-q-text">Row $i$ has off-diagonal entries $-4,\ -1.2,\ -0.8,\ -0.1$. With $\theta=0.25$, which connections are strong?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q2', 0)">A) Only $-4$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q2', 1)">B) $-4$ and $-1.2$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q2', 2)">C) $-4,\ -1.2$ and $-0.8$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q2', 3)">D) All four.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linearalgebraiterativesolvers_l7_q3">
            <div class="quiz-q-text">The levels of an AMG hierarchy have $10^{6}$, $3\times10^{5}$, $9\times10^{4}$ and $2.5\times10^{4}$ nonzeros. The operator complexity is:</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q3', 0)">A) $0.42$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q3', 1)">B) $1.00$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q3', 2)">C) $3.3$.</button>                <button class="quiz-option" onclick="checkQuiz('linearalgebraiterativesolvers_l7_q3', 3)">D) $1.42$.</button>
            </div>
            <div class="quiz-explanation" id="exp-linearalgebraiterativesolvers_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Iterative Solvers Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in algebraic multigrid (amg) in semiconductor tcad and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsla507_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Krylov Subspaces & Iterative Methods</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LA-50-L1-00000000-VERIFIED</div>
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
    "linearalgebraiterativesolvers_l1_q1": {
        "correct": 1,
        "exp": "For consistently ordered matrices such as the Poisson stencil, squaring the spectral radius halves $\\ln\\rho$-based iteration counts. The price is a sequential ordering of the updates."
    },
    "linearalgebraiterativesolvers_l1_q2": {
        "correct": 3,
        "exp": "$\\cos(\\pi/64)=0.99880$. A value that close to one means thousands of sweeps, and a value above one would mean divergence."
    },
    "linearalgebraiterativesolvers_l1_q3": {
        "correct": 0,
        "exp": "High-frequency error components are reduced by a factor well below one per sweep even when the smooth components barely move; the coarse grid then handles the smooth part."
    },
    "linearalgebraiterativesolvers_l2_q1": {
        "correct": 2,
        "exp": "The condition is on the spectral radius. A norm below one is only a sufficient test, and the determinant or entry size says nothing about powers of $G$."
    },
    "linearalgebraiterativesolvers_l2_q2": {
        "correct": 3,
        "exp": "$k\\ge\\ln(10^{-6})/\\ln(0.99)=13.8/0.01005\\approx1375$. The value $85$ belongs to $\\rho=0.85$."
    },
    "linearalgebraiterativesolvers_l2_q3": {
        "correct": 0,
        "exp": "$\\|\\mathbf e\\|/\\|\\mathbf x\\|\\le\\kappa(A)\\,\\mathrm{tol}=10^{5}\\times10^{-8}=10^{-3}$. A small residual does not mean a small error when $\\kappa$ is large."
    },
    "linearalgebraiterativesolvers_l3_q1": {
        "correct": 2,
        "exp": "$x_i^{(k+1)}=(1-\\omega)x_i^{(k)}+\\omega\\,x_i^{GS}=-0.5\\times1.0+1.5\\times2.0=2.5$. With $\\omega=1$ the result would be $2.0$, the Gauss–Seidel value."
    },
    "linearalgebraiterativesolvers_l3_q2": {
        "correct": 0,
        "exp": "Kahan's bound $\\rho(G_\\omega)\\ge|\\omega-1|$ is at least one outside $0<\\omega<2$. Inside it, SOR converges for symmetric positive definite $A$."
    },
    "linearalgebraiterativesolvers_l3_q3": {
        "correct": 3,
        "exp": "$\\omega_{\\mathrm{opt}}=2/(1+\\sqrt{1-\\rho_J^{2}})=2/(1+0.0491)=1.906$, giving $\\rho(G_\\omega)=0.906$. The factor approaches $2$ as the mesh is refined."
    },
    "linearalgebraiterativesolvers_l4_q1": {
        "correct": 0,
        "exp": "$\\mathcal K_m$ is spanned by the first $m$ powers starting at $A^0$, so $m=3$ stops at $A^{2}\\mathbf r_0$."
    },
    "linearalgebraiterativesolvers_l4_q2": {
        "correct": 3,
        "exp": "The relation has one more row than columns, and every new vector is orthogonalized against all earlier ones, giving Hessenberg form. Only for symmetric $A$ does it become tridiagonal."
    },
    "linearalgebraiterativesolvers_l4_q3": {
        "correct": 1,
        "exp": "A preconditioner works by clustering the spectrum. ILU(0) is cheap because it creates no fill-in, but it is only approximate, so iterations are still needed."
    },
    "linearalgebraiterativesolvers_l5_q1": {
        "correct": 2,
        "exp": "Minimizing the residual 2-norm is what GMRES and MINRES do. CG relies on positive definiteness so that the energy has a unique minimum."
    },
    "linearalgebraiterativesolvers_l5_q2": {
        "correct": 0,
        "exp": "Conjugacy gives short recurrences, so only the latest direction and residual are kept. Full re-orthogonalization is the expensive feature of GMRES, not of CG."
    },
    "linearalgebraiterativesolvers_l5_q3": {
        "correct": 3,
        "exp": "$\\sqrt\\kappa=1000$, so the factor is $999/1001=0.998$. Reducing the error by $10^{-6}$ then takes about $\\ln(2\\times10^{6})/0.002\\approx7{,}000$ steps, hence the need for preconditioning."
    },
    "linearalgebraiterativesolvers_l6_q1": {
        "correct": 1,
        "exp": "Upwinding makes the matrix non-symmetric. GMRES works for any nonsingular matrix, at the cost of storing the whole basis."
    },
    "linearalgebraiterativesolvers_l6_q2": {
        "correct": 3,
        "exp": "$\\min_{\\mathbf y}\\|\\beta\\mathbf e_1-\\bar H_{20}\\mathbf y\\|_2$ has $m+1=21$ rows and $m=20$ unknowns. Its size does not depend on $n$."
    },
    "linearalgebraiterativesolvers_l6_q3": {
        "correct": 2,
        "exp": "$(m+1)\\,n\\times8\\,\\mathrm{B}=31\\times10^{7}\\times8\\,\\mathrm{B}=2.5\\,\\mathrm{GB}$. One vector alone is $80\\,\\mathrm{MB}$."
    },
    "linearalgebraiterativesolvers_l7_q1": {
        "correct": 0,
        "exp": "Relaxation is local, so it cannot reduce smooth error quickly, but that error is well represented on a coarse grid where it is cheap to solve."
    },
    "linearalgebraiterativesolvers_l7_q2": {
        "correct": 1,
        "exp": "The threshold is $\\theta\\max_k|a_{ik}|=0.25\\times4=1.0$. Only $|{-4}|$ and $|{-1.2}|$ reach it; $0.8$ and $0.1$ do not."
    },
    "linearalgebraiterativesolvers_l7_q3": {
        "correct": 3,
        "exp": "$C_{\\mathrm{op}}=(10^{6}+3\\times10^{5}+9\\times10^{4}+2.5\\times10^{4})/10^{6}=1.415$. The value $3.3$ would come from dividing the finest level by the second."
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
        "title": "Iterative Solvers Level 1 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in stationary iterative methods: jacobi & gauss-seidel and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Iterative Solvers Level 2 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in convergence criterion for stationary methods and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Iterative Solvers Level 3 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in successive over-relaxation (sor) and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Iterative Solvers Level 4 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in krylov subspaces and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Iterative Solvers Level 5 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in conjugate gradient (cg) for symmetric positive definite and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Iterative Solvers Level 6 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in gmres for general non-symmetric systems and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Iterative Solvers Level 7 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-LA-50-L7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in algebraic multigrid (amg) in semiconductor tcad and verified multidimensional linear algebra, matrix operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsla50' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-LA-50-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_linearalgebraiterativesolvers_1() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l1_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l1_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (1 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('linearalgebraiterativesolvers_l1_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_2() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l2_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l2_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (2 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('linearalgebraiterativesolvers_l2_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_3() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l3_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l3_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (3 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('linearalgebraiterativesolvers_l3_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_4() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l4_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l4_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (4 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('linearalgebraiterativesolvers_l4_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_5() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l5_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l5_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (5 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('linearalgebraiterativesolvers_l5_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_6() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l6_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l6_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (6 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('linearalgebraiterativesolvers_l6_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
}
function updateLab_linearalgebraiterativesolvers_7() {

                var v1 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l7_c1').value);
                var v2 = parseFloat(document.getElementById('linearalgebraiterativesolvers_l7_c2').value);
                var val = ((v1 * 1.25) + (v2 * 0.65) * (7 * 0.8)).toFixed(3);
                document.getElementById('linearalgebraiterativesolvers_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('linearalgebraiterativesolvers_l7_r2').innerText = Math.abs(val) > 12 ? 'High-Energy Transformed / Stable Regime' : 'Bounded Subspace / Invariant Regime';
            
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
    updateLab_linearalgebraiterativesolvers_1();
    updateLab_linearalgebraiterativesolvers_2();
    updateLab_linearalgebraiterativesolvers_3();
    updateLab_linearalgebraiterativesolvers_4();
    updateLab_linearalgebraiterativesolvers_5();
    updateLab_linearalgebraiterativesolvers_6();
    updateLab_linearalgebraiterativesolvers_7();
    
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
