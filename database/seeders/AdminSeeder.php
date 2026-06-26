<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@goldenplate.com'
            ],
            [
                'name' => 'Admin',

                'password' => bcrypt(
                    'admin123'
                )
            ]
        );

        $admin->assignRole(
            'Admin'
        );
    }
}