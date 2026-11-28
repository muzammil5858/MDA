<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('request_copy')) {
            if (Schema::hasTable('requests') && !Schema::hasColumn('requests', 'one_w_userid')) {
                Schema::rename('requests', 'request_copy');
            } elseif (Schema::hasTable('request') && !Schema::hasColumn('request', 'one_w_userid')) {
                Schema::rename('request', 'request_copy');
            }
        }
        if (Schema::hasTable('request_types') && !Schema::hasTable('request_types_copy')
            && !Schema::hasColumn('request_types', 'name_ur')) {
            Schema::rename('request_types', 'request_types_copy');
        }
        if (!Schema::hasTable('request_types')) {
            Schema::create('request_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('name_ur');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('requests')) {
            Schema::create('requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('property_id');
                $table->unsignedBigInteger('one_w_userid');
                $table->unsignedBigInteger('request_type_id');
                $table->string('status')->default('Submitted');
                $table->string('current_stage')->default('One Window');
                $table->text('remarks')->nullable();
                $table->json('property_snapshot');
                $table->json('current_owners_snapshot');
                $table->timestamps();
                $table->foreign('property_id', 'one_w_property_fk')->references('id')->on('properties')->restrictOnDelete();
                $table->foreign('one_w_userid', 'one_w_user_fk')->references('id')->on('users')->restrictOnDelete();
                $table->foreign('request_type_id', 'one_w_type_fk')->references('id')->on('request_types')->restrictOnDelete();
                $table->index(['one_w_userid', 'created_at']);
            });
        }
        $types = [
            [1, 'Allotment Slip / Possession Slip', 'الاٹمنٹ چٹ / قبضہ چٹ'],
            [2, 'Transfer', 'منتقلی'],
            [3, 'Building / Boundary Wall / Map Permission', 'اجازت نامہ تعمیر / چار دیواری / نقشہ'],
            [4, 'Permission under Section 144 CrPC', 'زیر دفعہ ۱۴۴ ضابطہ فوجداری'],
            [5, 'Demarcation', 'نشاندہی'],
        ];
        foreach ($types as [$id, $name, $urdu]) {
            DB::table('request_types')->updateOrInsert(['id' => $id], [
                'name' => $name, 'name_ur' => $urdu, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        Role::findOrCreate('one_w', 'web');
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        if (DB::table('requests')->exists()) {
            throw new RuntimeException('Export the new One Window requests before rolling back this migration.');
        }
        Schema::drop('requests');
        Schema::drop('request_types');
        Schema::rename('request_copy', 'request');
        Schema::rename('request_types_copy', 'request_types');
    }
};
