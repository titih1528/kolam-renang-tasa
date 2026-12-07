@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
<form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @include('admin.galeri._form', ['item' => null])
</form>
@endsection
