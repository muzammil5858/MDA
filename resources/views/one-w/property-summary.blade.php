<section class="ow-card">
    <div class="ow-card-head"><h2>Property</h2></div>
    <dl class="ow-property-grid">
        @foreach(['sector' => 'Sector', 'block' => 'Block', 'sub_block' => 'Sub-block', 'plot_no' => 'Plot number', 'size' => 'Size'] as $key => $label)
            <div><dt>{{ $label }}</dt><dd>{{ $summary[$key] ?? '—' }}</dd></div>
        @endforeach
    </dl>
</section>
