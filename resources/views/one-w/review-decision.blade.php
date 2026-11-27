@if($submission->record_clerk_status && $submission->record_clerk_status !== 'pending')
<section class="ow-card">
    <div class="ow-card-head"><h2>Record Clerk Review</h2><span class="ow-status" data-status="{{ $submission->record_clerk_status }}">{{ ucfirst($submission->record_clerk_status) }}</span></div>
    <div class="ow-card-body">
        <dl class="ow-meta" style="margin-top:0;">
            <div><dt>Review date</dt><dd>{{ $submission->record_clerk_date?->format('d M Y') ?? '—' }}</dd></div>
            <div><dt>Reviewed by</dt><dd>{{ $submission->recordClerk?->name ?? '—' }}</dd></div>
        </dl>
        <p class="ow-remarks mt-3" dir="auto">{{ $submission->record_clerk_remarks }}</p>
    </div>
</section>
@endif
