<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Register PDF</title>
    <style>
        @page { margin: 14px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1e293b; }
        .header { margin-bottom: 8px; }
        .header h2 { margin: 0 0 2px 0; font-size: 14px; }
        .header p { margin: 0; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #94a3b8; padding: 3px 2px; text-align: center; }
        th { background: #f1f5f9; font-weight: bold; font-size: 8px; }
        .name-col { text-align: left; padding-left: 5px; white-space: nowrap; font-weight: bold; }
        .sl-col { width: 24px; }
        .p-cell { color: #059669; font-weight: bold; }
        .a-cell { color: #dc2626; font-weight: bold; }
        .h-cell { color: #d97706; font-weight: bold; }
        .w-cell { color: #475569; font-weight: bold; background: #f8fafc; }
        .l-cell { color: #7c3aed; font-weight: bold; }
        .tot-col { background: #f8fafc; font-weight: bold; width: 26px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $companyName }} &mdash; Attendance Register</h2>
        <p>
            Period: {{ \Carbon\Carbon::parse($from)->format('d M Y') }} to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            &nbsp;|&nbsp; P = Present, A = Absent, H = Half Day, W = Weekly Off, L = Leave
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="sl-col">Sl</th>
                <th class="name-col">Employee Name</th>
                @foreach($dates as $dt)
                    <th>
                        <div>{{ $dt['label'] }}</div>
                        <div style="font-weight:normal; font-size:7px; color:#64748b;">{{ $dt['day'] }}</div>
                    </th>
                @endforeach
                <th class="tot-col" style="color:#059669;">P</th>
                <th class="tot-col" style="color:#dc2626;">A</th>
                <th class="tot-col" style="color:#d97706;">H</th>
            </tr>
        </thead>
        <tbody>
            @forelse($labours as $idx => $labour)
            @php
                $pCount = 0; $aCount = 0; $hCount = 0;
            @endphp
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td class="name-col">{{ $labour->name }}</td>
                @foreach($dates as $dt)
                    @php
                        $st = $attendanceMap[$labour->id][$dt['date']] ?? '';
                        if ($st === 'P') $pCount++;
                        elseif ($st === 'A') $aCount++;
                        elseif ($st === 'H') $hCount++;
                        $cls = match($st) {
                            'P' => 'p-cell',
                            'A' => 'a-cell',
                            'H' => 'h-cell',
                            'W' => 'w-cell',
                            'L' => 'l-cell',
                            default => '',
                        };
                    @endphp
                    <td class="{{ $cls }}">{{ $st }}</td>
                @endforeach
                <td class="tot-col" style="color:#059669;">{{ $pCount }}</td>
                <td class="tot-col" style="color:#dc2626;">{{ $aCount }}</td>
                <td class="tot-col" style="color:#d97706;">{{ $hCount }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($dates) + 5 }}">No records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
