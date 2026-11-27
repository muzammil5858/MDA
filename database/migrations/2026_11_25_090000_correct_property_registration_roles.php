<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        Role::findOrCreate('user', 'web');
        $registeredCnics = DB::table('authorized_login_requests')
            ->where('registration_source', 'otp_registration')
            ->selectRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '')");

        User::whereIn(DB::raw("REPLACE(REPLACE(cnic, '-', ''), ' ', '')"), $registeredCnics)
            ->with('roles')->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    if ($user->roles->contains(fn ($role) => !in_array($role->name, ['user', 'one_w'], true))) {
                        continue;
                    }
                    DB::transaction(function () use ($user) {
                        $user->assignRole('user');
                        if ($user->hasRole('one_w')) {
                            $user->removeRole('one_w');
                        }
                    });
                }
            });
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // A schema rollback does not restore the broader staff role to property-owner accounts.
    }
};
