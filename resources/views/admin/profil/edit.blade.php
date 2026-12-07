@extends('layouts.admin')

@section('title', 'Ubah Profil Perusahaan')

@section('content')
<form action="{{ route('admin.profil.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @method('PUT')
    @include('admin.profil._form')
</form>
@endsection
