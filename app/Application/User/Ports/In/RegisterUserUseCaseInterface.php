<?php

namespace App\Application\User\Ports\In;

use App\Application\User\DTOs\RegisterUserDTO;

interface RegisterUserUseCaseInterface
{
    public function execute(RegisterUserDTO $dto): void;
}
