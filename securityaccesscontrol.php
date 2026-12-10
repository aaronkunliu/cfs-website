<?php
// CFS Security and Access Control
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Security and Access Control | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Security and Access Control: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete discipline of operating system security: DAC vs MAC, Bell-LaPadula multilevel security, SELinux Type Enforcement, W^X/NX bit, ASLR, KPTI speculative side-channel mitigations, POSIX capabilities, seccomp-bpf, TPM 2.0, Secure Boot, LUKS, Intel SGX/SEV confidential computing, and CHERI hardware capabilities.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/securityaccesscontrol.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Security and Access Control | CFS Masterclasses">
    <meta property="og:description" content="The complete discipline of operating system security: DAC vs MAC, Bell-LaPadula multilevel security, SELinux Type Enforcement, W^X/NX bit, ASLR, KPTI speculative side-channel mitigations, POSIX capabilities, seccomp-bpf, TPM 2.0, Secure Boot, LUKS, Intel SGX/SEV confidential computing, and CHERI hardware capabilities.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/securityaccesscontrol.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/securityaccesscontrol.php" style="color: #76b900; font-weight: 700;">Security and Access Control <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From UNIX Permissions & SELinux to ASLR, TPM 2.0, Enclaves & CHERI Capabilities
    </div>
    <h1>Security and Access Control</h1>
    <p>The complete discipline of operating system security: DAC vs MAC, Bell-LaPadula multilevel security, SELinux Type Enforcement, W^X/NX bit, ASLR, KPTI speculative side-channel mitigations, POSIX capabilities, seccomp-bpf, TPM 2.0, Secure Boot, LUKS, Intel SGX/SEV confidential computing, and CHERI hardware capabilities.</p>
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

