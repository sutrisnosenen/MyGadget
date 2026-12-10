@extends('layouts.app')

@section('title', 'Kontak — MyGadget')
@section('description', 'Hubungi sales MyGadget melalui WhatsApp untuk menanyakan stok, harga, dan rekomendasi produk gadget.')

@section('content')
    <section class="page-head page-head--compact">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Kontak</span>
            </nav>

            <span class="eyebrow">Kontak</span>
            <h1>Ada pertanyaan? Langsung chat saja.</h1>
            <p>
                Tanyakan ketersediaan stok, kelengkapan produk, atau minta rekomendasi gadget
                sesuai kebutuhanmu. Balasan diberikan pada jam layanan.
            </p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-card contact-card--primary">
                    <span class="contact-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.9-4.45 9.9-9.91S17.5 2 12.04 2Z"/></svg>
                    </span>
                    <h2>WhatsApp Sales</h2>
                    <p class="contact-card__number">{{ config('mygadget.whatsapp') }}</p>
                    <p>
                        Cara tercepat untuk menanyakan stok. Sertakan nama produk agar
                        sales dapat langsung membantu.
                    </p>
                    <a class="btn btn--wa btn--full" href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">
                        Chat via WhatsApp
                    </a>
                    <p class="contact-card__hint">Nomor contoh. Ganti di <code>MYGADGET_WHATSAPP</code> pada file <code>.env</code>.</p>
                </div>

                <div class="contact-info">
                    <h2>Informasi layanan</h2>

                    <dl class="contact-list">
                        <div>
                            <dt>Jam layanan</dt>
                            <dd>{{ config('mygadget.operating_hours') }}</dd>
                        </div>
                        <div>
                            <dt>Lokasi</dt>
                            <dd>{{ config('mygadget.store_city') }} (alamat lengkap menyusul)</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd><a href="mailto:{{ config('mygadget.email') }}">{{ config('mygadget.email') }}</a></dd>
                        </div>
                        <div>
                            <dt>Instagram</dt>
                            <dd>
                                <a href="https://instagram.com/{{ config('mygadget.instagram') }}" target="_blank" rel="noopener">
                                    &#64;{{ config('mygadget.instagram') }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt>Toko</dt>
                            <dd>{{ config('mygadget.store_name') }}</dd>
                        </div>
                    </dl>

                    <p class="contact-info__note">
                        Semua kontak di halaman ini adalah placeholder yang aman untuk dipublikasikan.
                        Pemilik aplikasi dapat menggantinya kapan saja tanpa mengubah kode.
                    </p>

                    <a class="link-arrow" href="{{ route('catalog.index') }}">
                        Lihat produk terlebih dahulu
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
