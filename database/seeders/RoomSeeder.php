<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomCategory;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $standard = RoomCategory::where('name', 'Standard')->first();
        $deluxe = RoomCategory::where('name', 'Deluxe')->first();
        $suite = RoomCategory::where('name', 'Suite')->first();
        $presidentielle = RoomCategory::where('name', 'Suite présidentielle')->first();

        $rooms = [
            ['room_category_id' => $standard->id, 'number' => '101', 'name' => 'Chambre Standard 101', 'description' => 'Lit double, wifi, TV.', 'price' => 25000, 'capacity' => 2, 'status' => 'disponible'],
            ['room_category_id' => $standard->id, 'number' => '102', 'name' => 'Chambre Standard 102', 'description' => 'Lit double, wifi, TV.', 'price' => 25000, 'capacity' => 2, 'status' => 'disponible'],
            ['room_category_id' => $deluxe->id, 'number' => '201', 'name' => 'Chambre Deluxe 201', 'description' => 'Vue mer, mini-bar.', 'price' => 45000, 'capacity' => 3, 'status' => 'disponible'],
            ['room_category_id' => $deluxe->id, 'number' => '202', 'name' => 'Chambre Deluxe 202', 'description' => 'Vue jardin, mini-bar.', 'price' => 45000, 'capacity' => 3, 'status' => 'occupee'],
            ['room_category_id' => $suite->id, 'number' => '301', 'name' => 'Suite 301', 'description' => 'Salon séparé, jacuzzi.', 'price' => 80000, 'capacity' => 4, 'status' => 'disponible'],
            ['room_category_id' => $presidentielle->id, 'number' => '401', 'name' => 'Suite Présidentielle 401', 'description' => 'Étage complet, service dédié.', 'price' => 150000, 'capacity' => 6, 'status' => 'disponible'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }

}

