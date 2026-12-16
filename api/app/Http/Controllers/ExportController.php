<?php

namespace App\Http\Controllers;

use App\Exports\RosterWorkbookExport;
use App\Services\RosterResolver;
use App\Services\TransportArrangementService;
use App\Support\UserSiteScope;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __construct(
        private readonly RosterResolver $resolver,
        private readonly TransportArrangementService $transport,
    ) {}

    public function roster(Request $request)
    {
        $data = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date',
            'format' => 'required|in:pdf,xlsx',
            'site_id' => 'nullable|integer',
        ]);

        $from = Carbon::parse($data['from'], 'Africa/Johannesburg')->startOfDay();
        $to = Carbon::parse($data['to'], 'Africa/Johannesburg')->startOfDay();
        $siteId = UserSiteScope::effectiveSiteId($request, $data['site_id'] ?? null);

        $rows = $this->resolver->resolveRange($from, $to, $siteId);
        $generated = Carbon::now('Africa/Johannesburg');

        if ($data['format'] === 'pdf') {
            $dates = collect(CarbonPeriod::create($from, $to))->map(fn ($d) => $d->format('Y-m-d'))->all();
            $pdf = Pdf::loadView('exports.roster-pdf', [
                'rows' => $rows,
                'dates' => $dates,
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'generated' => $generated->format('Y-m-d H:i'),
                'siteLabel' => $siteId ? 'Site filter #'.$siteId : 'All sites',
            ])->setPaper('a4', 'landscape');

            return $pdf->download('roster-'.$from->toDateString().'-'.$to->toDateString().'.pdf');
        }

        $transportSheets = collect();
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $transportSheets = $transportSheets->merge(
                collect($this->transport->forDate(Carbon::parse($day), $siteId)['sites'])
            );
        }

        return Excel::download(
            new RosterWorkbookExport($rows, $from, $to, $transportSheets),
            'roster-'.$from->toDateString().'-'.$to->toDateString().'.xlsx'
        );
    }
}