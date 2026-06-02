<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalAccounts = Account::count();
        $totalDeposits = Transaction::where('type', 'deposit')->sum('amount');
        $totalWithdrawals = Transaction::where('type', 'withdrawal')->sum('amount');
        $recentTransactions = Transaction::with('account.customer')
            ->latest('transaction_date')
            ->limit(10)
            ->get();

        $driver = DB::getDriverName();
        $dateFormat = $driver === 'sqlite'
            ? "strftime('%Y-%m', transaction_date)"
            : "DATE_FORMAT(transaction_date, '%Y-%m')";

        $monthlyDeposits = Transaction::where('type', 'deposit')
            ->selectRaw("{$dateFormat} as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->pluck('total');

        $monthlyWithdrawals = Transaction::where('type', 'withdrawal')
            ->selectRaw("{$dateFormat} as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->pluck('total');

        return view('dashboard', compact(
            'totalAccounts',
            'totalDeposits',
            'totalWithdrawals',
            'recentTransactions',
            'monthlyDeposits',
            'monthlyWithdrawals'
        ) + [
            'user' => auth()->user(),
            'depositAbbr' => $this->abbreviateMoney($totalDeposits),
            'withdrawalAbbr' => $this->abbreviateMoney($totalWithdrawals),
        ]);
    }

    private function abbreviateMoney(float $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return '$'.round($amount / 1_000_000_000, 1).'B';
        }

        if ($amount >= 1_000_000) {
            return '$'.round($amount / 1_000_000, 1).'M';
        }

        if ($amount >= 1_000) {
            return '$'.round($amount / 1_000, 1).'K';
        }

        return '$'.number_format($amount, 2);
    }
}
