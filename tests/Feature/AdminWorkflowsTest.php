<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Product;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_supplier_approve_product_manage_categories_and_read_notifications(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.in',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $supplier = User::create([
            'name' => 'Pending Sup',
            'email' => 'pendingsup@test.in',
            'role' => 'supplier',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $company = Company::create([
            'name' => 'Pending Stationery Co',
            'slug' => 'pending-stationery-co',
            'business_type' => 'wholesaler',
            'verification_status' => 'pending',
            'city' => 'Surat',
            'state' => 'Gujarat',
        ]);
        CompanyUser::create(['company_id' => $company->id, 'user_id' => $supplier->id, 'is_primary' => true]);

        $category = Category::create(['name' => 'Binders', 'slug' => 'binders', 'is_active' => true]);
        $product = Product::create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'name' => 'Ring Binder',
            'slug' => 'ring-binder',
            'sku' => 'BND-01',
            'description' => 'Binder',
            'unit' => 'Piece',
            'regular_price' => 110,
            'moq' => 20,
            'stock_quantity' => 500,
            'gst_rate' => 18,
            'lead_time_days' => 3,
            'approval_status' => 'pending',
            'is_active' => true,
        ]);

        // Approve supplier via AJAX
        $this->actingAs($admin)->patchJson("/admin/suppliers/{$company->id}/verification", [
            'status' => 'approved',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        $this->assertEquals('approved', $company->fresh()->verification_status);

        // Approve product via AJAX
        $this->actingAs($admin)->patchJson("/admin/products/{$product->id}/approval", [
            'status' => 'approved',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        $this->assertEquals('approved', $product->fresh()->approval_status);

        // Create category via AJAX
        $this->actingAs($admin)->postJson('/admin/categories', [
            'name' => 'Art Supplies',
            'icon' => 'palette',
            'sort_order' => 9,
            'is_active' => true,
        ])->assertStatus(201)->assertJsonPath('success', true);

        // Admin dashboard stats AJAX
        $this->actingAs($admin)->getJson('/admin/dashboard/stats')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Notifications AJAX for supplier
        $this->actingAs($supplier)->getJson('/notifications')
            ->assertOk()
            ->assertJsonPath('data.unread_count', 2);

        $this->actingAs($supplier)->patchJson('/notifications/read-all')
            ->assertOk()
            ->assertJsonPath('data.unread_count', 0);
    }
}
