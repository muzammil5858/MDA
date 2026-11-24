<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\OneWindowRequest;
use App\Models\OneWindowRequestType;
use App\Models\Property;
use App\Models\Sector;
use App\Models\SubBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OneWindowController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()->hasRole('one_w'), 403);
            return $next($request);
        });
    }

    public function search(Request $request)
    {
        $sectors = Sector::orderBy('name')->get();
        $blocks = Block::where('sector_id', $request->old('sector_id'))->orderBy('name')->get();
        $subBlocks = SubBlock::where('block_id', $request->old('block_id'))->orderBy('name')->get();

        return view('one-w.search', compact('sectors', 'blocks', 'subBlocks'));
    }

    public function results(Request $request)
    {
        $data = $request->validate([
            'sector_id' => ['required', 'integer', 'exists:sectors,id'],
            'block_id' => ['required', 'integer', Rule::exists('blocks', 'id')->where('sector_id', $request->sector_id)],
            'sub_block_id' => ['nullable', 'integer', Rule::exists('sub_blocks', 'id')->where('block_id', $request->block_id)],
            'plot_no' => 'required|string|max:100',
        ]);
        $properties = Property::with(['sector', 'block', 'subBlock'])
            ->where('sector_id', $data['sector_id'])->where('block_id', $data['block_id'])
            ->when($data['sub_block_id'] ?? null, fn ($query, $id) => $query->where('sub_block_id', $id))
            ->where('plot_no', trim($data['plot_no']))->orderBy('id')->paginate(10)->withQueryString();

        return view('one-w.results', compact('properties'));
    }

    public function detail(Property $property)
    {
        $property->load(['payment', 'plotHistories', 'attachment', 'sector', 'block', 'subBlock']);

        return view('property.formDetail', compact('property'));
    }

    public function create(Request $request, Property $property)
    {
        $property->load(['sector', 'block', 'subBlock', 'currentOwners']);
        $types = OneWindowRequestType::where('is_active', true)->orderBy('id')->get();
        $submission = OneWindowRequest::where('property_id', $property->id)
            ->where('one_w_userid', $request->user()->id)->latest('id')->first();
        $token = bin2hex(random_bytes(24));
        $request->session()->put('one_w_submission.' . $token, $property->id);

        return view('one-w.create', compact('property', 'types', 'token', 'submission'));
    }

    public function store(Request $request, Property $property)
    {
        $data = $request->validate([
            'request_type_id' => ['required', 'integer', Rule::exists('request_types', 'id')->where('is_active', true)],
            'remarks' => 'nullable|string|max:5000',
            'submission_token' => 'required|string|size:48',
        ]);
        abort_unless($request->session()->get('one_w_submission.' . $data['submission_token']) === $property->id, 419);
        $updated = DB::transaction(function () use ($request, $property, $data) {
            $property = Property::with(['sector', 'block', 'subBlock', 'currentOwners'])->lockForUpdate()->findOrFail($property->id);
            $submission = OneWindowRequest::where('property_id', $property->id)
                ->where('one_w_userid', $request->user()->id)->latest('id')->lockForUpdate()->first();
            if ($submission) {
                $submission->update([
                    'request_type_id' => $data['request_type_id'],
                    'remarks' => $data['remarks'] ?? null,
                ]);

                return true;
            }

            OneWindowRequest::create([
                'property_id' => $property->id,
                'one_w_userid' => $request->user()->id,
                'request_type_id' => $data['request_type_id'],
                'remarks' => $data['remarks'] ?? null,
                'status' => 'Submitted',
                'current_stage' => 'One Window',
                'property_snapshot' => [
                    'sector' => $property->sector?->name,
                    'block' => $property->block?->name,
                    'sub_block' => $property->subBlock?->name,
                    'plot_no' => $property->plot_no,
                    'size' => $property->size,
                ],
                'current_owners_snapshot' => $property->currentOwners->map(fn ($owner) => $owner->only([
                    'applicant_name', 'father_husband_name', 'cnic', 'old_nic',
                    'date_of_transfer', 'address_temporary', 'address_permanent', 'transfer_order_no',
                ]))->all(),
            ]);

            return false;
        });
        $request->session()->forget('one_w_submission.' . $data['submission_token']);

        return redirect()->route('one-w.requests')->with(
            'success',
            $updated ? 'Request updated successfully.' : 'Request submitted successfully.'
        );
    }

    public function index(Request $request)
    {
        $requests = OneWindowRequest::with('type')->where('one_w_userid', $request->user()->id)
            ->latest('id')->paginate(10);

        return view('one-w.index', compact('requests'));
    }

    public function show(Request $request, OneWindowRequest $submission)
    {
        abort_unless($submission->one_w_userid === $request->user()->id, 403);
        $submission->load('type');

        return view('one-w.show', compact('submission'));
    }

    public function track(Request $request, OneWindowRequest $submission)
    {
        abort_unless($submission->one_w_userid === $request->user()->id, 403);
        $submission->load('type');

        $progress = $submission->trackingProgress();

        return view('one-w.track', compact('submission', 'progress'));
    }
}
