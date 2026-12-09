<?php
// CFS Large Language Models (LLM)
// Standalone masterclasses from Level 1 to Level 7, up to Principal LLM Silicon Architects.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Large Language Models (LLM) | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Large Language Models (LLM): comprehensive masterclasses & interactive foundation model silicon labs from Level 1 to Level 7 and hyperscale LLM cluster architects. Tokenization, embeddings, Scaled Dot-Product Attention, RoPE, KV cache sizing, Roofline analysis, FlashAttention-3, PagedAttention, AWQ/GPTQ quantization, Speculative Decoding, MoE routing, and 3D parallelism.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/llm.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Large Language Models (LLM) | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering transformer theory and specialized LLM silicon acceleration from elementary word legos to PhD FlashAttention tiling, speculative verification, and 16k GPU 3D parallel clusters.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/llm.php">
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
            max-width: 1192px; margin: 0 auto 2rem;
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
            display: block; background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(56, 189, 248, 0.15) 100%);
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
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            <path d="M8 10h.01"></path>
            <path d="M12 10h.01"></path>
            <path d="M16 10h.01"></path>
        </svg>
        <span>CFS Large Language Models</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php">Infrastructure Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php" style="color:#76b900;font-weight:700;">LLM Univ</a>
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
    <div class="hero-badge">&#128172; Foundation Models &amp; Transformer Silicon Curriculum</div>
    <h1>Large Language Models</h1>
    <p>Comprehensive masterclasses and interactive foundation model silicon laboratories spanning 7 academic tiers from Level 1 to Level 7 and hyperscale 3D parallel AI superclusters.</p>
    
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
            <h2 class="level-title">Talking Machines: How Computers Guess the Next Word</h2>
            <p class="level-subtitle">Discover how computers play the ultimate guessing game, how words break into colorful token building blocks, and why reading millions of stories requires special silicon memory shelves.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 35 Mins</span>
                <span class="meta-tag">&#128293; Kid &amp; Beginner Friendly</span>
                <span class="meta-tag">Word Predictor</span>
                <span class="meta-tag">Token Legos</span>
                <span class="meta-tag">Silicon Library</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 1.1: The Super Storyteller &mdash; The Next-Word Guessing Game</h3>
                <p>Have you ever played a game with your friends where one person says a word, and you try to guess what word comes next? If someone says, <em>"The curious cat climbed up the..."</em>, what do you think comes next? You might say <strong>"tree"</strong>, <strong>"ladder"</strong>, or <strong>"curtains"</strong>! You probably would NOT say <strong>"submarine"</strong> or <strong>"banana"</strong>!</p>
                <p>A <strong>Large Language Model (LLM)</strong> is like the world's most enthusiastic storyteller playing that exact same guessing game at lightning speed! Every time you ask a question or write a sentence, the computer doesn't "think" like a human. Instead, it carefully looks back at every word you typed and calculates which word is the most helpful, natural, and exciting next word to say.</p>
                <div class="formula-callout">
                    <div class="formula-desc">The Next-Word Formula</div>
                    $$P(\text{Next Word} \mid \text{Previous Story Words})$$
                </div>
                <div class="callout-box">
                    <strong>Fun Fact:</strong> When an LLM writes a whole paragraph, it generates it just one piece at a time! It guesses word 1, adds it to the story, guesses word 2, adds it, and repeats this loop dozens of times every second!
                </div>

                <h3>Module 1.2: Word Legos &mdash; What is a Token?</h3>
                <p>Computers cannot understand human letters like A, B, or C directly &mdash; they only understand numbers! To help the computer read stories, engineers cut words into small bite-sized pieces called <strong>Tokens</strong>. You can think of tokens as <em>Word Legos</em>!</p>
                <p>Sometimes a short word like <code>"cat"</code> is just one single Lego brick. But a long or tricky word like <code>"supercharged"</code> might be snapped into two Legos: <code>"super"</code> and <code>"charged"</code>. Even punctuation marks like <code>"!"</code>, <code>"?"</code>, and spaces between words are their own tiny Lego bricks!</p>
                <ul>
                    <li><strong>Common words</strong> (like <em>"the"</em>, <em>"run"</em>, <em>"apple"</em>) are single tokens.</li>
                    <li><strong>Rare or compound words</strong> (like <em>"semiconductor"</em>) are split into 2 or 3 tokens: <em>"semi"</em> + <em>"conduct"</em> + <em>"or"</em>.</li>
                    <li><strong>Numbers and code</strong> are broken into small digit chunks so the computer can do math.</li>
                </ul>
                <p>Across all the books in the world, an LLM might know a "vocabulary" of 32,000 to 128,000 different Lego bricks, and each brick has its own secret number tag!</p>

                <h3>Module 1.3: The Giant Digital Library in a Silicon Box</h3>
                <p>How does the computer remember what words mean? When a big LLM is created, it reads hundreds of millions of books, encyclopedias, and websites. As it reads, it gently turns <strong>70 billion tiny digital volume knobs</strong> inside its memory!</p>
                <p>These knobs are called <strong>Parameters</strong>. When you ask the LLM a science question, electricity flows through these 70 billion knobs. The knobs route the electricity to pick out the most truthful and clever answer!</p>
                <p>Because there are so many knobs, a regular computer memory chip is too slow to read them all. That is why engineers built special high-speed memory chips called <strong>HBM (High Bandwidth Memory)</strong>. HBM chips are stacked like skyscrapers directly next to the computer brain so it can inspect all 70 billion knobs in the blink of an eye!</p>
            </div>

            <!-- Lab 1 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128172; Lab 1: Next-Word Predictor &amp; Tokenizer</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Story Prompt Length (Words): <span class="val-highlight" id="elemWordsVal">18 Words</span></label>
                    <input type="range" class="lab-slider" id="elemWordsSlider" min="2" max="100" step="1" value="18" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Vocabulary Dictionary Size: <span class="val-highlight" id="elemVocabVal">32,000 Tokens</span></label>
                    <input type="range" class="lab-slider" id="elemVocabSlider" min="1000" max="128000" step="1000" value="32000" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Storyteller Creativity (Temperature): <span class="val-highlight" id="elemTempVal">0.7 (Balanced)</span></label>
                    <input type="range" class="lab-slider" id="elemTempSlider" min="0" max="150" step="5" value="70" oninput="updateElemLab()">
                </div>

                <div class="lab-control">
                    <label>Silicon Memory Type:</label>
                    <select class="lab-select" id="elemMemSelect" onchange="updateElemLab()">
                        <option value="hdd">Slow Spinning Hard Disk (Old PC)</option>
                        <option value="ddr4">Standard Computer DDR4 RAM</option>
                        <option value="hbm3" selected>Ultra-Fast HBM3e Silicon Memory Stack</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Total Token Bricks</div>
                        <div class="readout-card-val status-good" id="elemTokens">24 Tokens</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Top Word Confidence</div>
                        <div class="readout-card-val status-good" id="elemConfidence">86.4 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Generation Speed</div>
                        <div class="readout-card-val status-good" id="elemSpeed">62 tokens/s</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Word Lego Ratio</div>
                        <div class="readout-card-val" id="elemRatio">1.33 tok/word</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Next-Word Guess</div>
                        <div class="readout-card-val" id="elemPrediction" style="font-size:0.95rem;color:#38bdf8;">&#127881; &quot;...adventure across the stars!&quot; (High accuracy)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 1 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128172; Level 1 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="elem1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">How does a Large Language Model (LLM) generate a sentence or answer a question?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">It looks up pre-written answers typed by humans in a giant secret spreadsheet.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">It looks at previous words and predicts the most helpful next token one by one using mathematical patterns.</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">It records human voices secretly through the microphone.</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="quiz-card" data-q="elem2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What is a &quot;Token&quot; in the world of artificial intelligence?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">A plastic coin used to play arcade games at a bowling alley.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, true)">A small chunk of a word, character, or symbol that a computer converts into numbers to read and write.</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, false)">A special battery that powers the computer screen.</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="quiz-card" data-q="elem3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">Why do modern LLMs require High Bandwidth Memory (HBM) silicon chips?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, true)">Because reading tens of billions of parameters for every token requires moving gigabytes of numbers every fraction of a second.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, false)">Because HBM chips come in bright neon colors that make the computer look pretty.</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">Because text files are heavier than photos and require heavy metal chips.</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <!-- Level 1 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('middle')">Advance to Level 2 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 1 Junior LLM Storyteller Certificate</h4>
                <p>Pass the Level 1 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(1)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 2: LEVEL 2                                      -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-middle">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 2</span>
            <h2 class="level-title">Vectors &amp; The Word Map: Turning Words into Numbers</h2>
            <p class="level-subtitle">Explore multidimensional vector spaces where words become coordinate points, discover how vector algebra solves analogies, and learn how the attention spotlight resolves context.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 45 Mins</span>
                <span class="meta-tag">&#129518; Intermediate</span>
                <span class="meta-tag">Word Embeddings</span>
                <span class="meta-tag">Cosine Similarity</span>
                <span class="meta-tag">Softmax Temperature</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 2.1: Word Coordinates &mdash; High-Dimensional Embeddings</h3>
                <p>In geometry class, you plot points on a 2D graph using $(x, y)$ coordinates like $(3, 5)$. If you want to describe a point in 3D space (like a drone flying in a room), you add a third coordinate $z$ for height: $(x, y, z)$.</p>
                <p>What if you wanted to describe the <em>meaning</em> of a word mathematically? In an LLM, we give every word a vector with <strong>hundreds or thousands of coordinates</strong> (typically 4,096 dimensions)! This list of numbers is called an <strong>Embedding</strong>.</p>
                <p>In this high-dimensional semantic space, words that share similar meanings live close together. Words like <em>"puppy"</em> and <em>"dog"</em> have coordinates that are nearly identical, while <em>"refrigerator"</em> is far away!</p>
                <div class="formula-callout">
                    <div class="formula-desc">The Famous Vector Analogy</div>
                    $$\vec{v}_{\text{King}} - \vec{v}_{\text{Man}} + \vec{v}_{\text{Woman}} \approx \vec{v}_{\text{Queen}}$$
                </div>
                <p>To calculate how closely related two words are, we compute the <strong>Cosine Similarity</strong> between their vectors. If the angle between them is $0^\circ$, their cosine similarity is $1.0$ (perfect match). If they are completely unrelated ($90^\circ$ perpendicular), the similarity is $0.0$!</p>
                <div class="formula-callout">
                    <div class="formula-desc">Cosine Similarity Formula</div>
                    $$\cos(\theta) = \frac{\vec{u} \cdot \vec{v}}{\|\vec{u}\| \|\vec{v}\|}$$
                </div>

                <h3>Module 2.2: The Attention Spotlight &mdash; Resolving Context</h3>
                <p>Consider this sentence: <em>"The animal didn't cross the street because <strong>it</strong> was too tired."</em></p>
                <p>What does the word <strong>"it"</strong> refer to? As a human reader, you know instantly that "it" refers to the animal, because streets don't get tired! But what if the sentence ended with <em>"...because <strong>it</strong> was too wide"</em>? Suddenly, "it" refers to the street!</p>
                <p>Traditional computers would get hopelessly confused. But the Transformer architecture uses a mechanism called <strong>Self-Attention</strong>. When processing the word "it", the model shines an attention spotlight over every single previous word, checking which words provide the necessary clues to clarify its meaning.</p>

                <h3>Module 2.3: Temperature &amp; The Softmax Probability Distribution</h3>
                <p>Once the LLM scores all possible next tokens, it has a list of raw numerical points called <strong>Logits</strong>. To convert these logits into clean percentages that add up to $100\%$, it applies the <strong>Softmax</strong> function:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Softmax Function with Temperature</div>
                    $$P(x_i) = \frac{e^{z_i / \tau}}{\sum_{j=1}^V e^{z_j / \tau}}$$
                </div>
                <p>The variable $\tau$ (tau) is the <strong>Temperature</strong>:</p>
                <ul>
                    <li><strong>Low Temperature ($\tau = 0.1 - 0.3$):</strong> Makes the top-ranked word dominant ($>95\%$). The output is predictable, factual, and strictly logical. Great for coding and math!</li>
                    <li><strong>Medium Temperature ($\tau = 0.7 - 0.8$):</strong> Balances coherence with natural variety. The standard setting for conversational chatbots.</li>
                    <li><strong>High Temperature ($\tau \ge 1.2$):</strong> Gives rare and unusual words a higher chance of being chosen. Highly creative, but with a high risk of wild tangents or hallucinations!</li>
                </ul>
            </div>

            <!-- Lab 2 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128208; Lab 2: Vector Embedding &amp; Softmax</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Embedding Dimension ($d$): <span class="val-highlight" id="midDimVal">4,096 Dimensions</span></label>
                    <input type="range" class="lab-slider" id="midDimSlider" min="256" max="8192" step="256" value="4096" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Semantic Distance Angle ($\theta$): <span class="val-highlight" id="midAngleVal">28&deg; (Close Semantic Relation)</span></label>
                    <input type="range" class="lab-slider" id="midAngleSlider" min="0" max="90" step="1" value="28" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Softmax Temperature ($\tau$): <span class="val-highlight" id="midTempVal">0.70</span></label>
                    <input type="range" class="lab-slider" id="midTempSlider" min="10" max="200" step="5" value="70" oninput="updateMidLab()">
                </div>

                <div class="lab-control">
                    <label>Word Pair Comparison:</label>
                    <select class="lab-select" id="midPairSelect" onchange="updateMidLab()">
                        <option value="dog_puppy" selected>Puppy &harr; Dog (Synonym)</option>
                        <option value="king_queen">King &harr; Queen (Analogy)</option>
                        <option value="paris_france">Paris &harr; France (Capital/Country)</option>
                        <option value="chip_sandwich">Silicon Chip &harr; Sandwich (Unrelated)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Cosine Similarity</div>
                        <div class="readout-card-val status-good" id="midCosine">0.883</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Top-1 Softmax Prob</div>
                        <div class="readout-card-val status-good" id="midTopProb">74.2 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Shannon Entropy ($H$)</div>
                        <div class="readout-card-val" id="midEntropy">1.34 bits</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Vector Memory Size</div>
                        <div class="readout-card-val" id="midMem">8.19 KB</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Sampling Regime Status</div>
                        <div class="readout-card-val" id="midRegime" style="font-size:0.95rem;color:#38bdf8;">BALANCED DYNAMIC SAMPLING (Ideal for reasoning)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 2 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128208; Level 2 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="midScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="mid1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">What does a high cosine similarity score (near 1.0) between two word embeddings indicate?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('mid1', 0, false)">The two words have exactly the same number of letters.</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 1, true)">The two words share very close semantic meanings or contexts in the embedding space.</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 2, false)">The two words were written by the same human author.</button>
                </div>
                <div class="explanation-box" id="expl-mid1"></div>
            </div>

            <div class="quiz-card" data-q="mid2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">In self-attention, what is the primary role of the attention weights?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('mid2', 0, false)">To delete irrelevant words permanently from the computer disk.</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 1, true)">To dynamically weight and blend contextual representations from surrounding tokens into the current token.</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 2, false)">To check the spelling of words against an official English dictionary.</button>
                </div>
                <div class="explanation-box" id="expl-mid2"></div>
            </div>

            <div class="quiz-card" data-q="mid3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">What happens mathematically when you set the Softmax temperature $\tau$ extremely close to zero ($\tau \to 0$)?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('mid3', 0, true)">The distribution collapses into greedy argmax selection, deterministically picking the highest-scoring token 100% of the time.</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 1, false)">All tokens receive equal probability, making the model output completely random gibberish.</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 2, false)">The computer processor shuts down to avoid overheating.</button>
                </div>
                <div class="explanation-box" id="expl-mid3"></div>
            </div>

            <!-- Level 2 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('high')">Advance to Level 3 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 2 LLM Vector Explorer Certificate</h4>
                <p>Pass the Level 2 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(2)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 3: LEVEL 3                                        -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-high">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 3</span>
            <h2 class="level-title">The Transformer Architecture: Attention Is All You Need</h2>
            <p class="level-subtitle">Dissect the foundational Transformer building blocks: scaled dot-product self-attention, rotary position embeddings (RoPE), SwiGLU feed-forward networks, and pre-training vs alignment.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 60 Mins</span>
                <span class="meta-tag">&#128218; Advanced Secondary</span>
                <span class="meta-tag">Scaled Dot-Product</span>
                <span class="meta-tag">RoPE Embeddings</span>
                <span class="meta-tag">SwiGLU &amp; Alignment</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 3.1: Scaled Dot-Product &amp; Multi-Head Attention (MHA)</h3>
                <p>In 2017, researchers published the landmark paper <em>"Attention Is All You Need"</em>, replacing recurrence and convolutions with the Transformer. At its heart lies <strong>Scaled Dot-Product Attention</strong> using three linear projections: <strong>Queries ($Q$)</strong>, <strong>Keys ($K$)</strong>, and <strong>Values ($V$)</strong>:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Scaled Dot-Product Attention</div>
                    $$\text{Attention}(Q, K, V) = \text{softmax}\left(\frac{Q K^T}{\sqrt{d_k}}\right) V$$
                </div>
                <p>Why divide by $\sqrt{d_k}$? As the key dimension $d_k$ grows large, the dot products grow proportionally in magnitude. Large dot products push the Softmax function into saturation regions with microscopic gradients ($\approx 0$), causing the vanishing gradient problem during backpropagation. Dividing by $\sqrt{d_k}$ stabilizes the variance to exactly $1.0$!</p>
                <p>In <strong>Multi-Head Attention (MHA)</strong>, rather than computing attention once across the full hidden dimension $d_{\text{model}}$, the vectors are split into $h$ parallel "heads" of dimension $d_k = d_{\text{model}} / h$. This allows head 1 to focus on grammar, head 2 on entities, and head 3 on pronouns simultaneously!</p>

                <h3>Module 3.2: Positional Encodings (RoPE) &amp; SwiGLU MLPs</h3>
                <p>Unlike Recurrent Neural Networks (RNNs) that read text sequentially word-by-word, a Transformer processes all tokens simultaneously in parallel. But language has syntax: <em>"Dog bites man"</em> is very different from <em>"Man bites dog"</em>! Without positional information, attention is completely permutation-invariant.</p>
                <p>Modern LLMs (such as LLaMA, Mistral, and Gemma) use <strong>Rotary Position Embeddings (RoPE)</strong>. Instead of adding fixed position vectors, RoPE rotates the Query and Key vectors in 2D coordinate pairs by an angle proportional to the token position $m$:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Rotary Position Embedding (RoPE)</div>
                    $$\mathbf{R}_{\Theta, m}^d = \text{diag}\left( \mathbf{R}_{\theta_1, m}, \mathbf{R}_{\theta_2, m}, \dots, \mathbf{R}_{\theta_{d/2}, m} \right)$$
                </div>
                <p>This ensures that the inner product $(R_m Q) \cdot (R_n K)^T$ depends strictly on the <strong>relative distance $(m - n)$</strong> between tokens rather than their absolute index.</p>
                <p>Following attention, tokens pass through a Feed-Forward Network (FFN). Modern LLMs use the <strong>SwiGLU</strong> activation function:</p>
                <div class="formula-callout">
                    <div class="formula-desc">SwiGLU Activation Function</div>
                    $$\text{SwiGLU}(x) = \left(\text{Swish}(x W_{\text{gate}}) \odot (x W_{\text{up}})\right) W_{\text{down}}$$
                </div>

                <h3>Module 3.3: Pre-training vs Fine-Tuning &amp; Alignment (RLHF / DPO)</h3>
                <p>Building a production-ready LLM requires three distinct phases:</p>
                <ol>
                    <li><strong>Pre-training:</strong> Self-supervised training on 5 to 15 trillion tokens using Cross-Entropy Loss:
                        $$\mathcal{L}_{\text{pretrain}} = -\frac{1}{T} \sum_{t=1}^T \log P(x_t \mid x_{<t}; \theta)$$
                    </li>
                    <li><strong>Supervised Fine-Tuning (SFT):</strong> Training on high-quality question-and-answer pairs so the base model behaves like an instruction-following assistant.</li>
                    <li><strong>Alignment (RLHF &amp; DPO):</strong> Aligning responses with human preferences. <strong>Direct Preference Optimization (DPO)</strong> eliminates unstable reinforcement learning reward models by directly optimizing the policy using implicit probabilities between preferred ($y_w$) and dispreferred ($y_l$) completions.</li>
                </ol>
            </div>

            <!-- Lab 3 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128218; Lab 3: Transformer FLOPs &amp; Scaling</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Sequence Context Length ($S$): <span class="val-highlight" id="highSeqVal">4,096 Tokens</span></label>
                    <input type="range" class="lab-slider" id="highSeqSlider" min="512" max="32768" step="512" value="4096" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Hidden Dimension ($d_{\text{model}}$): <span class="val-highlight" id="highDimVal">4,096 ($d_k = 128$)</span></label>
                    <input type="range" class="lab-slider" id="highDimSlider" min="1024" max="8192" step="512" value="4096" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>Attention Heads ($h$): <span class="val-highlight" id="highHeadsVal">32 Heads</span></label>
                    <input type="range" class="lab-slider" id="highHeadsSlider" min="8" max="64" step="8" value="32" oninput="updateHighLab()">
                </div>

                <div class="lab-control">
                    <label>MLP Expansion Architecture:</label>
                    <select class="lab-select" id="highMlpSelect" onchange="updateHighLab()">
                        <option value="swiglu" selected>SwiGLU 3-Matrix Gated MLP (2.67x expansion)</option>
                        <option value="standard">Classic ReLU/GELU MLP (4.0x expansion)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">FLOPs / Token / Layer</div>
                        <div class="readout-card-val status-good" id="highFlops">0.198 TFLOPs</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Attention Matrix Mem</div>
                        <div class="readout-card-val status-warn" id="highAttnMem">1.07 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Layer Parameter Count</div>
                        <div class="readout-card-val" id="highParams">201.3 M</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Attn vs MLP Compute</div>
                        <div class="readout-card-val" id="highRatio">18.4% Attn / 81.6% MLP</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Scaling Bottleneck Alert</div>
                        <div class="readout-card-val" id="highBottleneck" style="font-size:0.95rem;color:#38bdf8;">&#9889; BALANCED (S &le; 4K: MLP dominates compute; Attention memory within limits)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 3 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128218; Level 3 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="high1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why does Scaled Dot-Product Attention divide the query-key dot product $Q K^T$ by $\sqrt{d_k}$?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, false)">To round the numbers to the nearest integer so GPUs can execute INT8 math.</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, true)">To normalize the variance to 1.0, preventing large dot products from saturating the Softmax and causing vanishing gradients.</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, false)">To ensure that negative numbers become positive.</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="quiz-card" data-q="high2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What is the main operational advantage of Rotary Position Embedding (RoPE) over classic additive sinusoidal embeddings?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, true)">RoPE incorporates relative token distance directly into query-key inner products via rotational geometry, generalizing better to long contexts.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, false)">RoPE compresses the dictionary so the model needs 50% fewer parameters.</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, false)">RoPE allows the model to process speech without needing any microphones.</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="quiz-card" data-q="high3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">How does Direct Preference Optimization (DPO) simplify LLM alignment compared to classic PPO-based RLHF?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, false)">DPO completely removes the need for human preference datasets.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, true)">DPO derives an exact closed-form loss directly on the policy network, eliminating the need to train and host an auxiliary reward model.</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, false)">DPO guarantees that an LLM will never output any incorrect facts.</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <!-- Level 3 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('college')">Advance to Level 4 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 3 Transformer Architecture Specialist Certificate</h4>
                <p>Pass the Level 3 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(3)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 4: COLLEGE / UNDERGRADUATE                                         -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-college">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 4: College / Undergraduate</span>
            <h2 class="level-title">The Memory Wall: Prefill vs. Decode &amp; The KV Cache Architecture</h2>
            <p class="level-subtitle">Analyze the stark computational divide between prompt prefill and token decode, master Key-Value cache memory mathematics, and evaluate Grouped-Query Attention (GQA) against the Roofline limit.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 75 Mins</span>
                <span class="meta-tag">&#128300; Undergraduate Degree</span>
                <span class="meta-tag">Roofline Model</span>
                <span class="meta-tag">KV Cache Sizing</span>
                <span class="meta-tag">GQA vs MHA vs MQA</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 4.1: Prefill vs. Decode &amp; The Roofline Bottleneck</h3>
                <p>Running LLM inference is not a monolithic workload. It consists of two fundamentally different phases with opposite hardware bottlenecks:</p>
                <ol>
                    <li><strong>Prefill (Prompt Processing):</strong> The model takes in the user's entire prompt of length $S$ at once. The operations are dense Matrix-Matrix multiplications (GEMM). The arithmetic intensity is high ($\gg 100 \text{ FLOPs/Byte}$), meaning the GPU compute units (Tensor Cores) are fully saturated. <strong>Prefill is Compute-Bound!</strong></li>
                    <li><strong>Decode (Token Generation):</strong> The model generates tokens autoregressively one by one. For every single generated token, <em>every single parameter in the entire model must be read from High Bandwidth Memory (HBM)</em> just to perform a Vector-Matrix multiplication (GEMV)! Generating 1 token requires streaming ~140 GB of weights for a 70B parameter model in FP16, yielding an arithmetic intensity of only $\approx 1-2 \text{ FLOPs/Byte}$. <strong>Decode is Memory-Bandwidth Bound!</strong></li>
                </ol>
                <div class="formula-callout">
                    <div class="formula-desc">Arithmetic Intensity &amp; Roofline Bound</div>
                    $$\text{Intensity} = \frac{\text{Operational FLOPs}}{\text{DRAM Bytes Transferred}} \quad \left[\frac{\text{FLOP}}{\text{Byte}}\right]$$
                </div>
                <p>Under the <strong>Roofline Model</strong>, buying a GPU with $2\times$ faster ALUs will produce <strong>zero speedup</strong> during single-stream token generation unless HBM memory bandwidth ($BW_{\text{mem}}$) also increases!</p>

                <h3>Module 4.2: The Key-Value (KV) Cache Architecture</h3>
                <p>In standard attention, calculating $\text{softmax}(Q K^T) V$ requires the key and value vectors of all preceding tokens. Without caching, generating token $t$ would require recomputing the $K$ and $V$ vectors for all tokens $1 \dots t-1$, incurring quadratic $O(S^2)$ wasted compute!</p>
                <p>To prevent this, serving engines allocate a <strong>Key-Value (KV) Cache</strong> in GPU VRAM, retaining the computed keys and values across every layer:</p>
                <div class="formula-callout">
                    <div class="formula-desc">KV Cache Sizing Formula</div>
                    $$\text{Memory}_{\text{KV}} = 2 \times n_{\text{layers}} \times n_{\text{kv\_heads}} \times d_{\text{head}} \times S \times b \times \text{bytes\_per\_element}$$
                </div>
                <p>For a model like LLaMA-2 70B ($L=80$, $h=64$, $d_k=128$) with a context window of $8,192$ tokens and batch size $b=16$ in FP16:</p>
                $$\text{Memory}_{\text{KV}} = 2 \times 80 \times 64 \times 128 \times 8,192 \times 16 \times 2 \text{ bytes} \approx 343.6 \text{ GB!}$$
                <p>The KV cache alone exceeds the total VRAM of four 80GB GPUs!</p>

                <h3>Module 4.3: Multi-Query (MQA) &amp; Grouped-Query Attention (GQA)</h3>
                <p>To break this memory wall, hardware and model architects developed alternative attention head topologies:</p>
                <ul>
                    <li><strong>Multi-Head Attention (MHA):</strong> Each Query head has its own dedicated Key and Value head ($n_{\text{kv}} = n_{\text{q}}$). Maximum representational expressiveness, but disastrous KV memory consumption.</li>
                    <li><strong>Multi-Query Attention (MQA):</strong> All Query heads share a <em>single</em> Key head and a <em>single</em> Value head ($n_{\text{kv}} = 1$). Slashes KV cache size by up to $64\times$, but causes measurable quality degradation in complex multi-step reasoning.</li>
                    <li><strong>Grouped-Query Attention (GQA):</strong> The ideal compromise adopted by LLaMA-3, Mistral, and DeepSeek. Query heads are partitioned into $G$ groups, with each group sharing 1 Key-Value pair ($n_{\text{kv}} = n_{\text{q}} / G$, typically $G=8$). Provides an <strong>$8\times$ reduction in KV cache memory and bandwidth traffic</strong> with virtually zero degradation in benchmark accuracy!</li>
                </ul>
            </div>

            <!-- Lab 4 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#128300; Lab 4: KV Cache &amp; Roofline Sizer</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Batch Size ($b$): <span class="val-highlight" id="colBatchVal">16 Concurrent Users</span></label>
                    <input type="range" class="lab-slider" id="colBatchSlider" min="1" max="64" step="1" value="16" oninput="updateColLab()">
                </div>

                <div class="lab-control">
                    <label>Context Length ($S$): <span class="val-highlight" id="colSeqVal">8,192 Tokens</span></label>
                    <input type="range" class="lab-slider" id="colSeqSlider" min="1024" max="65536" step="1024" value="8192" oninput="updateColLab()">
                </div>

                <div class="lab-control">
                    <label>Attention Architecture:</label>
                    <select class="lab-select" id="colArchSelect" onchange="updateColLab()">
                        <option value="mha">Standard MHA (64 KV Heads - 1:1)</option>
                        <option value="gqa" selected>Grouped-Query GQA (8 KV Heads - 8:1)</option>
                        <option value="mqa">Multi-Query MQA (1 KV Head - 64:1)</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>KV Cache Precision:</label>
                    <select class="lab-select" id="colPrecSelect" onchange="updateColLab()">
                        <option value="fp16" selected>FP16 (2.0 Bytes / Element)</option>
                        <option value="fp8">FP8 (1.0 Byte / Element - 50% Savings)</option>
                        <option value="int4">INT4 (0.5 Bytes / Element - 75% Savings)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Total KV Cache VRAM</div>
                        <div class="readout-card-val status-good" id="colKvVram">42.9 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Decode Throughput</div>
                        <div class="readout-card-val status-good" id="colTokensSec">482 tok/s</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">HBM Bandwidth Saturation</div>
                        <div class="readout-card-val" id="colBwSat">84.6 % (H100 3.35 TB/s)</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Arithmetic Intensity</div>
                        <div class="readout-card-val" id="colIntensity">1.82 FLOP/Byte</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Roofline Status</div>
                        <div class="readout-card-val" id="colRoofline" style="font-size:0.95rem;color:#38bdf8;">&#9889; MEMORY BANDWIDTH BOUND (GQA enabled: 8x reduction achieved)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 4 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#128300; Level 4 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="colScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="college1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why is the autoregressive decode phase of LLM inference strictly memory-bandwidth bound under the Roofline model?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college1', 0, true)">Because generating each token requires streaming all model weights from HBM to compute vector-matrix products, yielding an arithmetic intensity of only ~1-2 FLOPs/Byte.</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 1, false)">Because GPUs disable their Tensor Cores during inference to save electricity.</button>
                    <button class="option-btn" onclick="checkQuiz('college1', 2, false)">Because tokenizer text lookup requires constant random reads from SSD storage.</button>
                </div>
                <div class="explanation-box" id="expl-college1"></div>
            </div>

            <div class="quiz-card" data-q="college2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">If a 70B parameter model switches from Multi-Head Attention (64 heads) to Grouped-Query Attention (8 groups), by what factor is the KV cache memory reduced?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college2', 0, false)">2x reduction</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 1, true)">8x reduction (64 heads / 8 groups = 8x fewer KV tensors stored in VRAM)</button>
                    <button class="option-btn" onclick="checkQuiz('college2', 2, false)">64x reduction</button>
                </div>
                <div class="explanation-box" id="expl-college2"></div>
            </div>

            <div class="quiz-card" data-q="college3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">Which phase of LLM execution achieves high arithmetic intensity ($\gg 100 \text{ FLOPs/Byte}$) and why?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('college3', 0, true)">The prompt prefill phase, because all tokens in the input prompt are processed in parallel via compute-dense GEMM matrix multiplications.</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 1, false)">The single-token decode phase, because generating one token requires millions of CPU instructions.</button>
                    <button class="option-btn" onclick="checkQuiz('college3', 2, false)">The KV cache eviction phase, because memory deallocation runs at maximum ALU clock speeds.</button>
                </div>
                <div class="explanation-box" id="expl-college3"></div>
            </div>

            <!-- Level 4 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('master')">Advance to Level 5 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 4 LLM Memory Systems Engineer Certificate</h4>
                <p>Pass the Level 4 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(4)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 5: MASTER'S / GRADUATE                                             -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-master">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 5: Master's / Graduate</span>
            <h2 class="level-title">High-Throughput Serving: FlashAttention, PagedAttention &amp; Quantization</h2>
            <p class="level-subtitle">Implement IO-aware kernel tiling to eliminate quadratic HBM transfers, manage fragmented KV memory with virtual paging (vLLM), and apply advanced INT4/FP8 quantization without perplexity loss.</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 90 Mins</span>
                <span class="meta-tag">&#127891; Master of Science</span>
                <span class="meta-tag">FlashAttention-3</span>
                <span class="meta-tag">PagedAttention &amp; vLLM</span>
                <span class="meta-tag">AWQ &amp; GPTQ Quantization</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 5.1: FlashAttention-1, 2, and 3 &mdash; IO-Aware Tiling &amp; Online Softmax</h3>
                <p>On modern GPUs, the memory hierarchy features a massive bandwidth gap: on-chip <strong>SRAM</strong> provides over $19 \text{ TB/s}$ of bandwidth (tens of megabytes capacity), while off-chip <strong>HBM</strong> provides only $\sim 2-3.35 \text{ TB/s}$ (tens of gigabytes capacity). Standard attention implementations materialize the full $S \times S$ attention matrix directly in slow HBM, incurring $O(S^2)$ memory reads and writes!</p>
                <p><strong>FlashAttention</strong> solves this by fusing the operations into a single GPU kernel. It tiles Query ($Q$), Key ($K$), and Value ($V$) into SRAM blocks ($B_r \times B_c$) and uses the <strong>Online Softmax</strong> algorithm to compute partial softmax statistics without ever storing the full intermediate attention matrix:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Online Softmax Recurrence</div>
                    $$m^{\text{new}} = \max(m^{\text{prev}}, \tilde{m}), \quad \ell^{\text{new}} = e^{m^{\text{prev}} - m^{\text{new}}} \ell^{\text{prev}} + e^{\tilde{m} - m^{\text{new}}} \tilde{\ell}$$
                </div>
                <p>By keeping intermediate accumulations entirely within on-chip SRAM, FlashAttention reduces HBM memory traffic from $O(S^2)$ down to $O(S)$ linear complexity, achieving a <strong>$2\times - 4\times$ wall-clock speedup</strong> while using zero auxiliary memory!</p>
                <p><strong>FlashAttention-3</strong> pushes this further on Hopper/Blackwell architectures by exploiting FP8 Tensor Core hardware pipelines, asynchronous Tensor Memory Accelerator (TMA) copies, and warp-specialization to overlap matrix multiplication with softmax exponentiation.</p>

                <h3>Module 5.2: PagedAttention &amp; Continuous Dynamic Batching (vLLM)</h3>
                <p>In real-world LLM serving, traditional systems pre-allocated contiguous memory blocks for the maximum possible sequence length ($S_{\max} = 4,096$ or $8,192$). Because most requests terminate early, <strong>60% to 80% of GPU memory was completely wasted</strong> due to internal and external memory fragmentation!</p>
                <p>Inspired by classical operating system virtual memory, <strong>PagedAttention</strong> divides the KV cache into fixed-size physical blocks (e.g., 16 tokens per block). A software <strong>Block Table</strong> maps logical token indices to non-contiguous physical pages in VRAM:</p>
                <div class="callout-box">
                    <strong>Architectural Impact:</strong> PagedAttention eliminates internal fragmentation, achieves near-zero memory waste (&lt;4%), and enables copy-on-write branching for parallel sampling. This allows serving systems (like vLLM) to increase serving batch size by <strong>$2\times - 4\times$</strong>, directly multiplying throughput!
                </div>

                <h3>Module 5.3: Post-Training Quantization (AWQ, GPTQ &amp; FP8)</h3>
                <p>Deploying large models efficiently requires reducing precision from FP16 (16 bits) down to FP8 (8 bits) or INT4 (4 bits):</p>
                <ul>
                    <li><strong>Activation Outliers:</strong> Deep Transformer layers develop emergent outlier activation channels where a tiny fraction of channels ($0.1\%$) exhibit magnitudes up to $100\times$ higher than average. Clamping these destroys model perplexity!</li>
                    <li><strong>AWQ (Activation-Aware Weight Quantization):</strong> Protects salient weights corresponding to large activation channels, multiplying them by per-channel scales to balance dynamic range before INT4 quantization.</li>
                    <li><strong>GPTQ:</strong> Solves layer-wise second-order Taylor expansion using the inverse Hessian matrix $H^{-1}$:
                        $$\Delta w = -\frac{w_i - \text{round}(w_i)}{[H^{-1}]_{ii}} H^{-1}_{:, i}$$
                    </li>
                    <li><strong>Native FP8 (E4M3 &amp; E5M2):</strong> Hardware-supported on Hopper Tensor Cores, delivering $2\times$ compute throughput and $2\times$ memory reduction with minimal calibration overhead.</li>
                </ul>
            </div>

            <!-- Lab 5 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#127891; Lab 5: FlashAttention &amp; Quantization</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Sequence Length ($S$): <span class="val-highlight" id="masSeqVal">16,384 Tokens</span></label>
                    <input type="range" class="lab-slider" id="masSeqSlider" min="2048" max="65536" step="2048" value="16384" oninput="updateMasLab()">
                </div>

                <div class="lab-control">
                    <label>SRAM Tile Block Size ($B_r, B_c$): <span class="val-highlight" id="masTileVal">128 &times; 128 Elements</span></label>
                    <input type="range" class="lab-slider" id="masTileSlider" min="64" max="256" step="64" value="128" oninput="updateMasLab()">
                </div>

                <div class="lab-control">
                    <label>Model Quantization Precision:</label>
                    <select class="lab-select" id="masQuantSelect" onchange="updateMasLab()">
                        <option value="fp16">Standard FP16 (140 GB VRAM for 70B)</option>
                        <option value="fp8" selected>Native FP8 E4M3 (70 GB VRAM - 2x Speed)</option>
                        <option value="awq_int4">AWQ INT4 Weight-Only (35 GB VRAM - 4x Space)</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>Memory Paging Architecture:</label>
                    <select class="lab-select" id="masPageSelect" onchange="updateMasLab()">
                        <option value="paged" selected>PagedAttention vLLM (Zero Fragmentation)</option>
                        <option value="static">Legacy Static Allocation (68% Wasted Space)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">HBM IO Reduction</div>
                        <div class="readout-card-val status-good" id="masIoRed">94.2 % vs Standard</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Model Weight Size</div>
                        <div class="readout-card-val status-good" id="masModelSize">70.0 GB</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Memory Utilization</div>
                        <div class="readout-card-val status-good" id="masMemUtil">96.4 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Perplexity Drift (&Delta;PPL)</div>
                        <div class="readout-card-val" id="masPpl">+0.04 (Negligible)</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Serving System Status</div>
                        <div class="readout-card-val" id="masStatus" style="font-size:0.95rem;color:#38bdf8;">OPTIMAL HIGH-CONCURRENCY SERVING (PagedAttention + FP8 Tensor Cores)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 5 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127891; Level 5 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="masScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="master1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">How does FlashAttention reduce HBM memory traffic from $O(S^2)$ down to $O(S)$?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master1', 0, true)">By tiling Q, K, and V into on-chip SRAM blocks and applying the online softmax algorithm, avoiding materializing the $S \times S$ attention matrix in HBM.</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 1, false)">By pruning 90% of the attention tokens before computing the dot product.</button>
                    <button class="option-btn" onclick="checkQuiz('master1', 2, false)">By running attention entirely on the CPU while the GPU is idle.</button>
                </div>
                <div class="explanation-box" id="expl-master1"></div>
            </div>

            <div class="quiz-card" data-q="master2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What problem in traditional LLM serving systems does PagedAttention directly eliminate?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master2', 0, false)">Overheating of the GPU power delivery network.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 1, true)">Internal and external memory fragmentation caused by pre-allocating contiguous VRAM buffers for maximum sequence lengths.</button>
                    <button class="option-btn" onclick="checkQuiz('master2', 2, false)">The need to train models on text tokens.</button>
                </div>
                <div class="explanation-box" id="expl-master2"></div>
            </div>

            <div class="quiz-card" data-q="master3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">Why does Activation-Aware Weight Quantization (AWQ) protect the top 1% salient weight channels from low-bit quantization?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('master3', 0, true)">Because emergent activation outliers in those channels carry disproportionate semantic information; quantizing them aggressively causes severe perplexity collapse.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 1, false)">Because INT4 hardware datapaths cannot execute additions on odd-numbered channels.</button>
                    <button class="option-btn" onclick="checkQuiz('master3', 2, false)">Because 1% of weights are stored permanently in the CPU BIOS.</button>
                </div>
                <div class="explanation-box" id="expl-master3"></div>
            </div>

            <!-- Level 5 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('phd')">Advance to Level 6 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 5 High-Throughput LLM Systems Architect Certificate</h4>
                <p>Pass the Level 5 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(5)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 6: PHD / POST-DOC                                                   -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-phd">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 6: PhD / Post-Doc</span>
            <h2 class="level-title">Frontier Architectures: Speculative Decoding, MoE &amp; Linear State Spaces</h2>
            <p class="level-subtitle">Accelerate autoregressive sampling with draft-target verification kernels, scale model parameter capacity via sparse Mixture-of-Experts (MoE), and explore sub-quadratic selective state-space models (Mamba).</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 105 Mins</span>
                <span class="meta-tag">&#129514; Doctoral &amp; Post-Doc</span>
                <span class="meta-tag">Speculative Decoding</span>
                <span class="meta-tag">Sparse MoE Routing</span>
                <span class="meta-tag">Selective State Space (Mamba)</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 6.1: Speculative Decoding &amp; Verification Kernels</h3>
                <p>The fundamental latency bottleneck of autoregressive generation is that producing $K$ tokens requires $K$ sequential forward passes through a gigantic model (e.g., 70B). However, validating $K$ candidate tokens simultaneously takes virtually the <strong>exact same execution time</strong> as generating 1 token on a modern GPU, because verification runs as a compute-bound parallel GEMM!</p>
                <p>In <strong>Speculative Decoding</strong>:</p>
                <ol>
                    <li>A tiny, ultra-fast <strong>Draft Model</strong> (e.g. 7B or 1B) rapidly proposes a sequence of $\gamma$ speculative tokens.</li>
                    <li>The massive <strong>Target Model</strong> (e.g. 70B) executes a single parallel verification pass on all $\gamma$ tokens.</li>
                    <li>Tokens are accepted or rejected using modified rejection sampling:
                        $$P(\text{accept } x) = \min\left(1, \frac{P_{\text{target}}(x)}{P_{\text{draft}}(x)}\right)$$
                    </li>
                </ol>
                <p>Because the sampling mathematics guarantees that the output probability distribution matches the target model exactly, speculative decoding achieves <strong>$2\times - 3\times$ lower latency with mathematical zero loss in output quality</strong>!</p>

                <h3>Module 6.2: Sparse Mixture-of-Experts (MoE) &amp; Expert Parallelism</h3>
                <p>Scaling dense models beyond 100B parameters causes training and inference compute costs to skyrocket. <strong>Sparse Mixture-of-Experts (MoE)</strong> decouples parameter count from FLOPs per token by replacing the single dense Feed-Forward layer with $E$ independent expert networks (e.g., $E=8$ or $E=64$):</p>
                <div class="formula-callout">
                    <div class="formula-desc">MoE Routing Formulation</div>
                    $$y = \sum_{i \in \text{TopK}} G(x)_i E_i(x), \quad G(x) = \text{Softmax}\left(\text{TopK}(x W_g, k)\right)$$
                </div>
                <p>For each token, a gating network routes the vector to only the top-$k$ experts (e.g., $k=2$). A model can have <strong>46.7 billion total parameters</strong> (like Mixtral 8x7B) while activating only <strong>12.9 billion parameters per token</strong>, yielding the intelligence of a massive model with the inference speed of a small one!</p>
                <p>To prevent the gating network from collapsing onto a single popular expert, architects enforce an auxiliary load-balancing loss $\mathcal{L}_{\text{aux}}$ across all experts:</p>
                $$\mathcal{L}_{\text{aux}} = \alpha \cdot E \sum_{i=1}^E f_i P_i$$

                <h3>Module 6.3: Sub-Quadratic Sequence Models: Mamba &amp; Selective State Spaces</h3>
                <p>Despite optimizations, Attention inherently retains $O(S^2)$ quadratic complexity with respect to context length. <strong>Selective State Space Models (SSMs)</strong>, such as <strong>Mamba</strong>, replace attention with a continuous differential system discretized via Zero-Order Hold (ZOH):</p>
                <div class="formula-callout">
                    <div class="formula-desc">Continuous to Discrete State Space Formulation</div>
                    $$h_t = \bar{A} h_{t-1} + \bar{B} x_t, \quad y_t = C h_t, \quad \bar{A} = \exp(\Delta A), \quad \bar{B} = (\Delta A)^{-1}(\exp(\Delta A) - I) \cdot \Delta B$$
                </div>
                <p>By making the parameters $\Delta, B, C$ dynamic functions of the input token (selective mechanism) and utilizing a hardware-aware parallel associative scan in SRAM, Mamba achieves <strong>linear $O(S)$ computational complexity and zero KV cache memory growth</strong> during autoregressive decode!</p>
            </div>

            <!-- Lab 6 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#129514; Lab 6: Speculative &amp; MoE Simulator</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Draft Model Lookahead ($\gamma$): <span class="val-highlight" id="phdLookaheadVal">5 Tokens</span></label>
                    <input type="range" class="lab-slider" id="phdLookaheadSlider" min="1" max="8" step="1" value="5" oninput="updatePhdLab()">
                </div>

                <div class="lab-control">
                    <label>Draft Acceptance Rate ($\alpha$): <span class="val-highlight" id="phdAlphaVal">78.0 %</span></label>
                    <input type="range" class="lab-slider" id="phdAlphaSlider" min="30" max="95" step="1" value="78" oninput="updatePhdLab()">
                </div>

                <div class="lab-control">
                    <label>MoE Configuration (Total / Active):</label>
                    <select class="lab-select" id="phdMoeSelect" onchange="updatePhdLab()">
                        <option value="8_2" selected>8 Experts (Top-2 Active &mdash; Mixtral style)</option>
                        <option value="16_2">16 Experts (Top-2 Active &mdash; High Capacity)</option>
                        <option value="64_2">64 Fine-Grained Experts (DeepSeek style)</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>Sequence Architecture Paradigm:</label>
                    <select class="lab-select" id="phdArchSelect" onchange="updatePhdLab()">
                        <option value="transformer" selected>Dense/Sparse Transformer (Standard Attention)</option>
                        <option value="mamba">Mamba Selective State Space (O(N) Complexity)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Effective Speculative Speedup</div>
                        <div class="readout-card-val status-good" id="phdSpeedup">2.68x Wall-Clock</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Accepted Tokens / Cycle</div>
                        <div class="readout-card-val status-good" id="phdTokensCycle">3.42 Tokens</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Active FLOP Efficiency</div>
                        <div class="readout-card-val status-good" id="phdActiveFlops">27.6 % of Total</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">All-to-All Interconnect Delay</div>
                        <div class="readout-card-val" id="phdCommDelay">0.42 ms / Layer</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">System Architecture Rating</div>
                        <div class="readout-card-val" id="phdStatus" style="font-size:0.95rem;color:#38bdf8;">HIGH-EFFICIENCY FRONTIER ACCELERATION (&alpha; &ge; 75%: Speculation highly productive)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 6 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#129514; Level 6 Knowledge Assessment</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="phd1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why does speculative decoding provide significant wall-clock speedup without any degradation in output distribution?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, true)">Target model verification evaluates all candidate tokens in one parallel forward pass, and modified rejection sampling guarantees mathematical equivalence to the target distribution.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, false)">The draft model runs on quantum circuits that predict future tokens before they are typed.</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">All rejected tokens are silently replaced by blank spaces.</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="quiz-card" data-q="phd2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">What is the purpose of the auxiliary load-balancing loss $\mathcal{L}_{\text{aux}}$ in Mixture-of-Experts (MoE) architectures?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, false)">To force all experts to share the same weight matrices.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, true)">To prevent routing collapse, ensuring tokens are distributed evenly across all experts rather than starving underutilized experts.</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, false)">To slow down GPU clock speeds during memory-intensive operations.</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="quiz-card" data-q="phd3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">How do selective state space models (such as Mamba) achieve linear $O(S)$ scaling during autoregressive generation?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, true)">By maintaining an ongoing fixed-size recurrent hidden state vector $h_t$ in SRAM, completely eliminating the need to store or read an expanding KV cache.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, false)">By running attention only on the first 10 words of the user prompt.</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">By converting text characters into JPEG compressed images.</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <!-- Level 6 Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel('pro')">Advance to Level 7 &rarr;</button>
            </div>

            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Official Verification</div>
                <h4>Earn Your Level 6 Principal Research Scientist Certificate</h4>
                <p>Pass the Level 6 assessment with at least 2 correct answers to claim your verified certificate of completion.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(6)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- LEVEL 7: INDUSTRY PRO / PRINCIPAL ARCHITECT                              -->
    <!-- ========================================================================= -->
    <section class="level-section" id="level-pro">
        <div class="level-hero-card">
            <span class="level-badge-tag">Level 7: Industry Professional / Principal Architect</span>
            <h2 class="level-title">Hyperscale Cluster Infrastructure: 3D Parallelism, Networking &amp; Superpod Serving</h2>
            <p class="level-subtitle">Architect 10,000+ GPU superclusters: orchestrate 3D parallelism (Megatron TP, 1F1B PP, ZeRO-3 / FSDP), eliminate network congestion across NVLink and InfiniBand fabrics, and maximize Model FLOPs Utilization (MFU).</p>
            <div class="level-meta-tags">
                <span class="meta-tag">&#9201; 120 Mins</span>
                <span class="meta-tag">&#127981; Principal Architect</span>
                <span class="meta-tag">Megatron-LM 3D Parallel</span>
                <span class="meta-tag">Rail-Optimized Fabrics</span>
                <span class="meta-tag">MFU &amp; Chinchilla Scaling</span>
            </div>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>Module 7.1: 3D Parallelism at Scale &mdash; TP, PP &amp; ZeRO / FSDP</h3>
                <p>Training frontier foundation models (70B to 1T+ parameters) requires aggregating thousands of accelerator chips. Because no single GPU has sufficient memory or compute, architects combine three orthogonal dimensions of parallelism:</p>
                <ol>
                    <li><strong>Tensor Parallelism (TP &mdash; Megatron-LM):</strong> Splits individual weight matrices within a layer across GPUs. In the MLP, the first matrix $W_1$ is partitioned by columns (requiring an <em>All-Gather</em>), and the second matrix $W_2$ is partitioned by rows (requiring an <em>All-Reduce</em>). Because TP introduces collective communication on every single layer, it requires ultra-high bandwidth NVLink ($900 - 1800 \text{ GB/s}$) and is strictly confined within a single 8-GPU node.</li>
                    <li><strong>Pipeline Parallelism (PP):</strong> Partitions the model's $L$ layers across different server nodes. In the <strong>1F1B (One-Forward-One-Backward)</strong> schedule, execution alternates between forward and backward micro-batches to bound activation memory while minimizing the idle pipeline bubble fraction:
                        $$F_{\text{bubble}} = \frac{p - 1}{m + p - 1}$$
                    </li>
                    <li><strong>ZeRO / FSDP (Fully Sharded Data Parallelism):</strong> Shards the memory footprint of training states across data-parallel ranks:
                        <ul>
                            <li><strong>ZeRO-1:</strong> Shards optimizer states ($4\times$ memory reduction).</li>
                            <li><strong>ZeRO-2:</strong> Shards gradients ($8\times$ memory reduction).</li>
                            <li><strong>ZeRO-3:</strong> Shards model parameters, streaming weights dynamically via <em>All-Gather</em> and releasing them immediately after computation.</li>
                        </ul>
                    </li>
                </ol>

                <h3>Module 7.2: Interconnect Topologies &amp; Scale-Out Networks</h3>
                <p>At cluster scale, network latency and bandwidth dictate training efficiency:</p>
                <ul>
                    <li><strong>Intra-Node (NVLink &amp; NVSwitch):</strong> Provides $1.8 \text{ TB/s}$ bidirectional bandwidth per GPU, enabling zero-latency Megatron TP communication across the 8 GPUs on a baseboard.</li>
                    <li><strong>Inter-Node (InfiniBand NDR / RoCEv2):</strong> 400 Gbps to 800 Gbps per GPU. To avoid saturation on spine switches, engineers configure <strong>Rail-Optimized Leaf-Spine Topologies</strong>: GPU rank $i$ across all servers connects to the same leaf switch, allowing Data Parallel All-Reduce collectives to execute locally without crossing spine switches!</li>
                    <li><strong>Lossless Ethernet:</strong> Priority Flow Control (PFC) and Explicit Congestion Notification (ECN) prevent packet drops and buffer bloat that would otherwise cause catastrophic pipeline stalls.</li>
                </ul>

                <h3>Module 7.3: Chinchilla Scaling, MFU Optimization &amp; Serving Economics</h3>
                <p>According to the <strong>Chinchilla Scaling Laws</strong> (Hoffmann et al.), compute-optimal training requires scaling model parameters $N$ and training tokens $D$ in equal proportion:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Compute Optimal Scaling Law</div>
                    $$C \approx 6 N D \implies N_{\text{opt}} \propto C^{0.5}, \quad D_{\text{opt}} \propto C^{0.5}$$
                </div>
                <p>A 70B parameter model requires at least $1.4 \text{ Trillion tokens}$ to reach the compute-optimal frontier. However, production models (like LLaMA-3 with 15T tokens) are deliberately "overtrained" to minimize downstream per-token inference cost at scale!</p>
                <p>Cluster efficiency is evaluated via <strong>Model FLOPs Utilization (MFU)</strong>:</p>
                <div class="formula-callout">
                    <div class="formula-desc">Model FLOPs Utilization (MFU)</div>
                    $$\text{MFU} = \frac{6 \times N \times \text{Tokens/sec}}{\text{Num\_GPUs} \times \text{Peak\_FLOPs}_{\text{GPU}}}$$
                </div>
                <p>Achieving $>50\%$ MFU on a 16,384-GPU supercluster requires meticulous overlap of communication collectives with computation kernels, FP8 precision execution, and near-zero pipeline bubble overhead.</p>
            </div>

            <!-- Lab 7 Console -->
            <div class="lab-panel">
                <div class="lab-panel-header">
                    <div class="lab-panel-title">&#127981; Lab 7: Hyperscale Superpod Sizer</div>
                    <span class="lab-badge">Interactive Simulation</span>
                </div>

                <div class="lab-control">
                    <label>Model Parameter Count ($N$): <span class="val-highlight" id="proParamsVal">70 Billion Parameters</span></label>
                    <input type="range" class="lab-slider" id="proParamsSlider" min="7" max="400" step="7" value="70" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Total GPU Cluster Size: <span class="val-highlight" id="proGpusVal">2,048 GPUs</span></label>
                    <input type="range" class="lab-slider" id="proGpusSlider" min="128" max="16384" step="128" value="2048" oninput="updateProLab()">
                </div>

                <div class="lab-control">
                    <label>Tensor Parallel Degree (TP):</label>
                    <select class="lab-select" id="proTpSelect" onchange="updateProLab()">
                        <option value="1">TP = 1 (Single GPU per layer)</option>
                        <option value="2">TP = 2 (Half Node)</option>
                        <option value="4">TP = 4 (Node Shard)</option>
                        <option value="8" selected>TP = 8 (Full 8-GPU NVLink Node)</option>
                    </select>
                </div>

                <div class="lab-control">
                    <label>Pipeline Parallel Stages (PP):</label>
                    <select class="lab-select" id="proPpSelect" onchange="updateProLab()">
                        <option value="1">PP = 1 (No Pipeline)</option>
                        <option value="4" selected>PP = 4 Stages (1F1B Schedule)</option>
                        <option value="8">PP = 8 Stages (Deep Pipeline)</option>
                    </select>
                </div>

                <div class="lab-readout-grid">
                    <div class="readout-card">
                        <div class="readout-card-lbl">Model FLOPs Util (MFU)</div>
                        <div class="readout-card-val status-good" id="proMfu">54.8 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">1F1B Bubble Fraction</div>
                        <div class="readout-card-val status-good" id="proBubble">4.6 %</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Training Time (15T Tok)</div>
                        <div class="readout-card-val" id="proTrainTime">24.2 Days</div>
                    </div>
                    <div class="readout-card">
                        <div class="readout-card-lbl">Cluster Facility Power</div>
                        <div class="readout-card-val status-warn" id="proPower">2.46 MW</div>
                    </div>
                    <div class="readout-card full-width">
                        <div class="readout-card-lbl">Superpod Topology Evaluation</div>
                        <div class="readout-card-val" id="proTopology" style="font-size:0.95rem;color:#38bdf8;">&#9889; PRODUCTION OPTIMAL (TP=8 NVLink &bull; PP=4 1F1B &bull; DP=64 Rail-Optimized)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Level 7 Assessment -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127981; Level 7 Principal Architect Certification Exam</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>

            <div class="quiz-card" data-q="pro1">
                <div class="quiz-q-num">Question 1 of 3</div>
                <div class="quiz-question">Why is Megatron Tensor Parallelism (TP) strictly confined to intra-node NVLink interconnects rather than crossing InfiniBand inter-node networks?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, true)">Because TP partitions weight matrices within each layer, requiring high-frequency All-Gather and All-Reduce communication on every single layer that would overwhelm inter-node networks.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, false)">Because InfiniBand switches do not support floating point mathematics.</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">Because Linux drivers forbid running more than 8 GPUs on a local network.</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="quiz-card" data-q="pro2">
                <div class="quiz-q-num">Question 2 of 3</div>
                <div class="quiz-question">In a 1F1B (One-Forward-One-Backward) pipeline parallel schedule with $p$ pipeline stages and $m$ micro-batches, what is the exact formula for the pipeline bubble fraction $F_{\text{bubble}}$?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, false)">$F_{\text{bubble}} = \frac{p}{m}$</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, true)">$F_{\text{bubble}} = \frac{p - 1}{m + p - 1}$</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">$F_{\text{bubble}} = \frac{m - 1}{p}$</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="quiz-card" data-q="pro3">
                <div class="quiz-q-num">Question 3 of 3</div>
                <div class="quiz-question">What does Model FLOPs Utilization (MFU) measure that makes it a superior metric to raw Hardware FLOPs Utilization (HFU)?</div>
                <div class="quiz-options">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, true)">MFU calculates true algorithmic throughput based on 6ND FLOPs per token, ignoring redundant recomputations (like activation checkpointing) that artificially inflate HFU.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, false)">MFU measures the temperature of the cooling liquid inside the datacenter.</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, false)">MFU counts the number of human engineers maintaining the cluster.</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <!-- Level 7 Certificate & Fellow Badge -->
            <div class="cert-card">
                <div class="cert-badge-tag">&#127891; Principal Architect Certification</div>
                <h4>Earn Your Level 7 Principal LLM Silicon Architect Credential</h4>
                <p>Pass the Level 7 certification exam with at least 2 correct answers to unlock the CFS Distinguished Fellow medal and verified certificate.</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(7)">Claim Certificate &rarr;</button>
            </div>

                <!-- Mastery Medal Box -->
                <div style="text-align:center;margin:28px 0;">
                    <a href="/request-assessment/" class="cta-header-btn" style="display:inline-block;">Schedule Executive Architectural Diligence &rarr;</a>
                </div>

                <div class="mastery-badge-box" id="badge-pro">
                    <div class="badge-icon">&#127942;</div>
                    <div class="badge-title">Distinguished Fellow of CFS LLM</div>
                    <div class="badge-sub">Exceptional mastery! You have completed the entire CFS Large Language Models curriculum from Level 1 to Level 7!</div>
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
        <a href="/ai.php">AI</a> &bull;
        <a href="/llm.php" style="color:#76b900;font-weight:750;">LLM</a> &bull;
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

    window.scrollTo({ top: 380, behavior: 'smooth' });
    renderMath();
}

