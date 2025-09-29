<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'legal@example.com'], [
            'name' => 'Kepala Legal',
            'password' => Hash::make('password'),
            'role' => 'head_legal',
        ]);

        User::updateOrCreate(['email' => 'sekretaris@example.com'], [
            'name' => 'Sekretaris Direktur',
            'password' => Hash::make('password'),
            'role' => 'secretary',
        ]);

        User::updateOrCreate(['email' => 'direktur@example.com'], [
            'name' => 'Direktur',
            'password' => Hash::make('password'),
            'role' => 'director',
        ]);

        User::updateOrCreate(['email'=>'admin@example.com'],[
            'name'=>'Administrator',
            'password'=>Hash::make('password'),
            'role'=>'admin',
]);
    }
}
