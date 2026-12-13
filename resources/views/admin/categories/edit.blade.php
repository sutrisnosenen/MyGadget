@extends('layouts.admin')

@section('title', 'Edit Kategori — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Edit</span>
            </nav>
            <h1>Edit Kategori</h1>
            <p>Perbarui nama kategori <strong>{{ $category->name }}</strong>.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category, 'submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection
