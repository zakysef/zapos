@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Manajemen Kategori')
@section('page-description', 'Kelola kategori produk')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-3 flex-1 mr-4">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <button type="submit" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
                <i class="fas fa-filter"></i>
            </button>
            @if(request('search'))
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition">
                <i class="fas fa-times"></i>
            </a>
            @endif
        </form>
        <button onclick="openModal()" class="gradient-pink px-6 py-2 rounded-lg text-white font-semibold hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </button>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gradient-to-r from-pink-500 to-purple-500 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Nama Kategori</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Deskripsi</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Jumlah Produk</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-800">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-800">{{ $category->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $category->description ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-sm font-semibold">
                            {{ $category->products_count }} Produk
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <!-- Preview Products Button -->
                            <button type="button" class="btn-preview px-3 py-1 bg-purple-100 hover:bg-purple-200 text-purple-700 rounded-lg text-sm font-semibold transition"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                title="Lihat Produk">
                                <i class="fas fa-eye"></i> Lihat Produk ({{ $category->products_count }})
                            </button>

                            <!-- Edit Button -->
                            <button type="button" class="btn-edit px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-semibold transition"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                data-description="{{ $category->description }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- Delete Button -->
                            @if($category->products_count == 0)
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                    class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-semibold transition">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                            @else
                            <button disabled title="Tidak bisa dihapus karena masih ada {{ $category->products_count }} produk. Hapus atau pindahkan produk terlebih dahulu."
                                class="px-3 py-1 bg-gray-100 text-gray-400 rounded-lg text-sm font-semibold cursor-not-allowed">
                                <i class="fas fa-lock"></i> Hapus
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-tags text-6xl mb-4 opacity-30"></i>
                        <p>Belum ada kategori</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
    <div class="bg-white rounded-xl shadow-lg p-6">
        {{ $categories->links() }}
    </div>
    @endif
</div>

<!-- Modal Form -->
<div id="categoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold text-gray-800 mb-6" id="modalTitle">Tambah Kategori</h3>

        <form id="categoryForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori *</label>
                <input type="text" name="name" id="categoryName" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="categoryDescription" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeModal()"
                    class="flex-1 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold transition">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 btn-primary py-2 text-white rounded-lg font-semibold">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Products -->
<div id="previewProductsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-4xl w-full mx-4 max-h-[80vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-box mr-2 text-purple-600"></i>
                <span id="categoryNamePreview">Produk</span>
            </h3>
            <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="productsListContainer" class="space-y-3">
            <!-- Products will be loaded here -->
            <div class="text-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-pink-500 mx-auto"></div>
                <p class="text-gray-500 mt-4">Memuat produk...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal() {
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        document.getElementById('categoryForm').action = '{{ route("admin.categories.store") }}';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('categoryName').value = '';
        document.getElementById('categoryDescription').value = '';
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }

    // Use event delegation for edit buttons
    document.addEventListener('DOMContentLoaded', function() {
        // Add event listeners to all edit buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;

                document.getElementById('categoryModal').classList.remove('hidden');
                document.getElementById('modalTitle').textContent = 'Edit Kategori';
                document.getElementById('categoryForm').action = `/admin/categories/${id}`;
                document.getElementById('formMethod').value = 'PUT';
                document.getElementById('categoryName').value = name;
                document.getElementById('categoryDescription').value = description || '';
            });
        });

        // Add event listeners to preview buttons
        document.querySelectorAll('.btn-preview').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                loadCategoryProducts(id, name);
            });
        });

        // Close modal on background click
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('previewProductsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePreviewModal();
            }
        });
    });

    function closePreviewModal() {
        document.getElementById('previewProductsModal').classList.add('hidden');
    }

    async function loadCategoryProducts(categoryId, categoryName) {
        document.getElementById('previewProductsModal').classList.remove('hidden');
        document.getElementById('categoryNamePreview').textContent = `Produk - ${categoryName}`;

        const container = document.getElementById('productsListContainer');
        container.innerHTML = '<div class="text-center py-12"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-pink-500 mx-auto"></div><p class="text-gray-500 mt-4">Memuat produk...</p></div>';

        try {
            const response = await fetch(`/admin/products?category=${categoryId}&ajax=1`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) throw new Error('Failed to load products');

            const data = await response.json();

            if (data.products && data.products.length > 0) {
                let html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';

                data.products.forEach(product => {
                    const price = product.has_discount ?
                        `<span class="text-sm text-gray-400 line-through">Rp ${formatNumber(product.price)}</span>
                           <span class="text-lg font-bold text-green-600">Rp ${formatNumber(product.discounted_price)}</span>` :
                        `<span class="text-lg font-bold text-gray-800">Rp ${formatNumber(product.price)}</span>`;

                    const discountBadge = product.has_discount ?
                        `<span class="px-2 py-1 bg-green-500 text-white text-xs font-bold rounded-full">${product.discount_label}</span>` :
                        '';

                    html += `
                        <div class="border rounded-lg p-4 hover:shadow-lg transition flex gap-4">
                            <img src="${product.image_url}" alt="${product.name}" class="w-20 h-20 object-cover rounded-lg">
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-1">${product.name}</h4>
                                <p class="text-xs text-gray-500 mb-2">${product.barcode}</p>
                                <div class="flex items-center gap-2 mb-2">
                                    ${price}
                                    ${discountBadge}
                                </div>
                                <p class="text-sm ${product.is_low_stock ? 'text-red-600' : 'text-green-600'}">
                                    <i class="fas fa-box mr-1"></i>Stok: ${product.stock}
                                </p>
                            </div>
                            <div class="flex flex-col gap-2">
                                <a href="/admin/products/${product.id}/edit" class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded text-xs font-semibold transition">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="/admin/products/${product.id}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs font-semibold transition">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </div>
                        </div>
                    `;
                });

                html += '</div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada produk dalam kategori ini</p>
                        <a href="/admin/products/create" class="inline-block mt-4 gradient-pink px-6 py-2 rounded-lg text-white font-semibold hover:opacity-90 transition">
                            <i class="fas fa-plus mr-2"></i>Tambah Produk
                        </a>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading products:', error);
            container.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-exclamation-triangle text-6xl text-red-300 mb-4"></i>
                    <p class="text-red-500 text-lg">Gagal memuat produk</p>
                    <button onclick="loadCategoryProducts(${categoryId}, '${categoryName}')" class="mt-4 px-6 py-2 bg-pink-500 text-white rounded-lg font-semibold hover:bg-pink-600 transition">
                        Coba Lagi
                    </button>
                </div>
            `;
        }
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
</script>
@endpush
@endsection