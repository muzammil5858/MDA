<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('heading_sectors', function (Blueprint $table) {
            $table->id(); $table->string('name')->unique(); $table->timestamps();
        });
        Schema::create('heading_sector_sector', function (Blueprint $table) {
            $table->foreignId('heading_sector_id')->constrained('heading_sectors')->cascadeOnDelete();
            $table->foreignId('sector_id')->unique()->constrained('sectors')->cascadeOnDelete();
            $table->primary(['heading_sector_id', 'sector_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('heading_sector_sector'); Schema::dropIfExists('heading_sectors'); }
};
