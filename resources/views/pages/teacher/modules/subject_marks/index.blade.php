@extends('layouts.master')
@section('page_title', 'Subject Mid & Final Marks')
@section('page_subtitle', 'Enter mid and final marks for each student in your subject')
@section('page_icon', 'fa-clipboard-check')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .tm so these rules do not affect other pages */
    .tm { color: #1e293b; font-size: 14px; }
    .tm label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .tm .form-control { min-height: 42px; height: auto; padding: 9px 12px; font-size: 14px; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: none; }
    .tm .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .18); }

    /* Cards */
    .tm .tm-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .tm .tm-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .tm .tm-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .tm .tm-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .tm .tm-card-head-main { flex: 1; min-width: 0; }
    .tm .tm-card-body { padding: 20px 22px; }
    .tm .tm-card-foot { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; }
    .tm .tm-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .tm .tm-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .tm .tm-ico.is-violet { background: #f3e8ff; color: #7e22ce; }
    .tm .tm-badge { font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 999px; background: #eef2ff; color: #3730a3; white-space: nowrap; }

    /* Filter */
    .tm .tm-filter { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 14px; }
    .tm .tm-field { flex: 1 1 200px; min-width: 0; margin: 0; }
    .tm .tm-field-subject { flex: 2 1 280px; }
    .tm .tm-field-action { flex: 0 0 auto; }

    /* Buttons */
    .tm .tm-btn { min-height: 42px; padding: 9px 20px; border-radius: 10px; font-weight: 600; color: #fff; border: 1px solid transparent; white-space: nowrap; }
    .tm .tm-btn:hover, .tm .tm-btn:focus { color: #fff; opacity: .94; }
    .tm .tm-btn-filter { background: #4f46e5; border-color: #4f46e5; }
    .tm .tm-btn-mid { background: #2563eb; border-color: #2563eb; }
    .tm .tm-btn-final { background: #059669; border-color: #059669; }

    /* Table */
    .tm .tm-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .tm .tm-table td { padding: 12px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .tm .tm-table tbody tr:hover { background: #fafbff; }

    .tm .tm-student { display: flex; align-items: center; gap: 12px; min-width: 200px; }
    .tm .tm-student img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; }
    .tm .tm-student-name { font-weight: 600; color: #0f172a; }

    .tm .tm-mark { max-width: 120px; margin: 0 auto; text-align: center; font-weight: 600; }
    .tm .tm-total { display: inline-flex; align-items: center; justify-content: center; min-width: 72px; padding: 6px 12px; border-radius: 999px; background: #ecfdf5; color: #047857; font-size: 13px; font-weight: 700; }
    .tm .tm-empty { padding: 32px 16px; text-align: center; color: #64748b; }

    @media (max-width: 575.98px) {
        .tm .tm-card-head, .tm .tm-card-body { padding: 16px; }
        .tm .tm-card-foot { padding: 12px 16px; }
        .tm .tm-field-action { flex: 1 1 100%; }
        .tm .tm-field-action .btn { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .tm .tm-btn { transition: none; }
    }
</style>

<div class="tm">

    {{-- Select subject --}}
    <div class="tm-card">
        <div class="tm-card-head">
            <span class="tm-ico is-indigo"><i class="fas fa-list-check" aria-hidden="true"></i></span>
            <div>
                <h5>Select subject</h5>
                <p>Choose one of your assigned subjects and section</p>
            </div>
        </div>
        <div class="tm-card-body">
            <form method="get" action="{{ route('teacher.subject_marks.index') }}" class="tm-filter">
                <div class="tm-field tm-field-subject">
                    <label for="tm-subject">Subject</label>
                    <select id="tm-subject" name="subject_id" class="form-control" required>
                        @forelse($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ optional($selectedSubject)->id === $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }} - {{ optional($subject->my_class)->name }}
                            </option>
                        @empty
                            <option value="">No subjects assigned</option>
                        @endforelse
                    </select>
                </div>
                <div class="tm-field">
                    <label for="tm-section">Section</label>
                    <select id="tm-section" name="section_id" class="form-control">
                        <option value="">All Sections</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ (int) $selectedSectionId === (int) $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tm-field">
                    <label for="tm-year">Academic Year</label>
                    <input id="tm-year" type="text" name="academic_year" value="{{ $academicYear }}" class="form-control" required>
                </div>
                <div class="tm-field tm-field-action">
                    <button type="submit" class="btn tm-btn tm-btn-filter"><i class="fas fa-filter" aria-hidden="true"></i> Load Students</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Marks entry --}}
    @if($selectedSubject)
        <div class="tm-card">
            <div class="tm-card-head">
                <span class="tm-ico is-violet"><i class="fas fa-pen-to-square" aria-hidden="true"></i></span>
                <div class="tm-card-head-main">
                    <h5>{{ $selectedSubject->name }} Marks</h5>
                    <p>Class: {{ optional($selectedSubject->my_class)->name }} | Year: {{ $academicYear }}</p>
                </div>
                <span class="tm-badge">Mid + Final = Total</span>
            </div>

            <form method="post" action="{{ route('teacher.subject_marks.store') }}" id="tm-marks-form">
                @csrf
                <input type="hidden" name="subject_id" value="{{ $selectedSubject->id }}">
                <input type="hidden" name="section_id" value="{{ $selectedSectionId }}">
                <input type="hidden" name="academic_year" value="{{ $academicYear }}">

                <div class="table-responsive">
                    <table class="table tm-table mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>ADM No</th>
                                <th>Class/Section</th>
                                <th class="text-center">Mid (100)</th>
                                <th class="text-center">Final (100)</th>
                                <th class="text-center">Total</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php($mark = $marks->get($student->user_id))
                                <tr>
                                    <td>
                                        <div class="tm-student">
                                            <img src="{{ Qs::getUserPhoto($student->user) }}" alt="{{ optional($student->user)->name }}" onerror="this.src='{{ Qs::getDefaultUserImage() }}'">
                                            <span class="tm-student-name">{{ optional($student->user)->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $student->adm_no }}</td>
                                    <td>{{ optional($student->my_class)->name }} {{ optional($student->section)->name }}</td>
                                    <td class="text-center"><input type="number" step="0.01" min="0" max="100" name="mid_marks[{{ $student->user_id }}]" value="{{ optional($mark)->mid_marks }}" class="form-control tm-mark"></td>
                                    <td class="text-center"><input type="number" step="0.01" min="0" max="100" name="final_marks[{{ $student->user_id }}]" value="{{ optional($mark)->final_marks }}" class="form-control tm-mark"></td>
                                    <td class="text-center"><span class="tm-total">{{ number_format((float) optional($mark)->total_marks, 2) }}</span></td>
                                    <td><input type="text" name="remarks[{{ $student->user_id }}]" value="{{ optional($mark)->remarks }}" class="form-control" placeholder="Optional teacher remarks"></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7"><div class="tm-empty">No students found for this subject/class selection.</div></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students->count())
                    <div class="tm-card-foot">
                        <button type="submit" name="save_type" value="mid" class="btn tm-btn tm-btn-mid"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Save Mid Marks</button>
                        <button type="submit" name="save_type" value="final" class="btn tm-btn tm-btn-final"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Save Final Marks</button>
                    </div>
                @endif
            </form>
        </div>
    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Live total = mid + final for each row
        document.querySelectorAll('.tm-mark').forEach(function (input) {
            input.addEventListener('input', function () {
                const row = this.closest('tr');
                const values = Array.from(row.querySelectorAll('.tm-mark')).map(function (field) {
                    return parseFloat(field.value) || 0;
                });
                row.querySelector('.tm-total').textContent = (values[0] + values[1]).toFixed(2);
            });
        });

        // Enter moves to the same column in the next row instead of submitting,
        // so pressing Enter never saves by accident
        const form = document.getElementById('tm-marks-form');
        if (form) {
            form.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter' || e.target.tagName !== 'INPUT') return;
                e.preventDefault();

                const cell = e.target.closest('td');
                const row = e.target.closest('tr');
                const nextRow = row ? row.nextElementSibling : null;
                if (!cell || !nextRow) return;

                const index = Array.prototype.indexOf.call(row.children, cell);
                const nextCell = nextRow.children[index];
                const next = nextCell ? nextCell.querySelector('input') : null;
                if (next) next.focus();
            });
        }
    });
</script>
@endsection