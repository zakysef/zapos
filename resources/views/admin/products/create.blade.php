@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf
    @include('admin.products.partials.form', ['product' => null])
</form>
@endsection