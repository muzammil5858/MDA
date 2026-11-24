<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>Matching Properties</h1><a class="ow-button" href="{{ route('one-w.search') }}">New Search</a></div>
    <section class="ow-card">
        <table class="ow-table ow-results-table">
            <thead><tr><th>Sector</th><th>Block</th><th>Sub-block</th><th>Plot number</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($properties as $property)
                    <tr>
                        <td data-label="Sector">{{ $property->sector?->name ?? '—' }}</td>
                        <td data-label="Block">{{ $property->block?->name ?? '—' }}</td>
                        <td data-label="Sub-block">{{ $property->subBlock?->name ?? '—' }}</td>
                        <td data-label="Plot number"><strong>{{ $property->plot_no }}</strong></td>
                        <td data-label="Action" class="ow-cell-actions"><div class="ow-actions"><a class="ow-button" href="{{ route('one-w.property', $property) }}">Detail</a><a class="ow-button ow-button--primary" href="{{ route('one-w.create', $property) }}">Request</a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="ow-empty">No matching properties found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div class="ow-pagination">{{ $properties->links() }}</div>
</div>
</x-app-layout>
