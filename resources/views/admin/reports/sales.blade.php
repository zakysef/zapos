@extends('layouts.admin')

@section('title', 'Laporan Penjualan Detail')
@section('page-title', 'Laporan Penjualan Detail')
@section('page-description', 'Detail transaksi penjualan dengan filter lengkap')

@section('content')
<!-- Filter Section -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">
        <i class="fas fa-filter mr-2 text-pink-500"></i>Filter Laporan
    </h3>
    <form method="GET" action="{{ route('admin.reports.sales') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Date From -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="from" value="{{ request('from', date('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
            </div>

            <!-- Date To -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" name="to" value="{{ request('to', date('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua Status</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Payment Method Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
                    <option value="">Semua Metode</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="debit" {{ request('payment_method') == 'debit' ? 'selected' : '' }}>Debit</option>
                    <option value="credit" {{ request('payment_method') == 'credit' ? 'selected' : '' }}>Credit</option>
                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3 items-center flex-wrap">
            <button type="submit" class="gradient-pink px-6 py-2 text-white rounded-lg font-semibold hover:opacity-90 transition shadow-lg">
                <i class="fas fa-search mr-2"></i>Terapkan Filter
            </button>
            @if(request()->hasAny(['from', 'to', 'status', 'payment_method']))
            <a href="{{ route('admin.reports.sales') }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition">
                <i class="fas fa-times mr-2"></i>Reset Filter
            </a>
            @endif

            <!-- Export Buttons with Current Filters -->
            <div class="ml-auto flex gap-2">
                <button type="submit" formaction="{{ route('admin.reports.export-pdf') }}" formmethod="GET"
                    class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition flex items-center">
                    <i class="fas fa-file-pdf mr-2"></i>PDF
                </button>
                <button type="submit" formaction="{{ route('admin.reports.export-excel') }}" formmethod="GET"
                    class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>Excel
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Summary Section -->
@if(isset($summary))
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Penjualan</p>
                <p class="text-3xl font-bold mt-2">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-5xl text-blue-200 opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Jumlah Transaksi</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($summary['count'], 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-receipt text-5xl text-purple-200 opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-pink-100 text-sm font-medium">Rata-rata Transaksi</p>
                <p class="text-3xl font-bold mt-2">Rp {{ number_format($summary['avg'], 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-chart-line text-5xl text-pink-200 opacity-50"></i>
        </div>
    </div>
</div>
@endif

<!-- Transactions Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gradient-to-r from-pink-500 to-purple-500 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Kode Transaksi</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Kasir</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Metode Pembayaran</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold uppercase">Total</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($transactions as $trx)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <span class="font-mono font-semibold text-gray-800">{{ $trx->transaction_code }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $trx->user->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase
                            {{ $trx->payment_method === 'cash' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $trx->payment_method === 'debit' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $trx->payment_method === 'credit' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $trx->payment_method === 'qris' ? 'bg-orange-100 text-orange-700' : '' }}">
                            {{ $trx->payment_method }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $trx->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $trx->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $trx->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ ucfirst($trx->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="font-bold text-lg text-gray-800">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <div>{{ $trx->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $trx->created_at->format('H:i') }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-inbox text-6xl mb-4 opacity-30"></i>
                        <p class="text-lg">Tidak ada data transaksi</p>
                        <p class="text-sm mt-2">Coba ubah filter pencarian</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($transactions->hasPages())
<div class="mt-6 bg-white rounded-xl shadow-lg p-6">
    {{ $transactions->links() }}
</div>
@endif
@endsection