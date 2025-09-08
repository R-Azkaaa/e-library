<?php

namespace Database\Factories;


use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
     protected $model = Book::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name,
            'stock' => $this->faker->numberBetween(1, 10),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'shelf_id' => Shelf::inRandomOrder()->first()->id ?? Shelf::factory(),
        ];
    }
}
