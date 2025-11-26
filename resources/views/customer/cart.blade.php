<x-customer-layout>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-cart-fill mr-2" style="color: #E53888;"></i>
            Keranjang Belanja
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            {{ count($cart) }} item dalam keranjang
        </p>
    </div>

    @if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $id => $item)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center gap-4">
                    <!-- Product Image -->
                    @php
                    // Get proper image URL
                    $imageUrl = asset('images/no-image.png');
                    if (isset($item['image']) && $item['image']) {
                    if (filter_var($item['image'], FILTER_VALIDATE_URL)) {
                    $imageUrl = $item['image'];
                    } else {
                    $imageUrl = asset('storage/' . $item['image']);
                    }
                    }
                    @endphp
                    <img src="{{ $imageUrl }}" alt="{{ $item['name'] }}" class="w-24 h-24 object-cover rounded-lg shadow-sm">

                    <!-- Product Info -->
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">
                            {{ $item['name'] }}
                        </h3>
                        <p class="text-xl font-bold mb-2" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-box-seam mr-1" style="color: #E53888;"></i>
                            Stok tersedia: {{ $item['stock'] }}
                        </p>
                    </div>

                    <!-- Quantity Controls -->
                    <div class="flex items-center gap-3">
                        <div class="flex items-center border-2 rounded-lg" style="border-color: #E53888;">
                            <button type="button" class="px-3 py-2 text-gray-700 hover:bg-gray-100 transition btn-dec" data-id="{{ $id }}">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <input type="number" id="qty-{{ $id }}" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}"
                                class="w-16 text-center border-0 focus:ring-0 font-semibold"
                                data-id="{{ $id }}"
                                style="font-family: 'Poppins', sans-serif;">
                            <button type="button" class="px-3 py-2 text-gray-700 hover:bg-gray-100 transition btn-inc" data-id="{{ $id }}">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>

                        <!-- Remove Button -->
                        <form action="{{ route('customer.cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                <i class="bi bi-trash-fill text-xl"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Subtotal -->
                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                    <span class="text-gray-600 font-medium" style="font-family: 'Poppins', sans-serif;">Subtotal:</span>
                    <span id="subtotal-{{ $id }}" class="text-xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
            @endforeach

            <!-- Clear Cart -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <form action="{{ route('customer.cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-3 rounded-lg border-2 border-red-500 text-red-500 font-semibold hover:bg-red-50 transition" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-trash-fill mr-2"></i>
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-800 mb-6" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-receipt mr-2" style="color: #E53888;"></i>
                    Ringkasan Pesanan
                </h2>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Subtotal ({{ count($cart) }} item)</span>
                        <span id="summary-total" class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Pajak (0%)</span>
                        <span class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp 0</span>
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">Total</span>
                            <span id="summary-grand-total" class="text-2xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('customer.checkout') }}" class="block w-full px-6 py-4 rounded-lg text-center text-white font-bold text-lg gradient-pink hover:opacity-90 transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-credit-card-fill mr-2"></i>
                    Lanjut ke Pembayaran
                </a>

                <a href="{{ route('customer.products') }}" class="block w-full mt-3 px-6 py-3 rounded-lg text-center border-2 font-semibold text-gray-700 hover:bg-gray-50 transition" style="border-color: #E53888; font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="bi bi-cart-x text-6xl text-gray-300 mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Keranjang Kosong</h2>
        <p class="text-gray-600 mb-6" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Belum ada produk dalam keranjang Anda
        </p>
        <a href="{{ route('customer.products') }}" class="inline-flex items-center px-8 py-4 rounded-lg text-white font-bold text-lg gradient-pink hover:opacity-90 transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-shop mr-2"></i>
            Mulai Belanja
        </a>
    </div>
    @endif

    <script>
        // Attach event listeners to quantity controls to avoid inline Blade in JS attributes
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-dec').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    const current = parseInt(input.value || '1');
                    updateQuantity(parseInt(id), Math.max(1, current - 1));
                });
            });
            document.querySelectorAll('.btn-inc').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    const current = parseInt(input.value || '1');
                    updateQuantity(parseInt(id), current + 1);
                });
            });
            document.querySelectorAll('input[id^="qty-"]').forEach(inp => {
                inp.addEventListener('change', () => {
                    const id = inp.dataset.id;
                    const val = parseInt(inp.value || '1');
                    updateQuantity(parseInt(id), val);
                });
            });
        });

        function updateQuantity(productId, newQty) {
            if (newQty < 1) return;

            fetch(`/customer/cart/update/${productId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        quantity: newQty
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('qty-' + productId).value = newQty;
                        document.getElementById('subtotal-' + productId).textContent = 'Rp ' + data.subtotal;
                        document.getElementById('summary-total').textContent = 'Rp ' + data.total;
                        document.getElementById('summary-grand-total').textContent = 'Rp ' + data.total;
                    } else {
                        alert(data.message);
                    }
                });
        }
    </script>
</x-customer-layout>