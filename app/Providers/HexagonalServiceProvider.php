<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Application\User\Ports\In\RegisterUserUseCaseInterface;
use App\Application\User\UseCases\RegisterUserUseCase;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Infrastructure\User\Persistence\Eloquent\EloquentUserRepository;

class HexagonalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Puerto de Entrada -> Implementación del Caso de Uso
        $this->app->bind(
            RegisterUserUseCaseInterface::class,
            RegisterUserUseCase::class
        );

        // Puerto de Salida -> Implementación del Repositorio
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );

        $this->app->bind(
            \App\Domain\User\Services\HasherInterface::class,
            \App\Infrastructure\Shared\Hashing\LaravelHasher::class
        );
    }

    public function boot(): void
    {
        //
    }
}
