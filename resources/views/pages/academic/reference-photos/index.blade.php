@extends('layouts.master')
@section('page_title', 'Student Reference Photos')
@section('page_subtitle', 'Official photos used to verify facial attendance in your departments')
@section('page_icon', 'fa-camera')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .rp so these rules do not affect other pages */
    .rp { color: #1e293b; font-size: 14px; }

    /* Cards */
    .rp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .rp-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .rp-head-main { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .rp-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .rp-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .rp-card-body { padding: 18px 22px; }
    .rp-card-foot { padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; display: flex; justify-content: flex-end; }
    .rp-card-foot .pagination { margin: 0; }
    .rp-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; background: #eef2ff; color: #4338ca; }

    /* Buttons */
    .rp .rp-btn { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 13.5px; border: 1px solid transparent; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s, border-color .2s; }
    .rp .rp-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .rp .rp-btn-primary:hover, .rp .rp-btn-primary:focus { background: #4338ca; border-color: #4338ca; color: #fff; }
    .rp .rp-btn-soft { background: #f1f5f9; border-color: #e2e8f0; color: #334155; }
    .rp .rp-btn-soft:hover { background: #e2e8f0; color: #0f172a; }
    .rp .rp-btn-sm { min-height: 36px; padding: 6px 14px; font-size: 13px; }

    /* Flash message */
    .rp-flash { display: flex; align-items: center; gap: 10px; padding: 12px 16px; margin-bottom: 16px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-weight: 600; }

    /* Search */
    .rp-search { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 16px; }
    .rp-search-field { position: relative; flex: 1 1 280px; max-width: 420px; }
    .rp-search-field i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
    .rp .rp-input { width: 100%; min-height: 42px; padding: 9px 12px 9px 38px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; color: #0f172a; box-shadow: none; }
    .rp .rp-input:focus { outline: 0; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .18); }
    .rp-select-field { flex: 0 1 280px; min-width: 200px; }
    .rp .rp-select { padding-left: 12px; cursor: pointer; }

    /* Table */
    .rp-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .rp-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .rp-table tbody tr:hover { background: #fafbff; }
    .rp-name { font-weight: 600; color: #0f172a; display: block; }
    .rp-sub { display: block; font-size: 12px; color: #94a3b8; margin-top: 2px; }
    .rp-dept { font-weight: 600; color: #334155; }
    .rp-section { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; }

    /* Status */
    .rp-status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .rp-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .rp-status.is-ready { background: #d1fae5; color: #047857; }
    .rp-status.is-missing { background: #fef3c7; color: #b45309; }
    .rp-view { display: inline-flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12.5px; font-weight: 600; color: #4f46e5; text-decoration: none; }
    .rp-view:hover { color: #3730a3; text-decoration: underline; }

    /* Upload */
    .rp-upload { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .rp-file { flex: 1 1 200px; min-width: 0; font-size: 12.5px; color: #475569; }
    .rp-file::file-selector-button { margin-right: 10px; padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; color: #334155; font-weight: 600; cursor: pointer; }
    .rp-file::file-selector-button:hover { background: #eef2ff; border-color: #a5b4fc; }
    .rp-hint { display: block; margin-top: 6px; font-size: 12px; color: #94a3b8; }

    .rp-empty { padding: 32px 16px; text-align: center; color: #64748b; }
    .rp-empty i { font-size: 28px; color: #cbd5e1; margin-bottom: 8px; display: block; }

    @media (max-width: 767.98px) {
        .rp-card-head, .rp-card-body { padding: 16px; }
        .rp-card-foot { padding: 12px 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .rp .rp-btn { transition: none; }
    }
</style>

<div class="rp">

    <div class="rp-card">
        <div class="rp-card-head">
            <div class="rp-head-main">
                <span class="rp-ico"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                <div>
                    <h5>Official photos</h5>
                    <p>Add or replace the official photo used to verify facial attendance. You can manage students in your departments only.</p>
                </div>
            </div>
            <a href="{{ route('academic.progress.index') }}" class="rp-btn rp-btn-soft"><i class="fas fa-chart-line" aria-hidden="true"></i> Department Progress</a>
        </div>

        <div class="rp-card-body">
            @if(session('flash_success'))
                <div class="rp-flash" role="status">
                    <i class="fas fa-circle-check" aria-hidden="true"></i>
                    <span>{{ session('flash_success') }}</span>
                </div>
            @endif

            <form method="GET" action="{{ route('academic.reference-photos.index') }}" class="rp-search">
                <div class="rp-search-field">
                    <label for="rp-search" class="sr-only">Search students</label>
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="rp-search" type="search" name="search" value="{{ request('search') }}" class="rp-input" placeholder="Student name or username">
                </div>
                <div class="rp-select-field">
                    <label for="rp-class" class="sr-only">Filter by class</label>
                    <select id="rp-class" name="class_id" class="rp-input rp-select">
                        <option value="">All classes</option>
                        @foreach(($classes ?? collect()) as $class)
                            <option value="{{ $class->id }}" {{ (string) request('class_id') === (string) $class->id ? 'selected' : '' }}>
                                {{ optional($class->class_type)->name }} / {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="rp-btn rp-btn-primary" type="submit"><i class="fas fa-filter" aria-hidden="true"></i> Filter</button>
                @if(request()->filled('search') || request()->filled('class_id'))
                    <a class="rp-btn rp-btn-soft" href="{{ route('academic.reference-photos.index') }}">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table rp-table mb-0">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Department / Semester</th>
                        <th>Section</th>
                        <th>Official Photo</th>
                        <th>Upload / Replace</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>
                            <span class="rp-name">{{ optional($record->user)->name }}</span>
                            <span class="rp-sub">{{ optional($record->user)->username }}</span>
                        </td>
                        <td>
                            <span class="rp-dept">{{ optional(optional($record->my_class)->class_type)->name }}</span>
                            <span class="rp-sub">{{ optional($record->my_class)->name }}</span>
                        </td>
                        <td>
                            @if(optional($record->section)->name)
                                <span class="rp-section">{{ $record->section->name }}</span>
                            @else
                                <span class="rp-sub">—</span>
                            @endif
                        </td>
                        <td>
                            @if(optional($record->user)->reference_photo_path)
                                <span class="rp-status is-ready">Ready</span><br>
                                <a href="{{ route('academic.reference-photos.show', $record->user_id) }}" target="_blank" rel="noopener" class="rp-view">
                                    View current photo <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                </a>
                            @else
                                <span class="rp-status is-missing">Missing</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('academic.reference-photos.update', $record->user_id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="rp-upload">
                                    <input type="file" name="reference_photo" class="rp-file" accept="image/jpeg,image/png" required aria-label="Reference photo for {{ optional($record->user)->name }}">
                                    <button type="submit" class="rp-btn rp-btn-primary rp-btn-sm">
                                        <i class="fas {{ optional($record->user)->reference_photo_path ? 'fa-arrows-rotate' : 'fa-cloud-arrow-up' }}" aria-hidden="true"></i>
                                        {{ optional($record->user)->reference_photo_path ? 'Replace' : 'Upload' }}
                                    </button>
                                </div>
                                <span class="rp-hint">JPG or PNG, up to 5 MB. Use a clear, front-facing photo.</span>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="rp-empty">
                                <i class="fas fa-user-slash" aria-hidden="true"></i>
                                No active students found in your departments.
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="rp-card-foot">{{ $records->links() }}</div>
    </div>

</div>
@endsection