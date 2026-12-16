<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RosterOverride extends Model
{
    protected $fillable = [
        'employee_id',
        'work_date',
        'shift_type_id',
        'is_off',
        'reason',
        'created_by_user_id',
    ];

    protected $casts = [
        'work_date' => 'date',
        'is_off' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function shiftType(): BelongsTo
    {
        return $this->belongsTo(ShiftType::class);
    }
}