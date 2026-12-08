<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_calculates_applicable_bulk_slab_pricing_and_gst(): void
    {
        $company = Company::create([
            'name' => 'Test Paper Mills',
            'slug' => 'test-paper-mills',
            'business_type' => 'manufacturer',
            'verification_status' => 'approved',
        ]);

        $category = Category::create([
            'name' => 'Notebooks',
            'slug' => 'notebooks',
        ]);

        $product = Product::create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'name' => 'Spiral Notebook',
            'slug' => 'spiral-notebook',
            'sku' => 'TEST-NB-1',
            'description' => 'Test description',
            'unit' => 'Piece',
            'regular_price' => 12.00,
            'moq' => 100,
            'stock_quantity' => 5000,
            'gst_rate' => 12.00,
            'lead_time_days' => 3,
            'approval_status' => 'approved',
            'is_active' => true,
        ]);

        ProductPrice::create(['product_id' => $product->id, 'min_qty' => 100, 'max_qty' => 499, 'unit_price' => 10.00]);
        ProductPrice::create(['product_id' => $product->id, 'min_qty' => 500, 'max_qty' => 999, 'unit_price' => 8.00]);
        ProductPrice::create(['product_id' => $product->id, 'min_qty' => 1000, 'max_qty' => null, 'unit_price' => 6.00]);

        $service = new PricingService();

        $tier1 = $service->calculateForProduct($product, 200);
        $this->assertSame(10.0, $tier1['unit_price']);
        $this->assertSame(2000.0, $tier1['subtotal']);
        $this->assertSame(240.0, $tier1['gst_amount']);
        $this->assertSame(2240.0, $tier1['total']);

        $tier2 = $service->calculateForProduct($product, 600);
        $this->assertSame(8.0, $tier2['unit_price']);
        $this->assertSame(4800.0, $tier2['subtotal']);

        $tier3 = $service->calculateForProduct($product, 1500);
        $this->assertSame(6.0, $tier3['unit_price']);
        $this->assertSame(9000.0, $tier3['subtotal']);
        $this->assertSame(9000.0, $tier3['savings']);
    }
}
