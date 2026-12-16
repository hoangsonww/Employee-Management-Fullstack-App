<?php

namespace App\Http\Controllers;

use App\Models\RosterOverride;
use Illuminate\Http\Request;

class RosterOverrideController extends Controller
{
    public function index(Request $request)
    {
        $q = RosterOverride::query()->with(['employee', 'shiftType']);
        if ($request->query('employee_id')) {
            $q->where('employee_id', $request->query('employee_id'));
        }
        if ($request->query('from')) {
            $q->whereDate('work_date', '>=', $request->query('from'));
        }
        if ($request->query('to')) {
            $q->whereDate('work_date', '<=', $request->query('to'));
        }

        return response()->json($q->orderBy('work_date')->get());
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'work_date' => 'required|date',
            'is_off' => 'boolean',
            'shift_type_id' => 'nullable|exists:shift_types,id',
            'reason' => 'nullable|string',
        ]);

        $override = RosterOverride::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'work_date' => $data['work_date']],
            [
                'is_off' => $data['is_off'] ?? false,
                'shift_type_id' => ($data['is_off'] ?? false) ? null : ($data['shift_type_id'] ?? null),
                'reason' => $data['reason'] ?? null,
                'created_by_user_id' => $request->user()->id,
            ]
        );

        return response()->json($override->load('shiftType'), 201);
    }

    public function destroy(RosterOverride $rosterOverride)
    {
        abort_unless(request()->user()->isAdminOrHr(), 403);
        $rosterOverride->delete();

        return response()->json(null, 204);
    }
}