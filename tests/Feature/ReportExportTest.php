<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_excel_export_does_not_throw_blade_compilation_error(): void
    {
        // 1. Create a user
        $user = User::factory()->create();

        // 2. Create at least one room because ReportController retrieves all rooms
        $room = Room::create([
            'room_number' => '101',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // 3. Request export as the authenticated user
        $response = $this->actingAs($user)
            ->get('/reports/rooms/export?start_date=2026-05-27&end_date=2026-05-30');

        // 4. Assert download details
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8');
        
        $content = $response->getContent();
        $this->assertStringContainsString('<x:ExcelWorkbook>', $content);
        $this->assertStringContainsString('<x:DisplayGridlines/>', $content);
        $this->assertStringContainsString('Laporan Hunian & Pendapatan Kamar', $content);
        $this->assertStringContainsString('REKAP PENDAPATAN HARIAN', $content);
    }

    public function test_guest_check_in_calculates_nights_and_payment_correctly(): void
    {
        // Seed roles and permissions
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room1 = Room::create([
            'room_number' => '102',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $room2 = Room::create([
            'room_number' => '103',
            'type' => 'twin',
            'status' => 'ready',
        ]);

        $response = $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'John Doe',
            'total_person' => 2,
            'nationality' => 'USA',
            'rooms' => [$room1->id, $room2->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $guest = Guest::where('name', 'John Doe')->first();
        $this->assertNotNull($guest);
        $this->assertEquals(3, $guest->total_nights);
        $this->assertEquals(900000, $guest->payment_total); // 3 nights * 150000 * 2 rooms
    }
}
