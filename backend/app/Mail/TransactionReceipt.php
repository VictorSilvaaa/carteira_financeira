<?php

namespace App\Mail;

use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransactionReceipt extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Transaction $transaction,
        public string $recipientRole,
    ) {}

    public function build(): self
    {
        $typeLabel = match ($this->transaction->type) {
            TransactionType::DEPOSIT => 'Depósito',
            TransactionType::TRANSFER => 'Transferência',
            TransactionType::REVERSAL => 'Reversão',
        };

        $statusLabel = match ($this->transaction->status) {
            TransactionStatus::COMPLETED => 'Concluída',
            TransactionStatus::REVERSED => 'Revertida',
        };

        $amount = number_format($this->transaction->amount_cents / 100, 2, ',', '.');
        $createdAt = $this->transaction->created_at?->format('d/m/Y H:i:s');

        return $this->subject('Comprovante de transação')
            ->view('emails.transaction-receipt')
            ->with([
                'recipientName' => $this->recipientRole === 'from'
                    ? ($this->transaction->fromUser?->name ?? 'Cliente')
                    : ($this->transaction->toUser?->name ?? 'Cliente'),
                'typeLabel' => $typeLabel,
                'statusLabel' => $statusLabel,
                'amount' => $amount,
                'createdAt' => $createdAt,
                'fromEmail' => $this->transaction->fromUser?->email,
                'toEmail' => $this->transaction->toUser?->email,
                'description' => $this->transaction->description,
                'reversalOfId' => $this->transaction->reversal_of_transaction_id,
            ]);
    }
}
