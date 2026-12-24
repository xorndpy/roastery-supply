<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Product extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'cost_price',
        'warranty_months',
        'weight',
        'stock',
        'stock_threshold',
        'model_3d',
        'specs',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'brand_id' => 'integer',
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'weight' => 'integer',
            'stock' => 'integer',
            'stock_threshold' => 'integer',
            'specs' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Category relationship.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Brand relationship.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /** Varian (warna/ukuran/voltase). Stok tetap dihitung per produk. */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Ulasan pembeli terverifikasi. */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    /**
     * Product gallery images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order', 'asc');
    }

    /**
     * Primary display image.
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Stock history movements.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Order items containing this product.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope active products.
     */
    /** Data tambahan kartu produk: rating rata-rata dan jumlah ulasan (yang disetujui), serta jumlah terjual (pesanan selesai). */
    public function scopeWithCardStats(Builder $query): Builder
    {
        return $query
            ->withAvg(['reviews as rating_avg' => fn ($r) => $r->where('is_approved', true)], 'rating')
            ->withCount(['reviews as rating_count' => fn ($r) => $r->where('is_approved', true)])
            ->withSum(['orderItems as sold_qty' => fn ($o) => $o->whereHas('order', fn ($x) => $x->where('status', 'selesai'))], 'quantity');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope featured products.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Format price to IDR currency.
     */
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Nama untuk kartu produk: awalan merek dibuang karena merek sudah tampil di baris sendiri.
     * "Nuova Simonelli Appia Life V 2" dengan merek "Nuova Simonelli" menjadi "Appia Life V 2".
     * Hanya untuk tampilan; data tetap utuh. Bila sisanya terlalu pendek, nama asli dipakai.
     */
    public function getShortNameAttribute(): string
    {
        $brand = $this->brand?->name;
        if (! $brand || ! str_starts_with(mb_strtolower($this->name), mb_strtolower($brand))) {
            return $this->name;
        }

        $after = mb_substr($this->name, mb_strlen($brand));

        // Merek harus berakhir di batas kata ("Bravo Trittico" ya, "Bravotech" tidak).
        if (! preg_match('/^[\s\-–—:·]/u', $after)) {
            return $this->name;
        }

        $rest = ltrim($after, " \t-–—:·");

        return mb_strlen($rest) >= 4 ? $rest : $this->name;
    }

    /**
     * Generate standard SKU: RS-[CATEGORY]-[NUMBER] (e.g. RS-ESP-001)
     */
    public static function generateSku(string $categoryCode = 'GEN'): string
    {
        $prefix = 'RS-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $categoryCode), 0, 3));
        $count = static::withTrashed()->where('sku', 'like', "{$prefix}-%")->count() + 1;
        $sku = sprintf('%s-%03d', $prefix, $count);

        while (static::withTrashed()->where('sku', $sku)->exists()) {
            $count++;
            $sku = sprintf('%s-%03d', $prefix, $count);
        }

        return $sku;
    }

    /**
     * Audit log (PRD 6.7): siapa mengubah apa. Hanya field penting yang dicatat.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'sku', 'price', 'cost_price', 'stock_threshold', 'is_active', 'is_featured', 'category_id', 'brand_id'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('produk')
            ->setDescriptionForEvent(fn (string $event) => "Produk {$event}");
    }

    /** Item flash sale yang sedang berjalan untuk produk ini (kuota masih ada), atau null. */
    public function flashItem(): ?FlashSaleItem
    {
        return app(\App\Services\FlashSaleService::class)->itemFor($this->id);
    }

    /** Harga yang berlaku sekarang: harga promo bila flash sale berjalan, selain itu harga normal. */
    public function currentPrice(): float
    {
        $i = $this->flashItem();

        return $i ? (float) $i->sale_price : (float) $this->price;
    }
}
