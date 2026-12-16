<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class RosterListSheet implements FromArray, WithTitle
{
    public function __construct(private readonly Collection $rows) {}

    public function title(): string
    {
        return 'Roster list';
    }

    public function array(): array
    {
        $out = [['Date', 'Site', 'Employee No', 'Name', 'Shift', 'Start', 'End', 'Status', 'Transport']];
        foreach ($this->rows as $r) {
            $out[] = [
                $r['date'],
                $r['site_name'],
                $r['employee_no'],
                $r['employee_name'],
                $r['shift_short'],
                $r['shift_start'],
                $r['shift_end'],
                $r['unassigned'] ? 'Unassigned' : ($r['is_off'] ? 'Off' : 'Working'),
                $r['transport_mode'],
            ];
        }

        return $out;
    }
}