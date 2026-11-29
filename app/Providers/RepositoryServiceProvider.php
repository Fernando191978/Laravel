<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\ActividadRepositoryInterface;// <-- ActividadRepository
use App\Repositories\Eloquent\EloquentActividadRepository;   // <-- ActividadRepository
use App\Repositories\Interfaces\ProyectoRepositoryInterface; // <-- ProyectoRepository
use App\Repositories\Eloquent\EloquentProyectoRepository;     // <-- ProyectoRepository

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Acá unimos la interfaz con la implementación real actividad
        $this->app->bind(
            ActividadRepositoryInterface::class,
            EloquentActividadRepository::class
        );
        // Acá unimos la interfaz con la implementación real proyecto
         $this->app->bind(
            ProyectoRepositoryInterface::class,
            EloquentProyectoRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}