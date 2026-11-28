<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('request_section_submissions', function(Blueprint $table) {
  $table->id(); $table->foreignId('request_id')->constrained('requests');
  $table->unsignedInteger('revision'); $table->string('section_role',30);
  $table->foreignId('submitted_by')->constrained('users'); $table->text('remarks')->nullable();
  $table->timestamp('submitted_at'); $table->unique(['request_id','revision','section_role'],'request_section_revision_unique');
 }); }
 public function down(): void { Schema::dropIfExists('request_section_submissions'); }
};
