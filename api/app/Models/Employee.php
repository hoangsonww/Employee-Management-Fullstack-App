<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'employee_no',
        'first_name',
        'last_name',
        'phone',
        'address',
        'date_of_birth',
        'emergency_name',
        'emergency_phone',
        'department',
        'job_title',
        'home_site_id',
        'uses_company_transport',
        'transport_mode',
        'pickup_address',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'uses_company_transport' => 'boolean',
    ];

    public function homeSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'home_site_id');
    }

    public function siteAssignments(): HasMany
    {
        return $this->hasMany(EmployeeSiteAssignment::class);
    }

    public function crewAssignments(): HasMany
    {
        return $this->hasMany(EmployeeCrewAssignment::class);
    }

    public function rosterOverrides(): HasMany
    {
        return $this->hasMany(RosterOverride::class);
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function syncTransportFlags(): void
    {
        $mode = strtoupper($this->transport_mode ?? 'NONE');
        $this->uses_company_transport = in_array($mode, ['PICKUP', 'DROPOFF', 'BOTH'], true);
    }
}