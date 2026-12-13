@extends('layouts.admin')

@section('title', 'Tambah Kategori — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Tambah</span>
            </nav>
            <h1>Tambah Kategori</h1>
            <p>Kategori baru langsung tersedia pada form produk dan filter katalog.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        @include('admin.categories._form', ['category' => $category, 'submitLabel' => 'Simpan Kategori'])
    </form>
@endsection
