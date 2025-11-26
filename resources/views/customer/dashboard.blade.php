<x-customer-layout>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-house-door-fill mr-2" style="color: #E53888;"></i>
            Dashboard
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Selamat datang, {{ auth()->user()->name }}!
        </p>
    </div>

    <!-- Pending Orders Alert -->
    @if($pendingOrders > 0)
    <div class="mb-6 bg-gradient-to-r from-yellow-400 via-orange-400 to-red-400 rounded-2xl p-6 shadow-xl animate-pulse-slow">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-white text-orange-600 rounded-xl p-4 shadow-lg">
                    <i class="bi bi-clock-fill text-3xl"></i>
                </div>
                <div class="text-white">
                    <h3 class="text-2xl font-bold mb-1" style="font-family: 'Poppins', sans-serif;">
                        {{ $pendingOrders }} Pesanan Menunggu Konfirmasi
                    </h3>
                    <p class="text-yellow-50" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                        <i class="bi bi-info-circle mr-1"></i>
                        Admin sedang memproses pembayaran Anda
                    </p>
                </div>
            </div>
            <a href="{{ route('customer.orders') }}" class="px-6 py-3 bg-white hover:bg-gray-100 text-orange-600 font-bold rounded-xl transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-eye-fill mr-2"></i>
                Lihat Status
            </a>
        </div>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4" style="border-color: #AC1754;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2" style="font-family: 'Poppins', sans-serif;">Total Pesanan</p>
                    <h3 class="text-3xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">{{ $totalOrders }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center gradient-pink">
                    <i class="bi bi-bag-check-fill text-2xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Total Spent -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4" style="border-color: #E53888;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2" style="font-family: 'Poppins', sans-serif;">Total Belanja</p>
                    <h3 class="text-3xl font-bold" style="color: #E53888; font-family: 'Poppins', sans-serif;">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center gradient-pink-light">
                    <i class="bi bi-wallet2 text-2xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4" style="border-color: #F37199;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2" style="font-family: 'Poppins', sans-serif;">Pesanan Pending</p>
                    <h3 class="text-3xl font-bold" style="color: #F37199; font-family: 'Poppins', sans-serif;">{{ $pendingOrders }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, #F37199 0%, #F7A8C4 100%);">
                    <i class="bi bi-clock-fill text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-clock-history mr-2" style="color: #E53888;"></i>
                Pesanan Terakhir
            </h2>
            <a href="{{ route('customer.orders') }}" class="px-4 py-2 rounded-lg text-white font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-eye-fill mr-1"></i>
                Lihat Semua
            </a>
        </div>

        @if($recentOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="gradient-dark text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold" style="font-family: 'Poppins', sans-serif;">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold" style="font-family: 'Poppins', sans-serif;">Tanggal</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold" style="font-family: 'Poppins', sans-serif;">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold" style="font-family: 'Poppins', sans-serif;">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold" style="font-family: 'Poppins', sans-serif;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                            {{ $order->transaction_code }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($order->status === 'completed')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-green-800 bg-green-100" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-check-circle-fill mr-1"></i>Selesai
                            </span>
                            @elseif($order->status === 'cancelled')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-red-800 bg-red-100" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-x-circle-fill mr-1"></i>Dibatalkan
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-yellow-800 bg-yellow-100 animate-pulse" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-clock-fill mr-1"></i>Pending
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('customer.order.show', $order->id) }}" class="text-white px-3 py-1 rounded-lg text-xs font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-eye-fill mr-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 mb-4" style="font-family: 'Poppins', sans-serif;">Belum ada pesanan</p>
            <a href="{{ route('customer.products') }}" class="inline-flex items-center px-6 py-3 rounded-lg text-white font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-cart-plus-fill mr-2"></i>
                Mulai Belanja
            </a>
        </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <a href="{{ route('customer.products') }}" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-full flex items-center justify-center gradient-pink group-hover:scale-110 transition">
                    <i class="bi bi-shop text-3xl text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">Belanja Sekarang</h3>
                    <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Lihat katalog produk kami</p>
                </div>
            </div>
        </a>

        <a href="{{ route('customer.cart') }}" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition group">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-full flex items-center justify-center gradient-pink-light group-hover:scale-110 transition">
                    <i class="bi bi-cart-fill text-3xl text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">Keranjang Saya</h3>
                    <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">{{ count(session()->get('cart', [])) }} item</p>
                </div>
            </div>
        </a>
    </div>
</x-customer-layout>