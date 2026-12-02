<?php

namespace App\Http\Controllers;

use App\Models\StudentHelpSupport;
use App\Models\StudentRecord;
use App\Notifications\SupportTicketUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_unless($user->user_type === 'teacher' || in_array($user->user_type, ['admin', 'super_admin'], true), 403);
        $base = StudentHelpSupport::whereHas('recipients', function ($query) use ($user) { $query->where('users.id', $user->id); });
        $stats = [
            'open' => (clone $base)->where('status', 'open')->count(),
            'in_progress' => (clone $base)->where('status', 'in_progress')->count(),
            'resolved' => (clone $base)->where('status', 'resolved')->count(),
            'total' => (clone $base)->count(),
        ];
        $query = (clone $base)->with(['student', 'recipients', 'selectedTeacher', 'myClass']);
        if (in_array(request('status'), ['open', 'in_progress', 'resolved', 'closed'], true)) {
            $query->where('status', request('status'));
        }
        $tickets = $query->latest()->paginate(20)->withQueryString();
        return view('pages.support_tickets.index', compact('tickets', 'stats'));
    }

    public function update(Request $request, StudentHelpSupport $ticket)
    {
        $user = Auth::user();
        abort_unless($user->user_type === 'teacher' || in_array($user->user_type, ['admin', 'super_admin'], true), 403);
        abort_unless(in_array((int) $user->id, $ticket->recipients()->pluck('users.id')->all(), true) || in_array($user->user_type, ['admin', 'super_admin'], true), 403);
        $data = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
            'resolution' => 'nullable|string|max:5000',
        ]);
        $ticket->update($data + ['resolved_by' => $data['status'] === 'resolved' ? $user->id : null]);
        $student = $ticket->student;
        if ($student) {
            $student->notify(new SupportTicketUpdatedNotification($ticket));
            $studentRecord = StudentRecord::where('user_id', $student->id)->first();
            if ($studentRecord && $studentRecord->my_parent) {
                $studentRecord->my_parent->notify(new SupportTicketUpdatedNotification($ticket));
            }
        }
        return back()->with('flash_success', 'Support ticket updated.');
    }
}
