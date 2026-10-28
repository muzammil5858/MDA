
<x-app-layout>
    <x-slot name="header">
        <div class="qa-page-header">
            <div>
                <h2>MDA QA List (Verified)</h2>
                <p>View and manage verified property records</p>
            </div>

            <span class="qa-header-badge">
                <i class="fa fa-check-circle"></i>
                Verified Records
            </span>
        </div>
    </x-slot>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        :root {
            --qa-primary: #0f2d59;
            --qa-primary-light: #183f73;
            --qa-gold: #f5a623;
            --qa-success: #15803d;
            --qa-success-bg: #dcfce7;
            --qa-border: #e2e8f0;
            --qa-muted: #64748b;
            --qa-bg: #f4f7fb;
        }

        .qa-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .qa-page-header h2 {
            margin: 0;
            color: var(--qa-primary);
            font-size: 22px;
            font-weight: 800;
        }

        .qa-page-header p {
            margin: 5px 0 0;
            color: var(--qa-muted);
            font-size: 13px;
        }

        .qa-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            color: var(--qa-success);
            background: var(--qa-success-bg);
            border: 1px solid #bbf7d0;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .qa-page {
            padding: 28px 0;
            background: var(--qa-bg);
            min-height: 70vh;
        }

        .qa-container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .qa-card {
            background: #fff;
            border: 1px solid var(--qa-border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(15, 45, 89, 0.06);
        }

        .qa-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 20px 24px;
            color: #fff;
            background: var(--qa-primary);
            border-bottom: 3px solid var(--qa-gold);
        }

        .qa-card-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .qa-card-header p {
            margin: 5px 0 0;
            color: #dbeafe;
            font-size: 12px;
        }

        .qa-total-badge {
            padding: 8px 12px;
            color: var(--qa-primary);
            background: #fff;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .qa-card-body {
            padding: 24px;
        }

        /* DataTable search */
        .dataTables_wrapper .dataTables_filter {
            float: none;
            text-align: right;
            margin-bottom: 18px;
        }

        .dataTables_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 250px;
            max-width: 100%;
            height: 40px;
            margin-left: 0;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            box-shadow: none;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--qa-primary);
            box-shadow: 0 0 0 3px rgba(15, 45, 89, 0.09);
        }

        /* Responsive table */
        .qa-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--qa-border);
            border-radius: 10px;
            -webkit-overflow-scrolling: touch;
        }

        #example2 {
            width: 100% !important;
            min-width: 1150px;
            margin: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        #example2 thead th {
            padding: 15px 12px;
            color: #fff;
            background: var(--qa-primary);
            border: none;
            border-right: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        #example2 tbody td {
            padding: 14px 12px;
            color: #334155;
            border-top: 1px solid #edf1f5;
            border-right: 1px solid #f1f5f9;
            font-size: 13px;
            text-align: center;
            vertical-align: middle;
        }

        #example2 tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        #example2 tbody tr:hover {
            background: #eef5ff;
        }

        #example2 tbody td:nth-child(2) {
            min-width: 150px;
            font-weight: 600;
            color: #1e293b;
        }

        .qa-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 11px;
            color: var(--qa-success);
            background: var(--qa-success-bg);
            border: 1px solid #bbf7d0;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.3;
            white-space: nowrap;
        }

        .qa-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            color: #fff !important;
            background: var(--qa-primary);
            border-radius: 8px;
            text-decoration: none !important;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .qa-action-btn:hover {
            color: #fff !important;
            background: var(--qa-primary-light);
            transform: translateY(-1px);
        }

        /* Info and pagination */
        .dataTables_wrapper .dataTables_info {
            float: left;
            padding-top: 15px;
            color: var(--qa-muted);
            font-size: 12px;
        }

        .dataTables_wrapper .dataTables_paginate {
            float: right;
            padding-top: 12px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 2px 3px;
            padding: 7px 12px;
            color: var(--qa-primary) !important;
            background: #fff !important;
            border: 1px solid var(--qa-border) !important;
            border-radius: 7px;
            font-size: 12px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: #fff !important;
            background: var(--qa-primary) !important;
            border-color: var(--qa-primary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: #fff !important;
            background: var(--qa-primary-light) !important;
            border-color: var(--qa-primary-light) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45;
            cursor: default !important;
        }

        .dataTables_wrapper .dataTables_empty {
            padding: 30px !important;
            color: var(--qa-muted) !important;
            text-align: center;
        }

        .qa-card-footer-note {
            margin-top: 15px;
            color: var(--qa-muted);
            font-size: 12px;
        }

        /* Tablet and mobile */
        @media (max-width: 768px) {
            .qa-page {
                padding: 16px 0;
            }

            .qa-container {
                padding: 0 10px;
            }

            .qa-page-header h2 {
                font-size: 18px;
            }

            .qa-page-header p {
                font-size: 12px;
            }

            .qa-card-header {
                padding: 16px;
            }

            .qa-card-header h3 {
                font-size: 16px;
            }

            .qa-card-body {
                padding: 14px;
            }

            .dataTables_wrapper .dataTables_filter {
                text-align: left;
            }

            .dataTables_wrapper .dataTables_filter label {
                display: flex;
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
                width: 100%;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                margin: 0;
            }

            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                float: none;
                text-align: center;
                width: 100%;
            }

            .dataTables_wrapper .dataTables_info {
                padding: 14px 0 5px;
            }

            .dataTables_wrapper .dataTables_paginate {
                padding-top: 8px;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 6px 9px;
                margin: 2px;
            }

            .qa-header-badge {
                padding: 7px 10px;
                font-size: 11px;
            }
        }

        @media (max-width: 420px) {
            .qa-card-body {
                padding: 10px;
            }

            .qa-card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="qa-page">
        <div class="qa-container">
            <div class="qa-card">

                <div class="qa-card-header">
                    <div>
                        <h3>
                            <i class="fa fa-check-circle"></i>
                            {{ $heading }}
                        </h3>
                        <p>Properties successfully verified by QA</p>
                    </div>

                    <div class="qa-total-badge">
                        <i class="fa fa-list"></i>
                        Total Records: {{ $data->count() }}
                    </div>
                </div>

                <div class="qa-card-body">
                    <div class="qa-table-wrap">
                        <table id="example2" class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 55px;">#</th>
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

                                        <td>{{ $dat->applicant_name ?? 'N/A' }}</td>

                                        <td>{{ $dat->application_no ?? 'N/A' }}</td>

                                        <td>{{ $dat->plot_no ?? 'N/A' }}</td>

                                        <td>{{ $dat->sector->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->block->name ?? 'N/A' }}</td>

                                        <td>{{ $dat->subBlock->name ?? 'N/A' }}</td>

                                        <td>
                                            <span class="qa-status-badge">
                                                <i class="fa fa-check-circle"></i>
                                                Verified
                                            </span>
                                        </td>

                                        <td>
                                            {{ $dat->qaStatus->user->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $dat->qaStatus && $dat->qaStatus->updated_at
                                                ? \Carbon\Carbon::parse($dat->qaStatus->updated_at)->format('d-m-Y H:i')
                                                : 'N/A' }}
                                        </td>

                                        <td>
                                            <a href="{{ route('mdaQaDetail', $dat->id) }}"
                                               class="qa-action-btn"
                                               title="View Property Details"
                                               aria-label="View Property Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11">
                                            <i class="fa fa-info-circle"></i>
                                            No verified entries found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="qa-card-footer-note">
                        <i class="fa fa-info-circle"></i>
                        On smaller screens, swipe horizontally to view all table columns.
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- If jQuery is already loaded in your app layout, remove this jQuery script. --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function () {
            if ($.fn.DataTable.isDataTable('#example2')) {
                $('#example2').DataTable().destroy();
            }

            $('#example2').DataTable({
                responsive: false,
                scrollX: false,
                lengthChange: false,
                autoWidth: false,
                pageLength: 10,
                order: [],
                language: {
                    search: 'Search:',
                    searchPlaceholder: 'Search verified records...',
                    emptyTable: 'No verified entries found.',
                    zeroRecords: 'No matching records found.',
                    info: 'Showing _START_ to _END_ of _TOTAL_ records',
                    infoEmpty: 'Showing 0 to 0 of 0 records',
                    paginate: {
                        previous: '<i class="fa fa-chevron-left"></i>',
                        next: '<i class="fa fa-chevron-right"></i>'
                    }
                },
                dom: '<"top"f>rt<"bottom"ip><"clear">'
            });
        });
    </script>
</x-app-layout>
