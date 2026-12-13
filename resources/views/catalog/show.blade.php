@extends('layouts.app')

@section('title', $product->name.' — MyGadget')
@section('description', $product->short_description)

@section('content')
    <section class="section section--tight detail-page">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('catalog.index') }}">Katalog</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $product->name }}</span>
            </nav>

            <div class="detail">
                <div class="detail__media">
                    <div class="detail__image">
                        <img src="{{ asset($product->image) }}" alt="Foto {{ $product->name }}">
                        <span class="badge badge--{{ $product->category }}">{{ $product->categoryLabel() }}</span>
                    </div>
                    <p class="detail__caption">Foto ilustrasi produk. Kondisi dan kelengkapan dikonfirmasi saat menghubungi sales.</p>
                </div>

                <div class="detail__info">
                    <div class="detail__meta">
                        <span class="detail__brand">{{ $product->brand }}</span>
                        <span class="stock stock--{{ strtolower(str_replace('-', '', $product->stock_status)) }}">
                            {{ $product->stock_status }}
                        </span>
                    </div>

                    <h1>{{ $product->name }}</h1>
                    <p class="detail__short">{{ $product->short_description }}</p>

                    <div class="detail__price-box">
                        <span class="detail__price-label">Harga</span>
                        <strong class="price price--xl">{{ $product->formatted_price }}</strong>
                        <span class="detail__price-note">Harga dapat berubah. Konfirmasi ketersediaan stok via WhatsApp.</span>
                    </div>

                    @if ($product->isIphone() && ! empty($product->iphoneDetails()))
                        <div class="iphone-info">
                            <div class="iphone-info__head">
                                <span class="eyebrow">Informasi unit iPhone</span>
                                <p>Detail kondisi unit yang dicek sebelum transaksi.</p>
                            </div>
                            <div class="iphone-info__grid">
                                @foreach ($product->iphoneDetails() as $detail)
                                    <div class="iphone-info__item">
                                        <span>{{ $detail['label'] }}</span>
                                        <strong class="iphone-badge {{ $detail['label'] === 'Battery health' ? 'iphone-badge--battery' : '' }}">{{ $detail['value'] }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <dl class="fact-grid">
                        <div>
                            <dt>Kategori</dt>
                            <dd>{{ $product->categoryLabel() }}</dd>
                        </div>
                        <div>
                            <dt>Merek</dt>
                            <dd>{{ $product->brand }}</dd>
                        </div>
                        <div>
                            <dt>Stok</dt>
                            <dd>{{ $product->stock_status }}</dd>
                        </div>
                        @if ($product->isIphone() && $product->iphone_condition)
                            <div>
                                <dt>Kondisi</dt>
                                <dd>{{ $product->iphone_condition }}</dd>
                            </div>
                        @else
                            <div>
                                <dt>Layanan</dt>
                                <dd>Sales MyGadget</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="detail__actions">
                        <a class="btn btn--wa btn--lg" href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener">
                            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.9-4.45 9.9-9.91S17.5 2 12.04 2Zm5.8 14.05c-.24.68-1.42 1.3-1.96 1.35-.54.05-1.05.24-3.53-.74-2.99-1.18-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.59-.37.79-.37h.57c.18.01.42-.07.66.5.24.58.83 2.03.9 2.18.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.5-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.65-.08.18-.2.74-.86.94-1.16.2-.3.4-.25.66-.15.27.1 1.7.8 1.99.95.29.15.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
                            Hubungi via WhatsApp
                        </a>
                        <a class="btn btn--outline btn--lg" href="{{ route('catalog.index') }}">Kembali ke katalog</a>
                    </div>

                    <div class="store-card">
                        <span class="store-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.6 8.6 0 0 1-3.8-.9L3 20.5l1.5-4.4A8.4 8.4 0 1 1 21 11.5Z"/>
                            </svg>
                        </span>
                        <div>
                            <h2>Butuh bantuan memilih?</h2>
                            <p>
                                Tanyakan stok, kondisi unit, dan kelengkapan langsung ke sales MyGadget.
                                <a href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">Chat sales via WhatsApp</a>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail__body">
                <div class="detail__description">
                    <span class="eyebrow">Tentang produk</span>
                    <h2>Deskripsi</h2>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="spec-card">
                    <span class="eyebrow">Spesifikasi</span>
                    <h2>Spesifikasi utama</h2>

                    @if (empty($product->specs))
                        <p class="muted">Spesifikasi produk ini belum ditambahkan.</p>
                    @else
                        <dl class="spec-list">
                            @foreach ($product->specs as $label => $value)
                                <div>
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>

            @if ($relatedProducts->isNotEmpty())
                <div class="related">
                    <div class="section-head">
                        <div>
                            <span class="eyebrow">Produk lainnya</span>
                            <h2>Masih di kategori {{ $product->categoryLabel() }}</h2>
                        </div>
                        <a class="link-arrow" href="{{ route('catalog.index', ['kategori' => $product->category]) }}">
                            Lihat kategori
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>

                    <div class="product-grid">
                        @foreach ($relatedProducts as $related)
                            @include('partials.product-card', ['product' => $related])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div class="mobile-bar" role="group" aria-label="Aksi cepat produk">
        <div class="mobile-bar__price">
            <span>Harga</span>
            <strong>{{ $product->formatted_price }}</strong>
        </div>
        <a class="btn btn--wa" href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener">
            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.9-4.45 9.9-9.91S17.5 2 12.04 2Zm5.8 14.05c-.24.68-1.42 1.3-1.96 1.35-.54.05-1.05.24-3.53-.74-2.99-1.18-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.59-.37.79-.37h.57c.18.01.42-.07.66.5.24.58.83 2.03.9 2.18.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.5-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.65-.08.18-.2.74-.86.94-1.16.2-.3.4-.25.66-.15.27.1 1.7.8 1.99.95.29.15.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
            Chat WhatsApp
        </a>
    </div>
@endsection
