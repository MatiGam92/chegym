<?php

namespace App\Livewire\Socio;

use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Renderiza la vista Blade asociada al dashboard o panel principal del socio.
     * 
     * Retorna la plantilla visual correspondiente (`resources/views/livewire/socio/dashboard.blade.php`),
     * la cual sirve como punto de acceso y resumen general para el socio autenticado.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('livewire.socio.dashboard');
    }
}