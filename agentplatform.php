<?php
// CFS Agent Platform & Autonomous Hardware Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Principal Autonomous Systems Architects.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Agent Platform & Autonomous Silicon | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Agent Platform & Autonomous Silicon: comprehensive masterclasses & interactive systems labs from Level 1 to Level 7 and principal AI agent architects. Tool-calling execution harnesses, ReAct reasoning loops, self-correcting RTL synthesis, DRC-clean iterative routing, multi-agent hierarchical swarms, formal SMT verification, and enterprise foundry OS governance.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/agentplatform.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Agent Platform & Autonomous Silicon | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering autonomous hardware engineering agents, self-correcting RTL synthesis, multi-agent EDA swarms, formal Z3 verification, and enterprise chip design OS.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/agentplatform.php">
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
            max-width: 860px;
            margin: 0 auto 26px;
            font-size: 1.15rem;
            color: #a3a3a3;
            line-height: 1.6;
        }

        /* Level Selector Bar */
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
            <rect x="3" y="11" width="18" height="10" rx="2"></rect>
            <circle cx="12" cy="5" r="2"></circle>
            <path d="M12 7v4"></path>
            <line x1="8" y1="16" x2="8.01" y2="16"></line>
            <line x1="16" y1="16" x2="16.01" y2="16"></line>
        </svg>
        <span>CFS Agent Platform Univ</span>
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
        <a href="/agentplatform.php" style="color:#76b900;font-weight:700;">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/" style="margin-left: 8px; color: #f2f2f2;">&larr; Home</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#129302; Autonomous Hardware Engineering &amp; Multi-Agent Silicon EDA</div>
    <h1>Agent Platform</h1>
    <p>The definitive masterclass curriculum for autonomous silicon engineering. Master tool execution harnesses, ReAct reasoning loops, self-correcting RTL synthesis, iterative DRC-clean routing, multi-agent hierarchical swarms, formal SMT verification, and enterprise chip design OS governance.</p>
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
                <h2>Level 1: The Helpful Robot Helper & The Digital Workshop</h2>
                <div class="subtitle">Level 1 &bull; Tools, Actions & Self-Checking Loops</div>
            </div>
        </div>
    </div>

    <!-- Module 1.1 -->
    <div class="module-card">
        <span class="module-badge">Module 1.1</span>
        <h3>The Robot with Hands &mdash; Giving Computers Tools</h3>
        <p>A standard computer chat model is like a genius scientist trapped inside a glass box: it can speak and answer questions, but it has no hands to touch the outside world. If you ask it: <em>"What is the weather outside right now?"</em> it can only guess based on old memories.</p>
        <p>An <strong>AI Agent</strong> is different! An agent has digital hands and tools: a thermometer to check outside temperatures, a calculator to do long division without mistakes, and a web browser to read today's newspaper. When you ask an agent a question, it doesn't guess &mdash; it picks up the right tool, uses it, and reads the real result!</p>
        <div class="callout">
            <div class="callout-icon">&#128295;</div>
            <div class="callout-text"><strong>Tool Calling Analogy:</strong> When a carpenter builds a chair, they don't use their bare hands. They select a saw to cut wood, a hammer to drive nails, and sandpaper to smooth the edges. An AI agent selects specialized software tools to solve multi-step problems!</div>
        </div>
    </div>

    <!-- Module 1.2 -->
    <div class="module-card">
        <span class="module-badge">Module 1.2</span>
        <h3>Checking Your Own Homework &mdash; The Self-Correction Loop</h3>
        <p>Have you ever solved a difficult math problem, checked your work, found a small subtraction mistake, and erased it to fix it before handing it to your teacher? That is called <strong>Self-Correction</strong>.</p>
        <p>Autonomous agents do the exact same thing! When an agent writes code to simulate a microchip, it immediately runs a test program. If the test program says <em>"Error on line 4: missing semicolon"</em>, the agent doesn't give up! It reads the error message, identifies the bug, patches line 4, and runs the test again until it passes with 100% accuracy:</p>
        <div class="formula-box">
            <div class="formula-desc">The Autonomous Feedback Loop</div>
            $$\text{Think (Reason)} \longrightarrow \text{Act (Execute Tool)} \longrightarrow \text{Observe (Check Output)} \longrightarrow \text{Self-Correct (Fix)}$$
        </div>
    </div>

    <!-- Module 1.3 -->
    <div class="module-card">
        <span class="module-badge">Module 1.3</span>
        <h3>Robot Teams &mdash; Workers, Inspectors, and Planners</h3>
        <p>Imagine building a giant Lego castle with 10,000 blocks. If one person does everything alone, it takes days. But if three friends work together &mdash; one friend plans the blueprint, one friend finds the blue bricks, and one friend snaps the castle walls together &mdash; the castle gets finished in an hour!</p>
        <p>In modern chip engineering, we use <strong>Multi-Agent Teams</strong>. One agent specializes in designing electronic circuits, another agent specializes in checking safety rules, and a third agent acts as the project manager ensuring every wire connects to the right pin.</p>
    </div>

    <!-- Interactive Lab 1 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#129302; Lab 1: Agent Action Loop & Tool Selector Simulator</span>
            </div>
            <span class="lab-badge">Level 1 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>User Hardware Task:</span> <span id="elemTaskVal">Design a 4-Bit Binary Adder Circuit</span></label>
                    <select id="elemTask" onchange="updateElemLab()">
                        <option value="adder" selected>Design a 4-Bit Binary Adder Circuit</option>
                        <option value="temp">Measure Chip Junction Temperature</option>
                        <option value="timing">Verify Nanosecond Clock Timing Slack</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Agent Tool Selected:</span> <span id="elemToolVal">Hardware Synthesis Tool (Verilog Compiler)</span></label>
                    <select id="elemTool" onchange="updateElemLab()">
                        <option value="compiler" selected>Hardware Synthesis Tool (Verilog Compiler)</option>
                        <option value="sensor">Thermal Sensor Telemetry API</option>
                        <option value="timer">Static Timing Analyzer (STA)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Self-Correction Retries Allowed:</span> <span id="elemRetryVal">3</span> attempts</label>
                    <input type="range" id="elemRetry" min="1" max="5" step="1" value="3" oninput="updateElemLab()">
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Tool Selection Match:</span>
                    <span class="metric-val" id="elemToolMatch">Perfect Match &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Verification Steps Needed:</span>
                    <span class="metric-val" id="elemSteps">2 Steps</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Autonomous Task Outcome:</span>
                    <span class="metric-val" id="elemOutcome">Task Successfully Verified! &#127881;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 1 -->
    <div class="quiz-card">
        <h3>&#129504; Level 1 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-elem1">
            <div class="quiz-q-text">1. What makes an AI Agent different from a simple text chatbot?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem1', 0)">A) Agents have access to external tools (calculators, compilers, files) to take real actions</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 1)">B) Agents are made out of metal gears</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 2)">C) Agents cannot read English</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 3)">D) Chatbots are always faster</button>
            </div>
            <div class="quiz-explanation" id="exp-elem1">Correct! An AI agent is empowered with tool-calling capabilities, memory buffers, and action feedback loops to interact with software environments.</div>
        </div>
        <div class="quiz-q" id="q-elem2">
            <div class="quiz-q-text">2. When an autonomous hardware agent encounters a syntax error during chip synthesis, what does it do?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem2', 0)">A) It deletes the computer operating system</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 1)">B) It analyzes the error message, modifies its code, and re-runs the test (Self-Correction Loop)</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 2)">C) It ignores the error and turns off</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 3)">D) It prints out random numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-elem2">Correct! Autonomous agents leverage iterative feedback loops: parsing error diagnostics, modifying code, and verifying until convergence.</div>
        </div>
        <div class="quiz-q" id="q-elem3">
            <div class="quiz-q-text">3. Why do engineers deploy multi-agent teams instead of a single agent for designing complete microchips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem3', 0)">A) Microchip design involves specialized sub-tasks (RTL coding, timing analysis, rule verification) best handled by specialized agent roles</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 1)">B) A single agent is illegal under computer laws</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 2)">C) Multiple agents consume zero electricity</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 3)">D) So they can chat about video games</button>
            </div>
            <div class="quiz-explanation" id="exp-elem3">Correct! Decomposing a complex engineering workflow into dedicated roles (Architect, Verification, Timing) reduces error rates and context overload.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(2)">Continue to Level 2 &rarr;</button>
    </div>

