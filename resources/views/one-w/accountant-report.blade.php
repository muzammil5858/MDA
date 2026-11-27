<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>Deposit Verification / تصدیق جمع شدہ رقم</h1><a class="ow-button" href="{{ route('one-w.hdm.index') }}">Back / واپس</a></div>
    @include('one-w.property-summary', ['summary' => $submission->property_snapshot ?? []])
    <section class="ow-card"><div class="ow-card-body"><dl class="ow-owned-grid">
        @foreach($submission->current_owners_snapshot ?? [] as $owner)
            <div><dt>Name / نام</dt><dd>{{ $owner['applicant_name'] ?? '—' }}</dd></div>
            <div><dt>Father / Husband name / ولدیت</dt><dd>{{ $owner['father_husband_name'] ?? '—' }}</dd></div>
        @endforeach
    </dl></div></section>
    <form method="POST" action="{{ route('one-w.accountant.store', $submission) }}" id="accountantReportForm">
        @csrf
        <input type="hidden" name="revision" value="{{ $submission->revision }}">
        @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
        <div id="paymentEntries">
            @foreach(array_values(old('entries', $entries)) as $index => $entry)
                @include('one-w.accountant-entry')
            @endforeach
        </div>
        <button type="button" class="ow-button" id="addPaymentEntry">Add More / مزید شامل کریں</button>
        <section class="ow-card mt-3"><div class="ow-card-body"><strong>Total / میزان: <output id="paymentTotal" aria-live="polite">0.00</output></strong></div></section>
        <button type="submit" class="ow-button ow-button--primary">{{ $report ? 'Update / اپ ڈیٹ کریں' : 'Submit / جمع کریں' }}</button>
    </form>
    <template id="paymentEntryTemplate">@include('one-w.accountant-entry', ['index' => '__INDEX__', 'entry' => []])</template>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const entries = document.getElementById('paymentEntries');
    const add = document.getElementById('addPaymentEntry');
    let nextIndex = entries.children.length;
    function refresh() {
        let total = 0n;
        const cards = entries.querySelectorAll('[data-payment-entry]');
        cards.forEach((card, i) => {
            card.querySelector('[data-serial]').textContent = i + 1;
            card.querySelector('[data-remove-entry]').disabled = cards.length === 1;
            const amount = card.querySelector('[data-amount]').value.trim();
            if (/^\d{1,10}(?:\.\d{1,2})?$/.test(amount)) {
                const parts = amount.split('.');
                total += BigInt(parts[0]) * 100n + BigInt((parts[1] || '').padEnd(2, '0'));
            }
        });
        document.getElementById('paymentTotal').textContent = (total / 100n).toString() + '.' + (total % 100n).toString().padStart(2, '0');
        add.disabled = cards.length >= 100;
    }
    add.addEventListener('click', () => {
        if (entries.children.length >= 100) return;
        entries.insertAdjacentHTML('beforeend', document.getElementById('paymentEntryTemplate').innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
        refresh();
    });
    entries.addEventListener('input', refresh);
    entries.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-entry]');
        if (button && entries.children.length > 1) { button.closest('[data-payment-entry]').remove(); refresh(); }
    });
    refresh();
});
</script>
</x-app-layout>
