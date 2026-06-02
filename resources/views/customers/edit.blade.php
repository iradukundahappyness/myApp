<x-app-layout>
    <x-slot name="title">Edit Customer</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="relative" data-aos="fade-up">
            <div class="absolute -inset-1 bg-gradient-to-r from-amber-500/20 to-orange-500/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                        <i class="fas fa-user-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Edit Customer</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Update customer information</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-5">
                    @csrf @method('PATCH')

                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="name" :value="old('name', $customer->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="email" name="email" :value="old('email', $customer->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="phone" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="phone" :value="old('phone', $customer->phone)" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="national_id" :value="__('National ID')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="national_id" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="national_id" :value="old('national_id', $customer->national_id)" required />
                            <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="address" :value="__('Address')" class="text-sm font-medium text-gray-700 dark:text-gray-300" />
                            <x-text-input id="address" class="block mt-1 w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" type="text" name="address" :value="old('address', $customer->address)" required />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        <a href="{{ route('customers.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-white text-sm font-medium hover:from-amber-600 hover:to-amber-700 transition-all shadow-lg shadow-amber-500/20">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Customer
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
