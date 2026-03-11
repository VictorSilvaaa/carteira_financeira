<?php

namespace App\Http\Controllers;

use App\DTOs\DepositDTO;
use App\DTOs\ReversalDTO;
use App\DTOs\TransactionDTO;
use App\DTOs\TransferDTO;
use App\Exceptions\BusinessRuleException;
use App\Http\Requests\DepositRequest;
use App\Http\Requests\ReversalRequest;
use App\Http\Requests\TransferRequest;
use App\Interfaces\Services\WalletServiceInterface;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function __construct(
        protected WalletServiceInterface $service
    ) {}

    public function balance(): JsonResponse
    {
        try {
            $data = $this->service->getBalance(request()->user());
            return response()->json($data, Response::HTTP_OK);
        } catch (Exception $e) {
            Log::critical('Erro ao consultar saldo: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao consultar saldo.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function deposit(DepositRequest $request): JsonResponse
    {
        try {
            $dto = DepositDTO::fromRequest($request);
            $transaction = $this->service->deposit($request->user(), $dto);

            return response()->json([
                'message' => 'Depósito realizado com sucesso.',
                'transaction' => TransactionDTO::fromModel($transaction),
            ], Response::HTTP_CREATED);
        } catch (BusinessRuleException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status());
        } catch (Exception $e) {
            Log::critical('Erro ao depositar: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao processar depósito.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function transfer(TransferRequest $request): JsonResponse
    {
        try {
            $dto = TransferDTO::fromRequest($request);
            $transaction = $this->service->transfer($request->user(), $dto);

            return response()->json([
                'message' => 'Transferência realizada com sucesso.',
                'transaction' => TransactionDTO::fromModel($transaction),
            ], Response::HTTP_CREATED);
        } catch (BusinessRuleException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status());
        } catch (Exception $e) {
            Log::critical('Erro ao transferir: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao processar transferência.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function transactions(): JsonResponse
    {
        try {
            $transactions = $this->service->listTransactions(request()->user())
                ->map(fn ($transaction) => TransactionDTO::fromModel($transaction));

            return response()->json(['transactions' => $transactions], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::critical('Erro ao listar transações: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao listar transações.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reverse(ReversalRequest $request, int $transactionId): JsonResponse
    {
        try {
            $dto = ReversalDTO::fromRequest($request);
            $transaction = $this->service->reverse($request->user(), $transactionId, $dto);

            return response()->json([
                'message' => 'Transação revertida com sucesso.',
                'transaction' => TransactionDTO::fromModel($transaction),
            ], Response::HTTP_CREATED);
        } catch (BusinessRuleException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status());
        } catch (Exception $e) {
            Log::critical('Erro ao reverter transação: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Erro ao reverter transação.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
