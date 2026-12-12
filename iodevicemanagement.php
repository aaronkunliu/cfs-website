<?php
// CFS Input/Output and Device Management
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Input/Output and Device Management | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Input/Output and Device Management: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete engineering discipline of hardware interfacing: MMIO vs PMIO, interrupt routing via APIC and MSI-X, bus master scatter-gather DMA, character/block device drivers, top/bottom half deferral, PCIe packetized TLP fabrics, IOMMU translation, and Silicon Photonics optical I/O.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/iodevicemanagement.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Input/Output and Device Management | CFS Masterclasses">
    <meta property="og:description" content="The complete engineering discipline of hardware interfacing: MMIO vs PMIO, interrupt routing via APIC and MSI-X, bus master scatter-gather DMA, character/block device drivers, top/bottom half deferral, PCIe packetized TLP fabrics, IOMMU translation, and Silicon Photonics optical I/O.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/iodevicemanagement.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/iodevicemanagement.php" style="color: #76b900; font-weight: 700;">Input/Output and Device Management <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Port I/O & Interrupts to DMA, PCIe Express, IOMMUs & Silicon Photonics
    </div>
    <h1>Input/Output and Device Management</h1>
    <p>The complete engineering discipline of hardware interfacing: MMIO vs PMIO, interrupt routing via APIC and MSI-X, bus master scatter-gather DMA, character/block device drivers, top/bottom half deferral, PCIe packetized TLP fabrics, IOMMU translation, and Silicon Photonics optical I/O.</p>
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

