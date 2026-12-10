<?php
// CFS Distributed and Cloud Operating Systems
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Distributed and Cloud Operating Systems | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Distributed and Cloud Operating Systems: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass in distributed and cloud-scale operating systems: Remote Procedure Calls (RPC, gRPC), logical time and vector clocks, distributed shared memory, consensus protocols (Paxos, Raft), distributed filesystems (NFS, Ceph, GFS), cluster scheduling (Kubernetes, Borg), distributed locks (Chubby, ZooKeeper, etcd), RDMA fabrics, and planet-scale autonomous cloud operating systems.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/distributedcloudos.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Distributed and Cloud Operating Systems | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass in distributed and cloud-scale operating systems: Remote Procedure Calls (RPC, gRPC), logical time and vector clocks, distributed shared memory, consensus protocols (Paxos, Raft), distributed filesystems (NFS, Ceph, GFS), cluster scheduling (Kubernetes, Borg), distributed locks (Chubby, ZooKeeper, etcd), RDMA fabrics, and planet-scale autonomous cloud operating systems.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/distributedcloudos.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/distributedcloudos.php" style="color: #76b900; font-weight: 700;">Distributed and Cloud Operating Systems <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From RPC & Lamport Clocks to Raft Consensus, Distributed Filesystems, Kubernetes & RDMA Fabrics
    </div>
    <h1>Distributed and Cloud Operating Systems</h1>
    <p>The definitive masterclass in distributed and cloud-scale operating systems: Remote Procedure Calls (RPC, gRPC), logical time and vector clocks, distributed shared memory, consensus protocols (Paxos, Raft), distributed filesystems (NFS, Ceph, GFS), cluster scheduling (Kubernetes, Borg), distributed locks (Chubby, ZooKeeper, etcd), RDMA fabrics, and planet-scale autonomous cloud operating systems.</p>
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

