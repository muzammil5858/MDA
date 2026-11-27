<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {foreach(['Hiba'=>'ہبہ','Inheritance'=>'وراثت','Other'=>'دیگر','Sale'=>'فروخت'] as $name=>$urdu){if(!DB::table('request_types')->where('name',$name)->exists())DB::table('request_types')->insert(['name'=>$name,'name_ur'=>$urdu,'is_active'=>true,'created_at'=>now(),'updated_at'=>now()]);}}
 public function down():void {}
};
