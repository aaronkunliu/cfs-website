<?php
// CFS Application and Runtime Support
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Application and Runtime Support | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Application and Runtime Support: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The authoritative masterclass in application execution layers: API vs ABI contracts, syscall wrappers, glibc vs musl, stdio buffering, ELF binaries, dynamic linker ld.so, GOT/PLT lazy binding, jemalloc arenas, TLS, signal frames, DWARF stack unwinding, package management, and WebAssembly (WASI).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/applicationruntimesupport.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Application and Runtime Support | CFS Masterclasses">
    <meta property="og:description" content="The authoritative masterclass in application execution layers: API vs ABI contracts, syscall wrappers, glibc vs musl, stdio buffering, ELF binaries, dynamic linker ld.so, GOT/PLT lazy binding, jemalloc arenas, TLS, signal frames, DWARF stack unwinding, package management, and WebAssembly (WASI).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/applicationruntimesupport.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=2">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/applicationruntimesupport.php" style="color: #76b900; font-weight: 700;">Application and Runtime Support <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From execve & glibc to ELF Loaders, jemalloc, DWARF Unwinding & WebAssembly
    </div>
    <h1>Application and Runtime Support</h1>
    <p>The authoritative masterclass in application execution layers: API vs ABI contracts, syscall wrappers, glibc vs musl, stdio buffering, ELF binaries, dynamic linker ld.so, GOT/PLT lazy binding, jemalloc arenas, TLS, signal frames, DWARF stack unwinding, package management, and WebAssembly (WASI).</p>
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

