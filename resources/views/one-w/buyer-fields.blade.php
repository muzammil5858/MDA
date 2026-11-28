<section class="ow-party" data-buyer>
    <div class="ow-toolbar"><h3>Buyer / Receiver <span class="buyer-number">{{ is_numeric($index) ? $index + 1 : 1 }}</span></h3><button type="button" class="ow-button" data-remove-buyer>Remove</button></div>
    <div class="ow-form-grid">
        @foreach(['name' => 'Buyer Name', 'father_name' => 'Buyer Father Name', 'cnic' => 'Buyer CNIC', 'phone' => 'Buyer Cell Number', 'sold_price' => 'Sold Price'] as $field => $label)
            <div><label>{{ $label }}{{ in_array($field, ['name', 'phone']) ? ' *' : '' }}
                <input class="form-control" placeholder="Enter {{ $label }}" name="buyers[{{ $index }}][{{ $field }}]" value="{{ old('buyers.' . $index . '.' . $field, $buyer[$field] ?? '') }}" @if(in_array($field, ['name', 'phone'])) required @endif @if($field === 'cnic') inputmode="numeric" pattern="[0-9]{1,13}" maxlength="13" @elseif($field === 'phone') inputmode="numeric" pattern="[0-9]{11}" maxlength="11" @elseif($field === 'sold_price') type="number" min="0" step="0.01" @else maxlength="255" @endif>
            </label></div>
        @endforeach
        @foreach(['cnic_front' => 'CNIC Front', 'cnic_back' => 'CNIC Back'] as $field => $label)
            @include('one-w.document-input', ['name' => 'buyers[' . $index . '][' . $field . ']', 'key' => 'buyers.' . $index . '.' . $field, 'label' => $label])
        @endforeach
    </div>
    <div class="ow-radio-row" data-buyer-modes>
        @foreach(['self' => 'Self', 'representative' => 'Representative'] as $mode => $label)
            <label><input type="radio" name="buyers[{{ $index }}][mode]" value="{{ $mode }}" @checked(old('buyers.' . $index . '.mode', $buyer['mode'] ?? 'self') === $mode)> {{ $label }}</label>
        @endforeach
    </div>
    <fieldset class="ow-representative" data-buyer-representative>
        <legend>Representative Details</legend>
        @include('one-w.representative-fields', ['prefix' => 'buyers[' . $index . '][representative]', 'key' => 'buyers.' . $index . '.representative', 'person' => $buyer['representative'] ?? []])
    </fieldset>
</section>
