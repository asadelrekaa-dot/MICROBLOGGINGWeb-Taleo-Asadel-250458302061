<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Admin@Penguasa.web'],
            [
                'name' => 'Penguasa Web',
                'password' => Hash::make('webtaleo'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