<!-- Certificate 1 -->
    <div class="cert-banner">
        <h4>Junior Autonomous Agent Apprentice</h4>
        <p>Complete Level 1 modules and test your understanding of agent loops to claim your official CFS Junior Certificate.</p>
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
                <h2>Level 2: Task Decomposition, Chains & Memory</h2>
                <div class="subtitle">Level 2 &bull; Planning, ReAct Loops & Vector Memory</div>
            </div>
        </div>
    </div>

    <!-- Module 2.1 -->
    <div class="module-card">
        <span class="module-badge">Module 2.1</span>
        <h3>Breaking Down Giant Goals &mdash; Planning vs Execution</h3>
        <p>If you ask an AI: <em>"Build me a complete RISC-V microchip processor!"</em> in a single prompt, it will fail. A processor requires thousands of wires, arithmetic logic units, registers, pipeline hazard detectors, and timing constraints. Trying to generate everything in one shot produces bugs and incomplete code.</p>
        <p>Modern agent frameworks use <strong>Task Decomposition</strong>. Before generating a single line of Verilog code, the Planner Agent constructs a <strong>Hierarchical Plan</strong>:</p>
        <ol>
            <li><strong>Step 1:</strong> Specify Instruction Set Architecture (RV32I registers and opcodes).</li>
            <li><strong>Step 2:</strong> Design 32-bit Arithmetic Logic Unit (ALU) with adder, shifter, and comparator.</li>
            <li><strong>Step 3:</strong> Implement Instruction Decoder and 5-stage pipeline registers (IF, ID, EX, MEM, WB).</li>
            <li><strong>Step 4:</strong> Assemble Top-Level testbench and execute regression simulations.</li>
        </ol>
    </div>

    <!-- Module 2.2 -->
    <div class="module-card">
        <span class="module-badge">Module 2.2</span>
        <h3>The ReAct Paradigm &mdash; Reasoning + Acting in Cycles</h3>
        <p>How does an AI agent make decisions? In 2022, researchers invented the <strong>ReAct (Reason + Act)</strong> framework. The agent alternates between two distinct brain states:</p>
        <ul>
            <li><strong>Thought:</strong> The agent writes down an explicit internal reasoning thought: <em>"The static timing report shows a setup timing violation of -0.42ns on register path data_reg[31]. I need to insert a pipeline retiming register."</em></li>
            <li><strong>Action:</strong> The agent calls an external tool: <code>insert_pipeline_stage(path="data_reg[31]", latency=1)</code>.</li>
            <li><strong>Observation:</strong> The tool returns the new physical timing slack: <code>Timing Slack: +0.08ns (MET)</code>.</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">ReAct Mathematical Step Transition</div>
            $$s_{t} = \Big(\text{Thought}_t, \quad a_t \sim \pi(a \mid s_{<t}), \quad o_t = \mathcal{E}(a_t)\Big)$$
        </div>
    </div>

    <!-- Module 2.3 -->
    <div class="module-card">
        <span class="module-badge">Module 2.3</span>
        <h3>Memory Architectures &mdash; Scratchpads vs Vector Databases</h3>
        <p>Human engineers have two types of memory: working memory (holding numbers in your head while doing math) and long-term memory (remembering chip design rules learned in college). Agents use two corresponding memory layers:</p>
        <ul>
            <li><strong>Short-Term Memory (Scratchpad Buffer):</strong> Stores the active conversation history, recent tool outputs, and variable values within the LLM's active context window.</li>
            <li><strong>Long-Term Memory (Vector Database):</strong> When an agent completes a complex synthesis run, it saves the winning Verilog netlist into a vector database. Months later, if asked to build a similar circuit, it retrieves the past solution in milliseconds!</li>
        </ul>
    </div>

    <!-- Interactive Lab 2 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128221; Lab 2: ReAct Execution Trace & Context Window Sizer</span>
            </div>
            <span class="lab-badge">Level 2 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Sub-Tasks in Execution Plan:</span> <span id="midTasksVal">4</span> stages</label>
                    <input type="range" id="midTasks" min="1" max="10" step="1" value="4" oninput="updateMidLab()">
                </div>
                <div class="control-group">
                    <label><span>ReAct Iterations Per Task:</span> <span id="midItersVal">3</span> thought-action cycles</label>
                    <input type="range" id="midIters" min="1" max="6" step="1" value="3" oninput="updateMidLab()">
                </div>
                <div class="control-group">
                    <label><span>Average Tool Output Size:</span> <span id="midOutputVal">500</span> tokens/tool</label>
                    <select id="midOutput" onchange="updateMidLab()">
                        <option value="200">Compact JSON Telemetry (200 tokens)</option>
                        <option value="500" selected>Standard Lint/DRC Log (500 tokens)</option>
                        <option value="1200">Verbose SPICE Simulation Trace (1,200 tokens)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Total Execution Steps:</span>
                    <span class="metric-val" id="midTotalSteps">12 Iterations</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Context Memory Consumed:</span>
                    <span class="metric-val" id="midContextTokens">10,200 Tokens</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Context Window Status:</span>
                    <span class="metric-val" id="midStatus">Fits Comfortably in 32k &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 2 -->
    <div class="quiz-card">
        <h3>&#129504; Level 2 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mid1">
            <div class="quiz-q-text">1. What does the ReAct prompting framework alternate between to solve multi-step engineering tasks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid1', 0)">A) Reasoning Thoughts, Tool Actions, and Tool Observations</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 1)">B) Random words and numbers</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 2)">C) Audio recording and video streaming</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 3)">D) Hardware restarts</button>
            </div>
            <div class="quiz-explanation" id="exp-mid1">Correct! ReAct alternates between explicit reasoning thoughts ("Thought:"), tool invocation calls ("Action:"), and environment returns ("Observation:").</div>
        </div>
        <div class="quiz-q" id="q-mid2">
            <div class="quiz-q-text">2. Why is task decomposition critical when asking an agent to build complex hardware like a microprocessor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid2', 0)">A) It breaks an intractable, massive design into verifiable sub-modules that fit within context limits</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 1)">B) It makes the chip run at zero frequency</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 2)">C) It reduces the silicon area to zero</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 3)">D) It requires no testing</button>
            </div>
            <div class="quiz-explanation" id="exp-mid2">Correct! Decomposing a complex design (ALU, decoder, registers) allows the agent to verify each unit module in isolation before top-level integration.</div>
        </div>
        <div class="quiz-q" id="q-mid3">
            <div class="quiz-q-text">3. What is the role of a Vector Database in an autonomous agent's long-term memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid3', 0)">A) Storing and semantically retrieving past successful designs, PDK rules, and verification scripts</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 1)">B) Calculating floating point math</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 2)">C) Cooling the computer fans</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 3)">D) Disconnecting the Wi-Fi</button>
            </div>
            <div class="quiz-explanation" id="exp-mid3">Correct! Vector databases store embeddings of past solutions and reference manuals, providing long-term semantic retrieval beyond active context limits.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(3)">Continue to Level 3 &rarr;</button>
    </div>

