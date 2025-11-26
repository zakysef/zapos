<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Nama Promosi <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', optional($promotion)->name) }}" class="w-full border rounded px-3 py-2" required>
        @error('name')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="description" class="w-full border rounded px-3 py-2" rows="3">{{ old('description', optional($promotion)->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tipe Promosi <span class="text-red-500">*</span></label>
        <select name="type" id="promotion_type" class="w-full border rounded px-3 py-2" required onchange="togglePromotionFields()">
            <option value="">-- Pilih Tipe --</option>
            <option value="percent_discount" {{ old('type', optional($promotion)->type) == 'percent_discount' ? 'selected' : '' }}>Diskon Persen</option>
            <option value="fixed_discount" {{ old('type', optional($promotion)->type) == 'fixed_discount' ? 'selected' : '' }}>Diskon Nominal</option>
            <option value="buy_x_get_y" {{ old('type', optional($promotion)->type) == 'buy_x_get_y' ? 'selected' : '' }}>Beli X Gratis Y</option>
            <option value="min_purchase" {{ old('type', optional($promotion)->type) == 'min_purchase' ? 'selected' : '' }}>Minimal Belanja</option>
        </select>
        @error('type')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Prioritas</label>
        <input type="number" name="priority" value="{{ old('priority', optional($promotion)->priority ?? 0) }}" class="w-full border rounded px-3 py-2" min="0">
        <p class="text-xs text-gray-500 mt-1">Semakin tinggi, semakin prioritas</p>
    </div>

    <!-- Discount Value (for percent_discount & fixed_discount) -->
    <div id="discount_value_field" class="field-discount-value" style="display: none;">
        <label class="block text-sm font-medium mb-1">Nilai Diskon <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', optional($promotion)->discount_value) }}" class="w-full border rounded px-3 py-2" min="0">
        <p class="text-xs text-gray-500 mt-1" id="discount_hint">Masukkan nilai diskon</p>
    </div>

    <!-- Min Purchase (for min_purchase) -->
    <div id="min_purchase_field" class="field-min-purchase" style="display: none;">
        <label class="block text-sm font-medium mb-1">Minimal Belanja (Rp) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="min_purchase_amount" value="{{ old('min_purchase_amount', optional($promotion)->min_purchase_amount) }}" class="w-full border rounded px-3 py-2" min="0">
    </div>

    <!-- Buy X Get Y -->
    <div id="buy_quantity_field" class="field-buy-x-get-y" style="display: none;">
        <label class="block text-sm font-medium mb-1">Beli (Qty) <span class="text-red-500">*</span></label>
        <input type="number" name="buy_quantity" value="{{ old('buy_quantity', optional($promotion)->buy_quantity) }}" class="w-full border rounded px-3 py-2" min="1">
    </div>

    <div id="get_quantity_field" class="field-buy-x-get-y" style="display: none;">
        <label class="block text-sm font-medium mb-1">Gratis (Qty) <span class="text-red-500">*</span></label>
        <input type="number" name="get_quantity" value="{{ old('get_quantity', optional($promotion)->get_quantity) }}" class="w-full border rounded px-3 py-2" min="1">
    </div>

    <div id="applicable_product_field" class="field-buy-x-get-y md:col-span-2" style="display: none;">
        <label class="block text-sm font-medium mb-1">Produk yang Berlaku</label>
        <select name="applicable_product_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Semua Produk --</option>
            @foreach($products as $product)
            <option value="{{ $product->id }}" {{ old('applicable_product_id', optional($promotion)->applicable_product_id) == $product->id ? 'selected' : '' }}>
                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tanggal Mulai</label>
        <input type="datetime-local" name="start_date" value="{{ old('start_date', optional($promotion)->start_date?->format('Y-m-d\TH:i')) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tanggal Berakhir</label>
        <input type="datetime-local" name="end_date" value="{{ old('end_date', optional($promotion)->end_date?->format('Y-m-d\TH:i')) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center mr-4">
            <input type="checkbox" name="is_active" value="1" class="mr-2" {{ old('is_active', optional($promotion)->is_active ?? true) ? 'checked' : '' }}>
            Aktif
        </label>
        <label class="inline-flex items-center">
            <input type="checkbox" name="stackable" value="1" class="mr-2" {{ old('stackable', optional($promotion)->stackable) ? 'checked' : '' }}>
            Stackable (Dapat dikombinasi dengan promo lain)
        </label>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <a href="{{ route('admin.promotions.index') }}" class="px-4 py-2 bg-gray-100 rounded hover:bg-gray-200">Batal</a>
    <button type="submit" class="px-4 py-2 bg-pink-500 text-white rounded hover:bg-pink-600">Simpan</button>
</div>

@push('scripts')
<script>
    function togglePromotionFields() {
        const type = document.getElementById('promotion_type').value;

        // Hide all conditional fields
        document.querySelectorAll('.field-discount-value, .field-min-purchase, .field-buy-x-get-y').forEach(el => {
            el.style.display = 'none';
        });

        // Show relevant fields based on type
        if (type === 'percent_discount') {
            document.getElementById('discount_value_field').style.display = 'block';
            document.getElementById('discount_hint').textContent = 'Masukkan persen diskon (contoh: 10 untuk 10%)';
        } else if (type === 'fixed_discount') {
            document.getElementById('discount_value_field').style.display = 'block';
            document.getElementById('discount_hint').textContent = 'Masukkan nominal diskon dalam Rupiah';
        } else if (type === 'buy_x_get_y') {
            document.querySelectorAll('.field-buy-x-get-y').forEach(el => {
                el.style.display = 'block';
            });
        } else if (type === 'min_purchase') {
            document.getElementById('min_purchase_field').style.display = 'block';
            document.getElementById('discount_value_field').style.display = 'block';
            document.getElementById('discount_hint').textContent = 'Masukkan nominal diskon yang didapat';
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        togglePromotionFields();
    });
</script>
@endpush