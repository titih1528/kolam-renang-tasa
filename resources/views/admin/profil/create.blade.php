@extends('layouts.admin')

@section('title', 'Tambah Profil Perusahaan')

@section('content')
<form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @include('admin.profil._form', ['item' => null])
</form>
@endsection
