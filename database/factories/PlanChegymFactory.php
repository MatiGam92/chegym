<?php

namespace Database\Factories;

use App\Models\PlanChegym;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanChegym>
 */
class PlanChegymFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = fake()->randomElement(['Plan Mensual', 'Plan Anual']);    
        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre),
            'precio' => $nombre === 'Plan Anual' ? 149990 : 14990,
            'duracion_dias' => $nombre === 'Plan Anual' ? 365 : 30,
            'beneficios' => ['Socios ilimitados', 'Soporte prioritario', 'Perfil público del gimnasio'],
            'activo' => true,
        ];
    }
}
