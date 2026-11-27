<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\OneWindowRequest;
use App\Models\OneWindowRequestType;
use App\Models\Property;
use App\Models\Sector;
use App\Models\SubBlock;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OneWindowController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()->hasAnyRole(['one_w', 'user']), 403);
            return $next($request);
        })->except('document');
    }

    private function propertyQuery(Request $request): Builder
    {
        $query = Property::query();
        if ($request->user()->hasRole('one_w') && !$request->user()->hasRole('user')) {
            return $query;
        }
        $cnic = str_replace(['-', ' '], '', (string) $request->user()->cnic);
        if ($cnic === '') {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('currentOwners', fn ($owners) => $owners->whereRaw(
            "REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic]
        ));
    }

    public function home(Request $request)
    {
        abort_unless($request->user()->hasRole('user'),403);
        $properties=$this->propertyQuery($request)->with(['sector','block'])->get();
        return view('one-w.home',compact('properties'));
    }

    public function newRequest(Request $request)
    {
        abort_unless($request->user()->hasRole('user'),403);
        $properties=$this->propertyQuery($request)->whereNotIn('id', OneWindowRequest::where('one_w_userid',$request->user()->id)->select('property_id'))->with(['sector','block'])->get();
        $types=OneWindowRequestType::where('is_active',true)->orderBy('id')->get();
        return view('one-w.new-request',compact('properties','types'));
    }

    public function profile(Request $request)
    {
        abort_unless($request->user()->hasRole('user'),403);
        $properties=$this->propertyQuery($request)->with(['currentOwners'=>fn($query)=>$query->whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?",[str_replace(['-',' '],'',(string)$request->user()->cnic)])])->get();
        $full=$request->boolean('full');
        return view('one-w.profile',compact('properties','full'));
    }

    public function myDetails(Request $request)
    {
        $cnic = str_replace(['-', ' '], '', (string) $request->user()->cnic);
        $ownerProperties = \App\Models\CurrentOwner::whereRaw(
            "REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic]
        )->select('property_id');
        $properties = Property::whereIn('id', $ownerProperties)
            ->when($cnic === '', fn ($query) => $query->whereRaw('1 = 0'))
            ->with([
                'sector', 'block', 'subBlock',
                'currentOwners' => fn ($owners) => $owners->whereRaw(
                    "REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic]
                ),
            ])->orderBy('id')->paginate(10);

        return view('one-w.my-details', compact('properties'));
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
        $properties = $this->propertyQuery($request)->with(['sector', 'block', 'subBlock', 'currentOwners'])
            ->where('sector_id', $data['sector_id'])->where('block_id', $data['block_id'])
            ->when($data['sub_block_id'] ?? null, fn ($query, $id) => $query->where('sub_block_id', $id))
            ->where('plot_no', trim($data['plot_no']))->orderBy('id')->paginate(10)->withQueryString();

        $types = OneWindowRequestType::where('is_active', true)->orderBy('id')->get();
        $previousTypes = OneWindowRequest::where('one_w_userid', $request->user()->id)
            ->whereIn('property_id', $properties->pluck('id'))->orderBy('id')->get()
            ->keyBy('property_id')->map->request_type_id;

        return view('one-w.results', compact('properties', 'types', 'previousTypes'));
    }

    public function detail(Request $request, Property $property)
    {
        abort_unless($this->propertyQuery($request)->whereKey($property->id)->exists(), 403);
        $property->load(['payment', 'plotHistories', 'attachment', 'sector', 'block', 'subBlock', 'currentOwners']);

        return view($request->boolean('full') ? 'property.formDetail' : 'one-w.property-detail', compact('property'));
    }

    public function create(Request $request, Property $property)
    {
        abort_unless($this->propertyQuery($request)->whereKey($property->id)->exists(), 403);
        $property->load(['sector', 'block', 'subBlock', 'currentOwners']);
        $types = OneWindowRequestType::where('is_active', true)->orderBy('id')->get();
        $submission = OneWindowRequest::where('property_id', $property->id)
            ->where('one_w_userid', $request->user()->id)->latest('id')->first();
        $selectedType = $request->validate([
            'request_type_id' => ['nullable', 'integer', Rule::exists('request_types', 'id')->where('is_active', true)],
        ])['request_type_id'] ?? $submission?->request_type_id;
        $requestType = $types->firstWhere('id', (int) $selectedType);
        $formData = $submission?->form_data ?? [];

        $token = bin2hex(random_bytes(24));
        $request->session()->put('one_w_submission.' . $token, $property->id);

        return view($requestType ? 'one-w.application' : 'one-w.type-unavailable', compact('property', 'types', 'token', 'submission', 'requestType', 'formData'));
    }

    public function store(Request $request, Property $property)
    {
        abort_unless($this->propertyQuery($request)->whereKey($property->id)->exists(), 403);
        $data = $request->validate([
            'request_type_id' => ['required', 'integer', Rule::exists('request_types', 'id')->where('is_active', true)],
            'remarks' => 'nullable|string|max:5000',
            'submission_token' => 'required|string|size:48',
        ]);
        abort_unless($request->session()->get('one_w_submission.' . $data['submission_token']) === $property->id, 419);
        $selectedRequestType = OneWindowRequestType::findOrFail($data['request_type_id']);
        $newPaths = [];
        $obsoletePaths = [];
        try {
            $updated = DB::transaction(function () use ($request, $property, $data, &$newPaths, &$obsoletePaths) {
                $property = Property::with(['sector', 'block', 'subBlock', 'currentOwners'])->lockForUpdate()->findOrFail($property->id);
                abort_unless($this->propertyQuery($request)->whereKey($property->id)->exists(), 403);
                $submission = OneWindowRequest::where('property_id', $property->id)
                    ->where('one_w_userid', $request->user()->id)->latest('id')->lockForUpdate()->first();
                $attributes = [
                    'request_type_id' => $data['request_type_id'],
                    'remarks' => $data['remarks'] ?? null,
                    'status' => 'Submitted',
                    'current_stage' => 'Record Verification',
                    'record_clerk_status' => 'pending',
                    'record_clerk_remarks' => null,
                    'record_clerk_date' => null,
                    'record_clerk_userid' => null,
                    'record_clerk_reviewed_at' => null,
                    'next_appointment_date' => null,
                    'next_appointment_time' => null,
                    'appointment_version' => 0,
                    'appointment_rescheduled' => false,
                ];
                {
                    $form = app(\App\Services\RequestApplicationService::class)->collect(
                        $request, $property, $submission?->form_data ?? [], $newPaths
                    );
                    $oldPaths = collect($submission?->form_data['files'] ?? [])->pluck('path');
                    $obsoletePaths = $oldPaths->diff(collect($form['files'])->pluck('path'))->all();
                    $attributes += [
                        'form_data' => $form,
                        'submission_route' => 'record_clerk',
                    ];
                }
                // Refresh submission snapshots on resubmission as well as on first creation.
                $attributes['property_snapshot'] = [
                    'sector'=>$property->sector?->name, 'block'=>$property->block?->name,
                    'sub_block'=>$property->subBlock?->name, 'plot_no'=>$property->plot_no, 'size'=>$property->size,
                ];
                $attributes['current_owners_snapshot'] = $property->currentOwners->map(fn($owner)=>$owner->only([
                    'id','applicant_name','father_husband_name','cnic','old_nic','date_of_transfer',
                    'address_temporary','address_permanent','transfer_order_no',
                ]))->all();
                if ($submission) {
                    $submission->update($attributes + ['revision' => $submission->revision + 1]);
                    return true;
                }
                OneWindowRequest::create($attributes + [
                    'property_id' => $property->id,
                    'one_w_userid' => $request->user()->id,
                    'property_snapshot' => [
                        'sector' => $property->sector?->name,
                        'block' => $property->block?->name,
                        'sub_block' => $property->subBlock?->name,
                        'plot_no' => $property->plot_no,
                        'size' => $property->size,
                    ],
                    'current_owners_snapshot' => $property->currentOwners->map(fn ($owner) => $owner->only([
                        'id', 'applicant_name', 'father_husband_name', 'cnic', 'old_nic',
                        'date_of_transfer', 'address_temporary', 'address_permanent', 'transfer_order_no',
                    ]))->all(),
                ]);
                return false;
            });
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($newPaths);
            throw $exception;
        }
        \Illuminate\Support\Facades\Storage::disk('local')->delete($obsoletePaths);
        $request->session()->forget('one_w_submission.' . $data['submission_token']);

        return redirect()->route('one-w.requests')->with(
            'success',
            $updated ? 'Request updated successfully.' : 'Request submitted successfully.'
        );
    }

    public function document(Request $request, OneWindowRequest $submission, string $file)
    {
        $reviewer = $request->user()->hasRole('record-clerk') && $submission->submission_route === 'record_clerk';
        $hdm = $request->user()->hasAnyRole(['town_planner', 'Accountant', 'lawyer']) && $submission->record_clerk_status === 'approved' && in_array($submission->current_stage, ['HDM', 'Section Reports'], true);
        abort_unless($submission->one_w_userid === $request->user()->id || $reviewer || $hdm, 403);
        $document = collect($submission->form_data['files'] ?? [])->firstWhere('id', $file);
        abort_unless($document && \Illuminate\Support\Facades\Storage::disk('local')->exists($document['path']), 404);

        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        $mime = $disk->mimeType($document['path']);
        if ($request->boolean('preview') && in_array($mime, ['image/jpeg', 'image/png'], true)) {
            return response()->file($disk->path($document['path']), [
                'Content-Type' => $mime,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->download($document['path'], $document['name']);
    }

    public function orders(Request $request)
    {
        $orders = OneWindowRequest::with('type')->where('one_w_userid', $request->user()->id)
            ->whereIn('status', ['Issued', 'Completed'])->latest('id')->paginate(10);
        return view('one-w.orders', compact('orders'));
    }

    public function index(Request $request)
    {
        $requests = OneWindowRequest::with('type')->where('one_w_userid', $request->user()->id)
            ->latest('id')->paginate(10);

        $base = OneWindowRequest::where('one_w_userid', $request->user()->id);
        $counts = ['total'=>(clone $base)->count(), 'pending'=>(clone $base)->where('record_clerk_status','pending')->count(), 'approved'=>(clone $base)->where('record_clerk_status','approved')->count()];
        return view('one-w.index', compact('requests','counts'));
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

        $reports = DB::table('request_section_submissions')->where('request_id', $submission->id)
            ->where('revision', $submission->revision)->get()->keyBy('section_role');

        return view('one-w.track', compact('submission', 'reports'));
    }
}
