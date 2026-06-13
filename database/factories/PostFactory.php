<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $seed = fake()->unique()->numberBetween(1, 1000);
        return [
            'title' => fake()->sentence(4),
            'body' => fake()->paragraphs(3, true),
            'category_id' => Category::factory(),
            'featured_image' => "https://picsum.photos/seed/{$seed}/800/600",
            'is_published' => true,
        ];
    }
}
