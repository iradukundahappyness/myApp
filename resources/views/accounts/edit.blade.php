<x-app-layout>
    <x-slot name="title">Edit Account</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="relative" data-aos="fade-up">
            <div class="absolute -inset-1 bg-gradient-to-r from-amber-500/20 to-orange-500/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Edit Account</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $account->account_number }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('accounts.update', $account) }}" class="space-y-5">
                    @csrf @method('PATCH')

                    <div>
                        <x-input-label for="cust_id" :value="__('Customer')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="cust_id" name="cust_id" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            @foreach($customers as $customer)
                                <option value="{{ $customer->cust_id }}" {{ old('cust_id', $account->cust_id) == $customer->cust_id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('cust_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="account_type" :value="__('Account Type')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="account_type" name="account_type" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="savings" {{ old('account_type', $account->account_type) === 'savings' ? 'selected' : '' }}>Savings</option>
                            <option value="checking" {{ old('account_type', $account->account_type) === 'checking' ? 'selected' : '' }}>Checking</option>
                            <option value="current" {{ old('account_type', $account->account_type) === 'current' ? 'selected' : '' }}>Current</option>
                        </select>
                        <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="status" name="status" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="active" {{ old('status', $account->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $account->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="frozen" {{ old('status', $account->status) === 'frozen' ? 'selected' : '' }}>Frozen</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        <a href="{{ route('accounts.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-white text-sm font-medium hover:from-amber-600 hover:to-amber-700 transition-all shadow-lg shadow-amber-500/20">
                            <span class="flex items-center gap-2"><i class="fas fa-save"></i> Update Account</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
