<?php

namespace App\Application\User\UseCases;

use App\Application\User\DTOs\RegisterUserDTO;
use App\Application\User\Ports\In\RegisterUserUseCaseInterface;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserEmail;
use App\Domain\User\Services\HasherInterface;

final class RegisterUserUseCase implements RegisterUserUseCaseInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly HasherInterface $hasher
    ) {}

    public function execute(RegisterUserDTO $dto): void
    {
        // 1. Crear Objetos de Valor
        $userId = new UserId(uniqid('', true)); // En producción usar un UUID generator
        $userEmail = new UserEmail($dto->email);

        // 2. Verificar si el email ya existe (Regla de Negocio)
        if ($this->userRepository->findByEmail($dto->email) !== null) {
            throw new \DomainException("El email ya está registrado.");
        }

        // 3. Crear la Entidad
        $user = new User(
            $userId,
            $dto->name,
            $userEmail,
           $this->hasher->hash($dto->password) // Idealmente, esto debería venir de un servicio de hashing inyectado
        );

        // 4. Persistir a través del Puerto de Salida
        $this->userRepository->save($user);
    }
}
