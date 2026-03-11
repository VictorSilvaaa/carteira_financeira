<?php

namespace App\Interfaces\Services;

use App\DTOs\DepositDTO;
use App\DTOs\ReversalDTO;
use App\DTOs\TransferDTO;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

interface WalletServiceInterface
{
    public function getBalance(User $user): array;

    public function deposit(User $user, DepositDTO $dto): Transaction;

    public function transfer(User $user, TransferDTO $dto): Transaction;

    public function listTransactions(User $user): Collection;

    public function reverse(User $user, int $transactionId, ReversalDTO $dto): Transaction;
}
