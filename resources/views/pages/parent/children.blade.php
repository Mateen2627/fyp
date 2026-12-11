@extends('layouts.master')
@section('page_title', 'My Children')
@section('page_subtitle', 'Attendance, marks and academic progress for your children')
@section('page_icon', 'fa-child-reaching')
@section('content')
<style>
    /* Scoped to .mc so these rules do not affect other pages */
    .mc { color: #1e293b; font-size: 14px; }
    .mc [hidden] { display: none !important; }

    /* Header with inline summary */
    .mc-hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%); border-radius: 18px; padding: 20px 22px; color: #fff; box-shadow: 0 14px 30px -18px rgba(49, 46, 129, .7); margin-bottom: 18px; }
    .mc-hero-main { display: flex; align-items: center; gap: 14px; }
    .mc-hero-ico { width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, .16); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .mc-hero h5 { margin: 0 0 2px; font-size: 19px; font-weight: 700; color: #fff; }
    .mc-hero p { margin: 0; font-size: 13px; opacity: .85; }
    .mc-summary { display: flex; flex-wrap: wrap; gap: 8px; }
    .mc-pill { display: inline-flex; align-items: center; gap: 8px; padding: 7px 13px; border-radius: 999px; background: rgba(255, 255, 255, .16); font-size: 12.5px; font-weight: 600; }
    .mc-pill strong { font-size: 14px; font-weight: 800; }
    .mc-pill i { opacity: .85; }

    /* Toolbar */
    .mc-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .mc-search { position: relative; flex: 1 1 320px; max-width: 420px; }
    .mc-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }
    .mc-search input { width: 100%; min-height: 42px; padding: 9px 14px 9px 38px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 13.5px; background: #fff; color: #0f172a; transition: border-color .2s, box-shadow .2s; }
    .mc-search input:focus { outline: none; border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129, 140, 248, .25); }
    .mc-count { font-size: 13px; color: #64748b; }
    .mc-count strong { color: #0f172a; }

    /* Table */
    .mc-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); overflow: hidden; }
    .mc-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .mc-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; padding: 13px 16px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .mc-table td { padding: 14px 16px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .mc-table tbody tr { transition: background .15s ease; }
    .mc-table tbody tr:hover { background: #fafbff; }
    .mc-table tbody tr:last-child td { border-bottom: 0; }

    .mc-person { display: flex; align-items: center; gap: 12px; min-width: 180px; }
    .mc-photo { width: 42px; height: 42px; border-radius: 12px; object-fit: cover; border: 2px solid #eef2ff; flex-shrink: 0; }
    .mc-name { font-weight: 700; color: #0f172a; margin: 0; line-height: 1.25; }
    .mc-email { font-size: 12px; color: #64748b; margin-top: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 220px; }
    .mc-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .mc-chip i { font-size: 10.5px; color: #6366f1; }

    .mc-attend { min-width: 150px; }
    .mc-attend-top { display: flex; justify-content: space-between; align-items: baseline; font-size: 12px; color: #64748b; margin-bottom: 6px; }
    .mc-attend-top strong { color: #0f172a; font-size: 13.5px; }
    .mc-bar { height: 7px; border-radius: 999px; background: #eef2f7; overflow: hidden; }
    .mc-bar span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #6366f1, #10b981); }

    .mc-marks { white-space: nowrap; font-size: 13px; }
    .mc-marks div { display: flex; justify-content: space-between; gap: 12px; min-width: 130px; }
    .mc-marks span { color: #64748b; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
    .mc-marks b { color: #0f172a; font-weight: 700; }

    .mc-actions { display: flex; flex-wrap: wrap; gap: 6px; min-width: 260px; }
    .mc-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 11px; border-radius: 9px; font-size: 12px; font-weight: 600; text-decoration: none; background: #eef2ff; color: #3730a3; border: 1px solid #e0e7ff; transition: background .2s, color .2s, transform .2s; white-space: nowrap; }
    .mc-btn:hover { background: #4f46e5; color: #fff; border-color: #4f46e5; text-decoration: none; transform: translateY(-1px); }
    .mc-btn:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .mc-btn i { font-size: 11.5px; }

    .mc-empty { text-align: center; padding: 56px 20px; color: #64748b; }
    .mc-empty i { font-size: 34px; color: #cbd5e1; margin-bottom: 12px; display: block; }
    .mc-empty h6 { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .mc-empty p { font-size: 13px; margin: 0; }

    /* Phone: each row becomes a stacked block */
    @media (max-width: 767.98px) {
        .mc-hero { padding: 16px; }
        .mc-table thead { display: none; }
        .mc-table, .mc-table tbody, .mc-table tr, .mc-table td { display: block; width: 100%; }
        .mc-table tr { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .mc-table tbody tr:last-child { border-bottom: 0; }
        .mc-table td { border: 0; padding: 4px 0; }
        .mc-table td.mc-cell-person { padding-bottom: 8px; }
        .mc-table td[data-label]::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-bottom: 3px; }
        .mc-table td.mc-cell-person::before, .mc-table td.mc-cell-actions::before { display: none; }
        .mc-table td.mc-cell-actions { padding-top: 10px; }
        .mc-person, .mc-attend, .mc-actions { min-width: 0; }
        .mc-actions .mc-btn { flex: 1 1 calc(50% - 6px); justify-content: center; }
        .mc-email { max-width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .mc-table tbody tr, .mc-btn, .mc-search input { transition: none; }
    }
</style>

@php
    $childCount = $students->count();
    $pctSum = 0;
    $pctN = 0;
    foreach ($students as $st) {
        $attTotal = (int) ($attendanceCounts[$st->user_id] ?? 0);
        if ($attTotal > 0) {
            $presTotal = (int) ($presentCounts[$st->user_id] ?? 0);
            $pctSum += ($presTotal / $attTotal) * 100;
            $pctN++;
        }
    }
    $avgPct = $pctN > 0 ? round($pctSum / $pctN, 1) : 0;
    $classCount = $students->map(function ($s) { return optional($s->my_class)->name; })->filter()->unique()->count();
@endphp

<div class="mc">

    <header class="mc-hero">
        <div class="mc-hero-main">
            <div class="mc-hero-ico"><i class="fas fa-child-reaching" aria-hidden="true"></i></div>
            <div>
                <h5>My Children</h5>
                <p>Track attendance, marks and assignments for each child</p>
            </div>
        </div>
        <div class="mc-summary">
            <span class="mc-pill"><i class="fas fa-user-graduate" aria-hidden="true"></i> Children <strong>{{ $childCount }}</strong></span>
            <span class="mc-pill"><i class="fas fa-calendar-check" aria-hidden="true"></i> Avg present <strong>{{ $avgPct }}%</strong></span>
            <span class="mc-pill"><i class="fas fa-school" aria-hidden="true"></i> Classes <strong>{{ $classCount }}</strong></span>
        </div>
    </header>

    <div class="mc-toolbar">
        <div class="mc-search">
            <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" id="children-table-search" placeholder="Search child, ADM no, class, or email" aria-label="Search children">
        </div>
        <div class="mc-count">Showing <strong id="mc-shown">{{ $childCount }}</strong> of <strong>{{ $childCount }}</strong></div>
    </div>

    <div class="mc-box">
        <div class="table-responsive">
            <table class="mc-table" id="children-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Child</th>
                        <th>ADM No.</th>
                        <th>Class</th>
                        <th>Attendance</th>
                        <th>Mid / Final</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $s)
                        @php
                            $attendanceTotal = (int) ($attendanceCounts[$s->user_id] ?? 0);
                            $presentTotal = (int) ($presentCounts[$s->user_id] ?? 0);
                            $presentPct = $attendanceTotal > 0 ? round(($presentTotal / $attendanceTotal) * 100, 1) : 0;
                            $totals = $markTotals[$s->user_id] ?? null;
                        @endphp
                        <tr data-search="{{ strtolower(optional($s->user)->name.' '.$s->adm_no.' '.optional($s->my_class)->name.' '.optional($s->section)->name.' '.optional($s->user)->email) }}">
                            <td data-label="#">{{ $loop->iteration }}</td>
                            <td class="mc-cell-person">
                                <div class="mc-person">
                                    <img class="mc-photo" src="{{ Qs::getUserPhoto($s->user) }}" alt="Photo of {{ optional($s->user)->name }}">
                                    <div style="min-width: 0;">
                                        <p class="mc-name">{{ optional($s->user)->name }}</p>
                                        <div class="mc-email" title="{{ optional($s->user)->email }}">{{ optional($s->user)->email ?: '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="ADM No.">
                                <span class="mc-chip"><i class="fas fa-id-card" aria-hidden="true"></i> {{ $s->adm_no }}</span>
                            </td>
                            <td data-label="Class">
                                <span class="mc-chip"><i class="fas fa-chalkboard" aria-hidden="true"></i> {{ trim(optional($s->my_class)->name.' '.optional($s->section)->name) ?: '—' }}</span>
                            </td>
                            <td data-label="Attendance">
                                <div class="mc-attend">
                                    <div class="mc-attend-top">
                                        <span>{{ $attendanceTotal }} recorded</span>
                                        <strong>{{ $presentPct }}% present</strong>
                                    </div>
                                    <div class="mc-bar" role="progressbar" aria-valuenow="{{ $presentPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Present percentage">
                                        <span style="width: {{ $presentPct }}%;"></span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Mid / Final">
                                <div class="mc-marks">
                                    <div><span>Mid</span> <b>{{ number_format((float) ($totals->mid_total ?? 0), 2) }}</b></div>
                                    <div><span>Final</span> <b>{{ number_format((float) ($totals->final_total ?? 0), 2) }}</b></div>
                                </div>
                            </td>
                            <td class="mc-cell-actions" data-label="Actions">
                                <div class="mc-actions">
                                    <a href="{{ route('students.show', Qs::hash($s->id)) }}" class="mc-btn">
                                        <i class="fas fa-user" aria-hidden="true"></i> Profile
                                    </a>
                                    <!-- <a target="_blank" rel="noopener" href="{{ route('marks.year_selector', Qs::hash($s->user->id)) }}" class="mc-btn">
                                        <i class="fas fa-file-lines" aria-hidden="true"></i> Marksheet
                                    </a> -->
                                    <a href="{{ route('parent.attendance.show', $s->id) }}" class="mc-btn">
                                        <i class="fas fa-calendar-check" aria-hidden="true"></i> Attendance
                                    </a>
                                    <a href="{{ route('parent.academics.show', $s->id) }}" class="mc-btn">
                                        <i class="fas fa-book-open" aria-hidden="true"></i> Academics
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="mc-empty">
                                    <i class="fas fa-users" aria-hidden="true"></i>
                                    <h6>No children linked yet</h6>
                                    <p>Once a child is linked to your account, their details will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    @if($childCount > 0)
                        <tr id="mc-no-results" hidden>
                            <td colspan="7">
                                <div class="mc-empty">
                                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                                    <h6>No matching child</h6>
                                    <p>Try a different name, admission number, class or email.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var search = document.getElementById('children-table-search');
        var table = document.getElementById('children-table');
        var shown = document.getElementById('mc-shown');
        var noResults = document.getElementById('mc-no-results');
        if (!search || !table) return;

        var rows = [].slice.call(table.querySelectorAll('tbody tr[data-search]'));

        search.addEventListener('input', function () {
            var value = this.value.trim().toLowerCase();
            var count = 0;
            rows.forEach(function (row) {
                var text = row.getAttribute('data-search') || row.textContent.toLowerCase();
                var match = !value || text.indexOf(value) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) count++;
            });
            if (shown) shown.textContent = count;
            if (noResults) noResults.hidden = count !== 0 || rows.length === 0;
        });
    });
</script>
@endsection