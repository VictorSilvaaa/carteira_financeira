<?php

namespace App\DTOs;

use App\Models\Transaction;
use App\Support\Money;

class TransactionDTO
{
    public static function fromModel(Transaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'type' => $transaction->type->value,
            'status' => $transaction->status->value,
            'amount_cents' => $transaction->amount_cents,
            'amount' => Money::toDecimal($transaction->amount_cents),
            'from_user' => $transaction->fromUser ? [
                'id' => $transaction->fromUser->id,
                'name' => $transaction->fromUser->name,
                'email' => $transaction->fromUser->email,
            ] : null,
            'to_user' => $transaction->toUser ? [
                'id' => $transaction->toUser->id,
                'name' => $transaction->toUser->name,
                'email' => $transaction->toUser->email,
            ] : null,
            'reversal_of_transaction_id' => $transaction->reversal_of_transaction_id,
            'reversal_transaction_id' => $transaction->reversal_transaction_id,
            'reversed_at' => $transaction->reversed_at?->toISOString(),
            'description' => $transaction->description,
            'created_at' => $transaction->created_at?->toISOString(),
        ];
    }
}
