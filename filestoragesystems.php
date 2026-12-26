<?php
// CFS File and Storage Systems
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
    <title>File and Storage Systems | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS File and Storage Systems: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The authoritative engineering masterclass in storage architectures: magnetic platters, NAND flash physics, the Virtual File System (VFS), Inodes, Write-Ahead Logging (WAL), ext4, ZFS/Btrfs Copy-on-Write, NVMe multi-queue scaling, Ceph CRUSH, and Persistent Memory Direct Access (DAX).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/filestoragesystems.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="File and Storage Systems | CFS Masterclasses">
    <meta property="og:description" content="The authoritative engineering masterclass in storage architectures: magnetic platters, NAND flash physics, the Virtual File System (VFS), Inodes, Write-Ahead Logging (WAL), ext4, ZFS/Btrfs Copy-on-Write, NVMe multi-queue scaling, Ceph CRUSH, and Persistent Memory Direct Access (DAX).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/filestoragesystems.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/filestoragesystems.php" style="color: #76b900; font-weight: 700;">File and Storage Systems <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Disk Platters & SSDs to Inodes, Journaling, NVMe Queues & Persistent Memory
    </div>
    <h1>File and Storage Systems</h1>
    <p>The authoritative engineering masterclass in storage architectures: magnetic platters, NAND flash physics, the Virtual File System (VFS), Inodes, Write-Ahead Logging (WAL), ext4, ZFS/Btrfs Copy-on-Write, NVMe multi-queue scaling, Ceph CRUSH, and Persistent Memory Direct Access (DAX).</p>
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

