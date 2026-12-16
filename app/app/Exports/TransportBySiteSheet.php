<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class TransportBySiteSheet implements FromArray, WithTitle
{
    public function __construct(
        private readonly Collection $rows,
        private readonly CarbonInterface $from,
        private readonly CarbonInterface $to,
    ) {}

    public function title(): string
    {
        return 'Transport by site';
    }

    public function array(): array
    {
        $out = [['Date', 'Site', 'Shift', 'Employee No', 'Name', 'Phone', 'Transport']];
        foreach ($this->rows as $r) {
            if ($r['is_off'] || $r['unassigned'] || ! $r['uses_company_transport']) {
                continue;
            }
            $out[] = [
                $r['date'],
                $r['site_name'],
                $r['shift_name'],
                $r['employee_no'],
                $r['employee_name'],
                '',
                $r['transport_mode'],
            ];
        }

        return $out;
    }
}