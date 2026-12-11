@extends('layouts.master')
@section('page_title', 'Quizzes')
@section('page_subtitle', 'Create, schedule and review quizzes for your classes')
@section('page_icon', 'fa-circle-question')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .tq so these rules do not affect other pages */
    .tq { color: #1e293b; font-size: 14px; }

    /* Toolbar */
    .tq-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .tq-count { font-size: 13px; color: #64748b; }
    .tq-count strong { color: #0f172a; font-weight: 700; }

    /* Buttons */
    .tq .tq-btn { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 16px; border-radius: 11px; font-weight: 600; font-size: 13.5px; border: 1px solid transparent; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s, border-color .2s, transform .2s, box-shadow .2s; }
    .tq .tq-btn:hover { text-decoration: none; }
    .tq .tq-btn:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .tq .tq-btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 16px -8px rgba(79, 70, 229, .6); }
    .tq .tq-btn-primary:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px -8px rgba(79, 70, 229, .6); }
    .tq .tq-btn-soft { background: #eef2ff; color: #3730a3; border-color: #e0e7ff; padding: 6px 12px; min-height: 34px; font-size: 12.5px; }
    .tq .tq-btn-soft:hover { background: #4f46e5; color: #fff; }
    .tq .tq-btn-muted { background: #f8fafc; color: #334155; border-color: #e2e8f0; padding: 6px 12px; min-height: 34px; font-size: 12.5px; }
    .tq .tq-btn-muted:hover { background: #e2e8f0; color: #0f172a; }

    /* Card and table */
    .tq-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); overflow: hidden; }
    .tq-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .tq-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; padding: 13px 18px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .tq-table td { padding: 15px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .tq-table tbody tr { transition: background .15s ease; }
    .tq-table tbody tr:hover { background: #fafbff; }
    .tq-table tbody tr:last-child td { border-bottom: 0; }

    .tq-title { font-weight: 700; color: #0f172a; }
    .tq-chip { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; }
    .tq-chip i { font-size: 11px; color: #6366f1; }
    .tq-chip.is-empty { color: #94a3b8; }

    /* Scheduled status */
    .tq-date { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .tq-date i { font-size: 11px; }
    .tq-date.is-upcoming { background: #ecfdf5; color: #047857; }
    .tq-date.is-today { background: #eef2ff; color: #3730a3; }
    .tq-date.is-past { background: #fef2f2; color: #b91c1c; }

    .tq-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
    .tq-actions form { margin: 0; }

    /* Empty state */
    .tq-empty { text-align: center; padding: 56px 20px; }
    .tq-empty-ico { width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 18px; display: inline-flex; align-items: center; justify-content: center; background: #eef2ff; color: #4f46e5; font-size: 26px; }
    .tq-empty h6 { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .tq-empty p { font-size: 13px; color: #64748b; margin-bottom: 0; }

    /* Pagination */
    .tq-pagination { padding: 14px 20px; border-top: 1px solid #eef2f7; background: #fff; }
    .tq-pagination nav { display: flex; justify-content: center; }
    .tq-pagination .page-link { border-radius: 8px; margin: 0 2px; border-color: #e2e8f0; color: #4f46e5; }
    .tq-pagination .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }

    /* Narrow screens: rows become stacked cards */
    @media (max-width: 767.98px) {
        .tq-table thead { display: none; }
        .tq-table, .tq-table tbody, .tq-table tr, .tq-table td { display: block; width: 100%; }
        .tq-table tr { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .tq-table tbody tr:last-child { border-bottom: 0; }
        .tq-table td { border: 0; padding: 4px 0; }
        .tq-table td.tq-title-cell { padding-bottom: 8px; }
        .tq-table td[data-label]::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-bottom: 2px; }
        .tq-table td.tq-actions-cell { padding-top: 10px; }
        .tq-table td.tq-actions-cell::before { display: none; }
        .tq-actions { justify-content: flex-start; }
        .tq-actions .tq-btn { flex: 1 1 auto; justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .tq .tq-btn { transition: none; }
    }
</style>

<div class="tq">

    <div class="tq-toolbar">
        <div class="tq-count">
            Total quizzes: <strong>{{ $quizzes->total() }}</strong>
        </div>
        <a href="{{ route('teacher.quizzes.create') }}" class="tq-btn tq-btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add Quiz
        </a>
    </div>

    <div class="tq-card">
        <div class="table-responsive">
            <table class="tq-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Class</th>
                        <th>Course</th>
                        <th>Scheduled</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $quiz)
                        @php
                            $scheduledAt = optional($quiz->scheduled_at);
                            $today = now();
                            $scheduledClass = 'is-upcoming';
                            if ($scheduledAt && $scheduledAt->isPast()) {
                                $scheduledClass = 'is-past';
                            } elseif ($scheduledAt && $scheduledAt->format('Y-m-d') == $today->format('Y-m-d')) {
                                $scheduledClass = 'is-today';
                            }
                        @endphp
                        <tr>
                            <td class="tq-title-cell" data-label="Title">
                                <span class="tq-title">{{ $quiz->title }}</span>
                            </td>
                            <td data-label="Class">
                                <span class="tq-chip">
                                    <i class="fas fa-chalkboard" aria-hidden="true"></i>
                                    {{ optional($quiz->my_class)->name ?: '—' }}
                                </span>
                            </td>
                            <td data-label="Course">
                                <span class="tq-chip">
                                    <i class="fas fa-book-open" aria-hidden="true"></i>
                                    {{ optional($quiz->course)->title ?: '—' }}
                                </span>
                            </td>
                            <td data-label="Scheduled">
                                @if($scheduledAt)
                                    <span class="tq-date {{ $scheduledClass }}">
                                        <i class="fas fa-calendar-days" aria-hidden="true"></i>
                                        {{ $scheduledAt->format('M d, Y H:i') }}
                                    </span>
                                @else
                                    <span class="tq-chip is-empty">Not scheduled</span>
                                @endif
                            </td>
                            <td class="tq-actions-cell">
                                <div class="tq-actions">
                                    <a href="{{ route('teacher.quizzes.show', $quiz->id) }}" class="tq-btn tq-btn-soft">
                                        <i class="fas fa-eye" aria-hidden="true"></i> Review Attempts
                                    </a>
                                    <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}" class="tq-btn tq-btn-muted">
                                        <i class="fas fa-pen" aria-hidden="true"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="tq-empty">
                                    <div class="tq-empty-ico"><i class="fas fa-circle-question" aria-hidden="true"></i></div>
                                    <h6>No quizzes yet</h6>
                                    <p class="mb-3">Create your first quiz to start assessing your students.</p>
                                    <a href="{{ route('teacher.quizzes.create') }}" class="tq-btn tq-btn-primary">
                                        <i class="fas fa-plus" aria-hidden="true"></i> Create Your First Quiz
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quizzes->hasPages())
            <div class="tq-pagination">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection