<?php

namespace App\Observers;

use App\Mail\TransactionReceipt;
use App\Models\Transaction;
use Illuminate\Support\Facades\Mail;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        $transaction->loadMissing(['fromUser', 'toUser']);

        $recipients = collect([$transaction->fromUser, $transaction->toUser])
            ->filter()
            ->unique('id');

        if ($recipients->isEmpty()) {
            return;
        }

        foreach ($recipients as $user) {
            $role = $user->id === $transaction->from_user_id ? 'from' : 'to';
            Mail::to($user->email)->queue(new TransactionReceipt($transaction, $role));
        }
    }
}
