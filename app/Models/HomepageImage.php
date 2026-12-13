<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Gambar visual halaman utama yang dikelola admin.
 *
 * Slot "hero" dan "banner" hanya boleh punya satu baris. Gambar tambahan
 * disimpan dengan slot NULL dan ditampilkan pada galeri halaman utama.
 */
class HomepageImage extends Model
{
    public const SLOT_HERO = 'hero';

    public const SLOT_BANNER = 'banner';

    /** @var array<string, string> */
    public const SLOTS = [
        self::SLOT_HERO => 'Gambar Utama Hero Section',
        self::SLOT_BANNER => 'Banner Promosi',
    ];

    /** Gambar bawaan bila admin belum mengganti hero. */
    public const DEFAULT_HERO = 'images/hero-gadgets.jpg';

    /** Folder penyimpanan relatif terhadap public/. */
    public const DIRECTORY = 'images/homepage';

    protected $fillable = [
        'slot',
        'title',
        'image',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function url(): string
    {
        return asset($this->image);
    }

    public static function forSlot(string $slot): ?self
    {
        return static::query()->where('slot', $slot)->first();
    }

    public static function slotUrl(string $slot): ?string
    {
        return static::forSlot($slot)?->url();
    }

    /** Hero selalu punya gambar: unggahan admin atau gambar bawaan. */
    public static function heroUrl(): string
    {
        return static::slotUrl(self::SLOT_HERO) ?? asset(self::DEFAULT_HERO);
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, self> */
    public static function gallery()
    {
        return static::query()
            ->whereNull('slot')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public static function nextSortOrder(): int
    {
        return (int) static::query()->whereNull('slot')->max('sort_order') + 1;
    }

    /**
     * Hapus file gambar milik baris ini. Hanya file di folder homepage
     * yang disentuh agar foto produk tidak ikut terhapus.
     */
    public function deleteFile(): void
    {
        if (blank($this->image) || ! Str::startsWith($this->image, self::DIRECTORY.'/')) {
            return;
        }

        $disk = Storage::disk('homepage');

        if ($disk->exists(basename($this->image))) {
            $disk->delete(basename($this->image));
        }
    }
}
