<x-customer-layout>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-bag-check-fill mr-2" style="color: #E53888;"></i>
            Pesanan Saya
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Riwayat semua pesanan Anda
        </p>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Order Header -->
            <div class="gradient-dark text-white p-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold mb-1" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-receipt mr-2"></i>
                            {{ $order->transaction_code }}
                        </h3>
                        <p class="text-sm text-gray-300" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                            <i class="bi bi-calendar-event mr-1"></i>
                            {{ $order->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($order->status === 'completed')
                        <span class="px-4 py-2 rounded-full text-sm font-semibold text-green-800 bg-green-100" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-check-circle-fill mr-1"></i>Selesai
                        </span>
                        @elseif($order->status === 'cancelled')
                        <span class="px-4 py-2 rounded-full text-sm font-semibold text-red-800 bg-red-100" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-x-circle-fill mr-1"></i>Dibatalkan
                        </span>
                        @else
                        <span class="px-4 py-2 rounded-full text-sm font-semibold text-yellow-800 bg-yellow-100 animate-pulse" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-clock-fill mr-1"></i>Menunggu Konfirmasi
                        </span>
                        @endif

                        <div class="flex gap-2">
                            @if($order->status === 'completed')
                            <a href="{{ route('customer.order.receipt', $order->id) }}" target="_blank" class="px-4 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white font-semibold transition" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-printer-fill mr-1"></i>
                                Cetak
                            </a>
                            @endif
                            <a href="{{ route('customer.order.show', $order->id) }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold transition" style="font-family: 'Poppins', sans-serif;">
                                <i class="bi bi-eye-fill mr-1"></i>
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="p-4">
                <div class="space-y-3">
                    @foreach($order->details as $detail)
                    <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                        <img src="{{ $detail->product->image_url }}" alt="{{ $detail->product->name }}" class="w-16 h-16 object-cover rounded-lg">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">{{ $detail->product->name }}</h4>
                            <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">
                                {{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Order Total -->
                <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="bi bi-credit-card mr-1" style="color: #E53888;"></i>
                        <span style="font-family: 'Poppins', sans-serif;">
                            {{ ucfirst($order->payment_method) }}
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">Total Pembayaran</p>
                        <p class="text-2xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Belum Ada Pesanan</h2>
        <p class="text-gray-600 mb-6" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Anda belum memiliki riwayat pesanan
        </p>
        <a href="{{ route('customer.products') }}" class="inline-flex items-center px-8 py-4 rounded-lg text-white font-bold text-lg gradient-pink hover:opacity-90 transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-shop mr-2"></i>
            Mulai Belanja
        </a>
    </div>
    @endif
</x-customer-layout>