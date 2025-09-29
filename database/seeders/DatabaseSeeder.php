<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutkan: roles dulu, lalu users (admin/legal/sekretaris/direktur)
        $this->call([
            RolesSeeder::class,
            UserSeeder::class,
        ]);
    }
}
