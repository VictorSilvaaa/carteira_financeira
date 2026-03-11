<?php

namespace App\Interfaces\Repositories;

use App\Models\Transaction;
use Illuminate\Support\Collection;

interface TransactionRepositoryInterface
{
    public function create(array $data): Transaction;

    public function findById(int $id): ?Transaction;

    public function listByUserId(int $userId): Collection;

    public function save(Transaction $transaction): Transaction;
}
