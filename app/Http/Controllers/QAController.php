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
        $serverFilesCount = $this->serverInventory()['files']->count();
        $savedServerSectors = DB::table('file_on_server')->where('user_id', auth()->id())->pluck('sector_id');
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
        $allowedSectorIds = $this->getUserSectorIds();

        $logs = \App\Models\PropertyFieldEntry::with([
                'property.sector',
                'property.block',
                'property.subBlock',
                'property.attachment',
                'user',
            ])
            ->whereHas('property', function ($q) use ($allowedSectorIds) {
                $q->when($allowedSectorIds, fn ($qq) => $qq->whereIn('sector_id', $allowedSectorIds))
                  ->whereHas('attachment', fn ($a) => $a->whereNotNull('entry_date'));
            })
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->get();

        $groups = $logs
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
            'total'  => $logs->count(),
            'groups' => $groups, // ['23-10-2026' => [rows...], '22-10-2026' => [rows...]]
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
        $type   = $request->get('type');     // forms | checked | verified | issue
        $userId = $request->get('user_id');  // specific user id, ya 'all'

        $query = Property::with(['sector', 'block', 'qaStatus.user']);

        if ($userId && $userId !== 'all') {

            $user = User::find($userId);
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
                case 'issue':
                    $query->whereHas('qaStatus', fn($q) => $q->where('status', 0));
                    break;
            }
        }

        $data = $query->latest()->get()->map(function ($p) {
            return [
                'id'              => $p->id,
                'applicant_name'  => $p->applicant_name ?? 'N/A',
                'application_no'  => $p->application_no ?? 'N/A',
                'plot_no'         => $p->plot_no ?? 'N/A',
                'sector'          => $p->sector->name ?? 'N/A',
                'block'           => $p->block->name ?? 'N/A',
                'status'          => $p->qaStatus
                                        ? ($p->qaStatus->status == 1 ? 'QA Done' : ($p->qaStatus->issue ?? 'Having Issue'))
                                        : 'Pending',
                'checked_by'      => $p->qaStatus->user->name ?? '-',
                'detail_url'      => route('mdaQaDetail', $p->id),
            ];
        });

        return response()->json(['data' => $data]);
    }

    // In QAController.php - Add this method for paginated sector-wise detail
    public function sectorDirectory(Request $request)
    {
        $validated = $request->validate(['sector' => 'nullable|integer|min:1']);
        $allowedSectorIds = $this->getUserSectorIds();
        $sectors = \App\Models\Sector::query()
            ->when($allowedSectorIds, fn ($q) => $q->whereIn('id', $allowedSectorIds))
            ->with([
                'blocks' => fn ($q) => $q->withCount('properties')
                    ->with(['subBlocks' => fn ($sq) => $sq->orderBy('name')])
                    ->orderBy('name'),
            ])
            ->orderBy('name')->get();
        $selectedSector = isset($validated['sector']) ? $sectors->firstWhere('id', (int) $validated['sector']) : null;
        abort_if(isset($validated['sector']) && !$selectedSector, 404);
        $category = function ($sector) {
            $name = strtoupper(trim($sector->name));
            if (preg_match('/^D[\s\/-]*\d/', $name)) return 'D Sectors';
            if (preg_match('/^[FG][\s\/-]*\d/', $name)) return 'F & G Sectors';
            if (str_contains($name, 'HAMLET')) return 'Hamlets';
            if (str_contains($name, 'SCHEME') || str_contains($name, 'HOUSING')) return 'Housing schemes';
            if (str_contains($name, 'TOWN') || str_contains($name, 'KASHMIR') || str_contains($name, 'KANBAL')) return 'Towns';
            return 'Other sectors';
        };
        $grouped = $sectors->groupBy($category);
        $groups = collect(['D Sectors', 'F & G Sectors', 'Towns', 'Hamlets', 'Housing schemes', 'Other sectors'])
            ->filter(fn ($label) => $grouped->has($label))
            ->mapWithKeys(fn ($label) => [$label => $grouped->get($label)]);
        $sectorTree = $sectors->map(fn ($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'blocks' => $s->blocks->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'sub_blocks' => $b->subBlocks->map(fn ($sb) => ['id' => $sb->id, 'name' => $sb->name])->values(),
            ])->values(),
        ])->values();
        return view('qa.sector-directory', compact('sectors', 'groups', 'selectedSector', 'sectorTree'));
    }

    public function getSectorWiseDetails(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);
        $search = $request->get('search', '');
        $allowedSectorIds = $this->getUserSectorIds();

        // Get sectors with pagination - EXCLUDE unknown sectors
        $sectorsQuery = DB::table('sectors')
            ->where('name', 'NOT LIKE', '%unknown%')
            ->where('name', 'NOT LIKE', '%Unknown%')
            ->where('name', 'NOT LIKE', '%UNKNOWN%')
                    ->when($allowedSectorIds, fn($q) => $q->whereIn('id', $allowedSectorIds))
            ->orderBy('name')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%");
            });

        $totalSectors = $sectorsQuery->count();
        $sectors = $sectorsQuery->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $sectorIds = $sectors->pluck('id')->toArray();

        if (empty($sectorIds)) {
            return response()->json([
                'data' => [],
                'total' => 0,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => 1,
            ]);
        }

        // Get properties count by sector
        $propertyCounts = DB::table('properties')
            ->select('sector_id', DB::raw('COUNT(*) as total'))
            ->whereIn('sector_id', $sectorIds)
            ->groupBy('sector_id')
            ->pluck('total', 'sector_id');

        // Get category breakdown by sector
        $categoryData = DB::table('properties')
            ->select('sector_id', 'category', DB::raw('COUNT(*) as count'))
            ->whereIn('sector_id', $sectorIds)
            ->groupBy('sector_id', 'category')
            ->get()
            ->groupBy('sector_id');

        // Get block wise details for each sector
        $blockData = DB::table('blocks')
            ->join('properties', 'blocks.id', '=', 'properties.block_id')
            ->select(
                'blocks.sector_id',
                'blocks.name as block_name',
                DB::raw('COUNT(properties.id) as total_properties'),
                DB::raw('SUM(CASE WHEN properties.category = "Plot" THEN 1 ELSE 0 END) as plot_count'),
                DB::raw('SUM(CASE WHEN properties.category = "House" THEN 1 ELSE 0 END) as house_count'),
                DB::raw('SUM(CASE WHEN properties.category = "Commercial" THEN 1 ELSE 0 END) as commercial_count')
            )
            ->whereIn('blocks.sector_id', $sectorIds)
            ->groupBy('blocks.sector_id', 'blocks.name')
            ->get()
            ->groupBy('sector_id');

        // Format the response
        $sectorWiseDetails = [];
        foreach ($sectors as $sector) {
            $sectorId = $sector->id;
            $sectorName = $sector->name;

            $totalProperties = $propertyCounts[$sectorId] ?? 0;

            $plotCount = 0;
            $houseCount = 0;
            $commercialCount = 0;

            if (isset($categoryData[$sectorId])) {
                foreach ($categoryData[$sectorId] as $cat) {
                    $category = ucfirst(strtolower($cat->category));
                    if ($category === 'Plot') $plotCount = $cat->count;
                    elseif ($category === 'House') $houseCount = $cat->count;
                    elseif ($category === 'Commercial') $commercialCount = $cat->count;
                }
            }

            $blocks = [];
            $blockOrder = [];

            if (isset($blockData[$sectorId])) {
                foreach ($blockData[$sectorId] as $block) {
                    $blocks[] = [
                        'block' => $block->block_name,
                        'total_properties' => $block->total_properties,
                        'plot_count' => $block->plot_count,
                        'house_count' => $block->house_count,
                        'commercial_count' => $block->commercial_count,
                    ];
                    $blockOrder[] = $block->block_name;
                }
            }

            $sectorWiseDetails[] = [
                'id' => $sectorId,
                'name' => $sectorName,
                'total_properties' => $totalProperties,
                'plot_count' => $plotCount,
                'house_count' => $houseCount,
                'commercial_count' => $commercialCount,
                'block_data' => $blocks,
                'block_order' => $blockOrder,
            ];
        }

        return response()->json([
            'data' => $sectorWiseDetails,
            'total' => $totalSectors,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($totalSectors / $perPage),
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

    private function serverInventory(): array
    {
        $allowedSectorIds = $this->getUserSectorIds();
        $sectors = \App\Models\Sector::query()
            ->when($allowedSectorIds, fn ($query) => $query->whereIn('id', $allowedSectorIds))
            ->orderBy('name')->get(['id', 'name']);
        $sectorFolders = [];
        foreach ($sectors as $sector) {
            // Match the folder names produced by PropertyController.
            $folder = trim(preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($sector->name)), '_');
            $sectorFolders[strtolower($folder)] = $sector;
        }

        $root = realpath(storage_path('app/public'));
        $files = collect();
        $folders = collect();
        if ($root === false) {
            return compact('sectors', 'files', 'folders');
        }

        $filter = new \RecursiveCallbackFilterIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            fn ($entry) => !$entry->isLink()
                && !str_starts_with($entry->getFilename(), '.')
                && $entry->isReadable()
        );
        $iterator = new \RecursiveIteratorIterator($filter, \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($iterator as $entry) {
            $path = substr($entry->getPathname(), strlen($root) + 1);
            $parts = explode(DIRECTORY_SEPARATOR, $path);
            $sectorFolder = $parts[0] === 'MDA' ? ($parts[1] ?? '') : $parts[0];
            $sector = $sectorFolders[strtolower($sectorFolder)] ?? null;
            if ($allowedSectorIds && $sector === null && !($path === 'MDA' && $entry->isDir())) {
                continue;
            }
            $record = [
                'name' => $entry->getFilename(),
                'path' => $path,
                'sector_id' => $sector?->id,
                'sector' => $sector?->name ?? 'Unassigned',
                'modified' => date('Y-m-d H:i:s', $entry->getMTime()),
            ];
            if ($entry->isDir()) {
                $folders->push($record);
            } elseif ($entry->isFile()) {
                $files->push($record);
            }
        }

        return compact('sectors', 'files', 'folders');
    }

    public function saveServerSectors(Request $request)
    {
        $allowedSectorIds = $this->getUserSectorIds();
        $sectorRule = \Illuminate\Validation\Rule::exists('sectors', 'id');
        if ($allowedSectorIds) {
            $sectorRule->where(fn ($query) => $query->whereIn('id', $allowedSectorIds));
        }
        $validated = $request->validate([
            'sectors' => 'present|array',
            'sectors.*' => ['required', 'integer', 'distinct', $sectorRule],
        ]);
        $selected = array_map('intval', $validated['sectors']);
        $userId = auth()->id();
        DB::transaction(function () use ($selected, $userId) {
            User::whereKey($userId)->lockForUpdate()->firstOrFail();
            DB::table('file_on_server')->where('user_id', $userId)->delete();
            DB::table('file_on_server')->insert(array_map(fn ($sectorId) => [
                'user_id' => $userId,
                'sector_id' => $sectorId,
                'created_at' => now(),
                'updated_at' => now(),
            ], $selected));
        });

        return response()->json(['success' => true, 'selected_sectors' => $selected]);
    }

    public function serverFiles(Request $request)
    {
        $validated = $request->validate([
            'path' => 'nullable|string|max:2048',
            'start' => 'nullable|date_format:Y-m-d',
            'end' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start') ? ['after_or_equal:start'] : [])],
            'sector' => 'nullable|integer',
            'page' => 'nullable|integer|min:1',
        ]);
        $path = trim($validated['path'] ?? '', '/');
        abort_if(str_contains($path, '..') || str_contains($path, '\\'), 422);
        ['files' => $files, 'folders' => $folders, 'sectors' => $sectors] = $this->serverInventory();
        $totalFiles = $files->count();
        $selected = DB::table('file_on_server')->where('user_id', auth()->id())
            ->whereIn('sector_id', $sectors->pluck('id'))->pluck('sector_id')->map(fn ($id) => (int) $id)->all();
        $files = $files->filter(fn ($file) => in_array($file['sector_id'], $selected, true));
        $files = $files->filter(function ($file) use ($validated) {
            return (empty($validated['start']) || substr($file['modified'], 0, 10) >= $validated['start'])
                && (empty($validated['end']) || substr($file['modified'], 0, 10) <= $validated['end'])
                && (empty($validated['sector']) || $file['sector_id'] === (int) $validated['sector']);
        });
        $filteredFiles = $files->count();
        $entries = collect();
        $parent = null;
        $displayPath = 'Selected sectors';
        $hasFilters = !empty($validated['start']) || !empty($validated['end'])
            || !empty($validated['sector']);

        // Present one root per sector, merging its folders under public/ and public/MDA/.
        $sectorRoots = $folders->filter(function ($folder) use ($selected) {
            $parts = explode('/', $folder['path']);
            return in_array($folder['sector_id'], $selected, true)
                && (count($parts) === 1 || (count($parts) === 2 && $parts[0] === 'MDA'));
        });
        if ($path === '') {
            foreach ($sectors->whereIn('id', $selected) as $sector) {
                if (!empty($validated['sector']) && $sector->id !== (int) $validated['sector']) {
                    continue;
                }
                $sectorFiles = $files->where('sector_id', $sector->id);
                if ($hasFilters && $sectorFiles->isEmpty()) {
                    continue;
                }
                $entries->push([
                    'name' => $sector->name,
                    'path' => 'sector:' . $sector->id,
                    'sector' => $sector->name,
                    'sector_id' => $sector->id,
                    'modified' => $sectorFiles->max('modified'),
                    'directory' => true,
                    'files' => $sectorFiles->count(),
                    'url' => null,
                ]);
            }
        } else {
            $virtualSector = str_starts_with($path, 'sector:');
            if ($virtualSector) {
                $sectorId = (int) substr($path, 7);
                abort_unless(in_array($sectorId, $selected, true), 404);
                $parents = $sectorRoots->where('sector_id', $sectorId)->pluck('path')->all();
                $displayPath = $sectors->firstWhere('id', $sectorId)->name;
                $parent = '';
            } else {
                $folder = $folders->firstWhere('path', $path);
                abort_unless($folder && in_array($folder['sector_id'], $selected, true), 404);
                $parents = [$path];
                $displayPath = $path;
                $parentPath = dirname($path);
                $parent = $sectorRoots->contains('path', $parentPath)
                    ? 'sector:' . $folder['sector_id'] : $parentPath;
                if ($sectorRoots->contains('path', $path)) {
                    $parent = 'sector:' . $folder['sector_id'];
                }
            }

            $files = $files->filter(function ($file) use ($parents) {
                foreach ($parents as $directory) {
                    if (str_starts_with($file['path'], $directory . '/')) {
                        return true;
                    }
                }

                return false;
            });
            $filteredFiles = $files->count();

            foreach ($folders as $folder) {
                if (!in_array(dirname($folder['path']), $parents, true)
                    || !in_array($folder['sector_id'], $selected, true)) {
                    continue;
                }
                $prefix = $folder['path'] . '/';
                $count = $files->filter(fn ($file) => str_starts_with($file['path'], $prefix))->count();
                if ($hasFilters && $count === 0) {
                    continue;
                }
                $entries->push($folder + ['directory' => true, 'files' => $count, 'url' => null]);
            }
            foreach ($files as $file) {
                if (in_array(dirname($file['path']), $parents, true)) {
                    $entries->push($file + [
                        'directory' => false,
                        'files' => null,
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
            'filtered_files' => $filteredFiles,
            'selected_sectors' => $selected,
            'sectors' => $sectors,
        ]))->header('Cache-Control', 'no-store');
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
