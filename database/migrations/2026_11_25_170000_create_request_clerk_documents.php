<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('request_clerk_documents',function(Blueprint $t){$t->id();$t->foreignId('request_id')->constrained('requests');$t->unsignedInteger('revision');$t->json('data');$t->foreignId('clerk_userid')->constrained('users');$t->timestamps();$t->unique(['request_id','revision']);});}
 public function down():void {Schema::dropIfExists('request_clerk_documents');}
};
