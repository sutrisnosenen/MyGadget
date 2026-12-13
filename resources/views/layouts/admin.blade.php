<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin — MyGadget')</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mygadget.css') }}">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="container admin-header__inner">
            <a class="brand brand--admin" href="{{ route('admin.products.index') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5"/>
                        <path d="M10.5 5.5h3"/>
                        <path d="M12 18.2h.01"/>
                    </svg>
                </span>
                <span class="brand__text">
                    <strong>MyGadget</strong>
                    <small>Panel Admin</small>
                </span>
            </a>

            <div class="admin-header__actions">
                <a class="admin-link" href="{{ route('catalog.index') }}" target="_blank" rel="noopener">Lihat Katalog</a>
                <span class="admin-user">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </header>

    <nav class="admin-nav" aria-label="Navigasi panel admin">
        <div class="container admin-nav__inner">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">Produk</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">Kategori</a>
            <a href="{{ route('admin.homepage.index') }}" class="{{ request()->routeIs('admin.homepage.*') ? 'is-active' : '' }}">Tampilan Website</a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">Pengaturan</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-nav__logout">Logout</button>
            </form>
        </div>
    </nav>

    <main class="admin-main">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('js/mygadget.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
