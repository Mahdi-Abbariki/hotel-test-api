<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = Amenity::all();

        Hotel::all()->each(function ($hotel) use ($amenities) {

            $rooms = Room::factory(10)->create([
                'hotel_id' => $hotel->id,
            ]);

            // Attach 1–5 random amenities to each room
            $rooms->each(function ($room) use ($amenities) {
                $room->amenities()->attach(
                    $amenities->random(rand(1, 5))->pluck('id')->toArray()
                );
            });
        });
    }
}
