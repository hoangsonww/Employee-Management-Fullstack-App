<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ShiftType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'start_time',
        'end_time',
        'crosses_midnight',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'crosses_midnight' => 'boolean',
        'active' => 'boolean',
    ];

    public function sites(): BelongsToMany
    {
        return $this->belongsToMany(Site::class, 'site_shift_types');
    }

    public function shortName(): string
    {
        return match (strtoupper($this->code)) {
            'MORNING' => 'Morning',
            'AFTERNOON' => 'Afternoon',
            'NIGHT' => 'Night',
            'WEEKEND_12' => 'Weekend',
            default => $this->name,
        };
    }

    public function hoursLabel(): string
    {
        $start = substr((string) $this->start_time, 0, 5);
        $end = substr((string) $this->end_time, 0, 5);

        return "{$start} - {$end}";
    }
}