<!-- Certificate 2 -->
    <div class="cert-banner">
        <h4>Certified ReAct & Workflow Practitioner</h4>
        <p>Demonstrate your understanding of task planning, ReAct loops, and agent memory management.</p>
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
                <h2>Level 3: Tool-Calling Protocols & Execution Harnesses</h2>
                <div class="subtitle">Level 3 &bull; JSON-RPC, Sandboxing & Error Recovery Loops</div>
            </div>
        </div>
    </div>

    <!-- Module 3.1 -->
    <div class="module-card">
        <span class="module-badge">Module 3.1</span>
        <h3>JSON-RPC & Structured Function Calling Protocols</h3>
        <p>When an LLM decides to use a tool, how does the operating system know what function to execute? It doesn't use vague English sentences like <em>"Hey computer, please simulate my chip."</em> It emits a strictly typed <strong>JSON Function Call</strong> conforming to a predefined schema.</p>
        <p>In standard OpenAI and MCP (Model Context Protocol) formats, tools are defined by strict JSON schemas:</p>
        <div class="formula-box">
            <div class="formula-desc">Structured Function Calling Payload</div>
            $$\text{ToolCall} = \Big\{\text{"name"}: \text{"run\_spice\_sim"}, \quad \text{"arguments"}: \{\text{"netlist"}: \text{"inv.sp"}, \,\, \text{"vdd"}: 0.8, \,\, \text{"temp"}: 25\}\Big\}$$
        </div>
        <p>The host runtime parses this JSON object, validates that the types match (e.g. <code>vdd</code> is a float, not a string), and invokes the local SPICE executable deterministically.</p>
    </div>

    <!-- Module 3.2 -->
    <div class="module-card">
        <span class="module-badge">Module 3.2</span>
        <h3>Safe Sandbox Execution &mdash; Running Code Securely</h3>
        <p>Allowing an AI agent to execute bash commands, Python scripts, or EDA simulators directly on a production server is dangerous. A malformed command or hallucinated bash script like <code>rm -rf /</code> could wipe the operating system!</p>
        <p>Production agent platforms enforce strict <strong>Sandbox Isolation</strong>:</p>
        <ul>
            <li><strong>Chroot & Containerization:</strong> Every agent action runs inside an isolated Docker container or unprivileged user namespace with restricted filesystem access.</li>
            <li><strong>Timeouts & Resource Quotas:</strong> CPU execution is capped (e.g. max 30 seconds per EDA simulation) to prevent infinite loops from hanging the host machine.</li>
            <li><strong>Network Egress Firewalls:</strong> The sandbox blocks outbound internet access, ensuring proprietary chip designs and PDK secrets cannot be leaked.</li>
        </ul>
    </div>

    <!-- Module 3.3 -->
    <div class="module-card">
        <span class="module-badge">Module 3.3</span>
        <h3>Self-Correcting Error Loops & Retry Budgets</h3>
        <p>Even the best hardware design agent rarely generates perfect Verilog code on the first attempt. An off-by-one bus width or undeclared wire identifier will fail the Verilator compiler.</p>
        <p>The probability of overall task success $P_{\text{success}}$ increases exponentially with the number of allowed retries $k$, assuming an independent per-attempt repair probability $p$:</p>
        <div class="formula-box">
            <div class="formula-desc">Retry Success Convergence Equation</div>
            $$P_{\text{success}}(k) = 1 - (1 - p)^k$$
        </div>
        <p>If an agent has a $60\%$ chance of fixing a compiler bug per attempt ($p = 0.6$), giving it a retry budget of $k = 4$ attempts yields a <strong>$97.44\%$ overall task success rate</strong>!</p>
    </div>

    <!-- Interactive Lab 3 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#9874; Lab 3: Tool Call Schema Validator & Retry Budget Simulator</span>
            </div>
            <span class="lab-badge">Level 3 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Per-Attempt Bug Fix Rate ($p$):</span> <span id="highRateVal">65</span>%</label>
                    <input type="range" id="highRate" min="20" max="95" step="5" value="65" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>Retry Budget Limit ($k$):</span> <span id="highRetryVal">4</span> retries</label>
                    <input type="range" id="highRetry" min="1" max="8" step="1" value="4" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>Sandbox Security Mode:</span> <span id="highSecVal">Isolated gVisor Container</span></label>
                    <select id="highSec" onchange="updateHighLab()">
                        <option value="raw">Unrestricted Host Process (Dangerous!)</option>
                        <option value="container" selected>Isolated gVisor Container (Standard)</option>
                        <option value="microvm">Firecracker MicroVM (Maximum Security)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Cumulative Success Probability:</span>
                    <span class="metric-val" id="highProb">98.5% &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Expected Retries to Pass:</span>
                    <span class="metric-val" id="highExpIters">1.54 Attempts</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Sandbox Security Posture:</span>
                    <span class="metric-val" id="highStatus">Fully Protected &#128737;&#65039;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 3 -->
    <div class="quiz-card">
        <h3>&#129504; Level 3 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-high1">
            <div class="quiz-q-text">1. How does an LLM agent invoke an external EDA synthesis compiler deterministically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high1', 0)">A) By emitting a structured, schema-validated JSON function call with typed parameters</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 1)">B) By clicking a mouse button on the screen</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 2)">C) By sending an email to tech support</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 3)">D) By guessing the binary executable format</button>
            </div>
            <div class="quiz-explanation" id="exp-high1">Correct! Function calling protocols use strict JSON schemas to pass typed arguments (file paths, clock frequencies, voltage targets) to execution runtimes.</div>
        </div>
        <div class="quiz-q" id="q-high2">
            <div class="quiz-q-text">2. Why must agent-generated code be executed inside an isolated sandbox (e.g. gVisor or Docker container)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high2', 0)">A) To prevent infinite loops, unauthorized file deletions, or security breaches on the host system</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 1)">B) To make the code run slower</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 2)">C) To change the color of the monitor</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 3)">D) To delete the agent's memory</button>
            </div>
            <div class="quiz-explanation" id="exp-high2">Correct! Sandboxing restricts CPU/memory resources, enforces execution timeouts, and prevents rogue commands from harming the host environment.</div>
        </div>
        <div class="quiz-q" id="q-high3">
            <div class="quiz-q-text">3. If an autonomous agent has a 50% probability of resolving an error per attempt, what is the cumulative success probability after 4 allowed retries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high3', 0)">A) 50%</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 1)">B) 93.75% ($1 - 0.5^4$)</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 2)">C) 200%</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 3)">D) 10%</button>
            </div>
            <div class="quiz-explanation" id="exp-high3">Correct! $P_{\text{success}} = 1 - (1 - 0.5)^4 = 1 - 0.0625 = 93.75\%$.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(4)">Continue to Level 4 &rarr;</button>
    </div>

