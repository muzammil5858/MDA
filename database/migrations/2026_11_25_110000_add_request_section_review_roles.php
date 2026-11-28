<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['town_planner', 'Accountant', 'lawyer'] as $name) {
            Role::findOrCreate($name, 'web');
        }
        $townPlanner = Role::findByName('town_planner', 'web');
        // Existing HDM staff receive the replacement role for this request workflow.
        foreach (Role::whereIn('name', ['HDM', 'hdm'])->where('guard_name', 'web')->get() as $oldRole) {
            foreach (DB::table('model_has_roles')->where('role_id', $oldRole->id)->get() as $assignment) {
                DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $townPlanner->id, 'model_type' => $assignment->model_type,
                    'model_id' => $assignment->model_id,
                ]);
            }
        }
        DB::table('requests')->where('submission_route', 'hdm')->update(['submission_route' => 'section_reports']);
        DB::table('requests')->where('current_stage', 'HDM')->update(['current_stage' => 'Section Reports']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Keep role assignments and request history intact.
    }
};
