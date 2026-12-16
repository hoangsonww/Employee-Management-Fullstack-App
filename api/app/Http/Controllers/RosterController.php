<?php

namespace App\Http\Controllers;

use App\Services\RosterResolver;
use App\Support\UserSiteScope;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function __construct(private readonly RosterResolver $resolver) {}

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date',
            'site_id' => 'nullable|integer',
            'employee_id' => 'nullable|integer',
        ]);

        $from = Carbon::parse($data['from'], 'Africa/Johannesburg')->startOfDay();
        $to = Carbon::parse($data['to'], 'Africa/Johannesburg')->startOfDay();
        $siteId = UserSiteScope::effectiveSiteId($request, $data['site_id'] ?? null);

        $user = $request->user();
        $employeeId = $data['employee_id'] ?? null;
        if ($user->isWorker()) {
            $employeeId = $user->employee_id;
        }

        $rows = $this->resolver->resolveRange($from, $to, $siteId, $employeeId);

        return response()->json([
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'site_id' => $siteId,
            'rows' => $rows->values(),
        ]);
    }
}