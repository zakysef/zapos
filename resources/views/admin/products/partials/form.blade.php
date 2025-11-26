<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="category_id" class="w-full border rounded px-3 py-2">
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ optional($product)->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input type="text" name="name" value="{{ old('name', optional($product)->name) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Barcode</label>
        <input type="text" name="barcode" value="{{ old('barcode', optional($product)->barcode) }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Harga</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', optional($product)->price) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Tipe Diskon</label>
        <select name="discount_type" id="discount_type" class="w-full border rounded px-3 py-2" onchange="toggleDiscountValue()">
            <option value="none" {{ old('discount_type', optional($product)->discount_type) == 'none' ? 'selected' : '' }}>Tidak Ada Diskon</option>
            <option value="percent" {{ old('discount_type', optional($product)->discount_type) == 'percent' ? 'selected' : '' }}>Diskon Persen (%)</option>
            <option value="fixed" {{ old('discount_type', optional($product)->discount_type) == 'fixed' ? 'selected' : '' }}>Diskon Nominal (Rp)</option>
        </select>
    </div>
    <div id="discount_value_wrapper" class="{{ old('discount_type', optional($product)->discount_type) != 'none' ? '' : 'hidden' }}">
        <label class="block text-sm font-medium mb-1">Nilai Diskon</label>
        <input type="number" step="0.01" name="discount_value" id="discount_value" value="{{ old('discount_value', optional($product)->discount_value) }}" class="w-full border rounded px-3 py-2" min="0">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada diskon</p>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', optional($product)->stock) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Minimal Stok</label>
        <input type="number" name="min_stock" value="{{ old('min_stock', optional($product)->min_stock) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">Gambar Produk</label>

        <!-- Image Input Type Toggle -->
        <div class="flex gap-6 mb-3">
            <label class="flex items-center cursor-pointer">
                <input type="radio" name="image_input_type" value="file" class="mr-2" checked onchange="toggleImageInput()">
                <span class="text-sm font-medium text-gray-700">Upload File</span>
            </label>
            <label class="flex items-center cursor-pointer">
                <input type="radio" name="image_input_type" value="url" class="mr-2" onchange="toggleImageInput()">
                <span class="text-sm font-medium text-gray-700">URL Gambar</span>
            </label>
        </div>

        <!-- File Upload Input -->
        <div id="image_file_input" class="mb-2">
            <input type="file" name="image" id="image_file" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, WEBP (Max: 2MB)</p>
        </div>

        <!-- URL Input -->
        <div id="image_url_input" class="mb-2 hidden">
            <input type="url" name="image_url" id="image_url" placeholder="https://example.com/image.jpg" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
            <p class="text-xs text-gray-500 mt-1">Masukkan URL gambar dari internet</p>
        </div>

        <!-- Current Image Preview -->
        @if(optional($product)->image)
        <div class="mt-3">
            <p class="text-xs font-medium text-gray-600 mb-2">Gambar Saat Ini:</p>
            <img src="{{ $product->image_url }}" alt="Current Image" class="h-24 w-24 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
        </div>
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="description" class="w-full border rounded px-3 py-2" rows="4">{{ old('description', optional($product)->description) }}</textarea>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
    <button class="px-4 py-2 bg-pink-500 text-white rounded">Simpan</button>
</div>

@push('scripts')
<script>
    function toggleDiscountValue() {
        const discountType = document.getElementById('discount_type').value;
        const discountValueWrapper = document.getElementById('discount_value_wrapper');
        const discountValueInput = document.getElementById('discount_value');

        if (discountType === 'none') {
            discountValueWrapper.classList.add('hidden');
            discountValueInput.value = '';
        } else {
            discountValueWrapper.classList.remove('hidden');
        }
    }

    function toggleImageInput() {
        const imageInputType = document.querySelector('input[name="image_input_type"]:checked').value;
        const fileInput = document.getElementById('image_file_input');
        const urlInput = document.getElementById('image_url_input');
        const fileField = document.getElementById('image_file');
        const urlField = document.getElementById('image_url');

        if (imageInputType === 'file') {
            fileInput.classList.remove('hidden');
            urlInput.classList.add('hidden');
            urlField.value = ''; // Clear URL when switching to file
        } else {
            fileInput.classList.add('hidden');
            urlInput.classList.remove('hidden');
            fileField.value = ''; // Clear file when switching to URL
        }
    }
</script>
@endpush