<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px; text-align: left; }
        th { background: #eeeeee; }
    </style>
</head>
<body>
    <h2>{{ $title }}</h2>
    <p>Total records: {{ $inspections->count() }}</p>

    @if ($inspections->isEmpty())
        <p>No inspections match the selected filters.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Mural Code</th>
                    <th>Mural Name</th>
                    <th>Site Type</th>
                    <th>Inspection Date</th>
                    <th>Condition</th>
                    <th>Affected Area</th>
                    <th>Follow-up Priority</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inspections as $inspection)
                    <tr>
                        <td>{{ $inspection->mural_code }}</td>
                        <td>{{ $inspection->mural_name }}</td>
                        <td>{{ $inspection->site_type }}</td>
                        <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                        <td>{{ $inspection->condition }}</td>
                        <td>{{ $inspection->affected_area_percent }}%</td>
                        <td>{{ $inspection->follow_up_priority }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>