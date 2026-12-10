<article class="product-card">
    <a class="product-card__media" href="{{ route('catalog.show', $product) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($product->image) }}" alt="Foto {{ $product->name }}" loading="lazy">
        <span class="badge badge--{{ $product->category }}">{{ $product->categoryLabel() }}</span>
    </a>

    <div class="product-card__body">
        <span class="product-card__brand">{{ $product->brand }}</span>
        <h3 class="product-card__title">
            <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
        </h3>
        <p class="product-card__desc">{{ $product->short_description }}</p>

        <div class="product-card__footer">
            <div>
                <span class="price">{{ $product->formatted_price }}</span>
                <span class="stock stock--{{ strtolower(str_replace('-', '', $product->stock_status)) }}">{{ $product->stock_status }}</span>
            </div>

            <div class="product-card__actions">
                <a class="icon-btn" href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener" aria-label="Tanya {{ $product->name }} via WhatsApp" title="Tanya via WhatsApp">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.9-4.45 9.9-9.91S17.5 2 12.04 2Zm5.8 14.05c-.24.68-1.42 1.3-1.96 1.35-.54.05-1.05.24-3.53-.74-2.99-1.18-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.59-.37.79-.37h.57c.18.01.42-.07.66.5.24.58.83 2.03.9 2.18.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.5-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.65-.08.18-.2.74-.86.94-1.16.2-.3.4-.25.66-.15.27.1 1.7.8 1.99.95.29.15.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
                </a>
                <a class="btn btn--ghost btn--sm" href="{{ route('catalog.show', $product) }}">
                    Detail
                    <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</article>
