<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;
use Faker\Factory as Faker;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          // Limpiar la tabla antes de insertar
        Movie::truncate();

        $faker = Faker::create();

        for ($i = 0; $i < 10; $i++) {
            Movie::create([
                'title'    => $faker->sentence(3),
                'synopsis' => $faker->paragraph(4),
                'year'     => $faker->numberBetween(1980, 2025),
                'cover'    => $faker->imageUrl(640, 480, 'movies', true),
            ]);
        }
    }
}
