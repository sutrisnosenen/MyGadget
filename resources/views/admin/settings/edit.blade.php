@extends('layouts.admin')

@section('title', 'Pengaturan — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Pengaturan</h1>
            <p>Atur nomor WhatsApp sales yang dihubungi pengunjung dari katalog.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert--error" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span>Periksa kembali data berikut:</span>
        </div>
        <ul class="form-errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="form-card form-card--narrow">
            <h2>WhatsApp sales</h2>
            <p class="help">
                Nomor ini dipakai seluruh tombol WhatsApp di aplikasi. Perubahan langsung berlaku
                tanpa mengubah kode atau mengatur ulang server.
            </p>

            <div class="field">
                <label for="whatsapp_number">Nomor WhatsApp <span class="req">*</span></label>
                <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $whatsappNumber) }}" maxlength="20" inputmode="tel" required>
                <span class="help">Gunakan format 08xx atau 628xx, contoh: 085185621387.</span>
                @error('whatsapp_number') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="settings-preview">
                <span>Nomor aktif</span>
                <strong>{{ $whatsappNumber }}</strong>
                <a class="link-arrow" href="{{ $exampleLink }}" target="_blank" rel="noopener">
                    Coba tautan WhatsApp
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            <p class="help">
                Pesan otomatis pada detail produk sudah berisi nama produk dan harganya, contoh:
                &ldquo;Halo MyGadget, saya tertarik dengan iPhone 13 128GB (Rp 8.999.000)...&rdquo;
            </p>
        </div>

        <div class="form-actions">
            <button class="btn btn--primary btn--lg" type="submit">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
