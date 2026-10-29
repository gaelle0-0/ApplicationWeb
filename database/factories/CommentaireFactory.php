<?php

namespace Database\Factories;

use App\Models\Commentaire;
use App\Models\Animaux;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animaux::factory(),
            'commentaire' => fake()->paragraph(),
        ];
    }
}
