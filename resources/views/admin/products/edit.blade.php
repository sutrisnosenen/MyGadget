@extends('layouts.admin')

@section('title', 'Edit Produk — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.products.index') }}">Kelola Produk</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Edit</span>
            </nav>
            <h1>Edit Produk</h1>
            <p>Perbarui informasi untuk <strong>{{ $product->name }}</strong>.</p>
        </div>

        <a class="btn btn--outline" href="{{ route('catalog.show', $product) }}" target="_blank" rel="noopener">Lihat di katalog</a>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product, 'submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection
