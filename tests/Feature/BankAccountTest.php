<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BankAccountTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles if not exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);

        // Create test users
        $this->admin = User::factory()->create();
        $this->admin->assignRole($adminRole);

        $this->staff = User::factory()->create();
        $this->staff->assignRole($staffRole);
    }

    public function test_only_admin_can_access_bank_accounts_index(): void
    {
        // Unauthenticated redirect
        $response = $this->get('/admin/bank-accounts');
        $response->assertRedirect('/login');

        // Staff (non-admin) access redirect to dashboard
        $response = $this->actingAs($this->staff)->get('/admin/bank-accounts');
        $response->assertRedirect('/dashboard');

        // Admin access success
        $response = $this->actingAs($this->admin)->get('/admin/bank-accounts');
        $response->assertStatus(200);
    }

    public function test_admin_can_create_bank_account(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/admin/bank-accounts', [
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'PT. Anda Bungalows',
            'is_active' => '1',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Rekening bank berhasil ditambahkan.',
        ]);

        $this->assertDatabaseHas('bank_accounts', [
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'PT. Anda Bungalows',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_bank_account(): void
    {
        $account = BankAccount::create([
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'PT. Anda Bungalows',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->putJson("/admin/bank-accounts/{$account->id}", [
            'bank_name' => 'Mandiri',
            'account_number' => '0987654321',
            'account_name' => 'PT. Anda Bungalow',
            // is_active unchecked
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Rekening bank berhasil diperbarui.',
        ]);

        $this->assertDatabaseHas('bank_accounts', [
            'id' => $account->id,
            'bank_name' => 'Mandiri',
            'account_number' => '0987654321',
            'account_name' => 'PT. Anda Bungalow',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_bank_account(): void
    {
        $account = BankAccount::create([
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'PT. Anda Bungalows',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->deleteJson("/admin/bank-accounts/{$account->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('bank_accounts', ['id' => $account->id]);
    }

    public function test_can_create_invoice_with_bank_account(): void
    {
        // Add view-invoices permission to admin or assign admin role
        $account = BankAccount::create([
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'PT. Anda Bungalows',
            'is_active' => true,
        ]);

        $guest = Guest::create([
            'registration_date' => '2026-06-02',
            'name' => 'John Doe',
            'nationality' => 'Indonesia',
            'room_number' => '101',
            'check_in_date' => '2026-06-02',
            'check_out_date' => '2026-06-05',
            'total_nights' => 3,
            'type' => 'walk_in',
            'status' => 'checked_in',
            'rate' => 500000,
        ]);

        // Mock permission check for view-invoices
        // In the app, the role_or_permission check allows 'admin' role
        $response = $this->actingAs($this->admin)->postJson('/invoices', [
            'invoice_type' => 'room',
            'invoice_date' => '2026-06-02',
            'guest_id' => $guest->id,
            'subtotal' => 1500000,
            'discount_amount' => 0,
            'total_amount' => 1500000,
            'down_payment' => 0,
            'payment_status' => 'unpaid',
            'bank_account_id' => $account->id,
            'items' => [
                [
                    'item_type' => 'room',
                    'description' => 'Sewa Kamar 3 malam',
                    'quantity' => 3,
                    'unit_price' => 500000,
                    'total_price' => 1500000,
                ]
            ]
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('invoices', [
            'guest_id' => $guest->id,
            'bank_account_id' => $account->id,
            'total_amount' => 1500000,
        ]);
    }
}
