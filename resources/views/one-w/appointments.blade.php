<x-app-layout><div class="ow-shell">
<div class="ow-toolbar"><h1>{{ $list==='book' ? 'Book Appointment' : ($list==='booked' ? 'Appointment List' : 'Rescheduled Appointments') }}</h1></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<section class="ow-card"><table class="ow-table"><thead><tr><th>Token No.</th><th>Name / Father name</th><th>Sector</th><th>Block</th><th>Plot</th><th>Request type</th><th>Appointment</th><th>Action</th></tr></thead><tbody>
@forelse($submissions as $submission)
<tr><td data-label="Token No."><strong>{{ $submission->token_no ?? '—' }}</strong></td><td data-label="Name / Father name">@foreach($submission->current_owners_snapshot??[] as $owner)<div>{{ $owner['applicant_name']??'—' }}<span class="ow-cell-muted">{{ $owner['father_husband_name']??'—' }}</span></div>@endforeach</td><td data-label="Sector">{{ $submission->property_snapshot['sector']??'—' }}</td><td data-label="Block">{{ $submission->property_snapshot['block']??'—' }}</td><td data-label="Plot">{{ $submission->property_snapshot['plot_no']??'—' }}</td><td data-label="Request type">{{ $submission->type?->name }}</td><td data-label="Appointment">{{ $submission->next_appointment_date ? \Illuminate\Support\Carbon::parse($submission->next_appointment_date)->format('d M Y').' · '.\Illuminate\Support\Carbon::parse($submission->next_appointment_time)->format('h:i A') : 'Not booked' }}</td>
<td data-label="Action"><div class="ow-actions"><a class="ow-button" href="{{ route('one-w.review.show',$submission) }}">Detail</a><button type="button" class="ow-button ow-button--primary" data-appointment-url="{{ route('one-w.appointments.store',$submission) }}" data-revision="{{ $submission->revision }}" data-version="{{ $submission->appointment_version }}" data-date="{{ $submission->next_appointment_date }}" data-time="{{ substr($submission->next_appointment_time??'',0,5) }}">{{ $list==='book'?'Appointment':'Edit Appointment' }}</button></div></td></tr>
@empty<tr><td colspan="8" class="ow-empty">No requests in this list.</td></tr>@endforelse
</tbody></table></section><div class="ow-pagination">{{ $submissions->links() }}</div>
<dialog id="appointmentDialog" class="ow-dialog" aria-labelledby="appointmentTitle"><form method="POST" id="appointmentForm">@csrf
<input type="hidden" name="revision" id="appointmentRevision"><input type="hidden" name="appointment_version" id="appointmentVersion">
<div class="ow-card-head"><h2 id="appointmentTitle">Appointment</h2><button type="button" id="closeAppointment" class="ow-dialog-close" aria-label="Close">&times;</button></div>
<div class="ow-card-body"><label for="appointmentDate">Date</label><input class="form-control" type="date" name="appointment_date" id="appointmentDate" min="{{ today()->toDateString() }}" required><label class="mt-3" for="appointmentTime">Time</label><input class="form-control" type="time" name="appointment_time" id="appointmentTime" required><button type="submit" class="ow-button ow-button--primary mt-3">Submit</button></div></form></dialog>
</div><script>
document.addEventListener('DOMContentLoaded',()=>{
const dialog=document.getElementById('appointmentDialog');
document.querySelectorAll('[data-appointment-url]').forEach(button=>button.addEventListener('click',()=>{
document.getElementById('appointmentForm').action=button.dataset.appointmentUrl;
document.getElementById('appointmentRevision').value=button.dataset.revision;
document.getElementById('appointmentVersion').value=button.dataset.version;
document.getElementById('appointmentDate').value=button.dataset.date;
document.getElementById('appointmentTime').value=button.dataset.time;
dialog.showModal();
}));document.getElementById('closeAppointment').addEventListener('click',()=>dialog.close());
});</script></x-app-layout>
