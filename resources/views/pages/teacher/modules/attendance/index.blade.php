@extends('layouts.master')
@section('page_title', 'Subject Attendance')
@section('page_subtitle', 'Attendance for your assigned subjects and sections')
@section('page_icon', 'fa-clipboard-check')

@section('content')
<style>
    .ta { --ta-ink: #0f172a; --ta-muted: #64748b; --ta-line: #e5e7eb; }

    /* Summary tiles */
    .ta-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 12px; }
    .ta-stat {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #fff;
        border: 1px solid var(--ta-line);
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.05);
        --tone: #6366f1;
        --tone-soft: rgba(99, 102, 241, 0.12);
    }
    .ta-stat::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--tone);
    }
    .ta-stat.is-emerald { --tone: #10b981; --tone-soft: rgba(16, 185, 129, 0.12); }
    .ta-stat.is-indigo  { --tone: #6366f1; --tone-soft: rgba(99, 102, 241, 0.12); }
    .ta-stat.is-amber   { --tone: #f59e0b; --tone-soft: rgba(245, 158, 11, 0.14); }
    .ta-stat-icon {
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--tone);
        background: var(--tone-soft);
    }
    .ta-stat-value { font-size: 24px; font-weight: 800; color: var(--ta-ink); line-height: 1.1; }
    .ta-stat-label {
        margin-top: 4px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ta-muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .ta-note { margin: 0 0 20px; font-size: 13px; color: var(--ta-muted); }

    /* Cards */
    .ta-card {
        background: #fff;
        border: 1px solid var(--ta-line);
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .ta-card-head { padding: 18px 22px; border-bottom: 1px solid #f1f5f9; }
    .ta-card-head h5 { margin: 0; font-size: 16px; font-weight: 700; color: var(--ta-ink); }
    .ta-card-head p { margin: 4px 0 0; font-size: 13px; color: var(--ta-muted); }

    /* Filters */
    .ta-filter {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr) auto;
        gap: 14px;
        align-items: end;
        padding: 18px 22px;
    }
    .ta-field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; color: #334155; }
    .ta .form-control {
        height: auto;
        padding: 9px 12px;
        border-radius: 10px;
        border-color: #dbe3ee;
        box-shadow: none;
    }
    .ta .form-control:focus { border-color: #a78bfa; box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15); }
    .ta-actions { display: flex; gap: 8px; }
    .ta .btn { border-radius: 10px; font-weight: 600; padding: 9px 16px; white-space: nowrap; }
    .ta .btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border: 0; }
    .ta .btn-primary:hover { opacity: 0.92; }

    /* Table */
    .ta-table { margin: 0; }
    .ta-table thead th {
        padding: 12px 18px;
        white-space: nowrap;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ta-muted);
        background: #f8fafc;
        border-top: 0;
        border-bottom: 1px solid var(--ta-line);
    }
    .ta-table tbody td {
        padding: 14px 18px;
        vertical-align: middle;
        font-size: 14px;
        color: #334155;
        border-top: 1px solid #f1f5f9;
    }
    .ta-table tbody tr:hover td { background: #fafbff; }
    .ta-muted { color: #94a3b8; font-style: italic; }

    .ta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .ta-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .ta-status-present { color: #047857; background: rgba(16, 185, 129, 0.12); }
    .ta-status-absent  { color: #be123c; background: rgba(244, 63, 94, 0.12); }
    .ta-status-late    { color: #b45309; background: rgba(245, 158, 11, 0.16); }
    .ta-status-excused { color: #0369a1; background: rgba(14, 165, 233, 0.14); }
    .ta-status-other   { color: #475569; background: #f1f5f9; }

    .ta-mode {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .ta-empty { text-align: center !important; padding: 44px 18px !important; color: var(--ta-muted); }
    .ta-empty-icon { font-size: 30px; color: #cbd5e1; margin-bottom: 10px; }

    .ta-card-foot { display: flex; justify-content: flex-end; padding: 14px 22px; border-top: 1px solid #f1f5f9; }
    .ta-card-foot .pagination { margin: 0; }
    .ta .page-link { border-radius: 8px; margin: 0 3px; border-color: #e2e8f0; color: #4f46e5; }
    .ta .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }

    /* Responsive */
    @media (max-width: 991.98px) {
        .ta-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ta-field-subject, .ta-actions { grid-column: 1 / -1; }
    }
    @media (max-width: 767.98px) {
        .ta-stats { grid-template-columns: 1fr; }
    }
    @media (max-width: 575.98px) {
        .ta-filter { grid-template-columns: 1fr; }
    }
</style>

@php
    $hasFilters = request()->hasAny(['course_id', 'from', 'to']);
    $attendanceRate = $total > 0 ? round(($present / $total) * 100) : null;
@endphp

<div class="ta">
    <div class="ta-stats">
        <div class="ta-stat is-emerald">
            <div class="ta-stat-icon"><i class="fas fa-user-check"></i></div>
            <div>
                <div class="ta-stat-value">{{ $present }}</div>
                <div class="ta-stat-label">Present</div>
            </div>
        </div>
        <div class="ta-stat is-indigo">
            <div class="ta-stat-icon"><i class="fas fa-list-check"></i></div>
            <div>
                <div class="ta-stat-value">{{ $total }}</div>
                <div class="ta-stat-label">Recorded entries</div>
            </div>
        </div>
        <div class="ta-stat is-amber">
            <div class="ta-stat-icon"><i class="fas fa-percent"></i></div>
            <div>
                <div class="ta-stat-value">{{ $attendanceRate !== null ? $attendanceRate . '%' : '—' }}</div>
                <div class="ta-stat-label">Attendance rate</div>
            </div>
        </div>
    </div>
    <p class="ta-note">Pending face check-ins are not counted as present.</p>

    <div class="ta-card">
        <div class="ta-card-head">
            <h5>Filter records</h5>
            <p>Students check in; the server verifies face captures.</p>
        </div>
        <form method="get" class="ta-filter">
            <div class="ta-field ta-field-subject">
                <label for="ta-subject">Subject</label>
                <select id="ta-subject" name="course_id" class="form-control">
                    <option value="">All assigned subjects</option>
                    @foreach($pairs->unique('course_id') as $pair)
                        <option value="{{ $pair->course_id }}" {{ request('course_id') == $pair->course_id ? 'selected' : '' }}>{{ optional($pair->my_class)->name }} — {{ optional($pair->course)->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ta-field">
                <label for="ta-from">From</label>
                <input id="ta-from" type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="ta-field">
                <label for="ta-to">To</label>
                <input id="ta-to" type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="ta-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter Attendance</button>
                @if ($hasFilters)
                    <a href="{{ url()->current() }}" class="btn btn-light">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <div class="ta-card">
        <div class="table-responsive">
            <table class="table ta-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                        @php
                            $statusKey = strtolower((string) $row->status);
                            $statusClass = in_array($statusKey, ['present', 'absent', 'late', 'excused']) ? $statusKey : 'other';
                            $studentName = optional($row->user)->name;
                        @endphp
                        <tr>
                            <td>{{ $row->attendance_date->format('d M Y') }}</td>
                            <td>
                                @if ($studentName)
                                    {{ $studentName }}
                                @else
                                    <span class="ta-muted">Archived student</span>
                                @endif
                            </td>
                            <td>{{ optional($row->course)->title }}</td>
                            <td><span class="ta-badge ta-status-{{ $statusClass }}">{{ ucfirst($row->status) }}</span></td>
                            <td><span class="ta-mode">{{ $row->mode }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ta-empty">
                                <div class="ta-empty-icon"><i class="fas fa-calendar-xmark"></i></div>
                                No verified attendance for your subjects in this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="ta-card-foot">{{ $records->links() }}</div>
    </div>
</div>
@endsection