<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->search($search)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product([
                'stock_status' => 'Tersedia',
                'specs' => [],
            ]),
            'categories' => Category::labels(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        } else {
            // Gambar wajib untuk produk baru.
            return back()
                ->withInput()
                ->withErrors(['image' => 'Foto produk wajib diunggah.']);
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$data['name'].'" berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::labels(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $this->storeImage($request);
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$product->name.'" berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;

        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$name.'" berhasil dihapus.');
    }

    /**
     * Validasi input dan susun data produk, termasuk spesifikasi
     * dari pasangan label/nilai pada form.
     *
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $isIphone = $request->input('category') === 'iphone';
        $isSecond = $isIphone && $request->input('iphone_condition') === 'Second';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::exists('categories', 'slug')],
            'iphone_condition' => [Rule::requiredIf($isIphone), 'nullable', Rule::in(Product::IPHONE_CONDITIONS)],
            'iphone_unit' => [Rule::requiredIf($isIphone), 'nullable', Rule::in(Product::IPHONE_UNITS)],
            'battery_health' => [Rule::requiredIf($isSecond), 'nullable', 'integer', 'between:0,100'],
            'brand' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'short_description' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'stock_status' => ['required', Rule::in(Product::STOCK_STATUSES)],
            'spec_labels' => ['nullable', 'array'],
            'spec_labels.*' => ['nullable', 'string', 'max:60'],
            'spec_values' => ['nullable', 'array'],
            'spec_values.*' => ['nullable', 'string', 'max:180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.exists' => 'Kategori tidak valid.',
            'iphone_condition.required' => 'Kondisi unit iPhone wajib dipilih.',
            'iphone_condition.in' => 'Kondisi unit hanya boleh New atau Second.',
            'iphone_unit.required' => 'Jenis unit iPhone wajib dipilih.',
            'iphone_unit.in' => 'Jenis unit hanya boleh Inter atau iBox.',
            'battery_health.required' => 'Battery health wajib diisi untuk unit Second.',
            'battery_health.between' => 'Battery health harus antara 0 sampai 100.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka tanpa titik atau koma.',
            'short_description.required' => 'Deskripsi singkat wajib diisi.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $specs = [];
        foreach ($data['spec_labels'] ?? [] as $index => $label) {
            $label = trim((string) $label);
            $value = trim((string) ($data['spec_values'][$index] ?? ''));

            if ($label !== '' && $value !== '') {
                $specs[$label] = $value;
            }
        }

        $data['specs'] = $specs;
        $data['is_featured'] = $request->boolean('is_featured');

        // Informasi iPhone tidak boleh menempel pada Android atau laptop.
        if (! $isIphone) {
            $data['iphone_condition'] = null;
            $data['iphone_unit'] = null;
            $data['battery_health'] = null;
        } elseif ($data['iphone_condition'] === 'New' && ! $request->filled('battery_health')) {
            $data['battery_health'] = null;
        }

        unset($data['spec_labels'], $data['spec_values']);

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }

    /**
     * Simpan foto unggahan admin ke public/images/uploads.
     * Foto contoh bawaan tetap berada di public/images/products agar
     * tidak ikut terhapus ketika produk dihapus.
     */
    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            .'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();

        $directory = public_path('images/uploads');

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file->move($directory, $filename);

        return 'images/uploads/'.$filename;
    }

    /** Hapus hanya foto unggahan admin, bukan foto contoh bawaan. */
    private function deleteImage(?string $path): void
    {
        if (blank($path) || ! Str::startsWith($path, 'images/uploads/')) {
            return;
        }

        $base = realpath(public_path('images/uploads'));
        $fullPath = realpath(public_path($path));

        if ($base && $fullPath && Str::startsWith($fullPath, $base) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
