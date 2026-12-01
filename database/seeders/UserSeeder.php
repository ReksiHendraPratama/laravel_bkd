<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Menggunakan locale Indonesia

        // 1. Buat 1 Admin
        User::create([
            'name' => 'Administrator',
            'role' => 'admin',
            'is_active' => true,
            'last_login_at' => now(),
        ]);

        // 2. Buat 5 Operator
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => $faker->name(),
                'role' => 'operator',
                'is_active' => true,
                'last_login_at' => $faker->optional()->dateTimeThisMonth(),
            ]);
        }

        // 3. Buat 20 User biasa
        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => $faker->name(),
                'role' => 'user',
                'is_active' => $faker->boolean(90),
                'last_login_at' => $faker->optional()->dateTimeThisMonth(),
            ]);
        }
    }
}
