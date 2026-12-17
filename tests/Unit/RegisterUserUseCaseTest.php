<?php

namespace Tests\Unit;

use App\Application\User\DTOs\RegisterUserDTO;
use App\Application\User\UseCases\RegisterUserUseCase;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\Services\HasherInterface;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserEmail;
use PHPUnit\Framework\TestCase;

class RegisterUserUseCaseTest extends TestCase
{
    private function fakeHasher(): HasherInterface
    {
        return new class implements HasherInterface {
            public function hash(string $plainText): string
            {
                return 'hashed_' . $plainText;
            }
            public function verify(string $plainText, string $hashed): bool
            {
                return $hashed === 'hashed_' . $plainText;
            }
        };
    }

    public function test_it_registers_a_new_user()
    {
        $repository = new class implements UserRepositoryInterface {
            public ?User $savedUser = null;
            public function save(User $user): void { $this->savedUser = $user; }
            public function findById(UserId $id): ?User { return null; }
            public function findByEmail(string $email): ?User { return null; }
        };

        $useCase = new RegisterUserUseCase($repository, $this->fakeHasher());
        $dto = new RegisterUserDTO('John Doe', 'john@example.com', 'password123');

        $useCase->execute($dto);

        $this->assertNotNull($repository->savedUser);
        $this->assertEquals('John Doe', $repository->savedUser->getName());
        $this->assertEquals('hashed_password123', $repository->savedUser->getPassword());
    }

    public function test_it_throws_exception_if_email_already_exists()
    {
        $existingUser = new User(
            new UserId('some-existing-id'),
            'Existing User',
            new UserEmail('existing@example.com'),
            'hashed_password'
        );
        $repository = new class($existingUser) implements UserRepositoryInterface {
            public function __construct(private User $user) {}
            public function save(User $user): void {}
            public function findById(UserId $id): ?User { return null; }
            public function findByEmail(string $email): ?User { return $this->user; }
        };

        $useCase = new RegisterUserUseCase($repository, $this->fakeHasher());
        $dto = new RegisterUserDTO('Jane', 'existing@example.com', 'pass');

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('El email ya está registrado.');

        $useCase->execute($dto);
    }
}
