@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<!-- Filters -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 gap-4">
            <div class="flex-1 flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <!-- Search -->
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Nama atau email..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>

                <!-- Role Filter -->
                <select name="role" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="cashier" {{ request('role') == 'cashier' ? 'selected' : '' }}>Kasir</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                </select>

                <!-- Status Filter -->
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <!-- Filter Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.users.create') }}" class="gradient-pink px-6 py-2 rounded-lg text-white font-semibold flex items-center space-x-2 hover:opacity-90 transition">
                <i class="fas fa-plus"></i>
                <span>Tambah User</span>
            </a>
        </div>
    </form>
</div>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold">Daftar User</h2>
    <a href="{{ route('admin.users.create') }}" class="gradient-pink px-6 py-2 text-white rounded-lg font-semibold hover:opacity-90 transition">
        <i class="fas fa-plus mr-2"></i>Tambah User
    </a>
</div>

@if(session('success'))
<div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow">
    <table class="min-w-full">
        <thead class="bg-gradient-to-r from-pink-500 to-purple-500 text-white">
            <tr class="text-left text-sm">
                <th class="px-6 py-4 font-semibold uppercase">Nama</th>
                <th class="px-6 py-4 font-semibold uppercase">Email</th>
                <th class="px-6 py-4 font-semibold uppercase">Role</th>
                <th class="px-6 py-4 font-semibold uppercase">Status</th>
                <th class="px-6 py-4 font-semibold uppercase w-64">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                <td class="px-6 py-4">
                    <span class="uppercase px-3 py-1 text-xs font-semibold rounded-full
                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                        {{ $user->role === 'cashier' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $user->role === 'customer' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ $user->role }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($user->is_active)
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                        <i class="fas fa-check-circle mr-1"></i>Aktif
                    </span>
                    @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold">
                        <i class="fas fa-times-circle mr-1"></i>Nonaktif
                    </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-semibold transition">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 {{ $user->is_active ? 'bg-yellow-100 hover:bg-yellow-200 text-yellow-700' : 'bg-green-100 hover:bg-green-200 text-green-700' }} rounded-lg text-sm font-semibold transition">
                                <i class="fas fa-power-off mr-1"></i>{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-semibold transition">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-users text-6xl mb-4 opacity-30"></i>
                    <p>Belum ada user</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection