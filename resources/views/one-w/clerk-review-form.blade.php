    @if($queue === 'clerk' && $submission->record_clerk_status === 'pending')
        <form method="POST" action="{{ route('one-w.review.store', $submission) }}" class="ow-card">
            @csrf
            <input type="hidden" name="revision" value="{{ $submission->revision }}">
            <div class="ow-card-head"><h2>Record Clerk Review</h2></div>
            <div class="ow-card-body">
                @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                <div class="ow-review-form">
                    <div><label for="clerkStatus">Status</label><select class="form-control" name="record_clerk_status" id="clerkStatus" required>
                        <option value="">Select status</option>
                        <option value="approved" @selected(old('record_clerk_status') === 'approved')>Accept</option>
                        <option value="rejected" @selected(old('record_clerk_status') === 'rejected')>Reject</option>
                    </select></div>
                    <div><label for="clerkRemarks">Remarks</label><textarea class="form-control" name="record_clerk_remarks" id="clerkRemarks" rows="3" maxlength="5000" dir="auto" required>{{ old('record_clerk_remarks') }}</textarea></div>
                    <div><label for="clerkDate">Date</label><input class="form-control" type="date" name="record_clerk_date" id="clerkDate" value="{{ old('record_clerk_date', now()->toDateString()) }}" required></div>
                </div>
                <div class="ow-review-submit"><button type="submit" class="ow-button ow-button--primary">Submit</button></div>
            </div>
        </form>
    @else
        @include('one-w.review-decision')
    @endif
