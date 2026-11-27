<x-app-layout><div class="ow-shell">
<div class="ow-toolbar"><h1>{{ $section === 'town_planner' ? 'Town Planner' : 'Lawyer' }} Report</h1><a class="ow-button" href="{{ route('one-w.hdm.index') }}">Back</a></div>
@include('one-w.property-summary',['summary'=>$submission->property_snapshot ?? []])
<form class="ow-card" method="POST" action="{{ route('one-w.section.store',[$submission,$section]) }}">@csrf
<input type="hidden" name="revision" value="{{ $submission->revision }}">
<div class="ow-card-body">@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<label for="sectionRemarks">Report / Remarks</label><textarea class="form-control" id="sectionRemarks" name="remarks" rows="5" maxlength="5000" dir="auto" required>{{ old('remarks') }}</textarea>
<button class="ow-button ow-button--primary mt-3" type="submit">Submit</button></div></form>
</div></x-app-layout>
