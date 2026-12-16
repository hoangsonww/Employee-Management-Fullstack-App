<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RotationPatternDay extends Model
{
    public $timestamps = false;

    protected $fillable = ['pattern_id', 'day_index', 'shift_type_id', 'is_off'];

    protected $casts = ['is_off' => 'boolean'];

    public function pattern(): BelongsTo
    {
        return $this->belongsTo(RotationPattern::class, 'pattern_id');
    }

    public function shiftType(): BelongsTo
    {
        return $this->belongsTo(ShiftType::class);
    }
}