<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Entries') }}
        </h2>
    </x-slot>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
    <style>
        i{
            position: relative;
            font-size:16px;
        }
        .detail{
            font-size:18px;
        }
        .delete{
          font-size:18px;
        }
        i:hover{
            cursor: pointer;
        }
        .badge-uploaded {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        .badge-missing {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #333;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-center">My Entries ({{ auth()->user()->name }})</h3>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- Summary Cards -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="small-box bg-info">
                                        <div class="inner">
                                            <h3>{{ number_format($totalEntries) }}</h3>
                                            <p>Total Entries</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fa fa-list"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="small-box bg-success">
                                        <div class="inner">
                                            <h3>{{ number_format($uploadedEntries) }}</h3>
                                            <p>Files Uploaded</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fa fa-check-circle"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="small-box bg-danger">
                                        <div class="inner">
                                            <h3>{{ number_format($missingEntries) }}</h3>
                                            <p>Files Missing</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fa fa-times-circle"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table id="example1" class="table table-bordered table-striped text-center">
                                <thead>
                                    <tr>
                                        <th style="width:50px !important;">#</th>
                                        <th>Applicant Name</th>
                                        <th>Application No</th>
                                        <th>Plot No</th>
                                         <th>Sector</th>
                                          <th>Block</th>
                                          <th>Sub Block</th>
                                        <th>Created Date</th>
                                        <th>File Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        $(function () {
            var safeText = $.fn.dataTable.render.text();
            $('#example1').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                searchDelay: 400,
                order: [[0, 'desc']],
                ajax: { url: @json(route('entriesList')), type: 'GET' },
                columns: [
                    { data: 'number', orderable: false, searchable: false },
                    { data: 'applicant_name', render: safeText },
                    { data: 'application_no', render: safeText },
                    { data: 'plot_no', render: safeText },
                    { data: 'sector', render: safeText },
                    { data: 'block', render: safeText },
                    { data: 'sub_block', render: safeText },
                    { data: 'indexing_date', render: safeText },
                    { data: null, orderable: false, searchable: false, render: function (data, type, row) { return row.has_file ? '<span class="badge badge-success"><i class="fa fa-check-circle"></i> Uploaded</span>' : '<span class="badge badge-danger"><i class="fa fa-times-circle"></i> Missing</span>'; } },
                    { data: null, orderable: false, searchable: false, render: function (data, type, row) {
                        var box = $('<div>');
                        $('<a>').attr({href:row.edit_url, title:'Edit', 'aria-label':'Edit'}).append($('<i class="far fa-edit edit">')).appendTo(box);
                        $('<a>').attr({href:row.detail_url, title:'View detail', 'aria-label':'View detail'}).append($('<i class="fa fa-wpforms ml-3 detail">')).appendTo(box);
                        $('<a class="form-list-delete">').attr({href:row.delete_url, title:'Delete', 'aria-label':'Delete'}).append($('<i class="fa fa-trash ml-3 delete">')).appendTo(box);
                        return box.html();
                    } }
                ],
                language: { emptyTable: 'No entries found.', searchPlaceholder: 'Search properties' }
            });
            $('#example1').on('click', '.form-list-delete', function (event) {
                if (!window.confirm('Are you sure you want to delete this property?')) event.preventDefault();
            });
        });
    </script>
</x-app-layout>
