<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run()
    {
        $cars = [
            [
                'name' => 'Toyota Avanza',
                'brand' => 'Toyota',
                'price' => 300000,
                'image' => 'avanza.jpg',
                'description' => 'Mobil keluarga dengan kapasitas 7 seat'
            ],
            [
                'name' => 'Honda Brio',
                'brand' => 'Honda', 
                'price' => 250000,
                'image' => 'brio.jpg',
                'description' => 'Mobil city car yang hemat bahan bakar'
            ],
            [
                'name' => 'Mitsubishi Xpander',
                'brand' => 'Mitsubishi',
                'price' => 400000,
                'image' => 'xpander.jpg',
                'description' => 'MPV dengan desain sporty'
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}