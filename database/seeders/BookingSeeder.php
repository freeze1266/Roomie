<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;

class BookingSeeder extends Seeder
{
    public function run()
    {
        Booking::create(['tenant_id' => 1, 'room_id' => 1, 'start_date' => '2025-12-01', 'end_date' => null, 'amount_paid' => 5000]);
        Booking::create(['tenant_id' => 2, 'room_id' => 2, 'start_date' => '2025-12-02', 'end_date' => null, 'amount_paid' => 7000]);
    }
}
