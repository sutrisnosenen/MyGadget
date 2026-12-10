@extends('layouts.app')

@section('title', 'Katalog Gadget — MyGadget')
@section('description', 'Cari dan filter produk HP, iPhone, dan laptop di katalog MyGadget. Lengkap dengan harga, spesifikasi, dan tombol WhatsApp.')

@section('content')
    <section class="page-head">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Katalog</span>
            </nav>

            <div class="page-head__content">
                <div>
                    <span class="eyebrow">Katalog Produk</span>
                    <h1>Pilih gadget yang paling cocok untukmu.</h1>
                    <p>
                        {{ $totalProducts }} produk dari MyGadget Official Store. Gunakan pencarian
                        atau filter kategori untuk mempersempit pilihan.
                    </p>
                </div>
            </div>

            <form class="search-form" method="GET" action="{{ route('catalog.index') }}" role="search">
                <label class="sr-only" for="q">Cari produk berdasarkan nama atau merek</label>
                <span class="search-form__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </span>
                <input
                    type="search"
                    id="q"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari iPhone, Samsung, MacBook..."
                    autocomplete="off"
                >
                <input type="hidden" name="kategori" value="{{ $category }}">
                <button class="btn btn--primary" type="submit">Cari</button>
            </form>

            <div class="chip-row" role="group" aria-label="Filter kategori">
                <a class="chip {{ $category === 'semua' ? 'is-active' : '' }}"
                   href="{{ route('catalog.index', array_filter(['q' => $search])) }}">
                    Semua Produk
                </a>
                <a class="chip {{ $category === 'android' ? 'is-active' : '' }}"
                   href="{{ route('catalog.index', array_filter(['q' => $search, 'kategori' => 'android'])) }}">
                    Smartphone Android
                </a>
                <a class="chip {{ $category === 'iphone' ? 'is-active' : '' }}"
                   href="{{ route('catalog.index', array_filter(['q' => $search, 'kategori' => 'iphone'])) }}">
                    iPhone
                </a>
                <a class="chip {{ $category === 'laptop' ? 'is-active' : '' }}"
                   href="{{ route('catalog.index', array_filter(['q' => $search, 'kategori' => 'laptop'])) }}">
                    Laptop
                </a>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="catalog-toolbar">
                <p class="catalog-meta">
                    Menampilkan
                    <strong>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $products->total() }}</strong> produk
                    @if ($search !== '')
                        untuk pencarian &ldquo;{{ $search }}&rdquo;
                    @endif
                </p>

                @if ($search !== '' || $category !== 'semua')
                    <a class="link-reset" href="{{ route('catalog.index') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                        Reset pencarian
                    </a>
                @endif
            </div>

            @if ($products->isEmpty())
                <div class="empty-state">
                    <span class="empty-state__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
                    </span>
                    <h2>Produk tidak ditemukan</h2>
                    <p>
                        Tidak ada produk yang cocok dengan pencarian atau kategori tersebut.
                        Coba kata kunci lain seperti &ldquo;iPhone&rdquo; atau &ldquo;laptop&rdquo;.
                    </p>
                    <a class="btn btn--primary" href="{{ route('catalog.index') }}">Lihat semua produk</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $products])
            @endif
        </div>
    </section>
@endsection
