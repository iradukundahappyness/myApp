<x-app-layout>
    <x-slot name="title">Deposit</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="relative" data-aos="fade-up">
            <div class="absolute -inset-1 bg-gradient-to-r from-emerald-500/20 to-teal-500/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <i class="fas fa-arrow-down text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Make a Deposit</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Deposit funds into a customer account</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('deposits.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="account_id" :value="__('Select Account')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <select id="account_id" name="account_id" required class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                            <option value="">Choose an account...</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->account_id }}" data-balance="{{ $account->balance }}" {{ old('account_id') == $account->account_id ? 'selected' : '' }}>
                                    {{ $account->customer->name }} - {{ $account->account_number }} ({{ ucfirst($account->account_type) }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('account_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="amount" :value="__('Deposit Amount')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-lg">$</span>
                            <input id="amount" type="number" name="amount" step="0.01" min="0.01" required
                                   class="block w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white text-2xl font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"
                                   placeholder="0.00" value="{{ old('amount') }}">
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description (Optional)')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <textarea id="description" name="description" rows="2" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" placeholder="Reason for deposit...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold hover:from-emerald-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all shadow-lg shadow-emerald-500/20 transform hover:scale-[1.01] active:scale-[0.99]">
                        <span class="flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            Complete Deposit
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
