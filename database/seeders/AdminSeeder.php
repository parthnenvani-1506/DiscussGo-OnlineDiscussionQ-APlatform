<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('admin123');

        Admin::updateOrCreate(
            ['username' => 'admin'],
            [
                'username' => 'admin',
                'email' => 'admin@discusshub.ai',
                'password' => $password,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@discusshub.ai'],
            [
                'user_name'         => 'admin',
                'email'             => 'admin@discusshub.ai',
                'password'          => $password,
                'role'              => 'admin',
                'level'             => 'mentor',
                'reputation'        => 10000,
                'bio'               => 'System Administrator & Lead Architect of DiscussHub.',
                'profile_image'     => 'default_profile.png',
                'email_verified_at' => now(),
            ]
        );
    }
}
