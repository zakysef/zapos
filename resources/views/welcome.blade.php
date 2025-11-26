<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZA-POS - Sistem Point of Sale Modern & Terintegrasi</title>
    <meta name="description" content="Solusi Point of Sale terbaik untuk bisnis retail Anda. Kelola transaksi, inventori, dan laporan dengan mudah.">

    <!-- Favicon with rounded background -->
    <link rel="icon" type="image/png" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ZA-POS-remove-bg-preview.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Pink Gradient Theme - New Colors */
        .gradient-dark {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        }

        .gradient-pink {
            background: linear-gradient(135deg, #AC1754 0%, #E53888 50%, #F37199 100%);
        }

        .gradient-pink-light {
            background: linear-gradient(135deg, #E53888 0%, #F37199 50%, #F7A8C4 100%);
        }

        .text-primary {
            color: #AC1754;
        }

        .text-primary-light {
            color: #E53888;
        }

        .text-primary-lighter {
            color: #F37199;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Navbar sticky */
        .navbar-sticky {
            backdrop-filter: blur(10px);
            background-color: rgba(26, 26, 26, 0.95);
        }

        /* Card hover effects */
        .login-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }

        .login-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(172, 23, 84, 0.3);
            border-color: #E53888;
        }

        /* Feature card animation */
        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        /* Feature card animations */
        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(214, 52, 132, 0.2);
        }
    </style>
</head>

