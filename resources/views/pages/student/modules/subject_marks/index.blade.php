@extends('layouts.master')
@section('page_title', 'My Subject Marks')
@section('page_subtitle', 'Mid and final marks your teachers have entered for each subject')
@section('page_icon', 'fa-chart-line')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .sm so these rules do not affect other pages */
    .sm { color: #1e293b; font-size: 14px; }
    .sm [hidden] { display: none !important; }
    .sm label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .sm .form-control { min-height: 42px; height: auto; padding: 9px 12px; font-size: 14px; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: none; }
    .sm .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .18); }

    /* Cards */
    .sm .sm-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .sm .sm-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .sm .sm-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .sm .sm-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .sm .sm-card-body { padding: 20px 22px; }
    .sm .sm-card-foot { padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; }
    .sm .sm-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .sm .sm-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .sm .sm-ico.is-sky { background: #e0f2fe; color: #0369a1; }
    .sm .sm-ico.is-violet { background: #f3e8ff; color: #7e22ce; }
    .sm .sm-ico.is-emerald { background: #ecfdf5; color: #047857; }

    /* Summary tiles, each with a coloured top line */
    .sm .sm-summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    .sm .sm-tile { position: relative; overflow: hidden; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .sm .sm-tile::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--tone, #cbd5e1); }
    .sm .sm-tile.is-indigo { --tone: #6366f1; }
    .sm .sm-tile.is-sky { --tone: #0ea5e9; }
    .sm .sm-tile.is-violet { --tone: #8b5cf6; }
    .sm .sm-tile.is-emerald { --tone: #10b981; }
    .sm .sm-tile-value { font-size: 26px; font-weight: 800; line-height: 1.1; color: #0f172a; }
    .sm .sm-tile-label { display: block; margin-top: 6px; font-size: 12px; color: #64748b; }

    /* Filter */
    .sm .sm-filter { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; }
    .sm .sm-filter .form-group { margin: 0; flex: 1 1 220px; }
    .sm .sm-filter .btn { min-height: 42px; padding: 9px 22px; border-radius: 10px; font-weight: 600; background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .sm .sm-filter .btn:hover, .sm .sm-filter .btn:focus { background: #4338ca; border-color: #4338ca; color: #fff; }

    /* Table */
    .sm .sm-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .sm .sm-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .sm .sm-table tbody tr:hover { background: #fafbff; }
    .sm .sm-subject { font-weight: 600; color: #0f172a; }
    .sm .sm-sub { display: block; font-size: 12px; color: #94a3b8; margin-top: 2px; }
    .sm .sm-pill { display: inline-flex; align-items: center; min-width: 64px; justify-content: center; padding: 5px 10px; border-radius: 999px; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .sm .sm-pill.is-sky { background: #e0f2fe; color: #0369a1; }
    .sm .sm-pill.is-violet { background: #f3e8ff; color: #7e22ce; }
    .sm .sm-pill.is-emerald { background: #d1fae5; color: #047857; }
    .sm .sm-pill.is-muted { background: #f1f5f9; color: #94a3b8; font-weight: 600; }
    .sm .sm-empty { padding: 32px 16px; text-align: center; color: #64748b; }

    @media (min-width: 992px) {
        .sm .sm-summary { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
    }
    @media (max-width: 575.98px) {
        .sm .sm-card-head { padding: 16px; }
        .sm .sm-card-body { padding: 16px; }
        .sm .sm-card-foot { padding: 12px 16px; }
        .sm .sm-tile-value { font-size: 22px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sm .sm-tile { transition: none; }
    }
</style>

<div class="sm">

    {{-- Filter --}}
    <div class="sm-card">
        <div class="sm-card-head">
            <span class="sm-ico is-indigo"><i class="fas fa-calendar-days" aria-hidden="true"></i></span>
            <div>
                <h5>Academic year</h5>
                <p>Choose the year to view your marks</p>
            </div>
        </div>
        <div class="sm-card-body">
            <form method="get" action="{{ route('student.subject_marks.index') }}" class="sm-filter">
                <div class="form-group">
                    <label for="academic-year">Academic Year</label>
                    <input id="academic-year" type="text" name="academic_year" value="{{ $academicYear }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter" aria-hidden="true"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary --}}
    <div class="sm-summary">
        <div class="sm-tile is-indigo">
            <div class="sm-tile-value">{{ $summary['subjects'] }}</div>
            <span class="sm-tile-label">Subjects marked</span>
        </div>
        <div class="sm-tile is-sky">
            <div class="sm-tile-value">{{ number_format($summary['mid_total'], 2) }}</div>
            <span class="sm-tile-label">Total mid marks</span>
        </div>
        <div class="sm-tile is-violet">
            <div class="sm-tile-value">{{ number_format($summary['final_total'], 2) }}</div>
            <span class="sm-tile-label">Total final marks</span>
        </div>
        <div class="sm-tile is-emerald">
            <div class="sm-tile-value">{{ number_format($summary['overall_total'], 2) }}</div>
            <span class="sm-tile-label">Overall total</span>
        </div>
    </div>

    {{-- Marks table --}}
    <div class="sm-card">
        <div class="sm-card-head">
            <span class="sm-ico is-violet"><i class="fas fa-book-open" aria-hidden="true"></i></span>
            <div>
                <h5>Subject marks for {{ $academicYear }}</h5>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table sm-table mb-0">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Class / Section</th>
                        <th>Teacher</th>
                        <th class="text-center">Mid</th>
                        <th class="text-center">Final</th>
                        <th class="text-center">Total</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($marks as $mark)
                        <tr>
                            <td><span class="sm-subject">{{ optional($mark->subject)->name }}</span></td>
                            <td>{{ optional($mark->my_class)->name }} {{ optional($mark->section)->name }}</td>
                            <td>{{ optional($mark->teacher)->name ?: '-' }}</td>
                            <td class="text-center"><span class="sm-pill {{ $mark->mid_marks !== null ? 'is-sky' : 'is-muted' }}">{{ $mark->mid_marks !== null ? number_format($mark->mid_marks, 2) : '-' }}</span></td>
                            <td class="text-center"><span class="sm-pill {{ $mark->final_marks !== null ? 'is-violet' : 'is-muted' }}">{{ $mark->final_marks !== null ? number_format($mark->final_marks, 2) : '-' }}</span></td>
                            <td class="text-center"><span class="sm-pill is-emerald">{{ number_format($mark->total_marks, 2) }}</span></td>
                            <td>{{ $mark->remarks ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><div class="sm-empty">No subject marks have been entered for this academic year yet.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sm-card-foot">{{ $marks->links() }}</div>
    </div>

</div>

@endsection