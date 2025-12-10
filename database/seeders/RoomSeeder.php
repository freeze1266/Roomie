<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        Room::create(['pg_id' => 1, 'room_number' => '101', 'capacity' => 2, 'occupied' => 1, 'rent' => 5000]);
        Room::create(['pg_id' => 1, 'room_number' => '102', 'capacity' => 3, 'occupied' => 2, 'rent' => 7000]);
        Room::create(['pg_id' => 2, 'room_number' => '201', 'capacity' => 2, 'occupied' => 0, 'rent' => 4500]);
    }
}
