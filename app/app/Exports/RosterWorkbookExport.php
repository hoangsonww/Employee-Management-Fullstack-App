<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RosterWorkbookExport implements Export, WithMultipleSheets
{
    public function __construct(
        private readonly Collection $rows,
        private readonly CarbonInterface $from,
        private readonly CarbonInterface $to,
        private readonly Collection $transportSites,
    ) {}

    public function sheets(): array
    {
        return [
            new RosterGridSheet($this->rows, $this->from, $this->to),
            new RosterListSheet($this->rows),
            new TransportBySiteSheet($this->rows, $this->from, $this->to),
        ];
    }
}