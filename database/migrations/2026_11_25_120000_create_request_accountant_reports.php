<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('request_accountant_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->unique()->constrained('requests');
            $table->foreignId('accountant_userid')->constrained('users');
            $table->json('entries');
            $table->decimal('total_amount', 15, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('request_accountant_reports'); }
};
