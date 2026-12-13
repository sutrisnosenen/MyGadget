@extends('layouts.admin')

@section('title', 'Dashboard Admin — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Dashboard</h1>
            <p>Ringkasan katalog MyGadget hari ini.</p>
        </div>

        <a class="btn btn--primary" href="{{ route('admin.products.create') }}">
            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-card__label">Total produk</span>
            <strong class="stat-card__value">{{ $productCount }}</strong>
            <span class="stat-card__note">Semua produk di katalog</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__label">Kategori</span>
            <strong class="stat-card__value">{{ $categoryCount }}</strong>
            <span class="stat-card__note">Kelompok produk aktif</span>
        </div>
        <div class="stat-card stat-card--ok">
            <span class="stat-card__label">Produk tersedia</span>
            <strong class="stat-card__value">{{ $availableCount }}</strong>
            <span class="stat-card__note">Status stok Tersedia</span>
        </div>
        <div class="stat-card stat-card--muted">
            <span class="stat-card__label">Produk habis</span>
            <strong class="stat-card__value">{{ $outOfStockCount }}</strong>
            <span class="stat-card__note">Status stok Habis</span>
        </div>
    </div>

    <div class="panel">
        <div class="panel__toolbar">
            <h2 class="panel__title">Produk terbaru</h2>
            <a class="link-arrow" href="{{ route('admin.products.index') }}">
                Kelola semua produk
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        @if ($latestProducts->isEmpty())
            <div class="empty-state empty-state--sm">
                <h2>Belum ada produk</h2>
                <p>Mulai isi katalog dengan menambahkan produk pertama.</p>
                <a class="btn btn--primary" href="{{ route('admin.products.create') }}">Tambah Produk</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col" class="table__actions-head">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestProducts as $product)
                            <tr>
                                <td>
                                    <div class="table__product">
                                        <img src="{{ asset($product->image) }}" alt="" class="table__thumb" loading="lazy">
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <span>{{ $product->brand }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge--{{ $product->category }}">{{ $product->categoryLabel() }}</span></td>
                                <td class="table__price">{{ $product->formatted_price }}</td>
                                <td>{{ $product->stock_status }}</td>
                                <td>
                                    <div class="table__actions">
                                        <a class="btn btn--secondary btn--xs" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
