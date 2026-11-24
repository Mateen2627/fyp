@php
    $authUser = Auth::user();
    $studentRecord = Qs::userIsStudent() ? Qs::findStudentRecord($authUser->id) : null;
    $profileUrl = $studentRecord
        ? route('students.show', Qs::hash($studentRecord->id))
        : route('users.show', Qs::hash($authUser->id));
@endphp

<div class="navbar navbar-expand-md navbar-dark navbar-app">
    <!-- Brand Area -->
    <div class="d-flex align-items-center">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text">NeoEdu</span>
        </a>
    </div>

    <!-- Mobile Toggle Buttons -->
    <div class="d-md-none d-flex align-items-center ml-auto navbar-mobile-actions">
        {{-- Inline SVG icons: they always render, even on pages whose CSS breaks Font Awesome --}}
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-mobile" aria-controls="navbar-mobile" aria-expanded="false" aria-label="Toggle account menu">
            <svg class="nav-svg-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/>
            </svg>
        </button>
        <button class="navbar-toggler sidebar-mobile-main-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
            <svg class="nav-svg-icon" viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="5" width="18" height="2" rx="1"/><rect x="3" y="11" width="18" height="2" rx="1"/><rect x="3" y="17" width="18" height="2" rx="1"/>
            </svg>
        </button>
    </div>

    <!-- Navbar Collapsible Content -->
    <div class="collapse navbar-collapse" id="navbar-mobile">
        <!-- Left Side - Sidebar Toggle (desktop) -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-control sidebar-main-toggle d-none d-md-block" aria-label="Collapse or expand navigation" title="Collapse or expand navigation">
                    <svg class="nav-svg-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="2" rx="1"/><rect x="3" y="11" width="18" height="2" rx="1"/><rect x="3" y="17" width="18" height="2" rx="1"/>
                    </svg>
                </a>
            </li>
        </ul>

        <!-- Center Spacer -->
        <span class="navbar-text ml-md-3 mr-md-auto"></span>

        <!-- Right Side - User Menu -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <button type="button" class="nav-link notification-settings" id="notification-permission-toggle" aria-pressed="false" title="Enable browser notifications">
                    <i class="fas fa-bell" aria-hidden="true"></i>
                    <span class="notification-settings-label">Enable alerts</span>
                </button>
            </li>
            <li class="nav-item dropdown dropdown-user">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="{{ Qs::getUserPhoto($authUser) }}" class="user-avatar" alt="photo" onerror="this.src='{{ Qs::getDefaultUserImage() }}'">
                    <span class="user-name">{{ $authUser->name }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-right">
                    <a href="{{ $profileUrl }}" class="dropdown-item">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                    <a href="{{ route('my_account') }}" class="dropdown-item">
                        <i class="fas fa-cog"></i> Account Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</div>

<style>
    /* ===================== Top Navbar (scoped to .navbar-app) ===================== */
    .navbar-app {
        background: #0f172a;
        padding: 12px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    .navbar-app .brand-link { text-decoration: none; }
    .navbar-app .brand-text {
        font-size: 1.25rem;
        font-weight: 600;
        color: #fff;
        letter-spacing: -0.3px;
        white-space: nowrap;
        transition: opacity 0.2s ease;
    }
    .navbar-app .brand-link:hover .brand-text { opacity: 0.8; }

    /* Mobile toggles (Bootstrap 4 has no gap-* utility) */
    .navbar-app .navbar-mobile-actions { gap: 8px; }
    .navbar-app .navbar-toggler {
        border: none;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 6px;
        padding: 6px 10px;
        transition: background 0.2s ease;
    }
    .navbar-app .navbar-toggler:hover { background: rgba(255, 255, 255, 0.1); }
    .navbar-app .navbar-toggler i { font-size: 1rem; color: rgba(255, 255, 255, 0.7); }
    .navbar-app .navbar-toggler {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 36px;
        padding: 0 !important;
        color: rgba(255, 255, 255, 0.8) !important;
    }
    .navbar-app .nav-svg-icon {
        display: block !important;
        width: 18px !important;
        height: 18px !important;
        fill: currentColor !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    .navbar-app .navbar-toggler:hover { color: #fff !important; }

    /* Nav links */
    .navbar-app .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.7);
        transition: color 0.2s ease, background 0.2s ease;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
    }
    .navbar-app .navbar-nav .nav-link:hover { color: #fff; background: rgba(255, 255, 255, 0.05); }

    /* <button> used as nav-link: strip browser button styling */
    .navbar-app .notification-settings {
        background: none;
        border: 0;
        gap: 8px;
        cursor: pointer;
    }
    .navbar-app .notification-settings:focus { outline: none; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.5); }

    /* User */
    .navbar-app .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .navbar-app .user-name {
        margin-left: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        max-width: 160px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* User dropdown only (doesn't affect other dropdowns on the site) */
    .navbar-app .dropdown-user .dropdown-menu {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        margin-top: 12px;
        min-width: 200px;
        padding: 8px 0;
    }
    .navbar-app .dropdown-user .dropdown-item {
        padding: 8px 20px;
        font-size: 0.85rem;
        transition: background 0.2s ease, color 0.2s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #334155;
    }
    .navbar-app .dropdown-user .dropdown-item i { width: 18px; font-size: 0.85rem; color: #94a3b8; }
    .navbar-app .dropdown-user .dropdown-item:hover { background: #f8fafc; color: #1e293b; }
    .navbar-app .dropdown-user .dropdown-item:hover i { color: #4f46e5; }
    .navbar-app .dropdown-user .dropdown-item.text-danger { color: #dc2626; }
    .navbar-app .dropdown-user .dropdown-item.text-danger i { color: #dc2626; }
    .navbar-app .dropdown-user .dropdown-item.text-danger:hover { background: #fef2f2; }
    .navbar-app .dropdown-user .dropdown-divider { margin: 6px 0; border-top-color: #eef2ff; }

    /* Medium screens: hide long labels so items don't wrap */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .navbar-app .notification-settings-label { display: none; }
        .navbar-app .user-name { max-width: 100px; }
    }

    /* Mobile */
    @media (max-width: 767.98px) {
        .navbar-app { padding: 10px 16px; }
        .navbar-app .brand-text { font-size: 1.1rem; }
        .navbar-app .user-avatar { width: 28px; height: 28px; }

        /* Collapsed account menu drops below the bar */
        .navbar-app .navbar-collapse {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-app .dropdown-user .dropdown-menu {
            position: static;
            float: none;
            margin-top: 6px;
        }
    }
</style>