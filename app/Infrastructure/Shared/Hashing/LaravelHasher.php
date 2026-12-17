<?php

namespace App\Infrastructure\Shared\Hashing;

use App\Domain\User\Services\HasherInterface;
use Illuminate\Contracts\Hashing\Hasher;

final class LaravelHasher implements HasherInterface
{
    public function __construct(
        private readonly Hasher $hasher
    ) {}

    public function hash(string $plainText): string
    {
        return $this->hasher->make($plainText);
    }

    public function verify(string $plainText, string $hashed): bool
    {
        return $this->hasher->check($plainText, $hashed);
    }
}
