<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OneWindowRequest extends Model
{
    protected $table = 'requests';
    protected $guarded = [];
    protected $casts = [
        'property_id' => 'integer',
        'one_w_userid' => 'integer',
        'request_type_id' => 'integer',
        'revision' => 'integer',
        'record_clerk_userid' => 'integer',
        'record_clerk_date' => 'date',
        'record_clerk_reviewed_at' => 'datetime',
        'form_data' => 'array',
        'property_snapshot' => 'array',
        'current_owners_snapshot' => 'array',
    ];

    public function scopeForRequestType($query, \Illuminate\Http\Request $request)
    {
        $type = $request->validate(['request_type_id' => 'nullable|integer|exists:request_types,id'])['request_type_id'] ?? null;
        return $query->when($type, fn ($query) => $query->where('requests.request_type_id', $type));
    }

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

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'one_w_userid');
    }

    public function recordClerk()
    {
        return $this->belongsTo(User::class, 'record_clerk_userid');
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