<!-- Certificate 3 -->
    <div class="cert-banner">
        <h4>Advanced Tool Harness & Sandbox Specialist</h4>
        <p>Demonstrate proficiency in structured JSON function protocols, sandbox containment, and retry mathematics.</p>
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
                <h2>Level 4: RTL Generation & Self-Correcting EDA Synthesis</h2>
                <div class="subtitle">College Undergraduate (BS) &bull; Verilog Generation, Verilator Linting & DRC Closure</div>
            </div>
        </div>
    </div>

    <!-- Module 4.1 -->
    <div class="module-card">
        <span class="module-badge">Module 4.1</span>
        <h3>LLM Hardware Description &mdash; Synthesizable Verilog & VHDL</h3>
        <p>Writing software code (Python, C++) is fundamentally sequential: instruction line 2 runs after line 1. But hardware description languages (Verilog, SystemVerilog, VHDL) describe physical silicon circuits where thousands of gates switch <strong>concurrently on every clock edge</strong>.</p>
        <p>When an agent generates Verilog, it must adhere strictly to <strong>Synthesizable RTL Rules</strong>:</p>
        <ul>
            <li><strong>Non-blocking assignments (<code>&lt;=</code>) in sequential blocks:</strong> Required for clocked flip-flops (<code>always @(posedge clk)</code>) to avoid simulation race conditions.</li>
            <li><strong>Blocking assignments (<code>=</code>) in combinational blocks:</strong> Required for pure logic gates (<code>always @(*)</code>).</li>
            <li><strong>No Unlatched Combinational Paths:</strong> Every <code>if-else</code> and <code>case</code> statement must have a default branch to prevent the unintended synthesis of latch memory elements!</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Clocked Sequential State Register</div>
            $$\mathbf{Q}_{n+1} = \mathbf{D}_n \quad \text{at } t = n \cdot T_{\text{clk}}$$
        </div>
    </div>

    <!-- Module 4.2 -->
    <div class="module-card">
        <span class="module-badge">Module 4.2</span>
        <h3>The Closed-Loop EDA Harness &mdash; Verilator, Yosys & Testbenches</h3>
        <p>In the CFS Autonomous Agent Foundry, the agent does not operate blind. It is tightly coupled to an open-source EDA toolchain harness:</p>
        <ol>
            <li><strong>Verilator Fast Linting:</strong> Scans the generated Verilog in under 200 milliseconds, checking for width mismatches, implicit nets, and unused pins.</li>
            <li><strong>Automated Testbench Synthesis:</strong> The agent generates a companion verification testbench applying randomized clock stimulus and checking assertion outputs.</li>
            <li><strong>Logic Synthesis with Yosys:</strong> Synthesizes the RTL into a gate-level netlist mapped to standard cells, reporting total cell count and flip-flop density.</li>
        </ol>
    </div>

    <!-- Module 4.3 -->
    <div class="module-card">
        <span class="module-badge">Module 4.3</span>
        <h3>Iterative Design Rule Check (DRC) & Timing Closure</h3>
        <p>After physical place and route (P&R), the chip layout must satisfy thousands of geometric foundry constraints (minimum metal spacing, enclosure rules, density gradients) checked by a <strong>Design Rule Check (DRC)</strong> engine.</p>
        <p>If the DRC engine flags 14 violations (e.g. <em>"Metal 2 spacing violation at (14.2, 88.5)"</em>), the agent parses the coordinates from the DRC report, instructs the router to rip up the offending wire segment, and re-routes around the obstruction:</p>
        <div class="formula-box">
            <div class="formula-desc">DRC Error Convergence Function</div>
            $$N_{\text{violations}}(t+1) = \max\Big(0, \,\, N_{\text{violations}}(t) - \Delta_{\text{re-routed}}\Big) \longrightarrow 0 \quad (\text{DRC Clean Signoff})$$
        </div>
    </div>

    <!-- Interactive Lab 4 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128190; Lab 4: Agentic RTL Synthesis & DRC Convergence Simulator</span>
            </div>
            <span class="lab-badge">College BS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Circuit Complexity:</span> <span id="colComplexVal">16-Bit Floating Point FPU</span></label>
                    <select id="colComplex" onchange="updateColLab()">
                        <option value="8">8-Bit FIFO Buffer (Simple)</option>
                        <option value="25" selected>16-Bit Floating Point FPU (Moderate)</option>
                        <option value="60">32-Bit Pipelined RISC-V Core (Complex)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Initial Lint & DRC Violations:</span> <span id="colErrVal">18</span> errors</label>
                    <input type="range" id="colErr" min="4" max="40" step="2" value="18" oninput="updateColLab()">
                </div>
                <div class="control-group">
                    <label><span>Agent Reasoning Model:</span> <span id="colModelVal">Specialized Hardware Co-Pilot (Deep)</span></label>
                    <select id="colModel" onchange="updateColLab()">
                        <option value="0.5">Fast General LLM (50% fix efficiency)</option>
                        <option value="0.8" selected>Specialized Hardware Co-Pilot (80% fix efficiency)</option>
                        <option value="0.95">Fine-Tuned Silicon Foundry Agent (95% fix efficiency)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Iterations to DRC-Clean:</span>
                    <span class="metric-val" id="colIters">3 Iterations</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Total Synthesis Wall-Clock Time:</span>
                    <span class="metric-val" id="colTime">2.4 Seconds</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Tape-Out Signoff Status:</span>
                    <span class="metric-val" id="colSignoff">DRC Clean & Verified &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 4 -->
    <div class="quiz-card">
        <h3>&#129504; Level 4 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-col1">
            <div class="quiz-q-text">1. In synthesizable Verilog for clocked sequential flip-flops, which assignment operator must be used to avoid race conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col1', 0)">A) Non-blocking assignment (<code>&lt;=</code>)</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 1)">B) Blocking assignment (<code>=</code>)</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 2)">C) Colon equals (<code>:=</code>)</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 3)">D) Pointer dereference (<code>-&gt;</code>)</button>
            </div>
            <div class="quiz-explanation" id="exp-col1">Correct! Non-blocking assignments (<code>&lt;=</code>) ensure that all registers update concurrently on the clock edge, modeling physical hardware flip-flops correctly.</div>
        </div>
        <div class="quiz-q" id="q-col2">
            <div class="quiz-q-text">2. How does an autonomous hardware design agent eliminate unlatched combinational paths in conditional blocks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col2', 0)">A) Ensuring every <code>if-else</code> and <code>case</code> statement contains a complete, exhaustive default assignment</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 1)">B) By deleting all if statements from the codebase</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 2)">C) By lowering the supply voltage</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 3)">D) By turning off the synthesis tool</button>
            </div>
            <div class="quiz-explanation" id="exp-col2">Correct! An incomplete conditional assignment infers an unwanted transparent latch, which violates synchronous digital design standards.</div>
        </div>
        <div class="quiz-q" id="q-col3">
            <div class="quiz-q-text">3. What is the role of an automated Design Rule Check (DRC) loop in the agent platform?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col3', 0)">A) Parsing physical geometric layout violations and autonomously re-routing wires until zero DRC errors remain</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 1)">B) Checking if the engineer paid their electricity bill</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 2)">C) Measuring the weight of the silicon wafer</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 3)">D) Formatting the README file</button>
            </div>
            <div class="quiz-explanation" id="exp-col3">Correct! DRC verification ensures physical layout geometries comply with foundry manufacturing design rules prior to photolithographic mask creation.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(5)">Continue to Level 5 &rarr;</button>
    </div>

