<?php

namespace Database\Factories;

use App\Models\Gimnasio;
use App\Enums\EstadoGimnasio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Gimnasio>
 */
class GimnasioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = fake()->company() . ' ' . fake()->randomElement(['Gym', 'Box', 'Fitness Club']);

        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre) . '-' . fake()->unique()->numberBetween(100, 999),
            'descripcion' => fake()->sentence(12),
            'direccion' => fake()->address(),
            'telefono' => fake()->phoneNumber(),
            'email_contacto' => fake()->companyEmail(),
            'redes_sociales' => ['instagram' => '@' . Str::slug($nombre)],
            'estado' => EstadoGimnasio::Aprobado->value,
        ];
    }

    public function pendiente(): static
    {
        return $this->state(fn () => [
            'estado' => EstadoGimnasio::Pendiente->value,
        ]);
    }
}
