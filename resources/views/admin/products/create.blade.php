@extends('layouts.admin')

@section('title', 'Tambah Produk — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.products.index') }}">Kelola Produk</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Tambah</span>
            </nav>
            <h1>Tambah Produk</h1>
            <p>Produk baru akan langsung tampil di katalog setelah disimpan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.products._form', ['product' => $product, 'submitLabel' => 'Simpan Produk'])
    </form>
@endsection
