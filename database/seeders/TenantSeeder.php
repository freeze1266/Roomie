<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    public function run()
    {
        Tenant::create(['room_id' => 1, 'name' => 'Krunal Patel', 'phone' => '9313434711', 'email' => 'krunal@example.com', 'join_date' => '2025-12-01']);
        Tenant::create(['room_id' => 2, 'name' => 'Rahul Sharma', 'phone' => '9876543210', 'email' => 'rahul@example.com', 'join_date' => '2025-12-02']);
    }
}
