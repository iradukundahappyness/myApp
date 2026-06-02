<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BankPro') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-[#0f1a3e] to-[#1a2a5e] dark:from-gray-900 dark:to-gray-800 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out" id="sidebar">
            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                        <i class="fas fa-building-columns text-white text-sm"></i>
                    </div>
                    <span class="text-lg font-bold text-white">BankPro</span>
                </a>
                <button class="lg:hidden text-white/60 hover:text-white" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="px-3 text-xs font-semibold text-white/40 uppercase tracking-wider">Main Menu</p>

                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </x-nav-link>

                <p class="px-3 mt-6 text-xs font-semibold text-white/40 uppercase tracking-wider">Management</p>

                <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span>Customers</span>
                </x-nav-link>

                <x-nav-link :href="route('accounts.index')" :active="request()->routeIs('accounts.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-wallet w-5 text-center"></i>
                    <span>Accounts</span>
                </x-nav-link>

                <p class="px-3 mt-6 text-xs font-semibold text-white/40 uppercase tracking-wider">Transactions</p>

                <x-nav-link :href="route('deposits.create')" :active="request()->routeIs('deposits.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-arrow-down w-5 text-center text-emerald-400"></i>
                    <span>Deposit</span>
                </x-nav-link>

                <x-nav-link :href="route('withdrawals.create')" :active="request()->routeIs('withdrawals.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-arrow-up w-5 text-center text-amber-400"></i>
                    <span>Withdrawal</span>
                </x-nav-link>

                <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-list w-5 text-center"></i>
                    <span>Transactions</span>
                </x-nav-link>

                <p class="px-3 mt-6 text-xs font-semibold text-white/40 uppercase tracking-wider">Reports</p>

                <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-print w-5 text-center"></i>
                    <span>Reports</span>
                </x-nav-link>

                <div class="pt-4 mt-4 border-t border-white/10">
                    <div class="flex items-center gap-3 px-3 py-2.5">
                        <div class="relative">
                            @if(Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover ring-2 ring-white/10">
                            @else
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-blue-500 flex items-center justify-center text-white text-xs font-bold ring-2 ring-white/10">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-[#0f1a3e] {{ Auth::user()->isActive() ? 'bg-emerald-400' : 'bg-gray-400' }}"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ Auth::user()->isActive() ? 'bg-emerald-400' : 'bg-gray-400' }}"></span>
                                <span class="text-xs {{ Auth::user()->isActive() ? 'text-emerald-400' : 'text-white/50' }}">{{ Auth::user()->isActive() ? 'Active' : 'Offline' }}</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg text-white/40 hover:text-white hover:bg-white/5 transition-all" title="Logout">
                                <i class="fas fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Sidebar overlay -->
        <div class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" id="sidebar-overlay" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full'); this.classList.toggle('hidden')"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col lg:ml-64">
            <!-- Top bar -->
            <header class="sticky top-0 z-10 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                    <div class="flex items-center gap-4">
                        <button class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full'); document.getElementById('sidebar-overlay').classList.toggle('hidden')">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white">@yield('title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Dark mode toggle -->
                        <button onclick="document.documentElement.classList.toggle('dark')" class="p-2 rounded-xl text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="fas fa-sun hidden dark:inline"></i>
                        </button>
                        <!-- Profile -->
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 p-2 rounded-xl text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                            <i class="fas fa-user-cog"></i>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 flex items-center gap-3" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <i class="fas fa-circle-check text-emerald-500"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                        <button @click="show = false" class="ml-auto text-emerald-500 hover:text-emerald-700">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 flex items-center gap-3" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <i class="fas fa-circle-exclamation text-red-500"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                        <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700">&times;</button>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        // Initialize AOS
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 600,
                    once: true,
                    offset: 50,
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
