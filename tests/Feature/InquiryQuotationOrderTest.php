<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InquiryQuotationOrderTest extends TestCase
{
    use RefreshDatabase;

    private function seedActorsAndProduct(): array
    {
        $supplier = User::create([
            'name' => 'Supplier Owner',
            'email' => 'sup@biz.in',
            'role' => 'supplier',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $supCompany = Company::create([
            'name' => 'Sup Corp',
            'slug' => 'sup-corp',
            'business_type' => 'wholesaler',
            'verification_status' => 'approved',
            'city' => 'Delhi',
            'state' => 'Delhi',
        ]);
        CompanyUser::create(['company_id' => $supCompany->id, 'user_id' => $supplier->id, 'is_primary' => true]);

        $buyer = User::create([
            'name' => 'Buyer Manager',
            'email' => 'buy@biz.in',
            'phone' => '9876543210',
            'role' => 'buyer',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $buyCompany = Company::create([
            'name' => 'Buy Retail',
            'slug' => 'buy-retail',
            'business_type' => 'retailer',
            'verification_status' => 'approved',
            'city' => 'Pune',
            'state' => 'Maharashtra',
        ]);
        CompanyUser::create(['company_id' => $buyCompany->id, 'user_id' => $buyer->id, 'is_primary' => true]);

        $address = Address::create([
            'user_id' => $buyer->id,
            'company_id' => $buyCompany->id,
            'type' => 'shipping',
            'contact_name' => 'Buyer Manager',
            'contact_phone' => '9876543210',
            'address_line_1' => '12 FC Road',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'postal_code' => '411004',
            'is_default' => true,
        ]);

        $category = Category::create(['name' => 'Files', 'slug' => 'files', 'is_active' => true]);
        $product = Product::create([
            'company_id' => $supCompany->id,
            'category_id' => $category->id,
            'name' => 'Arch Box File',
            'slug' => 'arch-box-file',
            'sku' => 'FIL-100',
            'description' => 'Box file',
            'unit' => 'Piece',
            'regular_price' => 100,
            'moq' => 50,
            'stock_quantity' => 1000,
            'gst_rate' => 18,
            'lead_time_days' => 3,
            'approval_status' => 'approved',
            'is_active' => true,
        ]);
        ProductPrice::create(['product_id' => $product->id, 'min_qty' => 50, 'max_qty' => 199, 'unit_price' => 90]);
        ProductPrice::create(['product_id' => $product->id, 'min_qty' => 200, 'max_qty' => null, 'unit_price' => 80]);

        return [$supplier, $buyer, $product, $address];
    }

    public function test_full_inquiry_quotation_and_order_conversion_flow(): void
    {
        [$supplier, $buyer, $product, $address] = $this->seedActorsAndProduct();

        // 1. Buyer submits inquiry via AJAX
        $inqRes = $this->actingAs($buyer)->postJson('/buyer/inquiries', [
            'product_id' => $product->id,
            'requested_quantity' => 300,
            'target_price' => 78,
            'delivery_city' => 'Pune',
            'delivery_state' => 'Maharashtra',
            'requirements' => 'Bulk institutional order',
        ]);
        $inqRes->assertStatus(201)->assertJsonPath('success', true);
        $inquiry = Inquiry::firstOrFail();

        // 2. Supplier submits quotation via AJAX
        $quoteRes = $this->actingAs($supplier)->postJson("/supplier/inquiries/{$inquiry->id}/quotations", [
            'offered_unit_price' => 79,
            'available_quantity' => 300,
            'shipping_charge' => 200,
            'delivery_days' => 4,
            'valid_until' => now()->addDays(10)->format('Y-m-d'),
            'terms_conditions' => 'NEFT advance',
        ]);
        $quoteRes->assertStatus(201)->assertJsonPath('success', true);
        $quotation = Quotation::firstOrFail();
        $this->assertEquals(Inquiry::STATUS_QUOTED, $inquiry->fresh()->status);

        // 3. Buyer accepts quotation via AJAX
        $this->actingAs($buyer)->patchJson("/buyer/quotations/{$quotation->id}/respond", [
            'decision' => 'accept',
        ])->assertOk()->assertJsonPath('data.status', Quotation::STATUS_ACCEPTED);

        // 4. Buyer converts quotation to order
        $convRes = $this->actingAs($buyer)->postJson("/buyer/quotations/{$quotation->id}/convert", [
            'shipping_address_id' => $address->id,
        ]);
        $convRes->assertStatus(201)->assertJsonPath('success', true);

        $this->assertEquals(Quotation::STATUS_CONVERTED, $quotation->fresh()->status);
        $this->assertEquals(700, $product->fresh()->stock_quantity);

        $order = Order::firstOrFail();
        // 5. Supplier updates order status via AJAX
        $this->actingAs($supplier)->patchJson("/supplier/orders/{$order->id}/status", [
            'status' => Order::STATUS_SHIPPED,
        ])->assertOk()->assertJsonPath('data.status', Order::STATUS_SHIPPED);
    }

    public function test_cart_operations_and_bulk_order_checkout(): void
    {
        [, $buyer, $product, $address] = $this->seedActorsAndProduct();

        // Add to cart AJAX
        $addRes = $this->actingAs($buyer)->postJson('/buyer/cart/items', [
            'product_id' => $product->id,
            'quantity' => 100,
        ]);
        $addRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.subtotal', 9000); // 100 * 90 slab price

        $itemId = $addRes->json('data.items.0.id');

        // Update cart quantity to trigger second bulk slab (250 * 80 = 20000)
        $updRes = $this->actingAs($buyer)->patchJson("/buyer/cart/items/{$itemId}", [
            'quantity' => 250,
        ]);
        $updRes->assertOk()->assertJsonPath('data.subtotal', 20000);

        // Checkout creates order and clears cart
        $checkoutRes = $this->actingAs($buyer)->postJson('/buyer/checkout', [
            'shipping_address_id' => $address->id,
            'payment_method' => 'neft_rtgs',
        ]);
        $checkoutRes->assertStatus(201)->assertJsonPath('success', true);

        $this->assertEquals(750, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseCount('orders', 1);
    }
}
