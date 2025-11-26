<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Customer' }} - ZA-POS</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/ZA-POS.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .gradient-pink {
            background: linear-gradient(135deg, #AC1754 0%, #E53888 50%, #F37199 100%);
        }

        .gradient-pink-light {
            background: linear-gradient(135deg, #E53888 0%, #F37199 50%, #F7A8C4 100%);
        }

        .gradient-dark {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        }
    </style>
</head>

<body class="bg-gray-50" style="font-family: 'Poppins', sans-serif;">
    <!-- Top Navigation -->
    <nav class="gradient-dark shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/ZA-POS.png') }}" alt="ZA-POS" class="h-8 w-auto rounded-lg">
                    <span class="ml-2 text-xl font-bold text-white" style="font-family: 'Poppins', sans-serif;">ZA-POS</span>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.dashboard') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/10' }}">
                        <i class="bi bi-house-door-fill mr-2"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('customer.products') }}" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.products*') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/10' }}">
                        <i class="bi bi-shop mr-2"></i>
                        Produk
                    </a>
                    <a href="{{ route('customer.orders') }}" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.order*') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/10' }}">
                        <i class="bi bi-bag-check-fill mr-2"></i>
                        Pesanan Saya
                    </a>
                    <a href="{{ route('customer.cart') }}" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('customer.cart*') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/10' }}">
                        <i class="bi bi-cart-fill mr-2"></i>
                        Keranjang
                        @php
                        $cartCount = count(session()->get('cart', []));
                        @endphp
                        @if($cartCount > 0)
                        <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-bold text-white" style="background: #E53888;">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <!-- User Menu -->
                    <div class="relative group">
                        <button class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition">
                            <i class="bi bi-person-circle mr-2"></i>
                            {{ auth()->user()->name }}
                            <i class="bi bi-chevron-down ml-2 text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <div class="py-2">
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                                    <i class="bi bi-person-fill mr-2" style="color: #E53888;"></i>
                                    Profil Saya
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                                    <i class="bi bi-gear-fill mr-2" style="color: #AC1754;"></i>
                                    Pengaturan
                                </a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                        <i class="bi bi-box-arrow-right mr-2"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-300 hover:text-white">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-gray-800 border-t border-gray-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('customer.dashboard') ? 'text-white bg-gray-700' : 'text-gray-300 hover:text-white hover:bg-gray-700' }}">
                    <i class="bi bi-house-door-fill mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('customer.products') }}" class="flex items-center px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('customer.products*') ? 'text-white bg-gray-700' : 'text-gray-300 hover:text-white hover:bg-gray-700' }}">
                    <i class="bi bi-shop mr-3"></i>
                    Produk
                </a>
                <a href="{{ route('customer.orders') }}" class="flex items-center px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('customer.order*') ? 'text-white bg-gray-700' : 'text-gray-300 hover:text-white hover:bg-gray-700' }}">
                    <i class="bi bi-bag-check-fill mr-3"></i>
                    Pesanan Saya
                </a>
                <a href="{{ route('customer.cart') }}" class="flex items-center px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('customer.cart*') ? 'text-white bg-gray-700' : 'text-gray-300 hover:text-white hover:bg-gray-700' }}">
                    <i class="bi bi-cart-fill mr-3"></i>
                    Keranjang
                    @if($cartCount > 0)
                    <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-bold text-white" style="background: #E53888;">{{ $cartCount }}</span>
                    @endif
                </a>
                <hr class="my-2 border-gray-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 rounded-lg text-base font-medium text-red-400 hover:text-red-300 hover:bg-gray-700">
                        <i class="bi bi-box-arrow-right mr-3"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Messages -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="bi bi-check-circle-fill text-green-500 text-xl mr-3"></i>
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="bi bi-exclamation-circle-fill text-red-500 text-xl mr-3"></i>
                <p class="text-red-800 font-medium">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="gradient-dark mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} ZA-POS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>

</html>