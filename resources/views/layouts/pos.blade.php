<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir') - ZA-POS</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ZA-POS-removebg-preview.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Custom Pink Theme */
        .bg-primary {
            background-color: #D63484;
        }

        .bg-primary-light {
            background-color: #FF9BD2;
        }

        .text-primary {
            color: #D63484;
        }

        .border-primary {
            border-color: #D63484;
        }

        /* POS Layout */
        .pos-container {
            height: 100vh;
            display: grid;
            grid-template-columns: 60% 40%;
            background: #f5f5f5;
        }

        /* Product Area */
        .product-area {
            background: white;
            overflow-y: auto;
            height: 100vh;
        }

        /* Cart Area */
        .cart-area {
            background: linear-gradient(180deg, #1a1a1a 0%, #2d2d2d 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Product Card */
        .product-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(214, 52, 132, 0.2);
        }

        /* Cart Item */
        .cart-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Scrollbar Styling */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #D63484;
            border-radius: 4px;
        }

        /* Button Effects */
        .btn-checkout {
            background: linear-gradient(135deg, #D63484 0%, #FF9BD2 100%);
            transition: all 0.3s ease;
        }

        .btn-checkout:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(214, 52, 132, 0.4);
        }

        /* Number Pad */
        .numpad-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            transition: all 0.2s;
        }

        .numpad-btn:hover {
            background: #D63484;
            transform: scale(1.05);
        }
    </style>

    @stack('styles')
</head>

<body>
    @yield('content')

    @stack('scripts')
</body>

</html>