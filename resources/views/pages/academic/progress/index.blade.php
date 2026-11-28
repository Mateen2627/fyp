@extends('layouts.master')
@section('page_title', 'Department Progress')
@section('page_subtitle', 'Read-only class progress for your departments')
@section('page_icon', 'fa-chart-line')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .dp so these rules do not affect other pages */
    .dp { color: #1e293b; font-size: 14px; }

    /* Cards */
    .dp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .dp-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .dp-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .dp-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .dp-card-body { padding: 18px 22px; }
    .dp-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .dp-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .dp-ico.is-violet { background: #f3e8ff; color: #7e22ce; }

    /* Read-only note and actions */
    .dp-note { display: flex; align-items: center; gap: 10px; padding: 10px 14px; margin-bottom: 16px; border-radius: 10px; background: #f0f9ff; color: #075985; font-size: 13px; }
    .dp-actions { display: flex; flex-wrap: wrap; gap: 10px; }

    /* Buttons */
    .dp .dp-btn { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 13.5px; text-decoration: none; border: 1px solid transparent; white-space: nowrap; transition: background .2s, color .2s, border-color .2s; }
    .dp .dp-btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: #fff; box-shadow: 0 6px 16px rgba(79, 70, 229, .22); }
    .dp .dp-btn-primary:hover { color: #fff; opacity: .94; }
    .dp .dp-btn-soft { background: #f1f5f9; color: #334155; border-color: #e2e8f0; }
    .dp .dp-btn-soft:hover { background: #e2e8f0; color: #0f172a; }
    .dp .dp-btn-link { min-height: 34px; padding: 6px 12px; background: #eef2ff; color: #3730a3; }
    .dp .dp-btn-link:hover { background: #e0e7ff; color: #312e81; }
    .dp .dp-btn-link i { font-size: 11px; transition: transform .2s; }
    .dp .dp-btn-link:hover i { transform: translateX(3px); }

    /* Summary tiles, each with a coloured top line */
    .dp-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    .dp-tile { position: relative; overflow: hidden; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .dp-tile::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--tone, #cbd5e1); }
    .dp-tile.is-indigo { --tone: #6366f1; }
    .dp-tile.is-sky { --tone: #0ea5e9; }
    .dp-tile.is-emerald { --tone: #10b981; }
    .dp-tile-value { font-size: 26px; font-weight: 800; line-height: 1.1; color: #0f172a; }
    .dp-tile-label { display: block; margin-top: 6px; font-size: 12px; color: #64748b; }

    /* Table */
    .dp-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .dp-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .dp-table tbody tr:hover { background: #fafbff; }
    .dp-strong { font-weight: 600; color: #0f172a; }
    .dp-chip { display: inline-block; margin: 2px 4px 2px 0; padding: 3px 10px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 12px; font-weight: 600; }
    .dp-count { display: inline-flex; align-items: center; justify-content: center; min-width: 48px; padding: 5px 10px; border-radius: 999px; background: #ecfdf5; color: #047857; font-weight: 700; font-size: 13px; }
    .dp-muted { color: #94a3b8; font-size: 13px; }
    .dp-empty { padding: 32px 16px; text-align: center; color: #64748b; }
    .dp-empty i { font-size: 28px; color: #cbd5e1; margin-bottom: 8px; }
    .dp-empty p { margin: 0; }

    @media (max-width: 767.98px) {
        .dp-summary { grid-template-columns: 1fr; }
        .dp-card-head, .dp-card-body { padding: 16px; }
    }
</style>

@php
    $classList = collect($classes);
    $classCount = $classList->count();
    $sectionCount = $classList->sum(fn ($class) => $class->section->count());
    $studentCount = $classList->sum(fn ($class) => (int) $class->student_record_count);
@endphp

<div class="dp">

    {{-- Actions --}}
    <div class="dp-card">
        <div class="dp-card-head">
            <span class="dp-ico is-indigo"><i class="fas fa-building-columns" aria-hidden="true"></i></span>
            <div>
                <h5>Department Progress</h5>
                <p>View class attendance, assignments, quizzes, submissions, and marks.</p>
            </div>
        </div>
        <div class="dp-card-body">
            <div class="dp-note">
                <i class="fas fa-circle-info" aria-hidden="true"></i>
                <span>These department reports are read-only.</span>
            </div>
            <div class="dp-actions">
                @if(Auth::user()->isHod())
                    <a href="{{ route('hod.assign-teachers.index') }}" class="dp-btn dp-btn-primary"><i class="fas fa-user-tie" aria-hidden="true"></i> Manage Teaching Assignments</a>
                @endif
                @if(Auth::user()->isCoordinator())
                    <a href="{{ route('tt.index') }}" class="dp-btn dp-btn-primary"><i class="fas fa-calendar-days" aria-hidden="true"></i> Manage Timetables</a>
                    <a href="{{ route('academic.reference-photos.index') }}" class="dp-btn dp-btn-primary"><i class="fas fa-camera" aria-hidden="true"></i> Manage Student Reference Photos</a>
                @endif
                <a href="{{ route('teacher.dashboard') }}" class="dp-btn dp-btn-soft"><i class="fas fa-chalkboard-user" aria-hidden="true"></i> My Teaching Dashboard</a>
            </div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="dp-summary">
        <div class="dp-tile is-indigo">
            <div class="dp-tile-value">{{ $classCount }}</div>
            <span class="dp-tile-label">Classes</span>
        </div>
        <div class="dp-tile is-sky">
            <div class="dp-tile-value">{{ $sectionCount }}</div>
            <span class="dp-tile-label">Sections</span>
        </div>
        <div class="dp-tile is-emerald">
            <div class="dp-tile-value">{{ $studentCount }}</div>
            <span class="dp-tile-label">Students</span>
        </div>
    </div>

    {{-- Classes --}}
    <div class="dp-card">
        <div class="dp-card-head">
            <span class="dp-ico is-violet"><i class="fas fa-layer-group" aria-hidden="true"></i></span>
            <div>
                <h5>Classes in your departments</h5>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table dp-table mb-0">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Sections</th>
                        <th class="text-center">Students</th>
                        <th class="text-right">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td><span class="dp-strong">{{ optional($class->class_type)->name }}</span></td>
                            <td>{{ $class->name }}</td>
                            <td>
                                @forelse($class->section as $section)
                                    <span class="dp-chip">{{ $section->name }}</span>
                                @empty
                                    <span class="dp-muted">No sections</span>
                                @endforelse
                            </td>
                            <td class="text-center"><span class="dp-count">{{ $class->student_record_count }}</span></td>
                            <td class="text-right">
                                <a href="{{ route('academic.progress.show', $class) }}" class="dp-btn dp-btn-link">View Class Progress <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="dp-empty">
                                    <i class="fas fa-folder-open" aria-hidden="true"></i>
                                    <p>No classes in your departments.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection