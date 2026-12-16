@extends('layouts.hr')

@section('title', 'Dashboard')

@section('content')
    <h2 style="margin-top:0">Dashboard</h2>
    <p style="color:#64748b">Today ({{ $dashboard['date'] }}, {{ $dashboard['timezone'] }})</p>

    <div class="grid">
        @foreach ($dashboard['counts'] as $label => $value)
            <div class="card stat">
                <h3>{{ $value }}</h3>
                <p>{{ str_replace('_', ' ', ucfirst($label)) }}</p>
            </div>
        @endforeach
    </div>

    <div class="card">
        <h3 style="margin-top:0">Shifts today</h3>
        @if (empty($dashboard['shifts_today']))
            <p style="color:#64748b">No shift data for today.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Site</th>
                    <th>Shift</th>
                    <th>Headcount</th>
                    <th>On shift now</th>
                    <th>Company transport</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($dashboard['shifts_today'] as $row)
                    <tr>
                        <td>{{ $row['site_name'] }}</td>
                        <td>{{ $row['shift_name'] }}</td>
                        <td>{{ $row['headcount'] }}</td>
                        <td>{{ $row['is_currently_on'] ? 'Yes' : 'No' }}</td>
                        <td>{{ $row['transport_riders'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <p style="font-size:.875rem;color:#64748b">
        Full HR screens from the React build are being folded into this Laravel app.
        Drop a licensed <strong>WorkSuite</strong> tree into <code>app/</code> per <code>docs/worksuite-integration.md</code> for I3E-identical shell and settings.
    </p>
@endsection