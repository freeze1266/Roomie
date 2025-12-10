<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PG;

class PGSeeder extends Seeder
{
    public function run()
    {
        PG::create([
            'name' => 'Sunshine PG',
            'address' => '123 Main Street',
            'city' => 'Vansda',
            'owner_name' => 'Mahesh Patel',
            'owner_phone' => '9429058210'
        ]);

        PG::create([
            'name' => 'Happy Stay PG',
            'address' => '456 Park Lane',
            'city' => 'Vansda',
            'owner_name' => 'Dahya Patel',
            'owner_phone' => '9313434711'
        ]);
    }
}
