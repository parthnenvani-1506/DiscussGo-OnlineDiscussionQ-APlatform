<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with clean, consistent platform data.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            BadgeSeeder::class,
            ReputationSettingsSeeder::class,
            AdminSeeder::class,
            ModeratorSeeder::class,
            CommunitySeeder::class,
        ]);
    }
}
