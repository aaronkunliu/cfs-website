<?php
// CFS Semiconductor Infrastructure
// Standalone masterclasses from Level 1 to Level 7, up to Hyperscale Infrastructure Architects.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Semiconductor Infrastructure | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Semiconductor Infrastructure: comprehensive masterclasses & interactive systems labs from Level 1 to Level 7 and hyperscale datacenter & megafab infrastructure architects. Cleanrooms, UPW, specialty gas loops, PDN, 48V-to-1V VRMs, direct liquid cooling, optical interconnects, and gigawatt AI clusters.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/infrastructure.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Semiconductor Infrastructure | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering semiconductor fab facilities and hyperscale AI datacenter infrastructure from Level 1 to Level 7 and gigawatt campus engineering.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/infrastructure.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="if(typeof renderMath==='function')    renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            if (typeof renderMath === 'function') renderMath();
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
        .cta-header-btn {
            background: #76b900; color: #061814 !important; font-weight: 700 !important;
            padding: 7px 14px; border-radius: 6px; transition: background 0.15s;
        }
        .cta-header-btn:hover { background: #0d8a6b; color: #fff !important; }

        /* Hero Container */
        .hero {
            max-width: 1240px; margin: 0 auto;
            padding: 3rem 1.5rem 2rem; text-align: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #0d2920; border: 1px solid #14532d; color: #76b900;
            font-size: 0.82rem; font-weight: 750; text-transform: uppercase;
            letter-spacing: 0.06em; padding: 4px 12px; border-radius: 20px;
            margin-bottom: 1.25rem;
        }
        .hero h1 {
            font-size: clamp(2rem, 4.5vw, 3.2rem);
            font-weight: 850; color: #fff; line-height: 1.15;
            margin-bottom: 1rem; letter-spacing: -0.02em;
        }
        .hero-desc {
            max-width: 820px; margin: 0 auto 2rem;
            color: #a3a3a3; font-size: 1.1rem; line-height: 1.6;
        }

        /* Metrics row */
        .hero-metrics {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
            max-width: 900px; margin: 0 auto 2.5rem;
        }
        .metric-card {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 10px; padding: 1rem; text-align: center;
        }
        .metric-num { font-size: 1.7rem; font-weight: 800; color: #76b900; line-height: 1; margin-bottom: 4px; }
        .metric-lbl { font-size: 0.76rem; color: #a3a3a3; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; }

        /* Level Navigation Tabs */
        .levels-nav-wrap {
            position: sticky; top: 61px; z-index: 900;
            background: rgba(0,0,0, 0.95); backdrop-filter: blur(8px);
            border-bottom: 1px solid #2a2a2a; padding: 10px 1rem;
        }
        .levels-nav {
            max-width: 1240px; margin: 0 auto;
            display: flex; flex-wrap: wrap; gap: 8px;
            justify-content: center; align-items: center;
        }
        .level-tab-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: #0e1622; border: 1px solid #1e2e40; color: #d4d4d4;
            padding: 8px 13px; border-radius: 8px; font-size: 0.82rem; font-weight: 650;
            cursor: pointer; white-space: nowrap; transition: all 0.15s ease;
            flex: 0 1 auto;
        }
        .level-tab-btn:hover { background: #162436; color: #fff; border-color: #38bdf8; }
        .level-tab-btn.active {
            background: #0d2920; border-color: #76b900; color: #8fd400;
            box-shadow: 0 0 15px rgba(118,185,0, 0.25);
        }
        @media (max-width: 640px) {
            .levels-nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
            .level-tab-btn {
                width: 100%;
                font-size: 0.76rem;
                padding: 7px 6px;
            }
        }

        /* Main Course Container */
        .course-container {
            max-width: 1240px; margin: 2rem auto;
            padding: 0 1.5rem 4rem;
        }
        .level-section {
            display: none;
            animation: levelFade 0.25s ease;
        }
        .level-section.active { display: block; }
        @keyframes levelFade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Level Header Card */
        .level-hero-card {
            background: linear-gradient(135deg, #0e1926 0%, #111111 100%);
            border: 1px solid #2a2a2a; border-radius: 12px;
            padding: 2rem; margin-bottom: 2rem;
            position: relative; overflow: hidden;
        }
        .level-badge-tag {
            display: inline-block; font-size: 0.74rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.06em;
            color: #76b900; background: #0f2d24; border: 1px solid #14532d;
            padding: 3px 10px; border-radius: 4px; margin-bottom: 0.75rem;
        }
        .level-title { font-size: 2rem; font-weight: 850; color: #fff; margin-bottom: 0.5rem; }
        .level-subtitle { color: #a3a3a3; font-size: 1.05rem; line-height: 1.6; }
        .level-meta-tags { display: flex; gap: 12px; margin-top: 1rem; flex-wrap: wrap; }
        .meta-tag {
            font-size: 0.76rem; background: #162436; border: 1px solid #1e3851;
            color: #38bdf8; padding: 2px 8px; border-radius: 4px; font-weight: 600;
        }

        /* Grid Layout for Level Content */
        .level-grid {
            display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2rem;
            align-items: start; margin-bottom: 3rem;
        }
        @media (max-width: 960px) {
            .level-grid { grid-template-columns: 1fr; }
            .hero-metrics { grid-template-columns: repeat(2, 1fr); }
        }

        /* Lecture Content */
        .lecture-card {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 12px; padding: 1.75rem;
        }
        .lecture-card h3 { font-size: 1.3rem; color: #38bdf8; margin: 1.5rem 0 0.75rem; font-weight: 750; }
        .lecture-card h3:first-child { margin-top: 0; }
        .lecture-card p { color: #d4d4d4; font-size: 0.95rem; margin-bottom: 1rem; line-height: 1.68; }
        .lecture-card ul { margin-left: 1.5rem; margin-bottom: 1rem; color: #d4d4d4; font-size: 0.94rem; }
        .lecture-card li { margin-bottom: 0.45rem; line-height: 1.6; }

        .callout-box {
            background: rgba(118,185,0, 0.08); border-left: 4px solid #76b900;
            padding: 12px 16px; border-radius: 0 8px 8px 0; margin: 1.25rem 0;
            font-size: 0.9rem; color: #e6e6e6;
        }
        .callout-box strong { color: #8fd400; }

        .formula-box {
            background: #000000; border: 1px solid #2a2a2a;
            border-radius: 8px; padding: 1rem; margin: 1.25rem 0;
            text-align: center; font-size: 1.05rem; overflow-x: auto;
        }

        /* Interactive Simulator / Lab Card */
        .lab-card {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            position: sticky; top: 135px;
        }
        .lab-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid #2a2a2a;
        }
        .lab-title { font-size: 1.15rem; font-weight: 750; color: #fafafa; display: flex; align-items: center; gap: 8px; }
        .lab-badge {
            background: rgba(118,185,0, 0.15); color: #76b900;
            font-size: 0.72rem; font-weight: 750; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;
        }
        .lab-ctrl-group { margin-bottom: 1.15rem; }
        .lab-ctrl-group label {
            display: flex; justify-content: space-between; font-size: 0.85rem;
            color: #a3a3a3; font-weight: 600; margin-bottom: 6px;
        }
        .lab-ctrl-group input[type="range"] {
            width: 100%; -webkit-appearance: none; appearance: none;
            height: 6px; border-radius: 3px; background: #2a2a2a; outline: none;
        }
        .lab-ctrl-group input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none; appearance: none; width: 16px; height: 16px;
            border-radius: 50%; background: #76b900; cursor: pointer; border: 2px solid #000000;
        }
        .lab-ctrl-group select {
            width: 100%; background: #000000; border: 1px solid #1e2e40;
            color: #f2f2f2; padding: 8px 10px; border-radius: 6px; font-size: 0.88rem; outline: none;
        }
        .lab-display {
            background: #000000; border: 1px solid #2a2a2a; border-radius: 8px;
            padding: 1rem; margin-top: 1rem;
        }
        .lab-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0; font-size: 0.88rem; border-bottom: 1px solid #141f2d;
        }
        .lab-row:last-child { border-bottom: none; }
        .lab-row span:first-child { color: #a3a3a3; }
        .lab-row span:last-child { font-weight: 750; color: #8fd400; }

        /* Multiple Choice Quiz Section */
        .quiz-section {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 12px; padding: 2rem; margin-top: 2rem;
        }
        .quiz-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
        }
        .quiz-title { font-size: 1.35rem; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 10px; }
        .quiz-score-badge {
            background: #162436; border: 1px solid #1e3851; color: #38bdf8;
            font-size: 0.85rem; font-weight: 750; padding: 4px 12px; border-radius: 20px;
        }

        .question-block {
            background: #000000; border: 1px solid #2a2a2a;
            border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem;
        }
        .question-text {
            font-size: 0.98rem; font-weight: 700; color: #fafafa; margin-bottom: 1rem; line-height: 1.5;
        }
        .options-grid {
            display: grid; grid-template-columns: 1fr; gap: 8px;
        }
        .option-btn {
            background: #0f0f0f; border: 1px solid #2a2a2a; color: #d4d4d4;
            padding: 10px 14px; border-radius: 8px; font-size: 0.9rem; text-align: left;
            cursor: pointer; transition: all 0.15s ease; display: flex; align-items: center; gap: 10px;
        }
        .option-btn:hover:not(:disabled) { background: #141f2d; border-color: #38bdf8; color: #fff; }
        .option-btn.correct {
            background: rgba(118,185,0, 0.2) !important;
            border-color: #76b900 !important; color: #8fd400 !important; font-weight: 700;
        }
        .option-btn.incorrect {
            background: rgba(239, 68, 68, 0.2) !important;
            border-color: #ef4444 !important; color: #f87171 !important;
        }
        .option-btn:disabled { cursor: default; }

        .explanation-box {
            display: none; margin-top: 10px; padding: 10px 14px; border-radius: 6px;
            font-size: 0.86rem; line-height: 1.5;
        }
        .explanation-box.show { display: block; }
        .explanation-box.correct { background: #0d2920; border: 1px solid #14532d; color: #8fd400; }
        .explanation-box.incorrect { background: #2a1215; border: 1px solid #7f1d1d; color: #fca5a5; }

        /* Certificate Card */
        .cert-card {
            background: #0f0f0f; border: 1px solid #2a2a2a; border-radius: 12px;
            padding: 1.75rem; text-align: center; margin-top: 2rem;
        }
        .cert-title { font-size: 1.35rem; font-weight: 800; color: #8fd400; margin-bottom: 0.5rem; }
        .cert-desc { color: #d4d4d4; font-size: 0.95rem; max-width: 600px; margin: 0 auto 1.25rem; }
        .cert-form { display: flex; gap: 10px; max-width: 480px; margin: 0 auto 18px; justify-content: center; flex-wrap: wrap; }
        .cert-input {
            flex: 1; background: #000000; border: 1px solid #3a3a3a;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
        .cert-btn {
            background: #76b900; border: none; color: #061814; font-weight: 750;
            padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: background 0.15s;
        }
        .cert-btn:hover { background: #0d8a6b; color: #fff; }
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
        .quiz-btn-submit {
            background: #76b900; color: #071914; font-weight: 750; border: none;
            padding: 8px 18px; border-radius: 6px; cursor: pointer; font-size: 0.88rem;
            transition: background 0.15s; margin-left: 8px;
        }
        .quiz-btn-submit:hover { background: #0d8a6b; color: #fff; }
        .cert-box {
            display: none; background: #000000; border: 2px solid #76b900; border-radius: 12px;
            padding: 2rem; margin-top: 1.5rem; text-align: center;
        }
        .cert-box.show { display: block; animation: levelFade 0.3s ease; }
        .cert-box-title { font-size: 1.5rem; font-weight: 850; color: #fff; margin-bottom: 0.4rem; letter-spacing: 0.04em; }
        .cert-box-sub { font-size: 0.9rem; color: #76b900; text-transform: uppercase; font-weight: 700; margin-bottom: 1.25rem; }
        .cert-box-body { font-size: 1rem; color: #d4d4d4; margin-bottom: 1.5rem; line-height: 1.6; }
        .cert-box-meta {
            display: flex; justify-content: space-around; border-top: 1px solid #2a2a2a;
            padding-top: 1rem; font-size: 0.82rem; color: #8a8a8a; flex-wrap: wrap; gap: 10px;
        }

        /* Mastery Badge Box at L7 */
        .mastery-badge-box {
            display: block; text-align: center; padding: 2rem;
            background: linear-gradient(135deg, #0d2920 0%, #071914 100%);
            border: 2px solid #76b900; border-radius: 12px; margin-top: 2rem;
        }
        .mastery-badge-box.show { display: block; animation: levelFade 0.3s ease; }
        .badge-icon { font-size: 2.8rem; margin-bottom: 0.5rem; }
        .badge-title { font-size: 1.4rem; font-weight: 850; color: #8fd400; margin-bottom: 0.5rem; }
        .badge-sub { color: #d4d4d4; font-size: 0.95rem; max-width: 650px; margin: 0 auto 1.25rem; line-height: 1.55; }

        /* Footer */
        .footer {
            background: #05080c; border-top: 1px solid #2a2a2a;
            padding: 3rem 1.5rem; text-align: center; color: #8a8a8a; font-size: 0.88rem;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }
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
    <a href="/" class="header-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
            <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
            <line x1="6" y1="6" x2="6.01" y2="6"></line>
            <line x1="6" y1="18" x2="6.01" y2="18"></line>
        </svg>
        <span>CFS Infrastructure</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php" style="color:#76b900;font-weight:700;">Infrastructure Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/interconnect.php">Interconnect</a>
        <a href="/cooling.php">Cooling</a>
        <a href="/request-assessment/" class="cta-header-btn">Request Assessment</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#128421;&#65039; Datacenter &amp; Fab Facilities Infrastructure Education</div>
    <h1>Semiconductor Infrastructure</h1>
    <p class="hero-desc">
        Comprehensive masterclasses and interactive systems simulators spanning cleanroom air filtration, ultra-pure water (UPW), specialty process gas delivery, multiphase power delivery networks (PDN), direct-to-chip liquid cooling, co-packaged optics (CPO), and gigawatt AI supercomputing clusters.
    </p>

    <div class="hero-metrics">
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Academic Levels</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Curriculum Modules</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Interactive Systems Labs</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Assessments &amp; Certs</div>
        </div>
    </div>
</section>

<!-- Level Navigation Tabs -->
<div class="levels-nav-wrap">
    <nav class="levels-nav" aria-label="Course Academic Levels">
        <button class="level-tab-btn active" onclick="switchLevel('elem')">&#127922; L1: Level 1</button>
        <button class="level-tab-btn" onclick="switchLevel('middle')">&#127979; L2: Level 2</button>
        <button class="level-tab-btn" onclick="switchLevel('high')">&#128208; L3: Level 3</button>
        <button class="level-tab-btn" onclick="switchLevel('college')">&#127891; L4</button>
        <button class="level-tab-btn" onclick="switchLevel('master')">&#128300; L5</button>
        <button class="level-tab-btn" onclick="switchLevel('phd')">&#129514; L6</button>
        <button class="level-tab-btn" onclick="switchLevel('pro')">&#127981; L7</button>
    </nav>
</div>

<!-- Main Course Container -->
<main class="course-container">

    <!-- ========================================================================= -->
    <!-- LEVEL 1: LEVEL 1                                   -->
    <!-- ========================================================================= -->
    <section class="level-section active" id="level-elem">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 1</span>
            <h2 class="level-title">The Mega-Power &amp; Clean City for Chips</h2>
            <p class="level-subtitle">Discover the secret world of ultra-clean air castles, rivers of super-pure water, and gigantic cooling radiators that protect billions of microscopic transistors.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 40 Mins</span>
                <span class="meta-tag">&#128293; Beginner Friendly</span>
                <span class="meta-tag">Air Filters</span>
                <span class="meta-tag">Pure Water</span>
                <span class="meta-tag">Cooling Radiators</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 1.1: The Microscopic Castle &mdash; Cleanrooms &amp; Dust Busters</h3>
                <p>Imagine a tiny city where millions of electronic cars drive along copper streets that are <strong>1,000 times narrower than a single human hair</strong>. If just one speck of ordinary dust or pollen floating in room air lands on that street, it looks like a gigantic mountain falling from the sky!</p>
                <p>Because dust breaks microchips, chip factories build sealed rooms called <strong>cleanrooms</strong>. Special fan machines blow air through super-tight filters called <strong>ULPA filters</strong> (Ultra-Low Penetration Air). These filters catch particles that are so tiny you can't even see them with your eyes!</p>
                <div class="callout-box">
                    <strong>Fun Fact:</strong> The air inside an advanced semiconductor cleanroom is over <strong>10,000 times cleaner</strong> than the air inside a hospital operating room!
                </div>

                <h3>Module 1.2: Rivers of Ultra-Pure Water &amp; Electric Highways</h3>
                <p>Have you ever drank tap water? Tap water contains healthy minerals like calcium and salt. But for microchips, those minerals are like sticky mud that can cause short circuits!</p>
                <p>Engineers build giant water filtration plants that clean the water over and over again until it becomes <strong>Ultra-Pure Water (UPW)</strong>. This water is so pure that it cannot even carry electricity! Millions of gallons of UPW wash each wafer to wipe away microscopic dust.</p>
                <p>At the same time, gigantic copper electric cables deliver electricity like high-speed highways from the city power grid into the datacenter to power thousands of computers.</p>

                <h3>Module 1.3: Giant Cooling Fans &amp; Cold Water Radiators</h3>
                <p>When billions of microscopic transistors switch on and off billions of times every single second, the electricity moving through them creates intense heat &mdash; just like how your hands get hot when you rub them together fast!</p>
                <p>If a chip gets too hot, it slows down or melts. To protect it, engineers use:</p>
                <ul>
                    <li><strong>Heat Sinks:</strong> Blocks of copper or aluminum with dozens of thin metal fins that catch the chip's heat.</li>
                    <li><strong>Cooling Fans:</strong> High-speed fans that blow cool air across the metal fins to push heat away.</li>
                    <li><strong>Liquid Radiators:</strong> Pipes that pump ice-cold liquid directly over the chip's surface, just like the radiator in a sports car!</li>
                </ul>
            </div>

            <!-- Lab 1 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#127788;&#65039; Clean Air &amp; Chip Radiator Lab</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Fan Airflow Speed: <span id="elemFanVal">500 CFM</span></label>
                    <input type="range" id="elemFanSlider" min="100" max="1000" step="50" value="500" oninput="updateElemLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>ULPA Filter Stages: <span id="elemFilterVal">3 Layers</span></label>
                    <input type="range" id="elemFilterSlider" min="1" max="4" step="1" value="3" oninput="updateElemLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Chip Heat Output: <span id="elemHeatVal">250 W</span></label>
                    <input type="range" id="elemHeatSlider" min="50" max="600" step="25" value="250" oninput="updateElemLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Cooling Method:</label>
                    <select id="elemCoolSelect" onchange="updateElemLab()">
                        <option value="air">Air Fan Cooling</option>
                        <option value="liquid" selected>Direct Liquid Cooling Jacket</option>
                    </select>
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Dust Removal Efficiency:</span>
                        <span id="elemDustEfficiency">99.999 %</span>
                    </div>
                    <div class="lab-row">
                        <span>Airborne Dust Particles/m&sup3;:</span>
                        <span id="elemDustCount">12 particles</span>
                    </div>
                    <div class="lab-row">
                        <span>Chip Temperature:</span>
                        <span id="elemChipTemp">42 &deg;C</span>
                    </div>
                    <div class="lab-row">
                        <span>Status &amp; Health:</span>
                        <span id="elemHealthStatus" style="color:#8fd400;">Frosty &amp; Clean</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 1 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 1 Knowledge Check</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="elem1">
                <div class="question-text">1. Why must semiconductor cleanrooms remove dust particles from the air?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">A) Dust makes the chip factory smell like old books.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">B) A single dust particle is larger than microchip wires and causes short circuits.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">C) Dust makes cleanroom floors too slippery to walk on.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 3, false)">D) Microchips only function inside complete darkness.</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="question-block" data-q="elem2">
                <div class="question-text">2. What makes Ultra-Pure Water (UPW) different from regular drinking tap water?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">A) It is mixed with sparkling bubbles to clean faster.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, false)">B) It has sugar dissolved in it to lubricate the silicon.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, true)">C) All dissolved minerals and particles are stripped out so it cannot conduct electricity.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 3, false)">D) It is frozen into dry ice blocks before touching the wafer.</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="question-block" data-q="elem3">
                <div class="question-text">3. Why does cold liquid cooling remove heat faster than an air fan?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, false)">A) Water glows under bright light, reflecting the heat back.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, true)">B) Water absorbs thousands of times more heat energy per volume than air.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">C) Air fans make too much noise for electricity to travel.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 3, false)">D) Water freezes the silicon into solid ice immediately.</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('middle')">Advance to Level 2 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 1 Certification: Junior Infrastructure Explorer</div>
                <p class="cert-desc">Pass the quiz with 2 or more correct answers to claim your official CFS Junior Infrastructure Explorer Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(1)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 2: LEVEL 2                                      -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-middle">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 2</span>
            <h2 class="level-title">Cleanrooms, Power Grids &amp; High-Speed Data Pipes</h2>
            <p class="level-subtitle">Explore cleanroom ISO classifications, the journey of electricity from 13.8kV substations down to 1V silicon, and how light beams in glass fibers carry terabits per second.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 50 Mins</span>
                <span class="meta-tag">&#128293; Intermediate Concepts</span>
                <span class="meta-tag">ISO 14644-1</span>
                <span class="meta-tag">48V DC Busbars</span>
                <span class="meta-tag">Fiber Optics</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 2.1: ISO Cleanroom Standards &amp; Bunny Suit Physics</h3>
                <p>Cleanrooms are rated by international standards under <strong>ISO 14644-1</strong> based on how many tiny airborne particles exist in each cubic meter of air:</p>
                <ul>
                    <li><strong>ISO Class 1:</strong> The cleanest environment on Earth &mdash; allows no more than 10 particles of size 0.1 &mu;m per cubic meter. Used for the most advanced extreme ultraviolet (EUV) photolithography bays.</li>
                    <li><strong>ISO Class 5 (Class 100):</strong> Allows up to 3,520 particles per cubic meter. Common in wafer inspection and wafer handling automation areas.</li>
                    <li><strong>Normal Room Air:</strong> Contains over <strong>35,000,000 particles</strong> per cubic meter!</li>
                </ul>
                <p>Humans constantly shed dead skin cells, hair, and clothing lint. That is why cleanroom technicians must wear head-to-toe <strong>bunny suits</strong> woven with anti-static carbon filaments. Cleanrooms are also kept at <strong>positive air pressure</strong>, so when a door opens, air rushes out instead of outside dust blowing in.</p>

                <h3>Module 2.2: The Journey of Electricity: 13.8kV Grid to 1.0V Silicon</h3>
                <p>Datacenters housing thousands of AI chips consume immense electrical power &mdash; sometimes as much as a small city (50 to 200 Megawatts)! But chips cannot plug directly into high-voltage power lines.</p>
                <p>Electricity goes through a multi-stage voltage step-down transformation:</p>
                <ol style="margin-left:1.5rem;margin-bottom:1rem;color:#d4d4d4;line-height:1.6;">
                    <li><strong>Utility Substation:</strong> High-voltage transmission lines (115,000 Volts) step down to 13,800 Volts (13.8kV).</li>
                    <li><strong>Building Transformers:</strong> Step down from 13.8kV AC to 480 Volts three-phase AC.</li>
                    <li><strong>Power Distribution Units (PDUs):</strong> Convert 480V AC into <strong>48 Volts DC</strong>, which travels along thick copper bars called <em>busbars</em> inside each server rack.</li>
                    <li><strong>Voltage Regulator Modules (VRMs):</strong> Microscopic electronic switches on the chip's motherboard step 48V DC down to <strong>0.8V &ndash; 1.0V DC</strong> right at the chip pins.</li>
                </ol>
                <div class="callout-box">
                    <strong>The Current Equation:</strong> Power is voltage times current: $P = V \times I$. If an AI chip consumes 1,000 Watts at 1.0 Volt, it draws an astounding <strong>1,000 Amperes</strong> of electrical current!
                </div>

                <h3>Module 2.3: Data Interconnects: Copper Cables vs Glass Fiber Optics</h3>
                <p>Computers in a datacenter must talk to each other at blazing speeds to train large neural networks. Two main physical media carry these signals:</p>
                <ul>
                    <li><strong>Copper Direct Attach Cables (DAC):</strong> Carry electrical voltages over copper wires. They are inexpensive and consume almost no power, but high frequencies suffer from <em>electrical resistance and signal attenuation</em>, limiting their length to less than 2 meters.</li>
                    <li><strong>Optical Fiber Cables:</strong> Use microscopic semiconductor lasers to convert electrical 1s and 0s into infrared light pulses traveling through a glass silica core thinner than a strand of hair. Because glass has near-zero electrical resistance, light signals travel hundreds of meters with almost zero loss using <strong>total internal reflection</strong>.</li>
                </ul>
            </div>

            <!-- Lab 2 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#9889; Rack Power &amp; Optical Link Lab</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Server Nodes in Rack: <span id="midNodesVal">24 Nodes</span></label>
                    <input type="range" id="midNodesSlider" min="8" max="40" step="4" value="24" oninput="updateMidLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Power per Node: <span id="midPwrVal">800 W</span></label>
                    <input type="range" id="midPwrSlider" min="300" max="1400" step="50" value="800" oninput="updateMidLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Cable Distance: <span id="midDistVal">25 m</span></label>
                    <input type="range" id="midDistSlider" min="1" max="100" step="1" value="25" oninput="updateMidLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Interconnect Type:</label>
                    <select id="midCableSelect" onchange="updateMidLab()">
                        <option value="copper">Passive Copper DAC</option>
                        <option value="optical" selected>Active Optical Fiber (Single-Mode)</option>
                    </select>
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Total Rack Power:</span>
                        <span id="midRackPower">19.2 kW</span>
                    </div>
                    <div class="lab-row">
                        <span>48V Busbar Current:</span>
                        <span id="midBusbarCurrent">400.0 Amps</span>
                    </div>
                    <div class="lab-row">
                        <span>Signal Loss (Attenuation):</span>
                        <span id="midSignalLoss">-0.9 dB</span>
                    </div>
                    <div class="lab-row">
                        <span>Bit Error Rate (BER):</span>
                        <span id="midBerStatus">1e-12 (Optimal)</span>
                    </div>
                    <div class="lab-row">
                        <span>Rack Breaker Status:</span>
                        <span id="midBreakerStatus" style="color:#8fd400;">Safe Margin (48% Capacity)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 2 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 2 Knowledge Check</div>
                <div class="quiz-score-badge" id="middleScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="middle1">
                <div class="question-text">1. Under ISO 14644-1, how does an ISO Class 1 cleanroom compare to an ISO Class 5 cleanroom?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('middle1', 0, false)">A) ISO Class 5 is 10 times cleaner than ISO Class 1.</button>
                    <button class="option-btn" onclick="checkQuiz('middle1', 1, true)">B) ISO Class 1 allows no more than 10 particles/m&sup3;, whereas ISO Class 5 allows up to 3,520 particles/m&sup3;.</button>
                    <button class="option-btn" onclick="checkQuiz('middle1', 2, false)">C) ISO Class 1 operates at absolute zero temperature.</button>
                    <button class="option-btn" onclick="checkQuiz('middle1', 3, false)">D) ISO Class 5 requires workers to wear spacesuits with oxygen tanks.</button>
                </div>
                <div class="explanation-box" id="expl-middle1"></div>
            </div>

            <div class="question-block" data-q="middle2">
                <div class="question-text">2. Why do modern AI server racks distribute power at 48V DC instead of traditional 12V DC?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('middle2', 0, false)">A) 48V electricity flows backwards to recharge the city grid.</button>
                    <button class="option-btn" onclick="checkQuiz('middle2', 1, true)">B) Quadrupling voltage reduces electrical current by 4x, slashing $I^2R$ resistive wire heat losses by 16x.</button>
                    <button class="option-btn" onclick="checkQuiz('middle2', 2, false)">C) 12V DC is incompatible with silicon transistors.</button>
                    <button class="option-btn" onclick="checkQuiz('middle2', 3, false)">D) 48V DC allows cables to be made out of rubber instead of copper.</button>
                </div>
                <div class="explanation-box" id="expl-middle2"></div>
            </div>

            <div class="question-block" data-q="middle3">
                <div class="question-text">3. Why are glass optical fibers preferred over copper cables for connecting server racks 50 meters apart?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('middle3', 0, false)">A) Copper cables attract magnetic lightning strikes inside datacenters.</button>
                    <button class="option-btn" onclick="checkQuiz('middle3', 1, false)">B) Glass cables can be bent into 90-degree sharp corners without tools.</button>
                    <button class="option-btn" onclick="checkQuiz('middle3', 2, true)">C) High-frequency electrical signals suffer heavy resistive attenuation in copper, while light pulses travel in glass with minimal loss.</button>
                    <button class="option-btn" onclick="checkQuiz('middle3', 3, false)">D) Optical fiber requires no lasers or electricity to transmit data.</button>
                </div>
                <div class="explanation-box" id="expl-middle3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('high')">Advance to Level 3 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 2 Certification: Cleanroom &amp; Network Apprentice</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 2 Quiz to earn your official Cleanroom &amp; Network Apprentice Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(2)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 3: LEVEL 3                                        -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-high">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 3</span>
            <h2 class="level-title">Thermodynamics, PUE &amp; High-Speed SerDes Physics</h2>
            <p class="level-subtitle">Master datacenter thermal balancing, Power Usage Effectiveness (PUE) optimization, high-speed PAM4 SerDes signal integrity, and hazardous specialty gas abatement.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 60 Mins</span>
                <span class="meta-tag">&#128293; College Prep</span>
                <span class="meta-tag">PUE &amp; $\dot{Q}=mc\Delta T$</span>
                <span class="meta-tag">PAM4 Eye Diagrams</span>
                <span class="meta-tag">Silane / Gas Loops</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 3.1: Datacenter Thermodynamics &amp; Power Usage Effectiveness (PUE)</h3>
                <p>According to the First Law of Thermodynamics, all electrical power delivered to a microchip is ultimately transformed into thermal energy. A datacenter consuming 50 Megawatts of computing power produces exactly 50 Megawatts of continuous heat that must be rejected to the environment.</p>
                <p>Thermal dissipation in cooling fluids follows the sensible heat rate equation:</p>
                <div class="formula-box">
                    $$\dot{Q} = \dot{m} \cdot C_p \cdot \Delta T$$
                </div>
                <p>where $\dot{m}$ is the mass flow rate ($\text{kg/s}$), $C_p$ is specific heat capacity ($4,184\,\text{J/(kg}\cdot\text{K)}$ for water vs $1,005\,\text{J/(kg}\cdot\text{K)}$ for air), and $\Delta T$ is fluid temperature rise.</p>
                <p>Datacenter energy efficiency is evaluated using <strong>Power Usage Effectiveness (PUE)</strong>:</p>
                <div class="formula-box">
                    $$\text{PUE} = \frac{\text{Total Facility Power (IT + Cooling + Lighting)}}{\text{IT Equipment Power}}$$
                </div>
                <p>A conventional air-chilled facility operates at $\text{PUE} \approx 1.5\text{--}1.8$, wasting 50&ndash;80% extra energy purely on fans and compressors. Modern direct-to-chip liquid cooling systems achieve $\text{PUE} \le 1.15$, cutting energy bills by tens of millions of dollars annually.</p>

                <h3>Module 3.2: High-Speed SerDes &amp; PAM4 Modulation</h3>
                <p>Microprocessors process hundreds of parallel data bits inside registers. To transmit this data across backplanes, a <strong>Serializer/Deserializer (SerDes)</strong> converts wide parallel buses into ultra-high-speed serial streams over differential pairs.</p>
                <p>At 112 Gbps and 224 Gbps data rates, traditional <strong>NRZ (Non-Return-to-Zero)</strong> 2-level signaling requires excessively high bandwidth that suffers severe dielectric loss on circuit boards. Modern interconnects use <strong>PAM4 (Pulse Amplitude Modulation 4-Level)</strong>:</p>
                <ul>
                    <li>Transmits 2 bits per symbol using 4 discrete voltage levels ($00, 01, 10, 11$).</li>
                    <li>Halves the required Nyquist frequency for the same bit rate (e.g. 56 GHz symbol rate delivers 112 Gbps).</li>
                    <li>Trades off signal-to-noise ratio: the 4 levels reduce the vertical eye height by $1/3$, imposing a <strong>9.5 dB SNR penalty</strong> that demands Continuous-Time Linear Equalization (CTLE) and Decision Feedback Equalizers (DFE).</li>
                </ul>

                <h3>Module 3.3: Specialty Fab Gases, Double-Containment &amp; Exhaust Scrubbers</h3>
                <p>Semiconductor fabrication requires hazardous process gases: silane ($SiH_4$, pyrophoric gas that ignites on contact with air), arsine ($AsH_3$, highly toxic dopant), and nitrogen trifluoride ($NF_3$, greenhouse plasma cleaner).</p>
                <p>To safely deliver these gases to vacuum chambers, fab facilities employ:</p>
                <ul>
                    <li><strong>316L VIM-VAR Stainless Steel Tubing:</strong> Vacuum Induction Melted, Vacuum Arc Remelted stainless steel, electropolished to a mirror finish (<0.13 &mu;m Ra) to prevent particle shedding.</li>
                    <li><strong>Coaxial Double-Containment:</strong> A pipe within a pipe with nitrogen-purged annular space monitored by optical spectrometers to detect leaks instantaneously.</li>
                    <li><strong>Point-of-Use (POU) Scrubbers:</strong> Thermal oxidation combustion chambers followed by wet packed-bed chemical scrubbers that neutralize fluorine and arsenic effluents before venting to the atmosphere.</li>
                </ul>
            </div>

            <!-- Lab 3 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#128202; Datacenter PUE &amp; PAM4 Eye Lab</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>IT Computing Load: <span id="highItVal">10 MW</span></label>
                    <input type="range" id="highItSlider" min="2" max="30" step="2" value="10" oninput="updateHighLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Cooling Architecture:</label>
                    <select id="highCoolSelect" onchange="updateHighLab()">
                        <option value="chiller">Mechanical Chiller &amp; Air CRAH (PUE ~1.55)</option>
                        <option value="direct" selected>Direct-to-Chip Liquid Loop (PUE ~1.15)</option>
                        <option value="immersion">Two-Phase Immersion Cooling (PUE ~1.05)</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label>SerDes Channel Insertion Loss: <span id="highLossVal">-28 dB</span></label>
                    <input type="range" id="highLossSlider" min="-38" max="-14" step="2" value="-28" oninput="updateHighLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Equalization DFE Taps: <span id="highDfeVal">4 Taps</span></label>
                    <input type="range" id="highDfeSlider" min="1" max="8" step="1" value="4" oninput="updateHighLab()">
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Cooling Overhead Power:</span>
                        <span id="highOverheadPower">1.50 MW</span>
                    </div>
                    <div class="lab-row">
                        <span>Total Facility Power:</span>
                        <span id="highTotalPower">11.50 MW</span>
                    </div>
                    <div class="lab-row">
                        <span>Resulting PUE:</span>
                        <span id="highPueVal">1.15</span>
                    </div>
                    <div class="lab-row">
                        <span>PAM4 Eye Height Margin:</span>
                        <span id="highEyeMargin">46.5 mV</span>
                    </div>
                    <div class="lab-row">
                        <span>SerDes Link Health:</span>
                        <span id="highSerdesStatus" style="color:#8fd400;">PASS (FEC Correctable)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 3 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 3 Knowledge Check</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="high1">
                <div class="question-text">1. A datacenter draws 20 MW of IT compute power and 4 MW of auxiliary cooling and power loss. What is its PUE?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, false)">A) $\text{PUE} = 0.80$</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, true)">B) $\text{PUE} = \frac{20 + 4}{20} = 1.20$</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, false)">C) $\text{PUE} = 5.00$</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 3, false)">D) $\text{PUE} = 1.40$</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="question-block" data-q="high2">
                <div class="question-text">2. What fundamental engineering tradeoff occurs when migrating from NRZ to PAM4 modulation at 112 Gbps?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, false)">A) PAM4 doubles the Nyquist frequency, requiring four copper wires per channel.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, true)">B) PAM4 transmits 2 bits/symbol, halving the Nyquist frequency but incurring a ~9.5 dB SNR loss across 4 voltage levels.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, false)">C) PAM4 eliminates the need for receiver equalization entirely.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 3, false)">D) PAM4 converts electrical current directly into microwave radiation.</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="question-block" data-q="high3">
                <div class="question-text">3. Why must pyrophoric silane ($SiH_4$) delivery lines in wafer fabs use electropolished 316L stainless steel with coaxial containment?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, false)">A) Silane reacts with nitrogen to form solid polymer blocks.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, false)">B) To keep the silane gas warm so it does not freeze at room temperature.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, true)">C) Silane spontaneously combusts in air; double-containment with nitrogen purge detects leaks before toxic ignition can occur.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 3, false)">D) To prevent magnetic fields from deflecting the gas molecules.</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('college')">Advance to Level 4 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 3 Certification: Datacenter Thermal &amp; Signals Specialist</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 3 Quiz to earn your official Datacenter Thermal &amp; Signals Specialist Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(3)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 4: COLLEGE / UNDERGRADUATE (EE, MechE & CS)                        -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-college">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 4: College / Undergraduate (EE, MechE &amp; CS)</span>
            <h2 class="level-title">Multiphase VRMs, PDN Impedance &amp; UPW Engineering</h2>
            <p class="level-subtitle">Analyze transient $L \frac{di}{dt}$ voltage droop, target impedance design, 18.2 M&Omega;&middot;cm Ultra-Pure Water polishing chemistry, and PCIe Gen 5/6 &amp; CXL 3.0 protocol stacks.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 75 Mins</span>
                <span class="meta-tag">&#128293; Rigorous Engineering</span>
                <span class="meta-tag">$Z_{\text{target}} = \Delta V / \Delta I$</span>
                <span class="meta-tag">18.2 M$\Omega\cdot$cm UPW</span>
                <span class="meta-tag">CXL 3.0 Memory Pooling</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 4.1: Power Delivery Networks (PDN) &amp; Multiphase VRMs</h3>
                <p>Modern accelerator SoCs draw upwards of $1,200\,\text{Amperes}$ at operating voltages below $0.85\,\text{V}$. Stepping 48V or 12V down to sub-1V requires an interleaved <strong>multiphase synchronous buck converter</strong>.</p>
                <p>Interleaving $N$ parallel converter phases with a phase offset of $360^\circ / N$ reduces input and output ripple current by destructive interference, shrinking required filter inductor and capacitor sizes. However, when thousands of processing cores switch simultaneously from idle to full tensor execution, load current steps dramatically ($\Delta I > 800\,\text{A}$ in nanoseconds).</p>
                <p>This triggers inductive supply rail collapse according to Faraday's law:</p>
                <div class="formula-box">
                    $$V_{\text{droop}} = L_{\text{parasitic}} \cdot \frac{di}{dt}$$
                </div>
                <p>To prevent logic failure, the PDN impedance must remain strictly below the <strong>Target Impedance</strong> from DC to high frequencies:</p>
                <div class="formula-box">
                    $$Z_{\text{target}} = \frac{\Delta V_{\text{allowed}}}{\Delta I_{\text{transient}}} = \frac{V_{\text{core}} \times \text{Ripple}\%}{\Delta I_{\text{step}}}$$
                </div>
                <p>For $V_{\text{core}} = 0.8\,\text{V}$, $5\%$ allowed ripple ($\Delta V = 40\,\text{mV}$), and $\Delta I = 800\,\text{A}$, $Z_{\text{target}} = \frac{0.040}{800} = \mathbf{50\,\mu\Omega}$! This demands extensive multi-layer decoupling ceramic capacitor (MLCC) networks across the PCB, package substrate, and on-die deep trench capacitors (DTC).</p>

                <h3>Module 4.2: Ultra-Pure Water (UPW) Systems &amp; Sub-ppb Contamination</h3>
                <p>Water in megafabs is treated through multi-stage industrial plants: dual-pass reverse osmosis (RO), continuous electrodeionization (CEDI), and mixed-bed nuclear grade ion exchange resins. The theoretical physical limit for ultra-pure water resistivity at $25^\circ\text{C}$ is governed by the self-ionization of water:</p>
                <div class="formula-box">
                    $$\rho_{\text{max}} = \frac{1}{q(\mu_{H^+} [H^+] + \mu_{OH^-} [OH^-])} \approx \mathbf{18.24\,\text{M}\Omega\cdot\text{cm}}$$
                </div>
                <p>In addition to ionic purity, UPW systems must eliminate <strong>Total Organic Carbon (TOC)</strong> below $1\,\text{part per billion (ppb)}$ using 185 nm photochemical ultraviolet reactors that produce hydroxyl radicals ($\cdot\text{OH}$) to oxidize organic contaminants into carbon dioxide.</p>

                <h3>Module 4.3: PCIe Gen 5/6 &amp; CXL 3.0 Architecture</h3>
                <p>PCIe Gen 5 operates at $32\,\text{GT/s}$ per lane using NRZ, delivering $128\,\text{GB/s}$ duplex bandwidth on a x16 link. PCIe Gen 6 elevates performance to $64\,\text{GT/s}$ using PAM4 with a 256-byte <strong>FLIT (Flow Control Unit)</strong> mode and low-latency Forward Error Correction (FEC).</p>
                <p>Built upon PCIe physical layers, <strong>CXL 3.0 (Compute Express Link)</strong> introduces cache-coherent heterogeneous computing:</p>
                <ul>
                    <li><strong>CXL.io:</strong> Standard PCIe discovery, configuration, and direct memory access.</li>
                    <li><strong>CXL.cache:</strong> Enables host accelerators to cache system memory with low latency.</li>
                    <li><strong>CXL.mem:</strong> Allows host CPUs and accelerators to access byte-addressable disaggregated memory pools across PCIe fabrics without page fault overhead.</li>
                </ul>
            </div>

            <!-- Lab 4 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#9881;&#65039; Multiphase VRM &amp; PDN Lab</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Core Voltage $V_{\text{core}}$: <span id="colVcoreVal">0.80 V</span></label>
                    <input type="range" id="colVcoreSlider" min="0.65" max="1.10" step="0.05" value="0.80" oninput="updateColLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Transient Step Load $\Delta I$: <span id="colStepVal">800 A</span></label>
                    <input type="range" id="colStepSlider" min="200" max="1500" step="50" value="800" oninput="updateColLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Allowed Voltage Ripple: <span id="colRippleVal">40 mV (5.0%)</span></label>
                    <input type="range" id="colRippleSlider" min="20" max="80" step="5" value="40" oninput="updateColLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>VRM Interleaved Phases: <span id="colPhasesVal">16 Phases</span></label>
                    <input type="range" id="colPhasesSlider" min="4" max="24" step="2" value="16" oninput="updateColLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Decoupling MLCC Bank: <span id="colCapVal">2400 &mu;F</span></label>
                    <input type="range" id="colCapSlider" min="600" max="6000" step="200" value="2400" oninput="updateColLab()">
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Target Impedance $Z_{\text{target}}$:</span>
                        <span id="colZtarget">50.0 &mu;&Omega;</span>
                    </div>
                    <div class="lab-row">
                        <span>Peak Droop Voltage:</span>
                        <span id="colPeakDroop">32.4 mV</span>
                    </div>
                    <div class="lab-row">
                        <span>Phase Current Share:</span>
                        <span id="colPhaseCurrent">50.0 A / Phase</span>
                    </div>
                    <div class="lab-row">
                        <span>PDN Resonance Peak:</span>
                        <span id="colResFreq">1.45 MHz</span>
                    </div>
                    <div class="lab-row">
                        <span>Compliance Verdict:</span>
                        <span id="colVerdict" style="color:#8fd400;">PASS (Timing Closed)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 4 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 4 Knowledge Check</div>
                <div class="quiz-score-badge" id="collegeScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="college1">
                <div class="question-text">1. For an AI processor operating at $V_{core} = 0.75\,\text{V}$ with an allowed ripple of $\pm 30\,\text{mV}$ during a $600\,\text{A}$ transient step, what is the maximum permissible PDN target impedance?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('college1', 0, false)">A) $Z_{\text{target}} = 500\,\mu\Omega$</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 1, true)">B) $Z_{\text{target}} = \frac{30\,\text{mV}}{600\,\text{A}} = 50\,\mu\Omega$</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 2, false)">C) $Z_{\text{target}} = 1.25\,\text{m}\Omega$</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 3, false)">D) $Z_{\text{target}} = 20\,\mu\Omega$</button>
                </div>
                <div class="explanation-box" id="expl-college1"></div>
            </div>

            <div class="question-block" data-q="college2">
                <div class="question-text">2. Why is $18.24\,\text{M}\Omega\cdot\text{cm}$ considered the theoretical ceiling for UPW resistivity at $25^\circ\text{C}$?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('college2', 0, false)">A) Dissolved oxygen atoms act as electrical superconductors.</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 1, true)">B) Even in 100% pure water, intrinsic self-ionization ($H_2O \rightleftharpoons H^+ + OH^-$) creates carrier concentrations of $10^{-7}\,\text{mol/L}$.</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 2, false)">C) Reverse osmosis membranes physically dissolve at higher resistivities.</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 3, false)">D) It is an arbitrary standard chosen by cleanroom equipment vendors.</button>
                </div>
                <div class="explanation-box" id="expl-college2"></div>
            </div>

            <div class="question-block" data-q="college3">
                <div class="question-text">3. What distinct capability does CXL.mem provide over conventional PCIe DMA?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('college3', 0, false)">A) It encrypts PCIe packets using hardware RSA keys.</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 1, false)">B) It replaces copper wires with wireless Bluetooth signals.</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 2, true)">C) It provides low-latency, byte-addressable coherent memory access allowing processors to execute direct load/store instructions on remote memory.</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 3, false)">D) It turns volatile memory into non-volatile flash storage automatically.</button>
                </div>
                <div class="explanation-box" id="expl-college3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('master')">Advance to Level 5 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 4 Certification: Facilities &amp; Power Delivery Engineer</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 4 Quiz to earn your official Facilities &amp; Power Delivery Engineer Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(4)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 5: MASTER'S / GRADUATE                                             -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-master">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 5: Master's / Graduate</span>
            <h2 class="level-title">AI Supercluster Topologies &amp; Liquid Cooling Dynamics</h2>
            <p class="level-subtitle">Model non-blocking Fat-Tree and Dragonfly+ network topologies, micro-channel cold plate Navier-Stokes fluid mechanics, and $\alpha$-$\beta$ collective communication all-reduce latencies.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 90 Mins</span>
                <span class="meta-tag">&#128293; Advanced Systems</span>
                <span class="meta-tag">Fat-Tree vs Dragonfly+</span>
                <span class="meta-tag">Two-Phase Immersion</span>
                <span class="meta-tag">Ring All-Reduce Latency</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 5.1: Scale-Out AI Topologies: Fat-Tree vs Dragonfly+</h3>
                <p>Distributed training of large language models requires thousands of GPUs exchanging gradient updates. Network topology dictates the communication throughput and cost scaling:</p>
                <ul>
                    <li><strong>Non-Blocking Clos Fat-Tree:</strong> Arranges spine, leaf, and top-of-rack (ToR) switches to provide 1:1 full bisection bandwidth across all nodes. While robust and immune to hash polarization when paired with adaptive routing, cabling complexity scales as $O(N \log N)$, requiring millions of optical transceivers.</li>
                    <li><strong>Dragonfly / Dragonfly+:</strong> Partitions the network into densely connected local groups linked by long-haul global inter-group optical fibers. By reducing switch hops from 5 to 3, Dragonfly cuts optical transceiver count by 30&ndash;40%. However, it requires <strong>Universal Globally-Adaptive Load-balanced (UGAL)</strong> routing to avoid saturating global links under adversarial all-to-all traffic.</li>
                    <li><strong>Rail-Aligned Topologies:</strong> Organizes 8 GPUs per server so that GPU 0 in every server connects exclusively to Rail 0's dedicated leaf-spine fabric. This confines Tensor Parallel all-reduce traffic within identical switch tiers.</li>
                </ul>

                <h3>Module 5.2: Micro-Channel Cold Plates &amp; Two-Phase Fluid Dynamics</h3>
                <p>Cooling $1,000\,\text{W}$ dies with heat fluxes exceeding $100\,\text{W/cm}^2$ requires micro-channel cold plates. Convective heat transfer is governed by the Nusselt number:</p>
                <div class="formula-box">
                    $$Nu = \frac{h \cdot D_h}{k_{\text{fluid}}}$$
                </div>
                <p>where $D_h = \frac{4A}{P}$ is the hydraulic diameter of the micro-fins ($50\text{--}100\,\mu\text{m}$ width). As channels narrow, heat transfer coefficient $h$ surges, but Darcy-Weisbach frictional pressure drop increases inversely with $D_h^3$:</p>
                <div class="formula-box">
                    $$\Delta P = f \cdot \frac{L}{D_h} \cdot \frac{\rho v^2}{2}$$
                </div>
                <p>In <strong>two-phase immersion cooling</strong>, dielectric fluorochemical fluids (e.g. 3M Novec) boil directly on silicon boiling enhancement coatings (BEC). Phase change absorbs heat at the latent heat of vaporization ($h_{fg} \approx 88\,\text{kJ/kg}$), holding junction temperatures nearly isothermal until reaching the <em>Critical Heat Flux (CHF)</em> limit.</p>

                <h3>Module 5.3: Collective Communication Latency Modeling</h3>
                <p>Gradient synchronization in distributed training is governed by collective operations such as All-Reduce. The communication runtime can be expressed via the Hockney $\alpha$-$\beta$ model:</p>
                <div class="formula-box">
                    $$T_{\text{All-Reduce}} = 2(P - 1)\alpha + 2 \cdot \frac{P - 1}{P} \cdot \frac{M}{\beta}$$
                </div>
                <p>where $P$ is the number of parallel workers, $\alpha$ is latency per network hop, $\beta$ is interconnect link bandwidth, and $M$ is message size in bytes. In hierarchical clusters, intra-node traffic traverses NVLink ($900\text{--}1800\,\text{GB/s}$) while inter-node traffic traverses InfiniBand/RoCE ($400\text{--}800\,\text{Gbps}$), requiring hierarchical tree-reduction algorithms to eliminate cross-node serialized hops.</p>
            </div>

            <!-- Lab 5 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#127760; Supercluster All-Reduce Engine</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Accelerator Cluster Size: <span id="masGpuVal">4,096 GPUs</span></label>
                    <input type="range" id="masGpuSlider" min="512" max="16384" step="512" value="4096" oninput="updateMasLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Interconnect Bandwidth / GPU: <span id="masBwVal">800 Gbps</span></label>
                    <input type="range" id="masBwSlider" min="200" max="1600" step="200" value="800" oninput="updateMasLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>All-Reduce Buffer Size: <span id="masBufVal">500 MB</span></label>
                    <input type="range" id="masBufSlider" min="100" max="2000" step="100" value="500" oninput="updateMasLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Network Architecture:</label>
                    <select id="masNetSelect" onchange="updateMasLab()">
                        <option value="fattree">Non-Blocking 2-Tier Fat-Tree (1:1 Full Bisection)</option>
                        <option value="oversub">3-Tier Fat-Tree (3:1 Oversubscription)</option>
                        <option value="hierarchical" selected>Hierarchical NVLink + Rail-Aligned InfiniBand</option>
                    </select>
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Aggregate Bisection Bandwidth:</span>
                        <span id="masBisectionBw">1,638.4 Tbps</span>
                    </div>
                    <div class="lab-row">
                        <span>All-Reduce Time per Iteration:</span>
                        <span id="masAllReduceTime">12.8 ms</span>
                    </div>
                    <div class="lab-row">
                        <span>Comm-to-Compute Ratio:</span>
                        <span id="masCommRatio">11.4 %</span>
                    </div>
                    <div class="lab-row">
                        <span>Scaling Efficiency:</span>
                        <span id="masScalingEff">88.6 %</span>
                    </div>
                    <div class="lab-row">
                        <span>Network Congestion Margin:</span>
                        <span id="masCongestion" style="color:#8fd400;">OPTIMAL (Zero Tail Queuing)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 5 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 5 Knowledge Check</div>
                <div class="quiz-score-badge" id="masterScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="master1">
                <div class="question-text">1. In Ring All-Reduce across $P$ nodes with gradient tensor size $M$, how much total data does each node transmit over the two ring phases?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('master1', 0, false)">A) $M \times P$ bytes</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 1, true)">B) $2 \times \frac{P - 1}{P} \times M$ bytes (approaching $2M$ as $P$ grows large)</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 2, false)">C) $\frac{M}{2}$ bytes</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 3, false)">D) $M^2$ bytes</button>
                </div>
                <div class="explanation-box" id="expl-master1"></div>
            </div>

            <div class="question-block" data-q="master2">
                <div class="question-text">2. Why does micro-channel width reduction eventually become counterproductive in high-performance liquid cold plates?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('master2', 0, false)">A) Water molecules undergo nuclear fusion inside sub-micron channels.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 1, true)">B) While convective coefficient $h \propto 1/D_h$, frictional pressure drop scales as $\Delta P \propto 1/D_h^3$, causing excessive pump work and coolant bypass.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 2, false)">C) Thermal conductivity of water drops to zero at high pressure.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 3, false)">D) It induces electromagnetic radiation that interferes with clock lines.</button>
                </div>
                <div class="explanation-box" id="expl-master2"></div>
            </div>

            <div class="question-block" data-q="master3">
                <div class="question-text">3. What is the primary role of UGAL (Universal Globally-Adaptive Load-balanced) routing in Dragonfly topologies?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('master3', 0, false)">A) It shuts down idle switch ports to save electrical power.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 1, false)">B) It encrypts packet headers using AES-256 GCM.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 2, true)">C) It dynamically routes packets either minimally or non-minimally through intermediate groups based on queue depth to prevent global link saturation.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 3, false)">D) It converts optical signals directly into RF waveforms.</button>
                </div>
                <div class="explanation-box" id="expl-master3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('phd')">Advance to Level 6 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 5 Certification: AI Supercomputing Systems Master</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 5 Quiz to earn your official AI Supercomputing Systems Master Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(5)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 6: PhD / POST-DOC                                                  -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-phd">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 6: PhD / Post-Doc</span>
            <h2 class="level-title">Co-Packaged Optics, Backside Power &amp; Cryo-CMOS</h2>
            <p class="level-subtitle">Explore silicon photonics micro-ring resonators (MRR), sub-3 pJ/bit Co-Packaged Optics (CPO), Backside Power Delivery Networks (BSPDN / PowerVia), and cryogenic computing at 77K.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 120 Mins</span>
                <span class="meta-tag">&#128293; Frontier Research</span>
                <span class="meta-tag">CPO &amp; Sub-3 pJ/bit</span>
                <span class="meta-tag">BSPDN / PowerVia</span>
                <span class="meta-tag">77K Cryo-CMOS</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 6.1: Silicon Photonics, Co-Packaged Optics (CPO) &amp; Optical Budgets</h3>
                <p>At 224 Gbps SerDes speeds, electrical transmission through high-frequency PCB copper (e.g. Megtron-7) suffers over $-35\,\text{dB}$ insertion loss across 10 inches. Retimers and pluggable transceivers consume over $20\text{--}25\,\text{pJ/bit}$, accounting for up to $30\%$ of total switch energy.</p>
                <p><strong>Co-Packaged Optics (CPO)</strong> replaces pluggable transceivers by integrating silicon photonics optical engines (OE) directly onto the multi-chip package substrate next to the compute die. Driving signals over short on-package traces (<20 mm) eliminates SerDes power, dropping link energy below <strong>$3.0\,\text{pJ/bit}$</strong>.</p>
                <p>Optical link integrity is bounded by the optical power budget equation:</p>
                <div class="formula-box">
                    $$P_{\text{rx}} = P_{\text{laser}} - L_{\text{coupler}} - L_{\text{mod}} - \alpha_{\text{wg}} \cdot L_{\text{fiber}} - L_{\text{demux}} \ge S_{\text{photodetector}}$$
                </div>
                <p>Silicon <strong>Micro-Ring Resonators (MRR)</strong> with radii $r \approx 5\text{--}10\,\mu\text{m}$ enable dense Wavelength Division Multiplexing (WDM, 8&ndash;16 &lambda;) at ultra-compact footprints, regulated by integrated thermal micro-heaters to track optical resonance ($\Delta \lambda / \Delta T \approx 0.08\,\text{nm/}^\circ\text{C}$).</p>

                <h3>Module 6.2: Backside Power Delivery Networks (BSPDN / PowerVia)</h3>
                <p>In traditional frontside metallization, standard cells receive power through the upper metal stack (M14 down to M0). As technology nodes scale below 2nm, signal routing tracks compete with power lines, causing $IR$-drop losses of up to $15\text{--}20\%$ of nominal $V_{dd}$.</p>
                <p><strong>Backside Power Delivery (Intel PowerVia, TSMC A16):</strong></p>
                <ul>
                    <li>Fabricates thick, low-resistance power grid routing directly on the rear of the thinned silicon wafer ($<5\,\mu\text{m}$ thickness).</li>
                    <li>Connects power directly to transistor source/drain terminals using <strong>nano-Through-Silicon Vias (nTSVs)</strong> and <strong>Buried Power Rails (BPR)</strong>.</li>
                    <li>Completely decouples power delivery from signal routing, recovering $15\text{--}20\%$ standard cell area, eliminating routing congestion, and mitigating $IR$-drop by over $30\%$.</li>
                </ul>

                <h3>Module 6.3: Cryogenic CMOS &amp; Quantum Control Interfaces</h3>
                <p>Operating CMOS circuits at liquid nitrogen temperature ($77\,\text{K}$) transforms device physics:</p>
                <p>The thermal voltage $V_t = \frac{k_B T}{q}$ drops from $25.9\,\text{mV}$ at $300\,\text{K}$ down to $6.6\,\text{mV}$ at $77\,\text{K}$. This steepens the subthreshold swing $SS$:</p>
                <div class="formula-box">
                    $$SS = \ln(10) \cdot \frac{k_B T}{q} \left(1 + \frac{C_{\text{dep}}}{C_{\text{ox}}}\right)$$
                </div>
                <p>from $\approx 70\,\text{mV/decade}$ down to $< 20\,\text{mV/decade}$. Consequently, transistor threshold voltage $V_{th}$ and supply voltage $V_{dd}$ can be scaled down to $0.3\text{--}0.4\,\text{V}$ without subthreshold leakage penalty. Furthermore, electron mobility surges by $2\text{--}3\times$ due to reduced acoustic phonon scattering, enabling cryogenic compute engines and low-noise qubit readout controllers.</p>
            </div>

            <!-- Lab 6 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#128268; CPO Budget &amp; BSPDN Engine</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Laser Launch Power $P_{\text{laser}}$: <span id="phdLaserVal">+12.0 dBm</span></label>
                    <input type="range" id="phdLaserSlider" min="6" max="18" step="1" value="12" oninput="updatePhdLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Fiber Grating Coupler Loss: <span id="phdCouplerVal">1.8 dB / Facet</span></label>
                    <input type="range" id="phdCouplerSlider" min="1.0" max="3.5" step="0.1" value="1.8" oninput="updatePhdLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Micro-Ring WDM Channels: <span id="phdWdmVal">8 &lambda; (1.6 Tbps)</span></label>
                    <input type="range" id="phdWdmSlider" min="4" max="16" step="4" value="8" oninput="updatePhdLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Power Delivery Architecture:</label>
                    <select id="phdPdnSelect" onchange="updatePhdLab()">
                        <option value="frontside">Traditional Frontside PDN (M0-M14)</option>
                        <option value="backside" selected>Backside Power Delivery (BSPDN / PowerVia)</option>
                    </select>
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Photodetector Margin:</span>
                        <span id="phdRxMargin">+4.2 dB (Clean)</span>
                    </div>
                    <div class="lab-row">
                        <span>CPO Interconnect Energy:</span>
                        <span id="phdEnergyVal">2.4 pJ / bit</span>
                    </div>
                    <div class="lab-row">
                        <span>Core Rail $IR$-Drop:</span>
                        <span id="phdIrDrop">18.5 mV (2.4%)</span>
                    </div>
                    <div class="lab-row">
                        <span>Standard Cell Area Gain:</span>
                        <span id="phdAreaGain">+16.5 % Reclaimed</span>
                    </div>
                    <div class="lab-row">
                        <span>Sign-Off Status:</span>
                        <span id="phdSignoff" style="color:#8fd400;">PASSED (Tape-Out Ready)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 6 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 6 Knowledge Check</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="phd1">
                <div class="question-text">1. Why does Co-Packaged Optics (CPO) achieve sub-3 pJ/bit efficiency compared to 20+ pJ/bit for pluggable optical transceivers?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, false)">A) CPO uses nuclear batteries inside the silicon package.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, true)">B) Placing the optical engine on-package eliminates long lossy PCB copper traces and power-hungry DSP retimers.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">C) Silicon waveguides conduct electrical voltage with zero resistance.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 3, false)">D) Photons require zero energy to generate or detect.</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="question-block" data-q="phd2">
                <div class="question-text">2. How does Backside Power Delivery (BSPDN / PowerVia) improve both standard cell density and $IR$-drop?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, false)">A) It replaces copper power wires with liquid nitrogen coolant pipes.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, false)">B) It moves transistors to the backside of the wafer so logic gates are doubled.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, true)">C) Fabricating thick low-resistance power rails on the wafer backside frees up 15-20% frontside area for signal routing and cuts parasitic $IR$-drop path resistance.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 3, false)">D) It eliminates the need for ground wires entirely.</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="question-block" data-q="phd3">
                <div class="question-text">3. What physical effect enables CMOS supply voltage scaling below $0.4\,\text{V}$ at $77\,\text{K}$ cryogenic temperature?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, false)">A) Thermal voltage $V_t = k_B T / q$ increases fourfold, boosting gate drive.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, true)">B) Subthreshold swing steepens from $\sim 70\,\text{mV/dec}$ down to $< 20\,\text{mV/dec}$, enabling low threshold voltages without standby leakage current explosion.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">C) Silicon switches from a semiconductor to a high-temperature superconductor.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 3, false)">D) Gate dielectric permittivity ($\kappa$) drops to zero.</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('pro')">Advance to Level 7 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 6 Certification: Distinguished Infrastructure Scientist</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 6 Quiz to earn your official Distinguished Infrastructure Scientist Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(6)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 7: INDUSTRY PRO / HYPERSCALE ARCHITECT                             -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-pro">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 7: Industry Professional / Hyperscale Architect</span>
            <h2 class="level-title">Megafab Facilities &amp; 100k-GPU Gigawatt Campuses</h2>
            <p class="level-subtitle">Design multi-hundred-megawatt AI campus power substations, sub-fab waffle slab VC-G vibration isolation for High-NA EUV, and automated MTBF remediation across 100,000 accelerators.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 150 Mins</span>
                <span class="meta-tag">&#128293; Industry Sign-Off</span>
                <span class="meta-tag">Waffle Slabs &amp; VC-G</span>
                <span class="meta-tag">Gigawatt Grid Substation</span>
                <span class="meta-tag">Fleet MTBF &amp; SDC</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 7.1: Megafab Sub-Fab Architecture &amp; Waffle Slab Vibration Isolation</h3>
                <p>Modern semiconductor megafabs (e.g. TSMC Fab 20, Intel Fab 34) represent $20\text{B}+$ capital assets. Beneath the cleanroom floor sits a massive <strong>sub-fab</strong> basement housing thousands of support tools:</p>
                <ul>
                    <li><strong>Waffle Slab Structural Engineering:</strong> The cleanroom floor is a monolithic post-tensioned reinforced concrete waffle slab (1.5 to 2.5 meters deep). It isolates ultra-sensitive lithography scanners from vibrations to meet <strong>VC-E ($3\,\mu\text{m/s}$)</strong> and <strong>VC-G ($0.75\,\mu\text{m/s}$)</strong> vibration criteria.</li>
                    <li><strong>Sub-Fab Utility Basements:</strong> Dedicated levels beneath the cleanroom house dry mechanical vacuum pumps, toxic gas cabinets (TGM), chemical distribution systems (CDS), and exhaust scrubbers.</li>
                    <li><strong>Automated Material Handling Systems (AMHS):</strong> Ceilings feature high-speed overhead hoist transport (OHT) tracks that transport 300mm front-opening unified pods (FOUPs) between process bays with zero human intervention.</li>
                </ul>

                <h3>Module 7.2: Gigawatt-Scale AI Datacenter Campuses &amp; Grid Interconnection</h3>
                <p>Hyperscale clusters training multi-trillion parameter foundation models require campuses drawing <strong>$500\,\text{MW to }1.5\,\text{Gigawatts}$</strong> of continuous utility power:</p>
                <ul>
                    <li><strong>High-Voltage Utility Interconnection:</strong> Requires dedicated $230\,\text{kV}$ or $500\,\text{kV}$ utility substations equipped with Gas-Insulated Switchgear (GIS) and dual redundant transformer feeds.</li>
                    <li><strong>Power Factor &amp; Harmonics:</strong> Switched-mode power supplies can inject non-linear harmonics into the utility grid. Facilities must comply with <em>IEEE 519</em> limits using Active Harmonic Filters (AHF) and power factor correction ($\text{PFC} > 0.99$).</li>
                    <li><strong>Battery Energy Storage Systems (BESS):</strong> Multi-megawatt-hour lithium-ion or sodium-ion BESS installations provide instant bridge power while reciprocating gas generators spin up during grid brownouts.</li>
                </ul>

                <h3>Module 7.3: Fleet Reliability, Silent Data Corruption (SDC) &amp; Automated Remediation</h3>
                <p>When operating a fleet of 100,000 accelerator dies, cluster-level Mean Time Between Failures (MTBF) drops precipitously according to the reciprocal law:</p>
                <div class="formula-box">
                    $$\text{MTBF}_{\text{cluster}} = \frac{\text{MTBF}_{\text{node}}}{N_{\text{nodes}}}$$
                </div>
                <p>If an individual server node exhibits an MTBF of 5,000 hours, a 100,000-GPU cluster experiences an unrecoverable hardware or link fault every <strong>3 minutes</strong>! Maintaining uptime requires:</p>
                <ul>
                    <li><strong>Silent Data Corruption (SDC) Canary Diagnostics:</strong> Microscopic gate-oxide breakdown or soft errors can alter matrix math calculations without throwing an exception. Automated canary tests verify ALU checksums periodically.</li>
                    <li><strong>Automated Cordon-and-Drain:</strong> Predictive telemetry tracks optical eye degradation and voltage droop spikes, automatically draining jobs and migrating training state before catastrophic failure occurs.</li>
                    <li><strong>In-Memory Checkpointing:</strong> Asynchronous tiering of weights to distributed NVMe fabric limits restart penalties to under 60 seconds.</li>
                </ul>
            </div>

            <!-- Lab 7 -->
            <div class="lab-card">
                <div class="lab-header">
                    <div class="lab-title">&#127981; 100k-GPU &amp; Megafab Console</div>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <div class="lab-ctrl-group">
                    <label>Accelerator Fleet Size: <span id="proGpuVal">64,000 GPUs</span></label>
                    <input type="range" id="proGpuSlider" min="10000" max="120000" step="10000" value="64000" oninput="updateProLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Grid Substation Capacity: <span id="proSubVal">400 MW</span></label>
                    <input type="range" id="proSubSlider" min="100" max="1000" step="50" value="400" oninput="updateProLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Facility Target PUE: <span id="proPueVal">1.12</span></label>
                    <input type="range" id="proPueSlider" min="1.05" max="1.45" step="0.01" value="1.12" oninput="updateProLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Node MTBF: <span id="proMtbfVal">3,000 Hours</span></label>
                    <input type="range" id="proMtbfSlider" min="1000" max="8000" step="500" value="3000" oninput="updateProLab()">
                </div>
                <div class="lab-ctrl-group">
                    <label>Auto-Remediation Speed: <span id="proFailoverVal">3 Minutes</span></label>
                    <input type="range" id="proFailoverSlider" min="1" max="20" step="1" value="3" oninput="updateProLab()">
                </div>
                <div class="lab-display">
                    <div class="lab-row">
                        <span>Total Campus Power Draw:</span>
                        <span id="proTotalPwr">71.68 MW</span>
                    </div>
                    <div class="lab-row">
                        <span>Daily Node Failures:</span>
                        <span id="proFailures">512 events / day</span>
                    </div>
                    <div class="lab-row">
                        <span>Lost Compute Work:</span>
                        <span id="proLostHours">25.6 GPU-hrs/day</span>
                    </div>
                    <div class="lab-row">
                        <span>Effective Cluster Uptime:</span>
                        <span id="proUptime">99.96 %</span>
                    </div>
                    <div class="lab-row">
                        <span>Resilience Rating:</span>
                        <span id="proVerdict" style="color:#8fd400;">TIER-4 HYPERSCALE (MISSION CRITICAL)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 7 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128221; Level 7 Knowledge Check</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>
            <div class="question-block" data-q="pro1">
                <div class="question-text">1. Why must semiconductor megafab waffle slabs satisfy VC-E ($3\,\mu\text{m/s}$) and VC-G ($0.75\,\mu\text{m/s}$) vibration criteria?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, false)">A) To keep cleanroom floor tiles from cracking under technician foot traffic.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, true)">B) High-NA EUV lithography tools align patterns with sub-nanometer overlay accuracy; acoustic or ground micro-vibrations blur exposure imaging.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">C) To prevent liquid chemical lines from frothing.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 3, false)">D) It is an architectural code requirement for earthquake insurance only.</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="question-block" data-q="pro2">
                <div class="question-text">2. In a 100,000-accelerator datacenter where each node has an individual MTBF of 4,000 hours, approximately how often does a node fail?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, false)">A) Once every 4,000 hours.</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, true)">B) Once every 0.04 hours ($\sim 2.4\text{ minutes}$), requiring automated cordon-and-drain remediation.</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">C) Once every 24 hours.</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 3, false)">D) Failures never occur due to redundant power supplies.</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="question-block" data-q="pro3">
                <div class="question-text">3. What is Silent Data Corruption (SDC) in AI hardware and how do hyperscale operators mitigate it?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, false)">A) It is when a sound card stops playing audio during cluster operation.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, false)">B) It is when network cables disconnect quietly without making a click sound.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, true)">C) It is an undetected mathematical error in ALU execution that bypasses parity checks; operators run periodic background canary tests to detect and isolate degraded silicon.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 3, false)">D) It is hard drive wear that can only be fixed by replacing the entire server chassis.</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <!-- Level 7 Completion Badge & Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <a href="/request-assessment/" class="cta-header-btn" style="display:inline-block;">Request Architecture &amp; Facilities Assessment &rarr;</a>
            </div>

            <div class="mastery-badge-box" id="badge-pro">
                <div class="badge-icon">&#127942;</div>
                <div class="badge-title">Distinguished Semiconductor Infrastructure &amp; Hyperscale Fellow!</div>
                <div class="badge-sub">Exceptional mastery! You have completed the entire CFS Semiconductor Infrastructure curriculum from Level 1 to Level 7!</div>
            </div>

            <div class="cert-card">
                <div class="cert-title">&#127891; Level 7 Certification: Hyperscale Infrastructure Architect</div>
                <p class="cert-desc">Score 2 or more correct answers on the Level 7 Quiz to earn your official Hyperscale Infrastructure Architect Certificate!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(7)">Claim Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Footer -->
