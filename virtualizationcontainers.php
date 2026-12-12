<?php
// CFS Virtualization and Containers
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Virtualization and Containers | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Virtualization and Containers: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The comprehensive masterclass in virtualization and containerization: trap-and-emulate, hardware-assisted virtualization (VT-x, AMD-V, VMCS, EPT, SLAT), para-virtualization (virtio), Linux namespaces (PID, NET, MNT, IPC, UTS, USER, CGROUP), cgroups v1 vs v2, OCI runc container runtimes, overlayfs, microVMs (Firecracker, Cloud-Hypervisor), and confidential computing VMs (AMD SEV-SNP, Intel TDX).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/virtualizationcontainers.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Virtualization and Containers | CFS Masterclasses">
    <meta property="og:description" content="The comprehensive masterclass in virtualization and containerization: trap-and-emulate, hardware-assisted virtualization (VT-x, AMD-V, VMCS, EPT, SLAT), para-virtualization (virtio), Linux namespaces (PID, NET, MNT, IPC, UTS, USER, CGROUP), cgroups v1 vs v2, OCI runc container runtimes, overlayfs, microVMs (Firecracker, Cloud-Hypervisor), and confidential computing VMs (AMD SEV-SNP, Intel TDX).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/virtualizationcontainers.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/virtualizationcontainers.php" style="color: #76b900; font-weight: 700;">Virtualization and Containers <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Type-1/2 Hypervisors to Intel VT-x, EPT, cgroups, Namespaces, KVM & Kata Containers
    </div>
    <h1>Virtualization and Containers</h1>
    <p>The comprehensive masterclass in virtualization and containerization: trap-and-emulate, hardware-assisted virtualization (VT-x, AMD-V, VMCS, EPT, SLAT), para-virtualization (virtio), Linux namespaces (PID, NET, MNT, IPC, UTS, USER, CGROUP), cgroups v1 vs v2, OCI runc container runtimes, overlayfs, microVMs (Firecracker, Cloud-Hypervisor), and confidential computing VMs (AMD SEV-SNP, Intel TDX).</p>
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

