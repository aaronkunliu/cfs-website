<?php
// From Sands to Silicon
// Standalone masterclasses from Level 1 to Level 7, up to Principal Semiconductor Materials Scientists.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>From Sands to Silicon | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="From Sands to Silicon: comprehensive masterclasses & interactive physics labs from Level 1 to Level 7 and principal substrate material scientists. Quartzite mining, carbon arc reduction, Siemens process (11N purity), Czochralski monocrystalline ingot pulling, diamond wire slicing, CMP nanoscale planarization, Voronkov point defects, and global 300mm megafab supply chains.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/sandstosilicon.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="From Sands to Silicon | CFS Masterclasses">
    <meta property="og:description" content="The raw physical journey from quartz sand to 300mm electronic-grade monocrystalline wafers: CZ crystal pulling, diamond wire sawing, CMP planarization, and Voronkov defect dynamics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/sandstosilicon.php">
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
            <path d="M5 22h14"></path>
            <path d="M5 2h14"></path>
            <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"></path>
            <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"></path>
        </svg>
        <span>CFS Sands to Silicon Univ</span>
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
        <a href="/sandstosilicon.php" style="color:#76b900;font-weight:700;">Sands to Silicon Univ</a>
        <a href="/" style="margin-left: 8px; color: #f2f2f2;">&larr; Home</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#9203; From Raw Quartzite to 300mm Monocrystalline Electronic-Grade Silicon</div>
    <h1><span>From Sands to Silicon</span></h1>
    <p>The definitive masterclass curriculum exploring the physical journey of semiconductor substrates. Master carbon arc furnace reduction, the Siemens trichlorosilane distillation (11N purity), Czochralski monocrystalline crystal pulling, diamond wire sawing, CMP sub-angstrom planarization, Voronkov defect dynamics, and global wafer supply chain economics.</p>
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
                <h2>Level 1: From Beach Sand to Magic Glass</h2>
                <div class="subtitle">Level 1 &bull; Quartz, Fiery Furnaces & The Flattest Mirror</div>
            </div>
        </div>
    </div>

    <!-- Module 1.1 -->
    <div class="module-card">
        <span class="module-badge">Module 1.1</span>
        <h3>The Secret Hidden in Sand &mdash; Silicon Dioxide ($SiO_2$)</h3>
        <p>If you walk along a sunny beach and pick up a handful of glittering sand, you are holding the raw building blocks of every smartphone, supercomputer, and video game console on Earth! Beach sand and white quartz stones are made of a chemical compound called <strong>Silicon Dioxide ($SiO_2$)</strong> &mdash; one silicon atom locked tightly to two oxygen atoms.</p>
        <p>Oxygen is great for breathing, but in a microchip, oxygen blocks electricity from flowing. To build a microchip, our first job is an epic treasure hunt: we must free the shiny silicon atoms from the oxygen atoms!</p>
        <div class="callout">
            <div class="callout-icon">&#9968;</div>
            <div class="callout-text"><strong>Earth's Abundant Secret:</strong> Silicon is the second most abundant element in the Earth's crust (over 28% by weight!). Only oxygen is more common. Almost all rocks and mountains contain silicon!</div>
        </div>
    </div>

    <!-- Module 1.2 -->
    <div class="module-card">
        <span class="module-badge">Module 1.2</span>
        <h3>Fiery Furnaces &mdash; Melting Rocks into Shiny Metal</h3>
        <p>How do we separate silicon from oxygen? We use a giant industrial monster called an <strong>Submerged Electric Arc Furnace</strong>. Engineers dump pure quartzite pebbles and carbon (charcoal and woodchips) into a fiery cauldron heated to over <strong>$1,900^\circ\text{C}$ ($3,450^\circ\text{F}$)</strong> &mdash; hot enough to melt solid granite!</p>
        <p>In this extreme heat, the carbon steals the oxygen atoms away, bubbling out as carbon monoxide gas ($CO$) and leaving behind molten, glowing silver silicon liquid:</p>
        <div class="formula-box">
            <div class="formula-desc">Carbon Arc Smelting Chemical Equation</div>
            $$SiO_2 \,\, (\text{Quartz Rock}) + 2C \,\, (\text{Carbon}) \xrightarrow{1900^\circ\text{C}} Si \,\, (\text{Molten Crude Silicon}) + 2CO \uparrow \,\, (\text{Gas})$$
        </div>
    </div>

    <!-- Module 1.3 -->
    <div class="module-card">
        <span class="module-badge">Module 1.3</span>
        <h3>The Mirror Wafer &mdash; The Flattest Object on Earth</h3>
        <p>Once the silicon cools, it is refined and sliced into giant round circular discs called <strong>Silicon Wafers</strong>. A finished 300mm wafer looks like a flawless silver mirror. It is so extraordinarily flat that if a silicon wafer were expanded to the size of the entire United States, the tallest bump on its surface would be less than <strong>half an inch high</strong>!</p>
    </div>

    <!-- Interactive Lab 1 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128293; Lab 1: Quartzite Rock to Molten Silicon Calculator</span>
            </div>
            <span class="lab-badge">Level 1 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Raw Quartzite Mass:</span> <span id="elemMassVal">250</span> kg</label>
                    <input type="range" id="elemMass" min="50" max="1000" step="50" value="250" oninput="updateElemLab()">
                </div>
                <div class="control-group">
                    <label><span>Furnace Operating Temp:</span> <span id="elemTempVal">1950</span> &deg;C</label>
                    <input type="range" id="elemTemp" min="1700" max="2200" step="50" value="1950" oninput="updateElemLab()">
                </div>
                <div class="control-group">
                    <label><span>Reducing Carbon Source:</span> <span id="elemCarbonVal">Purified Petroleum Coke</span></label>
                    <select id="elemCarbon" onchange="updateElemLab()">
                        <option value="wood">Raw Woodchips (Crude reduction)</option>
                        <option value="coke" selected>Purified Petroleum Coke (Standard)</option>
                        <option value="graphite">High-Purity Synthetic Graphite</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Crude Metallurgical Silicon Yield:</span>
                    <span class="metric-val" id="elemYield">116.5 kg Si</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Electric Energy Consumed:</span>
                    <span class="metric-val" id="elemEnergy">3,125 kWh</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Molten Slag Separation:</span>
                    <span class="metric-val" id="elemStatus">Liquid Silicon Tapped &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 1 -->
    <div class="quiz-card">
        <h3>&#129504; Level 1 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-elem1">
            <div class="quiz-q-text">1. What common natural mineral is the primary raw source of silicon for computer chips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem1', 0)">A) Quartz sand and quartzite rock (Silicon Dioxide $SiO_2$)</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 1)">B) Plastic water bottles</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 2)">C) Seawater salt crystals</button>
                <button class="quiz-option" onclick="checkQuiz('elem1', 3)">D) Tree bark</button>
            </div>
            <div class="quiz-explanation" id="exp-elem1">Correct! High-purity quartzite ($SiO_2$) is the foundational raw material mined to extract electronic-grade silicon.</div>
        </div>
        <div class="quiz-q" id="q-elem2">
            <div class="quiz-q-text">2. What role does carbon play when smelting quartz rock inside an electric arc furnace?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem2', 0)">A) It bonds with oxygen and removes it as carbon monoxide gas, freeing the pure silicon</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 1)">B) It turns the silicon pink</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 2)">C) It cools down the furnace</button>
                <button class="quiz-option" onclick="checkQuiz('elem2', 3)">D) It turns the rocks into diamonds</button>
            </div>
            <div class="quiz-explanation" id="exp-elem2">Correct! Carbon acts as a reducing agent: $SiO_2 + 2C \rightarrow Si + 2CO\uparrow$, stripping oxygen away from the silicon.</div>
        </div>
        <div class="quiz-q" id="q-elem3">
            <div class="quiz-q-text">3. How flat is a finished 300mm silicon semiconductor wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('elem3', 0)">A) So flat that scaled to the size of the USA, the tallest bump would be under half an inch</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 1)">B) As bumpy as an orange peel</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 2)">C) It is curved like a soup bowl</button>
                <button class="quiz-option" onclick="checkQuiz('elem3', 3)">D) It has deep mountain ridges</button>
            </div>
            <div class="quiz-explanation" id="exp-elem3">Correct! Chemical-mechanical polishing achieves atomic flatness across 300mm diameters, creating the flattest manufactured surfaces on Earth.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(2)">Continue to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-banner">
        <h4>Junior Silicon Alchemist Apprentice</h4>
        <p>Complete Level 1 modules and test your understanding of quartz reduction to claim your official CFS Junior Certificate.</p>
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
                <h2>Level 2: The Purification Journey: From 98% to 99.9999999%</h2>
                <div class="subtitle">Level 2 &bull; Siemens Process, Trichlorosilane & "Eleven Nines" (11N)</div>
            </div>
        </div>
    </div>

    <!-- Module 2.1 -->
    <div class="module-card">
        <span class="module-badge">Module 2.1</span>
        <h3>The Three Grades of Silicon &mdash; Metallurgical, Solar, and Electronic</h3>
        <p>Silicon that comes directly out of the electric arc furnace is called <strong>Metallurgical-Grade Silicon (MG-Si)</strong>. It is about <strong>$98\%$ to $99\%$ pure</strong>. That sounds high, but in a microchip, a $1\%$ impurity means there are <strong>one hundred trillion unwanted contaminant atoms</strong> (iron, aluminum, boron) per cubic centimeter! These stray atoms short-circuit microscopic transistors.</p>
        <p>Industry classifies silicon into three distinct purity tiers:</p>
        <ul>
            <li><strong>Metallurgical Grade (MG-Si):</strong> $98.5\%$ to $99\%$ pure. Used for making aluminum alloys and silicones.</li>
            <li><strong>Solar Grade (SoG-Si):</strong> $99.9999\%$ pure ("Six Nines" or 6N). Used for rooftop solar panels.</li>
            <li><strong>Electronic Grade (EG-Si):</strong> $99.9999999\%$ to $99.999999999\%$ pure ("Nine Nines" 9N to "Eleven Nines" 11N!). Required for microprocessors.</li>
        </ul>
    </div>

    <!-- Module 2.2 -->
    <div class="module-card">
        <span class="module-badge">Module 2.2</span>
        <h3>The Siemens Process &mdash; Distilling Silicon into a Gas</h3>
        <p>How do we turn dirty $98\%$ solid silicon into ultra-pure $11N$ silicon? We transform the solid into a clear liquid chemical called <strong>Trichlorosilane ($SiHCl_3$)</strong> by reacting it with anhydrous hydrogen chloride gas at $300^\circ\text{C}$:</p>
        <div class="formula-box">
            <div class="formula-desc">Trichlorosilane Hydrochlorination Reaction</div>
            $$Si \,\, (\text{Solid Crude}) + 3HCl \,\, (\text{Gas}) \xrightarrow{300^\circ\text{C}} SiHCl_3 \,\, (\text{Liquid Trichlorosilane}) + H_2 \uparrow$$
        </div>
        <p>Trichlorosilane boils at a convenient $31.8^\circ\text{C}$ ($89^\circ\text{F}$). By boiling and condensing it repeatedly in multi-story fractional distillation towers, all contaminant metals (which have much higher boiling points) drop out, leaving $SiHCl_3$ with under 1 part per billion impurities!</p>
    </div>

    <!-- Module 2.3 -->
    <div class="module-card">
        <span class="module-badge">Module 2.3</span>
        <h3>What Does "Eleven Nines" (11N) Mean? Counting Atoms</h3>
        <p>An electronic grade silicon wafer has a purity of <strong>$11N$ ($99.999999999\%$)</strong>. What does that mean in real life? It means that out of <strong>one hundred billion ($10^{11}$) silicon atoms</strong> in the crystal, there is only <strong>ONE single impurity atom</strong> allowed!</p>
        <p>That is the equivalent of finding one single grain of sand hidden inside an entire 50-meter Olympic swimming pool full of water!</p>
    </div>

    <!-- Interactive Lab 2 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#129514; Lab 2: Silicon Purity & Impurity Atom Counter</span>
            </div>
            <span class="lab-badge">Level 2 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Silicon Purity Level:</span> <span id="midGradeVal">11N Electronic Grade (99.999999999%)</span></label>
                    <select id="midGrade" onchange="updateMidLab()">
                        <option value="2">2N Metallurgical Grade (99%)</option>
                        <option value="6">6N Solar Grade (99.9999%)</option>
                        <option value="9">9N Semiconductor Grade (99.9999999%)</option>
                        <option value="11" selected>11N Electronic Grade (99.999999999%)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Distillation Passes in Siemens Column:</span> <span id="midPassVal">4</span> passes</label>
                    <input type="range" id="midPass" min="1" max="8" step="1" value="4" oninput="updateMidLab()">
                </div>
                <div class="control-group">
                    <label><span>Sample Volume:</span> <span id="midVolVal">1 Cubic Centimeter</span></label>
                    <select id="midVol" onchange="updateMidLab()">
                        <option value="1" selected>1 Cubic Centimeter (~5.0 x 10^22 atoms)</option>
                        <option value="10">10 Cubic Centimeters (~5.0 x 10^23 atoms)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Impurity Atoms per Billion Si:</span>
                    <span class="metric-val" id="midImpAtoms">0.01 Atoms / 10^9 Si</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Total Impurity Density:</span>
                    <span class="metric-val" id="midDensity">5.0 &times; 10^11 / cm&sup3;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Semiconductor Fab Eligibility:</span>
                    <span class="metric-val" id="midFabStatus">Approved for 2nm Megafabs &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 2 -->
    <div class="quiz-card">
        <h3>&#129504; Level 2 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mid1">
            <div class="quiz-q-text">1. Why can't Metallurgical-Grade Silicon (98% pure) be used directly to manufacture microprocessors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid1', 0)">A) Even a 1% contaminant level contains trillions of stray metal atoms that short-circuit nanoscale transistors</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 1)">B) It smells like sulfur</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 2)">C) It dissolves in water</button>
                <button class="quiz-option" onclick="checkQuiz('mid1', 3)">D) It is illegal to sell</button>
            </div>
            <div class="quiz-explanation" id="exp-mid1">Correct! Stray iron, aluminum, and copper atoms act as deep-level recombination centers, destroying transistor carrier mobility and leakage control.</div>
        </div>
        <div class="quiz-q" id="q-mid2">
            <div class="quiz-q-text">2. In the Siemens purification process, what volatile chemical liquid is distilled to eliminate metallic impurities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid2', 0)">A) Trichlorosilane ($SiHCl_3$)</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 1)">B) Sulfuric acid ($H_2SO_4$)</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 2)">C) Liquid nitrogen</button>
                <button class="quiz-option" onclick="checkQuiz('mid2', 3)">D) Ethanol</button>
            </div>
            <div class="quiz-explanation" id="exp-mid2">Correct! Trichlorosilane has a boiling point of $31.8^\circ\text{C}$, allowing precise fractional distillation separation from metal chlorides.</div>
        </div>
        <div class="quiz-q" id="q-mid3">
            <div class="quiz-q-text">3. What does an "Eleven Nines" (11N) purity rating indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mid3', 0)">A) $99.999999999\%$ purity (only 1 impurity atom per $10^{11}$ silicon atoms)</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 1)">B) The wafer weighs 11 pounds</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 2)">C) The wafer has 11 layers</button>
                <button class="quiz-option" onclick="checkQuiz('mid3', 3)">D) The factory is 11 years old</button>
            </div>
            <div class="quiz-explanation" id="exp-mid3">Correct! 11N denotes eleven consecutive nines ($99.999999999\%$), the highest purity specification of any manufactured material in human history.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(3)">Continue to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-banner">
        <h4>Certified Silicon Purification Specialist</h4>
        <p>Demonstrate your understanding of silicon purity grades, the Siemens distillation process, and 11N specifications.</p>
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
                <h2>Level 3: Czochralski Monocrystalline Crystal Pulling</h2>
                <div class="subtitle">Level 3 &bull; The CZ Method, Diamond-Cubic Lattices & Dopant Incorporation</div>
            </div>
        </div>
    </div>

    <!-- Module 3.1 -->
    <div class="module-card">
        <span class="module-badge">Module 3.1</span>
        <h3>Monocrystalline vs Polycrystalline &mdash; Atomic Perfections</h3>
        <p>Pure polysilicon chunks created by the Siemens process are polycrystalline: millions of microscopic crystal grains jammed together facing random directions. The boundaries between these grains (grain boundaries) trap electrons and scatter electrical currents, making high-speed computing impossible.</p>
        <p>Semiconductor manufacturing demands <strong>Monocrystalline Silicon</strong>: one continuous, unbroken atomic diamond-cubic crystal lattice where <strong>every single silicon atom aligns in lockstep over billions of unit cells</strong> without a single grain boundary!</p>
        <div class="formula-box">
            <div class="formula-desc">Silicon Diamond-Cubic Lattice Constant</div>
            $$a = 5.4307 \text{ \AA} \quad (0.543\,\text{nm}), \qquad \rho = 2.329\,\text{g/cm}^3$$
        </div>
    </div>

    <!-- Module 3.2 -->
    <div class="module-card">
        <span class="module-badge">Module 3.2</span>
        <h3>The Czochralski (CZ) Method &mdash; Pulling an Ingot</h3>
        <p>Invented by Polish scientist Jan Czochralski in 1916, the <strong>CZ Crystal Growth Method</strong> produces over $95\%$ of all semiconductor silicon:</p>
        <ol>
            <li><strong>Crucible Melting:</strong> Ultra-pure polysilicon chunks are melted inside a high-purity quartz crucible at $1,425^\circ\text{C}$ in an inert argon atmosphere.</li>
            <li><strong>Seed Dipping:</strong> A perfectly oriented monocrystalline seed crystal (usually $\langle 100 \rangle$ or $\langle 111 \rangle$) is lowered into the molten surface.</li>
            <li><strong>Dash Necking:</strong> The seed is pulled rapidly upward ($v_{\text{pull}} \approx 3\text{--}6\,\text{mm/min}$) to form a thin neck ($3\,\text{mm}$ diameter), which forces dislocation defects to propagate out of the crystal lattice.</li>
            <li><strong>Crown & Body Growth:</strong> The pulling rate and melt temperature are tuned to expand the crystal into a massive cylindrical boule weighing <strong>300 to 500 kilograms</strong> and measuring <strong>300mm (12 inches) in diameter</strong>!</li>
        </ol>
    </div>

    <!-- Module 3.3 -->
    <div class="module-card">
        <span class="module-badge">Module 3.3</span>
        <h3>Doping During the Melt &mdash; Adding Boron or Phosphorus</h3>
        <p>Pure intrinsic silicon has very few free electrical carriers at room temperature ($n_i \approx 1.5 \times 10^{10}\,\text{cm}^{-3}$). To turn it into an active semiconductor, engineers add microscopic quantities of dopant atoms into the molten crucible:</p>
        <ul>
            <li><strong>p-type Doping (Boron):</strong> Group III element providing hole carriers.</li>
            <li><strong>n-type Doping (Phosphorus or Arsenic):</strong> Group V element providing conduction electrons.</li>
            <li><strong>Segregation Coefficient ($k_0$):</strong> As the crystal freezes, dopant atoms partition between the solid and liquid according to $k_0 = C_s / C_l$. For boron, $k_0 \approx 0.8$; for phosphorus, $k_0 \approx 0.35$.</li>
        </ul>
        <div class="formula-box">
            <div class="formula-desc">Gulliver-Scheil Dopant Distribution Equation</div>
            $$C_s(g) = k_0 C_0 (1 - g)^{k_0 - 1} \qquad (g = \text{fraction of melt solidified})$$
        </div>
    </div>

    <!-- Interactive Lab 3 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#127793; Lab 3: Czochralski Crystal Pulling Rate & Diameter Sizer</span>
            </div>
            <span class="lab-badge">Level 3 Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Crystal Pulling Speed ($v_{\text{pull}}$):</span> <span id="highPullVal">1.2</span> mm/min</label>
                    <input type="range" id="highPull" min="0.4" max="2.5" step="0.1" value="1.2" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>Crucible Melt Temp:</span> <span id="highMeltVal">1425</span> &deg;C</label>
                    <input type="range" id="highMelt" min="1415" max="1445" step="1" value="1425" oninput="updateHighLab()">
                </div>
                <div class="control-group">
                    <label><span>Target Ingot Standard:</span> <span id="highTargetVal">300mm (12 Inch State-of-the-Art)</span></label>
                    <select id="highTarget" onchange="updateHighLab()">
                        <option value="200">200mm (8 Inch Legacy Automotive)</option>
                        <option value="300" selected>300mm (12 Inch State-of-the-Art)</option>
                        <option value="450">450mm (Experimental R&D)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Resulting Ingot Diameter:</span>
                    <span class="metric-val" id="highDiameter">300.2 mm</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Dislocation Defect Line Density:</span>
                    <span class="metric-val" id="highDefects">0 Defects / cm&sup2; (Dash Clean) &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Crystal Growth Regime:</span>
                    <span class="metric-val" id="highRegime">Stable Monocrystalline Ingot &#128081;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 3 -->
    <div class="quiz-card">
        <h3>&#129504; Level 3 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-high1">
            <div class="quiz-q-text">1. Why must semiconductor wafers be monocrystalline rather than polycrystalline?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high1', 0)">A) Polycrystalline grain boundaries trap charge carriers and scatter currents, preventing uniform high-speed transistor switching</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 1)">B) Monocrystalline silicon is magnetic</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 2)">C) Polycrystalline silicon cannot be cut with a saw</button>
                <button class="quiz-option" onclick="checkQuiz('high1', 3)">D) Monocrystalline silicon is transparent</button>
            </div>
            <div class="quiz-explanation" id="exp-high1">Correct! Grain boundaries introduce high defect densities, irregular barrier potentials, and severe carrier recombination.</div>
        </div>
        <div class="quiz-q" id="q-high2">
            <div class="quiz-q-text">2. What critical initial step in the Czochralski process eliminates dislocation defects from the growing crystal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high2', 0)">A) Dash necking (pulling a thin 3mm neck at high speed to allow dislocations to exit at the surface)</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 1)">B) Dropping ice cubes into the melt</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 2)">C) Shaking the furnace violently</button>
                <button class="quiz-option" onclick="checkQuiz('high2', 3)">D) Adding iron dust</button>
            </div>
            <div class="quiz-explanation" id="exp-high2">Correct! The Dash necking technique invented by William Dash forces dislocation lines to propagate out to the crystal boundary, resulting in a dislocation-free crystal.</div>
        </div>
        <div class="quiz-q" id="q-high3">
            <div class="quiz-q-text">3. What equation describes how dopant concentrations change along the length of an ingot due to segregation between solid and liquid silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('high3', 0)">A) The Scheil-Gulliver equation ($C_s = k_0 C_0 (1-g)^{k_0-1}$)</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 1)">B) Newton's second law</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 2)">C) Ohm's Law</button>
                <button class="quiz-option" onclick="checkQuiz('high3', 3)">D) The Doppler formula</button>
            </div>
            <div class="quiz-explanation" id="exp-high3">Correct! The Scheil-Gulliver equation models solute redistribution during fractional solidification based on the segregation coefficient $k_0$.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(4)">Continue to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-banner">
        <h4>Advanced Monocrystalline Ingot Growth Specialist</h4>
        <p>Demonstrate mastery of the Czochralski growth method, Dash necking physics, and dopant segregation.</p>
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
                <h2>Level 4: Ingot Slicing, Wire Sawing & Kerf Loss</h2>
                <div class="subtitle">College Undergraduate (BS) &bull; Diamond Wire Sawing, Kerf Economics & Edge Rounding</div>
            </div>
        </div>
    </div>

    <!-- Module 4.1 -->
    <div class="module-card">
        <span class="module-badge">Module 4.1</span>
        <h3>Diamond Wire Sawing Physics vs Slurry Saws</h3>
        <p>A finished Czochralski silicon ingot is a massive solid cylinder of stone: 2 meters long, 300mm wide, and weighing over 300 kilograms. To turn it into wafers, it must be sliced into thin discs with micron precision.</p>
        <p>Historically, industry used loose slurry wire saws (steel wire feeding an abrasive liquid slurry of silicon carbide and oil). Modern foundries have universally transitioned to <strong>Fixed Diamond Wire Saws (DWS)</strong>:</p>
        <ul>
            <li><strong>Electroplated Diamond Core:</strong> Ultra-high tensile steel core wire ($\varnothing 60\text{ to }80\,\mu\text{m}$) electroplated with microscopic industrial diamond grains ($8\text{ to }12\,\mu\text{m}$).</li>
            <li><strong>High-Speed Reciprocation:</strong> The wire web moves across the ingot at <strong>$30\text{ to }40\,\text{meters/second}$</strong> while a cool water-based coolant flushes the kerf.</li>
            <li><strong>Throughput:</strong> Slices an entire 300-kilogram ingot into <strong>1,000+ wafers simultaneously</strong> in under 2 hours!</li>
        </ul>
    </div>

    <!-- Module 4.2 -->
    <div class="module-card">
        <span class="module-badge">Module 4.2</span>
        <h3>Kerf Loss & Wafer Thickness Uniformity</h3>
        <p>When a saw blade cuts wood, sawdust is created. When a diamond wire saw cuts silicon, a portion of the ultra-pure electronic-grade crystal is ground away into worthless silicon dust called <strong>Kerf Loss</strong>.</p>
        <p>For every wafer sliced, the total silicon consumed equals the wafer thickness plus the kerf loss:</p>
        <div class="formula-box">
            <div class="formula-desc">Wafer Slicing Pitch Equation</div>
            $$\text{Pitch} = t_{\text{wafer}} + t_{\text{kerf}}, \qquad \text{Yield} = \frac{L_{\text{ingot}}}{t_{\text{wafer}} + t_{\text{kerf}}}$$
        </div>
        <p>Standard 300mm wafers are sliced to a thickness of $t_{\text{wafer}} = 775\,\mu\text{m} \pm 10\,\mu\text{m}$. Sashing wire diameter from $120\,\mu\text{m}$ down to $70\,\mu\text{m}$ saves hundreds of millions of dollars annually in recovered silicon substrates!</p>
    </div>

    <!-- Module 4.3 -->
    <div class="module-card">
        <span class="module-badge">Module 4.3</span>
        <h3>Edge Profiling, Notch Orientation & Surface Laser Marking</h3>
        <p>Freshly sliced wafers have razor-sharp, jagged $90^\circ$ perimeter edges. In high-speed automated robotic fab tracks, sharp edges chip, generating silicon particle contamination that destroys IC yields.</p>
        <p>Wafers pass through <strong>Edge Profiling & Beveling</strong>:</p>
        <ul>
            <li><strong>Edge Rounding:</strong> Diamond grinding wheels profile the perimeter into a smooth bullet-nose bevel.</li>
            <li><strong>Orientation Notch:</strong> 300mm wafers feature a standardized $1\,\text{mm}$ deep notch on the perimeter indicating crystal orientation ($\langle 110 \rangle$ cleavage plane).</li>
            <li><strong>Laser Soft-Marking:</strong> An alphanumeric barcode is laser-annealed on the wafer margin for lifelong fab genealogy tracking.</li>
        </ul>
    </div>

    <!-- Interactive Lab 4 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#9881; Lab 4: Diamond Wire Saw Slicing & Kerf Loss Optimizer</span>
            </div>
            <span class="lab-badge">College BS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Ingot Length:</span> <span id="colLengthVal">150</span> cm</label>
                    <input type="range" id="colLength" min="50" max="250" step="10" value="150" oninput="updateColLab()">
                </div>
                <div class="control-group">
                    <label><span>Diamond Wire Core Diameter:</span> <span id="colWireVal">70</span> &mu;m</label>
                    <input type="range" id="colWire" min="50" max="130" step="10" value="70" oninput="updateColLab()">
                </div>
                <div class="control-group">
                    <label><span>Target Wafer Thickness ($t_{\text{wafer}}$):</span> <span id="colThickVal">775 &mu;m (SEMI Standard)</span></label>
                    <select id="colThick" onchange="updateColLab()">
                        <option value="725">725 &mu;m (Ultra-Thin Specialty)</option>
                        <option value="775" selected>775 &mu;m (Standard 300mm SEMI M1)</option>
                        <option value="825">825 &mu;m (Heavy Mechanical Substrate)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Kerf Loss Waste per Cut:</span>
                    <span class="metric-val" id="colKerf">85 &mu;m (9.9%)</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Total Yieldable 300mm Wafers:</span>
                    <span class="metric-val" id="colWafers">1,744 Wafers</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Silicon Material Efficiency:</span>
                    <span class="metric-val" id="colEfficiency">90.1% Substrate Utilization &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 4 -->
    <div class="quiz-card">
        <h3>&#129504; Level 4 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-col1">
            <div class="quiz-q-text">1. What is "Kerf Loss" in semiconductor wafer manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col1', 0)">A) The volume of ultra-pure silicon ground away into dust during wire saw slicing</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 1)">B) Electrical leakage in the wafer</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 2)">C) The weight of the protective shipping cassette</button>
                <button class="quiz-option" onclick="checkQuiz('col1', 3)">D) The evaporation of water during cleaning</button>
            </div>
            <div class="quiz-explanation" id="exp-col1">Correct! Kerf loss is the thickness of silicon consumed by the abrasive diamond wire during each cut, representing material waste.</div>
        </div>
        <div class="quiz-q" id="q-col2">
            <div class="quiz-q-text">2. What is the standard nominal thickness of a prime 300mm (12-inch) silicon wafer under SEMI standards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col2', 0)">A) $775\,\mu\text{m} \pm 10\,\mu\text{m}$</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 1)">B) $2\,\text{millimeters}$</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 2)">C) $50\,\mu\text{m}$</button>
                <button class="quiz-option" onclick="checkQuiz('col2', 3)">D) $1\,\text{inch}$</button>
            </div>
            <div class="quiz-explanation" id="exp-col2">Correct! SEMI M1 standard specifies $775\,\mu\text{m}$ nominal thickness for 300mm diameter substrates to ensure mechanical rigidity during high-temperature thermal processing.</div>
        </div>
        <div class="quiz-q" id="q-col3">
            <div class="quiz-q-text">3. Why must the sharp $90^\circ$ perimeter edges of sliced wafers undergo edge rounding and beveling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('col3', 0)">A) Sharp edges chip easily during robotic handling, releasing silicon flakes that cause catastrophic defect density</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 1)">B) To make them fit in round boxes</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 2)">C) To change the color of the wafer</button>
                <button class="quiz-option" onclick="checkQuiz('col3', 3)">D) To increase electrical resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-col3">Correct! Edge rounding prevents micro-fracturing and particle shedding during automated vacuum chuck handling in cleanrooms.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(5)">Continue to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-banner">
        <h4>Substrate Manufacturing</h4>
        <p>Officially certified by ChipFoundryServices for demonstrated proficiency in diamond wire sawing, kerf optimization, and edge beveling.</p>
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
                <h2>Level 5: Chemical-Mechanical Polishing (CMP) & Nanoscale Planarization</h2>
                <div class="subtitle">Master's Graduate (MS) &bull; Preston's Law, Slurry Nanoparticles & Sub-Angstrom Roughness</div>
            </div>
        </div>
    </div>

    <!-- Module 5.1 -->
    <div class="module-card">
        <span class="module-badge">Module 5.1</span>
        <h3>Chemical Mechanical Planarization (CMP) Physics & Preston's Law</h3>
        <p>Even after diamond wire sawing and grinding, the wafer surface exhibits sub-micron microscopic saw marks, subsurface microcracks, and lattice damage. Photolithography at 3nm technology nodes uses Extreme Ultraviolet (EUV) light with a depth of focus (DoF) under $50\,\text{nm}$. If the wafer has surface height variations greater than $5\,\text{nm}$, the lithography image blurs!</p>
        <p>To achieve absolute atomic planarity, wafers undergo <strong>Chemical-Mechanical Polishing (CMP)</strong>. The Material Removal Rate (MRR) is governed by <strong>Preston's Empirical Law</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Preston's Removal Rate Equation</div>
            $$\text{MRR} = \frac{dh}{dt} = k_p \cdot P \cdot V$$
        </div>
        <p>Where $P$ is the downward mechanical pressure (PSI), $V$ is the relative linear velocity between the rotating polishing pad and the wafer carrier (m/s), and $k_p$ is Preston's constant depending on chemical slurry activity and pad condition.</p>
    </div>

    <!-- Module 5.2 -->
    <div class="module-card">
        <span class="module-badge">Module 5.2</span>
        <h3>Slurry Chemistry & Synergistic Tribo-Chemical Etching</h3>
        <p>CMP is not simple mechanical sanding &mdash; it is a delicate balance of simultaneous chemical oxidation and mechanical abrasion:</p>
        <ul>
            <li><strong>Alkaline Chemical Passivation:</strong> An alkaline slurry ($\text{pH } 10\text{--}11$) containing potassium hydroxide ($KOH$) or ammonia oxidizes the top surface of silicon into a soft hydrated silica passivation film ($\text{Si(OH)}_4$).</li>
            <li><strong>Nanoparticle Abrasives:</strong> Millions of spherical colloidal silica ($\text{SiO}_2$) nanoparticles ($\varnothing 20\text{ to }50\,\text{nm}$) suspended in the liquid rub away only the high peaks of the softened surface film.</li>
            <li><strong>Valley Protection:</strong> The low valleys are protected by stagnant boundary layer fluid, allowing the peaks to erode until the wafer is atomically flat!</li>
        </ul>
    </div>

    <!-- Module 5.3 -->
    <div class="module-card">
        <span class="module-badge">Module 5.3</span>
        <h3>Sub-Angstrom Surface Roughness & Total Thickness Variation</h3>
        <p>Post-CMP wafer quality is validated across two critical metrology criteria:</p>
        <ol>
            <li><strong>Surface Roughness ($R_a$):</strong> Measured via Atomic Force Microscopy (AFM). Prime semiconductor wafers demand <strong>$R_a < 0.1\,\text{nm}$ ($< 1 \text{ \AA}$)</strong> &mdash; atomic step terrace planarity!</li>
            <li><strong>Total Thickness Variation (TTV):</strong> The absolute thickness difference between the thickest and thinnest points across the entire 300mm disc: $\text{TTV} < 0.5\,\mu\text{m}$.</li>
        </ol>
    </div>

    <!-- Interactive Lab 5 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128142; Lab 5: Preston's Law CMP Removal Rate & Planarization Sizer</span>
            </div>
            <span class="lab-badge">Master's MS Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Downforce Pressure ($P$):</span> <span id="masPressVal">3.5</span> PSI</label>
                    <input type="range" id="masPress" min="1.0" max="6.0" step="0.5" value="3.5" oninput="updateMasLab()">
                </div>
                <div class="control-group">
                    <label><span>Platen Relative Velocity ($V$):</span> <span id="masVelVal">1.8</span> m/s</label>
                    <input type="range" id="masVel" min="0.5" max="3.5" step="0.1" value="1.8" oninput="updateMasLab()">
                </div>
                <div class="control-group">
                    <label><span>Colloidal Slurry Chemistry:</span> <span id="masSlurryVal">High-Selectivity Alkaline Colloidal Silica</span></label>
                    <select id="masSlurry" onchange="updateMasLab()">
                        <option value="fumed">Fumed Silica ($k_p = 4.2 \times 10^{-14}$ m&sup2;/N)</option>
                        <option value="colloidal" selected>High-Selectivity Alkaline Colloidal ($k_p = 6.8 \times 10^{-14}$ m&sup2;/N)</option>
                        <option value="cerium">Ceria Nanoparticle Slurry ($k_p = 9.5 \times 10^{-14}$ m&sup2;/N)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Material Removal Rate (MRR):</span>
                    <span class="metric-val" id="masMrr">284 nm/min</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Post-CMP Surface Roughness ($R_a$):</span>
                    <span class="metric-val" id="masRoughness">0.07 nm (&lt; 1 &Aring;) &#129690;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">EUV Depth-of-Focus Compliance:</span>
                    <span class="metric-val" id="masStatus">Flawless Prime Substrate &#9989;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 5 -->
    <div class="quiz-card">
        <h3>&#129504; Level 5 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-mas1">
            <div class="quiz-q-text">1. What fundamental physical law governs the material removal rate in Chemical-Mechanical Polishing (CMP)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas1', 0)">A) Preston's Law ($\text{MRR} = k_p \cdot P \cdot V$)</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 1)">B) Moore's Law</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 2)">C) Hooke's Law of Elasticity</button>
                <button class="quiz-option" onclick="checkQuiz('mas1', 3)">D) Maxwell's 4th Equation</button>
            </div>
            <div class="quiz-explanation" id="exp-mas1">Correct! Preston's law states that removal rate is directly proportional to applied downward pressure $P$, relative velocity $V$, and Preston constant $k_p$.</div>
        </div>
        <div class="quiz-q" id="q-mas2">
            <div class="quiz-q-text">2. How does the slurry chemistry in CMP remove high surface peaks without damaging low valley areas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas2', 0)">A) The alkaline chemistry softens the top surface, while colloidal nanoparticles mechanically abrade the raised peaks</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 1)">B) The slurry melts the entire wafer uniformly</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 2)">C) Lasers evaporate the valleys</button>
                <button class="quiz-option" onclick="checkQuiz('mas2', 3)">D) Ultrasonic sound waves crack the peaks</button>
            </div>
            <div class="quiz-explanation" id="exp-mas2">Correct! CMP relies on synergistic mechanochemical action: alkaline oxidation softens surface asperities, which are selectively sheared away by colloidal abrasive particles.</div>
        </div>
        <div class="quiz-q" id="q-mas3">
            <div class="quiz-q-text">3. What surface roughness ($R_a$) specification is mandatory for prime 300mm wafers undergoing EUV photolithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mas3', 0)">A) Sub-angstrom roughness ($R_a &lt; 0.1\,\text{nm}$ or $&lt; 1\text{ \AA}$)</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 1)">B) $10\,\mu\text{m}$</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 2)">C) $1\,\text{millimeter}$</button>
                <button class="quiz-option" onclick="checkQuiz('mas3', 3)">D) Roughness does not matter</button>
            </div>
            <div class="quiz-explanation" id="exp-mas3">Correct! Sub-angstrom smoothness is required to remain within the ultra-tight depth of focus of EUV scanner lenses.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(6)">Continue to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-banner">
        <h4>Master of Science in Nanoscale Substrate Planarization</h4>
        <p>Recognized credential in Preston's tribological law, colloidal slurry engineering, and sub-angstrom CMP metrology.</p>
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
                <h2>Level 6: Point Defects, Voronkov Dynamics & Epitaxial Growth</h2>
                <div class="subtitle">Doctoral Research (PhD) &bull; Vacancies, Interstitials, Intrinsic Gettering & Epi-Wafers</div>
            </div>
        </div>
    </div>

    <!-- Module 6.1 -->
    <div class="module-card">
        <span class="module-badge">Module 6.1</span>
        <h3>Voronkov Criterion & Point Defect Dynamics</h3>
        <p>Even in a dislocation-free monocrystalline silicon ingot, thermodynamics forces the formation of microscopic point defects at high temperatures: empty lattice sites (<strong>Vacancies, $V$</strong>) and extra atoms shoved into lattice spaces (<strong>Self-Interstitials, $I$</strong>).</p>
        <p>In 1982, V. V. Voronkov discovered that whether an ingot solidifies in a vacancy-dominant or interstitial-dominant regime depends on the ratio of crystal pull speed $v$ to axial thermal temperature gradient $G$:</p>
        <div class="formula-box">
            <div class="formula-desc">The Voronkov Defect Criterion</div>
            $$\xi = \frac{v}{G}, \qquad \begin{cases} \xi > C_{\text{crit}} \approx 1.3 \times 10^{-5} \, \text{cm}^2/\text{s}\cdot\text{K} \implies \text{Vacancy-Dominant (COP Void Defects)} \\ \xi < C_{\text{crit}} \implies \text{Interstitial-Dominant (A-Swirl Dislocation Loops)} \end{cases}$$
        </div>
        <p>Near the critical threshold $\xi \approx C_{\text{crit}}$, point defects recombine ($V + I \rightarrow \emptyset$), creating an ultra-pure defect-free "P-Band" silicon zone!</p>
    </div>

    <!-- Module 6.2 -->
    <div class="module-card">
        <span class="module-badge">Module 6.2</span>
        <h3>Intrinsic Gettering via Oxygen Precipitation ($SiO_x$)</h3>
        <p>During Czochralski growth, the molten silicon dissolves a small fraction of the quartz ($SiO_2$) crucible, incorporating interstitial oxygen ($[O_i] \approx 10^{18}\,\text{cm}^{-3}$). While excessive oxygen is harmful, controlled oxygen precipitation is an extraordinary engineering advantage called <strong>Intrinsic Gettering (IG)</strong>.</p>
        <p>Wafers undergo a 3-step high-temperature furnace anneal (Hi-Lo-Hi):</p>
        <ol>
            <li><strong>Denuded Zone Formation ($1,150^\circ\text{C}$):</strong> Oxygen out-diffuses from the top $10\,\mu\text{m}$ of the wafer, leaving an ultra-pure, defect-free <strong>Denuded Zone</strong> where transistors are fabricated.</li>
            <li><strong>Nucleation ($650^\circ\text{C}$):</strong> In the wafer bulk interior, dissolved oxygen forms tiny $SiO_x$ nuclei.</li>
            <li><strong>Precipitation & Gettering ($1,000^\circ\text{C}$):</strong> The precipitates grow into micro-traps, creating localized strain fields that attract and permanently trap harmful metallic impurities (Fe, Cu, Ni) away from the active surface!</li>
        </ol>
    </div>

    <!-- Module 6.3 -->
    <div class="module-card">
        <span class="module-badge">Module 6.3</span>
        <h3>Chemical Vapor Deposition (CVD) of Epitaxial Silicon</h3>
        <p>For leading-edge AI logic (3nm, 2nm GAA nanosheets), even prime CZ polished wafers have minor subsurface oxygen precipitates. Modern foundries demand <strong>Epi-Wafers (Epitaxial Wafers)</strong>.</p>
        <p>Wafers are loaded into a single-wafer CVD reactor at $1,100^\circ\text{C}$. Silane ($SiH_4$) or dichlorosilane ($SiH_2Cl_2$) gas is introduced, decomposing and depositing a pristine, atomically pure single-crystal silicon layer ($2\text{ to }5\,\mu\text{m}$ thick) perfectly matching the substrate lattice with <strong>zero oxygen precipitates and zero COP void defects</strong>:</p>
        <div class="formula-box">
            <div class="formula-desc">Epitaxial Silane Pyrolysis Equation</div>
            $$SiH_4 \,\, (\text{Gas}) \xrightarrow{1050^\circ\text{C}} Si \,\, (\text{Epitaxial Single-Crystal Layer}) + 2H_2 \uparrow$$
        </div>
    </div>

    <!-- Interactive Lab 6 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#9883; Lab 6: Voronkov Defect Dynamics & Intrinsic Gettering Simulator</span>
            </div>
            <span class="lab-badge">PhD / Post-Doc Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Thermal Gradient ($G$):</span> <span id="phdGradVal">3.2</span> K/mm</label>
                    <input type="range" id="phdGrad" min="1.5" max="6.0" step="0.1" value="3.2" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>Crystal Pulling Velocity ($v$):</span> <span id="phdPullVal">0.45</span> mm/min</label>
                    <input type="range" id="phdPull" min="0.2" max="1.2" step="0.05" value="0.45" oninput="updatePhdLab()">
                </div>
                <div class="control-group">
                    <label><span>Interstitial Oxygen ($[O_i]$):</span> <span id="phdOxyVal">7.5 &times; 10^17 atoms/cm&sup3;</span></label>
                    <select id="phdOxy" onchange="updatePhdLab()">
                        <option value="5.0">5.0 &times; 10^17 / cm&sup3; (Low Oxygen)</option>
                        <option value="7.5" selected>7.5 &times; 10^17 / cm&sup3; (Optimal IG Tuning)</option>
                        <option value="11.0">11.0 &times; 10^17 / cm&sup3; (High - Precipitate Warpage Risk)</option>
                    </select>
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Voronkov Ratio ($\xi = v/G$):</span>
                    <span class="metric-val" id="phdVoronkov">1.34 &times; 10^-5 cm&sup2;/s&middot;K</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Dominant Point Defect Regime:</span>
                    <span class="metric-val" id="phdDefectType">Defect-Free P-Band &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Denuded Zone Depth ($t_{\text{DZ}}$):</span>
                    <span class="metric-val" id="phdDenuded">12.4 &mu;m (Pristine) &#128737;&#65039;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 6 -->
    <div class="quiz-card">
        <h3>&#129504; Level 6 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-phd1">
            <div class="quiz-q-text">1. According to the Voronkov Criterion ($\xi = v/G$), what occurs when the crystal pulling velocity $v$ is too fast relative to the thermal gradient $G$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd1', 0)">A) The crystal solidifies in a vacancy-dominant regime, aggregating into Crystal-Originated Particle (COP) void defects</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 1)">B) The crystal dissolves back into liquid</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 2)">C) The crystal turns into an insulator</button>
                <button class="quiz-option" onclick="checkQuiz('phd1', 3)">D) The ingot bends into a circle</button>
            </div>
            <div class="quiz-explanation" id="exp-phd1">Correct! When $v/G > C_{\text{crit}}$, excess vacancies fail to recombine and aggregate into octahedral void pits known as COPs (Crystal-Originated Particles).</div>
        </div>
        <div class="quiz-q" id="q-phd2">
            <div class="quiz-q-text">2. How does Intrinsic Gettering (IG) protect active microchip transistors from metallic impurity poisoning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd2', 0)">A) Controlled oxygen precipitates in the deep wafer bulk create strain fields that attract and trap metal atoms away from the active surface denuded zone</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 1)">B) By washing the wafer with soapy water</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 2)">C) By adding gold coatings to the wafer back</button>
                <button class="quiz-option" onclick="checkQuiz('phd2', 3)">D) By freezing the wafer in liquid helium</button>
            </div>
            <div class="quiz-explanation" id="exp-phd2">Correct! Bulk micro-defects (BMDs) from $SiO_x$ precipitates act as sink traps for fast-diffusing metal contaminants, keeping the top denuded zone pristine.</div>
        </div>
        <div class="quiz-q" id="q-phd3">
            <div class="quiz-q-text">3. Why do leading-edge semiconductor foundries use Epitaxial Wafers (Epi-Wafers) instead of bare polished CZ substrates for advanced AI nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('phd3', 0)">A) The CVD-grown epitaxial layer is 100% free of oxygen precipitates, nitrogen defects, and COP voids</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 1)">B) Epi-wafers are cheaper to manufacture</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 2)">C) Epi-wafers are flexible and rollable</button>
                <button class="quiz-option" onclick="checkQuiz('phd3', 3)">D) Epi-wafers require no cleanroom</button>
            </div>
            <div class="quiz-explanation" id="exp-phd3">Correct! Chemical vapor deposition grows an immaculate single-crystal epitaxial layer that eliminates gate-oxide integrity (GOI) breakdown defects.</div>
        </div>
    </div>

    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" onclick="switchLevel(7)">Continue to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-banner">
        <h4>Doctor of Philosophy (PhD) in Crystallography & Substrate Physics</h4>
        <p>Highest academic qualification in Voronkov point defect dynamics, intrinsic gettering thermodynamics, and epitaxial silicon CVD.</p>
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
                <h2>Level 7: Global Megafab Wafer Supply Chain & 450mm Economics</h2>
                <div class="subtitle">Industry Principal Materials Architect &bull; Global Oligopolies, 450mm Transition Failure & Fab Economics</div>
            </div>
        </div>
    </div>

    <!-- Module 7.1 -->
    <div class="module-card">
        <span class="module-badge">Module 7.1</span>
        <h3>The Global Substrate Oligopoly & Spruce Pine Quartzite</h3>
        <p>While the world focuses on TSMC, Intel, and ASML, the entire $600 Billion global semiconductor industry rests on an extraordinarily concentrated materials bottleneck:</p>
        <ul>
            <li><strong>The Raw Quartz Monopoly:</strong> Over $90\%$ of the world's ultra-pure quartz sand used for semiconductor crucibles is mined in one single tiny mountain town: <strong>Spruce Pine, North Carolina</strong>. A flood, rail disruption, or hurricane at Spruce Pine halts global wafer manufacturing within months.</li>
            <li><strong>The Wafer Substrate Oligopoly:</strong> Just four corporations &mdash; <strong>Shin-Etsu Handotai (Japan), SUMCO (Japan), GlobalWafers (Taiwan), and Siltronic (Germany)</strong> &mdash; supply over $85\%$ of all electronic-grade 300mm silicon wafers worldwide!</li>
        </ul>
    </div>

    <!-- Module 7.2 -->
    <div class="module-card">
        <span class="module-badge">Module 7.2</span>
        <h3>The 450mm Transition Failure &mdash; Why Moore's Law Stopped at 300mm</h3>
        <p>Historically, the semiconductor industry scaled wafer diameters every 10 years to reduce die manufacturing costs: from 50mm in 1970 to 100mm, 150mm, 200mm, and finally to 300mm in 2001. A larger wafer yields <strong>$2.25\times$ more dies per substrate</strong> with lower edge-exclusion loss.</p>
        <p>Around 2012, a consortium (Intel, TSMC, Samsung) attempted to transition to <strong>450mm (18-inch) wafers</strong>. The initiative failed completely and was formally abandoned:</p>
        <div class="formula-box">
            <div class="formula-desc">450mm Economic Barrier Condition</div>
            $$\text{CapEx}_{\text{450mm Transition}} \approx \$35\text{ Billion} \quad \gg \quad \Delta \text{Cumulative Die Cost Savings}$$
        </div>
        <p>Equipment makers (ASML, Applied Materials, Lam Research) refused to spend billions redesigning EUV vacuum chambers and mega-sized CMP platens without guaranteed return. Instead, the industry pivoted to <strong>3D Advanced Packaging (CoWoS, Chiplets)</strong> rather than larger wafer diameters!</p>
    </div>

    <!-- Module 7.3 -->
    <div class="module-card">
        <span class="module-badge">Module 7.3</span>
        <h3>Megafab Substrate Economics, Test Wafers & Reclaim Yield</h3>
        <p>A megafab processing 100,000 wafer starts per month (WSPM) consumes over <strong>$400 Million annually in raw silicon substrates</strong>. Prime 300mm epi-wafers cost between <strong>$120 and $180 each</strong>.</p>
        <p>To maximize financial yield, fabs deploy sophisticated wafer reclamation loops:</p>
        <div class="formula-box">
            <div class="formula-desc">Megafab Annual Substrate Cost Model</div>
            $$\text{Total Substrate Expenditure} = \text{WSPM} \times 12 \times \Big(C_{\text{prime}} + \alpha_{\text{monitor}} \cdot C_{\text{monitor}} - \beta_{\text{reclaim}} \cdot C_{\text{reclaim savings}}\Big)$$
        </div>
        <p>Monitor wafers used for photolithography calibration and chamber particle checks are polished and chemically stripped, allowing each test wafer to be reused up to 4 times!</p>
    </div>

    <!-- Interactive Lab 7 -->
    <div class="lab-card">
        <div class="lab-header">
            <div class="lab-title">
                <span>&#128178; Lab 7: Global 300mm Wafer Fab Supply Chain & CapEx Simulator</span>
            </div>
            <span class="lab-badge">Fellow Executive Lab</span>
        </div>
        <div class="lab-grid">
            <div class="lab-controls">
                <div class="control-group">
                    <label><span>Megafab Capacity:</span> <span id="proCapVal">50,000</span> Wafer Starts / Month (WSPM)</label>
                    <input type="range" id="proCap" min="10000" max="120000" step="10000" value="50000" oninput="updateProLab()">
                </div>
                <div class="control-group">
                    <label><span>Substrate Grade Mix:</span> <span id="proMixVal">Advanced 3nm Prime Epi-Wafer ($165/wafer)</span></label>
                    <select id="proMix" onchange="updateProLab()">
                        <option value="95">Legacy Polished CZ ($95 / wafer)</option>
                        <option value="135">Standard Prime Logic ($135 / wafer)</option>
                        <option value="165" selected>Advanced 3nm Prime Epi-Wafer ($165 / wafer)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label><span>Test Wafer Reclaim Efficiency:</span> <span id="proReclaimVal">75</span>% reclaimed</label>
                    <input type="range" id="proReclaim" min="20" max="90" step="5" value="75" oninput="updateProLab()">
                </div>
            </div>
            <div class="lab-display">
                <div class="metric-row">
                    <span class="metric-label">Annual Raw Substrate Expenditure:</span>
                    <span class="metric-val" id="proAnnualExp">$99.0 Million / Year</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Annual Reclaim Cost Savings:</span>
                    <span class="metric-val" id="proReclaimSavings">$14.8 Million / Year &#9989;</span>
                </div>
                <div class="metric-row">
                    <span class="metric-label">Supply Chain Resilience Index:</span>
                    <span class="metric-val" id="proResilience">Tier-1 Multi-Sourced (Optimal) &#128737;&#65039;</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz 7 -->
    <div class="quiz-card">
        <h3>&#129504; Level 7 Knowledge Assessment</h3>
        <div class="quiz-q" id="q-pro1">
            <div class="quiz-q-text">1. What small geographic location provides over 90% of the ultra-high purity quartz sand used for crucibles across the entire global semiconductor industry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro1', 0)">A) Spruce Pine, North Carolina, USA</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 1)">B) Sahara Desert, Egypt</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 2)">C) Waikiki Beach, Hawaii</button>
                <button class="quiz-option" onclick="checkQuiz('pro1', 3)">D) Gobi Desert, Mongolia</button>
            </div>
            <div class="quiz-explanation" id="exp-pro1">Correct! The Spruce Pine pegmatite deposit contains the world's purest natural quartzite, essential for quartz crucibles that melt semiconductor polysilicon.</div>
        </div>
        <div class="quiz-q" id="q-pro2">
            <div class="quiz-q-text">2. Why did the semiconductor industry abandon the transition from 300mm to 450mm wafers in the 2010s?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro2', 0)">A) The $35B+ equipment re-tooling CapEx far exceeded projected die cost savings, prompting a pivot to 3D packaging instead</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 1)">B) 450mm wafers are illegal</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 2)">C) Silicon cannot be grown larger than 300mm</button>
                <button class="quiz-option" onclick="checkQuiz('pro2', 3)">D) Wafers heavier than 1kg cannot be lifted by cranes</button>
            </div>
            <div class="quiz-explanation" id="exp-pro2">Correct! The massive capital expenditure required to re-engineer EUV tools, CMP polishers, and furnaces for 450mm offered inadequate economic return.</div>
        </div>
        <div class="quiz-q" id="q-pro3">
            <div class="quiz-q-text">3. Which four corporations collectively manufacture over 85% of the global supply of 300mm semiconductor silicon wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pro3', 0)">A) Shin-Etsu Handotai, SUMCO, GlobalWafers, and Siltronic</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 1)">B) Apple, Microsoft, Amazon, and Google</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 2)">C) Toyota, Ford, BMW, and Tesla</button>
                <button class="quiz-option" onclick="checkQuiz('pro3', 3)">D) Nike, Adidas, Puma, and Reebok</button>
            </div>
            <div class="quiz-explanation" id="exp-pro3">Correct! Shin-Etsu and SUMCO (Japan), GlobalWafers (Taiwan), and Siltronic (Germany) dominate electronic-grade substrate manufacturing worldwide.</div>
        </div>
    </div>

    <!-- Distinguished Fellow Badge Wrap -->
    <div class="fellow-badge-wrap">
        <div class="fellow-gold-seal">&#9203;</div>
        <h3 style="font-size:1.8rem;color:#ffffff;margin-bottom:10px;">Distinguished Silicon Substrate & Materials Fellow</h3>
        <p style="color:#d4d4d4;max-width:700px;margin:0 auto 24px;">Conferred upon elite materials scientists demonstrating mastery of the full silicon journey: quartz smelting, Siemens 11N distillation, Czochralski crystal dynamics, CMP planarization, Voronkov point defects, and global wafer supply chain economics.</p>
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
            </div>
            <p style="color: #6b6b60; font-size: 0.95rem; margin-bottom: 18px; font-style: italic;">hereby certifies that</p>
            <div style="margin-bottom: 20px;">
                <input type="text" id="studentNameInput" placeholder="Enter Full Legal Name" style="background:transparent;border:none;border-bottom:1px solid #c9c7ba;color:#1a1a1a;padding:8px 18px;font-size:1.4rem;font-weight:700;text-align:center;width:80%;max-width:420px;font-family:Georgia,serif;" value="Distinguished Engineer">
            </div>
            <p style="color: #4a4a40; font-size: 0.98rem; margin-bottom: 10px;">has completed all the requirements for and earned the</p>
            <h2 id="certTitle" style="font-size: 1.5rem; color: #5c8f00; margin-bottom: 18px; font-weight: 700; line-height:1.3;">Certificate of Academic Mastery</h2>
            <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Semiconductor Substrates & Silicon Crystallography</div>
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
                    <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-SND-91827364-VERIFIED</div>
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
                <a href="/sandstosilicon.php" style="color: #76b900; font-weight: 700;">From Sands to Silicon</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Computing & Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem;">
                <a href="/infrastructure.php">Infrastructure</a>
                <a href="/ai.php">Artificial Intelligence</a>
                <a href="/llm.php">Large Language Models</a>
                <a href="/applications.php">LLM Applications</a>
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
    var mass = parseFloat(document.getElementById('elemMass').value);
    var temp = parseFloat(document.getElementById('elemTemp').value);
    var carbon = document.getElementById('elemCarbon').value;
    
    document.getElementById('elemMassVal').innerText = mass;
    document.getElementById('elemTempVal').innerText = temp;
    
    // SiO2 has molar mass 60.08, Si is 28.08 -> 46.7% theoretical yield
    var recoveryRate = 0.466;
    if (temp < 1850) recoveryRate *= 0.85;
    if (carbon === 'wood') recoveryRate *= 0.92;
    if (carbon === 'graphite') recoveryRate *= 1.02;
    
    var yieldKg = (mass * recoveryRate).toFixed(1);
    var energyKwh = Math.round(mass * 12.5);
    
    document.getElementById('elemYield').innerText = yieldKg + " kg Si";
    document.getElementById('elemEnergy').innerText = energyKwh.toLocaleString() + " kWh";
    document.getElementById('elemStatus').innerText = temp >= 1800 ? "Liquid Silicon Tapped \u2705" : "Incomplete Melt \u26A0\uFE0F";
}

