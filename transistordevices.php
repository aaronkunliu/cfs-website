<?php
// CFS Transistor Devices
// Standalone masterclasses from Elementary School to PhD and Principal Semiconductor Device Physicists.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Transistor Devices | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Transistor Devices: comprehensive masterclasses & interactive physics labs from Level 1 to Level 7 and principal device physicists. Carrier transport equations, drift-diffusion, Poisson-Schrödinger electrostatics, channel inversion, velocity saturation, subthreshold swing, DIBL, quantum ballistic transport, and TCAD compact modeling.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/transistordevices.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Transistor Devices | CFS Masterclasses">
    <meta property="og:description" content="From water-pipe valves to quantum subbands and TCAD compact modeling: the complete 7-level masterclass in semiconductor device physics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/transistordevices.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="if(typeof renderMath==='function')    renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            renderMath();
            clearInterval(mathInterval);
        }
    }, 150);"></script>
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

        /* Level Bar */
        .level-bar-wrap {
            background: #0f0f0f;
            border-bottom: 1px solid #2a2a2a;
            position: sticky; top: 61px; z-index: 900;
        }
        .level-bar {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            overflow-x: auto;
            scrollbar-width: none;
            padding: 8px 16px;
            gap: 8px;
        }
        .level-bar::-webkit-scrollbar { display: none; }
        .level-btn {
            background: #131d2a;
            color: #a3a3a3;
            border: 1px solid #2a2a2a;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .level-btn:hover {
            color: #f2f2f2;
            border-color: #3a3a3a;
            background: #2a2a2a;
        }
        .level-btn.active {
            background: rgba(118,185,0, 0.15);
            border-color: #76b900;
            color: #8fd400;
        }
        .level-btn .badge {
            background: rgba(0, 0, 0, 0.3);
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 0.72rem;
        }

        /* Main Container */
        .main-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }
        .level-container { display: none; }
        .level-container.active { display: block; animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

        /* Level Header */
        .level-header {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 28px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .level-meta-badge {
            color: #8fd400;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .level-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
        }
        .level-subtitle {
            color: #a3a3a3;
            font-size: 0.95rem;
            max-width: 750px;
        }

        /* Modules Grid */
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
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.2s, transform 0.2s;
        }
        .module-card:hover {
            border-color: #3a3a3a;
            transform: translateY(-2px);
        }
        .module-num {
            color: #76b900;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 8px;
        }
        .module-card h3 {
            font-size: 1.25rem;
            color: #fff;
            margin-bottom: 12px;
            line-height: 1.35;
        }
        .module-card p {
            color: #a3a3a3;
            font-size: 0.92rem;
            line-height: 1.6;
            margin-bottom: 14px;
        }
        .module-card ul {
            margin-left: 18px;
            color: #d4d4d4;
            font-size: 0.88rem;
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .module-card li { margin-bottom: 6px; }

        /* Formula Box */
        .formula-box {
            background: #090e15;
            border: 1px solid #2a2a2a;
            border-left: 3px solid #76b900;
            border-radius: 6px;
            padding: 12px 14px;
            margin: 12px 0;
            font-size: 0.9rem;
            color: #e6e6e6;
            overflow-x: auto;
        }

        /* Lab Section */
        .lab-card {
            background: linear-gradient(180deg, #0d1724 0%, #0a111a 100%);
            border: 1px solid #1e3a5f;
            border-radius: 14px;
            padding: 32px;
            margin-bottom: 40px;
        }
        .lab-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.4);
            color: #38bdf8;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .lab-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 8px;
        }
        .lab-desc {
            color: #a3a3a3;
            font-size: 0.95rem;
            margin-bottom: 24px;
            max-width: 820px;
            line-height: 1.5;
        }
        .lab-controls {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
            background: #070d14;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #2a2a2a;
        }
        .lab-input-group label {
            display: flex;
            justify-content: space-between;
            color: #d4d4d4;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .lab-input-group input[type=range] {
            width: 100%;
            accent-color: #76b900;
            cursor: pointer;
        }
        .lab-input-group select {
            width: 100%;
            background: #131d2a;
            color: #fff;
            border: 1px solid #3a3a3a;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 0.85rem;
        }
        .lab-results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            background: #060c14;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #2a2a2a;
        }
        .lab-res-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .lab-res-label {
            font-size: 0.78rem;
            color: #8a8a8a;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .lab-res-val {
            font-size: 1.3rem;
            font-weight: 800;
            color: #8fd400;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        /* Quiz Section */
        .quiz-section {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 40px;
        }
        .quiz-header {
            margin-bottom: 24px;
        }
        .quiz-tag {
            color: #fbbf24;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .quiz-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
        }
        .quiz-q-wrap {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2a2a2a;
        }
        .quiz-q-wrap:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        .quiz-q-text {
            color: #f2f2f2;
            font-size: 0.96rem;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.45;
        }
        .quiz-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
        }
        .quiz-option {
            background: #131d2a;
            border: 1px solid #2a2a2a;
            color: #d4d4d4;
            padding: 10px 14px;
            border-radius: 8px;
            text-align: left;
            cursor: pointer;
            font-size: 0.88rem;
            transition: all 0.15s;
        }
        .quiz-option:hover {
            border-color: #3a3a3a;
            background: #1a2636;
            color: #fff;
        }
        .quiz-option.correct {
            background: rgba(118,185,0, 0.2) !important;
            border-color: #76b900 !important;
            color: #8fd400 !important;
            font-weight: 600;
        }
        .quiz-option.incorrect {
            background: rgba(239, 68, 68, 0.2) !important;
            border-color: #ef4444 !important;
            color: #fca5a5 !important;
        }
        .quiz-explanation {
            margin-top: 10px;
            padding: 10px 14px;
            background: #080d14;
            border-left: 3px solid #38bdf8;
            border-radius: 4px;
            color: #a3a3a3;
            font-size: 0.85rem;
            line-height: 1.5;
            display: none;
        }

        /* Certificate Banner */
        .cert-card {
            background: linear-gradient(135deg, #0f1c2e 0%, #111111 100%);
            border: 1px solid #1e3a5f;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .cert-info h4 {
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 4px;
        }
        .cert-info p {
            color: #a3a3a3;
            font-size: 0.88rem;
        }
        .cert-btn {
            background: #76b900;
            color: #061814;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s;
        }
        .cert-btn:hover {
            background: #8fd400;
            transform: translateY(-1px);
        }

        /* Fellow Medal Badge */
        .fellow-badge-box {
            background: radial-gradient(circle at 50% 30%, rgba(251, 191, 36, 0.15) 0%, rgba(17,17,17, 0.8) 70%);
            border: 2px solid #fbbf24;
            border-radius: 16px;
            padding: 32px;
            text-align: center;
            margin-top: 30px;
        }
        .fellow-medal-icon {
            font-size: 3.5rem;
            margin-bottom: 12px;
        }
        .fellow-badge-title {
            font-size: 1.6rem;
            font-weight: 850;
            color: #fbbf24;
            margin-bottom: 8px;
        }
        .fellow-badge-sub {
            color: #e6e6e6;
            font-size: 0.95rem;
            max-width: 650px;
            margin: 0 auto 20px;
            line-height: 1.5;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(6px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: #0f0f0f;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            max-width: 680px;
            width: 100%;
            padding: 36px;
            position: relative;
            text-align: center;
        }
        .modal-close {
            position: absolute; top: 16px; right: 16px;
            background: none; border: none; color: #8a8a8a;
            font-size: 1.5rem; cursor: pointer;
        }
        .modal-close:hover { color: #fff; }

        /* Footer */
        .footer {
            border-top: 1px solid #2a2a2a;
            background: #000000;
            padding: 3rem 1.5rem 2rem;
            color: #8a8a8a;
            font-size: 0.88rem;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }
            .cert-form { display: flex; gap: 10px; max-width: 480px; margin: 0 auto 18px; flex-wrap: wrap; justify-content: center; }
        .cert-input {
            flex: 1; min-width:200px; background: #000000; border: 1px solid #3a3a3a;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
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
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
        </svg>
        <span>CFS Transistor Devices Univ</span>
        <span class="univ-badge">Masterclass</span>
    </div>
    <nav class="header-nav">
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Devices Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Mfg Univ</a>
        <a href="/infrastructure.php">Infra Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/transistordevices.php" style="color:#76b900;font-weight:700;">Transistor Devices Univ</a>
        <a href="/transistor.php">Transistor Univ</a>
        <a href="/" style="margin-left: 8px; color: #f2f2f2;">&larr; Home</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#128300; Carrier Transport Physics &amp; Sub-Micron Electrostatics</div>
    <h1>Transistor Devices</h1>
    <p>The definitive masterclass curriculum for semiconductor device physicists and compact modelers. Master carrier drift-diffusion transport, Poisson-Schr&ouml;dinger electrostatics, channel inversion, velocity saturation, subthreshold swing, DIBL, quantum ballistic transport, and TCAD fab calibration.</p>
</section>

<!-- Academic Level Bar -->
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

<main class="main-container">

<!-- LEVEL 1: ELEMENTARY SCHOOL -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Electric Water Valve &amp; Nanoscale Gate Switch</div>
            <div class="level-subtitle">Learn how silicon transistors act as microscopic, lightning-fast water faucets controlling the flow of trillions of subatomic electrons.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Secret Gate Inside Chips &mdash; How Electricity Flows Like Water</h3>
                <p>Imagine a giant water pipe connected between a water tank and an empty garden bucket. The water tank is called the <strong>Source</strong>, because that is where the water starts. The garden bucket is called the <strong>Drain</strong>, because that is where the water empties out.</p>
                <p>Between them sits a valve handle called the <strong>Gate</strong>. When you turn the handle open, water rushes through the channel pipe. When you close the handle tight, the water completely stops! In a computer chip, instead of water molecules, trillions of tiny charged particles called <em>electrons</em> flow through the silicon pipe.</p>
                <ul>
                    <li><strong>Source ($S$):</strong> The reservoir supplying trillions of free electrons.</li>
                    <li><strong>Drain ($D$):</strong> The collector terminal catching the electrons as they sprint across the channel.</li>
                    <li><strong>Gate ($G$):</strong> The magical control knob that turns the current flow ON or OFF with electric fields.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Analogy: } \text{Current Flow } I_D = \text{Valve Opening } \times \text{Water Pressure } V_{DS}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Turning Faucets On and Off 5 Billion Times Every Second</h3>
                <p>If you tried to turn your bathroom faucet handle on and off as fast as you can with your hand, you might manage 2 or 3 times a second before your wrist gets tired. But the microscopic transistors inside a smartphone or gaming PC can switch on and off <strong>5,000,000,000 times every single second</strong> (5 GHz)!</p>
                <p>How can anything move that fast without snapping in half? The secret is that transistors are <em>solid-state</em>. There are no spinning gears, metal hinges, or sliding doors inside. The gate uses an invisible electric field to push and pull electrons through pure silicon crystal at nearly the speed of light.</p>
                <ul>
                    <li><strong>1 Nanosecond ($1\text{ ns}$):</strong> One billionth of a second &mdash; a modern transistor switches 5 times during this blink.</li>
                    <li><strong>Zero Friction:</strong> Because there are no mechanical moving parts, transistors do not wear out from mechanical rubbing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Switching Cycle Time: } t_{\text{switch}} \approx 200\text{ picoseconds} = 2 \times 10^{-10}\text{ s}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>When Valves Get Too Small &mdash; Preventing Nanoscopic Water Leaks</h3>
                <p>Today, engineers make transistors so tiny that over <strong>100 million</strong> of them can fit inside the period at the end of this sentence! But when a water valve becomes only a few atoms wide, a tricky problem happens: water droplets start leaking right through the seal even when the handle is turned completely OFF!</p>
                <p>This unwanted trickling is called <strong>Off-State Leakage Current</strong> ($I_{\text{off}}$). If billions of tiny valves each leak a few droplets of electricity, your smartphone battery drains while sitting in your pocket, and the phone feels warm. Physicists design special gate insulators and 3D fin shapes to plug these leaks tight.</p>
                <ul>
                    <li><strong>ON State ($I_{\text{on}}$):</strong> A wide-open river powering graphics and fast math calculations.</li>
                    <li><strong>OFF State ($I_{\text{off}}$):</strong> A sealed dam preventing wasted battery power and heat buildup.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Switching Quality Ratio: } \frac{I_{\text{on}}}{I_{\text{off}}} > 10^5 \text{ (High Fidelity Digital Switch)}$$
            </div>
        </div>
    </div>

    <!-- Lab 1: Elementary -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 1</div>
        <div class="lab-title">Water-Pipe Valve &amp; Transistor Current Simulator</div>
        <div class="lab-desc">Turn the gate valve handle ($V_{GS}$) and adjust the water pressure ($V_{DS}$) to watch how electron water rushes through the silicon pipe or gets shut off.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Valve Handle Turn ($V_{GS}$ Gate Voltage): <span id="elemGateVal">0.8 V</span></label>
                <input type="range" id="elemGate" min="0.0" max="1.2" step="0.05" value="0.8" oninput="updateElemLab()">
            </div>
            <div class="lab-input-group">
                <label>Water Pressure ($V_{DS}$ Drain Voltage): <span id="elemDrainVal">0.7 V</span></label>
                <input type="range" id="elemDrain" min="0.1" max="1.2" step="0.05" value="0.7" oninput="updateElemLab()">
            </div>
            <div class="lab-input-group">
                <label>Pipe Width Multiplier ($W/L$ Aspect): <span id="elemWidthVal">4x</span></label>
                <input type="range" id="elemWidth" min="1" max="10" step="1" value="4" oninput="updateElemLab()">
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Valve Physical State</div>
                <div class="lab-res-val" id="elemState" style="color: #38bdf8;">Wide Open Stream &#128167;</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Electron Current ($I_D$)</div>
                <div class="lab-res-val" id="elemCurrent">480 &mu;A</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Off-State Leakage ($I_{\text{off}}$)</div>
                <div class="lab-res-val" id="elemLeak" style="color: #a3a3a3;">12 pA</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Switch Verdict</div>
                <div class="lab-res-val" id="elemVerdict" style="color: #8fd400;">Active Digital "1" &#9989;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 1 Assessment</div>
            <div class="quiz-title">Knowledge Check: Electric Valves &amp; Switching</div>
        </div>

        <div class="quiz-q-wrap" id="q-elem1">
            <div class="quiz-q-text">1. What happens when you apply a positive voltage to the Gate terminal of an NMOS transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem1', 0)">A) An invisible electric field pulls electrons into the channel, opening the valve so current flows.</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 1)">B) The transistor physically twists like a water faucet to open a brass valve.</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 2)">C) The silicon melts into a liquid puddle to allow wires to touch.</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 3)">D) Electricity is pushed back into the power plant through the wall outlet.</button>
            </div>
            <div class="quiz-explanation" id="exp-elem1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-elem2">
            <div class="quiz-q-text">2. Why do gaming computers and smartphones get warm when running intense 3D graphics or AI models?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem2', 0)">A) The battery has a tiny fire burner built inside it.</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 1)">B) Billions of transistors switch on and off billions of times per second, and electrical friction converts tiny bits of energy into heat.</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 2)">C) The screen glass absorbs sunlight and sends it to the processor.</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 3)">D) Wires get heavier the more numbers they carry.</button>
            </div>
            <div class="quiz-explanation" id="exp-elem2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-elem3">
            <div class="quiz-q-text">3. Does a nanoscale silicon transistor have moving metal hinges or gears inside it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem3', 0)">A) Yes, tiny microscopic gears turn back and forth like a Swiss watch.</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 1)">B) Yes, tiny spring-loaded metal doors swing open and shut.</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 2)">C) No, it is completely solid-state; electric fields steer subatomic electrons through static silicon crystals without mechanical moving parts.</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 3)">D) Only the transistors inside desktop computers have mechanical parts.</button>
            </div>
            <div class="quiz-explanation" id="exp-elem3"></div>
        </div>
    </div>

    <!-- Certificate 1 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Transistor Device Apprentice</h4>
            <p>Earned for mastering the water valve analogy, Source/Drain/Gate terminals, and high-speed electron gating.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MIDDLE SCHOOL -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">P-N Junction Electrostatics &amp; The Field Effect</div>
            <div class="level-subtitle">Explore donor/acceptor doping, space-charge depletion regions, built-in potential, and how electrostatic fields modulate electrical resistance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>P-N Junction Physics &mdash; Built-In Potential ($V_{bi}$) and Space Charge</h3>
                <p>Pure silicon is an insulator until we add specific impurity atoms. When we dope silicon with phosphorus (Group V), it gains free conduction electrons, creating <strong>n-type</strong> silicon. When we dope it with boron (Group III), it lacks valence electrons, creating mobile positive <strong>holes</strong> in <strong>p-type</strong> silicon.</p>
                <p>When an n-type and p-type region touch, electrons diffuse across the border to fill nearby holes. This leaves behind uncovered, positively charged donor ions ($N_D^+$) on the n-side and negatively charged acceptor ions ($N_A^-$) on the p-side, forming a neutral insulating barrier called the <strong>Depletion Region</strong>.</p>
                <ul>
                    <li><strong>Built-In Potential ($V_{bi}$):</strong> The electrostatic barrier stopping further spontaneous carrier diffusion.</li>
                    <li><strong>Space-Charge Layer:</strong> A region stripped of mobile carriers containing fixed ionized atomic lattice cores.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Built-In Potential: } V_{bi} = \frac{k_B T}{q} \ln\left(\frac{N_A N_D}{n_i^2}\right) \approx 0.7\text{ V to } 0.9\text{ V in Silicon}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Field-Effect Principle &mdash; Voltage-Controlled Conduction</h3>
                <p>Early electronics used glass vacuum tubes that required boiling-hot tungsten filaments consuming watts of power. In 1925, Julius Lilienfeld patented the concept of the <strong>Field-Effect Transistor (FET)</strong>: controlling the electrical conductivity of a solid material using an external transverse electric field.</p>
                <p>By placing a metal electrode over an insulating dielectric layer (like glass or silicon dioxide), applying a positive voltage to the gate terminal creates a vertical electric field $\mathcal{E}$. This field penetrates the semiconductor substrate, repelling mobile holes away from the surface and attracting negative electrons to form a conductive skin.</p>
                <ul>
                    <li><strong>High Input Impedance:</strong> Because the gate is separated by an insulator, almost zero steady current flows ($R_{\text{in}} > 10^{14}\,\Omega$).</li>
                    <li><strong>Pure Voltage Control:</strong> The device is controlled by electrostatic potential rather than driving input current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Transverse Electric Field: } \mathcal{E}_{\text{ox}} = \frac{V_G - \phi_s}{t_{\text{ox}}}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Depletion Width Modulation ($W_{\text{dep}}$) Under Reverse Bias</h3>
                <p>When you apply a reverse bias voltage $V_R$ across a P-N junction (negative to p-side, positive to n-side), the external battery pulls mobile electrons and holes even further away from the interface. This expands the depletion layer width $W_{\text{dep}}$, creating a wider insulating gap that blocks current flow.</p>
                <p>Because charge is stored across a variable insulating gap, the P-N junction acts as a voltage-variable capacitor (a <em>varactor</em>). The depletion width is governed directly by Poisson\x27s equation relating spatial charge density $\rho(x)$ to electric potential curvature:</p>
                <ul>
                    <li><strong>Wider Barrier:</strong> Higher reverse voltage increases $W_{\text{dep}}$ proportionally to $\sqrt{V_{bi} + V_R}$.</li>
                    <li><strong>Junction Capacitance:</strong> Scales inversely with width, $C_j = \epsilon_s A / W_{\text{dep}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Depletion Width: } W_{\text{dep}} = \sqrt{\frac{2 \epsilon_s (V_{bi} + V_R)}{q} \left(\frac{1}{N_A} + \frac{1}{N_D}\right)}$$
            </div>
        </div>
    </div>

    <!-- Lab 2: Middle School -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 2</div>
        <div class="lab-title">P-N Junction Depletion Width &amp; Built-In Potential Sizer</div>
        <div class="lab-desc">Tune the acceptor and donor doping concentrations ($N_A, N_D$) and reverse bias voltage ($V_R$) to calculate the physical space-charge width and junction capacitance.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>P-side Acceptor Doping ($N_A$ in $\text{cm}^{-3}$): <span id="midNaVal">1e17</span></label>
                <input type="range" id="midNa" min="15" max="18" step="0.2" value="17" oninput="updateMidLab()">
            </div>
            <div class="lab-input-group">
                <label>N-side Donor Doping ($N_D$ in $\text{cm}^{-3}$): <span id="midNdVal">1e17</span></label>
                <input type="range" id="midNd" min="15" max="18" step="0.2" value="17" oninput="updateMidLab()">
            </div>
            <div class="lab-input-group">
                <label>Reverse Bias Voltage ($V_R$ in Volts): <span id="midVrVal">1.0 V</span></label>
                <input type="range" id="midVr" min="0.0" max="5.0" step="0.25" value="1.0" oninput="updateMidLab()">
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Built-In Potential ($V_{bi}$)</div>
                <div class="lab-res-val" id="midVbi">0.82 V</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Depletion Width ($W_{\text{dep}}$)</div>
                <div class="lab-res-val" id="midWdep">154 nm</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Junction Cap ($C_j$)</div>
                <div class="lab-res-val" id="midCj" style="color: #38bdf8;">0.68 fF/&mu;m&sup2;</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Breakdown Margin</div>
                <div class="lab-res-val" id="midSafety" style="color: #8fd400;">Safe Operating Area &#9989;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 2 Assessment</div>
            <div class="quiz-title">Knowledge Check: P-N Junctions &amp; Electrostatics</div>
        </div>

        <div class="quiz-q-wrap" id="q-mid1">
            <div class="quiz-q-text">1. What causes the built-in potential $V_{bi}$ inside an unbiased P-N junction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid1', 0)">A) Diffusion of majority carriers leaves behind fixed, ionized donor and acceptor charges in the depletion zone.</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 1)">B) Cosmic rays striking the silicon wafer create permanent static electricity.</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 2)">C) Copper wires soldered to the outside terminals induce an eddy current.</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 3)">D) Heat from room temperature vibrates the atoms into electrical resonance.</button>
            </div>
            <div class="quiz-explanation" id="exp-mid1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-mid2">
            <div class="quiz-q-text">2. When you increase the reverse bias voltage $V_R$ across a P-N junction, what happens to the depletion region width?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid2', 0)">A) It shrinks to zero, causing instantaneous short-circuit conduction.</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 1)">B) It widens because the external electric field pulls mobile carriers farther away from the metallurgical interface.</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 2)">C) It stays completely unchanged because silicon is a rigid crystal.</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 3)">D) It oscillates back and forth at the microwave radio frequency.</button>
            </div>
            <div class="quiz-explanation" id="exp-mid2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-mid3">
            <div class="quiz-q-text">3. Why is the gate terminal of a field-effect transistor isolated with an oxide dielectric layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid3', 0)">A) To prevent the chip from getting dirty during fab chemical packaging.</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 1)">B) To absorb excess heat from the power supply cord.</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 2)">C) To prevent DC current from flowing into the gate, allowing purely electrostatic voltage control with ultra-low static power.</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 3)">D) To turn the transistor into a miniature radio antenna.</button>
            </div>
            <div class="quiz-explanation" id="exp-mid3"></div>
        </div>
    </div>

    <!-- Certificate 2 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Certified Junction &amp; Field-Effect Specialist</h4>
            <p>Earned for demonstrating mastery over space-charge electrostatics, built-in potential, and depletion layer modulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HIGH SCHOOL -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">MOS Electrostatics, Channel Inversion &amp; $V_{th}$</div>
            <div class="level-subtitle">Analyze band-bending, accumulation, depletion, strong inversion, threshold voltage derivations, and equivalent oxide thickness (EOT).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Accumulation, Depletion, and Strong Inversion ($\phi_s = 2\phi_B$)</h3>
                <p>The core of modern digital electronics is the <strong>MOS Capacitor</strong> (Metal-Oxide-Semiconductor). When we vary the gate voltage $V_G$ on a p-type substrate, energy bands bend upward or downward at the silicon surface, establishing three operational regimes:</p>
                <ul>
                    <li><strong>Accumulation ($V_G < V_{FB}$):</strong> Negative voltage pulls majority holes to the surface, forming a dense positive hole layer.</li>
                    <li><strong>Depletion ($V_{FB} < V_G < V_{th}$):</strong> Moderate positive voltage repels holes, leaving fixed ionized acceptor atoms ($N_A^-$).</li>
                    <li><strong>Strong Inversion ($V_G \ge V_{th}$):</strong> High positive voltage bends the conduction band $E_c$ below the Fermi level $E_F$, pulling a dense layer of minority electrons to create an <em>n-type inversion channel</em>!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Strong Inversion Criterion: } \phi_s = 2\phi_B = 2 \frac{k_B T}{q} \ln\left(\frac{N_A}{n_i}\right) \quad (\text{Surface Inversion})$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Threshold Voltage ($V_{th}$) Derivation &amp; Fixed Oxide Charges</h3>
                <p>The <strong>Threshold Voltage ($V_{th}$)</strong> is the gate voltage required to turn the transistor from an insulating barrier into a conductive channel. Mathematically, the gate voltage must overcome three physical barrier terms:</p>
                <p>1. The flat-band voltage $V_{FB}$ to cancel out metal-semiconductor workfunction difference ($\Phi_{ms}$) and interface oxide charge ($Q_{ox}$).<br>
                2. The surface potential required for strong inversion ($2\phi_B$).<br>
                3. The voltage dropped across the oxide dielectric to support the depletion layer charge ($Q_{\text{dep}} / C_{ox}$).</p>
                <ul>
                    <li><strong>Bulk Body Effect:</strong> Reverse body bias $V_{SB}$ increases depletion charge, raising $V_{th}$ by $\gamma (\sqrt{2\phi_B + V_{SB}} - \sqrt{2\phi_B})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{NMOS Threshold Voltage: } V_{th} = V_{FB} + 2\phi_B + \frac{\sqrt{2 \epsilon_s q N_A (2\phi_B)}}{C_{ox}}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Gate Dielectric Capacitance ($C_{ox}$) &amp; Equivalent Oxide Thickness (EOT)</h3>
                <p>To maximize transistor switching speed and drive current, the gate capacitance per unit area $C_{ox} = \epsilon_{ox} / t_{ox}$ must be as large as possible. Historically, foundries scaled silicon dioxide ($\text{SiO}_2$) down to $1.2\text{ nm}$ &mdash; just 5 silicon atoms thick!</p>
                <p>At $1.2\text{ nm}$, quantum mechanical electron tunneling caused catastrophic gate leakage. In 2007, the industry introduced <strong>High-$\kappa$ Metal Gate (HKMG)</strong> using Hafnium Oxide ($\text{HfO}_2, \kappa \approx 22$) instead of $\text{SiO}_2 (\kappa = 3.9)$. This allows a physically thicker film ($3\text{ nm}$) that blocks tunneling while providing the capacitance of a $0.8\text{ nm}$ oxide!</p>
                <ul>
                    <li><strong>Equivalent Oxide Thickness (EOT):</strong> $\text{EOT} = t_{\text{high-}\kappa} \left(\frac{\kappa_{\text{SiO}_2}}{\kappa_{\text{high-}\kappa}}\right)$.</li>
                    <li><strong>Quantum Tunneling:</strong> Suppressed exponentially with physical barrier thickness $t_{\text{phys}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Specific Oxide Capacitance: } C_{ox} = \frac{\epsilon_0 \kappa_{\text{SiO}_2}}{\text{EOT}} \approx \frac{3.45 \times 10^{-11}\text{ F/m}}{\text{EOT}}$$
            </div>
        </div>
    </div>

    <!-- Lab 3: High School -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 3</div>
        <div class="lab-title">MOS Capacitor Inversion &amp; $V_{th}$ Calculator</div>
        <div class="lab-desc">Configure the gate oxide EOT, substrate doping, and gate electrode material to compute the exact strong-inversion threshold voltage $V_{th}$ and oxide capacitance.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Equivalent Oxide Thickness (EOT in nm): <span id="highEotVal">1.0 nm</span></label>
                <input type="range" id="highEot" min="0.6" max="3.0" step="0.1" value="1.0" oninput="updateHighLab()">
            </div>
            <div class="lab-input-group">
                <label>Substrate Acceptor Doping ($N_A$ in $\text{cm}^{-3}$): <span id="highNaVal">5e17</span></label>
                <input type="range" id="highNa" min="16" max="18.5" step="0.25" value="17.7" oninput="updateHighLab()">
            </div>
            <div class="lab-input-group">
                <label>Gate Metal Workfunction: <span id="highGateVal">Mid-gap TiN (4.65 eV)</span></label>
                <select id="highGate" onchange="updateHighLab()">
                    <option value="4.15">n+ Poly-Si / Low Workfunction (4.15 eV)</option>
                    <option value="4.65" selected>Mid-Gap Titanium Nitride TiN (4.65 eV)</option>
                    <option value="5.15">p+ Poly-Si / High Workfunction (5.15 eV)</option>
                </select>
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Oxide Cap ($C_{ox}$)</div>
                <div class="lab-res-val" id="highCox">3.45 &mu;F/cm&sup2;</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Bulk Fermi Potential ($2\phi_B$)</div>
                <div class="lab-res-val" id="highPhiB">0.89 V</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Threshold Voltage ($V_{th}$)</div>
                <div class="lab-res-val" id="highVth" style="color: #38bdf8;">0.42 V</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Node Suitability</div>
                <div class="lab-res-val" id="highStatus" style="color: #8fd400;">FinFET / GAA Compatible &#9989;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 3 Assessment</div>
            <div class="quiz-title">Knowledge Check: MOS Electrostatics &amp; Inversion</div>
        </div>

        <div class="quiz-q-wrap" id="q-high1">
            <div class="quiz-q-text">1. What is the fundamental physical criterion defining the onset of strong inversion in a MOS capacitor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high1', 0)">A) The surface potential reaches twice the bulk Fermi potential ($\phi_s = 2\phi_B$), matching majority carrier concentration in the bulk.</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 1)">B) The gate dielectric breaks down into an electrical spark.</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 2)">C) The drain voltage exceeds the supply voltage by 100%.</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 3)">D) All holes leave the semiconductor wafer entirely.</button>
            </div>
            <div class="quiz-explanation" id="exp-high1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-high2">
            <div class="quiz-q-text">2. How does replacing $\text{SiO}_2$ with high-$\kappa$ dielectric ($\text{HfO}_2$) suppress gate tunneling leakage while maintaining capacitive control?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high2', 0)">A) High-k materials reflect electrons back into the power cord.</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 1)">B) It allows a physically thicker insulating film that exponentially suppresses quantum tunneling while delivering thin EOT capacitance.</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 2)">C) It cools the transistor down to absolute zero temperature.</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 3)">D) High-k dielectrics convert electrical leakage into visible neon light.</button>
            </div>
            <div class="quiz-explanation" id="exp-high2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-high3">
            <div class="quiz-q-text">3. What effect does increasing substrate acceptor doping $N_A$ have on the threshold voltage $V_{th}$ of an NMOS transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high3', 0)">A) It decreases $V_{th}$ to negative infinity.</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 1)">B) It has zero effect because $V_{th}$ only depends on ambient temperature.</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 2)">C) It increases $V_{th}$ because more gate charge is consumed uncovering fixed ionized acceptors in the depletion layer.</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 3)">D) It permanently converts the NMOS transistor into a solar panel.</button>
            </div>
            <div class="quiz-explanation" id="exp-high3"></div>
        </div>
    </div>

    <!-- Certificate 3 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Advanced MOS Electrostatics Specialist</h4>
            <p>Earned for rigorous mastery of MOS band bending, channel inversion conditions, threshold voltage derivations, and HKMG scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: COLLEGE UNDERGRADUATE (BS) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 &bull; College / Undergraduate (B.S.)</div>
            <div class="level-title">Drift-Diffusion, Pinch-Off &amp; Velocity Saturation</div>
            <div class="level-subtitle">Derive gradual channel transport, square-law saturation vs. optical phonon velocity saturation, and surface mobility degradation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Gradual Channel Approximation &amp; Long-Channel Current ($I_D$)</h3>
                <p>The classical <strong>Drift-Diffusion</strong> model assumes carrier velocity is proportional to lateral electric field, $v_d = \mu_{\text{eff}} \mathcal{E}_x$. Applying the Gradual Channel Approximation ($|\partial \mathcal{E}_x / \partial x| \ll |\partial \mathcal{E}_y / \partial y|$) across channel length $L$ and width $W$, the inversion charge density is $Q_{\text{inv}}(x) = -C_{ox}[V_{GS} - V_{th} - V(x)]$.</p>
                <p>Integrating $I_D = -W v_d Q_{\text{inv}}(x)$ from Source ($x=0, V=0$) to Drain ($x=L, V=V_{DS}$) yields the classical quadratic current equations:</p>
                <ul>
                    <li><strong>Linear Regime ($V_{DS} < V_{GS} - V_{th}$):</strong> $I_D = \mu_{\text{eff}} C_{ox} \frac{W}{L} \left[(V_{GS} - V_{th})V_{DS} - \frac{V_{DS}^2}{2}\right]$.</li>
                    <li><strong>Pinch-Off Saturation ($V_{DS} \ge V_{GS} - V_{th}$):</strong> Inversion charge drops to zero at the drain edge ($Q_{\text{inv}}(L) = 0$), clamping saturation current at $I_{D,\text{sat}} = \frac{1}{2} \mu_{\text{eff}} C_{ox} \frac{W}{L} (V_{GS} - V_{th})^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Square-Law Saturation: } I_{D,\text{sat}} = \frac{1}{2} \mu_{\text{eff}} C_{ox} \frac{W}{L} (V_{GS} - V_{th})^2$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>High-Field Transport &amp; Carrier Velocity Saturation ($v_{\text{sat}}$)</h3>
                <p>In sub-micron transistors ($L < 100\text{ nm}$), lateral electric fields routinely exceed $50\text{ kV/cm}$. At these extreme fields, electrons scatter violently by emitting optical phonons ($E_{\text{phonon}} \approx 63\text{ meV}$ in silicon), capping carrier drift velocity at the fundamental physical limit $v_{\text{sat}} \approx 1.0 \times 10^7\text{ cm/s}$.</p>
                <p>Because velocity saturates before geometric pinch-off occurs, the drain saturation voltage collapses to $V_{D,\text{sat}} = \mathcal{E}_{\text{crit}} L \parallel (V_{GS} - V_{th})$. Consequently, short-channel current scales <em>linearly</em> with gate overdrive rather than quadratic:</p>
                <ul>
                    <li><strong>Critical Field:</strong> $\mathcal{E}_{\text{crit}} = \frac{2 v_{\text{sat}}}{\mu_{\text{eff}}} \approx 20\text{ to } 40\text{ kV/cm}$.</li>
                    <li><strong>Linear $I_D$ Scaling:</strong> $I_{D,\text{sat}} \approx W C_{ox} v_{\text{sat}} (V_{GS} - V_{th} - V_{D,\text{sat}})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Velocity Saturation Current: } I_{D,\text{sat}} = W C_{ox} v_{\text{sat}} \frac{(V_{GS} - V_{th})^2}{(V_{GS} - V_{th}) + \mathcal{E}_{\text{crit}} L}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Low-Field Mobility Degradation ($\mu_{\text{eff}}$) &amp; Scattering Mechanisms</h3>
                <p>Silicon in bulk possesses an electron mobility $\mu_n \approx 1400\text{ cm}^2/\text{V}\cdot\text{s}$. However, inside an inverted MOSFET channel, electrons are squeezed against the gate oxide by intense transverse electric fields ($\mathcal{E}_{\text{eff}} > 1\text{ MV/cm}$), dragging mobility down to $200–350\text{ cm}^2/\text{V}\cdot\text{s}$.</p>
                <p>According to <strong>Matthiessen's Rule</strong>, total carrier mobility is limited by three independent quantum scattering mechanisms acting in parallel:</p>
                <ul>
                    <li><strong>Phonon Scattering ($\mu_{\text{ph}} \propto T^{-3/2} \mathcal{E}_{\text{eff}}^{-1/3}$):</strong> Thermal lattice vibrations scattering carriers.</li>
                    <li><strong>Coulomb Scattering ($\mu_{\text{coul}} \propto T^{3/2} / N_{\text{ion}}$):</strong> Deflection by ionized dopant and oxide interface charges.</li>
                    <li><strong>Surface Roughness Scattering ($\mu_{\text{sr}} \propto \mathcal{E}_{\text{eff}}^{-2}$):</strong> Quantum reflections from atomic-scale step terraces ($R_a \sim 0.2\text{ nm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Matthiessen's Rule: } \frac{1}{\mu_{\text{eff}}} = \frac{1}{\mu_{\text{coul}}} + \frac{1}{\mu_{\text{ph}}} + \frac{1}{\mu_{\text{sr}}}$$
            </div>
        </div>
    </div>

    <!-- Lab 4: College -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 4</div>
        <div class="lab-title">Drift-Diffusion vs Velocity-Saturated $I_D-V_{DS}$ Simulator</div>
        <div class="lab-desc">Slide channel length $L$ from long-channel ($180\text{ nm}$) down to advanced nanoscale ($12\text{ nm}$) to observe the transition from square-law pinch-off to velocity saturation.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Physical Channel Length ($L$ in nm): <span id="colLVal">22 nm</span></label>
                <input type="range" id="colL" min="10" max="180" step="2" value="22" oninput="updateColLab()">
            </div>
            <div class="lab-input-group">
                <label>Gate Overdrive ($V_{GS} - V_{th}$ in Volts): <span id="colVgsVal">0.6 V</span></label>
                <input type="range" id="colVgs" min="0.1" max="1.0" step="0.05" value="0.6" oninput="updateColLab()">
            </div>
            <div class="lab-input-group">
                <label>Drain Bias ($V_{DS}$ in Volts): <span id="colVdsVal">0.8 V</span></label>
                <input type="range" id="colVds" min="0.1" max="1.2" step="0.05" value="0.8" oninput="updateColLab()">
            </div>
            <div class="lab-input-group">
                <label>Low-Field Mobility ($\mu_0$ in $\text{cm}^2/\text{V}\cdot\text{s}$): <span id="colMuVal">280</span></label>
                <input type="range" id="colMu" min="150" max="450" step="10" value="280" oninput="updateColLab()">
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Critical Field ($\mathcal{E}_{\text{crit}}$)</div>
                <div class="lab-res-val" id="colEcrit">35.7 kV/cm</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Drain Sat Voltage ($V_{D,\text{sat}}$)</div>
                <div class="lab-res-val" id="colVdsat">0.28 V</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Normalized Current ($I_{D,\text{sat}}$)</div>
                <div class="lab-res-val" id="colIdsat" style="color: #38bdf8;">842 &mu;A/&mu;m</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Velocity Saturation %</div>
                <div class="lab-res-val" id="colVsatDeg" style="color: #8fd400;">78% Saturated &#9889;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 4 Assessment</div>
            <div class="quiz-title">Knowledge Check: Drift-Diffusion &amp; Velocity Saturation</div>
        </div>

        <div class="quiz-q-wrap" id="q-col1">
            <div class="quiz-q-text">1. Why does drain saturation current in short-channel MOSFETs scale linearly with $(V_{GS}-V_{th})$ rather than quadratically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col1', 0)">A) High lateral electric fields cause carrier velocity to saturate at $v_{\text{sat}} \approx 10^7\text{ cm/s}$ before geometric channel pinch-off occurs.</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 1)">B) Transistors lose their gate dielectric capacitance entirely at short channel lengths.</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 2)">C) Electrons turn into neutrons due to high pressure in the channel.</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 3)">D) Silicon undergoes a phase change into diamond at high electric fields.</button>
            </div>
            <div class="quiz-explanation" id="exp-col1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-col2">
            <div class="quiz-q-text">2. According to Matthiessen's rule, which physical scattering mechanism dominates carrier mobility degradation at very high transverse gate electric fields?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col2', 0)">A) Acoustic phonon scattering from room temperature vibrations.</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 1)">B) Surface roughness scattering ($\mu_{\text{sr}} \propto \mathcal{E}_{\text{eff}}^{-2}$) caused by atomic-scale step terraces at the silicon-dielectric interface.</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 2)">C) Gravitational attraction between electrons and the wafer substrate.</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 3)">D) Radiation pressure from ambient room lighting.</button>
            </div>
            <div class="quiz-explanation" id="exp-col2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-col3">
            <div class="quiz-q-text">3. In the classical Gradual Channel Approximation, what key assumption is made regarding spatial electric fields?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col3', 0)">A) Electric field gradients along the channel length are negligible compared to vertical gate field gradients ($|\partial \mathcal{E}_x / \partial x| \ll |\partial \mathcal{E}_y / \partial y|$).</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 1)">B) The vertical gate electric field is assumed to be exactly zero everywhere.</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 2)">C) All electrons travel at the speed of light in a vacuum.</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 3)">D) The source and drain regions are assumed to be perfect insulators.</button>
            </div>
            <div class="quiz-explanation" id="exp-col3"></div>
        </div>
    </div>

    <!-- Certificate 4 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Transistor Device Physics</h4>
            <p>Earned for undergraduate mastery of gradual channel transport, velocity saturation kinetics, and Matthiessen mobility scattering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MASTER OF SCIENCE (MS) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 &bull; Master's / Graduate (M.S.)</div>
            <div class="level-title">Short-Channel Effects (SCE), DIBL &amp; Subthreshold Swing</div>
            <div class="level-subtitle">Master 2D electrostatic screening length, drain-induced barrier lowering, the 60 mV/decade thermal subthreshold limit, and GIDL leakage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Drain-Induced Barrier Lowering (DIBL) &amp; $V_{th}$ Roll-Off</h3>
                <p>In a long-channel MOSFET, the potential barrier separating the source from the channel is controlled solely by the gate voltage. But as channel length $L_g$ scales below $30\text{ nm}$, the drain depletion region extends deep into the channel. High drain bias ($V_{DS} = V_{DD}$) reaches across and physically pulls down the source injection barrier!</p>
                <p>This phenomenon, <strong>Drain-Induced Barrier Lowering (DIBL)</strong>, manifests as a severe drop in threshold voltage with drain voltage, accompanied by exponential increase in off-state leakage:</p>
                <ul>
                    <li><strong>DIBL Metric:</strong> $\text{DIBL} = -\frac{V_{th}(V_{DD}) - V_{th}(V_{DS,\text{lin}})}{V_{DD} - V_{DS,\text{lin}}} \text{ (Target: } < 50\text{ mV/V)}$.</li>
                    <li><strong>Electrostatic Screening Length:</strong> $\lambda = \sqrt{\frac{\epsilon_{\text{ch}}}{2\epsilon_{ox}} t_{\text{ch}} t_{ox}}$. To suppress DIBL, foundries require $L_g > 4.5 \lambda$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Threshold Roll-off: } \Delta V_{th} \approx -3 (V_{bi} - 2\phi_B) e^{-L_g / (2\lambda)} - \text{DIBL} \cdot V_{DS}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Subthreshold Swing ($S$) &amp; The 60 mV/decade Thermal Limit</h3>
                <p>When $V_{GS} < V_{th}$, a transistor is not abruptly zero current. Instead of drift, current flows via <strong>diffusion</strong> of high-energy carriers overcoming the source barrier. The drain current drops exponentially with gate voltage according to Boltzmann statistics:</p>
                <p>The <strong>Subthreshold Swing ($S$)</strong> measures the gate voltage change needed to reduce off-state current by one order of magnitude ($10\times$). It is determined by the capacitive voltage divider between the oxide capacitance $C_{ox}$ and depletion capacitance $C_{\text{dep}}$:</p>
                <ul>
                    <li><strong>Body Factor:</strong> $m = 1 + \frac{C_{\text{dep}}}{C_{ox}} = 1 + \frac{\epsilon_s / W_{\text{dep}}}{\epsilon_{ox} / t_{ox}}$.</li>
                    <li><strong>Fundamental Limit:</strong> At $T = 300\text{ K}$, $\frac{k_B T}{q} \ln(10) \approx 59.6\text{ mV/decade}$. No standard FET can switch faster than this thermal wall!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Subthreshold Swing: } S = \left(\frac{\partial \log_{10} I_D}{\partial V_{GS}}\right)^{-1} = \frac{k_B T}{q} \ln(10) \left(1 + \frac{C_{\text{dep}}}{C_{ox}}\right) \ge 60\text{ mV/dec at } 300\text{K}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Gate-Induced Drain Leakage (GIDL) &amp; Band-to-Band Tunneling (BTBT)</h3>
                <p>Even if subthreshold swing and DIBL are well-behaved, a third leakage mechanism strikes at high drain bias when the gate is turned hard off ($V_{GS} = 0, V_{DS} = V_{DD}$): <strong>Gate-Induced Drain Leakage (GIDL)</strong>.</p>
                <p>The large negative voltage across the gate-to-drain overlap region ($V_{GD} = -V_{DD}$) creates an immense vertical electric field exceeding $10\text{ MV/cm}$ in the heavily doped $n^+$ drain extension. This field bends the silicon energy bands so steeply that electrons in the valence band quantum-tunnel directly into the conduction band (Band-to-Band Tunneling, BTBT), causing parasitic leakage into the substrate.</p>
                <ul>
                    <li><strong>Exponential BTBT:</strong> $J_{\text{BTBT}} = A \mathcal{E}^2 \exp(-B / \mathcal{E})$, where $B \approx 21.3\text{ MV/cm}$ for silicon.</li>
                    <li><strong>Mitigation:</strong> Lightly Doped Drains (LDD) and dielectric gate-drain spacer engineering.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Off-State Current: } I_{\text{off}} = I_{\text{subthreshold}} + I_{\text{GIDL}} + I_{\text{gate-tunneling}}$$
            </div>
        </div>
    </div>

    <!-- Lab 5: Master's MS -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 5</div>
        <div class="lab-title">DIBL &amp; Subthreshold Swing ($S$) Degradation Sizer</div>
        <div class="lab-desc">Calculate the natural screening length $\lambda$, subthreshold swing degradation, and off-state leakage across planar bulk, FinFET, and GAA nanosheet architectures.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Physical Gate Length ($L_g$ in nm): <span id="masLgVal">16 nm</span></label>
                <input type="range" id="masLg" min="8" max="45" step="1" value="16" oninput="updateMasLab()">
            </div>
            <div class="lab-input-group">
                <label>Silicon Body Thickness ($T_{\text{ch}}$ in nm): <span id="masTchVal">6 nm</span></label>
                <input type="range" id="masTch" min="3" max="20" step="0.5" value="6" oninput="updateMasLab()">
            </div>
            <div class="lab-input-group">
                <label>Gate Oxide EOT (in nm): <span id="masEotVal">0.9 nm</span></label>
                <input type="range" id="masEot" min="0.5" max="1.8" step="0.05" value="0.9" oninput="updateMasLab()">
            </div>
            <div class="lab-input-group">
                <label>Gate Architecture Wrap Factor: <span id="masArchVal">FinFET (3-sided wrap)</span></label>
                <select id="masArch" onchange="updateMasLab()">
                    <option value="1">Planar Bulk MOSFET (1-sided gate, N=1)</option>
                    <option value="3" selected>FinFET Tri-Gate (3-sided wrap, N=3)</option>
                    <option value="4">GAA Nanosheet (4-sided full wrap, N=4)</option>
                </select>
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Screening Length ($\lambda$)</div>
                <div class="lab-res-val" id="masLambda">3.2 nm</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Scale Factor ($L_g / \lambda$)</div>
                <div class="lab-res-val" id="masLgRatio">5.0x (Clean)</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Subthreshold Swing ($S$)</div>
                <div class="lab-res-val" id="masSwing" style="color: #38bdf8;">66 mV/dec</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">DIBL Metric</div>
                <div class="lab-res-val" id="masDibl" style="color: #8fd400;">38 mV/V &#9989;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 5 Assessment</div>
            <div class="quiz-title">Knowledge Check: Short-Channel Effects &amp; Electrostatics</div>
        </div>

        <div class="quiz-q-wrap" id="q-mas1">
            <div class="quiz-q-text">1. What is the fundamental theoretical minimum for subthreshold swing $S$ at room temperature ($T = 300\text{ K}$) for a conventional MOSFET governed by Boltzmann carrier statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas1', 0)">A) Approximately $59.6\text{ mV/decade}$, dictated by $\frac{k_B T}{q} \ln(10)$ as depletion capacitance approaches zero ($C_{\text{dep}}/C_{ox} \rightarrow 0$).</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 1)">B) Exactly $0.0\text{ mV/decade}$ because transistors are ideal digital switches.</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 2)">C) $1000\text{ mV/decade}$ set by the copper interconnect resistance.</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 3)">D) Exactly $1.0\text{ mV/decade}$ per degree Celsius.</button>
            </div>
            <div class="quiz-explanation" id="exp-mas1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-mas2">
            <div class="quiz-q-text">2. How does Drain-Induced Barrier Lowering (DIBL) degrade device performance and standby power in advanced technology nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas2', 0)">A) High drain voltage increases gate oxide capacitance, slowing down clock frequency.</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 1)">B) High drain voltage penetrates the channel, lowering the source-to-channel injection barrier and causing severe $V_{th}$ roll-off and runaway standby leakage.</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 2)">C) It turns the transistor into a permanent superconductor.</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 3)">D) It prevents current from flowing under forward bias.</button>
            </div>
            <div class="quiz-explanation" id="exp-mas2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-mas3">
            <div class="quiz-q-text">3. What is the physical origin of Gate-Induced Drain Leakage (GIDL)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas3', 0)">A) High electric field across the gate-drain overlap region thins the bandgap barrier, causing quantum band-to-band tunneling of valence electrons into the conduction band.</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 1)">B) Chemical rust forming between the silicon and aluminum wires.</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 2)">C) Thermal expansion fracturing the wafer package substrate.</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 3)">D) Software bugs in the operating system compiler.</button>
            </div>
            <div class="quiz-explanation" id="exp-mas3"></div>
        </div>
    </div>

    <!-- Certificate 5 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Sub-Micron Device Physics</h4>
            <p>Conferred for graduate mastery of 2D electrostatic screening length, DIBL mitigation, subthreshold swing thermodynamics, and GIDL leakage.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DOCTOR OF PHILOSOPHY (PHD) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 &bull; PhD / Post-Doctoral (Ph.D.)</div>
            <div class="level-title">Quantum Confinement &amp; Ballistic Transport</div>
            <div class="level-subtitle">Frontier physics: 2D/1D Schrödinger subband quantization, Landauer-Büttiker ballistic transmission, and self-consistent NEGF transport solvers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>2D/1D Quantum Subband Splitting in Ultra-Thin Bodies (UTB) &amp; Nanosheets</h3>
                <p>When the silicon body thickness $T_{\text{body}}$ in FinFETs or nanosheets shrinks below $5\text{ nm}$, the channel thickness becomes comparable to the de Broglie wavelength of conduction electrons ($\lambda_{dB} \approx 3\text{ nm}$). Carriers can no longer be treated as a 3D continuum gas; quantum mechanical confinement splits the conduction band into discrete 2D subbands:</p>
                <p>Solving the 1D Schrödinger equation in an infinite quantum well yields quantized ground-state energies:</p>
                <ul>
                    <li><strong>Ground State Energy:</strong> $E_n = \frac{\hbar^2}{2 m_z^*} \left(\frac{n \pi}{T_{\text{body}}}\right)^2$.</li>
                    <li><strong>Valley Splitting in Si $\{100\}$:</strong> The 6 conduction band valleys split into 2 unprimed valleys with heavy longitudinal mass ($m_l = 0.98 m_0$) in the confinement direction and 4 primed valleys with light transverse mass ($m_t = 0.19 m_0$). The lower subband provides higher in-plane transport mobility!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Quantum Subband Shift: } \Delta V_{th,\text{quantum}} \approx \frac{\Delta E_1}{q} = \frac{\hbar^2 \pi^2}{2 q m_z^* T_{\text{body}}^2}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Landauer-Büttiker Ballistic Transport &amp; Quantum Conductance</h3>
                <p>When the channel length $L_g$ drops below the carrier mean free path ($L_g < \lambda_{\text{mfp}} \approx 10–15\text{ nm}$ in silicon), electrons traverse from source to drain without undergoing a single scattering event. Classical drift-diffusion mobility becomes irrelevant; current is governed by the <strong>Landauer-Büttiker Ballistic Transport</strong> formalism:</p>
                <p>Current is limited not by channel friction, but by the finite number of transverse quantum modes $M$ that can fit across the channel width and the fundamental <strong>quantum of conductance</strong> $G_0 = 2q^2 / h$:</p>
                <ul>
                    <li><strong>Conductance Quantum:</strong> $G_0 = \frac{2q^2}{h} \approx 77.48\,\mu\text{S} \implies R_{\text{contact,min}} = \frac{h}{2q^2 M} \approx \frac{12.9\,\text{k}\Omega}{M}$.</li>
                    <li><strong>Ballistic Ratio ($\mathcal{B}$):</strong> $\mathcal{B} = \frac{\lambda_{\text{mfp}}}{\lambda_{\text{mfp}} + L_g}$. For $12\text{ nm}$ GAA nanosheets, $\mathcal{B} \approx 0.70–0.85$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Landauer Ballistic Formula: } I_D = \frac{2q}{h} \sum_{i=1}^M \int_{E_i}^{\infty} \mathcal{T}_i(E) \left[ f_S(E) - f_D(E) \right] dE$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Coupled Poisson-Schrödinger &amp; Non-Equilibrium Green's Function (NEGF)</h3>
                <p>To accurately simulate 2nm GAA nanosheets and CFETs, commercial TCAD tools solve the coupled <strong>Poisson-Schrödinger</strong> equations self-consistently using the Non-Equilibrium Green's Function (NEGF) method on open boundary systems:</p>
                <p>The device Hamiltonian matrix $H$ is augmented by open contact self-energy matrices $\Sigma_S(E)$ and $\Sigma_D(E)$ that account for electron injection and absorption by the semi-infinite source/drain reservoirs:</p>
                <ul>
                    <li><strong>Retarded Green's Function:</strong> $G(E) = \left[ (E + i\eta)I - H - \Sigma_S(E) - \Sigma_D(E) \right]^{-1}$.</li>
                    <li><strong>Broadening Function:</strong> $\Gamma_{S,D} = i \left[ \Sigma_{S,D} - \Sigma_{S,D}^\dagger \right]$, representing carrier injection lifetime.</li>
                    <li><strong>Density Matrix:</strong> $\rho = \frac{1}{2\pi} \int \left[ G \Gamma_S G^\dagger f_S(E) + G \Gamma_D G^\dagger f_D(E) \right] dE$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Transmission Probability: } \mathcal{T}(E) = \text{Trace}\left[ \Gamma_S(E) G(E) \Gamma_D(E) G^\dagger(E) \right]$$
            </div>
        </div>
    </div>

    <!-- Lab 6: PhD -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 6</div>
        <div class="lab-title">Poisson-Schrödinger Quantum Subband &amp; Ballistic Transmission Solver</div>
        <div class="lab-desc">Calculate quantum subband splitting $\Delta E_1$, quantum inversion capacitance $C_Q$, occupied ballistic modes $M$, and Landauer drive current for sub-3nm nanosheets.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Nanosheet Thickness ($T_{\text{body}}$ in nm): <span id="phdTbodyVal">4.5 nm</span></label>
                <input type="range" id="phdTbody" min="2.0" max="8.0" step="0.25" value="4.5" oninput="updatePhdLab()">
            </div>
            <div class="lab-input-group">
                <label>Inversion Sheet Density ($N_{\text{inv}}$ in $10^{12}\text{ cm}^{-2}$): <span id="phdNinvVal">10.0</span></label>
                <input type="range" id="phdNinv" min="4.0" max="20.0" step="0.5" value="10.0" oninput="updatePhdLab()">
            </div>
            <div class="lab-input-group">
                <label>Ballisticity Factor ($\mathcal{B} = \lambda_{\text{mfp}} / (\lambda_{\text{mfp}} + L_g)$): <span id="phdBallisticVal">0.80</span></label>
                <input type="range" id="phdBallistic" min="0.50" max="0.95" step="0.05" value="0.80" oninput="updatePhdLab()">
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">1st Subband Split ($\Delta E_1$)</div>
                <div class="lab-res-val" id="phdE1">46.2 meV</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Quantum Cap ($C_Q$)</div>
                <div class="lab-res-val" id="phdCinv">12.4 &mu;F/cm&sup2;</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Active Modes ($M / \mu\text{m}$)</div>
                <div class="lab-res-val" id="phdModes" style="color: #38bdf8;">62 Modes</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Ballistic Current ($I_{\text{ballistic}}$)</div>
                <div class="lab-res-val" id="phdIballistic" style="color: #8fd400;">1.82 mA/&mu;m &#9889;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 6 Assessment</div>
            <div class="quiz-title">Knowledge Check: Quantum Transport &amp; NEGF</div>
        </div>

        <div class="quiz-q-wrap" id="q-phd1">
            <div class="quiz-q-text">1. In ultra-thin silicon nanosheets ($T_{\text{body}} < 5\text{ nm}$), why does quantum spatial confinement increase the threshold voltage $V_{th}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd1', 0)">A) Quantum subband quantization elevates the lowest allowable ground state energy $E_1$ above the bulk conduction band edge, requiring greater gate potential to fill.</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 1)">B) Electrons become heavier by absorbing dark matter from the vacuum.</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 2)">C) The gate oxide physically evaporates when touching thin silicon.</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 3)">D) Quantum confinement reverses the polarity of electric charge from negative to positive.</button>
            </div>
            <div class="quiz-explanation" id="exp-phd1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-phd2">
            <div class="quiz-q-text">2. What fundamental physical limit caps the maximum achievable drive current in a purely ballistic field-effect transistor with zero internal scattering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd2', 0)">A) Quantum contact resistance ($R_Q = h / (2q^2 M)$) arising from the finite number of occupied transverse conducting subband modes $M$.</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 1)">B) The speed of sound through the silicon crystal lattice.</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 2)">C) The boiling point of water in the cleanroom cooling pipes.</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 3)">D) Cosmic radiation shielding around the fab building.</button>
            </div>
            <div class="quiz-explanation" id="exp-phd2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-phd3">
            <div class="quiz-q-text">3. In the Non-Equilibrium Green's Function (NEGF) formalism, what mathematical role do the contact self-energy matrices $\Sigma_S(E)$ and $\Sigma_D(E)$ perform?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd3', 0)">A) They represent open boundary conditions that allow quantum mechanical exchange, injection, and broadening of carriers between the channel and semi-infinite reservoirs.</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 1)">B) They calculate the monetary electricity cost of running the server.</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 2)">C) They filter out random noise from the computer power cord.</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 3)">D) They convert SPICE netlists into Python scripts.</button>
            </div>
            <div class="quiz-explanation" id="exp-phd3"></div>
        </div>
    </div>

    <!-- Certificate 6 -->
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy (PhD) in Quantum Device Physics</h4>
            <p>Conferred for frontier doctoral research in subband splitting, Landauer-Büttiker ballistic transport, and self-consistent NEGF simulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential &#127891;</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SEMICONDUCTOR INDUSTRY FELLOW -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 &bull; Industry Fellow / Chief Scientist</div>
            <div class="level-title">Compact Modeling, TCAD &amp; Nanoscale Reliability</div>
            <div class="level-subtitle">Calibrate BSIM-CMG compact models, solve parasitic source/drain contact resistance ($R_{SD}$), and govern 10-year device reliability (BTI, HCD, TDDB).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Industry-Standard Compact Models: BSIM-CMG, BSIM-BULK &amp; PSP</h3>
                <p>Commercial foundries (TSMC, Samsung, Intel) cannot deliver TCAD numerical solvers to circuit designers because simulating 50 billion transistors with finite-element PDE solvers would take 1,000 years per clock cycle. Instead, device physicists develop <strong>Compact SPICE Models</strong>:</p>
                <p>The internationally standardized compact model for FinFET and GAA nanosheet architectures is <strong>BSIM-CMG (Compact Multi-Gate)</strong>, developed at UC Berkeley. BSIM-CMG utilizes a core surface-potential formulation solved analytically from Poisson's equation, guaranteeing zero mathematical singularities in charge, transconductance ($g_m$), and transcapacitance ($C_{ij}$) matrices across all operating corners.</p>
                <ul>
                    <li><strong>Continuous Across Regimes:</strong> Smooth unified transitions from subthreshold diffusion to strong-inversion velocity saturation.</li>
                    <li><strong>Symmetric Linearization:</strong> Preserves Gummel symmetry ($I_D(-V_{DS}) = -I_D(V_{DS})$) crucial for RF distortion analysis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{BSIM-CMG Core Potential: } \ln\left(\frac{q_m}{1 - q_m}\right) + 2 q_m = \frac{V_{GS} - V_0 - V(x)}{v_{\text{th}}}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>TCAD Process Calibration to Fab Silicon &amp; Parasitic $R_{SD}$</h3>
                <p>In technology nodes below $5\text{ nm}$, the intrinsic transistor channel has become so short ($L_g \approx 12\text{ nm}$) that channel resistance is no longer the primary speed limiter. The true killer of modern PPA is <strong>Parasitic Source/Drain Resistance ($R_{SD}$)</strong>:</p>
                <p>Total device resistance is $R_{\text{total}} = R_{\text{channel}} + 2 R_{SD}$, where $R_{SD} = R_{\text{contact}} + R_{\text{sheet}} + R_{\text{spreading}}$. As nanosheet contact contact areas shrink into atomic-scale slots, contact resistance skyrockets unless contact resistivity $\rho_c$ drops below $1.0 \times 10^{-9}\,\Omega\cdot\text{cm}^2$ using advanced silicide/germanide alloys (e.g. TiSi, NiPtSi):</p>
                <ul>
                    <li><strong>Current Degradation:</strong> Extrinsic transconductance degrades: $g_{m,\text{ext}} = \frac{g_{m0}}{1 + g_{m0} R_S}$.</li>
                    <li><strong>Foundry PDK Rule:</strong> If $R_{SD} > 15\,\% R_{\text{total}}$, node speedup benefits are almost completely erased!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Contact Resistance: } R_{\text{contact}} = \frac{\rho_c}{A_{\text{contact}}} = \frac{\rho_c}{N_{\text{sheets}} \cdot 2 (W_{\text{ns}} + T_{\text{ns}}) \cdot L_{\text{contact}}}$$
            </div>
        </div>

        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>10-Year Device Reliability Physics: BTI Threshold Creep, HCD &amp; TDDB</h3>
                <p>Foundries qualify microchips for 10-year operating lifetimes ($100{,}000\text{ hours}$) under rigorous automotive and hyperscale temperature corners ($-40^\circ\text{C}$ to $+125^\circ\text{C}$). Over lifetime, three microscopic degradation physics dominate device mortality:</p>
                <ul>
                    <li><strong>Bias Temperature Instability (BTI):</strong> Negative BTI in pFETs and Positive BTI in nFETs depassivate Si-H bonds at the gate interface, trapping positive/negative charges that shift threshold voltage: $\Delta V_{th}(t) = A \cdot t^n V_{GS}^\gamma \exp(-E_a / k_B T)$ with $n \approx 0.16–0.25$.</li>
                    <li><strong>Hot Carrier Degradation (HCD):</strong> Energetic electrons accelerated by lateral pinch-off fields smash into the dielectric spacer, generating interface trap states.</li>
                    <li><strong>Time-Dependent Dielectric Breakdown (TDDB):</strong> High gate electric fields generate percolating oxygen vacancy chains through $\text{HfO}_2$, leading to catastrophic dielectric short-circuit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Weibull TDDB Reliability: } F(t) = 1 - \exp\left(-\left[\frac{t}{\eta}\right]^\beta\right) \implies \text{MTTF} \propto \mathcal{E}_{ox}^{-\gamma}$$
            </div>
        </div>
    </div>

    <!-- Lab 7: Industry Fellow -->
    <div class="lab-card">
        <div class="lab-tag">&#9881;&#65039; Interactive Laboratory 7</div>
        <div class="lab-title">Advanced Node Compact Model Calibration &amp; Parasitic $R_{SD}$ Sizer</div>
        <div class="lab-desc">Simulate the impact of parasitic contact resistivity $\rho_c$, spacer geometry, and 10-year BTI aging on 3nm GAA nanosheet and 2nm CFET foundry performance.</div>
        
        <div class="lab-controls">
            <div class="lab-input-group">
                <label>Contact Resistivity ($\rho_c$ in $10^{-9}\,\Omega\cdot\text{cm}^2$): <span id="proRocVal">1.2</span></label>
                <input type="range" id="proRoc" min="0.4" max="4.0" step="0.2" value="1.2" oninput="updateProLab()">
            </div>
            <div class="lab-input-group">
                <label>Inner Spacer Length ($L_{\text{sp}}$ in nm): <span id="proLspVal">6 nm</span></label>
                <input type="range" id="proLsp" min="3" max="12" step="1" value="6" oninput="updateProLab()">
            </div>
            <div class="lab-input-group">
                <label>Operating Temperature ($T$ in $^\circ\text{C}$): <span id="proTempVal">85 &deg;C</span></label>
                <input type="range" id="proTemp" min="25" max="125" step="5" value="85" oninput="updateProLab()">
            </div>
            <div class="lab-input-group">
                <label>10-Year Stress Bias Voltage ($V_{\text{stress}}$ in V): <span id="proVstressVal">0.85 V</span></label>
                <input type="range" id="proVstress" min="0.65" max="1.10" step="0.05" value="0.85" oninput="updateProLab()">
            </div>
        </div>

        <div class="lab-results">
            <div class="lab-res-item">
                <div class="lab-res-label">Series Resistance ($R_{SD}$)</div>
                <div class="lab-res-val" id="proRsd">142 &Omega;&middot;&mu;m</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">$I_D$ Drive Loss ($\Delta I_D / I_D$)</div>
                <div class="lab-res-val" id="proIdDeg">-12.8%</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">10-Year BTI Shift ($\Delta V_{th}$)</div>
                <div class="lab-res-val" id="proBtiShift" style="color: #fbbf24;">+24.5 mV</div>
            </div>
            <div class="lab-res-item">
                <div class="lab-res-label">Fab Sign-Off Verdict</div>
                <div class="lab-res-val" id="proYield" style="color: #8fd400;">PDK Sign-Off Qualified &#9989;</div>
            </div>
        </div>
    </div>

    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">&#127891; Level 7 Assessment</div>
            <div class="quiz-title">Knowledge Check: Compact Modeling &amp; Fab Qualification</div>
        </div>

        <div class="quiz-q-wrap" id="q-pro1">
            <div class="quiz-q-text">1. Why is the BSIM-CMG surface-potential based compact model universally mandated by foundries (TSMC, Intel, Samsung) for SPICE circuit simulations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro1', 0)">A) It provides continuous, singularity-free analytical equations for charge, currents, and transconductances from subthreshold to saturation without mathematical glitches.</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 1)">B) It is written in machine assembly code to save disk drive space.</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 2)">C) It forces all microchips to run at exactly 1 GHz clock speed.</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 3)">D) It replaces silicon simulation with random number generation.</button>
            </div>
            <div class="quiz-explanation" id="exp-pro1"></div>
        </div>

        <div class="quiz-q-wrap" id="q-pro2">
            <div class="quiz-q-text">2. As gate length scales below 15nm in GAA nanosheets, why does parasitic series resistance $R_{SD}$ become the dominant limiter of logic performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro2', 0)">A) Contact area shrinks exponentially, making contact resistance $\rho_c / A_{\text{contact}}$ a larger fraction of total device impedance than the channel itself.</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 1)">B) Copper wires evaporate due to electromagnetic radiation.</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 2)">C) The source and drain terminals lose their dopant atoms into outer space.</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 3)">D) Transistors stop conducting electricity in the dark.</button>
            </div>
            <div class="quiz-explanation" id="exp-pro2"></div>
        </div>

        <div class="quiz-q-wrap" id="q-pro3">
            <div class="quiz-q-text">3. What physical kinetic model describes the threshold voltage drift $\Delta V_{th}$ over 10 years of continuous operation due to Negative Bias Temperature Instability (NBTI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro3', 0)">A) Reaction-diffusion of hydrogen depassivating Si-H bonds at the dielectric interface, scaling as a fractional power law of time ($t^n$, $n \approx 0.16–0.25$).</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 1)">B) Instantaneous linear degradation that destroys the chip in exactly 10 days.</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 2)">C) Zero degradation because silicon oxide bonds never break under electrical stress.</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 3)">D) Exponential acceleration where $V_{th}$ doubles every minute.</button>
            </div>
            <div class="quiz-explanation" id="exp-pro3"></div>
        </div>
    </div>

    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Transistor Device Physics Fellow</h4>
            <p>Conferred for executive mastery of BSIM-CMG compact modeling, parasitic contact minimization, TCAD calibration, and 10-year reliability sign-off.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential &#127891;</button>
        </div>
    </div>

    <!-- Fellow Medal Box -->
    <div class="fellow-badge-box">
        <div class="fellow-medal-icon">&#127941;</div>
        <div class="fellow-badge-title">Distinguished Transistor Device Physics Fellow</div>
        <div class="fellow-badge-sub">This prestigious credential recognizes paramount technical authority across solid-state physics, sub-micron carrier transport, Poisson-Schrödinger quantum mechanics, compact SPICE model formulation, and commercial foundry fab qualification.</div>
        <button class="cert-btn" style="background: #fbbf24; color: #000000;" onclick="generateCert(7)">Claim Fellow Medal &amp; Certificate &#128279;</button>
    </div>
</div>

</main>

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
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;"></div>
      <p style="color: #4a4a40; font-size: 0.95rem; line-height: 1.6; max-width: 520px; margin: 0 auto 22px;" id="certDesc"></p>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-XDEV-L1-00000000-VERIFIED</div>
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
</div>

<!-- Footer -->
<footer class="footer">
    <div style="max-width: 1240px; margin: 0 auto; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; text-align: left; margin-bottom: 24px;">
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Silicon Architecture &amp; Materials</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/materials.php">Materials</a>
                <a href="/devices.php">Devices</a>
                <a href="/chipdesign.php">Chip Design</a>
                <a href="/wafermanufacturing.php">Wafer Manufacturing</a>
                <a href="/sandstosilicon.php">From Sands to Silicon</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Transistor &amp; Physical Scaling</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/transistordevices.php" style="color: #76b900; font-weight: 700;">Transistor Devices</a>
                <a href="/transistor.php">Transistor</a>
                <a href="/transistor-sim.php">GAA/FinFET Transistor Simulator</a>
                <a href="/infrastructure.php">Infrastructure</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">AI &amp; Autonomous Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/ai.php">Artificial Intelligence</a>
                <a href="/llm.php">Large Language Models</a>
                <a href="/applications.php">LLM Applications</a>
                <a href="/agentplatform.php">Agent Platform</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">ChipFoundryServices</h4>
            <p style="font-size: 0.85rem; max-width: 300px; line-height: 1.5;">Advanced semiconductor education, physics simulation engines, and full-stack autonomous EDA intelligence.</p>
        </div>
    </div>
    <p style="text-align: center;">&copy; 2026 ChipFoundryServices.com &bull; Pioneering Semiconductor Carrier Transport &amp; Device Physics.</p>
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

// Level Switching
function switchLevel(lvl) {
    document.querySelectorAll('.level-container').forEach(function(el) {
        el.classList.remove('active');
    });
    document.querySelectorAll('.level-btn').forEach(function(el) {
        el.classList.remove('active');
    });
    var target = document.getElementById('level-' + lvl);
    if (target) target.classList.add('active');
    var btns = document.querySelectorAll('.level-btn');
    if (btns[lvl - 1]) btns[lvl - 1].classList.add('active');
    window.scrollTo({ top: 120, behavior: 'smooth' });
    setTimeout(renderMath, 50);
}

// Lab 1: Elementary
function updateElemLab() {
    var vgs = parseFloat(document.getElementById('elemGate').value);
    var vds = parseFloat(document.getElementById('elemDrain').value);
    var w = parseInt(document.getElementById('elemWidth').value, 10);
    
    document.getElementById('elemGateVal').innerText = vgs.toFixed(2) + " V";
    document.getElementById('elemDrainVal').innerText = vds.toFixed(2) + " V";
    document.getElementById('elemWidthVal').innerText = w + "x";
    
    var vth = 0.35;
    var state = "Tight Shut \uD83D\uDD12";
    var id = 0;
    var leak = (12 * (1 + (vds * 2.0))).toFixed(0);
    var verdict = "Digital '0' (Standby) \uD83D\uDD12";
    
    if (vgs > vth) {
        var overdrive = vgs - vth;
        id = Math.round(150 * overdrive * vds * (w / 2.0));
        if (id < 100) {
            state = "Trickling Stream \uD83D\uDCA7";
            verdict = "Subthreshold Switch \u26A0\uFE0F";
        } else {
            state = "Wide Open Stream \uD83D\uDCA6";
            verdict = "Active Digital '1' \u2705";
        }
    } else {
        id = (leak / 1000).toFixed(2);
    }
    
    document.getElementById('elemState').innerText = state;
    document.getElementById('elemCurrent').innerText = id + " \u03BCA";
    document.getElementById('elemLeak').innerText = leak + " pA";
    document.getElementById('elemVerdict').innerText = verdict;
}

// Lab 2: Level 2
function updateMidLab() {
    var naLog = parseFloat(document.getElementById('midNa').value);
    var ndLog = parseFloat(document.getElementById('midNd').value);
    var vr = parseFloat(document.getElementById('midVr').value);
    
    document.getElementById('midNaVal').innerText = "1e" + naLog.toFixed(1);
    document.getElementById('midNdVal').innerText = "1e" + ndLog.toFixed(1);
    document.getElementById('midVrVal').innerText = vr.toFixed(2) + " V";
    
    var na = Math.pow(10, naLog);
    var nd = Math.pow(10, ndLog);
    var ni = 1.5e10; // silicon at 300K
    var vt = 0.0259;
    
    var vbi = vt * Math.log((na * nd) / (ni * ni));
    vbi = Math.max(0.5, Math.min(1.05, vbi));
    
    var eps_si = 11.7 * 8.854e-14; // F/cm
    var q = 1.602e-19;
    var totalDopingInv = (1.0 / na) + (1.0 / nd);
    var wdepCm = Math.sqrt((2.0 * eps_si * (vbi + vr) * totalDopingInv) / q);
    var wdepNm = Math.round(wdepCm * 1e7);
    
    var cjFf = ((eps_si / wdepCm) * 1e-8 * 1e15).toFixed(2); // fF/um^2
    
    document.getElementById('midVbi').innerText = vbi.toFixed(2) + " V";
    document.getElementById('midWdep').innerText = wdepNm + " nm";
    document.getElementById('midCj').innerText = cjFf + " fF/\u03BCm\u00B2";
    
    var safety = "Safe Operating Area \u2705";
    if (vr > 4.0 && wdepNm < 60) safety = "Avalanche Warning! \u26A0\uFE0F";
    document.getElementById('midSafety').innerText = safety;
}

// Lab 3: Level 3
function updateHighLab() {
    var eot = parseFloat(document.getElementById('highEot').value);
    var naLog = parseFloat(document.getElementById('highNa').value);
    var gateWf = parseFloat(document.getElementById('highGate').value);
    
    document.getElementById('highEotVal').innerText = eot.toFixed(1) + " nm";
    document.getElementById('highNaVal').innerText = "1e" + naLog.toFixed(1);
    
    var eps_ox = 3.9 * 8.854e-14;
    var coxUf = (eps_ox / (eot * 1e-7) * 1e6).toFixed(2); // uF/cm^2
    
    var na = Math.pow(10, naLog);
    var ni = 1.5e10;
    var vt = 0.0259;
    var phiB = vt * Math.log(na / ni);
    var twoPhiB = 2.0 * phiB;
    
    var chi_si = 4.05;
    var eg_si = 1.12;
    var ef_si = chi_si + (eg_si / 2.0) + phiB;
    var vfb = gateWf - ef_si;
    
    var eps_si = 11.7 * 8.854e-14;
    var q = 1.602e-19;
    var qdep = Math.sqrt(2.0 * eps_si * q * na * twoPhiB);
    var coxF = (eps_ox / (eot * 1e-7));
    var vth = vfb + twoPhiB + (qdep / coxF);
    
    document.getElementById('highCox').innerText = coxUf + " \u03BCF/cm\u00B2";
    document.getElementById('highPhiB').innerText = twoPhiB.toFixed(2) + " V";
    document.getElementById('highVth').innerText = vth.toFixed(2) + " V";
    
    var status = "FinFET / GAA Compatible \u2705";
    if (vth < 0.15) status = "Low Vth Leakage Corner \u26A0\uFE0F";
    if (vth > 0.75) status = "High Vth Slow Speed Corner \u26A0\uFE0F";
    document.getElementById('highStatus').innerText = status;
}

// Lab 4: College
function updateColLab() {
    var l = parseInt(document.getElementById('colL').value, 10);
    var vov = parseFloat(document.getElementById('colVgs').value);
    var vds = parseFloat(document.getElementById('colVds').value);
    var mu0 = parseInt(document.getElementById('colMu').value, 10);
    
    document.getElementById('colLVal').innerText = l + " nm";
    document.getElementById('colVgsVal').innerText = vov.toFixed(2) + " V";
    document.getElementById('colVdsVal').innerText = vds.toFixed(2) + " V";
    document.getElementById('colMuVal').innerText = mu0 + " cm\u00B2/V\u00B7s";
    
    var vsat = 1.0e7; // cm/s
    var ecrit = (2.0 * vsat / mu0) / 1000.0; // kV/cm
    document.getElementById('colEcrit').innerText = ecrit.toFixed(1) + " kV/cm";
    
    var l_cm = l * 1e-7;
    var vdsat_classic = vov;
    var ecrit_l = (ecrit * 1000.0) * l_cm;
    var vdsat = (vov * ecrit_l) / (vov + ecrit_l);
    document.getElementById('colVdsat').innerText = vdsat.toFixed(2) + " V";
    
    var eot = 0.9e-7;
    var eps_ox = 3.9 * 8.854e-14;
    var cox = eps_ox / eot;
    
    var idsat = cox * vsat * (vov - vdsat) * 1e4 * 1e6; // uA/um
    idsat = Math.round(idsat * (Math.min(vds, vdsat) / vdsat));
    document.getElementById('colIdsat').innerText = idsat + " \u03BCA/\u03BCm";
    
    var satRatio = Math.min(96, Math.round((1.0 - (vdsat / vov)) * 100));
    document.getElementById('colVsatDeg').innerText = satRatio + "% Saturated \u26A1";
}

// Lab 5: Master's MS
function updateMasLab() {
    var lg = parseInt(document.getElementById('masLg').value, 10);
    var tch = parseFloat(document.getElementById('masTch').value);
    var eot = parseFloat(document.getElementById('masEot').value);
    var nGate = parseInt(document.getElementById('masArch').value, 10);
    
    document.getElementById('masLgVal').innerText = lg + " nm";
    document.getElementById('masTchVal').innerText = tch.toFixed(1) + " nm";
    document.getElementById('masEotVal').innerText = eot.toFixed(2) + " nm";
    
    var lambda = Math.sqrt((11.7 / (nGate * 3.9)) * tch * eot);
    document.getElementById('masLambda').innerText = lambda.toFixed(1) + " nm";
    
    var ratio = lg / lambda;
    document.getElementById('masLgRatio').innerText = ratio.toFixed(1) + "x (" + (ratio >= 4.5 ? "Good" : "Degraded") + ")";
    
    var swing = Math.round(60.0 * (1.0 + (0.8 * Math.exp(-ratio / 1.8))));
    document.getElementById('masSwing').innerText = swing + " mV/dec";
    
    var dibl = Math.round(180.0 * Math.exp(-ratio / 1.9));
    document.getElementById('masDibl').innerText = dibl + " mV/V " + (dibl < 60 ? "\u2705" : "\u26A0\uFE0F");
}

// Lab 6: PhD
function updatePhdLab() {
    var tbody = parseFloat(document.getElementById('phdTbody').value);
    var ninv = parseFloat(document.getElementById('phdNinv').value);
    var ballistic = parseFloat(document.getElementById('phdBallistic').value);
    
    document.getElementById('phdTbodyVal').innerText = tbody.toFixed(1) + " nm";
    document.getElementById('phdNinvVal').innerText = ninv.toFixed(1);
    document.getElementById('phdBallisticVal').innerText = ballistic.toFixed(2);
    
    var hbar = 1.054e-34;
    var m0 = 9.109e-31;
    var mz = 0.98 * m0;
    var t_m = tbody * 1e-9;
    var e1_joules = (hbar * hbar * Math.PI * Math.PI) / (2.0 * mz * t_m * t_m);
    var e1_mev = (e1_joules / 1.602e-19 * 1000.0).toFixed(1);
    document.getElementById('phdE1').innerText = e1_mev + " meV";
    
    var cinv = (10.0 + (ninv * 0.25)).toFixed(1);
    document.getElementById('phdCinv').innerText = cinv + " \u03BCF/cm\u00B2";
    
    var modes = Math.round(15 * Math.sqrt(ninv * 1e12 / 1e12) * (tbody / 3.0));
    document.getElementById('phdModes').innerText = modes + " Modes";
    
    var iballistic = (1.1 * ballistic * (ninv / 10.0) * (tbody / 4.0)).toFixed(2);
    document.getElementById('phdIballistic').innerText = iballistic + " mA/\u03BCm \u26A1";
}

// Lab 7: Industry Fellow
function updateProLab() {
    var roc = parseFloat(document.getElementById('proRoc').value);
    var lsp = parseInt(document.getElementById('proLsp').value, 10);
    var temp = parseInt(document.getElementById('proTemp').value, 10);
    var vstress = parseFloat(document.getElementById('proVstress').value);
    
    document.getElementById('proRocVal').innerText = roc.toFixed(1);
    document.getElementById('proLspVal').innerText = lsp + " nm";
    document.getElementById('proTempVal').innerText = temp + " \u00B0C";
    document.getElementById('proVstressVal').innerText = vstress.toFixed(2) + " V";
    
    var rsd = Math.round((roc * 85) + (lsp * 6.5));
    document.getElementById('proRsd').innerText = rsd + " \u03A9\u00B7\u03BCm";
    
    var deg = ((rsd / (rsd + 600.0)) * 100.0).toFixed(1);
    document.getElementById('proIdDeg').innerText = "-" + deg + "%";
    
    var bti = (18.0 * (vstress / 0.8) * (1.0 + ((temp - 25.0) / 100.0))).toFixed(1);
    document.getElementById('proBtiShift').innerText = "+" + bti + " mV";
    
    var yieldStatus = "PDK Sign-Off Qualified \u2705";
    if (rsd > 200 || bti > 35) yieldStatus = "Reliability Alert \u26A0\uFE0F";
    document.getElementById('proYield').innerText = yieldStatus;
}

// Quiz Grading System
var quizAnswers = {
    elem1: { correct: 0, exp: "Correct! Positive gate voltage creates an electric field pulling electrons into the channel, opening the valve so current flows." },
    elem2: { correct: 1, exp: "Correct! Billions of microscopic transistors switching billions of times per second dissipate capacitive energy CV\u00B2f as thermal heat." },
    elem3: { correct: 2, exp: "Correct! Silicon transistors are solid-state with zero moving parts; electrostatic fields steer electrons through static silicon lattices." },
    mid1: { correct: 0, exp: "Correct! Uncompensated positive donor ions and negative acceptor ions left behind by carrier diffusion set up the internal built-in potential V_bi." },
    mid2: { correct: 1, exp: "Correct! Reverse bias pulls electrons and holes away from the junction interface, widening the space-charge depletion barrier." },
    mid3: { correct: 2, exp: "Correct! The oxide dielectric blocks DC current, providing high input impedance and pure voltage control with near-zero static power." },
    high1: { correct: 0, exp: "Correct! Strong inversion begins when the surface potential phi_s bends to twice the bulk potential 2*phi_B, matching bulk majority concentration." },
    high2: { correct: 1, exp: "Correct! High-k dielectrics (HfO2) allow a physically thicker layer that blocks quantum tunneling while maintaining thin EOT gate control." },
    high3: { correct: 2, exp: "Correct! Higher acceptor doping NA increases depletion charge that must be uncovered by gate voltage before inversion can form, increasing Vth." },
    col1: { correct: 0, exp: "Correct! Intense lateral electric fields cause carrier velocity to saturate at v_sat ~ 10^7 cm/s, turning the quadratic square-law into linear scaling." },
    col2: { correct: 1, exp: "Correct! At high transverse electric fields, electrons are forced against atomic step terraces, making surface roughness scattering dominant." },
    col3: { correct: 0, exp: "Correct! The gradual channel approximation assumes lateral electric field gradients are far smaller than vertical gate field gradients." },
    mas1: { correct: 0, exp: "Correct! Boltzmann statistics dictate that carrier injection over a barrier has a fundamental thermal limit of (k_B T / q)*ln(10) ~ 59.6 mV/dec at 300K." },
    mas2: { correct: 1, exp: "Correct! DIBL lowers the source-to-channel injection barrier at high drain bias, causing threshold roll-off and exponential standby leakage." },
    mas3: { correct: 0, exp: "Correct! High gate-drain overlap fields cause valence electrons in the drain to quantum-tunnel directly across the bandgap into the conduction band." },
    phd1: { correct: 0, exp: "Correct! Quantum subband splitting shifts the lowest allowable conduction energy state upward, requiring extra gate voltage to invert." },
    phd2: { correct: 0, exp: "Correct! Even with zero scattering, quantum contact resistance h/(2q\u00B2M) limits current due to the finite number of occupied transverse modes M." },
    phd3: { correct: 0, exp: "Correct! Contact self-energies act as non-Hermitian boundary terms representing carrier injection, absorption, and level broadening by the leads." },
    pro1: { correct: 0, exp: "Correct! BSIM-CMG uses a surface-potential formulation that ensures continuous charge and capacitance derivatives without discontinuities in SPICE." },
    pro2: { correct: 0, exp: "Correct! Contact area shrinks quadratically, making parasitic series contact resistance rho_c / A_contact dominate over channel resistance." },
    pro3: { correct: 0, exp: "Correct! Reaction-diffusion of hydrogen depassivating Si-H bonds under bias temperature instability follows a fractional power law of time t^n." }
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
    }
}

