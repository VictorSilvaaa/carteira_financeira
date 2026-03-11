<?php

namespace Database\Seeders;

use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::firstOrCreate(
            ['email' => 'alice@carteira.test'],
            ['name' => 'Alice Souza', 'password' => Hash::make('password')]
        );

        $bob = User::firstOrCreate(
            ['email' => 'bruno@carteira.test'],
            ['name' => 'Bruno Lima', 'password' => Hash::make('password')]
        );

        $aliceWallet = Wallet::firstOrCreate(
            ['user_id' => $alice->id],
            ['balance_cents' => 150000]
        );

        $bobWallet = Wallet::firstOrCreate(
            ['user_id' => $bob->id],
            ['balance_cents' => 80000]
        );

        Transaction::firstOrCreate([
            'type' => TransactionType::DEPOSIT,
            'to_user_id' => $alice->id,
            'amount_cents' => $aliceWallet->balance_cents,
        ], [
            'type' => TransactionType::DEPOSIT,
            'status' => TransactionStatus::COMPLETED,
            'amount_cents' => $aliceWallet->balance_cents,
            'to_user_id' => $alice->id,
            'description' => 'Depósito inicial',
        ]);

        Transaction::firstOrCreate([
            'type' => TransactionType::DEPOSIT,
            'to_user_id' => $bob->id,
            'amount_cents' => $bobWallet->balance_cents,
        ], [
            'type' => TransactionType::DEPOSIT,
            'status' => TransactionStatus::COMPLETED,
            'amount_cents' => $bobWallet->balance_cents,
            'to_user_id' => $bob->id,
            'description' => 'Depósito inicial',
        ]);
    }
}
