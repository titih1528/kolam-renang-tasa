@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
<form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @include('admin.artikel._form', ['item' => null])
</form>
@endsection
