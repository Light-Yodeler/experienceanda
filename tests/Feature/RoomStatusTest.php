<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_becomes_dirty_after_checkout(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '102',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // Check in guest
        $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'John Doe',
            'total_person' => 2,
            'nationality' => 'USA',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        $guest = Guest::where('name', 'John Doe')->first();
        $this->assertNotNull($guest);
        $this->assertEquals('checked_in', $guest->status);
        $this->assertEquals('ready', $room->fresh()->status); // Should still be ready (occupied is calculated dynamically)

        // Checkout guest
        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkout", [
            'early_checkout_reason' => 'Leaving early due to business'
        ]);
        $response->assertStatus(200);

        $this->assertEquals('checked_out', $guest->fresh()->status);
        $this->assertEquals('dirty', $room->fresh()->status); // Room must become dirty!
    }

    public function test_room_status_can_be_marked_ready(): void
    {
        $user = User::factory()->create();

        $room = Room::create([
            'room_number' => '102',
            'type' => 'double',
            'status' => 'dirty',
        ]);

        $response = $this->actingAs($user)->patch("/rooms/{$room->id}/status", [
            'status' => 'ready',
        ]);

        $response->assertStatus(200);
        $this->assertEquals('ready', $room->fresh()->status);
    }

    public function test_cannot_check_in_to_dirty_room(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '104',
            'type' => 'double',
            'status' => 'dirty',
        ]);

        $response = $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'Jane Doe',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Kamar 104 masih kotor dan belum siap digunakan.'
        ]);
    }

    public function test_cannot_check_in_to_occupied_room(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '105',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // First guest check-in
        $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'First Guest',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        // Second guest tries to check-in to the same room
        $response = $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'Second Guest',
            'total_person' => 1,
            'nationality' => 'USA',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Kamar 105 sedang terisi.'
        ]);
    }

    public function test_room_becomes_dirty_after_moving_rooms(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room1 = Room::create([
            'room_number' => '106',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $room2 = Room::create([
            'room_number' => '107',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // Check in guest to Room 106
        $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'name' => 'Move Guest',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room1->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
        ]);

        $guest = Guest::where('name', 'Move Guest')->first();
        $this->assertNotNull($guest);

        // Edit guest to change room from Room 106 to Room 107
        $response = $this->actingAs($user)->put("/guests/{$guest->id}", [
            'type' => 'walk_in',
            'name' => 'Move Guest',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room2->id], // Switch to Room 107
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
            'status' => 'checked_in',
        ]);

        $response->assertStatus(200);

        // Room 106 should now be dirty with move note
        $room1->refresh();
        $this->assertEquals('dirty', $room1->status);
        $this->assertEquals('Pindah kamar (Tamu: Move Guest)', $room1->notes);

        // Room 107 should be ready
        $room2->refresh();
        $this->assertEquals('ready', $room2->status);
    }

    public function test_non_admin_cannot_edit_checked_out_guest(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        // A normal user (non-admin)
        $user = User::factory()->create();
        $user->assignRole('user');

        $room = Room::create([
            'room_number' => '108',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $guest = Guest::create([
            'registration_date' => '2026-05-27',
            'name' => 'John CheckedOut',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '108',
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'total_nights' => 3,
            'rate' => 150000,
            'payment_total' => 450000,
            'type' => 'walk_in',
            'status' => 'checked_out',
        ]);

        // Attempting to edit as a normal user should return 403
        $response = $this->actingAs($user)->put("/guests/{$guest->id}", [
            'type' => 'walk_in',
            'name' => 'John CheckedOut Updated',
            'total_person' => 1,
            'nationality' => 'USA',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
            'status' => 'checked_out',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_edit_checked_out_guest(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        // An admin user
        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '109',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $guest = Guest::create([
            'registration_date' => '2026-05-27',
            'name' => 'Jane CheckedOut',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '109',
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'total_nights' => 3,
            'rate' => 150000,
            'payment_total' => 450000,
            'type' => 'walk_in',
            'status' => 'checked_out',
        ]);

        // Attempting to edit as admin should return 200
        $response = $this->actingAs($user)->put("/guests/{$guest->id}", [
            'type' => 'walk_in',
            'name' => 'Jane CheckedOut Updated',
            'total_person' => 1,
            'nationality' => 'USA',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-27',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
            'status' => 'checked_out',
        ]);

        $response->assertStatus(200);
        $this->assertEquals('Jane CheckedOut Updated', $guest->fresh()->name);
    }

    public function test_expected_guest_can_be_assigned_dirty_room(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '110',
            'type' => 'double',
            'status' => 'dirty',
        ]);

        $response = $this->actingAs($user)->post('/guests', [
            'type' => 'online',
            'booking_id' => 'BK-1111',
            'name' => 'Expected Guest',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room->id],
            'check_in_date' => '2026-05-28',
            'check_out_date' => '2026-05-30',
            'rate' => 150000,
            'status' => 'expected',
        ]);

        $response->assertStatus(200);
        
        $guest = Guest::where('name', 'Expected Guest')->first();
        $this->assertNotNull($guest);
        $this->assertEquals('expected', $guest->status);
        $this->assertEquals('dirty', $room->fresh()->status); // Room status should remain dirty
    }

    public function test_expected_guest_can_be_checked_in_only_to_clean_room(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '111',
            'type' => 'double',
            'status' => 'dirty',
        ]);

        $guest = Guest::create([
            'registration_date' => '2026-05-28',
            'name' => 'Expected Guest 2',
            'total_person' => 1,
            'nationality' => 'IDN',
            'room_number' => '111',
            'check_in_date' => '2026-05-28',
            'check_out_date' => '2026-05-30',
            'total_nights' => 2,
            'rate' => 150000,
            'payment_total' => 300000,
            'type' => 'online',
            'booking_id' => 'BK-2222',
            'status' => 'expected',
        ]);
        $guest->rooms()->sync([$room->id]);

        // Attempting to checkin expected guest while room is dirty should fail
        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkin");
        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Kamar 111 masih kotor dan belum siap digunakan.'
        ]);

        // Mark room clean (ready)
        $room->update(['status' => 'ready']);

        // Checkin now should succeed
        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkin");
        $response->assertStatus(200);
        
        $this->assertEquals('checked_in', $guest->fresh()->status);
        $this->assertEquals('ready', $room->fresh()->status);
    }

    public function test_dashboard_displays_today_expected_guests_for_authorized_users(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $userWithoutPermission = User::factory()->create();

        $room = Room::create([
            'room_number' => '112',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // Expected guest checking in today
        $todayExpectedGuest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Today Expected Guest',
            'total_person' => 2,
            'nationality' => 'IDN',
            'room_number' => '112',
            'check_in_date' => \Carbon\Carbon::today(),
            'check_out_date' => \Carbon\Carbon::today()->addDays(2),
            'total_nights' => 2,
            'rate' => 150000,
            'payment_total' => 300000,
            'type' => 'online',
            'booking_id' => 'BK-TODAY',
            'status' => 'expected',
        ]);
        $todayExpectedGuest->rooms()->sync([$room->id]);

        // Expected guest checking in tomorrow
        $tomorrowExpectedGuest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Tomorrow Expected Guest',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '112',
            'check_in_date' => \Carbon\Carbon::tomorrow(),
            'check_out_date' => \Carbon\Carbon::tomorrow()->addDays(2),
            'total_nights' => 2,
            'rate' => 150000,
            'payment_total' => 300000,
            'type' => 'online',
            'booking_id' => 'BK-TOMORROW',
            'status' => 'expected',
        ]);
        $tomorrowExpectedGuest->rooms()->sync([$room->id]);

        // Access dashboard as admin - should see today's expected guest, but not tomorrow's
        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Today Expected Guest');
        $response->assertDontSee('Tomorrow Expected Guest');
        $response->assertSee('Rencana Kedatangan Tamu Hari Ini');

        // Access dashboard as user without permission - should not see the list
        $response = $this->actingAs($userWithoutPermission)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertDontSee('Today Expected Guest');
        $response->assertDontSee('Rencana Kedatangan Tamu Hari Ini');
    }

    public function test_normal_checkout_does_not_require_reason(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '113',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $guest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Normal Checkout Guest',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '113',
            'check_in_date' => \Carbon\Carbon::yesterday(),
            'check_out_date' => \Carbon\Carbon::today(), // Scheduled checkout today
            'total_nights' => 1,
            'rate' => 150000,
            'payment_total' => 150000,
            'type' => 'walk_in',
            'status' => 'checked_in',
        ]);
        $guest->rooms()->sync([$room->id]);

        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkout");
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Tamu berhasil check-out.'
        ]);

        $this->assertEquals('checked_out', $guest->fresh()->status);
        $this->assertNull($guest->fresh()->early_checkout_reason);
    }

    public function test_early_checkout_without_reason_fails(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '114',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $guest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Early Checkout Guest',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '114',
            'check_in_date' => \Carbon\Carbon::yesterday(),
            'check_out_date' => \Carbon\Carbon::tomorrow(), // Scheduled checkout tomorrow (early!)
            'total_nights' => 2,
            'rate' => 150000,
            'payment_total' => 300000,
            'type' => 'walk_in',
            'status' => 'checked_in',
        ]);
        $guest->rooms()->sync([$room->id]);

        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkout");
        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'requires_reason' => true,
            'message' => 'Tamu melakukan check-out lebih awal dari jadwal yang direncanakan. Harap berikan alasan.'
        ]);

        $this->assertEquals('checked_in', $guest->fresh()->status); // Still checked in
    }

    public function test_early_checkout_with_reason_succeeds(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '115',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $guest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Early Checkout Guest 2',
            'total_person' => 1,
            'nationality' => 'USA',
            'room_number' => '115',
            'check_in_date' => \Carbon\Carbon::yesterday(),
            'check_out_date' => \Carbon\Carbon::tomorrow(), // Scheduled checkout tomorrow (early!)
            'total_nights' => 2,
            'rate' => 150000,
            'payment_total' => 300000,
            'type' => 'walk_in',
            'status' => 'checked_in',
        ]);
        $guest->rooms()->sync([$room->id]);

        $response = $this->actingAs($user)->patch("/guests/{$guest->id}/checkout", [
            'early_checkout_reason' => 'Emergency family trip',
        ]);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Tamu berhasil check-out.'
        ]);

        $this->assertEquals('checked_out', $guest->fresh()->status);
        $this->assertEquals('Emergency family trip', $guest->fresh()->early_checkout_reason);
    }

    public function test_only_admin_can_delete_hotel_logo(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $staff = User::factory()->create();
        $staff->assignRole('user');

        // Set a mock logo
        \App\Models\Setting::setValue('hotel_logo', 'storage/logos/mock.png');

        $response = $this->actingAs($staff)->postJson('/admin/settings/delete-logo');
        $response->assertStatus(403);

        // Attempting to delete logo as admin should succeed
        $response = $this->actingAs($admin)->post('/admin/settings/delete-logo');
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Logo hotel berhasil dihapus.'
        ]);

        $this->assertNull(\App\Models\Setting::getValue('hotel_logo'));
    }

    public function test_cannot_check_in_if_check_in_date_is_in_future(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '201',
            'type' => 'double',
            'status' => 'ready',
        ]);

        // 1. Try to register a guest directly as checked_in but with a future check-in date
        $response = $this->actingAs($user)->postJson('/guests', [
            'type' => 'walk_in',
            'name' => 'Future Guest Walkin',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room->id],
            'check_in_date' => \Carbon\Carbon::tomorrow()->toDateString(),
            'check_out_date' => \Carbon\Carbon::tomorrow()->addDay()->toDateString(),
            'rate' => 150000,
            'status' => 'checked_in',
        ]);
        $response->assertStatus(422);

        // 2. Try to perform quick check-in for expected guest with a future check-in date
        $guest = Guest::create([
            'registration_date' => \Carbon\Carbon::today(),
            'name' => 'Expected Future Guest',
            'total_person' => 1,
            'nationality' => 'IDN',
            'room_number' => '201',
            'check_in_date' => \Carbon\Carbon::tomorrow(),
            'check_out_date' => \Carbon\Carbon::tomorrow()->addDay(),
            'total_nights' => 1,
            'rate' => 150000,
            'payment_total' => 150000,
            'type' => 'walk_in',
            'status' => 'expected',
        ]);
        $guest->rooms()->sync([$room->id]);

        $response = $this->actingAs($user)->patchJson("/guests/{$guest->id}/checkin");
        $response->assertStatus(422);
    }

    public function test_can_save_and_display_guest_title(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('admin');

        $room = Room::create([
            'room_number' => '202',
            'type' => 'double',
            'status' => 'ready',
        ]);

        $response = $this->actingAs($user)->post('/guests', [
            'type' => 'walk_in',
            'title' => 'Mr.',
            'name' => 'Syahid Ramadhon',
            'total_person' => 1,
            'nationality' => 'IDN',
            'rooms' => [$room->id],
            'check_in_date' => \Carbon\Carbon::today()->toDateString(),
            'check_out_date' => \Carbon\Carbon::tomorrow()->toDateString(),
            'rate' => 150000,
            'status' => 'checked_in',
        ]);

        $guest = Guest::where('name', 'Syahid Ramadhon')->first();
        $this->assertNotNull($guest);
        $this->assertEquals('Mr.', $guest->title);
        $this->assertEquals('Mr. Syahid Ramadhon', $guest->formatted_name);
    }
}

