<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-md" id="parent-sidebar">
    <!-- Drawer header: shown on phones only -->
    <div class="sidebar-mobile-toggler">
        <a href="#" class="sidebar-mobile-main-toggle" aria-label="Close menu" aria-controls="parent-sidebar" aria-expanded="false">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>
        </a>
        <span class="sidebar-brand">NeoEdu</span>
        <span class="sidebar-mobile-spacer" aria-hidden="true"></span>
    </div>

    <div class="sidebar-content">
        <!-- User Profile Section -->
        <div class="sidebar-user">
            <div class="sidebar-user-inner">
                <a href="{{ route('my_account') }}" class="sidebar-user-photo">
                    <img src="{{ Qs::getUserPhoto(Auth::user()) }}"
                         width="48" height="48"
                         class="rounded-circle"
                         alt="photo"
                         onerror="this.src='{{ asset('global_assets/images/placeholder.jpg') }}'">
                </a>
                <div class="sidebar-user-text">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-role">
                        <i class="fas fa-users" aria-hidden="true"></i> Parent
                    </div>
                </div>
                <a href="{{ route('my_account') }}" class="sidebar-user-settings" aria-label="Account settings">
                    <i class="fas fa-cog" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav-wrap" aria-label="Parent navigation">
            <div class="nav-group-title">Overview</div>
            <ul class="nav nav-sidebar">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-gauge-high" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="nav-group-title">My Child</div>
            <ul class="nav nav-sidebar">
                <li class="nav-item">
                    <a href="{{ route('my_children') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['my_children']) ? 'active' : '' }}">
                        <i class="fas fa-child" aria-hidden="true"></i>
                        <span>My Children</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parent.attendance.index') }}" class="nav-link {{ Route::is('parent.attendance.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check" aria-hidden="true"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parent.academics.index') }}" class="nav-link {{ Route::is('parent.academics.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                        <span>Academics</span>
                    </a>
                </li>
            </ul>

            <div class="nav-group-title">School</div>
            <ul class="nav nav-sidebar">
                <li class="nav-item">
                    <a href="{{ route('tt.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['tt.index']) ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span>Timetable</span>
                    </a>
                </li>
            </ul>

            <div class="nav-group-title">Account</div>
            <ul class="nav nav-sidebar">
                <li class="nav-item">
                    <a href="{{ route('my_account') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['my_account']) ? 'active' : '' }}">
                        <i class="fas fa-user-circle" aria-hidden="true"></i>
                        <span>My Account</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<style>
    /* Parent sidebar, scoped to .sidebar-main so other pages are unaffected */
    .sidebar-main.sidebar-dark {
        background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
    }

    /* Drawer header: hidden on desktop, shown on phones (see media query below) */
    .sidebar-main .sidebar-mobile-toggler {
        display: none;
    }
    .sidebar-main .sidebar-brand {
        font-weight: 800;
        font-size: 18px;
        background: linear-gradient(135deg, #a78bfa 0%, #f472b6 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        letter-spacing: .5px;
    }
    .sidebar-main .sidebar-mobile-spacer { width: 34px; height: 34px; }
    .sidebar-main .sidebar-mobile-toggler a {
        color: rgba(255, 255, 255, 0.6);
        transition: color .2s ease, transform .2s ease;
        font-size: 14px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sidebar-main .sidebar-mobile-toggler a:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.08);
    }
    .sidebar-main .sidebar-mobile-toggler a:focus-visible {
        outline: 3px solid #c7d2fe;
        outline-offset: 2px;
    }

    /* Profile block */
    .sidebar-user {
        background: rgba(99, 102, 241, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 12px;
        padding: 18px 16px;
    }
    .sidebar-user-inner {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .sidebar-user-photo img {
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: transform .3s ease, border-color .3s ease;
        object-fit: cover;
    }
    .sidebar-user-photo:hover img {
        transform: scale(1.05);
        border-color: #a78bfa;
    }
    .sidebar-user-text { flex: 1; min-width: 0; }
    .sidebar-user-name {
        font-weight: 600;
        font-size: 14px;
        color: #fff;
        margin-bottom: 3px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .sidebar-user-role {
        color: rgba(255, 255, 255, 0.75);
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .sidebar-user-settings {
        color: rgba(255, 255, 255, 0.5);
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color .2s ease, background .2s ease, transform .3s ease;
    }
    .sidebar-user-settings:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.08);
        transform: rotate(90deg);
    }

    /* Grouped navigation */
    .sidebar-nav-wrap { padding: 0 12px 24px; }
    .nav-group-title {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: rgba(255, 255, 255, 0.4);
        padding: 14px 14px 6px;
    }
    .sidebar-main .nav-sidebar {
        padding: 0;
        list-style: none;
        margin: 0;
    }
    .sidebar-main .nav-sidebar .nav-item { margin-bottom: 4px; list-style: none; }
    .sidebar-main .nav-sidebar .nav-link {
        padding: 11px 14px;
        border-radius: 12px;
        transition: background .2s ease, color .2s ease, transform .2s ease;
        color: rgba(255, 255, 255, 0.72);
        font-weight: 500;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
    }
    .sidebar-main .nav-sidebar .nav-link i {
        font-size: 16px;
        width: 22px;
        text-align: center;
        color: rgba(167, 139, 250, 0.85);
        transition: color .2s ease, transform .2s ease;
    }
    .sidebar-main .nav-sidebar .nav-link span { flex: 1; }
    .sidebar-main .nav-sidebar .nav-link:hover {
        background: rgba(99, 102, 241, 0.15);
        color: #fff;
    }
    .sidebar-main .nav-sidebar .nav-link:hover i {
        color: #a78bfa;
        transform: translateX(2px);
    }
    .sidebar-main .nav-sidebar .nav-link.active {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #fff;
        box-shadow: 0 8px 18px -10px rgba(79, 70, 229, .9);
    }
    .sidebar-main .nav-sidebar .nav-link.active i { color: #fff; }

    /* Scrollable content */
    .sidebar-main .sidebar-content {
        height: 100vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(99, 102, 241, .5) transparent;
    }
    .sidebar-main .sidebar-content::-webkit-scrollbar { width: 4px; }
    .sidebar-main .sidebar-content::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, .5); border-radius: 4px; }

    /* Desktop collapsed mode (top-bar hamburger adds body.sidebar-xs): icons only, no text */
    @media (min-width: 768px) {
        body.sidebar-xs .sidebar-main { overflow: hidden; }
        body.sidebar-xs .sidebar-main .sidebar-content { overflow-x: hidden; }
        body.sidebar-xs .sidebar-main .sidebar-nav-wrap { padding: 0 10px 24px; }
        body.sidebar-xs .sidebar-main .nav-group-title {
            font-size: 0;
            line-height: 0;
            height: 1px;
            padding: 0;
            margin: 12px 14px;
            background: rgba(255, 255, 255, 0.1);
        }
        body.sidebar-xs .sidebar-main .sidebar-user { padding: 16px 0; }
        body.sidebar-xs .sidebar-main .sidebar-user-inner { justify-content: center; }
        body.sidebar-xs .sidebar-main .sidebar-user-text,
        body.sidebar-xs .sidebar-main .sidebar-user-settings { display: none; }
        body.sidebar-xs .sidebar-main .nav-sidebar .nav-link {
            justify-content: center;
            gap: 0;
            padding: 12px 0;
            font-size: 0;
        }
        body.sidebar-xs .sidebar-main .nav-sidebar .nav-link span { display: none; }
        body.sidebar-xs .sidebar-main .nav-sidebar .nav-link i { width: auto; font-size: 17px; }
    }

    /* Phone: sidebar is a slide-in drawer, opened by the burger button */
    @media (max-width: 767.98px) {
        .sidebar-main.sidebar-expand-md {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 280px;
            max-width: 86vw;
            z-index: 1040;
            transform: translateX(-102%);
            visibility: hidden;
            transition: transform .3s ease, visibility .3s ease;
            overflow: hidden;
        }
        .sidebar-main .sidebar-content { height: 100vh; height: 100dvh; }
        .sidebar-main .sidebar-mobile-toggler {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        body.sidebar-mobile-main .sidebar-main.sidebar-expand-md {
            transform: translateX(0);
            visibility: visible;
        }
        body.sidebar-mobile-main::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            z-index: 1035;
        }
        .sidebar-main .nav-sidebar .nav-link { padding: 10px 12px; }
        .sidebar-main .nav-sidebar .nav-link i { font-size: 15px; width: 20px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .sidebar-main.sidebar-expand-md { transition: none; }
    }
</style>

<script>
(function () {
    /* Burger and drawer handling.
       Runs in the capture phase so the template's own handler cannot
       toggle the drawer a second time (which made it look like nothing happened). */
    var OPEN_CLASS = 'sidebar-mobile-main';
    var mobile = window.matchMedia('(max-width: 767.98px)');

    function isOpen() {
        return document.body.classList.contains(OPEN_CLASS);
    }

    function setOpen(open) {
        document.body.classList.toggle(OPEN_CLASS, open);
        document.querySelectorAll('.sidebar-mobile-main-toggle').forEach(function (t) {
            t.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    window.addEventListener('click', function (e) {
        var target = e.target;
        if (!target || !target.closest) return;

        var toggle = target.closest('.sidebar-mobile-main-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopImmediatePropagation();
            setOpen(!isOpen());
            return;
        }

        if (!isOpen() || !mobile.matches) return;

        if (!target.closest('.sidebar-main')) {
            setOpen(false);
            return;
        }

        if (target.closest('.nav-link')) {
            setOpen(false);
        }
    }, true);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen()) setOpen(false);
    });

    function onBreakpoint(e) {
        if (!e.matches) setOpen(false);
    }
    if (mobile.addEventListener) mobile.addEventListener('change', onBreakpoint);
    else if (mobile.addListener) mobile.addListener(onBreakpoint);
})();
</script>