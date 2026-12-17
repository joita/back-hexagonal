<?php

namespace App\Domain\User\Entities;

use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserEmail;

final class User
{
    private UserId $id;
    private string $name;
    private UserEmail $email;
    private string $password;

    public function __construct(UserId $id, string $name, UserEmail $email, string $password)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getId(): UserId { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): UserEmail { return $this->email; }
    public function getPassword(): string { return $this->password; }

    // Aquí podrías añadir lógica de negocio, ej: changePassword, etc.
}
