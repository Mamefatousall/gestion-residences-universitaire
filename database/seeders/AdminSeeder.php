<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@ucad.sn'], // critère de recherche
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'Mamefatou.sall@ucad.sn'],
            [
                'name' => 'Mamefatou Sall',
                'password' => Hash::make('Mamefatou18@'),
                'role' => 'admin',
            ]
        );
    }
}
