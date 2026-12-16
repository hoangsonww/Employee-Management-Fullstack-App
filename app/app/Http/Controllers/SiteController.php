<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSiteAssignment;
use App\Models\Site;
use App\Support\UserSiteScope;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(Request $request)
    {
        $siteId = UserSiteScope::effectiveSiteId($request, null);
        $sites = Site::query()
            ->when($siteId, fn ($q) => $q->where('id', $siteId))
            ->orderBy('code')
            ->get();

        return response()->json($sites);
    }

    public function store(Request $request)
    {
        if (! UserSiteScope::canManageMasterData($request->user())) {
            abort(403);
        }
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:sites,code',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);
        $site = Site::create([...$data, 'active' => true]);

        return response()->json($site, 201);
    }

    public function show(Request $request, Site $site)
    {
        $this->authorizeSiteView($request, $site);
        $site->load(['employees' => fn ($q) => $q->where('status', 'ACTIVE')]);

        return response()->json($site);
    }

    public function update(Request $request, Site $site)
    {
        if (! UserSiteScope::canManageMasterData($request->user())) {
            abort(403);
        }
        $data = $request->validate([
            'code' => 'sometimes|string|max:50|unique:sites,code,'.$site->id,
            'name' => 'sometimes|string|max:255',
            'address' => 'nullable|string',
            'active' => 'sometimes|boolean',
        ]);
        $site->update($data);

        return response()->json($site);
    }

    public function assignEmployee(Request $request, Site $site)
    {
        if (! UserSiteScope::canManageMasterData($request->user())) {
            abort(403);
        }
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'nullable|date',
        ]);

        $employee = Employee::findOrFail($data['employee_id']);
        $start = $data['start_date'] ?? now('Africa/Johannesburg')->toDateString();

        EmployeeSiteAssignment::query()
            ->where('employee_id', $employee->id)
            ->whereNull('end_date')
            ->update(['end_date' => $start]);

        EmployeeSiteAssignment::create([
            'employee_id' => $employee->id,
            'site_id' => $site->id,
            'start_date' => $start,
        ]);

        $employee->update(['home_site_id' => $site->id]);

        return response()->json($employee->fresh('homeSite'));
    }

    private function authorizeSiteView(Request $request, Site $site): void
    {
        $scoped = UserSiteScope::effectiveSiteId($request, null);
        if ($scoped && (int) $scoped !== (int) $site->id) {
            abort(403);
        }
    }
}