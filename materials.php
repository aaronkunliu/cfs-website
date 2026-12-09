<?php
// CFS Semiconductor Material
// Standalone masterclasses from Elementary School to PhD and Semiconductor Industry Professionals.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Semiconductor Material | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Semiconductor Material: tailored masterclasses from Level 1 to Level 7 and foundry professionals. Crystal lattices, bandgaps, WBG SiC/GaN, 2D TMDs, wafer warpage, and interactive quizzes.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/materials.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Semiconductor Material | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering semiconductor material science from Level 1 to Level 7 and industry engineers.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/materials.php">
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
            max-width: 780px; margin: 0 auto 2rem;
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
        .level-hero-card h2 {
            font-size: 1.85rem; color: #fff; margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
        }
        .level-hero-card p {
            color: #d4d4d4; font-size: 1.05rem; line-height: 1.6; max-width: 900px;
        }

        /* Grid: Lecture & Interactive Tool */
        .level-content-grid {
            display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 1.75rem;
            margin-bottom: 2.5rem;
        }
        @media (max-width: 960px) {
            .level-content-grid { grid-template-columns: 1fr; }
        }

        /* Lecture Card */
        .lecture-card {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 1.75rem;
        }
        .lecture-card h3 {
            font-size: 1.25rem; color: #f2f2f2; margin-bottom: 1rem;
            display: flex; align-items: center; gap: 8px;
        }
        .lecture-card p {
            color: #d4d4d4; font-size: 0.95rem; line-height: 1.65;
            margin-bottom: 1.15rem;
        }
        .lecture-card ul {
            margin: 0 0 1.25rem 1.25rem; color: #d4d4d4; font-size: 0.92rem;
        }
        .lecture-card li { margin-bottom: 0.5rem; }

        /* Formula Box */
        .formula-box {
            background: #09121c; border-left: 4px solid #76b900;
            border-radius: 0 8px 8px 0; padding: 1rem 1.25rem;
            margin: 1.25rem 0; font-family: inherit;
        }
        .formula-box .formula-title {
            font-size: 0.76rem; font-weight: 750; text-transform: uppercase;
            color: #76b900; letter-spacing: 0.05em; margin-bottom: 0.4rem;
        }
        .formula-math {
            font-size: 1.15rem; color: #fff; margin: 0.4rem 0;
            overflow-x: auto; padding: 4px 0;
        }
        .formula-desc { font-size: 0.84rem; color: #a3a3a3; line-height: 1.45; }

        /* Interactive Solver / Lab Card */
        .lab-card {
            background: #0e1622; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 1.75rem;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .lab-card h3 {
            font-size: 1.2rem; color: #fff; margin-bottom: 0.5rem;
            display: flex; align-items: center; gap: 8px;
        }
        .lab-sub { font-size: 0.85rem; color: #a3a3a3; margin-bottom: 1.25rem; }

        .solver-form { display: flex; flex-direction: column; gap: 1rem; }
        .input-group { display: flex; flex-direction: column; gap: 4px; }
        .input-group label {
            font-size: 0.78rem; font-weight: 700; color: #a3a3a3;
            text-transform: uppercase; letter-spacing: 0.04em;
        }
        .input-row { display: flex; align-items: center; gap: 10px; }
        .input-row input[type="range"] { flex: 1; accent-color: #76b900; }
        .input-row .val-display {
            font-size: 0.86rem; font-weight: 700; color: #fff;
            background: #162436; border: 1px solid #253950;
            padding: 3px 8px; border-radius: 5px; min-width: 80px; text-align: right;
        }
        .input-row select {
            background: #162436; border: 1px solid #253950; color: #fff;
            padding: 6px 10px; border-radius: 6px; font-size: 0.88rem; width: 100%;
        }

        .solver-output-box {
            background: #070d14; border: 1px solid #1a2736;
            border-radius: 8px; padding: 1rem; margin-top: 1.25rem;
        }
        .solver-output-title {
            font-size: 0.72rem; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.05em; color: #8a8a8a; margin-bottom: 0.5rem;
        }
        .solver-output-val {
            font-size: 1.35rem; font-weight: 800; color: #38bdf8;
            font-family: monospace; line-height: 1.2;
        }
        .solver-output-sub { font-size: 0.82rem; color: #a3a3a3; margin-top: 4px; }

        /* Quiz Card Section */
        .quiz-card {
            background: #0c131d; border: 1px solid #1e2e42;
            border-radius: 12px; padding: 2rem; margin-bottom: 2rem;
        }
        .quiz-head {
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
            padding-bottom: 1rem; border-bottom: 1px solid #2a2a2a;
        }
        .quiz-title { font-size: 1.3rem; font-weight: 800; color: #fff; }
        .quiz-score-badge {
            font-size: 0.84rem; font-weight: 750; color: #76b900;
            background: #0d2920; border: 1px solid #14532d;
            padding: 4px 12px; border-radius: 20px;
        }

        .question-block {
            background: #080d14; border: 1px solid #1a2636;
            border-radius: 8px; padding: 1.25rem; margin-bottom: 1.25rem;
        }
        .question-text {
            font-size: 0.98rem; font-weight: 650; color: #f2f2f2;
            margin-bottom: 1rem;
        }
        .options-grid { display: flex; flex-direction: column; gap: 8px; }
        .option-btn {
            display: block; width: 100%;
            background: #111a26; border: 1px solid #2a2a2a;
            color: #d4d4d4; padding: 9px 14px; border-radius: 6px;
            font-size: 0.88rem; font-weight: 500; cursor: pointer;
            text-align: left; transition: all 0.15s ease;
            line-height: 1.5;
        }
        .option-btn .katex { white-space: normal; }
        .option-btn:hover:not(:disabled) {
            background: #1a2738; border-color: #38bdf8; color: #fff;
        }
        .option-btn.correct {
            background: #09261c !important; border-color: #76b900 !important;
            color: #c6ec8a !important; font-weight: 650;
        }
        .option-btn.incorrect {
            background: #2b0d13 !important; border-color: #ef4444 !important;
            color: #fca5a5 !important;
        }
        .option-btn:disabled { cursor: default; }

        .explanation-box {
            display: none; margin-top: 0.75rem; padding: 0.75rem 1rem;
            border-radius: 6px; font-size: 0.85rem; line-height: 1.45;
        }
        .explanation-box.show { display: block; }
        .explanation-box.correct { background: #071c14; border: 1px solid #76b900; color: #d9f2b0; }
        .explanation-box.incorrect { background: #24090e; border: 1px solid #dc2626; color: #fecaca; }

        /* Certificate / Badge box */
        .mastery-badge-box {
            display: block; background: linear-gradient(135deg, #0a2118 0%, #0d2633 100%);
            border: 2px solid #76b900; border-radius: 12px;
            padding: 1.75rem; text-align: center; margin-top: 1.5rem;
            animation: badgePop 0.3s ease;
        }
        .mastery-badge-box.show { display: block; }
        @keyframes badgePop {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .badge-ico { font-size: 3rem; margin-bottom: 0.5rem; }
        .badge-title { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 0.25rem; }
        .badge-sub { font-size: 0.92rem; color: #d9f2b0; margin-bottom: 1rem; }

        /* Simulators Banner */
        .simulators-footer-bar {
            background: #0e1622; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 1.5rem; display: flex;
            justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem; margin-top: 2rem;
        }
        .sim-bar-left h4 { font-size: 1.1rem; color: #fff; margin-bottom: 0.25rem; }
        .sim-bar-left p { color: #a3a3a3; font-size: 0.86rem; }
        .sim-links-row { display: flex; gap: 8px; flex-wrap: wrap; }
        .sim-btn {
            background: #172433; border: 1px solid #283a4f; color: #38bdf8;
            padding: 6px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600;
        }
        .sim-btn:hover { background: #203348; color: #fff; text-decoration: none; }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-metrics { grid-template-columns: repeat(2, 1fr); }
            .header { padding: 10px 16px; }
            .hero { padding: 2rem 1rem 1.5rem; }
            .quiz-card { padding: 1.25rem; }
        }

        /* Certificate claim form + modal */
        .cert-form { display: flex; gap: 10px; max-width: 420px; margin: 0.75rem auto 0; flex-wrap: wrap; justify-content: center; }
        .cert-input {
            flex: 1; min-width: 200px; background: #000000; border: 1px solid #283a4f;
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

        /* Certificate Banner (golden standard) */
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
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
        </svg>
        ChipFoundryServices
    </a>
    <nav class="header-nav">
        <a href="/">Home</a>
        <a href="/materials.php" style="color:#76b900;font-weight:700;">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php">Infrastructure Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/transistor.php">Transistor Lab</a>
        <a href="/power.php">Power Sim</a>
        <a href="/warpage.php">Wafer Warpage</a>
        <a href="/request-assessment/" class="cta-header-btn">Request Assessment &rarr;</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#127891; CFS Semiconductor Material</div>
    <h1>Master Semiconductor Materials<br>From Level 1 to Level 7 &amp; Fab</h1>
    <p class="hero-desc">
        Whether you are taking your first look at beach sand and atoms or modeling atomic-layer defect thermodynamics for a 2nm sub-monolayer tapeout, explore our tiered masterclasses, physical solvers, and interactive quizzes.
    </p>

    <div class="hero-metrics">
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Academic &amp; Fab Tiers</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Graded Quizzes</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Live Physical Solvers</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">100%</div>
            <div class="metric-lbl">Free Engineering Access</div>
        </div>
    </div>
</section>

<!-- Level Navigation Tabs -->
<div class="levels-nav-wrap">
    <nav class="levels-nav" id="levelsNav">
        <button class="level-tab-btn active" onclick="switchLevel('elem')">&#127922; L1: Level 1</button>
        <button class="level-tab-btn" onclick="switchLevel('middle')">&#127979; L2: Level 2</button>
        <button class="level-tab-btn" onclick="switchLevel('high')">&#128208; L3: Level 3</button>
        <button class="level-tab-btn" onclick="switchLevel('college')">&#127891; L4</button>
        <button class="level-tab-btn" onclick="switchLevel('master')">&#128300; L5</button>
        <button class="level-tab-btn" onclick="switchLevel('phd')">&#129514; L6</button>
        <button class="level-tab-btn" onclick="switchLevel('pro')">&#127981; L7</button>
    </nav>
</div>

<!-- Main Course Content -->
<main class="course-container">

    <!-- ========================================== -->
    <!-- LEVEL 1: ELEMENTARY SCHOOL (KIDS)          -->
    <!-- ========================================== -->
    <section class="level-section active" id="level-elem">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 1</span>
            <h2>What is Sand? How Rocks Become Computer Chips</h2>
            <p>
                Have you ever held beach sand in your hand? Sand is mostly quartz, made of silicon and oxygen atoms. When scientists purify this sand, melt it into giant crystals, and slice it thin, it becomes the brain inside your phone, video games, and electric cars!
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#128161; Core Lessons for Young Explorers</h3>
                <p>
                    <strong>1. The Building Blocks:</strong> Everything in our universe is made of tiny LEGO blocks called <em>atoms</em>. Silicon atoms are special because they love holding hands with four other silicon atoms in a perfect, shiny grid called a <strong>crystal</strong>.
                </p>
                <p>
                    <strong>2. From Sand to Shiny Discs:</strong> We heat quartz rocks hotter than a volcano ($1,900^\circ\text{C}$) to remove the oxygen. Then we pull a giant 99.9999999% pure crystal cylinder and slice it into discs called <strong>wafers</strong>.
                </p>
                <p>
                    <strong>3. Tiny Electric Highways:</strong> On each wafer, we use beams of light to draw billions of microscopic switches. When electricity flows, the switches flip on and off like tiny lightbulbs, letting your toys play music and your games render 3D graphics!
                </p>

                <div class="formula-box">
                    <div class="formula-title">&#127891; Silicon Atom Recipe</div>
                    <div class="formula-math">$$\text{14 Protons} + \text{14 Neutrons} + \text{14 Electrons}$$</div>
                    <div class="formula-desc">The 14 electrons sit in three rings: 2 in the inner ring, 8 in the middle ring, and 4 in the outer ring waiting to make friends!</div>
                </div>
            </div>

            <!-- Lab Card: Atom Builder -->
            <div class="lab-card">
                <div>
                    <h3>&#9883;&#65039; Silicon Atom &amp; Wafer Lab</h3>
                    <div class="lab-sub">Add electrons to watch silicon's outer shell balance!</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Outer Shell Electrons (Valence)</label>
                            <div class="input-row">
                                <input type="range" id="elemElectrons" min="1" max="8" value="4" oninput="updateElemLab(this.value)">
                                <span class="val-display" id="elemElectronsVal">4 e⁻</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Atom Status</div>
                    <div class="solver-output-val" id="elemResultStatus">Perfect Silicon (4 Valence Electrons)</div>
                    <div class="solver-output-sub" id="elemResultDesc">With 4 outer electrons, silicon shares perfectly with 4 neighbors to build solid crystal wafers!</div>
                </div>
            </div>
        </div>

        <!-- Quiz 1 -->
        <div class="quiz-card" id="quiz-elem">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 1 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="elem1">
                <div class="question-text">1. Where does the silicon used to make computer chips originally come from?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">A. Plastic water bottles</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">B. Beach sand and quartz rock (SiO₂)</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">C. Wood from tall trees</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 3, false)">D. Pure ocean water</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="question-block" data-q="elem2">
                <div class="question-text">2. How many outer electrons (valence electrons) does a silicon atom have?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">A. 1 electron</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, false)">B. 2 electrons</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, true)">C. 4 electrons</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 3, false)">D. 10 electrons</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="question-block" data-q="elem3">
                <div class="question-text">3. Why do engineers slice giant silicon crystals into thin discs called wafers?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, false)">A. Because round wafers taste like cookies</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, true)">B. To provide flat surfaces where millions of microscopic switches can be printed</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">C. To make them soft and bendable</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 3, false)">D. To change silicon into plastic</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('middle')">Advance to Level 2 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-elem">
                <h4>Junior Silicon Explorer Certified!</h4>
                <p>You have mastered the foundational building blocks of semiconductor materials.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="elem_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('elem')">Claim Level 1 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 2: JUNIOR MIDDLE SCHOOL              -->
    <!-- ========================================== -->
    <section class="level-section" id="level-middle">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 2</span>
            <h2>Conductors, Insulators, and the Magic of Semiconductors</h2>
            <p>
                In physics, materials are classified by how easily electric charges move through them. Metals conduct electricity freely, while rubber and glass block it completely. Silicon sits in the magical sweet spot: a material whose conductivity can be controlled with voltage and temperature.
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#9889; Understanding Electrical Flow</h3>
                <p>
                    <strong>Conductors:</strong> Metals like Copper ($Cu$) and Gold ($Au$) have a sea of delocalized electrons that drift easily when any small electric field is applied.
                </p>
                <p>
                    <strong>Insulators:</strong> In Quartz ($SiO_2$) or Diamond, all valence electrons are locked into tight covalent bonds. It takes huge energy ($> 5\text{ eV}$) to knock an electron free.
                </p>
                <p>
                    <strong>The Semiconductor Switch:</strong> Pure silicon has high electrical resistance at cold temperatures. But by giving electrons a slight nudge—through a voltage pulse or thermal energy—electrons jump across the gap into free conduction states!
                </p>

                <div class="formula-box">
                    <div class="formula-title">Ohm's Law &amp; Material Resistivity</div>
                    <div class="formula-math">$$R = \rho \frac{L}{A} \quad \Longleftrightarrow \quad \sigma = \frac{1}{\rho}$$</div>
                    <div class="formula-desc">Where $R$ is resistance, $\rho$ is resistivity, and $\sigma$ is conductivity. Silicon's conductivity can be altered by a factor of $10^8$ through engineering!</div>
                </div>
            </div>

            <!-- Lab Card: Conductivity Slider -->
            <div class="lab-card">
                <div>
                    <h3>&#127914; Temperature &amp; Voltage Switch Lab</h3>
                    <div class="lab-sub">Observe how thermal energy frees electrons in silicon.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Material Temperature (Kelvin)</label>
                            <div class="input-row">
                                <input type="range" id="midTemp" min="100" max="500" value="300" oninput="updateMidLab(this.value)">
                                <span class="val-display" id="midTempVal">300 K</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Estimated Conductivity Ratio vs Cold ($100\text{ K}$)</div>
                    <div class="solver-output-val" id="midConductivityVal">14,200&times; Higher</div>
                    <div class="solver-output-sub">As temperature rises, thermal energy kicks electrons into the conduction band, decreasing electrical resistance.</div>
                </div>
            </div>
        </div>

        <!-- Quiz 2 -->
        <div class="quiz-card" id="quiz-middle">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 2 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="middleScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mid1">
                <div class="question-text">1. What fundamental characteristic distinguishes a semiconductor from a metal conductor like copper?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid1', 0, false)">A. Semiconductors are always magnetic</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 1, true)">B. A semiconductor's electrical conductivity can be switched ON and OFF with electric signals</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 2, false)">C. Metals never conduct electricity at room temperature</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 3, false)">D. Semiconductors are made completely out of air</button>
                </div>
                <div class="explanation-box" id="expl-mid1"></div>
            </div>

            <div class="question-block" data-q="mid2">
                <div class="question-text">2. In digital computing, what do the ON and OFF states of a semiconductor switch represent?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid2', 0, false)">A. Positive and negative weights</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 1, true)">B. Binary digits: 1 (ON) and 0 (OFF)</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 2, false)">C. Fast and slow mechanical gears</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 3, false)">D. Audio frequencies</button>
                </div>
                <div class="explanation-box" id="expl-mid2"></div>
            </div>

            <div class="question-block" data-q="mid3">
                <div class="question-text">3. What happens to the electrical resistance of pure silicon when its temperature increases?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid3', 0, false)">A. Its resistance increases, blocking all current</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 1, true)">B. Its resistance decreases because thermal energy excites more electrons into mobile conduction states</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 2, false)">C. It turns into liquid gold</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 3, false)">D. Nothing happens to silicon at any temperature</button>
                </div>
                <div class="explanation-box" id="expl-mid3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('high')">Advance to Level 3 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-middle">
                <h4>Semiconductor Switch Master Certified!</h4>
                <p>You understand how semiconductors bridge conductors and insulators to create modern computation.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="middle_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('middle')">Claim Level 2 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 3: HIGH SCHOOL                       -->
    <!-- ========================================== -->
    <section class="level-section" id="level-high">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 3</span>
            <h2>The Periodic Table, Valence Bonds &amp; Doping: P-type vs N-type</h2>
            <p>
                Pure silicon (intrinsic) has very low conductivity because all four valence electrons are locked in covalent bonds. To build diodes, transistors, and solar cells, chemical engineers perform <em>doping</em>: replacing one out of every million silicon atoms with Group III or Group V impurities.
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#129514; Doping Chemistry &amp; The P-N Junction</h3>
                <p>
                    <strong>Group IV (Silicon, Germanium):</strong> 4 valence electrons forming a diamond cubic crystal structure with tetrahedral bonding angles ($109.5^\circ$).
                </p>
                <p>
                    <strong>N-Type Doping (Donors):</strong> Adding Group V elements (Phosphorus $P$, Arsenic $As$, Antimony $Sb$) brings 5 valence electrons. Four bond with neighboring silicon atoms; the 5th electron is loosely bound ($E_d \approx 0.045\text{ eV}$) and easily ionizes at room temperature, becoming a free conduction electron.
                </p>
                <p>
                    <strong>P-Type Doping (Acceptors):</strong> Adding Group III elements (Boron $B$, Gallium $Ga$, Indium $In$) brings 3 valence electrons. One covalent bond lacks an electron, creating a <strong>hole</strong> ($h^+$) that acts like a positive charge carrier.
                </p>

                <div class="formula-box">
                    <div class="formula-title">Law of Mass Action &amp; Charge Neutrality</div>
                    <div class="formula-math">$$n \cdot p = n_i^2 \quad \text{and} \quad n + N_A^- = p + N_D^+$$</div>
                    <div class="formula-desc">At $300\text{ K}$, intrinsic silicon has $n_i \approx 1.5 \times 10^{10}\text{ cm}^{-3}$. Doping with $N_D = 10^{16}\text{ cm}^{-3}$ raises electron density a million-fold!</div>
                </div>
            </div>

            <!-- Lab Card: Doping Calculator -->
            <div class="lab-card">
                <div>
                    <h3>&#9879;&#65039; Doping Carrier Calculator</h3>
                    <div class="lab-sub">Select dopant species and concentration to see carrier populations.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Dopant Type</label>
                            <div class="input-row">
                                <select id="highDopantType" onchange="updateHighLab()">
                                    <option value="donor">N-Type (Phosphorus / Donor ND)</option>
                                    <option value="acceptor">P-Type (Boron / Acceptor NA)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Dopant Concentration (atoms / cm³)</label>
                            <div class="input-row">
                                <input type="range" id="highDopantLog" min="14" max="19" step="0.5" value="16" oninput="updateHighLab()">
                                <span class="val-display" id="highDopantVal">1.0 &times; 10¹⁶</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Majority &amp; Minority Carriers</div>
                    <div class="solver-output-val" id="highResultMaj">n = 1.0 &times; 10¹⁶ cm⁻³</div>
                    <div class="solver-output-sub" id="highResultMin">Minority p = 2.25 &times; 10⁴ cm⁻³ (Ratio: 4.4 &times; 10¹¹)</div>
                </div>
            </div>
        </div>

        <!-- Quiz 3 -->
        <div class="quiz-card" id="quiz-high">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 3 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="high1">
                <div class="question-text">1. Which element from Group III of the periodic table is the standard acceptor dopant for producing P-type silicon?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, false)">A. Arsenic (As)</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, false)">B. Phosphorus (P)</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, true)">C. Boron (B)</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 3, false)">D. Nitrogen (N)</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="question-block" data-q="high2">
                <div class="question-text">2. According to the Law of Mass Action in thermal equilibrium ($n \cdot p = n_i^2$), what happens to minority hole concentration ($p$) when a donor concentration ($N_D = 10^{17}\text{ cm}^{-3}$) is introduced?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, false)">A. Hole concentration increases proportionally</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, true)">B. Hole concentration decreases dramatically to maintain the constant product $n_i^2$</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, false)">C. Hole concentration drops to absolute zero</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 3, false)">D. The intrinsic carrier density $n_i$ increases to match $N_D$</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="question-block" data-q="high3">
                <div class="question-text">3. What is formed at the metallurgical interface where a P-type and an N-type semiconductor meet?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, false)">A. A superconductor with zero resistance</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, true)">B. A depletion region with a built-in electric field that forms a diode</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, false)">C. Pure amorphous quartz glass</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 3, false)">D. A metallic alloy</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('college')">Advance to Level 4 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-high">
                <h4>Semiconductor Doping Specialist Certified!</h4>
                <p>You have mastered valence bonding, dopant ionization, and carrier concentration equilibria.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="high_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('high')">Claim Level 3 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 4: UNDERGRADUATE / COLLEGE           -->
    <!-- ========================================== -->
    <section class="level-section" id="level-college">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 4 &middot; Undergraduate / College</span>
            <h2>Solid-State Physics: Energy Bandgaps, Effective Mass &amp; Drift-Diffusion</h2>
            <p>
                At level, semiconductor behavior is modeled using quantum mechanics and statistical thermodynamics. Electrons in periodic crystal potentials form energy bands governed by the Kronig-Penney model, Fermi-Dirac statistics, and Boltzmann transport.
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#128218; E-k Dispersion &amp; Carrier Dynamics</h3>
                <p>
                    <strong>Band Curvature &amp; Effective Mass:</strong> An electron's acceleration in crystal momentum space ($\hbar \vec{k}$) reflects the periodic lattice potential:
                </p>
                <div class="formula-box">
                    <div class="formula-title">Effective Mass Tensor</div>
                    <div class="formula-math">$$m^* = \hbar^2 \left( \frac{\partial^2 E}{\partial k^2} \right)^{-1}$$</div>
                    <div class="formula-desc">High curvature $\implies$ low effective mass $\implies$ high electron mobility ($\mu_n \approx 1400\text{ cm}^2/\text{V}\cdot\text{s}$ in $Si$, $8500\text{ cm}^2/\text{V}\cdot\text{s}$ in $GaAs$).</div>
                </div>
                <p>
                    <strong>Direct vs. Indirect Bandgaps:</strong> In Silicon, the conduction band minimum sits at $k \approx 0.85 \frac{2\pi}{a}$ along the [100] axis, whereas the valence band maximum is at the $\Gamma$-point ($k = 0$). Interband recombination requires emitting or absorbing a phonon to conserve momentum, resulting in long radiative lifetimes ($\sim 1\text{ ms}$). In direct bandgap materials ($GaAs, InP$), electrons drop directly from $E_C$ to $E_V$ emitting a photon ($\tau \sim 1\text{ ns}$).
                </p>
                <p>
                    <strong>Drift-Diffusion Transport:</strong> Total current is the superposition of field-driven drift and concentration gradient-driven diffusion:
                </p>
                <div class="formula-box">
                    <div class="formula-title">Total Carrier Current Densities</div>
                    <div class="formula-math">$$J_n = q n \mu_n \mathcal{E} + q D_n \frac{dn}{dx}, \quad \frac{D_n}{\mu_n} = \frac{k_B T}{q}$$</div>
                </div>
            </div>

            <!-- Lab Card: Varshni Equation Solver -->
            <div class="lab-card">
                <div>
                    <h3>&#128202; Varshni Bandgap &amp; $n_i$ Calculator</h3>
                    <div class="lab-sub">Calculate temperature-dependent bandgap $E_g(T)$ and intrinsic carrier density $n_i$.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Material</label>
                            <div class="input-row">
                                <select id="colMaterial" onchange="updateColLab()">
                                    <option value="Si">Silicon (Si, Eg0 = 1.17 eV)</option>
                                    <option value="GaAs">Gallium Arsenide (GaAs, Eg0 = 1.52 eV)</option>
                                    <option value="Ge">Germanium (Ge, Eg0 = 0.74 eV)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Operating Temperature (K)</label>
                            <div class="input-row">
                                <input type="range" id="colTemp" min="77" max="600" value="300" oninput="updateColLab()">
                                <span class="val-display" id="colTempVal">300 K</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Computed Bandgap &amp; Intrinsic Carrier Density</div>
                    <div class="solver-output-val" id="colResultEg">Eg = 1.125 eV</div>
                    <div class="solver-output-sub" id="colResultNi">ni = 1.05 &times; 10¹⁰ cm⁻³</div>
                </div>
            </div>
        </div>

        <!-- Quiz 4 -->
        <div class="quiz-card" id="quiz-college">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 4 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="collegeScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="col1">
                <div class="question-text">1. Why is silicon unsuitable for efficient semiconductor laser diodes, whereas GaAs is widely used?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col1', 0, false)">A. Silicon has a negative effective mass tensor</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 1, true)">B. Silicon is an indirect bandgap semiconductor requiring simultaneous phonon emission/absorption to conserve crystal momentum</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 2, false)">C. GaAs has zero conduction band electrons</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 3, false)">D. Silicon decomposes into quartz when illuminated</button>
                </div>
                <div class="explanation-box" id="expl-col1"></div>
            </div>

            <div class="question-block" data-q="col2">
                <div class="question-text">2. According to the Einstein relation ($\frac{D}{\mu} = \frac{k_B T}{q}$), what is the approximate thermal voltage ($V_t = \frac{k_B T}{q}$) at room temperature ($300\text{ K}$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col2', 0, false)">A. 0.700 V</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 1, false)">B. 1.120 V</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 2, true)">C. 0.0259 V (25.9 mV)</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 3, false)">D. 5.000 V</button>
                </div>
                <div class="explanation-box" id="expl-col2"></div>
            </div>

            <div class="question-block" data-q="col3">
                <div class="question-text">3. At high electric fields ($\mathcal{E} > 10^4\text{ V/cm}$), why does carrier drift velocity in silicon saturate at $v_{sat} \approx 10^7\text{ cm/s}$ rather than continuing to rise linearly?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col3', 0, false)">A. The mass of the electron becomes infinitely large</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 1, true)">B. Electrons acquire sufficient kinetic energy to emit optical phonons, which rapidly dissipates momentum</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 2, false)">C. The valence band merges into the conduction band</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 3, false)">D. The dielectric permittivity drops to zero</button>
                </div>
                <div class="explanation-box" id="expl-col3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('master')">Advance to Level 5 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-college">
                <h4>Solid-State Physicist Certified!</h4>
                <p>You possess-level mastery of $E\text{-}k$ dispersion, effective mass, and drift-diffusion transport.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="college_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('college')">Claim Level 4 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 5: POST-GRADUATE / MASTER'S          -->
    <!-- ========================================== -->
    <section class="level-section" id="level-master">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 5 &middot; Master's Degree</span>
            <h2>Wide-Bandgap Semiconductors (SiC, GaN) &amp; High-k Dielectrics</h2>
            <p>
                Modern power conversion, RF communications, and advanced CMOS scaling require wide-bandgap (WBG) materials and high-$\kappa$ gate stacks. These materials overcome the fundamental Johnson and Baliga limits of silicon.
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#9889; WBG Physics &amp; Heterojunctions</h3>
                <p>
                    <strong>Silicon Carbide ($4H\text{-SiC}$):</strong> Bandgap $E_g = 3.26\text{ eV}$, critical electric breakdown field $E_{crit} = 3.0\text{ MV/cm}$ ($10\times$ silicon). Baliga's Figure of Merit ($BFOM = \epsilon_s \mu E_{crit}^3$) is $> 500\times$ higher than Si, slashing specific on-resistance $R_{on,sp}$ in $1200\text{V}$ EV inverter MOSFETs.
                </p>
                <p>
                    <strong>Gallium Nitride ($GaN$) &amp; 2DEG:</strong> Wurtzite GaN has strong spontaneous ($P_{SP}$) and piezoelectric ($P_{PE}$) polarization. Epitaxially growing an $Al_{0.25}Ga_{0.75}N$ barrier on GaN induces sheet charge:
                </p>
                <div class="formula-box">
                    <div class="formula-title">2D Electron Gas Polarization Sheet Density</div>
                    <div class="formula-math">$$n_s = \frac{\sigma_{pol}}{q} - \left( \frac{\epsilon_0 \epsilon_r}{q^2 d} \right) \left( q \phi_b + E_F - \Delta E_C \right)$$</div>
                    <div class="formula-desc">Yields $n_s > 10^{13}\text{ cm}^{-2}$ with mobility $\mu > 2000\text{ cm}^2/\text{V}\cdot\text{s}$ at the interface with ZERO intentional doping!</div>
                </div>
                <p>
                    <strong>High-$\kappa$ Dielectrics:</strong> Replacing $SiO_2$ ($\kappa = 3.9$) with Hafnium Dioxide ($HfO_2$, $\kappa \approx 25$) maintains gate capacitance $C_{ox} = \frac{\kappa \epsilon_0}{t_{phys}}$ while allowing a physically thicker film to suppress direct quantum tunneling:
                </p>
                <div class="formula-box">
                    <div class="formula-title">Equivalent Oxide Thickness (EOT)</div>
                    <div class="formula-math">$$EOT = t_{high-\kappa} \cdot \left( \frac{\kappa_{SiO_2}}{\kappa_{high-\kappa}} \right) \approx \frac{t_{HfO_2}}{6.4}$$</div>
                </div>
            </div>

            <!-- Lab Card: BFOM Benchmarker -->
            <div class="lab-card">
                <div>
                    <h3>&#9874;&#65039; Baliga Figure of Merit (BFOM) Solver</h3>
                    <div class="lab-sub">Compare specific on-resistance limit $R_{on,sp} = \frac{4 V_B^2}{\epsilon_s \mu E_c^3}$.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Semiconductor Material</label>
                            <div class="input-row">
                                <select id="masMaterial" onchange="updateMasLab()">
                                    <option value="Si">Silicon (Si) - Baseline (1.0&times;)</option>
                                    <option value="4H-SiC">4H-Silicon Carbide (4H-SiC)</option>
                                    <option value="GaN">Gallium Nitride (GaN)</option>
                                    <option value="Diamond">Diamond (C)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Required Breakdown Voltage ($V_B$)</label>
                            <div class="input-row">
                                <input type="range" id="masVoltage" min="300" max="3300" step="100" value="1200" oninput="updateMasLab()">
                                <span class="val-display" id="masVoltageVal">1200 V</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Theoretical Min Specific On-Resistance ($R_{on,sp}$)</div>
                    <div class="solver-output-val" id="masResultRon">0.82 mΩ·cm²</div>
                    <div class="solver-output-sub" id="masResultBfom">BFOM: 730&times; Silicon (Dramatic conduction loss reduction)</div>
                </div>
            </div>
        </div>

        <!-- Quiz 5 -->
        <div class="quiz-card" id="quiz-master">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 5 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="masterScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mas1">
                <div class="question-text">1. What physical mechanism creates the high-density Two-Dimensional Electron Gas (2DEG) at an undoped AlGaN/GaN heterojunction?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas1', 0, false)">A. Thermal generation across a zero bandgap</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 1, true)">B. Polarization divergence ($\nabla \cdot \vec{P} \neq 0$) from spontaneous and piezoelectric polarization mismatch</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 2, false)">C. Heavy ion implantation of phosphorus acceptors</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 3, false)">D. Magnetic eddy currents</button>
                </div>
                <div class="explanation-box" id="expl-mas1"></div>
            </div>

            <div class="question-block" data-q="mas2">
                <div class="question-text">2. How does Baliga's Figure of Merit for power semiconductors scale with the critical breakdown field ($E_{crit}$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas2', 0, false)">A. Linearly ($\propto E_{crit}$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 1, false)">B. Quadratically ($\propto E_{crit}^2$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 2, true)">C. Cubically ($\propto E_{crit}^3$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 3, false)">D. Inversely ($\propto 1/E_{crit}$)</button>
                </div>
                <div class="explanation-box" id="expl-mas2"></div>
            </div>

            <div class="question-block" data-q="mas3">
                <div class="question-text">3. Why does high-$\kappa$ $HfO_2$ ($\kappa \approx 25$) suppress gate leakage compared to $SiO_2$ ($\kappa = 3.9$) for an identical Equivalent Oxide Thickness (EOT)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas3', 0, false)">A. It eliminates gate voltage completely</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 1, true)">B. Its high dielectric constant allows a physically thicker physical barrier ($t_{phys} \approx 6.4 \times EOT$), drastically decreasing quantum tunneling probability</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 2, false)">C. It converts leakage current into radio waves</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 3, false)">D. It increases carrier effective mass to infinity</button>
                </div>
                <div class="explanation-box" id="expl-mas3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('phd')">Advance to Level 6 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-master">
                <h4>Wide-Bandgap &amp; High-k Master Certified!</h4>
                <p>You have mastered 2DEG polarization mechanics, BFOM optimization, and advanced gate dielectric scaling.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="master_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('master')">Claim Level 5 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 6: PHD & POST-DOCTORAL               -->
    <!-- ========================================== -->
    <section class="level-section" id="level-phd">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 6 &middot; PhD &amp; Post-Doctoral</span>
            <h2>2D TMD Monolayers, Quantum Confinement, ALD &amp; DFT Modeling</h2>
            <p>
                At the atomic frontier (sub-2nm nodes, CFETs), silicon fins suffer quantum confinement mobility degradation and extreme short-channel effects. Research focuses on Transition Metal Dichalcogenide (TMD) monolayers, contact resistance Fermi depinning, and atomic layer deposition (ALD).
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#129514; Sub-Nanometer Electrostatics &amp; Contacts</h3>
                <p>
                    <strong>The 2D Electrostatic Scaling Length ($\lambda$):</strong> Monolayer $MoS_2$ and $WS_2$ have an atomic physical thickness $t_{ch} \approx 0.65\text{ nm}$ with pristine surfaces lacking out-of-plane dangling bonds:
                </p>
                <div class="formula-box">
                    <div class="formula-title">Natural Electrostatic Length Scale</div>
                    <div class="formula-math">$$\lambda = \sqrt{\frac{\epsilon_{ch}}{\epsilon_{ox}} t_{ch} t_{ox}}$$</div>
                    <div class="formula-desc">Because $t_{ch} < 1\text{ nm}$, $\lambda$ drops below $1.5\text{ nm}$, providing gate control that suppresses Drain-Induced Barrier Lowering (DIBL $< 30\text{ mV/V}$) down to sub-10nm gate lengths!</div>
                </div>
                <p>
                    <strong>Fermi-Level Pinning &amp; Semimetallic Contacts:</strong> 3D metals (Ti, Ni, Au) deposit with interface states (MIGS) that pin the Fermi level within the bandgap, creating high Schottky barriers ($\Phi_{Bn} > 0.3\text{ eV}$) and contact resistances ($R_c > 1000\ \Omega\cdot\mu\text{m}$).
                </p>
                <p>
                    Semimetallic contacts like <strong>Bismuth ($Bi(0001)$)</strong> and <strong>Antimony ($Sb(0001)$)</strong> have zero density of states at $E_F$ and suppress MIGS, achieving orbital hybridization with the conduction band without gap states. This depins the Fermi level, dropping $R_c < 100\ \Omega\cdot\mu\text{m}$ approaching the quantum ballistic limit ($R_Q = \frac{h}{2 e^2 M}$).
                </p>
            </div>

            <!-- Lab Card: 2D Channel Solver -->
            <div class="lab-card">
                <div>
                    <h3>&#129514; 2D Natural Length &amp; Contact Resistance Lab</h3>
                    <div class="lab-sub">Solve scaling length $\lambda$ and thermionic contact resistance $R_c$.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>2D Material Channel</label>
                            <div class="input-row">
                                <select id="phdMaterial" onchange="updatePhdLab()">
                                    <option value="MoS2">Monolayer MoS2 (tch = 0.65 nm, εch = 7.0)</option>
                                    <option value="WS2">Monolayer WS2 (tch = 0.65 nm, εch = 6.5)</option>
                                    <option value="SiFin">Silicon Fin (tfin = 3.0 nm, εch = 11.7)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Effective EOT ($t_{ox}$ equivalent)</label>
                            <div class="input-row">
                                <input type="range" id="phdEot" min="0.5" max="2.0" step="0.1" value="0.8" oninput="updatePhdLab()">
                                <span class="val-display" id="phdEotVal">0.8 nm</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Electrostatic Scaling Length ($\lambda$)</div>
                    <div class="solver-output-val" id="phdResultLambda">&lambda; = 1.18 nm</div>
                    <div class="solver-output-sub" id="phdResultDesc">Allows physical gate length $L_g \approx 4\lambda \approx 4.7\text{ nm}$ while maintaining steep subthreshold swing ($SS < 65\text{ mV/dec}$).</div>
                </div>
            </div>
        </div>

        <!-- Quiz 6 -->
        <div class="quiz-card" id="quiz-phd">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 6 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="phd1">
                <div class="question-text">1. What fundamental property enables monolayer transition metal dichalcogenides (TMDs) to maintain electrostatic gate control at gate lengths below 10nm?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, false)">A. Zero effective mass across all valleys</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, true)">B. Atomically thin monolayer body ($\approx 0.65\text{ nm}$) drastically reducing the electrostatic scaling length $\lambda$</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">C. High magnetic permeability</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 3, false)">D. Absence of valence electrons</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="question-block" data-q="phd2">
                <div class="question-text">2. Why do semimetallic Bismuth ($Bi$) or Antimony ($Sb$) contacts dramatically lower contact resistance on monolayer $MoS_2$?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, false)">A. They increase the Schottky barrier height above 1.0 eV</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, true)">B. Their zero Fermi-level density of states suppresses Metal-Induced Gap States (MIGS), depinning the Fermi level and achieving near-zero Schottky barrier height</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, false)">C. They dissolve the $MoS_2$ into a bulk liquid</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 3, false)">D. They cause permanent dielectric breakdown</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="question-block" data-q="phd3">
                <div class="question-text">3. In density functional theory (DFT) simulations of monolayer $WS_2$, what induces the large valence band spin-orbit splitting ($\sim 400\text{ meV}$) at the $K/K'$ valleys?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, false)">A. Applied magnetic bias of 100 Tesla</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, true)">B. Broken spatial inversion symmetry combined with the strong spin-orbit coupling of heavy Tungsten ($W$) $5d$-orbitals</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">C. Phonon acoustic scattering</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 3, false)">D. Surface oxide oxidation</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('pro')">Advance to Level 7 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-phd">
                <h4>2D Quantum Nano-Architect Certified!</h4>
                <p>You have mastered 2D TMD electrostatics, Fermi-level depinning, and atomic-scale DFT transport theory.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="phd_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('phd')">Claim Level 6 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- LEVEL 7: INDUSTRY PROFESSIONAL             -->
    <!-- ========================================== -->
    <section class="level-section" id="level-pro">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 7 &middot; Semiconductor Industry Professional</span>
            <h2>Commercial Fab Material Selection: 300mm Wafer Warpage, BEOL Electromigration &amp; BSPDN</h2>
            <p>
                In high-volume semiconductor manufacturing, theoretical performance meets thermo-mechanical yields, defectivity budgets, and long-term reliability. Engineers manage multi-gigapascal thin-film stress, copper interconnect resistivity runaway, and backside power delivery network (BSPDN) thermo-mechanics.
            </p>
        </div>

        <div class="level-content-grid">
            <div class="lecture-card">
                <h3>&#127981; Thin-Film Stress &amp; Interconnect Scaling</h3>
                <p>
                    <strong>Stoney's Equation for Wafer Bow:</strong> Stacking dozens of CVD/ALD dielectric ($SiO_2, Si_3N_4$) and PVD metal ($Cu, W, Ru$) layers generates high intrinsic and thermal expansion mismatch stresses ($\sigma_f$). The resulting radius of curvature ($R$) and wafer bow ($\delta$) on a 300mm wafer ($D = 300\text{ mm}$):
                </p>
                <div class="formula-box">
                    <div class="formula-title">Stoney's Film Stress &amp; Wafer Bow Equations</div>
                    <div class="formula-math">$$\sigma_f = \frac{E_s h_s^2}{6 (1 - \nu_s) h_f R} \quad \Longleftrightarrow \quad \delta \approx \frac{D^2}{8 R}$$</div>
                    <div class="formula-desc">Where $E_s / (1-\nu_s) = 180.5\text{ GPa}$ for Si(100), $h_s = 775\ \mu\text{m}$. A wafer bow exceeding $80\ \mu\text{m}$ causes electrostatic chuck de-chucking, wafer slippage, and critical photolithography defocus ($> 2\text{ nm}$ overlay error).</div>
                </div>
                <p>
                    <strong>BEOL Interconnect Resistivity Runaway:</strong> Below $20\text{ nm}$ metal pitch, Copper ($Cu$) resistivity explodes due to grain boundary scattering (Mayadas-Shatzkes) and surface scattering (Fuchs-Sondheimer), compounding the penalty of high-resistance $TaN/Ta$ liners. Foundries are transitioning to barrierless <strong>Ruthenium ($Ru$)</strong> and <strong>Cobalt ($Co$)</strong> with shorter electron mean free paths ($\lambda_{MFP, Ru} \approx 6.6\text{ nm}$ vs $39.9\text{ nm}$ for $Cu$).
                </p>
                <p>
                    <strong>Electromigration Lifetime:</strong> Driven by atomic momentum transfer from electron wind. Failure rates follow Black's equation:
                </p>
                <div class="formula-box">
                    <div class="formula-title">Black's Electromigration Mean-Time-To-Failure (MTTF)</div>
                    <div class="formula-math">$$MTTF = A \cdot J^{-n} \exp\left( \frac{E_a}{k_B T} \right)$$</div>
                    <div class="formula-desc">Where $J$ is current density ($\text{MA/cm}^2$), $n \approx 2$ (void nucleation), and $E_a \approx 0.9\text{ eV}$ for grain-boundary diffusion in $Cu$.</div>
                </div>
            </div>

            <!-- Lab Card: Stoney & Electromigration Solver -->
            <div class="lab-card">
                <div>
                    <h3>&#128295; Stoney Wafer Bow &amp; EM Solver</h3>
                    <div class="lab-sub">Calculate 300mm wafer curvature bow and Black's EM acceleration.</div>

                    <div class="solver-form">
                        <div class="input-group">
                            <label>Thin-Film Total Stress (&sigma;f)</label>
                            <div class="input-row">
                                <input type="range" id="proStress" min="-1200" max="1200" step="50" value="400" oninput="updateProLab()">
                                <span class="val-display" id="proStressVal">+400 MPa</span>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Accumulated Film Thickness (hf)</label>
                            <div class="input-row">
                                <input type="range" id="proThickness" min="0.2" max="5.0" step="0.1" value="1.5" oninput="updateProLab()">
                                <span class="val-display" id="proThicknessVal">1.5 &mu;m</span>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Operating Current Density (J)</label>
                            <div class="input-row">
                                <input type="range" id="proJ" min="0.5" max="5.0" step="0.1" value="2.0" oninput="updateProLab()">
                                <span class="val-display" id="proJVal">2.0 MA/cm²</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="solver-output-box">
                    <div class="solver-output-title">Predicted 300mm Wafer Bow (&delta;)</div>
                    <div class="solver-output-val" id="proResultBow">Bow: 37.4 &mu;m</div>
                    <div class="solver-output-sub" id="proResultStatus">Status: ACCEPTABLE (&lt; 80 &mu;m chucking limit) &middot; Curvature R = 300.8 m</div>
                </div>
            </div>
        </div>

        <!-- Quiz 7 -->
        <div class="quiz-card" id="quiz-pro">
            <div class="quiz-head">
                <div class="quiz-title">&#9999;&#65039; Level 7 Multiple Choice Challenge</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="pro1">
                <div class="question-text">1. According to Stoney's equation ($\sigma_f = \frac{E_s h_s^2}{6(1-\nu_s)h_f R}$), how does the induced wafer curvature radius ($R$) scale with wafer substrate thickness ($h_s$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, false)">A. Linearly with $h_s$</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, true)">B. Quadratically ($R \propto h_s^2$)</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">C. Inversely with $h_s^2$</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 3, false)">D. Independent of substrate thickness</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="question-block" data-q="pro2">
                <div class="question-text">2. Why does pure Ruthenium (Ru) exhibit lower effective wire resistance than Copper (Cu) at sub-15nm interconnect dimensions, despite Cu having a lower bulk resistivity?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, false)">A. Ruthenium has zero electrons in its d-shell</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, true)">B. Ru can be deposited barrierless without high-resistance TaN/Ta liners, and its shorter electron mean free path ($\approx 6.6\text{ nm}$ vs $39.9\text{ nm}$ for Cu) suppresses grain boundary scattering runaway</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">C. Ruthenium becomes superconducting at $100^\circ\text{C}$</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 3, false)">D. Copper melts under chemical mechanical polishing</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="question-block" data-q="pro3">
                <div class="question-text">3. Under Black's electromigration relation ($MTTF \propto J^{-n} \exp(E_a / k_B T)$), what is the typical empirical current density exponent $n$ when void nucleation dominates failure?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, false)">A. $n \approx 0.5$</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, false)">B. $n \approx 1.0$ (pure drift velocity)</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, true)">C. $n \approx 2.0$ (vacancy flux divergence and stress buildup)</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 3, false)">D. $n \approx 10.0$</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <a href="/request-assessment/" class="cert-btn" style="display:inline-block; margin-top:10px;">Schedule Expert Diligence Assessment &rarr;</a>
            </div>

            <div class="cert-banner" id="badge-pro">
                <h4>Distinguished Semiconductor Material Technologist!</h4>
                <p>You have mastered 300mm wafer bow thermo-mechanics, advanced BEOL metallization, and JEDEC qualification criteria.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="pro_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('pro')">Claim Level 7 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Cross-Simulator Navigator -->
    <div class="simulators-footer-bar">
        <div class="sim-bar-left">
            <h4>Ready to test these materials in real-time simulators?</h4>
            <p>Launch interactive physical models across transistor channels, power conversion, wafer warpage, and yield.</p>
        </div>
        <div class="sim-links-row">
            <a href="/devices.php" class="sim-btn">&#9889; Device</a>
            <a href="/chipdesign.php" class="sim-btn">&#128208; Chip Design</a>
            <a href="/wafermanufacturing.php" class="sim-btn">&#127981; Wafer Fab</a>
            <a href="/sandstosilicon.php" class="sim-btn">&#9203; Sands to Silicon</a>
            <a href="/infrastructure.php" class="sim-btn">&#128421;&#65039; Infrastructure</a>
            <a href="/ai.php" class="sim-btn">&#129504; AI</a>
            <a href="/llm.php" class="sim-btn">&#128172; LLM</a>
            <a href="/applications.php" class="sim-btn">&#128241; Applications</a>
            <a href="/agentplatform.php" class="sim-btn">&#129302; Agent Platform</a>
            <a href="/transistor.php" class="sim-btn">&#128300; Transistor Lab</a>
            <a href="/power.php" class="sim-btn">&#9889; Power MOSFET Sim</a>
            <a href="/warpage.php" class="sim-btn">&#128080; Wafer Warpage</a>
            <a href="/yield.php" class="sim-btn">&#127981; Yield &amp; Defects</a>
            <a href="/interconnect.php" class="sim-btn">&#128421;&#65039; Interconnect SerDes</a>
        </div>
    </div>

