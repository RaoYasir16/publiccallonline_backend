<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestFreelancerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Define the geographical boundaries of Bahrain
        $latitudeMin = 25.7906;
        $latitudeMax = 26.2676;
        $longitudeMin = 50.4501;
        $longitudeMax = 50.8032;

        for ($i = 0; $i < 20; $i++) {
            // Generate realistic name and email
            $name = $faker->name;
            $email = $faker->unique()->safeEmail;

            // Insert a user
            $userId = DB::table('users')->insertGetId([
                'name' => $name,
                'email' => $email,
                'phone' => '+973' . rand(10000000, 99999999),
                'user_type' => 'freelancer',
                'password' => bcrypt('password'), // Default password
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert user location
            DB::table('user_locations')->insert([
                'user_id' => $userId,
                'latitude' => $this->randomFloat($latitudeMin, $latitudeMax),
                'longitude' => $this->randomFloat($longitudeMin, $longitudeMax),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert freelancer details
            DB::table('freelancer_details')->insert([
                'user_id' => $userId,
                'category_id' => rand(1, 10), // Random category ID between 1 and 10
                'about' => $faker->paragraph, // Random paragraph for "about"
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Generate a random float between two numbers.
     *
     * @param float $min
     * @param float $max
     * @return float
     */
    private function randomFloat(float $min, float $max): float
    {
        return $min + mt_rand() / mt_getrandmax() * ($max - $min);
    }
}
