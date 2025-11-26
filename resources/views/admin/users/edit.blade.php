@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ $user->name }}" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ $user->email }}" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Role</label>
        <select name="role" class="w-full border rounded px-3 py-2">
            <option value="cashier" {{ $user->role === 'cashier' ? 'selected' : '' }}>Cashier</option>
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password (opsional)</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
        </div>
    </div>
    <div class="mb-4">
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_active" value="1" class="mr-2" {{ $user->is_active ? 'checked' : '' }}>
            Aktif
        </label>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
        <button class="px-4 py-2 bg-pink-500 text-white rounded">Simpan</button>
    </div>
</form>
@endsection