<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    protected string $dateFormat;

    public function __construct()
    {
        $driver = DB::getDriverName();
        $this->dateFormat = $driver === 'sqlite' ? 'strftime' : 'DATE_FORMAT';
    }

    protected function dateSql(string $format, string $column = 'created_at'): string
    {
        if ($this->dateFormat === 'strftime') {
            $formats = [
                'daily' => '%Y-%m-%d',
                'monthly' => '%Y-%m',
            ];

            return "strftime('{$formats[$format]}', {$column})";
        }

        $formats = [
            'daily' => "'%Y-%m-%d'",
            'monthly' => "'%Y-%m'",
        ];

        return "DATE_FORMAT({$column}, {$formats[$format]})";
    }

    public function index(): View
    {
        return view('reports.index');
    }

    public function customers(Request $request): View
    {
        $period = $request->get('period', 'all');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'created_at');
            $records = Customer::selectRaw("{$dateSql} as period, COUNT(*) as total")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit(31)
                ->get();
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'created_at');
            $records = Customer::selectRaw("{$dateSql} as period, COUNT(*) as total")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit(24)
                ->get();
        } else {
            $records = Customer::withCount('accounts')->latest()->get();
        }

        return view('reports.customers', compact('records', 'period'));
    }

    public function customersPdf(Request $request)
    {
        $period = $request->get('period', 'all');
        $title = $period === 'daily' ? 'Daily Customer Report' : ($period === 'monthly' ? 'Monthly Customer Report' : 'Customer Report');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'created_at');
            $records = Customer::selectRaw("{$dateSql} as period, COUNT(*) as total")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'created_at');
            $records = Customer::selectRaw("{$dateSql} as period, COUNT(*) as total")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        } else {
            $records = Customer::withCount('accounts')->latest()->get();
        }

        $pdf = Pdf::loadView('reports.customers-pdf', compact('records', 'period', 'title'));

        return $pdf->download('customers-report.pdf');
    }

    public function accounts(Request $request): View
    {
        $period = $request->get('period', 'all');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'created_at');
            $records = Account::selectRaw("{$dateSql} as period, COUNT(*) as total, SUM(balance) as total_balance")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit(31)
                ->get();
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'created_at');
            $records = Account::selectRaw("{$dateSql} as period, COUNT(*) as total, SUM(balance) as total_balance")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit(24)
                ->get();
        } else {
            $records = Account::with('customer')->latest()->get();
        }

        $totalBalance = $records instanceof Collection && ! $records->isEmpty() && isset($records->first()->balance)
            ? $records->sum('balance')
            : Account::sum('balance');

        return view('reports.accounts', compact('records', 'period', 'totalBalance'));
    }

    public function accountsPdf(Request $request)
    {
        $period = $request->get('period', 'all');
        $title = $period === 'daily' ? 'Daily Account Report' : ($period === 'monthly' ? 'Monthly Account Report' : 'Account Report');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'created_at');
            $records = Account::selectRaw("{$dateSql} as period, COUNT(*) as total, SUM(balance) as total_balance")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'created_at');
            $records = Account::selectRaw("{$dateSql} as period, COUNT(*) as total, SUM(balance) as total_balance")
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        } else {
            $records = Account::with('customer')->latest()->get();
        }

        $totalBalance = $records instanceof Collection && ! $records->isEmpty() && isset($records->first()->balance)
            ? $records->sum('balance')
            : Account::sum('balance');

        $pdf = Pdf::loadView('reports.accounts-pdf', compact('records', 'period', 'title', 'totalBalance'));

        return $pdf->download('accounts-report.pdf');
    }

    public function transactions(Request $request): View
    {
        $period = $request->get('period', 'all');
        $query = Transaction::with('account.customer');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'transaction_date');
            $records = $query->selectRaw("{$dateSql} as period, type, SUM(amount) as total, COUNT(*) as count")
                ->groupBy('period', 'type')
                ->orderBy('period', 'desc')
                ->limit(62)
                ->get()
                ->groupBy('period');

            // Build summary per day
            $dailyData = collect();
            foreach ($records as $day => $items) {
                $depositTotal = $items->where('type', 'deposit')->sum('total');
                $withdrawalTotal = $items->where('type', 'withdrawal')->sum('total');
                $dailyData->push((object) [
                    'period' => $day,
                    'deposits' => $depositTotal,
                    'withdrawals' => $withdrawalTotal,
                    'net' => $depositTotal - $withdrawalTotal,
                    'count' => $items->sum('count'),
                ]);
            }
            $records = $dailyData;
            $totalDeposits = $dailyData->sum('deposits');
            $totalWithdrawals = $dailyData->sum('withdrawals');
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'transaction_date');
            $records = $query->selectRaw("{$dateSql} as period, type, SUM(amount) as total, COUNT(*) as count")
                ->groupBy('period', 'type')
                ->orderBy('period', 'desc')
                ->limit(48)
                ->get()
                ->groupBy('period');

            $monthlyData = collect();
            foreach ($records as $month => $items) {
                $depositTotal = $items->where('type', 'deposit')->sum('total');
                $withdrawalTotal = $items->where('type', 'withdrawal')->sum('total');
                $monthlyData->push((object) [
                    'period' => $month,
                    'deposits' => $depositTotal,
                    'withdrawals' => $withdrawalTotal,
                    'net' => $depositTotal - $withdrawalTotal,
                    'count' => $items->sum('count'),
                ]);
            }
            $records = $monthlyData;
            $totalDeposits = $monthlyData->sum('deposits');
            $totalWithdrawals = $monthlyData->sum('withdrawals');
        } else {
            if ($request->filled('date_from')) {
                $query->whereDate('transaction_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('transaction_date', '<=', $request->date_to);
            }
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }
            $records = $query->latest('transaction_date')->get();
            $totalDeposits = $records->where('type', 'deposit')->sum('amount');
            $totalWithdrawals = $records->where('type', 'withdrawal')->sum('amount');
        }

        return view('reports.transactions', compact('records', 'period', 'totalDeposits', 'totalWithdrawals'));
    }

    public function transactionsPdf(Request $request)
    {
        $period = $request->get('period', 'all');
        $title = $period === 'daily' ? 'Daily Transaction Report' : ($period === 'monthly' ? 'Monthly Transaction Report' : 'Transaction Report');
        $query = Transaction::with('account.customer');

        if ($period === 'daily') {
            $dateSql = $this->dateSql('daily', 'transaction_date');
            $raw = $query->selectRaw("{$dateSql} as period, type, SUM(amount) as total, COUNT(*) as count")
                ->groupBy('period', 'type')
                ->orderBy('period', 'desc')
                ->get()
                ->groupBy('period');

            $records = collect();
            foreach ($raw as $day => $items) {
                $depTotal = $items->where('type', 'deposit')->sum('total');
                $withTotal = $items->where('type', 'withdrawal')->sum('total');
                $records->push((object) [
                    'period' => $day,
                    'deposits' => $depTotal,
                    'withdrawals' => $withTotal,
                    'net' => $depTotal - $withTotal,
                    'count' => $items->sum('count'),
                ]);
            }
            $totalDeposits = $records->sum('deposits');
            $totalWithdrawals = $records->sum('withdrawals');
        } elseif ($period === 'monthly') {
            $dateSql = $this->dateSql('monthly', 'transaction_date');
            $raw = $query->selectRaw("{$dateSql} as period, type, SUM(amount) as total, COUNT(*) as count")
                ->groupBy('period', 'type')
                ->orderBy('period', 'desc')
                ->get()
                ->groupBy('period');

            $records = collect();
            foreach ($raw as $month => $items) {
                $depTotal = $items->where('type', 'deposit')->sum('total');
                $withTotal = $items->where('type', 'withdrawal')->sum('total');
                $records->push((object) [
                    'period' => $month,
                    'deposits' => $depTotal,
                    'withdrawals' => $withTotal,
                    'net' => $depTotal - $withTotal,
                    'count' => $items->sum('count'),
                ]);
            }
            $totalDeposits = $records->sum('deposits');
            $totalWithdrawals = $records->sum('withdrawals');
        } else {
            if ($request->filled('date_from')) {
                $query->whereDate('transaction_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('transaction_date', '<=', $request->date_to);
            }
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }
            $records = $query->latest('transaction_date')->get();
            $totalDeposits = $records->where('type', 'deposit')->sum('amount');
            $totalWithdrawals = $records->where('type', 'withdrawal')->sum('amount');
        }

        $pdf = Pdf::loadView('reports.transactions-pdf', compact('records', 'period', 'title', 'totalDeposits', 'totalWithdrawals'));

        return $pdf->download('transactions-report.pdf');
    }
}
