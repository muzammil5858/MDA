<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OneWindowRequest extends Model
{
    protected $table = 'request';
    protected $guarded = [];
    protected $casts = [
        'property_id' => 'integer',
        'one_w_userid' => 'integer',
        'request_type_id' => 'integer',
        'property_snapshot' => 'array',
        'current_owners_snapshot' => 'array',
    ];

    public function trackingProgress(): array
    {
        $stages = config('one_window.workflow');
        $currentIndex = null;
        foreach ($stages as $index => $stage) {
            foreach ($stage['aliases'] as $alias) {
                if (strcasecmp(trim($this->current_stage ?? ''), $alias) === 0) {
                    $currentIndex = $index;
                    break 2;
                }
            }
        }
        $finished = $currentIndex === count($stages) - 1
            && in_array(strtolower(trim($this->status ?? '')), ['completed', 'issued'], true);

        return compact('stages', 'currentIndex', 'finished');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function type()
    {
        return $this->belongsTo(OneWindowRequestType::class, 'request_type_id');
    }
}
