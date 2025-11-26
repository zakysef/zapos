<x-customer-layout>
    <div class="mb-6">
        <a href="{{ route('customer.products') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 transition" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-arrow-left mr-2"></i>
            Kembali ke Produk
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Product Image -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg">
        </div>

        <!-- Product Info -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="mb-4">
                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background: rgba(227,56,136,0.1); color: #AC1754; font-family: 'Poppins', sans-serif;">
                    {{ $product->category->name }}
                </span>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                {{ $product->name }}
            </h1>

            <div class="flex items-baseline gap-3 mb-6">
                @if($product->has_discount)
                <div>
                    <p class="text-xl text-gray-400 line-through" style="font-family: 'Poppins', sans-serif;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    <p class="text-4xl font-bold" style="color: #16A34A; font-family: 'Poppins', sans-serif;">
                        Rp {{ number_format($product->discounted_price, 0, ',', '.') }}
                    </p>
                </div>
                <span class="px-4 py-2 bg-green-500 text-white text-lg font-bold rounded-full">
                    {{ $product->discount_label }}
                </span>
                @else
                <p class="text-4xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
                @endif
            </div>

            <div class="mb-6">
                <div class="flex items-center gap-4 text-gray-600">
                    <div class="flex items-center">
                        <i class="bi bi-box-seam-fill mr-2" style="color: #E53888;"></i>
                        <span style="font-family: 'Poppins', sans-serif;">Stok: <strong>{{ $product->stock }}</strong></span>
                    </div>
                    @if($product->is_low_stock)
                    <span class="px-3 py-1 rounded-full text-xs font-bold text-white bg-red-500">
                        Stok Terbatas!
                    </span>
                    @endif
                </div>
            </div>

            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 mb-3" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-info-circle-fill mr-2" style="color: #E53888;"></i>
                    Deskripsi
                </h3>
                <p class="text-gray-600 leading-relaxed" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                    {{ $product->description }}
                </p>
            </div>

            <!-- Add to Cart Form -->
            <div class="space-y-3 mb-6">
                <div class="flex gap-3">
                    <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-5 py-2.5 rounded-lg text-white font-bold text-base gradient-pink hover:opacity-90 transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-cart-plus-fill mr-2"></i>
                            Tambah ke Keranjang
                        </button>
                    </form>
                    <a href="{{ route('customer.cart') }}" class="px-5 py-2.5 rounded-lg border-2 font-semibold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center" style="border-color: #E53888; font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-cart-fill"></i>
                    </a>
                </div>

                <form action="{{ route('customer.checkout.direct', $product->id) }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full px-5 py-2.5 rounded-lg text-white font-bold text-base transition shadow-lg" style="background: linear-gradient(135deg, #16A34A 0%, #15803D 100%); font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-lightning-charge-fill mr-2"></i>
                        Beli Langsung
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="bi bi-truck text-2xl mb-2" style="color: #E53888;"></i>
                    <p class="text-xs text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Pengiriman Cepat</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="bi bi-shield-check text-2xl mb-2" style="color: #AC1754;"></i>
                    <p class="text-xs text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Produk Original</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="bi bi-arrow-repeat text-2xl mb-2" style="color: #F37199;"></i>
                    <p class="text-xs text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Mudah Retur</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-collection-fill mr-2" style="color: #E53888;"></i>
            Produk Terkait
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition group">
                <div class="relative overflow-hidden" style="height: 200px;">
                    <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2" style="font-family: 'Poppins', sans-serif;">
                        {{ $related->name }}
                    </h3>
                    <p class="text-xl font-bold mb-3" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                        Rp {{ number_format($related->price, 0, ',', '.') }}
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ route('customer.product.show', $related->id) }}" class="flex-1 px-4 py-2 text-center rounded-lg border-2 font-semibold hover:bg-gray-50 transition" style="border-color: #E53888; color: #AC1754; font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-eye-fill mr-1"></i>
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</x-customer-layout>