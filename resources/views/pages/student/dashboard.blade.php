@extends('layouts.master')
@section('page_title', 'Student Dashboard')
@section('page_subtitle', 'Your academic overview')
@section('page_icon', 'fa-user-graduate')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .sd so these rules do not affect other pages */
    .sd { color: #1e293b; font-size: 14px; }

    /* Welcome banner */
    .sd-banner { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 30px; margin-bottom: 26px; color: #fff; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); box-shadow: 0 14px 30px -18px rgba(79, 70, 229, .6); }
    .sd-banner::before, .sd-banner::after { content: ''; position: absolute; border-radius: 50%; background: radial-gradient(circle, rgba(255, 255, 255, .14) 0%, transparent 70%); pointer-events: none; }
    .sd-banner::before { width: 260px; height: 260px; top: -120px; right: -60px; }
    .sd-banner::after { width: 180px; height: 180px; bottom: -90px; left: -40px; }
    .sd-banner-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: 18px; }
    .sd-photo { width: 72px; height: 72px; flex: 0 0 72px; border-radius: 20px; object-fit: cover; border: 3px solid rgba(255, 255, 255, .45); box-shadow: 0 12px 26px rgba(15, 23, 42, .22); background: rgba(255, 255, 255, .2); }
    .sd-banner-title { margin: 0 0 6px; font-size: 22px; font-weight: 700; line-height: 1.3; color: #fff; }
    .sd-banner-title i { margin-right: 8px; }
    .sd-banner-sub { margin: 0; font-size: 14px; opacity: .9; }

    /* Icon tiles */
    .sd-ico { width: 42px; height: 42px; flex: 0 0 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 13px; font-size: 17px; }
    .sd-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .sd-ico.is-violet { background: #f3e8ff; color: #7e22ce; }
    .sd-ico.is-emerald { background: #ecfdf5; color: #047857; }
    .sd-ico.is-amber { background: #fffbeb; color: #b45309; }
    .sd-ico.is-orange { background: #fff7ed; color: #c2410c; }
    .sd-ico.is-sky { background: #e0f2fe; color: #0369a1; }
    .sd-ico.is-teal { background: #ccfbf1; color: #0f766e; }
    .sd-ico.is-rose { background: #fff1f2; color: #be123c; }
    .sd-ico.is-slate { background: #f1f5f9; color: #475569; }

    /* Stat cards */
    .sd-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 30px; }
    .sd-stat { display: flex; flex-direction: column; min-width: 0; padding: 18px 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .sd-stat:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -16px rgba(15, 23, 42, .25); border-color: #c7d2fe; }
    .sd-stat-top { display: flex; align-items: center; gap: 12px; }
    .sd-stat-label { font-size: 13px; font-weight: 600; color: #475569; }
    .sd-stat-value { margin-top: 14px; font-size: 28px; font-weight: 800; line-height: 1.15; color: #0f172a; }
    .sd-stat-sub { margin-top: auto; padding-top: 8px; font-size: 12px; color: #94a3b8; }
    .sd-progress { height: 6px; margin-top: 12px; overflow: hidden; border-radius: 999px; background: #eef2f7; }
    .sd-progress span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #6366f1, #8b5cf6); transition: width .6s ease; }

    /* Quick actions */
    .sd-section-title { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; font-size: 18px; font-weight: 700; color: #0f172a; }
    .sd-section-title i { color: #4f46e5; }
    .sd-actions { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .sd-action { display: flex; align-items: center; gap: 14px; padding: 16px 18px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; color: inherit; text-decoration: none; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .sd-action:hover, .sd-action:focus { color: inherit; text-decoration: none; transform: translateY(-2px); box-shadow: 0 12px 24px -16px rgba(15, 23, 42, .25); border-color: #c7d2fe; }
    .sd-action-body { flex: 1; min-width: 0; }
    .sd-action-title { display: block; font-size: 15px; font-weight: 600; color: #0f172a; }
    .sd-action-desc { display: block; margin-top: 2px; font-size: 12.5px; color: #64748b; }
    .sd-action-arrow { color: #cbd5e1; transition: transform .2s ease, color .2s ease; }
    .sd-action:hover .sd-action-arrow { color: #4f46e5; transform: translateX(3px); }
    .sd-action:last-child { grid-column: 1 / -1; }

    /* Coloured line along the top of each stat card, matched to its icon colour */
    .sd-stat { position: relative; overflow: hidden; }
    .sd-stat::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--tone, #cbd5e1); }
    .sd-stat.is-indigo { --tone: #6366f1; }
    .sd-stat.is-violet { --tone: #8b5cf6; }
    .sd-stat.is-emerald { --tone: #10b981; }
    .sd-stat.is-amber { --tone: #f59e0b; }
    .sd-stat.is-orange { --tone: #f97316; }
    .sd-stat.is-rose { --tone: #f43f5e; }

    /* Breakpoints */
    @media (min-width: 576px) {
        .sd-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 992px) {
        .sd-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .sd-actions { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    }
    @media (max-width: 575.98px) {
        .sd-banner { padding: 20px; }
        .sd-banner-inner { gap: 14px; }
        .sd-photo { width: 60px; height: 60px; flex-basis: 60px; border-radius: 16px; }
        .sd-banner-title { font-size: 18px; }
        .sd-stat { padding: 14px 15px; }
        .sd-stat-label { font-size: 12px; }
        .sd-stat-value { font-size: 22px; }
        .sd-ico { width: 36px; height: 36px; flex-basis: 36px; font-size: 15px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sd-stat, .sd-action, .sd-action-arrow, .sd-progress span { transition: none; }
        .sd-stat:hover, .sd-action:hover { transform: none; }
    }
</style>

@php
    $assignmentPct = $totalAssignments > 0 ? min(100, round($submittedAssignments / $totalAssignments * 100)) : 0;
    $quizPct = $totalQuizzes > 0 ? min(100, round($attemptedQuizzes / $totalQuizzes * 100)) : 0;
@endphp

<div class="sd">

    {{-- Welcome banner --}}
    <div class="sd-banner">
        <div class="sd-banner-inner">
            <img src="{{ Qs::getUserPhoto(Auth::user()) }}" class="sd-photo" alt="{{ Auth::user()->name }}" onerror="this.src='{{ Qs::getDefaultUserImage() }}'">
            <div>
                <h4 class="sd-banner-title"><i class="fas fa-user-graduate" aria-hidden="true"></i>Welcome back, {{ Auth::user()->name }}!</h4>
                <p class="sd-banner-sub">Track your assignments, quizzes, attendance and support requests in one place.</p>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="sd-stats">
        <div class="sd-stat is-indigo">
            <div class="sd-stat-top">
                <span class="sd-ico is-indigo"><i class="fas fa-tasks" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Assignments</span>
            </div>
            <div class="sd-stat-value">{{ $submittedAssignments }}/{{ $totalAssignments }}</div>
            <div class="sd-progress" role="progressbar" aria-label="Assignments submitted" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $assignmentPct }}"><span style="width: {{ $assignmentPct }}%"></span></div>
            <div class="sd-stat-sub">Submitted / Total</div>
        </div>

        <div class="sd-stat is-amber">
            <div class="sd-stat-top">
                <span class="sd-ico is-amber"><i class="fas fa-clock" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Pending Assignments</span>
            </div>
            <div class="sd-stat-value">{{ $pendingAssignments }}</div>
            <div class="sd-stat-sub">Need submission</div>
        </div>

        <div class="sd-stat is-violet">
            <div class="sd-stat-top">
                <span class="sd-ico is-violet"><i class="fas fa-question-circle" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Quizzes</span>
            </div>
            <div class="sd-stat-value">{{ $attemptedQuizzes }}/{{ $totalQuizzes }}</div>
            <div class="sd-progress" role="progressbar" aria-label="Quizzes attempted" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $quizPct }}"><span style="width: {{ $quizPct }}%"></span></div>
            <div class="sd-stat-sub">Attempted / Total</div>
        </div>

        <div class="sd-stat is-orange">
            <div class="sd-stat-top">
                <span class="sd-ico is-orange"><i class="fas fa-hourglass-half" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Pending Quizzes</span>
            </div>
            <div class="sd-stat-value">{{ $pendingQuizzes }}</div>
            <div class="sd-stat-sub">Need attempt</div>
        </div>

        <div class="sd-stat is-emerald">
            <div class="sd-stat-top">
                <span class="sd-ico is-emerald"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Present Days</span>
            </div>
            <div class="sd-stat-value">{{ $attendancePresent }}</div>
            <div class="sd-stat-sub">Attendance status: present</div>
        </div>

        <div class="sd-stat is-rose">
            <div class="sd-stat-top">
                <span class="sd-ico is-rose"><i class="fas fa-ticket-alt" aria-hidden="true"></i></span>
                <span class="sd-stat-label">Support Tickets</span>
            </div>
            <div class="sd-stat-value">{{ $supportTickets }}</div>
            <div class="sd-stat-sub">Total raised</div>
        </div>
    </div>

    {{-- Quick actions --}}
    <h3 class="sd-section-title"><i class="fas fa-bolt" aria-hidden="true"></i> Quick Actions</h3>

    <div class="sd-actions">
        <a href="{{ route('student.courses.index') }}" class="sd-action">
            <span class="sd-ico is-sky"><i class="fas fa-book-open" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Courses</span>
                <span class="sd-action-desc">View your enrolled courses</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.assignments.index') }}" class="sd-action">
            <span class="sd-ico is-indigo"><i class="fas fa-tasks" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Assignments</span>
                <span class="sd-action-desc">Submit and track your assignments</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.quizzes.index') }}" class="sd-action">
            <span class="sd-ico is-violet"><i class="fas fa-question-circle" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Quizzes</span>
                <span class="sd-action-desc">Take and review your quizzes</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.attendance.index') }}" class="sd-action">
            <span class="sd-ico is-emerald"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Attendance</span>
                <span class="sd-action-desc">Mark facial attendance and view your records</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.reports.index') }}" class="sd-action">
            <span class="sd-ico is-teal"><i class="fas fa-chart-line" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Reports</span>
                <span class="sd-action-desc">View academic performance reports</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.extra-details.index') }}" class="sd-action">
            <span class="sd-ico is-slate"><i class="fas fa-info-circle" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Extra Details</span>
                <span class="sd-action-desc">Update your personal information</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('student.help-support.index') }}" class="sd-action">
            <span class="sd-ico is-rose"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
            <span class="sd-action-body">
                <span class="sd-action-title">Help &amp; Support</span>
                <span class="sd-action-desc">Raise support tickets and get help</span>
            </span>
            <i class="fas fa-chevron-right sd-action-arrow" aria-hidden="true"></i>
        </a>
    </div>

</div>
@endsection