<x-app-layout>
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    @php
        $active = $errors->getBag('renameSector')->any() || old('rename_sector_id') ? 'rename' : 'add';
    @endphp
    <div class="block-manager">
        <div class="bm-heading">
            <div><span class="bm-eyebrow">SECTORS &amp; SCHEMES</span><h1>Manage sectors</h1><p>Add a sector or update an existing sector name.</p></div>
            <a class="bm-back" href="{{ route('sectors.directory') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to sectors</a>
        </div>
        @foreach(['success','error'] as $message)
            @if(session($message))<div class="bm-notice {{ $message }}" role="status">{{ session($message) }}</div>@endif
        @endforeach
        <section class="bm-card">
            <div class="bm-tabs" role="tablist" aria-label="Sector actions">
                <button type="button" id="sector-tab-add" role="tab" aria-controls="sector-panel-add" aria-selected="{{ $active === 'add' ? 'true' : 'false' }}" data-mode="add"><i class="fas fa-plus" aria-hidden="true"></i>Add sector</button>
                <button type="button" id="sector-tab-rename" role="tab" aria-controls="sector-panel-rename" aria-selected="{{ $active === 'rename' ? 'true' : 'false' }}" data-mode="rename"><i class="fas fa-pen" aria-hidden="true"></i>Rename sector</button>
            </div>
            <form id="sector-panel-add" class="bm-panel" role="tabpanel" aria-labelledby="sector-tab-add" data-mode="add" action="{{ route('storeSector') }}" method="POST" @if($active !== 'add') hidden @endif>
                @csrf
                <div class="bm-body">
                    <div class="bm-section"><span class="bm-symbol"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span><div><h2>Add sector</h2><p>Create a new sector or scheme.</p></div></div>
                    <div class="bm-field"><label for="name">Sector name <span>*</span></label><input id="name" name="name" value="{{ old('name') }}" placeholder="Enter sector name" maxlength="255" required>@error('name')<small class="bm-error">{{ $message }}</small>@enderror</div>
                    <div class="bm-help"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Each sector must have a unique name.</span></div>
                </div>
                <div class="bm-footer"><span><i class="fas fa-asterisk" aria-hidden="true"></i> Required fields</span><button class="bm-submit" type="submit"><i class="fas fa-plus" aria-hidden="true"></i>Add sector</button></div>
            </form>
            <form id="sector-panel-rename" class="bm-panel" role="tabpanel" aria-labelledby="sector-tab-rename" data-mode="rename" action="{{ route('updateSector') }}" method="POST" @if($active !== 'rename') hidden @endif>
                @csrf
                @method('PATCH')
                <div class="bm-body">
                    <div class="bm-section"><span class="bm-symbol"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span><div><h2>Rename sector</h2><p>Select a sector and update its name.</p></div></div>
                    <div class="bm-fields">
                        <div class="bm-field"><label for="rename_sector_id">Sector <span>*</span></label><select id="rename_sector_id" name="rename_sector_id" required><option value="">Search and select a sector</option>@foreach($sectors as $sector)<option value="{{ $sector->id }}" @selected(old('rename_sector_id') == $sector->id)>{{ $sector->name }}</option>@endforeach</select>@error('rename_sector_id', 'renameSector')<small class="bm-error">{{ $message }}</small>@enderror</div>
                        <div class="bm-field"><label for="rename_sector_name">New sector name <span>*</span></label><input id="rename_sector_name" name="rename_sector_name" value="{{ old('rename_sector_name') }}" placeholder="Enter the updated name" maxlength="255" required>@error('rename_sector_name', 'renameSector')<small class="bm-error">{{ $message }}</small>@enderror</div>
                    </div>
                    <div class="bm-help"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Each sector must have a unique name.</span></div>
                </div>
                <div class="bm-footer"><span><i class="fas fa-asterisk" aria-hidden="true"></i> Required fields</span><button class="bm-submit" type="submit"><i class="fas fa-pen" aria-hidden="true"></i>Rename sector</button></div>
            </form>
        </section>
    </div>
    @include('property.location-manager-styles')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const root = document.querySelector('.block-manager');
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        function activate(mode) {
            tabs.forEach(tab => tab.setAttribute('aria-selected', String(tab.dataset.mode === mode)));
            root.querySelectorAll('.bm-panel').forEach(panel => panel.hidden = panel.dataset.mode !== mode);
        }
        tabs.forEach((tab,index) => {
            tab.addEventListener('click', () => activate(tab.dataset.mode));
            tab.addEventListener('keydown', event => {
                if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
                    event.preventDefault(); const next = tabs[(index + 1) % tabs.length]; activate(next.dataset.mode); next.focus();
                }
            });
        });
        const sector = document.getElementById('rename_sector_id');
        const name = document.getElementById('rename_sector_name');
        window.jQuery(sector).select2({width:'100%',minimumResultsForSearch:0,allowClear:true,placeholder:'Search and select a sector',dropdownCssClass:'bm-dropdown'});
        window.jQuery(sector).on('change', function () { name.value = sector.value ? sector.selectedOptions[0].text : ''; });
        window.jQuery(sector).on('select2:open', function () {
            const field = document.querySelector('.select2-container--open .select2-search__field');
            if(field) {field.placeholder='Type to search…'; field.focus();}
        });
        if (!name.value && sector.value) name.value = sector.selectedOptions[0].text;
    });
    </script>
</x-app-layout>
