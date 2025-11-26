<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - ZA-POS</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        }

        .gradient-pink {
            background: linear-gradient(135deg, #AC1754 0%, #E53888 50%, #F37199 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Left Side - Image/Branding -->
        <div class="hidden lg:flex lg:w-1/2 gradient-bg items-center justify-center p-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-20 left-10 w-96 h-96 rounded-full blur-3xl" style="background: #F7A8C4;"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 rounded-full blur-3xl" style="background: #E53888;"></div>
            </div>

            <div class="relative z-10 text-center">
                <div class="mb-8 flex justify-center">
                    <img src="{{ asset('images/ZA-POS-removebg-preview.png') }}" alt="ZA-POS Logo" class="w-48 h-48 object-contain">
                </div>
                <h1 class="text-5xl font-bold text-white mb-4">ZA-POS</h1>
                <p class="text-xl" style="color: #F37199;">Sistem Point of Sale Modern</p>
                <p class="text-gray-300 mt-4 max-w-md">Daftar sekarang dan kelola bisnis retail Anda dengan mudah</p>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="max-w-md w-full">
                <!-- Logo Mobile (SMALL) -->
                <div class="lg:hidden text-center mb-8">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/ZA-POS-removebg-preview.png') }}" alt="ZA-POS Logo" class="w-32 h-32 object-contain">
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">ZA-POS</h2>
                </div>

                <!-- Role Badge -->
                @php
                $role = request()->get('role', 'customer');
                $roleLabels = [
                'admin' => ['label' => 'Administrator', 'icon' => '<i class="bi bi-shield-lock-fill"></i>'],
                'cashier' => ['label' => 'Kasir', 'icon' => '<i class="bi bi-cash-coin"></i>'],
                'customer' => ['label' => 'Customer', 'icon' => '<i class="bi bi-person-circle" style="color:white"></i>'],
                ];
                $currentRole = $roleLabels[$role] ?? $roleLabels['customer'];
                @endphp

                <div class="text-center mb-6">
                    <div class="inline-flex items-center px-6 py-3 rounded-full gradient-pink shadow-lg">
                        <span class="text-3xl mr-2">{!! $currentRole['icon'] !!}</span>
                        <span class="text-white font-semibold text-lg">Daftar {{ $currentRole['label'] }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Buat Akun Baru</h3>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Hidden Role Field -->
                        <input type="hidden" name="role" value="{{ $role }}">

                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="bi bi-person-fill mr-1" style="color: #F37199;"></i> Nama Lengkap
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="John Doe">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="bi bi-envelope-fill mr-1" style="color: #E53888;"></i> Email
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="john@example.com">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="bi bi-lock-fill mr-1" style="color: #AC1754;"></i> Password
                            </label>
                            <input id="password" type="password" name="password" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="bi bi-shield-lock-fill mr-1" style="color: #F37199;"></i> Konfirmasi Password
                            </label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-3 rounded-lg text-white font-semibold text-lg transition transform hover:scale-105 shadow-lg gradient-pink">
                            <i class="bi bi-person-check-fill mr-2"></i> Daftar Sekarang
                        </button>

                        <!-- Login Link -->
                        <div class="mt-6 text-center">
                            <span class="text-sm text-gray-600">Sudah punya akun? </span>
                            <a href="{{ route('login', ['role' => $role]) }}" class="text-sm font-semibold hover:underline" style="color: #AC1754;">
                                Login di sini
                            </a>
                        </div>

                        <!-- Back to Home -->
                        <div class="mt-4 text-center">
                            <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-800">
                                <i class="bi bi-arrow-left mr-1"></i> Kembali ke Halaman Utama
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>