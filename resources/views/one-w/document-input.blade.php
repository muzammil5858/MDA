<div class="ow-file-field">
    <label class="ow-inline-file ow-custom-upload"><span>{{ $label }}</span><input type="file" name="{{ $name }}" accept=".jpg,.jpeg,.png,.pdf" aria-label="{{ $label }}" onchange="this.parentElement.querySelector('span').textContent=this.files[0]?.name || this.getAttribute('aria-label')"></label>
    @if($submission && isset($formData['files'][$key]))
        <a class="ow-muted" href="{{ route('one-w.document', [$submission, $formData['files'][$key]['id']]) }}">{{ $formData['files'][$key]['name'] }}</a>
    @endif
</div>
