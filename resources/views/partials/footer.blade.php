<footer class="site-footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a class="brand brand--footer" href="{{ route('home') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5"/>
                        <path d="M10.5 5.5h3"/>
                        <path d="M12 18.2h.01"/>
                    </svg>
                </span>
                <span class="brand__text">
                    <strong>MyGadget</strong>
                    <small>Sales Gadget Ramah dan Tepercaya</small>
                </span>
            </a>
            <p class="footer__about">
                Katalog digital pribadi untuk membantu calon pembeli menemukan informasi
                harga, spesifikasi, dan ketersediaan HP serta laptop dalam satu tempat.
            </p>
        </div>

        <div class="footer__col">
            <h3>Navigasi</h3>
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('catalog.index') }}">Katalog</a></li>
                <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                <li><a href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h3>Kategori</h3>
            <ul>
                <li><a href="{{ route('catalog.index', ['kategori' => 'android']) }}">Smartphone Android</a></li>
                <li><a href="{{ route('catalog.index', ['kategori' => 'iphone']) }}">iPhone</a></li>
                <li><a href="{{ route('catalog.index', ['kategori' => 'laptop']) }}">Laptop</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h3>Kontak</h3>
            <ul class="footer__contact">
                <li>
                    <span>WhatsApp</span>
                    <a href="{{ \App\Support\WhatsApp::generalLink() }}" target="_blank" rel="noopener">
                        {{ config('mygadget.whatsapp') }}
                    </a>
                </li>
                <li>
                    <span>Email</span>
                    <a href="mailto:{{ config('mygadget.email') }}">{{ config('mygadget.email') }}</a>
                </li>
                <li>
                    <span>Jam layanan</span>
                    {{ config('mygadget.operating_hours') }}
                </li>
                <li>
                    <span>Lokasi</span>
                    {{ config('mygadget.store_city') }}
                </li>
            </ul>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>&copy; {{ date('Y') }} MyGadget. Dibuat untuk tugas mata kuliah pemrograman web.</p>
        <a class="footer__admin" href="{{ route('admin.login') }}">Masuk Admin</a>
    </div>
</footer>
