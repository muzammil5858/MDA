<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->json('form_data')->nullable();
            $table->string('submission_route', 20)->default('record_clerk')->index();
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropIndex(['submission_route']);
            $table->dropColumn(['form_data', 'submission_route']);
        });
    }
};