<!-- LEVEL 1: KEEPING COMPUTERS AND DATA SAFE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Keeping Computers and Data Safe</div>
            <div class="level-subtitle">Discover how operating systems authenticate users, guard private files, and enforce digital boundaries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Why Operating Systems Need Security</h3>
                <p>A modern computer is an interconnected digital vault holding personal communications, financial transactions, proprietary source code, and operating system credentials. Without security mechanisms, any downloaded script or shared network device could silently read and alter all stored information.</p>
                <p>Computer security rests on the CIA Triad: Confidentiality (only authorized entities can read data), Integrity (data cannot be altered by unauthorized parties), and Availability (authorized users have timely access to resources). The operating system kernel is the primary enforcer of all three principles.</p>
                <ul>
                    <li><strong>Authentication:</strong> Verifying who a user or process is (passwords, cryptographic keys, biometrics).</li><li><strong>Authorization:</strong> Verifying what an authenticated user or process is permitted to access or execute.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Security Policy: } \text{Access Granted} \iff \text{AuthN}(\text{Subject}) \land \text{AuthZ}(\text{Subject}, \text{Object}, \text{Action})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Users, Groups & The Superuser (Root)</h3>
                <p>Every user on an operating system is assigned a numerical User Identifier (UID) and belongs to one or more Groups identified by Group Identifiers (GIDs). When a user logs in, the kernel attaches their UID and GID list to the Process Control Block of their initial login shell.</p>
                <p>On UNIX systems, UID 0 is designated as the Superuser (root). The root user possesses omnipotent privileges: it can bypass all standard permission checks, mount filesystems, load kernel modules, and terminate any running process. Modern security engineering strives to minimize root execution.</p>
                <ul>
                    <li><strong>UID 0 (Root):</strong> Unrestricted administrative privilege overriding standard DAC permission masks.</li><li><strong>Principle of Least Privilege:</strong> Every program and user must operate using the minimal set of privileges necessary to complete its task.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Security Credential: } \text{Cred} = \{\text{UID}, \text{GID}, [\text{Supplementary GIDs}], \text{EUID}, \text{EGID}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>File Permissions & Access Control Bits</h3>
                <p>Every file and directory in a filesystem is protected by a nine-bit permission mask divided into three distinct classes: Owner (User), Group, and Others (World). For each class, three basic operations are governed: Read (<code>r</code> = 4), Write (<code>w</code> = 2), and Execute (<code>x</code> = 1).</p>
                <p>Permissions are expressed in octal notation (e.g., <code>chmod 755 script.sh</code> grants full rwx to the owner, and read/execute to group and others). On directories, the Execute bit (<code>x</code>) has special meaning: it grants search permission, allowing the user to enter the folder and traverse its subpaths.</p>
                <ul>
                    <li><strong>Permission Triplet:</strong> Binary octal representation: $755_8 = 111\_101\_101_2$ (<code>rwxr-xr-x</code>).</li><li><strong>Search Permission:</strong> Without execute (<code>x</code>) permission on a directory, files inside cannot be accessed even if the files themselves are readable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mode Bitmask } M = (\text{User} \ll 6) \mid (\text{Group} \ll 3) \mid \text{Others} \quad (M \in [000_8, 777_8])$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">UNIX File Permission Bitmask & Access Gate Simulator</div>
            <div class="lab-subtitle">Calculate octal permission bitmasks and verify access authorization (Read, Write, Execute) across User, Group, and Others.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Owner Permission (0=None, 4=R, 6=RW, 7=RWX)</span><span class="ctrl-val" id="securityaccesscontrol_l1_c1_val">7 octal</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l1_c1" min="0" max="7" step="1" value="7" oninput="document.getElementById('securityaccesscontrol_l1_c1_val').innerText = this.value + ' octal'; updateLab_securityaccesscontrol_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Others Permission (0=None, 4=R, 5=RX, 7=RWX)</span><span class="ctrl-val" id="securityaccesscontrol_l1_c2_val">4 octal</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l1_c2" min="0" max="7" step="1" value="4" oninput="document.getElementById('securityaccesscontrol_l1_c2_val').innerText = this.value + ' octal'; updateLab_securityaccesscontrol_1();">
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
                <div class="ro-label">Octal Mode String</div>
                <div class="ro-val" id="securityaccesscontrol_l1_r1">0754 (-rwxr-xr--)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Public Access Gate</div>
                <div class="ro-val" id="securityaccesscontrol_l1_r2">Read-Only Granted</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l1_q1">
            <div class="quiz-q-text">What is the difference between Authentication and Authorization in computer security?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q1', 0)">A) Authentication verifies identity (who you are); Authorization verifies permissions (what you are allowed to access)</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q1', 1)">B) Authentication is used only on hard drives, while Authorization is used on RAM</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q1', 2)">C) Authentication is written in C, while Authorization is written in Python</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q1', 3)">D) There is no difference; they are exact synonyms</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l1_q2">
            <div class="quiz-q-text">What octal permission value grants the file owner read/write/execute (<code>rwx</code>), and grants group and others read-only (<code>r--</code>)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q2', 0)">A) 744 (rwxr--r--)</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q2', 1)">B) 777</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q2', 2)">C) 644</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q2', 3)">D) 500</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l1_q3">
            <div class="quiz-q-text">What does the execute permission bit (<code>x</code>) signify when applied to a directory in a UNIX filesystem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q3', 0)">A) It grants traverse/search permission, allowing processes to enter the directory and resolve subpaths</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q3', 1)">B) It runs all files in the directory as background scripts</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q3', 2)">C) It deletes the directory when the user logs out</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l1_q3', 3)">D) It encrypts the folder contents with AES</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Security and Access Control Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of the CIA security triad, user/group IDs, and UNIX file permission bitmasks.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ACCESS CONTROL MODELS: DAC VS MAC -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Access Control Models: DAC vs MAC</div>
            <div class="level-subtitle">Analyze Discretionary Access Control vulnerabilities, Bell-LaPadula multilevel security, and SELinux Type Enforcement.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Discretionary Access Control (DAC) & Privilege Escalation</h3>
                <p>Standard UNIX permissions implement Discretionary Access Control (DAC). In DAC, the individual owner of an object has complete discretion over who can access it. If Alice owns <code>report.doc</code>, Alice can run <code>chmod 777</code> to make it publicly readable and writable by anyone.</p>
                <p>The fatal weakness of DAC is vulnerability to Trojan horses and privilege escalation. If an administrator executes a downloaded utility that contains malicious code, that code executes with full administrative authority, modifying system files and exfiltrating data. The setuid bit (<code>chmod +s</code>) creates further attack surfaces if setuid root binaries contain bugs.</p>
                <ul>
                    <li><strong>Discretionary Weakness:</strong> Object owners can inadvertently or maliciously grant access to untrusted third parties.</li><li><strong>Setuid Risk:</strong> Programs running with elevated Effective UID (EUID=0) can be hijacked via environment variables or buffer overflows.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DAC Rule: } \text{Owner}(O) == S \implies S \text{ can set } \mathcal{P}(O) \text{ arbitrarily}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Mandatory Access Control (MAC) & Multilevel Security</h3>
                <p>In military, enterprise, and high-assurance systems, DAC is inadequate. Mandatory Access Control (MAC) enforces system-wide security rules governed by a central security policy that neither individual users nor program owners can alter or override.</p>
                <p>Classic MAC implements Multilevel Security (MLS) formal models. The Bell-LaPadula model enforces confidentiality: 'No Read Up' (a Secret user cannot read Top Secret data) and 'No Write Down' (a Top Secret user cannot write data into Secret files, preventing covert data leakage). The Biba Integrity model enforces the inverse: 'No Read Down' and 'No Write Up' to prevent data contamination.</p>
                <ul>
                    <li><strong>Bell-LaPadula (Confidentiality):</strong> Simple Security Property (No Read Up) + Star Property (No Write Down).</li><li><strong>Biba Model (Integrity):</strong> Simple Integrity Property (No Read Down) + Star Integrity Property (No Write Up).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bell-LaPadula: } \text{Read}(S, O) \iff L(S) \ge L(O) \quad \land \quad \text{Write}(S, O) \iff L(S) \le L(O)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>SELinux & AppArmor: Type Enforcement in Practice</h3>
                <p>Linux provides production MAC via the Linux Security Modules (LSM) framework, powering SELinux (developed by the NSA and Red Hat) and AppArmor (Canonical/SUSE).</p>
                <p>SELinux implements Type Enforcement (TE). Every process runs in a specific security Domain (e.g., <code>httpd_t</code>), and every file is assigned a Type (e.g., <code>httpd_sys_content_t</code>). Even if an attacker gains root inside the Apache web server, the SELinux kernel policy strictly forbids <code>httpd_t</code> from accessing <code>/etc/shadow</code> or <code>/home</code>, confining the attacker to their sandbox.</p>
                <ul>
                    <li><strong>Security Context:</strong> Structured labels: <code>system_u:system_r:httpd_t:s0</code> (user:role:type:mls_level).</li><li><strong>Default Deny:</strong> Any operation not explicitly permitted by a loaded policy rule is blocked and audited in <code>/var/log/audit/audit.log</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Allow Rule: } \text{allow } \text{source\_type } \text{target\_type} : \text{class } \{\text{permissions}\};$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Bell-LaPadula vs Biba Multi-Level Security Policy Simulator</div>
            <div class="lab-subtitle">Evaluate data read and write requests across classification levels (Unclassified, Confidential, Secret, Top Secret) under Bell-LaPadula vs Biba.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subject Clearance Level (1=Unclass, 2=Conf, 3=Secret, 4=TopSecret)</span><span class="ctrl-val" id="securityaccesscontrol_l2_c1_val">3 level</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l2_c1" min="1" max="4" step="1" value="3" oninput="document.getElementById('securityaccesscontrol_l2_c1_val').innerText = this.value + ' level'; updateLab_securityaccesscontrol_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Object Classification</span><span class="ctrl-val" id="securityaccesscontrol_l2_c2_val">4 level</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l2_c2" min="1" max="4" step="1" value="4" oninput="document.getElementById('securityaccesscontrol_l2_c2_val').innerText = this.value + ' level'; updateLab_securityaccesscontrol_2();">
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
                <div class="ro-label">Bell-LaPadula Read Authorization</div>
                <div class="ro-val" id="securityaccesscontrol_l2_r1">Denied (No Read Up)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Bell-LaPadula Write Authorization</div>
                <div class="ro-val" id="securityaccesscontrol_l2_r2">Granted (No Write Down)</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l2_q1">
            <div class="quiz-q-text">What is the primary operational difference between Discretionary Access Control (DAC) and Mandatory Access Control (MAC)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q1', 0)">A) In DAC, individual file owners can grant permissions at their discretion; in MAC, central kernel security policy strictly dictates access regardless of user intent</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q1', 1)">B) DAC only works on Windows, while MAC only works on Apple macOS</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q1', 2)">C) DAC encrypts files, while MAC decrypts files</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q1', 3)">D) MAC requires all users to have physical security badges</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l2_q2">
            <div class="quiz-q-text">What does the 'No Write Down' (Star Property) in the Bell-LaPadula confidentiality model enforce?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q2', 0)">A) A subject at a higher clearance level cannot write information into a lower classification object, preventing secret data from leaking down</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q2', 1)">B) Users cannot type text downwards on the screen</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q2', 2)">C) The hard drive heads cannot move toward the bottom of the platter</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q2', 3)">D) Low-privilege users cannot write to the root directory</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l2_q3">
            <div class="quiz-q-text">How does SELinux Type Enforcement protect a Linux server if a web server daemon (running as root) is hijacked by a remote exploit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q3', 0)">A) The web server process runs in domain 'httpd_t'; the kernel policy prevents 'httpd_t' from reading <code>/etc/shadow</code> or executing shells even with root UID</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q3', 1)">B) It turns off the web server computer immediately</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q3', 2)">C) It automatically emails the police</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l2_q3', 3)">D) It reboots the server into safe mode</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Security and Access Control Level 2 Certificate</h4>
            <p>Conferred for mastery of DAC vs MAC access control models, formal Bell-LaPadula rules, and SELinux Type Enforcement domains.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HARDWARE-ENFORCED MEMORY PROTECTION & PRIVILEGES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Hardware-Enforced Memory Protection & Privileges</div>
            <div class="level-subtitle">Examine the NX/W^X bit, Address Space Layout Randomization (ASLR), KPTI, and speculative side-channel attacks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The No-Execute (NX) Bit & W^X Protections</h3>
                <p>Classic buffer overflow attacks (like the Morris Worm of 1988) exploited a fundamental flaw in early CPU architectures: the lack of hardware distinction between data memory and code memory. Attackers overflowed stack buffers, wrote executable shellcode into the stack, and overwrote return pointers to execute it.</p>
                <p>Modern CPUs introduced the No-Execute bit (NX bit on AMD64, XD Execute Disable on Intel, XN Never on ARM) in Page Table Entries. Combined with operating system Write XOR Execute (W^X) policies, memory can be writable or executable, but NEVER both simultaneously. Stacks and heaps are marked non-executable.</p>
                <ul>
                    <li><strong>PTE Bit 63 (NX):</strong> If set, any CPU instruction fetch from that physical page triggers an immediate page fault exception.</li><li><strong>W^X Invariant:</strong> Eliminates classic stack-based and heap-based code injection attacks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardware Permission: } \text{Page} \subseteq (\text{Writable} \oplus \text{Executable})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Address Space Layout Randomization (ASLR)</h3>
                <p>When NX prevented attackers from executing injected shellcode, hackers developed Return-Oriented Programming (ROP): stitching together existing snippets of legitimate machine instructions ('gadgets' ending in <code>ret</code>) located in loaded C libraries (like <code>libc</code>).</p>
                <p>Operating systems counter ROP attacks using Address Space Layout Randomization (ASLR). On every program execution, the kernel randomizes the base virtual addresses of the stack, heap, memory-mapped shared libraries, and the executable code itself (Position Independent Executables / PIE). An attacker guessing an address hits unmapped space and crashes with a SIGSEGV.</p>
                <ul>
                    <li><strong>Entropy Bits:</strong> 64-bit systems provide 28 to 36 bits of ASLR entropy, requiring billions of attempts to guess correctly.</li><li><strong>PIE Binaries:</strong> Compiling programs with <code>-fPIE</code> enables the binary text segment itself to be loaded at random base addresses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VA}_{\text{target}} = \text{Base}_{\text{random}} + \text{Offset}_{\text{function}} \quad (\text{Entropy } H \ge 32 \text{ bits})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Kernel Page Table Isolation (KPTI) & Speculative Execution</h3>
                <p>Historically, kernels mapped the entire kernel address space into the upper half of every user process's page table, protected by the Supervisor bit. This allowed system calls to execute without reloading CR3 and flushing the TLB.</p>
                <p>In 2018, researchers discovered Meltdown and Spectre: speculative execution and out-of-order execution in CPUs could be tricked into reading supervisor memory and leaking data through cache timing side channels. Operating systems deployed Kernel Page Table Isolation (KPTI): user processes now possess page tables containing only user memory and minimal stub trampolines.</p>
                <ul>
                    <li><strong>Meltdown Vulnerability:</strong> CPU out-of-order execution reading kernel data before permission checks complete, leaking bytes via L1 cache lines.</li><li><strong>KPTI Defense:</strong> Dual page tables per process: user mode page table completely unmaps all sensitive kernel data structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{KPTI Dual CR3: } \text{CR3}_{\text{user}} \cap \text{Memory}_{\text{kernel}} \equiv \emptyset \quad (\text{Zero Speculative Leakage})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">ASLR Entropy & ROP Gadget Attack Feasibility Calculator</div>
            <div class="lab-subtitle">Simulate brute-force guessing probabilities against 32-bit vs 64-bit Address Space Layout Randomization (ASLR) entropy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ASLR Architecture (1=32-Bit 16-bit Entropy, 2=64-Bit 32-bit Entropy)</span><span class="ctrl-val" id="securityaccesscontrol_l3_c1_val">2 arch</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('securityaccesscontrol_l3_c1_val').innerText = this.value + ' arch'; updateLab_securityaccesscontrol_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exploit Attempts Rate (attempts/sec)</span><span class="ctrl-val" id="securityaccesscontrol_l3_c2_val">100 att/s</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l3_c2" min="10" max="1000" step="50" value="100" oninput="document.getElementById('securityaccesscontrol_l3_c2_val').innerText = this.value + ' att/s'; updateLab_securityaccesscontrol_3();">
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
                <div class="ro-label">Total Possible Base Addresses</div>
                <div class="ro-val" id="securityaccesscontrol_l3_r1">4.29 Billion States</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Expected Time to Successful Guess</div>
                <div class="ro-val" id="securityaccesscontrol_l3_r2">1.36 Years (Intractable)</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l3_q1">
            <div class="quiz-q-text">What security invariant is enforced by Write XOR Execute (W^X / NX bit)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q1', 0)">A) Memory pages can be writable or executable, but never both simultaneously, preventing shellcode injection into stacks or heaps</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q1', 1)">B) The CPU can only execute code on Tuesdays</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q1', 2)">C) All passwords must be encrypted using exclusive-OR</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q1', 3)">D) Hard drives cannot write numbers larger than 10</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l3_q2">
            <div class="quiz-q-text">How does Address Space Layout Randomization (ASLR) disrupt Return-Oriented Programming (ROP) attacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q2', 0)">A) It randomizes the base virtual addresses of libraries, stack, and code on every run, preventing attackers from predicting the locations of ROP gadget instructions</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q2', 1)">B) It deletes all C libraries from the system</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q2', 2)">C) It renames all functions to random numbers</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q2', 3)">D) It converts all return instructions into jump instructions</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l3_q3">
            <div class="quiz-q-text">Why was Kernel Page Table Isolation (KPTI) implemented in response to the Meltdown hardware vulnerability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q3', 0)">A) To completely remove kernel memory mappings from the user-space page table, preventing speculative execution from leaking kernel data across cache timing channels</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q3', 1)">B) To allow user applications to run faster than the kernel</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q3', 2)">C) To compress the kernel into 16 kilobytes</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l3_q3', 3)">D) To turn off CPU speculative execution permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Security and Access Control Level 3 Certificate</h4>
            <p>Conferred for mastery of hardware memory protections, NX bit enforcement, ASLR entropy mathematics, and KPTI speculative side-channel mitigations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: POSIX CAPABILITIES, SECCOMP & SANDBOXING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">POSIX Capabilities, Seccomp & Sandboxing</div>
            <div class="level-subtitle">Analyze granular privilege splitting via POSIX capabilities, seccomp-bpf syscall filtering, and Landlock sandboxing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Splitting Root: POSIX Capabilities</h3>
                <p>Historically, UNIX security was binary: a process either had UID 0 (all-powerful root) or normal user privileges. If a network daemon like <code>ntpd</code> needed only to bind to privileged port 123, it had to run as full root, exposing the entire system if compromised.</p>
                <p>Linux POSIX Capabilities divide all-powerful root authority into roughly 40 distinct, fine-grained privileges. A program can be granted <code>CAP_NET_BIND_SERVICE</code> (allowing binding to ports &lt;1024) without granting <code>CAP_SYS_ADMIN</code>, <code>CAP_CHOWN</code>, or the ability to load kernel modules.</p>
                <ul>
                    <li><strong>Capability Sets:</strong> Permitted, Effective, Inheritable, Bounding, and Ambient sets attached to each task.</li><li><strong>Dropping Privileges:</strong> Daemons initialize hardware, drop all unneeded capabilities permanently via <code>cap_set_proc()</code>, and continue execution safely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Privilege: } \text{Root Authority} \equiv \bigcup_{i=1}^{41} \text{CAP}_i \quad (\text{Deconstructed Granular Security})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Seccomp-BPF System Call Filtering</h3>
                <p>The Linux kernel exposes over 450 distinct system calls. Even if an application is restricted by file permissions, access to complex system calls (like <code>ptrace</code>, <code>bpf</code>, or <code>io_uring</code>) exposes massive kernel attack surface if vulnerabilities exist in those subsystems.</p>
                <p>Secure Computing Mode with Berkeley Packet Filter (Seccomp-BPF) allows a process to define an in-kernel filter program. When the process invokes any system call, the kernel runs the BPF bytecode program, which evaluates syscall numbers and arguments, immediately returning <code>SECCOMP_RET_ALLOW</code>, <code>SECCOMP_RET_ERRNO</code>, or terminating the process with <code>SIGSYS</code>.</p>
                <ul>
                    <li><strong>Web Browser Sandboxing:</strong> Google Chrome renderers use seccomp-bpf to block all syscalls except <code>read</code>, <code>write</code>, <code>exit</code>, and IPC pipes.</li><li><strong>One-Way Trapdoor:</strong> Once enabled with <code>PR_SET_NO_NEW_PRIVS</code>, seccomp filters cannot be disabled or weakened by child processes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall Trap: } \text{BPF\_Filter}(\text{nr}, \text{args}) \in \{\text{ALLOW}, \text{KILL\_PROCESS}, \text{ERRNO}(EPERM)\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Landlock: Unprivileged Sandboxing</h3>
                <p>Historically, configuring mandatory access controls or sandboxes required root administrative privileges. In 2021, the Linux kernel merged Landlock, an unprivileged access control system.</p>
                <p>Using Landlock, any ordinary user application (a document viewer, music player, or compression tool) can restrict its own access to the filesystem. The application defines a ruleset (e.g., allow read access only to <code>/home/user/music</code>) and enforces it via <code>landlock_restrict_self()</code>. Even if exploited, the process cannot access other files.</p>
                <ul>
                    <li><strong>Unprivileged Enactment:</strong> Software authors can sandbox their applications directly without requiring system administrator intervention.</li><li><strong>Stackable Rulesets:</strong> Multiple Landlock layers combine monotonically; each layer can only restrict rights, never expand them.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rights}(P_{\text{new}}) = \text{Rights}(P_{\text{old}}) \cap \text{Ruleset}_{\text{Landlock}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">POSIX Capabilities vs Full Root Vulnerability Simulator</div>
            <div class="lab-subtitle">Simulate system compromise blast radius when an exploited daemon runs under full Root UID 0 vs fine-grained POSIX Capabilities.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Daemon Execution Mode (1=Full Root UID 0, 2=POSIX CAP_NET_BIND_SERVICE)</span><span class="ctrl-val" id="securityaccesscontrol_l4_c1_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l4_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('securityaccesscontrol_l4_c1_val').innerText = this.value + ' mode'; updateLab_securityaccesscontrol_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Seccomp-BPF Syscall Filter (1=Disabled, 2=Enabled Strictly)</span><span class="ctrl-val" id="securityaccesscontrol_l4_c2_val">2 filter</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l4_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('securityaccesscontrol_l4_c2_val').innerText = this.value + ' filter'; updateLab_securityaccesscontrol_4();">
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
                <div class="ro-label">Host Compromise Blast Radius</div>
                <div class="ro-val" id="securityaccesscontrol_l4_r1">Confined to Sandbox (Zero Privilege)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Available Kernel Syscalls</div>
                <div class="ro-val" id="securityaccesscontrol_l4_r2">12 Allowed / 450 Blocked</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l4_q1">
            <div class="quiz-q-text">What problem do POSIX Capabilities solve in Linux operating system administration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q1', 0)">A) They decompose monolithic root superuser power into fine-grained distinct privileges, preventing compromised daemons from having total control</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q1', 1)">B) They increase the screen brightness of laptop displays</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q1', 2)">C) They allow programs to compile without errors</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q1', 3)">D) They eliminate the need for computer power supplies</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l4_q2">
            <div class="quiz-q-text">How does Seccomp-BPF protect web browsers and containers from zero-day kernel vulnerabilities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q2', 0)">A) It runs an in-kernel BPF filter on every system call, blocking unused and dangerous syscalls before kernel code executes</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q2', 1)">B) It scans all internet web pages for spelling errors</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q2', 2)">C) It deletes the web browser history on every click</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q2', 3)">D) It converts all network packets into PNG images</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l4_q3">
            <div class="quiz-q-text">What distinguishes Linux Landlock from traditional security mechanisms like SELinux?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q3', 0)">A) Landlock allows unprivileged user applications to restrict their own access to filesystems and resources without requiring root privileges</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q3', 1)">B) Landlock requires physical keypads on the computer chassis</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q3', 2)">C) Landlock only operates on mainframe computers</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l4_q3', 3)">D) Landlock is written in Python instead of C</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Security and Access Control Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of POSIX capability architectures, in-kernel Seccomp-BPF syscall filtering, and Landlock unprivileged sandboxing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CRYPTOGRAPHIC INTEGRITY, TPM & MEASURED SECURE BOOT -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Cryptographic Integrity, TPM & Measured Secure Boot</div>
            <div class="level-subtitle">Examine the Hardware Root of Trust, TPM 2.0 PCR registers, UEFI Secure Boot signature chains, and LUKS encryption.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Hardware Root of Trust & TPM 2.0</h3>
                <p>Software cannot secure itself if the underlying hardware or boot firmware has been compromised by an evil maid attack or rootkit. Hardware security begins with a Hardware Root of Trust: an immutable, tamper-resistant silicon security microchip called the Trusted Platform Module (TPM 2.0).</p>
                <p>The TPM contains cryptographic engines (RSA, ECC, SHA-256), a permanent Endorsement Key (EK) burned into silicon during manufacturing, and a bank of Platform Configuration Registers (PCRs). PCRs cannot be set arbitrarily; they can only be 'extended' via cryptographic hashes: $\text{PCR} \leftarrow \text{SHA256}(\text{PCR} \parallel \text{NewData})$.</p>
                <ul>
                    <li><strong>PCR Extension:</strong> Mathematically guarantees that any modification to boot code changes the final PCR value.</li><li><strong>Cryptographic Sealing:</strong> Secrets (like disk encryption keys) are sealed to specific PCR states and unseal only if firmware is untampered.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PCR}_{\text{new}} = \mathcal{H}(\text{PCR}_{\text{old}} \parallel \mathcal{H}(\text{BootStage}))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>UEFI Secure Boot & The Chain of Trust</h3>
                <p>UEFI Secure Boot establishes an unbroken chain of cryptographic signature verifications from motherboard power-on to user space. The motherboard SPI flash holds the Platform Key (PK) and Key Exchange Keys (KEK), which authenticate the Authorized Signature Database (<code>db</code>) and Forbidden Signature Database (<code>dbx</code>).</p>
                <p>When the system boots, the UEFI firmware checks the cryptographic signature of the bootloader (e.g., <code>shim.efi</code> signed by Microsoft CA). The bootloader verifies the kernel binary signature. The kernel verifies kernel module signatures. If any stage fails verification or matches a blacklisted hash in <code>dbx</code>, execution halts immediately.</p>
                <ul>
                    <li><strong>Chain of Verification:</strong> Silicon ROM &rarr; UEFI Firmware &rarr; Shim Bootloader &rarr; GRUB &rarr; Kernel &rarr; Driver Modules.</li><li><strong>Revocation Database (<code>dbx</code>):</strong> Globally synchronized blacklist of compromised bootloaders and revoked signing certificates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Boot Permitted} \iff \text{VerifySig}(\text{Binary}, \text{db}) \land \mathcal{H}(\text{Binary}) \notin \text{dbx}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>dm-crypt, LUKS & Full Disk Encryption</h3>
                <p>If a laptop is stolen, physical possession allows attackers to mount the SSD in another machine and read raw sectors directly, bypassing all operating system login passwords. Full Disk Encryption (FDE) protects data at rest.</p>
                <p>Linux implements FDE via the <code>dm-crypt</code> Device Mapper target and the Linux Unified Key Setup (LUKS) standard. <code>dm-crypt</code> sits between the block layer and physical storage, encrypting and decrypting 4KB sectors transparently using hardware AES-NI instructions in XTS mode (AES-XTS-256).</p>
                <ul>
                    <li><strong>AES-XTS Mode:</strong> IEEE 1619 standard preventing ciphertext manipulation across sector offsets.</li><li><strong>TPM Auto-Unseal:</strong> LUKS disk encryption keys sealed to TPM PCR registers, booting automatically only on authorized hardware.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ciphertext } C = \text{AES-XTS}_{K_1, K_2}(P, \text{SectorNumber}) \quad (\text{Hardware AES-NI Encrypted})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">TPM PCR Measurement & Secure Boot Chain Simulator</div>
            <div class="lab-subtitle">Simulate cryptographic hash chaining across UEFI, bootloader, and kernel stages, and observe PCR sealing of LUKS disk keys.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kernel Firmware Integrity (1=Authentic Signed, 2=Tampered Binary)</span><span class="ctrl-val" id="securityaccesscontrol_l5_c1_val">1 state</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l5_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('securityaccesscontrol_l5_c1_val').innerText = this.value + ' state'; updateLab_securityaccesscontrol_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>TPM PCR Validation</span><span class="ctrl-val" id="securityaccesscontrol_l5_c2_val">1 check</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l5_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('securityaccesscontrol_l5_c2_val').innerText = this.value + ' check'; updateLab_securityaccesscontrol_5();">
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
                <div class="ro-label">Chain of Trust Status</div>
                <div class="ro-val" id="securityaccesscontrol_l5_r1">VERIFIED (Signature Valid)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">LUKS Disk Encryption Key</div>
                <div class="ro-val" id="securityaccesscontrol_l5_r2">UNSEALED (Boot Continues)</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l5_q1">
            <div class="quiz-q-text">How do TPM 2.0 Platform Configuration Registers (PCRs) mathematically guarantee boot integrity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q1', 0)">A) PCRs cannot be overwritten directly; they can only be 'extended' with SHA-256 hashes of executed boot code, producing a deterministic cumulative hash</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q1', 1)">B) PCRs are made of indestructible titanium</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q1', 2)">C) PCRs store copies of all user passwords in plaintext</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q1', 3)">D) PCRs turn off the motherboard clock</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l5_q2">
            <div class="quiz-q-text">What is the primary role of the UEFI Secure Boot 'dbx' database?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q2', 0)">A) It acts as a cryptographic revocation list (blacklist) storing hashes and certificates of known vulnerable or malicious bootloaders</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q2', 1)">B) It stores graphics drivers for high-resolution displays</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q2', 2)">C) It holds a backup copy of the operating system kernel</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q2', 3)">D) It tracks battery health statistics</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l5_q3">
            <div class="quiz-q-text">Why does dm-crypt LUKS use AES-XTS mode rather than standard AES-CBC or AES-ECB for full disk encryption?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q3', 0)">A) AES-XTS incorporates the physical sector number (tweak) into encryption, preventing identical plaintext sectors from producing identical ciphertext</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q3', 1)">B) AES-XTS is 100 times faster than all other ciphers</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q3', 2)">C) AES-XTS does not require a secret key</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l5_q3', 3)">D) AES-XTS only works on mechanical hard drives</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Security and Access Control Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of TPM 2.0 cryptographic PCR sealing, UEFI Secure Boot chains of trust, and dm-crypt LUKS full disk encryption.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HARDWARE ENCLAVES & CONFIDENTIAL COMPUTING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Hardware Enclaves & Confidential Computing</div>
            <div class="level-subtitle">Evaluate Intel SGX, AMD SEV-SNP, ARM TrustZone, and hardware memory encryption engines in cloud computing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Confidential Computing & Hardware Security Enclaves</h3>
                <p>In public cloud platforms, companies run sensitive workloads on third-party hardware. Even if data is encrypted in transit (TLS) and at rest (LUKS), data in use must be decrypted in physical RAM. A malicious hypervisor administrator, compromised host OS kernel, or rogue cloud employee could dump memory and steal private keys.</p>
                <p>Confidential Computing protects data in use through Hardware Security Enclaves: Intel Software Guard Extensions (SGX), AMD Secure Encrypted Virtualization (SEV-SNP), and ARM Confidential Compute Architecture (CCA). Enclaves create encrypted memory execution domains that the host kernel and hypervisor cannot read.</p>
                <ul>
                    <li><strong>Zero Host Trust:</strong> Even Ring 0 supervisor kernels and Ring -1 hypervisors are locked out of enclave memory.</li><li><strong>Memory Encryption Engine (MEE):</strong> Dedicated hardware on the CPU memory controller encrypting data lines with AES before writing to RAM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Host Memory Dump}(A_{\text{enclave}}) \longrightarrow \text{Random Ciphertext } \mathcal{E}_{K_{\text{hardware}}}(P)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Hardware Remote Attestation</h3>
                <p>How does a client know that their sensitive code is actually running inside a genuine hardware enclave and not an emulated simulator operated by an attacker? The answer is Hardware Remote Attestation.</p>
                <p>The CPU hardware generates an unforgeable cryptographic Report containing a measurement (SHA-256 hash) of the code loaded into the enclave, signed by an asymmetrical private key burned into the CPU silicon during manufacturing. A remote verifier validates the signature against Intel/AMD root certificate authorities.</p>
                <ul>
                    <li><strong>Enclave Measurement (MRENCLAVE):</strong> Cryptographic hash of all code and initial data pages committed to the enclave.</li><li><strong>Attestation Evidence:</strong> Hardware-signed quote verifying authentic silicon state and firmware patch levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attestation Quote: } \text{Sign}_{K_{\text{chip\_fused}}}(\text{MRENCLAVE} \parallel \text{UserPayload} \parallel \text{SecurityVersion})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Microarchitectural Side-Channel Mitigations</h3>
                <p>While hardware enclaves encrypt physical bus memory, they share the physical CPU silicon execution core with untrusted host software: L1/L2 caches, Branch Target Buffers (BTBs), and execution pipelines. This creates vulnerabilities to microarchitectural side-channel attacks.</p>
                <p>Techniques like Prime+Probe, Flush+Reload, and Branch Target Injection monitor cache line eviction timings to infer secret cryptographic keys without directly reading enclave memory. Modern operating systems and enclave runtimes deploy hardware cache partitioning, speculative load barriers (<code>lfence</code>), and constant-time algorithmic libraries.</p>
                <ul>
                    <li><strong>Cache Eviction Timing:</strong> Measuring cache access cycles (4 cycles vs 120 cycles) to deduce victim memory access patterns.</li><li><strong>Hardware Enclave Mitigations:</strong> Core pinning, hyper-threading disabling, and cache allocation technology (CAT) page isolation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{cache}} = T_{\text{miss}} (120 \text{ cycles}) - T_{\text{hit}} (4 \text{ cycles}) \approx 116 \text{ clock cycle timing leak}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Hardware Enclave Memory Encryption Simulator</div>
            <div class="lab-subtitle">Simulate memory line encryption and observe how hypervisor memory dumps receive only encrypted ciphertext from secure enclaves.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Host Execution Privilege (1=Compromised Root Kernel, 2=Hostile Hypervisor)</span><span class="ctrl-val" id="securityaccesscontrol_l6_c1_val">2 role</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l6_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('securityaccesscontrol_l6_c1_val').innerText = this.value + ' role'; updateLab_securityaccesscontrol_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hardware Enclave Protection (1=Disabled, 2=AMD SEV-SNP Active)</span><span class="ctrl-val" id="securityaccesscontrol_l6_c2_val">2 state</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('securityaccesscontrol_l6_c2_val').innerText = this.value + ' state'; updateLab_securityaccesscontrol_6();">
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
                <div class="ro-label">Host Memory Snooping Result</div>
                <div class="ro-val" id="securityaccesscontrol_l6_r1">Encrypted Ciphertext (Inaccessible)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Encryption Latency Penalty</div>
                <div class="ro-val" id="securityaccesscontrol_l6_r2">2.1 ns (AES-XTS Engine)</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l6_q1">
            <div class="quiz-q-text">What fundamental protection does Confidential Computing provide over traditional encryption at rest and in transit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q1', 0)">A) It protects data in use by executing code inside hardware-encrypted enclaves that even the host OS kernel and hypervisor cannot inspect</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q1', 1)">B) It makes the computer immune to physical theft</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q1', 2)">C) It replaces all passwords with facial recognition</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q1', 3)">D) It prevents software from containing syntax bugs</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l6_q2">
            <div class="quiz-q-text">What is Hardware Remote Attestation in enclave architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q2', 0)">A) A cryptographic proof signed by a private key fused into CPU silicon, proving to a remote party that code is running in a genuine hardware enclave</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q2', 1)">B) A physical warranty certificate mailed to the customer</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q2', 2)">C) An automated phone call made by the computer</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q2', 3)">D) A method to print documents wirelessly</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l6_q3">
            <div class="quiz-q-text">How do Flush+Reload and Prime+Probe side-channel attacks extract secrets from hardware enclaves?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q3', 0)">A) By measuring subtle nanosecond timing differences in CPU cache line access times to deduce which memory locations the enclave accessed</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q3', 1)">B) By breaking AES encryption via brute-force guessing</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q3', 2)">C) By physically cutting the CPU silicon die with a diamond blade</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l6_q3', 3)">D) By intercepting Wi-Fi radio frequencies</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Security and Access Control Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of confidential computing enclaves (SGX, SEV-SNP), hardware remote attestation, and microarchitectural side-channel defenses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ZERO-TRUST MICROSEGMENTATION & CAPABILITY KERNELS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Zero-Trust Microsegmentation & Capability Kernels</div>
            <div class="level-subtitle">Architect CHERI capability hardware, memory safety verification, and autonomous zero-trust operating system sentinels.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>CHERI: Capability Hardware Enhanced RISC Instructions</h3>
                <p>For fifty years, memory safety bugs (buffer overflows, use-after-free, double-free) have accounted for roughly 70% of all critical operating system vulnerabilities. While modern memory-safe languages (like Rust) help, billions of lines of legacy C/C++ operating system code remain vulnerable.</p>
                <p>Developed by the University of Cambridge and SRI International, CHERI extends CPU Instruction Set Architectures (ISA) by replacing ordinary raw integer pointers with hardware-enforced Capabilities. A CHERI capability is a 128-bit fat pointer containing a 64-bit virtual address plus unforgeable hardware bounds (base, length), permissions (read, write, execute), and a 1-bit out-of-band architectural tag.</p>
                <ul>
                    <li><strong>Tag Bit in Silicon:</strong> Hardware DRAM tag bit cleared if software attempts to forge or tamper with capability bits.</li><li><strong>Spatial & Temporal Safety:</strong> Hardware traps any attempt to dereference a pointer outside its allocated bounds in a single clock cycle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CHERI Cap } \mathcal{C} = \{\text{Tag (1 bit)}, \text{Base (64b)}, \text{Length (64b)}, \text{Perms (16b)}, \text{Cursor (64b)}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Zero-Trust Kernel Microsegmentation</h3>
                <p>Traditional kernels assume perimeter security: once code enters Ring 0, all kernel functions trust each other. A vulnerability in a Bluetooth driver can immediately corrupt file system memory tables or hijack scheduling structures.</p>
                <p>Zero-Trust Operating Systems enforce continuous mutual authentication between internal kernel subsystems. Using CHERI hardware compartmentalization and micro-domains, device drivers run with mutually exclusive memory caps. The network subsystem cannot execute file system memory, and inter-subsystem calls require cryptographic RPC validation.</p>
                <ul>
                    <li><strong>Micro-Domain Isolation:</strong> Subsystems partitioned into hardware-isolated compartments with sub-nanosecond domain crossing.</li><li><strong>Least Privilege in Ring 0:</strong> Eliminating the concept of a single omnipotent supervisor address space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zero Trust: } \forall (S_1, S_2) \in \text{Subsystems}, \quad \text{Access}(S_1, S_2) \iff \text{ValidCap}(S_1 \to S_2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Security Sentinels & Fellow Honors</h3>
                <p>Next-generation autonomous operating systems deploy in-kernel neural behavioral sentinels backed by eBPF telemetry hooks. The sentinel observes thousands of microarchitectural signals per second: syscall transition rates, branch misprediction spikes, and anomalous memory page fault bursts.</p>
                <p>When an autonomous sentinel detects an active exploit payload or zero-day memory attack, it dynamically quarantines the affected thread, freezes its memory image for forensic analysis, isolates the peripheral bus lane, and patches the vulnerability via in-memory JIT micro-sandboxes without rebooting.</p>
                <ul>
                    <li><strong>eBPF Behavioral Monitoring:</strong> In-kernel telemetry analyzing execution patterns in real time with zero syscall overhead.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging CHERI capability hardware, zero-trust microsegmentation, and autonomous security.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} P_{\text{breach\_containment}}(t) = 1.000000 \quad (\text{Deterministic Threat Quarantine})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">CHERI Hardware Capability Bounds Violation Detector</div>
            <div class="lab-subtitle">Simulate hardware-enforced pointer bounds checks and observe how CHERI silicon traps buffer overflows in single clock cycles.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buffer Allocation Size (Bytes)</span><span class="ctrl-val" id="securityaccesscontrol_l7_c1_val">64 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l7_c1" min="16" max="256" step="16" value="64" oninput="document.getElementById('securityaccesscontrol_l7_c1_val').innerText = this.value + ' bytes'; updateLab_securityaccesscontrol_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Write Offset Attempt (Bytes)</span><span class="ctrl-val" id="securityaccesscontrol_l7_c2_val">80 offset</span></div>
                    <input type="range" class="ctrl-slider" id="securityaccesscontrol_l7_c2" min="32" max="512" step="16" value="80" oninput="document.getElementById('securityaccesscontrol_l7_c2_val').innerText = this.value + ' offset'; updateLab_securityaccesscontrol_7();">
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
                <div class="ro-label">CHERI Hardware Tag & Bounds Check</div>
                <div class="ro-val" id="securityaccesscontrol_l7_r1">TRAP: Out-of-Bounds Violation</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Traditional C / x86 Architecture</div>
                <div class="ro-val" id="securityaccesscontrol_l7_r2">SILENT CORRUPTION (Buffer Overflow)</div>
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
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l7_q1">
            <div class="quiz-q-text">What fundamental breakthrough does CHERI (Capability Hardware Enhanced RISC Instructions) provide to prevent memory safety exploits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q1', 0)">A) It replaces raw integer pointers with hardware-enforced 128-bit capabilities containing unforgeable bounds and permissions verified in silicon on every access</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q1', 1)">B) It deletes all pointers from C programs</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q1', 2)">C) It slows down the CPU when writing memory</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q1', 3)">D) It requires all programs to be written in binary machine code</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l7_q2">
            <div class="quiz-q-text">In a Zero-Trust kernel microsegmentation architecture, how do internal kernel subsystems interact?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q2', 0)">A) Subsystems execute in hardware-isolated micro-domains, requiring verified capabilities and cryptographic RPC validation for cross-domain calls</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q2', 1)">B) All subsystems share one large global variable table</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q2', 2)">C) Subsystems can only communicate by writing files to disk</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q2', 3)">D) Only one subsystem is allowed to execute per hour</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-securityaccesscontrol_l7_q3">
            <div class="quiz-q-text">How does an autonomous in-kernel security sentinel handle an active zero-day attack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q3', 0)">A) It detects anomalous execution telemetry via eBPF, dynamically quarantines the compromised thread, and applies live micro-sandboxes without rebooting</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q3', 1)">B) It formats the motherboard BIOS immediately</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q3', 2)">C) It shuts down the electrical grid</button>                <button class="quiz-option" onclick="checkQuiz('securityaccesscontrol_l7_q3', 3)">D) It converts user files into audio files</button>
            </div>
            <div class="quiz-explanation" id="exp-securityaccesscontrol_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Security and Access Control Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to CHERI capability hardware, zero-trust kernel microsegmentation, and autonomous security sentinels.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssecac7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Operating System Security & Cryptographic Systems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-SECAC-L1-00000000-VERIFIED</div>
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
    "securityaccesscontrol_l1_q1": {
        "correct": 0,
        "exp": "Authentication proves a subject's identity (e.g., login password); Authorization evaluates permissions against system access control policies."
    },
    "securityaccesscontrol_l1_q2": {
        "correct": 0,
        "exp": "Owner rwx = 4+2+1 = 7; Group r-- = 4; Others r-- = 4; resulting in octal mode 744."
    },
    "securityaccesscontrol_l1_q3": {
        "correct": 0,
        "exp": "On directories, the execute bit (x) allows path traversal (cd) and access to metadata of files inside the directory."
    },
    "securityaccesscontrol_l2_q1": {
        "correct": 0,
        "exp": "DAC allows owners to set permissions arbitrarily; MAC enforces central non-bypassable rules based on labels and security domains."
    },
    "securityaccesscontrol_l2_q2": {
        "correct": 0,
        "exp": "'No Write Down' prevents a Top Secret entity from writing classified information into a Secret or Unclassified document, preventing data leakage."
    },
    "securityaccesscontrol_l2_q3": {
        "correct": 0,
        "exp": "SELinux confines domains: even with UID 0 (root), a compromised daemon in httpd_t cannot access types forbidden by policy (e.g., shadow_t)."
    },
    "securityaccesscontrol_l3_q1": {
        "correct": 0,
        "exp": "W^X ensures memory pages containing program code are read-only, and data pages (stack/heap) cannot be executed by the CPU."
    },
    "securityaccesscontrol_l3_q2": {
        "correct": 0,
        "exp": "ROP relies on known memory addresses to chain machine code snippets; ASLR randomizes base addresses, causing blind jumps to crash the program."
    },
    "securityaccesscontrol_l3_q3": {
        "correct": 0,
        "exp": "KPTI separates user and kernel page tables so that when user code runs, sensitive kernel data is not mapped in the hardware page table at all."
    },
    "securityaccesscontrol_l4_q1": {
        "correct": 0,
        "exp": "Capabilities split root authority into ~40 discrete rights (like CAP_NET_BIND_SERVICE), adhering to the principle of least privilege."
    },
    "securityaccesscontrol_l4_q2": {
        "correct": 0,
        "exp": "Seccomp-BPF restricts the syscall attack surface; programs running under seccomp can only invoke a pre-approved whitelist of system calls."
    },
    "securityaccesscontrol_l4_q3": {
        "correct": 0,
        "exp": "Landlock is unprivileged; any application can sandbox its own process tree without administrative root configuration."
    },
    "securityaccesscontrol_l5_q1": {
        "correct": 0,
        "exp": "PCR extension ($PCR_{new} = H(PCR_{old} \\parallel H(Data))$) ensures that modifying any stage of the boot code alters the final register state, preventing key unsealing."
    },
    "securityaccesscontrol_l5_q2": {
        "correct": 0,
        "exp": "The dbx database stores revoked certificates and malicious binary hashes; any binary matching dbx is immediately blocked from execution."
    },
    "securityaccesscontrol_l5_q3": {
        "correct": 0,
        "exp": "AES-XTS is the IEEE standard for storage encryption; its sector tweak ensures that identical plaintext at different sector offsets produces unique ciphertext."
    },
    "securityaccesscontrol_l6_q1": {
        "correct": 0,
        "exp": "Confidential computing secures data *in use*; hardware memory encryption prevents root host OS or hypervisor compromises from reading enclave memory."
    },
    "securityaccesscontrol_l6_q2": {
        "correct": 0,
        "exp": "Remote attestation provides cryptographic verification that software is executing within an authentic silicon enclave matching a precise measurement."
    },
    "securityaccesscontrol_l6_q3": {
        "correct": 0,
        "exp": "Cache side-channel attacks observe cache hit vs miss timing (4 cycles vs 120 cycles) to deduce memory access patterns and reconstruct secret keys."
    },
    "securityaccesscontrol_l7_q1": {
        "correct": 0,
        "exp": "CHERI extends the CPU ISA with hardware capabilities: pointers contain verified bounds and permission bits, trapping overflows in silicon."
    },
    "securityaccesscontrol_l7_q2": {
        "correct": 0,
        "exp": "Zero-trust kernels eliminate unconstrained Ring 0 trust, partitioning drivers and subsystems into isolated capability-bounded micro-domains."
    },
    "securityaccesscontrol_l7_q3": {
        "correct": 0,
        "exp": "Autonomous sentinels use in-kernel eBPF telemetry to detect anomalies, instantly isolating threats and applying hot-patches without system downtime."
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
        "title": "Security and Access Control Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of the CIA security triad, user/group IDs, and UNIX file permission bitmasks."
    },
    "2": {
        "title": "Security and Access Control Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of DAC vs MAC access control models, formal Bell-LaPadula rules, and SELinux Type Enforcement domains."
    },
    "3": {
        "title": "Security and Access Control Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of hardware memory protections, NX bit enforcement, ASLR entropy mathematics, and KPTI speculative side-channel mitigations."
    },
    "4": {
        "title": "Security and Access Control Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of POSIX capability architectures, in-kernel Seccomp-BPF syscall filtering, and Landlock unprivileged sandboxing."
    },
    "5": {
        "title": "Security and Access Control Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of TPM 2.0 cryptographic PCR sealing, UEFI Secure Boot chains of trust, and dm-crypt LUKS full disk encryption."
    },
    "6": {
        "title": "Security and Access Control Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of confidential computing enclaves (SGX, SEV-SNP), hardware remote attestation, and microarchitectural side-channel defenses."
    },
    "7": {
        "title": "Security and Access Control Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to CHERI capability hardware, zero-trust kernel microsegmentation, and autonomous security sentinels."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfssecac' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-SECAC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_securityaccesscontrol_1() {

                    var u = parseInt(document.getElementById('securityaccesscontrol_l1_c1').value, 10);
                    var o = parseInt(document.getElementById('securityaccesscontrol_l1_c2').value, 10);
                    var g = 5;
                    var octal = '0' + u + g + o;
                    var decode = function(val) {
                        return (val & 4 ? 'r' : '-') + (val & 2 ? 'w' : '-') + (val & 1 ? 'x' : '-');
                    };
                    var permStr = '-' + decode(u) + decode(g) + decode(o);
                    var publicAuth = o >= 6 ? 'Read/Write (Hazardous)' : (o >= 4 ? 'Read-Only (Protected)' : 'Blocked (Private)');
                    document.getElementById('securityaccesscontrol_l1_r1').innerText = octal + ' (' + permStr + ')';
                    document.getElementById('securityaccesscontrol_l1_r2').innerText = publicAuth;
                
}
function updateLab_securityaccesscontrol_2() {

                    var sub = parseInt(document.getElementById('securityaccesscontrol_l2_c1').value, 10);
                    var obj = parseInt(document.getElementById('securityaccesscontrol_l2_c2').value, 10);
                    var readAuth = sub >= obj ? 'Granted (Sub >= Obj)' : 'DENIED (No Read Up Violation)';
                    var writeAuth = sub <= obj ? 'Granted (Sub <= Obj)' : 'DENIED (No Write Down Leakage)';
                    document.getElementById('securityaccesscontrol_l2_r1').innerText = readAuth;
                    document.getElementById('securityaccesscontrol_l2_r2').innerText = writeAuth;
                
}
function updateLab_securityaccesscontrol_3() {

                    var arch = parseInt(document.getElementById('securityaccesscontrol_l3_c1').value, 10);
                    var rate = parseFloat(document.getElementById('securityaccesscontrol_l3_c2').value);
                    var entropyBits = arch === 1 ? 16 : 32;
                    var states = Math.pow(2, entropyBits);
                    var sec = states / (2 * rate);
                    var timeStr = '';
                    if (sec < 60) timeStr = sec.toFixed(1) + ' Seconds (Vulnerable)';
                    else if (sec < 3600) timeStr = (sec / 60).toFixed(1) + ' Minutes';
                    else if (sec < 86400) timeStr = (sec / 3600).toFixed(1) + ' Hours';
                    else timeStr = (sec / 31536000).toFixed(2) + ' Years (Intractable)';
                    var stateStr = arch === 1 ? '65,536 States (16-bit)' : '4,294,967,296 States (32-bit)';
                    document.getElementById('securityaccesscontrol_l3_r1').innerText = stateStr;
                    document.getElementById('securityaccesscontrol_l3_r2').innerText = timeStr;
                
}
function updateLab_securityaccesscontrol_4() {

                    var mode = parseInt(document.getElementById('securityaccesscontrol_l4_c1').value, 10);
                    var seccomp = parseInt(document.getElementById('securityaccesscontrol_l4_c2').value, 10);
                    if (mode === 1) {
                        var msg = seccomp === 1 ? 'CRITICAL: Full Host Takeover (Root Shell)' : 'High: Root User Restricted by Seccomp';
                        var calls = seccomp === 1 ? '450+ Syscalls (Unrestricted)' : '48 Syscalls Permitted';
                        document.getElementById('securityaccesscontrol_l4_r1').innerText = msg;
                        document.getElementById('securityaccesscontrol_l4_r2').innerText = calls;
                    } else {
                        var msg2 = seccomp === 2 ? 'Isolated: Zero Host Takeover Risk' : 'Low: Capability Confined';
                        var calls2 = seccomp === 2 ? '12 Allowed / 438 Blocked' : '450 Syscalls (No Root Caps)';
                        document.getElementById('securityaccesscontrol_l4_r1').innerText = msg2;
                        document.getElementById('securityaccesscontrol_l4_r2').innerText = calls2;
                    }
                
}
function updateLab_securityaccesscontrol_5() {

                    var integrity = parseInt(document.getElementById('securityaccesscontrol_l5_c1').value, 10);
                    var check = parseInt(document.getElementById('securityaccesscontrol_l5_c2').value, 10);
                    if (integrity === 1) {
                        document.getElementById('securityaccesscontrol_l5_r1').innerText = 'VERIFIED: Microsoft/OEM Signature Valid';
                        document.getElementById('securityaccesscontrol_l5_r2').innerText = 'UNSEALED: TPM PCR 0-7 Matches Baseline';
                    } else {
                        document.getElementById('securityaccesscontrol_l5_r1').innerText = 'HALTED: Signature Verification Failed!';
                        document.getElementById('securityaccesscontrol_l5_r2').innerText = 'LOCKED: TPM Refuses to Unseal Key (Hash Mismatch)';
                    }
                
}
function updateLab_securityaccesscontrol_6() {

                    var priv = parseInt(document.getElementById('securityaccesscontrol_l6_c1').value, 10);
                    var enc = parseInt(document.getElementById('securityaccesscontrol_l6_c2').value, 10);
                    if (enc === 1) {
                        document.getElementById('securityaccesscontrol_l6_r1').innerText = 'BREACH: Plaintext Memory Leaked to Hypervisor';
                        document.getElementById('securityaccesscontrol_l6_r2').innerText = '0.0 ns (No Encryption)';
                    } else {
                        document.getElementById('securityaccesscontrol_l6_r1').innerText = 'SHIELDED: Hardware AES-128/256 Ciphertext Only';
                        document.getElementById('securityaccesscontrol_l6_r2').innerText = '2.1 ns Hardware Memory Controller Overhead';
                    }
                
}
function updateLab_securityaccesscontrol_7() {

                    var size = parseFloat(document.getElementById('securityaccesscontrol_l7_c1').value);
                    var offset = parseFloat(document.getElementById('securityaccesscontrol_l7_c2').value);
                    if (offset < size) {
                        document.getElementById('securityaccesscontrol_l7_r1').innerText = 'PERMITTED: Within Bounds [0, ' + size + ')';
                        document.getElementById('securityaccesscontrol_l7_r2').innerText = 'Normal Memory Store';
                    } else {
                        var overflow = offset - size;
                        document.getElementById('securityaccesscontrol_l7_r1').innerText = 'HARDWARE TRAP: CHERI Tag Fault (+' + overflow + ' B Out of Bounds)';
                        document.getElementById('securityaccesscontrol_l7_r2').innerText = 'SILENT CORRUPTION (Exploitable Stack Overflow)';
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
    updateLab_securityaccesscontrol_1();
    updateLab_securityaccesscontrol_2();
    updateLab_securityaccesscontrol_3();
    updateLab_securityaccesscontrol_4();
    updateLab_securityaccesscontrol_5();
    updateLab_securityaccesscontrol_6();
    updateLab_securityaccesscontrol_7();
    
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
