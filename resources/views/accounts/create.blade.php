<x-app-layout>
    <x-slot name="title">New Account</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="relative" data-aos="fade-up">
            <div class="absolute -inset-1 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <i class="fas fa-plus-circle text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Create New Account</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Open a new bank account for a customer</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('accounts.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="cust_id" :value="__('Customer')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="cust_id" name="cust_id" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="">Select a customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('cust_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="account_type" :value="__('Account Type')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="account_type" name="account_type" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="savings" {{ old('account_type') === 'savings' ? 'selected' : '' }}>Savings Account</option>
                            <option value="checking" {{ old('account_type') === 'checking' ? 'selected' : '' }}>Checking Account</option>
                            <option value="current" {{ old('account_type') === 'current' ? 'selected' : '' }}>Current Account</option>
                        </select>
                        <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="balance" :value="__('Initial Balance')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-medium">$</span>
                            <x-text-input id="balance" class="block w-full pl-8 pr-4 py-2.5 rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" type="number" name="balance" :value="old('balance', '0')" step="0.01" min="0" required />
                        </div>
                        <x-input-error :messages="$errors->get('balance')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        <a href="{{ route('accounts.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-medium hover:from-blue-600 hover:to-blue-700 transition-all shadow-lg shadow-blue-500/20">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-plus-circle"></i>
                                Create Account
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
