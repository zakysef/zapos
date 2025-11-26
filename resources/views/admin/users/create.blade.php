@extends('layouts.admin')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User')

@section('content')
<form action="{{ route('admin.users.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Role</label>
        <select name="role" class="w-full border rounded px-3 py-2">
            <option value="cashier">Cashier</option>
            <option value="admin">Admin</option>
            <option value="customer">Customer</option>
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required>
        </div>
    </div>
    <div class="mb-4">
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_active" value="1" class="mr-2" checked>
            Aktif
        </label>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
        <button class="px-4 py-2 bg-pink-500 text-white rounded">Simpan</button>
    </div>
</form>
@endsection