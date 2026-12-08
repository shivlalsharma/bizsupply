<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_register_with_company_and_login(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Kiran Shah',
            'email' => 'kiran@shahstationers.in',
            'phone' => '+91 98200 11223',
            'role' => 'buyer',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
            'company_name' => 'Shah Stationers',
            'business_type' => 'retailer',
            'gst_number' => '27AABCS1234A1Z1',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        $response->assertStatus(201)->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'email' => 'kiran@shahstationers.in',
            'role' => 'buyer',
        ]);
        $this->assertDatabaseHas('companies', [
            'name' => 'Shah Stationers',
            'verification_status' => 'approved',
        ]);
    }

    public function test_supplier_registration_starts_as_pending_verification(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Rohan Mehta',
            'email' => 'rohan@mehtapaper.in',
            'phone' => '+91 98200 55443',
            'role' => 'supplier',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
            'company_name' => 'Mehta Paper Industries',
            'business_type' => 'manufacturer',
            'gst_number' => '27AAACM9999A1Z9',
            'city' => 'Pune',
            'state' => 'Maharashtra',
        ]);

        $response->assertStatus(201)->assertJsonPath('success', true);

        $this->assertDatabaseHas('companies', [
            'name' => 'Mehta Paper Industries',
            'verification_status' => 'pending',
        ]);
    }

    public function test_login_works_and_role_permissions_are_enforced(): void
    {
        $buyer = User::create([
            'name' => 'Buyer User',
            'email' => 'buyer@test.in',
            'role' => 'buyer',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $supplier = User::create([
            'name' => 'Supplier User',
            'email' => 'supplier@test.in',
            'role' => 'supplier',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // Unauthenticated users cannot access protected dashboards
        $this->get('/buyer/dashboard')->assertRedirect('/login');
        $this->getJson('/admin/dashboard/stats')->assertStatus(401);

        // Login via AJAX
        $this->postJson('/login', [
            'email' => 'buyer@test.in',
            'password' => 'password',
        ])->assertOk()->assertJsonPath('success', true);

        // Buyer cannot access supplier or admin routes
        $this->actingAs($buyer)->get('/supplier/dashboard')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($buyer)->get('/buyer/dashboard')->assertOk();

        // Supplier cannot access buyer or admin routes
        $this->actingAs($supplier)->get('/buyer/cart')->assertStatus(403);
        $this->actingAs($supplier)->get('/admin/suppliers')->assertStatus(403);
        $this->actingAs($supplier)->get('/supplier/dashboard')->assertOk();
    }
}
