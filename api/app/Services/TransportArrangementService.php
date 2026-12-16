<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Site;
use App\Models\ShiftType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TransportArrangementService
{
    public function __construct(private readonly RosterResolver $rosterResolver) {}

    public function forDate(Carbon $date, ?int $siteId = null, ?int $shiftTypeId = null): array
    {
        $now = Carbon::now('Africa/Johannesburg');
        $sites = Site::query()
            ->where('active', true)
            ->when($siteId, fn ($q) => $q->where('id', $siteId))
            ->orderBy('code')
            ->get();

        $employees = Employee::query()
            ->where('status', 'ACTIVE')
            ->when($siteId, fn ($q) => $q->where('home_site_id', $siteId))
            ->with('homeSite')
            ->get()
            ->keyBy('id');

        $roster = $this->rosterResolver->resolveRange(
            $date->copy()->startOfDay(),
            $date->copy()->startOfDay(),
            $siteId
        );

        $bySite = [];
        foreach ($sites as $site) {
            $siteRows = $roster->where('site_id', $site->id)->where('is_off', false)->where('unassigned', false);
            if ($shiftTypeId) {
                $siteRows = $siteRows->where('shift_type_id', $shiftTypeId);
            }

            $grouped = [];
            foreach ($siteRows->groupBy('shift_type_id') as $sid => $items) {
                if (! $sid) {
                    continue;
                }
                $shift = ShiftType::find($sid);
                if (! $shift) {
                    continue;
                }
                $riders = [];
                $ownTransport = [];
                foreach ($items as $item) {
                    $emp = $employees->get($item['employee_id']);
                    if (! $emp) {
                        continue;
                    }
                    $person = [
                        'employee_id' => $emp->id,
                        'employee_no' => $emp->employee_no,
                        'name' => $emp->fullName(),
                        'phone' => $emp->phone,
                        'transport_mode' => $emp->transport_mode,
                        'pickup_address' => $emp->pickup_address,
                    ];
                    if ($emp->uses_company_transport) {
                        $riders[] = $person;
                    } else {
                        $ownTransport[] = $person;
                    }
                }
                $grouped[] = [
                    'shift_type_id' => $shift->id,
                    'shift_name' => $shift->name,
                    'shift_hours' => $shift->hoursLabel(),
                    'is_currently_on' => $this->shiftIsOnNow($shift, $date, $now),
                    'headcount' => count($riders) + count($ownTransport),
                    'company_transport_riders' => $riders,
                    'own_transport' => $ownTransport,
                ];
            }

            usort($grouped, fn ($a, $b) => ($a['shift_type_id'] <=> $b['shift_type_id']));

            $bySite[] = [
                'site_id' => $site->id,
                'site_code' => $site->code,
                'site_name' => $site->name,
                'date' => $date->toDateString(),
                'shifts' => $grouped,
            ];
        }

        return [
            'date' => $date->toDateString(),
            'timezone' => 'Africa/Johannesburg',
            'sites' => $bySite,
        ];
    }

    public function shiftIsOnNow(ShiftType $shift, Carbon $rosterDate, Carbon $now): bool
    {
        $start = Carbon::parse($rosterDate->toDateString().' '.$shift->start_time, 'Africa/Johannesburg');
        $end = Carbon::parse($rosterDate->toDateString().' '.$shift->end_time, 'Africa/Johannesburg');
        if ($shift->crosses_midnight) {
            $end->addDay();
        }

        return $now->greaterThanOrEqualTo($start) && $now->lessThanOrEqualTo($end);
    }
}