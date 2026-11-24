<x-app-layout>
<div class="ow-shell">
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @include('one-w.property-summary', ['summary' => $submission?->property_snapshot ?? ['sector' => $property->sector?->name, 'block' => $property->block?->name, 'sub_block' => $property->subBlock?->name, 'plot_no' => $property->plot_no, 'size' => $property->size]])
    @include('one-w.owners', ['owners' => $submission?->current_owners_snapshot ?? $property->currentOwners->toArray()])
    <form method="POST" action="{{ route('one-w.store', $property) }}" class="ow-card">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $token }}">
        <div class="ow-card-head"><h2>Request Type</h2></div>
        <div class="ow-card-body">
            @if($submission && !$types->contains('id', $submission->request_type_id))
                <p class="ow-muted">Choose a separate Boundary Wall Permission or Map Permission option to update this request.</p>
            @endif
            @foreach($types as $type)
                <label class="ow-request-option">
                    <input class="mr-3" type="radio" required name="request_type_id" value="{{ $type->id }}" @checked(old('request_type_id', $submission?->request_type_id) == $type->id)>
                    <span>{{ $type->name }}</span>
                    <span class="ow-option-urdu" lang="ur" dir="rtl">{{ $type->name_ur }}</span>
                </label>
            @endforeach
            <div class="form-group mt-3">
                <label for="requestRemarks">Request Remarks</label>
                <textarea id="requestRemarks" name="remarks" class="form-control" rows="3" maxlength="5000">{{ old('remarks', $submission?->remarks) }}</textarea>
                @error('remarks')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <button class="ow-button ow-button--primary mt-3" type="submit">{{ $submission ? 'Update Request' : 'Submit Request' }}</button>
        </div>
    </form>
</div>
</x-app-layout>
