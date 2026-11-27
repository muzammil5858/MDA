<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar">
        <div><h1>Request #{{ $submission->id }}</h1><span class="ow-muted">Submitted {{ $submission->created_at->format('d M Y') }}</span></div>
        <div class="ow-actions"><a class="ow-button" href="{{ route('one-w.requests') }}">Back</a><a class="ow-button ow-button--primary" href="{{ route('one-w.track', $submission) }}">Track request</a></div>
    </div>
    @include('one-w.application-summary')
    @include('one-w.property-summary', ['summary' => $submission->property_snapshot])
    <div class="ow-detail-grid">
        <div>
            @include('one-w.review-decision')
            @include('one-w.owners', ['owners' => $submission->current_owners_snapshot ?? []])
            <section class="ow-card">
                <div class="ow-card-head"><h2>Request Remarks</h2></div>
                <div class="ow-card-body"><p class="ow-remarks">{{ $submission->remarks ?: 'No remarks provided.' }}</p></div>
            </section>
        </div>
        <aside>
            <section class="ow-card">
                <div class="ow-card-head"><h2>Request information</h2><span class="ow-status" data-status="{{ strtolower($submission->status) }}">{{ $submission->status }}</span></div>
                <div class="ow-card-body">
                    <div class="ow-request-type">{{ $submission->type->name }}<span class="ow-urdu" lang="ur" dir="rtl">{{ $submission->type->name_ur }}</span></div>
                    <dl class="ow-meta">
                        <div><dt>Current stage</dt><dd>{{ $submission->current_stage }}</dd></div>
                        <div><dt>Submitted by</dt><dd>{{ auth()->user()->name }}</dd></div>
                        <div><dt>Submission date</dt><dd>{{ $submission->created_at->format('d M Y') }}</dd></div>
                        <div><dt>Last updated</dt><dd>{{ $submission->updated_at->format('d M Y · h:i A') }}</dd></div>
                    </dl>
                </div>
            </section>
        </aside>
    </div>
</div>
</x-app-layout>
