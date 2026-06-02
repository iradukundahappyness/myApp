<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #0f1a3e; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-top: 0; font-size: 11px; }
        .summary { text-align: center; font-size: 13px; margin: 10px 0; }
        .summary .highlight { color: #059669; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #0f1a3e; color: white; padding: 8px 12px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 12px; border-bottom: 1px solid #eee; font-size: 11px; }
        tr:nth-child(even) { background: #f8f9fa; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>

    @if ($period === 'daily' || $period === 'monthly')
        <p class="summary">Total: {{ $records->sum('total') }} accounts | Balance: <span class="highlight">${{ number_format($records->sum('total_balance'), 2) }}</span></p>
        <table>
            <thead>
                <tr>
                    <th>{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                    <th>New Accounts</th>
                    <th>Total Balance</th>
                    <th>Avg Balance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ $record->period }}</td>
                        <td>{{ $record->total }}</td>
                        <td>${{ number_format($record->total_balance, 2) }}</td>
                        <td>${{ $record->total > 0 ? number_format($record->total_balance / $record->total, 2) : '0.00' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="summary">Total Balance: <span class="highlight">${{ number_format($totalBalance, 2) }}</span></p>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Account #</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $i => $account)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $account->account_number }}</td>
                        <td>{{ $account->customer->name }}</td>
                        <td>{{ ucfirst($account->account_type) }}</td>
                        <td>${{ number_format($account->balance, 2) }}</td>
                        <td>{{ ucfirst($account->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <div class="footer">BankPro Banking System &copy; {{ date('Y') }}</div>
</body>
</html>
