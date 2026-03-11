<?php

namespace App\Http\Controllers;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Exceptions\BusinessRuleException;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Interfaces\Services\AuthServiceInterface;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function __construct(
        protected AuthServiceInterface $service
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $dto = RegisterDTO::fromRequest($request);
            $user = $this->service->register($dto);

            return response()->json([
                'message' => 'Cadastro realizado com sucesso.',
                'user' => $user,
            ], Response::HTTP_CREATED);
        } catch (BusinessRuleException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status());
        } catch (Exception $e) {
            Log::critical('Erro no cadastro: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao cadastrar usuário.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $dto = LoginDTO::fromRequest($request);
            $data = $this->service->login($dto);

            return response()->json($data, Response::HTTP_OK);
        } catch (BusinessRuleException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status());
        } catch (Exception $e) {
            Log::critical('Erro no login: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao autenticar.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function me(): JsonResponse
    {
        try {
            return response()->json([
                'user' => $this->service->me(),
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::critical('Erro ao buscar usuário: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao buscar usuário.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(): JsonResponse
    {
        try {
            $this->service->logout();
            return response()->json(null, Response::HTTP_NO_CONTENT);
        } catch (Exception $e) {
            Log::critical('Erro no logout: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao finalizar sessão.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
