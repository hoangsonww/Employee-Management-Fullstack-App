<?php

namespace App\Http\Controllers;

use App\Services\TransportArrangementService;
use App\Support\UserSiteScope;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function __construct(private readonly TransportArrangementService $transport) {}

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'date' => 'nullable|date',
            'site_id' => 'nullable|integer',
            'shift_type_id' => 'nullable|integer',
        ]);

        $date = Carbon::parse($data['date'] ?? now('Africa/Johannesburg')->toDateString(), 'Africa/Johannesburg');
        $siteId = UserSiteScope::effectiveSiteId($request, $data['site_id'] ?? null);

        return response()->json($this->transport->forDate($date, $siteId, $data['shift_type_id'] ?? null));
    }
}