<!-- LEVEL 1: INTRODUCTION TO VIRTUAL MACHINES & CONTAINERS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Introduction to Virtual Machines & Containers</div>
            <div class="level-subtitle">Grasp why we isolate workloads, how multiple virtual computers run on one physical server, and the difference between VMs and containers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Need for Workload Isolation</h3>
                <p>In modern computing, running multiple applications on a single physical server is essential for maximizing hardware utilization and minimizing datacenter power and floor space. However, unisolated applications can interfere with each other: consuming all CPU or memory, modifying shared system files, or crashing the entire host operating system.</p>
                <p>Workload isolation provides secure, independent execution environments. By encapsulating applications within isolated boundaries, administrators achieve multi-tenancy—running untrusted workloads side by side safely. Workload consolidation enables higher server packing ratios without compromising stability or security.</p>
                <ul>
                    <li><strong>Resource Contention Prevention:</strong> Ensuring a runaway process cannot starve co-located critical services of CPU or RAM.</li><li><strong>Consolidation Ratio ($C_R$):</strong> Packing multiple logical servers into a single physical machine: $C_R = N_{\text{guest}} / N_{\text{host}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_R = \frac{N_{\text{Workloads}}}{N_{\text{PhysicalServers}}} \quad (\text{Consolidation Efficiency Factor})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Virtual Machines vs Containers</h3>
                <p>Virtual Machines (VMs) achieve isolation through hardware abstraction. A hypervisor emulates or virtualizes physical hardware (CPU, memory, storage, NICs), allowing each VM to boot a completely independent Guest Operating System with its own kernel. This offers maximum isolation but incurs significant memory overhead and multi-second boot times.</p>
                <p>Containers achieve isolation through operating system-level virtualization. Instead of virtualizing hardware, containers share the single underlying Host OS Kernel. The kernel uses low-level features (namespaces and control groups) to give each container the illusion of being an independent computer. Containers boot in milliseconds and require negligible memory overhead.</p>
                <ul>
                    <li><strong>Virtual Machine Isolation:</strong> Strong boundary enforced by hypervisor; independent guest kernel and hardware drivers.</li><li><strong>Container Density:</strong> Near-zero overhead; thousands of containers share one active kernel instance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{boot\_VM}} \sim 10\text{--}30\text{ s} \quad \gg \quad T_{\text{boot\_Container}} \sim 50\text{--}200\text{ ms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Container Lifecycle & Image Layers</h3>
                <p>A container image is an immutable, portable package containing an application, its dependencies, runtime libraries, and environment configurations. Rather than bundling an entire multi-gigabyte operating system disk image, container images are composed of stacked, read-only filesystem layers.</p>
                <p>When a container starts from an image, the container runtime mounts all read-only layers and attaches a thin, writable Copy-on-Write (CoW) layer on top. All file modifications, new files, and deletions occur exclusively in this transient top layer. Multiple containers instantiated from the same image share the identical base layers in host memory and disk.</p>
                <ul>
                    <li><strong>Immutable Base Layers:</strong> Cryptographically hashed read-only layers shared across all containers on the host.</li><li><strong>Copy-on-Write (CoW):</strong> Files are only duplicated to the top writable layer when modified by the running container.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DiskFootprint} = \text{BaseLayers} + \sum_{i=1}^{N} \text{Layer}_{\text{CoW}}(i)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">VM vs Container Resource Density & Startup Calculator</div>
            <div class="lab-subtitle">Calculate physical host RAM consumption and cluster boot latency comparing full hardware virtual machines against lightweight containers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Instance Count</span><span class="ctrl-val" id="virtualizationcontainers_l1_c1_val">100 instances</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l1_c1" min="10" max="500" step="10" value="100" oninput="document.getElementById('virtualizationcontainers_l1_c1_val').innerText = this.value + ' instances'; updateLab_virtualizationcontainers_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Isolation Architecture (1=Virtual Machines, 2=Linux Containers)</span><span class="ctrl-val" id="virtualizationcontainers_l1_c2_val">2 type</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l1_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l1_c2_val').innerText = this.value + ' type'; updateLab_virtualizationcontainers_1();">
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
                <div class="ro-label">Total Memory Footprint</div>
                <div class="ro-val" id="virtualizationcontainers_l1_r1">4.0 GB (Near-Zero Base Overhead)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cluster Cold-Boot Provisioning Time</div>
                <div class="ro-val" id="virtualizationcontainers_l1_r2">15.0 Seconds (Instantaneous Startup)</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l1_q1">
            <div class="quiz-q-text">What is the primary architectural difference between a virtual machine (VM) and a container?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q1', 0)">A) A VM runs its own independent guest OS kernel on virtualized hardware, whereas a container shares the host OS kernel using kernel namespaces</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q1', 1)">B) VMs can only run Windows, while containers can only run Linux</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q1', 2)">C) VMs do not use any physical RAM</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q1', 3)">D) Containers require specialized quantum computing hardware</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l1_q2">
            <div class="quiz-q-text">Why do containers achieve dramatically faster startup times (milliseconds) compared to traditional VMs (tens of seconds)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q2', 0)">A) Containers do not need to boot a separate guest operating system kernel or initialize emulated BIOS/hardware</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q2', 1)">B) Containers skip all security checks completely</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q2', 2)">C) Containers run directly in the CPU L1 cache</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q2', 3)">D) Containers are written in raw assembly code</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l1_q3">
            <div class="quiz-q-text">How do container images save disk space across multiple containers instantiated on the same server?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q3', 0)">A) By sharing identical read-only lower filesystem layers and attaching a thin Copy-on-Write (CoW) layer for runtime modifications</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q3', 1)">B) By compressing all files with lossy audio compression</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q3', 2)">C) By deleting the application binaries as soon as they are loaded into RAM</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l1_q3', 3)">D) By storing all files on remote FTP servers</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Virtualization and Container Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of workload isolation principles, VM vs container architectural trade-offs, and image layering mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: HYPERVISORS, EMULATION & HARDWARE SUPPORT -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Hypervisors, Emulation & Hardware Support</div>
            <div class="level-subtitle">Distinguish Type-1 bare-metal and Type-2 hosted hypervisors, CPU emulation, and hardware-assisted virtualization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Type-1 Bare-Metal vs Type-2 Hosted Hypervisors</h3>
                <p>A Hypervisor (or Virtual Machine Monitor, VMM) is the software layer that synthesizes virtual hardware for guest operating systems. Hypervisors fall into two fundamental architectural classes based on where they run in the software stack.</p>
                <p>Type-1 (Bare-Metal) hypervisors run directly on the physical computer hardware without an underlying general-purpose operating system (e.g., VMware ESXi, Xen, KVM/Linux, Microsoft Hyper-V). Type-2 (Hosted) hypervisors run as user-space applications on top of an existing host OS (e.g., VirtualBox, VMware Workstation). Type-1 hypervisors provide far superior performance, lower latency, and deterministic resource allocation.</p>
                <ul>
                    <li><strong>Type-1 Bare-Metal:</strong> Direct hardware control; host OS overhead eliminated for enterprise datacenter consolidation.</li><li><strong>Type-2 Hosted:</strong> Convenient developer desktop virtualization; relies on host OS scheduler and device drivers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{Type-1}} \ll \text{Latency}_{\text{Type-2}} \quad (\text{Bypasses Host OS Scheduler})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Trap-and-Emulate & Popek-Goldberg Requirements</h3>
                <p>In classical virtualization theory, a virtual machine monitor relies on Trap-and-Emulate. The guest operating system runs at a lower processor privilege level than normal. When the guest attempts to execute a sensitive instruction (e.g., modifying page tables or disabling interrupts), the CPU triggers a hardware trap into the hypervisor.</p>
                <p>The hypervisor intercepts the trap, inspects the guest's virtual state, emulates the intended effect on virtual hardware, and returns control to the guest. According to the Popek-Goldberg Virtualization Theorem, a CPU architecture is strictly virtualizable if and only if all sensitive instructions are a subset of privileged instructions ($I_{\text{sensitive}} \subseteq I_{\text{privileged}}$).</p>
                <ul>
                    <li><strong>Popek-Goldberg Theorem:</strong> Guarantees virtualization correctness if any instruction that modifies hardware configuration traps in user mode.</li><li><strong>Classic x86 Gap:</strong> Legacy 32-bit x86 had 17 sensitive unprivileged instructions (e.g., <code>POPF</code>, <code>PUSHF</code>, <code>SGDT</code>) that failed silently without trapping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Virtualizable} \iff I_{\text{sensitive}} \subseteq I_{\text{privileged}} \quad (\text{Popek-Goldberg Theorem})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Hardware-Assisted Virtualization (Intel VT-x & AMD-V)</h3>
                <p>To eliminate the performance penalty of software binary translation (which VMware invented to work around x86's virtualization flaws), Intel and AMD introduced hardware-assisted virtualization extensions: Intel VT-x (VMX) and AMD-V (SVM).</p>
                <p>These extensions introduce two operating modes: VMX Root Operation (where the hypervisor runs with full hardware privileges) and VMX Non-Root Operation (where the guest OS runs). The CPU hardware introduces a dedicated in-memory data structure called the Virtual Machine Control Structure (VMCS). CPU transitions between root and non-root modes occur via <code>VMLAUNCH</code>/<code>VMRESUME</code> (VM-Entry) and hardware traps called VM-Exits.</p>
                <ul>
                    <li><strong>VMCS (Virtual Machine Control Structure):</strong> 4KB hardware-managed page recording guest state, host state, and execution control fields.</li><li><strong>VM-Exit:</strong> Hardware event where the CPU freezes non-root guest execution, saves guest registers to VMCS, and returns to VMX root hypervisor mode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{VM-Exit}} = \Delta t_{\text{save\_guest}} + \Delta t_{\text{hypervisor\_handle}} + \Delta t_{\text{restore\_guest}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">VM-Exit Interception & Hypervisor Transition Latency Lab</div>
            <div class="lab-subtitle">Simulate CPU cycles lost to hypervisor VM-Exits under software binary translation vs hardware-assisted Intel VT-x / AMD-V execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Privileged Instruction Rate</span><span class="ctrl-val" id="virtualizationcontainers_l2_c1_val">15000 exits/s</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l2_c1" min="1000" max="50000" step="1000" value="15000" oninput="document.getElementById('virtualizationcontainers_l2_c1_val').innerText = this.value + ' exits/s'; updateLab_virtualizationcontainers_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPU Execution Mode (1=Software Binary Translation, 2=Hardware VT-x/AMD-V)</span><span class="ctrl-val" id="virtualizationcontainers_l2_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l2_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l2_c2_val').innerText = this.value + ' mode'; updateLab_virtualizationcontainers_2();">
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
                <div class="ro-label">Hypervisor Trapping Overhead</div>
                <div class="ro-val" id="virtualizationcontainers_l2_r1">1.8% CPU Overhead</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Guest Throughput</div>
                <div class="ro-val" id="virtualizationcontainers_l2_r2">98.2% Near-Native Performance</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l2_q1">
            <div class="quiz-q-text">What defines a Type-1 (Bare-Metal) Hypervisor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q1', 0)">A) It runs directly on the bare physical server hardware without requiring an underlying host operating system</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q1', 1)">B) It runs as an application inside Windows or macOS</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q1', 2)">C) It requires a graphical user interface to function</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q1', 3)">D) It can only virtualize 8-bit microcontrollers</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l2_q2">
            <div class="quiz-q-text">Why was the classic 32-bit x86 architecture originally unvirtualizable according to the Popek-Goldberg theorem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q2', 0)">A) Certain sensitive instructions (like POPF and PUSHF) executed in user mode without trapping, failing silently or leaking host state</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q2', 1)">B) x86 CPUs did not support RAM memory</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q2', 2)">C) x86 registers were too small to hold memory addresses</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q2', 3)">D) x86 did not have interrupt handlers</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l2_q3">
            <div class="quiz-q-text">In Intel VT-x hardware-assisted virtualization, what occurs during a 'VM-Exit'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q3', 0)">A) The CPU switches from VMX non-root guest mode to VMX root hypervisor mode to allow the hypervisor to handle a privileged event</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q3', 1)">B) The computer immediately shuts down power to the CPU</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q3', 2)">C) The guest operating system deletes its own hard drive</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l2_q3', 3)">D) The CPU enters a low-power deep sleep mode</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior Virtualization & Hypervisor Technician Certificate</h4>
            <p>Conferred for technical competence in Type-1 vs Type-2 hypervisors, Popek-Goldberg virtualization criteria, and Intel VT-x VMCS hardware architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LINUX NAMESPACES & PROCESS ISOLATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Linux Namespaces & Process Isolation</div>
            <div class="level-subtitle">Explore the foundational building blocks of Linux containers: PID, Mount, Network, IPC, UTS, User, and Cgroup namespaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Linux Namespaces Anatomy</h3>
                <p>Linux Namespaces are the fundamental kernel mechanism underpinning all Linux container technologies (Docker, containerd, Kubernetes, Podman). While processes on a standard system share global views of process IDs, network interfaces, and mounts, namespaces partition these global system resources.</p>
                <p>A process assigned to a namespace sees only the resources belonging to that namespace. Linux provides 8 distinct namespaces: Mount (<code>mnt</code>), Process ID (<code>pid</code>), Network (<code>net</code>), Inter-Process Communication (<code>ipc</code>), Hostname (<code>uts</code>), User IDs (<code>user</code>), Control Group (<code>cgroup</code>), and Time (<code>time</code>). Processes join or create namespaces via <code>clone()</code>, <code>unshare()</code>, and <code>setns()</code> syscalls.</p>
                <ul>
                    <li><strong>clone(CLONE_NEW*):</strong> Creates a new child process executing inside specified fresh namespaces.</li><li><strong>setns():</strong> Reassociates an existing thread with a target namespace (used by <code>docker exec</code>).</li><li><strong>unshare():</strong> Disassociates parts of the current process's execution context without creating a child.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall: } \text{clone}(\text{flags} = \text{CLONE\_NEWPID} \mid \text{CLONE\_NEWNET} \mid \text{CLONE\_NEWNS}, \dots)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Mount & PID Namespaces in Action</h3>
                <p>The Mount Namespace (<code>CLONE_NEWNS</code>) was the very first namespace added to Linux (2.4.19). It isolates the list of mount points seen by processes. Combined with <code>pivot_root()</code>, it allows a container to swap its entire root filesystem to an isolated root directory, making host files completely invisible and inaccessible.</p>
                <p>The PID Namespace (<code>CLONE_NEWPID</code>) isolates the process ID space. The first process created inside a new PID namespace becomes PID 1 (init) within that container. PID 1 is responsible for reaping orphaned zombie child processes. Crucially, the process retains its real global PID on the host system, ensuring host monitoring tools can inspect container processes transparently.</p>
                <ul>
                    <li><strong>Two-Tier PID Mapping:</strong> A process has PID 1 inside the container, but PID 14298 in the host's global process table.</li><li><strong>pivot_root():</strong> Atomic syscall that swaps the old host root with the new container root filesystem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PID Mapping: } \text{PID}_{\text{container}} = 1 \iff \text{PID}_{\text{host}} = 14298$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Network & User Namespaces</h3>
                <p>The Network Namespace (<code>CLONE_NEWNET</code>) provides an isolated network stack: private network device interfaces, IP routing tables, firewall iptables/nftables rules, and port bindings. To connect a container network namespace to the physical network, the kernel uses a Virtual Ethernet Pair (<code>veth</code>).</p>
                <p>The User Namespace (<code>CLONE_NEWUSER</code>) is the crown jewel of container security. It isolates User and Group ID mappings. A process can have root UID 0 inside the container (enabling package installation or administrative operations) while mapping to an unprivileged user (e.g., UID 10001) on the host. Even if the container is compromised, the attacker has zero root privileges on the host.</p>
                <ul>
                    <li><strong>veth Pair:</strong> Virtual patch cable; one end sits in the container namespace, the other plugs into host bridge <code>docker0</code>.</li><li><strong>Rootless Containers:</strong> User namespaces enable regular unprivileged users to build and run secure containers without <code>sudo</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UID}_{\text{container}} = 0 \iff \text{UID}_{\text{host}} = 10001 \quad (\text{Rootless Host Protection})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Container Namespace Isolation & UID Mapping Simulator</div>
            <div class="lab-subtitle">Simulate container process isolation and observe how user namespace UID remapping thwarts container breakout and privilege escalation attacks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Namespace Isolation Mode (1=Shared Host Namespaces, 2=Isolated PID+NET+USER)</span><span class="ctrl-val" id="virtualizationcontainers_l3_c1_val">2 isolation</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l3_c1_val').innerText = this.value + ' isolation'; updateLab_virtualizationcontainers_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Container Exploit Attempt (1=Normal Container Activity, 2=Malicious Host Root Write)</span><span class="ctrl-val" id="virtualizationcontainers_l3_c2_val">2 attack</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l3_c2_val').innerText = this.value + ' attack'; updateLab_virtualizationcontainers_3();">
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
                <div class="ro-label">Host Vulnerability Status</div>
                <div class="ro-val" id="virtualizationcontainers_l3_r1">PROTECTED: Exploit Blocked by UID Remapping</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Host Privileges</div>
                <div class="ro-val" id="virtualizationcontainers_l3_r2">UID 100001 (Unprivileged Guest)</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l3_q1">
            <div class="quiz-q-text">Which Linux system call is used to spawn a new process executing inside freshly created namespaces?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q1', 0)">A) clone() with flags such as CLONE_NEWPID, CLONE_NEWNET, and CLONE_NEWNS</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q1', 1)">B) fork() without any arguments</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q1', 2)">C) malloc()</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q1', 3)">D) open() with O_CREAT</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l3_q2">
            <div class="quiz-q-text">How do Linux User Namespaces protect the host operating system from container breakout attacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q2', 0)">A) By mapping the container's internal UID 0 (root) to an unprivileged high-numbered UID on the host, preventing host root exploits</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q2', 1)">B) By requiring the user to type a 64-character password before every syscall</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q2', 2)">C) By encrypting the CPU registers with RSA keys</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q2', 3)">D) By deleting the Linux kernel source code</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l3_q3">
            <div class="quiz-q-text">What virtual networking device is used to connect an isolated Network Namespace to a host Linux bridge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q3', 0)">A) A Virtual Ethernet (veth) pair, acting as a bidirectional virtual cable between the namespace and the host bridge</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q3', 1)">B) A physical coaxial cable plugged into the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q3', 2)">C) A Bluetooth wireless adapter</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l3_q3', 3)">D) An optical laser fiber link</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified Container Namespaces & Isolation Specialist</h4>
            <p>Conferred for mastery of Linux namespaces architecture (PID, NET, MNT, USER), unshare/clone syscall mechanics, and rootless container security.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: RESOURCE THROTTLING (CGROUPS V1/V2) & STORAGE DRIVERS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Resource Throttling (cgroups v1/v2) & Storage Drivers</div>
            <div class="level-subtitle">Master Control Groups (cgroups), CFS bandwidth throttling, OOM killers, OverlayFS, and Copy-on-Write union filesystems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Control Groups v1 vs v2 Architecture</h3>
                <p>While namespaces dictate what a container can *see*, Control Groups (cgroups) dictate what resources a container can *use*. cgroups allow the kernel to meter, limit, prioritize, and account for CPU, memory, disk I/O, network bandwidth, and process counts.</p>
                <p>cgroups v1 permitted multiple independent controller hierarchies, creating synchronization chaos, lock inversion deadlocks, and incomplete resource accounting (e.g., page cache writes charged to unrelated processes). cgroups v2 completely overhauled this into a Single Unified Hierarchy where a process belongs to exactly one cgroup node.</p>
                <ul>
                    <li><strong>cgroups v1 Pitfall:</strong> Mismatched trees between memory and blkio controllers prevented accurate buffered write throttling.</li><li><strong>cgroups v2 Unified Tree:</strong> Single hierarchical tree ensuring holistic CPU, memory, and I/O tracking across all children.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{T}_{\text{cgroups\_v2}} = (\mathcal{V}_{\text{cgroups}}, \mathcal{E}_{\text{unified}}) \quad (\text{Single Tree Hierarchy})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>CPU Bandwidth & Memory Limits</h3>
                <p>CPU resource allocation in cgroups is managed via the Completely Fair Scheduler (CFS) bandwidth control. Rather than relying on simple nice values, cgroups v2 enforces hard limits through <code>cpu.max = quota period</code>. If a container has a quota of 200,000 $\mu$s per 100,000 $\mu$s period, it is throttled if it exceeds 2 CPU cores worth of cycles.</p>
                <p>Memory limits are enforced via <code>memory.max</code>. When a container reaches <code>memory.high</code>, the kernel proactively throttles allocation speed and aggressively reclaims page caches. If usage breaches <code>memory.max</code> and cannot be reclaimed, the kernel invokes the Out-Of-Memory (OOM) Killer, terminating processes inside the container to protect host stability.</p>
                <ul>
                    <li><strong>CFS Throttling:</strong> Process threads are suspended by the scheduler until the current quota period refreshes.</li><li><strong>OOM Killer (<code>oom_kill</code>):</strong> Kernel sends <code>SIGKILL</code> to container tasks when hard memory boundaries are breached.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Max CPU Utilization} = \frac{\text{quota}}{\text{period}} \quad (\text{e.g., } \frac{50{,}000\,\mu\text{s}}{100{,}000\,\mu\text{s}} = 0.5 \text{ Cores})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>OverlayFS & Union Filesystem Drivers</h3>
                <p>Container engines require efficient, instant storage layering. OverlayFS is the high-performance union filesystem built directly into the Linux kernel that powers modern container runtimes.</p>
                <p>OverlayFS combines four key directories: <code>lowerdir</code> (one or more read-only base layers), <code>upperdir</code> (the single read-write container layer), <code>workdir</code> (internal scratch space for atomic transactions), and <code>merged</code> (the unified mount point presented to the container). When a file in the lower layer is deleted, OverlayFS creates a 'whiteout' device node in the upperdir.</p>
                <ul>
                    <li><strong>Zero Copy Read:</strong> Reading files from read-only lower layers bypasses upper layers with native host page cache sharing.</li><li><strong>Whiteout File:</strong> Character device with major/minor 0/0 created in upperdir to mask deleted lowerdir files.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MergedView} = \text{UpperDir} \cup (\text{LowerDirs} \setminus \text{Whiteouts})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">cgroups v2 CFS Throttling & Memory OOM Interceptor</div>
            <div class="lab-subtitle">Simulate CPU CFS bandwidth quota throttling and memory boundary enforcement under bursty workload spikes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CFS CPU Quota (<code>cpu.max</code> ms per 100ms)</span><span class="ctrl-val" id="virtualizationcontainers_l4_c1_val">40 ms</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l4_c1" min="10" max="100" step="10" value="40" oninput="document.getElementById('virtualizationcontainers_l4_c1_val').innerText = this.value + ' ms'; updateLab_virtualizationcontainers_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Memory Demand Spike</span><span class="ctrl-val" id="virtualizationcontainers_l4_c2_val">768 MB</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l4_c2" min="256" max="2048" step="128" value="768" oninput="document.getElementById('virtualizationcontainers_l4_c2_val').innerText = this.value + ' MB'; updateLab_virtualizationcontainers_4();">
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
                <div class="ro-label">Effective CPU Allocation</div>
                <div class="ro-val" id="virtualizationcontainers_l4_r1">0.40 Cores (Hard Throttled)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Controller Action</div>
                <div class="ro-val" id="virtualizationcontainers_l4_r2">OOM-KILL: Memory Limit 512MB Breached</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l4_q1">
            <div class="quiz-q-text">What key architectural improvement does cgroups v2 introduce over cgroups v1?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q1', 0)">A) A single unified process hierarchy tree ensuring consistent resource accounting across CPU, memory, and I/O controllers</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q1', 1)">B) It eliminates all memory limits completely</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q1', 2)">C) It replaces the Linux kernel with Windows NT</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q1', 3)">D) It runs exclusively on floppy disks</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l4_q2">
            <div class="quiz-q-text">Under Linux CFS cgroup CPU throttling, what happens when a container exhausts its allocated <code>cpu.max</code> quota before the period expires?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q2', 0)">A) The kernel scheduler deschedules the container's threads and suspends execution until the start of the next CFS period</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q2', 1)">B) The kernel crashes and displays a kernel panic</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q2', 2)">C) The CPU voltage is increased to twice its normal rating</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q2', 3)">D) The container is permanently deleted from the disk</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l4_q3">
            <div class="quiz-q-text">In an OverlayFS container storage architecture, what is a 'whiteout' file?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q3', 0)">A) A special character device created in the upper writable layer that masks and hides a deleted file present in the lower read-only layer</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q3', 1)">B) A text file containing only white spaces</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q3', 2)">C) An image file displayed when the screen freezes</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l4_q3', 3)">D) A file that deletes the host operating system</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Container Systems & Resource Management</h4>
            <p>Conferred for technical mastery of Linux cgroups v1/v2 unified hierarchies, CFS CPU bandwidth throttling, and OverlayFS storage union mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HARDWARE MEMORY VIRTUALIZATION & PARA-VIRTUALIZATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Hardware Memory Virtualization & Para-Virtualization</div>
            <div class="level-subtitle">Analyze Extended Page Tables (EPT/NPT), Two-Dimensional Page Walks, IOMMU/SR-IOV, and virtio device drivers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Two-Dimensional Paging: Intel EPT & AMD NPT</h3>
                <p>Virtualizing memory presents a profound challenge: the Guest OS maintains page tables translating Guest Virtual Addresses (GVA) to Guest Physical Addresses (GPA), but the hardware CPU can only address Host Physical Addresses (HPA). Early hypervisors used Shadow Page Tables, intercepting every guest page table edit with costly VM-Exits.</p>
                <p>Modern CPUs solve this in hardware using Second-Level Address Translation (SLAT), termed Extended Page Tables (EPT) by Intel and Nested Page Tables (NPT) by AMD. The CPU hardware MMU executes a Two-Dimensional Page Walk: for every level of the 4-level guest page table, the CPU traverses all 4 levels of the EPT page table, requiring up to 24 memory accesses for a single TLB miss.</p>
                <ul>
                    <li><strong>Shadow Page Tables:</strong> Legacy software technique requiring VM-Exits on every page table modification.</li><li><strong>Two-Dimensional Page Walk:</strong> Hardware EPT walk resolving GVA $\to$ GPA $\to$ HPA in silicon: up to 24 memory accesses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Max Memory Lookups} = (L_{\text{guest}} + 1) \times (L_{\text{host}} + 1) - 1 = (4+1)\times(4+1)-1 = 24$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Para-Virtualization & virtio Architecture</h3>
                <p>Fully emulating legacy hardware (e.g., an Intel e1000 network card or IDE disk controller) is extraordinarily slow because every register read/write triggers an expensive VM-Exit. Para-virtualization modifies the guest operating system to be aware that it is running inside a virtual machine.</p>
                <p>The standardized standard for para-virtualized I/O is <code>virtio</code>. In virtio, a lightweight frontend driver runs inside the guest kernel, while a backend driver runs in the host hypervisor. Communication occurs via lockless, shared-memory circular ring buffers called Virtqueues (<code>vring</code>), reducing VM-Exits by orders of magnitude through batching.</p>
                <ul>
                    <li><strong>Virtqueues:</strong> Shared memory ring buffers with descriptor table, available ring, and used ring for lockless I/O.</li><li><strong>Batching & Polling:</strong> Handling hundreds of network packets per single hypervisor doorbell interrupt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Overhead}_{\text{virtio}} \ll \text{Overhead}_{\text{emulated\_e1000}} \quad (\text{Lockless Shared Memory Rings})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>I/O Virtualization: IOMMU, VT-d & SR-IOV</h3>
                <p>For maximum I/O performance in high-frequency trading and AI model training, even virtio introduces too much latency. Direct Device Assignment (PCI Passthrough) grants a guest VM direct, unmediated control of a physical PCIe card (such as an NVIDIA GPU or 100GbE NIC).</p>
                <p>Hardware PCI passthrough requires an I/O Memory Management Unit (IOMMU, Intel VT-d, AMD-Vi) to translate device DMA addresses to host physical memory securely, preventing a compromised VM from DMA-overwriting host memory. Single Root I/O Virtualization (SR-IOV) takes this further, allowing a single physical PCIe card to split itself into multiple independent Virtual Functions (VFs).</p>
                <ul>
                    <li><strong>IOMMU / VT-d:</strong> Hardware translation and protection unit ensuring DMA requests from devices are constrained to guest memory.</li><li><strong>SR-IOV:</strong> Physical Function (PF) manages card configuration; dozens of Virtual Functions (VFs) mapped directly into VMs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DMA}_{\text{device}} \xrightarrow{\text{IOMMU}} \text{HPA}_{\text{GuestAllocated}} \quad (\text{Zero Hypervisor Trap Overhead})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Two-Dimensional Page Walk & virtio Throughput Simulator</div>
            <div class="lab-subtitle">Simulate memory translation latency penalties and compare I/O throughput across fully emulated devices vs para-virtualized virtio drivers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Guest Memory Access Pattern (1=High TLB Hits, 2=Random Walks / TLB Thrashing)</span><span class="ctrl-val" id="virtualizationcontainers_l5_c1_val">2 pattern</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l5_c1_val').innerText = this.value + ' pattern'; updateLab_virtualizationcontainers_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Device Driver Architecture (1=Emulated e1000/IDE, 2=Para-virtual virtio)</span><span class="ctrl-val" id="virtualizationcontainers_l5_c2_val">2 driver</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l5_c2_val').innerText = this.value + ' driver'; updateLab_virtualizationcontainers_5();">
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
                <div class="ro-label">Memory Translation Cost</div>
                <div class="ro-val" id="virtualizationcontainers_l5_r1">Up to 24 Memory Accesses (EPT 2D Walk)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">I/O Throughput & Traps</div>
                <div class="ro-val" id="virtualizationcontainers_l5_r2">9.8 Gbps (Batched Virtqueues, Low Traps)</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l5_q1">
            <div class="quiz-q-text">What is the maximum number of memory lookups required during a single TLB miss in a 64-bit guest OS with hardware Extended Page Tables (EPT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q1', 0)">A) 24 memory lookups: $(4+1) \times (4+1) - 1 = 24$</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q1', 1)">B) Only 1 memory lookup</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q1', 2)">C) 1,000,000 lookups</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q1', 3)">D) Zero lookups</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l5_q2">
            <div class="quiz-q-text">How does the para-virtualized <code>virtio</code> framework achieve dramatically higher I/O performance than emulated hardware devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q2', 0)">A) By replacing trap-heavy hardware register emulation with shared-memory ring buffers called Virtqueues between guest and host</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q2', 1)">B) By running network cables inside the CPU socket</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q2', 2)">C) By converting all data into analog audio signals</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q2', 3)">D) By deleting all data packets that contain errors</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l5_q3">
            <div class="quiz-q-text">What technology enables a single physical PCIe network adapter to present itself as multiple independent virtual PCIe devices directly to guest VMs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q3', 0)">A) SR-IOV (Single Root I/O Virtualization)</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q3', 1)">B) VGA Graphics Card Splitter</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q3', 2)">C) USB Hub</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l5_q3', 3)">D) IDE Ribbon Cable</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Hardware Virtualization & Para-Virtual I/O</h4>
            <p>Conferred for advanced mastery of Extended Page Tables (EPT/NPT) two-dimensional page walks, virtio shared-memory queues, and SR-IOV device passthrough.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: OCI RUNTIMES, MICROVMS & CONFIDENTIAL COMPUTING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">OCI Runtimes, MicroVMs & Confidential Computing</div>
            <div class="level-subtitle">Investigate Open Container Initiative (OCI runc/crun), MicroVMs (Firecracker, Cloud-Hypervisor), and Confidential Computing (AMD SEV-SNP, Intel TDX).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Container Runtimes & The OCI Specification</h3>
                <p>Container orchestration engines like Kubernetes do not launch containers directly; they interact through standardized abstraction layers defined by the Open Container Initiative (OCI). Runtimes are divided into High-Level Runtimes (containerd, CRI-O) and Low-Level Runtimes (<code>runc</code>, <code>crun</code>).</p>
                <p>High-level runtimes pull container images from registries, unpack root filesystems, and configure networking. Low-level runtimes take an OCI <code>config.json</code> bundle and execute the Linux syscalls (<code>clone</code>, <code>unshare</code>, <code>pivot_root</code>, <code>cgroups</code>) to instantiate the container process. Lightweight implementations like <code>crun</code> (written in C) execute in 1.5 milliseconds compared to Go-based <code>runc</code>.</p>
                <ul>
                    <li><strong>OCI Runtime Spec:</strong> Standard JSON specification defining mounts, environment variables, namespaces, and cgroup limits.</li><li><strong>CRI (Container Runtime Interface):</strong> Kubernetes gRPC interface mediating pod lifecycle commands to containerd/CRI-O.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kubelet} \xrightarrow{\text{CRI gRPC}} \text{containerd} \xrightarrow{\text{shim}} \text{runc} \longrightarrow \text{Linux Kernel Sandbox}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>MicroVMs: Firecracker & Cloud-Hypervisor</h3>
                <p>While containers offer unbeatable density, they share the host kernel: a single kernel zero-day exploit can compromise the entire multi-tenant host. Conversely, standard VMs running QEMU carry bloated legacy device emulation (floppy drives, PCI buses, ACPI tables).</p>
                <p>MicroVMs (such as AWS Firecracker and Cloud-Hypervisor) represent the convergence of VMs and containers. Built using the Linux KVM API in memory-safe Rust, MicroVMs strip away all unneeded emulated hardware, retaining only minimal virtio-net, virtio-block, and a serial console. MicroVMs boot in under 5 milliseconds with less than 5MB memory overhead, providing hardware-isolated serverless computing (e.g., AWS Lambda).</p>
                <ul>
                    <li><strong>Sub-5ms Boot:</strong> Launches a complete Linux kernel and userspace in milliseconds directly on KVM.</li><li><strong>Memory-Safe Rust:</strong> Eliminates hypervisor buffer overflow vulnerabilities in the VMM attack surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{boot\_MicroVM}} < 5 \text{ ms}, \quad M_{\text{idle}} < 5 \text{ MiB} \quad (\text{Serverless Density with Hardware VM Isolation})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Confidential Virtual Machines (AMD SEV-SNP & Intel TDX)</h3>
                <p>In public clouds, customers traditionally must trust the cloud provider's administrators and hypervisor software. Confidential Computing fundamentally changes this trust model: it protects data in use by hardware-encrypting VM memory and registers.</p>
                <p>Technologies like AMD SEV-SNP (Secure Encrypted Virtualization-Secure Nested Paging) and Intel TDX (Trust Domain Extensions) integrate AES encryption engines directly inside the CPU memory controller. Each Confidential VM is encrypted with a unique silicon key unknown even to the host hypervisor. Cryptographic Remote Attestation allows the guest to verify hardware authenticity before injecting secrets.</p>
                <ul>
                    <li><strong>Memory Controller Encryption:</strong> Hardware AES engines encrypt RAM on-the-fly; hypervisor reading VM memory sees random ciphertext.</li><li><strong>Cryptographic Remote Attestation:</strong> Silicon-signed attestation quotes verifying hypervisor has not tampered with guest code.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RAM}_{\text{Physical}} = \text{AES-XTS}_{\text{SiliconKey}}(\text{GuestMemoryPage})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">MicroVM vs Confidential Computing Security-Performance Profiler</div>
            <div class="lab-subtitle">Simulate workload execution boundaries and compare boot overhead and hardware memory encryption latency across OCI, MicroVMs, and Intel TDX.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Isolation Technology (1=OCI Container runc, 2=Firecracker MicroVM, 3=Intel TDX Confidential VM)</span><span class="ctrl-val" id="virtualizationcontainers_l6_c1_val">2 tech</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l6_c1" min="1" max="3" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l6_c1_val').innerText = this.value + ' tech'; updateLab_virtualizationcontainers_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Host Threat Model</span><span class="ctrl-val" id="virtualizationcontainers_l6_c2_val">2 threat</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('virtualizationcontainers_l6_c2_val').innerText = this.value + ' threat'; updateLab_virtualizationcontainers_6();">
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
                <div class="ro-label">Isolation Boundary Enforced</div>
                <div class="ro-val" id="virtualizationcontainers_l6_r1">Hardware KVM Silicon Boundary (Separate Kernel)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boot Time & Security Defense</div>
                <div class="ro-val" id="virtualizationcontainers_l6_r2">4.5 ms Boot (Kernel Exploit Immune)</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l6_q1">
            <div class="quiz-q-text">What role does an OCI low-level runtime like <code>runc</code> or <code>crun</code> play in container execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q1', 0)">A) It parses the OCI bundle specification and makes the low-level Linux syscalls (clone, unshare, pivot_root) to create the container</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q1', 1)">B) It downloads container images from public websites</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q1', 2)">C) It builds HTML files for web browsers</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q1', 3)">D) It acts as a network router for the datacenter</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l6_q2">
            <div class="quiz-q-text">How does an AWS Firecracker MicroVM achieve 5ms boot times compared to traditional QEMU virtual machines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q2', 0)">A) By stripping out legacy PCI, BIOS, and ACPI emulation, booting a minimal guest kernel directly on KVM with minimal virtio devices in Rust</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q2', 1)">B) By running without any RAM memory</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q2', 2)">C) By disabling all CPU security privileges</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q2', 3)">D) By compressing the entire operating system into a single byte</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l6_q3">
            <div class="quiz-q-text">In Confidential Computing (AMD SEV-SNP, Intel TDX), what protects guest VM memory against an untrusted or compromised host hypervisor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q3', 0)">A) Hardware AES memory encryption inside the CPU memory controller using silicon keys inaccessible to the hypervisor</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q3', 1)">B) A software password typed by the system administrator</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q3', 2)">C) Disconnecting the physical server from the internet</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l6_q3', 3)">D) Running the server in an underground bunker</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Cloud Hypervisor Systems & Confidential Computing</h4>
            <p>Conferred for doctoral research mastery in OCI container runtimes, minimalist Rust-based MicroVM hypervisors, and hardware-encrypted Confidential Computing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS MULTI-TENANT HYPERVISORS & GLOBAL FABRICS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Multi-Tenant Hypervisors & Global Fabrics</div>
            <div class="level-subtitle">Architect autonomous self-optimizing hypervisors, live migration with sub-millisecond blackout, memory deduplication (KSM), and global container fabrics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Zero-Downtime Live VM Migration Mechanics</h3>
                <p>Live Migration enables moving an actively executing virtual machine from one physical host to another across a network with near-zero service interruption. The primary technique is Pre-Copy Live Migration: while the guest continues running on the source host, the hypervisor transfers memory pages across the network to the destination host in iterative rounds.</p>
                <p>During each round, the guest continues modifying memory; the hypervisor uses hardware EPT dirty-page tracking to identify newly 'dirtied' pages. When the dirty rate converges and the remaining uncopied memory is small enough, the hypervisor pauses the guest, transfers CPU register states and the final dirty pages, and resumes execution on the target host with a blackout time under 5 milliseconds.</p>
                <ul>
                    <li><strong>Dirty Convergence Condition:</strong> Live migration converges only if network bandwidth exceeds the guest memory dirtying rate: $R_{\text{transfer}} &gt; R_{\text{dirty}}$.</li><li><strong>Post-Copy Fallback:</strong> Swapping VM execution immediately to destination host and fetching missing memory pages on demand across the network.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{blackout}} = \frac{M_{\text{final\_dirty}}}{B_{\text{network}}} \le 5\text{ ms} \quad (\text{Sub-5ms Service Interruption})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Kernel Samepage Merging (KSM) & Deduplication</h3>
                <p>In high-density virtualization and container environments, hundreds of VMs or microservices often run identical operating systems, kernel libraries, or base images. Large portions of their physical memory contain bit-for-bit duplicate data.</p>
                <p>Kernel Samepage Merging (KSM) is a Linux kernel daemon that scans physical memory pages, identifies identical memory contents, and merges duplicate pages into a single physical page marked Copy-on-Write (CoW). If any VM attempts to write to the merged page, the MMU triggers a page fault, duplicating the page on the fly. KSM routinely frees 30% to 50% of host physical RAM.</p>
                <ul>
                    <li><strong>Memory Overcommit:</strong> Allows total virtual memory assigned to guests to exceed physical hardware RAM capacity safely.</li><li><strong>CoW Split on Write:</strong> Automatic page fault transparently allocates a private copy upon modification without guest awareness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RAM}_{\text{Saved}} = \sum_{p \in \text{DuplicatePages}} \text{Size}(p) \times (\text{Ref}(p) - 1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Hypervisors & Global Workload Fabrics</h3>
                <p>At planetary scale, managing millions of co-located containers, microVMs, and confidential enclaves exceeds human operational capability. Next-generation autonomous hypervisors integrate closed-loop reinforcement learning and in-kernel eBPF telemetry.</p>
                <p>The autonomous hypervisor continuously monitors memory access heatmaps, CPU cache thrashing, and cross-NUMA interconnect congestion. It dynamically predicts workload bursts, migrates hot memory pages between NUMA nodes, autonomously triggers live migrations before thermal or power throttling events occur, and reshapes container security boundaries dynamically.</p>
                <ul>
                    <li><strong>Autonomous NUMA Balancing:</strong> Dynamically binding vCPUs and memory pages to minimize cross-socket interconnect latency.</li><li><strong>Fellow Honors:</strong> Conferred for foundational architectural contributions to global workload fabrics, zero-downtime live migration, and autonomous hypervisor systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathcal{P}} \left( \sum_{i=1}^{N} \text{Latency}(v_i) + \lambda \sum_{j=1}^{M} \text{Energy}(H_j) \right) \quad (\text{Autonomous Fabric Optimization})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">VM Live Migration & Dirty Page Rate Convergence Lab</div>
            <div class="lab-subtitle">Simulate iterative pre-copy live migration and observe convergence behavior under varying guest memory dirtying rates and network interconnect bandwidths.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Guest Memory Dirty Rate</span><span class="ctrl-val" id="virtualizationcontainers_l7_c1_val">100 MB/s</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l7_c1" min="20" max="800" step="20" value="100" oninput="document.getElementById('virtualizationcontainers_l7_c1_val').innerText = this.value + ' MB/s'; updateLab_virtualizationcontainers_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Migration Link Bandwidth</span><span class="ctrl-val" id="virtualizationcontainers_l7_c2_val">10 Gbps</span></div>
                    <input type="range" class="ctrl-slider" id="virtualizationcontainers_l7_c2" min="1" max="40" step="1" value="10" oninput="document.getElementById('virtualizationcontainers_l7_c2_val').innerText = this.value + ' Gbps'; updateLab_virtualizationcontainers_7();">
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
                <div class="ro-label">Live Migration Convergence</div>
                <div class="ro-val" id="virtualizationcontainers_l7_r1">CONVERGED: Pre-Copy Successfully Iterated</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Final Switchover Blackout Time</div>
                <div class="ro-val" id="virtualizationcontainers_l7_r2">3.8 ms (Zero User-Perceived Downtime)</div>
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
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l7_q1">
            <div class="quiz-q-text">Under what condition will iterative pre-copy live VM migration fail to converge without entering an emergency post-copy or guest throttle phase?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q1', 0)">A) When the guest VM's rate of dirtying memory pages exceeds the hypervisor's network transmission bandwidth</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q1', 1)">B) When the computer is connected to a Gigabit switch</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q1', 2)">C) When the guest VM is running Linux</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q1', 3)">D) When the CPU fan speed decreases</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l7_q2">
            <div class="quiz-q-text">How does Kernel Samepage Merging (KSM) save physical host memory in high-density virtualization environments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q2', 0)">A) By scanning host physical memory for duplicate pages across VMs and merging them into a single Copy-on-Write (CoW) shared page</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q2', 1)">B) By deleting every second memory page automatically</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q2', 2)">C) By moving all memory contents into swap files on magnetic tape</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q2', 3)">D) By reducing memory clock frequencies</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-virtualizationcontainers_l7_q3">
            <div class="quiz-q-text">What is the primary mechanism of post-copy live migration compared to pre-copy migration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q3', 0)">A) The VM is immediately paused on source and resumed on destination with minimal state, and memory pages are fetched over the network on-demand as page faults occur</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q3', 1)">B) All memory is written to disk and mailed physically to the datacenter</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q3', 2)">C) The VM is terminated and restarted from a blank operating system</button>                <button class="quiz-option" onclick="checkQuiz('virtualizationcontainers_l7_q3', 3)">D) The network switch retransmits all packets backwards</button>
            </div>
            <div class="quiz-explanation" id="exp-virtualizationcontainers_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Virtualization and Container Systems Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to global workload fabrics, zero-downtime live migration algorithms, and autonomous hypervisor architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsvcont7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Hypervisor & MicroVM Architect</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-VCONT-L1-00000000-VERIFIED</div>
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
    "virtualizationcontainers_l1_q1": {
        "correct": 0,
        "exp": "VMs run an independent guest OS kernel over virtualized hardware; containers share the host kernel and isolate processes using namespaces and cgroups."
    },
    "virtualizationcontainers_l1_q2": {
        "correct": 0,
        "exp": "Container startup simply creates a new set of kernel namespaces for an existing running kernel, bypassing BIOS, bootloaders, and kernel initialization."
    },
    "virtualizationcontainers_l1_q3": {
        "correct": 0,
        "exp": "Container engines stack immutable read-only image layers; running containers share these base layers and only write deltas to a thin CoW upper layer."
    },
    "virtualizationcontainers_l2_q1": {
        "correct": 0,
        "exp": "Type-1 hypervisors (e.g., ESXi, KVM, Xen) sit directly on raw silicon, managing hardware resources without host OS mediation."
    },
    "virtualizationcontainers_l2_q2": {
        "correct": 0,
        "exp": "Popek-Goldberg requires sensitive instructions to trap. In classic x86, 17 sensitive instructions failed silently instead of trapping in unprivileged rings."
    },
    "virtualizationcontainers_l2_q3": {
        "correct": 0,
        "exp": "A VM-Exit traps execution from the non-root guest environment into the root hypervisor mode, recording the exit reason in the VMCS."
    },
    "virtualizationcontainers_l3_q1": {
        "correct": 0,
        "exp": "clone() accepts CLONE_NEW* flags instructing the kernel to instantiate new namespace instances for the child process."
    },
    "virtualizationcontainers_l3_q2": {
        "correct": 0,
        "exp": "User namespaces map container root (UID 0) to unprivileged host UIDs (e.g. 100001); if a container escapes, it possesses no host privileges."
    },
    "virtualizationcontainers_l3_q3": {
        "correct": 0,
        "exp": "A veth pair creates two connected virtual interfaces: one end is moved into the container network namespace, while the other connects to the host bridge."
    },
    "virtualizationcontainers_l4_q1": {
        "correct": 0,
        "exp": "cgroups v2 unifies all controllers into a single tree hierarchy, eliminating lock inversion and mismatched controller topologies."
    },
    "virtualizationcontainers_l4_q2": {
        "correct": 0,
        "exp": "When CFS quota is spent, the kernel suspends container threads until the period resets, preventing excessive CPU consumption."
    },
    "virtualizationcontainers_l4_q3": {
        "correct": 0,
        "exp": "Since lower image layers are immutable, deleting a lower file causes OverlayFS to create a whiteout device node in the upperdir."
    },
    "virtualizationcontainers_l5_q1": {
        "correct": 0,
        "exp": "For each of the 4 guest page table levels plus the final data page, the hardware walks 4 EPT levels, yielding 24 total memory references."
    },
    "virtualizationcontainers_l5_q2": {
        "correct": 0,
        "exp": "virtio uses shared-memory circular queues (Virtqueues) allowing guest and host to batch and exchange descriptors with minimal VM-Exits."
    },
    "virtualizationcontainers_l5_q3": {
        "correct": 0,
        "exp": "SR-IOV allows a PCIe physical function (PF) to instantiate dozens of lightweight virtual functions (VFs) mapped straight into guest VMs."
    },
    "virtualizationcontainers_l6_q1": {
        "correct": 0,
        "exp": "Low-level OCI runtimes take an unpacked rootfs and config.json specification, configuring namespaces and cgroups to execute the container."
    },
    "virtualizationcontainers_l6_q2": {
        "correct": 0,
        "exp": "Firecracker eliminates legacy hardware emulation (floppy, IDE, ACPI), running minimalist virtio devices on KVM with extreme launch speed."
    },
    "virtualizationcontainers_l6_q3": {
        "correct": 0,
        "exp": "Hardware memory encryption units inside the CPU silicon encrypt guest RAM transparently; the hypervisor reading guest memory sees only ciphertext."
    },
    "virtualizationcontainers_l7_q1": {
        "correct": 0,
        "exp": "Pre-copy live migration requires the network transfer rate to exceed the memory dirtying rate so each successive round copies fewer pages until convergence."
    },
    "virtualizationcontainers_l7_q2": {
        "correct": 0,
        "exp": "KSM scans memory for identical page contents and merges them into a single read-only page with CoW enabled, freeing duplicate physical RAM."
    },
    "virtualizationcontainers_l7_q3": {
        "correct": 0,
        "exp": "Post-copy switches execution to the destination host almost immediately, demand-faulting missing memory pages across the network on the fly."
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
        "title": "Virtualization and Container Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of workload isolation principles, VM vs container architectural trade-offs, and image layering mechanics."
    },
    "2": {
        "title": "Junior Virtualization & Hypervisor Technician Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in Type-1 vs Type-2 hypervisors, Popek-Goldberg virtualization criteria, and Intel VT-x VMCS hardware architectures."
    },
    "3": {
        "title": "Certified Container Namespaces & Isolation Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of Linux namespaces architecture (PID, NET, MNT, USER), unshare/clone syscall mechanics, and rootless container security."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Container Systems & Resource Management",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of Linux cgroups v1/v2 unified hierarchies, CFS CPU bandwidth throttling, and OverlayFS storage union mechanics."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Hardware Virtualization & Para-Virtual I/O",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of Extended Page Tables (EPT/NPT) two-dimensional page walks, virtio shared-memory queues, and SR-IOV device passthrough."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Cloud Hypervisor Systems & Confidential Computing",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research mastery in OCI container runtimes, minimalist Rust-based MicroVM hypervisors, and hardware-encrypted Confidential Computing."
    },
    "7": {
        "title": "Virtualization and Container Systems Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to global workload fabrics, zero-downtime live migration algorithms, and autonomous hypervisor architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsvcont' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-VCONT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_virtualizationcontainers_1() {

                    var count = parseFloat(document.getElementById('virtualizationcontainers_l1_c1').value);
                    var type = parseInt(document.getElementById('virtualizationcontainers_l1_c2').value, 10);
                    if (type === 1) {
                        var ram = (count * 2.5).toFixed(1);
                        var boot = (count * 0.8).toFixed(1);
                        document.getElementById('virtualizationcontainers_l1_r1').innerText = ram + ' GB (Heavy Guest OS Kernels)';
                        document.getElementById('virtualizationcontainers_l1_r2').innerText = boot + ' Seconds (Sequential OS Boots)';
                    } else {
                        var ram = (count * 0.04).toFixed(1);
                        var boot = (count * 0.015).toFixed(1);
                        document.getElementById('virtualizationcontainers_l1_r1').innerText = ram + ' GB (Shared Host Kernel)';
                        document.getElementById('virtualizationcontainers_l1_r2').innerText = boot + ' Seconds (Parallel Millisecond Inceptions)';
                    }
                
}
function updateLab_virtualizationcontainers_2() {

                    var rate = parseFloat(document.getElementById('virtualizationcontainers_l2_c1').value);
                    var mode = parseInt(document.getElementById('virtualizationcontainers_l2_c2').value, 10);
                    if (mode === 1) {
                        var overhead = ((rate * 0.000012) * 100).toFixed(1);
                        if (overhead > 45) overhead = 45.0;
                        var perf = (100 - overhead).toFixed(1);
                        document.getElementById('virtualizationcontainers_l2_r1').innerText = overhead + '% (Heavy Software Translation)';
                        document.getElementById('virtualizationcontainers_l2_r2').innerText = perf + '% Effective Speed';
                    } else {
                        var overhead = ((rate * 0.0000018) * 100).toFixed(1);
                        var perf = (100 - overhead).toFixed(1);
                        document.getElementById('virtualizationcontainers_l2_r1').innerText = overhead + '% (Silicon VMCS Context Switch)';
                        document.getElementById('virtualizationcontainers_l2_r2').innerText = perf + '% (Near-Native Silicon Speed)';
                    }
                
}
function updateLab_virtualizationcontainers_3() {

                    var iso = parseInt(document.getElementById('virtualizationcontainers_l3_c1').value, 10);
                    var att = parseInt(document.getElementById('virtualizationcontainers_l3_c2').value, 10);
                    if (iso === 1) {
                        if (att === 2) {
                            document.getElementById('virtualizationcontainers_l3_r1').innerText = 'COMPROMISED: Host Root Overwritten!';
                            document.getElementById('virtualizationcontainers_l3_r2').innerText = 'UID 0 (Full Host Superuser Access)';
                        } else {
                            document.getElementById('virtualizationcontainers_l3_r1').innerText = 'EXPOSED: Process Shares Host Network & PIDs';
                            document.getElementById('virtualizationcontainers_l3_r2').innerText = 'UID 0 (Host Ambient Authority)';
                        }
                    } else {
                        if (att === 2) {
                            document.getElementById('virtualizationcontainers_l3_r1').innerText = 'BLOCKED: EPERM Operation Not Permitted on Host';
                            document.getElementById('virtualizationcontainers_l3_r2').innerText = 'UID 100001 (Unprivileged User Subordinate)';
                        } else {
                            document.getElementById('virtualizationcontainers_l3_r1').innerText = 'ISOLATED: Clean Namespace Sandboxing Active';
                            document.getElementById('virtualizationcontainers_l3_r2').innerText = 'UID 100001 -> Virtual Container UID 0';
                        }
                    }
                
}
function updateLab_virtualizationcontainers_4() {

                    var quota = parseFloat(document.getElementById('virtualizationcontainers_l4_c1').value);
                    var mem = parseFloat(document.getElementById('virtualizationcontainers_l4_c2').value);
                    var cores = (quota / 100).toFixed(2);
                    document.getElementById('virtualizationcontainers_l4_r1').innerText = cores + ' Cores (' + quota + 'ms / 100ms CFS Window)';
                    if (mem > 1024) {
                        document.getElementById('virtualizationcontainers_l4_r2').innerText = 'FATAL OOM-KILL: Process Killed by Kernel (SIGKILL)';
                    } else if (mem > 512) {
                        document.getElementById('virtualizationcontainers_l4_r2').innerText = 'THROTTLED: memory.high Exceeded, Reclaiming Cache';
                    } else {
                        document.getElementById('virtualizationcontainers_l4_r2').innerText = 'NORMAL: Usage Within cgroup Safe Margin';
                    }
                
}
function updateLab_virtualizationcontainers_5() {

                    var mem = parseInt(document.getElementById('virtualizationcontainers_l5_c1').value, 10);
                    var drv = parseInt(document.getElementById('virtualizationcontainers_l5_c2').value, 10);
                    if (mem === 1) {
                        document.getElementById('virtualizationcontainers_l5_r1').innerText = '1-2 Cycles (Silicon L1/L2 TLB Hit)';
                    } else {
                        document.getElementById('virtualizationcontainers_l5_r1').innerText = '24 Memory Bus Lookups (Full 2D EPT Walk)';
                    }
                    if (drv === 1) {
                        document.getElementById('virtualizationcontainers_l5_r2').innerText = '1.2 Gbps (Heavy Trap-and-Emulate VM-Exits)';
                    } else {
                        document.getElementById('virtualizationcontainers_l5_r2').innerText = '9.8 Gbps (Lockless Virtqueue Ring Buffers)';
                    }
                
}
function updateLab_virtualizationcontainers_6() {

                    var tech = parseInt(document.getElementById('virtualizationcontainers_l6_c1').value, 10);
                    var thr = parseInt(document.getElementById('virtualizationcontainers_l6_c2').value, 10);
                    if (tech === 1) {
                        document.getElementById('virtualizationcontainers_l6_r1').innerText = 'Shared Host Kernel (Namespaces & cgroups)';
                        if (thr === 2) {
                            document.getElementById('virtualizationcontainers_l6_r2').innerText = 'VULNERABLE: Host Kernel Zero-Day Breaks Entire Host';
                        } else {
                            document.getElementById('virtualizationcontainers_l6_r2').innerText = '15 ms Boot: Standard Container Sandboxing';
                        }
                    } else if (tech === 2) {
                        document.getElementById('virtualizationcontainers_l6_r1').innerText = 'Hardware KVM MicroVM (Dedicated Guest Kernel)';
                        document.getElementById('virtualizationcontainers_l6_r2').innerText = '4.5 ms Boot: Immune to Host Kernel Exploits';
                    } else {
                        document.getElementById('virtualizationcontainers_l6_r1').innerText = 'Hardware Encrypted Enclave (Intel TDX / AMD SEV)';
                        document.getElementById('virtualizationcontainers_l6_r2').innerText = '120 ms Boot: Hypervisor Blinded (Encrypted Memory)';
                    }
                
}
function updateLab_virtualizationcontainers_7() {

                    var dirtyMb = parseFloat(document.getElementById('virtualizationcontainers_l7_c1').value);
                    var netGb = parseFloat(document.getElementById('virtualizationcontainers_l7_c2').value);
                    var netMb = (netGb * 1000) / 8;
                    if (dirtyMb >= netMb) {
                        document.getElementById('virtualizationcontainers_l7_r1').innerText = 'FAILED TO CONVERGE: Dirty Rate Exceeds Network Link!';
                        document.getElementById('virtualizationcontainers_l7_r2').innerText = 'Infinite Loop or Post-Copy Throttle Required';
                    } else {
                        var totalTime = (16000 / (netMb - dirtyMb)).toFixed(1);
                        var blackout = ((dirtyMb * 0.05) / netMb * 1000).toFixed(1);
                        if (blackout < 2.0) blackout = 2.0;
                        document.getElementById('virtualizationcontainers_l7_r1').innerText = 'CONVERGED: Completed in ' + totalTime + 's Iterative Transfer';
                        document.getElementById('virtualizationcontainers_l7_r2').innerText = blackout + ' ms (Imperceptible Switchover)';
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
    updateLab_virtualizationcontainers_1();
    updateLab_virtualizationcontainers_2();
    updateLab_virtualizationcontainers_3();
    updateLab_virtualizationcontainers_4();
    updateLab_virtualizationcontainers_5();
    updateLab_virtualizationcontainers_6();
    updateLab_virtualizationcontainers_7();
    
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
