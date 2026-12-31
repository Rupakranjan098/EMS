<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Weekly Attendance &amp; Payment Report</title>
    <style>
        @page { margin: 16px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h2 { margin: 0 0 2px 0; font-size: 14px; }
        h3 { margin: 12px 0 4px 0; font-size: 11px; }
        p { margin: 0 0 8px 0; color: #475569; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        th, td { border: 1px solid #94a3b8; padding: 4px 6px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        .center { text-align: center; }
        .right { text-align: right; }
        .totals { margin-top: 10px; padding: 6px; background: #f8fafc; border: 1px solid #cbd5e1; font-size: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <h2>{{ $companyName }} &mdash; {{ $project->project_name }}</h2>
    <p>
        Location: {{ $project->project_location ?? 'N/A' }} &nbsp;|&nbsp;
        Project Period: {{ $project->start_date->format('d M Y') }} – {{ $project->end_date->format('d M Y') }} &nbsp;|&nbsp;
        @if($mode === 'weekly' && isset($selectedWeek))
            <strong>Week {{ $selectedWeek['week_number'] }}: {{ \Carbon\Carbon::parse($selectedWeek['start_date'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($selectedWeek['end_date'])->format('d M Y') }}</strong>
        @endif
    </p>

    <h3>Attendance Details</h3>
    <table>
        <thead>
            <tr>
                <th class="center" style="width:35px;">Sl No.</th>
                <th>Employee Name</th>
                <th>Date</th>
                <th>Day</th>
                <th class="center">Attendance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $idx => $rec)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>{{ $rec->labour?->name ?? 'N/A' }}</td>
                <td>{{ $rec->attendance_date->format('d/m/Y') }}</td>
                <td>{{ $rec->day_name ?? $rec->attendance_date->format('l') }}</td>
                <td class="center"><strong>{{ $rec->status }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($mode === 'weekly' && isset($paymentRows))
    <h3>Weekly Payment Summary</h3>
    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th class="center">Present</th>
                <th class="center">Absent</th>
                <th class="center">Half Day</th>
                <th class="right">Daily Wage (₹)</th>
                <th class="right">Total Payment (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paymentRows as $pr)
            <tr>
                <td><strong>{{ $pr['name'] }}</strong></td>
                <td class="center">{{ $pr['P'] }}</td>
                <td class="center">{{ $pr['A'] }}</td>
                <td class="center">{{ $pr['H'] }}</td>
                <td class="right">₹{{ number_format($pr['daily_wage'], 2) }}</td>
                <td class="right"><strong>₹{{ number_format($pr['total_payment'], 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="totals">
        Total Employees: {{ isset($paymentRows) ? $paymentRows->count() : 0 }} &nbsp;|&nbsp;
        Total Present: {{ $summary['P'] }} &nbsp;|&nbsp;
        Total Absent: {{ $summary['A'] }} &nbsp;|&nbsp;
        Total Half Days: {{ $summary['H'] }}
        @if(isset($totalWeeklyPayment))
            &nbsp;|&nbsp; Total Weekly Payment: ₹{{ number_format($totalWeeklyPayment, 2) }}
        @endif
    </div>
</body>
</html>
