<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['user_name' => 'jsanguyo'],
            [
                'full_name' => 'Jerry G. Sanguyo jr.',
                'password' => Hash::make('admin1234'),
                'role' => 'superadmin',
            ]
        );
    }
}
