@php
    $authUser = Auth::user();
    $studentRecord = Qs::userIsStudent() ? Qs::findStudentRecord($authUser->id) : null;
    $profileUrl = route('my_account');
    $notificationsTableReady = \Illuminate\Support\Facades\Schema::hasTable('notifications');
    $appNotifications = $notificationsTableReady ? $authUser->notifications()->latest()->take(8)->get() : collect();
    $unreadNotifications = $notificationsTableReady ? $authUser->unreadNotifications()->count() : 0;
@endphp

<nav class="navbar navbar-expand-md navbar-app" aria-label="Top navigation">

    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="nb-brand" aria-label="NeoEdu dashboard">
        <span class="nb-brand-mark">
            <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 9 12 4 2 9l10 5 10-5z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/>
            </svg>
        </span>
        <span class="nb-brand-text">NeoEdu</span>
    </a>

    <!-- Mobile actions (phones and small tablets only) -->
    <div class="d-md-none nb-mobile-actions">
        <button class="nb-icon-btn" type="button" data-toggle="collapse" data-target="#navbar-mobile" aria-controls="navbar-mobile" aria-expanded="false" aria-label="Account menu">
            <svg class="nb-ic" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="5" r="1.8" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="12" r="1.8" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="19" r="1.8" fill="currentColor" stroke="none"/>
            </svg>
        </button>
        <button class="nb-icon-btn sidebar-mobile-main-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
            <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
        </button>
    </div>

    <!-- Collapsible content -->
    <div class="collapse navbar-collapse" id="navbar-mobile">

        <!-- Desktop sidebar toggle -->
        <ul class="navbar-nav nb-left">
            <li class="nav-item">
                <a href="#" class="nb-icon-btn d-none d-md-inline-flex sidebar-control sidebar-main-toggle" role="button" aria-label="Collapse or expand navigation" title="Collapse or expand navigation">
                    <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </a>
            </li>
        </ul>

        <span class="nb-spacer"></span>

        <!-- Right side: alerts and account -->
        <ul class="navbar-nav nb-right">
            <li class="nav-item dropdown">
                <a href="#" class="nb-icon-btn nb-notification-toggle dropdown-toggle" data-toggle="dropdown" aria-label="Notifications, {{ $unreadNotifications }} unread">
                    <i class="fas fa-bell" aria-hidden="true"></i>@if($unreadNotifications)<span class="nb-notification-count">{{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}</span>@endif
                </a>
                <div class="dropdown-menu dropdown-menu-right nb-notification-menu">
                    <div class="d-flex justify-content-between align-items-center px-2 py-1"><strong>Notifications</strong>
                        @if($unreadNotifications)<form method="post" action="{{ route('notifications.read_all') }}">@csrf<button class="btn btn-link btn-sm p-0">Mark all read</button></form>@endif
                    </div><div class="dropdown-divider"></div>
                    @forelse($appNotifications as $notification)
                        <a href="{{ route('notifications.open', $notification->id) }}" class="dropdown-item px-2 py-2 {{ $notification->read_at ? 'text-muted' : 'font-weight-bold' }}"><div>{{ data_get($notification->data, 'message', 'You have a new notification.') }}</div><small>{{ $notification->created_at->diffForHumans() }}</small></a>
                    @empty<div class="px-2 py-3 text-muted">No notifications yet.</div>@endforelse
                </div>
            </li>
            <li class="nav-item">
                <button type="button" class="nb-pill nb-alerts" id="notification-permission-toggle" aria-pressed="false" title="Enable browser notifications">
                    <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/>
                    </svg>
                    <span class="notification-settings-label">Enable alerts</span>
                </button>
            </li>

            <li class="nav-item dropdown dropdown-user">
                <a href="#" class="nb-user dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <img src="{{ Qs::getUserPhoto($authUser) }}" class="nb-avatar" alt="Profile photo" onerror="this.src='{{ Qs::getDefaultUserImage() }}'">
                    <span class="nb-user-name">{{ $authUser->name }}</span>
                    <svg class="nb-ic nb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </a>

                <div class="dropdown-menu dropdown-menu-right nb-menu">
                    <div class="nb-menu-head">
                        <img src="{{ Qs::getUserPhoto($authUser) }}" class="nb-menu-avatar" alt="" onerror="this.src='{{ Qs::getDefaultUserImage() }}'">
                        <div class="nb-menu-id">
                            <strong>{{ $authUser->name }}</strong>
                            @if(!empty($authUser->email))
                                <small>{{ $authUser->email }}</small>
                            @endif
                        </div>
                    </div>

                    <a href="{{ $profileUrl }}" class="nb-menu-item">
                        <span class="nb-tile indigo">
                            <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        </span>
                        My profile
                    </a>

                    <a href="{{ route('my_account') }}" class="nb-menu-item">
                        <span class="nb-tile slate">
                            <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></svg>
                        </span>
                        Account settings
                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="{{ route('logout') }}" class="nb-menu-item danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="nb-tile rose">
                            <svg class="nb-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3"/><path d="M10 12h10"/><path d="m17 8 4 4-4 4"/></svg>
                        </span>
                        Sign out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>

<style>
    /* ===================== Top navbar (scoped to .navbar-app) ===================== */
    /* Height is fixed at 57px. The sidebar uses this value for its sticky offset, so keep them in sync. */
    .navbar-app {
        --nb-h: 57px;
        --nb-ink: #0f172a;
        --nb-ink-2: #334155;
        --nb-muted: #64748b;
        --nb-line: #e2e8f0;
        --nb-soft: #f8fafc;
        --nb-primary: #4f46e5;
        --nb-primary-50: #eef2ff;

        position: sticky;
        top: 0;
        z-index: 1030;
        height: var(--nb-h);
        min-height: var(--nb-h);
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: saturate(180%) blur(12px);
        -webkit-backdrop-filter: saturate(180%) blur(12px);
        border-bottom: 1px solid var(--nb-line);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        color: var(--nb-ink);
    }
    .navbar-app :focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; border-radius: 10px; }

    /* Icons */
    .navbar-app .nb-ic { display: block; width: 18px; height: 18px; flex-shrink: 0; }

    /* Brand */
    .navbar-app .nb-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        text-decoration: none;
        color: var(--nb-ink);
    }
    .navbar-app .nb-brand-mark {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #4f46e5 0%, #db2777 100%);
        box-shadow: 0 6px 14px -6px rgba(79, 70, 229, 0.6);
    }
    .navbar-app .nb-brand-mark .nb-ic { width: 17px; height: 17px; color: #fff; }
    .navbar-app .nb-brand-text {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        white-space: nowrap;
        transition: color 0.2s ease;
    }
    .navbar-app .nb-brand:hover .nb-brand-text { color: var(--nb-primary); }

    /* Layout of the collapsible area (desktop) */
    /* Note: no "display" here. On phones Bootstrap must be able to hide this panel until it is opened. */
    .navbar-app .navbar-collapse {
        align-items: center;
        flex-grow: 1;
        gap: 12px;
        margin-left: 16px;
    }
    @media (min-width: 768px) {
        .navbar-app .navbar-collapse { display: flex; }
    }
    .navbar-app .navbar-nav { display: flex; align-items: center; gap: 8px; margin: 0; padding: 0; }
    .navbar-app .nb-spacer { flex: 1; }
    .navbar-app .nb-left { margin-left: 4px; }

    /* Shared icon button */
    .navbar-app .nb-icon-btn {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--nb-line);
        border-radius: 10px;
        background: #fff;
        color: var(--nb-muted);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .navbar-app .nb-icon-btn:hover { background: var(--nb-soft); color: var(--nb-primary); border-color: #cbd5e1; }
    .navbar-app .nb-icon-btn:active { transform: scale(0.97); }

    .navbar-app .nb-mobile-actions { display: flex; align-items: center; gap: 8px; margin-left: auto; }

    /* Alerts button */
    .navbar-app .nb-pill {
        height: 36px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid var(--nb-line);
        border-radius: 10px;
        background: #fff;
        color: var(--nb-ink-2);
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .navbar-app .nb-pill:hover { background: var(--nb-soft); border-color: #cbd5e1; color: var(--nb-ink); }
    .navbar-app .nb-pill .nb-ic { color: var(--nb-primary); }

    /* Account trigger */
    .navbar-app .dropdown-user { position: relative; }
    .navbar-app .nb-user {
        height: 40px;
        padding: 3px 10px 3px 3px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 1px solid var(--nb-line);
        border-radius: 999px;
        background: #fff;
        color: var(--nb-ink);
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .navbar-app .nb-user::after { display: none !important; } /* hide Bootstrap's default caret */
    .navbar-app .nb-user:hover,
    .navbar-app .nb-user[aria-expanded="true"] { background: var(--nb-soft); border-color: #c7d2fe; }
    .navbar-app .nb-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        box-shadow: 0 0 0 2px #fff, 0 0 0 3px #c7d2fe;
    }
    .navbar-app .nb-user-name {
        max-width: 150px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .navbar-app .nb-chev { width: 14px; height: 14px; color: var(--nb-muted); transition: transform 0.2s ease; }
    .navbar-app .nb-user[aria-expanded="true"] .nb-chev { transform: rotate(180deg); }

    /* Account dropdown panel */
    .navbar-app .nb-menu {
        width: 272px;
        min-width: 0;
        margin-top: 10px;
        padding: 6px;
        border: 1px solid var(--nb-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 24px 48px -16px rgba(15, 23, 42, 0.25);
    }
    .navbar-app .dropdown-user .nb-menu { position: absolute; top: 100%; right: 0; left: auto; }
    .navbar-app .nb-menu-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        margin-bottom: 6px;
        border-radius: 10px;
        background: var(--nb-soft);
    }
    .navbar-app .nb-menu-avatar { width: 42px; height: 42px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }
    .navbar-app .nb-menu-id { min-width: 0; }
    .navbar-app .nb-menu-id strong {
        display: block;
        font-size: 0.9rem;
        color: var(--nb-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .navbar-app .nb-menu-id small {
        display: block;
        font-size: 0.75rem;
        color: var(--nb-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .navbar-app .nb-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 10px;
        border-radius: 10px;
        color: var(--nb-ink-2);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .navbar-app .nb-menu-item:hover { background: #f1f5f9; color: var(--nb-ink); text-decoration: none; }
    .navbar-app .nb-menu-item.danger { color: #b91c1c; }
    .navbar-app .nb-menu-item.danger:hover { background: #fef2f2; color: #991b1b; }
    .navbar-app .nb-tile {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }
    .navbar-app .nb-tile .nb-ic { width: 16px; height: 16px; }
    .navbar-app .nb-tile.indigo { background: var(--nb-primary-50); color: var(--nb-primary); }
    .navbar-app .nb-tile.slate { background: #f1f5f9; color: #475569; }
    .navbar-app .nb-tile.rose { background: #fef2f2; color: #dc2626; }
    .navbar-app .dropdown-divider { margin: 6px 4px; border-top: 1px solid #eef2f7; }
    .navbar-app .nb-notification-toggle { position: relative; }
    .navbar-app .nb-notification-toggle > i { font-size: 16px; }
    .navbar-app .nb-notification-count { position: absolute; top: -4px; right: -4px; min-width: 17px; height: 17px; padding: 0 4px; border: 2px solid #fff; border-radius: 999px; background: #dc2626; color: #fff; font-size: 9px; font-weight: 700; line-height: 13px; text-align: center; }
    .navbar-app .nb-notification-menu { width: 340px; max-height: 420px; overflow-y: auto; padding: 8px; border: 1px solid var(--nb-line); border-radius: 14px; box-shadow: 0 24px 48px -16px rgba(15,23,42,.25); }
    .navbar-app .nb-notification-menu .dropdown-item { white-space: normal; border-radius: 9px; line-height: 1.4; }
    .navbar-app .nb-notification-menu .dropdown-item:hover { background: #f1f5f9; }

    /* Tablet: keep the bar on one line */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .navbar-app .notification-settings-label { display: none; }
        .navbar-app .nb-pill { width: 36px; padding: 0; justify-content: center; }
        .navbar-app .nb-user-name { max-width: 110px; }
    }

    /* Phone: the account panel opens inside the bar and pushes the page down (no overlay).
       When closed, the collapse is display:none, so the bar stays 57px. */
    @media (max-width: 767.98px) {
        .navbar-app {
            height: auto;
            min-height: var(--nb-h);
            padding: 0 14px;
            flex-wrap: wrap;
            align-content: flex-start;
        }
        /* Top row always keeps the 57px height, so the logo and buttons stay centred when the panel opens */
        .navbar-app .nb-brand,
        .navbar-app .nb-mobile-actions { height: var(--nb-h); }
        .navbar-app .nb-brand-text { font-size: 1.05rem; }

        .navbar-app .navbar-collapse {
            flex: 0 0 100%;
            width: 100%;
            margin: 0;
            padding: 4px 0 16px;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            border-top: 1px solid var(--nb-line);
        }
        .navbar-app .nb-left,
        .navbar-app .nb-spacer { display: none; }
        .navbar-app .navbar-nav { flex-direction: column; align-items: stretch; width: 100%; gap: 8px; }
        .navbar-app .nav-item { width: 100%; }

        .navbar-app .nb-pill { width: 100%; height: 42px; justify-content: flex-start; }
        .navbar-app .nb-user {
            width: 100%;
            height: auto;
            padding: 8px 12px 8px 8px;
            border-radius: 12px;
            background: var(--nb-soft);
        }
        .navbar-app .nb-user-name { flex: 1; max-width: none; }
        .navbar-app .nb-avatar { width: 36px; height: 36px; }

        .navbar-app .dropdown-user .nb-menu {
            position: static;
            width: 100%;
            margin-top: 8px;
            box-shadow: none;
        }
    }

    @media (max-width: 380px) {
        .navbar-app .nb-brand-text { font-size: 1rem; }
    }
</style>
