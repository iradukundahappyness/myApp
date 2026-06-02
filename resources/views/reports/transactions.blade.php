<x-app-layout>
    <x-slot name="title">Transaction Report</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Transaction Report</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @if ($period === 'daily')
                        Daily transaction summaries
                    @elseif ($period === 'monthly')
                        Monthly transaction summaries
                    @else
                        Detailed transaction history
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
                @if ($period === 'daily')
                    <a href="{{ route('reports.transactions.daily.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @elseif ($period === 'monthly')
                    <a href="{{ route('reports.transactions.monthly.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @else
                    <a href="{{ route('reports.transactions.pdf', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @endif
            </div>
        </div>

        <!-- Period Switcher -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-1.5 border border-gray-100 dark:border-gray-700 shadow-sm inline-flex">
            <a href="{{ route('reports.transactions') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'all' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-list mr-1.5"></i> All
            </a>
            <a href="{{ route('reports.transactions', ['period' => 'daily']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'daily' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-calendar-day mr-1.5"></i> Daily
            </a>
            <a href="{{ route('reports.transactions', ['period' => 'monthly']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'monthly' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-calendar-alt mr-1.5"></i> Monthly
            </a>
        </div>

        @if ($period === 'daily' || $period === 'monthly')
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">{{ $period === 'daily' ? 'Days' : 'Months' }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $records->count() }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Deposits</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">${{ number_format($totalDeposits, 2) }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Withdrawals</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">${{ number_format($totalWithdrawals, 2) }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Net Flow</p>
                    <p class="text-2xl font-bold {{ ($totalDeposits - $totalWithdrawals) >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1">
                        {{ ($totalDeposits - $totalWithdrawals) >= 0 ? '+' : '' }}${{ number_format($totalDeposits - $totalWithdrawals, 2) }}
                    </p>
                </div>
            </div>

            <!-- Period Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Transactions</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Deposits</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Withdrawals</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Net Flow</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $record)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $record->period }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->count }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-emerald-600">${{ number_format($record->deposits, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-600">${{ number_format($record->withdrawals, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold {{ $record->net >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $record->net >= 0 ? '+' : '' }}${{ number_format($record->net, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">No transaction data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 font-semibold">
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">Total</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $records->sum('count') }}</td>
                            <td class="px-6 py-4 text-sm text-emerald-600">${{ number_format($totalDeposits, 2) }}</td>
                            <td class="px-6 py-4 text-sm text-red-600">${{ number_format($totalWithdrawals, 2) }}</td>
                            <td class="px-6 py-4 text-sm {{ ($totalDeposits - $totalWithdrawals) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ ($totalDeposits - $totalWithdrawals) >= 0 ? '+' : '' }}${{ number_format($totalDeposits - $totalWithdrawals, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                <form method="GET" action="{{ route('reports.transactions') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Type</label>
                        <select name="type" class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                            <option value="">All</option>
                            <option value="deposit" {{ request('type') === 'deposit' ? 'selected' : '' }}>Deposits</option>
                            <option value="withdrawal" {{ request('type') === 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-emerald-500 text-white text-sm font-medium hover:bg-emerald-600 transition-all">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Transactions</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $records->count() }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Deposits</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">${{ number_format($totalDeposits, 2) }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Withdrawals</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">${{ number_format($totalWithdrawals, 2) }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Account</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $transaction)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->transaction_date->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $transaction->account->customer->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->account->account_number }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $transaction->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No transactions found matching your criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
