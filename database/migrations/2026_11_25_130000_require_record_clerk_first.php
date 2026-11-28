<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        DB::table('requests')->whereIn('submission_route', ['hdm', 'section_reports'])
            ->where('record_clerk_status', '!=', 'approved')->update([
                'submission_route' => 'record_clerk', 'current_stage' => 'Record Verification',
            ]);
    }
    public function down(): void { /* Keep recorded review decisions intact. */ }
};