// Lab 2: Level 2
function updateMidLab() {
    var n = parseInt(document.getElementById('midGrade').value, 10);
    var passes = parseInt(document.getElementById('midPass').value, 10);
    var vol = parseInt(document.getElementById('midVol').value, 10);
    
    // Effective Nines increases with passes
    var effectiveN = Math.min(11, n + Math.floor((passes - 1) / 2));
    
    var impPerBillion = Math.pow(10, 9 - effectiveN);
    if (effectiveN >= 9) impPerBillion = 1.0 / Math.pow(10, effectiveN - 9);
    
    var densityExp = 22 - effectiveN;
    var densityVal = 5.0 * Math.pow(10, densityExp);
    
    document.getElementById('midImpAtoms').innerText = (impPerBillion >= 1 ? impPerBillion.toFixed(0) : impPerBillion.toFixed(2)) + " Atoms / 10^9 Si";
    document.getElementById('midDensity').innerText = "5.0 \u00D7 10^" + densityExp + " / cm\u00B3";
    
    var status = "Approved for 2nm Megafabs \u2705";
    if (effectiveN < 9) status = "Rejected for IC (Solar/Metallurgical Only) \u274C";
    if (effectiveN === 9 || effectiveN === 10) status = "Approved for Legacy >28nm Nodes \u26A0\uFE0F";
    document.getElementById('midFabStatus').innerText = status;
}

