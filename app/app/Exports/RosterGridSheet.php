<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class RosterGridSheet implements FromArray, WithTitle
{
    public function __construct(
        private readonly Collection $rows,
        private readonly CarbonInterface $from,
        private readonly CarbonInterface $to,
    ) {}

    public function title(): string
    {
        return 'Roster grid';
    }

    public function array(): array
    {
        $dates = collect(CarbonPeriod::create($this->from, $this->to))->map(fn ($d) => $d->format('Y-m-d'))->all();
        $header = array_merge(['Site', 'Employee No', 'Employee Name'], $dates);
        $out = [$header];

        $byEmployee = $this->rows->groupBy('employee_id');
        foreach ($byEmployee as $empRows) {
            $first = $empRows->first();
            $line = [
                $first['site_name'] ?? '',
                $first['employee_no'],
                $first['employee_name'],
            ];
            $map = $empRows->keyBy('date');
            foreach ($dates as $d) {
                $line[] = $map[$d]['shift_short'] ?? '';
            }
            $out[] = $line;
        }

        return $out;
    }
}