<!-- Certificate 4 -->
    <div class="cert-banner">
        <h4>Bachelor of Science in Autonomous Silicon Engineering</h4>
        <p>Officially certified by ChipFoundryServices for demonstrated excellence in synthesizable Verilog generation, Verilator testing, and DRC convergence.</p>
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
                <h2>Level 5: Hierarchical Multi-Agent Swarms & Consensus</h2>
                <div class="subtitle">Master's Graduate (MS) &bull; Role-Based Swarms, DAG Orchestration & Deadlock Prevention</div>
            </div>
        </div>
    </div>

    <!-- Module 5.1 -->
    <div class="module-card">
        <span class="module-badge">Module 5.1</span>
        <h3>Hierarchical Multi-Agent Swarm Architectures</h3>
        <p>When designing a modern System-on-Chip (SoC) comprising 100 million transistors, a flat single-agent model buckles under context saturation. Real-world human semiconductor teams are organized into strict hierarchical engineering departments. Production agent platforms mirror this organizational structure with <strong>Hierarchical Swarms</strong>:</p>
        <ul>
            <li><strong>Principal Architect Agent:</strong> Ingests high-level customer requirements (e.g. <em>"Design a PCIe Gen5 controller with $<50\,\text{ns}$ latency"</em>) and partitions it into sub-system functional specifications.</li>
            <li><strong>RTL Engineering Agents:</strong> Multiple parallel agents write Verilog modules for the physical layer, data link layer, and transaction layer.</li>
            <li><strong>Static Timing (STA) Agent:</strong> Analyzes setup and hold slack across multi-corner SPICE libraries ($SS, TT, FF$ corners).</li>
            <li><strong>Lead Verification Agent:</strong> Acts as the adversary, generating constrained-random test vectors specifically designed to break the design!</li>
        </ul>
    </div>

    <!-- Module 5.2 -->
    <div class="module-card">
        <span class="module-badge">Module 5.2</span>
        <h3>DAG Task Orchestration & Deadlock Prevention</h3>
        <p>In a multi-agent system, agents cannot simply shout at each other over an open message bus. If Agent A waits for Agent B's floorplan before finishing its timing model, while Agent B waits for Agent A's netlist before placing cells, the system enters a <strong>Deadlock State</strong>.</p>
        <p>Production agent orchestrators represent all tasks as a <strong>Directed Acyclic Graph (DAG)</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">DAG Topological Dependency Condition</div>
            $$\mathcal{G} = (\mathcal{V}, \mathcal{E}), \qquad \forall (u, v) \in \mathcal{E} \implies \text{Priority}(u) < \text{Priority}(v)$$
        </div>
        <p>Tasks are dispatched to worker agents using topological sort algorithms, guaranteeing zero cyclical dependencies and mathematical deadlock freedom!</p>
    </div>

    <!-- Module 5.3 -->
    <div class="module-card">
        <span class="module-badge">Module 5.3</span>
        <h3>Inter-Agent Consensus & Token Economy Optimization</h3>
        <p>When the Timing Agent and the Power Agent disagree (the Timing Agent wants larger drive transistors for speed, while the Power Agent demands smaller transistors to conserve watts), how does the swarm resolve the conflict?</p>
        <p>The platform executes a <strong>Pareto Multi-Objective Consensus Protocol</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Multi-Objective Optimization Scalarization</div>
            $$\min_{\mathbf{x}} \quad \mathcal{J}(\mathbf{x}) = w_{\text{time}} \cdot \text{Delay}(\mathbf{x}) + w_{\text{pwr}} \cdot \text{Power}(\mathbf{x}) + w_{\text{area}} \cdot \text{Area}(\mathbf{x})$$
        </div>
        <p>Furthermore, inter-agent messages are compressed into compact structured summaries rather than raw conversational logs, slashing API token expenditures by <strong>$82\%$</strong> across large engineering swarms!</p>
    </div>

    <!-- Interactive Lab 5 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128029; Lab 5: Multi-Agent Swarm Efficiency & Latency Simulator</span>
            </div>
            <span class="lab-badge">Master's MS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Specialized Swarm Size:</span> <span id="masSwarmVal">6</span> agents</label>
                    <input type="range" id="masSwarm" min="2" max="16" step="1" value="6" oninput="updateMasLab()">
                </div>
                <div class="control-group">
                    <label><span>Swarm Communication Topology:</span> <span id="masTopoVal">Hierarchical Lead-Worker</span></label>
                    <select id="masTopo" onchange="updateMasLab()">
                        <option value="mesh">All-to-All Mesh ($O(N^2)$ chatter)</option>
                        <option value="hierarchical" selected>Hierarchical Lead-Worker ($O(N)$ tree)</option>
                        <option value="dag">DAG Pipeline Stage ($O(1)$ queues)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Total Chip Sub-Modules:</span> <span id="masModulesVal">24</span> blocks</label>
                    <input type="range" id="masModules" min="6" max="60" step="6" value="24" oninput="updateMasLab()">
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Swarm Speedup Factor:</span>
                    <span class="metric-val" id="masSpeedup">4.8x vs Single Agent</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Message Communication Overhead:</span>
                    <span class="metric-val" id="masOverhead">12.4% (Efficient) &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Consensus Deadlock Risk:</span>
                    <span class="metric-val" id="masDeadlock">0.0% (DAG Verified) &#128274;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 5 -->
    <div class="quiz-card">
        <h3>&#129504; Level 5 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mas1">
            <div class="quiz-q-text">1. How does representing agent task dependencies as a Directed Acyclic Graph (DAG) prevent system deadlocks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas1', 0)">A) By mathematically prohibiting cyclical dependencies where Agent A waits for Agent B while B waits for A</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 1)">B) By deleting all task dependencies entirely</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 2)">C) By running all tasks at the exact same millisecond</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 3)">D) By requiring human approval for every wire</button>
            </div>
            <div class="quiz-explanation" id="exp-mas1">Correct! A DAG structure guarantees that tasks can be executed in topological order, eliminating circular wait conditions that cause deadlocks.</div>
        </div>
        <div class="quiz-q" id="q-mas2">
            <div class="quiz-q-text">2. In a hierarchical multi-agent engineering team, why is an All-to-All mesh communication topology inferior to a Hierarchical Lead-Worker topology at scale?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas2', 0)">A) Mesh communication scales quadratically $O(N^2)$, causing exponential token cost explosion and context saturation</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 1)">B) Mesh communication requires gold wires</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 2)">C) Agents dislike speaking to more than two peers</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 3)">D) Mesh topologies are not supported by Python</button>
            </div>
            <div class="quiz-explanation" id="exp-mas2">Correct! In an $N$-agent mesh, message volume grows as $O(N^2)$. Hierarchical trees maintain linear $O(N)$ communication overhead.</div>
        </div>
        <div class="quiz-q" id="q-mas3">
            <div class="quiz-q-text">3. When the Timing Agent and the Power Agent propose conflicting transistor sizing, how does the swarm achieve mathematical consensus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas3', 0)">A) By minimizing a multi-objective weighted cost function balancing delay, power, and area</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 1)">B) By flipping a random coin</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 2)">C) By shutting down the power grid</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 3)">D) By ignoring timing violations</button>
            </div>
            <div class="quiz-explanation" id="exp-mas3">Correct! Pareto multi-objective optimization balances trade-offs mathematically according to project priority weights.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(6)">Continue to Level 6 &rarr;</button>
    </div>

