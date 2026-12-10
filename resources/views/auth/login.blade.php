@extends('layouts.auth')

@section('content')
    <div class="auth">
        <aside class="auth__aside">
            <a class="brand brand--auth" href="{{ route('home') }}">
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

            <div>
                <h1>Kelola katalog dengan mudah.</h1>
                <p>
                    Tambahkan produk baru, perbarui harga, dan atur spesifikasi.
                    Perubahan langsung tampil di halaman katalog pengunjung.
                </p>
            </div>

            <a class="auth__back" href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
                Kembali ke halaman utama
            </a>
        </aside>

        <main class="auth__main">
            <div class="auth__card">
                <span class="eyebrow">Panel Admin</span>
                <h2>Masuk ke akun admin</h2>
                <p class="auth__desc">Halaman ini hanya untuk pemilik aplikasi. Pengunjung tidak perlu login untuk melihat katalog.</p>

                @if ($errors->any())
                    <div class="alert alert--error" role="alert">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="auth__form">
                    @csrf

                    <div class="field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@mygadget.test"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button class="btn btn--primary btn--full" type="submit">Masuk</button>
                </form>

                <div class="auth__hint">
                    <strong>Akun demo:</strong>
                    <span>admin@mygadget.test / password</span>
                </div>
            </div>
        </main>
    </div>
@endsection
