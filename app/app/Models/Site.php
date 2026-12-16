<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $fillable = ['code', 'name', 'address', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'home_site_id');
    }

    public function crews(): HasMany
    {
        return $this->hasMany(Crew::class);
    }

    public function shiftTypes(): BelongsToMany
    {
        return $this->belongsToMany(ShiftType::class, 'site_shift_types');
    }
}