@push('styles')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
@endpush
<div class="col-lg-6">
    <div class="card location-rename-card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-pen mr-2" aria-hidden="true"></i>Update {{ $locationMode === 'sector' ? 'Sector' : 'Block' }} Name</h3></div>
        <form action="{{ route($locationMode === 'sector' ? 'updateSector' : 'updateBlock') }}" method="POST" id="renameLocationForm">
            @csrf
            @method('PATCH')
            <div class="card-body">
                <p class="text-muted small mb-3">Select an existing {{ $locationMode }} and enter its updated name.</p>
                @if($locationMode === 'sector')
                    <div class="form-group">
                        <label for="rename_sector_id">Select Sector <span class="text-danger">*</span></label>
                        <select class="form-control" id="rename_sector_id" name="rename_sector_id" required>
                            <option value="">-- Select Sector --</option>
                            @foreach($sectors as $sector)<option value="{{ $sector->id }}" data-name="{{ $sector->name }}" {{ old('rename_sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>@endforeach
                        </select>
                        @error('rename_sector_id', 'renameSector')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="rename_sector_name">Updated Sector Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="rename_sector_name" id="rename_sector_name" value="{{ old('rename_sector_name') }}" placeholder="Enter updated sector name" maxlength="255" required>
                        @error('rename_sector_name', 'renameSector')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                @else
                    <div class="form-group">
                        <label for="rename_block_sector_id">Select Sector <span class="text-danger">*</span></label>
                        <select class="form-control" id="rename_block_sector_id" name="rename_block_sector_id" required>
                            <option value="">-- Select Sector --</option>
                            @foreach($sectors as $sector)<option value="{{ $sector->id }}" {{ old('rename_block_sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>@endforeach
                        </select>
                        @error('rename_block_sector_id', 'renameBlock')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="rename_block_id">Select Block <span class="text-danger">*</span></label>
                        <select class="form-control" id="rename_block_id" name="rename_block_id" required disabled><option value="">-- Select sector first --</option></select>
                        @error('rename_block_id', 'renameBlock')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="rename_block_name">Updated Block Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="rename_block_name" id="rename_block_name" value="{{ old('rename_block_name') }}" placeholder="Enter updated block name" maxlength="255" required>
                        @error('rename_block_name', 'renameBlock')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                @endif
            </div>
            <div class="card-footer"><button type="submit" class="btn location-update-button"><i class="fas fa-save mr-1" aria-hidden="true"></i> Update {{ $locationMode === 'sector' ? 'Sector' : 'Block' }}</button></div>
        </form>
    </div>
</div>
<style>
    .location-rename-card { border:1px solid #dce6ee; border-radius:12px; overflow:hidden; }
    .location-rename-card .card-header { background:#054468; color:#fff; padding:16px 20px; }
    .location-rename-card .card-title { font-size:17px; font-weight:600; }
    .location-rename-card .form-control { border-radius:8px; }
    .location-rename-card .card-footer { background:#f3f7fa; border-top:1px solid #dce6ee; }
    .location-update-button { background:#054468; color:white; border-radius:8px; padding:8px 16px; }
    .location-update-button:hover { background:#10558d; color:white; }
    .location-rename-card .select2-container { max-width:100%; }
    .location-rename-card .select2-selection--single { height:38px; border:1px solid #ced4da; border-radius:8px; }
    .location-rename-card .select2-selection__rendered { line-height:36px; padding-left:12px; }
    .location-rename-card .select2-selection__arrow { height:36px; }
    .select2-results__options { max-height:220px; overflow-y:auto; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background:#054468; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('renameLocationForm');
        const sector = form.querySelector('#rename_sector_id');
        if (sector) {
            const name = form.querySelector('#rename_sector_name');
            const fillName = () => { name.value = sector.selectedOptions[0]?.dataset.name || ''; };
            window.jQuery(sector).on('change', fillName);
            if (!name.value) fillName();
        } else {
            const blocks = @json($blocks->map->only(['id', 'sector_id', 'name'])->values());
            const sectorSelect = form.querySelector('#rename_block_sector_id');
            const blockSelect = form.querySelector('#rename_block_id');
            const name = form.querySelector('#rename_block_name');
            function fillBlocks(selected = '') {
                const options = blocks.filter(block => String(block.sector_id) === sectorSelect.value);
                blockSelect.replaceChildren(new Option(options.length ? '-- Select Block --' : (sectorSelect.value ? 'No blocks in this sector' : '-- Select sector first --'), ''));
                options.forEach(block => { const option = new Option(block.name, block.id); option.dataset.name = block.name; blockSelect.add(option); });
                blockSelect.disabled = options.length === 0;
                blockSelect.value = String(selected || '');
                window.jQuery(blockSelect).trigger('change.select2');
            }
            window.jQuery(sectorSelect).on('change', () => { fillBlocks(); name.value = ''; });
            window.jQuery(blockSelect).on('change', () => { name.value = blockSelect.selectedOptions[0]?.dataset.name || ''; });
            fillBlocks(@json(old('rename_block_id', '')));
            if (!name.value) name.value = blockSelect.selectedOptions[0]?.dataset.name || '';
        }
        window.jQuery(form).find('select').each(function () {
            window.jQuery(this).select2({
                width: '100%',
                minimumResultsForSearch: 0,
                placeholder: this.options[0]?.text || 'Select',
                allowClear: true
            });
        });
    });
</script>
