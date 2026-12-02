@extends('layouts.master')
@section('page_title', 'Submit a Support Request')
@section('page_subtitle', 'Tell us what is happening so the right staff can help')
@section('page_icon', 'fa-life-ring')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
    <div class="mb-4"><h5 class="font-weight-bold">Describe your issue</h5><p class="text-muted mb-0">Your teachers and the HOD/coordinator for your department can review and respond to your request.</p></div>
    <form method="post" action="{{ route('student.help-support.store') }}">@csrf
        <div class="form-group"><label for="recipient-id">Send to</label><select id="recipient-id" name="recipient_id" class="form-control" required><option value="">Choose an eligible teacher or department leader</option>@foreach($eligibleRecipients as $recipient)<option value="{{ $recipient->id }}" {{ old('recipient_id') == $recipient->id ? 'selected' : '' }}>{{ $recipient->name }}{{ $recipient->isHod() ? ' — HOD' : ($recipient->isCoordinator() ? ' — Coordinator' : ' — Class teacher') }}</option>@endforeach</select><small class="form-text text-muted">Only teachers assigned to your class/section and your department’s HOD or coordinator are listed.</small></div>
        <div class="form-group"><label for="subject">Subject</label><input id="subject" name="subject" maxlength="200" required class="form-control" value="{{ old('subject') }}" placeholder="Briefly describe the issue"></div>
        <div class="form-group"><label for="message">What do you need help with?</label><textarea id="message" name="message" rows="7" required maxlength="10000" class="form-control" placeholder="Add enough detail for staff to understand and help">{{ old('message') }}</textarea><small class="form-text text-muted">Do not include passwords or other sensitive account information.</small></div>
        <div class="form-group"><label for="priority">Priority</label><select id="priority" name="priority" class="form-control" required><option value="low" {{ old('priority','medium') === 'low' ? 'selected' : '' }}>Low</option><option value="medium" {{ old('priority','medium') === 'medium' ? 'selected' : '' }}>Medium</option><option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option></select></div>
        <div class="d-flex justify-content-between"><a href="{{ route('student.help-support.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-primary"><i class="fas fa-paper-plane mr-1"></i> Submit request</button></div>
    </form>
</div></div></div></div>
@endsection
