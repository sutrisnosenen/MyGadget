<?php

namespace App\Models;

use App\Support\WhatsApp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Daftar kategori yang dipakai aplikasi.
     * Key disimpan di database, value ditampilkan ke pengunjung.
     */
    public const CATEGORIES = [
        'android' => 'Smartphone Android',
        'iphone' => 'iPhone',
        'laptop' => 'Laptop',
    ];

    public const STOCK_STATUSES = ['Tersedia', 'Terbatas', 'Pre-order'];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'brand',
        'price',
        'image',
        'short_description',
        'description',
        'specs',
        'store_name',
        'store_city',
        'stock_status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'specs' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /** URL detail memakai slug, bukan id: /katalog/iphone-15-pro-max */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Format harga: Rp 8.999.000 */
    protected function formattedPrice(): Attribute
    {
        return Attribute::get(
            fn (): string => 'Rp '.number_format($this->price, 0, ',', '.')
        );
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Gadget';
    }

    /** Tautan WhatsApp dengan pesan otomatis berisi nama & harga produk. */
    public function whatsappUrl(): string
    {
        return WhatsApp::productLink($this);
    }

    /** Filter pencarian berdasarkan nama atau merek. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('name', 'like', '%'.$term.'%')
                ->orWhere('brand', 'like', '%'.$term.'%');
        });
    }

    /** Filter kategori; nilai yang tidak dikenal diabaikan (menampilkan semua). */
    public function scopeOfCategory(Builder $query, ?string $category): Builder
    {
        if (! array_key_exists((string) $category, self::CATEGORIES)) {
            return $query;
        }

        return $query->where('category', $category);
    }
}
