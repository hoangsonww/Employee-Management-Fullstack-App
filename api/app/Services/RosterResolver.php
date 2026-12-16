<?php

namespace App\Services;

use App\Models\Crew;
use App\Models\Employee;
use App\Models\EmployeeCrewAssignment;
use App\Models\RosterOverride;
use App\Models\ShiftType;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class RosterResolver
{
    public const MAX_RANGE_DAYS = 92;

    public function resolveEmployeeOnDate(Employee $employee, Carbon $date): array
    {
        $override = RosterOverride::query()
            ->where('employee_id', $employee->id)
            ->whereDate('work_date', $date)
            ->with('shiftType')
            ->first();

        if ($override) {
            if ($override->is_off) {
                return $this->row($employee, $date, null, true, 'Override');
            }

            return $this->row($employee, $date, $override->shiftType, false, 'Override');
        }

        $assignment = EmployeeCrewAssignment::query()
            ->where('employee_id', $employee->id)
            ->whereDate('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $date);
            })
            ->with(['crew.pattern.days.shiftType', 'crew.site'])
            ->first();

        if (! $assignment || ! $assignment->crew) {
            return $this->row($employee, $date, null, false, 'Unassigned', true);
        }

        $crew = $assignment->crew;
        $pattern = $crew->pattern;
        if (! $pattern) {
            return $this->row($employee, $date, null, false, 'Unassigned', true);
        }

        $anchor = $crew->anchor_date->copy()->startOfDay();
        $work = $date->copy()->startOfDay();
        $daysDiff = (int) $anchor->diffInDays($work, false);
        $cycle = (int) $pattern->cycle_length_days;
        $dayIndex = (($daysDiff % $cycle) + $cycle) % $cycle;

        $patternDay = $pattern->days->firstWhere('day_index', $dayIndex);
        if (! $patternDay || $patternDay->is_off) {
            return $this->row($employee, $date, null, true, $crew->name);
        }

        return $this->row($employee, $date, $patternDay->shiftType, false, $crew->name);
    }

    public function resolveRange(
        Carbon $from,
        Carbon $to,
        ?int $siteId = null,
        ?int $employeeId = null
    ): Collection {
        $this->guardRange($from, $to);

        $employees = Employee::query()
            ->where('status', 'ACTIVE')
            ->when($siteId, fn ($q) => $q->where('home_site_id', $siteId))
            ->when($employeeId, fn ($q) => $q->where('id', $employeeId))
            ->with('homeSite')
            ->orderBy('employee_no')
            ->get();

        $period = CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay());
        $rows = collect();

        foreach ($employees as $employee) {
            foreach ($period as $day) {
                $rows->push($this->resolveEmployeeOnDate($employee, Carbon::parse($day)));
            }
        }

        return $rows;
    }

    public function guardRange(Carbon $from, Carbon $to): void
    {
        if ($to->lt($from)) {
            abort(422, 'End date must be on or after start date.');
        }
        $days = $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1;
        if ($days > self::MAX_RANGE_DAYS) {
            abort(422, 'Date range cannot exceed '.self::MAX_RANGE_DAYS.' days.');
        }
    }

    private function row(
        Employee $employee,
        Carbon $date,
        ?ShiftType $shift,
        bool $isOff,
        string $source,
        bool $unassigned = false
    ): array {
        return [
            'date' => $date->toDateString(),
            'employee_id' => $employee->id,
            'employee_no' => $employee->employee_no,
            'employee_name' => $employee->fullName(),
            'site_id' => $employee->home_site_id,
            'site_name' => $employee->homeSite?->name,
            'shift_type_id' => $shift?->id,
            'shift_code' => $shift?->code,
            'shift_name' => $shift?->name,
            'shift_short' => $isOff ? 'Off' : ($unassigned ? 'Unassigned' : $shift?->shortName()),
            'shift_start' => $shift ? substr((string) $shift->start_time, 0, 5) : null,
            'shift_end' => $shift ? substr((string) $shift->end_time, 0, 5) : null,
            'is_off' => $isOff,
            'unassigned' => $unassigned,
            'transport_mode' => $employee->transport_mode,
            'uses_company_transport' => $employee->uses_company_transport,
            'source' => $source,
        ];
    }
}