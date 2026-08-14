<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $qty = $this->faker->numberBetween(2, 10);
        return [
            'category_id' => Category::factory(),
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->unique()->isbn13(),
            'cover_image' => null,
            'quantity' => $qty,
            'available_quantity' => $qty,
            'description' => $this->faker->paragraph(),
        ];
    }
}
