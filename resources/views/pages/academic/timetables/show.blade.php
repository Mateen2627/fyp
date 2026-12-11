@extends('layouts.master')
@section('page_title', 'Class Timetable')
@section('page_subtitle', $editable ? 'Schedule lessons and manage time slots' : 'Weekly lesson schedule')
@section('page_icon', 'fa-calendar-week')
@section('content')
<style>
    /* Scoped to .ct so these rules do not affect other pages */
    .ct { color: #1e293b; font-size: 14px; }
    .ct [hidden] { display: none !important; }

    /* Header */
    .ct-hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%); border-radius: 18px; padding: 20px 22px; color: #fff; box-shadow: 0 14px 30px -18px rgba(49, 46, 129, .7); margin-bottom: 18px; }
    .ct-hero-main { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .ct-hero-ico { width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, .16); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .ct-hero h5 { margin: 0 0 4px; font-size: 19px; font-weight: 700; color: #fff; }
    .ct-meta { display: flex; flex-wrap: wrap; gap: 6px; }
    .ct-meta span { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; background: rgba(255, 255, 255, .16); font-size: 12px; font-weight: 600; }
    .ct-meta i { font-size: 11px; opacity: .85; }
    .ct-pill-ro { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; background: rgba(255, 255, 255, .18); font-size: 12px; font-weight: 700; }

    /* Tabs */
    .ct-tabs { display: flex; gap: 6px; overflow-x: auto; padding: 6px; margin-bottom: 18px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; scrollbar-width: thin; }
    .ct-tab { flex: 0 0 auto; display: inline-flex; align-items: center; gap: 8px; border: 0; background: transparent; color: #475569; font-weight: 600; font-size: 13.5px; padding: 9px 14px; border-radius: 10px; cursor: pointer; white-space: nowrap; transition: background .2s, color .2s; }
    .ct-tab i { font-size: 13px; color: #6366f1; }
    .ct-tab:hover { background: #f1f5f9; color: #0f172a; }
    .ct-tab:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .ct-tab.is-active { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 14px -8px rgba(79, 70, 229, .7); }
    .ct-tab.is-active i { color: #fff; }
    .ct-count { display: inline-flex; min-width: 22px; justify-content: center; padding: 1px 7px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 11.5px; font-weight: 700; }
    .ct-tab.is-active .ct-count { background: rgba(255, 255, 255, .24); color: #fff; }

    /* Cards */
    .ct-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); overflow: hidden; margin-bottom: 18px; }
    .ct-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 20px; border-bottom: 1px solid #eef2f7; }
    .ct-card-head h6 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .ct-card-head small { color: #64748b; font-size: 12.5px; }
    .ct-card-body { padding: 18px 20px; }
    .ct-panel { animation: ctFade .25s ease; }
    @keyframes ctFade { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }

    /* Table */
    .ct-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .ct-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; padding: 12px 18px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .ct-table td { padding: 14px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
    .ct-table tbody tr { transition: background .15s ease; }
    .ct-table tbody tr:hover { background: #fafbff; }
    .ct-table tbody tr:last-child td { border-bottom: 0; }
    .ct-day { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .ct-time { display: inline-flex; align-items: center; gap: 7px; font-weight: 600; color: #0f172a; white-space: nowrap; }
    .ct-time i { color: #6366f1; font-size: 12px; }
    .ct-subject { font-weight: 700; color: #0f172a; }
    .ct-empty { text-align: center; padding: 44px 20px; color: #64748b; font-size: 13.5px; }
    .ct-empty i { display: block; font-size: 30px; color: #cbd5e1; margin-bottom: 10px; }

    /* Buttons */
    .ct .ct-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 38px; padding: 7px 14px; border-radius: 10px; font-weight: 600; font-size: 13px; border: 1px solid transparent; cursor: pointer; text-decoration: none; transition: background .2s, color .2s, transform .2s, box-shadow .2s; }
    .ct .ct-btn:hover { text-decoration: none; }
    .ct .ct-btn:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; }
    .ct .ct-btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 14px -8px rgba(79, 70, 229, .6); }
    .ct .ct-btn-primary:hover { color: #fff; transform: translateY(-1px); }
    .ct .ct-btn-danger { background: #fff; color: #b91c1c; border-color: #fecaca; }
    .ct .ct-btn-danger:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
    .ct .ct-btn-block { width: 100%; }

    /* Edit lesson (details) */
    .ct-actions { display: flex; flex-direction: column; gap: 8px; align-items: flex-start; }
    .ct-actions form { margin: 0; }
    .ct-edit { width: 100%; }
    .ct-edit summary { list-style: none; display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 9px; background: #eef2ff; color: #3730a3; font-size: 12.5px; font-weight: 600; cursor: pointer; }
    .ct-edit summary::-webkit-details-marker { display: none; }
    .ct-edit summary:hover { background: #e0e7ff; }
    .ct-edit[open] summary { background: #4f46e5; color: #fff; }
    .ct-edit-box { margin-top: 10px; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; }

    /* Forms */
    .ct label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .04em; }
    .ct .form-control { border-radius: 10px; border-color: #e2e8f0; min-height: 40px; font-size: 13.5px; }
    .ct .form-control:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129, 140, 248, .25); }
    .ct-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; align-items: end; }
    .ct-grid-3 .ct-btn { width: 100%; }
    .ct-section-title { display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 700; color: #0f172a; margin: 22px 0 10px; }
    .ct-section-title:first-child { margin-top: 0; }
    .ct-section-title i { color: #6366f1; }
    .ct-slot { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; margin-bottom: 12px; overflow: hidden; }
    .ct-slot summary { list-style: none; display: flex; align-items: center; gap: 10px; padding: 13px 16px; font-weight: 600; color: #0f172a; cursor: pointer; }
    .ct-slot summary::-webkit-details-marker { display: none; }
    .ct-slot summary::before { content: '\f017'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: #6366f1; font-size: 13px; }
    .ct-slot summary::after { content: '\f107'; font-family: 'Font Awesome 6 Free'; font-weight: 900; margin-left: auto; color: #94a3b8; transition: transform .2s; }
    .ct-slot[open] summary::after { transform: rotate(180deg); }
    .ct-slot[open] summary { background: #f8fafc; border-bottom: 1px solid #eef2f7; }
    .ct-slot-body { padding: 16px; }
    .ct-slot-foot { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .ct-slot-foot form { margin: 0; }
    .ct-hint { font-size: 12.5px; color: #64748b; margin-bottom: 14px; }

    /* Tablet */
    @media (max-width: 991.98px) {
        .ct-grid-3 { grid-template-columns: 1fr 1fr; }
    }
    /* Phone: rows become stacked cards */
    @media (max-width: 767.98px) {
        .ct-hero { padding: 16px; }
        .ct-table thead { display: none; }
        .ct-table, .ct-table tbody, .ct-table tr, .ct-table td { display: block; width: 100%; }
        .ct-table tr { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .ct-table tbody tr:last-child { border-bottom: 0; }
        .ct-table td { border: 0; padding: 3px 0; }
        .ct-table td.ct-cell-day { padding-bottom: 6px; }
        .ct-table td[data-label]::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-bottom: 2px; }
        .ct-table td.ct-cell-actions { padding-top: 10px; }
        .ct-table td.ct-cell-actions::before { display: none; }
    }
    @media (max-width: 575.98px) {
        .ct-grid-3 { grid-template-columns: 1fr; }
        .ct-edit-box { padding: 12px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .ct-panel { animation: none; }
        .ct .ct-btn, .ct-tab { transition: none; }
    }
</style>

<div class="ct">

    <header class="ct-hero">
        <div class="ct-hero-main">
            <div class="ct-hero-ico"><i class="fas fa-calendar-week" aria-hidden="true"></i></div>
            <div>
                <h5>{{ $record->name }}</h5>
                <div class="ct-meta">
                    <span><i class="fas fa-chalkboard" aria-hidden="true"></i> {{ optional($record->my_class)->name ?: '—' }}</span>
                    <span><i class="fas fa-layer-group" aria-hidden="true"></i> {{ optional($record->section)->name ?: 'All sections' }}</span>
                    <span><i class="fas fa-calendar" aria-hidden="true"></i> {{ $record->year }}</span>
                </div>
            </div>
        </div>
        @unless($editable)
            <span class="ct-pill-ro"><i class="fas fa-eye" aria-hidden="true"></i> Read only</span>
        @endunless
    </header>

    @if($editable)
        <div class="ct-tabs" role="tablist" aria-label="Timetable sections">
            <button type="button" class="ct-tab is-active" role="tab" id="ct-tab-schedule" data-tab="schedule" aria-selected="true" aria-controls="ct-panel-schedule">
                <i class="fas fa-table-list" aria-hidden="true"></i> Schedule <span class="ct-count">{{ $lessons->count() }}</span>
            </button>
            <button type="button" class="ct-tab" role="tab" id="ct-tab-add" data-tab="add" aria-selected="false" aria-controls="ct-panel-add" tabindex="-1">
                <i class="fas fa-plus" aria-hidden="true"></i> Add Lesson
            </button>
            <button type="button" class="ct-tab" role="tab" id="ct-tab-slots" data-tab="slots" aria-selected="false" aria-controls="ct-panel-slots" tabindex="-1">
                <i class="fas fa-clock" aria-hidden="true"></i> Time Slots <span class="ct-count">{{ $slots->count() }}</span>
            </button>
        </div>
    @endif

    {{-- Schedule --}}
    <section class="ct-panel" id="ct-panel-schedule" role="tabpanel" data-panel="schedule" aria-labelledby="ct-tab-schedule">
        <div class="ct-card">
            <div class="ct-card-head">
                <h6>Weekly Lessons</h6>
                <small>{{ $lessons->count() }} scheduled</small>
            </div>
            <div class="table-responsive">
                <table class="ct-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Subject</th>
                            @if($editable)<th>Actions</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lessons as $lesson)
                            <tr>
                                <td class="ct-cell-day" data-label="Day">
                                    <span class="ct-day"><i class="fas fa-calendar-day" aria-hidden="true"></i> {{ $lesson->day ?: $lesson->exam_date }}</span>
                                </td>
                                <td data-label="Time">
                                    <span class="ct-time"><i class="fas fa-clock" aria-hidden="true"></i> {{ optional($lesson->time_slot)->full ?: '—' }}</span>
                                </td>
                                <td data-label="Subject">
                                    <span class="ct-subject">{{ optional($lesson->subject)->name ?: '—' }}</span>
                                </td>
                                @if($editable)
                                    <td class="ct-cell-actions" data-label="Actions">
                                        <div class="ct-actions">
                                            <form method="post" action="{{ route('tt.delete', $lesson->id) }}" onsubmit="return confirm('Remove this lesson?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ct-btn ct-btn-danger">
                                                    <i class="fas fa-trash-can" aria-hidden="true"></i> Remove
                                                </button>
                                            </form>

                                            <details class="ct-edit">
                                                <summary><i class="fas fa-pen" aria-hidden="true"></i> Edit lesson</summary>
                                                <div class="ct-edit-box">
                                                    <form method="post" action="{{ route('tt.update', $lesson->id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="ttr_id" value="{{ $record->id }}">
                                                        <div class="form-group">
                                                            <label>Day</label>
                                                            <select name="day" class="form-control" required>
                                                                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                                                    <option {{ $lesson->day === $day ? 'selected' : '' }}>{{ $day }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Subject</label>
                                                            <select name="subject_id" class="form-control" required>
                                                                @foreach($courses as $course)
                                                                    <option value="{{ $course->subject_id }}" {{ $lesson->subject_id == $course->subject_id ? 'selected' : '' }}>{{ $course->title }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Time</label>
                                                            <select name="ts_id" class="form-control" required>
                                                                @foreach($slots as $slot)
                                                                    <option value="{{ $slot->id }}" {{ $lesson->ts_id == $slot->id ? 'selected' : '' }}>{{ $slot->full }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="ct-btn ct-btn-primary ct-btn-block">
                                                            <i class="fas fa-floppy-disk" aria-hidden="true"></i> Save Lesson
                                                        </button>
                                                    </form>
                                                </div>
                                            </details>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $editable ? 4 : 3 }}">
                                    <div class="ct-empty"><i class="fas fa-calendar-xmark" aria-hidden="true"></i>No lessons scheduled.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    @if($editable)
        {{-- Add lesson --}}
        <section class="ct-panel" id="ct-panel-add" role="tabpanel" data-panel="add" aria-labelledby="ct-tab-add" hidden>
            <div class="ct-card">
                <div class="ct-card-head">
                    <h6>Add Lesson</h6>
                    <small>Choose a day, an assigned subject and a time slot</small>
                </div>
                <div class="ct-card-body">
                    <form method="post" action="{{ route('tt.store') }}">
                        @csrf
                        <input type="hidden" name="ttr_id" value="{{ $record->id }}">
                        <div class="ct-grid-3">
                            <div class="form-group">
                                <label for="ct-add-day">Day</label>
                                <select id="ct-add-day" name="day" class="form-control" required>
                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                        <option>{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ct-add-subject">Subject</label>
                                <select id="ct-add-subject" name="subject_id" class="form-control" required>
                                    <option value="">Select assigned subject</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->subject_id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ct-add-slot">Time</label>
                                <select id="ct-add-slot" name="ts_id" class="form-control" required>
                                    <option value="">Select time slot</option>
                                    @foreach($slots as $slot)
                                        <option value="{{ $slot->id }}">{{ $slot->full }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="ct-btn ct-btn-primary">
                                <i class="fas fa-plus" aria-hidden="true"></i> Schedule Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- Time slots --}}
        <section class="ct-panel" id="ct-panel-slots" role="tabpanel" data-panel="slots" aria-labelledby="ct-tab-slots" hidden>
            <div class="ct-card">
                <div class="ct-card-head">
                    <h6>Time Slots</h6>
                    <small>{{ $slots->count() }} defined</small>
                </div>
                <div class="ct-card-body">
                    @foreach($slots as $slot)
                        <details class="ct-slot">
                            <summary>{{ $slot->full }}</summary>
                            <div class="ct-slot-body">
                                <form method="post" action="{{ route('ts.update', $slot->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="ttr_id" value="{{ $record->id }}">
                                    @include('pages.academic.timetables.slot-fields')
                                    <div class="ct-slot-foot">
                                        <button type="submit" class="ct-btn ct-btn-primary">
                                            <i class="fas fa-floppy-disk" aria-hidden="true"></i> Update Time Slot
                                        </button>
                                    </div>
                                </form>
                                <div class="ct-slot-foot">
                                    <form method="post" action="{{ route('ts.destroy', $slot->id) }}" onsubmit="return confirm('Delete this empty time slot?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ct-btn ct-btn-danger">
                                            <i class="fas fa-trash-can" aria-hidden="true"></i> Delete Empty Slot
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </details>
                    @endforeach

                    <div class="ct-section-title"><i class="fas fa-circle-plus" aria-hidden="true"></i> Add Time Slot</div>
                    <div class="ct-slot">
                        <div class="ct-slot-body">
                            <form method="post" action="{{ route('ts.store') }}">
                                @csrf
                                <input type="hidden" name="ttr_id" value="{{ $record->id }}">
                                @include('pages.academic.timetables.slot-fields', ['slot' => null])
                                <div class="ct-slot-foot">
                                    <button type="submit" class="ct-btn ct-btn-primary">
                                        <i class="fas fa-plus" aria-hidden="true"></i> Add Time Slot
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

</div>

@if($editable)
<script>
(function () {
    var root = document.querySelector('.ct');
    if (!root) return;
    var tabs = [].slice.call(root.querySelectorAll('[role="tab"][data-tab]'));
    var panels = [].slice.call(root.querySelectorAll('[role="tabpanel"][data-panel]'));
    if (!tabs.length) return;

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
            history.replaceState(null, '', '#ct-' + name);
        }
    }

    function fromHash() {
        var h = (location.hash || '').replace('#ct-', '');
        return names().indexOf(h) !== -1 ? h : 'schedule';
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
@endif
@endsection