<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomCategory;
use App\Models\Room;

class RoomCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Standard', 'description' => 'Chambre confortable avec équipements essentiels.'],
            ['name' => 'Deluxe', 'description' => 'Chambre spacieuse avec vue et équipements haut de gamme.'],
            ['name' => 'Suite', 'description' => 'Suite luxueuse avec salon séparé.'],
            ['name' => 'Suite présidentielle', 'description' => 'Le summum du luxe et du confort.'],
        ];

        foreach ($categories as $category) {
            RoomCategory::create($category);
        }
    }
}
