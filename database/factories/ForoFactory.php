<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Foro>
 */
class ForoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userIds = User::query()->pluck('id')->all();
        $tipo = fake()->randomElement(['bug', 'recomendacion']);

        return [
            'user_id' => $userIds === [] ? null : fake()->randomElement($userIds),
            'tipo' => $tipo,
            'descripcion' => $tipo === 'bug'
                ? 'Se detectó un inconveniente: '.fake()->paragraph()
                : 'Sugerencia para mejorar el sistema: '.fake()->paragraph(),
        ];
    }
}
