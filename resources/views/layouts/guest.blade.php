<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BankPro') }} - {{ $title ?? '' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Left side - Branding -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-[#0f1a3e] via-[#1a2a5e] to-[#0d1f3c]">
            <!-- Animated background patterns -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-blue-500/10 blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-gradient-to-r from-blue-400/5 to-emerald-400/5 blur-3xl"></div>
            </div>

            <!-- Grid pattern overlay -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>

            <div class="relative z-10 flex flex-col justify-between p-16 w-full">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <i class="fas fa-building-columns text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold text-white">BankPro</span>
                </div>

                <!-- Content -->
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/10">
                        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                        <span class="text-sm text-white/80">Secure Banking Platform</span>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
                        Modern Banking<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 to-blue-300">Made Simple</span>
                    </h1>
                    <p class="text-lg text-white/60 max-w-md">
                        Manage your bank operations with powerful tools, real-time insights, and a beautiful interface designed for efficiency.
                    </p>
                    <div class="flex flex-wrap gap-6 pt-4">
                        <div class="flex items-center gap-2 text-white/80">
                            <i class="fas fa-shield-halved text-emerald-400"></i>
                            <span class="text-sm">Secure</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/80">
                            <i class="fas fa-bolt text-emerald-400"></i>
                            <span class="text-sm">Fast</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/80">
                            <i class="fas fa-chart-line text-emerald-400"></i>
                            <span class="text-sm">Reliable</span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-white/40 text-sm">
                    &copy; {{ date('Y') }} BankPro. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right side - Auth Form -->
        <div class="flex-1 flex items-center justify-center p-4 sm:p-8 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
            <div class="w-full max-w-md">
                <!-- Mobile logo -->
                <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg">
                        <i class="fas fa-building-columns text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900 dark:text-white">BankPro</span>
                </div>

                <!-- Glassmorphism card -->
                <div class="relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-emerald-500/20 to-blue-500/20 rounded-2xl blur-xl"></div>
                    <div class="relative bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-2xl shadow-gray-900/10 border border-white/20 dark:border-gray-700/30 p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
