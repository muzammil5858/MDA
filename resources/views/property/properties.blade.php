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

        .property-page [hidden] { display:none !important; }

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

        .view-detail-disabled { display:inline-block; color:#a5afbb; opacity:.6; cursor:not-allowed; }
        .view-detail-disabled .fa-eye { color:inherit; font-size:18px; }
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


                                <a href="{{ $sectorRow ? route('sectors.directory', ['sector' => $sectorRow->id]) : route('allProperties') }}"
                                   class="btn btn-secondary btn-sm" data-history-back>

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
                                PROPERTY TABLE
                            ================================================== --}}

                            @if($sectorRow)
                            <section id="uploadedFilesPanel" hidden>
                                <div class="d-flex align-items-center flex-wrap mb-3" style="gap:10px"><button type="button" id="uploadedBack" class="btn btn-outline-secondary btn-sm">Back</button><span id="uploadedPath" class="text-muted" style="overflow-wrap:anywhere"></span></div>
                                <div class="table-responsive"><table class="table table-bordered table-striped"><thead><tr><th>Name</th><th>Type</th><th>Last modified</th><th>Action</th></tr></thead><tbody id="uploadedRows"></tbody></table></div>
                                <div class="d-flex align-items-center justify-content-between"><button type="button" id="uploadedPrevious" class="btn btn-outline-secondary btn-sm">Previous</button><span id="uploadedPage"></span><button type="button" id="uploadedNext" class="btn btn-outline-secondary btn-sm">Next</button></div>
                            </section>
                            @endif
                            <div class="table-responsive" id="propertyEntriesPanel">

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





    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>




    {{-- =========================================================
        DATATABLE
        NATURAL PLOT NUMBER SORTING
    ========================================================== --}}

    <script>

        $(function () {


            const safe = $.fn.dataTable.render.text();
            const initialPage = @json($initialPage);
            const table = $('#example1').DataTable({
                data:initialPage.data,
                deferLoading:[initialPage.recordsFiltered, initialPage.recordsTotal],
                deferRender:true,
                processing:true, serverSide:true, responsive:true, autoWidth:false,
                pageLength:25, lengthMenu:[10,25,50,100], searchDelay:400,
                order:[[3,'asc']],
                ajax:{url:window.location.href,type:'GET'},
                columns:[
                    {data:'number',orderable:false,searchable:false},
                    {data:'applicant',render:safe},{data:'application',render:safe},{data:'plot',render:safe},
                    {data:'sector',render:safe},{data:'block',render:safe},{data:'sub_block',render:safe},
                    {data:null,orderable:false,searchable:false,render:function(data,type,row){
                        if (!row.has_files) return '<span class="view-detail-disabled" aria-disabled="true" title="No attachment files available"><i class="fa fa-eye" aria-hidden="true"></i></span>';
                        return $('<a>').attr({href:row.url,title:'View Detail','aria-label':'View Detail'}).append('<i class="fa fa-eye text-info view-detail-icon"></i>')[0].outerHTML;
                    }}
                ],
                language:{search:'Search:',searchPlaceholder:'Search properties...',emptyTable:'No properties found.'}
            });

            $('[data-toggle="tooltip"]').tooltip();

        });

    </script>



    @if($sectorRow)
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const entries=document.getElementById('propertyEntriesPanel'), files=document.getElementById('uploadedFilesPanel');
        const tbody=document.getElementById('uploadedRows');
        let path='', page=1, history=[], loaded=false, pending;
        const blocks=new URL(location.href).searchParams.get('block_ids') || @json($blockRow ? (string) $blockRow->id : '');
        async function load() {
            if(pending) pending.abort(); pending=new AbortController();
            tbody.replaceChildren();const loading=tbody.insertRow().insertCell();loading.colSpan=4;loading.textContent='Loading files…';
            const url=new URL(@json(route('sectors.uploadedFiles',['sector'=>$sectorRow->id])));url.searchParams.set('path',path);url.searchParams.set('page',page);if(blocks)url.searchParams.set('block_ids',blocks);
            try {
                const response=await fetch(url,{signal:pending.signal,headers:{Accept:'application/json'}});if(!response.ok)throw new Error();
                const data=await response.json();tbody.replaceChildren();
                data.data.forEach(item=>{const row=tbody.insertRow();row.insertCell().textContent=item.name;row.insertCell().textContent=item.is_file?'File':'Folder';row.insertCell().textContent=item.modified||'—';const action=row.insertCell();
                    const button=document.createElement(item.is_file?'a':'button');button.className='btn btn-outline-primary btn-sm';button.textContent=item.is_file?'View':'Open';
                    if(item.is_file){button.href=item.url;button.target='_blank';button.rel='noopener';}else{button.type='button';button.addEventListener('click',()=>{history.push(path);path=item.path;page=1;load();});}action.appendChild(button);
                });
                if(!data.data.length){const cell=tbody.insertRow().insertCell();cell.colSpan=4;cell.textContent='No uploaded files or folders found.';}
                document.getElementById('uploadedPath').textContent=path||'Uploaded files';document.getElementById('uploadedBack').disabled=!history.length;
                document.getElementById('uploadedPrevious').disabled=page<=1;document.getElementById('uploadedNext').disabled=page*25>=data.total;document.getElementById('uploadedPage').textContent='Page '+page;loaded=true;
            }catch(error){if(error.name==='AbortError')return;tbody.replaceChildren();const cell=tbody.insertRow().insertCell();cell.colSpan=4;cell.textContent='Could not load files. Please try again.';}
        }
        function show(uploaded){entries.hidden=uploaded;files.hidden=!uploaded;if(uploaded&&!loaded)load();}
        document.getElementById('uploadedBack').addEventListener('click',()=>{path=history.pop()||'';page=1;load();});
        document.getElementById('uploadedPrevious').addEventListener('click',()=>{if(page>1){page--;load();}});
        document.getElementById('uploadedNext').addEventListener('click',()=>{page++;load();});
        if(@json($initialPage['recordsTotal'])===0)show(true);
    });
    </script>
    @endif
    @include('property.history-back')
</x-app-layout>
