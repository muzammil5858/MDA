<x-app-layout>
    <div class="ow-shell">
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form action="{{ route('one-w.results') }}" method="GET" class="ow-card">
            <div class="ow-card-body">
                <div class="ow-search-grid">
                    <div><label for="sector">Sector</label><select required class="form-control" id="sector" name="sector_id"><option value="">Select sector</option>@foreach($sectors as $sector)<option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>{{ $sector->name }}</option>@endforeach</select></div>
                    <div><label for="block">Block</label><select required class="form-control" id="block" name="block_id"><option value="">Select block</option>@foreach($blocks as $block)<option value="{{ $block->id }}" @selected(old('block_id') == $block->id)>{{ $block->name }}</option>@endforeach</select></div>
                    <div><label for="subBlock">Sub-block (optional)</label><select class="form-control" id="subBlock" name="sub_block_id"><option value="">All sub-blocks</option>@foreach($subBlocks as $subBlock)<option value="{{ $subBlock->id }}" @selected(old('sub_block_id') == $subBlock->id)>{{ $subBlock->name }}</option>@endforeach</select></div>
                    <div><label for="plot">Plot number</label><input required maxlength="100" class="form-control" id="plot" name="plot_no" value="{{ old('plot_no') }}"></div>
                    <button type="submit" class="ow-button ow-button--primary">Search</button>
                </div>
                <p id="lookupError" role="alert" class="text-danger mb-0 mt-2"></p>
            </div>
        </form>
    </div>
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const sector = document.getElementById('sector');
        if (window.jQuery && jQuery.fn.select2) {
            jQuery('#sector').select2({ placeholder: 'Select sector', width: '100%', minimumResultsForSearch: 0 });
            jQuery('#sector').on('change', event => { if (!event.originalEvent) sector.dispatchEvent(new Event('change')); });
        }
        const block = document.getElementById('block');
        const sub = document.getElementById('subBlock');
        const error = document.getElementById('lookupError');
        let generation = 0;
        async function options(url, select, placeholder, current) {
            select.disabled = true;
            error.textContent = '';
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Unable to load options');
                const data = await response.json();
                if (generation !== current) return;
                select.replaceChildren(new Option(placeholder, ''));
                data.forEach(item => select.add(new Option(item.name, item.id)));
            } catch (exception) {
                if (generation === current) error.textContent = 'Unable to load options. Select the sector or block again.';
            } finally {
                if (generation === current) select.disabled = false;
            }
        }
        sector.addEventListener('change', () => {
            const current = ++generation;
            block.replaceChildren(new Option('Select block', ''));
            sub.replaceChildren(new Option('All sub-blocks', ''));
            block.disabled = false;
            sub.disabled = false;
            if (sector.value) options(@json(url('/get-blocks')) + '/' + encodeURIComponent(sector.value), block, 'Select block', current);
        });
        block.addEventListener('change', () => {
            const current = ++generation;
            sub.replaceChildren(new Option('All sub-blocks', ''));
            sub.disabled = false;
            if (block.value) options(@json(url('/get-sub-blocks')) + '/' + encodeURIComponent(block.value), sub, 'All sub-blocks', current);
        });
    });
    </script>
</x-app-layout>
