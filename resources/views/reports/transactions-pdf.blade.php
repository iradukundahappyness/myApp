<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #0f1a3e; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-top: 0; font-size: 11px; }
        .summary { text-align: center; margin: 10px 0; font-size: 13px; }
        .summary .deposits { color: #059669; font-weight: bold; }
        .summary .withdrawals { color: #dc2626; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #0f1a3e; color: white; padding: 8px 12px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 12px; border-bottom: 1px solid #eee; font-size: 11px; }
        tr:nth-child(even) { background: #f8f9fa; }
        .tfoot { font-weight: bold; background: #f0f0f0; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>

    @if ($period === 'daily' || $period === 'monthly')
        <div class="summary">
            <span>Total: {{ $records->sum('count') }} transactions | </span>
            <span class="deposits">Deposits: ${{ number_format($totalDeposits, 2) }} | </span>
            <span class="withdrawals">Withdrawals: ${{ number_format($totalWithdrawals, 2) }}</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                    <th>Transactions</th>
                    <th>Deposits</th>
                    <th>Withdrawals</th>
                    <th>Net Flow</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ $record->period }}</td>
                        <td>{{ $record->count }}</td>
                        <td>${{ number_format($record->deposits, 2) }}</td>
                        <td>${{ number_format($record->withdrawals, 2) }}</td>
                        <td>{{ $record->net >= 0 ? '+' : '' }}${{ number_format($record->net, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="tfoot">
                    <td>Total</td>
                    <td>{{ $records->sum('count') }}</td>
                    <td>${{ number_format($totalDeposits, 2) }}</td>
                    <td>${{ number_format($totalWithdrawals, 2) }}</td>
                    <td>{{ ($totalDeposits - $totalWithdrawals) >= 0 ? '+' : '' }}${{ number_format($totalDeposits - $totalWithdrawals, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    @else
        <div class="summary">
            <span>Total: {{ $records->count() }} transactions | </span>
            <span class="deposits">Deposits: ${{ number_format($totalDeposits, 2) }} | </span>
            <span class="withdrawals">Withdrawals: ${{ number_format($totalWithdrawals, 2) }}</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Account</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_date->format('M d, Y H:i') }}</td>
                        <td>{{ $transaction->account->customer->name }}</td>
                        <td>{{ $transaction->account->account_number }}</td>
                        <td>{{ ucfirst($transaction->type) }}</td>
                        <td>${{ number_format($transaction->amount, 2) }}</td>
                        <td>{{ $transaction->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <div class="footer">BankPro Banking System &copy; {{ date('Y') }}</div>
</body>
</html>
