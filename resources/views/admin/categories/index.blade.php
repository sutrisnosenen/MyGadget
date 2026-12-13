@extends('layouts.admin')

@section('title', 'Kelola Kategori — MyGadget')

@section('content')
    <div class="page-title-row">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Kelola Kategori</h1>
            <p>Kategori yang dipakai untuk mengelompokkan produk di katalog.</p>
        </div>

        <a class="btn btn--primary" href="{{ route('admin.categories.create') }}">
            <svg class="btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Kategori
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert--error" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="panel">
        @if ($categories->isEmpty())
            <div class="empty-state empty-state--sm">
                <h2>Belum ada kategori</h2>
                <p>Tambahkan kategori agar produk dapat dikelompokkan.</p>
                <a class="btn btn--primary" href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nama kategori</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Jumlah produk</th>
                            <th scope="col">Urutan</th>
                            <th scope="col" class="table__actions-head">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>{{ $category->products_count }} produk</td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    <div class="table__actions">
                                        <a class="btn btn--secondary btn--xs" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--danger btn--xs" type="submit" @disabled($category->products_count > 0)>Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
