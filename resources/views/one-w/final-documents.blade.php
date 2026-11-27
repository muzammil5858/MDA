<x-app-layout><div class="ow-shell">
<div class="ow-toolbar"><div><h1>Property Request Details</h1><span class="ow-muted">View only · Request #{{ $submission->id }}</span></div><a class="ow-button" href="{{ route('one-w.documents.final') }}">Back to Final Files</a></div>
@include('one-w.property-summary',['summary'=>$submission->property_snapshot??[]])
@include('one-w.application-summary')
<section class="ow-card"><div class="ow-card-head"><h2>Request Remarks</h2></div><div class="ow-card-body"><p dir="auto">{{ $submission->remarks ?: '—' }}</p></div></section>
<section class="ow-card"><div class="ow-card-head"><h2>Deposit Documents</h2></div><div class="ow-card-body ow-slip-grid">
@foreach($slips as $key=>$label)
@php($document=$saved['files']['slips.'.$key.'.file']??null)
<div><h3>{{ $label }}</h3>
@if($document)@include('one-w.final-file',['document'=>$document])@else<p>Not uploaded</p>@endif
@if(isset($saved['slips'][$key]))<dl class="ow-meta">@foreach(['number'=>$key==='stamp_duty'?'Stamp No':'Challan No','amount'=>'Paid Amount','date'=>'Date'] as $field=>$fieldLabel)<div><dt>{{ $fieldLabel }}</dt><dd>{{ $saved['slips'][$key][$field]??'—' }}</dd></div>@endforeach</dl>@endif
</div>@endforeach
</div></section>
@foreach($saved['witnesses'] as $index=>$witness)
<section class="ow-card"><div class="ow-card-head"><h2>Witness {{ $index+1 }}</h2></div><div class="ow-card-body ow-person-layout"><dl class="ow-person-fields">
@foreach(['name'=>'Name','father_name'=>'Father Name','cnic'=>'CNIC','address'=>'Address'] as $field=>$label)<div><dt>{{ $label }}</dt><dd dir="auto">{{ $witness[$field]??'—' }}</dd></div>@endforeach
</dl><div class="ow-person-documents">@foreach(['cnic_front'=>'CNIC (Front)','cnic_back'=>'CNIC (Back)'] as $field=>$label)<div><h3>{{ $label }}</h3>@if(isset($saved['files']['witnesses.'.$index.'.'.$field]))@include('one-w.final-file',['document'=>$saved['files']['witnesses.'.$index.'.'.$field]])@else<p>Not uploaded</p>@endif</div>@endforeach</div></div></section>
@endforeach
<section class="ow-card"><div class="ow-card-head"><h2>Clerk Decision</h2></div><div class="ow-card-body"><dl class="ow-meta"><div><dt>Status</dt><dd>{{ ucfirst($saved['decision']) }}</dd></div><div><dt>Date</dt><dd>{{ $saved['review_date']??'—' }}</dd></div><div><dt>Remarks</dt><dd dir="auto">{{ $saved['remarks']??'—' }}</dd></div></dl></div></section>
</div></x-app-layout>
