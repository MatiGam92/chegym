<?php

namespace Database\Factories;

use App\Models\Membresia;
use App\Models\Gimnasio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Membresia>
 */
class MembresiaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tipo = fake()->randomElement([
            ['nombre' => 'Mensual', 'dias' => 30, 'precio' => 18500],
            ['nombre' => 'Trimestral', 'dias' => 90, 'precio' => 49900],
            ['nombre' => 'Anual', 'dias' => 365, 'precio' => 175000],
        ]);
        
        return [
            'gimnasio_id' => Gimnasio::factory(),
            'nombre' => $tipo['nombre'],
            'precio' => $tipo['precio'],
            'duracion_dias' => $tipo['dias'],
            'beneficios' => ['Acceso ilimitado', 'Clases grupales incluidas'],
            'activo' => true,
        ];
    }
}
