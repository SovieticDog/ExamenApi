<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
<<<<<<< HEAD
use App\Interfaces\RoleInterface;
use App\Interfaces\EventosInterface;
use App\Interfaces\UsuarioInterface;
use App\Repositories\RoleRepository;
use App\Repositories\EventosRepository;
use App\Repositories\UsuarioRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RoleInterface::class, RoleRepository::class);
        $this->app->bind(EventosInterface::class, EventosRepository::class);
        $this->app->bind(UsuarioInterface::class, UsuarioRepository::class);
    }

    public function boot(): void
    {
=======
use App\Interfaces\EventosInterface;
use APP\Interfaces\EventosRepository;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(EventosInterface::class, EventosRepository::class);
    }

 
    public function boot(): void
    {
        
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
    }
}

