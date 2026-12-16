<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeCrewAssignment;
use App\Models\EmployeeSiteAssignment;
use App\Support\UserSiteScope;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $siteId = UserSiteScope::effectiveSiteId(
            $request,
            $request->query('site_id') ? (int) $request->query('site_id') : null
        );
        $user = $request->user();
        $query = Employee::query()->with(['homeSite'])->orderBy('employee_no');

        if ($siteId) {
            $query->where('home_site_id', $siteId);
        }

        if ($user->isWorker() && $user->employee_id) {
            $query->where('id', $user->employee_id);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        if (! UserSiteScope::canManageMasterData($request->user())) {
            abort(403);
        }

        $data = $this->validated($request);
        $employee = new Employee($data);
        $employee->syncTransportFlags();
        $employee->save();
        $this->syncSiteAssignment($employee, $data['home_site_id'] ?? null);

        return response()->json($employee->fresh('homeSite'), 201);
    }

    public function show(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($request, $employee);
        $employee->load(['homeSite', 'crewAssignments.crew.pattern']);

        return response()->json($employee);
    }

    public function update(Request $request, Employee $employee)
    {
        if (! UserSiteScope::canManageMasterData($request->user()) && ! ($request->user()->isWorker() && $request->user()->employee_id === $employee->id)) {
            abort(403);
        }

        $data = $this->validated($request, $employee->id, partial: true);
        $employee->fill($data);
        $employee->syncTransportFlags();
        $employee->save();

        if (array_key_exists('home_site_id', $data)) {
            $this->syncSiteAssignment($employee, $data['home_site_id']);
        }

        return response()->json($employee->fresh('homeSite'));
    }

    public function assignCrew(Request $request, Employee $employee)
    {
        if (! UserSiteScope::canManageMasterData($request->user())) {
            abort(403);
        }
        $data = $request->validate([
            'crew_id' => 'required|exists:crews,id',
            'start_date' => 'nullable|date',
        ]);
        $start = $data['start_date'] ?? now('Africa/Johannesburg')->toDateString();

        EmployeeCrewAssignment::query()
            ->where('employee_id', $employee->id)
            ->whereNull('end_date')
            ->update(['end_date' => $start]);

        EmployeeCrewAssignment::create([
            'employee_id' => $employee->id,
            'crew_id' => $data['crew_id'],
            'start_date' => $start,
        ]);

        return response()->json($employee->fresh(['crewAssignments.crew']));
    }

    private function validated(Request $request, ?int $id = null, bool $partial = false): array
    {
        $rules = [
            'employee_no' => ($partial ? 'sometimes|' : 'required|').'string|max:50|unique:employees,employee_no'.($id ? ','.$id : ''),
            'first_name' => ($partial ? 'sometimes|' : 'required|').'string|max:255',
            'last_name' => ($partial ? 'sometimes|' : 'required|').'string|max:255',
            'phone' => ($partial ? 'sometimes|' : 'required|').'string|max:50',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'emergency_name' => 'nullable|string',
            'emergency_phone' => 'nullable|string',
            'department' => 'nullable|string',
            'job_title' => 'nullable|string',
            'home_site_id' => 'nullable|exists:sites,id',
            'transport_mode' => 'nullable|in:NONE,PICKUP,DROPOFF,BOTH',
            'pickup_address' => 'nullable|string',
            'status' => 'nullable|in:ACTIVE,SUSPENDED,LEFT',
        ];

        return $request->validate($rules);
    }

    private function syncSiteAssignment(Employee $employee, ?int $siteId): void
    {
        if (! $siteId) {
            return;
        }
        $start = now('Africa/Johannesburg')->toDateString();
        EmployeeSiteAssignment::query()
            ->where('employee_id', $employee->id)
            ->whereNull('end_date')
            ->update(['end_date' => $start]);

        EmployeeSiteAssignment::create([
            'employee_id' => $employee->id,
            'site_id' => $siteId,
            'start_date' => $start,
        ]);
        $employee->update(['home_site_id' => $siteId]);
    }

    private function authorizeEmployee(Request $request, Employee $employee): void
    {
        $user = $request->user();
        if ($user->isWorker() && $user->employee_id !== $employee->id) {
            abort(403);
        }
        $siteId = UserSiteScope::effectiveSiteId($request, null);
        if ($siteId && (int) $employee->home_site_id !== (int) $siteId) {
            abort(403);
        }
    }
}