<!-- LEVEL 1: RUNNING PROGRAMS ON AN OPERATING SYSTEM -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Running Programs on an Operating System</div>
            <div class="level-subtitle">Discover what happens behind the scenes when you launch an application, call APIs, and link libraries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>From Double-Click to Execution</h3>
                <p>When you click an application icon or type its name in a terminal, the operating system springs into action. The shell or desktop manager locates the binary file on the SSD, reads its header bytes to verify it is an executable program, and issues the <code>execve()</code> system call.</p>
                <p>The kernel allocates a brand-new virtual address space, sets up user-space stack and heap segments, loads the program's machine code into memory, configures environment variables, and points the CPU's instruction pointer (RIP) to the program's initial entry point (<code>_start</code>).</p>
                <ul>
                    <li><strong>Executable Loader:</strong> Kernel subsystem responsible for parsing file headers and mapping code segments into virtual memory.</li><li><strong>Entry Point (<code>_start</code>):</strong> The low-level assembly bootstrap routine that initializes the C runtime before invoking <code>main()</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Launch: } \text{execve}(\text{path}, \text{argv}, \text{envp}) \longrightarrow \text{MMU Map} \longrightarrow \text{Jump to } \_start$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>API vs ABI: Code vs Silicon Interfaces</h3>
                <p>Programmers write software against Application Programming Interfaces (APIs). An API is a human-readable source code contract: function names, parameter types, and header files (e.g., <code>printf(const char *format, ...)</code>). If code compiles cleanly, it adheres to the API.</p>
                <p>An Application Binary Interface (ABI) is the compiled machine-code contract between program modules at the silicon level. The ABI defines exact CPU register assignments for function arguments (e.g., System V AMD64 ABI passes first six arguments in RDI, RSI, RDX, RCX, R8, R9), stack alignment rules (16-byte alignment), data structure memory padding, and syscall numbers.</p>
                <ul>
                    <li><strong>API (Source Level):</strong> C/C++ function declarations and header files defining software interfaces.</li><li><strong>ABI (Binary Level):</strong> Hardware calling conventions, register usage, memory layout, and object file formats.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{System V AMD64 ABI: } \text{Args} \in \{\text{RDI}, \text{RSI}, \text{RDX}, \text{RCX}, \text{R8}, \text{R9}\} \quad (\text{Stack Alignment} = 16 \text{ B})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Static vs Dynamic Software Libraries</h3>
                <p>No programmer writes code from scratch; applications link against pre-built software libraries providing math functions, image decoding, cryptography, and windowing. Operating systems support two linking models: Static Linking and Dynamic Linking.</p>
                <p>In Static Linking (<code>.a</code> / <code>.lib</code>), the linker copies all library machine code directly into the application executable, creating a self-contained but bloated binary. In Dynamic Linking (<code>.so</code> / <code>.dll</code>), the executable contains only references; the operating system loads a single shared copy of the library into physical RAM, sharing it across hundreds of running applications.</p>
                <ul>
                    <li><strong>Static Linking:</strong> Self-contained executable with zero runtime dependencies, at the cost of duplicate disk and RAM usage.</li><li><strong>Dynamic Linking:</strong> Shared physical memory pages across multiple processes, enabling security patches without recompiling applications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RAM Saved } S_{\text{saved}} = (N_{\text{processes}} - 1) \times S_{\text{shared\_library}} \quad (\text{e.g., } 100 \times 2 \text{ MB} = 198 \text{ MB saved})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Static vs Dynamic Linking RAM & Disk Footprint Simulator</div>
            <div class="lab-subtitle">Calculate total disk space and system RAM consumed across dozens of running applications using static vs shared dynamic libraries.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Running Application Instances</span><span class="ctrl-val" id="applicationruntimesupport_l1_c1_val">30 instances</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l1_c1" min="5" max="100" step="5" value="30" oninput="document.getElementById('applicationruntimesupport_l1_c1_val').innerText = this.value + ' instances'; updateLab_applicationruntimesupport_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shared Library Size (MB)</span><span class="ctrl-val" id="applicationruntimesupport_l1_c2_val">10 MB</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l1_c2" min="2" max="50" step="2" value="10" oninput="document.getElementById('applicationruntimesupport_l1_c2_val').innerText = this.value + ' MB'; updateLab_applicationruntimesupport_1();">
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
                <div class="ro-label">Static Linking RAM Footprint</div>
                <div class="ro-val" id="applicationruntimesupport_l1_r1">300.0 MB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamic Linking RAM Footprint</div>
                <div class="ro-val" id="applicationruntimesupport_l1_r2">10.0 MB (96.7% Saved)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l1_q1">
            <div class="quiz-q-text">What is the fundamental difference between an API and an ABI?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q1', 0)">A) An API is a source-code contract between human programmers, while an ABI is a binary-level contract governing CPU register usage, stack alignment, and calling conventions</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q1', 1)">B) An API is for Windows, while an ABI is for Linux</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q1', 2)">C) An API can only be written in Python</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q1', 3)">D) An ABI is a physical cable connecting the computer to the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l1_q2">
            <div class="quiz-q-text">What is the primary memory advantage of dynamically linked shared libraries (<code>.so</code> / <code>.dll</code>) over statically linked libraries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q2', 0)">A) The operating system maps a single physical copy of the library's code pages in RAM and shares it across all running processes</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q2', 1)">B) Dynamically linked libraries run twice as fast as static libraries</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q2', 2)">C) Dynamic libraries do not require electricity to run</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q2', 3)">D) Dynamic libraries prevent programs from crashing</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l1_q3">
            <div class="quiz-q-text">What function does the assembly entry point <code>_start</code> perform before calling <code>main()</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q3', 0)">A) It initializes the C runtime environment, sets up thread-local storage, constructs global variables, and configures argc/argv arguments</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q3', 1)">B) It displays an advertisement on the screen</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q3', 2)">C) It formats the hard drive partition</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l1_q3', 3)">D) It terminates the operating system</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Application and Runtime Support Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of executable loading, API vs ABI contracts, and static vs dynamic library linking.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SYSTEM CALLS & THE STANDARD C LIBRARY -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">System Calls & The Standard C Library</div>
            <div class="level-subtitle">Examine syscall wrappers, glibc vs musl implementations, errno reporting, and stdio user-space buffering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Syscall Gateway & Calling Conventions</h3>
                <p>User-space applications cannot execute privileged hardware instructions; any interaction with files, sockets, processes, or memory must pass through a System Call. To keep programming practical, developers do not write raw assembly <code>SYSCALL</code> instructions; they invoke wrapper functions provided by the standard C library.</p>
                <p>When an application calls <code>write(fd, buf, len)</code>, the library wrapper moves the syscall number (<code>__NR_write = 1</code> on x86-64) into register RAX, moves arguments into RDI, RSI, and RDX, and executes <code>SYSCALL</code>. The CPU traps into Ring 0. If the operation fails, the kernel returns a negative error code (e.g., <code>-EACCES</code>), and the C library translates it into the global <code>errno</code> variable.</p>
                <ul>
                    <li><strong>Syscall Wrapper:</strong> Thin assembly/C stub converting high-level function calls into machine registers and hardware trap instructions.</li><li><strong>Errno Reporting:</strong> Kernel negative return codes decoded into standardized POSIX thread-local <code>errno</code> error numbers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall ABI: } \text{RAX} = \text{SyscallNumber} \quad \parallel \quad \text{Return: } \text{RAX} < 0 \implies \text{errno} = -\text{RAX}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Standard C Libraries: <code>glibc</code> vs <code>musl</code></h3>
                <p>The C runtime library is the cornerstone of system software. On mainstream Linux distributions, the GNU C Library (<code>glibc</code>) provides a massive, feature-rich POSIX implementation supporting internationalization, dynamic linking, thread management, and backward compatibility spanning decades.</p>
                <p>In cloud microservices, containers (Alpine Linux), and embedded devices, <code>glibc</code>'s large footprint (over 30MB) is undesirable. Lightweight alternatives like <code>musl libc</code> implement strict POSIX standards with clean, auditable source code in under 1MB, enabling micro-containers with lightning-fast startup times.</p>
                <ul>
                    <li><strong>GNU C Library (glibc):</strong> Comprehensive, highly optimized for multicore servers; complex symbol versioning.</li><li><strong>musl libc:</strong> Lightweight, clean, highly predictable static linking; preferred for minimal Docker container images.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Binary Size: } S_{\text{musl\_static}} \approx 600 \text{ KiB} \ll S_{\text{glibc\_static}} \approx 2.5 \text{ MiB} \quad (75\% \text{ Size Reduction})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>User-Space vs Kernel Buffering (<code>stdio</code>)</h3>
                <p>Every system call incurs a performance penalty of 30 to 100 clock cycles for privilege switching and pipeline flushes. If a program called the <code>write()</code> system call for every single character printed in a loop (<code>for (i=0; i&lt;10000; i++) write(1, &amp;c, 1);</code>), it would execute 10,000 system calls, taking milliseconds of CPU time.</p>
                <p>The standard I/O library (<code>stdio.h</code>) implements User-Space Buffering. Functions like <code>printf()</code> and <code>fwrite()</code> append characters into a local 4KB or 8KB memory buffer in user space. The actual <code>write()</code> system call is issued only when the buffer fills, a newline is encountered (line-buffered terminals), or <code>fflush()</code> is explicitly called.</p>
                <ul>
                    <li><strong>Unbuffered I/O (<code>read</code>/<code>write</code>):</strong> Direct kernel system calls; immediate delivery, high CPU overhead on small chunks.</li><li><strong>Buffered I/O (<code>fread</code>/<code>fwrite</code>/<code>printf</code>):</strong> User-space buffering; aggregates thousands of tiny writes into single system calls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall Count: } N_{\text{syscalls}} = \left\lceil \frac{\text{Total Output Bytes}}{S_{\text{stdio\_buffer}}} \right\rceil \quad (S_{\text{buffer}} = 4096 \text{ B})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Buffered stdio vs Unbuffered Syscall Performance Simulator</div>
            <div class="lab-subtitle">Simulate CPU execution cycles and time consumed when writing 100,000 small records using unbuffered write() vs buffered fwrite().</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Write Records Count (x1000 ops)</span><span class="ctrl-val" id="applicationruntimesupport_l2_c1_val">100k ops</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l2_c1" min="10" max="200" step="10" value="100" oninput="document.getElementById('applicationruntimesupport_l2_c1_val').innerText = this.value + 'k ops'; updateLab_applicationruntimesupport_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Strategy (1=Unbuffered write() Syscalls, 2=Buffered fwrite() stdio)</span><span class="ctrl-val" id="applicationruntimesupport_l2_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l2_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l2_c2_val').innerText = this.value + ' mode'; updateLab_applicationruntimesupport_2();">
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
                <div class="ro-label">Total System Calls Executed</div>
                <div class="ro-val" id="applicationruntimesupport_l2_r1">781 Syscalls</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CPU Execution Time</div>
                <div class="ro-val" id="applicationruntimesupport_l2_r2">3.2 ms (99.2% Faster)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l2_q1">
            <div class="quiz-q-text">Why does the standard C library provide user-space buffering in functions like 'printf()' and 'fwrite()'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q1', 0)">A) To aggregate thousands of small write operations into large 4KB blocks, minimizing expensive privilege-switching system calls</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q1', 1)">B) Because monitors can only display text in 4KB chunks</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q1', 2)">C) To encrypt output before it reaches the screen</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q1', 3)">D) To prevent the CPU from running out of electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l2_q2">
            <div class="quiz-q-text">What happens when a Linux system call fails inside the kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q2', 0)">A) The kernel returns a negative error number (e.g., -ENOENT), which the C library wrapper converts to -1 and writes into thread-local 'errno'</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q2', 1)">B) The computer immediately halts and displays a blue screen</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q2', 2)">C) The operating system kernel deletes the program file</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q2', 3)">D) The CPU executes random instructions</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l2_q3">
            <div class="quiz-q-text">Why is 'musl libc' widely chosen over 'glibc' for lightweight container environments like Alpine Linux?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q3', 0)">A) musl libc is lightweight, clean, and produces static binaries under 1MB, compared to multi-megabyte glibc binaries</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q3', 1)">B) musl libc is written in Python</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q3', 2)">C) musl libc only works on smartphones</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l2_q3', 3)">D) glibc is prohibited from running inside Docker</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Application and Runtime Support Level 2 Certificate</h4>
            <p>Conferred for mastery of system call wrapper mechanics, glibc vs musl runtime tradeoffs, and user-space stdio buffering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: EXECUTABLE FORMATS & DYNAMIC LOADERS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Executable Formats & Dynamic Loaders</div>
            <div class="level-subtitle">Analyze ELF binary sections (.text, .data, .bss), dynamic linking via ld.so, and GOT/PLT lazy binding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Executable and Linkable Format (ELF)</h3>
                <p>Every compiled program on Linux, BSD, and Solaris is structured according to the Executable and Linkable Format (ELF). An ELF file begins with a 64-byte Header containing the magic byte sequence <code>0x7F 'E' 'L' 'F'</code>, the target architecture (x86-64, ARM64, RISC-V), and the entry point address.</p>
                <p>An ELF binary is divided into distinct Sections: <code>.text</code> holds machine code instructions (marked Read-Only/Executable); <code>.rodata</code> holds string constants; <code>.data</code> holds initialized global variables; and <code>.bss</code> represents uninitialized globals. The <code>.bss</code> section consumes zero bytes on disk; it records only a size, and the kernel allocates zeroed memory pages upon loading.</p>
                <ul>
                    <li><strong>ELF Magic Bytes:</strong> <code>7F 45 4C 46</code> identifying valid ELF binary objects across UNIX platforms.</li><li><strong>BSS Section:</strong> 'Block Started by Symbol' allocating zeroed variables at runtime without bloating binary file size.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ELF Binary} = \text{ELF\_Header} \parallel \text{Program Headers} \parallel [.text \parallel .rodata \parallel .data \parallel .bss] \parallel \text{Section Headers}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Dynamic Linker: <code>ld.so</code></h3>
                <p>When the kernel launches a dynamically linked ELF binary, it does not jump directly to the program's code. Instead, it inspects the ELF <code>.interp</code> section, which specifies the path to the Dynamic Linker (e.g., <code>/lib64/ld-linux-x86-64.so.2</code>).</p>
                <p>The dynamic linker is a user-space program that executes before the application starts. It parses the ELF <code>.dynamic</code> section, identifies all dependent shared libraries (<code>DT_NEEDED</code> entries like <code>libc.so.6</code> or <code>libssl.so</code>), searches library paths (<code>LD_LIBRARY_PATH</code>, <code>/etc/ld.so.cache</code>), memory-maps them into the process address space, and resolves symbol dependencies.</p>
                <ul>
                    <li><strong>Dynamic Dependency Graph:</strong> Recursively loading shared libraries and resolving external symbols in topological order.</li><li><strong>Relocation Engine:</strong> Modifying memory pointers within the application to bind references to loaded library addresses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kernel Exec: } \text{ELF Loader} \xrightarrow{\text{Map Memory}} \text{Invoke ld.so} \xrightarrow{\text{Resolve Shared Libs}} \text{Jump to App } \_start$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Position Independent Code (PIC) & The GOT/PLT</h3>
                <p>To share read-only code pages (<code>.text</code>) across hundreds of processes, library code must execute identically regardless of which virtual address it is loaded at. Compilers achieve this by emitting Position Independent Code (PIC) using relative addressing (<code>[RIP + offset]</code>).</p>
                <p>Calls to external functions (like <code>malloc()</code> or <code>printf()</code>) are decoupled using two tables: The Procedure Linkage Table (PLT) in executable code and the Global Offset Table (GOT) in writable data. Modern linkers use Lazy Binding: on the first call, the PLT jumps into the dynamic linker to resolve the function's address and updates the GOT; all subsequent calls jump directly to the resolved address with zero linker overhead.</p>
                <ul>
                    <li><strong>Global Offset Table (GOT):</strong> Array of resolved memory pointers located in writable data space.</li><li><strong>Procedure Linkage Table (PLT):</strong> Executable stubs executing indirect jumps through the GOT with lazy resolution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Call: } \text{PLT\_Stub} \xrightarrow{\text{JMP *GOT[entry]}} \begin{cases} \text{ld.so Resolver} & (\text{First Call / Unresolved}) \\ \text{Target Function} & (\text{Subsequent Calls}) \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Dynamic Linker GOT/PLT Relay Simulator</div>
            <div class="lab-subtitle">Simulate lazy symbol binding through the Procedure Linkage Table (PLT) and observe how Global Offset Table (GOT) entries are resolved.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Library Function Calls (kops)</span><span class="ctrl-val" id="applicationruntimesupport_l3_c1_val">20 kops</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l3_c1" min="1" max="100" step="5" value="20" oninput="document.getElementById('applicationruntimesupport_l3_c1_val').innerText = this.value + ' kops'; updateLab_applicationruntimesupport_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Binding Strategy (1=Immediate BIND_NOW, 2=Lazy Binding at Runtime)</span><span class="ctrl-val" id="applicationruntimesupport_l3_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l3_c2_val').innerText = this.value + ' mode'; updateLab_applicationruntimesupport_3();">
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
                <div class="ro-label">Application Startup Latency</div>
                <div class="ro-val" id="applicationruntimesupport_l3_r1">0.4 ms (Instant Startup)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Average Function Dispatch Latency</div>
                <div class="ro-val" id="applicationruntimesupport_l3_r2">1.2 ns (Direct Indirect Jump)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l3_q1">
            <div class="quiz-q-text">Why does the uninitialized data section (<code>.bss</code>) consume zero bytes of storage space inside an ELF binary file on disk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q1', 0)">A) The .bss section records only the total byte size required; the kernel allocates zero-filled memory pages dynamically when loading the program</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q1', 1)">B) The .bss section is stored on the internet</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q1', 2)">C) Uninitialized variables do not exist until the program terminates</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q1', 3)">D) The .bss section is compressed with ZIP</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l3_q2">
            <div class="quiz-q-text">What is the role of the Dynamic Linker (<code>ld.so</code>) when launching a program?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q2', 0)">A) It reads the program's shared library dependencies, maps them into virtual memory, and binds symbol references at runtime before jumping to main</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q2', 1)">B) It compiles the source code from scratch every time you run it</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q2', 2)">C) It checks the computer's battery percentage</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q2', 3)">D) It turns off the computer's cooling fan</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l3_q3">
            <div class="quiz-q-text">How does Lazy Binding in the Procedure Linkage Table (PLT) optimize application startup time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q3', 0)">A) External library functions are resolved by the dynamic linker only on their first actual invocation, avoiding costly startup resolution for unused functions</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q3', 1)">B) It forces all functions to run on low-power CPU cores</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q3', 2)">C) It permanently disables all debugging tools</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l3_q3', 3)">D) It deletes unused functions from the hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Application and Runtime Support Level 3 Certificate</h4>
            <p>Conferred for mastery of ELF binary structures (.text/.bss), dynamic linking via ld.so, and Position Independent Code GOT/PLT lazy binding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MEMORY ALLOCATORS & THREAD-LOCAL STORAGE -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Memory Allocators & Thread-Local Storage</div>
            <div class="level-subtitle">Explore user-space heap allocators (ptmalloc, jemalloc), multi-threaded arenas, and Thread-Local Storage (TLS).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>User-Space Heap Allocation: <code>malloc()</code> & <code>free()</code></h3>
                <p>Applications frequently allocate and release variable-sized memory blocks using <code>malloc()</code> and <code>free()</code>. Because system calls are slow, the memory allocator does not ask the kernel for every 32-byte allocation; it requests large contiguous memory regions and manages them in user space.</p>
                <p>Historically, the allocator expanded the process heap break pointer using the <code>brk()</code> or <code>sbrk()</code> system call. For allocations larger than 128KB, modern allocators use <code>mmap()</code> to create independent anonymous memory mappings. When freed, <code>mmap</code> blocks can be returned to the OS immediately, avoiding memory fragmentation.</p>
                <ul>
                    <li><strong>brk() / sbrk():</strong> Incrementing the contiguous heap boundary pointer for small dynamic allocations.</li><li><strong>Anonymous mmap():</strong> Direct page-aligned memory mappings for large objects, returned directly to the kernel on <code>free()</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Heap Allocation: } \text{if } (S < 128 \text{ KiB}) \{ \text{AllocateFromHeap}(\text{brk}); \} \text{ else } \{ \text{mmap}(\text{MAP\_ANONYMOUS}); \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Multithreaded Scalability: <code>jemalloc</code> & <code>tcmalloc</code></h3>
                <p>In early single-threaded C allocators (like classic Doug Lea <code>dlmalloc</code>), a single global heap was protected by a single global lock. When 64 threads in a web server simultaneously call <code>malloc()</code>, they contend fiercely for the lock, stalling multi-core throughput.</p>
                <p>Modern allocators (Jason Evans' <code>jemalloc</code> and Google's <code>tcmalloc</code>) eliminate lock contention by establishing Thread-Local Arenas. Memory is partitioned into size classes (small, large, huge). Each thread possesses a private thread cache (tcache); allocations and frees complete in lock-free user space in under 10 nanoseconds.</p>
                <ul>
                    <li><strong>Thread Arenas:</strong> Dividing physical heap space across multiple per-core arenas to eliminate lock contention.</li><li><strong>Size Classes:</strong> Segregating allocations into quantum-spaced bins (16B, 32B, 64B...) to completely eliminate external fragmentation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{alloc}} \approx 8\text{--}12 \text{ ns} \quad (\text{Lock-Free Local Thread Cache Access})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Thread-Local Storage (TLS)</h3>
                <p>Global variables are shared across all threads of a process. However, multi-threaded algorithms often require variables that are globally accessible across functions but unique to each individual thread (e.g., thread state, random number seeds, <code>errno</code>).</p>
                <p>Thread-Local Storage (TLS) is an operating system and compiler primitive declared via <code>__thread</code> or <code>thread_local</code>. On x86-64, the operating system dedicates processor segment register <code>FS</code> (via <code>FS_BASE</code> Model-Specific Register) to point to the active thread's Thread Control Block (TCB). Accessing a TLS variable compiles down to a single assembly offset: <code>MOV RAX, FS:[offset]</code>.</p>
                <ul>
                    <li><strong>FS_BASE Segment Register:</strong> Dedicated 64-bit hardware pointer anchoring thread-private data structures.</li><li><strong>Static vs Dynamic TLS:</strong> Pre-allocated TLS blocks within executable images vs dynamic TLS blocks allocated on <code>dlopen()</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TLS Variable Access: } \text{Addr}(var) = \text{MSR}(\text{FS\_BASE}) + \text{Offset}_{\text{TLS}}(var)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Multithreaded Allocator Lock Contention Simulator</div>
            <div class="lab-subtitle">Simulate allocation throughput across 64 concurrent threads comparing a single-lock global heap vs multi-arena jemalloc.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent Worker Threads</span><span class="ctrl-val" id="applicationruntimesupport_l4_c1_val">32 threads</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l4_c1" min="2" max="64" step="2" value="32" oninput="document.getElementById('applicationruntimesupport_l4_c1_val').innerText = this.value + ' threads'; updateLab_applicationruntimesupport_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Allocator Architecture (1=Single Global Lock, 2=Multi-Arena jemalloc)</span><span class="ctrl-val" id="applicationruntimesupport_l4_c2_val">2 allocator</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l4_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l4_c2_val').innerText = this.value + ' allocator'; updateLab_applicationruntimesupport_4();">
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
                <div class="ro-label">Aggregate Allocation Throughput</div>
                <div class="ro-val" id="applicationruntimesupport_l4_r1">48.2 Mops/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lock Contention Overhead</div>
                <div class="ro-val" id="applicationruntimesupport_l4_r2">0.1 % (Lockless Arenas)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l4_q1">
            <div class="quiz-q-text">Why do modern high-performance memory allocators like 'jemalloc' and 'tcmalloc' use per-thread memory arenas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q1', 0)">A) To eliminate mutex lock contention among threads on multicore processors by serving allocations from private thread caches</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q1', 1)">B) Because memory can only be allocated on odd-numbered CPU cores</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q1', 2)">C) To convert dynamic memory into read-only flash storage</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q1', 3)">D) To format the hard drive on every malloc call</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l4_q2">
            <div class="quiz-q-text">How does the x86-64 architecture efficiently access Thread-Local Storage (TLS) variables in single machine instructions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q2', 0)">A) By using the FS segment register (FS_BASE MSR) as a base pointer anchoring the thread's private control block</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q2', 1)">B) By scanning a global text file on the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q2', 2)">C) By sending an HTTP request to localhost</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q2', 3)">D) By rebooting the CPU on every variable access</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l4_q3">
            <div class="quiz-q-text">Under what circumstance does 'malloc()' typically use 'mmap()' instead of 'brk()' to allocate memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q3', 0)">A) For large allocations (typically exceeding 128KB), allowing the memory to be released directly back to the OS upon free() without fragmentation</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q3', 1)">B) When the computer is running on battery power</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q3', 2)">C) When allocating memory for text strings containing only vowels</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l4_q3', 3)">D) When the user is not connected to the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Application and Runtime Support Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of user-space heap allocation algorithms, multi-threaded arena architectures (jemalloc), and Thread-Local Storage mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SIGNAL HANDLING, STACK UNWINDING & EXCEPTIONS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Signal Handling, Stack Unwinding & Exceptions</div>
            <div class="level-subtitle">Investigate asynchronous kernel signals, alternate signal stacks (sigaltstack), and DWARF .eh_frame exception unwinding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Operating System Signals</h3>
                <p>Signals are the oldest form of inter-process communication in Unix, acting as software interrupts delivered asynchronously by the kernel to user-space processes. Signals notify processes of hardware traps (<code>SIGSEGV</code> segmentation fault, <code>SIGFPE</code> divide-by-zero), terminal events (<code>SIGINT</code> Ctrl+C), or OS notifications (<code>SIGCHLD</code>, <code>SIGTERM</code>).</p>
                <p>Processes configure signal behavior using <code>sigaction()</code>, specifying a custom signal handler function, ignoring the signal (<code>SIG_IGN</code>), or adopting the default action (<code>SIG_DFL</code>). Two signals can never be caught, blocked, or ignored: <code>SIGKILL</code> (immediate process termination) and <code>SIGSTOP</code> (immediate execution freeze).</p>
                <ul>
                    <li><strong>Asynchronous Delivery:</strong> The kernel interrupts the program's normal execution flow at an arbitrary instruction boundary.</li><li><strong>Uncatchable Signals:</strong> <code>SIGKILL</code> (9) and <code>SIGSTOP</code> (19) guarantee administrative control over rogue processes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Signal Handling: } \text{Action}(\text{signum}) \in \{\text{CustomHandler}, \text{SIG\_IGN}, \text{SIG\_DFL}\} \quad (\text{Except SIGKILL/SIGSTOP})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Signal Frames & Alternate Stacks (<code>sigaltstack</code>)</h3>
                <p>When the kernel delivers a signal to a process, it pushes a Signal Frame onto the user thread's current stack. The signal frame saves the interrupted instruction pointer (RIP), register states, and signal masks, and rewrites the user stack pointer to execute the signal handler.</p>
                <p>What happens if a program experiences a Stack Overflow (e.g., infinite recursion)? The stack hits the unmapped guard page, triggering a <code>SIGSEGV</code>. If the kernel tries to push the signal frame onto the exhausted stack, another fault occurs, instantly killing the process without running the handler. To catch stack overflows, programs register an Alternate Signal Stack via <code>sigaltstack()</code>.</p>
                <ul>
                    <li><strong>Signal Trampoline (<code>sigreturn</code>):</strong> Restores original processor registers and resumes execution seamlessly after handler completion.</li><li><strong>sigaltstack():</strong> Pre-allocated independent memory buffer dedicated exclusively to executing emergency signal handlers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stack Overflow Safe: } \text{SP}_{\text{handler}} = \text{AlternateStackBase} \quad (\text{Bypasses Corrupted User Stack})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>C++ Exception Handling & DWARF Stack Unwinding</h3>
                <p>When a C++ program throws an exception (<code>throw std::runtime_error()</code>), the runtime must unwind the call stack: walking backward through active stack frames, destroying local objects in reverse order of construction, until a matching <code>catch</code> block is found.</p>
                <p>Modern compilers implement Zero-Cost Exception Handling using DWARF <code>.eh_frame</code> tables. During normal execution without exceptions, zero overhead is incurred (no setjmp/longjmp checkpoints). When an exception is thrown, the runtime unwinder parses the <code>.eh_frame</code> section—which describes the exact stack layout of every function—to systematically unwind the stack.</p>
                <ul>
                    <li><strong>Zero Runtime Cost:</strong> Zero execution instructions spent establishing try-blocks during non-exceptional code execution.</li><li><strong>DWARF .eh_frame Table:</strong> Bytecode description mapping every code address to its corresponding stack frame size and saved registers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Unwind Step: } \text{Frame}_{i+1} = \text{EvaluateDWARF}(\text{.eh\_frame}, \text{RIP}_i, \text{RSP}_i)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Signal Delivery & Alternate Stack Interception Simulator</div>
            <div class="lab-subtitle">Simulate kernel signal delivery and observe how sigaltstack prevents fatal process termination during stack overflow exceptions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Triggering Event (1=Ctrl+C SIGINT, 2=Stack Overflow SIGSEGV)</span><span class="ctrl-val" id="applicationruntimesupport_l5_c1_val">2 event</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l5_c1_val').innerText = this.value + ' event'; updateLab_applicationruntimesupport_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Alternate Stack Configuration</span><span class="ctrl-val" id="applicationruntimesupport_l5_c2_val">2 stack</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l5_c2_val').innerText = this.value + ' stack'; updateLab_applicationruntimesupport_5();">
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
                <div class="ro-label">Signal Handler Execution</div>
                <div class="ro-val" id="applicationruntimesupport_l5_r1">HANDLED (Executed on Alternate Stack)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Survivability</div>
                <div class="ro-val" id="applicationruntimesupport_l5_r2">Recovered (Graceful Core Dump Saved)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l5_q1">
            <div class="quiz-q-text">Which two UNIX signals can NEVER be caught, blocked, or ignored by user-space applications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q1', 0)">A) SIGKILL and SIGSTOP</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q1', 1)">B) SIGINT and SIGTERM</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q1', 2)">C) SIGSEGV and SIGFPE</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q1', 3)">D) SIGUSR1 and SIGUSR2</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l5_q2">
            <div class="quiz-q-text">Why is 'sigaltstack()' critical for robust software error handling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q2', 0)">A) It provides an alternate, dedicated memory buffer for signal handlers, allowing the program to catch and handle stack overflow SIGSEGV crashes safely</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q2', 1)">B) It doubles the memory capacity of the computer</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q2', 2)">C) It converts C programs into JavaScript</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q2', 3)">D) It speeds up network download speeds</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l5_q3">
            <div class="quiz-q-text">What is meant by 'Zero-Cost Exception Handling' in modern C++ compilers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q3', 0)">A) No CPU instructions are executed to manage try-blocks during normal non-exceptional paths; unwinding costs are incurred only when an exception is thrown</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q3', 1)">B) Exceptions do not cost any money to purchase</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q3', 2)">C) Exceptions take zero nanoseconds to catch</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l5_q3', 3)">D) All exceptions are ignored by the compiler</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Application and Runtime Support Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of asynchronous signal frame delivery, alternate signal stacks (sigaltstack), and DWARF zero-cost exception unwinding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PACKAGE MANAGEMENT & ABI COMPATIBILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Package Management & ABI Compatibility</div>
            <div class="level-subtitle">Evaluate shared library SONAME versioning, symbol versioning, dependency solvers, and Flatpak container runtimes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Shared Library Versioning: SONAME & Symbols</h3>
                <p>When an operating system updates a shared library (e.g., <code>libssl.so</code>), it must not break existing applications compiled against older versions. UNIX systems resolve this through the SONAME mechanism.</p>
                <p>A library has a real name (<code>libfoo.so.1.2.3</code>), a linker name (<code>libfoo.so</code>), and a SONAME (<code>libfoo.so.1</code>). The SONAME major version increments only when backwards-incompatible ABI changes occur (e.g., altering function parameters or struct sizes). Linux <code>glibc</code> takes this further using Symbol Versioning: a single <code>.so</code> file can export multiple versions of the same function (<code>memcpy@@GLIBC_2.14</code> and <code>memcpy@GLIBC_2.2.5</code>), ensuring legacy binaries execute seamlessly.</p>
                <ul>
                    <li><strong>SONAME Contract:</strong> Guarantees that any library sharing the major SONAME version preserves backwards binary compatibility.</li><li><strong>Symbol Versioning:</strong> Embedding version strings directly into ELF symbol tables to bind programs to compatible implementations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dynamic Linker Rule: } \text{Match}(\text{Binary\_Dep}, \text{SONAME}) \land \text{Match}(\text{Symbol@Version})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Package Management & SAT Dependency Solvers</h3>
                <p>An operating system contains tens of thousands of software packages with intricate web-like interdependencies. Package managers (Debian <code>apt</code>/<code>dpkg</code>, Red Hat <code>rpm</code>/<code>dnf</code>, Arch <code>pacman</code>) automate package installation, verification, and upgrades.</p>
                <p>Resolving package dependencies is mathematically equivalent to the Boolean Satisfiability Problem (SAT), an NP-complete problem. Modern package managers (like <code>dnf</code> with <code>libsolv</code>) compile repository package metadata into propositional logic formulas and execute high-speed CDCL (Conflict-Driven Clause Learning) SAT solvers to find optimal conflict-free upgrade paths in milliseconds.</p>
                <ul>
                    <li><strong>Cryptographic Verification:</strong> Verifying package digital signatures (GPG) and SHA-256 checksums before unpacking.</li><li><strong>Transactional Integrity:</strong> Ensuring packages are installed atomically; if a power failure occurs mid-install, the database rolls back cleanly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Valid Installation } \iff \bigwedge_{P \in \text{Installed}} \left( P \implies \bigvee_{D \in \text{Deps}(P)} D \right) \land \bigwedge_{(C_1, C_2) \in \text{Conflicts}} \neg (C_1 \land C_2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Sandboxed Application Runtimes (Flatpak & Containers)</h3>
                <p>Traditional Linux distributions suffer from distribution fragmentation: a binary compiled for Ubuntu 24.04 fails to run on RHEL 9 due to mismatched glibc or library versions. Containerized desktop packaging (Flatpak, Snap, AppImage) decouples applications from the host operating system.</p>
                <p>Flatpak packages the application together with a standardized Runtime (e.g., GNOME Runtime 46). The application executes inside an isolated sandbox created via Linux namespaces, cgroups, and <code>bubblewrap</code>. Secure communication with host display servers and audio devices occurs through controlled D-Bus Portals.</p>
                <ul>
                    <li><strong>OSTree Technology:</strong> Content-addressed storage for operating system trees, enabling deduplication and atomic rollbacks.</li><li><strong>XDG Desktop Portals:</strong> User-consent prompt bridges granting sandboxed apps access to files, cameras, and printers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sandbox} = \text{App} + \text{Runtime} + \text{Namespaces} + \text{Seccomp} \xrightarrow{\text{D-Bus Portals}} \text{Host OS}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Shared Library SONAME & ABI Compatibility Simulator</div>
            <div class="lab-subtitle">Simulate application runtime loading behavior when updating shared libraries across minor bugfixes vs major breaking ABI changes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Library Update Type (1=Minor Bugfix 1.0->1.1, 2=Breaking ABI Change 1.0->2.0)</span><span class="ctrl-val" id="applicationruntimesupport_l6_c1_val">2 update</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l6_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l6_c1_val').innerText = this.value + ' update'; updateLab_applicationruntimesupport_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Binary Link Target</span><span class="ctrl-val" id="applicationruntimesupport_l6_c2_val">1 binary</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l6_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('applicationruntimesupport_l6_c2_val').innerText = this.value + ' binary'; updateLab_applicationruntimesupport_6();">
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
                <div class="ro-label">Dynamic Linker Binding Result</div>
                <div class="ro-val" id="applicationruntimesupport_l6_r1">FAILED: Missing libfoo.so.1 (SONAME Mismatch)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ABI Safety Enforcement</div>
                <div class="ro-val" id="applicationruntimesupport_l6_r2">PROTECTED: Crash Prevented Before Execution</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l6_q1">
            <div class="quiz-q-text">What is the primary function of a shared library SONAME (e.g., <code>libssl.so.3</code>) in UNIX systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q1', 0)">A) It specifies the binary-compatible API/ABI interface version; applications link against the SONAME to avoid loading incompatible future versions</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q1', 1)">B) It is the sound file played when the library loads</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q1', 2)">C) It encrypts the library on disk</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q1', 3)">D) It restricts the library to run only on Apple computers</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l6_q2">
            <div class="quiz-q-text">How do modern Linux package managers (like DNF with libsolv) solve complex dependency conflicts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q2', 0)">A) By transforming package dependencies and conflicts into Boolean SAT logic formulas and running high-speed SAT solvers</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q2', 1)">B) By randomly guessing which packages to delete</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q2', 2)">C) By asking the user to solve mathematical equations</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q2', 3)">D) By deleting all existing software before installing new packages</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l6_q3">
            <div class="quiz-q-text">How does Flatpak allow an application built for one Linux distribution to run seamlessly on completely different distributions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q3', 0)">A) It bundles the application with a standardized, isolated runtime environment inside an unprivileged namespace sandbox</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q3', 1)">B) It converts the application into an HTML webpage</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q3', 2)">C) It forces all distributions to install the exact same Linux kernel</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l6_q3', 3)">D) It requires all software to be recompiled from source on every boot</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Application and Runtime Support Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of shared library SONAME versioning, Boolean SAT package dependency solvers, and sandboxed container runtimes.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: POLYGLOT RUNTIMES, JIT & WEBASSEMBLY (WASI) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Polyglot Runtimes, JIT & WebAssembly (WASI)</div>
            <div class="level-subtitle">Architect Just-In-Time compilers, tiered garbage collection, WebAssembly System Interface (WASI), and autonomous runtimes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Just-In-Time (JIT) Compilation & Managed Runtimes</h3>
                <p>High-level managed languages (Java JVM, V8 JavaScript, Microsoft .NET CLR) do not compile directly to machine code; they compile to intermediate Bytecode. The language runtime executes this bytecode using tiered execution engines: starting with fast bytecode interpretation, then profiling execution hotspots, and finally invoking a Just-In-Time (JIT) compiler.</p>
                <p>The JIT compiler translates hot bytecode loops directly into native host machine code at runtime, applying speculative optimizations (inline caching, devirtualization, loop unrolling). When speculative assumptions are invalidated, the runtime executes Deoptimization (on-stack replacement / OSR), bailing back to interpreted code seamlessly.</p>
                <ul>
                    <li><strong>Tiered Compilation:</strong> Interpreter &rarr; Baseline JIT (quick startup) &rarr; Optimizing JIT (maximum peak throughput).</li><li><strong>On-Stack Replacement (OSR):</strong> Hot loops swapped from interpreter frames to compiled native stack frames mid-execution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{JIT Speedup: } T_{\text{native\_JIT}} \approx 1\text{--}1.5 \times T_{\text{C/C++}} \ll T_{\text{interpreted}} \approx 20\text{--}50 \times T_{\text{C/C++}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>WebAssembly System Interface (WASI)</h3>
                <p>WebAssembly (Wasm) originated as a high-speed, sandboxed bytecode format for web browsers. The WebAssembly System Interface (WASI) extends Wasm beyond the browser into a universal, secure, language-agnostic operating system application runtime.</p>
                <p>WASI is fundamentally Capability-Based. A WASI binary cannot access the filesystem, open network sockets, or read clock times by default. When the host OS launches a WASI module, it explicitly passes capabilities (e.g., grant read access only to directory <code>/data</code>). WASI compiles to native machine code ahead-of-time (AOT) or JIT, running at near-native speed with sub-millisecond cold starts.</p>
                <ul>
                    <li><strong>Capability Security:</strong> Zero ambient authority; modules can only invoke operating system capabilities explicitly granted at launch.</li><li><strong>Architectural Portability:</strong> A single <code>.wasm</code> binary executes identically on x86-64, ARM64, and RISC-V with mathematical memory safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{WASI Security: } \text{SyscallPermitted}(\text{op}, \text{target}) \iff \text{Capability}(\text{target}, \text{op}) \in \text{GrantedCaps}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Self-Tuning Runtimes & Fellow Honors</h3>
                <p>In cloud hyperscale environments running millions of microservices, manual runtime tuning (garbage collector flags, JIT thresholds, heap sizes) is impossible. Autonomous operating system runtimes integrate closed-loop reinforcement learning and eBPF profiling.</p>
                <p>The autonomous runtime continuously observes memory allocation rates, cache miss spikes, and tail latencies. It dynamically shifts between garbage collection strategies (generational copying vs concurrent mark-sweep), adjusts heap compaction boundaries, and generates custom machine code pathways tailored specifically to real-time silicon characteristics.</p>
                <ul>
                    <li><strong>Autonomous GC Tuning:</strong> Dynamically optimizing pause times (&lt;1ms) vs overall application throughput.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging managed JIT runtimes, capability-based WebAssembly (WASI), and autonomous runtime tuning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} T_{\text{GC\_pause}}(t) \le 1.0 \text{ ms} \quad (\text{Sub-Millisecond Autonomous Tail Latency})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">WebAssembly WASI vs Linux Container Cold-Start Optimizer</div>
            <div class="lab-subtitle">Simulate cold-start deployment latency, memory overhead, and execution density comparing Docker Linux containers vs WebAssembly (WASI) runtimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Microservice Instance Count</span><span class="ctrl-val" id="applicationruntimesupport_l7_c1_val">500 instances</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l7_c1" min="50" max="2000" step="50" value="500" oninput="document.getElementById('applicationruntimesupport_l7_c1_val').innerText = this.value + ' instances'; updateLab_applicationruntimesupport_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Runtime Engine (1=Standard Docker Container, 2=WebAssembly WASI Runtime)</span><span class="ctrl-val" id="applicationruntimesupport_l7_c2_val">2 runtime</span></div>
                    <input type="range" class="ctrl-slider" id="applicationruntimesupport_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('applicationruntimesupport_l7_c2_val').innerText = this.value + ' runtime'; updateLab_applicationruntimesupport_7();">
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
                <div class="ro-label">Total Cluster Cold-Start Latency</div>
                <div class="ro-val" id="applicationruntimesupport_l7_r1">25.0 ms (Near-Instantaneous)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cluster Memory Footprint</div>
                <div class="ro-val" id="applicationruntimesupport_l7_r2">15.0 MB (99.7% Saved)</div>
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
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l7_q1">
            <div class="quiz-q-text">What security model forms the architectural foundation of the WebAssembly System Interface (WASI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q1', 0)">A) A capability-based security model with zero ambient authority; modules can only perform OS operations on resources explicitly granted at launch</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q1', 1)">B) Giving all modules root superuser permissions</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q1', 2)">C) Restricting code execution to Sundays</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q1', 3)">D) Encrypting all files with the user's date of birth</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l7_q2">
            <div class="quiz-q-text">In managed language runtimes (like Java JVM or V8), what is 'On-Stack Replacement' (OSR)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q2', 0)">A) A JIT optimization technique that swaps an active loop from interpreted execution to newly compiled native machine code mid-execution</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q2', 1)">B) Replacing physical RAM sticks while the computer is turned on</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q2', 2)">C) A method to delete all stacks on the computer</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q2', 3)">D) Converting 64-bit pointers into 8-bit integers</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applicationruntimesupport_l7_q3">
            <div class="quiz-q-text">Why are WebAssembly (WASI) microservices capable of achieving sub-millisecond cold start times compared to Docker containers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q3', 0)">A) WASI modules run in lightweight, memory-isolated user-space runtimes without requiring guest kernel initialization, namespaces, or full OS userland boots</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q3', 1)">B) WASI modules are written in binary machine code by hand</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q3', 2)">C) WASI disables all CPU memory protection checks</button>                <button class="quiz-option" onclick="checkQuiz('applicationruntimesupport_l7_q3', 3)">D) WASI only works on supercomputers</button>
            </div>
            <div class="quiz-explanation" id="exp-applicationruntimesupport_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Application and Runtime Support Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to managed JIT compilation architectures, capability-based WebAssembly (WASI), and autonomous self-tuning runtimes.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsarun7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished System Call & Binary Runtimes Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ARUN-L1-00000000-VERIFIED</div>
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
    "applicationruntimesupport_l1_q1": {
        "correct": 0,
        "exp": "API defines source interfaces (headers); ABI defines binary execution rules (registers, stack layouts, calling conventions) at the machine level."
    },
    "applicationruntimesupport_l1_q2": {
        "correct": 0,
        "exp": "Virtual memory allows the operating system to share read-only code pages of a single shared library among hundreds of concurrent processes."
    },
    "applicationruntimesupport_l1_q3": {
        "correct": 0,
        "exp": "_start is the actual entry point provided by the C runtime library (crt0.o) that bootstraps the process environment before invoking main()."
    },
    "applicationruntimesupport_l2_q1": {
        "correct": 0,
        "exp": "Syscalls incur a performance penalty; user-space buffering stores bytes locally, issuing a single syscall only when the 4KB buffer fills."
    },
    "applicationruntimesupport_l2_q2": {
        "correct": 0,
        "exp": "The kernel returns negative error numbers; C library wrappers negate the value, store it in errno, and return -1 to the application."
    },
    "applicationruntimesupport_l2_q3": {
        "correct": 0,
        "exp": "musl is optimized for minimalism and clean static linking, dramatically shrinking container image sizes and accelerating cold start times."
    },
    "applicationruntimesupport_l3_q1": {
        "correct": 0,
        "exp": ".bss variables have no initial values; recording their byte size in the header allows the OS to allocate zeroed memory without wasting disk space."
    },
    "applicationruntimesupport_l3_q2": {
        "correct": 0,
        "exp": "ld.so is the user-space bootstrap loader that locates, loads, and relocates shared dynamic libraries required by an ELF executable."
    },
    "applicationruntimesupport_l3_q3": {
        "correct": 0,
        "exp": "Lazy binding defers symbol resolution until a function is actually called, preventing slow startup delays caused by resolving thousands of unused symbols."
    },
    "applicationruntimesupport_l4_q1": {
        "correct": 0,
        "exp": "A single global heap lock causes threads to stall on multicore chips; per-thread arenas allow concurrent, lock-free allocations."
    },
    "applicationruntimesupport_l4_q2": {
        "correct": 0,
        "exp": "The OS sets the FS_BASE register to the active thread's TLS block; accessing TLS compiles down to MOV RAX, FS:[offset]."
    },
    "applicationruntimesupport_l4_q3": {
        "correct": 0,
        "exp": "Allocations >128KB use mmap() to create independent mappings that can be cleanly unmapped and returned to the OS when freed."
    },
    "applicationruntimesupport_l5_q1": {
        "correct": 0,
        "exp": "SIGKILL (immediate process termination) and SIGSTOP (immediate pause) bypass user handlers to guarantee administrative control."
    },
    "applicationruntimesupport_l5_q2": {
        "correct": 0,
        "exp": "When a stack overflow occurs, the primary stack is exhausted; sigaltstack provides an independent buffer to execute crash-reporting handlers."
    },
    "applicationruntimesupport_l5_q3": {
        "correct": 0,
        "exp": "Zero-cost exceptions use static DWARF .eh_frame tables; normal code runs with zero overhead, and unwinding costs occur only during throws."
    },
    "applicationruntimesupport_l6_q1": {
        "correct": 0,
        "exp": "The SONAME represents the major ABI version; as long as the SONAME matches, the dynamic linker knows the binary interface remains compatible."
    },
    "applicationruntimesupport_l6_q2": {
        "correct": 0,
        "exp": "Package dependency resolution is an NP-complete problem; modern tools translate package trees into SAT clauses and solve them algorithmically."
    },
    "applicationruntimesupport_l6_q3": {
        "correct": 0,
        "exp": "Flatpak packages software with fixed runtime dependencies (runtimes), running them in isolated namespace sandboxes independent of host OS libraries."
    },
    "applicationruntimesupport_l7_q1": {
        "correct": 0,
        "exp": "WASI enforces capability-based security: a module cannot access files, sockets, or clocks unless given an explicit capability descriptor at startup."
    },
    "applicationruntimesupport_l7_q2": {
        "correct": 0,
        "exp": "OSR allows the runtime to recompile a hot executing loop and transition stack execution directly into optimized native machine code on the fly."
    },
    "applicationruntimesupport_l7_q3": {
        "correct": 0,
        "exp": "Wasm runtimes instantiate pre-compiled bytecode sandboxes in microseconds without the heavy overhead of booting container root filesystems and namespaces."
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
        "title": "Application and Runtime Support Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of executable loading, API vs ABI contracts, and static vs dynamic library linking."
    },
    "2": {
        "title": "Application and Runtime Support Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of system call wrapper mechanics, glibc vs musl runtime tradeoffs, and user-space stdio buffering."
    },
    "3": {
        "title": "Application and Runtime Support Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of ELF binary structures (.text/.bss), dynamic linking via ld.so, and Position Independent Code GOT/PLT lazy binding."
    },
    "4": {
        "title": "Application and Runtime Support Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of user-space heap allocation algorithms, multi-threaded arena architectures (jemalloc), and Thread-Local Storage mechanics."
    },
    "5": {
        "title": "Application and Runtime Support Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of asynchronous signal frame delivery, alternate signal stacks (sigaltstack), and DWARF zero-cost exception unwinding."
    },
    "6": {
        "title": "Application and Runtime Support Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of shared library SONAME versioning, Boolean SAT package dependency solvers, and sandboxed container runtimes."
    },
    "7": {
        "title": "Application and Runtime Support Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to managed JIT compilation architectures, capability-based WebAssembly (WASI), and autonomous self-tuning runtimes."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsarun' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ARUN-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_applicationruntimesupport_1() {

                    var instances = parseFloat(document.getElementById('applicationruntimesupport_l1_c1').value);
                    var libMb = parseFloat(document.getElementById('applicationruntimesupport_l1_c2').value);
                    var staticMb = (instances * libMb).toFixed(1);
                    var dynamicMb = libMb.toFixed(1);
                    var savedPct = (((staticMb - dynamicMb) / staticMb) * 100).toFixed(1);
                    document.getElementById('applicationruntimesupport_l1_r1').innerText = staticMb + ' MB (Duplicated in RAM)';
                    document.getElementById('applicationruntimesupport_l1_r2').innerText = dynamicMb + ' MB (' + savedPct + '% Shared Savings)';
                
}
function updateLab_applicationruntimesupport_2() {

                    var countK = parseFloat(document.getElementById('applicationruntimesupport_l2_c1').value);
                    var mode = parseInt(document.getElementById('applicationruntimesupport_l2_c2').value, 10);
                    var totalOps = countK * 1000;
                    var recordSize = 32;
                    var totalBytes = totalOps * recordSize;
                    if (mode === 1) {
                        var syscalls = totalOps;
                        var timeMs = (syscalls * 0.0035).toFixed(1);
                        document.getElementById('applicationruntimesupport_l2_r1').innerText = syscalls.toLocaleString() + ' Syscalls (Privilege Swapped)';
                        document.getElementById('applicationruntimesupport_l2_r2').innerText = timeMs + ' ms (Heavy Syscall Bottleneck)';
                    } else {
                        var bSyscalls = Math.ceil(totalBytes / 4096);
                        var bTimeMs = (bSyscalls * 0.004 + totalOps * 0.00002).toFixed(1);
                        document.getElementById('applicationruntimesupport_l2_r1').innerText = bSyscalls.toLocaleString() + ' Syscalls (4KB Buffers)';
                        document.getElementById('applicationruntimesupport_l2_r2').innerText = bTimeMs + ' ms (Aggregated Fast Path)';
                    }
                
}
function updateLab_applicationruntimesupport_3() {

                    var callsK = parseFloat(document.getElementById('applicationruntimesupport_l3_c1').value);
                    var mode = parseInt(document.getElementById('applicationruntimesupport_l3_c2').value, 10);
                    if (mode === 1) {
                        document.getElementById('applicationruntimesupport_l3_r1').innerText = '14.5 ms (All Symbols Bound at Launch)';
                        document.getElementById('applicationruntimesupport_l3_r2').innerText = '1.0 ns (Direct GOT Jump)';
                    } else {
                        document.getElementById('applicationruntimesupport_l3_r1').innerText = '0.4 ms (Instantaneous Launch)';
                        document.getElementById('applicationruntimesupport_l3_r2').innerText = '1.2 ns (Resolved on Demand)';
                    }
                
}
function updateLab_applicationruntimesupport_4() {

                    var th = parseFloat(document.getElementById('applicationruntimesupport_l4_c1').value);
                    var alloc = parseInt(document.getElementById('applicationruntimesupport_l4_c2').value, 10);
                    if (alloc === 1) {
                        var throughput = (12.0 / Math.pow(th, 0.45)).toFixed(1);
                        var contention = (th > 8 ? 85.0 : th * 10).toFixed(1);
                        document.getElementById('applicationruntimesupport_l4_r1').innerText = throughput + ' Mops/s (Lock Bottleneck)';
                        document.getElementById('applicationruntimesupport_l4_r2').innerText = contention + ' % Contention Overhead';
                    } else {
                        var jThroughput = (th * 1.5).toFixed(1);
                        document.getElementById('applicationruntimesupport_l4_r1').innerText = jThroughput + ' Mops/s (Linear Scaling)';
                        document.getElementById('applicationruntimesupport_l4_r2').innerText = '0.1 % (Lockless Thread Caches)';
                    }
                
}
function updateLab_applicationruntimesupport_5() {

                    var ev = parseInt(document.getElementById('applicationruntimesupport_l5_c1').value, 10);
                    var alt = parseInt(document.getElementById('applicationruntimesupport_l5_c2').value, 10);
                    if (ev === 1) {
                        document.getElementById('applicationruntimesupport_l5_r1').innerText = 'HANDLED: SIGINT Captured on Main Stack';
                        document.getElementById('applicationruntimesupport_l5_r2').innerText = 'Survives (Clean Shutdown Initiated)';
                    } else {
                        if (alt === 1) {
                            document.getElementById('applicationruntimesupport_l5_r1').innerText = 'DOUBLE FAULT: Cannot Push Frame to Blown Stack';
                            document.getElementById('applicationruntimesupport_l5_r2').innerText = 'KILLED: Process Crashed Instantly (SIGSEGV)';
                        } else {
                            document.getElementById('applicationruntimesupport_l5_r1').innerText = 'HANDLED: sigaltstack Emergency Buffer Swapped';
                            document.getElementById('applicationruntimesupport_l5_r2').innerText = 'Recovered: Stack Trace Logged Gracefully';
                        }
                    }
                
}
function updateLab_applicationruntimesupport_6() {

                    var upd = parseInt(document.getElementById('applicationruntimesupport_l6_c1').value, 10);
                    var bin = parseInt(document.getElementById('applicationruntimesupport_l6_c2').value, 10);
                    if (upd === 1) {
                        document.getElementById('applicationruntimesupport_l6_r1').innerText = 'SUCCESS: Bound to libfoo.so.1.1 (SONAME libfoo.so.1)';
                        document.getElementById('applicationruntimesupport_l6_r2').innerText = 'Compatible: Backward ABI Preserved';
                    } else {
                        document.getElementById('applicationruntimesupport_l6_r1').innerText = 'BLOCKED: Missing libfoo.so.1 (System Has libfoo.so.2)';
                        document.getElementById('applicationruntimesupport_l6_r2').innerText = 'SAFE: Prevents Memory Corruption from Altered Structs';
                    }
                
}
function updateLab_applicationruntimesupport_7() {

                    var count = parseFloat(document.getElementById('applicationruntimesupport_l7_c1').value);
                    var engine = parseInt(document.getElementById('applicationruntimesupport_l7_c2').value, 10);
                    if (engine === 1) {
                        var cTime = (count * 0.45).toFixed(1);
                        var cRamMb = (count * 35).toFixed(0);
                        document.getElementById('applicationruntimesupport_l7_r1').innerText = cTime + ' Seconds (Container Spinup)';
                        document.getElementById('applicationruntimesupport_l7_r2').innerText = Number(cRamMb).toLocaleString() + ' MB (Full Linux Stacks)';
                    } else {
                        var wTime = (count * 0.05).toFixed(1);
                        var wRamMb = (count * 0.03).toFixed(1);
                        document.getElementById('applicationruntimesupport_l7_r1').innerText = wTime + ' ms (Sub-Millisecond Cold Starts)';
                        document.getElementById('applicationruntimesupport_l7_r2').innerText = wRamMb + ' MB (Microsecond WASI Sandboxes)';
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
    updateLab_applicationruntimesupport_1();
    updateLab_applicationruntimesupport_2();
    updateLab_applicationruntimesupport_3();
    updateLab_applicationruntimesupport_4();
    updateLab_applicationruntimesupport_5();
    updateLab_applicationruntimesupport_6();
    updateLab_applicationruntimesupport_7();
    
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
