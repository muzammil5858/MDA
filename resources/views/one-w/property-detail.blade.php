<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>Property Detail</h1><a class="ow-button ow-button--primary" href="{{ route('one-w.property', ['property' => $property, 'full' => 1]) }}">Full Property Detail</a></div>
    @include('one-w.property-summary', ['summary' => ['sector' => $property->sector?->name, 'block' => $property->block?->name, 'sub_block' => $property->subBlock?->name, 'plot_no' => $property->plot_no, 'size' => $property->size]])
    <section class="ow-card"><div class="ow-card-body"><dl class="ow-meta">
        <div><dt>Transfer</dt><dd>@forelse($property->currentOwners as $owner)<div>{{ $owner->transfer_order_no ?: '—' }}</div>@empty — @endforelse</dd></div>
        <div><dt>Transfer date</dt><dd>@forelse($property->currentOwners as $owner)<div>{{ $owner->date_of_transfer ? \Illuminate\Support\Carbon::parse($owner->date_of_transfer)->format('d M Y') : '—' }}</div>@empty — @endforelse</dd></div>
    </dl></div></section>
</div>
</x-app-layout>
