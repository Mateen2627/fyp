{{-- Font Awesome 6 (the student pages use it; best moved into the layout <head> once, then delete this) --}}
@once
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endonce

<div class="sidebar sidebar-dark sidebar-main sidebar-expand-md" role="navigation" aria-label="Student navigation">

    <!-- Mobile drawer header (hidden on desktop) -->
    <div class="sidebar-mobile-toggler">
        <a href="#" class="sidebar-mobile-main-toggle" aria-label="Close navigation"><i class="fas fa-arrow-left"></i></a>
        <span class="sidebar-brand">NeoEdu</span>
        <a href="#" class="sidebar-mobile-expand" aria-label="Expand navigation"><i class="fas fa-expand"></i><i class="fas fa-compress"></i></a>
    </div>

    <div class="sidebar-content">

        <!-- Profile card -->
        <div class="sidebar-user">
            <div class="card-body">
                <div class="media">
                    <div class="sidebar-user-avatar">
                        <a href="{{ route('my_account') }}" title="{{ Auth::user()->name }}">
                            <img src="{{ Qs::getUserPhoto(Auth::user()) }}"
                                 onerror="this.src='{{ Qs::getDefaultUserImage() }}'"
                                 width="44" height="44" class="rounded-circle" alt="Profile photo">
                        </a>
                    </div>
                    <div class="media-body">
                        <div class="media-title">{{ Auth::user()->name }}</div>
                        <div class="sidebar-user-role">
                            <i class="fas fa-user-graduate"></i>
                            <span>Student</span>
                        </div>
                    </div>
                    <a href="{{ route('my_account') }}" class="sidebar-user-settings" aria-label="Account settings" title="Account settings">
                        <i class="fas fa-gear"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <div class="card card-sidebar-mobile">
            <ul class="nav nav-sidebar" data-nav-type="accordion">

                <li class="nav-item-header"><span>Overview</span></li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item-header"><span>Learning</span></li>
                <li class="nav-item">
                    <a href="{{ route('student.courses.index') }}" class="nav-link {{ Route::is('student.courses.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span>Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.assignments.index') }}" class="nav-link {{ Route::is('student.assignments.*') ? 'active' : '' }}">
                        <i class="fas fa-tasks"></i>
                        <span>Assignments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.quizzes.index') }}" class="nav-link {{ Route::is('student.quizzes.*') ? 'active' : '' }}">
                        <i class="fas fa-circle-question"></i>
                        <span>Quizzes</span>
                    </a>
                </li>

                <li class="nav-item-header"><span>Progress</span></li>
                <li class="nav-item">
                    <a href="{{ route('student.attendance.index') }}" class="nav-link {{ Route::is('student.attendance.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.subject_marks.index') }}" class="nav-link {{ Route::is('student.subject_marks.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Subject Marks</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.reports.index') }}" class="nav-link {{ Route::is('student.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-column"></i>
                        <span>Reports</span>
                    </a>
                </li>

                <li class="nav-item-header"><span>Account</span></li>
                <li class="nav-item">
                    <a href="{{ route('student.extra-details.index') }}" class="nav-link {{ Route::is('student.extra-details.*') ? 'active' : '' }}">
                        <i class="fas fa-user-pen"></i>
                        <span>Extra Details</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.help-support.index') }}" class="nav-link {{ Route::is('student.help-support.*') ? 'active' : '' }}">
                        <i class="fas fa-life-ring"></i>
                        <span>Help &amp; Support</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('my_account') }}" class="nav-link {{ Route::is('my_account') ? 'active' : '' }}">
                        <i class="fas fa-circle-user"></i>
                        <span>My Account</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
    /* ===================== Student sidebar ===================== */
    .sidebar-main.sidebar-dark {
        --sb-line: rgba(148, 163, 184, 0.14);
        --sb-text: #cbd5e1;
        --sb-muted: #7c8aa5;
        --sb-hover: rgba(255, 255, 255, 0.06);
        background: linear-gradient(180deg, #0b1224 0%, #101a3a 55%, #17153f 100%);
        box-shadow: 10px 0 30px -18px rgba(15, 23, 42, 0.6);
    }

    /* ---------- Desktop ---------- */
    @media (min-width: 768px) {
        .sidebar-main.sidebar-dark {
            width: 264px;
            transition: width 0.25s ease;
        }
        .sidebar-main .sidebar-mobile-toggler { display: none; }

        /* Menu scrolls on its own; height leaves room for the 57px navbar */
        .sidebar-main .sidebar-content {
            position: sticky;
            top: 57px;
            max-height: calc(100vh - 57px);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(99, 102, 241, 0.5) transparent;
        }
    }

    /* ---------- Profile card ---------- */
    .sidebar-main .sidebar-user {
        margin: 16px 14px 10px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sidebar-main .sidebar-user .card-body { padding: 14px; }
    .sidebar-main .sidebar-user .media { display: flex; align-items: center; gap: 12px; }
    .sidebar-main .sidebar-user .media-body { flex: 1; min-width: 0; }
    .sidebar-main .sidebar-user-avatar { flex-shrink: 0; }
    .sidebar-main .sidebar-user-avatar img {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border: 0;
        box-shadow: 0 0 0 2px #0f172a, 0 0 0 4px rgba(129, 140, 248, 0.6);
    }
    .sidebar-main .media-title {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.3;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sidebar-main .sidebar-user-role {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 3px;
        min-width: 0;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #a5b4fc;
    }
    .sidebar-main .sidebar-user-role i { font-size: 10px; }
    .sidebar-main .sidebar-user-role span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar-main .sidebar-user-settings {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        color: var(--sb-muted);
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.3s ease;
    }
    .sidebar-main .sidebar-user-settings:hover { background: var(--sb-hover); color: #fff; transform: rotate(45deg); }

    /* ---------- Menu ---------- */
    .sidebar-main .card-sidebar-mobile {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .sidebar-main .nav-sidebar { padding: 4px 14px 24px; margin: 0; list-style: none; }
    .sidebar-main .nav-sidebar .nav-item { position: relative; margin: 2px 0; list-style: none; }
    .sidebar-main .nav-sidebar .nav-item-header {
        margin: 0;
        padding: 16px 12px 6px;
        list-style: none;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--sb-muted);
    }
    .sidebar-main .nav-sidebar .nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 10px 12px;
        border-radius: 12px;
        color: var(--sb-text);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }
    .sidebar-main .nav-sidebar .nav-link i {
        flex-shrink: 0;
        width: 20px;
        text-align: center;
        font-size: 15px;
        margin: 0;
        color: var(--sb-muted);
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .sidebar-main .nav-sidebar .nav-link span {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sidebar-main .nav-sidebar .nav-link:hover { background: var(--sb-hover); color: #fff; }
    .sidebar-main .nav-sidebar .nav-link:hover i { color: #c7d2fe; transform: translateX(2px); }
    .sidebar-main .nav-sidebar .nav-link.active {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #fff;
        box-shadow: 0 10px 22px -12px rgba(99, 102, 241, 0.8);
    }
    .sidebar-main .nav-sidebar .nav-link.active i { color: #fff; transform: none; }
    /* Accent bar on the active item, on the sidebar's left edge */
    .sidebar-main .nav-sidebar .nav-link.active::before {
        content: '';
        position: absolute;
        left: -14px;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 22px;
        border-radius: 0 4px 4px 0;
        background: #f9a8d4;
    }

    /* ---------- Desktop collapsed (body.sidebar-xs) ---------- */
    @media (min-width: 768px) {
        .sidebar-xs .sidebar-main.sidebar-dark { width: 76px; }
        .sidebar-xs .sidebar-main .sidebar-content { overflow: visible; }

        /* Profile: avatar only */
        .sidebar-xs .sidebar-main .sidebar-user { margin: 14px 10px 8px; }
        .sidebar-xs .sidebar-main .sidebar-user .card-body { padding: 10px 0; }
        .sidebar-xs .sidebar-main .sidebar-user .media { justify-content: center; }
        .sidebar-xs .sidebar-main .sidebar-user .media-body,
        .sidebar-xs .sidebar-main .sidebar-user-settings { display: none !important; }
        .sidebar-xs .sidebar-main .sidebar-user-avatar img { width: 36px; height: 36px; }

        /* Menu: icons only, centred */
        .sidebar-xs .sidebar-main .nav-sidebar { padding: 4px 10px 24px; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link {
            justify-content: center;
            gap: 0;
            padding: 12px 0;
            font-size: 0;
            line-height: 0;
        }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link > span { display: none !important; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link i { font-size: 16px; width: auto; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link:hover i { transform: none; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link.active::before { left: -10px; }

        /* Section headers become thin dividers */
        .sidebar-xs .sidebar-main .nav-sidebar .nav-item-header {
            height: 1px;
            margin: 12px 14px;
            padding: 0;
            font-size: 0;
            background: var(--sb-line);
        }

        /* Item name appears as a tooltip on hover */
        .sidebar-xs .sidebar-main .nav-sidebar > .nav-item > .nav-link[data-label]:hover::after {
            content: attr(data-label);
            position: absolute;
            left: calc(100% + 14px);
            top: 50%;
            transform: translateY(-50%);
            padding: 7px 12px;
            background: #1e1b4b;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            z-index: 1050;
            pointer-events: none;
        }
    }

    /* ---------- Mobile drawer ---------- */
    .sidebar-mobile-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 1045;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }
    body.sidebar-mobile-main .sidebar-mobile-backdrop { opacity: 1; visibility: visible; }

    @media (max-width: 767.98px) {
        .sidebar.sidebar-main {
            display: block !important;
            position: fixed !important;
            top: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            margin: 0 !important;
            width: 288px !important;
            max-width: 86vw;
            height: 100vh;
            height: 100dvh;
            z-index: 1050;
            overflow-y: auto;
            overflow-x: hidden;
            transform: translateX(-105%);
            transition: transform 0.28s ease;
            box-shadow: 20px 0 40px -20px rgba(0, 0, 0, 0.5);
        }
        body.sidebar-mobile-main .sidebar.sidebar-main { transform: translateX(0); }
        body.sidebar-mobile-main { overflow: hidden; }

        /* Drawer header stays at the top while the menu scrolls */
        .sidebar-main .sidebar-mobile-toggler {
            display: flex !important;
            position: sticky;
            top: 0;
            z-index: 5;
            width: 100%;
            box-sizing: border-box;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: rgba(11, 18, 36, 0.96);
            border-bottom: 1px solid var(--sb-line);
        }
        .sidebar-main .sidebar-mobile-toggler a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            border-radius: 10px;
            color: var(--sb-text);
            background: rgba(255, 255, 255, 0.06);
            font-size: 14px;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .sidebar-main .sidebar-mobile-toggler a:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }
        .sidebar-main .sidebar-mobile-toggler .sidebar-brand {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.02em;
            background: linear-gradient(135deg, #a78bfa 0%, #f472b6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .sidebar-main .sidebar-content {
            position: static !important;
            display: block !important;
            top: auto !important;
            max-height: none;
            height: auto;
            overflow: visible;
        }
        .sidebar-main .nav-sidebar { padding: 4px 12px 32px; }
        .sidebar-main .nav-sidebar .nav-link { padding: 12px; font-size: 15px; }
        .sidebar-main .nav-sidebar .nav-link i { font-size: 16px; width: 22px; }
    }

    .sidebar-main .sidebar-content::-webkit-scrollbar { width: 4px; }
    .sidebar-main .sidebar-content::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.5); border-radius: 4px; }
</style>

<script>
    (function () {
        function ready(fn) {
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
            else fn();
        }

        // Copy each menu label into data-label (used for the collapsed-sidebar tooltip)
        ready(function () {
            document.querySelectorAll('.sidebar-main .nav-sidebar .nav-link').forEach(function (link) {
                var text = link.textContent.replace(/\s+/g, ' ').trim();
                if (text) link.setAttribute('data-label', text);
            });
        });

        // Mobile drawer: opened by the ☰ button, closed by ←, the backdrop, Esc, or tapping a menu item
        var MOBILE = window.matchMedia('(max-width: 767.98px)');
        var backdrop = document.createElement('div');
        backdrop.className = 'sidebar-mobile-backdrop';
        ready(function () { document.body.appendChild(backdrop); });

        function setOpen(open) {
            document.body.classList.toggle('sidebar-mobile-main', open);
            document.querySelectorAll('.sidebar-mobile-main-toggle').forEach(function (btn) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        // Capture phase, so this runs before the template's own click handler and stops it.
        // Otherwise the template toggles the drawer a second time and the two cancel out.
        window.addEventListener('click', function (e) {
            var toggle = e.target.closest('.sidebar-mobile-main-toggle');
            if (toggle) {
                e.preventDefault();
                e.stopImmediatePropagation();
                setOpen(!document.body.classList.contains('sidebar-mobile-main'));
                return;
            }
            if (e.target === backdrop) setOpen(false);
            if (MOBILE.matches && e.target.closest('.sidebar-main .nav-sidebar .nav-link')) setOpen(false);
        }, true);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });

        MOBILE.addEventListener('change', function (m) { if (!m.matches) setOpen(false); });
    })();
</script>