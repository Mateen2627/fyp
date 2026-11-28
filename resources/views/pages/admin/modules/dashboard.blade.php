@extends('layouts.master')
@section('page_title', 'Admin Module Dashboard')
@section('page_subtitle', 'Institution-wide overview and quick access')
@section('page_icon', 'fa-gauge-high')
@section('content')

@php
    // Icon and colour for each known statistic key. Unknown keys get a fallback.
    $statMeta = [
        'users'                => ['fa-users', 'indigo'],
        'teachers'             => ['fa-chalkboard-user', 'emerald'],
        'students'             => ['fa-user-graduate', 'sky'],
        'classes'              => ['fa-chalkboard', 'violet'],
        'courses'              => ['fa-book-open', 'amber'],
        'assignments'          => ['fa-file-pen', 'rose'],
        'quizzes'              => ['fa-circle-question', 'violet'],
        'attendance_records'   => ['fa-calendar-check', 'emerald'],
        'open_support_tickets' => ['fa-life-ring', 'rose'],
        'reports'              => ['fa-chart-column', 'sky'],
    ];
    $fallbackIcons = ['fa-chart-simple', 'fa-circle-info', 'fa-layer-group'];
    $fallbackTones = ['indigo', 'emerald', 'sky', 'amber', 'rose', 'violet'];
    $fallbackIndex = 0;
@endphp

<div class="ov-wrap">

    <!-- Welcome banner -->
    <section class="ov-hero" aria-labelledby="ov-welcome">
        <div class="ov-hero-main">
            <span class="ov-hero-icon" aria-hidden="true"><i class="fas fa-chart-line"></i></span>
            <div>
                <p class="ov-eyebrow">Overview</p>
                <h2 class="ov-hero-title" id="ov-welcome">Welcome back, {{ Auth::user()->name }}!</h2>
                <p class="ov-hero-text">Here's the latest institutional overview with role-wide operational statistics.</p>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section aria-labelledby="ov-stats-title">
        <div class="ov-section-head">
            <h3 id="ov-stats-title">Key figures</h3>
            <p>Current totals</p>
        </div>

        <div class="ov-stats">
            @forelse($stats as $label => $count)
                @php
                    $key = strtolower((string) $label);
                    if (isset($statMeta[$key])) {
                        [$icon, $tone] = $statMeta[$key];
                    } else {
                        $icon = $fallbackIcons[$fallbackIndex % count($fallbackIcons)];
                        $tone = $fallbackTones[$fallbackIndex % count($fallbackTones)];
                        $fallbackIndex++;
                    }
                    $title = ucwords(str_replace('_', ' ', $label));
                @endphp
                <div class="ov-stat t-{{ $tone }}">
                    <span class="ov-stat-icon" aria-hidden="true"><i class="fas {{ $icon }}"></i></span>
                    <div class="ov-stat-value">{{ number_format($count) }}</div>
                    <div class="ov-stat-label">{{ $title }}</div>
                </div>
            @empty
                <p class="ov-empty">No statistics available yet.</p>
            @endforelse
        </div>
    </section>

    <!-- Quick actions -->
    <section aria-labelledby="ov-actions-title">
        <div class="ov-section-head">
            <h3 id="ov-actions-title">Quick actions</h3>
            <p>Jump straight to common tasks</p>
        </div>

        <nav class="ov-actions" aria-label="Quick actions">
            <a href="{{ route('admin.users.index') }}" class="ov-action t-indigo">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-users"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">Manage Users</h4>
                    <p class="ov-action-desc">Add, edit or remove system users</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('admin.classes.index') }}" class="ov-action t-emerald">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-chalkboard"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">Manage Classes</h4>
                    <p class="ov-action-desc">Organise class sections and divisions</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('admin.courses.index') }}" class="ov-action t-amber">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">Manage Courses</h4>
                    <p class="ov-action-desc">Create and manage course curriculum</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('tt.index') }}" class="ov-action t-sky">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-calendar-days"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">View Timetables</h4>
                    <p class="ov-action-desc">View and manage class timetables</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="ov-action t-violet">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-chart-column"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">Reports</h4>
                    <p class="ov-action-desc">View detailed analytics and reports</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('admin.system-settings.index') }}" class="ov-action t-slate">
                <span class="ov-action-icon" aria-hidden="true"><i class="fas fa-sliders"></i></span>
                <div class="ov-action-body">
                    <h4 class="ov-action-title">System Settings</h4>
                    <p class="ov-action-desc">Configure system preferences</p>
                </div>
                <span class="ov-action-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>
        </nav>
    </section>
</div>

