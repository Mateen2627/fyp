<?php

namespace App\Notifications;

use App\Models\StudentHelpSupport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SupportTicketUpdatedNotification extends Notification
{
    use Queueable;
    private $ticket;
    public function __construct(StudentHelpSupport $ticket) { $this->ticket = $ticket; }
    public function via($notifiable) { return ['database']; }
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Your support request "'.$this->ticket->subject.'" is now '.str_replace('_', ' ', $this->ticket->status).'.',
            'url' => route('student.help-support.show', $this->ticket->id),
            'ticket_id' => $this->ticket->id,
        ];
    }
}
