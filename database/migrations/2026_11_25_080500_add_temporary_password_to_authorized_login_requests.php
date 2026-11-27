<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('authorized_login_requests', 'temporary_password')) {
            Schema::table('authorized_login_requests', function (Blueprint $table) {
                $table->text('temporary_password')->nullable();
            });
        }

        if (!Schema::hasColumn('authorized_login_requests', 'temporary_password_generated_at')) {
            Schema::table('authorized_login_requests', function (Blueprint $table) {
                $table->timestamp('temporary_password_generated_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['temporary_password_generated_at', 'temporary_password'] as $column) {
            if (Schema::hasColumn('authorized_login_requests', $column)) {
                Schema::table('authorized_login_requests', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