<style>
    /* ===================== Admin module dashboard ===================== */
    .ov-wrap {
        --ov-ink: #0f172a;
        --ov-muted: #64748b;
        --ov-line: #e2e8f0;
        --ov-soft: #f8fafc;

        display: flex;
        flex-direction: column;
        gap: 28px;
        padding-bottom: 8px;
    }

    /* ---------- Welcome banner ---------- */
    .ov-hero {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(135deg, #312e81 0%, #4f46e5 50%, #7c3aed 82%, #db2777 120%);
        box-shadow: 0 24px 40px -26px rgba(79, 70, 229, 0.7);
    }
    .ov-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(420px 220px at 92% 0%, rgba(255, 255, 255, 0.18), transparent 70%);
        pointer-events: none;
    }
    .ov-hero-main { position: relative; display: flex; align-items: center; gap: 18px; }
    .ov-hero-icon {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 1.4rem;
    }
    .ov-eyebrow {
        margin: 0 0 4px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.75);
    }
    .ov-hero-title { margin: 0; font-size: 1.55rem; font-weight: 800; line-height: 1.2; letter-spacing: -0.02em; color: #fff; }
    .ov-hero-text { margin: 6px 0 0; font-size: 0.95rem; color: rgba(255, 255, 255, 0.85); }

    /* ---------- Section headings ---------- */
    .ov-section-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 4px 12px;
        margin-bottom: 16px;
    }
    .ov-section-head h3 { margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--ov-ink); }
    .ov-section-head p { margin: 0; font-size: 0.875rem; color: var(--ov-muted); }

    /* ---------- Colour themes (used by stats and actions) ---------- */
    .t-indigo  { --ov-accent: #4f46e5; --ov-tint: #eef2ff; }
    .t-emerald { --ov-accent: #059669; --ov-tint: #ecfdf5; }
    .t-sky     { --ov-accent: #0284c7; --ov-tint: #f0f9ff; }
    .t-amber   { --ov-accent: #d97706; --ov-tint: #fffbeb; }
    .t-rose    { --ov-accent: #e11d48; --ov-tint: #fff1f2; }
    .t-violet  { --ov-accent: #7c3aed; --ov-tint: #f5f3ff; }
    .t-slate   { --ov-accent: #475569; --ov-tint: #f1f5f9; }

    /* ---------- Statistics ---------- */
    .ov-stats {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 18px;
    }
    .ov-stat {
        position: relative;
        overflow: hidden;
        padding: 20px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--ov-line);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        animation: ovRise 0.5s ease backwards;
    }
    .ov-stat::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: var(--ov-accent);
        opacity: 0.8;
    }
    .ov-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 30px -20px rgba(15, 23, 42, 0.35); }
    .ov-stat-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: var(--ov-tint);
        color: var(--ov-accent);
        font-size: 1.05rem;
    }
    .ov-stat-value {
        margin-top: 16px;
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: var(--ov-ink);
        font-variant-numeric: tabular-nums;
    }
    .ov-stat-label { margin-top: 4px; font-size: 0.875rem; font-weight: 500; color: var(--ov-muted); }
    .ov-empty { grid-column: 1 / -1; margin: 0; padding: 24px; text-align: center; color: var(--ov-muted); background: #fff; border: 1px dashed var(--ov-line); border-radius: 16px; }

    /* ---------- Quick actions ---------- */
    .ov-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .ov-action {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--ov-line);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        color: var(--ov-ink);
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        animation: ovRise 0.5s ease backwards;
    }
    .ov-action:nth-child(2) { animation-delay: 0.05s; }
    .ov-action:nth-child(3) { animation-delay: 0.1s; }
    .ov-action:nth-child(4) { animation-delay: 0.15s; }
    .ov-action:nth-child(5) { animation-delay: 0.2s; }
    .ov-action:nth-child(6) { animation-delay: 0.25s; }
    .ov-action:hover,
    .ov-action:focus-visible {
        transform: translateY(-3px);
        border-color: transparent;
        box-shadow: 0 22px 40px -24px rgba(15, 23, 42, 0.35);
        color: var(--ov-ink);
        text-decoration: none;
    }
    .ov-action:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 3px; }
    .ov-action-icon {
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 15px;
        background: var(--ov-tint);
        color: var(--ov-accent);
        font-size: 1.15rem;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }
    .ov-action:hover .ov-action-icon,
    .ov-action:focus-visible .ov-action-icon {
        background: var(--ov-accent);
        color: #fff;
        transform: scale(1.05);
    }
    .ov-action-body { flex: 1; min-width: 0; }
    .ov-action-title { margin: 0 0 3px; font-size: 1rem; font-weight: 700; color: var(--ov-ink); }
    .ov-action-desc { margin: 0; font-size: 0.85rem; line-height: 1.45; color: var(--ov-muted); }
    .ov-action-arrow { color: #cbd5e1; transition: transform 0.25s ease, color 0.25s ease; }
    .ov-action:hover .ov-action-arrow,
    .ov-action:focus-visible .ov-action-arrow { color: var(--ov-accent); transform: translateX(3px); }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199.98px) {
        .ov-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767.98px) {
        .ov-hero { padding: 22px; border-radius: 18px; }
        .ov-hero-title { font-size: 1.3rem; }
        .ov-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .ov-stat { padding: 16px; border-radius: 16px; }
        .ov-stat-value { font-size: 1.5rem; margin-top: 12px; }
        .ov-stat-icon { width: 40px; height: 40px; font-size: 0.95rem; }
        .ov-actions { grid-template-columns: 1fr; gap: 12px; }
        .ov-action { padding: 16px; border-radius: 16px; gap: 14px; }
        .ov-action-icon { width: 44px; height: 44px; font-size: 1rem; }
        .ov-action-title { font-size: 0.95rem; }
    }

    /* ---------- Motion ---------- */
    @keyframes ovRise {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .ov-stat, .ov-action { animation: none; transition: none; }
    }
</style>

@endsection