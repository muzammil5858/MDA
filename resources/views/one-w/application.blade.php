<x-app-layout>
<div class="ow-shell">
<style>.ow-application-title{position:relative;padding-top:50px!important}.application-back-arrow{position:absolute;top:12px;left:16px;display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#ffffff25;color:inherit;font-size:27px;line-height:1;text-decoration:none}.application-back-arrow:hover{color:inherit;background:#ffffff40;text-decoration:none}</style>
    @if($submission?->record_clerk_status === 'rejected')
        <section class="ow-card" style="border-color:#e1b9b6;margin-bottom:16px"><div class="ow-card-body"><h2 style="font-size:18px;color:#a34e48">Application Rejected — Record Clerk Remarks</h2><p class="ow-remarks" dir="auto">{{ $submission->record_clerk_remarks ?: 'No remarks provided.' }}</p><p class="ow-muted">Correct the details below and select Update Request to send it back for review.</p></div></section>
    @endif
    <form method="POST" action="{{ route('one-w.store', $property) }}" enctype="multipart/form-data" id="applicationForm">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $token }}">
        <input type="hidden" name="request_type_id" value="{{ $requestType->id }}">
        <input type="hidden" name="detailed_application" value="1">
        <section class="ow-card">
            <div class="ow-application-title"><a class="application-back-arrow" href="{{ auth()->user()->hasRole('user') ? route('one-w.new') : route('one-w.search') }}" aria-label="Back to request selection">←</a><h1>Mirpur Development Authority</h1><h2>{{ $requestType->name }}</h2><p lang="ur" dir="rtl">{{ $requestType->name_ur }}</p></div>
            @if($errors->any())<div class="alert alert-danger mx-3" role="alert">{{ $errors->first() }}</div>@endif
            <dl class="ow-property-grid ow-three-columns">
                @foreach(['Sector' => $property->sector?->name, 'Block' => $property->block?->name, 'Plot number' => $property->plot_no] as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ $value ?? '—' }}</dd></div>
                @endforeach
            </dl>
        </section>
        <section class="ow-card">
            <div class="ow-card-head"><h2>Current Owners</h2></div>
            <div class="ow-card-body">
                @forelse($property->currentOwners as $owner)
                    <fieldset class="ow-party" data-owner>
                        <legend>{{ $owner->applicant_name ?? 'Owner' }}</legend>
                        <div class="ow-form-grid">
                            <div><label>Owner Name<input class="form-control" placeholder="Owner name" value="{{ $owner->applicant_name }}" readonly></label></div>
                            <div><label>Father Name<input class="form-control" placeholder="Father name" value="{{ $owner->father_husband_name }}" readonly></label></div>
                            <div><label>CNIC<input class="form-control" placeholder="CNIC" value="{{ $owner->cnic ?: $owner->old_nic }}" readonly></label></div>
                            @foreach(['cnic_front' => 'CNIC Front', 'cnic_back' => 'CNIC Back'] as $field => $label)
                                @include('one-w.document-input', ['name' => 'owner_documents[' . $owner->id . '][' . $field . ']', 'key' => 'owner_documents.' . $owner->id . '.' . $field, 'label' => $label])
                            @endforeach
                        </div>
                        <label class="ow-check"><input type="checkbox" name="selected_owners[]" value="{{ $owner->id }}" data-owner-selected @checked(in_array($owner->id, old('selected_owners', $formData['selected_owners'] ?? $property->currentOwners->pluck('id')->all())))> Send Request</label>
                        <fieldset data-owner-options>
                            <legend>Who is making the request?</legend>
                            <div class="ow-radio-row">
                                @foreach(['self' => 'Self', 'attorney' => 'Attorney', 'guardian' => 'Guardian', 'court_decree' => 'Court Order / Decree'] as $mode => $label)
                                    <label><input type="radio" name="owner_modes[{{ $owner->id }}]" value="{{ $mode }}" @checked(old('owner_modes.' . $owner->id, $formData['owner_modes'][$owner->id] ?? 'self') === $mode)> {{ $label }}</label>
                                @endforeach
                            </div>
                            <fieldset class="ow-representative" data-owner-representative>
                                <legend>Attorney / Guardian / Court Order Details</legend>
                                @include('one-w.representative-fields', ['prefix' => 'owner_representatives[' . $owner->id . ']', 'key' => 'owner_representatives.' . $owner->id, 'person' => $formData['owner_representatives'][$owner->id] ?? []])
                            </fieldset>
                        </fieldset>
                    </fieldset>
                @empty
                    <p class="ow-muted">No current owners are recorded for this property.</p>
                @endforelse
                <label class="ow-check"><input type="checkbox" id="sharedOwner" name="shared_owner" value="1" @checked(old('shared_owner', $formData['shared_owner'] ?? false))> Use shared attorney for all selected owners</label>
                <fieldset class="ow-representative" id="sharedOwnerFields">
                    <legend>Shared Attorney Details</legend>
                    @include('one-w.representative-fields', ['prefix' => 'shared_owner_representative', 'key' => 'shared_owner_representative', 'person' => $formData['shared_owner_representative'] ?? []])
                </fieldset>
            </div>
        </section>
        <section class="ow-card">
            <div class="ow-card-head"><h2>Buyer / Receiver Details</h2></div>
            <div class="ow-card-body">
                <div id="buyers">
                    @foreach(old('buyers', $formData['buyers'] ?? [0 => []]) as $index => $buyer)
                        @include('one-w.buyer-fields')
                    @endforeach
                </div>
                <div class="ow-actions"><button type="button" class="ow-button ow-button--primary" id="addBuyer">+ Add Another Buyer</button></div>
                <label class="ow-check"><input type="checkbox" id="sharedBuyer" name="shared_buyer" value="1" @checked(old('shared_buyer', $formData['shared_buyer'] ?? false))> Use shared representative for all buyers / receivers</label>
                <fieldset class="ow-representative" id="sharedBuyerFields">
                    <legend>Shared Representative Details</legend>
                    @include('one-w.representative-fields', ['prefix' => 'shared_buyer_representative', 'key' => 'shared_buyer_representative', 'person' => $formData['shared_buyer_representative'] ?? []])
                </fieldset>
            </div>
        </section>
        <section class="ow-card">
            <div class="ow-card-body">
                <label for="applicationRemarks">Request Remarks</label><textarea id="applicationRemarks" placeholder="Enter request remarks" name="remarks" class="form-control" rows="3" maxlength="5000">{{ old('remarks', $submission?->remarks) }}</textarea>
                
                <div class="ow-review-submit"><button class="ow-button ow-button--primary" type="submit">{{ $submission ? 'Update Request' : 'Submit Request' }}</button></div>
            </div>
        </section>
    </form>
    <template id="buyerTemplate">@include('one-w.buyer-fields', ['index' => '__INDEX__', 'buyer' => []])</template>
</div>
@include('one-w.application-script')
</x-app-layout>
