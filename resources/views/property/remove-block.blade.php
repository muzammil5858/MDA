<div class="col-lg-6">
    <div class="card location-rename-card">
        <div class="card-header"><h3 class="card-title">Remove Block</h3></div>
        <form id="removeBlockForm" action="{{ route('removeBlock') }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="card-body">
                <div class="form-group">
                    <label for="remove_sector_id">Select Sector <span class="text-danger">*</span></label>
                    <select id="remove_sector_id" name="remove_sector_id" class="form-control" required>
                        <option value="">-- Select Sector --</option>
                        @foreach($sectors as $sector)
                            <option value="{{ $sector->id }}" {{ old('remove_sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>
                        @endforeach
                    </select>
                    @error('remove_sector_id', 'removeBlock')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="form-group">
                    <label for="remove_block_id">Select Block <span class="text-danger">*</span></label>
                    <select id="remove_block_id" name="remove_block_id" class="form-control" required disabled><option value="">-- Select sector first --</option></select>
                    @error('remove_block_id', 'removeBlock')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <small class="text-muted">Blocks with linked properties or sub-blocks cannot be removed.</small>
            </div>
            <div class="card-footer"><button class="btn btn-danger" type="submit"><i class="fas fa-trash mr-1" aria-hidden="true"></i> Remove Block</button></div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('removeBlockForm');
    const sector = document.getElementById('remove_sector_id');
    const block = document.getElementById('remove_block_id');
    const blocks = @json($blocks->map->only(['id', 'sector_id', 'name'])->values());
    function fillBlocks(selected) {
        const matches = blocks.filter(item => String(item.sector_id) === sector.value);
        block.replaceChildren(new Option(sector.value ? (matches.length ? '-- Select Block --' : 'No blocks in this sector') : '-- Select sector first --', ''));
        matches.forEach(item => block.add(new Option(item.name, item.id)));
        block.disabled = !matches.length;
        block.value = String(selected || '');
        window.jQuery(block).trigger('change.select2');
    }
    window.jQuery(sector).on('change', () => fillBlocks(''));
    [sector, block].forEach(select => window.jQuery(select).select2({width:'100%', minimumResultsForSearch:0, allowClear:true, placeholder:select.options[0].text}));
    fillBlocks(@json(old('remove_block_id', '')));
    form.addEventListener('submit', function (event) {
        if (!window.confirm('Remove "' + block.options[block.selectedIndex].text + '" from "' + sector.options[sector.selectedIndex].text + '"?')) event.preventDefault();
    });
});
</script>
