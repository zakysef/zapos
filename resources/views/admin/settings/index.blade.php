@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('page-title', 'Pengaturan Toko')

@section('content')
@if(session('success'))
<div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-4xl">
    @csrf
    @method('PUT')

    <!-- Store Information -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Toko</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium mb-1">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name', $setting->store_name) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address', $setting->address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Pajak (%)</label>
            <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', $setting->tax_rate) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Catatan Struk</label>
            <input type="text" name="receipt_footer" value="{{ old('receipt_footer', $setting->receipt_footer) }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-1">Logo</label>
            <input type="file" name="logo" class="w-full border rounded px-3 py-2">
            @if($setting->logo)
            <img src="{{ $setting->logo_url }}" alt="Logo" class="h-16 mt-2">
            @endif
        </div>
    </div>

    <!-- Bank Transfer Information -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2 mt-6">Informasi Transfer Bank</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Bank 1 - Nama Bank</label>
            <input type="text" name="bank_name_1" value="{{ old('bank_name_1', $setting->bank_name_1) }}" placeholder="Contoh: BCA" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Bank 1 - Nomor Rekening</label>
            <input type="text" name="bank_account_1" value="{{ old('bank_account_1', $setting->bank_account_1) }}" placeholder="1234567890" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Bank 1 - Atas Nama</label>
            <input type="text" name="bank_holder_1" value="{{ old('bank_holder_1', $setting->bank_holder_1) }}" placeholder="Nama Pemilik" class="w-full border rounded px-3 py-2">
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium mb-1">Bank 2 - Nama Bank</label>
            <input type="text" name="bank_name_2" value="{{ old('bank_name_2', $setting->bank_name_2) }}" placeholder="Contoh: Mandiri" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Bank 2 - Nomor Rekening</label>
            <input type="text" name="bank_account_2" value="{{ old('bank_account_2', $setting->bank_account_2) }}" placeholder="0987654321" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Bank 2 - Atas Nama</label>
            <input type="text" name="bank_holder_2" value="{{ old('bank_holder_2', $setting->bank_holder_2) }}" placeholder="Nama Pemilik" class="w-full border rounded px-3 py-2">
        </div>
    </div>

    <!-- E-Wallet Information -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2 mt-6">Informasi E-Wallet</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Nama E-Wallet</label>
            <input type="text" name="ewallet_name" value="{{ old('ewallet_name', $setting->ewallet_name) }}" placeholder="Contoh: GoPay, OVO, DANA" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nomor E-Wallet</label>
            <input type="text" name="ewallet_number" value="{{ old('ewallet_number', $setting->ewallet_number) }}" placeholder="081234567890" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Atas Nama</label>
            <input type="text" name="ewallet_holder" value="{{ old('ewallet_holder', $setting->ewallet_holder) }}" placeholder="Nama Pemilik" class="w-full border rounded px-3 py-2">
        </div>
    </div>
    <div class="mb-6">
        <label class="block text-sm font-medium mb-1">QR Code E-Wallet</label>
        <input type="file" name="qr_code_image" accept="image/*" class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Upload QR Code untuk pembayaran E-Wallet (Opsional)</p>
        @if($setting->qr_code_image)
        <div class="mt-2">
            <img src="{{ $setting->qr_code_url }}" alt="QR Code" class="h-32 border rounded">
        </div>
        @endif
    </div>

    <div class="mt-6 pt-6 border-t">
        <button type="submit" class="px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
            <i class="bi bi-save mr-2"></i>Simpan Pengaturan
        </button>
    </div>
</form>
@endsection