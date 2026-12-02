<?php

namespace Database\Seeders;

use App\Models\StudentHelpSupport;
use App\Models\Assignment;
use App\Models\StudentRecord;
use App\Models\TeacherAssignment;
use App\Models\DepartmentStaff;
use App\Models\MyClass;
use App\Notifications\StudentSupportTicketNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsTableSeeder extends Seeder
{
    /** Backfill persistent notifications for existing support tickets; safe to rerun. */
    public function run()
    {
        // Seed inbox entries for work already assigned to the existing student roster.
        Assignment::with('my_class')->orderBy('id')->chunkById(100, function ($assignments) {
            foreach ($assignments as $assignment) {
                $students = StudentRecord::where('my_class_id', $assignment->my_class_id);
                if ($assignment->section_id) { $students->where('section_id', $assignment->section_id); }
                foreach ($students->pluck('user_id') as $studentId) {
                    $this->insertNotification(
                        'assignment|'.$assignment->id.'|'.$studentId,
                        $studentId,
                        'New assignment: '.$assignment->title,
                        route('student.assignments.show', $assignment->id),
                        $assignment->created_at
                    );
                }
            }
        });

        StudentHelpSupport::with('recipients')->orderBy('id')->chunkById(100, function ($tickets) {
            foreach ($tickets as $ticket) {
                $recipients = $ticket->recipients;
                if ($recipients->isEmpty() && $ticket->my_class_id) {
                    $class = MyClass::find($ticket->my_class_id);
                    $ids = TeacherAssignment::where('my_class_id', $ticket->my_class_id)->pluck('teacher_id');
                    if ($class) {
                        $ids = $ids->merge(DepartmentStaff::where('department_id', $class->class_type_id)
                            ->where(function ($query) { $query->where('is_hod', true)->orWhere('is_coordinator', true); })->pluck('user_id'));
                    }
                    $ticket->recipients()->sync($ids->unique());
                    $recipients = $ticket->recipients()->get();
                }
                foreach ($recipients as $recipient) {
                    $this->insertNotification(
                        StudentSupportTicketNotification::class.'|'.$ticket->id.'|'.$recipient->id,
                        $recipient->id,
                        'New student support request: '.$ticket->subject,
                        route('support-tickets.index'),
                        $ticket->created_at,
                        StudentSupportTicketNotification::class
                    );
                }
            }
        });
    }

    private function insertNotification($naturalKey, $userId, $message, $url, $createdAt, $type = 'App\\Notifications\\AssignmentNotification')
    {
        $key = sha1($naturalKey);
        $id = substr($key, 0, 8).'-'.substr($key, 8, 4).'-4'.substr($key, 13, 3).'-a'.substr($key, 17, 3).'-'.substr($key, 20, 12);
        if (DB::table('notifications')->where('id', $id)->exists()) { return; }
        DB::table('notifications')->insert([
            'id' => $id, 'type' => $type, 'notifiable_type' => 'App\\User', 'notifiable_id' => $userId,
            'data' => json_encode(['message' => $message, 'url' => $url]), 'read_at' => null,
            'created_at' => $createdAt, 'updated_at' => $createdAt,
        ]);
    }
}
