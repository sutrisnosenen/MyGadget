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

    public const STOCK_STATUSES = ['Tersedia', 'Pre-order', 'Habis'];

    public const IPHONE_CONDITIONS = ['New', 'Second'];

    public const IPHONE_UNITS = ['Inter', 'iBox'];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'iphone_condition',
        'iphone_unit',
        'battery_health',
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
            'battery_health' => 'integer',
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
        return Category::nameFor($this->category);
    }

    public function isIphone(): bool
    {
        return $this->category === 'iphone';
    }

    /**
     * Informasi khusus iPhone yang layak ditampilkan.
     *
     * @return array<int, array{label: string, value: string}>
     */
    public function iphoneDetails(): array
    {
        if (! $this->isIphone()) {
            return [];
        }

        return array_values(array_filter([
            $this->iphone_condition ? ['label' => 'Kondisi', 'value' => $this->iphone_condition] : null,
            $this->iphone_unit ? ['label' => 'Jenis unit', 'value' => $this->iphone_unit] : null,
            $this->battery_health !== null ? ['label' => 'Battery health', 'value' => $this->battery_health.'%'] : null,
        ]));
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
        if (! array_key_exists((string) $category, Category::labels())) {
            return $query;
        }

        return $query->where('category', $category);
    }
}
