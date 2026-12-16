<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 14px; margin-bottom: 4px; }
        .meta { margin-bottom: 12px; color: #444; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 16px; }
        th, td { border: 1px solid #ccc; padding: 3px 4px; text-align: center; }
        th { background: #eee; }
        td.name { text-align: left; white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Shift roster — {{ $siteLabel }}</h1>
    <div class="meta">{{ $from }} to {{ $to }} · Generated {{ $generated }} (Africa/Johannesburg)</div>
    @php
        $byEmployee = $rows->groupBy('employee_id');
    @endphp
    <table>
        <thead>
            <tr>
                <th>Emp #</th>
                <th>Name</th>
                @foreach($dates as $d)
                    <th>{{ \Carbon\Carbon::parse($d)->format('d M') }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($byEmployee as $empRows)
                @php $first = $empRows->first(); $map = $empRows->keyBy('date'); @endphp
                <tr>
                    <td>{{ $first['employee_no'] }}</td>
                    <td class="name">{{ $first['employee_name'] }}</td>
                    @foreach($dates as $d)
                        <td>{{ $map[$d]['shift_short'] ?? '' }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>