<!-- LEVEL 1: WHAT IS A DISTRIBUTED OPERATING SYSTEM? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is a Distributed Operating System?</div>
            <div class="level-subtitle">Discover how hundreds of independent computers collaborate over a network to act as a single unified supercomputer.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Single-System Image (SSI) Illusion</h3>
                <p>A Distributed Operating System coordinates a collection of independent networked physical computers, presenting them to users and applications as a single unified computing system. This seamless illusion is known as the Single-System Image (SSI).</p>
                <p>In a true distributed OS, an application does not need to know which physical machine is executing its threads or where its data blocks physically reside. Process execution, memory allocation, and filesystem operations appear local, while the distributed kernel handles network messaging, load balancing, and fault tolerance transparently.</p>
                <ul>
                    <li><strong>Location Transparency:</strong> Processes address resources by logical identifier rather than physical IP or node ID.</li><li><strong>SSI Advantage:</strong> Unifies cluster management into a singular operational control plane.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_{i=1}^{N} \text{Node}_i(\text{CPU}_i, \text{RAM}_i, \text{Disk}_i) \equiv \mathcal{U}_{\text{SingleSystemImage}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The 8 Fallacies of Distributed Computing</h3>
                <p>Engineers transitioning from single-node systems to distributed operating systems frequently make flawed assumptions. In 1994, Sun Microsystems fellow L. Peter Deutsch codified the '8 Fallacies of Distributed Computing'.</p>
                <p>The 8 fallacies are: 1. The network is reliable; 2. Latency is zero; 3. Bandwidth is infinite; 4. The network is secure; 5. Topology doesn't change; 6. There is one administrator; 7. Transport cost is zero; and 8. The network is homogeneous. Ignoring these fallacies leads to fragile distributed systems that fail under real-world network jitter and packet loss.</p>
                <ul>
                    <li><strong>Fallacy 1 (Reliability):</strong> Networks drop, duplicate, corrupt, and reorder packets constantly.</li><li><strong>Fallacy 2 (Latency):</strong> Cross-datacenter packets take tens of milliseconds, unlike nanosecond local memory bus access.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{local\_memory}} \approx 100 \text{ ns} \quad \ll \quad T_{\text{datacenter\_RPC}} \approx 0.5 \text{ ms} \quad \ll \quad T_{\text{WAN\_RPC}} \approx 80 \text{ ms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Client-Server vs Peer-to-Peer Models</h3>
                <p>Distributed architectures broadly organize into two topologies: Client-Server and Peer-to-Peer (P2P). The Client-Server model utilizes centralized master nodes coordinating worker clients.</p>
                <p>While Client-Server is conceptually simple, the central master becomes a Single Point of Failure (SPOF) and a throughput bottleneck under high loads. In contrast, Peer-to-Peer architectures distribute responsibilities equally across all participating nodes. Decentralized protocols achieve logarithmic scalability ($O(\log N)$) and survive catastrophic node attrition without downtime.</p>
                <ul>
                    <li><strong>Centralized Bottleneck:</strong> Master node saturated when coordinating tens of thousands of active workers.</li><li><strong>Decentralized Mesh:</strong> Nodes act concurrently as clients and servers, eliminating single points of failure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Scalability: } \text{Throughput}_{\text{P2P}} \propto N \quad \text{vs} \quad \text{Throughput}_{\text{Master}} \le C_{\text{master\_NIC}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Distributed Network Latency & Single-System Image Simulator</div>
            <div class="lab-subtitle">Simulate cluster transaction throughput and evaluate Single Point of Failure exposure across centralized master vs decentralized mesh topologies.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inter-Node Network Latency</span><span class="ctrl-val" id="distributedcloudos_l1_c1_val">5 ms</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l1_c1" min="1" max="100" step="5" value="5" oninput="document.getElementById('distributedcloudos_l1_c1_val').innerText = this.value + ' ms'; updateLab_distributedcloudos_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Coordination Topology (1=Centralized Master, 2=Decentralized P2P Mesh)</span><span class="ctrl-val" id="distributedcloudos_l1_c2_val">2 topology</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l1_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l1_c2_val').innerText = this.value + ' topology'; updateLab_distributedcloudos_1();">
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
                <div class="ro-label">Cluster Transaction Throughput</div>
                <div class="ro-val" id="distributedcloudos_l1_r1">48,500 TPS (Distributed Load Mesh)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Single Point of Failure (SPOF)</div>
                <div class="ro-val" id="distributedcloudos_l1_r2">ZERO SPOF: Fully Partition-Resilient</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l1_q1">
            <div class="quiz-q-text">What is the primary objective of a 'Single-System Image' (SSI) in distributed operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q1', 0)">A) To present a cluster of multiple independent computers to users and applications as if it were a single unified computer</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q1', 1)">B) To display the same desktop wallpaper on all screens in the building</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q1', 2)">C) To convert all files into JPEG images</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q1', 3)">D) To run all programs on a single USB thumb drive</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l1_q2">
            <div class="quiz-q-text">Which of the following is one of the classic 'Fallacies of Distributed Computing' codified by L. Peter Deutsch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q2', 0)">A) Assuming that network latency is zero and the network is 100% reliable</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q2', 1)">B) Assuming that CPUs use electricity</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q2', 2)">C) Assuming that memory is organized into bytes</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q2', 3)">D) Assuming that hard drives spin</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l1_q3">
            <div class="quiz-q-text">What is the primary operational risk of a centralized master architecture in distributed operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q3', 0)">A) The central master represents a Single Point of Failure (SPOF) and can become a throughput bottleneck</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q3', 1)">B) It requires computers to be connected with copper wires</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q3', 2)">C) It prevents the use of computer keyboards</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l1_q3', 3)">D) It forces the system to run in monochrome colors</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Distributed Systems Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of Single-System Image (SSI) abstractions, the 8 fallacies of distributed computing, and P2P vs master architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: REMOTE PROCEDURE CALLS (RPC) & NETWORK FILESYSTEMS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Remote Procedure Calls (RPC) & Network Filesystems</div>
            <div class="level-subtitle">Master inter-node communication via RPC/gRPC, IDLs, serialization, and distributed filesystems (NFS, SMB).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Remote Procedure Calls (RPC) & Protocol Buffers</h3>
                <p>Traditional networking required developers to manually open sockets, construct byte streams, and parse network packets. Remote Procedure Call (RPC, popularized by Birrell and Nelson in 1984) abstracts network communication into regular function invocations.</p>
                <p>In modern frameworks (like Google gRPC), clients invoke a function defined in an Interface Definition Language (IDL) such as Protocol Buffers. A Client Stub marshals (serializes) parameters into a compact binary format and sends them over HTTP/2. The Server Stub unmarshals the packet, invokes the local implementation, and returns the serialized result.</p>
                <ul>
                    <li><strong>Interface Definition Language (IDL):</strong> Language-neutral contract defining service methods and message types.</li><li><strong>Binary Marshalling:</strong> Protobuf serializes data into variable-length varints and tags, achieving 5x to 10x density over JSON.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Result} = \text{ClientStub}(\text{func}, \vec{x}) \xrightarrow{\text{Protobuf over HTTP/2}} \text{ServerStub}(\text{func}, \vec{x})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Serialization Efficiency & Schema Evolution</h3>
                <p>Data transmitted across distributed nodes must be serialized from memory pointers into flat byte arrays. Text formats like JSON or XML require expensive string parsing, floating-point string conversions, and repetitive field names.</p>
                <p>Binary serializers (Protocol Buffers, FlatBuffers, Cap'n Proto) use integer field tags instead of field names. FlatBuffers and Cap'n Proto go further with Zero-Copy Deserialization: data is formatted in memory such that the receiver can read fields directly from the network buffer without executing any memory allocations or decoding passes.</p>
                <ul>
                    <li><strong>Zero-Copy Deserialization:</strong> Eliminates memory allocation by structuring network wire buffers identically to in-memory structs.</li><li><strong>Backward / Forward Compatibility:</strong> Unknown field tags are preserved, allowing independent microservice rolling upgrades.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{parse}}(\text{FlatBuffers}) \approx 0 \text{ ns} \quad \ll \quad T_{\text{parse}}(\text{Protobuf}) \approx 50 \text{ ns} \quad \ll \quad T_{\text{parse}}(\text{JSON}) \approx 650 \text{ ns}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Distributed Filesystems: NFSv4 & SMB3</h3>
                <p>Operating systems must often access remote files as if they resided on local NVMe storage. Network File System (NFS, developed by Sun) and Server Message Block (SMB, Microsoft) provide distributed network filesystem semantics.</p>
                <p>NFSv4 is stateful, supporting compound RPC operations, mandatory file locking, and strong Kerberos security. To maintain usable performance over high-latency networks, clients aggressively cache file data. NFS guarantees 'Close-to-Open Consistency': when client A writes to a file and closes it, client B opening the file subsequently is guaranteed to see A's committed changes.</p>
                <ul>
                    <li><strong>Compound Operations:</strong> Batches lookup, open, read, and close into a single network round-trip.</li><li><strong>Close-to-Open Consistency:</strong> Flushes dirty write caches to the server upon <code>close()</code> and invalidates cached attributes upon <code>open()</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NFS Consistency: } \text{Flush}(\text{dirty\_pages}) \text{ on } \text{close}() \land \text{ValidateAttr}() \text{ on } \text{open}()$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">RPC Serialization & Network Filesystem Latency Lab</div>
            <div class="lab-subtitle">Simulate network throughput and serialization CPU overhead comparing verbose text JSON vs binary Protocol Buffers and FlatBuffers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Serialization Wire Format (1=Text JSON, 2=Binary Protocol Buffers, 3=Zero-Copy FlatBuffers)</span><span class="ctrl-val" id="distributedcloudos_l2_c1_val">2 format</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l2_c1" min="1" max="3" step="1" value="2" oninput="document.getElementById('distributedcloudos_l2_c1_val').innerText = this.value + ' format'; updateLab_distributedcloudos_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>NFS File Caching Mode (1=Synchronous Direct I/O, 2=Close-to-Open Client Cache)</span><span class="ctrl-val" id="distributedcloudos_l2_c2_val">2 cache</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l2_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l2_c2_val').innerText = this.value + ' cache'; updateLab_distributedcloudos_2();">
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
                <div class="ro-label">RPC Serialization & Wire Cost</div>
                <div class="ro-val" id="distributedcloudos_l2_r1">48 Bytes Payload | 12ns Serialization</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective File Read Latency</div>
                <div class="ro-val" id="distributedcloudos_l2_r2">0.15 ms (Client Cache Hit)</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l2_q1">
            <div class="quiz-q-text">What is the primary function of a client 'stub' in a Remote Procedure Call (RPC) framework?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q1', 0)">A) To marshal function arguments into a structured network packet, transmit it to the server, and unmarshal the return value</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q1', 1)">B) To permanently delete unused functions from the source code</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q1', 2)">C) To verify that the computer monitor is turned on</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q1', 3)">D) To convert high-level code into Python scripts</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l2_q2">
            <div class="quiz-q-text">Why do binary serialization frameworks (Protobuf, FlatBuffers) dramatically outperform text JSON in distributed systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q2', 0)">A) They produce significantly smaller wire payloads by using integer field tags instead of strings and require vastly fewer CPU parsing cycles</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q2', 1)">B) They encrypt all data using government-classified algorithms</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q2', 2)">C) They prevent network cables from overheating</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q2', 3)">D) They allow programs to run without memory</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l2_q3">
            <div class="quiz-q-text">What guarantee is provided by 'Close-to-Open' consistency in Network File System (NFS) clients?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q3', 0)">A) When a client modifies and closes a file, any client subsequently opening that file is guaranteed to read those committed updates</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q3', 1)">B) All files are automatically deleted when the user closes their laptop lid</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q3', 2)">C) Files can only be opened once per day</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l2_q3', 3)">D) The network connection is closed immediately after every read</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior Distributed Communication & Storage Certificate</h4>
            <p>Conferred for technical competence in RPC/gRPC frameworks, binary serialization schemas (Protobuf/FlatBuffers), and NFSv4 close-to-open caching semantics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: TIME, CLOCKS & ORDERING IN DISTRIBUTED SYSTEMS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Time, Clocks & Ordering in Distributed Systems</div>
            <div class="level-subtitle">Investigate physical clock skew (NTP, PTP), Lamport Logical Clocks, Vector Clocks, and total event ordering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Physical Clock Skew & Time Protocols (NTP / PTP)</h3>
                <p>Physical quartz crystals vibrate at slightly different frequencies depending on temperature, age, and voltage. Consequently, physical computer clocks continuously drift apart (Clock Drift, typically 1 to 10 ppm).</p>
                <p>The Network Time Protocol (NTP) synchronizes clocks across the internet to within tens of milliseconds using UDP timestamps and round-trip delay calculations. In local datacenters, the Precision Time Protocol (PTP / IEEE 1588) uses hardware timestamping in network interface cards (NICs) to achieve sub-microsecond synchronization ($&lt;1\,\mu\text{s}$). However, physical clocks can never guarantee perfect synchronization.</p>
                <ul>
                    <li><strong>Clock Drift:</strong> Crystal frequency variance causing clocks to drift apart by seconds per month.</li><li><strong>Hardware PTP (IEEE 1588):</strong> NIC-level PHY timestamping eliminating operating system interrupt jitter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NTP Offset: } \theta = \frac{(t_1 - t_0) + (t_2 - t_3)}{2}, \quad \delta = (t_3 - t_0) - (t_2 - t_1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Lamport Logical Clocks & The Happened-Before Relation</h3>
                <p>In 1978, Leslie Lamport published a foundational insight: distributed systems do not need physical time to establish causality; they only need to order events relative to one another. He defined the Happened-Before Relation ($a \to b$).</p>
                <p>A Lamport Logical Clock assigns a monotonically increasing integer $C(e)$ to every event. When process $i$ performs a local action, it increments $C_i = C_i + 1$. When sending a message, it attaches its current clock. When receiving a message with timestamp $C_{\text{msg}}$, the receiver updates its clock to $C_j = \max(C_j, C_{\text{msg}}) + 1$. This guarantees that if $a \to b$, then $C(a) &lt; C(b)$.</p>
                <ul>
                    <li><strong>Happened-Before ($a \to b$):</strong> Event $a$ caused event $b$ through execution sequence or network messaging.</li><li><strong>Partial Order:</strong> Lamport clocks order causal events but cannot determine whether two events are concurrent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lamport Rule: } C_{\text{receiver}} = \max(C_{\text{local}}, C_{\text{message}}) + 1 \implies a \to b \implies C(a) < C(b)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Vector Clocks & Concurrency Detection</h3>
                <p>While Lamport clocks guarantee that $a \to b \implies C(a) &lt; C(b)$, the converse is not true: $C(a) &lt; C(b)$ does NOT imply $a \to b$. Two independent events might have timestamps $C(a)=2$ and $C(b)=3$ while occurring concurrently without causal connection.</p>
                <p>Vector Clocks solve this. Each node maintains a vector of size $N$ (number of processes): $\vec{V} = [v_1, v_2, \dots, v_N]$. Node $i$ increments $V_i[i]$ for local events. When sending a message, it includes its entire vector. Receivers take the element-wise maximum across all components. By comparing vectors, the system mathematically detects whether two events are causally related or concurrent ($V_a \parallel V_b$).</p>
                <ul>
                    <li><strong>Causality Determination:</strong> $a \to b \iff \forall k, V_a[k] \le V_b[k] \land \exists k, V_a[k] &lt; V_b[k]$.</li><li><strong>Concurrent Conflicts:</strong> Detects conflicting updates (e.g. DynamoDB / Git branch forks) requiring application merge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_a \parallel V_b \iff \neg(V_a \le V_b) \land \neg(V_b \le V_a) \quad (\text{Concurrent Conflicting Events})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Lamport Clock vs Vector Clock Causality Simulator</div>
            <div class="lab-subtitle">Simulate distributed message exchanges and observe how vector clocks distinguish between strict causal chains and concurrent conflicting mutations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distributed Event Topology (1=Linear Causal Chain, 2=Concurrent Conflicting Writes)</span><span class="ctrl-val" id="distributedcloudos_l3_c1_val">2 pattern</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l3_c1_val').innerText = this.value + ' pattern'; updateLab_distributedcloudos_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Synchronization Mechanism (1=Scalar Lamport Clock, 2=Full Vector Clock Engine)</span><span class="ctrl-val" id="distributedcloudos_l3_c2_val">2 clock</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l3_c2_val').innerText = this.value + ' clock'; updateLab_distributedcloudos_3();">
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
                <div class="ro-label">Causal Ordering Relationship</div>
                <div class="ro-val" id="distributedcloudos_l3_r1">CONCURRENT: V1 || V2 (Conflict Detected)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conflict Resolution Action</div>
                <div class="ro-val" id="distributedcloudos_l3_r2">MERGE REQUIRED: Both Branches Preserved</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l3_q1">
            <div class="quiz-q-text">Why cannot distributed systems rely solely on physical hardware clocks to order events across multiple servers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q1', 0)">A) Physical quartz clocks drift due to temperature and aging, and network latency jitter makes perfect physical synchronization impossible</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q1', 1)">B) Physical clocks stop ticking when disconnected from the internet</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q1', 2)">C) Computer clocks can only count up to 60 minutes</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q1', 3)">D) CPUs do not have internal oscillators</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l3_q2">
            <div class="quiz-q-text">How does a Lamport Logical Clock update its integer counter upon receiving a message from another process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q2', 0)">A) It sets its clock to $\max(\text{local\_clock}, \text{message\_timestamp}) + 1$</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q2', 1)">B) It resets its clock to zero</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q2', 2)">C) It multiplies its current clock by 2</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q2', 3)">D) It adds the sender's IP address to the clock</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l3_q3">
            <div class="quiz-q-text">What unique capability do Vector Clocks provide that scalar Lamport Clocks cannot?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q3', 0)">A) Vector clocks can determine whether two events are causally ordered or occurred concurrently without mutual knowledge</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q3', 1)">B) Vector clocks can predict the future</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q3', 2)">C) Vector clocks require zero bytes of memory</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l3_q3', 3)">D) Vector clocks run on analog watches</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified Distributed Time & Ordering Specialist</h4>
            <p>Conferred for mastery of physical clock drift (NTP/PTP), Lamport Logical Clocks, and Vector Clock concurrency detection mathematics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CONSENSUS ALGORITHMS (PAXOS, RAFT) & DISTRIBUTED STATE -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Consensus Algorithms (Paxos, Raft) & Distributed State</div>
            <div class="level-subtitle">Master the CAP theorem, State Machine Replication (SMR), and the Raft consensus protocol (Leader Election, Log Replication).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The CAP Theorem & State Machine Replication (SMR)</h3>
                <p>Eric Brewer's CAP Theorem states that in any asynchronous network subject to partitions ($P$), a distributed data store can guarantee at most two of three properties: Consistency ($C$, every read receives the latest write), Availability ($A$, every non-failing node returns a response), and Partition Tolerance ($P$).</p>
                <p>Because physical network partitions are unavoidable, systems must choose between CP (favoring correctness over uptime) and AP (favoring availability over stale reads). To maintain strongly consistent CP state, distributed systems use State Machine Replication (SMR): multiple identical deterministic state machines execute an identical sequence of log commands, guaranteeing identical outputs.</p>
                <ul>
                    <li><strong>CAP Trade-Off:</strong> Under network partitions, a system must reject writes (CP) or accept writes risking split-brain (AP).</li><li><strong>State Machine Replication:</strong> Deterministic transitions driven by a consensus-replicated linear log.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SMR Principle: } S_{t+1} = \text{Transition}(S_t, \text{LogEntry}_t) \implies \forall \text{Nodes}, S_t^{(i)} \equiv S_t^{(j)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Raft Consensus Protocol</h3>
                <p>For decades, Paxos was the standard consensus protocol, but its subtle invariants made it notoriously difficult to understand and implement. In 2014, Ongaro and Ousterhout developed Raft, designed explicitly for understandability.</p>
                <p>Raft decomposes consensus into three independent sub-problems: 1. Leader Election: nodes begin as Followers; if a follower's randomized heartbeat timer expires, it becomes a Candidate and requests votes. Winning a strict majority ($\lfloor N/2 \rfloor + 1$) elects it Leader for that Term. 2. Log Replication: the leader receives client commands, appends them to its log, and broadcasts <code>AppendEntries</code> RPCs. 3. Safety: once an entry is stored on a majority of nodes, it is committed.</p>
                <ul>
                    <li><strong>Strict Majority Quorum:</strong> Any two majorities overlap in at least one node: $(\lfloor N/2 \rfloor + 1) + (\lfloor N/2 \rfloor + 1) &gt; N$.</li><li><strong>Randomized Election Timers:</strong> Prevents split-vote ties by staggering election timeouts (150ms to 300ms).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Quorum Size: } Q = \left\lfloor \frac{N}{2} \right\rfloor + 1 \implies \text{Tolerates } f = \left\lfloor \frac{N - 1}{2} \right\rfloor \text{ Failures}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Distributed Key-Value Stores: etcd & ZooKeeper</h3>
                <p>Distributed operating systems (like Kubernetes) rely on consensus backends to store global cluster state. <code>etcd</code> (built on Raft) and Apache ZooKeeper (built on ZAB, a Paxos variant) provide strongly consistent, distributed key-value stores.</p>
                <p>These engines provide primitive primitives: Atomic Compare-and-Swap (CAS), Ephemeral Nodes (keys that automatically expire if a client's heartbeat stops), Distributed Mutex Locks, and Watch Triggers. When a cluster configuration changes in <code>etcd</code>, thousands of distributed agents receive immediate streaming notifications over gRPC.</p>
                <ul>
                    <li><strong>Distributed Mutex:</strong> Acquiring exclusive locks across thousands of independent servers via sequential ephemeral keys.</li><li><strong>Watch Streams:</strong> Push-based gRPC event streaming notifying controllers of state changes instantly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Compare-And-Swap: } \text{CAS}(\text{key}, \text{expected\_ver}, \text{new\_val}) \longrightarrow \{\text{SUCCESS}, \text{RETRY}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Raft Leader Election & Network Partition Simulator</div>
            <div class="lab-subtitle">Simulate Raft cluster consensus under network partitions and observe how strict majority quorums prevent split-brain inconsistencies.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Network Connectivity (1=Healthy 5-Node Quorum, 2=Network Partition: 3 Nodes vs 2 Nodes)</span><span class="ctrl-val" id="distributedcloudos_l4_c1_val">2 partition</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l4_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l4_c1_val').innerText = this.value + ' partition'; updateLab_distributedcloudos_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Client Write Target Partition</span><span class="ctrl-val" id="distributedcloudos_l4_c2_val">1 target</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l4_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('distributedcloudos_l4_c2_val').innerText = this.value + ' target'; updateLab_distributedcloudos_4();">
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
                <div class="ro-label">Raft Quorum Consensus Status</div>
                <div class="ro-val" id="distributedcloudos_l4_r1">MAJORITY QUORUM (3/5 Nodes Present)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Client Write Commitment</div>
                <div class="ro-val" id="distributedcloudos_l4_r2">COMMITTED: Log Appended to Majority</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l4_q1">
            <div class="quiz-q-text">According to the CAP theorem, what fundamental trade-off must a distributed system make when a network partition occurs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q1', 0)">A) It must choose between Consistency (all nodes see the exact same data) and Availability (every request receives a response)</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q1', 1)">B) It must choose between speed and color resolution</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q1', 2)">C) It must decide whether to use USB or HDMI</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q1', 3)">D) It must format all attached hard drives</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l4_q2">
            <div class="quiz-q-text">In the Raft consensus protocol, how does a candidate node successfully win an election to become cluster leader?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q2', 0)">A) By receiving affirmative votes from a strict majority ($\lfloor N/2 \rfloor + 1$) of nodes in the cluster for that election term</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q2', 1)">B) By having the highest CPU clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q2', 2)">C) By being the first computer powered on in the morning</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q2', 3)">D) By randomly guessing a 4-digit PIN code</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l4_q3">
            <div class="quiz-q-text">Why does Kubernetes use <code>etcd</code> rather than a standard SQL database for cluster configuration state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q3', 0)">A) Because <code>etcd</code> uses the Raft consensus algorithm to guarantee strongly consistent, fault-tolerant state machine replication across masters</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q3', 1)">B) Because SQL databases cannot store text strings</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q3', 2)">C) Because <code>etcd</code> is written in raw machine binary</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l4_q3', 3)">D) Because <code>etcd</code> does not require any RAM memory</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Distributed Consensus & State Machine Replication</h4>
            <p>Conferred for technical mastery of the CAP theorem, State Machine Replication (SMR), Raft leader election, and etcd distributed coordination.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CLOUD CLUSTER OPERATING SYSTEMS: BORG & KUBERNETES -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Cloud Cluster Operating Systems: Borg & Kubernetes</div>
            <div class="level-subtitle">Analyze cluster-scale resource management, declarative reconciliation loops, CNI networking, and CSI storage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>From Single Machines to Data Center Operating Systems</h3>
                <p>In modern cloud computing, treating physical servers as individual pets to be configured manually is obsolete. Hyperscale datacenters deploy Cluster Operating Systems (such as Google Borg and open-source Kubernetes) that manage tens of thousands of servers as a single shared pool.</p>
                <p>The cluster OS decouples applications from physical hardware. The Control Plane consists of the API Server (REST interface), the Cluster Store (etcd), the Controller Manager (state machine supervisor), and the Scheduler. Worker nodes run a local node agent (<code>kubelet</code>) that talks to the container runtime (CRI) to spawn sandboxed pods.</p>
                <ul>
                    <li><strong>Control Plane vs Data Plane:</strong> Control plane manages global intent; worker nodes execute workloads in pods.</li><li><strong>Kubelet Node Supervisor:</strong> Watches local container health, mounts volumes, and enforces cgroup constraints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DatacenterOS} = \text{ControlPlane}(\text{API}, \text{Scheduler}, \text{etcd}) + \sum_{i=1}^{M} \text{Node}(\text{Kubelet}, \text{CRI}, \text{CNI})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Declarative State & The Reconciliation Loop</h3>
                <p>Traditional system administration was Imperative: running sequences of commands ('start container', 'open port 80'). If an imperative command fails mid-execution, the system is left in an unknown, broken state.</p>
                <p>Modern cloud operating systems are strictly Declarative. Users submit a desired state specification in YAML/JSON (e.g., 'maintain 3 running replicas of nginx'). The cluster controller runs a continuous Reconciliation Loop: it reads the desired state from etcd, queries the actual state from nodes, calculates the difference (delta), and applies corrective actions until reality matches intent.</p>
                <ul>
                    <li><strong>Reconciliation Equation:</strong> $\text{Action} = \text{DesiredState} - \text{ActualState}$. Runs continuously every few seconds.</li><li><strong>Self-Healing:</strong> If a physical worker server dies, the controller automatically schedules replacement pods on surviving nodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reconciliation: } \Delta = S_{\text{desired}} - S_{\text{actual}} \implies \text{Execute}(\text{CorrectiveMutations}(\Delta))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Cluster Networking (CNI) & Storage (CSI)</h3>
                <p>A datacenter OS requires modular networking and persistent storage abstractions. The Container Network Interface (CNI) standardizes cluster networking. Under the Kubernetes networking model, every Pod receives a unique, routable IP address and can communicate with all other pods across the cluster without Network Address Translation (NAT).</p>
                <p>CNI plugins implement this via Overlay Networks (VXLAN, Geneve) or routed BGP networks (Project Calico). The Container Storage Interface (CSI) abstracts persistent storage. CSI drivers dynamically provision, format, and attach block volumes (Ceph RBD, AWS EBS, NFS) into container namespaces transparently.</p>
                <ul>
                    <li><strong>IP-per-Pod Model:</strong> Simplifies application port allocation; every pod acts like a standalone physical host.</li><li><strong>CSI Volume Lifecycle:</strong> ControllerPublish (attach disk to node) followed by NodeStage and NodePublish (mount into pod).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Overlay Packet: } [\text{Outer IP} \mid \text{UDP} \mid \text{VXLAN Header} \mid \text{Inner Container IP} \mid \text{Payload}]$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Kubernetes Reconciliation Loop & Cluster Resiliency Lab</div>
            <div class="lab-subtitle">Simulate declarative pod reconciliation loops and observe autonomous self-healing when worker nodes suffer hardware failure.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Desired Pod Replica Count</span><span class="ctrl-val" id="distributedcloudos_l5_c1_val">6 pods</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l5_c1" min="2" max="16" step="2" value="6" oninput="document.getElementById('distributedcloudos_l5_c1_val').innerText = this.value + ' pods'; updateLab_distributedcloudos_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Worker Node Failure Injected (1=Zero Failures, 2=Catastrophic Death of 2 Worker Nodes)</span><span class="ctrl-val" id="distributedcloudos_l5_c2_val">2 failure</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l5_c2_val').innerText = this.value + ' failure'; updateLab_distributedcloudos_5();">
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
                <div class="ro-label">Active Running Pod Replicas</div>
                <div class="ro-val" id="distributedcloudos_l5_r1">6 / 6 Running (100% Desired State)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Controller Reconciliation Action</div>
                <div class="ro-val" id="distributedcloudos_l5_r2">SELF-HEALED: 4 Pods Rescheduled in 1.4s</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l5_q1">
            <div class="quiz-q-text">What is the fundamental operational mechanism of the Kubernetes controller reconciliation loop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q1', 0)">A) It continuously compares the user's declared desired state against the actual current cluster state and executes actions to eliminate the difference</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q1', 1)">B) It reboots every computer at midnight</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q1', 2)">C) It deletes all running containers once an hour</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q1', 3)">D) It converts all text files into binary files</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l5_q2">
            <div class="quiz-q-text">What is the primary architectural rule of the Kubernetes Container Network Interface (CNI) networking model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q2', 0)">A) Every pod receives its own unique routable IP address and can communicate with all other pods across nodes without NAT</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q2', 1)">B) Pods can only communicate with pods on the exact same physical machine</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q2', 2)">C) Pods must share a single global IP address using port forwarding</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q2', 3)">D) All network traffic must be sent via Bluetooth</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l5_q3">
            <div class="quiz-q-text">In Google Borg / Kubernetes cluster architectures, what is the role of the Cluster Scheduler?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q3', 0)">A) To evaluate node resource availability (CPU, RAM, GPU) and assign pending pods to optimal worker nodes</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q3', 1)">B) To schedule when the datacenter security guards change shifts</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q3', 2)">C) To back up the user's browser history</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l5_q3', 3)">D) To play audio alarms when a hard drive fills up</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Cloud Cluster Operating Systems</h4>
            <p>Conferred for advanced mastery of Google Borg and Kubernetes architectures, declarative controller reconciliation loops, and CNI/CSI abstractions.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DISTRIBUTED STORAGE, RDMA & DISAGGREGATED DATACENTERS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Distributed Storage, RDMA & Disaggregated Datacenters</div>
            <div class="level-subtitle">Evaluate distributed filesystems (Ceph, Lustre), RoCE/Infiniband RDMA, and disaggregated rack memory fabrics (CXL).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Distributed Object & Block Storage: Ceph CRUSH</h3>
                <p>At petabyte and exabyte scale, maintaining a centralized metadata lookup table for every file block creates an impossible bottleneck and single point of failure. Ceph eliminates metadata lookup tables entirely through the CRUSH algorithm.</p>
                <p>CRUSH (Controlled Replication Under Scalable Hashing) is a pseudo-random, deterministic placement algorithm. Clients execute CRUSH locally in their own CPU memory: given an object name, the cluster crush map, and replication rules, CRUSH mathematically calculates the exact list of Object Storage Daemons (OSDs) storing that object's replicas, enabling direct client-to-storage transfers.</p>
                <ul>
                    <li><strong>Zero Metadata Lookup:</strong> Data location calculated mathematically on client: $\text{OSD} = \text{CRUSH}(\text{object}, \text{map})$.</li><li><strong>Failure Domain Awareness:</strong> Automatically distributes replicas across different server racks or electrical rooms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StorageTargets} = \text{CRUSH}(\text{hash}(\text{ObjectID}), \mathcal{M}_{\text{ClusterMap}}, \mathcal{R}_{\text{ReplicationRule}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Remote Direct Memory Access (RDMA: RoCE & InfiniBand)</h3>
                <p>In distributed AI training and high-frequency trading, the standard Linux TCP/IP network stack is too slow: system calls, packet buffer allocations, and CPU context switches add 20 to 50 microseconds of latency. Remote Direct Memory Access (RDMA) bypasses the CPU entirely.</p>
                <p>Using RoCE v2 (RDMA over Converged Ethernet) or InfiniBand, an application issues an RDMA Read or Write command directly to its local Host Channel Adapter (HCA). The HCA transfers bytes across the network and writes them directly into the physical RAM of the remote server, completely bypassing the remote server's CPU and operating system kernel with sub-2-microsecond latency.</p>
                <ul>
                    <li><strong>Zero Remote CPU Involvement:</strong> Remote server CPU is not interrupted; memory written directly by NIC hardware.</li><li><strong>Sub-2µs Latency:</strong> Accelerates distributed tensor parameter exchanges in massive LLM training clusters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{transfer}}(\text{RDMA}) < 2.0 \,\mu\text{s} \quad \ll \quad T_{\text{transfer}}(\text{Linux TCP Stack}) \approx 25\text{--}60 \,\mu\text{s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Disaggregated Hardware & Compute Express Link (CXL)</h3>
                <p>For decades, servers were monolithic boxes containing fixed ratios of CPU, memory, and storage. If a workload required 1TB of RAM but only 2 CPU cores, expensive server CPUs sat idle. Compute Express Link (CXL) enables the Disaggregated Datacenter.</p>
                <p>CXL is an open industry standard built on the PCIe physical layer providing cache-coherent interconnects (<code>cxl.io</code>, <code>cxl.cache</code>, <code>cxl.mem</code>). CXL allows servers to access shared memory chassis across high-speed fabrics. The operating system treats CXL memory as a zero-software-overhead NUMA node, allowing dynamic memory pooling across hundreds of servers.</p>
                <ul>
                    <li><strong>Cache Coherency:</strong> Hardware enforces CPU cache coherency across PCIe links at near-DRAM latencies (&lt;100ns).</li><li><strong>Memory Pooling:</strong> Stranded, unutilized RAM in datacenters reduced from 25% down to under 4%.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Memory Latency: } T_{\text{local\_DRAM}} \approx 80 \text{ ns} \quad \approx \quad T_{\text{CXL\_Pooled\_Memory}} \approx 140\text{--}180 \text{ ns}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">RDMA vs TCP Network Latency & CXL Disaggregation Lab</div>
            <div class="lab-subtitle">Simulate network round-trip latencies, CPU context switch overhead, and memory pooling access times across TCP/IP, RoCE RDMA, and CXL 3.0 fabrics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Datacenter Interconnect Fabric (1=Linux TCP/IP Stack, 2=Hardware RoCE v2 RDMA)</span><span class="ctrl-val" id="distributedcloudos_l6_c1_val">2 fabric</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l6_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l6_c1_val').innerText = this.value + ' fabric'; updateLab_distributedcloudos_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Subsystem Architecture (1=Local Fixed DIMMs, 2=CXL 3.0 Disaggregated Pool)</span><span class="ctrl-val" id="distributedcloudos_l6_c2_val">2 mem</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l6_c2_val').innerText = this.value + ' mem'; updateLab_distributedcloudos_6();">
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
                <div class="ro-label">Remote Memory Read Latency</div>
                <div class="ro-val" id="distributedcloudos_l6_r1">1.45 µs (Kernel-Bypass Hardware DMA)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remote Host CPU Overhead</div>
                <div class="ro-val" id="distributedcloudos_l6_r2">0.0% CPU (Zero Remote Interrupts)</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l6_q1">
            <div class="quiz-q-text">How does Ceph's CRUSH algorithm locate data blocks without querying a central metadata server?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q1', 0)">A) It uses a deterministic, mathematically defined pseudo-random hashing algorithm that computes target storage nodes directly on the client</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q1', 1)">B) It broadcasts a message to all servers on the internet</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q1', 2)">C) It reads the file name from a text file on a floppy disk</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q1', 3)">D) It requires the user to manually enter the server IP address</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l6_q2">
            <div class="quiz-q-text">What is the primary operational advantage of Remote Direct Memory Access (RDMA) in distributed cloud operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q2', 0)">A) It enables network adapters to read and write remote server physical RAM directly with sub-2-microsecond latency without involving the remote CPU</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q2', 1)">B) It increases the screen resolution of remote computers</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q2', 2)">C) It turns all network cables into fiber optic lasers</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q2', 3)">D) It automatically reboots remote servers when an error occurs</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l6_q3">
            <div class="quiz-q-text">What architectural shift does Compute Express Link (CXL) enable in modern cloud datacenters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q3', 0)">A) It allows memory and accelerators to be physically disaggregated into high-speed shared pools attached over cache-coherent PCIe fabrics</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q3', 1)">B) It replaces all CPUs with hard drives</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q3', 2)">C) It forces all computers to use dial-up modems</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l6_q3', 3)">D) It eliminates all operating systems</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Distributed Fabrics & Disaggregated Systems</h4>
            <p>Conferred for doctoral research mastery in Ceph CRUSH algorithmic storage, RoCE v2 RDMA kernel bypass, and CXL disaggregated memory fabrics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: PLANETARY CLOUD OS & AUTONOMOUS DISTRIBUTED FABRICS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Planetary Cloud OS & Autonomous Distributed Fabrics</div>
            <div class="level-subtitle">Architect global multi-region cloud operating systems, Spanner TrueTime, and self-optimizing autonomous distributed fabrics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Planetary Consistency & Google Spanner TrueTime</h3>
                <p>Traditional distributed databases face a painful choice: sacrifice consistency or endure slow cross-datacenter locking protocols. In 2012, Google published Spanner, the world's first globally distributed database providing external consistency (strict serializability) at planetary scale.</p>
                <p>Spanner achieves this through TrueTime: an API that exposes physical clock uncertainty explicitly. Every Google datacenter houses GPS receivers and rubidium atomic clocks with complementary failure modes. TrueTime returns a time range $[t_{\text{earliest}}, t_{\text{latest}}]$ where uncertainty $\epsilon \le 4\text{ ms}$. By implementing 'Commit Wait'—waiting $2\epsilon$ before publishing a transaction—Spanner guarantees global causal order without cross-continent locking.</p>
                <ul>
                    <li><strong>TrueTime API:</strong> $\text{TrueTime.now}() \to [t_{\text{now}} - \epsilon, t_{\text{now}} + \epsilon]$ with atomic clock error bounding.</li><li><strong>Commit Wait Rule:</strong> Guarantees transaction commit timestamp is strictly in the past before releasing locks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{commit}} > T_{\text{start}} + 2\epsilon \implies \text{Guarantees Strict Planetary External Consistency}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Autonomous Distributed Fabrics & In-Kernel eBPF Meshes</h3>
                <p>Traditional cloud networking relies on heavy user-space service mesh sidecars (like Envoy) running alongside every application container. At planetary scale, millions of sidecars introduce substantial memory overhead and multiple context-switching hops.</p>
                <p>Next-generation distributed cloud operating systems replace sidecars with In-Kernel eBPF Meshes (Cilium Service Mesh). Operating system kernels dynamically attach eBPF programs to socket layers (<code>sockops</code>), enforcing mutual TLS (mTLS) encryption, L7 HTTP parsing, and zero-trust security policies directly in the kernel network path with zero user-space context switches.</p>
                <ul>
                    <li><strong>Sidecar-Free Mesh:</strong> Bypasses user-space proxies; socket-to-socket fast-path routing inside the Linux kernel.</li><li><strong>Autonomous Traffic Steering:</strong> eBPF monitors inter-datacenter packet loss and autonomously reroutes around optical fiber cuts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{App Socket} \xrightarrow{\text{eBPF sockops}} \text{Kernel TCP} \xrightarrow{\text{Wire}} \text{Remote Kernel} \xrightarrow{\text{eBPF}} \text{Remote Socket}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>The Planetary Operating System Vision & Fellow Honors</h3>
                <p>The ultimate evolution of operating systems is the Planetary Cloud Operating System: an autonomous fabric uniting millions of heterogeneous nodes, satellites, and edge devices across the globe into a single resilient computational fabric.</p>
                <p>This fabric autonomously predicts hardware failures, shifts computation to match renewable solar and wind availability, and guarantees zero-downtime execution across multi-region cloud outages. Distinguished Fellow Honors recognize lifetime leadership, foundational discoveries, and seminal contributions to planetary-scale distributed operating systems.</p>
                <ul>
                    <li><strong>Carbon-Aware Follow-the-Sun:</strong> Dynamically shifting planetary batch workloads to datacenters with peak green energy generation.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging distributed consensus, TrueTime planetary synchronization, and autonomous cloud operating systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathcal{X}} \left( \sum_{i=1}^{P} \text{SLA\_Violation}(i) + \omega \sum_{j=1}^{M} \text{CarbonEmissions}(j) \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Spanner TrueTime Bounded Uncertainty & Global Commit Lab</div>
            <div class="lab-subtitle">Simulate global transaction ordering under TrueTime atomic clock uncertainty bounds and observe commit-wait latency vs external consistency guarantees.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Atomic Clock Uncertainty Bound (ε in ms)</span><span class="ctrl-val" id="distributedcloudos_l7_c1_val">3 ms</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l7_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('distributedcloudos_l7_c1_val').innerText = this.value + ' ms'; updateLab_distributedcloudos_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cross-Continent Datacenter Separation (1=Continental 50ms, 2=Intercontinental 180ms)</span><span class="ctrl-val" id="distributedcloudos_l7_c2_val">2 link</span></div>
                    <input type="range" class="ctrl-slider" id="distributedcloudos_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('distributedcloudos_l7_c2_val').innerText = this.value + ' link'; updateLab_distributedcloudos_7();">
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
                <div class="ro-label">TrueTime Commit-Wait Delay</div>
                <div class="ro-val" id="distributedcloudos_l7_r1">6.0 ms (2ε Commit-Wait Floor)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Global External Consistency</div>
                <div class="ro-val" id="distributedcloudos_l7_r2">GUARANTEED: Strict Planetary Serializability</div>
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
        <div class="quiz-q-wrap" id="q-distributedcloudos_l7_q1">
            <div class="quiz-q-text">How does Google Spanner's TrueTime API guarantee global external consistency (strict serializability) across planetary datacenters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q1', 0)">A) By bounding physical clock uncertainty ($\epsilon$) using GPS and atomic clocks, and holding transaction commits for $2\epsilon$ before releasing locks</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q1', 1)">B) By stopping all user requests until all servers agree on the time</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q1', 2)">C) By having an administrator type the time once per hour</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q1', 3)">D) By using a single centralized master clock located in California</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l7_q2">
            <div class="quiz-q-text">Why does Google Spanner install both GPS receivers and rubidium atomic clocks in every datacenter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q2', 0)">A) They have complementary failure modes: GPS can lose satellite lock or be jammed, while atomic clocks drift slowly over time; combining them bounds drift safely</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q2', 1)">B) GPS only works at night, while atomic clocks only work during the day</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q2', 2)">C) GPS measures temperature, while atomic clocks measure internet bandwidth</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q2', 3)">D) Atomic clocks are required to run Google Search</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-distributedcloudos_l7_q3">
            <div class="quiz-q-text">What major performance advantage do in-kernel eBPF service meshes offer over traditional user-space sidecar proxies (like Envoy)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q3', 0)">A) They route traffic, enforce mTLS, and apply security policies directly in the kernel socket layer without user-space context switches or proxy hops</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q3', 1)">B) They eliminate the need to use IP addresses</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q3', 2)">C) They prevent hackers from reading the source code</button>                <button class="quiz-option" onclick="checkQuiz('distributedcloudos_l7_q3', 3)">D) They double the speed of the physical internet cables</button>
            </div>
            <div class="quiz-explanation" id="exp-distributedcloudos_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Planetary Cloud OS & Distributed Fabric Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to planetary cloud operating systems, Google Spanner TrueTime architectures, and autonomous distributed fabrics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdclos7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Planetary Cloud OS & Distributed Fabric Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-DCLOS-L1-00000000-VERIFIED</div>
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
    "distributedcloudos_l1_q1": {
        "correct": 0,
        "exp": "SSI abstracts underlying distributed hardware, allowing applications to access pooled CPU, memory, and storage transparently."
    },
    "distributedcloudos_l1_q2": {
        "correct": 0,
        "exp": "Assuming zero latency and perfect network reliability are two of the most dangerous fallacies in distributed system design."
    },
    "distributedcloudos_l1_q3": {
        "correct": 0,
        "exp": "If the single master crashes, the entire cluster loses coordination and halts unless complex failover clustering is implemented."
    },
    "distributedcloudos_l2_q1": {
        "correct": 0,
        "exp": "The client stub transparently serializes arguments, sends them over network sockets, and unpacks the server's response."
    },
    "distributedcloudos_l2_q2": {
        "correct": 0,
        "exp": "Binary formats avoid string parsing and floating-point conversions, packing integer tags and varints into compact wire buffers."
    },
    "distributedcloudos_l2_q3": {
        "correct": 0,
        "exp": "Close-to-open consistency flushes dirty caches to the server upon close() and forces an attribute validation upon open()."
    },
    "distributedcloudos_l3_q1": {
        "correct": 0,
        "exp": "Physical clocks drift by parts per million; network latency prevents achieving zero-skew synchronization across independent nodes."
    },
    "distributedcloudos_l3_q2": {
        "correct": 0,
        "exp": "Lamport clocks take the maximum of local and incoming timestamps and increment by 1, preserving the happened-before invariant."
    },
    "distributedcloudos_l3_q3": {
        "correct": 0,
        "exp": "By tracking an array of process counters, vector clocks identify concurrent conflicting operations ($V_a \\parallel V_b$)."
    },
    "distributedcloudos_l4_q1": {
        "correct": 0,
        "exp": "Under network partitions ($P$), you can either abort writes to maintain strict consistency ($CP$), or allow writes risking inconsistencies ($AP$)."
    },
    "distributedcloudos_l4_q2": {
        "correct": 0,
        "exp": "A Raft candidate must secure votes from a majority of nodes; because any two majorities overlap, at most one leader can be elected per term."
    },
    "distributedcloudos_l4_q3": {
        "correct": 0,
        "exp": "Kubernetes requires strong linearizable consistency for pod scheduling and state machines; etcd provides Raft-backed replication."
    },
    "distributedcloudos_l5_q1": {
        "correct": 0,
        "exp": "The reconciliation loop constantly evaluates $\\Delta = \\text{Desired} - \\text{Actual}$, driving actual cluster state toward declared intent."
    },
    "distributedcloudos_l5_q2": {
        "correct": 0,
        "exp": "Under CNI, every pod has its own unique IP, eliminating port collisions and allowing natural peer-to-peer microservice communication."
    },
    "distributedcloudos_l5_q3": {
        "correct": 0,
        "exp": "The scheduler filters candidate nodes based on constraints and scores them based on priority and resource fit to place pending pods."
    },
    "distributedcloudos_l6_q1": {
        "correct": 0,
        "exp": "CRUSH calculates object storage targets algorithmically from object hash and cluster map, eliminating central metadata bottlenecks."
    },
    "distributedcloudos_l6_q2": {
        "correct": 0,
        "exp": "RDMA transfers memory directly between NICs without involving remote OS kernels or generating interrupts, achieving sub-2\u00b5s wire speeds."
    },
    "distributedcloudos_l6_q3": {
        "correct": 0,
        "exp": "CXL provides low-latency cache-coherent interconnects, allowing servers to dynamically access pooled disaggregated memory chassis."
    },
    "distributedcloudos_l7_q1": {
        "correct": 0,
        "exp": "TrueTime bounds uncertainty $\\epsilon$; by waiting $2\\epsilon$ before committing, Spanner guarantees timestamps reflect absolute real-world causal ordering."
    },
    "distributedcloudos_l7_q2": {
        "correct": 0,
        "exp": "GPS antennae can suffer antenna failures or spoofing; rubidium clocks keep time with tight drift bounds even during extended GPS outages."
    },
    "distributedcloudos_l7_q3": {
        "correct": 0,
        "exp": "eBPF service meshes operate directly in the Linux socket layer, removing proxy hops and context switches to slash latency and memory footprint."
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
        "title": "Distributed Systems Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of Single-System Image (SSI) abstractions, the 8 fallacies of distributed computing, and P2P vs master architectures."
    },
    "2": {
        "title": "Junior Distributed Communication & Storage Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in RPC/gRPC frameworks, binary serialization schemas (Protobuf/FlatBuffers), and NFSv4 close-to-open caching semantics."
    },
    "3": {
        "title": "Certified Distributed Time & Ordering Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of physical clock drift (NTP/PTP), Lamport Logical Clocks, and Vector Clock concurrency detection mathematics."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Distributed Consensus & State Machine Replication",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of the CAP theorem, State Machine Replication (SMR), Raft leader election, and etcd distributed coordination."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Cloud Cluster Operating Systems",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of Google Borg and Kubernetes architectures, declarative controller reconciliation loops, and CNI/CSI abstractions."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Distributed Fabrics & Disaggregated Systems",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research mastery in Ceph CRUSH algorithmic storage, RoCE v2 RDMA kernel bypass, and CXL disaggregated memory fabrics."
    },
    "7": {
        "title": "Planetary Cloud OS & Distributed Fabric Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to planetary cloud operating systems, Google Spanner TrueTime architectures, and autonomous distributed fabrics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsdclos' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-DCLOS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_distributedcloudos_1() {

                    var lat = parseFloat(document.getElementById('distributedcloudos_l1_c1').value);
                    var top = parseInt(document.getElementById('distributedcloudos_l1_c2').value, 10);
                    if (top === 1) {
                        var tps = Math.round(15000 / (1 + (lat * 0.25)));
                        document.getElementById('distributedcloudos_l1_r1').innerText = Number(tps).toLocaleString() + ' TPS (Master Ingress Bottlenecked)';
                        document.getElementById('distributedcloudos_l1_r2').innerText = 'CRITICAL SPOF: Master Crash Halts All Cluster Nodes';
                    } else {
                        var tps = Math.round(65000 / (1 + (lat * 0.05)));
                        document.getElementById('distributedcloudos_l1_r1').innerText = Number(tps).toLocaleString() + ' TPS (Parallel Peer Sharding)';
                        document.getElementById('distributedcloudos_l1_r2').innerText = 'ZERO SPOF: Survives Random Node Dropping Cleanly';
                    }
                
}
function updateLab_distributedcloudos_2() {

                    var fmt = parseInt(document.getElementById('distributedcloudos_l2_c1').value, 10);
                    var cache = parseInt(document.getElementById('distributedcloudos_l2_c2').value, 10);
                    if (fmt === 1) {
                        document.getElementById('distributedcloudos_l2_r1').innerText = '320 Bytes Payload | 640ns String Parsing Overhead';
                    } else if (fmt === 2) {
                        document.getElementById('distributedcloudos_l2_r1').innerText = '48 Bytes Payload | 12ns Binary Varint Packing';
                    } else {
                        document.getElementById('distributedcloudos_l2_r1').innerText = '56 Bytes Payload | 0ns Zero-Copy Direct Access';
                    }
                    if (cache === 1) {
                        document.getElementById('distributedcloudos_l2_r2').innerText = '14.5 ms (Synchronous Wire Round-Trip on Every Read)';
                    } else {
                        document.getElementById('distributedcloudos_l2_r2').innerText = '0.15 ms (Close-to-Open Local RAM Cache Hit)';
                    }
                
}
function updateLab_distributedcloudos_3() {

                    var pat = parseInt(document.getElementById('distributedcloudos_l3_c1').value, 10);
                    var clk = parseInt(document.getElementById('distributedcloudos_l3_c2').value, 10);
                    if (clk === 1) {
                        if (pat === 1) {
                            document.getElementById('distributedcloudos_l3_r1').innerText = 'CAUSAL: C(A)=2 < C(B)=3 (Order Established)';
                            document.getElementById('distributedcloudos_l3_r2').innerText = 'APPLIED: Sequential Execution Preserved';
                        } else {
                            document.getElementById('distributedcloudos_l3_r1').innerText = 'FALSE ORDER: C(A)=2 < C(B)=3 (Blinded to Concurrency)';
                            document.getElementById('distributedcloudos_l3_r2').innerText = 'SILENT DATA LOSS: B Overwrites A Without Notice';
                        }
                    } else {
                        if (pat === 1) {
                            document.getElementById('distributedcloudos_l3_r1').innerText = 'CAUSAL: [2,0,0] < [2,1,0] (Strict Causal Dependency)';
                            document.getElementById('distributedcloudos_l3_r2').innerText = 'APPLIED: Clean Linear State Evolution';
                        } else {
                            document.getElementById('distributedcloudos_l3_r1').innerText = 'CONCURRENT: [2,0,0] || [0,1,1] (Mutual Fork Detected)';
                            document.getElementById('distributedcloudos_l3_r2').innerText = 'MERGE BRANCH: Sibling Conflicts Flagged for Reconciliation';
                        }
                    }
                
}
function updateLab_distributedcloudos_4() {

                    var part = parseInt(document.getElementById('distributedcloudos_l4_c1').value, 10);
                    var tgt = parseInt(document.getElementById('distributedcloudos_l4_c2').value, 10);
                    if (part === 1) {
                        document.getElementById('distributedcloudos_l4_r1').innerText = 'HEALTHY QUORUM: 5/5 Nodes Active (Term 4)';
                        document.getElementById('distributedcloudos_l4_r2').innerText = 'COMMITTED: Fast Replicated Across All Nodes in 1.8ms';
                    } else {
                        if (tgt === 1) {
                            document.getElementById('distributedcloudos_l4_r1').innerText = 'MAJORITY PARTITION: 3/5 Nodes (Quorum Satisfied)';
                            document.getElementById('distributedcloudos_l4_r2').innerText = 'COMMITTED: Leader Acknowledged by Majority';
                        } else {
                            document.getElementById('distributedcloudos_l4_r1').innerText = 'MINORITY PARTITION: 2/5 Nodes (Quorum Lost)';
                            document.getElementById('distributedcloudos_l4_r2').innerText = 'REJECTED: Write Stalled to Prevent Inconsistency';
                        }
                    }
                
}
function updateLab_distributedcloudos_5() {

                    var pods = parseInt(document.getElementById('distributedcloudos_l5_c1').value, 10);
                    var flt = parseInt(document.getElementById('distributedcloudos_l5_c2').value, 10);
                    if (flt === 1) {
                        document.getElementById('distributedcloudos_l5_r1').innerText = pods + ' / ' + pods + ' Running (Steady State)';
                        document.getElementById('distributedcloudos_l5_r2').innerText = 'NO-OP: Reality Matches Desired Specification';
                    } else {
                        document.getElementById('distributedcloudos_l5_r1').innerText = pods + ' / ' + pods + ' Running (Evacuated to Survivors)';
                        document.getElementById('distributedcloudos_l5_r2').innerText = 'SELF-HEALED: Controller Rescheduled Lost Pods to Healthy Nodes in 1.4s';
                    }
                
}
function updateLab_distributedcloudos_6() {

                    var fab = parseInt(document.getElementById('distributedcloudos_l6_c1').value, 10);
                    var mem = parseInt(document.getElementById('distributedcloudos_l6_c2').value, 10);
                    if (fab === 1) {
                        document.getElementById('distributedcloudos_l6_r1').innerText = '32.4 µs (Linux TCP Stack + Context Switch)';
                        document.getElementById('distributedcloudos_l6_r2').innerText = '28.5% CPU (Packet Processing & Copying Overhead)';
                    } else {
                        document.getElementById('distributedcloudos_l6_r1').innerText = '1.45 µs (Zero-Copy RoCE v2 Hardware Transfer)';
                        document.getElementById('distributedcloudos_l6_r2').innerText = '0.0% CPU (Remote Processor Unaware & Uninterrupted)';
                    }
                
}
function updateLab_distributedcloudos_7() {

                    var eps = parseFloat(document.getElementById('distributedcloudos_l7_c1').value);
                    var link = parseInt(document.getElementById('distributedcloudos_l7_c2').value, 10);
                    var wait = (eps * 2).toFixed(1);
                    document.getElementById('distributedcloudos_l7_r1').innerText = wait + ' ms (Wait 2ε to Ensure Past Invariant)';
                    document.getElementById('distributedcloudos_l7_r2').innerText = 'GUARANTEED: Strict External Consistency across 180ms WAN';
                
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
    updateLab_distributedcloudos_1();
    updateLab_distributedcloudos_2();
    updateLab_distributedcloudos_3();
    updateLab_distributedcloudos_4();
    updateLab_distributedcloudos_5();
    updateLab_distributedcloudos_6();
    updateLab_distributedcloudos_7();
    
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
