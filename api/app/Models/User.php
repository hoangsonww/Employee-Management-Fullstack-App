<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'username',
        'password',
        'role',
        'status',
        'employee_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isApproved(): bool
    {
        return strtoupper($this->status) === 'APPROVED';
    }

    public function isSuspended(): bool
    {
        return strtoupper($this->status) === 'SUSPENDED';
    }

    public function isAdminOrHr(): bool
    {
        return in_array(strtoupper($this->role), ['ADMIN', 'HR'], true);
    }

    public function isManager(): bool
    {
        return strtoupper($this->role) === 'MANAGER';
    }

    public function isSupervisor(): bool
    {
        return strtoupper($this->role) === 'SUPERVISOR';
    }

    public function isWorker(): bool
    {
        return strtoupper($this->role) === 'WORKER';
    }
}