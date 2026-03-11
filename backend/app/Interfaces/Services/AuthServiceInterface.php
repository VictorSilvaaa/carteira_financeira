<?php

namespace App\Interfaces\Services;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Models\User;

interface AuthServiceInterface
{
    public function register(RegisterDTO $dto): User;

    public function login(LoginDTO $dto): array;

    public function me(): User;

    public function logout(): void;
}
