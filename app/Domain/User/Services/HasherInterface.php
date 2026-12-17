<?php

namespace App\Domain\User\Services;

interface HasherInterface
{
    public function hash(string $plainText): string;
    public function verify(string $plainText, string $hashed): bool;
}
