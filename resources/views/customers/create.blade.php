<x-app-layout>
    <x-slot name="title">Add Customer</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="relative" data-aos="fade-up">
            <div class="absolute -inset-1 bg-gradient-to-r from-emerald-500/20 to-blue-500/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Add New Customer</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Enter customer information below</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('customers.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="name" :value="old('name')" required placeholder="John Doe" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="email" name="email" :value="old('email')" required placeholder="john@example.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="phone" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="phone" :value="old('phone')" required placeholder="+250 788 000 000" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="national_id" :value="__('National ID')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="national_id" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="national_id" :value="old('national_id')" required placeholder="1-23456-78901-23" />
                            <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="address" :value="__('Address')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="address" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="address" :value="old('address')" required placeholder="Kigali, Rwanda" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        <a href="{{ route('customers.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white text-sm font-medium hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-500/20">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Save Customer
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
