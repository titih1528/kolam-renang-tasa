@extends('layouts.admin')

@section('title', 'Ubah Foto Galeri')

@section('content')
<form action="{{ route('admin.galeri.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @method('PUT')
    @include('admin.galeri._form')
</form>
@endsection
