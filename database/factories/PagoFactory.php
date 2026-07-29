<?php

namespace Database\Factories;

use App\Models\Pago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pago>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'monto' => fake()->randomElement([18500, 49900, 175000]),
            'estado' => 'aprobado',
            'proveedor' => fake()->randomElement(['mercadopago', 'stripe']),
            'referencia_pago' => fake()->uuid(),
            'fecha_pago' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
