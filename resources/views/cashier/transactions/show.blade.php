@extends('layouts.pos')

@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('cashier.transactions') }}" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-semibold transition">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Riwayat Transaksi
        </a>
    </div>

    <!-- Transaction Detail Card -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="gradient-pink p-6 text-white">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold">
                    <i class="fas fa-receipt mr-2"></i>Detail Transaksi
                </h3>
                <a href="{{ route('cashier.pos.receipt', $transaction->id) }}" target="_blank" class="px-4 py-2 bg-white text-pink-600 rounded-lg font-semibold hover:bg-pink-50 transition">
                    <i class="fas fa-print mr-2"></i>Cetak
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4">
            <!-- Header Info -->
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-4 rounded-lg border-2 border-pink-200">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-600 mb-1">Kode Transaksi</p>
                        <p class="font-mono font-bold text-lg text-gray-800">{{ $transaction->transaction_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 mb-1">Tanggal & Waktu</p>
                        <p class="font-semibold text-gray-800">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Kasir Info -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-xs text-gray-600 mb-1"><i class="fas fa-user mr-1"></i>Kasir</p>
                    <p class="font-semibold text-gray-800">{{ $transaction->user->name }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-xs text-gray-600 mb-1"><i class="fas fa-credit-card mr-1"></i>Metode Pembayaran</p>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase {{ $transaction->payment_method === 'cash' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $transaction->payment_method }}
                    </span>
                </div>
            </div>

            <!-- Products Table -->
            <div>
                <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-shopping-cart mr-2 text-pink-500"></i>Detail Produk
                </h4>
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Produk</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600">Qty</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Harga</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaction->details as $detail)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-800">{{ $detail->product->name }}</td>
                                <td class="px-4 py-3 text-sm text-center font-semibold">{{ $detail->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm text-right font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="bg-gradient-to-r from-pink-500 to-purple-500 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm">Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>

                @if($transaction->discount_amount > 0)
                <div class="flex items-center justify-between mb-2 text-yellow-200">
                    <span class="text-sm"><i class="fas fa-tag mr-1"></i>Diskon</span>
                    <span class="font-semibold">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="border-t border-white border-opacity-30 pt-2 mt-2">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold">TOTAL</span>
                        <span class="text-2xl font-bold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($transaction->payment_method === 'cash' && $transaction->cash_amount)
                <div class="mt-3 pt-3 border-t border-white border-opacity-30">
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span>Tunai</span>
                        <span>Rp {{ number_format($transaction->cash_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span>Kembalian</span>
                        <span class="font-semibold">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-4">
                <a href="{{ route('cashier.transactions') }}" class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition text-center">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <a href="{{ route('cashier.pos.receipt', $transaction->id) }}" target="_blank" class="flex-1 px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition text-center">
                    <i class="fas fa-print mr-2"></i>Cetak Ulang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection