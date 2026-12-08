<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'company_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'brand',
        'short_description',
        'description',
        'unit',
        'regular_price',
        'moq',
        'stock_quantity',
        'hsn_code',
        'gst_rate',
        'lead_time_days',
        'specifications',
        'approval_status',
        'approval_notes',
        'approved_at',
        'approved_by',
        'is_featured',
        'is_active',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'moq' => 'integer',
            'stock_quantity' => 'integer',
            'lead_time_days' => 'integer',
            'specifications' => 'array',
            'approved_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function bulkPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class)->orderBy('min_qty');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeMarketplaceVisible($query)
    {
        return $query->where('approval_status', self::STATUS_APPROVED)
            ->where('is_active', true)
            ->whereHas('company', fn ($q) => $q->where('verification_status', Company::STATUS_APPROVED));
    }

    /**
     * Calculate the applicable unit price based on bulk pricing slabs for a given quantity.
     */
    public function getPriceForQuantity(int $quantity): float
    {
        $slabs = $this->relationLoaded('bulkPrices')
            ? $this->bulkPrices->sortBy('min_qty')
            : $this->bulkPrices()->orderBy('min_qty')->get();

        foreach ($slabs as $slab) {
            $meetsMin = $quantity >= $slab->min_qty;
            $meetsMax = is_null($slab->max_qty) || $quantity <= $slab->max_qty;
            if ($meetsMin && $meetsMax) {
                return (float) $slab->unit_price;
            }
        }

        // If quantity exceeds all bounded slabs, pick the highest slab if no open-ended slab exists
        $highestApplicable = $slabs->where('min_qty', '<=', $quantity)->sortByDesc('min_qty')->first();
        if ($highestApplicable) {
            return (float) $highestApplicable->unit_price;
        }

        return (float) $this->regular_price;
    }

    public function getLowestSlabPriceAttribute(): float
    {
        $slabs = $this->relationLoaded('bulkPrices')
            ? $this->bulkPrices
            : $this->bulkPrices()->get();

        $minSlab = $slabs->min('unit_price');
        return $minSlab !== null ? (float) $minSlab : (float) $this->regular_price;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $img = $this->relationLoaded('primaryImage') ? $this->primaryImage : $this->primaryImage()->first();
        if (! $img) {
            return asset('images/product-placeholder.svg');
        }
        return $img->url;
    }

    public function getAverageRatingAttribute(): float
    {
        if (isset($this->attributes['approved_reviews_avg_rating'])) {
            return round((float) $this->attributes['approved_reviews_avg_rating'], 1);
        }
        return round((float) ($this->approvedReviews()->avg('rating') ?? 0), 1);
    }
}
