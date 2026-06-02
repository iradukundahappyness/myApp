<x-app-layout>
    <x-slot name="title">Customer Profile</x-slot>

    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm" data-aos="fade-up">
            <div class="bg-gradient-to-r from-[#0f1a3e] to-[#1a2a5e] p-8">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-400 to-blue-500 flex items-center justify-center text-white text-2xl font-bold shadow-xl">
                        {{ substr($customer->name, 0, 2) }}
                    </div>
                    <div class="text-white">
                        <h2 class="text-2xl font-bold">{{ $customer->name }}</h2>
                        <div class="flex items-center gap-4 mt-2 text-white/70 text-sm">
                            <span class="flex items-center gap-1"><i class="fas fa-envelope"></i> {{ $customer->email }}</span>
                            <span class="flex items-center gap-1"><i class="fas fa-phone"></i> {{ $customer->phone }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-6">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">National ID</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $customer->national_id }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Address</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $customer->address }}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Total Accounts</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $customer->accounts->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Accounts -->
        <div class="flex items-center justify-between" data-aos="fade-up">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Bank Accounts</h3>
            <a href="{{ route('accounts.create') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">+ Add Account</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($customer->accounts as $account)
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm" data-aos="fade-up">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <i class="fas fa-wallet text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $account->account_number }}</p>
                                <p class="text-xs text-gray-400">{{ ucfirst($account->account_type) }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $account->status === 'active' ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400' : 'bg-gray-50 dark:bg-gray-700 text-gray-500' }}">
                            {{ ucfirst($account->status) }}
                        </span>
                    </div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">${{ number_format($account->balance, 2) }}</p>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-400 dark:text-gray-500">
                    <i class="fas fa-wallet text-4xl mb-3"></i>
                    <p class="text-sm">No accounts for this customer</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
