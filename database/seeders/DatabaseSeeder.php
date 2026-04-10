<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cara panggil BookSeeder ada di sini:
        $this->call([
            BookSeeder::class,
        ]);
    }
}