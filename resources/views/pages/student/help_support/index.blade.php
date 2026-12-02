@extends('layouts.master')
@section('page_title', 'Help & Support')
@section('page_subtitle', 'Track your requests and read updates from your teachers')
@section('page_icon', 'fa-life-ring')
@section('content')
<style>
.hs-wrap{--hs-ink:#172033;--hs-muted:#64748b;--hs-line:#e6ebf2;color:var(--hs-ink)}.hs-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:22px 24px;background:linear-gradient(120deg,#eef2ff,#f8fafc 65%,#ecfeff);border:1px solid #e0e7ff;border-radius:16px;margin-bottom:20px}.hs-hero h3{font-size:19px;font-weight:750;margin:0 0 5px}.hs-hero p{color:var(--hs-muted);margin:0}.hs-card{border:1px solid var(--hs-line);border-radius:14px;background:#fff;box-shadow:0 3px 12px #0f172a08}.hs-stat{padding:17px 19px}.hs-stat small{display:block;color:var(--hs-muted);font-weight:600}.hs-stat strong{font-size:24px}.hs-ticket{padding:18px 20px;margin-bottom:12px}.hs-ticket:hover{border-color:#c7d2fe;box-shadow:0 8px 24px #4338ca0d}.hs-badge{display:inline-flex;padding:5px 10px;border-radius:99px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em}.hs-open{background:#fff7ed;color:#c2410c}.hs-progress{background:#eff6ff;color:#1d4ed8}.hs-resolved{background:#ecfdf5;color:#047857}.hs-closed{background:#f1f5f9;color:#475569}.hs-meta{font-size:12px;color:var(--hs-muted)}
</style>
<div class="hs-wrap">
    <div class="hs-hero"><div><h3>How can we help?</h3><p>Submit an issue and follow its progress here. Your teachers and department leadership will receive it.</p></div><a href="{{ route('student.help-support.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New request</a></div>
    <div class="row mb-4">
        <div class="col-md-4 mb-2"><div class="hs-card hs-stat"><small>Total requests</small><strong>{{ $stats['total'] }}</strong></div></div>
        <div class="col-md-4 mb-2"><div class="hs-card hs-stat"><small>Awaiting resolution</small><strong>{{ $stats['open'] }}</strong></div></div>
        <div class="col-md-4 mb-2"><div class="hs-card hs-stat"><small>Resolved or closed</small><strong>{{ $stats['resolved'] }}</strong></div></div>
    </div>
    <div class="d-flex align-items-center justify-content-between mb-3"><h5 class="mb-0">Your requests</h5><span class="hs-meta">Updates also appear in the notification bell</span></div>
    @if($records->count())
        @foreach($records as $ticket)
            @php($statusClass = $ticket->status === 'open' ? 'hs-open' : ($ticket->status === 'in_progress' ? 'hs-progress' : ($ticket->status === 'resolved' ? 'hs-resolved' : 'hs-closed')))
            <a href="{{ route('student.help-support.show', $ticket->id) }}" class="hs-card hs-ticket d-block text-reset text-decoration-none">
                <div class="d-flex justify-content-between align-items-start"><div><h6 class="font-weight-bold mb-1">{{ $ticket->subject }}</h6><p class="text-muted mb-2">{{ \Illuminate\Support\Str::limit($ticket->message, 140) }}</p></div><span class="hs-badge {{ $statusClass }}">{{ str_replace('_', ' ', $ticket->status) }}</span></div>
                <div class="hs-meta">{{ $ticket->created_at->format('M j, Y g:i A') }} · {{ ucfirst($ticket->priority) }} priority @if($ticket->resolution) · Response available @endif</div>
            </a>
        @endforeach
    @else
        <div class="hs-card text-center p-5"><span class="d-inline-flex rounded-circle bg-light p-3 mb-3 text-primary"><i class="fas fa-comment-dots fa-lg"></i></span><h6>No requests yet</h6><p class="text-muted">When you submit an issue, you can track its status and responses here.</p><a href="{{ route('student.help-support.create') }}" class="btn btn-outline-primary">Submit your first request</a></div>
    @endif
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
