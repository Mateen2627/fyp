@extends('layouts.master')
@section('page_title', 'Teacher Dashboard')
@section('page_subtitle', 'Your teaching overview')
@section('page_icon', 'fa-chalkboard-user')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .td so these rules do not affect other pages */
    .td { color: #1e293b; font-size: 14px; }

    /* Welcome banner */
    .td-banner { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 30px; margin-bottom: 26px; color: #fff; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); box-shadow: 0 14px 30px -18px rgba(79, 70, 229, .6); }
    .td-banner::before, .td-banner::after { content: ''; position: absolute; border-radius: 50%; background: radial-gradient(circle, rgba(255, 255, 255, .14) 0%, transparent 70%); pointer-events: none; }
    .td-banner::before { width: 260px; height: 260px; top: -120px; right: -60px; }
    .td-banner::after { width: 180px; height: 180px; bottom: -90px; left: -40px; }
    .td-banner-title { position: relative; z-index: 1; margin: 0 0 6px; font-size: 22px; font-weight: 700; line-height: 1.3; color: #fff; }
    .td-banner-title i { margin-right: 8px; }
    .td-banner-sub { position: relative; z-index: 1; margin: 0; font-size: 14px; opacity: .9; }

    /* Icon tiles */
    .td-ico { width: 42px; height: 42px; flex: 0 0 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 13px; font-size: 17px; }
    .td-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .td-ico.is-emerald { background: #ecfdf5; color: #047857; }
    .td-ico.is-amber { background: #fffbeb; color: #b45309; }
    .td-ico.is-violet { background: #f3e8ff; color: #7e22ce; }
    .td-ico.is-sky { background: #e0f2fe; color: #0369a1; }
    .td-ico.is-orange { background: #fff7ed; color: #c2410c; }
    .td-ico.is-teal { background: #ccfbf1; color: #0f766e; }
    .td-ico.is-slate { background: #f1f5f9; color: #475569; }

    /* Stat cards, each with a coloured line along its top */
    .td-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 30px; }
    .td-stat { position: relative; overflow: hidden; display: flex; flex-direction: column; min-width: 0; padding: 18px 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .td-stat::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--tone, #cbd5e1); }
    .td-stat.is-indigo { --tone: #6366f1; }
    .td-stat.is-emerald { --tone: #10b981; }
    .td-stat.is-amber { --tone: #f59e0b; }
    .td-stat.is-violet { --tone: #8b5cf6; }
    .td-stat.is-sky { --tone: #0ea5e9; }
    .td-stat.is-orange { --tone: #f97316; }
    .td-stat.is-teal { --tone: #14b8a6; }
    .td-stat:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -16px rgba(15, 23, 42, .25); border-color: #c7d2fe; }
    .td-stat:last-child { grid-column: 1 / -1; }
    .td-stat-top { display: flex; align-items: center; gap: 12px; }
    .td-stat-label { font-size: 13px; font-weight: 600; color: #475569; }
    .td-stat-value { margin-top: 14px; font-size: 28px; font-weight: 800; line-height: 1.15; color: #0f172a; }

    /* Quick actions (no top line) */
    .td-section-title { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; font-size: 18px; font-weight: 700; color: #0f172a; }
    .td-section-title i { color: #4f46e5; }
    .td-actions { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .td-action { display: flex; align-items: center; gap: 14px; padding: 16px 18px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; color: inherit; text-decoration: none; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .td-action:hover, .td-action:focus { color: inherit; text-decoration: none; transform: translateY(-2px); box-shadow: 0 12px 24px -16px rgba(15, 23, 42, .25); border-color: #c7d2fe; }
    .td-action-body { flex: 1; min-width: 0; }
    .td-action-title { display: block; font-size: 15px; font-weight: 600; color: #0f172a; }
    .td-action-desc { display: block; margin-top: 2px; font-size: 12.5px; color: #64748b; }
    .td-action-arrow { color: #cbd5e1; transition: transform .2s ease, color .2s ease; }
    .td-action:hover .td-action-arrow { color: #4f46e5; transform: translateX(3px); }

    /* Breakpoints */
    @media (min-width: 576px) {
        .td-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 768px) {
        .td-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    }
    @media (min-width: 992px) {
        .td-actions { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    }
    @media (min-width: 1200px) {
        .td-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .td-stat:last-child { grid-column: auto; }
    }
    @media (max-width: 575.98px) {
        .td-banner { padding: 20px; }
        .td-banner-title { font-size: 18px; }
        .td-stat { padding: 14px 15px; }
        .td-stat-label { font-size: 12px; }
        .td-stat-value { font-size: 22px; }
        .td-ico { width: 36px; height: 36px; flex-basis: 36px; font-size: 15px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .td-stat, .td-action, .td-action-arrow { transition: none; }
        .td-stat:hover, .td-action:hover { transform: none; }
    }
</style>

<div class="td">

    {{-- Welcome banner --}}
    <div class="td-banner">
        <h4 class="td-banner-title"><i class="fas fa-chalkboard-user" aria-hidden="true"></i>Welcome back, {{ Auth::user()->name }}!</h4>
        <p class="td-banner-sub">Here's your teaching overview and quick access to all classroom activities.</p>
    </div>

    {{-- Stats --}}
    <div class="td-stats">
        <div class="td-stat is-indigo">
            <div class="td-stat-top">
                <span class="td-ico is-indigo"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                <span class="td-stat-label">Assigned Courses</span>
            </div>
            <div class="td-stat-value">{{ $stats['courses_assigned'] }}</div>
        </div>

        <div class="td-stat is-emerald">
            <div class="td-stat-top">
                <span class="td-ico is-emerald"><i class="fas fa-chalkboard" aria-hidden="true"></i></span>
                <span class="td-stat-label">Managed Classes</span>
            </div>
            <div class="td-stat-value">{{ $stats['classes_managed'] }}</div>
        </div>

        <div class="td-stat is-amber">
            <div class="td-stat-top">
                <span class="td-ico is-amber"><i class="fas fa-tasks" aria-hidden="true"></i></span>
                <span class="td-stat-label">Assignments Created</span>
            </div>
            <div class="td-stat-value">{{ $stats['assignments_created'] }}</div>
        </div>

        <div class="td-stat is-violet">
            <div class="td-stat-top">
                <span class="td-ico is-violet"><i class="fas fa-question-circle" aria-hidden="true"></i></span>
                <span class="td-stat-label">Quizzes Created</span>
            </div>
            <div class="td-stat-value">{{ $stats['quizzes_created'] }}</div>
        </div>

        <div class="td-stat is-sky">
            <div class="td-stat-top">
                <span class="td-ico is-sky"><i class="fas fa-file-upload" aria-hidden="true"></i></span>
                <span class="td-stat-label">Assignment Submissions</span>
            </div>
            <div class="td-stat-value">{{ $stats['assignment_submissions'] }}</div>
        </div>

        <div class="td-stat is-orange">
            <div class="td-stat-top">
                <span class="td-ico is-orange"><i class="fas fa-pen-alt" aria-hidden="true"></i></span>
                <span class="td-stat-label">Quiz Attempts</span>
            </div>
            <div class="td-stat-value">{{ $stats['quiz_attempts'] }}</div>
        </div>

        <div class="td-stat is-teal">
            <div class="td-stat-top">
                <span class="td-ico is-teal"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
                <span class="td-stat-label">Attendance Records</span>
            </div>
            <div class="td-stat-value">{{ $stats['attendance_records'] }}</div>
        </div>
    </div>

    {{-- Quick actions --}}
    <h3 class="td-section-title"><i class="fas fa-bolt" aria-hidden="true"></i> Quick Actions</h3>

    <div class="td-actions">
        <a href="{{ route('teacher.courses.index') }}" class="td-action">
            <span class="td-ico is-indigo"><i class="fas fa-book-open" aria-hidden="true"></i></span>
            <span class="td-action-body">
                <span class="td-action-title">My Courses</span>
                <span class="td-action-desc">View and manage your assigned courses</span>
            </span>
            <i class="fas fa-chevron-right td-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('teacher.classes.index') }}" class="td-action">
            <span class="td-ico is-emerald"><i class="fas fa-chalkboard" aria-hidden="true"></i></span>
            <span class="td-action-body">
                <span class="td-action-title">My Classes &amp; Timetable</span>
                <span class="td-action-desc">View class schedules and manage students</span>
            </span>
            <i class="fas fa-chevron-right td-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('teacher.assignments.index') }}" class="td-action">
            <span class="td-ico is-amber"><i class="fas fa-tasks" aria-hidden="true"></i></span>
            <span class="td-action-body">
                <span class="td-action-title">Assignments</span>
                <span class="td-action-desc">Create, review, and mark student assignments</span>
            </span>
            <i class="fas fa-chevron-right td-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('teacher.quizzes.index') }}" class="td-action">
            <span class="td-ico is-violet"><i class="fas fa-question-circle" aria-hidden="true"></i></span>
            <span class="td-action-body">
                <span class="td-action-title">Quizzes</span>
                <span class="td-action-desc">Create, review, and mark student quizzes</span>
            </span>
            <i class="fas fa-chevron-right td-action-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('teacher.attendance.index') }}" class="td-action">
            <span class="td-ico is-teal"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
            <span class="td-action-body">
                <span class="td-action-title">Student Attendance</span>
                <span class="td-action-desc">Mark and manage student attendance records</span>
            </span>
            <i class="fas fa-chevron-right td-action-arrow" aria-hidden="true"></i>
        </a>
    </div>

</div>

@endsection