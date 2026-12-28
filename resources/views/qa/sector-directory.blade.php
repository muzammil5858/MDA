<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $selectedSector ? $selectedSector->name . ' — Blocks' : ($selectedHeading->name ?? 'Sector & Schemes') }}
        </h2>
    </x-slot>

    @if(!$selectedSector)
        <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    @endif

    <style>
        .sector-directory .card-stat.tp,.sector-directory .summary-card.tp,.sector-directory .directory-card-action,.sector-directory .color-legend-item:has(.tp){display:none!important}
        .sector-directory .card-stats{grid-template-columns:repeat(2,minmax(0,1fr))}

        .sector-directory { background:#f3f7fa; border:1px solid #dce6ee; border-radius:20px; padding:28px; color:#193449; margin:16px auto 28px; max-width:1600px; min-height:65vh; }
        .sector-directory * { box-sizing:border-box; }

        /* Top summary bar */
        .directory-summary { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:18px; }
        .summary-card { background:#fff; border:1px solid #dce6ee; border-radius:12px; padding:14px 16px; display:flex; flex-direction:column; gap:4px; }
        .summary-card .summary-label { font-size:11.5px; font-weight:600; color:#64798b; text-transform:uppercase; letter-spacing:.4px; }
        .summary-card .summary-value { font-size:clamp(18px,2vw,24px); font-weight:750; color:#054468; line-height:1.1; }
        .summary-card.tp .summary-value { color:#0a6b3d; }
        .summary-card.de .summary-value { color:#0b5cad; }
        .summary-card.uf .summary-value { color:#8a5a00; }
        .summary-card.total .summary-value { color:#193449; }

        /* Top category cards row */
        .directory-cat-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:10px; margin-bottom:20px; }
        .cat-card { display:flex; flex-direction:column; align-items:flex-start; gap:4px; background:#fff; border:1px solid #dce6ee; border-radius:12px; padding:12px 14px; cursor:pointer; text-align:left; transition:box-shadow .15s,border-color .15s,transform .15s; color:#193449; font-family:inherit; }
        .cat-card:hover { border-color:#8db3cd; box-shadow:0 6px 18px #05446812; transform:translateY(-2px); }
        .cat-card:focus-visible { outline:2px solid #10558d; outline-offset:2px; }
        .cat-card[aria-pressed="true"] { background:linear-gradient(180deg,#054468 0%,#075885 100%); border-color:#054468; color:#fff; }
        .cat-card[aria-pressed="true"] .cat-sub { color:#cfe3f5; }
        .cat-card[aria-pressed="true"] .cat-count-pill { background:#ffffff24; color:#fff; border-color:#ffffff44; }
        .cat-name { font-size:13.5px; font-weight:700; line-height:1.2; }
        .cat-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; width:100%; }
        .cat-count-pill { font-size:11px; font-weight:650; padding:2px 8px; border-radius:20px; background:#eaf2f8; border:1px solid #d3e3ef; color:#244359; white-space:nowrap; }
        .cat-sub { font-size:11px; color:#64798b; white-space:nowrap; }

        .directory-back { display:inline-flex; align-items:center; gap:9px; background:#fff; border:1px solid #cddde9; border-radius:10px; color:#054468; padding:9px 14px; font-size:14px; font-weight:600; text-decoration:none; margin-bottom:24px; }
        .directory-back:hover { background:#e8f1f8; color:#054468; text-decoration:none; }
        .directory-back svg { width:17px; height:17px; }

        /* Top header row */
        .directory-top { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:18px; flex-wrap:wrap; }
        .directory-eyebrow { color:#64798b; margin:0 0 4px; font-size:12px; }
        .directory-top h1 { color:#193449; margin:0; font-size:clamp(18px,2vw,23px); font-weight:750; line-height:1.2; overflow-wrap:anywhere; }

        /* ── SEARCH ICON IN COLORED CIRCLE + COLOR DETAILS NEXT TO IT ── */
        .top-right-tools { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
        .color-legend { display:flex; align-items:center; gap:12px; flex-wrap:wrap; background:#fff; border:1px solid #dce6ee; border-radius:30px; padding:7px 14px; }
        .color-legend-item { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:650; color:#193449; white-space:nowrap; }
        .color-legend-dot { width:11px; height:11px; border-radius:50%; flex-shrink:0; display:inline-block; }
        .color-legend-dot.uf { background:#d98c00; box-shadow:0 0 0 3px #fff3db; }
        .color-legend-dot.de { background:#1e88e5; box-shadow:0 0 0 3px #dff0ff; }
        .color-legend-dot.tp { background:#12a05c; box-shadow:0 0 0 3px #dcf7ea; }

        .directory-search { display:flex; align-items:center; justify-content:center; background:transparent; border:0; border-radius:50%; width:42px; height:42px; padding:0; flex-shrink:0; transition:width .15s ease; }
        .directory-search[data-open="true"] { border-radius:22px; justify-content:flex-start; gap:8px; padding:0 14px 0 4px; width:270px; max-width:100%; background:#fff; border:1px solid #cddde9; box-shadow:0 6px 18px rgba(5,68,104,.14); }
        .directory-search-toggle { display:inline-flex; align-items:center; justify-content:center; width:42px; height:42px; padding:0; border:0; border-radius:50%; background:linear-gradient(135deg,#0b5cad 0%,#1e88e5 100%); color:#fff; cursor:pointer; flex-shrink:0; box-shadow:0 4px 12px rgba(11,92,173,.3), inset 0 0 0 1px rgba(255,255,255,.35); transition:background .15s ease, transform .15s ease, box-shadow .15s ease; }
        .directory-search-toggle:hover { background:linear-gradient(135deg,#094a8c 0%,#1565c0 100%); transform:scale(1.06); box-shadow:0 6px 16px rgba(11,92,173,.4); }
        .directory-search-toggle:focus-visible { outline:2px solid #10558d; outline-offset:2px; }
        .directory-search-toggle svg { width:20px; height:20px; stroke:#fff; stroke-width:2.2; }
        .directory-search input { display:none; padding:0; border:0; outline:0; width:100%; min-width:0; background:transparent; font-size:13.5px; color:#193449; box-shadow:none; }
        .directory-search[data-open="true"] input { display:block; }
        .directory-search input:focus, .directory-search input:focus-visible { outline:none !important; border:0 !important; box-shadow:none !important; --tw-ring-shadow:0 0 transparent; --tw-ring-offset-shadow:0 0 transparent; }
        .directory-search[data-open="true"] .directory-search-toggle { width:34px; height:34px; }
        .directory-search[data-open="true"] .directory-search-toggle svg { width:17px; height:17px; }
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

        .directory-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:10px; margin-bottom:10px; }

        /* Sector card */
        .directory-card { display:flex; flex-direction:column; align-items:flex-start; background:#fff; border:1px solid #dce6ee; border-radius:10px; padding:10px 13px; min-width:0; color:#193449; text-decoration:none; height:auto; min-height:132px; overflow:hidden; position:relative; }
        a.directory-card { transition:box-shadow .15s,border-color .15s,transform .15s; }
        a.directory-card:hover { text-decoration:none; color:#193449; border-color:#8db3cd; box-shadow:0 6px 18px #05446812; transform:translateY(-2px); }
        .directory-card:focus-visible,.directory-back:focus-visible { outline:2px solid #10558d; outline-offset:3px; }
        .directory-card.has-data { border-color:#9fc9e6; background:linear-gradient(180deg,#f7fcff 0%,#ffffff 70%); }

        /* Light / faded style for sectors with NO data */
        .directory-card.no-data-card { background:#f7f9fb; border-color:#e5ecf2; opacity:.78; }
        .directory-card.no-data-card:hover { opacity:1; border-color:#b8ccd9; box-shadow:0 4px 12px #0544680a; }
        .directory-card.no-data-card h3 { color:#627789; }
        .directory-card.no-data-card .directory-card-action { color:#6e8395; }
        .directory-card.no-data-card .card-stat { background:#f0f4f7; border-color:#e6edf2; }
        .directory-card.no-data-card .card-stat .stat-abbr,
        .directory-card.no-data-card .card-stat .stat-num { color:#8a9bab; }

        .card-data-strip { width:100%; display:flex; align-items:center; justify-content:space-between; gap:6px; margin-bottom:6px; }
        .card-data-badge { display:inline-flex; align-items:center; gap:4px; font-size:9.5px; font-weight:750; letter-spacing:.3px; text-transform:uppercase; padding:2px 7px; border-radius:20px; white-space:nowrap; }
        .card-data-badge.yes { background:#e3f4ff; color:#0b5cad; border:1px solid #b7d9f2; }
        .card-data-badge.yes .dot { width:5px; height:5px; border-radius:50%; background:#1e88e5; }
        .card-data-badge.no { background:#eff3f6; color:#8a9bab; border:1px solid #e1e9ef; }
        .card-data-badge.no .dot { width:5px; height:5px; border-radius:50%; background:#b8c6d1; }
        .card-total-mini { font-size:10px; font-weight:650; color:#64798b; white-space:nowrap; }

        .directory-card h3 { font-size:13.5px; font-weight:700; margin:0 0 6px; line-height:1.3; width:100%; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .directory-tags { display:flex; flex-wrap:nowrap; align-items:center; gap:4px; margin-bottom:8px; width:100%; overflow:hidden; }
        .directory-tag { padding:2px 7px; border-radius:20px; background:#eaf2f8; color:#45667f; font-size:11px; line-height:1.35; white-space:nowrap; flex-shrink:0; max-width:100%; overflow:hidden; text-overflow:ellipsis; }
        .directory-card.no-data-card .directory-tag { background:#eef2f5; color:#8899a8; }
        .directory-tags .directory-tag-more { background:#f0f0f0; color:#888; }
        .directory-card-action { color:#054468; font-size:11.5px; font-weight:650; display:flex; align-items:center; gap:5px; margin-top:auto; padding-top:6px; }
        .directory-card-action svg { width:12px; height:12px; }

        /* ── Three stat boxes: UF / DE / TP (no circle dot inside) ── */
        .card-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:5px; width:100%; margin-top:6px; }
        .card-stat { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:2px; background:#f4f8fc; border:1px solid #e3edf5; border-radius:8px; padding:5px 3px 5px; min-width:0; }
        .card-stat .stat-abbr { font-size:11px; font-weight:800; letter-spacing:.4px; line-height:1; }
        .card-stat .stat-num { font-size:13.5px; font-weight:750; line-height:1.15; }
        .card-stat.uf { background:#fff8e8; border-color:#f2e2bd; }
        .card-stat.uf .stat-abbr, .card-stat.uf .stat-num { color:#8a5a00; }
        .card-stat.de { background:#eef6ff; border-color:#cfe3fa; }
        .card-stat.de .stat-abbr, .card-stat.de .stat-num { color:#0b5cad; }
        .card-stat.tp { background:#eefaf3; border-color:#c8ecd9; }
        .card-stat.tp .stat-abbr, .card-stat.tp .stat-num { color:#0a6b3d; }

        .directory-empty { padding:40px 20px; background:#fff; border:1px dashed #c5d7e5; border-radius:14px; color:#64798b; text-align:center; }
        .sector-directory [hidden] { display:none !important; }

        @media(max-width:1280px) { .directory-grid { grid-template-columns:repeat(4,minmax(0,1fr)); } }
        @media(max-width:1024px) { .directory-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } .directory-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .directory-summary { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:768px) { .directory-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .directory-top { flex-wrap:wrap; gap:12px; } .directory-search[data-open="true"] { width:100%; } }
        @media(max-width:540px) { .sector-directory { padding:14px 12px; border-radius:14px; margin:10px 0; } .directory-grid { grid-template-columns:minmax(0,1fr); gap:8px; } .directory-filter-grid { grid-template-columns:minmax(0,1fr); } .directory-card { padding:10px 12px; min-height:124px; } .directory-summary { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; } .summary-card { padding:10px 12px; } .directory-cat-row { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(prefers-reduced-motion:reduce) { a.directory-card, .cat-card, .directory-search-toggle { transition:none; } a.directory-card:hover, .cat-card:hover, .directory-search-toggle:hover { transform:none; } }
        .card-stats--block { grid-template-columns:repeat(2,minmax(0,1fr)); }
    </style>

    <main class="sector-directory">
        @if(!empty($selectedHeading))
            <a class="directory-back" href="{{ route('sectors.directory') }}">← Back to headings</a>
        @endif
        @if($selectedSector)
            <a class="directory-back" href="{{ route('sectors.directory', !empty($parentHeadingId) ? ['heading'=>$parentHeadingId] : []) }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 5-7 7 7 7M5 12h14"/></svg>
                Back to sectors
            </a>
        @endif

        <div class="directory-top">
            <div>
                <p class="directory-eyebrow">Mirpur Development Authority</p>
                <h1>{{ $selectedSector ? $selectedSector->name . ' — Blocks' : ($selectedHeading->name ?? 'Sector & Schemes') }}</h1>
            </div>

            {{-- RIGHT SIDE: COLOR LEGEND + SEARCH CIRCLE ICON --}}
            @if(!$selectedSector)
                <div class="top-right-tools">
                    <div class="color-legend" aria-label="Color guide">
                        <span class="color-legend-item"><span class="color-legend-dot uf"></span> Uploaded Files</span>
                        <span class="color-legend-item"><span class="color-legend-dot de"></span> Data Entry</span>
                        <span class="color-legend-item"><span class="color-legend-dot tp"></span> Total Properties</span>
                    </div>
                    <button type="button" id="sectorSearchToggle" class="directory-search" aria-label="Search sector or block" aria-expanded="false" aria-controls="directoryFilterPanel">
                        <span class="directory-search-toggle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                        </span>
                    </button>
                </div>
            @else
                <div class="top-right-tools">
                    <div class="color-legend" aria-label="Color guide">
                        <span class="color-legend-item"><span class="color-legend-dot uf"></span> Uploaded Files</span>
                        <span class="color-legend-item"><span class="color-legend-dot de"></span> Data Entry</span>
                    </div>
                    <div class="directory-search" data-open="false">
                        <button type="button" class="directory-search-toggle" aria-label="Search block" aria-expanded="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                        </button>
                        <input id="directorySearch" type="search" aria-label="Search block" placeholder="Search block">
                    </div>
                </div>
            @endif
        </div>

        {{-- TOP SUMMARY ROW --}}
        @if(!$selectedSector && isset($summary))
            <section class="directory-summary" aria-label="Overall summary">
                <div class="summary-card total">
                    <span class="summary-label">Total Sectors</span>
                    <span class="summary-value">{{ number_format($summary['total_sectors']) }}</span>
                </div>
                <div class="summary-card tp">
                    <span class="summary-label">Total Properties (TP)</span>
                    <span class="summary-value">{{ number_format($summary['total_properties']) }}</span>
                </div>
                <div class="summary-card de">
                    <span class="summary-label">Data Entry (DE)</span>
                    <span class="summary-value">{{ number_format($summary['total_data_entries']) }}</span>
                </div>
                <div class="summary-card uf">
                    <span class="summary-label">Uploaded Files (UF)</span>
                    <span class="summary-value"><span data-directory-uf-total>…</span></span>
                </div>
            </section>
        @endif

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

            {{-- SINGLE FLAT GRID — DATA SECTORS FIRST, EMPTY SECTORS LIGHTENED BELOW --}}
            <section class="directory-section" data-section="sectors">
                <div class="directory-grid">
                    @foreach($directoryCards ?? $sectors as $sector)
                        <article data-card-key="{{ $sector->heading_card ? 'heading:' : 'sector:' }}{{ $sector->id }}" @if($sector->heading_card || $sector->has_named_blocks) data-href="{{ route('sectors.directory', [$sector->heading_card ? 'heading' : 'sector' => $sector->id]) }}" @endif
                           class="directory-card {{ $sector->has_data ? 'has-data' : 'no-data-card' }}"
                           data-tp-count="{{ $sector->tp_count ?? 0 }}" data-de-count="{{ $sector->de_count ?? 0 }}" data-uf-count="{{ $sector->uf_count ?? 0 }}"
                           data-category="{{ $sector->category_label }}"
                           data-search="{{ $sector->name }} {{ $sector->blocks->pluck('name')->implode(' ') }}">
                            <h3>{{ $sector->name }}</h3>

                            <div class="directory-tags">
                                @forelse($sector->blocks as $block)
                                    <span class="directory-tag">{{ $block->name }}</span>
                                @empty
                                    <span class="directory-tag">No blocks</span>
                                @endforelse
                                <span class="directory-tag directory-tag-more" hidden>...</span>
                            </div>

                            <div class="card-stats" title="UF = Uploaded Files · DE = Data Entry · TP = Total Properties">
                                <a class="card-stat uf" href="{{ route('sectors.uploadedFolders', ['sector'=>$sector->heading_card ? 0 : $sector->id, 'heading'=>$sector->heading_card ? $sector->id : null]) }}">
                                    <span class="stat-abbr">UF</span>
                                    <span class="stat-num"><span data-directory-uf="{{ $sector->heading_card ? 'heading:' : 'sector:' }}{{ $sector->id }}">{{ $sector->uf_count === null ? '…' : number_format($sector->uf_count) }}</span></span>
                                </a>
                                <a href="{{ ($sector->heading_card ? route('sectors.directory', ['heading'=>$sector->id]) : route('sectors.properties', ['sector'=>$sector->id, 'block'=>0, 'all'=>1, 'completed'=>1])) }}" class="card-stat de">
                                    <span class="stat-abbr">DE</span>
                                    <span class="stat-num">{{ number_format($sector->de_count ?? 0) }}</span>
                                </a>
                                <a href="{{ ($sector->heading_card ? route('sectors.directory', ['heading'=>$sector->id]) : route('sectors.properties', ['sector'=>$sector->id, 'block'=>0, 'all'=>1])) }}" class="card-stat tp">
                                    <span class="stat-abbr">TP</span>
                                    <span class="stat-num">{{ number_format($sector->tp_count ?? 0) }}</span>
                                </a>
                            </div>

                            @if($sector->heading_card || $sector->has_named_blocks)
                            <a href="{{ route('sectors.directory', [$sector->heading_card ? 'heading' : 'sector'=>$sector->id]) }}" class="directory-card-action">
                                {{ $sector->heading_card ? 'View sectors' : 'View sector' }}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                            </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @else
            {{-- Sector selected: blocks sorted by properties_count desc; empty blocks lightened --}}
            <section class="directory-section" data-section="blocks">
                <div class="directory-grid">
                    @foreach($selectedSector->blocks as $block)
                        <article data-href="{{ route('sectors.properties', ['sector' => $selectedSector->id, 'block' => $block->id, 'block_ids' => implode(',', $block->block_ids ?? [$block->id]), 'all' => 1]) }}"
                           class="directory-card {{ (($block->properties_count ?? 0) > 0 || ($block->de_count ?? 0) > 0 || ($block->uf_count ?? 0) > 0) ? 'has-data' : 'no-data-card' }}"
                           data-tp-count="{{ $block->tp_count ?? 0 }}" data-de-count="{{ $block->de_count ?? 0 }}" data-uf-count="{{ $block->uf_count ?? 0 }}"
                           data-search="{{ $block->name }}">
                            <h3>{{ $block->name }}</h3>
                            <div class="directory-tags">
                                <span class="directory-tag">{{ $selectedSector->name }}</span>
                            </div>
                            <div class="card-stats card-stats--block" title="UF = Uploaded Files · DE = Data Entry">
                                <a class="card-stat uf" href="{{ route('sectors.uploadedFolders', ['sector'=>$selectedSector->id, 'block_ids'=>implode(',', $block->block_ids ?? [$block->id])]) }}"><span class="stat-abbr">UF</span><span class="stat-num"><span data-block-uf="{{ $block->id }}">{{ $block->uf_count === null ? '…' : number_format($block->uf_count) }}</span></span></a>
                                <a class="card-stat de" href="{{ route('sectors.properties', ['sector'=>$selectedSector->id, 'block'=>$block->id, 'block_ids'=>implode(',', $block->block_ids ?? [$block->id]), 'all'=>1, 'completed'=>1]) }}"><span class="stat-abbr">DE</span><span class="stat-num">{{ number_format($block->de_count ?? 0) }}</span></a>
                            </div>
                            <a href="{{ route('sectors.properties', ['sector'=>$selectedSector->id, 'block'=>$block->id, 'block_ids'=>implode(',', $block->block_ids ?? [$block->id]), 'all'=>1]) }}" class="directory-card-action">
                                View properties ({{ number_format($block->tp_count ?? 0) }})
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <p class="directory-empty" id="directoryEmpty" role="status"
           {{ ($selectedSector ? $selectedSector->blocks->isNotEmpty() : ($directoryCards ?? collect())->isNotEmpty()) ? 'hidden' : '' }}>
            {{ $selectedSector ? 'No blocks found in this sector.' : (!empty($selectedHeading) ? 'No sectors found in this heading.' : 'No headings found. Add a Heading Sector from the sidebar.') }}
        </p>
    </main>

    @if(!$selectedSector)
        <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.querySelector('.sector-directory');
            const searchBox = root.querySelector('.directory-search');
            root.addEventListener('click', function (event) {
                const card = event.target.closest('article[data-href]');
                if (card && !event.target.closest('a,button,input')) window.location.href = card.dataset.href;
            });
            function updateCardOrder() {
                root.querySelectorAll('.directory-grid').forEach(grid => {
                    const cards = [...grid.querySelectorAll(':scope > .directory-card')];
                    cards.forEach(card => {
                        const active = Number(card.dataset.tpCount || 0) > 0 || Number(card.dataset.deCount || 0) > 0 || Number(card.dataset.ufCount || 0) > 0;
                        card.classList.toggle('has-data', active);
                        card.classList.toggle('no-data-card', !active);
                    });
                    cards.sort((a, b) =>
                        Number(b.classList.contains('has-data')) - Number(a.classList.contains('has-data'))
                        || Number(b.dataset.ufCount || 0) - Number(a.dataset.ufCount || 0)
                        || Number(b.dataset.tpCount || 0) - Number(a.dataset.tpCount || 0)
                        || Number(b.dataset.deCount || 0) - Number(a.dataset.deCount || 0));
                    cards.forEach(card => grid.appendChild(card));
                });
            }
            updateCardOrder();
            async function loadDirectoryUploads() {
                const url = new URL(location.href);
                url.searchParams.set('counts', '1');
                try {
                    const response = await fetch(url, {headers:{Accept:'application/json'}});
                    if (!response.ok) return;
                    const data = await response.json();
                    root.querySelectorAll('[data-directory-uf]').forEach(el => {
                        const count = Number(data.cards[el.dataset.directoryUf] || 0);
                        el.textContent = count.toLocaleString();
                        el.closest('.directory-card').dataset.ufCount = String(count);
                    });
                    root.querySelectorAll('[data-directory-uf-total]').forEach(el => el.textContent = data.total === null ? '—' : Number(data.total).toLocaleString());
                    updateCardOrder();
                } catch (error) {}
            }
            @if(!$selectedSector)
            loadDirectoryUploads();
            @endif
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

            @if($selectedSector)
                fetch(@json(route('sectors.directory', ['sector'=>$selectedSector->id,'counts'=>1])), {headers:{Accept:'application/json'}})
                    .then(response => { if (!response.ok) throw new Error('Counts unavailable'); return response.json(); })
                    .then(data => { root.querySelectorAll('[data-block-uf]').forEach(el => { const count = Number(data.blocks[el.dataset.blockUf] || 0); el.textContent = count.toLocaleString(); el.closest('.directory-card').dataset.ufCount = String(count); if (count > 0) { const card = el.closest('.directory-card'); card.classList.add('has-data'); card.classList.remove('no-data-card'); } }); updateCardOrder(); })
                    .catch(() => { root.querySelectorAll('[data-block-uf]').forEach(el => { el.textContent = '—'; el.title = 'Uploaded file count unavailable. Refresh to retry.'; }); });
                const blockCards = [...root.querySelectorAll('[data-section="blocks"] [data-search]')];
                search.addEventListener('input', () => {
                    const term = search.value.trim().toLocaleLowerCase();
                    let visible = 0;
                    blockCards.forEach(card => {
                        card.hidden = !card.dataset.search.toLocaleLowerCase().includes(term);
                        if (!card.hidden) visible++;
                    });
                    const empty = root.querySelector('#directoryEmpty');
                    empty.textContent = term ? 'No matching blocks found.' : 'No blocks found in this sector.';
                    empty.hidden = visible > 0;
                });
            @endif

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
                        if ($selSector) $selSector.val('').trigger('change');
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

                // Category cards filtering (All / D Sectors / F & G Sectors ...)
                const catButtons = [...root.querySelectorAll('[data-category-filter]')];
                let activeCategory = 'All';

                function applyFilters() {
                    const term = search ? search.value.trim().toLocaleLowerCase() : '';
                    let visible = 0;
                    root.querySelectorAll('.directory-section [data-search]').forEach(card => {
                        const matchesCat = activeCategory === 'All' || card.dataset.category === activeCategory;
                        const matchesTerm = !term || card.dataset.search.toLocaleLowerCase().includes(term);
                        card.hidden = !(matchesCat && matchesTerm);
                        if (!card.hidden) visible++;
                    });
                    const emptyEl = root.querySelector('#directoryEmpty');
                    if (emptyEl) emptyEl.hidden = visible > 0;
                    fitTags();
                }

                catButtons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        activeCategory = btn.dataset.categoryFilter;
                        catButtons.forEach(b => b.setAttribute('aria-pressed', String(b === btn)));
                        applyFilters();
                    });
                });

                if (search) {
                    search.addEventListener('input', applyFilters);
                }
                window.__sectorApplyFilters = applyFilters;
            @endif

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
                        if (overflowed) { tag.hidden = true; return; }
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

            let refreshingDirectory = false;
            async function refreshDirectory() {
                if (document.hidden || refreshingDirectory) return;
                refreshingDirectory = true;
                try {
                    const response = await fetch(location.href, {cache:'no-store'});
                    if (!response.ok || response.redirected) return;
                    const fresh = new DOMParser().parseFromString(await response.text(),'text/html');
                    root.querySelectorAll('.directory-card').forEach(card => {
                        const other = [...fresh.querySelectorAll('.directory-card')].find(item => (item.getAttribute('data-card-key') || item.getAttribute('data-href')) === (card.getAttribute('data-card-key') || card.getAttribute('data-href')));
                        if (!other) return;
                        card.dataset.tpCount = other.dataset.tpCount || '0';
                        card.dataset.deCount = other.dataset.deCount || '0';
                        card.querySelectorAll('.stat-num,.directory-card-action').forEach((el,i) => {
                            const replacement = other.querySelectorAll('.stat-num,.directory-card-action')[i];
                            if (replacement && !replacement.querySelector('[data-block-uf],[data-directory-uf]')) el.innerHTML = replacement.innerHTML;
                        });
                    });
                    const values = fresh.querySelectorAll('.summary-value');
                    root.querySelectorAll('.summary-value').forEach((el,i) => { if(values[i] && !el.querySelector('[data-directory-uf-total]')) el.textContent=values[i].textContent; });
                    @if($selectedSector)
                    const result = await fetch(@json(route('sectors.directory',['sector'=>$selectedSector->id,'counts'=>1])));
                    if(result.ok) { const data=await result.json();root.querySelectorAll('[data-block-uf]').forEach(el => { const count = Number(data.blocks[el.dataset.blockUf] || 0); el.textContent = count.toLocaleString(); el.closest('.directory-card').dataset.ufCount = String(count); if (count > 0) { const card = el.closest('.directory-card'); card.classList.add('has-data'); card.classList.remove('no-data-card'); } }); updateCardOrder(); }
                    @endif
                    @if(!$selectedSector)
                    await loadDirectoryUploads();
                    @endif
                    updateCardOrder();
                } catch(error) {} finally { refreshingDirectory=false; }
            }
            setInterval(refreshDirectory,15000);
            document.addEventListener('visibilitychange',()=>{if(!document.hidden) refreshDirectory();});
            window.addEventListener('resize', fitTags);
            fitTags();
        });
    </script>
</x-app-layout>