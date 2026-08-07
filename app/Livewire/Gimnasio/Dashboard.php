<?php

namespace App\Livewire\Gimnasio;

use App\Models\Socio;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class Dashboard extends Component
{
    #[Computed]
    public function totalSocios(): int
    {
        return $this->sociosDelGimnasio()->count();
    }

    #[Computed]
    public function sociosVencidos(): int
    {
        return $this->sociosDelGimnasio()
            ->whereHas('suscripciones', fn ($q) => $q->where('estado', 'vencida'))
            ->count();
    }

    #[Computed]
    public function sociosRecientes()
    {
        return $this->sociosDelGimnasio()
            ->with(['user', 'suscripcionActiva.membresia'])
            ->latest('fecha_alta')
            ->take(5)
            ->get();
    }

    private function sociosDelGimnasio()
    {
        return Socio::whereHas(
            'user',
            fn ($q) => $q->where('gimnasio_id', auth()->user()->gimnasio_id)
        );
    }

    public function render()
    {
        return view('livewire.gimnasio.dashboard');
    }
}