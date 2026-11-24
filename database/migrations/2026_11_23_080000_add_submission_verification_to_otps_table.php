<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            $table->boolean('sms_sent')->default(false);
            $table->string('purpose', 20)->default('account');
            $table->string('verification_token_hash', 64)->nullable()->unique();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('consumed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            $table->dropUnique(['verification_token_hash']);
            $table->dropColumn(['sms_sent', 'purpose', 'verification_token_hash', 'verified_at', 'consumed_at']);
        });
    }
};
