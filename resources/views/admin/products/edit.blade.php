@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    @include('admin.products.partials.form', ['product' => $product])
</form>
@endsection