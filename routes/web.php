<?php

Auth::routes(['register' => false]);

//Route::get('/test', 'TestController@index')->name('test');
Route::get('/', 'HomeController@landing')->name('landing');
Route::get('/privacy-policy', 'HomeController@privacy_policy')->name('privacy_policy');
Route::get('/terms-of-use', 'HomeController@terms_of_use')->name('terms_of_use');



Route::get('/storage/{path}', function ($path) {
    // LMS work is served through authorized material/submission actions.
    abort_if(preg_match('#^(assignment_materials|quiz_materials|student_submissions|quiz_attempts|student_references)/#', $path), 403);
    abort_unless(\Illuminate\Support\Facades\Storage::disk('public')->exists($path), 404);

    return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($path));
})->where('path', '.*')->name('storage.public');

Route::group(['middleware' => 'auth'], function () {

    // Route::get('/', 'HomeController@dashboard')->name('home');
    Route::get('/home', 'HomeController@dashboard')->name('home');
    Route::get('/dashboard', 'HomeController@dashboard')->name('dashboard');
    Route::post('/notifications/read-all', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read_all');
    Route::get('/notifications/{notification}/open', function ($notification) {
        $item = Auth::user()->notifications()->findOrFail($notification);
        $item->markAsRead();
        $target = data_get($item->data, 'url', route('dashboard'));
        return redirect($target);
    })->name('notifications.open');
    Route::get('/support-tickets', 'SupportTicketController@index')->name('support-tickets.index');
    Route::put('/support-tickets/{ticket}', 'SupportTicketController@update')->name('support-tickets.update');

    Route::group(['prefix' => 'my_account'], function() {
        Route::get('/', 'MyAccountController@edit_profile')->name('my_account');
        Route::put('/', 'MyAccountController@update_profile')->name('my_account.update');
        Route::post('/photo', 'MyAccountController@update_photo')->name('my_account.photo');
        Route::put('/change_password', 'MyAccountController@change_pass')->name('my_account.change_pass');
    });


    /*************** Admin Module *****************/
    Route::group(['namespace' => 'Admin', 'prefix' => 'admin', 'middleware' => 'teamSA'], function () {
        Route::get('/dashboard', 'DashboardController@index')->name('admin.dashboard');
        Route::resource('users', 'ManageUserController', ['as' => 'admin'])->except(['show']);
        Route::get('users/{user}/reference-photo', 'ManageUserController@referencePhoto')->name('admin.users.reference_photo');
        Route::resource('courses', 'ManageCourseController', ['as' => 'admin'])->except(['show']);
        Route::resource('classes', 'ManageClassController', ['as' => 'admin']);
        Route::resource('reports', 'ReportController', ['as' => 'admin'])->except(['show']);
        Route::resource('system-settings', 'SystemSettingController', ['as' => 'admin', 'parameters' => ['system-settings' => 'system_setting']])->except(['show']);
    });

    Route::group(['namespace' => 'Admin', 'prefix' => 'hod', 'middleware' => 'departmentRole:hod'], function () {
        Route::resource('assign-teachers', 'AssignTeacherController', ['as' => 'hod', 'parameters' => ['assign-teachers' => 'assign_teacher']])->except(['show']);
    });

    Route::group(['namespace' => 'Academic', 'prefix' => 'academic', 'middleware' => 'departmentRole:leader'], function () {
        Route::get('progress', 'ProgressController@index')->name('academic.progress.index');
        Route::get('progress/classes/{class}', 'ProgressController@show')->name('academic.progress.show');
        Route::get('progress/{kind}/{activityId}', 'ProgressController@activity')->name('academic.progress.activity');
        Route::get('progress/{kind}/{activityId}/material', 'ProgressController@material')->name('academic.progress.material');
        Route::get('progress/{kind}/{activityId}/responses/{response}', 'ProgressController@responseFile')->name('academic.progress.response');
        Route::group(['middleware' => 'departmentRole:coordinator'], function () {
            Route::get('reference-photos', 'ReferencePhotoController@index')->name('academic.reference-photos.index');
            Route::put('reference-photos/{user}', 'ReferencePhotoController@update')->name('academic.reference-photos.update');
            Route::get('reference-photos/{user}', 'ReferencePhotoController@show')->name('academic.reference-photos.show');
        });
    });

    /*************** Support Team *****************/
    Route::group(['namespace' => 'SupportTeam', 'middleware' => 'legacyLms'], function(){

        /*************** Students *****************/
        Route::group(['prefix' => 'students'], function(){
            Route::get('reset_pass/{st_id}', 'StudentRecordController@reset_pass')->name('st.reset_pass');
            Route::get('graduated', 'StudentRecordController@graduated')->name('students.graduated');
            Route::put('not_graduated/{id}', 'StudentRecordController@not_graduated')->name('st.not_graduated');
            Route::get('list/{class_id}', 'StudentRecordController@listByClass')->name('students.list')->middleware('teamSAT');

            /* Promotions */
            Route::post('promote_selector', 'PromotionController@selector')->name('students.promote_selector');
            Route::get('promotion/manage', 'PromotionController@manage')->name('students.promotion_manage');
            Route::delete('promotion/reset/{pid}', 'PromotionController@reset')->name('students.promotion_reset');
            Route::delete('promotion/reset_all', 'PromotionController@reset_all')->name('students.promotion_reset_all');
            Route::get('promotion/{fc?}/{fs?}/{tc?}/{ts?}', 'PromotionController@promotion')->name('students.promotion');
            Route::post('promote/{fc}/{fs}/{tc}/{ts}', 'PromotionController@promote')->name('students.promote');

        });

        /*************** Users *****************/
        Route::group(['prefix' => 'users'], function(){
            Route::get('reset_pass/{id}', 'UserController@reset_pass')->name('users.reset_pass');
        });

        /*************** TimeTables *****************/
        Route::group(['prefix' => 'timetables'], function(){
            Route::get('/', 'TimeTableController@index')->name('tt.index');

            Route::group(['middleware' => 'departmentRole:coordinator'], function() {
                Route::post('/', 'TimeTableController@store')->name('tt.store');
                Route::put('/{tt}', 'TimeTableController@update')->name('tt.update');
                Route::delete('/{tt}', 'TimeTableController@delete')->name('tt.delete');
            });

            /*************** TimeTable Records *****************/
            Route::group(['prefix' => 'records'], function(){

                Route::group(['middleware' => 'departmentRole:coordinator'], function(){
                    Route::get('manage/{ttr}', 'TimeTableController@manage')->name('ttr.manage');
                    Route::post('/', 'TimeTableController@store_record')->name('ttr.store');
                    Route::get('edit/{ttr}', 'TimeTableController@edit_record')->name('ttr.edit');
                    Route::put('/{ttr}', 'TimeTableController@update_record')->name('ttr.update');
                });

                Route::get('show/{ttr}', 'TimeTableController@show_record')->name('ttr.show');
                Route::get('print/{ttr}', 'TimeTableController@print_record')->name('ttr.print');
                Route::delete('/{ttr}', 'TimeTableController@delete_record')->name('ttr.destroy');

            });

            /*************** Time Slots *****************/
            Route::group(['prefix' => 'time_slots', 'middleware' => 'departmentRole:coordinator'], function(){
                Route::post('/', 'TimeTableController@store_time_slot')->name('ts.store');
                Route::post('/use/{ttr}', 'TimeTableController@use_time_slot')->name('ts.use');
                Route::get('edit/{ts}', 'TimeTableController@edit_time_slot')->name('ts.edit');
                Route::delete('/{ts}', 'TimeTableController@delete_time_slot')->name('ts.destroy');
                Route::put('/{ts}', 'TimeTableController@update_time_slot')->name('ts.update');
            });

        });

        /*************** Payments *****************/
        Route::group(['prefix' => 'payments'], function(){

            Route::get('manage/{class_id?}', 'PaymentController@manage')->name('payments.manage');
            Route::get('invoice/{id}/{year?}', 'PaymentController@invoice')->name('payments.invoice');
            Route::get('receipts/{id}', 'PaymentController@receipts')->name('payments.receipts');
            Route::get('pdf_receipts/{id}', 'PaymentController@pdf_receipts')->name('payments.pdf_receipts');
            Route::post('select_year', 'PaymentController@select_year')->name('payments.select_year');
            Route::post('select_class', 'PaymentController@select_class')->name('payments.select_class');
            Route::delete('reset_record/{id}', 'PaymentController@reset_record')->name('payments.reset_record');
            Route::post('pay_now/{id}', 'PaymentController@pay_now')->name('payments.pay_now');
        });

        /*************** Pins *****************/
        Route::group(['prefix' => 'pins'], function(){
            Route::get('create', 'PinController@create')->name('pins.create');
            Route::get('/', 'PinController@index')->name('pins.index');
            Route::post('/', 'PinController@store')->name('pins.store');
            Route::get('enter/{id}', 'PinController@enter_pin')->name('pins.enter');
            Route::post('verify/{id}', 'PinController@verify')->name('pins.verify');
            Route::delete('/', 'PinController@destroy')->name('pins.destroy');
        });

        /*************** Marks *****************/
        Route::group(['prefix' => 'marks'], function(){

           // FOR teamSA
            Route::group(['middleware' => 'teamSA'], function(){
                Route::get('batch_fix', 'MarkController@batch_fix')->name('marks.batch_fix');
                Route::put('batch_update', 'MarkController@batch_update')->name('marks.batch_update');
                Route::get('tabulation/{exam?}/{class?}/{sec_id?}', 'MarkController@tabulation')->name('marks.tabulation');
                Route::post('tabulation', 'MarkController@tabulation_select')->name('marks.tabulation_select');
                Route::get('tabulation/print/{exam}/{class}/{sec_id}', 'MarkController@print_tabulation')->name('marks.print_tabulation');
            });

            // FOR teamSAT
            Route::group(['middleware' => 'teamSAT'], function(){
                Route::get('/', 'MarkController@index')->name('marks.index');
                Route::get('manage/{exam}/{class}/{section}/{subject}', 'MarkController@manage')->name('marks.manage');
                Route::put('update/{exam}/{class}/{section}/{subject}', 'MarkController@update')->name('marks.update');
                Route::put('comment_update/{exr_id}', 'MarkController@comment_update')->name('marks.comment_update');
                Route::put('skills_update/{skill}/{exr_id}', 'MarkController@skills_update')->name('marks.skills_update');
                Route::post('selector', 'MarkController@selector')->name('marks.selector');
                Route::get('bulk/{class?}/{section?}', 'MarkController@bulk')->name('marks.bulk');
                Route::post('bulk', 'MarkController@bulk_select')->name('marks.bulk_select');
            });

            Route::get('select_year/{id}', 'MarkController@year_selector')->name('marks.year_selector');
            Route::post('select_year/{id}', 'MarkController@year_selected')->name('marks.year_select');
            Route::get('show/{id}/{year}', 'MarkController@show')->name('marks.show');
            Route::get('print/{id}/{exam_id}/{year}', 'MarkController@print_view')->name('marks.print');

        });

        Route::resource('students', 'StudentRecordController');
        Route::resource('users', 'UserController');
        Route::resource('classes', 'MyClassController');
        Route::resource('sections', 'SectionController');
        Route::resource('subjects', 'SubjectController');
        Route::resource('grades', 'GradeController');
        Route::resource('exams', 'ExamController');
        Route::resource('dorms', 'DormController');
        Route::resource('payments', 'PaymentController');


        Route::group(['middleware' => 'teacher'], function() {
            Route::resource('courses', 'CourseController');
            Route::resource('assignments', 'AssignmentController');
            Route::resource('quizzes', 'QuizController');
            Route::resource('attendance', 'AttendanceController');
            Route::resource('student_reports', 'StudentReportController');
            Route::resource('announcements', 'AnnouncementController');
        });

    });



    /*************** Student Modules *****************/
    Route::group(['namespace' => 'Student', 'prefix' => 'student', 'middleware' => 'student'], function () {
        Route::get('/dashboard', 'DashboardController@index')->name('student.dashboard');

        Route::resource('courses', 'CourseController', ['as' => 'student'])->only(['index']);

        Route::get('assignments/{assignment}/view', 'AssignmentController@viewMaterial')->name('student.assignments.view');
        Route::get('assignments/{assignment}/submission/view', 'AssignmentController@viewSubmission')->name('student.assignments.submission.view');
        Route::post('assignments/{assignment}/submit', 'AssignmentController@submit')->name('student.assignments.submit');
        Route::resource('assignments', 'AssignmentController', ['as' => 'student'])->only(['index', 'show']);

        Route::get('quizzes/{quiz}/view', 'QuizController@viewMaterial')->name('student.quizzes.view');
        Route::get('quizzes/{quiz}/attempt/view', 'QuizController@viewAttempt')->name('student.quizzes.attempt.view');
        Route::post('quizzes/{quiz}/submit', 'QuizController@submit')->name('student.quizzes.submit');
        Route::resource('quizzes', 'QuizController', ['as' => 'student'])->only(['index', 'show']);

        Route::post('attendance/check-in', 'AttendanceController@checkIn')->name('student.attendance.check_in');
        Route::resource('attendance', 'AttendanceController', ['as' => 'student'])->only(['index']);
        Route::get('subject-marks', 'SubjectMarkController@index')->name('student.subject_marks.index');
        Route::resource('reports', 'ReportController', ['as' => 'student']);
        Route::resource('extra-details', 'ExtraDetailController', ['as' => 'student', 'parameters' => ['extra-details' => 'extra_detail']]);
        Route::resource('help-support', 'HelpSupportController', ['as' => 'student', 'parameters' => ['help-support' => 'help_support']]);
    });



    /*************** Teacher Modules *****************/
    Route::group(['namespace' => 'Teacher', 'prefix' => 'teacher', 'middleware' => 'teacher'], function () {
        Route::get('/dashboard', 'DashboardController@index')->name('teacher.dashboard');
        Route::get('/courses', 'CourseController@index')->name('teacher.courses.index');
        Route::get('/classes', 'ClassController@index')->name('teacher.classes.index');

        Route::get('/assignments/{assignment}/view', 'AssignmentController@viewMaterial')->name('teacher.assignments.view');
        Route::get('/assignments/{assignment}/download', 'AssignmentController@downloadMaterial')->name('teacher.assignments.download');
        Route::post('/assignments/{assignment}/submissions/{submission}/mark', 'AssignmentController@mark')->name('teacher.assignments.mark');
        Route::get('/assignments/{assignment}/submissions/{submission}/view', 'AssignmentController@viewSubmission')->name('teacher.assignments.submissions.view');
        Route::get('/assignments/{assignment}/submissions/{submission}/download', 'AssignmentController@downloadSubmission')->name('teacher.assignments.submissions.download');
        Route::resource('/assignments', 'AssignmentController', ['as' => 'teacher'])->only(['index', 'create', 'store', 'show', 'edit', 'update']);

        Route::get('/quizzes/{quiz}/view', 'QuizController@viewMaterial')->name('teacher.quizzes.view');
        Route::get('/quizzes/{quiz}/download', 'QuizController@downloadMaterial')->name('teacher.quizzes.download');
        Route::post('/quizzes/{quiz}/attempts/{attempt}/mark', 'QuizController@mark')->name('teacher.quizzes.mark');
        Route::get('/quizzes/{quiz}/attempts/{attempt}/view', 'QuizController@viewAttempt')->name('teacher.quizzes.attempts.view');
        Route::get('/quizzes/{quiz}/attempts/{attempt}/download', 'QuizController@downloadAttempt')->name('teacher.quizzes.attempts.download');
        Route::resource('/quizzes', 'QuizController', ['as' => 'teacher'])->only(['index', 'create', 'store', 'show', 'edit', 'update']);

        Route::get('/attendance', 'AttendanceController@index')->name('teacher.attendance.index');
        Route::post('/attendance', 'AttendanceController@store')->name('teacher.attendance.store');
        Route::post('/attendance/student', 'AttendanceController@storeSingle')->name('teacher.attendance.store_single');
        Route::post('/attendance/facial', 'AttendanceController@storeFacial')->name('teacher.attendance.store_facial');

        Route::get('/subject-marks', 'SubjectMarkController@index')->name('teacher.subject_marks.index');
        Route::post('/subject-marks', 'SubjectMarkController@store')->name('teacher.subject_marks.store');
    });

    /************************ AJAX ****************************/
    Route::group(['prefix' => 'ajax'], function() {
        Route::get('get_lga/{state_id}', 'AjaxController@get_lga')->name('get_lga');
        Route::get('get_lgas/{state_id?}', 'AjaxController@get_lga')->name('get_lgas');
        // Backward-compatible alias for older views/scripts that still call `route('get_lgas')`.
        Route::get('get_lga/{state_id}', 'AjaxController@get_lga')->name('get_lgas');
        Route::get('get_class_sections/{class_id}', 'AjaxController@get_class_sections')->name('get_class_sections');
        Route::get('get_class_subjects/{class_id}', 'AjaxController@get_class_subjects')->name('get_class_subjects');
    });

});

/************************ SUPER ADMIN ****************************/
Route::group(['namespace' => 'SuperAdmin','middleware' => 'super_admin', 'prefix' => 'super_admin'], function(){

    Route::get('/settings', 'SettingController@index')->name('settings');
    Route::put('/settings', 'SettingController@update')->name('settings.update');

});

/************************ PARENT ****************************/
Route::group(['namespace' => 'MyParent','middleware' => 'my_parent',], function(){

    Route::get('/my_children', 'MyController@children')->name('my_children');
    Route::get('/parent/attendance', 'MyController@attendanceIndex')->name('parent.attendance.index');
    Route::get('/children/{student}/attendance', 'MyController@attendance')->name('parent.attendance.show');
    Route::get('/parent/academics', 'MyController@academicsIndex')->name('parent.academics.index');
    Route::get('/children/{student}/academics', 'MyController@academics')->name('parent.academics.show');

});

use App\Http\Controllers\AttendanceFaceController;

Route::middleware(['auth', 'student', 'throttle:10,1'])->group(function () {
    Route::post('/attendance/mark-face', [AttendanceFaceController::class, 'markAttendance'])
        ->name('attendance.mark-face');
});
