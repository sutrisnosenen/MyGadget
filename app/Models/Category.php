<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'sort_order',
    ];

    /** Produk menyimpan slug kategori pada kolom products.category. */
    public function products()
    {
        return $this->hasMany(Product::class, 'category', 'slug');
    }

    /**
     * Daftar kategori untuk dropdown, filter, dan label.
     * Di-cache agar tidak query berulang pada setiap kartu produk.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return cache()->rememberForever('categories.labels', function (): array {
            return static::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->pluck('name', 'slug')
                ->all();
        });
    }

    public static function nameFor(?string $slug): string
    {
        return static::labels()[$slug] ?? 'Gadget';
    }

    public static function forgetCache(): void
    {
        cache()->forget('categories.labels');
    }
}
