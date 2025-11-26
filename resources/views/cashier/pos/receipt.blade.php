@extends('layouts.pos')

@section('title', 'Struk Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ $setting->store_name }}</h1>
        <p class="text-sm text-gray-500">{{ $setting->address }} | {{ $setting->phone }}</p>
    </div>

    <div class="flex justify-between text-sm text-gray-600 mb-4">
        <div>
            <p>Kode: <span class="font-semibold">{{ $transaction->transaction_code }}</span></p>
            <p>Kasir: <span class="font-semibold">{{ $transaction->user->name }}</span></p>
        </div>
        <div class="text-right">
            <p>{{ $transaction->created_at->format('d M Y') }}</p>
            <p>{{ $transaction->created_at->format('H:i') }}</p>
        </div>
    </div>

    <table class="w-full text-sm mb-4">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Produk</th>
                <th class="text-center py-2">Qty</th>
                <th class="text-right py-2">Harga</th>
                <th class="text-right py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
            <tr class="border-b">
                <td class="py-2">{{ $detail->product->name }}</td>
                <td class="py-2 text-center">{{ $detail->quantity }}</td>
                <td class="py-2 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                <td class="py-2 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="space-y-1 text-sm">
        <div class="flex justify-between">
            <span>Total</span>
            <span class="font-semibold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Dibayar</span>
            <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Metode</span>
            <span class="uppercase">{{ $transaction->payment_method }}</span>
        </div>
    </div>

    <div class="text-center mt-6 text-gray-600">
        <p class="text-sm">{{ $setting->receipt_footer }}</p>
        <a href="{{ route('cashier.pos.index') }}" class="inline-block mt-4 px-4 py-2 bg-pink-500 text-white rounded-lg">Transaksi Baru</a>
    </div>
</div>
@endsection