<footer class="footer">
    <div style="margin-bottom:1rem;">
        <a href="/">CFS Platform</a> &bull;
        <a href="/materials.php">Materials</a> &bull;
        <a href="/devices.php">Device</a> &bull;
        <a href="/chipdesign.php">Chip Design</a> &bull;
        <a href="/wafermanufacturing.php">Wafer Manufacturing</a> &bull;
        <a href="/infrastructure.php" style="color:#76b900;font-weight:750;">Infrastructure</a> &bull;
        <a href="/ai.php">AI</a> &bull;
        <a href="/llm.php">LLM</a> &bull;
        <a href="/applications.php">Applications</a> &bull;
        <a href="/agentplatform.php">Agent Platform</a> &bull;
        <a href="/sandstosilicon.php">From Sands to Silicon</a> &bull;
        <a href="/interconnect.php">Interconnect</a> &bull;
        <a href="/placeroute.php">Place &amp; Route</a> &bull;
        <a href="/glossary.php">Technical Glossary</a> &bull;
        <a href="/request-assessment/">Engineering Assessment</a>
    </div>
    <p>&copy; 2026 Chip Foundry Services. All rights reserved. Open-access semiconductor engineering &amp; infrastructure workforce development.</p>
</footer>

<!-- Interactive Labs, Quizzes & Certificate Logic -->
<script>
// Level Tab Switching
function switchLevel(levelKey) {
    document.querySelectorAll('.level-section').forEach(sec => sec.classList.remove('active'));
    document.querySelectorAll('.level-tab-btn').forEach(btn => btn.classList.remove('active'));

    const sec = document.getElementById('level-' + levelKey);
    if (sec) sec.classList.add('active');

    const btn = Array.from(document.querySelectorAll('.level-tab-btn')).find(b => b.getAttribute('onclick') && b.getAttribute('onclick').includes(levelKey));
    if (btn) btn.classList.add('active');

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Lab 1: Clean Air & Chip Radiator
function updateElemLab() {
    const cfm = parseInt(document.getElementById('elemFanSlider').value, 10);
    const layers = parseInt(document.getElementById('elemFilterSlider').value, 10);
    const heat = parseInt(document.getElementById('elemHeatSlider').value, 10);
    const coolingType = document.getElementById('elemCoolSelect').value;

    document.getElementById('elemFanVal').innerText = cfm + ' CFM';
    document.getElementById('elemFilterVal').innerText = layers + ' Layer' + (layers > 1 ? 's' : '');
    document.getElementById('elemHeatVal').innerText = heat + ' W';

    const efficiency = (100 - Math.pow(0.1, layers)).toFixed(layers >= 3 ? 3 : 2);
    const particles = Math.max(1, Math.round(1000 / (cfm * Math.pow(2, layers))));

    // Temperature modeling
    const thermalResistance = coolingType === 'liquid' ? 0.08 : 0.22;
    const temp = Math.round(22 + (heat * thermalResistance * (500 / cfm)));

    document.getElementById('elemDustEfficiency').innerText = efficiency + ' %';
    document.getElementById('elemDustCount').innerText = particles + ' particles/m³';
    document.getElementById('elemChipTemp').innerText = temp + ' °C';

    const healthElem = document.getElementById('elemHealthStatus');
    if (temp <= 50 && particles <= 20) {
        healthElem.innerText = 'Frosty & Clean (Optimal Operation)';
        healthElem.style.color = '#8fd400';
    } else if (temp <= 75) {
        healthElem.innerText = 'Warm Operation (Acceptable Margin)';
        healthElem.style.color = '#fbbf24';
    } else {
        healthElem.innerText = 'Thermal Overheat Risk! (Increase Fan/Liquid)';
        healthElem.style.color = '#ef4444';
    }
}

// Lab 2: Datacenter Power & Optical Link
function updateMidLab() {
    const nodes = parseInt(document.getElementById('midNodesSlider').value, 10);
    const pwr = parseInt(document.getElementById('midPwrSlider').value, 10);
    const dist = parseInt(document.getElementById('midDistSlider').value, 10);
    const cable = document.getElementById('midCableSelect').value;

    document.getElementById('midNodesVal').innerText = nodes + ' Nodes';
    document.getElementById('midPwrVal').innerText = pwr + ' W';
    document.getElementById('midDistVal').innerText = dist + ' m';

    const totalKw = ((nodes * pwr) / 1000).toFixed(1);
    const busbarAmps = ((nodes * pwr) / 48).toFixed(1);

    let lossDb = 0;
    let ber = '1e-12';
    if (cable === 'copper') {
        lossDb = (dist * 1.8).toFixed(1);
        ber = dist > 5 ? '1e-5 (Unusable)' : (dist > 3 ? '1e-8 (Marginal)' : '1e-12 (Optimal)');
    } else {
        lossDb = (0.5 + dist * 0.02).toFixed(1);
        ber = '1e-12 (Optimal Single-Mode)';
    }

    document.getElementById('midRackPower').innerText = totalKw + ' kW';
    document.getElementById('midBusbarCurrent').innerText = busbarAmps + ' Amps';
    document.getElementById('midSignalLoss').innerText = '-' + lossDb + ' dB';
    document.getElementById('midBerStatus').innerText = ber;

    const breakerElem = document.getElementById('midBreakerStatus');
    const maxRackPwr = 40.0; // kW
    const utilPct = Math.round((parseFloat(totalKw) / maxRackPwr) * 100);
    if (utilPct <= 80) {
        breakerElem.innerText = 'Safe Margin (' + utilPct + '% Capacity)';
        breakerElem.style.color = '#8fd400';
    } else if (utilPct <= 100) {
        breakerElem.innerText = 'Warning: High Load (' + utilPct + '% Capacity)';
        breakerElem.style.color = '#fbbf24';
    } else {
        breakerElem.innerText = 'TRIPPED: Overcurrent Exceeded (' + utilPct + '%)';
        breakerElem.style.color = '#ef4444';
    }
}

// Lab 3: PUE & PAM4 Eye-Diagram
function updateHighLab() {
    const itMw = parseFloat(document.getElementById('highItSlider').value);
    const coolArch = document.getElementById('highCoolSelect').value;
    const channelLoss = parseFloat(document.getElementById('highLossSlider').value);
    const dfeTaps = parseInt(document.getElementById('highDfeSlider').value, 10);

    document.getElementById('highItVal').innerText = itMw.toFixed(0) + ' MW';
    document.getElementById('highLossVal').innerText = channelLoss.toFixed(0) + ' dB';
    document.getElementById('highDfeVal').innerText = dfeTaps + ' Taps';

    let pue = 1.15;
    if (coolArch === 'chiller') pue = 1.55;
    else if (coolArch === 'immersion') pue = 1.05;

    const totalMw = (itMw * pue).toFixed(2);
    const overheadMw = (parseFloat(totalMw) - itMw).toFixed(2);

    // Eye height margin model
    const baseEye = 120; // mV
    const eqBoost = dfeTaps * 6.5;
    const eyeHeight = Math.max(0, Math.round(baseEye + channelLoss * 3.2 + eqBoost));

    document.getElementById('highOverheadPower').innerText = overheadMw + ' MW';
    document.getElementById('highTotalPower').innerText = totalMw + ' MW';
    document.getElementById('highPueVal').innerText = pue.toFixed(2);
    document.getElementById('highEyeMargin').innerText = eyeHeight + ' mV';

    const serdesElem = document.getElementById('highSerdesStatus');
    if (eyeHeight >= 40) {
        serdesElem.innerText = 'PASS (Error-Free / FEC Correctable)';
        serdesElem.style.color = '#8fd400';
    } else if (eyeHeight >= 20) {
        serdesElem.innerText = 'MARGINAL (Heavy FEC Intervention)';
        serdesElem.style.color = '#fbbf24';
    } else {
        serdesElem.innerText = 'FAIL (Eye Closed / Link Disruption)';
        serdesElem.style.color = '#ef4444';
    }
}

// Lab 4: Multiphase VRM & PDN Target Impedance
function updateColLab() {
    const vcore = parseFloat(document.getElementById('colVcoreSlider').value);
    const stepI = parseFloat(document.getElementById('colStepSlider').value);
    const rippleMv = parseFloat(document.getElementById('colRippleSlider').value);
    const phases = parseInt(document.getElementById('colPhasesSlider').value, 10);
    const cap = parseInt(document.getElementById('colCapSlider').value, 10);

    document.getElementById('colVcoreVal').innerText = vcore.toFixed(2) + ' V';
    document.getElementById('colStepVal').innerText = stepI.toFixed(0) + ' A';
    document.getElementById('colRippleVal').innerText = rippleMv.toFixed(0) + ' mV (' + ((rippleMv / (vcore * 1000)) * 100).toFixed(1) + '%)';
    document.getElementById('colPhasesVal').innerText = phases + ' Phases';
    document.getElementById('colCapVal').innerText = cap + ' µF';

    const zTargetMicro = ((rippleMv / stepI) * 1000).toFixed(1);
    const phaseCurrent = (stepI / phases).toFixed(1);

    // Peak droop modeling with capacitor bank damping
    const droopMv = ((stepI * 0.08) * (2000 / cap) * (16 / phases)).toFixed(1);
    const resFreqMhz = (1000 / Math.sqrt(cap * 0.5)).toFixed(2);

    document.getElementById('colZtarget').innerText = zTargetMicro + ' µΩ';
    document.getElementById('colPhaseCurrent').innerText = phaseCurrent + ' A / Phase';
    document.getElementById('colPeakDroop').innerText = droopMv + ' mV';
    document.getElementById('colResFreq').innerText = resFreqMhz + ' MHz';

    const verdElem = document.getElementById('colVerdict');
    if (parseFloat(droopMv) <= rippleMv) {
        verdElem.innerText = 'PASS (Timing Closed / PDN Compliant)';
        verdElem.style.color = '#8fd400';
    } else {
        verdElem.innerText = 'FAIL (Excessive Undershoot > ' + rippleMv + ' mV)';
        verdElem.style.color = '#ef4444';
    }
}

// Lab 5: AI Supercluster All-Reduce Engine
function updateMasLab() {
    const gpus = parseInt(document.getElementById('masGpuSlider').value, 10);
    const bwGbps = parseInt(document.getElementById('masBwSlider').value, 10);
    const bufMb = parseInt(document.getElementById('masBufSlider').value, 10);
    const netType = document.getElementById('masNetSelect').value;

    document.getElementById('masGpuVal').innerText = gpus.toLocaleString() + ' GPUs';
    document.getElementById('masBwVal').innerText = bwGbps + ' Gbps';
    document.getElementById('masBufVal').innerText = bufMb + ' MB';

    let effMultiplier = 1.0;
    if (netType === 'oversub') effMultiplier = 0.65;
    else if (netType === 'hierarchical') effMultiplier = 1.15;

    const bisectionTbps = ((gpus * bwGbps) / 2000).toFixed(1);
    const baseTimeMs = (2 * (bufMb * 8) / (bwGbps / 1000)) / effMultiplier;
    const latencyPerIteration = (baseTimeMs * (1 + Math.log2(gpus) * 0.04)).toFixed(1);
    const commRatio = ((parseFloat(latencyPerIteration) / (parseFloat(latencyPerIteration) + 90)) * 100).toFixed(1);
    const scalingEff = Math.max(40, Math.min(99, Math.round(100 - parseFloat(commRatio)))).toFixed(1);

    document.getElementById('masBisectionBw').innerText = bisectionTbps + ' Tbps';
    document.getElementById('masAllReduceTime').innerText = latencyPerIteration + ' ms';
    document.getElementById('masCommRatio').innerText = commRatio + ' %';
    document.getElementById('masScalingEff').innerText = scalingEff + ' %';

    const congElem = document.getElementById('masCongestion');
    if (netType === 'hierarchical' || (netType === 'fattree' && bwGbps >= 800)) {
        congElem.innerText = 'OPTIMAL (Zero Tail Queuing & Rail Aligned)';
        congElem.style.color = '#8fd400';
    } else if (netType === 'fattree') {
        congElem.innerText = 'MODERATE (Standard ECMP Load)';
        congElem.style.color = '#38bdf8';
    } else {
        congElem.innerText = 'CONGESTION RISK (Oversubscription Bottleneck)';
        congElem.style.color = '#ef4444';
    }
}

// Lab 6: CPO Budget & BSPDN Engine
function updatePhdLab() {
    const laserDbm = parseFloat(document.getElementById('phdLaserSlider').value);
    const couplerLoss = parseFloat(document.getElementById('phdCouplerSlider').value);
    const wdmCh = parseInt(document.getElementById('phdWdmSlider').value, 10);
    const pdnType = document.getElementById('phdPdnSelect').value;

    document.getElementById('phdLaserVal').innerText = (laserDbm > 0 ? '+' : '') + laserDbm.toFixed(1) + ' dBm';
    document.getElementById('phdCouplerVal').innerText = couplerLoss.toFixed(1) + ' dB / Facet';
    document.getElementById('phdWdmVal').innerText = wdmCh + ' λ (' + (wdmCh * 0.2).toFixed(1) + ' Tbps)';

    const modLoss = 2.5; // dB
    const demuxLoss = 1.8; // dB
    const fiberLoss = 0.5; // dB
    const rxPower = laserDbm - (couplerLoss * 2) - modLoss - demuxLoss - fiberLoss;
    const rxSensitivity = -12.0; // dBm
    const margin = (rxPower - rxSensitivity).toFixed(1);

    const energyPj = (1.6 + (couplerLoss * 0.4)).toFixed(1);
    const isBackside = pdnType === 'backside';
    const irDropMv = isBackside ? 18.5 : 56.0;
    const areaGain = isBackside ? '+16.5 % Reclaimed' : '0.0 % (Frontside Base)';

    document.getElementById('phdRxMargin').innerText = (margin >= 0 ? '+' : '') + margin + ' dB (' + (margin >= 3 ? 'Clean' : 'Marginal') + ')';
    document.getElementById('phdEnergyVal').innerText = energyPj + ' pJ / bit';
    document.getElementById('phdIrDrop').innerText = irDropMv.toFixed(1) + ' mV (' + (isBackside ? '2.4%' : '7.0%') + ')';
    document.getElementById('phdAreaGain').innerText = areaGain;

    const signoffElem = document.getElementById('phdSignoff');
    if (parseFloat(margin) >= 3.0 && isBackside) {
        signoffElem.innerText = 'PASSED (Zero Bit Errors & Full Tape-Out Sign-Off)';
        signoffElem.style.color = '#8fd400';
    } else if (parseFloat(margin) >= 1.0) {
        signoffElem.innerText = 'CONDITIONAL PASS (Tight Optical Margin)';
        signoffElem.style.color = '#fbbf24';
    } else {
        signoffElem.innerText = 'FAILED (Insufficient Photodetector Margin)';
        signoffElem.style.color = '#ef4444';
    }
}

// Lab 7: 100k-GPU & Megafab Console
function updateProLab() {
    const gpus = parseInt(document.getElementById('proGpuSlider').value, 10);
    const subMw = parseInt(document.getElementById('proSubSlider').value, 10);
    const pue = parseFloat(document.getElementById('proPueSlider').value);
    const mtbf = parseInt(document.getElementById('proMtbfSlider').value, 10);
    const failoverMin = parseInt(document.getElementById('proFailoverSlider').value, 10);

    document.getElementById('proGpuVal').innerText = gpus.toLocaleString() + ' GPUs';
    document.getElementById('proSubVal').innerText = subMw + ' MW';
    document.getElementById('proPueVal').innerText = pue.toFixed(2);
    document.getElementById('proMtbfVal').innerText = mtbf.toLocaleString() + ' Hours';
    document.getElementById('proFailoverVal').innerText = failoverMin + ' Minute' + (failoverMin > 1 ? 's' : '');

    const itPwrMw = (gpus * 1000) / 1e6; // 1kW per GPU system average
    const totalPwrMw = (itPwrMw * pue).toFixed(2);
    const dailyFailures = Math.round((gpus * 24) / mtbf);
    const lostGpuHours = ((dailyFailures * (failoverMin / 60) * 8)).toFixed(1);
    const uptimePct = (100 - (parseFloat(lostGpuHours) / (gpus * 24)) * 100).toFixed(3);

    document.getElementById('proTotalPwr').innerText = totalPwrMw + ' MW';
    document.getElementById('proFailures').innerText = dailyFailures + ' events / day';
    document.getElementById('proLostHours').innerText = lostGpuHours + ' GPU-hrs/day';
    document.getElementById('proUptime').innerText = uptimePct + ' %';

    const verdElem = document.getElementById('proVerdict');
    if (parseFloat(totalPwrMw) > subMw) {
        verdElem.innerText = 'GRID DEFICIT: Power Demand (' + totalPwrMw + ' MW) Exceeds Substation (' + subMw + ' MW)';
        verdElem.style.color = '#ef4444';
    } else if (parseFloat(uptimePct) >= 99.95) {
        verdElem.innerText = 'TIER-4 HYPERSCALE (MISSION CRITICAL 99.999% CAPABLE)';
        verdElem.style.color = '#8fd400';
    } else {
        verdElem.innerText = 'ACCEPTABLE TIER-3 (Optimize Failover Orchestration)';
        verdElem.style.color = '#fbbf24';
    }
}

// 21 Detailed Quiz Explanations
const quizExplanations = {
    elem1: {
        true: "Correct! Wires on advanced microchips are thousands of times thinner than a dust speck; one dust particle creates open circuits or catastrophic shorts.",
        false: "Dust particles are massive relative to nanometer-scale metal wires on chips, bridging or severing electrical pathways and destroying the die."
    },
    elem2: {
        true: "Correct! Ultra-Pure Water (UPW) has virtually all ionic minerals and contaminants stripped away, so it cannot conduct electricity or leave residue.",
        false: "UPW is purified to extreme deionization (18.2 MΩ·cm) so that no ions remain to conduct current or corrode delicate wafer materials."
    },
    elem3: {
        true: "Correct! Water has a volumetric heat capacity over 3,000 times higher than air, whisking away vast amounts of transistor heat rapidly.",
        false: "Because water has a very high specific heat capacity ($C_p = 4,184\\text{ J/(kg}\\cdot\\text{K)}$), liquid loops remove heat far more efficiently than air."
    },
    middle1: {
        true: "Correct! ISO Class 1 limits particles $\\ge 0.1\\,\\mu\\text{m}$ to $\\le 10/\\text{m}^3$, whereas ISO Class 5 allows up to $3,520/\\text{m}^3$.",
        false: "ISO cleanroom rankings are logarithmic; Class 1 is the cleanest standard on Earth, permitting only 10 particles/m³ compared to thousands in Class 5."
    },
    middle2: {
        true: "Correct! Distributing power at 48V instead of 12V cuts current by 4x. Because resistive power loss is $P_{loss} = I^2 R$, loss drops by $(1/4)^2 = 1/16$ (93.75% reduction!).",
        false: "Higher voltage reduces current for a given power level ($P = V \\cdot I$). Less current means drastically lower $I^2R$ heat dissipation in busbars."
    },
    middle3: {
        true: "Correct! High-frequency SerDes electrical signals attenuate severely in copper due to skin effect and dielectric loss, whereas optical fiber transmits light pulses with negligible loss over hundreds of meters.",
        false: "Copper cables suffer exponential signal loss above 50 GHz over distance, while silica glass fiber optics preserve signal integrity across datacenter halls."
    },
    high1: {
        true: "Correct! $\\text{PUE} = \\frac{\\text{Total Facility Power}}{\\text{IT Power}} = \\frac{20 + 4}{20} = 1.20$.",
        false: "PUE is the ratio of total energy entering the datacenter divided by the IT compute energy: $(20 + 4) / 20 = 1.20$."
    },
    high2: {
        true: "Correct! PAM4 carries 2 bits per symbol to halve the Nyquist frequency for a given data rate, but packing 4 levels into the same voltage swing incurs a $\\sim 9.5\\,\\text{dB}$ SNR loss.",
        false: "By packing 4 voltage states into each symbol, PAM4 halves bandwidth requirements but shrinks vertical eye height to $1/3$, requiring advanced DSP equalization."
    },
    high3: {
        true: "Correct! Silane ($SiH_4$) is pyrophoric and ignites spontaneously in oxygen; double-containment piping with nitrogen purge ensures immediate leak detection before atmospheric contact.",
        false: "Pyrophoric fab gases like silane catch fire upon contact with air; coaxial stainless steel lines ensure that any micro-leak is contained safely."
    },
    college1: {
        true: "Correct! Target impedance is $Z_{\\text{target}} = \\frac{\\Delta V_{\\text{allowed}}}{\\Delta I_{\\text{step}}} = \\frac{0.030\\,\\text{V}}{600\\,\\text{A}} = 50\\,\\mu\\Omega$.",
        false: "Ohm's Law dictates that to restrict voltage droop to $30\\,\\text{mV}$ during a $600\\,\\text{A}$ transient load step, the PDN impedance cannot exceed $30\\text{ mV} / 600\\text{ A} = 50\\,\\mu\\Omega$."
    },
    college2: {
        true: "Correct! Water self-ionizes ($H_2O \\rightleftharpoons H^+ + OH^-$) with equilibrium constant $K_w = 1.0 \\times 10^{-14}$, setting an intrinsic physical resistivity limit of $18.24\\,\\text{M}\\Omega\\cdot\\text{cm}$ at $25^\\circ\\text{C}$.",
        false: "Even in the total absence of impurities, water's spontaneous dissociation into hydronium and hydroxide ions creates a baseline conductivity limiting resistivity to $18.24\\,\\text{M}\\Omega\\cdot\\text{cm}$."
    },
    college3: {
        true: "Correct! CXL.mem enables direct byte-addressable, cache-coherent load/store operations on memory devices across the PCIe bus, eliminating DMA driver and OS page-fault overhead.",
        false: "CXL.mem allows the CPU and GPU memory controllers to treat external expansion and pooled memory as part of their coherent physical address space."
    },
    master1: {
        true: "Correct! Each node transfers $\\frac{P-1}{P}M$ bytes during Reduce-Scatter and another $\\frac{P-1}{P}M$ bytes during All-Gather, totaling $2 \\cdot \\frac{P-1}{P}M$ bytes.",
        false: "Ring All-Reduce partitions the tensor into $P$ chunks. Each node transmits $(P-1)/P \\cdot M$ in the reduce phase and the same in the gather phase, totaling $2(P-1)/P \\cdot M$ bytes."
    },
    master2: {
        true: "Correct! While convective coefficient $h \\propto 1/D_h$, laminar pressure drop follows the Hagen-Poiseuille equation scaling as $\\Delta P \\propto 1/D_h^3$, causing pump power penalties to outstrip thermal gains.",
        false: "Shrinking channel dimensions past the optimal point causes hydraulic resistance to explode cubically ($1/D_h^3$), requiring excessive pumping pressure that can rupture cold plates."
    },
    master3: {
        true: "Correct! UGAL measures queue occupancy on local switch buffers and switches between minimal and non-minimal routing through intermediate groups to prevent global link saturation.",
        false: "Dragonfly relies on UGAL to dynamically load-balance traffic across alternative paths when direct inter-group links become bottlenecked."
    },
    phd1: {
        true: "Correct! Co-Packaged Optics places the silicon photonics engine adjacent to the compute ASIC on the same substrate, bypassing lossy copper motherboard traces and eliminating power-hungry retimer DSPs.",
        false: "CPO achieves sub-3 pJ/bit by slashing the electrical trace length between the compute core and the optical modulator to millimeters, eliminating high-frequency transmission line losses."
    },
    phd2: {
        true: "Correct! Building low-resistance power rails on the wafer backside decouples power delivery from signal wiring, reclaiming $15\\text{--}20\\%$ cell area and eliminating $IR$-drop violations.",
        false: "Backside Power Delivery (BSPDN) routes thick power rails on the bottom of the wafer, freeing top metal layers for signals and drastically reducing resistive supply droop."
    },
    phd3: {
        true: "Correct! Subthreshold swing is proportional to temperature ($SS \\propto k_B T / q$). At $77\\,\\text{K}$, $SS$ sharpens to $< 20\\,\\text{mV/decade}$, enabling supply voltage scaling down to $0.35\\,\\text{V}$ without leakage penalties.",
        false: "Cryogenic temperatures suppress thermal carrier fluctuations, enabling transistors to switch sharply between ON and OFF states with minute voltage swings."
    },
    pro1: {
        true: "Correct! High-NA EUV lithography achieves sub-nanometer overlay accuracy; any ground vibration exceeding VC-G ($0.75\\,\\mu\\text{m/s}$) blurs laser exposure and causes catastrophic yield loss.",
        false: "EUV scanners require near-zero structural vibration (VC-E/VC-G criteria) so that multi-axis laser interferometers can position the wafer chuck with nanometer repeatability."
    },
    pro2: {
        true: "Correct! Cluster MTBF is $\\frac{\\text{Node MTBF}}{N} = \\frac{4,000\\,\\text{hours}}{100,000} = 0.04\\,\\text{hours} = 2.4\\,\\text{minutes}$ between server interruptions.",
        false: "In massive scale-out clusters, individual node MTBF divides by node count: with 100,000 nodes at 4,000 hours MTBF, a fault occurs roughly every 2.4 minutes."
    },
    pro3: {
        true: "Correct! Silent Data Corruption (SDC) produces subtle arithmetic inaccuracies without raising hardware exceptions; continuous canary verification detects corrupted cores before corrupted weights spoil model convergence.",
        false: "SDC escapes standard parity and error-correcting codes; hyperscale operators run deterministic mathematical sanity checks (canaries) to discover and cordon off faulty arithmetic units."
    }
};

const quizScores = { elem: 0, middle: 0, high: 0, college: 0, master: 0, phd: 0, pro: 0 };
const answeredQ = {};

function checkQuiz(qId, selectedIdx, isCorrect) {
    if (answeredQ[qId]) return;
    answeredQ[qId] = true;

    const levelKey = qId.replace(/[0-9]/g, '');
    const qBlock = document.querySelector(`[data-q="${qId}"]`);
    if (!qBlock) return;
    const btns = qBlock.querySelectorAll('.option-btn');

    btns.forEach((btn, idx) => {
        btn.disabled = true;
        if (idx === selectedIdx) {
            btn.classList.add(isCorrect ? 'correct' : 'incorrect');
        }
    });

    const expl = document.getElementById('expl-' + qId);
    if (expl && quizExplanations[qId]) {
        expl.innerText = quizExplanations[qId][isCorrect];
        expl.className = 'explanation-box show ' + (isCorrect ? 'correct' : 'incorrect');
    }

    if (isCorrect) {
        quizScores[levelKey] = (quizScores[levelKey] || 0) + 1;
    }

    const scoreBadge = document.getElementById(levelKey + 'Score');
    if (scoreBadge) {
        scoreBadge.innerText = `Score: ${quizScores[levelKey]} / 3`;
    }

    if (quizScores[levelKey] >= 2) {
        const badgeBox = document.getElementById('badge-' + levelKey);
        if (badgeBox) badgeBox.classList.add('show');
    }
}

// Certificate Generation
const certData = {
    "1": { "title": "Junior Infrastructure Explorer", "sub": "Level 1 Certificate", "desc": "Awarded for successfully mastering The Mega-Power & Clean City for Chips (Cleanroom Air & Chip Cooling)." },
    "2": { "title": "Cleanroom & Network Apprentice", "sub": "Level 2 Certificate", "desc": "Awarded for successfully mastering Cleanroom Classifications, 48V Power Distribution & Optical Interconnects." },
    "3": { "title": "Datacenter Thermal & Signals Specialist", "sub": "Level 3 Certificate", "desc": "Awarded for successfully mastering Datacenter Thermodynamics, PUE Modeling, PAM4 Signal Integrity & Gas Abatement." },
    "4": { "title": "Facilities & Power Delivery Engineer", "sub": "Level 4 Certificate", "desc": "Awarded for successfully mastering Multiphase VRM PDN Design, Target Impedance, UPW Chemistry & CXL 3.0 Architecture." },
    "5": { "title": "AI Supercomputing Systems Master", "sub": "Level 5 Certificate", "desc": "Awarded for successfully mastering AI Supercluster Topologies, Liquid Cold Plate Dynamics & Collective Communication Scaling." },
    "6": { "title": "Distinguished Infrastructure Scientist", "sub": "Level 6 Certificate", "desc": "Awarded for successfully mastering Silicon Photonics, Co-Packaged Optics, Backside Power Delivery & Cryogenic CMOS Physics." },
    "7": { "title": "Hyperscale Infrastructure Architect", "sub": "Level 7 Certificate", "desc": "Awarded for successfully mastering Megafab Sub-Fab Architecture, VC-G Vibration Isolation, Gigawatt Substations & Fleet Reliability." }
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
    var hash = 'CFS-INFRA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Initialization on DOMContentLoaded
window.addEventListener('DOMContentLoaded', () => {
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ],
            throwOnError: false
        });
    }

    // Initialize all 7 interactive labs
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-INFRA-L1-00000000-VERIFIED</div>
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
</body>
</html>
