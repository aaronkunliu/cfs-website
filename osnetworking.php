<?php
// CFS Networking
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Networking | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Networking: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete discipline of operating system networking: packet encapsulation, the Linux sk_buff architecture, BSD sockets, SYN flood defenses, Netfilter five-hook filtering, stateful NAT, epoll C10K scaling, TCP BBR congestion control, in-driver XDP/eBPF acceleration, and RDMA / DPU cloud fabrics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/osnetworking.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Networking | CFS Masterclasses">
    <meta property="og:description" content="The complete discipline of operating system networking: packet encapsulation, the Linux sk_buff architecture, BSD sockets, SYN flood defenses, Netfilter five-hook filtering, stateful NAT, epoll C10K scaling, TCP BBR congestion control, in-driver XDP/eBPF acceleration, and RDMA / DPU cloud fabrics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/osnetworking.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/osnetworking.php" style="color: #76b900; font-weight: 700;">Networking <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Packets & Sockets to Netfilter, epoll C10K, XDP/eBPF & RDMA Fabrics
    </div>
    <h1>Networking</h1>
    <p>The complete discipline of operating system networking: packet encapsulation, the Linux sk_buff architecture, BSD sockets, SYN flood defenses, Netfilter five-hook filtering, stateful NAT, epoll C10K scaling, TCP BBR congestion control, in-driver XDP/eBPF acceleration, and RDMA / DPU cloud fabrics.</p>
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

