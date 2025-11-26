<x-customer-layout>
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-shop mr-2" style="color: #E53888;"></i>
            Katalog Produk
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Temukan produk yang Anda butuhkan
        </p>
    </div>

    <!-- Filter Section (Top) -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('customer.products') }}" class="flex flex-col md:flex-row gap-3 items-end">
            <!-- Search -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-search mr-1" style="color: #AC1754;"></i>
                    Pencarian
                </label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari produk..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                    style="font-family: 'Poppins', sans-serif;">
            </div>

            <!-- Category -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-tag-fill mr-1" style="color: #E53888;"></i>
                    Kategori
                </label>
                <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent" style="font-family: 'Poppins', sans-serif;">
                    <option value="">Semua</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-sort-down mr-1" style="color: #F37199;"></i>
                    Urutkan
                </label>
                <select name="sort" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent" style="font-family: 'Poppins', sans-serif;">
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                    <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-lg text-white text-sm font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;" title="Terapkan Filter">
                    <i class="bi bi-funnel-fill"></i>
                </button>
                <a href="{{ route('customer.products') }}" class="px-4 py-2.5 rounded-lg border-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition" style="border-color: #E53888; font-family: 'Poppins', sans-serif;" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition group">
            <!-- Product Image -->
            <div class="relative overflow-hidden" style="height: 200px;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute top-2 right-2">
                    @if($product->stock < 10)
                        <span class="px-2 py-1 rounded-full text-xs font-bold text-white bg-red-500">
                        Stok Terbatas!
                        </span>
                        @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="p-4">
                <div class="mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold" style="background: rgba(227,56,136,0.1); color: #AC1754;">
                        {{ $product->category->name }}
                    </span>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2" style="font-family: 'Poppins', sans-serif;">
                    {{ $product->name }}
                </h3>
                <p class="text-sm text-gray-600 mb-3 line-clamp-2" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                    {{ $product->description }}
                </p>

                <!-- Stock Info -->
                <div class="flex items-center text-sm text-gray-600 mb-3">
                    <i class="bi bi-box-seam mr-1" style="color: #E53888;"></i>
                    <span style="font-family: 'Poppins', sans-serif;">Stok: {{ $product->stock }}</span>
                </div>

                <!-- Price & Actions -->
                <div class="flex items-center justify-between">
                    <div>
                        @if($product->has_discount)
                        <p class="text-sm text-gray-400 line-through" style="font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-2xl font-bold" style="color: #16A34A; font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($product->discounted_price, 0, ',', '.') }}
                        </p>
                        @else
                        <p class="text-2xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        @endif
                    </div>
                    @if($product->has_discount)
                    <span class="px-2 py-1 bg-green-500 text-white text-xs font-bold rounded-full">
                        {{ $product->discount_label }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="p-4 bg-gray-50 space-y-2">
                <div class="flex gap-2">
                    <a href="{{ route('customer.product.show', $product->id) }}" class="flex-1 px-3 py-2 rounded-lg text-center text-sm font-semibold border-2 hover:bg-white transition" style="border-color: #E53888; color: #AC1754; font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-eye-fill"></i>
                        <span class="ml-1">Detail</span>
                    </a>
                    <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 rounded-lg text-white text-sm font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-cart-plus-fill"></i>
                            <span class="ml-1">Keranjang</span>
                        </button>
                    </form>
                </div>
                <form action="{{ route('customer.checkout.direct', $product->id) }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-lg text-white text-sm font-bold transition shadow-md" style="background: linear-gradient(135deg, #16A34A 0%, #15803D 100%); font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span class="ml-1">Beli Langsung</span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    @else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 mb-4" style="font-family: 'Poppins', sans-serif;">Produk tidak ditemukan</p>
        <a href="{{ route('customer.products') }}" class="inline-flex items-center px-6 py-3 rounded-lg text-white font-semibold gradient-pink hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-arrow-counterclockwise mr-2"></i>
            Reset Filter
        </a>
    </div>
    @endif
</x-customer-layout>