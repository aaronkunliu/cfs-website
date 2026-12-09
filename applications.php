<?php
// CFS LLM Applications & Edge-to-Cloud Systems
// Standalone masterclasses from Level 1 to Level 7, up to Principal Silicon & AI Systems Architects.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>LLM Applications & Systems | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS LLM Applications & Edge-to-Cloud Systems: comprehensive masterclasses & interactive systems labs from Level 1 to Level 7 and principal AI architects. Edge AI silicon, mobile NPUs, thermal throttling, INT8/INT4 quantization, real-time multimodal latency, RAG architectures, continuous cloud batching (vLLM), autonomous vehicle sensor fusion, ISO 26262 ASIL-D safety, and enterprise TCO economics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/applications.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="LLM Applications & Systems | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering edge-to-cloud AI deployment, mobile NPU acceleration, autonomous vehicle safety loops, hyperscale vLLM serving, and enterprise unit economics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/applications.php">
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
        .header-nav { display: flex; align-items: center; gap: 16px; font-size: 0.88rem; flex-wrap: wrap; }
        .header-nav a { color: #d4d4d4; font-weight: 500; }
        .header-nav a:hover { color: #76b900; text-decoration: none; }
        .header-nav > a:not(:first-child):not(.cta-header-btn):not([style*="10a37f"]) { display: none !important; }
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
            background: linear-gradient(135deg, #76b900 0%, #8fd400 50%, #c6ec8a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            max-width: 1192px;
            margin: 0 auto 26px;
            font-size: 1.15rem;
            color: #a3a3a3;
            line-height: 1.6;
        }

        /* University Level Selector Bar */
        .level-bar-wrap {
            position: sticky; top: 61px; z-index: 900;
            background: rgba(0,0,0, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #2a2a2a;
            padding: 10px 16px;
            overflow-x: auto;
            white-space: nowrap;
        }
        .level-bar {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        .level-btn {
            background: #0f0f0f;
            border: 1px solid #2a2a2a;
            color: #a3a3a3;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .level-btn:hover {
            color: #f2f2f2;
            border-color: #3a3a3a;
            background: #111111;
        }
        .level-btn.active {
            background: #76b900;
            color: #ffffff;
            border-color: #76b900;
            box-shadow: 0 0 16px rgba(118,185,0, 0.4);
        }

        /* Content Container */
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 40px 24px 80px;
        }

        /* Level Content Section */
        .level-section {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        .level-section.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .level-header {
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .level-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .level-num-badge {
            width: 52px; height: 52px;
            border-radius: 12px;
            background: linear-gradient(135deg, #76b900, #76b900);
            color: #ffffff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            font-weight: 850;
            box-shadow: 0 4px 12px rgba(118,185,0, 0.3);
        }
        .level-title-wrap h2 {
            font-size: 1.85rem;
            color: #ffffff;
            font-weight: 800;
            line-height: 1.2;
        }
        .level-title-wrap .subtitle {
            font-size: 0.95rem;
            color: #a3a3a3;
            font-weight: 500;
            margin-top: 4px;
        }

        /* Module Card */
        .module-card {
            background: #0f0f0f;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            transition: border-color 0.2s;
        }
        .module-card:hover {
            border-color: #3a3a3a;
        }
        .module-badge {
            display: inline-block;
            background: rgba(118,185,0, 0.12);
            color: #8fd400;
            border: 1px solid rgba(118,185,0, 0.3);
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .module-card h3 {
            font-size: 1.45rem;
            color: #ffffff;
            font-weight: 750;
            margin-bottom: 16px;
        }
        .module-card p {
            font-size: 1.02rem;
            color: #d4d4d4;
            margin-bottom: 18px;
            line-height: 1.68;
        }
        .module-card ul, .module-card ol {
            margin: 0 0 20px 24px;
            color: #d4d4d4;
        }
        .module-card li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        /* Formula Box */
        .formula-box {
            background: #111111;
            border-left: 4px solid #76b900;
            border-radius: 0 10px 10px 0;
            padding: 20px 24px;
            margin: 22px 0;
            overflow-x: auto;
        }
        .formula-box .formula-desc {
            font-size: 0.84rem;
            color: #a3a3a3;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        /* Callout Box */
        .callout {
            background: rgba(42,42,42, 0.5);
            border: 1px solid #3a3a3a;
            border-radius: 10px;
            padding: 18px 22px;
            margin: 20px 0;
            display: flex; gap: 14px;
        }
        .callout-icon { font-size: 1.35rem; line-height: 1; flex-shrink: 0; }
        .callout-text { font-size: 0.95rem; color: #d4d4d4; line-height: 1.6; }
        .callout-text strong { color: #fafafa; }

        /* Interactive Lab Section */
        .lab-card {
            background: linear-gradient(180deg, #0f0f0f 0%, #111111 100%);
            border: 1px solid #76b900;
            border-radius: 16px;
            padding: 34px;
            margin-bottom: 40px;
            box-shadow: 0 8px 30px rgba(118,185,0, 0.12);
        }
        .lab-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(118,185,0, 0.3);
            flex-wrap: wrap;
            gap: 12px;
        }
        .lab-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 800;
        }
        .lab-badge {
            background: #76b900;
            color: #ffffff;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 750;
            text-transform: uppercase;
        }
        .lab-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }
        @media (max-width: 860px) {
            .lab-grid { grid-template-columns: 1fr; }
        }
        .lab-controls {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 22px;
        }
        .lab-display {
            background: #000000;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .control-group {
            margin-bottom: 18px;
        }
        .control-group label {
            display: flex;
            justify-content: space-between;
            font-size: 0.88rem;
            color: #d4d4d4;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .control-group input[type=range] {
            width: 100%;
            accent-color: #76b900;
            cursor: pointer;
        }
        .control-group select {
            width: 100%;
            background: #000000;
            border: 1px solid #3a3a3a;
            color: #f2f2f2;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            outline: none;
        }
        .metric-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #2a2a2a;
        }
        .metric-row:last-child { border-bottom: none; }
        .metric-label { font-size: 0.9rem; color: #a3a3a3; }
        .metric-val { font-size: 1.15rem; font-weight: 750; color: #8fd400; font-family: monospace; }

        /* Quiz Box */
        .quiz-card {
            background: #0f0f0f;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 36px;
        }
        .quiz-card h3 {
            font-size: 1.35rem;
            color: #ffffff;
            font-weight: 750;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .quiz-q {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2a2a2a;
        }
        .quiz-q:last-child { border-bottom: none; }
        .quiz-q-text {
            font-size: 1rem;
            font-weight: 600;
            color: #fafafa;
            margin-bottom: 12px;
        }
        .quiz-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .quiz-option {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 10px 16px;
            color: #d4d4d4;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.15s;
            display: flex; align-items: center; gap: 10px;
            text-align: left;
        }
        .quiz-option:hover {
            border-color: #3a3a3a;
            background: #131d31;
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
            color: #fca5a5;
        }
        .quiz-explanation {
            margin-top: 10px;
            padding: 12px 14px;
            background: rgba(17,17,17, 0.8);
            border-left: 3px solid #76b900;
            border-radius: 0 6px 6px 0;
            font-size: 0.88rem;
            color: #a3a3a3;
            display: none;
            line-height: 1.55;
        }

        /* Certificate Banner */
        .cert-banner {
            background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(0,0,0, 0.9) 100%);
            border: 1px dashed rgba(118,185,0, 0.5);
            border-radius: 14px;
            padding: 28px;
            text-align: center;
            margin-top: 20px;
        }
        .cert-banner h4 {
            font-size: 1.25rem;
            color: #ffffff;
            font-weight: 750;
            margin-bottom: 8px;
        }
        .cert-banner p {
            color: #a3a3a3;
            font-size: 0.92rem;
            max-width: 620px;
            margin: 0 auto 18px;
        }
        .cert-btn {
            background: #76b900;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .cert-btn:hover {
            background: #76b900;
            box-shadow: 0 4px 14px rgba(118,185,0, 0.35);
        }

        /* Certificate Modal */
        .cert-modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            z-index: 2000;
            align-items: center; justify-content: center;
            padding: 20px;
        }
        .cert-modal.active { display: flex; }
        .cert-content {
            background: #faf9f6;
            border: 14px solid #76b900;
            border-radius: 2px;
            max-width: 700px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 40px;
            text-align: center;
            position: relative;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
            font-family: Georgia, 'Times New Roman', serif;
        }
        .cert-border-inner {
            border: 1px solid rgba(118,185,0, 0.5);
            padding: 32px 24px;
            border-radius: 0;
        }
        .cert-close {
            position: absolute; top: -34px; right: -34px;
            background: #2a2a2a; border: 2px solid #faf9f6; color: #fff;
            width: 32px; height: 32px; border-radius: 50%;
            cursor: pointer; font-size: 1.1rem;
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
        /* L7 Distinguished Fellow Badge */
        .fellow-badge-wrap {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(118,185,0, 0.15) 100%);
            border: 2px solid #f59e0b;
            border-radius: 16px;
            padding: 34px;
            text-align: center;
            margin-top: 36px;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.15);
        }
        .fellow-gold-seal {
            width: 80px; height: 80px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.2rem;
            color: #ffffff;
            box-shadow: 0 0 24px rgba(245, 158, 11, 0.5);
        }

        /* Footer */
        .footer {
            border-top: 1px solid #2a2a2a;
            padding: 40px 24px;
            text-align: center;
            color: #8a8a8a;
            font-size: 0.88rem;
            background: #000000;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }
            .cert-form { display: flex; gap: 10px; max-width: 480px; margin: 0 auto 18px; flex-wrap: wrap; justify-content: center; }
        .cert-input {
            flex: 1; min-width:200px; background: #000000; border: 1px solid #3a3a3a;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
</style>
<style id="cfs-sidebar-css">
#cfs-sidebar { display: none; }
@media (min-width: 1024px) {
  #cfs-sidebar {
    display: flex; flex-direction: column;
    position: fixed; top: 0; left: 0; bottom: 0; width: 260px;
    background: #0d0d0d; border-right: 1px solid #262626;
    padding: 16px 12px; z-index: 500; overflow-y: auto; box-sizing: border-box;
  }
  body { padding-left: 260px; }
}
.cfs-sb-brand { display: flex; align-items: center; gap: 8px; padding: 4px 8px 18px 40px; font-weight: 700; font-size: 15px; color: #fff; text-decoration: none; }
.cfs-sb-new {
  display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px;
  background: #1a1a1a; border: 1px solid #333; color: #ececec; font-weight: 600; font-size: 14px;
  cursor: pointer; text-decoration: none; margin-bottom: 10px;
}
.cfs-sb-new:hover { background: #222; border-color: #76b900; }
.cfs-sb-item {
  display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px;
  color: #c8c8c8; font-size: 14px; cursor: pointer; text-decoration: none; background: none;
  border: none; width: 100%; text-align: left; font-family: inherit; box-sizing: border-box;
}
.cfs-sb-item:hover { background: #1a1a1a; color: #fff; }
.cfs-sb-empty { padding: 9px 12px; color: #666; font-size: 13px; }
.cfs-sb-section-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #777; margin: 18px 8px 6px; }
@media (min-width: 1024px) {
  #cfs-sidebar.cfs-collapsed { display: none !important; }
  body.cfs-sidebar-collapsed { padding-left: 0 !important; }
  #cfs-sb-toggle { display: flex !important; }
}
#cfs-sb-toggle {
  display: none; position: fixed; top: 14px; left: 14px; z-index: 600;
  width: 34px; height: 34px; align-items: center; justify-content: center;
  background: #1a1a1a; border: 1px solid #333; border-radius: 8px; cursor: pointer; color: #ececec;
}
#cfs-sb-toggle:hover { border-color: #76b900; }
header.header { display: none !important; }
footer.footer, footer { display: none !important; }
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
<script>
document.addEventListener('DOMContentLoaded', function(){
  try {
    if (localStorage.getItem('cfsSidebarCollapsed') === '1') {
      var sb = document.getElementById('cfs-sidebar');
      if (sb) sb.classList.add('cfs-collapsed');
      document.body.classList.add('cfs-sidebar-collapsed');
    }
  } catch(e){}
});
</script>
<button type="button" id="cfs-sb-toggle" title="Toggle sidebar" aria-label="Toggle sidebar" onclick="var sb=document.getElementById('cfs-sidebar'); var collapsed=sb.classList.toggle('cfs-collapsed'); document.body.classList.toggle('cfs-sidebar-collapsed', collapsed); try{localStorage.setItem('cfsSidebarCollapsed', collapsed ? '1' : '0');}catch(e){}">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
</button>
<script>
(function(){
  try {
    if (localStorage.getItem('cfsSidebarCollapsed') === '1') {
      document.documentElement.classList.add('cfs-sb-pending-collapse');
    }
  } catch(e){}
})();
</script>
<nav id="cfs-sidebar" aria-label="Primary">
    <a href="/" class="cfs-sb-brand">Superintelligence Platform</a>
    <div class="cfs-sb-section-label">Recent</div>
    <div id="cfs-sb-recent"></div>
</nav>


<!-- Header -->
<header class="header">
    <div class="header-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
            <line x1="12" y1="18" x2="12.01" y2="18"></line>
        </svg>
        <span>CFS LLM Applications Univ</span>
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
        <a href="/applications.php" style="color:#76b900;font-weight:700;">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/" style="margin-left: 8px; color: #f2f2f2;">&larr; Platform Home</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#128241; From Pocket Smart NPUs to Autonomous Vehicles & Hyperscale Cloud</div>
    <h1>LLM Applications & Systems</h1>
    <p>The definitive masterclass curriculum bridging deep neural networks and real-world silicon deployments. Master edge quantization (INT8/INT4/FP4), mobile NPUs, thermal throttling dynamics, continuous cloud batching (vLLM), sub-100ms autonomous vehicle safety loops, and enterprise unit economics.</p>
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

<main class="container">

<!-- LEVEL 1 -->
<section id="level-1" class="level-section active">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L1</div>
            <div class="level-title-wrap">
                <h2>Level 1: Smart Toys, Robot Eyes & Pocket Genies</h2>
                <div class="subtitle">Level 1 &bull; Edge AI, Sensors & Battery Budgets</div>
            </div>
        </div>
    </div>

    <!-- Module 1.1 -->
    <div class="module-card">
        <span class="module-badge">Module 1.1</span>
        <h3>The Brain in Your Pocket &mdash; How Phones Talk, Listen, and See</h3>
        <p>Have you ever asked your phone: <em>"What is the biggest dinosaur in the world?"</em> and it answered in a friendly human voice in less than one second? Or taken a photo at dusk and watched the phone instantly brighten the picture without any blur? That is not magic &mdash; that is an <strong>AI Application</strong> running right in the palm of your hand!</p>
        <p>Inside every modern smartphone sits a miniature electronic brain called an <strong>On-Device Neural Engine</strong> or <strong>NPU</strong> (Neural Processing Unit). Unlike big desktop computers that plug into the wall, your phone has to do smart things while running on a tiny battery that fits inside your pocket.</p>
        <div class="callout">
            <div class="callout-icon">&#129302;</div>
            <div class="callout-text"><strong>Real-World Magic:</strong> When you say "Hey Phone!", the phone doesn't send your voice across the ocean to a datacenter. A tiny microchip listens locally 24 hours a day using almost zero battery, waiting for that exact sound pattern!</div>
        </div>
    </div>

    <!-- Module 1.2 -->
    <div class="module-card">
        <span class="module-badge">Module 1.2</span>
        <h3>Robot Eyes & Bounding Boxes &mdash; Teaching Computers to See</h3>
        <p>When you look at a photograph of a park, your brain instantly sees: <em>"There is a golden retriever puppy, there is a red bicycle, and there is an oak tree!"</em> But to a computer chip, a photo is just a huge grid of millions of tiny colored dots called <strong>pixels</strong>.</p>
        <p>How does the AI turn numbers into vision? It uses an <strong>Object Detection Application</strong>. The chip scans the pixel grid and draws colorful rectangles called <strong>Bounding Boxes</strong> around every item it recognizes, attaching a tag and a confidence score:</p>
        <div class="formula-box">
            <div class="formula-desc">Visual Perception Equation</div>
            $$\text{Prediction} = \Big[\text{Label}: \text{"Golden Retriever"}, \quad \text{Box}: [x, y, w, h], \quad \text{Confidence}: 98.4\%\Big]$$
        </div>
        <p>If an autonomous robot toy sees a puppy in its bounding box, its motor controller commands: <em>"Stop rolling forward and wag your robotic tail!"</em></p>
    </div>

    <!-- Module 1.3 -->
    <div class="module-card">
        <span class="module-badge">Module 1.3</span>
        <h3>The Battery Budget &mdash; Why AI Can't Eat All Your Phone's Juice</h3>
        <p>Every calculation inside a silicon chip moves electric charges. Moving electric charges takes <strong>energy</strong> from the battery. If an AI model is too big or runs continuously without stopping, your phone will get hot in your hand and the battery will drop from 100% to 0% before lunchtime!</p>
        <p>Engineers use a strict rule called the <strong>Energy Budget</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Battery Depletion Rate</div>
            $$\text{Battery Life (Hours)} = \frac{\text{Battery Capacity (Watt-hours)}}{\text{Display Power} + \text{CPU Power} + \text{AI Chip Power (Watts)}}$$
        </div>
        <p>To make AI run all day on mobile devices, engineers design lightweight algorithms that use tiny sips of electricity instead of huge gulps!</p>
    </div>

    <!-- Interactive Lab 1 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#9889; Lab 1: Edge Device Battery & Energy Estimator</span>
            </div>
            <span class="lab-badge">Level 1 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Battery Capacity:</span> <span id="elemCapVal">4500</span> mAh</label>
                    <input type="range" id="elemCap" min="1000" max="10000" step="500" value="4500" oninput="updateElemLab()">
                </div>
                <div class="control-group">
                    <label><span>AI Inferences Per Hour:</span> <span id="elemInfVal">120</span> queries</label>
                    <input type="range" id="elemInf" min="10" max="600" step="10" value="120" oninput="updateElemLab()">
                </div>
                <div class="control-group">
                    <label><span>AI Chip Model Size:</span> <span id="elemModelVal">Lightweight Mobile SLM (2W)</span></label>
                    <select id="elemModel" onchange="updateElemLab()">
                        <option value="0.5">Ultra-Low Power Sensor Hub (0.5 Watts)</option>
                        <option value="2.0" selected>Lightweight Mobile SLM (2.0 Watts)</option>
                        <option value="6.0">Heavy Multimodal Neural Engine (6.0 Watts)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Total Hourly Energy Consumed:</span>
                    <span class="metric-val" id="elemHourlyWh">1.25 Wh</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Estimated Phone Battery Life:</span>
                    <span class="metric-val" id="elemLifeHrs">13.8 Hours</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Handset Thermal Sensation:</span>
                    <span class="metric-val" id="elemThermal">Cool & Comfortable &#129398;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 1 -->
    <div class="quiz-card">
        <h3>&#129504; Level 1 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-elem1">
            <div class="quiz-q-text">1. What special processor inside a smartphone is specifically built to run AI applications quickly without draining the battery?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem1', 0)">A) The mechanical volume button</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 1)">B) The Neural Processing Unit (NPU) / Neural Engine</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 2)">C) The tempered glass screen protector</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 3)">D) The plastic phone case</button>
            </div>
            <div class="quiz-explanation" id="exp-elem1">Correct! The NPU (Neural Processing Unit) is a specialized silicon block designed to perform millions of tiny AI multiplications with high efficiency.</div>
        </div>
        <div class="quiz-q" id="q-elem2">
            <div class="quiz-q-text">2. How does a visual AI application identify where an object is located in an image?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem2', 0)">A) It erases the pixels completely</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 1)">B) It draws a Bounding Box coordinates [x, y, w, h] around the object</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 2)">C) It shakes the phone screen</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 3)">D) It prints the image onto paper</button>
            </div>
            <div class="quiz-explanation" id="exp-elem2">Correct! Bounding boxes specify the bounding rectangle coordinates and dimensions of detected objects along with their confidence scores.</div>
        </div>
        <div class="quiz-q" id="q-elem3">
            <div class="quiz-q-text">3. Why do engineers design small, lightweight AI models for pocket phones instead of running massive 100-billion parameter models locally?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem3', 0)">A) Massive models would drain the phone battery in minutes and overheat the device</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 1)">B) Massive models make the phone heavier in weight</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 2)">C) Phones are only allowed to run calculators</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 3)">D) Mobile phones have no transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-elem3">Correct! Massive models exceed mobile memory and thermal budgets, draining batteries and causing severe thermal throttling.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(2)">Continue to Level 2 &rarr;</button>
    </div>

<!-- Certificate 1 -->
    <div class="cert-banner">
        <h4>Junior Edge AI & Smart Sensor Apprentice</h4>
        <p>Complete Level 1 modules and test your knowledge to claim your official CFS Junior Certificate.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">Claim Level 1 Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 2 -->
<section id="level-2" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L2</div>
            <div class="level-title-wrap">
                <h2>Level 2: Vision, Voice & Speech Models</h2>
                <div class="subtitle">Level 2 &bull; Multimodal Perception on Real Devices</div>
            </div>
        </div>
    </div>

    <!-- Module 2.1 -->
    <div class="module-card">
        <span class="module-badge">Module 2.1</span>
        <h3>Hearing, Seeing, and Speaking &mdash; Multimodal Feature Fusion</h3>
        <p>Humans do not experience reality through text alone. When someone speaks to you, your ears hear their acoustic voice frequencies, your eyes see their facial expressions and lip movements, and your mind combines both signals simultaneously. This is called <strong>Multimodal Perception</strong>.</p>
        <p>In modern edge applications, AI systems ingest raw soundwaves and video streams simultaneously:</p>
        <ul>
            <li><strong>Audio Streams:</strong> The microphone captures continuous sound pressure waves, which are transformed by a Fast Fourier Transform (FFT) into a 2D time-frequency heat map called a <strong>Mel-Spectrogram</strong>.</li>
            <li><strong>Visual Frames:</strong> The camera sensor streams RGB image frames divided into $16 \times 16$ pixel patches.</li>
            <li><strong>Cross-Attention Fusion:</strong> The visual tokens and acoustic spectrogram embeddings are multiplied together in a cross-attention layer so the model knows which voice belongs to which face on screen!</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Multimodal Feature Concatenation</div>
            $$\mathbf{Z}_{\text{fused}} = \text{LayerNorm}\Big(\mathbf{W}_{\text{audio}} \mathbf{x}_{\text{audio}} \oplus \mathbf{W}_{\text{vision}} \mathbf{x}_{\text{vision}}\Big)$$
        </div>
    </div>

    <!-- Module 2.2 -->
    <div class="module-card">
        <span class="module-badge">Module 2.2</span>
        <h3>The Real-Time 30 FPS Challenge &mdash; Perception Deadlines</h3>
        <p>If you are playing an action video game or using an augmented reality (AR) headset, the screen must update at least <strong>30 to 60 Frames Per Second (FPS)</strong>. If the frame rate drops below 30 FPS, the video stutters and makes you dizzy. That means your AI vision model has a strict deadline: it has only <strong>33 milliseconds ($33\,\text{ms}$)</strong> to complete all of its math before the next camera frame arrives!</p>
        <div class="formula-box">
            <div class="formula-desc">Frame Budget Inequality</div>
            $$t_{\text{capture}} + t_{\text{preprocess}} + t_{\text{inference}} + t_{\text{postprocess}} \le \frac{1000\,\text{ms}}{\text{Target FPS}} = 33.3\,\text{ms}$$
        </div>
        <p>If the AI inference takes $45\,\text{ms}$, the system misses its deadline, dropping frames and causing lag!</p>
    </div>

    <!-- Module 2.3 -->
    <div class="module-card">
        <span class="module-badge">Module 2.3</span>
        <h3>Small Language Models (SLMs) on Laptops &mdash; Running Offline</h3>
        <p>Until recently, if you wanted to chat with an AI, your computer had to send your text over Wi-Fi to a giant server farm. But what if you are on an airplane with no Wi-Fi? Or what if you want your private medical notes to never leave your laptop?</p>
        <p>Enter <strong>Small Language Models (SLMs)</strong>. Models with <strong>1 Billion to 3 Billion parameters</strong> (like Phi-3 Mini, Gemma-2B, or Llama-3.2-1B) are engineered with high parameter density. When compressed into a 4-bit representation, a 2-billion parameter model occupies less than <strong>1.5 Gigabytes of RAM</strong> &mdash; easily fitting on a student laptop or tablet and generating 40 words per second completely offline!</p>
    </div>

    <!-- Interactive Lab 2 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#127916; Lab 2: Real-Time Multimodal Frame Rate & Latency Simulator</span>
            </div>
            <span class="lab-badge">Level 2 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Camera Resolution:</span> <span id="midResVal">1080p (2.07 Mpix)</span></label>
                    <select id="midRes" onchange="updateMidLab()">
                        <option value="0.92">720p HD (0.92 Mpix)</option>
                        <option value="2.07" selected>1080p Full HD (2.07 Mpix)</option>
                        <option value="8.29">4K UHD (8.29 Mpix)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>NPU Compute Power:</span> <span id="midTopsVal">32</span> INT8 TOPS</label>
                    <input type="range" id="midTops" min="8" max="100" step="4" value="32" oninput="updateMidLab()">
                </div>
                <div class="control-group">
                    <label><span>Model Architecture:</span> <span id="midModelVal">MobileNetV4 Vision-Language</span></label>
                    <select id="midModel" onchange="updateMidLab()">
                        <option value="12">YOLOv11-Nano (12 GFLOPs)</option>
                        <option value="38" selected>MobileNetV4 Vision-Language (38 GFLOPs)</option>
                        <option value="110">ViT-Base Multimodal (110 GFLOPs)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Per-Frame Inference Latency:</span>
                    <span class="metric-val" id="midLatencyMs">14.2 ms</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Achievable Video Frame Rate:</span>
                    <span class="metric-val" id="midFps">70.4 FPS</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Real-Time 30 FPS Compliance:</span>
                    <span class="metric-val" id="midStatus">Smooth Real-Time &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 2 -->
    <div class="quiz-card">
        <h3>&#129504; Level 2 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mid1">
            <div class="quiz-q-text">1. How does an AI application prepare raw microphone audio before feeding it into a neural network?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid1', 0)">A) It transforms the soundwave into a 2D time-frequency Mel-Spectrogram</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 1)">B) It translates every sound into emojis directly</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 2)">C) It compresses the audio into an MP3 file</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 3)">D) It turns off the speaker</button>
            </div>
            <div class="quiz-explanation" id="exp-mid1">Correct! A Mel-Spectrogram converts raw 1D acoustic pressure signals into a 2D representation of frequencies over time that neural vision-style backbones can ingest.</div>
        </div>
        <div class="quiz-q" id="q-mid2">
            <div class="quiz-q-text">2. To run real-time camera computer vision smoothly at 30 FPS, what is the maximum total latency allowed per frame?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid2', 0)">A) 500 milliseconds</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 1)">B) 33.3 milliseconds</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 2)">C) 5 minutes</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 3)">D) 1 second</button>
            </div>
            <div class="quiz-explanation" id="exp-mid2">Correct! 1000 milliseconds / 30 frames = 33.33 ms per frame deadline.</div>
        </div>
        <div class="quiz-q" id="q-mid3">
            <div class="quiz-q-text">3. What is a primary benefit of running a 2-Billion parameter Small Language Model (SLM) locally on a laptop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid3', 0)">A) It works without an internet connection and keeps private data on the device</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 1)">B) It replaces the operating system entirely</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 2)">C) It increases the physical storage of the hard drive</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 3)">D) It requires 8 liquid-cooled GPUs</button>
            </div>
            <div class="quiz-explanation" id="exp-mid3">Correct! Edge SLMs offer offline functionality, zero network latency, and complete privacy since data never leaves the device.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(3)">Continue to Level 3 &rarr;</button>
    </div>

<!-- Certificate 2 -->
    <div class="cert-banner">
        <h4>Certified Multimodal Systems & SLM Practitioner</h4>
        <p>Validate your understanding of multimodal fusion, FPS budgets, and on-device SLM execution.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">Claim Level 2 Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 3 -->
<section id="level-3" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L3</div>
            <div class="level-title-wrap">
                <h2>Level 3: Edge AI Silicon & Autonomous Drones</h2>
                <div class="subtitle">Level 3 &bull; NPUs, Quantization & Thermal Dynamics</div>
            </div>
        </div>
    </div>

    <!-- Module 3.1 -->
    <div class="module-card">
        <span class="module-badge">Module 3.1</span>
        <h3>Inside Mobile NPUs &mdash; Dedicated Systolic Accelerators vs GPUs</h3>
        <p>A desktop GPU is designed for maximum general-purpose throughput: it features complex caches, branch predictors, texture samplers, and floating-point registers. But on an autonomous drone with a 15-minute battery flight time, power efficiency is life or death. A standard 300W GPU would crash the drone within seconds!</p>
        <p>Engineers design dedicated <strong>Neural Processing Units (NPUs)</strong>. Inside an NPU, the core engine is a <strong>Systolic Array</strong>:</p>
        <ul>
            <li><strong>Weight-Stationary Architecture:</strong> Neural network weights are loaded into the processing elements (PEs) and held stationary.</li>
            <li><strong>Data Streaming:</strong> Input feature activations stream horizontally across the grid while partial sums accumulate vertically.</li>
            <li><strong>Zero Memory Fetch Waste:</strong> By reusing weights hundreds of times without writing them back to external DRAM, NPUs achieve <strong>10 to 30 TOPS/Watt</strong> &mdash; 5x more efficient than mobile GPUs!</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Systolic Energy Efficiency</div>
            $$\eta = \frac{\text{MAC Operations}}{\text{Joule}} = \frac{N_{\text{ops}}}{E_{\text{SRAM}} + E_{\text{ALU}} + E_{\text{DRAM-fetch}}}$$
        </div>
    </div>

    <!-- Module 3.2 -->
    <div class="module-card">
        <span class="module-badge">Module 3.2</span>
        <h3>Edge Quantization &mdash; Squeezing Weights into INT8 and INT4</h3>
        <p>Standard deep neural networks are trained using 16-bit floating point numbers (FP16 or BF16). Each weight takes 2 bytes of memory. A 3-billion parameter model requires $6\,\text{GB}$ of memory transfers for every single token generated. On edge silicon with narrow 64-bit or 128-bit LPDDR5 memory buses, memory bandwidth is the primary bottleneck.</p>
        <p><strong>Quantization</strong> maps continuous floating-point weights into low-bit integers (INT8 or INT4) using a scale factor $S$ and zero-point $Z$:</p>
        <div class="formula-box">
            <div class="formula-desc">Affine Uniform Quantization Equation</div>
            $$q = \text{clamp}\left( \left\lfloor \frac{x}{S} \right\rceil + Z, \quad q_{\min}, \quad q_{\max} \right), \qquad S = \frac{x_{\max} - x_{\min}}{2^b - 1}$$
        </div>
        <p>Going from FP16 to INT4 slashes the memory footprint by <strong>75%</strong>, allowing a 3B model to occupy just $1.5\,\text{GB}$ and run at full speed inside an autonomous drone controller!</p>
    </div>

    <!-- Module 3.3 -->
    <div class="module-card">
        <span class="module-badge">Module 3.3</span>
        <h3>Thermal Throttling & DVFS &mdash; Keeping Silicon Under 85°C</h3>
        <p>Unlike server racks equipped with screaming 10,000 RPM fans or liquid cooling loops, smartphones and edge cameras are completely fanless. Heat generated by the silicon die must conduct passively through thermal paste and the metal chassis into the surrounding air.</p>
        <p>The silicon junction temperature $T_j$ depends on the ambient temperature $T_a$, power dissipated $P$, and thermal resistance $\theta_{ja}$:</p>
        <div class="formula-box">
            <div class="formula-desc">Silicon Thermal Equilibrium</div>
            $$T_j = T_a + P \cdot \theta_{ja} \quad \le 85^\circ\text{C}$$
        </div>
        <p>When $T_j$ approaches $85^\circ\text{C}$, the hardware thermal governor triggers <strong>Dynamic Voltage and Frequency Scaling (DVFS)</strong>, slashing clock speeds by 50% to prevent hardware destruction &mdash; causing inference frame rates to collapse!</p>
    </div>

    <!-- Interactive Lab 3 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128293; Lab 3: Thermal Throttling & Sustainable FPS Calculator</span>
            </div>
            <span class="lab-badge">Level 3 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Ambient Air Temp ($T_a$):</span> <span id="highTempVal">25</span> &deg;C</label>
                    <input type="range" id="highTemp" min="10" max="45" step="1" value="25" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>NPU Active Power ($P$):</span> <span id="highPowerVal">4.5</span> Watts</label>
                    <input type="range" id="highPower" min="1.0" max="12.0" step="0.5" value="4.5" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>Cooling Enclosure:</span> <span id="highCoolVal">Fanless Metal Drone Chassis</span></label>
                    <select id="highCool" onchange="updateHighLab()">
                        <option value="12.0">Plastic Smartphone Case (&theta; = 12 &deg;C/W)</option>
                        <option value="8.0" selected>Fanless Metal Drone Chassis (&theta; = 8 &deg;C/W)</option>
                        <option value="3.5">Active Mini Cooling Fan (&theta; = 3.5 &deg;C/W)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Estimated Junction Temp ($T_j$):</span>
                    <span class="metric-val" id="highJuncTemp">61.0 &deg;C</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Thermal Headroom to 85&deg;C:</span>
                    <span class="metric-val" id="highHeadroom">+24.0 &deg;C</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Sustained NPU Performance:</span>
                    <span class="metric-val" id="highStatus">100% Burst Clock &#9889;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 3 -->
    <div class="quiz-card">
        <h3>&#129504; Level 3 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-high1">
            <div class="quiz-q-text">1. Why does a weight-stationary systolic array achieve 5x to 10x higher energy efficiency than a standard GPU for edge inference?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high1', 0)">A) It keeps model weights stationary in processing elements, avoiding costly DRAM memory reads</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 1)">B) It uses analog vacuum tubes instead of transistors</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 2)">C) It disables the neural network layers randomly</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 3)">D) It runs only at night</button>
            </div>
            <div class="quiz-explanation" id="exp-high1">Correct! Reading data from DRAM consumes ~100x more energy per bit than local arithmetic. Weight-stationary systolic arrays maximize register data reuse.</div>
        </div>
        <div class="quiz-q" id="q-high2">
            <div class="quiz-q-text">2. When quantizing a model from 16-bit floating point (FP16) to 4-bit integer (INT4), by what factor is the weight memory bandwidth reduced?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high2', 0)">A) 2x reduction</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 1)">B) 4x reduction (75% savings)</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 2)">C) 10x reduction</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 3)">D) Zero reduction</button>
            </div>
            <div class="quiz-explanation" id="exp-high2">Correct! 16 bits divided by 4 bits equals 4x reduction in model size and memory traffic.</div>
        </div>
        <div class="quiz-q" id="q-high3">
            <div class="quiz-q-text">3. What physical mechanism protects mobile and edge silicon from overheating when the junction temperature reaches critical limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high3', 0)">A) Liquid nitrogen injection</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 1)">B) Dynamic Voltage and Frequency Scaling (DVFS) throttling clock speeds</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 2)">C) Physical ejection of the battery</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 3)">D) Switching the screen to black and white</button>
            </div>
            <div class="quiz-explanation" id="exp-high3">Correct! DVFS lowers operating voltage and frequency dynamically to reduce thermal power dissipation ($P \propto C \cdot V^2 \cdot f$).</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(4)">Continue to Level 4 &rarr;</button>
    </div>

<!-- Certificate 3 -->
    <div class="cert-banner">
        <h4>Advanced Edge Silicon & NPU Acceleration Specialist</h4>
        <p>Demonstrate mastery of systolic arrays, edge quantization, and fanless thermal constraints.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">Claim Level 3 Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 4: College Undergraduate -->
<section id="level-4" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L4</div>
            <div class="level-title-wrap">
                <h2>Level 4: Edge AI Inference & Mobile Acceleration</h2>
                <div class="subtitle">College Undergraduate (BS) &bull; ONNX, CoreML, TensorRT & RAG Architecture</div>
            </div>
        </div>
    </div>

    <!-- Module 4.1 -->
    <div class="module-card">
        <span class="module-badge">Module 4.1</span>
        <h3>Deep Learning Inference Engines & Graph Optimization</h3>
        <p>Training frameworks (PyTorch, JAX) prioritize flexibility, autograd computation, and dynamic debugging. But deploying raw PyTorch models directly into production apps yields terrible latency and massive memory bloat. Production deployment demands specialized <strong>Inference Engines</strong> (ONNX Runtime, NVIDIA TensorRT, Apple CoreML, Qualcomm QNN).</p>
        <p>During the compilation stage, the inference compiler transforms the abstract computational graph via aggressive optimizations:</p>
        <ul>
            <li><strong>Vertical Operator Fusion:</strong> Combines Conv2D + BatchNorm + ReLU into a single fused GPU/NPU kernel, eliminating round-trips to DRAM.</li>
            <li><strong>Horizontal Fusion:</strong> Merges identical parallel operations (e.g. Q, K, V linear projections in Multi-Head Attention) into one single matrix multiplication.</li>
            <li><strong>Constant Folding & Weight Packing:</strong> Pre-transposes weights to match the exact cache line alignment and SIMD register layout of the target hardware.</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Operator Fusion DRAM Traffic Reduction</div>
            $$\text{DRAM Traffic Saved} = \sum_{i=1}^{K-1} 2 \cdot \text{sizeof}(\text{Intermediate Activation Tensor}_i)$$
        </div>
    </div>

    <!-- Module 4.2 -->
    <div class="module-card">
        <span class="module-badge">Module 4.2</span>
        <h3>Real-World Latency Anatomy &mdash; TTFT vs ITL in Edge LLMs</h3>
        <p>When deploying interactive voice and language agents on mobile devices, user perception depends on two completely different latency metrics:</p>
        <ol>
            <li><strong>Time-To-First-Token (TTFT):</strong> How long between when the user finishes speaking and the device begins generating the first response token. This is the <em>Prefill Phase</em> &mdash; compute-bound and highly parallelized.</li>
            <li><strong>Inter-Token Latency (ITL):</strong> The time delay between successive words during generation. This is the <em>Decode Phase</em> &mdash; memory-bandwidth bound, where the entire weight matrix and KV cache must be streamed from DRAM for every single token!</li>
        </ol>
        <div class="formula-box">
            <div class="formula-desc">Decode Phase Memory Bandwidth Wall</div>
            $$\text{ITL (seconds)} = \frac{\text{Model Weights Size (Bytes)} + \text{KV Cache Size (Bytes)}}{\text{Achievable Memory Bandwidth (Bytes/sec)}}$$
        </div>
        <p>On an Apple M-series chip with $150\,\text{GB/s}$ memory bandwidth, an unquantized 7B model ($14\,\text{GB}$) yields an ITL of $93\,\text{ms/token}$ (~10.7 tokens/sec). Quantizing to INT4 ($3.5\,\text{GB}$) slashes ITL to $23\,\text{ms/token}$ (~43 tokens/sec) &mdash; faster than human reading speed!</p>
    </div>

    <!-- Module 4.3 -->
    <div class="module-card">
        <span class="module-badge">Module 4.3</span>
        <h3>Retrieval-Augmented Generation (RAG) & On-Device Vector DBs</h3>
        <p>Foundation models suffer from knowledge cutoffs and hallucinations. To ground enterprise and mobile applications in factual enterprise data, systems deploy <strong>Retrieval-Augmented Generation (RAG)</strong>.</p>
        <p>A typical production RAG pipeline consists of:</p>
        <ul>
            <li><strong>Chunking & Embedding:</strong> Documents are split into semantic chunks and embedded via small bi-encoders into vector space $\mathbb{R}^d$ ($d = 384\text{ to }1024$).</li>
            <li><strong>Vector Indexing:</strong> Chunks are indexed using <strong>Hierarchical Navigable Small World (HNSW)</strong> graphs for approximate nearest-neighbor search with logarithmic time complexity $O(\log N)$.</li>
            <li><strong>Re-ranking & Prompt Assembly:</strong> The top-$k$ retrieved chunks pass through a Cross-Encoder reranker, concatenated into the context window:</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">HNSW Cosine Similarity Query</div>
            $$\text{Score}(q, d_i) = \frac{\mathbf{e}_q \cdot \mathbf{e}_{d_i}}{\|\mathbf{e}_q\| \|\mathbf{e}_{d_i}\|} = \cos(\theta)$$
        </div>
    </div>

    <!-- Interactive Lab 4 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128187; Lab 4: Mobile NPU Inference Latency & Memory Sizer</span>
            </div>
            <span class="lab-badge">College BS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Model Parameters ($N$):</span> <span id="colParamsVal">3.8</span> Billion</label>
                    <input type="range" id="colParams" min="1.0" max="8.0" step="0.2" value="3.8" oninput="updateColLab()">
                </div>
                <div class="control-group">
                    <label><span>Weight Precision:</span> <span id="colPrecVal">INT4 Quantized (0.5 Bytes/param)</span></label>
                    <select id="colPrec" onchange="updateColLab()">
                        <option value="2.0">FP16 Uncompressed (2.0 Bytes/param)</option>
                        <option value="1.0">INT8 Quantized (1.0 Bytes/param)</option>
                        <option value="0.5" selected>INT4 Quantized (0.5 Bytes/param)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>LPDDR5 Memory Bandwidth:</span> <span id="colBwVal">102</span> GB/sec</label>
                    <input type="range" id="colBw" min="34" max="256" step="8" value="102" oninput="updateColLab()">
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Model RAM Footprint:</span>
                    <span class="metric-val" id="colRamGb">1.90 GB</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Inter-Token Latency (ITL):</span>
                    <span class="metric-val" id="colItlMs">18.6 ms/tok</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Generation Throughput:</span>
                    <span class="metric-val" id="colThroughput">53.7 tok/sec</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 4 -->
    <div class="quiz-card">
        <h3>&#129504; Level 4 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-col1">
            <div class="quiz-q-text">1. What is the primary benefit of operator fusion in production inference runtimes like TensorRT and ONNX Runtime?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col1', 0)">A) It keeps intermediate tensors in fast SRAM/registers and avoids roundtrips to external DRAM</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 1)">B) It deletes the model weights to save disk space</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 2)">C) It converts PyTorch code into raw assembly without debugging</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 3)">D) It requires double the power</button>
            </div>
            <div class="quiz-explanation" id="exp-col1">Correct! Vertical operator fusion (e.g. Conv + Bias + ReLU) eliminates saving intermediate activation tensors to external DRAM, dramatically reducing memory bandwidth bottlenecks.</div>
        </div>
        <div class="quiz-q" id="q-col2">
            <div class="quiz-q-text">2. Why is the decoding phase of an autoregressive LLM memory-bandwidth bound rather than compute-bound?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col2', 0)">A) Because all model weights and KV caches must be loaded from memory to generate a single token (Arithmetic Intensity ~ 1 FLOP/Byte)</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 1)">B) Because matrix multiplications are impossible in decode mode</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 2)">C) Because floating point math is slower than integers</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 3)">D) Because transformers only use CPU cache</button>
            </div>
            <div class="quiz-explanation" id="exp-col2">Correct! In autoregressive generation with batch size = 1, each token requires streaming every model weight through the execution units once, yielding low arithmetic intensity.</div>
        </div>
        <div class="quiz-q" id="q-col3">
            <div class="quiz-q-text">3. In enterprise RAG architectures, what approximate nearest neighbor (ANN) graph algorithm is standard for sub-millisecond semantic retrieval across millions of vectors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col3', 0)">A) Bubble Sort</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 1)">B) Hierarchical Navigable Small World (HNSW)</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 2)">C) Linear brute-force scanning</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 3)">D) Binary Search Tree</button>
            </div>
            <div class="quiz-explanation" id="exp-col3">Correct! HNSW builds a multi-layer geometric graph enabling fast logarithmic time $O(\log N)$ approximate nearest neighbor search.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(5)">Continue to Level 5 &rarr;</button>
    </div>

<!-- Certificate 4 -->
    <div class="cert-banner">
        <h4>Bachelor of Science in AI Systems Engineering & Edge Inference</h4>
        <p>Officially certified by ChipFoundryServices for demonstrated proficiency in runtime compilation, ITL optimization, and RAG architectures.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">Claim Bachelor's Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 5: Master's Graduate -->
<section id="level-5" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L5</div>
            <div class="level-title-wrap">
                <h2>Level 5: Hyperscale Cloud LLM Serving & Enterprise Architecture</h2>
                <div class="subtitle">Master's Graduate (MS) &bull; Continuous Batching, vLLM & Service Level Agreements (SLAs)</div>
            </div>
        </div>
    </div>

    <!-- Module 5.1 -->
    <div class="module-card">
        <span class="module-badge">Module 5.1</span>
        <h3>High-Throughput Cloud Serving & Continuous Dynamic Batching</h3>
        <p>In classical deep learning (e.g. ResNet image classification), serving engines use <strong>static batching</strong>: group $N$ requests together, execute the forward pass, and return the answers. But LLM responses have unpredictable output lengths: request A might ask for a 1-word "Yes", while request B asks for a 2,000-word essay!</p>
        <p>Under static batching, request A's GPU slot sits completely idle, burning expensive HBM bandwidth while waiting for request B to finish. <strong>Continuous (Iteration-Level) Batching</strong> (pioneered by Orca and vLLM) solves this:</p>
        <ul>
            <li><strong>Iteration-Level Scheduling:</strong> After every single token iteration, completed requests are evicted immediately.</li>
            <li><strong>Dynamic Insertion:</strong> Newly arrived requests are injected directly into the next forward pass without restarting the batch.</li>
            <li><strong>PagedAttention:</strong> Partitions KV caches into virtual memory pages (e.g. 16 tokens/block), eliminating internal memory fragmentation and slashing memory waste from 70% to under 4%!</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Continuous Batching Throughput Gain</div>
            $$\text{Throughput Gain} \approx \frac{\mathbb{E}[\text{Sequence Length}]}{\min(\text{Sequence Length})} \approx 2.5\times \text{ to } 4\times$$
        </div>
    </div>

    <!-- Module 5.2 -->
    <div class="module-card">
        <span class="module-badge">Module 5.2</span>
        <h3>SLA Management: TTFT vs ITL vs Throughput Pareto Tradeoffs</h3>
        <p>In enterprise contracts, clients enforce strict <strong>Service Level Agreements (SLAs)</strong>:</p>
        <ol>
            <li><strong>Time-To-First-Token (TTFT):</strong> $\le 200\,\text{ms}$ (P99).</li>
            <li><strong>Inter-Token Latency (ITL):</strong> $\le 25\,\text{ms}$ (P99) (equivalent to 40 tokens/sec).</li>
        </ol>
        <p>Achieving both simultaneously is notoriously difficult. If a server receives a massive 8,000-token prompt, running that prompt's prefill phase monopolizes all GPU tensor cores for $400\,\text{ms}$ &mdash; causing all concurrent active decode streams to freeze and violating ITL SLAs!</p>
        <p>State-of-the-art serving infrastructures deploy <strong>Chunked Prefill</strong> and <strong>Prefill-Decode Disaggregation</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Chunked Prefill Scheduling Rule</div>
            $$\text{Budget Tokens} = \sum \text{Decode Tokens} + \min(\text{Remaining Prefill Tokens}, \quad B_{\text{chunk}})$$
        </div>
        <p>Dedicated "Prefill GPU Clusters" handle heavy prompt context computation and stream the resulting KV cache across NVLink or RDMA to dedicated "Decode GPU Clusters", guaranteeing deterministic sub-20ms ITL!</p>
    </div>

    <!-- Module 5.3 -->
    <div class="module-card">
        <span class="module-badge">Module 5.3</span>
        <h3>Agentic Workflows, Function Calling & Structured JSON Decoding</h3>
        <p>Modern enterprise applications do not just generate free-form text; they execute autonomous actions: querying SQL databases, calling REST APIs, and dispatching payment webhooks. A single malformed bracket or missing comma crashes downstream software.</p>
        <p>To guarantee 100% syntactic compliance, modern serving engines enforce <strong>Grammar-Constrained Decoding</strong> using Finite State Automata (FSA) or Pushdown Automata (PDA):</p>
        <div class="formula-box">
            <div class="formula-desc">Constrained Masked Softmax</div>
            $$P(t_i) = \frac{\exp(z_i + M_i)}{\sum_j \exp(z_j + M_j)}, \qquad M_i = \begin{cases} 0 & \text{if token } t_i \text{ valid in current grammar state} \\ -\infty & \text{otherwise} \end{cases}$$
        </div>
        <p>At each token step, invalid tokens are masked out before softmax, mathematically guaranteeing that the output is strictly valid JSON conforming to the OpenAPI specification!</p>
    </div>

    <!-- Interactive Lab 5 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#9729; Lab 5: Hyperscale Cloud Serving SLA & Cost Optimizer</span>
            </div>
            <span class="lab-badge">Master's MS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Peak Inbound Request Concurrency:</span> <span id="masReqVal">160</span> active users</label>
                    <input type="range" id="masReq" min="20" max="500" step="20" value="160" oninput="updateMasLab()">
                </div>
                <div class="control-group">
                    <label><span>Target P99 ITL SLA:</span> <span id="masSlaVal">25</span> ms/tok</label>
                    <input type="range" id="masSla" min="15" max="60" step="5" value="25" oninput="updateMasLab()">
                </div>
                <div class="control-group">
                    <label><span>Cluster GPU Architecture:</span> <span id="masGpuVal">8x H100 SXM5 (80GB HBM3)</span></label>
                    <select id="masGpu" onchange="updateMasLab()">
                        <option value="4xL40S">4x L40S PCIe (48GB GDDR6 - $8.80/hr)</option>
                        <option value="8xH100" selected>8x H100 SXM5 (80GB HBM3 - $28.00/hr)</option>
                        <option value="8xB200">8x B200 NVL (192GB HBM3e - $52.00/hr)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Active GPU Servers Required:</span>
                    <span class="metric-val" id="masServers">2 Instances</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">P99 SLA Compliance Probability:</span>
                    <span class="metric-val" id="masCompliance">99.8% &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Serving Unit Cost per 1M Tokens:</span>
                    <span class="metric-val" id="masCost">$0.42 / 1M Tok</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 5 -->
    <div class="quiz-card">
        <h3>&#129504; Level 5 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mas1">
            <div class="quiz-q-text">1. How does PagedAttention (vLLM) solve the memory waste problem of KV caches in high-concurrency LLM serving?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas1', 0)">A) It allocates KV cache in fixed non-contiguous virtual memory pages, eliminating internal and external fragmentation</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 1)">B) It deletes past tokens permanently</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 2)">C) It compresses tokens into audio waves</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 3)">D) It moves KV caches to slow magnetic tape</button>
            </div>
            <div class="quiz-explanation" id="exp-mas1">Correct! Like OS virtual memory paging, PagedAttention breaks KV caches into fixed-size blocks (e.g. 16 tokens), slashing memory fragmentation from 70% to under 4%.</div>
        </div>
        <div class="quiz-q" id="q-mas2">
            <div class="quiz-q-text">2. What architectural technique decouples long prompt prefilling from active token generation to prevent ITL spikes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas2', 0)">A) Prefill-Decode Disaggregation</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 1)">B) Random dropping of user queries</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 2)">C) Restarting the GPU server cluster hourly</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 3)">D) Disabling attention mechanisms</button>
            </div>
            <div class="quiz-explanation" id="exp-mas2">Correct! Prefill-Decode Disaggregation allocates separate GPU clusters for compute-intensive prefill and latency-sensitive decode, transferring KV states over high-speed networks.</div>
        </div>
        <div class="quiz-q" id="q-mas3">
            <div class="quiz-q-text">3. How do production LLM APIs guarantee that generated output strictly conforms to a specified JSON schema?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas3', 0)">A) Constrained grammar decoding using state machine logit masking</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 1)">B) Repeatedly regenerating text until it parses by luck</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 2)">C) Asking the user to manually correct syntax errors</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 3)">D) Using regex find-and-replace after output generation</button>
            </div>
            <div class="quiz-explanation" id="exp-mas3">Correct! Masking out disallowed tokens with $-\infty$ logit penalties at every generation step mathematically ensures 100% adherence to the JSON grammar.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(6)">Continue to Level 6 &rarr;</button>
    </div>

<!-- Certificate 5 -->
    <div class="cert-banner">
        <h4>Master of Science in Distributed LLM Systems & Cloud Serving</h4>
        <p>Recognized qualification in high-throughput continuous batching, disaggregated serving, and enterprise SLA management.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">Claim Master's Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 6: PhD / Post-Doc -->
<section id="level-6" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge">L6</div>
            <div class="level-title-wrap">
                <h2>Level 6: Autonomous Vehicles, Robotics & Physical AI</h2>
                <div class="subtitle">Doctoral Research (PhD) &bull; Sensor Fusion, ISO 26262 ASIL-D & 1 kHz Real-Time Loops</div>
            </div>
        </div>
    </div>

    <!-- Module 6.1 -->
    <div class="module-card">
        <span class="module-badge">Module 6.1</span>
        <h3>End-to-End Autonomous Driving: Sensor Fusion & Perception Latency</h3>
        <p>In web applications, a $100\,\text{ms}$ delay causes minor UI lag. In an autonomous vehicle traveling at $120\,\text{km/h}$ ($33.3\,\text{m/s}$), a $100\,\text{ms}$ latency penalty means the vehicle travels <strong>3.33 meters blind</strong> before the braking controller even receives a command! Real-time robotics and Physical AI enforce hard deterministic real-time deadlines.</p>
        <p>Modern Level 4/5 autonomous vehicles fuse multi-modal sensory streams into a unified 4D spatio-temporal representation:</p>
        <ul>
            <li><strong>Surround Vision:</strong> 8 to 12 automotive HDR cameras streaming 4K video at 60 FPS ($>3\,\text{GB/s}$ raw MIPI CSI-2 data).</li>
            <li><strong>LiDAR & 4D Imaging Radar:</strong> Dense 3D point clouds measuring direct range and Doppler velocity.</li>
            <li><strong>Bird's-Eye-View (BEV) Transformer:</strong> Multi-camera features are projected into an ego-centric ground-plane coordinate frame via cross-attention with learned 3D positional queries:</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Cross-Attention BEV Projection Equation</div>
            $$\mathbf{F}_{\text{BEV}}(x, y) = \sum_{c=1}^{C} \text{CrossAttention}\Big(Q(x,y,z), \quad K(\mathbf{I}_c), \quad V(\mathbf{I}_c)\Big)$$
        </div>
    </div>

    <!-- Module 6.2 -->
    <div class="module-card">
        <span class="module-badge">Module 6.2</span>
        <h3>Functional Safety, ISO 26262 ASIL-D & Lockstep Scheduling</h3>
        <p>Consumer silicon chips allow silent bit flips caused by cosmic rays or electrical noise. In an automotive steering controller, a flipped bit causing an unexpected left turn is catastrophic. Automotive AI silicon must comply with <strong>ISO 26262 ASIL-D</strong> (Automotive Safety Integrity Level D) &mdash; demanding a hardware failure rate under <strong>10 FIT</strong> (Failures In Time, $<10^{-8}$ failures per operational hour).</p>
        <p>Hardware and kernel mechanisms enforced at ASIL-D include:</p>
        <ol>
            <li><strong>Dual-Core Lockstep (DCLS):</strong> Identical CPU/NPU cores execute identical instructions simultaneously with a 2-cycle delay. Hardware comparators flag any disagreement instantly.</li>
            <li><strong>Deterministic Worst-Case Execution Time (WCET):</strong> Non-blocking real-time operating systems (QNX, RTEMS, PREEMPT_RT Linux) with bounded interrupt latency.</li>
            <li><strong>BIST & Memory ECC:</strong> End-to-end Error Correcting Code on all on-chip SRAMs and external LPDDR5X buses.</li>
        </ol>
        <div class="formula-box">
            <div class="formula-desc">Hardware Diagnostic Coverage Metric</div>
            $$\text{Diagnostic Coverage (DC)} = \frac{\sum \lambda_{\text{detected faults}}}{\sum \lambda_{\text{total faults}}} \ge 99\% \quad (\text{ASIL-D Requirement})$$
        </div>
    </div>

    <!-- Module 6.3 -->
    <div class="module-card">
        <span class="module-badge">Module 6.3</span>
        <h3>Physical AI & Humanoid Robotics: 1 kHz Sensorimotor Loops</h3>
        <p>Humanoid robots (e.g. Tesla Optimus, Boston Dynamics Atlas, Figure 02) require a dual-system cognitive architecture:</p>
        <ul>
            <li><strong>System 2 (Cognitive Planning & VLA):</strong> Vision-Language-Action (VLA) foundation policies (e.g. OpenVLA, RT-2) running at $5\text{ to }10\,\text{Hz}$ to understand semantic instructions (<em>"Pick up the mug and set it on the coaster"</em>).</li>
            <li><strong>System 1 (Whole-Body Sensorimotor Control):</strong> Joint torque, inverse kinematics, balance control, and impedance controllers running at <strong>1,000 Hz ($1\,\text{kHz} \implies 1\,\text{ms}$ loop deadline)</strong>!</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Whole-Body Impedance Control Law</div>
            $$\boldsymbol{\tau}_{\text{cmd}} = \mathbf{M}(\mathbf{q})\ddot{\mathbf{q}}_d + \mathbf{C}(\mathbf{q}, \dot{\mathbf{q}})\dot{\mathbf{q}} + \mathbf{g}(\mathbf{q}) + \mathbf{J}^T(\mathbf{q})\Big(\mathbf{K}_p (\mathbf{x}_d - \mathbf{x}) + \mathbf{K}_d (\dot{\mathbf{x}}_d - \dot{\mathbf{x}})\Big)$$
        </div>
        <p>Bridging System 2's slow semantic outputs to System 1's ultra-fast physical actions requires zero-copy shared memory IPC and deterministic real-time hardware timers.</p>
    </div>

    <!-- Interactive Lab 6 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128663; Lab 6: Autonomous Vehicle Braking & Sensorimotor Safety Simulator</span>
            </div>
            <span class="lab-badge">PhD / Post-Doc Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Vehicle Speed ($v$):</span> <span id="phdSpeedVal">100</span> km/h (27.8 m/s)</label>
                    <input type="range" id="phdSpeed" min="30" max="160" step="10" value="100" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>AI Perception Stack Latency ($t_{\text{ai}}$):</span> <span id="phdLatencyVal">60</span> ms</label>
                    <input type="range" id="phdLatency" min="15" max="250" step="5" value="60" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>Road Surface Condition:</span> <span id="phdRoadVal">Dry Asphalt (&mu; = 0.85)</span></label>
                    <select id="phdRoad" onchange="updatePhdLab()">
                        <option value="0.85" selected>Dry Asphalt (&mu; = 0.85)</option>
                        <option value="0.55">Wet Rain Surface (&mu; = 0.55)</option>
                        <option value="0.20">Icy / Snowy Road (&mu; = 0.20)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">AI Latency Travel Distance:</span>
                    <span class="metric-val" id="phdDistAi">1.67 meters</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Mechanical Braking Distance:</span>
                    <span class="metric-val" id="phdDistBrake">46.3 meters</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Total Stopping Distance:</span>
                    <span class="metric-val" id="phdDistTotal">48.0 meters</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">ISO 26262 ASIL-D Margin:</span>
                    <span class="metric-val" id="phdSafety">Safe Certified &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 6 -->
    <div class="quiz-card">
        <h3>&#129504; Level 6 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-phd1">
            <div class="quiz-q-text">1. Under ISO 26262 ASIL-D, what hardware architecture ensures detection of transient CPU/NPU computational errors caused by radiation or voltage fluctuations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd1', 0)">A) Dual-Core Lockstep (DCLS) with hardware fault comparators</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 1)">B) Disabling error logging</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 2)">C) Running the CPU at double clock speed</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 3)">D) Using unshielded plastic packages</button>
            </div>
            <div class="quiz-explanation" id="exp-phd1">Correct! Dual-Core Lockstep executes identical operations on redundant cores with a small clock offset, allowing hardware logic to immediately trap and isolate transient errors.</div>
        </div>
        <div class="quiz-q" id="q-phd2">
            <div class="quiz-q-text">2. In autonomous driving perception stacks, how does a Bird's-Eye-View (BEV) transformer fuse multi-camera image streams?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd2', 0)">A) Cross-attending 3D world queries against 2D multi-camera feature maps</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 1)">B) Sticking camera images together side-by-side in Photoshop</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 2)">C) Converting all images into text descriptions</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 3)">D) Only looking through the front windshield</button>
            </div>
            <div class="quiz-explanation" id="exp-phd2">Correct! BEV transformers project multi-camera features onto an ego-centric ground plane using learned 3D spatial positional encodings and cross-attention.</div>
        </div>
        <div class="quiz-q" id="q-phd3">
            <div class="quiz-q-text">3. In humanoid robotics, why must whole-body balance and impedance controllers run at 1,000 Hz while VLA semantic policies run at 5-10 Hz?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd3', 0)">A) Physical balance and torque control must react to contact dynamics in &lt;1 ms to prevent falling, whereas high-level semantic intent changes slowly</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 1)">B) Electric motors cannot run slower than 1000 RPM</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 2)">C) Fast loops require less power than slow loops</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 3)">D) Because transformers only operate at 1000 Hz</button>
            </div>
            <div class="quiz-explanation" id="exp-phd3">Correct! Mechanical contact dynamics and joint stabilization require sub-millisecond reaction times (1 kHz), whereas semantic planning operates on multi-second human timescales.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(7)">Continue to Level 7 &rarr;</button>
    </div>

<!-- Certificate 6 -->
    <div class="cert-banner">
        <h4>Doctor of Philosophy (PhD) in Physical AI & Autonomous Systems</h4>
        <p>Highest academic credential in multi-sensor fusion, ISO 26262 ASIL-D safety, and real-time physical AI robotics.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">Claim PhD Certificate &rarr;</button>
        </div>
    </div>
</section>

<!-- LEVEL 7: Industry Fellow -->
<section id="level-7" class="level-section">
    <div class="level-header">
        <div class="level-header-left">
            <div class="level-num-badge" style="background: linear-gradient(135deg, #f59e0b, #b45309);">L7</div>
            <div class="level-title-wrap">
                <h2>Level 7: AI Product Strategy, Co-Design & Unit Economics</h2>
                <div class="subtitle">Industry Principal Architect &bull; Edge-vs-Cloud TCO, Silicon Co-Design & Executive Governance</div>
            </div>
        </div>
    </div>

    <!-- Module 7.1 -->
    <div class="module-card">
        <span class="module-badge">Module 7.1</span>
        <h3>Edge vs Cloud Partitioning & Hybrid AI Architecture</h3>
        <p>The central strategic question facing enterprise AI architects is not <em>"Edge or Cloud?"</em> &mdash; but rather <strong>"How do we partition the execution graph between Edge and Cloud to optimize user latency, cellular bandwidth, privacy compliance, and cloud compute cost?"</strong></p>
        <p>Leading enterprise systems deploy a <strong>Hierarchical Hybrid Architecture</strong>:</p>
        <ul>
            <li><strong>Tier 1 (Edge Client):</strong> Lightweight SLM (1B&ndash;3B params, INT4) running locally on the device NPU. Resolves 75% of user queries (system settings, navigation, summaries, privacy filters) with <strong>zero cloud API cost</strong> and instant sub-50ms latency.</li>
            <li><strong>Tier 2 (Speculative Prefill):</strong> The edge NPU drafts initial candidate response tokens and compresses the query context into a compact embedding vector, reducing cellular uplink payload by 90%.</li>
            <li><strong>Tier 3 (Hyperscale Cloud Tier):</strong> Giant frontier models (70B&ndash;405B MoE) process complex analytical reasoning queries only when the edge model's confidence entropy exceeds a predetermined threshold:</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Hybrid Routing Threshold Decision Rule</div>
            $$\text{Route to Cloud if } H(P_{\text{edge}}) = -\sum_{i} P(x_i) \log P(x_i) > \tau_{\text{confidence}}$$
        </div>
    </div>

    <!-- Module 7.2 -->
    <div class="module-card">
        <span class="module-badge">Module 7.2</span>
        <h3>Hardware-Software Co-Design for Custom Silicon ASICs</h3>
        <p>When an enterprise reaches tens of millions of daily active users, deploying on commercial cloud GPUs becomes economically unsustainable. Companies like Apple, Google, Amazon, and Meta design custom in-house ASICs (e.g. Google TPU, Amazon Inferentia, Apple Neural Engine, Meta MTIA).</p>
        <p><strong>Hardware-Software Co-Design</strong> tailors the silicon architecture directly to the software mathematical primitives:</p>
        <ol>
            <li><strong>Microscaling Numeric Formats (MXFP4 / MXFP6):</strong> Custom hardware support for microscopic 32-element scaling blocks, matching FP16 accuracy at 25% of the silicon area.</li>
            <li><strong>Custom SRAM Hierarchy:</strong> Sizing on-chip scratchpad SRAM to hold exactly one complete FlashAttention tile, eliminating intermediate DRAM reads.</li>
            <li><strong>Silicon Tape-Out ROI Formula:</strong> A full 3nm mask set and tape-out costs upwards of <strong>$50 Million</strong>. Custom silicon is justified when the amortized CapEx savings over a 3-year deployment lifecycle exceed non-recurring engineering (NRE) costs:</li>
        </ol>
        <div class="formula-box">
            <div class="formula-desc">Custom Silicon ROI Hurdle Equation</div>
            $$\text{ROI} = \frac{\Big(\text{TCO}_{\text{Cloud-GPU}} - \text{TCO}_{\text{Custom-ASIC}}\Big) \times \text{Volume} - \text{Cost}_{\text{NRE}}}{\text{Cost}_{\text{NRE}}} > 2.5\times$$
        </div>
    </div>

    <!-- Module 7.3 -->
    <div class="module-card">
        <span class="module-badge">Module 7.3</span>
        <h3>Enterprise Total Cost of Ownership (TCO) & Unit Economics</h3>
        <p>Executive leadership evaluates AI infrastructure through the lens of unit economics: <strong>Cost per Monthly Active User (MAU)</strong> and <strong>Cost per 1 Million Generated Tokens</strong>.</p>
        <p>The true Total Cost of Ownership (TCO) of datacenter AI infrastructure comprises five pillars:</p>
        <div class="formula-box">
            <div class="formula-desc">Datacenter Full-Lifecycle TCO Equation</div>
            $$\text{TCO}_{\text{Year}} = \frac{\text{CapEx}_{\text{Servers}}}{\text{Lifespan}} + \Big(P_{\text{Server}} \times \text{PUE} \times 8760\,\text{hr} \times \text{Rate}_{\text{kWh}}\Big) + \text{Networking} + \text{Facility} + \text{Maintenance}$$
        </div>
        <p>Optimizing server Power Usage Effectiveness (PUE) from 1.4 down to 1.15 via direct liquid cooling saves tens of millions of dollars in electricity annually on a 100 Megawatt datacenter cluster!</p>
    </div>

    <!-- Interactive Lab 7 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128176; Lab 7: Edge vs Cloud TCO & Latency Partitioning Matrix</span>
            </div>
            <span class="lab-badge">Fellow Executive Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Monthly Active Users (MAU):</span> <span id="proMauVal">5.0</span> Million</label>
                    <input type="range" id="proMau" min="1.0" max="50.0" step="1.0" value="5.0" oninput="updateProLab()">
                </div>
                <div class="control-group">
                    <label><span>Daily Queries per User:</span> <span id="proQueriesVal">15</span> queries/day</label>
                    <input type="range" id="proQueries" min="2" max="60" step="2" value="15" oninput="updateProLab()">
                </div>
                <div class="control-group">
                    <label><span>Queries Resolved on Edge NPU (%):</span> <span id="proEdgePctVal">70</span>%</label>
                    <input type="range" id="proEdgePct" min="0" max="95" step="5" value="70" oninput="updateProLab()">
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Monthly Cloud GPU Cost (100% Cloud):</span>
                    <span class="metric-val" id="proPureCloud">$1,012,500 / mo</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Hybrid Edge-Cloud Monthly Cost:</span>
                    <span class="metric-val" id="proHybridCost">$303,750 / mo</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Net Monthly Cloud OpEx Savings:</span>
                    <span class="metric-val" id="proSavings">$708,750 / mo (70%)</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Average User Perceived Latency:</span>
                    <span class="metric-val" id="proAvgLatency">48 ms (Instant) &#9889;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 7 -->
    <div class="quiz-card">
        <h3>&#129504; Level 7 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-pro1">
            <div class="quiz-q-text">1. In a hybrid edge-cloud enterprise deployment, resolving 70% of common queries directly on client device NPUs produces what primary business advantage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro1', 0)">A) Slashes recurring cloud GPU inference OpEx by 70% while delivering instant zero-network latency for edge queries</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 1)">B) Doubles the cellular data consumption</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 2)">C) Forces users to buy desktop servers</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 3)">D) Eliminates the need for software updates</button>
            </div>
            <div class="quiz-explanation" id="exp-pro1">Correct! Edge resolution avoids cloud GPU token serving costs completely for those queries while bypassing network round-trip latency.</div>
        </div>
        <div class="quiz-q" id="q-pro2">
            <div class="quiz-q-text">2. What metric in datacenter infrastructure measures the ratio of total facility power to the power consumed strictly by IT compute equipment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro2', 0)">A) Power Usage Effectiveness (PUE)</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 1)">B) FLOPS per second</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 2)">C) CPU Clock Speed</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 3)">D) Bit Error Rate</button>
            </div>
            <div class="quiz-explanation" id="exp-pro2">Correct! PUE = Total Facility Power / IT Equipment Power. An ideal PUE is 1.0 (zero cooling or conversion loss). Modern direct liquid cooled hyperscale datacenters achieve ~1.15.</div>
        </div>
        <div class="quiz-q" id="q-pro3">
            <div class="quiz-q-text">3. Why do hyperscale tech giants justify investing over $50 Million in custom ASIC tape-outs (like Google TPU or Amazon Inferentia)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro3', 0)">A) The multi-year TCO savings from silicon tailored specifically to their proprietary workloads far exceed the non-recurring engineering (NRE) mask costs</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 1)">B) Commercial GPUs are illegal for enterprise use</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 2)">C) Custom ASICs do not consume any electricity</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 3)">D) To increase server rack weight</button>
            </div>
            <div class="quiz-explanation" id="exp-pro3">Correct! At massive hyperscale volume, custom silicon co-design yields enormous power, area, and operational cost savings that dwarf the upfront $50M+ NRE tapeout cost.</div>
        </div>
    </div>

    <!-- Distinguished Fellow Badge Wrap -->
    <div class="fellow-badge-wrap">
        <div class="fellow-gold-seal">&#127942;</div>
        <h3 style="font-size:1.8rem;color:#ffffff;margin-bottom:10px;">Distinguished AI Applications & Physical Systems Fellow</h3>
        <p style="color:#d4d4d4;max-width:700px;margin:0 auto 24px;">Conferred upon elite architects demonstrating mastery of full-stack edge-to-cloud AI systems: mobile NPUs, thermal dynamics, continuous batching cloud clusters, ISO 26262 ASIL-D autonomous safety loops, and multi-million dollar infrastructure unit economics.</p>
        <div class="cert-form">
            <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
            <button class="cert-btn" style="background:#f59e0b;" onclick="generateCert(7)">Claim Principal Fellow Credential &rarr;</button>
        </div>
    </div>
</section>
</main>

<!-- Certificate Modal -->
<div id="certModal" class="cert-modal">
    <div class="cert-content">
        <button class="cert-close" onclick="closeCertModal()">&times;</button>
        <div class="cert-border-inner">
            <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:28px;">
                
                <span style="font-size: 1.3rem; color: #1a1a1a; font-weight: 700; letter-spacing:0.5px;">Chip Foundry <span style="color:#5c8f00;">Services</span></span>
                <span style="color:#8a8a7f;font-weight:400;">|</span>
            </div>
            <p style="color: #6b6b60; font-size: 0.95rem; margin-bottom: 18px; font-style: italic;">hereby certifies that</p>
            <div style="margin-bottom: 20px;">
                <input type="text" id="studentNameInput" placeholder="Enter Full Legal Name" style="background:transparent;border:none;border-bottom:1px solid #c9c7ba;color:#1a1a1a;padding:8px 18px;font-size:1.4rem;font-weight:700;text-align:center;width:80%;max-width:420px;font-family:Georgia,serif;" value="Distinguished Engineer">
            </div>
            <p style="color: #4a4a40; font-size: 0.98rem; margin-bottom: 10px;">has completed all the requirements for and earned the</p>
            <h2 id="certTitle" style="font-size: 1.5rem; color: #5c8f00; margin-bottom: 18px; font-weight: 700; line-height:1.3;">Certificate of Academic Mastery</h2>
            <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Edge AI & Real-Time Systems Engineering</div>
            <p style="color: #4a4a40; font-size: 0.95rem; line-height: 1.6; max-width: 520px; margin: 0 auto 22px;" id="certDesc">Has successfully completed all laboratory simulations, mathematical modules, and rigorous assessments prescribed under the CFS Curriculum.</p>
            <div style="margin: 0 auto 20px; max-width:260px;">
                <div style="font-family:'Brush Script MT',cursive;font-size:1.8rem;color:#2a2a2a;transform:rotate(-2deg);">Chip Foundry Services</div>
                <div style="border-top:1px solid #4a4a40;margin-top:4px;padding-top:6px;">
                    <div style="font-size:0.95rem;color:#1a1a1a;font-weight:600;">Director of Curriculum</div>
                    <div style="font-size:0.8rem;color:#6b6b60;">Chip Foundry Services</div>
                </div>
            </div>
            <div style="display: flex; justify-content: space-around; align-items: center; border-top: 1px solid #d9d7ca; padding-top: 16px;">
                <div>
                    <div style="font-size: 0.7rem; color: #8a8a7f; text-transform: uppercase;">Verification Hash</div>
                    <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-APP-94827163-VERIFIED</div>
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
            <h4 style="color: #fff; margin-bottom: 10px;">ChipFoundryServices</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/materials.php">Materials</a>
                <a href="/devices.php">Devices</a>
                <a href="/chipdesign.php">Chip Design</a>
                <a href="/wafermanufacturing.php">Wafer Manufacturing</a>
                <a href="/sandstosilicon.php">From Sands to Silicon</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Computing & Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/infrastructure.php">Infrastructure</a>
                <a href="/ai.php">Artificial Intelligence</a>
                <a href="/llm.php">Large Language Models</a>
                <a href="/applications.php" style="color: #76b900; font-weight: 700;">LLM Applications</a>
                <a href="/agentplatform.php">Agent Platform</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">ChipFoundryServices</h4>
            <p style="font-size: 0.85rem; max-width: 320px; line-height: 1.5;">Advanced semiconductor analytics, silicon architecture assessment, and full-stack AI engineering simulators.</p>
        </div>
    </div>
    <p>&copy; 2026 ChipFoundryServices.com &bull; Pioneering Full-Stack Semiconductor &amp; AI Silicon Intelligence.</p>
</footer>

<!-- JavaScript Logic -->
<script>
// KaTeX safe initialization
function renderMath() {
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(document.body, {
            delimiters: [
                {left: "$$", right: "$$", display: true},
                {left: "$", right: "$", display: false}
            ],
            throwOnError: false
        });
    }
}
document.addEventListener("DOMContentLoaded", renderMath);
window.addEventListener("load", renderMath);

// Level Switcher
function switchLevel(lvl) {
    document.querySelectorAll('.level-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.level-btn').forEach(b => b.classList.remove('active'));
    
    var sec = document.getElementById('level-' + lvl);
    if (sec) sec.classList.add('active');
    
    var btns = document.querySelectorAll('.level-btn');
    if (btns[lvl - 1]) btns[lvl - 1].classList.add('active');
    
    window.scrollTo({ top: 220, behavior: 'smooth' });
    setTimeout(renderMath, 50);
}

// Lab 1: Elementary
function updateElemLab() {
    var cap = parseFloat(document.getElementById('elemCap').value);
    var inf = parseFloat(document.getElementById('elemInf').value);
    var modelW = parseFloat(document.getElementById('elemModel').value);
    
    document.getElementById('elemCapVal').innerText = cap;
    document.getElementById('elemInfVal').innerText = inf;
    
    // 3.85V average lithium phone voltage
    var totalWh = (cap * 3.85) / 1000.0;
    // Phone base display + background = 1.2W
    // Each inference takes ~0.25 seconds
    var aiActiveFraction = (inf * 0.25) / 3600.0;
    var hourlyEnergy = 1.2 + (modelW * aiActiveFraction);
    var lifeHrs = totalWh / hourlyEnergy;
    
    document.getElementById('elemHourlyWh').innerText = hourlyEnergy.toFixed(2) + " Wh";
    document.getElementById('elemLifeHrs').innerText = lifeHrs.toFixed(1) + " Hours";
    
    var thermal = "Cool & Comfortable \uD83E\uDD76";
    if (hourlyEnergy > 2.5) thermal = "Warm in Palm \u2600\uFE0F";
    if (hourlyEnergy > 4.5) thermal = "Hot Handset \uD83D\uDD25";
    document.getElementById('elemThermal').innerText = thermal;
}

// Lab 2: Level 2
function updateMidLab() {
    var resMpix = parseFloat(document.getElementById('midRes').value);
    var tops = parseFloat(document.getElementById('midTops').value);
    var gflops = parseFloat(document.getElementById('midModel').value);
    
    document.getElementById('midTopsVal').innerText = tops;
    
    // Scale operations with resolution ratio against 1080p (2.07 Mpix)
    var scaledGflops = gflops * (resMpix / 2.07);
    // NPU effective efficiency ~ 45%
    var effectiveTops = tops * 0.45;
    // Latency = GFLOPs / TOPS * 1000 ms
    var latencyMs = (scaledGflops / (effectiveTops * 1000.0)) * 1000.0 + 3.5; // +3.5ms camera pre/post
    var fps = 1000.0 / latencyMs;
    
    document.getElementById('midLatencyMs').innerText = latencyMs.toFixed(1) + " ms";
    document.getElementById('midFps').innerText = fps.toFixed(1) + " FPS";
    
    var status = "Smooth Real-Time \u2705";
    if (fps < 30.0) status = "Frame Drop Lag \u26A0\uFE0F";
    if (fps < 15.0) status = "Severe Stutter \u274C";
    document.getElementById('midStatus').innerText = status;
}

// Lab 3: Level 3
function updateHighLab() {
    var ta = parseFloat(document.getElementById('highTemp').value);
    var power = parseFloat(document.getElementById('highPower').value);
    var theta = parseFloat(document.getElementById('highCool').value);
    
    document.getElementById('highTempVal').innerText = ta;
    document.getElementById('highPowerVal').innerText = power.toFixed(1);
    
    var tj = ta + (power * theta);
    var headroom = 85.0 - tj;
    
    document.getElementById('highJuncTemp').innerText = tj.toFixed(1) + " \u00B0C";
    document.getElementById('highHeadroom').innerText = (headroom >= 0 ? "+" : "") + headroom.toFixed(1) + " \u00B0C";
    
    var status = "100% Burst Clock \u26A1";
    if (tj > 80.0) status = "DVFS Throttle Active (-35%) \u26A0\uFE0F";
    if (tj > 90.0) status = "Emergency Shutdown Mode \uD83D\uDED1";
    document.getElementById('highStatus').innerText = status;
}

// Lab 4: College BS
function updateColLab() {
    var params = parseFloat(document.getElementById('colParams').value);
    var bytesPerParam = parseFloat(document.getElementById('colPrec').value);
    var bw = parseFloat(document.getElementById('colBw').value);
    
    document.getElementById('colParamsVal').innerText = params.toFixed(1);
    document.getElementById('colBwVal').innerText = bw;
    
    var weightGb = params * bytesPerParam;
    // Memory bus effective efficiency ~ 75%
    var effectiveBw = bw * 0.75;
    // ITL = weight size / bandwidth * 1000 ms
    var itlMs = (weightGb / effectiveBw) * 1000.0;
    var throughput = 1000.0 / itlMs;
    
    document.getElementById('colRamGb').innerText = weightGb.toFixed(2) + " GB";
    document.getElementById('colItlMs').innerText = itlMs.toFixed(1) + " ms/tok";
    document.getElementById('colThroughput').innerText = throughput.toFixed(1) + " tok/sec";
}

// Lab 5: Master's MS
function updateMasLab() {
    var req = parseFloat(document.getElementById('masReq').value);
    var sla = parseFloat(document.getElementById('masSla').value);
    var gpu = document.getElementById('masGpu').value;
    
    document.getElementById('masReqVal').innerText = req;
    document.getElementById('masSlaVal').innerText = sla;
    
    var capacityPerServer = 60.0; // requests handled under SLA
    var hourlyRate = 28.0;
    if (gpu === '4xL40S') { capacityPerServer = 25.0; hourlyRate = 8.8; }
    if (gpu === '8xH100') { capacityPerServer = 75.0; hourlyRate = 28.0; }
    if (gpu === '8xB200') { capacityPerServer = 190.0; hourlyRate = 52.0; }
    
    var serversNeeded = Math.ceil(req / capacityPerServer);
    var totalCostHourly = serversNeeded * hourlyRate;
    // Assume average 500 tokens per request
    var tokensPerHour = req * (3600.0 / 45.0) * 500.0;
    var costPer1M = (totalCostHourly / (tokensPerHour / 1000000.0));
    
    document.getElementById('masServers').innerText = serversNeeded + (serversNeeded === 1 ? " Instance" : " Instances");
    document.getElementById('masCompliance').innerText = "99." + Math.min(9, Math.floor(8 + (serversNeeded * capacityPerServer - req) / 10.0)) + "% \u2705";
    document.getElementById('masCost').innerText = "$" + costPer1M.toFixed(2) + " / 1M Tok";
}

// Lab 6: PhD
function updatePhdLab() {
    var speedKmh = parseFloat(document.getElementById('phdSpeed').value);
    var latencyMs = parseFloat(document.getElementById('phdLatency').value);
    var mu = parseFloat(document.getElementById('phdRoad').value);
    
    var speedMs = speedKmh / 3.6;
    document.getElementById('phdSpeedVal').innerText = speedKmh + " km/h (" + speedMs.toFixed(1) + " m/s)";
    document.getElementById('phdLatencyVal').innerText = latencyMs;
    
    var distAi = speedMs * (latencyMs / 1000.0);
    // Braking distance = v^2 / (2 * mu * g)
    var distBrake = (speedMs * speedMs) / (2.0 * mu * 9.81);
    var distTotal = distAi + distBrake;
    
    document.getElementById('phdDistAi').innerText = distAi.toFixed(2) + " meters";
    document.getElementById('phdDistBrake').innerText = distBrake.toFixed(1) + " meters";
    document.getElementById('phdDistTotal').innerText = distTotal.toFixed(1) + " meters";
    
    var safety = "Safe Certified \u2705";
    if (latencyMs > 100.0) safety = "Warning: Latency Above ISO Limit \u26A0\uFE0F";
    if (latencyMs > 180.0) safety = "Non-Compliant ASIL-D \u274C";
    document.getElementById('phdSafety').innerText = safety;
}

// Lab 7: Industry Pro
function updateProLab() {
    var mau = parseFloat(document.getElementById('proMau').value);
    var queries = parseFloat(document.getElementById('proQueries').value);
    var edgePct = parseFloat(document.getElementById('proEdgePct').value);
    
    document.getElementById('proMauVal').innerText = mau.toFixed(1);
    document.getElementById('proQueriesVal').innerText = queries;
    document.getElementById('proEdgePctVal').innerText = edgePct;
    
    // Total monthly queries
    var totalQueries = mau * 1000000.0 * queries * 30.0;
    // Pure cloud cost at $0.45 per 1,000 queries
    var pureCloudCost = (totalQueries / 1000.0) * 0.45;
    var cloudFraction = (100.0 - edgePct) / 100.0;
    var hybridCost = pureCloudCost * cloudFraction;
    var savings = pureCloudCost - hybridCost;
    
    // Average latency: edge is 25ms, cloud is 220ms
    var avgLatency = (edgePct / 100.0) * 25.0 + (cloudFraction * 220.0);
    
    document.getElementById('proPureCloud').innerText = "$" + Math.round(pureCloudCost).toLocaleString() + " / mo";
    document.getElementById('proHybridCost').innerText = "$" + Math.round(hybridCost).toLocaleString() + " / mo";
    document.getElementById('proSavings').innerText = "$" + Math.round(savings).toLocaleString() + " / mo (" + edgePct + "%)";
    document.getElementById('proAvgLatency').innerText = Math.round(avgLatency) + " ms (" + (avgLatency < 60 ? "Instant" : "Acceptable") + ") \u26A1";
}

// Interactive Quizzes
var quizAnswers = {
    elem1: 1, elem2: 1, elem3: 0,
    mid1: 0, mid2: 1, mid3: 0,
    high1: 0, high2: 1, high3: 1,
    col1: 0, col2: 0, col3: 1,
    mas1: 0, mas2: 0, mas3: 0,
    phd1: 0, phd2: 0, phd3: 0,
    pro1: 0, pro2: 0, pro3: 0
};

function checkQuiz(qId, selectedIdx) {
    var container = document.getElementById('q-' + qId);
    if (!container) return;
    var options = container.querySelectorAll('.quiz-option');
    var correctIdx = quizAnswers[qId];
    
    options.forEach(function(opt, idx) {
        opt.classList.remove('correct', 'incorrect');
        if (idx === correctIdx) {
            opt.classList.add('correct');
        } else if (idx === selectedIdx) {
            opt.classList.add('incorrect');
        }
    });
    
    var exp = document.getElementById('exp-' + qId);
    if (exp) exp.style.display = 'block';
}

// Certificate Generation
var certData = {
    1: { title: "Junior Edge AI Apprentice", sub: "Level 1 Certificate", desc: "For successful mastery of pocket AI NPUs, bounding box perception, and energy budgets." },
    2: { title: "Certified Multimodal Practitioner", sub: "Level 2 Certificate", desc: "For demonstrated excellence in audio Mel-Spectrograms, 30 FPS deadlines, and local SLM execution." },
    3: { title: "Edge Silicon & NPU Specialist", sub: "Level 3 Advanced Certificate", desc: "For proficiency in systolic array architectures, INT8/INT4 quantization, and fanless thermal constraints." },
    4: { title: "Bachelor of Science in AI Systems", sub: "College Undergraduate Degree", desc: "For foundational expertise in runtime graph compilation (TensorRT/CoreML), ITL memory bottlenecks, and RAG pipelines." },
    5: { title: "Master of Science in Distributed LLM Systems", sub: "Graduate Degree", desc: "For advanced competency in continuous dynamic batching, PagedAttention, and disaggregated SLA engineering." },
    6: { title: "Doctor of Philosophy (PhD) in Physical AI", sub: "Doctoral Research Credential", desc: "For frontier contributions to multi-sensor BEV fusion, ISO 26262 ASIL-D safety, and 1 kHz robotics control loops." },
    7: { title: "Distinguished AI Applications Fellow", sub: "Principal Fellow Credential", desc: "Conferred for executive mastery of edge-vs-cloud partitioning, custom ASIC co-design, and datacenter TCO economics." }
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
    document.getElementById('certHash').innerText = "CFS-APP-L" + lvl + "-" + Math.floor(10000000 + Math.random() * 90000000) + "-VERIFIED";
    document.getElementById('certDate').innerText = "September 2026";
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Initialize Labs
window.addEventListener('DOMContentLoaded', function() {
    updateElemLab();
    updateMidLab();
    updateHighLab();
    updateColLab();
    updateMasLab();
    updatePhdLab();
    updateProLab();
});
</script>

<script>
(function() {
  var KEY = 'cfsRecentSearches';
  function getList() {
    try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch(e) { return []; }
  }
  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  window.cfsRecordSearch = function(q) {
    q = (q || '').trim();
    if (!q) return;
    try {
      var list = getList().filter(function(x){ return x.toLowerCase() !== q.toLowerCase(); });
      list.unshift(q);
      list = list.slice(0, 12);
      localStorage.setItem(KEY, JSON.stringify(list));
    } catch(e) {}
    window.cfsRenderRecent();
  };
  window.cfsRenderRecent = function() {
    var el = document.getElementById('cfs-sb-recent');
    if (!el) return;
    var list = getList();
    if (!list.length) {
      el.innerHTML = '<div class="cfs-sb-empty">No recent searches yet</div>';
      return;
    }
    el.innerHTML = list.map(function(q) {
      return '<a href="/?q=' + encodeURIComponent(q) + '" class="cfs-sb-item">' + esc(q) + '</a>';
    }).join('');
  };
  document.addEventListener('DOMContentLoaded', window.cfsRenderRecent);
})();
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
