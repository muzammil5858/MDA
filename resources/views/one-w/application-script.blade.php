<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('applicationForm');
    // Delegation also covers newly added buyer and representative fields.
    form.addEventListener('input', event => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || input.inputMode !== 'numeric' || input.readOnly) return;
        const limit = input.name.endsWith('[phone]') ? 11 : 13;
        input.value = input.value.replace(/[^0-9]/g, '').slice(0, limit);
    });
    const buyers = document.getElementById('buyers');
    const sharedOwner = document.getElementById('sharedOwner');
    const sharedBuyer = document.getElementById('sharedBuyer');
    let nextIndex = Math.max(-1, ...Array.from(buyers.querySelectorAll('[name]')).map(input => Number(input.name.match(/^buyers\[(\d+)\]/)?.[1] || 0))) + 1;
    function toggle(fieldset, visible) {
        fieldset.hidden = !visible;
        fieldset.disabled = !visible;
    }
    function refresh() {
        form.querySelectorAll('[data-owner]').forEach(owner => {
            const selected = owner.querySelector('[data-owner-selected]').checked;
            const options = owner.querySelector('[data-owner-options]');
            options.disabled = !selected;
            options.hidden = !selected;
            const mode = owner.querySelector('[name^=owner_modes]:checked')?.value;
            toggle(owner.querySelector('[data-owner-representative]'), selected && !sharedOwner.checked && mode !== 'self');
        });
        toggle(document.getElementById('sharedOwnerFields'), sharedOwner.checked);
        toggle(document.getElementById('sharedBuyerFields'), sharedBuyer.checked);
        const cards = buyers.querySelectorAll('[data-buyer]');
        cards.forEach((buyer, index) => {
            buyer.querySelector('.buyer-number').textContent = index + 1;
            buyer.querySelector('[data-remove-buyer]').disabled = cards.length === 1;
            const mode = buyer.querySelector('[name$="[mode]"]:checked')?.value;
            toggle(buyer.querySelector('[data-buyer-representative]'), !sharedBuyer.checked && mode === 'representative');
        });
        document.getElementById('addBuyer').disabled = cards.length >= 20;
    }
    form.addEventListener('change', refresh);
    buyers.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-buyer]');
        if (!button || buyers.querySelectorAll('[data-buyer]').length <= 1) return;
        button.closest('[data-buyer]').remove();
        refresh();
    });
    document.getElementById('addBuyer').addEventListener('click', () => {
        if (buyers.querySelectorAll('[data-buyer]').length >= 20) return;
        const html = document.getElementById('buyerTemplate').innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        buyers.insertAdjacentHTML('beforeend', html);
        refresh();
    });
    refresh();
});
</script>
