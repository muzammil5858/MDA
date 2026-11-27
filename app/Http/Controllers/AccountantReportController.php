<?php
namespace App\Http\Controllers;

use App\Models\OneWindowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountantReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()->hasRole('Accountant'), 403);
            return $next($request);
        });
    }

    private function ensureAvailable(OneWindowRequest $submission): void
    {
        abort_unless(in_array($submission->current_stage, ['HDM', 'Section Reports'], true)
            && $submission->record_clerk_status === 'approved', 404);
    }

    public function create(OneWindowRequest $submission)
    {
        $this->ensureAvailable($submission);
        $report = DB::table('request_accountant_reports')->where('request_id', $submission->id)->first();
        $entries = $report ? json_decode($report->entries, true) : [[]];
        return view('one-w.accountant-report', compact('submission', 'report', 'entries'));
    }

    public function store(Request $request, OneWindowRequest $submission)
    {
        $this->ensureAvailable($submission);
        $data = $request->validate([
            'revision' => 'required|integer|min:1',
            'entries' => 'required|array|min:1|max:100',
            'entries.*' => 'required|array:draft_number,bank_name,draft_date,amount,cashbook_page,date',
            'entries.*.draft_number' => 'required|string|max:100',
            'entries.*.bank_name' => 'required|string|max:255',
            'entries.*.draft_date' => 'required|date_format:Y-m-d',
            'entries.*.amount' => ['required', 'regex:/^\d{1,10}(?:\.\d{1,2})?$/'],
            'entries.*.cashbook_page' => 'required|string|max:100',
            'entries.*.date' => 'required|date_format:Y-m-d',
        ]);
        $entries = array_values($data['entries']);
        $total = 0;
        foreach ($entries as $index => &$entry) {
            $parts = explode('.', $entry['amount']);
            $cents = ((int) $parts[0] * 100) + (int) str_pad($parts[1] ?? '', 2, '0');
            $total += $cents;
            $entry['amount'] = intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
            $entry['serial'] = $index + 1;
        }
        unset($entry);
        DB::transaction(function () use ($request, $submission, $entries, $total, $data) {
            $locked = OneWindowRequest::lockForUpdate()->findOrFail($submission->id);
            $this->ensureAvailable($locked);
            abort_unless($locked->revision === (int) $data['revision'], 409, 'This request has changed. Reload it before submitting.');
            $now = now();
            DB::table('request_accountant_reports')->upsert([[
                'request_id' => $locked->id,
                'accountant_userid' => $request->user()->id,
                'entries' => json_encode($entries, JSON_THROW_ON_ERROR),
                'total_amount' => intdiv($total, 100).'.'.str_pad((string) ($total % 100), 2, '0', STR_PAD_LEFT),
                'created_at' => $now, 'updated_at' => $now,
            ]], ['request_id'], ['accountant_userid', 'entries', 'total_amount', 'updated_at']);
            app(\App\Services\SectionSubmissionService::class)->record($locked, 'Accountant', $request->user()->id);
        });
        return redirect()->route('one-w.hdm.index')->with('success', 'Accountant report submitted successfully. / اکاؤنٹنٹ رپورٹ محفوظ ہو گئی۔');
    }
}
