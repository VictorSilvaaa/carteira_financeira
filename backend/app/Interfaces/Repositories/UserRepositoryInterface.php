<?php

namespace App\Interfaces\Repositories;

use App\DTOs\RegisterDTO;
use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function findById(int $id): ?User;

    public function create(RegisterDTO $dto): User;
}