<!-- Certificate 5 -->
    <div class="cert-banner">
        <h4>Master of Science in Multi-Agent Systems & EDA Orchestration</h4>
        <p>Recognized credential in hierarchical swarm architecture, DAG dependency scheduling, and multi-objective consensus.</p>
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
                <h2>Level 6: Formal Verification, Sandboxing & Bounded Model Checking</h2>
                <div class="subtitle">Doctoral Research (PhD) &bull; Neuro-Symbolic Solvers (Z3), MicroVMs & Proof Coverage</div>
            </div>
        </div>
    </div>

    <!-- Module 6.1 -->
    <div class="module-card">
        <span class="module-badge">Module 6.1</span>
        <h3>Neuro-Symbolic Hardware Verification & SMT Solvers</h3>
        <p>Simulation testing can only prove the presence of bugs, never their absence. Running 10 million random clock cycles through a hardware testbench might miss a catastrophic corner-case bug that triggers only when an arithmetic counter overflows under a specific cache miss condition (like the infamous Intel Pentium FDIV bug!).</p>
        <p>PhD-level autonomous agent platforms deploy <strong>Neuro-Symbolic Verification</strong>:</p>
        <ul>
            <li><strong>Neural Front-End (LLM Agent):</strong> Translates natural language hardware specifications into formal mathematical assertions written in SystemVerilog Assertions (SVA) or First-Order Logic.</li>
            <li><strong>Symbolic Back-End (SMT Solver):</strong> Satisfiability Modulo Theories solvers (e.g. Z3, Boolector) exhaustively prove whether the assertions hold across <strong>all $2^N$ possible state permutations</strong> without simulating every cycle:</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Formal SMT Satisfiability Condition</div>
            $$\text{Formula } \Phi = \text{InitialState}(\mathbf{s}_0) \land \bigwedge_{t=0}^{K-1} \text{Transition}(\mathbf{s}_t, \mathbf{s}_{t+1}) \land \neg \text{Property}(\mathbf{s}_K) \implies \text{UNSAT (Bug-Free)}$$
        </div>
    </div>

    <!-- Module 6.2 -->
    <div class="module-card">
        <span class="module-badge">Module 6.2</span>
        <h3>MicroVM Sandboxing & Proprietary PDK Protection</h3>
        <p>In enterprise foundries (TSMC, Intel, Samsung), Process Design Kits (PDKs) contain multi-billion dollar trade secrets: transistor dopant profiles, lithographic optical proximity correction (OPC) masks, and SPICE compact model equations. Leaking a PDK is an existential corporate threat.</p>
        <p>Enterprise agent platforms run all agent synthesis tools inside hardware-isolated <strong>MicroVMs (Firecracker / AWS Nitro Enclaves)</strong>:</p>
        <ol>
            <li><strong>Hardware Virtualization (KVM):</strong> Separate Linux kernels running with distinct virtual page tables; container-escape exploits cannot break into the host kernel.</li>
            <li><strong>Memory-Encrypted Enclaves:</strong> AMD SEV-SNP / Intel SGX encrypts DRAM contents with hardware AES keys; even a malicious cloud administrator cannot read the PDK.</li>
            <li><strong>Deterministic Ephemeral Lifetime:</strong> MicroVMs boot in $<5\,\text{ms}$, execute the synthesis job, and self-destruct immediately.</li>
        </ol>
    </div>

    <!-- Module 6.3 -->
    <div class="module-card">
        <span class="module-badge">Module 6.3</span>
        <h3>Bounded Model Checking (BMC) & Automated Inductive Proofs</h3>
        <p>To verify safety properties for unbounded time, agents construct <strong>k-Induction Proofs</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">k-Induction Mathematical Rule</div>
            $$\begin{aligned}
            \text{Base Case: } & \forall t \le k, \quad P(\mathbf{s}_t) \text{ holds} \\
            \text{Inductive Step: } & \big(P(\mathbf{s}_t) \land \dots \land P(\mathbf{s}_{t+k-1})\big) \implies P(\mathbf{s}_{t+k})
            \end{aligned}$$
        </div>
        <p>When the inductive step fails, the SMT solver generates an exact counter-example trace. The agent reads the trace, identifies the illegal state transition, and synthesizes an invariant guard into the RTL!</p>
    </div>

    <!-- Interactive Lab 6 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128737;&#65039; Lab 6: Formal Property Verification & MicroVM Safety Sizer</span>
            </div>
            <span class="lab-badge">PhD / Post-Doc Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Circuit State Bits ($N$):</span> <span id="phdBitsVal">32</span> state registers ($2^{32}$ states)</label>
                    <input type="range" id="phdBits" min="16" max="64" step="4" value="32" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>Bounded Model Depth ($k$):</span> <span id="phdDepthVal">20</span> unrolled cycles</label>
                    <input type="range" id="phdDepth" min="5" max="50" step="5" value="20" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>SMT Solver Engine:</span> <span id="phdSolverVal">Z3 SMT Solver with Bit-Vectors</span></label>
                    <select id="phdSolver" onchange="updatePhdLab()">
                        <option value="sat">MiniSat (Pure Propositional SAT)</option>
                        <option value="z3" selected>Z3 SMT Solver with Bit-Vectors</option>
                        <option value="boolector">Boolector (QBF Hardware Engine)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Exhaustive State Reachability:</span>
                    <span class="metric-val" id="phdStates">4.29 &times; 10^9 States</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Formal Proof Coverage:</span>
                    <span class="metric-val" id="phdCoverage">100.0% UNSAT (Verified) &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">MicroVM Memory Isolation:</span>
                    <span class="metric-val" id="phdSecurity">Hardware Encrypted Enclave &#128272;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 6 -->
    <div class="quiz-card">
        <h3>&#129504; Level 6 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-phd1">
            <div class="quiz-q-text">1. Why can formal SMT verification guarantee 100% bug-free silicon assertions while random testbench simulation cannot?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd1', 0)">A) SMT solvers mathematically prove satisfiability across all $2^N$ state spaces without simulating every individual cycle</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 1)">B) SMT solvers only test 10 cycles</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 2)">C) Testbench simulation is illegal in foundries</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 3)">D) SMT solvers make the chip smaller</button>
            </div>
            <div class="quiz-explanation" id="exp-phd1">Correct! Formal methods prove that a safety invariant holds across all reachable state spaces by demonstrating the negation is UNSAT.</div>
        </div>
        <div class="quiz-q" id="q-phd2">
            <div class="quiz-q-text">2. What security technology ensures that proprietary Process Design Kits (PDKs) cannot be stolen during autonomous agent synthesis in untrusted cloud environments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd2', 0)">A) Hardware-encrypted MicroVM enclaves (e.g. AMD SEV / Firecracker) with no external network egress</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 1)">B) Putting a password on the zip file</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 2)">C) Printing out the PDK on paper</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 3)">D) Renaming the files to random numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-phd2">Correct! Hardware memory encryption and ephemeral MicroVMs isolate confidential intellectual property from both the host OS and external networks.</div>
        </div>
        <div class="quiz-q" id="q-phd3">
            <div class="quiz-q-text">3. When a formal model checker disproves a hardware assertion, what artifact does it produce for the agent to analyze?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd3', 0)">A) A cycle-accurate Counter-Example Waveform Trace illustrating the exact illegal state transition</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 1)">B) A blank screen</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 2)">C) A receipt for a new chip</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 3)">D) A compiler warning sound</button>
            </div>
            <div class="quiz-explanation" id="exp-phd3">Correct! SMT solvers emit a concrete counter-example state trajectory (SAT witness) pinpointing exactly why the property was violated.</div>
        </div>
    </div>

        <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(7)">Continue to Level 7 &rarr;</button>
    </div>

