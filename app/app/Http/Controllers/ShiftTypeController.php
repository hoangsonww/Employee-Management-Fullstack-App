<?php

namespace App\Http\Controllers;

use App\Models\ShiftType;
use App\Models\Site;
use Illuminate\Http\Request;

class ShiftTypeController extends Controller
{
    public function index()
    {
        return response()->json(ShiftType::query()->where('active', true)->orderBy('sort_order')->get());
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'code' => 'required|unique:shift_types,code',
            'name' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'crosses_midnight' => 'boolean',
            'sort_order' => 'integer',
        ]);

        return response()->json(ShiftType::create($data), 201);
    }

    public function update(Request $request, ShiftType $shiftType)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i',
            'crosses_midnight' => 'boolean',
            'sort_order' => 'integer',
            'active' => 'boolean',
        ]);
        $shiftType->update($data);

        return response()->json($shiftType);
    }

    public function syncSite(Request $request, Site $site)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate(['shift_type_ids' => 'array', 'shift_type_ids.*' => 'exists:shift_types,id']);
        $site->shiftTypes()->sync($data['shift_type_ids'] ?? []);

        return response()->json($site->load('shiftTypes'));
    }
}