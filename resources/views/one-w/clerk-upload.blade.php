<div class="ow-clerk-upload"><label for="{{ str_replace('.', '_', $key) }}">{{ $label }}</label>
<label class="ow-drop-area" for="{{ str_replace('.', '_', $key) }}"><span>Click or drag a file to upload</span><input id="{{ str_replace('.', '_', $key) }}" type="file" name="{{ $name }}" accept="{{ $accept??'.jpg,.jpeg,.png,.pdf' }}"><img class="ow-upload-preview" hidden alt="Selected document preview"></label>
@if(isset($saved['files'][$key]))<a href="{{ route('one-w.documents.file',[$submission,$saved['files'][$key]['id']]) }}" target="_blank" rel="noopener">View saved document</a>@endif</div>
