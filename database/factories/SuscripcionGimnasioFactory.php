<?php

namespace Database\Factories;

use App\Models\SuscripcionGimnasio;
use App\Enums\EstadoSuscripcion;
use App\Models\Gimnasio;
use App\Models\PlanChegym;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuscripcionGimnasio>
 */
class SuscripcionGimnasioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-2 months', 'now');
        
        return [
            'gimnasio_id' => Gimnasio::factory(),
            'plan_chegym_id' => PlanChegym::factory(),
            'estado' => EstadoSuscripcion::Activa->value,
            'fecha_inicio' => $inicio,
            'fecha_vencimiento' => (clone $inicio)->modify('+30 days'),
            'proveedor_pago' => 'mercadopago',
            'referencia_pago' => fake()->uuid(),
        ];
    }
}
