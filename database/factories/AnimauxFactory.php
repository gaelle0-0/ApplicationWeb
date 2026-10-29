<?php

namespace Database\Factories;

use App\Models\Animaux;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Animaux>
 */
class AnimauxFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nom' => fake()->firstName(),
            'espece' => fake()->randomElement(['Chien', 'Chat', 'Lapin', 'Perroquet', 'Hamster']),
            'published_at' => now(),
        ];
    }

    public function nonPublie(): static{
        return $this->state(fn () => ['published_at' => null]);
    }
}
