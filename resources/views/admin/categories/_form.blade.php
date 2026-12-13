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

<div class="form-card form-card--narrow">
    <h2>Informasi kategori</h2>

    <div class="field">
        <label for="name">Nama kategori <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="80" required>
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="sort_order">Urutan tampil</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" max="999">
        <span class="help">Angka kecil tampil lebih dulu. Contoh: 1, 2, 3.</span>
        @error('sort_order') <span class="error">{{ $message }}</span> @enderror
    </div>

    @if ($category->exists)
        <div class="field">
            <label>Slug</label>
            <input type="text" value="{{ $category->slug }}" disabled>
            <span class="help">Slug tidak diubah karena sudah terhubung dengan produk.</span>
        </div>
    @endif
</div>

<div class="form-actions">
    <button class="btn btn--primary btn--lg" type="submit">{{ $submitLabel }}</button>
    <a class="btn btn--outline btn--lg" href="{{ route('admin.categories.index') }}">Batal</a>
</div>
