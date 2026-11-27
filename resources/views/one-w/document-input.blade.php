<div>
    <label>{{ $label }}<input type="file" class="form-control" name="{{ $name }}" accept=".jpg,.jpeg,.png,.pdf"></label>
    @if($submission && isset($formData['files'][$key]))
        <a class="ow-muted" href="{{ route('one-w.document', [$submission, $formData['files'][$key]['id']]) }}">{{ $formData['files'][$key]['name'] }}</a>
    @endif
</div>
