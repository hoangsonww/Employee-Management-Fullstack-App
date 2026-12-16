<?php

namespace Database\Seeders;

use App\Models\Crew;
use App\Models\Employee;
use App\Models\EmployeeCrewAssignment;
use App\Models\EmployeeSiteAssignment;
use App\Models\RotationPattern;
use App\Models\RotationPatternDay;
use App\Models\ShiftType;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('admin123'),
                'role' => 'ADMIN',
                'status' => 'APPROVED',
            ]
        );

        $sites = [
            ['code' => 'SITE-A', 'name' => 'Site A - Extrusion', 'address' => 'Germiston'],
            ['code' => 'SITE-B', 'name' => 'Site B - Printing', 'address' => 'Boksburg'],
            ['code' => 'SITE-C', 'name' => 'Site C - Cutting', 'address' => 'Springs'],
            ['code' => 'SITE-D', 'name' => 'Site D - Packing', 'address' => 'Benoni'],
            ['code' => 'SITE-E', 'name' => 'Site E - Warehouse', 'address' => 'Kempton Park'],
        ];
        $siteModels = [];
        foreach ($sites as $s) {
            $siteModels[$s['code']] = Site::updateOrCreate(['code' => $s['code']], [...$s, 'active' => true]);
        }

        $shifts = [
            ['code' => 'MORNING', 'name' => 'Morning', 'start_time' => '06:00:00', 'end_time' => '14:00:00', 'crosses_midnight' => false, 'sort_order' => 1],
            ['code' => 'AFTERNOON', 'name' => 'Afternoon', 'start_time' => '14:00:00', 'end_time' => '22:00:00', 'crosses_midnight' => false, 'sort_order' => 2],
            ['code' => 'NIGHT', 'name' => 'Night', 'start_time' => '22:00:00', 'end_time' => '06:00:00', 'crosses_midnight' => true, 'sort_order' => 3],
            ['code' => 'WEEKEND_12', 'name' => 'Weekend 12 hour', 'start_time' => '07:00:00', 'end_time' => '19:00:00', 'crosses_midnight' => false, 'sort_order' => 4],
        ];
        $shiftModels = [];
        foreach ($shifts as $sh) {
            $shiftModels[$sh['code']] = ShiftType::updateOrCreate(['code' => $sh['code']], [...$sh, 'active' => true]);
        }

        $siteModels['SITE-A']->shiftTypes()->sync([
            $shiftModels['MORNING']->id,
            $shiftModels['AFTERNOON']->id,
            $shiftModels['NIGHT']->id,
            $shiftModels['WEEKEND_12']->id,
        ]);
        $siteModels['SITE-B']->shiftTypes()->sync([
            $shiftModels['MORNING']->id,
            $shiftModels['AFTERNOON']->id,
        ]);
        $siteModels['SITE-C']->shiftTypes()->sync([
            $shiftModels['MORNING']->id,
            $shiftModels['AFTERNOON']->id,
        ]);
        $siteModels['SITE-D']->shiftTypes()->sync([
            $shiftModels['MORNING']->id,
            $shiftModels['NIGHT']->id,
            $shiftModels['WEEKEND_12']->id,
        ]);
        $siteModels['SITE-E']->shiftTypes()->sync([
            $shiftModels['MORNING']->id,
            $shiftModels['WEEKEND_12']->id,
        ]);

        $weekPattern = RotationPattern::updateOrCreate(
            ['name' => 'Fixed week (Mon-Fri morning)'],
            ['cycle_length_days' => 7, 'description' => 'Morning Mon–Fri, off weekends', 'active' => true]
        );
        RotationPatternDay::where('pattern_id', $weekPattern->id)->delete();
        $weekDays = [0, 1, 2, 3, 4];
        foreach ($weekDays as $idx) {
            RotationPatternDay::create([
                'pattern_id' => $weekPattern->id,
                'day_index' => $idx,
                'shift_type_id' => $shiftModels['MORNING']->id,
                'is_off' => false,
            ]);
        }
        foreach ([5, 6] as $idx) {
            RotationPatternDay::create([
                'pattern_id' => $weekPattern->id,
                'day_index' => $idx,
                'is_off' => true,
            ]);
        }

        $rotatePattern = RotationPattern::updateOrCreate(
            ['name' => '8-day M/A/N rotation'],
            ['cycle_length_days' => 8, 'description' => '2 morning, 2 afternoon, 2 night, 2 off', 'active' => true]
        );
        RotationPatternDay::where('pattern_id', $rotatePattern->id)->delete();
        $rotateSeq = [
            ['MORNING', false],
            ['MORNING', false],
            ['AFTERNOON', false],
            ['AFTERNOON', false],
            ['NIGHT', false],
            ['NIGHT', false],
            [null, true],
            [null, true],
        ];
        foreach ($rotateSeq as $idx => [$code, $off]) {
            RotationPatternDay::create([
                'pattern_id' => $rotatePattern->id,
                'day_index' => $idx,
                'shift_type_id' => $off ? null : $shiftModels[$code]->id,
                'is_off' => $off,
            ]);
        }

        $anchor = Carbon::now('Africa/Johannesburg')->startOfWeek(Carbon::MONDAY)->subWeeks(2);

        $crewA = Crew::updateOrCreate(
            ['site_id' => $siteModels['SITE-A']->id, 'name' => 'Crew A - Weekdays'],
            ['pattern_id' => $weekPattern->id, 'anchor_date' => $anchor->toDateString(), 'active' => true]
        );
        $crewB = Crew::updateOrCreate(
            ['site_id' => $siteModels['SITE-B']->id, 'name' => 'Crew B - Rotating'],
            ['pattern_id' => $rotatePattern->id, 'anchor_date' => $anchor->copy()->subDays(3)->toDateString(), 'active' => true]
        );

        $employees = [
            ['employee_no' => 'EMP001', 'first_name' => 'Xolani', 'last_name' => 'Maseko', 'phone' => '071 000 0001', 'site' => 'SITE-A', 'transport_mode' => 'PICKUP', 'crew' => $crewA],
            ['employee_no' => 'EMP002', 'first_name' => 'Thandi', 'last_name' => 'Nkosi', 'phone' => '071 000 0002', 'site' => 'SITE-A', 'transport_mode' => 'DROPOFF', 'crew' => $crewA],
            ['employee_no' => 'EMP003', 'first_name' => 'Musa', 'last_name' => 'Mthembu', 'phone' => '071 000 0003', 'site' => 'SITE-B', 'transport_mode' => 'BOTH', 'crew' => $crewB],
            ['employee_no' => 'EMP004', 'first_name' => 'Nomsa', 'last_name' => 'Khumalo', 'phone' => '071 000 0004', 'site' => 'SITE-C', 'transport_mode' => 'NONE', 'crew' => null, 'job_title' => 'Supervisor'],
            ['employee_no' => 'EMP005', 'first_name' => 'Peter', 'last_name' => 'van Wyk', 'phone' => '071 000 0005', 'site' => 'SITE-D', 'transport_mode' => 'PICKUP', 'crew' => null],
            ['employee_no' => 'EMP006', 'first_name' => 'Lerato', 'last_name' => 'Mokoena', 'phone' => '071 000 0006', 'site' => 'SITE-E', 'transport_mode' => 'NONE', 'crew' => null],
        ];

        $start = $anchor->toDateString();
        foreach ($employees as $row) {
            $site = $siteModels[$row['site']];
            $emp = Employee::updateOrCreate(
                ['employee_no' => $row['employee_no']],
                [
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'phone' => $row['phone'],
                    'department' => 'Operations',
                    'job_title' => $row['job_title'] ?? 'Worker',
                    'home_site_id' => $site->id,
                    'transport_mode' => $row['transport_mode'],
                    'uses_company_transport' => in_array($row['transport_mode'], ['PICKUP', 'DROPOFF', 'BOTH'], true),
                    'status' => 'ACTIVE',
                ]
            );

            EmployeeSiteAssignment::updateOrCreate(
                ['employee_id' => $emp->id, 'site_id' => $site->id, 'start_date' => $start],
                ['end_date' => null]
            );

            if ($row['crew']) {
                EmployeeCrewAssignment::updateOrCreate(
                    ['employee_id' => $emp->id, 'crew_id' => $row['crew']->id, 'start_date' => $start],
                    ['end_date' => null]
                );
            }
        }

        $supervisor = Employee::where('employee_no', 'EMP004')->first();
        User::updateOrCreate(
            ['username' => 'supervisor'],
            [
                'password' => Hash::make('supervisor123'),
                'role' => 'SUPERVISOR',
                'status' => 'APPROVED',
                'employee_id' => $supervisor?->id,
            ]
        );
    }
}