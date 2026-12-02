<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssignmentCreatedNotification extends Notification
{
    use Queueable;
    private $assignment;
    public function __construct(Assignment $assignment) { $this->assignment = $assignment; }
    public function via($notifiable) { return ['database']; }
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'New assignment: '.$this->assignment->title,
            'url' => route('student.assignments.show', $this->assignment->id),
            'assignment_id' => $this->assignment->id,
        ];
    }
}