// Lab 3: Level 3
function updateHighLab() {
    var pull = parseFloat(document.getElementById('highPull').value);
    var melt = parseFloat(document.getElementById('highMelt').value);
    var target = parseFloat(document.getElementById('highTarget').value);
    
    document.getElementById('highPullVal').innerText = pull.toFixed(1);
    document.getElementById('highMeltVal').innerText = melt;
    
    // Diameter inversely related to pull speed and melt temperature
    var baseD = target;
    var pullFactor = 1.2 / pull;
    var tempFactor = 1.0 - (melt - 1425) * 0.015;
    var actualD = (baseD * pullFactor * tempFactor).toFixed(1);
    
    document.getElementById('highDiameter').innerText = actualD + " mm";
    
    var defects = "0 Defects / cm\u00B2 (Dash Clean) \u2705";
    if (pull > 2.0 || melt < 1418) defects = "Dislocations Generated! \u26A0\uFE0F";
    document.getElementById('highDefects').innerText = defects;
    
    var regime = "Stable Monocrystalline Ingot \uD83D\uDC51";
    if (actualD < target * 0.85) regime = "Ingot Necking / Tapering \u26A0\uFE0F";
    if (actualD > target * 1.15) regime = "Crucible Freeze Risk \uD83D\uDED1";
    document.getElementById('highRegime').innerText = regime;
}

