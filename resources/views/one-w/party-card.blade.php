<section class="ow-card ow-person-card">
    <div class="ow-card-head"><h2>{{ $heading }}</h2></div>
    <div class="ow-card-body ow-person-layout">
        <dl class="ow-person-fields">
            @foreach(['name' => 'Name', 'father_name' => 'Father / Husband name', 'cnic' => 'CNIC', 'phone' => 'Cell number', 'area' => 'Area', 'sold_price' => 'Sold price', 'address' => 'Address', 'mode' => 'Request made by'] as $key => $label)
                @if(array_key_exists($key, $person))
                    <div @class(['ow-person-address' => $key === 'address'])><dt>{{ $label }}</dt><dd dir="auto">{{ filled($person[$key]) ? ucfirst(str_replace('_', ' ', $person[$key])) : '—' }}</dd></div>
                @endif
            @endforeach
        </dl>
        <div class="ow-person-documents">
            @foreach(['cnic_front' => 'CNIC (Front)', 'cnic_back' => 'CNIC (Back)', 'authority_document' => 'Authority document'] as $field => $label)
                @php($document = $application['files'][$prefix.'.'.$field] ?? null)
                @if($field !== 'authority_document' || $document)
                    <div class="ow-document-preview">
                        <h3>{{ $label }}</h3>
                        @if($document)
                            @php($isImage = in_array(strtolower(pathinfo($document['path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true))
                            <a href="{{ route('one-w.document', [$submission, $document['id'], 'preview' => $isImage ? 1 : 0]) }}" @if($isImage) data-cnic-preview data-preview-title="{{ $heading }} — {{ $label }}" @endif>
                                @if($isImage)<img src="{{ route('one-w.document', [$submission, $document['id'], 'preview' => 1]) }}" alt="{{ $heading }} — {{ $label }}" loading="lazy">@else<span>View document</span>@endif
                                <span>{{ $document['name'] }}</span>
                            </a>
                        @else
                            <div class="ow-document-empty">Not uploaded</div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
