<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Amenity::factory()->create(['name' => 'Wifi']);
        Amenity::factory()->create(['name' => 'Parking']);
        Amenity::factory()->create(['name' => 'AC']);
        Amenity::factory()->create(['name' => 'TV']);
        Amenity::factory()->create(['name' => 'Breakfast']);
    }
}