// Lab 4: College BS
function updateColLab() {
    var lengthCm = parseFloat(document.getElementById('colLength').value);
    var wireUm = parseFloat(document.getElementById('colWire').value);
    var thickUm = parseFloat(document.getElementById('colThick').value);
    
    document.getElementById('colLengthVal').innerText = lengthCm;
    document.getElementById('colWireVal').innerText = wireUm;
    
    var kerfUm = wireUm + 15.0; // wire + diamond protrusion
    var pitchUm = thickUm + kerfUm;
    var totalWafers = Math.floor((lengthCm * 10000.0) / pitchUm);
    var efficiency = ((thickUm / pitchUm) * 100.0).toFixed(1);
    
    document.getElementById('colKerf').innerText = Math.round(kerfUm) + " \u03BCm (" + (100.0 - parseFloat(efficiency)).toFixed(1) + "%)";
    document.getElementById('colWafers').innerText = totalWafers.toLocaleString() + " Wafers";
    document.getElementById('colEfficiency').innerText = efficiency + "% Substrate Utilization \u2705";
}

// Lab 5: Master's MS
function updateMasLab() {
    var press = parseFloat(document.getElementById('masPress').value);
    var vel = parseFloat(document.getElementById('masVel').value);
    var slurry = document.getElementById('masSlurry').value;
    
    document.getElementById('masPressVal').innerText = press.toFixed(1);
    document.getElementById('masVelVal').innerText = vel.toFixed(1);
    
    var kp = 6.8;
    if (slurry === 'fumed') kp = 4.2;
    if (slurry === 'cerium') kp = 9.5;
    
    var mrr = Math.round(kp * press * vel * 6.5);
    var roughness = (0.05 + (0.0001 * mrr)).toFixed(2);
    
    document.getElementById('masMrr').innerText = mrr + " nm/min";
    document.getElementById('masRoughness').innerText = roughness + " nm (< 1 \u00C5) \uD83E\uDE90";
    document.getElementById('masStatus').innerText = "Flawless Prime Substrate \u2705";
}

