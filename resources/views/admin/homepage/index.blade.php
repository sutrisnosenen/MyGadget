@extends('layouts.admin')

@section('title', 'Kelola Tampilan Website — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Kelola Tampilan Website</h1>
            <p>Ganti gambar hero, banner promosi, dan galeri pada halaman utama tanpa mengubah kode.</p>
        </div>

        <a class="btn btn--secondary" href="{{ route('home') }}" target="_blank" rel="noopener">
            Lihat Halaman Utama
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert--error" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <p class="help homepage-admin__note">
        Halaman ini hanya untuk gambar visual halaman utama. Foto produk di katalog tetap dikelola
        melalui menu <a href="{{ route('admin.products.index') }}">Produk</a> dan tidak ikut berubah.
    </p>

    {{-- SLOT TETAP: HERO & BANNER --}}
    <div class="homepage-admin-grid">
        @foreach ($slots as $slot => $label)
            @php
                $current = $slotImages[$slot] ?? null;
                $previewUrl = $slot === 'hero'
                    ? ($current?->url() ?? $heroUrl)
                    : $current?->url();
            @endphp

            <section class="image-slot">
                <div class="image-slot__head">
                    <div>
                        <h2>{{ $label }}</h2>
                        <p class="help">
                            @if ($slot === 'hero')
                                Gambar besar di bagian atas halaman utama.
                            @else
                                Tampil sebagai banner promosi di bawah hero. Kosongkan bila tidak dipakai.
                            @endif
                        </p>
                    </div>
                    <span class="pill {{ $current ? 'pill--yes' : '' }}">
                        {{ $current ? 'Sudah diganti' : 'Gambar bawaan' }}
                    </span>
                </div>

                <div class="image-slot__preview">
                    @if ($previewUrl)
                        <img src="{{ $previewUrl }}"
                             alt="Pratinjau {{ $label }}"
                             loading="lazy"
                             decoding="async"
                             data-current-image>
                    @else
                        <div class="image-slot__placeholder" data-current-image-placeholder>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4.5" width="18" height="15" rx="2.5"/>
                                <circle cx="8.5" cy="10" r="1.5"/>
                                <path d="m4 17 5-4.5 4 3.5 3-2.5 4 3.5"/>
                            </svg>
                            <span>Belum ada banner. Unggah gambar untuk menampilkannya.</span>
                        </div>
                    @endif
                </div>

                <form method="POST"
                      action="{{ route('admin.homepage.slot', $slot) }}"
                      enctype="multipart/form-data"
                      data-upload-form>
                    @csrf

                    <div class="field">
                        <label for="image-{{ $slot }}">Pilih gambar baru</label>
                        <input type="file"
                               id="image-{{ $slot }}"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               data-upload-input>
                        <span class="help">JPG, JPEG, PNG, atau WebP. Maksimal 4 MB.</span>
                    </div>

                    <div class="image-preview image-preview--new image-preview--lg" data-upload-preview hidden>
                        <img alt="Pratinjau gambar baru" data-upload-preview-img>
                        <span>Pratinjau sebelum disimpan</span>
                    </div>

                    <div class="image-slot__actions">
                        <button class="btn btn--primary" type="submit">Simpan Gambar</button>
                    </div>
                </form>

                @if ($current)
                    <form method="POST"
                          action="{{ route('admin.homepage.destroy', $current) }}"
                          class="image-slot__delete"
                          onsubmit="return confirm('Hapus {{ $label }}? {{ $slot === 'hero' ? 'Halaman utama akan kembali memakai gambar bawaan.' : '' }}');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn--danger btn--sm" type="submit">Hapus Gambar</button>
                    </form>
                @endif
            </section>
        @endforeach
    </div>

    {{-- GALERI TAMBAHAN --}}
    <section class="homepage-gallery-admin">
        <div class="section-head section-head--admin">
            <div>
                <h2>Gambar Tambahan</h2>
                <p class="help">Ditampilkan pada bagian “Galeri MyGadget” di halaman utama.</p>
            </div>
        </div>

        <div class="form-card">
            <h3>Tambah gambar</h3>
            <form method="POST"
                  action="{{ route('admin.homepage.store') }}"
                  enctype="multipart/form-data"
                  data-upload-form>
                @csrf

                <div class="field-row">
                    <div class="field">
                        <label for="new-title">Nama gambar <span class="req">*</span></label>
                        <input type="text" id="new-title" name="title" value="{{ old('title') }}" maxlength="80" required>
                        <span class="help">Contoh: Suasana toko MyGadget.</span>
                    </div>

                    <div class="field">
                        <label for="new-image">File gambar <span class="req">*</span></label>
                        <input type="file"
                               id="new-image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               data-upload-input>
                        <span class="help">JPG, JPEG, PNG, atau WebP. Maksimal 4 MB.</span>
                    </div>
                </div>

                <div class="image-preview image-preview--new image-preview--lg" data-upload-preview hidden>
                    <img alt="Pratinjau gambar baru" data-upload-preview-img>
                    <span>Pratinjau sebelum disimpan</span>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">Tambah Gambar</button>
                </div>
            </form>
        </div>

        @if ($gallery->isEmpty())
            <div class="empty-state empty-state--sm">
                <h2>Belum ada gambar tambahan</h2>
                <p>Bagian galeri tidak ditampilkan di halaman utama sampai ada gambar yang ditambahkan.</p>
            </div>
        @else
            <div class="gallery-admin-grid">
                @foreach ($gallery as $image)
                    <article class="gallery-admin-card">
                        <div class="gallery-admin-card__preview">
                            <img src="{{ $image->url() }}" alt="{{ $image->title }}" loading="lazy" decoding="async">
                        </div>

                        <form method="POST"
                              action="{{ route('admin.homepage.update', $image) }}"
                              enctype="multipart/form-data"
                              data-upload-form>
                            @csrf
                            @method('PUT')

                            <div class="field">
                                <label for="title-{{ $image->id }}">Nama gambar</label>
                                <input type="text" id="title-{{ $image->id }}" name="title" value="{{ $image->title }}" maxlength="80" required>
                            </div>

                            <div class="field">
                                <label for="image-{{ $image->id }}">Ganti gambar (opsional)</label>
                                <input type="file"
                                       id="image-{{ $image->id }}"
                                       name="image"
                                       accept="image/jpeg,image/png,image/webp"
                                       data-upload-input>
                            </div>

                            <div class="image-preview image-preview--new" data-upload-preview hidden>
                                <img alt="Pratinjau gambar baru" data-upload-preview-img>
                                <span>Pratinjau gambar baru</span>
                            </div>

                            <div class="gallery-admin-card__actions">
                                <button class="btn btn--secondary btn--sm" type="submit">Simpan Perubahan</button>
                            </div>
                        </form>

                        <form method="POST"
                              action="{{ route('admin.homepage.destroy', $image) }}"
                              class="gallery-admin-card__delete"
                              onsubmit="return confirm('Hapus gambar {{ $image->title }}?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">Hapus</button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
