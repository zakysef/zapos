@extends('layouts.admin')

@section('title', 'Manajemen Promosi')
@section('page-title', 'Manajemen Promosi')

@section('content')
@if(session('success'))
<div class="p-4 bg-green-100 text-green-700 rounded-lg mb-6 flex items-center">
    <i class="fas fa-check-circle mr-3"></i>
    {{ session('success') }}
</div>
@endif

<!-- Filter & Actions -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <form method="GET" action="{{ route('admin.promotions.index') }}" class="space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 gap-4">
            <div class="flex-1 flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <!-- Search -->
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Nama promosi..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>

                <!-- Type Filter -->
                <select name="type" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua Tipe</option>
                    <option value="percent_discount" {{ request('type') == 'percent_discount' ? 'selected' : '' }}>Diskon Persen</option>
                    <option value="fixed_discount" {{ request('type') == 'fixed_discount' ? 'selected' : '' }}>Diskon Nominal</option>
                    <option value="buy_x_get_y" {{ request('type') == 'buy_x_get_y' ? 'selected' : '' }}>Buy X Get Y</option>
                    <option value="min_purchase" {{ request('type') == 'min_purchase' ? 'selected' : '' }}>Min Purchase</option>
                </select>

                <!-- Status Filter -->
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                </select>

                <!-- Filter Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.promotions.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.promotions.create') }}" class="gradient-pink px-6 py-2 rounded-lg text-white font-semibold flex items-center space-x-2 hover:opacity-90 transition">
                <i class="fas fa-plus"></i>
                <span>Tambah Promosi</span>
            </a>
        </div>
    </form>
</div>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-tags mr-2 text-pink-500"></i>Daftar Promosi
    </h2>
    <a href="{{ route('admin.promotions.create') }}" class="gradient-pink px-6 py-3 text-white rounded-lg hover:opacity-90 transition font-semibold shadow-lg">
        <i class="fas fa-plus mr-2"></i>Tambah Promosi
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-pink-500 to-purple-500 text-white">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Nama Promosi</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Tipe</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Nilai</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Periode</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Prioritas</th>
                <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($promotions as $promo)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">{{ $promo->name }}</div>
                    @if($promo->description)
                    <div class="text-sm text-gray-500 mt-1">{{ Str::limit($promo->description, 50) }}</div>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                        {{ $promo->type_label }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm font-medium">
                    @if($promo->type == 'percent_discount')
                    <span class="text-green-600">{{ $promo->discount_value }}%</span>
                    @elseif($promo->type == 'fixed_discount')
                    <span class="text-green-600">Rp {{ number_format($promo->discount_value, 0, ',', '.') }}</span>
                    @elseif($promo->type == 'buy_x_get_y')
                    <span class="text-purple-600">Beli {{ $promo->buy_quantity }} Gratis {{ $promo->get_quantity }}</span>
                    @elseif($promo->type == 'min_purchase')
                    <div class="text-orange-600">Min Rp {{ number_format($promo->min_purchase_amount, 0, ',', '.') }}</div>
                    @if($promo->discount_value)
                    <div class="text-green-600 text-xs mt-1">Diskon: Rp {{ number_format($promo->discount_value, 0, ',', '.') }}</div>
                    @endif
                    @endif
                </td>
                <td class="px-6 py-4 text-sm">
                    @if($promo->start_date || $promo->end_date)
                    <div class="font-medium text-gray-800">{{ $promo->start_date ? $promo->start_date->format('d M Y') : '-' }}</div>
                    <div class="text-gray-500">s/d {{ $promo->end_date ? $promo->end_date->format('d M Y') : '-' }}</div>
                    @else
                    <span class="text-gray-500 italic">Tidak Terbatas</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm">
                    @if($promo->status_label == 'Aktif')
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                        <i class="fas fa-check-circle mr-1"></i>Aktif
                    </span>
                    @elseif($promo->status_label == 'Nonaktif')
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                        <i class="fas fa-times-circle mr-1"></i>Nonaktif
                    </span>
                    @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">{{ $promo->status_label }}</span>
                    @endif
                    @if($promo->stackable)
                    <div class="text-xs text-blue-600 mt-1 font-medium">
                        <i class="fas fa-layer-group mr-1"></i>Stackable
                    </div>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full font-bold">{{ $promo->priority }}</span>
                </td>
                <td class="px-6 py-4 text-sm">
                    <div class="flex gap-2">
                        <form action="{{ route('admin.promotions.toggle-status', $promo) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 {{ $promo->is_active ? 'bg-yellow-100 hover:bg-yellow-200 text-yellow-700' : 'bg-green-100 hover:bg-green-200 text-green-700' }} rounded-lg font-semibold transition" title="{{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                <i class="fas fa-power-off"></i>
                            </button>
                        </form>
                        <a href="{{ route('admin.promotions.edit', $promo) }}" class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg font-semibold transition" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.promotions.destroy', $promo) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus promosi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg font-semibold transition" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-tags text-6xl mb-4 opacity-30"></i>
                    <p class="text-lg">Belum ada promosi</p>
                    <a href="{{ route('admin.promotions.create') }}" class="inline-block mt-4 gradient-pink px-6 py-2 rounded-lg text-white font-semibold hover:opacity-90 transition">
                        Tambah Promosi Pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($promotions->hasPages())
<div class="mt-6 bg-white rounded-xl shadow-lg p-6">
    {{ $promotions->links() }}
</div>
@endif
@endsection