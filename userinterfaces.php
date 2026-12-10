<?php
// CFS User Interfaces
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>User Interfaces | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS User Interfaces: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete science of operating system user interfaces: TTY/PTY subsystems, standard I/O pipelines, framebuffers, VSync/Double Buffering, X11 vs Wayland, DRM/KMS kernel graphics, hardware overlay planes, libinput gesture pipelines, AT-SPI accessibility, spatial 6-DoF compositing, and direct neural BCI interfaces.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/userinterfaces.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="User Interfaces | CFS Masterclasses">
    <meta property="og:description" content="The complete science of operating system user interfaces: TTY/PTY subsystems, standard I/O pipelines, framebuffers, VSync/Double Buffering, X11 vs Wayland, DRM/KMS kernel graphics, hardware overlay planes, libinput gesture pipelines, AT-SPI accessibility, spatial 6-DoF compositing, and direct neural BCI interfaces.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/userinterfaces.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/userinterfaces.php" style="color: #76b900; font-weight: 700;">User Interfaces <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From TTYs & WIMP Desktops to Wayland Compositors, DRM/KMS, Spatial Computing & BCIs
    </div>
    <h1>User Interfaces</h1>
    <p>The complete science of operating system user interfaces: TTY/PTY subsystems, standard I/O pipelines, framebuffers, VSync/Double Buffering, X11 vs Wayland, DRM/KMS kernel graphics, hardware overlay planes, libinput gesture pipelines, AT-SPI accessibility, spatial 6-DoF compositing, and direct neural BCI interfaces.</p>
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

<!-- LEVEL 1: HOW HUMANS TALK TO COMPUTERS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">How Humans Talk to Computers</div>
            <div class="level-subtitle">Discover how operating systems bridge human senses and digital circuits through text shells and graphical desktops.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Text vs Pictures: The CLI and the GUI</h3>
                <p>At their electrical core, computers manipulate binary numbers in silicon registers. Humans, however, communicate through natural language, visual symbols, and physical gestures. The user interface (UI) is the software layer that translates human intent into machine instructions and machine states into human perception.</p>
                <p>Operating systems provide two fundamental interaction modalities: The Command-Line Interface (CLI), where users type precise textual commands, and the Graphical User Interface (GUI), where users manipulate visual abstractions (windows, icons, menus, and pointers). The CLI excels at automation, scripting, and remote server management; the GUI excels at spatial, visual, and intuitive tasks.</p>
                <ul>
                    <li><strong>CLI Efficiency:</strong> Composing powerful automated pipelines from simple, modular command-line utilities.</li><li><strong>GUI Intuitiveness:</strong> Lowering the cognitive barrier through direct physical manipulation of visual interface objects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{User Interface} \in \{\text{Textual CLI (Terminals, Shells)}, \text{Graphical GUI (Desktop Compositors, Windows)}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Pixels, Colors & The Framebuffer</h3>
                <p>Every graphical image displayed on a computer screen is composed of a dense grid of millions of tiny colored dots called Pixels. A standard 4K display features $3840 \times 2160 = 8,294,400$ individual pixels.</p>
                <p>To control these pixels, the operating system manages a dedicated region of high-speed memory called the Framebuffer. In a standard 32-bit truecolor framebuffer, every pixel is represented by four contiguous bytes: Red, Green, Blue, and an Alpha transparency channel (RGBA8888). The display hardware scans this memory array continuously, 60 to 240 times per second.</p>
                <ul>
                    <li><strong>Framebuffer Memory:</strong> Direct memory array mapping screen coordinates $(x, y)$ to memory offsets: $\text{Offset} = (y \times \text{Width} + x) \times 4$.</li><li><strong>Color Depth:</strong> 24-bit color (16.7 million colors) plus 8-bit alpha channel for transparent window compositing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{framebuffer}} = \text{Width} \times \text{Height} \times \frac{\text{BitsPerPixel}}{8} \quad (3840 \times 2160 \times 4 \approx 33.17 \text{ MB per frame})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The WIMP Paradigm (Windows, Icons, Menus, Pointer)</h3>
                <p>Pioneered at Xerox PARC in the 1970s and popularized by the Apple Macintosh and Microsoft Windows, the WIMP interface established the foundational design language of modern computing: Windows, Icons, Menus, and a Pointer.</p>
                <p>The operating system manages multiple overlapping windows, tracking coordinate boundaries, focus states, and z-ordering (which window sits on top). Input hardware (mice, touchpads) streams spatial coordinate offsets, and the OS routes click and drag events to the precise window beneath the cursor.</p>
                <ul>
                    <li><strong>Z-Order Management:</strong> Maintaining a sorted stack of active window surfaces from background wallpaper to foreground active window.</li><li><strong>Event Dispatch Loop:</strong> Capturing hardware input interrupts and transforming them into structured UI events.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hit Test: } \text{FindWindow}(x, y) = \arg\max_{W \in \text{Windows}} \{ Z(W) \mid (x, y) \in \text{Bounds}(W) \}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Display Resolution & Framebuffer Bandwidth Calculator</div>
            <div class="lab-subtitle">Calculate video memory footprint and uncompressed scanout bandwidth across varying display resolutions and refresh rates.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Screen Resolution (1=1080p, 2=1440p, 3=4K UHD, 4=8K)</span><span class="ctrl-val" id="userinterfaces_l1_c1_val">3 res</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l1_c1" min="1" max="4" step="1" value="3" oninput="document.getElementById('userinterfaces_l1_c1_val').innerText = this.value + ' res'; updateLab_userinterfaces_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Display Refresh Rate (Hz)</span><span class="ctrl-val" id="userinterfaces_l1_c2_val">60 Hz</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l1_c2" min="60" max="240" step="30" value="60" oninput="document.getElementById('userinterfaces_l1_c2_val').innerText = this.value + ' Hz'; updateLab_userinterfaces_1();">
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
                <div class="ro-label">Single Frame Buffer Size</div>
                <div class="ro-val" id="userinterfaces_l1_r1">33.2 MB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Raw Display Bandwidth</div>
                <div class="ro-val" id="userinterfaces_l1_r2">15.9 Gbps</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l1_q1">
            <div class="quiz-q-text">What is the primary role of a display Framebuffer in an operating system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q1', 0)">A) A contiguous memory buffer holding color values for every pixel on the screen, scanned out continuously to the display</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q1', 1)">B) A file that stores all user browser passwords</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q1', 2)">C) A temporary directory holding deleted desktop icons</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q1', 3)">D) A physical cable connecting the mouse to the computer</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l1_q2">
            <div class="quiz-q-text">How does an operating system determine which application window receives a mouse click event?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q2', 0)">A) By performing a Hit Test: evaluating the highest Z-order window whose spatial bounding box encompasses the (x, y) coordinates</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q2', 1)">B) By sending the click event to all running applications simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q2', 2)">C) By checking which program was launched most recently</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q2', 3)">D) By closing all open windows</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l1_q3">
            <div class="quiz-q-text">What do the four letters in the WIMP interface design paradigm stand for?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q3', 0)">A) Windows, Icons, Menus, Pointer</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q3', 1)">B) Wires, Interconnects, Memory, Processors</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q3', 2)">C) Web, Internet, Media, Protocol</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l1_q3', 3)">D) Wireless, Integrated, Modular, Platform</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: User Interfaces Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of CLI vs GUI paradigms, framebuffer pixel memory layouts, and WIMP window hit-testing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE TERMINAL, TTY & COMMAND-LINE SHELL -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Terminal, TTY & Command-Line Shell</div>
            <div class="level-subtitle">Examine the teleprinter legacy, Pseudo-Terminal (PTY) subsystems, standard I/O streams, and Unix pipelines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The TeleTYpewriter (TTY) & PTY Subsystems</h3>
                <p>In the 1960s, before video displays existed, programmers interacted with computers through electromechanical printers with built-in keyboards called TeleTYpewriters (TTYs). The computer sent ASCII characters over serial lines, and the teletype mechanically typed them onto paper rolls.</p>
                <p>Modern graphical terminal emulators (GNOME Terminal, iTerm2, Alacritty) emulate this heritage via Pseudo-Terminal (PTY) pairs. A PTY consists of a master descriptor (<code>/dev/ptmx</code>) held by the terminal emulator and a slave descriptor (<code>/dev/pts/X</code>) attached to the shell, providing line buffering, backspace handling, and control characters (<code>Ctrl+C</code> sending <code>SIGINT</code>).</p>
                <ul>
                    <li><strong>Line Discipline:</strong> Kernel subsystem parsing raw keycodes, handling canonical editing (backspace), and translating control characters.</li><li><strong>PTY Master/Slave:</strong> Bidirectional software IPC simulating a hardware serial line inside modern desktop environments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Terminal Emulator} \longleftrightarrow \text{PTY Master} \longleftrightarrow \text{Kernel Line Discipline} \longleftrightarrow \text{PTY Slave} \longleftrightarrow \text{Shell (Bash)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Standard Streams & Inter-Process Pipelines</h3>
                <p>Ken Thompson and Dennis Ritchie established a revolutionary design philosophy in Unix: 'Write programs that do one thing well, and write programs to work together'. Operating systems achieve this through Standard Streams attached to every process: Standard Input (<code>stdin</code>, file descriptor 0), Standard Output (<code>stdout</code>, fd 1), and Standard Error (<code>stderr</code>, fd 2).</p>
                <p>The Pipeline operator (<code>|</code>) connects the <code>stdout</code> of one process directly to the <code>stdin</code> of another process using a kernel-managed circular memory buffer (a Pipe). Programs execute concurrently: as Producer writes data into the pipe, Consumer reads it, enabling powerful stream data transformations with zero temporary disk files.</p>
                <ul>
                    <li><strong>Standard Descriptors:</strong> fd 0 (<code>stdin</code>), fd 1 (<code>stdout</code>), fd 2 (<code>stderr</code>), automatically inherited during <code>fork()</code>.</li><li><strong>Kernel Pipe Buffer:</strong> 64KB circular ring buffer in kernel memory with automatic backpressure when full.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pipeline: } \text{cat data.txt} \xrightarrow{\text{stdout } (fd=1)} \text{Pipe Buffer (64KB)} \xrightarrow{\text{stdin } (fd=0)} \text{grep 'pattern'}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Inside the Command-Line Shell</h3>
                <p>The shell (Bash, Zsh, Fish) is a user-space command interpreter that acts as the primary interface between the user and the operating system. When a user types a command, the shell reads the input string, parses arguments, expands environment variables (<code>$HOME</code>), and checks for built-in commands (<code>cd</code>, <code>export</code>, <code>alias</code>).</p>
                <p>For external binaries, the shell resolves the executable path using the <code>$PATH</code> variable, invokes <code>fork()</code> to spawn a child process, calls <code>dup2()</code> to wire up any requested file redirections (<code>&gt;</code> or <code>&lt;</code>), and executes <code>execve()</code>. The parent shell calls <code>waitpid()</code> to monitor execution and capture the child's exit status code.</p>
                <ul>
                    <li><strong>Fork-Exec-Wait Loop:</strong> Read Command &rarr; Parse &rarr; <code>fork()</code> &rarr; Configure Redirection &rarr; <code>execve()</code> &rarr; <code>waitpid()</code>.</li><li><strong>Exit Status Code:</strong> Integer returned by programs: 0 indicates clean success; non-zero indicates specific error states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shell Loop: } \text{while (1) } \{ \text{line} = \text{read}(); \quad \text{if } (\text{fork}() == 0) \{ \text{execve}(\text{path}); \} \quad \text{waitpid}(); \}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Terminal Pipe Buffer & Stream Backpressure Simulator</div>
            <div class="lab-subtitle">Simulate data streaming through a kernel pipe buffer, observing producer backpressure when the consumer process slows down.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Producer Write Rate (MB/s)</span><span class="ctrl-val" id="userinterfaces_l2_c1_val">100 MB/s</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l2_c1" min="10" max="200" step="10" value="100" oninput="document.getElementById('userinterfaces_l2_c1_val').innerText = this.value + ' MB/s'; updateLab_userinterfaces_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Consumer Processing Rate (MB/s)</span><span class="ctrl-val" id="userinterfaces_l2_c2_val">20 MB/s</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l2_c2" min="10" max="200" step="10" value="20" oninput="document.getElementById('userinterfaces_l2_c2_val').innerText = this.value + ' MB/s'; updateLab_userinterfaces_2();">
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
                <div class="ro-label">Pipe Buffer Occupancy (64KB Max)</div>
                <div class="ro-val" id="userinterfaces_l2_r1">64.0 KB (100% Full)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Producer Flow State</div>
                <div class="ro-val" id="userinterfaces_l2_r2">BLOCKED (Kernel Backpressure)</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l2_q1">
            <div class="quiz-q-text">What is the function of a Pseudo-Terminal (PTY) master/slave pair in modern graphical operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q1', 0)">A) It simulates an electromechanical serial terminal in software, allowing graphical terminal apps to host interactive shells with line editing and signal handling</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q1', 1)">B) It converts Wi-Fi signals into Bluetooth audio</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q1', 2)">C) It prints shell commands onto physical paper rolls</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q1', 3)">D) It formats the hard drive when you type 'exit'</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l2_q2">
            <div class="quiz-q-text">Which numerical file descriptor is assigned to Standard Error (<code>stderr</code>) in UNIX-like operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q2', 0)">A) File Descriptor 2</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q2', 1)">B) File Descriptor 0</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q2', 2)">C) File Descriptor 1</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q2', 3)">D) File Descriptor 99</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l2_q3">
            <div class="quiz-q-text">How does the Unix pipeline operator (<code>cmd1 | cmd2</code>) transfer data between two processes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q3', 0)">A) Through an in-kernel circular memory buffer, connecting the stdout of cmd1 directly to the stdin of cmd2 without temporary disk files</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q3', 1)">B) By saving data into a temporary text file on the desktop</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q3', 2)">C) By sending data over the public internet to a remote server</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l2_q3', 3)">D) By converting data into an MP4 video</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: User Interfaces Level 2 Certificate</h4>
            <p>Conferred for mastery of terminal PTY subsystems, line discipline, standard I/O streams, and Unix pipeline concurrency.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: GRAPHICAL DISPLAYS, FRAMEBUFFERS & DOUBLE BUFFERING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Graphical Displays, Framebuffers & Double Buffering</div>
            <div class="level-subtitle">Analyze rasterization, display scanout timing, screen tearing, Vertical Synchronization (VSync), and triple buffering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Screen Refresh Cycles & The Tearing Artifact</h3>
                <p>Computer displays refresh their visual contents line by line, from top-left to bottom-right, dozens of times per second (e.g., 60Hz = every 16.6ms, 144Hz = every 6.9ms). If the graphics processor writes new pixel data into the framebuffer while the display controller is actively reading from it, a visual glitch occurs.</p>
                <p>This glitch is called Screen Tearing: the upper half of the display shows the old frame, while the lower half displays the newly rendered frame, creating a jarring, fractured horizontal seam across moving objects.</p>
                <ul>
                    <li><strong>Vertical Blanking Interval (VBlank):</strong> The brief temporal pause after the display finishes drawing the bottom line before restarting at the top.</li><li><strong>Screen Tearing:</strong> Horizontal tearing caused by asynchronous framebuffer writes intersecting active display raster scanouts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{frame}} = \frac{1}{\text{Refresh Rate}} \quad (60 \text{ Hz} \implies 16.67 \text{ ms} \quad \parallel \quad 144 \text{ Hz} \implies 6.94 \text{ ms})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Double Buffering & Vertical Synchronization (VSync)</h3>
                <p>To eliminate screen tearing permanently, operating systems and GPUs employ Double Buffering. The system allocates two identical framebuffers in video RAM: the Front Buffer and the Back Buffer.</p>
                <p>The display controller reads exclusively from the Front Buffer, scanning out stable pixels to the monitor. The GPU renders newly calculated scenes exclusively into the off-screen Back Buffer. When rendering completes, the buffers are not swapped immediately; the system waits for the monitor's VBlank signal to execute an atomic pointer swap.</p>
                <ul>
                    <li><strong>Front Buffer:</strong> Display hardware actively scans out stable, completed pixels to the physical monitor.</li><li><strong>Back Buffer:</strong> GPU renders active geometry, textures, and UI elements off-screen.</li><li><strong>Atomic Swap:</strong> Reprogramming the display hardware start address during VBlank in sub-microsecond time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Swap Condition: } \text{Flip}(\text{Front}, \text{Back}) \iff \text{Status} == \text{VBlank}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Triple Buffering & Input Lag Tradeoffs</h3>
                <p>While double buffering with VSync eliminates tearing, it introduces a severe penalty: Frame Drops and Stutter. If a complex scene takes 17ms to render on a 60Hz display, it misses the VBlank deadline. The display must redraw the old front buffer a second time, dropping frame rate instantly from 60 FPS down to 30 FPS.</p>
                <p>Triple Buffering solves this by adding a third buffer (two back buffers). The GPU can immediately begin rendering the next frame into the third buffer without stalling. However, queuing multiple frames in advance introduces Input Lag: mouse clicks and keystrokes are delayed by an extra frame period before appearing on screen.</p>
                <ul>
                    <li><strong>Stutter Elimination:</strong> GPU never idles waiting for VBlank, maintaining maximum hardware rendering utilization.</li><li><strong>Input Latency Penalty:</strong> Additional buffered frames increase the delay between physical user input and visual screen response.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency: } T_{\text{input\_lag}} = N_{\text{buffers}} \times T_{\text{refresh}} \quad (3 \times 16.67 \text{ ms} \approx 50.0 \text{ ms latency})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">VSync & Multi-Buffering Frame Rate vs Input Latency Simulator</div>
            <div class="lab-subtitle">Simulate visual frame rates, stutter occurrences, and input lag when rendering under Single, Double, and Triple Buffering modes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>GPU Render Duration per Frame (ms)</span><span class="ctrl-val" id="userinterfaces_l3_c1_val">18 ms</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l3_c1" min="8" max="24" step="1" value="18" oninput="document.getElementById('userinterfaces_l3_c1_val').innerText = this.value + ' ms'; updateLab_userinterfaces_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buffering Mode (1=Single Unbuffered, 2=Double VSync, 3=Triple Buffering)</span><span class="ctrl-val" id="userinterfaces_l3_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l3_c2" min="1" max="3" step="1" value="2" oninput="document.getElementById('userinterfaces_l3_c2_val').innerText = this.value + ' mode'; updateLab_userinterfaces_3();">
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
                <div class="ro-label">Realized Display Frame Rate</div>
                <div class="ro-val" id="userinterfaces_l3_r1">30 FPS (Stutter Drop)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Motion-to-Photon Latency</div>
                <div class="ro-val" id="userinterfaces_l3_r2">33.3 ms</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l3_q1">
            <div class="quiz-q-text">What causes the visual artifact known as 'Screen Tearing'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q1', 0)">A) The GPU writes new pixel data into the framebuffer while the display hardware is in the middle of scanning out the active frame to the screen</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q1', 1)">B) The monitor has a cracked glass screen</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q1', 2)">C) The computer has run out of physical memory</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q1', 3)">D) The CPU clock frequency is set too low</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l3_q2">
            <div class="quiz-q-text">How does Double Buffering with Vertical Synchronization (VSync) eliminate screen tearing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q2', 0)">A) By rendering scenes off-screen in a Back Buffer and performing an atomic buffer swap only during the monitor's Vertical Blanking Interval (VBlank)</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q2', 1)">B) By reducing screen brightness by 50%</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q2', 2)">C) By turning off the graphics processor when the user moves the mouse</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q2', 3)">D) By restricting the monitor to display only black and white</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l3_q3">
            <div class="quiz-q-text">What is the primary drawback of Triple Buffering over Double Buffering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q3', 0)">A) It increases input lag (motion-to-photon latency) because multiple completed frames sit in a queue waiting to be displayed</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q3', 1)">B) It makes text on the screen blurry</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q3', 2)">C) It destroys the solid-state drive</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l3_q3', 3)">D) It requires three physical monitors</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: User Interfaces Level 3 Certificate</h4>
            <p>Conferred for mastery of screen refresh kinetics, screen tearing causes, Double Buffering VSync swaps, and Triple Buffering input lag tradeoffs.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: WINDOW SERVERS & DISPLAY PROTOCOLS: X11 VS WAYLAND -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Window Servers & Display Protocols: X11 vs Wayland</div>
            <div class="level-subtitle">Explore the X11 client-server protocol, the modern Wayland architecture, DMA-BUF zero-copy buffers, and compositors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The X11 Window System Architecture</h3>
                <p>Developed at MIT in 1984, the X Window System (X11) served as the foundation of Unix graphical environments for nearly four decades. X11 is architected as a network client-server protocol: the X Server controls the physical display, keyboard, and mouse; user applications are X Clients connecting via Unix domain sockets or TCP networks.</p>
                <p>Over decades, X11 accumulated severe architectural bloat. X11 originally expected the X Server to perform all font rendering and 2D drawing. Modern applications render their own UI into memory buffers using OpenGL or Vulkan. In X11, windows render into pixmaps, pass them to the X Server, which passes them to an external Compositor, which composites them and sends them back to the X Server—wasting memory and causing tearing.</p>
                <ul>
                    <li><strong>Network Transparency:</strong> Running an X11 graphical application on a supercomputer in Tokyo while displaying its window in New York.</li><li><strong>Security Vulnerability:</strong> In classic X11, any client can record all keystrokes from any other window, making keylogging trivial.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{X11 Path: } \text{Client} \xrightarrow{\text{IPC}} \text{X Server} \xrightarrow{\text{IPC}} \text{Compositor} \xrightarrow{\text{IPC}} \text{X Server} \xrightarrow{} \text{Hardware}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Wayland Architecture: Every Frame is Perfect</h3>
                <p>Kristian Høgsberg created Wayland to eliminate the convoluted indirection of X11. In Wayland, the Compositor IS the display server. There is no middleman.</p>
                <p>Under Wayland, an application renders its window directly into an off-screen buffer and sends a message to the Wayland Compositor (such as Weston, Mutter in GNOME, or KWin in KDE). The compositor blends all active window buffers using the GPU and displays the final scene with zero tearing. Every frame is guaranteed perfect.</p>
                <ul>
                    <li><strong>Compositor is the Server:</strong> Merging the display server and window compositor into a single, unified, high-performance binary.</li><li><strong>Built-In Security Isolation:</strong> Applications cannot spy on other windows' pixel contents or capture keystrokes outside their own surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wayland Path: } \text{Client} \xrightarrow{\text{Direct DMA-BUF}} \text{Wayland Compositor} \xrightarrow{\text{KMS/DRM}} \text{Display Hardware}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Shared Memory Buffers (<code>wl_shm</code>) & DMA-BUF</h3>
                <p>How do Wayland applications transfer multi-megabyte window buffers to the compositor sixty times per second without choking on IPC copying? The answer lies in zero-copy shared memory protocols.</p>
                <p>For software-rendered applications, Wayland uses <code>wl_shm</code>: the client creates an anonymous shared memory file (<code>memfd_create</code>), maps it, draws into it, and passes a file descriptor to the compositor. For hardware-accelerated GPU applications, Linux uses DMA-BUF: passing direct kernel handles to physical GPU video memory, achieving 100% zero-copy compositing.</p>
                <ul>
                    <li><strong>wl_shm Architecture:</strong> POSIX shared memory (<code>memfd_create</code>) enabling zero-copy software pixel sharing.</li><li><strong>DMA-BUF Subsystem:</strong> Linux kernel mechanism sharing GPU video memory allocations across processes via file descriptors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zero-Copy IPC: } \text{Client GPU Buffer} \xrightarrow{\text{pass } fd} \text{Compositor GPU Sampler} \quad (T_{\text{copy}} = 0 \text{ ns})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">X11 IPC Roundtrip vs Wayland Direct Compositing Simulator</div>
            <div class="lab-subtitle">Simulate rendering latency, IPC roundtrip hops, and frame drop probabilities when animating windows under X11 vs Wayland.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Display Protocol (1=Legacy X11, 2=Modern Wayland)</span><span class="ctrl-val" id="userinterfaces_l4_c1_val">2 proto</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l4_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('userinterfaces_l4_c1_val').innerText = this.value + ' proto'; updateLab_userinterfaces_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Window Animation Complexity</span><span class="ctrl-val" id="userinterfaces_l4_c2_val">50 surfaces</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l4_c2" min="10" max="100" step="10" value="50" oninput="document.getElementById('userinterfaces_l4_c2_val').innerText = this.value + ' surfaces'; updateLab_userinterfaces_4();">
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
                <div class="ro-label">Frame Delivery Latency</div>
                <div class="ro-val" id="userinterfaces_l4_r1">4.2 ms (Zero Tearing)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">IPC Buffer Copies per Frame</div>
                <div class="ro-val" id="userinterfaces_l4_r2">0 Copies (DMA-BUF Zero-Copy)</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l4_q1">
            <div class="quiz-q-text">What fundamental architectural change distinguishes Wayland from the legacy X11 Window System?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q1', 0)">A) In Wayland, the display server and the window compositor are unified into a single program, eliminating redundant IPC hops and tearing</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q1', 1)">B) Wayland can only be used on smartphones</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q1', 2)">C) Wayland eliminates the need for a graphics card</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q1', 3)">D) Wayland was written in 1970 for mechanical printers</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l4_q2">
            <div class="quiz-q-text">Why is classic X11 considered inherently insecure for modern desktop computing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q2', 0)">A) The X11 protocol allows any connected graphical client to record global keystrokes and capture pixel contents from any other window on the desktop</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q2', 1)">B) X11 transmits computer viruses over the power cable</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q2', 2)">C) X11 deletes user passwords every week</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q2', 3)">D) X11 can only display four colors</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l4_q3">
            <div class="quiz-q-text">How does Linux 'DMA-BUF' enable zero-copy GPU window compositing under Wayland?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q3', 0)">A) By passing file descriptors that reference physical GPU memory allocations directly between client and compositor without copying pixel bytes</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q3', 1)">B) By converting 3D graphics into plain text strings</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q3', 2)">C) By compressing video buffers into audio files</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l4_q3', 3)">D) By executing all drawing commands on the central CPU</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: User Interfaces Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of display server architectures, X11 protocol bottlenecks, Wayland direct compositing, and DMA-BUF zero-copy memory sharing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: GPU ACCELERATION & KERNEL MODE SETTING (KMS) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">GPU Acceleration & Kernel Mode Setting (KMS)</div>
            <div class="level-subtitle">Investigate the Direct Rendering Manager (DRM), hardware overlay planes, and the libinput event pipeline.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Direct Rendering Manager (DRM) & Kernel Mode Setting (KMS)</h3>
                <p>In early Linux desktop history, configuring video resolutions and managing GPU acceleration was handled by monolithic user-space X11 drivers running as root. If the X server crashed, it left the GPU in an unreadable video mode, causing hard system freezes.</p>
                <p>Modern operating systems manage graphics hardware through the in-kernel Direct Rendering Manager (DRM) subsystem. A critical component is Kernel Mode Setting (KMS): the kernel takes full responsibility for programming display controllers, establishing video timings, and managing connectors (HDMI, DisplayPort) via <code>/dev/dri/card0</code>.</p>
                <ul>
                    <li><strong>Kernel Mode Setting (KMS):</strong> Fast, flicker-free boot transitions from bootloader splash screens to graphical desktops.</li><li><strong>Atomic KMS API:</strong> Validating and committing multi-plane display configurations in a single atomic hardware transaction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Atomic Commit: } \text{drmModeAtomicCommit}(\text{PlaneUpdates}, \text{DRM\_MODE\_ATOMIC\_NONBLOCK})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Hardware Overlay Planes & Zero-Power Blending</h3>
                <p>Traditionally, compositing multiple overlapping windows (e.g., a video player window, cursor icon, and desktop panel) required the GPU 3D core to re-render and blend textures into a single composite framebuffer on every refresh.</p>
                <p>Modern display hardware controllers integrate dedicated Hardware Overlay Planes. The display engine features hardware scalers, color space converters, and alpha-blenders directly on the scanout pipeline. A video player can send its YUV buffer directly to a video plane, and the hardware blends it during scanout, leaving the GPU 3D core completely powered down.</p>
                <ul>
                    <li><strong>Primary Plane:</strong> Holds the standard desktop background and UI surfaces.</li><li><strong>Cursor Plane:</strong> Dedicated hardware plane for mouse pointers, updated instantly with zero GPU 3D engine wake-up.</li><li><strong>Overlay Planes:</strong> Direct scanout of video playback buffers with hardware YUV-to-RGB color space conversion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Scanout: } \text{Pixel}(x, y) = \text{Blend}(\text{Primary}(x, y), \text{Overlay}(x, y), \text{Cursor}(x, y)) \quad (\text{Zero 3D GPU Power})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>The <code>libinput</code> Input Event Processing Pipeline</h3>
                <p>Processing human input is far more complex than reading raw USB bytes. Touchpads, touchscreens, trackpoints, and optical mice have distinct physical dimensions, resolutions, and noise characteristics.</p>
                <p>Modern Linux desktops handle all input through <code>libinput</code>. <code>libinput</code> reads raw kernel events from <code>/dev/input/event*</code> (the <code>evdev</code> subsystem), filters hardware sensor jitter, applies non-linear cursor acceleration curves, implements palm rejection on laptop touchpads, and detects multi-finger pinch-to-zoom gestures.</p>
                <ul>
                    <li><strong>Palm Rejection:</strong> Analyzing touch contact surface area and pressure to ignore inadvertent thumb or palm rests while typing.</li><li><strong>Pointer Acceleration:</strong> Dynamically scaling cursor speed based on physical movement velocity: slow movements provide single-pixel precision; fast movements cross multi-monitor desktops instantly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v_{\text{cursor}} = v_{\text{physical}} \times f_{\text{accel}}(|v_{\text{physical}}|) \quad (\text{Non-Linear Velocity Scaling})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Hardware Overlay Planes vs GPU 3D Compositing Simulator</div>
            <div class="lab-subtitle">Simulate GPU power consumption and rendering utilization when playing 4K video using 3D GPU compositing vs hardware overlay scanout planes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Compositing Architecture (1=32-Bit 3D GPU Shader Blending, 2=Hardware Overlay Planes)</span><span class="ctrl-val" id="userinterfaces_l5_c1_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('userinterfaces_l5_c1_val').innerText = this.value + ' mode'; updateLab_userinterfaces_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Video Resolution (1=1080p, 2=4K UHD)</span><span class="ctrl-val" id="userinterfaces_l5_c2_val">2 res</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('userinterfaces_l5_c2_val').innerText = this.value + ' res'; updateLab_userinterfaces_5();">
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
                <div class="ro-label">GPU 3D Engine Power Consumption</div>
                <div class="ro-val" id="userinterfaces_l5_r1">0.4 Watts (3D Core Sleeping)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Battery Life Extension</div>
                <div class="ro-val" id="userinterfaces_l5_r2">+38.0 % Battery Saved</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l5_q1">
            <div class="quiz-q-text">What is Kernel Mode Setting (KMS) in the Linux graphics architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q1', 0)">A) A kernel subsystem that directly controls video display controller clocks, timings, resolutions, and display connectors (HDMI/DP)</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q1', 1)">B) A method to play video games in text mode</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q1', 2)">C) A program that cleans dust off the monitor glass</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q1', 3)">D) A setting that turns off the computer mouse</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l5_q2">
            <div class="quiz-q-text">How do Hardware Overlay Planes extend laptop battery life during video playback?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q2', 0)">A) By allowing the display controller to blend and scan out video frames directly during display rasterization, allowing the power-hungry 3D GPU core to sleep</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q2', 1)">B) By lowering the resolution to 10x10 pixels</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q2', 2)">C) By turning off the audio speakers</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q2', 3)">D) By deleting the video file after playing it</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l5_q3">
            <div class="quiz-q-text">What is the primary function of the 'libinput' library in Linux desktop environments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q3', 0)">A) To process raw input events from the kernel, applying palm rejection, cursor acceleration curves, and multi-finger touch gestures</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q3', 1)">B) To compile C++ programs into machine code</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q3', 2)">C) To download music from the internet</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l5_q3', 3)">D) To format USB flash drives</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: User Interfaces Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of Kernel Mode Setting (KMS), DRM atomic commit pipelines, hardware overlay scanout engines, and libinput gesture processing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ACCESSIBILITY & SPATIAL MULTI-MODAL COMPUTING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Accessibility & Spatial Multi-Modal Computing</div>
            <div class="level-subtitle">Evaluate AT-SPI accessibility trees, spatial AR/VR compositors, 6-DoF tracking, and sub-20ms motion-to-photon bounds.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The AT-SPI Accessibility Infrastructure</h3>
                <p>An operating system must be accessible to all humans, including users with visual impairments, motor challenges, or auditory limitations. Assistive technologies—such as screen readers (Orca), braille displays, and on-screen switch controls—require deep semantic awareness of UI hierarchies.</p>
                <p>Linux provides the Assistive Technology Service Provider Interface (AT-SPI) over D-Bus IPC. Graphical toolkits (GTK, Qt) expose an Accessibility Tree mirroring the visual widget tree. Screen readers traverse this tree, querying roles (Button, Slider, Document), text states, and keyboard focus, vocalizing changes through text-to-speech engines in real time.</p>
                <ul>
                    <li><strong>Accessibility Tree:</strong> Hierarchical semantic object tree exposing roles, actions, states, and relations via D-Bus.</li><li><strong>Focus Tracking:</strong> Instantaneous IPC notification when active UI focus shifts across applications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Accessibility Object} = \{\text{Role}, \text{StateSet}, \text{Name}, \text{Description}, \text{Actions}[\dots], \text{Children}[\dots]\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Spatial Computing & AR/VR Viewport Compositing</h3>
                <p>Spatial computing operating systems (Apple visionOS, Android XR, Monado OpenXR) transcend 2D rectangular screens, compositing digital windows, 3D volumetric meshes, and reality passthrough feeds directly into three-dimensional physical space.</p>
                <p>The spatial compositor tracks 6-Degrees-of-Freedom (6-DoF: Position $X, Y, Z$ and Orientation Yaw, Pitch, Roll) using high-speed optical camera feeds and Inertial Measurement Units (IMUs). The compositor transforms window textures into 3D world space using projection matrices, rendering stereo viewports for each eye at 90 to 120 FPS.</p>
                <ul>
                    <li><strong>6-DoF Pose Tracking:</strong> Continuous sub-millimeter position and orientation estimation via sensor fusion algorithms.</li><li><strong>Stereo Viewport Rendering:</strong> Asymmetric frustum projections matching interpupillary distance (IPD) for natural depth perception.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{P}_{\text{clip}} = \mathbf{M}_{\text{projection}} \times \mathbf{M}_{\text{view}}(\text{6DoF Pose}) \times \mathbf{M}_{\text{world}} \times \mathbf{P}_{\text{local}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Motion-to-Photon Latency & Touch Prediction</h3>
                <p>In spatial computing and virtual reality, human biology imposes a strict mathematical threshold: Motion-to-Photon Latency (the delay between physical head movement and the updated photons striking the retina) must remain strictly under 20 milliseconds. If latency exceeds 20ms, the mismatch between vestibular inner-ear balance and visual cues triggers vestibular disorientation and motion sickness.</p>
                <p>Spatial operating systems meet this deadline using Asynchronous TimeWarp (ATW) and SpaceWarp. If a 3D app misses its rendering deadline, the spatial compositor takes the previous frame and warps it in hardware using the latest microsecond head orientation pose. Modern touch controllers also use Kalman Filters and neural predictors to extrapolate finger trajectory 15ms into the future, eliminating perceived touch dragging lag.</p>
                <ul>
                    <li><strong>20ms Motion-to-Photon Threshold:</strong> Biological vestibular limit to prevent cyber-sickness and disorientation.</li><li><strong>Asynchronous TimeWarp (ATW):</strong> Hardware re-projection of completed frames using last-millisecond IMU gyro poses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{motion-to-photon}} = T_{\text{IMU}} + T_{\text{fusion}} + T_{\text{app\_render}} + T_{\text{warp}} + T_{\text{scanout}} \le 20.0 \text{ ms}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Spatial Motion-to-Photon Latency & TimeWarp Simulator</div>
            <div class="lab-subtitle">Simulate spatial computing end-to-end latency and observe how Asynchronous TimeWarp (ATW) prevents cyber-sickness when frame drops occur.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>App Render Time (ms)</span><span class="ctrl-val" id="userinterfaces_l6_c1_val">16 ms</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l6_c1" min="6" max="24" step="2" value="16" oninput="document.getElementById('userinterfaces_l6_c1_val').innerText = this.value + ' ms'; updateLab_userinterfaces_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Asynchronous TimeWarp (1=Disabled, 2=Hardware ATW Active)</span><span class="ctrl-val" id="userinterfaces_l6_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('userinterfaces_l6_c2_val').innerText = this.value + ' mode'; updateLab_userinterfaces_6();">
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
                <div class="ro-label">Realized Motion-to-Photon Latency</div>
                <div class="ro-val" id="userinterfaces_l6_r1">11.2 ms (Sub-20ms Safe)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Vestibular Sickness Risk</div>
                <div class="ro-val" id="userinterfaces_l6_r2">ZERO RISK (Smooth Re-projection)</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l6_q1">
            <div class="quiz-q-text">What is the critical biological threshold for 'Motion-to-Photon Latency' in spatial computing (AR/VR) operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q1', 0)">A) Less than 20 milliseconds, beyond which vestibular mismatch causes sensory conflict and cyber-sickness</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q1', 1)">B) Less than 5 minutes</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q1', 2)">C) Exactly 1 second</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q1', 3)">D) There is no threshold; human eyes cannot perceive latency</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l6_q2">
            <div class="quiz-q-text">How does Asynchronous TimeWarp (ATW) rescue spatial computing performance when a 3D application drops a frame?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q2', 0)">A) The compositor takes the previous frame and warps it in hardware using the very latest microsecond head orientation pose, keeping frame output smooth</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q2', 1)">B) It turns off the headset display</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q2', 2)">C) It closes all background applications</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q2', 3)">D) It lowers the volume of the audio speakers</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l6_q3">
            <div class="quiz-q-text">What role does the AT-SPI infrastructure play in Linux desktop accessibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q3', 0)">A) It provides a standard D-Bus IPC tree allowing assistive tools like screen readers to query UI widget roles, names, states, and text content</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q3', 1)">B) It increases internet download speeds for blind users</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q3', 2)">C) It translates software into spoken Spanish</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l6_q3', 3)">D) It automatically deletes complex software</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: User Interfaces Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of AT-SPI accessibility infrastructures, spatial 6-DoF computing architectures, and sub-20ms motion-to-photon latency bounds.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ZERO-LATENCY NEURAL & HOLOGRAPHIC HUMAN-MACHINE INTERFACES -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Zero-Latency Neural & Holographic Human-Machine Interfaces</div>
            <div class="level-subtitle">Architect Brain-Computer Interface (BCI) kernel drivers, foveated gaze-tracking rendering, and holographic interfaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Brain-Computer Interface (BCI) Kernel Drivers</h3>
                <p>The ultimate frontier of user interfaces bypasses physical muscles entirely: direct neural communication. Brain-Computer Interfaces (BCIs)—such as invasive microelectrode arrays (Neuralink) and non-invasive high-density EEG/EMG sensors—capture microscopic neural action potentials directly from the cerebral cortex.</p>
                <p>The operating system interfaces with neural implants via ultra-low-latency, noise-immune kernel drivers. The driver ingests thousands of neural signal channels at 30 kHz sampling rates, applies hardware bandpass filtering, and feeds spike trains into on-die neural decoder co-processors that translate intended motor cortex firing into continuous spatial UI cursor coordinates with sub-millisecond latency.</p>
                <ul>
                    <li><strong>Neural Spike Sorting:</strong> Separating action potentials from background electrical noise in real time via digital signal processors.</li><li><strong>Sub-Millisecond Intent Decoding:</strong> In-kernel machine learning models translating intended movement into OS cursor vectors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{v}_{\text{intent}}(t) = \int_0^\infty \mathbf{W}(\tau) \cdot \mathbf{s}(t - \tau) \, d\tau \quad (\mathbf{s} = \text{Neural Spike Train})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Foveated Rendering & Holographic Light-Field Compositing</h3>
                <p>The human retina does not see with uniform resolution: the fovea centralis (occupying just 2 degrees of visual field) possesses ultra-dense cone photoreceptors, while peripheral vision has dramatically lower visual acuity. Rendering an entire 16K holographic display at maximum resolution wastes 95% of GPU compute.</p>
                <p>Next-generation operating systems employ Foveated Rendering coupled to sub-millisecond eye-tracking gaze sensors. The OS compositor renders the tiny foveated gaze zone at extreme ultra-high resolution, while rendering peripheral regions at coarse resolutions with aggressive shader optimizations, reducing required pixel fill-rates by over 80%.</p>
                <ul>
                    <li><strong>Gaze Tracking Loop:</strong> High-speed infrared cameras tracking pupil center vectors at 500 Hz.</li><li><strong>Variable Rate Shading (VRS):</strong> Hardware GPU feature rendering peripheral pixels in coarse $2 \times 2$ or $4 \times 4$ blocks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shading Rate } R(\theta) = R_{\text{max}} \cdot \exp\left(-\frac{\theta^2}{2 \sigma_{\text{fovea}}^2}\right) + R_{\text{periph}} \quad (\text{Foveated Fill Reduction})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Ambient Interfaces & Fellow Honors</h3>
                <p>The future of human-machine interaction is Ambient Computing: interfaces that disappear until needed. The autonomous operating system continuously observes ambient lighting, user cognitive fatigue, acoustic environment, and task context.</p>
                <p>The autonomous UI engine dynamically restructures application layouts: expanding interactive tap targets when user tremor increases, shifting color palettes to preserve circadian melatonin levels, and synthesizing context-aware micro-interfaces that anticipate user intent before a command is completed.</p>
                <ul>
                    <li><strong>Context-Aware Adaptation:</strong> Real-time UI restructuring governed by environmental and biometric sensor telemetry.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures unifying neural BCI device drivers, foveated light-field compositing, and autonomous ambient interfaces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} T_{\text{human-intent-to-action}}(t) \to 0 \quad (\text{Frictionless Direct Neural Interaction})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Foveated Rendering GPU Bandwidth & Pixel Savings Simulator</div>
            <div class="lab-subtitle">Calculate GPU pixel fill-rate savings and memory bandwidth reductions achieved through eye-tracked foveated rendering across 8K and 16K displays.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Display Total Resolution (1=4K, 2=8K UHD, 3=16K Panoramic)</span><span class="ctrl-val" id="userinterfaces_l7_c1_val">2 display</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l7_c1" min="1" max="3" step="1" value="2" oninput="document.getElementById('userinterfaces_l7_c1_val').innerText = this.value + ' display'; updateLab_userinterfaces_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Foveated Shading Mode (1=Uniform Full Res, 2=Eye-Tracked Foveated)</span><span class="ctrl-val" id="userinterfaces_l7_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="userinterfaces_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('userinterfaces_l7_c2_val').innerText = this.value + ' mode'; updateLab_userinterfaces_7();">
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
                <div class="ro-label">Active Pixels Shaded / Frame</div>
                <div class="ro-val" id="userinterfaces_l7_r1">4.8 Mpixels (85.5% Saved)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">GPU Memory Bandwidth Required</div>
                <div class="ro-val" id="userinterfaces_l7_r2">46.2 GB/s</div>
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
        <div class="quiz-q-wrap" id="q-userinterfaces_l7_q1">
            <div class="quiz-q-text">How does Foveated Rendering achieve an 80%+ reduction in GPU shading workload on ultra-high-resolution displays?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q1', 0)">A) It uses sub-millisecond eye-tracking to render only the tiny 2-degree foveal gaze center at full resolution, shading peripheral vision at coarse resolutions</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q1', 1)">B) It turns off the display whenever the user blinks</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q1', 2)">C) It compresses all images using JPEG</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q1', 3)">D) It reduces the screen size to 1 inch</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l7_q2">
            <div class="quiz-q-text">What is the primary role of an in-kernel Brain-Computer Interface (BCI) device driver?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q2', 0)">A) To capture high-frequency neural spike signals with microsecond latency and decode motor intent directly into operating system cursor and control vectors</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q2', 1)">B) To read all user thoughts and save them in a database</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q2', 2)">C) To shock the user whenever an error occurs</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q2', 3)">D) To replace computer RAM with brain tissue</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-userinterfaces_l7_q3">
            <div class="quiz-q-text">What characterizes an Autonomous Ambient User Interface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q3', 0)">A) The UI adapts dynamically to lighting, user cognitive fatigue, and task context, expanding interactive targets and minimizing friction proactively</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q3', 1)">B) It only runs when the room is completely dark</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q3', 2)">C) It forces the user to speak commands in English</button>                <button class="quiz-option" onclick="checkQuiz('userinterfaces_l7_q3', 3)">D) It displays advertising popups continuously</button>
            </div>
            <div class="quiz-explanation" id="exp-userinterfaces_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: User Interfaces Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to Brain-Computer Interface kernel drivers, foveated light-field compositing, and autonomous ambient systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsuios7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Human-Machine Interface & Compositing Systems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-UIOS-L1-00000000-VERIFIED</div>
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
    "userinterfaces_l1_q1": {
        "correct": 0,
        "exp": "The framebuffer is the dedicated memory array mapping pixel coordinates directly to color values scanned out to the physical display."
    },
    "userinterfaces_l1_q2": {
        "correct": 0,
        "exp": "A Hit Test maps cursor $(x, y)$ coordinates against the bounding boxes of open windows, selecting the topmost window in the Z-order stack."
    },
    "userinterfaces_l1_q3": {
        "correct": 0,
        "exp": "WIMP represents the classic graphical desktop model: Windows, Icons, Menus, and a Pointer."
    },
    "userinterfaces_l2_q1": {
        "correct": 0,
        "exp": "A PTY provides software emulation of a serial terminal, allowing terminal emulators to run shells with full line discipline and job control."
    },
    "userinterfaces_l2_q2": {
        "correct": 0,
        "exp": "Standard file descriptors are: 0 for stdin, 1 for stdout, and 2 for stderr."
    },
    "userinterfaces_l2_q3": {
        "correct": 0,
        "exp": "Pipes use an in-memory kernel circular buffer (typically 64KB), streaming data directly between processes with zero disk overhead."
    },
    "userinterfaces_l3_q1": {
        "correct": 0,
        "exp": "Tearing occurs when the framebuffer is modified asynchronously during display scanout, showing parts of two different frames simultaneously."
    },
    "userinterfaces_l3_q2": {
        "correct": 0,
        "exp": "Double buffering ensures the display scans only fully rendered front buffers, swapping pointers during the blanking interval between frames."
    },
    "userinterfaces_l3_q3": {
        "correct": 0,
        "exp": "Triple buffering decouples rendering from VSync to avoid stutter, but extra buffered frames add measurable input latency to user actions."
    },
    "userinterfaces_l4_q1": {
        "correct": 0,
        "exp": "In Wayland, the compositor *is* the display server; clients render into off-screen buffers and pass descriptors directly to the compositor."
    },
    "userinterfaces_l4_q2": {
        "correct": 0,
        "exp": "X11 lacks inter-client isolation; any program connected to the X server can snoop global keystrokes, making keylogging trivial."
    },
    "userinterfaces_l4_q3": {
        "correct": 0,
        "exp": "DMA-BUF shares hardware GPU buffer memory across process boundaries via file descriptors, enabling true zero-copy compositing."
    },
    "userinterfaces_l5_q1": {
        "correct": 0,
        "exp": "KMS moves display controller configuration and video mode programming into the kernel, providing fast, flicker-free, crash-resilient display management."
    },
    "userinterfaces_l5_q2": {
        "correct": 0,
        "exp": "Hardware overlay planes perform color conversion and blending directly on the scanout pipe, keeping the main 3D GPU core in a zero-power sleep state."
    },
    "userinterfaces_l5_q3": {
        "correct": 0,
        "exp": "libinput translates raw hardware event streams into polished UI gestures, implementing non-linear acceleration and palm rejection across devices."
    },
    "userinterfaces_l6_q1": {
        "correct": 0,
        "exp": "Motion-to-photon latency must stay below 20ms to prevent disorientation caused by lag between inner-ear vestibular motion and visual updates."
    },
    "userinterfaces_l6_q2": {
        "correct": 0,
        "exp": "ATW applies a geometric rotational warp to the last rendered frame using current IMU data, maintaining smooth 90Hz+ tracking despite app stutters."
    },
    "userinterfaces_l6_q3": {
        "correct": 0,
        "exp": "AT-SPI exposes an accessibility tree over D-Bus, enabling screen readers and assistive devices to interact semantically with application interfaces."
    },
    "userinterfaces_l7_q1": {
        "correct": 0,
        "exp": "Foveated rendering matches human visual physiology: only the 2-degree foveal center has high acuity; peripheral regions can be rendered at coarse rates."
    },
    "userinterfaces_l7_q2": {
        "correct": 0,
        "exp": "BCI drivers stream high-frequency neural signals, filtering electrical noise and translating motor cortex firing into deterministic OS events."
    },
    "userinterfaces_l7_q3": {
        "correct": 0,
        "exp": "Ambient interfaces blend into the environment, dynamically adjusting tap targets, palettes, and layouts according to context and biometric telemetry."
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
        "title": "User Interfaces Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of CLI vs GUI paradigms, framebuffer pixel memory layouts, and WIMP window hit-testing."
    },
    "2": {
        "title": "User Interfaces Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of terminal PTY subsystems, line discipline, standard I/O streams, and Unix pipeline concurrency."
    },
    "3": {
        "title": "User Interfaces Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of screen refresh kinetics, screen tearing causes, Double Buffering VSync swaps, and Triple Buffering input lag tradeoffs."
    },
    "4": {
        "title": "User Interfaces Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of display server architectures, X11 protocol bottlenecks, Wayland direct compositing, and DMA-BUF zero-copy memory sharing."
    },
    "5": {
        "title": "User Interfaces Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of Kernel Mode Setting (KMS), DRM atomic commit pipelines, hardware overlay scanout engines, and libinput gesture processing."
    },
    "6": {
        "title": "User Interfaces Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of AT-SPI accessibility infrastructures, spatial 6-DoF computing architectures, and sub-20ms motion-to-photon latency bounds."
    },
    "7": {
        "title": "User Interfaces Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to Brain-Computer Interface kernel drivers, foveated light-field compositing, and autonomous ambient systems."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsuios' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-UIOS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_userinterfaces_1() {

                    var res = parseInt(document.getElementById('userinterfaces_l1_c1').value, 10);
                    var hz = parseFloat(document.getElementById('userinterfaces_l1_c2').value);
                    var resolutions = {
                        1: {w: 1920, h: 1080, name: '1080p FHD'},
                        2: {w: 2560, h: 1440, name: '1440p QHD'},
                        3: {w: 3840, h: 2160, name: '4K UHD'},
                        4: {w: 7680, h: 4320, name: '8K UHD'}
                    };
                    var r = resolutions[res];
                    var frameMb = ((r.w * r.h * 4) / (1024 * 1024)).toFixed(1);
                    var rawGbps = ((r.w * r.h * 32 * hz) / 1e9).toFixed(1);
                    document.getElementById('userinterfaces_l1_r1').innerText = frameMb + ' MB (' + r.name + ')';
                    document.getElementById('userinterfaces_l1_r2').innerText = rawGbps + ' Gbps (@' + hz + ' Hz)';
                
}
function updateLab_userinterfaces_2() {

                    var prod = parseFloat(document.getElementById('userinterfaces_l2_c1').value);
                    var cons = parseFloat(document.getElementById('userinterfaces_l2_c2').value);
                    if (prod > cons) {
                        document.getElementById('userinterfaces_l2_r1').innerText = '64.0 KB (Buffer Saturated)';
                        document.getElementById('userinterfaces_l2_r2').innerText = 'PAUSED / BLOCKED (Producer Throttled by OS)';
                    } else {
                        var occ = ((prod / cons) * 64).toFixed(1);
                        document.getElementById('userinterfaces_l2_r1').innerText = occ + ' KB (Flowing Cleanly)';
                        document.getElementById('userinterfaces_l2_r2').innerText = 'RUNNING (Zero Backpressure Stalls)';
                    }
                
}
function updateLab_userinterfaces_3() {

                    var renderMs = parseFloat(document.getElementById('userinterfaces_l3_c1').value);
                    var mode = parseInt(document.getElementById('userinterfaces_l3_c2').value, 10);
                    var refreshMs = 16.67;
                    if (mode === 1) {
                        var fps = (1000 / renderMs).toFixed(0);
                        document.getElementById('userinterfaces_l3_r1').innerText = fps + ' FPS (Severe Tearing Seams)';
                        document.getElementById('userinterfaces_l3_r2').innerText = renderMs.toFixed(1) + ' ms (Minimal Lag)';
                    } else if (mode === 2) {
                        var fps2 = renderMs <= refreshMs ? 60 : 30;
                        var lag = renderMs <= refreshMs ? 16.7 : 33.3;
                        document.getElementById('userinterfaces_l3_r1').innerText = fps2 + ' FPS (Clean VSync, Dropped Frames)';
                        document.getElementById('userinterfaces_l3_r2').innerText = lag + ' ms Input Latency';
                    } else {
                        var fps3 = (1000 / Math.max(renderMs, refreshMs)).toFixed(0);
                        var lag3 = (renderMs + 2 * refreshMs).toFixed(1);
                        document.getElementById('userinterfaces_l3_r1').innerText = fps3 + ' FPS (Smooth, Zero Stutter)';
                        document.getElementById('userinterfaces_l3_r2').innerText = lag3 + ' ms (Queued Frame Latency)';
                    }
                
}
function updateLab_userinterfaces_4() {

                    var proto = parseInt(document.getElementById('userinterfaces_l4_c1').value, 10);
                    var surf = parseFloat(document.getElementById('userinterfaces_l4_c2').value);
                    if (proto === 1) {
                        var lat = (8.5 + surf * 0.15).toFixed(1);
                        document.getElementById('userinterfaces_l4_r1').innerText = lat + ' ms (Multi-Hop IPC Overhead)';
                        document.getElementById('userinterfaces_l4_r2').innerText = '3 Copies (Client -> X -> Comp -> X)';
                    } else {
                        var wLat = (2.0 + surf * 0.04).toFixed(1);
                        document.getElementById('userinterfaces_l4_r1').innerText = wLat + ' ms (Direct GPU Compositor)';
                        document.getElementById('userinterfaces_l4_r2').innerText = '0 Copies (DMA-BUF Zero-Copy)';
                    }
                
}
function updateLab_userinterfaces_5() {

                    var mode = parseInt(document.getElementById('userinterfaces_l5_c1').value, 10);
                    var res = parseInt(document.getElementById('userinterfaces_l5_c2').value, 10);
                    if (mode === 1) {
                        var watts = res === 1 ? 6.5 : 14.8;
                        document.getElementById('userinterfaces_l5_r1').innerText = watts + ' Watts (3D Shader Blending Core Active)';
                        document.getElementById('userinterfaces_l5_r2').innerText = 'Baseline Battery Drain';
                    } else {
                        var oWatts = res === 1 ? 0.2 : 0.4;
                        document.getElementById('userinterfaces_l5_r1').innerText = oWatts + ' Watts (3D Core Completely Powered Down)';
                        document.getElementById('userinterfaces_l5_r2').innerText = '+38.0 % Extended Laptop Battery Life';
                    }
                
}
function updateLab_userinterfaces_6() {

                    var render = parseFloat(document.getElementById('userinterfaces_l6_c1').value);
                    var atw = parseInt(document.getElementById('userinterfaces_l6_c2').value, 10);
                    if (atw === 1) {
                        var totalLat = (render + 12.0).toFixed(1);
                        var risk = totalLat > 20 ? 'HIGH RISK: Cyber-Sickness / Stutter' : 'Low: Within Bounds';
                        document.getElementById('userinterfaces_l6_r1').innerText = totalLat + ' ms (Un-warped Render Delay)';
                        document.getElementById('userinterfaces_l6_r2').innerText = risk;
                    } else {
                        document.getElementById('userinterfaces_l6_r1').innerText = '11.2 ms (Hardware Re-projected Pose)';
                        document.getElementById('userinterfaces_l6_r2').innerText = 'ZERO RISK (Microsecond Gyro TimeWarp)';
                    }
                
}
function updateLab_userinterfaces_7() {

                    var disp = parseInt(document.getElementById('userinterfaces_l7_c1').value, 10);
                    var mode = parseInt(document.getElementById('userinterfaces_l7_c2').value, 10);
                    var totalPix = disp === 1 ? 8.3 : (disp === 2 ? 33.2 : 132.8);
                    if (mode === 1) {
                        var bw = (totalPix * 4 * 90 / 1000 * 8).toFixed(1);
                        document.getElementById('userinterfaces_l7_r1').innerText = totalPix + ' Mpixels (100% Uncompressed Fill)';
                        document.getElementById('userinterfaces_l7_r2').innerText = bw + ' GB/s (Saturates Bus)';
                    } else {
                        var foveatedPix = (totalPix * 0.145).toFixed(1);
                        var fovBw = (foveatedPix * 4 * 90 / 1000 * 8).toFixed(1);
                        document.getElementById('userinterfaces_l7_r1').innerText = foveatedPix + ' Mpix (85.5% Shading Compute Saved)';
                        document.getElementById('userinterfaces_l7_r2').innerText = fovBw + ' GB/s (Caches Relieved)';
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
    updateLab_userinterfaces_1();
    updateLab_userinterfaces_2();
    updateLab_userinterfaces_3();
    updateLab_userinterfaces_4();
    updateLab_userinterfaces_5();
    updateLab_userinterfaces_6();
    updateLab_userinterfaces_7();
    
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
