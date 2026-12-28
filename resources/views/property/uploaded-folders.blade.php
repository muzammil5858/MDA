<x-app-layout>
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <div class="block-manager">
        <div class="bm-heading">
            <div><span class="bm-eyebrow">UPLOADED FILES · UF</span><h1>Document folders</h1><p>{{ $scopeName }}</p></div>
        </div>
        <section class="bm-card">
            <div class="bm-body">
                <div class="d-flex flex-wrap align-items-center mb-3" style="gap:12px"><button type="button" id="folderUp" class="bm-back">← Back to folders</button><span id="folderLocation" style="font-size:12px;color:#718393;overflow-wrap:anywhere">PD, property_document and complete_property_file</span></div>
                <div class="table-responsive"><table id="uploadedFoldersTable" class="table uf-folder-table" style="width:100%"><thead><tr><th>#</th><th>Location</th><th>Type</th><th>Action</th></tr></thead><tbody id="folderRows" aria-live="polite"></tbody></table></div>

            </div>
        </section>
    </div>
    @include('property.location-manager-styles')
    <style>.uf-folder-table{font-size:13px;color:#193449}.uf-folder-table th{background:#eef4f8;border-top:0;color:#054468;font-size:12px}.uf-folder-table td{vertical-align:middle;overflow-wrap:anywhere}.uf-folder-table .folder-location{max-width:420px;min-width:170px;color:#718393;font-size:12px}.uf-folder-table .bm-submit{padding:8px 13px;white-space:nowrap}</style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const up=document.getElementById('folderUp');
        let path='',parents=[];
        const stateKey='ufFolders:'+location.pathname+location.search;
        const returnUrl=@json(route('sectors.directory', $headingId ? ['heading'=>$headingId] : ['sector'=>$sectorId]));
        try {
            const fromViewer=document.referrer && new URL(document.referrer).pathname.endsWith('/file-viewer');
            const backNavigation=performance.getEntriesByType('navigation')[0]?.type==='back_forward';
            const saved=(fromViewer || backNavigation) ? JSON.parse(sessionStorage.getItem(stateKey)||'null') : null;
            if(saved && typeof saved.path==='string' && Array.isArray(saved.parents)) {
                path=saved.path;parents=saved.parents.filter(value=>typeof value==='string');
            } else sessionStorage.removeItem(stateKey);
        } catch(error) {}
        function rememberFolder(){try{sessionStorage.setItem(stateKey,JSON.stringify({path,parents}));}catch(error){}}

        const safe=$.fn.dataTable.render.text();
        const table=$('#uploadedFoldersTable').DataTable({
            processing:true,serverSide:true,deferRender:true,autoWidth:false,
            pageLength:10,lengthMenu:[10,25,50,100],searchDelay:350,order:[[1,'asc']],
            ajax:{url:@json(route('sectors.uploadedFiles',['sector'=>$sectorId])),data:function(data){
                data.documents_only=1;data.path=path;
                const blockIds=@json($blockIds),heading=@json($headingId);
                if(blockIds)data.block_ids=blockIds;if(heading)data.heading=heading;
            }},
            columns:[
                {data:'number',orderable:false,searchable:false},
                {data:'path',className:'folder-location',render:safe},
                {data:'is_file',render:function(value){return value?'File':'Folder';}},
                {data:null,orderable:false,searchable:false,defaultContent:'',createdCell:function(cell,value,item){
                    const button=document.createElement(item.is_file?'a':'button');button.className='bm-submit';button.textContent=item.is_file?'View':'Open';
                    if(item.is_file){button.href=item.url;button.addEventListener('click',rememberFolder);}
                    else{button.type='button';button.addEventListener('click',()=>{
                        parents.push(path);path=item.path;rememberFolder();table.search('').page('first').draw();updateLocation();
                    });}
                    cell.replaceChildren(button);
                }}
            ],
            language:{search:'Search folders:',searchPlaceholder:'Folder name or location…',emptyTable:'No matching folders or files found.',zeroRecords:'No matching results.'}
        });
        function updateLocation(){document.getElementById('folderLocation').textContent=path||'PD, property_document and complete_property_file';up.disabled=false;}
        up.addEventListener('click',()=>{
            if(!parents.length){try{sessionStorage.removeItem(stateKey);}catch(error){}location.replace(returnUrl);return;}
            path=parents.pop();rememberFolder();table.search('').page('first').draw();updateLocation();
        });
        updateLocation();
    });
    </script>
    <style>
        .block-manager .dataTables_filter input,.block-manager .dataTables_length select{border:1px solid #d5e1ea;border-radius:8px;font-size:12px;min-height:34px}
        .block-manager .dataTables_wrapper{font-size:12px}.block-manager .page-item.active .page-link{background:#054468;border-color:#054468}.block-manager .page-link{color:#054468;border-radius:5px;margin:0 2px}
        @media(max-width:600px){.block-manager .dataTables_filter{text-align:left}.block-manager .dataTables_filter input{max-width:170px}}
    </style>
</x-app-layout>
