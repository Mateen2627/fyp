@extends('layouts.master')
@section('page_title', 'Department Teaching Assignments')
@section('page_subtitle', 'Assign subjects to teachers within your departments')
@section('page_icon', 'fa-user-tie')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .dta so these rules do not affect other pages */
    .dta { color: #1e293b; font-size: 14px; }

    /* Cards */
    .dta-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .dta-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .dta-head-main { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .dta-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .dta-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .dta-card-foot { padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; display: flex; justify-content: flex-end; }
    .dta-card-foot .pagination { margin: 0; }
    .dta-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; background: #eef2ff; color: #4338ca; }

    /* Buttons */
    .dta .dta-btn { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 13.5px; border: 1px solid transparent; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s, border-color .2s; cursor: pointer; }
    .dta .dta-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .dta .dta-btn-primary:hover, .dta .dta-btn-primary:focus { background: #4338ca; border-color: #4338ca; color: #fff; }
    .dta .dta-btn-soft { background: #f1f5f9; border-color: #e2e8f0; color: #334155; }
    .dta .dta-btn-soft:hover { background: #e2e8f0; color: #0f172a; }
    .dta .dta-btn-danger { background: #fff; border-color: #fecdd3; color: #be123c; }
    .dta .dta-btn-danger:hover { background: #fff1f2; border-color: #fda4af; color: #9f1239; }
    .dta .dta-btn-sm { min-height: 34px; padding: 6px 12px; font-size: 13px; }

    /* Table */
    .dta-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .dta-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .dta-table tbody tr:hover { background: #fafbff; }
    .dta-subject { font-weight: 600; color: #0f172a; }
    .dta-teacher { display: inline-flex; align-items: center; gap: 8px; }
    .dta-teacher-ico { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #eef2ff; color: #4338ca; font-size: 12px; }
    .dta-chip { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 12px; font-weight: 600; }
    .dta-chip.is-all { background: #ecfdf5; color: #047857; }
    .dta-muted { color: #94a3b8; font-size: 13px; }
    .dta-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
    .dta-actions form { margin: 0; }

    /* Intro */
    .dta-intro { padding: 16px 22px; font-size: 13px; color: #64748b; background: #fafbfc; border-bottom: 1px solid #eef2f7; }

    .dta-empty { padding: 32px 16px; text-align: center; color: #64748b; }
    .dta-empty i { font-size: 28px; color: #cbd5e1; margin-bottom: 8px; display: block; }

    @media (max-width: 767.98px) {
        .dta-card-head { padding: 16px; }
        .dta-card-foot { padding: 12px 16px; }
        .dta-actions { justify-content: flex-start; }
    }
    @media (prefers-reduced-motion: reduce) {
        .dta .dta-btn { transition: none; }
    }
</style>

<div class="dta">

    <div class="dta-card">
        <div class="dta-card-head">
            <div class="dta-head-main">
                <span class="dta-ico"><i class="fas fa-user-tie" aria-hidden="true"></i></span>
                <div>
                    <h5>Department Teaching Assignments</h5>
                    <p>Assign subjects to teachers within your departments.</p>
                </div>
            </div>
            <a class="dta-btn dta-btn-primary" href="{{ route('hod.assign-teachers.create') }}"><i class="fas fa-user-plus" aria-hidden="true"></i> Assign Teacher</a>
        </div>
        <div class="dta-intro">Choose a section or all sections of a semester for each subject.</div>

        <div class="table-responsive">
            <table class="table dta-table mb-0">
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Section</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($records as $row)
                    <tr>
                        <td>{{ optional($row->my_class)->name }}</td>
                        <td>
                            @if(optional($row->section)->name)
                                <span class="dta-chip">{{ $row->section->name }}</span>
                            @else
                                <span class="dta-chip is-all">All sections</span>
                            @endif
                        </td>
                        <td><span class="dta-subject">{{ optional($row->course)->title }}</span></td>
                        <td>
                            @if(optional($row->teacher)->name)
                                <span class="dta-teacher">
                                    <span class="dta-teacher-ico"><i class="fas fa-user" aria-hidden="true"></i></span>
                                    {{ $row->teacher->name }}
                                </span>
                            @else
                                <span class="dta-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="dta-actions">
                                <a href="{{ route('hod.assign-teachers.edit', $row) }}" class="dta-btn dta-btn-soft dta-btn-sm"><i class="fas fa-pen" aria-hidden="true"></i> Edit</a>
                                <form method="post" action="{{ route('hod.assign-teachers.destroy', $row) }}" onsubmit="return confirm('Revoke this teaching assignment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dta-btn dta-btn-danger dta-btn-sm"><i class="fas fa-user-minus" aria-hidden="true"></i> Revoke</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="dta-empty">
                                <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                                No teaching assignments yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="dta-card-foot">{{ $records->links() }}</div>
    </div>

</div>
@endsection