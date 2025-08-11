<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Room, Booking};
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $room1 = Room::create(['name'=>'Deluxe szoba','capacity'=>2,'base_price'=>35000]);
        $room2 = Room::create(['name'=>'Családi apartman','capacity'=>4,'base_price'=>52000]);

        Booking::create([
            'room_id' => $room1->id,
            'check_in' => Carbon::today()->addDays(7),
            'check_out' => Carbon::today()->addDays(10),
            'guests' => 2,
            'first_name' => 'Minta',
            'last_name' => 'Vendég',
            'email' => 'guest@example.com',
            'phone' => '+36 30 123 4567',
            'total_price' => 3 * $room1->base_price,
            'status' => 'confirmed',
        ]);
    }
}
