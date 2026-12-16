<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RotationPattern extends Model
{
    protected $fillable = ['name', 'cycle_length_days', 'description', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function days(): HasMany
    {
        return $this->hasMany(RotationPatternDay::class, 'pattern_id')->orderBy('day_index');
    }
}