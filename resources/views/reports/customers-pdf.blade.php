<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #0f1a3e; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-top: 0; font-size: 11px; }
        .summary { text-align: center; font-size: 13px; margin: 10px 0; color: #059669; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #0f1a3e; color: white; padding: 8px 12px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 12px; border-bottom: 1px solid #eee; font-size: 11px; }
        tr:nth-child(even) { background: #f8f9fa; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; }
        .badge-active { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>

    @if ($period === 'daily' || $period === 'monthly')
        <p class="summary">Total: {{ $records->sum('total') }} customers across {{ $records->count() }} {{ $period === 'daily' ? 'days' : 'months' }}</p>
        <table>
            <thead>
                <tr>
                    <th>{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                    <th>New Customers</th>
                    <th>% of Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ $record->period }}</td>
                        <td>{{ $record->total }}</td>
                        <td>{{ number_format(($record->total / max($records->sum('total'), 1)) * 100, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="summary">Total: {{ $records->count() }} customers</p>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>National ID</th>
                    <th>Accounts</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $i => $customer)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->national_id }}</td>
                        <td>{{ $customer->accounts_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <div class="footer">BankPro Banking System &copy; {{ date('Y') }}</div>
</body>
</html>
