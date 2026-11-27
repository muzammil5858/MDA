@if($submission->form_data)
@php($application = $submission->form_data)
@foreach($submission->current_owners_snapshot ?? [] as $owner)
    @if(in_array($owner['id'] ?? null, $application['selected_owners'] ?? []))
        @php($ownerId = $owner['id'])
        @include('one-w.party-card', [
            'heading' => 'Owner Details — '.($owner['applicant_name'] ?? 'Owner'),
            'prefix' => 'owner_documents.'.$ownerId,
            'person' => ['name' => $owner['applicant_name'] ?? null, 'father_name' => $owner['father_husband_name'] ?? null, 'cnic' => ($owner['cnic'] ?? null) ?: ($owner['old_nic'] ?? null), 'address' => ($owner['address_permanent'] ?? null) ?: ($owner['address_temporary'] ?? null), 'mode' => !empty($application['shared_owner']) ? 'Shared representative' : ($application['owner_modes'][$ownerId] ?? 'self')],
        ])
        @if(empty($application['shared_owner']) && !empty($application['owner_representatives'][$ownerId]))
            @include('one-w.party-card', ['heading' => 'Owner Representative', 'person' => $application['owner_representatives'][$ownerId], 'prefix' => 'owner_representatives.'.$ownerId])
        @endif
    @endif
@endforeach
@if(!empty($application['shared_owner']))
    @include('one-w.party-card', ['heading' => 'Shared Owner Representative', 'person' => $application['shared_owner_representative'] ?? [], 'prefix' => 'shared_owner_representative'])
@endif
@foreach($application['buyers'] ?? [] as $index => $buyer)
    @include('one-w.party-card', ['heading' => 'Receiver Details — '.$loop->iteration, 'person' => $buyer, 'prefix' => 'buyers.'.$index])
    @if(empty($application['shared_buyer']) && ($buyer['mode'] ?? 'self') === 'representative')
        @include('one-w.party-card', ['heading' => 'Receiver Representative', 'person' => $buyer['representative'] ?? [], 'prefix' => 'buyers.'.$index.'.representative'])
    @endif
@endforeach
@if(!empty($application['shared_buyer']))
    @include('one-w.party-card', ['heading' => 'Shared Receiver Representative', 'person' => $application['shared_buyer_representative'] ?? [], 'prefix' => 'shared_buyer_representative'])
@endif
@endif

@once
<dialog id="cnicImageViewer" class="ow-image-viewer" aria-labelledby="cnicImageTitle">
    <div class="ow-image-viewer-bar">
        <button type="button" class="ow-button" id="closeCnicImage">&larr; Back</button>
        <h2 id="cnicImageTitle">CNIC image</h2>
    </div>
    <div class="ow-image-viewer-content"><img id="cnicFullImage" alt=""></div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const viewer = document.getElementById('cnicImageViewer');
    const image = document.getElementById('cnicFullImage');
    const title = document.getElementById('cnicImageTitle');
    let trigger;
    document.querySelectorAll('[data-cnic-preview]').forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            trigger = link;
            title.textContent = link.dataset.previewTitle;
            image.alt = link.dataset.previewTitle;
            image.src = link.href;
            viewer.showModal();
        });
    });
    document.getElementById('closeCnicImage').addEventListener('click', () => viewer.close());
    viewer.addEventListener('close', () => {
        image.removeAttribute('src');
        trigger?.focus();
    });
});
</script>
@endonce
