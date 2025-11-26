@extends('layouts.pos')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-6">
    <!-- Header Section with Navigation -->
    <div class="bg-gradient-to-r from-pink-500 to-purple-600 rounded-2xl p-6 text-white shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <h1 class="text-2xl font-bold mb-2 flex items-center">
                    <i class="fas fa-history mr-3"></i>
                    Riwayat Transaksi Saya
                </h1>
                <p class="text-pink-100">Daftar semua transaksi yang telah Anda proses</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('cashier.pos.index') }}"
                    class="px-6 py-3 bg-white text-pink-600 rounded-xl font-bold hover:bg-pink-50 transition shadow-lg transform hover:scale-105">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    Buka POS
                </a>
                <a href="{{ route('cashier.dashboard') }}"
                    class="px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white rounded-xl font-bold transition shadow-lg transform hover:scale-105">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Transaksi</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($transactions->total()) }}</h3>
                </div>
                <div class="bg-pink-100 rounded-full p-4">
                    <i class="fas fa-receipt text-3xl text-pink-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Halaman</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</h3>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-file-alt text-3xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Per Halaman</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $transactions->count() }} item</h3>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-list text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b">
            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                <i class="fas fa-list-alt mr-2 text-pink-500"></i>
                Daftar Transaksi
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-barcode mr-1"></i> Kode Transaksi
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-money-bill-wave mr-1"></i> Total
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-credit-card mr-1"></i> Metode
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-clock mr-1"></i> Waktu
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-pink-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-receipt text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-mono font-bold text-pink-600">{{ $trx->transaction_code }}</div>
                                    <div class="text-xs text-gray-500">
                                        <i class="fas fa-box mr-1"></i>
                                        {{ $trx->details->count() }} item
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-lg font-bold text-gray-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</div>
                            @if($trx->discount_amount > 0)
                            <div class="text-xs text-green-600">
                                <i class="fas fa-tag mr-1"></i>Diskon: Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $trx->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 
                                   ($trx->payment_method == 'debit' ? 'bg-blue-100 text-blue-800' : 
                                   ($trx->payment_method == 'credit' ? 'bg-purple-100 text-purple-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                <i class="fas fa-{{ $trx->payment_method == 'cash' ? 'money-bill-wave' : ($trx->payment_method == 'ewallet' ? 'wallet' : 'credit-card') }} mr-1"></i>
                                {{ strtoupper($trx->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex flex-col">
                                <span class="font-semibold text-gray-700">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $trx->created_at->format('d M Y') }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $trx->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('cashier.transactions.show', $trx->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-lg hover:from-pink-600 hover:to-purple-700 transition transform hover:scale-105 shadow-md">
                                <i class="fas fa-eye mr-2"></i>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500 text-lg font-semibold">Belum ada transaksi</p>
                                <p class="text-gray-400 text-sm mt-2">Transaksi yang Anda buat akan muncul di sini</p>
                                <a href="{{ route('cashier.pos.index') }}"
                                    class="mt-4 px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition shadow-lg">
                                    <i class="fas fa-plus mr-2"></i>
                                    Buat Transaksi Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transactions->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection