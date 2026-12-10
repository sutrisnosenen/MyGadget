@if (session('success'))
    <div class="container">
        <div class="alert alert--success" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container">
        <div class="alert alert--error" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    </div>
@endif
