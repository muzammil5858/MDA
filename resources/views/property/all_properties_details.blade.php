<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sectors Overview
        </h2>
    </x-slot>

    @php
        // Sectors with properties first, empty sectors at the bottom.
        // The original order is kept inside each group.
        $sectors = collect($sectors)
            ->sortBy(fn ($sector) => $sector->total > 0 ? 0 : 1)
            ->values();
    @endphp

    <style>
        .sector-page {
            --card: #fff;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #1e6b52;
            --primary-soft: #e3f3ec;
            --border: #e5e7eb;
            color: var(--text);
        }

        .sector-page * {
            box-sizing: border-box;
        }

        .sector-page .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        .sector-page .sub {
            color: var(--muted);
            margin: 0 0 24px;
        }

        /* Plot Search */
        .sector-page .plot-search {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .sector-page .plot-search label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .sector-page .plot-search select,
        .sector-page .plot-search input {
            width: 100%;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 36px 0 12px;
            font: inherit;
            font-size: 14px;
            background-color: #fff;
        }

        .sector-page .plot-search input {
            padding-right: 12px;
        }

        .sector-page .plot-search select:focus,
        .sector-page .plot-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .sector-page .plot-search select:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
        }

        .sector-page .search-btn {
            height: 42px;
            border: 0;
            border-radius: 8px;
            padding: 0 24px;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .sector-page .search-btn:hover {
            filter: brightness(1.1);
        }

        /* Sector Grid */
        .sector-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        @media (max-width: 1100px) {
            .sector-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 800px) {
            .sector-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sector-page .plot-search {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 520px) {
            .sector-grid {
                grid-template-columns: 1fr;
            }

            .sector-page .plot-search {
                grid-template-columns: 1fr;
            }
        }

        /* Sector Card */
        .sector-card {
            background: var(--card);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            cursor: pointer;
            text-align: left;
            font: inherit;
            color: inherit;
            transition:
                transform .15s,
                box-shadow .15s,
                border-color .15s;
        }

        .sector-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            border-color: var(--primary);
        }

        .sector-name {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 6px;
        }

        .count-row {
            display: flex;
            align-items: baseline;
            gap: 6px;
        }

        .count {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
        }

        .count-label {
            color: var(--muted);
            font-size: 12px;
        }

        .sector-card:disabled,
        .sector-card.disabled {
            background: #f3f4f6;
            border-color: var(--border);
            cursor: not-allowed;
            opacity: .6;
            transform: none;
            box-shadow: none;
        }

        .sector-card:disabled .count {
            color: #9ca3af;
        }

        /* Modal */
        .sector-modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(17, 24, 39, .55);
        }

        .sector-modal.show {
            display: flex;
        }

        .modal-box {
            background: var(--card);
            border-radius: 14px;
            width: 100%;
            max-width: 960px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
            animation: popIn .18s ease-out;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.97);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .modal-panel {
            display: none;
            flex-direction: column;
            min-height: 0;
        }

        .modal-panel.active {
            display: flex;
        }

        .modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .modal-head h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .modal-head .total {
            color: var(--muted);
            font-size: 13px;
            font-weight: 400;
            margin-left: 8px;
        }

        .close-btn {
            border: 0;
            background: transparent;
            font-size: 26px;
            line-height: 1;
            cursor: pointer;
            color: var(--muted);
            padding: 0 6px;
        }

        .close-btn:hover {
            color: var(--text);
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
        }

        /* Blocks */
        .block-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 12px;
        }

        .block-item {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font: inherit;
            color: inherit;
            text-align: left;
            cursor: pointer;
            transition:
                border-color .15s,
                background .15s;
            text-decoration: none;
        }

        .block-item:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            text-decoration: none;
            color: inherit;
        }

        .block-item.disabled {
            cursor: not-allowed;
            opacity: .55;
            background: #f3f4f6;
        }

        .block-item strong {
            font-size: 15px;
        }

        .badge {
            background: var(--primary);
            color: #fff;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge.zero {
            background: #9ca3af;
        }

        .empty {
            color: var(--muted);
        }
    </style>


    <div class="sector-page">

        <div class="container">

            {{-- =========================
                 PLOT SEARCH
            ========================== --}}
            <form class="plot-search"
                  id="plotSearch"
                  method="GET"
                  action="{{ route('sectors.properties', ['sector' => 0, 'block' => 0]) }}">

                <div>
                    <label for="searchSector">Sector</label>

                    <select id="searchSector" name="sector">
                        <option value="">All sectors</option>

                        @foreach ($sectors as $sector)
                            @continue($sector->total == 0)

                            <option value="{{ $sector->id }}">
                                {{ $sector->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="searchBlock">Block</label>

                    <select id="searchBlock" name="block" disabled>
                        <option value="">All blocks</option>
                    </select>
                </div>

                <div>
                    <label for="searchPlot">Plot No</label>

                    <input type="text"
                           id="searchPlot"
                           name="plot_no"
                           placeholder="Enter plot no"
                           autocomplete="off"
                           required>
                </div>

                <button type="submit" class="search-btn">
                    Search
                </button>

            </form>

            {{-- Block options for each sector --}}
            @foreach ($sectors as $sector)

                @continue($sector->total == 0)

                <template id="blocks-{{ $sector->id }}">

                    @foreach ($sector->blocks as $block)

                        @continue($block->total_properties == 0)

                        <option value="{{ $block->block_id }}">
                            {{ $block->block_name }}
                        </option>

                    @endforeach

                </template>

            @endforeach


            <p class="sub">
                Click a sector to see its blocks, then click a block
                to open its list of properties.
            </p>


            {{-- =========================
                 SECTORS
            ========================== --}}
            <div class="sector-grid">

                @forelse ($sectors as $sector)

                    <button type="button"
                            class="sector-card {{ $sector->total == 0 ? 'disabled' : '' }}"
                            data-target="sector-{{ $sector->id }}"
                            @disabled($sector->total == 0)>

                        <p class="sector-name">
                            {{ $sector->name }}
                        </p>

                        <div class="count-row">

                            <span class="count">
                                {{ number_format($sector->total) }}
                            </span>

                            <span class="count-label">
                                Properties
                            </span>

                        </div>

                    </button>

                @empty

                    <p class="empty">
                        No sectors found.
                    </p>

                @endforelse

            </div>

        </div>


        {{-- =========================
             SECTOR MODAL
        ========================== --}}
        <div class="sector-modal"
             id="sectorModal"
             aria-hidden="true">

            <div class="modal-box"
                 role="dialog"
                 aria-modal="true">


                {{-- =========================
                     BLOCKS
                ========================== --}}
                @foreach ($sectors as $sector)

                    @continue($sector->total == 0)

                    <div class="modal-panel sector-panel"
                         id="sector-{{ $sector->id }}"
                         data-sector-name="{{ $sector->name }}">

                        {{-- Modal Header --}}
                        <div class="modal-head">

                            <h2>

                                {{ $sector->name }}

                                <span class="total">
                                    {{ number_format($sector->total) }}
                                    properties
                                </span>

                            </h2>

                            <button type="button"
                                    class="close-btn"
                                    aria-label="Close">

                                &times;

                            </button>

                        </div>


                        {{-- Modal Body --}}
                        <div class="modal-body">

                            @if ($sector->blocks->isEmpty())

                                <p class="empty">
                                    No blocks in this sector.
                                </p>

                            @else

                                <div class="block-grid">

                                    @foreach ($sector->blocks as $block)

                                        {{-- =========================
                                             BLOCK WITH ZERO PROPERTIES
                                        ========================== --}}
                                        @if ($block->total_properties == 0)

                                            <span class="block-item disabled">

                                                <strong>
                                                    {{ $block->block_name }}
                                                </strong>

                                                <span class="badge zero">
                                                    0
                                                </span>

                                            </span>

                                        {{-- =========================
                                             BLOCK WITH PROPERTIES
                                        ========================== --}}
                                        @else

                                            <a class="block-item"
                                               href="{{ route('sectors.properties', [
                                                   'sector' => $sector->id,
                                                   'block' => $block->block_id
                                               ]) }}">

                                                <strong>
                                                    {{ $block->block_name }}
                                                </strong>

                                                <span class="badge">
                                                    {{ number_format($block->total_properties) }}
                                                </span>

                                            </a>

                                        @endif

                                    @endforeach

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    {{-- =========================
         JAVASCRIPT
    ========================== --}}
    <script>

        (function () {

            /* =========================
               SECTOR MODAL
            ========================== */
            const modal = document.getElementById('sectorModal');
            const panels = modal.querySelectorAll('.sector-panel');

            function openModal(id) {

                panels.forEach(function (panel) {
                    panel.classList.toggle('active', panel.id === id);
                });

                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {

                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            // Sector click
            document
                .querySelectorAll('.sector-card:not(:disabled)')
                .forEach(function (card) {

                    card.addEventListener('click', function () {
                        openModal(card.dataset.target);
                    });

                });

            // Close buttons
            modal.querySelectorAll('.close-btn').forEach(function (btn) {
                btn.addEventListener('click', closeModal);
            });

            // Close when clicking outside the modal
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            // Close with ESC
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });


            /* =========================
               PLOT SEARCH
            ========================== */
            const sectorSelect = document.getElementById('searchSector');
            const blockSelect = document.getElementById('searchBlock');

            // Load the blocks of the selected sector
            function fillBlocks() {

                blockSelect.length = 1; // keep only "All blocks"

                const template = sectorSelect.value
                    ? document.getElementById('blocks-' + sectorSelect.value)
                    : null;

                if (template) {
                    blockSelect.appendChild(template.content.cloneNode(true));
                }

                blockSelect.value = '';
                blockSelect.disabled = !template;
            }

            sectorSelect.addEventListener('change', fillBlocks);

            // Keeps the dropdowns correct after using the Back button
            window.addEventListener('pageshow', fillBlocks);

        })();

    </script>

</x-app-layout>
