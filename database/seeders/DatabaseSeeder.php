<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(2)->create();

        Client::factory(10)->create();

        Room::factory(20)->create();

        Reservation::create([
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addWeek(1),
            'total' => 180.60,
            'is_paid' => false,
            'client_id' => 3,
            'room_id' => 2
         ]);
    }
}
