<?php

namespace App\Http\Controllers;

use App\Models\RotationPattern;
use App\Models\RotationPatternDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RotationPatternController extends Controller
{
    public function index()
    {
        return response()->json(RotationPattern::with('days.shiftType')->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'name' => 'required|string',
            'cycle_length_days' => 'required|integer|min:1|max:60',
            'description' => 'nullable|string',
            'days' => 'required|array|min:1',
            'days.*.day_index' => 'required|integer|min:0',
            'days.*.is_off' => 'boolean',
            'days.*.shift_type_id' => 'nullable|exists:shift_types,id',
        ]);

        return DB::transaction(function () use ($data) {
            $pattern = RotationPattern::create([
                'name' => $data['name'],
                'cycle_length_days' => $data['cycle_length_days'],
                'description' => $data['description'] ?? null,
                'active' => true,
            ]);
            foreach ($data['days'] as $day) {
                RotationPatternDay::create([
                    'pattern_id' => $pattern->id,
                    'day_index' => $day['day_index'],
                    'is_off' => $day['is_off'] ?? false,
                    'shift_type_id' => ($day['is_off'] ?? false) ? null : ($day['shift_type_id'] ?? null),
                ]);
            }

            return response()->json($pattern->load('days.shiftType'), 201);
        });
    }
}