// Lab 6: PhD
function updatePhdLab() {
    var g = parseFloat(document.getElementById('phdGrad').value);
    var v = parseFloat(document.getElementById('phdPull').value);
    var oi = parseFloat(document.getElementById('phdOxy').value);
    
    document.getElementById('phdGradVal').innerText = g.toFixed(1);
    document.getElementById('phdPullVal').innerText = v.toFixed(2);
    
    // v in mm/min -> cm/s: v / 600.0. G in K/mm -> K/cm: G * 10.0
    var vCmS = (v / 600.0);
    var gKcm = (g * 10.0);
    var ratio = vCmS / gKcm;
    var ratioExp = (ratio * 100000.0).toFixed(2);
    
    document.getElementById('phdVoronkov').innerText = ratioExp + " \u00D7 10^-5 cm\u00B2/s\u00B7K";
    
    var defectType = "Defect-Free P-Band \u2705";
    if (ratio > 1.35e-5) defectType = "Vacancy-Dominant (COP Voids) \u26A0\uFE0F";
    if (ratio < 1.25e-5) defectType = "Interstitial-Dominant (A-Swirls) \u26A0\uFE0F";
    document.getElementById('phdDefectType').innerText = defectType;
    
    var denudedDepth = (18.0 - (oi * 0.8)).toFixed(1);
    document.getElementById('phdDenuded').innerText = denudedDepth + " \u03BCm (Pristine) \uD83D\uDEE1\uFE0F";
}

