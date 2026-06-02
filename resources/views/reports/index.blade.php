<x-app-layout>
    <x-slot name="title">Reports</x-slot>

    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Reports</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Generate, view, and export reports</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Customers Report -->
            <div class="relative group" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20 mb-4">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Customer Report</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">View and export customer data</p>
                    <div class="flex flex-wrap items-center gap-2 mt-6">
                        <a href="{{ route('reports.customers') }}" class="flex-1 px-4 py-2.5 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 text-sm font-medium hover:bg-blue-100 dark:hover:bg-blue-900/40 transition-all text-center">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a href="{{ route('reports.customers.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('reports.customers', ['period' => 'daily']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50/50 dark:bg-blue-900/10 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all">
                            <i class="fas fa-calendar-day mr-1"></i> Daily
                        </a>
                        <a href="{{ route('reports.customers', ['period' => 'monthly']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50/50 dark:bg-blue-900/10 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all">
                            <i class="fas fa-calendar-alt mr-1"></i> Monthly
                        </a>
                    </div>
                </div>
            </div>

            <!-- Accounts Report -->
            <div class="relative group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/20 mb-4">
                        <i class="fas fa-wallet text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Account Report</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">View and export account data</p>
                    <div class="flex flex-wrap items-center gap-2 mt-6">
                        <a href="{{ route('reports.accounts') }}" class="flex-1 px-4 py-2.5 rounded-xl bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 text-sm font-medium hover:bg-purple-100 dark:hover:bg-purple-900/40 transition-all text-center">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a href="{{ route('reports.accounts.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('reports.accounts', ['period' => 'daily']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-purple-50/50 dark:bg-purple-900/10 text-purple-600 dark:text-purple-400 hover:bg-purple-100 dark:hover:bg-purple-900/30 transition-all">
                            <i class="fas fa-calendar-day mr-1"></i> Daily
                        </a>
                        <a href="{{ route('reports.accounts', ['period' => 'monthly']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-purple-50/50 dark:bg-purple-900/10 text-purple-600 dark:text-purple-400 hover:bg-purple-100 dark:hover:bg-purple-900/30 transition-all">
                            <i class="fas fa-calendar-alt mr-1"></i> Monthly
                        </a>
                    </div>
                </div>
            </div>

            <!-- Transactions Report -->
            <div class="relative group" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-300"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20 mb-4">
                        <i class="fas fa-arrow-right-arrow-left text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Transaction Report</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">View and export transaction data</p>
                    <div class="flex flex-wrap items-center gap-2 mt-6">
                        <a href="{{ route('reports.transactions') }}" class="flex-1 px-4 py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-sm font-medium hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition-all text-center">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a href="{{ route('reports.transactions.pdf') }}" class="px-4 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('reports.transactions', ['period' => 'daily']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-emerald-50/50 dark:bg-emerald-900/10 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/30 transition-all">
                            <i class="fas fa-calendar-day mr-1"></i> Daily
                        </a>
                        <a href="{{ route('reports.transactions', ['period' => 'monthly']) }}" class="text-xs px-3 py-1.5 rounded-lg bg-emerald-50/50 dark:bg-emerald-900/10 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/30 transition-all">
                            <i class="fas fa-calendar-alt mr-1"></i> Monthly
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
