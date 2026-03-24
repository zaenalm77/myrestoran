<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'category_id' => $this->faker->numberBetween(1, 2),
            'price' => $this->faker->numberBetween(10000, 50000),
            'description' => $this->faker->sentence(),
            //'img' => $this->faker->imageUrl(),
            'img' => fake()->randomElement(
                ['https://plus.unsplash.com/premium_photo-1694547926001-f2151e4a476b', 
                 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624',
                  'https://images.unsplash.com/photo-1638866281450-3933540af86a']
                  // 
                ),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
