@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')
@section('page-description', 'Kelola semua produk dalam sistem')

@section('content')
<div class="space-y-6">
    <!-- Filter & Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="space-y-4">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 gap-4">
                <div class="flex-1 flex flex-col md:flex-row gap-4 w-full md:w-auto">
                    <!-- Search -->
                    <div class="flex-1 relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama produk atau barcode..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Category Filter -->
                    <select name="category"
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>

                    <!-- Stock Filter -->
                    <select name="stock_filter"
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                        <option value="">Semua Stok</option>
                        <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="out" {{ request('stock_filter') == 'out' ? 'selected' : '' }}>Stok Habis</option>
                    </select>

                    <!-- Filter Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['search', 'category', 'stock_filter']))
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition">
                            <i class="fas fa-times mr-1"></i> Reset
                        </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('admin.products.create') }}" class="gradient-pink px-6 py-2 rounded-lg text-white font-semibold flex items-center space-x-2 hover:opacity-90 transition">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
            <!-- Product Image -->
            <div class="relative h-48 bg-gray-100">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                    class="w-full h-full object-cover">

                <!-- Discount Badge - Top Right -->
                @if($product->has_discount)
                <div class="absolute top-2 right-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                    <i class="fas fa-tag mr-1"></i>{{ $product->discount_label }}
                </div>
                @elseif($product->is_low_stock)
                <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-semibold">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Stok Menipis
                </div>
                @endif

                @if($product->stock == 0)
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <span class="text-white text-xl font-bold">STOK HABIS</span>
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-4">
                <div class="mb-3">
                    <span class="text-xs text-gray-500 font-medium">{{ $product->category->name }}</span>
                    <h3 class="text-lg font-bold text-gray-800 mt-1 line-clamp-2">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-600 font-mono mt-1">{{ $product->barcode }}</p>
                </div>

                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-xs text-gray-500">Harga</p>
                        @if($product->has_discount)
                        <div class="flex items-center gap-2">
                            <p class="text-sm text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-xl font-bold text-green-600">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</p>
                        @else
                        <p class="text-xl font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Stok</p>
                        <p class="text-xl font-bold {{ $product->is_low_stock ? 'text-red-500' : 'text-green-600' }}">
                            {{ $product->stock }}
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    <!-- View Button -->
                    <a href="{{ route('admin.products.show', $product) }}"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-lg text-center font-semibold transition transform hover:scale-105"
                        title="Lihat Detail">
                        <i class="fas fa-eye text-sm"></i>
                    </a>

                    <!-- Edit Button -->
                    <a href="{{ route('admin.products.edit', $product) }}"
                        class="flex-[2] gradient-pink text-white py-2.5 px-3 rounded-lg text-center text-sm font-semibold transition transform hover:scale-105 shadow-md hover:shadow-lg"
                        title="Edit Produk">
                        <i class="fas fa-edit mr-1.5"></i>Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')"
                            class="w-full bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg font-semibold transition transform hover:scale-105 shadow-md hover:shadow-lg"
                            title="Hapus Produk">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Belum ada produk</p>
            <a href="{{ route('admin.products.create') }}" class="inline-block mt-4 btn-primary px-6 py-2 rounded-lg text-white font-semibold">
                Tambah Produk Pertama
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="bg-white rounded-xl shadow-lg p-6">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection