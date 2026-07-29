<?php

namespace Database\Factories;

use App\Models\Socio;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Socio>
 */
class SocioFactory extends Factory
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
            'documento' => fake()->unique()->numerify('########'),
            'fecha_nacimiento' => fake()->dateTimeBetween('-50 years', '-16 years'),
            'telefono' => fake()->phoneNumber(),
            'direccion' => fake()->address(),
            'estado' => 'activo',
            'fecha_alta' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
