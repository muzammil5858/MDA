<x-app-layout>
<div class="ow-shell">
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    <section class="ow-card">
        <table class="ow-table">
            <thead><tr><th>Request</th><th>Property</th><th>Plot</th><th>Request type</th><th>Status</th><th>Submitted</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($requests as $submission)
                    <tr>
                        <td data-label="Request"><strong>#{{ $submission->id }}</strong></td>
                        <td data-label="Property"><strong>{{ $submission->property_snapshot['sector'] ?? '—' }}</strong><span class="ow-cell-muted">Block {{ $submission->property_snapshot['block'] ?? '—' }} · Sub-block {{ $submission->property_snapshot['sub_block'] ?? '—' }}</span></td>
                        <td data-label="Plot"><strong>{{ $submission->property_snapshot['plot_no'] ?? '—' }}</strong></td>
                        <td data-label="Request type" class="ow-cell-type">{{ $submission->type->name }}<span class="ow-type-urdu" lang="ur" dir="rtl">{{ $submission->type->name_ur }}</span></td>
                        <td data-label="Status"><span class="ow-status" data-status="{{ strtolower($submission->status) }}">{{ $submission->status }}</span></td>
                        <td data-label="Submitted">{{ $submission->created_at->format('d M Y') }}</td>
                        <td data-label="Action" class="ow-cell-actions"><div class="ow-actions"><a class="ow-button" href="{{ route('one-w.show', $submission) }}">Detail</a><a class="ow-button ow-button--primary" href="{{ route('one-w.track', $submission) }}">Track</a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="ow-empty">No submitted requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div class="ow-pagination">{{ $requests->links() }}</div>
</div>
</x-app-layout>