<!-- Certificate 6 -->
    <div class="cert-banner">
        <h4>Doctor of Philosophy (PhD) in Formal Autonomous Systems & Verification</h4>
        <p>Highest academic qualification in neuro-symbolic SMT verification, hardware microVM security, and bounded model checking.</p>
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
                <h2>Level 7: Autonomous Chip Foundry OS & Enterprise Governance</h2>
                <div class="subtitle">Industry Principal Architect &bull; Full Tape-Out Automation, HITL Gating & Economic ROI</div>
            </div>
        </div>
    </div>

    <!-- Module 7.1 -->
    <div class="module-card">
        <span class="module-badge">Module 7.1</span>
        <h3>The Autonomous Tape-Out Pipeline &mdash; Spec to GDSII</h3>
        <p>In traditional semiconductor firms, bringing a complex ASIC from concept to tape-out requires <strong>18 to 24 months</strong>, an army of 150 specialized physical design engineers, and upwards of <strong>$80 Million in engineering payroll</strong>. The vision of the <strong>Autonomous Chip Foundry OS</strong> is collapsing this cycle to <strong>under 3 weeks</strong>.</p>
        <p>The automated pipeline coordinates six unified stages:</p>
        <ol>
            <li><strong>Spec Ingestion:</strong> Natural language architectural prompts parsed into formal IP block diagrams.</li>
            <li><strong>Autonomous RTL Synthesis:</strong> Multi-agent swarms synthesize Verilog, generate assertions, and verify unit blocks.</li>
            <li><strong>Automated Physical P&R:</strong> Placement, clock tree synthesis (CTS), and global routing executed via scripted EDA engines.</li>
            <li><strong>Signoff Convergence:</strong> Autonomous DRC, LVS (Layout vs Schematic), and STA static timing closure.</li>
            <li><strong>GDSII Stream Generation:</strong> Final binary stream generation submitted directly to the foundry MPW shuttle!</li>
        </ol>
    </div>

    <!-- Module 7.2 -->
    <div class="module-card">
        <span class="module-badge">Module 7.2</span>
        <h3>Human-in-the-Loop (HITL) Safety Gates & Liability Risk</h3>
        <p>A single mistake in a tape-out mask set cannot be patched with a software update over the air. A defect means a $15 Million mask set is destroyed and the project loses 6 months of foundry queue priority. Therefore, full autonomy without governance is catastrophic.</p>
        <p>Enterprise Foundry OS platforms enforce <strong>Human-in-the-Loop (HITL) Policy Gates</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Tape-Out Authorization Invariant</div>
            $$\text{Authorize TapeOut} \iff \Big(\text{STA Slack} \ge 0\Big) \land \Big(\text{DRC Violations} = 0\Big) \land \Big(\text{Formal Proof} = \text{UNSAT}\Big) \land \Big(\text{Principal Architect Signoff}\Big)$$
        </div>
        <p>Critical threshold gates (e.g. pad frame I/O assignments, power grid IR drop limits, clock tree root buffers) mandate cryptographic dual-signature signoff from human Principal Fellows!</p>
    </div>

    <!-- Module 7.3 -->
    <div class="module-card">
        <span class="module-badge">Module 7.3</span>
        <h3>Enterprise Foundry OS Economics & Engineering ROI</h3>
        <p>Chief Technology Officers and venture capitalists evaluate autonomous engineering platforms on unit economics: <strong>Return on Investment (ROI)</strong> and <strong>Time-to-Market Advantage</strong>.</p>
        <div class="formula-box">
            <div class="formula-desc">Autonomous Silicon ROI Hurdle Equation</div>
            $$\text{ROI} = \frac{\Big(\text{Traditional NRE Payroll} - \text{Agent Token Compute Cost}\Big) + \Delta \text{First-to-Market Revenue}}{\text{Agent Platform License Cost}} > 6.5\times$$
        </div>
        <p>Collapsing engineering cycles from 18 months to 3 weeks allows startups to beat competitors to market, capturing the highest-margin early customer adoption window!</p>
    </div>

    <!-- Interactive Lab 7 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128188; Lab 7: Autonomous Tape-Out Economics & HITL Risk Matrix</span>
            </div>
            <span class="lab-badge">Fellow Executive Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Chip Design Complexity:</span> <span id="proComplexVal">AI Edge Accelerator ASIC (250M Transistors)</span></label>
                    <select id="proComplex" onchange="updateProLab()">
                        <option value="15">Microcontroller SoC (15M Transistors - $12M NRE)</option>
                        <option value="35" selected>AI Edge Accelerator ASIC (250M Transistors - $35M NRE)</option>
                        <option value="90">Hyperscale Datacenter NPU (1.5B Transistors - $90M NRE)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Agentic Automation Level:</span> <span id="proAutoVal">80</span>% automated</label>
                    <input type="range" id="proAuto" min="30" max="95" step="5" value="80" oninput="updateProLab()">
                </div>
                <div class="control-group">
                    <label><span>Human-in-the-Loop Review Gating:</span> <span id="proGateVal">Mandatory Dual-Architect Signoff</span></label>
                    <select id="proGate" onchange="updateProLab()">
                        <option value="minimal">Minimal Gating (Fastest / Higher Mask Risk)</option>
                        <option value="standard" selected>Mandatory Dual-Architect Signoff (Optimal)</option>
                        <option value="exhaustive">Exhaustive Multi-Tier Review (Safest / Slower)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Engineering Schedule Reduction:</span>
                    <span class="metric-val" id="proSchedule">18 Months &rarr; 3.6 Months &#9889;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Net NRE Payroll Savings:</span>
                    <span class="metric-val" id="proSavings">$28.0 Million (80%)</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Foundry Mask Risk Profile:</span>
                    <span class="metric-val" id="proRisk">Near-Zero Risk (0.01%) &#128737;&#65039;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 7 -->
    <div class="quiz-card">
        <h3>&#129504; Level 7 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-pro1">
            <div class="quiz-q-text">1. What is the catastrophic consequence of allowing an autonomous agent to tape out a physical silicon mask set without Human-in-the-Loop (HITL) signoff?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro1', 0)">A) A single undetected layout bug destroys an unpatchable $15M+ photolithographic mask set and causes 6+ months of foundry schedule loss</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 1)">B) The wafer turns into plastic</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 2)">C) The computer case gets dusty</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 3)">D) The internet bill goes up</button>
            </div>
            <div class="quiz-explanation" id="exp-pro1">Correct! Physical silicon cannot be hot-patched after wafer fabrication. Mask creation requires strict human signoff to mitigate catastrophic financial loss.</div>
        </div>
        <div class="quiz-q" id="q-pro2">
            <div class="quiz-q-text">2. How does an autonomous chip design agent platform achieve over 5x schedule reduction compared to traditional engineering teams?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro2', 0)">A) By running hundreds of parallel synthesis, linting, and DRC closure loops 24/7 with zero human latency between iterations</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 1)">B) By skipping all testing</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 2)">C) By using cheaper silicon</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 3)">D) By printing chips on standard paper printers</button>
            </div>
            <div class="quiz-explanation" id="exp-pro2">Correct! Parallel agent swarms execute continuous synthesis, automated bug remediation, and layout closure non-stop, eliminating weeks of human communication bottlenecks.</div>
        </div>
        <div class="quiz-q" id="q-pro3">
            <div class="quiz-q-text">3. What metric represents the return on investment (ROI) of deploying an autonomous chip foundry OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro3', 0)">A) The ratio of total engineering NRE savings plus accelerated first-to-market commercial revenue over platform licensing costs</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 1)">B) The weight of the final chip</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 2)">C) The number of transistors divided by two</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 3)">D) The temperature of the room</button>
            </div>
            <div class="quiz-explanation" id="exp-pro3">Correct! ROI factors in tens of millions of dollars saved in design payroll alongside the massive revenue premium of beating competitors to market.</div>
        </div>
    </div>

    <!-- Distinguished Fellow Badge Wrap -->
    <div class="fellow-badge-wrap">
        <div class="fellow-gold-seal">&#129302;</div>
        <h3 style="font-size:1.8rem;color:#ffffff;margin-bottom:10px;">Distinguished Autonomous Agent Systems Fellow</h3>
        <p style="color:#d4d4d4;max-width:700px;margin:0 auto 24px;">Conferred upon elite architects demonstrating mastery of autonomous silicon engineering: multi-agent EDA swarms, closed-loop DRC convergence, formal SMT verification, and multi-million dollar tape-out governance.</p>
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
            <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Autonomous Hardware Agent Engineering</div>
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
                    <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AGT-83719402-VERIFIED</div>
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
                <a href="/applications.php">LLM Applications</a>
                <a href="/agentplatform.php" style="color: #76b900; font-weight: 700;">Agent Platform</a>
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
    var task = document.getElementById('elemTask').value;
    var tool = document.getElementById('elemTool').value;
    var retry = parseInt(document.getElementById('elemRetry').value, 10);
    
    document.getElementById('elemRetryVal').innerText = retry;
    
    var match = false;
    if (task === 'adder' && tool === 'compiler') match = true;
    if (task === 'temp' && tool === 'sensor') match = true;
    if (task === 'timing' && tool === 'timer') match = true;
    
    if (match) {
        document.getElementById('elemToolMatch').innerText = "Perfect Match \u2705";
        document.getElementById('elemSteps').innerText = "1 to 2 Steps";
        document.getElementById('elemOutcome').innerText = "Task Successfully Verified! \uD83C\uDF89";
    } else {
        document.getElementById('elemToolMatch').innerText = "Mismatched Tool \u26A0\uFE0F";
        document.getElementById('elemSteps').innerText = (retry > 2 ? (retry - 1) : retry) + " Retries Required";
        document.getElementById('elemOutcome').innerText = retry >= 3 ? "Self-Corrected via Fallback \u2705" : "Task Stalled \u274C";
    }
}