const certData = {
    "1": { "title": "Junior Transistor Device Apprentice", "sub": "Level 1 Certificate", "desc": "Earned for mastering the water valve analogy, Source/Drain/Gate terminals, and high-speed electron gating." },
    "2": { "title": "Certified Junction & Field-Effect Specialist", "sub": "Level 2 Certificate", "desc": "Earned for demonstrating mastery over space-charge electrostatics, built-in potential, and depletion layer modulation." },
    "3": { "title": "Advanced MOS Electrostatics Specialist", "sub": "Level 3 Certificate", "desc": "Earned for rigorous mastery of MOS band bending, channel inversion conditions, threshold voltage derivations, and HKMG scaling." },
    "4": { "title": "Bachelor of Science in Transistor Device Physics", "sub": "Level 4 Certificate", "desc": "Earned for undergraduate mastery of gradual channel transport, velocity saturation kinetics, and Matthiessen mobility scattering." },
    "5": { "title": "Master of Science in Sub-Micron Device Physics", "sub": "Level 5 Certificate", "desc": "Conferred for graduate mastery of 2D electrostatic screening length, DIBL mitigation, subthreshold swing thermodynamics, and GIDL leakage." },
    "6": { "title": "Doctor of Philosophy (PhD) in Quantum Device Physics", "sub": "Level 6 Certificate", "desc": "Conferred for frontier doctoral research in subband splitting, Landauer-Büttiker ballistic transport, and self-consistent NEGF simulation." },
    "7": { "title": "Distinguished Transistor Device Physics Fellow", "sub": "Level 7 Certificate", "desc": "Conferred for executive mastery of BSIM-CMG compact modeling, parasitic contact minimization, TCAD calibration, and 10-year reliability sign-off." }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('l' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-XDEV-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Initialize on DOM Ready
window.addEventListener('DOMContentLoaded', function() {
    renderMath();
    updateElemLab();
    updateMidLab();
    updateHighLab();
    updateColLab();
    updateMasLab();
    updatePhdLab();
    updateProLab();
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
