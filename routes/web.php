<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Gimnasio\Dashboard;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth', 'role:admin_gimnasio', 'gimnasio.activo'])
    ->prefix('panel')
    ->name('panel.')
    ->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
    });

require __DIR__.'/auth.php';
