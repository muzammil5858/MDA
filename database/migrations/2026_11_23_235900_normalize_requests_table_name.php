<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  if(Schema::hasTable('requests')) {
   if(Schema::hasTable('request') && Schema::hasColumn('request','one_w_userid'))throw new RuntimeException('Both request and requests workflow tables exist. Resolve the duplicate before continuing; no data was changed.');
   return;
  }
  if(Schema::hasTable('request') && Schema::hasColumn('request','one_w_userid'))Schema::rename('request','requests');
 }
 public function down():void { /* Keep the normalized name to protect dependent foreign keys. */ }
};
