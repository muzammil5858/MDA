<x-app-layout>
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    @php
        $active = $errors->getBag('renameBlock')->any() || old('rename_block_sector_id') ? 'rename' : ($errors->getBag('removeBlock')->any() || old('remove_sector_id') ? 'remove' : 'add');
        $modes = [
            'add' => ['title'=>'Add block', 'icon'=>'plus', 'route'=>'storeBlock', 'method'=>'POST', 'sector'=>'sector_id', 'name'=>'name', 'bag'=>'default', 'hint'=>'Create a new block in your selected sector.'],
            'rename' => ['title'=>'Rename block', 'icon'=>'pen', 'route'=>'updateBlock', 'method'=>'PATCH', 'sector'=>'rename_block_sector_id', 'block'=>'rename_block_id', 'name'=>'rename_block_name', 'bag'=>'renameBlock', 'hint'=>'Select a block and update its name.'],
            'remove' => ['title'=>'Remove block', 'icon'=>'trash-alt', 'route'=>'removeBlock', 'method'=>'DELETE', 'sector'=>'remove_sector_id', 'block'=>'remove_block_id', 'bag'=>'removeBlock', 'hint'=>'Remove an unused block from your sector.'],
        ];
    @endphp
    <div class="block-manager">
        <div class="bm-heading"><div><span class="bm-eyebrow">SECTORS &amp; SCHEMES</span><h1>Manage blocks</h1><p>Add, rename or remove a block in one place.</p></div><a class="bm-back" href="{{ route('sectors.directory') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to sectors</a></div>
        @foreach(['success','error'] as $message)
            @if(session($message))<div class="bm-notice {{ $message }}" role="status">{{ session($message) }}</div>@endif
        @endforeach
        <section class="bm-card">
            <div class="bm-tabs" role="tablist" aria-label="Block actions">
                @foreach($modes as $mode=>$config)
                    <button type="button" id="tab-{{ $mode }}" role="tab" aria-controls="panel-{{ $mode }}" aria-selected="{{ $active === $mode ? 'true' : 'false' }}" data-mode="{{ $mode }}"><i class="fas fa-{{ $config['icon'] }}" aria-hidden="true"></i>{{ $config['title'] }}</button>
                @endforeach
            </div>
            @foreach($modes as $mode=>$config)
                <form id="panel-{{ $mode }}" class="bm-panel" role="tabpanel" aria-labelledby="tab-{{ $mode }}" action="{{ route($config['route']) }}" method="POST" data-mode="{{ $mode }}" @if($active !== $mode) hidden @endif>
                    @csrf
                    @if($config['method'] !== 'POST') @method($config['method']) @endif
                    <div class="bm-body">
                        <div class="bm-section"><span class="bm-symbol"><i class="fas fa-th-large" aria-hidden="true"></i></span><div><h2>{{ $config['title'] }}</h2><p>{{ $config['hint'] }}</p></div></div>
                        <div class="bm-fields">
                            <div class="bm-field"><label for="{{ $config['sector'] }}">Sector <span>*</span></label><select id="{{ $config['sector'] }}" name="{{ $config['sector'] }}" class="bm-sector" required><option value="">Select a sector</option>@foreach($sectors as $sector)<option value="{{ $sector->id }}" @selected(old($config['sector']) == $sector->id)>{{ $sector->name }}</option>@endforeach</select>@error($config['sector'], $config['bag'])<small class="bm-error">{{ $message }}</small>@enderror</div>
                            @if(isset($config['block']))
                                <div class="bm-field"><label for="{{ $config['block'] }}">Block <span>*</span></label><select id="{{ $config['block'] }}" name="{{ $config['block'] }}" class="bm-block" data-selected="{{ old($config['block']) }}" required disabled><option value="">Select a sector first</option></select>@error($config['block'], $config['bag'])<small class="bm-error">{{ $message }}</small>@enderror</div>
                            @endif
                            @if(isset($config['name']))
                                <div class="bm-field {{ $mode === 'rename' ? 'bm-wide' : '' }}"><label for="{{ $config['name'] }}">{{ $mode === 'rename' ? 'New block name' : 'Block name' }} <span>*</span></label><input id="{{ $config['name'] }}" name="{{ $config['name'] }}" class="bm-name" value="{{ old($config['name']) }}" placeholder="{{ $mode === 'rename' ? 'Enter the updated name' : 'e.g. Block A' }}" maxlength="255" required>@error($config['name'], $config['bag'])<small class="bm-error">{{ $message }}</small>@enderror</div>
                            @endif
                        </div>
                        <div class="bm-help"><i class="fas fa-info-circle" aria-hidden="true"></i><span>{{ $mode === 'remove' ? 'Blocks with linked properties or sub-blocks cannot be removed.' : 'Block names must be unique within the selected sector.' }}</span></div>
                    </div>
                    <div class="bm-footer"><span><i class="fas fa-asterisk" aria-hidden="true"></i> Required fields</span><button class="bm-submit {{ $mode === 'remove' ? 'bm-danger' : '' }}" type="submit"><i class="fas fa-{{ $config['icon'] }}" aria-hidden="true"></i>{{ $config['title'] }}</button></div>
                </form>
            @endforeach
        </section>
    </div>
    @include('property.location-manager-styles')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const root = document.querySelector('.block-manager');
        const blocks = @json($blocks->map->only(['id', 'sector_id', 'name'])->values());
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        function activate(mode) {
            tabs.forEach(tab => tab.setAttribute('aria-selected', String(tab.dataset.mode === mode)));
            root.querySelectorAll('.bm-panel').forEach(panel => panel.hidden = panel.dataset.mode !== mode);
        }
        tabs.forEach((tab,index) => {
            tab.addEventListener('click', () => activate(tab.dataset.mode));
            tab.addEventListener('keydown', event => { if(event.key === 'ArrowRight' || event.key === 'ArrowLeft') {event.preventDefault();const next=tabs[(index+(event.key==='ArrowRight'?1:tabs.length-1))%tabs.length];activate(next.dataset.mode);next.focus();} });
        });
        root.querySelectorAll('.bm-panel').forEach(form => {
            const sector = form.querySelector('.bm-sector'), block = form.querySelector('.bm-block'), name = form.querySelector('.bm-name');
            function fillBlocks(selected) {
                if (!block) return;
                const matches = blocks.filter(item => String(item.sector_id) === sector.value);
                block.replaceChildren(new Option(sector.value ? (matches.length ? 'Select a block' : 'No blocks in this sector') : 'Select a sector first', ''));
                matches.forEach(item => block.add(new Option(item.name, item.id)));
                block.disabled = !matches.length;
                block.value = String(selected || '');
                window.jQuery(block).trigger('change.select2');
            }
            window.jQuery(sector).on('change', () => {fillBlocks(''); if(block && name) name.value='';});
            if(block) window.jQuery(block).on('change', () => {if(name) name.value=block.value ? block.selectedOptions[0].text : '';});
            window.jQuery(form).find('select').each(function () {window.jQuery(this).select2({width:'100%',minimumResultsForSearch:0,allowClear:true,placeholder:this.options[0].text,dropdownCssClass:'bm-dropdown', language:{searching:()=> 'Searching…'}});});
            window.jQuery(form).find('select').on('select2:open', function () {
                const field = document.querySelector('.select2-container--open .select2-search__field');
                if (field) { field.placeholder = 'Type to search…'; field.focus(); }
            });
            if(block) fillBlocks(block.dataset.selected);
            form.addEventListener('submit', function (event) {
                if(form.dataset.mode==='remove' && !window.confirm('Remove "'+block.selectedOptions[0].text+'" from "'+sector.selectedOptions[0].text+'"?')) event.preventDefault();
            });
        });
    });
    </script>
</x-app-layout>
