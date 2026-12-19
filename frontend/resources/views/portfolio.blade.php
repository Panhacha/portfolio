<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sao Panha — Developer Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-deep: #09090b;
            --bg-surface: #121215;
            --bg-elevated: rgba(24, 24, 29, 0.76);
            --glass-border: rgba(255, 255, 255, 0.12);
            --glass-border-strong: rgba(255, 255, 255, 0.22);
            --text-primary: #f5f5f7;
            --text-secondary: rgba(226, 226, 234, 0.68);
            --text-muted: rgba(200, 200, 212, 0.44);
            --gold-1: #ffe066;
            --gold-2: #fbbf24;
            --gold-3: #d97706;
            --gold-glow: rgba(251, 191, 36, 0.36);
            --mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;
            --sans: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            background: var(--bg-deep);
        }

        body {
            font-family: var(--sans);
            color: var(--text-primary);
            background:
                radial-gradient(ellipse 80% 55% at 75% 8%, rgba(56, 56, 66, 0.32), transparent 62%),
                radial-gradient(ellipse 65% 45% at 15% 42%, rgba(36, 36, 44, 0.28), transparent 60%),
                radial-gradient(ellipse 70% 50% at 80% 82%, rgba(251, 191, 36, 0.05), transparent 60%),
                linear-gradient(180deg, #0b0b0e 0%, #09090b 50%, #0c0c0f 100%);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Subtle halftone dot-grid overlay (matching the reference aesthetic) */
        .bg-halftone {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1.25px, transparent 1.25px);
            background-size: 16px 16px;
            mask-image: radial-gradient(ellipse 90% 70% at 62% 20%, rgba(0,0,0,0.85), transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse 90% 70% at 62% 20%, rgba(0,0,0,0.85), transparent 72%);
        }

        /* Developer Code Stream Background (Formula Stream style) */
        .code-stream-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            display: block;
            opacity: 0.42;
            mask-image: radial-gradient(ellipse 92% 84% at 50% 48%, rgba(0, 0, 0, 0.38) 0%, rgba(0, 0, 0, 0.78) 66%, #000 100%);
            -webkit-mask-image: radial-gradient(ellipse 92% 84% at 50% 48%, rgba(0, 0, 0, 0.38) 0%, rgba(0, 0, 0, 0.78) 66%, #000 100%);
        }

        /* Ambient architectural geometric blocks on the right edge */
        .bg-planes {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .bg-plane {
            position: absolute;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.045), rgba(255, 255, 255, 0.005));
            border: 1px solid rgba(255, 255, 255, 0.03);
        }
        .bg-plane.p1 { width: 140px; height: 260px; top: 28%; right: -20px; border-radius: 6px; }
        .bg-plane.p2 { width: 110px; height: 180px; bottom: 10%; right: 60px; border-radius: 6px; }

        /* Top Centered Frosted Navigation Bar */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            background: linear-gradient(180deg, rgba(9, 9, 11, 0.86) 0%, rgba(9, 9, 11, 0.45) 68%, transparent 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 8px;
            border-radius: 14px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            padding: 7px 16px;
            border-radius: 9px;
            border: 1px solid transparent;
            transition: all 0.22s ease;
            white-space: nowrap;
        }
        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.04);
        }
        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.03) 100%);
            border-color: rgba(255, 255, 255, 0.22);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        /* Side Slide Indicator Dots */
        .slide-dots {
            position: fixed;
            right: 22px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 45;
            display: flex;
            flex-direction: column;
            gap: 11px;
        }
        .slide-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.24);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .slide-dot:hover { background: rgba(255, 255, 255, 0.55); }
        .slide-dot.active {
            height: 24px;
            background: linear-gradient(180deg, var(--gold-1), var(--gold-3));
            box-shadow: 0 0 14px var(--gold-glow);
        }

        /* Section Base */
        section {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 104px 28px 72px;
        }

        .container {
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Metallic Icon Header */
        .section-head {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 34px;
        }
        .metallic-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.02));
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                0 12px 28px rgba(0, 0, 0, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.35),
                inset 0 -1px 0 rgba(0, 0, 0, 0.6);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .metallic-icon svg {
            width: 30px;
            height: 30px;
            stroke: url(#silverGrad);
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.65));
        }

        .about-avatar {
            width: 78px;
            height: 78px;
            border-radius: 20px;
            overflow: hidden;
            flex-shrink: 0;
            border: 1.5px solid rgba(255, 255, 255, 0.24);
            background: #111114;
            box-shadow:
                0 14px 34px rgba(0, 0, 0, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .about-avatar:hover {
            transform: scale(1.05);
            border-color: rgba(251, 191, 36, 0.65);
            box-shadow: 0 16px 38px rgba(251, 191, 36, 0.22);
        }
        .about-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 18%;
            display: block;
        }

        .section-title {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 500;
            letter-spacing: -0.025em;
            background: linear-gradient(180deg, #ffffff 0%, #c8c8d0 75%, #8a8a94 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .section-eyebrow {
            font-size: 15px;
            font-weight: 400;
            color: var(--text-secondary);
            letter-spacing: 0.01em;
            margin-bottom: 4px;
        }

        /* =========================================================
           SECTION 1: HERO (Explore my Full-Stack Developer Portfolio)
           ========================================================= */
        .hero {
            justify-content: space-between;
            padding-top: 112px;
            padding-bottom: 42px;
        }
        .hero-inner {
            max-width: 1120px;
            margin: auto;
            width: 100%;
            text-align: left;
            padding: 0 12px;
            display: grid;
            grid-template-columns: minmax(280px, 410px) minmax(0, 1fr);
            align-items: center;
            gap: 44px;
        }
        .hero-portrait-col {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 6px;
        }
        .hero-portrait-col::before {
            content: "";
            position: absolute;
            width: 82%;
            height: 70%;
            top: 10%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.18) 0%, rgba(251, 191, 36, 0.04) 48%, transparent 74%);
            filter: blur(36px);
            pointer-events: none;
            z-index: 0;
        }
        /* Subtle arched hairline halo ring framing the transparent cutout */
        .hero-portrait-ring {
            position: absolute;
            width: 86%;
            aspect-ratio: 1 / 1;
            top: 3%;
            border-radius: 50%;
            border: 1px solid rgba(251, 191, 36, 0.14);
            mask-image: linear-gradient(180deg, #000 0%, #000 58%, transparent 88%);
            -webkit-mask-image: linear-gradient(180deg, #000 0%, #000 58%, transparent 88%);
            pointer-events: none;
            z-index: 0;
        }
        .hero-portrait-img {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            object-position: center top;
            display: block;
            /* Silky smooth smoke-like bottom fade — zero hard cut edge */
            mask-image: linear-gradient(180deg, #000 0%, #000 52%, rgba(0,0,0,0.8) 66%, rgba(0,0,0,0.35) 80%, rgba(0,0,0,0.06) 92%, transparent 100%);
            -webkit-mask-image: linear-gradient(180deg, #000 0%, #000 52%, rgba(0,0,0,0.8) 66%, rgba(0,0,0,0.35) 80%, rgba(0,0,0,0.06) 92%, transparent 100%);
            filter: contrast(1.04);
            transition: transform 0.35s ease;
        }
        .hero-portrait-img:hover { transform: translateY(-4px); }
        /* Clean centered hairline gold fade beneath the portrait */
        .hero-portrait-slash {
            position: relative;
            width: 78%;
            height: 1px;
            margin-top: -18px;
            background: linear-gradient(90deg, transparent 0%, rgba(251, 191, 36, 0.55) 35%, rgba(255, 224, 102, 0.85) 50%, rgba(251, 191, 36, 0.55) 65%, transparent 100%);
            box-shadow: 0 0 14px rgba(251, 191, 36, 0.45);
            z-index: 2;
            pointer-events: none;
        }
        .hero-portrait-tag {
            position: relative;
            z-index: 3;
            margin-top: -15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 999px;
            background: rgba(14, 14, 18, 0.92);
            border: 1px solid rgba(251, 191, 36, 0.35);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            font-family: var(--mono);
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.04em;
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.55);
        }
        .hero-portrait-tag .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 10px #22c55e;
        }
        .hero-content-col {
            min-width: 0;
        }
        @media (max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 20px;
                text-align: center;
            }
            .hero-wordmark-row { justify-content: center; }
            .hero-portrait-img { max-width: 260px; }
        }
        .hero-eyebrow {
            font-size: clamp(22px, 3vw, 34px);
            font-weight: 300;
            color: rgba(235, 235, 242, 0.62);
            letter-spacing: -0.015em;
            line-height: 1.15;
        }
        .hero-role {
            font-size: clamp(26px, 3.8vw, 44px);
            font-weight: 400;
            color: rgba(240, 240, 245, 0.86);
            letter-spacing: -0.025em;
            line-height: 1.15;
            margin-top: 4px;
        }
        .hero-wordmark-row {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 2px;
            margin-top: 2px;
        }
        .hero-wordmark {
            font-size: clamp(58px, 12.2vw, 132px);
            font-weight: 900;
            letter-spacing: -0.048em;
            line-height: 0.92;
            background: linear-gradient(180deg, #ffffff 0%, #dcdce2 52%, #8e8e98 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            user-select: none;
        }
        /* Golden glossy seal emblem acting as the "o" in Portfolio */
        .hero-gold-seal {
            width: clamp(54px, 9.8vw, 108px);
            height: clamp(54px, 9.8vw, 108px);
            border-radius: 50%;
            flex-shrink: 0;
            margin-left: 4px;
            margin-top: 6px;
            position: relative;
            background: radial-gradient(circle at 35% 28%, #fff3b0 0%, #fbbf24 38%, #d97706 78%, #92400e 100%);
            border: 4px solid rgba(255, 255, 255, 0.22);
            box-shadow:
                0 12px 38px rgba(251, 191, 36, 0.42),
                inset 0 2px 6px rgba(255, 255, 255, 0.72),
                inset 0 -6px 12px rgba(120, 53, 15, 0.55);
            display: grid;
            place-items: center;
            animation: floatSeal 4.2s ease-in-out infinite;
        }
        .hero-gold-seal::before {
            content: "";
            position: absolute;
            inset: 6px;
            border-radius: 50%;
            border: 2px solid rgba(255, 251, 235, 0.5);
        }
        .hero-gold-seal span {
            font-family: var(--mono);
            font-size: clamp(18px, 3vw, 32px);
            font-weight: 800;
            color: #451a03;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.45);
            letter-spacing: -0.05em;
        }
        @keyframes floatSeal {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-6px) rotate(3deg); }
        }

        /* 3D Frosted Glass Developer Folder Centerpiece */
        .folder-stage {
            position: relative;
            width: min(460px, 100%);
            height: 290px;
            margin: 34px auto 12px;
            perspective: 1100px;
        }
        .folder-back {
            position: absolute;
            inset: 14px 20px 0;
            border-radius: 26px;
            background: linear-gradient(180deg, rgba(64, 64, 72, 0.52), rgba(20, 20, 24, 0.85));
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.72);
        }
        .folder-sheet {
            position: absolute;
            border-radius: 16px;
            background: linear-gradient(180deg, #f8f8fa 0%, #dcdce2 100%);
            color: #27272a;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.42);
            padding: 16px 18px;
            font-family: var(--mono);
            font-size: 9.5px;
            line-height: 1.55;
            overflow: hidden;
            transition: transform 0.35s ease;
        }
        .folder-sheet.s1 {
            width: 62%;
            height: 170px;
            top: 22px;
            left: 10%;
            transform: rotate(-7deg);
        }
        .folder-sheet.s2 {
            width: 58%;
            height: 168px;
            top: 26px;
            left: 26%;
            transform: rotate(-1.5deg);
            background: linear-gradient(180deg, #ffffff 0%, #e4e4ea 100%);
        }
        .folder-sheet.s3 {
            width: 48%;
            height: 152px;
            top: 44px;
            right: 8%;
            transform: rotate(5deg);
            background: linear-gradient(180deg, #ededf2 0%, #cfcfd8 100%);
        }
        .sheet-line {
            height: 5px;
            border-radius: 99px;
            background: rgba(24, 24, 27, 0.14);
            margin-top: 7px;
        }
        .folder-stage:hover .folder-sheet.s1 { transform: rotate(-10deg) translateY(-8px); }
        .folder-stage:hover .folder-sheet.s2 { transform: rotate(0deg) translateY(-12px); }
        .folder-stage:hover .folder-sheet.s3 { transform: rotate(8deg) translateY(-6px); }

        .folder-front {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 205px;
            border-radius: 28px;
            clip-path: polygon(0 14%, 38% 14%, 46% 0%, 100% 0%, 100% 100%, 0 100%);
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.24) 0%, rgba(165, 165, 178, 0.18) 38%, rgba(45, 45, 52, 0.56) 100%);
            backdrop-filter: blur(18px) saturate(135%);
            -webkit-backdrop-filter: blur(18px) saturate(135%);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 32px 72px rgba(0, 0, 0, 0.72),
                inset 0 1px 0 rgba(255, 255, 255, 0.48),
                inset 0 -16px 32px rgba(0, 0, 0, 0.35);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-top: 22px;
        }
        /* Subtle top glass edge highlight */
        .folder-front::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 28px;
            background: linear-gradient(115deg, rgba(255,255,255,0.22) 0%, transparent 40%, transparent 72%, rgba(255,255,255,0.08) 100%);
            pointer-events: none;
        }
        .folder-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            opacity: 0.72;
            color: rgba(15, 15, 18, 0.9);
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .folder-brand-mark {
            font-family: var(--mono);
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -0.06em;
            line-height: 1;
        }
        .folder-brand-sub {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.38em;
            text-transform: uppercase;
            padding-left: 0.38em;
        }

        /* Signature Glowing Amber-Gold Experience Sticker Badge */
        .exp-badge {
            position: absolute;
            right: -18px;
            top: 52px;
            transform: rotate(-7deg);
            padding: 10px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ffe066 0%, #fbbf24 45%, #f59e0b 100%);
            color: #141416;
            box-shadow:
                0 12px 34px rgba(251, 191, 36, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.75);
            z-index: 4;
            text-align: center;
            transition: transform 0.25s ease;
        }
        .exp-badge:hover { transform: rotate(-2deg) scale(1.05); }
        .exp-badge .num {
            display: block;
            font-size: 28px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.04em;
        }
        .exp-badge .lbl {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.01em;
            margin-top: 2px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 999px;
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #111113;
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 26px rgba(251, 191, 36, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(251, 191, 36, 0.42);
        }
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-primary);
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            border: 1px solid var(--glass-border-strong);
            cursor: pointer;
            backdrop-filter: blur(12px);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-2px);
        }

        .hero-footer-bar {
            max-width: 820px;
            width: 100%;
            margin: 26px auto 0;
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            color: var(--text-secondary);
        }
        .hero-footer-bar strong { color: #fff; font-weight: 600; }

        /* =========================================================
           SECTION 2: ABOUT ME
           ========================================================= */
        .about-copy {
            display: flex;
            flex-direction: column;
            gap: 18px;
            font-size: 15.5px;
            line-height: 1.72;
            color: rgba(235, 235, 242, 0.84);
            max-width: 780px;
        }
        .about-copy strong { color: #fff; font-weight: 600; }
        .about-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 34px;
            max-width: 780px;
        }
        .stat-box {
            background: var(--bg-elevated);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 18px 16px;
            backdrop-filter: blur(16px);
        }
        .stat-num {
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, var(--gold-2) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.03em;
        }
        .stat-lbl {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* =========================================================
           SECTION 3: TECH STACK (Circular Gold Progress Rings)
           ========================================================= */
        .rings-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin: 18px 0 36px;
        }
        .ring-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 14px;
            transition: transform 0.25s ease;
        }
        .ring-card:hover { transform: translateY(-4px); }
        .ring-wrap {
            position: relative;
            width: 132px;
            height: 132px;
            display: grid;
            place-items: center;
        }
        .ring-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }
        .ring-track {
            fill: none;
            stroke: rgba(255, 255, 255, 0.08);
            stroke-width: 8;
        }
        .ring-progress {
            fill: none;
            stroke: url(#goldRingGrad);
            stroke-width: 8.5;
            stroke-linecap: round;
            stroke-dasharray: 345.57;
            stroke-dashoffset: 345.57;
            transition: stroke-dashoffset 1.25s cubic-bezier(0.22, 1, 0.36, 1);
            filter: drop-shadow(0 0 8px rgba(251, 191, 36, 0.35));
        }
        .ring-inner-icon {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(255,255,255,0.09), rgba(20,20,24,0.92));
            border: 1px solid rgba(255,255,255,0.14);
            display: grid;
            place-items: center;
            font-family: var(--mono);
            font-weight: 800;
            font-size: 20px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.5);
        }
        .ring-label {
            font-size: 16px;
            font-weight: 500;
            color: var(--text-primary);
            line-height: 1.3;
        }
        .ring-pct {
            font-family: var(--mono);
            font-size: 11.5px;
            color: var(--gold-2);
            margin-top: -8px;
        }

        .stack-bio {
            font-size: 15px;
            line-height: 1.72;
            color: var(--text-secondary);
            max-width: 820px;
            margin-bottom: 24px;
        }
        .skill-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 34px;
        }
        .skill-pill {
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            font-family: var(--mono);
            font-size: 12px;
            color: rgba(235, 235, 245, 0.8);
        }

        /* Subtle wireframe developer icons strip across bottom */
        .wireframe-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding-top: 22px;
            opacity: 0.14;
            pointer-events: none;
        }
        .wireframe-strip svg {
            width: 68px;
            height: 68px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.3;
        }

        /* =========================================================
           SECTION 4: WHY ME (Vertical Gold Accent Bars)
           ========================================================= */
        .why-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
            max-width: 780px;
        }
        .why-item {
            position: relative;
            padding-left: 24px;
        }
        .why-item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 4px;
            bottom: 4px;
            width: 4px;
            border-radius: 99px;
            background: linear-gradient(180deg, var(--gold-1), var(--gold-3));
            box-shadow: 0 0 12px rgba(251, 191, 36, 0.35);
        }
        .why-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--gold-2);
            margin-bottom: 6px;
            letter-spacing: -0.015em;
        }
        .why-strong {
            font-size: 15.5px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 4px;
        }
        .why-desc {
            font-size: 14.5px;
            line-height: 1.62;
            color: var(--text-secondary);
        }
        .why-two-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 30px;
        }
        .why-bullets {
            list-style: none;
            margin-top: 6px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 14.5px;
            color: rgba(235, 235, 242, 0.85);
        }

        /* =========================================================
           SECTION 5: PROJECTS (Spotlight Collage + Filterable Grid)
           ========================================================= */
        .projects-top {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }
        .filter-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-pill {
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-pill:hover { color: #fff; background: rgba(255, 255, 255, 0.1); }
        .filter-pill.active {
            background: linear-gradient(135deg, var(--gold-1), var(--gold-2));
            color: #111113;
            font-weight: 700;
            border-color: transparent;
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.28);
        }

        /* Featured Showcase Collage (echoing the Easy-A1 slide) */
        .spotlight-card {
            background: var(--bg-elevated);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 28px;
            backdrop-filter: blur(22px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }
        .collage-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr 1fr;
            grid-template-rows: 150px 150px;
            gap: 12px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        .collage-tile {
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        .collage-tile.t1 {
            grid-row: span 2;
            background: linear-gradient(155deg, #1b1b22 0%, #0d0d11 100%);
        }
        .collage-tile.t2 {
            background: linear-gradient(135deg, rgba(251,191,36,0.22), #151519 72%);
        }
        .collage-tile.t3 {
            background: linear-gradient(135deg, rgba(245,158,11,0.16), #121216 70%);
        }
        .collage-tile.t4 {
            grid-column: span 2;
            background: linear-gradient(110deg, #16161c 0%, #1d1d26 60%, rgba(251,191,36,0.12) 100%);
            flex-direction: row;
            align-items: center;
            gap: 18px;
        }
        .mini-code {
            font-family: var(--mono);
            font-size: 11px;
            line-height: 1.6;
            color: rgba(235, 235, 245, 0.78);
            white-space: pre-wrap;
        }
        .mini-code .kw { color: var(--gold-2); }
        .mini-code .str { color: #86efac; }
        .mini-code .dim { color: rgba(200,200,215,0.45); }
        .tile-tag {
            font-family: var(--mono);
            font-size: 10.5px;
            color: var(--gold-2);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .spotlight-meta {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }
        .meta-lbl { font-size: 11.5px; color: var(--text-muted); margin-bottom: 2px; }
        .meta-val { font-size: 14.5px; font-weight: 600; color: #fff; }

        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
        .project-card {
            background: var(--bg-elevated);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            cursor: pointer;
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
            backdrop-filter: blur(18px);
        }
        .project-card:hover {
            transform: translateY(-4px);
            border-color: rgba(251, 191, 36, 0.48);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.55);
        }
        .proj-banner {
            height: 118px;
            border-radius: 13px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(circle at 85% 20%, rgba(251, 191, 36, 0.2), transparent 55%),
                linear-gradient(145deg, #1a1a22, #0e0e12);
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
        }
        .proj-dots { display: flex; gap: 5px; }
        .proj-dots span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
        }
        .proj-cat-badge {
            align-self: flex-start;
            font-family: var(--mono);
            font-size: 10px;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: var(--gold-2);
            border: 1px solid rgba(251, 191, 36, 0.28);
        }
        .proj-title {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.015em;
        }
        .proj-summary {
            font-size: 13px;
            line-height: 1.55;
            color: var(--text-secondary);
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }
        .proj-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .proj-tag {
            font-family: var(--mono);
            font-size: 10.5px;
            padding: 3px 8px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            color: rgba(230, 230, 240, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .proj-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-muted);
            padding-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }
        .proj-foot span:last-child { color: var(--gold-2); font-weight: 600; }

        /* =========================================================
           SECTION 6: CONTACT (Let's Work Together)
           ========================================================= */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            gap: 36px;
            align-items: start;
        }
        .contact-heading {
            font-size: clamp(30px, 4.4vw, 46px);
            font-weight: 700;
            letter-spacing: -0.03em;
            background: linear-gradient(180deg, #ffffff 0%, #a1a1aa 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 14px;
        }
        .contact-intro {
            font-size: 14.5px;
            line-height: 1.68;
            color: var(--text-secondary);
            margin-bottom: 24px;
        }
        .contact-items {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 26px;
        }
        .contact-row {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .contact-row:hover { color: var(--gold-2); }
        .contact-ico {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.02));
            border: 1px solid rgba(255, 255, 255, 0.16);
            display: grid;
            place-items: center;
            flex-shrink: 0;
            font-family: var(--mono);
            font-size: 14px;
            color: var(--gold-2);
        }
        .contact-brand-row {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .footer-monogram {
            font-family: var(--mono);
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: rgba(255, 255, 255, 0.22);
            line-height: 1;
        }
        .footer-monogram small {
            display: block;
            font-family: var(--sans);
            font-size: 10px;
            letter-spacing: 0.34em;
            margin-top: 4px;
            padding-left: 2px;
        }
        .exp-badge-inline {
            position: static;
            transform: rotate(-6deg);
            padding: 8px 14px;
        }
        .exp-badge-inline .num { font-size: 22px; }

        .contact-form {
            background: var(--bg-elevated);
            border: 1px solid var(--glass-border);
            border-radius: 22px;
            padding: 26px;
            backdrop-filter: blur(22px);
            display: flex;
            flex-direction: column;
            gap: 14px;
            box-shadow: 0 24px 56px rgba(0, 0, 0, 0.5);
        }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 11px;
            padding: 11px 14px;
            color: #fff;
            font-family: var(--sans);
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .form-input:focus {
            border-color: var(--gold-2);
            background: rgba(255, 255, 255, 0.08);
        }
        textarea.form-input { resize: vertical; min-height: 112px; }

        .db-status-note {
            font-size: 11.5px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 2px;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: {{ $backendOnline ? '#22c55e' : '#f59e0b' }};
            box-shadow: 0 0 8px {{ $backendOnline ? '#22c55e' : '#f59e0b' }};
        }

        /* Project Detail Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 80;
            background: rgba(0, 0, 0, 0.78);
            backdrop-filter: blur(14px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            width: min(640px, 100%);
            max-height: 90vh;
            overflow-y: auto;
            background: #141418;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.8);
            position: relative;
        }
        .modal-close {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            display: grid;
            place-items: center;
        }
        .modal-close:hover { background: rgba(255, 255, 255, 0.14); }
        .modal-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 18px 0;
            padding: 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(18px);
            z-index: 95;
            background: rgba(22, 22, 27, 0.94);
            color: #fff;
            border: 1px solid rgba(251, 191, 36, 0.45);
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.55);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.22s ease, transform 0.22s ease;
        }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        @media (max-width: 900px) {
            .slide-dots { display: none; }
            .projects-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .rings-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .about-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .contact-grid { grid-template-columns: 1fr; }
            .collage-grid { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
            .collage-tile.t1 { grid-row: span 1; }
            .collage-tile.t4 { grid-column: span 2; flex-direction: column; align-items: flex-start; }
        }
        /* Interactive Vector Wordmark (Sao Panha) — Originkit WebGL shader style */
        .vw-stage {
            position: relative;
            width: 100%;
            max-width: 1080px;
            height: clamp(190px, 24vw, 300px);
            margin: 18px auto 0;
            overflow: hidden;
            cursor: crosshair;
            user-select: none;
        }
        .vw-stage canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
        }
        .vw-label {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.08em;
            color: rgba(251, 191, 36, 0.78);
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.9);
            will-change: transform;
        }
        .vw-fallback {
            display: none;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            font-size: clamp(46px, 10vw, 136px);
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(180deg, #ffffff 0%, #9ca3af 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .vw-stage.no-gl .vw-fallback { display: flex; }
        .vw-stage.no-gl canvas, .vw-stage.no-gl .vw-label { display: none; }

        /* Developer Infinite Marquee Ticker Ribbon */
        .dev-marquee {
            position: relative;
            z-index: 2;
            padding: 24px 0;
            background: rgba(9, 9, 11, 0.72);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
            cursor: default;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .dev-marquee::before,
        .dev-marquee::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            width: 128px;
            z-index: 3;
            pointer-events: none;
        }
        .dev-marquee::before {
            left: 0;
            background: linear-gradient(90deg, var(--bg-deep) 0%, transparent 100%);
        }
        .dev-marquee::after {
            right: 0;
            background: linear-gradient(270deg, var(--bg-deep) 0%, transparent 100%);
        }
        .dev-marquee-track {
            display: flex;
            align-items: center;
            width: max-content;
            gap: 52px;
            padding-right: 52px;
            animation: devMarqueeScroll 30s linear infinite;
            will-change: transform;
        }
        .dev-marquee:hover .dev-marquee-track {
            animation-play-state: paused;
        }
        @keyframes devMarqueeScroll {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .marquee-item {
            display: inline-flex;
            align-items: center;
            gap: 20px;
            white-space: nowrap;
            user-select: none;
        }
        .marquee-glyph {
            font-family: var(--mono);
            font-size: 16px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.14);
            transition: color 0.5s ease, text-shadow 0.5s ease, transform 0.5s ease;
        }
        .marquee-label {
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.42em;
            color: rgba(255, 255, 255, 0.24);
            transition: color 0.5s ease, text-shadow 0.5s ease;
        }
        .marquee-item:hover .marquee-glyph {
            color: var(--gold-2);
            text-shadow: 0 0 14px rgba(251, 191, 36, 0.55);
            transform: scale(1.1);
        }
        .marquee-item:hover .marquee-label {
            color: #ffffff;
            text-shadow: 0 0 18px rgba(255, 255, 255, 0.28);
        }

        @media (max-width: 600px) {
            section { padding: 92px 18px 56px; }
            .dev-marquee::before, .dev-marquee::after { width: 52px; }
            .dev-marquee-track { gap: 34px; padding-right: 34px; }
            .nav-link { padding: 6px 10px; font-size: 12px; }
            .projects-grid { grid-template-columns: 1fr; }
            .why-two-col { grid-template-columns: 1fr; }
            .form-row-2 { grid-template-columns: 1fr; }
            .exp-badge { right: 0; top: 18px; padding: 7px 12px; }
            .exp-badge .num { font-size: 20px; }
            .folder-stage { height: 250px; margin-top: 28px; }
            .folder-front { height: 178px; }
            .wireframe-strip svg { width: 42px; height: 42px; }
        }
    </style>
</head>
<body>
    <!-- Shared SVG Gradients -->
    <svg width="0" height="0" style="position:absolute;">
        <defs>
            <linearGradient id="goldRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#fde047"/>
                <stop offset="55%" stop-color="#fbbf24"/>
                <stop offset="100%" stop-color="#d97706"/>
            </linearGradient>
            <linearGradient id="silverGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="100%" stop-color="#8b8b96"/>
            </linearGradient>
        </defs>
    </svg>

    <div class="bg-halftone"></div>
    <canvas id="codeStreamBg" class="code-stream-bg" aria-hidden="true"></canvas>
    <div class="bg-planes">
        <div class="bg-plane p1"></div>
        <div class="bg-plane p2"></div>
    </div>

    <!-- Floating Centered Navigation -->
    <header class="topbar">
        <nav class="nav-links" aria-label="Main navigation">
            <a href="#home" class="nav-link active" data-section="home">Home</a>
            <a href="#about" class="nav-link" data-section="about">About me</a>
            <a href="#why" class="nav-link" data-section="why">Why me</a>
            <a href="#projects" class="nav-link" data-section="projects">Projects</a>
            <a href="#contact" class="nav-link" data-section="contact">Contact</a>
        </nav>
    </header>

    <!-- Slide Indicator Dots -->
    <aside class="slide-dots" aria-label="Section indicators">
        <button class="slide-dot active" data-target="home" title="Home"></button>
        <button class="slide-dot" data-target="about" title="About me"></button>
        <button class="slide-dot" data-target="skills" title="Tech Stack"></button>
        <button class="slide-dot" data-target="why" title="Why me"></button>
        <button class="slide-dot" data-target="projects" title="Projects"></button>
        <button class="slide-dot" data-target="contact" title="Contact"></button>
    </aside>

    <!-- ==================== 1. HOME / HERO ==================== -->
    <section id="home" class="hero">
        <div class="hero-inner reveal visible">
            <!-- Left Column: True Transparent Portrait Cutout with Angled Gold Slash -->
            <div class="hero-portrait-col">
                <div class="hero-portrait-ring" aria-hidden="true"></div>
                <img class="hero-portrait-img" src="/images/profile.png" alt="Sao Panha">
                <div class="hero-portrait-slash" aria-hidden="true"></div>
                <div class="hero-portrait-tag">
                    <span class="dot"></span>
                    <span>&lt;/&gt; Full-Stack Dev</span>
                </div>
            </div>

            <!-- Right Column: Headline + 3D Frosted Glass Folder -->
            <div class="hero-content-col">
                <div class="hero-eyebrow">Explore my</div>
                <div class="hero-role">Full-Stack Developer</div>
                <div class="hero-wordmark-row">
                    <h1 class="hero-wordmark">Portfoli</h1>
                    <div class="hero-gold-seal" aria-hidden="true"><span>&lt;/&gt;</span></div>
                </div>

                <!-- 3D Frosted Glass Folder Visual -->
                <div class="folder-stage">
                <div class="folder-back"></div>

                <div class="folder-sheet s1">
                    <div>// app.controller.php</div>
                    <div class="sheet-line" style="width:72%;"></div>
                    <div class="sheet-line" style="width:55%;"></div>
                    <div class="sheet-line" style="width:84%;"></div>
                    <div class="sheet-line" style="width:42%;"></div>
                </div>

                <div class="folder-sheet s2">
                    <div><strong>GET</strong> /api/projects</div>
                    <div class="sheet-line" style="width:88%;"></div>
                    <div class="sheet-line" style="width:66%;"></div>
                    <div class="sheet-line" style="width:78%;"></div>
                    <div class="sheet-line" style="width:50%;"></div>
                </div>

                <div class="folder-sheet s3">
                    <div>$ docker compose up</div>
                    <div class="sheet-line" style="width:74%;"></div>
                    <div class="sheet-line" style="width:60%;"></div>
                    <div class="sheet-line" style="width:82%;"></div>
                </div>

                <div class="exp-badge">
                    <span class="num">5+</span>
                    <span class="lbl">Years Experience</span>
                </div>

                <div class="folder-front">
                    <div class="folder-brand">
                        <div class="folder-brand-mark">&lt;/&gt;</div>
                        <div class="folder-brand-sub">DEV STUDIO</div>
                    </div>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#projects" class="btn-gold">View Projects &rarr;</a>
                <a href="#contact" class="btn-ghost">Let's Work Together</a>
            </div>
            </div> <!-- /.hero-content-col -->
        </div>

        <!-- Interactive WebGL Vector Wordmark: SAO PANHA -->
        <div class="vw-stage" id="vectorWordmarkHost" aria-label="Sao Panha">
            <canvas id="vectorWordmarkCanvas"></canvas>
            <div class="vw-label" id="vwLabel0"></div>
            <div class="vw-label" id="vwLabel1"></div>
            <div class="vw-label" id="vwLabel2"></div>
            <div class="vw-fallback">SAO PANHA</div>
        </div>

        <div class="hero-footer-bar">
            <span><strong>Sao Panha</strong> &mdash; Full-Stack Developer</span>
            <span>2026</span>
        </div>
    </section>

    <!-- Infinite Developer Stack Marquee Ribbon -->
    <div class="dev-marquee" aria-label="Developer technologies marquee">
        <div class="dev-marquee-track">
            <!-- Set 1 -->
            <div class="marquee-item"><span class="marquee-glyph">&lt;/&gt;</span><span class="marquee-label">Laravel</span></div>
            <div class="marquee-item"><span class="marquee-glyph">{ }</span><span class="marquee-label">PHP 8.2</span></div>
            <div class="marquee-item"><span class="marquee-glyph">◈</span><span class="marquee-label">PostgreSQL</span></div>
            <div class="marquee-item"><span class="marquee-glyph">⬡</span><span class="marquee-label">Docker</span></div>
            <div class="marquee-item"><span class="marquee-glyph">&gt;_</span><span class="marquee-label">Linux</span></div>
            <div class="marquee-item"><span class="marquee-glyph">λ</span><span class="marquee-label">TypeScript</span></div>
            <div class="marquee-item"><span class="marquee-glyph">⚛</span><span class="marquee-label">React</span></div>
            <div class="marquee-item"><span class="marquee-glyph">✦</span><span class="marquee-label">REST API</span></div>
            <div class="marquee-item"><span class="marquee-glyph">⌘</span><span class="marquee-label">Redis</span></div>
            <div class="marquee-item"><span class="marquee-glyph">⎇</span><span class="marquee-label">Git</span></div>
            <!-- Set 2 (duplicate for seamless infinite loop) -->
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">&lt;/&gt;</span><span class="marquee-label">Laravel</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">{ }</span><span class="marquee-label">PHP 8.2</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">◈</span><span class="marquee-label">PostgreSQL</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">⬡</span><span class="marquee-label">Docker</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">&gt;_</span><span class="marquee-label">Linux</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">λ</span><span class="marquee-label">TypeScript</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">⚛</span><span class="marquee-label">React</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">✦</span><span class="marquee-label">REST API</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">⌘</span><span class="marquee-label">Redis</span></div>
            <div class="marquee-item" aria-hidden="true"><span class="marquee-glyph">⎇</span><span class="marquee-label">Git</span></div>
        </div>
    </div>

    <!-- ==================== 2. ABOUT ME ==================== -->
    <section id="about">
        <div class="container reveal">
            <div class="section-head">
                <div class="about-avatar">
                    <img src="/images/profile.png" alt="Sao Panha">
                </div>
                <h2 class="section-title">About Me</h2>
            </div>

            <div class="about-copy">
                <p>
                    I am <strong>Sao Panha</strong>, a Full-Stack Software Developer dedicated to turning complex ideas into fast, reliable, and well-crafted digital products. With hands-on experience across backend architecture, database engineering, APIs, and modern frontend interfaces, I help individuals and businesses build web applications that perform cleanly at scale.
                </p>
                <p>
                    My journey as a developer began with curiosity about how systems talk to each other behind the screen. Over the years, that curiosity grew into deep proficiency in <strong>PHP / Laravel</strong>, <strong>JavaScript / TypeScript</strong>, <strong>PostgreSQL</strong>, and containerized workflows with <strong>Docker Compose</strong>.
                </p>
                <p>
                    What sets me apart is my belief that great engineering goes beyond writing code that merely works — it is about clarity, maintainability, security, and solving real user problems. Every endpoint, SQL query, and UI component is designed intentionally to stay fast, predictable, and easy to evolve.
                </p>
                <p>
                    When I am not shipping features, I invest time sharpening system design skills, exploring modern tooling, refining interface aesthetics, and building practical open-source utilities.
                </p>
            </div>

            <div class="about-stats">
                <div class="stat-box">
                    <div class="stat-num">5+</div>
                    <div class="stat-lbl">Years Coding</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">25+</div>
                    <div class="stat-lbl">Shipped Projects</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">100%</div>
                    <div class="stat-lbl">Docker Ready</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">24/7</div>
                    <div class="stat-lbl">Reliability Mindset</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 3. TECH STACK ==================== -->
    <section id="skills">
        <div class="container reveal">
            <div class="section-head">
                <div class="metallic-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="16 18 22 12 16 6"></polyline>
                        <polyline points="8 6 2 12 8 18"></polyline>
                    </svg>
                </div>
                <h2 class="section-title">Tech Stack</h2>
            </div>

            <div class="rings-grid" id="ringsGrid">
                <div class="ring-card" data-pct="92">
                    <div class="ring-wrap">
                        <svg class="ring-svg" viewBox="0 0 120 120">
                            <circle class="ring-track" cx="60" cy="60" r="55"></circle>
                            <circle class="ring-progress" cx="60" cy="60" r="55"></circle>
                        </svg>
                        <div class="ring-inner-icon" style="color:#f87171;">LV</div>
                    </div>
                    <div class="ring-label">PHP &amp; Laravel</div>
                    <div class="ring-pct">92%</div>
                </div>

                <div class="ring-card" data-pct="88">
                    <div class="ring-wrap">
                        <svg class="ring-svg" viewBox="0 0 120 120">
                            <circle class="ring-track" cx="60" cy="60" r="55"></circle>
                            <circle class="ring-progress" cx="60" cy="60" r="55"></circle>
                        </svg>
                        <div class="ring-inner-icon" style="color:#fbbf24;">JS</div>
                    </div>
                    <div class="ring-label">JavaScript / TS</div>
                    <div class="ring-pct">88%</div>
                </div>

                <div class="ring-card" data-pct="86">
                    <div class="ring-wrap">
                        <svg class="ring-svg" viewBox="0 0 120 120">
                            <circle class="ring-track" cx="60" cy="60" r="55"></circle>
                            <circle class="ring-progress" cx="60" cy="60" r="55"></circle>
                        </svg>
                        <div class="ring-inner-icon" style="color:#60a5fa;">PG</div>
                    </div>
                    <div class="ring-label">PostgreSQL</div>
                    <div class="ring-pct">86%</div>
                </div>

                <div class="ring-card" data-pct="82">
                    <div class="ring-wrap">
                        <svg class="ring-svg" viewBox="0 0 120 120">
                            <circle class="ring-track" cx="60" cy="60" r="55"></circle>
                            <circle class="ring-progress" cx="60" cy="60" r="55"></circle>
                        </svg>
                        <div class="ring-inner-icon" style="color:#38bdf8;">DK</div>
                    </div>
                    <div class="ring-label">Docker &amp; Linux</div>
                    <div class="ring-pct">82%</div>
                </div>
            </div>

            <p class="stack-bio">
                With strong experience across modern web engineering, I combine backend reliability with clean, responsive UI craftsmanship. Using <strong>PHP &amp; Laravel</strong>, I build structured REST APIs and scalable business logic. With <strong>PostgreSQL</strong>, I design normalized schemas, fast indexes, and safe transactions. <strong>JavaScript / TypeScript</strong> powers crisp interactive frontends, while <strong>Docker Compose</strong> guarantees consistent, reproducible deployments from local development to production.
            </p>

            <div class="skill-pills">
                <span class="skill-pill">REST APIs</span>
                <span class="skill-pill">React</span>
                <span class="skill-pill">Node.js</span>
                <span class="skill-pill">Blade &amp; Tailwind</span>
                <span class="skill-pill">Redis</span>
                <span class="skill-pill">Git &amp; GitHub</span>
                <span class="skill-pill">CI/CD</span>
                <span class="skill-pill">Supabase</span>
                <span class="skill-pill">Nginx / Apache</span>
                <span class="skill-pill">UI/UX Polish</span>
            </div>

            <div class="wireframe-strip" aria-hidden="true">
                <svg viewBox="0 0 64 64"><polyline points="20 18 8 32 20 46"/><polyline points="44 18 56 32 44 46"/><line x1="36" y1="12" x2="28" y2="52"/></svg>
                <svg viewBox="0 0 64 64"><rect x="10" y="14" width="44" height="36" rx="6"/><polyline points="18 26 26 32 18 38"/><line x1="30" y1="38" x2="44" y2="38"/></svg>
                <svg viewBox="0 0 64 64"><ellipse cx="32" cy="18" rx="18" ry="7"/><path d="M14 18v14c0 3.8 8 7 18 7s18-3.2 18-7V18"/><path d="M14 32v14c0 3.8 8 7 18 7s18-3.2 18-7V32"/></svg>
                <svg viewBox="0 0 64 64"><circle cx="20" cy="16" r="5"/><circle cx="20" cy="48" r="5"/><circle cx="44" cy="24" r="5"/><line x1="20" y1="21" x2="20" y2="43"/><path d="M44 29c0 11-24 4-24 14"/></svg>
            </div>
        </div>
    </section>

    <!-- ==================== 4. WHY ME ==================== -->
    <section id="why">
        <div class="container reveal">
            <div class="section-head">
                <div class="about-avatar">
                    <img src="/images/profile.png" alt="Sao Panha">
                </div>
                <h2 class="section-title">Why me</h2>
            </div>

            <div class="why-list">
                <div class="why-item">
                    <div class="why-title">Experience</div>
                    <div class="why-strong">5+ Years of Software Development Experience</div>
                    <div class="why-desc">Delivering full-stack web platforms, APIs, dashboards, and containerized services built for real-world users.</div>
                </div>

                <div class="why-item">
                    <div class="why-title">Problem-Solving Architecture</div>
                    <div class="why-desc">I don't just write code that runs today.<br>I architect systems that solve business problems, scale smoothly, and stay easy to maintain.</div>
                </div>

                <div class="why-item">
                    <div class="why-title">Attention to Detail</div>
                    <div class="why-desc">From clean database constraints and error handling to pixel-accurate responsive layouts, every layer is built with precision.</div>
                </div>

                <div class="why-two-col">
                    <div class="why-item">
                        <div class="why-title">Versatility</div>
                        <div class="why-strong" style="font-size:13.5px; color:var(--text-secondary);">Experienced in:</div>
                        <ul class="why-bullets">
                            <li>Full-Stack Web Applications</li>
                            <li>RESTful API Engineering</li>
                            <li>Database Schema &amp; Tuning</li>
                            <li>Docker &amp; Deployment</li>
                            <li>Responsive UI/UX Systems</li>
                            <li>Third-Party API Integrations</li>
                        </ul>
                    </div>

                    <div class="why-item">
                        <div class="why-title">Technical Expertise</div>
                        <div class="why-strong" style="font-size:13.5px; color:var(--text-secondary);">Proficient in:</div>
                        <ul class="why-bullets">
                            <li>PHP / Laravel</li>
                            <li>JavaScript / TypeScript</li>
                            <li>PostgreSQL / MySQL</li>
                            <li>Docker / Linux</li>
                            <li>HTML5 / CSS3 / Blade</li>
                            <li>Git &amp; Modern Workflows</li>
                        </ul>
                    </div>
                </div>

                <div class="why-item">
                    <div class="why-title">Reliability</div>
                    <div class="why-desc">Committed to clear communication, realistic timelines, clean documentation, and shipping software you can depend on.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 5. PROJECTS ==================== -->
    <section id="projects">
        <div class="container reveal">
            <div class="projects-top">
                <div>
                    <div class="section-eyebrow">Featured Work</div>
                    <h2 class="section-title">Developer Projects</h2>
                </div>
                <div class="filter-row" id="filterRow">
                    <button class="filter-pill active" data-category="All">All</button>
                    <button class="filter-pill" data-category="Full-Stack">Full-Stack</button>
                    <button class="filter-pill" data-category="Backend / API">Backend / API</button>
                    <button class="filter-pill" data-category="UI / Frontend">UI / Frontend</button>
                </div>
            </div>

            <!-- Featured Spotlight Collage Card -->
            <div class="spotlight-card" id="spotlightCard"></div>

            <!-- Dynamic Projects Grid -->
            <div class="projects-grid" id="projectsGrid"></div>
        </div>
    </section>

    <!-- ==================== 6. CONTACT ==================== -->
    <section id="contact">
        <div class="container reveal">
            <div class="contact-grid">
                <div>
                    <h2 class="contact-heading">Let's Work Together</h2>
                    <p class="contact-intro">
                        Have a project in mind or need a developer to bring your idea to life? I'd love to hear from you. Whether it's a web application, backend API, database architecture, or full Docker deployment, I'm ready to build solutions that make an impact.
                    </p>
                    <p class="contact-intro" style="margin-top:-10px;">
                        Feel free to reach out to discuss your project, request a quote, or simply say hello.
                    </p>

                    <div class="contact-items">
                        <a href="mailto:saopanha@gmail.com" class="contact-row">
                            <span class="contact-ico">@</span>
                            <span>saopanha@gmail.com</span>
                        </a>
                        <a href="tel:+85516220913" class="contact-row">
                            <span class="contact-ico">#</span>
                            <span>+855 16 220 913</span>
                        </a>
                        <a href="https://github.com/Panhacha" target="_blank" rel="noopener" class="contact-row">
                            <span class="contact-ico">&lt;/&gt;</span>
                            <span>chanro7080@gmail.com/Panha</span>
                        </a>
                    </div>

                    <div style="font-size:13px; color:var(--text-secondary);">
                        Find me on <strong style="color:#fff;">GitHub, LinkedIn &amp; Telegram @Panhacha</strong>
                    </div>

                    <div class="contact-brand-row">
                        <div class="footer-monogram">
                            &lt;/&gt;
                            <small>DEV STUDIO</small>
                        </div>
                        <div class="exp-badge exp-badge-inline">
                            <span class="num">5+</span>
                            <span class="lbl">Years Experience</span>
                        </div>
                    </div>
                </div>

                <form class="contact-form" id="contactForm">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="cName">Your Name</label>
                            <input class="form-input" id="cName" type="text" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="cEmail">Email Address</label>
                            <input class="form-input" id="cEmail" type="email" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cSubject">Subject</label>
                        <input class="form-input" id="cSubject" type="text" placeholder="Full-Stack Web Application">
                    </div>
                    <div class="form-group">
                        <label for="cMessage">Message</label>
                        <textarea class="form-input" id="cMessage" placeholder="Tell me about your project, goals, and timeline..." required></textarea>
                    </div>
                    <button type="submit" class="btn-gold" id="submitContactBtn" style="justify-content:center; width:100%;">
                        Send Message &rarr;
                    </button>
                    <div class="db-status-note">
                        <span class="status-dot"></span>
                        <span>{{ $backendOnline ? 'Connected to PostgreSQL backend API' : 'Fallback preview mode — start Docker to save messages' }}</span>
                    </div>
                </form>
            </div>

            <div class="wireframe-strip" style="margin-top:52px;" aria-hidden="true">
                <svg viewBox="0 0 64 64"><polyline points="20 18 8 32 20 46"/><polyline points="44 18 56 32 44 46"/><line x1="36" y1="12" x2="28" y2="52"/></svg>
                <svg viewBox="0 0 64 64"><rect x="10" y="14" width="44" height="36" rx="6"/><polyline points="18 26 26 32 18 38"/><line x1="30" y1="38" x2="44" y2="38"/></svg>
                <svg viewBox="0 0 64 64"><ellipse cx="32" cy="18" rx="18" ry="7"/><path d="M14 18v14c0 3.8 8 7 18 7s18-3.2 18-7V18"/><path d="M14 32v14c0 3.8 8 7 18 7s18-3.2 18-7V32"/></svg>
                <svg viewBox="0 0 64 64"><circle cx="20" cy="16" r="5"/><circle cx="20" cy="48" r="5"/><circle cx="44" cy="24" r="5"/><line x1="20" y1="21" x2="20" y2="43"/><path d="M44 29c0 11-24 4-24 14"/></svg>
            </div>
        </div>
    </section>

    <!-- Project Detail Modal -->
    <div class="modal-backdrop" id="projectModal" onclick="if(event.target === this) closeProjectModal()">
        <div class="modal-box">
            <button class="modal-close" onclick="closeProjectModal()" aria-label="Close">&times;</button>
            <div class="proj-cat-badge" id="mCategory" style="margin-bottom:10px;">Full-Stack</div>
            <h3 id="mTitle" style="font-size:26px; font-weight:700; letter-spacing:-0.02em; margin-bottom:10px;">Project Title</h3>
            <p id="mDescription" style="font-size:14.5px; line-height:1.7; color:var(--text-secondary);"></p>

            <div class="modal-meta-grid">
                <div>
                    <div class="meta-lbl">Client / Organization</div>
                    <div class="meta-val" id="mClient">—</div>
                </div>
                <div>
                    <div class="meta-lbl">Year</div>
                    <div class="meta-val" id="mYear">2026</div>
                </div>
                <div style="grid-column: span 2;">
                    <div class="meta-lbl">Industry &amp; Scope</div>
                    <div class="meta-val" id="mIndustry" style="font-weight:500; font-size:13.5px;">—</div>
                </div>
            </div>

            <div style="margin-bottom:22px;">
                <div class="meta-lbl" style="margin-bottom:8px;">Tech Stack</div>
                <div class="proj-tags" id="mTags"></div>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a id="mLive" href="#" target="_blank" rel="noopener" class="btn-gold">Live Demo &nearr;</a>
                <a id="mRepo" href="#" target="_blank" rel="noopener" class="btn-ghost">Source Code &lt;/&gt;</a>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        const initialProjects = @json($projects);
        let projects = Array.isArray(initialProjects) ? initialProjects : [];
        let toastTimer = null;

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, s => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[s]));
        }

        function showToast(msg) {
            const el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.add('show');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.remove('show'), 2800);
        }

        function renderSpotlight(proj) {
            const box = document.getElementById('spotlightCard');
            if (!proj) {
                box.style.display = 'none';
                return;
            }
            box.style.display = 'block';
            const stackPreview = (proj.tech_stack || []).slice(0, 4).map(t => `'${escapeHtml(t)}'`).join(', ');
            box.innerHTML = `
                <div class="collage-grid">
                    <div class="collage-tile t1">
                        <div class="tile-tag">Architecture</div>
                        <div class="mini-code"><span class="kw">service</span>: <span class="str">"${escapeHtml(proj.title)}"</span>
<span class="kw">category</span>: <span class="str">"${escapeHtml(proj.category)}"</span>
<span class="kw">stack</span>: [${stackPreview}]
<span class="kw">status</span>: <span class="str">"production-ready"</span>
<span class="dim">// Built with clean separation</span>
<span class="dim">// &amp; containerized deployment</span></div>
                        <div style="font-size:11px; color:var(--text-muted); font-family:var(--mono);">docker-compose.yml &bull; ${escapeHtml(proj.year)}</div>
                    </div>
                    <div class="collage-tile t2">
                        <div class="tile-tag">Spotlight</div>
                        <div style="font-size:22px; font-weight:800; letter-spacing:-0.025em; line-height:1.15;">${escapeHtml(proj.title)}</div>
                        <div style="font-size:12px; color:var(--text-secondary);">${escapeHtml(proj.client_name)}</div>
                    </div>
                    <div class="collage-tile t3">
                        <div class="tile-tag">API Layer</div>
                        <div class="mini-code"><span class="kw">GET</span> /api/projects
<span class="str">200 OK</span> &bull; JSON
<span class="dim">PostgreSQL PDO</span></div>
                    </div>
                    <div class="collage-tile t4">
                        <div style="flex:1; min-width:0;">
                            <div class="tile-tag" style="margin-bottom:6px;">Summary</div>
                            <div style="font-size:13.5px; line-height:1.55; color:rgba(240,240,248,0.86);">${escapeHtml(proj.summary)}</div>
                        </div>
                        <button class="btn-gold" style="flex-shrink:0;" onclick="openProjectModal(${Number(proj.id)})">Case Study &rarr;</button>
                    </div>
                </div>
                <div class="spotlight-meta">
                    <div>
                        <div class="meta-lbl">Client / Project Name:</div>
                        <div class="meta-val">${escapeHtml(proj.client_name)}</div>
                    </div>
                    <div>
                        <div class="meta-lbl">Industry &amp; Scope:</div>
                        <div class="meta-val" style="font-weight:500; font-size:13.5px; color:rgba(235,235,245,0.82);">${escapeHtml(proj.industry)}</div>
                    </div>
                </div>
            `;
        }

        function renderProjects(list) {
            const grid = document.getElementById('projectsGrid');
            grid.innerHTML = '';

            const featured = list.find(p => p.is_featured) || list[0] || null;
            renderSpotlight(featured);

            if (!list.length) {
                grid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:36px; color:var(--text-secondary);">No projects found in this category.</div>`;
                return;
            }

            list.forEach(p => {
                const tagsHtml = (p.tech_stack || []).slice(0, 4).map(t => `<span class="proj-tag">${escapeHtml(t)}</span>`).join('');
                const card = document.createElement('article');
                card.className = 'project-card';
                card.onclick = () => openProjectModal(p.id);
                card.innerHTML = `
                    <div class="proj-banner">
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div class="proj-dots"><span></span><span></span><span></span></div>
                            <span style="font-family:var(--mono); font-size:11px; color:rgba(255,255,255,0.45);">${escapeHtml(p.year)}</span>
                        </div>
                        <span class="proj-cat-badge">${escapeHtml(p.category)}</span>
                    </div>
                    <h3 class="proj-title">${escapeHtml(p.title)}</h3>
                    <p class="proj-summary">${escapeHtml(p.summary)}</p>
                    <div class="proj-tags">${tagsHtml}</div>
                    <div class="proj-foot">
                        <span>${escapeHtml(p.client_name)}</span>
                        <span>Details &rarr;</span>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function openProjectModal(id) {
            const p = projects.find(x => Number(x.id) === Number(id));
            if (!p) return;
            document.getElementById('mCategory').textContent = p.category;
            document.getElementById('mTitle').textContent = p.title;
            document.getElementById('mDescription').textContent = p.description || p.summary;
            document.getElementById('mClient').textContent = p.client_name || 'Personal Project';
            document.getElementById('mYear').textContent = p.year || '2026';
            document.getElementById('mIndustry').textContent = p.industry || 'Software Engineering';
            document.getElementById('mTags').innerHTML = (p.tech_stack || []).map(t => `<span class="proj-tag">${escapeHtml(t)}</span>`).join('');
            document.getElementById('mLive').href = p.live_url || '#';
            document.getElementById('mRepo').href = p.repo_url || '#';
            document.getElementById('projectModal').classList.add('open');
        }

        function closeProjectModal() {
            document.getElementById('projectModal').classList.remove('open');
        }

        // Category Filter
        document.querySelectorAll('.filter-pill').forEach(btn => {
            btn.addEventListener('click', async () => {
                document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const category = btn.dataset.category;

                try {
                    const url = category === 'All'
                        ? '/api/projects'
                        : '/api/projects?category=' + encodeURIComponent(category);
                    const res = await fetch(url);
                    const json = await res.json();
                    if (json && Array.isArray(json.data)) {
                        projects = category === 'All' ? json.data : mergeProjects(projects, json.data);
                        renderProjects(json.data);
                        return;
                    }
                } catch (_) {}

                const filtered = category === 'All'
                    ? initialProjects
                    : initialProjects.filter(p => p.category.toLowerCase() === category.toLowerCase());
                renderProjects(filtered);
            });
        });

        function mergeProjects(existing, incoming) {
            const map = new Map(existing.map(item => [Number(item.id), item]));
            incoming.forEach(item => map.set(Number(item.id), item));
            return Array.from(map.values());
        }

        // Contact Form Submit -> Laravel -> PHP Backend -> PostgreSQL
        document.getElementById('contactForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitContactBtn');
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.textContent = 'Sending...';

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                const payload = {
                    name: document.getElementById('cName').value.trim(),
                    email: document.getElementById('cEmail').value.trim(),
                    subject: document.getElementById('cSubject').value.trim(),
                    message: document.getElementById('cMessage').value.trim(),
                };
                const res = await fetch('/api/contact', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();
                if (res.ok && json.status === 'success') {
                    showToast(json.message || 'Message sent successfully!');
                    e.target.reset();
                } else {
                    showToast(json.message || 'Unable to send message.');
                }
            } catch (_) {
                showToast('Connection failed. Please start Docker backend first.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });

        // Scroll Reveal & Gold Progress Ring Animation
        const ringCircumference = 2 * Math.PI * 55;
        let ringsAnimated = false;

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    if (entry.target.closest('#skills') && !ringsAnimated) {
                        ringsAnimated = true;
                        document.querySelectorAll('.ring-card').forEach(card => {
                            const pct = Number(card.dataset.pct) || 80;
                            const circle = card.querySelector('.ring-progress');
                            circle.style.strokeDashoffset = ringCircumference * (1 - pct / 100);
                        });
                    }
                }
            });
        }, { threshold: 0.16 });

        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Scroll-Spy for Top Navbar & Side Dots
        const sections = ['home', 'about', 'skills', 'why', 'projects', 'contact'];
        const navMap = { home: 'home', about: 'about', skills: 'about', why: 'why', projects: 'projects', contact: 'contact' };

        const spyObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    const navKey = navMap[id] || 'home';
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.toggle('active', link.dataset.section === navKey);
                    });
                    document.querySelectorAll('.slide-dot').forEach(dot => {
                        dot.classList.toggle('active', dot.dataset.target === id);
                    });
                }
            });
        }, { rootMargin: '-40% 0px -45% 0px' });

        sections.forEach(id => {
            const el = document.getElementById(id);
            if (el) spyObserver.observe(el);
        });

        document.querySelectorAll('.slide-dot').forEach(dot => {
            dot.addEventListener('click', () => {
                const target = document.getElementById(dot.dataset.target);
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeProjectModal();
        });

        // Initial render
        renderProjects(projects);

        // =========================================================
        // Interactive WebGL Vector Wordmark for "SAO PANHA"
        // (Exact two-channel solid/dotted atlas + 3-handle rig)
        // =========================================================
        (function initVectorWordmark() {
            const host = document.getElementById('vectorWordmarkHost');
            const canvas = document.getElementById('vectorWordmarkCanvas');
            const labelEls = [
                document.getElementById('vwLabel0'),
                document.getElementById('vwLabel1'),
                document.getElementById('vwLabel2'),
            ];
            if (!host || !canvas) return;

            const TEXT = 'SAO PANHA';
            const MAX_DPR = 2;
            const MAX_TEX = 4096;
            const HANDLES = 3;
            const CELL_ASPECT = 0.6;
            const DRIFT_X = 0.08;
            const DRIFT_Y = 0.04;
            const DRIFT_RATE = 1.3;
            const DRIFT_RATE_Y = 1.3 * 1.3;
            const SWEEP_RATE = 0.5;
            const SWEEP_BAND = 0.34;
            const RESNAP = 0.2;
            const DAMP_REF = 20;
            const LABEL_MAX = 0.68;
            const DOT_DIAMETER = 4 / 440;
            const DOT_PITCH = 12 / 440;
            const SPREAD = 27; // % of screen width
            const DAMPING = 60;
            const REACH_FRAC = 0.24;

            const clamp = (x, a, b) => (x < a ? a : x > b ? b : x);
            const fract = (x) => x - Math.floor(x);

            const attrs = {
                alpha: true,
                antialias: false,
                depth: false,
                stencil: false,
                premultipliedAlpha: true,
                powerPreference: 'high-performance',
            };
            const gl = canvas.getContext('webgl2', attrs) || canvas.getContext('webgl', attrs);
            if (!gl) {
                host.classList.add('no-gl');
                return;
            }
            const isGL2 = typeof WebGL2RenderingContext !== 'undefined' && gl instanceof WebGL2RenderingContext;

            const VERT = `
                attribute vec2 aPos;
                varying vec2 vUv;
                void main() {
                    vUv = aPos * 0.5 + 0.5;
                    gl_Position = vec4(aPos, 0.0, 1.0);
                }
            `;

            const FRAG = `
                precision highp float;
                uniform sampler2D uMap;
                uniform vec2 uRes;
                uniform vec2 uAtlas;
                uniform vec2 uPtr;
                uniform float uReach;
                uniform vec3 uText;
                uniform vec3 uShade;
                uniform vec4 uAccent;
                uniform vec2 uV0;
                uniform vec2 uV1;
                uniform vec2 uV2;
                uniform float uHalf;
                varying vec2 vUv;

                float hash(vec2 p) {
                    return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453);
                }

                vec2 blurRG(vec2 uv, float e) {
                    vec4 sum = vec4(0.0);
                    for (int i = 0; i < 6; i++) {
                        float fi = float(i);
                        float th = radians(fi / 6.0 * 360.0);
                        vec2 dir = vec2(cos(th), sin(th));
                        vec2 off = dir * (hash(vec2(fi, uv.x + uv.y)) + e);
                        sum += texture2D(uMap, uv + off * e);
                    }
                    return (sum / 6.0).rg;
                }

                vec2 segment(vec2 p, vec2 a, vec2 b) {
                    vec2 ab = b - a;
                    vec2 ap = p - a;
                    float t = clamp(dot(ap, ab) / max(dot(ab, ab), 1e-8), 0.0, 1.0);
                    return vec2(length(ap - ab * t), t);
                }

                float stroke(float d, float lw, float px) {
                    return 1.0 - smoothstep(lw, lw + px, d);
                }

                float dashedLine(vec2 p, vec2 a, vec2 b, float lw, float px) {
                    vec2 s = segment(p, a, b);
                    float dash = step(0.5, fract(s.y * length(b - a) * 100.0));
                    return stroke(s.x, lw, px) * dash;
                }

                float boxEdge(vec2 p, vec2 c, float h, float lw, float px) {
                    vec2 q = abs(p - c) - vec2(h);
                    float d = length(max(q, 0.0)) + min(max(q.x, q.y), 0.0);
                    return stroke(abs(d), lw, px);
                }

                void main() {
                    float aspect = uRes.x / uRes.y;
                    vec2 E = (vUv * uRes - (uRes - uAtlas) * 0.5) / uAtlas;
                    float inside = step(0.0, E.x) * step(E.x, 1.0) * step(0.0, E.y) * step(E.y, 1.0);
                    vec2 safeUv = clamp(E, 0.0, 1.0);

                    float b = clamp(1.0 - E.y * 3.5, 0.0, 1.0) * 0.008;
                    vec2 soft = blurRG(safeUv, b);
                    vec2 sharp = blurRG(safeUv, b * 0.1);

                    float d = length((vUv - uPtr) / vec2(1.0, aspect));
                    float k = 1.0 - pow(smoothstep(0.0, max(uReach, 1e-4), d), 3.0);

                    float mask = mix(soft.r, sharp.g, k) * inside;
                    vec3 fill = mix(uShade, uText, smoothstep(0.0, 1.0, E.y));

                    vec2 P = vec2(vUv.x * aspect, vUv.y);
                    float px = 1.0 / uRes.y;
                    float lw = px * 0.4;
                    float lines = max(
                        max(dashedLine(P, uV0, uV1, lw, px), dashedLine(P, uV1, uV2, lw, px)),
                        dashedLine(P, uV2, uV0, lw, px)
                    );
                    float boxes = max(
                        max(boxEdge(P, uV0, uHalf, lw, px), boxEdge(P, uV1, uHalf, lw, px)),
                        boxEdge(P, uV2, uHalf, lw, px)
                    );
                    float A = max(lines, boxes) * uAccent.a * (1.0 - vUv.y * 0.85);

                    vec4 card = vec4(fill * mask, mask);
                    vec4 comp = vec4(uAccent.rgb * A, A) + card * (1.0 - A);
                    gl_FragColor = comp * pow(clamp(E.y, 0.0, 1.0), 0.55);
                }
            `;

            function compile(vs, fs) {
                const make = (type, src) => {
                    const sh = gl.createShader(type);
                    gl.shaderSource(sh, src);
                    gl.compileShader(sh);
                    return sh;
                };
                const p = gl.createProgram();
                gl.attachShader(p, make(gl.VERTEX_SHADER, vs));
                gl.attachShader(p, make(gl.FRAGMENT_SHADER, fs));
                gl.bindAttribLocation(p, 0, 'aPos');
                gl.linkProgram(p);
                return p;
            }

            const prog = compile(VERT, FRAG);
            const U = {
                map: gl.getUniformLocation(prog, 'uMap'),
                res: gl.getUniformLocation(prog, 'uRes'),
                atlas: gl.getUniformLocation(prog, 'uAtlas'),
                ptr: gl.getUniformLocation(prog, 'uPtr'),
                reach: gl.getUniformLocation(prog, 'uReach'),
                text: gl.getUniformLocation(prog, 'uText'),
                shade: gl.getUniformLocation(prog, 'uShade'),
                accent: gl.getUniformLocation(prog, 'uAccent'),
                v0: gl.getUniformLocation(prog, 'uV0'),
                v1: gl.getUniformLocation(prog, 'uV1'),
                v2: gl.getUniformLocation(prog, 'uV2'),
                half: gl.getUniformLocation(prog, 'uHalf'),
            };

            const quad = gl.createBuffer();
            gl.bindBuffer(gl.ARRAY_BUFFER, quad);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
            gl.enableVertexAttribArray(0);
            gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);
            gl.disable(gl.BLEND);

            const tex = gl.createTexture();
            gl.bindTexture(gl.TEXTURE_2D, tex);
            gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, 1, 1, 0, gl.RGBA, gl.UNSIGNED_BYTE, new Uint8Array([0, 0, 0, 255]));
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);

            let boxW = Math.max(1, host.offsetWidth);
            let boxH = Math.max(1, host.offsetHeight);
            let boxDirty = true;
            let dpr = 1;
            let bufW = 0;
            let bufH = 0;
            let atlasRatioW = 1;
            let atlasRatioH = 1;
            let atlasKey = '';

            function drawFontPx() {
                return Math.max(36, Math.min(168, boxW * 0.145));
            }

            function buildAtlas(px) {
                const probe = document.createElement('canvas').getContext('2d');
                if (!probe) return null;
                const family = 'Inter, system-ui, sans-serif';
                const setFont = (ctx, size) => {
                    ctx.font = `800 ${size}px ${family}`;
                    try {
                        if ('letterSpacing' in ctx) ctx.letterSpacing = '-0.02em';
                    } catch (_) {}
                };
                const measure = (size) => {
                    setFont(probe, size);
                    const m = probe.measureText(TEXT);
                    const asc = m.actualBoundingBoxAscent || size * 0.8;
                    const desc = m.actualBoundingBoxDescent || size * 0.22;
                    return { w: Math.max(1, m.width), asc, desc };
                };

                let fpx = Math.max(8, px * dpr);
                let m = measure(fpx);
                let pad = fpx * 0.14;
                const over = Math.max((m.w + pad * 2) / MAX_TEX, (m.asc + m.desc + pad * 2) / MAX_TEX);
                if (over > 1) {
                    fpx = Math.max(8, fpx / over);
                    m = measure(fpx);
                    pad = fpx * 0.14;
                }

                const w = Math.max(1, Math.ceil(m.w + pad * 2));
                const h = Math.max(1, Math.ceil(m.asc + m.desc + pad * 2));
                const ac = document.createElement('canvas');
                ac.width = w;
                ac.height = h;
                const ctx = ac.getContext('2d');
                if (!ctx) return null;

                ctx.fillStyle = '#000000';
                ctx.fillRect(0, 0, w, h);
                setFont(ctx, fpx);
                ctx.textBaseline = 'alphabetic';
                ctx.textAlign = 'left';
                ctx.globalCompositeOperation = 'lighter';

                // Solid fill -> R channel
                ctx.fillStyle = '#ff0000';
                ctx.fillText(TEXT, pad, pad + m.asc);

                // Dotted vector outline -> G channel
                const block = m.asc + m.desc;
                ctx.strokeStyle = '#00ff00';
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.lineWidth = Math.max(1, block * DOT_DIAMETER);
                ctx.setLineDash([0, Math.max(2, block * DOT_PITCH)]);
                ctx.strokeText(TEXT, pad, pad + m.asc);

                const cssPerPx = px / fpx;
                return { canvas: ac, cssW: w * cssPerPx, cssH: h * cssPerPx };
            }

            function resize() {
                boxW = Math.max(1, host.offsetWidth);
                boxH = Math.max(1, host.offsetHeight);
                dpr = Math.min(MAX_DPR, window.devicePixelRatio || 1);
                const w = Math.max(1, Math.round(boxW * dpr));
                const h = Math.max(1, Math.round(boxH * dpr));
                if (w === bufW && h === bufH) return;
                bufW = w;
                bufH = h;
                canvas.width = w;
                canvas.height = h;
            }

            function rebuildAtlas() {
                const px = Math.max(8, drawFontPx());
                const atlas = buildAtlas(px);
                if (!atlas) return;
                atlasRatioW = Math.max(1e-4, atlas.cssW / px);
                atlasRatioH = Math.max(1e-4, atlas.cssH / px);

                gl.bindTexture(gl.TEXTURE_2D, tex);
                gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);
                gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, atlas.canvas);
                gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, false);
                const cw = atlas.canvas.width;
                const ch = atlas.canvas.height;
                const pot = (cw & (cw - 1)) === 0 && (ch & (ch - 1)) === 0;
                if (isGL2 || pot) {
                    gl.generateMipmap(gl.TEXTURE_2D);
                    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
                } else {
                    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
                }
            }

            const target = { x: -0.5, y: 0.5 };
            const eased = { x: -0.5, y: 0.5 };
            const cells = Array.from({ length: HANDLES }, () => ({ x: -0.5, y: 0.5 }));
            const verts = Array.from({ length: HANDLES }, () => ({ x: -0.5, y: 0.5 }));
            let hasPointer = false;
            let sweepClock = 0;
            let driftT = 0;

            function snap(x, y, cw, ch) {
                const cx = Math.floor(x / cw);
                const cy = Math.floor(y / ch);
                const found = [];
                for (let i = -1; i <= 1; i++) {
                    for (let j = -1; j <= 1; j++) {
                        const px = (cx + i + 0.5) * cw;
                        const py = (cy + j + 0.5) * ch;
                        found.push({ x: px, y: py, d: Math.hypot(px - x, py - y) });
                    }
                }
                found.sort((a, b) => a.d - b.d);
                for (let i = 0; i < HANDLES; i++) {
                    cells[i].x = found[i + 1].x;
                    cells[i].y = found[i + 1].y;
                }
            }

            host.addEventListener('pointermove', (e) => {
                hasPointer = true;
                const r = host.getBoundingClientRect();
                if (r.width <= 0 || r.height <= 0) return;
                target.x = (e.clientX - r.left) / r.width;
                target.y = 1 - (e.clientY - r.top) / r.height;
            });
            host.addEventListener('pointerleave', () => {
                hasPointer = false;
            });

            const ro = new ResizeObserver(() => { boxDirty = true; });
            ro.observe(host);

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => { atlasKey = ''; }, () => {});
            }

            let raf = 0;
            let last = 0;

            function frame(now) {
                const dt = last ? Math.min(0.1, (now - last) / 1000) : 0;
                last = now;

                if (boxDirty) {
                    boxDirty = false;
                    resize();
                }

                const key = `${dpr}|${Math.ceil(Math.max(8, drawFontPx()) / 32)}`;
                if (key !== atlasKey) {
                    atlasKey = key;
                    rebuildAtlas();
                }

                const cw = Math.max(0.01, SPREAD / 100);
                const ch = cw * CELL_ASPECT;
                const aspect = boxW / boxH;
                const px = Math.max(8, drawFontPx());
                const handleSize = Math.min(109, Math.max(46, boxH * 0.28));

                if (!hasPointer) {
                    const band = (atlasRatioH * px) / boxH;
                    target.x += dt * SWEEP_RATE;
                    target.y = (1 - band) / 2 + SWEEP_BAND * band;
                    if (target.x > 1.45) {
                        target.x = -0.45;
                        eased.x = -0.45;
                    }
                    sweepClock += dt;
                    if (sweepClock >= RESNAP) {
                        sweepClock = 0;
                        snap(target.x * aspect, target.y, cw, ch);
                    }
                } else {
                    snap(target.x * aspect, target.y, cw, ch);
                }

                const damp = clamp((DAMPING / 100) * DAMP_REF * dt, 0, 1);
                eased.x += (target.x - eased.x) * damp;
                eased.y += (target.y - eased.y) * damp;

                driftT += dt;
                for (let i = 0; i < HANDLES; i++) {
                    const c = cells[i];
                    const sx = Math.round(c.x / cw - 0.5);
                    const sy = Math.round(c.y / ch - 0.5);
                    const h1 = fract(Math.sin(sx * 127.1 + sy * 311.7) * 43758.5453);
                    const h2 = fract(Math.sin(sx * 269.5 + sy * 183.3) * 43758.5453);
                    verts[i].x = c.x + DRIFT_X * cw * Math.sin(driftT * DRIFT_RATE + h1 * Math.PI * 2);
                    verts[i].y = c.y + DRIFT_Y * ch * Math.sin(driftT * DRIFT_RATE_Y + h2 * Math.PI * 2);
                }

                const half = handleSize / 2;
                for (let i = 0; i < HANDLES; i++) {
                    const el = labelEls[i];
                    if (!el) continue;
                    const bx = verts[i].x / aspect;
                    const by = verts[i].y;
                    const gx = Math.round(clamp(bx * 100, 0, 100));
                    const gy = Math.round(clamp(by * 100, 0, 100));
                    el.style.transform = `translate(${bx * boxW - half}px, ${(1 - by) * boxH - half - 16}px)`;
                    el.style.opacity = String(LABEL_MAX);
                    el.textContent = `${gx}, ${gy}`;
                }

                gl.viewport(0, 0, bufW, bufH);
                gl.useProgram(prog);
                gl.uniform1i(U.map, 0);
                gl.activeTexture(gl.TEXTURE0);
                gl.bindTexture(gl.TEXTURE_2D, tex);
                gl.uniform2f(U.res, boxW, boxH);
                gl.uniform2f(U.atlas, atlasRatioW * px, atlasRatioH * px);
                gl.uniform2f(U.ptr, eased.x, eased.y);
                gl.uniform1f(U.reach, REACH_FRAC);
                gl.uniform3f(U.text, 0.98, 0.98, 0.99);     // bright white top
                gl.uniform3f(U.shade, 0.62, 0.64, 0.70);    // metallic silver shade
                gl.uniform4f(U.accent, 0.984, 0.749, 0.141, 0.58); // warm amber-gold rig
                gl.uniform2f(U.v0, verts[0].x, verts[0].y);
                gl.uniform2f(U.v1, verts[1].x, verts[1].y);
                gl.uniform2f(U.v2, verts[2].x, verts[2].y);
                gl.uniform1f(U.half, handleSize / 2 / boxH);
                gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);

                raf = requestAnimationFrame(frame);
            }

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && !raf) {
                    last = 0;
                    raf = requestAnimationFrame(frame);
                } else if (document.hidden && raf) {
                    cancelAnimationFrame(raf);
                    raf = 0;
                }
            });

            raf = requestAnimationFrame(frame);
        })();

        // =========================================================
        // Developer Code Stream Background (Formula Stream style)
        // Curved parallax lanes of real developer code + pointer lens
        // =========================================================
        (function initCodeStreamBg() {
            const canvas = document.getElementById('codeStreamBg');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const SNIPPETS = [
                "Route::get('/api/projects', [PortfolioController::class, 'projects']);",
                "SELECT * FROM projects WHERE is_featured = true;",
                "docker compose up --build -d",
                "git push -u origin main",
                "const res = await fetch('/api/contact');",
                "O(n log n)",
                "O(1) hash lookup",
                "HTTP/2 200 OK",
                "php artisan optimize:clear",
                "nginx -t && systemctl reload nginx",
                "certbot --nginx -d saopanha.duckdns.org",
                "PDO::ERRMODE_EXCEPTION",
                "interface Project { id: number; stack: string[]; }",
                "CREATE TABLE contact_messages (id SERIAL PRIMARY KEY);",
                "async function deploy(): Promise<void>",
                "redis.set('projects:v1', payload, 'EX', 300)",
                "return response()->json($data, 200);",
                "git rebase -i HEAD~3",
                "grid-template-columns: repeat(3, minmax(0, 1fr));",
                "filter_var($email, FILTER_VALIDATE_EMAIL)",
                "BEGIN; UPDATE inventory SET qty = qty - 1; COMMIT;",
                "curl -fsSL https://get.docker.com | sh",
                "export default function Portfolio()",
                "let d = Math.hypot(dx, dy);",
                "ssh -i portfolio-key.pem ubuntu@ec2",
                "EXPLAIN ANALYZE SELECT id FROM tracks;",
                "try { await db.connect(); } catch (err) { log(err); }",
                "Array.from(new Set(tags))",
                "json_decode(file_get_contents('php://input'), true)",
                "mask-image: linear-gradient(180deg, #000, transparent);",
                "status: 'production-ready'",
                "kubectl rollout status deploy/api"
            ];

            const BASE_RATE = 46;
            const CURVE_MAX = 0.14;
            const STRIP_PX = 20;
            const PUSH_MAX = 0.52;
            const DENSITY = 16;
            const CURVE = 46;
            const GAP = 90;
            const REACH = 230;
            const SPEED = 54;
            const FONT_PX = 18;
            const TIERS = [
                { scale: 0.66, alpha: 0.24, rate: 0.52 },
                { scale: 0.82, alpha: 0.36, rate: 0.72 },
                { scale: 1.0,  alpha: 0.52, rate: 0.96 },
                { scale: 1.18, alpha: 0.68, rate: 1.24 }
            ];
            const BASE_RGB = [226, 226, 234];
            const BASE_ALPHA = 0.14;
            const ACC_RGB = [251, 191, 36]; // warm amber-gold
            const ACC_ALPHA = 0.48;

            function mulberry32(a) {
                return function () {
                    a |= 0;
                    a = (a + 0x6d2b79f5) | 0;
                    let t = Math.imul(a ^ (a >>> 15), 1 | a);
                    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
                    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
                };
            }

            function buildAtlas(px, rgb, dpr) {
                const cv = document.createElement('canvas');
                const probe = cv.getContext('2d');
                const font = `italic 400 ${px}px "JetBrains Mono", ui-monospace, monospace`;
                probe.font = font;
                const pad = Math.ceil(px * 0.28);
                const h = Math.ceil(px * 1.8);
                const baseline = Math.round(px * 1.2);
                const widths = SNIPPETS.map((s) => Math.ceil(probe.measureText(s).width));
                const maxW = Math.max(...widths) + pad * 2;
                const atlasW = Math.max(1024, Math.ceil(maxW * dpr));
                const rowH = Math.ceil(h * dpr) + 2;
                const sprites = [];
                let cx = 0, cy = 0;

                for (let i = 0; i < SNIPPETS.length; i++) {
                    const sw = Math.ceil((widths[i] + pad * 2) * dpr);
                    if (cx + sw > atlasW) { cx = 0; cy += rowH; }
                    sprites.push({ sx: cx, sy: cy, sw, sh: Math.ceil(h * dpr), w: sw / dpr, h: Math.ceil(h * dpr) / dpr, baseline });
                    cx += sw + 2;
                }
                cv.width = atlasW;
                cv.height = cy + rowH;
                const c = cv.getContext('2d');
                c.fillStyle = `rgb(${rgb[0]},${rgb[1]},${rgb[2]})`;
                c.textBaseline = 'alphabetic';
                for (let i = 0; i < SNIPPETS.length; i++) {
                    const s = sprites[i];
                    c.setTransform(dpr, 0, 0, dpr, s.sx, s.sy);
                    c.font = font;
                    c.fillText(SNIPPETS[i], pad, baseline);
                }
                return { canvas: cv, sprites };
            }

            function buildLanes(W, H, bow, atlases) {
                const rnd = mulberry32(1729);
                const span = H + Math.abs(bow) * 2 + 80;
                const step = span / DENSITY;
                const top = -Math.abs(bow) - 40 + step / 2;
                const out = [];
                for (let i = 0; i < DENSITY; i++) {
                    const tier = Math.floor(rnd() * TIERS.length);
                    const sprites = atlases[tier].sprites;
                    const order = SNIPPETS.map((_, k) => k);
                    for (let k = order.length - 1; k > 0; k--) {
                        const j = Math.floor(rnd() * (k + 1));
                        [order[k], order[j]] = [order[j], order[k]];
                    }
                    const g = GAP * TIERS[tier].scale;
                    const items = [];
                    let x = 0, k = 0;
                    const maxW = Math.max(...sprites.map((s) => s.w));
                    while (x < W + maxW + g || k < 3) {
                        const fi = order[k % order.length];
                        items.push({ f: fi, x });
                        x += sprites[fi].w + g;
                        k++;
                    }
                    out.push({
                        y: top + i * step + (rnd() - 0.5) * step * 0.35,
                        tier,
                        items,
                        cycle: x,
                        offset: rnd() * x
                    });
                }
                return out;
            }

            let W = 0, H = 0, dpr = 1;
            let atlasBase = [], atlasAcc = [], lanes = [];
            let builtKey = '';
            const pointer = { tx: 0, ty: 0, x: 0, y: 0, active: false, presence: 0 };

            function rebuild() {
                dpr = Math.min(2, window.devicePixelRatio || 1);
                W = window.innerWidth || 1200;
                H = window.innerHeight || 800;
                canvas.width = Math.round(W * dpr);
                canvas.height = Math.round(H * dpr);
                const aKey = `${dpr}`;
                if (aKey !== builtKey) {
                    builtKey = aKey;
                    atlasBase = TIERS.map((t) => buildAtlas(FONT_PX * t.scale, BASE_RGB, dpr));
                    atlasAcc = TIERS.map((t) => buildAtlas(FONT_PX * t.scale, ACC_RGB, dpr));
                }
                const bow = (CURVE / 100) * CURVE_MAX * H;
                lanes = buildLanes(W, H, bow, atlasBase);
            }

            window.addEventListener('resize', rebuild);
            window.addEventListener('pointermove', (e) => {
                pointer.tx = e.clientX;
                pointer.ty = e.clientY;
                if (!pointer.active && pointer.presence < 0.01) {
                    pointer.x = e.clientX;
                    pointer.y = e.clientY;
                }
                pointer.active = true;
            });
            document.addEventListener('pointerleave', () => { pointer.active = false; });

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => { builtKey = ''; rebuild(); }, () => {});
            }

            rebuild();

            function laneY(baseY, x, bow, s) {
                const u = (x - W / 2) / (W / 2);
                let y = baseY - bow * (1 - u * u);
                if (s > 0) {
                    const dx = x - pointer.x;
                    const dy = y - pointer.y;
                    const q = (dx * dx + dy * dy) / (REACH * REACH);
                    if (q < 1) {
                        const k = 1 - q;
                        y += dy * s * k * k;
                    }
                }
                return y;
            }

            let raf = 0, last = -1;
            function frame(now) {
                const dt = last < 0 ? 0 : Math.min(0.05, Math.max(0, (now - last) / 1000));
                last = now;
                const bow = (CURVE / 100) * CURVE_MAX * H;
                const ease = 1 - Math.exp(-dt * 10);
                pointer.x += (pointer.tx - pointer.x) * ease;
                pointer.y += (pointer.ty - pointer.y) * ease;
                const pe = 1 - Math.exp(-dt * 5);
                pointer.presence += ((pointer.active ? 1 : 0) - pointer.presence) * pe;
                const strength = PUSH_MAX * pointer.presence;
                const tintAmt = pointer.presence;
                const rate = (SPEED / 50) * BASE_RATE;

                ctx.setTransform(1, 0, 0, 1, 0, 0);
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                for (const lane of lanes) {
                    const tier = TIERS[lane.tier];
                    lane.offset = (((lane.offset + dt * rate * tier.rate) % lane.cycle) + lane.cycle) % lane.cycle;
                    const bSprites = atlasBase[lane.tier];
                    const aSprites = atlasAcc[lane.tier];
                    const alphaBase = BASE_ALPHA * tier.alpha;
                    const alphaAcc = ACC_ALPHA * tier.alpha;

                    for (const it of lane.items) {
                        const s = bSprites.sprites[it.f];
                        for (const copy of [0, -lane.cycle]) {
                            const x0 = it.x + lane.offset + copy;
                            if (x0 > W || x0 + s.w < 0) continue;
                            const nStrips = Math.max(1, Math.ceil(s.w / STRIP_PX));
                            const stripW = s.w / nStrips;
                            const srcStrip = s.sw / nStrips;
                            let yL = laneY(lane.y, x0, bow, strength);

                            for (let k = 0; k < nStrips; k++) {
                                const xl = x0 + k * stripW;
                                const xr = xl + stripW;
                                const yR = laneY(lane.y, xr, bow, strength);
                                if (xr < 0 || xl > W) { yL = yR; continue; }
                                const slope = (yR - yL) / stripW;
                                ctx.setTransform(dpr, slope * dpr, 0, dpr, xl * dpr, (yL - s.baseline) * dpr);
                                const sx = s.sx + k * srcStrip;
                                ctx.globalAlpha = alphaBase;
                                ctx.drawImage(bSprites.canvas, sx, s.sy, srcStrip + 0.5, s.sh, 0, 0, stripW + 0.5 / dpr, s.h);

                                if (tintAmt > 0.01) {
                                    const cxm = xl + stripW / 2;
                                    const cym = (yL + yR) / 2 - s.baseline * 0.35;
                                    const q = ((cxm - pointer.x) ** 2 + (cym - pointer.y) ** 2) / (REACH * REACH);
                                    if (q < 1) {
                                        const k2 = (1 - q) * (1 - q);
                                        ctx.globalAlpha = alphaAcc * tintAmt * k2;
                                        const as = aSprites.sprites[it.f];
                                        ctx.drawImage(aSprites.canvas, as.sx + k * srcStrip, as.sy, srcStrip + 0.5, as.sh, 0, 0, stripW + 0.5 / dpr, as.h);
                                    }
                                }
                                yL = yR;
                            }
                        }
                    }
                }
                ctx.globalAlpha = 1;
                raf = requestAnimationFrame(frame);
            }

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && !raf) { last = -1; raf = requestAnimationFrame(frame); }
                else if (document.hidden && raf) { cancelAnimationFrame(raf); raf = 0; }
            });

            raf = requestAnimationFrame(frame);
        })();
    </script>
</body>
</html>

