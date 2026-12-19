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
            max-width: 820px;
            margin: auto;
            width: 100%;
            text-align: left;
            padding: 0 12px;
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
        @media (max-width: 600px) {
            section { padding: 92px 18px 56px; }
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
        </div>

        <div class="hero-footer-bar">
            <span><strong>Sao Panha</strong> &mdash; Full-Stack Developer</span>
            <span>2026</span>
        </div>
    </section>

    <!-- ==================== 2. ABOUT ME ==================== -->
    <section id="about">
        <div class="container reveal">
            <div class="section-head">
                <div class="metallic-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 20a7 7 0 0 1 14 0"></path>
                    </svg>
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
                <div class="metallic-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 20a7 7 0 0 1 14 0"></path>
                    </svg>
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
                        <a href="mailto:developer@yourdomain.com" class="contact-row">
                            <span class="contact-ico">@</span>
                            <span>developer@yourdomain.com</span>
                        </a>
                        <a href="tel:+85512345678" class="contact-row">
                            <span class="contact-ico">#</span>
                            <span>+855 12 345 678</span>
                        </a>
                        <a href="https://github.com" target="_blank" rel="noopener" class="contact-row">
                            <span class="contact-ico">&lt;/&gt;</span>
                            <span>github.com/yourusername</span>
                        </a>
                    </div>

                    <div style="font-size:13px; color:var(--text-secondary);">
                        Find me on <strong style="color:#fff;">GitHub, LinkedIn &amp; Telegram @devstudio</strong>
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
    </script>
</body>
</html>

