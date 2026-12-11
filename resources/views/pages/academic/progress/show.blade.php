@extends('layouts.master')
@section('page_title', 'Class Progress')
@section('page_subtitle', 'Read-only view of activities, attendance and marks')
@section('page_icon', 'fa-chart-line')
@section('content')
<style>
    /* Scoped to .cp so these rules do not affect other pages */
    .cp { color: #1e293b; font-size: 14px; }
    .cp [hidden] { display: none !important; }

    /* Header */
    .cp-hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%); border-radius: 18px; padding: 20px 22px; color: #fff; box-shadow: 0 14px 30px -18px rgba(49, 46, 129, .7); margin-bottom: 18px; }
    .cp-hero-main { display: flex; align-items: center; gap: 14px; }
    .cp-hero-ico { width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, .16); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .cp-hero h5 { margin: 0 0 2px; font-size: 19px; font-weight: 700; color: #fff; }
    .cp-hero p { margin: 0; font-size: 13px; opacity: .85; }
    .cp-pill { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; background: rgba(255, 255, 255, .18); font-size: 11.5px; font-weight: 600; margin-left: 6px; }

    /* Card base */
    .cp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); overflow: hidden; margin-bottom: 18px; }
    .cp-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 20px; border-bottom: 1px solid #eef2f7; }
    .cp-card-head h6 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .cp-card-head small { color: #64748b; font-size: 12.5px; }
    .cp-card-body { padding: 18px 20px; }
    .cp-note { font-size: 13px; color: #64748b; margin: 0; }

    /* Filter */
    .cp-filter { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; align-items: end; }
    .cp-filter label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .04em; }
    .cp-filter .form-control { border-radius: 10px; border-color: #e2e8f0; min-height: 40px; font-size: 13.5px; }
    .cp-filter .form-control:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129, 140, 248, .25); }
    .cp-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; min-height: 40px; padding: 8px 16px; border: 0; border-radius: 10px; font-weight: 600; font-size: 13.5px; color: #fff; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); box-shadow: 0 6px 16px -8px rgba(79, 70, 229, .6); transition: transform .2s, box-shadow .2s; }
    .cp-btn:hover { color: #fff; transform: translateY(-1px); }
    .cp-btn:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }

    /* Tabs */
    .cp-tabs { display: flex; gap: 6px; overflow-x: auto; padding: 6px; margin-bottom: 18px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; scrollbar-width: thin; }
    .cp-tab { flex: 0 0 auto; display: inline-flex; align-items: center; gap: 8px; border: 0; background: transparent; color: #475569; font-weight: 600; font-size: 13.5px; padding: 9px 14px; border-radius: 10px; cursor: pointer; white-space: nowrap; transition: background .2s, color .2s; }
    .cp-tab i { font-size: 13px; color: #6366f1; }
    .cp-tab:hover { background: #f1f5f9; color: #0f172a; }
    .cp-tab:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .cp-tab.is-active { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 14px -8px rgba(79, 70, 229, .7); }
    .cp-tab.is-active i { color: #fff; }
    .cp-count { display: inline-flex; min-width: 22px; justify-content: center; padding: 1px 7px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 11.5px; font-weight: 700; }
    .cp-tab.is-active .cp-count { background: rgba(255, 255, 255, .24); color: #fff; }

    /* Stat tiles */
    .cp-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
    .cp-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .cp-stat-ico { width: 44px; height: 44px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .cp-stat-ico.is-indigo { background: #eef2ff; color: #4f46e5; }
    .cp-stat-ico.is-violet { background: #f5f3ff; color: #7c3aed; }
    .cp-stat-ico.is-green { background: #ecfdf5; color: #059669; }
    .cp-stat-ico.is-amber { background: #fffbeb; color: #d97706; }
    .cp-stat-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
    .cp-stat-lbl { font-size: 12px; color: #64748b; font-weight: 600; margin-top: 2px; }

    /* Table */
    .cp-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .cp-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; padding: 12px 18px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .cp-table td { padding: 13px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .cp-table tbody tr { transition: background .15s ease; }
    .cp-table tbody tr:hover { background: #fafbff; }
    .cp-table tbody tr:last-child td { border-bottom: 0; }
    .cp-name { font-weight: 700; color: #0f172a; }
    .cp-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; }
    .cp-count-pill { display: inline-flex; min-width: 34px; justify-content: center; padding: 3px 10px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-weight: 700; font-size: 12.5px; }
    .cp-link { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 9px; background: #eef2ff; color: #3730a3; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: background .2s, color .2s; }
    .cp-link:hover { background: #4f46e5; color: #fff; text-decoration: none; }
    .cp-status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f1f5f9; color: #475569; }
    .cp-status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .cp-status.s-present { background: #ecfdf5; color: #047857; }
    .cp-status.s-absent { background: #fef2f2; color: #b91c1c; }
    .cp-status.s-late { background: #fffbeb; color: #b45309; }
    .cp-status.s-pending { background: #fffbeb; color: #b45309; }
    .cp-empty { text-align: center; padding: 44px 20px; color: #64748b; font-size: 13.5px; }
    .cp-empty i { display: block; font-size: 30px; color: #cbd5e1; margin-bottom: 10px; }
    .cp-foot { padding: 14px 20px; border-top: 1px solid #eef2f7; background: #fff; }
    .cp-foot nav { display: flex; justify-content: center; }
    .cp-foot .page-link { border-radius: 8px; margin: 0 2px; border-color: #e2e8f0; color: #4f46e5; }
    .cp-foot .page-item.active .page-link { background: #4f46e5; border-color: #4f46e5; }

    .cp-panel { animation: cpFade .25s ease; }
    @keyframes cpFade { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }

    /* Tablet */
    @media (max-width: 991.98px) {
        .cp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cp-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    /* Phone: rows become stacked cards */
    @media (max-width: 767.98px) {
        .cp-hero { padding: 16px; }
        .cp-table thead { display: none; }
        .cp-table, .cp-table tbody, .cp-table tr, .cp-table td { display: block; width: 100%; }
        .cp-table tr { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .cp-table tbody tr:last-child { border-bottom: 0; }
        .cp-table td { border: 0; padding: 3px 0; }
        .cp-table td.cp-name-cell { padding-bottom: 6px; }
        .cp-table td[data-label]::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-bottom: 2px; }
        .cp-table td[data-label] .cp-chip, .cp-table td[data-label] .cp-status { margin-top: 2px; }
        .cp-table .cp-link { width: 100%; justify-content: center; margin-top: 6px; }
        .cp-table td.cp-link-cell { padding-top: 8px; }
        .cp-table td.cp-link-cell::before { display: none; }
    }
    @media (max-width: 575.98px) {
        .cp-stats { grid-template-columns: 1fr 1fr; gap: 10px; }
        .cp-stat { padding: 12px; gap: 10px; }
        .cp-stat-val { font-size: 18px; }
        .cp-filter { grid-template-columns: 1fr; }
    }
    @media (prefers-reduced-motion: reduce) {
        .cp-panel { animation: none; }
        .cp-tab, .cp-btn, .cp-link { transition: none; }
    }
</style>

<div class="cp">

    <header class="cp-hero">
        <div class="cp-hero-main">
            <div class="cp-hero-ico"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
            <div>
                <h5>{{ $class->name }}</h5>
                <p>Class progress overview <span class="cp-pill"><i class="fas fa-eye" aria-hidden="true"></i> Read only</span></p>
            </div>
        </div>
    </header>

    <div class="cp-card">
        <div class="cp-card-body">
            <form method="get" class="cp-filter">
                <div>
                    <label for="cp-section">Section</label>
                    <select id="cp-section" name="section_id" class="form-control">
                        <option value="">All sections</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ $sectionId == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cp-from">Attendance from</label>
                    <input id="cp-from" type="date" name="from" value="{{ request('from') }}" class="form-control">
                </div>
                <div>
                    <label for="cp-to">Attendance to</label>
                    <input id="cp-to" type="date" name="to" value="{{ request('to') }}" class="form-control">
                </div>
                <div>
                    <button type="submit" class="cp-btn"><i class="fas fa-filter" aria-hidden="true"></i> Apply Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="cp-tabs" role="tablist" aria-label="Class progress sections">
        <button type="button" class="cp-tab is-active" role="tab" id="cp-tab-overview" data-tab="overview" aria-selected="true" aria-controls="cp-panel-overview">
            <i class="fas fa-gauge-high" aria-hidden="true"></i> Overview
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-assignments" data-tab="assignments" aria-selected="false" aria-controls="cp-panel-assignments" tabindex="-1">
            <i class="fas fa-tasks" aria-hidden="true"></i> Assignments <span class="cp-count">{{ $assignments->count() }}</span>
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-quizzes" data-tab="quizzes" aria-selected="false" aria-controls="cp-panel-quizzes" tabindex="-1">
            <i class="fas fa-circle-question" aria-hidden="true"></i> Quizzes <span class="cp-count">{{ $quizzes->count() }}</span>
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-attendance" data-tab="attendance" aria-selected="false" aria-controls="cp-panel-attendance" tabindex="-1">
            <i class="fas fa-calendar-check" aria-hidden="true"></i> Attendance
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-pending" data-tab="pending" aria-selected="false" aria-controls="cp-panel-pending" tabindex="-1">
            <i class="fas fa-user-clock" aria-hidden="true"></i> Pending Verification
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-marks" data-tab="marks" aria-selected="false" aria-controls="cp-panel-marks" tabindex="-1">
            <i class="fas fa-square-poll-vertical" aria-hidden="true"></i> Mid and Final Marks
        </button>
        <button type="button" class="cp-tab" role="tab" id="cp-tab-roster" data-tab="roster" aria-selected="false" aria-controls="cp-panel-roster" tabindex="-1">
            <i class="fas fa-users" aria-hidden="true"></i> Roster <span class="cp-count">{{ $students->count() }}</span>
        </button>
    </div>

    {{-- Overview --}}
    <section class="cp-panel" id="cp-panel-overview" role="tabpanel" data-panel="overview" aria-labelledby="cp-tab-overview">
        <div class="cp-stats">
            <div class="cp-stat">
                <div class="cp-stat-ico is-indigo"><i class="fas fa-users" aria-hidden="true"></i></div>
                <div>
                    <div class="cp-stat-val">{{ $students->count() }}</div>
                    <div class="cp-stat-lbl">Students</div>
                </div>
            </div>
            <div class="cp-stat">
                <div class="cp-stat-ico is-violet"><i class="fas fa-tasks" aria-hidden="true"></i></div>
                <div>
                    <div class="cp-stat-val">{{ $assignments->count() }}</div>
                    <div class="cp-stat-lbl">Assignments</div>
                </div>
            </div>
            <div class="cp-stat">
                <div class="cp-stat-ico is-violet"><i class="fas fa-circle-question" aria-hidden="true"></i></div>
                <div>
                    <div class="cp-stat-val">{{ $quizzes->count() }}</div>
                    <div class="cp-stat-lbl">Quizzes</div>
                </div>
            </div>
            <div class="cp-stat">
                <div class="cp-stat-ico is-green"><i class="fas fa-circle-check" aria-hidden="true"></i></div>
                <div>
                    <div class="cp-stat-val">{{ $presentTotal }} / {{ $attendanceTotal }}</div>
                    <div class="cp-stat-lbl">Present / recorded</div>
                </div>
            </div>
        </div>
        <div class="cp-card">
            <div class="cp-card-body">
                <p class="cp-note">
                    <i class="fas fa-circle-info" aria-hidden="true"></i>
                    {{ $students->count() }} students · {{ $assignments->count() }} assignments · {{ $quizzes->count() }} quizzes · {{ $presentTotal }} present / {{ $attendanceTotal }} recorded attendance entries. Pending face captures are excluded.
                </p>
            </div>
        </div>
    </section>

    {{-- Assignments and Quizzes --}}
    @foreach(['assignments' => $assignments, 'quizzes' => $quizzes] as $kind => $activities)
        <section class="cp-panel" id="cp-panel-{{ $kind }}" role="tabpanel" data-panel="{{ $kind }}" aria-labelledby="cp-tab-{{ $kind }}" hidden>
            <div class="cp-card">
                <div class="cp-card-head">
                    <h6>{{ ucfirst($kind) }}</h6>
                    <small>{{ $activities->count() }} total</small>
                </div>
                <div class="table-responsive">
                    <table class="cp-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>{{ $kind === 'assignments' ? 'Submissions' : 'Attempts' }}</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                                <tr>
                                    <td class="cp-name-cell" data-label="Title"><span class="cp-name">{{ $activity->title }}</span></td>
                                    <td data-label="Subject">
                                        <span class="cp-chip">{{ optional($activity->course)->title ?: '—' }}</span>
                                    </td>
                                    <td data-label="Teacher">{{ optional($activity->teacher)->name ?: '—' }}</td>
                                    <td data-label="{{ $kind === 'assignments' ? 'Submissions' : 'Attempts' }}">
                                        <span class="cp-count-pill">{{ $kind === 'assignments' ? $activity->submissions_count : $activity->attempts_count }}</span>
                                    </td>
                                    <td class="cp-link-cell">
                                        <a href="{{ route('academic.progress.activity', [$kind, $activity->id]) }}" class="cp-link">
                                            <i class="fas fa-eye" aria-hidden="true"></i> View Submissions and Marks
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="cp-empty"><i class="fas fa-inbox" aria-hidden="true"></i>No {{ $kind }} yet.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endforeach

    {{-- Attendance --}}
    <section class="cp-panel" id="cp-panel-attendance" role="tabpanel" data-panel="attendance" aria-labelledby="cp-tab-attendance" hidden>
        <div class="cp-card">
            <div class="cp-card-head">
                <h6>Attendance</h6>
                <small>Recorded entries</small>
            </div>
            <div class="table-responsive">
                <table class="cp-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendance as $row)
                            <tr>
                                <td class="cp-name-cell" data-label="Date">{{ $row->attendance_date->format('Y-m-d') }}</td>
                                <td data-label="Student">{{ optional($row->user)->name ?: 'Archived student' }}</td>
                                <td data-label="Subject">
                                    <span class="cp-chip">{{ optional($row->course)->title ?: 'Legacy daily attendance' }}</span>
                                </td>
                                <td data-label="Status">
                                    <span class="cp-status s-{{ strtolower($row->status) }}">{{ ucfirst($row->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="cp-empty"><i class="fas fa-calendar-xmark" aria-hidden="true"></i>No recorded attendance.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="cp-foot">{{ $attendance->links() }}</div>
        </div>
    </section>

    {{-- Pending verification --}}
    <section class="cp-panel" id="cp-panel-pending" role="tabpanel" data-panel="pending" aria-labelledby="cp-tab-pending" hidden>
        <div class="cp-card">
            <div class="cp-card-head">
                <h6>Pending Face Verification</h6>
                <small>Not counted as present until verified</small>
            </div>
            <div class="table-responsive">
                <table class="cp-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pending as $row)
                            <tr>
                                <td class="cp-name-cell" data-label="Date">{{ $row->attendance_date->format('Y-m-d') }}</td>
                                <td data-label="Student">{{ optional($row->user)->name ?: 'Archived student' }}</td>
                                <td data-label="Subject">
                                    <span class="cp-chip">{{ optional(optional($row->lesson)->subject)->name ?: '—' }}</span>
                                </td>
                                <td data-label="Status">
                                    <span class="cp-status s-pending">Pending — not counted as present</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="cp-empty"><i class="fas fa-user-check" aria-hidden="true"></i>No pending check-ins.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="cp-foot">{{ $pending->links() }}</div>
        </div>
    </section>

    {{-- Marks --}}
    <section class="cp-panel" id="cp-panel-marks" role="tabpanel" data-panel="marks" aria-labelledby="cp-tab-marks" hidden>
        <div class="cp-card">
            <div class="cp-card-head">
                <h6>Mid and Final Marks</h6>
                <small>Session-wise totals</small>
            </div>
            <div class="table-responsive">
                <table class="cp-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Session</th>
                            <th>Mid</th>
                            <th>Final</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marks as $mark)
                            <tr>
                                <td class="cp-name-cell" data-label="Student"><span class="cp-name">{{ optional($mark->student)->name }}</span></td>
                                <td data-label="Subject">{{ optional($mark->subject)->name }}</td>
                                <td data-label="Session">{{ $mark->academic_year }}</td>
                                <td data-label="Mid">{{ $mark->mid_marks }}</td>
                                <td data-label="Final">{{ $mark->final_marks }}</td>
                                <td data-label="Total"><span class="cp-count-pill">{{ $mark->total_marks }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="cp-empty"><i class="fas fa-square-poll-vertical" aria-hidden="true"></i>No marks entered.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Roster --}}
    <section class="cp-panel" id="cp-panel-roster" role="tabpanel" data-panel="roster" aria-labelledby="cp-tab-roster" hidden>
        <div class="cp-card">
            <div class="cp-card-head">
                <h6>Class Roster</h6>
                <small>{{ $students->count() }} students</small>
            </div>
            <div class="table-responsive">
                <table class="cp-table">
                    <thead>
                        <tr>
                            <th>Admission No.</th>
                            <th>Student</th>
                            <th>Section</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td class="cp-name-cell" data-label="Admission No."><span class="cp-chip">{{ $student->adm_no }}</span></td>
                                <td data-label="Student"><span class="cp-name">{{ optional($student->user)->name }}</span></td>
                                <td data-label="Section">{{ optional($student->section)->name ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<script>
(function () {
    var root = document.querySelector('.cp');
    if (!root) return;
    var tabs = [].slice.call(root.querySelectorAll('[role="tab"][data-tab]'));
    var panels = [].slice.call(root.querySelectorAll('[role="tabpanel"][data-panel]'));

    function names() {
        return tabs.map(function (t) { return t.getAttribute('data-tab'); });
    }

    function show(name, focus) {
        tabs.forEach(function (t) {
            var on = t.getAttribute('data-tab') === name;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            if (on && focus) t.focus();
        });
        panels.forEach(function (p) {
            p.hidden = p.getAttribute('data-panel') !== name;
        });
        if (window.history && history.replaceState) {
            history.replaceState(null, '', '#cp-' + name);
        }
    }

    function fromHash() {
        var h = (location.hash || '').replace('#cp-', '');
        return names().indexOf(h) !== -1 ? h : 'overview';
    }

    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () {
            show(t.getAttribute('data-tab'));
        });
        t.addEventListener('keydown', function (e) {
            var idx = null;
            if (e.key === 'ArrowRight') idx = (i + 1) % tabs.length;
            else if (e.key === 'ArrowLeft') idx = (i - 1 + tabs.length) % tabs.length;
            else if (e.key === 'Home') idx = 0;
            else if (e.key === 'End') idx = tabs.length - 1;
            if (idx === null) return;
            e.preventDefault();
            show(tabs[idx].getAttribute('data-tab'), true);
        });
    });

    show(fromHash());
})();
</script>
@endsection