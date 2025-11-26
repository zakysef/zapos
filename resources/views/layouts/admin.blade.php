<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - ZA-POS</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Pink Theme */
        .bg-primary {
            background-color: #D63484;
        }

        .bg-primary-light {
            background-color: #FF9BD2;
        }

        .bg-primary-dark {
            background-color: #A02667;
        }

        .text-primary {
            color: #D63484;
        }

        .border-primary {
            border-color: #D63484;
        }

        .hover-primary:hover {
            background-color: #D63484;
            color: white;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, #1a1a1a 0%, #2d2d2d 100%);
            box-shadow: 2px 0 10px rgba(214, 52, 132, 0.1);
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background: linear-gradient(90deg, #D63484 0%, #FF9BD2 100%);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #D63484 0%, #FF9BD2 100%);
            border-left: 4px solid #FF9BD2;
        }

        /* Cards */
        .stat-card {
            background: linear-gradient(135deg, #D63484 0%, #FF9BD2 100%);
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(214, 52, 132, 0.2);
        }

        .stat-card-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .stat-card-warning:hover {
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }

        .card-custom {
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            box-shadow: 0 4px 20px rgba(214, 52, 132, 0.15);
            transform: translateY(-2px);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #D63484 0%, #FF9BD2 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(214, 52, 132, 0.4);
        }

        .gradient-pink {
            background: linear-gradient(135deg, #D63484 0%, #FF9BD2 100%);
        }

        .gradient-pink:hover {
            opacity: 0.9;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Animation */
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar w-64 fixed left-0 top-0 h-screen overflow-y-auto z-50">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/ZA-POS-removebg-preview.png') }}" alt="ZA-POS" class="h-12 w-auto">
                    <div>
                        <h1 class="text-xl font-bold text-white">ZA-POS</h1>
                        <p class="text-xs text-gray-400">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Pending Orders - Highlighted -->
                @php
                $pendingCount = \App\Models\Transaction::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('admin.pending-orders') }}" class="sidebar-link {{ request()->routeIs('admin.pending-orders') ? 'active' : '' }} flex items-center justify-between px-4 py-3 rounded-lg text-gray-300 {{ $pendingCount > 0 ? 'bg-yellow-900 bg-opacity-20 border-l-4 border-yellow-500' : '' }}">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-bell w-5 {{ $pendingCount > 0 ? 'animate-pulse text-yellow-400' : '' }}"></i>
                        <span>Konfirmasi Pesanan</span>
                    </div>
                    @if($pendingCount > 0)
                    <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">
                        {{ $pendingCount }}
                    </span>
                    @endif
                </a>

                <div class="pt-4 pb-2 px-4">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Manajemen</p>
                </div>

                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-box w-5"></i>
                    <span>Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-tags w-5"></i>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('admin.promotions.index') }}" class="sidebar-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-percent w-5"></i>
                    <span>Promosi & Diskon</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-users w-5"></i>
                    <span>User Management</span>
                </a>

                <div class="pt-4 pb-2 px-4">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Laporan</p>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Laporan Penjualan</span>
                </a>

                <div class="pt-4 pb-2 px-4">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Pengaturan</p>
                </div>

                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-cog w-5"></i>
                    <span>Pengaturan Sistem</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 overflow-y-auto">
            <!-- Top Navbar -->
            <header class="top-navbar sticky top-0 z-40">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-600">@yield('page-description', 'Welcome back!')</p>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Notifications - Link to Pending Orders -->
                        @php
                        $pendingOrdersCount = \App\Models\Transaction::where('status', 'pending')->count();
                        @endphp
                        <a href="{{ route('admin.pending-orders') }}" class="relative text-gray-600 hover:text-yellow-600 transition-all duration-200 group" title="Konfirmasi Pesanan">
                            <i class="fas fa-bell text-2xl {{ $pendingOrdersCount > 0 ? 'animate-pulse text-yellow-500' : '' }} group-hover:scale-110 transition-transform"></i>
                            @if($pendingOrdersCount > 0)
                            <span class="absolute -top-2 -right-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center animate-bounce shadow-lg">
                                {{ $pendingOrdersCount }}
                            </span>
                            @endif
                        </a>

                        <!-- User Profile -->
                        <div class="flex items-center space-x-3">
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-600">Administrator</p>
                            </div>
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </div>

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg font-semibold transition flex items-center space-x-2">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>