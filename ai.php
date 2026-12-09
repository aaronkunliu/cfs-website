<?php
// CFS Artificial Intelligence (AI)
// Standalone masterclasses from Level 1 to Level 7, up to Principal AI Silicon Architects.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Artificial Intelligence (AI) | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Artificial Intelligence (AI): comprehensive masterclasses & interactive silicon accelerator labs from Level 1 to Level 7 and hyperscale foundation model architects. Perceptrons, gradient descent, systolic arrays, FP8/BF16 precision, tensor cores, Roofline model, FlashAttention, and 3D parallel clusters.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/ai.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Artificial Intelligence (AI) | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering deep learning theory and specialized AI silicon acceleration from elementary robot puppies to PhD FlashAttention kernel tiling and trillion-parameter 3D parallel clusters.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/ai.php">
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
            background: rgba(118,185,0, 0.15); color: #8fd400;
            border: 1px solid rgba(118,185,0, 0.35);
            font-size: 0.8rem; font-weight: 700;
            padding: 5px 14px; border-radius: 9999px; margin-bottom: 1.2rem;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .hero h1 {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 850; letter-spacing: -0.03em; line-height: 1.15;
            margin-bottom: 1rem; color: #fff;
        }
        .hero h1 span {
            background: linear-gradient(135deg, #76b900 0%, #38bdf8 50%, #a855f7 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p {
            max-width: 820px; margin: 0 auto 2rem;
            font-size: 1.12rem; color: #a3a3a3; line-height: 1.65;
        }

        /* Hero Metrics Grid */
        .hero-metrics {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px; max-width: 960px; margin: 0 auto;
        }
        .metric-card {
            background: #111111; border: 1px solid #2a2a2a; border-radius: 10px;
            padding: 16px; text-align: center;
        }
        .metric-num { font-size: 1.8rem; font-weight: 800; color: #38bdf8; margin-bottom: 4px; }
        .metric-lbl { font-size: 0.85rem; color: #a3a3a3; text-transform: uppercase; letter-spacing: 0.04em; }

        /* Level Tabs Navigation */
        .levels-nav-wrap {
            position: sticky; top: 64px; z-index: 990;
            background: rgba(0,0,0, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #2a2a2a;
            padding: 8px 16px;
        }
        .levels-nav {
            max-width: 1240px; margin: 0 auto;
            display: flex; gap: 8px; overflow-x: auto;
            scrollbar-width: thin; padding-bottom: 4px;
        }
        .level-tab-btn {
            background: #111111; border: 1px solid #2a2a2a;
            color: #a3a3a3; font-size: 0.86rem; font-weight: 600;
            padding: 8px 16px; border-radius: 8px; white-space: nowrap;
            cursor: pointer; transition: all 0.15s ease;
            display: flex; align-items: center; gap: 6px;
        }
        .level-tab-btn:hover { background: #2a2a2a; color: #fff; border-color: #3a3a3a; }
        .level-tab-btn.active {
            background: #76b900; color: #061814; font-weight: 750;
            border-color: #76b900; box-shadow: 0 0 16px rgba(118,185,0, 0.35);
        }

        /* Course Container & Grid */
        .course-container { max-width: 1240px; margin: 2rem auto; padding: 0 1.5rem; }
        .level-section { display: none; }
        .level-section.active { display: block; animation: fadeIn 0.25s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

        .level-hero-card {
            background: linear-gradient(135deg, #0d1522 0%, #0b1928 100%);
            border: 1px solid #2a2a2a; border-radius: 12px;
            padding: 24px; margin-bottom: 2rem; position: relative; overflow: hidden;
        }
        .level-badge-tag {
            font-size: 0.78rem; font-weight: 750; text-transform: uppercase;
            letter-spacing: 0.06em; color: #38bdf8; display: inline-block; margin-bottom: 8px;
        }
        .level-title { font-size: 1.85rem; font-weight: 800; color: #fff; margin-bottom: 8px; }
        .level-subtitle { font-size: 1.05rem; color: #a3a3a3; max-width: 860px; line-height: 1.6; }
        .level-meta-tags { display: flex; gap: 10px; margin-top: 14px; flex-wrap: wrap; }
        .meta-tag {
            font-size: 0.76rem; background: rgba(42,42,42, 0.7);
            border: 1px solid #3a3a3a; color: #d4d4d4;
            padding: 3px 10px; border-radius: 6px;
        }

        .level-grid {
            display: grid; grid-template-columns: 1.15fr 0.85fr;
            gap: 24px; align-items: start; margin-bottom: 2.5rem;
        }
        @media (max-width: 960px) {
            .level-grid { grid-template-columns: 1fr; }
        }

        /* Lecture Card (Left) */
        .lecture-card {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 28px;
        }
        .lecture-card h3 {
            font-size: 1.35rem; font-weight: 750; color: #38bdf8;
            margin: 22px 0 10px; padding-bottom: 6px; border-bottom: 1px solid #2a2a2a;
        }
        .lecture-card h3:first-child { margin-top: 0; }
        .lecture-card p { color: #d4d4d4; font-size: 0.98rem; margin-bottom: 14px; line-height: 1.65; }
        .lecture-card ul, .lecture-card ol { margin: 0 0 16px 22px; color: #d4d4d4; font-size: 0.96rem; }
        .lecture-card li { margin-bottom: 8px; line-height: 1.55; }
        .callout-box {
            background: rgba(118,185,0, 0.08); border-left: 4px solid #76b900;
            padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 18px 0;
            color: #d1fae5; font-size: 0.94rem;
        }
        .formula-callout {
            background: #111111; border: 1px solid #3a3a3a; border-radius: 8px;
            padding: 16px; margin: 18px 0; text-align: center;
        }
        .formula-callout .formula-desc {
            font-size: 0.82rem; color: #a3a3a3; text-transform: uppercase;
            letter-spacing: 0.05em; margin-bottom: 8px;
        }

        /* Interactive Lab Panel (Right) */
        .lab-panel {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 24px; position: sticky; top: 110px;
        }
        .lab-panel-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #2a2a2a;
        }
        .lab-panel-title { font-size: 1.15rem; font-weight: 750; color: #fff; display: flex; align-items: center; gap: 8px; }
        .lab-badge {
            font-size: 0.72rem; font-weight: 700; background: rgba(56, 189, 248, 0.15);
            color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 2px 8px; border-radius: 6px; text-transform: uppercase;
        }
        .lab-control { margin-bottom: 16px; }
        .lab-control label {
            display: flex; justify-content: space-between; font-size: 0.84rem;
            color: #a3a3a3; margin-bottom: 6px; font-weight: 500;
        }
        .lab-control label span.val-highlight { color: #38bdf8; font-weight: 700; font-family: monospace; }
        .lab-slider {
            width: 100%; height: 6px; background: #2a2a2a; border-radius: 3px;
            outline: none; -webkit-appearance: none; accent-color: #76b900;
        }
        .lab-slider::-webkit-slider-thumb {
            -webkit-appearance: none; width: 16px; height: 16px;
            border-radius: 50%; background: #76b900; cursor: pointer;
            box-shadow: 0 0 10px rgba(118,185,0, 0.6);
        }
        .lab-select {
            width: 100%; background: #111111; border: 1px solid #3a3a3a;
            color: #fff; padding: 8px 12px; border-radius: 6px; font-size: 0.88rem; outline: none;
        }
        .lab-readout-grid {
            display: grid; grid-template-columns: repeat(2, 1fr);
            gap: 10px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #2a2a2a;
        }
        .readout-card {
            background: #111111; border: 1px solid #2a2a2a; border-radius: 8px;
            padding: 10px; text-align: center;
        }
        .readout-card.full-width { grid-column: span 2; }
        .readout-card-lbl { font-size: 0.72rem; color: #a3a3a3; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px; }
        .readout-card-val { font-size: 1.15rem; font-weight: 750; color: #38bdf8; font-family: monospace; }
        .readout-card-val.status-good { color: #8fd400; }
        .readout-card-val.status-warn { color: #f59e0b; }
        .readout-card-val.status-danger { color: #ef4444; }

        /* Quiz & Assessment Section */
        .quiz-section {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 28px; margin-bottom: 2rem;
        }
        .quiz-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #2a2a2a;
        }
        .quiz-title { font-size: 1.35rem; font-weight: 800; color: #fff; }
        .quiz-score-badge {
            background: #111111; border: 1px solid #3a3a3a; color: #38bdf8;
            font-size: 0.84rem; font-weight: 700; padding: 5px 12px; border-radius: 6px;
        }
        .quiz-card {
            background: #111111; border: 1px solid #2a2a2a; border-radius: 8px;
            padding: 18px; margin-bottom: 16px;
        }
        .quiz-card:last-child { margin-bottom: 0; }
        .quiz-q-num { font-size: 0.78rem; font-weight: 750; color: #76b900; text-transform: uppercase; margin-bottom: 6px; }
        .quiz-question { font-size: 1rem; font-weight: 600; color: #fafafa; margin-bottom: 14px; line-height: 1.5; }
        .quiz-options { display: grid; gap: 8px; }
        .option-btn {
            background: #0f0f0f; border: 1px solid #3a3a3a; border-radius: 6px;
            padding: 10px 14px; color: #d4d4d4; font-size: 0.9rem; text-align: left;
            cursor: pointer; transition: all 0.15s; outline: none; line-height: 1.4;
        }
        .option-btn:hover:not(:disabled) { background: #2a2a2a; color: #fff; border-color: #555555; }
        .option-btn.correct { background: rgba(118,185,0, 0.25) !important; border-color: #76b900 !important; color: #8fd400 !important; font-weight: 650; }
        .option-btn.incorrect { background: rgba(239, 68, 68, 0.2) !important; border-color: #ef4444 !important; color: #fca5a5 !important; }
        .explanation-box {
            display: none; margin-top: 12px; padding: 12px 16px; border-radius: 6px;
            font-size: 0.88rem; line-height: 1.5;
        }
        .explanation-box.show { display: block; }
        .explanation-box.correct { background: rgba(118,185,0, 0.12); border-left: 4px solid #76b900; color: #d1fae5; }
        .explanation-box.incorrect { background: rgba(239, 68, 68, 0.12); border-left: 4px solid #ef4444; color: #fecaca; }

        /* Certificate Box */
        .cert-card {
            background: linear-gradient(135deg, #0d1522 0%, #111e33 100%);
            border: 1px solid #3a3a3a; border-radius: 12px;
            padding: 26px; text-align: center; margin-top: 2rem;
        }
        .cert-badge-tag { font-size: 0.76rem; font-weight: 750; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px; }
        .cert-card h4 { font-size: 1.45rem; font-weight: 800; color: #fff; margin-bottom: 8px; }
        .cert-card p { font-size: 0.94rem; color: #a3a3a3; max-width: 600px; margin: 0 auto 18px; }
        .cert-form { display: flex; gap: 10px; max-width: 480px; margin: 0 auto 18px; }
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
        .cert-input {
            flex: 1; background: #000000; border: 1px solid #3a3a3a;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
        .cert-btn {
            background: #76b900; border: none; color: #061814; font-weight: 750;
            padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: background 0.15s;
        }
        .cert-btn:hover { background: #0d8a6b; color: #fff; }
        .cert-box {
            display: none; background: #000000; border: 2px solid #f59e0b;
            border-radius: 10px; padding: 24px; max-width: 640px; margin: 20px auto 0;
            position: relative; box-shadow: 0 0 24px rgba(245, 158, 11, 0.2);
        }
        .cert-box.show { display: block; animation: fadeIn 0.3s ease-out; }
        .cert-box-title { font-size: 1.35rem; font-weight: 850; color: #f59e0b; letter-spacing: 0.02em; }
        .cert-box-sub { font-size: 0.8rem; color: #a3a3a3; text-transform: uppercase; margin-bottom: 14px; }
        .cert-box-name { font-size: 1.6rem; font-weight: 800; color: #fff; margin: 12px 0; border-bottom: 1px solid #2a2a2a; padding-bottom: 8px; }
        .cert-box-msg { font-size: 0.92rem; color: #d4d4d4; margin-bottom: 14px; line-height: 1.5; }
        .cert-box-date { font-size: 0.8rem; color: #8a8a8a; }

        /* Level 7 Mastery Badge */
        .mastery-badge-box {
            display: none; background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(56, 189, 248, 0.15) 100%);
            border: 2px solid #76b900; border-radius: 12px; padding: 24px;
            text-align: center; margin-top: 2rem; box-shadow: 0 0 30px rgba(118,185,0, 0.3);
        }
        .mastery-badge-box.show { display: block; animation: fadeIn 0.4s ease-out; }
        .badge-icon { font-size: 2.8rem; margin-bottom: 8px; }
        .badge-title { font-size: 1.6rem; font-weight: 850; color: #8fd400; margin-bottom: 4px; }
        .badge-sub { font-size: 0.94rem; color: #d4d4d4; max-width: 640px; margin: 0 auto 16px; }

        /* Bottom Footer */
        .footer {
            border-top: 1px solid #2a2a2a; background: #000000;
            padding: 2.5rem 1.5rem; text-align: center; font-size: 0.86rem; color: #8a8a8a;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }
        .footer-links { display: flex; justify-content: center; gap: 18px; margin-bottom: 14px; flex-wrap: wrap; }

        @media (max-width: 768px) {
            /* CFS-MOBILE: the desktop hub navigation is the
               photographed obstruction. Mobile visitors begin at the course. */
            .header { display: none !important; }
            html, body { max-width: 100%; overflow-x: hidden; }
            .hero { padding: 20px 16px 16px; text-align: left; }
            .hero-badge { margin-bottom: 12px; padding: 5px 10px; font-size: 0.68rem; }
            .hero h1 { margin-bottom: 10px; font-size: 2rem; line-height: 1.1; }
            .hero p { margin: 0 0 16px; font-size: 0.92rem; line-height: 1.5; }
            .hero-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .metric-card { padding: 10px; text-align: left; }
            .metric-num { font-size: 1.05rem; }
            .metric-lbl { font-size: 0.62rem; }
            .levels-nav-wrap { top: 0; padding: 8px 10px; }
            .course-container { margin: 0; padding: 18px 14px 44px; }
            .level-hero-card, .lecture-card, .lab-panel, .quiz-section, .cert-card { padding: 16px; }
            .level-title { font-size: 1.4rem; }
            .level-section, .level-grid, .lecture-card, .lab-panel { min-width: 0; max-width: 100%; }
            .level-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
            .lab-panel { position: static; }
            .formula-callout, .math-block { max-width: 100%; overflow-x: auto; }
            canvas, svg { max-width: 100%; height: auto; }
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


<!-- Top Sticky Header -->
<header class="header">
    <a href="/" class="header-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2a8 8 0 0 0-8 8c0 3.36 2.08 6.23 5 7.37V20a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2.63c2.92-1.14 5-4.01 5-7.37a8 8 0 0 0-8-8z"></path>
            <path d="M9 10h.01"></path>
            <path d="M15 10h.01"></path>
            <path d="M9.5 15a3.5 3.5 0 0 0 5 0"></path>
        </svg>
        <span>CFS Artificial Intelligence</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php">Infrastructure Univ</a>
        <a href="/ai.php" style="color:#76b900;font-weight:700;">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/systolic.php">Systolic Arrays</a>
        <a href="/kvcache.php">KV Cache</a>
        <a href="/request-assessment/" class="cta-header-btn">Request Assessment</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#129504; Specialized AI Silicon &amp; Deep Learning Curriculum</div>
    <h1>Artificial Intelligence</h1>
    <p>Comprehensive masterclasses and interactive silicon acceleration laboratories spanning 7 academic tiers from Level 1 fundamentals to Level 7 FlashAttention kernel tiling and hyperscale 3D parallel AI superclusters.</p>
    
    <div class="hero-metrics">
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Academic Levels</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Core Modules</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Interactive Labs</div>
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
            <h2 class="level-title">Teaching Computers to Think: What is AI?</h2>
            <p class="level-subtitle">Discover how computers learn like playful puppies, why math errors are like funny guessing games, and why special AI chips work like an army of 1,000 smart ants.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 35 Mins</span>
                <span class="meta-tag">&#128293; Kid &amp; Beginner Friendly</span>
                <span class="meta-tag">Puppy Brains</span>
                <span class="meta-tag">Reward Treats</span>
                <span class="meta-tag">AI Chips vs CPUs</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 1.1: The Robot Puppy &mdash; Rules vs Learning</h3>
                <p>In traditional computer programming, a human engineer types out every single rule by hand: <em>"If an animal has pointy ears, whiskers, and says meow, then it is a cat."</em> But what happens if the cat is sleeping, curled into a ball, or wearing a funny hat? The traditional program gets completely stuck because nobody wrote a rule for a cat in a hat!</p>
                <p><strong>Artificial Intelligence (AI)</strong> works differently. Instead of memorizing thousands of rigid rules, the computer learns just like a curious puppy. We show the computer thousands of photos of dogs, cats, cars, and trees, and the computer's digital brain discovers the secret patterns on its own!</p>
                <div class="callout-box">
                    <strong>Fun Fact:</strong> Just like human eyes take in millions of colors and shapes every second, an AI looks at an image as a giant grid of colored squares called <strong>pixels</strong>, looking for lines, curves, and furry textures!
                </div>

                <h3>Module 1.2: Treats &amp; Mistakes &mdash; The Loss Function</h3>
                <p>When you train a puppy to sit, you give it a tasty treat whenever it sits nicely. If it jumps on the sofa instead, you say "Oops!" and give no treat. Soon, the puppy realizes that sitting earns yummy snacks!</p>
                <p>An AI does the exact same thing using numbers! When the computer looks at a picture of a golden retriever and guesses "It is a dog!", we give it a mathematical high-five. But if it guesses "It is a blueberry muffin!", we give it an error score called <strong>Loss</strong>.</p>
                <div class="formula-callout">
                    <div class="formula-desc">The AI Puppy Goal</div>
                    $$\text{Mistakes (Loss)} \longrightarrow 0 \quad \text{and} \quad \text{Treats (Accuracy)} \longrightarrow 100\%$$
                </div>
                <p>The entire secret of training an AI is simple: keep playing the guessing game millions of times until the mistakes (loss) become as tiny as possible!</p>

                <h3>Module 1.3: Cheetahs vs Ants &mdash; Why AI Needs Special Chips</h3>
                <p>Every computer has a main processor called a <strong>CPU</strong> (Central Processing Unit). A CPU is like a lightning-fast cheetah: it can do very hard math problems one after another at blazing speed. If you give the cheetah 10 difficult homework problems, it finishes them in seconds!</p>
                <p>However, an AI doesn't need to solve one hard problem. When an AI processes an image, it needs to solve <strong>100,000 tiny, simple additions and multiplications all at the exact same millisecond</strong>! One cheetah cannot stand in 100,000 places at once.</p>
                <p>Engineers invented <strong>GPUs</strong> (Graphics Processing Units) and dedicated <strong>AI Accelerators</strong> (like Google TPUs and Apple Neural Engines). These chips are like an organized army of 1,000 smart ants! While each ant is smaller than a cheetah, all 1,000 ants work side-by-side at the same time to move a mountain of numbers in a fraction of a second!</p>
            </div>

            <!-- Lab 1 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128054; Lab 1: Puppy Vision &amp; Accuracy</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Training Dog Photos: <span class="val-highlight" id="elemPhotosVal">5,000 Photos</span></label>
                    <input type="range" class="lab-slider" id="elemPhotosSlider" min="100" max="50000" step="500" value="5000" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Treat Practice Rounds (Epochs): <span class="val-highlight" id="elemRoundsVal">20 Rounds</span></label>
                    <input type="range" class="lab-slider" id="elemRoundsSlider" min="1" max="100" step="1" value="20" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Distracting Background Noise: <span class="val-highlight" id="elemNoiseVal">10 %</span></label>
                    <input type="range" class="lab-slider" id="elemNoiseSlider" min="0" max="50" step="5" value="10" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Computer Hardware Processor:</label>
                    <select class="lab-select" id="elemChipSelect" onchange="updateElemLab()">
                        <option value="cpu">Single-Core CPU (1 Cheetah)</option>
                        <option value="gpu" selected>1,024-Core AI GPU (1,000 Ants)</option>
                        <option value="tpu">Specialized AI Accelerator (Systolic Grid)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Vision Accuracy</div>
                        <div class="readout-card-val status-good" id="elemAccuracy">94.2 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Puppy Loss (Error)</div>
                        <div class="readout-card-val status-good" id="elemLoss">0.058</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Training Time</div>
                        <div class="readout-card-val" id="elemTrainTime">4.2 sec</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Speedup Factor</div>
                        <div class="readout-card-val status-good" id="elemSpeedup">28.5x</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">AI Puppy Status</div>
                        <div class="readout-card-val" id="elemPuppyMood" style="font-size:0.95rem;color:#38bdf8;">&#128021;&#127891; SMART DETECTIVE DOG (Spots tennis balls instantly!)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 1 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 1 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="elem1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why is training an Artificial Intelligence (AI) different from traditional computer programming?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">AI requires human programmers to hand-type a billion rules for every single possible camera angle.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">AI learns patterns and features automatically by practicing on lots of examples instead of memorizing rigid rules.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">AI does not use electricity or numbers at all.</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="quiz-card" data-q="elem2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">In machine learning, what does the "Loss" score measure?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">How much battery power the laptop lost while running.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, true)">How big of a mistake the computer made on its guess, so it can adjust its dials and learn.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, false)">The number of photos that were accidentally deleted from the hard drive.</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="quiz-card" data-q="elem3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">Why do AI scientists use GPUs and dedicated AI accelerator chips instead of standard CPUs to train neural networks?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, true)">Because AI chips contain thousands of smaller cores working in parallel at the exact same moment on simple math.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, false)">Because standard CPUs are too cold and freeze up during math problems.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">Because AI chips do not have any transistors inside them.</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <!-- Certificate Section L1 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('middle')">Advance to Level 2 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 1 AI Puppy Explorer Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(1)">Claim Level 1 Certificate &rarr;</button>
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
            <h2 class="level-title">Inside the Artificial Neuron: Weights, Biases &amp; Simple Math</h2>
            <p class="level-subtitle">Explore the foundational equation of deep learning: z = w1*x1 + w2*x2 + b, discover why non-linear activation switches prevent neural networks from collapsing, and see why matrix multiplication powers modern AI.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 45 Mins</span>
                <span class="meta-tag">&#9889; Level 2 STEM</span>
                <span class="meta-tag">Artificial Neurons</span>
                <span class="meta-tag">ReLU &amp; Sigmoid</span>
                <span class="meta-tag">Matrix Dot Products</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 2.1: The Artificial Neuron (The Perceptron)</h3>
                <p>Biological brains contain billions of cells called <strong>neurons</strong> that pass electrical signals across microscopic gaps called synapses. In 1958, Frank Rosenblatt modeled this in mathematics as the <strong>Perceptron</strong>.</p>
                <p>An artificial neuron takes several input numbers ($x_1, x_2$), multiplies each input by a configurable dial called a <strong>weight</strong> ($w_1, w_2$), and adds a tuning knob called a <strong>bias</strong> ($b$):</p>
                <div class="formula-callout">
                    <div class="formula-desc">The Fundamental Neuron Equation</div>
                    $$z = w_1 x_1 + w_2 x_2 + b = \sum_{i=1}^{n} w_i x_i + b$$
                </div>
                <p>Imagine deciding whether to play soccer outside. $x_1$ represents how sunny it is ($1$ to $5$), and $x_2$ represents how much homework you have left ($1$ to $5$). If $w_1 = 0.8$ and $w_2 = -1.5$, homework has a negative weight that pulls down your decision score $z$ twice as strongly as sunshine pulls it up!</p>

                <h3>Module 2.2: The On/Off Switch &mdash; Activation Functions</h3>
                <p>If every neuron only multiplied and added numbers, stacking 100 layers of neurons would still be mathematically identical to just one single linear line: $y = mx + b$. It could never learn complex curved shapes or facial features!</p>
                <p>To give neural networks the power to learn any curved pattern in the universe, we pass $z$ through a non-linear <strong>activation function</strong> $f(z)$:</p>
                <ul>
                    <li><strong>ReLU (Rectified Linear Unit):</strong> $f(z) = \max(0, z)$. If $z$ is negative, output 0; if positive, let $z$ pass straight through! ReLU is world-famous because it is lightning fast to compute in hardware silicon (just a simple comparator check against zero!).</li>
                    <li><strong>Sigmoid:</strong> $\sigma(z) = \frac{1}{1 + e^{-z}}$. Squashes any input number between $-\infty$ and $+\infty$ into a clean probability percentage between $0.0$ and $1.0$.</li>
                </ul>

                <h3>Module 2.3: Matrix Multiplication &mdash; The Heartbeat of AI Silicon</h3>
                <p>Real AI models do not have just one neuron; they connect thousands of inputs to thousands of outputs. In linear algebra, we group all inputs into a vector $\mathbf{x}$ and all the weights into a rectangular grid called a <strong>matrix</strong> $\mathbf{W}$:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Layer Matrix-Vector Multiplication</div>
                    $$\mathbf{z} = \mathbf{W}\mathbf{x} + \mathbf{b}$$
                </div>
                <p>Every single number in the output layer is computed by multiplying pairs of numbers and adding them together. Computer engineers call this a <strong>Multiply-Accumulate (MAC)</strong> operation. If a neural network has 1,024 input features and 2,048 neurons in the next layer, computing that single layer requires:</p>
                $$1,024 \times 2,048 = 2,097,152 \text{ MAC operations (approx. 4.19 MegaFLOPs)}$$
                <p>Modern AI chips are custom-designed from the silicon floorplan up to perform billions of these exact MAC operations every single microsecond!</p>
            </div>

            <!-- Lab 2 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#9889; Lab 2: Perceptron &amp; Matrix Simulator</div>
                    <span class="lab-badge">Live Math Engine</span>
                </div>

                <div class="lab-control">
                    <label>Input 1 ($x_1$): <span class="val-highlight" id="midX1Val">+2.0</span></label>
                    <input type="range" class="lab-slider" id="midX1Slider" min="-5" max="5" step="0.5" value="2" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Input 2 ($x_2$): <span class="val-highlight" id="midX2Val">-1.0</span></label>
                    <input type="range" class="lab-slider" id="midX2Slider" min="-5" max="5" step="0.5" value="-1" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Weight 1 ($w_1$): <span class="val-highlight" id="midW1Val">+1.5</span></label>
                    <input type="range" class="lab-slider" id="midW1Slider" min="-3" max="3" step="0.1" value="1.5" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Weight 2 ($w_2$): <span class="val-highlight" id="midW2Val">-2.0</span></label>
                    <input type="range" class="lab-slider" id="midW2Slider" min="-3" max="3" step="0.1" value="-2" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Bias ($b$): <span class="val-highlight" id="midBVal">+0.5</span></label>
                    <input type="range" class="lab-slider" id="midBSlider" min="-5" max="5" step="0.5" value="0.5" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Activation Function $f(z)$:</label>
                    <select class="lab-select" id="midActSelect" onchange="updateMidLab()">
                        <option value="relu" selected>ReLU: max(0, z)</option>
                        <option value="sigmoid">Sigmoid: 1 / (1 + e^-z)</option>
                        <option value="linear">Linear: f(z) = z</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>Simulated Layer Size:</label>
                    <select class="lab-select" id="midLayerSelect" onchange="updateMidLab()">
                        <option value="256">256 x 256 Neurons</option>
                        <option value="1024" selected>1,024 x 1,024 Neurons</option>
                        <option value="4096">4,096 x 4,096 Neurons (Large LLM Layer)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Pre-Activation $z$</div>
                        <div class="readout-card-val" id="midZVal">+5.50</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Activated Output $a$</div>
                        <div class="readout-card-val status-good" id="midAVal">5.50</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Layer Multiply-Accumulates (MACs)</div>
                        <div class="readout-card-val" id="midMacsVal">1,048,576 MACs (2.10 MFLOPs)</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Neuron State</div>
                        <div class="readout-card-val" id="midStatus" style="font-size:0.92rem;color:#8fd400;">&#128293; ACTIVE (Neuron is Firing Strongly)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 2 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 2 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="middleScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="middle1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">If an artificial neuron receives inputs $x_1 = 3, x_2 = -2$, has weights $w_1 = 2, w_2 = 1$, and has bias $b = 1$, what is the pre-activation value $z$?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('middle1', 0, true)">$z = (3 \times 2) + (-2 \times 1) + 1 = 6 - 2 + 1 = 5$</button>
                    <button class="option-btn" onclick="checkQuiz('middle1', 1, false)">$z = 3 + (-2) + 2 + 1 + 1 = 5$</button>
                    <button class="option-btn" onclick="checkQuiz('middle1', 2, false)">$z = 6 - 2 - 1 = 3$</button>
                </div>
                <div class="explanation-box" id="expl-middle1"></div>
            </div>

            <div class="quiz-card" data-q="middle2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">Why is the ReLU activation function ($f(z) = \max(0, z)$) so widely used in modern deep neural networks compared to the Sigmoid function?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('middle2', 0, false)">Because ReLU requires calculating expensive logarithms and exponentials on silicon chips.</button>
                    <button class="option-btn" onclick="checkQuiz('middle2', 1, true)">Because ReLU is mathematically simple and computationally cheap in silicon (just a zero-comparison) and avoids vanishing gradients for large positive inputs.</button>
                    <button class="option-btn" onclick="checkQuiz('middle2', 2, false)">Because ReLU always forces every single weight to become negative.</button>
                </div>
                <div class="explanation-box" id="expl-middle2"></div>
            </div>

            <div class="quiz-card" data-q="middle3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">How many multiply-accumulate (MAC) operations are needed to multiply a $1,024 \times 1,024$ weight matrix by a $1,024$-element input vector?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('middle3', 0, false)">$1,024$ MACs</button>
                    <button class="option-btn" onclick="checkQuiz('middle3', 1, true)">$1,048,576$ MACs (approx. $1.05$ Million MACs)</button>
                    <button class="option-btn" onclick="checkQuiz('middle3', 2, false)">$2,048$ MACs</button>
                </div>
                <div class="explanation-box" id="expl-middle3"></div>
            </div>

            <!-- Certificate Section L2 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('high')">Advance to Level 3 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 2 Perceptron &amp; Matrix Practitioner Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(2)">Claim Level 2 Certificate &rarr;</button>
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
            <h2 class="level-title">Training the Brain: Loss, Gradients &amp; Systolic Arrays</h2>
            <p class="level-subtitle">Master loss functions, derive gradient descent optimization, trace backpropagation through the calculus chain rule, and see how 2D systolic arrays keep data moving without register file bottlenecks.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 55 Mins</span>
                <span class="meta-tag">&#128208; Calculus &amp; Logic</span>
                <span class="meta-tag">Gradient Descent</span>
                <span class="meta-tag">Chain Rule Backprop</span>
                <span class="meta-tag">2D Systolic Arrays</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 3.1: Measuring Error &mdash; The Loss Function</h3>
                <p>To train a network, we need an objective mathematical function that quantifies exactly how bad our current model's predictions are:</p>
                <ul>
                    <li><strong>Mean Squared Error (MSE):</strong> Used for continuous regression predictions (e.g. temperature, latency):
                    $$\mathcal{L}_{\text{MSE}} = \frac{1}{2N} \sum_{i=1}^{N} \left(y_i - \hat{y}_i\right)^2$$</li>
                    <li><strong>Cross-Entropy Loss:</strong> Used for discrete classification (e.g. dog vs cat, token prediction in LLMs):
                    $$\mathcal{L}_{\text{CE}} = -\sum_{k} y_k \log\left(\hat{y}_k\right)$$</li>
                </ul>
                <p>The loss defines a high-dimensional surface called the <strong>loss landscape</strong>. Finding the best weights corresponds to finding the lowest valley on this mountain range.</p>

                <h3>Module 3.2: Gradient Descent &amp; The Calculus Chain Rule</h3>
                <p>How do we find the lowest valley? We compute the <strong>gradient</strong> $\nabla \mathcal{L}$, which is the vector of partial derivatives pointing in the direction of steepest uphill ascent. We then step in the exact opposite direction:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Weight Update Rule (Gradient Descent)</div>
                    $$\mathbf{W} \leftarrow \mathbf{W} - \eta \nabla_{\mathbf{W}} \mathcal{L} = \mathbf{W} - \eta \frac{\partial \mathcal{L}}{\partial \mathbf{W}}$$
                </div>
                <p>Here, $\eta$ is the <strong>learning rate</strong>. If $\eta$ is too small, training takes weeks. If $\eta$ is too large, the optimizer overshoots the valley and explodes into numerical instability!</p>
                <p>To compute $\frac{\partial \mathcal{L}}{\partial \mathbf{W}}$ through hundreds of hidden layers, we use the <strong>Calculus Chain Rule</strong> in reverse (Backpropagation):</p>
                $$\frac{\partial \mathcal{L}}{\partial w} = \frac{\partial \mathcal{L}}{\partial \hat{y}} \cdot \frac{\partial \hat{y}}{\partial z} \cdot \frac{\partial z}{\partial w}$$

                <h3>Module 3.3: Hardware Acceleration &mdash; 2D Systolic Arrays</h3>
                <p>In a standard von Neumann CPU or GPU vector pipeline, computing a matrix multiplication requires fetching numbers from SRAM/DRAM registers into ALUs, performing one math operation, and writing the result back to registers. <strong>Memory access burns over 95% of total chip power!</strong></p>
                <p>To solve this, H.T. Kung and Google (with the TPU) revived the <strong>Systolic Array</strong>. In a 2D systolic array:</p>
                <ul>
                    <li>Processing Elements (PEs) are arranged in a 2D grid ($N \times N$).</li>
                    <li>Weights are pre-loaded and held stationary inside the PEs (Weight Stationary).</li>
                    <li>Input values stream from left to right, while partial sums flow from top to bottom in a synchronized rhythmic pulse (like blood pumping through a heart!).</li>
                    <li>Intermediate data is handed directly to the neighboring PE without writing back to the register file, slashing memory bandwidth and energy by up to <strong>10x</strong>!</li>
                </ul>
            </div>

            <!-- Lab 3 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128208; Lab 3: Gradient Descent &amp; Systolic Flow</div>
                    <span class="lab-badge">Dynamic Solver</span>
                </div>

                <div class="lab-control">
                    <label>Initial Weight ($w_0$): <span class="val-highlight" id="highW0Val">+3.0</span></label>
                    <input type="range" class="lab-slider" id="highW0Slider" min="-4" max="4" step="0.2" value="3.0" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Target Optimal Weight ($w^*$): <span class="val-highlight" id="highWTargetVal">+0.5</span></label>
                    <input type="range" class="lab-slider" id="highWTargetSlider" min="-3" max="3" step="0.1" value="0.5" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Learning Rate ($\eta$): <span class="val-highlight" id="highEtaVal">0.15</span></label>
                    <input type="range" class="lab-slider" id="highEtaSlider" min="0.01" max="1.0" step="0.01" value="0.15" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Optimization Steps (Iterations): <span class="val-highlight" id="highStepsVal">15 Steps</span></label>
                    <input type="range" class="lab-slider" id="highStepsSlider" min="1" max="50" step="1" value="15" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Systolic Array Size:</label>
                    <select class="lab-select" id="highGridSelect" onchange="updateHighLab()">
                        <option value="16">16 x 16 Systolic Grid (Edge TPU)</option>
                        <option value="64">64 x 64 Systolic Grid</option>
                        <option value="128" selected>128 x 128 Systolic Grid (Cloud TPU v2/v3)</option>
                        <option value="256">256 x 256 Systolic Grid (Cloud TPU v1)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Current Weight ($w$)</div>
                        <div class="readout-card-val" id="highCurrentW">+0.718</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Loss Value ($\mathcal{L}$)</div>
                        <div class="readout-card-val status-good" id="highLossVal">0.0238</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Systolic Cycles</div>
                        <div class="readout-card-val" id="highCycles">255 Cycles</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Register Power Saved</div>
                        <div class="readout-card-val status-good" id="highPowerSaved">93.8 %</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Convergence Status</div>
                        <div class="readout-card-val" id="highConvStatus" style="font-size:0.92rem;color:#8fd400;">&#10004; STABLE CONVERGENCE (Approaching Global Minimum)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 3 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 3 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="high1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">In gradient descent optimization, why do we update weights with a minus sign ($\mathbf{W} \leftarrow \mathbf{W} - \eta \nabla \mathcal{L}$) rather than an addition?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, true)">Because the gradient vector points in the direction of steepest uphill ascent, so stepping in the negative direction minimizes the loss function.</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, false)">Because negative numbers occupy less silicon space inside computer registers.</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, false)">Because the learning rate parameter is always a negative integer.</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="quiz-card" data-q="high2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What occurs when the learning rate $\eta$ is set excessively high during neural network training?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, false)">The weights immediately freeze and never change again.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, true)">The weight updates overshoot the loss valley, causing the loss to oscillate wildly or explode toward infinity (divergence).</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, false)">The neural network automatically converts itself into a decision tree.</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="quiz-card" data-q="high3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">How does a 2D systolic array achieve massive energy efficiency improvements over conventional CPU/GPU register-file architectures?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, false)">By shutting down the master clock signal completely.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, true)">By streaming data directly between neighboring Processing Elements in a rhythmic pulse, drastically reducing register-file and SRAM read/write energy.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, false)">By replacing all silicon CMOS transistors with vacuum tubes.</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <!-- Certificate Section L3 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('college')">Advance to Level 4 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 3 Gradient Descent &amp; Systolic Specialist Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(3)">Claim Level 3 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 4: COLLEGE / UNDERGRADUATE                                         -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-college">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 4: Undergraduate (College BS)</span>
            <h2 class="level-title">Architectures, Numerical Formats &amp; Attention Mechanisms</h2>
            <p class="level-subtitle">Analyze spatial convolutions versus sequence models, dissect the scaled dot-product self-attention mechanism, and master reduced numerical formats: FP32, FP16, BF16, and FP8.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 60 Mins</span>
                <span class="meta-tag">&#127891; CS &amp; EE Core</span>
                <span class="meta-tag">CNNs vs RNNs</span>
                <span class="meta-tag">Transformers &amp; Attention</span>
                <span class="meta-tag">BF16 vs FP8 Silicon</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 4.1: Convolutions vs Sequence Modeling</h3>
                <p>For decades, neural architectures divided by data domain:</p>
                <ul>
                    <li><strong>Convolutional Neural Networks (CNNs):</strong> Convolve small learnable spatial filter kernels (e.g. $3 \times 3$) across 2D/3D tensor grids. Key properties: <em>weight sharing</em> and <em>translation equivariance</em>. Highly efficient for spatial patterns, but intrinsically localized.</li>
                    <li><strong>Recurrent Neural Networks (RNNs/LSTMs):</strong> Process sequential data token-by-token, maintaining a hidden state vector $\mathbf{h}_t = \tanh(\mathbf{W}_{hh} \mathbf{h}_{t-1} + \mathbf{W}_{xh} \mathbf{x}_t)$. Fatal hardware drawback: <strong>sequential dependency</strong> prevented GPU parallelization across time steps ($O(N)$ sequential latency), and long sequences suffered from vanishing gradients.</li>
                </ul>

                <h3>Module 4.2: Scaled Dot-Product Attention &amp; The Transformer</h3>
                <p>In 2017, Vaswani et al. introduced the Transformer ("Attention Is All You Need"), replacing recurrence entirely with parallel <strong>Self-Attention</strong>. An input sequence $\mathbf{X} \in \mathbb{R}^{N \times d}$ is projected into Queries $\mathbf{Q}$, Keys $\mathbf{K}$, and Values $\mathbf{V}$:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Scaled Dot-Product Attention Equation</div>
                    $$\text{Attention}(\mathbf{Q}, \mathbf{K}, \mathbf{V}) = \text{softmax}\left(\frac{\mathbf{Q}\mathbf{K}^T}{\sqrt{d_k}}\right)\mathbf{V}$$
                </div>
                <p><strong>Why divide by $\sqrt{d_k}$?</strong> When the projection dimension $d_k$ is large, dot products $\mathbf{q} \cdot \mathbf{k}$ grow proportionally large in magnitude ($\text{Var}(\mathbf{q} \cdot \mathbf{k}) \approx d_k$). Large values push the softmax function into regions of near-zero gradients (saturation), freezing backpropagation updates.</p>
                <p><strong>The $O(N^2)$ Memory Wall:</strong> Multiplying $\mathbf{Q} \in \mathbb{R}^{N \times d_k}$ by $\mathbf{K}^T \in \mathbb{R}^{d_k \times N}$ materializes an intermediate $N \times N$ attention matrix. At a sequence length of $N = 32,768$, storing this matrix per attention head requires billions of elements, exhausting on-chip SRAM!</p>

                <h3>Module 4.3: Numerical Formats in Silicon: FP32, FP16, BF16, FP8</h3>
                <p>Standard scientific computing relies on IEEE 754 32-bit Floating Point (FP32). However, deep learning is resilient to lower precision, allowing chips to achieve massive speedups by packing smaller data words into memory and ALUs:</p>
                <ul>
                    <li><strong>FP32 (1 sign, 8 exponent, 23 mantissa):</strong> Golden precision; standard for optimizer accumulation, but too memory-hungry for parameter storage.</li>
                    <li><strong>FP16 (1 sign, 5 exponent, 10 mantissa):</strong> Halves memory, but narrow 5-bit exponent (dynamic range $\sim 10^{\pm 4.5}$) causes underflow (vanishing gradients) or overflow (NaNs) during training without dynamic loss scaling.</li>
                    <li><strong>Bfloat16 (Brain Floating Point, 1 sign, 8 exponent, 7 mantissa):</strong> Google-designed format with the <em>exact same dynamic range as FP32</em>, allowing direct drop-in replacement for training without numerical divergence.</li>
                    <li><strong>FP8 (E4M3 and E5M2):</strong> Standardized in NVIDIA Hopper &amp; Blackwell. E4M3 (1-4-3) provides higher precision for weights and activations, while E5M2 (1-5-2) provides wider dynamic range for backward gradients. Doubles throughput over 16-bit!</li>
                </ul>
            </div>

            <!-- Lab 4 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#127891; Lab 4: Attention &amp; Precision Simulator</div>
                    <span class="lab-badge">Memory &amp; Precision</span>
                </div>

                <div class="lab-control">
                    <label>Sequence Length ($N$): <span class="val-highlight" id="colSeqVal">4,096 Tokens</span></label>
                    <input type="range" class="lab-slider" id="colSeqSlider" min="512" max="32768" step="512" value="4096" oninput="updateColLab()">
                </div>

                <div class="lab-control">
                    <label>Model Dimension ($d_{\text{model}}$): <span class="val-highlight" id="colDimVal">4,096</span></label>
                    <input type="range" class="lab-slider" id="colDimSlider" min="512" max="8192" step="512" value="4096" oninput="updateColLab()">
                </div>

                <div class="lab-control">
                    <label>Attention Heads ($h$): <span class="val-highlight" id="colHeadsVal">32 Heads</span></label>
                    <input type="range" class="lab-slider" id="colHeadsSlider" min="8" max="64" step="8" value="32" oninput="updateColLab()">
                </div>

                <div class="lab-control">
                    <label>Data Precision Format:</label>
                    <select class="lab-select" id="colPrecSelect" onchange="updateColLab()">
                        <option value="4">FP32 (4 Bytes / number)</option>
                        <option value="2" selected>BF16 / FP16 (2 Bytes / number)</option>
                        <option value="1">FP8 E4M3 (1 Byte / number)</option>
                        <option value="0.5">INT4 / FP4 (0.5 Bytes / number)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Attention Matrix Footprint</div>
                        <div class="readout-card-val" id="colAttnMem">1.07 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Layer FLOPs</div>
                        <div class="readout-card-val" id="colFlops">137.4 GFLOPs</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">HBM Bandwidth Pressure</div>
                        <div class="readout-card-val" id="colBandwidth">2,147 GB/s</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Memory Savings</div>
                        <div class="readout-card-val status-good" id="colMemSavings">50.0 % vs FP32</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Dynamic Range &amp; Underflow Risk</div>
                        <div class="readout-card-val" id="colRiskStatus" style="font-size:0.92rem;color:#8fd400;">&#10004; STABLE (Wide Exponent Range Matches FP32)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 4 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 4 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="collegeScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="college1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why is the raw dot-product $\mathbf{Q}\mathbf{K}^T$ scaled by $\frac{1}{\sqrt{d_k}}$ inside the Transformer self-attention formula?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college1', 0, false)">To ensure that the matrix dimensions match for subsequent matrix multiplication.</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 1, true)">To prevent large dot-product magnitudes for high-dimensional vectors, which would push the softmax activation into saturated regions with vanishingly small gradients.</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 2, false)">To round all floating point numbers to whole integers.</button>
                </div>
                <div class="explanation-box" id="expl-college1"></div>
            </div>

            <div class="quiz-card" data-q="college2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What is the decisive advantage of Bfloat16 (BF16) over standard IEEE FP16 for deep learning neural network training?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college2', 0, true)">BF16 retains 8 exponent bits (identical to FP32), matching FP32's dynamic range and preventing underflow/overflow without needing complex loss scaling.</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 1, false)">BF16 provides 23 mantissa bits, making it more accurate than FP32.</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 2, false)">BF16 requires only 4 physical bits of storage on memory chips.</button>
                </div>
                <div class="explanation-box" id="expl-college2"></div>
            </div>

            <div class="quiz-card" data-q="college3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">How does the memory footprint and computation of the raw attention matrix ($\mathbf{Q}\mathbf{K}^T$) scale with sequence length $N$?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college3', 0, false)">Linearly: $O(N)$</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 1, true)">Quadratically: $O(N^2)$</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 2, false)">Logarithmically: $O(\log N)$</button>
                </div>
                <div class="explanation-box" id="expl-college3"></div>
            </div>

            <!-- Certificate Section L4 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('master')">Advance to Level 5 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 4 Transformer &amp; Precision Architecture Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(4)">Claim Level 4 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 5: MASTER'S DEGREE                                                 -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-master">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 5: Master's Degree (Graduate MS)</span>
            <h2 class="level-title">Tensor Cores, LLM Transformer Blocks &amp; The Roofline Model</h2>
            <p class="level-subtitle">Deconstruct mixed-precision Tensor Core microarchitectures, modern LLM architectural innovations (RoPE, SwiGLU, RMSNorm, GQA), and apply Williams' Roofline Model to analyze memory-bound vs compute-bound regimes.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 70 Mins</span>
                <span class="meta-tag">&#128640; Advanced Systems</span>
                <span class="meta-tag">Tensor Cores &amp; WMMA</span>
                <span class="meta-tag">RoPE &amp; GQA</span>
                <span class="meta-tag">Roofline Performance</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 5.1: Tensor Core Microarchitecture &amp; WMMA Execution</h3>
                <p>Traditional GPU CUDA cores execute SIMT (Single Instruction, Multiple Threads) where each thread performs one scalar FMA (Fused Multiply-Add) instruction per cycle. In contrast, <strong>Tensor Cores</strong> execute warp-synchronous matrix operations:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Warp Matrix Multiply and Accumulate (WMMA)</div>
                    $$\mathbf{D}_{16 \times 16} = \mathbf{A}_{16 \times 16} \times \mathbf{B}_{16 \times 16} + \mathbf{C}_{16 \times 16}$$
                </div>
                <p>All 32 threads in a warp cooperate to load a $16 \times 16$ tile into internal register space and compute 1,024 MAC operations in a handful of clock cycles. In mixed-precision execution, inputs $\mathbf{A}$ and $\mathbf{B}$ are stored in BF16 or FP8, while accumulator $\mathbf{C}$ and result $\mathbf{D}$ are maintained in 32-bit FP32 to prevent catastrophic cancellation over thousands of additions.</p>

                <h3>Module 5.2: Modern LLM Architecture: RoPE, RMSNorm, SwiGLU, GQA</h3>
                <p>State-of-the-art foundation models (Llama 3, Mistral, Gemma) replace classic Transformer building blocks with specialized hardware-friendly primitives:</p>
                <ul>
                    <li><strong>Rotary Position Embedding (RoPE):</strong> Injects positional information by multiplying query and key vectors by a 2D rotation matrix:
                    $$\mathbf{R}_{\Theta, m}^d = \text{diag}\left(\mathbf{R}_{\theta_1, m}, \mathbf{R}_{\theta_2, m}, \dots\right)$$
                    Preserves relative distances between tokens ($q_m^T k_n = g(x_m, x_n, m - n)$) and naturally generalizes to longer context lengths.</li>
                    <li><strong>RMSNorm (Root Mean Square Normalization):</strong> Strips out the mean-centering step of LayerNorm, saving two full passes over activations in on-chip memory:
                    $$\bar{a}_i = \frac{a_i}{\text{RMS}(\mathbf{a})} g_i, \quad \text{RMS}(\mathbf{a}) = \sqrt{\frac{1}{d} \sum_{i=1}^{d} a_i^2 + \epsilon}$$</li>
                    <li><strong>SwiGLU Activation:</strong> Swish Gated Linear Unit ($\text{SwiGLU}(x) = (\text{Swish}(x W) \otimes x V) W_2$) replaces GeLU, providing superior gradient flow at the cost of one extra projection matrix.</li>
                    <li><strong>Grouped-Query Attention (GQA):</strong> While Multi-Head Attention maintains 1 Key-Value head per Query head ($H_Q = H_{KV}$), GQA allows multiple Query heads (e.g. 8) to share a single Key-Value head ($H_Q = 8 \times H_{KV}$). <strong>This reduces the inference KV-Cache size and memory bandwidth pressure by 8x!</strong></li>
                </ul>

                <h3>Module 5.3: Williams' Roofline Model for AI Silicon</h3>
                <p>The performance of any AI hardware accelerator is governed by the <strong>Roofline Model</strong>:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Attainable Silicon Performance</div>
                    $$P = \min\left(P_{\text{peak}}, \; \text{Operational Intensity} \times \text{Memory Bandwidth}\right)$$
                </div>
                <p><strong>Operational Intensity (OI):</strong> The ratio of floating-point arithmetic operations to DRAM/HBM memory traffic transferred:</p>
                $$OI = \frac{\text{FLOPs}}{\text{Bytes Transferred}}$$
                <p>If a workload has low $OI$ (less than the chip's ridge point $OI_{\text{ridge}} = P_{\text{peak}} / \text{BW}$), it is <strong>Memory-Bound</strong>: arithmetic ALUs sit idle over 90% of the time waiting for weights to arrive from HBM! This is why autoregressive token generation (decoding one token at a time) is strictly memory-bandwidth bound.</p>
            </div>

            <!-- Lab 5 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128300; Lab 5: Roofline &amp; Tensor Core Engine</div>
                    <span class="lab-badge">Roofline Profiler</span>
                </div>

                <div class="lab-control">
                    <label>Peak Compute ($P_{\text{peak}}$): <span class="val-highlight" id="masComputeVal">989 TFLOP/s</span></label>
                    <input type="range" class="lab-slider" id="masComputeSlider" min="100" max="2000" step="50" value="989" oninput="updateMasLab()">
                </div>

                <div class="lab-control">
                    <label>Memory Bandwidth (HBM3): <span class="val-highlight" id="masBwVal">3,350 GB/s</span></label>
                    <input type="range" class="lab-slider" id="masBwSlider" min="500" max="5000" step="100" value="3350" oninput="updateMasLab()">
                </div>

                <div class="lab-control">
                    <label>Arithmetic Intensity ($OI$): <span class="val-highlight" id="masIntensityVal">1.5 FLOP/Byte</span></label>
                    <input type="range" class="lab-slider" id="masIntensitySlider" min="0.2" max="250" step="0.2" value="1.5" oninput="updateMasLab()">
                </div>

                <div class="lab-control">
                    <label>Inference Batch Size ($B$): <span class="val-highlight" id="masBatchVal">1 (Decode Phase)</span></label>
                    <input type="range" class="lab-slider" id="masBatchSlider" min="1" max="128" step="1" value="1" oninput="updateMasLab()">
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Hardware Ridge Point</div>
                        <div class="readout-card-val" id="masRidgePoint">295 FLOP/B</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Attainable Throughput</div>
                        <div class="readout-card-val" id="masAttainable">5.03 TFLOP/s</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Hardware Utilization (MFU)</div>
                        <div class="readout-card-val status-warn" id="masMfu">0.51 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Token Latency Estimate</div>
                        <div class="readout-card-val" id="masLatency">14.2 ms / token</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Operating Regime</div>
                        <div class="readout-card-val status-danger" id="masRegime">&#9888; MEMORY-BANDWIDTH BOUND (ALUs Idling 99% of Cycles)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 5 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 5 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="masterScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="master1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why is single-batch autoregressive token generation (decode phase) in large language models typically memory-bandwidth bound rather than compute-bound?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master1', 0, true)">Because generating each token requires reading all model weights from HBM memory while performing only 2 FLOPs per parameter, yielding an operational intensity ($OI \approx 1\text{--}2$) far below the chip's ridge point.</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 1, false)">Because GPUs do not support floating point arithmetic during inference.</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 2, false)">Because token decoding requires solving continuous differential equations.</button>
                </div>
                <div class="explanation-box" id="expl-master1"></div>
            </div>

            <div class="quiz-card" data-q="master2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What is the primary architectural motivation behind Grouped-Query Attention (GQA) used in modern models like Llama 3?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master2', 0, false)">To double the number of parameters without increasing training data.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 1, true)">To drastically reduce the memory footprint and HBM memory traffic of the Key-Value (KV) cache during autoregressive generation by sharing KV heads across multiple query heads.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 2, false)">To replace matrix multiplication with convolutional layers.</button>
                </div>
                <div class="explanation-box" id="expl-master2"></div>
            </div>

            <div class="quiz-card" data-q="master3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">In Tensor Core mixed-precision arithmetic, why are FP16 or BF16 input matrices accumulated into FP32 registers rather than FP16 registers?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master3', 0, false)">Because FP16 registers take up more physical silicon area.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 1, true)">To avoid catastrophic rounding errors and loss of precision when accumulating hundreds of small floating point products over long dot-product sequences.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 2, false)">To force the GPU to run at lower clock frequencies to save battery.</button>
                </div>
                <div class="explanation-box" id="expl-master3"></div>
            </div>

            <!-- Certificate Section L5 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('phd')">Advance to Level 6 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 5 Tensor Core &amp; Roofline Systems Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(5)">Claim Level 5 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 6: PhD / POST-DOCTORAL RESEARCH                                    -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-phd">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 6: PhD &amp; Post-Doctoral Research</span>
            <h2 class="level-title">Algorithmic-Hardware Co-Design: Quantization, Sparsity &amp; FlashAttention</h2>
            <p class="level-subtitle">Investigate activation outlier phenomena and second-order quantization algorithms (AWQ, GPTQ), 2:4 structured hardware sparsity, and Tri Dao's IO-aware FlashAttention online softmax kernel tiling.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 85 Mins</span>
                <span class="meta-tag">&#129514; PhD &amp; Foundational Research</span>
                <span class="meta-tag">SmoothQuant &amp; AWQ</span>
                <span class="meta-tag">2:4 Structured Sparsity</span>
                <span class="meta-tag">FlashAttention Kernel Tiling</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 6.1: Non-Linear Quantization &amp; The Activation Outlier Wall</h3>
                <p>Quantizing model weights from 16-bit to 4-bit (INT4/FP4) reduces memory bandwidth and footprint by $4\times$. In uniform affine quantization, real numbers $x \in [\alpha, \beta]$ are mapped to integers:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Uniform Affine Quantization Formulation</div>
                    $$q = \text{clip}\left(\left\lfloor \frac{x}{S} \right\rceil + Z, \; q_{\min}, \; q_{\max}\right), \quad S = \frac{\beta - \alpha}{2^b - 1}, \quad Z = \left\lfloor -\frac{\alpha}{S} \right\rceil$$
                </div>
                <p><strong>The Emergence of Activation Outliers:</strong> Once LLMs scale past 6.7B parameters, systematic feature dimensions emerge where activation magnitudes spike to over <strong>100x</strong> the standard channel variance (Dettmers et al., 2022). Naive INT8/INT4 quantization rounds normal channels to zero, causing catastrophic perplexity collapse!</p>
                <p>Modern algorithmic breakthroughs solve this:</p>
                <ul>
                    <li><strong>SmoothQuant:</strong> Applies an exact per-channel diagonal scaling transformation: $\mathbf{Y} = (\mathbf{X} \text{diag}(\mathbf{s})^{-1}) \cdot (\text{diag}(\mathbf{s}) \mathbf{W})$, mathematically migrating the dynamic range difficulty from activations to weights.</li>
                    <li><strong>AWQ (Activation-Aware Weight Quantization):</strong> Protects the top 1% salient weight channels corresponding to large activation magnitudes, quantizing only the non-critical 99%.</li>
                    <li><strong>GPTQ:</strong> Employs second-order Taylor expansion and inverts the Hessian matrix $\mathbf{H}^{-1} = (2 \mathbf{X}\mathbf{X}^T)^{-1}$ to iteratively adjust remaining unquantized weights in optimal Cholesky order.</li>
                </ul>

                <h3>Module 6.2: 2:4 Fine-Grained Structured Hardware Sparsity</h3>
                <p>Unstructured pruning removes weights randomly based on magnitude. While mathematically attractive ($>70\%$ zeroes), unstructured sparse matrices require irregular pointer indirection and non-coalesced memory reads, <strong>resulting in zero speedup on real GPUs</strong>.</p>
                <p>NVIDIA solved this in Ampere and Hopper through <strong>2:4 Structured Sparsity</strong>:</p>
                <ul>
                    <li>In every contiguous vector of 4 consecutive weights, <strong>exactly 2 must be zero</strong> ($50\%$ sparsity).</li>
                    <li>The remaining 2 non-zero weights are packed into a dense half-sized vector, accompanied by a compact 2-bit index metadata per pair.</li>
                    <li>Dedicated Sparse Tensor Cores bypass the zeroes in hardware, reading $2\times$ less data and performing matrix multiplications at <strong>$2\times$ peak theoretical throughput</strong> with negligible accuracy degradation when retrained with Straight-Through Estimators (STE)!</li>
                </ul>

                <h3>Module 6.3: FlashAttention: IO-Aware Tiling &amp; Online Softmax</h3>
                <p>Standard Multi-Head Attention computes $\mathbf{S} = \mathbf{Q}\mathbf{K}^T \in \mathbb{R}^{N \times N}$, writes $\mathbf{S}$ to slow GPU High-Bandwidth Memory (HBM), reads it back to compute $\mathbf{P} = \text{softmax}(\mathbf{S})$, writes $\mathbf{P}$ to HBM, and reads it back to compute $\mathbf{O} = \mathbf{P}\mathbf{V}$. This generates $O(N^2)$ memory reads and writes!</p>
                <p>Tri Dao's <strong>FlashAttention</strong> (2022/2023) eliminates the $O(N^2)$ HBM memory traffic through hardware-aware tiling:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Online Softmax Rescaling Trick</div>
                    $$m_{\text{new}} = \max(m_{\text{prev}}, \tilde{m}), \quad \ell_{\text{new}} = e^{m_{\text{prev}} - m_{\text{new}}} \ell_{\text{prev}} + \sum_{j} e^{\tilde{s}_j - m_{\text{new}}}$$
                </div>
                <p>FlashAttention loads blocks of $\mathbf{Q}, \mathbf{K}, \mathbf{V}$ into ultra-fast on-chip SRAM ($228\,\text{KB}$ per SM in Hopper), computes softmax incrementally without ever writing the $N \times N$ matrix to HBM, and accumulates the final output $\mathbf{O}$ on-the-fly. This slashes memory IO from $O(N^2)$ down to $O(N)$, unlocking <strong>$3\times\text{--}8\times$ wall-clock speedups</strong>!</p>
            </div>

            <!-- Lab 6 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#129514; Lab 6: FlashAttention &amp; Sparsity Engine</div>
                    <span class="lab-badge">IO-Aware Optimizer</span>
                </div>

                <div class="lab-control">
                    <label>Sequence Length ($N$): <span class="val-highlight" id="phdSeqVal">16,384 Tokens</span></label>
                    <input type="range" class="lab-slider" id="phdSeqSlider" min="2048" max="65536" step="2048" value="16384" oninput="updatePhdLab()">
                </div>

                <div class="lab-control">
                    <label>Head Dimension ($d$): <span class="val-highlight" id="phdDimVal">128</span></label>
                    <input type="range" class="lab-slider" id="phdDimSlider" min="64" max="256" step="32" value="128" oninput="updatePhdLab()">
                </div>

                <div class="lab-control">
                    <label>On-Chip SRAM Block Tile Size ($B_c$):</label>
                    <select class="lab-select" id="phdTileSelect" onchange="updatePhdLab()">
                        <option value="64">64 x 128 Tile (A100 SM SRAM)</option>
                        <option value="128" selected>128 x 128 Tile (Hopper H100 SM SRAM)</option>
                        <option value="256">256 x 128 Tile (Blackwell B200 SM SRAM)</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>Tensor Core Sparsity Mode:</label>
                    <select class="lab-select" id="phdSparsitySelect" onchange="updatePhdLab()">
                        <option value="dense">Dense Tensor Cores (1.0x Peak)</option>
                        <option value="sparse24" selected>2:4 Structured Sparsity (2.0x Peak)</option>
                        <option value="unstructured">Unstructured 50% (No Hardware Speedup)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Standard Attention HBM IO</div>
                        <div class="readout-card-val status-danger" id="phdStdIo">34.36 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">FlashAttention HBM IO</div>
                        <div class="readout-card-val status-good" id="phdFlashIo">1.07 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">HBM IO Reduction Ratio</div>
                        <div class="readout-card-val status-good" id="phdIoReduction">32.1x Less IO</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">SRAM Hit Rate</div>
                        <div class="readout-card-val" id="phdSramHit">99.2 %</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Kernel Speedup &amp; Sparsity Gain</div>
                        <div class="readout-card-val status-good" id="phdSpeedup">&#9889; 4.82x Speedup (IO Bottleneck Eliminated + 2:4 Sparsity)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 6 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 6 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="phd1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">In Tri Dao's FlashAttention, how does the kernel eliminate the quadratic $O(N^2)$ memory reads and writes to High-Bandwidth Memory (HBM)?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, false)">By truncating all input tokens after the first 512 tokens.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, true)">By tiling Query, Key, and Value blocks into fast on-chip SRAM and computing softmax normalization factors incrementally using the online softmax algorithm without materializing the full $N \times N$ matrix in HBM.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">By replacing exponential softmax with hard linear clipping.</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="quiz-card" data-q="phd2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">Why does 2:4 structured sparsity provide a genuine $2\times$ throughput speedup in hardware, whereas unstructured 50% sparsity rarely delivers wall-clock gains on GPUs?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, true)">Unstructured sparsity creates non-coalesced memory accesses and thread divergence, while 2:4 sparsity provides deterministic memory packing and hard-wired Sparse Tensor Core multiplexers.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, false)">Unstructured sparsity requires complex numbers that cannot be represented in silicon.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, false)">2:4 sparsity only operates on CPU instruction sets.</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="quiz-card" data-q="phd3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">What is the core mathematical mechanism behind SmoothQuant for enabling INT8 quantization in models with severe activation outliers?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, false)">It clamps all outlier activations exceeding 1.0 to zero.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, true)">It applies a per-channel diagonal scaling transformation dividing large activation channels by a scale factor $s$ while multiplying the corresponding weight channels by $s$, balancing dynamic range across both tensors.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">It replaces all linear projections with depthwise convolutions.</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <!-- Certificate Section L6 -->
            <div style="text-align:center;margin:28px 0;">
    <button class="cert-btn" style="background:#76b900;color:#fff;" onclick="switchLevel('pro')">Advance to Level 7 &rarr;</button>
</div>

<div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 6 Algorithmic-Silicon Co-Design Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(6)">Claim Level 6 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 7: INDUSTRY PRO / PRINCIPAL ARCHITECT                              -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-pro">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 7: Industry Pro &amp; Principal AI Architect</span>
            <h2 class="level-title">Scaling Laws, 3D Parallelism &amp; Megawatt AI Superclusters</h2>
            <p class="level-subtitle">Formulate Chinchilla scaling frontiers, design multi-dimensional distributed training topologies (TP x PP x DP ZeRO-3), optimize Model FLOPs Utilization (MFU), and master cluster economics.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 90 Mins</span>
                <span class="meta-tag">&#127981; Hyperscale Systems</span>
                <span class="meta-tag">Chinchilla Scaling Laws</span>
                <span class="meta-tag">3D Parallelism (TP/PP/DP)</span>
                <span class="meta-tag">Megawatt AI Cluster Economics</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 7.1: Neural Scaling Laws &amp; Compute-Optimal Frontiers</h3>
                <p>In 2020, Kaplan et al. proposed empirical scaling laws relating model parameters $N$, dataset tokens $D$, and total training compute $C$ (in FLOPs):</p>
                <div class="formula-callout">
                    <div class="formula-desc">Training Compute Frontier</div>
                    $$C \approx 6 N D$$
                </div>
                <p>In 2022, Hoffmann et al. (Chinchilla) demonstrated that previous models were severely undertrained: for compute-optimal training, <strong>model parameters and training tokens should scale in equal proportion</strong>:</p>
                $$N \propto C^{0.50}, \quad D \propto C^{0.50} \implies D \approx 20 \times N$$
                <p><strong>The Inference-Optimal Paradigm:</strong> In commercial production where a foundation model is queried by millions of users daily, the cost of inference eclipses training cost. Therefore, modern frontier models are intentionally "overtrained" far past Chinchilla optimality (e.g. Llama 3 8B trained on 15 Trillion tokens: $D / N \approx 1,875$) to compress maximum intelligence into smaller, cheaper silicon serving footprints!</p>

                <h3>Module 7.2: 3D Parallelism Topology &amp; Communication Collective</h3>
                <p>Training a 405B-parameter model requires terabytes of GPU memory (weights, gradients, optimizer states, activations). No single accelerator can hold the model. System architects partition the model using <strong>3D Parallelism</strong>:</p>
                <ul>
                    <li><strong>Tensor Parallelism (TP, Megatron-LM):</strong> Splits weight matrices across GPUs within the same server node. Requires low-latency all-reduce over high-speed NVLink ($900\text{--}1,800\,\text{GB/s}$).</li>
                    <li><strong>Pipeline Parallelism (PP):</strong> Partitions consecutive layers across server chassis. Uses 1F1B (One Forward, One Backward) scheduling with $m$ micro-batches across $p$ stages. Theoretical bubble fraction:
                    $$F_{\text{bubble}} = \frac{p - 1}{m + p - 1}$$</li>
                    <li><strong>Data Parallelism &amp; ZeRO (Zero Redundancy Optimizer):</strong> Partitions optimizer states (ZeRO-1), gradients (ZeRO-2), and parameters (ZeRO-3) across the data-parallel world, recovering memory with minimal All-Gather overhead.</li>
                    <li><strong>Expert Parallelism (EP):</strong> Routes tokens to specialized Sparse Mixture-of-Experts (MoE) layers via All-to-All communication networks.</li>
                </ul>

                <h3>Module 7.3: Cluster Economics, MFU &amp; Megawatt Datacenters</h3>
                <p>The efficiency of a hyperscale cluster is evaluated by <strong>Model FLOPs Utilization (MFU)</strong>:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Model FLOPs Utilization (MFU)</div>
                    $$\text{MFU} = \frac{\text{Observed Tokens/sec} \times 6 N}{\text{Cluster GPU Count} \times \text{Peak Theoretical FLOP/s}}$$
                </div>
                <p>Achieving $\text{MFU} > 45\text{--}50\%$ across 16,384+ GPUs requires eliminating stragglers, scheduling deterministic collective communication, overlapping communication with compute (NCCL CUDA streams), and handling mean-time-between-failures (MTBF) of mere hours through non-blocking asynchronous NVMe checkpointing.</p>
                <p>A 24,000 GPU cluster draws <strong>30 to 40 Megawatts</strong> of continuous electrical power. Optimizing training schedules and minimizing cluster idle bubbles directly saves tens of millions of dollars in power and capital expenditure!</p>
            </div>

            <!-- Lab 7 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#127981; Lab 7: Trillion-Parameter Scaling Console</div>
                    <span class="lab-badge">Megawatt Architect</span>
                </div>

                <div class="lab-control">
                    <label>Model Parameters ($N$): <span class="val-highlight" id="proParamVal">405 Billion</span></label>
                    <input type="range" class="lab-slider" id="proParamSlider" min="7" max="1000" step="7" value="405" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Training Tokens ($D$): <span class="val-highlight" id="proTokenVal">15.0 Trillion</span></label>
                    <input type="range" class="lab-slider" id="proTokenSlider" min="1" max="30" step="0.5" value="15.0" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Cluster Size (GPUs): <span class="val-highlight" id="proGpuVal">16,384 H100s</span></label>
                    <input type="range" class="lab-slider" id="proGpuSlider" min="512" max="32768" step="512" value="16384" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Target MFU Efficiency: <span class="val-highlight" id="proMfuVal">46.0 %</span></label>
                    <input type="range" class="lab-slider" id="proMfuSlider" min="20" max="65" step="1" value="46" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Cost per GPU-Hour: <span class="val-highlight" id="proCostVal">$3.00 / hr</span></label>
                    <input type="range" class="lab-slider" id="proCostSlider" min="1.50" max="6.00" step="0.25" value="3.00" oninput="updateProLab()">
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Total Compute</div>
                        <div class="readout-card-val" id="proComputeZetta">36.45 ZettaFLOPs</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Training Wall Time</div>
                        <div class="readout-card-val status-good" id="proDays">52.4 Days</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Cluster Power Draw</div>
                        <div class="readout-card-val status-warn" id="proPowerMw">16.7 Megawatts</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Total Run Cost</div>
                        <div class="readout-card-val status-danger" id="proTotalCost">$61.8 Million</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Pipeline Bubble Overhead</div>
                        <div class="readout-card-val" id="proBubbleFraction">5.9 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Inference Cost / 1M Tokens</div>
                        <div class="readout-card-val status-good" id="proInferenceCost">$0.18 / 1M Tok</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Supercluster Verdict</div>
                        <div class="readout-card-val status-good" id="proVerdict">&#10004; FEASIBLE (World-Class MFU &amp; Sub-60 Day Convergence)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 7 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129504; Level 7 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="pro1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">According to the Chinchilla scaling law (Hoffmann et al., 2022), if your total training compute budget increases by $100\times$, how should model parameters $N$ and dataset tokens $D$ scale for compute-optimal loss?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, false)">Parameters $N$ should increase by $100\times$, while tokens $D$ remain fixed.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, true)">Both parameters $N$ and tokens $D$ should scale in approximately equal proportions ($N \propto C^{0.5}$ and $D \propto C^{0.5}$, giving a $10\times$ increase for each).</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">Tokens $D$ should increase by $10,000\times$ while parameters shrink.</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="quiz-card" data-q="pro2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">In Pipeline Parallelism with 1F1B (One Forward, One Backward) scheduling, what is the theoretical bubble fraction $F_{\text{bubble}}$ for $p$ pipeline stages and $m$ micro-batches?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, true)">$F_{\text{bubble}} = \frac{p - 1}{m + p - 1}$</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, false)">$F_{\text{bubble}} = \frac{m}{p \times m}$</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">$F_{\text{bubble}} = \frac{p^2}{m^2}$</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="quiz-card" data-q="pro3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">What is Model FLOPs Utilization (MFU) and why is it a superior metric to Hardware FLOPs Utilization (HFU) in distributed LLM training?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, true)">MFU measures actual token throughput against the theoretical minimal algorithmic FLOPs ($6ND$), ignoring artificial recomputations like activation checkpointing that artificially inflate hardware counters.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, false)">MFU only measures the electrical current drawn by the cooling fans.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, false)">MFU cannot be measured on clusters larger than 8 GPUs.</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <!-- Level 7 Completion Badge & Fellow Credential -->
            <div class="mastery-badge-box" id="badge-pro">
                <div class="badge-icon">&#127891;&#128081;</div>
                <div class="badge-title">Distinguished AI &amp; Foundation Model Fellow</div>
                <div class="badge-sub">Exceptional mastery! You have completed the entire CFS Artificial Intelligence curriculum from Level 1 to Level 7!</div>
                
                <div class="cert-box show" style="margin-top:16px;">
                    <div class="cert-box-title">&#11088; HIGHEST ACADEMIC DISTINCTION &#11088;</div>
                    <div class="cert-box-sub">CHIP FOUNDRY SERVICES &bull; ARTIFICIAL INTELLIGENCE</div>
                    <p style="color:#a3a3a3;font-size:0.88rem;">This prestigious fellowship is conferred upon</p>
                    <div class="cert-box-name" id="l7_cert_name">Distinguished AI Fellow</div>
                    <div class="cert-box-msg">for outstanding mastery across the full stack of <strong>Deep Learning Theory, Specialized Silicon Acceleration, Numerical Precision, FlashAttention Kernel Tiling, and Hyperscale Foundation Model Systems Architecture</strong>.</div>
                    <div class="cert-box-date" id="l7_cert_date">Issued: September 13, 2026 &bull; CFS Academic Council</div>
                </div>
            </div>

            <!-- Certificate Section L7 -->
            <div class="cert-card">
                <div class="cert-badge-tag">&#127941; Official Academic Credential</div>
                <h4>Earn Level 7 Principal AI Systems Architect Certificate</h4>
                <p>Score at least 2 out of 3 on the assessment above to claim your certified CFS digital credential.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert(7)">Claim Level 7 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Bottom Footer -->
<footer class="footer">
    <div class="footer-links">
        <a href="/">Platform Home</a> &bull;
        <a href="/materials.php">Materials</a> &bull;
        <a href="/devices.php">Device</a> &bull;
        <a href="/chipdesign.php">Chip Design</a> &bull;
        <a href="/wafermanufacturing.php">Wafer Manufacturing</a> &bull;
        <a href="/infrastructure.php">Infrastructure</a> &bull;
        <a href="/ai.php" style="color:#76b900;font-weight:750;">AI</a> &bull;
        <a href="/llm.php">LLM</a> &bull;
        <a href="/applications.php">Applications</a> &bull;
        <a href="/agentplatform.php">Agent Platform</a> &bull;
        <a href="/sandstosilicon.php">From Sands to Silicon</a> &bull;
        <a href="/systolic.php">Systolic Arrays</a> &bull;
        <a href="/kvcache.php">KV Cache</a> &bull;
        <a href="/request-assessment/">Assessments</a>
    </div>
    <p>&copy; 2026 ChipFoundryServices.com &bull; Pioneering Full-Stack Semiconductor &amp; AI Silicon Intelligence.</p>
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

// Lab 1: Puppy Vision & Accuracy
function updateElemLab() {
    const photos = parseInt(document.getElementById('elemPhotosSlider').value, 10);
    const rounds = parseInt(document.getElementById('elemRoundsSlider').value, 10);
    const noise = parseInt(document.getElementById('elemNoiseSlider').value, 10);
    const chip = document.getElementById('elemChipSelect').value;

    document.getElementById('elemPhotosVal').innerText = photos.toLocaleString() + ' Photos';
    document.getElementById('elemRoundsVal').innerText = rounds + ' Rounds';
    document.getElementById('elemNoiseVal').innerText = noise + ' %';

    const baseLoss = (2.5 / (1 + Math.log10(photos) * 0.8 + rounds * 0.05)) * (1 + noise * 0.02);
    const loss = Math.max(0.015, Math.min(2.5, baseLoss)).toFixed(3);
    const accuracy = Math.max(25.0, Math.min(99.4, 100 - (parseFloat(loss) * 35))).toFixed(1);

    let speedMult = 1.0;
    let chipName = 'Single-Core CPU';
    if (chip === 'gpu') { speedMult = 28.5; chipName = '1,024-Core GPU'; }
    else if (chip === 'tpu') { speedMult = 84.0; chipName = 'Systolic AI ASIC'; }

    const rawTimeSec = (photos * rounds * 0.0008) / speedMult;
    const timeStr = rawTimeSec < 60 ? rawTimeSec.toFixed(1) + ' sec' : (rawTimeSec / 60).toFixed(1) + ' min';

    document.getElementById('elemAccuracy').innerText = accuracy + ' %';
    document.getElementById('elemLoss').innerText = loss;
    document.getElementById('elemTrainTime').innerText = timeStr;
    document.getElementById('elemSpeedup').innerText = speedMult.toFixed(1) + 'x';

    const moodElem = document.getElementById('elemPuppyMood');
    if (parseFloat(accuracy) >= 92) {
        moodElem.innerText = '🐕🎓 SMART DETECTIVE DOG (Spots tennis balls instantly!)';
        moodElem.style.color = '#8fd400';
    } else if (parseFloat(accuracy) >= 70) {
        moodElem.innerText = '🐶🎾 PLAYFUL PUPPY (Learning fast, sometimes gets confused)';
        moodElem.style.color = '#38bdf8';
    } else {
        moodElem.innerText = '🐶❓ CONFUSED PUPPY (Needs more treats and practice rounds!)';
        moodElem.style.color = '#f59e0b';
    }
}

// Lab 2: Perceptron & 2D Matrix Simulator
function updateMidLab() {
    const x1 = parseFloat(document.getElementById('midX1Slider').value);
    const x2 = parseFloat(document.getElementById('midX2Slider').value);
    const w1 = parseFloat(document.getElementById('midW1Slider').value);
    const w2 = parseFloat(document.getElementById('midW2Slider').value);
    const b = parseFloat(document.getElementById('midBSlider').value);
    const act = document.getElementById('midActSelect').value;
    const layerDim = parseInt(document.getElementById('midLayerSelect').value, 10);

    document.getElementById('midX1Val').innerText = (x1 > 0 ? '+' : '') + x1.toFixed(1);
    document.getElementById('midX2Val').innerText = (x2 > 0 ? '+' : '') + x2.toFixed(1);
    document.getElementById('midW1Val').innerText = (w1 > 0 ? '+' : '') + w1.toFixed(1);
    document.getElementById('midW2Val').innerText = (w2 > 0 ? '+' : '') + w2.toFixed(1);
    document.getElementById('midBVal').innerText = (b > 0 ? '+' : '') + b.toFixed(1);

    const z = (w1 * x1) + (w2 * x2) + b;
    let a = z;
    if (act === 'relu') {
        a = Math.max(0, z);
    } else if (act === 'sigmoid') {
        a = 1.0 / (1.0 + Math.exp(-z));
    }

    const totalMacs = layerDim * layerDim;
    const mflops = (totalMacs * 2 / 1000000).toFixed(2);

    document.getElementById('midZVal').innerText = (z > 0 ? '+' : '') + z.toFixed(2);
    document.getElementById('midAVal').innerText = a.toFixed(act === 'sigmoid' ? 3 : 2);
    document.getElementById('midMacsVal').innerText = totalMacs.toLocaleString() + ' MACs (' + mflops + ' MFLOPs)';

    const statusElem = document.getElementById('midStatus');
    if (a > 0.05) {
        statusElem.innerText = '🔥 ACTIVE (Neuron is Firing Strongly)';
        statusElem.style.color = '#8fd400';
    } else {
        statusElem.innerText = '❄️ INACTIVE (Neuron is Pruned / Quenched by ReLU)';
        statusElem.style.color = '#a3a3a3';
    }
}

// Lab 3: Gradient Descent & Systolic Flow
function updateHighLab() {
    const w0 = parseFloat(document.getElementById('highW0Slider').value);
    const wTarget = parseFloat(document.getElementById('highWTargetSlider').value);
    const eta = parseFloat(document.getElementById('highEtaSlider').value);
    const steps = parseInt(document.getElementById('highStepsSlider').value, 10);
    const gridSize = parseInt(document.getElementById('highGridSelect').value, 10);

    document.getElementById('highW0Val').innerText = (w0 > 0 ? '+' : '') + w0.toFixed(1);
    document.getElementById('highWTargetVal').innerText = (wTarget > 0 ? '+' : '') + wTarget.toFixed(1);
    document.getElementById('highEtaVal').innerText = eta.toFixed(2);
    document.getElementById('highStepsVal').innerText = steps + ' Steps';

    let currentW = w0;
    let exploded = false;
    for (let i = 0; i < steps; i++) {
        const grad = 2 * (currentW - wTarget);
        currentW = currentW - eta * grad;
        if (Math.abs(currentW) > 1000) {
            exploded = true;
            break;
        }
    }

    const loss = 0.5 * Math.pow(currentW - wTarget, 2);
    const cycles = (2 * gridSize) - 1 + gridSize;
    const powerSaved = Math.min(96.5, 80 + Math.log2(gridSize) * 2.2).toFixed(1);

    document.getElementById('highCurrentW').innerText = exploded ? 'NaN (Diverged)' : (currentW > 0 ? '+' : '') + currentW.toFixed(3);
    document.getElementById('highLossVal').innerText = exploded ? 'Infinity' : (loss < 0.0001 ? loss.toExponential(2) : loss.toFixed(4));
    document.getElementById('highCycles').innerText = cycles + ' Clock Cycles';
    document.getElementById('highPowerSaved').innerText = powerSaved + ' % vs CPU';

    const convElem = document.getElementById('highConvStatus');
    if (exploded) {
        convElem.innerText = '⚠️ NUMERICAL EXPLOSION (Learning rate too high, overshoot!)';
        convElem.style.color = '#ef4444';
    } else if (loss < 0.01) {
        convElem.innerText = '✔ OPTIMAL CONVERGENCE (Loss minimized to global valley)';
        convElem.style.color = '#8fd400';
    } else {
        convElem.innerText = '🔄 STEADY DESCENT (Still descending the gradient slope)';
        convElem.style.color = '#38bdf8';
    }
}

// Lab 4: Attention & Precision Simulator
function updateColLab() {
    const seq = parseInt(document.getElementById('colSeqSlider').value, 10);
    const dim = parseInt(document.getElementById('colDimSlider').value, 10);
    const heads = parseInt(document.getElementById('colHeadsSlider').value, 10);
    const bytesPerElem = parseFloat(document.getElementById('colPrecSelect').value);

    document.getElementById('colSeqVal').innerText = seq.toLocaleString() + ' Tokens';
    document.getElementById('colDimVal').innerText = dim.toLocaleString();
    document.getElementById('colHeadsVal').innerText = heads + ' Heads';

    const matrixBytes = seq * seq * bytesPerElem;
    const matrixGb = (matrixBytes / (1024 * 1024 * 1024)).toFixed(2);
    const flops = (4 * seq * seq * dim) / 1000000000;
    const bwGbps = ((matrixBytes * 2) / (seq / 1000) / (1024 * 1024 * 1024)).toFixed(1);
    const savings = (((4.0 - bytesPerElem) / 4.0) * 100).toFixed(1);

    document.getElementById('colAttnMem').innerText = matrixGb + ' GB / Layer';
    document.getElementById('colFlops').innerText = flops.toFixed(1) + ' GFLOPs';
    document.getElementById('colBandwidth').innerText = bwGbps + ' GB/s Pressure';
    document.getElementById('colMemSavings').innerText = savings + ' % vs FP32';

    const riskElem = document.getElementById('colRiskStatus');
    if (bytesPerElem === 4) {
        riskElem.innerText = '✔ GOLDEN PRECISION (FP32 baseline, zero underflow risk)';
        riskElem.style.color = '#38bdf8';
    } else if (bytesPerElem === 2) {
        riskElem.innerText = '✔ STABLE (BF16 preserves 8-bit dynamic exponent range)';
        riskElem.style.color = '#8fd400';
    } else if (bytesPerElem === 1) {
        riskElem.innerText = '⚡ HIGH EFFICIENCY (FP8 E4M3 requires per-tensor scale factor)';
        riskElem.style.color = '#f59e0b';
    } else {
        riskElem.innerText = '⚠️ AGGRESSIVE QUANTIZATION (INT4 requires group-wise scaling)';
        riskElem.style.color = '#f97316';
    }
}

// Lab 5: Roofline & Tensor Core Engine
function updateMasLab() {
    const peakTflops = parseFloat(document.getElementById('masComputeSlider').value);
    const memBwGbps = parseFloat(document.getElementById('masBwSlider').value);
    const oi = parseFloat(document.getElementById('masIntensitySlider').value);
    const batch = parseInt(document.getElementById('masBatchSlider').value, 10);

    document.getElementById('masComputeVal').innerText = peakTflops + ' TFLOP/s';
    document.getElementById('masBwVal').innerText = memBwGbps.toLocaleString() + ' GB/s';
    document.getElementById('masIntensityVal').innerText = oi.toFixed(1) + ' FLOP/Byte';
    document.getElementById('masBatchVal').innerText = batch + (batch === 1 ? ' (Single Decode)' : ' (Batched)');

    const effectiveOi = oi * Math.pow(batch, 0.45);
    const ridgePoint = (peakTflops * 1000) / memBwGbps;
    const memBoundPerf = (effectiveOi * memBwGbps) / 1000;
    const attainablePerf = Math.min(peakTflops, memBoundPerf);
    const mfu = ((attainablePerf / peakTflops) * 100).toFixed(2);
    const latencyMs = Math.max(1.2, (200 / attainablePerf)).toFixed(1);

    document.getElementById('masRidgePoint').innerText = Math.round(ridgePoint) + ' FLOP/B';
    document.getElementById('masAttainable').innerText = attainablePerf.toFixed(2) + ' TFLOP/s';
    document.getElementById('masMfu').innerText = mfu + ' %';
    document.getElementById('masLatency').innerText = latencyMs + ' ms / token';

    const regimeElem = document.getElementById('masRegime');
    if (effectiveOi >= ridgePoint) {
        regimeElem.innerText = '✔ COMPUTE-BOUND REGIME (Tensor Core ALUs 100% Saturated)';
        regimeElem.className = 'readout-card-val status-good';
    } else {
        regimeElem.innerText = '⚠️ MEMORY-BANDWIDTH BOUND (ALUs Idling ' + (100 - parseFloat(mfu)).toFixed(0) + '% of Cycles)';
        regimeElem.className = 'readout-card-val status-danger';
    }
}

// Lab 6: FlashAttention & Sparsity Engine
function updatePhdLab() {
    const seq = parseInt(document.getElementById('phdSeqSlider').value, 10);
    const dim = parseInt(document.getElementById('phdDimSlider').value, 10);
    const tile = parseInt(document.getElementById('phdTileSelect').value, 10);
    const sparsity = document.getElementById('phdSparsitySelect').value;

    document.getElementById('phdSeqVal').innerText = seq.toLocaleString() + ' Tokens';
    document.getElementById('phdDimVal').innerText = dim;

    const stdIoBytes = 4 * (seq * seq * 2) + 2 * (seq * dim * 2);
    const stdIoGb = (stdIoBytes / (1024 * 1024 * 1024)).toFixed(2);

    const flashIoBytes = 2 * (seq * dim * 2) + (tile * dim * 2);
    const flashIoGb = (flashIoBytes / (1024 * 1024 * 1024)).toFixed(2);

    const reductionRatio = (stdIoBytes / Math.max(1, flashIoBytes)).toFixed(1);
    const sramHit = Math.min(99.8, 98.0 + (tile / 256) * 1.5).toFixed(1);

    let speedMult = parseFloat(reductionRatio) > 20 ? 3.8 : 2.2;
    if (sparsity === 'sparse24') speedMult *= 2.0;

    document.getElementById('phdStdIo').innerText = stdIoGb + ' GB';
    document.getElementById('phdFlashIo').innerText = flashIoGb + ' GB';
    document.getElementById('phdIoReduction').innerText = reductionRatio + 'x Less IO';
    document.getElementById('phdSramHit').innerText = sramHit + ' %';

    const speedupElem = document.getElementById('phdSpeedup');
    speedupElem.innerText = '⚡ ' + speedMult.toFixed(2) + 'x Speedup (' + (sparsity === 'sparse24' ? 'IO-Tiling + 2:4 Sparse Cores' : 'IO-Aware Tiling') + ')';
}

// Lab 7: Trillion-Parameter Scaling Console
function updateProLab() {
    const paramsB = parseFloat(document.getElementById('proParamSlider').value);
    const tokensT = parseFloat(document.getElementById('proTokenSlider').value);
    const gpus = parseInt(document.getElementById('proGpuSlider').value, 10);
    const mfu = parseFloat(document.getElementById('proMfuSlider').value);
    const costPerHr = parseFloat(document.getElementById('proCostSlider').value);

    document.getElementById('proParamVal').innerText = paramsB + ' Billion';
    document.getElementById('proTokenVal').innerText = tokensT.toFixed(1) + ' Trillion';
    document.getElementById('proGpuVal').innerText = gpus.toLocaleString() + ' GPUs';
    document.getElementById('proMfuVal').innerText = mfu.toFixed(1) + ' %';
    document.getElementById('proCostVal').innerText = '$' + costPerHr.toFixed(2) + ' / hr';

    const totalZettaFlops = (6 * paramsB * tokensT * 1000) / 1000000;
    const h100PeakTflops = 989;
    const clusterThroughputFlops = gpus * h100PeakTflops * (mfu / 100) * 1e12;
    const totalFlops = 6 * (paramsB * 1e9) * (tokensT * 1e12);

    const seconds = totalFlops / clusterThroughputFlops;
    const days = (seconds / 86400).toFixed(1);
    const totalCostMillions = ((seconds / 3600) * gpus * costPerHr / 1e6).toFixed(1);
    const powerMw = ((gpus * 1020) / 1e6).toFixed(1);
    const bubbleFraction = ((8 - 1) / (120 + 8 - 1) * 100).toFixed(1);
    const inferenceCost = ((paramsB * 2 * 1e-9) * 0.002 * 1000000).toFixed(2);

    document.getElementById('proComputeZetta').innerText = totalZettaFlops.toFixed(2) + ' ZettaFLOPs';
    document.getElementById('proDays').innerText = days + ' Days';
    document.getElementById('proPowerMw').innerText = powerMw + ' Megawatts';
    document.getElementById('proTotalCost').innerText = '$' + totalCostMillions + ' Million';
    document.getElementById('proBubbleFraction').innerText = bubbleFraction + ' %';
    document.getElementById('proInferenceCost').innerText = '$' + inferenceCost + ' / 1M Tok';

    const verdictElem = document.getElementById('proVerdict');
    if (parseFloat(days) <= 60 && mfu >= 42) {
        verdictElem.innerText = '✔ HIGHLY FEASIBLE (World-Class MFU & Sub-60 Day Convergence)';
        verdictElem.style.color = '#8fd400';
    } else if (parseFloat(days) > 120) {
        verdictElem.innerText = '⚠️ CLUSTER OVERFLOW (Training duration exceeds 120 days, scale GPUs!)';
        verdictElem.style.color = '#ef4444';
    } else {
        verdictElem.innerText = '⚡ ACCEPTABLE (Standard production scaling profile)';
        verdictElem.style.color = '#38bdf8';
    }
}

// Quiz Explanations Database
const quizExplanations = {
    elem1: {
        true: "Correct! AI discovers patterns, edges, textures, and statistical associations directly from large training datasets rather than relying on hand-written logical if/then rules.",
        false: "Traditional code relies on manual rules, but AI learns automatically from example datasets, adapting to variations in lighting, angle, and shape."
    },
    elem2: {
        true: "Correct! The loss function measures the numerical discrepancy between the model's prediction and the ground-truth answer. The optimizer adjusts parameters to minimize this loss.",
        false: "Loss is the mathematical error metric indicating how wrong the guess was. Training continually adjusts weights to drive this error down toward zero."
    },
    elem3: {
        true: "Correct! GPUs and AI accelerators excel at massively parallel SIMD/tensor execution, processing thousands of simultaneous multiply-accumulate operations in parallel.",
        false: "While CPUs excel at fast single-threaded serial execution, AI workloads require massive parallel matrix arithmetic, making GPUs and tensor accelerators far faster."
    },
    middle1: {
        true: "Correct! The pre-activation value is the weighted sum plus bias: z = (3 * 2) + (-2 * 1) + 1 = 6 - 2 + 1 = 5.",
        false: "Remember the formula z = w1*x1 + w2*x2 + b. Multiplying pairs: 3*2 = 6, -2*1 = -2, sum = 4, plus bias 1 = 5."
    },
    middle2: {
        true: "Correct! ReLU (max(0, z)) requires only a single hardware comparison against zero and does not saturate for large positive inputs, resolving the vanishing gradient problem.",
        false: "Sigmoid involves expensive exponentiation and division that burns clock cycles, and its derivatives vanish for inputs outside [-3, 3], freezing training."
    },
    middle3: {
        true: "Correct! Multiplying a 1,024 x 1,024 matrix by a 1,024 vector requires 1,024 * 1,024 = 1,048,576 Multiply-Accumulate (MAC) operations.",
        false: "Every row in the 1,024-row matrix computes a dot product with the 1,024-element vector, giving 1,024 * 1,024 = 1,048,576 MACs."
    },
    high1: {
        true: "Correct! The gradient vector points in the direction of greatest functional increase. To minimize the loss function, we subtract the gradient scaled by the learning rate.",
        false: "Moving in the positive gradient direction maximizes loss (gradient ascent). To minimize error, optimization must follow the negative gradient direction."
    },
    high2: {
        true: "Correct! An excessively large learning rate causes updates to overshoot the minimum of the loss landscape, leading to oscillations or numerical divergence to infinity.",
        false: "High learning rates cause catastrophic divergence because the weight steps are too large to settle into the local minimum valley."
    },
    high3: {
        true: "Correct! Systolic arrays route intermediate partial sums and operands directly to adjacent Processing Elements, dramatically slashing power-hungry register file and SRAM memory reads.",
        false: "Memory access consumes up to 95% of ALU energy; systolic arrays pass data directly across neighboring PEs in a synchronized pulse, eliminating register file traffic."
    },
    college1: {
        true: "Correct! For large projection dimensions, the variance of the dot product scales with d_k. Dividing by sqrt(d_k) normalizes variance to 1, preventing softmax saturation.",
        false: "Without dividing by sqrt(d_k), large dot products yield extreme softmax logits, driving softmax gradients to zero and stalling backpropagation."
    },
    college2: {
        true: "Correct! BF16 preserves 8 exponent bits (the same as FP32), maintaining the dynamic range of ~10^±38 and eliminating numerical underflow without needing loss scaling.",
        false: "FP16 only has 5 exponent bits, causing frequent underflow or overflow during training. BF16's 8 exponent bits eliminate this instability."
    },
    college3: {
        true: "Correct! Computing Q * K^T produces an N x N matrix, which requires O(N^2) computation and O(N^2) memory footprint.",
        false: "Each of the N tokens must compute an attention score against all N tokens, making both memory and FLOP complexity quadratic: O(N^2)."
    },
    master1: {
        true: "Correct! During autoregressive decoding, generating each token requires streaming all model parameters from HBM while doing only 2 FLOPs per parameter, yielding OI ~ 1-2 FLOP/Byte.",
        false: "In decode mode, batch size is small and tokens are emitted one at a time. The GPU must read billions of weights from memory for minimal compute, hitting the memory bandwidth wall."
    },
    master2: {
        true: "Correct! GQA groups multiple query heads to share a single key-value head, reducing KV cache storage and memory traffic by up to 8x with minimal impact on model accuracy.",
        false: "In standard MHA, each query head requires its own KV head. GQA pools KV heads, drastically cutting the KV cache memory bandwidth footprint during autoregressive inference."
    },
    master3: {
        true: "Correct! Accumulating products in 32-bit registers prevents catastrophic cancellation and precision drift that would otherwise corrupt long dot-product summations.",
        false: "While inputs can be safely stored in BF16 or FP8, summing thousands of small products in 16-bit leads to severe rounding errors; FP32 accumulation preserves numerical integrity."
    },
    phd1: {
        true: "Correct! FlashAttention tiles Q, K, and V into fast on-chip SRAM and applies the online softmax algorithm to maintain running normalization without materializing the N x N matrix in HBM.",
        false: "Standard attention writes and reads the N x N attention matrix multiple times from HBM. FlashAttention keeps tiles in on-chip SRAM and computes softmax on-the-fly, reducing HBM IO to O(N)."
    },
    phd2: {
        true: "Correct! Unstructured sparsity suffers from non-coalesced memory reads and ALU divergence, while 2:4 structured sparsity is supported by hardware index metadata and Sparse Tensor Core datapaths.",
        false: "Unstructured zero-checking incurs severe memory latency penalties on SIMD/SIMT architectures. 2:4 sparsity guarantees fixed 50% density per 4-word block, doubling peak throughput in silicon."
    },
    phd3: {
        true: "Correct! SmoothQuant divides outlier activation channels by a per-channel scale s and multiplies corresponding weight channels by s, balancing dynamic ranges so both fit cleanly into INT8.",
        false: "Severe outlier channels in activations make INT8 quantization difficult. SmoothQuant mathematically absorbs the outlier magnitude into the weights, which are far easier to quantize."
    },
    pro1: {
        true: "Correct! Chinchilla scaling demonstrates that both model parameters N and training tokens D should scale in equal proportion (N ~ C^0.5, D ~ C^0.5) to achieve compute-optimal training loss.",
        false: "Kaplan's original scaling suggested scaling model parameters much faster than tokens, but Hoffmann et al. proved that parameters and tokens should scale equally at ~C^0.5."
    },
    pro2: {
        true: "Correct! In 1F1B scheduling across p pipeline stages and m micro-batches, the bubble fraction is exactly (p - 1) / (m + p - 1).",
        false: "The pipeline bubble overhead decreases as the number of micro-batches m increases relative to pipeline depth p, following F_bubble = (p - 1) / (m + p - 1)."
    },
    pro3: {
        true: "Correct! Model FLOPs Utilization (MFU) measures true algorithmic throughput based on 6ND FLOPs per token, ignoring redundant recomputations (like activation checkpointing) that artificially inflate HFU.",
        false: "Hardware FLOPs Utilization (HFU) counts all instructions executed by ALUs, including redundant recomputations. MFU measures true productive throughput toward model training."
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
    "1": { "title": "AI Puppy Explorer", "sub": "Level 1 Certificate", "desc": "has successfully demonstrated foundational proficiency in AI Concepts, Machine Learning Heuristics, Loss Functions, and Parallel Silicon Accelerators." },
    "2": { "title": "Perceptron & Matrix Practitioner", "sub": "Level 2 Certificate", "desc": "has demonstrated working competence in Perceptron Mechanics, Activation Functions (ReLU/Sigmoid), and Matrix-Vector Linear Algebra in Silicon." },
    "3": { "title": "Gradient Descent & Systolic Specialist", "sub": "Level 3 Certificate", "desc": "has demonstrated rigorous understanding of Calculus Backpropagation, Gradient Descent Optimization, and 2D Systolic Array Hardware Dataflow." },
    "4": { "title": "Transformer & Precision Architecture", "sub": "Level 4 Certificate", "desc": "has demonstrated academic mastery of Self-Attention Mechanisms, $O(N^2)$ Complexity, and Low-Precision Silicon Formats (BF16 & FP8)." },
    "5": { "title": "Tensor Core & Roofline Systems", "sub": "Level 5 Certificate", "desc": "has demonstrated master's-level competence in Tensor Core Microarchitecture, Modern LLM Blocks (RoPE, GQA, RMSNorm), and Roofline Performance Modeling." },
    "6": { "title": "Algorithmic-Silicon Co-Design", "sub": "Level 6 Certificate", "desc": "has mastered advanced research frontiers in Activation Outlier Quantization (AWQ/SmoothQuant), 2:4 Sparse Tensor Cores, and IO-Aware FlashAttention Kernel Tiling." },
    "7": { "title": "Principal AI Systems Architect", "sub": "Level 7 Certificate", "desc": "has demonstrated principal-level competence in Chinchilla Scaling Frontiers, 3D Distributed Parallelism (TP/PP/ZeRO-3), and Megawatt AI Cluster Economics." }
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
    var hash = 'CFS-AI-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Math Rendering Helper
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
}

// Initialization on DOMContentLoaded & load
window.addEventListener('DOMContentLoaded', () => {
    renderMath();

    // Initialize all 7 interactive labs
    updateElemLab();
    updateMidLab();
    updateHighLab();
    updateColLab();
    updateMasLab();
    updatePhdLab();
    updateProLab();
});

window.addEventListener('load', () => {
    renderMath();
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AI-L1-00000000-VERIFIED</div>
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
