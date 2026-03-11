<?php

namespace App\Services;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Exceptions\BusinessRuleException;
use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Interfaces\Repositories\WalletRepositoryInterface;
use App\Interfaces\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        protected UserRepositoryInterface $users,
        protected WalletRepositoryInterface $wallets,
    ) {}

    public function register(RegisterDTO $dto): User
    {
        $existing = $this->users->findByEmail($dto->email);
        if ($existing) {
            throw new BusinessRuleException('E-mail já cadastrado.', Response::HTTP_CONFLICT);
        }

        $user = $this->users->create($dto);
        $this->wallets->createForUser($user->id);

        return $user;
    }

    public function login(LoginDTO $dto): array
    {
        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        $token = Auth::guard('api')->attempt($credentials);
        if (!$token) {
            throw new BusinessRuleException('Credenciais inválidas.', Response::HTTP_UNAUTHORIZED);
        }

        return [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
            'user' => Auth::guard('api')->user(),
        ];
    }

    public function me(): User
    {
        return Auth::guard('api')->user();
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }
}
