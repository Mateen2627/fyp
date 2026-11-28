@extends('layouts.master')
@section('page_title', 'Timetables')
@section('page_subtitle', 'View class timetables and manage their lessons')
@section('page_icon', 'fa-calendar-days')
@section('content')
<style>
    /* Scoped to .tt so these rules do not affect other pages */
    .tt { color: #1e293b; font-size: 14px; }

    .tt .tt-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .tt .tt-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .tt .tt-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .tt .tt-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }

    .tt .tt-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .tt .tt-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .tt .tt-ico.is-emerald { background: #d1fae5; color: #047857; }

    .tt .tt-table { margin: 0; }
    .tt .tt-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .tt .tt-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .tt .tt-table tbody tr:hover { background: #fafbff; }
    .tt .tt-name { font-weight: 600; color: #0f172a; }

    .tt .tt-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .tt .tt-chip.is-sky { background: #e0f2fe; color: #0369a1; }
    .tt .tt-chip.is-emerald { background: #d1fae5; color: #047857; }
    .tt .tt-chip.is-violet { background: #ede9fe; color: #6d28d9; }
    .tt .tt-chip.is-muted { background: #f1f5f9; color: #475569; }

    .tt .tt-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; align-items: center; gap: 6px; }
    .tt .tt-actions .btn { border-radius: 8px; font-size: 12.5px; font-weight: 600; padding: 6px 11px; }
    .tt .tt-actions form { margin: 0; }

    .tt .tt-empty { text-align: center; padding: 36px 16px; color: #64748b; }
    .tt .tt-empty i { display: block; font-size: 28px; color: #a5b4fc; margin-bottom: 10px; }

    .tt .tt-create-body { padding: 20px 22px 6px; }
    .tt .tt-create-body .form-group { margin-bottom: 16px; }
    .tt .tt-create-body label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .tt .tt-create-body .form-control { min-height: 42px; height: auto; padding: 9px 12px; font-size: 14px; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: none; transition: border-color .15s ease, box-shadow .15s ease; }
    .tt .tt-create-body .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .18); }
    .tt .tt-card-foot { display: flex; justify-content: flex-end; padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; }
</style>

<div class="tt">

    {{-- Timetable list --}}
    <div class="tt-card">
        <div class="tt-card-head">
            <span class="tt-ico is-indigo"><i class="fas fa-calendar-days" aria-hidden="true"></i></span>
            <div>
                <h5>Timetables</h5>
                <p>Coordinators can manage, edit and delete timetables for their department.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table tt-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Semester</th>
                        <th>Section</th>
                        <th>Session</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td><span class="tt-name">{{ $record->name }}</span></td>
                            <td><span class="tt-chip is-sky">{{ optional($record->my_class)->name }}</span></td>
                            <td><span class="tt-chip {{ optional($record->section)->name ? 'is-emerald' : 'is-muted' }}">{{ optional($record->section)->name ?: 'All sections' }}</span></td>
                            <td><span class="tt-chip is-violet">{{ $record->year }}</span></td>
                            <td>
                                <div class="tt-actions">
                                    <a class="btn btn-sm btn-light" href="{{ route('ttr.show', $record->id) }}"><i class="fas fa-eye" aria-hidden="true"></i> View</a>
                                    @if(\App\Services\LmsAccess::departmentIds('coordinator')->contains(optional($record->my_class)->class_type_id))
                                        <a class="btn btn-sm btn-primary" href="{{ route('ttr.manage', $record->id) }}"><i class="fas fa-list-check" aria-hidden="true"></i> Manage Lessons</a>
                                        <a class="btn btn-sm btn-light" href="{{ route('ttr.edit', $record->id) }}"><i class="fas fa-pen-to-square" aria-hidden="true"></i> Edit Details</a>
                                        <form method="post" action="{{ route('ttr.destroy', $record->id) }}" onsubmit="return confirm('Delete this timetable and its lessons?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-can" aria-hidden="true"></i> Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="tt-empty">
                                    <i class="fas fa-calendar-xmark" aria-hidden="true"></i>
                                    No timetables available.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Create timetable --}}
    @if($classes->isNotEmpty())
        <div class="tt-card">
            <div class="tt-card-head">
                <span class="tt-ico is-emerald"><i class="fas fa-calendar-plus" aria-hidden="true"></i></span>
                <div>
                    <h5>Create Timetable</h5>
                    <p>Set up a new timetable, then add its lessons.</p>
                </div>
            </div>

            <form method="post" action="{{ route('ttr.store') }}">
                @csrf
                <div class="tt-create-body">
                    @include('pages.academic.timetables.fields', ['record' => null])
                </div>
                <div class="tt-card-foot">
                    <button class="btn btn-primary"><i class="fas fa-calendar-plus" aria-hidden="true"></i> Create Timetable</button>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection