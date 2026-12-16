<?php

namespace App\Http\Controllers;

use App\Models\Crew;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    public function index(Request $request)
    {
        $siteId = $request->query('site_id');
        $crews = Crew::query()
            ->with(['site', 'pattern.days.shiftType'])
            ->when($siteId, fn ($q) => $q->where('site_id', $siteId))
            ->where('active', true)
            ->orderBy('site_id')
            ->orderBy('name')
            ->get();

        return response()->json($crews);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'site_id' => 'required|exists:sites,id',
            'name' => 'required|string',
            'pattern_id' => 'required|exists:rotation_patterns,id',
            'anchor_date' => 'required|date',
        ]);
        $crew = Crew::create([...$data, 'active' => true]);

        return response()->json($crew->load(['site', 'pattern']), 201);
    }

    public function update(Request $request, Crew $crew)
    {
        abort_unless($request->user()->isAdminOrHr(), 403);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'pattern_id' => 'sometimes|exists:rotation_patterns,id',
            'anchor_date' => 'sometimes|date',
            'active' => 'boolean',
        ]);
        $crew->update($data);

        return response()->json($crew->fresh(['site', 'pattern']));
    }
}