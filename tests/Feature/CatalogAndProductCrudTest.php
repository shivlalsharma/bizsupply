<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CatalogAndProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createSupplierWithCompany(string $email, string $companyName): array
    {
        $user = User::create([
            'name' => 'Supplier ' . $companyName,
            'email' => $email,
            'role' => 'supplier',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $company = Company::create([
            'name' => $companyName,
            'slug' => str()->slug($companyName),
            'business_type' => 'manufacturer',
            'verification_status' => 'approved',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        CompanyUser::create([
            'company_id' => $company->id,
            'user_id' => $user->id,
            'is_primary' => true,
        ]);

        return [$user, $company];
    }

    public function test_supplier_can_create_edit_and_delete_product_via_ajax(): void
    {
        [$supplier1, $company1] = $this->createSupplierWithCompany('sup1@test.in', 'Alpha Stationery');
        [$supplier2] = $this->createSupplierWithCompany('sup2@test.in', 'Beta Stationery');

        $category = Category::create([
            'name' => 'Copier Paper',
            'slug' => 'copier-paper',
            'is_active' => true,
        ]);

        $createRes = $this->actingAs($supplier1)->postJson('/supplier/products', [
            'category_id' => $category->id,
            'name' => 'Alpha A4 80 GSM Ream',
            'sku' => 'ALP-A4-80',
            'brand' => 'Alpha',
            'description' => 'Premium copier paper.',
            'unit' => 'Ream',
            'regular_price' => 300,
            'moq' => 50,
            'stock_quantity' => 2000,
            'gst_rate' => 12,
            'lead_time_days' => 3,
            'slabs' => [
                ['min_qty' => 50, 'max_qty' => 199, 'unit_price' => 270],
                ['min_qty' => 200, 'max_qty' => null, 'unit_price' => 240],
            ],
        ]);

        $createRes->assertStatus(201)->assertJsonPath('success', true);
        $product = Product::where('sku', 'ALP-A4-80')->firstOrFail();
        $this->assertEquals(2, $product->bulkPrices()->count());

        // Another supplier cannot edit or delete this product
        $this->actingAs($supplier2)->putJson("/supplier/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Hijacked',
            'sku' => 'ALP-A4-80',
            'description' => 'Test',
            'unit' => 'Ream',
            'regular_price' => 100,
            'moq' => 10,
            'stock_quantity' => 100,
            'gst_rate' => 12,
            'lead_time_days' => 2,
        ])->assertStatus(403);

        // Owner updates product
        $this->actingAs($supplier1)->putJson("/supplier/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Alpha A4 80 GSM Ream Updated',
            'sku' => 'ALP-A4-80',
            'description' => 'Updated copier paper.',
            'unit' => 'Ream',
            'regular_price' => 295,
            'moq' => 50,
            'stock_quantity' => 2500,
            'gst_rate' => 12,
            'lead_time_days' => 3,
        ])->assertOk()->assertJsonPath('success', true);

        // Owner deletes product via AJAX
        $this->actingAs($supplier1)->deleteJson("/supplier/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_public_ajax_product_search_category_and_price_filtering(): void
    {
        [, $company] = $this->createSupplierWithCompany('sup3@test.in', 'Gamma Mills');

        $catPaper = Category::create(['name' => 'Paper', 'slug' => 'paper', 'is_active' => true]);
        $catPens = Category::create(['name' => 'Pens', 'slug' => 'pens', 'is_active' => true]);

        $paper = Product::create([
            'company_id' => $company->id,
            'category_id' => $catPaper->id,
            'name' => 'Executive A4 Paper',
            'slug' => 'executive-a4-paper',
            'sku' => 'GAM-01',
            'description' => 'Paper ream',
            'unit' => 'Ream',
            'regular_price' => 320,
            'moq' => 20,
            'stock_quantity' => 500,
            'gst_rate' => 12,
            'lead_time_days' => 2,
            'approval_status' => 'approved',
            'is_active' => true,
        ]);

        Product::create([
            'company_id' => $company->id,
            'category_id' => $catPens->id,
            'name' => 'Smooth Gel Pen Box',
            'slug' => 'smooth-gel-pen-box',
            'sku' => 'GAM-02',
            'description' => 'Pens box',
            'unit' => 'Box',
            'regular_price' => 150,
            'moq' => 20,
            'stock_quantity' => 500,
            'gst_rate' => 18,
            'lead_time_days' => 2,
            'approval_status' => 'approved',
            'is_active' => true,
        ]);

        // Search filter
        $resSearch = $this->getJson('/products/filter?q=Executive');
        $resSearch->assertOk()->assertJsonPath('data.total', 1);

        // Category filter
        $resCat = $this->getJson('/products/filter?category=pens');
        $resCat->assertOk()->assertJsonPath('data.total', 1);

        // Price range filter
        $resPrice = $this->getJson('/products/filter?min_price=200&max_price=400');
        $resPrice->assertOk()->assertJsonPath('data.total', 1);

        // AJAX price calculator
        $this->getJson("/products/{$paper->id}/calculate-price?quantity=20")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.unit_price', 320);
    }
}
