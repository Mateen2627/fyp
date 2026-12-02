<?php

namespace App\Http\Controllers\Student;

use App\Models\StudentHelpSupport;
use App\Models\StudentRecord;
use App\Models\TeacherAssignment;
use App\Models\DepartmentStaff;
use App\Models\Section;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class HelpSupportController extends BaseStudentCrudController
{
    protected $modelClass = StudentHelpSupport::class;
    protected $viewTitle = 'Help & Support';
    protected $routeBase = 'student.help-support';
    protected $formFields = ['subject', 'message', 'priority'];

    protected function rules(): array
    {
        return [
            'subject' => 'required|string|max:200',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ];
    }

    public function index()
    {
        $records = StudentHelpSupport::where('user_id', Auth::id())->latest()->paginate(20);
        $all = StudentHelpSupport::where('user_id', Auth::id())->get();
        $stats = [
            'total' => $all->count(),
            'open' => $all->whereIn('status', ['open', 'in_progress'])->count(),
            'resolved' => $all->whereIn('status', ['resolved', 'closed'])->count(),
        ];
        return view('pages.student.help_support.index', compact('records', 'stats'));
    }

    public function create()
    {
        $record = StudentRecord::where('user_id', Auth::id())->latest()->firstOrFail();
        $eligibleRecipients = $this->eligibleRecipients($record);
        return view('pages.student.help_support.create', compact('eligibleRecipients'));
    }

    public function show($id)
    {
        $ticket = StudentHelpSupport::where('user_id', Auth::id())->findOrFail($id);
        return view('pages.student.help_support.show', compact('ticket'));
    }

    public function store(Request $request)
    {
        $record = StudentRecord::where('user_id', Auth::id())->latest()->firstOrFail();
        $eligibleRecipients = $this->eligibleRecipients($record);
        $data = $request->validate($this->rules() + [
            'recipient_id' => ['required', 'integer', Rule::in($eligibleRecipients->keys()->all())],
        ]);
        $class = $record->my_class;
        $leaderIds = $class ? DepartmentStaff::where('department_id', $class->class_type_id)
            ->where(function ($query) { $query->where('is_hod', true)->orWhere('is_coordinator', true); })
            ->pluck('user_id') : collect();

        $data['user_id'] = Auth::id();
        $data['my_class_id'] = $record->my_class_id;
        $data['supervisor_id'] = $data['recipient_id'];
        $data['status'] = 'open';
        unset($data['recipient_id']);

        $ticket = StudentHelpSupport::create($data);
        $ticket->recipients()->sync(collect([$ticket->supervisor_id])->merge($leaderIds)->unique()->values());
        foreach ($ticket->recipients as $recipient) {
            $recipient->notify(new \App\Notifications\StudentSupportTicketNotification($ticket));
        }

        return redirect()->route('student.help-support.show', $ticket->id)->with('flash_success', 'Your request was sent to the selected teacher and department leadership.');
    }

    private function eligibleRecipients(StudentRecord $record)
    {
        $teacherIds = TeacherAssignment::where('my_class_id', $record->my_class_id)
            ->where(function ($query) use ($record) {
                $query->whereNull('section_id')->orWhere('section_id', $record->section_id);
            })->pluck('teacher_id');
        $sectionTeacherId = Section::whereKey($record->section_id)->value('teacher_id');
        $class = $record->my_class;
        $leaderIds = $class ? DepartmentStaff::where('department_id', $class->class_type_id)
            ->where(function ($query) { $query->where('is_hod', true)->orWhere('is_coordinator', true); })
            ->pluck('user_id') : collect();

        return User::where('user_type', 'teacher')->whereIn('id', $teacherIds->merge([$sectionTeacherId])->merge($leaderIds)->filter()->unique())
            ->orderBy('name')->get()->keyBy('id');
    }
}
