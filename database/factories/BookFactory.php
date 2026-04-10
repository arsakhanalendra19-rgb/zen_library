<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  public function definition(): array
{
    // List kategori biar bukunya variatif di dashboard
    $categories = ['Technology', 'Science', 'Fiction', 'History', 'Philosophy'];

    return [
        'title'    => fake()->sentence(3),
        'author'   => fake()->name(),
        // Mengambil satu kategori acak dari list di atas
        'category' => fake()->randomElement($categories), 
        'stock'    => fake()->numberBetween(1, 20),
        'synopsis' => fake()->paragraph(3),
        'cover'    => null, 
    ];
}
}
