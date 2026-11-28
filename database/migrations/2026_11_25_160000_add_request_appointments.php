<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('requests',function(Blueprint $t){$t->time('next_appointment_time')->nullable();$t->unsignedInteger('appointment_version')->default(0);$t->boolean('appointment_rescheduled')->default(false);});
  Schema::create('request_appointment_history',function(Blueprint $t){$t->id();$t->foreignId('request_id')->constrained('requests');$t->unsignedInteger('revision');$t->unsignedInteger('version');$t->date('appointment_date');$t->time('appointment_time');$t->foreignId('clerk_userid')->constrained('users');$t->timestamp('created_at');});
 }
 public function down(): void {Schema::dropIfExists('request_appointment_history');Schema::table('requests',fn(Blueprint $t)=>$t->dropColumn(['next_appointment_time','appointment_version','appointment_rescheduled']));}
};
