<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TownPlanningReport extends Model {
 protected $table='request_town_reports';
 protected $guarded=[];
 public const FIELDS=['plot_no', 'sector', 'size', 'initial_sector_drawing_no', 'initial_sector_drawing_date', 'initial_sector_plot_presence', 'plot_plan_drawing_no', 'plot_plan_drawing_date', 'plot_plan_presence', 'revised_plan_board_reference', 'revised_plan_presence', 'public_or_commercial_land_presence', 'admin_order_list_inclusion', 'supreme_court_list_inclusion', 'main_road_presence', 'boundary_or_house_constructed', 'sector_plan_plot_size', 'site_plot_size', 'remaining_plots_allotment_size', 'additional_area_square_yards', 'additional_area_in_revised_plan', 'additional_area_no_adjacent_impact', 'additional_area_not_public_land', 'additional_area_no_separate_plot', 'dam_raising', 'map_bylaws_compliance', 'covered_area', 'mda_wapda_pending_matter', 'dam_safety_zone_presence'];
}
