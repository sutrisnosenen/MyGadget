@extends('layouts.admin')

@section('title', 'Kelola Produk — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Kelola Produk</h1>
            <p>Semua produk yang tampil di katalog pengunjung.</p>
        </div>

        <a class="btn btn--primary" href="{{ route('admin.products.create') }}">
            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="panel">
        <div class="panel__toolbar">
            <form class="search-form search-form--sm" method="GET" action="{{ route('admin.products.index') }}" role="search">
                <label class="sr-only" for="admin-q">Cari produk</label>
                <span class="search-form__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </span>
                <input type="search" id="admin-q" name="q" value="{{ $search }}" placeholder="Cari nama atau merek...">
                <button class="btn btn--secondary" type="submit">Cari</button>
            </form>

            <span class="panel__count">{{ $products->total() }} produk</span>
        </div>

        @if ($products->isEmpty())
            <div class="empty-state empty-state--sm">
                <h2>Tidak ada produk</h2>
                <p>Belum ada produk yang cocok. Tambahkan produk baru atau ubah kata kunci pencarian.</p>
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
                            <th scope="col">Unggulan</th>
                            <th scope="col" class="table__actions-head">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="table__product">
                                        <img src="{{ asset($product->image) }}" alt="" class="table__thumb" loading="lazy">
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <span>{{ $product->brand }}@if ($product->isIphone() && $product->iphone_condition) &middot; {{ $product->iphone_condition }}@endif</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge--{{ $product->category }}">{{ $product->categoryLabel() }}</span></td>
                                <td class="table__price">{{ $product->formatted_price }}</td>
                                <td>{{ $product->stock_status }}</td>
                                <td>
                                    @if ($product->is_featured)
                                        <span class="pill pill--yes">Ya</span>
                                    @else
                                        <span class="pill">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="table__actions">
                                        <a class="btn btn--outline btn--xs" href="{{ route('catalog.show', $product) }}" target="_blank" rel="noopener">Lihat</a>
                                        <a class="btn btn--secondary btn--xs" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--danger btn--xs" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="panel__footer">
                @include('partials.pagination', ['paginator' => $products])
            </div>
        @endif
    </div>
@endsection
