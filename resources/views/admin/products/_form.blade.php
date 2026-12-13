@php
    $specs = old('spec_labels') !== null
        ? array_combine(
            old('spec_labels'),
            array_pad(old('spec_values', []), count(old('spec_labels')), '')
        )
        : ($product->specs ?? []);

    $specs = is_array($specs) ? $specs : [];

    if (empty($specs)) {
        $specs = ['' => ''];
    }
@endphp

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

<div class="form-grid">
    <div class="form-card">
        <h2>Informasi produk</h2>

        <div class="field">
            <label for="name">Nama produk <span class="req">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="120" required>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field-row">
            <div class="field">
                <label for="category">Kategori <span class="req">*</span></label>
                <select id="category" name="category" required data-category-select>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="brand">Merek <span class="req">*</span></label>
                <input type="text" id="brand" name="brand" value="{{ old('brand', $product->brand) }}" maxlength="60" required>
                @error('brand') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="field">
            <label for="price">Harga (rupiah) <span class="req">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" placeholder="8999000" required>
            <span class="help">Tulis angka tanpa titik, contoh: 8999000.</span>
            @error('price') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="short_description">Deskripsi singkat <span class="req">*</span></label>
            <input type="text" id="short_description" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="180" required>
            <span class="help">Tampil pada kartu produk di katalog (maksimal 180 karakter).</span>
            @error('short_description') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi lengkap <span class="req">*</span></label>
            <textarea id="description" name="description" rows="6" required>{{ old('description', $product->description) }}</textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </div>

        {{-- Khusus iPhone: kondisi unit, jenis unit, dan battery health. --}}
        <div class="iphone-fields" data-iphone-fields>
            <div class="iphone-fields__head">
                <h3>Informasi unit iPhone</h3>
                <p class="help">Wajib untuk kategori iPhone. Kosongkan battery health jika unit New.</p>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="iphone_condition">Kondisi unit <span class="req">*</span></label>
                    <select id="iphone_condition" name="iphone_condition" data-iphone-required>
                        <option value="" @selected(! old('iphone_condition', $product->iphone_condition))>Pilih kondisi</option>
                        @foreach (\App\Models\Product::IPHONE_CONDITIONS as $condition)
                            <option value="{{ $condition }}" @selected(old('iphone_condition', $product->iphone_condition) === $condition)>{{ $condition }}</option>
                        @endforeach
                    </select>
                    @error('iphone_condition') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="iphone_unit">Jenis unit <span class="req">*</span></label>
                    <select id="iphone_unit" name="iphone_unit" data-iphone-required>
                        <option value="" @selected(! old('iphone_unit', $product->iphone_unit))>Pilih jenis unit</option>
                        @foreach (\App\Models\Product::IPHONE_UNITS as $unit)
                            <option value="{{ $unit }}" @selected(old('iphone_unit', $product->iphone_unit) === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                    @error('iphone_unit') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field">
                <label for="battery_health">Battery health (%)</label>
                <input type="number" id="battery_health" name="battery_health" value="{{ old('battery_health', $product->battery_health) }}" min="0" max="100" step="1" placeholder="Contoh: 88" data-battery-input>
                <span class="help">Wajib diisi untuk unit Second. Unit New boleh dikosongkan.</span>
                @error('battery_health') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="form-card">
        <h2>Foto &amp; ketersediaan</h2>

        <div class="field">
            <label for="image">Foto produk {{ $product->exists ? '(opsional)' : '*' }}</label>

            @if ($product->image)
                <div class="image-preview">
                    <img src="{{ asset($product->image) }}" alt="Foto saat ini: {{ $product->name }}">
                    <span>Foto saat ini</span>
                </div>
            @endif

            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
            <span class="help">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
            @error('image') <span class="error">{{ $message }}</span> @enderror

            <div class="image-preview image-preview--new" data-image-preview hidden>
                <img alt="Pratinjau foto baru" data-image-preview-img>
                <span>Pratinjau foto baru</span>
            </div>
        </div>

        <div class="field">
            <label for="stock_status">Status ketersediaan <span class="req">*</span></label>
            <select id="stock_status" name="stock_status" required>
                @foreach (\App\Models\Product::STOCK_STATUSES as $status)
                    <option value="{{ $status }}" @selected(old('stock_status', $product->stock_status) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('stock_status') <span class="error">{{ $message }}</span> @enderror
        </div>

        <label class="checkbox">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
            <span>Tampilkan sebagai produk unggulan di beranda</span>
        </label>
    </div>
</div>

<div class="form-card">
    <div class="form-card__head">
        <div>
            <h2>Spesifikasi produk</h2>
            <p class="help">Contoh: Layar &rarr; 6,1 inci OLED. Minimal satu spesifikasi disarankan.</p>
        </div>
        <button class="btn btn--secondary btn--sm" type="button" data-add-spec>
            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah baris
        </button>
    </div>

    <div class="spec-rows" data-spec-rows>
        @foreach ($specs as $label => $value)
            <div class="spec-row" data-spec-row>
                <div class="field">
                    <label>Label</label>
                    <input type="text" name="spec_labels[]" value="{{ $label }}" placeholder="Contoh: Layar" maxlength="60">
                </div>
                <div class="field">
                    <label>Nilai</label>
                    <input type="text" name="spec_values[]" value="{{ $value }}" placeholder="Contoh: 6,1 inci OLED" maxlength="180">
                </div>
                <button class="icon-btn icon-btn--remove" type="button" data-remove-spec aria-label="Hapus baris spesifikasi">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        @endforeach
    </div>
</div>

<div class="form-actions">
    <button class="btn btn--primary btn--lg" type="submit">{{ $submitLabel }}</button>
    <a class="btn btn--outline btn--lg" href="{{ route('admin.products.index') }}">Batal</a>
</div>

<template data-spec-template>
    <div class="spec-row" data-spec-row>
        <div class="field">
            <label>Label</label>
            <input type="text" name="spec_labels[]" placeholder="Contoh: Baterai" maxlength="60">
        </div>
        <div class="field">
            <label>Nilai</label>
            <input type="text" name="spec_values[]" placeholder="Contoh: 5000 mAh" maxlength="180">
        </div>
        <button class="icon-btn icon-btn--remove" type="button" data-remove-spec aria-label="Hapus baris spesifikasi">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>
</template>
