<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Kelola gambar visual halaman utama (hero, banner, galeri).
 * Terpisah dari foto produk katalog di ProductController.
 */
class HomepageImageController extends Controller
{
    private const RULES = [
        'required',
        'image',
        'mimes:jpg,jpeg,png,webp',
        'max:4096',
    ];

    private const MESSAGES = [
        'image.required' => 'Pilih gambar terlebih dahulu.',
        'image.image' => 'File harus berupa gambar.',
        'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
        'image.max' => 'Ukuran gambar maksimal 4 MB.',
        'title.max' => 'Nama gambar maksimal 80 karakter.',
    ];

    public function index(): View
    {
        return view('admin.homepage.index', [
            'slots' => HomepageImage::SLOTS,
            'slotImages' => [
                HomepageImage::SLOT_HERO => HomepageImage::forSlot(HomepageImage::SLOT_HERO),
                HomepageImage::SLOT_BANNER => HomepageImage::forSlot(HomepageImage::SLOT_BANNER),
            ],
            'heroUrl' => HomepageImage::heroUrl(),
            'gallery' => HomepageImage::gallery(),
        ]);
    }

    /** Ganti gambar hero atau banner. */
    public function updateSlot(Request $request, string $slot): RedirectResponse
    {
        if (! array_key_exists($slot, HomepageImage::SLOTS)) {
            abort(404);
        }

        $request->validate(['image' => self::RULES], self::MESSAGES);

        $image = HomepageImage::forSlot($slot) ?? new HomepageImage([
            'slot' => $slot,
            'title' => HomepageImage::SLOTS[$slot],
            'sort_order' => 0,
        ]);

        $image->deleteFile();
        $image->image = $this->storeImage($request, $slot);
        $image->save();

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', HomepageImage::SLOTS[$slot].' berhasil diperbarui.');
    }

    /** Tambah gambar baru ke galeri halaman utama. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'image' => self::RULES,
        ], self::MESSAGES + [
            'title.required' => 'Nama gambar wajib diisi.',
        ]);

        HomepageImage::create([
            'slot' => null,
            'title' => $data['title'],
            'image' => $this->storeImage($request, $data['title']),
            'sort_order' => HomepageImage::nextSortOrder(),
        ]);

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', 'Gambar "'.$data['title'].'" berhasil ditambahkan ke halaman utama.');
    }

    /** Ganti gambar dan/atau nama pada gambar galeri. */
    public function update(Request $request, HomepageImage $image): RedirectResponse
    {
        if ($image->slot !== null) {
            abort(404);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'image' => array_merge(['nullable'], array_slice(self::RULES, 1)),
        ], self::MESSAGES + [
            'title.required' => 'Nama gambar wajib diisi.',
        ]);

        if ($request->hasFile('image')) {
            $image->deleteFile();
            $image->image = $this->storeImage($request, $data['title']);
        }

        $image->title = $data['title'];
        $image->save();

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', 'Gambar "'.$image->title.'" berhasil diperbarui.');
    }

    /** Hapus gambar. Hero yang dihapus kembali memakai gambar bawaan. */
    public function destroy(HomepageImage $image): RedirectResponse
    {
        $title = $image->title;
        $isHero = $image->slot === HomepageImage::SLOT_HERO;

        $image->deleteFile();
        $image->delete();

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', $isHero
                ? 'Gambar hero dihapus. Halaman utama kembali memakai gambar bawaan.'
                : 'Gambar "'.$title.'" berhasil dihapus.');
    }

    /** Simpan file ke disk homepage dan kembalikan path relatif public. */
    private function storeImage(Request $request, string $label): string
    {
        $file = $request->file('image');

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            ?: (Str::slug($label) ?: 'homepage');

        $filename = $base.'-'.Str::lower(Str::random(6)).'.'.Str::lower($file->getClientOriginalExtension());

        Storage::disk('homepage')->putFileAs('', $file, $filename);

        return HomepageImage::DIRECTORY.'/'.$filename;
    }
}
