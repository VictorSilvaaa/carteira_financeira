<?php

namespace App\Repositories;

use App\Interfaces\Repositories\WalletRepositoryInterface;
use App\Models\Wallet;

class WalletRepository implements WalletRepositoryInterface
{
    public function findByUserId(int $userId): ?Wallet
    {
        return Wallet::where('user_id', $userId)->first();
    }

    public function lockByUserId(int $userId): ?Wallet
    {
        return Wallet::where('user_id', $userId)->lockForUpdate()->first();
    }

    public function createForUser(int $userId): Wallet
    {
        return Wallet::create([
            'user_id' => $userId,
            'balance_cents' => 0,
        ]);
    }

    public function save(Wallet $wallet): Wallet
    {
        $wallet->save();
        return $wallet;
    }
}
