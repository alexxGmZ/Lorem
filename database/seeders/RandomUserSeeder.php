<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RandomUserSeeder extends Seeder
{
    /**
     * Seed the application's database with random users.
     *
     * This is for local development / testing only. It is NOT called
     * by DatabaseSeeder, so `php artisan db:seed` in production
     * will not create random users.
     *
     * Usage:
     *   php artisan db:seed --class=RandomUserSeeder
     */
    public function run(): void
    {
        User::factory(2)->create([
            'role_id' => 2, // Staff
        ]);

        User::factory(8)->create([
            'role_id' => 3, // Client
        ]);
    }
}
