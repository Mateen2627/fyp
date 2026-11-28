<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sign in to NeoEdu, the Student Performance Evaluation & Management System.">
    <meta name="theme-color" content="#4f46e5">
    <title>Sign in | {{ config('app.name', 'NeoEdu') }}</title>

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
            --bg-soft: #f8fafc;
            --danger: #dc2626;
            --danger-50: #fef2f2;
            --danger-100: #fecaca;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: #fff;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--primary-100); outline-offset: 2px; border-radius: 6px; }

        .auth { display: grid; grid-template-columns: 5fr 6fr; min-height: 100vh; min-height: 100dvh; }

        /* ---------- Brand panel ---------- */
        .brand-panel {
            position: sticky; top: 0; height: 100vh; height: 100dvh;
            color: #fff; padding: 44px 52px;
            display: flex; flex-direction: column; justify-content: space-between; gap: 32px;
            background: linear-gradient(150deg, #312e81 0%, var(--primary) 45%, #7c3aed 100%);
            overflow: hidden; isolation: isolate;
        }
        .brand-panel::before {
            content: ''; position: absolute; inset: 0; z-index: -1; opacity: .35;
            background-image: linear-gradient(rgba(255,255,255,.12) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse at 30% 20%, #000 10%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at 30% 20%, #000 10%, transparent 70%);
        }
        .brand-panel::after {
            content: ''; position: absolute; z-index: -1; width: 520px; height: 520px; right: -200px; bottom: -200px;
            background: radial-gradient(circle, rgba(219, 39, 119, .45), transparent 65%);
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 800; font-size: 1.3rem; letter-spacing: -.02em; }
        .brand-mark { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; font-size: .95rem; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.25); }

        .brand-copy h1 { font-size: clamp(1.8rem, 2.6vw, 2.4rem); line-height: 1.15; letter-spacing: -.025em; font-weight: 800; margin-bottom: 14px; }
        .brand-copy > p { color: rgba(255,255,255,.78); max-width: 440px; margin-bottom: 30px; }

        .highlights { list-style: none; display: grid; gap: 12px; max-width: 440px; }
        .highlights li {
            display: flex; gap: 14px; align-items: flex-start; padding: 14px 16px; border-radius: 14px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
        }
        .highlights .ic { flex-shrink: 0; width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: rgba(255,255,255,.14); }
        .highlights strong { display: block; font-size: .92rem; font-weight: 600; }
        .highlights span { font-size: .82rem; color: rgba(255,255,255,.7); }

        .brand-foot { display: flex; justify-content: space-between; align-items: center; gap: 16px; font-size: .8rem; color: rgba(255,255,255,.6); }
        .brand-foot a { text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .brand-foot a:hover { color: #fff; }

        /* ---------- Form panel ---------- */
        .form-panel { display: flex; flex-direction: column; padding: 28px 24px; background: #fff; }
        .form-top { display: flex; justify-content: space-between; align-items: center; gap: 16px; max-width: 440px; width: 100%; margin: 0 auto; }
        .mobile-brand { display: none; color: var(--ink); }
        .mobile-brand .brand-mark { background: linear-gradient(135deg, var(--primary), var(--accent)); border: 0; color: #fff; }
        .back-link { margin-left: auto; text-decoration: none; font-size: .88rem; font-weight: 500; color: var(--muted); display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 10px; transition: background .2s, color .2s; }
        .back-link:hover { background: var(--bg-soft); color: var(--ink); }

        .form-wrap { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 0; }
        .card { width: 100%; max-width: 440px; }
        .card-head { margin-bottom: 28px; }
        .card-head h2 { font-size: 1.85rem; letter-spacing: -.025em; font-weight: 800; margin-bottom: 6px; }
        .card-head p { color: var(--muted); }

        .alert {
            display: flex; gap: 12px; padding: 14px 16px; border-radius: 12px; margin-bottom: 22px;
            background: var(--danger-50); border: 1px solid var(--danger-100); color: #991b1b; font-size: .9rem;
        }
        .alert i { color: var(--danger); margin-top: 3px; }
        .alert strong { display: block; margin-bottom: 2px; }
        .alert ul { padding-left: 18px; }

        .field { margin-bottom: 18px; }
        .field-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px; }
        .field label { font-size: .88rem; font-weight: 600; color: var(--ink-2); }
        .link { font-size: .85rem; font-weight: 600; color: var(--primary); text-decoration: none; }
        .link:hover { color: var(--primary-600); text-decoration: underline; }

        .input-wrap { position: relative; }
        .input-wrap > i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .95rem; pointer-events: none; transition: color .2s; }
        .input {
            width: 100%; height: 50px; padding: 0 16px 0 46px;
            font: 500 .95rem 'Inter', sans-serif; color: var(--ink);
            background: var(--bg-soft); border: 1px solid var(--line); border-radius: 12px;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .input::placeholder { color: #94a3b8; font-weight: 400; }
        .input:hover { border-color: #cbd5e1; }
        .input:focus { outline: none; background: #fff; border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-50); }
        .input-wrap:focus-within > i { color: var(--primary); }
        .input.has-toggle { padding-right: 50px; }
        .input.is-invalid { border-color: var(--danger); background: #fff; }
        .input.is-invalid:focus { box-shadow: 0 0 0 4px var(--danger-50); }

        .toggle-pass {
            position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
            width: 38px; height: 38px; border: 0; border-radius: 10px; background: transparent;
            color: #94a3b8; cursor: pointer; display: grid; place-items: center; transition: color .2s, background .2s;
        }
        .toggle-pass:hover { color: var(--primary); background: var(--primary-50); }
        .toggle-pass i { pointer-events: none; }

        .error-text { color: var(--danger); font-size: .8rem; margin-top: 6px; display: flex; gap: 6px; align-items: center; }
        .caps-hint { display: none; color: #b45309; font-size: .8rem; margin-top: 6px; gap: 6px; align-items: center; }
        .caps-hint.show { display: flex; }

        .row { display: flex; justify-content: space-between; align-items: center; margin: 6px 0 24px; }
        .check { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; font-size: .9rem; color: var(--ink-2); user-select: none; }
        .check input { width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer; }

        .btn-submit {
            width: 100%; height: 52px; border: 0; border-radius: 12px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            font: 600 1rem 'Inter', sans-serif; color: #fff; background: var(--primary);
            box-shadow: 0 10px 24px -10px rgba(79, 70, 229, .7);
            transition: background .2s, transform .15s, box-shadow .2s;
        }
        .btn-submit:hover { background: var(--primary-600); box-shadow: 0 14px 28px -12px rgba(79, 70, 229, .8); }
        .btn-submit:active { transform: scale(.99); }
        .btn-submit:disabled { opacity: .8; cursor: wait; }
        .spinner { width: 18px; height: 18px; border-radius: 50%; border: 2px solid rgba(255,255,255,.35); border-top-color: #fff; animation: spin .8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .help { margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--line); text-align: center; font-size: .88rem; color: var(--muted); }
        .help a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .help a:hover { text-decoration: underline; }

        .form-foot { max-width: 440px; width: 100%; margin: 0 auto; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px 16px; font-size: .8rem; color: #94a3b8; }
        .form-foot a { text-decoration: none; }
        .form-foot a:hover { color: var(--ink-2); }
        .form-foot nav { display: flex; gap: 16px; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1024px) {
            .auth { grid-template-columns: 1fr; }
            .brand-panel { display: none; }
            .mobile-brand { display: inline-flex; }
            .form-panel { background: linear-gradient(180deg, var(--primary-50) 0%, #fff 280px); min-height: 100vh; min-height: 100dvh; }
            .card { background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 32px 28px; box-shadow: 0 20px 40px -24px rgba(15, 23, 42, .25); }
        }
        @media (max-width: 480px) {
            .form-panel { padding: 20px 16px; }
            .card { padding: 26px 20px; border-radius: 18px; }
            .card-head h2 { font-size: 1.55rem; }
            .back-link span { display: none; }
            .form-foot { justify-content: center; text-align: center; }
            .input { font-size: 16px; } /* prevents iOS zoom on focus */
        }
        @media (max-height: 760px) and (min-width: 1025px) {
            .brand-panel { padding: 32px 44px; }
            .highlights li:nth-child(3) { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { .spinner { animation-duration: 2s; } }
    </style>
</head>
<body>
    <div class="auth">
        <!-- ================= Brand panel (desktop) ================= -->
        <aside class="brand-panel" aria-hidden="false">
            <a class="brand" href="{{ route('landing') }}">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span> NeoEdu
            </a>

            <div class="brand-copy">
                <h1>Student Performance Evaluation &amp; Management System</h1>
                <p>Attendance, coursework, timetables and results in one secure, role-based workspace.</p>

                <ul class="highlights">
                    <li>
                        <span class="ic"><i class="fas fa-fingerprint"></i></span>
                        <div><strong>AI face-recognition attendance</strong><span>Verified by face and campus location</span></div>
                    </li>
                    <li>
                        <span class="ic"><i class="fas fa-chart-line"></i></span>
                        <div><strong>Performance analytics</strong><span>Marks, progress and reports in real time</span></div>
                    </li>
                    <li>
                        <span class="ic"><i class="fas fa-shield-halved"></i></span>
                        <div><strong>Role-based access</strong><span>Each user sees only what they need</span></div>
                    </li>
                </ul>
            </div>

            <div class="brand-foot">
                <span>© {{ now()->year }} NeoEdu</span>
                <a href="{{ route('landing') }}"><i class="fas fa-arrow-left"></i> Back to website</a>
            </div>
        </aside>

        <!-- ================= Form panel ================= -->
        <main class="form-panel">
            <div class="form-top">
                <a class="brand mobile-brand" href="{{ route('landing') }}">
                    <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span> NeoEdu
                </a>
                <a class="back-link" href="{{ route('landing') }}"><i class="fas fa-house"></i> <span>Home</span></a>
            </div>

            <div class="form-wrap">
                <div class="card">
                    <div class="card-head">
                        <h2>Welcome back</h2>
                        <p>Sign in to your NeoEdu account to continue.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert" role="alert">
                            <i class="fas fa-circle-exclamation"></i>
                            <div>
                                <strong>Unable to sign in</strong>
                                @if ($errors->count() === 1)
                                    {{ $errors->first() }}
                                @else
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="alert" role="status" style="background:#ecfdf5;border-color:#a7f3d0;color:#065f46;">
                            <i class="fas fa-circle-check" style="color:#059669;"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                        @csrf

                        <div class="field">
                            <div class="field-head">
                                <label for="identity">Email or System ID</label>
                            </div>
                            <div class="input-wrap">
                                <i class="fas fa-user"></i>
                                <input type="text" id="identity" name="identity" value="{{ old('identity') }}"
                                       class="input @error('identity') is-invalid @enderror"
                                       placeholder="you@example.com or your ID"
                                       autocomplete="username" autocapitalize="none" spellcheck="false"
                                       required autofocus
                                       @error('identity') aria-invalid="true" aria-describedby="identity-error" @enderror>
                            </div>
                            @error('identity')
                                <p class="error-text" id="identity-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <div class="field-head">
                                <label for="password">Password</label>
                                <a class="link" href="{{ route('password.request') }}">Forgot password?</a>
                            </div>
                            <div class="input-wrap">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password"
                                       class="input has-toggle @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       autocomplete="current-password" required
                                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                <button type="button" class="toggle-pass" id="togglePassword" aria-label="Show password" aria-pressed="false">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="caps-hint" id="capsHint" aria-live="polite"><i class="fas fa-triangle-exclamation"></i> Caps Lock is on</p>
                            @error('password')
                                <p class="error-text" id="password-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="row">
                            <label class="check">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                Keep me signed in
                            </label>
                        </div>

                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span class="btn-label">Sign in</span> <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <p class="help">
                        Don't have an account? Accounts are created by your institution's administrator.
                        <br>Need help? <a href="mailto:support@neoedu.com">Contact support</a>
                    </p>
                </div>
            </div>

            <div class="form-foot">
                <span>© {{ now()->year }} NeoEdu · Final Year Project</span>
                <nav>
                    <a href="{{ route('privacy_policy') }}">Privacy</a>
                    <a href="{{ route('terms_of_use') }}">Terms</a>
                </nav>
            </div>
        </main>
    </div>

    <script>
        (function () {
            'use strict';

            // Show / hide password
            var toggle = document.getElementById('togglePassword');
            var pass = document.getElementById('password');
            toggle.addEventListener('click', function () {
                var show = pass.type === 'password';
                pass.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show);
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                var icon = toggle.querySelector('i');
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
                pass.focus();
            });

            // Caps Lock warning
            var caps = document.getElementById('capsHint');
            ['keydown', 'keyup'].forEach(function (evt) {
                pass.addEventListener(evt, function (e) {
                    if (e.getModifierState) caps.classList.toggle('show', e.getModifierState('CapsLock'));
                });
            });
            pass.addEventListener('blur', function () { caps.classList.remove('show'); });

            // Clear red state once the user starts typing again
            document.querySelectorAll('.input.is-invalid').forEach(function (input) {
                input.addEventListener('input', function () { input.classList.remove('is-invalid'); input.removeAttribute('aria-invalid'); });
            });

            // Loading state on submit (with simple required-field check)
            var form = document.getElementById('loginForm');
            var btn = document.getElementById('submitBtn');
            var original = btn.innerHTML;
            form.addEventListener('submit', function (e) {
                var empty = Array.prototype.find.call(form.querySelectorAll('[required]'), function (el) { return !el.value.trim(); });
                if (empty) {
                    e.preventDefault();
                    empty.classList.add('is-invalid');
                    empty.focus();
                    return;
                }
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> Signing in…';
            });

            // Re-enable the button if the user comes back with the browser Back button
            window.addEventListener('pageshow', function () { btn.disabled = false; btn.innerHTML = original; });
        })();
    </script>
</body>
</html>