@php($image=in_array(strtolower(pathinfo($document['path'],PATHINFO_EXTENSION)),['jpg','jpeg','png'],true))
<a class="ow-document-preview" href="{{ route('one-w.documents.file',[$submission,$document['id']]) }}" @if($image) data-cnic-preview data-preview-title="{{ $document['name'] }}" @else target="_blank" rel="noopener" @endif>
@if($image)<img src="{{ route('one-w.documents.file',[$submission,$document['id']]) }}" alt="{{ $document['name'] }}" loading="lazy">@endif<span>{{ $document['name'] }}</span></a>
