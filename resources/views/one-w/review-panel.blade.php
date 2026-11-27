<div class="ow-shell">
    <div class="ow-toolbar">
        <h1>Request #{{ $submission->id }}</h1>
        <a class="ow-button" href="{{ $queue === 'clerk' ? route('one-w.review.index') : route('one-w.hdm.index') }}">Back to list</a>
    </div>
    <section class="ow-card">
        <div class="ow-card-head"><h2>One Window Request</h2><span class="ow-muted">Submitted {{ $submission->created_at->format('d M Y') }}</span></div>
        <div class="ow-card-body">
            <div class="ow-request-type">{{ $submission->type->name }}<span class="ow-urdu" dir="rtl" lang="ur">{{ $submission->type->name_ur }}</span></div>
            <dl class="ow-meta">
                <div><dt>Submitted by</dt><dd>{{ $submission->submittedBy?->name ?? '—' }}</dd></div>
                <div><dt>Request Remarks</dt><dd class="ow-remarks" dir="auto">{{ $submission->remarks ?: 'No remarks provided.' }}</dd></div>
            </dl>
        </div>
    </section>
    @include('one-w.application-summary')
    @include('one-w.clerk-review-form')
</div>
