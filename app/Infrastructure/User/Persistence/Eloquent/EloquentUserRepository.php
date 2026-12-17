<?php

namespace App\Infrastructure\User\Persistence\Eloquent;

use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserEmail;
use App\Infrastructure\User\Persistence\Eloquent\Models\EloquentUser;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
        EloquentUser::updateOrCreate(
            ['id' => $user->getId()->value()],
            [
                'name' => $user->getName(),
                'email' => $user->getEmail()->value(),
                'password' => $user->getPassword(),
            ]
        );
    }

    public function findById(UserId $id): ?User
    {
        $model = EloquentUser::find($id->value());
        if (!$model) return null;

        return $this->toDomain($model);
    }

    public function findByEmail(string $email): ?User
    {
        $model = EloquentUser::where('email', $email)->first();
        if (!$model) return null;

        return $this->toDomain($model);
    }

    private function toDomain(EloquentUser $model): User
    {
        return new User(
            new UserId($model->id),
            $model->name,
            new UserEmail($model->email),
            $model->password
        );
    }
}
