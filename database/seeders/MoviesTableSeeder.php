<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;
use Faker\Factory as Faker;

class MoviesTableSeeder extends Seeder
{
    public function run()
    {
        Movie::truncate(); // Borra los registros anteriores

        $faker = Faker::create();

        for ($i = 0; $i < 10; $i++) {
            Movie::create([
                'title' => $faker->sentence(3),
                'synopsis' => $faker->paragraph(),
                'year' => $faker->numberBetween(1980,2025),
                'cover' => $faker->imageUrl(200,300,'movies',true)
            ]);
        }
    }
}
