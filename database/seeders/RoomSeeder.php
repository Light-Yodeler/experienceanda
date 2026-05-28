<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 Double rooms as specified by the user
        $doubleRooms = ['01', '02', '04', '05', '07', '08', '10', '12', '13', '14'];
        
        // 4 Twin rooms as specified by the user
        $twinRooms = ['03', '06', '09', '11'];

        foreach ($doubleRooms as $roomNumber) {
            Room::firstOrCreate(
                ['room_number' => $roomNumber],
                ['type' => 'double']
            );
        }

        foreach ($twinRooms as $roomNumber) {
            Room::firstOrCreate(
                ['room_number' => $roomNumber],
                ['type' => 'twin']
            );
        }
    }
}