// Lab 2: Level 2
function updateMidLab() {
    var tasks = parseInt(document.getElementById('midTasks').value, 10);
    var iters = parseInt(document.getElementById('midIters').value, 10);
    var toolTok = parseInt(document.getElementById('midOutput').value, 10);
    
    document.getElementById('midTasksVal').innerText = tasks;
    document.getElementById('midItersVal').innerText = iters;
    
    var totalSteps = tasks * iters;
    // Each step: 250 prompt tokens + 150 thought tokens + toolTok observation tokens
    var tokens = totalSteps * (400 + toolTok);
    
    document.getElementById('midTotalSteps').innerText = totalSteps + " Iterations";
    document.getElementById('midContextTokens').innerText = tokens.toLocaleString() + " Tokens";
    
    var status = "Fits Comfortably in 32k \u2705";
    if (tokens > 32000) status = "Exceeds 32k! Needs Compaction \u26A0\uFE0F";
    if (tokens > 64000) status = "High Memory Pressure (128k required) \uD83D\uDD34";
    document.getElementById('midStatus').innerText = status;
}

// Lab 3: Level 3
function updateHighLab() {
    var p = parseFloat(document.getElementById('highRate').value) / 100.0;
    var k = parseInt(document.getElementById('highRetry').value, 10);
    var sec = document.getElementById('highSec').value;
    
    document.getElementById('highRateVal').innerText = Math.round(p * 100);
    document.getElementById('highRetryVal').innerText = k;
    
    var failProb = Math.pow(1.0 - p, k);
    var succProb = (1.0 - failProb) * 100.0;
    var expIters = Math.min(k, (1.0 / p)).toFixed(2);
    
    document.getElementById('highProb').innerText = succProb.toFixed(1) + "% \u2705";
    document.getElementById('highExpIters').innerText = expIters + " Attempts";
    
    var status = "Fully Protected \uD83D\uDEE1\uFE0F";
    if (sec === 'raw') status = "Critical Vulnerability! \uD83D\uDEA8";
    if (sec === 'microvm') status = "Military Grade Enclave \uD83D\uDD10";
    document.getElementById('highStatus').innerText = status;
}

// Lab 4: College BS
function updateColLab() {
    var complex = parseInt(document.getElementById('colComplex').value, 10);
    var err = parseInt(document.getElementById('colErr').value, 10);
    var fixRate = parseFloat(document.getElementById('colModel').value);
    
    document.getElementById('colErrVal').innerText = err;
    
    var iters = Math.ceil(Math.log(0.01) / Math.log(1.0 - fixRate));
    iters = Math.max(1, Math.min(6, Math.round(iters * (complex / 25.0))));
    var wallClock = (iters * (complex * 0.08)).toFixed(1);
    
    document.getElementById('colIters').innerText = iters + (iters === 1 ? " Iteration" : " Iterations");
    document.getElementById('colTime').innerText = wallClock + " Seconds";
    document.getElementById('colSignoff').innerText = "DRC Clean & Verified \u2705";
}

// Lab 5: Master's MS
function updateMasLab() {
    var n = parseInt(document.getElementById('masSwarm').value, 10);
    var topo = document.getElementById('masTopo').value;
    var mods = parseInt(document.getElementById('masModules').value, 10);
    
    document.getElementById('masSwarmVal').innerText = n;
    document.getElementById('masModulesVal').innerText = mods;
    
    var speedup = Math.min(n * 0.85, 1.0 + (n * 0.65)).toFixed(1);
    var overhead = 8.0;
    if (topo === 'mesh') overhead = Math.min(65.0, (n * n * 0.4)).toFixed(1);
    if (topo === 'hierarchical') overhead = (n * 1.8).toFixed(1);
    if (topo === 'dag') overhead = (n * 1.1).toFixed(1);
    
    document.getElementById('masSpeedup').innerText = speedup + "x vs Single Agent";
    document.getElementById('masOverhead').innerText = overhead + "%" + (overhead < 20 ? " (Efficient) \u2705" : " (High Chatter) \u26A0\uFE0F");
    document.getElementById('masDeadlock').innerText = topo === 'mesh' ? "4.2% (Mesh Risk) \u26A0\uFE0F" : "0.0% (DAG Verified) \uD83D\uDD12";
}

// Lab 6: PhD
function updatePhdLab() {
    var bits = parseInt(document.getElementById('phdBits').value, 10);
    var depth = parseInt(document.getElementById('phdDepth').value, 10);
    
    document.getElementById('phdBitsVal').innerText = bits;
    document.getElementById('phdDepthVal').innerText = depth;
    
    var stateExp = Math.round(bits * Math.log10(2));
    var stateStr = "2^" + bits + " (~10^" + stateExp + " States)";
    if (bits <= 32) stateStr = (Math.pow(2, bits) / 1000000000.0).toFixed(2) + " \u00D7 10^9 States";
    
    document.getElementById('phdStates').innerText = stateStr;
    document.getElementById('phdCoverage').innerText = "100.0% UNSAT (Verified) \u2705";
    document.getElementById('phdSecurity').innerText = "Hardware Encrypted Enclave \uD83D\uDD10";
}

// Lab 7: Industry Pro
function updateProLab() {
    var baseNre = parseFloat(document.getElementById('proComplex').value);
    var autoPct = parseFloat(document.getElementById('proAuto').value);
    var gate = document.getElementById('proGate').value;
    
    document.getElementById('proAutoVal').innerText = autoPct;
    
    var savings = baseNre * (autoPct / 100.0);
    var schedOrig = 18.0;
    var schedNew = (schedOrig * (1.0 - (autoPct / 100.0) * 0.8)).toFixed(1);
    
    document.getElementById('proSchedule').innerText = "18 Months \u2192 " + schedNew + " Months \u26A1";
    document.getElementById('proSavings').innerText = "$" + savings.toFixed(1) + " Million (" + autoPct + "%)";
    
    var risk = "Near-Zero Risk (0.01%) \uD83D\uDEE1\uFE0F";
    if (gate === 'minimal') risk = "Elevated Risk (3.5% Respin) \u26A0\uFE0F";
    if (gate === 'exhaustive') risk = "Zero Risk (Formal Verified) \uD83D\uDD12";
    document.getElementById('proRisk').innerText = risk;
}

// Interactive Quizzes
var quizAnswers = {
    elem1: 0, elem2: 1, elem3: 0,
    mid1: 0, mid2: 0, mid3: 0,
    high1: 0, high2: 0, high3: 1,
    col1: 0, col2: 0, col3: 0,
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
    1: { title: "Junior Autonomous Agent Apprentice", sub: "Level 1 Certificate", desc: "For mastering agent tool-calling loops, self-correction principles, and collaborative robot teams." },
    2: { title: "Certified ReAct & Workflow Practitioner", sub: "Level 2 Certificate", desc: "For demonstrated proficiency in task decomposition, ReAct execution traces, and vector database memory." },
    3: { title: "Advanced Tool Harness Specialist", sub: "Level 3 Advanced Certificate", desc: "For excellence in JSON-RPC function protocols, container sandboxing, and retry probability mathematics." },
    4: { title: "Bachelor of Science in Autonomous Silicon Engineering", sub: "College Undergraduate Degree", desc: "For foundational expertise in synthesizable Verilog generation, Verilator testing, and closed-loop DRC convergence." },
    5: { title: "Master of Science in Multi-Agent Systems", sub: "Graduate Degree", desc: "For advanced competency in hierarchical swarms, DAG topological scheduling, and multi-objective Pareto consensus." },
    6: { title: "Doctor of Philosophy (PhD) in Formal Autonomous Systems", sub: "Doctoral Research Credential", desc: "For frontier research in neuro-symbolic SMT verification (Z3), hardware-encrypted MicroVMs, and bounded model checking." },
    7: { title: "Distinguished Autonomous Agent Systems Fellow", sub: "Principal Fellow Credential", desc: "Conferred for executive mastery of full tape-out pipeline automation, human-in-the-loop safety gating, and multi-million dollar foundry ROI." }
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
    document.getElementById('certHash').innerText = "CFS-AGT-L" + lvl + "-" + Math.floor(10000000 + Math.random() * 90000000) + "-VERIFIED";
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
