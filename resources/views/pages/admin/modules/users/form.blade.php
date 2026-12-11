@php($student = $record ? $record->student_record : null)
<style>
    /* Scoped to .uf so these rules do not affect other pages */
    .uf { color: #1e293b; font-size: 14px; line-height: 1.55; }
    .uf [hidden] { display: none !important; }
    .uf fieldset { border: 0; margin: 0; padding: 0; min-width: 0; }

    /* Cards */
    .uf .uf-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -12px rgba(15, 23, 42, .08); padding: 22px 24px 8px; margin: 0 0 20px; min-width: 0; }
    .uf .uf-card-head { display: flex; align-items: center; gap: 14px; margin: 0 0 20px; padding-bottom: 16px; border-bottom: 1px solid #eef2f7; }
    .uf .uf-card-head h6 { margin: 0; font-size: 15.5px; font-weight: 700; color: #0f172a; letter-spacing: -.01em; }
    .uf .uf-card-head p { margin: 3px 0 0; font-size: 12.5px; color: #64748b; }
    .uf .uf-ico { width: 40px; height: 40px; flex: 0 0 40px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .uf .uf-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .uf .uf-ico.is-sky { background: #e0f2fe; color: #0369a1; }
    .uf .uf-ico.is-emerald { background: #d1fae5; color: #047857; }
    .uf .uf-ico.is-violet { background: #ede9fe; color: #6d28d9; }

    /* Sub-section inside a card (e.g. Parent details) */
    .uf .uf-sub { display: flex; align-items: center; gap: 10px; margin: 8px 0 14px; padding-top: 16px; border-top: 1px dashed #e2e8f0; font-size: 13px; font-weight: 700; color: #334155; }
    .uf .uf-sub i { color: #6366f1; }

    /* Labels and fields */
    .uf label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .uf .uf-req { color: #e11d48; margin-left: 2px; }
    .uf .form-group { margin-bottom: 18px; }
    .uf .form-control { min-height: 44px; height: auto; padding: 10px 14px; font-size: 14px; color: #0f172a; background: #fff; border: 1px solid #cbd5e1; border-radius: 11px; box-shadow: none; transition: border-color .15s ease, box-shadow .15s ease; }
    .uf .form-control::placeholder { color: #94a3b8; }
    .uf .form-control:hover { border-color: #94a3b8; }
    .uf .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, .14); outline: 0; }
    .uf .form-control:disabled { background: #f8fafc; color: #94a3b8; }
    .uf select.form-control[multiple] { padding: 6px; }
    .uf select.form-control[multiple] option { padding: 7px 10px; border-radius: 8px; }
    .uf select.form-control[multiple] option:checked { background: #eef2ff; color: #3730a3; }
    .uf .uf-help { display: block; margin-top: 7px; font-size: 12px; line-height: 1.55; color: #64748b; }

    /* Reference photo block */
    .uf .uf-photo { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 16px 22px; padding: 18px; margin-bottom: 22px; border: 1px solid #e0e7ff; border-radius: 14px; background: linear-gradient(135deg, #fafbff 0%, #f5f3ff 100%); }
    .uf .uf-photo-main { flex: 1 1 320px; min-width: 0; }
    .uf .uf-photo-main > label { display: block; color: #312e81; }
    .uf .form-control-file { display: block; width: 100%; margin-top: 8px; padding: 12px 14px; font-size: 13px; color: #334155; background: #fff; border: 1px dashed #a5b4fc; border-radius: 11px; cursor: pointer; }
    .uf .form-control-file:hover { border-color: #6366f1; }
    .uf .uf-photo-status { display: flex; flex-direction: column; align-items: flex-start; gap: 8px; font-size: 13px; }
    .uf .uf-photo-status a { font-weight: 600; color: #4338ca; text-decoration: none; }
    .uf .uf-photo-status a:hover { text-decoration: underline; }
    .uf .uf-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .uf .uf-pill.is-ok { background: #ecfdf5; color: #047857; }
    .uf .uf-pill.is-warn { background: #fffbeb; color: #b45309; }

    /* Responsibilities table */
    .uf .uf-table { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
    .uf .uf-table table { margin: 0; }
    .uf .uf-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 11px 14px; }
    .uf .uf-table td { padding: 11px 14px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .uf .uf-table tbody tr:hover td { background: #fafbff; }
    .uf .uf-table input[type="checkbox"] { width: 17px; height: 17px; accent-color: #4f46e5; cursor: pointer; }

    @media (max-width: 575.98px) {
        .uf .uf-card { padding: 18px 16px 6px; }
        .uf .uf-card-head { margin-bottom: 16px; }
        .uf .uf-photo { padding: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .uf .form-control { transition: none; }
    }
</style>

<div class="uf">

    {{-- Account details --}}
    <div class="uf-card">
        <div class="uf-card-head">
            <span class="uf-ico is-indigo"><i class="fas fa-id-card" aria-hidden="true"></i></span>
            <div>
                <h6>Account details</h6>
                <p>Name, sign-in username and account type.</p>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-6 form-group">
                <label for="user-name">Name <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="user-name" name="name" class="form-control" required maxlength="200" value="{{ old('name', optional($record)->name) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="user-login">Username <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="user-login" name="username" class="form-control" required maxlength="100" value="{{ old('username', optional($record)->username) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="user-email">Email (optional)</label>
                <input id="user-email" type="email" name="email" class="form-control" maxlength="100" value="{{ old('email', optional($record)->email) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="user-type">Account type <span class="uf-req" aria-hidden="true">*</span></label>
                <select id="user-type" name="user_type" class="form-control" required>
                    @foreach(Auth::user()->user_type === 'super_admin' ? ['student','teacher','admin','super_admin','accountant','librarian'] : ['student','teacher','admin','accountant','librarian'] as $type)
                        <option value="{{ $type }}" {{ old('user_type', optional($record)->user_type ?: 'student') === $type ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                <small class="uf-help">HOD and coordinator are department roles added to a teacher account. Staff keep their teacher access.</small>
            </div>
        </div>
    </div>

    {{-- Password --}}
    <div class="uf-card">
        <div class="uf-card-head">
            <span class="uf-ico is-violet"><i class="fas fa-lock" aria-hidden="true"></i></span>
            <div>
                <h6>Password</h6>
                <p>Used to sign in. Use at least 8 characters.</p>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-6 form-group">
                <label for="user-password">Password</label>
                <input id="user-password" name="password" type="password" class="form-control" minlength="2" autocomplete="new-password">
                <small class="uf-help">{{ $record ? 'Leave empty to retain the current password.' : 'Leave empty to use the demo password cj.' }}</small>
            </div>
            <div class="col-md-6 form-group">
                <label for="user-password-confirm">Confirm password</label>
                <input id="user-password-confirm" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            </div>
        </div>
    </div>

    {{-- Student placement (shown only for student accounts) --}}
    <fieldset id="student-fields" class="uf-card" aria-label="Student placement">
        <div class="uf-card-head">
            <span class="uf-ico is-sky"><i class="fas fa-user-graduate" aria-hidden="true"></i></span>
            <div>
                <h6>Student placement</h6>
                <p>Class, section and admission details.</p>
            </div>
        </div>

        <div class="uf-photo">
            <div class="uf-photo-main">
                <label for="reference-photo"><i class="fas fa-camera" aria-hidden="true"></i> Official reference photo for facial attendance</label>
                <input id="reference-photo" name="reference_photo" type="file" accept="image/jpeg,image/png" class="form-control-file">
                <small class="uf-help">Upload a clear, front-facing JPEG or PNG, up to 5 MB and 4096 by 4096 pixels. Only administrators can change this photo. Leave empty to keep the current reference.</small>
            </div>
            <div class="uf-photo-status">
                @if($record && $record->reference_photo_path)
                    <span class="uf-pill is-ok"><i class="fas fa-circle-check" aria-hidden="true"></i> Photo on file</span>
                    <a href="{{ route('admin.users.reference_photo', $record) }}" target="_blank" rel="noopener">View current official photo</a>
                @else
                    <span class="uf-pill is-warn"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i> No official photo yet</span>
                @endif
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-6 form-group">
                <label for="student-class">Semester <span class="uf-req" aria-hidden="true">*</span></label>
                <select id="student-class" name="my_class_id" class="form-control" data-required>
                    <option value="">Select semester</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('my_class_id', optional($student)->my_class_id) == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="student-section">Section <span class="uf-req" aria-hidden="true">*</span></label>
                <select id="student-section" name="section_id" class="form-control" data-required>
                    <option value="">Select section</option>
                    @foreach($classes as $class)
                        @foreach($class->section->where('active', 1) as $section)
                            <option data-class="{{ $class->id }}" value="{{ $section->id }}" {{ old('section_id', optional($student)->section_id) == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label for="student-adm">Admission number <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="student-adm" name="adm_no" class="form-control" maxlength="30" data-required value="{{ old('adm_no', optional($student)->adm_no) }}">
            </div>
            <div class="col-md-4 form-group">
                <label for="student-session">Session <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="student-session" name="session" class="form-control" placeholder="2023-2027" data-required value="{{ old('session', optional($student)->session ?: Qs::getCurrentSession()) }}">
            </div>
            <div class="col-md-4 form-group">
                <label for="student-year">Year admitted <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="student-year" name="year_admitted" type="number" min="2000" max="{{ date('Y') }}" class="form-control" data-required value="{{ old('year_admitted', optional($student)->year_admitted ?: 2023) }}">
            </div>
            <div class="col-12"><div class="uf-sub"><i class="fas fa-people-roof" aria-hidden="true"></i> Parent details</div></div>
            <div class="col-md-6 form-group">
                <label for="parent-name">Parent name <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="parent-name" name="parent_name" class="form-control" maxlength="200" data-required value="{{ old('parent_name', optional(optional($student)->my_parent)->name) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="parent-username">Parent username <span class="uf-req" aria-hidden="true">*</span></label>
                <input id="parent-username" name="parent_username" class="form-control" maxlength="100" data-required value="{{ old('parent_username', optional(optional($student)->my_parent)->username) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="parent-email">Parent email (optional)</label>
                <input id="parent-email" type="email" name="parent_email" class="form-control" maxlength="100" value="{{ old('parent_email', optional(optional($student)->my_parent)->email) }}">
            </div>
            <div class="col-md-6 form-group">
                <label for="parent-phone">Parent phone (optional)</label>
                <input id="parent-phone" name="parent_phone" class="form-control" maxlength="30" value="{{ old('parent_phone', optional(optional($student)->my_parent)->phone) }}">
                <small class="uf-help">A dedicated parent login is created with this student. Initial password: cj.</small>
            </div>
        </div>
    </fieldset>

    {{-- Teacher departments (shown only for teacher accounts) --}}
    <fieldset id="teacher-fields" class="uf-card" aria-label="Teacher departments">
        <div class="uf-card-head">
            <span class="uf-ico is-emerald"><i class="fas fa-chalkboard-user" aria-hidden="true"></i></span>
            <div>
                <h6>Teacher departments</h6>
                <p>Departments this teacher belongs to.</p>
            </div>
        </div>

        <div class="form-group">
            <label for="teacher-departments">Departments <span class="uf-req" aria-hidden="true">*</span></label>
            <select id="teacher-departments" name="department_ids[]" multiple class="form-control" size="7" data-required>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ in_array($department->id, old('department_ids', $record ? $record->departmentRoles->pluck('department_id')->all() : [])) ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
            </select>
            <small class="uf-help">Hold Ctrl (Windows) or Command (Mac) to choose multiple departments.</small>
        </div>
        <div class="form-group">
            <label>Additional responsibilities by department</label>
            <div class="table-responsive uf-table">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Department</th><th>HOD</th><th>Coordinator</th></tr></thead>
                    <tbody>
                    @foreach($departments as $department)
                        @php($membership = $record ? $record->departmentRoles->firstWhere('department_id', $department->id) : null)
                        <tr>
                            <td>{{ $department->name }}</td>
                            <td><input type="checkbox" name="department_roles[{{ $department->id }}][is_hod]" value="1" {{ old('department_roles.'.$department->id.'.is_hod', optional($membership)->is_hod) ? 'checked' : '' }} aria-label="HOD in {{ $department->name }}"></td>
                            <td><input type="checkbox" name="department_roles[{{ $department->id }}][is_coordinator]" value="1" {{ old('department_roles.'.$department->id.'.is_coordinator', optional($membership)->is_coordinator) ? 'checked' : '' }} aria-label="Coordinator in {{ $department->name }}"></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <small class="uf-help">Select a department above before assigning a leadership role. A teacher can hold both roles, or serve in more than one department.</small>
        </div>
    </fieldset>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('user-type');
    const classSelect = document.getElementById('student-class');
    const sectionSelect = document.getElementById('student-section');

    function update() {
        ['student', 'teacher'].forEach(function (role) {
            const fieldset = document.getElementById(role + '-fields');
            fieldset.hidden = type.value !== role;
            fieldset.disabled = fieldset.hidden;
            fieldset.querySelectorAll('[data-required]').forEach(function (input) {
                input.required = !fieldset.hidden;
            });
        });
    }

    function sections() {
        Array.from(sectionSelect.options).forEach(function (option) {
            option.disabled = !!option.value && option.dataset.class !== classSelect.value;
            option.hidden = option.disabled;
        });
        if (sectionSelect.selectedOptions[0] && sectionSelect.selectedOptions[0].disabled) {
            sectionSelect.value = '';
        }
    }

    type.addEventListener('change', update);
    classSelect.addEventListener('change', sections);
    update();
    sections();
});
</script>