<body class="antialiased bg-white">
    <!-- Navbar -->
    <nav class="fixed w-full top-0 z-50 navbar-sticky border-b border-gray-800">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/ZA-POS-removebg-preview.png') }}" alt="ZA-POS" class="h-12 w-auto">
                    <span class="text-2xl font-bold text-white">ZA-POS</span>
                </div>

                <!-- Navigation -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="text-gray-300 hover:text-white transition">Beranda</a>
                    <a href="#features" class="text-gray-300 hover:text-white transition">Fitur</a>
                    <a href="#benefits" class="text-gray-300 hover:text-white transition">Keunggulan</a>
                    <a href="#login" class="px-6 py-2 rounded-lg font-semibold text-white transition hover:opacity-90 gradient-pink">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="gradient-dark min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
        <!-- Decorative Blurs -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-40 -left-20 w-72 h-72 rounded-full blur-3xl" style="background: #F7A8C4;"></div>
            <div class="absolute bottom-40 -right-20 w-72 h-72 rounded-full blur-3xl" style="background: #E53888;"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white">
                    <div class="inline-flex items-center px-4 py-2 rounded-full mb-6" style="background: rgba(227,56,136,0.1); border: 1px solid #E53888;">
                        <i class="bi bi-rocket-takeoff-fill mr-2" style="color: #F37199;"></i>
                        <span class="text-sm font-medium" style="font-family: 'Poppins', sans-serif;">Modern POS System</span>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight" style="font-family: 'Poppins', sans-serif;">
                        Kelola Bisnis Retail<br />dengan <span style="color: #F37199;">Lebih Mudah</span>
                    </h1>
                    <p class="text-xl text-gray-300 mb-8" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                        Tingkatkan efisiensi transaksi, kelola inventori dengan presisi, dan dapatkan insight bisnis melalui laporan real-time yang komprehensif.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#login" class="inline-flex items-center justify-center px-8 py-4 rounded-lg font-semibold text-white text-lg transition hover:opacity-90 shadow-xl gradient-pink" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-arrow-right-circle-fill mr-2"></i>
                            Mulai Sekarang
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-8 py-4 rounded-lg font-semibold text-white text-lg border-2 hover:bg-white/10 transition" style="border-color: #E53888; font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-info-circle-fill mr-2"></i>
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                <!-- Right Content - Illustration -->
                <div class="hidden md:block">
                    <div class="relative">
                        <!-- Main Card -->
                        <div class="bg-white/10 backdrop-blur-xl rounded-3xl p-8 border border-white/20 shadow-2xl">
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Card 1 -->
                                <div class="gradient-pink rounded-2xl p-6 text-white transform hover:scale-105 transition">
                                    <i class="bi bi-cart-check-fill text-4xl mb-3"></i>
                                    <h3 class="text-lg font-semibold mb-1" style="font-family: 'Poppins', sans-serif;">Transaksi Cepat</h3>
                                    <p class="text-sm opacity-90" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Proses dalam detik</p>
                                </div>
                                <!-- Card 2 -->
                                <div class="bg-white rounded-2xl p-6 transform hover:scale-105 transition" style="color: #AC1754;">
                                    <i class="bi bi-box-seam-fill text-4xl mb-3"></i>
                                    <h3 class="text-lg font-semibold mb-1" style="font-family: 'Poppins', sans-serif;">Kelola Stok</h3>
                                    <p class="text-sm opacity-90" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Real-time tracking</p>
                                </div>
                                <!-- Card 3 -->
                                <div class="bg-white rounded-2xl p-6 transform hover:scale-105 transition" style="color: #E53888;">
                                    <i class="bi bi-graph-up-arrow text-4xl mb-3"></i>
                                    <h3 class="text-lg font-semibold mb-1" style="font-family: 'Poppins', sans-serif;">Laporan Detail</h3>
                                    <p class="text-sm opacity-90" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Analisis mendalam</p>
                                </div>
                                <!-- Card 4 -->
                                <div class="gradient-pink-light rounded-2xl p-6 text-white transform hover:scale-105 transition">
                                    <i class="bi bi-people-fill text-4xl mb-3"></i>
                                    <h3 class="text-lg font-semibold mb-1" style="font-family: 'Poppins', sans-serif;">Multi User</h3>
                                    <p class="text-sm opacity-90" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Kelola tim mudah</p>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full opacity-50" style="background: #F37199; filter: blur(20px);"></div>
                        <div class="absolute -bottom-4 -left-4 w-24 h-24 rounded-full opacity-50" style="background: #E53888; filter: blur(20px);"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Fitur <span style="color: #AC1754;">Unggulan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Dilengkapi dengan berbagai fitur canggih untuk mendukung operasional bisnis Anda
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white rounded-2xl p-8 shadow-lg">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6 gradient-pink">
                        <i class="bi bi-cart-check-fill text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Transaksi Cepat</h3>
                    <p class="text-gray-600 mb-4">
                        Proses transaksi penjualan dengan cepat dan mudah. Dukungan barcode scanner dan berbagai metode pembayaran.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #AC1754;"></i>
                            Scan barcode produk
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #E53888;"></i>
                            Multi payment (Cash, Debit, QRIS)
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #F37199;"></i>
                            Cetak struk otomatis
                        </li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white rounded-2xl p-8 shadow-lg">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6 gradient-pink-light">
                        <i class="bi bi-box-seam-fill text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Manajemen Inventori</h3>
                    <p class="text-gray-600 mb-4">
                        Kelola stok produk dengan mudah. Monitor ketersediaan barang dan notifikasi stok menipis.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #AC1754;"></i>
                            Tracking stok real-time
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #E53888;"></i>
                            Notifikasi stok rendah
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #F37199;"></i>
                            Kategori produk
                        </li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white rounded-2xl p-8 shadow-lg">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6 gradient-pink">
                        <i class="bi bi-bar-chart-fill text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Laporan Lengkap</h3>
                    <p class="text-gray-600 mb-4">
                        Dapatkan insight bisnis melalui laporan penjualan, grafik, dan analisis data yang komprehensif.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #AC1754;"></i>
                            Laporan penjualan harian
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #E53888;"></i>
                            Grafik performa
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #F37199;"></i>
                            Export data Excel/PDF
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Mengapa Memilih <span style="color: #AC1754;">ZA-POS?</span>
                    </h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, #F37199 20%, #F7A8C4 100%);">
                                    <i class="bi bi-lightning-charge-fill text-white text-xl"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Cepat & Responsif</h3>
                                <p class="text-gray-600">Interface modern yang cepat dan mudah digunakan, bahkan untuk pengguna baru.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center gradient-pink">
                                    <i class="bi bi-shield-check text-white text-xl"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Aman & Terpercaya</h3>
                                <p class="text-gray-600">Sistem keamanan berlapis dengan enkripsi data dan role-based access control.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center gradient-pink-light">
                                    <i class="bi bi-phone text-white text-xl"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Responsive Design</h3>
                                <p class="text-gray-600">Dapat diakses dari berbagai perangkat, desktop, tablet, maupun smartphone.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Stats -->
                <div class="bg-gradient-to-br from-gray-50 to-pink-50 rounded-3xl p-10">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-5xl font-bold mb-2" style="color: #AC1754;">99%</div>
                            <p class="text-gray-600 font-medium">Uptime</p>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl font-bold mb-2" style="color: #E53888;">24/7</div>
                            <p class="text-gray-600 font-medium">Support</p>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl font-bold mb-2" style="color: #F37199;">100+</div>
                            <p class="text-gray-600 font-medium">Fitur</p>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl font-bold mb-2" style="color: #AC1754;">Fast</div>
                            <p class="text-gray-600 font-medium">Performance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section id="login" class="py-20" style="background: linear-gradient(180deg, #f9fafb 0%, #ffffff 100%);">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="text-gray-800">Pilih </span><span style="color: #AC1754;">Akses Login</span>
                </h2>
                <p class="text-xl text-gray-600">Silakan pilih role sesuai dengan akses Anda</p>
            </div>

            <!-- Login Cards - 3 Role POS System -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Administrator Card -->
                <div class="login-card gradient-dark rounded-3xl p-10 text-center shadow-xl">
                    <div class="w-20 h-20 rounded-full mx-auto mb-6 flex items-center justify-center gradient-pink">
                        <i class="bi bi-shield-lock-fill text-4xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Administrator</h3>
                    <p class="text-gray-300 mb-8 text-sm leading-relaxed">
                        Kelola seluruh sistem, CRUD produk & user, download laporan penjualan lengkap
                    </p>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="block w-full py-3 rounded-xl font-semibold text-white transition hover:opacity-90 gradient-pink">
                        Login
                    </a>
                </div>

                <!-- Kasir Card -->
                <div class="login-card gradient-dark rounded-3xl p-10 text-center shadow-xl">
                    <div class="w-20 h-20 rounded-full mx-auto mb-6 flex items-center justify-center gradient-pink-light">
                        <i class="bi bi-cash-coin text-4xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Kasir</h3>
                    <p class="text-gray-300 mb-8 text-sm leading-relaxed">
                        Proses transaksi customer, kelola penjualan, download laporan produk & penjualan
                    </p>
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="block w-full py-3 rounded-xl font-semibold text-white transition hover:opacity-90 gradient-pink-light">
                        Login
                    </a>
                </div>

                <!-- Customer Card -->
                <div class="login-card gradient-dark rounded-3xl p-10 text-center shadow-xl">
                    <div class="w-20 h-20 rounded-full mx-auto mb-6 flex items-center justify-center gradient-pink">
                        <i class="bi bi-person-circle text-4xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Customer</h3>
                    <p class="text-gray-300 mb-8 text-sm leading-relaxed">
                        Lihat produk, tambah keranjang, lakukan transaksi, cek riwayat pembelian
                    </p>
                    <a href="{{ route('login', ['role' => 'customer']) }}" class="block w-full py-3 rounded-xl font-semibold text-white transition hover:opacity-90 gradient-pink">
                        Login
                    </a>
                    <a href="{{ route('register', ['role' => 'customer']) }}" class="block w-full mt-3 py-3 rounded-xl font-semibold text-white border-2 hover:bg-white/10 transition" style="border-color: #E53888;">
                        Register
                    </a>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="text-center mt-12">
                <p class="text-gray-600 mb-4">Belum punya akun customer?</p>
                <a href="{{ route('register', ['role' => 'customer']) }}" class="font-semibold hover:underline text-lg" style="color: #AC1754;">
                    Daftar Sekarang <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="gradient-dark py-12 border-t border-gray-800">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('images/ZA-POS-removebg-preview.png') }}" alt="ZA-POS" class="h-12 w-auto">
                        <span class="text-xl font-bold text-white">ZA-POS</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Sistem Point of Sale modern untuk bisnis retail Anda.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Produk</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#features" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-star-fill" style="color: #E53888;"></i> Fitur
                            </a></li>
                        <li><a href="#benefits" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-trophy-fill" style="color: #F37199;"></i> Keunggulan
                            </a></li>
                        <li><a href="#login" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-box-arrow-in-right" style="color: #AC1754;"></i> Login
                            </a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-file-earmark-text"></i> Dokumentasi
                            </a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-question-circle"></i> FAQ
                            </a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2">
                                <i class="bi bi-telephone"></i> Kontak
                            </a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-envelope-fill" style="color: #E53888;"></i>
                            <span>support@zapos.com</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-telephone-fill" style="color: #F37199;"></i>
                            <span>+62 123 456 789</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill" style="color: #AC1754;"></i>
                            <span>Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} ZA-POS. All rights reserved. Built with <span style="color: #E53888;">❤</span> using Laravel & Tailwind CSS
                </p>
            </div>
        </div>
    </footer>

    <!-- Smooth Scroll Script -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    </script>
</body>

</html>