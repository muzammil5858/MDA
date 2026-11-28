<div class="ow-form-grid">
    @foreach(['name' => 'Name', 'father_name' => 'Father Name', 'cnic' => 'CNIC', 'phone' => 'Phone Number', 'address' => 'Address'] as $field => $label)
        <div><label>{{ $label }}<input class="form-control" placeholder="Enter {{ $label }}" name="{{ $prefix }}[{{ $field }}]" value="{{ old($key . '.' . $field, $person[$field] ?? '') }}" @if(in_array($field, ['name', 'cnic', 'phone'])) required @endif @if($field === 'cnic') inputmode="numeric" pattern="[0-9]{1,13}" maxlength="13" @elseif($field === 'phone') inputmode="numeric" pattern="[0-9]{11}" maxlength="11" @else maxlength="{{ $field === 'address' ? '1000' : '255' }}" @endif></label></div>
    @endforeach
    @foreach(['authority_document' => 'Attorney Letter / Authority Document', 'cnic_front' => 'CNIC Front', 'cnic_back' => 'CNIC Back'] as $field => $label)
        @include('one-w.document-input', ['name' => $prefix . '[' . $field . ']', 'key' => $key . '.' . $field, 'label' => $label])
    @endforeach
</div>
