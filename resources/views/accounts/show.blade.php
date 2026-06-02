<x-app-layout>
    <x-slot name="title">Account Details</x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm" data-aos="fade-up">
            <div class="bg-gradient-to-r from-[#0f1a3e] to-[#1a2a5e] p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                            <i class="fas fa-wallet text-white text-2xl"></i>
                        </div>
                        <div class="text-white">
                            <p class="text-sm text-white/60">{{ $account->account_number }}</p>
                            <h2 class="text-2xl font-bold mt-1">{{ ucfirst($account->account_type) }} Account</h2>
                            <p class="text-white/70 text-sm mt-1">
                                <i class="fas fa-user mr-1"></i>
                                <a href="{{ route('customers.show', $account->customer) }}" class="hover:text-white hover:underline">{{ $account->customer->name }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="text-right text-white">
                        <p class="text-sm text-white/60">Current Balance</p>
                        <p class="text-3xl font-bold mt-1">${{ number_format($account->balance, 2) }}</p>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium mt-2 {{ $account->status === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-gray-500/20 text-gray-300' }}">
                            {{ ucfirst($account->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm" data-aos="fade-up">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Transaction History</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($account->transactions as $transaction)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->transaction_date->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $transaction->type === 'deposit' ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                    <i class="fas fa-inbox text-2xl mb-2"></i>
                                    <p class="text-sm">No transactions yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
