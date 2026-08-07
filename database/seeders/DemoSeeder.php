<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Gimnasio;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\PlanChegym;
use App\Models\Socio;
use App\Models\SuscripcionGimnasio;
use App\Models\SuscripcionSocio;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->superAdmin()->create([
            'name' => 'Super Admin CheGym',
            'email' => 'superadmin@chegym.test',
        ]);

        $planMensual = PlanChegym::factory()->create(['nombre' => 'Plan Mensual', 'duracion_dias' => 30]);

        Gimnasio::factory(3)->create()->each(function (Gimnasio $gimnasio) use ($planMensual) {
            User::factory()->adminGimnasio($gimnasio)->create([
                'name' => 'Gimnasio Ejemplo' . $gimnasio->nombre,
                'email' => 'gimnasioejemplo' . $gimnasio->id . '@chegym.test',
            ]);

            SuscripcionGimnasio::factory()->create([
                'gimnasio_id' => $gimnasio->id,
                'plan_chegym_id' => $planMensual->id,
            ]);

            $membresias = Membresia::factory(3)->create(['gimnasio_id' => $gimnasio->id]);

            User::factory(10)->socio($gimnasio)->create()->each(function (User $user) use ($membresias) {
                $socio = Socio::factory()->create(['user_id' => $user->id]);

                $suscripcion = SuscripcionSocio::factory()->create([
                    'socio_id' => $socio->id,
                    'membresia_id' => $membresias->random()->id,
                ]);

                Pago::factory(rand(1, 3))->create([
                    'suscripcion_socio_id' => $suscripcion->id,
                ]);
            });
        });
    }
}
