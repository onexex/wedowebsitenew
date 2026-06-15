<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wedo Inc. — Do what you do best and outsource the rest.">
    <title>@yield('title', 'Wedo Inc. — Outsource with Confidence')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red:        #E8291C;
            --red-dark:   #C0200F;
            --red-pale:   #FDF0EF;
            --black:      #0D0D0D;
            --dark:       #1A1A1A;
            --ink:        #3D3D3D;
            --ink-2:      #6B6B6B;
            --ink-3:      #9A9A9A;
            --white:      #FFFFFF;
            --surface:    #F8F8F8;
            --border:     #E5E5E5;
            --radius-sm:  4px;
            --radius-md:  10px;
            --radius-lg:  18px;
            --shadow-sm:  0 1px 4px rgba(0,0,0,.07);
            --shadow-md:  0 6px 24px rgba(0,0,0,.10);
            --shadow-red: 0 8px 32px rgba(232,41,28,.30);
            --transition: .22s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            color: var(--ink);
            background: var(--white);
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; }
        ul { list-style: none; }
        h1,h2,h3,h4,h5 {
            font-family: 'Barlow Condensed', sans-serif;
            color: var(--black);
            line-height: 1.1;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* ══════════════════════════════
           NAVBAR
        ══════════════════════════════ */
        .nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid transparent;
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .nav.scrolled {
            border-color: var(--border);
            box-shadow: var(--shadow-sm);
        }
        .nav__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        /* ── LOGO FIX: bigger, red tint, proper display ── */
        .nav__logo img {
            height: 52px;
            width: auto;
            display: block;
            /* Show only the red parts, hide the black background */
            mix-blend-mode: multiply;
        }

        .nav__links {
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .nav__links a {
            font-size: .88rem;
            font-weight: 500;
            color: var(--ink);
            transition: color var(--transition);
        }
        .nav__links a:hover { color: var(--red); }
        .nav__cta {
            background: var(--red) !important;
            color: var(--white) !important;
            padding: 10px 22px;
            border-radius: var(--radius-sm);
            font-weight: 600 !important;
            font-size: .85rem !important;
            transition: background var(--transition) !important, box-shadow var(--transition) !important;
        }
        .nav__cta:hover {
            background: var(--red-dark) !important;
            box-shadow: var(--shadow-red) !important;
        }
        .nav__burger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            flex-direction: column;
            gap: 5px;
            padding: 4px;
        }
        .nav__burger span {
            display: block;
            width: 26px; height: 2px;
            background: var(--black);
            border-radius: 2px;
        }

        /* ══════════════════════════════
           BUTTONS
        ══════════════════════════════ */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--red);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            padding: 14px 28px;
            border-radius: var(--radius-sm);
            border: none;
            cursor: pointer;
            transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
            white-space: nowrap;
        }
        .btn-primary:hover {
            background: var(--red-dark);
            box-shadow: var(--shadow-red);
            transform: translateY(-1px);
        }
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: rgba(255,255,255,.75);
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: .92rem;
            padding: 14px 0;
            border: none;
            cursor: pointer;
            transition: color var(--transition), gap var(--transition);
        }
        .btn-ghost:hover { color: var(--white); gap: 13px; }

        /* ══════════════════════════════
           HERO  — FIXED LAYOUT
        ══════════════════════════════ */
        .hero {
            min-height: 100vh;
            background: var(--black);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Red atmospheric glow — behind everything */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 55% 60% at 75% 40%, rgba(232,41,28,.13) 0%, transparent 70%),
                radial-gradient(ellipse 35% 40% at 15% 75%, rgba(232,41,28,.07) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── BIG LOGO WATERMARK — absolutely positioned, behind text ── */
        .hero__watermark {
            position: absolute;
            right: calc((100% - 1200px) / 2 + 32px); /* aligns with container right edge */
            top: 72px;
            width: 44%;
            max-width: 460px;
            opacity: 0.08;
            filter: invert(1);
            pointer-events: none;
            z-index: 1;
            user-select: none;
            object-fit: contain;
        }

        /* on smaller screens where container = 100% */
        @media (max-width: 1264px) {
            .hero__watermark {
                right: 32px;
            }
        }

        /* ── MAIN CONTENT AREA ── */
        .hero__content {
            flex: 1;
            display: flex;
            align-items: center;
            padding-top: 100px;
            padding-bottom: 40px;
            position: relative;
            z-index: 2;             /* ABOVE watermark */
        }

        .hero__copy { max-width: 640px; }

        .hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(232,41,28,.15);
            border: 1px solid rgba(232,41,28,.35);
            color: var(--red);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 100px;
            margin-bottom: 28px;
        }
        .hero__eyebrow::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--red);
            animation: blink 2s infinite;
        }
        @keyframes blink {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.4; transform:scale(1.4); }
        }

        .hero__title {
            font-size: clamp(3.5rem, 6.5vw, 6rem);
            font-weight: 800;
            text-transform: uppercase;
            color: var(--white);
            letter-spacing: -.02em;
            line-height: 1.0;
            margin-bottom: 24px;
        }
        .hero__title .accent { color: var(--red); }

        .hero__subtitle {
            font-size: 1.05rem;
            color: rgba(255,255,255,.55);
            max-width: 500px;
            margin-bottom: 40px;
            line-height: 1.75;
            font-weight: 400;
        }

        .hero__actions {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 0;
        }

        /* ── STATS BAR — below content, outside the flex flow ── */
        .hero__stats {
            position: relative;
            z-index: 2;
            border-top: 1px solid rgba(255,255,255,.07);
            background: rgba(255,255,255,.03);
        }
        .hero__stats-inner {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }
        .hero__stat {
            padding: 28px 32px;
            border-right: 1px solid rgba(255,255,255,.06);
        }
        .hero__stat:last-child { border-right: none; }
        .hero__stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.4rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1;
            margin-bottom: 5px;
        }
        .hero__stat-num span { color: var(--red); }
        .hero__stat-label {
            font-size: .78rem;
            color: rgba(255,255,255,.4);
            font-weight: 500;
            letter-spacing: .03em;
        }

        /* ══════════════════════════════
           TRUST BAR
        ══════════════════════════════ */
        .trust-bar {
            background: var(--dark);
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .trust-bar__inner {
            display: flex;
            align-items: center;
            padding: 18px 0;
            gap: 0;
        }
        .trust-bar__label {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            white-space: nowrap;
            padding-right: 28px;
            border-right: 1px solid rgba(255,255,255,.08);
            margin-right: 28px;
        }
        .trust-bar__logos {
            display: flex;
            align-items: center;
            gap: 36px;
            flex-wrap: wrap;
        }
        .trust-bar__logo {
            font-size: .82rem;
            font-weight: 600;
            color: rgba(255,255,255,.28);
            letter-spacing: .04em;
            transition: color var(--transition);
        }
        .trust-bar__logo:hover { color: rgba(255,255,255,.65); }

        /* ══════════════════════════════
           SECTIONS
        ══════════════════════════════ */
        .section { padding: 96px 0; }
        .section--dark { background: var(--dark); }
        .section--surface { background: var(--surface); }

        .section__tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: 12px;
        }
        .section__tag::before {
            content: '';
            display: block;
            width: 18px; height: 2px;
            background: var(--red);
            border-radius: 2px;
        }
        .section__title {
            font-size: clamp(2rem, 3.5vw, 3rem);
            margin-bottom: 14px;
            text-transform: uppercase;
        }
        .section--dark .section__title { color: var(--white); }
        .section__subtitle {
            font-size: .97rem;
            color: var(--ink-2);
            max-width: 520px;
            margin-bottom: 52px;
            line-height: 1.75;
        }
        .section--dark .section__subtitle { color: rgba(255,255,255,.45); }
        .text-center .section__title,
        .text-center .section__subtitle { margin-left: auto; margin-right: auto; text-align: center; }
        .text-center .section__tag { display: flex; justify-content: center; }

        /* ══════════════════════════════
           SERVICES
        ══════════════════════════════ */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }
        .service-card {
            background: var(--white);
            padding: 36px 30px;
            transition: background var(--transition);
            position: relative;
            overflow: hidden;
        }
        .service-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: var(--red);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform var(--transition);
        }
        .service-card:hover { background: var(--red-pale); }
        .service-card:hover::after { transform: scaleX(1); }
        .service-card__icon { font-size: 1.8rem; margin-bottom: 16px; display: block; }
        .service-card h3 { font-size: 1.1rem; margin-bottom: 10px; text-transform: uppercase; }
        .service-card p { font-size: .88rem; color: var(--ink-2); line-height: 1.65; }

        /* ══════════════════════════════
           WHY WEDO
        ══════════════════════════════ */
        .why__inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 72px;
            align-items: center;
        }
        .why__list { display: flex; flex-direction: column; gap: 28px; margin-top: 8px; }
        .why__item { display: flex; gap: 16px; }
        .why__item-num {
            min-width: 38px; height: 38px;
            background: var(--red);
            color: var(--white);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: .95rem;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 2px;
        }
        .why__item-body h4 {
            font-size: .97rem; font-family: 'Inter', sans-serif;
            font-weight: 700; margin-bottom: 5px; color: var(--black);
        }
        .why__item-body p { font-size: .88rem; color: var(--ink-2); line-height: 1.65; }
        .why__panel {
            background: var(--dark);
            border-radius: var(--radius-lg);
            padding: 44px;
        }
        .why__metric { padding: 22px 0; border-bottom: 1px solid rgba(255,255,255,.07); }
        .why__metric:last-child { border-bottom: none; }
        .why__metric-val {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.8rem; font-weight: 700;
            color: var(--red); line-height: 1;
        }
        .why__metric-label { font-size: .82rem; color: rgba(255,255,255,.4); margin-top: 5px; }

        /* ══════════════════════════════
           PROCESS
        ══════════════════════════════ */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }
        .process-step { padding: 0 24px; position: relative; }
        .process-step:not(:last-child)::after {
            content: '→';
            position: absolute;
            top: 16px; right: -10px;
            color: var(--red); font-size: 1.2rem;
            z-index: 1;
        }
        .process-step__num {
            width: 50px; height: 50px;
            background: var(--red); color: var(--white);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.4rem; font-weight: 700;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .process-step h4 {
            font-size: 1rem; font-family: 'Inter', sans-serif;
            font-weight: 700; margin-bottom: 8px; color: var(--white);
        }
        .process-step p { font-size: .85rem; color: rgba(255,255,255,.4); line-height: 1.6; }

        /* ══════════════════════════════
           TESTIMONIALS
        ══════════════════════════════ */
        .testimonials-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
        .testimonial-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 30px 26px;
            transition: box-shadow var(--transition), transform var(--transition);
        }
        .testimonial-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
        .testimonial-card__stars { color: var(--red); font-size: .88rem; letter-spacing: 3px; margin-bottom: 14px; }
        .testimonial-card p { font-size: .88rem; color: var(--ink); line-height: 1.7; margin-bottom: 22px; font-style: italic; }
        .testimonial-card__author { display: flex; align-items: center; gap: 11px; }
        .testimonial-card__avatar {
            width: 38px; height: 38px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: .85rem; color: var(--white);
            flex-shrink: 0;
        }
        .testimonial-card__name { font-weight: 700; font-size: .86rem; color: var(--black); }
        .testimonial-card__role { font-size: .75rem; color: var(--ink-3); }

        /* ══════════════════════════════
           CTA BAND
        ══════════════════════════════ */
        .cta-band {
            background: var(--red);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-band::before {
            content: 'WEDO';
            position: absolute;
            right: -20px; top: 50%;
            transform: translateY(-50%);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 16rem; font-weight: 800;
            color: rgba(0,0,0,.07);
            line-height: 1; pointer-events: none;
        }
        .cta-band__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px; flex-wrap: wrap;
            position: relative; z-index: 1;
        }
        .cta-band h2 { color: var(--white); font-size: clamp(1.8rem,3vw,2.8rem); max-width: 560px; text-transform: uppercase; }
        .cta-band p { color: rgba(255,255,255,.7); font-size: .95rem; margin-top: 10px; }
        .btn-white {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--white); color: var(--red);
            font-family: 'Inter', sans-serif; font-weight: 700; font-size: .95rem;
            padding: 14px 28px; border-radius: var(--radius-sm);
            border: none; cursor: pointer; white-space: nowrap;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,.2); }

        /* ══════════════════════════════
           CONTACT
        ══════════════════════════════ */
        .contact__inner { display: grid; grid-template-columns: 1fr 1.3fr; gap: 72px; align-items: start; }
        .contact__info h2 { font-size: clamp(1.8rem,2.8vw,2.6rem); margin-bottom: 14px; text-transform: uppercase; }
        .contact__info > p { color: var(--ink-2); line-height: 1.75; margin-bottom: 36px; font-size: .95rem; }
        .contact__detail { display: flex; align-items: flex-start; gap: 13px; margin-bottom: 18px; }
        .contact__detail-icon {
            width: 36px; height: 36px;
            background: var(--red-pale); color: var(--red);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .95rem; flex-shrink: 0; margin-top: 2px;
        }
        .contact__detail-label { font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--ink-3); margin-bottom: 2px; }
        .contact__detail-text { font-size: .9rem; color: var(--ink); line-height: 1.5; }
        .contact__form { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-md); }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .72rem; font-weight: 700; color: var(--black); margin-bottom: 6px; letter-spacing: .05em; text-transform: uppercase; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%; padding: 11px 13px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-size: .9rem; color: var(--black);
            background: var(--surface);
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(232,41,28,.1);
            background: var(--white);
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .alert { padding: 13px 16px; border-radius: var(--radius-sm); font-size: .88rem; margin-bottom: 18px; font-weight: 500; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ══════════════════════════════
           FOOTER
        ══════════════════════════════ */
        .footer { background: var(--black); color: rgba(255,255,255,.45); padding: 68px 0 28px; }
        .footer__top { display: grid; grid-template-columns: 1.8fr 1fr 1fr 1fr; gap: 44px; padding-bottom: 48px; border-bottom: 1px solid rgba(255,255,255,.07); }
        .footer__logo { height: 44px; width: auto; margin-bottom: 14px; filter: brightness(0) invert(1); }
        .footer__brand p { font-size: .87rem; line-height: 1.7; max-width: 250px; }
        .footer__col h5 { font-family: 'Inter',sans-serif; font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--white); margin-bottom: 16px; }
        .footer__col a { display: block; font-size: .87rem; margin-bottom: 10px; transition: color var(--transition); }
        .footer__col a:hover { color: var(--red); }
        .footer__bottom { display: flex; align-items: center; justify-content: space-between; padding-top: 24px; font-size: .78rem; }
        .footer__bottom img { height: 22px; filter: brightness(0) invert(1); opacity: .25; }

        /* ══════════════════════════════
           RESPONSIVE
        ══════════════════════════════ */
        @media (max-width: 1024px) {
            .services-grid { grid-template-columns: repeat(2,1fr); }
            .testimonials-grid { grid-template-columns: repeat(2,1fr); }
            .footer__top { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .nav__links { display: none; }
            .nav__burger { display: flex; }
            .hero__watermark { width: 38%; right: 0; opacity: .05; }
            .hero__stats-inner { grid-template-columns: repeat(2,1fr); }
            .why__inner { grid-template-columns: 1fr; }
            .process-steps { grid-template-columns: repeat(2,1fr); gap: 28px; }
            .process-step:not(:last-child)::after { display: none; }
            .services-grid { grid-template-columns: 1fr; }
            .testimonials-grid { grid-template-columns: 1fr; }
            .contact__inner { grid-template-columns: 1fr; }
            .cta-band__inner { flex-direction: column; align-items: flex-start; }
            .footer__top { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .hero { min-height: auto; }
            .hero__title { font-size: 3rem; }
            .footer__top { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .process-steps { grid-template-columns: 1fr; }
            .hero__stats-inner { grid-template-columns: repeat(2,1fr); }
        }
    </style>
</head>
<body>

    <nav class="nav" id="nav">
        <div class="container">
            <div class="nav__inner">
                <a href="{{ route('home') }}" class="nav__logo">
                    <img src="{{ asset('images/WEDOLOGO.png') }}" alt="Wedo Inc.">
                </a>
                <ul class="nav__links">
                    <li><a href="#services">Services</a></li>
                    <li><a href="#why">Why Wedo</a></li>
                    <li><a href="#process">Process</a></li>
                    <li><a href="#clients">Clients</a></li>
                    <li><a href="#contact" class="nav__cta">Get a quote</a></li>
                </ul>
                <button class="nav__burger" id="burger" aria-label="Open menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer">
        <div class="container">
            <div class="footer__top">
                <div class="footer__brand">
                    <img src="{{ asset('images/WEDOLOGO.png') }}" alt="Wedo Inc." class="footer__logo">
                    <p>Do what you do best and outsource the rest. Premium BPO solutions from the heart of the Philippines.</p>
                </div>
                <div class="footer__col">
                    <h5>Services</h5>
                    <a href="#services">Customer Support</a>
                    <a href="#services">Back-Office</a>
                    <a href="#services">Finance & Accounting</a>
                    <a href="#services">IT & Tech Support</a>
                    <a href="#services">HR Solutions</a>
                </div>
                <div class="footer__col">
                    <h5>Company</h5>
                    <a href="#">About us</a>
                    <a href="#">Careers</a>
                    <a href="#">Press</a>
                    <a href="#">Blog</a>
                </div>
                <div class="footer__col">
                    <h5>Contact</h5>
                    <a href="tel:+639673784000">+63 967 378 4000</a>
                    <a href="mailto:admin@wedoinc.ph">admin@wedoinc.ph</a>
                    <a href="#">Ortigas Center, Pasig City</a>
                </div>
            </div>
            <div class="footer__bottom">
                <span>© {{ date('Y') }} Wedo Inc. All rights reserved.</span>
                <img src="{{ asset('images/WEDOLOGO.png') }}" alt="Wedo">
            </div>
        </div>
    </footer>

    <script>
        const nav = document.getElementById('nav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 20);
        });
        const burger = document.getElementById('burger');
        const navLinks = document.querySelector('.nav__links');
        burger.addEventListener('click', () => {
            const open = navLinks.style.display === 'flex';
            navLinks.style.cssText = open ? ''
                : 'display:flex;flex-direction:column;position:fixed;top:72px;left:0;right:0;background:#fff;padding:24px 32px;gap:20px;box-shadow:0 8px 32px rgba(0,0,0,.12);z-index:99;border-top:3px solid #E8291C;';
        });
    </script>
</body>
</html>