<!-- LEVEL 1: WHAT IS A FILE AND A STORAGE SYSTEM? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is a File and a Storage System?</div>
            <div class="level-subtitle">Discover how operating systems preserve digital information when the power is switched off.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Files: Preserving Data Permanently</h3>
                <p>When electric power ceases flowing to system RAM, every single bit stored in dynamic memory capacitors evaporates in fractions of a second. To keep documents, photographs, programs, and operating system kernels safe for years, computers rely on secondary, non-volatile storage.</p>
                <p>A file is the fundamental abstraction created by the operating system to store arbitrary bytes of information persistently. To the user, a file is a named entity like <code>document.txt</code> or <code>song.mp3</code>. To the operating system, a file is an ordered sequence of bytes that can be created, read, written, repositioned (seeked), and truncated.</p>
                <ul>
                    <li><strong>Non-Volatile Storage:</strong> Media that retains magnetic, electrical, or phase state without requiring continuous electric power.</li><li><strong>Linear Byte Stream:</strong> Modern OSes treat files as linear arrays of bytes without enforcing record structures or schemas.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{File System} = \{\text{Namespace (Paths)}, \text{Metadata (Inodes)}, \text{Data Blocks (Payload)}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Directories: The Hierarchical Library</h3>
                <p>A storage drive containing billions of individual files would be completely unnavigable without an organizational structure. Operating systems organize files using a directory hierarchy (folders) structured as a directed acyclic graph or tree.</p>
                <p>A directory is actually a special type of file whose contents consist of a table of directory entries. Each entry pairs a human-readable file or subfolder name with a numerical identifier (such as an inode number on UNIX or an MFT record on Windows NTFS).</p>
                <ul>
                    <li><strong>Absolute vs Relative Paths:</strong> Absolute paths originate from the root directory (<code>/</code> on Unix, <code>C:\</code> on Windows); relative paths evaluate from the Current Working Directory.</li><li><strong>Directory Traversal:</strong> The kernel traverses directories sequentially, checking execution/search (<code>x</code>) permissions at every path component.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Path: } / \longrightarrow \text{usr} \longrightarrow \text{bin} \longrightarrow \text{python3} \quad (\text{Hierarchical Resolution})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>File Formats, Metadata & Cluster Slack</h3>
                <p>Storage hardware does not read or write single bytes; it operates on fixed physical allocation units called Sectors or Clusters (typically 4096 bytes / 4KB). If you save a file containing only 10 bytes of text, the filesystem must allocate an entire 4KB cluster.</p>
                <p>The remaining 4,086 bytes of that cluster cannot be used by any other file; this unused space is called Cluster Slack or Slack Space. Filesystems also record extensive Metadata alongside the file data: exact file size in bytes, ownership user/group IDs, creation timestamps, and access control permissions.</p>
                <ul>
                    <li><strong>Cluster Slack Waste:</strong> Thousands of small files can waste gigabytes of drive capacity in unallocated cluster tails.</li><li><strong>File Metadata:</strong> POSIX <code>stat()</code> attributes capturing file mode, hard link count, UID, GID, atime, mtime, and ctime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Allocated Space } S_{\text{alloc}} = \left\lceil \frac{\text{FileSize}}{S_{\text{cluster}}} \right\rceil \times S_{\text{cluster}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Storage Cluster Slack Space & Drive Efficiency Calculator</div>
            <div class="lab-subtitle">Calculate physical storage consumed and wasted slack space across thousands of small files under various filesystem cluster sizes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>File Count (x1000 files)</span><span class="ctrl-val" id="filestoragesystems_l1_c1_val">50k files</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l1_c1" min="10" max="200" step="10" value="50" oninput="document.getElementById('filestoragesystems_l1_c1_val').innerText = this.value + 'k files'; updateLab_filestoragesystems_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Average File Size (Bytes)</span><span class="ctrl-val" id="filestoragesystems_l1_c2_val">1500 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l1_c2" min="200" max="8000" step="200" value="1500" oninput="document.getElementById('filestoragesystems_l1_c2_val').innerText = this.value + ' bytes'; updateLab_filestoragesystems_1();">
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
                <div class="ro-label">Physical Space Consumed</div>
                <div class="ro-val" id="filestoragesystems_l1_r1">200.0 MB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Wasted Cluster Slack</div>
                <div class="ro-val" id="filestoragesystems_l1_r2">125.0 MB (62.5%)</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l1_q1">
            <div class="quiz-q-text">What is the fundamental difference between dynamic RAM and secondary storage like SSDs or hard drives?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q1', 0)">A) RAM is volatile and loses all stored data when power shuts off; secondary storage is non-volatile and retains data permanently</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q1', 1)">B) RAM can only store text, while hard drives only store numbers</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q1', 2)">C) RAM is connected to the monitor, while hard drives are connected to the printer</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q1', 3)">D) Secondary storage is a thousand times faster than RAM</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l1_q2">
            <div class="quiz-q-text">What is 'slack space' (cluster slack) in a filesystem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q2', 0)">A) The unused portion of the final fixed-size cluster allocated to a file whose size is not an exact multiple of the cluster size</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q2', 1)">B) Empty space between transistors on the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q2', 2)">C) The delay time before a mechanical drive begins spinning</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q2', 3)">D) Deleted files that remain in the desktop recycle bin</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l1_q3">
            <div class="quiz-q-text">In UNIX-like operating systems, what is a directory file under the hood?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q3', 0)">A) A special file containing a table that maps human-readable filenames to numerical inode identifiers</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q3', 1)">B) A physical piece of plastic inside the drive casing</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q3', 2)">C) A compiled C++ executable that launches whenever a folder is clicked</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l1_q3', 3)">D) A backup copy of the master boot record</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: File and Storage Systems Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of persistent non-volatile storage, directory trees, and cluster slack mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MAGNETIC PLATTERS VS SOLID STATE DRIVES (SSDS) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Magnetic Platters vs Solid State Drives (SSDs)</div>
            <div class="level-subtitle">Analyze rotating platter mechanical latencies versus NAND flash physics, write amplification, and the TRIM command.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Hard Disk Drives (HDDs): Rotating Silicon & Seek Times</h3>
                <p>Hard Disk Drives (HDDs) store data magnetically on rigid aluminum or glass platters coated with ferromagnetic thin films, spinning at 5,400 to 15,000 RPM. Electromagnetic read/write heads fly mere nanometers above the spinning surface on a microscopic air bearing cushion.</p>
                <p>Accessing an arbitrary sector requires two mechanical steps: Seek Time (the actuator arm mechanically sweeping the head to the correct radial track, 3 to 10 ms) and Rotational Latency (waiting for the spinning platter to bring the target sector beneath the head, 2 to 4 ms). Because mechanical motions require milliseconds, random I/O throughput is severely bottlenecked (only 75 to 200 IOPS).</p>
                <ul>
                    <li><strong>Seek Time ($T_{\text{seek}}$):</strong> Mechanical movement of head actuator arm across radial track cylinders.</li><li><strong>Rotational Latency ($T_{\text{rot}}$):</strong> Half-revolution average wait time: $T_{\text{rot}} = \frac{60}{2 \times \text{RPM}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{HDD\_access}} = T_{\text{seek}} + T_{\text{rotational\_delay}} + T_{\text{transfer}} \approx 8\text{--}15 \text{ ms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Solid-State Drives (SSDs): NAND Flash Physics</h3>
                <p>Solid-State Drives (SSDs) possess zero moving parts, storing data electronically in floating-gate or charge-trap NAND flash memory cells. Electrons are tunneled through thin silicon dioxide dielectric barriers using high-voltage Fowler-Nordheim tunneling, trapping charges that alter the transistor's threshold voltage.</p>
                <p>Modern flash structures store multiple bits per cell: Single-Level Cell (SLC, 1 bit), Multi-Level Cell (MLC, 2 bits), Triple-Level Cell (TLC, 3 bits, 8 voltage states), and Quad-Level Cell (QLC, 4 bits, 16 precise voltage states). Without mechanical arms, random access completes in under 50 microseconds, delivering hundreds of thousands of IOPS.</p>
                <ul>
                    <li><strong>Asymmetric Operations:</strong> Read operations in microseconds; write (program) operations in hundreds of microseconds.</li><li><strong>The Erase Constraint:</strong> Flash cells can be read and programmed in 4KB/16KB Pages, but can ONLY be erased in massive Blocks (typically 2MB to 8MB).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Storage Granularity: } S_{\text{page}} \approx 4\text{--}16 \text{ KiB (Read/Program)} \ll S_{\text{block}} \approx 2\text{--}8 \text{ MiB (Erase Only)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Flash Translation Layer (FTL), WAF & TRIM</h3>
                <p>Because NAND flash cannot overwrite an existing page in place without erasing the entire multi-megabyte block, an onboard microprocessor runs the Flash Translation Layer (FTL). The FTL implements an out-of-place write strategy: updates are written to a fresh, pre-erased page, and the old page is marked 'invalid'.</p>
                <p>When free blocks dwindle, the SSD executes Garbage Collection: copying valid pages out of a mixed block and erasing the block for reuse. This extra writing causes Write Amplification (WAF). The OS issues the <code>TRIM</code> command (or <code>DEALLOCATE</code> on NVMe) to notify the FTL when files are deleted, allowing the SSD to skip copying dead pages during garbage collection.</p>
                <ul>
                    <li><strong>Write Amplification Factor (WAF):</strong> Ratio of bytes written to physical flash vs bytes requested by the host OS: $\text{WAF} = \frac{\text{Flash Writes}}{\text{Host Writes}} \ge 1.0$.</li><li><strong>Wear Leveling:</strong> FTL distributing write cycles evenly across all physical flash blocks to prevent premature oxide breakdown.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{WAF} = \frac{\text{Bytes Written to Physical Flash}}{\text{Bytes Written by Host OS}} \quad (\text{Optimal } \text{WAF} = 1.0)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Flash Write Amplification & Drive Endurance Simulator</div>
            <div class="lab-subtitle">Calculate Write Amplification Factor (WAF) and projected drive lifespan based on host write volumes and TRIM enablement.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Daily Host Writes (GB/day)</span><span class="ctrl-val" id="filestoragesystems_l2_c1_val">100 GB/day</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l2_c1" min="20" max="500" step="20" value="100" oninput="document.getElementById('filestoragesystems_l2_c1_val').innerText = this.value + ' GB/day'; updateLab_filestoragesystems_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Garbage Collection / TRIM Mode (1=TRIM On, 2=No TRIM)</span><span class="ctrl-val" id="filestoragesystems_l2_c2_val">1 mode</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l2_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('filestoragesystems_l2_c2_val').innerText = this.value + ' mode'; updateLab_filestoragesystems_2();">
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
                <div class="ro-label">Calculated Write Amplification (WAF)</div>
                <div class="ro-val" id="filestoragesystems_l2_r1">1.25x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Projected Drive Lifespan</div>
                <div class="ro-val" id="filestoragesystems_l2_r2">13.1 Years</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l2_q1">
            <div class="quiz-q-text">Why is random read performance on an SSD orders of magnitude faster than on a mechanical Hard Disk Drive (HDD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q1', 0)">A) SSDs have zero moving mechanical components and access flash cells purely electronically via address buses in microseconds</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q1', 1)">B) SSDs spin at over 1,000,000 RPM</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q1', 2)">C) SSDs use liquid nitrogen cooling to accelerate electrons</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q1', 3)">D) SSDs store data inside the computer's audio card</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l2_q2">
            <div class="quiz-q-text">What fundamental asymmetry governs NAND flash memory operations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q2', 0)">A) Data can be read and programmed in individual small pages (e.g., 4KB), but can only be erased in large blocks (e.g., 2MB to 8MB)</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q2', 1)">B) Flash cells can only store even numbers</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q2', 2)">C) Data can only be written during full moon cycles</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q2', 3)">D) Erase operations take less time than read operations</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l2_q3">
            <div class="quiz-q-text">What is the primary role of the operating system 'TRIM' command?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q3', 0)">A) To inform the SSD Flash Translation Layer (FTL) that deleted file sectors are no longer valid, avoiding unnecessary page copying during garbage collection</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q3', 1)">B) To physically shave the edges of the silicon chips</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q3', 2)">C) To format the hard drive on every system boot</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l2_q3', 3)">D) To compress all video files into text</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: File and Storage Systems Level 2 Certificate</h4>
            <p>Conferred for mastery of HDD mechanical seek kinetics, NAND flash erase block physics, FTL out-of-place writes, and TRIM wear-leveling optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: FILE SYSTEM ARCHITECTURE & INODES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">File System Architecture & Inodes</div>
            <div class="level-subtitle">Explore the Virtual File System (VFS), superblock metadata, inode extent trees, and hard vs symbolic links.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Virtual File System (VFS) Layer</h3>
                <p>A modern operating system can simultaneously mount dozens of wildly different storage systems: local ext4 on an SSD, NTFS on a USB drive, ISO9660 on an optical disc, and NFS across a network. Applications do not need custom code for each filesystem; they interact uniformly with standard POSIX functions: <code>open()</code>, <code>read()</code>, <code>write()</code>, <code>close()</code>.</p>
                <p>The Virtual File System (VFS) is an object-oriented kernel abstraction layer. It defines four primary abstract data structures: the Superblock (overall filesystem status), Inode (file metadata), Dentry (directory entry path component), and File (an open file instance with an active seek offset).</p>
                <ul>
                    <li><strong>Polymorphism in C:</strong> The VFS defines function pointer tables (<code>struct file_operations</code>, <code>struct inode_operations</code>) dispatched dynamically by each filesystem.</li><li><strong>Dentry Cache (dcache):</strong> High-speed in-memory hash table caching recent path-to-inode lookups, avoiding costly disk directory traversals.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall: } \text{read}(fd) \longrightarrow \text{VFS: } vfs\_read() \longrightarrow \text{FS Driver: } file\to f\_op\to read()$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Inodes: The Anatomical Backbone of a File</h3>
                <p>In UNIX filesystems, a file's name is NOT stored inside the file itself, nor is it stored in the file's primary descriptor. The file is represented entirely by an Index Node, universally abbreviated as an Inode. Every file on a disk partition has exactly one unique inode number.</p>
                <p>An inode contains all file metadata: file type (regular, directory, symlink), size in bytes, ownership UID/GID, permission bits (<code>rwxrwxrwx</code>), timestamps, and pointers to the physical data blocks on disk. Modern filesystems like ext4 replace classic indirect block pointers with Extents, representing contiguous blocks as a <code>(start_block, length)</code> tuple.</p>
                <ul>
                    <li><strong>Extent Trees:</strong> A single ext4 extent can map up to 128MB of contiguous physical disk blocks in a compact 12-byte structure.</li><li><strong>Stat Metadata:</strong> Calling <code>stat('file.txt')</code> reads the inode without touching or reading the actual file data blocks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Extent: } (E_{\text{block}}, E_{\text{len}}, E_{\text{start}}) \longleftrightarrow \text{Maps } E_{\text{len}} \text{ blocks starting at } E_{\text{start}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Hard Links vs Symbolic Links (Symlinks)</h3>
                <p>Because filenames are stored in directory tables alongside an inode number, a single physical inode can have multiple directory entries pointing to it across the filesystem. These are called Hard Links.</p>
                <p>When you create a hard link via <code>ln target link</code>, the kernel increments the inode's link count (<code>i_nlink</code>). Deleting a file via <code>rm</code> simply decrements this counter; physical data blocks are freed only when the link count reaches zero. A Symbolic Link (symlink), by contrast, is a distinct file whose inode contains the text pathname of another file.</p>
                <ul>
                    <li><strong>Hard Link Properties:</strong> Must reside on the same physical filesystem partition; cannot link to directories (preventing circular loops).</li><li><strong>Symbolic Link Properties:</strong> Can cross filesystem boundaries and link to directories; breaks if the target file is renamed or deleted (dangling link).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{File Deletion Trigger: } \text{FreeBlocks}() \iff (i\_nlink == 0) \land (\text{OpenHandles} == 0)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Inode Extent Tree & Direct/Indirect Block Calculator</div>
            <div class="lab-subtitle">Calculate metadata overhead and block mapping efficiency when representing files via direct/indirect block pointers vs ext4 Extents.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>File Size (MB)</span><span class="ctrl-val" id="filestoragesystems_l3_c1_val">64 MB</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l3_c1" min="1" max="1024" step="1" value="64" oninput="document.getElementById('filestoragesystems_l3_c1_val').innerText = this.value + ' MB'; updateLab_filestoragesystems_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>File Contiguity (%)</span><span class="ctrl-val" id="filestoragesystems_l3_c2_val">90 %</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l3_c2" min="10" max="100" step="10" value="90" oninput="document.getElementById('filestoragesystems_l3_c2_val').innerText = this.value + ' %'; updateLab_filestoragesystems_3();">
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
                <div class="ro-label">Metadata Overhead (Extents)</div>
                <div class="ro-val" id="filestoragesystems_l3_r1">0.14 KB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Metadata Overhead (Indirect Pointers)</div>
                <div class="ro-val" id="filestoragesystems_l3_r2">64.0 KB</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l3_q1">
            <div class="quiz-q-text">Where is a file's human-readable name stored in a UNIX filesystem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q1', 0)">A) Inside directory entry records (dentries), which pair the filename with the file's numerical inode number</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q1', 1)">B) Directly inside the physical inode data structure</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q1', 2)">C) At the very beginning of the file's first data block</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q1', 3)">D) In the motherboard CMOS battery memory</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l3_q2">
            <div class="quiz-q-text">What happens when you delete a file using the 'rm' command if another hard link still points to that file's inode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q2', 0)">A) The directory entry is removed and the inode's link count is decremented; the file data remains intact on disk accessible via the other hard link</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q2', 1)">B) All hard links are deleted and the computer crashes</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q2', 2)">C) The file is converted into an executable program</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q2', 3)">D) The hard link becomes an encrypted password</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l3_q3">
            <div class="quiz-q-text">Why do modern filesystems like ext4 use 'Extents' instead of classic indirect block pointers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q3', 0)">A) Extents represent large contiguous ranges of blocks with a single compact tuple (start, length), drastically reducing metadata overhead and disk seek time</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q3', 1)">B) Extents eliminate the need for hard drives</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q3', 2)">C) Extents allow files to be downloaded from the internet without Wi-Fi</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l3_q3', 3)">D) Extents only work on optical laser discs</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: File and Storage Systems Level 3 Certificate</h4>
            <p>Conferred for mastery of the Virtual File System (VFS) abstraction, inode anatomical structures, extent trees, and hard vs symbolic link semantics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: JOURNALING & CRASH CONSISTENCY -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Journaling & Crash Consistency</div>
            <div class="level-subtitle">Examine the crash consistency problem, Write-Ahead Logging (WAL), ext4 journaling modes, and Copy-on-Write (CoW).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Crash Consistency Problem</h3>
                <p>Appending data to a file requires updating three distinct disk locations: 1. The data block itself; 2. The inode (to update file size and block pointers); 3. The free block bitmap (to mark the allocated block as in-use).</p>
                <p>If electric power fails or the kernel panics between step 1 and step 2, the filesystem enters an inconsistent corrupted state: the block bitmap claims the block is allocated, but no inode references it (creating an orphan block leak). In early filesystems, fixing this required running <code>fsck</code> (File System Consistency Check), which had to scan every single sector on the drive for hours.</p>
                <ul>
                    <li><strong>Non-Atomic Multi-Writes:</strong> Disk hardware can only guarantee atomic writes for a single 512B/4KB physical sector at a time.</li><li><strong>fsck Scalability Collapse:</strong> Scanning multi-terabyte drives after an ungraceful reboot took hours to days of server downtime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{State Consistency: } \text{Bitmap}(\text{blk}) == 1 \iff \exists \text{Inode pointing to } \text{blk}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Journaling File Systems & Write-Ahead Logging (WAL)</h3>
                <p>To solve crash consistency without slow disk scans, modern filesystems like ext4, XFS, and NTFS adopt Write-Ahead Logging (WAL) from database theory. Before modifying the active filesystem structures, the planned changes are written sequentially to a dedicated circular disk log called the Journal.</p>
                <p>The journaling transaction lifecycle proceeds in five stages: 1. Journal Write (recording pending updates); 2. Journal Commit (writing an atomic commit record); 3. Checkpointing (writing changes to final in-place disk locations); 4. Transaction Release. If a crash occurs, rebooting takes seconds: the kernel reads the journal and replays committed transactions.</p>
                <ul>
                    <li><strong>Atomic Commit Record:</strong> Changes are only applied if the commit block was successfully written before power loss.</li><li><strong>ext4 Journaling Modes:</strong> <code>data=journal</code> (highest safety, writes both data and metadata to journal), <code>data=ordered</code> (default, writes data first, then metadata to journal), <code>data=writeback</code> (maximum speed, metadata only).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{recovery}} = T_{\text{read\_journal\_log}} \approx 1\text{--}5 \text{ seconds} \ll T_{\text{full\_fsck\_scan}} \approx \text{hours}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Copy-on-Write (CoW) File Systems (ZFS & Btrfs)</h3>
                <p>Next-generation filesystems like ZFS and Btrfs take a radical approach that eliminates journals entirely: Copy-on-Write (CoW). A CoW filesystem never overwrites existing live data in place. When modifying a file block, it writes the new data to an entirely fresh, unallocated disk location.</p>
                <p>Once the new data block is safely written, the filesystem allocates a new parent metadata block pointing to it, propagating updates up the Merkle tree to the root anchor pointer (the uberblock). An atomic pointer swap at the root commits all changes simultaneously. This enables instantaneous, zero-cost filesystem snapshots and complete immunity to write-hole corruption.</p>
                <ul>
                    <li><strong>Zero In-Place Overwrites:</strong> Existing data blocks remain untouched until new blocks are verified and committed.</li><li><strong>Instantaneous Snapshots:</strong> Freezing the root pointer preserves the exact historical state of millions of files with zero initial disk copying.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Uberblock}_{\text{new}} \longrightarrow \text{Tree}_{\text{new}} \quad (\text{Atomic Root Pointer Swap})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Journaling Modes Throughput vs Crash Safety Simulator</div>
            <div class="lab-subtitle">Compare disk write amplification, IOPS throughput, and data recovery guarantees across ext4 journal, ordered, and writeback modes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>File Write Size (KB)</span><span class="ctrl-val" id="filestoragesystems_l4_c1_val">16 KB</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l4_c1" min="4" max="128" step="4" value="16" oninput="document.getElementById('filestoragesystems_l4_c1_val').innerText = this.value + ' KB'; updateLab_filestoragesystems_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Journal Mode (1=Journal, 2=Ordered, 3=Writeback)</span><span class="ctrl-val" id="filestoragesystems_l4_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l4_c2" min="1" max="3" step="1" value="2" oninput="document.getElementById('filestoragesystems_l4_c2_val').innerText = this.value + ' mode'; updateLab_filestoragesystems_4();">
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
                <div class="ro-label">Total Disk Data Written</div>
                <div class="ro-val" id="filestoragesystems_l4_r1">20.0 KB (Ordered)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Crash Consistency Guarantee</div>
                <div class="ro-val" id="filestoragesystems_l4_r2">Zero Metadata Corruption</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l4_q1">
            <div class="quiz-q-text">Why did early UNIX filesystems require hours of 'fsck' scans following an ungraceful power loss?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q1', 0)">A) They did not use journals; to verify that free block bitmaps matched actual inode references, the utility had to scan every inode and block on the drive</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q1', 1)">B) Because hard drives had to cool down to room temperature first</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q1', 2)">C) Because electricity had to be manually pumped back into the sectors</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q1', 3)">D) Because fsck was written in slow JavaScript</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l4_q2">
            <div class="quiz-q-text">In ext4 'data=ordered' mode, why is user data written to disk before the metadata journal transaction is committed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q2', 0)">A) To guarantee that an inode pointer will never point to garbage or unwritten disk blocks if a crash occurs immediately after commit</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q2', 1)">B) Because user data is always smaller than metadata</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q2', 2)">C) To bypass the storage controller cache completely</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q2', 3)">D) Because the Linux kernel forbids writing metadata first</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l4_q3">
            <div class="quiz-q-text">What core mechanism allows Copy-on-Write (CoW) filesystems like ZFS to create instantaneous snapshots of multi-terabyte datasets?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q3', 0)">A) They preserve the existing root metadata pointer tree without overwriting any live blocks, requiring zero physical data copying</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q3', 1)">B) They compress the entire dataset into a 1-megabyte zip file</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q3', 2)">C) They download a backup copy from the cloud</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l4_q3', 3)">D) They duplicate all physical disk blocks in the background</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: File and Storage Systems Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of the crash consistency problem, Write-Ahead Logging (WAL), ext4 journaling modes, and Copy-on-Write Merkle trees.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: BLOCK I/O SCHEDULERS & NVME SUBSYSTEMS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Block I/O Schedulers & NVMe Subsystems</div>
            <div class="level-subtitle">Analyze kernel block I/O request queues, bio structures, elevator algorithms, multi-queue NVMe, and io_uring.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Block Layer & <code>struct bio</code></h3>
                <p>Between high-level filesystems and physical device drivers sits the Linux Block Layer. When a filesystem needs to read or write disk blocks, it constructs a <code>struct bio</code> (Block I/O). The bio represents an in-flight I/O request containing an array of memory segments (<code>bio_vec</code>) and target physical sector addresses.</p>
                <p>The block layer performs two vital optimizations before sending requests to the hardware: Request Merging (combining adjacent bios into a single large transfer) and Request Sorting (sorting sector addresses to minimize mechanical head movement on HDDs).</p>
                <ul>
                    <li><strong>Bio Vector Array:</strong> Scatter-gather list of physical memory pages participating in a single DMA storage transfer.</li><li><strong>Generic Block Layer:</strong> Provides unified block queue management, writeback throttling, and I/O statistics accounting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Merged Request: } \text{Req}(\text{Sector}_A, L_A) \cup \text{Req}(\text{Sector}_A + L_A, L_B) \longrightarrow \text{Req}(\text{Sector}_A, L_A + L_B)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>I/O Schedulers: Deadline, BFQ, and Kyber</h3>
                <p>Because disk I/O is orders of magnitude slower than CPU execution, the order in which requests are dispatched to storage determines system responsiveness. Classic elevator algorithms (LOOK / SCAN) moved heads in a single direction, picking up requests along the way like an elevator.</p>
                <p>Modern Linux systems use sophisticated schedulers: The Deadline Scheduler enforces maximum wait limits (500ms for writes, 50ms for reads) to prevent read starvation. Budget Fair Queueing (BFQ) guarantees proportional disk bandwidth to interactive applications. Kyber dynamically throttles queue depths to meet strict target read latency percentiles.</p>
                <ul>
                    <li><strong>Read Priority:</strong> Reads are synchronous (blocking threads); writes are asynchronous (cached in page cache); schedulers prioritize reads.</li><li><strong>Elevator Algorithm:</strong> Sorting sector addresses sequentially to transform random disk seeks into smooth linear sweeps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dispatch Order: } \text{if } (t - t_{\text{arrival}} > \tau_{\text{deadline}}) \{ \text{DispatchExpired}(); \} \text{ else } \{ \text{DispatchSorted}(); \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>NVMe Multi-Queue & Asynchronous <code>io_uring</code></h3>
                <p>Legacy storage protocols like SATA (AHCI) were architected for spinning disks, limited to a single command queue holding at most 32 commands. High-speed Solid State Drives over PCIe saturated AHCI in microseconds.</p>
                <p>Non-Volatile Memory Express (NVMe) was engineered specifically for PCIe flash. It supports up to 64,000 parallel Submission and Completion Queues, with each queue holding 64,000 commands. Jens Axboe developed <code>io_uring</code> in Linux 5.1, providing zero-syscall asynchronous I/O via shared memory ring buffers between user space and the kernel.</p>
                <ul>
                    <li><strong>Per-Core NVMe Queues:</strong> Every CPU core possesses a dedicated submission queue, eliminating inter-core lock contention.</li><li><strong>io_uring Architecture:</strong> Lockless Single-Producer Single-Consumer (SPSC) ring buffers enabling millions of IOPS with zero syscall overhead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput: } \text{NVMe IOPS} > 1,500,000 \gg \text{SATA AHCI IOPS} \approx 100,000 \quad (15\times\text{ Acceleration})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">NVMe Multi-Queue & Parallel IOPS Scaling Simulator</div>
            <div class="lab-subtitle">Simulate storage throughput and submission queue contention when scaling from legacy SATA (single queue) to modern multi-queue NVMe.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPU Core Count (Active Workers)</span><span class="ctrl-val" id="filestoragesystems_l5_c1_val">16 cores</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l5_c1" min="4" max="64" step="4" value="16" oninput="document.getElementById('filestoragesystems_l5_c1_val').innerText = this.value + ' cores'; updateLab_filestoragesystems_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Storage Interface (1=SATA AHCI 1-Queue, 2=NVMe Multi-Queue)</span><span class="ctrl-val" id="filestoragesystems_l5_c2_val">2 bus</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('filestoragesystems_l5_c2_val').innerText = this.value + ' bus'; updateLab_filestoragesystems_5();">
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
                <div class="ro-label">Simulated Storage IOPS</div>
                <div class="ro-val" id="filestoragesystems_l5_r1">1,280,000 IOPS</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lock Contention Overhead</div>
                <div class="ro-val" id="filestoragesystems_l5_r2">0.2 % (Zero Bottleneck)</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l5_q1">
            <div class="quiz-q-text">Why was the legacy SATA AHCI storage protocol replaced by NVMe on high-performance solid-state drives?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q1', 0)">A) AHCI was limited to a single command queue with only 32 entries and a global lock, creating a severe bottleneck on multicore CPUs</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q1', 1)">B) AHCI cables were too heavy to carry</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q1', 2)">C) AHCI only supported text files</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q1', 3)">D) AHCI required mechanical water cooling</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l5_q2">
            <div class="quiz-q-text">How does the Linux 'io_uring' interface achieve millions of IOPS without traditional system call overhead?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q2', 0)">A) It uses two lockless ring buffers (Submission Queue and Completion Queue) shared directly between user space and kernel space memory</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q2', 1)">B) It deletes files before reading them</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q2', 2)">C) It converts all I/O operations into network packets</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q2', 3)">D) It disables hard drive error checking permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l5_q3">
            <div class="quiz-q-text">Why do operating system I/O schedulers almost always prioritize read requests over write requests?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q3', 0)">A) Reads are synchronous and block user applications from proceeding, while writes are buffered asynchronously in the page cache</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q3', 1)">B) Writes are illegal on SSD drives</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q3', 2)">C) Reads consume less electric power than writes</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l5_q3', 3)">D) Write requests do not require hard drives</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: File and Storage Systems Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of kernel block layer request merging, elevator scheduling policies, NVMe multi-queue scaling, and io_uring ring buffers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HIGH-PERFORMANCE DISTRIBUTED STORAGE SYSTEMS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">High-Performance Distributed Storage Systems</div>
            <div class="level-subtitle">Evaluate the Ceph CRUSH algorithm, Google File System (GFS), Lustre parallel fabrics, and NVMe-oF RDMA networks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Ceph CRUSH Algorithm</h3>
                <p>Traditional distributed storage clusters (like early SANs) store file-to-server allocation maps in central metadata lookups. As clusters scale to petabytes across tens of thousands of storage drives, the centralized metadata server becomes a catastrophic performance and single-point-of-failure bottleneck.</p>
                <p>Sage Weil invented the CRUSH algorithm (Controlled Replication Under Scalable Hashing) for Ceph. Instead of looking up where an object resides in a central database, clients compute the storage location mathematically using a deterministic, pseudo-random hash function and a topological map of cluster failure domains.</p>
                <ul>
                    <li><strong>Zero Metadata Lookup:</strong> Clients calculate object target servers mathematically using only the object ID and cluster topology map.</li><li><strong>Failure Domain Awareness:</strong> CRUSH rules guarantee that replicated data copies are placed in distinct server racks, power zones, or data centers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{OSD\_List} = \text{CRUSH}(\text{ObjectID}, \text{ClusterMap}, \text{RuleSet}) \quad (\mathcal{O}(1) \text{ Computation})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Parallel Clustered File Systems (Lustre & GPFS)</h3>
                <p>In high-performance supercomputing clusters simulating climate dynamics or nuclear physics, thousands of compute nodes must write checkpoint files simultaneously at terabytes per second. Standard network filesystems like NFS choke immediately under such concurrency.</p>
                <p>Parallel filesystems like Lustre and Company C GPFS decouple metadata operations from bulk storage transfers. A dedicated Metadata Server (MDS) handles filename lookups and permissions, while file data blocks are striped across hundreds of Object Storage Targets (OSTs), allowing clients to stream data in parallel across multi-gigabit InfiniBand networks.</p>
                <ul>
                    <li><strong>Data Striping:</strong> Files split into chunks distributed round-robin across dozens of OST storage servers.</li><li><strong>Concurrent File Writes:</strong> Hundreds of compute nodes simultaneously writing disjoint byte offsets of a single shared file.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Aggregate Bandwidth } \text{BW}_{\text{total}} = \sum_{i=1}^{N_{\text{OST}}} \text{BW}(\text{OST}_i) \approx \text{Hundreds of GB/s to TB/s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>NVMe-over-Fabrics (NVMe-oF) & RDMA</h3>
                <p>Historically, connecting servers to remote storage over networks incurred massive TCP/IP stack latency and CPU interrupt overhead. NVMe-over-Fabrics (NVMe-oF) extends the local PCIe NVMe protocol across remote network fabrics: RoCE v2 (RDMA over Converged Ethernet), InfiniBand, and Fibre Channel.</p>
                <p>Remote Direct Memory Access (RDMA) allows the network adapter (NIC) of a client server to write directly into the physical memory of a storage server with zero host CPU involvement and zero intermediate buffer copying, achieving sub-10-microsecond end-to-end storage latency across data centers.</p>
                <ul>
                    <li><strong>Kernel Bypass Storage:</strong> Client applications write NVMe commands directly to RDMA queue pairs without entering kernel space.</li><li><strong>Disaggregated Storage:</strong> High-performance cloud instances accessing remote flash arrays at near-local PCIe speeds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{remote\_NVMe-oF}} \approx T_{\text{local\_NVMe}} (10\,\mu\text{s}) + T_{\text{RDMA\_network}} (3\text{--}5\,\mu\text{s}) \approx 15\,\mu\text{s}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Distributed Storage Replication & CRUSH Placement Simulator</div>
            <div class="lab-subtitle">Simulate storage durability, failure domain isolation, and rebuild times across thousands of Object Storage Daemons (OSDs).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Storage Nodes</span><span class="ctrl-val" id="filestoragesystems_l6_c1_val">100 nodes</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l6_c1" min="20" max="500" step="20" value="100" oninput="document.getElementById('filestoragesystems_l6_c1_val').innerText = this.value + ' nodes'; updateLab_filestoragesystems_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Replication Factor (2x vs 3x vs Erasure Coding)</span><span class="ctrl-val" id="filestoragesystems_l6_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l6_c2" min="1" max="3" step="1" value="2" oninput="document.getElementById('filestoragesystems_l6_c2_val').innerText = this.value + ' mode'; updateLab_filestoragesystems_6();">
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
                <div class="ro-label">Usable Storage Efficiency</div>
                <div class="ro-val" id="filestoragesystems_l6_r1">33.3 % (3x Replicas)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Parallel Rebuild Duration</div>
                <div class="ro-val" id="filestoragesystems_l6_r2">14.2 min</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l6_q1">
            <div class="quiz-q-text">What makes the Ceph CRUSH algorithm fundamentally superior to centralized metadata lookups for petabyte-scale storage clusters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q1', 0)">A) It computes target storage device locations mathematically via deterministic hashing and a cluster topology map, eliminating centralized lookup bottlenecks</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q1', 1)">B) It runs only on USB flash drives</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q1', 2)">C) It eliminates the need for hard drives or SSDs</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q1', 3)">D) It encrypts files with passwords that cannot be opened</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l6_q2">
            <div class="quiz-q-text">How does NVMe-over-Fabrics (NVMe-oF) using RDMA achieve sub-15-microsecond access times across data center networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q2', 0)">A) By streaming NVMe protocol commands directly into remote storage memory via RDMA hardware, bypassing the host CPU and kernel TCP stacks</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q2', 1)">B) By running optical fiber cables in vacuum tubes</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q2', 2)">C) By compressing all files into single-byte codes</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q2', 3)">D) By downloading data before the user asks for it</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l6_q3">
            <div class="quiz-q-text">In high-performance computing (HPC) parallel file systems like Lustre, what is the role of an Object Storage Target (OST)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q3', 0)">A) To store striped chunks of file payload data and serve direct parallel I/O streams to compute nodes</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q3', 1)">B) To manage user login passwords</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q3', 2)">C) To compile C programs into machine code</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l6_q3', 3)">D) To convert analog television broadcasts into MP4</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: File and Storage Systems Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of the Ceph CRUSH algorithm, high-throughput parallel clustered filesystems, and NVMe-oF RDMA networks.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: NON-VOLATILE MEMORY (NVM) & PERSISTENT MEMORY -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Non-Volatile Memory (NVM) & Persistent Memory</div>
            <div class="level-subtitle">Architect byte-addressable persistent memory, Direct Access (DAX), persistent memory programming (PMDK), and autonomous storage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Byte-Addressable Persistent Memory (Storage-Class Memory)</h3>
                <p>For six decades, operating systems maintained a rigid dichotomy: memory is fast, byte-addressable, and volatile; storage is slow, block-addressable, and persistent. Storage-Class Memory (SCM), such as Phase Change Memory (PCM) and 3D XPoint, shatters this division.</p>
                <p>Persistent Memory (PMEM) plugs directly into motherboard memory slots (DIMMs) on the CPU memory bus. It offers near-DRAM read latencies (100 to 300 ns), byte-addressability (CPU can read or write a single 8-byte pointer directly), and 100% non-volatility across power outages.</p>
                <ul>
                    <li><strong>Eliminating Block Layers:</strong> The entire historical hierarchy of device drivers, BIO structures, and sector queues is bypassed.</li><li><strong>Byte-Level Persistence:</strong> Modifying a single byte on disk without reading, modifying, and writing back an entire 4KB block.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{PMEM\_read}} \approx 150\text{--}300 \text{ ns} \ll T_{\text{NVMe\_SSD}} \approx 10\text{--}20\,\mu\text{s} \ll T_{\text{HDD}} \approx 10 \text{ ms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Direct Access (DAX) & Persistent Memory Programming</h3>
                <p>Traditional filesystems running on persistent memory would waste massive CPU cycles: the kernel would copy data from PMEM into a DRAM page cache before handing it to applications. Linux introduces Direct Access (DAX), an architecture that maps persistent memory directly into user virtual memory.</p>
                <p>When an application uses <code>mmap()</code> with DAX, virtual addresses point directly to physical persistent memory. However, writes to memory initially sit in volatile CPU L1/L2/L3 caches. To guarantee persistence, the program must explicitly flush the cache line via hardware instructions: <code>clwb</code> (Cache Line Write Back) followed by an <code>sfence</code> (Store Fence) memory barrier.</p>
                <ul>
                    <li><strong>Zero Page Cache Overhead:</strong> Complete elimination of double-buffering; user space reads/writes persistent silicon directly.</li><li><strong>PMDK Library:</strong> Persistent Memory Development Kit providing transactional logging and persistent pointer validation (<code>p&lt;T&gt;</code>).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Persist Operation: } \text{MOV } [addr], val \longrightarrow \text{CLWB } [addr] \longrightarrow \text{SFENCE}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Self-Tuning Storage & Fellow Honors</h3>
                <p>Modern exascale storage infrastructures handle exabytes of data across heterogeneous tiers: PMEM, NVMe, QLC flash, and cold magnetic tape. Autonomous storage operating systems continuously observe I/O heatmaps and predict application access patterns using in-kernel machine learning models.</p>
                <p>The autonomous storage engine automatically migrates hot data structures to PMEM, predictive-caches upcoming sequential streams, schedules flash garbage collection during idle windows, and replaces failing drives before unrecoverable read errors occur.</p>
                <ul>
                    <li><strong>Predictive Failure Isolation:</strong> Telemetry algorithms detecting flash read disturb degradation and reallocating blocks preemptively.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging persistent memory, byte-addressable filesystems, and autonomous storage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} P_{\text{data\_loss}}(t) < 10^{-15} \quad (\text{Fifteen-Nines Autonomous Durability})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Persistent Memory DAX vs Block Storage Latency Optimizer</div>
            <div class="lab-subtitle">Simulate transaction commit latency and CPU cycles consumed across standard Block Storage, PMEM with Page Cache, and Direct Access (DAX).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Storage Architecture (1=NVMe Block, 2=PMEM with PageCache, 3=Direct Access DAX)</span><span class="ctrl-val" id="filestoragesystems_l7_c1_val">3 arch</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l7_c1" min="1" max="3" step="1" value="3" oninput="document.getElementById('filestoragesystems_l7_c1_val').innerText = this.value + ' arch'; updateLab_filestoragesystems_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transaction Write Size (Bytes)</span><span class="ctrl-val" id="filestoragesystems_l7_c2_val">256 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="filestoragesystems_l7_c2" min="64" max="4096" step="64" value="256" oninput="document.getElementById('filestoragesystems_l7_c2_val').innerText = this.value + ' bytes'; updateLab_filestoragesystems_7();">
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
                <div class="ro-label">End-to-End Commit Latency</div>
                <div class="ro-val" id="filestoragesystems_l7_r1">350 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kernel System Call Overhead</div>
                <div class="ro-val" id="filestoragesystems_l7_r2">0.0 % (Zero Syscall DAX)</div>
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
        <div class="quiz-q-wrap" id="q-filestoragesystems_l7_q1">
            <div class="quiz-q-text">What fundamental paradigm shift does Storage-Class Memory (Persistent Memory / PMEM) introduce to operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q1', 0)">A) It connects to the memory bus, providing non-volatile storage that is byte-addressable at near-DRAM latencies (100–300 ns)</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q1', 1)">B) It replaces all computer monitors with printers</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q1', 2)">C) It eliminates the need for software programming</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q1', 3)">D) It runs only when connected to a mechanical clock</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l7_q2">
            <div class="quiz-q-text">In Direct Access (DAX) mode, what instruction sequence must a program execute to guarantee that data written to persistent memory survives a power outage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q2', 0)">A) A store instruction followed by a cache line write back (clwb) and a store fence (sfence) memory barrier</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q2', 1)">B) A restart command followed by format C:</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q2', 2)">C) A network ping command to the router</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q2', 3)">D) An audio beep instruction</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filestoragesystems_l7_q3">
            <div class="quiz-q-text">How does Direct Access (DAX) optimize filesystem performance on persistent memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q3', 0)">A) It maps persistent memory directly into user virtual address space, eliminating the kernel page cache and double buffer copying entirely</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q3', 1)">B) It turns the hard drive off permanently</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q3', 2)">C) It converts all files into compressed zip archives</button>                <button class="quiz-option" onclick="checkQuiz('filestoragesystems_l7_q3', 3)">D) It runs files exclusively on the graphics card</button>
            </div>
            <div class="quiz-explanation" id="exp-filestoragesystems_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: File and Storage Systems Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to byte-addressable persistent memory architectures, Direct Access (DAX), and autonomous storage.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfsys7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Storage Architect & File Subsystems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FSYS-L1-00000000-VERIFIED</div>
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
    "filestoragesystems_l1_q1": {
        "correct": 0,
        "exp": "RAM relies on capacitive charges requiring continuous refresh (volatile); storage media uses non-volatile physical states to preserve data without power."
    },
    "filestoragesystems_l1_q2": {
        "correct": 0,
        "exp": "Filesystems allocate in whole clusters (e.g., 4KB); any unwritten bytes at the end of the cluster represent wasted cluster slack."
    },
    "filestoragesystems_l1_q3": {
        "correct": 0,
        "exp": "A directory is structured as a file whose records contain filename-to-inode mapping entries, enabling hierarchical path navigation."
    },
    "filestoragesystems_l2_q1": {
        "correct": 0,
        "exp": "HDDs are limited by mechanical seek times and platter rotational delays (milliseconds); SSDs retrieve data purely electronically (microseconds)."
    },
    "filestoragesystems_l2_q2": {
        "correct": 0,
        "exp": "Flash memory cells cannot overwrite in place; programming occurs at the page level, while erasing high-voltage discharge requires whole blocks."
    },
    "filestoragesystems_l2_q3": {
        "correct": 0,
        "exp": "TRIM tells the SSD controller which blocks contain discarded file data, reducing unnecessary page copying, slashing WAF, and extending drive life."
    },
    "filestoragesystems_l3_q1": {
        "correct": 0,
        "exp": "Inodes do not store filenames; filenames are stored in directory tables that map the string name to an integer inode number."
    },
    "filestoragesystems_l3_q2": {
        "correct": 0,
        "exp": "rm invokes unlink(), decrementing i_nlink. The file's data blocks are only freed when the link count reaches zero and all open file handles are closed."
    },
    "filestoragesystems_l3_q3": {
        "correct": 0,
        "exp": "An extent maps thousands of contiguous physical blocks with a single 12-byte descriptor, avoiding deep multi-tiered trees of indirect block pointers."
    },
    "filestoragesystems_l4_q1": {
        "correct": 0,
        "exp": "Without a write-ahead log, the OS could not know which files were being modified during a crash, requiring an exhaustive whole-disk scan."
    },
    "filestoragesystems_l4_q2": {
        "correct": 0,
        "exp": "Flushing user payload data before committing metadata guarantees that once the transaction is replayed, the inode points to valid data, preventing data leakage."
    },
    "filestoragesystems_l4_q3": {
        "correct": 0,
        "exp": "Because CoW never overwrites live blocks in place, creating a snapshot simply requires retaining a reference to the existing root uberblock."
    },
    "filestoragesystems_l5_q1": {
        "correct": 0,
        "exp": "AHCI supported only one 32-command queue; NVMe provides up to 64,000 parallel queues mapped per-core, unleashing full PCIe flash bandwidth."
    },
    "filestoragesystems_l5_q2": {
        "correct": 0,
        "exp": "io_uring uses circular submission and completion rings in memory shared between user and kernel, submitting and reaping I/O with zero syscalls."
    },
    "filestoragesystems_l5_q3": {
        "correct": 0,
        "exp": "Read operations block running threads until data arrives; write operations are cached asynchronously in memory, making read latency far more critical."
    },
    "filestoragesystems_l6_q1": {
        "correct": 0,
        "exp": "CRUSH eliminates centralized metadata tables; clients compute storage locations algorithmically with O(1) complexity, enabling infinite scaling."
    },
    "filestoragesystems_l6_q2": {
        "correct": 0,
        "exp": "NVMe-oF over RDMA transfers commands directly between network NICs and remote storage without host CPU interrupts, achieving near-local PCIe latencies."
    },
    "filestoragesystems_l6_q3": {
        "correct": 0,
        "exp": "Lustre separates metadata (MDS) from data (OSTs); files are striped across hundreds of OSTs to achieve massive aggregate parallel bandwidth."
    },
    "filestoragesystems_l7_q1": {
        "correct": 0,
        "exp": "PMEM bridges memory and storage: it is non-volatile like a disk, but byte-addressable over the CPU memory bus like RAM."
    },
    "filestoragesystems_l7_q2": {
        "correct": 0,
        "exp": "Writes initially sit in volatile CPU caches; the application must execute clwb to flush the cache line to PMEM silicon, followed by sfence."
    },
    "filestoragesystems_l7_q3": {
        "correct": 0,
        "exp": "DAX bypasses the traditional block layer and page cache, allowing applications to access persistent media directly via CPU memory pointers."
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
        "title": "File and Storage Systems Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of persistent non-volatile storage, directory trees, and cluster slack mechanics."
    },
    "2": {
        "title": "File and Storage Systems Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of HDD mechanical seek kinetics, NAND flash erase block physics, FTL out-of-place writes, and TRIM wear-leveling optimization."
    },
    "3": {
        "title": "File and Storage Systems Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of the Virtual File System (VFS) abstraction, inode anatomical structures, extent trees, and hard vs symbolic link semantics."
    },
    "4": {
        "title": "File and Storage Systems Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of the crash consistency problem, Write-Ahead Logging (WAL), ext4 journaling modes, and Copy-on-Write Merkle trees."
    },
    "5": {
        "title": "File and Storage Systems Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of kernel block layer request merging, elevator scheduling policies, NVMe multi-queue scaling, and io_uring ring buffers."
    },
    "6": {
        "title": "File and Storage Systems Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of the Ceph CRUSH algorithm, high-throughput parallel clustered filesystems, and NVMe-oF RDMA networks."
    },
    "7": {
        "title": "File and Storage Systems Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to byte-addressable persistent memory architectures, Direct Access (DAX), and autonomous storage."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsfsys' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-FSYS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_filestoragesystems_1() {

                    var countK = parseFloat(document.getElementById('filestoragesystems_l1_c1').value);
                    var avgSize = parseFloat(document.getElementById('filestoragesystems_l1_c2').value);
                    var totalFiles = countK * 1000;
                    var clusterSize = 4096;
                    var clustersPerFile = Math.ceil(avgSize / clusterSize);
                    var allocPerFile = clustersPerFile * clusterSize;
                    var totalAllocMb = (totalFiles * allocPerFile) / (1024 * 1024);
                    var totalDataMb = (totalFiles * avgSize) / (1024 * 1024);
                    var slackMb = totalAllocMb - totalDataMb;
                    var slackPct = ((slackMb / totalAllocMb) * 100).toFixed(1);
                    document.getElementById('filestoragesystems_l1_r1').innerText = totalAllocMb.toFixed(1) + ' MB';
                    document.getElementById('filestoragesystems_l1_r2').innerText = slackMb.toFixed(1) + ' MB (' + slackPct + '% Slack)';
                
}
function updateLab_filestoragesystems_2() {

                    var hostGb = parseFloat(document.getElementById('filestoragesystems_l2_c1').value);
                    var mode = parseInt(document.getElementById('filestoragesystems_l2_c2').value, 10);
                    var waf = mode === 1 ? 1.25 : 3.40;
                    var driveTb = 1.0;
                    var peCycles = 3000;
                    var totalTbwTb = driveTb * peCycles;
                    var yearlyHostTb = (hostGb * 365) / 1024;
                    var yearlyFlashTb = yearlyHostTb * waf;
                    var lifespanYears = (totalTbwTb / yearlyFlashTb).toFixed(1);
                    document.getElementById('filestoragesystems_l2_r1').innerText = waf.toFixed(2) + 'x WAF';
                    document.getElementById('filestoragesystems_l2_r2').innerText = lifespanYears + ' Years (TBW: ' + totalTbwTb + ' TB)';
                
}
function updateLab_filestoragesystems_3() {

                    var sizeMb = parseFloat(document.getElementById('filestoragesystems_l3_c1').value);
                    var contigPct = parseFloat(document.getElementById('filestoragesystems_l3_c2').value);
                    var totalBlocks = (sizeMb * 1024) / 4;
                    var indirectKb = (totalBlocks * 4) / 1024;
                    var numExtents = Math.max(1, Math.round((100 - contigPct) * (totalBlocks / 500) + 1));
                    var extentKb = ((numExtents * 12) / 1024).toFixed(2);
                    document.getElementById('filestoragesystems_l3_r1').innerText = extentKb + ' KB (Extents)';
                    document.getElementById('filestoragesystems_l3_r2').innerText = indirectKb.toFixed(1) + ' KB (Indirect)';
                
}
function updateLab_filestoragesystems_4() {

                    var sizeKb = parseFloat(document.getElementById('filestoragesystems_l4_c1').value);
                    var mode = parseInt(document.getElementById('filestoragesystems_l4_c2').value, 10);
                    var metadataKb = 4;
                    var writtenKb = mode === 1 ? (sizeKb * 2 + metadataKb * 2) : (sizeKb + metadataKb);
                    var guarantees = {
                        1: 'Full Data + Metadata Protection (Double Write)',
                        2: 'Zero Metadata Corruption + Ordered Data Writes',
                        3: 'Metadata Consistent (Stale Data Possible)'
                    };
                    var modeNames = {1: 'data=journal', 2: 'data=ordered', 3: 'data=writeback'};
                    document.getElementById('filestoragesystems_l4_r1').innerText = writtenKb + ' KB (' + modeNames[mode] + ')';
                    document.getElementById('filestoragesystems_l4_r2').innerText = guarantees[mode];
                
}
function updateLab_filestoragesystems_5() {

                    var cores = parseFloat(document.getElementById('filestoragesystems_l5_c1').value);
                    var bus = parseInt(document.getElementById('filestoragesystems_l5_c2').value, 10);
                    if (bus === 1) {
                        var iops = Math.min(100000, Math.round(cores * 6200));
                        var contention = (cores * 1.4).toFixed(1);
                        document.getElementById('filestoragesystems_l5_r1').innerText = iops.toLocaleString() + ' IOPS (SATA Bottleneck)';
                        document.getElementById('filestoragesystems_l5_r2').innerText = contention + ' % Lock Contention';
                    } else {
                        var nvmeIops = Math.round(cores * 80000);
                        document.getElementById('filestoragesystems_l5_r1').innerText = nvmeIops.toLocaleString() + ' IOPS (PCIe Scaled)';
                        document.getElementById('filestoragesystems_l5_r2').innerText = '0.2 % (Lockless Per-Core Queues)';
                    }
                
}
function updateLab_filestoragesystems_6() {

                    var nodes = parseFloat(document.getElementById('filestoragesystems_l6_c1').value);
                    var mode = parseInt(document.getElementById('filestoragesystems_l6_c2').value, 10);
                    var eff = mode === 1 ? '50.0 % (2x Replicas)' : (mode === 2 ? '33.3 % (3x Replicas)' : '66.7 % (8+4 Erasure Coding)');
                    var baseMin = mode === 1 ? 25 : (mode === 2 ? 14 : 38);
                    var rebuildTime = (baseMin * (100 / nodes)).toFixed(1);
                    document.getElementById('filestoragesystems_l6_r1').innerText = eff;
                    document.getElementById('filestoragesystems_l6_r2').innerText = rebuildTime + ' min (Parallel Rebuild)';
                
}
function updateLab_filestoragesystems_7() {

                    var arch = parseInt(document.getElementById('filestoragesystems_l7_c1').value, 10);
                    var bytes = parseFloat(document.getElementById('filestoragesystems_l7_c2').value);
                    var latNs = arch === 1 ? 12000 : (arch === 2 ? 1800 : 350);
                    var syscallPct = arch === 1 ? '75.0 % Syscall/Driver' : (arch === 2 ? '45.0 % PageCache' : '0.0 % (Pure User-Space DAX)');
                    var archNames = {1: 'NVMe Block I/O', 2: 'PMEM with PageCache', 3: 'Direct Access (DAX)'};
                    document.getElementById('filestoragesystems_l7_r1').innerText = latNs.toLocaleString() + ' ns (' + archNames[arch] + ')';
                    document.getElementById('filestoragesystems_l7_r2').innerText = syscallPct;
                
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
    updateLab_filestoragesystems_1();
    updateLab_filestoragesystems_2();
    updateLab_filestoragesystems_3();
    updateLab_filestoragesystems_4();
    updateLab_filestoragesystems_5();
    updateLab_filestoragesystems_6();
    updateLab_filestoragesystems_7();
    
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
