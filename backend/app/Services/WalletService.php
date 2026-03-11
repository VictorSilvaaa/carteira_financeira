<?php

namespace App\Services;

use App\DTOs\DepositDTO;
use App\DTOs\ReversalDTO;
use App\DTOs\TransferDTO;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Exceptions\BusinessRuleException;
use App\Interfaces\Repositories\TransactionRepositoryInterface;
use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Interfaces\Repositories\WalletRepositoryInterface;
use App\Interfaces\Services\WalletServiceInterface;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Money;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WalletService implements WalletServiceInterface
{
    public function __construct(
        protected WalletRepositoryInterface $wallets,
        protected TransactionRepositoryInterface $transactions,
        protected UserRepositoryInterface $users,
    ) {}

    /**
     * Retorna o saldo do usuário, criando a carteira se necessário.
     */
    public function getBalance(User $user): array
    {
        $wallet = $this->wallets->findByUserId($user->id) ?? $this->wallets->createForUser($user->id);

        return [
            'balance_cents' => $wallet->balance_cents,
            'balance' => Money::toDecimal($wallet->balance_cents),
        ];
    }

    /**
     * Registra um depósito e atualiza o saldo do usuário de forma transacional.
     */
    public function deposit(User $user, DepositDTO $dto): Transaction
    {
        return DB::transaction(function () use ($user, $dto) {
            // Lock pessimista para garantir consistência do saldo.
            $wallet = $this->wallets->lockByUserId($user->id) ?? $this->wallets->createForUser($user->id);
            $wallet->balance_cents += $dto->amount_cents;
            $this->wallets->save($wallet);

            // Registra a transação de depósito.
            return $this->transactions->create([
                'type' => TransactionType::DEPOSIT,
                'status' => TransactionStatus::COMPLETED,
                'amount_cents' => $dto->amount_cents,
                'to_user_id' => $user->id,
                'description' => $dto->description,
            ]);
        });
    }

    /**
     * Transfere saldo entre usuários com validações e controle de concorrência.
     */
    public function transfer(User $user, TransferDTO $dto): Transaction
    {
        return DB::transaction(function () use ($user, $dto) {
            // Valida destinatário e evita auto-transferência.
            $recipient = $this->users->findByEmail($dto->recipient_email);
            if (!$recipient) {
                throw new BusinessRuleException('Destinatário não encontrado.', Response::HTTP_NOT_FOUND);
            }

            if ($recipient->id === $user->id) {
                throw new BusinessRuleException('Não é possível transferir para si mesmo.', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $walletIds = [$user->id, $recipient->id];
            // Garantir ordem consistente para evitar deadlocks.
            sort($walletIds);

            $firstWallet = $this->wallets->lockByUserId($walletIds[0]) ?? $this->wallets->createForUser($walletIds[0]);
            $secondWallet = $this->wallets->lockByUserId($walletIds[1]) ?? $this->wallets->createForUser($walletIds[1]);

            $senderWallet = $user->id === $firstWallet->user_id ? $firstWallet : $secondWallet;
            $recipientWallet = $user->id === $firstWallet->user_id ? $secondWallet : $firstWallet;

            if ($senderWallet->balance_cents < $dto->amount_cents) {
                throw new BusinessRuleException('Saldo insuficiente para transferência.', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            // Atualiza saldos de forma atômica.
            $senderWallet->balance_cents -= $dto->amount_cents;
            $recipientWallet->balance_cents += $dto->amount_cents;

            $this->wallets->save($senderWallet);
            $this->wallets->save($recipientWallet);

            // Registra a transação de transferência.
            return $this->transactions->create([
                'type' => TransactionType::TRANSFER,
                'status' => TransactionStatus::COMPLETED,
                'amount_cents' => $dto->amount_cents,
                'from_user_id' => $user->id,
                'to_user_id' => $recipient->id,
                'description' => $dto->description,
            ]);
        });
    }

    /**
     * Lista transações relacionadas ao usuário.
     */
    public function listTransactions(User $user): Collection
    {
        return $this->transactions->listByUserId($user->id);
    }

    /**
     * Reverte uma transação válida e registra a operação de reversão.
     */
    public function reverse(User $user, int $transactionId, ReversalDTO $dto): Transaction
    {
        return DB::transaction(function () use ($user, $transactionId, $dto) {
            $transaction = $this->transactions->findById($transactionId);
            if (!$transaction) {
                throw new BusinessRuleException('Transação não encontrada.', Response::HTTP_NOT_FOUND);
            }

            if ($transaction->type === TransactionType::REVERSAL) {
                throw new BusinessRuleException('Não é possível reverter uma reversão.', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            if ($transaction->reversal_transaction_id) {
                throw new BusinessRuleException('Esta transação já foi revertida.', Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $isParticipant = $transaction->from_user_id === $user->id || $transaction->to_user_id === $user->id;
            if (!$isParticipant) {
                throw new BusinessRuleException('Você não tem permissão para reverter esta transação.', Response::HTTP_FORBIDDEN);
            }

            // Aplica o efeito inverso da transação original.
            $this->applyReversal($transaction);

            $reversal = $this->transactions->create([
                'type' => TransactionType::REVERSAL,
                'status' => TransactionStatus::COMPLETED,
                'amount_cents' => $transaction->amount_cents,
                'from_user_id' => $transaction->to_user_id,
                'to_user_id' => $transaction->from_user_id,
                'reversal_of_transaction_id' => $transaction->id,
                'description' => $dto->reason,
            ]);

            $transaction->status = TransactionStatus::REVERSED;
            $transaction->reversal_transaction_id = $reversal->id;
            $transaction->reversed_at = now();
            $this->transactions->save($transaction);

            return $reversal;
        });
    }

    /**
     * Aplica a movimentação inversa de uma transação.
     */
    protected function applyReversal(Transaction $transaction): void
    {
        if ($transaction->type === TransactionType::DEPOSIT) {
            $wallet = $this->wallets->lockByUserId($transaction->to_user_id)
                ?? $this->wallets->createForUser($transaction->to_user_id);
            $wallet->balance_cents -= $transaction->amount_cents;
            $this->wallets->save($wallet);
            return;
        }

        if ($transaction->type === TransactionType::TRANSFER) {
            $walletIds = [$transaction->from_user_id, $transaction->to_user_id];

            // Garantir ordem consistente para evitar deadlocks
            sort($walletIds);

            $firstWallet = $this->wallets->lockByUserId($walletIds[0]) ?? $this->wallets->createForUser($walletIds[0]);
            $secondWallet = $this->wallets->lockByUserId($walletIds[1]) ?? $this->wallets->createForUser($walletIds[1]);

            $senderWallet = $transaction->from_user_id === $firstWallet->user_id ? $firstWallet : $secondWallet;
            $recipientWallet = $transaction->to_user_id === $firstWallet->user_id ? $firstWallet : $secondWallet;

            $senderWallet->balance_cents += $transaction->amount_cents;
            $recipientWallet->balance_cents -= $transaction->amount_cents;

            $this->wallets->save($senderWallet);
            $this->wallets->save($recipientWallet);
        }
    }
}
