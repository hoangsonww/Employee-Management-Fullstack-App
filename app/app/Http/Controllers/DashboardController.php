<?php

namespace App\Http\Controllers;

use App\Models\Crew;
use App\Models\Employee;
use App\Models\Site;
use App\Services\RosterResolver;
use App\Services\TransportArrangementService;
use App\Support\UserSiteScope;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly RosterResolver $rosterResolver,
        private readonly TransportArrangementService $transportService,
    ) {}

    public function __invoke(Request $request)
    {
        $siteId = UserSiteScope::effectiveSiteId(
            $request,
            $request->query('site_id') ? (int) $request->query('site_id') : null
        );

        $today = Carbon::now('Africa/Johannesburg')->startOfDay();

        $employeeQuery = Employee::query()->where('status', 'ACTIVE');
        $siteQuery = Site::query()->where('active', true);
        if ($siteId) {
            $employeeQuery->where('home_site_id', $siteId);
            $siteQuery->where('id', $siteId);
        }

        $rosterToday = $this->rosterResolver->resolveRange($today, $today, $siteId);
        $workingToday = $rosterToday->filter(fn ($r) => ! $r['is_off'] && ! $r['unassigned']);
        $transportRows = $workingToday->filter(fn ($r) => $r['uses_company_transport']);

        $noSite = Employee::query()->where('status', 'ACTIVE')->whereNull('home_site_id')->count();
        $noCrew = Employee::query()
            ->where('status', 'ACTIVE')
            ->whereDoesntHave('crewAssignments', fn ($q) => $q->whereNull('end_date'))
            ->count();

        $transport = $this->transportService->forDate($today, $siteId);

        return response()->json([
            'date' => $today->toDateString(),
            'timezone' => 'Africa/Johannesburg',
            'counts' => [
                'employees' => $employeeQuery->count(),
                'sites' => $siteQuery->count(),
                'working_today' => $workingToday->count(),
                'company_transport_today' => $transportRows->count(),
                'employees_without_site' => $noSite,
                'employees_without_crew' => $noCrew,
            ],
            'shifts_today' => $this->summarizeShifts($transport),
            'pending' => [
                'employees_without_site' => $noSite,
                'employees_without_crew' => $noCrew,
            ],
        ]);
    }

    private function summarizeShifts(array $transport): array
    {
        $out = [];
        foreach ($transport['sites'] as $site) {
            foreach ($site['shifts'] as $shift) {
                $out[] = [
                    'site_id' => $site['site_id'],
                    'site_name' => $site['site_name'],
                    'shift_name' => $shift['shift_name'],
                    'headcount' => $shift['headcount'],
                    'is_currently_on' => $shift['is_currently_on'],
                    'transport_riders' => count($shift['company_transport_riders']),
                ];
            }
        }

        return $out;
    }
}