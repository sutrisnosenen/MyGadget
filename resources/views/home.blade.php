@extends('layouts.app')

@section('title', 'MyGadget — Temukan Gadget Impianmu')
@section('description', 'Katalog digital HP, iPhone, dan laptop dengan informasi harga, spesifikasi, dan ketersediaan yang jelas. Hubungi sales langsung melalui WhatsApp.')

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__copy">
                <span class="eyebrow">
                    <span class="eyebrow__dot" aria-hidden="true"></span>
                    {{ config('mygadget.tagline') }}
                </span>

                <h1 class="hero__title">Selamat Datang di <span class="text-accent">MyGadget</span>!</h1>
                <p class="hero__subtitle">Temukan Gadget Impianmu.</p>
                <p class="hero__desc">
                    Bandingkan harga, baca spesifikasi, dan tanyakan stok langsung
                    ke sales tanpa perlu membuat akun.
                </p>

                <div class="hero__actions">
                    <a class="btn btn--primary btn--lg" href="{{ route('catalog.index') }}">
                        Jelajahi Katalog
                        <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a class="btn btn--outline btn--lg" href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">
                        <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.9-4.45 9.9-9.91S17.5 2 12.04 2Zm5.8 14.05c-.24.68-1.42 1.3-1.96 1.35-.54.05-1.05.24-3.53-.74-2.99-1.18-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.59-.37.79-.37h.57c.18.01.42-.07.66.5.24.58.83 2.03.9 2.18.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.5-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.65-.08.18-.2.74-.86.94-1.16.2-.3.4-.25.66-.15.27.1 1.7.8 1.99.95.29.15.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
                        Hubungi Sales
                    </a>
                </div>

                <ul class="hero__stats">
                    <li>
                        <strong>{{ $totalProducts }}</strong>
                        <span>Produk pilihan</span>
                    </li>
                    <li>
                        <strong>3</strong>
                        <span>Kategori gadget</span>
                    </li>
                    <li>
                        <strong>Cepat</strong>
                        <span>Respon via WhatsApp</span>
                    </li>
                </ul>
            </div>

            <div class="hero__visual">
                <div class="hero__image-wrap">
                    <img src="{{ $heroImageUrl }}"
                         alt="Koleksi smartphone dan laptop yang tersedia di MyGadget"
                         class="hero__image"
                         fetchpriority="high"
                         decoding="async">
                </div>

                <div class="floating-card floating-card--price">
                    <span class="floating-card__label">Harga transparan</span>
                    <strong>Tanpa biaya tersembunyi</strong>
                </div>

                <div class="floating-card floating-card--spec">
                    <span class="floating-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></svg>
                    </span>
                    <div>
                        <strong>Spesifikasi lengkap</strong>
                        <span>Tersusun dan mudah dibaca</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BANNER PROMOSI (hanya tampil bila admin sudah mengunggah) --}}
    @if ($bannerImage)
        <section class="section section--tight">
            <div class="container">
                <div class="promo-banner">
                    <img src="{{ $bannerImage->url() }}"
                         alt="{{ $bannerImage->title }}"
                         class="promo-banner__image"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
        </section>
    @endif

    {{-- KATEGORI --}}
    <section class="section section--tight">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Kategori Produk</span>
                    <h2>Mulai dari kebutuhanmu</h2>
                </div>
                <a class="link-arrow" href="{{ route('catalog.index') }}">
                    Lihat semua produk
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            <div class="category-grid">
                @foreach ($categories as $category)
                    <a class="category-card" href="{{ route('catalog.index', ['kategori' => $category->slug]) }}">
                        <span class="category-card__icon" aria-hidden="true">
                            @switch($category->slug)
                                @case('android')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="6" y="2.5" width="12" height="19" rx="2.6"/>
                                        <path d="M11 18.5h2"/>
                                        <path d="M9.5 5h5"/>
                                    </svg>
                                    @break
                                @case('iphone')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="6" y="2.5" width="12" height="19" rx="2.6"/>
                                        <path d="M8.5 4.5h7"/>
                                        <circle cx="12" cy="17.2" r="1.2"/>
                                    </svg>
                                    @break
                                @case('laptop')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="5" width="16" height="11" rx="1.8"/>
                                        <path d="M2.5 19.5h19"/>
                                    </svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3.5" y="6" width="17" height="12" rx="2"/>
                                        <path d="M8 21h8M12 18v3"/>
                                    </svg>
                            @endswitch
                        </span>
                        <div>
                            <h3>{{ $category->slug === 'android' ? 'Smartphone' : $category->name }}</h3>
                            <p>{{ ['android' => 'Android dengan berbagai pilihan harga dan performa.', 'iphone' => 'Ekosistem Apple dengan kamera dan performa konsisten.', 'laptop' => 'Dari ultrabook ringan sampai laptop gaming pemula.'][$category->slug] ?? 'Pilihan produk '.$category->name.' terbaru.' }}</p>
                        </div>
                        <span class="category-card__meta">{{ $category->products_count }} produk</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRODUK PILIHAN --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Produk Pilihan</span>
                    <h2>Gadget yang banyak dicari</h2>
                </div>
                <a class="link-arrow" href="{{ route('catalog.index') }}">
                    Buka katalog lengkap
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="empty-state">
                    <h3>Belum ada produk</h3>
                    <p>Tambahkan produk melalui panel admin agar katalog dapat ditampilkan.</p>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($featuredProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- GALERI TAMBAHAN DARI ADMIN --}}
    @if ($galleryImages->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head section-head--center">
                    <span class="eyebrow">Galeri MyGadget</span>
                    <h2>Lihat lebih dekat</h2>
                    <p>Suasana toko dan koleksi gadget yang tersedia di MyGadget.</p>
                </div>

                <div class="home-gallery">
                    @foreach ($galleryImages as $image)
                        <figure class="home-gallery__item">
                            <img src="{{ $image->url() }}"
                                 alt="{{ $image->title }}"
                                 loading="lazy"
                                 decoding="async">
                            <figcaption>{{ $image->title }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- KEUNGGULAN --}}
    <section class="section section--muted">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">Keunggulan MyGadget</span>
                <h2>Informasi gadget tanpa ribet</h2>
                <p>Dirancang untuk mempermudah calon pembeli sebelum menghubungi sales.</p>
            </div>

            <div class="feature-grid">
                <div class="feature-card">
                    <span class="feature-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3 3.5 8v8L12 21l8.5-5V8L12 3Z"/>
                            <path d="M3.5 8 12 13l8.5-5M12 13v8"/>
                        </svg>
                    </span>
                    <h3>Informasi terpusat</h3>
                    <p>Produk HP, iPhone, dan laptop dari beberapa toko dikumpulkan dalam satu katalog.</p>
                </div>

                <div class="feature-card">
                    <span class="feature-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </span>
                    <h3>Spesifikasi terstruktur</h3>
                    <p>Layar, chipset, RAM, hingga baterai disusun rapi sehingga mudah dibandingkan.</p>
                </div>

                <div class="feature-card">
                    <span class="feature-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 6.5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </span>
                    <h3>Harga jelas</h3>
                    <p>Harga ditampilkan dalam rupiah sehingga calon pembeli bisa langsung memperkirakan budget.</p>
                </div>

                <div class="feature-card">
                    <span class="feature-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 9 9 0 0 1-3.8-.85L3 20l1.1-4.6A8.1 8.1 0 0 1 3.5 11.5 8.4 8.4 0 0 1 12 3.2a8.4 8.4 0 0 1 9 8.3Z"/>
                            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>
                        </svg>
                    </span>
                    <h3>Langsung ke WhatsApp</h3>
                    <p>Tanyakan stok atau minta rekomendasi tanpa perlu membuat akun, cukup satu klik.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>Siap menemukan gadget berikutnya?</h2>
                    <p>Jelajahi katalog, temukan produk yang cocok, lalu hubungi sales untuk ketersediaan stok.</p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="{{ route('catalog.index') }}">Lihat Katalog</a>
                    <a class="btn btn--wa btn--lg" href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">
                        Tanya Sales
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
