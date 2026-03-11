<?php

namespace App\Repositories;

use App\Interfaces\Repositories\TransactionRepositoryInterface;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function findById(int $id): ?Transaction
    {
        return Transaction::with(['fromUser', 'toUser'])->find($id);
    }

    public function listByUserId(int $userId): Collection
    {
        return Transaction::with(['fromUser', 'toUser'])
            ->where('from_user_id', $userId)
            ->orWhere('to_user_id', $userId)
            ->orderByDesc('id')
            ->get();
    }

    public function save(Transaction $transaction): Transaction
    {
        $transaction->save();
        return $transaction;
    }
}
