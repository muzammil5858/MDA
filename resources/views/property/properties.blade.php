<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Properties') }}
        </h2>
    </x-slot>


    {{-- =========================================================
        CSS
    ========================================================== --}}

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet"
          href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('dist/css/adminlte.min.css') }}">


    <style>

        .property-page label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .property-page .form-control {
            font-size: 13px;
        }

        .property-page table th,
        .property-page table td {
            vertical-align: middle !important;
            white-space: nowrap;
        }

        .property-page table th {
            font-size: 13px;
        }

        .property-page table td {
            font-size: 13px;
        }

        .view-detail-icon {
            font-size: 18px;
            cursor: pointer;
        }

        .view-detail-icon:hover {
            opacity: 0.75;
        }

        .selected-filter {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            margin-bottom: 15px;
        }

        .selected-filter span {
            margin-right: 25px;
            font-size: 13px;
        }

        .selected-filter strong {
            color: #343a40;
        }

        .dataTables_wrapper .dataTables_filter input {
            margin-left: 5px;
            height: 32px;
        }

        .dataTables_wrapper .dataTables_length select {
            height: 32px;
        }

    </style>


    <div class="py-12 property-page">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">

                    <div class="card">


                        {{-- =================================================
                            HEADER
                        ================================================== --}}

                        <div class="card-header">

                            <div class="d-flex justify-content-between align-items-center">

                                <div>

                                    <h3 class="mb-1">
                                        Properties
                                    </h3>

                                    <small class="text-muted">
                                        View and search property records
                                    </small>

                                </div>


                                <a href="{{ route('allProperties') }}"
                                   class="btn btn-secondary btn-sm">

                                    <i class="fa fa-arrow-left"></i>
                                    Back

                                </a>

                            </div>

                        </div>


                        <div class="card-body">


                            {{-- =================================================
                                SUCCESS MESSAGE
                            ================================================== --}}

                            @if(session('success'))

                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>

                            @endif


                            {{-- =================================================
                                CURRENT SELECTION
                            ================================================== --}}

                            @if($sectorRow || $blockRow || $subBlockRow)

                                <div class="selected-filter">

                                    @if($sectorRow)

                                        <span>
                                            <strong>Sector:</strong>
                                            {{ $sectorRow->name }}
                                        </span>

                                    @endif


                                    @if($blockRow)

                                        <span>
                                            <strong>Block:</strong>
                                            {{ $blockRow->name }}
                                        </span>

                                    @endif


                                    @if($subBlockRow)

                                        <span>
                                            <strong>Sub Block:</strong>
                                            {{ $subBlockRow->name }}
                                        </span>

                                    @endif

                                </div>

                            @endif


                            {{-- =================================================
                                FILTER FORM
                                ONLY SECTOR / BLOCK / SUB BLOCK
                            ================================================== --}}

                            <form method="GET"
                                  id="propertyFilterForm"
                                  class="mb-4"
                                  action="{{ route('sectors.properties', [
                                      'sector' => $sectorRow ? $sectorRow->id : 0,
                                      'block' => $blockRow ? $blockRow->id : 0,
                                  ]) }}">


                                <div class="row">


                                    {{-- =================================================
                                        SECTOR
                                    ================================================== --}}

                                    <div class="col-md-3 mb-3">

                                        <label for="sector_id">
                                            Sector
                                        </label>

                                        <select name="sector_id"
                                                id="sector_id"
                                                class="form-control form-control-sm">

                                        </select>

                                    </div>


                                    {{-- =================================================
                                        BLOCK
                                    ================================================== --}}

                                    <div class="col-md-3 mb-3">

                                        <label for="block_id">
                                            Block
                                        </label>

                                        <select name="block_id"
                                                id="block_id"
                                                class="form-control form-control-sm">

                                        </select>

                                    </div>


                                    {{-- =================================================
                                        SUB BLOCK
                                    ================================================== --}}

                                    <div class="col-md-3 mb-3">

                                        <label for="sub_block_id">
                                            Sub Block
                                        </label>

                                        <select name="sub_block_id"
                                                id="sub_block_id"
                                                class="form-control form-control-sm">

                                        </select>

                                    </div>


                                    {{-- =================================================
                                        BUTTONS
                                    ================================================== --}}

                                    <div class="col-md-3 mb-3 d-flex align-items-end">

                                        <button type="submit"
                                                class="btn btn-primary btn-sm mr-2">

                                            <i class="fa fa-search"></i>
                                            Filter

                                        </button>


                                        <a href="{{ route('allProperties') }}"
                                           class="btn btn-outline-secondary btn-sm">

                                            Reset

                                        </a>

                                    </div>

                                </div>

                            </form>


                            {{-- =================================================
                                PROPERTY TABLE
                            ================================================== --}}

                            <div class="table-responsive">

                                <table id="example1"
                                       class="table table-bordered table-striped text-center">

                                    <thead>

                                        <tr>

                                            <th style="width:50px;">
                                                #
                                            </th>

                                            <th>
                                                Applicant Name
                                            </th>

                                            <th>
                                                Application No
                                            </th>

                                            <th>
                                                Plot No
                                            </th>

                                            <th>
                                                Sector
                                            </th>

                                            <th>
                                                Block
                                            </th>

                                            <th>
                                                Sub Block
                                            </th>

                                            <th style="width:70px;">
                                                Action
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

                                        @foreach($data as $dat)

                                            <tr>

                                                {{-- =================================================
                                                    SERIAL
                                                ================================================== --}}

                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>


                                                {{-- =================================================
                                                    APPLICANT NAME
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->applicant_name ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    APPLICATION NO
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->application_no ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    PLOT NO
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->plot_no ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    SECTOR
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->sector->name ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    BLOCK
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->block->name ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    SUB BLOCK
                                                ================================================== --}}

                                                <td>
                                                    {{ $dat->subBlock->name ?? 'N/A' }}
                                                </td>


                                                {{-- =================================================
                                                    VIEW DETAIL ONLY
                                                ================================================== --}}

                                                <td>

                                                    <a href="{{ route('formDetail', $dat->id) }}"
                                                       data-toggle="tooltip"
                                                       data-placement="top"
                                                       title="View Detail">

                                                        <i class="fa fa-eye text-info view-detail-icon"></i>

                                                    </a>

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        JAVASCRIPT LIBRARIES
    ========================================================== --}}

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>


    {{-- =========================================================
        DATATABLE
        NATURAL PLOT NUMBER SORTING
    ========================================================== --}}

    <script>

        $(function () {


            /*
            |--------------------------------------------------------------------------
            | Get Plot Number
            |--------------------------------------------------------------------------
            |
            | Converts:
            |
            | 1       -> number 1, suffix ''
            | 1-A     -> number 1, suffix 'A'
            | 1-G     -> number 1, suffix 'G'
            | 10      -> number 10, suffix ''
            | 103-A   -> number 103, suffix 'A'
            |
            |--------------------------------------------------------------------------
            */

            function getPlotValue(data) {

                // Remove any HTML
                data = $('<div>')
                    .html(data)
                    .text()
                    .trim();


                // Empty / N/A
                if (
                    !data ||
                    data.toUpperCase() === 'N/A'
                ) {

                    return {

                        number: Number.MAX_SAFE_INTEGER,

                        suffix: ''

                    };

                }


                /*
                |--------------------------------------------------------------------------
                | Match Plot Number
                |--------------------------------------------------------------------------
                */

                let match =
                    data.match(/^(\d+)(?:-(.*))?$/);


                if (match) {

                    return {

                        number: parseInt(
                            match[1],
                            10
                        ),

                        suffix: match[2]
                            ? match[2].toUpperCase()
                            : ''

                    };

                }


                /*
                |--------------------------------------------------------------------------
                | Unknown format
                |--------------------------------------------------------------------------
                */

                return {

                    number: Number.MAX_SAFE_INTEGER,

                    suffix: data.toUpperCase()

                };

            }


            /*
            |--------------------------------------------------------------------------
            | Natural Plot Sorting
            |--------------------------------------------------------------------------
            */

            $.fn.dataTable.ext.type.order['plot-natural-asc'] =
                function (a, b) {


                    let plotA =
                        getPlotValue(a);


                    let plotB =
                        getPlotValue(b);


                    /*
                    |--------------------------------------------------------------------------
                    | Compare numeric part
                    |--------------------------------------------------------------------------
                    */

                    if (
                        plotA.number !==
                        plotB.number
                    ) {

                        return (
                            plotA.number -
                            plotB.number
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Plain number comes before suffix
                    |--------------------------------------------------------------------------
                    |
                    | Example:
                    |
                    | 1
                    | 1-A
                    | 1-G
                    |
                    |--------------------------------------------------------------------------
                    */

                    if (
                        plotA.suffix === '' &&
                        plotB.suffix !== ''
                    ) {

                        return -1;

                    }


                    if (
                        plotA.suffix !== '' &&
                        plotB.suffix === ''
                    ) {

                        return 1;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Compare suffix
                    |--------------------------------------------------------------------------
                    |
                    | A -> B -> C -> G
                    |--------------------------------------------------------------------------
                    */

                    return plotA.suffix.localeCompare(
                        plotB.suffix,
                        undefined,
                        {
                            numeric: true,
                            sensitivity: 'base'
                        }
                    );

                };


            /*
            |--------------------------------------------------------------------------
            | DataTable
            |--------------------------------------------------------------------------
            */

            $("#example1").DataTable({

                responsive: true,

                lengthChange: true,

                autoWidth: false,

                pageLength: 25,


                /*
                |--------------------------------------------------------------------------
                | Default Sort
                |--------------------------------------------------------------------------
                |
                | Column 3 = Plot No
                |--------------------------------------------------------------------------
                */

                order: [
                    [3, 'asc']
                ],


                columnDefs: [


                    /*
                    |--------------------------------------------------------------------------
                    | Serial Number
                    |--------------------------------------------------------------------------
                    */

                    {

                        targets: 0,

                        orderable: false,

                        searchable: false

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Plot No
                    |--------------------------------------------------------------------------
                    */

                    {

                        targets: 3,

                        type: 'plot-natural'

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Action
                    |--------------------------------------------------------------------------
                    */

                    {

                        targets: 7,

                        orderable: false,

                        searchable: false

                    }

                ],


                language: {

                    search: "Search:",

                    searchPlaceholder:
                        "Search properties...",

                    emptyTable:
                        "No properties found."

                }

            });


            /*
            |--------------------------------------------------------------------------
            | Tooltip
            |--------------------------------------------------------------------------
            */

            $('[data-toggle="tooltip"]').tooltip();

        });

    </script>


    {{-- =========================================================
        SECTOR / BLOCK / SUB BLOCK DROPDOWNS
    ========================================================== --}}

    <script>

        (function () {


            /*
            |--------------------------------------------------------------------------
            | Data from Laravel
            |--------------------------------------------------------------------------
            */

            const sectors =
                @json($sectors);

            const blocks =
                @json($blocks);

            const subBlocks =
                @json($subBlocks);


            /*
            |--------------------------------------------------------------------------
            | Elements
            |--------------------------------------------------------------------------
            */

            const selSector =
                document.getElementById(
                    'sector_id'
                );

            const selBlock =
                document.getElementById(
                    'block_id'
                );

            const selSubBlock =
                document.getElementById(
                    'sub_block_id'
                );


            const form =
                document.getElementById(
                    'propertyFilterForm'
                );


            /*
            |--------------------------------------------------------------------------
            | Selected values
            |--------------------------------------------------------------------------
            */

            const selectedSector =
                @json($sectorRow?->id);

            const selectedBlock =
                @json($blockRow?->id);

            const selectedSubBlock =
                @json(request('sub_block_id'));


            /*
            |--------------------------------------------------------------------------
            | Fill Select
            |--------------------------------------------------------------------------
            */

            function fillSelect(
                select,
                items,
                parentKey,
                parentValue,
                selectedValue,
                placeholder
            ) {


                select.innerHTML = '';


                /*
                |--------------------------------------------------------------------------
                | Placeholder
                |--------------------------------------------------------------------------
                */

                select.add(
                    new Option(
                        placeholder,
                        ''
                    )
                );


                /*
                |--------------------------------------------------------------------------
                | Filter items
                |--------------------------------------------------------------------------
                */

                items
                    .filter(function (item) {


                        if (
                            !parentKey ||
                            !parentValue
                        ) {

                            return true;

                        }


                        return String(
                            item[parentKey]
                        ) === String(
                            parentValue
                        );

                    })
                    .forEach(function (item) {


                        const option =
                            new Option(
                                item.name,
                                item.id
                            );


                        /*
                        |--------------------------------------------------------------------------
                        | Select current value
                        |--------------------------------------------------------------------------
                        */

                        if (
                            String(item.id) ===
                            String(selectedValue)
                        ) {

                            option.selected =
                                true;

                        }


                        select.add(option);

                    });

            }


            /*
            |--------------------------------------------------------------------------
            | Sub Blocks For Current Selection
            |--------------------------------------------------------------------------
            |
            | Block selected   -> sub blocks of that block
            | Only sector      -> sub blocks of all blocks in that sector
            | Nothing selected -> all sub blocks
            |
            */

            function availableSubBlocks(sectorId, blockId) {

                if (blockId || !sectorId) {
                    return subBlocks;
                }

                const blockIds = blocks
                    .filter(function (block) {
                        return String(block.sector_id) === String(sectorId);
                    })
                    .map(function (block) {
                        return String(block.id);
                    });

                return subBlocks.filter(function (subBlock) {
                    return blockIds.includes(String(subBlock.block_id));
                });

            }


            /*
            |--------------------------------------------------------------------------
            | Initial Sector
            |--------------------------------------------------------------------------
            */

            fillSelect(

                selSector,

                sectors,

                null,

                null,

                selectedSector,

                'All Sectors'

            );


            /*
            |--------------------------------------------------------------------------
            | Initial Block
            |--------------------------------------------------------------------------
            */

            fillSelect(

                selBlock,

                blocks,

                'sector_id',

                selectedSector,

                selectedBlock,

                'All Blocks'

            );


            /*
            |--------------------------------------------------------------------------
            | Initial Sub Block
            |--------------------------------------------------------------------------
            */

            fillSelect(

                selSubBlock,

                availableSubBlocks(selectedSector, selectedBlock),

                'block_id',

                selectedBlock,

                selectedSubBlock,

                'All Sub Blocks'

            );


            /*
            |--------------------------------------------------------------------------
            | Sector Change
            |--------------------------------------------------------------------------
            */

            selSector.addEventListener(
                'change',
                function () {


                    const sectorId =
                        this.value;


                    /*
                    |--------------------------------------------------------------------------
                    | Reload Blocks
                    |--------------------------------------------------------------------------
                    */

                    fillSelect(

                        selBlock,

                        blocks,

                        'sector_id',

                        sectorId,

                        '',

                        'All Blocks'

                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Clear Sub Blocks
                    |--------------------------------------------------------------------------
                    */

                    fillSelect(

                        selSubBlock,

                        availableSubBlocks(sectorId, ''),

                        'block_id',

                        '',

                        '',

                        'All Sub Blocks'

                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Block Change
            |--------------------------------------------------------------------------
            */

            selBlock.addEventListener(
                'change',
                function () {


                    const blockId =
                        this.value;


                    /*
                    |--------------------------------------------------------------------------
                    | Load Sub Blocks
                    |--------------------------------------------------------------------------
                    */

                    fillSelect(

                        selSubBlock,

                        availableSubBlocks(selSector.value, blockId),

                        'block_id',

                        blockId,

                        '',

                        'All Sub Blocks'

                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Form Submit
            |--------------------------------------------------------------------------
            */

            form.addEventListener(
                'submit',
                function () {


                    /*
                    |--------------------------------------------------------------------------
                    | Nothing selected = 0 = show all
                    |--------------------------------------------------------------------------
                    */

                    const sectorId =
                        selSector.value || 0;

                    const blockId =
                        selBlock.value || 0;


                    /*
                    |--------------------------------------------------------------------------
                    | Build Route
                    |--------------------------------------------------------------------------
                    |
                    | /properties/sectors/{sector}/blocks/{block}/properties
                    |
                    |--------------------------------------------------------------------------
                    */

                    form.action =
                        "{{ url('/properties/sectors') }}/" +
                        sectorId +
                        "/blocks/" +
                        blockId +
                        "/properties";

                }

            );

        })();

    </script>


</x-app-layout>