<!-- LEVEL 1: HOW COMPUTERS TALK TO DEVICES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">How Computers Talk to Devices</div>
            <div class="level-subtitle">Discover how the operating system communicates with keyboards, displays, storage controllers, and sensors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Peripherals, Controllers & Busses</h3>
                <p>A computer processor isolated from the external world is useless; it requires input devices to receive commands (keyboards, mice, cameras, microphones) and output devices to display results (monitors, speakers, motor actuators). Every peripheral connects to the computer through an electronic controller chip.</p>
                <p>The device controller acts as a specialized hardware bridge. It converts high-level commands from the operating system into precise electrical voltages, clock timings, and bus protocols required by physical motors, laser diodes, or sensor transducers.</p>
                <ul>
                    <li><strong>Device Controller:</strong> Dedicated silicon microchip governing physical peripheral signaling and buffering.</li><li><strong>System Bus:</strong> High-speed shared electrical interconnect linking CPU cores, memory controllers, and peripheral expansion bridges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{I/O System} = \text{Device Controller} + \text{Bus Interconnect} + \text{Kernel Driver} + \text{User Application}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Memory-Mapped I/O (MMIO) vs Port-Mapped I/O (PMIO)</h3>
                <p>Processors communicate with device controllers through two distinct hardware paradigms: Port-Mapped I/O (PMIO) and Memory-Mapped I/O (MMIO). In legacy x86 systems, PMIO used a separate 16-bit I/O address space accessed only via dedicated assembly instructions: <code>IN</code> and <code>OUT</code>.</p>
                <p>Modern computing architectures universally prefer Memory-Mapped I/O (MMIO). The controller registers are mapped directly into the physical address space of the CPU. A driver communicates with a 100-gigabit network card or GPU simply by reading and writing standard memory pointers (<code>*reg = 0x1</code>), leveraging all standard CPU load/store instructions.</p>
                <ul>
                    <li><strong>Port-Mapped I/O (PMIO):</strong> Separate 64KB I/O address space requiring special privileged CPU instructions (<code>IN</code>, <code>OUT</code>).</li><li><strong>Memory-Mapped I/O (MMIO):</strong> Peripheral control registers mapped into standard address space, accessed via pointer dereferences.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MMIO Operation: } \text{volatile uint32\_t } *reg = (\text{uint32\_t}*)(BAR0 + \text{OFFSET}); \quad *reg = \text{CMD\_START};$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Device Controller Registers: Status, Control, and Data</h3>
                <p>Inside an MMIO device controller, silicon registers are typically divided into four functional categories: the Control Register (where the OS writes commands), the Status Register (where the OS reads device health and readiness flags), the Data-In Register, and the Data-Out Register.</p>
                <p>Communication follows strict protocol handshakes. For example, to print a character on a serial port, the driver continuously checks the Status Register until the 'Transmit Buffer Empty' bit flips to 1, writes the character to the Data-Out Register, and sets the 'Start Transmission' bit in the Control Register.</p>
                <ul>
                    <li><strong>Status Register (Read-Only):</strong> Bits indicating Busy, Ready, Error, Transfer Complete, and Device Offline.</li><li><strong>Control Register (Write-Only):</strong> Bits triggering reset, initiating DMA transfers, configuring baud rates, and enabling interrupts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Handshake: } \text{while } (\text{REG\_STATUS} \ \& \ \text{BUSY\_BIT}) \ \{ \text{/* wait */} \} \quad \text{REG\_DATA} = \text{byte};$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">MMIO Device Register Latency & Bus Contention Simulator</div>
            <div class="lab-subtitle">Simulate CPU cycle overhead and register read/write latency across Port-Mapped I/O (PMIO) vs Memory-Mapped I/O (MMIO).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Architecture (1=Legacy PMIO, 2=PCIe MMIO)</span><span class="ctrl-val" id="iodevicemanagement_l1_c1_val">2 arch</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l1_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('iodevicemanagement_l1_c1_val').innerText = this.value + ' arch'; updateLab_iodevicemanagement_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Device Transaction Rate (kops/sec)</span><span class="ctrl-val" id="iodevicemanagement_l1_c2_val">100 kops</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l1_c2" min="10" max="500" step="10" value="100" oninput="document.getElementById('iodevicemanagement_l1_c2_val').innerText = this.value + ' kops'; updateLab_iodevicemanagement_1();">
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
                <div class="ro-label">Single Register Access Latency</div>
                <div class="ro-val" id="iodevicemanagement_l1_r1">25.0 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CPU Execution Overhead</div>
                <div class="ro-val" id="iodevicemanagement_l1_r2">0.25 %</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l1_q1">
            <div class="quiz-q-text">What is the key characteristic of Memory-Mapped I/O (MMIO)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q1', 0)">A) Device controller registers are assigned physical addresses within the CPU memory space, allowing drivers to access hardware using standard pointer reads and writes</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q1', 1)">B) Device registers are stored in dynamic text files on the internet</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q1', 2)">C) Devices can only communicate by sending Morse code signals</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q1', 3)">D) The CPU must shut down completely before talking to a device</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l1_q2">
            <div class="quiz-q-text">Why is Memory-Mapped I/O preferred over legacy Port-Mapped I/O in modern processors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q2', 0)">A) It eliminates specialized instruction opcodes (IN/OUT) and allows hardware drivers to utilize all standard CPU addressing modes, registers, and optimizations</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q2', 1)">B) It lowers the retail price of the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q2', 2)">C) It turns all hardware devices into wireless transmitters</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q2', 3)">D) It allows programs to run without electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l1_q3">
            <div class="quiz-q-text">In a device controller register set, what is the role of the 'Status Register'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q3', 0)">A) A read-only register indicating whether the device is busy, ready for new commands, or experiencing an error condition</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q3', 1)">B) A register that sets the current date and time on the monitor</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q3', 2)">C) A register that changes the font color of user applications</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l1_q3', 3)">D) A register that calculates mathematical square roots</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Input/Output and Device Management Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of device controllers, MMIO vs PMIO architectures, and hardware register handshaking.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: POLLING VS HARDWARE INTERRUPTS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Polling vs Hardware Interrupts</div>
            <div class="level-subtitle">Analyze the transition from CPU busy-waiting loops to hardware interrupts, the APIC, and Message Signaled Interrupts (MSI-X).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Busy-Waiting Polling Bottleneck</h3>
                <p>The simplest method for a CPU to communicate with a device is Polling (busy-waiting). The operating system executes a tight loop continuously reading the controller's Status Register: <code>while ((status &amp; READY) == 0);</code>. If a network packet arrives or a key is pressed, the loop detects the ready bit and processes the data.</p>
                <p>The fatal flaw of polling is extreme CPU waste. If a human types 5 keys per second, the processor executes hundreds of millions of fruitless reads in the idle gaps, consuming 100% of a core's execution time, burning power, generating heat, and starving other applications.</p>
                <ul>
                    <li><strong>Polling Overhead:</strong> 99.999% of CPU cycles wasted checking unchanged hardware status flags.</li><li><strong>When Polling Wins:</strong> Polling is optimal only when the device is known to respond in sub-microsecond time frames (e.g., DPDK high-speed networking).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wasted Cycles: } N_{\text{idle}} = f_{\text{CPU}} \times T_{\text{wait}} \quad (\text{e.g., } 3 \times 10^9 \text{ cycles/sec for human typing})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Hardware Interrupts & The APIC Subsystem</h3>
                <p>To eliminate busy-waiting, computer engineers invented Hardware Interrupts. Instead of the CPU constantly asking the device if it is ready, the CPU sets up the task, switches to running other useful programs, and waits for the device to signal when it needs attention.</p>
                <p>When a peripheral completes an I/O operation, it asserts a voltage signal on an Interrupt Request (IRQ) pin. The Advanced Programmable Interrupt Controller (APIC) prioritizes the request and signals the CPU. The CPU suspends its current instruction stream, reads the Interrupt Descriptor Table (IDT), and invokes the Interrupt Service Routine (ISR).</p>
                <ul>
                    <li><strong>Interrupt Request (IRQ):</strong> Physical hardware pin or signal line dedicated to peripheral event notification.</li><li><strong>APIC Architecture:</strong> Local APIC per CPU core handling timer ticks and IPIs, backed by an I/O APIC routing peripheral interrupts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency Gain } \eta = \frac{T_{\text{useful\_work}}}{T_{\text{useful\_work}} + T_{\text{ISR}}} \approx 99.9\% \quad (\text{Zero Busy-Waiting})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Message Signaled Interrupts (MSI & MSI-X)</h3>
                <p>Legacy PCI architectures routed interrupts through four shared physical pins (INTA#, INTB#, INTC#, INTD#). As servers added dozens of high-speed multi-port expansion cards, sharing four physical lines created severe interrupt storms, where the CPU had to query every device on a shared line to find which one fired.</p>
                <p>PCI Express introduced Message Signaled Interrupts (MSI) and MSI-X, eliminating physical interrupt pins entirely. When an MSI-X device needs to interrupt the CPU, it simply performs an in-band DMA memory write to a special architectural address (<code>0xFEE00000</code> on x86). MSI-X supports up to 2,048 independent interrupt vectors per device, targeting specific CPU cores.</p>
                <ul>
                    <li><strong>Pinless Interrupts:</strong> Interrupts delivered as ordinary memory write packets over high-speed PCIe serial lanes.</li><li><strong>Per-Core Vector Steering:</strong> High-speed network cards route specific RX/TX packet queues directly to dedicated CPU cores, avoiding cross-core locking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MSI-X Transaction: } \text{TLP\_Write}(\text{Addr}=0\text{xFEE00000} \mid \text{CoreID} \ll 12, \ \text{Data}=\text{VectorID})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Polling vs Interrupt CPU Utilization Simulator</div>
            <div class="lab-subtitle">Simulate CPU workload utilization and event response latency when processing peripheral events via polling versus hardware interrupts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Device Event Rate (events/sec)</span><span class="ctrl-val" id="iodevicemanagement_l2_c1_val">500 events/s</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l2_c1" min="10" max="10000" step="100" value="500" oninput="document.getElementById('iodevicemanagement_l2_c1_val').innerText = this.value + ' events/s'; updateLab_iodevicemanagement_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Paradigm (1=Continuous Polling, 2=Hardware Interrupts)</span><span class="ctrl-val" id="iodevicemanagement_l2_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l2_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('iodevicemanagement_l2_c2_val').innerText = this.value + ' mode'; updateLab_iodevicemanagement_2();">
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
                <div class="ro-label">CPU Core Utilization</div>
                <div class="ro-val" id="iodevicemanagement_l2_r1">0.15 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Event Processing Latency</div>
                <div class="ro-val" id="iodevicemanagement_l2_r2">3.2 μs</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l2_q1">
            <div class="quiz-q-text">Why is continuous polling (busy-waiting) detrimental for low-frequency devices like keyboards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q1', 0)">A) The CPU burns 100% of a core's compute cycles reading unchanged hardware status registers in a tight loop, wasting power and starving other tasks</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q1', 1)">B) Polling causes the keys to wear out mechanically</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q1', 2)">C) Polling deletes all text files on the desktop</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q1', 3)">D) Keyboards cannot be polled under any circumstances</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l2_q2">
            <div class="quiz-q-text">How does Message Signaled Interrupts (MSI / MSI-X) fundamentally replace legacy PCI interrupt pins?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q2', 0)">A) Devices trigger interrupts by issuing an in-band DMA memory write packet directly over the PCIe bus to the processor's local APIC address</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q2', 1)">B) Devices send optical laser pulses through the computer chassis</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q2', 2)">C) Devices connect directly to the computer speaker to emit an audio beep</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q2', 3)">D) Devices reboot the operating system whenever data arrives</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l2_q3">
            <div class="quiz-q-text">What is the primary advantage of MSI-X supporting up to 2,048 independent interrupt vectors per device?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q3', 0)">A) Multi-queue devices (like 100GbE NICs) can steer individual packet queues directly to specific CPU cores, eliminating multi-core lock contention</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q3', 1)">B) It increases the screen refresh rate to 2000Hz</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q3', 2)">C) It allows 2,048 users to log in simultaneously on one keyboard</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l2_q3', 3)">D) It doubles the physical capacity of motherboard RAM</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Input/Output and Device Management Level 2 Certificate</h4>
            <p>Conferred for mastery of polling vs interrupt mechanics, APIC interrupt routing, and MSI-X pinless vector steering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DIRECT MEMORY ACCESS (DMA) & RING BUFFERS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Direct Memory Access (DMA) & Ring Buffers</div>
            <div class="level-subtitle">Examine Programmed I/O limitations, Bus Master Scatter-Gather DMA, circular ring buffers, and cache coherency.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Programmed I/O (PIO) vs Direct Memory Access (DMA)</h3>
                <p>In early computers, all data movement between peripherals and RAM was mediated by the CPU through Programmed I/O (PIO). To read a 4KB disk block, the CPU had to read each 2-byte word from a device register and store it into RAM using explicit assembly loop instructions.</p>
                <p>Under PIO, transferring a multi-gigabyte file consumes 100% of CPU processing bandwidth. Direct Memory Access (DMA) delegates data transfers to specialized hardware. The CPU configures the source address, destination address, and byte count on a DMA controller, and then steps aside. The DMA engine streams data directly between peripheral hardware and system RAM across the memory bus.</p>
                <ul>
                    <li><strong>PIO Bottleneck:</strong> CPU executes two memory bus transactions for every word: Read from Device &rarr; Write to RAM.</li><li><strong>DMA Autonomous Streaming:</strong> The DMA controller masters the memory bus, moving gigabytes per second with zero CPU instructions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{PIO}} \propto N_{\text{words}} \times (T_{\text{read}} + T_{\text{write}}) \gg T_{\text{DMA}} = \frac{\text{Total Payload}}{\text{Bus Bandwidth}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Scatter-Gather DMA & Circular Ring Buffers</h3>
                <p>Because virtual memory divides memory into fragmented 4KB physical page frames, large data payloads (e.g., a 1MB video stream) rarely reside in contiguous physical RAM. If a DMA controller required physically contiguous buffers, the operating system would constantly fail allocations.</p>
                <p>Modern controllers support Scatter-Gather DMA. The driver builds a linked list or array of Descriptors in memory, each containing a physical pointer and a length. The DMA hardware autonomously traverses this descriptor chain, 'gathering' scattered memory pages and streaming them to the device. High-speed networking uses Circular Ring Buffers with Head and Tail pointers for non-blocking packet pipelines.</p>
                <ul>
                    <li><strong>Scatter-Gather List (SGL):</strong> Array of physical page addresses enabling multi-megabyte transfers across fragmented RAM.</li><li><strong>Circular Ring Buffer:</strong> Producer/consumer queue where hardware and driver update Head and Tail pointers independently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SGL} = \{(P_{\text{phys}, 1}, L_1), (P_{\text{phys}, 2}, L_2), \dots, (P_{\text{phys}, n}, L_n)\} \quad (\sum L_i = \text{Total Payload})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Cache Coherency & DMA Memory Barriers</h3>
                <p>When a peripheral writes data directly to RAM via DMA, it bypasses the CPU's on-die L1/L2/L3 caches. If the CPU recently cached that memory address, the cache now contains stale data. Conversely, if the CPU wrote data that still sits dirty in cache, the DMA controller reads stale data from RAM.</p>
                <p>On hardware with cache-coherent interconnects (like x86 PCIe Root Complexes with bus snooping), the hardware automatically invalidates or flushes matching cache lines during DMA transfers. On non-coherent architectures (like many ARM microcontrollers), the kernel driver must explicitly execute cache invalidation and memory barrier instructions before and after every DMA transfer.</p>
                <ul>
                    <li><strong>Hardware Bus Snooping:</strong> Root Complex monitoring PCIe DMA transactions and updating CPU cache tags automatically.</li><li><strong>Explicit Cache Maintenance:</strong> <code>dma_sync_single_for_cpu()</code> and <code>dma_sync_single_for_device()</code> flushing dirty cache lines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coherency Condition: } \text{Value}_{\text{RAM}}(A) \equiv \text{Value}_{\text{L1Cache}}(A) \equiv \text{Value}_{\text{DMABuffer}}(A)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">PIO vs Bus Master Scatter-Gather DMA Simulator</div>
            <div class="lab-subtitle">Compare memory transfer throughput and CPU availability when moving large data payloads via Programmed I/O vs Scatter-Gather DMA.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transfer Payload Size (MB)</span><span class="ctrl-val" id="iodevicemanagement_l3_c1_val">16 MB</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l3_c1" min="1" max="64" step="1" value="16" oninput="document.getElementById('iodevicemanagement_l3_c1_val').innerText = this.value + ' MB'; updateLab_iodevicemanagement_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transfer Architecture (1=PIO via CPU, 2=Scatter-Gather DMA)</span><span class="ctrl-val" id="iodevicemanagement_l3_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('iodevicemanagement_l3_c2_val').innerText = this.value + ' mode'; updateLab_iodevicemanagement_3();">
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
                <div class="ro-label">Payload Transfer Latency</div>
                <div class="ro-val" id="iodevicemanagement_l3_r1">1.0 ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CPU Execution Availability</div>
                <div class="ro-val" id="iodevicemanagement_l3_r2">99.8 % (Idle/Productive)</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l3_q1">
            <div class="quiz-q-text">What is the primary operational advantage of Direct Memory Access (DMA) over Programmed I/O (PIO)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q1', 0)">A) DMA controllers transfer data directly between peripherals and physical RAM across the memory bus without consuming CPU execution cycles</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q1', 1)">B) DMA makes computers smaller in physical size</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q1', 2)">C) DMA eliminates the need for software device drivers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q1', 3)">D) DMA works without electric power</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l3_q2">
            <div class="quiz-q-text">How does Scatter-Gather DMA enable large data transfers across non-contiguous physical memory pages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q2', 0)">A) The driver passes a linked descriptor list of physical addresses and lengths, which the DMA hardware traverses sequentially</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q2', 1)">B) By moving all physical RAM chips into a single line</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q2', 2)">C) By encrypting the data with an MD5 hash</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q2', 3)">D) By deleting non-contiguous pages</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l3_q3">
            <div class="quiz-q-text">What risk arises if a DMA controller writes data to RAM on an architecture without hardware cache snooping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q3', 0)">A) The CPU may continue reading stale data from its on-die L1/L2 cache because the cache is unaware that RAM was updated by the device</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q3', 1)">B) The motherboard will catch fire</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q3', 2)">C) The screen will display only inverted colors</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l3_q3', 3)">D) All hard drive partitions will be deleted</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Input/Output and Device Management Level 3 Certificate</h4>
            <p>Conferred for mastery of Direct Memory Access (DMA) architectures, scatter-gather descriptor chains, circular ring buffers, and cache coherency.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DEVICE DRIVERS & TOP/BOTTOM HALVES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Device Drivers & Top/Bottom Halves</div>
            <div class="level-subtitle">Investigate character vs block drivers, interrupt splitting (hard IRQ top half vs softirqs/workqueues), and threaded IRQs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Anatomy of an OS Device Driver</h3>
                <p>A device driver is a kernel software module that translates generic operating system abstractions (read, write, open, close) into device-specific hardware register manipulations. In Linux, device drivers are categorized primarily as Character Devices, Block Devices, or Network Interfaces.</p>
                <p>Character devices (serial ports, sensor transducers, sound cards) stream unbuffered sequential bytes directly to applications. Block devices (SSDs, hard drives) transfer fixed-size blocks mediated by the kernel page cache. Drivers register major numbers (identifying driver type) and minor numbers (identifying specific physical hardware instances).</p>
                <ul>
                    <li><strong>Character Devices (<code>cdev</code>):</strong> Direct byte-stream access represented in <code>/dev</code> filesystem nodes via <code>mknod</code>.</li><li><strong>Operations Table:</strong> <code>struct file_operations</code> mapping VFS open, read, write, and ioctl functions to driver C routines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Device Node: } \text{dev\_t} = (\text{Major Number} \ll 20) \mid \text{Minor Number}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Top Half vs Bottom Half Processing</h3>
                <p>When a hardware interrupt fires, the CPU pauses everything and disables local interrupts to run the Interrupt Service Routine (ISR). Because keeping interrupts disabled degrades system responsiveness and causes dropped packets on other devices, the ISR must complete as fast as humanly possible.</p>
                <p>Modern operating systems split interrupt handling into two halves: The Top Half (Hard IRQ) runs immediately with interrupts disabled; it performs minimal urgent work (reading hardware status, acknowledging the interrupt line, and copying data into a kernel queue). It then schedules the Bottom Half (Softirqs, Tasklets, or Workqueues) to execute deferred processing with interrupts safely re-enabled.</p>
                <ul>
                    <li><strong>Top Half (Hard IRQ):</strong> Sub-microsecond execution; acknowledges hardware; cannot sleep or block on locks.</li><li><strong>Bottom Half (Softirq / Workqueue):</strong> Deferred execution; handles protocol decoding, buffer management; workqueues can sleep.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{total}} = T_{\text{top\_half}} (\text{Hard IRQ} \le 2\,\mu\text{s}) + T_{\text{bottom\_half}} (\text{Deferred Softirq/Thread})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Threaded Interrupt Handlers & Latency Bounds</h3>
                <p>In traditional Linux, softirqs run in an arbitrary interrupt context, stealing time from whatever user process was running when the interrupt triggered. This makes strict real-time deadline guarantees impossible.</p>
                <p>The PREEMPT_RT patch and modern Linux introduced Threaded Interrupt Handlers (<code>request_threaded_irq()</code>). The bottom half executes inside a dedicated real-time kernel thread (<code>ksoftirqd</code> or <code>irq/XX</code>). This allows the operating system scheduler to assign standard real-time priorities (SCHED_FIFO) to interrupt processing, preventing high-bandwidth network floods from starving critical control tasks.</p>
                <ul>
                    <li><strong>ksoftirqd Daemons:</strong> Per-core kernel threads executing deferred bottom-half work under scheduler control.</li><li><strong>Priority Inversion Prevention:</strong> Critical real-time control threads can be given higher scheduling priority than non-urgent network drivers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Schedulable IRQ: } \text{Priority}(\text{irq\_thread}) \in [1, 99] \quad (\text{SCHED\_FIFO Deterministic Execution})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Top-Half Hard-IRQ vs Bottom-Half Deferral Simulator</div>
            <div class="lab-subtitle">Simulate interrupt latency jitter and system responsiveness under heavy network packet arrivals with top/bottom half splitting.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Packet Arrival Rate (kpps)</span><span class="ctrl-val" id="iodevicemanagement_l4_c1_val">300 kpps</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l4_c1" min="50" max="1000" step="50" value="300" oninput="document.getElementById('iodevicemanagement_l4_c1_val').innerText = this.value + ' kpps'; updateLab_iodevicemanagement_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hard-IRQ Top Half Duration (μs)</span><span class="ctrl-val" id="iodevicemanagement_l4_c2_val">1.0 μs</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l4_c2" min="0.5" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('iodevicemanagement_l4_c2_val').innerText = this.value + ' μs'; updateLab_iodevicemanagement_4();">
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
                <div class="ro-label">CPU Time in Interrupt Context</div>
                <div class="ro-val" id="iodevicemanagement_l4_r1">30.0 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interrupt Masking Jitter</div>
                <div class="ro-val" id="iodevicemanagement_l4_r2">1.0 μs (Bounded)</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l4_q1">
            <div class="quiz-q-text">Why do modern operating systems split hardware interrupt processing into Top Half and Bottom Half routines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q1', 0)">A) The Top Half runs with interrupts disabled to perform minimal urgent hardware acknowledgments, while the Bottom Half defers heavy processing with interrupts re-enabled</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q1', 1)">B) Because the CPU can only execute code on the top half of the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q1', 2)">C) To allow user games to run inside the interrupt handler</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q1', 3)">D) Because C compilers only support half of an interrupt at a time</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l4_q2">
            <div class="quiz-q-text">What is the key limitation imposed on a Top-Half hard interrupt service routine (ISR)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q2', 0)">A) It must never sleep, block on a mutex, or call functions that allocate dynamic memory that could wait for I/O</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q2', 1)">B) It cannot read CPU registers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q2', 2)">C) It can only be written in assembly language</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q2', 3)">D) It must finish executing in exactly 1 second</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l4_q3">
            <div class="quiz-q-text">How do Threaded Interrupt Handlers enhance real-time operating system determinism?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q3', 0)">A) By executing deferred interrupt routines inside schedulable kernel threads that can be assigned strict real-time priorities (SCHED_FIFO)</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q3', 1)">B) By disabling all peripheral hardware</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q3', 2)">C) By converting hardware interrupts into text messages</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l4_q3', 3)">D) By overclocking the processor during every interrupt</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Input/Output and Device Management Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of device driver architectures, character vs block devices, top/bottom half deferral, and threaded IRQ scheduling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIGH-SPEED BUSES & PCIE INTERCONNECTS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">High-Speed Buses & PCIe Interconnects</div>
            <div class="level-subtitle">Explore the PCI Express serial packetized architecture, Root Complex routing, TLP packet flows, and USB xHCI subsystems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>PCI Express (PCIe): The Serial Revolution</h3>
                <p>In the 1990s, expansion cards used legacy PCI: a 32-bit or 64-bit parallel bus where all cards shared the same copper traces. At high frequencies, clock skew (signals arriving at different nanosecond offsets across parallel wires) and electrical trace reflections imposed an insurmountable physical bottleneck (capping PCI at 133 MHz).</p>
                <p>PCI Express (PCIe) replaced parallel buses with high-speed point-to-point serial links. A PCIe connection consists of one or more dedicated Lanes (x1, x4, x8, x16). Each lane features two low-voltage differential signaling (LVDS) copper wire pairs: one for transmitting and one for receiving.</p>
                <ul>
                    <li><strong>Clock Skew Elimination:</strong> High-speed serial links embed clock signals directly into the data stream via 8b/10b or 128b/130b line encoding.</li><li><strong>Point-to-Point Topology:</strong> Dedicated full-duplex lanes for every peripheral slot without shared bus contention.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Raw Bandwidth: } \text{BW}_{\text{link}} = N_{\text{lanes}} \times R_{\text{transfer}} \times \eta_{\text{encoding}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The PCIe Root Complex & Transaction Layer Packets (TLP)</h3>
                <p>At the center of the PCIe hierarchy sits the Root Complex, integrated directly into the CPU processor die. The Root Complex connects CPU execution cores and memory controllers to PCIe switch fabrics and endpoint devices (GPUs, NVMe drives, network adapters).</p>
                <p>Communication over PCIe is completely packetized, structured like a miniature high-speed local area network. Operations travel as Transaction Layer Packets (TLPs): Memory Read/Write, I/O Read/Write, Configuration Read/Write, and Message Packets. A GPU reads host memory by sending a TLP Memory Read request to the Root Complex.</p>
                <ul>
                    <li><strong>Base Address Registers (BARs):</strong> Silicon registers programmed at boot by the OS to map device MMIO ranges into physical address space.</li><li><strong>Split Transactions:</strong> Non-blocking requests where the requester sends a Read TLP and the completer returns a Completion TLP with payload data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TLP Structure: } [\text{Header (12/16 B)} \parallel \text{Payload (up to 4096 B)} \parallel \text{End-to-End CRC (4 B)}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>PCIe Generation Scaling & USB 3/4 xHCI</h3>
                <p>PCIe throughput has doubled consistently across generations: Gen 1 (2.5 GT/s, 250 MB/s/lane), Gen 2 (5 GT/s, 500 MB/s/lane), Gen 3 (8 GT/s, 985 MB/s/lane), Gen 4 (16 GT/s, 1.97 GB/s/lane), Gen 5 (32 GT/s, 3.94 GB/s/lane), and Gen 6 (64 GT/s using PAM4 multilevel signaling). A PCIe Gen 5 x16 slot delivers an astonishing 63 GB/s bidirectional throughput.</p>
                <p>For external peripherals, the Universal Serial Bus (USB) evolved to USB 3.x and USB4 (up to 40 Gbps) governed by the Extensible Host Controller Interface (xHCI). xHCI uses ring buffers (Transfer Request Blocks / TRBs) mapped directly to USB endpoints, supporting control, bulk, interrupt, and isochronous (time-guaranteed audio/video) transfers.</p>
                <ul>
                    <li><strong>PAM4 Encoding:</strong> Pulse Amplitude Modulation (4 voltage levels) transmitting 2 bits per electrical baud symbol in PCIe 6.0.</li><li><strong>xHCI Architecture:</strong> Virtualized host controller interface supporting thousands of concurrent USB endpoints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PCIe Gen 5 x16 Bandwidth: } 16 \times 32 \times 10^9 \times \frac{128}{130} \times \frac{1}{8} \approx 63.0 \text{ GB/s}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">PCIe Generation & Lane Bandwidth Calculator</div>
            <div class="lab-subtitle">Calculate theoretical and payload data throughput across various PCIe generations (Gen 3 to Gen 6) and lane widths (x1 to x16).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PCIe Generation (3, 4, 5, or 6)</span><span class="ctrl-val" id="iodevicemanagement_l5_c1_val">5 Gen</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l5_c1" min="3" max="6" step="1" value="5" oninput="document.getElementById('iodevicemanagement_l5_c1_val').innerText = this.value + ' Gen'; updateLab_iodevicemanagement_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lane Width (1, 4, 8, or 16 lanes)</span><span class="ctrl-val" id="iodevicemanagement_l5_c2_val">16 lanes</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l5_c2" min="1" max="16" step="1" value="16" oninput="document.getElementById('iodevicemanagement_l5_c2_val').innerText = this.value + ' lanes'; updateLab_iodevicemanagement_5();">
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
                <div class="ro-label">Unidirectional Bandwidth</div>
                <div class="ro-val" id="iodevicemanagement_l5_r1">63.0 GB/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Encoding Line Protocol</div>
                <div class="ro-val" id="iodevicemanagement_l5_r2">128b/130b (98.5% Efficiency)</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l5_q1">
            <div class="quiz-q-text">Why did point-to-point serial PCIe replace parallel PCI buses in high-performance computer architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q1', 0)">A) Parallel buses suffered from electrical clock skew across parallel traces at high frequencies; serial PCIe embeds the clock in the data stream and uses dedicated lanes</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q1', 1)">B) Parallel PCI consumed too much water</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q1', 2)">C) Serial cables were cheaper to manufacture in gold</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q1', 3)">D) Parallel PCI could only transmit letters, not numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l5_q2">
            <div class="quiz-q-text">What is a Transaction Layer Packet (TLP) in the PCI Express protocol?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q2', 0)">A) The primary packetized data unit used to communicate memory reads, memory writes, configuration commands, and interrupts across the PCIe fabric</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q2', 1)">B) A text message sent between user web browsers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q2', 2)">C) An encrypted password stored in BIOS flash</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q2', 3)">D) A physical screw holding the expansion card in place</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l5_q3">
            <div class="quiz-q-text">What modulation scheme allows PCIe Generation 6 to double bandwidth per pin over PCIe Gen 5?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q3', 0)">A) PAM4 (Pulse Amplitude Modulation 4-Level), which transmits 2 bits per electrical symbol instead of 1 bit NRZ</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q3', 1)">B) FM Radio Frequency Modulation</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q3', 2)">C) Morse Code light pulses</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l5_q3', 3)">D) Analog Audio Wave Modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Input/Output and Device Management Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of PCI Express serial packet architectures, Root Complex topologies, TLP transactions, and xHCI USB protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: I/O VIRTUALIZATION & KERNEL BYPASS DRIVERS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">I/O Virtualization & Kernel Bypass Drivers</div>
            <div class="level-subtitle">Evaluate IOMMUs (VT-d, AMD-Vi), SR-IOV virtual functions, VFIO pass-through, and user-space DPDK/SPDK bypass.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The I/O Memory Management Unit (IOMMU)</h3>
                <p>Traditional DMA is a massive security hazard in virtualized and multi-tenant systems: a rogue peripheral or compromised driver can program a DMA controller to overwrite any physical memory address, bypassing all CPU page table protections. The I/O Memory Management Unit (IOMMU, Intel VT-d / AMD-Vi) solves this.</p>
                <p>The IOMMU sits between the PCIe fabric and system memory. Just as the CPU MMU translates virtual addresses to physical RAM for applications, the IOMMU translates Device Virtual Addresses (IOVA) to physical addresses for peripherals. It validates access permissions and prevents DMA attacks.</p>
                <ul>
                    <li><strong>DMA Remapping:</strong> Translating peripheral IOVA to host physical addresses via multi-level I/O page tables.</li><li><strong>Interrupt Remapping:</strong> Converting physical MSI-X interrupts into virtualized guest interrupts, enforcing isolation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Peripheral DMA Address (IOVA)} \xrightarrow{\text{IOMMU Page Walk}} \text{Host Physical Address (HPA)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Single Root I/O Virtualization (SR-IOV)</h3>
                <p>In cloud computing hypervisors, multiple virtual machines need network and storage access. Traditional software virtualization emulates virtual NICs (like e1000 or virtio), requiring the hypervisor to inspect and copy every packet, consuming up to 30% of host CPU cycles.</p>
                <p>Single Root I/O Virtualization (SR-IOV) moves virtualization into peripheral silicon. A single physical PCIe card exposes one primary Physical Function (PF) and up to 256 lightweight Virtual Functions (VFs). Using VFIO (Virtual Function I/O), the hypervisor passes a dedicated VF directly into a guest VM, achieving bare-metal wire-speed I/O.</p>
                <ul>
                    <li><strong>Physical Function (PF):</strong> Full PCIe function used by the host OS to configure global hardware and spawn virtual instances.</li><li><strong>Virtual Function (VF):</strong> Lightweight, isolated PCIe endpoint passed directly into a guest VM address space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput Gain } S = \frac{\text{Line Rate (SR-IOV Bare-Metal)}}{\text{Hypervisor Software Bridge Emulation}} \approx 3\text{--}5\times$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Kernel Bypass Drivers (DPDK & SPDK)</h3>
                <p>Even with multi-core CPUs and gigabit links, standard Linux network stacks struggle to process 100-gigabit links (transmitting 148 million packets per second). The kernel overhead of handling 148 million interrupts, allocating <code>sk_buff</code> structs, and context switching overwhelms the CPU.</p>
                <p>Kernel Bypass frameworks—such as DPDK (Data Plane Development Kit) for networking and SPDK (Storage Performance Development Kit) for NVMe—completely eliminate the kernel from the data path. User-space applications map device MMIO registers directly into their process memory via VFIO and run high-speed lockless polling loops.</p>
                <ul>
                    <li><strong>Poll Mode Drivers (PMD):</strong> Continuously polling hardware descriptor rings in user space, achieving sub-microsecond packet latency.</li><li><strong>Zero-Copy Data Plane:</strong> Application processes packet payloads directly in DMA ring buffers without kernel context switches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPDK Packet Rate: } R > 100 \times 10^6 \text{ pps} \gg \text{Standard Kernel Stack: } R \approx 2 \times 10^6 \text{ pps}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">IOMMU Translation & DPDK Kernel Bypass Simulator</div>
            <div class="lab-subtitle">Simulate packet forwarding throughput and CPU core consumption when comparing standard Linux kernel networking vs user-space DPDK polling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Port Speed (Gbps)</span><span class="ctrl-val" id="iodevicemanagement_l6_c1_val">40 Gbps</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l6_c1" min="10" max="100" step="10" value="40" oninput="document.getElementById('iodevicemanagement_l6_c1_val').innerText = this.value + ' Gbps'; updateLab_iodevicemanagement_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Driver Architecture (1=Standard Kernel Stack, 2=DPDK Kernel Bypass)</span><span class="ctrl-val" id="iodevicemanagement_l6_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('iodevicemanagement_l6_c2_val').innerText = this.value + ' mode'; updateLab_iodevicemanagement_6();">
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
                <div class="ro-label">Packet Forwarding Throughput</div>
                <div class="ro-val" id="iodevicemanagement_l6_r1">59.5 Mpps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">End-to-End Frame Latency</div>
                <div class="ro-val" id="iodevicemanagement_l6_r2">0.8 μs</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l6_q1">
            <div class="quiz-q-text">What critical security and isolation function does an I/O Memory Management Unit (IOMMU) provide?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q1', 0)">A) It translates device DMA addresses (IOVA) to physical RAM addresses, preventing rogue or compromised peripherals from accessing unauthorized memory</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q1', 1)">B) It encrypts text messages sent to printers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q1', 2)">C) It speeds up typing speed on mechanical keyboards</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q1', 3)">D) It replaces CPU L1 cache with flash storage</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l6_q2">
            <div class="quiz-q-text">How does Single Root I/O Virtualization (SR-IOV) accelerate cloud hypervisor performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q2', 0)">A) The physical PCIe device exposes multiple lightweight Virtual Functions (VFs) that are passed directly into guest VMs, bypassing software emulation</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q2', 1)">B) It turns all virtual machines into physical computers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q2', 2)">C) It eliminates the need for network cables</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q2', 3)">D) It prevents virtual machines from accessing the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l6_q3">
            <div class="quiz-q-text">Why does the Data Plane Development Kit (DPDK) completely bypass the operating system kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q3', 0)">A) To eliminate the overhead of interrupts, context switches, and kernel socket buffers, achieving wire-speed packet processing in user space</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q3', 1)">B) Because Linux is illegal on servers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q3', 2)">C) To force all network packets to be written in Java</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l6_q3', 3)">D) To turn off the computer's firewall permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Input/Output and Device Management Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of IOMMU address remapping, SR-IOV silicon virtualization, VFIO device pass-through, and DPDK kernel bypass.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: OPTICAL I/O & SILICON PHOTONICS SUBSYSTEMS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Optical I/O & Silicon Photonics Subsystems</div>
            <div class="level-subtitle">Architect Co-Packaged Optics (CPO), sub-picosecond silicon photonics optical engines, and autonomous device recovery.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Copper Interconnect Thermal & Bandwidth Wall</h3>
                <p>For over fifty years, computer chips have communicated using electrons flowing through microscopic copper wires. However, as link speeds exceed 112 Gbps and 224 Gbps per lane, copper reaches fundamental physical limits: dielectric signal attenuation, capacitive skin effect losses, and massive heat dissipation.</p>
                <p>In modern AI cluster racks, driving electrical signals across copper backplanes consumes up to 30% of total system electrical power. Operating systems and silicon architectures are turning to optics: replacing electrical copper traces with photons traveling through silicon waveguides.</p>
                <ul>
                    <li><strong>Skin Effect Losses:</strong> High-frequency electrical signals forced to the outer perimeter of copper wires, spiking electrical resistance.</li><li><strong>Thermal Dissipation Bottleneck:</strong> Electrical SerDes transceivers burning excessive power just to transmit data a few inches across a circuit board.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attenuation } \alpha_{\text{copper}}(f) \propto \sqrt{f} \quad (\text{Exponential Loss at Multi-Gigahertz Frequencies})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Co-Packaged Optics (CPO) & Optical Engines</h3>
                <p>Silicon Photonics integrates optical lasers, micro-ring modulators, and photodetectors directly onto standard CMOS silicon dies. In Co-Packaged Optics (CPO), optical transceivers are placed on the same multi-chip package substrate mere millimeters from the compute silicon.</p>
                <p>Operating system kernel drivers interface with optical engines through specialized PCIe/CXL physical layer controllers. Light signals travel through embedded glass fibers at the speed of light with virtually zero signal degradation, enabling multi-terabit bandwidth between chips with less than 1 picojoule per bit of energy.</p>
                <ul>
                    <li><strong>Micro-Ring Modulators:</strong> Tiny silicon optical rings modulating continuous-wave laser beams into high-speed digital photon streams.</li><li><strong>Sub-Picojoule Efficiency:</strong> Energy consumption dropping from &gt;15 pJ/bit (electrical) to &lt;1 pJ/bit (Co-Packaged Optics).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{optical}} < 1.0 \text{ pJ/bit} \ll E_{\text{copper}} \approx 15\text{--}25 \text{ pJ/bit} \quad (95\% \text{ Energy Reduction})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Hardware Recovery & Fellow Honors</h3>
                <p>In exascale data centers with hundreds of thousands of optical links and PCIe endpoints, peripheral hardware failures are inevitable daily occurrences. Autonomous operating systems incorporate self-healing device driver frameworks.</p>
                <p>When an optical transceiver drifts off-wavelength due to temperature shifts or a PCIe link experiences lane degradation, the kernel's autonomous controller dynamically retunes laser micro-heaters, retrains the link, isolates failing lanes, and restarts the driver without dropping a single application transaction.</p>
                <ul>
                    <li><strong>Dynamic Wavelength Retuning:</strong> Autonomous closed-loop thermal control keeping silicon photonic rings locked to laser channels.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures merging silicon photonics I/O, zero-overhead kernel bypass, and autonomous hardware resilience.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} \mathcal{R}_{\text{driver}}(t) = 1.000000 \quad (\text{Zero-Downtime Autonomous Self-Healing})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Co-Packaged Optics vs Copper Energy & Throughput Optimizer</div>
            <div class="lab-subtitle">Simulate interconnect power consumption and link throughput when transitioning high-density AI clusters from copper cables to Co-Packaged Optics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Interconnect Bandwidth (Tbps)</span><span class="ctrl-val" id="iodevicemanagement_l7_c1_val">50 Tbps</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l7_c1" min="10" max="200" step="10" value="50" oninput="document.getElementById('iodevicemanagement_l7_c1_val').innerText = this.value + ' Tbps'; updateLab_iodevicemanagement_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interconnect Technology (1=Electrical Copper, 2=Silicon Photonics CPO)</span><span class="ctrl-val" id="iodevicemanagement_l7_c2_val">2 tech</span></div>
                    <input type="range" class="ctrl-slider" id="iodevicemanagement_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('iodevicemanagement_l7_c2_val').innerText = this.value + ' tech'; updateLab_iodevicemanagement_7();">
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
                <div class="ro-label">Interconnect Power Consumption</div>
                <div class="ro-val" id="iodevicemanagement_l7_r1">50.0 kW</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Heat Reduction</div>
                <div class="ro-val" id="iodevicemanagement_l7_r2">94.5 % Power Saved</div>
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
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l7_q1">
            <div class="quiz-q-text">What insurmountable physical limitation is driving computing architectures to replace copper interconnects with Silicon Photonics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q1', 0)">A) Copper cables experience severe high-frequency attenuation, skin effect losses, and unsustainable electrical heat dissipation past 112 Gbps</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q1', 1)">B) Copper is completely magnetic and sticks to everything</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q1', 2)">C) Copper cables only conduct electricity during daylight hours</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q1', 3)">D) Copper dissolves in normal room-temperature air</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l7_q2">
            <div class="quiz-q-text">What is 'Co-Packaged Optics' (CPO)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q2', 0)">A) Mounting silicon photonics optical engines on the same multi-chip substrate alongside the compute silicon, connecting directly with glass fibers</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q2', 1)">B) Packaging optical lenses inside the computer monitor</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q2', 2)">C) Using eyeglasses to read computer code faster</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q2', 3)">D) Wrapping hard drives in aluminum foil</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-iodevicemanagement_l7_q3">
            <div class="quiz-q-text">How do autonomous operating systems handle subtle optical wavelength drift in silicon photonic interconnects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q3', 0)">A) By continuously monitoring optical power telemetry and autonomously tuning integrated micro-ring heaters to keep waveguides locked to laser channels</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q3', 1)">B) By replacing the computer chassis with an ice chest</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q3', 2)">C) By turning off the power supply whenever a link drifts</button>                <button class="quiz-option" onclick="checkQuiz('iodevicemanagement_l7_q3', 3)">D) By deleting the operating system kernel</button>
            </div>
            <div class="quiz-explanation" id="exp-iodevicemanagement_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Input/Output and Device Management Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to silicon photonics I/O, Co-Packaged Optics, and autonomous self-healing drivers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsiodev7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Device Driver & Hardware Interconnect Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-IODEV-L1-00000000-VERIFIED</div>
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
    "iodevicemanagement_l1_q1": {
        "correct": 0,
        "exp": "MMIO maps hardware device registers directly into physical address space, allowing ordinary pointer dereferences (*ptr) to control hardware."
    },
    "iodevicemanagement_l1_q2": {
        "correct": 0,
        "exp": "MMIO uses standard memory access instructions, enabling rich addressing modes, compiler optimizations, and uniform memory management."
    },
    "iodevicemanagement_l1_q3": {
        "correct": 0,
        "exp": "The Status Register provides hardware state telemetry (busy, data ready, error flags) to govern driver-hardware handshake protocols."
    },
    "iodevicemanagement_l2_q1": {
        "correct": 0,
        "exp": "Polling low-frequency devices forces the processor to execute billions of redundant loop iterations, pegging a CPU core at 100% utilization."
    },
    "iodevicemanagement_l2_q2": {
        "correct": 0,
        "exp": "MSI-X replaces physical wire pins with standard PCIe memory write transactions targeting the host interrupt controller address."
    },
    "iodevicemanagement_l2_q3": {
        "correct": 0,
        "exp": "MSI-X enables per-core interrupt affinity: each network packet queue interrupts its dedicated CPU core directly without inter-core locking."
    },
    "iodevicemanagement_l3_q1": {
        "correct": 0,
        "exp": "DMA hardware streams data directly between peripheral devices and RAM, freeing the CPU to execute user applications simultaneously."
    },
    "iodevicemanagement_l3_q2": {
        "correct": 0,
        "exp": "Scatter-Gather uses a list of address/length descriptors, allowing the hardware to autonomously gather data scattered across fragmented page frames."
    },
    "iodevicemanagement_l3_q3": {
        "correct": 0,
        "exp": "Without cache snooping, CPU caches do not detect external DMA memory writes; drivers must explicitly flush and invalidate cache lines."
    },
    "iodevicemanagement_l4_q1": {
        "correct": 0,
        "exp": "Splitting interrupts prevents lengthy tasks from keeping interrupts masked, preserving system responsiveness and eliminating dropped hardware signals."
    },
    "iodevicemanagement_l4_q2": {
        "correct": 0,
        "exp": "Hard IRQ handlers execute in an interrupt context without a backing thread structure; calling sleeping functions crashes the kernel."
    },
    "iodevicemanagement_l4_q3": {
        "correct": 0,
        "exp": "Threaded IRQs allow interrupt processing to be prioritized by the scheduler, ensuring high-priority control tasks preempt background network handling."
    },
    "iodevicemanagement_l5_q1": {
        "correct": 0,
        "exp": "Parallel buses hit physical clock skew limits at >133MHz; PCIe uses point-to-point differential serial pairs with embedded clocking, scaling past 64 GHz."
    },
    "iodevicemanagement_l5_q2": {
        "correct": 0,
        "exp": "PCIe is a packetized network fabric; all MMIO memory transactions, configuration requests, and interrupts travel as TLPs."
    },
    "iodevicemanagement_l5_q3": {
        "correct": 0,
        "exp": "PCIe 6.0 transitions from 2-level NRZ to 4-level PAM4 modulation, encoding two bits per electrical clock transition to reach 64 GT/s."
    },
    "iodevicemanagement_l6_q1": {
        "correct": 0,
        "exp": "The IOMMU enforces hardware-level access control over peripheral DMA operations, ensuring devices can only touch designated memory buffers."
    },
    "iodevicemanagement_l6_q2": {
        "correct": 0,
        "exp": "SR-IOV creates hardware virtual functions assigned directly to guest virtual machines, eliminating hypervisor packet inspection and emulation overhead."
    },
    "iodevicemanagement_l6_q3": {
        "correct": 0,
        "exp": "DPDK maps hardware queues directly to user space and polls memory buffers directly, avoiding kernel interrupt and context-switch bottlenecks."
    },
    "iodevicemanagement_l7_q1": {
        "correct": 0,
        "exp": "At multi-gigahertz frequencies, copper experiences extreme dielectric losses and skin effect resistance, burning excessive power as heat."
    },
    "iodevicemanagement_l7_q2": {
        "correct": 0,
        "exp": "CPO places optical modulators directly beside the compute chip on the same substrate, slashing trace lengths and reducing energy to <1 pJ/bit."
    },
    "iodevicemanagement_l7_q3": {
        "correct": 0,
        "exp": "Autonomous kernel subsystems use closed-loop feedback to dynamically adjust integrated micro-heaters, maintaining resonance without dropping links."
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
        "title": "Input/Output and Device Management Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of device controllers, MMIO vs PMIO architectures, and hardware register handshaking."
    },
    "2": {
        "title": "Input/Output and Device Management Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of polling vs interrupt mechanics, APIC interrupt routing, and MSI-X pinless vector steering."
    },
    "3": {
        "title": "Input/Output and Device Management Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of Direct Memory Access (DMA) architectures, scatter-gather descriptor chains, circular ring buffers, and cache coherency."
    },
    "4": {
        "title": "Input/Output and Device Management Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of device driver architectures, character vs block devices, top/bottom half deferral, and threaded IRQ scheduling."
    },
    "5": {
        "title": "Input/Output and Device Management Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of PCI Express serial packet architectures, Root Complex topologies, TLP transactions, and xHCI USB protocols."
    },
    "6": {
        "title": "Input/Output and Device Management Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of IOMMU address remapping, SR-IOV silicon virtualization, VFIO device pass-through, and DPDK kernel bypass."
    },
    "7": {
        "title": "Input/Output and Device Management Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to silicon photonics I/O, Co-Packaged Optics, and autonomous self-healing drivers."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsiodev' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-IODEV-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_iodevicemanagement_1() {

                    var arch = parseInt(document.getElementById('iodevicemanagement_l1_c1').value, 10);
                    var rate = parseFloat(document.getElementById('iodevicemanagement_l1_c2').value);
                    var latNs = arch === 1 ? 280.0 : 25.0;
                    var cpuGhz = 3.2;
                    var totalCyclesPerSec = cpuGhz * 1e9;
                    var cyclesPerOp = (latNs * cpuGhz);
                    var totalCycles = rate * 1000 * cyclesPerOp;
                    var overheadPct = ((totalCycles / totalCyclesPerSec) * 100).toFixed(2);
                    var archName = arch === 1 ? 'Legacy PMIO (IN/OUT)' : 'PCIe MMIO Load/Store';
                    document.getElementById('iodevicemanagement_l1_r1').innerText = latNs.toFixed(1) + ' ns (' + archName + ')';
                    document.getElementById('iodevicemanagement_l1_r2').innerText = overheadPct + ' % CPU Load';
                
}
function updateLab_iodevicemanagement_2() {

                    var rate = parseFloat(document.getElementById('iodevicemanagement_l2_c1').value);
                    var mode = parseInt(document.getElementById('iodevicemanagement_l2_c2').value, 10);
                    if (mode === 1) {
                        document.getElementById('iodevicemanagement_l2_r1').innerText = '100.0 % (100% Busy-Waiting Core)';
                        document.getElementById('iodevicemanagement_l2_r2').innerText = '0.05 μs (Immediate Loop Catch)';
                    } else {
                        var isrCostUs = 3.0;
                        var totalTimeUs = rate * isrCostUs;
                        var pct = ((totalTimeUs / 1e6) * 100).toFixed(2);
                        document.getElementById('iodevicemanagement_l2_r1').innerText = pct + ' % (Minimal Overhead)';
                        document.getElementById('iodevicemanagement_l2_r2').innerText = '3.2 μs (Interrupt Trap Latency)';
                    }
                
}
function updateLab_iodevicemanagement_3() {

                    var mb = parseFloat(document.getElementById('iodevicemanagement_l3_c1').value);
                    var mode = parseInt(document.getElementById('iodevicemanagement_l3_c2').value, 10);
                    if (mode === 1) {
                        var pioTimeMs = (mb * 2.8).toFixed(1);
                        document.getElementById('iodevicemanagement_l3_r1').innerText = pioTimeMs + ' ms (CPU Bound)';
                        document.getElementById('iodevicemanagement_l3_r2').innerText = '0.0 % (CPU 100% Locked in PIO Loop)';
                    } else {
                        var pcieBwGbps = 16.0;
                        var dmaTimeMs = ((mb / (pcieBwGbps * 125)) * 1000).toFixed(1);
                        if (dmaTimeMs < 0.1) dmaTimeMs = 0.1;
                        document.getElementById('iodevicemanagement_l3_r1').innerText = dmaTimeMs + ' ms (16 GB/s Bus Master)';
                        document.getElementById('iodevicemanagement_l3_r2').innerText = '99.8 % (CPU Free to Run Tasks)';
                    }
                
}
function updateLab_iodevicemanagement_4() {

                    var kpps = parseFloat(document.getElementById('iodevicemanagement_l4_c1').value);
                    var irqUs = parseFloat(document.getElementById('iodevicemanagement_l4_c2').value);
                    var totalIrqTimeUs = kpps * 1000 * irqUs;
                    var pct = ((totalIrqTimeUs / 1e6) * 100).toFixed(1);
                    if (pct > 100) pct = 100;
                    document.getElementById('iodevicemanagement_l4_r1').innerText = pct + ' % (Hard-IRQ Time)';
                    document.getElementById('iodevicemanagement_l4_r2').innerText = irqUs.toFixed(1) + ' μs Maximum Jitter';
                
}
function updateLab_iodevicemanagement_5() {

                    var gen = parseInt(document.getElementById('iodevicemanagement_l5_c1').value, 10);
                    var lanes = parseInt(document.getElementById('iodevicemanagement_l5_c2').value, 10);
                    var laneRates = {3: 0.985, 4: 1.969, 5: 3.938, 6: 7.562};
                    var encodings = {
                        3: '128b/130b (98.5% Eff)',
                        4: '128b/130b (98.5% Eff)',
                        5: '128b/130b (98.5% Eff)',
                        6: 'PAM4 + FLIT (94.5% Eff)'
                    };
                    var totalBw = (lanes * laneRates[gen]).toFixed(1);
                    document.getElementById('iodevicemanagement_l5_r1').innerText = totalBw + ' GB/s (Gen ' + gen + ' x' + lanes + ')';
                    document.getElementById('iodevicemanagement_l5_r2').innerText = encodings[gen];
                
}
function updateLab_iodevicemanagement_6() {

                    var gbps = parseFloat(document.getElementById('iodevicemanagement_l6_c1').value);
                    var mode = parseInt(document.getElementById('iodevicemanagement_l6_c2').value, 10);
                    var maxMpps = (gbps * 1.488).toFixed(1);
                    if (mode === 1) {
                        var realMpps = Math.min(2.5, gbps * 0.15).toFixed(1);
                        document.getElementById('iodevicemanagement_l6_r1').innerText = realMpps + ' Mpps (Kernel CPU Bottleneck)';
                        document.getElementById('iodevicemanagement_l6_r2').innerText = '18.5 μs (Interrupt/Stack Overhead)';
                    } else {
                        document.getElementById('iodevicemanagement_l6_r1').innerText = maxMpps + ' Mpps (Wire Speed DPDK)';
                        document.getElementById('iodevicemanagement_l6_r2').innerText = '0.8 μs (Zero-Copy Polling)';
                    }
                
}
function updateLab_iodevicemanagement_7() {

                    var tbps = parseFloat(document.getElementById('iodevicemanagement_l7_c1').value);
                    var tech = parseInt(document.getElementById('iodevicemanagement_l7_c2').value, 10);
                    var pjPerBit = tech === 1 ? 18.0 : 1.0;
                    var totalWatts = (tbps * 1e12 * pjPerBit * 1e-12);
                    var kw = (totalWatts / 1000).toFixed(1);
                    var savings = tech === 2 ? '94.4 % Energy Saved (CPO)' : 'Baseline Copper Heat Dissipation';
                    document.getElementById('iodevicemanagement_l7_r1').innerText = kw + ' kW Power';
                    document.getElementById('iodevicemanagement_l7_r2').innerText = savings;
                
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
    updateLab_iodevicemanagement_1();
    updateLab_iodevicemanagement_2();
    updateLab_iodevicemanagement_3();
    updateLab_iodevicemanagement_4();
    updateLab_iodevicemanagement_5();
    updateLab_iodevicemanagement_6();
    updateLab_iodevicemanagement_7();
    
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
