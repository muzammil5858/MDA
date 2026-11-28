<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar">
        <div><h1>Submitted Request #{{ $submission->id }}</h1><span class="ow-muted">Submitted {{ $submission->created_at->format('d M Y') }} by {{ $submission->submittedBy?->name ?? '—' }}</span></div>
        <a class="ow-button" href="{{ ($queue ?? '') === 'clerk' ? route('one-w.review.index') : route('one-w.hdm.index') }}">Back to Requests</a>
    </div>
    <section class="ow-card">
        <div class="ow-card-body"><div class="ow-request-type">{{ $submission->type?->name }}@unless(auth()->user()->hasRole('town_planner'))<span class="ow-urdu" lang="ur" dir="rtl">{{ $submission->type?->name_ur }}</span>@endunless</div></div>
    </section>
    @if(empty($submission->form_data) && empty($submission->current_owners_snapshot))
        <div class="alert alert-warning" role="alert">This request has no saved application or owner details. The applicant must complete and update the request before it can be reviewed.</div>
    @endif
    @include('one-w.property-summary', ['summary' => $submission->property_snapshot ?? []])
    @if($submission->form_data)
        @include('one-w.application-summary')
    @else
        @include('one-w.owners', ['owners' => $submission->current_owners_snapshot ?? []])
    @endif
    <section class="ow-card">
        <div class="ow-card-head"><h2>Request Remarks</h2></div>
        <div class="ow-card-body"><p class="ow-remarks" dir="auto">{{ $submission->remarks ?: 'No remarks provided.' }}</p></div>
    </section>
    @if(($queue ?? '') === 'clerk')
        @include('one-w.clerk-review-form')
    @else
        @include('one-w.review-decision')
    @endif
</div>
</x-app-layout>
