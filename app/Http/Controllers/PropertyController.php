<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Payment;
use App\Models\Block;
use App\Models\Sector;
use App\Models\PlotHistory;
use App\Models\CurrentOwner;
use App\Models\Attchement;
use App\Models\SubBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function getBlocks($sectorId)
    {
        if (empty($sectorId) || $sectorId === '') {
            return response()->json([]);
        }

        $blocks = Block::where('sector_id', $sectorId)->orderBy('name')->get();
        return response()->json($blocks);
    }

    public function getBlocksBySector($sectorId)
    {
        return $this->getBlocks($sectorId);
    }


    public function getSubBlocks($blockId)
    {
        if (empty($blockId) || $blockId === '') {
            return response()->json([]);
        }

        $subBlocks = SubBlock::where('block_id', $blockId)->orderBy('name')->get();
        return response()->json($subBlocks);
    }

    /**
     * Show the multi-step form (create).
     */
    public function create()
    {
        $property = null;
        $sectors = Sector::orderBy('name')->get();
        return view('property.form', compact('property', 'sectors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // Step 1
            'application_no'        => 'nullable|string',
            'application_date'      => 'nullable|date',
            'plot_no'               => 'required|string',
            'sector_id'             => 'required|exists:sectors,id',
            'block_id'              => 'required|exists:blocks,id',
            'sub_block_id'          => 'nullable|exists:sub_blocks,id',
            'kanal'                 => 'nullable|numeric',
            'marla'                 => 'nullable|numeric',
            'sqrft'                 => 'nullable|numeric',
            'approved_scheme'       => 'nullable|string',
            'size'                  => 'nullable|string|max:255',
            'form_no'               => 'nullable|string|max:255',
            'remarks'               => 'nullable|string',
            'initial_draft_amount'  => 'nullable|numeric',
            'initial_draft_number'  => 'nullable|string|max:255',
            'initial_draft_date'    => 'nullable|date',
            'applicant_name'        => 'nullable|string',
            'father_husband_name'   => 'nullable|string',
            'old_nic'               => 'nullable|string',
            'cnic'                  => 'nullable|string',
            'address_temporary'     => 'nullable|string',
            'address_permanent'     => 'nullable|string',
            'category'              => 'nullable|string',
            'allottee_category'     => 'nullable|string',
            'mode_allottment'       => 'nullable|string',
            'balloting_serial_no'   => 'nullable|string',
            'transfer_count'        => 'nullable|integer|min:0',
            'ownership_type'        => 'nullable|in:single,multiple',
            'complete_file_pages' => 'nullable|integer|min:1',
            'allotment_type'        => 'nullable|in:original,transferee',
            'has_adjacent_area'     => 'nullable|in:yes,no',
            'original_size'         => 'nullable|string',
            'adjacent_area'         => 'nullable|string',
            'adjacent_price'        => 'nullable|numeric',
            'adjacent_allotment_no' => 'nullable|string',
            'adjacent_allotment_date' => 'nullable|date',
            'revising_notice_no'    => 'nullable|string',
            'revising_notice_date'  => 'nullable|date',
            'revising_notice_status'=> 'nullable|in:canceled,restored',
            'revising_penalty_amount'=> 'nullable|numeric',

            // Step 2
            'total_price'             => 'nullable|numeric',
            'amount_deposited'       => 'nullable|numeric',
            'remaining_amount'       => 'nullable|numeric',
            'initial_notice_no'      => 'nullable|string',
            'initial_notice_date'    => 'nullable|date',
            'total_received_amount'  => 'nullable|numeric',
            'received_amount_date'   => 'nullable|date',
            'allotment_order_no'     => 'nullable|string',
            'allotment_order_date'   => 'nullable|date',
            'possession_slip_no'     => 'nullable|string',
            'possession_slip_date'   => 'nullable|date',
            'boundary_wall_approval' => 'nullable|string',
            'map_approval_date'      => 'nullable|date',
            'map_approval_number'    => 'nullable|string',
            'map_approval_category'  => 'nullable|string',

            // Step 3
            'transferees'               => 'nullable|array',
            'transferees.*.name'       => 'nullable|string',
            'transferees.*.father_name'=> 'nullable|string',
            'transferees.*.id_card'    => 'nullable|string',
            'transferees.*.address'    => 'nullable|string',
            'transferees.*.allottee_date' => 'nullable|date',
            'transferees.*.transfer_order_no' => 'nullable|string',

            // Current Owners
            'current_owners' => 'nullable|array',
            'current_owners.*.applicant_name' => 'nullable|string|max:255',
            'current_owners.*.father_husband_name' => 'nullable|string|max:255',
            'current_owners.*.old_nic' => 'nullable|string|max:50',
            'current_owners.*.cnic' => 'nullable|string',
            'current_owners.*.date_of_transfer' => 'nullable|date',
            'current_owners.*.address_temporary' => 'nullable|string',
            'current_owners.*.address_permanent' => 'nullable|string',
            'current_owners.*.transfer_order_no' => 'nullable|string',

            // Step 4
            'property_document'            => $request->filled('property_document_path') ? 'nullable' : 'required|file',
            'property_document_path'       => 'nullable|string',
            'adjacent_area_allotment'      => 'nullable|file',
            'allotment_order'              => 'nullable|file',
            'decision_courts'              => 'nullable|file',
            'decision_allotment_committee' => 'nullable|file',
            'decision_mda_board'           => 'nullable|file',
            'decision_revising_authority'  => 'nullable|file',
            'noting_file'                  => 'nullable|file',
            'noting_file_path'             => 'nullable|string',
            'cnic_front'                   => 'nullable|file',
        ]);

        DB::beginTransaction();
        $sector = Sector::findOrFail($request->sector_id);
        $block = Block::findOrFail($request->block_id);

        try {
            // 1) Property
            $property = Property::create([
                'application_no'       => $request->application_no,
                'application_date'     => $request->application_date,
                'plot_no'              => $request->plot_no,
                'sector_id'            => $request->sector_id,
                'block_id'             => $request->block_id,
                'sub_block_id'         => $request->sub_block_id,
                'kanal'                => $request->kanal,
                'marla'                => $request->marla,
                'sqrft'                => $request->sqrft,
                'approved_scheme'      => $request->approved_scheme,
                'size'                 => $request->size,
                'form_no'              => $request->form_no,
                'remarks'              => $request->remarks,
                'initial_draft_amount' => $request->initial_draft_amount,
                'initial_draft_number' => $request->initial_draft_number,
                'initial_draft_date'   => $request->initial_draft_date,
                'applicant_name'       => $request->applicant_name,
                'father_husband_name'  => $request->father_husband_name,
                'old_nic'              => $request->old_nic,
                'cnic'                 => $request->cnic,
                'address_temporary'    => $request->address_temporary,
                'address_permanent'    => $request->address_permanent,
                'category'             => $request->category,
                'allottee_category'    => $request->allottee_category,
                'mode_allottment'      => $request->mode_allottment,
                'balloting_serial_no'  => $request->balloting_serial_no,
                'user_id'              => auth()->id(),
                'transfer_count'       => $request->transfer_count,
                'ownership_type'       => $request->ownership_type,
                'allotment_type'       => $request->allotment_type,
                'has_adjacent_area'    => $request->has_adjacent_area,
                'original_size'        => $request->original_size,
                'adjacent_area'        => $request->adjacent_area,
                'adjacent_price'       => $request->adjacent_price,
                'adjacent_allotment_no'=> $request->adjacent_allotment_no,
                'adjacent_allotment_date' => $request->adjacent_allotment_date,
                'revising_notice_no'   => $request->revising_notice_no,
                'revising_notice_date' => $request->revising_notice_date,
                'revising_notice_status' => $request->revising_notice_status,
                'revising_penalty_amount' => $request->revising_penalty_amount,
            ]);

            // 2) Save Current Owners
            if ($request->has('current_owners')) {
                foreach ($request->current_owners as $ownerData) {
                    if (empty($ownerData['applicant_name']) &&
                        empty($ownerData['father_husband_name']) &&
                        empty($ownerData['cnic']) &&
                        empty($ownerData['old_nic'])) {
                        continue;
                    }

                    $ownerData['property_id'] = $property->id;
                    CurrentOwner::create($ownerData);
                }
            }

            // 3) Payment
            Payment::create([
                'property_id'             => $property->id,
                'total_price'             => $request->total_price,
                'amount_deposited'        => $request->amount_deposited,
                'remaining_amount'        => $request->remaining_amount,
                'initial_notice_no'       => $request->initial_notice_no,
                'initial_notice_date'     => $request->initial_notice_date,
                'total_received_amount'   => $request->total_received_amount,
                'received_amount_date'    => $request->received_amount_date,
                'allotment_order_no'      => $request->allotment_order_no,
                'allotment_order_date'    => $request->allotment_order_date,
                'possession_slip_no'      => $request->possession_slip_no,
                'possession_slip_date'    => $request->possession_slip_date,
                'boundary_wall_approval'  => $request->boundary_wall_approval,
                'map_approval_date'       => $request->map_approval_date,
                'map_approval_number'     => $request->map_approval_number,
                'map_approval_category'   => $request->map_approval_category,
            ]);

            // 4) Plot History (transferees)
            if ($request->has('transferees')) {
                foreach ($request->transferees as $row) {
                    if (empty($row['name']) && empty($row['father_name']) && empty($row['id_card']) &&
                        empty($row['address']) && empty($row['allottee_date'])) {
                        continue;
                    }
                    PlotHistory::create([
                        'property_id' => $property->id,
                        'name'        => $row['name'] ?? null,
                        'father_name' => $row['father_name'] ?? null,
                        'id_card'     => $row['id_card'] ?? null,
                        'address'       => $row['address'] ?? null,
                        'allottee_date' => $row['allottee_date'] ?? null,
                        'transfer_order_no' => $row['transfer_order_no'] ?? null,
                    ]);
                }
            }

            // 5) Attachment (files)
            $attachmentData = [
                'property_id'         => $property->id,
                'status'              => false,
                'entry_date'          => null,
                'complete_file_pages' => $request->complete_file_pages,
            ];

            if (!empty($request->property_document_path) && !$request->hasFile('property_document')) {
                $attachmentData['property_document'] = $this->normalizeStoragePath($request->property_document_path);
            }

            if (!empty($request->noting_file_path) && !$request->hasFile('noting_file')) {
                $attachmentData['noting_file'] = $this->normalizeStoragePath($request->noting_file_path);
            }

            $this->storeAttachmentFiles($request, $property, $attachmentData,
            $sector->name, $block->name );
            Attchement::create($attachmentData);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'An error occurred: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'An error occurred: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Property, current owners, payment, plot history and attachments saved successfully.',
                'redirect' => route('formList'),
            ]);
        }

        return redirect()->route('formList')->with('success', 'Property, current owners, payment, plot history and attachments saved successfully.');
    }

    /**
     * List of all submitted properties (with related data).
     */
    public function formList(Request $request)
    {
        if (!$request->has('draw')) return view('property.formlist');
        $filters = $request->validate([
            'draw' => 'required|integer|min:0', 'start' => 'nullable|integer|min:0',
            'length' => 'nullable|integer|min:1|max:100',
            'search.value' => 'nullable|string|max:255',
            'order.0.column' => 'nullable|integer|min:0|max:9',
            'order.0.dir' => 'nullable|in:asc,desc',
        ]);
        $start = (int) ($filters['start'] ?? 0);
        $length = (int) ($filters['length'] ?? 10);
        $query = Property::query()->whereNull('user_id');
        $total = (clone $query)->count();
        $search = trim($request->input('search.value', '') ?? '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                foreach (['applicant_name', 'plot_no', 'application_no', 'allotment_date', 'created_at'] as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
                foreach (['sector', 'block', 'subBlock'] as $relation) {
                    $q->orWhereHas($relation, fn ($related) => $related->where('name', 'like', "%{$search}%"));
                }
            });
        }
        $filtered = $search === '' ? $total : (clone $query)->count();
        $columns = [0 => 'id', 1 => 'applicant_name', 2 => 'plot_no', 6 => 'allotment_date', 7 => 'created_at'];
        $column = (int) $request->input('order.0.column', 7);
        $direction = $request->input('order.0.dir', 'desc');
        if (isset($columns[$column])) {
            $query->orderBy($columns[$column], $direction);
        } elseif (in_array($column, [3, 4, 5], true)) {
            [$table, $foreign] = [3 => ['sectors', 'sector_id'], 4 => ['blocks', 'block_id'], 5 => ['sub_blocks', 'sub_block_id']][$column];
            $query->orderBy(DB::table($table)->select('name')->whereColumn($table . '.id', 'properties.' . $foreign)->limit(1), $direction);
        }
        $properties = $query->orderByDesc('id')
            ->select('id', 'applicant_name', 'plot_no', 'sector_id', 'block_id', 'sub_block_id', 'allotment_date', 'created_at')
            ->with(['sector:id,name', 'block:id,name', 'subBlock:id,name'])
            ->skip($start)->take($length)->get();
        $rows = $properties->values()->map(function ($property, $index) use ($start) {
            return [
                'number' => $start + $index + 1,
                'applicant_name' => $property->applicant_name ?? 'N/A',
                'plot_no' => $property->plot_no ?? 'N/A',
                'sector' => $property->sector->name ?? 'N/A',
                'block' => $property->block->name ?? 'N/A',
                'sub_block' => $property->subBlock->name ?? 'N/A',
                'allotment_date' => $property->allotment_date ? date('d-m-Y', strtotime($property->allotment_date)) : 'N/A',
                'indexing_date' => $property->created_at ? $property->created_at->format('d-m-Y') : 'N/A',
                'edit_url' => route('formEdit', $property->id),
                'detail_url' => route('formDetail', $property->id),
                'delete_url' => route('formDelete', $property->id),
            ];
        });
        return response()->json(['draw' => (int) $filters['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $rows]);
    }

    /**
     * List of properties created by the logged-in user.
     */
    public function entriesList(Request $request)
    {
        if (!$request->has('draw')) {
            $base = Property::where('user_id', auth()->id());
            $totalEntries = (clone $base)->count();
            $uploadedEntries = (clone $base)->whereHas('attachment', fn ($q) => $q->whereNotNull('property_document')->where('property_document', '!=', ''))->count();
            $missingEntries = $totalEntries - $uploadedEntries;
            return view('property.Entries_List', compact('totalEntries', 'uploadedEntries', 'missingEntries'));
        }
        $filters = $request->validate([
            'draw' => 'required|integer|min:0', 'start' => 'nullable|integer|min:0',
            'length' => 'nullable|integer|min:1|max:100',
            'search.value' => 'nullable|string|max:255',
            'order.0.column' => 'nullable|integer|min:0|max:9',
            'order.0.dir' => 'nullable|in:asc,desc',
        ]);
        $start = (int) ($filters['start'] ?? 0);
        $length = (int) ($filters['length'] ?? 10);
        $query = Property::query()->where('user_id', auth()->id());
        $total = (clone $query)->count();
        $search = trim($request->input('search.value', '') ?? '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                foreach (['applicant_name', 'plot_no', 'application_no', 'allotment_date', 'created_at'] as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
                foreach (['sector', 'block', 'subBlock'] as $relation) {
                    $q->orWhereHas($relation, fn ($related) => $related->where('name', 'like', "%{$search}%"));
                }
            });
        }
        $filtered = $search === '' ? $total : (clone $query)->count();
        $columns = [0 => 'id', 1 => 'applicant_name', 2 => 'application_no', 3 => 'plot_no', 7 => 'created_at'];
        $column = (int) $request->input('order.0.column', 0);
        $direction = $request->input('order.0.dir', 'desc');
        if ($column === 3) {
            $query->orderByRaw("CASE WHEN plot_no IS NULL OR TRIM(plot_no) = '' THEN 1 ELSE 0 END")
                ->orderByRaw('CAST(plot_no AS UNSIGNED) ' . $direction)->orderBy('plot_no', $direction);
        } elseif (isset($columns[$column])) {
            $query->orderBy($columns[$column], $direction);
        } elseif (in_array($column, [4, 5, 6], true)) {
            [$table, $foreign] = [4 => ['sectors', 'sector_id'], 5 => ['blocks', 'block_id'], 6 => ['sub_blocks', 'sub_block_id']][$column];
            $query->orderBy(DB::table($table)->select('name')->whereColumn($table . '.id', 'properties.' . $foreign)->limit(1), $direction);
        }
        $properties = $query->orderByDesc('id')
            ->select('id', 'applicant_name', 'application_no', 'plot_no', 'sector_id', 'block_id', 'sub_block_id', 'allotment_date', 'created_at')
            ->with(['sector:id,name', 'block:id,name', 'subBlock:id,name', 'attachment:id,property_id,property_document'])
            ->skip($start)->take($length)->get();
        $rows = $properties->values()->map(function ($property, $index) use ($start) {
            return [
                'number' => $start + $index + 1,
                'applicant_name' => $property->applicant_name ?? 'N/A',
                'application_no' => $property->application_no ?? 'N/A',
                'has_file' => !empty($property->attachment->property_document),
                'plot_no' => $property->plot_no ?? 'N/A',
                'sector' => $property->sector->name ?? 'N/A',
                'block' => $property->block->name ?? 'N/A',
                'sub_block' => $property->subBlock->name ?? 'N/A',
                'allotment_date' => $property->allotment_date ? date('d-m-Y', strtotime($property->allotment_date)) : 'N/A',
                'indexing_date' => $property->created_at ? $property->created_at->format('d-m-Y') : 'N/A',
                'edit_url' => route('formEdit', $property->id),
                'detail_url' => route('formDetail', $property->id),
                'delete_url' => route('formDelete', $property->id),
            ];
        });
        return response()->json(['draw' => (int) $filters['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $rows]);
    }

    /**
     * Show a single property's full detail.
     */
    public function formDetail($id)
    {
        $property = Property::with(['payment', 'plotHistories', 'attachment', 'sector', 'block'])
            ->findOrFail($id);
        return view('property.formDetail', compact('property'));
    }

    /**
     * Edit form for an existing property.
     */
    public function formEdit($id)
    {
        $property = Property::with(['payment', 'plotHistories', 'attachment', 'sector', 'block', 'subBlock'])
            ->findOrFail($id);
        $sectors = Sector::orderBy('name')->get();
        $blocks = collect();
        $sub_blocks = collect();

        if ($property->sector_id) {
            $blocks = Block::where('sector_id', $property->sector_id)->orderBy('name')->get();
        }

        if ($property->block_id) {
            $sub_blocks = SubBlock::where('block_id', $property->block_id)->orderBy('name')->get();
        }

        return view('property.form-edit', compact('property', 'id', 'sectors', 'blocks', 'sub_blocks'));
    }

    /**
     * Update an existing property record (all tables).
     */
    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        // 🔥 Check if property_document already exists in database
        $existingAttachment = Attchement::where('property_id', $property->id)->first();
        $hasExistingDocument = $existingAttachment && !empty($existingAttachment->property_document);

        // 🔥 Remove empty file fields from request
        $fileFields = ['property_document', 'adjacent_area_allotment', 'allotment_order',
                       'decision_courts', 'decision_allotment_committee', 'decision_mda_board',
                       'decision_revising_authority', 'noting_file', 'cnic_front'];

        foreach ($fileFields as $field) {
            if ($request->has($field) && empty($request->$field)) {
                $request->request->remove($field);
            }
        }

        // 🔥 Dynamic validation rule for property_document
        $propertyDocumentRule = ($hasExistingDocument || $request->filled('property_document_path')) ? 'nullable' : 'required|file';

        $request->validate([
            'application_no'        => 'nullable|string',
            'application_date'      => 'nullable|date',
            'plot_no'               => 'required|string',
            'sector_id'             => 'required|exists:sectors,id',
            'block_id'              => 'required|exists:blocks,id',
            'sub_block_id'          => 'nullable|exists:sub_blocks,id',
            'kanal'                 => 'nullable|numeric',
            'marla'                 => 'nullable|numeric',
            'sqrft'                 => 'nullable|numeric',
            'approved_scheme'       => 'nullable|string',
            'size'                  => 'nullable|string|max:255',
            'form_no'               => 'nullable|string|max:255',
            'remarks'               => 'nullable|string',
            'initial_draft_amount'  => 'nullable|numeric',
            'initial_draft_number'  => 'nullable|string|max:255',
            'initial_draft_date'    => 'nullable|date',
            'applicant_name'        => 'nullable|string',
            'father_husband_name'   => 'nullable|string',
            'old_nic'               => 'nullable|string',
            'cnic'                  => 'nullable|string',
            'address_temporary'     => 'nullable|string',
            'address_permanent'     => 'nullable|string',
            'category'              => 'nullable|string',
            'allottee_category'     => 'nullable|string',
            'mode_allottment'       => 'nullable|string',
            'balloting_serial_no'   => 'nullable|string',
            'transfer_count'        => 'nullable|integer|min:0',
            'ownership_type'        => 'nullable|in:single,multiple',
            'allotment_type'        => 'nullable|in:original,transferee',
            'has_adjacent_area'     => 'nullable|in:yes,no',
            'original_size'         => 'nullable|string',
            'adjacent_area'         => 'nullable|string',
            'adjacent_price'        => 'nullable|numeric',
            'adjacent_allotment_no' => 'nullable|string',
            'adjacent_allotment_date' => 'nullable|date',
            'revising_notice_no'    => 'nullable|string',
            'revising_notice_date'  => 'nullable|date',
            'revising_notice_status'=> 'nullable|in:canceled,restored',
            'revising_penalty_amount'=> 'nullable|numeric',
            'total_price'           => 'nullable|numeric',
            'amount_deposited'      => 'nullable|numeric',
            'remaining_amount'      => 'nullable|numeric',
            'initial_notice_no'     => 'nullable|string',
            'initial_notice_date'   => 'nullable|date',
            'total_received_amount' => 'nullable|numeric',
            'received_amount_date'  => 'nullable|date',
            'allotment_order_no'    => 'nullable|string',
            'allotment_order_date'  => 'nullable|date',
            'possession_slip_no'    => 'nullable|string',
            'possession_slip_date'  => 'nullable|date',
            'boundary_wall_approval'=> 'nullable|string',
            'map_approval_date'     => 'nullable|date',
            'map_approval_number'   => 'nullable|string',
            'map_approval_category' => 'nullable|string',
            'transferees'           => 'nullable|array',
            'transferees.*.name'    => 'nullable|string',
            'transferees.*.father_name' => 'nullable|string',
            'transferees.*.id_card' => 'nullable|string',
            'current_owners' => 'nullable|array',
            'current_owners.*.applicant_name' => 'nullable|string|max:255',
            'current_owners.*.father_husband_name' => 'nullable|string|max:255',
            'current_owners.*.old_nic' => 'nullable|string|max:50',
            'current_owners.*.cnic' => 'nullable|string',
            'current_owners.*.date_of_transfer' => 'nullable|date',
            'current_owners.*.address_temporary' => 'nullable|string',
            'current_owners.*.address_permanent' => 'nullable|string',
            'current_owners.*.transfer_order_no' => 'nullable|string',
            'complete_file_pages'   => 'nullable|integer',
            'property_document'     => $propertyDocumentRule,
            'property_document_path' => 'nullable|string',
            'adjacent_area_allotment' => 'nullable|file',
            'allotment_order'     => 'nullable|file',
            'decision_courts'       => 'nullable|file',
            'decision_allotment_committee' => 'nullable|file',
            'decision_mda_board'    => 'nullable|file',
            'decision_revising_authority' => 'nullable|file',
            'transferees.*.address'    => 'nullable|string',
            'transferees.*.allottee_date' => 'nullable|date',
            'transferees.*.transfer_order_no' => 'nullable|string',
            'noting_file'                  => 'nullable|file',
            'noting_file_path'             => 'nullable|string',
            'cnic_front'                   => 'nullable|file',
        ]);

        DB::beginTransaction();

        try {
            $oldApplicationNo = $property->application_no;
            $newApplicationNo = $request->application_no;

            // 🔥 Store old sector/block for path change detection
            $oldSectorId = $property->sector_id;
            $oldBlockId = $property->block_id;
            $oldPlotNo = $property->plot_no;
            $oldSubBlockId   = $property->sub_block_id;

            $confirmChecked = $request->has('check_complete_file') && $request->check_complete_file == '1';
            $userId = $confirmChecked ? auth()->id() : $property->user_id;


            $watchedFields = [
    'sub_block_id', 'has_adjacent_area', 'original_size', 'adjacent_area',
    'adjacent_price', 'adjacent_allotment_no', 'adjacent_allotment_date',
    'revising_notice_no', 'revising_notice_date', 'revising_notice_status',
    'revising_penalty_amount', 'initial_draft_number',
];

$oldPropertyValues   = $property->only($watchedFields);
$oldPayment          = Payment::where('property_id', $property->id)->first();
$oldPaymentValues    = $oldPayment
    ? $oldPayment->only(['map_approval_number', 'map_approval_category'])
    : [];
$oldTransferOrderNos = PlotHistory::where('property_id', $property->id)
    ->pluck('transfer_order_no')
    ->filter()
    ->values();

$fieldsChanged = [];

// Property + Payment ke watched fields
foreach (array_merge($watchedFields, ['map_approval_number', 'map_approval_category']) as $field) {
    $old = array_key_exists($field, $oldPropertyValues)
        ? $oldPropertyValues[$field]
        : ($oldPaymentValues[$field] ?? null);
    $new = $request->$field;

    if ($this->entryValueWasAdded($old, $new)) {
        $fieldsChanged[$field] = $new;
    }
}

// transfer_order_no (PlotHistory rows se aata hai)
$newTransferOrderNos = collect($request->transferees ?? [])
    ->pluck('transfer_order_no')
    ->filter()
    ->values();

$addedTransferOrderNos = $newTransferOrderNos
    ->reject(fn ($no) => $oldTransferOrderNos->contains($no))
    ->values();

if ($addedTransferOrderNos->isNotEmpty()) {
    $fieldsChanged['transfer_order_no'] = $addedTransferOrderNos->implode(', ');
}

if (!empty($fieldsChanged)) {
    \App\Models\PropertyFieldEntry::create([
        'property_id'    => $property->id,
        'user_id'        => auth()->id(),
        'entry_date'     => now()->toDateString(),
        'fields_changed' => $fieldsChanged,
    ]);
}


            // 1) Update Property
            $property->update([
                'application_no'       => $newApplicationNo,
                'application_date'     => $request->application_date,
                'plot_no'              => $request->plot_no,
                'sector_id'            => $request->sector_id,
                'block_id'             => $request->block_id,
                'sub_block_id'         => $request->sub_block_id,
                'kanal'                => $request->kanal,
                'marla'                => $request->marla,
                'sqrft'                => $request->sqrft,
                'approved_scheme'      => $request->approved_scheme,
                'size'                 => $request->size,
                'form_no'              => $request->form_no,
                'remarks'              => $request->remarks,
                'initial_draft_amount' => $request->initial_draft_amount,
                'initial_draft_number' => $request->initial_draft_number,
                'initial_draft_date'   => $request->initial_draft_date,
                'applicant_name'       => $request->applicant_name,
                'father_husband_name'  => $request->father_husband_name,
                'old_nic'              => $request->old_nic,
                'cnic'                 => $request->cnic,
                'address_temporary'    => $request->address_temporary,
                'address_permanent'    => $request->address_permanent,
                'category'             => $request->category,
                'allottee_category'    => $request->allottee_category,
                'mode_allottment'      => $request->mode_allottment,
                'balloting_serial_no'  => $request->balloting_serial_no,
                'transfer_count'       => $request->transfer_count,
                'ownership_type'       => $request->ownership_type,
                'allotment_type'       => $request->allotment_type,
                'has_adjacent_area'    => $request->has_adjacent_area,
                'original_size'        => $request->original_size,
                'adjacent_area'        => $request->adjacent_area,
                'adjacent_price'       => $request->adjacent_price,
                'adjacent_allotment_no'=> $request->adjacent_allotment_no,
                'adjacent_allotment_date' => $request->adjacent_allotment_date,
                'revising_notice_no'   => $request->revising_notice_no,
                'revising_notice_date' => $request->revising_notice_date,
                'revising_notice_status' => $request->revising_notice_status,
                'revising_penalty_amount' => $request->revising_penalty_amount,
                'user_id'              => $userId,
            ]);

            // 2) Save Current Owners
            if ($request->has('current_owners')) {
                CurrentOwner::where('property_id', $property->id)->delete();

                foreach ($request->current_owners as $ownerData) {
                    if (empty($ownerData['applicant_name']) &&
                        empty($ownerData['father_husband_name']) &&
                        empty($ownerData['cnic']) &&
                        empty($ownerData['old_nic'])) {
                        continue;
                    }

                    $ownerData['property_id'] = $property->id;
                    CurrentOwner::create($ownerData);
                }
            }

            // 3) Update Payment
            Payment::updateOrCreate(
                ['property_id' => $property->id],
                [
                    'total_price'             => $request->total_price,
                    'amount_deposited'        => $request->amount_deposited,
                    'remaining_amount'        => $request->remaining_amount,
                    'initial_notice_no'       => $request->initial_notice_no,
                    'initial_notice_date'     => $request->initial_notice_date,
                    'total_received_amount'   => $request->total_received_amount,
                    'received_amount_date'    => $request->received_amount_date,
                    'allotment_order_no'      => $request->allotment_order_no,
                    'allotment_order_date'    => $request->allotment_order_date,
                    'possession_slip_no'      => $request->possession_slip_no,
                    'possession_slip_date'    => $request->possession_slip_date,
                    'boundary_wall_approval'  => $request->boundary_wall_approval,
                    'map_approval_date'       => $request->map_approval_date,
                    'map_approval_number'     => $request->map_approval_number,
                    'map_approval_category'   => $request->map_approval_category,
                ]
            );

            // 4) Update Plot History
            if ($request->has('transferees')) {
                PlotHistory::where('property_id', $property->id)->delete();

                foreach ($request->transferees as $row) {
                    if (empty($row['name']) && empty($row['father_name']) && empty($row['id_card']) &&
                        empty($row['address']) && empty($row['allottee_date'])) {
                        continue;
                    }
                    PlotHistory::create([
                        'property_id' => $property->id,
                        'name'        => $row['name'] ?? null,
                        'father_name' => $row['father_name'] ?? null,
                        'id_card'     => $row['id_card'] ?? null,
                        'address'     => $row['address'] ?? null,
                        'allottee_date' => $row['allottee_date'] ?? null,
                        'transfer_order_no' => $row['transfer_order_no'] ?? null,
                    ]);
                }
            }

            // 🔥 Check what changed
            $sectorChanged = $oldSectorId != $request->sector_id;
            $blockChanged = $oldBlockId != $request->block_id;
            $subBlockChanged = $oldSubBlockId != $request->sub_block_id;

            $plotNoChanged = $oldPlotNo != $request->plot_no;


            // 🔥 UPDATE ATTACHMENT PATHS IF ANYTHING CHANGED
            if ($sectorChanged || $blockChanged || $subBlockChanged || $plotNoChanged) {
                $property->refresh();
                $property->load(['sector', 'block']);

                $this->renameAttachmentFolder(
                    $property,

                );
            }

            // 6) Update Attachments
            $attachmentData = [
                'complete_file_pages' => $request->complete_file_pages,
            ];

            if (!empty($request->property_document_path) && !$request->hasFile('property_document')) {
                $attachmentData['property_document'] = $this->normalizeStoragePath($request->property_document_path);
            }

            if (!empty($request->noting_file_path) && !$request->hasFile('noting_file')) {
                $attachmentData['noting_file'] = $this->normalizeStoragePath($request->noting_file_path);
            }

            $this->storeAttachmentFiles($request, $property, $attachmentData);

            $attachment = Attchement::where('property_id', $property->id)->first();
            // Use the final attachment path: it includes File Manager selections and uploads.
            $hasFile = !empty($attachmentData['property_document'])
                || ($attachment && !empty($attachment->property_document));

            if ($confirmChecked && $hasFile) {
                $attachmentData['status'] = true;
                // Keep the original completion date; fill it on first confirmation or repair.
                if (!$attachment || !$attachment->status || !$attachment->entry_date) {
                    $attachmentData['entry_date'] = now();
                }
            }

            if ($attachment) {
                $attachment->update($attachmentData);
            } else {
                $attachmentData['property_id'] = $property->id;
                Attchement::create($attachmentData);
            }

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Property updated successfully.',
                    'redirect' => route('formList'),
                ]);
            }

            return redirect()->route('formList')->with('success', 'Property updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function formDelete($id)
    {
        Property::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Entry deleted successfully.');
    }

    private function sanitizeFolderName(?string $name, int $fallbackId = 0): string
    {
        $folderName = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim((string) $name));
        $folderName = trim($folderName, '_');

        return $folderName !== '' ? $folderName : ('item_' . $fallbackId);
    }

    private function normalizeStoragePath(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $path = trim($path);

        if (preg_match('#^https?://#i', $path)) {
            $path = parse_url($path, PHP_URL_PATH) ?: $path;
        }

        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#^/?public/?#', '', $path);
        $path = preg_replace('#^/?storage/?#', '', $path);
        $path = ltrim($path, '/');

        return $path !== '' ? $path : null;
    }

    private const ATTACHMENT_CODES = [
    'property_document'            => 'PD',
    'adjacent_area_allotment'      => 'AA',
    'allotment_order'              => 'AO',
    'decision_courts'              => 'DC',
    'decision_allotment_committee' => 'DA',
    'decision_mda_board'           => 'DB',
    'decision_revising_authority'  => 'DR',
    'noting_file'                  => 'NF',
    'cnic_front'                   => 'CF',
];

/**
 * Sector/Block/[SubBlock]/PLOT_xx
 */
private function buildAttachmentBaseFolder(Property $property, ?string $sectorName = null, ?string $blockName = null): string
{
    $sectorName = $sectorName ?? $property->sector->name ?? 'No_Sector';
    $blockName  = $blockName  ?? $property->block->name  ?? 'No_Block';

    $parts = [
        $this->sanitizeFolderName($sectorName),
        $this->sanitizeFolderName($blockName),
    ];

    if ($property->subBlock) {
        $parts[] = $this->sanitizeFolderName($property->subBlock->name);
    }

    $parts[] = 'PLOT_' . $this->sanitizeFolderName($property->plot_no, $property->id);

    return implode('/', $parts);
}


private function extractBaseFolderFromPath($path): ?string
{
    if (!is_string($path) || $path === '') {
        return null;
    }

    $path = $this->normalizeStoragePath($path);
    if (!$path) {
        return null;
    }

    $knownFolders = ['pd', 'property_document', 'complete_property_file'];

    $parts = explode('/', $path);
    array_pop($parts); // file name hata do

    // Aakhir se dhoondo, taake base ke andar koi same naam ka folder ho to masla na ho
    for ($i = count($parts) - 1; $i >= 1; $i--) {
        if (in_array(strtolower($parts[$i]), $knownFolders, true)) {
            return implode('/', array_slice($parts, 0, $i));
        }
    }

    return null;
}

private function storeAttachmentFiles(
    Request $request,
    Property $property,
    array &$attachmentData,
    ?string $sectorName = null,
    ?string $blockName = null
) {
    // Pre-selected paths (file upload nahi, server se select ki hui file)
    foreach (['property_document', 'noting_file'] as $field) {
        $selectedPath = $request->input($field . '_path');

        if (!empty($selectedPath) && !$request->hasFile($field)) {
            $normalized = $this->normalizeStoragePath($selectedPath);
            if ($normalized) {
                $attachmentData[$field] = $normalized;
            }
        }
    }

    $disk = Storage::disk('public');
    $existingAttachment = Attchement::where('property_id', $property->id)->first();

    // 🔥 Shared base variable (upload se pehle decide hota hai)
    $baseFolder = $this->extractBaseFolderFromPath($attachmentData['property_document'] ?? null)
        ?? $this->extractBaseFolderFromPath($existingAttachment->property_document ?? null)
        ?? $this->buildAttachmentBaseFolder($property, $sectorName, $blockName);

    foreach (self::ATTACHMENT_CODES as $field => $shortCode) {
        if (array_key_exists($field, $attachmentData)) {
            continue;
        }

        if ($request->hasFile($field)) {
            $file = $request->file($field);

            // 🔥 baseFolder / CODE  =>  Sector/Block/Sub/PLOT_20/PD
            $folderPath = $baseFolder . '/' . $shortCode;

            // 🔥 Original name (sanitized)
            $extension = $file->getClientOriginalExtension();
            $safeName  = preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $safeName  = trim($safeName, '_');

            if ($safeName === '') {
                $safeName = $shortCode . '_' . $property->id;
            }

            $fileName = $safeName . ($extension ? '.' . $extension : '');

            if ($disk->exists($folderPath . '/' . $fileName)) {
                $fileName = $safeName . '_' . uniqid() . ($extension ? '.' . $extension : '');
            }

            // Purani file delete
            if ($existingAttachment && !empty($existingAttachment->$field)) {
                $oldFilePath = $existingAttachment->$field;
                if ($disk->exists($oldFilePath)) {
                    $disk->delete($oldFilePath);
                }
            }

            $path = $file->storeAs($folderPath, $fileName, 'public');
            $attachmentData[$field] = $path;
        } else {
            if ($existingAttachment && !empty($existingAttachment->$field)) {
                $attachmentData[$field] = $existingAttachment->$field;
            }
        }
    }
}


    /* ============================================================
     |  BLOCK MANAGEMENT
     * ============================================================ */

    public function addblock()
    {
        $sectors = Sector::orderBy('name')->get(['id', 'name']);

        $blocks = Block::with('sector:id,name')
            ->orderBy('sector_id')
            ->orderBy('name')
            ->get(['id', 'sector_id', 'name']);

        return view('property.add-block', compact('sectors', 'blocks'));
    }

    public function removeBlock(Request $request)
    {
        $data = $request->validateWithBag('removeBlock', [
            'remove_sector_id' => 'required|integer|exists:sectors,id',
            'remove_block_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('blocks', 'id')
                ->where('sector_id', $request->input('remove_sector_id'))],
        ]);

        return DB::transaction(function () use ($data) {
            $block = Block::where('sector_id', $data['remove_sector_id'])
                ->lockForUpdate()->findOrFail($data['remove_block_id']);
            // References can belong to any sector; never detach properties or cascade sub-blocks.
            if ($block->properties()->exists() || $block->subBlocks()->exists()) {
                return redirect()->route('addBlock')->withInput($data)->with('error',
                    'This block cannot be removed because it has linked properties or sub-blocks.');
            }
            $block->delete();
            return redirect()->route('addBlock')->with('success', 'Block removed successfully.');
        });
    }

    public function storeBlock(Request $request)
    {
        $request->validate([
            'sector_id' => 'required|exists:sectors,id',
            'name'      => 'required|string|max:255|unique:blocks,name,NULL,id,sector_id,' . $request->sector_id,
        ]);

        try {
            Block::create([
                'sector_id' => $request->sector_id,
                'name'      => $request->name,
            ]);

            return redirect()->route('addBlock')->with('success', 'Block added successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    /* ============================================================
     |  SECTOR MANAGEMENT
     * ============================================================ */

    public function addSector()
    {
        $sectors = Sector::orderBy('name')->get(['id', 'name']);
        return view('property.add_sector', compact('sectors'));
    }

    public function headingSectors()
    {
        $sectors = Sector::orderBy('name')->get(['id', 'name']);
        $headings = \App\Models\HeadingSector::with('sectors:id,name')->orderBy('name')->get(['id', 'name']);
        $assignedIds = $headings->flatMap(fn ($heading) => $heading->sectors->pluck('id'));
        $availableSectors = $sectors->whereNotIn('id', $assignedIds)->values();
        return view('property.heading-sectors', compact('sectors', 'headings', 'availableSectors'));
    }

    public function updateHeadingSector(Request $request)
    {
        $request->merge(['rename_heading_name' => trim((string) $request->input('rename_heading_name'))]);
        $data = $request->validateWithBag('renameHeading', [
            'rename_heading_id' => 'required|integer|exists:heading_sectors,id',
            'rename_heading_name' => ['required', 'string', 'max:255',
                \Illuminate\Validation\Rule::unique('heading_sectors', 'name')->ignore((int) $request->input('rename_heading_id'))],
            'rename_heading_sector_ids' => 'required|array|min:1',
            'rename_heading_sector_ids.*' => ['required', 'integer', 'distinct', 'exists:sectors,id',
                \Illuminate\Validation\Rule::unique('heading_sector_sector', 'sector_id')
                    ->where(fn ($q) => $q->where('heading_sector_id', '!=', (int) $request->input('rename_heading_id')))],
        ]);
        DB::transaction(function () use ($data) {
            $heading = \App\Models\HeadingSector::findOrFail($data['rename_heading_id']);
            $heading->update(['name' => $data['rename_heading_name']]);
            $heading->sectors()->sync($data['rename_heading_sector_ids']);
        });
        return redirect()->route('headingSectors')->with('success', 'Heading and related sectors updated successfully.');
    }

    public function storeHeadingSector(Request $request)
    {
        $request->merge(['heading_name' => trim((string) $request->input('heading_name'))]);
        $data = $request->validateWithBag('headingSector', [
            'heading_name' => 'required|string|max:255|unique:heading_sectors,name',
            'heading_sector_ids' => 'required|array|min:1',
            'heading_sector_ids.*' => 'required|integer|distinct|exists:sectors,id|unique:heading_sector_sector,sector_id',
        ]);
        DB::transaction(function () use ($data) {
            $heading = \App\Models\HeadingSector::create(['name' => $data['heading_name']]);
            $heading->sectors()->attach($data['heading_sector_ids']);
        });
        return redirect()->route('headingSectors')->with('success', 'Heading sector created successfully.');
    }

    public function updateSector(Request $request)
    {
        $request->merge(['rename_sector_name' => trim((string) $request->input('rename_sector_name'))]);
        $data = $request->validateWithBag('renameSector', [
            'rename_sector_id' => 'required|integer|exists:sectors,id',
            'rename_sector_name' => ['required', 'string', 'max:255',
                \Illuminate\Validation\Rule::unique('sectors', 'name')->ignore((int) $request->input('rename_sector_id'))],
        ]);
        Sector::findOrFail($data['rename_sector_id'])->update(['name' => $data['rename_sector_name']]);
        return redirect()->route('addSector')->with('success', 'Sector name updated successfully.');
    }

    public function updateBlock(Request $request)
    {
        $request->merge(['rename_block_name' => trim((string) $request->input('rename_block_name'))]);
        $data = $request->validateWithBag('renameBlock', [
            'rename_block_sector_id' => 'required|integer|exists:sectors,id',
            'rename_block_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('blocks', 'id')
                ->where('sector_id', $request->input('rename_block_sector_id'))],
            'rename_block_name' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('blocks', 'name')
                ->where('sector_id', $request->input('rename_block_sector_id'))->ignore((int) $request->input('rename_block_id'))],
        ]);
        Block::findOrFail($data['rename_block_id'])->update(['name' => $data['rename_block_name']]);
        return redirect()->route('addBlock')->with('success', 'Block name updated successfully.');
    }

    public function storeSector(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sectors,name',
        ]);

        try {
            Sector::create([
                'name' => $request->name,
            ]);

            return redirect()->route('addSector')->with('success', 'Sector added successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

private function renameAttachmentFolder(Property $property): void
{
    $disk = Storage::disk('public');

    $attachment = Attchement::where('property_id', $property->id)->first();
    if (!$attachment) {
        return;
    }

    $property->loadMissing(['sector', 'block', 'subBlock']);
    $newBaseFolder = $this->buildAttachmentBaseFolder($property);

    $updated = false;

    foreach (self::ATTACHMENT_CODES as $field => $shortCode) {
        if (empty($attachment->$field)) {
            continue;
        }

        $oldPath = $attachment->$field;
        $newPath = $newBaseFolder . '/' . $shortCode . '/' . basename($oldPath);

        if ($oldPath === $newPath || !$disk->exists($oldPath)) {
            continue;
        }

        if ($disk->exists($newPath)) {
            $newPath = $newBaseFolder . '/' . $shortCode . '/' . uniqid() . '_' . basename($oldPath);
        }

        $disk->makeDirectory(dirname($newPath));
        $disk->move($oldPath, $newPath);
        $attachment->$field = $newPath;
        $updated = true;

        // Purana folder khali ho to delete
        $oldDir = dirname($oldPath);
        if ($disk->exists($oldDir) && count($disk->allFiles($oldDir)) === 0) {
            $disk->deleteDirectory($oldDir);
        }
    }

    if ($updated) {
        $attachment->save();
    }
}

    public function dashboard()
    {
        $totalProperties  = Property::count();
        $totalPayments    = Payment::count();
        $totalPlotHistory = PlotHistory::count();
        $totalAttachments = Attchement::count();

        $propertiesBySector = Property::with('sector')
            ->orderBy('sector_id')
            ->get()
            ->groupBy(function ($property) {
                return $property->sector->name ?? 'No Sector Assigned';
            });

        $propertiesByBlock = Property::with('block')
            ->orderBy('block_id')
            ->get()
            ->groupBy(function ($property) {
                return $property->block->name ?? 'No block Assigned';
            });

        $propertiesByUser = Property::with('user')
            ->orderBy('user_id')
            ->get()
            ->groupBy(function ($property) {
                return $property->user->name ?? 'Unknown User';
            });

        return view('property.dashboard', compact(
            'totalProperties',
            'totalPayments',
            'totalPlotHistory',
            'totalAttachments',
            'propertiesBySector',
            'propertiesByBlock',
            'propertiesByUser'
        ));
    }

    private function entryValueWasAdded($old, $new): bool
{
    if ($new === null || trim((string) $new) === '') {
        return false;
    }

    return trim((string) $old) !== trim((string) $new);
}

public function AllProperties()
{
    $rows = DB::table('sectors')
        ->leftJoin('blocks', 'sectors.id', '=', 'blocks.sector_id')
        ->leftJoin('properties', 'blocks.id', '=', 'properties.block_id')
        ->leftJoin('attchements', 'properties.id', '=', 'attchements.property_id')
        ->select(
            'sectors.id as sector_id',
            'sectors.name as sector_name',
            'blocks.id as block_id',
            'blocks.name as block_name',
            // count each property once, even if it has many files
            DB::raw('COUNT(DISTINCT attchements.property_id) as total_properties')
        )
        ->groupBy('sectors.id', 'sectors.name', 'blocks.id', 'blocks.name')
        ->get();

    $sectors = $rows->groupBy('sector_id')->map(function ($items) {
        $first = $items->first();

        return (object) [
            'id'     => $first->sector_id,
            'name'   => $first->sector_name,
            'total'  => $items->sum('total_properties'),
            'blocks' => $items->whereNotNull('block_id')->values(),
        ];
    })->values();

    return view('property.all_properties_details', compact('sectors'));
}

public function propertiesFiltered(Request $request, $sector = null, $block = null)
{
    // Use the search bar selections when the URL value is 0
    $sector = $sector ?: $request->query('sector');
    $block  = $block ?: $request->query('block');

    // Older block links omit the sector. Keep every list scoped to the block's sector.
    if (empty($sector) && !empty($block)) {
        $sector = Block::whereKey($block)->value('sector_id');
    }

    $query = Property::select('properties.id','applicant_name','application_no','plot_no','sector_id','block_id','sub_block_id')->with([
        'sector:id,name',
        'block:id,name',
        'subBlock:id,name',
    ])->withExists(['attachment as has_attachment_files' => function ($attachment) {
        $attachment->where(function ($files) {
            foreach (['property_document', 'noting_file', 'cnic_front', 'alternate_allotment', 'adjacent_area_allotment',
                'allotment_order', 'decision_courts', 'decision_allotment_committee',
                'decision_mda_board', 'decision_revising_authority'] as $field) {
                $files->orWhere(function ($file) use ($field) {
                    $file->whereNotNull($field)->whereRaw('TRIM(' . $field . ") <> ''");
                });
            }
        });
    }])->orderByDesc('has_attachment_files');

    // Only attached-file properties, unless opened from the dashboard
if (!$request->boolean('all')) {
    $query->whereExists(function ($q) {
        $q->select(DB::raw(1))
            ->from('attchements')
            ->whereColumn('attchements.property_id', 'properties.id');
    });
}

    if ($request->boolean('completed')) {
        $query->whereHas('attachment', fn ($q) => $q->whereNotNull('entry_date'));
    }
    // Sector
    if (!empty($sector)) {
        $query->where('sector_id', $sector);
    }

    // Block
    if ($request->filled('block_ids') && !empty($sector)) {
        $request->validate(['block_ids' => ['string', 'max:2000', 'regex:/^\d+(,\d+)*$/']]);
        $query->whereIn('block_id', array_map('intval', explode(',', $request->query('block_ids'))));
    } elseif (!empty($block)) {
        $query->where('block_id', $block);
    }

    // Sub Block
    if ($request->filled('sub_block_id')) {
        $query->where('sub_block_id', $request->sub_block_id);
    }

    // Plot No
    if ($request->filled('plot_no')) {
        $query->where(
            'plot_no', // change to your actual column name
            trim($request->query('plot_no'))
        );
    }

    if ($request->has('draw')) {
        $v = $request->validate([
            'draw'=>'required|integer|min:0', 'start'=>'nullable|integer|min:0',
            'length'=>'nullable|integer|min:1|max:100', 'search.value'=>'nullable|string|max:255',
            'order.0.column'=>'nullable|integer|min:0|max:7', 'order.0.dir'=>'nullable|in:asc,desc',
        ]);
        $total = (clone $query)->count();
        $term = trim($request->input('search.value', '') ?? '');
        if ($term !== '') $query->where(function ($q) use ($term) {
            $like = '%' . $term . '%';
            $q->where('applicant_name','like',$like)->orWhere('application_no','like',$like)->orWhere('plot_no','like',$like);
            foreach (['sector','block','subBlock'] as $relation) $q->orWhereHas($relation, fn ($r) => $r->where('name','like',$like));
        });
        $filtered = $term === '' ? $total : (clone $query)->count();
        $column = (int) $request->input('order.0.column', 3);
        $direction = $request->input('order.0.dir', 'asc');
        if ($column === 3) {
            $query->orderByRaw("CASE WHEN plot_no IS NULL OR TRIM(plot_no) = '' THEN 1 ELSE 0 END")
                ->orderByRaw('CAST(plot_no AS UNSIGNED) ' . $direction)->orderBy('plot_no',$direction);
        } elseif (in_array($column,[1,2],true)) $query->orderBy($column===1?'applicant_name':'application_no',$direction);
        elseif (in_array($column,[4,5,6],true)) {
            [$table,$foreign] = [4=>['sectors','sector_id'],5=>['blocks','block_id'],6=>['sub_blocks','sub_block_id']][$column];
            $query->orderBy(DB::table($table)->select('name')->whereColumn($table.'.id','properties.'.$foreign)->limit(1),$direction);
        }
        $offset = (int) ($v['start'] ?? 0);
        $rows = $query->orderBy('id')->skip($offset)->take((int) ($v['length'] ?? 25))->get()->values()->map(fn ($p,$i)=>[
            'number'=>$offset+$i+1, 'applicant'=>$p->applicant_name??'N/A', 'application'=>$p->application_no??'N/A',
            'plot'=>$p->plot_no??'N/A','sector'=>$p->sector->name??'N/A','block'=>$p->block->name??'N/A',
            'sub_block'=>$p->subBlock->name??'N/A','has_files'=>(bool)$p->has_attachment_files,
            'url'=>$p->has_attachment_files?route('formDetail',$p->id):null,
        ]);
        return response()->json(['draw'=>(int)$v['draw'],'recordsTotal'=>$total,'recordsFiltered'=>$filtered,'data'=>$rows]);
    }

    // Get Properties
    $data = collect();

    // This screen has no location dropdowns; do not load every sector/block/sub-block.
    // Deliver the first bounded page with HTML, avoiding a second browser round-trip.
    $initialRequest = Request::create($request->url(), 'GET', array_merge($request->query(), [
        'draw' => 1, 'start' => 0, 'length' => 25,
        'search' => ['value' => ''], 'order' => [['column' => 3, 'dir' => 'asc']],
    ]));
    $initialPage = $this->propertiesFiltered($initialRequest, $sector, $block)->getData(true);

    // Selected Rows
    $sectorRow = null;
    $blockRow = null;
    $subBlockRow = null;

    if (!empty($sector)) {
        $sectorRow = Sector::select('id', 'name')->find($sector);
    }

    if (!empty($block)) {
        $blockRow = Block::select('id', 'sector_id', 'name')->find($block);
        if (!$sectorRow && $blockRow) {
            $sectorRow = $blockRow->sector;
        }
    }

    if ($request->filled('sub_block_id')) {
        $subBlockRow = SubBlock::select('id', 'name')->find($request->sub_block_id);
    }

    return view(
        'property.properties',
        compact(
            'data',
            'initialPage',
            'sectorRow',
            'blockRow',
            'subBlockRow'
        )
    );
}
}
