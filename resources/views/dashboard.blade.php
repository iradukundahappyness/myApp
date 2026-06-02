<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="relative group" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-violet-500 to-purple-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="relative">
                            @if($user->profile_photo_url)
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-xl object-cover shadow-lg">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-400 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/20">
                                    <span class="text-white text-lg font-bold">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                </div>
                            @endif
                            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-gray-800 {{ $user->isActive() ? 'bg-emerald-400' : 'bg-gray-400' }}"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-gray-900 dark:text-white font-semibold truncate">{{ $user->name }}</h3>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-2 h-2 rounded-full {{ $user->isActive() ? 'bg-emerald-400' : 'bg-gray-400' }}"></span>
                                <span class="text-xs {{ $user->isActive() ? 'text-emerald-500' : 'text-gray-400' }}">{{ $user->isActive() ? 'Active Now' : 'Offline' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-900/20 px-3 py-1 rounded-full capitalize">{{ $user->role ?? 'User' }}</span>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-medium text-violet-600 hover:text-violet-500 dark:text-violet-400 transition-colors">
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                            <i class="fas fa-wallet text-white text-lg"></i>
                        </div>
                        <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20 px-3 py-1 rounded-full">Active</span>
                    </div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Accounts</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($totalAccounts) }}</p>
                </div>
            </div>

            <div class="relative group" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                            <i class="fas fa-arrow-down text-white text-lg"></i>
                        </div>
                        <span class="text-xs font-medium text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 px-3 py-1 rounded-full">Total</span>
                    </div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Deposits</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 truncate">{{ $depositAbbr }}</p>
                </div>
            </div>

            <div class="relative group" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center shadow-lg shadow-red-500/20">
                            <i class="fas fa-arrow-up text-white text-lg"></i>
                        </div>
                        <span class="text-xs font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 px-3 py-1 rounded-full">Total</span>
                    </div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Withdrawals</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 truncate">{{ $withdrawalAbbr }}</p>
                </div>
            </div>
        </div>

        <!-- Charts & Recent Transactions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm" data-aos="fade-up">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Transaction Overview</h3>
                <canvas id="transactionChart" height="200"></canvas>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm" data-aos="fade-up">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Transactions</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 transition-colors">View All</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentTransactions as $transaction)
                        <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $transaction->type === 'deposit' ? 'bg-emerald-100 dark:bg-emerald-900/20' : 'bg-red-100 dark:bg-red-900/20' }}">
                                    <i class="fas {{ $transaction->type === 'deposit' ? 'fa-arrow-down text-emerald-600 dark:text-emerald-400' : 'fa-arrow-up text-red-600 dark:text-red-400' }}"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $transaction->account->customer->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $transaction->description }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $transaction->transaction_date->format('M d, H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-400 dark:text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-3"></i>
                            <p class="text-sm">No transactions yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deposits = @json($monthlyDeposits);
            const withdrawals = @json($monthlyWithdrawals);

            if (document.getElementById('transactionChart')) {
                new Chart(document.getElementById('transactionChart'), {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [
                            {
                                label: 'Deposits',
                                data: deposits,
                                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                borderColor: 'rgb(16, 185, 129)',
                                borderWidth: 1,
                                borderRadius: 6,
                            },
                            {
                                label: 'Withdrawals',
                                data: withdrawals,
                                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                borderColor: 'rgb(239, 68, 68)',
                                borderWidth: 1,
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    padding: 16,
                                    font: { size: 12 }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
