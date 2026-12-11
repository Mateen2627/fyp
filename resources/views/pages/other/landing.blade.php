<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoEdu | Student Performance Evaluation & Management System</title>
    <meta name="description" content="NeoEdu is a role-based student performance evaluation and management system with AI face-recognition attendance, assessments, timetables and analytics.">
    <meta name="theme-color" content="#0b1023">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-600: #4338ca;
            --primary-50: #eef2ff;
            --primary-100: #e0e7ff;
            --accent: #db2777;
            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #ffffff;
            --bg-soft: #f8fafc;
            --radius: 16px;
            --radius-lg: 24px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, .06), 0 1px 3px rgba(15, 23, 42, .08);
            --shadow-md: 0 10px 30px -12px rgba(15, 23, 42, .18);
            --shadow-lg: 0 30px 60px -20px rgba(15, 23, 42, .25);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 80px; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: var(--bg);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--primary-100); outline-offset: 2px; border-radius: 6px; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 12px 22px; border-radius: 12px;
            font: 600 .95rem/1 'Inter', sans-serif;
            text-decoration: none; cursor: pointer; border: 1px solid transparent;
            transition: background .2s, color .2s, border-color .2s, box-shadow .2s, transform .2s;
            white-space: nowrap;
        }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 8px 20px -8px rgba(79, 70, 229, .6); }
        .btn-primary:hover { background: var(--primary-600); transform: translateY(-1px); }
        .btn-ghost { background: #fff; color: var(--ink); border-color: var(--line); }
        .btn-ghost:hover { border-color: #cbd5e1; background: var(--bg-soft); }
        .btn-lg { padding: 15px 26px; font-size: 1rem; }
        .btn-white { background: #fff; color: var(--primary); }
        .btn-white:hover { background: var(--primary-50); }
        .btn-outline-white { color: #fff; border-color: rgba(255,255,255,.4); background: transparent; }
        .btn-outline-white:hover { background: rgba(255,255,255,.1); border-color: #fff; }

        /* ---------- Navbar ---------- */
        .nav {
            position: fixed; inset: 0 0 auto 0; z-index: 1000;
            background: rgba(255, 255, 255, .8);
            backdrop-filter: saturate(180%) blur(14px);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid transparent;
            transition: border-color .2s, box-shadow .2s;
        }
        .nav.scrolled { border-bottom-color: var(--line); box-shadow: var(--shadow-sm); }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 24px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 800; font-size: 1.3rem; letter-spacing: -.02em; color: var(--ink); }
        .brand-mark {
            width: 34px; height: 34px; border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            display: grid; place-items: center; color: #fff; font-size: .95rem;
        }
        .nav-links { display: flex; align-items: center; gap: 32px; }
        .nav-links a:not(.btn) { text-decoration: none; color: var(--ink-2); font-weight: 500; font-size: .95rem; transition: color .2s; }
        .nav-links a:not(.btn):hover { color: var(--primary); }
        .nav-actions { display: flex; align-items: center; gap: 12px; }
        .menu-btn {
            display: none; width: 42px; height: 42px; border-radius: 10px;
            border: 1px solid var(--line); background: #fff; color: var(--ink);
            align-items: center; justify-content: center; cursor: pointer; font-size: 1.1rem;
        }
        .menu-btn i { pointer-events: none; }   /* clicks always land on the button itself */

        /* ---------- Hero ---------- */
        .hero { padding: 140px 0 90px; position: relative; overflow: hidden; }
        .hero::before {
            content: ''; position: absolute; inset: 0; z-index: -1;
            background:
                radial-gradient(600px 400px at 85% 10%, rgba(79, 70, 229, .10), transparent 70%),
                radial-gradient(500px 360px at 5% 90%, rgba(219, 39, 119, .07), transparent 70%);
        }
        .hero::after {
            content: ''; position: absolute; inset: 0; z-index: -1; opacity: .5;
            background-image: linear-gradient(var(--line) 1px, transparent 1px), linear-gradient(90deg, var(--line) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at top, #000 20%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at top, #000 20%, transparent 70%);
        }
        .hero-grid { display: grid; grid-template-columns: 1.05fr 1fr; gap: 64px; align-items: center; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px 6px 6px; border-radius: 999px;
            background: #fff; border: 1px solid var(--line); box-shadow: var(--shadow-sm);
            font-size: .85rem; font-weight: 500; color: var(--ink-2); margin-bottom: 24px;
        }
        .eyebrow .pill { background: var(--primary-50); color: var(--primary); font-weight: 600; padding: 3px 10px; border-radius: 999px; font-size: .75rem; }
        .hero h1 { font-size: clamp(2.3rem, 4.6vw, 3.6rem); line-height: 1.1; letter-spacing: -.03em; font-weight: 800; margin-bottom: 20px; }
        .hero h1 .hl { background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero-lead { font-size: 1.125rem; color: var(--muted); max-width: 560px; margin-bottom: 32px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .hero-points { display: flex; flex-wrap: wrap; gap: 10px 24px; margin-top: 32px; color: var(--ink-2); font-size: .9rem; font-weight: 500; }
        .hero-points span { display: inline-flex; align-items: center; gap: 8px; }
        .hero-points i { color: #10b981; }

        /* Dashboard mockup (pure HTML/CSS) */
        .mockup {
            background: #fff; border: 1px solid var(--line); border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg); overflow: hidden; position: relative;
        }
        .mockup-bar { display: flex; align-items: center; gap: 6px; padding: 12px 16px; border-bottom: 1px solid var(--line); background: var(--bg-soft); }
        .mockup-bar i { width: 10px; height: 10px; border-radius: 50%; background: #e2e8f0; display: block; }
        .mockup-bar i:nth-child(1) { background: #fca5a5; } .mockup-bar i:nth-child(2) { background: #fcd34d; } .mockup-bar i:nth-child(3) { background: #86efac; }
        .mockup-bar span { margin-left: 12px; font-size: .75rem; color: var(--muted); }
        .mockup-body { display: grid; grid-template-columns: 56px 1fr; min-height: 340px; }
        .mockup-side { background: #0f172a; padding: 14px 0; display: flex; flex-direction: column; align-items: center; gap: 14px; }
        .mockup-side b { width: 28px; height: 28px; border-radius: 8px; background: rgba(255,255,255,.08); display: grid; place-items: center; color: rgba(255,255,255,.55); font-size: .75rem; }
        .mockup-side b.on { background: var(--primary); color: #fff; }
        .mockup-main { padding: 18px; display: grid; gap: 14px; background: var(--bg-soft); }
        .m-welcome { border-radius: 12px; padding: 14px 16px; color: #fff; background: linear-gradient(120deg, var(--primary), #7c3aed 60%, var(--accent)); }
        .m-welcome strong { display: block; font-size: .95rem; }
        .m-welcome small { opacity: .85; font-size: .75rem; }
        .m-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .m-stat { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 12px; }
        .m-stat i { font-size: .8rem; width: 26px; height: 26px; border-radius: 8px; display: grid; place-items: center; margin-bottom: 8px; }
        .m-stat strong { display: block; font-size: 1.1rem; line-height: 1.1; }
        .m-stat small { font-size: .7rem; color: var(--muted); }
        .m-chart { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px; }
        .m-chart-head { display: flex; justify-content: space-between; font-size: .75rem; color: var(--muted); margin-bottom: 10px; }
        .m-chart-head strong { color: var(--ink); }
        .bars { display: flex; align-items: flex-end; gap: 8px; height: 90px; }
        .bars span { flex: 1; border-radius: 6px 6px 2px 2px; background: var(--primary-100); }
        .bars span.hi { background: var(--primary); }
        .float-card {
            position: absolute; background: #fff; border: 1px solid var(--line); border-radius: 14px;
            box-shadow: var(--shadow-md); padding: 10px 14px; display: flex; align-items: center; gap: 10px;
            font-size: .8rem; font-weight: 600;
        }
        .float-card small { display: block; font-weight: 500; color: var(--muted); font-size: .7rem; }
        .float-card .ic { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; }
        .float-1 { right: -18px; top: 70px; }
        .float-2 { left: -22px; bottom: 34px; }
        .hero-visual { position: relative; padding: 0 12px; }

        /* ---------- Strip ---------- */
        .strip { border-block: 1px solid var(--line); background: var(--bg-soft); }
        .strip-grid { display: grid; grid-template-columns: repeat(4, 1fr); }
        .strip-item { padding: 28px 24px; display: flex; gap: 14px; align-items: flex-start; }
        .strip-item + .strip-item { border-left: 1px solid var(--line); }
        .strip-item i { color: var(--primary); font-size: 1.2rem; margin-top: 3px; }
        .strip-item strong { display: block; font-size: .95rem; }
        .strip-item span { font-size: .85rem; color: var(--muted); }

        /* ---------- Sections ---------- */
        section { padding: 100px 0; }
        .soft { background: var(--bg-soft); }
        .section-head { max-width: 680px; margin: 0 auto 56px; text-align: center; }
        .kicker { display: inline-block; font-size: .8rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--primary); margin-bottom: 12px; }
        .section-head h2 { font-size: clamp(1.9rem, 3.4vw, 2.6rem); line-height: 1.2; letter-spacing: -.02em; font-weight: 800; margin-bottom: 14px; }
        .section-head p { color: var(--muted); font-size: 1.075rem; }

        /* Features */
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .feature {
            background: #fff; border: 1px solid var(--line); border-radius: var(--radius);
            padding: 28px; transition: border-color .2s, box-shadow .2s, transform .2s;
        }
        .feature:hover { border-color: var(--primary-100); box-shadow: var(--shadow-md); transform: translateY(-3px); }
        .f-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; font-size: 1.2rem; margin-bottom: 18px; }
        .feature h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 8px; }
        .feature p { color: var(--muted); font-size: .95rem; }
        .feature.featured { grid-column: span 2; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; background: linear-gradient(135deg, #fff 0%, var(--primary-50) 100%); }
        .feature.featured ul { list-style: none; display: grid; gap: 10px; margin-top: 16px; }
        .feature.featured li { display: flex; gap: 10px; font-size: .92rem; color: var(--ink-2); }
        .feature.featured li i { color: var(--primary); margin-top: 4px; }
        .scan {
            aspect-ratio: 4 / 3; border-radius: 14px; background: #0f172a; position: relative; overflow: hidden;
            display: grid; place-items: center;
        }
        .scan .face { font-size: 4.5rem; color: rgba(255,255,255,.18); }
        .scan .frame { position: absolute; inset: 22% 30%; border: 2px solid #22c55e; border-radius: 14px; }
        .scan .line { position: absolute; left: 30%; right: 30%; height: 2px; background: #22c55e; box-shadow: 0 0 12px #22c55e; animation: scan 2.4s ease-in-out infinite; }
        .scan .tag { position: absolute; bottom: 12px; left: 12px; right: 12px; background: rgba(255,255,255,.95); border-radius: 10px; padding: 8px 12px; font-size: .78rem; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .scan .tag i { color: #16a34a; }
        @keyframes scan { 0%, 100% { top: 24%; } 50% { top: 74%; } }

        /* Color helpers */
        .c-indigo { background: var(--primary-50); color: var(--primary); }
        .c-green { background: #ecfdf5; color: #059669; }
        .c-amber { background: #fffbeb; color: #d97706; }
        .c-sky { background: #f0f9ff; color: #0284c7; }
        .c-pink { background: #fdf2f8; color: #db2777; }
        .c-violet { background: #f5f3ff; color: #7c3aed; }

        /* Roles */
        .roles-tabs { display: inline-flex; gap: 6px; padding: 6px; border-radius: 14px; background: #fff; border: 1px solid var(--line); margin: 0 auto 32px; flex-wrap: wrap; justify-content: center; }
        .roles-wrap { text-align: center; }
        .role-tab {
            border: 0; background: transparent; cursor: pointer; padding: 10px 18px; border-radius: 10px;
            font: 600 .92rem 'Inter', sans-serif; color: var(--muted); display: inline-flex; align-items: center; gap: 8px; transition: background .2s, color .2s;
        }
        .role-tab[aria-selected="true"] { background: var(--primary); color: #fff; }
        .role-panel { display: none; text-align: left; background: #fff; border: 1px solid var(--line); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-sm); }
        .role-panel.active { display: grid; grid-template-columns: 1fr 1.2fr; gap: 48px; align-items: center; }
        .role-panel h3 { font-size: 1.6rem; letter-spacing: -.02em; margin-bottom: 10px; }
        .role-panel > div > p { color: var(--muted); margin-bottom: 20px; }
        .role-list { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; list-style: none; }
        .role-list li { display: flex; gap: 12px; padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--bg-soft); font-size: .92rem; color: var(--ink-2); font-weight: 500; }
        .role-list li i { color: var(--primary); margin-top: 3px; }

        /* Steps */
        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; counter-reset: step; position: relative; }
        .step { position: relative; padding: 28px 24px; background: #fff; border: 1px solid var(--line); border-radius: var(--radius); }
        .step::before {
            counter-increment: step; content: counter(step, decimal-leading-zero);
            font-weight: 800; font-size: .85rem; color: var(--primary); background: var(--primary-50);
            padding: 4px 10px; border-radius: 8px; display: inline-block; margin-bottom: 16px;
        }
        .step h4 { font-size: 1.05rem; margin-bottom: 6px; }
        .step p { color: var(--muted); font-size: .92rem; }

        /* About */
        .about-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 64px; align-items: center; }
        .about-grid h2 { font-size: clamp(1.9rem, 3.4vw, 2.5rem); letter-spacing: -.02em; line-height: 1.2; margin-bottom: 18px; }
        .about-grid p { color: var(--muted); margin-bottom: 16px; font-size: 1.02rem; }
        .tech { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .tech div { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 18px 14px; text-align: center; font-weight: 600; font-size: .9rem; transition: border-color .2s, transform .2s; }
        .tech div:hover { border-color: var(--primary-100); transform: translateY(-2px); }
        .tech i { display: block; font-size: 1.6rem; margin-bottom: 8px; color: var(--primary); }

        /* CTA */
        .cta-box {
            border-radius: 28px; padding: 64px 48px; text-align: center; color: #fff; position: relative; overflow: hidden;
            background: linear-gradient(135deg, #312e81 0%, var(--primary) 50%, #7c3aed 100%);
        }
        .cta-box::before { content: ''; position: absolute; inset: 0; background: radial-gradient(500px 260px at 80% 0%, rgba(255,255,255,.18), transparent 70%); pointer-events: none; }
        .cta-box h2 { font-size: clamp(1.8rem, 3.2vw, 2.5rem); letter-spacing: -.02em; margin-bottom: 12px; position: relative; }
        .cta-box p { opacity: .85; max-width: 560px; margin: 0 auto 28px; position: relative; }
        .cta-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; position: relative; }

        /* Footer */
        footer { background: #0b1120; color: #94a3b8; padding: 72px 0 28px; }
        .footer-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 48px; }
        footer .brand { color: #fff; margin-bottom: 14px; }
        footer p { font-size: .92rem; max-width: 320px; }
        footer h4 { color: #fff; font-size: .9rem; margin-bottom: 16px; }
        footer ul { list-style: none; display: grid; gap: 10px; }
        footer a { text-decoration: none; color: #94a3b8; font-size: .92rem; transition: color .2s; display: inline-flex; align-items: center; gap: 8px; }
        footer a:hover { color: #fff; }
        .socials { display: flex; gap: 10px; margin-top: 20px; }
        .socials a { width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.06); justify-content: center; }
        .socials a:hover { background: var(--primary); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); padding-top: 24px; display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: .85rem; }

        /* Reveal on scroll */
        .reveal { opacity: 0; transform: translateY(16px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .scan .line { animation: none; }
            html { scroll-behavior: auto; }
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1024px) {
            .hero-grid, .about-grid { grid-template-columns: 1fr; gap: 56px; }
            .hero { padding-top: 120px; }
            .hero-visual { max-width: 620px; margin: 0 auto; width: 100%; }
            .features { grid-template-columns: 1fr 1fr; }
            .feature.featured { grid-column: span 2; }
            .steps { grid-template-columns: 1fr 1fr; }
            .strip-grid { grid-template-columns: 1fr 1fr; }
            .strip-item:nth-child(3) { border-left: 0; }
            .strip-item:nth-child(n+3) { border-top: 1px solid var(--line); }
            .role-panel.active { grid-template-columns: 1fr; gap: 28px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .menu-btn { display: inline-flex; }
            .nav-links {
                position: fixed; top: 72px; left: 0; right: 0;
                flex-direction: column; align-items: stretch; gap: 4px;
                background: #fff; border-bottom: 1px solid var(--line); box-shadow: var(--shadow-md);
                padding: 12px 24px 20px;
                transform: translateY(-8px); opacity: 0; visibility: hidden;
                transition: opacity .2s, transform .2s, visibility .2s;
            }
            .nav-links.open { opacity: 1; transform: none; visibility: visible; }
            .nav-links a:not(.btn) { padding: 12px 0; border-bottom: 1px solid var(--line); }
            .nav-links .btn { margin-top: 12px; }
            .nav-actions .btn-login-desktop { display: none; }
            section { padding: 72px 0; }
            .features, .steps, .role-list, .footer-grid { grid-template-columns: 1fr; }
            .feature.featured { grid-column: auto; grid-template-columns: 1fr; }
            .strip-grid { grid-template-columns: 1fr; }
            .strip-item + .strip-item { border-left: 0; border-top: 1px solid var(--line); }
            .role-panel { padding: 24px; }
            .cta-box { padding: 48px 24px; border-radius: 22px; }
            .float-1 { right: 0; top: -14px; }
            .float-2 { left: 0; bottom: -18px; }
            .tech { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .container { padding: 0 18px; }
            .hero-actions .btn { width: 100%; }
            .m-stats { grid-template-columns: 1fr 1fr; }
            .m-stats .m-stat:last-child { display: none; }
            .footer-bottom { justify-content: center; text-align: center; }
        }
    </style>
    <noscript><style>.intro { display: none !important; } body.intro-lock { overflow: auto; }</style></noscript>
    <style>
        /* ================= Intro splash ================= */
        @property --hole { syntax: '<length>'; inherits: false; initial-value: -120px; }

        body.intro-lock { overflow: hidden; }

        /* Site waits slightly zoomed in, then settles into place as the intro opens */
        body > .nav, body > main, body > footer {
            transition: transform 1.1s cubic-bezier(.22, 1, .36, 1), filter 1.1s cubic-bezier(.22, 1, .36, 1);
            transform-origin: 0% 100vh;
        }
        body.intro-lock > .nav, body.intro-lock > main, body.intro-lock > footer {
            transform: scale(1.06);
            filter: blur(6px);
        }

        .intro {
            --cx: 50%; --cy: 50%; --hole: -120px;   /* negative = fully closed, nothing shows through */
            position: fixed; inset: 0; z-index: 3000;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 18px; padding: 24px; text-align: center; color: #fff; overflow: hidden; cursor: pointer;
            /* Deep navy base with soft indigo and pink light, so the gradient logo stands out */
            background:
                radial-gradient(60% 55% at 50% 45%, rgba(79, 70, 229, .32), transparent 70%),
                radial-gradient(40% 40% at 72% 30%, rgba(219, 39, 119, .16), transparent 70%),
                radial-gradient(45% 45% at 28% 72%, rgba(124, 58, 237, .18), transparent 70%),
                linear-gradient(180deg, #0b1023 0%, #070a18 100%);
            /* The opening: a soft-edged circle grows out of the logo and reveals the website */
            -webkit-mask-image: radial-gradient(circle at var(--cx) var(--cy), transparent var(--hole), #000 calc(var(--hole) + 90px));
                    mask-image: radial-gradient(circle at var(--cx) var(--cy), transparent var(--hole), #000 calc(var(--hole) + 90px));
        }
        .intro[hidden] { display: none !important; }

        /* Faint grid that fades out towards the edges */
        .intro::before {
            content: ''; position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, .045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .045) 1px, transparent 1px);
            background-size: 56px 56px;
            -webkit-mask-image: radial-gradient(ellipse 60% 55% at 50% 45%, #000 20%, transparent 75%);
                    mask-image: radial-gradient(ellipse 60% 55% at 50% 45%, #000 20%, transparent 75%);
        }

        /* Slow drifting light behind the logo */
        .intro-glow {
            position: absolute; width: 46vmax; height: 46vmax; border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, .28), rgba(219, 39, 119, .10) 45%, transparent 70%);
            filter: blur(30px); pointer-events: none;
            animation: intro-float 12s ease-in-out infinite alternate;
        }
        @keyframes intro-float {
            from { transform: translate(-6vmax, -3vmax) scale(.95); }
            to   { transform: translate(6vmax, 3vmax) scale(1.05); }
        }

        .intro-content { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; gap: 18px; }

        .intro-brand { display: flex; align-items: center; gap: 22px; }
        .intro-logo-wrap { position: relative; width: 96px; height: 96px; flex-shrink: 0; }
        .intro-logo {
            position: relative; width: 100%; height: 100%; border-radius: 26px; overflow: hidden;
            display: grid; place-items: center; font-size: 42px; color: #fff;
            background: linear-gradient(135deg, #4f46e5 0%, #db2777 100%);
            box-shadow: 0 20px 60px -10px rgba(124, 58, 237, .55), 0 0 0 1px rgba(255, 255, 255, .14);
            animation: intro-in 1s cubic-bezier(.22, 1, .36, 1) backwards;
            transition: transform .5s cubic-bezier(.34, 1.56, .64, 1), box-shadow .5s ease;
        }
        /* Light sweep across the logo */
        .intro-logo::after {
            content: ''; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
            background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, .5) 50%, transparent 65%) no-repeat;
            background-size: 250% 100%; background-position: 150% 0;
            animation: intro-sheen 3.2s 1.2s ease-in-out infinite;
        }
        @keyframes intro-sheen {
            0% { background-position: 150% 0; }
            40%, 100% { background-position: -150% 0; }
        }

        /* Rings that expand from the logo when you press Space */
        .intro-ring {
            position: absolute; inset: 0; border-radius: 26px; pointer-events: none;
            border: 2px solid rgba(255, 255, 255, .7); opacity: 0;
        }

        .intro-title {
            font-size: clamp(3rem, 8vw, 5.2rem); font-weight: 800; letter-spacing: -.04em; line-height: 1;
            color: #fff; text-shadow: none;
            animation: intro-in 1s .15s cubic-bezier(.22, 1, .36, 1) backwards;
        }
        .intro-sub {
            font-size: clamp(.95rem, 2vw, 1.15rem); font-weight: 500; color: #a5b4fc; max-width: 560px; margin-top: 4px;
            animation: intro-in 1s .3s cubic-bezier(.22, 1, .36, 1) backwards;
        }
        .intro-hint {
            margin-top: 22px; display: inline-flex; align-items: center; gap: 12px;
            padding: 8px 18px 8px 8px; border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .3); background: rgba(255, 255, 255, .1); color: #fff;
            font: 500 .92rem/1 'Inter', sans-serif; cursor: pointer;
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            animation: intro-in 1s .5s cubic-bezier(.22, 1, .36, 1) backwards;
            transition: background .25s ease, border-color .25s ease;
        }
        .intro-hint:hover { background: rgba(255, 255, 255, .18); border-color: rgba(255, 255, 255, .5); }
        .intro-hint:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
        .intro-key {
            display: inline-grid; place-items: center; min-width: 64px; height: 30px; padding: 0 12px;
            border-radius: 8px; background: #fff; color: #312e81;
            font: 700 .75rem/1 'Inter', sans-serif; letter-spacing: .08em; text-transform: uppercase;
            box-shadow: 0 3px 0 rgba(255, 255, 255, .35);
            animation: intro-key 2.4s 1.6s ease-in-out infinite;
        }
        @keyframes intro-key {
            0%, 70%, 100% { transform: translateY(0); box-shadow: 0 3px 0 rgba(255, 255, 255, .35); }
            80% { transform: translateY(2px); box-shadow: 0 1px 0 rgba(255, 255, 255, .35); }
        }
        @keyframes intro-in {
            from { opacity: 0; transform: translateY(16px) scale(.96); filter: blur(6px); }
            to   { opacity: 1; transform: none; filter: none; }
        }

        /* ---- Step 1: pressed ---- */
        .intro.is-pressed .intro-logo { transform: scale(1.08); box-shadow: 0 0 0 1px rgba(255,255,255,.5), 0 0 90px 10px rgba(196, 181, 253, .55); }
        .intro.is-pressed .intro-key { animation: none; transform: translateY(2px); box-shadow: 0 1px 0 rgba(255, 255, 255, .35); }
        .intro.is-pressed .intro-ring { animation: intro-ring 1s cubic-bezier(.22, 1, .36, 1) forwards; }
        .intro.is-pressed .intro-ring:nth-child(2) { animation-delay: .12s; }
        .intro.is-pressed .intro-title,
        .intro.is-pressed .intro-sub,
        .intro.is-pressed .intro-hint {
            animation: intro-out .45s cubic-bezier(.4, 0, .2, 1) forwards;
        }
        .intro.is-pressed .intro-sub { animation-delay: .04s; }
        .intro.is-pressed .intro-hint { animation-delay: .08s; }
        @keyframes intro-ring {
            from { opacity: .9; transform: scale(1); }
            to   { opacity: 0; transform: scale(2.6); }
        }
        @keyframes intro-out {
            from { opacity: 1; transform: none; filter: none; }
            to   { opacity: 0; transform: translateY(-10px); filter: blur(4px); }
        }

        /* ---- Step 2: opening ---- */
        .intro.is-opening { transition: --hole 1.25s cubic-bezier(.65, 0, .35, 1); --hole: 170vmax; pointer-events: none; }
        .intro.is-opening .intro-logo { transform: scale(.85); opacity: 0; transition: transform .5s ease, opacity .4s ease; }

        /* Browsers without @property support get a simple fade instead */
        .intro.is-fading { transition: opacity .7s ease; opacity: 0; pointer-events: none; }

        @media (max-width: 480px) {
            .intro-brand { gap: 14px; }
            .intro-logo-wrap { width: 68px; height: 68px; }
            .intro-logo { border-radius: 20px; font-size: 30px; }
            .intro-ring { border-radius: 20px; }
        }

        h1[tabindex="-1"]:focus { outline: none; }

        @media (prefers-reduced-motion: reduce) {
            .intro, .intro *, .intro *::after, body > .nav, body > main, body > footer { animation: none !important; transition: none !important; }
            body.intro-lock > .nav, body.intro-lock > main, body.intro-lock > footer { transform: none; filter: none; }
        }
    </style>
</head>
<body class="intro-lock">

    <!-- ================= INTRO SPLASH ================= -->
    <div class="intro" id="intro" role="dialog" aria-modal="true" aria-labelledby="intro-title">
        <span class="intro-glow" aria-hidden="true"></span>
        <div class="intro-content">
            <div class="intro-brand">
                <div class="intro-logo-wrap" id="intro-logo">
                    <span class="intro-ring" aria-hidden="true"></span>
                    <span class="intro-ring" aria-hidden="true"></span>
                    <div class="intro-logo" aria-hidden="true"><i class="fas fa-graduation-cap"></i></div>
                </div>
                <h2 class="intro-title" id="intro-title">NeoEdu</h2>
            </div>
            <p class="intro-sub">Student Performance Evaluation &amp; Management System</p>
            <button type="button" class="intro-hint" id="intro-enter">
                <span class="intro-key" id="intro-key">Space</span>
                <span id="intro-hint-text">Press to enter</span>
            </button>
        </div>
    </div>

    <!-- ================= NAVBAR ================= -->
    <header class="nav" id="navbar">
        <div class="container nav-inner">
            <a class="brand" href="{{ route('landing') }}" aria-label="NeoEdu home">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
                NeoEdu
            </a>

            <nav class="nav-links" id="navLinks" aria-label="Main">
                <a href="#features">Features</a>
                <a href="#roles">Portals</a>
                <a href="#how">How it works</a>
                <a href="#about">About</a>
                <a class="btn btn-primary" href="{{ route('login') }}"><i class="fas fa-arrow-right-to-bracket"></i> Sign in</a>
            </nav>

            <div class="nav-actions">
                <button class="menu-btn" id="menuBtn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="navLinks">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        <!-- ================= HERO ================= -->
        <section class="hero">
            <div class="container hero-grid">
                <div class="reveal">
                    <span class="eyebrow"><span class="pill">New</span> AI face-recognition attendance</span>
                    <h1 tabindex="-1">Student performance, <span class="hl">evaluated and managed</span> in one place.</h1>
                    <p class="hero-lead">
                        NeoEdu brings attendance, courses, timetables, assessments and results together in secure,
                        role-based portals for administrators, teachers, students and parents.
                    </p>
                    <div class="hero-actions">
                        <a class="btn btn-primary btn-lg" href="{{ route('login') }}">
                            Sign in to dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                        <a class="btn btn-ghost btn-lg" href="#features">
                            <i class="fas fa-layer-group"></i> Explore features
                        </a>
                    </div>
                    <div class="hero-points">
                        <span><i class="fas fa-circle-check"></i> Role-based access</span>
                        <span><i class="fas fa-circle-check"></i> Geo-verified attendance</span>
                        <span><i class="fas fa-circle-check"></i> Real-time analytics</span>
                    </div>
                </div>

                <div class="hero-visual reveal" aria-hidden="true">
                    <div class="mockup">
                        <div class="mockup-bar"><i></i><i></i><i></i><span>neoedu / teacher-dashboard</span></div>
                        <div class="mockup-body">
                            <div class="mockup-side">
                                <b class="on"><i class="fas fa-house"></i></b>
                                <b><i class="fas fa-book-open"></i></b>
                                <b><i class="fas fa-calendar-days"></i></b>
                                <b><i class="fas fa-clipboard-list"></i></b>
                                <b><i class="fas fa-chart-simple"></i></b>
                            </div>
                            <div class="mockup-main">
                                <div class="m-welcome">
                                    <strong>Welcome back 👋</strong>
                                    <small>Here's your teaching overview for today</small>
                                </div>
                                <div class="m-stats">
                                    <div class="m-stat"><i class="fas fa-book c-indigo"></i><strong>10</strong><small>Courses</small></div>
                                    <div class="m-stat"><i class="fas fa-user-check c-green"></i><strong>94%</strong><small>Attendance</small></div>
                                    <div class="m-stat"><i class="fas fa-list-check c-amber"></i><strong>6</strong><small>Assignments</small></div>
                                </div>
                                <div class="m-chart">
                                    <div class="m-chart-head"><strong>Class performance</strong><span>This term</span></div>
                                    <div class="bars">
                                        <span style="height:45%"></span><span style="height:62%"></span><span style="height:54%"></span>
                                        <span class="hi" style="height:86%"></span><span style="height:70%"></span><span style="height:78%"></span><span style="height:58%"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="float-card float-1">
                        <span class="ic c-green"><i class="fas fa-face-smile"></i></span>
                        <div>Attendance marked<small>Face verified · on campus</small></div>
                    </div>
                    <div class="float-card float-2">
                        <span class="ic c-indigo"><i class="fas fa-bell"></i></span>
                        <div>Quiz results published<small>Notified students &amp; parents</small></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= STRIP ================= -->
        <div class="strip">
            <div class="container strip-grid">
                <div class="strip-item"><i class="fas fa-users-gear"></i><div><strong>4 dedicated portals</strong><span>Admin, teacher, student &amp; parent</span></div></div>
                <div class="strip-item"><i class="fas fa-fingerprint"></i><div><strong>AI attendance</strong><span>Face recognition with location check</span></div></div>
                <div class="strip-item"><i class="fas fa-chart-line"></i><div><strong>Performance insights</strong><span>Marks, progress &amp; reports</span></div></div>
                <div class="strip-item"><i class="fas fa-shield-halved"></i><div><strong>Secure by design</strong><span>Role-based permissions</span></div></div>
            </div>
        </div>

        <!-- ================= FEATURES ================= -->
        <section id="features">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">Features</span>
                    <h2>Everything your institution needs to run academics</h2>
                    <p>From the first class of the term to final results, NeoEdu covers the full academic cycle.</p>
                </div>

                <div class="features">
                    <article class="feature featured reveal">
                        <div>
                            <div class="f-icon c-indigo"><i class="fas fa-fingerprint"></i></div>
                            <h3>AI face-recognition attendance</h3>
                            <p>Mark attendance in seconds. Each check-in is verified against the student's face and the campus location, so proxy attendance becomes a thing of the past.</p>
                            <ul>
                                <li><i class="fas fa-check"></i> Automatic face matching powered by Python</li>
                                <li><i class="fas fa-check"></i> Geo-fenced to your campus boundary</li>
                                <li><i class="fas fa-check"></i> Instant attendance records and analytics</li>
                            </ul>
                        </div>
                        <div class="scan" aria-hidden="true">
                            <i class="fas fa-user face"></i>
                            <span class="frame"></span>
                            <span class="line"></span>
                            <div class="tag"><i class="fas fa-circle-check"></i> Match found · Present</div>
                        </div>
                    </article>

                    <article class="feature reveal">
                        <div class="f-icon c-green"><i class="fas fa-calendar-days"></i></div>
                        <h3>Classes &amp; timetables</h3>
                        <p>Organise courses, classes and weekly schedules so every teacher and student knows where to be.</p>
                    </article>
                    <article class="feature reveal">
                        <div class="f-icon c-amber"><i class="fas fa-clipboard-list"></i></div>
                        <h3>Assignments &amp; quizzes</h3>
                        <p>Publish tasks and quizzes, collect submissions online and grade them from one place.</p>
                    </article>
                    <article class="feature reveal">
                        <div class="f-icon c-sky"><i class="fas fa-square-poll-vertical"></i></div>
                        <h3>Mid &amp; final marks</h3>
                        <p>Record exam results and generate clear, consistent performance reports for every student.</p>
                    </article>
                    <article class="feature reveal">
                        <div class="f-icon c-violet"><i class="fas fa-chart-pie"></i></div>
                        <h3>Analytics &amp; reports</h3>
                        <p>Track department progress, get alerts on results and spot students who need support early.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================= ROLES ================= -->
        <section id="roles" class="soft">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">Portals</span>
                    <h2>A focused workspace for every role</h2>
                    <p>Each user sees only what they need, with permissions enforced throughout the system.</p>
                </div>

                <div class="roles-wrap reveal">
                    <div class="roles-tabs" role="tablist" aria-label="User roles">
                        <button class="role-tab" role="tab" aria-selected="true" aria-controls="role-admin" id="tab-admin"><i class="fas fa-user-shield"></i> Admin</button>
                        <button class="role-tab" role="tab" aria-selected="false" aria-controls="role-teacher" id="tab-teacher"><i class="fas fa-chalkboard-user"></i> Teacher</button>
                        <button class="role-tab" role="tab" aria-selected="false" aria-controls="role-student" id="tab-student"><i class="fas fa-user-graduate"></i> Student</button>
                        <button class="role-tab" role="tab" aria-selected="false" aria-controls="role-parent" id="tab-parent"><i class="fas fa-people-roof"></i> Parent</button>
                    </div>

                    <div class="role-panel active" role="tabpanel" id="role-admin" aria-labelledby="tab-admin">
                        <div>
                            <h3>Administrator</h3>
                            <p>Full control over users, academic structure and system settings, with institution-wide reporting.</p>
                            <a class="btn btn-primary" href="{{ route('login') }}">Admin sign in <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-users"></i> Manage users, teachers and students</li>
                            <li><i class="fas fa-book"></i> Set up courses and classes</li>
                            <li><i class="fas fa-microchip"></i> Train face-recognition data</li>
                            <li><i class="fas fa-sliders"></i> Configure system settings</li>
                        </ul>
                    </div>

                    <div class="role-panel" role="tabpanel" id="role-teacher" aria-labelledby="tab-teacher">
                        <div>
                            <h3>Teacher</h3>
                            <p>Run classes efficiently, from taking attendance to publishing results and tracking progress.</p>
                            <a class="btn btn-primary" href="{{ route('login') }}">Teacher sign in <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-camera"></i> Mark attendance with face recognition</li>
                            <li><i class="fas fa-cloud-arrow-up"></i> Upload assignments and quizzes</li>
                            <li><i class="fas fa-star"></i> Enter mid and final marks</li>
                            <li><i class="fas fa-calendar-week"></i> View classes and timetable</li>
                        </ul>
                    </div>

                    <div class="role-panel" role="tabpanel" id="role-student" aria-labelledby="tab-student">
                        <div>
                            <h3>Student</h3>
                            <p>Stay on top of coursework, attendance and grades from any device.</p>
                            <a class="btn btn-primary" href="{{ route('login') }}">Student sign in <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-calendar-check"></i> View attendance records</li>
                            <li><i class="fas fa-list-check"></i> Submit assignments and quizzes</li>
                            <li><i class="fas fa-chart-line"></i> Check grades and reports</li>
                            <li><i class="fas fa-clock"></i> See the class timetable</li>
                        </ul>
                    </div>

                    <div class="role-panel" role="tabpanel" id="role-parent" aria-labelledby="tab-parent">
                        <div>
                            <h3>Parent</h3>
                            <p>Follow your child's academic journey with real-time visibility and alerts.</p>
                            <a class="btn btn-primary" href="{{ route('login') }}">Parent sign in <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-chart-simple"></i> Monitor performance</li>
                            <li><i class="fas fa-bell"></i> Attendance and grade alerts</li>
                            <li><i class="fas fa-file-lines"></i> View result reports</li>
                            <li><i class="fas fa-route"></i> Track academic progress</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= HOW IT WORKS ================= -->
        <section id="how">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">How it works</span>
                    <h2>From setup to results in four steps</h2>
                </div>
                <div class="steps">
                    <div class="step reveal"><h4>Set up the institution</h4><p>Admins add users, courses, classes and the campus location.</p></div>
                    <div class="step reveal"><h4>Teach and track</h4><p>Teachers take AI-verified attendance and publish coursework.</p></div>
                    <div class="step reveal"><h4>Learn and submit</h4><p>Students follow the timetable, submit work and take quizzes.</p></div>
                    <div class="step reveal"><h4>Evaluate and report</h4><p>Marks become reports and insights for teachers and parents.</p></div>
                </div>
            </div>
        </section>

        <!-- ================= ABOUT ================= -->
        <section id="about" class="soft">
            <div class="container about-grid">
                <div class="reveal">
                    <span class="kicker">About the project</span>
                    <h2>Built to modernise academic management</h2>
                    <p>
                        <strong>NeoEdu</strong> is a Student Performance Evaluation &amp; Management System that digitises
                        and streamlines the academic and administrative work of modern institutions.
                    </p>
                    <p>
                        It centralises students, teachers, attendance, assessments and results in one secure,
                        scalable platform, developed as a Final Year Project.
                    </p>
                </div>
                <div class="tech reveal">
                    <div><i class="fab fa-laravel"></i>Laravel</div>
                    <div><i class="fas fa-database"></i>MySQL</div>
                    <div><i class="fab fa-python"></i>Python AI</div>
                    <div><i class="fab fa-bootstrap"></i>Bootstrap</div>
                    <div><i class="fas fa-code"></i>jQuery</div>
                    <div><i class="fas fa-plug"></i>REST API</div>
                </div>
            </div>
        </section>

        <!-- ================= CTA ================= -->
        <section id="contact">
            <div class="container">
                <div class="cta-box reveal">
                    <h2>Ready to get started?</h2>
                    <p>Authorised users can sign in to access their dashboard and all tools for their role.</p>
                    <div class="cta-actions">
                        <a class="btn btn-white btn-lg" href="{{ route('login') }}">Sign in to dashboard <i class="fas fa-arrow-right"></i></a>
                        <a class="btn btn-outline-white btn-lg" href="mailto:support@neoedu.com"><i class="fas fa-envelope"></i> Contact support</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a class="brand" href="{{ route('landing') }}">
                        <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span> NeoEdu
                    </a>
                    <p>A student performance evaluation and management system for modern educational institutions.</p>
                    <div class="socials">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div>
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#roles">Portals</a></li>
                        <li><a href="#how">How it works</a></li>
                        <li><a href="{{ route('login') }}">Sign in</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="mailto:support@neoedu.com"><i class="fas fa-envelope"></i> support@neoedu.com</a></li>
                        @if(!empty($contact_phone))
                            <li><a href="tel:{{ preg_replace('/\s+/', '', $contact_phone) }}"><i class="fas fa-phone"></i> {{ $contact_phone }}</a></li>
                        @endif
                    </ul>
                </div>
                <div>
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms_of_use') }}">Terms of Use</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ now()->year }} NeoEdu. All rights reserved.</span>
                <span>Final Year Project</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // Navbar shadow on scroll
            var navbar = document.getElementById('navbar');
            var onScroll = function () { navbar.classList.toggle('scrolled', window.scrollY > 10); };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            // Mobile menu
            var menuBtn = document.getElementById('menuBtn');
            var navLinks = document.getElementById('navLinks');
            function setMenu(open) {
                navLinks.classList.toggle('open', open);
                menuBtn.setAttribute('aria-expanded', open);
                menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                // Swap the icon class instead of replacing the element, so the clicked target stays in the DOM
                var icon = menuBtn.querySelector('i');
                icon.classList.toggle('fa-bars', !open);
                icon.classList.toggle('fa-xmark', open);
            }
            menuBtn.addEventListener('click', function (e) {
                e.stopPropagation();   // don't let the "click outside" handler see this click
                setMenu(!navLinks.classList.contains('open'));
            });
            navLinks.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
            document.addEventListener('click', function (e) {
                if (navLinks.classList.contains('open') && !navLinks.contains(e.target) && !menuBtn.contains(e.target)) setMenu(false);
            });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
            window.addEventListener('resize', function () { if (window.innerWidth > 768) setMenu(false); });

            // Role tabs
            var tabs = document.querySelectorAll('.role-tab');
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (t) {
                        t.setAttribute('aria-selected', 'false');
                        document.getElementById(t.getAttribute('aria-controls')).classList.remove('active');
                    });
                    tab.setAttribute('aria-selected', 'true');
                    document.getElementById(tab.getAttribute('aria-controls')).classList.add('active');
                });
            });

            // Reveal on scroll (no external library)
            var items = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) { entry.target.classList.add('in'); io.unobserve(entry.target); }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                items.forEach(function (el) { io.observe(el); });
            } else {
                items.forEach(function (el) { el.classList.add('in'); });
            }
        })();
    </script>
    <script>
        // Intro splash: Space, Enter, click or tap -> logo pulses, then the website opens out of the logo.
        (function () {
            var intro = document.getElementById('intro');
            if (!intro) return;

            var hero = document.querySelector('.hero h1');
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var canOpen = !!(window.CSS && CSS.registerProperty) && CSS.supports('(mask-image: none) or (-webkit-mask-image: none)');
            var started = false;

            if (window.matchMedia('(pointer: coarse)').matches) {
                document.getElementById('intro-key').textContent = 'Tap';
                document.getElementById('intro-hint-text').textContent = 'anywhere to enter';
            }

            function finish() {
                intro.hidden = true;
                if (hero) hero.focus({ preventScroll: true });
            }

            function start() {
                if (started) return;
                started = true;

                if (reduceMotion) {
                    document.body.classList.remove('intro-lock');
                    finish();
                    return;
                }

                // The website is revealed from the bottom-left corner, sweeping up to the top-right
                intro.style.setProperty('--cx', '0px');
                intro.style.setProperty('--cy', window.innerHeight + 'px');

                intro.classList.add('is-pressed');

                window.setTimeout(function () {
                    document.body.classList.remove('intro-lock');          // website settles into place
                    intro.classList.add(canOpen ? 'is-opening' : 'is-fading');
                }, 520);

                window.setTimeout(finish, 1850);
            }

            intro.addEventListener('click', start);
            document.addEventListener('keydown', function (e) {
                if (started) return;
                if (e.key === ' ' || e.code === 'Space' || e.key === 'Enter') {
                    e.preventDefault();   // stop Space from scrolling the page behind the intro
                    start();
                }
            });
        })();
    </script>
</body>
</html>