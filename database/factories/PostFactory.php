<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
    $compagneros = ['Andrea', 'Ricardo', 'Alex', 'Samuel', 'Nico'];
    return [
        'titulo' => $this->faker->sentence(),
        'contenido' => $this->faker->paragraph(),
        'autor' => $this->faker->randomElement($compagneros),
    ];
}
}
