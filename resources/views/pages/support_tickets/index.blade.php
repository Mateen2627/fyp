@extends('layouts.master')
@section('page_title', 'Student Help & Support')
@section('page_subtitle', 'Review and respond to issues raised by your students')
@section('page_icon', 'fa-life-ring')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .sp so these rules do not affect other pages */
    .sp { color: #1e293b; font-size: 14px; }

    /* Intro banner */
    .sp-intro { display: flex; align-items: center; gap: 16px; padding: 20px 24px; margin-bottom: 20px; border-radius: 16px; border: 1px solid #e0e7ff; background: linear-gradient(120deg, #eef2ff 0%, #f8fafc 60%, #ecfeff 100%); }
    .sp-intro-ico { flex: 0 0 44px; width: 44px; height: 44px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; color: #fff; background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 8px 18px -8px rgba(79, 70, 229, .6); }
    .sp-intro h3 { margin: 0 0 3px; font-size: 17px; font-weight: 700; color: #0f172a; }
    .sp-intro p { margin: 0; font-size: 13px; color: #64748b; }

    /* Stat tiles with a coloured top line */
    .sp-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    .sp-stat { position: relative; overflow: hidden; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .sp-stat::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--tone, #cbd5e1); }
    .sp-stat.is-indigo { --tone: #6366f1; }
    .sp-stat.is-amber { --tone: #f59e0b; }
    .sp-stat.is-sky { --tone: #0ea5e9; }
    .sp-stat.is-emerald { --tone: #10b981; }
    .sp-stat-label { font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: .05em; }
    .sp-stat-value { margin-top: 6px; font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.1; }

    /* Filter bar */
    .sp-filter { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 18px; }
    .sp-filter label { margin: 0; font-size: 13px; font-weight: 600; color: #334155; }
    .sp-filter select { max-width: 220px; min-height: 42px; border-radius: 11px; border: 1px solid #cbd5e1; padding: 8px 12px; font-size: 14px; color: #0f172a; box-shadow: none; }
    .sp-filter select:focus { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, .14); outline: 0; }

    /* Ticket cards */
    .sp-ticket { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .12); padding: 22px 24px; margin-bottom: 16px; }
    .sp-ticket-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
    .sp-ticket h5 { margin: 0 0 6px; font-size: 16px; font-weight: 700; color: #0f172a; }
    .sp-meta { font-size: 12.5px; color: #64748b; }
    .sp-meta strong { color: #334155; font-weight: 600; }
    .sp-badges { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }
    .sp-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
    .sp-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .sp-pill.is-open { background: #fff7ed; color: #c2410c; }
    .sp-pill.is-progress { background: #eff6ff; color: #1d4ed8; }
    .sp-pill.is-resolved { background: #ecfdf5; color: #047857; }
    .sp-pill.is-closed { background: #f1f5f9; color: #475569; }
    .sp-pill.is-high { background: #fef2f2; color: #b91c1c; }
    .sp-pill.is-medium { background: #fefce8; color: #a16207; }
    .sp-pill.is-low { background: #f1f5f9; color: #475569; }

    .sp-message { margin: 16px 0; padding: 14px 16px; border-radius: 12px; background: #f8fafc; border: 1px solid #eef2f7; color: #334155; white-space: pre-wrap; }
    .sp-response-label { margin-bottom: 6px; font-size: 12px; font-weight: 700; color: #047857; text-transform: uppercase; letter-spacing: .04em; }
    .sp-response { padding: 13px 15px; border-left: 3px solid #10b981; background: #f0fdf4; border-radius: 10px; color: #14532d; white-space: pre-wrap; margin-bottom: 4px; }

    /* Update form */
    .sp-form { margin-top: 18px; padding-top: 18px; border-top: 1px solid #eef2f7; }
    .sp-form label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .sp-form .form-control { border: 1px solid #cbd5e1; border-radius: 11px; font-size: 14px; color: #0f172a; box-shadow: none; }
    .sp-form .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, .14); }
    .sp-form textarea { min-height: 90px; resize: vertical; }
    .sp-form .btn { min-height: 44px; border-radius: 11px; font-weight: 600; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: 0; }
    .sp-form .btn:hover { opacity: .93; }

    .sp-empty { text-align: center; padding: 48px 24px; }
    .sp-empty i { font-size: 30px; color: #cbd5e1; margin-bottom: 12px; }
    .sp-empty h5 { font-weight: 700; color: #0f172a; margin-bottom: 4px; }

    @media (max-width: 1199.98px) { .sp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) {
        .sp-stats { grid-template-columns: 1fr 1fr; gap: 10px; }
        .sp-stat { padding: 14px; }
        .sp-stat-value { font-size: 22px; }
        .sp-ticket { padding: 18px; }
        .sp-ticket-head { flex-direction: column; }
        .sp-badges { flex-direction: row; align-items: center; }
        .sp-filter select { max-width: 100%; width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sp-form .btn { transition: none; }
    }
</style>

@php
    $statusLabels = ['open' => 'New', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'];
    $statusPill = ['open' => 'is-open', 'in_progress' => 'is-progress', 'resolved' => 'is-resolved', 'closed' => 'is-closed'];
@endphp

<div class="sp">

    <div class="sp-intro">
        <span class="sp-intro-ico"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
        <div>
            <h3>Student support inbox</h3>
            <p>Requests tagged to you are listed here. Update the status and leave a response to keep the student informed.</p>
        </div>
    </div>

    <div class="sp-stats">
        <div class="sp-stat is-indigo">
            <div class="sp-stat-label">All assigned</div>
            <div class="sp-stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="sp-stat is-amber">
            <div class="sp-stat-label">New</div>
            <div class="sp-stat-value">{{ $stats['open'] }}</div>
        </div>
        <div class="sp-stat is-sky">
            <div class="sp-stat-label">In progress</div>
            <div class="sp-stat-value">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="sp-stat is-emerald">
            <div class="sp-stat-label">Resolved</div>
            <div class="sp-stat-value">{{ $stats['resolved'] }}</div>
        </div>
    </div>

    <form method="get" class="sp-filter">
        <label for="ticket-status">Filter by status</label>
        <select id="ticket-status" name="status" class="form-control" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach($statusLabels as $key => $label)
                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    @forelse($tickets as $ticket)
        <article class="sp-ticket">
            <div class="sp-ticket-head">
                <div>
                    <h5>{{ $ticket->subject }}</h5>
                    <div class="sp-meta">
                        From <strong>{{ optional($ticket->student)->name ?: 'Student' }}</strong>
                        &middot; {{ optional($ticket->myClass)->name ?: 'Class unavailable' }}
                        &middot; {{ $ticket->created_at->format('M j, Y g:i A') }}
                    </div>
                </div>
                <div class="sp-badges">
                    <span class="sp-pill {{ $statusPill[$ticket->status] ?? 'is-closed' }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
                    <span class="sp-pill is-{{ $ticket->priority }}">{{ $ticket->priority }} priority</span>
                </div>
            </div>

            <div class="sp-meta mt-2">Selected recipient: <strong>{{ optional($ticket->selectedTeacher)->name ?: 'Department team' }}</strong></div>

            <div class="sp-message">{{ $ticket->message }}</div>

            @if($ticket->resolution)
                <div class="mb-2">
                    <div class="sp-response-label">Latest response</div>
                    <div class="sp-response">{{ $ticket->resolution }}</div>
                </div>
            @endif

            <form method="post" action="{{ route('support-tickets.update', $ticket) }}" class="sp-form">
                @csrf
                @method('PUT')
                <div class="form-row align-items-end">
                    <div class="col-md-3 form-group">
                        <label for="status-{{ $ticket->id }}">Status</label>
                        <select id="status-{{ $ticket->id }}" name="status" class="form-control" required>
                            @foreach($statusLabels as $key => $label)
                                <option value="{{ $key }}" {{ $ticket->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7 form-group">
                        <label for="resolution-{{ $ticket->id }}">Response to student</label>
                        <textarea id="resolution-{{ $ticket->id }}" name="resolution" class="form-control" maxlength="5000" placeholder="Write an update or resolution…">{{ old('resolution', $ticket->resolution) }}</textarea>
                    </div>
                    <div class="col-md-2 form-group">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-paper-plane mr-1" aria-hidden="true"></i> Save update</button>
                    </div>
                </div>
            </form>
        </article>
    @empty
        <div class="sp-ticket sp-empty">
            <i class="fas fa-inbox" aria-hidden="true"></i>
            <h5>No tickets here</h5>
            <p class="text-muted mb-0">New requests assigned to you will appear here.</p>
        </div>
    @endforelse

    <div class="mt-3">{{ $tickets->links() }}</div>
</div>
@endsection