</main>

<script>
// Tab Switching
function switchLevel(levelId) {
    document.querySelectorAll('.level-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.level-section').forEach(sec => sec.classList.remove('active'));

    const btn = Array.from(document.querySelectorAll('.level-tab-btn')).find(b => b.getAttribute('onclick').includes(levelId));
    if (btn) btn.classList.add('active');

    const target = document.getElementById('level-' + levelId);
    if (target) {
        target.classList.add('active');
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Lab 1: Elementary
function updateElemLab(val) {
    document.getElementById('elemElectronsVal').innerText = val + ' e⁻';
    const status = document.getElementById('elemResultStatus');
    const desc = document.getElementById('elemResultDesc');
    val = parseInt(val, 10);
    if (val === 4) {
        status.innerText = 'Perfect Silicon (4 Valence Electrons)';
        status.style.color = '#38bdf8';
        desc.innerText = 'With 4 outer electrons, silicon shares perfectly with 4 neighbors to build solid crystal wafers!';
    } else if (val < 4) {
        status.innerText = 'Missing ' + (4 - val) + ' Electron(s) (P-Type Hole Carrier)';
        status.style.color = '#fbbf24';
        desc.innerText = 'Like Boron, having fewer than 4 outer electrons leaves a spot open, creating a positive hole!';
    } else {
        status.innerText = 'Extra ' + (val - 4) + ' Electron(s) (N-Type Donor)';
        status.style.color = '#8fd400';
        desc.innerText = 'Like Phosphorus, extra electrons are free to roam and carry electricity!';
    }
}

// Lab 2: Level 2
function updateMidLab(val) {
    document.getElementById('midTempVal').innerText = val + ' K';
    const t = parseFloat(val);
    // Rough semiconductor exponential carrier generation model
    const ratio = Math.exp(-0.5 * (1.12 * 1.6e-19) / (1.38e-23 * t)) / Math.exp(-0.5 * (1.12 * 1.6e-19) / (1.38e-23 * 100));
    let display = ratio > 1e6 ? ratio.toExponential(1) : Math.round(ratio).toLocaleString();
    document.getElementById('midConductivityVal').innerText = display + '× Higher';
}

// Lab 3: Level 3
function updateHighLab() {
    const type = document.getElementById('highDopantType').value;
    const logVal = parseFloat(document.getElementById('highDopantLog').value);
    const conc = Math.pow(10, logVal);
    const concStr = (conc / Math.pow(10, Math.floor(logVal))).toFixed(1) + ' × 10' + toSuperscript(Math.floor(logVal));
    document.getElementById('highDopantVal').innerHTML = concStr;

    const ni2 = 2.25e20; // ni^2 at 300K
    const minConc = ni2 / conc;
    const minLog = Math.floor(Math.log10(minConc));
    const minStr = (minConc / Math.pow(10, minLog)).toFixed(2) + ' × 10' + toSuperscript(minLog) + ' cm⁻³';

    if (type === 'donor') {
        document.getElementById('highResultMaj').innerHTML = 'Majority n ≈ ' + concStr + ' cm⁻³ (Electrons)';
        document.getElementById('highResultMin').innerHTML = 'Minority p ≈ ' + minStr + ' (Mass Action n·p = ni²)';
    } else {
        document.getElementById('highResultMaj').innerHTML = 'Majority p ≈ ' + concStr + ' cm⁻³ (Holes)';
        document.getElementById('highResultMin').innerHTML = 'Minority n ≈ ' + minStr + ' (Mass Action n·p = ni²)';
    }
}

function toSuperscript(num) {
    const map = {'0':'⁰','1':'¹','2':'²','3':'³','4':'⁴','5':'⁵','6':'⁶','7':'⁷','8':'⁸','9':'⁹','-':'⁻'};
    return String(num).split('').map(c => map[c] || c).join('');
}

// Lab 4: College Varshni
function updateColLab() {
    const mat = document.getElementById('colMaterial').value;
    const t = parseFloat(document.getElementById('colTemp').value);
    document.getElementById('colTempVal').innerText = t + ' K';

    let eg0 = 1.17, alpha = 4.73e-4, beta = 636, nc300 = 2.8e19, nv300 = 1.04e19;
    if (mat === 'GaAs') { eg0 = 1.519; alpha = 5.41e-4; beta = 204; nc300 = 4.7e17; nv300 = 7.0e18; }
    if (mat === 'Ge') { eg0 = 0.7437; alpha = 4.77e-4; beta = 235; nc300 = 1.04e19; nv300 = 6.0e18; }

    const eg = eg0 - (alpha * t * t) / (t + beta);
    const kbT = 8.617e-5 * t; // eV
    const nc = nc300 * Math.pow(t / 300, 1.5);
    const nv = nv300 * Math.pow(t / 300, 1.5);
    const ni = Math.sqrt(nc * nv) * Math.exp(-eg / (2 * kbT));

    document.getElementById('colResultEg').innerText = 'Eg = ' + eg.toFixed(3) + ' eV';
    document.getElementById('colResultNi').innerText = 'ni = ' + ni.toExponential(2) + ' cm⁻³ (at ' + t + ' K)';
}

// Lab 5: Master BFOM
function updateMasLab() {
    const mat = document.getElementById('masMaterial').value;
    const vb = parseFloat(document.getElementById('masVoltage').value);
    document.getElementById('masVoltageVal').innerText = vb + ' V';

    let eps = 11.7, mu = 1400, ec = 0.3; // Si: Ec in MV/cm -> 0.3
    let bfomRel = 1;
    if (mat === '4H-SiC') { eps = 9.7; mu = 900; ec = 3.0; bfomRel = 730; }
    if (mat === 'GaN') { eps = 8.9; mu = 2000; ec = 3.3; bfomRel = 2400; }
    if (mat === 'Diamond') { eps = 5.7; mu = 2200; ec = 10.0; bfomRel = 24000; }

    // Ron,sp = 4*Vb^2 / (eps_s * mu * Ec^3)
    // eps_s = eps * 8.854e-14 F/cm
    const eps_s = eps * 8.854e-14;
    const ec_v_cm = ec * 1e6;
    const ron = (4 * vb * vb) / (eps_s * mu * Math.pow(ec_v_cm, 3)); // ohm*cm^2
    const ron_mOhm = ron * 1000;

    document.getElementById('masResultRon').innerText = ron_mOhm < 0.01 ? ron_mOhm.toExponential(2) + ' mΩ·cm²' : ron_mOhm.toFixed(2) + ' mΩ·cm²';
    document.getElementById('masResultBfom').innerText = 'Theoretical BFOM: ' + bfomRel + '× Silicon baseline';
}

// Lab 6: PhD TMD
function updatePhdLab() {
    const mat = document.getElementById('phdMaterial').value;
    const eot = parseFloat(document.getElementById('phdEot').value);
    document.getElementById('phdEotVal').innerText = eot.toFixed(1) + ' nm';

    let tch = 0.65, epsCh = 7.0;
    if (mat === 'WS2') { epsCh = 6.5; }
    if (mat === 'SiFin') { tch = 3.0; epsCh = 11.7; }

    // lambda = sqrt(eps_ch / eps_ox * t_ch * t_ox)
    // eps_ox (SiO2) = 3.9
    const lambda = Math.sqrt((epsCh / 3.9) * tch * eot);
    document.getElementById('phdResultLambda').innerText = 'λ = ' + lambda.toFixed(2) + ' nm';
    const lgMin = (lambda * 4.2).toFixed(1);
    document.getElementById('phdResultDesc').innerText = 'Maintains short-channel immunity (DIBL < 35 mV/V) down to physical gate length Lg ≈ ' + lgMin + ' nm.';
}

// Lab 7: Pro Stoney
function updateProLab() {
    const stress = parseFloat(document.getElementById('proStress').value);
    const hf = parseFloat(document.getElementById('proThickness').value);
    const j = parseFloat(document.getElementById('proJ').value);

    document.getElementById('proStressVal').innerText = (stress >= 0 ? '+' : '') + stress + ' MPa';
    document.getElementById('proThicknessVal').innerText = hf.toFixed(1) + ' µm';
    document.getElementById('proJVal').innerText = j.toFixed(1) + ' MA/cm²';

    // R = Es*hs^2 / (6 * (1-nu) * hf * sigma)
    // Es/(1-nu) = 180.5 GPa = 180.5e3 MPa
    // hs = 775 um = 775e-6 m
    // hf in um = hf*1e-6 m
    // sigma in MPa
    const biax = 180.5e3;
    const hs = 775e-6;
    const hf_m = hf * 1e-6;
    const sig = stress;

    if (Math.abs(sig) < 1) {
        document.getElementById('proResultBow').innerText = 'Bow: 0.0 µm (Flat)';
        return;
    }

    const r = (biax * Math.pow(hs, 2)) / (6 * hf_m * Math.abs(sig)); // meters
    // Bow delta = D^2 / (8*R), D = 0.3 m (300mm)
    const bow_m = (0.3 * 0.3) / (8 * r);
    const bow_um = bow_m * 1e6;

    document.getElementById('proResultBow').innerText = 'Bow: ' + bow_um.toFixed(1) + ' µm (' + (stress >= 0 ? 'Tensile / Concave' : 'Compressive / Convex') + ')';
    const status = document.getElementById('proResultStatus');
    if (bow_um > 80) {
        status.innerText = '⚠️ CRITICAL: Exceeds 80 µm fab limit! High risk of chuck de-chucking & overlay distortion.';
        status.style.color = '#ef4444';
    } else {
        status.innerText = '✅ SAFE: Within lithography chucking budget (< 80 µm) · Radius R = ' + r.toFixed(1) + ' m';
        status.style.color = '#8fd400';
    }
}

// Quiz Grading System
const quizExplanations = {
    elem1: {
        true: "Correct! Silicon is refined from ordinary quartz beach sand (Silicon Dioxide, SiO₂) through high-temperature carbothermic reduction.",
        false: "Not quite. Silicon comes from sand and quartz rocks (SiO₂), melted down and purified into crystal ingots."
    },
    elem2: {
        true: "Exactly! Silicon is in Group 14 (Group IV) of the periodic table, so it has 4 valence electrons that bond with neighbors.",
        false: "Remember: Silicon has 14 total electrons arranged in shells: 2 in the inner ring, 8 in the middle, and 4 in the outer valence ring."
    },
    elem3: {
        true: "Correct! Slicing crystals into flat wafers provides clean, ultra-flat substrates to etch billions of microscopic transistors.",
        false: "Wafers are sliced ultra-flat so laser lithography can focus billions of microscopic circuit paths across the surface."
    },
    mid1: {
        true: "Correct! The defining property of semiconductors is that their electrical conductivity can be dynamically switched on and off.",
        false: "A semiconductor is unique because it can act as both an insulator and a conductor depending on voltage or temperature."
    },
    mid2: {
        true: "Spot on! The conductive state represents digital binary 1 and the non-conductive state represents binary 0.",
        false: "Digital computing relies on binary states: 1 represents current flowing (ON) and 0 represents current blocked (OFF)."
    },
    mid3: {
        true: "Correct! In intrinsic semiconductors, thermal energy breaks covalent bonds and generates electron-hole pairs, reducing resistance.",
        false: "Unlike metals (where heat increases resistance), heating a semiconductor frees more electrons into the conduction band, lowering resistance."
    },
    high1: {
        true: "Correct! Boron has 3 valence electrons. When it replaces a silicon atom, it leaves an electron vacancy (hole), creating P-type silicon.",
        false: "Boron (Group III) has 3 valence electrons and creates P-type silicon. Phosphorus and Arsenic (Group V) create N-type silicon."
    },
    high2: {
        true: "Correct! The Law of Mass Action ($n \\cdot p = n_i^2$) dictates that increasing electron density $n$ forces minority hole density $p$ to plummet proportionally.",
        false: "Under thermal equilibrium, $n \\cdot p$ remains strictly constant at $n_i^2$. Increasing donor concentration suppresses the minority carrier population."
    },
    high3: {
        true: "Correct! Mobile carriers diffuse across the junction, leaving uncompensated ionized dopants that establish an internal depletion electric field.",
        false: "The metallurgical interface forms a depletion region with a built-in potential barrier ($\sim 0.7\\text{ V}$ in Si) that acts as a one-way diode valve."
    },
    col1: {
        true: "Correct! Silicon is an indirect bandgap semiconductor; transitions require simultaneous emission or absorption of a lattice phonon to satisfy momentum conservation.",
        false: "Direct bandgap semiconductors (like GaAs) emit light efficiently because conduction electrons drop directly to the valence band with zero phonon requirement."
    },
    col2: {
        true: "Correct! At $T = 300\\text{ K}$, $V_t = k_B T / q \\approx 0.02585\\text{ V} \\approx 25.9\\text{ mV}$.",
        false: "Thermal voltage $V_t = k_B T / q$ is $25.9\\text{ mV}$ at room temperature ($300\\text{ K}$)."
    },
    col3: {
        true: "Correct! At high fields, electrons acquire sufficient energy ($\hbar\\omega_{opt} \\approx 63\\text{ meV}$) to emit optical phonons, which rapidly scatters momentum and clamps velocity at $\\sim 10^7\\text{ cm/s}$.",
        false: "Velocity saturation occurs because energetic electrons emit optical lattice phonons, dissipating their drift momentum."
    },
    mas1: {
        true: "Correct! Spontaneous polarization mismatch and piezoelectric strain across the AlGaN/GaN wurtzite interface create a massive sheet charge that forms the 2DEG.",
        false: "The 2DEG is generated by polarization charge discontinuity at the AlGaN/GaN heterojunction, not by intentional chemical dopants."
    },
    mas2: {
        true: "Correct! Baliga's Figure of Merit scales as $BFOM \\propto \\epsilon_s \\mu E_{crit}^3$, giving wide-bandgap materials an exponential advantage in low on-resistance.",
        false: "BFOM scales with the third power of critical breakdown field ($E_{crit}^3$)."
    },
    mas3: {
        true: "Correct! A high-k dielectric enables a physically thicker barrier layer ($t_{phys} = \\frac{\\kappa_{high-k}}{\\kappa_{SiO_2}} \\cdot EOT$), reducing direct Fowler-Nordheim and quantum tunneling by orders of magnitude.",
        false: "Because $\\kappa \\approx 25$, the physical film is $\\approx 6.4\\times$ thicker than $SiO_2$ for the same capacitance, suppressing quantum tunneling."
    },
    phd1: {
        true: "Correct! Atomically thin monolayer channels ($\sim 0.65\\text{ nm}$) reduce the natural electrostatic length $\\lambda = \\sqrt{(\\epsilon_{ch}/\\epsilon_{ox}) t_{ch} t_{ox}}$ to $\\sim 1\\text{ nm}$, suppressing DIBL down to extreme sub-10nm gates.",
        false: "The atomic thinness of monolayer TMDs minimizes the natural screening length $\\lambda$, enabling gate electrostatic encirclement."
    },
    phd2: {
        true: "Correct! Semimetals have zero density of states at $E_F$, suppressing metal-induced gap states (MIGS) and pinning at the 2D surface.",
        false: "Semimetallic Bi and Sb eliminate gap states through orbital hybridization, depinning the Fermi level to achieve near-ohmic transport."
    },
    phd3: {
        true: "Correct! The lack of inversion symmetry in the monolayer lattice combined with heavy Tungsten $5d$-orbitals produces strong spin-valley locking.",
        false: "Broken inversion symmetry in odd-layer TMDs combined with relativistic $W$ $5d$-orbital spin-orbit coupling produces large valence band splitting."
    },
    pro1: {
        true: "Correct! In Stoney's equation, $R = \\frac{E_s h_s^2}{6(1-\\nu_s)h_f \\sigma_f}$, so the radius of curvature scales quadratically with substrate thickness ($h_s^2$).",
        false: "Stoney's equation establishes that substrate stiffness and radius of curvature scale quadratically ($h_s^2$)."
    },
    pro2: {
        true: "Correct! At sub-15nm dimensions, Ru can be deposited barrierless without high-resistance TaN/Ta liners, and its shorter electron mean free path ($\sim 6.6\\text{ nm}$) avoids catastrophic grain boundary scattering.",
        false: "Ruthenium eliminates the resistive barrier stack and has a significantly shorter mean free path, preventing the resistivity explosion seen in scaled Copper."
    },
    pro3: {
        true: "Correct! An exponent of $n \\approx 2$ in Black's equation corresponds to the vacancy flux divergence and void nucleation regime under electromigration stress.",
        false: "An empirical current density exponent $n \\approx 2$ represents the classic vacancy condensation and void nucleation failure mechanism."
    }
};

const certData = {
    elem: { title: "Junior Silicon Explorer Certified!", sub: "Level 1 Certificate", desc: "For mastering the foundational building blocks of semiconductor materials: silicon's atomic structure, valence bonding, and wafer slicing." },
    middle: { title: "Semiconductor Switch Master Certified!", sub: "Level 2 Certificate", desc: "For understanding how semiconductors bridge conductors and insulators to create modern computation." },
    high: { title: "Semiconductor Doping Specialist Certified!", sub: "Level 3 Certificate", desc: "For mastering valence bonding, dopant ionization, and carrier concentration equilibria in P-type and N-type semiconductors." },
    college: { title: "Solid-State Physicist Certified!", sub: "Level 4 Certificate", desc: "For-level mastery of E-k dispersion, effective mass, and drift-diffusion transport theory." },
    master: { title: "Wide-Bandgap &amp; High-k Master Certified!", sub: "Level 5 Certificate", desc: "For mastering 2DEG polarization mechanics, Baliga Figure of Merit optimization, and advanced gate dielectric scaling in WBG semiconductors." },
    phd: { title: "2D Quantum Nano-Architect Certified!", sub: "Level 6 Certificate", desc: "For mastering 2D TMD electrostatics, Fermi-level depinning, and atomic-scale DFT transport theory." },
    pro: { title: "Distinguished Semiconductor Material Technologist!", sub: "Level 7 Certificate", desc: "Conferred for commercial-fab expertise in 300mm wafer bow thermo-mechanics, advanced BEOL metallization, and JEDEC qualification criteria." }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var levelNum = {elem:1, middle:2, high:3, college:4, master:5, phd:6, pro:7}[lvl] || 1;
    var nameInput = document.getElementById(lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    document.getElementById('certHash').innerText = 'CFS-MAT-L' + levelNum + '-' + Math.floor(10000000 + Math.random() * 90000000) + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

const quizScores = { elem: 0, middle: 0, high: 0, college: 0, master: 0, phd: 0, pro: 0 };
const answeredQ = {};

function checkQuiz(qId, selectedIdx, isCorrect) {
    if (answeredQ[qId]) return; // Already answered
    answeredQ[qId] = true;

    const qPrefix = qId.replace(/[0-9]/g, '');
    const levelKeyMap = { elem: 'elem', mid: 'middle', high: 'high', col: 'college', mas: 'master', phd: 'phd', pro: 'pro' };
    const levelKey = levelKeyMap[qPrefix] || qPrefix;
    const qBlock = document.querySelector(`[data-q="${qId}"]`);
    const btns = qBlock.querySelectorAll('.option-btn');

    btns.forEach((btn, idx) => {
        btn.disabled = true;
        if (idx === selectedIdx) {
            btn.classList.add(isCorrect ? 'correct' : 'incorrect');
        }
    });

    // Show explanation
    const expl = document.getElementById('expl-' + qId);
    if (expl) {
        expl.innerText = quizExplanations[qId][isCorrect];
        expl.className = 'explanation-box show ' + (isCorrect ? 'correct' : 'incorrect');
    }

    if (isCorrect) {
        quizScores[levelKey] = (quizScores[levelKey] || 0) + 1;
    }

    // Update level badge score
    const scoreBadge = document.getElementById(levelKey + 'Score');
    if (scoreBadge) {
        scoreBadge.innerText = `Score: ${quizScores[levelKey]} / 3`;
    }

    // Check if level completed with 3/3
    if (quizScores[levelKey] >= 2) {
        const badgeBox = document.getElementById('badge-' + levelKey);
        if (badgeBox) badgeBox.classList.add('show');
    }
}

// Initialize labs and render math on load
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

window.addEventListener('DOMContentLoaded', () => {
    renderMath();
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ],
            throwOnError: false
        });
    }
    updateElemLab(4);
    updateMidLab(300);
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
      <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:28px;">
        <span style="font-size: 1.3rem; color: #1a1a1a; font-weight: 700; letter-spacing:0.5px;">Chip Foundry <span style="color:#5c8f00;">Services</span></span>
      </div>
      <p style="color: #6b6b60; font-size: 0.95rem; margin-bottom: 18px; font-style: italic;">hereby certifies that</p>
      <div style="margin-bottom: 20px;">
        <input type="text" id="studentNameInput" placeholder="Enter Full Legal Name" style="background:transparent;border:none;border-bottom:1px solid #c9c7ba;color:#1a1a1a;padding:8px 18px;font-size:1.4rem;font-weight:700;text-align:center;width:80%;max-width:420px;font-family:Georgia,serif;" value="Distinguished Engineer">
      </div>
      <p style="color: #4a4a40; font-size: 0.98rem; margin-bottom: 10px;">has completed all the requirements for and earned the</p>
      <h2 id="certTitle" style="font-size: 1.5rem; color: #5c8f00; margin-bottom: 18px; font-weight: 700; line-height:1.3;">Certificate of Academic Mastery</h2>
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Semiconductor Materials & Device Physics</div>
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
          <div style="font-size: 0.7rem; color: #8a8a7f; text-transform: uppercase;" id="certHashLabel">Verification Hash</div>
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MAT-L1-00000000-VERIFIED</div>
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
