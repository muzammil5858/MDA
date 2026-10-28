
<x-app-layout>
    <x-slot name="header">
        <div class="qa-heading">
            <div>
                <h2>MDA QA List (Verified)</h2>
                <p>Verified property records and quality assurance history</p>
            </div>
        </div>
    </x-slot>

    {{-- External CSS --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        /* ===================================
           CENTRAL COLOR PALETTE
        =================================== */
        :root {
            --qa-primary: #0f2d59;
            --qa-primary-hover: #19477e;
            --qa-accent: #f5a623;
            --qa-page-bg: #f3f6fb;
            --qa-card-bg: #ffffff;
            --qa-text: #263449;
            --qa-muted: #748197;
            --qa-border: #e2e8f0;
            --qa-success: #16845b;
            --qa-success-bg: #e7f7ef;
            --qa-warning: #986800;
            --qa-warning-bg: #fff4d6;
            --qa-danger: #bd3434;
            --qa-danger-bg: #fff0f0;
            --qa-radius: 12px;
            --qa-shadow: 0 5px 22px rgba(15, 45, 89, .07);
        }

        .qa-page,
        .qa-page * {
            box-sizing: border-box;
        }

        .qa-page {
            min-height: 70vh;
            padding: 26px 0 40px;
            background: var(--qa-page-bg);
            color: var(--qa-text);
        }

        .qa-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .qa-heading h2 {
            margin: 0;
            color: var(--qa-primary);
            font-size: 22px;
            font-weight: 750;
        }

        .qa-heading p {
            margin: 5px 0 0;
            color: var(--qa-muted);
            font-size: 13px;
        }

        .qa-container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .qa-card {
            overflow: hidden;
            background: var(--qa-card-bg);
            border: 1px solid var(--qa-border);
            border-radius: var(--qa-radius);
            box-shadow: var(--qa-shadow);
        }

        .qa-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 22px 24px;
            background: var(--qa-primary);
            color: #fff;
        }

        .qa-title-group {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .qa-title-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .13);
            font-size: 20px;
        }

        .qa-card-header h3 {
            margin: 0;
            color: #fff;
            font-size: 20px;
            font-weight: 750;
        }

        .qa-card-header p {
            margin: 5px 0 0;
            color: rgba(255, 255, 255, .76);
            font-size: 13px;
        }

        .qa-verified-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, .23);
            border-radius: 8px;
            background: rgba(255, 255, 255, .1);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .qa-content {
            padding: 24px;
        }

        .qa-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        #example2 {
            width: 100% !important;
            margin-bottom: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        #example2 thead th {
            padding: 14px 12px;
            border-top: 0;
            border-bottom: 1px solid var(--qa-border);
            background: #edf2f8;
            color: var(--qa-primary);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .35px;
            text-align: center;
            text-transform: uppercase;
            white-space: nowrap;
            vertical-align: middle;
        }

        #example2 tbody td {
            padding: 13px 12px;
            border-color: var(--qa-border);
            color: var(--qa-text);
            font-size: 13px;
            text-align: center;
            vertical-align: middle;
        }

        #example2 tbody tr {
            transition: background .2s ease;
        }

        #example2 tbody tr:hover {
            background: #f6f9ff;
        }

        .qa-applicant {
            color: var(--qa-primary);
            font-weight: 700;
        }

        .qa-number {
            white-space: nowrap;
        }

        .qa-status-badge {
            display: inline-block;
            max-width: 190px;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 750;
            line-height: 1.5;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .qa-status-warning {
            background: var(--qa-warning-bg);
            color: var(--qa-warning);
        }

        .qa-status-danger {
            background: var(--qa-danger-bg);
            color: var(--qa-danger);
        }

        .qa-status-success {
            background: var(--qa-success-bg);
            color: var(--qa-success);
        }

        .qa-checker {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .qa-date {
            color: var(--qa-muted);
            white-space: nowrap;
        }

        .qa-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid #d7e5fc;
            border-radius: 8px;
            background: #edf4ff;
            color: var(--qa-primary);
            text-decoration: none;
            transition: .2s ease;
        }

        .qa-view-btn:hover {
            transform: translateY(-1px);
            background: var(--qa-primary);
            color: #fff;
            text-decoration: none;
        }

        .qa-empty {
            padding: 35px 15px;
            color: var(--qa-muted);
            text-align: center;
        }

        .qa-empty i {
            display: block;
            margin-bottom: 10px;
            font-size: 30px;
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
            max-width: 100%;
            margin-left: 8px;
            padding: 9px 12px;
            border: 1px solid var(--qa-border);
            border-radius: 8px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--qa-primary);
            box-shadow: 0 0 0 3px rgba(15, 45, 89, .1);
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 15px;
            color: var(--qa-muted);
        }

        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 4px;
            padding-top: 12px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 0 !important;
            padding: 7px 11px !important;
            border: 1px solid var(--qa-border) !important;
            border-radius: 7px !important;
            background: #fff !important;
            color: var(--qa-primary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            border-color: var(--qa-primary) !important;
            background: var(--qa-primary) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            border-color: #cbdcf5 !important;
            background: #edf4ff !important;
            color: var(--qa-primary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .45;
            cursor: not-allowed !important;
        }

        @media (max-width: 767px) {
            .qa-page {
                padding: 15px 0 25px;
            }

            .qa-container {
                padding: 0 12px;
            }

            .qa-heading h2 {
                font-size: 19px;
            }

            .qa-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .qa-card-header h3 {
                font-size: 17px;
            }

            .qa-title-icon {
                width: 38px;
                height: 38px;
                font-size: 17px;
            }

            .qa-content {
                padding: 14px;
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

                {{-- Page Header --}}
                <div class="qa-card-header">
                    <div class="qa-title-group">
                        <div class="qa-title-icon">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                        </div>

                        <div>
                            <h3>{{ $heading }}</h3>
                            <p>Verified QA records and review history</p>
                        </div>
                    </div>

                    <div class="qa-verified-label">
                        <i class="fa fa-shield" aria-hidden="true"></i>
                        Verified Records
                    </div>
                </div>

                <div class="qa-content">
                    <div class="qa-table-wrap">
                        <table id="example2"
                               class="table table-bordered table-hover">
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
                                    <th>Checked By</th>
                                    <th>Checked On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($data as $dat)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td class="qa-applicant">
                                            {{ $dat->applicant_name ?? 'N/A' }}
                                        </td>

                                        <td class="qa-number">
                                            {{ $dat->application_no ?? 'N/A' }}
                                        </td>

                                        <td class="qa-number">
                                            {{ $dat->plot_no ?? 'N/A' }}
                                        </td>

                                        <td>{{ $dat->sector->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->block->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->subBlock->name ?? 'N/A' }}</td>

                                        <td>
                                            @php
                                                $qaIssue = data_get($dat, 'qaStatus.issue');
                                                $qaStatus = data_get($dat, 'qaStatus.status');
                                            @endphp

                                            @if($qaStatus == 1)
                                                <span class="qa-status-badge qa-status-success">
                                                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                                                    QA Done
                                                </span>
                                            @elseif(!empty($qaIssue))
                                                <span class="qa-status-badge qa-status-warning">
                                                    {{ $qaIssue }}
                                                </span>
                                            @else
                                                <span class="qa-status-badge qa-status-warning">
                                                    N/A
                                                </span>
                                            @endif
                                        </td>

                                        <td class="qa-checker">
                                            {{ data_get($dat, 'qaStatus.user.name', 'N/A') }}
                                        </td>

                                        <td class="qa-date">
                                            @if(data_get($dat, 'qaStatus.updated_at'))
                                                {{ \Carbon\Carbon::parse($dat->qaStatus->updated_at)->format('d-m-Y H:i') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('mdaQaDetail', $dat->id) }}"
                                                class="qa-view-btn"
                                                title="View Details"
                                                aria-label="View property details"
                                            >
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11">
                                            <div class="qa-empty">
                                                <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                                                <div>No verified entries found.</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    {{-- If jQuery is already loaded in your layout, remove this jQuery CDN line. --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function () {
            if ($.fn.DataTable &&
                !$.fn.DataTable.isDataTable('#example2')) {

                $('#example2').DataTable({
                    autoWidth: false,
                    pageLength: 10,
                    lengthChange: false,
                    ordering: true,
                    order: [],
                    searching: true,

                    language: {
                        search: 'Search records:',
                        searchPlaceholder: 'Applicant, plot, sector...',
                        emptyTable: 'No verified entries found.',
                        zeroRecords: 'No matching records found.',
                        info: 'Showing _START_ to _END_ of _TOTAL_ records',
                        infoEmpty: 'No records available',
                        infoFiltered: '(filtered from _MAX_ total records)',
                        paginate: {
                            previous: 'Previous',
                            next: 'Next'
                        }
                    },

                    columnDefs: [
                        {
                            targets: 10,
                            orderable: false,
                            searchable: false
                        }
                    ],

                    dom: '<"row mb-3"<"col-12"f>>rt<"row mt-3"<"col-md-6 col-12"i><"col-md-6 col-12"p>>'
                });
            }
        });
    </script>
</x-app-layout>
