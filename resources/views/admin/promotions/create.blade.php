@extends('layouts.admin')

@section('title', 'Tambah Promosi')
@section('page-title', 'Tambah Promosi')

@section('content')
<form action="{{ route('admin.promotions.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf
    @include('admin.promotions.partials.form', ['promotion' => null])
</form>
@endsection