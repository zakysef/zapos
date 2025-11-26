@extends('layouts.admin')

@section('title', 'Edit Promosi')
@section('page-title', 'Edit Promosi')

@section('content')
<form action="{{ route('admin.promotions.update', $promotion) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    @include('admin.promotions.partials.form', ['promotion' => $promotion])
</form>
@endsection