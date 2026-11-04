<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Admin', 'Staff', 'Client'] as $role) {
            DB::table('user_roles')->updateOrInsert(
                ['role' => $role],
                [
                    'role' => $role,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
