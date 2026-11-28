<?php

namespace App\Http\Controllers;

use App\Models\OneWindowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OneWindowReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()->hasRole('record-clerk'), 403);
            return $next($request);
        })->only(['clerkIndex', 'review', 'saveReview']);

        $this->middleware(function ($request, $next) {
            abort_unless($request->user()->hasAnyRole(['town_planner', 'Accountant', 'lawyer']), 403);
            return $next($request);
        })->only(['hdmIndex', 'hdmDetail', 'townPropertyDetail']);
    }

    public function clerkIndex(Request $request)
    {
        $clerkStatus = $request->validate(['status' => 'nullable|in:pending,approved,rejected,objection'])['status'] ?? 'pending';
        $submissions = OneWindowRequest::forRequestType($request)->with(['type', 'submittedBy'])->where('submission_route', 'record_clerk')
            ->where(function ($query) use ($clerkStatus) {
                $query->where('record_clerk_status', $clerkStatus);
                if ($clerkStatus === 'rejected') {
                    $query->orWhere('status', 'Rejected')->orWhereExists(function ($docs) {
                        $docs->selectRaw('1')->from('request_clerk_documents as rejected_docs')
                            ->whereColumn('rejected_docs.request_id', 'requests.id')
                            ->whereColumn('rejected_docs.revision', 'requests.revision')
                            ->where('rejected_docs.data->decision', 'rejected');
                    });
                }
            })->latest('updated_at')->latest('id')->paginate(10)->withQueryString();
        $queue = 'clerk';

        return view('one-w.review-list', compact('submissions', 'queue', 'clerkStatus'));
    }

    public function review(OneWindowRequest $submission)
    {
        abort_unless($submission->submission_route === 'record_clerk', 404);
        $submission->load(['type', 'submittedBy', 'recordClerk']);
        $queue = 'clerk';

        return view('one-w.submitted-application', compact('submission', 'queue'));
    }

    public function saveReview(Request $request, OneWindowRequest $submission)
    {
        $data = $request->validate([
            'record_clerk_status' => 'required|in:approved,rejected',
            'record_clerk_remarks' => 'required|string|max:5000',
            'record_clerk_date' => 'required|date_format:Y-m-d',
            'revision' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $submission, $data) {
            $submission = OneWindowRequest::lockForUpdate()->findOrFail($submission->id);
            abort_unless($submission->submission_route === 'record_clerk', 404);
            abort_if($submission->revision !== (int) $data['revision'], 409, 'This request has changed. Reload it before reviewing.');
            abort_if($submission->record_clerk_status !== 'pending', 409, 'This request has already been reviewed.');

            $approved = $data['record_clerk_status'] === 'approved';
            $submission->update([
                'record_clerk_status' => $data['record_clerk_status'],
                'record_clerk_remarks' => $data['record_clerk_remarks'],
                'record_clerk_date' => $data['record_clerk_date'],
                'record_clerk_userid' => $request->user()->id,
                'record_clerk_reviewed_at' => now(),
                'status' => $approved ? 'In Progress' : 'Rejected',
                'current_stage' => $approved ? 'Section Reports' : 'Record Verification',
            ]);
        });

        return redirect()->route('one-w.review.index', [
            'status' => $data['record_clerk_status'],
            'request_type_id' => $submission->request_type_id,
        ])->with(
            'success',
            $data['record_clerk_status'] === 'approved' ? 'Request approved and forwarded to Town Planner, Accountant and Lawyer.' : 'Request rejected.'
        );
    }

    public function hdmIndex()
    {
        $submissions = OneWindowRequest::with(['type', 'submittedBy'])
            ->whereIn('current_stage', ['HDM', 'Section Reports'])->where('record_clerk_status', 'approved')
            ->latest('record_clerk_reviewed_at')->latest('id')->paginate(10);
        $queue = 'hdm';

        return view('one-w.review-list', compact('submissions', 'queue'));
    }

    public function hdmDetail(OneWindowRequest $submission)
    {
        abort_unless($submission->record_clerk_status === 'approved' && in_array($submission->current_stage, ['HDM', 'Section Reports'], true), 404);

        $submission->load(['type', 'submittedBy', 'recordClerk']);

        return view('one-w.submitted-application', compact('submission'));
    }

    public function townPropertyDetail(Request $request, OneWindowRequest $submission)
    {
        abort_unless($request->user()->hasAnyRole(['town_planner','Accountant']),403);
        abort_unless($submission->record_clerk_status === 'approved' && in_array($submission->current_stage,['HDM','Section Reports'],true),404);
        $property=$submission->property;
        abort_unless($property,404);
        $property->load(['payment','plotHistories','attachment','sector','block','subBlock','currentOwners']);
        return view('property.formDetail',compact('property'));
    }

    private function propertyReview(OneWindowRequest $submission, string $queue)
    {
        $submission->load(['type', 'submittedBy', 'recordClerk', 'property.payment', 'property.plotHistories',
            'property.attachment', 'property.sector', 'property.block', 'property.subBlock', 'property.currentOwners']);
        $property = $submission->property;
        abort_unless($property, 404);
        $reviewSubmission = $submission;
        $reviewQueue = $queue;

        return view('property.formDetail', compact('property', 'reviewSubmission', 'reviewQueue'));
    }
}
