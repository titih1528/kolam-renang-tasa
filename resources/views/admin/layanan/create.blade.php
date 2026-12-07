@extends('layouts.admin')

@section('title', 'Tambah Produk / Layanan')

@section('content')
<form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @include('admin.layanan._form', ['item' => null])
</form>
@endsection
