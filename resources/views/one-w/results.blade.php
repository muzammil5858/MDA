<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>Matching Properties</h1><a class="ow-button" href="{{ route('one-w.search') }}">New Search</a></div>
    <section class="ow-card">
        <table class="ow-table ow-results-table">
            <thead><tr><th>Allottee name</th><th>Sector</th><th>Block</th><th>Plot number</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($properties as $property)
                    <tr>
                        <td data-label="Allottee name">{{ $property->applicant_name ?: $property->currentOwners->first()?->applicant_name ?? '—' }}</td>
                        <td data-label="Sector">{{ $property->sector?->name ?? '—' }}</td>
                        <td data-label="Block">{{ $property->block?->name ?? '—' }}</td>
                        <td data-label="Plot number"><strong>{{ $property->plot_no }}</strong></td>
                        <td data-label="Action" class="ow-cell-actions">
                            <div class="ow-actions">
                                <a class="ow-button" href="{{ route('one-w.property', $property) }}">Detail</a>
                                <button type="button" class="ow-button ow-button--primary" data-request-action="{{ route('one-w.create', $property) }}" data-previous-type="{{ $previousTypes[$property->id] ?? '' }}">Action</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="ow-empty">No matching properties found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div class="ow-pagination">{{ $properties->links() }}</div>
    <dialog id="requestTypeDialog" class="ow-dialog" aria-labelledby="requestTypeTitle">
        <form method="GET" id="requestTypeForm">
            <div class="ow-card-head"><h2 id="requestTypeTitle">Request Type</h2><button type="button" id="closeRequestType" class="ow-dialog-close" aria-label="Close">&times;</button></div>
            <div class="ow-card-body">
                @foreach($types as $type)
                    <label class="ow-request-option"><input type="radio" name="request_type_id" value="{{ $type->id }}" required><span>{{ $type->name }}</span><span class="ow-option-urdu" lang="ur" dir="rtl">{{ $type->name_ur }}</span></label>
                @endforeach
                <button class="ow-button ow-button--primary" type="submit">Continue</button>
            </div>
        </form>
    </dialog>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('requestTypeDialog');
    const form = document.getElementById('requestTypeForm');
    document.querySelectorAll('[data-request-action]').forEach(button => button.addEventListener('click', () => {
        form.action = button.dataset.requestAction;
        form.querySelectorAll('[name=request_type_id]').forEach(radio => { radio.checked = radio.value === button.dataset.previousType; });
        dialog.showModal();
    }));
    document.getElementById('closeRequestType').addEventListener('click', () => dialog.close());
});
</script>
</x-app-layout>
