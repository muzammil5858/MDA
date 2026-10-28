
<x-app-layout>
    <x-slot name="header">
        <div class="qa-page-heading">
            <div>
                <h2>MDA QA Property List</h2>
                <p>Review property records and quality assurance status.</p>
            </div>
        </div>
    </x-slot>

    {{-- DataTables CSS --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        /* =========================================
           CENTRAL COLOR PALETTE
           Change colors here for this screen.
        ========================================== */
        :root {
            --qa-primary: #0f2d59;
            --qa-primary-hover: #17447f;
            --qa-accent: #f5a623;
            --qa-page-bg: #f3f6fb;
            --qa-card-bg: #ffffff;
            --qa-text: #243247;
            --qa-muted: #718096;
            --qa-border: #e1e8f0;
            --qa-success: #16845b;
            --qa-success-bg: #e7f7ef;
            --qa-warning: #986800;
            --qa-warning-bg: #fff4d6;
            --qa-danger: #bd3434;
            --qa-danger-bg: #fff0f0;
            --qa-info-bg: #edf4ff;
            --qa-radius: 12px;
            --qa-shadow: 0 5px 22px rgba(15, 45, 89, .07);
        }

        .qa-page {
            background: var(--qa-page-bg);
            min-height: 70vh;
            padding: 26px 0 40px;
            color: var(--qa-text);
        }

        .qa-page,
        .qa-page * {
            box-sizing: border-box;
        }

        .qa-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .qa-page-heading h2 {
            color: var(--qa-primary);
            font-size: 22px;
            font-weight: 750;
            margin: 0;
        }

        .qa-page-heading p {
            color: var(--qa-muted);
            font-size: 13px;
            margin: 5px 0 0;
        }

        .qa-container {
            width: 100%;
            max-width: 1600px;
            margin: auto;
            padding: 0 24px;
        }

        .qa-card {
            background: var(--qa-card-bg);
            border: 1px solid var(--qa-border);
            border-radius: var(--qa-radius);
            box-shadow: var(--qa-shadow);
            overflow: hidden;
        }

        .qa-card-header {
            background: var(--qa-primary);
            color: #fff;
            padding: 22px 24px;
        }

        .qa-card-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .qa-card-header h3 {
            color: #fff;
            font-size: 20px;
            font-weight: 750;
            margin: 0;
        }

        .qa-card-subtitle {
            color: rgba(255, 255, 255, .76);
            font-size: 13px;
            margin: 6px 0 0;
        }

        .qa-header-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .13);
            font-size: 20px;
            margin-right: 12px;
        }

        .qa-header-title {
            display: flex;
            align-items: center;
        }

        .qa-blocks-section {
            margin-top: 20px;
            padding-top: 17px;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .qa-section-label {
            color: #fff;
            font-size: 12px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 10px;
        }

        .qa-blocks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 12px;
        }

        .qa-sector-card {
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 9px;
            padding: 12px 14px;
            min-width: 0;
        }

        .qa-sector-name {
            color: #fff;
            font-size: 13px;
            font-weight: 750;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .qa-sector-blocks {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .qa-block-chip {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .qa-content {
            padding: 24px;
        }

        .qa-alert {
            border-radius: 8px;
            padding: 13px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .qa-alert-success {
            color: var(--qa-success);
            background: var(--qa-success-bg);
            border: 1px solid #c4ebd6;
        }

        .qa-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        #example1 {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0 !important;
        }

        #example1 thead th {
            background: #edf2f8;
            color: var(--qa-primary);
            border-bottom: 1px solid var(--qa-border);
            border-top: 0;
            padding: 14px 12px;
            font-size: 12px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .35px;
            white-space: nowrap;
            vertical-align: middle;
        }

        #example1 tbody td {
            color: var(--qa-text);
            border-color: var(--qa-border);
            padding: 13px 12px;
            font-size: 13px;
            vertical-align: middle;
        }

        #example1 tbody tr:hover {
            background: #f7faff;
        }

        .qa-cell-primary {
            font-weight: 700;
            color: var(--qa-primary);
        }

        .qa-status-badge {
            display: inline-block;
            max-width: 180px;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 750;
            line-height: 1.45;
            white-space: normal;
            overflow-wrap: anywhere;
            text-align: center;
        }

        .qa-status-done {
            background: var(--qa-success-bg);
            color: var(--qa-success);
        }

        .qa-status-pending {
            background: var(--qa-warning-bg);
            color: var(--qa-warning);
        }

        .qa-status-issue {
            background: var(--qa-danger-bg);
            color: var(--qa-danger);
        }

        .qa-date {
            white-space: nowrap;
            color: var(--qa-muted);
        }

        .qa-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: var(--qa-info-bg);
            color: var(--qa-primary);
            border: 1px solid #d7e5fc;
            border-radius: 8px;
            text-decoration: none;
            transition: .2s ease;
        }

        .qa-view-btn:hover {
            background: var(--qa-primary);
            color: #fff;
            text-decoration: none;
            transform: translateY(-1px);
        }

        .qa-empty {
            text-align: center;
            color: var(--qa-muted);
            padding: 35px 16px !important;
        }

        /* DataTables search and pagination */
        .dataTables_wrapper {
            color: var(--qa-text);
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 18px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--qa-border);
            border-radius: 8px;
            padding: 8px 11px;
            margin-left: 8px;
            outline: none;
            max-width: 100%;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--qa-primary);
            box-shadow: 0 0 0 3px rgba(15, 45, 89, .1);
        }

        .dataTables_wrapper .dataTables_info {
            color: var(--qa-muted);
            padding-top: 16px;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 12px;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 4px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 7px 11px !important;
            margin: 0 !important;
            border: 1px solid var(--qa-border) !important;
            border-radius: 7px !important;
            color: var(--qa-primary) !important;
            background: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--qa-primary) !important;
            border-color: var(--qa-primary) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--qa-info-bg) !important;
            border-color: #cbdcf5 !important;
            color: var(--qa-primary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .45;
            cursor: not-allowed !important;
        }

        .dataTables_wrapper .dataTables_paginate .ellipsis {
            padding: 7px 4px;
        }

        @media (max-width: 767px) {
            .qa-page {
                padding: 14px 0 24px;
            }

            .qa-container {
                padding: 0 12px;
            }

            .qa-page-heading h2 {
                font-size: 19px;
            }

            .qa-card-header {
                padding: 17px;
            }

            .qa-card-header h3 {
                font-size: 17px;
            }

            .qa-content {
                padding: 14px;
            }

            .qa-header-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
                margin-right: 9px;
            }

            .qa-blocks-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .dataTables_wrapper .dataTables_filter {
                float: none;
                width: 100%;
                text-align: left;
            }

            .dataTables_wrapper .dataTables_filter label {
                display: block;
            }

            .dataTables_wrapper .dataTables_filter input {
                display: block;
                width: 100%;
                margin: 8px 0 0;
            }

            .dataTables_wrapper .dataTables_paginate {
                justify-content: flex-start;
                float: none;
            }

            .dataTables_wrapper .dataTables_info {
                float: none;
                text-align: left;
            }
        }
    </style>

    <div class="qa-page">
        <div class="qa-container">
            <div class="qa-card">

                {{-- Page header --}}
                <div class="qa-card-header">
                    <div class="qa-card-header-top">
                        <div class="qa-header-title">
                            <div class="qa-header-icon">
                                <i class="fa fa-building" aria-hidden="true"></i>
                            </div>

                            <div>
                                <h3>{{ $heading }}</h3>
                                <p class="qa-card-subtitle">
                                    MDA property quality assurance records
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Admin-assigned sector-wise blocks --}}
                    @if(!empty($blockDetails))
                        <div class="qa-blocks-section">
                            <div class="qa-section-label">
                                <i class="fa fa-th-large" aria-hidden="true"></i>
                                Assigned Sectors &amp; Blocks
                            </div>

                            <div class="qa-blocks-grid">
                                @foreach($blockDetails as $sectorName => $blocks)
                                    <div class="qa-sector-card">
                                        <div class="qa-sector-name">
                                            {{ $sectorName }}
                                        </div>

                                        <div class="qa-sector-blocks">
                                            @foreach(explode(',', $blocks) as $blockName)
                                                <span class="qa-block-chip">
                                                    {{ trim($blockName) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Table content --}}
                <div class="qa-content">

                    @if(session('success'))
                        <div class="qa-alert qa-alert-success">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="qa-table-wrap">
                        <table id="example1"
                               class="table table-bordered table-hover text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Applicant Name</th>
                                    <th>Application No</th>
                                    <th>Plot No</th>
                                    <th>Sector</th>
                                    <th>Block</th>
                                    <th>Sub Block</th>
                                    <th>QA Status</th>
                                    <th>Entry Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($data as $dat)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td class="qa-cell-primary">
                                            {{ $dat->applicant_name ?? 'N/A' }}
                                        </td>

                                        <td>{{ $dat->application_no ?? 'N/A' }}</td>

                                        <td>{{ $dat->plot_no ?? 'N/A' }}</td>

                                        <td>{{ $dat->sector->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->block->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->subBlock->name ?? 'N/A' }}</td>

                                        <td>
                                            @if($dat->qaStatus && $dat->qaStatus->status == 1)
                                                <span class="qa-status-badge qa-status-done">
                                                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                                                    QA Done
                                                </span>
                                            @elseif($dat->qaStatus && !empty($dat->qaStatus->issue))
                                                <span class="qa-status-badge qa-status-issue">
                                                    {{ $dat->qaStatus->issue }}
                                                </span>
                                            @else
                                                <span class="qa-status-badge qa-status-pending">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>

                                        <td class="qa-date">
                                            {{ $dat->attachment && $dat->attachment->entry_date
                                                ? \Carbon\Carbon::parse($dat->attachment->entry_date)->format('d-m-Y')
                                                : 'N/A' }}
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('mdaQaDetail', $dat->id) }}"
                                                class="qa-view-btn"
                                                title="View property details"
                                                aria-label="View property details"
                                            >
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if(count($data) === 0)
                            <div class="qa-empty">
                                <i class="fa fa-folder-open-o"
                                   style="font-size:30px; margin-bottom:10px;"
                                   aria-hidden="true"></i>
                                <div>No property entries found.</div>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript: use the jQuery already provided by your layout if available --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function () {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#example1')) {
                $('#example1').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    lengthChange: false,
                    ordering: true,
                    order: [],
                    language: {
                        search: 'Search properties:',
                        searchPlaceholder: 'Name, plot, sector...',
                        emptyTable: 'No property entries found.',
                        zeroRecords: 'No matching properties found.',
                        info: 'Showing _START_ to _END_ of _TOTAL_ properties',
                        infoEmpty: 'No properties available',
                        paginate: {
                            previous: 'Previous',
                            next: 'Next'
                        }
                    },
                    columnDefs: [
                        {
                            targets: [9],
                            orderable: false,
                            searchable: false
                        }
                    ],
                    dom: '<"row align-items-center mb-3"<"col-12"f>>rt<"row align-items-center mt-3"<"col-md-6 col-12"i><"col-md-6 col-12"p>>'
                });
            }
        });
    </script>
</x-app-layout>
