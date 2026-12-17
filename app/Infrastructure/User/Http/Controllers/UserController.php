<?php

namespace App\Infrastructure\User\Http\Controllers;

use App\Application\User\DTOs\RegisterUserDTO;
use App\Application\User\Ports\In\RegisterUserUseCaseInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class UserController extends Controller
{
    public function __construct(
        private readonly RegisterUserUseCaseInterface $registerUserUseCase
    ) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $dto = new RegisterUserDTO(
            $validated['name'],
            $validated['email'],
            $validated['password']
        );

        try {
            $this->registerUserUseCase->execute($dto);
            return response()->json(['message' => 'User registered successfully'], 201);
        } catch (\DomainException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
