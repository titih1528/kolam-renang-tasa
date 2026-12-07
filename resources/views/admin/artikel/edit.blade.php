@extends('layouts.admin')

@section('title', 'Ubah Artikel')

@section('content')
<form action="{{ route('admin.artikel.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm border-0" novalidate>
    @csrf
    @method('PUT')
    @include('admin.artikel._form')
</form>
@endsection
