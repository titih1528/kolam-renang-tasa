@extends('layouts.admin')

@section('title', 'Ubah Produk / Layanan')

@section('content')
<form action="{{ route('admin.layanan.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @method('PUT')
    @include('admin.layanan._form')
</form>
@endsection
