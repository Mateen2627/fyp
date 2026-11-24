{{-- Font Awesome 6 (the admin layout depends on this; best moved into the layout <head> once) --}}
@once
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endonce

<div class="sidebar sidebar-dark sidebar-main sidebar-expand-md">
    <div class="sidebar-mobile-toggler text-center">
        <a href="#" class="sidebar-mobile-main-toggle" aria-label="Close navigation"><i class="fas fa-arrow-left"></i></a>
        <span class="sidebar-brand">NeoEdu</span>
        <a href="#" class="sidebar-mobile-expand" aria-label="Expand navigation"><i class="fas fa-expand"></i><i class="fas fa-compress"></i></a>
    </div>

    <div class="sidebar-content">
        <div class="sidebar-user">
            <div class="card-body">
                <div class="media">
                    <div class="mr-3 sidebar-user-avatar">
                        <a href="{{ route('my_account') }}" title="{{ Auth::user()->name }}">
                            <img src="{{ Qs::getUserPhoto(Auth::user()) }}"
                                 onerror="this.src='{{ Qs::getDefaultUserImage() }}'"
                                 width="48" height="48" class="rounded-circle" alt="photo">
                        </a>
                    </div>
                    <div class="media-body">
                        <div class="media-title font-weight-semibold text-white">{{ Auth::user()->name }}</div>
                        <div class="font-size-xs opacity-75 sidebar-user-role">
                            <i class="fas fa-user-shield"></i>
                            <span>Administrator</span>
                        </div>
                    </div>
                    <div class="ml-3 align-self-center sidebar-user-settings">
                        <a href="{{ route('my_account') }}" class="text-white-50 hover-text-white" aria-label="Account settings">
                            <i class="fas fa-cog"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-sidebar-mobile">
            <ul class="nav nav-sidebar" data-nav-type="accordion">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Manage Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.courses.index') }}" class="nav-link {{ Route::is('admin.courses.*') ? 'active' : '' }}">
                        <i class="fas fa-book"></i>
                        <span>Manage Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.classes.index') }}" class="nav-link {{ Route::is('admin.classes.*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard"></i>
                        <span>Manage Classes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tt.index') }}" class="nav-link {{ Route::is('tt.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>View Timetables</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ Route::is('admin.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.system-settings.index') }}" class="nav-link {{ Route::is('admin.system-settings.*') ? 'active' : '' }}">
                        <i class="fas fa-sliders-h"></i>
                        <span>System Settings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('my_account') }}" class="nav-link {{ Route::is('my_account') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i>
                        <span>My Account</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
    /* ===================== Admin Sidebar ===================== */
    .sidebar-main.sidebar-dark {
        background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        transition: width 0.2s ease;
    }

    /* Mobile header (only shown on small screens; the template hides it on desktop) */
    .sidebar-main .sidebar-mobile-toggler {
        background: rgba(0, 0, 0, 0.3);
        padding: 14px 16px;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sidebar-main .sidebar-mobile-toggler .sidebar-brand {
        font-weight: 800;
        font-size: 18px;
        background: linear-gradient(135deg, #a78bfa 0%, #f472b6 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        letter-spacing: 1px;
    }
    .sidebar-main .sidebar-mobile-toggler a {
        color: rgba(255, 255, 255, 0.6);
        transition: color 0.2s ease, transform 0.2s ease;
        font-size: 14px;
    }
    .sidebar-main .sidebar-mobile-toggler a:hover { color: #fff; transform: scale(1.1); }

    /* User block */
    .sidebar-main .sidebar-user {
        background: rgba(99, 102, 241, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 16px;
    }
    .sidebar-main .sidebar-user .card-body { padding: 20px; }
    .sidebar-main .sidebar-user .media { display: flex; align-items: center; }
    .sidebar-main .sidebar-user .media-body { min-width: 0; }   /* lets long names shrink */
    .sidebar-main .sidebar-user .media-title {
        font-weight: 600;
        font-size: 14px;
        color: #fff;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sidebar-main .sidebar-user-role {
        color: rgba(255, 255, 255, 0.75);
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }
    .sidebar-main .sidebar-user-role span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sidebar-main .sidebar-user img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease, border-color 0.3s ease, width 0.2s ease, height 0.2s ease;
    }
    .sidebar-main .sidebar-user img:hover { transform: scale(1.05); border-color: #a78bfa; }
    .sidebar-main .sidebar-user .text-white-50 { color: rgba(255, 255, 255, 0.5); }
    .sidebar-main .sidebar-user .hover-text-white:hover { color: #fff !important; }
    .sidebar-main .sidebar-user-settings a { display: inline-block; transition: transform 0.3s ease; }
    .sidebar-main .sidebar-user-settings a:hover { transform: rotate(90deg); }

    /* Navigation */
    .sidebar-main .card-sidebar-mobile {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .sidebar-main .nav-sidebar { padding: 8px 12px; margin: 0; list-style: none; }
    .sidebar-main .nav-sidebar .nav-item { margin-bottom: 4px; list-style: none; }
    .sidebar-main .nav-sidebar .nav-link {
        padding: 12px 14px;
        border-radius: 12px;
        transition: background 0.2s ease, color 0.2s ease;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 500;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        min-width: 0;
    }
    .sidebar-main .nav-sidebar .nav-link i {
        flex-shrink: 0;
        margin-right: 0 !important;   /* template adds its own margin on top of our gap */
        margin-top: 0 !important;
        font-size: 18px;
        width: 24px;
        text-align: center;
        color: rgba(167, 139, 250, 0.8);
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .sidebar-main .nav-sidebar .nav-link span {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;   /* long menu names no longer wrap/overflow */
    }
    .sidebar-main .nav-sidebar .nav-link:hover { background: rgba(99, 102, 241, 0.15); color: #fff; }
    .sidebar-main .nav-sidebar .nav-link:hover i { color: #a78bfa; transform: translateX(2px); }
    .sidebar-main .nav-sidebar .nav-link.active {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #fff;
    }
    .sidebar-main .nav-sidebar .nav-link.active i { color: #fff; }

    /* Scrolling (desktop) — height accounts for the sticky top navbar */
    @media (min-width: 768px) {
        .sidebar-main .sidebar-content {
            position: sticky;
            top: 57px;
            max-height: calc(100vh - 57px);
            overflow-y: auto;
            overflow-x: hidden;
        }
    }
    .sidebar-main .sidebar-content::-webkit-scrollbar { width: 4px; }
    .sidebar-main .sidebar-content::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); border-radius: 4px; }
    .sidebar-main .sidebar-content::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.5); border-radius: 4px; }

    /* ============ COLLAPSED STATE (body.sidebar-xs, desktop only) ============ */
    @media (min-width: 768px) {
        /* Flyouts/tooltips must not be clipped by the scroll container */
        .sidebar-xs .sidebar-main .sidebar-content { overflow: visible; }

        /* User block: avatar only, centered */
        .sidebar-xs .sidebar-main .sidebar-user .card-body { padding: 12px 0; }
        .sidebar-xs .sidebar-main .sidebar-user .media { justify-content: center; }
        .sidebar-xs .sidebar-main .sidebar-user .media-body,
        .sidebar-xs .sidebar-main .sidebar-user-settings { display: none !important; }
        .sidebar-xs .sidebar-main .sidebar-user-avatar { margin: 0 !important; }
        .sidebar-xs .sidebar-main .sidebar-user img { width: 34px; height: 34px; }

        /* Menu: icons only, centered.
           font-size:0 hides the label text whether or not it is wrapped in <span>. */
        .sidebar-xs .sidebar-main .nav-sidebar { padding: 8px 6px; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-item { position: relative; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link {
            position: relative;
            justify-content: center;
            padding: 12px 0 !important;
            gap: 0;
            font-size: 0 !important;
            line-height: 0;
            white-space: nowrap;
            overflow: visible;
        }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link > *:not(i) { display: none !important; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link i {
            font-size: 18px !important;
            line-height: 1;
            margin: 0 !important;
            transform: none !important;
        }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-link:after { display: none !important; } /* submenu arrows */
        .sidebar-xs .sidebar-main .nav-sidebar .nav-item-header { display: none !important; }
        .sidebar-xs .sidebar-main .nav-sidebar .nav-group-sub { display: none !important; }

        /* Label appears as a tooltip on hover (text copied into data-label by the script below) */
        .sidebar-xs .sidebar-main .nav-sidebar > .nav-item > .nav-link[data-label]:hover::before {
            content: attr(data-label);
            position: absolute;
            left: calc(100% + 12px);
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
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
            z-index: 1050;
            pointer-events: none;
        }
    }

    /* ======================= Mobile ======================= */
    @media (max-width: 767.98px) {
        /* Off-canvas drawer: hidden off the left edge, slides in when body has .sidebar-mobile-main */
        .sidebar.sidebar-main {
            display: block !important;
            position: fixed !important;
            top: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            margin: 0 !important;
            width: 280px !important;
            max-width: 85vw;
            height: 100vh;
            z-index: 1050;
            overflow-y: auto;
            transform: translateX(-105%);
            transition: transform 0.25s ease;
        }
        body.sidebar-mobile-main .sidebar.sidebar-main { transform: translateX(0); }
        body.sidebar-mobile-main { overflow: hidden; }
        /* Header stays in normal flow (pinned to top while scrolling) so it never covers the profile */
        .sidebar-main .sidebar-mobile-toggler {
            position: sticky !important;
            top: 0;
            left: auto !important;
            right: auto !important;
            width: 100%;
            z-index: 5;
            background: #111827;
            HEIGHT: 10px;
        }
        .sidebar-main .sidebar-content {
            display: block !important;
            position: static !important;
            top: auto !important;
            margin-top: 0 !important;
            padding-top: 0 !important;
            height: auto;
            max-height: none;
            overflow: visible;
        }
        .sidebar-main .sidebar-user { margin-top: 0 !important; }
        .sidebar-main .card-sidebar-mobile { display: block !important; }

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

        .sidebar-main .sidebar-mobile-toggler { display: flex; }
        .sidebar-main .sidebar-user .card-body { padding: 16px; }
        .sidebar-main .sidebar-user img { width: 40px; height: 40px; }
        .sidebar-main .nav-sidebar { padding: 8px; }
        .sidebar-main .nav-sidebar .nav-link { padding: 10px 12px; }
        .sidebar-main .nav-sidebar .nav-link i { font-size: 16px; width: 22px; }
    }
</style>

<script>
    // Copy each menu link's text into data-label so it can show as a tooltip when the sidebar is collapsed
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.sidebar-main .nav-sidebar .nav-link').forEach(function (link) {
            var text = link.textContent.replace(/\s+/g, ' ').trim();
            if (text) {
                link.setAttribute('data-label', text);
                if (!link.getAttribute('title')) link.setAttribute('title', text);
            }
        });
    });

    // Mobile drawer: open/close the sidebar with the ☰ button, the ← button, the backdrop or Esc.
    (function () {
        var MOBILE = window.matchMedia('(max-width: 767.98px)');
        var body = document.body;
        var backdrop = document.createElement('div');
        backdrop.className = 'sidebar-mobile-backdrop';

        function setOpen(open) {
            body.classList.toggle('sidebar-mobile-main', open);
            document.querySelectorAll('.sidebar-mobile-main-toggle').forEach(function (btn) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.body.appendChild(backdrop);
        });

        // Capture phase: runs before the template's own handler and stops it,
        // so the class isn't toggled twice (which cancels out and looks like "nothing happens").
        window.addEventListener('click', function (e) {
            var toggle = e.target.closest('.sidebar-mobile-main-toggle');
            if (toggle) {
                e.preventDefault();
                e.stopImmediatePropagation();
                setOpen(!document.body.classList.contains('sidebar-mobile-main'));
                return;
            }
            if (e.target === backdrop) setOpen(false);
        }, true);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });

        // Close the drawer if the screen is resized to desktop
        MOBILE.addEventListener('change', function (m) { if (!m.matches) setOpen(false); });
    })();
</script>