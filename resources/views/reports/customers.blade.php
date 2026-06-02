<x-app-layout>
    <x-slot name="title">Customer Report</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Customer Report</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @if ($period === 'daily')
                        Customers registered per day (last 31 days)
                    @elseif ($period === 'monthly')
                        Customers registered per month (last 24 months)
                    @else
                        Total: {{ $records->count() }} customers
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
                @if ($period === 'daily')
                    <a href="{{ route('reports.customers.daily.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @elseif ($period === 'monthly')
                    <a href="{{ route('reports.customers.monthly.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @else
                    <a href="{{ route('reports.customers.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-500/20">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                @endif
            </div>
        </div>

        <!-- Period Switcher -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-1.5 border border-gray-100 dark:border-gray-700 shadow-sm inline-flex">
            <a href="{{ route('reports.customers') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'all' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-list mr-1.5"></i> All
            </a>
            <a href="{{ route('reports.customers', ['period' => 'daily']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'daily' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="fas fa-calendar-day mr-1.5"></i> Daily
            </a>
            <a href="{{ route('reports.customers', ['period' => 'monthly']) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $period === 'monthly' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700' }}">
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
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total Customers</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ $records->sum('total') }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Average Per {{ $period === 'daily' ? 'Day' : 'Month' }}</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $records->count() > 0 ? number_format($records->sum('total') / $records->count(), 1) : 0 }}</p>
                </div>
            </div>

            <!-- Period Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ $period === 'daily' ? 'Date' : 'Month' }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">New Customers</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">% of Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $record)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $record->period }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->total }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ number_format(($record->total / max($records->sum('total'), 1)) * 100, 1) }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-400 text-sm">No customer data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- All Customers Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">#</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Phone</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">National ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Accounts</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($records as $i => $customer)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $customer->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->phone }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->national_id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->accounts_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $customer->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
