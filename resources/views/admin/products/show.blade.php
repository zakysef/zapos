@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-3xl">
    <div class="flex gap-6">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-48 h-48 object-cover rounded">
        <div>
            <h2 class="text-2xl font-bold">{{ $product->name }}</h2>
            <p class="text-gray-500">{{ $product->category->name }}</p>
            @if($product->has_discount)
            <div class="mt-3 flex items-center gap-3">
                <p class="text-lg text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</p>
                <span class="px-3 py-1 bg-green-500 text-white text-sm font-bold rounded-full">{{ $product->discount_label }}</span>
            </div>
            <p class="mt-1 text-sm text-gray-600">Hemat: Rp {{ number_format($product->discount_amount, 0, ',', '.') }}</p>
            @else
            <p class="mt-3 text-xl font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            @endif
            <p class="mt-1">Stok: <span class="font-semibold">{{ $product->stock }}</span></p>
            <p class="mt-4 text-gray-700">{{ $product->description }}</p>
        </div>
    </div>
</div>
@endsection