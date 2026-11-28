<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('request_types', 'is_active')) {
            Schema::table('request_types', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }
        DB::table('request_types')->where('id', 3)->update(['is_active' => false]);
        foreach ([
            ['name' => 'Boundary Wall Permission', 'name_ur' => 'اجازت نامہ تعمیر چار دیواری'],
            ['name' => 'Map Permission', 'name_ur' => 'اجازت نامہ نقشہ'],
        ] as $type) {
            DB::table('request_types')->updateOrInsert(['name' => $type['name']], $type + [
                'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $ids = DB::table('request_types')->whereIn('name', ['Boundary Wall Permission', 'Map Permission'])->pluck('id');
        if (DB::table('requests')->whereIn('request_type_id', $ids)->exists()) {
            throw new RuntimeException('Requests use the separate permission types. Migrate those requests before rollback.');
        }
        DB::table('request_types')->whereIn('id', $ids)->delete();
        Schema::table('request_types', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
