<?php

namespace App\Notifications;

use App\Models\StudentHelpSupport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StudentSupportTicketNotification extends Notification
{
    use Queueable;

    private $ticket;
    public function __construct(StudentHelpSupport $ticket) { $this->ticket = $ticket; }
    public function via($notifiable) { return ['database']; }
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'New student support request: '.$this->ticket->subject,
            'ticket_id' => $this->ticket->id,
            'url' => route('support-tickets.index'),
        ];
    }
}
