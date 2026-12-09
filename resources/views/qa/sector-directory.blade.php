<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $selectedSector ? $selectedSector->name . ' — Blocks' : 'Sectors & schemes' }}</h2></x-slot>
    @if(!$selectedSector)
        <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    @endif
    <style>
        .sector-directory { background:#f3f7fa; border:1px solid #dce6ee; border-radius:20px; padding:28px; color:#193449; margin:16px auto 28px; max-width:1600px; min-height:65vh; }
        .sector-directory * { box-sizing:border-box; }
        .directory-back { display:inline-flex; align-items:center; gap:9px; background:#fff; border:1px solid #cddde9; border-radius:10px; color:#054468; padding:9px 14px; font-size:14px; font-weight:600; text-decoration:none; margin-bottom:24px; }
        .directory-back:hover { background:#e8f1f8; color:#054468; text-decoration:none; }
        .directory-back svg { width:17px; height:17px; }
        .directory-top { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:18px; }
        .directory-eyebrow { color:#64798b; margin:0 0 4px; font-size:12px; }
        .directory-top h1 { color:#193449; margin:0; font-size:clamp(18px,2vw,23px); font-weight:750; line-height:1.2; overflow-wrap:anywhere; }
        .directory-search { display:flex; align-items:center; justify-content:center; background:white; border:1px solid #cddde9; border-radius:10px; width:38px; height:38px; padding:0; flex-shrink:0; transition:width .15s ease; }
        .directory-search-toggle { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; padding:0; border:0; background:transparent; color:#64798b; cursor:pointer; flex-shrink:0; }
        .directory-search-toggle:hover { color:#054468; }
        .directory-search-toggle svg { width:18px; height:18px; }
        .directory-search input { display:none; padding:0; border:0; outline:0; width:100%; min-width:0; background:transparent; font-size:13.5px; color:#193449; box-shadow:none; }
        .directory-search[data-open="true"] { justify-content:flex-start; gap:8px; padding:0 12px; width:260px; max-width:100%; }
        .directory-search[data-open="true"] .directory-search-toggle { width:auto; height:auto; }
        .directory-search[data-open="true"] input { display:block; }
        .directory-search:focus-within { outline:2px solid #10558d; outline-offset:2px; }
        .directory-filter-panel { background:#fff; border:1px solid #cddde9; border-radius:12px; padding:14px 16px; margin-bottom:18px; }
        .directory-filter-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)) auto; gap:12px; align-items:end; }
        .directory-filter-field label { display:block; font-size:12px; font-weight:600; color:#244359; margin-bottom:5px; }
        .directory-filter-field input, .directory-filter-field select { width:100%; height:36px; padding:0 10px; border:1px solid #cddde9; border-radius:8px; font-size:13px; color:#193449; background:#fff; }
        .directory-filter-panel .select2-container { width:100% !important; }
        .directory-filter-panel .select2-container--default .select2-selection--single { height:36px; border:1px solid #cddde9; border-radius:8px; display:flex; align-items:center; }
        .directory-filter-panel .select2-container--default .select2-selection--single .select2-selection__rendered { color:#193449; font-size:13px; line-height:34px; padding-left:10px; padding-right:24px; }
        .directory-filter-panel .select2-container--default .select2-selection--single .select2-selection__arrow { height:34px; right:6px; }
        .directory-filter-actions { display:flex; gap:8px; align-items:center; }
        .directory-filter-btn { height:36px; padding:0 16px; border-radius:8px; border:0; background:#054468; color:#fff; font-size:13px; font-weight:600; cursor:pointer; }
        .directory-filter-btn:hover { background:#075885; }
        .directory-filter-reset { height:36px; padding:0 12px; border-radius:8px; border:1px solid #cddde9; background:#fff; color:#244359; font-size:13px; font-weight:600; cursor:pointer; }
        .directory-filter-reset:hover { background:#f3f7fa; }
        .directory-tabs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
        .directory-tab { background:#fff; color:#244359; border:1px solid #cddde9; border-radius:30px; padding:7px 14px; font-size:13px; cursor:pointer; }
        .directory-tab[aria-pressed="true"] { background:#054468; color:#fff; border-color:#054468; }
        .directory-group { margin:0 0 20px; }
        .directory-group h2 { font-size:14px; color:#244359; margin:0 0 10px; font-weight:700; }
        .directory-group h2 span { margin-left:8px; color:#718698; font-size:12px; font-weight:400; }
        .directory-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:10px; }
        .directory-card { display:flex; flex-direction:column; align-items:flex-start; background:#fff; border:1px solid #dce6ee; border-radius:10px; padding:10px 13px; min-width:0; color:#193449; text-decoration:none; height:94px; overflow:hidden; }
        a.directory-card { transition:box-shadow .15s,border-color .15s,transform .15s; }
        a.directory-card:hover { text-decoration:none; color:#193449; border-color:#8db3cd; box-shadow:0 6px 18px #05446812; transform:translateY(-2px); }
        .directory-card:focus-visible,.directory-back:focus-visible,.directory-tab:focus-visible { outline:2px solid #10558d; outline-offset:3px; }
        .directory-card h3 { font-size:13.5px; font-weight:700; margin:0 0 6px; line-height:1.3; width:100%; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .directory-tags { display:flex; flex-wrap:nowrap; align-items:center; gap:4px; margin-bottom:6px; width:100%; overflow:hidden; }
        .directory-tag { padding:2px 7px; border-radius:20px; background:#eaf2f8; color:#45667f; font-size:11px; line-height:1.35; white-space:nowrap; flex-shrink:0; max-width:100%; overflow:hidden; text-overflow:ellipsis; }
        .directory-card-action { color:#054468; font-size:11.5px; font-weight:650; display:flex; align-items:center; gap:5px; margin-top:auto; padding-top:2px; }
        .directory-card-action svg { width:12px; height:12px; }
        .directory-property-count { font-size:11.5px; color:#64798b; margin-top:auto; }
        .directory-empty { padding:40px 20px; background:#fff; border:1px dashed #c5d7e5; border-radius:14px; color:#64798b; text-align:center; }
        .sector-directory [hidden] { display:none !important; }
        @media(max-width:1280px) { .directory-grid { grid-template-columns:repeat(4,minmax(0,1fr)); } }
        @media(max-width:1024px) { .directory-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } .directory-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:768px) { .directory-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .directory-top { flex-wrap:wrap; gap:12px; } .directory-search[data-open="true"] { width:100%; } }
        @media(max-width:540px) { .sector-directory { padding:14px 12px; border-radius:14px; margin:10px 0; } .directory-grid { grid-template-columns:minmax(0,1fr); gap:8px; } .directory-filter-grid { grid-template-columns:minmax(0,1fr); } .directory-card { padding:10px 12px; height:92px; } .directory-tabs { gap:6px; } .directory-tab { padding:6px 11px; font-size:12px; } }
        @media(prefers-reduced-motion:reduce) { a.directory-card { transition:none; } a.directory-card:hover { transform:none; } }
    </style>
    <main class="sector-directory">
        @if($selectedSector)
            <a class="directory-back" href="{{ route('sectors.directory') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 5-7 7 7 7M5 12h14"/></svg>Back to sectors</a>
        @endif
        <div class="directory-top">
            <div><p class="directory-eyebrow">Mirpur Development Authority</p><h1>{{ $selectedSector ? $selectedSector->name . ' — Blocks' : 'Sectors & schemes' }}</h1></div>
            @if(!$selectedSector)
                <button type="button" id="sectorSearchToggle" class="directory-search" aria-label="Search sector or block" aria-expanded="false" aria-controls="directoryFilterPanel">
                    <span class="directory-search-toggle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg></span>
                </button>
            @else
                <div class="directory-search" data-open="false">
                    <button type="button" class="directory-search-toggle" aria-label="Search block" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                    </button>
                    <input id="directorySearch" type="search" aria-label="Search block" placeholder="Search block">
                </div>
            @endif
        </div>
        @if(!$selectedSector)
            <section id="directoryFilterPanel" class="directory-filter-panel" hidden>
                <form id="directoryFilterForm" method="GET" action="{{ route('sectors.properties', ['sector' => 0, 'block' => 0]) }}">
                    <input type="hidden" name="all" value="1">
                    <div class="directory-filter-grid">
                        <div class="directory-filter-field">
                            <label for="filterSector">Sector</label>
                            <select id="filterSector">
                                <option value="">All Sectors</option>
                                @foreach($sectors as $sector)
                                    <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="directory-filter-field">
                            <label for="filterBlock">Block</label>
                            <select id="filterBlock">
                                <option value="">All Blocks</option>
                            </select>
                        </div>
                        <div class="directory-filter-field">
                            <label for="filterSubBlock">Sub Block</label>
                            <select id="filterSubBlock" name="sub_block_id">
                                <option value="">All Sub Blocks</option>
                            </select>
                        </div>
                        <div class="directory-filter-field">
                            <label for="filterPlot">Plot No</label>
                            <input id="filterPlot" type="text" name="plot_no" placeholder="Enter plot no" autocomplete="off">
                        </div>
                        <div class="directory-filter-actions">
                            <button type="submit" class="directory-filter-btn">Search</button>
                            <button type="button" id="filterResetBtn" class="directory-filter-reset">Reset</button>
                        </div>
                    </div>
                </form>
            </section>
        @endif
        @if(!$selectedSector)
            <nav class="directory-tabs" aria-label="Sector categories">
                <button class="directory-tab" type="button" data-group-filter="all" aria-pressed="true">All ({{ $sectors->count() }})</button>
                @foreach($groups as $label => $items)<button class="directory-tab" type="button" data-group-filter="{{ $label }}" aria-pressed="false">{{ $label }} ({{ $items->count() }})</button>@endforeach
            </nav>
            @foreach($groups as $label => $items)
                <section class="directory-group" data-group="{{ $label }}"><h2>{{ $label }}<span>{{ $items->count() }} sectors</span></h2><div class="directory-grid">
                    @foreach($items as $sector)
                        <a href="{{ route('sectors.directory', ['sector' => $sector->id]) }}" class="directory-card" data-search="{{ $sector->name }} {{ $sector->blocks->pluck('name')->implode(' ') }}">
                            <h3>{{ $sector->name }}</h3>
                            <div class="directory-tags">@forelse($sector->blocks as $block)<span class="directory-tag">{{ $block->name }}</span>@empty<span class="directory-tag">No blocks</span>@endforelse<span class="directory-tag directory-tag-more" hidden>...</span></div>
                            <span class="directory-card-action">View sector<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></span>
                        </a>
                    @endforeach
                </div></section>
            @endforeach
        @else
            <section class="directory-group" data-group="blocks"><h2>Blocks<span>{{ $selectedSector->blocks->count() }} blocks</span></h2><div class="directory-grid">
                @foreach($selectedSector->blocks as $block)
                    <a href="{{ route('sectors.properties', ['sector' => 0, 'block' => $block->id, 'all' => 1]) }}" class="directory-card" data-search="{{ $block->name }}"><h3>{{ $block->name }}</h3><div class="directory-tags"><span class="directory-tag">{{ $selectedSector->name }}</span></div><span class="directory-card-action">{{ number_format($block->properties_count) }} properties<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></span></a>
                @endforeach
            </div></section>
        @endif
        <p class="directory-empty" id="directoryEmpty" role="status" {{ ($selectedSector ? $selectedSector->blocks->isNotEmpty() : $sectors->isNotEmpty()) ? 'hidden' : '' }}>{{ $selectedSector ? 'No blocks found in this sector.' : 'No sectors found.' }}</p>
    </main>
    @if(!$selectedSector)
        <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.querySelector('.sector-directory');
            const searchBox = root.querySelector('.directory-search');
            const searchToggle = root.querySelector('.directory-search-toggle');
            const search = root.querySelector('#directorySearch');
            if (search && searchBox && searchToggle) {
                const setSearchOpen = (open) => {
                    searchBox.dataset.open = String(open);
                    searchToggle.setAttribute('aria-expanded', String(open));
                    if (open) search.focus();
                };
                searchToggle.addEventListener('click', () => {
                    const isOpen = searchBox.dataset.open === 'true';
                    if (!isOpen) setSearchOpen(true);
                    else if (!search.value.trim()) setSearchOpen(false);
                    else search.focus();
                });
                document.addEventListener('click', (event) => {
                    if (!searchBox.contains(event.target) && !search.value.trim()) setSearchOpen(false);
                });
            }
            @if(!$selectedSector)
                const filterPanel = root.querySelector('#directoryFilterPanel');
                const sectorSearchToggle = root.querySelector('#sectorSearchToggle');
                const filterForm = root.querySelector('#directoryFilterForm');
                const filterResetBtn = root.querySelector('#filterResetBtn');
                const sectorTree = @json($sectorTree);
                const $selSector = window.jQuery ? jQuery('#filterSector') : null;
                const $selBlock = window.jQuery ? jQuery('#filterBlock') : null;
                const $selSubBlock = window.jQuery ? jQuery('#filterSubBlock') : null;
                function fillDropdown($el, items, placeholder) {
                    if (!$el || !$el.length) return;
                    const el = $el[0];
                    el.innerHTML = '';
                    const def = document.createElement('option');
                    def.value = '';
                    def.textContent = placeholder;
                    el.appendChild(def);
                    items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.name;
                        el.appendChild(opt);
                    });
                    $el.val('').trigger('change.select2');
                }
                function getBlocksForSector(sectorId) {
                    if (!sectorId) return sectorTree.flatMap(s => s.blocks);
                    const s = sectorTree.find(x => String(x.id) === String(sectorId));
                    return s ? s.blocks : [];
                }
                function getSubBlocks(sectorId, blockId) {
                    const blocks = getBlocksForSector(sectorId);
                    if (!blockId) return blocks.flatMap(b => b.sub_blocks);
                    const b = blocks.find(x => String(x.id) === String(blockId));
                    return b ? b.sub_blocks : [];
                }
                if ($selSector && $selSector.select2) {
                    $selSector.select2({ placeholder: 'All Sectors', width: '100%' });
                    $selBlock.select2({ placeholder: 'All Blocks', width: '100%' });
                    $selSubBlock.select2({ placeholder: 'All Sub Blocks', width: '100%' });
                    fillDropdown($selBlock, getBlocksForSector(''), 'All Blocks');
                    fillDropdown($selSubBlock, getSubBlocks('', ''), 'All Sub Blocks');
                    $selSector.on('change', function () {
                        const sid = this.value;
                        fillDropdown($selBlock, getBlocksForSector(sid), 'All Blocks');
                        fillDropdown($selSubBlock, getSubBlocks(sid, ''), 'All Sub Blocks');
                    });
                    $selBlock.on('change', function () {
                        fillDropdown($selSubBlock, getSubBlocks($selSector.val(), this.value), 'All Sub Blocks');
                    });
                }
                if (sectorSearchToggle && filterPanel) {
                    sectorSearchToggle.addEventListener('click', () => {
                        const open = filterPanel.hidden;
                        filterPanel.hidden = !open;
                        sectorSearchToggle.setAttribute('aria-expanded', String(open));
                    });
                }
                if (filterResetBtn && filterForm) {
                    filterResetBtn.addEventListener('click', () => {
                        filterForm.reset();
                        if ($selSector) {
                            $selSector.val('').trigger('change');
                        }
                    });
                }
                if (filterForm) {
                    filterForm.addEventListener('submit', () => {
                        const sectorId = $selSector ? ($selSector.val() || 0) : 0;
                        const blockId = $selBlock ? ($selBlock.val() || 0) : 0;
                        const urlSector = blockId ? 0 : sectorId;
                        filterForm.action = "{{ url('/properties/sectors') }}/" + urlSector + "/blocks/" + blockId + "/properties";
                    });
                }
            @endif
            const groups = [...root.querySelectorAll('[data-group]')];
            const tabs = [...root.querySelectorAll('[data-group-filter]')];
            let activeGroup = 'all';
            function fitTags() {
                root.querySelectorAll('.directory-tags').forEach(container => {
                    if (!container.clientWidth) return;
                    const more = container.querySelector('.directory-tag-more');
                    const tags = [...container.querySelectorAll('.directory-tag:not(.directory-tag-more)')];
                    if (!tags.length) return;
                    tags.forEach(tag => { tag.hidden = false; });
                    if (more) more.hidden = true;
                    const gap = parseFloat(getComputedStyle(container).columnGap) || 5;
                    const max = container.clientWidth;
                    const total = tags.reduce((sum, tag, i) => sum + tag.offsetWidth + (i ? gap : 0), 0);
                    if (total <= max || !more) return;
                    more.hidden = false;
                    const reserve = more.offsetWidth + gap;
                    let used = 0;
                    let overflowed = false;
                    tags.forEach((tag, i) => {
                        if (overflowed) {
                            tag.hidden = true;
                            return;
                        }
                        const w = tag.offsetWidth + (i ? gap : 0);
                        if (i === 0 || used + w <= max - reserve) {
                            used += w;
                        } else {
                            tag.hidden = true;
                            overflowed = true;
                        }
                    });
                    more.hidden = !overflowed;
                });
            }
            function filterCards() {
                const term = search ? search.value.trim().toLocaleLowerCase() : '';
                let visible = 0;
                groups.forEach(group => {
                    const allowed = activeGroup === 'all' || activeGroup === group.dataset.group;
                    let matches = 0;
                    group.querySelectorAll('[data-search]').forEach(card => {
                        card.hidden = !allowed || !card.dataset.search.toLocaleLowerCase().includes(term);
                        if (!card.hidden) matches++;
                    });
                    group.hidden = matches === 0;
                    visible += matches;
                });
                root.querySelector('#directoryEmpty').hidden = visible > 0;
                fitTags();
            }
            tabs.forEach(tab => tab.addEventListener('click', () => {
                activeGroup = tab.dataset.groupFilter;
                tabs.forEach(button => button.setAttribute('aria-pressed', String(button === tab)));
                filterCards();
            }));
            if (search) search.addEventListener('input', filterCards);
            window.addEventListener('resize', fitTags);
            filterCards();
        });
    </script>
</x-app-layout>
