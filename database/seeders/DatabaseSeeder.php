<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run seeders in order
        $this->call([
            SettingsSeeder::class,
            RsvpContactSeeder::class,
            AdminSeeder::class,
        ]);
    }
}