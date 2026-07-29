<?php

namespace Database\Factories;

use App\Models\SuscripcionSocio;
use App\Enums\EstadoSuscripcion;
use App\Models\Membresia;
use App\Models\Socio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuscripcionSocio>
 */
class SuscripcionSocioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-45 days', 'now');
        $vencida = fake()->boolean(25);
        
        return [
            'socio_id' => Socio::factory(),
            'membresia_id' => Membresia::factory(),
            'estado' => $vencida ? EstadoSuscripcion::Vencida->value : EstadoSuscripcion::Activa->value,
            'fecha_inicio' => $inicio,
            'fecha_vencimiento' => $vencida
                ? fake()->dateTimeBetween('-10 days', '-1 days')
                : fake()->dateTimeBetween('+1 days', '+25 days'),
        ];
    }
}