// -------------------------------------------------------------
// Interactive Lab 1: Next-Word Predictor & Tokenizer (Elementary)
// -------------------------------------------------------------
function updateElemLab() {
    const words = parseInt(document.getElementById('elemWordsSlider').value, 10);
    const vocab = parseInt(document.getElementById('elemVocabSlider').value, 10);
    const tempRaw = parseInt(document.getElementById('elemTempSlider').value, 10);
    const temp = tempRaw / 100.0;
    const memType = document.getElementById('elemMemSelect').value;

    document.getElementById('elemWordsVal').innerText = words + ' Words';
    document.getElementById('elemVocabVal').innerText = vocab.toLocaleString() + ' Tokens';
    document.getElementById('elemTempVal').innerText = temp.toFixed(2) + (temp < 0.4 ? ' (Predictable)' : temp < 0.9 ? ' (Balanced)' : ' (Wild/Creative)');

    // Tokens calculation (avg ~1.33 tokens per word)
    const tokens = Math.round(words * 1.333);
    document.getElementById('elemTokens').innerText = tokens + ' Tokens';

    // Confidence
    let baseConf = 92.0 - (temp * 18.0) - (vocab / 100000.0 * 6.0);
    baseConf = Math.max(25.0, Math.min(99.0, baseConf));
    document.getElementById('elemConfidence').innerText = baseConf.toFixed(1) + ' %';

    // Speed based on memory
    let speed = 65;
    if (memType === 'hdd') speed = 0.5;
    else if (memType === 'ddr4') speed = 12;
    else if (memType === 'hbm3') speed = 75;
    document.getElementById('elemSpeed').innerText = speed + ' tok/s';

    document.getElementById('elemRatio').innerText = (tokens / words).toFixed(2) + ' tok/word';

    // Prediction message
    const predEl = document.getElementById('elemPrediction');
    if (temp < 0.4) {
        predEl.innerHTML = '&#128274; &quot;...mat with absolute certainty.&quot; (Greedy Argmax)';
    } else if (temp < 0.9) {
        predEl.innerHTML = '&#127881; &quot;...adventure across the stars!&quot; (Natural storytelling)';
    } else {
        predEl.innerHTML = '&#129505; &quot;...flying purple pancake of dreams!&quot; (High entropy / Creative)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 2: Vector Embedding & Softmax (Level 2)
// -------------------------------------------------------------
function updateMidLab() {
    const dim = parseInt(document.getElementById('midDimSlider').value, 10);
    const angle = parseInt(document.getElementById('midAngleSlider').value, 10);
    const temp = parseInt(document.getElementById('midTempSlider').value, 10) / 100.0;
    const pair = document.getElementById('midPairSelect').value;

    document.getElementById('midDimVal').innerText = dim.toLocaleString() + ' Dimensions';
    document.getElementById('midAngleVal').innerText = angle + '° (' + (angle < 30 ? 'Close Semantic Relation' : angle < 60 ? 'Moderate Relation' : 'Distant/Unrelated') + ')';
    document.getElementById('midTempVal').innerText = temp.toFixed(2);

    // Cosine similarity = cos(angle in radians)
    const rad = (angle * Math.PI) / 180.0;
    const cosine = Math.cos(rad);
    document.getElementById('midCosine').innerText = cosine.toFixed(3);

    // Softmax top prob
    const logitTop = 10.0 * cosine;
    const logitRunner = 10.0 * cosine * 0.4;
    const expTop = Math.exp(logitTop / temp);
    const expRun = Math.exp(logitRunner / temp);
    const topProb = (expTop / (expTop + expRun + 0.05)) * 100.0;
    document.getElementById('midTopProb').innerText = Math.min(99.9, Math.max(15.0, topProb)).toFixed(1) + ' %';

    // Shannon entropy
    const p = Math.min(0.999, Math.max(0.001, topProb / 100.0));
    const entropy = -(p * Math.log2(p) + (1.0 - p) * Math.log2(1.0 - p));
    document.getElementById('midEntropy').innerText = entropy.toFixed(2) + ' bits';

    // Vector memory (dim * 2 bytes for FP16)
    const memBytes = dim * 2;
    document.getElementById('midMem').innerText = (memBytes / 1024.0).toFixed(2) + ' KB';

    // Regime
    const regEl = document.getElementById('midRegime');
    if (temp < 0.3) {
        regEl.innerText = 'GREEDY DETERMINISTIC REGIME (Near-zero entropy; code/math optimal)';
    } else if (temp < 1.0) {
        regEl.innerText = 'BALANCED DYNAMIC SAMPLING (Ideal for human conversation & reasoning)';
    } else {
        regEl.innerText = 'HIGH-ENTROPY DIVERGENT REGIME (Elevated risk of hallucination)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 3: Transformer FLOPs & Scaling (Level 3)
// -------------------------------------------------------------
function updateHighLab() {
    const S = parseInt(document.getElementById('highSeqSlider').value, 10);
    const d = parseInt(document.getElementById('highDimSlider').value, 10);
    const h = parseInt(document.getElementById('highHeadsSlider').value, 10);
    const mlpType = document.getElementById('highMlpSelect').value;

    const dk = Math.round(d / h);
    document.getElementById('highSeqVal').innerText = S.toLocaleString() + ' Tokens';
    document.getElementById('highDimVal').innerText = d.toLocaleString() + ' (dk = ' + dk + ')';
    document.getElementById('highHeadsVal').innerText = h + ' Heads';

    // MLP expansion: SwiGLU uses 3 matrices with 2.67x expansion, Standard uses 2 matrices with 4.0x expansion
    const mlpExp = mlpType === 'swiglu' ? 2.67 : 4.0;
    const dMlp = Math.round(d * mlpExp);

    // Attention compute per token per layer: QKV projections (6 * d^2) + Attn matrix (2 * S * d) + Output proj (2 * d^2)
    const attnFlops = (8 * d * d) + (2 * S * d);
    // MLP compute per token per layer: SwiGLU is (6 * d * dMlp), Standard is (4 * d * dMlp)
    const mlpFlops = mlpType === 'swiglu' ? (6 * d * dMlp) : (4 * d * dMlp);
    const totalFlops = (attnFlops + mlpFlops) / 1e12; // in TFLOPs

    document.getElementById('highFlops').innerText = totalFlops.toFixed(3) + ' TFLOPs';

    // Attention matrix memory: S^2 * h * 2 bytes (FP16)
    const attnBytes = (S * S * h * 2) / (1024 * 1024 * 1024);
    document.getElementById('highAttnMem').innerText = attnBytes.toFixed(2) + ' GB';

    // Layer parameters
    const attnParams = (4 * d * d);
    const mlpParams = mlpType === 'swiglu' ? (3 * d * dMlp) : (2 * d * dMlp);
    const totalParamsM = (attnParams + mlpParams) / 1e6;
    document.getElementById('highParams').innerText = totalParamsM.toFixed(1) + ' M';

    // Ratio
    const totalComp = attnFlops + mlpFlops;
    const attnPct = (attnFlops / totalComp * 100.0).toFixed(1);
    const mlpPct = (100.0 - attnPct).toFixed(1);
    document.getElementById('highRatio').innerText = attnPct + '% Attn / ' + mlpPct + '% MLP';

    // Bottleneck
    const botEl = document.getElementById('highBottleneck');
    if (attnBytes > 8.0) {
        botEl.innerHTML = '&#9888;&#65039; ATTENTION MEMORY CRITICAL (S=' + S.toLocaleString() + ': Attention matrix exceeds 8GB per layer; requires FlashAttention!)';
    } else if (S >= 16384) {
        botEl.innerHTML = '&#9889; LONG CONTEXT QUADRATIC REGIME (Attention compute scaling aggressively with S^2)';
    } else {
        botEl.innerHTML = '&#9889; BALANCED (S &le; 4K: MLP dominates compute; Attention memory within limits)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 4: KV Cache & Roofline Sizer (College)
// -------------------------------------------------------------
function updateColLab() {
    const b = parseInt(document.getElementById('colBatchSlider').value, 10);
    const S = parseInt(document.getElementById('colSeqSlider').value, 10);
    const arch = document.getElementById('colArchSelect').value;
    const prec = document.getElementById('colPrecSelect').value;

    document.getElementById('colBatchVal').innerText = b + ' Concurrent Users';
    document.getElementById('colSeqVal').innerText = S.toLocaleString() + ' Tokens';

    // Model: 70B architecture (80 layers, 64 heads, dk=128)
    const layers = 80;
    const qHeads = 64;
    const dk = 128;
    let kvHeads = 64;
    if (arch === 'gqa') kvHeads = 8;
    else if (arch === 'mqa') kvHeads = 1;

    let bytesPerElem = 2.0;
    if (prec === 'fp8') bytesPerElem = 1.0;
    else if (prec === 'int4') bytesPerElem = 0.5;

    // Total KV Cache Memory = 2 * layers * kvHeads * dk * S * b * bytesPerElem
    const kvBytes = 2 * layers * kvHeads * dk * S * b * bytesPerElem;
    const kvGb = kvBytes / (1024 * 1024 * 1024);
    document.getElementById('colKvVram').innerText = kvGb.toFixed(1) + ' GB';

    // Decode throughput on H100 (3.35 TB/s HBM bandwidth)
    // Model weight streaming = 70B * 2 bytes = 140 GB per token (or 70 GB in FP8)
    const weightBytes = prec === 'fp16' ? (70e9 * 2) : (70e9 * 1);
    const hbmBw = 3350e9; // 3.35 TB/s
    // Decode latency per token = (weightBytes + (kvBytes / b)) / hbmBw
    const timePerStep = (weightBytes + (kvBytes / (b * 10))) / hbmBw;
    const tokensPerSec = Math.round(b / Math.max(0.015, timePerStep));
    document.getElementById('colTokensSec').innerText = tokensPerSec.toLocaleString() + ' tok/s';

    // Bandwidth saturation
    const activeBw = ((weightBytes + (kvBytes / 10)) / 0.035) / 1e12;
    const sat = Math.min(98.5, (activeBw / 3.35) * 100.0);
    document.getElementById('colBwSat').innerText = sat.toFixed(1) + ' % (H100 3.35 TB/s)';

    // Arithmetic intensity during decode
    const flopsPerToken = 70e9 * 2; // 2 FLOPs per param
    const bytesTransferred = weightBytes + (kvBytes / (b * S));
    const intensity = flopsPerToken / bytesTransferred;
    document.getElementById('colIntensity').innerText = intensity.toFixed(2) + ' FLOP/Byte';

    // Roofline status
    const roofEl = document.getElementById('colRoofline');
    if (kvGb > 65.0) {
        roofEl.innerHTML = '&#9888;&#65039; VRAM CAPACITY EXCEEDED (KV Cache > 65GB; requires multi-GPU sharding or INT4 KV)';
    } else if (arch === 'gqa') {
        roofEl.innerHTML = '&#9889; MEMORY BANDWIDTH BOUND (GQA enabled: 8x KV reduction preserves VRAM)';
    } else if (arch === 'mqa') {
        roofEl.innerHTML = '&#9889; MAXIMUM MEMORY COMPRESSION (MQA: 64x KV reduction, minimal memory pressure)';
    } else {
        roofEl.innerHTML = '&#9888;&#65039; MHA CAPACITY WARNING (Full MHA consumes substantial VRAM; batch size constrained)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 5: FlashAttention & Quantization (Master's)
// -------------------------------------------------------------
function updateMasLab() {
    const S = parseInt(document.getElementById('masSeqSlider').value, 10);
    const tile = parseInt(document.getElementById('masTileSlider').value, 10);
    const quant = document.getElementById('masQuantSelect').value;
    const page = document.getElementById('masPageSelect').value;

    document.getElementById('masSeqVal').innerText = S.toLocaleString() + ' Tokens';
    document.getElementById('masTileVal').innerText = tile + ' × ' + tile + ' Elements';

    // HBM IO reduction with FlashAttention tiling:
    // Standard attention does O(S^2) HBM transfers. FlashAttention does O(S * d).
    const reductionPct = Math.min(98.5, 80.0 + (S / 65536.0 * 18.0));
    document.getElementById('masIoRed').innerText = reductionPct.toFixed(1) + ' % vs Standard';

    // Model weight size
    let modelGb = 140.0;
    let pplDelta = '+0.00';
    if (quant === 'fp8') {
        modelGb = 70.0;
        pplDelta = '+0.03 (Imperceptible)';
    } else if (quant === 'awq_int4') {
        modelGb = 35.0;
        pplDelta = '+0.12 (High Quality)';
    }
    document.getElementById('masModelSize').innerText = modelGb.toFixed(1) + ' GB';
    document.getElementById('masPpl').innerText = pplDelta;

    // Memory utilization
    const util = page === 'paged' ? 96.4 : 34.2;
    document.getElementById('masMemUtil').innerText = util.toFixed(1) + ' %';

    // Status
    const statEl = document.getElementById('masStatus');
    if (page === 'static') {
        statEl.innerHTML = '&#9888;&#65039; SEVERE MEMORY FRAGMENTATION (Static pre-allocation wasting 65%+ VRAM)';
    } else if (quant === 'awq_int4') {
        statEl.innerHTML = '&#128640; HIGH-EFFICIENCY EDGE / DATA-CENTER HYBRID (INT4 AWQ: 70B model fits on 1x 48GB GPU)';
    } else {
        statEl.innerHTML = '&#9889; OPTIMAL HIGH-CONCURRENCY SERVING (PagedAttention + FP8 Tensor Cores on Hopper)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 6: Speculative & MoE Simulator (PhD)
// -------------------------------------------------------------
function updatePhdLab() {
    const gamma = parseInt(document.getElementById('phdLookaheadSlider').value, 10);
    const alpha = parseInt(document.getElementById('phdAlphaSlider').value, 10) / 100.0;
    const moe = document.getElementById('phdMoeSelect').value;
    const arch = document.getElementById('phdArchSelect').value;

    document.getElementById('phdLookaheadVal').innerText = gamma + ' Tokens';
    document.getElementById('phdAlphaVal').innerText = (alpha * 100.0).toFixed(1) + ' %';

    // Speculative decoding expected accepted tokens: E[tokens] = (1 - alpha^(gamma + 1)) / (1 - alpha)
    let expectedTokens = (1.0 - Math.pow(alpha, gamma + 1)) / (1.0 - alpha);
    document.getElementById('phdTokensCycle').innerText = expectedTokens.toFixed(2) + ' Tokens';

    // Wall clock speedup: expectedTokens / (1 + gamma * c), where c is draft/target latency ratio ~0.15
    const c = 0.15;
    const speedup = expectedTokens / (1.0 + gamma * c);
    document.getElementById('phdSpeedup').innerText = speedup.toFixed(2) + 'x Wall-Clock';

    // MoE active FLOPs
    let activePct = 27.6;
    let commDelay = 0.42;
    if (moe === '8_2') {
        activePct = 28.0;
        commDelay = 0.38;
    } else if (moe === '16_2') {
        activePct = 15.2;
        commDelay = 0.65;
    } else if (moe === '64_2') {
        activePct = 4.8;
        commDelay = 1.15;
    }
    document.getElementById('phdActiveFlops').innerText = activePct.toFixed(1) + ' % of Total';
    document.getElementById('phdCommDelay').innerText = commDelay.toFixed(2) + ' ms / Layer';

    // Architecture rating
    const statEl = document.getElementById('phdStatus');
    if (arch === 'mamba') {
        statEl.innerHTML = '&#129504; LINEAR SUB-QUADRATIC COMPLEXITY (Mamba SSM: zero KV cache memory scaling)';
    } else if (alpha >= 0.75) {
        statEl.innerHTML = '&#128640; HIGH-EFFICIENCY FRONTIER ACCELERATION (&alpha; &ge; 75%: Speculation highly productive)';
    } else {
        statEl.innerHTML = '&#9888;&#65039; SUB-OPTIMAL SPECULATION (&alpha; &lt; 60%: High rejection rate degrades speedup)';
    }
}

// -------------------------------------------------------------
// Interactive Lab 7: Hyperscale Superpod Sizer (Industry Pro)
// -------------------------------------------------------------
function updateProLab() {
    const N = parseInt(document.getElementById('proParamsSlider').value, 10);
    const gpus = parseInt(document.getElementById('proGpusSlider').value, 10);
    const tp = parseInt(document.getElementById('proTpSelect').value, 10);
    const pp = parseInt(document.getElementById('proPpSelect').value, 10);

    document.getElementById('proParamsVal').innerText = N + ' Billion Parameters';
    document.getElementById('proGpusVal').innerText = gpus.toLocaleString() + ' GPUs';

    // 1F1B bubble fraction: (PP - 1) / (m + PP - 1), where micro-batches m = 64
    const m = 64;
    const bubbleFraction = ((pp - 1) / (m + pp - 1)) * 100.0;
    document.getElementById('proBubble').innerText = bubbleFraction.toFixed(1) + ' %';

    // MFU estimation (55% baseline minus TP/PP collective and bubble overhead)
    let mfu = 56.5 - (bubbleFraction * 0.4) - (tp > 4 ? 2.5 : 0.0);
    mfu = Math.max(38.0, Math.min(62.0, mfu));
    document.getElementById('proMfu').innerText = mfu.toFixed(1) + ' %';

    // Training time for 15T tokens: Total FLOPs = 6 * N * 15e12
    // H100 peak FP8 = 1,979 TFLOPs. Effective per GPU = Peak * MFU
    const totalFlops = 6.0 * (N * 1e9) * 15e12;
    const effectiveFlopsPerGpu = 1979e12 * (mfu / 100.0);
    const clusterFlopsPerSec = effectiveFlopsPerGpu * gpus;
    const trainSeconds = totalFlops / clusterFlopsPerSec;
    const trainDays = trainSeconds / 86400.0;
    document.getElementById('proTrainTime').innerText = trainDays.toFixed(1) + ' Days';

    // Power: 1,200W per GPU server node (including cooling PUE ~ 1.25)
    const powerMw = (gpus * 1200.0 * 1.25) / 1e6;
    document.getElementById('proPower').innerText = powerMw.toFixed(2) + ' MW';

    // Topology
    const dp = Math.round(gpus / (tp * pp));
    document.getElementById('proTopology').innerText = `TP=${tp} NVLink • PP=${pp} 1F1B • DP=${dp} Rail-Optimized (${gpus} GPUs)`;
}

// -------------------------------------------------------------
// Quiz Verification Logic
// -------------------------------------------------------------
const quizExplanations = {
    elem1: {
        true: "Correct! LLMs generate text token by token using autoregressive next-token prediction, calculating statistical probability distributions across their vocabulary.",
        false: "LLMs do not look up static answers from spreadsheets; they predict the most natural next token dynamically based on prior context."
    },
    elem2: {
        true: "Correct! Tokens are the fundamental numeric pieces of words, sub-words, or characters that an AI tokenizer converts into numerical IDs.",
        false: "A token is a sub-word unit or character used by AI tokenizers to convert natural human text into machine-readable numbers."
    },
    elem3: {
        true: "Correct! Reading tens of billions of weights for every single generated token requires streaming gigabytes of data every fraction of a second, which demands High Bandwidth Memory (HBM).",
        false: "LLM decoding is bounded by memory bandwidth; HBM's wide 1024-bit interfaces and 3D stacking deliver the terabytes-per-second required for low-latency generation."
    },
    mid1: {
        true: "Correct! Cosine similarity calculates the cosine of the angle between two embedding vectors. Angles near 0° yield a cosine of ~1.0, signifying close semantic proximity.",
        false: "Cosine similarity measures semantic direction in vector space, not letter length or authorship."
    },
    mid2: {
        true: "Correct! Attention weights dynamically weight and aggregate representation vectors from all surrounding context tokens into the current token's representation.",
        false: "Attention does not delete words or spellcheck; it dynamically contextualizes tokens based on relevant surrounding words."
    },
    mid3: {
        true: "Correct! When temperature approaches zero, the softmax logits are scaled toward infinity, collapsing the distribution to a 100% probability for the top-ranked token (argmax).",
        false: "Low temperature produces deterministic, repetitive greedy selection, whereas high temperature increases randomness."
    },
    high1: {
        true: "Correct! Dividing by sqrt(d_k) stabilizes the variance of the dot products to 1.0, preventing softmax logits from blowing up and causing vanishing gradients.",
        false: "Scaling prevents softmax saturation and numerical underflow during backpropagation; it has nothing to do with integer rounding."
    },
    high2: {
        true: "Correct! RoPE rotates query and key vectors in 2D coordinate pairs by m*theta, making inner products strictly dependent on relative token distance (m - n).",
        false: "RoPE is a geometric relative positional encoding mechanism, not a dictionary compression or audio tool."
    },
    high3: {
        true: "Correct! Direct Preference Optimization (DPO) derives an exact analytical loss directly on the policy network, bypassing unstable reinforcement learning reward models.",
        false: "DPO still requires preference pairs (chosen vs rejected), but eliminates the complex PPO reward model training stage."
    },
    college1: {
        true: "Correct! During autoregressive decoding, batch size is small and tokens are emitted one at a time. The GPU must read all model parameters from HBM while doing only 2 FLOPs per parameter, yielding an arithmetic intensity of ~1-2 FLOP/Byte.",
        false: "Decode mode is memory-bandwidth bound because all weights must be transferred across the HBM bus for minimal arithmetic operations per token."
    },
    college2: {
        true: "Correct! In Grouped-Query Attention (GQA), 8 query heads share a single key-value head, reducing the number of stored KV tensors from 64 down to 8 (an 8x reduction).",
        false: "Dividing 64 heads by 8 groups reduces the KV cache memory footprint by exactly 8x."
    },
    college3: {
        true: "Correct! In prompt prefill, the GPU processes all prompt tokens simultaneously in a dense GEMM matrix-matrix multiplication, achieving arithmetic intensity >> 100 FLOP/Byte.",
        false: "Prefill processes prompts in parallel GEMM computations, saturating Tensor Cores and achieving compute-bound execution."
    },
    master1: {
        true: "Correct! FlashAttention tiles Q, K, and V into fast on-chip SRAM and applies the online softmax algorithm to maintain running normalization without materializing the S x S matrix in HBM.",
        false: "FlashAttention preserves full exact attention without pruning, using SRAM tiling and online softmax to reduce HBM transfers to O(S)."
    },
    master2: {
        true: "Correct! PagedAttention partitions the KV cache into fixed-size physical blocks mapped via a virtual Block Table, eliminating memory waste from pre-allocated contiguous buffers.",
        false: "PagedAttention resolves memory fragmentation in the KV cache, boosting concurrent serving batch capacity by 2x to 4x."
    },
    master3: {
        true: "Correct! Deep Transformer layers exhibit emergent activation outliers in a tiny percentage of channels. AWQ protects these high-magnitude channels from aggressive quantization to preserve perplexity.",
        false: "Protecting salient channels prevents catastrophic degradation in model reasoning and accuracy when quantizing weights to INT4."
    },
    phd1: {
        true: "Correct! The target model verifies all candidate tokens in one parallel forward pass, and modified rejection sampling guarantees the exact same output distribution as autoregressive target generation.",
        false: "Speculative decoding uses standard hardware and modified rejection sampling to guarantee mathematically identical output distributions."
    },
    phd2: {
        true: "Correct! The auxiliary load-balancing loss penalizes unbalanced routing distributions, preventing gating collapse onto a small subset of experts.",
        false: "Without auxiliary loss, routing networks quickly collapse to always choosing 1 or 2 dominant experts, wasting parameter capacity."
    },
    phd3: {
        true: "Correct! Selective state spaces (like Mamba) maintain a compact recurrent state vector h_t in fast SRAM, updating it sequentially without storing an expanding KV cache.",
        false: "Mamba replaces the quadratic attention matrix with a hardware-aware selective state space scan, eliminating KV cache memory growth."
    },
    pro1: {
        true: "Correct! Megatron Tensor Parallelism splits weights within each layer, requiring All-Gather and All-Reduce collectives on every single layer. Only high-speed NVLink (900-1800 GB/s) has sufficient bandwidth.",
        false: "Inter-node networks lack the ultra-low latency and multi-terabyte bandwidth needed for layer-by-layer tensor parallel collective synchronization."
    },
    pro2: {
        true: "Correct! In 1F1B scheduling across p pipeline stages and m micro-batches, the idle bubble fraction is exactly (p - 1) / (m + p - 1).",
        false: "The pipeline bubble overhead decreases as the number of micro-batches m increases relative to pipeline depth p, following (p - 1) / (m + p - 1)."
    },
    pro3: {
        true: "Correct! Model FLOPs Utilization (MFU) measures true algorithmic throughput based on 6ND FLOPs per token, ignoring redundant recomputations (like activation checkpointing) that artificially inflate HFU.",
        false: "HFU counts all instructions executed by ALUs, including redundant recomputations. MFU measures true productive throughput toward model training."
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
    "1": { "title": "Junior LLM Storyteller", "sub": "Level 1 Certificate", "desc": "Has demonstrated foundational understanding of tokenization, next-word autoregressive prediction, and foundation model memory requirements." },
    "2": { "title": "LLM Vector Explorer", "sub": "Level 2 Certificate", "desc": "Has mastered high-dimensional vector embeddings, cosine distance metrics, self-attention context blending, and Softmax temperature regimes." },
    "3": { "title": "Transformer Architecture Specialist", "sub": "Level 3 Certificate", "desc": "Has demonstrated mastery of scaled dot-product attention mechanics, RoPE rotational geometry, SwiGLU gating, and DPO alignment theory." },
    "4": { "title": "LLM Memory Systems Engineer", "sub": "Level 4 Certificate", "desc": "Has demonstrated professional proficiency in Roofline arithmetic intensity modeling, KV cache capacity engineering, and Grouped-Query Attention (GQA) optimization." },
    "5": { "title": "High-Throughput LLM Systems Architect", "sub": "Level 5 Certificate", "desc": "Has mastered FlashAttention SRAM tiling algorithms, PagedAttention memory virtualization, and advanced AWQ/GPTQ post-training quantization." },
    "6": { "title": "Principal Research Scientist", "sub": "Level 6 Certificate", "desc": "Has demonstrated mastery in speculative decoding mathematical guarantees, sparse Mixture-of-Experts routing dynamics, and sub-quadratic selective state space modeling." },
    "7": { "title": "Principal LLM Silicon Architect", "sub": "Level 7 Certificate", "desc": "Has attained elite mastery in 3D parallelism topology design, rail-optimized collective networking, Chinchilla scaling economics, and hyperscale cluster MFU optimization." }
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
    var hash = 'CFS-LLM-L' + lvl + '-';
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LLM-L1-00000000-VERIFIED</div>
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
