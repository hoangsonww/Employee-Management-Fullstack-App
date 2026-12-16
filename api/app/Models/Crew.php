<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crew extends Model
{
    protected $fillable = ['site_id', 'name', 'pattern_id', 'anchor_date', 'active'];

    protected $casts = [
        'anchor_date' => 'date',
        'active' => 'boolean',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function pattern(): BelongsTo
    {
        return $this->belongsTo(RotationPattern::class, 'pattern_id');
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeCrewAssignment::class);
    }
}