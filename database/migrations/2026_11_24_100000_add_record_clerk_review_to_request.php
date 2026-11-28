<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->string('record_clerk_status', 20)->default('pending')->index();
            $table->text('record_clerk_remarks')->nullable();
            $table->date('record_clerk_date')->nullable();
            $table->foreignId('record_clerk_userid')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('record_clerk_reviewed_at')->nullable();
            $table->unsignedInteger('revision')->default(1);
        });
        DB::table('requests')->where('status', 'Submitted')->where('current_stage', 'One Window')
            ->update(['current_stage' => 'Record Verification']);
        Role::findOrCreate('record-clerk', 'web');
        // Reuse the existing HDM role, including installations with lowercase naming.
        if (!Role::whereRaw('LOWER(name) = ?', ['hdm'])->exists()) {
            Role::findOrCreate('hdm', 'web');
        }
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['record_clerk_userid']);
            $table->dropIndex(['record_clerk_status']);
            $table->dropColumn([
                'record_clerk_status', 'record_clerk_remarks', 'record_clerk_date',
                'record_clerk_userid', 'record_clerk_reviewed_at', 'revision',
            ]);
        });
    }
};
