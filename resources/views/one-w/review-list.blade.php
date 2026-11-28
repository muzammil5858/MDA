<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>{{ $queue === 'clerk' ? (($clerkStatus ?? 'pending') === 'approved' ? 'Approved Requests' : (($clerkStatus ?? 'pending') === 'rejected' ? 'Rejected Requests' : (($clerkStatus ?? 'pending') === 'objection' ? 'Objection Requests' : 'Requests'))) : (auth()->user()->hasRole('town_planner') ? 'Town Planner Requests' : (auth()->user()->hasRole('Accountant') ? 'Accountant Requests' : 'Lawyer Requests')) }}</h1></div>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    <section class="ow-card">
        <table class="ow-table ow-review-table">
            <thead><tr><th>Name</th><th>Father Name</th><th>Sector</th><th>Block</th><th>Plot number</th><th>Request Type</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($submissions as $submission)
                    <tr>
                        <td data-label="Name">
                            @forelse($submission->current_owners_snapshot ?? [] as $owner)
                                <div>{{ $owner['applicant_name'] ?? '—' }}</div>
                            @empty — @endforelse
                            <span class="ow-cell-muted">Submitted by {{ $submission->submittedBy?->name ?? '—' }}</span>
                        </td>
                        <td data-label="Father Name">
                            @forelse($submission->current_owners_snapshot ?? [] as $owner)
                                <div>{{ $owner['father_husband_name'] ?? '—' }}</div>
                            @empty — @endforelse
                        </td>
                        <td data-label="Sector">{{ $submission->property_snapshot['sector'] ?? '—' }}</td>
                        <td data-label="Block">{{ $submission->property_snapshot['block'] ?? '—' }}</td>
                        <td data-label="Plot number"><strong>{{ $submission->property_snapshot['plot_no'] ?? '—' }}</strong></td>
                        <td data-label="Request Type">{{ $submission->type?->name ?? '—' }}@unless(auth()->user()->hasAnyRole(['town_planner','Accountant']))<span class="ow-cell-muted" lang="ur" dir="rtl">{{ $submission->type?->name_ur }}</span>@endunless</td>
                        <td data-label="Status"><span class="ow-status" data-status="{{ $submission->record_clerk_status }}">{{ in_array($submission->submission_route, ['hdm', 'section_reports'], true) ? $submission->status : ucfirst($submission->record_clerk_status) }}</span></td>
                        <td data-label="Action" class="ow-cell-actions">
                            <div class="ow-actions">
                                @if($queue === 'clerk')
                                    <a class="ow-button ow-button--primary" href="{{ route('one-w.review.show', $submission) }}">{{ $submission->record_clerk_status === 'pending' ? 'Action' : 'Detail' }}</a>
                                    <a class="ow-button" href="{{ route('one-w.review.track', $submission) }}">Track</a>
                                @else
                                    @if(auth()->user()->hasAnyRole(['town_planner','Accountant']))
                                        <a class="ow-button" href="{{ route('one-w.hdm.property', $submission) }}">Detail</a>
                                        <a class="ow-button" href="{{ route('one-w.hdm.show', $submission) }}">Appli.</a>
                                    @else
                                        <a class="ow-button" href="{{ route('one-w.hdm.show', $submission) }}">Detail</a>
                                    @endif
                                    @if(auth()->user()->hasRole('Accountant'))
                                        <a class="ow-button ow-button--primary" href="{{ route('one-w.accountant.create', $submission) }}">Form</a>
                                    @elseif(auth()->user()->hasRole('lawyer') && !auth()->user()->hasRole('town_planner'))
                                        @php($lawyerSubmitted = \Illuminate\Support\Facades\DB::table('request_section_submissions')->where('request_id',$submission->id)->where('revision',$submission->revision)->where('section_role','lawyer')->exists())
                                        <form method="POST" action="{{ route('one-w.section.store',[$submission,'lawyer']) }}" class="m-0">@csrf
                                            <input type="hidden" name="revision" value="{{ $submission->revision }}">
                                            <button type="submit" class="ow-button ow-button--primary" @disabled($lawyerSubmitted)>{{ $lawyerSubmitted ? 'Submitted' : 'Submit' }}</button>
                                        </form>
                                    @else
                                        <a class="ow-button ow-button--primary" href="{{ route('one-w.section.create', [$submission, auth()->user()->hasRole('town_planner') ? 'town_planner' : 'lawyer']) }}">Form</a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="ow-empty">{{ $queue === 'clerk' ? 'No requests in this list.' : 'No requests awaiting section review.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div class="ow-pagination">{{ $submissions->links() }}</div>
</div>
</x-app-layout>
