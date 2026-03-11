<?php

namespace Tests\Unit;

use App\DTOs\DepositDTO;
use App\DTOs\ReversalDTO;
use App\DTOs\TransferDTO;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Exceptions\BusinessRuleException;
use App\Models\User;
use App\Models\Wallet;
use App\Repositories\TransactionRepository;
use App\Repositories\UserRepository;
use App\Repositories\WalletRepository;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): WalletService
    {
        return new WalletService(
            new WalletRepository(),
            new TransactionRepository(),
            new UserRepository()
        );
    }

    public function test_deposit_creates_transaction_and_updates_balance(): void
    {
        $user = User::factory()->create();

        $transaction = $this->service()->deposit($user, new DepositDTO(10000, 'Depósito inicial'));

        $this->assertSame(TransactionType::DEPOSIT, $transaction->type);
        $this->assertSame(TransactionStatus::COMPLETED, $transaction->status);

        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertNotNull($wallet);
        $this->assertSame(10000, $wallet->balance_cents);
    }

    public function test_deposit_adds_to_negative_balance(): void
    {
        $user = User::factory()->create();
        Wallet::create(['user_id' => $user->id, 'balance_cents' => -5000]);

        $this->service()->deposit($user, new DepositDTO(10000, null));

        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertNotNull($wallet);
        $this->assertSame(5000, $wallet->balance_cents);
    }

    public function test_transfer_moves_balance_and_creates_transaction(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();
        Wallet::create(['user_id' => $sender->id, 'balance_cents' => 20000]);
        Wallet::create(['user_id' => $recipient->id, 'balance_cents' => 1000]);

        $transaction = $this->service()->transfer(
            $sender,
            new TransferDTO($recipient->email, 5000, 'Teste')
        );

        $this->assertSame(TransactionType::TRANSFER, $transaction->type);
        $this->assertSame(TransactionStatus::COMPLETED, $transaction->status);

        $senderWallet = Wallet::where('user_id', $sender->id)->first();
        $recipientWallet = Wallet::where('user_id', $recipient->id)->first();
        $this->assertSame(15000, $senderWallet?->balance_cents);
        $this->assertSame(6000, $recipientWallet?->balance_cents);
    }

    public function test_transfer_with_insufficient_balance_throws_exception(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();
        Wallet::create(['user_id' => $sender->id, 'balance_cents' => 1000]);
        Wallet::create(['user_id' => $recipient->id, 'balance_cents' => 0]);

        $this->expectException(BusinessRuleException::class);

        $this->service()->transfer(
            $sender,
            new TransferDTO($recipient->email, 5000, null)
        );
    }

    public function test_reverse_transfer_restores_balance_and_marks_original(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();
        Wallet::create(['user_id' => $sender->id, 'balance_cents' => 20000]);
        Wallet::create(['user_id' => $recipient->id, 'balance_cents' => 0]);

        $transfer = $this->service()->transfer(
            $sender,
            new TransferDTO($recipient->email, 5000, 'Pagamento')
        );

        $reversal = $this->service()->reverse($sender, $transfer->id, new ReversalDTO('Erro'));

        $senderWallet = Wallet::where('user_id', $sender->id)->first();
        $recipientWallet = Wallet::where('user_id', $recipient->id)->first();

        $this->assertSame(20000, $senderWallet?->balance_cents);
        $this->assertSame(0, $recipientWallet?->balance_cents);

        $transfer->refresh();
        $this->assertSame(TransactionStatus::REVERSED, $transfer->status);
        $this->assertSame($reversal->id, $transfer->reversal_transaction_id);
        $this->assertSame($transfer->id, $reversal->reversal_of_transaction_id);
        $this->assertSame(TransactionType::REVERSAL, $reversal->type);
    }
}
