<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::dropIfExists('request_town_reports');
  Schema::create('request_town_reports',function(Blueprint $t){
   $t->id();$t->foreignId('request_id')->constrained('requests');$t->unsignedInteger('revision');$t->foreignId('user_id')->constrained('users');
            $t->string('plot_no',100)->nullable();
            $t->string('sector',255)->nullable();
            $t->string('size',255)->nullable();
            $t->string('initial_sector_drawing_no',255)->nullable();
            $t->date('initial_sector_drawing_date')->nullable();
            $t->string('initial_sector_plot_presence',100)->nullable();
            $t->string('plot_plan_drawing_no',255)->nullable();
            $t->date('plot_plan_drawing_date')->nullable();
            $t->string('plot_plan_presence',100)->nullable();
            $t->string('revised_plan_board_reference',255)->nullable();
            $t->string('revised_plan_presence',100)->nullable();
            $t->string('public_or_commercial_land_presence',100)->nullable();
            $t->string('admin_order_list_inclusion',100)->nullable();
            $t->string('supreme_court_list_inclusion',100)->nullable();
            $t->string('main_road_presence',100)->nullable();
            $t->string('boundary_or_house_constructed',100)->nullable();
            $t->string('sector_plan_plot_size',255)->nullable();
            $t->string('site_plot_size',255)->nullable();
            $t->string('remaining_plots_allotment_size',255)->nullable();
            $t->string('additional_area_square_yards',255)->nullable();
            $t->string('additional_area_in_revised_plan',100)->nullable();
            $t->string('additional_area_no_adjacent_impact',100)->nullable();
            $t->string('additional_area_not_public_land',100)->nullable();
            $t->string('additional_area_no_separate_plot',100)->nullable();
            $t->string('dam_raising',255)->nullable();
            $t->string('map_bylaws_compliance',100)->nullable();
            $t->string('covered_area',255)->nullable();
            $t->text('mda_wapda_pending_matter')->nullable();
            $t->string('dam_safety_zone_presence',100)->nullable();
            $t->string('status',30)->nullable();
            $t->date('action_date')->nullable();
            $t->text('remarks')->nullable();
            $t->string('attachment',255)->nullable();
   $t->timestamp('submitted_at')->nullable();$t->timestamps();$t->unique(['request_id','revision','user_id']);
  });
 }
 public function down():void {Schema::dropIfExists('request_town_reports');}
};
