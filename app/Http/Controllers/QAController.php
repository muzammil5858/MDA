<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;
use Illuminate\Support\Facades\Response;
use App\Models\User;
use App\Models\Block;
use App\Models\Property;
use App\Models\Schedule;
use App\Models\Requests;
use App\Models\TransferFile;
use App\Models\Inheritance;
use App\Models\SmallRequest;

use DB,File;

class QAController extends Controller
{
    /**
     * File upload filter: DB se check karta hai.
     * uploaded  => attachment maujood hai (entry_date null nahi)
     * remaining => attachment nahi hai (ya entry_date null hai)
     */
    private function applyFileFilter($query, string $type)
    {
        $hasFile = fn($q) => $q->whereNotNull('entry_date');

        return $type === 'uploaded'
            ? $query->whereHas('attachment', $hasFile)
            : $query->whereDoesntHave('attachment', $hasFile);
    }

    public function dashboard()
    {
        $allowedSectorIds = $this->getUserSectorIds();
        // Total properties count
        $totalProperties = Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->count();
        $filesBase = fn() => Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds));

        $filesUploadedCount  = $this->applyFileFilter($filesBase(), 'uploaded')->count();
        $filesRemainingCount = $this->applyFileFilter($filesBase(), 'remaining')->count();
        $serverInventory = $this->serverInventory();
        // Sirf PD / property_document folders ki files (serverInventory mein filter hai)
        $serverFilesCount = $this->countDocuments($serverInventory['files']);
        $serverToday = now('Asia/Karachi')->toDateString();
        $serverYesterday = now('Asia/Karachi')->subDay()->toDateString();
        $serverTodayCount = $this->countDocuments($serverInventory['files']
            ->filter(fn ($f) => substr($f['modified'], 0, 10) === $serverToday));
        $serverYesterdayCount = $this->countDocuments($serverInventory['files']
            ->filter(fn ($f) => substr($f['modified'], 0, 10) === $serverYesterday));
        $savedServerSectors = DB::table('file_on_server')->where('user_id', auth()->id())->pluck('sector_id');
        $serverPlotFoldersCount = $this->countPlotFolders(
            $serverInventory['folders'],
            $savedServerSectors->map(fn ($id) => (int) $id)->all()
        );
        $plotFilesCount = $serverInventory['plot_files_count'];
        $emptyDocFolders = $serverInventory['empty_doc_folders'];
        $entryCreationCount = \App\Models\PropertyFieldEntry::query()
            ->whereHas('property', function ($q) use ($allowedSectorIds) {
                $q->when($allowedSectorIds, fn ($qq) => $qq->whereIn('sector_id', $allowedSectorIds))
                  ->whereHas('attachment', fn ($a) => $a->whereNotNull('entry_date'));
            })
            ->count();


        $categoryCounts = Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->select('category')
            ->groupBy('category')
            ->selectRaw('category, COUNT(*) as count')
            ->pluck('count', 'category')
            ->toArray();

        $categories = ['Commercial', 'House', 'Plot'];
        $categoryData = [];
        foreach ($categories as $category) {
            $categoryData[$category] = $categoryCounts[$category] ?? 0;
        }

        $sectorsList = DB::table('sectors')
            ->when($allowedSectorIds, fn($q) => $q->whereIn('id', $allowedSectorIds))
            ->orderBy('name', 'desc')
            ->get(['id', 'name']);

        $blocksList = DB::table('blocks')
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->orderBy('name')
            ->get(['id', 'name', 'sector_id']);
        // Sector-wise category counts
        $sectorCategoryDataRaw = Property::whereIn('sector_id', $sectorsList->pluck('id'))
            ->select('sector_id', 'category')
            ->groupBy('sector_id', 'category')
            ->selectRaw('sector_id, category, COUNT(*) as count')
            ->get()
            ->groupBy('sector_id')
            ->map(function ($rows) use ($categories) {
                $counts = array_fill_keys($categories, 0);
                foreach ($rows as $row) {
                    $key = ucfirst(strtolower($row->category));
                    if (array_key_exists($key, $counts)) {
                        $counts[$key] = $row->count;
                    }
                }
                return $counts;
            });

        $orderedSectorCategoryData = [];
        foreach ($sectorsList as $sector) {
            $orderedSectorCategoryData[$sector->name] = $sectorCategoryDataRaw[$sector->id] ?? array_fill_keys($categories, 0);
        }

        // ✅ Sector -> Block category breakdown
        $rawData = Property::whereIn('sector_id', $sectorsList->pluck('id'))
            ->whereNotNull('block_id')
            ->select('sector_id', 'block_id', 'category')
            ->groupBy('sector_id', 'block_id', 'category')
            ->selectRaw('sector_id, block_id, category, COUNT(*) as count')
            ->get();

        $categoryChartData = [];
        $sectorBlockData   = [];

        foreach ($sectorsList as $sector) {
            $sectorBlocks = $blocksList->where('sector_id', $sector->id);
            $sectorBlockData[$sector->id] = [
                'name'   => $sector->name,
                'blocks' => [],
            ];
            foreach ($sectorBlocks as $block) {
                $label = $sector->name . '|' . $block->name;
                $categoryChartData[$label] = array_fill_keys($categories, 0);
                $sectorBlockData[$sector->id]['blocks'][$block->name] = array_fill_keys($categories, 0);
            }
        }

        foreach ($rawData as $row) {
            $sector = $sectorsList->firstWhere('id', $row->sector_id);
            $block  = $blocksList->firstWhere('id', $row->block_id);
            if (!$sector || !$block) continue;

            $key   = ucfirst(strtolower($row->category));
            $label = $sector->name . '|' . $block->name;

            if (isset($categoryChartData[$label][$key])) {
                $categoryChartData[$label][$key] = $row->count;
            }
            if (isset($sectorBlockData[$sector->id]['blocks'][$block->name][$key])) {
                $sectorBlockData[$sector->id]['blocks'][$block->name][$key] = $row->count;
            }
        }

        // ✅ Sector totals for chart
        $sectorSummary = [];
        foreach ($sectorsList as $sector) {
            $sectorSummary[] = [
                'id'     => $sector->id,
                'name'   => $sector->name,
                'counts' => $orderedSectorCategoryData[$sector->name] ?? array_fill_keys($categories, 0),
            ];
        }

        // ── SECTOR WISE REQUEST STATS (No Town) ──
        $sectorRequestStats = DB::table('request_copy')
            ->join('sectors', 'request_copy.sector', '=', 'sectors.name')
             ->when($allowedSectorIds, fn($q) => $q->whereIn('sectors.id', $allowedSectorIds))
            ->selectRaw('
                sectors.id as sector_id,
                sectors.name as sector_name,
                COUNT(request_copy.id) as total_requests,

                -- Original Allottee (request_type = 1)
                SUM(CASE WHEN request_type = 1 AND dd_action = 1 THEN 1 ELSE 0 END) as original_allottee_completed,
                SUM(CASE WHEN request_type = 1 AND deo_action = 1 AND dd_action IS NULL THEN 1 ELSE 0 END) as original_allottee_inprocess,
                SUM(CASE WHEN request_type = 1 AND deo_action = 0 THEN 1 ELSE 0 END) as original_allottee_rejected,
                SUM(CASE WHEN request_type = 1 AND dd_action IS NULL AND deo_action IS NULL THEN 1 ELSE 0 END) as original_allottee_pending,

                -- Transfer Allottee (request_type = 2 or 3)
                SUM(CASE WHEN request_type IN (2,3) AND dd_action = 1 THEN 1 ELSE 0 END) as transfer_allottee_completed,
                SUM(CASE WHEN request_type IN (2,3) AND deo_action = 1 AND dd_action IS NULL THEN 1 ELSE 0 END) as transfer_allottee_inprocess,
                SUM(CASE WHEN request_type IN (2,3) AND deo_action = 0 THEN 1 ELSE 0 END) as transfer_allottee_rejected,
                SUM(CASE WHEN request_type IN (2,3) AND dd_action IS NULL AND deo_action IS NULL THEN 1 ELSE 0 END) as transfer_allottee_pending
            ')
            ->groupBy('sectors.id', 'sectors.name')
            ->orderBy('sectors.name')
            ->get();

        // ── SECTOR WISE DETAIL (Properties by Sector with Block Data) ──
        $sectorWiseDetails = DB::table('sectors')
            ->leftJoin('properties', 'sectors.id', '=', 'properties.sector_id')
             ->when($allowedSectorIds, fn($q) => $q->whereIn('sectors.id', $allowedSectorIds))
            ->select(
                'sectors.id as sector_id',
                'sectors.name as sector_name',
                DB::raw('COUNT(properties.id) as total_properties'),
                DB::raw('SUM(CASE WHEN properties.category = "Plot" THEN 1 ELSE 0 END) as plot_count'),
                DB::raw('SUM(CASE WHEN properties.category = "House" THEN 1 ELSE 0 END) as house_count'),
                DB::raw('SUM(CASE WHEN properties.category = "Commercial" THEN 1 ELSE 0 END) as commercial_count')
            )
            ->groupBy('sectors.id', 'sectors.name')
            ->orderBy('sectors.name')
            ->get();

        // ── SECTOR WISE BLOCK DETAIL ──
        $sectorBlockWiseDetails = DB::table('sectors')
            ->leftJoin('blocks', 'sectors.id', '=', 'blocks.sector_id')
            ->leftJoin('properties', 'blocks.id', '=', 'properties.block_id')
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sectors.id', $allowedSectorIds))
            ->select(
                'sectors.id as sector_id',
                'sectors.name as sector_name',
                'blocks.id as block_id',
                'blocks.name as block_name',
                DB::raw('COUNT(properties.id) as total_properties'),
                DB::raw('SUM(CASE WHEN properties.category = "Plot" THEN 1 ELSE 0 END) as plot_count'),
                DB::raw('SUM(CASE WHEN properties.category = "House" THEN 1 ELSE 0 END) as house_count'),
                DB::raw('SUM(CASE WHEN properties.category = "Commercial" THEN 1 ELSE 0 END) as commercial_count')
            )
            ->groupBy('sectors.id', 'sectors.name', 'blocks.id', 'blocks.name')
            ->orderBy('sectors.name')
            ->orderBy('blocks.name')
            ->get();

        // ── SECTOR WISE DETAIL GROUPED WITH BLOCK DATA ──
        $sectorWiseDetailsGrouped = $sectorWiseDetails->map(function ($row) use ($sectorBlockWiseDetails) {
            // Get all blocks for this sector
            $blocks = $sectorBlockWiseDetails
                ->where('sector_id', $row->sector_id)
                ->map(function ($block) {
                    return [
                        'block' => $block->block_name,
                        'total_properties' => $block->total_properties ?? 0,
                        'plot_count' => $block->plot_count ?? 0,
                        'house_count' => $block->house_count ?? 0,
                        'commercial_count' => $block->commercial_count ?? 0,
                    ];
                })
                ->values()
                ->toArray();

            // Get block names in order for the data-block-order attribute
            $blockOrder = array_map(function ($block) {
                return $block['block'];
            }, $blocks);

            return [
                'id' => $row->sector_id,
                'name' => $row->sector_name,
                'total_properties' => $row->total_properties ?? 0,
                'plot_count' => $row->plot_count ?? 0,
                'house_count' => $row->house_count ?? 0,
                'commercial_count' => $row->commercial_count ?? 0,
                'block_data' => $blocks,
                'block_order' => $blockOrder,
            ];
        })->values();

        // Size counts for properties
        $sizeCounts = [
            '5 Marla' => Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))->whereBetween('marla', [1, 6])->count(),
            '7 Marla' => Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))->whereBetween('marla', [6, 8.5])->count(),
            '10 Marla' =>Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))->whereBetween('marla', [8.5, 11])->count(),
            '12 Marla' => Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))->whereBetween('marla', [11, 13.5])->count(),
            '15 Marla' => Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))->whereBetween('marla', [13.5, 17.5])->count(),
            '1 Kanal' => DB::table('properties')->where(function ($query) {
                $query->where('kanal', 1)->orWhere('marla', '>', 17.5);
            })->count(),
        ];

        // Size definitions
        $sizes = [
            '5 Marla' => ['marla', [1, 6]],
            '7 Marla' => ['marla', [6, 8.5]],
            '10 Marla' => ['marla', [8.5, 11]],
            '12 Marla' => ['marla', [11, 13.5]],
            '15 Marla' => ['marla', [13.5, 17.5]],
            '1 Kanal' => ['mixed', [17.5]],
        ];

        // Size-based chart data
        $sizeChartData = [];
        foreach ($sizes as $label => [$column, $range]) {
            $data = [];
            foreach ($sectorsList as $sector) {
                foreach ($blocksList->where('sector_id', $sector->id) as $block) {
                    $data[$sector->name . '|' . $block->name] = 0;
                }
            }

            $query = Property::whereIn('sector_id', $sectorsList->pluck('id'))->whereNotNull('block_id');

            if ($label === '1 Kanal') {
                $query->where(function ($q) use ($range) {
                    $q->where('kanal', 1)->orWhere('marla', '>', $range[0]);
                });
            } else {
                $query->whereBetween('marla', $range);
            }

            $rows = $query->select('sector_id', 'block_id')
                ->selectRaw('COUNT(*) as count')
                ->groupBy('sector_id', 'block_id')
                ->get();

            foreach ($rows as $row) {
                $sector = $sectorsList->firstWhere('id', $row->sector_id);
                $block  = $blocksList->firstWhere('id', $row->block_id);
                if (!$sector || !$block) continue;
                $key = $sector->name . '|' . $block->name;
                if (isset($data[$key])) {
                    $data[$key] = $row->count;
                }
            }
            $sizeChartData[$label] = $data;
        }

        // Stats
        $stats = DB::table('request_copy')
            ->selectRaw('
                COUNT(id) as total_requests,
                SUM(CASE WHEN dd_action = 1 THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN deo_action = 0 THEN 1 ELSE 0 END) as rejected_count,
                SUM(CASE WHEN deo_action = 1 AND dd_action IS NULL THEN 1 ELSE 0 END) as in_process_count,
                SUM(CASE WHEN dd_action IS NULL AND deo_action IS NULL AND created_at >= DATE_SUB(NOW(), INTERVAL 5 DAY) THEN 1 ELSE 0 END) as pending_new_count,
                SUM(CASE WHEN dd_action IS NULL AND deo_action IS NULL AND created_at < DATE_SUB(NOW(), INTERVAL 5 DAY) THEN 1 ELSE 0 END) as pending_overdue_count
            ')
            ->first();

        // ── TABLES CONFIG ──
        $tables = [
            'new' => [
                'label'      => 'Total REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_pending',
                'sector_transfer'  => 'transfer_allottee_pending',
            ],
            'completed' => [
                'label'      => 'COMPLETED REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_completed',
                'sector_transfer'  => 'transfer_allottee_completed',
            ],
            'inprocess' => [
                'label'      => 'IN PROCESS REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_inprocess',
                'sector_transfer'  => 'transfer_allottee_inprocess',
            ],
            'pending' => [
                'label'      => 'PENDING REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_pending',
                'sector_transfer'  => 'transfer_allottee_pending',
            ],
            'rejected' => [
                'label'      => 'REJECTED REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_rejected',
                'sector_transfer'  => 'transfer_allottee_rejected',
            ],
            'overdue' => [
                'label'      => 'OVERDUE REQUEST',
                'sector_total' => 'total_requests',
                'sector_original' => 'original_allottee_pending',
                'sector_transfer'  => 'transfer_allottee_pending',
            ],
        ];

        // ============================================================
        // NEW CHARTS DATA - Based on property table columns
        // ============================================================

        // 1. Approved Scheme Distribution
        $schemeDistribution = Property::select('approved_scheme', DB::raw('COUNT(*) as count'))
            ->whereNotNull('approved_scheme')
            ->where('approved_scheme', '!=', '')
            ->groupBy('approved_scheme')
            ->pluck('count', 'approved_scheme')
            ->toArray();

        // 2. Allotment Mode Distribution
        $allotmentModeDistribution = Property::select('mode_allottment', DB::raw('COUNT(*) as count'))
            ->whereNotNull('mode_allottment')
            ->where('mode_allottment', '!=', '')
            ->groupBy('mode_allottment')
            ->pluck('count', 'mode_allottment')
            ->toArray();

        // 3. Allotment Type Distribution
        $allotmentTypeDistribution = Property::select('allotment_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('allotment_type')
            ->where('allotment_type', '!=', '')
            ->groupBy('allotment_type')
            ->pluck('count', 'allotment_type')
            ->toArray();

        // 4. Ownership Type Distribution
        $ownershipTypeDistribution = Property::select('ownership_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('ownership_type')
            ->where('ownership_type', '!=', '')
            ->groupBy('ownership_type')
            ->pluck('count', 'ownership_type')
            ->toArray();

        // 5. Monthly Allotment Trends (Last 12 months)
        $monthlyAllotments = Property::select(
                DB::raw('DATE_FORMAT(allotment_date, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereNotNull('allotment_date')
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->limit(12)
            ->get();

        // 6. Transfer Count Distribution
        $transferDistribution = Property::select('transfer_count', DB::raw('COUNT(*) as count'))
            ->whereNotNull('transfer_count')
            ->groupBy('transfer_count')
            ->orderBy('transfer_count')
            ->get();

        // 7. Category by Allotment Type (for stacked bar)
        $categoryAllotmentType = Property::select('category', 'allotment_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('category')
            ->whereNotNull('allotment_type')
            ->where('allotment_type', '!=', '')
            ->groupBy('category', 'allotment_type')
            ->get();

        // 8. Sector-wise Approved Schemes
        $sectorSchemes = Property::join('sectors', 'properties.sector_id', '=', 'sectors.id')
            ->select('sectors.name as sector', 'properties.approved_scheme', DB::raw('COUNT(*) as count'))
            ->whereNotNull('properties.approved_scheme')
            ->where('properties.approved_scheme', '!=', '')
            ->groupBy('sectors.name', 'properties.approved_scheme')
            ->get();

        // 9. Category by Ownership Type
        $categoryOwnership = Property::select('category', 'ownership_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('category')
            ->whereNotNull('ownership_type')
            ->where('ownership_type', '!=', '')
            ->groupBy('category', 'ownership_type')
            ->get();

        // 10. Properties by Mode of Allotment and Category
        $modeCategoryData = Property::select('mode_allottment', 'category', DB::raw('COUNT(*) as count'))
            ->whereNotNull('mode_allottment')
            ->whereNotNull('category')
            ->where('mode_allottment', '!=', '')
            ->groupBy('mode_allottment', 'category')
            ->get();

        return view('qa.dashboard', compact(
            'totalProperties',
                'filesUploadedCount',
                'serverFilesCount',
                    'serverPlotFoldersCount',
                    'plotFilesCount',
                    'emptyDocFolders',
                    'serverTodayCount',
                    'serverYesterdayCount',
                'savedServerSectors',
    'filesRemainingCount',
    'entryCreationCount',
            'categoryData',
            'orderedSectorCategoryData',
            'categoryChartData',
            'sizeChartData',
            'categories',
            'sizeCounts',
            'sizes',
            'stats',
            'sectorRequestStats',
            'sectorWiseDetailsGrouped',
            'sectorBlockWiseDetails',
            'sectorSummary',
            'sectorBlockData',
            'tables',
            'sectorsList',
            // New chart data
            'schemeDistribution',
            'allotmentModeDistribution',
            'allotmentTypeDistribution',
            'ownershipTypeDistribution',
            'monthlyAllotments',
            'transferDistribution',
            'categoryAllotmentType',
            'sectorSchemes',
            'categoryOwnership',
            'modeCategoryData'
        ));
    }

    /**
     * Entry Creation card click => date-wise grouped list.
     * Har date ki heading ke neeche us din jitne records update huay wo sab.
     */
    public function entryCreationDetails(Request $request)
    {
        $validated = $request->validate([
            'start' => 'nullable|date_format:Y-m-d',
            'end' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start') ? ['after_or_equal:start'] : [])],
            'search' => 'nullable|string|max:255', 'page' => 'nullable|integer|min:1',
        ]);
        $allowedSectorIds = $this->getUserSectorIds();

        $logs = \App\Models\PropertyFieldEntry::with([
                'property.sector',
                'property.block',
                'property.subBlock',
                'user',
            ])
            ->whereHas('property', function ($q) use ($allowedSectorIds) {
                $q->when($allowedSectorIds, fn ($qq) => $qq->whereIn('sector_id', $allowedSectorIds))
                  ->whereHas('attachment', fn ($a) => $a->whereNotNull('entry_date'));
            })
            ->when(!empty($validated['start']), fn ($q) => $q->whereDate('entry_date', '>=', $validated['start']))
            ->when(!empty($validated['end']), fn ($q) => $q->whereDate('entry_date', '<=', $validated['end']))
            ->when(!empty($validated['search']), function ($q) use ($validated) {
                $term = '%' . trim($validated['search']) . '%';
                $q->where(function ($q) use ($term) {
                    $q->whereHas('user', fn ($user) => $user->where('name', 'like', $term))
                        ->orWhereHas('property', function ($property) use ($term) {
                            $property->where('applicant_name', 'like', $term)->orWhere('plot_no', 'like', $term)->orWhere('application_no', 'like', $term);
                            foreach (['sector', 'block', 'subBlock'] as $relation) {
                                $property->orWhereHas($relation, fn ($related) => $related->where('name', 'like', $term));
                            }
                        });
                });
            })
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->paginate(10);

        $groups = $logs->getCollection()
            ->groupBy(fn ($log) => \Carbon\Carbon::parse($log->entry_date)->format('d-m-Y'))
            ->map(function ($dayLogs) {
                return $dayLogs->map(function ($log) {
                    $p = $log->property;

                    return [
                        'applicant_name' => $p->applicant_name ?? 'N/A',
                        'plot_no'        => $p->plot_no ?? 'N/A',
                        'application_no' => $p->application_no ?? 'N/A',
                        'sector'         => $p->sector->name ?? 'N/A',
                        'block'          => $p->block->name ?? 'N/A',
                        'sub_block'      => $p->subBlock->name ?? '-',
                        'user_name'      => $log->user->name ?? '-',
                        'date'           => \Carbon\Carbon::parse($log->entry_date)->format('d-m-Y'),
                        'fields_changed' => implode(', ', array_keys((array) ($log->fields_changed ?? []))),
                        'detail_url'     => route('mdaQaDetail', $p->id),
                    ];
                })->values()->toArray();
            })
            ->toArray();

        return response()->json([
            'total' => $logs->total(), 'current_page' => $logs->currentPage(),
            'last_page' => $logs->lastPage(), 'per_page' => $logs->perPage(),
            'groups' => $groups, // ['23-10-2026' => [rows...], '22-10-2026' => [rows...]]
        ]);
    }

    public function entryUserStats(Request $request)
    {
        $v = $request->validate([
            'start' => 'nullable|date_format:Y-m-d',
            'end' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start') ? ['after_or_equal:start'] : [])],
            'today' => 'nullable|date_format:Y-m-d',
        ]);
        $allowed = $this->getUserSectorIds();
        $today = $v['today'] ?? now('Asia/Karachi')->toDateString();
        $yesterday = \Carbon\Carbon::parse($today)->subDay()->toDateString();
        $start = $v['start'] ?? null;
        $end = $v['end'] ?? null;

        // Entry date comes from the attachment; the property identifies its team member.
        $rows = DB::table('attchements')
            ->join('properties', 'attchements.property_id', '=', 'properties.id')
            ->leftJoin('users', 'properties.user_id', '=', 'users.id')
            ->whereNotNull('attchements.entry_date')
            ->whereNotNull('properties.user_id')
            ->when($allowed, fn ($q) => $q->whereIn('properties.sector_id', $allowed))
            ->selectRaw("properties.user_id, COALESCE(users.name, 'Unknown') as user_name, DATE(attchements.entry_date) as day, COUNT(attchements.id) as entries")
            ->groupByRaw('properties.user_id, users.name, DATE(attchements.entry_date)')
            ->get();

        $inRange = $rows->filter(fn ($r) => (!$start || $r->day >= $start) && (!$end || ($r->day && $r->day <= $end)));

        $users = $inRange->groupBy('user_id')->map(function ($group) use ($rows, $today, $yesterday) {
            $first = $group->first();
            $mine = $rows->where('user_id', $first->user_id);

            return [
                'user_id' => $first->user_id,
                'user_name' => $first->user_name,
                'entries' => (int) $group->sum('entries'),
                'today' => (int) $mine->where('day', $today)->sum('entries'),
                'yesterday' => (int) $mine->where('day', $yesterday)->sum('entries'),
                'dates' => $group->whereNotNull('day')->sortByDesc('day')
                    ->map(fn ($r) => ['date' => $r->day, 'entries' => (int) $r->entries])->values(),
            ];
        })->sortByDesc('entries')->values();

        $dates = $inRange->whereNotNull('day')->groupBy('day')->map(fn ($g, $day) => [
            'date' => $day,
            'entries' => (int) $g->sum('entries'),
            'users' => $g->map(fn ($r) => "{$r->user_name}: {$r->entries}")->implode(', '),
        ])->sortByDesc('date')->values();

        // Sector -> Block wise entries (same date filter)
        $sectorRows = DB::table('attchements')
            ->join('properties', 'attchements.property_id', '=', 'properties.id')
            ->leftJoin('sectors', 'properties.sector_id', '=', 'sectors.id')
            ->leftJoin('blocks', 'properties.block_id', '=', 'blocks.id')
            ->whereNotNull('attchements.entry_date')
            ->whereNotNull('properties.user_id')
            ->when($allowed, fn ($q) => $q->whereIn('properties.sector_id', $allowed))
            ->when($start, fn ($q) => $q->whereDate('attchements.entry_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('attchements.entry_date', '<=', $end))
            ->selectRaw("properties.sector_id, COALESCE(sectors.name, 'Unknown') as sector_name,
                         properties.block_id, COALESCE(blocks.name, 'Unknown') as block_name,
                         COUNT(attchements.id) as entries")
            ->groupBy('properties.sector_id', 'sectors.name', 'properties.block_id', 'blocks.name')
            ->get();

        $sectorsOut = $sectorRows->groupBy('sector_id')->map(fn ($g) => [
            'sector_id'   => $g->first()->sector_id,
            'sector_name' => $g->first()->sector_name,
            'entries'     => (int) $g->sum('entries'),
            'blocks'      => $g->sortByDesc('entries')->map(fn ($r) => [
                'block_id'   => $r->block_id,
                'block_name' => $r->block_name,
                'entries'    => (int) $r->entries,
            ])->values(),
        ])->sortByDesc('entries')->values();

        return response()->json([
            'total' => (int) $inRange->sum('entries'),
            'all_total' => (int) $rows->sum('entries'),
            'today_total' => (int) $rows->where('day', $today)->sum('entries'),
            'yesterday_total' => (int) $rows->where('day', $yesterday)->sum('entries'),
            'data' => $users,
            'sectors' => $sectorsOut,
            'dates' => $dates,
        ]);
    }

    /**
     * Agar logged-in user ka role QA hai to uske assigned sectors return karo,
     * warna null (matlab koi restriction nahi, sab data dikhega)
     */
    private function getUserSectorIds($user = null)
    {
        $user = $user ?: auth()->user();

        if ($user && $user->hasRole('QA')) {
            $town = $user->town;

            // Town assign nahi hai → koi restriction nahi, sab sectors visible
            if (empty($town)) {
                return null;
            }

            $towns = json_decode($town, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($towns)) {
                return array_map('intval', $towns);
            }

            if (is_string($town) && str_contains($town, ',')) {
                return array_map('intval', explode(',', $town));
            }

            return [(int) $town];
        }

        return null;
    }

    /**
     * ✅ NAYA: QA user ke admin-selected block IDs return karta hai.
     * Null = koi restriction nahi (matlab sab blocks visible).
     */
    private function getUserBlockIds($user = null)
    {
        $user = $user ?: auth()->user();

        if (!$user || !$user->hasRole('QA')) {
            return null;
        }

        $savedBlocks = json_decode($user->blocks ?? '{}', true);

        if (!is_array($savedBlocks) || empty($savedBlocks)) {
            return null;
        }

        $blockIds = [];
        foreach ($savedBlocks as $blocks) {
            if (is_array($blocks)) {
                $blockIds = array_merge($blockIds, array_map('intval', $blocks));
            }
        }

        return !empty($blockIds) ? array_values(array_unique($blockIds)) : null;
    }

    /**
     * Generic version — kisi bhi $user ke liye uske assigned sectors return karta hai
     */
    private function getSectorIdsForUser($user)
    {
        if (!$user || !$user->hasRole('QA')) {
            return null;
        }

        $towns = json_decode($user->town, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($towns)) {
            return array_map('intval', $towns);
        }

        if (is_string($user->town) && str_contains($user->town, ',')) {
            return array_map('intval', explode(',', $user->town));
        }

        return [(int) $user->town];
    }

    /**
     * Data Review list — sab QA users + unke checked/verified/issue stats
     */
 public function getDataReviewStats()
{
    $qaUsers = User::role('QA')->get();

    /*
    |--------------------------------------------------------------------------
    | Step 1: Sab QA users ke assigned block IDs collect karo
    |--------------------------------------------------------------------------
    */
    $userBlocks = [];
    $allBlockIds = [];

    foreach ($qaUsers as $user) {
        $assigned = $user->blocks;

        if (is_string($assigned)) {
            $assigned = json_decode($assigned, true) ?? [];
        }

        if (!is_array($assigned)) {
            $assigned = [];
        }

        // Blocks JSON sector-wise ho sakta hai, is liye nested IDs flatten karo.
        $blockIds = collect($assigned)
            ->flatten()
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $userBlocks[$user->id] = $blockIds->all();

        $allBlockIds = array_merge($allBlockIds, $blockIds->all());
    }

    /*
    |--------------------------------------------------------------------------
    | Step 2: Sab blocks ke names ek query mein fetch karo
    |--------------------------------------------------------------------------
    */
    $blockNames = Block::whereIn('id', array_unique($allBlockIds))
        ->orderBy('name')
        ->pluck('name', 'id');

    /*
    |--------------------------------------------------------------------------
    | Step 3: Data Review statistics
    |--------------------------------------------------------------------------
    */
    $data = [];
    $totalChecked = 0;
    $totalVerified = 0;
    $totalIssue = 0;
    $summaryRowIndex = null;

    foreach ($qaUsers as $user) {
        $sectorIds = $this->getUserSectorIds($user);

        $userTotalChecked = Property::whereHas('qaStatus', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();

        $userVerifiedCount = Property::whereHas('qaStatus', function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->where('status', 1);
        })->count();

        $userIssueCount = Property::whereHas('qaStatus', function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->where('status', 0);
        })->count();

        $sectorTotalForms = Property::when(
            $sectorIds,
            fn ($q) => $q->whereIn('sector_id', $sectorIds)
        )->count();

        /*
        |--------------------------------------------------------------------------
        | Assigned sector names
        |--------------------------------------------------------------------------
        */
        if ($sectorIds === null) {
            $sectorsLabel = 'All';
            $summaryRowIndex = count($data);
        } else {
            $sectorNames = DB::table('sectors')
                ->whereIn('id', $sectorIds)
                ->orderBy('name')
                ->pluck('name');

            $sectorsLabel = $sectorNames->isNotEmpty()
                ? $sectorNames->implode(', ')
                : '-';
        }

        /*
        |--------------------------------------------------------------------------
        | Assigned block names
        |--------------------------------------------------------------------------
        */
        $assignedBlockIds = $userBlocks[$user->id] ?? [];

        $assignedBlocks = collect($assignedBlockIds)
            ->map(fn ($id) => $blockNames[$id] ?? null)
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->implode(', ');

        /*
        |--------------------------------------------------------------------------
        | Add user row
        |--------------------------------------------------------------------------
        */
        $data[] = [
            'id'                 => $user->id,
            'name'               => $user->name,
            'sectors'            => $sectorsLabel,
            'assigned_blocks'    => $assignedBlocks,
            'sector_total_forms' => $sectorTotalForms,
            'total_checked'      => $userTotalChecked,
            'verified'           => $userVerifiedCount,
            'issue'              => $userIssueCount,
            'is_summary'         => false,
        ];

        $totalChecked += $userTotalChecked;
        $totalVerified += $userVerifiedCount;
        $totalIssue += $userIssueCount;
    }

    /*
    |--------------------------------------------------------------------------
    | Grand totals: "All" summary row
    |--------------------------------------------------------------------------
    */
    if ($summaryRowIndex !== null) {
        $data[$summaryRowIndex]['total_checked'] = $totalChecked;
        $data[$summaryRowIndex]['verified'] = $totalVerified;
        $data[$summaryRowIndex]['issue'] = $totalIssue;
        $data[$summaryRowIndex]['is_summary'] = true;
    }

    return response()->json([
        'data' => $data,
    ]);
}

    public function getDataReviewDetails(Request $request)
    {
        $request->validate([
            'type' => 'required|in:forms,checked,verified,issue,unverified,entries',
            'sector_id' => 'nullable|integer|min:1', 'block_id' => 'nullable|integer|min:1',
            'block_scope' => 'nullable|boolean',
            'entry_start' => 'nullable|date_format:Y-m-d',
            'entry_end' => ['nullable', 'date_format:Y-m-d', ...($request->filled('entry_start') ? ['after_or_equal:entry_start'] : [])],
            'user_id' => 'required', 'draw' => 'nullable|integer|min:0',
            'start' => 'nullable|integer|min:0', 'length' => 'nullable|integer|min:1|max:100',
            'search.value' => 'nullable|string|max:255', 'order.0.column' => 'nullable|integer|min:0|max:8',
            'order.0.dir' => 'nullable|in:asc,desc',
        ]);
        $type   = $request->get('type');     // forms | checked | verified | issue
        $userId = $request->get('user_id');  // specific user id, ya 'all'

        $allowed = $this->getUserSectorIds();
        $query = Property::with(['sector:id,name', 'block:id,name', 'qaStatus.user:id,name'])
            ->when($allowed, fn ($q) => $q->whereIn('sector_id', $allowed));

        if ($type === 'entries') {
            // Match the Sector / Block entry totals, including the attachment entry date.
            $query->join('attchements as entry_attachment', 'entry_attachment.property_id', '=', 'properties.id')
                ->whereNotNull('entry_attachment.entry_date')->whereNotNull('properties.user_id');
            if ($request->filled('sector_id')) $query->where('properties.sector_id', (int) $request->input('sector_id'));
            else $query->whereNull('properties.sector_id');
            if ($request->boolean('block_scope')) {
                if ($request->filled('block_id')) $query->where('properties.block_id', (int) $request->input('block_id'));
                else $query->whereNull('properties.block_id');
            }
            if ($request->filled('entry_start')) $query->whereDate('entry_attachment.entry_date', '>=', $request->input('entry_start'));
            if ($request->filled('entry_end')) $query->whereDate('entry_attachment.entry_date', '<=', $request->input('entry_end'));
        }

        if ($userId && $userId !== 'all') {

            $user = User::findOrFail($userId);
            $sectorIds = $this->getUserSectorIds($user);

            switch ($type) {
                case 'forms':
                    $query->when($sectorIds, fn($q) => $q->whereIn('sector_id', $sectorIds));
                    break;
                case 'checked':
                    $query->whereHas('qaStatus', fn($q) => $q->where('user_id', $userId));
                    break;
                case 'verified':
                    $query->whereHas('qaStatus', fn($q) => $q->where('user_id', $userId)->where('status', 1));
                    break;
                case 'unverified':
                    $query->whereDoesntHave('qaStatus');
                    break;
                case 'issue':
                    $query->whereHas('qaStatus', fn($q) => $q->where('user_id', $userId)->where('status', 0));
                    break;
            }

        } else {
            // "All" / summary row
            switch ($type) {
                case 'forms':
                    // koi filter nahi — sab properties
                    break;
                case 'checked':
                    $query->whereHas('qaStatus');
                    break;
                case 'verified':
                    $query->whereHas('qaStatus', fn($q) => $q->where('status', 1));
                    break;
                case 'unverified':
                    $query->whereDoesntHave('qaStatus');
                    break;
                case 'issue':
                    $query->whereHas('qaStatus', fn($q) => $q->where('status', 0));
                    break;
            }
        }

        $total = (clone $query)->count();
        $term = trim($request->input('search.value', '') ?? '');
        if ($term !== '') {
            $like = '%' . $term . '%';
            $query->where(function ($q) use ($like, $term) {
                $q->where('applicant_name', 'like', $like)->orWhere('application_no', 'like', $like)->orWhere('plot_no', 'like', $like);
                foreach (['sector', 'block'] as $relation) $q->orWhereHas($relation, fn ($r) => $r->where('name', 'like', $like));
                $q->orWhereHas('qaStatus.user', fn ($r) => $r->where('name', 'like', $like));
                $q->orWhereHas('qaStatus', fn ($r) => $r->where('issue', 'like', $like));
                if (stripos('Pending', $term) !== false) $q->orWhereDoesntHave('qaStatus');
                if (stripos('QA Done', $term) !== false) $q->orWhereHas('qaStatus', fn ($r) => $r->where('status', 1));
            });
        }
        $filtered = $term === '' ? $total : (clone $query)->count();
        $column = (int) $request->input('order.0.column', 0);
        $direction = $request->input('order.0.dir', 'desc');
        $columns = [0 => 'id', 1 => 'applicant_name', 2 => 'application_no', 3 => 'plot_no'];
        if (isset($columns[$column])) $query->orderBy('properties.' . $columns[$column], $direction);
        elseif (in_array($column, [4,5], true)) {
            [$table, $foreign] = $column === 4 ? ['sectors','sector_id'] : ['blocks','block_id'];
            $query->orderBy(DB::table($table)->select('name')->whereColumn($table.'.id', 'properties.'.$foreign)->limit(1), $direction);
        }
        $offset = (int) $request->input('start', 0);
        $data = $query->orderByDesc('properties.id')->select('properties.*')->skip($offset)
            ->take((int) $request->input('length', 10))->get()->values()->map(function ($p, $i) use ($offset) {
            return [
                'number' => $offset + $i + 1,
                'id' => $p->id, 'applicant_name' => $p->applicant_name ?? 'N/A',
                'application_no' => $p->application_no ?? 'N/A', 'plot_no' => $p->plot_no ?? 'N/A',
                'sector' => $p->sector->name ?? 'N/A', 'block' => $p->block->name ?? 'N/A',
                'status' => $p->qaStatus ? ($p->qaStatus->status == 1 ? 'QA Done' : ($p->qaStatus->issue ?? 'Having Issue')) : 'Pending',
                'checked_by' => $p->qaStatus->user->name ?? '-', 'detail_url' => route('mdaQaDetail', $p->id),
            ];
        });
        return response()->json(['draw' => (int) $request->input('draw', 0), 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $data]);
    }

    // In QAController.php - Add this method for paginated sector-wise detail
    // In QAController.php - Add this method for paginated sector-wise detail
    private function uploadFolderKey(string $name): string
    {
        return strtolower(preg_replace('/[^a-z0-9]/i', '', $name));
    }

    private function sectorUploadPrefixes($sector): array
    {
        $prefixes = [[$this->uploadFolderKey($sector->name)]];
        if (preg_match('/^g1part(?:y)?(i{1,3}|[123])$/', $prefixes[0][0], $match)) {
            $part = ['i'=>'1', 'ii'=>'2', 'iii'=>'3'][$match[1]] ?? $match[1];
            $prefixes[] = ['g1', $part];
        }
        $name = $prefixes[0][0];
        if ($name === 'mujahidtownphasei') $prefixes[] = ['mujahidtown', 'i'];
        if ($name === 'mujahidtownphaseii') $prefixes[] = ['mujahidtown', 'ii'];
        if ($name === 'azizpurhousingscheme') $prefixes[] = ['azizpur', 'kharoota'];
        $locality = str_replace(['housingscheme', 'housing', 'scheme'], '', $name);
        $aliases = ['kangrah'=>['kangrah'], 'kangrahchitarpari'=>['kangrah'], 'kohistan'=>['kohistan'], 'mohri'=>['mohri'],
            'kharoota'=>['kharoota','kahroota'], 'kahroota'=>['kharoota','kahroota']];
        foreach ($aliases[$locality] ?? [] as $folder) $prefixes[] = ['azizpur', $folder];
        if (preg_match('/^mujahidtown(?:phase|ph|part)?(ii|i|2|1)(ali|umer|umar|usman)$/', $name, $match)) {
            $phase = in_array($match[1], ['ii','2'], true) ? 'ii' : 'i';
            foreach (in_array($match[2], ['umer','umar'], true) ? ['umer','umar'] : [$match[2]] as $person) {
                // Existing physical path: mujahid_town/I/Ali (or II/Umer, etc.).
                $prefixes[] = ['mujahidtown', $phase, $person];
            }
        }
        return $prefixes;
    }

    private function uploadedFolderRecords($inventory)
    {
        return $inventory['folders']->filter(fn ($folder) =>
            in_array(strtolower(trim($folder['name'])), self::SERVER_DOC_FOLDERS, true)
        )->map(fn ($folder) => array_merge($folder, [
            'is_doc' => true,
            // Count each matching folder, including empty folders and different types in one plot.
            'doc_key' => str_replace('\\', '/', $folder['path']),
        ]))->values();
    }

    private function directoryUploadedTotals($sectors, $files): array
    {
        $prefixes = []; $documents = [];
        foreach ($sectors as $sector) foreach ($this->sectorUploadPrefixes($sector) as $prefix) {
            $prefixes[implode('/', $prefix)][] = $sector->id;
        }
        foreach ($files as $file) {
            if (empty($file['is_doc'])) continue;
            $parts = explode('/', str_replace('\\', '/', $file['path']));
            if (strtolower($parts[0] ?? '') === 'mda') array_shift($parts);
            $keys = array_map(fn ($part) => $this->uploadFolderKey($part), $parts);
            for ($depth=count($keys); $depth>0; $depth--) {
                $prefixKey = implode('/', array_slice($keys,0,$depth));
                if (!isset($prefixes[$prefixKey])) continue;
                foreach ($prefixes[$prefixKey] as $id) $documents[$id][$file['doc_key']] = true;
            }
        }
        return array_map('count', $documents);
    }

    private function uploadBlockKey(string $name): string
    {
        $key = $this->uploadFolderKey($name);
        if (preg_match('/^(?:block)?([a-z]|[0-9]+[a-z]?)(?:block)?$/', $key, $match)) $key = $match[1];
        return $key === 'umar' ? 'umer' : $key;
    }

    private function uploadBlockCandidates(array $tail): array
    {
        $candidates = [0 => $this->uploadBlockKey($tail[0] ?? '')];
        // In phase-wide paths, named blocks can sit below Ali/Umer/Usman.
        if (in_array($candidates[0], ['ali','umer','usman'], true) && isset($tail[1])) {
            $candidates[1] = $this->uploadBlockKey($tail[1]);
        }
        return $candidates;
    }

    private function sectorBlockFileCounts($sector): array
    {
        $counts = []; $all = [];
        $onlyPlaceholderBlocks = $sector->blocks->every(fn ($block) => in_array($this->uploadBlockKey($block->name), ['', 'na', 'null', 'none'], true));
        $prefixes = $this->sectorUploadPrefixes($sector);
        foreach ($this->uploadedFolderRecords($this->serverInventory()) as $file) {
            if (empty($file['is_doc'])) continue;
            $parts = explode('/', str_replace('\\', '/', $file['path']));
            if (strtolower($parts[0] ?? '') === 'mda') array_shift($parts);
            foreach ($prefixes as $prefix) {
                $keys = array_map(fn ($part) => $this->uploadFolderKey($part), array_slice($parts, 0, count($prefix)));
                if ($keys !== $prefix) continue;
                $all[$file['doc_key']] = true;
                foreach ($this->uploadBlockCandidates(array_slice($parts, count($prefix))) as $blockKey) {
                    $counts[$blockKey][$file['doc_key']] = true;
                }
                break;
            }
        }
        return $sector->blocks->mapWithKeys(function ($block) use ($counts, $all, $onlyPlaceholderBlocks) {
            $key = $this->uploadBlockKey($block->name);
            return [$block->id => $onlyPlaceholderBlocks && in_array($key, ['', 'na', 'null', 'none'], true) ? count($all) : count($counts[$key] ?? [])];
        })->all();
    }

    private function uploadedSectorScope(Request $request, $sector): array
    {
        $request->validate(['heading'=>'nullable|integer|min:1']);
        $allowed = $this->getUserSectorIds();
        if ($request->filled('heading')) {
            $heading = \App\Models\HeadingSector::findOrFail($request->integer('heading'));
            $sectors = $heading->sectors()->when($allowed, fn ($q) => $q->whereIn('sectors.id', $allowed))->get();
            if ($allowed) abort_if($sectors->isEmpty(), 403);
            return ['sectors'=>$sectors, 'name'=>$heading->name];
        }
        $row = \App\Models\Sector::when($allowed, fn ($q) => $q->whereIn('id', $allowed))->findOrFail($sector);
        return ['sectors'=>collect([$row]), 'name'=>$row->name];
    }

    public function sectorUploadedFolders(Request $request, $sector)
    {
        $scope = $this->uploadedSectorScope($request, $sector);
        return view('property.uploaded-folders', ['scopeName'=>$scope['name'], 'sectorId'=>$sector,
            'headingId'=>$request->query('heading'), 'blockIds'=>$request->query('block_ids', '')]);
    }

    public function sectorUploadedFiles(Request $request, $sector)
    {
        $data = $request->validate([
            'path'=>'nullable|string|max:2048', 'block_ids'=>['nullable','string','max:2000','regex:/^\d+(,\d+)*$/'],
            'page'=>'nullable|integer|min:1', 'documents_only'=>'nullable|boolean',
            'draw'=>'nullable|integer|min:0', 'start'=>'nullable|integer|min:0', 'length'=>'nullable|integer|min:1|max:100',
            'search.value'=>'nullable|string|max:255', 'order.0.column'=>'nullable|integer|min:0|max:3', 'order.0.dir'=>'nullable|in:asc,desc',
        ]);
        $scope = $this->uploadedSectorScope($request, $sector);
        $prefixes = [];
        foreach ($scope['sectors'] as $row) $prefixes = array_merge($prefixes, $this->sectorUploadPrefixes($row));
        $sector = $scope['sectors']->first();
        $documentsOnly = $request->boolean('documents_only');
        $blockNames = [];
        if (!empty($data['block_ids'])) {
            abort_if($request->filled('heading'), 422);
            $ids = array_map('intval', explode(',', $data['block_ids']));
            $blocks = Block::whereIn('id', $ids)->where(function ($q) use ($sector) {
                $q->where('sector_id', $sector->id)->orWhereIn('id', Property::where('sector_id', $sector->id)->select('block_id'));
            })->get();
            abort_if($blocks->count() !== count(array_unique($ids)), 422);
            foreach ($blocks as $block) $blockNames[] = $this->uploadBlockKey($block->name);
            if (array_intersect($blockNames, ['na', '', 'null', 'none'])) $blockNames = [];
        }
        $path = trim($data['path'] ?? '', '/');
        abort_if(str_contains($path, '..') || str_contains($path, '\\'), 422);
        $inventory = $this->serverInventory();
        // Mark ancestors once; do not scan every file again for each document folder.
        $nonEmptyFolders = [];
        if ($documentsOnly) foreach ($inventory['files'] as $file) {
            if (empty($file['is_file'])) continue;
            $parent = dirname(str_replace('\\', '/', $file['path']));
            while ($parent !== '.' && $parent !== '') {
                if (isset($nonEmptyFolders[$parent])) break;
                $nonEmptyFolders[$parent] = true;
                $next = dirname($parent);
                if ($next === $parent) break;
                $parent = $next;
            }
        }
        $rows = []; $validPath = $path === '';
        foreach ($inventory['folders']->concat($inventory['files']->filter(fn ($file) => !empty($file['is_file']))) as $item) {
            $parts = explode('/', str_replace('\\', '/', $item['path']));
            if (strtolower($parts[0] ?? '') === 'mda') array_shift($parts);
            $matched = false;
            foreach ($prefixes as $prefix) {
                if (array_map(fn ($part) => $this->uploadFolderKey($part), array_slice($parts,0,count($prefix))) !== $prefix) continue;
                $tail = array_slice($parts, count($prefix));
                if ($blockNames) {
                    $blockOffset = null;
                    foreach ($this->uploadBlockCandidates($tail) as $offset => $key) {
                        if (in_array($key, $blockNames, true)) { $blockOffset=$offset; break; }
                    }
                    if ($blockOffset === null) continue;
                    $tail = array_slice($tail, $blockOffset + 1);
                }
                $matched = true; break;
            }
            if (!$matched) continue;
            $itemPath = str_replace('\\', '/', $item['path']);
            if ($itemPath === $path) $validPath = true;
            if ($path !== '') {
                if (!str_starts_with($itemPath, $path . '/')) continue;
                $relative = substr($itemPath, strlen($path) + 1);
            } elseif ($documentsOnly) {
                if (!empty($item['is_file']) || !in_array(strtolower(trim($item['name'])), self::SERVER_DOC_FOLDERS, true)) continue;
                $relative = $item['name'];
            } else $relative = implode('/', $tail);
            if ($relative === '' || str_contains($relative, '/')) continue;
            $isFile = !empty($item['is_file']);
            $rows[$itemPath] = ['name'=>$item['name'], 'path'=>$itemPath, 'is_file'=>$isFile, 'has_files'=>$isFile || isset($nonEmptyFolders[$itemPath]),
                'url'=>$isFile ? route('file.viewer', ['path'=>$itemPath]) : null,
                'modified'=>$item['modified'] ?? null];
        }
        abort_unless($validPath, 404);
        $seenFile = false;
        $rows = array_filter($rows, function ($row) use (&$seenFile) {
            if (!$row['is_file']) return true;
            if ($seenFile) return false;
            return $seenFile = true;
        });
        $rows = collect($rows)->sort(fn ($a,$b) => ($documentsOnly ? ($b['has_files'] <=> $a['has_files']) : 0) ?: ($a['is_file'] <=> $b['is_file']) ?: strnatcasecmp($a['name'],$b['name']))->values();
        if ($request->has('draw')) {
            $total = $rows->count();
            $search = mb_strtolower(trim((string) $request->input('search.value', '')));
            if ($search !== '') $rows = $rows->filter(fn ($row) =>
                str_contains(mb_strtolower($row['name']), $search) || str_contains(mb_strtolower($row['path']), $search)
                || str_contains($row['is_file'] ? 'file' : 'folder', $search));
            $filtered = $rows->count();
            $field = [0=>'name',1=>'path',2=>'is_file'][(int) $request->input('order.0.column', 0)] ?? 'name';
            $direction = $request->input('order.0.dir', 'asc') === 'desc' ? -1 : 1;
            $rows = $rows->sort(function ($a,$b) use ($field,$direction,$documentsOnly) {
                if ($documentsOnly && $a['has_files'] !== $b['has_files']) return $b['has_files'] <=> $a['has_files'];
                $result = $field === 'is_file' ? ($a[$field] <=> $b[$field]) : strnatcasecmp($a[$field], $b[$field]);
                return $direction * $result ?: strnatcasecmp($a['path'], $b['path']);
            })->values();
            return response()->json(['draw'=>(int) $data['draw'], 'recordsTotal'=>$total, 'recordsFiltered'=>$filtered,
                'data'=>$rows->slice((int) ($data['start'] ?? 0), (int) ($data['length'] ?? 25))->values()
                    ->map(fn ($row,$index) => array_merge($row, ['number'=>(int) ($data['start'] ?? 0)+$index+1]))]);
        }
        $page = (int) ($data['page'] ?? 1);
        return response()->json(['data'=>$rows->forPage($page,25)->values(), 'total'=>$rows->count(), 'page'=>$page, 'path'=>$path]);
    }

    public function sectorDirectory(Request $request)
    {
        $validated = $request->validate(['sector' => 'nullable|integer|min:1', 'heading' => 'nullable|integer|min:1']);
        $allowedSectorIds = $this->getUserSectorIds();

        // Opening a sector needs only its blocks, not the whole directory or disk scan.
        if (isset($validated['sector'])) {
            $selectedSector = \App\Models\Sector::query()
                ->when($allowedSectorIds, fn ($q) => $q->whereIn('id', $allowedSectorIds))
                ->findOrFail($validated['sector']);
            // Property sector_id determines membership; retain the saved block_id even
            // when that block is also referenced by records in another sector.
            $selectedSector->setRelation('blocks', Block::query()
                ->where(function ($q) use ($selectedSector) {
                    $q->where('sector_id', $selectedSector->id)->orWhereIn('id',
                        Property::where('sector_id', $selectedSector->id)->whereNotNull('block_id')->select('block_id'));
                })
                ->withCount(['properties' => fn ($q) => $q->where('properties.sector_id', $selectedSector->id)])
                ->orderByDesc('properties_count')->orderBy('name')->get());
            if ($request->boolean('counts')) {
                return response()->json(['blocks' => $this->sectorBlockFileCounts($selectedSector)]);
            }
            $namedBlocks = $selectedSector->blocks->reject(fn ($block) => in_array($this->uploadFolderKey($block->name), ['', 'na', 'null', 'none'], true));
            $entries = DB::table('attchements')->join('properties','properties.id','=','attchements.property_id')
                ->where('properties.sector_id', $selectedSector->id)->whereNotNull('attchements.entry_date')
                ->groupBy('properties.block_id')->select('properties.block_id', DB::raw('COUNT(DISTINCT properties.id) as total'))->pluck('total','block_id');
            $selectedSector->blocks->each(function ($block) use ($entries) {
                $block->tp_count = (int) $block->properties_count;
                $block->de_count = (int) ($entries[$block->id] ?? 0);
                $block->uf_count = null; // Fetch cached/server counts after the cards are visible.
            });
            $selectedSector->setRelation('blocks', $selectedSector->blocks
                ->groupBy(function ($block) {
                    $name = strtoupper(preg_replace('/\s+/', ' ', trim($block->name)));
                    return in_array($name, ['NA', 'N/A'], true) ? 'N/A' : $name;
                })->map(function ($duplicates) {
                    $block = $duplicates->first();
                    $block->block_ids = $duplicates->pluck('id')->all();
                    $block->tp_count = (int) $duplicates->sum('tp_count');
                    $block->properties_count = $block->tp_count;
                    $block->de_count = (int) $duplicates->sum('de_count');
                    return $block;
                })->sortByDesc('tp_count')->values());
            $parentHeadingId = \Illuminate\Support\Facades\Schema::hasTable('heading_sector_sector')
                ? DB::table('heading_sector_sector')->where('sector_id', $selectedSector->id)->value('heading_sector_id') : null;
            return view('qa.sector-directory', [
                'parentHeadingId' => $parentHeadingId,
                'selectedSector' => $selectedSector, 'sectors' => collect([$selectedSector]),
                'sectorTree' => collect(), 'summary' => [], 'categoryCards' => [],
            ]);
        }

        $sectors = \App\Models\Sector::query()
            ->when($allowedSectorIds, fn ($q) => $q->whereIn('id', $allowedSectorIds))
            ->with([
                'blocks' => fn ($q) => $q->select('id', 'sector_id', 'name')->with(['subBlocks' => fn ($sq) => $sq->orderBy('name')])
                    ->orderBy('name'),
            ])
            ->orderBy('name')
            ->get();

        // TP: total properties per sector
        $tpBySector = DB::table('properties')
            ->when($allowedSectorIds, fn ($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->select('sector_id', DB::raw('COUNT(*) as total'))
            ->groupBy('sector_id')
            ->pluck('total', 'sector_id')
            ->toArray();

        // DE: data entries per sector
        $deBySector = DB::table('attchements')
            ->join('properties', 'attchements.property_id', '=', 'properties.id')
            ->whereNotNull('attchements.entry_date')
            ->when($allowedSectorIds, fn ($q) => $q->whereIn('properties.sector_id', $allowedSectorIds))
            ->select('properties.sector_id', DB::raw('COUNT(DISTINCT properties.id) as total'))
            ->groupBy('properties.sector_id')
            ->pluck('total', 'sector_id')
            ->toArray();

        $deByBlock = collect(); // Block totals are loaded only when opening a sector.
        $ufByBlockPath = [];
        $folderKey = fn ($name) => strtolower(trim(preg_replace('/[^A-Za-z0-9_\-]/', '_', trim((string) $name)), '_'));

        // UF: files on server per sector
        $ufBySectorName = [];
        $totalServerFiles = null;
        $loadUploadedCounts = $request->boolean('counts');
        try {
            if ($loadUploadedCounts) {
            $inventory = $this->serverInventory();
            $uploadedFolders = $this->uploadedFolderRecords($inventory);
            $totalServerFiles = $this->countDocuments($uploadedFolders);
            $ufBySectorName = $this->directoryUploadedTotals($sectors, $uploadedFolders);
            }
        } catch (\Throwable $e) {
            \Log::warning('sectorDirectory serverInventory failed: ' . $e->getMessage());
            foreach ($sectors as $sector) {
                $ufBySectorName[$sector->id] = 0;
            }
        }

        $category = function ($sector) {
            $name = strtoupper(trim($sector->name));
            if (preg_match('/^D[\s\/-]*\d/', $name)) return 'D Sectors';
            if (preg_match('/^[FG][\s\/-]*\d/', $name)) return 'F & G Sectors';
            if (str_contains($name, 'HAMLET')) return 'Hamlets';
            if (str_contains($name, 'SCHEME') || str_contains($name, 'HOUSING')) return 'Housing schemes';
            if (str_contains($name, 'TOWN') || str_contains($name, 'KASHMIR') || str_contains($name, 'KANBAL')) return 'Towns';
            return 'Other sectors';
        };

        $sectors->each(function ($sector) use ($tpBySector, $deBySector, $ufBySectorName, $category, $loadUploadedCounts) {
            $sector->tp_count = (int) ($tpBySector[$sector->id] ?? 0);
            $sector->de_count = (int) ($deBySector[$sector->id] ?? 0);
            $sector->uf_count = $loadUploadedCounts ? (int) ($ufBySectorName[$sector->id] ?? 0) : null;
            $sector->has_data = ($sector->tp_count > 0 || $sector->de_count > 0 || $sector->uf_count > 0);
            $sector->category_label = $category($sector);
            $sector->has_named_blocks = $sector->blocks->contains(fn ($block) => !in_array($this->uploadFolderKey($block->name), ['', 'na', 'null', 'none'], true));
        });

        $sectors->each(function ($sector) use ($deByBlock, $ufByBlockPath, $folderKey) {
            $sector->blocks->each(function ($block) use ($sector, $deByBlock, $ufByBlockPath, $folderKey) {
                $block->tp_count = (int) $block->properties_count;
                $block->de_count = (int) ($deByBlock[$sector->id . '/' . $block->id] ?? 0);
                $key = $folderKey($sector->name) . '/' . $folderKey($block->name);
                $block->uf_count = count($ufByBlockPath[$key] ?? []);
            });
        });

        $sectors = $sectors->sortBy([
            fn ($a, $b) => ($b->has_data ? 1 : 0) <=> ($a->has_data ? 1 : 0),
            fn ($a, $b) => $b->tp_count <=> $a->tp_count,
            fn ($a, $b) => strnatcasecmp($a->name, $b->name),
        ])->values();

        $sectors->each(function ($sector) {
            $sector->setRelation('blocks', $sector->blocks->sortBy([
                fn ($a, $b) => ($b->properties_count ?? 0) <=> ($a->properties_count ?? 0),
                fn ($a, $b) => strnatcasecmp($a->name, $b->name),
            ])->values());
        });

        $selectedSector = isset($validated['sector'])
            ? $sectors->firstWhere('id', (int) $validated['sector'])
            : null;
        abort_if(isset($validated['sector']) && !$selectedSector, 404);

        $grouped = $sectors->groupBy('category_label');
        $categoryOrder = ['D Sectors', 'F & G Sectors', 'Towns', 'Hamlets', 'Housing schemes', 'Other sectors'];
        $categoryCards = [];
        $categoryCards[] = [
            'label' => 'All',
            'count' => $sectors->count(),
            'with_data' => $sectors->where('has_data', true)->count(),
            'tp_total' => (int) $sectors->sum('tp_count'),
            'is_all' => true,
        ];
        foreach ($categoryOrder as $label) {
            if (!$grouped->has($label)) continue;
            $items = $grouped->get($label);
            $categoryCards[] = [
                'label' => $label,
                'count' => $items->count(),
                'with_data' => $items->where('has_data', true)->count(),
                'tp_total' => (int) $items->sum('tp_count'),
                'is_all' => false,
            ];
        }

        $sectorTree = $sectors->map(fn ($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'category' => $s->category_label,
            'blocks' => $s->blocks->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'sub_blocks' => $b->subBlocks->map(fn ($sb) => ['id' => $sb->id, 'name' => $sb->name])->values(),
            ])->values(),
        ])->values();

        $summary = [
            'total_properties'      => (int) array_sum($tpBySector),
            'total_data_entries'    => (int) array_sum($deBySector),
            'total_files_on_server' => $totalServerFiles,
            'total_sectors'         => $sectors->count(),
            'sectors_with_data'     => $sectors->where('has_data', true)->count(),
            'sectors_without_data'  => $sectors->where('has_data', false)->count(),
        ];

        $selectedHeading = null;
        $directoryCards = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('heading_sectors')) {
            $headings = \App\Models\HeadingSector::with('sectors:id,name')->orderBy('name')->get();
            if (isset($validated['heading'])) {
                $selectedHeading = $headings->firstWhere('id', (int) $validated['heading']);
                abort_unless($selectedHeading, 404);
                $directoryCards = $sectors->whereIn('id', $selectedHeading->sectors->pluck('id'))->values();
                if ($allowedSectorIds) abort_if($directoryCards->isEmpty(), 403);
            } else {
                $groupedIds = collect();
                $headingCards = collect();
                foreach ($headings as $heading) {
                    $children = $sectors->whereIn('id', $heading->sectors->pluck('id'));
                    if ($children->isEmpty()) continue;
                    $groupedIds = $groupedIds->merge($children->pluck('id'));
                    $card = new \App\Models\Sector;
                    $card->forceFill(['id' => $heading->id, 'name' => $heading->name,
                        'heading_card' => true, 'category_label' => 'Other sectors',
                        'uf_count' => $loadUploadedCounts ? (int) $children->sum('uf_count') : null,
                        'de_count' => (int) $children->sum('de_count'),
                        'tp_count' => (int) $children->sum('tp_count')]);
                    $card->has_data = $card->uf_count > 0 || $card->de_count > 0 || $card->tp_count > 0;
                    $card->setRelation('blocks', $children->values());
                    $headingCards->push($card);
                }
                $directoryCards = $headingCards->values();
            }
        }

        if ($loadUploadedCounts) {
            return response()->json([
                'total' => $totalServerFiles,
                'cards' => $directoryCards->mapWithKeys(fn ($card) => [
                    ($card->heading_card ? 'heading:' : 'sector:') . $card->id => $card->uf_count,
                ]),
            ]);
        }

        return view('qa.sector-directory', compact(
            'sectors',
            'selectedSector',
            'sectorTree',
            'summary',
            'categoryCards', 'directoryCards', 'selectedHeading'
        ));
    }

    public function getSectorWiseDetails(Request $request)
    {
        $perPage = max(1, (int) $request->get('per_page', 10));
        $page = max(1, (int) $request->get('page', 1));
        $search = $request->get('search', '');
        $allowed = $this->getUserSectorIds();

        $sums = 'COUNT(properties.id) as total_properties,
            SUM(CASE WHEN properties.category = "Plot" THEN 1 ELSE 0 END) as plot_count,
            SUM(CASE WHEN properties.category = "House" THEN 1 ELSE 0 END) as house_count,
            SUM(CASE WHEN properties.category = "Commercial" THEN 1 ELSE 0 END) as commercial_count';

        $query = DB::table('sectors')
            ->where('sectors.name', 'NOT LIKE', '%unknown%')
            ->when($allowed, fn ($q) => $q->whereIn('sectors.id', $allowed))
            ->when($search, fn ($q) => $q->where('sectors.name', 'LIKE', "%{$search}%"));

        $total = (clone $query)->count();

        // Sab se zyada properties wala sector top par
        $sectors = $query->leftJoin('properties', 'sectors.id', '=', 'properties.sector_id')
            ->selectRaw("sectors.id, sectors.name, $sums")
            ->groupBy('sectors.id', 'sectors.name')
            ->orderByDesc('total_properties')->orderBy('sectors.name')
            ->forPage($page, $perPage)->get();

        $blocks = DB::table('blocks')
            ->join('properties', 'blocks.id', '=', 'properties.block_id')
            ->whereIn('blocks.sector_id', $sectors->pluck('id'))
            ->selectRaw("blocks.sector_id, blocks.name as block, $sums")
            ->groupBy('blocks.sector_id', 'blocks.name')
            ->orderByDesc('total_properties')
            ->get()->groupBy('sector_id');

        $data = $sectors->map(function ($s) use ($blocks) {
            $list = $blocks->get($s->id, collect())->values();

            return (array) $s + ['block_data' => $list, 'block_order' => $list->pluck('block')];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    /**
     * ✅ UPDATED: Sirf wo properties jin ki attachment entry_date mojood ho
     * aur jo user ke admin-selected blocks mein aati hon.
     * Header par sector-wise block names show honge (sector names ki jagah).
     */
    public function propertyList()
    {
        $heading          = "Mirpur Development Authority";
        $allowedSectorIds = $this->getUserSectorIds();
        $allowedBlockIds  = $this->getUserBlockIds();

        /* ---------- Header ke liye: Sector-wise admin-selected blocks ---------- */
        $blockDetails = [];

        if ($allowedSectorIds) {
            $user        = auth()->user();
            $savedBlocks = json_decode($user->blocks ?? '{}', true);

            $sectorMap = DB::table('sectors')
                ->whereIn('id', $allowedSectorIds)
                ->pluck('name', 'id');

            if (is_array($savedBlocks) && !empty($savedBlocks)) {
                foreach ($savedBlocks as $sectorId => $blockIds) {
                    // Sirf wahi sectors jinke liye user allowed hai
                    if (!in_array((int) $sectorId, $allowedSectorIds, true)) {
                        continue;
                    }

                    $sectorName = $sectorMap[$sectorId] ?? ('Sector ' . $sectorId);

                    $names = DB::table('blocks')
                        ->whereIn('id', (array) $blockIds)
                        ->orderBy('name')
                        ->pluck('name')
                        ->implode(', ');

                    if ($names !== '') {
                        $blockDetails[$sectorName] = $names;
                    }
                }
            }
        }

        /* ---------- Properties query (sector + block filter) ---------- */
        $data = Property::with(['sector', 'block', 'subBlock', 'attachment'])
            ->whereHas('attachment', function ($q) {
                $q->whereNotNull('entry_date');
            })
            ->whereDoesntHave('qaStatus')
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->when($allowedBlockIds,  fn($q) => $q->whereIn('block_id', $allowedBlockIds))
            ->get()
            ->sort(function ($left, $right) {
                $leftPlot = trim((string) $left->plot_no);
                $rightPlot = trim((string) $right->plot_no);
                if ($leftPlot === '' || $rightPlot === '') {
                    return ($leftPlot === '') <=> ($rightPlot === '');
                }
                return strnatcasecmp($leftPlot, $rightPlot) ?: ($left->id <=> $right->id);
            })
            ->values();

        return view('qa.mdaqaproperty', compact('data', 'heading', 'blockDetails'));
    }

    // Sirf QA verified (status = 1) properties
    public function mdaQaList()
    {
        $heading = "MDA QA List (Verified)";
        $allowedSectorIds = $this->getUserSectorIds();

        $sectorNames = collect();
        if ($allowedSectorIds) {
            $sectorNames = DB::table('sectors')
                ->whereIn('id', $allowedSectorIds)
                ->orderBy('name')
                ->pluck('name');
        }

        $data = Property::with(['sector', 'block', 'subBlock', 'attachment', 'qaStatus'])
            ->whereHas('qaStatus', function ($q) {
                $q->where('status', 1);
            })
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->get()
            ->sortBy(fn ($property) => [
                $property->sector->name ?? '',
                $property->block->name ?? '',
                $property->subBlock->name ?? '',
                $property->application_no ?? '',
            ])
            ->values();

        return view('qa.mdaQaList', compact('data', 'heading', 'sectorNames'));
    }

    public function mdaIncompleteaList()
    {
        $heading = "MDA QA List (Having Issue)";
        $allowedSectorIds = $this->getUserSectorIds();

        $sectorNames = collect();
        if ($allowedSectorIds) {
            $sectorNames = DB::table('sectors')
                ->whereIn('id', $allowedSectorIds)
                ->orderBy('name')
                ->pluck('name');
        }

        $data = Property::with(['sector', 'block', 'subBlock', 'attachment', 'qaStatus.user'])
            ->whereHas('qaStatus', function ($q) {
                $q->where('status', 0);
            })
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->get()
            ->sortBy(fn ($property) => [
                $property->sector->name ?? '',
                $property->block->name ?? '',
                $property->subBlock->name ?? '',
                $property->application_no ?? '',
            ])
            ->values();

        return view('qa.mdaQaIncomplete', compact('data', 'heading', 'sectorNames'));
    }

    public function mdaQaDetail($id)
    {
        $allowedSectorIds = $this->getUserSectorIds();
        $property = Property::with([
            'sector',
            'block',
            'payment',
            'attachment',
            'plotHistories',
            'qaStatus',
        ])
            // ✅ Agar QA user hai aur uski property allowed sectors mein nahi, to 403
        ->when($allowedSectorIds, function ($q) use ($allowedSectorIds) {
            $q->whereIn('sector_id', $allowedSectorIds);
        })
        ->findOrFail($id);

        return view('qa.mdaQaDetail', compact('property'));
    }

    public function storeQA(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'qa_status'   => 'required|in:qa_done,having_issue',
            'value'       => 'required_if:qa_status,having_issue|nullable|string|max:255',
            'remarks'     => 'nullable|string|max:2000',
        ]);
            // ✅ Security: Check karo property QA user ke assigned sector mein hai
        $allowedSectorIds = $this->getUserSectorIds();
        $property = Property::when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds))
            ->find($validated['property_id']);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this property.',
            ], 403);
        }

        try {
            DB::table('qa_properties')->updateOrInsert(
                ['property_id' => $validated['property_id']],
                [
                    'user_id'    => auth()->id(),
                    'status'     => $validated['qa_status'] === 'qa_done' ? 1 : 0,
                    'issue'      => $validated['value'] ?? null,
                    'remarks'    => $validated['remarks'] ?? null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            return response()->json([
                'success'  => true,
                'message'  => 'QA status submitted successfully.',
                'redirect' => route('mdaqaproperty'),
            ]);

        } catch (\Exception $e) {
            \Log::error('QA Store Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while submitting QA status. Please try again.',
            ], 500);
        }
    }

    public function excel(Request $request)
    {
        $request->validate([
            'month' => 'required',
        ]);

        $startOfMonth = "{$request->month}-01";
        $startOfMonth = date('Y-m-d', strtotime($startOfMonth));
        $endOfMonth = date('Y-m-d', strtotime("last day of {$request->month}"));

        $users = User::role('deo')->get(['id', 'name']);
        $entries = collect();

        $data = [];
        foreach ($entries as $entry) {
            $date = $entry->de_date;
            if (!isset($data[$date])) {
                $data[$date] = [
                    'total' => 0,
                    'users' => [],
                ];
            }
            $data[$date]['total'] += $entry->entry_count;
            $data[$date]['users'][$entry->deo] = $entry->entry_count;
        }

        $header = ['Date', 'Total Entries'];
        foreach ($users as $user) {
            $header[] = $user->name;
        }

        $rows = [];
        foreach ($data as $date => $entries) {
            $row = [$date, $entries['total']];
            foreach ($users as $user) {
                $row[] = $entries['users'][$user->id] ?? 0;
            }
            $rows[] = $row;
        }

        $xlsx = SimpleXLSXGen::fromArray(array_merge([$header], $rows));
        return $xlsx->download("entries_{$request->month}.xlsx");
    }

    public function propertyArea($id)
    {
        $sector = DB::table('sectors')->orderBy('id')->skip($id)->first();
        $heading = $sector->name ?? 'Unknown Sector';

        $data = DB::table('properties')
            ->select(
                'properties.id',
                'plot_no',
                'sectors.name as sector',
                'sector_id'
            )
            ->leftJoin('sectors', 'sectors.id', '=', 'properties.sector_id')
            ->where('sector_id', $sector->id ?? 0)
            ->orderByRaw('CAST(plot_no AS UNSIGNED) ASC')
            ->get();

        return view('qa.mdhaqalist', compact('data', 'heading'));
    }

    public function scheduleAppointment()
    {
        if (auth()->user()->hasRole('record-clerk')) {
            $user_id = auth()->user()->id;
            $schedules = DB::select("
                SELECT
                    schedules.id,
                    schedules.title,
                    schedules.description,
                    schedules.town,
                    schedules.limit,
                    schedules.start_datetime,
                    schedules.end_datetime,
                    GROUP_CONCAT(users.name SEPARATOR ', ') as booked_users
                FROM schedules
                LEFT JOIN appointment ON schedules.id = appointment.schedule_id
                LEFT JOIN users ON users.id = appointment.user_id
                WHERE schedules.user_id = ?
                GROUP BY schedules.id, schedules.title, schedules.description, schedules.limit, schedules.start_datetime, schedules.end_datetime, schedules.town
            ", [$user_id]);
        } else {
            $town = auth()->user()->town;
            $schedules = DB::select("
                SELECT
                    schedules.id,
                    schedules.title,
                    schedules.description,
                    schedules.town,
                    schedules.limit,
                    schedules.start_datetime,
                    schedules.end_datetime,
                    GROUP_CONCAT(users.name SEPARATOR ', ') as booked_users
                FROM schedules
                LEFT JOIN appointment ON schedules.id = appointment.schedule_id
                LEFT JOIN users ON users.id = appointment.user_id
                WHERE schedules.town = ?
                GROUP BY schedules.id, schedules.title, schedules.description, schedules.limit, schedules.start_datetime, schedules.end_datetime, schedules.town
            ", [$town]);
        }
        $type = DB::table('sectors')->get();
        return view('clerk.appointment', compact('schedules', 'type'));
    }

    public function schedulestore(Request $request)
    {
        $user_id = auth()->user()->id;

        $date = date_create($request->start_datetime);
        $da = date_format($date, "Y-m-d");

        if ($request->town) {
            $check = DB::select("SELECT * FROM schedules WHERE town = '$request->town' AND start_datetime LIKE '$da%'");
            if (!empty($check) && is_null($request['id'])) {
                return redirect()->back()->withErrors(['msg' => 'Already selected for ' . $da]);
            }
        }

        if ($request['start_datetime'] >= $request['end_datetime']) {
            return redirect()->back()->withErrors(['msg' => 'Ending date of board have to be after starting date']);
        }

        $data = $request->validate([
            'user_id' => '',
            'board_id' => '',
            'title' => '',
            'description' => '',
            'type' => '',
            'limit' => '',
            'start_datetime' => '',
            'end_datetime' => '',
        ]);

        if ($request->town) {
            Schedule::updateOrCreate(['id' => $request->id], [
                'user_id' => $user_id,
                'title' => $request['title'],
                'description' => $request['description'],
                'town' => $request['town'],
                'limit' => $request['limit'],
                'start_datetime' => $request['start_datetime'],
                'end_datetime' => $request['end_datetime'],
            ]);
        }

        return redirect()->back()->with('success', 'Appointment Schedule added successfully.');
    }

    public function destroy($id)
    {
        $del = Schedule::where('id', $id)->delete();
        return redirect()->route('schedule.index');
    }

    public function attachements()
    {
        return view('attachement');
    }

    public function testDashboard()
    {
        return view('dashboard2');
    }

    public function ddashboard()
    {
        return view('qa.mdhaqadashboard');
    }

    public function test()
    {
        return view('property.test');
    }

    public function test1()
    {
        return view('property.capture');
    }

    public function connectDevice()
    {
        $command = "C:\Users\Muzamil\Desktop\mdha\app\Lib\ZKFingerSDK\Demo.exe";
        $shell = shell_exec("$command 2>&1");
        return redirect()->back();
    }

    /**
     * Plot folders = Sector / Block / Plot (teesra level), sirf selected sectors ke.
     * public/ aur public/MDA/ dono mein same folder ho to aik hi baar count hota hai.
     */
    private function countPlotFolders($folders, array $sectorIds): int
    {
        return $folders
            ->filter(fn ($folder) => in_array((int) $folder['sector_id'], $sectorIds, true))
            ->map(function ($folder) {
                $parts = explode('/', str_replace('\\', '/', $folder['path']));
                if ($parts[0] === 'MDA') {
                    array_shift($parts);
                }

                return count($parts) === 3
                    ? strtolower($folder['sector_id'] . '/' . $parts[1] . '/' . $parts[2])
                    : null;
            })
            ->filter()
            ->unique()
            ->count();
    }

    /**
     * Sirf in naam ke folders (case-insensitive) ke andar rakhi files count hoti hain.
     * Misal: Sector/Block/PLOT_20/PD/file.pdf  ya  .../property_document/file.pdf
     */
    private const SERVER_DOC_FOLDERS = ['pd', 'property_document', 'complete_property_file'];

    private function isDocumentFile(string $path): bool
    {
        return false;
    }

    /**
     * Aik plot (Sector/Block/Plot) ki PD / property_document mein chahe 1 file ho ya 50,
     * wo aik hi "document" count hoga. public/ aur public/MDA/ ka same plot bhi aik hi hai.
     */
    private function documentKey(string $path): string
    {
        $parts = explode('/', str_replace('\\', '/', $path));
        if (strtolower($parts[0] ?? '') === 'mda') {
            array_shift($parts);
        }

        // mujahid_town / block / subblock / folder  ->  mujahid_town/block/subblock/folder
        if (strtolower($parts[0] ?? '') === 'mujahid_town' && count($parts) >= 5) {
            return strtolower($parts[0] . '/' . $parts[1] . '/' . $parts[2] . '/' . $parts[3]);
        }

        // Sector/Block/Plot/PD/file.pdf  ->  sector/block/plot
        if (count($parts) >= 5) {
            return strtolower($parts[0] . '/' . $parts[1] . '/' . $parts[2]);
        }

        // Is se kam gehri hierarchy ho to file ka folder hi plot maan lo
        return strtolower(dirname(implode('/', $parts)));
    }

    /** Count unique document markers supplied by the caller (plot folders or UF folders). */
    private function countDocuments($files): int
    {
        return $files->where('is_doc', true)->pluck('doc_key')->unique()->count();
    }

    private function serverInventory(bool $forceRefresh = false): array
    {
        $allowedSectorIds = $this->getUserSectorIds();
        $cacheKey = 'server_inventory_v11_' . ($allowedSectorIds ? implode('_', $allowedSectorIds) : 'all');
        if ($forceRefresh) {
            \Illuminate\Support\Facades\Cache::forget($cacheKey);
        }

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($allowedSectorIds) {
            return $this->buildServerInventory($allowedSectorIds);
        });
    }

    private function buildServerInventory(?array $allowedSectorIds): array
    {
        $sectors = \App\Models\Sector::query()
            ->when($allowedSectorIds, fn ($query) => $query->whereIn('id', $allowedSectorIds))
            ->orderBy('name')->get(['id', 'name']);
        $sectorFolders = [];
        foreach ($sectors as $sector) {
            // Match the folder names produced by PropertyController.
            $folder = trim(preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($sector->name)), '_');
            $sectorFolders[strtolower($folder)] = $sector;
        }

        $uploadSectors = []; $uploadParents = [];
        foreach ($sectors as $sector) foreach ($this->sectorUploadPrefixes($sector) as $prefix) {
            $uploadSectors[implode('/', $prefix)] = $sector;
            for ($depth=1; $depth<count($prefix); $depth++) $uploadParents[implode('/', array_slice($prefix,0,$depth))] = true;
        }

        $root = realpath(storage_path('app/public'));
        $files = collect();
        $folders = collect();
        if ($root === false) {
            $plotFilesCount = 0;
            $emptyDocFolders = [];
            $fileManagerSectors = $folders
            ->filter(function ($folder) {
                $parts = explode('/', $folder['path']);
                return (count($parts) === 1 && $parts[0] !== 'MDA')
                    || (count($parts) === 2 && $parts[0] === 'MDA');
            })
            ->unique(fn ($folder) => strtolower($folder['sector']))
            ->sortBy('sector', SORT_NATURAL | SORT_FLAG_CASE)
            ->map(fn ($folder) => (object) [
                'id' => $folder['sector'],
                'name' => $folder['sector'],
            ])
            ->values();

        return [
            'sectors' => $fileManagerSectors,
            'files' => $files,
            'folders' => $folders,
            'plot_files_count' => $plotFilesCount,
            'empty_doc_folders' => $emptyDocFolders,
        ];
        }

        $filter = new \RecursiveCallbackFilterIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            fn ($entry) => !$entry->isLink()
                && !str_starts_with($entry->getFilename(), '.')
                && $entry->isReadable()
        );
        $plotFilesCount = 0;
        $docFolderPaths = [];
        $nonEmptyDocFolderPaths = [];
        $iterator = new \RecursiveIteratorIterator($filter, \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($iterator as $entry) {
            $path = substr($entry->getPathname(), strlen($root) + 1);
            $parts = explode(DIRECTORY_SEPARATOR, $path);
            $sectorFolder = $parts[0] === 'MDA' ? ($parts[1] ?? '') : $parts[0];
            $lookupParts = $parts;
            if (strtolower($lookupParts[0] ?? '') === 'mda') array_shift($lookupParts);
            $lookupKeys = array_map(fn ($part) => $this->uploadFolderKey($part), $lookupParts);
            $sector = null;
            for ($depth=count($lookupKeys); $depth>0; $depth--) {
                $prefixKey = implode('/', array_slice($lookupKeys,0,$depth));
                if (isset($uploadSectors[$prefixKey])) { $sector=$uploadSectors[$prefixKey]; break; }
            }
            $aliasParent = isset($uploadParents[implode('/', $lookupKeys)]) && $entry->isDir();
            if ($allowedSectorIds && $sector === null && !$aliasParent && !(strtolower($path) === 'mda' && $entry->isDir())) {
                continue;
            }
            $record = [
                'name' => $entry->getFilename(),
                'path' => $path,
                'sector_id' => $sector?->id,
                'sector' => $sector?->name ?? ($sectorFolder !== '' ? $sectorFolder : 'Unassigned'),
                'modified' => \Carbon\Carbon::createFromTimestamp($entry->getMTime(), 'Asia/Karachi')->format('Y-m-d H:i:s'),
            ];
            if ($entry->isDir()) {
                $folders->push($record);
                if (in_array(strtolower(trim($entry->getFilename())), self::SERVER_DOC_FOLDERS, true)) {
                    $files->push($record + ['is_doc'=>true, 'doc_key'=>str_replace('\\', '/', $path)]);
                    $docFolderPaths[$path] = $record;
                }
            } elseif ($entry->isFile()) {
                $record['is_counted_file'] = false;
                $dirPath = dirname($path);
                while ($dirPath !== '.' && $dirPath !== '') {
                    if (isset($docFolderPaths[$dirPath])) {
                        if (!$record['is_counted_file']) $plotFilesCount++;
                        $record['is_counted_file'] = true;
                        $nonEmptyDocFolderPaths[$dirPath] = true;
                    }
                    $parentDir = dirname($dirPath);
                    if ($parentDir === $dirPath) break;
                    $dirPath = $parentDir;
                }
                // Sari files list mein dikhengi, lekin ginti sirf folder rules se hogi
                $record['is_file'] = true;
                $record['is_doc'] = $this->isDocumentFile($path);
                $record['doc_key'] = $record['is_doc'] ? $this->documentKey($path) : null;
                $files->push($record);
            }
        }

        $plotFilesCount = count($nonEmptyDocFolderPaths);
        $files = $files->map(function ($record) use ($nonEmptyDocFolderPaths) {
            if (!empty($record['is_doc'])) $record['has_files'] = isset($nonEmptyDocFolderPaths[$record['path']]);
            return $record;
        });

        // File Manager selection refers to physical top-level folders, not nested DB sectors.
        // Keep database sector IDs for access checks while browsing all descendants under one root.
        $rootLabels = [];
        foreach ($folders as $folder) {
            $parts = explode('/', str_replace('\\', '/', $folder['path']));
            $rootDepth = strtolower($parts[0] ?? '') === 'mda' ? 2 : 1;
            if (count($parts) === $rootDepth) $rootLabels[$folder['path']] = $folder['sector'];
        }
        $browseRecord = function ($record) use ($rootLabels) {
            $parts = explode('/', str_replace('\\', '/', $record['path']));
            $rootDepth = strtolower($parts[0] ?? '') === 'mda' ? 2 : 1;
            $rootPath = implode('/', array_slice($parts, 0, $rootDepth));
            $record['mapped_sector'] = $record['sector'];
            $record['sector'] = $rootLabels[$rootPath] ?? $record['sector'];
            return $record;
        };
        $files = $files->map($browseRecord);
        $folders = $folders->map($browseRecord);
        $docFolderPaths = array_map($browseRecord, $docFolderPaths);

        $emptyDocFolders = collect($docFolderPaths)
            ->reject(fn ($_, $docPath) => isset($nonEmptyDocFolderPaths[$docPath]))
            ->map(function ($record) {
                $parts = explode('/', str_replace('\\', '/', $record['path']));
                if (strtolower($parts[0] ?? '') === 'mda') {
                    array_shift($parts);
                }
                return [
                    'sector' => $record['sector'],
                    'block' => $parts[1] ?? '-',
                    'folder' => $parts[2] ?? $record['name'],
                    'path' => $record['path'],
                ];
            })
            ->values()
            ->all();

        $fileManagerSectors = $folders
            ->filter(function ($folder) {
                $parts = explode('/', $folder['path']);
                return (count($parts) === 1 && $parts[0] !== 'MDA')
                    || (count($parts) === 2 && $parts[0] === 'MDA');
            })
            ->unique(fn ($folder) => strtolower($folder['sector']))
            ->sortBy('sector', SORT_NATURAL | SORT_FLAG_CASE)
            ->map(fn ($folder) => (object) [
                'id' => $folder['sector'],
                'name' => $folder['sector'],
            ])
            ->values();

        return [
            'sectors' => $fileManagerSectors,
            'files' => $files,
            'folders' => $folders,
            'plot_files_count' => $plotFilesCount,
            'empty_doc_folders' => $emptyDocFolders,
        ];
    }

    public function saveServerSectors(Request $request)
    {
        $validated = $request->validate([
            'sectors' => 'present|array',
            'sectors.*' => ['required', 'string', 'max:255', 'distinct'],
        ]);
        $selected = array_values(array_map('strval', $validated['sectors']));
        $userId = auth()->id();
        file_put_contents(storage_path("app/server_folders_{$userId}.json"), json_encode($selected));

        return response()->json(['success' => true, 'selected_sectors' => $selected]);
    }

    private function getSavedServerFolders(int $userId): array
    {
        $path = storage_path("app/server_folders_{$userId}.json");
        if (!is_file($path)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? array_values(array_map('strval', $decoded)) : [];
    }

    /** Index descendants once, rather than scanning every file for each child folder. */
    private function serverBrowseIndex($files, $folders): array
    {
        $paths = [];
        $children = [];
        $bySector = [];
        foreach ($folders as $folder) {
            $paths[$folder['path']] = $folder;
            $children[dirname($folder['path'])][] = $folder;
        }
        $stats = [];
        $directFiles = [];
        foreach ($files as $file) {
            $bySector[$file['sector']][] = $file;
            $parent = dirname($file['path']);
            if (!empty($file['is_file']) && empty($directFiles[$parent])) $directFiles[$parent][] = $file;
            if (!empty($file['is_doc'])) $parent = $file['path'];
            while ($parent !== '.' && $parent !== '') {
                if (!isset($stats[$parent])) {
                    $stats[$parent] = ['items' => 0, 'files' => 0, 'documents' => []];
                }
                $stats[$parent]['items']++;
                if (!empty($file['is_doc']) && !empty($file['has_files'])) $stats[$parent]['files']++;
                if (!empty($file['is_doc'])) $stats[$parent]['documents'][$file['doc_key']] = true;
                $next = dirname($parent);
                if ($next === $parent) break;
                $parent = $next;
            }
        }
        foreach ($stats as &$stat) {
            $stat['documents'] = count($stat['documents']);
        }
        unset($stat);
        return compact('paths', 'children', 'stats', 'directFiles', 'bySector');
    }

    public function serverFiles(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'path' => 'nullable|string|max:2048',
            'start' => 'nullable|date_format:Y-m-d',
            'end' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start') ? ['after_or_equal:start'] : [])],
            'sector' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);
        $search = trim($validated['search'] ?? '');
        $normalise = fn ($value) => mb_strtolower(preg_replace('/[\s_]+/u', ' ', trim($value)));
        $term = $normalise($search);
        $path = trim($validated['path'] ?? '', '/');
        abort_if(str_contains($path, '..') || str_contains($path, '\\'), 422);
        ['files' => $files, 'folders' => $folders, 'sectors' => $sectors, 'plot_files_count'=>$actualFilesTotal] = $this->serverInventory();
        $totalFiles = $this->countDocuments($files);
        $todayKey = now('Asia/Karachi')->toDateString();
        $yesterdayKey = now('Asia/Karachi')->subDay()->toDateString();
        $todayFiles = $this->countDocuments($files->filter(fn ($file) => substr($file['modified'], 0, 10) === $todayKey));
        $yesterdayFiles = $this->countDocuments($files->filter(fn ($file) => substr($file['modified'], 0, 10) === $yesterdayKey));
        $selected = array_values(array_intersect(
            $this->getSavedServerFolders((int) auth()->id()),
            $sectors->pluck('id')->all()
        ));
        $files = $files->filter(fn ($file) => in_array($file['sector'], $selected, true));
        $files = $files->filter(function ($file) use ($validated) {
            return (empty($validated['start']) || substr($file['modified'], 0, 10) >= $validated['start'])
                && (empty($validated['end']) || substr($file['modified'], 0, 10) <= $validated['end'])
                && (empty($validated['sector']) || $file['sector'] === $validated['sector']);
        });
        $browse = $this->serverBrowseIndex($files, $folders);
        $selectedLookup = array_fill_keys($selected, true);
        $filteredFiles = $this->countDocuments($files);
        $entries = collect();
        $parent = null;
        $displayPath = 'Selected sectors';
        $hasFilters = !empty($validated['start']) || !empty($validated['end'])
            || !empty($validated['sector']);

        // Present one root per sector, merging its folders under public/ and public/MDA/.
        $sectorRoots = $folders->filter(function ($folder) use ($selected) {
            $parts = explode('/', $folder['path']);
            return in_array($folder['sector'], $selected, true)
                && (count($parts) === 1 || (count($parts) === 2 && $parts[0] === 'MDA'));
        });
        if ($path === '' || $search !== '') {
            if ($search !== '') { $displayPath = 'Folder search'; $path = ''; }
            foreach ($sectors->whereIn('id', $selected) as $sector) {
                if ($search !== '' && !str_contains($normalise($sector->name), $term)) continue;
                if (!empty($validated['sector']) && $sector->id !== $validated['sector']) {
                    continue;
                }
                $sectorFiles = collect($browse['bySector'][$sector->name] ?? []);
                if ($hasFilters && $sectorFiles->isEmpty()) {
                    continue;
                }
                $sectorRootPaths = $sectorRoots->where('sector', $sector->name)->pluck('path')->all();
                $entries->push([
                    'name' => $sector->name,
                    'path' => 'sector:' . $sector->id,
                    'sector' => $sector->name,
                    'sector_id' => $sector->id,
                    'modified' => $sectorFiles->max('modified'),
                    'directory' => true,
                    'folders' => $this->countDocuments($sectorFiles),
                    'files' => $sectorFiles->where('is_doc', true)->where('has_files', true)->count(),
                    'url' => null,
                ]);
            }
            if ($search !== '') {
                // Search all folder levels in the selected, accessible sectors.
                $rootPaths = array_fill_keys($sectorRoots->pluck('path')->all(), true);
                foreach ($folders as $folder) {
                    if (!isset($selectedLookup[$folder['sector']]) || isset($rootPaths[$folder['path']])) continue;
                    if (!empty($validated['sector']) && $folder['sector'] !== $validated['sector']) continue;
                    if (!str_contains($normalise($folder['name']), $term)) continue;
                    $stat = $browse['stats'][$folder['path']] ?? ['items'=>0,'documents'=>0,'files'=>0];
                    if ((!empty($validated['start']) || !empty($validated['end'])) && !$stat['items']) continue;
                    $parts = explode('/', $folder['path']);
                    if (strtolower($parts[0] ?? '') === 'mda') array_shift($parts);
                    $entries->push($folder + [
                        'directory'=>true, 'folders'=>$stat['documents'],
                        'files'=>$stat['files'] ?? 0, 'url'=>null,
                    ]);
                }
            }
        } else {
            $virtualSector = str_starts_with($path, 'sector:');
            if ($virtualSector) {
                $sectorKey = substr($path, 7);
                abort_unless(in_array($sectorKey, $selected, true), 404);
                $parents = $sectorRoots->where('sector', $sectorKey)->pluck('path')->all();
                $displayPath = $sectorKey;
                $parent = '';
            } else {
                $folder = $browse['paths'][$path] ?? null;
                abort_unless($folder && in_array($folder['sector'], $selected, true), 404);
                $parents = [$path];
                $displayPath = $path;
                $parentPath = dirname($path);
                $parent = $sectorRoots->contains('path', $parentPath)
                    ? 'sector:' . $folder['sector'] : $parentPath;
                if ($sectorRoots->contains('path', $path)) {
                    $parent = 'sector:' . $folder['sector'];
                }
            }

            $filteredFiles = $this->countDocuments(collect($parents)->flatMap(
                fn ($directory) => collect($browse['bySector'][$virtualSector ? $sectorKey : $folder['sector']] ?? [])
                    ->filter(fn ($file) => str_starts_with($file['path'], $directory . '/'))
            ));

            foreach ($parents as $directory) {
                foreach ($browse['children'][$directory] ?? [] as $folder) {
                    if (!isset($selectedLookup[$folder['sector']])) continue;
                    $stat = $browse['stats'][$folder['path']] ?? ['items' => 0, 'files' => 0, 'documents' => 0];
                    if ($hasFilters && !$stat['items']) continue;
                    $entries->push($folder + [
                        'directory' => true,
                        'folders' => $stat['documents'],
                        'files' => $stat['files'],
                        'url' => null,
                    ]);
                }
                foreach ($browse['directFiles'][$directory] ?? [] as $file) {
                    $entries->push($file + [
                        'directory' => false, 'folders' => null, 'files' => null,
                        'url' => route('file.viewer', ['path' => $file['path']]),
                    ]);
                }
            }
        }

        $entries = $entries->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->sortByDesc('directory')->values();
        $page = min((int) ($validated['page'] ?? 1), max(1, (int) ceil($entries->count() / 10)));
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $entries->forPage($page, 10)->values(), $entries->count(), 10, $page
        );

        return response()->json(array_merge($paginator->toArray(), [
            'path' => $path,
            'display_path' => $displayPath,
            'parent' => $parent,
            'total_files' => $totalFiles,
            'actual_files' => $actualFilesTotal,
            'today_files' => $todayFiles,
            'yesterday_files' => $yesterdayFiles,
            'total_plots' => $this->countPlotFolders($folders, $selected),
            'filtered_files' => $filteredFiles,
            'selected_sectors' => $selected,
            'sectors' => $sectors,
        ]))->header('Cache-Control', 'no-store');
    }

    /**
     * "Files by sector" chart.
     * Har sector ki PD / property_document files ka count, optional date range ke saath.
     * Date file ki modification date par lagti hai (serverFiles() jaisa hi rule).
     */
    public function serverFilesBySector(Request $request)
    {
        $validated = $request->validate([
            'start' => 'nullable|date_format:Y-m-d',
            'end'   => ['nullable', 'date_format:Y-m-d', ...($request->filled('start') ? ['after_or_equal:start'] : [])],
        ]);

        ['files' => $files, 'sectors' => $sectors] = $this->serverInventory($request->boolean('refresh'));

        $selected = array_values(array_intersect(
            $this->getSavedServerFolders((int) auth()->id()),
            $sectors->pluck('id')->all()
        ));
        $selectedLookup = array_flip($selected);

        $inRange = $files->filter(function ($file) use ($validated, $selectedLookup) {
            if (!isset($selectedLookup[$file['sector']])) {
                return false;
            }
            $day = substr($file['modified'], 0, 10);

            return (empty($validated['start']) || $day >= $validated['start'])
                && (empty($validated['end']) || $day <= $validated['end']);
        });

        $groupedBySector = $inRange->groupBy('sector');

        $rows = $sectors
            ->filter(fn ($sector) => isset($selectedLookup[$sector->id]))
            ->map(fn ($sector) => [
                'id'    => $sector->id,
                'name'  => $sector->name,
                'files' => $this->countDocuments($groupedBySector->get($sector->name, collect())),
            ])
            ->values();

        return response()->json([
            'total'   => $this->countDocuments($inRange),
            'sectors' => $rows->sortByDesc('files')->values(),
            'start'   => $validated['start'] ?? null,
            'end'     => $validated['end'] ?? null,
        ])->header('Cache-Control', 'no-store');
    }


    public function filesStatus(Request $request, $type)
    {
        abort_unless(in_array($type, ['uploaded', 'remaining']), 404);

        $allowedSectorIds = $this->getUserSectorIds();

        $query = Property::with(['sector', 'block', 'attachment'])
            ->when($allowedSectorIds, fn($q) => $q->whereIn('sector_id', $allowedSectorIds));

        $query = $this->applyFileFilter($query, $type);

        $paginator = $query->latest()->paginate(10);

        // Is page ki properties ke user_id se names ek hi query mein
        $userIds = $paginator->getCollection()->pluck('user_id')->filter()->unique()->values();
        $users   = User::whereIn('id', $userIds)->pluck('name', 'id');

        $rows = $paginator->getCollection()->map(function ($p) use ($users) {
            $att = $p->attachment;
            if ($att instanceof \Illuminate\Support\Collection) {
                $att = $att->first();
            }

            $name = $p->user_id ? ($users[$p->user_id] ?? null) : null;

            return [
                'id'             => $p->id,
                'applicant_name' => $p->applicant_name ?? 'N/A',
                'application_no' => $p->application_no ?? 'N/A',
                'plot_no'        => $p->plot_no ?? 'N/A',
                'sector'         => $p->sector->name ?? 'N/A',
                'block'          => $p->block->name ?? 'N/A',
                'uploaded_by'    => $name ? explode(' ', trim($name))[0] : '-',
                'uploaded_at'    => optional($att)->entry_date
                                        ? \Carbon\Carbon::parse($att->entry_date)->format('d-m-Y')
                                        : '-',
                'detail_url'     => route('mdaQaDetail', $p->id),
            ];
        });

        return response()->json([
            'data'         => $rows,
            'total'        => $paginator->total(),
            'per_page'     => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    public function DDverify($id, $type)
    {
        if ($type == 1 || $type == 2 || $type == 3 || $type == 4) {
            if ($type == 4) {
                $smallRequest = SmallRequest::with(['property.owners', 'property.township'])->where('request_id', $id)->first();
                $request = Requests::with(['participants.owner', 'participants.representative'])->where('id', $id)->first();
                $property = $smallRequest->property;
                return view('DD.houseConstructionVerification', compact('smallRequest', 'request', 'property', 'type'));
            } else {
                $data = TransferFile::with(['callRepresentative', 'callAttorney'])->where('request_id', $id)->first();
                $property = Property::with([
                    'township',
                    'owners' => function ($query) {
                        $query->where('is_current', 1);
                    },
                ])->where('id', $data->property_id)->first();

                $request = Requests::with(['dummyreceiver', 'dummywitness', 'participants.owner', 'participants.representative', 'dummyreceiver.representative'])->where('id', $id)->first();
                $previous = DB::table('request_copy')
                    ->where('property_id', $data->property_id)
                    ->where('id', '<', $id)
                    ->whereIn('request_type', [1, 2, 3])
                    ->orderBy('id', 'desc')
                    ->pluck('request_type')
                    ->first();
            }
        }

        switch ($type) {
            case 1:
                return view('property.test', compact('data', 'property', 'request', 'type', 'previous'));
                break;
            case 2:
                return view('DD.warassatVerification', compact('data', 'property', 'request', 'previous'));
                break;
            case 3:
                return view('property.test', compact('data', 'property', 'request', 'type', 'previous'));
                break;
        }
    }

    public function houseConstructionAction(Request $request)
    {
        try {
            $validated = $request->validate([
                'action' => 'required|in:approve,reject,forward',
                'remarks' => 'required|string|max:1000',
                'request_id' => 'required|exists:request_copy,id',
                'request_type' => 'required|in:4'
            ]);

            $requestRecord = Requests::find($validated['request_id']);

            $requestRecord->update([
                'clerk_action' => $validated['action'],
                'clerk_remarks' => $validated['remarks'],
                'clerk_action_date' => now(),
                'clerk_id' => auth()->user()->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Action completed successfully.'
            ]);
        } catch (\Exception $e) {
            \Log::error('House Construction Action Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error processing action: ' . $e->getMessage()
            ], 500);
        }
    }

    public function history($propertyId)
    {
        try {
            $property = Property::with('owners')->findOrFail($propertyId);

            $requests = Requests::where('property_id', $propertyId)
                ->with([
                    'participants' => function ($query) {
                        $query->with('owner');
                    },
                    'transfer',
                    'transferAttaches',
                    'requestGenerationOwner' => function ($query) {
                        $query->with(['owner', 'attachments']);
                    },
                    'witness',
                    'dummywitness'
                ])
                ->orderBy('created_at', 'desc')
                ->get();

            $latestOrder = Requests::where('property_id', $propertyId)
                ->where('request_type', 2)
                ->latest()
                ->first();

            $latestTransfer = Requests::where('property_id', $propertyId)
                ->where('request_type', 1)
                ->latest()
                ->first();

            $latestOrder = collect($latestOrder ? [$latestOrder] : []);
            $latestTransfer = collect($latestTransfer ? [$latestTransfer] : []);

            return view('history', [
                'property' => $property,
                'requests' => $requests,
                'latestOrder' => $latestOrder,
                'latestTransfer' => $latestTransfer,
                'id' => $propertyId
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            dd($e->getMessage());
            return redirect()->route('properties.index')
                ->with('error', 'Property not found');
        } catch (\Exception $e) {
            dd($e->getMessage());
            \Log::error('History view error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error loading transaction history');
        }
    }

    public function uploadedFiles(Request $request)
    {
        $files = YourModel::where('status', 'uploaded')->paginate(10);
        return response()->json($files);
    }

    public function remainingFiles(Request $request)
    {
        $files = YourModel::where('status', 'remaining')->paginate(10);
        return response()->json($files);
    }

public function renamePlotFolders(Request $request)
{
    $dryRun  = $request->boolean('dry_run', false); // default: sirf preview
    $relBase = 'MANGLA_HAMLET/I';
    $absBase = storage_path('app/public/' . $relBase);

    $report = ['both_done' => [], 'only_server' => [], 'only_db' => [], 'none' => []];


    foreach (File::directories($absBase) as $dir) {
        $old = basename($dir);

        // sirf plot folders, aur jin ke end mein _1 pehle se nahi laga
        if (!str_starts_with($old, 'Plot') || str_ends_with($old, '_I')) {
            continue;
        }

        // end ke saare _ hata kar _1 lagao
        $new       = rtrim($old, '_') . '_I';
        $oldPrefix = "$relBase/$old/";
        $newPrefix = "$relBase/$new/";

        // agar naya folder pehle se maujood hai to skip (overwrite se bachne ke liye)
        if (file_exists("$absBase/$new")) {
            $report['none'][] = [
                'id'         => null,
                'old_path'   => $oldPrefix,
                'new_path'   => $newPrefix,
                'db_updated' => false,
                'server_ok'  => false,
                'error'      => 'Naya folder pehle se maujood hai, manually dekho',
            ];
            continue;
        }

        // 1. DB se is folder ki files
        $rows = DB::table('attchements')
            ->where('property_document', 'like', $oldPrefix . '%')
            ->get(['id', 'property_document']);


        // 2. Server pe folder rename
        $folderRenamed = false;
        $folderError   = null;

        if (!$dryRun) {
            if (@rename($dir, "$absBase/$new")) {
                $folderRenamed = true;
            } else {
                $folderError = 'Server folder rename nahi hua';
            }
        }

        // 3 & 4. Har file ki DB entry update + check
        foreach ($rows as $row) {
            $rest    = substr($row->property_document, strlen($oldPrefix));
            $newPath = $newPrefix . $rest;
            $dbDone  = false;
            $dbError = null;

            if (!$dryRun && $folderRenamed) {
                try {
                    DB::table('attchements')
                        ->where('id', $row->id)
                        ->update(['property_document' => $newPath]);
                    $dbDone = true;
                } catch (\Throwable $e) {
                    $dbError = $e->getMessage();
                }
            }

            $serverDone = $folderRenamed
                && file_exists(storage_path('app/public/' . $newPath));

            $item = [
                'id'         => $row->id,
                'old_path'   => $row->property_document,
                'new_path'   => $newPath,
                'db_updated' => $dbDone,
                'server_ok'  => $serverDone,
                'error'      => $dbError ?? $folderError,
            ];

            if ($dbDone && $serverDone)      $report['both_done'][]   = $item;
            elseif ($serverDone && !$dbDone) $report['only_server'][] = $item;
            elseif ($dbDone && !$serverDone) $report['only_db'][]     = $item;
            else                             $report['none'][]        = $item;
        }
    }

    return response()->json([
        'dry_run' => $dryRun,
        'summary' => [
            'both_done'   => count($report['both_done']),
            'only_server' => count($report['only_server']),
            'only_db'     => count($report['only_db']),
            'none'        => count($report['none']),
        ],
        'details' => $report,
    ]);
}
}
