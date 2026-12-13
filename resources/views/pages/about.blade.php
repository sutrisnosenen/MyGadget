@extends('layouts.app')

@section('title', 'Tentang Kami — MyGadget')
@section('description', 'MyGadget adalah katalog digital untuk membantu calon pembeli menemukan informasi produk gadget dengan cepat dan jelas.')

@section('content')
    <section class="page-head page-head--compact">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Tentang Kami</span>
            </nav>

            <span class="eyebrow">Tentang Kami</span>
            <h1>Katalog sederhana untuk keputusan yang lebih yakin.</h1>
            <p>
                MyGadget dibuat untuk membantu calon pembeli menemukan informasi produk
                gadget tanpa harus berpindah-pindah antara banyak unggahan dan pesan.
            </p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container about">
            <div class="about__story">
                <span class="eyebrow">Latar belakang</span>
                <h2>Berawal dari promosi lewat Instagram Story</h2>
                <p>
                    Sebagai sales promoter, produk sering dipromosikan melalui unggahan dan
                    cerita singkat di media sosial. Informasi seperti harga, spesifikasi, dan
                    ketersediaan pun tersebar di banyak tempat. Calon pembeli jadi harus
                    bertanya berulang kali hanya untuk hal yang sama.
                </p>
                <p>
                    MyGadget merangkum semua informasi itu ke dalam satu katalog digital:
                    mudah dibuka, mudah dicari, dan mudah dibagikan lewat tautan. Pengunjung
                    tidak perlu membuat akun untuk melihat produk.
                </p>

                <div class="about__note">
                    <strong>Catatan tugas:</strong>
                    Aplikasi ini merupakan proyek pembelajaran mata kuliah pemrograman web.
                    Nomor WhatsApp sales dapat diganti dari menu Pengaturan di panel admin,
                    sedangkan email dan identitas lain masih berupa contoh dan dapat diganti
                    melalui file <code>.env</code>.
                </div>
            </div>

            <aside class="about__aside">
                <h3>Yang bisa dilakukan di MyGadget</h3>
                <ul class="check-list">
                    <li>Melihat daftar HP, iPhone, dan laptop dalam satu halaman.</li>
                    <li>Mencari produk berdasarkan nama atau merek.</li>
                    <li>Memfilter katalog sesuai kategori.</li>
                    <li>Membaca spesifikasi serta kondisi unit iPhone.</li>
                    <li>Menghubungi sales melalui WhatsApp.</li>
                </ul>

                <a class="btn btn--primary btn--full" href="{{ route('catalog.index') }}">Buka katalog</a>
            </aside>
        </div>
    </section>

    <section class="section section--muted">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">Cara kerja</span>
                <h2>Tiga langkah sebelum membeli</h2>
            </div>

            <div class="step-grid">
                <div class="step-card">
                    <span class="step-card__number">01</span>
                    <h3>Cari produk</h3>
                    <p>Gunakan kolom pencarian atau pilih kategori yang sesuai dengan kebutuhan.</p>
                </div>
                <div class="step-card">
                    <span class="step-card__number">02</span>
                    <h3>Bandingkan detail</h3>
                    <p>Baca harga, spesifikasi, dan kondisi unit iPhone pada halaman detail produk.</p>
                </div>
                <div class="step-card">
                    <span class="step-card__number">03</span>
                    <h3>Hubungi sales</h3>
                    <p>Klik tombol WhatsApp untuk menanyakan stok dan kelengkapan produk.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>Ada produk yang ingin ditanyakan?</h2>
                    <p>Sales MyGadget siap membantu memilih gadget sesuai kebutuhan dan anggaranmu.</p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="{{ route('catalog.index') }}">Jelajahi Katalog</a>
                    <a class="btn btn--wa btn--lg" href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">Chat WhatsApp</a>
                </div>
            </div>
        </div>
    </section>
@endsection
