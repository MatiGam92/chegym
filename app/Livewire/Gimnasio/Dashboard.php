<?php

namespace App\Livewire\Gimnasio;

use App\Models\Socio;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

// Define el layout principal de la vista del panel administrativo que envolverá este componente
#[Layout('layouts.panel')]
class Dashboard extends Component
{
    /**
     * Calcula y almacena en caché (por request) la cantidad total de socios registrados en el gimnasio del usuario autenticado.
     *
     * @return int Total de socios pertenecientes al gimnasio.
     */
    #[Computed]
    public function totalSocios(): int
    {
        return $this->sociosDelGimnasio()->count();
    }

    /**
     * Calcula el total de socios que poseen actualmente al menos una suscripción en estado 'vencida'.
     *
     * @return int Cantidad de socios con suscripciones vencidas.
     */
    #[Computed]
    public function sociosVencidos(): int
    {
        return $this->sociosDelGimnasio()
            ->whereHas('suscripciones', fn ($q) => $q->where('estado', 'vencida'))
            ->count();
    }

    /**
     * Obtiene los últimos 5 socios registrados recientemente en el gimnasio.
     * 
     * Aplica Eager Loading (`with`) para optimizar la consulta cargando de antemano:
     * - `user`: Datos del usuario.
     * - `suscripcionActiva.membresia`: Suscripción activa junto con los detalles de su membresía correspondiente.
     *
     * @return \Illuminate\Database\Eloquent\Collection Colección con los 5 socios más recientes.
     */
    #[Computed]
    public function sociosRecientes()
    {
        return $this->sociosDelGimnasio()
            ->with(['user', 'suscripcionActiva.membresia'])
            ->latest('fecha_alta')
            ->take(5)
            ->get();
    }

    /**
     * Método auxiliar privado que retorna la consulta base (Query Builder) para filtrar socios.
     * 
     * Filtra los socios asegurando que el usuario (`user`) al que están vinculados 
     * pertenezca al mismo gimnasio que el usuario actualmente autenticado (`auth()->user()->gimnasio_id`).
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function sociosDelGimnasio()
    {
        return Socio::whereHas(
            'user',
            fn ($q) => $q->where('gimnasio_id', auth()->user()->gimnasio_id)
        );
    }

    /**
     * Renderiza la vista Blade asociada al componente Livewire del Dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('livewire.gimnasio.dashboard');
    }
}