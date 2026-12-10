<header class="site-header" data-header>
    <div class="container header__inner">
        <a class="brand" href="{{ route('home') }}" aria-label="MyGadget, kembali ke beranda">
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

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama" aria-label="Buka menu navigasi" data-nav-toggle>
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="site-nav" id="menu-utama" aria-label="Navigasi utama" data-nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'is-active' : '' }}">Katalog</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">Tentang Kami</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Kontak</a>
            <a class="btn btn--primary btn--sm nav-cta" href="{{ route('catalog.index') }}">Lihat Katalog</a>
        </nav>
    </div>
</header>
