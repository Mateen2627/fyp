@extends('layouts.master')
@section('page_title', 'Student Support Tickets')
@section('content')
<div class="card"><div class="card-header"><h5 class="mb-0">Student Support Tickets</h5></div>
<div class="card-body">
@forelse($tickets as $ticket)
<div class="card mb-3"><div class="card-body">
<div class="d-flex justify-content-between"><h6>{{ $ticket->subject }}</h6><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></div>
<p class="mb-1"><strong>Student:</strong> {{ optional($ticket->student)->name }} · <strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</p>
<p>{{ $ticket->message }}</p>
<form method="post" action="{{ route('support-tickets.update', $ticket) }}">@csrf @method('PUT')
<div class="form-row"><div class="col-md-3"><select name="status" class="form-control">@foreach(['open','in_progress','resolved','closed'] as $status)<option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div><div class="col-md-7"><input name="resolution" class="form-control" value="{{ $ticket->resolution }}" placeholder="Resolution or response"></div><div class="col-md-2"><button class="btn btn-primary">Update</button></div></div>
</form></div></div>
@empty<p class="text-muted">No student support tickets are assigned to you.</p>@endforelse
{{ $tickets->links() }}</div></div>
@endsection