// Lab 7: Industry Pro
function updateProLab() {
    var cap = parseFloat(document.getElementById('proCap').value);
    var price = parseFloat(document.getElementById('proMix').value);
    var reclaimPct = parseFloat(document.getElementById('proReclaim').value);
    
    document.getElementById('proCapVal').innerText = cap.toLocaleString();
    document.getElementById('proReclaimVal').innerText = reclaimPct;
    
    var annualWafers = cap * 12.0;
    var annualCost = (annualWafers * price) / 1000000.0;
    // Assume 15% monitor wafers, reclaim saves $60 per reclaimed monitor
    var monitorWafers = annualWafers * 0.15;
    var reclaimSavings = (monitorWafers * (reclaimPct / 100.0) * 60.0) / 1000000.0;
    
    document.getElementById('proAnnualExp').innerText = "$" + annualCost.toFixed(1) + " Million / Year";
    document.getElementById('proReclaimSavings').innerText = "$" + reclaimSavings.toFixed(1) + " Million / Year \u2705";
    document.getElementById('proResilience').innerText = "Tier-1 Multi-Sourced (Optimal) \uD83D\uDEE1\uFE0F";
}

// Interactive Quizzes
var quizAnswers = {
    elem1: 0, elem2: 0, elem3: 0,
    mid1: 0, mid2: 0, mid3: 0,
    high1: 0, high2: 0, high3: 0,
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
    1: { title: "Junior Silicon Alchemist Apprentice", sub: "Level 1 Certificate", desc: "For understanding quartzite reduction, arc furnaces, and atomic mirror flatness." },
    2: { title: "Certified Silicon Purification Specialist", sub: "Level 2 Certificate", desc: "For excellence in trichorosilane fractional distillation, the Siemens process, and 11N electronic grade purity." },
    3: { title: "Advanced Monocrystalline Ingot Specialist", sub: "Level 3 Advanced Certificate", desc: "For demonstrated mastery of the Czochralski growth method, Dash necking defect elimination, and dopant segregation." },
    4: { title: "Substrate Manufacturing", sub: "From Sands to Silicon Certificate Level 4", desc: "For foundational expertise in diamond wire saw slicing, kerf loss economics, and edge profile beveling." },
    5: { title: "Master of Science in Nanoscale Substrate Planarization", sub: "Graduate Degree", desc: "For advanced competency in Preston's CMP law, colloidal nanoparticle slurry chemistry, and sub-angstrom surface roughness." },
    6: { title: "Doctor of Philosophy (PhD) in Crystallography", sub: "Doctoral Research Credential", desc: "For frontier research in Voronkov point defect dynamics, intrinsic gettering oxygen precipitation, and epitaxial silicon CVD." },
    7: { title: "Distinguished Silicon Substrate Fellow", sub: "Principal Fellow Credential", desc: "Conferred for executive mastery of global quartz supply chains, megafab wafer substrate economics, and 450mm transition analysis." }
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
    document.getElementById('certHash').innerText = "CFS-SND-L" + lvl + "-" + Math.floor(10000000 + Math.random() * 90000000) + "-VERIFIED";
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
