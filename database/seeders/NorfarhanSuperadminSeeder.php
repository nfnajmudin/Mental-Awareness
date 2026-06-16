<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NorfarhanSuperadminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['user_name' => 'Norfarhan'],
            [
                'full_name' => 'Norfarhan Najmudin',
                'password' => Hash::make('123456789'),
                'role' => 'superadmin',
            ]
        );
    }
}
