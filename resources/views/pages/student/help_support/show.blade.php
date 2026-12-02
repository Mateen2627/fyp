@extends('layouts.master')
@section('page_title', 'Support Request')
@section('page_subtitle', 'Request #{{ $ticket->id }}')
@section('page_icon', 'fa-life-ring')
@section('content')
@php($steps = ['open' => 1, 'in_progress' => 2, 'resolved' => 3, 'closed' => 4])
@php($currentStep = $steps[$ticket->status] ?? 1)
<style>.hs-detail{border:1px solid #e5eaf1;border-radius:15px;background:#fff;box-shadow:0 3px 12px #0f172a08}.hs-step{flex:1;text-align:center;position:relative;color:#94a3b8;font-size:12px;font-weight:600}.hs-step:before{content:'';display:block;width:13px;height:13px;margin:0 auto 8px;border-radius:50%;background:#e2e8f0;position:relative;z-index:1}.hs-step:not(:last-child):after{content:'';position:absolute;left:50%;right:-50%;top:6px;height:2px;background:#e2e8f0}.hs-step.done{color:#4338ca}.hs-step.done:before,.hs-step.done:after{background:#6366f1}.hs-response{border-left:4px solid #10b981;background:#f0fdf4;border-radius:8px;padding:17px 18px;white-space:pre-wrap}</style>
<div class="row"><div class="col-lg-8"><div class="hs-detail p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3"><div><h5 class="font-weight-bold mb-1">{{ $ticket->subject }}</h5><div class="text-muted small">Submitted {{ $ticket->created_at->format('F j, Y · g:i A') }}</div></div><span class="badge badge-{{ $ticket->status === 'resolved' || $ticket->status === 'closed' ? 'success' : ($ticket->status === 'in_progress' ? 'primary' : 'warning') }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></div>
    <div class="d-flex my-4">@foreach(['open' => 'Submitted','in_progress' => 'Being reviewed','resolved' => 'Resolved'] as $key => $label)<div class="hs-step {{ $currentStep >= $steps[$key] ? 'done' : '' }}">{{ $label }}</div>@endforeach</div>
    <h6 class="font-weight-bold">Your issue</h6><p style="white-space:pre-wrap">{{ $ticket->message }}</p>
    <div class="small text-muted">Priority: <strong>{{ ucfirst($ticket->priority) }}</strong></div>
</div>
    @if($ticket->resolution)<div class="hs-detail p-4 mb-3"><h6 class="font-weight-bold text-success"><i class="fas fa-reply mr-1"></i> Staff response</h6><div class="hs-response">{{ $ticket->resolution }}</div>@if($ticket->updated_at)<div class="small text-muted mt-2">Updated {{ $ticket->updated_at->format('F j, Y · g:i A') }}</div>@endif</div>
    @else<div class="hs-detail p-4 mb-3"><h6 class="font-weight-bold mb-1">What happens next?</h6><p class="text-muted mb-0">Your teachers and department leadership have been notified. This page will show their response and status updates.</p></div>@endif
    <a href="{{ route('student.help-support.index') }}" class="btn btn-light"><i class="fas fa-arrow-left mr-1"></i> All requests</a>
</div><div class="col-lg-4"><div class="hs-detail p-4"><h6 class="font-weight-bold">Request details</h6><div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Request ID</span><strong>#{{ $ticket->id }}</strong></div><div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><strong>{{ ucfirst(str_replace('_',' ',$ticket->status)) }}</strong></div><div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Sent to</span><strong>{{ optional($ticket->selectedTeacher)->name ?: 'Department team' }}</strong></div><div class="d-flex justify-content-between py-2"><span class="text-muted">Last updated</span><strong>{{ $ticket->updated_at->format('M j, Y') }}</strong></div></div></div></div>
@endsection
