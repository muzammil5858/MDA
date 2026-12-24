<x-app-layout>
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <div class="block-manager">
        <div class="bm-heading"><div><span class="bm-eyebrow">SECTORS &amp; SCHEMES</span><h1>Heading sectors</h1><p>Create headings and manage their related sectors.</p></div><a class="bm-back" href="{{ route('sectors.directory') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to headings</a></div>
        @foreach(['success','error'] as $message)
            @if(session($message))<div class="bm-notice {{ $message }}" role="status">{{ session($message) }}</div>@endif
        @endforeach
        <section class="bm-card" id="headingSectorPanel">
            <form action="{{ route('storeHeadingSector') }}" method="POST">
                @csrf
                <div class="bm-body">
                    <div class="bm-section"><span class="bm-symbol"><i class="fas fa-layer-group" aria-hidden="true"></i></span><div><h2>Create heading sector</h2><p>Group related sectors under one heading, such as F3.</p></div></div>
                    @if($errors->getBag('headingSector')->any())<div class="bm-notice error" role="alert">@foreach($errors->getBag('headingSector')->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif
                    <div class="bm-fields">
                        <div class="bm-field"><label for="heading_name">Heading name <span>*</span></label><input id="heading_name" name="heading_name" value="{{ old('heading_name') }}" placeholder="e.g. F3" maxlength="255" required></div>
                        <div class="bm-field"><label for="heading_sector_ids">Related sectors <span>*</span></label><select id="heading_sector_ids" name="heading_sector_ids[]" multiple required>@foreach($availableSectors as $sector)<option value="{{ $sector->id }}" @selected(in_array($sector->id, old('heading_sector_ids', [])))>{{ $sector->name }}</option>@endforeach</select></div>
                    </div>
                    <div class="bm-help"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Each sector can belong to one heading. Its files and properties stay in the same sector.</span></div>
                </div>
                <div class="bm-footer"><span>Combined UF, DE and TP totals</span><button class="bm-submit" type="submit"><i class="fas fa-plus" aria-hidden="true"></i>Create heading</button></div>
            </form>
            <form action="{{ route('updateHeadingSector') }}" method="POST" style="border-top:1px solid #dce6ee">
                @csrf
                @method('PATCH')
                <div class="bm-body">
                    <div class="bm-section"><span class="bm-symbol"><i class="fas fa-pen" aria-hidden="true"></i></span><div><h2>Edit heading name</h2><p>Update the heading name and select its related sectors.</p></div></div>
                    @if($errors->getBag('renameHeading')->any())<div class="bm-notice error" role="alert">@foreach($errors->getBag('renameHeading')->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif
                    <div class="bm-fields">
                        <div class="bm-field"><label for="rename_heading_id">Heading <span>*</span></label><select id="rename_heading_id" name="rename_heading_id" required><option value="">Search and select heading</option>@foreach($headings as $heading)<option value="{{ $heading->id }}" @selected(old('rename_heading_id') == $heading->id)>{{ $heading->name }}</option>@endforeach</select></div>
                        <div class="bm-field"><label for="rename_heading_name">New heading name <span>*</span></label><input id="rename_heading_name" name="rename_heading_name" value="{{ old('rename_heading_name') }}" placeholder="Enter updated heading name" maxlength="255" required></div>
                        <div class="bm-field bm-wide"><label for="headingSectorFilter">Related sectors <span>*</span></label>
                            <input id="headingSectorFilter" type="search" placeholder="Search sectors…" style="margin-bottom:10px">
                            <div id="headingSectorChecks" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:8px;max-height:260px;overflow-y:auto;padding:4px">
                                @foreach($sectors as $sector)<label data-sector-name="{{ $sector->name }}" style="display:flex;align-items:center;gap:9px;margin:0;padding:10px;border:1px solid #dce6ee;border-radius:8px;overflow-wrap:anywhere"><input type="checkbox" name="rename_heading_sector_ids[]" value="{{ $sector->id }}" style="width:16px;height:16px;flex-shrink:0;margin:0;accent-color:#054468"><span style="color:#193449">{{ $sector->name }}</span></label>@endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bm-footer"><span>Totals update from selected sectors</span><button type="submit" class="bm-submit"><i class="fas fa-pen" aria-hidden="true"></i>Update heading</button></div>
            </form>
        </section>
    </div>
    @include('property.location-manager-styles')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        window.jQuery('#heading_sector_ids').select2({width:'100%',placeholder:'Search and select sectors',minimumResultsForSearch:0,closeOnSelect:false,dropdownCssClass:'bm-dropdown'});
        const headingSelect = document.getElementById('rename_heading_id');
        const headingName = document.getElementById('rename_heading_name');
        window.jQuery(headingSelect).select2({width:'100%',placeholder:'Search and select heading',minimumResultsForSearch:0,allowClear:true,dropdownCssClass:'bm-dropdown'});
        const headingMemberships = @json($headings->mapWithKeys(fn ($heading) => [$heading->id => $heading->sectors->pluck('id')->values()]));
        const headingChecks = [...document.querySelectorAll('#headingSectorChecks input[type="checkbox"]')];
        function selectHeadingSectors(ids) {
            const selected = (ids || []).map(String);
            headingChecks.forEach(box => box.checked = selected.includes(box.value));
        }
        window.jQuery(headingSelect).on('change', () => {
            headingName.value = headingSelect.value ? headingSelect.selectedOptions[0].text : '';
            selectHeadingSectors(headingMemberships[headingSelect.value]);
        });
        selectHeadingSectors(@json(old('rename_heading_sector_ids')) ?? headingMemberships[headingSelect.value]);
        document.getElementById('headingSectorFilter').addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            document.querySelectorAll('#headingSectorChecks [data-sector-name]').forEach(label => label.hidden = !label.dataset.sectorName.toLowerCase().includes(query));
        });
        if (!headingName.value && headingSelect.value) headingName.value = headingSelect.selectedOptions[0].text;
    });
    </script>
</x-app-layout>
