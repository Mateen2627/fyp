@extends('layouts.master')
@section('page_title', 'Assignments')
@section('page_subtitle', 'Set, track and review assignments for your classes')
@section('page_icon', 'fa-tasks')
@section('content')
<style>
    /* Scoped to .as so these rules do not affect other pages */
    .as { color: #1e293b; font-size: 14px; }

    /* Toolbar */
    .as-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .as-count { font-size: 13px; color: #64748b; }
    .as-count strong { color: #0f172a; font-weight: 700; }

    /* Buttons */
    .as .as-btn { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 16px; border-radius: 11px; font-weight: 600; font-size: 13.5px; border: 1px solid transparent; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s, border-color .2s, transform .2s, box-shadow .2s; }
    .as .as-btn:hover { text-decoration: none; }
    .as .as-btn:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .as .as-btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 16px -8px rgba(79, 70, 229, .6); }
    .as .as-btn-primary:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px -8px rgba(79, 70, 229, .6); }
    .as .as-btn-soft { background: #eef2ff; color: #3730a3; border-color: #e0e7ff; padding: 6px 12px; min-height: 34px; font-size: 12.5px; }
    .as .as-btn-soft:hover { background: #4f46e5; color: #fff; }
    .as .as-btn-muted { background: #f8fafc; color: #334155; border-color: #e2e8f0; padding: 6px 12px; min-height: 34px; font-size: 12.5px; }
    .as .as-btn-muted:hover { background: #e2e8f0; color: #0f172a; }

    /* Card and table */
    .as-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); overflow: hidden; }
    .as-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .as-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; padding: 13px 18px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .as-table td { padding: 15px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .as-table tbody tr { transition: background .15s ease; }
    .as-table tbody tr:hover { background: #fafbff; }
    .as-table tbody tr:last-child td { border-bottom: 0; }

    .as-title { font-weight: 700; color: #0f172a; }
    .as-chip { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; }
    .as-chip i { font-size: 11px; color: #6366f1; }
    .as-chip.is-empty { color: #94a3b8; }

    /* Due date status */
    .as-due { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .as-due i { font-size: 11px; }
    .as-due.is-future { background: #ecfdf5; color: #047857; }
    .as-due.is-soon { background: #fffbeb; color: #b45309; }
    .as-due.is-past { background: #fef2f2; color: #b91c1c; }

    .as-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
    .as-actions form { margin: 0; }

    /* Empty state */
    .as-empty { text-align: center; padding: 56px 20px; }
    .as-empty-ico { width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 18px; display: inline-flex; align-items: center; justify-content: center; background: #eef2ff; color: #4f46e5; font-size: 26px; }
    .as-empty h6 { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .as-empty p { font-size: 13px; color: #64748b; margin-bottom: 0; }

    /* Pagination */
    .as-pagination { padding: 14px 20px; border-top: 1px solid #eef2f7; background: #fff; }
    .as-pagination nav { display: flex; justify-content: center; }
    .as-pagination .page-link { border-radius: 8px; margin: 0 2px; border-color: #e2e8f0; color: #4f46e5; }
    .as-pagination .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }

    /* Narrow screens: rows become stacked cards */
    @media (max-width: 767.98px) {
        .as-table thead { display: none; }
        .as-table, .as-table tbody, .as-table tr, .as-table td { display: block; width: 100%; }
        .as-table tr { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .as-table tbody tr:last-child { border-bottom: 0; }
        .as-table td { border: 0; padding: 4px 0; }
        .as-table td.as-title-cell { padding-bottom: 8px; }
        .as-table td[data-label]::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-bottom: 2px; }
        .as-table td.as-actions-cell { padding-top: 10px; }
        .as-table td.as-actions-cell::before { display: none; }
        .as-actions { justify-content: flex-start; }
        .as-actions .as-btn { flex: 1 1 auto; justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .as .as-btn { transition: none; }
    }
</style>

<div class="as">

    <div class="as-toolbar">
        <div class="as-count">
            Total assignments: <strong>{{ $assignments->total() }}</strong>
        </div>
        <a href="{{ route('teacher.assignments.create') }}" class="as-btn as-btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add Assignment
        </a>
    </div>

    <div class="as-card">
        <div class="table-responsive">
            <table class="as-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Class</th>
                        <th>Course</th>
                        <th>Due Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                        @php
                            $dueDate = optional($assignment->due_date);
                            $today = now();
                            $dueClass = 'is-future';
                            if ($dueDate && $dueDate->isPast()) {
                                $dueClass = 'is-past';
                            } elseif ($dueDate && $dueDate->diffInDays($today) <= 3 && $dueDate->isFuture()) {
                                $dueClass = 'is-soon';
                            }
                        @endphp
                        <tr>
                            <td class="as-title-cell" data-label="Title">
                                <span class="as-title">{{ $assignment->title }}</span>
                            </td>
                            <td data-label="Class">
                                <span class="as-chip">
                                    <i class="fas fa-chalkboard" aria-hidden="true"></i>
                                    {{ optional($assignment->my_class)->name ?: '—' }}
                                </span>
                            </td>
                            <td data-label="Course">
                                <span class="as-chip">
                                    <i class="fas fa-book-open" aria-hidden="true"></i>
                                    {{ optional($assignment->course)->title ?: '—' }}
                                </span>
                            </td>
                            <td data-label="Due Date">
                                @if($dueDate)
                                    <span class="as-due {{ $dueClass }}">
                                        <i class="fas fa-calendar-days" aria-hidden="true"></i>
                                        {{ $dueDate->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="as-chip is-empty">No due date</span>
                                @endif
                            </td>
                            <td class="as-actions-cell">
                                <div class="as-actions">
                                    <a href="{{ route('teacher.assignments.show', $assignment->id) }}" class="as-btn as-btn-soft">
                                        <i class="fas fa-eye" aria-hidden="true"></i> Review Submissions
                                    </a>
                                    <a href="{{ route('teacher.assignments.edit', $assignment->id) }}" class="as-btn as-btn-muted">
                                        <i class="fas fa-pen" aria-hidden="true"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="as-empty">
                                    <div class="as-empty-ico"><i class="fas fa-tasks" aria-hidden="true"></i></div>
                                    <h6>No assignments yet</h6>
                                    <p class="mb-3">Create your first assignment to start collecting student work.</p>
                                    <a href="{{ route('teacher.assignments.create') }}" class="as-btn as-btn-primary">
                                        <i class="fas fa-plus" aria-hidden="true"></i> Create Your First Assignment
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assignments->hasPages())
            <div class="as-pagination">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection