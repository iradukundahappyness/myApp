<x-app-layout>
    <x-slot name="title">Account Report</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Account Report</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @if ($period === 'daily')
                        Accounts opened per day (last 31 days)
                    @elseif ($period === 'monthly')
                        Accounts opened per month (last 24 months)
                    @else
                        Total Balance: <span class="font-semibold text-emerald-600">${{ number_format($totalBalance, 2) }}</span>
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
                @if ($period === 'daily')
                    <a href="{{ route('reports.accounts.daily.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @elseif ($period === 'monthly')
                    <a href="{{ route('reports.accounts.monthly.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @else
                    <a href="{{ route('reports.accounts.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @endif
            </div>
        </div>

        <!-- Period Switcher -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-1.5 border border-gray-100 dark:border-gray-700 shadow-sm inline-flex">
            <a href="{{ route('reports.accounts') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'all' ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-list mr-1.5"></i> All
            </a>
            <a href="{{ route('reports.accounts', ['period' => 'daily']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'daily' ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-calendar-day mr-1.5"></i> Daily
            </a>
            <a href="{{ route('reports.accounts', ['period' => 'monthly']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'monthly' ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-calendar-alt mr-1.5"></i> Monthly
            </a>
        </div>

        @if ($period === 'daily' || $period === 'monthly')
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">{{ $period === 'daily' ? 'Days' : 'Months' }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $records->count() }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">New Accounts</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1">{{ $records->sum('total') }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Balance Added</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">${{ number_format($records->sum('total_balance'), 2) }}</p>
                </div>
            </div>

            <!-- Period Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">New Accounts</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Total Balance</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Avg Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $record)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $record->period }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->total }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-emerald-600">${{ number_format($record->total_balance, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">${{ $record->total > 0 ? number_format($record->total_balance / $record->total, 2) : '0.00' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 text-sm">No account data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- All Accounts Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">#</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Account</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Balance</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Opened</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $i => $account)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $account->account_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $account->customer->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ ucfirst($account->account_type) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">${{ number_format($account->balance, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $account->status === 'active' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-gray-50 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                                        {{ ucfirst($account->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $account->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">No accounts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