<!-- LEVEL 1: HOW COMPUTERS TALK ACROSS NETWORKS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">How Computers Talk Across Networks</div>
            <div class="level-subtitle">Discover how operating systems package data into packets, address devices globally, and direct network traffic.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Packets: Postcards of the Digital World</h3>
                <p>When you stream a 4K video or send an instant message, the computer does not send the entire video as one massive uninterrupted stream of electricity. If a momentary wire glitch occurred at 99%, the entire multi-gigabyte file would have to restart from the beginning.</p>
                <p>Instead, the operating system chops data into small, manageable chunks called Packets (typically 1,500 bytes each). Every packet acts like a digital postcard: it has a Header containing the sender's IP address and receiver's destination IP address, and a Payload containing the actual data slices.</p>
                <ul>
                    <li><strong>Packet Switching:</strong> Independent routing of packet chunks across intermediate switches and routers.</li><li><strong>Maximum Transmission Unit (MTU):</strong> The largest physical packet size supported by the network link (standard Ethernet = 1,500 bytes).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Packet Count: } N_{\text{packets}} = \left\lceil \frac{\text{Data Size}}{\text{MTU} - \text{Header Overhead}} \right\rceil \quad (\text{MTU} = 1500 \text{ B})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Cables, Wi-Fi & The Network Interface Card (NIC)</h3>
                <p>The physical bridge connecting a computer to the outside world is the Network Interface Card (NIC). Every NIC manufactured on Earth has a globally unique 48-bit hardware identifier burned into its ROM: the Media Access Control (MAC) address (e.g., <code>00:1A:2B:3C:4D:5E</code>).</p>
                <p>While IP addresses are logical and change based on where you plug into a network (like a hotel room number), MAC addresses are permanent physical identifiers (like a passport number). The operating system maintains an Address Resolution Protocol (ARP) cache mapping logical IP addresses to physical MAC addresses on the local network.</p>
                <ul>
                    <li><strong>MAC Address:</strong> 48-bit link-layer hardware address formatted as six pairs of hexadecimal digits.</li><li><strong>ARP Cache:</strong> In-kernel table pairing local IP addresses with target Ethernet MAC addresses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Frame: } [\text{Preamble (8B)} \parallel \text{Dst MAC (6B)} \parallel \text{Src MAC (6B)} \parallel \text{EtherType (2B)} \parallel \text{IP Packet} \parallel \text{FCS (4B)}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Ports & Sockets: Digital Apartment Numbers</h3>
                <p>An IP address identifies a single computer on the internet, but that computer runs dozens of programs simultaneously: a web browser, an email client, a multiplayer game, and a music player. When a packet arrives at the computer, how does the OS know which program should receive it?</p>
                <p>Operating systems solve this using Port Numbers (integers from 0 to 65,535). Think of the IP address as a building street address, and the port number as an individual apartment number. Web servers listen on port 80 (HTTP) or 443 (HTTPS), while email servers listen on port 25 (SMTP). The combination of an IP address and a Port number creates a Socket.</p>
                <ul>
                    <li><strong>Socket Tuple:</strong> Unique 5-tuple defining a network connection: (Protocol, Src IP, Src Port, Dst IP, Dst Port).</li><li><strong>Ephemeral Ports:</strong> High-numbered dynamic ports (typically 32,768 to 60,999) allocated by the OS for outgoing client connections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Socket Identifier} = (\text{IP Address}, \text{Port Number}) \quad (P \in [0, 65535])$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Packet Serialization & Header Overhead Calculator</div>
            <div class="lab-subtitle">Calculate total packets generated, protocol header overhead (Ethernet + IP + TCP), and payload transmission efficiency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Payload Transfer Size (KB)</span><span class="ctrl-val" id="osnetworking_l1_c1_val">100 KB</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l1_c1" min="10" max="500" step="10" value="100" oninput="document.getElementById('osnetworking_l1_c1_val').innerText = this.value + ' KB'; updateLab_osnetworking_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network MTU (1500 Standard vs 9000 Jumbo)</span><span class="ctrl-val" id="osnetworking_l1_c2_val">1500 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l1_c2" min="1500" max="9000" step="7500" value="1500" oninput="document.getElementById('osnetworking_l1_c2_val').innerText = this.value + ' bytes'; updateLab_osnetworking_1();">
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
                <div class="ro-label">Packets Transmitted</div>
                <div class="ro-val" id="osnetworking_l1_r1">71 Packets</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Payload Wire Efficiency</div>
                <div class="ro-val" id="osnetworking_l1_r2">96.4 % Efficiency</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l1_q1">
            <div class="quiz-q-text">Why does the internet break large files into small packets (packet switching) instead of sending one continuous stream?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q1', 0)">A) Small packets allow network links to be shared fairly among millions of users and require retransmitting only corrupted slices rather than entire gigabyte files</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q1', 1)">B) Because computer chips can only count up to 1,500</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q1', 2)">C) To allow packets to travel backwards in time</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q1', 3)">D) Because continuous streams melt optical cables</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l1_q2">
            <div class="quiz-q-text">What is the difference between a MAC address and an IP address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q2', 0)">A) A MAC address is a permanent 48-bit hardware identifier burned into the NIC, while an IP address is a logical network address assigned by the network</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q2', 1)">B) A MAC address is used only on Apple computers</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q2', 2)">C) An IP address can only contain letters, while a MAC address contains numbers</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q2', 3)">D) There is no difference; they are exact duplicates</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l1_q3">
            <div class="quiz-q-text">What constitutes a network 'Socket' in an operating system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q3', 0)">A) The combination of an IP address and a Port number representing a communication endpoint</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q3', 1)">B) A physical plastic wall outlet for power cords</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q3', 2)">C) A software program that plays MP3 music</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l1_q3', 3)">D) A setting that turns off the computer monitor</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Networking Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of network packet switching, MAC vs IP addressing, and port/socket abstractions.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE OS NETWORK STACK & THE TCP/IP MODEL -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The OS Network Stack & The TCP/IP Model</div>
            <div class="level-subtitle">Explore kernel protocol encapsulation, TCP vs UDP state machines, and the Linux sk_buff buffer structure.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Kernel Protocol Layering & Encapsulation</h3>
                <p>When an application sends data across a network, the operating system executes Protocol Encapsulation through the four-layer TCP/IP stack: Application Layer (HTTP/DNS), Transport Layer (TCP/UDP), Internet Layer (IPv4/IPv6), and Link Layer (Ethernet/Wi-Fi).</p>
                <p>Each layer wraps the incoming data with its own header: TCP adds ports and sequence numbers; IP adds source and destination addresses; Ethernet adds MAC addresses and Frame Check Sequences (CRC32). When receiving packets, the kernel performs decapsulation, stripping headers in reverse order before handing the payload to the application.</p>
                <ul>
                    <li><strong>Encapsulation:</strong> Application Data &rarr; TCP Segment &rarr; IP Packet &rarr; Ethernet Frame.</li><li><strong>Decapsulation:</strong> Hardware NIC parses Ethernet frame &rarr; IP layer routes &rarr; TCP verifies sequence &rarr; socket delivers bytes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Frame} = \text{EthHeader} \parallel \text{IPHeader} \parallel \text{TCPHeader} \parallel \text{UserPayload} \parallel \text{FCS}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>TCP vs UDP: Reliable Streams vs Fast Datagrams</h3>
                <p>The Transport Layer provides two contrasting protocols. User Datagram Protocol (UDP) is lightweight, connectionless, and unreliable ('fire and forget'). It adds only an 8-byte header without handshakes, retransmissions, or ordering, making it ideal for live streaming, VoIP, and online gaming.</p>
                <p>Transmission Control Protocol (TCP) provides a reliable, ordered, full-duplex byte stream. Before sending data, TCP establishes a connection via the Three-Way Handshake: SYN &rarr; SYN-ACK &rarr; ACK. TCP guarantees reliable delivery via sequence numbers, acknowledgment packets (ACKs), retransmission timers, and sliding flow-control windows.</p>
                <ul>
                    <li><strong>Three-Way Handshake:</strong> Client sends SYN($seq=x$) &rarr; Server replies SYN-ACK($seq=y, ack=x+1$) &rarr; Client confirms ACK($ack=y+1$).</li><li><strong>Connection Teardown:</strong> Four-way handshake using FIN and ACK flags, terminating with a 2MSL TIME_WAIT state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCP Handshake: } \text{SYN}(x) \longrightarrow \text{SYN-ACK}(y, x+1) \longleftarrow \text{ACK}(y+1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The Linux <code>sk_buff</code> (Socket Buffer) Architecture</h3>
                <p>In the Linux kernel, every network packet entering or leaving the system is encapsulated inside a <code>struct sk_buff</code> (Socket Buffer). Allocating and freeing memory for millions of packets per second would cripple performance, so <code>sk_buff</code> is engineered for extreme efficiency.</p>
                <p>An <code>sk_buff</code> contains four boundary pointers within a continuous memory slab: <code>head</code>, <code>data</code>, <code>tail</code>, and <code>end</code>. As a packet moves down the network stack, the kernel prepends headers simply by adjusting the <code>data</code> pointer backward (<code>skb_push()</code>) without reallocating or copying data.</p>
                <ul>
                    <li><strong>Headroom & Tailroom:</strong> Extra pre-allocated buffer space allowing layers to prepend or append protocol headers without memory reallocation.</li><li><strong>Zero-Copy Clones:</strong> Multiple <code>sk_buff</code> descriptors can point to the same shared packet payload memory, incrementing reference counts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Header Prepend: } \text{data} \leftarrow \text{data} - \text{HeaderSize} \quad (\text{Zero Memory Copying})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">TCP 3-Way Handshake Round-Trip Latency Simulator</div>
            <div class="lab-subtitle">Simulate connection establishment latency and sequence number progression during the TCP 3-way handshake over varying network RTTs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Round-Trip Time (RTT, ms)</span><span class="ctrl-val" id="osnetworking_l2_c1_val">40 ms</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l2_c1" min="5" max="200" step="5" value="40" oninput="document.getElementById('osnetworking_l2_c1_val').innerText = this.value + ' ms'; updateLab_osnetworking_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Packet Loss Rate (%)</span><span class="ctrl-val" id="osnetworking_l2_c2_val">0 %</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l2_c2" min="0" max="10" step="1" value="0" oninput="document.getElementById('osnetworking_l2_c2_val').innerText = this.value + ' %'; updateLab_osnetworking_2();">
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
                <div class="ro-label">Time to First Byte (TTFB)</div>
                <div class="ro-val" id="osnetworking_l2_r1">60.0 ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Handshake Sequence Numbers</div>
                <div class="ro-val" id="osnetworking_l2_r2">SYN(1000) -> ACK(1001)</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l2_q1">
            <div class="quiz-q-text">What is the primary difference between TCP and UDP at the transport layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q1', 0)">A) TCP is connection-oriented, guarantees packet ordering and reliability through acknowledgments; UDP is connectionless, fast, and unacknowledged</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q1', 1)">B) TCP only works over Wi-Fi, while UDP only works over cables</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q1', 2)">C) UDP encrypts data, while TCP sends data as cleartext</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q1', 3)">D) TCP was developed by Microsoft, while UDP was developed by Apple</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l2_q2">
            <div class="quiz-q-text">How does the Linux 'sk_buff' structure avoid expensive memory copying as packets traverse network layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q2', 0)">A) By adjusting 'head' and 'data' pointers within pre-allocated headroom to prepend protocol headers in-place</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q2', 1)">B) By compressing the packet into a single bit</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q2', 2)">C) By running all network layers in parallel on the GPU</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q2', 3)">D) By storing packets directly in the CPU L1 cache</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l2_q3">
            <div class="quiz-q-text">How many round-trip times (RTTs) does a standard TCP Three-Way Handshake require before client application payload data can be received by the server?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q3', 0)">A) 1.0 RTT to establish, with first request data arriving at 1.5 RTT</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q3', 1)">B) 10 RTTs</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q3', 2)">C) Zero RTTs</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l2_q3', 3)">D) 60 RTTs</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Networking Level 2 Certificate</h4>
            <p>Conferred for mastery of TCP/IP protocol encapsulation, TCP 3-way handshakes vs UDP datagrams, and Linux sk_buff buffer architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: BSD SOCKETS API & SOCKET ARCHITECTURE -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">BSD Sockets API & Socket Architecture</div>
            <div class="level-subtitle">Analyze POSIX socket system calls, kernel listen queues (SYN vs Accept), SYN flood cookies, and non-blocking I/O.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The POSIX BSD Sockets API</h3>
                <p>Created at UC Berkeley in 1983 for 4.2BSD Unix, the BSD Sockets API remains the universal programming interface for network communication. Sockets adhere to the Unix philosophy: 'Everything is a file'. Once connected, programs interact with sockets using standard file descriptors.</p>
                <p>A server follows a strict system call lifecycle: 1. <code>socket()</code> creates the network endpoint; 2. <code>bind()</code> assigns an IP and port; 3. <code>listen()</code> transitions the socket into a passive state; 4. <code>accept()</code> blocks waiting for incoming client connections, returning a new connected file descriptor. Clients initiate connections via <code>connect()</code>.</p>
                <ul>
                    <li><strong>Server Lifecycle:</strong> `socket() &amp;rarr; bind() &amp;rarr; listen() &amp;rarr; accept() &amp;rarr; read()/write() &amp;rarr; close()`.</li><li><strong>Client Lifecycle:</strong> <code>socket() &amp;rarr; connect() &amp;rarr; write()/read() &amp;rarr; close()</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{File Descriptor: } fd = \text{accept}(\text{listen\_fd}, \&\text{client\_addr}, \&\text{addr\_len})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Kernel Connection Queues & SYN Cookies</h3>
                <p>Behind every listening TCP socket, the operating system kernel maintains two distinct queues: 1. The SYN Queue (Incomplete Connection Queue), holding connections that have received SYN but have not completed the handshake; 2. The Accept Queue (Completed Connection Queue), holding fully established connections awaiting user <code>accept()</code>.</p>
                <p>In a SYN Flood Denial-of-Service attack, an attacker floods the server with millions of spoofed SYN packets without ever sending final ACKs, filling the SYN queue and blocking legitimate users. Modern kernels deploy SYN Cookies: the server encodes the connection state cryptographically into the initial sequence number ($seq=f(\text{IP}, \text{Port}, \text{Secret})$), allocating zero memory until the valid client ACK returns.</p>
                <ul>
                    <li><strong>SYN Queue Overflow:</strong> If the backlog fills, incoming connection attempts are silently dropped or reset.</li><li><strong>SYN Cookies:</strong> Stateless connection initiation eliminating in-kernel state allocation during SYN receipt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$seq_{\text{server}} = \text{SHA1}(\text{SrcIP} \parallel \text{DstIP} \parallel \text{SrcPort} \parallel \text{DstPort} \parallel \text{SecretKey}, t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Blocking vs Non-Blocking I/O & Event Multiplexing</h3>
                <p>By default, network sockets are Blocking: when a thread calls <code>recv()</code>, if no data has arrived, the thread is put to sleep by the scheduler. In early multi-user servers, handling 10,000 concurrent clients required spawning 10,000 threads, consuming gigabytes of stack memory and crushing the CPU in context switch overhead.</p>
                <p>Setting the <code>O_NONBLOCK</code> flag transforms socket behavior: if no data is ready, <code>recv()</code> returns immediately with an error code (<code>EWOULDBLOCK</code> or <code>EAGAIN</code>). Non-blocking I/O allows a single event-loop thread (like Node.js or Nginx) to supervise thousands of active connections using I/O multiplexers (<code>select</code>, <code>poll</code>, and <code>epoll</code>).</p>
                <ul>
                    <li><strong>O_NONBLOCK Flag:</strong> Syscall returns immediately rather than sleeping in kernel wait queues.</li><li><strong>Event-Driven Concurrency:</strong> Single-threaded asynchronous engines managing tens of thousands of active client streams.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Non-Blocking Syscall: } \text{if } (\text{QueueEmpty}) \{ \text{return } -1 \text{ with } \text{errno} = \text{EAGAIN}; \}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Socket Backlog Queue Depth & SYN Flood Simulator</div>
            <div class="lab-subtitle">Simulate server connection queue behavior, SYN flood attacks, and SYN cookie mitigation under heavy connection bursts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SYN Attack Rate (kpps)</span><span class="ctrl-val" id="osnetworking_l3_c1_val">50 kpps</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l3_c1" min="10" max="200" step="10" value="50" oninput="document.getElementById('osnetworking_l3_c1_val').innerText = this.value + ' kpps'; updateLab_osnetworking_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>SYN Cookie Defense (1=Disabled, 2=Enabled)</span><span class="ctrl-val" id="osnetworking_l3_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l3_c2_val').innerText = this.value + ' mode'; updateLab_osnetworking_3();">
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
                <div class="ro-label">SYN Queue Occupancy</div>
                <div class="ro-val" id="osnetworking_l3_r1">0 % (Stateless Cryptographic Handshake)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Legitimate Connection Success</div>
                <div class="ro-val" id="osnetworking_l3_r2">100.0 %</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l3_q1">
            <div class="quiz-q-text">What is the role of the 'listen()' system call in a TCP server program?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q1', 0)">A) It marks a socket as passive, configuring the kernel connection backlog queues to accept incoming connections</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q1', 1)">B) It plays sound files through the computer's speakers</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q1', 2)">C) It converts text into spoken voice</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q1', 3)">D) It connects to a remote server</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l3_q2">
            <div class="quiz-q-text">How do SYN Cookies defend operating systems against SYN flood Denial-of-Service attacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q2', 0)">A) The server avoids allocating memory in the SYN queue by encoding connection parameters cryptographically into the initial sequence number</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q2', 1)">B) By disconnecting the server from the internet</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q2', 2)">C) By banning all users with passwords containing the word 'cookie'</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q2', 3)">D) By deleting the server's hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l3_q3">
            <div class="quiz-q-text">What happens when a program reads from a non-blocking socket (<code>O_NONBLOCK</code>) that currently has no data in its receive buffer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q3', 0)">A) The system call returns immediately with -1 and sets errno to EAGAIN or EWOULDBLOCK</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q3', 1)">B) The program freezes and sleeps for 1 hour</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q3', 2)">C) The operating system reboots</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l3_q3', 3)">D) The socket is closed permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Networking Level 3 Certificate</h4>
            <p>Conferred for mastery of the BSD Sockets API, kernel connection backlog queues, SYN cookie defenses, and non-blocking I/O multiplexing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PACKET ROUTING, NETFILTER & KERNEL FIREWALLS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Packet Routing, Netfilter & Kernel Firewalls</div>
            <div class="level-subtitle">Examine kernel IP routing tables, Netfilter hook architectures, stateful connection tracking (conntrack), and NAT.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Kernel IP Routing Table</h3>
                <p>When an operating system receives an IP packet or generates an outgoing packet, it must decide where to send it. This decision is made by the Kernel Routing Table using the Longest Prefix Match algorithm.</p>
                <p>The routing table contains destination network prefixes (CIDR notation, e.g., <code>192.168.1.0/24</code>), subnet masks, gateway addresses, and interface names. The kernel matches the destination IP against all routes; the entry with the most specific (longest) subnet mask wins. If no specific match exists, the packet is forwarded to the Default Gateway (<code>0.0.0.0/0</code>).</p>
                <ul>
                    <li><strong>Longest Prefix Match:</strong> A route to <code>10.1.2.0/24</code> takes precedence over <code>10.0.0.0/8</code> for destination <code>10.1.2.15</code>.</li><li><strong>Forwarding Flag:</strong> Linux acts as a router only if IP forwarding is enabled: <code>sysctl net.ipv4.ip_forward=1</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Target Route } R^* = \arg\max_{R \in \text{Routes}} \{ \text{PrefixLen}(R) \mid (\text{DstIP} \ \& \ \text{Mask}_R) == \text{Net}_R \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Linux Netfilter Hook Architecture</h3>
                <p>Every firewall, packet filter, and Network Address Translation (NAT) engine in Linux is built on top of the in-kernel Netfilter framework. Netfilter defines five distinct hook points along the packet traversal path inside the kernel network stack.</p>
                <p>The five hooks are: 1. <code>NF_INET_PRE_ROUTING</code> (immediately after NIC reception); 2. <code>NF_INET_LOCAL_IN</code> (packets destined for local processes); 3. <code>NF_INET_FORWARD</code> (packets routed through this machine to another host); 4. <code>NF_INET_LOCAL_OUT</code> (packets created locally); 5. <code>NF_INET_POST_ROUTING</code> (packets about to leave the physical wire). Software utilities like <code>iptables</code> and <code>nftables</code> register callback filters at these hooks.</p>
                <ul>
                    <li><strong>Five Hook Points:</strong> Prerouting, Local Input, Forward, Local Output, and Postrouting.</li><li><strong>nftables Bytecode Engine:</strong> Modern replacement for iptables running high-performance JIT-compiled rule evaluation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Incoming Packet Path: } \text{NIC} \longrightarrow \text{PREROUTING} \longrightarrow \text{Route} \longrightarrow \text{LOCAL\_IN} \longrightarrow \text{Socket}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Connection Tracking (conntrack) & NAT</h3>
                <p>A stateless firewall inspects packets in isolation, which fails against complex attacks. The Netfilter Connection Tracking module (<code>conntrack</code>) makes Linux firewalls stateful. It tracks the exact protocol state of millions of simultaneous connections: <code>NEW</code>, <code>ESTABLISHED</code>, <code>RELATED</code>, and <code>INVALID</code>.</p>
                <p>Network Address Translation (NAT) leverages conntrack. In Source NAT (SNAT / Masquerading), the kernel rewrites the private source IP of outgoing packets to the router's public IP, remembering the translation in a state table. In Destination NAT (DNAT / Port Forwarding), incoming public packets are redirected to internal server IPs.</p>
                <ul>
                    <li><strong>Stateful Rules:</strong> <code>iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT</code>.</li><li><strong>NAT Port Mapping:</strong> Rewriting IP addresses and TCP/UDP ports while recalculating checksums on the fly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SNAT: } (\text{192.168.1.50:4821} \to \text{93.184.216.34:443}) \xrightarrow{\text{Rewrite}} (\text{203.0.113.1:10521} \to \text{93.184.216.34:443})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Netfilter Hook Traversal & NAT State Table Simulator</div>
            <div class="lab-subtitle">Simulate packet traversal through Netfilter hooks and observe dynamic conntrack state transitions and NAT translation entries.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Packet Flow Direction (1=Incoming to Local, 2=Forwarded / Routed)</span><span class="ctrl-val" id="osnetworking_l4_c1_val">2 flow</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l4_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l4_c1_val').innerText = this.value + ' flow'; updateLab_osnetworking_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Connection State (1=NEW Handshake, 2=ESTABLISHED Data)</span><span class="ctrl-val" id="osnetworking_l4_c2_val">2 state</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l4_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l4_c2_val').innerText = this.value + ' state'; updateLab_osnetworking_4();">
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
                <div class="ro-label">Hook Traversal Sequence</div>
                <div class="ro-val" id="osnetworking_l4_r1">PREROUTING -> FORWARD -> POSTROUTING</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conntrack Table Status</div>
                <div class="ro-val" id="osnetworking_l4_r2">ESTABLISHED (Fast Path NAT Match)</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l4_q1">
            <div class="quiz-q-text">How does the Linux kernel determine which route to select when a destination IP matches multiple routing table entries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q1', 0)">A) It selects the route with the Longest Prefix Match (most specific subnet mask)</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q1', 1)">B) It selects the route that was added most recently</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q1', 2)">C) It chooses a route completely at random</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q1', 3)">D) It sends a copy of the packet to all routes simultaneously</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l4_q2">
            <div class="quiz-q-text">Which Netfilter hook point is triggered immediately before an outgoing or forwarded packet leaves the physical network interface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q2', 0)">A) NF_INET_POST_ROUTING</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q2', 1)">B) NF_INET_PRE_ROUTING</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q2', 2)">C) NF_INET_LOCAL_IN</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q2', 3)">D) NF_INET_LOCAL_OUT</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l4_q3">
            <div class="quiz-q-text">What is the primary function of the Linux 'conntrack' (Connection Tracking) module?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q3', 0)">A) To maintain an in-memory state table tracking the lifecycle of all active connections (NEW, ESTABLISHED, RELATED) for stateful firewalls and NAT</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q3', 1)">B) To track how many hours the computer has been powered on</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q3', 2)">C) To record user keystrokes into a log file</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l4_q3', 3)">D) To format hard drive partitions</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Networking Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of kernel IP routing tables, Netfilter five-hook architectures, stateful connection tracking, and Network Address Translation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIGH-PERFORMANCE NETWORKING: EPOLL & CONGESTION CONTROL -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">High-Performance Networking: epoll & Congestion Control</div>
            <div class="level-subtitle">Analyze the C10K problem, edge-triggered epoll, TCP CUBIC vs BBR congestion control, and bufferbloat.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Conquering the C10K Problem: <code>epoll</code></h3>
                <p>In 1999, Dan Kegel published 'The C10K Problem': how does a web server efficiently handle 10,000 concurrent client connections on a single machine? Legacy multiplexing primitives like <code>select()</code> and <code>poll()</code> scaled with $O(N)$ complexity: every time a single socket received data, the user program had to pass an array of 10,000 file descriptors into the kernel, and the kernel had to linearly scan all 10,000.</p>
                <p>Linux 2.6 solved this with <code>epoll</code> ($O(1)$ complexity). The application registers sockets with <code>epoll_ctl()</code> once. The kernel maintains an internal Red-Black Tree tracking all monitored sockets and an active Ready List (doubly linked list). When a NIC interrupt occurs, the driver adds only the ready socket to the Ready List. An <code>epoll_wait()</code> call returns immediately in $O(1)$ time containing only sockets with active data.</p>
                <ul>
                    <li><strong>Edge-Triggered (EPOLLET):</strong> Notifies the program only when a socket transitions from unreadable to readable, requiring non-blocking loops until <code>EAGAIN</code>.</li><li><strong>Level-Triggered (Default):</strong> Repeatedly notifies the program as long as data remains in the socket buffer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Complexity: } T_{\text{epoll\_wait}} = \mathcal{O}(N_{\text{ready\_events}}) \ll T_{\text{select/poll}} = \mathcal{O}(N_{\text{total\_monitored}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>TCP Congestion Control: CUBIC vs BBR</h3>
                <p>If all internet endpoints transmitted at maximum network adapter speeds, intermediate routers would experience buffer overflow, dropping millions of packets and causing congestion collapse. TCP Congestion Control dynamically regulates transmission rates.</p>
                <p>Traditional algorithms like TCP Reno and CUBIC are Loss-Based: they probe for bandwidth by continually expanding the congestion window ($cwnd$) until a packet is dropped, treating packet loss as the sole signal of congestion. In modern high-speed networks, packet loss happens late, after deep router buffers fill and cause massive latency spikes (Bufferbloat).</p>
                <ul>
                    <li><strong>TCP CUBIC (Linux Default):</strong> Uses a cubic mathematical function of elapsed time since the last loss event to stabilize transmission rates.</li><li><strong>BBR (Bottleneck Bandwidth and RTT):</strong> Engineered by Google, BBR models the physical network pipe, measuring maximum bottleneck delivery rate and minimum round-trip time directly without needing packet drops.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CUBIC Window: } W(t) = C(t - K)^3 + W_{\text{max}} \quad \longleftrightarrow \quad \text{BBR Rate: } \text{PacingRate} = \text{BtlBw} \times \text{pacing\_gain}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Bandwidth-Delay Product & Bufferbloat</h3>
                <p>The capacity of a network pipe is defined by the Bandwidth-Delay Product (BDP): the volume of data that can be in flight simultaneously across the wire: $\text{BDP} = \text{Bandwidth} \times \text{RTT}$. If the TCP receive window ($rwnd$) is smaller than the BDP, the connection underutilizes the physical wire.</p>
                <p>Bufferbloat occurs when network routers possess excessively large packet buffers. Loss-based congestion algorithms fill these buffers completely, adding hundreds of milliseconds of artificial queuing latency to interactive traffic (gaming, video calls). Operating systems deploy Active Queue Management (AQM) like CoDel (Controlled Delay) and FQ-CoDel to drop or mark packets before buffers bloat.</p>
                <ul>
                    <li><strong>Window Scaling (RFC 1323):</strong> Expands the 16-bit TCP window field to 30 bits, supporting gigabyte in-flight windows.</li><li><strong>FQ-CoDel:</strong> Fair-queuing controlled delay prioritizing small, interactive packets over large bulk downloads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{In-Flight Capacity: } \text{BDP} = \text{Bandwidth (bps)} \times \text{RTT (sec)} \quad (\text{Target } cwnd \ge \text{BDP})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">TCP CUBIC vs BBR Congestion Window & Latency Simulator</div>
            <div class="lab-subtitle">Simulate throughput, congestion window scaling, and queuing latency over high-bandwidth links with loss-based CUBIC vs model-based BBR.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Link Bottleneck Bandwidth (Mbps)</span><span class="ctrl-val" id="osnetworking_l5_c1_val">200 Mbps</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l5_c1" min="50" max="1000" step="50" value="200" oninput="document.getElementById('osnetworking_l5_c1_val').innerText = this.value + ' Mbps'; updateLab_osnetworking_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Congestion Algorithm (1=TCP CUBIC, 2=Google BBR)</span><span class="ctrl-val" id="osnetworking_l5_c2_val">2 algo</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l5_c2_val').innerText = this.value + ' algo'; updateLab_osnetworking_5();">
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
                <div class="ro-label">Network Queuing Latency</div>
                <div class="ro-val" id="osnetworking_l5_r1">2.0 ms (Zero Bufferbloat)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sustained Link Throughput</div>
                <div class="ro-val" id="osnetworking_l5_r2">196.0 Mbps (98.0%)</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l5_q1">
            <div class="quiz-q-text">Why is Linux 'epoll' fundamentally more scalable than legacy 'select()' or 'poll()' for high-concurrency servers (C10K)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q1', 0)">A) epoll returns only active ready sockets in O(1) time via an in-kernel ready list, avoiding the O(N) linear scanning of thousands of idle descriptors</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q1', 1)">B) epoll runs code directly on the network router</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q1', 2)">C) epoll turns off all computer security checks</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q1', 3)">D) epoll only works with up to 10 connections</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l5_q2">
            <div class="quiz-q-text">How does Google's BBR congestion control algorithm fundamentally differ from traditional TCP CUBIC?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q2', 0)">A) BBR builds an explicit physical model of bottleneck bandwidth and minimum RTT, pacing traffic without waiting for packet loss, eliminating bufferbloat</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q2', 1)">B) BBR doubles packet transmission rates every millisecond</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q2', 2)">C) BBR requires all packets to be encrypted with 4096-bit RSA</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q2', 3)">D) BBR only works over mechanical copper cables</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l5_q3">
            <div class="quiz-q-text">What is 'Bufferbloat' in high-speed network engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q3', 0)">A) Excessively large buffers in network routers filling with unpaced packets, causing severe queuing delays of hundreds of milliseconds for interactive traffic</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q3', 1)">B) A physical expansion of silicon RAM chips under heat</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q3', 2)">C) When a computer downloads more data than fits on the SSD</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l5_q3', 3)">D) A software bug that duplicates files on the desktop</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Networking Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of epoll event multiplexing, TCP CUBIC vs BBR congestion mechanics, and Bandwidth-Delay Product bufferbloat mitigation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: KERNEL BYPASS & EBPF PROGRAMMABLE NETWORKING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Kernel Bypass & eBPF Programmable Networking</div>
            <div class="level-subtitle">Evaluate eXpress Data Path (XDP), in-kernel eBPF packet filtering, and user-space zero-copy AF_XDP.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Kernel Networking Bottleneck at 100GbE</h3>
                <p>At 100-gigabit line rate, an Ethernet link can carry up to 148.8 million minimum-sized (64-byte) packets per second. That leaves the operating system precisely 6.72 nanoseconds to process each packet before the next packet arrives.</p>
                <p>A single processor memory read to DRAM takes 60 to 80 nanoseconds. The standard Linux kernel network stack spends hundreds of nanoseconds per packet: allocating <code>sk_buff</code> structs, managing locks, firing interrupts, traversing Netfilter hooks, and copying data to user space. To handle 100GbE to 800GbE, modern OSes must bypass or accelerate the kernel.</p>
                <ul>
                    <li><strong>Nanosecond Budget:</strong> 6.72 nanoseconds per packet at 100GbE; standard kernel stack overhead is &gt;200 nanoseconds.</li><li><strong>Bottleneck Culprits:</strong> Interrupt storm handling, dynamic buffer allocation, and cross-layer memory copying.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{budget}} = \frac{1}{\text{Packet Rate}} = \frac{1}{148.8 \times 10^6 \text{ pps}} \approx 6.72 \text{ ns per packet}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>eXpress Data Path (XDP) & In-Kernel eBPF</h3>
                <p>eXpress Data Path (XDP) provides high-performance, programmable packet processing directly inside the Linux kernel. XDP executes sandboxed eBPF (extended Berkeley Packet Filter) bytecode at the lowest possible software level: directly inside the network driver's RX ring buffer before the kernel ever allocates an <code>sk_buff</code>.</p>
                <p>When a packet arrives in the DMA ring, the CPU executes the verified eBPF program in a few nanoseconds. The program inspects packet headers and returns an immediate verdict: <code>XDP_DROP</code> (instantly discarding DDoS packets), <code>XDP_TX</code> (bouncing the packet out another port for load balancing), or <code>XDP_PASS</code> (passing it up to the standard Linux stack).</p>
                <ul>
                    <li><strong>Sub-Microsecond Line Rate:</strong> Dropping up to 24 million packets per second per CPU core with zero memory allocation.</li><li><strong>In-Kernel Verification:</strong> The eBPF static verifier mathematically guarantees that XDP programs cannot crash, loop infinitely, or corrupt memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{XDP Verdict} \in \{\text{XDP\_DROP}, \text{XDP\_TX}, \text{XDP\_REDIRECT}, \text{XDP\_PASS}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>AF_XDP: High-Speed Zero-Copy Sockets</h3>
                <p>While frameworks like DPDK achieve high performance by completely taking over the network hardware in user space, they disconnect the device from standard Linux tools (<code>ip</code>, <code>tcpdump</code>, <code>iptables</code>). AF_XDP (Address Family XDP) provides the best of both worlds.</p>
                <p>AF_XDP introduces a new socket address family designed for ultra-high-speed packet transfer. It sets up a shared memory buffer pool (UMEM) between user space and the kernel. Using XDP redirect rules, raw packet payloads are placed directly into user-space UMEM frames via lockless ring buffers with zero intermediate copies and zero kernel transitions.</p>
                <ul>
                    <li><strong>UMEM Architecture:</strong> Pre-allocated contiguous memory slab registered with the kernel, split into fixed-size packet frames.</li><li><strong>Coexistence with Linux:</strong> Standard applications can use AF_XDP on specific queues while normal Linux networking runs on others.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AF\_XDP Overhead: } T_{\text{copy}} = 0 \text{ ns} \quad (\text{Direct Hardware-to-User DMA Ring Buffers})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">XDP in-Driver Packet Filter vs Standard Netfilter Simulator</div>
            <div class="lab-subtitle">Simulate DDoS mitigation throughput and CPU load when filtering packet floods via standard Linux Netfilter vs XDP in-driver eBPF.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attack Flood Volume (Mpps)</span><span class="ctrl-val" id="osnetworking_l6_c1_val">30 Mpps</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l6_c1" min="5" max="80" step="5" value="30" oninput="document.getElementById('osnetworking_l6_c1_val').innerText = this.value + ' Mpps'; updateLab_osnetworking_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Filter Architecture (1=Standard Netfilter iptables, 2=In-Driver XDP eBPF)</span><span class="ctrl-val" id="osnetworking_l6_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l6_c2_val').innerText = this.value + ' mode'; updateLab_osnetworking_6();">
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
                <div class="ro-label">Packets Successfully Dropped</div>
                <div class="ro-val" id="osnetworking_l6_r1">30.0 Mpps (Wire Rate)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Host CPU Consumption</div>
                <div class="ro-val" id="osnetworking_l6_r2">12.5 % (Kernel Intact)</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l6_q1">
            <div class="quiz-q-text">Why does the standard Linux kernel network stack experience severe packet drops under 100GbE line-rate traffic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q1', 0)">A) At 100GbE, packets arrive every 6.7 nanoseconds; allocating 'sk_buff' structures and traversing kernel layers exceeds this time budget by an order of magnitude</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q1', 1)">B) Because 100GbE cables only work with Windows</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q1', 2)">C) Because the CPU shuts off when network speeds exceed 10Gbps</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q1', 3)">D) Because 100GbE network packets are too small to be seen</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l6_q2">
            <div class="quiz-q-text">At what point in the network stack does eXpress Data Path (XDP) execute eBPF bytecode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q2', 0)">A) Directly inside the network interface driver's RX ring buffer before the kernel ever allocates a socket buffer (sk_buff)</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q2', 1)">B) Inside the user's web browser JavaScript engine</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q2', 2)">C) At the remote destination server</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q2', 3)">D) On the hard drive controller</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l6_q3">
            <div class="quiz-q-text">What is the primary operational advantage of AF_XDP zero-copy sockets over user-space frameworks like DPDK?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q3', 0)">A) AF_XDP delivers bare-metal wire-speed packet processing into user space while seamlessly coexisting with standard Linux network management tools</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q3', 1)">B) AF_XDP works without network cables</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q3', 2)">C) AF_XDP converts all network traffic into video streams</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l6_q3', 3)">D) AF_XDP eliminates the need for an IP address</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Networking Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of eXpress Data Path (XDP) in-driver architectures, in-kernel eBPF packet acceleration, and AF_XDP zero-copy sockets.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: TERABIT CLOUD NETWORKS & RDMA OS STACKS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Terabit Cloud Networks & RDMA OS Stacks</div>
            <div class="level-subtitle">Architect Remote Direct Memory Access (RoCE v2), SmartNIC / DPU offloading, and autonomous congestion routing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Remote Direct Memory Access (RDMA & RoCE v2)</h3>
                <p>In modern distributed AI training clusters scaling across thousands of GPU accelerators, training large language models requires exabytes of tensor exchange. Traditional TCP socket networking introduces unacceptable microsecond latency spikes and burns valuable host CPU cores on packet serialization.</p>
                <p>Remote Direct Memory Access (RDMA) allows the network adapter of Server A to read or write directly into the physical memory of Server B across the data center network with zero host CPU involvement on either end. RDMA over Converged Ethernet (RoCE v2) encapsulates InfiniBand transport packets inside UDP/IP, delivering sub-2-microsecond latencies.</p>
                <ul>
                    <li><strong>Kernel Bypass & Zero-Copy:</strong> Hardware queue pairs (QP) mapped directly to user space, eliminating all OS interrupts and copying.</li><li><strong>One-Sided Operations:</strong> <code>RDMA_WRITE</code> and <code>RDMA_READ</code> executed entirely by the remote NIC without interrupting remote CPU execution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{RDMA\_latency}} \approx 1.2\text{--}2.5\,\mu\text{s} \ll T_{\text{TCP/IP\_network}} \approx 35\text{--}100\,\mu\text{s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>SmartNICs & Data Processing Units (DPUs)</h3>
                <p>As cloud networks reach 200Gbps to 800Gbps, processing network virtualization, software-defined overlay routing (Geneve/VxLAN), firewall rules, and line-rate encryption (IPsec / TLS) consumes up to 30% of a cloud server's host CPU cores—a multi-billion-dollar infrastructure tax known as the Datacenter Tax.</p>
                <p>SmartNICs and Data Processing Units (DPUs, such as NVIDIA BlueField or AMD Pensando) offload the entire operating system network stack to a dedicated System-on-Chip (SoC) embedded directly on the network card. The DPU runs its own embedded Linux OS, executing virtual switches, hardware firewalls, and NVMe-oF storage targets with zero host CPU overhead.</p>
                <ul>
                    <li><strong>Infrastructure Offload:</strong> Reclaiming 100% of host CPU execution cores for billable customer workloads.</li><li><strong>Hardware Accelerated P4/OVS:</strong> In-hardware packet flow classification and encryption executing at wire speed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Host CPU Reclaim: } \Delta \text{CPU} = 20\text{--}30\% \quad (\text{Dedicated Embedded DPU Silicon Offload})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Network Stacks & Fellow Honors</h3>
                <p>In hyperscale AI networks with millions of optical links, transient congestion and packet pause storms (PFC deadlock) can stall training clusters costing millions of dollars per day. Autonomous operating system network stacks integrate in-hardware reinforcement learning controllers.</p>
                <p>The autonomous network controller continuously monitors queuing telemetry (INT - In-band Network Telemetry) and packet round-trip deviations. It dynamically switches between multiple multipath routes (ECMP), throttles sender pacing before queue buildup occurs, and routes around failing optical links with zero dropped packets.</p>
                <ul>
                    <li><strong>PFC Deadlock Prevention:</strong> Autonomous telemetry detecting circular pause frames and breaking buffer deadlocks in microseconds.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging RDMA hardware fabrics, DPU offloads, and autonomous congestion engineering.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} P_{\text{flow\_starvation}}(t) = 0 \quad (\text{Deterministic Line-Rate Telemetry Control})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">RDMA vs TCP Inter-Node Cluster Latency Optimizer</div>
            <div class="lab-subtitle">Simulate end-to-end distributed tensor exchange latency and CPU core consumption when comparing TCP sockets vs RoCE v2 RDMA.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Node Bandwidth (Gbps)</span><span class="ctrl-val" id="osnetworking_l7_c1_val">100 Gbps</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l7_c1" min="25" max="400" step="25" value="100" oninput="document.getElementById('osnetworking_l7_c1_val').innerText = this.value + ' Gbps'; updateLab_osnetworking_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transport Protocol (1=Kernel TCP Stack, 2=RoCE v2 RDMA Kernel Bypass)</span><span class="ctrl-val" id="osnetworking_l7_c2_val">2 proto</span></div>
                    <input type="range" class="ctrl-slider" id="osnetworking_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('osnetworking_l7_c2_val').innerText = this.value + ' proto'; updateLab_osnetworking_7();">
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
                <div class="ro-label">End-to-End Transfer Latency</div>
                <div class="ro-val" id="osnetworking_l7_r1">1.8 μs (Sub-2μs RDMA)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Host CPU Utilization</div>
                <div class="ro-val" id="osnetworking_l7_r2">0.0 % (Zero Host CPU)</div>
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
        <div class="quiz-q-wrap" id="q-osnetworking_l7_q1">
            <div class="quiz-q-text">What fundamental operational capability distinguishes Remote Direct Memory Access (RDMA) from traditional TCP/IP networking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q1', 0)">A) RDMA allows network adapters to read and write directly to the physical memory of a remote server with zero host CPU involvement on either machine</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q1', 1)">B) RDMA only operates over underwater fiber cables</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q1', 2)">C) RDMA eliminates the need for electrical power</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q1', 3)">D) RDMA converts all network packets into text files</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l7_q2">
            <div class="quiz-q-text">Why are Data Processing Units (DPUs / SmartNICs) being deployed across hyperscale cloud data centers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q2', 0)">A) To offload virtualization, overlay routing, firewalls, and encryption from host CPUs to dedicated on-NIC silicon, reclaiming up to 30% of host compute</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q2', 1)">B) To display 8K video on server monitors</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q2', 2)">C) To replace server power supplies with solar panels</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q2', 3)">D) To convert Ethernet signals into radio FM broadcasts</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-osnetworking_l7_q3">
            <div class="quiz-q-text">How do autonomous operating system network stacks prevent PFC (Priority Flow Control) deadlocks in RDMA clusters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q3', 0)">A) By continuously analyzing In-band Network Telemetry (INT) and dynamically rerouting flows before circular pause buffers form</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q3', 1)">B) By turning off the power to the entire data center</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q3', 2)">C) By dropping all network packets permanently</button>                <button class="quiz-option" onclick="checkQuiz('osnetworking_l7_q3', 3)">D) By formatting the server hard drives</button>
            </div>
            <div class="quiz-explanation" id="exp-osnetworking_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Networking Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to RDMA hardware fabrics, DPU infrastructure offload, and autonomous telemetry-driven networking.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnetw7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Operating System Networking & Network Fabrics Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-NETW-L1-00000000-VERIFIED</div>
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
    "osnetworking_l1_q1": {
        "correct": 0,
        "exp": "Packet switching multiplexes bandwidth efficiently and isolates transmission errors to individual dropped packets rather than whole files."
    },
    "osnetworking_l1_q2": {
        "correct": 0,
        "exp": "MAC addresses identify physical network hardware on a local link (Layer 2); IP addresses route packets across interconnected networks (Layer 3)."
    },
    "osnetworking_l1_q3": {
        "correct": 0,
        "exp": "A network socket represents an endpoint of a two-way communication link, uniquely identified by an IP address paired with a port number."
    },
    "osnetworking_l2_q1": {
        "correct": 0,
        "exp": "TCP provides guaranteed delivery, retransmission, and in-order byte streams; UDP provides lightweight datagrams without delivery guarantees."
    },
    "osnetworking_l2_q2": {
        "correct": 0,
        "exp": "sk_buff provides pre-allocated headroom; layers prepend headers by adjusting the data pointer backward (skb_push()) without reallocations."
    },
    "osnetworking_l2_q3": {
        "correct": 0,
        "exp": "The client sends SYN (0.5 RTT), receives SYN-ACK (1.0 RTT), and sends ACK with HTTP request data, arriving at the server at 1.5 RTT."
    },
    "osnetworking_l3_q1": {
        "correct": 0,
        "exp": "listen() transitions a bound socket into passive mode, preparing the kernel SYN and Accept queues to receive incoming handshakes."
    },
    "osnetworking_l3_q2": {
        "correct": 0,
        "exp": "SYN cookies encode connection state mathematically into the TCP sequence number, eliminating state allocation until a valid ACK returns."
    },
    "osnetworking_l3_q3": {
        "correct": 0,
        "exp": "Non-blocking sockets never sleep; if no data is available, they return immediately with an EAGAIN / EWOULDBLOCK error code."
    },
    "osnetworking_l4_q1": {
        "correct": 0,
        "exp": "The Longest Prefix Match rule dictates that the route matching the largest number of network prefix bits is selected."
    },
    "osnetworking_l4_q2": {
        "correct": 0,
        "exp": "POSTROUTING is the final hook point in the packet processing chain, where Source NAT (SNAT / Masquerading) is applied."
    },
    "osnetworking_l4_q3": {
        "correct": 0,
        "exp": "conntrack tracks bidirectional network flows, enabling stateful firewalling where return packets belonging to established sessions are automatically permitted."
    },
    "osnetworking_l5_q1": {
        "correct": 0,
        "exp": "select and poll linearly scan all $N$ file descriptors on every wake-up; epoll maintains a ready list, returning only descriptors with pending events in $O(1)$."
    },
    "osnetworking_l5_q2": {
        "correct": 0,
        "exp": "CUBIC treats packet loss as the sole signal of congestion; BBR dynamically measures bottleneck bandwidth and min RTT to pace packets cleanly."
    },
    "osnetworking_l5_q3": {
        "correct": 0,
        "exp": "Bufferbloat is high latency caused by loss-based TCP algorithms filling oversized router buffers, introducing massive queuing delays."
    },
    "osnetworking_l6_q1": {
        "correct": 0,
        "exp": "At 100GbE, packets arrive faster than DRAM access latency (6.72ns); traditional sk_buff allocation and lock overhead completely overwhelm the CPU."
    },
    "osnetworking_l6_q2": {
        "correct": 0,
        "exp": "XDP runs in the driver before sk_buff allocation, making decisions (drop, redirect, transmit) in nanoseconds with zero memory allocation."
    },
    "osnetworking_l6_q3": {
        "correct": 0,
        "exp": "AF_XDP achieves zero-copy line rate while retaining integration with Linux ecosystem routing, control planes, and management utilities."
    },
    "osnetworking_l7_q1": {
        "correct": 0,
        "exp": "RDMA enables one-sided hardware memory transfers directly between network adapters, bypassing host OS kernels and achieving sub-2-microsecond latencies."
    },
    "osnetworking_l7_q2": {
        "correct": 0,
        "exp": "DPUs reclaim the 'datacenter tax' by offloading network virtualization, security, and storage protocol stacks onto dedicated on-card processors."
    },
    "osnetworking_l7_q3": {
        "correct": 0,
        "exp": "Autonomous network stacks observe telemetry in real time, detecting microsecond queuing bottlenecks and rerouting paths to eliminate buffer deadlocks."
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
        "title": "Networking Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of network packet switching, MAC vs IP addressing, and port/socket abstractions."
    },
    "2": {
        "title": "Networking Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of TCP/IP protocol encapsulation, TCP 3-way handshakes vs UDP datagrams, and Linux sk_buff buffer architectures."
    },
    "3": {
        "title": "Networking Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of the BSD Sockets API, kernel connection backlog queues, SYN cookie defenses, and non-blocking I/O multiplexing."
    },
    "4": {
        "title": "Networking Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of kernel IP routing tables, Netfilter five-hook architectures, stateful connection tracking, and Network Address Translation."
    },
    "5": {
        "title": "Networking Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of epoll event multiplexing, TCP CUBIC vs BBR congestion mechanics, and Bandwidth-Delay Product bufferbloat mitigation."
    },
    "6": {
        "title": "Networking Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of eXpress Data Path (XDP) in-driver architectures, in-kernel eBPF packet acceleration, and AF_XDP zero-copy sockets."
    },
    "7": {
        "title": "Networking Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to RDMA hardware fabrics, DPU infrastructure offload, and autonomous telemetry-driven networking."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsnetw' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-NETW-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_osnetworking_1() {

                    var sizeKb = parseFloat(document.getElementById('osnetworking_l1_c1').value);
                    var mtu = parseFloat(document.getElementById('osnetworking_l1_c2').value);
                    var totalBytes = sizeKb * 1024;
                    var headerBytes = 14 + 20 + 20 + 4; // Eth + IP + TCP + FCS = 58 B
                    var maxPayloadPerPacket = mtu - 40; // MTU - IP/TCP headers
                    var packets = Math.ceil(totalBytes / maxPayloadPerPacket);
                    var totalWireBytes = totalBytes + (packets * headerBytes);
                    var eff = ((totalBytes / totalWireBytes) * 100).toFixed(1);
                    document.getElementById('osnetworking_l1_r1').innerText = packets.toLocaleString() + ' Packets';
                    document.getElementById('osnetworking_l1_r2').innerText = eff + ' % (Header Overhead: ' + (packets * headerBytes / 1024).toFixed(1) + ' KB)';
                
}
function updateLab_osnetworking_2() {

                    var rtt = parseFloat(document.getElementById('osnetworking_l2_c1').value);
                    var loss = parseFloat(document.getElementById('osnetworking_l2_c2').value);
                    var ttfb = (rtt * 1.5).toFixed(1);
                    if (loss > 0) {
                        var retryPenalty = (loss * 0.1 * 1000).toFixed(0);
                        ttfb = (parseFloat(ttfb) + parseFloat(retryPenalty)).toFixed(1);
                    }
                    document.getElementById('osnetworking_l2_r1').innerText = ttfb + ' ms (1.5 RTTs)';
                    document.getElementById('osnetworking_l2_r2').innerText = 'SYN(1000) -> SYN-ACK(5000, 1001) -> ACK(5001)';
                
}
function updateLab_osnetworking_3() {

                    var rate = parseFloat(document.getElementById('osnetworking_l3_c1').value);
                    var synCookies = parseInt(document.getElementById('osnetworking_l3_c2').value, 10);
                    if (synCookies === 1) {
                        var dropPct = Math.min(100, Math.round(rate * 1.5));
                        var success = (100 - dropPct).toFixed(1);
                        document.getElementById('osnetworking_l3_r1').innerText = '100% EXHAUSTED (Queue Overflow)';
                        document.getElementById('osnetworking_l3_r2').innerText = success + ' % (Legitimate Connections Dropped)';
                    } else {
                        document.getElementById('osnetworking_l3_r1').innerText = '0% Used (Stateless SYN Cookie Encoding)';
                        document.getElementById('osnetworking_l3_r2').innerText = '100.0 % (Immune to SYN Flood)';
                    }
                
}
function updateLab_osnetworking_4() {

                    var flow = parseInt(document.getElementById('osnetworking_l4_c1').value, 10);
                    var state = parseInt(document.getElementById('osnetworking_l4_c2').value, 10);
                    var path = flow === 1 ? 'PREROUTING -> LOCAL_IN -> Socket' : 'PREROUTING -> FORWARD -> POSTROUTING';
                    var cState = state === 1 ? 'NEW: Allocating Conntrack Hash Entry' : 'ESTABLISHED: Fast Path (Bypass Rule Evaluation)';
                    document.getElementById('osnetworking_l4_r1').innerText = path;
                    document.getElementById('osnetworking_l4_r2').innerText = cState;
                
}
function updateLab_osnetworking_5() {

                    var bw = parseFloat(document.getElementById('osnetworking_l5_c1').value);
                    var algo = parseInt(document.getElementById('osnetworking_l5_c2').value, 10);
                    var rttMs = 30;
                    if (algo === 1) {
                        var queueLat = (rttMs + 180).toFixed(1);
                        var cubicThroughput = (bw * 0.88).toFixed(1);
                        document.getElementById('osnetworking_l5_r1').innerText = queueLat + ' ms (Bufferbloat Induced)';
                        document.getElementById('osnetworking_l5_r2').innerText = cubicThroughput + ' Mbps (Loss Sawtooth)';
                    } else {
                        var bbrThroughput = (bw * 0.98).toFixed(1);
                        document.getElementById('osnetworking_l5_r1').innerText = '2.0 ms (Min RTT Maintained)';
                        document.getElementById('osnetworking_l5_r2').innerText = bbrThroughput + ' Mbps (Pacing Model)';
                    }
                
}
function updateLab_osnetworking_6() {

                    var mpps = parseFloat(document.getElementById('osnetworking_l6_c1').value);
                    var mode = parseInt(document.getElementById('osnetworking_l6_c2').value, 10);
                    if (mode === 1) {
                        var maxCap = 4.2;
                        var dropped = Math.min(maxCap, mpps);
                        document.getElementById('osnetworking_l6_r1').innerText = dropped.toFixed(1) + ' Mpps (System Frozen / Collapsed)';
                        document.getElementById('osnetworking_l6_r2').innerText = '100.0 % (100% CPU in SoftIRQ/sk_buff)';
                    } else {
                        var cpuPct = ((mpps / 80) * 32).toFixed(1);
                        document.getElementById('osnetworking_l6_r1').innerText = mpps.toFixed(1) + ' Mpps (Full Wire-Speed XDP_DROP)';
                        document.getElementById('osnetworking_l6_r2').innerText = cpuPct + ' % CPU (Zero sk_buff Overhead)';
                    }
                
}
function updateLab_osnetworking_7() {

                    var bw = parseFloat(document.getElementById('osnetworking_l7_c1').value);
                    var proto = parseInt(document.getElementById('osnetworking_l7_c2').value, 10);
                    if (proto === 1) {
                        var lat = (bw > 100 ? 45 : 65).toFixed(1);
                        var cpu = Math.min(100, Math.round(bw * 0.45));
                        document.getElementById('osnetworking_l7_r1').innerText = lat + ' μs (Kernel Context Latency)';
                        document.getElementById('osnetworking_l7_r2').innerText = cpu + ' % Host CPU Consumed';
                    } else {
                        document.getElementById('osnetworking_l7_r1').innerText = '1.8 μs (Direct Hardware RDMA)';
                        document.getElementById('osnetworking_l7_r2').innerText = '0.0 % (100% Zero Host CPU Offload)';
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
    updateLab_osnetworking_1();
    updateLab_osnetworking_2();
    updateLab_osnetworking_3();
    updateLab_osnetworking_4();
    updateLab_osnetworking_5();
    updateLab_osnetworking_6();
    updateLab_osnetworking_7();
    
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
