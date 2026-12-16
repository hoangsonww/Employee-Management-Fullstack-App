<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\RosterController;
use App\Http\Controllers\RosterOverrideController;
use App\Http\Controllers\RotationPatternController;
use App\Http\Controllers\ShiftTypeController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\TransportController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum', 'approved'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('sites', SiteController::class)->only(['index', 'store', 'show', 'update']);
    Route::post('sites/{site}/assign-employee', [SiteController::class, 'assignEmployee']);

    Route::apiResource('employees', EmployeeController::class)->only(['index', 'store', 'show', 'update']);
    Route::post('employees/{employee}/assign-crew', [EmployeeController::class, 'assignCrew']);

    Route::get('shift-types', [ShiftTypeController::class, 'index']);
    Route::post('shift-types', [ShiftTypeController::class, 'store']);
    Route::put('shift-types/{shiftType}', [ShiftTypeController::class, 'update']);
    Route::put('sites/{site}/shift-types', [ShiftTypeController::class, 'syncSite']);

    Route::get('rotation-patterns', [RotationPatternController::class, 'index']);
    Route::post('rotation-patterns', [RotationPatternController::class, 'store']);

    Route::get('crews', [CrewController::class, 'index']);
    Route::post('crews', [CrewController::class, 'store']);
    Route::put('crews/{crew}', [CrewController::class, 'update']);

    Route::get('roster-overrides', [RosterOverrideController::class, 'index']);
    Route::post('roster-overrides', [RosterOverrideController::class, 'store']);
    Route::delete('roster-overrides/{rosterOverride}', [RosterOverrideController::class, 'destroy']);

    Route::get('roster', RosterController::class);
    Route::get('transport', TransportController::class);
    Route::get('exports/roster', [ExportController::class, 'roster']);
});