<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
{
    // Ini akan otomatis bikin 100 buku dengan data acak
    \App\Models\Book::factory(100)->create();
}
}