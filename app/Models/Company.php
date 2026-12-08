<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'slug',
        'business_type',
        'gst_number',
        'pan_number',
        'email',
        'phone',
        'website',
        'description',
        'logo',
        'banner',
        'city',
        'state',
        'established_year',
        'employee_count',
        'annual_turnover',
        'verification_status',
        'verification_notes',
        'verified_at',
        'verified_by',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'is_featured' => 'boolean',
            'established_year' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_users')
            ->withPivot(['designation', 'is_primary'])
            ->withTimestamps();
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function supplierInquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class, 'supplier_company_id');
    }

    public function buyerInquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class, 'buyer_company_id');
    }

    public function supplierQuotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'supplier_company_id');
    }

    public function supplierOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'supplier_company_id');
    }

    public function buyerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_company_id');
    }

    public function isApproved(): bool
    {
        return $this->verification_status === self::STATUS_APPROVED;
    }

    public function scopeApproved($query)
    {
        return $query->where('verification_status', self::STATUS_APPROVED);
    }

    public function scopeSuppliers($query)
    {
        return $query->whereIn('business_type', ['manufacturer', 'wholesaler', 'distributor'])
            ->whereHas('users', fn ($q) => $q->where('role', User::ROLE_SUPPLIER));
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }
        return str_starts_with($this->logo, 'http') ? $this->logo : asset('storage/' . $this->logo);
    }
}
