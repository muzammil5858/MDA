<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        ['properties', ['sector_id', 'block_id'], 'mda_properties_sector_block_idx'],
        ['properties', ['block_id'], 'mda_properties_block_idx'],
        ['properties', ['sub_block_id'], 'mda_properties_sub_block_idx'],
        ['attchements', ['property_id', 'entry_date'], 'mda_attachments_property_entry_idx'],
    ];

    public function up(): void
    {
        foreach ($this->indexes as [$table, $columns, $name]) {
            if (!Schema::hasTable($table)) continue;
            $covered = collect(Schema::getIndexes($table))->contains(fn ($index) =>
                array_slice($index['columns'], 0, count($columns)) === $columns
            );
            if (!$covered) Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns, $name));
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->indexes) as [$table, $columns, $name]) {
            if (Schema::hasTable($table) && Schema::hasIndex($table, $name)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($name));
            }
        }
    }
};
