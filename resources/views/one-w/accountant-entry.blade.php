<section class="ow-card" data-payment-entry>
    <div class="ow-card-head"><h2>Serial No. / نمبر شمار <span data-serial>{{ is_numeric($index) ? $index + 1 : '' }}</span></h2><button type="button" class="ow-button" data-remove-entry>Remove / حذف کریں</button></div>
    <div class="ow-card-body ow-form-grid">
        @foreach(['draft_number' => ['Draft number / ڈرافٹ نمبر', 'text'], 'bank_name' => ['Bank name / بینک نام', 'text'], 'draft_date' => ['Draft date / مورخہ', 'date'], 'amount' => ['Deposited amount / جمع شدہ رقم', 'text'], 'cashbook_page' => ['Cashbook page / کیش بک صفحہ', 'text'], 'date' => ['Date / تاریخ', 'date']] as $key => $field)
            <div><label for="payment_{{ $index }}_{{ $key }}">{{ $field[0] }}</label><input class="form-control" id="payment_{{ $index }}_{{ $key }}" type="{{ $field[1] }}" name="entries[{{ $index }}][{{ $key }}]" value="{{ $entry[$key] ?? '' }}" @if($key === 'amount') inputmode="decimal" pattern="[0-9]{1,10}(\.[0-9]{1,2})?" data-amount @elseif(in_array($key, ['draft_number', 'cashbook_page'])) maxlength="100" @elseif($key === 'bank_name') maxlength="255" @endif required></div>
        @endforeach
    </div>
</section>
